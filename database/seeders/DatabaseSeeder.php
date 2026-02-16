<?php

namespace Database\Seeders;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        

        $this -> call(
            TodoSeeder::class
        );




        // DB::table('todos')->insert([
        //     'name' => Str::random(10),
        //     'description' => Str::random(20)
        // ]);

        //Todo::factory()->create([
        //     'name' => 'test to do name',
        //     'description' => 'test to do description',
        // ]);

    }
    
}
