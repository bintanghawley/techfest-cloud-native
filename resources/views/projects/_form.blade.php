@if ($errors->any())
    <div class="form-errors" role="alert">
        <strong>Please check the highlighted fields.</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-grid">
    <div class="field">
        <label for="team_name">Team name <span aria-hidden="true">*</span></label>
        <input id="team_name" name="team_name" type="text" maxlength="255" required value="{{ old('team_name', $project?->team_name) }}" @error('team_name') aria-invalid="true" aria-describedby="team_name-error" @enderror>
        @error('team_name') <p class="field-error" id="team_name-error">{{ $message }}</p> @enderror
    </div>
    <div class="field">
        <label for="student_name">Student name <span aria-hidden="true">*</span></label>
        <input id="student_name" name="student_name" type="text" maxlength="255" required value="{{ old('student_name', $project?->student_name) }}" @error('student_name') aria-invalid="true" aria-describedby="student_name-error" @enderror>
        @error('student_name') <p class="field-error" id="student_name-error">{{ $message }}</p> @enderror
    </div>
    <div class="field">
        <label for="class">Class <span aria-hidden="true">*</span></label>
        <input id="class" name="class" type="text" maxlength="50" required placeholder="e.g. XII TKJ 1" value="{{ old('class', $project?->class) }}" @error('class') aria-invalid="true" aria-describedby="class-error" @enderror>
        @error('class') <p class="field-error" id="class-error">{{ $message }}</p> @enderror
    </div>
    <div class="field">
        <label for="project_title">Project title <span aria-hidden="true">*</span></label>
        <input id="project_title" name="project_title" type="text" maxlength="255" required value="{{ old('project_title', $project?->project_title) }}" @error('project_title') aria-invalid="true" aria-describedby="project_title-error" @enderror>
        @error('project_title') <p class="field-error" id="project_title-error">{{ $message }}</p> @enderror
    </div>
    <div class="field">
        <label for="category">Category <span aria-hidden="true">*</span></label>
        <select id="category" name="category" required @error('category') aria-invalid="true" aria-describedby="category-error" @enderror>
            <option value="">Choose a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(old('category', $project?->category) === $category)>{{ $category }}</option>
            @endforeach
        </select>
        @error('category') <p class="field-error" id="category-error">{{ $message }}</p> @enderror
    </div>
    <div class="field">
        <label for="status">Status <span aria-hidden="true">*</span></label>
        <select id="status" name="status" required @error('status') aria-invalid="true" aria-describedby="status-error" @enderror>
            <option value="">Choose a status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $project?->status) === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status') <p class="field-error" id="status-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="button button-primary">{{ $submitLabel }}</button>
    <a class="text-link" href="{{ $project ? route('projects.show', $project) : route('projects.index') }}">Cancel</a>
</div>
