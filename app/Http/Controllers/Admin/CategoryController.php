<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $module = $request->query('module_type');
        $categories = Category::when($module, fn ($q) => $q->where('module_type', $module))
            ->orderBy('module_type')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories', 'module'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'module_type' => ['required', 'in:post,announcement,agenda,gallery,document'],
            'name' => ['required', 'string', 'max:100'],
            'badge_style' => ['required', 'in:gold,blue,teal,navy'],
        ]);

        $slug = Str::slug($data['name']) ?: 'kategori';
        $exists = Category::where('module_type', $data['module_type'])->where('slug', $slug)->exists();
        if ($exists) {
            return back()->withErrors(['name' => 'Kategori dengan nama tersebut sudah ada pada modul ini.']);
        }

        $category = Category::create([
            'module_type' => $data['module_type'],
            'name' => $data['name'],
            'slug' => $slug,
            'badge_style' => $data['badge_style'],
        ]);

        ActivityLogger::log('category.create', "Menambahkan kategori {$category->name} ({$category->module_type})", $category);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'badge_style' => ['required', 'in:gold,blue,teal,navy'],
        ]);

        $slug = Str::slug($data['name']) ?: 'kategori';
        $exists = Category::where('module_type', $category->module_type)
            ->where('slug', $slug)
            ->where('id', '!=', $category->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['name' => 'Nama kategori sudah digunakan pada modul ini.']);
        }

        $category->update([
            'name' => $data['name'],
            'slug' => $slug,
            'badge_style' => $data['badge_style'],
        ]);

        ActivityLogger::log('category.update', "Memperbarui kategori {$category->name}", $category);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $inUse = $category->posts()->exists()
            || $category->announcements()->exists()
            || $category->agendas()->exists()
            || $category->galleries()->exists()
            || $category->documents()->exists();

        if ($inUse) {
            return back()->withErrors(['category' => 'Kategori tidak dapat dihapus karena masih digunakan oleh konten.']);
        }

        ActivityLogger::log('category.delete', "Menghapus kategori {$category->name}", $category);
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
