@extends('restourent.website.layouts.app', ['pageKey' => 'menu', 'darkHeader' => true])

@section('title', 'Menu — ' . ($restaurant->name ?? 'The Stove Club'))

@push('styles')
<link rel="stylesheet" href="{{ asset('website-assets/assets/menu/css/menu.css') }}">
@endpush

@section('content')
<div class="menu-band">
  <section id="menu" style="padding-top:20px;scroll-margin-top:100px">
    <div class="wrap reveal">
      <p class="eyebrow">The Full Menu</p>
      <h2 class="sec-title">Tonight at {{ $restaurant->name ?? 'The Stove Club' }}</h2>
      <p class="sec-sub">{{ $Category->count() }} categories, cooked to order. Pick a category or search below — customize &amp; add anything to your cart.</p>

      <form class="menu-searchbar" id="searchForm" role="search">
        <span class="s-icon"><svg><use href="#i-cutlery"/></svg></span>
        <input type="search" id="searchInput" placeholder="Search dishes (e.g. karahi, mandi, roll)&hellip;" aria-label="Search the menu">
        <button type="submit" aria-label="Search"><svg><use href="#i-search"/></svg></button>
      </form>
      <div class="search-status" id="searchStatus"></div>
    </div>
  </section>

  <div class="catbar" id="catbar">
    <div class="catbar-inner">
      @foreach($Category as $cat)
        <a href="#cat-{{ $cat->id }}" data-catlink="{{ $cat->id }}">{{ $cat->name }}</a>
      @endforeach
    </div>
  </div>

  <div class="wrap">
    <div class="menu-featured">
      @foreach($Category as $cat)
        @php $catProducts = $productsByCategory->get($cat->id, collect()); @endphp
        @if($catProducts->isNotEmpty())
          <div class="menu-cat" id="cat-{{ $cat->id }}">
            <h2>{{ $cat->name }}</h2>
            <div class="cat-rule"></div>
            <div class="menu-list">
              @php
                // Dishes without a sub category first, then each sub category in its own order.
                $lastSub = null;
                $catProducts = $catProducts->sortBy(fn ($d) => $d->subcategory ? [1, $d->subcategory->sort_order, $d->subcategory->name] : [0, 0, '']);
              @endphp
              @foreach($catProducts as $dish)
                @if($dish->subcategory && $lastSub !== $dish->subcategory_id)
                  @php $lastSub = $dish->subcategory_id; @endphp
                  <h3 class="menu-sub">{{ $dish->subcategory->name }}</h3>
                @endif
                <article class="dish" data-name="{{ $dish->name }}">
                  <div class="dish-head">
                    <h3>{{ $dish->name }}</h3>
                    <div class="price">{{ $dish->variants ? 'from ' : '' }}Rs. {{ number_format($dish->startingPrice()) }}</div>
                  </div>
                  <div class="dish-foot">
                    <div>
                      <p class="desc">{{ $dish->description ?? 'Prepared fresh to order.' }}</p>
                      @if(!empty($dish->variants) && is_array($dish->variants) && count($dish->variants) > 0)
                        <div class="meta">Multiple sizes available</div>
                      @endif
                    </div>
                    <div class="dish-actions">
                      <button type="button" class="add-btn" onclick="openProductModalById({{ $dish->id }})">Add</button>
                    </div>
                  </div>
                </article>
              @endforeach
            </div>
          </div>
        @endif
      @endforeach
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  window.productsCatalog = @json($productsCatalog ?? []);
</script>
<script src="{{ asset('website-assets/assets/menu/js/menu.js') }}"></script>
@endpush
