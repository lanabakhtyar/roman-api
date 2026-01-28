<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
      $authors = [
    [
        'name' => 'William Shakespeare',
        'slug' => 'william-shakespeare',
        'language_id' => 2, // English
        'bio' => 'English playwright, poet, and actor, widely regarded as the greatest writer in the English language.'
    ],
    [
        'name' => 'Victor Hugo',
        'slug' => 'victor-hugo',
        'language_id' => 3, // French
        'bio' => 'French poet, novelist, and dramatist of the Romantic movement.'
    ],
    [
        'name' => 'Johann Wolfgang von Goethe',
        'slug' => 'johann-wolfgang-von-goethe',
        'language_id' => 4, // German
        'bio' => 'German writer and statesman, famous for works such as Faust.'
    ],
    [
        'name' => 'Leo Tolstoy',
        'slug' => 'leo-tolstoy',
        'language_id' => 5, // Russian
        'bio' => 'Russian writer, best known for the novels War and Peace and Anna Karenina.'
    ],
    [
        'name' => 'Miguel de Cervantes',
        'slug' => 'miguel-de-cervantes',
        'language_id' => 6, // Spanish
        'bio' => 'Spanish writer, widely regarded as the greatest writer in the Spanish language.'
    ],
    [
        'name' => 'Mark Twain',
        'slug' => 'mark-twain',
        'language_id' => 2, // English
        'bio' => 'American writer, humorist, entrepreneur, and lecturer.'
    ],
    [
        'name' => 'Jules Verne',
        'slug' => 'jules-verne',
        'language_id' => 3, // French
        'bio' => 'French novelist, poet, and playwright best known for his adventure novels.'
    ],
    [
        'name' => 'Fyodor Dostoevsky',
        'slug' => 'fyodor-dostoevsky',
        'language_id' => 5, // Russian
        'bio' => 'Russian novelist, short story writer, and essayist, famous for Crime and Punishment.'
    ],
    [
        'name' => 'Gabriel García Márquez',
        'slug' => 'gabriel-garcia-marquez',
        'language_id' => 6, // Spanish
        'bio' => 'Colombian novelist, short-story writer, screenwriter and journalist, famous for One Hundred Years of Solitude.'
    ],
];


foreach($authors as $author){
 Author::firstOrCreate(
    [ 'slug' => Str::slug($author['slug'])], 
    $author
 );
}

        $this->command->info('Authors seeded successfully');


    }
}
