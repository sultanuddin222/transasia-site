"""Read-only: real price ranges by model from the public stock list, for use in blog posts."""
import html, json, re, statistics as st, urllib.request
from collections import defaultdict
from concurrent.futures import ThreadPoolExecutor

WP = "https://transasiaautos.com/wp-json/wp/v2/"
UA = {"User-Agent": "Mozilla/5.0 (compatible; TransAsiaBlog/1.0)"}


def get(path):
    for _ in range(3):
        try:
            with urllib.request.urlopen(urllib.request.Request(WP + path, headers=UA), timeout=60) as r:
                return json.loads(r.read().decode()), dict((k.lower(), v) for k, v in r.headers.items())
        except (OSError, ValueError) as e:
            err = e
    print("ERR", path, err)
    return [], {}


types, _ = get("types")
base = next((t["rest_base"] for k, t in types.items() if k == "vehicle"), None) if isinstance(types, dict) else None
print("vehicle rest base", base)
if base:
    one, h = get(base + "?per_page=1")
    print("total", h.get("x-wp-total"), "sample", json.dumps(one)[:1500])
