<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Language;
use Illuminate\Support\Str;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $languages = [
            'Kurdish',
            'English',
            'French',
            'German',
            'Russian',
            'Spanish',
        ];

        foreach ($languages as $language) {
            Language::firstOrCreate(
               [ 'slug' => Str::slug($language) ]
                , ['name' => $language]

            );
        }


        $this->command->info('Language seeded successfully');

    }
}
