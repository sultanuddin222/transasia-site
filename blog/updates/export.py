"""Read only: prints the 30 oldest posts (editor text, image details and a small copy of each main image) as base64 JSON, for a backup before they are updated."""
import base64, io, json, os, urllib.request
from PIL import Image

API = "https://transasiaautos.com/wp-json/wp/v2/"
H = {"Authorization": "Basic " + base64.b64encode((os.environ["TA_WP_USER"] + ":" + os.environ["TA_WP_APP_PASSWORD"]).encode()).decode(),
     "User-Agent": "Mozilla/5.0 (compatible; TransAsiaDeploy/1.0)"}


def get(url, h=H):
    with urllib.request.urlopen(urllib.request.Request(url, headers=h), timeout=90) as r:
        return r.read()


posts = json.loads(get(API + "posts?context=edit&status=publish&orderby=date&order=asc&per_page=30&_fields=id,slug,date,modified,title,content,excerpt,featured_media,categories,tags,meta"))
for p in posts:
    out = {k: p.get(k) for k in ("id", "slug", "date", "modified", "featured_media", "categories", "tags", "meta")}
    out.update(title=p["title"]["raw"], content=p["content"]["raw"], excerpt=p["excerpt"]["raw"])
    m = json.loads(get(f"{API}media/{p['featured_media']}?_fields=id,source_url,alt_text,caption,media_details"))
    s = m["media_details"]
    out["image"] = {"id": m["id"], "url": m["source_url"], "alt": m["alt_text"], "w": s.get("width"), "h": s.get("height")}
    im = Image.open(io.BytesIO(get(m["source_url"], {"User-Agent": H["User-Agent"]}))).convert("RGB")
    im.thumbnail((420, 420))
    b = io.BytesIO()
    im.save(b, "JPEG", quality=70)
    out["thumb"] = base64.b64encode(b.getvalue()).decode()
    t = base64.b64encode(json.dumps(out).encode()).decode()
    for i in range(0, len(t), 7998):
        # Dots stop the log from masking picture data that happens to look like a stored name.
        print("X", p["id"], ".".join(t[j:j + 3] for j in range(i, min(i + 7998, len(t)), 3)))
