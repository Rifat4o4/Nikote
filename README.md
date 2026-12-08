# নিকটে (Nikote) – Online Parking Management System

<p align="center">
  <img src="public/images/brand/nikote-hero.jpg" alt="Nikote Brand Artwork" width="850" style="border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.4);" />
</p>

<p align="center">
  <strong>বাংলা:</strong> "গন্তব্যের নিকটে, গাড়ির নিশ্চিন্ত ঠাঁই"<br>
  <strong>English:</strong> "Parking, right near where you're going."
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11%20%2F%2013-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Livewire-3%20%2F%204-FB70A9?style=for-the-badge&logo=livewire&logoColor=white" alt="Livewire">
  <img src="https://img.shields.io/badge/TailwindCSS-v4.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Maps-Google%20Routes%20v2%20%2B%20Leaflet-19D3C5?style=for-the-badge" alt="Maps">
  <img src="https://img.shields.io/badge/Payments-SSLCommerz%20|%20bKash%20|%20Nagad-F59E2B?style=for-the-badge" alt="Payments">
</p>

---

## 📌 1. Project Overview

**নিকটে (Nikote)** connects drivers across Dhaka, Bangladesh with verified, unused private parking spaces in residential apartments, private garages, and commercial houses. 

When a driver commutes from outside or across Dhaka for work, medical care, or shopping, finding secure parking within 500 meters or 1 km is a major challenge. Nikote empowers drivers to:
- Pinpoint their destination with **500 m / 1 km / custom radius** radar search.
- Place a **10-minute hold** with database row locking (`lockForUpdate`) preventing double bookings.
- Pay online via **bKash, Nagad, SSLCommerz (Cards/Internet Banking)**, or instant **Mock Gateway**.
- Unlock host contact details & gate access pass code upon payment.
- Navigate with turn-by-turn driving polyline and live ETA via **Google Routes API v2** (with an automatic **Leaflet + OpenStreetMap** fallback).
- Review completed bookings and file disputes with resolution tracking.

---

## 🎨 2. Brand Identity & Visual Aesthetics

Nikote's interface is crafted directly from the official Figma artwork and brand guidelines:
- **Navy Night (`#07162c` / `#0B2545`)**: Rich dark navy background with subtle grid overlay.
- **Teal Radar Glow (`#19D3C5`)**: Active radar rings, proximity markers, and success states.
- **Electric Blue (`#1E90FF`)**: Directional navigation polylines and primary badges.
- **Amber Gold (`#F59E2B`)**: High-contrast action CTA buttons (`Pay BDT 320`, `Reserve`).
- **Typography**: Dual bilingual typography supporting **Hind Siliguri** (Bangla) and **Plus Jakarta Sans** (English).
- **Responsive Layout**: Fluid desktop split-screen view + native-app mobile experience with frosted glass bottom navigation.

---

## 🚀 3. Quick Start & Installation

### Prerequisites
- **PHP**: 8.2 or 8.3 with extensions `bcmath`, `curl`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql` (or `pdo_sqlite`), `zip`.
- **Composer**: 2.x
- **Node.js**: 18+ and `npm`
- **Database**: MySQL 8.0+ or SQLite 3

### 1. Clone & Install Dependencies
```bash
git clone https://github.com/your-username/nikote.git
cd nikote

# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 2. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Migration & Seeders
Nikote comes with realistic Dhaka seeders (Gulshan, Banani, Dhanmondi, Uttara, Motijheel, Mirpur, Mohakhali) including 16 demo users, 30 approved spaces, 40 bookings, reviews, and payment records:
```bash
# Run migrations and seed test database
php artisan migrate --seed

# Symlink public storage for uploaded parking photos and NID documents
php artisan storage:link
```

### 4. Build Frontend Assets
```bash
npm run build
# OR for hot module replacement during development:
npm run dev
```

### 5. Launch the Web Server
```bash
php artisan serve
```
Open **[http://localhost:8000](http://localhost:8000)** in your browser.

---

## 🔑 4. Demo Login Credentials

The seeder creates pre-configured accounts for all three user roles:

| Role | Email | Password | Access Level |
| :--- | :--- | :--- | :--- |
| **System Admin** | `admin@nikote.com` | `Demo@1234` | Full Command Center at `/admin` (verifications, users, bookings, refunds, CSV exports) |
| **Space Owner** | `owner@nikote.com` | `Demo@1234` | Owner Portal at `/owner/dashboard` (manage spaces, weekly schedules, earnings, payouts) |
| **Car Driver** | `driver@nikote.com` | `Demo@1234` | Driver Hub at `/my-bookings` and `/search` (reserve slots, pay, navigate, review) |

*You can also register a fresh account anytime via `/register` selecting Driver or Space Owner.*

---

## 🗺️ 5. Maps Architecture & Google Cloud Platform Setup

Nikote features a resilient **MapProvider** abstraction (`app/Services/Maps/`). By default, it operates flawlessly using **Leaflet + OpenStreetMap + OSRM** with zero API keys required. When Google Cloud keys are provided, it unlocks Google's high-precision platform.

### Google Cloud APIs Checklist
To enable Google Maps Platform, enable the following APIs in your [Google Cloud Console](https://console.cloud.google.com/):
1. **Maps JavaScript API**: Map rendering with `AdvancedMarkerElement` and custom pin-with-P radar markers.
2. **Places API (New)**: Next-gen destination autocomplete (`/places:autocomplete`) biased to Dhaka, Bangladesh (`region: bd`).
3. **Routes API (v2)**: `computeRoutes` for turn-by-turn driving polylines and `computeRouteMatrix` for exact driving ETAs. Always sends the required `X-Goog-FieldMask` header.
4. **Geocoding API**: Reverse geocoding for owner pin placement and address resolution.
5. **Map ID**: Create a vector Map ID with Nikote dark navy cloud styling (`NIKOTE_DARK_NAVY_MAP`).

### Environment Variables
Configure your keys in `.env`:
```env
MAP_PROVIDER=google
GOOGLE_MAPS_BROWSER_KEY=AIzaSy...   # HTTP-referrer restricted to your domain
GOOGLE_MAPS_SERVER_KEY=AIzaSy...    # IP-restricted backend key (Routes & Geocoding)
GOOGLE_MAPS_MAP_ID=NIKOTE_DARK_NAVY_MAP
```

> **Automatic Fallback:** If Google API keys are absent, network restricted, or quota-exhausted, Nikote seamlessly falls back to OpenStreetMap tiles and client-side spherical calculations so user searches and navigation never crash.

---

## 💳 6. Payment Gateways & Unified Payment Engine

All payment drivers conform to `app/Services/Payments/PaymentGateway` and are orchestrated by `PaymentManager`:

```
               ┌───────────────────────┐
               │    PaymentManager     │
               └───────────┬───────────┘
         ┌─────────────────┼─────────────────┐
         ▼                 ▼                 ▼
 ┌──────────────┐   ┌──────────────┐   ┌──────────────┐   ┌──────────────┐
 │ BkashGateway │   │ NagadGateway │   │ Sslcommerz   │   │ MockGateway  │
 └──────────────┘   └──────────────┘   └──────────────┘   └──────────────┘
```

### 1. SSLCommerz Hosted Checkout
- **Flow**: Generates hosted checkout session with store credentials, redirects to secure payment page, validates IPN server-to-server with MD5 signature validation and `val_id` inquiry.
- **Config**:
  ```env
  SSLCZ_SANDBOX=true
  SSLCZ_STORE_ID=your_store_id
  SSLCZ_STORE_PASSWORD=your_store_pass
  ```

### 2. bKash Tokenized Checkout
- **Flow**: Two-legged OAuth (grant token with 24h caching), executes payment callback server-side, queries payment status, and handles single-click refund via `refundTransaction`.
- **Config**:
  ```env
  BKASH_MODE=sandbox
  BKASH_APP_KEY=your_app_key
  BKASH_APP_SECRET=your_app_secret
  BKASH_USERNAME=your_username
  BKASH_PASSWORD=your_password
  ```

### 3. Nagad Payment Gateway (PGW)
- **Flow**: RSA-encrypted sensitive data packet signed with merchant private key and verified with Nagad PG public key. Requires merchant IP whitelisting.
- **Config**:
  ```env
  NAGAD_MODE=sandbox
  NAGAD_MERCHANT_ID=your_merchant_id
  NAGAD_MERCHANT_NUMBER=017XXXXXXXX
  NAGAD_PG_PUBLIC_KEY="-----BEGIN PUBLIC KEY-----..."
  NAGAD_MERCHANT_PRIVATE_KEY="-----BEGIN RSA PRIVATE KEY-----..."
  ```

### 4. Mock Gateway (Local Development)
- Allows instant simulation of successful payments, cancelled checkouts, failed cards, and automatic refunds without external credentials.
- Enabled by default in `local` environment (`PAYMENT_MOCK_ENABLED=true`).

---

## ⏱️ 7. Reservation Lifecycle & Background Workers

Nikote enforces a strict **10-minute hold policy** on slot reservations:
1. When a driver clicks "Reserve", `BookingService::createHoldBooking()` acquires a row-level lock (`lockForUpdate`) on the space and sets `hold_expires_at = now()->addMinutes(10)`.
2. Competing drivers cannot reserve the space for overlapping intervals while the hold is active.
3. If payment succeeds within 10 minutes, status transitions to `CONFIRMED` and unlocks the pass code.
4. If a payment arrives after the 10-minute hold has expired, Nikote marks the booking `CANCELLED` and **automatically issues a full refund** through the original gateway's refund API.

### Starting Background Workers
To run the automated scheduler and queue worker in separate terminal windows:
```bash
# Process async notifications and payment reconciliations
php artisan queue:work

# Run the 1-minute scheduler (expires holds, activates bookings, reconciles refunds)
php artisan schedule:work
```

---

## 🧪 8. Automated Test Suite

Nikote includes a comprehensive suite of unit and feature tests covering core business invariants:

```bash
php artisan test
```

### Verified Test Matrix:
- `Tests\Feature\BookingOverlapTest`:
  - `test_driver_can_hold_slot_for_ten_minutes`
  - `test_second_driver_cannot_book_overlapping_slot_while_hold_is_active`
  - `test_driver_can_book_non_overlapping_slot`
  - `test_expired_hold_releases_slot_for_another_driver`
- `Tests\Feature\PaymentCallbackTest`:
  - `test_mock_gateway_successful_callback_confirms_booking`
  - `test_payment_callback_is_idempotent`
  - `test_late_callback_after_hold_expires_triggers_auto_refund`
- `Tests\Feature\SearchDistanceTest`:
  - `test_haversine_distance_calculation_and_radius_filtering` (Haversine formula in meters)
  - `test_search_api_filters_by_radius_and_price`
- `Tests\Feature\RoleAccessTest`:
  - `test_guest_is_redirected_to_login_for_protected_routes`
  - `test_driver_cannot_access_admin_or_owner_portal`
  - `test_owner_cannot_access_admin_portal`
  - `test_admin_has_full_access`
  - `test_user_registration_creates_driver_role`

---

## 🌐 9. REST API Reference

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api/v1/parkings/search` | Search approved parking spaces by `lat`, `lng`, `radius` (in meters), `vehicle_type`, `date`, `start`, `end`, and `max_price`. |
| `POST` | `/api/v1/payments/initiate` | Initiate payment for a booking with gateway selection (`bkash`, `nagad`, `sslcommerz`, `mock`). |
| `GET` | `/api/v1/bookings/{id}/payment-status` | Polling endpoint for live payment status resolution. |

---

## 🇧🇩 10. Localization (English & বাংলা)

Nikote features full bilingual support stored in `lang/en/messages.php` and `lang/bn/messages.php`. Users can toggle their preferred language from the navigation bar or via `/locale/en` and `/locale/bn`.

---

## 📄 License
This application is open-sourced software licensed under the [MIT license](LICENSE).
