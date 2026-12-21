@extends('restourent.website.layouts.app', ['pageKey' => 'login'])

@section('title', 'Sign In — ' . ($restaurant->name ?? 'The Stove Club'))

@push('styles')
<link rel="stylesheet" href="{{ asset('website-assets/assets/auth/css/auth.css') }}">
@endpush

@section('content')
<section class="auth-section">
  <div class="wrap">
    <div class="auth-box">
      <p class="eyebrow">Welcome Back</p>
      <h1>Sign In</h1>
      <p class="auth-sub">Sign in to your {{ $restaurant->name ?? 'Stove Club' }} account for faster checkout.</p>

      <form class="auth-form" method="POST" action="{{ route('login') }}">
        @csrf
        <div class="auth-field">
          <label for="loginEmail">Email Address</label>
          <input type="email" id="loginEmail" name="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com">
          @error('email')<span style="color:#b91c1c;font-size:13px">{{ $message }}</span>@enderror
        </div>
        <div class="auth-field">
          <label for="loginPassword">Password</label>
          <input type="password" id="loginPassword" name="password" required placeholder="••••••••">
          @error('password')<span style="color:#b91c1c;font-size:13px">{{ $message }}</span>@enderror
        </div>
        <div class="auth-row">
          <label class="auth-check">
            <input type="checkbox" name="remember">
            <span>Remember me</span>
          </label>
          @if (Route::has('password.request'))
            <a class="auth-link" href="{{ route('password.request') }}">Forgot password?</a>
          @endif
        </div>
        <button type="submit" class="btn-gold">Sign Me In</button>
      </form>

      <div class="auth-foot">
        Don&rsquo;t have an account? <a class="auth-link" href="{{ route('restaurant.customer.register') }}">Sign up</a>
      </div>
    </div>
  </div>
</section>
@endsection
