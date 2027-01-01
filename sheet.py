import io,urllib.request
from concurrent.futures import ThreadPoolExecutor
from PIL import Image,ImageDraw,ImageFont
L=[l.strip().split("|")[:2] for l in open("cand.txt") if l.strip()]
def g(x):
    try:
        r=urllib.request.Request("https://images.unsplash.com/photo-"+x[1]+"?fm=jpg&q=70&w=380&h=240&fit=crop",headers={"User-Agent":"Mozilla/5.0"})
        return Image.open(io.BytesIO(urllib.request.urlopen(r,timeout=40).read())).convert("RGB")
    except Exception as e: print(x,e)
with ThreadPoolExecutor(8) as ex: I=list(ex.map(g,L))
F=ImageFont.load_default(20)
for s in range(0,len(L),25):
    S=Image.new("RGB",(1900,1330),"white"); d=ImageDraw.Draw(S)
    for k,(x,im) in enumerate(zip(L[s:s+25],I[s:s+25])):
        X,Y=k%5*380,k//5*266
        if im: S.paste(im,(X,Y))
        d.text((X+4,Y+241),x[0],"black",font=F)
    S.save(f"sheet{s//25}.jpg",quality=72)
