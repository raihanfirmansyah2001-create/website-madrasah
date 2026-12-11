<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\SiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::getAllCached();
        $programs = AcademicProgram::active()->where('show_on_home', true)->take(6)->get();
        $announcements = Announcement::with('category')->active()->take(3)->get();
        $posts = Post::with('category')->published()->take(3)->get();
        $galleryPhotos = Gallery::with('category')
            ->where('media_type', 'photo')
            ->where('show_on_home', true)
            ->published()
            ->take(6)
            ->get();
        $galleryCategories = Category::where('module_type', 'gallery')->orderBy('id')->get();

        return view('pages.home', compact(
            'settings',
            'programs',
            'announcements',
            'posts',
            'galleryPhotos',
            'galleryCategories'
        ));
    }
}
