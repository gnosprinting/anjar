@extends('layouts.admin')

@php($editing = $project->exists)

@section('title', $editing ? 'Edit proyek' : 'Tambah proyek')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <a href="{{ route('admin.projects.index') }}">Proyek</a> / {{ $editing ? 'Edit' : 'Tambah' }}
@endsection

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">PORTOFOLIO</span>
            <h1>{{ $editing ? 'Edit proyek' : 'Tambah proyek' }}</h1>
            <p>Isi detail karya yang ingin Anda ceritakan.</p>
        </div>
    </div>

    <form class="admin-panel admin-form" method="post" enctype="multipart/form-data" action="{{ $editing ? route('admin.projects.update', $project) : route('admin.projects.store') }}">
        @csrf
        @if($editing) @method('put') @endif
        <div class="form-grid">
            <label>
                <span class="label-text">Judul proyek</span>
                <input name="title" value="{{ old('title', $project->title) }}" required maxlength="180" placeholder="Contoh: Dashboard Operasional">
                @error('title')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                <span class="label-text">Urutan tampil</span>
                <input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $project->sort_order ?? 0) }}" required>
            </label>
            <label class="span-two">
                <span class="label-text">Ringkasan</span>
                <textarea name="summary" required maxlength="500" rows="2" placeholder="Satu atau dua kalimat untuk kartu proyek.">{{ old('summary', $project->summary) }}</textarea>
                @error('summary')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label class="span-two">
                <span class="label-text">Detail proyek</span>
                <textarea name="description" required maxlength="20000" rows="7" placeholder="Jelaskan konteks, masalah, proses, kontribusi, dan hasil proyek.">{{ old('description', $project->description) }}</textarea>
                @error('description')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                <span class="label-text">Teknologi <span class="field-hint">(pisahkan dengan koma)</span></span>
                <input name="tech_stack" value="{{ old('tech_stack', implode(', ', $project->tech_stack ?? [])) }}" maxlength="1000" placeholder="Laravel, Bootstrap, MySQL">
            </label>
            <div class="upload-field">
                <label>
                    <span class="label-text">Gambar sampul <span class="field-hint">(maks. 4 MB)</span></span>
                    <input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp">
                    @error('cover_image')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                @if($project->cover_image)
                    <div class="upload-preview-row">
                        <img class="upload-thumb" src="{{ asset('storage/'.$project->cover_image) }}" alt="Pratinjau sampul {{ $project->title }}" loading="lazy" decoding="async">
                        <label class="remove-file-check"><input type="checkbox" name="remove_cover_image" value="1"> Hapus gambar sampul</label>
                    </div>
                @endif
            </div>
            <label>
                <span class="label-text">Tautan demo</span>
                <input type="url" name="project_url" value="{{ old('project_url', $project->project_url) }}" placeholder="https://...">
                @error('project_url')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                <span class="label-text">Tautan repositori</span>
                <input type="url" name="source_url" value="{{ old('source_url', $project->source_url) }}" placeholder="https://...">
                @error('source_url')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <div class="span-two check-row">
                <label><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))> Tandai sebagai proyek unggulan</label>
                <label><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published))> Tampilkan secara publik</label>
            </div>
        </div>
        <div class="form-actions">
            <a class="button button-outline" href="{{ route('admin.projects.index') }}">Batal</a>
            <button class="button button-dark" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan proyek' }}</button>
        </div>
    </form>
@endsection
