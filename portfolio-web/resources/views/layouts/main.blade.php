<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Portfolio | Andhika Presha Saputra')</title>
    <meta name="description" content="Andhika Presha Saputra is a Fullstack Developer building modern, responsive web and mobile applications."/>
    <meta name="keywords" content="Andhika Presha Saputra, Fullstack Developer, Web Developer, Portfolio"/>
    <meta name="author" content="Andhika Presha Saputra"/>
    <meta name="theme-color" content="#07070d"/>

    <meta property="og:title" content="@yield('title', 'Portfolio | Andhika Presha Saputra')"/>
    <meta property="og:description" content="Fullstack Developer building modern web and mobile applications."/>
    <meta property="og:image" content="{{ asset('assets/profile/foto-andhika-porto.jpg') }}"/>

    <link rel="icon" type="image/png" href="{{ asset('assets/profile/foto-andhika-porto.jpg') }}"/>

    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}"/>
    <link rel="stylesheet" href="{{ asset('css/components.css') }}"/>
    <link rel="stylesheet" href="{{ asset('css/hero.css') }}"/>
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}"/>
    @yield('extra-css')

    <style>
        .nav-links a.active {
            color: var(--text-primary);
        }
    </style>
</head>
<body>

<input type="checkbox" id="menu-toggle" class="mobile-toggle-checkbox" aria-hidden="true"/>

<header>
    <nav class="navbar" id="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="nav-logo gradient-text">&lt;Andhika /&gt;</a>

            <div class="nav-links" id="navLinks">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                <a href="{{ route('skills') }}" class="{{ request()->routeIs('skills') ? 'active' : '' }}">Skills</a>
                <a href="{{ route('projects') }}" class="{{ request()->routeIs('projects') ? 'active' : '' }}">Projects</a>
                <a href="{{ route('experience') }}" class="{{ request()->routeIs('experience') ? 'active' : '' }}">Experience</a>
                <a href="{{ route('education') }}" class="{{ request()->routeIs('education') ? 'active' : '' }}">Education</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            </div>

            <div class="nav-socials">
                <a href="https://mail.google.com/mail/?view=cm&fs=1&to=contact.dhikaa@gmail.com" target="_blank" title="Email"><i class="fas fa-envelope"></i></a>
                <a href="https://www.linkedin.com/in/andhika-presha-saputra-23b0232b0/" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="https://github.com/Dhikaaapr" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
            </div>

            <label for="menu-toggle" class="mobile-toggle" aria-label="Menu"></label>
        </div>
    </nav>
</header>

<div class="mobile-menu" id="mobMenu">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
    <a href="{{ route('skills') }}" class="{{ request()->routeIs('skills') ? 'active' : '' }}">Skills</a>
    <a href="{{ route('projects') }}" class="{{ request()->routeIs('projects') ? 'active' : '' }}">Projects</a>
    <a href="{{ route('experience') }}" class="{{ request()->routeIs('experience') ? 'active' : '' }}">Experience</a>
    <a href="{{ route('education') }}" class="{{ request()->routeIs('education') ? 'active' : '' }}">Education</a>
    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
    <div class="mobile-socials">
        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=contact.dhikaa@gmail.com" target="_blank"><i class="fas fa-envelope"></i></a>
        <a href="https://www.linkedin.com/in/andhika-presha-saputra-23b0232b0/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
        <a href="https://github.com/Dhikaaapr" target="_blank"><i class="fab fa-github"></i></a>
        <a href="https://www.instagram.com/dhikprs" target="_blank"><i class="fab fa-instagram"></i></a>
    </div>
</div>

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="footer-bg"><div class="sky"></div></div>
    <div class="footer-glow"></div>

    <div class="footer-content">
        <div class="footer-inner">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="logo gradient-text">&lt;Andhika /&gt;</a>
                <p class="made-with">Made with <span class="heart">❤</span> by Andhika Presha Saputra</p>
                <p class="copyright">&copy; {{ date('Y') }} All rights reserved.</p>
            </div>

            <div class="footer-socials">
                <a href="mailto:contact.dhikaa@gmail.com" target="_blank"><i class="fas fa-envelope"></i></a>
                <a href="https://www.linkedin.com/in/andhika-presha-saputra-23b0232b0/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                <a href="https://github.com/Dhikaaapr" target="_blank"><i class="fab fa-github"></i></a>
                <a href="https://www.instagram.com/dhikprs" target="_blank"><i class="fab fa-instagram"></i></a>
            </div>

            <a href="#home" class="back-to-top" style="text-decoration:none">
                Back to top <i class="fas fa-arrow-up"></i>
            </a>
        </div>
    </div>
</footer>

@yield('extra-js')

</body>
</html>
