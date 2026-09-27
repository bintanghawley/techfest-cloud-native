@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
    <a class="back-link" href="{{ route('projects.show', $project) }}">← Back to project</a>
    <div class="page-heading">
        <h1>Edit Project</h1>
        <p>Update {{ $project->project_title }}.</p>
    </div>

    <section class="form-panel" aria-label="Edit project details">
        <form method="POST" action="{{ route('projects.update', $project) }}">
            @csrf
            @method('PUT')
            @include('projects._form', ['submitLabel' => 'Save changes'])
        </form>
    </section>
@endsection
