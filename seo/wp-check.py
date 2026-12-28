"""Read-only: checks the WordPress login and lists what the SEO snippet needs to know. Prints no secrets."""
import base64, json, os, urllib.request, urllib.error

BASE = "https://transasiaautos.com/wp-json/"
tok = base64.b64encode((os.environ["TA_WP_USER"] + ":" + os.environ["TA_WP_APP_PASSWORD"]).encode()).decode()


def get(path):
    req = urllib.request.Request(BASE + path, headers={"Authorization": "Basic " + tok, "User-Agent": "Mozilla/5.0 (compatible; TransAsiaDeploy/1.0)"})
    try:
        with urllib.request.urlopen(req, timeout=60) as r:
            return r.status, json.loads(r.read().decode())
    except urllib.error.HTTPError as e:
        try:
            b = json.loads(e.read().decode())
        except ValueError:
            b = {}
        return e.code, {"code": b.get("code")}


s, me = get("wp/v2/users/me?context=edit")
print("login", s, {"admin": "administrator" in me.get("roles", [])} if s == 200 else me)
s, r = get("")
print("namespaces", s, [n for n in r.get("namespaces", []) if n.split("/")[0] in ("code-snippets", "yoast", "wp", "litespeed", "elementor")])
s, sn = get("code-snippets/v1/snippets?per_page=100")
print("snippets", s, [(x.get("id"), x.get("name"), x.get("active"), x.get("scope")) for x in sn] if isinstance(sn, list) else sn)
s, pl = get("wp/v2/plugins")
print("plugins", s, [(p["plugin"], p["version"], p["status"]) for p in pl] if isinstance(pl, list) else pl)
s, pg = get("wp/v2/pages?per_page=50&_fields=id,slug,status,link")
print("pages", s, pg)
