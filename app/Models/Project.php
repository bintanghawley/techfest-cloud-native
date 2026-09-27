<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['team_name', 'student_name', 'class', 'project_title', 'category', 'status'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    public const CATEGORIES = [
        'Cloud Computing',
        'Networking',
        'Cyber Security',
        'Software Development',
    ];

    public const STATUSES = ['Draft', 'Ready', 'Submitted'];
}
