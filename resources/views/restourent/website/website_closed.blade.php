<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="dark">
<link rel="icon" href="{{ !empty($restaurant?->logo) ? asset('restaurant/logos/'.$restaurant->logo) : 'data:,' }}">
<title>Kitchen Closed — {{ $restaurant->name ?? 'The Stove Club' }}</title>
<link rel="stylesheet" href="{{ asset('website-assets/assets/shared/css/base.css') }}">
<link rel="stylesheet" href="{{ asset('website-assets/assets/status/css/status.css') }}">
</head>
<body>
@php
  $fromLabel = !empty($restaurant->closed_from) ? \Carbon\Carbon::parse($restaurant->closed_from)->format('l, d M Y') : null;
  $untilLabel = !empty($restaurant->off_until) ? \Carbon\Carbon::parse($restaurant->off_until)->format('l, d M Y') : null;
@endphp
<main class="status-page">
  <div class="status-card">
    <div class="status-icon">🔥</div>
    <p class="eyebrow">{{ $restaurant->name ?? 'The Stove Club' }} · Gulshan-e-Iqbal</p>
    <h1>We&rsquo;re Currently Closed</h1>
    <p>Our kitchen is resting right now. We fire up the stove every evening from <strong>7:00 PM to 2:00 AM</strong>.</p>

    @if(!empty($restaurant->close_reason) || $fromLabel || $untilLabel)
      <div class="status-reason">
        @if(!empty($restaurant->close_reason))
          <div><strong>Notice:</strong> {{ $restaurant->close_reason }}</div>
        @endif
        @if($fromLabel && $untilLabel)
          <div style="margin-top:6px"><strong>Closed period:</strong> {{ $fromLabel }} to {{ $untilLabel }}</div>
        @elseif($untilLabel)
          <div style="margin-top:6px"><strong>Reopening:</strong> {{ $untilLabel }}</div>
        @elseif($fromLabel)
          <div style="margin-top:6px"><strong>Closed from:</strong> {{ $fromLabel }}</div>
        @endif
        @if(isset($daysLeft) && $daysLeft > 0)
          <div style="margin-top:4px;opacity:.8">{{ $daysLeft }} day(s) remaining</div>
        @endif
      </div>
    @endif

    <div class="status-actions">
      <a class="btn-outline" href="tel:{{ $restaurant->phone ?? '+923118135074' }}">Call {{ $restaurant->phone ?? '0311 8135074' }}</a>
      <a class="btn-outline" href="https://wa.me/923118135074" target="_blank" rel="noopener">WhatsApp Us</a>
    </div>
  </div>
</main>
</body>
</html>
