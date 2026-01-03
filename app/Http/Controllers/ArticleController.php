<?php

namespace App\Http\Controllers;

use App\Enums\Permissions;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ArticleController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new Middleware(middleware: 'permission:' . Permissions::VIEW_ARTICLES->value, only: ['index', 'show']),
            new Middleware(middleware: 'permission:' . Permissions::CREATE_ARTICLES->value, only: ['create', 'store']),
            new Middleware(middleware: 'permission:' . Permissions::EDIT_ARTICLES->value, only: ['edit', 'update']),
            new Middleware(middleware: 'permission:' . Permissions::DELETE_ARTICLES->value, only: ['destroy']),
        ];
    }

    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function show(Article $article)
    {
        return view('articles.show', ['article' => $article]);
    }

    public function edit(Article $article)
    {
        return view('articles.edit', ['article' => $article]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:5|max:255',
            'content' => 'nullable|string',
            'author' => 'required|string|max:255',
        ]);

        $article = Article::create($validated);

        return redirect()->route('articles.index', $article);
    }


    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:5|max:255',
            'content' => 'nullable|string',
            'author' => 'required|string|max:255',
        ]);

        $article->update($validated);

        return redirect()->route('articles.index', $article);
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Article deleted successfully.');
    }
}
