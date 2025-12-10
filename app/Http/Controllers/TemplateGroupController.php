<?php

namespace App\Http\Controllers;

use App\Models\TemplateGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TemplateGroupController extends Controller
{
    public function index()
    {
        $groups = Auth::user()->templateGroups()->withCount('templates')->latest()->get();
        return view('template-groups.index', compact('groups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $group = Auth::user()->templateGroups()->create($validated);

        if ($request->expectsJson()) {
            return response()->json($group, 201);
        }

        return back()->with('success', 'Template group created successfully');
    }

    public function update(Request $request, TemplateGroup $templateGroup)
    {
        $this->authorize('update', $templateGroup);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $templateGroup->update($validated);

        if ($request->expectsJson()) {
            return response()->json($templateGroup);
        }

        return back()->with('success', 'Template group updated successfully');
    }

    public function destroy(TemplateGroup $templateGroup)
    {
        $this->authorize('delete', $templateGroup);
        $templateGroup->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Template group deleted successfully']);
        }

        return back()->with('success', 'Template group deleted successfully');
    }
}
