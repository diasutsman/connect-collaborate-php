"""Layer 3 Headless E2E + H.264 MP4: Global Figma outlined inputs on legacy forms (caret, focus ring, select chevron, mobile + desktop)."""
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, resolve_local_advisor

REPO = Path(__file__).resolve().parents[2]
VIDEOS_DIR = REPO / "tests" / "artifacts" / "videos"
SHOTS_DIR = REPO / "tests" / "artifacts" / "screenshots" / "global_forms"
FFMPEG_BIN = shutil.which("ffmpeg") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffmpeg.exe"
FFPROBE_BIN = shutil.which("ffprobe") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffprobe.exe"

ROUTES = ("productivity/add_prospect", "productivity/add_alteration", "klaim")

FIELD_PROBE = """el => {
  const s = getComputedStyle(el);
  const r = el.getBoundingClientRect();
  return {
    caret: s.caretColor, radius: s.borderTopLeftRadius, style: s.borderTopStyle,
    borderColor: s.borderTopColor, bg: s.backgroundColor, font: s.fontFamily,
    color: s.color, shadow: s.boxShadow, h: r.height, w: r.width, appearance: s.appearance,
    bgImage: s.backgroundImage
  };
}"""


def _concat(webms, out_mp4):
    parts = []
    for i, wm in enumerate(webms):
        seg = out_mp4.parent / f"_gf_seg_{i}.mp4"
        subprocess.run(
            [FFMPEG_BIN, "-y", "-i", str(wm),
             "-vf", "scale=1280:800:force_original_aspect_ratio=decrease,pad=1280:800:(ow-iw)/2:(oh-ih)/2:color=#111318,fps=25",
             "-c:v", "libx264", "-preset", "fast", "-crf", "23", "-pix_fmt", "yuv420p", "-an", str(seg)],
            check=True, capture_output=True,
        )
        parts.append(seg)
    lst = out_mp4.parent / "_gf_concat.txt"
    lst.write_text("\n".join(f"file '{p.as_posix()}'" for p in parts), encoding="utf-8")
    subprocess.run(
        [FFMPEG_BIN, "-y", "-f", "concat", "-safe", "0", "-i", str(lst),
         "-c:v", "libx264", "-pix_fmt", "yuv420p", "-movflags", "+faststart", str(out_mp4)],
        check=True, capture_output=True,
    )
    lst.unlink(missing_ok=True)
    for s in parts:
        s.unlink(missing_ok=True)


def test_global_figma_inputs_on_legacy_forms_e2e_video():
    VIDEOS_DIR.mkdir(parents=True, exist_ok=True)
    SHOTS_DIR.mkdir(parents=True, exist_ok=True)
    adv = resolve_local_advisor("delvincs01@gmail.com")
    webms, page_errors, http_500s = [], [], []

    with sync_playwright() as p:
        try:
            browser = p.chromium.launch(headless=True, channel="chrome")
        except Exception:
            browser = p.chromium.launch(headless=True)

        for vw, vh, tag in ((402, 874, "mobile"), (1440, 900, "desktop")):
            ctx = browser.new_context(viewport={"width": vw, "height": vh}, record_video_dir=str(VIDEOS_DIR), record_video_size={"width": vw, "height": vh})
            pg = ctx.new_page()
            pg.on("pageerror", lambda e: page_errors.append(str(e)))
            pg.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

            pg.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded")
            pg.fill('input[name="username"]', adv["username"])
            pg.fill('input[name="password"]', adv["password"])
            with pg.expect_navigation(wait_until="domcontentloaded"):
                pg.locator('button[type="submit"], input[type="submit"]').first.click()

            for route in ROUTES:
                pg.goto(f"{BASE_URL}/{route}", wait_until="domcontentloaded")
                pg.wait_for_timeout(500)
                field = pg.locator("input.form__input[type=text]:visible").first
                assert field.count() == 1, f"No legacy text field on {route}"
                field.scroll_into_view_if_needed()

                idle = field.evaluate(FIELD_PROBE)
                assert idle["style"] == "solid" and idle["radius"] == "14px", f"{route}: not outlined pill {idle}"
                assert idle["bg"] == "rgb(255, 255, 255)" and "Montserrat" in idle["font"], f"{route}: {idle}"
                assert idle["h"] >= 46 and idle["borderColor"] == "rgb(217, 217, 217)", f"{route}: {idle}"

                field.click()
                pg.keyboard.type("Budi Santoso", delay=40)
                pg.wait_for_timeout(250)
                foc = field.evaluate(FIELD_PROBE)
                assert foc["caret"] == "rgb(0, 0, 0)", f"{route}: caret not solid black {foc}"
                assert foc["borderColor"] == "rgb(189, 3, 6)" and "rgba(189, 3, 6, 0.12)" in foc["shadow"], f"{route}: focus ring missing {foc}"
                assert foc["color"] == "rgb(17, 17, 17)", f"{route}: text color {foc}"
                assert field.input_value() == "Budi Santoso"
                if tag == "mobile":
                    form_w = field.evaluate("el => (el.closest('form') || el.closest('.content') || el.parentElement).getBoundingClientRect().width")
                    assert foc["w"] >= form_w * 0.8, f"{route}: field not full width on mobile ({foc['w']} vs form {form_w})"
                assert pg.evaluate("document.documentElement.scrollWidth - innerWidth") <= 2, f"{route}: horizontal overflow"
                pg.screenshot(path=str(SHOTS_DIR / f"{tag}_{route.replace('/', '_')}_focus.png"))

            # Native select on Add Prospect: custom chevron, no OS grey fill
            pg.goto(f"{BASE_URL}/productivity/add_prospect", wait_until="domcontentloaded")
            sel = pg.locator('select[name="gender"]')
            sel.scroll_into_view_if_needed()
            s_info = sel.evaluate(FIELD_PROBE)
            assert s_info["appearance"] == "none" and "svg" in s_info["bgImage"], f"select chevron missing {s_info}"
            assert s_info["bg"] == "rgb(255, 255, 255)" and s_info["radius"] == "14px", f"select surface {s_info}"
            sel.select_option("F")
            pg.screenshot(path=str(SHOTS_DIR / f"{tag}_add_prospect_select.png"))

            webms.append(Path(pg.video.path()))
            ctx.close()
        browser.close()

    real = [e for e in page_errors if "iCheck" not in e and "reading 'prototype'" not in e and "Highcharts" not in e]
    assert not real, f"JS errors: {real}"
    assert not http_500s, f"HTTP 500: {http_500s}"

    out = VIDEOS_DIR / "connect_collaborate_global_form_inputs_e2e.mp4"
    _concat(webms, out)
    for w in webms:
        w.unlink(missing_ok=True)
    dur = float(subprocess.run([FFPROBE_BIN, "-v", "error", "-show_entries", "format=duration", "-of", "default=noprint_wrappers=1:nokey=1", str(out)],
                               capture_output=True, text=True, check=True).stdout.strip() or 0)
    assert dur > 0
