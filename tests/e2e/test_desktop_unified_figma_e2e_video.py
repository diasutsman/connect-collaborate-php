"""End-to-End Unified Desktop Figma Standard + Left Sidebar (with GrowthHub) + Mobile Zero-Drift Verification.

Records a continuous H.264 MP4 desktop walkthrough (1440x900) navigating via the unified left sidebar
across Home (Advisor, Partner, Client), GrowthHub, Job, Evolution, TownHall, Stats, TryMe, Quest,
Profile, Project 100, Polis, and Checkfin, AND verifies Mobile (402x874) stays 100% untouched
(no desktop sidebar/header leak, bottom nav intact, zero horizontal overflow).
"""
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, REPO, resolve_local_advisor

ARTIFACTS_DIR = REPO / "tests" / "artifacts"
VIDEO_DIR = ARTIFACTS_DIR / "videos"
SHOT_DIR = ARTIFACTS_DIR / "screenshots"
FFMPEG_BIN = shutil.which("ffmpeg") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffmpeg.exe"
FFPROBE_BIN = shutil.which("ffprobe") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffprobe.exe"


def test_desktop_unified_figma_and_mobile_zero_drift_with_video():
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    SHOT_DIR.mkdir(parents=True, exist_ok=True)
    tmp_vid = VIDEO_DIR / "desktop_unified_tmp"
    if tmp_vid.exists():
        shutil.rmtree(tmp_vid)
    tmp_vid.mkdir(parents=True, exist_ok=True)

    creds = resolve_local_advisor("william.prawira.lim@gmail.com")
    page_errors = []
    http_500s = []

    with sync_playwright() as p:
        try:
            browser = p.chromium.launch(headless=True, channel="chrome")
        except Exception:
            browser = p.chromium.launch(headless=True)

        # 1. DESKTOP (1440x900) CONTINUOUS RECORDED WALKTHROUGH
        ctx = browser.new_context(
            viewport={"width": 1440, "height": 900},
            record_video_dir=str(tmp_vid),
            record_video_size={"width": 1440, "height": 900},
        )
        page = ctx.new_page()
        page.on("pageerror", lambda err: page_errors.append(f"desktop {page.url} :: {err}"))
        page.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

        page.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded")
        page.fill('input[name="username"]', creds["username"])
        page.fill('input[name="password"]', creds["password"])
        page.click('button[type="submit"], input[type="submit"]')
        page.wait_for_load_state("networkidle")
        page.wait_for_timeout(700)

        # Home Advisor: unified Figma Hero + 8-menu + My Performance + Left Sidebar with GrowthHub!
        assert page.locator(".main-sidebar a#mn-growthhub").is_visible(), "GrowthHub missing from Home Desktop sidebar!"
        assert page.locator(".mobile-ai-layout .cc-home-hero").is_visible(), "Figma Hero missing on Desktop /home!"
        assert page.locator(".mobile-ai-layout .cc-home-menu-card").is_visible(), "Figma 8-menu card missing on Desktop /home!"
        assert page.locator(".mobile-ai-layout .cc-home-perf-card").is_visible(), "Figma My Performance missing on Desktop /home!"
        page.screenshot(path=str(SHOT_DIR / "desktop_unified_01_home_advisor.png"), full_page=True)

        # Click GrowthHub directly from the left sidebar!
        page.click(".main-sidebar a#mn-growthhub")
        page.wait_for_load_state("networkidle")
        page.wait_for_timeout(600)
        assert "/growthhub" in page.url.lower()
        assert page.locator(".main-sidebar").is_visible(), "Left sidebar missing on Desktop /growthhub!"
        assert page.locator(".main-sidebar li.active a#mn-growthhub").count() == 1, "GrowthHub sidebar menu not highlighted active!"
        assert page.locator(".gh-hero").is_visible()
        page.screenshot(path=str(SHOT_DIR / "desktop_unified_02_growthhub.png"), full_page=True)

        # Toggle sidebar collapse & expand on /growthhub to confirm responsive fluid layout
        page.click(".main-header .sidebar-toggle")
        page.wait_for_timeout(350)
        collapsed = page.evaluate("() => document.body.classList.contains('sidebar-collapse')")
        assert collapsed, "Sidebar toggle failed to collapse on Desktop /growthhub!"
        page.click(".main-header .sidebar-toggle")
        page.wait_for_timeout(350)

        # Visit every unified Desktop Figma route and capture visual proof screenshots
        desktop_targets = [
            ("/growthhub/job", ".job-hero", "desktop_unified_03_job.png"),
            ("/growthhub/stats", ".st-hero-card", "desktop_unified_04_stats.png"),
            ("/tryme", ".tm-hero", "desktop_unified_05_tryme.png"),
            ("/quest", ".cc-mobile-shell .cc-wb-hero", "desktop_unified_06_quest.png"),
            ("/quest/milestone", ".cc-ms-hero", "desktop_unified_14_milestone.png"),
            ("/home/profile", ".cc-prof-mobile-shell .cc-prof-hero", "desktop_unified_07_profile.png"),
            ("/leaderboard", ".cc-lb-mobile-shell .th-shell", "desktop_unified_08_leaderboard.png"),
            ("/productivity?tab=p10000&hide=1", ".cc-prod-mobile-p100 .cc-p100-hero", "desktop_unified_09_project100.png"),
            ("/polis", ".cc-mobile-shell .cc-snap-hero", "desktop_unified_10_polis.png"),
            ("/checkfin", ".cc-mobile-shell .cc-fhc-step", "desktop_unified_11_checkfin.png"),
        ]
        for route, hero_sel, shot_name in desktop_targets:
            page.goto(f"{BASE_URL}{route}", wait_until="networkidle")
            page.wait_for_timeout(550)
            metrics = page.evaluate(
                """(sel) => {
                    const sb = document.querySelector('.main-sidebar');
                    const gh = document.querySelector('.main-sidebar a#mn-growthhub');
                    const target = document.querySelector(sel);
                    const bnav = document.querySelector('.cc-bottom-nav-wrap');
                    const overflow = document.documentElement.scrollWidth - window.innerWidth;
                    return {
                        sbVis: !!(sb && window.getComputedStyle(sb).display !== 'none' && sb.getBoundingClientRect().width >= 80),
                        hasGh: !!gh,
                        targetVis: !!(target && window.getComputedStyle(target).display !== 'none' && target.getBoundingClientRect().height > 40),
                        bnavHidden: !bnav || window.getComputedStyle(bnav).display === 'none',
                        overflow,
                    };
                }""",
                hero_sel,
            )
            assert metrics["sbVis"], f"Desktop {route}: sidebar hidden!"
            assert metrics["hasGh"], f"Desktop {route}: GrowthHub link missing in sidebar!"
            assert metrics["targetVis"], f"Desktop {route}: Figma element {hero_sel} not visible!"
            assert metrics["bnavHidden"], f"Desktop {route}: mobile bottom dock leaked on desktop!"
            assert metrics["overflow"] <= 2, f"Desktop {route}: horizontal overflow {metrics['overflow']}px!"
            page.screenshot(path=str(SHOT_DIR / shot_name), full_page=True)

        ctx.close()

        # 2. MOBILE (402x874) ZERO-DRIFT GUARD
        mctx = browser.new_context(
            viewport={"width": 402, "height": 874},
            is_mobile=True,
            has_touch=True,
            device_scale_factor=2,
        )
        mpage = mctx.new_page()
        mpage.on("pageerror", lambda err: page_errors.append(f"mobile {mpage.url} :: {err}"))
        mpage.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

        mpage.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded")
        mpage.fill('input[name="username"]', creds["username"])
        mpage.fill('input[name="password"]', creds["password"])
        mpage.click('button[type="submit"], input[type="submit"]')
        mpage.wait_for_load_state("networkidle")
        mpage.wait_for_timeout(500)

        mobile_checks = [
            ("/home", True, "mobile_guard_01_home.png"),
            ("/growthhub", True, "mobile_guard_02_growthhub.png"),
            ("/quest", True, "mobile_guard_03_quest.png"),
            ("/home/profile", True, "mobile_guard_04_profile.png"),
            ("/tryme", True, "mobile_guard_05_tryme.png"),
            ("/polis", False, "mobile_guard_06_polis.png"),
            ("/checkfin", False, "mobile_guard_07_checkfin.png"),
        ]
        for route, expect_bnav, shot_name in mobile_checks:
            mpage.goto(f"{BASE_URL}{route}", wait_until="networkidle")
            mpage.wait_for_timeout(450)
            mres = mpage.evaluate(
                """() => {
                    const hdr = document.querySelector('.main-header');
                    const sb = document.querySelector('.main-sidebar');
                    const bnav = document.querySelector('.cc-bottom-nav-wrap');
                    const overflow = document.documentElement.scrollWidth - window.innerWidth;
                    return {
                        hdrHidden: !hdr || window.getComputedStyle(hdr).display === 'none',
                        sbHidden: !sb || window.getComputedStyle(sb).display === 'none',
                        bnavVis: !!(bnav && window.getComputedStyle(bnav).display !== 'none'),
                        overflow,
                    };
                }"""
            )
            assert mres["hdrHidden"], f"Mobile {route}: desktop .main-header leaked onto mobile!"
            assert mres["sbHidden"], f"Mobile {route}: desktop .main-sidebar leaked onto mobile!"
            if expect_bnav:
                assert mres["bnavVis"], f"Mobile {route}: bottom nav disappeared on mobile!"
            assert mres["overflow"] <= 2, f"Mobile {route}: horizontal overflow {mres['overflow']}px!"
            mpage.screenshot(path=str(SHOT_DIR / shot_name), full_page=False)

        # Verify tapping bottom-nav Milestone from /home opens /quest/milestone (My Mission), NOT World Boss!
        mpage.goto(f"{BASE_URL}/home", wait_until="networkidle")
        mpage.wait_for_timeout(350)
        mpage.click('.cc-bottom-nav-wrap [data-nav="milestone"]')
        mpage.wait_for_load_state("networkidle")
        mpage.wait_for_timeout(450)
        assert "/quest/milestone" in mpage.url.lower(), f"Bottom-nav Milestone bounced to wrong URL: {mpage.url}"
        ms_text = mpage.locator("body").inner_text()
        assert "My Mission" in ms_text, "Milestone page missing My Mission heading!"
        assert "World Boss" not in ms_text, "Milestone bottom-nav still bounced into World Boss!"
        assert mpage.locator('.cc-bottom-nav-wrap [data-nav="milestone"].active').count() == 1
        mpage.screenshot(path=str(SHOT_DIR / "mobile_guard_08_milestone.png"), full_page=False)

        mctx.close()
        browser.close()

    assert len(http_500s) == 0, f"HTTP 500 errors: {http_500s}"
    non_legacy = [e for e in page_errors if "iCheck" not in e and "reading 'prototype'" not in e]
    assert len(non_legacy) == 0, f"Uncaught JS errors: {non_legacy}"

    webms = list(tmp_vid.glob("*.webm"))
    assert webms, "Missing Playwright WebM video!"
    mp4_out = VIDEO_DIR / "connect_collaborate_desktop_unified_figma_e2e.mp4"
    subprocess.run(
        [
            FFMPEG_BIN, "-y", "-i", str(webms[0]),
            "-c:v", "libx264", "-pix_fmt", "yuv420p", "-movflags", "+faststart",
            str(mp4_out),
        ],
        check=True,
        capture_output=True,
    )
    shutil.rmtree(tmp_vid, ignore_errors=True)
    probe = subprocess.run(
        [FFPROBE_BIN, "-v", "error", "-show_entries", "format=duration", "-of", "default=noprint_wrappers=1:nokey=1", str(mp4_out)],
        capture_output=True,
        text=True,
        check=True,
    )
    assert float(probe.stdout.strip() or "0") > 0, "Invalid MP4 duration!"
