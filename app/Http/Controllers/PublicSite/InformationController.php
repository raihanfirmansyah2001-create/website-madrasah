<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Document;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\AcademicProgram;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InformationController extends Controller
{
    public function posts(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $catSlug = $request->query('kategori');

        $posts = Post::with('category')
            ->published()
            ->when($q, fn ($query) => $query->where(fn ($sub) => $sub->whereLike('title', "%$q%")->orWhereLike('excerpt', "%$q%")))
            ->when($catSlug, fn ($query) => $query->whereHas('category', fn ($c) => $c->where('slug', $catSlug)))
            ->paginate(9)
            ->withQueryString();

        $categories = Category::where('module_type', 'post')->orderBy('name')->get();

        return view('pages.posts.index', compact('posts', 'categories', 'q', 'catSlug'));
    }

    public function showPost(string $slug): View
    {
        $post = Post::with('category')->where('slug', $slug)->where('status', 'published')->firstOrFail();
        $post->increment('views_count');

        $relatedPosts = Post::with('category')
            ->published()
            ->where('id', '!=', $post->id)
            ->take(3)
            ->get();

        return view('pages.posts.show', compact('post', 'relatedPosts'));
    }

    public function announcements(Request $request): View
    {
        $status = $request->query('status');
        $announcements = Announcement::with('category')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_date')
            ->paginate(8)
            ->withQueryString();

        return view('pages.announcements.index', compact('announcements', 'status'));
    }

    public function agendas(Request $request): View
    {
        $catSlug = $request->query('kategori');
        $agendas = Agenda::with('category')
            ->published()
            ->when($catSlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $catSlug)))
            ->paginate(10)
            ->withQueryString();

        $categories = Category::where('module_type', 'agenda')->orderBy('name')->get();

        return view('pages.agendas.index', compact('agendas', 'categories', 'catSlug'));
    }

    public function photos(Request $request): View
    {
        $catSlug = $request->query('kategori');
        $photos = Gallery::with('category')
            ->where('media_type', 'photo')
            ->published()
            ->when($catSlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $catSlug)))
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('module_type', 'gallery')->orderBy('id')->get();

        return view('pages.gallery.photos', compact('photos', 'categories', 'catSlug'));
    }

    public function videos(): View
    {
        $videos = Gallery::with('category')
            ->where('media_type', 'video')
            ->published()
            ->paginate(9);

        return view('pages.gallery.videos', compact('videos'));
    }

    public function documents(Request $request): View
    {
        $catSlug = $request->query('kategori');
        $documents = Document::with('category')
            ->published()
            ->when($catSlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $catSlug)))
            ->paginate(10)
            ->withQueryString();

        $categories = Category::where('module_type', 'document')->orderBy('name')->get();

        return view('pages.documents.index', compact('documents', 'categories', 'catSlug'));
    }

    public function downloadDocument(Document $document)
    {
        if (! $document->is_published || ! Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'Dokumen tidak tersedia.');
        }

        $document->increment('download_count');

        return Storage::disk('public')->download(
            $document->file_path,
            str($document->slug)->append('.'.$document->file_ext)->toString()
        );
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $posts = $q !== ''
            ? Post::with('category')->published()->where(fn ($sub) => $sub->whereLike('title', "%$q%")->orWhereLike('excerpt', "%$q%"))->take(6)->get()
            : collect();

        $announcements = $q !== ''
            ? Announcement::with('category')->active()->where(fn ($sub) => $sub->whereLike('title', "%$q%")->orWhereLike('summary', "%$q%"))->take(5)->get()
            : collect();

        $programs = $q !== ''
            ? AcademicProgram::active()->where(fn ($sub) => $sub->whereLike('title', "%$q%")->orWhereLike('short_description', "%$q%"))->take(6)->get()
            : collect();

        $teachers = $q !== ''
            ? Teacher::active()->where(fn ($sub) => $sub->whereLike('full_name', "%$q%")->orWhereLike('position', "%$q%"))->take(6)->get()
            : collect();

        return view('pages.search', compact('q', 'posts', 'announcements', 'programs', 'teachers'));
    }
}
