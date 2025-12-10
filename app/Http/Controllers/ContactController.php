<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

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
            'file' => 'required|mimes:xlsx,xls,csv',
            'group_id' => 'nullable|exists:contact_groups,id',
        ]);

        try {
            Excel::import(new class($request->group_id) implements ToCollection {
                public function __construct(public ?int $groupId = null) {}

                public function collection(Collection $rows)
                {
                    $userId = Auth::id();
                    $contacts = [];

                    foreach ($rows as $row) {
                        if (empty($row[0])) continue; // Skip empty rows

                        $phone = preg_replace('/[^0-9+]/', '', $row[0] ?? '');
                        if (empty($phone)) continue;

                        $contact = Contact::firstOrCreate(
                            ['user_id' => $userId, 'phone_number' => $phone],
                            [
                                'first_name' => $row[1] ?? null,
                                'last_name' => $row[2] ?? null,
                                'email' => $row[3] ?? null,
                                'company' => $row[4] ?? null,
                            ]
                        );

                        if ($this->groupId) {
                            $contact->groups()->syncWithoutDetaching([$this->groupId]);
                        }

                        $contacts[] = $contact;
                    }

                    return $contacts;
                }
            }, $request->file('file'));

            return redirect()->route('contacts.index')->with('success', 'Contacts imported successfully');
        } catch (\Exception $e) {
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
}
