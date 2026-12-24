@extends('restourent.website.layouts.app', ['pageKey' => 'about'])

@section('title', 'About Us — ' . ($restaurant->name ?? 'The Stove Club'))

@push('styles')
<link rel="stylesheet" href="{{ asset('website-assets/assets/about/css/about.css') }}">
@endpush

@section('content')
<section class="page-banner">
  <div class="wrap">
    <p class="eyebrow">Our Story</p>
    <h1>Cooked on the stove, served past midnight.</h1>
    <p>A neighbourhood kitchen in Gulshan-e-Iqbal built around live flame, fresh spice, and late-night hospitality.</p>
  </div>
</section>

<section class="about">
  <div class="wrap reveal">
    <div class="about-grid">
      <div>
        <p class="eyebrow">About Us</p>
        <h2 class="sec-title">{{ $restaurant->name ?? 'The Stove Club' }} Kitchen</h2>
        <p>{{ $restaurant->name ?? 'The Stove Club' }} is a neighbourhood restaurant in Gulshan-e-Iqbal built around the stove itself — karahis tossed to order, handis simmered low, and skewers grilled over open coals. Whether it is a family mandi platter or a single mayo roll on the way home, everything leaves the kitchen fresh.</p>
        <p>Find us on Block 6, near Ibn-e-Sina Hospital — we open when the evening starts and close at 2 in the morning.</p>
        <div class="about-facts">
          <div><b>{{ $branches->first()?->formattedHours() }}</b><span>Open Every Day</span></div>
          <div><b>15</b><span>Menu Categories</span></div>
          <div><b>Block 6</b><span>Gulshan-e-Iqbal</span></div>
        </div>
        <a class="btn-outline" href="{{ route('restaurant.menu') }}" style="margin-top:30px">Explore the Menu</a>
      </div>
      <img src="{{ asset('website-assets/assets/about/images/about.webp') }}" alt="A karahi being served at a set restaurant table at night" loading="lazy">
    </div>
  </div>
</section>

<section class="pillars-band">
  <div class="wrap reveal">
    <p class="eyebrow">How We Cook</p>
    <h2 class="sec-title">Three Things We Never Rush</h2>
    <p class="sec-sub">Every order is cooked fresh on the line — no pre-cooked bases sitting in warmers.</p>
    <div class="pillars-grid">
      <div class="pillar">
        <div class="p-num">01 · LIVE FLAME</div>
        <h3>Karahis to Order</h3>
        <p>Each wok is fired to order with fresh tomatoes, ginger, green chillies and cracked spices until the oil separates clean.</p>
      </div>
      <div class="pillar">
        <div class="p-num">02 · OPEN COALS</div>
        <h3>Charcoal BBQ</h3>
        <p>Beef seekh kababs, malai boti and Balochi tikkas are turned over live glowing coals for a clean char and juicy center.</p>
      </div>
      <div class="pillar">
        <div class="p-num">03 · LATE NIGHT</div>
        <h3>Open Late</h3>
        <p>Karachi eats late. Our kitchen runs full throttle {{ $branches->first()?->formattedHours() }}, seven nights a week.</p>
      </div>
    </div>
  </div>
</section>

<div class="strip" aria-hidden="true">
  <img src="{{ asset('website-assets/assets/home/images/karahi.webp') }}" alt="" loading="lazy">
  <img src="{{ asset('website-assets/assets/home/images/bbq.webp') }}" alt="" loading="lazy">
  <img src="{{ asset('website-assets/assets/home/images/dessert.webp') }}" alt="" loading="lazy">
  <img src="{{ asset('website-assets/assets/home/images/mandi.webp') }}" alt="" loading="lazy">
  <img src="{{ asset('website-assets/assets/home/images/rolls.webp') }}" alt="" loading="lazy">
</div>
@endsection
