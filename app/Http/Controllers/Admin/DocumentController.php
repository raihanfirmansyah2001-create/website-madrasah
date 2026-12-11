<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function index(): View
    {
        $documents = Document::with('category')->latest('published_date')->latest('id')->paginate(10);
        $categories = Category::where('module_type', 'document')->orderBy('name')->get();

        return view('admin.documents.index', compact('documents', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'published_date' => ['nullable', 'date'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx', 'max:10240'],
        ]);

        $uploaded = $request->file('file');
        $path = MediaService::storePublicFile($uploaded, 'documents', $data['title']);
        $ext = strtolower($uploaded->getClientOriginalExtension() ?: 'pdf');

        $doc = Document::create([
            'category_id' => $data['category_id'],
            'uploaded_by' => Auth::id(),
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title']),
            'description' => $data['description'] ?? null,
            'file_path' => $path,
            'file_ext' => $ext,
            'file_size_kb' => max(1, (int) ceil(($uploaded->getSize() ?: 1024) / 1024)),
            'published_date' => $data['published_date'] ?? now()->toDateString(),
            'is_published' => $request->boolean('is_published', true),
        ]);

        ActivityLogger::log('document.create', "Mengunggah dokumen resmi: {$doc->title}", $doc);

        return redirect()->route('admin.documents.index')->with('success', 'Dokumen resmi berhasil diunggah.');
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'published_date' => ['nullable', 'date'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx', 'max:10240'],
        ]);

        $filePath = $document->file_path;
        $ext = $document->file_ext;
        $sizeKb = $document->file_size_kb;

        if ($request->hasFile('file')) {
            MediaService::deletePublicPath($document->file_path);
            $uploaded = $request->file('file');
            $filePath = MediaService::storePublicFile($uploaded, 'documents', $data['title']);
            $ext = strtolower($uploaded->getClientOriginalExtension() ?: 'pdf');
            $sizeKb = max(1, (int) ceil(($uploaded->getSize() ?: 1024) / 1024));
        }

        $document->update([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title'], $document->id),
            'description' => $data['description'] ?? null,
            'file_path' => $filePath,
            'file_ext' => $ext,
            'file_size_kb' => $sizeKb,
            'published_date' => $data['published_date'] ?? $document->published_date,
            'is_published' => $request->boolean('is_published'),
        ]);

        ActivityLogger::log('document.update', "Memperbarui dokumen: {$document->title}", $document);

        return redirect()->route('admin.documents.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        ActivityLogger::log('document.delete', "Menghapus dokumen: {$document->title}", $document);
        MediaService::deletePublicPath($document->file_path);
        $document->delete();

        return redirect()->route('admin.documents.index')->with('success', 'Dokumen berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'dokumen';
        $slug = $base;
        $i = 1;
        while (Document::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "$base-$i";
            $i++;
        }

        return $slug;
    }
}
