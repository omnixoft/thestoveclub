# The Stove Club — QA & Verification Report

**Date:** 2026-12-17  
**Environment:** Local (`http://127.0.0.1:8000`, Laravel 12.43.1, PHP 8.5.12, MySQL `thestoveclub`)

---

## 1. Test Data & Revenue Verification

Two QA test products and three QA test orders were created and verified against the database and revenue queries:

- **Test Products Added:**
  - `QA Test Special Karahi` —p Rs. 2,500 (`nonveg`)
  - `QA Test Cheese Naan` — Rs. 250 (`veg`)
- **Test Orders Added:**
  - `#QA-3001` — Delivery, Website, COD, Paid, **Delivered** — Rs. 2,650 (Rs. 2,500 + Rs. 150 delivery)
  - `#QA-3002` — Takeaway, Offline, Online, Paid, **Delivered** — Rs. 500
  - `#QA-3003` — Delivery, Website, COD, Unpaid, **Cancelled** — Rs. 2,050

### Verified Totals
| Metric | Value |
| :--- | :--- |
| Total Products | 65 |
| Total Orders | 8 |
| **Delivered Revenue** | **Rs. 7,500.00** |
| Online Revenue | Rs. 500.00 |
| COD / Cash Revenue | Rs. 7,000.00 |
| Cancelled Loss | Rs. 2,050.00 |

---

## 2. Issues Found & Fixed During QA

| # | Severity | Issue | Fix Applied |
| :--- | :--- | :--- | :--- |
| 1 | High | `/Customer/login` and `/Customer/register` returned **HTTP 500** because `CustomerController::loginpage($domain)` required a `$domain` argument not present in `routes/web.php`. | Made `$domain = null` optional in `app/Http/Controllers/CustomerController.php` with fallback to `Restaurant::firstOrFail()`. |
| 2 | High | `/revenue/data` returned **HTTP 500** (`Call to undefined method RevenueController::getRevenueData()`). | Implemented `RevenueController::getRevenueData(Request $request)` returning date-filtered JSON order rows. |
| 3 | High | `/reviews` and `/abandoned_carts` returned **HTTP 500** (`Base table or view not found: reviews / abandoned_carts`). | Added migration `2026_08_04_000003_create_reviews_and_abandoned_carts_tables.php` and ran `php artisan migrate --force`. |
| 4 | High | `/dashboard/restaurant` threw `Unknown column 'area_id'` in `orders`. | Added migration `2026_08_04_000002_add_missing_columns_to_orders_and_areas_tables.php` (`orders.area_id`, `orders.order_delivery_time`, `areas.latitude`, `areas.longitude`). |
| 5 | Medium | **Add Product** (`/Product/create`) failed validation with *"The veg nonveg field is required."* | Added `veg_nonveg` select (`Non-Veg` / `Veg`) to `product/create.blade.php` and `product/edit.blade.php`, and `required` on `image` in `create.blade.php`. |

---

## 3. Route & Endpoint Test Results (All Passed After Fixes)

### Public Storefront & Auth Routes
| Route | HTTP Status |
| :--- | :--- |
| `/` | 200 |
| `/menu` | 200 |
| `/about` | 200 |
| `/contact` | 200 |
| `/login` | 200 |
| `/Customer/login` | 200 |
| `/Customer/register` | 200 |
| `/cart/count?restaurant_id=...` | 200 |
| `/cart/details?restaurant_id=...` | 200 |

### Restaurant Admin & Reporting Routes
| Route | HTTP Status |
| :--- | :--- |
| `/dashboard/restaurant` | 200 |
| `/orders` | 200 |
| `/orders/pos` | 200 |
| `/get-products` | 200 |
| `/Categories` | 200 |
| `/Subcategory` | 200 |
| `/Product` | 200 |
| `/Product/create` | 200 |
| `/revenue` | 200 |
| `/revenue/data` | 200 |
| `/orders/report` | 200 |
| `/orders/restaurent` | 200 |
| `/top-selling-products` | 200 |
| `/orders/Area` | 200 |
| `/branches` | 200 |
| `/cities` | 200 |
| `/areas` | 200 |
| `/delivery-areas` | 200 |
| `/integrations` | 200 |
| `/reviews` | 200 |
| `/abandoned_carts` | 200 |
| `/profile` | 200 |

---

## 4. Remaining Operational Notes
1. **Product Images on Localhost:** The seeded DB uses the 10 category `.webp` images from `design-templates`. Importing the production `.sql` dump will automatically map all 90 live dishes to their real `.jpg` files in `public/restaurant_images/product/`.
2. **Working Hours Gate (`CartController::addToCart`):** Online ordering enforces `19:00:00 – 02:00:00` (`Asia/Karachi`); testing Add to Cart outside those hours returns `status: time_error` as designed.
3. **`Product` Model Mass Assignment:** `App\Models\Product` has no `$fillable` array; controllers assign attributes directly, which works, so avoid `Product::create([...])` in custom scripts.
4. **Deployment Cleanup:** Remove `composer.phar` and `design-templates/` before deploying to production if not needed on the server.
