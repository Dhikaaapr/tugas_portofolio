@extends('layouts.main')

@section('title', 'About | Andhika Presha Saputra')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}"/>
    <style>
        .about-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 8px;
        }
        .about-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-secondary);
            font-size: 1rem;
        }
        .about-list li i {
            color: var(--violet-400);
            font-size: 0.75rem;
            flex-shrink: 0;
        }
    </style>
@endsection

@section('content')
<section id="about">
    <div class="bg-glow" style="top:0;right:0;width:600px;height:600px;background:rgba(139,92,246,.1)"></div>
    <div class="bg-glow" style="bottom:0;left:0;width:400px;height:400px;background:rgba(99,102,241,.1)"></div>

    <div class="container">
        <div class="about-grid">
            <div class="about-image section-intro">
                <div class="about-decoration-1"></div>
                <div class="about-decoration-2"></div>
                <div class="about-image-card">
                    <div class="about-image-inner">
                        <div class="about-image-aspect">
                            <img src="{{ asset('assets/profile/foto-andhika-porto.jpg') }}" alt="About Andhika"/>
                        </div>
                        <div class="about-image-overlay"></div>
                    </div>
                </div>

                <div class="about-floating-stats">
                    <div class="stats-row">
                        <div class="stat-item">
                            <div class="stat-value gradient-text">10+</div>
                            <div class="stat-label">Projects</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value gradient-text">15+</div>
                            <div class="stat-label">Technologies</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="about-text-content section-intro">
                <div>
                    <span class="section-label">About Me</span>
                    <h1 class="section-title">Turning ideas into <span class="gradient-text">reality</span></h1>
                </div>

                <div class="about-description-block">
                    <p>I'm a passionate Fullstack Developer based in Indonesia, specializing in building modern web and mobile applications.</p>
                    <p>I love crafting beautiful user interfaces and creating seamless user experiences. My expertise spans from frontend technologies like React and Next.js to backend frameworks like Laravel and Express.</p>
                    <p>I'm currently pursuing my degree at Universitas Paramadina while working on exciting projects that combine my skills in web and mobile development.</p>
                </div>

                <ul class="about-list">
                    <li><i class="fas fa-check-circle"></i> Frontend & Backend Development</li>
                    <li><i class="fas fa-check-circle"></i> Mobile App Development (Flutter)</li>
                    <li><i class="fas fa-check-circle"></i> REST API Design & Integration</li>
                    <li><i class="fas fa-check-circle"></i> Database Architecture</li>
                </ul>

                <div class="feature-cards">
                    <div class="feature-card">
                        <div class="feature-icon-box violet"><i class="fas fa-code"></i></div>
                        <span>Clean Code</span>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon-box purple"><i class="fas fa-sparkles"></i></div>
                        <span>Modern UI</span>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon-box indigo"><i class="fas fa-bolt"></i></div>
                        <span>Fast Delivery</span>
                    </div>
                </div>

                <a href="{{ route('contact') }}" class="about-cta">Let's work together <span class="arrow">→</span></a>
            </div>
        </div>
    </div>
</section>
@endsection
