@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Aeroncrest offers Aviation Skills Diagnostic, Propulsion Math Coaching, FAA Regulations Block, Second Street Wind Tunnel Lab, Aeronautical Learner Cohort, and Chief Instructor Progress Review across Dayton, Downtown, Beavercreek, Huber Heights & Miami Valley.</p>
        <div class="grid-3">
            @foreach([
                ['aviation-skills-diagnostic','Aviation Skills Diagnostic','https://images.unsplash.com/photo-1517976487492-5750f31954c3?auto=format&fit=crop&w=1600&q=80'],
                ['propulsion-math-coaching','Propulsion Math Coaching','https://images.unsplash.com/photo-1446776877081-d28269c5b52d?auto=format&fit=crop&w=1600&q=80'],
                ['faa-regulations-block','FAA Regulations Block','https://images.unsplash.com/photo-1451187586969-59503bb93c96?auto=format&fit=crop&w=1600&q=80'],
                ['second-street-wind-tunnel-lab','Second Street Wind Tunnel Lab','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['aeronautical-learner-cohort','Aeronautical Learner Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['chief-instructor-progress-review','Chief Instructor Progress Review','https://images.unsplash.com/photo-1526374965328-7f61d4dc18e9?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
