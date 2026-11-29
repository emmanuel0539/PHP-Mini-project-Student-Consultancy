<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogPost;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    // Show all blog posts
    public function index()
    {
        $posts = BlogPost::latest()->paginate(10);
        return view('blog.index', compact('posts'));
    }

    // Show single post
    public function show($slug)
    {
        $post = BlogPost::where('slug', $slug)->firstOrFail();
        return view('blog.show', compact('post'));
    }

    // Admin: create blog post form
    public function create()
    {
        return view('admin.blog.create');
    }

    // Admin: store blog post
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        $slug = Str::slug($request->title);

        $image = null;
        if ($request->hasFile('featured_image')) {
            $image = $request->file('featured_image')->store('blog_images', 'public');
        }

        BlogPost::create([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'category' => $request->category,
            'featured_image' => $image,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
        ]);

        return redirect()->back()->with('success', 'Blog post created!');
    }
}
