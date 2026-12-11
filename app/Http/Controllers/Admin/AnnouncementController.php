<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Category;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizer;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Announcement::with('category')->orderByDesc('is_pinned')->orderByDesc('published_date');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $announcements = $query->paginate(10)->withQueryString();

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        $categories = Category::where('module_type', 'announcement')->orderBy('name')->get();

        return view('admin.announcements.form', [
            'announcement' => new Announcement(['status' => 'active', 'published_date' => now()]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAnnouncement($request);
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = MediaService::storePublicFile($request->file('attachment'), 'announcements', $data['title']);
        }

        $announcement = Announcement::create([
            'category_id' => $data['category_id'],
            'author_id' => Auth::id(),
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title']),
            'summary' => $data['summary'],
            'content' => HtmlSanitizer::clean($data['content'] ?? null),
            'attachment_path' => $attachmentPath,
            'cta_label' => $data['cta_label'] ?? null,
            'cta_url' => $data['cta_url'] ?? null,
            'valid_until' => $data['valid_until'] ?? null,
            'status' => $data['status'],
            'is_pinned' => $request->boolean('is_pinned'),
            'published_date' => $data['published_date'],
        ]);

        ActivityLogger::log('announcement.create', "Menambahkan pengumuman: {$announcement->title}", $announcement);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil disimpan.');
    }

    public function edit(Announcement $announcement): View
    {
        $categories = Category::where('module_type', 'announcement')->orderBy('name')->get();

        return view('admin.announcements.form', compact('announcement', 'categories'));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $data = $this->validateAnnouncement($request);
        $attachmentPath = $announcement->attachment_path;
        if ($request->hasFile('attachment')) {
            MediaService::deletePublicPath($announcement->attachment_path);
            $attachmentPath = MediaService::storePublicFile($request->file('attachment'), 'announcements', $data['title']);
        }

        $announcement->update([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title'], $announcement->id),
            'summary' => $data['summary'],
            'content' => HtmlSanitizer::clean($data['content'] ?? null),
            'attachment_path' => $attachmentPath,
            'cta_label' => $data['cta_label'] ?? null,
            'cta_url' => $data['cta_url'] ?? null,
            'valid_until' => $data['valid_until'] ?? null,
            'status' => $data['status'],
            'is_pinned' => $request->boolean('is_pinned'),
            'published_date' => $data['published_date'],
        ]);

        ActivityLogger::log('announcement.update', "Memperbarui pengumuman: {$announcement->title}", $announcement);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        ActivityLogger::log('announcement.delete', "Menghapus pengumuman: {$announcement->title}", $announcement);
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function validateAnnouncement(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:220'],
            'category_id' => ['required', 'exists:categories,id'],
            'summary' => ['required', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'published_date' => ['required', 'date'],
            'valid_until' => ['nullable', 'date'],
            'status' => ['required', 'in:active,archived'],
            'cta_label' => ['nullable', 'string', 'max:60'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'pengumuman';
        $slug = $base;
        $i = 1;
        while (Announcement::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "$base-$i";
            $i++;
        }

        return $slug;
    }
}
