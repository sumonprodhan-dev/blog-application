<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPosts = Post::where('status', 'published')->latest()->take(6)->get();
        // $featuredPosts = Post::with(['category', 'user'])
        //     ->latest()
        //     ->take(3)
        //     ->get();

        $categories = Category::withCount('posts')->take(4)->get();

        return view('pages.welcome', compact('featuredPosts', 'categories'));
    }

    public function blog(Request $request)
    {
        $search = $request->query('search');

        $posts = Post::with(['category', 'user'])
            ->where('status', 'published')

            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $categories = Category::withCount('posts')->latest()->take(6)->get();

        return view('pages.blog', compact('posts', 'categories'));
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)->first();

        if (!$post) {
            return "Database-e ei slug-er kono post nei! Apnar deya slug: " . $slug;
        }

        $categories = Category::withCount('posts')->latest()->take(6)->get();
        $recent_posts = Post::latest()->take(3)->get();

        return view('pages.blogdetails', compact('post', 'categories', 'recent_posts'));
    }


    public function categoryPosts($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $posts = Post::with(['user', 'category'])
            ->where('category_id', $category->id)
            ->where('status', 'published')
            ->latest()
            ->paginate(9);

        $categories = Category::withCount(['posts' => function ($query) {
            $query->where('status', 'published');
        }])->get();

        $recent_posts = Post::where('status', 'published')->latest()->take(5)->get();

        return view('pages.blog', compact('category', 'posts', 'categories', 'recent_posts'));
    }
}
