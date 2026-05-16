@extends('layouts.main')

@section('content')
<section id="home">
    <div class="hero-background">
        <div class="hero-orb hero-orb--purple"></div>
        <div class="hero-orb hero-orb--blue"></div>
        <div class="hero-orb hero-orb--pink"></div>
        <div class="hero-grid-pattern"></div>
        <div class="hero-vignette"></div>
    </div>

    <div class="container">
        <div class="hero-content">

            <div class="hero-text">
                <div class="hero-badge">
                    <span class="ping-dot"><span></span><span></span></span>
                    Available for Projects
                </div>

                <h1 class="hero-name">
                    Hi, I'm
                    <span class="highlight">
                        <span class="gradient-text">Andhika</span>
                        <span class="underline-glow"></span>
                        <span class="underline-solid"></span>
                    </span>
                </h1>

                <div class="hero-typed">
                    <span class="prefix">&gt; </span>
                    <div class="typed-text">A Fullstack Developer</div>
                </div>

                <p class="hero-description">
                    I craft beautiful, performant web and mobile applications with modern technologies. Passionate about creating seamless user experiences.
                </p>

                <div class="hero-buttons">
                    <a href="{{ route('contact') }}" class="btn-primary">Let's Talk <i class="fas fa-arrow-right"></i></a>
                    <a href="{{ asset('assets/documents/CV_Andhika_Presha_Saputra.pdf') }}" download class="btn-secondary" target="_blank">
                        <i class="fas fa-download"></i> Download CV
                    </a>
                </div>

                <div class="hero-socials">
                    <span class="label">Find me on</span>
                    <div class="line"></div>
                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=contact.dhikaa@gmail.com" target="_blank" title="Email"><i class="fas fa-envelope"></i></a>
                    <a href="https://www.linkedin.com/in/andhika-presha-saputra-23b0232b0/" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://github.com/Dhikaaapr" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
                    <a href="https://www.instagram.com/dhikprs" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <div class="hero-image-wrapper">
                <div class="hero-image-container">
                    <div class="hero-ring-outer"></div>
                    <div class="hero-ring-inner"></div>
                    <div class="hero-image-glow"></div>

                    <div class="hero-image-float">
                        <div class="hero-image-border">
                            <div class="image-inner">
                                <img src="{{ asset('assets/profile/foto-andhika-porto.jpg') }}" alt="Andhika Presha Saputra"/>
                            </div>
                        </div>

                        <div class="floating-badge floating-badge--status">
                            <div class="badge-row">
                                <div class="status-dot"><div class="dot-ping"></div><div class="dot"></div></div>
                                <span class="badge-text">Open for Work</span>
                            </div>
                        </div>

                        <div class="floating-badge floating-badge--experience">
                            <div style="text-align:center">
                                <span class="big-number gradient-text">3+</span>
                                <p class="small-label">Years Coding</p>
                            </div>
                        </div>

                        <div class="floating-badge floating-badge--tech">
                            <div style="text-align:center">
                                <span class="big-number gradient-text">15+</span>
                                <p class="small-label">Technologies</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
