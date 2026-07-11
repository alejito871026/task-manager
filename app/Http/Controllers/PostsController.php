<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class PostsController extends Controller
{
    public function index(): View
    {
        $posts = [];
        $error = null;

        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->get('https://jsonplaceholder.typicode.com/posts');

            if ($response->failed()) {
                throw new RequestException($response);
            }

            $posts = $response->collect()->take(20)->all();
        } catch (\Throwable) {
            $error = 'No fue posible obtener los posts en este momento. Intenta de nuevo mas tarde.';
        }

        return view('posts.index', compact('posts', 'error'));
    }
}
