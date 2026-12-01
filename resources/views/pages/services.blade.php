@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Polyinstforge offers Polytechnic Skills Diagnostic, Engineering Math Coaching, Technical Communication Block, Tryon St Study Lab, Polytechnic Project Cohort, and Program Director Progress Review across Charlotte, Concord, Gastonia, Huntersville & Metro Charlotte.</p>
        <div class="grid-3">
            @foreach([
                ['polytechnic-skills-diagnostic','Polytechnic Skills Diagnostic','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['engineering-math-coaching','Engineering Math Coaching','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['technical-communication-block','Technical Communication Block','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
                ['tryon-st-study-lab','Tryon St Study Lab','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['polytechnic-project-cohort','Polytechnic Project Cohort','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['program-director-progress-review','Program Director Progress Review','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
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
