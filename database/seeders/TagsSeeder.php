<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagsSeeder extends Seeder {
    public function run(): void {
        $tags = ['Backend', 'Frontend', 'Fullstack', 'Testing', 'Docker', 'API', 'Security'];

        foreach ($tags as $name) {
            Tag::firstOrCreate(['name' => $name]);
        }
    }
}
