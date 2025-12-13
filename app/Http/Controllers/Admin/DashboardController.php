<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Admins see all stats, regular users see only their own
        if ($user->isAdmin()) {
            $stats = [
                'categories' => Category::count(),
                'posts' => Post::count(),
                'published_posts' => Post::where('status', 'published')->count(),
                'draft_posts' => Post::where('status', 'draft')->count(),
            ];
        } else {
            $stats = [
                'categories' => Category::count(),
                'posts' => Post::where('user_id', $user->id)->count(),
                'published_posts' => Post::where('user_id', $user->id)->where('status', 'published')->count(),
                'draft_posts' => Post::where('user_id', $user->id)->where('status', 'draft')->count(),
            ];
        }

        return view('admin.dashboard', compact('stats'));
    }
}
