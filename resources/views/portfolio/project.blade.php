@extends('layouts.app')

@section('title', $project->title)

@section('content')
<main class="container project-detail"><a class="back-link" href="{{ route('home') }}#proyek">← Kembali ke semua proyek</a><article><span class="eyebrow">{{ $project->is_featured ? 'Proyek unggulan' : 'Studi kasus' }}</span><h1>{{ $project->title }}</h1><p class="detail-summary">{{ $project->summary }}</p><div class="tech-list detail-tech">@foreach($project->tech_stack ?? [] as $technology)<span>{{ $technology }}</span>@endforeach</div>@if($project->cover_image)<img class="detail-cover" src="{{ asset('storage/'.$project->cover_image) }}" alt="Sampul {{ $project->title }}">@endif<div class="detail-layout"><div><h2>Tentang proyek</h2><div class="detail-description">{!! nl2br(e($project->description)) !!}</div></div><aside class="detail-sidebar"><h3>Teknologi</h3><div class="tech-list">@foreach($project->tech_stack ?? [] as $technology)<span>{{ $technology }}</span>@endforeach</div>@if($project->project_url)<a class="detail-link" href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer">Lihat proyek ↗</a>@endif @if($project->source_url)<a class="detail-link" href="{{ $project->source_url }}" target="_blank" rel="noopener noreferrer">Repositori ↗</a>@endif</aside></div></article></main>
@endsection
