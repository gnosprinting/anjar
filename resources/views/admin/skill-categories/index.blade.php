@extends('layouts.admin')

@section('title', 'Kategori keahlian')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / Kategori keahlian
@endsection

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">KEAHLIAN</span>
            <h1>Kategori keahlian</h1>
            <p>Kelompokkan keahlian yang ditampilkan pada website.</p>
        </div>
        <a class="button button-dark" href="{{ route('admin.skill-categories.create') }}">+ Tambah kategori</a>
    </div>

    <div class="admin-panel">
        <div class="table-responsive">
            <table class="table portfolio-table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th class="col-hide-mobile">Urutan</th>
                        <th class="col-hide-mobile">Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td>{{ $category->skills_count }}</td>
                            <td class="col-hide-mobile">{{ $category->sort_order }}</td>
                            <td class="col-hide-mobile">
                                <span class="status-badge {{ $category->is_visible ? 'published' : 'draft' }}">{{ $category->is_visible ? 'Tampil' : 'Disembunyikan' }}</span>
                            </td>
                            <td class="row-actions">
                                <a class="action-button edit" href="{{ route('admin.skill-categories.edit', $category) }}" aria-label="Edit {{ $category->name }}" title="Edit">
                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                </a>
                                <form method="post" action="{{ route('admin.skill-categories.destroy', $category) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus kategori '.$category->name.'? Keahlian akan tetap tersimpan tanpa kategori.') }})">
                                    @csrf
                                    @method('delete')
                                    <button class="action-button delete" type="submit" aria-label="Hapus {{ $category->name }}" title="Hapus">
                                        <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-table" colspan="5">Belum ada kategori keahlian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $categories->links() }}</div>
    </div>
@endsection
