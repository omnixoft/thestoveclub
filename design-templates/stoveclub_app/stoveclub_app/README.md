# The Stove Club - Flutter App

Foodpanda-style food delivery app for **The Stove Club**.

## Run

```bash
cd d:\xampp\htdocs\stoveclub_app
flutter pub get
flutter run
```

## API URL Setup

`lib/core/config.dart` mein API URL set karo:

| Device | URL |
|--------|-----|
| Android Emulator | `http://10.0.2.2/stoveclub_api/public` |
| Physical Phone | `http://YOUR_PC_IP/stoveclub_api/public` |
| Production | `https://api.thestoveclub.com` |

## Features (MVP)

- Splash screen
- Home with banners, categories, search
- Popular items
- Product detail (variants, addons)
- Cart
- Delivery / Pickup toggle
- Checkout with area selection
- COD payment
- Order success + tracking

## Requirements

- XAMPP running (Apache + MySQL)
- `stoveclub_api` folder accessible
- Flutter 3.x installed
