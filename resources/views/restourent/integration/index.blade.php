@extends('layouts.admin_new')

@section('title', 'Integrations & Social Links')
@section('page-title', 'Integrations & Social Links')
@section('page-subtitle', 'Pixels, payments & storefront social media links')

@section('content')
@php
  $res = auth()->user()?->restaurant;
  $int = $res?->integration;
@endphp
<div class="page-head">
  <div><h2>Integrations &amp; Social Media Links</h2><p>Configure Meta Pixel, Stripe online payments, and storefront social links.</p></div>
</div>

<form id="intForm">
  @csrf
  <div class="grid g2">
    <div class="card pad">
      <h3 style="margin-top:0">Meta (Facebook) Pixel</h3>
      <p class="muted">Tracks PageView, AddToCart, InitiateCheckout &amp; Purchase on the storefront.</p>
      <div class="field">
        <label for="fbPixelId">Facebook Pixel ID</label>
        <input class="inp" id="fbPixelId" name="fb_pixel_id" value="{{ $int->fb_pixel_id ?? '' }}" placeholder="e.g. 123456789012345">
      </div>
    </div>

    <div class="card pad">
      <h3 style="margin-top:0">Stripe Payments</h3>
      <p class="muted">Enable Credit/Debit Card payments on the checkout page.</p>
      <div class="field">
        <label for="stripeKey">Stripe Publishable Key</label>
        <input class="inp" id="stripeKey" name="stripe_key" value="{{ $int->stripe_key ?? '' }}" placeholder="pk_live_...">
      </div>
      <div class="field">
        <label for="stripeSecret">Stripe Secret Key</label>
        <input class="inp" id="stripeSecret" name="stripe_secret" type="password" value="{{ $int->stripe_secret ?? '' }}" placeholder="sk_live_...">
      </div>
    </div>
  </div>

  <div class="card pad" style="margin-top:18px">
    <h3 style="margin-top:0">Social Media Links &amp; WhatsApp</h3>
    <p class="muted">Shown in the storefront header, navigation drawer, and footer.</p>
    <div class="grid g2">
      <div class="field">
        <label for="igLink">Instagram URL</label>
        <input class="inp" id="igLink" name="instagram_social_link" type="url" value="{{ $res->instagram_social_link ?? '' }}" placeholder="https://instagram.com/thestoveclub">
      </div>
      <div class="field">
        <label for="fbLink">Facebook URL</label>
        <input class="inp" id="fbLink" name="facebook_social_link" type="url" value="{{ $res->facebook_social_link ?? '' }}" placeholder="https://facebook.com/thestoveclubofficial">
      </div>
      <div class="field">
        <label for="ytLink">YouTube URL</label>
        <input class="inp" id="ytLink" name="youtube_social_link" type="url" value="{{ $res->youtube_social_link ?? '' }}" placeholder="https://youtube.com/@thestoveclub">
      </div>
      <div class="field">
        <label for="waPhone">Phone / WhatsApp Number</label>
        <input class="inp" id="waPhone" name="phone" value="{{ $res->phone ?? '' }}" placeholder="03118135074">
      </div>
    </div>
  </div>

  <div style="margin-top:18px;display:flex;justify-content:flex-end">
    <button type="submit" class="btn btn-gold">Save Settings</button>
  </div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('intForm').addEventListener('submit', function(e){
  e.preventDefault();
  $.post("{{ route('update.integrations') }}", $(this).serialize(), function(res){
    toast(res.message || 'Integrations updated!');
  }).fail(function(){ toast('Failed to update integrations', 'err'); });
});
</script>
@endpush
