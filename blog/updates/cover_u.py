"""Same as blog/tools/cover.py, with more space under long titles. Draws the main image of a blog post: photo, logo, title and contact details (1600 x 1000).
Everything important stays between y=130 and y=870, because the site and link previews crop the top and bottom."""
from PIL import Image, ImageDraw, ImageFilter, ImageFont, ImageOps

W, H = 1600, 1000
NAVY, RED, WHITE = (13, 22, 56), (227, 18, 43), (255, 255, 255)
FONTS = "/usr/share/fonts/opentype/inter/"
CONTACT = ("transasiaautos.com", "+65 9235 7667", "support@transasiaautos.com")


def font(name, size):
    return ImageFont.truetype(FONTS + name + ".otf", size)


def wrap(draw, text, f, width):
    lines = []
    for word in text.split():
        if lines and draw.textlength(lines[-1] + " " + word, font=f) <= width:
            lines[-1] += " " + word
        else:
            lines.append(word)
    return lines


def icon(d, kind, x, y):
    """A 52 px red circle with a small white globe, phone or envelope."""
    d.ellipse((x, y, x + 52, y + 52), fill=RED)
    if kind == 0:
        d.ellipse((x + 14, y + 14, x + 38, y + 38), outline=WHITE, width=3)
        d.ellipse((x + 21, y + 14, x + 31, y + 38), outline=WHITE, width=2)
        d.line((x + 14, y + 26, x + 38, y + 26), fill=WHITE, width=2)
    elif kind == 1:
        d.rounded_rectangle((x + 17, y + 11, x + 35, y + 41), 4, outline=WHITE, width=3)
        d.line((x + 23, y + 35, x + 29, y + 35), fill=WHITE, width=3)
    else:
        d.rectangle((x + 13, y + 17, x + 39, y + 35), outline=WHITE, width=3)
        d.line((x + 14, y + 18, x + 26, y + 28, x + 38, y + 18), fill=WHITE, width=3)


def cover(photo, logo, title, kicker, out, focus=(0.5, 0.5)):
    im = Image.new("RGB", (W, H), NAVY)
    im.paste(ImageOps.fit(ImageOps.exif_transpose(photo).convert("RGB"), (860, H), Image.LANCZOS, centering=focus), (W - 860, 0))
    shape = Image.new("L", (W * 2, H * 2), 0)
    ImageDraw.Draw(shape).polygon([(0, 0), (1840, 0), (1620, H * 2), (0, H * 2)], fill=255)
    edge = Image.new("L", (W * 2, H * 2), 0)
    ImageDraw.Draw(edge).polygon([(1840, 0), (1864, 0), (1644, H * 2), (1620, H * 2)], fill=255)
    im.paste(RED, mask=edge.resize((W, H), Image.LANCZOS))
    im.paste(NAVY, mask=shape.resize((W, H), Image.LANCZOS))
    d = ImageDraw.Draw(im)
    x = 80
    logo = logo.convert("RGBA")
    logo = logo.crop(logo.getbbox())
    logo.thumbnail((300, 92), Image.LANCZOS)
    d.rounded_rectangle((x, 140, x + logo.width + 44, 140 + logo.height + 28), 14, fill=WHITE)
    im.paste(logo, (x + 22, 154), logo)
    d.text((x, 300), kicker.upper(), font=font("Inter-Bold", 27), fill=(255, 120, 135))
    size = 70
    while True:
        f = font("Inter-ExtraBold", size)
        lines = wrap(d, title, f, 730)
        if 346 + len(lines) * int(size * 1.16) <= 642 and all(d.textlength(t, font=f) <= 730 for t in lines):
            break
        size -= 2
    y = 346
    for t in lines:
        d.text((x, y), t, font=f, fill=WHITE)
        y += int(size * 1.16)
    assert y <= 672, "title too tall"
    f = font("Inter-SemiBold", 34)
    for k, t in enumerate(CONTACT):
        icon(d, k, x, 678 + k * 64)
        d.text((x + 72, 704 + k * 64), t, font=f, fill=WHITE, anchor="lm")
    im.save(out, quality=88)
    return im.size
