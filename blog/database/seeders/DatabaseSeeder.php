<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

User::create([
'name'=>'Admin',
'email'=>'admin@gmail.com',
'password'=>Hash::make('Admin@123'),

]);


Category::create(['title'=>'Technology']);
Category::create(['title'=>'News']);
Category::create(['title'=>'Sports']);

Post::create([
'title'=>'First Blog',
'content'=>'This is first blog post',
'user_id'=>1
]);

    }
}


