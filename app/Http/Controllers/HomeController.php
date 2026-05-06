<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->latest()->paginate(10);
        $stories = []; // you can fetch stories from a `Story` model
        $suggestions = User::where('id', '!=', auth()->id())->limit(5)->get();

        return view('home', compact('posts', 'stories', 'suggestions'));
    }
}
