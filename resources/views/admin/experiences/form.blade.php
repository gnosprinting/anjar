@extends('layouts.admin')

@php($editing = $experience->exists)

@section('title', $editing ? 'Edit pengalaman' : 'Tambah pengalaman')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <a href="{{ route('admin.experiences.index') }}">Pengalaman</a> / {{ $editing ? 'Edit' : 'Tambah' }}
@endsection

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">PROFIL PROFESIONAL</span>
            <h1>{{ $editing ? 'Edit pengalaman' : 'Tambah pengalaman' }}</h1>
            <p>Tambahkan riwayat kerja dan kontribusi profesional.</p>
        </div>
    </div>

    <form class="admin-panel admin-form" method="post" action="{{ $editing ? route('admin.experiences.update', $experience) : route('admin.experiences.store') }}">
        @csrf
        @if($editing) @method('put') @endif
        <div class="form-grid">
            <label>
                <span class="label-text">Jabatan / peran</span>
                <input name="role" value="{{ old('role', $experience->role) }}" maxlength="160" required>
                @error('role')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                <span class="label-text">Perusahaan / organisasi</span>
                <input name="organization" value="{{ old('organization', $experience->organization) }}" maxlength="180" required>
                @error('organization')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                <span class="label-text">Lokasi <span class="field-hint">(opsional)</span></span>
                <input name="location" value="{{ old('location', $experience->location) }}" maxlength="120">
            </label>
            <label>
                <span class="label-text">Urutan tampilan</span>
                <input name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $experience->sort_order ?? 0) }}" required>
            </label>
            <label>
                <span class="label-text">Tanggal mulai</span>
                <input type="date" name="started_on" value="{{ old('started_on', $experience->started_on?->format('Y-m-d')) }}" required>
                @error('started_on')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                <span class="label-text">Tanggal selesai <span class="field-hint">(kosong jika masih bekerja)</span></span>
                <input type="date" name="ended_on" value="{{ old('ended_on', $experience->ended_on?->format('Y-m-d')) }}">
                @error('ended_on')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label class="span-two">
                <span class="label-text">Deskripsi kontribusi</span>
                <textarea name="description" rows="5" maxlength="5000">{{ old('description', $experience->description) }}</textarea>
            </label>
            <div class="span-two check-row">
                <label><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $experience->is_visible ?? true))> Tampilkan di website publik</label>
            </div>
        </div>
        <div class="form-actions">
            <a class="button button-outline" href="{{ route('admin.experiences.index') }}">Batal</a>
            <button class="button button-dark" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan pengalaman' }}</button>
        </div>
    </form>
@endsection
