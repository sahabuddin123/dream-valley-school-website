<?php

namespace Database\Seeders;

use App\Models\Notice;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NoticesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();

        if ($admin) {
            Notice::create([
                'title' => 'Welcome to Green Future Academy',
                'content' => 'Welcome to our new learning management system! We are excited to provide you with a platform to track your academic progress and communicate with teachers and parents. This system will help us collaborate better and ensure a positive learning experience for everyone.',
                'author_id' => $admin->id,
                'published_at' => now(),
            ]);

            Notice::create([
                'title' => 'Mid-Term Examinations Start Next Week',
                'content' => 'Please note that mid-term examinations will commence next week. All students are advised to revise their coursework thoroughly. Examination schedule will be posted on the bulletin board soon. In case of any queries, please contact your respective teachers.',
                'author_id' => $admin->id,
                'published_at' => now(),
            ]);

            Notice::create([
                'title' => 'Sports Day Announcement',
                'content' => 'Our annual Sports Day will be held on Friday, March 15th, 2024. All students are encouraged to participate in various events. Parents are welcome to attend and support their children. Detailed instructions will be shared soon.',
                'author_id' => $admin->id,
                'published_at' => now(),
            ]);

            Notice::create([
                'title' => 'New Features in the Learning Portal',
                'content' => 'We are pleased to announce several new features in the learning portal: 1) Mobile-responsive design for better accessibility 2) New notice system for instant communication 3) Improved user interface for easier navigation. We hope you enjoy these improvements!',
                'author_id' => $admin->id,
                'published_at' => now(),
            ]);

            Notice::create([
                'title' => 'Holiday Schedule for 2024',
                'content' => 'The updated holiday schedule for 2024 has been released. Please review the document attached to this notice. All holidays mentioned are approved and no classes will be held on these dates. For any clarifications, contact the administration office.',
                'author_id' => $admin->id,
                'published_at' => null, // Draft notice
            ]);
        }
    }
}
