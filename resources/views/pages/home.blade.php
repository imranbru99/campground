@extends('layouts.app')

@section('title', 'Pinefold Campground')
@section('meta_description', 'Asheville camping with RV pads, tent loops, and fire-ready sites — every reservation, bathhouse stock, and guest invoice on one ops board.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pinefold<br>Campground</h1>
        <p>Asheville camping with RV pads, tent loops, and fire-ready sites — every reservation, bathhouse stock, and guest invoice on one ops board.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve a campsite</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse campground services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pinefold offers RV pads, tent loops, group sites, firewood & ice desks, bathhouse access, and trail-day add-ons across the Asheville foothills.</p>
        <div class="grid-3">
            @foreach([
                ['rv-pad-night','RV Pad Night','Hookups with length and amp notes.','https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1600&q=80'],
                ['tent-loop-night','Tent Loop Night','Wooded sites with fire rings.','https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1600&q=80'],
                ['group-site-booking','Group Site Booking','Cluster pads for reunions.','https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Blue Ridge guests choose Pinefold</h2>
        <p class="lede">A campground that treats site maps, quiet hours, and check-in notes as one system — not a clipboard at the gate.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Pads that match your rig</h3>
                <p>Amperage and length notes live on the reservation.</p>
            </div>
            <div class="panel">
                <h3>Bathhouses that stay stocked</h3>
                <p>Supply counts feed the same board as sites.</p>
            </div>
            <div class="panel">
                <h3>ERP-run guest nights</h3>
                <p>Arrivals, add-ons, and invoices share one view.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pinefold ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>86</strong> Sites booked</div>
                    <div class="metric"><strong>$41k</strong> Month revenue</div>
                    <div class="metric"><strong>14</strong> Arrivals today</div>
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
