<?php

namespace App\Http\Controllers;

use App\Models\ContactGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactGroupController extends Controller
{
    public function index()
    {
        $groups = Auth::user()->contactGroups()->withCount('contacts')->latest()->get();
        return view('contact-groups.index', compact('groups'));
    }

    public function create()
    {
        return view('contact-groups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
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
        return view('contact-groups.show', compact('contactGroup'));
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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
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
}
