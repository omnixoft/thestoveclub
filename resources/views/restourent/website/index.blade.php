@extends('restourent.website.layouts.app', ['pageKey' => 'home'])

@section('title', ($restaurant->name ?? 'The Stove Club') . ' — Karachi\'s Late-Night Kitchen')

@push('styles')
<link rel="stylesheet" href="{{ asset('website-assets/assets/home/css/home.css') }}">
@endpush

@section('content')
{{-- ======= HERO ======= --}}
<section class="hero" style="padding-top:0">
  <img class="hero-art" src="{{ asset('website-assets/assets/home/images/hero-art.webp') }}" alt="" aria-hidden="true">
  <div class="wrap" style="padding-top:calc(var(--header-h) + 70px)">
    <h1>Karachi&rsquo;s late-night kitchen.</h1>
    <p class="intro">Karahis bubbling on the stove, skewers over open coals and mandi served the way it should be — in the heart of Gulshan-e-Iqbal, open {{ $branches->first()?->formattedHours() }}.</p>
    <form class="searchbar" id="searchForm" role="search" action="{{ route('restaurant.menu') }}" method="GET">
      <span class="s-icon"><svg><use href="#i-cutlery"/></svg></span>
      <input type="search" id="searchInput" name="q" placeholder="Search the menu&hellip;" aria-label="Search the menu">
      <button type="submit" aria-label="Search"><svg><use href="#i-search"/></svg></button>
    </form>
    <p class="helper">Type a dish name and press enter — <strong>karahi, mandi, boti, roll</strong> — we&rsquo;ll take you straight to it.</p>
  </div>
  <div class="torn" aria-hidden="true"></div>
</section>

{{-- ======= MARQUEE ======= --}}
<div class="marquee" aria-hidden="true">
  <div class="marquee-track" id="mqTrack">
    @foreach($Category->take(7) as $cat)
      <span>{{ $cat->name }} <i>✦</i></span>
    @endforeach
    <span>Open {{ $branches->first()?->formattedHours() }} <i>✦</i></span>
  </div>
</div>

@php
  $popularList = ($popularProducts ?? collect())->isNotEmpty()
      ? $popularProducts->take(4)
      : ($Product ?? collect())->take(4);
  $popularIds = $popularList->pluck('id')->all();
  $featuredList = ($Product ?? collect())->whereNotIn('id', $popularIds)->take(5);
  if ($featuredList->count() < 5) {
      $featuredList = ($Product ?? collect())->take(5);
  }
  $bigDish = $featuredList->first();
  $quadDishes = $featuredList->slice(1, 4);
@endphp

{{-- ======= MOST POPULAR ======= --}}
<section id="popular" style="scroll-margin-top:110px">
  <div class="wrap reveal">
    <p class="eyebrow">Guest Favourites</p>
    <h2 class="sec-title">Most Popular</h2>
    <p class="sec-sub">The dishes Gulshan keeps coming back for, night after night.</p>
    <div class="grid4">
      @foreach($popularList as $dish)
        @php
          $imgSrc = $dish->image
              ? asset('public/restaurant_images/product/'.$dish->image)
              : asset('website-assets/assets/home/images/karahi.webp');
        @endphp
        <article class="dish" data-name="{{ $dish->name }}">
          <div class="dish-img" onclick="openProductModalById({{ $dish->id }})" style="cursor:pointer">
            <img src="{{ $imgSrc }}" alt="{{ $dish->name }}" loading="lazy" onerror="this.src='{{ asset('website-assets/assets/home/images/karahi.webp') }}'">
            @if($dish->category)<span class="badge">{{ $dish->category->name }}</span>@endif
          </div>
          <h3>{{ $dish->name }}</h3>
          <p class="desc">{{ \Illuminate\Support\Str::limit($dish->description ?? 'Cooked fresh to order on the stove.', 90) }}</p>
          <div class="price">{{ $dish->variants ? 'from ' : '' }}Rs. {{ number_format($dish->startingPrice()) }}</div>
          <button type="button" class="add-btn" onclick="openProductModalById({{ $dish->id }})">Add to Cart</button>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- ======= OFFER BANNER ======= --}}
<div class="wrap reveal" style="padding-bottom:10px">
  <div class="offer">
    <div>
      <p class="o-title">Late-night cravings? Explore the full <em>Stove Club</em> menu.</p>
      <p>Fresh karahis, charcoal BBQ, mandi platters and rolls — delivered hot.</p>
    </div>
    <a class="btn-outline" href="{{ route('restaurant.menu') }}">See the Menu</a>
  </div>
</div>

{{-- ======= FEATURED MOSAIC ======= --}}
@if($bigDish)
<section id="featured">
  <div class="wrap reveal">
    <p class="eyebrow">From the Stove</p>
    <h2 class="sec-title">Featured Tonight</h2>
    <div class="mosaic">
      @php
        $bigImg = $bigDish->image
            ? asset('public/restaurant_images/product/'.$bigDish->image)
            : asset('website-assets/assets/home/images/mandi.webp');
      @endphp
      <article class="dish big" data-name="{{ $bigDish->name }}">
        <div class="dish-img" onclick="openProductModalById({{ $bigDish->id }})" style="cursor:pointer">
          <img src="{{ $bigImg }}" alt="{{ $bigDish->name }}" loading="lazy" onerror="this.src='{{ asset('website-assets/assets/home/images/mandi.webp') }}'">
          @if($bigDish->category)<span class="badge">{{ $bigDish->category->name }}</span>@endif
        </div>
        <h3>{{ $bigDish->name }}</h3>
        <p class="desc">{{ \Illuminate\Support\Str::limit($bigDish->description ?? 'Prepared fresh to order over live flame.', 130) }}</p>
        <div class="price">{{ $bigDish->variants ? 'from ' : '' }}Rs. {{ number_format($bigDish->startingPrice()) }}</div>
        <button type="button" class="add-btn" onclick="openProductModalById({{ $bigDish->id }})">Add to Cart</button>
      </article>

      <div class="quad">
        @foreach($quadDishes as $dish)
          @php
            $qImg = $dish->image
                ? asset('public/restaurant_images/product/'.$dish->image)
                : asset('website-assets/assets/home/images/bbq.webp');
          @endphp
          <article class="dish" data-name="{{ $dish->name }}">
            <div class="dish-img" onclick="openProductModalById({{ $dish->id }})" style="cursor:pointer">
              <img src="{{ $qImg }}" alt="{{ $dish->name }}" loading="lazy" onerror="this.src='{{ asset('website-assets/assets/home/images/bbq.webp') }}'">
              @if($dish->category)<span class="badge">{{ $dish->category->name }}</span>@endif
            </div>
            <h3>{{ $dish->name }}</h3>
            <p class="desc">{{ \Illuminate\Support\Str::limit($dish->description ?? 'Fresh from our kitchen.', 80) }}</p>
            <div class="price">{{ $dish->variants ? 'from ' : '' }}Rs. {{ number_format($dish->startingPrice()) }}</div>
            <button type="button" class="add-btn" onclick="openProductModalById({{ $dish->id }})">Add to Cart</button>
          </article>
        @endforeach
      </div>
    </div>
  </div>
</section>
@endif

{{-- ======= NEWSLETTER ======= --}}
<section class="newsletter">
  <div class="wrap reveal">
    <h2>The Stove Club Letter</h2>
    <p class="strap">New dishes, late-night offers and menu changes — once in a while, never a flood. Join the list and hear it from the stove first.</p>
    <form class="nl-form" id="nlForm">
      <input type="email" id="nlEmail" required placeholder="Your email address" aria-label="Email address">
      <button type="submit">Sign Up</button>
    </form>
    <div class="nl-terms"><label><input type="checkbox" id="nlTerms" required><span>I agree to receive menu updates and offers from The Stove Club by email.</span></label></div>
    <p class="nl-thanks" id="nlThanks">Thank you — you are on the list. See you at the stove.</p>
  </div>
</section>
@endsection

@push('scripts')
<script>
  window.productsCatalog = @json($productsCatalog ?? []);
</script>
<script src="{{ asset('website-assets/assets/home/js/home.js') }}"></script>
@endpush
