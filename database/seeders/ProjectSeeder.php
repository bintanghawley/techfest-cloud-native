<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            ['team_name' => 'Langit Satu', 'student_name' => 'Nadia Putri', 'class' => 'XII TKJ 1', 'project_title' => 'Awan Belajar', 'category' => 'Cloud Computing', 'status' => 'Submitted'],
            ['team_name' => 'Orbit', 'student_name' => 'Rizky Pratama', 'class' => 'XII TKJ 2', 'project_title' => 'Lab Container', 'category' => 'Cloud Computing', 'status' => 'Ready'],
            ['team_name' => 'Jalur Data', 'student_name' => 'Fajar Ramadhan', 'class' => 'XII TKJ 1', 'project_title' => 'Peta Jaringan Sekolah', 'category' => 'Networking', 'status' => 'Draft'],
            ['team_name' => 'Sinyal Kuat', 'student_name' => 'Alya Maharani', 'class' => 'XII TKJ 3', 'project_title' => 'Monitor Wi-Fi Kelas', 'category' => 'Networking', 'status' => 'Ready'],
            ['team_name' => 'Benteng Digital', 'student_name' => 'Dimas Saputra', 'class' => 'XII TKJ 2', 'project_title' => 'Simulasi Phishing', 'category' => 'Cyber Security', 'status' => 'Submitted'],
            ['team_name' => 'Sandi Aman', 'student_name' => 'Salsa Amalia', 'class' => 'XII TKJ 3', 'project_title' => 'Audit Kata Sandi', 'category' => 'Cyber Security', 'status' => 'Draft'],
            ['team_name' => 'Kode Muda', 'student_name' => 'Bima Firmansyah', 'class' => 'XII RPL 1', 'project_title' => 'Inventaris Lab', 'category' => 'Software Development', 'status' => 'Submitted'],
            ['team_name' => 'Ruang Kreasi', 'student_name' => 'Intan Permata', 'class' => 'XII RPL 2', 'project_title' => 'Jadwal Piket Digital', 'category' => 'Software Development', 'status' => 'Ready'],
        ];

        foreach ($projects as $project) {
            Project::firstOrCreate(
                ['team_name' => $project['team_name'], 'project_title' => $project['project_title']],
                $project,
            );
        }
    }
}
