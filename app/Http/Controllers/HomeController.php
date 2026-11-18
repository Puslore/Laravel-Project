<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;

class HomeController extends Controller
{
    public function __invoke()
    {
        $posts = Post::published()->with('category', 'tags')->latest()->take(5)->get();
        $categories = Category::withCount('posts')->get();

        return view('home', compact('posts', 'categories'));
    }
}
