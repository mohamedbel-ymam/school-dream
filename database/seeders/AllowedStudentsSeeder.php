<?php

namespace Database\Seeders;

use App\Models\AllowedStudent;
use App\Models\Degree;
use App\Support\NameNormalizer;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class AllowedStudentsSeeder extends Seeder
{
    /**
     * Seeds 100% synthetic Faker demo entries into `allowed_students`
     * so developers can test the rolling-code public enrollment flow locally.
     */
    public function run(): void
    {
        $faker = Faker::create('en_US');
        $faker->seed(20260401);

        $degrees = Degree::whereIn('slug', ['tronc-commun', 'bac1-se', 'bac1-sm'])
            ->get()
            ->keyBy('slug');

        $slugs = ['tronc-commun', 'bac1-se', 'bac1-sm'];

        foreach ($slugs as $slug) {
            $degreeId = $degrees->get($slug)?->id;

            for ($i = 0; $i < 8; $i++) {
                $firstName = $faker->firstName();
                $lastName = $faker->lastName();
                $fullName = NameNormalizer::combine($firstName, $lastName);
                $normalized = NameNormalizer::normalize($fullName);

                if (AllowedStudent::where('normalized_name', $normalized)->exists()) {
                    continue;
                }

                AllowedStudent::create([
                    'first_name'      => $firstName,
                    'last_name'       => $lastName,
                    'full_name'       => $fullName,
                    'normalized_name' => $normalized,
                    'degree_id'       => $degreeId,
                    'status'          => AllowedStudent::STATUS_AVAILABLE,
                ]);
            }
        }
    }
}
