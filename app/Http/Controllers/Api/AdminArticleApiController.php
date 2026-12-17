<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class AdminArticleApiController extends Controller
{
    private function serializeArticle(Article $article): array
    {
        return [
            'id' => $article->id,
            'user_id' => $article->user_id,
            'title' => $article->title,
            'description' => $article->body,
            'content' => $article->body,
            'body' => $article->body,
            'status' => $article->status,
            'admin_note' => $article->admin_note,
            'created_at' => $article->created_at,
            'updated_at' => $article->updated_at,
            'author' => $article->relationLoaded('user') ? $article->user : null,
        ];
    }

    public function index(Request $request)
    {
        $query = Article::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $articles = $query->paginate(15);
        $articles->getCollection()->transform(fn ($article) => $this->serializeArticle($article));

        return response()->json([
            'success' => true,
            'message' => 'Articles retrieved successfully.',
            'data' => $articles,
        ]);
    }

    public function pending()
    {
        return $this->statusList(Article::STATUS_PENDING, 'Pending');
    }

    public function approved()
    {
        return $this->statusList(Article::STATUS_APPROVED, 'Approved');
    }

    public function rejected()
    {
        return $this->statusList(Article::STATUS_REJECTED, 'Rejected');
    }

    private function statusList(string $status, string $label)
    {
        $articles = Article::with('user')->where('status', $status)->latest()->paginate(15);
        $articles->getCollection()->transform(fn ($article) => $this->serializeArticle($article));

        return response()->json([
            'success' => true,
            'message' => $label.' articles retrieved successfully.',
            'data' => $articles,
        ]);
    }

    public function approve(Request $request, Article $article)
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string'],
        ]);

        $article->update([
            'status' => Article::STATUS_APPROVED,
            'admin_note' => $validated['admin_note'] ?? $article->admin_note,
        ]);

        $article->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Article approved successfully.',
            'data' => $this->serializeArticle($article),
        ]);
    }

    public function reject(Request $request, Article $article)
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string'],
        ]);

        $article->update([
            'status' => Article::STATUS_REJECTED,
            'admin_note' => $validated['admin_note'] ?? $article->admin_note,
        ]);

        $article->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Article rejected successfully.',
            'data' => $this->serializeArticle($article),
        ]);
    }
}
