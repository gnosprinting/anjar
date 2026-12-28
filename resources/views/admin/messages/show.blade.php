@extends('layouts.admin')

@section('title', 'Detail pesan')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <a href="{{ route('admin.messages.index') }}">Pesan masuk</a> / Detail
@endsection

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">PESAN PENGUNJUNG</span>
            <h1>{{ $message->subject ?: 'Tanpa subjek' }}</h1>
            <p>Dikirim oleh {{ $message->name }} pada {{ $message->created_at->translatedFormat('d M Y, H:i') }}</p>
        </div>
        <a class="button button-outline" href="{{ route('admin.messages.index') }}">← Kembali</a>
    </div>
    <article class="admin-panel message-detail">
        <dl>
            <dt>Nama</dt><dd>{{ $message->name }}</dd>
            <dt>Email</dt><dd><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd>
            <dt>Subjek</dt><dd>{{ $message->subject ?: '—' }}</dd>
            <dt>Isi pesan</dt><dd class="message-body">{{ $message->message }}</dd>
        </dl>
    </article>
@endsection
