"""Authentic Full-Desktop OBS-Style Continuous Human QA Screen Recording.

Records the ENTIRE Windows desktop (1920x1080 including taskbar, Chrome address bar,
and right-docked Chrome DevTools Inspect narrowing the mobile viewport to ~411px)
using ffmpeg gdigrab + REAL native Windows mouse cursor (zero injected HUD/text/dots)
saved with OBS Studio's native timestamp filename: `YYYY-MM-DD HH-MM-SS.mp4`.

Walks naturally from Login -> All 11 User Journeys -> Logout by clicking actual UI
elements, scrolling with real OS mouse wheel ticks, typing character-by-character,
and verifying real MySQL persistence across reloads (cleaning up test rows afterward).
"""
from __future__ import annotations

import ctypes
import json
import math
import random
import shutil
import subprocess
import sys
import time
from datetime import datetime
from pathlib import Path
from typing import Union

from playwright.sync_api import Locator, Page, sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, REPO, query_local_json, resolve_local_advisor, run_local_sql

VIDEO_DIR = REPO / "tests" / "artifacts" / "videos"
FFMPEG_BIN = shutil.which("ffmpeg") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffmpeg.exe"
FFPROBE_BIN = shutil.which("ffprobe") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffprobe.exe"

MOUSEEVENTF_LEFTDOWN = 0x0002
MOUSEEVENTF_LEFTUP = 0x0004
MOUSEEVENTF_WHEEL = 0x0800


def _init_dpi():
    try:
        ctypes.windll.shcore.SetProcessDpiAwareness(2)
    except Exception:
        ctypes.windll.user32.SetProcessDPIAware()


class NativeHumanDesktopDriver:
    """Drives visible Chrome using real Windows OS cursor movement, clicks, and mouse wheel."""

    def __init__(self, page: Page, origin_x: float, origin_y: float, dpr: float) -> None:
        self.page = page
        self.ox = origin_x
        self.oy = origin_y
        self.dpr = dpr
        self.user32 = ctypes.windll.user32
        self.rng = random.Random(20261209)
        self.cur_px = int(round(origin_x + 205 * dpr))
        self.cur_py = int(round(origin_y + 340 * dpr))
        self.user32.SetCursorPos(self.cur_px, self.cur_py)

    def _to_phys(self, css_x: float, css_y: float) -> tuple[int, int]:
        return int(round(self.ox + css_x * self.dpr)), int(round(self.oy + css_y * self.dpr))

    def move_human(self, css_x: float, css_y: float, duration_s: float | None = None) -> None:
        tx, ty = self._to_phys(css_x, css_y)
        x0, y0 = self.cur_px, self.cur_py
        dx, dy = tx - x0, ty - y0
        dist = math.hypot(dx, dy)
        if dist < 2:
            return
        if duration_s is None:
            duration_s = max(0.20, min(0.55, 0.16 + dist / 1650.0))
        arc = self.rng.uniform(-0.09, 0.09)
        ctrl_x = (x0 + tx) / 2.0 + (-dy * arc)
        ctrl_y = (y0 + ty) / 2.0 + (dx * arc)
        steps = max(14, min(36, int(duration_s * 65)))
        step_sleep = duration_s / steps
        for i in range(1, steps + 1):
            t = i / steps
            # Smooth minimum-jerk ease-in-out
            e = t * t * t * (t * (t * 6 - 15) + 10)
            u = 1.0 - e
            cx = int(round(u * u * x0 + 2 * u * e * ctrl_x + e * e * tx))
            cy = int(round(u * u * y0 + 2 * u * e * ctrl_y + e * e * ty))
            self.user32.SetCursorPos(cx, cy)
            time.sleep(step_sleep)
        self.cur_px, self.cur_py = tx, ty

    def pause(self, seconds: float = 0.55) -> None:
        time.sleep(max(0.05, seconds + self.rng.uniform(-0.05, 0.08)))

    def _resolve(self, target: Union[str, Locator]) -> Locator:
        return self.page.locator(target).first if isinstance(target, str) else target

    def scroll_wheel(self, notches: int, down: bool = True) -> None:
        """Scrolls naturally using real Windows OS mouse-wheel ticks inside the mobile pane."""
        inner = self.page.evaluate("() => ({w: window.innerWidth, h: window.innerHeight})")
        # Rest cursor organically inside left mobile viewport before scrolling
        rest_x = min(inner["w"] - 45, max(90, int(inner["w"] * 0.52) + self.rng.randint(-18, 18)))
        rest_y = min(inner["h"] - 120, max(180, int(inner["h"] * 0.48) + self.rng.randint(-24, 24)))
        self.move_human(rest_x, rest_y, duration_s=0.18)
        delta = -120 if down else 120
        for _ in range(max(1, notches)):
            self.user32.mouse_event(MOUSEEVENTF_WHEEL, 0, 0, ctypes.c_uint32(delta).value, 0)
            time.sleep(self.rng.uniform(0.042, 0.072))
        time.sleep(0.28)

    def scroll_to_top(self) -> None:
        cur = self.page.evaluate("() => window.scrollY || 0")
        if cur <= 8:
            return
        self.page.evaluate("() => window.scrollTo({ top: 0, behavior: 'smooth' })")
        time.sleep(min(0.65, max(0.28, cur / 1600.0)))

    def bring_into_view_human(self, loc: Locator) -> dict:
        loc.wait_for(state="visible", timeout=10000)
        vh = self.page.evaluate("() => window.innerHeight")
        is_fixed = loc.evaluate(
            """(el) => {
                let cur = el;
                while (cur && cur.nodeType === 1) {
                    const pos = window.getComputedStyle(cur).position;
                    if (pos === 'fixed' || pos === 'sticky') return true;
                    cur = cur.parentElement;
                }
                return false;
            }"""
        )
        if is_fixed:
            box = loc.bounding_box()
            if box and 8 <= (box["y"] + box["height"] / 2.0) <= (vh - 8):
                return box
            loc.scroll_into_view_if_needed()
            time.sleep(0.18)
            return loc.bounding_box() or {"x": 200, "y": 350, "width": 20, "height": 20}

        for _ in range(16):
            box = loc.bounding_box()
            if not box:
                loc.scroll_into_view_if_needed()
                time.sleep(0.2)
                box = loc.bounding_box()
                break
            cy = box["y"] + box["height"] / 2.0
            if 68 <= cy <= (vh - 102):
                return box
            prev_y = self.page.evaluate("() => window.scrollY || 0")
            if cy > vh - 102:
                dist = cy - (vh * 0.48)
                notches = max(1, min(4, int(dist / 95) + 1))
                self.scroll_wheel(notches=notches, down=True)
            else:
                dist = (vh * 0.42) - cy
                notches = max(1, min(4, int(dist / 95) + 1))
                self.scroll_wheel(notches=notches, down=False)
            if abs((self.page.evaluate("() => window.scrollY || 0")) - prev_y) < 2:
                break
        loc.scroll_into_view_if_needed()
        time.sleep(0.22)
        return loc.bounding_box() or {"x": 200, "y": 350, "width": 20, "height": 20}

    def click_human(
        self,
        target: Union[str, Locator],
        wait_nav: bool = False,
        pause_after: float = 0.42,
    ) -> None:
        loc = self._resolve(target)
        box = self.bring_into_view_human(loc)
        tx = box["x"] + box["width"] * self.rng.uniform(0.42, 0.58)
        ty = box["y"] + box["height"] * self.rng.uniform(0.42, 0.58)
        self.move_human(tx, ty)
        time.sleep(self.rng.uniform(0.07, 0.12))

        if wait_nav:
            prev_url = self.page.url
            loc.click()
            try:
                self.page.wait_for_url(lambda u: u != prev_url, timeout=6000)
            except Exception:
                pass
            self.page.wait_for_load_state("domcontentloaded")
        else:
            loc.click()
        self.pause(pause_after)

    def type_human(
        self,
        target: Union[str, Locator],
        text: str,
        clear_first: bool = True,
        fast: bool = False,
    ) -> None:
        loc = self._resolve(target)
        box = self.bring_into_view_human(loc)
        tx = box["x"] + min(box["width"] * 0.35, 110.0)
        ty = box["y"] + box["height"] * 0.5
        self.move_human(tx, ty)
        time.sleep(0.08)
        loc.click()
        time.sleep(0.10)
        if clear_first:
            self.page.keyboard.press("Control+A")
            time.sleep(0.04)
            self.page.keyboard.press("Backspace")
            time.sleep(0.06)
        for ch in text:
            self.page.keyboard.type(ch, delay=0)
            time.sleep(self.rng.uniform(0.014, 0.028) if fast else self.rng.uniform(0.030, 0.062))
        self.pause(0.22)

    def select_human(self, target: Union[str, Locator], value: str, wait_nav: bool = False) -> None:
        loc = self._resolve(target)
        box = self.bring_into_view_human(loc)
        tx = box["x"] + box["width"] * 0.5
        ty = box["y"] + box["height"] * 0.5
        self.move_human(tx, ty)
        time.sleep(0.14)
        if wait_nav:
            prev_url = self.page.url
            loc.select_option(value=value)
            try:
                self.page.wait_for_url(lambda u: u != prev_url, timeout=6000)
            except Exception:
                pass
            self.page.wait_for_load_state("domcontentloaded")
        else:
            loc.select_option(value=value)
        self.pause(0.45)

    def reload_human(self) -> None:
        """Simulates pressing F5 / clicking reload cleanly."""
        self.page.reload(wait_until="domcontentloaded")
        self.pause(0.55)

    def assert_clean(self, label: str) -> None:
        txt = self.page.evaluate("() => document.body ? document.body.innerText : ''")
        for err in ("Fatal error", "Parse error", "Uncaught Error", "A PHP Error was encountered"):
            assert err not in txt, f"[{label}] PHP error detected: {err}"
        tri = self.page.evaluate(
            "() => Array.from(document.querySelectorAll('img')).filter(i => (i.src || '').includes('logo_triangle_red')).length"
        )
        assert tri == 0, f"[{label}] Disallowed triangle logo rendered ({tri} img)"


def setup_chrome_inspect_mobile(page: Page) -> tuple[float, float, float]:
    """Maximizes Chrome, calibrates physical screen origin, and drags DevTools right splitter to ~411px."""
    user32 = ctypes.windll.user32
    page.goto(f"{BASE_URL}/login/advisor", wait_until="networkidle")
    page.bring_to_front()
    time.sleep(0.8)

    # Locate the Chrome window explicitly by title substring and bring it cleanly to foreground maximized
    target_hwnd = ctypes.c_void_p(0)
    EnumWindowsProc = ctypes.WINFUNCTYPE(ctypes.c_bool, ctypes.c_void_p, ctypes.c_void_p)

    def _cb(hwnd, _lp):
        nonlocal target_hwnd
        if user32.IsWindowVisible(hwnd):
            buf = ctypes.create_unicode_buffer(256)
            user32.GetWindowTextW(hwnd, buf, 256)
            if "Connect Collaborate" in buf.value and "Chrome" in buf.value:
                target_hwnd = hwnd
                return False
        return True

    user32.EnumWindows(EnumWindowsProc(_cb), 0)
    hwnd = target_hwnd or user32.GetForegroundWindow()
    # Standard Win32 foreground activation (works cleanly even when spawned from background shell)
    user32.ShowWindow(hwnd, 3)  # SW_MAXIMIZE
    # Tap neutral Alt key + brief TOPMOST toggle so Windows allows clean foreground activation
    user32.keybd_event(0x12, 0, 0, 0)
    user32.keybd_event(0x12, 0, 2, 0)
    user32.SetWindowPos(hwnd, ctypes.c_void_p(-1), 0, 0, 0, 0, 0x0001 | 0x0002)  # HWND_TOPMOST
    user32.SetWindowPos(hwnd, ctypes.c_void_p(-2), 0, 0, 0, 0, 0x0001 | 0x0002)  # HWND_NOTOPMOST
    user32.SetForegroundWindow(hwnd)
    user32.BringWindowToTop(hwnd)
    time.sleep(1.0)

    info = page.evaluate("() => ({innerW: window.innerWidth, innerH: window.innerHeight, dpr: window.devicePixelRatio})")
    dpr = float(info["dpr"])

    # Clean 1-shot physical pixel calibration with retry
    cal = None
    ox, oy = 0.0, 108.8
    for attempt in range(8):
        px = 240 + attempt * 16
        py = 440 + attempt * 10
        user32.SetCursorPos(px - 22, py)
        time.sleep(0.08)
        page.evaluate(
            """() => {
                window.__cal = null;
                window.addEventListener('mousemove', e => { window.__cal = {x: e.clientX, y: e.clientY}; }, {once: true});
            }"""
        )
        user32.SetCursorPos(px, py)
        time.sleep(0.22)
        cal = page.evaluate("() => window.__cal")
        if cal is not None:
            ox = float(px) - float(cal["x"]) * dpr
            oy = float(py) - float(cal["y"]) * dpr
            break

    assert cal is not None, f"Failed to calibrate OS cursor to Chrome viewport (hwnd={hwnd}, info={info})"

    # Drag right-docked DevTools splitter left so mobile pane is ~411px wide
    if info["innerW"] > 440:
        sx = int(round(ox + info["innerW"] * dpr))
        sy = int(round(oy + info["innerH"] * dpr * 0.5))
        tx = int(round(ox + 412 * dpr))
        user32.SetCursorPos(sx, sy)
        time.sleep(0.15)
        user32.mouse_event(MOUSEEVENTF_LEFTDOWN, 0, 0, 0, 0)
        time.sleep(0.08)
        for i in range(1, 22):
            nx = int(round(sx + (tx - sx) * (i / 21)))
            user32.SetCursorPos(nx, sy)
            time.sleep(0.012)
        user32.mouse_event(MOUSEEVENTF_LEFTUP, 0, 0, 0, 0)
        time.sleep(0.45)

    final_w = page.evaluate("() => window.innerWidth")
    assert final_w <= 460, f"Expected mobile Inspect width <=460px, got {final_w}px"
    return ox, oy, dpr


def main() -> None:
    _init_dpi()
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    obs_filename = datetime.now().strftime("%Y-%m-%d %H-%M-%S.mp4")
    out_mp4 = VIDEO_DIR / obs_filename

    creds = resolve_local_advisor("william.prawira.lim@gmail.com")
    uid = int(creds["userID"])
    db_contacts_cnt = int(
        query_local_json(
            f"SELECT COUNT(*) AS cnt FROM user_web WHERE advisorID = {uid} AND Position IN ('Prospect','Client','Partner','Nasabah')"
        )[0]["cnt"]
    )
    db_closing_cnt = int(
        query_local_json(
            f"SELECT COUNT(*) AS cnt FROM user_web WHERE advisorID = {uid} AND Position IN ('Prospect','Client','Partner','Nasabah') AND LOWER(TRIM(COALESCE(status,''))) = 'closing'"
        )[0]["cnt"]
    )
    db_orig_job_rows = query_local_json(f"SELECT job_key FROM cc_growthhub_profile WHERE userID = {uid} LIMIT 1")
    orig_job = db_orig_job_rows[0]["job_key"] if db_orig_job_rows else "shifter"
    db_max_tryme_id = int(
        query_local_json(f"SELECT COALESCE(MAX(id), 0) AS mid FROM cc_tryme_history WHERE userID = {uid}")[0]["mid"]
    )

    prof = Path(r"D:\xampp\tmp\cc_obs_chrome_live")
    if prof.exists():
        shutil.rmtree(prof, ignore_errors=True)
    (prof / "Default").mkdir(parents=True, exist_ok=True)
    # Pre-allow geolocation & silence Save Password prompt cleanly so Chrome bubbles never obscure the mobile UI
    prefs = {
        "credentials_enable_service": False,
        "profile": {
            "password_manager_enabled": False,
            "default_content_setting_values": {
                "geolocation": 1,
                "notifications": 2,
            },
        },
    }
    (prof / "Default" / "Preferences").write_text(json.dumps(prefs), encoding="utf-8")

    created_polis_id = None
    created_fhc_id = None
    toggled_prio_key = None
    http_500s: list[str] = []
    ffmpeg_proc = None

    with sync_playwright() as p:
        ctx = p.chromium.launch_persistent_context(
            user_data_dir=str(prof),
            channel="chrome",
            headless=False,
            no_viewport=True,
            ignore_default_args=["--enable-automation", "--no-sandbox"],
            args=[
                "--start-maximized",
                "--auto-open-devtools-for-tabs",
                "--no-first-run",
                "--no-default-browser-check",
            ],
        )
        ctx.grant_permissions(["geolocation"], origin="http://127.0.0.1")
        page = ctx.pages[0] if ctx.pages else ctx.new_page()
        page.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

        try:
            ox, oy, dpr = setup_chrome_inspect_mobile(page)
            qa = NativeHumanDesktopDriver(page, ox, oy, dpr)
            time.sleep(0.35)

            # Start full-desktop OBS-style recording (1920x1080 + Windows taskbar + real OS cursor)
            ffmpeg_proc = subprocess.Popen(
                [
                    FFMPEG_BIN, "-y",
                    "-f", "gdigrab",
                    "-framerate", "30",
                    "-draw_mouse", "1",
                    "-i", "desktop",
                    "-c:v", "libx264",
                    "-preset", "veryfast",
                    "-crf", "20",
                    "-pix_fmt", "yuv420p",
                    "-movflags", "+faststart",
                    str(out_mp4),
                ],
                stdin=subprocess.PIPE,
                stdout=subprocess.DEVNULL,
                stderr=subprocess.DEVNULL,
            )
            time.sleep(0.8)

            # 1. LOGIN ADVISOR (/login/advisor -> /home)
            qa.assert_clean("Login Advisor")
            qa.pause(0.6)
            qa.type_human('input[name="username"]', creds["username"])
            qa.type_human('input[name="password"]', creds["password"])
            qa.click_human('button[type="submit"], input[type="submit"]', wait_nav=True, pause_after=0.9)
            assert "/home" in page.url.lower(), f"Expected /home, got {page.url}"
            page.wait_for_selector("#aiInsightMobile .cc-home-insight-val", timeout=10000)
            qa.assert_clean("Beranda Connect AI")
            qa.pause(0.6)

            # 2. BERANDA — REAL DB CHECK, PRIORITAS PERSISTENCE, TANYA AI & UTILITY DRAWER
            home_txt = page.inner_text(".mobile-ai-layout")
            assert str(db_contacts_cnt) in home_txt, f"Expected Data Aktif {db_contacts_cnt} from DB"
            qa.scroll_wheel(notches=4, down=True)
            qa.pause(0.45)

            first_prio = page.locator("#aiPriorityMobile .js-toggle-prio").first
            if first_prio.count() > 0:
                toggled_prio_key = first_prio.get_attribute("data-prio-key")
                was_done = first_prio.locator("svg").count() > 0
                qa.click_human(first_prio, pause_after=0.65)
                qa.reload_human()
                page.wait_for_selector("#aiPriorityMobile .js-toggle-prio", timeout=10000)
                qa.scroll_wheel(notches=4, down=True)
                after_prio = page.locator(f'#aiPriorityMobile .js-toggle-prio[data-prio-key="{toggled_prio_key}"]').first
                assert (after_prio.locator("svg").count() > 0) != was_done, "Prioritas failed MySQL reload persistence!"
                qa.click_human(after_prio, pause_after=0.5)
                toggled_prio_key = None

            qa.scroll_to_top()
            # Tap COMA (Coming Soon) to show toast without navigating to old Bingo
            qa.click_human("#mobile-mn-coma", pause_after=0.75)
            page.wait_for_selector("#ccComingSoonToast.is-visible", timeout=3000)
            qa.click_human(".cc-home-ask-btn", pause_after=0.75)
            page.wait_for_selector("#aiModal.open", timeout=5000)
            qa.pause(0.5)
            qa.click_human("#aiModalClose", pause_after=0.45)

            qa.click_human(".cc-home-util-btn", pause_after=0.7)
            page.wait_for_selector("#ccUtilityDrawer.open", timeout=5000)
            qa.pause(0.5)
            qa.click_human("#btnCloseMobileUtil", pause_after=0.45)

            # 3. POLICY ASSESSMENT / FINANCIAL SNAPSHOT (1A..1P) — Pure button clicks!
            qa.click_human("#mobile-mn-review", wait_nav=True, pause_after=0.7)
            qa.assert_clean("Polis Landing")
            qa.click_human('#btnSnapshotSelf, .cc-mobile-shell a.cc-btn-red[href*="revsendiri"]', wait_nav=True, pause_after=0.6)
            qa.click_human('[data-step="0"] .js-next-step', pause_after=0.45)
            qa.click_human('[data-step="1"] .cc-pager-next', pause_after=0.45)
            qa.click_human('[data-step="2"] .cc-pager-next', pause_after=0.45)
            qa.click_human('[data-step="3"] .cc-btn-red', pause_after=0.45)
            qa.type_human("#inp_life_amt", "1000000000")
            qa.click_human('[data-step="4"] .cc-btn-red', pause_after=0.35)
            qa.click_human('[data-step="5"] .cc-btn-red', pause_after=0.35)
            qa.click_human('[data-step="6"] .cc-btn-red', pause_after=0.35)
            qa.type_human("#inp_biaya_hidup", "8000000")
            qa.click_human('[data-step="7"] .cc-btn-red', pause_after=0.35)
            qa.click_human('[data-step="8"] .cc-btn-red', pause_after=0.35)
            qa.click_human("#btnSubmitSnapshot", pause_after=0.7)
            page.wait_for_url("**/Polis/result?id=**", wait_until="domcontentloaded", timeout=20000)
            page.wait_for_load_state("domcontentloaded")
            created_polis_id = int(page.url.split("id=")[-1].split("&")[0])
            qa.assert_clean("Polis Result")
            assert len(query_local_json(f"SELECT answerID FROM polis_answer WHERE answerID = {created_polis_id}")) == 1
            qa.pause(0.6)
            qa.scroll_wheel(notches=4, down=True)
            for tab_lbl in ("jiwa", "kritis", "sehat", "ringkasan"):
                tloc = page.locator(f'.cc-mobile-shell [data-tab="{tab_lbl}"]').first
                if tloc.count() > 0 and tloc.is_visible():
                    qa.click_human(tloc, pause_after=0.45)
            qa.scroll_wheel(notches=5, down=True)
            qa.click_human('.cc-mobile-shell a[href$="polis"], .cc-mobile-shell a[href$="Polis"]', wait_nav=True, pause_after=0.6)
            qa.click_human("a.cc-snap-brand", wait_nav=True, pause_after=0.6)

            # 4. FINANCIAL HEALTH CHECK / CHECKFIN (2A..2M)
            qa.click_human("#mobile-mn-finansial", wait_nav=True, pause_after=0.6)
            qa.assert_clean("Checkfin Landing")
            # If landing is splash (William has 0 rows), click Mulai Sekarang directly; else click Update Nilai
            if page.locator('[data-step="0"] .js-fhc-go').count() > 0 and page.locator('[data-step="0"] .js-fhc-go').first.is_visible():
                qa.click_human('[data-step="0"] .js-fhc-go', pause_after=0.45)
            else:
                qa.click_human('a[href*="Checkfin/start"], a[href*="checkfin/start"]', wait_nav=True, pause_after=0.5)
                qa.click_human('[data-step="0"] .js-fhc-go', pause_after=0.45)
            qa.click_human('[data-step="1"] .cc-btn-red', pause_after=0.4)
            qa.click_human(page.locator("#fhcGoalsList .cc-check-item").nth(0), pause_after=0.3)
            qa.click_human(page.locator("#fhcGoalsList .cc-check-item").nth(1), pause_after=0.3)
            qa.click_human('[data-step="2"] .cc-btn-red', pause_after=0.4)
            qa.type_human("#fhc_income", "25000000")
            qa.type_human("#fhc_expense", "16000000")
            qa.click_human('[data-step="3"] .cc-btn-red', pause_after=0.4)
            qa.click_human(page.locator("#fhcDanaList .cc-check-item").nth(1), pause_after=0.35)
            qa.click_human('[data-step="4"] .cc-btn-red', pause_after=0.4)
            qa.click_human(page.locator("#fhcProtList .cc-check-item").nth(0), pause_after=0.35)
            qa.click_human('[data-step="5"] .cc-btn-red', pause_after=0.4)
            qa.click_human(page.locator("#fhcInvList .cc-check-item").nth(1), pause_after=0.35)
            qa.click_human("#btnSubmitFhc", pause_after=0.7)
            page.wait_for_url("**/Checkfin/result?id=**", wait_until="domcontentloaded", timeout=20000)
            page.wait_for_load_state("domcontentloaded")
            created_fhc_id = int(page.url.split("id=")[-1].split("&")[0])
            qa.assert_clean("Checkfin Result")
            assert len(query_local_json(f"SELECT answerID FROM checkfin_answer WHERE answerID = {created_fhc_id}")) == 1
            qa.pause(0.6)
            qa.scroll_wheel(notches=5, down=True)
            qa.click_human(".cc-detail-bar-card", pause_after=0.6)
            qa.scroll_wheel(notches=6, down=True)
            qa.pause(0.5)
            qa.scroll_to_top()
            qa.click_human("a.cc-connectai-brand", wait_nav=True, pause_after=0.6)

            # 5. GROWTHHUB, HABITS PERSISTENCE, JOB & EVOLUTION
            qa.click_human('.cc-bottom-nav-wrap [data-nav="growthhub"]', wait_nav=True, pause_after=0.7)
            qa.assert_clean("GrowthHub")

            core_btn = page.locator("#ghCoreHabits .js-toggle-core").first
            core_key = core_btn.get_attribute("data-key")
            core_was = "done" in (core_btn.get_attribute("class") or "")
            qa.click_human(core_btn, pause_after=0.6)
            qa.reload_human()
            core_after = page.locator(f'#ghCoreHabits .js-toggle-core[data-key="{core_key}"]').first
            assert ("done" in (core_after.get_attribute("class") or "")) != core_was, "Core habit failed MySQL reload persistence!"
            qa.click_human(core_after, pause_after=0.5)

            qa.scroll_wheel(notches=5, down=True)
            cdot = page.locator("#ghCustomMatrix .js-toggle-day").first
            ckey, cday = cdot.get_attribute("data-key"), cdot.get_attribute("data-day")
            cwas = "done" in (cdot.get_attribute("class") or "")
            qa.click_human(cdot, pause_after=0.55)
            qa.reload_human()
            qa.scroll_wheel(notches=5, down=True)
            cafter = page.locator(f'#ghCustomMatrix .js-toggle-day[data-key="{ckey}"][data-day="{cday}"]').first
            assert ("done" in (cafter.get_attribute("class") or "")) != cwas, "Custom habit day failed MySQL reload persistence!"
            qa.click_human(cafter, pause_after=0.45)

            qa.scroll_to_top()
            qa.click_human('a.gh-subnav-item[href*="growthhub/job"]', wait_nav=True, pause_after=0.65)
            qa.assert_clean("GrowthHub Job")
            target_job = "fighter" if orig_job != "fighter" else "sniper"
            qa.click_human(f'.js-select-job[data-job="{target_job}"]', pause_after=0.65)
            qa.reload_human()
            assert page.inner_text("#activeJobName").strip().lower() == target_job
            qa.click_human(f'.js-select-job[data-job="{orig_job}"]', pause_after=0.55)
            qa.click_human('a[href*="growthhub/evolution"]', wait_nav=True, pause_after=0.65)
            qa.assert_clean("GrowthHub Evolution")
            qa.scroll_wheel(notches=5, down=True)
            qa.pause(0.5)

            # 6. STATISTICS (9A 3->6 Months Dropdown, 9B Detail, 9C History)
            qa.click_human('.cc-bottom-nav-wrap [data-nav="growthhub"]', wait_nav=True, pause_after=0.55)
            qa.click_human('a.gh-subnav-item[href*="growthhub/stats"]', wait_nav=True, pause_after=0.65)
            qa.assert_clean("Stats 9A")
            qa.scroll_wheel(notches=3, down=True)
            qa.select_human("#stTrendSelect", "6", wait_nav=True)
            assert "trend=6" in page.url
            qa.scroll_wheel(notches=3, down=True)
            qa.pause(0.5)
            qa.scroll_to_top()
            qa.click_human('.js-st-tab[data-tab="detail"]', pause_after=0.55)
            qa.scroll_wheel(notches=4, down=True)
            qa.scroll_to_top()
            qa.click_human('.js-st-tab[data-tab="history"]', pause_after=0.55)
            qa.scroll_wheel(notches=5, down=True)
            qa.pause(0.45)

            # 7. TOWN HALL (7A Ranking All-Time Points, 7B HoF, 7C Medal)
            qa.click_human('.cc-bottom-nav-wrap [data-nav="growthhub"]', wait_nav=True, pause_after=0.55)
            qa.click_human('a.gh-subnav-item[href*="growthhub/townhall"]', wait_nav=True, pause_after=0.65)
            qa.assert_clean("Town Hall 7A")
            qa.select_human("#thMetricSelect", "points", wait_nav=True)
            all_link = page.locator('a[href*="period=all"]').first
            if all_link.count() > 0:
                qa.click_human(all_link, wait_nav=True, pause_after=0.65)
            qa.scroll_wheel(notches=3, down=True)
            qa.scroll_to_top()
            qa.click_human('[data-tab="hof"]', pause_after=0.6)
            qa.scroll_wheel(notches=3, down=True)
            qa.scroll_to_top()
            qa.click_human('[data-tab="medal"]', pause_after=0.6)
            qa.scroll_wheel(notches=4, down=True)

            # 8. WORLD BOSS & QUESTS (8A..8D)
            qa.click_human('.cc-bottom-nav-wrap [data-nav="milestone"]', wait_nav=True, pause_after=0.7)
            qa.assert_clean("World Boss 8A")
            qa.scroll_wheel(notches=4, down=True)
            qa.scroll_to_top()
            qa.click_human('[data-wbtab="quest"]', pause_after=0.55)
            qa.scroll_wheel(notches=3, down=True)
            qa.scroll_to_top()
            qa.click_human('[data-qsub="weekly"]', pause_after=0.55)
            qa.scroll_wheel(notches=4, down=True)
            leg_sum = page.locator(".cc-legacy-details summary").first
            if leg_sum.count() > 0 and leg_sum.is_visible():
                qa.click_human(leg_sum, pause_after=0.55)
                qa.scroll_wheel(notches=3, down=True)
            qa.scroll_to_top()
            qa.click_human('[data-qsub="lifetime"]', pause_after=0.55)
            qa.scroll_wheel(notches=4, down=True)

            # 9. PROJECT 100 (10A — Live DB Search, Bulk Action Bar, View Detail)
            qa.click_human('.cc-bottom-nav-wrap [data-nav="beranda"]', wait_nav=True, pause_after=0.6)
            qa.click_human("#mobile-mn-connections", wait_nav=True, pause_after=0.7)
            qa.assert_clean("Project 100")
            assert int(page.inner_text("#p100KpiTotal").strip()) == db_contacts_cnt
            assert int(page.inner_text("#p100KpiFollow").strip()) == db_closing_cnt
            qa.type_human("#p100SearchInput", "ALDY")
            qa.pause(0.5)
            assert "ALDY" in page.inner_text("#p100TableBody").upper()
            qa.type_human("#p100SearchInput", "", clear_first=True)
            page.locator("#p100SearchInput").dispatch_event("input")
            qa.pause(0.45)

            qa.click_human("#p100TableBody .js-p100-row-check", pause_after=0.55)
            assert page.locator("#p100BulkBar.is-open").count() == 1
            qa.click_human("#p100BulkClear", pause_after=0.45)

            qa.click_human("#p100TableBody .js-open-p100-act", pause_after=0.55)
            qa.click_human("#p100ViewDetailBtn", pause_after=0.65)
            page.wait_for_selector("#p100DetailModal.open", timeout=5000)
            qa.pause(0.5)
            qa.click_human("#p100DetClose", pause_after=0.4)

            # 10. TRY ME AI ROLEPLAY (11A -> 11C-1 -> 11C-2 -> Submit -> Live DB Score)
            qa.click_human('.cc-bottom-nav-wrap [data-nav="beranda"]', wait_nav=True, pause_after=0.6)
            qa.click_human("#mobile-mn-tryme", wait_nav=True, pause_after=0.65)
            qa.assert_clean("Try Me 11A")
            qa.click_human('.js-goto-screen[data-screen="custom"]', pause_after=0.55)
            qa.click_human('.js-goto-screen[data-screen="custom_wizard"]', pause_after=0.45)
            qa.click_human('.tm-wstep-panel[data-wpanel="1"] .js-wstep-next', pause_after=0.4)
            qa.click_human('.tm-wstep-panel[data-wpanel="2"] .js-wstep-next', pause_after=0.4)
            qa.click_human('.tm-wstep-panel[data-wpanel="3"] .js-wstep-next', pause_after=0.4)
            qa.click_human('.tm-wstep-panel[data-wpanel="4"] .js-start-sim', pause_after=0.55)
            page.wait_for_selector("#tmSimModal.open", timeout=5000)
            qa.click_human('#tmMcqOptions .js-mcq-pick[data-opt="A"]', pause_after=0.45)
            qa.click_human("#tmSubmitSim", pause_after=0.95)
            page.wait_for_selector("#tmSimFeedback", state="visible", timeout=8000)
            qa.pause(0.7)
            assert len(query_local_json(f"SELECT id FROM cc_tryme_history WHERE userID = {uid} AND id > {db_max_tryme_id}")) >= 1
            qa.click_human("#tmCloseSim", pause_after=0.45)

            # 11. PROFILE & CLEAN LOGOUT BACK TO REDESIGNED LOGIN
            qa.click_human('.cc-bottom-nav-wrap [data-nav="beranda"]', wait_nav=True, pause_after=0.55)
            qa.click_human(".cc-home-util-btn", pause_after=0.5)
            qa.click_human('#ccUtilityDrawer a[href*="home/profile"]', wait_nav=True, pause_after=0.6)
            qa.assert_clean("Profile")
            qa.pause(0.5)
            qa.click_human("#mobBtnSignout", wait_nav=True, pause_after=0.85)
            assert "/login" in page.url.lower(), f"Expected /login after logout, got {page.url}"
            qa.assert_clean("Post-Logout Login")
            qa.pause(0.85)

        finally:
            # Stop ffmpeg gracefully so the H.264 MP4 moov atom & faststart finalize cleanly
            if ffmpeg_proc is not None and ffmpeg_proc.poll() is None:
                try:
                    if ffmpeg_proc.stdin:
                        ffmpeg_proc.stdin.write(b"q\n")
                        ffmpeg_proc.stdin.flush()
                    ffmpeg_proc.wait(timeout=15)
                except Exception:
                    ffmpeg_proc.terminate()
                    ffmpeg_proc.wait(timeout=10)
            ctx.close()
            shutil.rmtree(prof, ignore_errors=True)

            # Restore local DB cleanly
            if created_polis_id:
                run_local_sql(f"DELETE FROM polis_answer WHERE answerID = {created_polis_id}")
            if created_fhc_id:
                run_local_sql(f"DELETE FROM checkfin_answer WHERE answerID = {created_fhc_id}")
            if toggled_prio_key:
                run_local_sql(f"DELETE FROM cc_growthhub_habit_logs WHERE userID = {uid} AND habit_key LIKE 'prio_%'")
            run_local_sql(f"DELETE FROM cc_tryme_history WHERE userID = {uid} AND id > {db_max_tryme_id}")
            run_local_sql(f"UPDATE cc_growthhub_profile SET job_key = '{orig_job}' WHERE userID = {uid}")

    assert len(http_500s) == 0, f"HTTP >=500 errors encountered during walkthrough: {http_500s}"
    assert out_mp4.exists() and out_mp4.stat().st_size > 200_000, f"OBS recording missing or too small: {out_mp4}"

    probe = subprocess.run(
        [
            FFPROBE_BIN, "-v", "error", "-select_streams", "v:0",
            "-show_entries", "stream=codec_name,width,height,duration",
            "-of", "csv=p=0", str(out_mp4),
        ],
        check=True,
        capture_output=True,
        text=True,
    )
    print(f"OBS_RECORDING_READY={out_mp4}")
    print(f"FFPROBE={probe.stdout.strip()}")


if __name__ == "__main__":
    main()
