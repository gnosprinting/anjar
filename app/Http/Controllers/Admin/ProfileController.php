<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfileSetting;
use App\Support\AboutHtml;
use App\Support\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('admin.profile.edit', ['profile' => ProfileSetting::query()->firstOrCreate([])]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'professional_title' => ['required', 'string', 'max:160'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'about' => ['nullable', 'string', 'max:5000'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'whatsapp_number' => ['nullable', 'regex:/^[0-9]{8,20}$/'],
            'location' => ['nullable', 'string', 'max:120'],
            'cv' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'avatar' => ['nullable', 'image', 'max:4096'],
        ], [], ['full_name' => 'nama', 'professional_title' => 'jabatan profesional', 'cv' => 'CV PDF', 'avatar' => 'foto profil']);

        unset($data['cv'], $data['avatar']);
        $data['about'] = AboutHtml::sanitize($data['about'] ?? '');
        $profile = ProfileSetting::query()->firstOrCreate([]);

        foreach (['cv' => 'cv_path', 'avatar' => 'avatar_path'] as $field => $column) {
            if ($request->boolean('remove_'.$field) && ! $request->hasFile($field)) {
                if ($profile->{$column}) {
                    Storage::disk('public')->delete($profile->{$column});
                }
                $data[$column] = null;

                continue;
            }

            if ($request->hasFile($field)) {
                if ($profile->{$column}) {
                    Storage::disk('public')->delete($profile->{$column});
                }
                $data[$column] = $field === 'avatar'
                    ? ImageOptimizer::storeOptimized($request->file($field), 'profile', 900, 1200)
                    : $request->file($field)->store('profile', 'public');
            }
        }

        $profile->update($data);

        return to_route('admin.profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
