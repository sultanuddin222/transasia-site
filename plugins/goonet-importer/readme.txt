=== TransAsia Goo-net Importer ===
Version: 0.13.0

Imports used cars from Goo-net Exchange (www.goo-net-exchange.com) into a "Vehicles" post type,
on a schedule you choose, and shows them with a stock list and car page in the TransAsia navy/red style.

== Install ==
1. Plugins > Add New > Upload Plugin > choose transasia-goonet-importer.zip > Install > Activate.
2. (Optional) Install the free Advanced Custom Fields plugin. The plugin then adds a "Vehicle details" field group to ACF > Field Groups by itself. The Vehicles post type is created by this plugin: do NOT create it again in ACF > Post Types.
3. Settings > Permalinks > Save (once), so /cars/ (stock list) and /vehicle/... URLs work.
   (0.8.0 also refreshes these by itself after an update.)

== It starts by itself ==
Scraping is ON by default and imports every make on Goo-net. The first run starts on the
first page load after activation, then repeats daily (change to 1 or 2 hours in Settings).
Cars appear a few at a time. Watch progress in Vehicles > Goo-net Importer > Status & logs.
To limit it, list makes (TOYOTA) or models (TOYOTA/HIACE_VAN) in Settings.

== Reliable cron (important) ==
WP-Cron only runs when someone visits the site. In wp-config.php add:
    define( 'DISABLE_WP_CRON', true );
and in cPanel > Cron Jobs add (every 5 minutes):
    */5 * * * * wget -q -O - https://transasiaautos.com/wp-cron.php?doing_wp_cron >/dev/null 2>&1

== How it works ==
- Scrape run (your interval): queues each make's model pages, or each MAKE/MODEL list page.
- Worker (every 5 min): fetches a batch of pages one at a time with a pause between requests,
  follows "next page" links, imports new cars, re-reads known cars every N days, downloads photos.
- Cars are matched by Goo-net's listing ID, so nothing is imported twice.
- Price: Goo-net FOB yen / exchange rate (+ your markup), rounded, shown in USD only.
  The rate refreshes daily from open.er-api.com, or use a fixed rate.
- After 3 failed or blocked requests in a row the importer pauses for 6 hours and emails you.
- Tick "Lock" on a car to stop the importer changing it.
- It only reads /usedcars/ pages and photos; it never touches paths Goo-net's robots.txt disallows.

== Shortcodes for the home page ==
[tgi_latest count="6"]  Latest arrivals grid
[tgi_makes]             Shop by make
[tgi_search]            Search bar (for the header)

== Template overrides ==
Copy templates/*.php to your-theme/transasia/ to customise them.

== If cars stop importing ==
Vehicles > Goo-net Importer shows "Worker last ran ... ago" and the reason when a batch did nothing
(paused, another batch still running, nothing due yet, or cron not running).
- A batch that dies half-way no longer blocks the next one: its lock is released after 6 minutes.
- "Reset queue and locks" (Status & logs) clears every lock and pause, retries failed jobs,
  rebuilds the cron events and processes one batch. Imported cars are never touched.
- After a plugin update or a site address change the plugin clears locks, rebuilds its cron
  events and refreshes the stock list address on its own.

== Moving the site (e.g. from /dev/ to the root) ==
The importer stores photos as Media Library attachments (IDs, not URLs), so cars need no change.
The plugin fixes old /dev links in its own settings by itself (or use "Fix old /dev links in settings").
For links inside page content, Elementor data and other plugins, use WP-CLI (dry run first, back up first):
    wp search-replace 'https://transasiaautos.com/dev' 'https://transasiaautos.com' --all-tables --precise --skip-columns=guid --dry-run
then run it again without --dry-run, and in Elementor > Tools > Replace URL do the same, then
Elementor > Tools > Regenerate CSS & Data.
Old /dev/... and /stock/... links that now give "page not found" are redirected (301) to the new address.

== Changelog ==
0.13.0 All makes: reads /catalog/ make links too, built-in list of ~80 makes, "Extra makes" setting;
       makes with no stock are skipped instead of failing.
0.12.1 "Photos per car" is a dropdown: 1 to 30, or No limit.
0.12.0 Photos per car default 6 (existing cars keep their photos; lowering the limit never deletes any).
0.11.0 Keeps going: when the queue is empty the next round starts by itself (setting "Keep going", max
       once per 30 min) instead of waiting for the daily schedule. Clearer "Cars per make" panel.
0.10.0 Speed: indexed listing lookup table, only 4 thumbnail sizes for car photos, 100 s worker batches,
       filter/menu term lists cached 15 minutes.
0.9.0  Imports rotate across makes: 100 new cars per make per round (setting), then the next make; rounds repeat
       (200, 300, ...). Existing cars count; nothing deleted. Optional "Most cars per make". Status shows cars per make.
0.8.0  Stock list moves to /cars/ (setting; /stock/ redirects). Self-healing worker: stale locks released,
       heartbeat and skip reasons in Status & logs, "Reset queue and locks" button, cron events rebuilt
       after updates or site moves. Footer links use the real page slugs. Old /dev links fixed.
