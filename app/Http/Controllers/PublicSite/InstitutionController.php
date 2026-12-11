<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Models\Facility;
use App\Models\OrganizationStructure;
use App\Models\Page;
use App\Models\SchoolHistory;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\VisionMission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InstitutionController extends Controller
{
    public function profile(): View
    {
        $settings = SiteSetting::getAllCached();

        return view('pages.profile.index', compact('settings'));
    }

    public function visionMission(): View
    {
        $vision = VisionMission::published()->where('type', 'vision')->first();
        $missions = VisionMission::published()->where('type', 'mission')->get();
        $coreValues = VisionMission::published()->where('type', 'core_value')->get();

        return view('pages.profile.vision-mission', compact('vision', 'missions', 'coreValues'));
    }

    public function history(): View
    {
        $settings = SiteSetting::getAllCached();
        $histories = SchoolHistory::published()->get();

        return view('pages.profile.history', compact('settings', 'histories'));
    }

    public function organization(): View
    {
        $items = OrganizationStructure::active()->get();
        $level1 = $items->where('level', 1);
        $level2 = $items->where('level', 2);
        $level3 = $items->where('level', 3);

        return view('pages.profile.organization', compact('level1', 'level2', 'level3'));
    }

    public function facilities(): View
    {
        $facilities = Facility::published()->get();

        return view('pages.profile.facilities', compact('facilities'));
    }

    public function academic(): View
    {
        $programs = AcademicProgram::active()->get();

        return view('pages.academic.index', compact('programs'));
    }

    public function teachers(Request $request): View
    {
        $category = $request->query('kategori');
        $teachers = Teacher::active()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->paginate(9)
            ->withQueryString();

        return view('pages.teachers.index', compact('teachers', 'category'));
    }

    public function page(string $slug): View
    {
        $page = Page::published()->where('slug', $slug)->firstOrFail();

        return view('pages.custom-page', compact('page'));
    }
}
