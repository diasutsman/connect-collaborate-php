"""Unified Single-Video Playwright E2E & Visual QA Suite for Connect Collaborate.

Produces ONE continuous, universally playable H.264 MP4 video:
  tests/artifacts/videos/connect_collaborate_all_pages_responsive_figma_unified.mp4

Covers ALL active routes across Mobile (402x874), Smooth Responsive Resize
(402 -> 645 -> 820 -> 1440), Mid (645x900), Tablet (820x1024), and Desktop (1440x900):
- Auth & Public standalone views (incl. base64 ?ref= live DB public results + /globals/* forms)
- All redesigned niche views & legacy Success cards
- Core Figma & 3-role Home views (with interactive Profile Edit input containment check)
- Secondary responsive AdminLTE & DataTables views

Clean vanilla recording (zero text overlays, zero fake HUD bars) with natural
randomized pacing (~400-740ms) and strict automated layout, sidebar, overflow,
duplicate bottom nav, empty DataTable width, logo, HTTP, and JS assertions.
"""
import base64
import json
import os
import random
import re
import shutil
import subprocess
import tempfile
from pathlib import Path

from playwright.sync_api import sync_playwright

BASE = "http://127.0.0.1/connect-collaborate"
ROOT = Path(__file__).resolve().parents[2]
PHP_BIN = r"D:\xampp\php\php.exe"
FFMPEG_BIN = (
    r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffmpeg.exe"
    if os.path.exists(r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffmpeg.exe")
    else (shutil.which("ffmpeg") or "ffmpeg")
)
FFPROBE_BIN = (
    r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffprobe.exe"
    if os.path.exists(r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffprobe.exe")
    else (shutil.which("ffprobe") or "ffprobe")
)

SHOT_DIR = ROOT / "tests" / "artifacts" / "screenshots" / "unified_all_pages_e2e"
VIDEO_DIR = ROOT / "tests" / "artifacts" / "videos"
OUT_MP4 = VIDEO_DIR / "connect_collaborate_all_pages_responsive_figma_unified.mp4"

ADVISOR_USER = "demo_video"
ADVISOR_PASS = "Demo1234!"

RNG = random.Random(20261224)

# Known pre-existing legacy plugin/CDN noise that does not originate from app code
IGNORED_JS_PATTERNS = (
    "iCheck is not a function",
    "reading 'prototype'",
    "google is not defined",
)

# Real DB sample IDs verified against local MySQL advisor_portal_db
DEFAULT_SAMPLE_IDS = {
    "checkfin_id": "826",
    "polis_id": "57",
    "klaim_id": "11",
    "news_id": "12",
    "quest_id": "29",
    "wla_id": "80",
}

PHP_ERROR_RE = re.compile(
    r"(?:Fatal error|Parse error|Uncaught Error|Uncaught Exception|Call to undefined|"
    r"A PHP Error was encountered|A Database Error Occurred)",
    re.IGNORECASE,
)


def _b64(val: str) -> str:
    return base64.b64encode(str(val).encode("utf-8")).decode("ascii")


def _resolve_sample_ids() -> dict:
    ids = dict(DEFAULT_SAMPLE_IDS)
    php = r"""
    $db = @new mysqli('localhost','root','','advisor_portal_db');
    if ($db->connect_errno) { echo '{}'; exit(0); }
    $out = [];
    $map = [
        'checkfin_id' => ['checkfin_answer', 'answerID'],
        'polis_id'    => ['polis_answer', 'answerID'],
        'klaim_id'    => ['klaim_answer', 'answerID'],
        'wla_id'      => ['assessment', 'idAssessment'],
    ];
    foreach ($map as $k => $pair) {
        $r = @$db->query("SELECT `{$pair[1]}` AS id FROM `{$pair[0]}` ORDER BY `{$pair[1]}` DESC LIMIT 1");
        if ($r && ($row = $r->fetch_assoc()) && !empty($row['id'])) {
            $out[$k] = (string)$row['id'];
        }
    }
    echo json_encode($out);
    """
    try:
        raw = subprocess.check_output([PHP_BIN, "-r", php], text=True, timeout=10).strip()
        if raw:
            for k, v in json.loads(raw).items():
                if v:
                    ids[k] = str(v)
    except Exception:
        pass
    ids["checkfin_ref"] = _b64(ids["checkfin_id"])
    ids["polis_ref"] = _b64(ids["polis_id"])
    return ids


def _launch_headless_browser(playwright):
    for kwargs in (
        {"headless": True, "channel": "chrome"},
        {"headless": True, "channel": "msedge"},
        {"headless": True},
    ):
        try:
            return playwright.chromium.launch(**kwargs)
        except Exception:
            continue
    raise RuntimeError("No headless Chromium/Chrome/Edge browser executable available")


def _pause(page, lo: int = 400, hi: int = 620) -> None:
    page.wait_for_timeout(RNG.randint(lo, hi))


def _smooth_scroll(page, distance: int = 300, steps: int = 5) -> None:
    max_y = page.evaluate("() => Math.max(0, document.documentElement.scrollHeight - window.innerHeight)")
    if max_y < 80:
        return
    dy = min(distance, int(max_y))
    per = dy / max(1, steps)
    for _ in range(steps):
        page.evaluate("(d) => window.scrollBy(0, d)", per)
        page.wait_for_timeout(RNG.randint(18, 28))
    _pause(page, 260, 400)


def _scroll_top(page) -> None:
    page.evaluate("() => window.scrollTo(0, 0)")
    page.wait_for_timeout(160)


def _save_shot(page, filename: str, also_brain: bool = False) -> Path:
    dest = SHOT_DIR / filename
    page.screenshot(path=str(dest))
    if also_brain:
        brain_dir = os.environ.get("CC_BRAIN_SHOT_DIR", "").strip()
        if brain_dir:
            bpath = Path(brain_dir)
            bpath.mkdir(parents=True, exist_ok=True)
            shutil.copy2(dest, bpath / filename)
    return dest


def _login_advisor(page) -> None:
    page.goto(f"{BASE}/login/advisor", wait_until="domcontentloaded", timeout=25000)
    _pause(page, 400, 620)
    page.fill('input[name="username"]', ADVISOR_USER)
    page.fill('input[name="password"]', ADVISOR_PASS)
    _pause(page, 240, 400)
    with page.expect_navigation(wait_until="domcontentloaded", timeout=25000):
        page.locator('button[type="submit"], input[type="submit"]').first.click()
    page.wait_for_load_state("networkidle")
    _pause(page, 480, 720)


def _attach_monitors(page, label_prefix: str, bad_http: list, page_errors: list) -> None:
    def on_err(err):
        msg = str(err)
        if not any(pat in msg for pat in IGNORED_JS_PATTERNS):
            page_errors.append(f"[{label_prefix}] {page.url}: {msg}")

    def on_resp(resp):
        if resp.status >= 500 or (resp.status == 404 and "/cdn-cgi/" in resp.url):
            bad_http.append(f"[{label_prefix}] {resp.status} {resp.url}")

    page.on("pageerror", on_err)
    page.on("response", on_resp)


def _assert_page_clean(
    page,
    label: str,
    *,
    check_no_letterbox: bool = False,
    check_desktop_sidebar: bool = False,
    check_poin_hero: bool = False,
    expect_no_bottom_nav: bool = False,
) -> dict:
    metrics = page.evaluate(
        """() => {
          const vw = window.innerWidth;
          const ovf = document.documentElement.scrollWidth - vw;
          const tri = Array.from(document.querySelectorAll('img')).filter(
            (i) => (i.src || '').includes('logo_triangle_red')
          ).length;

          const clipped = [];
          for (const el of document.querySelectorAll('input, select, textarea, button')) {
            const cs = getComputedStyle(el);
            if (cs.display === 'none' || cs.visibility === 'hidden' || cs.opacity === '0') continue;
            if (el.closest('.scroll-container, .dataTables_wrapper, .table-responsive, .owl-carousel, .nav-tabs, .gh-subnav, .cc-th-podium-scroll')) continue;
            const r = el.getBoundingClientRect();
            if (r.width > 4 && r.height > 4 && r.right > vw + 4) {
              clipped.push(`${el.tagName}#${el.id || el.name || ''} r=${Math.round(r.right)}>${vw}`);
            }
          }

          let visibleBottomNavs = 0;
          for (const nav of document.querySelectorAll('.cc-bottom-nav-wrap')) {
            const cs = getComputedStyle(nav);
            const r = nav.getBoundingClientRect();
            if (cs.display !== 'none' && cs.visibility !== 'hidden' && r.height > 10 && r.width > 50) {
              visibleBottomNavs++;
            }
          }

          const shrunkTables = [];
          for (const tbl of document.querySelectorAll('table.dataTable')) {
            const cs = getComputedStyle(tbl);
            if (cs.display === 'none' || cs.visibility === 'hidden') continue;
            const wrap = tbl.closest('.dataTables_wrapper');
            if (!wrap) continue;
            const wr = wrap.getBoundingClientRect();
            const tr = tbl.getBoundingClientRect();
            if (wr.width > 200 && tr.height > 20 && tr.width > 0 && tr.width < wr.width * 0.85) {
              shrunkTables.push(`tblW=${Math.round(tr.width)}<wrapW=${Math.round(wr.width)}`);
            }
          }

          let sidebarOverlap = 0;
          const sb = document.querySelector('.main-sidebar');
          if (sb && getComputedStyle(sb).display !== 'none' && getComputedStyle(sb).visibility !== 'hidden') {
            const sr = sb.getBoundingClientRect();
            if (sr.width > 50 && sr.right > 50) {
              const probes = [
                document.querySelector('.content-wrapper > .content-header > h1'),
                document.querySelector('.content-wrapper > section.content'),
                document.querySelector('.content-wrapper > form > section.content'),
              ];
              for (const el of probes) {
                if (!el) continue;
                const cs = getComputedStyle(el);
                if (cs.display === 'none' || cs.visibility === 'hidden') continue;
                const er = el.getBoundingClientRect();
                if (er.width > 40 && er.height > 20 && er.left < sr.right - 2) {
                  sidebarOverlap = Math.max(sidebarOverlap, Math.round(sr.right - er.left));
                }
              }
            }
          }

          let mainW = 0;
          const shellSelectors = [
            '.cc-app', '.mobile-ai-layout', '.cc-home-role-mobile', '.cc-p100-wrap',
            '.cc-cm-shell', '.cc-of-shell', '.cc-succ-main', '.cc-pub-shell',
            '.cc-pub-hero', '.cc-guest-layout', '.cc-prof-app', '.cc-wla-shell',
            '.content-wrapper', '.wrapper',
          ];
          for (const s of shellSelectors) {
            const el = document.querySelector(s);
            if (!el) continue;
            const cs = getComputedStyle(el);
            if (cs.display === 'none') continue;
            const r = el.getBoundingClientRect();
            if (r.width > mainW && r.height > 60) mainW = Math.round(r.width);
          }

          const bodyText = (document.body && document.body.innerText) ? document.body.innerText.slice(0, 6000) : '';
          const poinEl = document.querySelector('.backgroundpoin');
          const poinBg = poinEl ? getComputedStyle(poinEl).backgroundColor : '';
          const poinBgImg = poinEl ? getComputedStyle(poinEl).backgroundImage : '';

          return {
            vw, ovf, tri, clipped, visibleBottomNavs, shrunkTables,
            sidebarOverlap, mainW, bodyText, poinBg, poinBgImg,
          };
        }"""
    )
    assert not PHP_ERROR_RE.search(metrics["bodyText"]), f"[{label}] PHP/DB error text in page body"
    assert metrics["ovf"] <= 2, f"[{label}] Horizontal overflow {metrics['ovf']}px at vw={metrics['vw']}"
    assert metrics["tri"] == 0, f"[{label}] Disallowed logo_triangle_red.png rendered"
    assert not metrics["clipped"], f"[{label}] Clipped visible controls at vw={metrics['vw']}: {metrics['clipped'][:5]}"
    assert metrics["visibleBottomNavs"] <= 1, (
        f"[{label}] Duplicate visible bottom nav bars ({metrics['visibleBottomNavs']}) at vw={metrics['vw']}"
    )
    if expect_no_bottom_nav:
        assert metrics["visibleBottomNavs"] == 0, (
            f"[{label}] Public standalone page leaked logged-in bottom nav ({metrics['visibleBottomNavs']})"
        )
    assert not metrics["shrunkTables"], (
        f"[{label}] Shrunk DataTable detected at vw={metrics['vw']}: {metrics['shrunkTables']}"
    )
    if check_no_letterbox and metrics["vw"] >= 600:
        assert metrics["mainW"] >= metrics["vw"] * 0.85, (
            f"[{label}] Hardcoded max-width letterboxing detected: mainW={metrics['mainW']}px at vw={metrics['vw']}px"
        )
    if check_desktop_sidebar:
        assert metrics["sidebarOverlap"] == 0, (
            f"[{label}] Desktop/Tablet sidebar overlaps main content by {metrics['sidebarOverlap']}px"
        )
    if check_poin_hero:
        assert metrics["poinBg"] not in ("", "rgba(0, 0, 0, 0)", "rgb(255, 255, 255)"), (
            f"[{label}] Poin hero lost vibrant red background: bg={metrics['poinBg']} img={metrics['poinBgImg']}"
        )
    return metrics


def _verify_profile_edit_containment(page, label: str, shot_name: str | None = None, brain_shot: bool = False) -> None:
    edit_btn = page.locator("#mobBtnEditProf")
    edit_btn.wait_for(state="visible", timeout=10000)
    edit_btn.click()
    _pause(page, 420, 680)
    res = page.evaluate(
        """() => {
          const card = document.querySelector('#mobPersonalBody');
          const cr = card ? card.getBoundingClientRect() : { right: window.innerWidth };
          const vw = window.innerWidth;
          const issues = [];
          let visibleCount = 0;
          for (const inp of document.querySelectorAll('#mobPersonalBody .mob-edit-inp')) {
            const cs = getComputedStyle(inp);
            if (cs.display === 'none' || cs.visibility === 'hidden') continue;
            visibleCount++;
            const ir = inp.getBoundingClientRect();
            if (ir.right > cr.right + 2 || ir.right > vw + 1) {
              issues.push(`${inp.id}: r=${Math.round(ir.right)} cardR=${Math.round(cr.right)} vw=${vw}`);
            }
          }
          return { visibleCount, issues };
        }"""
    )
    assert res["visibleCount"] >= 4, f"[{label}] Profile edit inputs did not open ({res['visibleCount']})"
    assert not res["issues"], f"[{label}] Profile edit inputs overflow container: {res['issues']}"
    _smooth_scroll(page, 240, steps=6)
    if shot_name:
        _save_shot(page, shot_name, also_brain=brain_shot)
    cancel_btn = page.locator("#mobBtnCancelProf")
    if cancel_btn.is_visible():
        cancel_btn.click()
        _pause(page, 280, 440)
    _scroll_top(page)


def _visit(
    page,
    route: str,
    label: str,
    *,
    scroll_px: int = 0,
    shot_name: str | None = None,
    brain_shot: bool = False,
    check_no_letterbox: bool = False,
    check_desktop_sidebar: bool = False,
    check_poin_hero: bool = False,
    expect_no_bottom_nav: bool = False,
) -> None:
    print(f"  [visit] {label} -> {route}", flush=True)
    resp = page.goto(f"{BASE}{route}", wait_until="domcontentloaded", timeout=25000)
    assert resp is not None and resp.status < 400, f"[{label}] HTTP {resp.status if resp else 'None'} on {route}"
    _pause(page, 400, 620)
    _assert_page_clean(
        page,
        label,
        check_no_letterbox=check_no_letterbox,
        check_desktop_sidebar=check_desktop_sidebar,
        check_poin_hero=check_poin_hero,
        expect_no_bottom_nav=expect_no_bottom_nav,
    )
    if shot_name:
        _save_shot(page, shot_name, also_brain=brain_shot)
    if scroll_px > 0:
        _smooth_scroll(page, scroll_px, steps=5)


def _build_route_groups(ids: dict) -> dict:
    # Tuple format: (route, short_name, mobile_scroll_px, mobile_shot, mobile_brain_shot)
    return {
        "public": [
            ("/login", "login", 0, None, False),
            ("/login/advisor", "login_advisor", 0, None, False),
            ("/login/guest", "guest", 260, "01_mobile_guest.png", True),
            ("/login/forgot", "forgot", 0, "02_mobile_forgot.png", False),
            ("/login/privacypolicy", "privacy", 300, "03_mobile_privacy.png", False),
            (f"/globals/result_fin?ref={ids['checkfin_ref']}", "public_checkfin", 340, "04_mobile_public_checkfin.png", True),
            (f"/globals/result_rvw?ref={ids['polis_ref']}", "public_polis", 340, "05_mobile_public_polis.png", True),
            ("/globals/polisreview", "public_polisreview", 260, "05b_mobile_public_polisreview.png", True),
            ("/globals/marketresreview", "public_marketresreview", 260, "05c_mobile_public_marketresreview.png", False),
        ],
        "niche": [
            ("/absence/presence", "presence", 0, "06_mobile_presence.png", False),
            ("/polis/revadvisor", "revadvisor", 240, "07_mobile_revadvisor.png", True),
            ("/partner/form", "partner_form", 260, "08_mobile_partner_form.png", True),
            (f"/klaim/view?id={ids['klaim_id']}", "klaim_view", 280, "09_mobile_klaim_view.png", True),
            (f"/assessment/success?id={ids['wla_id']}", "wla_success", 260, "10_mobile_wla_success.png", False),
            ("/productivity/success", "legacy_success", 0, "11_mobile_legacy_success.png", False),
            ("/productivity/add_prospect", "add_prospect", 240, None, False),
            ("/productivity/add_alteration", "add_alteration", 240, None, False),
        ],
        "core_figma": [
            ("/home", "home_advisor", 340, "12_mobile_home_advisor.png", True),
            ("/productivity?tab=p10000&hide=1", "project100", 300, "15_mobile_project100.png", False),
            ("/productivity/mobile", "productivity_mobile", 240, None, False),
            ("/growthhub", "growthhub", 300, None, False),
            ("/growthhub/stats", "growthhub_stats", 280, None, False),
            ("/growthhub/job", "growthhub_job", 260, None, False),
            ("/growthhub/evolution", "growthhub_evolution", 260, None, False),
            ("/growthhub/townhall", "growthhub_townhall", 280, None, False),
            ("/leaderboard", "leaderboard", 260, "15b_mobile_leaderboard.png", False),
            ("/quest", "quest", 280, None, False),
            ("/quest/milestone", "quest_milestone", 260, None, False),
            (f"/quest/detail?id={ids['quest_id']}", "quest_detail", 220, None, False),
            ("/tryme", "tryme", 260, None, False),
            ("/coma", "coma", 320, "16_mobile_coma.png", False),
            ("/onfire", "onfire", 320, "17_mobile_onfire.png", False),
            ("/assessment", "assessment_wla", 220, None, False),
            ("/home/profile", "profile", 0, "18_mobile_profile.png", True),
        ],
        "secondary": [
            ("/poin", "poin", 280, "19_mobile_poin.png", True),
            ("/client", "client", 240, "20_mobile_client.png", False),
            ("/partner", "partner", 240, None, False),
            ("/partnership", "partnership", 220, None, False),
            ("/absence", "absence", 220, None, False),
            ("/absence/list", "absence_list", 240, None, False),
            ("/progress", "progress", 220, None, False),
            ("/notif", "notif", 240, None, False),
            ("/referral", "referral", 240, None, False),
            ("/prize", "prize", 260, None, False),
            ("/prize/redeem", "redeem", 260, "20b_mobile_redeem.png", True),
            ("/news", "news", 260, None, False),
            (f"/news/detail/{ids['news_id']}", "news_detail", 280, "21_mobile_news_detail.png", False),
            ("/daftar", "daftar", 240, None, False),
            ("/klaim", "klaim", 240, None, False),
            ("/klaim/start", "klaim_start", 240, None, False),
            ("/productivity/market_research", "market_research", 240, None, False),
            ("/checkfin", "checkfin", 240, None, False),
            (f"/checkfin/result?id={ids['checkfin_id']}", "checkfin_result", 260, None, False),
            ("/polis", "polis_review", 240, None, False),
            ("/polis/revsendiri", "polis_revsendiri", 220, None, False),
            (f"/polis/result?id={ids['polis_id']}", "polis_result", 260, None, False),
            ("/home/timeline", "timeline", 220, None, False),
            ("/home/changepass", "changepass", 0, None, False),
            ("/generate", "generate", 220, None, False),
            ("/generate/link", "generate_link", 220, None, False),
        ],
        "extra_fixed": [
            ("/productivity?tab=bingo&hide=1", "productivity_bingo", 240, None, False),
            ("/checkfin/start", "checkfin_start", 240, None, False),
            ("/polis/revsendiri2", "polis_revsendiri2", 240, None, False),
        ],
    }


def _finalize_segment(ctx, page, dest: Path) -> Path:
    vid = page.video
    ctx.close()
    assert vid is not None, f"Missing video handle for {dest.name}"
    vid.save_as(str(dest))
    assert dest.exists() and dest.stat().st_size > 1000, f"Saved segment missing or empty: {dest}"
    print(f"  [saved] {dest.name} ({dest.stat().st_size:,} bytes)", flush=True)
    return dest


def _concat_segments_to_unified_mp4(webm_paths: list[Path], out_mp4: Path, work_dir: Path) -> dict:
    assert webm_paths, "No WebM segments recorded"
    norm_parts: list[Path] = []
    for idx, wp in enumerate(webm_paths):
        assert wp.exists(), f"Missing recorded WebM segment: {wp}"
        part = work_dir / f"seg_{idx:02d}.mp4"
        print(f"  [ffmpeg] normalizing {wp.name} -> {part.name}", flush=True)
        subprocess.run(
            [
                FFMPEG_BIN, "-y", "-i", str(wp),
                "-vf", "scale=1440:900:force_original_aspect_ratio=decrease,pad=1440:900:(ow-iw)/2:(oh-ih)/2:color=#111318,fps=25,setsar=1",
                "-c:v", "libx264", "-preset", "veryfast", "-crf", "23",
                "-pix_fmt", "yuv420p", "-an",
                str(part),
            ],
            check=True,
            capture_output=True,
        )
        norm_parts.append(part)

    print(f"  [ffmpeg] concatenating {len(norm_parts)} segments -> {out_mp4.name}", flush=True)

    concat_list = work_dir / "concat.txt"
    concat_list.write_text(
        "\n".join(f"file '{p.resolve().as_posix()}'" for p in norm_parts),
        encoding="utf-8",
    )
    subprocess.run(
        [
            FFMPEG_BIN, "-y", "-f", "concat", "-safe", "0", "-i", str(concat_list),
            "-c", "copy", "-movflags", "+faststart",
            str(out_mp4),
        ],
        check=True,
        capture_output=True,
    )

    probe_raw = subprocess.check_output(
        [
            FFPROBE_BIN, "-v", "error", "-select_streams", "v:0",
            "-show_entries", "stream=codec_name,pix_fmt,width,height:format=duration,size",
            "-of", "json", str(out_mp4),
        ],
        text=True,
    )
    info = json.loads(probe_raw)
    stream = info["streams"][0]
    fmt = info["format"]
    assert stream["codec_name"] == "h264", f"Expected h264, got {stream}"
    assert stream["pix_fmt"] == "yuv420p", f"Expected yuv420p, got {stream}"
    assert float(fmt["duration"]) > 10.0, f"Unified MP4 too short: {fmt['duration']}s"
    assert int(fmt["size"]) > 100_000, f"Unified MP4 unexpectedly small: {fmt['size']} bytes"
    return {
        "codec": stream["codec_name"],
        "pix_fmt": stream["pix_fmt"],
        "width": int(stream["width"]),
        "height": int(stream["height"]),
        "duration": float(fmt["duration"]),
        "size": int(fmt["size"]),
    }


def test_unified_all_pages_responsive_figma_single_mp4():
    SHOT_DIR.mkdir(parents=True, exist_ok=True)
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    for stale in VIDEO_DIR.glob("_tmp_unified_*"):
        shutil.rmtree(stale, ignore_errors=True)
    raw_dir = Path(tempfile.mkdtemp(prefix="_tmp_unified_", dir=str(VIDEO_DIR)))

    ids = _resolve_sample_ids()
    groups = _build_route_groups(ids)
    bad_http: list[str] = []
    page_errors: list[str] = []
    segment_webms: list[Path] = []
    visited_routes: set[str] = set()

    with sync_playwright() as p:
        browser = _launch_headless_browser(p)

        # ==================== SEGMENT 1: MOBILE (402x874) FULL SWEEP ====================
        print("[SEGMENT 1/4] Mobile 402x874 full sweep", flush=True)
        mctx = browser.new_context(
            viewport={"width": 402, "height": 874},
            is_mobile=True,
            has_touch=True,
            device_scale_factor=1,
            record_video_dir=str(raw_dir / "s1"),
            record_video_size={"width": 402, "height": 874},
        )
        mpage = mctx.new_page()
        _attach_monitors(mpage, "mobile402", bad_http, page_errors)

        for route, name, scroll_px, shot, is_brain in groups["public"]:
            _visit(
                mpage,
                route,
                f"{name}@402",
                scroll_px=scroll_px,
                shot_name=shot,
                brain_shot=is_brain,
                expect_no_bottom_nav=True,
            )
            if name == "public_checkfin":
                share_cnt = mpage.evaluate(
                    "() => Array.from(document.querySelectorAll('button, a')).filter(el => /\\bshare\\b/i.test((el.innerText||'').trim()) && getComputedStyle(el).display !== 'none' && el.getBoundingClientRect().width > 10).length"
                )
                assert share_cnt <= 1, f"[public_checkfin@402] Duplicate visible Share buttons: {share_cnt}"
            if name == "public_polis":
                svg_cnt = mpage.locator("#container svg, #container2 svg").count()
                assert svg_cnt >= 1, "[public_polis@402] Public Policy Review charts/gauges rendered blank (0 SVG)"
            visited_routes.add(route)

        _login_advisor(mpage)

        for group_key in ("niche", "core_figma", "secondary", "extra_fixed"):
            for route, name, scroll_px, shot, is_brain in groups[group_key]:
                _visit(
                    mpage,
                    route,
                    f"{name}@402",
                    scroll_px=scroll_px,
                    shot_name=shot,
                    brain_shot=is_brain,
                    check_poin_hero=(name == "poin"),
                )
                visited_routes.add(route)
                if name == "profile":
                    _verify_profile_edit_containment(
                        mpage, "profile_edit@402", shot_name="18b_mobile_profile_edit_open.png", brain_shot=True
                    )

        segment_webms.append(_finalize_segment(mctx, mpage, raw_dir / "seg_01_mobile.webm"))

        # ==================== SEGMENT 2: SMOOTH RESPONSIVE RESIZE (402 -> 645 -> 820 -> 1440) ====================
        print("[SEGMENT 2/4] Smooth Responsive Resize 402 -> 645 -> 820 -> 1440", flush=True)
        rctx = browser.new_context(
            viewport={"width": 402, "height": 874},
            record_video_dir=str(raw_dir / "s2"),
            record_video_size={"width": 1440, "height": 900},
        )
        rpage = rctx.new_page()
        _attach_monitors(rpage, "resize", bad_http, page_errors)

        def _sweep_resize(route: str, name: str, check_lb: bool, is_authed: bool) -> None:
            rpage.set_viewport_size({"width": 402, "height": 874})
            rpage.goto(f"{BASE}{route}", wait_until="domcontentloaded", timeout=25000)
            _pause(rpage, 400, 600)
            _assert_page_clean(
                rpage,
                f"{name}@402",
                check_poin_hero=(name == "resize_poin"),
                expect_no_bottom_nav=(not is_authed),
            )
            for vw, vh in ((645, 900), (820, 900), (1440, 900)):
                rpage.set_viewport_size({"width": vw, "height": vh})
                _pause(rpage, 440, 660)
                _assert_page_clean(
                    rpage,
                    f"{name}@{vw}",
                    check_no_letterbox=(check_lb and vw == 645),
                    check_desktop_sidebar=(is_authed and vw >= 820),
                    check_poin_hero=(name == "resize_poin"),
                    expect_no_bottom_nav=(not is_authed),
                )
                if name == "resize_home" and vw == 645:
                    _save_shot(rpage, "22_mid645_home_fluid.png", also_brain=True)

        _sweep_resize("/login/guest", "resize_guest", True, False)
        _login_advisor(rpage)
        for route, name, check_lb in (
            ("/home", "resize_home", True),
            ("/coma", "resize_coma", True),
            ("/onfire", "resize_onfire", True),
            ("/productivity?tab=p10000&hide=1", "resize_p100", True),
            ("/poin", "resize_poin", False),
        ):
            _sweep_resize(route, name, check_lb, True)

        segment_webms.append(_finalize_segment(rctx, rpage, raw_dir / "seg_02_resize.webm"))

        # ==================== SEGMENT 3: MID (645x900) & TABLET (820x1024) ====================
        print("[SEGMENT 3/4] Mid 645x900 & Tablet 820x1024", flush=True)
        mid_ctx = browser.new_context(
            viewport={"width": 645, "height": 900},
            record_video_dir=str(raw_dir / "s3_mid"),
            record_video_size={"width": 645, "height": 900},
        )
        mid_page = mid_ctx.new_page()
        _attach_monitors(mid_page, "mid645", bad_http, page_errors)
        _visit(mid_page, "/login/guest", "guest@645", check_no_letterbox=True, expect_no_bottom_nav=True)
        _visit(mid_page, f"/globals/result_fin?ref={ids['checkfin_ref']}", "pub_fin@645", check_no_letterbox=True, expect_no_bottom_nav=True)
        _visit(mid_page, f"/globals/result_rvw?ref={ids['polis_ref']}", "pub_rvw@645", check_no_letterbox=True, expect_no_bottom_nav=True)
        _login_advisor(mid_page)
        for route, name in (
            ("/productivity/success", "success@645"),
            ("/polis/revadvisor", "revadvisor@645"),
            ("/partner/form", "partner_form@645"),
            (f"/klaim/view?id={ids['klaim_id']}", "klaim_view@645"),
            ("/poin", "poin@645"),
            ("/leaderboard", "leaderboard@645"),
        ):
            _visit(
                mid_page,
                route,
                name,
                check_no_letterbox=(route == "/productivity/success"),
                check_poin_hero=(route == "/poin"),
            )
        segment_webms.append(_finalize_segment(mid_ctx, mid_page, raw_dir / "seg_03_mid645.webm"))

        tab_ctx = browser.new_context(
            viewport={"width": 820, "height": 1024},
            record_video_dir=str(raw_dir / "s4_tab"),
            record_video_size={"width": 820, "height": 1024},
        )
        tab_page = tab_ctx.new_page()
        _attach_monitors(tab_page, "tab820", bad_http, page_errors)
        _login_advisor(tab_page)
        for route, name, shot in (
            ("/home", "home@820", None),
            ("/poin", "poin@820", "23_tablet820_poin_sidebar.png"),
            ("/klaim", "klaim@820", "23b_tablet820_klaim_pills.png"),
            ("/client", "client@820", None),
            ("/polis/revadvisor", "revadvisor@820", None),
            ("/partner/form", "partner_form@820", None),
        ):
            _visit(
                tab_page,
                route,
                name,
                shot_name=shot,
                brain_shot=(shot is not None),
                check_desktop_sidebar=True,
                check_poin_hero=(route == "/poin"),
            )
        segment_webms.append(_finalize_segment(tab_ctx, tab_page, raw_dir / "seg_04_tab820.webm"))

        # ==================== SEGMENT 4: DESKTOP (1440x900) FULL SWEEP ====================
        print("[SEGMENT 4/4] Desktop 1440x900 full sweep", flush=True)
        dctx = browser.new_context(
            viewport={"width": 1440, "height": 900},
            record_video_dir=str(raw_dir / "s5_desktop"),
            record_video_size={"width": 1440, "height": 900},
        )
        dpage = dctx.new_page()
        _attach_monitors(dpage, "desktop1440", bad_http, page_errors)

        desktop_public_shots = {
            "guest": ("24_desktop_guest.png", True),
            "privacy": ("25_desktop_privacy.png", False),
            "public_checkfin": ("26_desktop_public_checkfin.png", True),
            "public_polis": ("27_desktop_public_polis.png", True),
            "public_polisreview": ("27b_desktop_public_polisreview.png", True),
        }
        for route, name, scroll_px, _, _ in groups["public"]:
            dshot, dbrain = desktop_public_shots.get(name, (None, False))
            _visit(
                dpage,
                route,
                f"{name}@1440",
                scroll_px=min(scroll_px, 220),
                shot_name=dshot,
                brain_shot=dbrain,
                expect_no_bottom_nav=True,
            )
            if name == "public_polis":
                svg_cnt = dpage.locator("#container svg, #container2 svg").count()
                assert svg_cnt >= 1, "[public_polis@1440] Public Policy Review charts/gauges rendered blank (0 SVG)"

        _login_advisor(dpage)

        desktop_auth_shots = {
            "revadvisor": ("28_desktop_revadvisor.png", True),
            "partner_form": ("29_desktop_partner_form.png", False),
            "klaim_view": ("30_desktop_klaim_view.png", False),
            "home_advisor": ("31_desktop_home_advisor.png", True),
            "profile": ("32_desktop_profile.png", False),
            "poin": ("33_desktop_poin.png", True),
            "coma": ("34_desktop_coma.png", False),
            "onfire": ("35_desktop_onfire.png", False),
        }
        for group_key in ("niche", "core_figma", "secondary", "extra_fixed"):
            for route, name, scroll_px, _, _ in groups[group_key]:
                dshot, dbrain = desktop_auth_shots.get(name, (None, False))
                _visit(
                    dpage,
                    route,
                    f"{name}@1440",
                    scroll_px=(180 if dshot else 0),
                    shot_name=dshot,
                    brain_shot=dbrain,
                    check_desktop_sidebar=True,
                    check_poin_hero=(name == "poin"),
                )
                if name == "profile":
                    _verify_profile_edit_containment(dpage, "profile_edit@1440")

        segment_webms.append(_finalize_segment(dctx, dpage, raw_dir / "seg_05_desktop.webm"))
        browser.close()

    assert not bad_http, f"Unexpected HTTP errors (>=500 or dead cdn-cgi 404): {bad_http}"
    assert not page_errors, f"Unexpected JS pageerrors: {page_errors}"

    meta = _concat_segments_to_unified_mp4(segment_webms, OUT_MP4, raw_dir)
    shutil.rmtree(raw_dir, ignore_errors=True)
    print(
        f"UNIFIED SINGLE MP4 VERIFIED: {OUT_MP4} | "
        f"{meta['codec']} {meta['pix_fmt']} {meta['width']}x{meta['height']} | "
        f"{meta['duration']:.2f}s | {meta['size']:,} bytes | routes={len(visited_routes)}"
    )
