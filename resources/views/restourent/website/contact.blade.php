@extends('restourent.website.layouts.app', ['pageKey' => 'contact'])

@section('title', 'Contact — ' . ($restaurant->name ?? 'The Stove Club'))

@push('styles')
<link rel="stylesheet" href="{{ asset('website-assets/assets/contact/css/contact.css') }}">
@endpush

@section('content')
<section class="page-banner">
  <div class="wrap">
    <p class="eyebrow">Visit &amp; Reserve</p>
    <h1>Find Us in Gulshan-e-Iqbal</h1>
    <p>Walk in for dinner, call ahead for family platters, or message us on WhatsApp.</p>
  </div>
</section>

<section>
  <div class="wrap reveal">
    <div class="contact-grid">
      <div class="contact-cards">
        <div class="c-card">
          <h3>Address</h3>
          <p>{{ $restaurant->address ?? 'Shop No-16, Block 6, Near Ibn-e-Sina Hospital, Gulshan-e-Iqbal, Karachi' }}</p>
        </div>
        <div class="c-card">
          <h3>Phone &amp; WhatsApp</h3>
          <p>
            <a href="tel:{{ $restaurant->phone ?? '+923118135074' }}">{{ $restaurant->phone ?? '0311 8135074' }}</a><br>
            <a href="https://wa.me/923118135074" target="_blank" rel="noopener">Chat on WhatsApp</a>
          </p>
        </div>
        <div class="c-card">
          <h3>Working Hours</h3>
          <p>Monday – Sunday<br><strong>{{ $branches->first()?->formattedHours() ?? '' }}</strong></p>
        </div>
      </div>

      <div class="contact-form-box">
        <h2>Send a Message or Table Request</h2>
        <p class="c-sub">Planning a family dinner or large platter order? Submit below to send directly via WhatsApp.</p>
        <form id="contactForm">
          <div class="cf-row">
            <label for="cfName">Your Name</label>
            <input type="text" id="cfName" required placeholder="e.g. Ali Raza">
          </div>
          <div class="cf-row">
            <label for="cfPhone">Phone / WhatsApp</label>
            <input type="tel" id="cfPhone" required placeholder="03XX XXXXXXX">
          </div>
          <div class="cf-row">
            <label for="cfTopic">Inquiry Type</label>
            <select id="cfTopic">
              <option value="Table Reservation">Table Reservation</option>
              <option value="Family / Event Platter Order">Family / Event Platter Order</option>
              <option value="Feedback or General Question">Feedback or General Question</option>
            </select>
          </div>
          <div class="cf-row">
            <label for="cfMsg">Message</label>
            <textarea id="cfMsg" required placeholder="Date, time, number of guests, or any special request..."></textarea>
          </div>
          <button type="submit" class="btn-gold">Send via WhatsApp</button>
        </form>
        <div class="cf-thanks" id="cfThanks">Thank you — WhatsApp has been opened with your message. We will get back to you shortly.</div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
  document.getElementById('contactForm')?.addEventListener('submit', function(e){
    e.preventDefault();
    const name = document.getElementById('cfName').value.trim();
    const phone = document.getElementById('cfPhone').value.trim();
    const topic = document.getElementById('cfTopic').value;
    const msg = document.getElementById('cfMsg').value.trim();
    const text = `Hello The Stove Club,%0A*${encodeURIComponent(topic)}*%0AName: ${encodeURIComponent(name)}%0APhone: ${encodeURIComponent(phone)}%0AMessage: ${encodeURIComponent(msg)}`;
    window.open('https://wa.me/923118135074?text=' + text, '_blank', 'noopener');
    this.style.display = 'none';
    document.getElementById('cfThanks').classList.add('show');
  });
</script>
@endpush
