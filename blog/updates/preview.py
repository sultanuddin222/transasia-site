"""Read only: draws the new main images and prints a small contact sheet, so they can be checked before anything goes live."""
import base64, io, json, pathlib, sys, urllib.request
from concurrent.futures import ThreadPoolExecutor
from PIL import Image
sys.path.insert(0, "blog/tools")
from cover import cover

UA = {"User-Agent": "Mozilla/5.0 (compatible; TransAsiaDeploy/1.0)"}
HERE = pathlib.Path("blog/updates")
meta = json.loads((HERE / "meta.json").read_text())


def get(u):
    with urllib.request.urlopen(urllib.request.Request(u, headers=UA), timeout=60) as r:
        return r.read()


logo = Image.open(io.BytesIO(get("https://transasiaautos.com/wp-content/uploads/2026/12/small-logo.png")))
rows = [l.split("|") for l in (HERE / "photos.txt").read_text().splitlines() if l]


def draw(r):
    ph = Image.open(io.BytesIO(get(f"https://images.unsplash.com/photo-{r[2]}?fm=jpg&q=80&w=1400&fit=max"))).convert("RGB")
    if r[0] not in meta:
        return ph.resize((400, int(ph.height * 400 / ph.width)))
    b = io.BytesIO(); b.name = "x.jpg"
    m = meta[r[0]]
    cover(ph, logo.copy(), m["title"], m["kicker"], b, tuple(m.get("focus", (0.5, 0.5))))
    return Image.open(b).resize((400, 250))


with ThreadPoolExecutor(4) as ex:
    ims = list(ex.map(draw, rows))
sheet = Image.new("RGB", (5 * 405, -(-len(ims) // 5) * 255), "white")
for i, im in enumerate(ims):
    sheet.paste(im.crop((0, 0, 400, 250)), (i % 5 * 405, i // 5 * 255))
b = io.BytesIO(); sheet.save(b, "JPEG", quality=72)
t = base64.b64encode(b.getvalue()).decode()
for i in range(0, len(t), 7998):
    print("P", ".".join(t[j:j + 3] for j in range(i, min(i + 7998, len(t)), 3)))
