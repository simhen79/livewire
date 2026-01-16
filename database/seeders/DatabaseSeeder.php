<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Factories\TaskFactory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(100)->create()->each(function ($user) {
            Profile::create([
                'user_id' => $user->id,
                'bio' => fake()->sentence(),
                'handle' => 'user' . $user->id
            ]);

            $tasks = TaskFactory::times(10)->make();
            $user->tasks()->saveMany($tasks);
        });

//        User::factory()->create([
//            'name' => 'Test User',
//            'email' => 'test@example.com',
//        ]);
    }
}
