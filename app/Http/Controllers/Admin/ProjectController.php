<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Support\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.projects.index', ['projects' => Project::query()->orderByDesc('updated_at')->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.projects.form', ['project' => new Project]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        $data['slug'] = Project::uniqueSlug($data['title']);
        $data['tech_stack'] = $this->stack($data['tech_stack'] ?? '');
        $data['cover_image'] = $request->hasFile('cover_image')
            ? ImageOptimizer::storeOptimized($request->file('cover_image'), 'projects', 1440, 960)
            : null;

        Project::create($data);

        return to_route('admin.projects.index')->with('success', 'Proyek berhasil ditambahkan.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        $data['slug'] = Project::uniqueSlug($data['title'], $project->id);
        $data['tech_stack'] = $this->stack($data['tech_stack'] ?? '');

        if ($request->boolean('remove_cover_image') && ! $request->hasFile('cover_image')) {
            if ($project->cover_image) {
                Storage::disk('public')->delete($project->cover_image);
            }
            $data['cover_image'] = null;
        } elseif ($request->hasFile('cover_image')) {
            if ($project->cover_image) {
                Storage::disk('public')->delete($project->cover_image);
            }
            $data['cover_image'] = ImageOptimizer::storeOptimized($request->file('cover_image'), 'projects', 1440, 960);
        }

        $project->update($data);

        return to_route('admin.projects.index')->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        if ($project->cover_image) {
            Storage::disk('public')->delete($project->cover_image);
        }
        $project->delete();

        return to_route('admin.projects.index')->with('success', 'Proyek berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:20000'],
            'tech_stack' => ['nullable', 'string', 'max:1000'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'source_url' => ['nullable', 'url', 'max:255'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ], [], [
            'title' => 'judul', 'summary' => 'ringkasan', 'description' => 'deskripsi',
            'cover_image' => 'gambar sampul', 'sort_order' => 'urutan',
        ]);
    }

    private function stack(string $value): array
    {
        return collect(explode(',', $value))->map(fn (string $item) => trim($item))->filter()->unique()->values()->all();
    }
}
