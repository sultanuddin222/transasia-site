=== Trans Asia WebP Optimizer ===
Version: 1.0.0
Requires PHP: 7.4
Requires at least: 5.8

Converts Media Library JPEG/PNG images (and new Goo-net importer photos) to WebP in small background
batches, and serves the WebP copies without changing any stored image link.

How it works
- A WebP copy is saved next to each file: car.jpg -> car.jpg.webp (full size + every generated size).
- Originals, attachment metadata, post content and ACF fields are never edited.
- Visitors get WebP through a rule in wp-content/uploads/.htaccess (Apache/LiteSpeed) or by rewriting
  image links in the page HTML (any server, use behind Cloudflare). Old browsers keep getting the JPEG
  with the .htaccess method.
- Work runs in 20-second batches once a minute (WP-Cron) and faster while the admin screen is open.
  Pause/Resume any time; progress is saved after every image.
- New uploads and importer photos are queued via the wp_update_attachment_metadata filter. The importer
  itself is not changed.

WP-CLI
  wp ta-webp status
  wp ta-webp run --minutes=30
