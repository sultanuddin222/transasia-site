"""Read-only: which site icon does the live site use?"""
import re
import audit
doc = audit.get(audit.BASE + "/")[2]
print("ICONTAGS", re.findall(r"<link[^>]+rel=[\"'](?:shortcut )?(?:icon|apple-touch-icon)[\"'][^>]*>", doc, re.I))
s, h, b, _ = audit.get(audit.BASE + "/favicon.ico")
print("ICONFILE", s, {k: v for k, v in h.items() if k.lower() in ("location", "content-type", "content-length", "x-redirect-by")})
