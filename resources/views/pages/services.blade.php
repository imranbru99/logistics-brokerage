@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lanebridge brokers LTL, FTL, expedited, refrigerated, and warehouse cross-dock coordination for shippers across Chicago and national lanes.</p>
        <div class="grid-3">
            @foreach([
                ['ltl-tendering','LTL Tendering','https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1600&q=80'],
                ['ftl-truckload','FTL / Truckload','https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80'],
                ['expedited-freight','Expedited Freight','https://images.unsplash.com/photo-1605745341112-859df2793f69?auto=format&fit=crop&w=1600&q=80'],
                ['refrigerated-lanes','Refrigerated Lanes','https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80'],
                ['cross-dock-coord','Cross-Dock Coordination','https://images.unsplash.com/photo-1580674285054-bed31e145f59?auto=format&fit=crop&w=1600&q=80'],
                ['rate-quote-desk','Rate Quote Desk','https://images.unsplash.com/photo-1592838064575-70ed626d3a47?auto=format&fit=crop&w=1600&q=80'],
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
