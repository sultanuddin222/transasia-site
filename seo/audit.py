"""Read-only SEO check of the live site. Prints one JSON line per page."""
import json, re, sys, time, html, urllib.request, urllib.error

from concurrent.futures import ThreadPoolExecutor

PREVIEW = False
EXPECT_404 = {"/refund-policy/"}
BASE = "https://transasiaautos.com"
UA = {"User-Agent": "Mozilla/5.0 (compatible; TransAsiaSEOCheck/1.0)"}


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k):
        return None


opener = urllib.request.build_opener(NoRedirect)


def get(url):
    t = time.time()
    try:
        r = opener.open(urllib.request.Request(url, headers=UA), timeout=60)
    except urllib.error.HTTPError as e:
        r = e
    body = r.read().decode("utf-8", "replace")
    return r.status if hasattr(r, "status") else r.code, dict(r.headers), body, round(time.time() - t, 2)


def types(node, out):
    if isinstance(node, dict):
        if "@type" in node:
            t = node["@type"]
            out.extend(t if isinstance(t, list) else [t])
        for v in node.values():
            types(v, out)
    elif isinstance(node, list):
        for v in node:
            types(v, out)
    return out


def meta(doc, key):
    out = []
    for tag in re.findall(r"<meta\b[^>]*>", doc, re.I):
        if re.search(r"(?:name|property)=[\"']%s[\"']" % re.escape(key), tag, re.I):
            m = re.search(r"content=\"([^\"]*)\"|content='([^']*)'", tag, re.I)
            if m:
                out.append(html.unescape(m.group(1) or m.group(2) or ""))
    return out


def check(path):
    url = BASE + path
    if PREVIEW:
        url += ("&" if "?" in path else "?") + "ta_seo_preview=1"
    status, head, doc, secs = get(url)
    r = {"path": path, "status": status, "secs": secs}
    low = {k.lower(): v for k, v in head.items()}
    if "location" in low:
        r["location"] = low["location"]
        return r
    r["kb"] = round(len(doc) / 1024)
    r["cache"] = low.get("x-litespeed-cache", "")
    r["title"] = [html.unescape(x).strip() for x in re.findall(r"<title[^>]*>(.*?)</title>", doc, re.S | re.I)]
    r["desc"] = meta(doc, "description")
    r["og_title"] = meta(doc, "og:title")
    r["og_image"] = meta(doc, "og:image")[:1]
    r["robots"] = meta(doc, "robots")
    r["canonical"] = re.findall(r"<link[^>]+rel=[\"']canonical[\"'][^>]*href=[\"']([^\"']+)", doc, re.I)
    r["h1"] = [re.sub(r"\s+", " ", html.unescape(re.sub(r"<[^>]+>", "", x))).strip() for x in re.findall(r"<h1\b[^>]*>(.*?)</h1>", doc, re.S | re.I)]
    ld = []
    for block in re.findall(r"<script[^>]+application/ld\+json[^>]*>(.*?)</script>", doc, re.S | re.I):
        try:
            ld.append(sorted(set(types(json.loads(block), []))))
        except ValueError:
            ld.append("INVALID JSON")
    r["jsonld"] = ld
    imgs = re.findall(r"<img\b[^>]*>", doc, re.I)
    r["imgs"] = len(imgs)
    r["imgs_no_alt"] = sum(1 for i in imgs if not re.search(r"\balt=[\"'][^\"']+", i, re.I))
    r["ta_seo"] = 'content="ta-seo ' in doc
    m = re.search(r'<section class="ta-seo.*?</section>', doc, re.S)
    r["text"] = re.sub(r"\s+", " ", html.unescape(re.sub(r"<[^>]+>", " ", m.group(0)))).strip() if m else ""
    r["php_error"] = bool(re.search(r"(Fatal error|Warning|Notice|Deprecated)</b>:|critical error on this website", doc))
    return r


def problems(r):
    """What must be right on every page once the snippet is on."""
    if r["path"] in EXPECT_404 or "location" in r:
        return []
    out = []
    if r.get("status") != 200:
        return ["status %s" % r.get("status", r.get("error"))]
    if not r["ta_seo"]:
        out.append("snippet not active")
    if r["php_error"]:
        out.append("PHP error on page")
    if len(r["title"]) != 1 or "Archive" in r["title"][0] or "Homepage" in r["title"][0]:
        out.append("title")
    if len(r["h1"]) != 1:
        out.append("h1 count %d" % len(r["h1"]))
    if any("/stock/" in c for c in r["canonical"]):
        out.append("canonical")
    if "INVALID JSON" in r["jsonld"] or not r["jsonld"]:
        out.append("structured data")
    if r["path"] == "/sample-page/":
        return out if "noindex" in "".join(r["robots"]) else out + ["should be noindex"]
    if len(r["desc"]) != 1:
        out.append("description")
    return out


def run(p):
    try:
        return check(p)
    except Exception as e:  # keep going, report the failure
        return {"path": p, "error": repr(e)}


if __name__ == "__main__":
    PREVIEW = "--preview" in sys.argv
    STRICT = PREVIEW or "--strict" in sys.argv
    paths = [l.strip() for l in open(sys.argv[1]) if l.strip() and not l.startswith("#")]
    bad = 0
    with ThreadPoolExecutor(3) as ex:  # gentle on the server
        for r in ex.map(run, paths):
            if STRICT:
                r["problems"] = problems(r)
                bad += bool(r["problems"])
            print(json.dumps(r, ensure_ascii=False), flush=True)
    print("PAGES WITH PROBLEMS:", bad)
    sys.exit(1 if bad else 0)
