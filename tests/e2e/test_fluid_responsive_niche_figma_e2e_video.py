import json
import os
import shutil
import subprocess
from pathlib import Path
from playwright.sync_api import sync_playwright

BASE = "http://127.0.0.1/connect-collaborate"
ROOT = Path(__file__).resolve().parents[2]
PHP_BIN = r"D:\xampp\php\php.exe"
FFMPEG_DIR = r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin"
FFMPEG = os.path.join(FFMPEG_DIR, "ffmpeg.exe")
FFPROBE = os.path.join(FFMPEG_DIR, "ffprobe.exe")

SHOT_DIR = ROOT / "tests" / "artifacts" / "screenshots" / "fluid_responsive_niche_e2e"
VIDEO_DIR = ROOT / "tests" / "artifacts" / "videos"
RAW_DIR = VIDEO_DIR / "raw_fluid_niche_e2e"


def _sample_ids():
    php = r"""
    $db = new mysqli('localhost','root','','advisor_portal_db');
    $out = [];
    foreach (['checkfin_id'=>'checkfin_answer','polis_id'=>'polis_answer','klaim_id'=>'klaim_answer'] as $k=>$t) {
        $pk = $db->query("SHOW KEYS FROM `$t` WHERE Key_name='PRIMARY'")->fetch_assoc()['Column_name'];
        $r = $db->query("SELECT `$pk` id FROM `$t` ORDER BY `$pk` DESC LIMIT 1")->fetch_assoc();
        $out[$k] = $r ? $r['id'] : '';
    }
    echo json_encode($out);
    """
    return json.loads(subprocess.check_output([PHP_BIN, "-r", php], text=True))


def _assert_viewport_clean(page, label, check_no_letterbox=False, check_desktop_sidebar=False):
    metrics = page.evaluate("""() => {
      const vw = window.innerWidth;
      const ovf = document.documentElement.scrollWidth - vw;
      const tri = Array.from(document.querySelectorAll('img')).filter(i => (i.src||'').includes('logo_triangle_red')).length;
      const clipped = [];
      for (const el of document.querySelectorAll('input, select, textarea, button, form')) {
        const cs = getComputedStyle(el);
        if (cs.display === 'none' || cs.visibility === 'hidden' || cs.opacity === '0') continue;
        // Skip elements inside horizontally scrollable carousels/tables
        if (el.closest('.scroll-container, .dataTables_wrapper, .table-responsive')) continue;
        const r = el.getBoundingClientRect();
        if (r.width > 0 && r.height > 0 && r.right > vw + 4) {
          clipped.push(`${el.tagName}#${el.id} r=${Math.round(r.right)}>${vw}`);
        }
      }
      let sidebarOverlap = 0;
      const sb = document.querySelector('.main-sidebar');
      const h1 = document.querySelector('.content-wrapper > .content-header > h1');
      if (sb && h1 && getComputedStyle(sb).display !== 'none' && getComputedStyle(h1).display !== 'none') {
        const sr = sb.getBoundingClientRect();
        const hr = h1.getBoundingClientRect();
        if (sr.width > 50 && hr.left < sr.right - 2) {
          sidebarOverlap = Math.round(sr.right - hr.left);
        }
      }
      let mainW = 0;
      for (const s of ['.cc-app', '.mobile-ai-layout', '.cc-home-role-mobile', '.cc-p100-wrap', '.cc-cm-shell', '.cc-of-shell', '.cc-succ-main', '.cc-pub-shell', '.cc-guest-layout', '.content-wrapper']) {
        const el = document.querySelector(s);
        if (!el) continue;
        const cs = getComputedStyle(el);
        if (cs.display === 'none') continue;
        const r = el.getBoundingClientRect();
        if (r.width > mainW && r.height > 60) mainW = Math.round(r.width);
      }
      return { vw, ovf, tri, clipped, sidebarOverlap, mainW };
    }""")
    assert metrics["ovf"] <= 2, f"[{label}] Horizontal overflow {metrics['ovf']}px at vw={metrics['vw']}"
    assert metrics["tri"] == 0, f"[{label}] Forbidden triangle logo detected"
    assert not metrics["clipped"], f"[{label}] Clipped visible controls at vw={metrics['vw']}: {metrics['clipped']}"
    if check_no_letterbox and metrics["vw"] >= 600:
        assert metrics["mainW"] >= metrics["vw"] * 0.85, f"[{label}] Hardcoded max-width letterboxing detected: mainW={metrics['mainW']}px at vw={metrics['vw']}px"
    if check_desktop_sidebar:
        assert metrics["sidebarOverlap"] == 0, f"[{label}] Desktop sidebar overlaps heading by {metrics['sidebarOverlap']}px"


def test_fluid_responsive_and_all_niche_figma_pages_e2e_with_mp4():
    SHOT_DIR.mkdir(parents=True, exist_ok=True)
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    if RAW_DIR.exists():
        shutil.rmtree(RAW_DIR)
    RAW_DIR.mkdir(parents=True, exist_ok=True)

    ids = _sample_ids()
    bad_http = []
    page_errors = []

    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True, channel="msedge")

        # 1. MOBILE + MID-RESIZE VIDEO RECORDING (402x874 -> 645x900)
        ctx = browser.new_context(
            viewport={"width": 402, "height": 874},
            is_mobile=True,
            has_touch=True,
            record_video_dir=str(RAW_DIR),
            record_video_size={"width": 402, "height": 874},
        )
        page = ctx.new_page()
        page.on(
            "pageerror",
            lambda e: page_errors.append(f"{page.url}: {e}")
            if not any(k in str(e) for k in ("iCheck is not a function", "reading 'prototype'", "google is not defined", "Highcharts"))
            else None,
        )
        page.on(
            "response",
            lambda r: bad_http.append(f"{r.status} {r.url}")
            if r.status >= 500
            else None,
        )

        # Public redesigned views at 402px & 360px
        public_pages = [
            ("01_guest", "/login/guest"),
            ("02_privacy", "/login/privacypolicy"),
            ("03_forgot", "/login/forgot"),
            ("04_public_checkfin", f"/globals/result_fin?id={ids['checkfin_id']}"),
            ("05_public_polis", f"/globals/result_rvw?id={ids['polis_id']}"),
        ]
        for label, path in public_pages:
            page.set_viewport_size({"width": 402, "height": 874})
            page.goto(f"{BASE}{path}", wait_until="domcontentloaded", timeout=15000)
            page.wait_for_timeout(450)
            _assert_viewport_clean(page, f"{label}@402")
            page.screenshot(path=str(SHOT_DIR / f"{label}_402.png"))

        # Login Advisor
        page.set_viewport_size({"width": 402, "height": 874})
        page.goto(f"{BASE}/login/advisor", wait_until="networkidle")
        page.fill('input[name="username"]', "demo_video")
        page.fill('input[name="password"]', "Demo1234!")
        page.click('button[type="submit"], input[type="submit"]')
        page.wait_for_url("**/Home**", timeout=15000)
        page.wait_for_timeout(450)

        # Authenticated upgraded niche views at 402px
        auth_pages = [
            ("06_revadvisor", "/polis/revadvisor"),
            ("07_partner_form", "/partner/form"),
            ("08_klaim_view", f"/klaim/view?id={ids['klaim_id']}"),
            ("09_presence", "/absence/presence"),
            ("10_poin", "/poin"),
            ("11_client", "/client"),
            ("12_prize", "/prize"),
            ("13_success_fluid", "/productivity/success"),
        ]
        for label, path in auth_pages:
            page.goto(f"{BASE}{path}", wait_until="domcontentloaded", timeout=15000)
            page.wait_for_timeout(450)
            _assert_viewport_clean(page, f"{label}@402")
            if label == "10_poin":
                # Verify Poin hero card is crimson (NOT transparent/white!)
                bg = page.evaluate("() => getComputedStyle(document.querySelector('.backgroundpoin')).backgroundColor")
                assert bg != "rgba(0, 0, 0, 0)" and bg != "rgb(255, 255, 255)", f"Poin hero lost red background: {bg}"
            page.screenshot(path=str(SHOT_DIR / f"{label}_402.png"))

        # Mid-width 645px fluid resize sweep (zero 430px/480px letterboxing!)
        page.set_viewport_size({"width": 645, "height": 900})
        for label, path in [
            ("home@645", "/home"),
            ("coma@645", "/coma"),
            ("onfire@645", "/onfire"),
            ("p100@645", "/productivity?tab=p10000&hide=1"),
            ("success@645", "/productivity/success"),
            ("guest@645", "/login/guest"),
        ]:
            page.goto(f"{BASE}{path}", wait_until="domcontentloaded", timeout=15000)
            page.wait_for_timeout(350)
            _assert_viewport_clean(page, label, check_no_letterbox=True)
            if label in ("success@645", "coma@645"):
                page.screenshot(path=str(SHOT_DIR / f"{label.replace('@', '_')}.png"))

        webm_path = page.video.path()
        ctx.close()

        # 2. DESKTOP 1440px & TABLET 820px FLUID & ZERO-SIDEBAR-OVERLAP CHECK
        dctx = browser.new_context(viewport={"width": 1440, "height": 900})
        dpage = dctx.new_page()
        dpage.goto(f"{BASE}/login/guest", wait_until="domcontentloaded")
        dpage.wait_for_timeout(400)
        _assert_viewport_clean(dpage, "guest@1440")
        dpage.screenshot(path=str(SHOT_DIR / "14_guest_1440.png"))

        dpage.goto(f"{BASE}/login/privacypolicy", wait_until="domcontentloaded")
        dpage.wait_for_timeout(350)
        _assert_viewport_clean(dpage, "privacy@1440")
        dpage.screenshot(path=str(SHOT_DIR / "15_privacy_1440.png"))

        dpage.goto(f"{BASE}/login/advisor", wait_until="networkidle")
        dpage.fill('input[name="username"]', "demo_video")
        dpage.fill('input[name="password"]', "Demo1234!")
        dpage.click('button[type="submit"], input[type="submit"]')
        dpage.wait_for_url("**/Home**", timeout=15000)

        for label, path in [
            ("16_poin_1440", "/poin"),
            ("17_klaim_view_1440", f"/klaim/view?id={ids['klaim_id']}"),
            ("18_partner_form_1440", "/partner/form"),
            ("19_revadvisor_1440", "/polis/revadvisor"),
        ]:
            dpage.goto(f"{BASE}{path}", wait_until="domcontentloaded", timeout=15000)
            dpage.wait_for_timeout(400)
            _assert_viewport_clean(dpage, label, check_desktop_sidebar=True)
            dpage.screenshot(path=str(SHOT_DIR / f"{label}.png"))

        # Check iPad 820px sidebar clearance too
        dpage.set_viewport_size({"width": 820, "height": 1024})
        dpage.goto(f"{BASE}/poin", wait_until="domcontentloaded")
        dpage.wait_for_timeout(350)
        _assert_viewport_clean(dpage, "poin@820", check_desktop_sidebar=True)

        dctx.close()
        browser.close()

    assert not bad_http, f"HTTP 5xx errors: {bad_http}"
    assert not page_errors, f"Unexpected JS errors: {page_errors}"

    final_webm = VIDEO_DIR / "connect_collaborate_full_responsive_niche_figma_e2e.webm"
    final_mp4 = VIDEO_DIR / "connect_collaborate_full_responsive_niche_figma_e2e.mp4"
    shutil.copy2(webm_path, final_webm)
    subprocess.run(
        [
            FFMPEG, "-y", "-i", str(final_webm),
            "-c:v", "libx264", "-preset", "fast", "-crf", "22",
            "-pix_fmt", "yuv420p", "-movflags", "+faststart",
            "-vf", "scale=trunc(iw/2)*2:trunc(ih/2)*2",
            str(final_mp4),
        ],
        check=True,
        capture_output=True,
    )
    shutil.rmtree(RAW_DIR, ignore_errors=True)
    dur = subprocess.check_output(
        [FFPROBE, "-v", "error", "-show_entries", "format=duration", "-of", "default=noprint_wrappers=1:nokey=1", str(final_mp4)],
        text=True,
    ).strip()
    assert float(dur) > 3.0, f"MP4 too short: {dur}s"
    print(f"RESPONSIVE+NICHE E2E MP4 VERIFIED: {final_mp4} ({final_mp4.stat().st_size:,} bytes, {float(dur):.2f}s)")
