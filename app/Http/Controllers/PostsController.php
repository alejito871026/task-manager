<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class PostsController extends Controller
{
    public function index(): View
    {
        $posts = [];
        $error = null;

        $response = Http::get('https://jsonplaceholder.typicode.com/posts');

        if ($response->successful()) {
            $posts = $response->json();
        } else {
            $error = 'No fue posible obtener los posts en este momento.';
        }

        return view('posts.index', compact('posts', 'error'));
    }
}
