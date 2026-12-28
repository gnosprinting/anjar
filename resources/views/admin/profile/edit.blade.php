@extends('layouts.admin')
@section('title','Profil & CV')
@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / Profil &amp; CV
@endsection
@section('content')<div class="page-heading"><div><span class="eyebrow">IDENTITAS PROFESIONAL</span><h1>Profil &amp; CV</h1><p>Data ini digunakan pada halaman utama dan tombol kontak.</p></div></div><form class="admin-panel admin-form" method="post" enctype="multipart/form-data" action="{{ route('admin.profile.update') }}">@csrf @method('put')<div class="form-grid"><label>Nama lengkap<input name="full_name" value="{{ old('full_name',$profile->full_name) }}" maxlength="120" required>@error('full_name')<small class="field-error">{{ $message }}</small>@enderror</label><label>Jabatan profesional<input name="professional_title" value="{{ old('professional_title',$profile->professional_title) }}" maxlength="160" required>@error('professional_title')<small class="field-error">{{ $message }}</small>@enderror</label><label class="span-two">Tagline<input name="tagline" value="{{ old('tagline',$profile->tagline) }}" maxlength="255" placeholder="Membangun solusi digital yang bermanfaat."></label><div class="span-two about-editor-field"><label for="about-editor">Tentang Saya</label><div class="about-editor-toolbar" role="toolbar" aria-label="Format Tentang Saya"><label class="sr-only" for="about-block-format">Jenis teks</label><select id="about-block-format" aria-label="Jenis teks"><option value="P">Paragraf</option><option value="H2">Judul</option><option value="H3">Subjudul</option></select><span class="about-toolbar-divider" aria-hidden="true"></span><button type="button" data-command="bold" aria-label="Tebal"><strong>B</strong></button><button type="button" data-command="italic" aria-label="Miring"><em>I</em></button><button type="button" data-command="underline" aria-label="Garis bawah"><u>U</u></button><span class="about-toolbar-divider" aria-hidden="true"></span><button type="button" data-command="insertUnorderedList" aria-label="Daftar berpoin">• Daftar</button><button type="button" data-command="insertOrderedList" aria-label="Daftar bernomor">1. Daftar</button><button type="button" data-command="removeFormat" aria-label="Hapus format">Hapus format</button></div><div id="about-editor" class="about-editor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Isi Tentang Saya">{!! \App\Support\AboutHtml::sanitize(old('about', $profile->about)) !!}</div><textarea id="about-value" name="about" maxlength="5000" hidden>{{ old('about',$profile->about) }}</textarea><small class="field-hint">Format dasar: paragraf, judul, tebal, miring, garis bawah, dan daftar.</small>@error('about')<small class="field-error">{{ $message }}</small>@enderror</div><label>Email<input type="email" name="email" value="{{ old('email',$profile->email) }}" maxlength="255"></label><label>Nomor telepon<input name="phone" value="{{ old('phone',$profile->phone) }}" maxlength="40"></label><label>WhatsApp internasional <span class="field-hint">(angka saja, contoh 6281234567890)</span><input name="whatsapp_number" value="{{ old('whatsapp_number',$profile->whatsapp_number) }}" inputmode="numeric" pattern="[0-9]{8,20}">@error('whatsapp_number')<small class="field-error">{{ $message }}</small>@enderror</label><label>Lokasi<input name="location" value="{{ old('location',$profile->location) }}" maxlength="120"></label><label>CV (PDF, maks. 10 MB)<input type="file" name="cv" accept="application/pdf">@if($profile->cv_path)<small>CV sudah diunggah · <a href="{{ asset('storage/'.$profile->cv_path) }}" target="_blank">lihat file ↗</a></small>@endif @error('cv')<small class="field-error">{{ $message }}</small>@enderror</label><label>Foto profil (JPG, PNG, WebP; maks. 4 MB)<input type="file" name="avatar" accept="image/jpeg,image/png,image/webp">@if($profile->avatar_path)<small>Foto profil sudah diunggah.</small>@endif @error('avatar')<small class="field-error">{{ $message }}</small>@enderror</label></div><div class="form-actions"><button class="button button-dark" type="submit">Simpan profil</button></div></form>
@endsection
@section('scripts')
<script>
(() => {
    const editor = document.getElementById('about-editor');
    const value = document.getElementById('about-value');
    const form = editor?.closest('form');

    if (!editor || !value || !form) return;

    const syncValue = () => { value.value = editor.innerHTML; };
    editor.addEventListener('input', syncValue);
    editor.addEventListener('blur', syncValue);

    document.querySelectorAll('.about-editor-toolbar [data-command]').forEach((button) => {
        button.addEventListener('mousedown', (event) => event.preventDefault());
        button.addEventListener('click', () => {
            editor.focus();
            document.execCommand(button.dataset.command, false);
            syncValue();
        });
    });

    document.getElementById('about-block-format')?.addEventListener('change', (event) => {
        editor.focus();
        document.execCommand('formatBlock', false, event.target.value);
        syncValue();
    });

    form.addEventListener('submit', syncValue);
})();
</script>
@endsection