<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SkillCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SkillCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.skill-categories.index', [
            'categories' => SkillCategory::query()->withCount('skills')->orderBy('sort_order')->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.skill-categories.form', ['category' => new SkillCategory]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_visible'] = $request->boolean('is_visible');
        SkillCategory::create($data);

        return to_route('admin.skill-categories.index')->with('success', 'Kategori keahlian berhasil ditambahkan.');
    }

    public function edit(SkillCategory $category): View
    {
        return view('admin.skill-categories.form', compact('category'));
    }

    public function update(Request $request, SkillCategory $category): RedirectResponse
    {
        $data = $this->validated($request, $category);
        $data['is_visible'] = $request->boolean('is_visible');
        $category->update($data);

        return to_route('admin.skill-categories.index')->with('success', 'Kategori keahlian berhasil diperbarui.');
    }

    public function destroy(SkillCategory $category): RedirectResponse
    {
        $category->delete();

        return to_route('admin.skill-categories.index')->with('success', 'Kategori dihapus; data keahlian tetap tersimpan.');
    }

    private function validated(Request $request, ?SkillCategory $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('skill_categories', 'name')->ignore($category?->id)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_visible' => ['nullable', 'boolean'],
        ], [], [
            'name' => 'nama kategori',
            'sort_order' => 'urutan',
        ]);
    }
}
