<?php

namespace App\Http\Controllers;

use App\Models\ContactGroup;
use App\Models\Contact;
use App\Models\DncList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContactGroupController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->contactGroups()->withCount('contacts');

        if ($request->has('showOnlyInternals')) {
            $query->where('list_type', 'internal');
        } elseif ($request->has('showOnlyExternals')) {
            $query->where('list_type', 'external');
        }

        $groups = $query->latest()->get();

        // Calculate statistics for each group
        foreach ($groups as $group) {
            $group->self_duplicates = $group->self_duplicates_count;
            $group->comparative_duplicates = $group->comparative_duplicates_count;
            $group->dnc_count = $group->dnc_count;
        }

        return view('contact-groups.index', compact('groups'));
    }

    public function create()
    {
        return view('contact-groups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:contact_groups,name,NULL,id,user_id,' . Auth::id(),
            'description' => 'nullable|string',
            'list_type' => 'required|in:internal,external',
        ]);

        $group = Auth::user()->contactGroups()->create($validated);

        if ($request->expectsJson()) {
            return response()->json($group, 201);
        }

        return redirect()->route('contact-groups.index')->with('success', 'Group created successfully');
    }

    public function show(ContactGroup $contactGroup)
    {
        $this->authorize('view', $contactGroup);
        
        $contactGroup->load('contacts');
        
        // Calculate statistics
        $stats = [
            'total_contacts' => $contactGroup->contacts()->count(),
            'self_duplicates' => $contactGroup->self_duplicates_count,
            'comparative_duplicates' => $contactGroup->comparative_duplicates_count,
            'dnc_count' => $contactGroup->dnc_count,
            'verified_count' => $contactGroup->verified_count,
        ];

        // Get contacts with their details
        $contacts = $contactGroup->contacts()
            ->with(['groups' => function($q) use ($contactGroup) {
                $q->where('contact_groups.id', '!=', $contactGroup->id);
            }])
            ->paginate(50);

        return view('contact-groups.show', compact('contactGroup', 'stats', 'contacts'));
    }

    public function import(Request $request, ContactGroup $contactGroup)
    {
        $this->authorize('update', $contactGroup);

        $request->validate([
            'file' => 'required|mimes:csv,txt|max:10240', // 10MB max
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
                            'email' => $this->validateEmail($row[3] ?? null),
                            'company' => $row[4] ?? $existingContact->company,
                        ]);

                        // Add to this group if not already in it
                        $existingContact->groups()->syncWithoutDetaching([$contactGroup->id]);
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

                        // Add to this group
                        $contact->groups()->attach($contactGroup->id);
                        $imported++;
                    }
                }

                fclose($handle);
                DB::commit();

                $message = "Successfully imported {$imported} contact(s) into '{$contactGroup->name}'";
                if ($skipped > 0) {
                    $message .= ", skipped {$skipped} row(s)";
                }

                return redirect()->route('contact-groups.show', $contactGroup)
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
            Log::error('List import failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Import failed: ' . $e->getMessage()]);
        }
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

    public function edit(ContactGroup $contactGroup)
    {
        $this->authorize('update', $contactGroup);
        return view('contact-groups.edit', compact('contactGroup'));
    }

    public function update(Request $request, ContactGroup $contactGroup)
    {
        $this->authorize('update', $contactGroup);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:contact_groups,name,' . $contactGroup->id . ',id,user_id,' . Auth::id(),
            'description' => 'nullable|string',
            'list_type' => 'required|in:internal,external',
        ]);

        $contactGroup->update($validated);

        if ($request->expectsJson()) {
            return response()->json($contactGroup);
        }

        return redirect()->route('contact-groups.index')->with('success', 'Group updated successfully');
    }

    public function destroy(ContactGroup $contactGroup)
    {
        $this->authorize('delete', $contactGroup);
        $contactGroup->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Group deleted successfully']);
        }

        return redirect()->route('contact-groups.index')->with('success', 'Group deleted successfully');
    }

    public function export(ContactGroup $contactGroup)
    {
        $this->authorize('view', $contactGroup);

        $contacts = $contactGroup->contacts()->get();
        
        $filename = 'list_' . $contactGroup->name . '_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($contacts) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, ['First Name', 'Last Name', 'Phone Number', 'Email', 'Company']);
            
            // Data rows
            foreach ($contacts as $contact) {
                fputcsv($file, [
                    $contact->first_name,
                    $contact->last_name,
                    $contact->phone_number,
                    $contact->email,
                    $contact->company ?? '',
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function addToDnc(Request $request, ContactGroup $contactGroup)
    {
        $this->authorize('update', $contactGroup);

        $validated = $request->validate([
            'phone_numbers' => 'required|array',
            'phone_numbers.*' => 'required|string',
            'reason' => 'nullable|string',
        ]);

        foreach ($validated['phone_numbers'] as $phone) {
            DncList::firstOrCreate(
                [
                    'user_id' => Auth::id(),
                    'phone_number' => $phone,
                ],
                [
                    'reason' => $validated['reason'] ?? 'Added from list',
                ]
            );
        }

        return back()->with('success', 'Contacts added to DNC list');
    }
}
