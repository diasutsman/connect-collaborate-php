"""Layer 3 Headless E2E + H.264 MP4 Video: Bottom Nav Training slot + Deduped Top-Right Utility Drawer."""
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, resolve_local_advisor

REPO = Path(__file__).resolve().parents[2]
VIDEOS_DIR = REPO / "tests" / "artifacts" / "videos"
SHOTS_DIR = REPO / "tests" / "artifacts" / "screenshots" / "nav_training_drawer"
FFMPEG_BIN = shutil.which("ffmpeg") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffmpeg.exe"
FFPROBE_BIN = shutil.which("ffprobe") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffprobe.exe"


def test_bottom_nav_training_and_deduped_drawer_e2e_video():
    VIDEOS_DIR.mkdir(parents=True, exist_ok=True)
    SHOTS_DIR.mkdir(parents=True, exist_ok=True)
    adv = resolve_local_advisor("delvincs01@gmail.com")
    page_errors, http_500s = [], []

    with sync_playwright() as p:
        try:
            browser = p.chromium.launch(headless=True, channel="chrome")
        except Exception:
            browser = p.chromium.launch(headless=True)

        ctx = browser.new_context(
            viewport={"width": 402, "height": 874},
            record_video_dir=str(VIDEOS_DIR),
            record_video_size={"width": 402, "height": 874},
        )
        pg = ctx.new_page()
        pg.on("pageerror", lambda e: page_errors.append(str(e)))
        pg.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

        pg.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded", timeout=30000)
        pg.fill('input[name="username"]', adv["username"])
        pg.fill('input[name="password"]', adv["password"])
        with pg.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            pg.locator('button[type="submit"], input[type="submit"]').first.click()
        pg.wait_for_timeout(700)

        # 1. Home Mobile: Bottom nav slot 2 is Training -> /home/timeline
        pg.goto(f"{BASE_URL}/home", wait_until="domcontentloaded", timeout=30000)
        pg.wait_for_timeout(700)
        nav_labels = pg.eval_on_selector_all(
            ".mobile-ai-layout .cc-bottom-nav-wrap a",
            "els => els.map(e => ({nav: e.dataset.nav || '', text: e.innerText.trim(), href: e.getAttribute('href') || ''}))",
        )
        assert [n["text"] for n in nav_labels] == ["Beranda", "Training", "Scan QR", "Milestone", "Profile"], f"Unexpected nav: {nav_labels}"
        assert "/home/timeline" in nav_labels[1]["href"].lower(), f"Expected Training link to /home/timeline: {nav_labels[1]}"
        pg.screenshot(path=str(SHOTS_DIR / "01_mobile_home_bottom_nav_training.png"))

        # 2. Open Top-Right Utility Drawer: verify duplicates removed
        pg.click("#btnOpenMobileUtil")
        pg.wait_for_timeout(450)
        assert pg.locator("#ccUtilityDrawer.open").is_visible()
        drawer_items = pg.eval_on_selector_all("#ccUtilityDrawer .cc-util-item span:first-of-type", "els => els.map(e => e.innerText.trim())")
        for removed in ("Scan QR", "Project 100", "Training / Timeline"):
            assert removed not in drawer_items, f"Duplicate item still visible in drawer: {drawer_items}"
        assert drawer_items == ["Notifikasi", "Redeem Poin", "Invite / Referral", "Profil Saya", "Ubah Password", "Logout"], f"Unexpected drawer items: {drawer_items}"
        pg.screenshot(path=str(SHOTS_DIR / "02_mobile_utility_drawer_deduped.png"))
        pg.click("#btnCloseMobileUtil")
        pg.wait_for_timeout(300)

        # 3. Click Training in bottom nav -> navigates to /home/timeline with active highlight & NO back button (bottom-nav root)
        with pg.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            pg.click('.mobile-ai-layout .cc-bottom-nav-wrap a[data-nav="training"]')
        pg.wait_for_timeout(700)
        assert "/home/timeline" in pg.url.lower()
        assert pg.locator('.cc-bottom-nav-wrap a[data-nav="training"].active').is_visible()
        assert pg.locator(".cc-sec-back-btn").count() == 0, "Bottom-nav root /home/timeline must NOT render a back button"
        assert "Training & Activity" in pg.locator(".cc-sec-page-title").inner_text()
        pg.screenshot(path=str(SHOTS_DIR / "03_mobile_training_timeline_active.png"))

        # 4. Open GrowthHub (Mobile) -> Back button visible, desktop logo hidden
        pg.goto(f"{BASE_URL}/growthhub", wait_until="domcontentloaded", timeout=30000)
        pg.wait_for_timeout(600)
        gh_back = pg.locator(".gh-hero-top a.gh-mobile-back-btn")
        assert gh_back.is_visible(), "GrowthHub mobile hero must show circular .gh-mobile-back-btn"
        assert not pg.locator(".gh-hero-top .gh-desktop-brand-logo").is_visible(), "Desktop brand logo should stay hidden on mobile"
        pg.screenshot(path=str(SHOTS_DIR / "04_mobile_growthhub_back_btn.png"))
        with pg.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            gh_back.click()
        pg.wait_for_timeout(500)
        assert "/home" in pg.url.lower()

        webm_path = Path(pg.video.path())
        ctx.close()

        # 5. Desktop (1440x900) GrowthHub -> Back button MUST be hidden, original brand logo visible
        ctx_d = browser.new_context(viewport={"width": 1440, "height": 900})
        dp = ctx_d.new_page()
        dp.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded", timeout=30000)
        dp.fill('input[name="username"]', adv["username"])
        dp.fill('input[name="password"]', adv["password"])
        with dp.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            dp.locator('button[type="submit"], input[type="submit"]').first.click()
        dp.goto(f"{BASE_URL}/growthhub", wait_until="domcontentloaded", timeout=30000)
        dp.wait_for_timeout(600)
        assert not dp.locator(".gh-hero-top a.gh-mobile-back-btn").is_visible(), "GrowthHub desktop MUST NOT show mobile back button"
        assert dp.locator(".gh-hero-top .gh-desktop-brand-logo").is_visible(), "GrowthHub desktop MUST keep original brand logo"
        dp.screenshot(path=str(SHOTS_DIR / "05_desktop_growthhub_no_back_btn.png"))
        ctx_d.close()
        browser.close()

    real_errors = [e for e in page_errors if "iCheck" not in e and "reading 'prototype'" not in e]
    assert not real_errors, f"Uncaught JS errors: {real_errors}"
    assert not http_500s, f"HTTP 500 responses: {http_500s}"

    out_mp4 = VIDEOS_DIR / "connect_collaborate_nav_training_drawer_e2e.mp4"
    subprocess.run(
        [
            FFMPEG_BIN, "-y", "-i", str(webm_path),
            "-vf", "scale=720:1280:force_original_aspect_ratio=decrease,pad=720:1280:(ow-iw)/2:(oh-ih)/2:color=#111318,fps=25",
            "-c:v", "libx264", "-preset", "fast", "-crf", "22", "-pix_fmt", "yuv420p", "-movflags", "+faststart", "-an",
            str(out_mp4),
        ],
        check=True,
        capture_output=True,
    )
    webm_path.unlink(missing_ok=True)
    dur = float(
        subprocess.run(
            [FFPROBE_BIN, "-v", "error", "-show_entries", "format=duration", "-of", "default=noprint_wrappers=1:nokey=1", str(out_mp4)],
            capture_output=True, text=True, check=True,
        ).stdout.strip() or "0"
    )
    assert out_mp4.exists() and dur > 0
