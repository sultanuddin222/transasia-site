"""Puts seo/ta-seo.php on the site through the Code Snippets plugin. Usage: deploy.py preview|live|off
preview = only visible with ?ta_seo_preview=1. Touches no other snippet. Prints no secrets."""
import base64, json, os, sys, urllib.request, urllib.error

NAME = "TransAsia Autos: SEO snippet"
API = "https://transasiaautos.com/wp-json/code-snippets/v1/snippets"
mode = sys.argv[1]
assert mode in ("preview", "live", "off"), mode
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
        r = call("PUT", "%s/%d" % (API, mine[0]["id"]), {"active": False})
        print("switched off:", not r["active"])
    sys.exit(0)

code = open("seo/ta-seo.php").read()
assert code.startswith("<?php")
code = code[5:].lstrip("\n")
flag = "'live'     => false,"
assert code.count(flag) == 1
if mode == "live":
    code = code.replace(flag, "'live'     => true, ")
body = {"name": NAME, "desc": "Titles, descriptions, main addresses, structured data and page text for SEO. Source: GitHub, seo/ta-seo.php.",
        "code": code, "scope": "global", "active": True, "priority": 10}
r = call("PUT", "%s/%d" % (API, mine[0]["id"]), body) if mine else call("POST", API, body)
print("saved snippet", r["id"], "mode", mode, "active", r["active"], "code matches", r["code"].strip() == code.strip(), "error", r.get("code_error"))
if not r["active"] or r.get("code_error"):
    sys.exit("The snippet did not activate.")
