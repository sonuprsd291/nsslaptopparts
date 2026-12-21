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

## Google Merchant Center feed

`inc/merchant-feed.php` serves a Google Shopping XML feed at
`https://www.nsslaptopparts.in/google-merchant-feed.xml`. Add it in Merchant Center as a product source with "Enter a link to your file". Repair-cost listings are served separately at `https://www.nsslaptopparts.in/google-merchant-feed-repairs.xml` (custom_label_0 `repair-service`), so they can be removed from Merchant Center as one source if Google disapproves them as services. Unpriced products and products without an image are left out of both. It is built live from WooCommerce. A 1-hour cache in `uploads/nss-feeds/` is cleared whenever a product is added, edited, trashed or its stock changes. Shipping and returns are set in Merchant Center.

## Deploy

Push to `main` to deploy. `.github/workflows/deploy.yml` runs the PHP checks, uploads the theme over FTP (secrets FTP_SERVER, FTP_USER, FTP_PASSWORD) and checks the live version and the Merchant feed. It can also be run by hand from the Actions tab.

The active live child theme directory verified on 6 November 2026 is:

`public_html/wp-content/themes/miniture-child`

Keep the parent Miniture theme installed. The repository contains only the child theme.
After deployment, clear Hostinger / WordPress caches if the old version persists.

## Checks

With PHP 8 available:

```sh
php tests/theme-regression.php
php tests/merchant-feed.php
php tests/policy-pages.php
```

The standalone checks exercise product callbacks before the loop, missing products, canonical/robots behavior, FAQ parity, homepage corrections, and social metadata cleanup. They do not replace live WordPress, Elementor, or checkout testing.

## Site content and business details

`inc/helpers.php` centralizes the live logo fallback and repair FAQ copy. `inc/schema.php` contains the verified business details. Keep these aligned with the Contact Us page when details change.

Shipping rates and return fees are deliberately not invented in structured data. The return policy links to the published policy. Confirm warranty, pickup coverage, and service timings with the business before adding guarantees to theme copy.

