<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\OrganizationStructure;
use App\Models\SchoolHistory;
use App\Models\SiteSetting;
use App\Models\VisionMission;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileSettingController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'identity');
        $settings = SiteSetting::getAllCached();
        $histories = SchoolHistory::orderBy('sort_order')->get();
        $visions = VisionMission::orderBy('type')->orderBy('sort_order')->get();
        $structures = OrganizationStructure::orderBy('level')->orderBy('sort_order')->get();
        $facilities = Facility::orderBy('sort_order')->get();

        return view('admin.profile.index', compact(
            'tab',
            'settings',
            'histories',
            'visions',
            'structures',
            'facilities'
        ));
    }

    public function updateIdentity(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nsm_npsn' => ['required', 'string', 'max:120'],
            'accreditation' => ['required', 'string', 'max:150'],
            'curriculum_name' => ['required', 'string', 'max:150'],
            'founded_year' => ['required', 'string', 'max:120'],
            'foundation_name' => ['required', 'string', 'max:150'],
            'principal_name' => ['required', 'string', 'max:150'],
            'principal_title' => ['required', 'string', 'max:150'],
            'greeting_headline' => ['required', 'string', 'max:200'],
            'greeting_p1' => ['required', 'string'],
            'greeting_p2' => ['nullable', 'string'],
            'stat_experience_value' => ['required', 'string', 'max:30'],
            'stat_students_value' => ['required', 'string', 'max:30'],
            'stat_teachers_value' => ['required', 'string', 'max:30'],
            'stat_commitment_value' => ['required', 'string', 'max:30'],
            'principal_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('principal_photo')) {
            $path = MediaService::storePublicFile($request->file('principal_photo'), 'profile', 'Kepala Madrasah');
            SiteSetting::setValue('principal_photo', $path, 'principal_greeting', 'Foto Kepala Madrasah', 'image');
        }

        $mapping = [
            'nsm_npsn' => 'identity',
            'accreditation' => 'identity',
            'curriculum_name' => 'identity',
            'founded_year' => 'identity',
            'foundation_name' => 'identity',
            'principal_name' => 'principal_greeting',
            'principal_title' => 'principal_greeting',
            'greeting_headline' => 'principal_greeting',
            'greeting_p1' => 'principal_greeting',
            'greeting_p2' => 'principal_greeting',
            'stat_experience_value' => 'home_stats',
            'stat_students_value' => 'home_stats',
            'stat_teachers_value' => 'home_stats',
            'stat_commitment_value' => 'home_stats',
        ];

        foreach ($mapping as $key => $group) {
            SiteSetting::setValue($key, $data[$key] ?? '', $group);
        }

        ActivityLogger::log('profile.update', 'Memperbarui identitas lembaga, sambutan kepala, & statistik');

        return redirect()->route('admin.profile.index', ['tab' => 'identity'])->with('success', 'Profil & Sambutan Kepala Madrasah berhasil diperbarui.');
    }

    public function storeHistory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'year_label' => ['required', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'badge_color' => ['required', 'in:navy,royal,teal,gold'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        SchoolHistory::create([
            'year_label' => $data['year_label'],
            'title' => $data['title'],
            'description' => $data['description'],
            'badge_color' => $data['badge_color'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_published' => true,
        ]);

        ActivityLogger::log('history.create', "Menambahkan milestone sejarah: {$data['year_label']}");

        return redirect()->route('admin.profile.index', ['tab' => 'history'])->with('success', 'Milestone sejarah ditambahkan.');
    }

    public function destroyHistory(SchoolHistory $history): RedirectResponse
    {
        $history->delete();

        return redirect()->route('admin.profile.index', ['tab' => 'history'])->with('success', 'Milestone sejarah dihapus.');
    }

    public function storeVisionMission(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:vision,mission,core_value'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'icon_name' => ['nullable', 'string', 'max:80'],
            'accent_color' => ['required', 'in:royal,teal,gold,navy'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        VisionMission::create([
            'type' => $data['type'],
            'title' => $data['title'],
            'description' => $data['description'],
            'icon_name' => ! empty($data['icon_name']) ? $data['icon_name'] : 'menu_book',
            'accent_color' => $data['accent_color'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_published' => true,
        ]);

        return redirect()->route('admin.profile.index', ['tab' => 'vision'])->with('success', 'Item Visi/Misi/Nilai Inti berhasil ditambahkan.');
    }

    public function destroyVisionMission(VisionMission $visionMission): RedirectResponse
    {
        $visionMission->delete();

        return redirect()->route('admin.profile.index', ['tab' => 'vision'])->with('success', 'Item Visi/Misi berhasil dihapus.');
    }

    public function storeStructure(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'level' => ['required', 'in:1,2,3'],
            'unit_label' => ['required', 'string', 'max:100'],
            'person_name' => ['required', 'string', 'max:150'],
            'role_description' => ['nullable', 'string', 'max:200'],
            'accent_color' => ['required', 'in:navy,royal,teal,gold'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = MediaService::storePublicFile($request->file('photo'), 'organization', $data['person_name']);
        }

        OrganizationStructure::create([
            'level' => (int) $data['level'],
            'unit_label' => strtoupper($data['unit_label']),
            'person_name' => $data['person_name'],
            'role_description' => $data['role_description'] ?? null,
            'photo_path' => $photoPath,
            'accent_color' => $data['accent_color'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return redirect()->route('admin.profile.index', ['tab' => 'structure'])->with('success', 'Pengurus struktur organisasi ditambahkan.');
    }

    public function destroyStructure(OrganizationStructure $structure): RedirectResponse
    {
        MediaService::deletePublicPath($structure->photo_path);
        $structure->delete();

        return redirect()->route('admin.profile.index', ['tab' => 'structure'])->with('success', 'Entri struktur organisasi dihapus.');
    }

    public function storeFacility(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string'],
            'capacity_label' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $imgPath = MediaService::storePublicFile($request->file('image'), 'facilities', $data['name']);
        $slug = Str::slug($data['name']).'-'.Str::lower(Str::random(4));

        Facility::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'],
            'capacity_label' => $data['capacity_label'] ?? null,
            'image_path' => $imgPath,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_published' => true,
        ]);

        return redirect()->route('admin.profile.index', ['tab' => 'facilities'])->with('success', 'Fasilitas madrasah berhasil ditambahkan.');
    }

    public function destroyFacility(Facility $facility): RedirectResponse
    {
        MediaService::deletePublicPath($facility->image_path);
        $facility->delete();

        return redirect()->route('admin.profile.index', ['tab' => 'facilities'])->with('success', 'Fasilitas madrasah dihapus.');
    }
}
