<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(Request $request): View
    {
        $query = Teacher::orderBy('sort_order')->orderBy('full_name');
        if ($q = trim((string) $request->query('q', ''))) {
            $query->where(fn ($sub) => $sub->whereLike('full_name', "%$q%")->orWhereLike('position', "%$q%"));
        }
        if ($cat = $request->query('category')) {
            $query->where('category', $cat);
        }

        $teachers = $query->paginate(12)->withQueryString();

        return view('admin.teachers.index', compact('teachers'));
    }

    public function create(): View
    {
        return view('admin.teachers.form', [
            'teacher' => new Teacher(['is_active' => true, 'category' => 'guru', 'sort_order' => 10]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTeacher($request);
        $photoPath = 'images/seed/teacher-male.jpg';
        if ($request->hasFile('photo')) {
            $photoPath = MediaService::storePublicFile($request->file('photo'), 'teachers', $data['full_name']);
        }

        $teacher = Teacher::create([
            'nip' => $data['nip'] ?? null,
            'full_name' => $data['full_name'],
            'position' => $data['position'],
            'category' => $data['category'],
            'specialization' => $data['specialization'] ?? null,
            'bio' => $data['bio'] ?? null,
            'photo_path' => $photoPath,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log('teacher.create', "Menambahkan guru/tendik: {$teacher->full_name}", $teacher);

        return redirect()->route('admin.teachers.index')->with('success', 'Data guru & tenaga kependidikan berhasil ditambahkan.');
    }

    public function edit(Teacher $teacher): View
    {
        return view('admin.teachers.form', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $data = $this->validateTeacher($request);
        $photoPath = $teacher->photo_path;
        if ($request->hasFile('photo')) {
            MediaService::deletePublicPath($teacher->photo_path);
            $photoPath = MediaService::storePublicFile($request->file('photo'), 'teachers', $data['full_name']);
        }

        $teacher->update([
            'nip' => $data['nip'] ?? null,
            'full_name' => $data['full_name'],
            'position' => $data['position'],
            'category' => $data['category'],
            'specialization' => $data['specialization'] ?? null,
            'bio' => $data['bio'] ?? null,
            'photo_path' => $photoPath,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLogger::log('teacher.update', "Memperbarui guru/tendik: {$teacher->full_name}", $teacher);

        return redirect()->route('admin.teachers.index')->with('success', 'Data guru & tenaga kependidikan berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        ActivityLogger::log('teacher.delete', "Menghapus guru/tendik: {$teacher->full_name}", $teacher);
        $teacher->delete();

        return redirect()->route('admin.teachers.index')->with('success', 'Data guru berhasil dihapus.');
    }

    private function validateTeacher(Request $request): array
    {
        return $request->validate([
            'nip' => ['nullable', 'string', 'max:40'],
            'full_name' => ['required', 'string', 'max:160'],
            'position' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:pimpinan,guru,tendik'],
            'specialization' => ['nullable', 'string', 'max:200'],
            'bio' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
