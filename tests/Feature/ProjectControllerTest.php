<?php

use App\Models\Project;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

describe('project listing', function () {
    it('lists projects and links to their details', function () {
        $project = Project::factory()->create(['project_title' => 'Container Lab']);

        $this->get(route('projects.index'))
            ->assertOk()
            ->assertSee('Cloud Native<br>Project Registry', false)
            ->assertSee('Container Lab')
            ->assertSee(route('projects.show', $project));
    });

    it('filters by category and status together', function () {
        Project::factory()->create(['team_name' => 'Matching Team', 'category' => 'Cloud Computing', 'status' => 'Ready']);
        Project::factory()->create(['team_name' => 'Other Category', 'category' => 'Networking', 'status' => 'Ready']);
        Project::factory()->create(['team_name' => 'Other Status', 'category' => 'Cloud Computing', 'status' => 'Draft']);

        $this->get(route('projects.index', ['category' => 'Cloud Computing', 'status' => 'Ready']))
            ->assertSee('Matching Team')
            ->assertDontSee('Other Category')
            ->assertDontSee('Other Status');
    });

    it('filters by each field independently', function () {
        Project::factory()->create(['team_name' => 'Cloud Team', 'category' => 'Cloud Computing', 'status' => 'Draft']);
        Project::factory()->create(['team_name' => 'Network Team', 'category' => 'Networking', 'status' => 'Submitted']);

        $this->get(route('projects.index', ['category' => 'Cloud Computing']))
            ->assertSee('Cloud Team')
            ->assertDontSee('Network Team');

        $this->get(route('projects.index', ['status' => 'Submitted']))
            ->assertSee('Network Team')
            ->assertDontSee('Cloud Team');
    });

    it('preserves filters across pages', function () {
        Project::factory()->count(11)->create(['category' => 'Networking', 'status' => 'Ready']);

        $this->get(route('projects.index', ['category' => 'Networking', 'status' => 'Ready']))
            ->assertSee('page=2')
            ->assertSee('category=Networking')
            ->assertSee('status=Ready');
    });

    it('rejects unknown filter choices', function () {
        $this->get(route('projects.index', ['category' => 'Anything']))
            ->assertSessionHasErrors(['category']);
    });

    it('shows a useful empty state', function () {
        $this->get(route('projects.index'))->assertSee('No projects found');
    });
});

describe('project changes', function () {
    it('renders the add form', function () {
        $this->get(route('projects.create'))
            ->assertSee('Add Project')
            ->assertSee('name="team_name"', false)
            ->assertSee('name="student_name"', false);
    });

    it('creates a project from valid input', function () {
        $data = [
            'team_name' => 'Nebula',
            'student_name' => 'Dina Rahma',
            'class' => 'XII TKJ 1',
            'project_title' => 'Cluster Practice',
            'category' => 'Cloud Computing',
            'status' => 'Draft',
        ];

        $response = $this->post(route('projects.store'), $data);

        $project = Project::query()->where('team_name', 'Nebula')->firstOrFail();
        $response->assertRedirectToRoute('projects.show', $project)->assertSessionHas('success');
        $this->assertDatabaseHas('projects', $data);
    });

    it('rejects missing required fields', function () {
        $this->post(route('projects.store'), [])
            ->assertRedirectBackWithErrors(['team_name', 'student_name', 'class', 'project_title', 'category', 'status']);
        $this->assertDatabaseCount('projects', 0);
    });

    it('rejects unknown category and status', function () {
        $data = Project::factory()->make()->only(['team_name', 'student_name', 'class', 'project_title', 'category', 'status']);
        $data['category'] = 'Other';
        $data['status'] = 'Published';

        $this->post(route('projects.store'), $data)
            ->assertRedirectBackWithErrors(['category', 'status']);
        $this->assertDatabaseCount('projects', 0);
    });

    it('shows the requested project and its edit form', function () {
        $project = Project::factory()->create(['project_title' => 'Network Monitor']);

        $this->get(route('projects.show', $project))
            ->assertSee('Network Monitor')
            ->assertSee($project->student_name);
        $this->get(route('projects.edit', $project))
            ->assertSee('Network Monitor')
            ->assertSee('Save changes');
    });

    it('updates a project with validated fields only', function () {
        $project = Project::factory()->create();
        $data = [
            'team_name' => 'Changed Team',
            'student_name' => 'Ari Putra',
            'class' => 'XII RPL 2',
            'project_title' => 'Changed Project',
            'category' => 'Software Development',
            'status' => 'Submitted',
        ];

        $this->put(route('projects.update', $project), $data + ['id' => 999])
            ->assertRedirectToRoute('projects.show', $project)
            ->assertSessionHas('success');
        $this->assertDatabaseHas('projects', $data + ['id' => $project->id]);
    });

    it('keeps existing data when an update is invalid', function () {
        $project = Project::factory()->create(['project_title' => 'Original']);

        $this->put(route('projects.update', $project), ['project_title' => 'Changed'])
            ->assertRedirectBackWithErrors(['team_name', 'student_name', 'class', 'category', 'status']);
        $this->assertDatabaseHas('projects', ['id' => $project->id, 'project_title' => 'Original']);
    });

    it('deletes a project', function () {
        $project = Project::factory()->create();

        $this->delete(route('projects.destroy', $project))
            ->assertRedirectToRoute('projects.index')
            ->assertSessionHas('success');
        $this->assertModelMissing($project);
    });

    it('returns not found for an unknown project', function () {
        $this->get(route('projects.show', 9999))->assertNotFound();
    });

    it('escapes project names in the rendered page', function () {
        Project::factory()->create(['project_title' => '<script>alert(1)</script>']);

        $this->get(route('projects.index'))
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    });
});
