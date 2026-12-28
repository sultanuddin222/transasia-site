"""Read-only: checks an even sample of cars, makes/models and blog posts from the sitemaps."""
import json, re, sys
from collections import Counter
from concurrent.futures import ThreadPoolExecutor
import audit


def locs(name, n):
    u = re.findall(r"<loc>\s*(?:<!\[CDATA\[)?([^<\]]+)", audit.get(audit.BASE + "/" + name)[2])
    u = [x.replace(audit.BASE, "") for x in u if x.startswith(audit.BASE) and "/uploads/" not in x]
    return len(u), u[::max(1, len(u) // n)][:n]


paths = []
for name, n in (("vehicle-sitemap.xml", 18), ("vehicle-sitemap2.xml", 18), ("vehicle-sitemap3.xml", 18), ("vehicle-sitemap4.xml", 10), ("vehicle_make-sitemap.xml", 30), ("post-sitemap.xml", 12)):
    total, got = locs(name, n)
    print("sitemap", name, total)
    paths += got
bad, titles = 0, Counter()
with ThreadPoolExecutor(4) as ex:
    for r in ex.map(lambda p: audit.check(p), paths):
        pr = audit.problems(r)
        bad += bool(pr)
        t = (r.get("title") or [""])[0]
        titles[t] += 1
        print(json.dumps({"path": r["path"], "p": pr, "tl": len(t), "t": t, "d": (r.get("desc") or [""])[0], "og": bool(r.get("og_image")), "x": r.get("text", "")[:260]}, ensure_ascii=False))
print("SAMPLE", len(paths), "WITH PROBLEMS", bad, "DUPLICATE TITLES", [t for t, c in titles.items() if c > 1])
