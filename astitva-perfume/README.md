# Astitva Perfumes — Haute Parfumerie & Artisanal Attars

An ultra-luxurious, production-grade e-commerce web application engineered for the niche luxury fragrance brand **"Astitva Perfumes"** (*The Essence of Existence*).

Built purely in **PHP 8.2+**, **HTML5**, **CSS3**, and **Modern Vanilla JavaScript**, featuring complete REST APIs, multi-gateway payment authentication, interactive Google Maps boutique locator, olfactory pyramid visualization, and an executive administration portal.

---

## 🌟 Visual Showcase & Brand Aesthetics

- **Color Palette**: Deep Obsidian & Onyx (`#090a0c`), Warm Champagne Gold (`#d4af37`, `#f5e7a9`), Velvet Surface (`#121318`).
- **Typography**: Google Fonts *Cormorant Garamond* (Editorial Serif) paired with *Montserrat* (Geometric Sans).
- **Glassmorphism**: Translucent sticky header with golden crest, frosted modal backdrops, and subtle golden glow shadows.

---

## 🚀 Key Architectural Features

### 1. Unified Payment Gateways & Payment Authentication
All transactions are cryptographically verified through `services/PaymentGateway.php` and `api/payment_verify.php`:
- **Razorpay**:
  - Live order creation (`api/checkout.php`)
  - Cryptographic HMAC-SHA256 signature verification:
    ```php
    hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, RAZORPAY_KEY_SECRET);
    ```
  - Interactive modal simulator with live signature authentication.
- **Stripe**:
  - Stripe 3D Secure card processing simulation with intent ID generation (`pi_...`) and client secret verification.
- **Instant UPI & Dynamic QR Code**:
  - Automatically generates dynamic UPI deep link (`upi://pay?pa=...&am=...&cu=INR&tn=...`)
  - Generates high-res QR code for Google Pay, PhonePe, Paytm, CRED & BHIM
  - Live 12-digit Banking UTR reference verification.
- **PayPal Express**:
  - Sandbox client verification with token handshake.
- **White-Glove Cash on Delivery (COD)**:
  - Dispatched in tamper-proof gold wax-sealed flacon packaging.

---

### 2. Complete REST API Suite
- `GET /api/products.php` — Filter by category, gender, scent family, price range, search query, or sorting (bestseller, price asc/desc, rating).
- `GET /api/product_detail.php?id={id}` — Detailed flacon data, top/heart/base notes breakdown, longevity, sillage, bottle sizes, and verified reviews.
- `GET, POST /api/cart.php` — Add flacons, update quantities, remove items, clear bag, and apply promotional vouchers (`ASTITVA10`, `ROYAL20`).
- `GET, POST /api/auth.php` — Patron login, registration with password hashing (`password_hash`), session management, and profile address update.
- `POST /api/checkout.php` — Order generation, stock deduction, address validation, and gateway order initialization.
- `POST /api/payment_verify.php` — Authenticates gateway signatures, updates order status to 'confirmed', and clears the shopping bag.
- `GET /api/orders.php` — Order history and single order tracking.
- `GET, POST /api/reviews.php` — Submit verified customer impressions with star ratings.
- `POST /api/contact.php` — Concierge appointments and boutique consultation bookings.

---

### 3. Interactive Google Maps Flagship Boutique Locator
- Integrated on both the **Homepage (`index.php#boutique-map`)** and **Concierge Page (`contact.php#boutique`)**:
  - **Embedded Google Maps iframe**: High-resolution interactive satellite and street map.
  - **Flagship Address**: `Astitva Perfume & Attar Collection, Sinnar, Maharashtra, India`
  - **Location**: Sinnar, Maharashtra, with a direct Google Maps link for directions.
  - **Hours**: Mon - Sat: 10:30 AM - 9:00 PM | Sun: 11:00 AM - 7:00 PM.
  - **Direct Google Maps Navigation Link**: Instant one-click link to launch turn-by-turn directions on mobile or desktop.

---

### 4. Interactive Olfactory Experience
- **Interactive Fragrance Matcher Quiz (`quiz.php`)**:
  - 3-step intuitive quiz analyzing the client's mood, desired projection, and raw ingredient preferences.
  - Calculates scent compatibility scores and reveals their matching Astitva signature flacon with direct checkout.
- **Olfactory Architecture Display (`product.php`)**:
  - Visual pyramid showing Head Notes (0-30 min), Heart Notes (30 min-4h), and Base Resonance (4-16h+).
  - Longevity & Sillage intensity meters.
  - Dynamic size selector (50ml, 100ml, 10ml Discovery Atomizer) with live price adjustment.
- **Slide-Out Cart Drawer (`assets/js/main.js`)**:
  - Available across all pages without full page reload.
  - Live progress bar towards **Complimentary Royal Express Delivery**.

---

### 5. Official Tax Invoice & Real-Time Flacon Tracking (`order-success.php`)
- **Printable Tax Invoice**:
  - Professional luxury typography, GSTIN compliance, itemized flacon table, order valuation breakdown.
  - Print-ready with CSS `@media print` styling for PDF download or physical printing.
- **Flacon Preparation Tracker**:
  - Visual 4-stage tracking timeline: *Payment Authenticated → Batch Polishing & Inspection → Wax-Sealing → Express Courier Dispatch*.

---

### 6. Executive Salon Administration Portal (`/admin`)
- Accessible at `http://localhost:8000/admin`
- **Dashboard (`admin/index.php`)**: Real-time sales revenue, order counters, flacon counts, and inline order status updates (`placed` → `confirmed` → `blending` → `dispatched` → `delivered`).
- **Flacon Catalog (`admin/products.php`)**: Add new perfume formulations with top/heart/base notes, set prices, reserve stocks, or archive products.
- **Order Registry (`admin/orders.php`)**: Filter by status and view customer notes.
- **Patron Directory (`admin/customers.php`)**: View registered clients and lifetime valuation.

---

## 🔑 Default Credentials & Test Vouchers

| Role | Email | Password |
|---|---|---|
| **Admin Concierge** | `admin@astitvaperfumes.com` | `Admin@12345` |
| **Test Customer** | `customer@example.com` | `Customer@123` |

### Promotional Privilege Vouchers
- `ASTITVA10` — **10% Off** your order (Min. spend ₹1,500)
- `ROYAL20` — **20% Off** your order (Min. spend ₹4,000)
- `WELCOME500` — **Flat ₹500 Off** (Min. spend ₹3,000)

---

## ⚡ How to Run the Website

### Option 1: Double-Click Launcher (Windows)
Double-click `run_server.bat` in the project directory. It automatically locates the XAMPP PHP executable and launches the site at `http://localhost:8000`.

### Option 2: Command Line
Open PowerShell or Command Prompt in `C:\Users\chokh\.gemini\antigravity\scratch\astitva-perfume`:
```bash
"C:\xampp\php\php.exe" -S localhost:8000
```
Then visit:
- **Storefront**: [http://localhost:8000](http://localhost:8000)
- **Admin Portal**: [http://localhost:8000/admin](http://localhost:8000/admin)

---

## 🗄 Database Configuration
- **Default Database**: Zero-configuration SQLite (`database/astitva.sqlite`) with auto-migration and automatic catalog seeding on first run.
- **MySQL Support**: For production deployment on MySQL/MariaDB (e.g. phpMyAdmin / cPanel), a complete SQL schema is provided in `database/schema.sql`.
