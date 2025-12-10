<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->contacts()->with('groups');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('phone_number', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('group_id')) {
            $query->whereHas('groups', function($q) use ($request) {
                $q->where('contact_groups.id', $request->group_id);
            });
        }

        $contacts = $query->paginate(20);

        if ($request->expectsJson()) {
            return response()->json($contacts);
        }

        $groups = Auth::user()->contactGroups()->get();
        return view('contacts.index', compact('contacts', 'groups'));
    }

    public function create()
    {
        $groups = Auth::user()->contactGroups()->get();
        return view('contacts.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone_number' => 'required|string|max:20',
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'company' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'group_ids' => 'nullable|array',
            'group_ids.*' => 'exists:contact_groups,id',
        ]);

        $contact = Auth::user()->contacts()->create($validated);

        if ($request->has('group_ids')) {
            $contact->groups()->sync($request->group_ids);
        }

        if ($request->expectsJson()) {
            return response()->json($contact, 201);
        }

        return redirect()->route('contacts.index')->with('success', 'Contact created successfully');
    }

    public function show(Contact $contact)
    {
        $this->authorize('view', $contact);
        $contact->load('groups', 'smsMessages');
        
        if (request()->expectsJson()) {
            return response()->json($contact);
        }

        return view('contacts.show', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        $this->authorize('update', $contact);
        $groups = Auth::user()->contactGroups()->get();
        $contact->load('groups');
        return view('contacts.edit', compact('contact', 'groups'));
    }

    public function update(Request $request, Contact $contact)
    {
        $this->authorize('update', $contact);

        $validated = $request->validate([
            'phone_number' => 'required|string|max:20',
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'company' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
            'group_ids' => 'nullable|array',
            'group_ids.*' => 'exists:contact_groups,id',
        ]);

        $contact->update($validated);

        if ($request->has('group_ids')) {
            $contact->groups()->sync($request->group_ids);
        }

        if ($request->expectsJson()) {
            return response()->json($contact);
        }

        return redirect()->route('contacts.index')->with('success', 'Contact updated successfully');
    }

    public function destroy(Contact $contact)
    {
        $this->authorize('delete', $contact);
        $contact->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Contact deleted successfully']);
        }

        return redirect()->route('contacts.index')->with('success', 'Contact deleted successfully');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:10240', // 10MB max
            'group_id' => 'nullable|exists:contact_groups,id',
            'skip_header' => 'boolean',
        ]);

        try {
            $file = $request->file('file');
            $handle = fopen($file->getRealPath(), 'r');
            
            if (!$handle) {
                return back()->withErrors(['error' => 'Could not read file']);
            }

            $skipHeader = $request->has('skip_header');
            $userId = Auth::id();
            $groupId = $request->group_id;
            $imported = 0;
            $skipped = 0;
            $errors = [];

            DB::beginTransaction();

            try {
                $rowNumber = 0;
                while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                    $rowNumber++;

                    // Skip header row if requested
                    if ($skipHeader && $rowNumber === 1) {
                        continue;
                    }

                    // Skip empty rows
                    if (empty(array_filter($row))) {
                        continue;
                    }

                    // Expected format: Phone, First Name, Last Name, Email, Company (optional)
                    $phone = $this->cleanPhoneNumber($row[0] ?? '');
                    
                    if (empty($phone)) {
                        $skipped++;
                        $errors[] = "Row {$rowNumber}: Missing phone number";
                        continue;
                    }

                    // Check if contact already exists
                    $existingContact = Contact::where('user_id', $userId)
                        ->where('phone_number', $phone)
                        ->first();

                    if ($existingContact) {
                        // Update existing contact
                        $existingContact->update([
                            'first_name' => $row[1] ?? $existingContact->first_name,
                            'last_name' => $row[2] ?? $existingContact->last_name,
                            'email' => $row[3] ?? $existingContact->email,
                            'company' => $row[4] ?? $existingContact->company,
                        ]);

                        if ($groupId) {
                            $existingContact->groups()->syncWithoutDetaching([$groupId]);
                        }

                        $imported++;
                    } else {
                        // Create new contact
                        $contact = Contact::create([
                            'user_id' => $userId,
                            'phone_number' => $phone,
                            'first_name' => $row[1] ?? null,
                            'last_name' => $row[2] ?? null,
                            'email' => $this->validateEmail($row[3] ?? null),
                            'company' => $row[4] ?? null,
                            'is_active' => true,
                        ]);

                        if ($groupId) {
                            $contact->groups()->attach($groupId);
                        }

                        $imported++;
                    }
                }

                fclose($handle);
                DB::commit();

                $message = "Successfully imported {$imported} contact(s)";
                if ($skipped > 0) {
                    $message .= ", skipped {$skipped} row(s)";
                }

                return redirect()->route('contacts.index')
                    ->with('success', $message)
                    ->with('import_stats', [
                        'imported' => $imported,
                        'skipped' => $skipped,
                        'errors' => $errors,
                    ]);

            } catch (\Exception $e) {
                DB::rollBack();
                fclose($handle);
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('Contact import failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Import failed: ' . $e->getMessage()]);
        }
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'contact_ids' => 'required|array',
            'contact_ids.*' => 'exists:contacts,id',
        ]);

        Auth::user()->contacts()->whereIn('id', $request->contact_ids)->delete();

        return redirect()->route('contacts.index')->with('success', 'Contacts deleted successfully');
    }

    public function downloadSample()
    {
        $filename = 'sample_contacts_import.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, ['Phone Number', 'First Name', 'Last Name', 'Email', 'Company']);
            
            // Sample data rows
            fputcsv($file, ['+1234567890', 'John', 'Doe', 'john@example.com', 'Acme Corp']);
            fputcsv($file, ['+1987654321', 'Jane', 'Smith', 'jane@example.com', 'Tech Inc']);
            fputcsv($file, ['+1555123456', 'Bob', 'Johnson', 'bob@example.com', '']);
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    protected function cleanPhoneNumber($phone): string
    {
        // Remove all non-numeric characters except +
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        
        // Remove leading zeros
        $phone = ltrim($phone, '0');
        
        return $phone;
    }

    protected function validateEmail($email): ?string
    {
        if (empty($email)) {
            return null;
        }

        return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null;
    }
}
