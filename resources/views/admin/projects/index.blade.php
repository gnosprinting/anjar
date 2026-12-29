@extends('layouts.admin')

@section('title', 'Proyek')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / Proyek
@endsection

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">PORTOFOLIO</span>
            <h1>Proyek</h1>
            <p>Kelola karya dan studi kasus yang ditampilkan.</p>
        </div>
        <a class="button button-dark" href="{{ route('admin.projects.create') }}">+ Tambah proyek</a>
    </div>

    <div class="admin-panel">
        <div class="table-responsive">
            <table class="table portfolio-table">
                <thead>
                    <tr>
                        <th>Nama proyek</th>
                        <th class="col-hide-mobile">Teknologi</th>
                        <th>Status</th>
                        <th class="col-hide-mobile">Urutan</th>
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
                            <td class="col-hide-mobile">{{ implode(', ', $project->tech_stack ?? []) ?: '—' }}</td>
                            <td>
                                <span class="status-badge {{ $project->is_published ? 'published' : 'draft' }}">{{ $project->is_published ? 'Terbit' : 'Draft' }}</span>
                            </td>
                            <td class="col-hide-mobile">{{ $project->sort_order }}</td>
                            <td class="row-actions">
                                @if($project->is_published)
                                    <a class="action-button view" href="{{ route('projects.show', $project->slug) }}" target="_blank" rel="noopener noreferrer" aria-label="Lihat {{ $project->title }}" title="Lihat di website">
                                        <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                    </a>
                                @else
                                    <span class="action-button disabled" aria-disabled="true" title="Terbitkan proyek untuk melihat di website">
                                        <i class="fa-regular fa-eye-slash" aria-hidden="true"></i>
                                    </span>
                                @endif
                                <a class="action-button edit" href="{{ route('admin.projects.edit', $project) }}" aria-label="Edit {{ $project->title }}" title="Edit">
                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                </a>
                                <form method="post" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus proyek '.$project->title.'?') }})">
                                    @csrf
                                    @method('delete')
                                    <button class="action-button delete" type="submit" aria-label="Hapus {{ $project->title }}" title="Hapus">
                                        <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-table" colspan="5">Belum ada proyek. Mulai dengan menambahkan karya Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $projects->links() }}</div>
    </div>
@endsection
