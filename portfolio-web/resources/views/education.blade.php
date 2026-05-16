@extends('layouts.main')

@section('title', 'Education | Andhika Presha Saputra')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/education.css') }}"/>
    <style>
        .education-heading {
            text-align: center;
            margin-bottom: 64px;
        }
        .gradient-text-emerald {
            background: linear-gradient(to right, #34d399, #059669);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
@endsection

@section('content')
<section id="education">
    <div class="bg-glow" style="top:33%;left:0;width:600px;height:600px;background:rgba(52,211,153,.1)"></div>
    <div class="bg-glow" style="bottom:0;right:25%;width:500px;height:500px;background:rgba(45,212,191,.1)"></div>

    <div class="container section-intro" style="max-width:1024px">
        <div class="education-heading">
            <span class="section-label" style="color:var(--emerald-400)">Education</span>
            <h1 class="section-title">My <span class="gradient-text-emerald">Education</span></h1>
            <p class="section-subtitle" style="margin:0 auto">My academic journey and achievements in Information Technology.</p>
        </div>

        @forelse($education as $edu)
        <div class="edu-main-card mb-8">
            <i class="fas fa-graduation-cap deco-icon"></i>
            <div class="edu-content">
                <div>
                    <span class="edu-status-badge">{{ $edu->end_year ? 'Completed' : 'Still Ongoing' }}</span>
                    <h3>{{ $edu->degree }} of {{ $edu->field_of_study }}</h3>
                    <p class="uni">{{ $edu->school_name }}</p>
                    <div class="edu-meta">
                        <span><i class="fas fa-calendar"></i> {{ $edu->start_year }} - {{ $edu->end_year ?: 'Present' }}</span>
                    </div>
                </div>
            </div>
            <div class="edu-details mt-4 text-gray-400 text-sm leading-relaxed whitespace-pre-line border-t border-gray-800/50 pt-4">
                {{ $edu->description }}
            </div>
        </div>
        @empty
            <p class="text-gray-500 italic text-center py-10 w-full">No education records found.</p>
        @endforelse
    </div>
</section>
@endsection
