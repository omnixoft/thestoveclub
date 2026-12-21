<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="light">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" href="{{ !empty($restaurant?->logo) ? asset('restaurant/logos/'.$restaurant->logo) : 'data:,' }}">
<title>@yield('title', ($restaurant->name ?? 'The Stove Club') . ' — Karachi\'s Late-Night Kitchen')</title>

<link rel="stylesheet" href="{{ asset('website-assets/assets/shared/css/base.css') }}">
<link rel="stylesheet" href="{{ asset('website-assets/assets/shared/css/layout.css') }}">
<link rel="stylesheet" href="{{ asset('website-assets/assets/shared/css/components.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
@stack('styles')
@php $stc = $restaurant?->theme_colors ?? []; @endphp
@if(!empty($stc))
<style>
  :root{
    @if(!empty($stc['gold'])) --gold:{{ $stc['gold'] }}; @endif
    @if(!empty($stc['gold_dark'])) --gold-dark:{{ $stc['gold_dark'] }}; @endif
    @if(!empty($stc['ink'])) --ink:{{ $stc['ink'] }}; @endif
    @if(!empty($stc['body'])) --body:{{ $stc['body'] }}; @endif
    @if(!empty($stc['cream'])) --cream:{{ $stc['cream'] }}; @endif
    @if(!empty($stc['sage'])) --sage:{{ $stc['sage'] }}; @endif
    @if(!empty($stc['green'])) --green:{{ $stc['green'] }}; @endif
    @if(!empty($stc['white'])) --white:{{ $stc['white'] }}; @endif
    @if(!empty($stc['dark_bg'])) --dark-bg:{{ $stc['dark_bg'] }}; @endif
    @if(!empty($stc['dark_surface'])) --dark-surface:{{ $stc['dark_surface'] }}; @endif
  }
</style>
@endif

<style>
  /* Location pill & custom modals aligned with cream/gold/green theme */
  .loc-pill{display:inline-flex;align-items:center;gap:8px;padding:7px 14px;border:1px solid var(--hairline);background:var(--cream);color:var(--ink);font-size:12.5px;font-weight:700;letter-spacing:.3px;max-width:210px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;transition:border-color .2s,background .2s;min-height:36px}
  .loc-pill:hover{border-color:var(--gold);background:#fff}
  .loc-pill svg{width:15px;height:15px;color:var(--gold);flex-shrink:0}
  .loc-pill span{overflow:hidden;text-overflow:ellipsis}
  header.site.header-dark:not(.scrolled) .loc-pill{background:rgba(255,255,255,.08);border-color:rgba(216,199,158,.35);color:#f3efe6}
  header.site.header-dark:not(.scrolled) .loc-pill:hover{background:rgba(255,255,255,.16);border-color:var(--dark-gold)}
  @media(max-width:720px){.loc-pill{display:none}}

  .sc-modal-backdrop{position:fixed;inset:0;background:rgba(14,14,11,.65);backdrop-filter:blur(3px);z-index:1200;display:none;align-items:center;justify-content:center;padding:20px}
  .sc-modal-backdrop.open{display:flex}
  .sc-modal{background:#fff;width:100%;max-width:540px;max-height:90vh;overflow-y:auto;border:1px solid var(--hairline);box-shadow:0 24px 60px rgba(0,0,0,.22);position:relative;animation:rise .25s ease both}
  .sc-modal-head{display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid var(--hairline);background:var(--cream)}
  .sc-modal-head h3{font-family:'Playfair Display',Georgia,serif;font-size:22px;color:var(--ink);margin:0}
  .sc-modal-body{padding:24px}
  .sc-modal-foot{padding:18px 24px;border-top:1px solid var(--hairline);background:var(--cream);display:flex;align-items:center;justify-content:space-between;gap:14px}

  .sc-mode-tabs{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:18px}
  .sc-mode-btn{border:1px solid var(--hairline);background:var(--cream);padding:12px 14px;font-size:13px;font-weight:900;letter-spacing:1.2px;text-transform:uppercase;color:var(--ink);transition:all .2s}
  .sc-mode-btn.active{background:var(--gold);border-color:var(--gold);color:#fff}
  .sc-field{margin-bottom:14px}
  .sc-field label{display:block;font-size:12px;font-weight:900;letter-spacing:1px;text-transform:uppercase;color:var(--ink);margin-bottom:6px}
  .sc-field select,.sc-field textarea,.sc-field input{width:100%;border:1px solid var(--hairline);background:#fff;padding:10px 12px;font-size:14px;color:var(--ink);min-height:42px}
  .sc-geo-btn{width:100%;border:1px dashed var(--gold);background:var(--cream);color:var(--ink);padding:11px 14px;font-size:13px;font-weight:700;display:flex;align-items:center;justify-content:center;gap:8px;margin-bottom:14px;transition:background .2s}
  .sc-geo-btn:hover{background:#eae6d7}
  .sc-loc-msg{font-size:13px;min-height:20px;margin-bottom:10px}

  .sc-prod-hero{display:grid;grid-template-columns:110px 1fr;gap:16px;align-items:center;margin-bottom:18px}
  .sc-prod-hero img{width:110px;height:110px;object-fit:cover;background:var(--cream)}
  .sc-prod-hero h4{font-family:'Playfair Display',Georgia,serif;font-size:22px;color:var(--ink);margin:0 0 4px}
  .sc-prod-hero p{font-size:13.5px;color:#555;margin:0}
  .sc-prod-price{font-size:16px;font-weight:900;color:var(--gold-dark);margin-top:6px}
  .sc-group{margin-top:16px;padding-top:14px;border-top:1px solid var(--hairline)}
  .sc-group-title{font-size:12px;font-weight:900;letter-spacing:1.4px;text-transform:uppercase;color:var(--ink);margin-bottom:10px}
  .sc-opt-row{display:flex;align-items:center;justify-content:space-between;padding:10px 12px;border:1px solid var(--hairline);margin-bottom:8px;cursor:pointer;font-size:14px;transition:border-color .15s}
  .sc-opt-row:hover{border-color:var(--gold)}
  .sc-opt-row input{accent-color:var(--gold);min-height:auto;width:16px;height:16px}
  .sc-qty-ctrl{display:inline-flex;align-items:center;border:1px solid var(--hairline);background:#fff}
  .sc-qty-ctrl button{width:38px;height:42px;font-size:18px;font-weight:700}
  .sc-qty-ctrl span{min-width:34px;text-align:center;font-weight:900;font-size:15px}
  .sc-btn-add{flex:1;background:var(--gold);color:#fff;height:46px;padding:0 20px;font-size:13px;font-weight:900;letter-spacing:1.4px;text-transform:uppercase;display:flex;align-items:center;justify-content:space-between;transition:background .2s}
  .sc-btn-add:hover{background:var(--gold-dark)}
  .sc-btn-add:disabled{opacity:.65;cursor:not-allowed}

  .wa-float{position:fixed;right:20px;bottom:20px;z-index:950;width:52px;height:52px;border-radius:50%;background:#14532D;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 26px rgba(0,0,0,.25);transition:transform .2s,background .2s}
  .wa-float:hover{transform:translateY(-2px);background:#1b6d3c}
  .wa-float svg{width:24px;height:24px}

  .select2-container--default .select2-selection--single{height:42px;border:1px solid var(--hairline);border-radius:0;display:flex;align-items:center}
  .select2-container--default .select2-selection--single .select2-selection__arrow{height:40px}
</style>

@include('restourent.website.partials.fb_pixel')
</head>
<body data-root="{{ url('/') }}" data-page="{{ $pageKey ?? 'home' }}" @if(!empty($darkHeader)) data-header="dark" @endif>

{{-- SVG Icon Sprites --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></symbol>
  <symbol id="i-cart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="20" r="1.6"/><circle cx="17" cy="20" r="1.6"/><path d="M2 3h3l2.6 12.4a1.5 1.5 0 0 0 1.5 1.1h7.9a1.5 1.5 0 0 0 1.5-1.2L20.5 7H6"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.8-3.8"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></symbol>
  <symbol id="i-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 5l14 14M19 5L5 19"/></symbol>
  <symbol id="i-flame" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c1 3.5-1.2 5.4-2.6 7C8.2 10.6 7 12.3 7 14.5A5 5 0 0 0 12 19.5a5 5 0 0 0 5-5c0-1.5-.6-2.7-1.3-3.9-.5 1-1.2 1.7-2.2 2.1.4-3.4-.3-7.4-1.5-10.7zM12 22a3.2 3.2 0 0 1-3.2-3.2c0-1.2.7-2.1 1.4-2.9.6-.7 1.3-1.4 1.8-2.3.5.9 1.2 1.6 1.8 2.3.7.8 1.4 1.7 1.4 2.9A3.2 3.2 0 0 1 12 22z"/></symbol>
  <symbol id="i-ig" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></symbol>
  <symbol id="i-fb" viewBox="0 0 24 24" fill="currentColor"><path d="M14 8h2.5V4.5H14A4.5 4.5 0 0 0 9.5 9v2H7v3.5h2.5V21h3.5v-6.5h2.6l.6-3.5h-3.2V9a1 1 0 0 1 1-1z"/></symbol>
  <symbol id="i-yt" viewBox="0 0 24 24" fill="currentColor"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8c1.6.4 7.8.4 7.8.4s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15.2V8.8L15.5 12z"/></symbol>
  <symbol id="i-wa" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.4 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.1.3.7 1.2 1.6 1.9 1.1.9 2 1.2 2.3 1.3.3.1.5.1.6-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2z"/></symbol>
  <symbol id="i-cutlery" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 2v7a2 2 0 0 0 2 2v11M6 2v5M10 2v5M8 2v20M17 2c-1.7 1.2-2.5 3.6-2.5 6 0 2 1 3 2.5 3v11"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.6"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></symbol>
</svg>

{{-- Header --}}
@php
  $igUrl = trim((string) ($restaurant->instagram_social_link ?? 'https://instagram.com/thestoveclub'));
  $fbUrl = trim((string) ($restaurant->facebook_social_link ?? 'https://facebook.com/thestoveclubofficial'));
  $ytUrl = trim((string) ($restaurant->youtube_social_link ?? ''));
  $waDigits = preg_replace('/\D+/', '', (string) ($restaurant->phone ?? '923118135074'));
  if (str_starts_with($waDigits, '0')) { $waDigits = '92' . substr($waDigits, 1); }
  $waUrl = 'https://wa.me/' . ($waDigits ?: '923118135074');
@endphp
<header class="site{{ !empty($darkHeader) ? ' header-dark' : '' }}" id="siteHeader">
  <div class="bar">
    <div class="h-left">
      <button class="icon-btn" id="hamburger" aria-label="Open menu" aria-expanded="false" aria-controls="menuDrawer"><svg><use href="#i-menu"/></svg></button>
      <div class="socials desk">
        @if($igUrl !== '')<a href="{{ $igUrl }}" target="_blank" rel="noopener" aria-label="Instagram"><svg><use href="#i-ig"/></svg></a>@endif
        @if($fbUrl !== '')<a href="{{ $fbUrl }}" target="_blank" rel="noopener" aria-label="Facebook"><svg><use href="#i-fb"/></svg></a>@endif
        @if($ytUrl !== '')<a href="{{ $ytUrl }}" target="_blank" rel="noopener" aria-label="YouTube"><svg><use href="#i-yt"/></svg></a>@endif
        <a href="{{ $waUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp"><svg><use href="#i-wa"/></svg></a>
      </div>
    </div>

    <a class="logo" href="{{ route('restaurant.home') }}" aria-label="{{ $restaurant->name ?? 'The Stove Club' }} — home">
      <span class="mark"><svg><use href="#i-flame"/></svg>{{ $restaurant->name ?? 'The Stove Club' }}</span>
      <small>Gulshan-e-Iqbal · Karachi</small>
    </a>

    <div class="h-right">
      <button class="icon-btn" id="searchJump" aria-label="Search the menu"><svg><use href="#i-search"/></svg></button>
      <a class="phone-link" href="tel:{{ $restaurant->phone ?? '+923118135074' }}"><svg><use href="#i-phone"/></svg><span>{{ $restaurant->phone ?? '0311 8135074' }}</span></a>
      <button class="icon-btn cart-btn" id="cartOpen" aria-label="Open cart" aria-expanded="false" aria-controls="cartDrawer">
        <svg><use href="#i-cart"/></svg><span class="cart-count" id="cartCount">0</span>
      </button>
    </div>
  </div>
  <nav class="main" aria-label="Main navigation">
    <a href="{{ route('restaurant.home') }}" @class(['active' => ($pageKey ?? '') === 'home'])>Home</a>
    <a href="{{ route('restaurant.menu') }}" @class(['active' => ($pageKey ?? '') === 'menu'])>Menu</a>
    <a href="{{ route('restaurant.about') }}" @class(['active' => ($pageKey ?? '') === 'about'])>About</a>
    <a href="{{ route('restaurant.contact') }}" @class(['active' => ($pageKey ?? '') === 'contact'])>Contact</a>
  </nav>
</header>

{{-- Drawers --}}
<div class="overlay" id="overlay"></div>
<aside class="drawer left" id="menuDrawer" aria-label="Site menu">
  <div class="drawer-head"><h3>{{ $restaurant->name ?? 'The Stove Club' }}</h3><button class="icon-btn" id="menuClose" aria-label="Close menu"><svg><use href="#i-x"/></svg></button></div>
  <div class="drawer-body">
    <p>A late-night kitchen in Gulshan-e-Iqbal serving karahis, BBQ, mandi and handis fresh from the stove, every evening until 2 AM.</p>
    <nav class="drawer-nav">
      <a href="{{ route('restaurant.home') }}" @class(['active' => ($pageKey ?? '') === 'home'])>Home</a>
      <a href="{{ route('restaurant.menu') }}" @class(['active' => ($pageKey ?? '') === 'menu'])>Menu</a>
      <a href="{{ route('restaurant.about') }}" @class(['active' => ($pageKey ?? '') === 'about'])>About</a>
      <a href="{{ route('restaurant.contact') }}" @class(['active' => ($pageKey ?? '') === 'contact'])>Contact</a>
    </nav>
    <h4>Delivery / Pickup</h4>
    <p><button type="button" id="drawerLocationBtn" style="text-decoration:underline;color:var(--gold-dark);font-weight:700;padding:0;min-height:auto">Change Location / Order Type</button></p>
    <h4>Find Us</h4><p>{{ $restaurant->address ?? 'Shop No-16, Block 6, Near Ibn-e-Sina Hospital, Gulshan-e-Iqbal, Karachi' }}</p>
    <h4>Call / WhatsApp</h4><p><a href="tel:{{ $restaurant->phone ?? '+923118135074' }}">{{ $restaurant->phone ?? '0311 8135074' }}</a><br><a href="https://wa.me/923118135074" target="_blank" rel="noopener">Chat on WhatsApp</a></p>
    <h4>Working Hours</h4><p>Every day · 7:00 PM – 2:00 AM</p>
  </div>
</aside>

<aside class="drawer right" id="cartDrawer" aria-label="Your cart">
  <div class="drawer-head">
    <h3>Your Cart</h3>
    <div style="display:flex;align-items:center;gap:10px">
      <button type="button" id="clearCartBtn" style="font-size:12px;font-weight:700;color:var(--grey);text-decoration:underline;display:none">Clear All</button>
      <button class="icon-btn" id="cartClose" aria-label="Close cart"><svg><use href="#i-x"/></svg></button>
    </div>
  </div>
  <div class="drawer-body">
    <div class="cart-empty" id="cartEmpty">
      <p>Your cart is empty — the stove is waiting.</p>
      <a class="btn-outline" href="{{ route('restaurant.menu') }}">Browse the Menu</a>
    </div>
    <div class="cart-items" id="cartItems"></div>
  </div>
  <div class="cart-foot" id="cartFoot" style="display:none">
    <div class="trow"><span>Subtotal</span><span id="subTotal">Rs. 0</span></div>
    <div class="trow"><span>Delivery fee</span><span id="delFee">Rs. 0</span></div>
    <div class="trow total"><span>Total</span><span id="grandTotal">Rs. 0</span></div>
    <a class="btn-gold" id="checkoutBtn" href="{{ route('restaurant.checkout') }}" style="margin-top:16px">Proceed to Checkout</a>
  </div>
</aside>

<main id="top">
  @yield('content')
</main>

<footer id="contact">
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <span class="foot-logo"><svg><use href="#i-flame"/></svg>{{ $restaurant->name ?? 'The Stove Club' }}</span>
        <p style="margin-top:18px">Karachi&rsquo;s late-night kitchen in Gulshan-e-Iqbal — karahis, BBQ, mandi and handis, cooked to order every evening until 2 AM.</p>
        <div class="foot-socials">
          @if($igUrl !== '')<a href="{{ $igUrl }}" target="_blank" rel="noopener" aria-label="Instagram"><svg><use href="#i-ig"/></svg></a>@endif
          @if($fbUrl !== '')<a href="{{ $fbUrl }}" target="_blank" rel="noopener" aria-label="Facebook"><svg><use href="#i-fb"/></svg></a>@endif
          @if($ytUrl !== '')<a href="{{ $ytUrl }}" target="_blank" rel="noopener" aria-label="YouTube"><svg><use href="#i-yt"/></svg></a>@endif
          <a href="{{ $waUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp"><svg><use href="#i-wa"/></svg></a>
        </div>
      </div>
      <div>
        <h4>Pages</h4>
        <ul>
          <li><a href="{{ route('restaurant.home') }}">Home</a></li>
          <li><a href="{{ route('restaurant.menu') }}">Menu</a></li>
          <li><a href="{{ route('restaurant.about') }}">About</a></li>
          <li><a href="{{ route('restaurant.contact') }}">Contact</a></li>
          <li><a href="{{ route('restaurant.checkout') }}">Checkout</a></li>
        </ul>
      </div>
      <div>
        <h4>Address &amp; Contact</h4>
        <p>{{ $restaurant->address ?? 'Shop No-16, Block 6, Near Ibn-e-Sina Hospital, Gulshan-e-Iqbal, Karachi' }}</p>
        <p style="margin-top:12px"><a href="tel:{{ $restaurant->phone ?? '+923118135074' }}">{{ $restaurant->phone ?? '0311 8135074' }}</a> · <a href="https://wa.me/923118135074" target="_blank" rel="noopener">WhatsApp</a></p>
      </div>
      <div>
        <h4>Hours</h4>
        <p>Open every day<br><strong>7:00 PM – 2:00 AM</strong></p>
        <p style="margin-top:12px;font-size:13px;opacity:.7">&copy; {{ date('Y') }} {{ $restaurant->name ?? 'The Stove Club' }}. All Rights Reserved.</p>
      </div>
    </div>
  </div>
</footer>

<a class="wa-float" href="{{ $waUrl }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <svg><use href="#i-wa"/></svg>
</a>

@include('restourent.website.partials.modals')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('website-assets/assets/shared/js/layout.js') }}"></script>
@include('restourent.website.partials.cart-location-js')
@stack('scripts')
</body>
</html>
