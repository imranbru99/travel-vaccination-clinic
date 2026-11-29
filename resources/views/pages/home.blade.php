@extends('layouts.app')

@section('title', 'Atlaspine Travel Vaccines')
@section('meta_description', 'Seattle travel shots with destination protocols, yellow-fever certificates, and series calendars — so malaria pills and titers never live only in a text thread.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Atlaspine<br>Travel Vaccines</h1>
        <p>Seattle travel shots with destination protocols, yellow-fever certificates, and series calendars — so malaria pills and titers never live only in a text thread.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a travel vaccine visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse vaccine services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Atlaspine covers destination vaccine consults, yellow fever & certificate visits, hepatitis and typhoid series, malaria chemoprophylaxis counseling, titer labs, and last-minute travel shot clinics across Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['destination-vaccine-consult','Destination Vaccine Consult','Country risk plans before you book flights.','https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80'],
                ['yellow-fever-certificate','Yellow Fever & Certificate','ICVP docs with lot tracking.','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
                ['last-minute-travel-clinic','Last-Minute Travel Clinic','Compressed protocols when time is short.','https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Seattle books Atlaspine</h2>
        <p class="lede">A travel clinic that treats destination risk, cold-chain stock, and booster timing as one board — not sticky notes on a fridge.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Destination protocols</h3>
                <p>Country lists and CDC-aligned notes attach to the visit job.</p>
            </div>
            <div class="panel">
                <h3>Cold-chain inventory</h3>
                <p>Vaccine vials decrement against real appointments.</p>
            </div>
            <div class="panel">
                <h3>ERP-run shot series</h3>
                <p>Boosters, invoices, and certificates share one file.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Atlaspine ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Visits this week</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Series open</div>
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
