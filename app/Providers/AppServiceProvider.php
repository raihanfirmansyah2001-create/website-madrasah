<?php

namespace App\Providers;

use App\Models\AcademicProgram;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\PpdbPeriod;
use App\Models\PpdbRegistration;
use App\Models\SiteSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer(['layouts.public', 'layouts.auth', 'errors.*'], function ($view) {
            if (! Schema::hasTable('site_settings')) {
                return;
            }

            $siteSettings = SiteSetting::getAllCached();
            $navPrograms = Schema::hasTable('academic_programs')
                ? AcademicProgram::active()->take(6)->get()
                : collect();
            $customFooterPages = Schema::hasTable('pages')
                ? Page::published()->where('show_in_footer', true)->take(4)->get()
                : collect();
            $activePpdbPeriod = Schema::hasTable('ppdb_periods')
                ? PpdbPeriod::where('is_active', true)->latest('id')->first()
                : null;

            $view->with(compact('siteSettings', 'navPrograms', 'customFooterPages', 'activePpdbPeriod'));
        });

        View::composer('layouts.admin', function ($view) {
            if (! Schema::hasTable('site_settings')) {
                return;
            }

            $siteSettings = SiteSetting::getAllCached();
            $pendingPpdbCount = Schema::hasTable('ppdb_registrations')
                ? PpdbRegistration::where('status', 'pending')->count()
                : 0;
            $unreadContactCount = Schema::hasTable('contact_messages')
                ? ContactMessage::where('status', 'unread')->count()
                : 0;

            $view->with(compact('siteSettings', 'pendingPpdbCount', 'unreadContactCount'));
        });
    }
}
