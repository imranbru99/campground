@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pinefold offers RV pads, tent loops, group sites, firewood & ice desks, bathhouse access, and trail-day add-ons across the Asheville foothills.</p>
        <div class="grid-3">
            @foreach([
                ['rv-pad-night','RV Pad Night','https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1600&q=80'],
                ['tent-loop-night','Tent Loop Night','https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1600&q=80'],
                ['group-site-booking','Group Site Booking','https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1600&q=80'],
                ['firewood-ice-desk','Firewood & Ice Desk','https://images.unsplash.com/photo-1537905569824-f89f14cceb68?auto=format&fit=crop&w=1600&q=80'],
                ['bathhouse-access-pack','Bathhouse Access Pack','https://images.unsplash.com/photo-1445308394109-4ec2920981b1?auto=format&fit=crop&w=1600&q=80'],
                ['trail-day-add-on','Trail-Day Add-On','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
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
