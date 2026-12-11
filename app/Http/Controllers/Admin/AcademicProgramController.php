<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AcademicProgramController extends Controller
{
    public function index(): View
    {
        $programs = AcademicProgram::orderBy('sort_order')->get();

        return view('admin.programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.programs.form', [
            'program' => new AcademicProgram(['icon_name' => 'menu_book', 'icon_theme' => 'blue', 'show_on_home' => true, 'is_active' => true, 'sort_order' => 10]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProgram($request);

        $program = AcademicProgram::create([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title']),
            'short_description' => $data['short_description'],
            'full_description' => $data['full_description'] ?? null,
            'icon_name' => $data['icon_name'],
            'icon_theme' => $data['icon_theme'],
            'show_on_home' => $request->boolean('show_on_home', true),
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log('program.create', "Menambahkan program akademik: {$program->title}", $program);

        return redirect()->route('admin.programs.index')->with('success', 'Program akademik berhasil ditambahkan.');
    }

    public function edit(AcademicProgram $program): View
    {
        return view('admin.programs.form', compact('program'));
    }

    public function update(Request $request, AcademicProgram $program): RedirectResponse
    {
        $data = $this->validateProgram($request);

        $program->update([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title'], $program->id),
            'short_description' => $data['short_description'],
            'full_description' => $data['full_description'] ?? null,
            'icon_name' => $data['icon_name'],
            'icon_theme' => $data['icon_theme'],
            'show_on_home' => $request->boolean('show_on_home'),
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLogger::log('program.update', "Memperbarui program akademik: {$program->title}", $program);

        return redirect()->route('admin.programs.index')->with('success', 'Program akademik berhasil diperbarui.');
    }

    public function destroy(AcademicProgram $program): RedirectResponse
    {
        ActivityLogger::log('program.delete', "Menghapus program akademik: {$program->title}", $program);
        $program->delete();

        return redirect()->route('admin.programs.index')->with('success', 'Program akademik berhasil dihapus.');
    }

    private function validateProgram(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'short_description' => ['required', 'string', 'max:500'],
            'full_description' => ['nullable', 'string'],
            'icon_name' => ['required', 'string', 'max:80'],
            'icon_theme' => ['required', 'in:teal,blue,navy,gold'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'program';
        $slug = $base;
        $i = 1;
        while (AcademicProgram::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "$base-$i";
            $i++;
        }

        return $slug;
    }
}
