# Nudji Daily (`@nudjidaily`) — Multi-Page Website (Laravel 11)

Frontend-only multi-page marketing website (no database, no admin panel) for **Nudji Daily**, an oatmeal-based meal replacement brand designed to mix or shake smoothly with cold or room-temperature water — no hot water needed.

## Tech Stack
- **Laravel 11** (Blade Layouts & Reusable Components)
- **Tailwind CSS** via **Vite** (custom Nudji terracotta, apricot gold, oat cream & roasted espresso palette)
- **Alpine.js** (sticky blur navbar, mobile drawer, global search modal, saved bag list, product & article filters, gallery thumbnails, detail tabs, FAQ accordion, WhatsApp contact form)
- **Swiper.js** (centered flavor carousel with `scale(1)` active slide & `scale(0.85)` inactive slides)

## Run Locally
```bash
composer install
npm install
npm run build
php artisan serve
```

## Content & Customization
- **Brand, Shopee URL, Contact, Navigation**: `config/nudji.php`
- **Products, Flavors, Bundles, Nutrition & Comparison**: `config/nudji_content/products.php`
- **Resources Articles**: `config/nudji_content/articles.php`
- **Customer Reviews (Placeholder)**: `config/nudji_content/reviews.php`
- **FAQs**: `config/nudji_content/faqs.php`
- **Page Copy (Home, About, How It Works, Lifestyle, Contact, Legal)**: `config/nudji_content/pages.php`
- **Images**: drop/replace photos in `public/images/` (see `public/images/README.txt`).
- **Colors & Design Tokens**: edit CSS variables in `resources/css/app.css` and `tailwind.config.js`, then run `npm run build`.
