@extends('layouts.main')

@section('title', 'Experience | Andhika Presha Saputra')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/experience.css') }}"/>
    <style>
        .experience-heading {
            text-align: center;
            margin-bottom: 64px;
        }
    </style>
@endsection

@section('content')
<section id="experience">
    <div class="bg-glow" style="top:25%;right:0;width:500px;height:500px;background:rgba(139,92,246,.1)"></div>
    <div class="bg-glow" style="bottom:0;left:25%;width:400px;height:400px;background:rgba(168,85,247,.1)"></div>

    <div class="container section-intro" style="max-width:1024px">
        <div class="experience-heading">
            <span class="section-label">Experience</span>
            <h1 class="section-title">My <span class="gradient-text">Journey</span></h1>
            <p class="section-subtitle" style="margin:0 auto">My professional journey and the organizations I've been part of.</p>
        </div>

        <div class="timeline">
            <div class="timeline-line"></div>
            <div class="timeline-items">
                @forelse($experiences as $index => $exp)
                <div class="timeline-item {{ $index % 2 != 0 ? 'reverse' : '' }}">
                    <div class="timeline-dot"><div class="dot-ping"></div><div class="dot-inner"></div></div>
                    <div class="timeline-card">
                        <div class="exp-card">
                            <div class="card-glow"></div>
                            <div class="card-bg-deco"></div>
                            <div class="exp-icon">💼</div>
                            <div class="exp-header">
                                <div>
                                    <h3>{{ $exp->company }}</h3>
                                    <p class="role">{{ $exp->position }}</p>
                                </div>
                                <span class="period-badge">
                                    {{ \Carbon\Carbon::parse($exp->start_date)->format('M Y') }} - 
                                    {{ $exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->format('M Y') : 'Present' }}
                                </span>
                            </div>
                            <div class="exp-description mt-4 text-gray-400 text-sm leading-relaxed whitespace-pre-line">
                                {{ $exp->description }}
                            </div>
                            @if($exp->location)
                                <p class="text-xs text-gray-500 mt-2"><i class="fas fa-map-marker-alt mr-1"></i> {{ $exp->location }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="timeline-spacer"></div>
                </div>
                @empty
                    <p class="text-gray-500 italic text-center py-10 w-full">No experience records found.</p>
                @endforelse
            </div>
            <div class="timeline-end"></div>
        </div>
    </div>
</section>
@endsection
