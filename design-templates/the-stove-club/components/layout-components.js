(function(){
  "use strict";
  var body = document.body;
  var ROOT = body.getAttribute('data-root') || '.';
  var PAGE = body.getAttribute('data-page') || 'home';
  var DARK_HEADER = body.getAttribute('data-header') === 'dark';

  function url(p){ return ROOT + '/' + p; }
  function navClass(key){ return PAGE === key ? ' class="active"' : ''; }

  var navLinks = [
    { key: 'home', label: 'Home', href: url('index.html') },
    { key: 'menu', label: 'Menu', href: url('pages/menu/index.html') },
    { key: 'about', label: 'About', href: url('pages/about/index.html') },
    { key: 'contact', label: 'Contact', href: url('pages/contact/index.html') }
  ];

  var navHtml = navLinks.map(function(item){
    return '<a href="' + item.href + '"' + navClass(item.key) + '>' + item.label + '</a>';
  }).join('');

  var svgSprites = '' +
    '<svg width="0" height="0" style="position:absolute" aria-hidden="true">' +
    '  <symbol id="i-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></symbol>' +
    '  <symbol id="i-cart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="20" r="1.6"/><circle cx="17" cy="20" r="1.6"/><path d="M2 3h3l2.6 12.4a1.5 1.5 0 0 0 1.5 1.1h7.9a1.5 1.5 0 0 0 1.5-1.2L20.5 7H6"/></symbol>' +
    '  <symbol id="i-search" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.8-3.8"/></symbol>' +
    '  <symbol id="i-phone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></symbol>' +
    '  <symbol id="i-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 5l14 14M19 5L5 19"/></symbol>' +
    '  <symbol id="i-flame" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c1 3.5-1.2 5.4-2.6 7C8.2 10.6 7 12.3 7 14.5A5 5 0 0 0 12 19.5a5 5 0 0 0 5-5c0-1.5-.6-2.7-1.3-3.9-.5 1-1.2 1.7-2.2 2.1.4-3.4-.3-7.4-1.5-10.7zM12 22a3.2 3.2 0 0 1-3.2-3.2c0-1.2.7-2.1 1.4-2.9.6-.7 1.3-1.4 1.8-2.3.5.9 1.2 1.6 1.8 2.3.7.8 1.4 1.7 1.4 2.9A3.2 3.2 0 0 1 12 22z"/></symbol>' +
    '  <symbol id="i-ig" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></symbol>' +
    '  <symbol id="i-fb" viewBox="0 0 24 24" fill="currentColor"><path d="M14 8h2.5V4.5H14A4.5 4.5 0 0 0 9.5 9v2H7v3.5h2.5V21h3.5v-6.5h2.6l.6-3.5h-3.2V9a1 1 0 0 1 1-1z"/></symbol>' +
    '  <symbol id="i-yt" viewBox="0 0 24 24" fill="currentColor"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8c1.6.4 7.8.4 7.8.4s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15.2V8.8L15.5 12z"/></symbol>' +
    '  <symbol id="i-wa" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.4 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.1.3.7 1.2 1.6 1.9 1.1.9 2 1.2 2.3 1.3.3.1.5.1.6-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2z"/></symbol>' +
    '  <symbol id="i-cutlery" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 2v7a2 2 0 0 0 2 2v11M6 2v5M10 2v5M8 2v20M17 2c-1.7 1.2-2.5 3.6-2.5 6 0 2 1 3 2.5 3v11"/></symbol>' +
    '  <symbol id="i-pin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.6"/></symbol>' +
    '  <symbol id="i-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></symbol>' +
    '</svg>';

  var headerHtml = '' +
    '<header class="site' + (DARK_HEADER ? ' header-dark' : '') + '" id="siteHeader">' +
    '  <div class="bar">' +
    '    <div class="h-left">' +
    '      <button class="icon-btn" id="hamburger" aria-label="Open menu" aria-expanded="false" aria-controls="menuDrawer"><svg><use href="#i-menu"/></svg></button>' +
    '      <div class="socials desk">' +
    '        <a href="https://instagram.com/thestoveclub" target="_blank" rel="noopener" aria-label="Instagram"><svg><use href="#i-ig"/></svg></a>' +
    '        <a href="https://facebook.com/thestoveclubofficial" target="_blank" rel="noopener" aria-label="Facebook"><svg><use href="#i-fb"/></svg></a>' +
    '        <a href="#" aria-label="YouTube (link to be added)"><svg><use href="#i-yt"/></svg></a>' +
    '        <a href="https://wa.me/923118135074" target="_blank" rel="noopener" aria-label="WhatsApp"><svg><use href="#i-wa"/></svg></a>' +
    '      </div>' +
    '    </div>' +
    '    <a class="logo" href="' + url('index.html') + '" aria-label="The Stove Club — home">' +
    '      <span class="mark"><svg><use href="#i-flame"/></svg>The Stove Club</span>' +
    '      <small>Gulshan-e-Iqbal · Karachi</small>' +
    '    </a>' +
    '    <div class="h-right">' +
    '      <button class="icon-btn" id="searchJump" aria-label="Search the menu"><svg><use href="#i-search"/></svg></button>' +
    '      <a class="phone-link" href="tel:+923118135074"><svg><use href="#i-phone"/></svg><span>0311 8135074</span></a>' +
    '      <button class="icon-btn cart-btn" id="cartOpen" aria-label="Open cart" aria-expanded="false" aria-controls="cartDrawer">' +
    '        <svg><use href="#i-cart"/></svg><span class="cart-count" id="cartCount">0</span>' +
    '      </button>' +
    '    </div>' +
    '  </div>' +
    '  <nav class="main" aria-label="Main navigation">' + navHtml + '</nav>' +
    '</header>';

  var drawersHtml = '' +
    '<div class="overlay" id="overlay"></div>' +
    '<aside class="drawer left" id="menuDrawer" aria-label="Site menu">' +
    '  <div class="drawer-head"><h3>The Stove Club</h3><button class="icon-btn" id="menuClose" aria-label="Close menu"><svg><use href="#i-x"/></svg></button></div>' +
    '  <div class="drawer-body">' +
    '    <p>A late-night kitchen in Gulshan-e-Iqbal serving karahis, BBQ, mandi and handis fresh from the stove, every evening until 2 AM.</p>' +
    '    <nav class="drawer-nav">' + navHtml + '</nav>' +
    '    <h4>Find Us</h4><p>Shop No-16, Block 6, Near Ibn-e-Sina Hospital,<br>Gulshan-e-Iqbal, Karachi</p>' +
    '    <h4>Call / WhatsApp</h4><p><a href="tel:+923118135074">0311 8135074</a><br><a href="https://wa.me/923118135074" target="_blank" rel="noopener">Chat on WhatsApp</a></p>' +
    '    <h4>Working Hours</h4><p>Every day · 7:00 PM – 2:00 AM</p>' +
    '    <h4>Follow Along</h4><p><a href="https://facebook.com/thestoveclubofficial" target="_blank" rel="noopener">Facebook</a> · <a href="https://instagram.com/thestoveclub" target="_blank" rel="noopener">Instagram</a></p>' +
    '  </div>' +
    '</aside>' +
    '<aside class="drawer right" id="cartDrawer" aria-label="Your cart">' +
    '  <div class="drawer-head"><h3>Your Cart</h3><button class="icon-btn" id="cartClose" aria-label="Close cart"><svg><use href="#i-x"/></svg></button></div>' +
    '  <div class="drawer-body">' +
    '    <div class="cart-empty" id="cartEmpty"><p>Your cart is empty — the stove is waiting.</p><a class="btn-outline" id="browseBtn" href="' + url('pages/menu/index.html') + '">Browse the Menu</a></div>' +
    '    <div class="cart-items" id="cartItems"></div>' +
    '  </div>' +
    '  <div class="cart-foot" id="cartFoot" style="display:none">' +
    '    <div class="trow"><span>Subtotal</span><span id="subTotal">Rs. 0</span></div>' +
    '    <div class="trow"><span>Delivery fee <span class="sample-tag">Sample</span></span><span id="delFee">Rs. 200</span></div>' +
    '    <div class="trow total"><span>Total</span><span id="grandTotal">Rs. 0</span></div>' +
    '    <a class="btn-gold" id="checkoutBtn" href="' + url('pages/checkout/index.html') + '" style="margin-top:16px">Checkout</a>' +
    '    <div class="checkout-note" id="checkoutNote">Sample cart — connect checkout in your back end to start taking live orders.</div>' +
    '  </div>' +
    '</aside>';

  var footerHtml = '' +
    '<footer id="contact">' +
    '  <div class="wrap">' +
    '    <div class="foot-grid">' +
    '      <div>' +
    '        <span class="foot-logo"><svg><use href="#i-flame"/></svg>The Stove Club</span>' +
    '        <p style="margin-top:18px">Karachi&rsquo;s late-night kitchen in Gulshan-e-Iqbal — karahis, BBQ, mandi and handis, cooked to order every evening until 2 AM.</p>' +
    '        <div class="foot-socials">' +
    '          <a href="https://instagram.com/thestoveclub" target="_blank" rel="noopener" aria-label="Instagram"><svg><use href="#i-ig"/></svg></a>' +
    '          <a href="https://facebook.com/thestoveclubofficial" target="_blank" rel="noopener" aria-label="Facebook"><svg><use href="#i-fb"/></svg></a>' +
    '          <a href="#" aria-label="YouTube (link to be added)"><svg><use href="#i-yt"/></svg></a>' +
    '          <a href="https://wa.me/923118135074" target="_blank" rel="noopener" aria-label="WhatsApp"><svg><use href="#i-wa"/></svg></a>' +
    '        </div>' +
    '      </div>' +
    '      <div>' +
    '        <h4>Pages</h4>' +
    '        <ul>' +
               navLinks.map(function(i){ return '<li><a href="' + i.href + '">' + i.label + '</a></li>'; }).join('') +
               '<li><a href="' + url('pages/checkout/index.html') + '">Checkout</a></li>' +
               '<li><a href="' + url('pages/register/index.html') + '">Create Account</a></li>' +
    '        </ul>' +
    '      </div>' +
    '      <div>' +
    '        <h4>Address &amp; Contact</h4>' +
    '        <p>Shop No-16, Block 6,<br>Near Ibn-e-Sina Hospital,<br>Gulshan-e-Iqbal, Karachi</p>' +
    '        <p style="margin-top:12px"><a href="tel:+923118135074">0311 8135074</a> · <a href="https://wa.me/923118135074" target="_blank" rel="noopener">WhatsApp</a></p>' +
    '      </div>' +
    '      <div>' +
    '        <h4>Working Hours</h4>' +
    '        <p>Monday – Sunday<br><strong style="color:#fff">7:00 PM – 2:00 AM</strong></p>' +
    '        <p style="margin-top:14px">Kitchen closes at 2:00 AM sharp — last orders a little before.</p>' +
    '      </div>' +
    '    </div>' +
    '    <div class="foot-bottom">' +
    '      <span>© 2026 The Stove Club. All rights reserved.</span>' +
    '      <span>Gulshan-e-Iqbal · Karachi · <a href="tel:+923118135074">0311 8135074</a></span>' +
    '    </div>' +
    '  </div>' +
    '</footer>' +
    '<a class="wa-float" href="https://wa.me/923118135074" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><svg><use href="#i-wa"/></svg></a>';

  var headerMount = document.getElementById('app-header');
  var footerMount = document.getElementById('app-footer');
  if (headerMount) headerMount.outerHTML = svgSprites + headerHtml + drawersHtml;
  if (footerMount) footerMount.outerHTML = footerHtml;
})();
