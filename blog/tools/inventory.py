"""Read-only: lists the blog posts, the makes/models in stock and free-licence car photos. Uses public data only."""
import html, json, re, urllib.error, urllib.parse, urllib.request

WP = "https://transasiaautos.com/wp-json/wp/v2/"
UA = {"User-Agent": "Mozilla/5.0 (compatible; TransAsiaBlog/1.0)"}


def get(url):
    try:
        with urllib.request.urlopen(urllib.request.Request(url, headers=UA), timeout=60) as r:
            return json.loads(r.read().decode()), dict(r.headers)
    except urllib.error.HTTPError as e:
        return {"error": e.code, "body": e.read()[:200].decode("utf8", "replace")}, {}
    except (OSError, ValueError) as e:
        return {"error": str(e)}, {}


def every(path):
    out, page = [], 1
    while True:
        rows, _ = get(f"{WP}{path}&per_page=100&page={page}")
        if not isinstance(rows, list):
            if page == 1:
                print("ERR", path, rows)
            return out
        out += rows
        if len(rows) < 100:
            return out
        page += 1


cats = {c["id"]: c["slug"] for c in every("categories?_fields=id,slug")}
for p in every("posts?_fields=id,slug,date,title,content,featured_media,categories"):
    body = p["content"]["rendered"]
    words = len(re.sub(r"<[^>]+>", " ", body).split())
    print("POST", p["id"], p["date"][:10], p["slug"], "|", html.unescape(p["title"]["rendered"]), "|", [cats.get(c) for c in p["categories"]],
          "words", words, "h2", body.count("<h2"), "imgs", body.count("<img"), "featured", p["featured_media"])
terms = every("vehicle_make?_fields=id,name,slug,count,parent,link")
for t in sorted(terms, key=lambda t: -t["count"])[:150]:
    print("TERM", t["name"], t["slug"], t["count"], "model" if t["parent"] else "MAKE")
for q in ("toyota corolla axio", "toyota corolla fielder", "honda fit", "used car lot", "car carrier ship", "toyota vitz"):
    d, _ = get("https://api.openverse.org/v1/images/?" + urllib.parse.urlencode({"q": q, "license": "cc0,by,by-sa,pdm", "size": "large", "page_size": 8}))
    print("PHOTO", q, d.get("result_count", d))
    for r in d.get("results", []):
        print("   ", r["license"], r["source"], r.get("width"), r.get("height"), r["title"], r["foreign_landing_url"])
