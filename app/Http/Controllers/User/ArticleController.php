<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'user']);
    }

    public function dashboard()
    {
        $articles = Article::where('user_id', auth()->id())
                           ->latest()
                           ->paginate(10);

        return view('user.dashboard', compact('articles'));
    }

    public function index()
    {
        $articles = Article::where('user_id', auth()->id())
                           ->latest()
                           ->paginate(10);

        return view('user.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('user.articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        Article::create([
            'user_id' => auth()->id(),
            'title'   => $request->title,
            'body'    => $request->body,
            'status'  => Article::STATUS_PENDING,
        ]);

        return redirect()->route('user.articles.index')
                         ->with('success', 'Article submitted successfully.');
    }

    public function show(Article $article)
    {
        abort_if($article->user_id !== auth()->id(), 403);

        return view('user.articles.show', compact('article'));
    }
}
