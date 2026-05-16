@extends('layouts.main')

@section('title', 'Projects | Andhika Presha Saputra')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/projects.css') }}"/>
    <style>
        .projects-page-intro {
            padding-top: calc(var(--nav-height) + 40px);
        }
    </style>
@endsection

@section('content')
<section id="projects">
    <div class="bg-glow" style="top:50%;left:-160px;width:384px;height:384px;background:rgba(168,85,247,.15)"></div>
    <div class="bg-glow" style="bottom:0;right:0;width:500px;height:500px;background:rgba(99,102,241,.1)"></div>

    <div class="container section-intro">
        <div class="projects-header">
            <div>
                <span class="section-label">Projects</span>
                <h1 class="section-title">Featured <span class="gradient-text">Works</span></h1>
                <p class="section-subtitle">Some things I've built with love, expertise, and a pinch of magical ingredients.</p>
            </div>
        </div>
    </div>

    <div class="projects-scroll section-intro" id="projScroll">
        @php
            $gradients = [
                'linear-gradient(135deg,#FF512F,#DD2476)',
                'linear-gradient(135deg,#134E5E,#71B280)',
                'linear-gradient(135deg,#5D26C1,#a17fe0)',
                'linear-gradient(135deg,#2C5364,#203A43)',
                'linear-gradient(135deg,#8E2DE2,#4A00E0)',
                'linear-gradient(135deg,#00c6ff,#0072ff)',
            ];
        @endphp

        @forelse($projects as $index => $project)
        <a href="#modal-{{ $project->id }}" class="project-card" style="background: {{ $gradients[$index % count($gradients)] }}">
            <div class="phone-frame">
                <div class="phone-inner">
                    @if(Str::endsWith($project->image_url, ['.mp4', '.webm', '.ogg']))
                        <video src="{{ $project->image_url }}" autoplay muted loop playsinline></video>
                    @else
                        <img src="{{ $project->image_url }}" alt="{{ $project->title }}" style="width:100%;height:100%;object-fit:cover;">
                    @endif
                </div>
            </div>
            <div class="card-overlay"></div>
            <div class="card-hover-overlay" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent 60%)"></div>
            <span class="mobile-badge">📱 {{ $project->category }}</span>
            <div class="card-content">
                <h3>{{ $project->title }}</h3>
                <p class="card-desc">{{ $project->short_description }}</p>
                <div class="tech-tags">
                    @foreach(explode(',', $project->technologies) as $tech)
                        <span>{{ trim($tech) }}</span>
                    @endforeach
                </div>
                <div class="watch-text"><i class="fas fa-eye"></i> Click to view details</div>
            </div>
        </a>
        @empty
            <p class="text-gray-500 italic text-center py-10 w-full">No projects showcased yet.</p>
        @endforelse
    </div>
</section>

{{-- Modals --}}
@foreach($projects as $project)
<div class="project-modal" id="modal-{{ $project->id }}">
    <a href="#projects" class="modal-close-overlay"></a>
    <div class="modal-content-wrapper modal-mobile-view">
        <a href="#projects" class="close-btn"><i class="fas fa-times"></i></a>
        <div class="modal-phone-frame">
            <div class="modal-phone-glow"></div>
            <div class="modal-phone-inner">
                <div class="notch"></div>
                @if(Str::endsWith($project->image_url, ['.mp4', '.webm', '.ogg']))
                    <video src="{{ $project->image_url }}" controls autoplay muted loop playsinline></video>
                @else
                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}" style="width:100%;height:100%;object-fit:cover;">
                @endif
            </div>
        </div>
        <div class="modal-info-card">
            <h3>{{ $project->title }}</h3>
            <div class="tags">
                @foreach(explode(',', $project->technologies) as $tech)
                    <span>{{ trim($tech) }}</span>
                @endforeach
            </div>
            <p>{{ $project->description }}</p>
            <div class="modal-links" style="display: flex; gap: 10px; margin-top: 20px;">
                <a href="{{ $project->github_link }}" target="_blank" class="visit-btn">GitHub <i class="fab fa-github"></i></a>
                @if($project->live_link)
                    <a href="{{ $project->live_link }}" target="_blank" class="visit-btn" style="background: var(--violet-600)">Live Demo <i class="fas fa-external-link-alt"></i></a>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection
