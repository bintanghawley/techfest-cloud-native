@extends('layouts.app')

@section('title', 'Add Project')

@section('content')
    <a class="back-link" href="{{ route('projects.index') }}">← Back to projects</a>
    <div class="page-heading">
        <h1>Add Project</h1>
        <p>Register a team's project for Techfest 2026.</p>
    </div>

    <section class="form-panel" aria-label="New project details">
        <form method="POST" action="{{ route('projects.store') }}">
            @csrf
            @include('projects._form', ['project' => null, 'submitLabel' => 'Add Project'])
        </form>
    </section>
@endsection
