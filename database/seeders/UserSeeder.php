<?php

namespace Database\Seeders;

use App\Models\Degree;
use App\Models\Group;
use App\Models\Subject;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UserSeeder extends Seeder
{
    /**
     * Idempotent synthetic demo seeder (100% Faker — zero real user data).
     * Creates demo accounts for every role + 20 fake students organized into groups.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $guard = config('auth.defaults.guard', 'web');
        foreach (['superadmin', 'admin', 'teacher', 'student', 'parent', 'boursier'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => $guard]);
        }

        $faker = Faker::create('en_US');
        $faker->seed(20260402);

        $defaultPassword = Hash::make('Password123!');

        $degrees = Degree::orderBy('position')->get();
        if ($degrees->isEmpty()) {
            $this->call(DegreeSeeder::class);
            $degrees = Degree::orderBy('position')->get();
        }

        $subjectsByCode = Subject::all()->keyBy(fn ($s) => strtoupper((string) $s->code));
        $infoSubject = $subjectsByCode->get('INFO');
        $mathSubject = $subjectsByCode->get('MATH');
        $pcSubject = $subjectsByCode->get('PC');

        // 1. Demo Administrator
        $admin = User::updateOrCreate(
            ['email' => 'admin@school-dream.test'],
            [
                'firstname'               => 'Alex',
                'lastname'                => 'Admin',
                'password'                => $defaultPassword,
                'gender'                  => 'm',
                'phone'                   => '0600000001',
                'address'                 => '100 Campus Way, Demo City',
                'role'                    => 'admin',
                'is_approved'             => true,
                'approval_status'         => 'approved',
                'has_informatique_access' => true,
            ]
        );
        $admin->syncRoleEverywhere('admin');

        // 2. Demo Teachers (Computer Science, Mathematics, Physics & Chemistry)
        $teachers = [
            [
                'email'      => 'teacher.cs@school-dream.test',
                'firstname'  => 'Maya',
                'lastname'   => 'Lin',
                'gender'     => 'f',
                'phone'      => '0600000010',
                'subject_id' => $infoSubject?->id,
                'info'       => true,
            ],
            [
                'email'      => 'teacher.math@school-dream.test',
                'firstname'  => 'David',
                'lastname'   => 'Euler',
                'gender'     => 'm',
                'phone'      => '0600000011',
                'subject_id' => $mathSubject?->id,
                'info'       => false,
            ],
            [
                'email'      => 'teacher.pc@school-dream.test',
                'firstname'  => 'Claire',
                'lastname'   => 'Curie',
                'gender'     => 'f',
                'phone'      => '0600000012',
                'subject_id' => $pcSubject?->id,
                'info'       => false,
            ],
        ];

        foreach ($teachers as $t) {
            $user = User::updateOrCreate(
                ['email' => $t['email']],
                [
                    'firstname'               => $t['firstname'],
                    'lastname'                => $t['lastname'],
                    'password'                => $defaultPassword,
                    'gender'                  => $t['gender'],
                    'phone'                   => $t['phone'],
                    'address'                 => '200 Faculty Lane, Demo City',
                    'subject_id'              => $t['subject_id'],
                    'role'                    => 'teacher',
                    'is_approved'             => true,
                    'approval_status'         => 'approved',
                    'has_informatique_access' => $t['info'],
                ]
            );
            $user->syncRoleEverywhere('teacher');
        }

        // 3. Demo Parent & Demo Student (for instant role switching during local testing)
        $demoParent = User::updateOrCreate(
            ['email' => 'parent@school-dream.test'],
            [
                'firstname'       => 'Samira',
                'lastname'        => 'Demo',
                'password'        => $defaultPassword,
                'gender'          => 'f',
                'phone'           => '0600000020',
                'address'         => '42 Maple Street, Demo City',
                'role'            => 'parent',
                'is_approved'     => true,
                'approval_status' => 'approved',
            ]
        );
        $demoParent->syncRoleEverywhere('parent');

        $primaryDegree = $degrees->firstWhere('slug', 'tronc-commun') ?? $degrees->first();
        $csGroup1 = Group::firstOrCreate(
            ['slug' => 'tc-group-1'],
            [
                'name'         => 'Groupe 1 — Tronc Commun',
                'degree_id'    => $primaryDegree->id,
                'max_capacity' => 12,
            ]
        );
        $csGroup2 = Group::firstOrCreate(
            ['slug' => 'tc-group-2'],
            [
                'name'         => 'Groupe 2 — Tronc Commun',
                'degree_id'    => $primaryDegree->id,
                'max_capacity' => 12,
            ]
        );

        $demoStudent = User::updateOrCreate(
            ['email' => 'student@school-dream.test'],
            [
                'firstname'               => 'Lina',
                'lastname'                => 'Demo',
                'password'                => $defaultPassword,
                'gender'                  => 'f',
                'phone'                   => '0600000030',
                'address'                 => '42 Maple Street, Demo City',
                'date_of_birth'           => '2010-05-14',
                'degree_id'               => $primaryDegree->id,
                'group_id'                => $csGroup1->id,
                'student_parent_id'       => $demoParent->id,
                'role'                    => 'student',
                'is_approved'             => true,
                'approval_status'         => 'approved',
                'has_informatique_access' => true,
                'academy_xp_points'       => 180,
            ]
        );
        $demoStudent->syncRoleEverywhere('student');
        $demoStudent->groups()->syncWithoutDetaching([$csGroup1->id]);

        // 4. 20 Synthetic Faker Students (balanced genders, degrees, groups, XP)
        for ($i = 1; $i <= 20; $i++) {
            $gender = $i % 2 === 0 ? 'f' : 'm';
            $firstName = $gender === 'f' ? $faker->firstNameFemale() : $faker->firstNameMale();
            $lastName = $faker->lastName();
            $email = sprintf('student%02d@school-dream.test', $i);
            $degree = $degrees[($i - 1) % $degrees->count()];

            $assignedGroup = null;
            if ($i <= 10) {
                $assignedGroup = $csGroup1;
                $degree = $primaryDegree;
            } elseif ($i <= 16) {
                $assignedGroup = $csGroup2;
                $degree = $primaryDegree;
            }

            $student = User::updateOrCreate(
                ['email' => $email],
                [
                    'firstname'               => $firstName,
                    'lastname'                => $lastName,
                    'password'                => $defaultPassword,
                    'gender'                  => $gender,
                    'phone'                   => sprintf('0600001%03d', $i),
                    'address'                 => $faker->streetAddress() . ', Demo City',
                    'date_of_birth'           => $faker->dateTimeBetween('-18 years', '-14 years')->format('Y-m-d'),
                    'degree_id'               => $degree->id,
                    'group_id'                => $assignedGroup?->id,
                    'student_parent_id'       => $demoParent->id,
                    'role'                    => 'student',
                    'is_approved'             => true,
                    'approval_status'         => 'approved',
                    'has_informatique_access' => $i <= 16,
                    'academy_xp_points'       => $i <= 16 ? $faker->numberBetween(20, 420) : 0,
                ]
            );

            $student->syncRoleEverywhere('student');
            if ($assignedGroup) {
                $student->groups()->syncWithoutDetaching([$assignedGroup->id]);
            }
        }
    }
}
