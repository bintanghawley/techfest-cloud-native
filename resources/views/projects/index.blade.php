@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <section class="hero" aria-labelledby="page-title">
        <div>
            <p class="hero-year">TECHFEST 2026</p>
            <h1 id="page-title">Cloud Native<br>Project Registry</h1>
            <p class="hero-description">A home for the projects built by Techfest teams at SMK Telkom Sidoarjo.</p>
        </div>
        <a class="button button-light" href="{{ route('projects.create') }}">Add Project</a>
    </section>

    <section class="registry" aria-labelledby="registry-title">
        <div class="section-heading">
            <div>
                <h2 id="registry-title">Projects</h2>
                <p>{{ $projects->total() }} {{ $projects->total() === 1 ? 'project' : 'projects' }} found</p>
            </div>
        </div>

        <form class="filters" method="GET" action="{{ route('projects.index') }}" aria-label="Filter projects">
            <div class="filter-field">
                <label for="category">Category</label>
                <select id="category" name="category">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <button class="button button-dark" type="submit">Apply filters</button>
            @if (! empty($filters['category']) || ! empty($filters['status']))
                <a class="text-link" href="{{ route('projects.index') }}">Clear filters</a>
            @endif
        </form>

        @if ($projects->isEmpty())
            <div class="empty-state">
                <h3>No projects found</h3>
                <p>Try another filter, or add the first project for this list.</p>
                <a class="button button-primary" href="{{ route('projects.create') }}">Add Project</a>
            </div>
        @else
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Team</th>
                            <th scope="col">Student</th>
                            <th scope="col">Class</th>
                            <th scope="col">Project</th>
                            <th scope="col">Category</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td class="table-strong">{{ $project->team_name }}</td>
                                <td>{{ $project->student_name }}</td>
                                <td>{{ $project->class }}</td>
                                <td class="project-cell">{{ $project->project_title }}</td>
                                <td>{{ $project->category }}</td>
                                <td><span class="status-badge status-{{ strtolower($project->status) }}">{{ $project->status }}</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('projects.show', $project) }}">Detail</a>
                                        <a href="{{ route('projects.edit', $project) }}">Edit</a>
                                        <form method="POST" action="{{ route('projects.destroy', $project) }}" data-confirm-delete="{{ $project->project_title }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-delete">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($projects->hasPages())
                <nav class="pagination" aria-label="Project pages">
                    <span>Showing {{ $projects->firstItem() }}–{{ $projects->lastItem() }} of {{ $projects->total() }}</span>
                    <div class="pagination-links">
                        @if ($projects->onFirstPage())
                            <span class="page-disabled">Previous</span>
                        @else
                            <a href="{{ $projects->previousPageUrl() }}" rel="prev">Previous</a>
                        @endif
                        <span>Page {{ $projects->currentPage() }} of {{ $projects->lastPage() }}</span>
                        @if ($projects->hasMorePages())
                            <a href="{{ $projects->nextPageUrl() }}" rel="next">Next</a>
                        @else
                            <span class="page-disabled">Next</span>
                        @endif
                    </div>
                </nav>
            @endif
        @endif
    </section>
@endsection
