"""Uploads trans-asia-icon.png and makes it the WordPress site icon, then checks the live pages. Prints no secrets."""
import base64, json, os, pathlib, re, sys, time, urllib.error, urllib.request

SITE = "https://transasiaautos.com"
TOK = base64.b64encode((os.environ["TA_WP_USER"] + ":" + os.environ["TA_WP_APP_PASSWORD"]).encode()).decode()
UA = "Mozilla/5.0 (compatible; TransAsiaDeploy/1.0)"


def call(method, path, body=None, headers=None):
    h = {"Authorization": "Basic " + TOK, "User-Agent": UA, **(headers or {})}
    try:
        with urllib.request.urlopen(urllib.request.Request(SITE + "/wp-json/wp/v2/" + path, method=method, data=body, headers=h), timeout=90) as r:
            return json.loads(r.read().decode())
    except urllib.error.HTTPError as e:
        sys.exit(f"{method} {path.split('?')[0]} failed: {e.code} {e.read()[:300].decode('utf8', 'replace')}")


def get(url):
    with urllib.request.urlopen(urllib.request.Request(url, headers={"User-Agent": UA}), timeout=60) as r:
        return r.headers.get("Content-Type"), r.read()


print("icon before:", call("GET", "settings").get("site_icon"))
m = call("POST", "media", pathlib.Path("favicon/trans-asia-icon.png").read_bytes(),
         {"Content-Type": "image/png", "Content-Disposition": 'attachment; filename="trans-asia-icon.png"'})
call("POST", f"media/{m['id']}", json.dumps({"alt_text": "Trans Asia Autos", "title": "Trans Asia Autos site icon"}).encode(), {"Content-Type": "application/json"})
s = call("POST", "settings", json.dumps({"site_icon": m["id"]}).encode(), {"Content-Type": "application/json"})
print("icon now:", s.get("site_icon"), m["source_url"])
time.sleep(5)
ok = True
for path in ("/", "/cars/", "/blogs/", "/contact-us/", f"/?icon-check={m['id']}"):
    page = get(SITE + path)[1].decode("utf8", "replace")
    tags = re.findall(r'<link[^>]+rel="(?:apple-touch-)?icon"[^>]*>', page)
    print(path, len(tags), "icon tags", tags[:1])
    ok = ok and any("trans-asia-icon" in t for t in tags)
    if "check" in path:
        for u in sorted(set(re.findall(r'href="([^"]+)"', " ".join(tags)))):
            print(get(u)[0], len(get(u)[1]), u)
print("favicon.ico:", get(SITE + "/favicon.ico")[0])
print("all pages show the icon:", ok)
