@extends('layouts.app')

@section('title', 'Lanebridge Freight Brokerage')
@section('meta_description', 'LTL and FTL tendering for Midwest shippers — carriers vetted, rates documented, and exception desks that answer before the dock clock runs out.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lanebridge<br>Freight Brokerage</h1>
        <p>LTL and FTL tendering for Midwest shippers — carriers vetted, rates documented, and exception desks that answer before the dock clock runs out.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a freight quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore brokerage services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lanebridge brokers LTL, FTL, expedited, refrigerated, and warehouse cross-dock coordination for shippers across Chicago and national lanes.</p>
        <div class="grid-3">
            @foreach([
                ['ltl-tendering','LTL Tendering','Pallet freight with clear class and accessorials.','https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1600&q=80'],
                ['ftl-truckload','FTL / Truckload','Vetted capacity and documented transit.','https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80'],
                ['rate-quote-desk','Rate Quote Desk','Same-day options for procurement.','https://images.unsplash.com/photo-1605745341112-859df2793f69?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicago shippers call Lanebridge</h2>
        <p class="lede">Brokers who treat carrier scorecards and POD trails as the product — not just the booked rate.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Vetted carrier lanes</h3>
                <p>We match capacity against insurance, authority, and lane history before tender.</p>
            </div>
            <div class="panel">
                <h3>Exception desk</h3>
                <p>Detention, recons, and weather holds get human follow-up with notes on the load file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run loads</h3>
                <p>Quotes, tenders, invoices, and appointments stay next to the customer record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lanebridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>48</strong> Open loads</div>
                    <div class="metric"><strong>$610k</strong> Pipeline</div>
                    <div class="metric"><strong>120</strong> Active carriers</div>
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
