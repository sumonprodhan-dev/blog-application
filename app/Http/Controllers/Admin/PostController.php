<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class PostController extends Controller
{
    public function dashboard()
    {
        $totalPosts = Post::count();
        $totalCategories = Category::count();
        $totalUsers = User::count();

        $recentPosts = Post::with('category')->latest()->take(5)->get();

        return view('layouts.dashboard.index', compact('totalPosts', 'totalCategories', 'totalUsers', 'recentPosts'));
    }

    public function index()
    {
        $posts = Post::withCount('category')->latest()->paginate(10);
        return view('layouts.dashboard.posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $categories = Category::all();
        return view('layouts.dashboard.posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|max:255',
            'slug'        => 'required|unique:posts,slug',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'      => 'required|in:draft,published', 
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/blogs/'), $imageName);
        }

        Post::create([
            'title'       => $request->title,
            'slug'        => $request->slug,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'image'       => $imageName,
            'user_id'     => auth()->id(),
            'status'      => $request->status,
        ]);

        $message = $request->status == 'published' ? 'Post published successfully!' : 'Post saved as draft!';
        return redirect()->route('admin.posts.index')->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return redirect()->route('admin.posts.index')->with('error', 'Post not found!');
        }

        $categories = Category::all();

        return view('layouts.dashboard.posts.edit', compact('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title'       => 'required',
            'category_id' => 'required',
            'description' => 'required',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'      => 'required|in:draft,published',
        ]);

        $post = Post::findOrFail($id);
        $post->title = $request->title;
        $post->slug = \Illuminate\Support\Str::slug($request->title);
        $post->category_id = $request->category_id;
        $post->description = $request->description;

        $post->status = $request->status;

        if ($request->hasFile('image')) {
            $oldImagePath = public_path('images/blogs/' . $post->image);
            if ($post->image && File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/blogs/'), $imageName);

            $post->image = $imageName;
        }

        $post->save();

        return redirect()->route('admin.posts.index')->with('success', 'Post updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

        if ($post->image) {
            $imagePath = public_path('images/blogs/' . $post->image);

            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        $post->delete();

        return redirect()->back()->with('success', 'Post and its image deleted successfully!');
    }
}
