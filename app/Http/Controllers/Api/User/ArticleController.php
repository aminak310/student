<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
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

    public function published()
    {
        $articles = Article::with('user')
            ->where('status', Article::STATUS_APPROVED)
            ->latest()
            ->paginate(15);

        $articles->getCollection()->transform(fn ($article) => $this->serializeArticle($article));

        return response()->json([
            'success' => true,
            'message' => 'Published articles retrieved successfully.',
            'data' => $articles,
        ]);
    }

    public function index(Request $request)
    {
        $articles = Article::with('user')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        $articles->getCollection()->transform(fn ($article) => $this->serializeArticle($article));

        return response()->json([
            'success' => true,
            'message' => 'My articles retrieved successfully.',
            'data' => $articles,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'required_without_all:content,body'],
            'content' => ['nullable', 'string', 'required_without_all:description,body'],
            'body' => ['nullable', 'string', 'required_without_all:description,content'],
        ]);

        $body = $validated['description'] ?? $validated['content'] ?? $validated['body'];

        $article = Article::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'body' => $body,
            'status' => Article::STATUS_PENDING,
        ]);

        $article->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Article created successfully.',
            'data' => $this->serializeArticle($article),
        ], 201);
    }

    public function show(Request $request, Article $article)
    {
        if ((int) $article->user_id !== (int) $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. You can only view your own articles.',
                'data' => null,
            ], 403);
        }

        $article->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Article retrieved successfully.',
            'data' => $this->serializeArticle($article),
        ]);
    }

    public function update(Request $request, Article $article)
    {
        if ((int) $article->user_id !== (int) $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. You can only update your own articles.',
                'data' => null,
            ], 403);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
        ]);

        if (array_key_exists('description', $validated) || array_key_exists('content', $validated) || array_key_exists('body', $validated)) {
            $validated['body'] = $validated['description'] ?? $validated['content'] ?? $validated['body'];
        }

        $article->update([
            'title' => $validated['title'] ?? $article->title,
            'body' => $validated['body'] ?? $article->body,
        ]);

        $article->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Article updated successfully.',
            'data' => $this->serializeArticle($article),
        ]);
    }

    public function destroy(Request $request, Article $article)
    {
        if ((int) $article->user_id !== (int) $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. You can only delete your own articles.',
                'data' => null,
            ], 403);
        }

        $article->delete();

        return response()->json([
            'success' => true,
            'message' => 'Article deleted successfully.',
            'data' => null,
        ]);
    }

    public function submit(Request $request, Article $article)
    {
        if ((int) $article->user_id !== (int) $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. You can only submit your own articles.',
                'data' => null,
            ], 403);
        }

        $article->update(['status' => Article::STATUS_PENDING]);

        return response()->json([
            'success' => true,
            'message' => 'Article submitted for admin approval.',
            'data' => $this->serializeArticle($article->fresh()),
        ]);
    }
}
