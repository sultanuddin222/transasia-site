"""Read-only SEO check of the live site. Prints one JSON line per page."""
import json, re, sys, time, html, urllib.request, urllib.error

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
    status, head, doc, secs = get(BASE + path)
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
    r["ta_seo"] = "ta-seo" in doc
    return r


paths = [l.strip() for l in open(sys.argv[1]) if l.strip() and not l.startswith("#")]
for p in paths:
    try:
        print(json.dumps(check(p), ensure_ascii=False), flush=True)
    except Exception as e:  # keep going, report the failure
        print(json.dumps({"path": p, "error": repr(e)}), flush=True)
    time.sleep(2)
