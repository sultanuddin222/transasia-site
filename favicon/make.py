"""Draws the site icon (512 x 512) from the logo file: its blue T and red A on a white rounded square."""
import pathlib, sys
from PIL import Image, ImageDraw

HERE = pathlib.Path(__file__).parent
logo = Image.open(sys.argv[1]).convert("RGBA")


def letter(seed):
    """Cuts out the one shape of the logo that touches the seed point."""
    solid = logo.getchannel("A").point(lambda v: 255 if v > 60 else 0)
    ImageDraw.floodfill(solid, seed, 128)
    shape = solid.point(lambda v: 255 if v == 128 else 0)
    out = Image.new("RGBA", logo.size)
    out.paste(logo, mask=shape)
    return out.crop(shape.getbbox())


t, a = letter((96, 560)), letter((560, 510))
gap = -48
mark = Image.new("RGBA", (t.width + gap + a.width, max(t.height, a.height)))
mark.alpha_composite(t, (0, 0))
mark.alpha_composite(a, (t.width + gap, mark.height - a.height))
width = 464
mark = mark.resize((width, round(mark.height * width / mark.width)), Image.LANCZOS)
big = Image.new("L", (2048, 2048), 0)
ImageDraw.Draw(big).rounded_rectangle((0, 0, 2047, 2047), 360, fill=255)
icon = Image.new("RGBA", (512, 512), (255, 255, 255, 0))
icon.paste((255, 255, 255, 255), mask=big.resize((512, 512), Image.LANCZOS))
icon.alpha_composite(mark, ((512 - mark.width) // 2, (512 - mark.height) // 2))
icon.save(HERE / "trans-asia-icon.png")
