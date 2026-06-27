# Xclusive Couture — Custom PHP + MySQL E‑Commerce

A complete, custom-built fashion e‑commerce website (storefront **and** admin backend) inspired by the *Xclusive Couture* Shopify theme — rebuilt from scratch in plain **PHP + MySQL** with **no framework and no Composer dependencies**, so it runs on any **Hostinger shared hosting** plan (the WordPress/Premium/Business plans all include PHP + MySQL). **No VPS required.**

All icons are **3D icons** (in the spirit of [3dicons.co](https://3dicons.co)) — never flat icons. The UI/UX and motion design follow modern, accessible patterns.

---

## ✨ Features

### Storefront
- Animated hero, marquee, curated collections, featured & new arrivals
- Shop / collection pages with category filters and sorting
- Product detail pages: image gallery, size/colour options, quantity, related products
- Slide-out cart drawer + full cart page (session based)
- Checkout with order placement, stock decrement, and order confirmation
- Customer accounts: register, login, dashboard, order history
- Search, newsletter signup, contact form, About / Shipping / Privacy pages
- Smooth scroll reveals, magnetic custom cursor, scroll-progress bar
- Fully responsive (375 / 768 / 1024 / 1440px) and accessibility-minded
  (visible focus rings, `prefers-reduced-motion`, touch-safe interactions)

### Admin backend (`/admin`)
- Secure admin login (bcrypt password hashing)
- Dashboard with revenue, orders, product & customer stats + low‑stock watch
- Products: full create / edit / delete with variants, images, flags
- Categories: add / delete with product counts
- Orders: list, detail view, status updates (pending → delivered)
- Customers: list with lifetime value
- Store settings: contact details, homepage hero, announcement bar

---

## 🧰 Tech

- **PHP 8+** (works on 8.1–8.4), PDO + prepared statements
- **MySQL / MariaDB** (utf8mb4)
- Lightweight custom MVC (router, controllers, models, views) — no Composer
- Vanilla CSS + JS (no build step). Fonts via Google Fonts CDN.

---

## 🚀 Deploy to Hostinger (shared hosting, step by step)

### 1. Create the database (hPanel → Databases → MySQL Databases)
- Create a new database, a database user, and assign the user to it.
- Note the **database name, username, and password**.

### 2. Import the schema
- Open **phpMyAdmin** for that database.
- Go to **Import** → choose `database/schema.sql` → **Go**.
- This creates all tables and seeds demo products, an admin, and a demo customer.

### 3. Upload the site files
- In **hPanel → File Manager**, open `public_html`.
- Upload **everything in this project** *except* these dev-only folders:
  `.kiro/`, `design-system/`, `README.md` (optional), and `database/` (after importing).
- The folders you DO upload: `app/`, `assets/`, `config/`, `index.php`, `.htaccess`.

> The included `.htaccess` routes all requests through `index.php` (clean URLs) and
> blocks direct access to `app/` and `config/`. Hostinger has `mod_rewrite` enabled by default.

### 4. Configure
- Edit `config/config.php` and set your database credentials:
  ```php
  define('DB_NAME', 'your_db_name');
  define('DB_USER', 'your_db_user');
  define('DB_PASS', 'your_db_password');
  ```
- Set `define('APP_DEBUG', false);` for the live site.

### 5. Done — visit your site
- Storefront: `https://yourdomain.com/`
- Admin: `https://yourdomain.com/admin`

### Demo logins (change immediately on a live site)
| Area | Email | Password |
|------|-------|----------|
| Admin | `admin@xclusive.test` | `admin123` |
| Customer | `jane@example.com` | `password` |

---

## 🎨 3D Icons

Icons render as **dimensional 3D-style SVGs** out of the box (gradient tile + gloss
highlight + soft shadow) — no external requests, nothing to download, and never flat.

To use the **official [3dicons.co](https://3dicons.co) PNG pack** instead (CC0 license):
1. Download the *dynamic-clay* (or *dynamic-color*) pack from 3dicons.co.
2. Drop the PNGs into `assets/icons/` using the icon names the app references
   (e.g. `shopping-bag.png`, `user.png`, `heart.png`, …).
3. In `config/config.php` set:
   ```php
   define('ICON_SOURCE', 'pack');
   ```
   The filenames are drop-in compatible, so the whole site switches to the real pack.

---

## ⚙️ Store configuration (`config/config.php`)

| Constant | Purpose |
|----------|---------|
| `BASE_URL` | Leave `''` to auto-detect; set if installed in a sub-folder |
| `CURRENCY_SIGN` | Currency symbol shown in prices |
| `FREE_SHIPPING_THRESHOLD` | Order total for free shipping |
| `FLAT_SHIPPING_RATE` | Shipping cost below the threshold |
| `TAX_RATE` | e.g. `0.08` for 8% (0 = no tax) |
| `ICON_SOURCE` | `'svg'` (built-in 3D icons) or `'pack'` (3dicons.co PNGs) |

---

## 📁 Project structure

```
public_html/
├── index.php             # front controller
├── .htaccess             # clean URLs + security
├── config/config.php     # all settings (DB, store, icons)
├── app/
│   ├── core/             # Database, Router, Controller, helpers, icon engine
│   ├── controllers/      # storefront + Admin/ controllers
│   ├── models/           # Product, Category, Order, User, Cart, Setting
│   └── views/            # layouts, partials, storefront + admin pages
├── assets/
│   ├── css/ (app.css, admin.css)
│   ├── js/  (app.js)
│   └── icons/            # (optional) drop 3dicons.co PNGs here
└── database/schema.sql   # import this once
```

---

## 💳 Payments

Checkout records orders with **Cash/Card on Delivery** by default. To accept online
card payments, integrate a gateway (Stripe / PayPal) in `CheckoutController::place()`.

---

## 🛠️ Design tooling

This repo was designed with the help of two open-source (MIT/CC0) design skills,
installed in the workspace under `.kiro/` (not part of the deployable site):
- [`ui-ux-pro-max`](https://github.com/nextlevelbuilder/ui-ux-pro-max-skill) — design-system reasoning (`design-system/` output)
- [`claudedesignskills`](https://github.com/freshtechbro/claudedesignskills) — modern web design patterns
