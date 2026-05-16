@extends('layouts.main')

@section('title', 'Skills | Andhika Presha Saputra')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/skills.css') }}"/>
    <style>
        .skills-table thead th:first-child {
            border-radius: 16px 0 0 0;
        }
        .skills-table thead th:last-child {
            border-radius: 0 16px 0 0;
        }
        .skills-table tbody tr:last-child td:first-child {
            border-radius: 0 0 0 16px;
        }
        .skills-table tbody tr:last-child td:last-child {
            border-radius: 0 0 16px 0;
        }
    </style>
@endsection

@section('content')
<section id="skills">
    <div class="bg-glow" style="bottom:0;left:25%;width:500px;height:500px;background:rgba(99,102,241,.1)"></div>
    <div class="bg-glow" style="top:25%;right:-80px;width:320px;height:320px;background:rgba(139,92,246,.15)"></div>

    <div class="container section-intro">
        <div>
            <span class="section-label">Skills</span>
            <h1 class="section-title">Technologies I <span class="gradient-text">Work With</span></h1>
            <p class="section-subtitle">I love crafting aesthetic user experiences using modern technologies and best practices.</p>
        </div>

        <div class="skills-categories">
            @forelse($skills as $category => $categorySkills)
            <div>
                <div class="skill-category-header">
                    <h3>{{ $category }}</h3>
                    <div class="line"></div>
                </div>
                <div class="skills-row">
                    @foreach($categorySkills as $skill)
                    <div class="skill-card">
                        {{-- Random color for glow if not defined --}}
                        <div class="glow" style="background: var(--violet-500)"></div>
                        <div class="card-inner">
                            <div class="skill-icon" style="background:rgba(139,92,246,.1);color:var(--violet-400)">
                                @if(Str::contains($skill->icon, '<svg') || Str::contains($skill->icon, 'fa-'))
                                    {!! $skill->icon !!}
                                @else
                                    <span class="text-xl">{{ $skill->icon ?: '🔹' }}</span>
                                @endif
                            </div>
                            <span class="skill-name">{{ $skill->name }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
                <p class="text-gray-500 italic text-center py-10">No skills added yet.</p>
            @endforelse
        </div>

        <table class="skills-table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Technologies</th>
                    <th>Count</th>
                </tr>
            </thead>
            <tbody>
                @foreach($skills as $category => $categorySkills)
                <tr>
                    <td class="table-category">{{ $category }}</td>
                    <td>{{ $categorySkills->pluck('name')->implode(', ') }}</td>
                    <td style="text-align:center;font-weight:700;color:var(--violet-400)">{{ $categorySkills->count() }}+</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
