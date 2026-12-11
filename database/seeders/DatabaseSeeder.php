<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Blog;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ronald = User::create([
            'name' => 'Ronald Vincent Ramirez',
            'email' => 'ronald.ramirez@cc106.com',
            'password' => Hash::make('password123'),
        ]);

        User::create(['name' => 'Mark Stephen Cajuda','email' => 'mark.cajuda@cc106.com','password' => Hash::make('password123')]);
        User::create(['name' => 'BSIS 3E Student','email' => 'bsis3e@cc106.com','password' => Hash::make('password123')]);

        // POSTS - para sa /posts
        Post::create(['title' => 'Welcome to RAMIREZ CC106 Project','content' => 'Welcome to my CC106 Final Project! This system was built by Ronald Vincent Ramirez from BSIS 3E. Dito mo makikita ang User Management, Posts, at Blog na ginawa gamit ang Laravel at AdminLTE.','user_id' => $ronald->id]);
        Post::create(['title' => 'What I Learned in CC106','content' => 'Sa CC106 natutunan ko kung paano gumawa ng CRUD - Create, Read, Update, Delete. Natutunan ko rin ang Routing, Controllers, Models, Migrations, at Blade Templates sa Laravel.','user_id' => $ronald->id]);
        Post::create(['title' => 'Catanduanes - My Home Province','content' => 'I am a student from Catanduanes. This project represents my journey as a BSIS student learning web development.','user_id' => $ronald->id]);

        // BLOGS - para sa /blog, hiwalay na table
        Blog::create(['title' => 'My Journey as a BSIS 3E Student','content' => 'Ako si Ronald Vincent Ramirez, BSIS 3E student. Mahirap sa una ang Laravel pero nung naintindihan ko na yung MVC, naging mas madali na gumawa ng system.','user_id' => $ronald->id]);
        Blog::create(['title' => 'Why I Built RAMIREZ CC106 System','content' => 'Ginawa ko itong system para maipakita na kaya kong mag-manage ng Users, Posts, at Blogs sa iisang dashboard. Simple pero kumpleto.','user_id' => $ronald->id]);
        Blog::create(['title' => 'Catsu - Student Life','content' => 'As a Catsu student, balancing school and coding is not easy. Pero sa bawat project na natatapos ko, mas nagiging confident ako na maging future IT professional.','user_id' => $ronald->id]);
    }
}