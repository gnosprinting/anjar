@extends('layouts.admin')

@section('title', 'Pengalaman')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / Pengalaman
@endsection

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">PROFIL PROFESIONAL</span>
            <h1>Pengalaman</h1>
            <p>Riwayat kerja, jabatan, dan kontribusi Anda.</p>
        </div>
        <a class="button button-dark" href="{{ route('admin.experiences.create') }}">+ Tambah pengalaman</a>
    </div>

    <div class="admin-panel">
        <div class="table-responsive">
            <table class="table portfolio-table">
                <thead>
                    <tr>
                        <th>Peran</th>
                        <th class="col-hide-mobile">Periode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($experiences as $experience)
                        <tr>
                            <td>
                                <strong>{{ $experience->role }}</strong>
                                <small>{{ $experience->organization }}@if($experience->location) · {{ $experience->location }}@endif</small>
                            </td>
                            <td class="col-hide-mobile">{{ $experience->started_on->translatedFormat('M Y') }} — {{ $experience->ended_on?->translatedFormat('M Y') ?? 'Sekarang' }}</td>
                            <td>
                                <span class="status-badge {{ $experience->is_visible ? 'published' : 'draft' }}">{{ $experience->is_visible ? 'Tampil' : 'Disembunyikan' }}</span>
                            </td>
                            <td class="row-actions">
                                <a class="action-button edit" href="{{ route('admin.experiences.edit', $experience) }}" aria-label="Edit {{ $experience->role }}" title="Edit">
                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                </a>
                                <form method="post" action="{{ route('admin.experiences.destroy', $experience) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus pengalaman '.$experience->role.'?') }})">
                                    @csrf
                                    @method('delete')
                                    <button class="action-button delete" type="submit" aria-label="Hapus {{ $experience->role }}" title="Hapus">
                                        <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-table" colspan="4">Belum ada pengalaman yang disimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $experiences->links() }}</div>
    </div>
@endsection
