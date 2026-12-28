<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Project;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'projectCount' => Project::query()->where('is_published', true)->count(),
            'experienceCount' => Experience::query()->where('is_visible', true)->count(),
            'unreadCount' => ContactMessage::query()->whereNull('read_at')->count(),
            'projects' => Project::query()->latest()->limit(5)->get(),
        ]);
    }
}
