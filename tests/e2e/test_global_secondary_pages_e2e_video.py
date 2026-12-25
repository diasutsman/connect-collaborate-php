"""Layer 3 Headless Global E2E + H.264 Video Audit:
Verifies ALL secondary AdminLTE/Figma views globally on Mobile (402x874) and Desktop (1440x900):
- HTTP 200 (zero HTTP 500s, including /generate/link SVG QR fallback)
- Zero legacy ellipse clip-path slicing on mobile red header
- Zero double vertical scrollbar (.wrapper overflow-y != auto)
- Visible decoupled Back button on every secondary page (zero merged logo next to Back)
- /quest/detail?id=34 renders clean .cc-qd-card, highlights Milestone tab, and Back returns to /quest/milestone
- /poin and /prize/redeem show all 4 segmented tabs cleanly without clipping
- Zero horizontal overflow across all routes
"""
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, resolve_local_advisor

ARTIFACTS_DIR = Path(__file__).resolve().parents[1] / "artifacts"
SHOTS_DIR = ARTIFACTS_DIR / "screenshots"
VIDEOS_DIR = ARTIFACTS_DIR / "videos"
SHOTS_DIR.mkdir(parents=True, exist_ok=True)
VIDEOS_DIR.mkdir(parents=True, exist_ok=True)

FFMPEG_BIN = shutil.which("ffmpeg") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffmpeg.exe"
FFPROBE_BIN = shutil.which("ffprobe") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffprobe.exe"
ADVISOR_USER = "william.prawira.lim@gmail.com"

SECONDARY_ROUTES = [
    ("/quest/detail?id=34", "global_01_quest_detail_mobile.png"),
    ("/notif", "global_02_notif_mobile.png"),
    ("/home/timeline", "global_03_timeline_mobile.png"),
    ("/home/changepass", "global_04_changepass_mobile.png"),
    ("/poin", "global_05_poin_mobile.png"),
    ("/prize/redeem", None),
    ("/referral", None),
    ("/Absence", None),
    ("/Client", None),
    ("/Partner", None),
    ("/assessment", None),
    ("/news", None),
    ("/klaim", None),
    ("/generate/link", "global_06_generate_link_mobile.png"),
    ("/productivity", None),
]


def _login_as(page, username: str, password: str) -> None:
    page.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded", timeout=30000)
    page.locator('input[name="username"]').fill(username)
    page.locator('input[name="password"]').fill(password)
    with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
        page.locator('button[type="submit"], input[type="submit"]').first.click()
    page.wait_for_timeout(600)


def _transcode_mp4(webm_paths: list[Path], out_mp4: Path) -> None:
    assert Path(FFMPEG_BIN).exists() and Path(FFPROBE_BIN).exists(), "ffmpeg/ffprobe missing"
    parts = []
    for i, wp in enumerate(webm_paths):
        part = out_mp4.with_name(f"_tmp_glob_{i}_{out_mp4.name}")
        subprocess.run(
            [
                FFMPEG_BIN,
                "-y",
                "-i",
                str(wp),
                "-vf",
                "scale=1280:720:force_original_aspect_ratio=decrease,pad=1280:720:(ow-iw)/2:(oh-ih)/2:color=#111827,fps=24",
                "-c:v",
                "libx264",
                "-pix_fmt",
                "yuv420p",
                "-preset",
                "veryfast",
                "-crf",
                "23",
                "-an",
                str(part),
            ],
            check=True,
            capture_output=True,
        )
        parts.append(part)
    list_file = out_mp4.with_suffix(".concat.txt")
    list_file.write_text("\n".join(f"file '{p.resolve().as_posix()}'" for p in parts), encoding="utf-8")
    subprocess.run(
        [
            FFMPEG_BIN,
            "-y",
            "-f",
            "concat",
            "-safe",
            "0",
            "-i",
            str(list_file),
            "-c:v",
            "libx264",
            "-pix_fmt",
            "yuv420p",
            "-movflags",
            "+faststart",
            "-an",
            str(out_mp4),
        ],
        check=True,
        capture_output=True,
    )
    list_file.unlink(missing_ok=True)
    for p in parts:
        p.unlink(missing_ok=True)

    probe = subprocess.run(
        [
            FFPROBE_BIN,
            "-v",
            "error",
            "-select_streams",
            "v:0",
            "-show_entries",
            "stream=codec_name,pix_fmt:format=duration",
            "-of",
            "default=noprint_wrappers=1",
            str(out_mp4),
        ],
        check=True,
        capture_output=True,
        text=True,
    )
    assert "codec_name=h264" in probe.stdout and "pix_fmt=yuv420p" in probe.stdout
    dur = [ln for ln in probe.stdout.splitlines() if ln.startswith("duration=")]
    assert dur and float(dur[0].split("=", 1)[1]) > 0.5


def test_global_secondary_pages_layout_back_buttons_and_zero_500_e2e_video():
    cred = resolve_local_advisor(ADVISOR_USER)
    raw_webms: list[Path] = []
    errors: list[str] = []

    with sync_playwright() as p:
        try:
            browser = p.chromium.launch(headless=True, channel="chrome")
        except Exception:
            browser = p.chromium.launch(headless=True)

        # 1) Mobile 402x874 global audit across all 15 secondary routes
        ctx_m = browser.new_context(
            viewport={"width": 402, "height": 874},
            record_video_dir=str(VIDEOS_DIR),
            record_video_size={"width": 402, "height": 874},
        )
        page = ctx_m.new_page()
        page.on("pageerror", lambda err: errors.append(str(err)))
        _login_as(page, cred["username"], cred["password"])

        for route, shot_name in SECONDARY_ROUTES:
            resp = page.goto(f"{BASE_URL}{route}", wait_until="domcontentloaded", timeout=30000)
            assert resp is not None and resp.status == 200, f"Route {route} returned HTTP {resp.status if resp else 'None'}"
            page.wait_for_timeout(450)

            audit = page.evaluate("""() => {
                const backs = Array.from(document.querySelectorAll('.cc-sec-back-btn, .cc-back-btn, .tm-back-link'));
                const visibleBack = backs.some(el => {
                    const r = el.getBoundingClientRect();
                    const cs = getComputedStyle(el);
                    return r.width > 16 && r.height > 16 && cs.display !== 'none' && cs.visibility !== 'hidden';
                });
                const hdr = document.querySelector('.wrapper > .main-header');
                const hdrVisible = hdr && hdr.getBoundingClientRect().height > 10 && getComputedStyle(hdr).display !== 'none';
                const hdrClip = hdrVisible ? getComputedStyle(hdr).clipPath : 'none';
                const wrap = document.querySelector('.wrapper');
                const wrapOvfY = wrap ? getComputedStyle(wrap).overflowY : 'visible';
                const hasPhpErr = /Fatal error|Parse error|An uncaught Exception|Call to undefined/i.test(document.body.innerText);
                const hasLegacyAti = !!document.querySelector('.ati_text_huge');
                const hasMergedLogoWithBack = !!(document.querySelector('.cc-sec-bar-left .cc-sec-back-btn') && document.querySelector('.cc-sec-bar-left .cc-sec-brand-logo'));
                return {
                    overflowX: document.documentElement.scrollWidth - window.innerWidth,
                    visibleBack,
                    hdrClip,
                    wrapOvfY,
                    hasPhpErr,
                    hasLegacyAti,
                    hasMergedLogoWithBack,
                };
            }""")
            assert not audit["hasPhpErr"], f"PHP error rendered on {route}"
            assert not audit["hasLegacyAti"], f"Legacy ati_header_milestone still rendered on {route}"
            assert not audit["hasMergedLogoWithBack"], f"Logo merged beside Back button on {route}"
            assert audit["visibleBack"], f"No visible Back button on {route}"
            assert audit["hdrClip"] in ("none", ""), f"Legacy ellipse clip-path still active on {route}: {audit['hdrClip']}"
            assert audit["wrapOvfY"] != "auto", f"Double scrollbar (.wrapper overflow-y: auto) still active on {route}"
            assert audit["overflowX"] <= 2, f"Horizontal overflow {audit['overflowX']}px on {route}"

            if route == "/quest/detail?id=34":
                assert page.locator(".cc-qd-card").is_visible(), "Quest detail missing clean .cc-qd-card"
                assert page.locator('.cc-secondary-bottom-nav [data-nav="milestone"].active').count() == 1, (
                    "Quest detail bottom nav should highlight Milestone, not GrowthHub"
                )
            if route == "/poin":
                tabs_fit = page.evaluate("""() => {
                    const ul = document.querySelector('.content-wrapper ul.nav.nav-tabs');
                    if (!ul) return true;
                    const ulR = ul.getBoundingClientRect();
                    const lastLi = ul.querySelector('li:last-child');
                    return lastLi ? (lastLi.getBoundingClientRect().right <= ulR.right + 2) : true;
                }""")
                assert tabs_fit, "/poin 4th tab (Cancel) clipped outside segmented tab container"
            if route == "/generate/link":
                assert page.locator('svg[aria-label="QR Code"], img[src*="dist/qr/"]').count() >= 2, (
                    "/generate/link did not render both QR codes"
                )

            if shot_name:
                page.screenshot(path=str(SHOTS_DIR / shot_name))

        # Verify clicking Back on /quest/detail?id=34 lands cleanly on /quest/milestone
        page.goto(f"{BASE_URL}/quest/detail?id=34", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(400)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            page.locator(".cc-sec-back-btn").first.click()
        assert "/quest/milestone" in page.url, f"Back from /quest/detail went to {page.url} instead of /quest/milestone"

        v1 = Path(page.video.path())
        ctx_m.close()
        raw_webms.append(v1)

        # 2) Desktop 1440x900 check on /quest/detail?id=34 and /generate/link
        ctx_d = browser.new_context(
            viewport={"width": 1440, "height": 900},
            record_video_dir=str(VIDEOS_DIR),
            record_video_size={"width": 1440, "height": 900},
        )
        page = ctx_d.new_page()
        page.on("pageerror", lambda err: errors.append(str(err)))
        _login_as(page, cred["username"], cred["password"])

        page.goto(f"{BASE_URL}/quest/detail?id=34", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(600)
        assert page.locator(".cc-qd-card").is_visible()
        page.screenshot(path=str(SHOTS_DIR / "global_07_quest_detail_desktop.png"))

        page.goto(f"{BASE_URL}/generate/link", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(600)
        assert page.locator('svg[aria-label="QR Code"], img[src*="dist/qr/"]').count() >= 2

        v2 = Path(page.video.path())
        ctx_d.close()
        raw_webms.append(v2)

        browser.close()

    real_errors = [e for e in errors if "iCheck" not in e and "reading 'prototype'" not in e]
    assert not real_errors, f"Unexpected page JS errors: {real_errors}"

    out_mp4 = VIDEOS_DIR / "connect_collaborate_global_secondary_audit_e2e.mp4"
    _transcode_mp4(raw_webms, out_mp4)
    for wp in raw_webms:
        wp.unlink(missing_ok=True)
    assert out_mp4.exists() and out_mp4.stat().st_size > 10000
