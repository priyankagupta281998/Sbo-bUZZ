# SBO Buzz — Premium Agency Website Redesign

Visual redesign of [sbobuzz.com](https://sbobuzz.com/) as a premium digital agency experience.  
**Brand, content, URLs, forms, and WordPress/Elementor stack are preserved.**

## Brand system (unchanged)

| Token | Value |
|--------|--------|
| Primary | `#4B2976` |
| Nav gradient | `#7e48ba` → `#250f3d` |
| Accent | `#61CE70` / `#93BB35` |
| Text | `#000000` / `#54595F` |
| Headings | `helvetica-neue-medium` |
| Body | `Helvetica_Light_Normal` |

## What’s in this repo

```
wp-content/themes/sbobuzz-child/   ← Deploy this child theme to WordPress
  header.php                       Premium sticky header
  footer.php                       Multi-column agency footer
  functions.php                    Asset enqueue + theme setup
  css/style.css                    Base brand styles + fonts
  css/premium-redesign.css         Full premium presentation layer
  js/premium.js                    Sticky header, mobile nav, reveals
  fonts/  images/                  Existing brand assets

preview/                           ← Open in a browser to review the redesign
  index.html                       Homepage preview
  what-we-do.html
  contact.html
  css/preview.css
  js/preview.js
```

## Review the redesign locally

Open `preview/index.html` in your browser (no server required).  
Images and video load from the live site.

## Deploy to WordPress

1. Back up the current `sbobuzz-child` theme on the server.
2. Upload / replace:
   `wp-content/themes/sbobuzz-child/`
3. Keep the parent theme `sbobuzz` installed and active child theme as **sbobuzz Child**.
4. Clear any page/CDN cache (Cloudflare, GoDaddy, etc.).
5. Spot-check: Home, What We Do, service pages, Blog, Contact form, mobile nav.

### What the child theme changes

- Sticky premium header with refined spacing and CTA
- Multi-column footer (logo, explore, services, contact)
- Homepage section spacing, typography hierarchy, image frames, trust badges
- Contact Form 7 styling (fields/behavior unchanged)
- Blog single/archive reading layout
- Subtle scroll reveals (respects `prefers-reduced-motion`)
- Responsive nav and layouts

### What is intentionally NOT changed

- Logo, brand colors, font families  
- Page content, headings, service copy, testimonials/awards that exist  
- Permalinks / SEO (Yoast) metadata  
- Elementor page data, CF7 forms, Calendly, Google Partner badge  
- Parent theme PHP (overrides only via child `header.php` / `footer.php`)

## Optional Elementor polish

After deploying CSS, you can further refine layouts in Elementor (asymmetric service grids, featured blog cards) without changing copy. The `preview/` HTML shows the target editorial composition.

## Stack

- WordPress + Underscores parent (`sbobuzz`)
- Child theme (`sbobuzz-child`)
- Elementor
- Contact Form 7
- Yoast SEO
