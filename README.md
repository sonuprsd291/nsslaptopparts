# NSS Laptop Parts — WordPress Child Theme

Child theme of **Astra** for nsslaptopparts.in.

## Requirements
- WordPress 6.x
- WooCommerce 8.x+
- Astra theme (parent) — install free from wp-admin → Themes
- Rank Math SEO plugin

## What this theme does

### Schema (inc/schema.php)
- **WebSite + Organization + LocalBusiness** on homepage
- **Product schema** (with ShippingDetails, ReturnPolicy, AggregateRating) on genuine parts pages
- **Service schema** on cost/replacement-cost/repair-cost pages
- **FAQPage schema** auto-generated on all cost pages
- **BreadcrumbList** on all pages

### SEO (inc/seo.php)
- Removes Miniture furniture og:image contamination
- Fixes og:type (website/product per page type)
- Strips raw HTML tags from category meta descriptions
- Noindexes -replacement-cost and -repair-cost variants (canonicalises to -cost)
- Excludes elementor_library from XML sitemap
- Injects H1 on shop and category archive pages

### UX (functions.php)
- Trust badges on all product pages (context-aware: parts vs service)
- Booking CTA box on cost pages
- FAQ accordion (visible HTML) on cost pages
- Body class `nss-cost-page` / `nss-parts-page` for CSS targeting

## Deploy
Hostinger Git: push to `main` branch → auto-deploys to  
`public_html/wp-content/themes/nss-laptop-parts-theme`

Then: wp-admin → Appearance → Themes → Activate **NSS Laptop Parts**

## TODO after activation
- [ ] Upload `assets/images/nss-logo.png` (400×100px)
- [ ] Upload `assets/images/nss-og.jpg` (1200×630px)
- [ ] Update phone number in `inc/schema.php` line ~47
- [ ] Update address in `inc/schema.php` line ~52
- [ ] Set Rank Math → Titles & Meta → Homepage → custom title + description
- [ ] Set Rank Math → General → Social → default OG image to nss-og.jpg
