<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Category;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function index(): View
    {
        $agendas = Agenda::with('category')->orderByDesc('event_date')->paginate(10);

        return view('admin.agendas.index', compact('agendas'));
    }

    public function create(): View
    {
        $categories = Category::where('module_type', 'agenda')->orderBy('name')->get();

        return view('admin.agendas.form', [
            'agenda' => new Agenda(['is_published' => true, 'badge_color' => 'navy', 'event_date' => now()]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAgenda($request);

        $agenda = Agenda::create([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title']),
            'event_date' => $data['event_date'],
            'end_date' => $data['end_date'] ?? null,
            'time_label' => $data['time_label'],
            'location' => $data['location'],
            'description' => $data['description'] ?? null,
            'badge_color' => $data['badge_color'],
            'is_published' => $request->boolean('is_published', true),
        ]);

        ActivityLogger::log('agenda.create', "Menambahkan agenda: {$agenda->title}", $agenda);

        return redirect()->route('admin.agendas.index')->with('success', 'Agenda kegiatan berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda): View
    {
        $categories = Category::where('module_type', 'agenda')->orderBy('name')->get();

        return view('admin.agendas.form', compact('agenda', 'categories'));
    }

    public function update(Request $request, Agenda $agenda): RedirectResponse
    {
        $data = $this->validateAgenda($request);

        $agenda->update([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title'], $agenda->id),
            'event_date' => $data['event_date'],
            'end_date' => $data['end_date'] ?? null,
            'time_label' => $data['time_label'],
            'location' => $data['location'],
            'description' => $data['description'] ?? null,
            'badge_color' => $data['badge_color'],
            'is_published' => $request->boolean('is_published'),
        ]);

        ActivityLogger::log('agenda.update', "Memperbarui agenda: {$agenda->title}", $agenda);

        return redirect()->route('admin.agendas.index')->with('success', 'Agenda kegiatan berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda): RedirectResponse
    {
        ActivityLogger::log('agenda.delete', "Menghapus agenda: {$agenda->title}", $agenda);
        $agenda->delete();

        return redirect()->route('admin.agendas.index')->with('success', 'Agenda kegiatan berhasil dihapus.');
    }

    private function validateAgenda(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:220'],
            'category_id' => ['required', 'exists:categories,id'],
            'event_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:event_date'],
            'time_label' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'badge_color' => ['required', 'in:navy,royal,teal,gold'],
        ]);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'agenda';
        $slug = $base;
        $i = 1;
        while (Agenda::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "$base-$i";
            $i++;
        }

        return $slug;
    }
}
