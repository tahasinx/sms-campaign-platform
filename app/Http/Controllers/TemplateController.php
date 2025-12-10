<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = Auth::user()->templates()->latest()->get();
        return view('templates.index', compact('templates'));
    }

    public function create()
    {
        return view('templates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
            'variables' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $template = Auth::user()->templates()->create($validated);

        if ($request->expectsJson()) {
            return response()->json($template, 201);
        }

        return redirect()->route('templates.index')->with('success', 'Template created successfully');
    }

    public function show(Template $template)
    {
        $this->authorize('view', $template);
        return view('templates.show', compact('template'));
    }

    public function edit(Template $template)
    {
        $this->authorize('update', $template);
        return view('templates.edit', compact('template'));
    }

    public function update(Request $request, Template $template)
    {
        $this->authorize('update', $template);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
            'variables' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $template->update($validated);

        if ($request->expectsJson()) {
            return response()->json($template);
        }

        return redirect()->route('templates.index')->with('success', 'Template updated successfully');
    }

    public function destroy(Template $template)
    {
        $this->authorize('delete', $template);
        $template->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Template deleted successfully']);
        }

        return redirect()->route('templates.index')->with('success', 'Template deleted successfully');
    }
}
