# NSS Laptop Parts — WordPress Child Theme

Miniture child theme for https://www.nsslaptopparts.in/.

## Requirements

- WordPress 6.x
- Miniture parent theme, installed in `wp-content/themes/miniture`
- WooCommerce for catalogue and product features
- Rank Math SEO for metadata, canonical URLs, robots directives, and sitemaps
- Elementor / Kitify for the existing page layouts

## Features

- Safe product resolution before the WooCommerce loop, including SEO callbacks in `wp_head`.
- Business schema using the phone, email, New Delhi address, hours, and existing logo verified on the live contact page and header.
- Service schema on repair listings; WooCommerce / Rank Math owns physical Product schema to avoid duplicates. Visible repair FAQs and FAQ JSON-LD share one source.
- Repair enquiry links and visible FAQs in a Miniture-compatible product tab, with the product name passed to the contact page.
- Rank Math social image filters and removal of the duplicate Novaworks demo social block when Rank Math is active.
- Published base product checks before canonicalizing and noindexing repair-cost variants. Unique listings stay indexable.
- Homepage corrections for imported demo copy, the main H1, and invalid category card links. These apply at render time without overwriting Elementor data. Category links resolve existing terms, with product search as a fallback.
- The existing Kitify shop/category title is promoted to an H1. Child styles load after Miniture's main stylesheet. WooCommerce controls its own script execution order.

## Homepage

`inc/home-page.php`, `templates/home.php` and `css/home.css` replace the Elementor homepage at render time. Products, prices, repair rates, service centres and FAQs are read live and cached for 1 hour (cleared when a product, its stock or a category changes). Title, description and schema stay in `inc/home-seo.php`. `inc/white-photos.php` makes copies of the grey-background product photos on white (`uploads/nss-white/`, needs PHP GD); the originals are not changed. Add `?nss_classic=1` to see the old layout.

## Model check

`inc/model-check.php`, `js/model-check.js` and `css/model-check.css` compare the laptop model a customer types with the models a product is listed for. It drives the search suggestions, the results page, "Does it fit your laptop?" on part pages, the labels on product cards and the "Your laptop" bar (kept in the customer's browser only). `/wp-json/nss/v1/parts?q=HP 15s` returns the same answers.

A part is called "Listed for your model" only when its listing names that model. Near matches and parts with something to confirm say "Confirm before you order", and everything else goes to WhatsApp. Set the models in "Fits laptop models" on the product in WooCommerce; while that box is empty, the list in `nss_mc_models()` is used. Products in `nss_mf_excluded_ids()` never get a match.

## Stock app

`/stock/` (`inc/stock-app.php`, `templates/stock-app.php`, `js/stock-app.js`, `css/stock-app.css`) is a phone-first page where the shop manager finds a part, changes its count, stock or price, and adds new parts. It saves WooCommerce products directly, so the shop, the model check and the Google feed follow. Repair-cost listings are not shown.

- The Orders tab lists website orders with parts, payment, address and phone. It is read only; an order's status is changed in WooCommerce.
- Access: admins, shop managers and the "Stock manager" role, which the theme creates. A stock manager can use `/stock/` only, not wp-admin, and sees customers' names, phones and addresses there. Add one in Users > Add New.
- A part without a count is only "in stock" or "out of stock". Entering a number turns on WooCommerce stock management for it, and orders then lower the count.
- Renaming a part here switches off its title correction in `nss_pd_feed_titles()`. The IDs are in the `nss_stock_rewritten` option.
- The last 20 changes of a part are kept in `_nss_stock_log`.
- A part can have up to 8 photos (`NSS_STOCK_PHOTOS`). The first is the main photo, the others are the WooCommerce gallery. Removed photos stay in the media library.
- "Remove this part" moves the product to the WordPress Trash (`_nss_stock_removed` keeps who, when and the old status). The "Removed" filter brings it back as it was. WordPress deletes it for good after `EMPTY_TRASH_DAYS` (30). The app never deletes anything itself.

## Category, repair and city pages

- `inc/category-copy.php`: title, description, H1, intro, guide and FAQs for each sub-category, plus the rules that decide which refurbished laptops each brand, price, processor, RAM and SSD group lists. Values saved in WordPress (Rank Math title/description, "NSS on-page SEO" panel) win.
- `inc/repair-types.php`: repair prices by problem (`/laptop-hinge/`, `/laptop-screen/` and 12 more), read live from the repair listings.
- `inc/city-pages.php`: the four city pages and `/laptop-repair-service/`. Addresses and timings come from `inc/service-centres.php`. Titles and descriptions of these pages are set here, not in Rank Math.
- `inc/seo-fixes.php`: brand categories (`/hp/`, `/dell/` ...) redirect to the brand repair-cost pages, and old duplicate landing pages to the page that replaced them.

Add `?nss_classic=1` to a city or repair page to see the old layout.

## Google Merchant Center feed

`inc/merchant-feed.php` serves a Google Shopping XML feed at
`https://www.nsslaptopparts.in/google-merchant-feed.xml`. Add it in Merchant Center as a product source with "Enter a link to your file". Repair-cost listings are served separately at `https://www.nsslaptopparts.in/google-merchant-feed-repairs.xml` (custom_label_0 `repair-service`), so they can be removed from Merchant Center as one source if Google disapproves them as services. Unpriced products and products without an image are left out of both. It is built live from WooCommerce. A 1-hour cache in `uploads/nss-feeds/` is cleared whenever a product is added, edited, trashed or its stock changes. Shipping and returns are set in Merchant Center.

## GA4 conversion tracking

`inc/ga4-tracking.php` and `js/nss-ga4.js` load the GA4 tag (G-6PQ9KJQV75) and send `generate_lead` (enquiry form saved), `whatsapp_click`, `call_click` and `purchase` (order received page, once per order). Customer details go only in Google's `user_data` field as SHA-256 hashes, never in event parameters. They are attached when the visitor has sent a form, placed an order or is signed in, and GA4 uses them only when "User-provided data collection" is on in the property. Logged-in shop staff are not tracked. Do not add a second GA4 tag through a plugin, or events will be counted twice.

## Deploy

Push to `main` to deploy. `.github/workflows/deploy.yml` runs the PHP checks, uploads the theme over FTP (secrets FTP_SERVER, FTP_USER, FTP_PASSWORD) and checks the live version and the Merchant feed. It can also be run by hand from the Actions tab.

The active live child theme directory verified on 6 November 2026 is:

`public_html/wp-content/themes/miniture-child`


## Product page

`inc/product-view.php`, `templates/product.php` and `css/product.css` print the whole page of a simple product: photos, name, price, buttons, facts, fit check, description, then the blocks from `inc/product-page.php`. Other product types and `?nss_classic=1` use the parent theme's Elementor template.

## Page weight

`inc/speed.php` gives the theme's own templates a plain page frame and `css/base.css` (13 KB) in place of the parent stylesheet (970 KB), and removes styles and scripts the finished page does not use. Form files stay where a form is on the page, and a script stays when another one needs it. Cart, checkout, account and text pages keep every file but show before the full stylesheet arrives. `?nss_full=1` switches this off for one view. With `NSS_SPEED_LIVE` set to false only pages opened with `?nss_new=1` use it. The Outfit font (OFL) is served from `assets/fonts/`.

White copies of product photos, with a 400 pixel WebP for phones, are made in the background by the `nss_white_run` event in `inc/white-photos.php`.

Keep the parent Miniture theme installed. The repository contains only the child theme.
After deployment, clear Hostinger / WordPress caches if the old version persists.

## Checks

With PHP 8 available:

```sh
php tests/theme-regression.php
php tests/merchant-feed.php
php tests/policy-pages.php
php tests/ga4-tracking.php
php tests/landing-pages.php
php tests/home-page.php
php tests/model-check.php
php tests/speed.php
```

The standalone checks exercise product callbacks before the loop, missing products, canonical/robots behavior, FAQ parity, homepage corrections, and social metadata cleanup. They do not replace live WordPress, Elementor, or checkout testing.

## Site content and business details

`inc/helpers.php` centralizes the live logo fallback and repair FAQ copy. `inc/schema.php` contains the verified business details. Keep these aligned with the Contact Us page when details change.

Shipping rates and return fees are deliberately not invented in structured data. The return policy links to the published policy. Confirm warranty, pickup coverage, and service timings with the business before adding guarantees to theme copy.

