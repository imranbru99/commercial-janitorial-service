@extends('layouts.app')

@section('title', 'Floorcrest Janitorial')
@section('meta_description', 'Atlanta facility cleaning with zone maps, restroom programs, and ERP-tracked night crews — audited floors, not hope-based mopping.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Floorcrest<br>Janitorial</h1>
        <p>Atlanta facility cleaning with zone maps, restroom programs, and ERP-tracked night crews — audited floors, not hope-based mopping.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a facility quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View janitorial programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Floorcrest delivers nightly office janitorial, floor care, restroom programs, day-porter coverage, and post-construction cleans across Metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['nightly-janitorial','Nightly Janitorial','Zone maps with punch photos.','https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1600&q=80'],
                ['floor-care','Floor Care','Wax and extraction on cycle.','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
                ['day-porter','Day Porters','Lobby loops with radio contacts.','https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Metro Atlanta facilities pick Floorcrest</h2>
        <p class="lede">Building managers sleep better when night routes, supply par levels, and invoices share one record.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Zone checklists</h3>
                <p>Every floor lists restrooms, kitchens, and special areas.</p>
            </div>
            <div class="panel">
                <h3>Night-route discipline</h3>
                <p>Crew arrival, alarms, and punch photos sit on the job.</p>
            </div>
            <div class="panel">
                <h3>ERP-run contracts</h3>
                <p>Square footage, supply burns, and invoices stay auditable.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Floorcrest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>31</strong> Active sites</div>
                    <div class="metric"><strong>$268k</strong> Pipeline</div>
                    <div class="metric"><strong>44</strong> Supply bins</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
