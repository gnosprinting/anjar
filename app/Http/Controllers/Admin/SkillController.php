<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(): View
    {
        return view('admin.skills.index', [
            'skills' => Skill::query()->with('category')->orderBy('sort_order')->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.skills.form', [
            'skill' => new Skill,
            'categories' => SkillCategory::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_visible'] = $request->boolean('is_visible');
        Skill::create($data);

        return to_route('admin.skills.index')->with('success', 'Keahlian berhasil ditambahkan.');
    }

    public function edit(Skill $skill): View
    {
        return view('admin.skills.form', [
            'skill' => $skill,
            'categories' => SkillCategory::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Skill $skill): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_visible'] = $request->boolean('is_visible');
        $skill->update($data);

        return to_route('admin.skills.index')->with('success', 'Keahlian berhasil diperbarui.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();

        return to_route('admin.skills.index')->with('success', 'Keahlian berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'skill_category_id' => ['nullable', 'integer', 'exists:skill_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'proficiency' => ['required', 'integer', 'between:0,100'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_visible' => ['nullable', 'boolean'],
        ], [], [
            'skill_category_id' => 'kategori keahlian',
            'name' => 'nama keahlian',
            'proficiency' => 'level kemampuan',
            'sort_order' => 'urutan',
        ]);
    }
}
