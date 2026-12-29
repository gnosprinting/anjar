@extends('layouts.admin')

@php($editing = $skill->exists)

@section('title', $editing ? 'Edit keahlian' : 'Tambah keahlian')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <a href="{{ route('admin.skills.index') }}">Keahlian</a> / {{ $editing ? 'Edit' : 'Tambah' }}
@endsection

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">KEAHLIAN</span>
            <h1>{{ $editing ? 'Edit keahlian' : 'Tambah keahlian' }}</h1>
            <p>Level keahlian diisi dalam persen dari 0 sampai 100.</p>
        </div>
    </div>

    @php($proficiencyValue = (int) old('proficiency', $skill->proficiency ?? 0))
    <form class="admin-panel admin-form" method="post" action="{{ $editing ? route('admin.skills.update', $skill) : route('admin.skills.store') }}">
        @csrf
        @if($editing) @method('put') @endif
        <div class="form-grid">
            <label>
                <span class="label-text">Nama keahlian</span>
                <input name="name" value="{{ old('name', $skill->name) }}" maxlength="120" required>
                @error('name')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                <span class="label-text">Kategori <span class="field-hint">(opsional)</span></span>
                <select name="skill_category_id">
                    <option value="">Tanpa kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('skill_category_id', $skill->skill_category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('skill_category_id')<small class="field-error">{{ $message }}</small>@enderror
                @if($categories->isEmpty())<small class="field-hint">Belum ada kategori. Anda dapat menambahkan kategori terlebih dahulu.</small>@endif
            </label>
            <div class="proficiency-field">
                <label for="skill-proficiency-input">
                    <span class="label-text">Level kemampuan (%)</span>
                </label>
                <div class="proficiency-controls">
                    <input id="skill-proficiency-range" type="range" min="0" max="100" value="{{ $proficiencyValue }}" aria-label="Slider level kemampuan">
                    <input id="skill-proficiency-input" name="proficiency" type="number" min="0" max="100" value="{{ $proficiencyValue }}" required>
                </div>
                @error('proficiency')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <label>
                <span class="label-text">Urutan tampilan</span>
                <input name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $skill->sort_order ?? 0) }}" required>
                @error('sort_order')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <div class="span-two check-row">
                <label><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $skill->is_visible ?? true))> Tampilkan keahlian di website</label>
            </div>
        </div>
        <div class="form-actions">
            <a class="button button-outline" href="{{ route('admin.skills.index') }}">Batal</a>
            <button class="button button-dark" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan keahlian' }}</button>
        </div>
    </form>
@endsection

@section('scripts')
<script>
(() => {
    const range = document.getElementById('skill-proficiency-range');
    const number = document.getElementById('skill-proficiency-input');
    if (!range || !number) return;

    range.addEventListener('input', () => { number.value = range.value; });
    number.addEventListener('input', () => {
        const clamped = Math.max(0, Math.min(100, Number(number.value) || 0));
        range.value = String(clamped);
    });
})();
</script>
@endsection
