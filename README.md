# Trans Asia Autos website (transasiaautos.com)

Code and assets for **https://transasiaautos.com/**, a WordPress site (Hello Elementor theme + Elementor, Yoast SEO, ACF) for Trans Asia Autos Pte. Ltd., a Singapore exporter of Japanese used cars.

The site has two parts:

1. **Plugins**: the Goo-net importer, which scrapes used cars from goo-net-exchange.com into a `vehicle` post type on the site, and a WebP image optimizer.
2. **Page snippets**: self-contained PHP files, each registering one or more shortcodes that render a whole page section (inline CSS and JS, a config function at the top). They are pasted into the **Code Snippets** plugin and placed in Elementor with a Shortcode widget.

Every folder has a `HOW-TO-ADD.txt` with step-by-step install notes and `preview-*.png/jpg` screenshots.

## Folders

| Folder | What it is | Main file(s) | Shortcodes |
|---|---|---|---|
| `plugins/goonet-importer/` | **TransAsia Goo-net Importer 0.13.0**, unzipped source | `transasia-goonet-importer.php`, `includes/class-tgi-*.php` | archive at `/cars/` |
| `goonet-importer/` | Installable importer zip + change notes per version (`CHANGES-0.8.0` … `CHANGES-0.13.0`) | `transasia-goonet-importer.zip` | |
| `plugins/ta-webp-optimizer/` | **TA WebP Optimizer 1.0.0**, unzipped source | `ta-webp-optimizer.php` | (admin: Media > WebP Optimizer) |
| `webp-optimizer/` | Installable WebP zip, install notes, test results | `ta-webp-optimizer.zip` | |
| `header-footer/` | Global header and footer (Elementor Theme Builder) | `ta-header.php`, `ta-footer.php` | `[ta_header]`, `[ta_footer]` |
| `homepage/` | Home page sections, optional make logos, header copy with search | `ta-home.php`, `ta-make-logos.php`, `ta-header.php` | `[ta_home]`, `[ta_hero]`, `[ta_popular_makes]`, `[ta_body_types]`, `[ta_popular_models]`, `[ta_recent_cars]`, `[ta_testimonials]`, `[ta_cta]`, `[ta_car_search]` |
| `about/` | About Us page | `ta-about.php` | `[ta_about]`, `[ta_about_testimonials]` |
| `bank/` | Banking Details page | `ta-bank.php` | `[ta_bank]` |
| `contact/` | Contact Us page with working form (wp_mail) and map | `ta-contact.php` | `[ta_contact]` |
| `faq/` | FAQs page (25 draft Q&As, FAQPage schema) | `ta-faq.php` | `[ta_faq]`, `[ta_faq category="payment"]` |
| `legal/` | Terms & Conditions and Privacy Policy | `ta-legal.php` | `[ta_terms]`, `[ta_privacy]`, `[ta_legal page="key"]` |
| `blog/` | Blog archive, single post, latest posts row | `ta-blog.php` | `[ta_blog_archive]`, `[ta_blog_single]`, `[ta_blog_latest count="3"]` |
| `uploads/hearth/` | Screenshots and reference images the client uploaded during the project (extension `.png` added) | | |
| `seo/` | SEO for every page and car (titles, descriptions, main addresses, structured data, page text). Goes on the site from GitHub, see `HOW-TO-ADD.txt` | `ta-seo.php` | (none, works everywhere) |
| `docs/` | `PROJECT-MEMORY.md` (all decisions and open questions, verbatim) and `MIGRATION-PROMPT.md` (prompt to continue the project in a new Claude project) | | |

`homepage/ta-header.php` and `header-footer/ta-header.php` are the same file (the header with the car search).

## Site slugs

The site moved from `/dev/` to the root on 2026-12-03. Live page slugs:

| Page | Slug |
|---|---|
| Home | `/` |
| About Us | `/about-us/` |
| Stock list (importer archive) | `/cars/` (setting in the importer; old `/stock/` redirects 301) |
| Banking Details | `/banking-details/` |
| FAQs | `/faqs/` (unconfirmed; snippets try `faqs` then `faq`) |
| Blog | `/blogs/` |
| Contact | `/contact/` |
| Terms & Conditions | `/terms-and-conditions/` |
| Privacy Policy | `/privacy-policy/` |
| Refund Policy | `/refund-policy/` (linked, **not built yet**) |

Menus are read by name: **Main Menu**, **Footer Quick Links**, **Footer Legal** (Appearance > Menus).

## How to install

### Plugins

1. WordPress admin > Plugins > Add New > Upload Plugin.
2. Upload `goonet-importer/transasia-goonet-importer.zip` (or "Replace current with uploaded" when updating). Activate.
3. Importer settings: schedule, photos per car (default 6), per-make cap (100 per make per round), continuous mode, extra makes. Status & logs tab has "Run now", "Reset queue and locks", "Fill missing photos" and the "Cars per make" table.
4. A real server cron should hit `https://<site>/wp-cron.php?doing_wp_cron` every 5 minutes.
5. Upload `webp-optimizer/ta-webp-optimizer.zip`, activate, go to Media > WebP Optimizer, check the server box, press "Start optimizing", then "Test that visitors get WebP".

To build a zip from the source folders instead: `cd plugins && zip -r transasia-goonet-importer.zip goonet-importer` (the folder inside the zip must be named `transasia-goonet-importer`, and `ta-webp-optimizer` for the other plugin, so rename the folder first when zipping).

### Page snippets

1. Install the **Code Snippets** plugin.
2. Snippets > Add New > PHP snippet > paste the `.php` file > "Run snippet everywhere" > Save & Activate. Leave out the first `<?php` line if the editor already shows one.
3. Edit the page with Elementor, add a Full Width section with 0 padding, add a Shortcode widget with the shortcode.
4. Header and footer: Elementor Pro Theme Builder > Header / Footer > Shortcode widget `[ta_header]` / `[ta_footer]`, condition Entire Site.
5. Blog: Theme Builder Archive template with `[ta_blog_archive]`, Single Post template with `[ta_blog_single]`.
6. Edit texts and options in the config function at the top of each file (`ta_home_config()`, `ta_about_config()`, etc.).
7. Contact form email needs an SMTP plugin (WP Mail SMTP or FluentSMTP) to arrive reliably.

## Conventions

- Plain PHP snippets, one file per page, self-contained, config function at the top, inline CSS/JS.
- Prefixes: `ta_` shortcodes, CSS classes per snippet (`.tahm-` home, `.taab` about, `.tabk` bank, `.tact` contact, `.tafq` faq, `.talg` legal, `.tabl` blog), `tah_`/`taf_` header/footer helpers, `TGI_`/`tgi_` importer, `TAWO_`/`tawo_` WebP optimizer.
- Never hardcode the domain or `/dev`: use `home_url()`, `wp_get_upload_dir()`, page lookups by slug.
- Brand colours: navy ~`#1B2A6B`, red ~`#E3122B`, grey ~`#4A4A4A`. Prices in USD only.
- No social icons, no opening hours, no response-time promises, no invented facts.

See `docs/PROJECT-MEMORY.md` for the full history, decisions and open items.
