@extends('layouts.app')

@section('title', $project->project_title)

@section('content')
    <a class="back-link" href="{{ route('projects.index') }}">← Back to projects</a>
    <div class="detail-heading">
        <div>
            <p class="detail-category">{{ $project->category }}</p>
            <h1>{{ $project->project_title }}</h1>
            <p>Team {{ $project->team_name }}</p>
        </div>
        <span class="status-badge status-{{ strtolower($project->status) }}">{{ $project->status }}</span>
    </div>

    <section class="detail-panel" aria-labelledby="details-title">
        <h2 id="details-title">Project details</h2>
        <dl class="detail-grid">
            <div><dt>Team</dt><dd>{{ $project->team_name }}</dd></div>
            <div><dt>Student</dt><dd>{{ $project->student_name }}</dd></div>
            <div><dt>Class</dt><dd>{{ $project->class }}</dd></div>
            <div><dt>Category</dt><dd>{{ $project->category }}</dd></div>
            <div><dt>Status</dt><dd>{{ $project->status }}</dd></div>
            <div><dt>Added</dt><dd>{{ $project->created_at->format('d M Y, H:i') }}</dd></div>
            <div><dt>Updated</dt><dd>{{ $project->updated_at->format('d M Y, H:i') }}</dd></div>
        </dl>
        <div class="detail-actions">
            <a class="button button-dark" href="{{ route('projects.edit', $project) }}">Edit Project</a>
            <form method="POST" action="{{ route('projects.destroy', $project) }}" data-confirm-delete="{{ $project->project_title }}">
                @csrf
                @method('DELETE')
                <button class="button button-outline-danger" type="submit">Delete Project</button>
            </form>
        </div>
    </section>
@endsection
