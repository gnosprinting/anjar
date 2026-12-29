@extends('layouts.admin')

@section('title', 'Profil & CV')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / Profil &amp; CV
@endsection

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">IDENTITAS PROFESIONAL</span>
            <h1>Profil &amp; CV</h1>
            <p>Data ini digunakan pada halaman utama dan tombol kontak.</p>
        </div>
    </div>

    <form class="admin-panel admin-form" method="post" enctype="multipart/form-data" action="{{ route('admin.profile.update') }}">
        @csrf
        @method('put')
        <div class="form-grid">
            <label>
                <span class="label-text">Nama lengkap</span>
                <input name="full_name" value="{{ old('full_name', $profile->full_name) }}" maxlength="120" required>
                @error('full_name')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                <span class="label-text">Jabatan profesional</span>
                <input name="professional_title" value="{{ old('professional_title', $profile->professional_title) }}" maxlength="160" required>
                @error('professional_title')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label class="span-two">
                <span class="label-text">Tagline</span>
                <input name="tagline" value="{{ old('tagline', $profile->tagline) }}" maxlength="255" placeholder="Membangun solusi digital yang bermanfaat.">
            </label>

            <div class="span-two about-editor-field">
                <label class="label-text" for="about-editor">Tentang Saya</label>
                <div class="about-editor-toolbar" role="toolbar" aria-label="Format Tentang Saya">
                    <label class="visually-hidden" for="about-block-format">Jenis teks</label>
                    <select id="about-block-format" class="about-block-select" aria-label="Jenis teks">
                        <option value="P">Paragraf</option>
                        <option value="H2">Judul</option>
                        <option value="H3">Subjudul</option>
                    </select>
                    <span class="about-toolbar-divider" aria-hidden="true"></span>
                    <button type="button" data-command="bold" aria-label="Tebal" aria-pressed="false" title="Tebal"><strong>B</strong></button>
                    <button type="button" data-command="italic" aria-label="Miring" aria-pressed="false" title="Miring"><em>I</em></button>
                    <button type="button" data-command="underline" aria-label="Garis bawah" aria-pressed="false" title="Garis bawah"><u>U</u></button>
                    <span class="about-toolbar-divider" aria-hidden="true"></span>
                    <button type="button" data-command="insertUnorderedList" aria-label="Daftar berpoin" aria-pressed="false" title="Daftar berpoin">• Daftar</button>
                    <button type="button" data-command="insertOrderedList" aria-label="Daftar bernomor" aria-pressed="false" title="Daftar bernomor">1. Daftar</button>
                    <button type="button" data-command="removeFormat" aria-label="Hapus format" title="Hapus format">Hapus format</button>
                </div>
                <div id="about-editor" class="about-editor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Isi Tentang Saya">{!! \App\Support\AboutHtml::sanitize(old('about', $profile->about)) !!}</div>
                <textarea id="about-value" name="about" maxlength="5000" hidden>{{ old('about', $profile->about) }}</textarea>
                <small class="field-hint">Format dasar: paragraf, judul, tebal, miring, garis bawah, dan daftar.</small>
                @error('about')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <label>
                <span class="label-text">Email</span>
                <input type="email" name="email" value="{{ old('email', $profile->email) }}" maxlength="255">
            </label>
            <label>
                <span class="label-text">Nomor telepon</span>
                <input name="phone" value="{{ old('phone', $profile->phone) }}" maxlength="40">
            </label>
            <label>
                <span class="label-text">WhatsApp internasional <span class="field-hint">(angka saja, contoh 6281234567890)</span></span>
                <input name="whatsapp_number" value="{{ old('whatsapp_number', $profile->whatsapp_number) }}" inputmode="numeric" pattern="[0-9]{8,20}">
                @error('whatsapp_number')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                <span class="label-text">Lokasi</span>
                <input name="location" value="{{ old('location', $profile->location) }}" maxlength="120">
            </label>

            <div class="upload-field">
                <label>
                    <span class="label-text">CV <span class="field-hint">(PDF, maks. 10 MB)</span></span>
                    <input type="file" name="cv" accept="application/pdf">
                    @error('cv')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                @if($profile->cv_path)
                    <div class="upload-meta">
                        <a class="upload-link" href="{{ asset('storage/'.$profile->cv_path) }}" target="_blank" rel="noopener noreferrer">Lihat CV saat ini ↗</a>
                        <label class="remove-file-check"><input type="checkbox" name="remove_cv" value="1"> Hapus CV</label>
                    </div>
                @endif
            </div>

            <div class="upload-field">
                <label>
                    <span class="label-text">Foto profil <span class="field-hint">(JPG, PNG, WebP; maks. 4 MB)</span></span>
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp">
                    @error('avatar')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                @if($profile->avatar_path)
                    <div class="upload-preview-row">
                        <img class="upload-thumb upload-thumb-avatar" src="{{ asset('storage/'.$profile->avatar_path) }}" alt="Pratinjau foto profil" loading="lazy" decoding="async">
                        <label class="remove-file-check"><input type="checkbox" name="remove_avatar" value="1"> Hapus foto profil</label>
                    </div>
                @endif
            </div>
        </div>
        <div class="form-actions">
            <button class="button button-dark" type="submit">Simpan profil</button>
        </div>
    </form>
@endsection

@section('scripts')
<script>
(() => {
    const editor = document.getElementById('about-editor');
    const value = document.getElementById('about-value');
    const blockSelect = document.getElementById('about-block-format');
    const form = editor?.closest('form');

    if (!editor || !value || !form) return;

    const commandButtons = [...document.querySelectorAll('.about-editor-toolbar [data-command]')];
    const toggleableCommands = new Set(['bold', 'italic', 'underline', 'insertUnorderedList', 'insertOrderedList']);

    const syncValue = () => {
        value.value = editor.innerHTML;
    };

    const syncToolbarState = () => {
        const selection = window.getSelection();
        if (!selection || !editor.contains(selection.anchorNode)) return;

        commandButtons.forEach((button) => {
            const cmd = button.dataset.command;
            if (!toggleableCommands.has(cmd)) return;
            const active = document.queryCommandState(cmd);
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', String(active));
        });

        if (blockSelect) {
            const rawBlock = String(document.queryCommandValue('formatBlock') || 'p').replace(/[<>]/g, '').toUpperCase();
            blockSelect.value = ['P', 'H2', 'H3'].includes(rawBlock) ? rawBlock : 'P';
        }
    };

    editor.addEventListener('input', syncValue);
    editor.addEventListener('blur', syncValue);
    editor.addEventListener('keyup', syncToolbarState);
    editor.addEventListener('mouseup', syncToolbarState);
    document.addEventListener('selectionchange', syncToolbarState);

    commandButtons.forEach((button) => {
        button.addEventListener('mousedown', (event) => event.preventDefault());
        button.addEventListener('click', () => {
            editor.focus();
            document.execCommand(button.dataset.command, false);
            syncValue();
            syncToolbarState();
        });
    });

    blockSelect?.addEventListener('change', (event) => {
        editor.focus();
        document.execCommand('formatBlock', false, event.target.value);
        syncValue();
        syncToolbarState();
    });

    form.addEventListener('submit', syncValue);
})();
</script>
@endsection
