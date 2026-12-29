<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\ProfileSetting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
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
        app()->setLocale('id');
        Carbon::setLocale('id');
        Paginator::useBootstrapFive();

        View::composer('layouts.app', function ($view): void {
            $view->with('profile', ProfileSetting::query()->first());
            $view->with('hasExperiences', Experience::query()->where('is_visible', true)->exists());
        });

        View::composer('layouts.admin', function ($view): void {
            $view->with('adminUnreadCount', ContactMessage::query()->whereNull('read_at')->count());
        });
    }
}
