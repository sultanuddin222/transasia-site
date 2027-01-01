"""Updates the older posts listed in blog/updates/APPLY (one slug per line), one at a time.
Each post = its saved old text (blog/updates/backup) + the new sections (blog/updates/posts) + an "Updated on" line + a new main image.
Address and publish date stay the same; title and search texts too, unless meta.json has "new" for the post. Old images stay in the media library.
Slugs listed in blog/updates/RESTORE go back to the saved text and image instead. Prints no secrets."""
import base64, html, io, json, os, pathlib, re, sys, time, urllib.error, urllib.request
from PIL import Image, ImageOps
from cover_u import cover

SITE, DATE = "https://transasiaautos.com", "1 January 2027"
API = SITE + "/wp-json/wp/v2/"
TOK = base64.b64encode((os.environ["TA_WP_USER"] + ":" + os.environ["TA_WP_APP_PASSWORD"]).encode()).decode()
UA = "Mozilla/5.0 (compatible; TransAsiaDeploy/1.0)"
HERE = pathlib.Path("blog/updates")
META = {m["slug"]: {**m, "n": n} for n, m in json.loads((HERE / "meta.json").read_text()).items()}
PHOTO = {l.split("|")[0]: l.split("|") for l in (HERE / "photos.txt").read_text().splitlines() if l}
FIXES = json.loads((HERE / "fixes.json").read_text())
linked = {}
TAX = {"70000", "800000", "6000", "6500", "13500", "14500", "7800", "8450", "22950"}  # official limits and GRA excise amounts


def wp(method, path, data=None, raw=None, name=None):
    h = {"Authorization": "Basic " + TOK, "User-Agent": UA}
    body = raw
    if raw is not None:
        h["Content-Type"], h["Content-Disposition"] = "image/jpeg", f'attachment; filename="{name}"'
    elif data is not None:
        body, h["Content-Type"] = json.dumps(data).encode(), "application/json"
    try:
        with urllib.request.urlopen(urllib.request.Request(API + path, method=method, data=body, headers=h), timeout=120) as r:
            return json.loads(r.read().decode())
    except urllib.error.HTTPError as e:
        raise RuntimeError(f"{method} {path.split('?')[0]} failed: {e.code} {e.read()[:300].decode('utf8', 'replace')}")


def fetch(url):
    with urllib.request.urlopen(urllib.request.Request(url, headers={"User-Agent": UA}), timeout=60) as r:
        return r.read()


def words(t):
    return len(re.sub(r"<[^>]+>", " ", t).split())


def norm(t):
    return t.replace("\r\n", "\n").strip()


def text(slug, old, p):
    """The full new text of a post."""
    for a, b in FIXES.get(slug, []):
        assert old.count(a) == 1, "a sentence to correct was not found"
        old = old.replace(a, b)
    new = (HERE / "posts" / (slug + ".html")).read_text().strip()
    new = re.sub(r'href="/', f'href="{SITE}/', new)
    i = old.rfind("<h2")
    assert i > 0
    ref = "?utm_source=trans_asia_autos&utm_medium=referral"
    credit = (f'Photo by <a href="https://unsplash.com/@{p[4]}{ref}" rel="nofollow noopener" target="_blank">{html.escape(p[3])}</a> on '
              f'<a href="https://unsplash.com/{ref}" rel="nofollow noopener" target="_blank">Unsplash</a>')
    full = (f"<p><strong>Updated on {DATE}</strong></p>\n\n" + old[:i].rstrip() + "\n\n" + new + "\n\n" + old[i:].rstrip()
            + f"\n\n<p><small>Main image: {credit}</small></p>\n")
    return full, credit, words(new)


def update(slug):
    m, b = META[slug], json.loads((HERE / "backup" / (slug + ".json")).read_text())
    p = PHOTO[m["n"]]
    assert b["id"] == m["id"]
    live = wp("GET", f"posts/{m['id']}?context=edit&_fields=id,slug,status,date,title,content,featured_media")
    assert live["slug"] == slug and live["status"] == "publish"
    now = norm(live["content"]["raw"])
    assert now == norm(b["content"]) or "Updated on " in now[:200], "the live text was edited after the backup"
    full, credit, added = text(slug, b["content"], p)
    assert added >= 1200, f"only {added} new words"
    name = slug + m.get("cover", "-cover-2027")
    old = wp("GET", f"media?slug={name}&_fields=id,slug,source_url")
    if old:
        img = old[0]
    else:
        ph = ImageOps.exif_transpose(Image.open(io.BytesIO(fetch(f"https://images.unsplash.com/photo-{p[2]}?fm=jpg&q=85&w=2000&fit=max")))).convert("RGB")
        logo = Image.open(io.BytesIO(fetch(SITE + "/wp-content/uploads/2026/12/small-logo.png")))
        out = io.BytesIO()
        out.name = "cover.jpg"
        cover(ph, logo, m["title"], m["kicker"], out, tuple(m.get("focus", (0.5, 0.5))))
        img = wp("POST", "media", raw=out.getvalue(), name=name + ".jpg")
    alt = m["title"] + ", with Trans Asia Autos contact details"
    wp("POST", f"media/{img['id']}", {"alt_text": alt, "caption": credit, "title": alt})
    # two saves: Yoast only picks up the new preview image on the save after the one that sets it
    wp("POST", f"posts/{m['id']}", {"featured_media": img["id"]})
    r = wp("POST", f"posts/{m['id']}", {"content": full, "featured_media": img["id"], **m.get("new", {})})
    assert r["date"] == live["date"] and r["slug"] == slug and r["status"] == "publish" and r["featured_media"] == img["id"]
    time.sleep(4)
    page = fetch(f"{SITE}/{slug}/").decode("utf8", "replace")
    heads = [re.sub(r"<[^>]+>", "", x) for x in re.findall(r"<h2>(.*?)</h2>", (HERE / "posts" / (slug + ".html")).read_text())]
    plain = html.unescape(page)
    bad = [f"missing {v}" for v in (m.get("new", {}).get("title"), *m.get("new", {}).get("meta", {}).values()) if v and v not in plain]
    # no car prices in posts: only official tax amounts may stay
    plain_post = html.unescape(re.sub(r"<[^>]+>", " ", r["content"]["rendered"]))
    bad += ["price " + x for x in re.findall(r"(?:\$|BBD|BDS|GYD|USD) ?[\d,]*\d", plain_post) if re.sub(r"\D", "", x) not in TAX]
    if "Contact for Price" not in page: bad.append("no Contact for Price")
    if f"Updated on {DATE}" not in page: bad.append("no updated line")
    if name not in "".join(re.findall(r'og:image" content="([^"]*)', page)): bad.append("preview image")
    if len(re.findall(r"<h1", page)) != 1: bad.append("h1")
    if re.search(r"<meta name=.robots.[^>]*noindex", page): bad.append("noindex")
    curly = lambda t: t.replace("’", "'").replace("“", '"').replace("”", '"').replace("‘", "'")
    if [h for h in heads if curly(html.unescape(h)) not in curly(plain)]: bad.append("missing heading")
    for u in dict.fromkeys(re.findall(r'href="(' + re.escape(SITE) + r'/[^"]*)"', full)):
        if u not in linked:
            try:
                fetch(u)
                linked[u] = True
            except urllib.error.HTTPError as e:
                linked[u] = False
        if not linked[u]: bad.append("broken link " + u)
    print("OK" if not bad else "PROBLEM", m["n"], slug, "words", words(b["content"]), "->", words(r["content"]["rendered"]), "new", added, "tables", full.count("<table"), *bad)
    return not bad


def restore(slug):
    b = json.loads((HERE / "backup" / (slug + ".json")).read_text())
    wp("POST", f"posts/{b['id']}", {"content": b["content"], "featured_media": b["featured_media"], "title": b["title"], "meta": {k: b["meta"][k] for k in ("_yoast_wpseo_title", "_yoast_wpseo_metadesc")}})
    print("RESTORED", slug)
    return True


def main():
    lines = lambda f: (HERE / f).read_text().split() if (HERE / f).exists() else []
    bad = []
    for job, names in ((restore, lines("RESTORE")), (update, lines("APPLY"))):
        for s in names:
            try:
                ok = job(s)
            except (AssertionError, RuntimeError, OSError) as e:
                print("FAILED", s, repr(e)[:300])
                ok = False
            if not ok:
                bad.append(s)
                if bad:
                    sys.exit(f"Stopped at the first problem: {bad}")
            time.sleep(3)
    print("finished, problems:", bad)
    sys.exit(1 if bad else 0)


if __name__ == "__main__":
    main()
