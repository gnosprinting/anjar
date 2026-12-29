@extends('layouts.app')

@section('title', $profile?->full_name ?? 'Professional Portfolio')

@section('content')
@php($name = $profile?->full_name ?: 'Your Name')
@php($whatsappUrl = $profile?->whatsappUrl())
@php($skillGroupCount = $skillCategories->count() + ($uncategorizedSkills->isNotEmpty() ? 1 : 0))
@php($useFeaturedSpotlight = $projects->first()?->is_featured && $projects->count() >= 4 && ($projects->count() % 3 === 2))
@php($skillIcon = function (string $label): string {
    $lower = strtolower($label);

    return match (true) {
        str_contains($lower, 'back') || str_contains($lower, 'server') => 'fa-server',
        str_contains($lower, 'data') || str_contains($lower, 'sql') => 'fa-database',
        str_contains($lower, 'front') || str_contains($lower, 'ui') || str_contains($lower, 'design') => 'fa-palette',
        str_contains($lower, 'api') || str_contains($lower, 'test') || str_contains($lower, 'qa') => 'fa-vial-circle-check',
        str_contains($lower, 'product') || str_contains($lower, 'manage') => 'fa-compass-drafting',
        default => 'fa-layer-group',
    };
})
<main id="main-content">
    <section class="hero" id="beranda" aria-labelledby="hero-title">
        <div class="container hero-grid">
            <div class="hero-content">
                <span class="hero-badge"><span class="hero-badge-dot" aria-hidden="true"></span>Hello, I’m</span>
                <h1 id="hero-title">{{ $name }}</h1>
                <p class="hero-role">{{ $profile?->professional_title ?: 'Developer & Professional' }}</p>
                <p class="hero-copy">{{ $profile?->tagline ?: 'Building digital solutions through technology, creativity, and problem solving.' }}</p>
                <div class="hero-actions">
                    <a class="button button-dark" href="#proyek">Explore Projects <i class="fa-solid fa-arrow-up-right-from-square button-icon" aria-hidden="true"></i></a>
                    <a class="button button-outline" href="#kontak">Contact Me</a>
                    @if($profile?->cv_path)
                        <a class="button button-text" href="{{ asset('storage/'.$profile->cv_path) }}" download><i class="fa-solid fa-download" aria-hidden="true"></i> Download CV</a>
                    @endif
                </div>
                @if($profile?->email || $whatsappUrl || $profile?->phone)
                    <div class="social-links" aria-label="Social links">
                        @if($profile?->email)
                            <a href="mailto:{{ $profile->email }}" aria-label="Email" title="Email">
                                <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if($whatsappUrl)
                            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp">
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if($profile?->phone)
                            <a href="tel:{{ $profile->phone }}" aria-label="Phone" title="Phone">
                                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            <div class="hero-visual-col">
                @if($profile?->avatar_path)
                    <div class="portrait-stage">
                        <figure class="profile-visual portrait-frame" data-initials="{{ strtoupper(mb_substr($name, 0, 1)) }}">
                            <img class="avatar-image" src="{{ asset('storage/'.$profile->avatar_path) }}" alt="Portrait of {{ $name }}" fetchpriority="high" decoding="async">
                        </figure>
                        @include('partials.dragon-mascot')
                    </div>
                @else
                    <div class="hero-art" aria-hidden="true">
                        <div class="code-window">
                            <div class="code-window-bar"><i></i><i></i><i></i><span>developer.js</span></div>
                            <pre><span class="code-purple">const</span> <span class="code-cyan">developer</span> = {
  <span class="code-pink">name</span>: <span class="code-green">'{{ addslashes($name) }}'</span>,
  <span class="code-pink">focus</span>: <span class="code-green">'{{ addslashes($profile?->professional_title ?: 'Building for people') }}'</span>,
  <span class="code-pink">values</span>: [<span class="code-green">'curiosity'</span>,
            <span class="code-green">'craft'</span>],
};</pre>
                            <div class="code-window-foot"><span><i></i> Ready to build</span><span>PHP · Laravel</span></div>
                        </div>
                        <span class="hero-orbit hero-orbit-one"></span>
                        <span class="hero-orbit hero-orbit-two"></span>
                    </div>
                @endif

                @if($profile?->location)
                    <div class="hero-location">
                        <i class="fa-solid fa-location-dot location-pin" aria-hidden="true"></i>
                        <span>{{ $profile->location }}</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="about-section section container" id="tentang" aria-labelledby="about-title">
        <div class="about-copy">
            <span class="eyebrow">A little about me</span>
            <h2 id="about-title">About Me</h2>
            <div class="about-rich-text">{!! $profile?->aboutHtml() ?: '<p>Professional bio will be added through the dashboard. Information shown here comes from your profile settings.</p>' !!}</div>
            <div class="about-highlights">
                <span><i class="fa-solid fa-lightbulb" aria-hidden="true"></i> Problem solver</span>
                <span><i class="fa-solid fa-book-open" aria-hidden="true"></i> Always learning</span>
            </div>
        </div>
        <div class="about-visual" aria-hidden="true">
            <div class="about-window">
                <div class="about-window-top"><i></i><i></i><i></i><span>profile.focus</span></div>
                <div class="about-window-art">
                    <span class="about-art-bracket">&lt;/&gt;</span>
                    <span class="about-art-spark">✦</span>
                    <div class="about-art-tags">
                        <span>Strategy</span>
                        <span>Build</span>
                        <span>Quality</span>
                    </div>
                </div>
                <span class="about-window-caption">{{ $profile?->professional_title ?: 'Developer & Professional' }}</span>
            </div>
        </div>
    </section>

    <section class="section skills-section" id="keahlian" aria-labelledby="skills-title">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">What I work with</span>
                    <h2 id="skills-title">Skills</h2>
                    <p class="section-intro">Skills and tools, organized by category.</p>
                </div>
            </div>
            @if($skillCategories->isEmpty() && $uncategorizedSkills->isEmpty())
                <div class="empty-state skills-empty">
                    <span class="empty-mark" aria-hidden="true">✳</span>
                    <h3>Skills coming soon</h3>
                    <p>Skills added through the dashboard will appear here.</p>
                </div>
            @else
                <div class="skill-category-grid @if($skillGroupCount === 2 || $skillGroupCount === 4) skill-grid-two @endif">
                    @foreach($skillCategories as $category)
                        <section class="skill-category" aria-labelledby="skill-category-{{ $category->id }}">
                            <div class="skill-category-head">
                                <span class="skill-category-icon" aria-hidden="true"><i class="fa-solid {{ $skillIcon($category->name) }}"></i></span>
                                <h3 id="skill-category-{{ $category->id }}">{{ $category->name }}</h3>
                            </div>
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
                            <div class="skill-category-head">
                                <span class="skill-category-icon" aria-hidden="true"><i class="fa-solid fa-layer-group"></i></span>
                                <h3 id="uncategorized-skills-title">Other skills</h3>
                            </div>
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
            <div class="section-heading">
                <div>
                    <span class="eyebrow">Selected work</span>
                    <h2 id="projects-title">My Projects</h2>
                    <p class="section-intro">Selected projects and digital experiences.</p>
                </div>
                <span class="section-count">{{ $projects->count() }} {{ $projects->count() === 1 ? 'project' : 'projects' }}</span>
            </div>
            @if($projects->isEmpty())
                <div class="empty-state">
                    <span class="empty-mark" aria-hidden="true">✳</span>
                    <h3>Portfolio in progress</h3>
                    <p>Published projects will appear here.</p>
                </div>
            @else
                <div class="project-grid @if($projects->count() === 2 || ($projects->count() === 4 && ! $useFeaturedSpotlight)) project-grid-two @endif">
                    @foreach($projects as $project)
                        @php($isSpotlight = $useFeaturedSpotlight && $loop->first)
                        <article class="project-card @if($isSpotlight) project-card-spotlight @endif">
                            <a class="project-cover" href="{{ route('projects.show', $project->slug) }}" aria-label="View {{ $project->title }}">
                                @if($project->cover_image)
                                    <img src="{{ asset('storage/'.$project->cover_image) }}" alt="Project preview: {{ $project->title }}" loading="lazy" decoding="async">
                                @else
                                    <span class="project-placeholder" aria-hidden="true">
                                        <b>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</b>
                                        <span class="placeholder-glyph">&lt;/&gt;</span>
                                    </span>
                                @endif
                                @if($project->is_featured)
                                    <span class="cover-featured-badge"><i class="fa-solid fa-star" aria-hidden="true"></i> Featured</span>
                                @endif
                                <span class="cover-arrow" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                            </a>
                            <div class="project-info">
                                <h3><a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a></h3>
                                <p>{{ $project->summary }}</p>
                                @if(! empty($project->tech_stack))
                                    <div class="tech-list">
                                        @foreach($project->tech_stack as $technology)
                                            <span>{{ $technology }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                @if($isSpotlight)
                                    <a class="spotlight-link" href="{{ route('projects.show', $project->slug) }}">View case study <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if($experiences->isNotEmpty())
        <section class="section experience-section" id="pengalaman" aria-labelledby="experience-title">
            <div class="container experience-grid">
                <div>
                    <span class="eyebrow">Background</span>
                    <h2 id="experience-title">Experience</h2>
                    <p class="section-intro">Professional roles and contributions.</p>
                </div>
                <div class="timeline-list">
                    @foreach($experiences as $experience)
                        <article class="timeline-item">
                            <span class="timeline-date">{{ $experience->started_on->translatedFormat('M Y') }} — {{ $experience->ended_on?->translatedFormat('M Y') ?? 'Present' }}</span>
                            <h3>{{ $experience->role }}</h3>
                            <div class="timeline-company">{{ $experience->organization }}@if($experience->location) · {{ $experience->location }}@endif</div>
                            @if($experience->description)<p>{{ $experience->description }}</p>@endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section contact-section-wrap" id="kontak" aria-labelledby="contact-title">
        <div class="container">
            <div class="contact-card">
                <div class="contact-copy">
                    <span class="eyebrow">Let’s connect</span>
                    <h2 id="contact-title">Have a project in mind?</h2>
                    <p>Open to collaboration, professional opportunities, and conversations about digital products.</p>
                    <div class="contact-links">
                        @if($profile?->email)
                            <a class="contact-pill" href="mailto:{{ $profile->email }}">
                                <span class="contact-pill-icon" aria-hidden="true"><i class="fa-regular fa-envelope"></i></span>
                                <span>{{ $profile->email }}</span>
                            </a>
                        @endif
                        @if($whatsappUrl)
                            <a class="contact-pill" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
                                <span class="contact-pill-icon" aria-hidden="true"><i class="fa-brands fa-whatsapp"></i></span>
                                <span>Chat on WhatsApp</span>
                            </a>
                        @endif
                    </div>
                </div>
                <form class="contact-form" method="post" action="{{ route('contact.store') }}">
                    @csrf
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show contact-alert" role="status">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger contact-alert" role="alert">
                            <strong>Please check the highlighted fields below.</strong>
                        </div>
                    @endif
                    <div class="hp-field" aria-hidden="true">
                        <label>Website<input name="website" tabindex="-1" autocomplete="off"></label>
                    </div>
                    <div class="form-row">
                        <label>
                            <span class="label-text">Name</span>
                            <input name="name" value="{{ old('name') }}" required maxlength="120" placeholder="Your name" @error('name') aria-invalid="true" @enderror>
                            @error('name')<span class="field-error">{{ $message }}</span>@enderror
                        </label>
                        <label>
                            <span class="label-text">Email</span>
                            <input type="email" name="email" value="{{ old('email') }}" required maxlength="255" placeholder="you@email.com" @error('email') aria-invalid="true" @enderror>
                            @error('email')<span class="field-error">{{ $message }}</span>@enderror
                        </label>
                    </div>
                    <label>
                        <span class="label-text">Subject <span class="optional">(optional)</span></span>
                        <input name="subject" value="{{ old('subject') }}" maxlength="180" placeholder="What is this about?">
                    </label>
                    <label>
                        <span class="label-text">Message</span>
                        <textarea name="message" required minlength="20" maxlength="5000" rows="4" placeholder="Tell me a little about your idea..." @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                        @error('message')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <button class="button button-dark submit-button" type="submit">Send Message <i class="fa-solid fa-paper-plane button-icon" aria-hidden="true"></i></button>
                    <p class="privacy-note">Your message is only visible to the portfolio owner.</p>
                </form>
            </div>
        </div>
    </section>
</main>
@endsection
