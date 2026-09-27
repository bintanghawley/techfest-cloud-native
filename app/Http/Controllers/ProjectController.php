<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'category' => ['nullable', Rule::in(Project::CATEGORIES)],
            'status' => ['nullable', Rule::in(Project::STATUSES)],
        ]);

        $projects = Project::query()
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category', $category))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('projects.index', [
            'projects' => $projects,
            'filters' => $filters,
            'categories' => Project::CATEGORIES,
            'statuses' => Project::STATUSES,
        ]);
    }

    public function create(): View
    {
        return view('projects.create', [
            'categories' => Project::CATEGORIES,
            'statuses' => Project::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $project = Project::create($this->validatedProject($request));

        return Redirect::route('projects.show', $project)
            ->with('success', 'Project added successfully.');
    }

    public function show(Project $project): View
    {
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project): View
    {
        return view('projects.edit', [
            'project' => $project,
            'categories' => Project::CATEGORIES,
            'statuses' => Project::STATUSES,
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $project->update($this->validatedProject($request));

        return Redirect::route('projects.show', $project)
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return Redirect::route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    /**
     * @return array<string, string>
     */
    private function validatedProject(Request $request): array
    {
        return $request->validate([
            'team_name' => ['required', 'string', 'max:255'],
            'student_name' => ['required', 'string', 'max:255'],
            'class' => ['required', 'string', 'max:50'],
            'project_title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(Project::CATEGORIES)],
            'status' => ['required', Rule::in(Project::STATUSES)],
        ]);
    }
}
