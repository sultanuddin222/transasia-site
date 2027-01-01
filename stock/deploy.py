"""Puts stock/ta-contact-price.php on the site through the Code Snippets plugin. Usage: deploy.py live|off
Touches no other snippet. Prints no secrets."""
import base64, json, os, sys, urllib.request, urllib.error

NAME = "TransAsia Autos: Contact for Price"
API = "https://transasiaautos.com/wp-json/code-snippets/v1/snippets"
mode = sys.argv[1]
assert mode in ("live", "off"), mode
tok = base64.b64encode((os.environ["TA_WP_USER"] + ":" + os.environ["TA_WP_APP_PASSWORD"]).encode()).decode()


def call(method, url, data=None):
    req = urllib.request.Request(url, method=method, data=json.dumps(data).encode() if data else None, headers={
        "Authorization": "Basic " + tok, "Content-Type": "application/json",
        "User-Agent": "Mozilla/5.0 (compatible; TransAsiaDeploy/1.0)"})
    try:
        with urllib.request.urlopen(req, timeout=60) as r:
            return json.loads(r.read().decode())
    except urllib.error.HTTPError as e:
        sys.exit("%s failed: %s %s" % (method, e.code, e.read().decode("utf-8", "replace")[:300]))


mine = [s for s in call("GET", API + "?per_page=100") if s["name"] == NAME]
if len(mine) > 1:
    sys.exit("More than one snippet has our name; stopping.")
if mode == "off":
    if mine:
        print("switched off:", not call("PUT", "%s/%d" % (API, mine[0]["id"]), {"active": False})["active"])
    sys.exit(0)
code = open("stock/ta-contact-price.php").read()
assert code.startswith("<?php")
body = {"name": NAME, "desc": "Cars with a stand-in price show Contact for Price. Source: GitHub, stock/ta-contact-price.php.",
        "code": code[5:].lstrip("\n"), "scope": "global", "active": True, "priority": 10}
r = call("PUT", "%s/%d" % (API, mine[0]["id"]), body) if mine else call("POST", API, body)
print("saved snippet", r["id"], "active", r["active"], "error", r.get("code_error"))
if not r["active"] or r.get("code_error"):
    sys.exit("The snippet did not activate.")
