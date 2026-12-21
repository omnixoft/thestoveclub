{{-- Order Type & Location Selector Modal --}}
<div class="sc-modal-backdrop" id="cityModal" role="dialog" aria-modal="true" aria-labelledby="cityModalTitle">
  <div class="sc-modal">
    <div class="sc-modal-head">
      <h3 id="cityModalTitle">Select Order Type &amp; Location</h3>
      <button type="button" class="icon-btn" id="closeCityModal" aria-label="Close modal"><svg><use href="#i-x"/></svg></button>
    </div>
    <div class="sc-modal-body">
      <div class="sc-mode-tabs">
        <button type="button" class="sc-mode-btn active" data-mode="delivery" id="modeDeliveryBtn">Delivery</button>
        <button type="button" class="sc-mode-btn" data-mode="pickup" id="modePickupBtn">Pick-Up</button>
      </div>

      <div id="deliveryFieldsWrap">
        <button type="button" class="sc-geo-btn" id="geoLocateBtn" onclick="getCurrentLocation()">
          <svg style="width:16px;height:16px"><use href="#i-pin"/></svg> Use Current Location
        </button>
        <div class="sc-loc-msg" id="locationMessage"></div>

        <div class="sc-field">
          <label for="citySelect">City</label>
          <select id="citySelect">
            <option value="">Select City</option>
            @foreach(($cities ?? collect()) as $city)
              <option value="{{ $city->id }}" @selected(($cities ?? collect())->count() === 1)>{{ $city->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="sc-field">
          <label for="areas">Delivery Area</label>
          <select id="areas">
            <option value="">Select Area</option>
            @foreach(($allAreas ?? collect()) as $area)
              @php
                $aFee = $area->restaurantArea?->delivery_fee;
                $aDur = $area->restaurantArea?->duration;
              @endphp
              <option value="{{ $area->id }}" data-name="{{ $area->name }}">
                {{ $area->name . (!is_null($aFee) ? ' — Rs. ' . $aFee : '') . ($aDur ? ' (' . $aDur . ')' : '') }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="sc-field">
          <label for="deliveryBranch">Order From Branch</label>
          <select id="deliveryBranch">
            @foreach(($branches ?? collect()) as $branch)
              @php
                $bHours = method_exists($branch, 'formattedHours') ? $branch->formattedHours() : '7:00 PM – 2:00 AM';
                $bOpen = method_exists($branch, 'isCurrentlyOpen') ? $branch->isCurrentlyOpen() : !$branch->is_closed;
                $bExtra = (int) ($branch->extra_delivery_fee ?? 0);
              @endphp
              <option value="{{ $branch->id }}"
                      data-name="{{ $branch->name }}"
                      data-open="{{ $bOpen ? 1 : 0 }}"
                      data-reason="{{ $branch->is_closed ? ($branch->close_reason ?: 'Temporarily closed') : ('Ordering hours: ' . $bHours) }}"
                      @selected($bOpen)>
                {{ $branch->name }} ({{ $bHours }}) — {{ $bOpen ? 'Open' : 'Closed' }}@if($bExtra > 0) · Far area +Rs. {{ $bExtra }}@endif
              </option>
            @endforeach
          </select>
          <div id="deliveryBranchFeePreview" style="margin-top:8px;font-size:13px;color:var(--ink)"></div>
        </div>
      </div>

      <div id="pickupFieldsWrap" style="display:none">
        <div class="sc-field">
          <label for="pickupBranch">Select Pickup Branch</label>
          <select id="pickupBranch">
            <option value="">Select Branch</option>
            @foreach(($branches ?? collect()) as $branch)
              @php
                $bHours = method_exists($branch, 'formattedHours') ? $branch->formattedHours() : '7:00 PM – 2:00 AM';
                $bOpen = method_exists($branch, 'isCurrentlyOpen') ? $branch->isCurrentlyOpen() : !$branch->is_closed;
              @endphp
              <option value="{{ $branch->id }}"
                      data-name="{{ $branch->name }}"
                      data-closed="{{ $bOpen ? 0 : 1 }}"
                      data-reason="{{ $branch->is_closed ? ($branch->close_reason ?: 'Temporarily closed') : ('Ordering hours: ' . $bHours) }}">
                {{ $branch->name }} ({{ $bHours }}) — {{ $bOpen ? 'Open' : 'Closed' }}
              </option>
            @endforeach
          </select>
          <div id="pickupBranchClosedMsg" style="display:none;margin-top:8px;padding:10px 12px;background:#FBEAE6;border:1px solid #e6b8af;color:#B3402E;font-size:13px"></div>
        </div>
      </div>
    </div>
    <div class="sc-modal-foot">
      <button type="button" class="btn-outline" style="padding:12px 22px" id="cancelCityModal">Cancel</button>
      <button type="button" class="btn-gold" style="width:auto;height:46px;padding:0 28px" id="confirmLocationBtn" onclick="saveAndClose()" disabled>Confirm</button>
    </div>
  </div>
</div>

{{-- Product Detail, Size Variants & Add-ons Modal --}}
<div class="sc-modal-backdrop" id="productModal" role="dialog" aria-modal="true" aria-labelledby="modalProductName">
  <div class="sc-modal">
    <div class="sc-modal-head">
      <h3>Customize Dish</h3>
      <button type="button" class="icon-btn" id="closeProductModal" aria-label="Close modal"><svg><use href="#i-x"/></svg></button>
    </div>
    <div class="sc-modal-body">
      <div class="sc-prod-hero">
        <img id="modalProductImage" src="" alt="">
        <div>
          <h4 id="modalProductName"></h4>
          <p id="modalProductDescription"></p>
          <div class="sc-prod-price">Rs. <span id="modalDisplayPrice">0</span></div>
        </div>
      </div>

      <div class="sc-group" id="variantsWrapper" style="display:none">
        <div class="sc-group-title">Select Size</div>
        <div id="variantsList"></div>
      </div>

      <div class="sc-group" id="drinksWrapper" style="display:none">
        <div class="sc-group-title">Select Option</div>
        <div id="drinksList"></div>
      </div>

      <div class="sc-group" id="addonsWrapper" style="display:none">
        <div class="sc-group-title">Add-ons (Optional)</div>
        <div id="addonsList"></div>
      </div>

      <div class="sc-group">
        <div class="sc-field" style="margin-bottom:0">
          <label for="specialInstructions">Special Instructions (Optional)</label>
          <textarea id="specialInstructions" rows="2" placeholder="Less spicy, extra chutney, etc."></textarea>
        </div>
      </div>
    </div>
    <div class="sc-modal-foot">
      <div class="sc-qty-ctrl">
        <button type="button" onclick="changeModalQty('minus')" aria-label="Decrease quantity">&minus;</button>
        <span id="modalQtyDisplay">1</span>
        <button type="button" onclick="changeModalQty('plus')" aria-label="Increase quantity">+</button>
      </div>
      <button type="button" class="sc-btn-add" id="confirmAddToCart">
        <span>Rs. <span id="modalTotalPrice">0</span></span>
        <span>Add to Cart &rarr;</span>
      </button>
    </div>
  </div>
</div>
