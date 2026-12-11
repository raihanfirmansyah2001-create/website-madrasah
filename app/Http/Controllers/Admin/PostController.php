<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MediaFile;
use App\Models\Post;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizer;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $query = Post::with(['category', 'author'])->latest('created_at');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->whereLike('title', "%$search%");
        }
        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', $categoryId);
        }
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $posts = $query->paginate(10)->withQueryString();
        $categories = Category::where('module_type', 'post')->orderBy('name')->get();

        return view('admin.posts.index', compact('posts', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::where('module_type', 'post')->orderBy('name')->get();
        $mediaFiles = MediaFile::latest()->take(24)->get();

        return view('admin.posts.form', [
            'post' => new Post(['status' => 'published', 'author_display_name' => 'Tim Humas Madrasah']),
            'categories' => $categories,
            'mediaFiles' => $mediaFiles,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePost($request);
        $slug = $this->uniqueSlug($validated['title']);

        $thumbnailPath = $validated['existing_thumbnail'] ?? null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = MediaService::storePublicFile($request->file('thumbnail'), 'posts', $validated['title']);
        }

        $status = $request->input('submit_action') === 'draft' ? 'draft' : ($validated['status'] ?? 'published');

        $post = Post::create([
            'category_id' => $validated['category_id'],
            'author_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => ! empty($validated['excerpt']) ? $validated['excerpt'] : Str::limit(strip_tags($validated['content']), 180),
            'content' => HtmlSanitizer::clean($validated['content']),
            'author_display_name' => ! empty($validated['author_display_name']) ? $validated['author_display_name'] : 'Tim Humas Madrasah',
            'thumbnail_path' => $thumbnailPath,
            'status' => $status,
            'published_at' => $validated['published_at'] ?? now(),
            'meta_description' => ! empty($validated['excerpt']) ? $validated['excerpt'] : Str::limit(strip_tags($validated['content']), 160),
        ]);

        ActivityLogger::log('post.create', "Menambahkan berita: {$post->title}", $post);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil disimpan.');
    }

    public function edit(Post $post): View
    {
        $categories = Category::where('module_type', 'post')->orderBy('name')->get();
        $mediaFiles = MediaFile::latest()->take(24)->get();

        return view('admin.posts.form', compact('post', 'categories', 'mediaFiles'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $this->validatePost($request);

        $thumbnailPath = $post->thumbnail_path;
        if (! empty($validated['existing_thumbnail'])) {
            $thumbnailPath = $validated['existing_thumbnail'];
        }
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = MediaService::storePublicFile($request->file('thumbnail'), 'posts', $validated['title']);
        }

        $status = $request->input('submit_action') === 'draft'
            ? 'draft'
            : ($request->input('submit_action') === 'publish' ? 'published' : ($validated['status'] ?? $post->status));

        $post->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title'], $post->id),
            'excerpt' => ! empty($validated['excerpt']) ? $validated['excerpt'] : Str::limit(strip_tags($validated['content']), 180),
            'content' => HtmlSanitizer::clean($validated['content']),
            'author_display_name' => ! empty($validated['author_display_name']) ? $validated['author_display_name'] : 'Tim Humas Madrasah',
            'thumbnail_path' => $thumbnailPath,
            'status' => $status,
            'published_at' => $validated['published_at'] ?? $post->published_at ?? now(),
            'meta_description' => ! empty($validated['excerpt']) ? $validated['excerpt'] : Str::limit(strip_tags($validated['content']), 160),
        ]);

        ActivityLogger::log('post.update', "Memperbarui berita: {$post->title}", $post);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        ActivityLogger::log('post.delete', "Menghapus berita: {$post->title}", $post);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil dihapus.');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:220'],
            'category_id' => ['required', 'exists:categories,id'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'author_display_name' => ['nullable', 'string', 'max:120'],
            'published_at' => ['nullable', 'date'],
            'status' => ['nullable', 'in:draft,published'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'existing_thumbnail' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'berita';
        $slug = $base;
        $i = 1;

        while (Post::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "$base-$i";
            $i++;
        }

        return $slug;
    }
}
