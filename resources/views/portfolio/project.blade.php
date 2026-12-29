@extends('layouts.app')

@section('title', $project->title)

@section('content')
<main class="container project-detail" id="main-content">
    <a class="back-link" href="{{ route('home') }}#proyek">← Back to all projects</a>
    <article>
        <span class="eyebrow">{{ $project->is_featured ? 'Featured Project' : 'Case Study' }}</span>
        <h1>{{ $project->title }}</h1>
        <p class="detail-summary">{{ $project->summary }}</p>
        @if($project->cover_image)
            <figure class="detail-cover-wrap">
                <img class="detail-cover" src="{{ asset('storage/'.$project->cover_image) }}" alt="Cover preview for {{ $project->title }}" decoding="async">
            </figure>
        @endif
        <div class="detail-layout">
            <div>
                <h2>About this project</h2>
                <div class="detail-description">{!! nl2br(e($project->description)) !!}</div>
            </div>
            <aside class="detail-sidebar">
                @if(! empty($project->tech_stack))
                    <h3>Tech Stack</h3>
                    <div class="tech-list">
                        @foreach($project->tech_stack as $technology)
                            <span>{{ $technology }}</span>
                        @endforeach
                    </div>
                @endif
                @if($project->project_url || $project->source_url)
                    <div class="detail-actions">
                        @if($project->project_url)
                            <a class="button button-dark w-100" href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer">Live Demo <span aria-hidden="true">↗</span></a>
                        @endif
                        @if($project->source_url)
                            <a class="button button-outline w-100" href="{{ $project->source_url }}" target="_blank" rel="noopener noreferrer">Source Code <span aria-hidden="true">↗</span></a>
                        @endif
                    </div>
                @endif
            </aside>
        </div>
    </article>
</main>
@endsection
