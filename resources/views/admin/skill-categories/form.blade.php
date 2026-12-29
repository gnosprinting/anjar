@extends('layouts.admin')

@php($editing = $category->exists)

@section('title', $editing ? 'Edit kategori keahlian' : 'Tambah kategori keahlian')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <a href="{{ route('admin.skill-categories.index') }}">Kategori keahlian</a> / {{ $editing ? 'Edit' : 'Tambah' }}
@endsection

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">KEAHLIAN</span>
            <h1>{{ $editing ? 'Edit kategori keahlian' : 'Tambah kategori keahlian' }}</h1>
            <p>Kategori yang ditampilkan dapat dikelola kembali kapan saja.</p>
        </div>
    </div>

    <form class="admin-panel admin-form" method="post" action="{{ $editing ? route('admin.skill-categories.update', $category) : route('admin.skill-categories.store') }}">
        @csrf
        @if($editing) @method('put') @endif
        <div class="form-grid">
            <label>
                <span class="label-text">Nama kategori</span>
                <input name="name" value="{{ old('name', $category->name) }}" maxlength="120" required>
                @error('name')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                <span class="label-text">Urutan tampilan</span>
                <input name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $category->sort_order ?? 0) }}" required>
                @error('sort_order')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <div class="span-two check-row">
                <label><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $category->is_visible ?? true))> Tampilkan kategori dan keahliannya di website</label>
            </div>
        </div>
        <div class="form-actions">
            <a class="button button-outline" href="{{ route('admin.skill-categories.index') }}">Batal</a>
            <button class="button button-dark" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan kategori' }}</button>
        </div>
    </form>
@endsection
