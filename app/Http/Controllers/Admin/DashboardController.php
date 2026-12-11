<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\PpdbRegistration;
use App\Models\Teacher;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPpdb = PpdbRegistration::count();
        $weeklyPpdb = PpdbRegistration::where('created_at', '>=', now()->subDays(7))->count();
        $totalPublishedPosts = Post::where('status', 'published')->count();
        $monthlyPosts = Post::where('status', 'published')->whereMonth('published_at', now()->month)->whereYear('published_at', now()->year)->count();
        $activeAnnouncements = Announcement::where('status', 'active')->count();
        $totalTeachers = Teacher::where('is_active', true)->count();
        $unreadMessages = ContactMessage::where('status', 'unread')->count();

        $latestPosts = Post::with('category')->latest('created_at')->take(5)->get();
        $latestPpdb = PpdbRegistration::with('period')->latest('created_at')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPpdb',
            'weeklyPpdb',
            'totalPublishedPosts',
            'monthlyPosts',
            'activeAnnouncements',
            'totalTeachers',
            'unreadMessages',
            'latestPosts',
            'latestPpdb'
        ));
    }
}
