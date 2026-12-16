#!/usr/bin/env python3
"""Generate and validate original Paper Mug Lab portrait JPEGs (requires Pillow)."""
import argparse
import hashlib
import json
from pathlib import Path
from PIL import Image, ImageDraw, ImageFont

SIZE = (1080, 1350)
LIMIT = 8_000_000

def validate(path):
    data = Path(path).read_bytes()
    if not (0 < len(data) < LIMIT and data.startswith(b'\xff\xd8\xff') and data.endswith(b'\xff\xd9')):
        raise ValueError("Invalid JPEG signature or size")
    with Image.open(path) as image:
        if image.format != 'JPEG' or image.size != SIZE:
            raise ValueError(f"Expected JPEG {SIZE}; got {image.format} {image.size}")
        image.verify()
    with Image.open(path) as image:
        image.load()
        if image.mode != 'RGB':
            raise ValueError("Expected RGB JPEG")
    return {"format": "JPEG", "dimensions": SIZE, "bytes": len(data), "sha256": hashlib.sha256(data).hexdigest()}

def render(path, headline, subtitle, font_dir):
    im = Image.new('RGB', SIZE, '#111a2b')
    d = ImageDraw.Draw(im)
    def font(n, bold=False):
        return ImageFont.truetype(str(Path(font_dir) / ('DejaVuSans-Bold.ttf' if bold else 'DejaVuSans.ttf')), n)
    def wrap(text, f, width):
        lines = []
        for word in text.split():
            if not lines or d.textlength(lines[-1] + ' ' + word, font=f) > width:
                lines.append(word)
            else:
                lines[-1] += ' ' + word
        if not lines or any(d.textlength(line, font=f) > width for line in lines):
            raise ValueError("Text too wide")
        return lines
    d.rounded_rectangle((60,60,1020,1290), radius=42, outline='#33445c', width=2)
    d.rectangle((92,101,105,160), fill='#f4b85e')
    d.text((128,98), 'PAPER MUG LAB', font=font(31, True), fill='#ffffff')
    d.text((129,145), 'INSIGHTS', font=font(23), fill='#9db1c9')
    chosen = None
    for size in range(76, 43, -2):
        f = font(size, True)
        lines = wrap(headline, f, 860)
        if len(lines) <= 4:
            chosen = (f, lines, size + 12)
            break
    if not chosen:
        raise ValueError("Headline too long for cover")
    f, lines, step = chosen
    y = 239
    for line in lines:
        d.text((93,y), line, font=f, fill='#ffffff')
        y += step
    # Original abstract editorial illustration: connected signals in three cards.
    for i, (x, color) in enumerate([(157,'#f4b85e'),(432,'#7fd9cd'),(707,'#a7b9f9')]):
        d.rounded_rectangle((x,735,x+214,959), radius=30, fill='#1d2b41', outline=color, width=4)
        d.ellipse((x+70,774,x+144,848), fill=color)
        d.line((x+45,889,x+169,889), fill=color, width=8)
        d.line((x+66,919,x+148,919), fill='#75859a', width=5)
        if i < 2:
            d.line((x+214,847,x+275,847), fill='#75859a', width=5)
    sub = wrap(subtitle, font(35), 860)
    if len(sub) > 2:
        raise ValueError("Subtitle too long")
    for i, line in enumerate(sub):
        d.text((93,1011+i*48), line, font=font(35), fill='#d3dfeb')
    d.line((93,1175,987,1175), fill='#33445c', width=2)
    d.text((93,1201), 'papermuglab.com', font=font(30,True), fill='#f4b85e')
    Path(path).parent.mkdir(parents=True, exist_ok=True)
    im.save(path, format='JPEG', quality=79, optimize=True, progressive=False)
    return validate(path)

if __name__ == '__main__':
    p = argparse.ArgumentParser(description=__doc__)
    p.add_argument('path')
    p.add_argument('--headline')
    p.add_argument('--subtitle')
    p.add_argument('--font-dir', default='/usr/share/fonts/truetype/dejavu')
    p.add_argument('--validate', action='store_true')
    a = p.parse_args()
    if a.validate:
        result = validate(a.path)
    else:
        if not a.headline or not a.subtitle:
            p.error('generation requires --headline and --subtitle')
        result = render(a.path, a.headline, a.subtitle, a.font_dir)
    print(json.dumps(result))
