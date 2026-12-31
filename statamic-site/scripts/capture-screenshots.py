#!/usr/bin/env python3
"""Capture full-page legacy/Statamic comparisons for TICKET-003.

Requires Playwright Chromium and Pillow outside the project, for example:
  python3 -m pip install --target /tmp/hbbk-python playwright pillow
  PYTHONPATH=/tmp/hbbk-python PLAYWRIGHT_BROWSERS_PATH=/tmp/hbbk-browser \
    python3 -m playwright install chromium
  PYTHONPATH=/tmp/hbbk-python PLAYWRIGHT_BROWSERS_PATH=/tmp/hbbk-browser \
    python3 statamic-site/scripts/capture-screenshots.py

The Statamic server must run on 127.0.0.1:8899 and the untouched legacy
site on 127.0.0.1:8900. Matomo and Turnstile are blocked during capture.
"""

from pathlib import Path
import json
import os
import time
from PIL import Image, ImageDraw, ImageFont
from playwright.sync_api import sync_playwright

PROJECT = Path(__file__).resolve().parents[2]
OUTPUT = PROJECT / "docs" / "t03-screenshots"
RAW = Path("/tmp/hbbk-t03-raw")
NEW_BASE = "http://127.0.0.1:8899"
OLD_BASE = "http://127.0.0.1:8900"
PAGES = [
    "index", "begegnung", "beratung", "bibliothek", "bildung", "esoterik",
    "ethik", "extremismus", "events", "events-archiv", "events-buchen",
    "kritisches-denken", "lebenssinn", "mitglied-werden", "okkultismus",
    "pseudomedizin", "pseudopaedagogik", "pseudowissenschaft", "religion",
    "sekten", "spiritualitaet", "stellen", "team", "themen", "touren",
    "verschwoerungsideologie", "werte",
]
VIEWPORTS = {
    "desktop": {"width": 1440, "height": 1000, "compare_width": 720},
    "mobile": {"width": 390, "height": 844, "compare_width": 390},
}


def url(base, slug):
    return base + ("/" if slug == "index" else "/" + slug)


def capture(page, slug, legacy, viewport):
    target_slug = "events" if legacy and slug in {"events-archiv", "events-buchen"} else slug
    page.goto(url(OLD_BASE if legacy else NEW_BASE, target_slug),
              wait_until="domcontentloaded", timeout=45000)
    if legacy and slug in {"events-archiv", "events-buchen"}:
        tab = "past-events" if slug == "events-archiv" else "book-events"
        page.locator(f'button[data-tab="{tab}"]').click()
    try:
        page.wait_for_function(
            "getComputedStyle(document.querySelector('header')).position === 'fixed'",
            timeout=10000,
        )
    except Exception:
        pass
    page.wait_for_timeout(1800)
    dimensions = page.evaluate(
        "({title: document.title, width: window.innerWidth, "
        "scrollWidth: document.documentElement.scrollWidth, "
        "scrollHeight: document.documentElement.scrollHeight})"
    )
    path = RAW / f"{slug}-{viewport}-{'alt' if legacy else 'new'}.png"
    page.screenshot(path=str(path), full_page=True)
    return path, dimensions


def font(size):
    try:
        return ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf", size)
    except OSError:
        return ImageFont.load_default()


def compose(slug, viewport, old_path, new_path, compare_width):
    old = Image.open(old_path).convert("RGB")
    new = Image.open(new_path).convert("RGB")
    resized = []
    for image in (old, new):
        if image.width != compare_width:
            height = round(image.height * compare_width / image.width)
            image = image.resize((compare_width, height), Image.Resampling.LANCZOS)
        resized.append(image)
    old, new = resized
    label_height = 42
    gap = 20
    chunk_height = 12000
    max_height = max(old.height, new.height)
    parts = (max_height + chunk_height - 1) // chunk_height
    targets = []
    for start in range(0, max_height, chunk_height):
        part = start // chunk_height + 1
        suffix = "" if part == 1 else f"-{part}"
        target = OUTPUT / f"{slug}-{viewport}{suffix}.jpg"
        height = min(chunk_height, max_height - start)
        canvas = Image.new("RGB", (old.width + new.width + gap, height + label_height), "white")
        draw = ImageDraw.Draw(canvas)
        label = f" (Teil {part}/{parts})" if parts > 1 else ""
        draw.text((8, 10), "Altsite" + label, fill="black", font=font(20))
        draw.text((old.width + gap + 8, 10), "Statamic" + label, fill="black", font=font(20))
        if start < old.height:
            crop = old.crop((0, start, old.width, min(start + chunk_height, old.height)))
            canvas.paste(crop, (0, label_height))
        if start < new.height:
            crop = new.crop((0, start, new.width, min(start + chunk_height, new.height)))
            canvas.paste(crop, (old.width + gap, label_height))
        canvas.save(target, "JPEG", quality=88, optimize=True)
        targets.append(target)
    return targets, old.height, new.height


def existing_dimensions(path):
    with Image.open(path) as image:
        return {
            "title": "",
            "width": image.width,
            "scrollWidth": image.width,
            "scrollHeight": image.height,
        }


def main():
    OUTPUT.mkdir(parents=True, exist_ok=True)
    RAW.mkdir(parents=True, exist_ok=True)
    report = {"pages": [], "viewports": VIEWPORTS, "blocked": ["Matomo", "Turnstile"]}
    with sync_playwright() as playwright:
        browser = playwright.chromium.launch(headless=True, args=["--no-sandbox"])
        for viewport, settings in VIEWPORTS.items():
            context = browser.new_context(
                viewport={"width": settings["width"], "height": settings["height"]},
                device_scale_factor=1,
            )
            context.route("https://cdn.matomo.cloud/**", lambda route: route.abort())
            context.route("https://hbbk.matomo.cloud/**", lambda route: route.abort())
            context.route("https://challenges.cloudflare.com/**", lambda route: route.abort())
            page = context.new_page()
            errors = []
            page.on("pageerror", lambda error: errors.append(str(error)))
            for slug in PAGES:
                started = time.monotonic()
                old_path = RAW / f"{slug}-{viewport}-alt.png"
                new_path = RAW / f"{slug}-{viewport}-new.png"
                if os.environ.get("HBBK_RESUME") == "1" and old_path.exists() and new_path.exists():
                    old_dimensions = existing_dimensions(old_path)
                    new_dimensions = existing_dimensions(new_path)
                else:
                    old_path, old_dimensions = capture(page, slug, True, viewport)
                    new_path, new_dimensions = capture(page, slug, False, viewport)
                targets, old_height, new_height = compose(
                    slug, viewport, old_path, new_path, settings["compare_width"]
                )
                item = {
                    "slug": slug,
                    "viewport": viewport,
                    "images": [str(target.relative_to(PROJECT)) for target in targets],
                    "alt": old_dimensions,
                    "new": new_dimensions,
                    "alt_scaled_height": old_height,
                    "new_scaled_height": new_height,
                    "seconds": round(time.monotonic() - started, 2),
                }
                report["pages"].append(item)
                print(f"{viewport:7} {slug:25} {old_dimensions['scrollWidth']}x{old_dimensions['scrollHeight']} / "
                      f"{new_dimensions['scrollWidth']}x{new_dimensions['scrollHeight']} -> "
                      f"{', '.join(target.name for target in targets)}", flush=True)
            report[f"{viewport}_js_errors"] = errors
            context.close()
        browser.close()
    (OUTPUT / "index.json").write_text(
        json.dumps(report, ensure_ascii=False, indent=2) + "\n", encoding="utf-8"
    )
    print(f"Captured {len(report['pages'])} comparisons in {OUTPUT}", flush=True)


if __name__ == "__main__":
    main()
