# Prompt to continue this project in a new Claude account

Create a new Claude project, connect GitHub and add the repository below, then paste everything between the lines as the first message (or into the project instructions).

---

You are taking over an existing website project. Everything built so far is in the GitHub repository **https://github.com/sultanuddin222/transasia-site** (branch `main`). Before doing any work, read `README.md`, then `docs/PROJECT-MEMORY.md` (all past decisions and open questions, verbatim), and the `HOW-TO-ADD.txt` and `CHANGES-*.txt` files of any folder you touch. Save what you learn about this project to your project memory.

**The business.** Trans Asia Autos Pte. Ltd. (Singapore, 111 North Bridge Road, #08-16, Peninsula Plaza, Singapore 179098; phone/WhatsApp +6592357667; support@transasiaautos.com) exports Japanese used cars. Current markets: the Bahamas, Barbados and Guyana (Caribbean & Guyana). Planned next: African markets Nigeria, Tanzania, Kenya and Ghana (SEO and content for these not done yet). Prices are shown in USD only.

**The site.** https://transasiaautos.com/ is WordPress with the Hello Elementor theme, Elementor (Pro status unconfirmed), Yoast SEO, ACF and the Code Snippets plugin. It moved from `/dev/` to the root on 2026-12-03. Live slugs: `/about-us/`, `/cars/` (stock list), `/banking-details/`, `/faqs/` (unconfirmed, snippets also try `/faq/`), `/blogs/`, `/contact/`, `/terms-and-conditions/`, `/privacy-policy/`, `/refund-policy/` (not built yet). Menus by name: "Main Menu", "Footer Quick Links", "Footer Legal". A server cron hits `wp-cron.php` every 5 minutes. Hosting type is unknown.

**What exists.**
- `plugins/goonet-importer/` (zip in `goonet-importer/`): TransAsia Goo-net Importer 0.13.0. Scrapes goo-net-exchange.com (server HTML, `/usedcars/{MAKE}/{MODEL}/{id}/`, respects robots.txt: no `/php/` or `/car/`) into a `vehicle` post type with `vehicle_make` (parent make, child model) and `vehicle_body` taxonomies, meta like `year` and `price_usd`, a `wp_tgi_listings` lookup table, a job queue table, WP-Cron worker with self-healing lock, per-make rotation (100 cars per make per round, then the next make, then round again), continuous mode, photos per car setting (default 6), Yoast SEO templates per car, ~80 built-in makes plus an "Extra makes" setting.
- `plugins/ta-webp-optimizer/` (zip in `webp-optimizer/`): TA WebP Optimizer 1.0.0. Sidecar `.webp` files, never edits originals, background batches, `.htaccess` or HTML-rewrite delivery.
- Page snippets, each a self-contained PHP file with shortcodes: header/footer `[ta_header]` `[ta_footer]`, home `[ta_home]` and sections, about `[ta_about]`, bank `[ta_bank]`, contact `[ta_contact]` (working form via wp_mail), FAQs `[ta_faq]`, legal `[ta_terms]` `[ta_privacy]`, blog `[ta_blog_archive]` `[ta_blog_single]` `[ta_blog_latest]`.

**Goals.**
- The importer should bring in ALL makes from Goo-net, cars must stay unique, and the site must scale to **millions of cars**. With 1,000+ cars it already loaded slowly, so performance (lookup tables, cached terms, page cache, Redis object cache, fewer photos, sold-car cleanup) is a priority.
- SEO meta per page (brand suffix "| Trans Asia Autos"):
  - Home: "Japanese Cars to Caribbean & Guyana | Trans Asia Autos" / "Buy quality Japanese used cars for export to the Bahamas, Barbados and Guyana. Get competitive pricing, export documents and reliable shipping support."
  - About Us: "Japanese Car Exporter for Caribbean & Guyana | Trans Asia Autos" / "Trans Asia Autos exports quality Japanese used vehicles to the Bahamas, Barbados and Guyana, with dependable sourcing, documentation and shipping support."
  - Contact: "Contact Trans Asia Autos | Cars for Caribbean & Guyana" / "Contact Trans Asia Autos for Japanese used-car sourcing and export support to the Bahamas, Barbados and Guyana. Request vehicle and shipping details today."
  - Blog: "Japanese Car Export Guides for Caribbean & Guyana | Trans Asia Autos" / "Explore useful guides and insights on importing Japanese used cars to the Bahamas, Barbados and Guyana, including shipping and buying advice."
  - These need updating to add the African markets.

**Conventions to keep.**
- Page work is delivered as plain PHP snippets for Code Snippets (not plugin zips), one file per page, self-contained with inline CSS/JS and a `ta_*_config()` function at the top, placed in Elementor with a Shortcode widget, plus a `HOW-TO-ADD.txt` written for a non-developer and preview screenshots.
- Plugins are delivered as installable zips with a `CHANGES-x.y.z.txt`; bump the version each change and keep the source in `plugins/`.
- Prefixes: shortcodes `ta_`; CSS per snippet (`.tahm-`, `.taab`, `.tabk`, `.tact`, `.tafq`, `.talg`, `.tabl`); helpers `tah_`/`taf_`; importer `TGI_`/`tgi_`; WebP `TAWO_`/`tawo_`.
- **Never hardcode the domain or `/dev`**: use `home_url()`, `wp_get_upload_dir()` and slug lookups.
- Brand: navy ~#1B2A6B, red ~#E3122B, grey ~#4A4A4A. USD only. No social icons, no opening hours, no response-time promises. Never invent business facts; flag any copy you write for the client's approval. The FAQ avoids naming Goo-net publicly as the stock source (flagged to the client, not confirmed).
- Commit every change to the GitHub repo.

**Open items.**
1. Refund Policy page (`/refund-policy/`) is linked but not built; build it in the same style as `ta-legal.php`.
2. African markets SEO/content (Nigeria, Tanzania, Kenya, Ghana) not done.
3. FAQ answers are drafts; open business questions: deposit amount/timing, transit times per destination, warranty, pre-shipment inspection, RoRo vs container, customs clearance help, other payment methods/currencies, shipment tracking. Confirm FAQ slug.
4. Bank page step titles and "Check before you pay" text await client approval.
5. Homepage testimonials are samples (hidden from visitors); replace with real reviews (Michael Anderson, Kenya; Peter Bowman, Edison, New Castle are real ones from the About page).
6. Importer saves no body types (Goo-net detail pages lack the label), so the home page shows popular models instead.
7. Contact form email delivery depends on an SMTP plugin; not confirmed live.
8. Performance at scale on the live host is unmeasured; hosting type unknown. WebP optimizer and importer 0.10+ were only tested in a stubbed WordPress, not on the live server.
9. Terms use Singapore governing law and Privacy cites the Singapore PDPA; flagged only.

Start by confirming you have read the repo, then ask me what to work on next.

---
