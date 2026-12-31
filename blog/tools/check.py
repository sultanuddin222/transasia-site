"""Read only: checks every published post of blog/posts on the live site - page, main image, pictures and links."""
import html, json, pathlib, re, urllib.error, urllib.request
from concurrent.futures import ThreadPoolExecutor

SITE = "https://transasiaautos.com"
UA = {"User-Agent": "Mozilla/5.0 (compatible; TransAsiaDeploy/1.0)"}


def get(url):
    try:
        with urllib.request.urlopen(urllib.request.Request(url, headers=UA), timeout=45) as r:
            return r.status, r.read()
    except urllib.error.HTTPError as e:
        return e.code, b""
    except OSError as e:
        return str(e), b""


def check(p):
    url = f"{SITE}/{p['slug']}/"
    code, raw = get(url)
    page = raw.decode("utf8", "replace")
    want = {
        "title": html.escape(p["title"], quote=False) in page,
        "description": html.escape(p["excerpt"], quote=False) in html.unescape(page),
        "address": f'rel="canonical" href="{url}"' in page,
        "indexable": not re.search(r"<meta name=.robots.[^>]*noindex", page),
        "main image": f'{p["slug"]}-cover' in "".join(re.findall(r'og:image" content="([^"]*)', page)),
        "pictures": all(f'{p["slug"]}-{k}' in page for k in p["photos"]),
    }
    body = pathlib.Path(f"blog/posts/{p['slug']}/post.html").read_text()
    links = {SITE + u if u.startswith("/") else u for u in re.findall(r'href="([^"]+)"', body)}
    pics = set(re.findall(r'(?:content|src)="(https://[^"]+/' + p["slug"] + r'-[^"]*\.jpg)"', page))
    return p, code, [k for k, ok in want.items() if not ok], links, pics


posts = [json.loads(f.read_text()) for f in pathlib.Path("blog/posts").glob("*/post.json")]
posts = sorted((p for p in posts if p["status"] in ("publish", "future")), key=lambda p: p.get("date", ""))
urls = {}
with ThreadPoolExecutor(4) as pool:
    for p, code, bad, links, pics in pool.map(check, posts):
        print(p.get("date", "")[:10], code, "problems:" if bad else "ok", ", ".join(bad), p["slug"], len(pics), "pictures")
        for u in links | pics:
            urls.setdefault(u, p["slug"])
    codes = dict(zip(urls, pool.map(lambda u: get(u)[0], urls)))
broken = {u: c for u, c in codes.items() if c != 200}
print(len(posts), "posts,", len(urls), "links and pictures checked,", len(broken), "not opening")
for u, c in broken.items():
    print("NOT OPENING", c, u, "in", urls[u])
