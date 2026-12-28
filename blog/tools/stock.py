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


terms = {t["id"]: t for p in (1, 2, 3, 4, 5, 6) for t in get(f"vehicle_make?_fields=id,name,slug,parent&per_page=100&page={p}")[0] if isinstance(t, dict)}
_, h = get("vehicle?per_page=100&_fields=id")
with ThreadPoolExecutor(4) as ex:
    pages = list(ex.map(lambda p: get(f"vehicle?per_page=100&page={p}&_fields=link,title,meta,vehicle_make,vehicle_fuel")[0], range(1, int(h["x-wp-totalpages"]) + 1)))
fuels = {t["id"]: t["name"] for t in get("vehicle_fuel?_fields=id,name&per_page=100")[0]}
num = lambda v: int(re.sub(r"[^0-9]", "", str(v).split(".")[0]) or 0)
cars = []
for c in (c for p in pages for c in p):
    m, t = c["meta"], [terms[i] for i in c["vehicle_make"] if i in terms]
    cars.append({"make": next((x["name"] for x in t if not x["parent"]), "?"), "model": next((x["name"] for x in t if x["parent"]), "?"), "year": num(m["year"]), "km": num(m["mileage_km"]),
                 "usd": num(m["price_usd"]), "cc": num(m["engine_cc"]), "grade": m["grade"], "fuel": next((fuels.get(i) for i in c["vehicle_fuel"]), ""), "t": html.unescape(c["title"]["rendered"]), "l": c["link"]})
priced = [c for c in cars if c["usd"] > 300]
print("CARS", len(cars), "priced", len(priced))


def line(tag, name, g):
    p, y = sorted(c["usd"] for c in g), sorted(c["year"] for c in g if c["year"])
    print(tag, name, "n", len(g), "usd", p[0], "med", int(st.median(p)), "max", p[-1], "years", (y or [0])[0], (y or [0])[-1], "km med", int(st.median(c["km"] for c in g)), "cc", sorted({c["cc"] for c in g})[:4])


for tag, sel in (("ALL", priced), ("NEW4", [c for c in priced if c["year"] >= 2023 and 0 < c["km"] < 50000]), ("Y10", [c for c in priced if c["year"] >= 2017])):
    by = defaultdict(list)
    for c in sel:
        by[c["make"]].append(c)
        if c["make"] in ("Toyota", "Honda", "Lexus", "Mazda", "Suzuki", "Daihatsu", "Nissan", "Subaru"):
            by[c["make"] + " / " + c["model"]].append(c)
    line(tag, "EVERYTHING", sel)
    for k, g in sorted(by.items()):
        if len(g) >= 3:
            line(tag, k, g)
for tag, sel in (("CHEAP", sorted((c for c in priced if c["year"] >= 2005), key=lambda c: c["usd"])[:25]), ("CHEAP10", sorted((c for c in priced if c["year"] >= 2017), key=lambda c: c["usd"])[:25]), ("CHEAP4", sorted((c for c in priced if c["year"] >= 2023 and 0 < c["km"] < 50000), key=lambda c: c["usd"])[:20])):
    for c in sel:
        print(tag, c["t"], c["usd"], c["year"], c["km"], c["cc"], c["fuel"], c["grade"], c["l"])
