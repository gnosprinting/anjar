@extends('layouts.app')

@section('title', $profile?->full_name ?? 'Profil profesional')

@section('content')
@php($name = $profile?->full_name ?: 'Nama Anda')
@php($whatsappUrl = $profile?->whatsappUrl())
<main>
    <section class="hero" id="beranda" aria-labelledby="hero-title">
        <div class="container hero-grid">
            <div class="hero-content">
                <span class="eyebrow">Hello, I’m</span>
                <h1 id="hero-title">{{ $name }}</h1>
                <p class="hero-role">{{ $profile?->professional_title ?: 'Developer & Professional' }}</p>
                <p class="hero-copy">{{ $profile?->tagline ?: 'Membangun solusi digital melalui teknologi, kreativitas, dan pemecahan masalah.' }}</p>
                <div class="hero-actions">
                    <a class="button button-dark" href="#proyek">Explore Projects <span aria-hidden="true">↗</span></a>
                    <a class="button button-outline" href="#kontak">Contact Me</a>
                    @if($profile?->cv_path)
                        <a class="button button-text" href="{{ asset('storage/'.$profile->cv_path) }}" download>Download CV <span aria-hidden="true">↓</span></a>
                    @endif
                </div>
                <div class="social-links" aria-label="Social links">
                    @if($profile?->email)<a href="mailto:{{ $profile->email }}" aria-label="Email">✉</a>@endif
                    @if($whatsappUrl)<a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">◉</a>@endif
                    @if($profile?->phone)<a href="tel:{{ $profile->phone }}" aria-label="Telepon">⌕</a>@endif
                </div>
            </div>
            @if($profile?->avatar_path)
                <figure class="profile-visual portrait-frame"><img class="avatar-image" src="{{ asset('storage/'.$profile->avatar_path) }}" alt="Foto profil {{ $name }}"></figure>
            @else
                <div class="hero-art" aria-hidden="true">
                    <div class="code-window"><div class="code-window-bar"><i></i><i></i><i></i><span>developer.js</span></div><pre><span class="code-purple">const</span> <span class="code-cyan">developer</span> = {
  <span class="code-pink">name</span>: <span class="code-green">'{{ addslashes($name) }}'</span>,
  <span class="code-pink">focus</span>: <span class="code-green">'{{ addslashes($profile?->professional_title ?: 'Building for people') }}'</span>,
  <span class="code-pink">values</span>: [<span class="code-green">'curiosity'</span>,
            <span class="code-green">'craft'</span>],
};</pre><div class="code-window-foot"><span><i></i> Ready to build</span><span>PHP · Laravel</span></div></div>
                    <span class="hero-orbit hero-orbit-one"></span><span class="hero-orbit hero-orbit-two"></span>
                </div>
            @endif
        </div>
        @if($profile?->location)<div class="hero-location"><svg class="location-pin" aria-hidden="true" viewBox="0 0 24 24" fill="none"><path d="M20 10.2c0 5.1-8 11.3-8 11.3S4 15.3 4 10.2a8 8 0 1 1 16 0Z" fill="currentColor"/><circle cx="12" cy="10" r="2.6" fill="#fff"/></svg><span>{{ $profile->location }}</span></div>@endif
    </section>

    <section class="about-section section container" id="tentang" aria-labelledby="about-title">
        <div class="about-copy">
            <span class="eyebrow">A little about me</span>
            <h2 id="about-title">About Me</h2>
            <div class="about-rich-text">{!! $profile?->aboutHtml() ?: '<p>Profil profesional akan dilengkapi melalui dashboard. Informasi yang tampil di sini berasal dari data profil Anda.</p>' !!}</div>
            <div class="about-highlights"><span><i aria-hidden="true">✦</i> {{ $profile?->professional_title ?: 'Developer & Professional' }}</span><span><i aria-hidden="true">⌘</i> Always learning</span></div>
        </div>
        <div class="about-visual" aria-hidden="true"><div class="about-window"><div class="about-window-top"><i></i><i></i><i></i></div><div class="about-window-art"><span class="about-art-bracket">&lt;/&gt;</span><span class="about-art-spark">✳</span><span class="about-art-line"></span><span class="about-art-cursor"></span></div><span class="about-window-caption">{{ $profile?->professional_title ?: 'Developer & Professional' }}</span></div></div>
    </section>

    <section class="section skills-section" id="keahlian" aria-labelledby="skills-title">
        <div class="container">
            <div class="section-heading">
                <div><span class="eyebrow">What I work with</span><h2 id="skills-title">Skills</h2><p class="section-intro">Skills and tools, organized by category.</p></div>
            </div>
            @if($skillCategories->isEmpty() && $uncategorizedSkills->isEmpty())
                <div class="empty-state skills-empty"><span class="empty-mark" aria-hidden="true">✳</span><h3>Skills coming soon</h3><p>Skills added through the dashboard will appear here.</p></div>
            @else
                <div class="skill-category-grid">
                    @foreach($skillCategories as $category)
                        <section class="skill-category" aria-labelledby="skill-category-{{ $category->id }}">
                            <h3 id="skill-category-{{ $category->id }}">{{ $category->name }}</h3>
                            <div class="skill-list">
                                @foreach($category->skills as $skill)
                                    <article class="skill-item">
                                        <div class="skill-label"><span>{{ $skill->name }}</span><span>{{ $skill->proficiency }}%</span></div>
                                        <div class="skill-track" role="meter" aria-label="{{ $skill->name }} proficiency" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $skill->proficiency }}"><span style="width: {{ $skill->proficiency }}%"></span></div>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                    @if($uncategorizedSkills->isNotEmpty())
                        <section class="skill-category" aria-labelledby="uncategorized-skills-title">
                            <h3 id="uncategorized-skills-title">Other skills</h3>
                            <div class="skill-list">
                                @foreach($uncategorizedSkills as $skill)
                                    <article class="skill-item">
                                        <div class="skill-label"><span>{{ $skill->name }}</span><span>{{ $skill->proficiency }}%</span></div>
                                        <div class="skill-track" role="meter" aria-label="{{ $skill->name }} proficiency" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $skill->proficiency }}"><span style="width: {{ $skill->proficiency }}%"></span></div>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <section class="section projects-section" id="proyek" aria-labelledby="projects-title">
        <div class="container">
            <div class="section-heading"><div><span class="eyebrow">Selected work</span><h2 id="projects-title">My Projects</h2><p class="section-intro">Selected projects and digital experiences.</p></div><a class="text-link" href="#proyek">{{ $projects->count() }} projects <span aria-hidden="true">↗</span></a></div>
            @if($projects->isEmpty())
                <div class="empty-state"><span class="empty-mark">✳</span><h3>Portfolio in progress</h3><p>Published projects will appear here.</p></div>
            @else
                <div class="project-grid">@foreach($projects as $project)<article class="project-card"><a class="project-cover" href="{{ route('projects.show', $project->slug) }}" aria-label="View {{ $project->title }}">@if($project->cover_image)<img src="{{ asset('storage/'.$project->cover_image) }}" alt="Project preview: {{ $project->title }}">@else<span class="project-placeholder" aria-hidden="true"><b>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</b><i>&lt;/&gt;</i></span>@endif<i class="cover-arrow" aria-hidden="true">↗</i></a><div class="project-info"><div class="project-title-row"><h3><a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a></h3>@if($project->is_featured)<span class="featured-label">FEATURED</span>@endif</div><p>{{ $project->summary }}</p><div class="tech-list">@foreach($project->tech_stack ?? [] as $technology)<span>{{ $technology }}</span>@endforeach</div></div></article>@endforeach</div>
            @endif
        </div>
    </section>

    <section class="section experience-section" id="pengalaman" aria-labelledby="experience-title"><div class="container experience-grid @if($experiences->isEmpty()) experience-empty @endif"><div><span class="eyebrow">Background</span><h2 id="experience-title">Experience</h2><p class="section-intro">Professional roles and contributions.</p></div><div class="timeline-list">@forelse($experiences as $experience)<article class="timeline-item"><span class="timeline-date">{{ $experience->started_on->translatedFormat('M Y') }} — {{ $experience->ended_on?->translatedFormat('M Y') ?? 'Sekarang' }}</span><h3>{{ $experience->role }}</h3><div class="timeline-company">{{ $experience->organization }}@if($experience->location) · {{ $experience->location }}@endif</div>@if($experience->description)<p>{{ $experience->description }}</p>@endif</article>@empty<div class="experience-placeholder"><span class="empty-mark" aria-hidden="true">✳</span><p>Experience will be added here.</p></div>@endforelse</div></div></section>

    <section class="contact-section container" id="kontak" aria-labelledby="contact-title"><div class="contact-copy"><span class="eyebrow">Let’s connect</span><h2 id="contact-title">Have a project in mind?</h2><p>Open to collaboration, professional opportunities, and conversations about digital products.</p><div class="contact-links">@if($profile?->email)<a href="mailto:{{ $profile->email }}">{{ $profile->email }} ↗</a>@endif @if($whatsappUrl)<a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">WhatsApp ↗</a>@endif</div></div><form class="contact-form" method="post" action="{{ route('contact.store') }}">@csrf<div class="hp-field" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div><div class="form-row"><label>Name<input name="name" value="{{ old('name') }}" required maxlength="120" placeholder="Your name">@error('name')<span class="field-error">{{ $message }}</span>@enderror</label><label>Email<input type="email" name="email" value="{{ old('email') }}" required maxlength="255" placeholder="you@email.com">@error('email')<span class="field-error">{{ $message }}</span>@enderror</label></div><label>Subject <span class="optional">(optional)</span><input name="subject" value="{{ old('subject') }}" maxlength="180" placeholder="What is this about?"></label><label>Message<textarea name="message" required minlength="20" maxlength="5000" rows="4" placeholder="Tell me a little about your idea...">{{ old('message') }}</textarea>@error('message')<span class="field-error">{{ $message }}</span>@enderror</label><button class="button button-dark submit-button" type="submit">Send Message <span>↗</span></button><p class="privacy-note">Your message is only visible to the portfolio owner.</p></form></section>
</main>
@endsection
