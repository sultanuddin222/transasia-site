"""Publishes the approved posts listed in blog/PUBLISH (one folder name of blog/posts per line).
Uploads the photos, draws the main image, saves the post as a draft, checks it, and only then puts it live. A post.json with a "date" is dated (past) or scheduled ("status": "future").
Running it again updates the same post (found by its address) and reuses its images. Prints no secrets."""
import base64, html, io, json, os, pathlib, re, sys, time, urllib.error, urllib.parse, urllib.request
from PIL import Image, ImageOps
from cover import cover

SITE = "https://transasiaautos.com"
API = SITE + "/wp-json/wp/v2/"
TOK = base64.b64encode((os.environ["TA_WP_USER"] + ":" + os.environ["TA_WP_APP_PASSWORD"]).encode()).decode()
UA = "Mozilla/5.0 (compatible; TransAsiaDeploy/1.0)"


def wp(method, path, data=None, raw=None, name=None):
    h = {"Authorization": "Basic " + TOK, "User-Agent": UA}
    body = raw
    if raw is None and data is not None:
        body, h["Content-Type"] = json.dumps(data).encode(), "application/json"
    if raw is not None:
        h["Content-Type"], h["Content-Disposition"] = "image/jpeg", f'attachment; filename="{name}"'
    try:
        with urllib.request.urlopen(urllib.request.Request(API + path, method=method, data=body, headers=h), timeout=120) as r:
            return json.loads(r.read().decode())
    except urllib.error.HTTPError as e:
        sys.exit(f"{method} {path.split('?')[0]} failed: {e.code} {e.read()[:300].decode('utf8', 'replace')}")


def fetch(url):
    with urllib.request.urlopen(urllib.request.Request(url, headers={"User-Agent": UA}), timeout=60) as r:
        return r.read()


def image(name, make, alt, caption=""):
    """The image already on the site under this name, or a new upload."""
    old = [m for m in wp("GET", f"media?slug={name}&_fields=id,slug,source_url,media_details")]
    m = old[0] if old else wp("POST", "media", raw=make(), name=name + ".jpg")
    wp("POST", f"media/{m['id']}", {"alt_text": alt, "caption": caption, "title": alt})
    return m


def credit(p):
    ref = "?utm_source=trans_asia_autos&utm_medium=referral"
    return f'Photo by <a href="https://unsplash.com/@{p["user"]}{ref}" rel="nofollow noopener" target="_blank">{html.escape(p["by"])}</a> on <a href="https://unsplash.com/{ref}" rel="nofollow noopener" target="_blank">Unsplash</a>'


def photo(p, width=1600):
    im = Image.open(io.BytesIO(fetch(f"{p['src']}?fm=jpg&q=85&w={width}&fit=max")))
    return ImageOps.exif_transpose(im).convert("RGB")


def jpeg(im):
    b = io.BytesIO()
    im.save(b, "JPEG", quality=84)
    return b.getvalue()


def publish(folder):
    d = pathlib.Path("blog/posts") / folder
    p = json.loads((d / "post.json").read_text())
    body, slug, ph = (d / "post.html").read_text(), p["slug"], p["photos"]
    body = re.sub(r'href="/', f'href="{SITE}/', body)

    def draw():
        out = io.BytesIO()
        out.name = "cover.jpg"
        cover(photo(ph["cover"], 2000), Image.open(io.BytesIO(fetch(SITE + "/wp-content/uploads/2026/12/small-logo.png"))), p["title"], p["kicker"], out, tuple(ph["cover"].get("focus", (0.5, 0.5))))
        return out.getvalue()

    main = image(slug + "-cover", draw, p["cover_alt"], credit(ph["cover"]))
    for key in re.findall(r"\[\[photo:(\w+)\]\]", body):
        m = image(f"{slug}-{key}", lambda: jpeg(photo(ph[key])), ph[key]["alt"], credit(ph[key]))
        s = m["media_details"]
        fig = (f'<figure class="wp-block-image size-full"><img src="{m["source_url"]}" alt="{html.escape(ph[key]["alt"])}" width="{s["width"]}" height="{s["height"]}" loading="lazy">'
               f'<figcaption>{credit(ph[key])}</figcaption></figure>')
        body = body.replace(f"[[photo:{key}]]", fig)
    body += f'<p><small>Main image: {credit(ph["cover"])}</small></p>\n'
    assert "[[" not in body
    found = wp("GET", f"categories?slug={p['category']}&_fields=id")
    cat = (found[0] if found else wp("POST", "categories", {"name": p["category"].replace("-", " ").title(), "slug": p["category"]}))["id"]
    data = {"title": p["title"], "slug": slug, "content": body, "excerpt": p["excerpt"], "categories": [cat], "featured_media": main["id"]}
    if p.get("date"):
        data["date"] = p["date"]
    old = wp("GET", f"posts?slug={slug}&status=publish,draft,future&_fields=id,status")
    if old:
        r = wp("POST", f"posts/{old[0]['id']}", data)
    else:
        r = wp("POST", "posts", {**data, "status": "draft"})
    words = len(re.sub(r"<[^>]+>", " ", r["content"]["rendered"]).split())
    print("saved", r["id"], r["status"], "words", words, "images", r["content"]["rendered"].count("<img"), "main image", r["featured_media"], main["source_url"])
    if words < 1200 or r["featured_media"] != main["id"] or r["slug"] != slug:
        sys.exit("The draft did not pass the checks; it was not published.")
    if r["status"] not in ("publish", p["status"]):
        r = wp("POST", f"posts/{r['id']}", {"status": p["status"], **({"date": p["date"]} if p.get("date") else {})})
    print("status", r["status"], "date", r["date"], r["link"])
    for u in dict.fromkeys(re.findall(r'href="(' + re.escape(SITE) + r'/[^"]*)"', body)):
        try:
            fetch(u)
        except urllib.error.HTTPError as e:
            print("BROKEN LINK", e.code, u)
    if r["status"] != "publish":
        return
    time.sleep(8)
    page = fetch(r["link"]).decode("utf8", "replace")
    tag = lambda rx: html.unescape((re.findall(rx, page) or ["MISSING"])[0])
    print("live title:", tag(r"<title>([^<]*)"))
    print("live description:", tag(r'<meta name="description" content="([^"]*)'))
    print("live address:", tag(r'<link rel="canonical" href="([^"]*)'))
    print("preview image:", tag(r'<meta property="og:image" content="([^"]*)'))
    print("noindex:", bool(re.search(r'<meta name=.robots.[^>]*noindex', page)), "headings h1:", len(re.findall(r"<h1", page)))
    for u in dict.fromkeys(re.findall(r'<img[^>]+src="([^"]+/' + slug + r'-[^"]*\.jpg)', page)):
        im = Image.open(io.BytesIO(fetch(u)))
        print("image ok", im.size, u)


def run(folder):
    """Publishes one post; one that fails does not stop the others."""
    try:
        publish(folder)
        return True
    except (SystemExit, Exception) as e:
        print("FAILED", folder, repr(e))
        return False


folders = pathlib.Path("blog/PUBLISH").read_text().split()
bad = [f for f in folders if not run(f)]
print("done", len(folders) - len(bad), "of", len(folders), "failed:", bad)
sys.exit(1 if bad else 0)
