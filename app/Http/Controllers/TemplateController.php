<?php

namespace App\Http\Controllers;

use App\Models\Template;
use App\Models\TemplateGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TemplateController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->templates()->with('templateGroup');

        if ($request->has('group_id')) {
            $query->where('template_group_id', $request->group_id);
        }

        $templates = $query->latest()->get();
        $groups = Auth::user()->templateGroups()->get();

        return view('templates.index', compact('templates', 'groups'));
    }

    public function create()
    {
        $groups = Auth::user()->templateGroups()->get();
        return view('templates.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'template_group_id' => 'required|exists:template_groups,id',
            'name' => 'required|string|max:255',
            'content' => 'required|string|max:160',
            'is_active' => 'boolean',
        ]);

        // Check character limit
        if (mb_strlen($validated['content']) > 160) {
            return back()->withErrors(['content' => 'Template content cannot exceed 160 characters']);
        }

        // Check similarity with existing templates
        $similarTemplates = Auth::user()->templates()
            ->where('template_group_id', $validated['template_group_id'])
            ->get();

        foreach ($similarTemplates as $template) {
            $similarity = $this->calculateSimilarity($validated['content'], $template->content);
            if ($similarity > 70) {
                return back()->withErrors(['content' => "More than 70% similarity found with template: {$template->name}"]);
            }
        }

        $template = Auth::user()->templates()->create($validated);

        if ($request->expectsJson()) {
            return response()->json($template, 201);
        }

        return redirect()->route('templates.index')->with('success', 'Template created successfully');
    }

    public function show(Template $template)
    {
        $this->authorize('view', $template);
        $template->load('templateGroup', 'campaigns');
        return view('templates.show', compact('template'));
    }

    public function edit(Template $template)
    {
        $this->authorize('update', $template);
        $groups = Auth::user()->templateGroups()->get();
        return view('templates.edit', compact('template', 'groups'));
    }

    public function update(Request $request, Template $template)
    {
        $this->authorize('update', $template);

        $validated = $request->validate([
            'template_group_id' => 'required|exists:template_groups,id',
            'name' => 'required|string|max:255',
            'content' => 'required|string|max:160',
            'is_active' => 'boolean',
        ]);

        // Check character limit
        if (mb_strlen($validated['content']) > 160) {
            return back()->withErrors(['content' => 'Template content cannot exceed 160 characters']);
        }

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

    protected function calculateSimilarity(string $text1, string $text2): float
    {
        similar_text($text1, $text2, $percent);
        return $percent;
    }
}
