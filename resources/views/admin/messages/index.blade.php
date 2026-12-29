@extends('layouts.admin')

@section('title', 'Pesan masuk')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / Pesan masuk
@endsection

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">KOMUNIKASI</span>
            <h1>Pesan masuk</h1>
            <p>Pesan yang dikirim melalui formulir kontak website.</p>
        </div>
    </div>

    <div class="admin-panel">
        <div class="table-responsive">
            <table class="table portfolio-table">
                <thead>
                    <tr>
                        <th>Pengirim</th>
                        <th class="col-hide-mobile">Subjek</th>
                        <th class="col-hide-mobile">Diterima</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $message)
                        <tr>
                            <td>
                                <strong>{{ $message->name }}</strong>
                                <small>{{ $message->email }}</small>
                            </td>
                            <td class="col-hide-mobile">{{ $message->subject ?: '—' }}</td>
                            <td class="col-hide-mobile">{{ $message->created_at->translatedFormat('d M Y H:i') }}</td>
                            <td>
                                <span class="status-badge {{ $message->read_at ? 'draft' : 'published' }}">{{ $message->read_at ? 'Dibaca' : 'Baru' }}</span>
                            </td>
                            <td class="row-actions">
                                <a class="action-button view" href="{{ route('admin.messages.show', $message) }}" aria-label="Baca pesan dari {{ $message->name }}" title="Baca pesan">
                                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                </a>
                                <form method="post" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus pesan dari '.$message->name.'?') }})">
                                    @csrf
                                    @method('delete')
                                    <button class="action-button delete" type="submit" aria-label="Hapus pesan dari {{ $message->name }}" title="Hapus">
                                        <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-table" colspan="5">Belum ada pesan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $messages->links() }}</div>
    </div>
@endsection
