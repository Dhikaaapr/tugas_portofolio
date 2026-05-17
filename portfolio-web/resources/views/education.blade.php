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
    <div class="bg-glow" style="top:20%;left:0;width:600px;height:600px;background:rgba(52,211,153,.1)"></div>
    <div class="bg-glow" style="bottom:0;right:25%;width:500px;height:500px;background:rgba(45,212,191,.1)"></div>

    <div class="container section-intro" style="max-width:1100px">
        <div class="education-heading">
            <span class="section-label" style="color:var(--emerald-400)">Education</span>
            <h1 class="section-title">My <span class="gradient-text-emerald">Education</span></h1>
            <p class="section-subtitle" style="margin:0 auto">My academic journey and achievements in Information Technology.</p>
        </div>

        @forelse($education as $edu)
        <div class="edu-wrapper mb-20">
            {{-- Main Header Card --}}
            <div class="edu-main-card">
                <i class="fas fa-graduation-cap deco-icon"></i>
                <div class="edu-content">
                    <div>
                        <span class="edu-status-badge">
                            {{ str_contains(strtolower($edu->end_year), 'ongoing') ? 'Still Ongoing' : 'Graduated' }}
                        </span>
                        <h3>{{ $edu->degree }} of {{ $edu->field_of_study }}</h3>
                        <p class="uni">{{ $edu->school_name }}</p>
                        
                        <div class="edu-meta">
                            <span>
                                <i class="far fa-calendar-alt"></i>
                                {{ $edu->start_year }} - {{ $edu->end_year ?: 'Present' }}
                            </span>
                            @if($edu->location)
                            <span>
                                <i class="fas fa-map-marker-alt"></i>
                                {{ $edu->location }}
                            </span>
                            @endif
                        </div>
                    </div>

                    @if($edu->gpa)
                    <div class="gpa-circle">
                        <span class="gpa-val">{{ $edu->gpa }}</span>
                        <span class="gpa-label">GPA / 4.00</span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Grid Overview & Achievements --}}
            <div class="edu-grid">
                {{-- Column 1: Overview --}}
                <div class="edu-overview-card">
                    <div class="icon-box">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h4>Overview</h4>
                    <p>{{ $edu->description }}</p>
                </div>

                {{-- Column 2: Key Achievements --}}
                <div class="achievements-section">
                    <div class="achievements-header">
                        <div class="icon-box">
                            <i class="fas fa-star"></i>
                        </div>
                        <h4>Key Achievements</h4>
                    </div>
                    
                    <div class="achievement-cards">
                        @if($edu->achievements)
                            @php
                                // Pecah pencapaian berdasarkan baris kosong untuk membagi jadi beberapa card
                                $achievement_blocks = preg_split("/\n\s*\n/", trim($edu->achievements));
                            @endphp
                            
                            @foreach($achievement_blocks as $block)
                                @php
                                    $lines = explode("\n", trim($block));
                                    $title = $lines[0];
                                    $desc = isset($lines[1]) ? implode("\n", array_slice($lines, 1)) : '';
                                @endphp
                                <div class="achievement-card">
                                    <h5>{{ $title }}</h5>
                                    @if($desc)
                                        <p>{!! nl2br(e($desc)) !!}</p>
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <p class="text-gray-600 italic">No achievements listed.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
            <div class="text-center py-20 edu-main-card">
                <p class="text-gray-500 italic">No education records found. Please add them in Admin Panel.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection
