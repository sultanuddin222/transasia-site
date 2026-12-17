# Project memory (verbatim export, 2026-12-17)

These are the working notes Claude kept during the project, copied word for word from the project memory. Dates are 2026. Treat them as context and verify anything that may have changed since. Paths like `/mnt/project-files/<folder>/` map to the same `<folder>/` at the root of this repository.

---

## MEMORY.md

```markdown
# Trans Asia website memory

## SEO meta (saved from person, 2026-12-03)
Brand suffix: "| Trans Asia Autos". Current markets: Bahamas, Barbados, Guyana (Caribbean & Guyana).
Client now also wants African markets: Nigeria, Tanzania, Kenya, Ghana (not yet done).

**Home**
- Title: Japanese Cars to Caribbean & Guyana | Trans Asia Autos
- Desc: Buy quality Japanese used cars for export to the Bahamas, Barbados and Guyana. Get competitive pricing, export documents and reliable shipping support.

**About Us**
- Title: Japanese Car Exporter for Caribbean & Guyana | Trans Asia Autos
- Desc: Trans Asia Autos exports quality Japanese used vehicles to the Bahamas, Barbados and Guyana, with dependable sourcing, documentation and shipping support.

**Contact**
- Title: Contact Trans Asia Autos | Cars for Caribbean & Guyana
- Desc: Contact Trans Asia Autos for Japanese used-car sourcing and export support to the Bahamas, Barbados and Guyana. Request vehicle and shipping details today.

**Blog**
- Title: Japanese Car Export Guides for Caribbean & Guyana | Trans Asia Autos
- Desc: Explore useful guides and insights on importing Japanese used cars to the Bahamas, Barbados and Guyana, including shipping and buying advice.

## Work in flight
- Header/footer PHP plugin (menu-name driven, Elementor global) thread started 2026-12-03. Pages: Home, About Us, Stocks, Bank Details, FAQs, Blogs, Contact Us; footer: Terms & Conditions, Privacy Policy. Logos: uploads/2026/12/small-logo.png (no bg), logo.jpg (with bg).
- Homepage shortcodes built 2026-12-03: see [[transasia-homepage]] (/mnt/project-files/homepage/).
- About Us snippet [ta_about] built 2026-12-03: see [[transasia-about]] (/mnt/project-files/about/).
- Banking Details snippet [ta_bank] built 2026-12-03: see [[transasia-bank]] (/mnt/project-files/bank/).
- Contact Us snippet [ta_contact] built 2026-12-03: see [[transasia-contact]] (/mnt/project-files/contact/).
- Terms & Privacy snippet [ta_terms]/[ta_privacy] built 2026-12-03: see [[transasia-legal]] (/mnt/project-files/legal/).
- Blog archive + single snippet [ta_blog_archive]/[ta_blog_single] built 2026-12-03: see [[transasia-blog]] (/mnt/project-files/blog/).
- FAQs snippet [ta_faq] built 2026-12-03: see [[transasia-faq]] (/mnt/project-files/faq/).
- Site moved /dev -> root 2026-12-03; real slugs + importer 0.8.0 (/cars/, self-healing worker): see [[transasia-site-move]].
- Goo-net importer 0.9.0 (per-make rotation, 100/make/round) and scale-to-millions goal: see [[goonet-importer]].
- WebP Optimizer plugin 1.0.0 built 2026-12-05 (sidecar .webp, background batches, no importer change): see [[webp-optimizer]] (/mnt/project-files/webp-optimizer/).
```

---

## scraping-source-sites.md

```markdown
---
name: scraping-source-sites
description: Assessment (2026-12-01) of 4 car sites the user wants to scrape into WordPress, ranked by ease
metadata:
  type: project
  modified: 2026-12-01T08:07:42.359Z
---

User plans a WordPress "Vehicles" CPT + ACF, filled by a PHP importer (wp_remote_get + DOM) on WP-Cron. No API access.
Assessment 2026-12-01, easiest first:
1. boekicars.com: WordPress, server HTML, /shop/page/N/, ~113 cars, no bot protection. No prices, no separate make/model fields.
2. goo-net-exchange.com: server HTML, rich fields, images on picture1.goo-net.com. Use /usedcars/{MAKE}/{MODEL}/ and detail /usedcars/{MAKE}/{MODEL}/{id}/. robots.txt disallows /php/ (search) and /car/.
3. paexports.com: JS-rendered shell ("Loading..."), no car URLs in sitemap; needs its JSON endpoint found via browser devtools.
4. autocango.com: JS proof-of-work bot challenge (EO-Bot-Js-Token cookie); plain PHP gets nothing.
The cloud sandbox's proxy blocks direct curl to these hosts; raw HTML was not verified.

Decision 2026-12-01: user chose Goo-net Exchange only; other three sites dropped. Plan doc: https://claude.ai/artifact/G9Ma1rr5GWHDHSTjA48M9h (front end in Supreme Motors style, navy and red).
Brand: logo "TranAsia Autos Pte Ltd" (uploaded 2026-12-01), navy ~#1B2A6B, red ~#E3122B, grey ~#4A4A4A (eyeballed). Upload has grey glow bg; need transparent/SVG. Supreme Motors layout taken from user screenshots (archive + detail).
Decisions 2026-12-01 (user): site shows USD only (no yen, no currency switcher). No sold-car handling for now (display all stock). No import limits. Scrape schedule must be configurable (hourly, 2-hourly, daily).
User declined adding goo-net/transasiaautos hosts to the cloud env network allowlist, so the plugin can't be live-tested from the sandbox; it's delivered as a zip for the user to install.
Plugin (2026-12-01): "TransAsia Goo-net Importer" v0.4.0 zip at /mnt/project-files/goonet-importer/transasia-goonet-importer.zip; source in thread scratchpad only. User wants fully automatic scraping, no manual URL testing: v0.2 is ON by default, imports ALL makes (reads make links from Goo-net home page, falls back to a built-in list), auto-starts first run, self-chains batches via admin-ajax loopback. Smoke-tested in local WP+MariaDB with stubbed HTTP only; never run against live Goo-net.
v0.3 (2026-12-01): photos processed depth-first (image jobs before details) and first photo downloaded inline as featured image; ACF field group auto-imported into ACF DB on admin_init (untested: ACF not available in sandbox). CPT is registered in code; user must not recreate it in ACF Post Types.
v0.4 (2026-12-01): live run on user's /dev worked (real makes/models/cars parsed). Fixed: body-type pages (SEDAN, SUV...) mistaken for makes; photo jobs starving behind list pages (now image>detail>list>make>root); photos use half the pause; defaults 3s pause, 25 jobs/batch.
v0.5 (2026-12-01): site-wide header/footer output by plugin (wp_body_open/wp_footer, hides Hello's via hello_elementor_header_footer filter), menu locations TransAsia: *, logo URL/footer/social settings, newsletter stored in option tgi_subscribers; theme-proof CSS for Hello Elementor. User's theme: Hello Elementor (Elementor Pro status unknown).
v0.6 (2026-12-01): gallery backfill (auto once on upgrade, daily, and 'Fill missing photos' button in Status & logs). Header/footer switch already in v0.5; user plans Elementor templates for header/footer.
v0.7 (2026-12-01): SEO title/meta description templates per car via Yoast filters (wpseo_title/metadesc/og/twitter), skipped when car has its own Yoast values; settings fields seo_title/seo_desc with preview. User uses Yoast SEO.
```

---

## goonet-importer.md

```markdown
---
name: goonet-importer
description: Goo-net importer plugin versions from 0.9.0 on, user goals (scale to millions), per-make rotation
---

0.9.0 (2026-12-05), zip at /mnt/project-files/goonet-importer/, notes CHANGES-0.9.0.txt. Source only in the zip (no repo).
- User asked: after 100 cars of a make, move to next make; when all makes have 100, go round again from the first make (200, 300...). Cars must stay unique. User wants to import ALL makes.
- Built: includes/class-tgi-rotation.php; queue table `make` column (DB v2, backfilled). Settings per_make_cap (100), per_make_max (0 = no limit). Counts read from top-level vehicle_make term counts, so pre-0.9 cars count. Refresh re-checks (data refresh=1) and photos are never held. Status tab shows "Cars per make" table.
- Context: by 2026-12-05 1000+ cars were imported, all one make (list jobs outran make jobs).
- Tested only with a sqlite-backed stub of $wpdb (no MySQL/WP in sandbox).

User goal (2026-12-05): site should scale to millions of cars; with 1000+ it already loads slowly.
0.10.0 (same day, same zip path, CHANGES-0.10.0.txt): wp_tgi_listings lookup table (DB v3, option tgi_listings_ready), photos get only thumbnail/medium/medium_large/large, worker batch 100 s, TGI_Frontend::cached_terms (15 min transients) for facets/menus.
0.11.0 (2026-12-05 pm): user's schedule is Daily 02:00; queue drained so nothing ran for hours. Added setting `continuous` (on): worker starts start_run() when queue fully empty, max once/30 min (option tgi_last_run_at). Open question: Status showed 15 make pages, 108 list pages, 1117 cars all one make, root 0, so other makes' pages may yield no models; awaiting log screenshot after "Run now". Auto mode denied installing WordPress locally to test.
0.12.0: user wants 6 photos per car for future imports only; images_per_car default 6 (one-time migration flag tgi_photos6_012); queue_images keeps existing gallery photos beyond the limit.
0.12.1: photos-per-car dropdown 1-30 + No limit (0). 0.11.0 confirmed working (rotation moved to AUDI).
0.13.0: Goo-net home page links only ~15 popular makes; full ~78-make list is in /catalog/MAKE/ links ("Other Used Cars" block). Root now reads home + /catalog/TOYOTA/, merges built-in ~80 list + `extra_makes` setting; make with no models logs and returns true (no retry).
Live site could not be measured from the sandbox (proxy blocks transasiaautos.com). Hosting type unknown. Server-side advice given: page cache, Redis object cache, fewer photos per car, sold-car cleanup.
```

---

## transasia-site-move.md

```markdown
---
name: transasia-site-move
description: Site moved from /dev to root on 2026-12-03; real page slugs and importer 0.8.0 stock list at /cars/
metadata:
  type: project
  modified: 2026-12-03T11:04:45.906Z
---

On 2026-12-03 the site moved from https://transasiaautos.com/dev/ to https://transasiaautos.com/ (same server). Server cron now hits https://transasiaautos.com/wp-cron.php?doing_wp_cron every 5 min.

Real page slugs: /about-us/, /cars/ (stock list), /banking-details/, /blogs/, /contact/, /privacy-policy/, /terms-and-conditions/, /refund-policy/. FAQ slug unconfirmed (snippets try faqs then faq).

Goo-net importer 0.8.0 (/mnt/project-files/goonet-importer/, changes in CHANGES-0.8.0.txt): stock archive slug is a setting, default `cars` (was `stock`; /stock/ 301s). Added self-healing worker lock, heartbeat, "Reset queue and locks" button. All snippets swept of /dev; logos use wp_get_upload_dir().

**Why:** after the move, imports stalled and links pointed at /dev or wrong slugs.
**How to apply:** use these slugs in any new snippet; never hardcode the domain, use home_url()/wp_get_upload_dir().
```

---

## transasia-header-footer.md

```markdown
---
name: transasia-header-footer
description: TransAsia site header/footer: two separate PHP snippets with shortcodes, menu names, file locations
metadata:
  type: project
  modified: 2026-12-03T06:58:52.676Z
---

Built 2026-12-03. The person wants header and footer as SEPARATE plain PHP snippets registering shortcodes (Code Snippets / functions.php), NOT a plugin zip.
- Files: /mnt/project-files/header-footer/ta-header.php ([ta_header]) and ta-footer.php ([ta_footer]); each self-contained with inline CSS/JS and a config function at top (ta_header_config / ta_footer_config). Helper prefixes tah_ / taf_.
- Menus by name: "Main Menu", "Footer Quick Links", "Footer Legal"; fallback to page slugs about-us, stocks, bank-details, faqs, blogs, contact-us, terms-and-conditions, privacy-policy.
- Header snippet disables the Goo-net Importer's built-in header/footer via option_tgi_settings filter.
- Contact: phone +6592357667 (also WhatsApp), email support@transasiaautos.com, address 111 NORTH BRIDGE ROAD, #08-16, PENINSULA PLAZA, SINGAPORE 179098. No social icons, no opening hours (person's choice). Header top bar shows live stock count.
- Logos: header small-logo.png (no bg), footer logo.jpg (with bg), under /dev/wp-content/uploads/2026/12/.
- transasiaautos.com is blocked by the cloud proxy; local tests used WP from npm @wp-playground/wordpress-builds + SQLite.
```

---

## transasia-homepage.md

```markdown
---
name: transasia-homepage
description: TransAsia homepage snippets (2026-12-03): shortcodes, data source, make logos, header search
metadata:
  type: project
  modified: 2026-12-03T07:37:13.101Z
---

Built 2026-12-03 in /mnt/project-files/homepage/ as plain PHP snippets (same style as [[transasia-header-footer]]):
- ta-home.php: [ta_hero] (hero + search card), [ta_popular_makes], [ta_body_types], [ta_recent_cars] (tabs for top makes, reuses importer's TGI_Frontend::card), [ta_cta], [ta_car_search], [ta_home] (all but CTA; footer already has a CTA strip). Config ta_home_config(); prefix ta_home_ / CSS .tahm-.
- Data is all live from the Goo-net Importer: vehicle_make (parent=make, child=model), vehicle_body, meta year/price_usd. Cached in transient ta_home_data, flushed on save_post_vehicle / set_object_terms.
- Links/search go to the vehicle archive /stock/ with ?make= &model= &body= &price_max= &year_min= &q= (only the archive understands filters).
- [ta_body_types] falls back to [ta_popular_models] (top models) when no vehicle_body terms exist; live importer saves no body types (Goo-net detail pages lack a "Body type" label), seen 2026-12-03.
- [ta_testimonials] added 2026-12-03: entries in ta_home_config()['testimonials'] are placeholders; 'testimonials_sample' => true hides the section from visitors (admins only) until real reviews are added. Included in [ta_home].
- Also filters get_term on front end to tidy names (Suv -> SUV, Van/minivan -> Van / Minivan).
- Make logos: optional ta-make-logos.php snippet, 60 makes bundled (car-brand-logos MIT + Simple Icons CC0), no Hino logo (initials badge fallback); per-make override via logo_overrides.
- ta-header.php updated with a search icon + drop-down search bar + top-make chips (config 'search', 'search_makes'); copied to header-footer/ too.
- Tested only on local WP + SQLite with 150 seeded sample cars and drawn placeholder photos; not on the live /dev site (proxy blocks it).
```

---

## transasia-about.md

```markdown
---
name: transasia-about
description: TransAsia About Us page snippet [ta_about] (2026-12-03): files, content source, live stats, testimonials
metadata:
  type: project
  modified: 2026-12-03T08:20:03.022Z
---

Built 2026-12-03 in /mnt/project-files/about/ta-about.php (same style as [[transasia-homepage]] / [[transasia-header-footer]]; CSS prefix .taab, config ta_about_config()).
- [ta_about] = whole page body; [ta_about_testimonials] alone. Self-contained, does not need ta-home.php.
- Text is the person's real copy from the old About page; no invented facts (no founding year). Stats row is live only (stock, added last 7 days, makes, models; hidden at 0).
- Real testimonials: Michael Anderson (Automotive Dealer, Kenya), Peter Bowman (Edison, New Castle); no ratings given, so rating 0 = no stars. Homepage ta-home.php testimonials are still samples and could use these two.
- Story photo defaults to newest vehicle's featured image; 'about_image' overrides.
- Previews rendered with stubbed WP + sample numbers (no live site access).
```

---

## transasia-bank.md

```markdown
---
name: transasia-bank
description: TransAsia Banking Details page snippet [ta_bank] (2026-12-03): files, content source, wording pending approval
metadata:
  type: project
  modified: 2026-12-03T09:31:27.052Z
---

Built 2026-12-03 in /mnt/project-files/bank/ta-bank.php (same style as [[transasia-about]]; CSS prefix .tabk, config ta_bank_config()).
- [ta_bank] = whole page body: hero, navy wire-details card with per-field copy + Copy all, 3 payment steps, "Check before you pay" box, help card.
- Bank fields come only from the person's old Banking Details page; no account type, currency or processing times (not given, so not invented).
- Step titles and the "Check before you pay" text were written by Claude; flagged to the person for approval.
- Live page slug is banking-details (header fallback slug was bank-details).
```

---

## transasia-contact.md

```markdown
---
name: transasia-contact
description: TransAsia Contact Us page snippet [ta_contact] (2026-12-03): files, working form handler, map, tested locally
metadata:
  type: project
---

Built 2026-12-03 in /mnt/project-files/contact/ta-contact.php (same style as [[transasia-bank]] / [[transasia-about]]; CSS prefix .tact, config ta_contact_config()).
- [ta_contact] = hero, form card, newest-car photo + contact card (email, phone, address, WhatsApp/Call), Google Map (keyless maps.google.com ?output=embed by address; 'map_embed' override) + Get directions.
- Form posts to admin-post.php action ta_contact (fetch JSON with ta_ajax=1, or no-JS redirect ?ta_contact=sent|code). Fresh nonce fetched from admin-ajax ta_contact_nonce (cache-safe), honeypot ta_website, min 3s time check, 5/hour per IP, wp_mail to support@transasiaautos.com with Reply-To visitor. Prefill ?car=ID|slug or ?subject=.
- No social icons, no hours, no response-time promise (person's rules). Hero/form copy written by Claude.
- Tested on local WP 6.5 + SQLite (mail captured, not really sent). Live delivery depends on an SMTP plugin; not yet confirmed on the site.
```

---

## transasia-legal.md

```markdown
---
name: transasia-legal
description: TransAsia Terms & Conditions + Privacy Policy snippet [ta_terms]/[ta_privacy] (2026-12-03): one file, text verbatim, open flags
metadata:
  type: project
  modified: 2026-12-03T09:59:03.906Z
---

Built 2026-12-03 in /mnt/project-files/legal/ta-legal.php (one snippet, shared layout; CSS prefix .talg, config ta_legal_config()). Same style as [[transasia-bank]] / [[transasia-contact]].
- [ta_terms] (28 sections) and [ta_privacy] (15 sections); also [ta_legal page="key"]. Text is the person's own, verbatim, stored as plain-text 'body' (N. heading / * bullet / [contact] / paragraph).
- Sticky numbered TOC with scroll highlight; mobile = sticky dropdown. Help card: phone +6592357667, support@transasiaautos.com, Contact us. No social icons, no response-time promise.
- Terms links "Refund Policy" -> /refund-policy/, "Privacy Policy" -> /privacy-policy/.
- Open: /refund-policy/ page referenced but not built yet (offered in same style). Terms use Singapore governing law; Privacy cites Singapore PDPA (flagged only, text not changed).
```

---

## transasia-blog.md

```markdown
---
name: transasia-blog
description: TransAsia blog snippet [ta_blog_archive]/[ta_blog_single]/[ta_blog_latest] (2026-12-03): Elementor templates, files, design source
metadata:
  type: project
  modified: 2026-12-03T10:28:10.781Z
---

Built 2026-12-03 in /mnt/project-files/blog/ta-blog.php (+ HOW-TO-ADD.txt, previews). CSS prefix .tabl, config ta_blog_config(). Same style as [[transasia-contact]] / [[transasia-legal]].
- The person had NO blog reference designs; design is based on the other pages (navy hero, red accents).
- Person pastes [ta_blog_archive] into an Elementor Theme Builder Archive template and [ta_blog_single] into a Single Post template.
- Archive uses the MAIN query in archive contexts (is_home/category/tag/author/date/search); on a normal page it runs its own WP_Query with ?bcat ?bq ?pg. Featured "Latest article" card only on page 1 of the blog index.
- Single: TOC from H2/H3 (sidebar desktop, <details> on mobile), share row (WhatsApp/email/copy; config 'share'), related by category, prev/next, CTA card (Browse stock + WhatsApp). Bottom CTA band off by default (footer has one).
- 'takeover_single'/'takeover_archive' config for sites without Elementor Pro (template_redirect renders header+shortcode+footer).
- Tested on local WP 6.5 + SQLite with 11 sample posts only (not on live site).
```

---

## transasia-faq.md

```markdown
---
name: transasia-faq
description: TransAsia FAQs page snippet [ta_faq] (2026-12-03): files, content source, open business questions
metadata:
  type: project
---

Built 2026-12-03 in /mnt/project-files/faq/ta-faq.php (+ HOW-TO-ADD.txt, previews). CSS prefix .tafq, config ta_faq_config(). Same style as [[transasia-bank]] / [[transasia-legal]].
- [ta_faq] = hero + live search, topic chips, accessible accordion (arrow keys, #question deep links), help card, Useful pages, FAQPage JSON-LD from same list. [ta_faq category="payment"] = one topic, no hero.
- 25 Q&As in 5 topics (buying, payment, shipping, documents, about), DRAFT written by Claude only from the person's Terms, Bank Details and About text. Person must review.
- Deliberately did NOT name Goo-net as stock source publicly ("suppliers and auctions in Japan") — flagged to person.
- Open business questions sent to person: deposit amount/timing, transit times per destination, warranty offer, pre-shipment inspection, RoRo vs container, customs clearance help, other payment methods/currencies, shipment tracking.
- /refund-policy/ linked but not built yet.
```

---

## webp-optimizer.md

```markdown
---
name: webp-optimizer
description: TA WebP Optimizer plugin 1.0.0 (2026-12-05): design, files, what was and wasn't tested
---

Zip: /mnt/project-files/webp-optimizer/ta-webp-optimizer.zip (source only in zip, no repo). Admin: Media > WebP Optimizer.
Design (chosen as safest): sidecar files car.jpg -> car.jpg.webp; originals/metadata/post content/ACF never edited, originals never deleted.
Delivery: auto = uploads/.htaccess Accept rule on Apache/LiteSpeed, else HTML output-buffer URL rewrite (also for Cloudflare).
Queue: WP-Cron every minute, 20 s batches, option lock; bulk pass = attachment-ID cursor (tawo_cursor); new images flagged
with postmeta _tawo_pending via wp_update_attachment_metadata filter, so the Goo-net importer needed NO change.
Optional original JPEG/PNG recompress with backups in uploads/tawo-backup. WP-CLI: wp ta-webp run|status.
Tested 2026-12-05 only in a sandbox stub of WordPress (SQLite $wpdb) with real GD WebP: 50/50 checks. Not tested: real WP,
Imagick, Apache/LiteSpeed rule on the live host, admin AJAX in real WP. Live hosting type still unknown.
```
