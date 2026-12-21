# The Stove Club — Website Redesign (Template)

A single-page restaurant website for The Stove Club, Gulshan-e-Iqbal, Karachi,
styled after the recipe-theme layout the owner selected: cream hero, mustard-gold
accent, Playfair Display headings, square-cornered cards, dark footer.

## How to open
Double-click `index.html` — it runs straight from the file system. No server,
no login, no build step.

## Structure
- `index.html` — all page content and the full menu live in the HTML, so each
  dish card converts cleanly to a Blade loop / database row.
- `css/style.css` — all styling. Brand colours are CSS variables at the top
  (`--gold`, `--ink`, `--cream`, `--sage`, `--green`).
- `js/main.js` — cart drawer, off-canvas menu, dish search filter, sticky
  category bar, reveal animations, newsletter thank-you. Plain script, no
  modules, no CDN, no libraries.
- `images/` — food images (see note below).
- `fonts/` — Playfair Display + Lato, bundled locally as woff2.

## Data notes
- Real dishes and prices are from the live thestoveclub.com.pk menu where
  known. Dishes with "(Sample)" in the name are sample dishes added to
  complete the layout — replace them with the full menu in your back end.
- All food images are original generated sample images in one consistent
  style, NOT photographs of the restaurant's actual food. Replace with real
  photos when available; keep the same file names to avoid touching the HTML.
- The delivery fee in the cart (Rs. 200) is a marked sample value.
- The Checkout button is a front-end placeholder: it shows a note in the
  drawer. Connect it to your ordering back end.
- The YouTube icon links to "#" — the current site's YouTube link is a
  placeholder; add the real channel URL in the header and footer.
- Newsletter sign-up shows a thank-you message in place; wire the form to
  your mailing list service when converting to Blade.

## Business details used
Shop No-16, Block 6, Near Ibn-e-Sina Hospital, Gulshan-e-Iqbal, Karachi ·
0311 8135074 · Open every day 7:00 PM – 2:00 AM ·
Facebook: thestoveclubofficial · Instagram: thestoveclub ·
WhatsApp: https://wa.me/923118135074
