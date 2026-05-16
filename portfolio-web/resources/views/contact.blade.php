@extends('layouts.main')

@section('title', 'Contact | Andhika Presha Saputra')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}"/>
    <style>
        .contact-section-wrapper {
            padding-top: calc(var(--nav-height) + 20px);
        }
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.875rem;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
    </style>
@endsection

@section('content')
<section id="contact">
    <div class="bg-glow" style="bottom:0;left:25%;width:384px;height:384px;background:rgba(139,92,246,.1)"></div>

    <div class="container section-intro">
        <div class="contact-card">
            <div class="contact-grid">

                <div class="contact-info">
                    <div class="deco-circle-1"></div>
                    <div class="deco-circle-2"></div>

                    <div class="info-top">
                        <span class="info-badge">Contact</span>
                        <h1>Let's start a <br/><span class="gradient-text">conversation</span></h1>
                        <p class="info-desc">Have a project in mind? Let's create something amazing together.</p>
                    </div>

                    <div class="info-bottom">
                        <a href="mailto:contact.dhikaa@gmail.com" class="email-link">
                            <div class="email-icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <p class="email-label">Email Me</p>
                                <p class="email-addr">contact.dhikaa@gmail.com</p>
                            </div>
                        </a>

                        <div class="contact-socials">
                            <p class="soc-label">Follow Me</p>
                            <div class="slinks">
                                <a href="https://www.linkedin.com/in/andhika-presha-saputra-23b0232b0/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                <a href="https://github.com/Dhikaaapr" target="_blank"><i class="fab fa-github"></i></a>
                                <a href="https://www.instagram.com/dhikprs" target="_blank"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="contact-form-panel">
                    <div style="width:100%">
                        @if(session('success'))
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.send') }}" method="post" class="contact-form">
                            @csrf
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="name">Nama Lengkap</label>
                                    <input type="text" id="name" name="name" placeholder="Nama Anda" value="{{ old('name') }}" required/>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" placeholder="email@contoh.com" value="{{ old('email') }}" required/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="subject">Subjek</label>
                                <input type="text" id="subject" name="subject" placeholder="Judul Pesan" value="{{ old('subject') }}" required/>
                            </div>
                            <div class="form-group">
                                <label for="message">Pesan</label>
                                <textarea id="message" name="message" placeholder="Tulis pesan Anda di sini..." required>{{ old('message') }}</textarea>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="submit-btn" id="submitBtn">
                                    Kirim Pesan <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
