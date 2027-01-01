"""Read-only: lists cars that share one high price, which points to a stand-in price on the source site."""
import json, re, urllib.request
from collections import defaultdict
from concurrent.futures import ThreadPoolExecutor

WP = "https://transasiaautos.com/wp-json/wp/v2/"
UA = {"User-Agent": "Mozilla/5.0 (compatible; TransAsiaStock/1.0)"}


def get(path):
    for i in range(3):
        try:
            with urllib.request.urlopen(urllib.request.Request(WP + path, headers=UA), timeout=60) as r:
                return json.loads(r.read().decode()), {k.lower(): v for k, v in r.headers.items()}
        except (OSError, ValueError) as e:
            err = e
    raise SystemExit("could not read %s: %s" % (path, err))


def cars():
    _, h = get("vehicle?per_page=100&_fields=id")
    with ThreadPoolExecutor(4) as ex:
        pages = ex.map(lambda p: get("vehicle?per_page=100&page=%d&orderby=id&_fields=id,link,title,meta" % p)[0], range(1, int(h["x-wp-totalpages"]) + 1))
        return [c for p in pages for c in p]


num = lambda v: int(re.sub(r"[^0-9]", "", str(v or "").split(".")[0]) or 0)

if __name__ == "__main__":
    all_cars = cars()
    print("cars", len(all_cars), "meta keys", sorted(all_cars[0]["meta"]))
    print("no price", sum(not num(c["meta"].get("price_usd")) for c in all_cars))
    by = defaultdict(list)
    for c in all_cars:
        by[num(c["meta"].get("price_fob_jpy"))].append(c)
    for jpy, g in sorted(by.items(), reverse=True):
        if jpy and (len(g) >= 8 or (len(g) >= 2 and num(g[0]["meta"]["price_usd"]) > 40000)):
            print("JPY", jpy, "USD", sorted({num(c["meta"]["price_usd"]) for c in g}), "cars", len(g))
            if num(g[0]["meta"]["price_usd"]) > 90000:
                for c in g:
                    print("   ", c["id"], c["title"]["rendered"], c["link"], c["meta"].get("source_url"), "lock", c["meta"].get("lock_fields"))
