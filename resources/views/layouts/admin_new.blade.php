<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="light">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" href="data:,">
<title>@yield('title', 'Admin') — The Stove Club</title>
<link rel="stylesheet" href="{{ asset('admin-assets/css/style.css') }}">
@php
  $authUser = auth()->user();
  $adminRestaurant = $restaurant ?? ($authUser?->restaurant_id ? \App\Models\Restaurant::find($authUser->restaurant_id) : \App\Models\Restaurant::first());
  $tc = $adminRestaurant?->theme_colors ?? [];
  $isOwner = $authUser->hasAnyRole(['super-admin', 'Restaurant']);
  $isManager = $isOwner || $authUser->hasRole('branch');
@endphp
@if(!empty($tc))
<style>
  :root{
    @if(!empty($tc['admin_cream'])) --cream:{{ $tc['admin_cream'] }}; @endif
    @if(!empty($tc['admin_card'])) --card:{{ $tc['admin_card'] }}; @endif
    @if(!empty($tc['admin_ink'])) --ink:{{ $tc['admin_ink'] }}; @endif
    @if(!empty($tc['admin_gold'])) --gold:{{ $tc['admin_gold'] }}; @endif
    @if(!empty($tc['admin_green'])) --green:{{ $tc['admin_green'] }}; --green-d:{{ $tc['admin_green'] }}; @endif
    @if(!empty($tc['admin_line'])) --line:{{ $tc['admin_line'] }}; --line2:{{ $tc['admin_line'] }}; @endif
  }
</style>
@endif
<style>
  /* Consistent section & icon-action alignment */
  .page-head{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:20px}
  .page-head h2{margin:0 0 4px}
  .page-head p{margin:0;color:var(--ink2)}
  .tbl th,.tbl td{vertical-align:middle}
  .act-row{display:inline-flex;align-items:center;gap:6px;flex-wrap:nowrap}
  .act-btn{width:34px;height:34px;min-height:34px;padding:0;display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--line);border-radius:10px;background:var(--card);color:var(--ink2);transition:all .15s}
  .act-btn:hover{border-color:var(--gold);color:var(--ink);background:var(--cream)}
  .act-btn.danger:hover{border-color:var(--red);color:var(--red);background:var(--red-bg)}
  .act-btn svg{width:16px;height:16px}
</style>
@stack('styles')
</head>
<body>
@php
  $allAdminBranches = $adminRestaurant
      ? \App\Models\Branch::where('restaurant_id', $adminRestaurant->id)->when($authUser->branch_id, fn ($q, $id) => $q->whereKey($id))->get()
      : collect();
  $totalBranchesCount = $allAdminBranches->count();
  $openBranchesCount = $allAdminBranches->filter(fn($b) => $b->isCurrentlyOpen())->count();

  $isManuallyOpen = $adminRestaurant?->closedMessage() === null;
  $isStoreOpen = $isManuallyOpen && ($totalBranchesCount > 0 ? $openBranchesCount > 0 : true);

  if (!$isManuallyOpen) {
      $storeStatusLabel = 'Store Paused';
      $storePillLabel = 'Store Paused';
  } elseif ($totalBranchesCount > 0) {
      $storeStatusLabel = $openBranchesCount . '/' . $totalBranchesCount . ' Branches Open';
      $storePillLabel = $openBranchesCount . '/' . $totalBranchesCount . ' Branches Open';
  } else {
      $storeStatusLabel = 'Open';
      $storePillLabel = 'Branches Active';
  }

  $initials = collect(explode(' ', $authUser->name ?? 'Admin'))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
  $pendingCount = \App\Models\Order::visibleTo($authUser)->where('order_status', 'pending')->count();
  $hoursLabel = $allAdminBranches->first()?->formattedHours() ?? 'Not set';
@endphp

<div id="app" class="on">
  <div class="scrim" id="scrim"></div>
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <div class="mark">
        <span class="flame"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c1 3-1.5 4.6-2.6 6C8.6 9.2 8 10.4 8 12a4.5 4.5 0 0 0 9 0c0-1.2-.4-2.2-1-3.1-.4 1-1 1.7-1.9 2.1.3-2.3-.6-5.4-2.1-7.5C11.6 3 12 2 12 2Z"/></svg></span>
        <div><h2>{{ $adminRestaurant->name ?? 'The Stove Club' }}</h2><small>Admin Console</small></div>
      </div>
      <div class="branch-line"><span class="live" style="background:{{ $isStoreOpen ? '#22c55e' : '#ef4444' }}"></span> Karachi · {{ $storeStatusLabel }}</div>
    </div>

    <nav class="nav" id="mainNav">
      @if($isManager)
      <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('restaurant.dashboard', 'branch.dashboard')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
        <span>Dashboard</span>
      </a>

      @endif
      <div class="nav-group">Orders</div>
      <a href="{{ route('order.home') }}" @class(['active' => request()->routeIs('order.home')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 3h12l1 18H5L6 3Z"/><path d="M9 8h6M9 12h6M9 16h4"/></svg>
        <span>Orders</span>
        @if($pendingCount > 0)<span class="cnt">{{ $pendingCount }}</span>@endif
      </a>
      <a href="{{ route('orders.pos.index') }}" @class(['active' => request()->routeIs('orders.pos.index')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M7 20h10M12 16v4"/></svg>
        <span>Counter (POS)</span>
      </a>

      @if($isManager)
      <div class="nav-group">Menu</div>
      <a href="{{ route('Category.home') }}" @class(['active' => request()->routeIs('Category.home')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
        <span>Categories</span>
      </a>
      <a href="{{ route('Subcategory.home') }}" @class(['active' => request()->routeIs('Subcategory.home')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M7 7h13M7 12h13M7 17h13M3 7h1M3 12h1M3 17h1"/></svg>
        <span>Sub Categories</span>
      </a>
      <a href="{{ route('Product.home') }}" @class(['active' => request()->routeIs('Product.*') || request()->routeIs('edit.Product')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 3c4.5 0 8 3 8 7.5 0 3-1.5 5.5-4 6.5V20H8v-3c-2.5-1-4-3.5-4-6.5C4 6 7.5 3 12 3Z"/></svg>
        <span>Products</span>
      </a>

      <div class="nav-group">Reporting</div>
      <a href="{{ route('revenue.index') }}" @class(['active' => request()->routeIs('revenue.index') || request()->routeIs('revenue.report') || request()->routeIs('restaurant.admin.report')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="9"/><path d="M14.5 9.5a2.5 2.5 0 0 0-5 0c0 2 5 1.5 5 4a2.5 2.5 0 0 1-5 0M12 6.5v11"/></svg>
        <span>Revenue &amp; Reports</span>
      </a>
      <a href="{{ route('admin.top_products') }}" @class(['active' => request()->routeIs('admin.top_products')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M12 13v5M8 20h8"/></svg>
        <span>Top Selling Products</span>
      </a>
      <a href="{{ route('restaurant.area.report') }}" @class(['active' => request()->routeIs('restaurant.area.report')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10Z"/><circle cx="12" cy="11" r="2.2"/></svg>
        <span>Area Wise Sales</span>
      </a>

      <a href="{{ route('advanced.report') }}" @class(['active' => request()->routeIs('advanced.report')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19V5M4 19h16M8 15v-4M13 15V8M18 15v-6"/></svg>
        <span>Dish &amp; Category Sales</span>
      </a>

      <div class="nav-group">Operations</div>
      <a href="{{ route('index.Staff') }}" @class(['active' => request()->routeIs('index.Staff')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 5a3.5 3.5 0 0 1 0 6.5M18 14.5c2.1.8 3.5 2.8 3.5 5.5"/></svg>
        <span>Staff</span>
      </a>
      <a href="{{ route('table.index') }}" @class(['active' => request()->routeIs('table.index')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 9h18M5 9v10M19 9v10M7 5h10l2 4H5Z"/></svg>
        <span>Tables</span>
      </a>
      <a href="{{ route('index.Branch') }}" @class(['active' => request()->routeIs('index.Branch') || request()->routeIs('branches.show')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 10h18M5 10v10h14V10M4 10l2-5h12l2 5"/></svg>
        <span>Branches</span>
      </a>
      <a href="{{ route('index.City') }}" @class(['active' => request()->routeIs('index.City')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 20V8l5-3v15M9 20v-9l5-2v11M14 20V5l6 2v13M2 20h20"/></svg>
        <span>Cities</span>
      </a>
      <a href="{{ route('index.Area') }}" @class(['active' => request()->routeIs('index.Area')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10Z"/><circle cx="12" cy="11" r="2.2"/></svg>
        <span>Areas</span>
      </a>
      <a href="{{ route('index.RestaurantArea') }}" @class(['active' => request()->routeIs('index.RestaurantArea')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7.5" cy="17.5" r="1.8"/><circle cx="17.5" cy="17.5" r="1.8"/></svg>
        <span>Delivery Fees</span>
      </a>

      <div class="nav-group">Engagement</div>
      <a href="{{ route('reviews.index') }}" @class(['active' => request()->routeIs('reviews.*')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8L3.5 9.7l5.9-.9L12 3.5Z"/></svg>
        <span>Reviews</span>
      </a>

      <a href="{{ route('admin.abandoned_carts') }}" @class(['active' => request()->routeIs('admin.abandoned_carts')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/><path d="M3 4h2l2.4 11h10.2L20 8H6"/></svg>
        <span>Abandoned Carts</span>
      </a>
      @endif

      <div class="nav-group">Settings</div>
      @if($isOwner)
      <a href="{{ route('view.integrations') }}" @class(['active' => request()->routeIs('view.integrations')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M9 7V3M15 7V3M7 7h10v4a5 5 0 0 1-10 0V7ZM12 16v5"/></svg>
        <span>Integrations</span>
      </a>
      <a href="{{ route('theme.settings') }}" @class(['active' => request()->routeIs('theme.settings')])>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="9"/><circle cx="9" cy="10" r="1.2"/><circle cx="15" cy="10" r="1.2"/><circle cx="12" cy="15" r="1.2"/></svg>
        <span>Theme &amp; Colors</span>
      </a>
      @endif
      <a href="#" onclick="openAdminModal('printerModal');return false;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 9V4h12v5M6 17H4a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2M6 14h12v6H6z"/></svg>
        <span>Printer Settings</span>
      </a>
    </nav>
    <div class="side-foot"><div class="hours"><b>Kitchen hours</b>{{ $hoursLabel }}</div></div>
  </aside>

  <div class="main">
    <header class="topbar">
      <button class="icon-btn hamb" id="hambBtn" aria-label="Open menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
      <div>
        <h1 id="topTitle">@yield('page-title', 'Dashboard')</h1>
        <div class="crumb" id="topCrumb">@yield('page-subtitle', ($adminRestaurant->name ?? 'The Stove Club') . ' · Karachi')</div>
      </div>

      <div class="searchbox">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <input id="globalSearch" type="search" placeholder="Filter current table…">
      </div>

      <a href="{{ route('restaurant.home') }}" target="_blank" class="act-btn" title="View Storefront" aria-label="View Storefront">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/></svg>
      </a>

      <button class="status-pill {{ $isStoreOpen ? 'open' : 'closed' }}" id="storePill" title="Manage store availability (Hours: {{ $hoursLabel }})" @if($isOwner) onclick="openAdminModal('storeModal')" @else disabled @endif>
        <span class="dot"></span>
        <span class="lbl" id="storePillTxt">{{ $storePillLabel }}</span>
      </button>

      <div class="avatar-wrap">
        <button class="avatar" id="avatarBtn" aria-label="Account menu">{{ $initials ?: 'AD' }}</button>
        <div class="avatar-menu" id="avatarMenu">
          <div class="who"><b>{{ $authUser->name ?? 'Admin' }}</b><span>{{ $authUser->email ?? '' }}</span></div>
          <a href="{{ route('profile.edit') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/></svg> My Profile</a>
          <form method="POST" action="{{ route('logout') }}" style="margin:0">
            @csrf
            <button type="submit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg> Log Out</button>
          </form>
        </div>
      </div>
    </header>

    <div class="content" id="pageHost">
      @if(session('success'))
        <div class="card pad" style="margin-bottom:16px;border-color:var(--green);background:var(--green-soft);color:var(--green-d)">{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="card pad" style="margin-bottom:16px;border-color:var(--red);background:var(--red-bg);color:var(--red)">{{ session('error') }}</div>
      @endif
      @yield('content')
    </div>
  </div>
</div>

{{-- Shared Admin Modals --}}
<div class="modal-scrim" id="modalScrim">
  {{-- Store Availability --}}
  <div class="modal" data-modal="storeModal" hidden>
    <div class="modal-h"><h3>Store &amp; Branch Availability</h3><button type="button" class="x" data-close>&times;</button></div>
    <div class="modal-b">
      <p class="sub" style="color:var(--ink2);margin-top:0">Control overall storefront ordering or inspect individual branch timings.</p>
      <div style="display:flex;align-items:center;gap:14px;background:var(--cream);border:1px solid var(--line2);border-radius:14px;padding:16px">
        <div style="flex:1">
          <b id="storeStateTxt">{{ $isManuallyOpen ? 'Storefront Active' : 'Storefront Paused' }}</b>
          <div class="muted">{{ $openBranchesCount }} of {{ $totalBranchesCount }} branch(es) currently within operating hours</div>
        </div>
        <label class="switch green"><input type="checkbox" id="storeToggle" {{ $isManuallyOpen ? 'checked' : '' }}><span class="tr"></span></label>
      </div>
      @if($allAdminBranches->isNotEmpty())
        <div class="kv" style="margin-top:14px">
          @foreach($allAdminBranches as $ab)
            <div>
              <span>{{ $ab->name }} ({{ $ab->formattedHours() }})</span>
              <b>{{ $ab->is_closed ? 'Manually Closed' : ($ab->isCurrentlyOpen() ? 'Open' : 'Outside Hours') }}</b>
            </div>
          @endforeach
        </div>
      @endif
      <div class="field" style="margin-top:14px">
        <label>Pause Reason (optional)</label>
        <input class="inp" id="storeCloseReason" value="{{ $adminRestaurant->close_reason ?? '' }}" placeholder="e.g. Eid holidays or maintenance">
      </div>
    </div>
    <div class="modal-f">
      <button type="button" class="btn btn-line" data-close>Close</button>
      <button type="button" class="btn btn-gold" onclick="saveStoreAvailability()">Save Changes</button>
    </div>
  </div>

  {{-- Printer Settings --}}
  <div class="modal" data-modal="printerModal" hidden>
    <div class="modal-h"><h3>Printer Settings</h3><button type="button" class="x" data-close>&times;</button></div>
    <div class="modal-b">
      <div class="field">
        <label>Paper Width</label>
        <div class="pills" id="printerWidthPills">
          <button type="button" class="pill active" data-width="80mm">80mm Thermal</button>
          <button type="button" class="pill" data-width="58mm">58mm Compact</button>
        </div>
      </div>
      <div class="field">
        <label for="printerNameInp">Printer Name</label>
        <input class="inp" id="printerNameInp" placeholder="e.g. POS-80-Kitchen">
      </div>
    </div>
    <div class="modal-f">
      <button type="button" class="btn btn-line" data-close>Cancel</button>
      <button type="button" class="btn btn-gold" onclick="savePrinterSettingsAjax()">Save Settings</button>
    </div>
  </div>

  @stack('modals')
</div>

<div class="toasts" id="toasts"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
(function(){
  const csrf = document.querySelector('meta[name="csrf-token"]').content;

  window.toast = function(msg, kind){
    const t = document.createElement('div');
    t.className = 'toast' + (kind === 'err' ? ' err' : '');
    t.textContent = msg;
    document.getElementById('toasts').appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; t.style.transition = 'opacity .3s'; setTimeout(() => t.remove(), 320); }, 3200);
  };

  /** Text typed by a person, made safe to place inside HTML. */
  window.esc = function(text){
    const box = document.createElement('div');
    box.textContent = text ?? '';
    return box.innerHTML.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  };

  /** Shows the server's own message when a request is refused. */
  window.showFailure = function(xhr){
    toast(xhr.responseJSON?.message || xhr.responseJSON?.error || 'Something went wrong. Please try again.', 'err');
  };

  window.adminDelete = function(url, question){
    if (!confirm(question)) return;
    $.ajax({ url: url, method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrf } })
      .done(function(res){ if (res.error) { toast(res.error, 'err'); return; } location.reload(); })
      .fail(showFailure);
  };

  // Phones show each table row as a card, so every cell needs its column name.
  document.querySelectorAll('.tbl').forEach(table => {
    const names = [...table.querySelectorAll('thead th')].map(th => th.textContent.trim());
    table.classList.add('cards');
    table.querySelectorAll('tbody tr').forEach(tr => [...tr.children].forEach((td, i) => {
      if (td.hasAttribute('colspan')) return;
      td.dataset.label = names[i] || '';
      if (td.children.length > 1) {
        const box = document.createElement('div');
        box.append(...td.childNodes);
        td.append(box);
      }
    }));
  });

  window.openAdminModal = function(id){
    const scrim = document.getElementById('modalScrim');
    scrim.querySelectorAll('.modal').forEach(m => { m.hidden = m.getAttribute('data-modal') !== id; });
    scrim.classList.add('open');
    document.getElementById('avatarMenu')?.classList.remove('open');
    if (id === 'printerModal') loadPrinterSettingsAjax();
  };

  window.closeAdminModals = function(){
    document.getElementById('modalScrim').classList.remove('open');
  };

  document.getElementById('modalScrim')?.addEventListener('click', function(e){
    if (e.target === this) closeAdminModals();
  });
  document.querySelectorAll('[data-close]').forEach(b => b.addEventListener('click', closeAdminModals));
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeAdminModals(); });

  // Sidebar mobile toggle
  document.getElementById('hambBtn')?.addEventListener('click', () => {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('scrim').classList.add('on');
  });
  document.getElementById('scrim')?.addEventListener('click', () => {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('scrim').classList.remove('on');
  });

  // Avatar menu
  document.getElementById('avatarBtn')?.addEventListener('click', e => {
    e.stopPropagation();
    document.getElementById('avatarMenu').classList.toggle('open');
  });
  document.addEventListener('click', e => {
    if (!e.target.closest('.avatar-wrap')) document.getElementById('avatarMenu')?.classList.remove('open');
  });

  // Global search filter on current page tables
  document.getElementById('globalSearch')?.addEventListener('input', function(){
    const q = this.value.trim().toLowerCase();
    document.querySelectorAll('#pageHost table tbody tr').forEach(tr => {
      tr.style.display = (!q || tr.textContent.toLowerCase().includes(q)) ? '' : 'none';
    });
  });

  // Store Availability Save
  window.saveStoreAvailability = function(){
    const isOpen = document.getElementById('storeToggle').checked;
    const reason = document.getElementById('storeCloseReason').value;
    $.post("{{ route('restaurant.availability') }}", {
      _token: csrf,
      is_closed: isOpen ? 0 : 1,
      close_reason: reason
    }, function(res){
      const pill = document.getElementById('storePill');
      pill.classList.toggle('open', isOpen);
      pill.classList.toggle('closed', !isOpen);
      document.getElementById('storePillTxt').textContent = isOpen ? 'Store Open' : 'Store Closed';
      document.getElementById('storeStateTxt').textContent = isOpen ? 'Store is Open' : 'Store is Closed';
      closeAdminModals();
      toast(res.message || 'Store availability updated');
    }).fail(showFailure);
  };

  // Printer Settings
  let selectedWidth = '80mm';
  document.querySelectorAll('#printerWidthPills .pill').forEach(p => {
    p.addEventListener('click', function(){
      document.querySelectorAll('#printerWidthPills .pill').forEach(x => x.classList.remove('active'));
      this.classList.add('active');
      selectedWidth = this.dataset.width;
    });
  });

  function loadPrinterSettingsAjax(){
    $.get("{{ url('printer-settings') }}", function(res){
      if (res.paper_width) {
        selectedWidth = res.paper_width;
        document.querySelectorAll('#printerWidthPills .pill').forEach(x => x.classList.toggle('active', x.dataset.width === selectedWidth));
      }
      if (res.printer_name !== undefined) document.getElementById('printerNameInp').value = res.printer_name || '';
    });
  }

  window.savePrinterSettingsAjax = function(){
    $.post("{{ url('printer-settings') }}", {
      _token: csrf,
      paper_width: selectedWidth,
      printer_name: document.getElementById('printerNameInp').value
    }, function(res){
      closeAdminModals();
      toast(res.message || 'Printer settings saved');
    }).fail(function(){ toast('Could not save printer settings', 'err'); });
  };

  // New order alert: rings and shows a message on every admin page.
  let newestOrder = null;
  const bell = new Audio("{{ asset('public/assets/sounds/order-alert.mp3') }}");
  function checkNewOrders(){
    $.get("{{ route('restaurant.check-new-orders') }}", function(res){
      const newest = res.orders.length ? res.orders[0].id : 0;
      if (newestOrder !== null && newest > newestOrder) {
        bell.play().catch(() => {});
        toast('New order received: ' + (res.orders[0].unique_order_id || '#' + newest));
        document.dispatchEvent(new CustomEvent('new-order'));
      }
      newestOrder = Math.max(newestOrder ?? 0, newest);
    });
  }
  checkNewOrders();
  setInterval(checkNewOrders, 15000);
})();
</script>
@include('layouts.partials.order_receipt')
@stack('scripts')
</body>
</html>
