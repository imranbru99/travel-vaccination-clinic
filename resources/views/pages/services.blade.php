@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Atlaspine covers destination vaccine consults, yellow fever & certificate visits, hepatitis and typhoid series, malaria chemoprophylaxis counseling, titer labs, and last-minute travel shot clinics across Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['destination-vaccine-consult','Destination Vaccine Consult','https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80'],
                ['yellow-fever-certificate','Yellow Fever & Certificate','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
                ['hep-typhoid-series','Hep / Typhoid Series','https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?auto=format&fit=crop&w=1600&q=80'],
                ['malaria-counseling','Malaria Counseling Visit','https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=1600&q=80'],
                ['immunity-titer-labs','Immunity Titer Labs','https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=1600&q=80'],
                ['last-minute-travel-clinic','Last-Minute Travel Clinic','https://images.unsplash.com/photo-1612277795421-9bc7706a4a34?auto=format&fit=crop&w=1600&q=80'],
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
