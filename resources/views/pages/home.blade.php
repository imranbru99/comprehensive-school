@extends('layouts.app')

@section('title', 'Fairmeadow Comprehensive')
@section('meta_description', 'Manchester comprehensive with open-enrollment pathways, inclusion support, varsity signups, and counseling slots on one ERP — so timetables, activity fees, and family forums stop scattering across inboxes.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Fairmeadow<br>Comprehensive</h1>
        <p>Manchester comprehensive with open-enrollment pathways, inclusion support, varsity signups, and counseling slots on one ERP — so timetables, activity fees, and family forums stop scattering across inboxes.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a campus forum</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore comprehensive pathways</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fairmeadow offers campus forums, academic pathways, learning support blocks, athletics registration, counseling appointments, and community events across Hillsborough County.</p>
        <div class="grid-3">
            @foreach([
                ['campus-forum','Campus Forum','Tour with pathway fair.','https://images.unsplash.com/photo-1541332197800-0d67ad48114c?auto=format&fit=crop&w=1600&q=80'],
                ['academic-pathways','Academic Pathways','College, trades, and arts strands.','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['learning-support','Learning Support','Inclusion blocks and access plans.','https://images.unsplash.com/photo-1571268908658-916d646f8f63?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Hillsborough families choose Fairmeadow</h2>
        <p class="lede">A comprehensive campus that treats pathway choices, learning support, athletics, counseling, and community nights as one student record — not separate portals.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Pathways without hidden prerequisites</h3>
                <p>Course planners show support flags and options before schedule lock.</p>
            </div>
            <div class="panel">
                <h3>Inclusion support with visible plans</h3>
                <p>Learning plans sync to tutors and guardians with review dates.</p>
            </div>
            <div class="panel">
                <h3>Community nights that close loops</h3>
                <p>Forum RSVPs capture questions registrars answer in writing.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Fairmeadow ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>1486</strong> Enrolled students</div>
                    <div class="metric"><strong>$1.18M</strong> Fee pipeline</div>
                    <div class="metric"><strong>41</strong> Pathway seats open</div>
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
