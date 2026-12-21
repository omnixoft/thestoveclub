@extends('layouts.admin_new')

@section('title', 'Theme & Colors')
@section('page-title', 'Theme & Colors')
@section('page-subtitle', 'Customize colors for every element on the storefront and admin panel')

@section('content')
@php
  $storefrontFields = [
    ['gold', 'Primary Accent (Buttons, Eyebrows, Badges)', '#BB961F'],
    ['gold_dark', 'Accent Hover / Dark Gold', '#9A7B18'],
    ['ink', 'Headings & Primary Ink', '#161616'],
    ['body', 'Body Text Color', '#333333'],
    ['cream', 'Hero & Banner Background', '#F1F2EC'],
    ['sage', 'Secondary Section Background', '#EEF0E9'],
    ['green', 'Deep Green (WhatsApp / Highlights)', '#14532D'],
    ['white', 'Page & Card Surface', '#FFFFFF'],
    ['dark_bg', 'Menu Band & Footer Background', '#0E0E0B'],
    ['dark_surface', 'Dark Card Surface', '#171612'],
  ];
  $adminFields = [
    ['admin_cream', 'Admin Page Background', '#FBF6EC'],
    ['admin_card', 'Admin Cards & Modals', '#FFFFFF'],
    ['admin_ink', 'Admin Primary Text', '#221E16'],
    ['admin_gold', 'Admin Accent / Primary Buttons', '#BB961F'],
    ['admin_green', 'Admin Sidebar & Green Buttons', '#1E4634'],
    ['admin_line', 'Admin Borders & Dividers', '#E7DFCB'],
  ];
@endphp

<div class="page-head">
  <div>
    <h2>Theme &amp; Color Customizer</h2>
    <p>Change colors for every element across the Storefront and Admin Console.</p>
  </div>
  <div class="sp">
    <button type="button" class="btn btn-line" onclick="resetThemeColors()">Reset to Default</button>
  </div>
</div>

<form id="themeForm">
  @csrf
  <div class="grid g2">
    <div class="card pad">
      <h3 style="margin-top:0">Storefront Colors</h3>
      <p class="muted" style="margin-bottom:14px">Applies to Home, Menu, About, Contact, Checkout &amp; Auth pages.</p>
      @foreach($storefrontFields as [$key, $label, $def])
        <div class="field" style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:10px">
          <label for="c_{{ $key }}" style="margin:0;flex:1">{{ $label }}</label>
          <input type="color" id="c_{{ $key }}" name="{{ $key }}" value="{{ $colors[$key] ?? $def }}" style="width:54px;height:38px;padding:2px;border:1px solid var(--line);border-radius:8px;cursor:pointer">
        </div>
      @endforeach
    </div>

    <div class="card pad">
      <h3 style="margin-top:0">Admin Console &amp; POS Colors</h3>
      <p class="muted" style="margin-bottom:14px">Applies to Dashboard, Orders, POS, Menu CRUD &amp; Reports.</p>
      @foreach($adminFields as [$key, $label, $def])
        <div class="field" style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:10px">
          <label for="c_{{ $key }}" style="margin:0;flex:1">{{ $label }}</label>
          <input type="color" id="c_{{ $key }}" name="{{ $key }}" value="{{ $colors[$key] ?? $def }}" style="width:54px;height:38px;padding:2px;border:1px solid var(--line);border-radius:8px;cursor:pointer">
        </div>
      @endforeach
    </div>
  </div>

  <div style="margin-top:18px;display:flex;justify-content:flex-end;gap:10px">
    <button type="submit" class="btn btn-gold">Save Theme Colors</button>
  </div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('themeForm').addEventListener('submit', function(e){
  e.preventDefault();
  $.post("{{ route('theme.settings.save') }}", $(this).serialize(), function(res){
    toast(res.message || 'Colors saved!');
    setTimeout(() => location.reload(), 500);
  }).fail(function(){ toast('Failed to save theme colors', 'err'); });
});

window.resetThemeColors = function(){
  if (!confirm('Reset all storefront and admin colors to default?')) return;
  $.post("{{ route('theme.settings.save') }}", {
    _token: document.querySelector('meta[name="csrf-token"]').content,
    reset: 1
  }, function(res){
    toast(res.message || 'Reset to default!');
    setTimeout(() => location.reload(), 500);
  });
};
</script>
@endpush
