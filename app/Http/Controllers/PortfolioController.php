<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\ProfileSetting;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SkillCategory;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('portfolio.home', [
            'profile' => ProfileSetting::query()->first(),
            'projects' => Project::query()->where('is_published', true)->orderByDesc('is_featured')->orderBy('sort_order')->latest()->get(),
            'experiences' => Experience::query()->where('is_visible', true)->orderByDesc('started_on')->get(),
            'skillCategories' => SkillCategory::query()
                ->where('is_visible', true)
                ->whereHas('skills', fn ($query) => $query->where('is_visible', true))
                ->with(['skills' => fn ($query) => $query->where('is_visible', true)->orderBy('sort_order')->orderBy('name')])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
            'uncategorizedSkills' => Skill::query()
                ->whereNull('skill_category_id')
                ->where('is_visible', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function showProject(string $slug)
    {
        $project = Project::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('portfolio.project', compact('project'));
    }
}
