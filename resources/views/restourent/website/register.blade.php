@extends('restourent.website.layouts.app', ['pageKey' => 'register'])

@section('title', 'Create Account — ' . ($restaurant->name ?? 'The Stove Club'))

@push('styles')
<link rel="stylesheet" href="{{ asset('website-assets/assets/auth/css/auth.css') }}">
@endpush

@section('content')
<section class="auth-section">
  <div class="wrap">
    <div class="auth-box">
      <p class="eyebrow">Join The Club</p>
      <h1>Create Account</h1>
      <p class="auth-sub">Save your details for faster late-night ordering.</p>

      <form class="auth-form" method="POST" action="{{ route('register') }}">
        @csrf
        <div class="auth-field">
          <label for="regName">Full Name</label>
          <input type="text" id="regName" name="name" value="{{ old('name') }}" required autofocus placeholder="Your name">
          @error('name')<span style="color:#b91c1c;font-size:13px">{{ $message }}</span>@enderror
        </div>
        <div class="auth-field">
          <label for="regEmail">Email Address</label>
          <input type="email" id="regEmail" name="email" value="{{ old('email') }}" required placeholder="you@example.com">
          @error('email')<span style="color:#b91c1c;font-size:13px">{{ $message }}</span>@enderror
        </div>
        <div class="auth-field">
          <label for="regPassword">Password</label>
          <input type="password" id="regPassword" name="password" required placeholder="••••••••">
          @error('password')<span style="color:#b91c1c;font-size:13px">{{ $message }}</span>@enderror
        </div>
        <div class="auth-field">
          <label for="regPasswordConfirm">Confirm Password</label>
          <input type="password" id="regPasswordConfirm" name="password_confirmation" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn-gold">Sign Me Up</button>
      </form>

      <div class="auth-foot">
        Already have an account? <a class="auth-link" href="{{ route('restaurant.customer.login') }}">Sign in</a>
      </div>
    </div>
  </div>
</section>
@endsection
