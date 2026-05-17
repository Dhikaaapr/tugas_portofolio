@extends('layouts.main')

@section('title', 'Experience | Andhika Presha Saputra')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/experience.css') }}"/>
    <style>
        .experience-heading {
            text-align: center;
            margin-bottom: 80px;
        }
        .gradient-text-purple {
            background: linear-gradient(to right, #a78bfa, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Timeline Specific Styles */
        .timeline-container {
            position: relative;
            max-width: 1000px;
            margin: 0 auto;
        }
        .timeline-line {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 100%;
            background: linear-gradient(to bottom, transparent, rgba(139, 92, 246, 0.2), transparent);
        }
        .timeline-item {
            display: flex;
            justify-content: flex-end;
            padding-right: 50%;
            position: relative;
            margin-bottom: 60px;
            width: 100%;
        }
        .timeline-item.left {
            justify-content: flex-start;
            padding-right: 0;
            padding-left: 50%;
        }
        .timeline-dot {
            position: absolute;
            left: 50%;
            top: 20px;
            transform: translateX(-50%);
            width: 12px;
            height: 12px;
            background: #8b5cf6;
            border-radius: 50%;
            box-shadow: 0 0 15px rgba(139, 92, 246, 0.8);
            z-index: 2;
        }
        .exp-card {
            width: 90%;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 1.5rem;
            padding: 2.5rem;
            position: relative;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        .exp-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
            background: rgba(255, 255, 255, 0.04);
            transform: translateY(-5px);
        }
        .exp-date-badge {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: rgba(139, 92, 246, 0.1);
            color: #a78bfa;
            padding: 0.4rem 0.8rem;
            border-radius: 99px;
            font-size: 0.7rem;
            font-weight: 800;
            border: 1px solid rgba(139, 92, 246, 0.2);
        }
        .exp-icon {
            width: 40px;
            height: 40px;
            background: rgba(139, 92, 246, 0.15);
            color: #a78bfa;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        .exp-role {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            line-height: 1.2;
            margin-bottom: 0.5rem;
        }
        .exp-subrole {
            color: #a78bfa;
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            display: block;
        }
        .exp-description {
            list-style: none;
            padding: 0;
            margin: 0 0 1.5rem 0;
        }
        .exp-description li {
            position: relative;
            padding-left: 1.5rem;
            margin-bottom: 0.75rem;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            line-height: 1.5;
        }
        .exp-description li::before {
            content: "•";
            position: absolute;
            left: 0;
            color: #8b5cf6;
            font-weight: bold;
        }
        .exp-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .exp-tag {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.5);
            padding: 0.3rem 0.7rem;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .timeline-line { left: 20px; transform: none; }
            .timeline-dot { left: 20px; transform: none; }
            .timeline-item { justify-content: flex-start; padding-left: 50px; padding-right: 0; }
            .timeline-item.left { padding-left: 50px; }
            .exp-card { width: 100%; }
        }
    </style>
@endsection

@section('content')
<section id="experience">
    <div class="bg-glow" style="top:10%;right:0;width:600px;height:600px;background:rgba(139,92,246,.08)"></div>
    <div class="bg-glow" style="bottom:20%;left:0;width:500px;height:500px;background:rgba(124,58,237,.08)"></div>

    <div class="container section-intro" style="max-width:1100px">
        <div class="experience-heading">
            <span class="section-label" style="color:#a78bfa">Experience</span>
            <h1 class="section-title">My <span class="gradient-text-purple">Journey</span></h1>
            <p class="section-subtitle" style="margin:0 auto">My professional journey and the organizations I've been part of.</p>
        </div>

        <div class="timeline-container">
            <div class="timeline-line"></div>
            
            @forelse($experiences as $index => $exp)
            <div class="timeline-item {{ $index % 2 != 0 ? 'left' : '' }}">
                <div class="timeline-dot"></div>
                <div class="exp-card">
                    <div class="exp-date-badge">{{ $exp->start_date }} - {{ $exp->end_date ?: 'Present' }}</div>
                    
                    <div class="exp-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    
                    <h3 class="exp-role">{{ $exp->company }}</h3>
                    <span class="exp-subrole">{{ $exp->position }}</span>
                    
                    <ul class="exp-description">
                        @foreach(explode("\n", trim($exp->description)) as $point)
                            @if(trim($point))
                                <li>{{ ltrim(trim($point), '• ') }}</li>
                            @endif
                        @endforeach
                    </ul>
                    
                    @if($exp->technologies)
                    <div class="exp-tags">
                        @foreach(explode(',', $exp->technologies) as $tag)
                            <span class="exp-tag">{{ trim($tag) }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            @empty
                <div class="text-center py-20 glass-card rounded-[2rem] w-full">
                    <p class="text-gray-500 italic">No journey records found. Please add them in Admin Panel.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
