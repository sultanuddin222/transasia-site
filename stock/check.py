"""Read-only: checks that stand-in price cars say Contact for Price everywhere and other cars keep their prices."""
import re, sys, time, urllib.request
from concurrent.futures import ThreadPoolExecutor
from prices import UA, cars, num

YEN = {int(x) for x in re.search(r"return array\( ([\d, ]+) \);", open("stock/ta-contact-price.php").read()).group(1).split(",")}
SITE = "https://transasiaautos.com"
bad = []


def page(url):
    with urllib.request.urlopen(urllib.request.Request(url, headers=UA), timeout=60) as r:
        return r.read().decode("utf-8", "replace")


urllib.request.urlopen(urllib.request.Request(SITE + "/?cfp=%d" % time.time(), headers=UA), timeout=60).read()
all_cars = cars()
hit = [c for c in all_cars if num(c["meta"]["price_fob_jpy"]) in YEN]
none = [c for c in all_cars if not num(c["meta"]["price_usd"])]
print("cars", len(all_cars), "stand-in", len(hit), "without a price", len(none))
if not hit:
    bad.append("no stand-in cars found")
bad += ["still priced: " + c["link"] for c in hit if num(c["meta"]["price_usd"])]
other = [c for c in all_cars if num(c["meta"]["price_fob_jpy"]) and num(c["meta"]["price_fob_jpy"]) not in YEN]
bad += ["lost its price: " + c["link"] for c in other if not num(c["meta"]["price_usd"])]


def car(c):
    h, out = page(c["link"]), []
    main = re.search(r'tgi-panel-price">([^<]*)<', h)
    want = "Contact for Price" if not num(c["meta"]["price_usd"]) else "$" + format(num(c["meta"]["price_usd"]), ",")
    if not main or main.group(1).strip() != want:
        out.append("%s shows %r, wanted %r" % (c["link"], main and main.group(1), want))
    if c in none and ("Ask for price" in h or re.search(r"\$13\d,\d{3}", h) or '"@type":"Offer"' in h.split("tgi-panel-price")[-1]):
        out.append(c["link"] + " still has a price somewhere on the page")
    print("page", want, re.search(r"<title>(.*?)</title>", h, re.S).group(1).strip())
    return out


with ThreadPoolExecutor(4) as ex:
    for r in ex.map(car, none + other[:3]):
        bad += r
for path in ("/", "/cars/", "/cars/?sort=price_desc", "/cars/?sort=price_asc", "/cars/?make=crown-sport", "/cars/?make=alphard-hybrid"):
    h = page(SITE + path)
    p = [x.strip() for x in re.findall(r'class="tgi-price">([^<]*)<', h)]
    print("list", path, "cards", len(p), "contact", p.count("Contact for Price"), p[:4])
    if "Ask for price" in h or re.search(r"\$13[56],\d{3}", h):
        bad.append(path + " still shows the old wording or price")
print("\n".join(bad) or "ALL GOOD")
sys.exit(bool(bad))
