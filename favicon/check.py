"""Read only: shows which live pages carry the site icon, as cached and freshly built."""
import re, time, urllib.error, urllib.request

for path in ("/", "/cars/", "/contact-us/", "/about-us/", "/faqs/", "/cheap-cars-from-japan-for-guyana/", "/stock-make/toyota/", "/vehicle/2016-honda-hr-v/", "/favicon.ico"):
    for q in ("", f"?icon={int(time.time())}"):
        try:
            with urllib.request.urlopen(urllib.request.Request("https://transasiaautos.com" + path + q, headers={"User-Agent": "Mozilla/5.0 (compatible; TransAsiaDeploy/1.0)"}), timeout=60) as r:
                page = r.read().decode("utf8", "replace")
                print(path, "fresh " if q else "cached", r.status, "icon tags", len(re.findall(r'<link[^>]+rel="icon"[^>]+trans-asia-icon', page)), "| cache", r.headers.get("X-LiteSpeed-Cache"), r.headers.get("Server"))
        except urllib.error.HTTPError as e:
            print(path, e.code, e.headers.get("Server"))
