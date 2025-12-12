<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use App\Models\Like;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => 'admin',
        ]);

        $users = collect([$admin]);
        for ($i = 1; $i <= 4; $i++) {
            $users->push(User::create([
                'name' => "User $i",
                'email' => "user$i@example.com",
                'role' => 'user',
                'password' => 'admin',
            ]));
        }

        // Categories with Specific Unsplash Images
        $categories = collect();
        $cats = [
            'Technology' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=80',
            'Lifestyle' => 'https://images.unsplash.com/photo-1511988617509-a57c8a288659?auto=format&fit=crop&w=600&q=80',
            'Health' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=600&q=80',
            'Travel' => 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=600&q=80',
            'Food' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=600&q=80'
        ];

        foreach ($cats as $name => $image) {
            $categories->push(Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => "Explore the latest in $name",
                'image' => $image,
            ]));
        }

        // Posts with Category-Specific Images
        $posts = collect();
        for ($i = 1; $i <= 10; $i++) {
            $user = $users->random();
            $category = $categories->random(); // Randomly pick one of the created categories
            $title = "The Future of {$category->name}: Trend $i";

            // Map Category Name to a relevant Unsplash Image Keyword/Collection
            $postImage = match ($category->name) {
                'Technology' => 'https://images.unsplash.com/photo-1488590528505-98d2b5aba04b?auto=format&fit=crop&w=800&q=80',
                'Lifestyle' => 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=800&q=80',
                'Health' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=800&q=80',
                'Travel' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=800&q=80',
                'Food' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80',
                default => 'https://images.unsplash.com/photo-1499750310159-5b5f09692c6f?auto=format&fit=crop&w=800&q=80',
            };

            // Allow variety within same category using different query params if desired, 
            // but for stability, we can stick to high-quality specific URLs or varied keyword searches.
            // A simple "random" trick for Unsplash source API is often used, but specific URLs are more reliable.
            // Let's use Source API with keyword to get variety.
            $postImage = "https://source.unsplash.com/800x600/?" . strtolower($category->name) . "," . $i;
            // UPDATE: source.unsplash.com is deprecated/unreliable. Let's use a predefined list or reliable randomizer.
            // For robustness, I'll use a specific set of high-quality images per category to ensure they work.

            $images = [
                'Technology' => [
                    'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=800&q=80'
                ],
                'Lifestyle' => [
                    'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80'
                ],
                'Health' => [
                    'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1549576490-b0b4831ef60a?auto=format&fit=crop&w=800&q=80'
                ],
                'Travel' => [
                    'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1503220317375-aaad6143d41b?auto=format&fit=crop&w=800&q=80'
                ],
                'Food' => [
                    'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=800&q=80'
                ]
            ];

            $postImage = $images[$category->name][$i % 2];

            $posts->push(Post::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => $title,
                'slug' => Str::slug($title) . '-' . $i,
                'content' => "
                    <p class='mb-4'>This is the content for post $i in the category <strong>{$category->name}</strong>. Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                    <p class='mb-4'>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    <h3 class='text-xl font-bold mb-2'>Why this matters</h3>
                    <p class='mb-4'>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident.</p>
                ",
                'image' => $postImage,
                'status' => 'published',
                'published_at' => now(),
            ]));
        }

        // Comments & Likes
        foreach ($posts as $post) {
            // Likes (random 0-5)
            $likers = $users->random(rand(0, 5));
            foreach ($likers as $liker) {
                Like::firstOrCreate([
                    'user_id' => $liker->id,
                    'post_id' => $post->id,
                ]);
            }

            // Comments
            $commenters = $users->random(rand(1, 4));
            foreach ($commenters as $commenter) {
                $comment = Comment::create([
                    'user_id' => $commenter->id,
                    'post_id' => $post->id,
                    'content' => "Great post! I really enjoyed reading about this topic.",
                ]);

                // Reply
                if (rand(0, 1)) {
                    Comment::create([
                        'user_id' => $users->except($commenter->id)->random()->id,
                        'post_id' => $post->id,
                        'parent_id' => $comment->id,
                        'content' => "I agree with @{$commenter->name}! Very insightful.",
                    ]);
                }
            }
        }
    }
}
