<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MessagesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('messages')->insert([
            ['text' => 'Hello from Laravel & PostgreSQL!', 'created_at' => now(), 'updated_at' => now()],
            ['text' => 'Second message seeded 🚀', 'created_at' => now(), 'updated_at' => now()],
            ['text' => 'Database seeding works ✅', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
