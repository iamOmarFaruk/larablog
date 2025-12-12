<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('posts')->get();
        $sliderPosts = Post::with(['category', 'user'])
            ->where('status', 'published')
            ->latest('published_at')
            ->take(5)
            ->get();

        $recentPosts = Post::with(['category', 'user'])
            ->where('status', 'published')
            ->latest('published_at')
            ->take(6)
            ->get();

        return view('home', compact('categories', 'recentPosts', 'sliderPosts'));
    }

    public function show(Post $post) // Route model binding by ID or Slug? Usually Slug.
    {
        // I need to change route definition to use slug or customize resolution.
        // Let's assume slug binding in route.

        $post->load(['category', 'user', 'comments.user', 'comments.replies.user', 'likes']);

        // Related posts
        $relatedPosts = Post::where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->where('status', 'published')
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }

    public function category(Category $category)
    {
        $posts = $category->posts()
            ->with('user')
            ->where('status', 'published')
            ->latest('published_at')
            ->paginate(10);

        return view('categories.show', compact('category', 'posts'));
    }

    public function categoriesEncoded()
    {
        // Just return view with all categories
        $categories = Category::withCount('posts')->get();
        return view('categories.index', compact('categories'));
    }
}
