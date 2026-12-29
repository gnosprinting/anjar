@extends('layouts.admin')

@section('title', 'Keahlian')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / Keahlian
@endsection

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">KEAHLIAN</span>
            <h1>Keahlian</h1>
            <p>Atur level dan kategori keahlian yang tampil pada website.</p>
        </div>
        <a class="button button-dark" href="{{ route('admin.skills.create') }}">+ Tambah keahlian</a>
    </div>

    <div class="admin-panel">
        <div class="table-responsive">
            <table class="table portfolio-table">
                <thead>
                    <tr>
                        <th>Keahlian</th>
                        <th class="col-hide-mobile">Kategori</th>
                        <th>Level</th>
                        <th class="col-hide-mobile">Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($skills as $skill)
                        <tr>
                            <td>
                                <strong>{{ $skill->name }}</strong>
                                <small>Urutan {{ $skill->sort_order }}</small>
                            </td>
                            <td class="col-hide-mobile">{{ $skill->category?->name ?? 'Tanpa kategori' }}</td>
                            <td>{{ $skill->proficiency }}%</td>
                            <td class="col-hide-mobile">
                                <span class="status-badge {{ $skill->is_visible ? 'published' : 'draft' }}">{{ $skill->is_visible ? 'Tampil' : 'Disembunyikan' }}</span>
                            </td>
                            <td class="row-actions">
                                <a class="action-button edit" href="{{ route('admin.skills.edit', $skill) }}" aria-label="Edit {{ $skill->name }}" title="Edit">
                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                </a>
                                <form method="post" action="{{ route('admin.skills.destroy', $skill) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus keahlian '.$skill->name.'?') }})">
                                    @csrf
                                    @method('delete')
                                    <button class="action-button delete" type="submit" aria-label="Hapus {{ $skill->name }}" title="Hapus">
                                        <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-table" colspan="5">Belum ada keahlian yang disimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $skills->links() }}</div>
    </div>
@endsection
