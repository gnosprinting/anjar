<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function index(): View
    {
        return view('admin.experiences.index', ['experiences' => Experience::query()->orderByDesc('started_on')->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.experiences.form', ['experience' => new Experience]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_visible'] = $request->boolean('is_visible');
        Experience::create($data);

        return to_route('admin.experiences.index')->with('success', 'Pengalaman berhasil ditambahkan.');
    }

    public function edit(Experience $experience): View
    {
        return view('admin.experiences.form', compact('experience'));
    }

    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_visible'] = $request->boolean('is_visible');
        $experience->update($data);

        return to_route('admin.experiences.index')->with('success', 'Pengalaman berhasil diperbarui.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        return to_route('admin.experiences.index')->with('success', 'Pengalaman berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'role' => ['required', 'string', 'max:160'],
            'organization' => ['required', 'string', 'max:180'],
            'location' => ['nullable', 'string', 'max:120'],
            'started_on' => ['required', 'date', 'before_or_equal:today'],
            'ended_on' => ['nullable', 'date', 'after_or_equal:started_on', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_visible' => ['nullable', 'boolean'],
        ], [], [
            'role' => 'jabatan', 'organization' => 'organisasi', 'started_on' => 'tanggal mulai',
            'ended_on' => 'tanggal selesai', 'sort_order' => 'urutan',
        ]);
    }
}
