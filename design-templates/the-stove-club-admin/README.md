# The Stove Club — Admin Panel Redesign

Complete admin template matching the redesigned front website
(cream, mustard gold #BB961F, deep green, Playfair Display + Lato).
Mapped from the live admin at thestoveclub.com.pk (read-only audit, 16 Dec 2026).

## How to open
Open any page directly in a browser — start with `index.html`
(or `dashboard.html`). No server, no internet needed (fonts are local).
Every page opens directly; there is no login gate. `login.html` is the
designed sign-in screen and its button goes to the dashboard.

## Pages (one file per screen)
- `index.html` / `dashboard.html` — Dashboard
- `orders.html` — Orders (+ order detail modal)
- `pos.html` — Counter POS (working bill, 24 real dishes/prices)
- `categories.html` · `sub-categories.html` · `products.html`
- `product-form.html` — Product create/edit (addons / variants / drinks)
- `today-report.html` · `revenue.html` · `executive-report.html`
- `top-selling-products.html` · `area-wise-sales.html`
- `branches.html` · `branch-detail.html`
- `cities.html` · `areas.html` · `delivery-fees.html`
- `integrations.html` · `reviews.html` · `abandoned-carts.html`
- `profile.html` · `login.html` · `signed-out.html`
- Printer Settings is a modal (sidebar → Printer Settings)

## Structure
- `css/style.css` — full design system (shared by every page)
- `js/main.js` — shared shell + page content renderers, sidebar/topbar,
  modals, tabs, toggles, POS cart, repeatable form rows, toasts.
  Each page declares itself with `<body data-page="...">`; page markup
  renders into `#pageHost`. For Blade: sidebar/topbar = layout,
  each `PAGES.x` renderer = that page's view content.
- `fonts/` — Playfair Display + Lato (woff2, local)
- `images/` — empty for now; dish/category thumbnails are CSS tiles,
  swap in real uploads when wiring the back end

## Notes for Blade conversion
- All figures are SAMPLE data except real dish names/prices, the 15 real
  categories, branch address/phone and counts (90 products, 16 categories,
  169 areas, 177 delivery-fee rows, 1,881 completed / 149 cancelled orders).
- Nothing submits anywhere; Save/Delete show toasts. Wire forms to your
  routes/controllers as usual.
- "Invoice Slip" / "Test Slip" buttons are the Print Invoice / Test Print
  actions — point them at your printer logic.
- Animations are intentionally NOT gated on the OS reduced-motion setting.
