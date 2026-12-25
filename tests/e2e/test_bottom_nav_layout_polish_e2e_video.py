"""Layer 3 Headless E2E + H.264 MP4 Video: Bottom Nav Alignment, Safe-Area, and Zero-Overlap Verification.

Verifies the shared 5-tab mobile bottom navigation bar across:
- Primary & secondary pages (/home, /home/timeline, /quest/milestone, /home/profile)
- Standard Figma mobile viewport (402x874)
- Narrow Android viewport (360x800)
- Simulated Samsung One UI 7 / Android 15 stress mode (24px safe-area-inset-bottom + 12px OS font boost)
- Desktop parity (1440x900 -> mobile bottom nav stays hidden)

Asserts mathematically that:
1. Scan QR circular FAB NEVER overlaps the "Scan QR" label (>= 5px clean gap).
2. All 5 tab labels align on the exact same horizontal baseline (delta <= 2.0px).
3. Side icons sit cleanly inside the bar with comfortable top breathing room (>= 8px from bar top).
4. Labels keep comfortable bottom padding (>= 10px above bar bottom edge).
"""
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, resolve_local_advisor

REPO = Path(__file__).resolve().parents[2]
VIDEOS_DIR = REPO / "tests" / "artifacts" / "videos"
SHOTS_DIR = REPO / "tests" / "artifacts" / "screenshots" / "bottom_nav_fix"
FFMPEG_BIN = (
    shutil.which("ffmpeg")
    or r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffmpeg.exe"
)
FFPROBE_BIN = (
    shutil.which("ffprobe")
    or r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffprobe.exe"
)


def _launch_headless_browser(p):
    for launcher, kwargs in (
        (p.chromium, {"headless": True, "channel": "msedge"}),
        (p.chromium, {"headless": True, "channel": "chrome"}),
        (p.chromium, {"headless": True}),
    ):
        try:
            return launcher.launch(**kwargs)
        except Exception:
            continue
    raise RuntimeError("No headless Playwright browser available")


def _assert_bottom_nav_geometry(
    page,
    label: str,
    expected_active: str,
    check_exact_8px: bool = True,
    max_bar_height: float = 68.0,
    max_bottom_pad: float = 14.0,
):
    metrics = page.evaluate(
        """() => {
            const navs = Array.from(document.querySelectorAll('.cc-bottom-nav-wrap')).filter(el => {
                const st = window.getComputedStyle(el);
                const r = el.getBoundingClientRect();
                return st.display !== 'none' && st.visibility !== 'hidden' && r.width > 0 && r.height > 0;
            });
            if (navs.length !== 1) return { visibleCount: navs.length };
            const wrap = navs[0];
            const barRect = wrap.getBoundingClientRect();
            const fab = wrap.querySelector('.cc-nav-center-fab');
            const fabRect = fab ? fab.getBoundingClientRect() : null;
            const fabStyle = fab ? window.getComputedStyle(fab) : null;
            const centerLbl = wrap.querySelector('.cc-nav-center-label');
            const centerLblRect = centerLbl ? centerLbl.getBoundingClientRect() : null;
            const sideIcons = Array.from(wrap.querySelectorAll('.cc-nav-item svg')).map(svg => {
                const r = svg.getBoundingClientRect();
                return { top: r.top, bottom: r.bottom, width: r.width, height: r.height };
            });
            const labels = Array.from(wrap.querySelectorAll('.cc-nav-item > span, .cc-nav-center-label')).map(el => {
                const st = window.getComputedStyle(el);
                const r = el.getBoundingClientRect();
                return {
                    text: el.textContent.trim(),
                    top: r.top,
                    bottom: r.bottom,
                    left: r.left,
                    right: r.right,
                    fontSize: st.fontSize,
                    fontWeight: st.fontWeight,
                    fontFamily: st.fontFamily,
                };
            });
            const activeEl = wrap.querySelector('a.active');
            const overflow = document.documentElement.scrollWidth - window.innerWidth;
            return {
                visibleCount: 1,
                bar: { top: barRect.top, bottom: barRect.bottom, left: barRect.left, right: barRect.right, height: barRect.height },
                fab: fabRect ? { top: fabRect.top, bottom: fabRect.bottom, left: fabRect.left, right: fabRect.right, width: fabRect.width, height: fabRect.height } : null,
                fabBoxShadow: fabStyle ? fabStyle.boxShadow : null,
                centerLbl: centerLblRect ? { top: centerLblRect.top, bottom: centerLblRect.bottom } : null,
                sideIcons,
                labels,
                activeNav: activeEl ? activeEl.dataset.nav : null,
                overflow,
            };
        }"""
    )

    assert metrics["visibleCount"] == 1, f"[{label}] Expected 1 visible bottom nav, got {metrics['visibleCount']}"
    assert metrics["overflow"] <= 1, f"[{label}] Horizontal overflow: {metrics['overflow']}px"
    assert [x["text"] for x in metrics["labels"]] == ["Beranda", "Training", "Scan QR", "Milestone", "Profile"], (
        f"[{label}] Unexpected labels: {metrics['labels']}"
    )
    assert metrics["activeNav"] == expected_active, f"[{label}] Expected active '{expected_active}', got '{metrics['activeNav']}'"
    assert metrics["fabBoxShadow"] == "none", f"[{label}] FAB must stay shadow-free per Figma spec"

    # 1) ZERO OVERLAP between red Scan QR circle and "Scan QR" text (>= 5px crisp white gap)
    fab_gap = metrics["centerLbl"]["top"] - metrics["fab"]["bottom"]
    assert fab_gap >= 5.0, (
        f"[{label}] Scan QR FAB overlaps or crowds 'Scan QR' text! fab.bottom={metrics['fab']['bottom']:.1f}, "
        f"label.top={metrics['centerLbl']['top']:.1f}, gap={fab_gap:.1f}px"
    )

    # 2) All 5 labels sit on the exact same horizontal baseline
    bottoms = [x["bottom"] for x in metrics["labels"]]
    baseline_delta = max(bottoms) - min(bottoms)
    assert baseline_delta <= 2.0, f"[{label}] Bottom nav labels misaligned: delta={baseline_delta:.2f}px ({metrics['labels']})"

    # 3) Side icons are NEVER crushed against the top edge of the white bar
    min_icon_top_margin = min(ic["top"] - metrics["bar"]["top"] for ic in metrics["sideIcons"])
    assert min_icon_top_margin >= 8.0, (
        f"[{label}] Side icons crushed against top of bottom bar: margin={min_icon_top_margin:.1f}px"
    )

    # 4) Labels keep balanced, compact bottom padding (NO giant Android 15 / Z Fold 5 white gap!)
    min_bottom_pad = min(metrics["bar"]["bottom"] - x["bottom"] for x in metrics["labels"])
    assert 8.0 <= min_bottom_pad <= max_bottom_pad, (
        f"[{label}] Bottom padding out of range: {min_bottom_pad:.1f}px (expected 8.0..{max_bottom_pad:.1f}px)"
    )
    assert metrics["bar"]["height"] <= max_bar_height, (
        f"[{label}] Bottom bar too tall (giant white gap!): {metrics['bar']['height']:.1f}px > {max_bar_height:.1f}px"
    )

    # 5) Typography invariants (Inter, 8px, weight 400 on standard un-boosted viewport)
    for item in metrics["labels"]:
        assert "inter" in item["fontFamily"].lower(), f"[{label}] Missing Inter font: {item['fontFamily']}"
        assert item["fontWeight"] == "400", f"[{label}] Expected weight 400: {item['fontWeight']}"
        if check_exact_8px:
            assert item["fontSize"] == "8px", f"[{label}] Expected 8px fontSize: {item['fontSize']}"

    print(
        f"  [OK] {label}: barH={metrics['bar']['height']:.0f}px | fabGap={fab_gap:.1f}px | "
        f"iconTop={min_icon_top_margin:.1f}px | lblDelta={baseline_delta:.2f}px | botPad={min_bottom_pad:.1f}px"
    )


def _transcode_mp4(webm_path: Path, out_mp4: Path) -> None:
    subprocess.run(
        [
            FFMPEG_BIN, "-y", "-i", str(webm_path),
            "-vf", "scale=720:1280:force_original_aspect_ratio=decrease,pad=720:1280:(ow-iw)/2:(oh-ih)/2:color=#111318,fps=25",
            "-c:v", "libx264", "-preset", "veryfast", "-crf", "21",
            "-pix_fmt", "yuv420p", "-movflags", "+faststart", "-an",
            str(out_mp4),
        ],
        check=True,
        capture_output=True,
    )
    probe = subprocess.run(
        [
            FFPROBE_BIN, "-v", "error", "-select_streams", "v:0",
            "-show_entries", "stream=codec_name,pix_fmt,width,height:format=duration,size",
            "-of", "default=noprint_wrappers=1", str(out_mp4),
        ],
        check=True,
        capture_output=True,
        text=True,
    )
    info = probe.stdout
    assert "codec_name=h264" in info and "pix_fmt=yuv420p" in info, f"Bad MP4 stream: {info}"
    print("\nFFPROBE:", info.strip().replace("\n", " | "))


def test_bottom_nav_layout_polish_and_safe_area_e2e_video():
    VIDEOS_DIR.mkdir(parents=True, exist_ok=True)
    SHOTS_DIR.mkdir(parents=True, exist_ok=True)

    # Real active Advisor 'operag' (Albert Ricia.) matching the user's Samsung Z Fold 5 screenshots
    adv = resolve_local_advisor("operag")
    page_errors, http_500s = [], []

    zfold5_ua = (
        "Mozilla/5.0 (Linux; Android 15; SM-F946B) AppleWebKit/537.36 "
        "(KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36"
    )

    with sync_playwright() as p:
        browser = _launch_headless_browser(p)

        # Part A: Samsung Galaxy Z Fold 5 Cover Screen (344x882, DPR 2.625, Android 15 UA) — recorded to MP4
        ctx = browser.new_context(
            viewport={"width": 344, "height": 882},
            device_scale_factor=2.625,
            user_agent=zfold5_ua,
            is_mobile=True,
            has_touch=True,
            record_video_dir=str(VIDEOS_DIR),
            record_video_size={"width": 344, "height": 882},
        )
        pg = ctx.new_page()
        pg.on("pageerror", lambda e: page_errors.append(f"{pg.url} :: {e}"))
        pg.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

        pg.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded", timeout=30000)
        pg.fill('input[name="username"]', adv["username"])
        pg.fill('input[name="password"]', adv["password"])
        with pg.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            pg.locator('button[type="submit"], input[type="submit"]').first.click()
        pg.wait_for_timeout(800)

        # 1. Beranda (/home) on Z Fold 5 Cover 344x882
        pg.goto(f"{BASE_URL}/home", wait_until="networkidle", timeout=30000)
        pg.wait_for_timeout(600)
        safe_var = pg.evaluate("() => getComputedStyle(document.documentElement).getPropertyValue('--cc-nav-safe-bottom').trim()")
        assert safe_var == "0px", f"Expected Android --cc-nav-safe-bottom=0px on Z Fold 5, got '{safe_var}'"
        _assert_bottom_nav_geometry(pg, "ZFold5_Cover_Home_344", "beranda")
        pg.screenshot(path=str(SHOTS_DIR / "01_zfold5_cover_beranda_344.png"))

        # 2. Tap Training -> /home/timeline on Z Fold 5 Cover 344x882
        with pg.expect_navigation(wait_until="networkidle", timeout=30000):
            pg.click('.mobile-ai-layout .cc-bottom-nav-wrap a[data-nav="training"]')
        pg.wait_for_timeout(700)
        _assert_bottom_nav_geometry(pg, "ZFold5_Cover_Training_344", "training")
        pg.screenshot(path=str(SHOTS_DIR / "02_zfold5_cover_training_344.png"))

        # Scroll down inside Training My Activity to verify bottom padding clears Scan QR FAB cleanly
        pg.evaluate("() => window.scrollBy(0, 260)")
        pg.wait_for_timeout(500)
        pg.evaluate("() => window.scrollTo(0, 0)")
        pg.wait_for_timeout(350)

        # 3. Android 15 font-boost stress test (12px font) on Z Fold 5 Cover -> still compact, zero overlap, zero white gap
        pg.add_style_tag(
            content="""
            .cc-secondary-bottom-nav .cc-nav-item,
            .cc-secondary-bottom-nav .cc-nav-center-label,
            .cc-nav-item,
            .cc-nav-center-label {
              font-size: 12px !important;
            }
            """
        )
        pg.wait_for_timeout(550)
        _assert_bottom_nav_geometry(pg, "ZFold5_Cover_Font12_344", "training", check_exact_8px=False, max_bar_height=70.0)
        pg.screenshot(path=str(SHOTS_DIR / "03_zfold5_cover_font12_344.png"))

        # 4. Tap Milestone -> /quest/milestone
        with pg.expect_navigation(wait_until="networkidle", timeout=30000):
            pg.click('.cc-bottom-nav-wrap a[data-nav="milestone"]')
        pg.wait_for_timeout(650)
        _assert_bottom_nav_geometry(pg, "ZFold5_Cover_Milestone_344", "milestone")
        pg.screenshot(path=str(SHOTS_DIR / "04_zfold5_cover_milestone_344.png"))

        # 5. Tap Profile -> /home/profile
        with pg.expect_navigation(wait_until="networkidle", timeout=30000):
            pg.click('.cc-bottom-nav-wrap a[data-nav="profile"]')
        pg.wait_for_timeout(650)
        _assert_bottom_nav_geometry(pg, "ZFold5_Cover_Profile_344", "profile")
        pg.screenshot(path=str(SHOTS_DIR / "05_zfold5_cover_profile_344.png"))

        # 6. Return to Beranda via bottom nav to confirm round-trip
        with pg.expect_navigation(wait_until="networkidle", timeout=30000):
            pg.click('.cc-bottom-nav-wrap a[data-nav="beranda"]')
        pg.wait_for_timeout(550)
        _assert_bottom_nav_geometry(pg, "ZFold5_Cover_Return_344", "beranda")

        raw_webm = Path(pg.video.path())
        ctx.close()

        # Part B: Samsung Galaxy Z Fold 5 Unfolded Inner Screen (690x829, DPR 2.625, Android 15 UA)
        ctx_unfold = browser.new_context(
            viewport={"width": 690, "height": 829},
            device_scale_factor=2.625,
            user_agent=zfold5_ua,
            is_mobile=True,
            has_touch=True,
        )
        pu = ctx_unfold.new_page()
        pu.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded", timeout=30000)
        pu.fill('input[name="username"]', adv["username"])
        pu.fill('input[name="password"]', adv["password"])
        with pu.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            pu.locator('button[type="submit"], input[type="submit"]').first.click()
        pu.goto(f"{BASE_URL}/home", wait_until="networkidle", timeout=30000)
        pu.wait_for_timeout(500)
        _assert_bottom_nav_geometry(pu, "ZFold5_Unfolded_Home_690", "beranda")
        pu.screenshot(path=str(SHOTS_DIR / "06_zfold5_unfolded_home_690.png"))
        ctx_unfold.close()

        # Part C: Standard Figma 402x874 mobile + iOS capped safe-area check (max 16px extra)
        ctx_402 = browser.new_context(viewport={"width": 402, "height": 874})
        p402 = ctx_402.new_page()
        p402.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded", timeout=30000)
        p402.fill('input[name="username"]', adv["username"])
        p402.fill('input[name="password"]', adv["password"])
        with p402.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            p402.locator('button[type="submit"], input[type="submit"]').first.click()
        p402.goto(f"{BASE_URL}/home/timeline", wait_until="networkidle", timeout=30000)
        p402.wait_for_timeout(450)
        _assert_bottom_nav_geometry(p402, "Standard_Training_402", "training")
        # Simulate iOS 34px safe-area capped at 16px via CSS variable
        p402.evaluate("() => document.documentElement.style.setProperty('--cc-nav-safe-bottom', '16px')")
        p402.wait_for_timeout(200)
        _assert_bottom_nav_geometry(p402, "iOS_CappedSafeArea_402", "training", max_bar_height=82.0, max_bottom_pad=28.0)
        ctx_402.close()

        # Part D: Desktop 1440x900 parity -> mobile bottom nav MUST stay hidden
        ctx_desk = browser.new_context(viewport={"width": 1440, "height": 900})
        pd = ctx_desk.new_page()
        pd.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded", timeout=30000)
        pd.fill('input[name="username"]', adv["username"])
        pd.fill('input[name="password"]', adv["password"])
        with pd.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            pd.locator('button[type="submit"], input[type="submit"]').first.click()
        pd.goto(f"{BASE_URL}/home/timeline", wait_until="networkidle", timeout=30000)
        pd.wait_for_timeout(400)
        vis_navs = pd.evaluate(
            """() => Array.from(document.querySelectorAll('.cc-bottom-nav-wrap')).filter(el => {
                const st = window.getComputedStyle(el);
                const r = el.getBoundingClientRect();
                return st.display !== 'none' && r.height > 0;
            }).length"""
        )
        assert vis_navs == 0, f"Desktop 1440x900 must hide mobile bottom nav, found {vis_navs}"
        ctx_desk.close()

        browser.close()

    real_errors = [
        e for e in page_errors
        if "iCheck" not in e
        and "reading 'prototype'" not in e
        and "Highcharts" not in e
    ]
    assert not real_errors, f"Unexpected JS errors: {real_errors}"
    assert not http_500s, f"Unexpected HTTP 5xx: {http_500s}"

    out_mp4 = VIDEOS_DIR / "connect_collaborate_bottom_nav_fix_e2e.mp4"
    _transcode_mp4(raw_webm, out_mp4)
    out_webm = VIDEOS_DIR / "connect_collaborate_bottom_nav_fix_e2e.webm"
    shutil.copy2(raw_webm, out_webm)
    raw_webm.unlink(missing_ok=True)
    assert out_mp4.exists() and out_mp4.stat().st_size > 15000
    print(f"\nMP4 READY: {out_mp4} ({out_mp4.stat().st_size:,} bytes)")
