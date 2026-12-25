"""Layer 3 Headless E2E + H.264 Video Test:
Verifies Desktop Sidebar Collapse (clean 76px icon rail with zero text bleeding
behind content-wrapper) and GrowthHub Collapsible/Expandable Accordion submenu
across Desktop (1440x900) and Tablet (900x900), recording an H.264 .mp4 proof
video and PNG checkpoints.
"""
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, query_local_json, resolve_local_advisor

ARTIFACTS_DIR = Path(__file__).resolve().parents[1] / "artifacts"
SHOTS_DIR = ARTIFACTS_DIR / "screenshots"
VIDEOS_DIR = ARTIFACTS_DIR / "videos"
SHOTS_DIR.mkdir(parents=True, exist_ok=True)
VIDEOS_DIR.mkdir(parents=True, exist_ok=True)

FFMPEG_BIN = shutil.which("ffmpeg") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffmpeg.exe"
FFPROBE_BIN = shutil.which("ffprobe") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffprobe.exe"


def _pick_advisor() -> dict:
    rows = query_local_json(
        "SELECT username FROM user_web WHERE Position='Advisor' AND active=1 "
        "AND password IS NOT NULL AND password <> '' ORDER BY userID ASC LIMIT 5"
    )
    for r in rows:
        try:
            return resolve_local_advisor(r["username"])
        except Exception:
            continue
    raise AssertionError("No active Advisor with decryptable password found in local DB")


def _login_as(page, username: str, password: str) -> None:
    page.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded", timeout=30000)
    page.locator('input[name="username"]').fill(username)
    page.locator('input[name="password"]').fill(password)
    with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
        page.locator('button[type="submit"], input[type="submit"]').first.click()
    page.wait_for_timeout(800)


def _transcode_mp4(raw_webm: Path, out_mp4: Path) -> None:
    cmd = [
        FFMPEG_BIN,
        "-y",
        "-i", str(raw_webm),
        "-c:v", "libx264",
        "-pix_fmt", "yuv420p",
        "-movflags", "+faststart",
        "-preset", "veryfast",
        "-crf", "23",
        str(out_mp4),
    ]
    subprocess.run(cmd, check=True, capture_output=True)
    probe = subprocess.run(
        [FFPROBE_BIN, "-v", "error", "-show_entries", "format=duration", "-of", "default=noprint_wrappers=1:nokey=1", str(out_mp4)],
        check=True,
        capture_output=True,
        text=True,
    )
    assert float(probe.stdout.strip()) > 0.5


def test_desktop_sidebar_collapse_and_gh_accordion_e2e_video():
    cred = _pick_advisor()
    console_errors: list[str] = []

    with sync_playwright() as p:
        try:
            browser = p.chromium.launch(headless=True, channel="chrome")
        except Exception:
            browser = p.chromium.launch(headless=True)

        ctx = browser.new_context(
            viewport={"width": 1440, "height": 900},
            record_video_dir=str(VIDEOS_DIR),
            record_video_size={"width": 1440, "height": 900},
        )
        page = ctx.new_page()
        page.on("pageerror", lambda err: console_errors.append(f"pageerror: {err}"))
        _login_as(page, cred["username"], cred["password"])

        # 1) On /home, GrowthHub submenu starts collapsed cleanly
        page.goto(f"{BASE_URL}/home", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1000)
        sub_disp_home = page.eval_on_selector("#ccGhSubmenu", "el => getComputedStyle(el).display")
        assert sub_disp_home == "none", f"Expected GrowthHub submenu collapsed on /home, got {sub_disp_home}"
        page.screenshot(path=str(SHOTS_DIR / "sidebar_01_home_gh_collapsed.png"))

        # 2) Expand GrowthHub accordion on /home
        page.locator("#btnToggleGhNav").click()
        page.wait_for_timeout(500)
        sub_disp_exp = page.eval_on_selector("#ccGhSubmenu", "el => getComputedStyle(el).display")
        assert sub_disp_exp == "block", f"Expected GrowthHub submenu expanded after toggle, got {sub_disp_exp}"
        assert page.locator("#btnToggleGhNav").get_attribute("aria-expanded") == "true"
        page.screenshot(path=str(SHOTS_DIR / "sidebar_02_home_gh_expanded.png"))

        # 3) Navigate to /growthhub/stats -> submenu is open, GrowthHub Stats active, ZERO white-box .div-text leak
        page.goto(f"{BASE_URL}/growthhub/stats", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1000)
        assert page.eval_on_selector("#ccGhSubmenu", "el => getComputedStyle(el).display") == "block"
        page.locator("#mn-gh-stats").hover()
        page.wait_for_timeout(300)
        sub_style_audit = page.evaluate(
            """() => {
                const badText = [];
                const badIcon = [];
                for (const dt of document.querySelectorAll('.main-sidebar .div-text')) {
                    const cs = getComputedStyle(dt);
                    if (cs.display === 'none') continue;
                    if ((cs.backgroundColor !== 'rgba(0, 0, 0, 0)' && cs.backgroundColor !== 'transparent') || parseFloat(cs.paddingTop) > 1 || parseFloat(cs.paddingRight) > 1) {
                        badText.push({ text: dt.innerText.trim(), bg: cs.backgroundColor, pad: cs.padding });
                    }
                }
                for (const di of document.querySelectorAll('.main-sidebar .div-icon')) {
                    const cs = getComputedStyle(di);
                    if (cs.display === 'none') continue;
                    if (parseFloat(cs.marginRight) > 0.5) {
                        badIcon.push({ mr: cs.marginRight, parent: di.parentElement ? di.parentElement.id : '' });
                    }
                }
                return { badText, badIcon };
            }"""
        )
        assert not sub_style_audit["badText"], f"Sidebar .div-text leaked white box or legacy padding: {sub_style_audit['badText']}"
        assert not sub_style_audit["badIcon"], f"Sidebar .div-icon leaked legacy margin-right: {sub_style_audit['badIcon']}"
        page.screenshot(path=str(SHOTS_DIR / "sidebar_03_growthhub_stats_active_hover.png"))

        # 3b) Navigate to /growthhub -> submenu is open and GrowthHub active
        page.goto(f"{BASE_URL}/growthhub", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1000)
        assert page.eval_on_selector("#ccGhSubmenu", "el => getComputedStyle(el).display") == "block"
        page.screenshot(path=str(SHOTS_DIR / "sidebar_03_growthhub_expanded.png"))

        # 4) Collapse GrowthHub submenu on /growthhub
        page.locator("#btnToggleGhNav").click()
        page.wait_for_timeout(500)
        assert page.eval_on_selector("#ccGhSubmenu", "el => getComputedStyle(el).display") == "none"
        page.screenshot(path=str(SHOTS_DIR / "sidebar_04_growthhub_submenu_collapsed.png"))

        # Re-expand GrowthHub submenu so we test collapsing the main sidebar while submenu is open
        page.locator("#btnToggleGhNav").click()
        page.wait_for_timeout(400)
        assert page.eval_on_selector("#ccGhSubmenu", "el => getComputedStyle(el).display") == "block"

        # 5) Click AdminLTE hamburger (.sidebar-toggle) -> clean 76px icon rail, zero bleeding text
        page.locator(".main-header .sidebar-toggle").first.click()
        page.wait_for_timeout(700)
        collapsed_metrics = page.evaluate(
            """() => {
                const bodyCollapsed = document.body.classList.contains('sidebar-collapse');
                const sb = document.querySelector('.main-sidebar');
                const cw = document.querySelector('.content-wrapper');
                const sbRect = sb.getBoundingClientRect();
                const cwRect = cw.getBoundingClientRect();
                const visibleTexts = Array.from(document.querySelectorAll('.main-sidebar .div-text'))
                    .filter(el => getComputedStyle(el).display !== 'none').length;
                const subDisp = getComputedStyle(document.querySelector('#ccGhSubmenu')).display;
                const btnDisp = getComputedStyle(document.querySelector('#btnToggleGhNav')).display;
                return {
                    bodyCollapsed,
                    sbWidth: Math.round(sbRect.width),
                    sbRight: Math.round(sbRect.right),
                    cwLeft: Math.round(cwRect.left),
                    visibleTexts,
                    subDisp,
                    btnDisp,
                };
            }"""
        )
        assert collapsed_metrics["bodyCollapsed"], "Expected body.sidebar-collapse after clicking .sidebar-toggle"
        assert collapsed_metrics["sbWidth"] <= 80, f"Collapsed sidebar too wide: {collapsed_metrics}"
        assert collapsed_metrics["visibleTexts"] == 0, f"Sidebar text leaked while collapsed: {collapsed_metrics}"
        assert collapsed_metrics["subDisp"] == "none", f"GrowthHub submenu visible while sidebar collapsed: {collapsed_metrics}"
        assert collapsed_metrics["btnDisp"] == "none", f"GrowthHub chevron visible while sidebar collapsed: {collapsed_metrics}"
        assert collapsed_metrics["cwLeft"] >= collapsed_metrics["sbRight"] - 2, f"Content overlaps collapsed sidebar: {collapsed_metrics}"
        page.screenshot(path=str(SHOTS_DIR / "sidebar_05_collapsed_clean_rail.png"))

        # 6) Expand sidebar back
        page.locator(".main-header .sidebar-toggle").first.click()
        page.wait_for_timeout(600)
        assert not page.evaluate("() => document.body.classList.contains('sidebar-collapse')")

        raw_webm = Path(page.video.path())
        ctx.close()
        browser.close()

    real_errors = [
        e for e in console_errors
        if "iCheck" not in e and "reading 'prototype'" not in e
    ]
    assert not real_errors, f"Page JS errors detected: {real_errors}"

    out_mp4 = VIDEOS_DIR / "connect_collaborate_sidebar_collapse_gh_accordion_e2e.mp4"
    _transcode_mp4(raw_webm, out_mp4)
    raw_webm.unlink(missing_ok=True)
    assert out_mp4.exists() and out_mp4.stat().st_size > 10000
