<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with 100% synthetic demo data.
     */
    public function run(): void
    {
        foreach (['superadmin', 'admin', 'teacher', 'student', 'parent', 'boursier'] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $this->call([
            DegreeSeeder::class,
            SubjectSeeder::class,
            RoomSeeder::class,
            UserSeeder::class,
            AllowedStudentsSeeder::class,
            LabExperimentSeeder::class,
            InformatiqueLanguagesSeeder::class,
            InfoLessonSeeder::class,
            AcademyTracksSeeder::class,
            AcademySessionDocsSeeder::class,
        ]);
    }
}
