import io,json,urllib.request
from concurrent.futures import ThreadPoolExecutor
from PIL import Image
from cover import cover
def g(u): return urllib.request.urlopen(urllib.request.Request(u,headers={"User-Agent":"Mozilla/5.0"}),timeout=60).read()
logo=Image.open(io.BytesIO(g("https://transasiaautos.com/wp-content/uploads/2026/12/small-logo.png")))
def m(j):
    p=Image.open(io.BytesIO(g(j["c"]["src"]+"?fm=jpg&q=85&w=2000&fit=max")))
    o=io.BytesIO(); o.name="c.jpg"
    cover(p,logo,j["t"],j["k"],o,tuple(j["c"].get("focus",(.5,.5))))
    return Image.open(o).convert("RGB").resize((480,300))
L=json.load(open("covers.json"))
with ThreadPoolExecutor(6) as ex: I=list(ex.map(m,L))
for s in range(0,30,15):
    S=Image.new("RGB",(1440,1500),"white")
    for k,im in enumerate(I[s:s+15]): S.paste(im,(k%3*480,k//3*300))
    S.save(f"cov{s//15}.jpg",quality=80)
