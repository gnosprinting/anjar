@extends('layouts.admin')

@section('title', 'Ringkasan')
@section('breadcrumb', 'Dashboard / Ringkasan')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">RINGKASAN</span>
            <h1>Ringkasan</h1>
            <p>Selamat datang di pengelolaan portofolio Anda.</p>
        </div>
        <a class="button button-dark" href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">Lihat website <span aria-hidden="true">↗</span></a>
    </div>

    <div class="stats-grid">
        <article class="stat-card">
            <div class="stat-head">
                <span>Proyek terbit</span>
                <span class="stat-icon" aria-hidden="true">
                    <i class="fa-solid fa-folder-open"></i>
                </span>
            </div>
            <strong>{{ str_pad((string) $projectCount, 2, '0', STR_PAD_LEFT) }}</strong>
            <small>Karya yang tampil publik</small>
        </article>
        <article class="stat-card">
            <div class="stat-head">
                <span>Pengalaman tampil</span>
                <span class="stat-icon" aria-hidden="true">
                    <i class="fa-solid fa-briefcase"></i>
                </span>
            </div>
            <strong>{{ str_pad((string) $experienceCount, 2, '0', STR_PAD_LEFT) }}</strong>
            <small>Riwayat pekerjaan aktif</small>
        </article>
        <article class="stat-card">
            <div class="stat-head">
                <span>Pesan belum dibaca</span>
                <span class="stat-icon" aria-hidden="true">
                    <i class="fa-regular fa-envelope"></i>
                </span>
            </div>
            <strong>{{ str_pad((string) $unreadCount, 2, '0', STR_PAD_LEFT) }}</strong>
            <small>Pesan dari pengunjung</small>
        </article>
    </div>

    <div class="admin-panel">
        <div class="panel-header">
            <div>
                <h2>Proyek terbaru</h2>
                <p>Perbarui karya yang ditampilkan di website.</p>
            </div>
            <a class="button button-dark" href="{{ route('admin.projects.create') }}">+ Tambah proyek</a>
        </div>
        <div class="table-responsive">
            <table class="table portfolio-table">
                <thead>
                    <tr>
                        <th>Proyek</th>
                        <th>Status</th>
                        <th class="col-hide-mobile">Terakhir diperbarui</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td>
                                <strong>{{ $project->title }}</strong>
                                <small>{{ $project->summary }}</small>
                            </td>
                            <td>
                                <span class="status-badge {{ $project->is_published ? 'published' : 'draft' }}">{{ $project->is_published ? 'Terbit' : 'Draft' }}</span>
                            </td>
                            <td class="col-hide-mobile">{{ $project->updated_at->translatedFormat('d M Y') }}</td>
                            <td class="row-actions">
                                <a class="action-button edit" href="{{ route('admin.projects.edit', $project) }}" aria-label="Edit {{ $project->title }}" title="Edit">
                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-table">Belum ada proyek. Tambahkan proyek pertama Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
