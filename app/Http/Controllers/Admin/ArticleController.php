<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $articles = Article::with('user')->latest()->paginate(15);
        return view('admin.articles.index', compact('articles'));
    }

    public function show(Article $article)
    {
        $article->load('user');
        return view('admin.articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'body'       => 'required|string',
            'admin_note' => 'nullable|string',
        ]);

        $article->update([
            'title'      => $request->title,
            'body'       => $request->body,
            'admin_note' => $request->admin_note,
            'status'     => 'approved',
        ]);

        return redirect()->route('admin.articles.index')
                         ->with('success', 'Article approved successfully.');
    }

    public function reject(Article $article)
    {
        $article->update([
            'status' => Article::STATUS_REJECTED,
        ]);

        return redirect()->route('admin.articles.index')
                         ->with('success', 'Article rejected successfully.');
    }

    public function approve(Article $article)
    {
        $article->update([
            'status' => Article::STATUS_APPROVED,
        ]);

        return redirect()->back()
                         ->with('success', 'Article approved successfully.');
    }
}
