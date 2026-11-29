@extends('layouts.app')

@section('title', 'Verdanthelm Footprint Routes')
@section('meta_description', 'Bend sustainable tourism with impact boards, host windows, and lodging holds on one chart - not a greenwashed brochure that loses the next low-impact slot.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Verdanthelm<br>Footprint Routes</h1>
        <p>Bend sustainable tourism with impact boards, host windows, and lodging holds on one chart - not a greenwashed brochure that loses the next low-impact slot.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a footprint route</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse route services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Verdanthelm provides intake briefs, host-match desks, route itinerary stacks, impact packet routing, low-impact lodging logistics, and travel-week support across Bend sustainable corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Impact goals and pace first.','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['host-match-desk','Host Match Desk','Protocol notes before tickets.','https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1600&q=80'],
                ['route-itinerary','Route Itinerary','Days through last low-impact close.','https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Bend travelers choose Verdanthelm</h2>
        <p class="lede">A sustainable tourism desk that treats intake briefs, host desks, and impact logistics as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Impact boards that stick</h3>
                <p>Host notes and low-impact windows live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Host windows that do not drift</h3>
                <p>Travel holds sit beside trail maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run footprint ops</h3>
                <p>Trips, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Verdanthelm ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>15</strong> Routes in pipeline</div>
                    <div class="metric"><strong>$520k</strong> Booking pipeline</div>
                    <div class="metric"><strong>10</strong> Open intake slots</div>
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
