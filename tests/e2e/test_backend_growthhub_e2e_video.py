"""Layer 3 Headless Fullscreen E2E Video Simulation:
Simulates a real user manually testing ALL GrowthHub features in /backend
(Login, Sidebar Navigation, Variabel Konfigurasi, Master Core Habits CRUD +
Auto-Trigger config + Toggle Active + Delete, Master Job Classes Edit,
Data & Export GrowthHub KPI/Filter/Edit Advisor Profile/4 Tabs/Export Excel)
using a clean natural SVG pointer cursor with subtle click ripples and human
typing speed. NO text overlays, NO captions, clean fullscreen 1440x900 MP4.
"""
import json
import math
import shutil
import subprocess
import sys
from pathlib import Path

import openpyxl
from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, PHP_BIN, REPO, query_local_json, run_local_sql

BACKEND_URL = f"{BASE_URL}/backend"
ARTIFACTS_DIR = Path(__file__).resolve().parents[1] / "artifacts"
SHOTS_DIR = ARTIFACTS_DIR / "screenshots" / "backend_growthhub"
VIDEOS_DIR = ARTIFACTS_DIR / "videos"
SHOTS_DIR.mkdir(parents=True, exist_ok=True)
VIDEOS_DIR.mkdir(parents=True, exist_ok=True)

FFMPEG_BIN = (
    shutil.which("ffmpeg")
    or r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffmpeg.exe"
)
FFPROBE_BIN = (
    shutil.which("ffprobe")
    or r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffprobe.exe"
)

# Clean natural mouse pointer cursor only (no banners, no HUD text, no captions)
CURSOR_INIT_JS = """
(() => {
  if (window.__ccCursorInstalled) return;
  window.__ccCursorInstalled = true;

  const ensureCursor = () => {
    if (!document.body || document.getElementById('__cc_fake_cursor')) return;

    const style = document.createElement('style');
    style.id = '__cc_fake_cursor_style';
    style.textContent = `
      #__cc_fake_cursor {
        position: fixed;
        top: 0;
        left: 0;
        width: 24px;
        height: 28px;
        pointer-events: none;
        z-index: 2147483647;
        transform: translate(-100px, -100px);
        transform-origin: 2px 2px;
        transition: scale 0.08s ease-out;
        filter: drop-shadow(0 2px 3px rgba(0, 0, 0, 0.35));
      }
      #__cc_fake_cursor.pressing {
        scale: 0.88;
      }
      .__cc_click_ripple {
        position: fixed;
        width: 30px;
        height: 30px;
        margin-left: -15px;
        margin-top: -15px;
        border-radius: 50%;
        border: 2px solid rgba(54, 153, 255, 0.85);
        background: rgba(54, 153, 255, 0.16);
        pointer-events: none;
        z-index: 2147483646;
        animation: __cc_ripple_anim 0.42s cubic-bezier(0.22, 1, 0.36, 1) forwards;
      }
      @keyframes __cc_ripple_anim {
        0%   { transform: scale(0.35); opacity: 0.92; }
        100% { transform: scale(1.55); opacity: 0; }
      }
    `;
    document.head.appendChild(style);

    const cur = document.createElement('div');
    cur.id = '__cc_fake_cursor';
    cur.innerHTML = `
      <svg width="24" height="28" viewBox="0 0 24 28" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M2 2L2 22.5L7.4 17.5L11.2 25.5L14.4 24L10.7 16.2L18 15.8L2 2Z"
              fill="#FFFFFF" stroke="#111827" stroke-width="1.8" stroke-linejoin="round"/>
      </svg>
    `;
    document.body.appendChild(cur);

    window.addEventListener('mousemove', (e) => {
      const c = document.getElementById('__cc_fake_cursor');
      if (c) c.style.transform = `translate(${e.clientX}px, ${e.clientY}px)`;
    }, { passive: true, capture: true });

    window.addEventListener('mousedown', (e) => {
      const c = document.getElementById('__cc_fake_cursor');
      if (c) c.classList.add('pressing');
      const r = document.createElement('div');
      r.className = '__cc_click_ripple';
      r.style.left = `${e.clientX}px`;
      r.style.top = `${e.clientY}px`;
      document.body.appendChild(r);
      setTimeout(() => r.remove(), 460);
    }, { passive: true, capture: true });

    window.addEventListener('mouseup', () => {
      const c = document.getElementById('__cc_fake_cursor');
      if (c) c.classList.remove('pressing');
    }, { passive: true, capture: true });
  };

  const startObserver = () => {
    ensureCursor();
    if (document.documentElement) {
      const obs = new MutationObserver(ensureCursor);
      obs.observe(document.documentElement, { childList: true, subtree: false });
    }
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startObserver);
  } else {
    startObserver();
  }
})();
"""


def _resolve_local_backend_admin() -> dict:
    """Resolve an active Super Admin user with GrowthHub read_/_write access dynamically from local MySQL."""
    candidates = query_local_json(
        "SELECT u.username FROM user_web u "
        "INNER JOIN authority a ON a.userID = u.userID "
        "WHERE u.Position='Admin' AND u.active=1 "
        "AND (a.settings='read_/_write' OR a.mission_list='read_/_write') "
        "ORDER BY (u.username = 'Parsival') DESC, u.userID ASC LIMIT 5"
    )
    repo_posix = REPO.resolve().as_posix()
    for row in candidates:
        uname = row["username"]
        php_code = f"""
$_SERVER['HTTP_HOST'] = '127.0.0.1';
$_SERVER['DOCUMENT_ROOT'] = '{REPO.parent.resolve().as_posix()}';
$_SERVER['SCRIPT_NAME'] = '/connect-collaborate/backend/index.php';
function log_message($l, $m) {{}}
define('BASEPATH', '{repo_posix}/backend/system/');
define('APPPATH', '{repo_posix}/backend/application/');
require_once BASEPATH . 'libraries/Encryption.php';
$config = array();
include APPPATH . 'config/config.php';
$enc = new CI_Encryption(array('key' => $config['encryption_key']));
$m = new mysqli('localhost', 'root', '', 'advisor_portal_db');
$stmt = $m->prepare("SELECT userID, username, employee_name, password FROM user_web WHERE username=? AND Position='Admin' AND active=1 LIMIT 1");
$u = {json.dumps(uname)};
$stmt->bind_param('s', $u);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
if (!$r) {{ echo json_encode(array('error' => 'not_found')); exit(1); }}
$pw = $enc->decrypt($r['password']);
if (!$pw) {{ echo json_encode(array('error' => 'decrypt_failed')); exit(1); }}
echo json_encode(array('userID' => (int)$r['userID'], 'username' => $r['username'], 'name' => $r['employee_name'], 'password' => $pw));
"""
        proc = subprocess.run([PHP_BIN, "-r", php_code], capture_output=True, text=True)
        if proc.returncode == 0 and proc.stdout.strip():
            data = json.loads(proc.stdout.strip().splitlines()[-1])
            if data.get("password"):
                return data
    raise AssertionError("No active backend Admin user with GrowthHub write access found in local DB")


def _launch_headless_browser(p):
    """Launch a strictly headless browser in background (preferring Edge/Chrome/Chromium/Firefox)."""
    for launcher, kwargs in (
        (p.chromium, {"headless": True, "channel": "msedge"}),
        (p.chromium, {"headless": True, "channel": "chrome"}),
        (p.chromium, {"headless": True}),
        (p.firefox, {"headless": True}),
    ):
        try:
            return launcher.launch(**kwargs)
        except Exception:
            continue
    raise RuntimeError("No headless Playwright browser available")


def _assert_clean_screen(page, label: str) -> None:
    body = page.evaluate("() => document.body ? document.body.innerText : ''")
    for err_token in (
        "Fatal error",
        "Parse error",
        "Uncaught Error",
        "A PHP Error was encountered",
        "A Database Error Occurred",
    ):
        assert err_token not in body, f"[{label}] Server/PHP error detected: {err_token}"


class HumanCursor:
    def __init__(self, page, start_x: float = 720.0, start_y: float = 420.0):
        self.page = page
        self.x = start_x
        self.y = start_y

    def _move_to_xy(self, tx: float, ty: float, steps: int = 24, step_delay_ms: float = 16.0):
        sx, sy = self.x, self.y
        dx, dy = tx - sx, ty - sy
        dist = math.hypot(dx, dy)
        curve = min(40.0, dist * 0.13) * (1.0 if (int(tx + ty) % 2 == 0) else -1.0)
        nx, ny = (-dy / dist, dx / dist) if dist > 1.0 else (0.0, 0.0)
        cx, cy = (sx + tx) / 2.0 + nx * curve, (sy + ty) / 2.0 + ny * curve

        for i in range(1, steps + 1):
            t = i / steps
            e = 4 * t * t * t if t < 0.5 else 1 - pow(-2 * t + 2, 3) / 2
            bx = (1 - e) ** 2 * sx + 2 * (1 - e) * e * cx + e ** 2 * tx
            by = (1 - e) ** 2 * sy + 2 * (1 - e) * e * cy + e ** 2 * ty
            self.page.mouse.move(bx, by)
            self.page.wait_for_timeout(step_delay_ms)
        self.x, self.y = tx, ty

    def move_to(self, locator, pause_ms: int = 240, steps: int = 22):
        loc = locator.first
        loc.wait_for(state="visible", timeout=15000)
        loc.scroll_into_view_if_needed()
        self.page.wait_for_timeout(120)
        box = loc.bounding_box()
        assert box is not None, "Target element has no bounding box"
        tx = box["x"] + box["width"] * 0.5
        ty = box["y"] + box["height"] * 0.5
        self._move_to_xy(tx, ty, steps=steps)
        if pause_ms > 0:
            self.page.wait_for_timeout(pause_ms)
        return loc

    def click(self, locator, pause_before_ms: int = 200, pause_after_ms: int = 450, steps: int = 22):
        loc = self.move_to(locator, pause_ms=pause_before_ms, steps=steps)
        self.page.mouse.down()
        self.page.wait_for_timeout(85)
        self.page.mouse.up()
        if pause_after_ms > 0:
            self.page.wait_for_timeout(pause_after_ms)
        return loc

    def type_into(self, locator, text: str, clear_first: bool = True, delay_ms: int = 46):
        self.click(locator, pause_before_ms=170, pause_after_ms=110, steps=18)
        if clear_first:
            self.page.keyboard.press("Control+A")
            self.page.wait_for_timeout(80)
            self.page.keyboard.press("Backspace")
            self.page.wait_for_timeout(80)
        self.page.keyboard.type(text, delay=delay_ms)
        self.page.wait_for_timeout(200)

    def select_option(self, locator, value: str, pause_after_ms: int = 450):
        loc = self.move_to(locator, pause_ms=200, steps=18)
        loc.select_option(value=value)
        self.page.wait_for_timeout(pause_after_ms)

    def smooth_scroll(self, delta_y: int, steps: int = 10, pause_ms: int = 45):
        per = delta_y / steps
        for _ in range(steps):
            self.page.mouse.wheel(0, per)
            self.page.wait_for_timeout(pause_ms)


def _transcode_mp4(webm_path: Path, out_mp4: Path) -> None:
    assert Path(FFMPEG_BIN).exists() and Path(FFPROBE_BIN).exists(), "ffmpeg/ffprobe required"
    subprocess.run(
        [
            FFMPEG_BIN,
            "-y",
            "-i",
            str(webm_path),
            "-vf",
            "scale=1440:900,fps=25",
            "-c:v",
            "libx264",
            "-pix_fmt",
            "yuv420p",
            "-preset",
            "veryfast",
            "-crf",
            "21",
            "-movflags",
            "+faststart",
            "-an",
            str(out_mp4),
        ],
        check=True,
        capture_output=True,
    )
    probe = subprocess.run(
        [
            FFPROBE_BIN,
            "-v",
            "error",
            "-select_streams",
            "v:0",
            "-show_entries",
            "stream=codec_name,pix_fmt,width,height:format=duration,size",
            "-of",
            "default=noprint_wrappers=1",
            str(out_mp4),
        ],
        check=True,
        capture_output=True,
        text=True,
    )
    info = probe.stdout
    assert "codec_name=h264" in info, f"Expected h264: {info}"
    assert "pix_fmt=yuv420p" in info, f"Expected yuv420p: {info}"
    assert "width=1440" in info and "height=900" in info, f"Expected 1440x900: {info}"
    dur_line = [ln for ln in info.splitlines() if ln.startswith("duration=")]
    assert dur_line and float(dur_line[0].split("=", 1)[1]) > 10.0, f"Video too short: {info}"
    print("\nFFPROBE:", info.strip().replace("\n", " | "))


def test_backend_growthhub_human_cursor_e2e_video():
    admin = _resolve_local_backend_admin()
    demo_key = "core_follow_up_demo"
    demo_job_key = "navigator_demo"
    demo_quest_key = "weekly_demo_sprint"
    demo_medal_key = "demo_pioneer"
    demo_skill_key = "demo_referral_pitch"
    run_local_sql(f"DELETE FROM cc_growthhub_master_habits WHERE habit_key='{demo_key}'")
    run_local_sql(f"DELETE FROM cc_growthhub_master_jobs WHERE job_key='{demo_job_key}'")
    run_local_sql(f"DELETE FROM cc_growthhub_master_quests WHERE quest_key='{demo_quest_key}'")
    run_local_sql(f"DELETE FROM cc_growthhub_master_medals WHERE medal_key='{demo_medal_key}'")
    run_local_sql(f"DELETE FROM cc_growthhub_master_tryme_skills WHERE skill_key='{demo_skill_key}'")

    raw_settings = query_local_json("SELECT * FROM cc_growthhub_settings ORDER BY id ASC LIMIT 1")[0]
    orig_core_xp = str(raw_settings["habit_core_xp"])
    orig_custom_xp = str(raw_settings["habit_custom_xp"])

    console_errors: list[str] = []
    server_5xx: list[str] = []
    dialog_mode = {"action": "accept", "seen": []}

    with sync_playwright() as p:
        browser = _launch_headless_browser(p)
        ctx = browser.new_context(
            viewport={"width": 1440, "height": 900},
            accept_downloads=True,
            record_video_dir=str(VIDEOS_DIR),
            record_video_size={"width": 1440, "height": 900},
        )
        ctx.add_init_script(CURSOR_INIT_JS)
        page = ctx.new_page()
        page.on("pageerror", lambda err: console_errors.append(f"{page.url} :: {err}"))
        page.on(
            "response",
            lambda res: server_5xx.append(f"{res.status} {res.url}")
            if res.status >= 500
            else None,
        )

        def _handle_dialog(dialog):
            dialog_mode["seen"].append((dialog_mode["action"], dialog.message))
            page.wait_for_timeout(450)
            if dialog_mode["action"] == "dismiss":
                dialog.dismiss()
            else:
                dialog.accept()

        page.on("dialog", _handle_dialog)
        cursor = HumanCursor(page)

        # 1) Backend Super Admin Login
        page.goto(f"{BACKEND_URL}/Login", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(900)
        _assert_clean_screen(page, "backend_login")
        cursor.type_into(page.locator("#username"), admin["username"], delay_ms=55)
        cursor.type_into(page.locator("#password"), admin["password"], delay_ms=42)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#kt_login_signin_submit"), pause_after_ms=0)
        page.wait_for_timeout(1100)
        _assert_clean_screen(page, "backend_home")
        assert "/login" not in page.url.lower(), f"Login failed, stayed on {page.url}"
        page.screenshot(path=str(SHOTS_DIR / "be_gh_00_dashboard.png"))

        # 2) Sidebar Navigation: GrowthHub -> Master GrowthHub
        gh_toggle = page.locator("#kt_aside_menu a.menu-toggle:has-text('GrowthHub')")
        cursor.click(gh_toggle, pause_after_ms=550)
        master_link = page.locator("#kt_aside_menu a.menu-link:has-text('Master GrowthHub')")
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(master_link, pause_after_ms=0)
        page.wait_for_timeout(1000)
        _assert_clean_screen(page, "master_growthhub")
        page.screenshot(path=str(SHOTS_DIR / "be_gh_01_master_vars.png"))

        # 3) TAB 1: Variabel Konfigurasi (Edit -> Save -> Verify -> Restore -> Save)
        cursor.type_into(page.locator("#habit_core_xp"), "30", delay_ms=80)
        cursor.type_into(page.locator("#habit_custom_xp"), "20", delay_ms=80)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#btnSaveGhSettings"), pause_after_ms=0)
        page.wait_for_timeout(950)
        _assert_clean_screen(page, "master_vars_saved")
        assert "berhasil disimpan" in page.content().lower()
        assert page.locator("#habit_core_xp").input_value() == "30"
        assert page.locator("#habit_custom_xp").input_value() == "20"

        # Restore original XP bonus settings so DB stays clean
        cursor.type_into(page.locator("#habit_core_xp"), orig_core_xp, delay_ms=80)
        cursor.type_into(page.locator("#habit_custom_xp"), orig_custom_xp, delay_ms=80)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#btnSaveGhSettings"), pause_after_ms=0)
        page.wait_for_timeout(800)

        # 4) TAB 2: Master Core Habits (Add w/ Auto-Trigger -> Edit -> Toggle -> Delete)
        cursor.click(page.locator("a[href='#tab-habits']"), pause_after_ms=850)
        page.screenshot(path=str(SHOTS_DIR / "be_gh_02_master_habits.png"))

        cursor.click(page.locator("#btnAddMasterHabit"), pause_after_ms=650)
        cursor.type_into(page.locator("#mh_key"), demo_key, delay_ms=42)
        cursor.type_into(page.locator("#mh_title"), "Follow Up 2 Prospek", delay_ms=42)
        cursor.type_into(page.locator("#mh_subtitle"), "Hubungi 2 prospek aktif hari ini", delay_ms=34)
        cursor.select_option(page.locator("#mh_trigger"), "project100_prospect", pause_after_ms=550)
        assert page.locator("#mh_action_url").input_value() == "productivity/add_prospect"
        cursor.type_into(page.locator("#mh_target"), "2", delay_ms=70)
        cursor.select_option(page.locator("#mh_icon"), "people", pause_after_ms=350)
        cursor.type_into(page.locator("#mh_sort"), "9", delay_ms=70)
        page.screenshot(path=str(SHOTS_DIR / "be_gh_03_add_habit_modal.png"))

        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#btnSubmitMasterHabit"), pause_after_ms=0)
        page.wait_for_timeout(1000)
        _assert_clean_screen(page, "master_habits_after_add")
        assert demo_key in page.content(), "Newly created Core Habit must appear in table"

        # Edit created habit
        demo_row = page.locator("#MasterHabitsTable tbody tr", has_text=demo_key)
        cursor.click(demo_row.locator("button[title='Edit']"), pause_after_ms=650)
        cursor.type_into(page.locator("#mh_subtitle"), "Follow up 2 prospek prioritas harian", delay_ms=32)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#btnSubmitMasterHabit"), pause_after_ms=0)
        page.wait_for_timeout(900)
        assert "prioritas harian" in page.content()

        # Toggle Active -> Nonaktif -> Aktif
        demo_row = page.locator("#MasterHabitsTable tbody tr", has_text=demo_key)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(demo_row.locator("a[title='Aktif / Nonaktif']"), pause_after_ms=0)
        page.wait_for_timeout(850)
        demo_row = page.locator("#MasterHabitsTable tbody tr", has_text=demo_key)
        assert "Nonaktif" in demo_row.inner_text()

        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(demo_row.locator("a[title='Aktif / Nonaktif']"), pause_after_ms=0)
        page.wait_for_timeout(850)
        demo_row = page.locator("#MasterHabitsTable tbody tr", has_text=demo_key)
        assert "Aktif" in demo_row.inner_text()

        # Delete demo habit cleanly (confirm dialog auto-accepted)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(demo_row.locator("a[title='Hapus']"), pause_after_ms=0)
        page.wait_for_timeout(900)
        assert demo_key not in page.locator("#MasterHabitsTable").inner_text()

        # 5) TAB 3: Master Job Classes (Full Dynamic CRUD: Add -> Edit -> Toggle -> Cancel Delete -> Confirm Delete)
        cursor.click(page.locator("a[href='#tab-jobs']"), pause_after_ms=850)
        page.screenshot(path=str(SHOTS_DIR / "be_gh_04_master_jobs.png"))
        assert page.locator("#btnAddMasterJob").is_visible(), "Tambah Job Class button must be visible"

        # 5a. Add new dynamic Job Class ('Navigator') with custom compass icon
        cursor.click(page.locator("#btnAddMasterJob"), pause_after_ms=650)
        cursor.type_into(page.locator("#mj_key"), demo_job_key, delay_ms=42)
        cursor.type_into(page.locator("#mj_name"), "Navigator", delay_ms=48)
        cursor.type_into(page.locator("#mj_tagline"), "Penentu arah & strategi pertumbuhan tim", delay_ms=34)
        cursor.type_into(page.locator("#mj_desc"), "Unggul dalam memetakan peluang pasar dan membimbing strategi advisor.", delay_ms=26)
        cursor.select_option(page.locator("#mj_icon"), "compass", pause_after_ms=350)
        cursor.type_into(page.locator("#mj_sort"), "6", delay_ms=70)
        page.screenshot(path=str(SHOTS_DIR / "be_gh_04b_add_job_modal.png"))

        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#btnSubmitMasterJob"), pause_after_ms=0)
        page.wait_for_timeout(950)
        _assert_clean_screen(page, "master_jobs_after_add")
        assert "master job class baru berhasil ditambahkan" in page.content().lower()
        assert demo_job_key in page.locator("#MasterJobsTable").inner_text()
        page.screenshot(path=str(SHOTS_DIR / "be_gh_04c_jobs_after_add.png"))

        # 5b. Edit newly created Job Class
        demo_job_row = page.locator("#MasterJobsTable tbody tr", has_text=demo_job_key)
        cursor.click(demo_job_row.locator("button[title='Edit Job']"), pause_after_ms=650)
        cursor.type_into(page.locator("#mj_tagline"), "Strategis & adaptif membangun jaringan", delay_ms=32)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#btnSubmitMasterJob"), pause_after_ms=0)
        page.wait_for_timeout(900)
        assert "master job class berhasil diperbarui" in page.content().lower()
        assert "Strategis & adaptif" in page.locator("#MasterJobsTable").inner_text()

        # 5c. Toggle Active -> Nonaktif -> Aktif
        demo_job_row = page.locator("#MasterJobsTable tbody tr", has_text=demo_job_key)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(demo_job_row.locator("a[title='Aktif / Nonaktif']"), pause_after_ms=0)
        page.wait_for_timeout(850)
        demo_job_row = page.locator("#MasterJobsTable tbody tr", has_text=demo_job_key)
        assert "Nonaktif" in demo_job_row.inner_text()

        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(demo_job_row.locator("a[title='Aktif / Nonaktif']"), pause_after_ms=0)
        page.wait_for_timeout(850)
        demo_job_row = page.locator("#MasterJobsTable tbody tr", has_text=demo_job_key)
        assert "Aktif" in demo_job_row.inner_text()

        # 5d. Click Hapus -> DISMISS confirm dialog -> verify row is NOT deleted!
        dialog_mode["action"] = "dismiss"
        cursor.click(demo_job_row.locator("a[title='Hapus']"), pause_after_ms=650)
        assert demo_job_key in page.locator("#MasterJobsTable").inner_text(), "Dismissing delete confirmation must NOT delete Job Class!"

        # 5e. Click Hapus -> ACCEPT confirm dialog -> verify row IS deleted cleanly!
        dialog_mode["action"] = "accept"
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(demo_job_row.locator("a[title='Hapus']"), pause_after_ms=0)
        page.wait_for_timeout(900)
        assert "berhasil dihapus" in page.content().lower()
        assert demo_job_key not in page.locator("#MasterJobsTable").inner_text()
        assert any(act == "dismiss" and "Navigator" in msg for act, msg in dialog_mode["seen"])
        assert any(act == "accept" and "Navigator" in msg for act, msg in dialog_mode["seen"])

        # 5f. Inspect Tab 4 (Master Quests), Tab 5 (Master Medals), Tab 6 (Try Me Skills) — verify Add & Delete Confirm!
        cursor.click(page.locator("a[href='#tab-quests']"), pause_after_ms=750)
        page.screenshot(path=str(SHOTS_DIR / "be_gh_04d_master_quests.png"))
        cursor.click(page.locator("#btnAddMasterQuest"), pause_after_ms=550)
        cursor.type_into(page.locator("#mq_key"), demo_quest_key, delay_ms=36)
        cursor.type_into(page.locator("#mq_title"), "Weekly Demo Sprint", delay_ms=36)
        cursor.type_into(page.locator("#mq_desc"), "Sapa 5 prospek baru minggu ini", delay_ms=28)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#btnSubmitMasterQuest"), pause_after_ms=0)
        page.wait_for_timeout(800)
        assert demo_quest_key in page.locator("#MasterQuestsTable").inner_text()
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#MasterQuestsTable tbody tr", has_text=demo_quest_key).locator("a[title='Hapus']"), pause_after_ms=0)
        page.wait_for_timeout(750)
        assert demo_quest_key not in page.locator("#MasterQuestsTable").inner_text()

        cursor.click(page.locator("a[href='#tab-medals']"), pause_after_ms=750)
        page.screenshot(path=str(SHOTS_DIR / "be_gh_04e_master_medals.png"))
        cursor.click(page.locator("#btnAddMasterMedal"), pause_after_ms=550)
        cursor.type_into(page.locator("#mm_key"), demo_medal_key, delay_ms=36)
        cursor.type_into(page.locator("#mm_line1"), "Demo", delay_ms=42)
        cursor.type_into(page.locator("#mm_line2"), "Pioneer", delay_ms=42)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#btnSubmitMasterMedal"), pause_after_ms=0)
        page.wait_for_timeout(800)
        page.locator("#MasterMedalsTable_filter input").fill(demo_medal_key)
        page.wait_for_timeout(450)
        assert demo_medal_key in page.locator("#MasterMedalsTable").inner_text()
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#MasterMedalsTable tbody tr", has_text=demo_medal_key).locator("a[title='Hapus']"), pause_after_ms=0)
        page.wait_for_timeout(750)

        cursor.click(page.locator("a[href='#tab-tryme']"), pause_after_ms=750)
        page.screenshot(path=str(SHOTS_DIR / "be_gh_04f_master_tryme.png"))
        cursor.click(page.locator("#btnAddMasterTrymeSkill"), pause_after_ms=550)
        cursor.type_into(page.locator("#mt_key"), demo_skill_key, delay_ms=36)
        cursor.type_into(page.locator("#mt_name"), "Referral Pitch Demo", delay_ms=36)
        cursor.type_into(page.locator("#mt_desc"), "Latihan meminta referral secara natural", delay_ms=28)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#btnSubmitMasterTrymeSkill"), pause_after_ms=0)
        page.wait_for_timeout(800)
        assert demo_skill_key in page.locator("#MasterTrymeTable").inner_text()
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#MasterTrymeTable tbody tr", has_text=demo_skill_key).locator("a[title='Hapus']"), pause_after_ms=0)
        page.wait_for_timeout(750)
        assert demo_skill_key not in page.locator("#MasterTrymeTable").inner_text()

        # 6) Navigate to Data & Export GrowthHub (/backend/Growthhub/data)
        data_btn = page.locator("a:has-text('Lihat Data & Export Excel')")
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(data_btn, pause_after_ms=0)
        page.wait_for_timeout(1100)
        _assert_clean_screen(page, "growthhub_data")
        page.screenshot(path=str(SHOTS_DIR / "be_gh_05_data_profiles.png"))

        # Verify DataTable has real Advisor rows
        profile_rows = page.locator("#GhProfilesTable tbody tr")
        assert profile_rows.count() >= 1, "Expected seeded Advisor profiles in /backend/Growthhub/data"

        # Test Filter Job = Shifter -> Terapkan -> Reset
        cursor.select_option(page.locator("select[name='job']"), "shifter", pause_after_ms=450)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#btnFilterGhData"), pause_after_ms=0)
        page.wait_for_timeout(850)
        assert "Shifter" in page.locator("#GhProfilesTable").inner_text()
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("a.btn-secondary:has-text('Reset')"), pause_after_ms=0)
        page.wait_for_timeout(850)

        # Test Edit Advisor Profile Modal (Save +50 XP Bonus -> Verify -> Restore original)
        edit_prof_btn = page.locator("#GhProfilesTable tbody tr").first.locator("button[title='Edit Job / XP Bonus']")
        assert edit_prof_btn.count() > 0, "Edit Job / XP Bonus button must be visible for Super Admin"
        cursor.click(edit_prof_btn, pause_after_ms=750)
        orig_bonus_str = page.locator("#ep_bonus").input_value()
        bumped_bonus = str(int(orig_bonus_str or "0") + 50)
        cursor.type_into(page.locator("#ep_bonus"), bumped_bonus, delay_ms=75)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#btnSubmitEditProfile"), pause_after_ms=0)
        page.wait_for_timeout(900)
        assert "profil growthhub advisor berhasil diperbarui" in page.content().lower()

        # Restore original XP Bonus
        edit_prof_btn = page.locator("#GhProfilesTable tbody tr").first.locator("button[title='Edit Job / XP Bonus']")
        cursor.click(edit_prof_btn, pause_after_ms=650)
        cursor.type_into(page.locator("#ep_bonus"), orig_bonus_str, delay_ms=75)
        with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
            cursor.click(page.locator("#btnSubmitEditProfile"), pause_after_ms=0)
        page.wait_for_timeout(800)

        # Browse Tab 2 (Habits Advisor), Tab 3 (Log Harian), Tab 4 (Riwayat Try Me)
        cursor.click(page.locator("a[href='#data-habits']"), pause_after_ms=900)
        page.screenshot(path=str(SHOTS_DIR / "be_gh_06_data_habits.png"))
        cursor.smooth_scroll(260, steps=8, pause_ms=45)
        page.wait_for_timeout(450)
        cursor.smooth_scroll(-260, steps=8, pause_ms=35)

        cursor.click(page.locator("a[href='#data-logs']"), pause_after_ms=900)
        page.screenshot(path=str(SHOTS_DIR / "be_gh_07_data_logs.png"))
        cursor.smooth_scroll(240, steps=8, pause_ms=45)
        page.wait_for_timeout(450)
        cursor.smooth_scroll(-240, steps=8, pause_ms=35)

        cursor.click(page.locator("a[href='#data-tryme']"), pause_after_ms=900)
        page.screenshot(path=str(SHOTS_DIR / "be_gh_08_data_tryme.png"))

        # Open Export Excel dropdown -> test single-sheet export -> test full 4-sheet export
        cursor.click(page.locator(".dropdown-toggle-split"), pause_after_ms=850)
        page.screenshot(path=str(SHOTS_DIR / "be_gh_09_export_menu.png"))
        with page.expect_download(timeout=30000) as dl_single:
            cursor.click(page.locator(".dropdown-item:has-text('Export Profil & XP Advisor')"), pause_after_ms=0)
        assert dl_single.value.suggested_filename.endswith(".xlsx")
        page.wait_for_timeout(650)

        with page.expect_download(timeout=30000) as dl_info:
            cursor.click(page.locator("#btnExportGhAll"), pause_after_ms=0)
        download = dl_info.value
        assert download.suggested_filename.endswith(".xlsx"), f"Unexpected filename: {download.suggested_filename}"
        export_path = ARTIFACTS_DIR / "growthhub_e2e_export.xlsx"
        download.save_as(str(export_path))
        wb = openpyxl.load_workbook(str(export_path))
        assert wb.sheetnames == [
            "Profil XP Advisor",
            "Habits Advisor",
            "Habit Logs",
            "Riwayat Try Me",
        ], f"Unexpected Excel sheets: {wb.sheetnames}"
        assert wb["Profil XP Advisor"].max_row >= 6, "Expected header + 5 advisor rows in Excel export"
        assert wb["Habits Advisor"].max_row >= 2, "Expected advisor habits in Excel export"
        assert wb["Habit Logs"].max_row >= 2, "Expected habit logs in Excel export"
        assert wb["Riwayat Try Me"].max_row >= 2, "Expected Try Me rows in Excel export"
        wb.close()
        page.wait_for_timeout(1000)

        raw_webm = Path(page.video.path())
        ctx.close()
        browser.close()

    real_errors = [
        e for e in console_errors
        if "iCheck" not in e
        and "reading 'prototype'" not in e
        and not ("Highcharts is not defined" in e and "/backend/home" in e.lower())
    ]
    assert not real_errors, f"Unexpected JS errors: {real_errors}"
    assert not server_5xx, f"Unexpected HTTP 5xx responses: {server_5xx}"

    out_mp4 = VIDEOS_DIR / "connect_collaborate_backend_growthhub_e2e.mp4"
    _transcode_mp4(raw_webm, out_mp4)
    out_webm = VIDEOS_DIR / "connect_collaborate_backend_growthhub_e2e.webm"
    shutil.copy2(raw_webm, out_webm)
    raw_webm.unlink(missing_ok=True)
    assert out_mp4.exists() and out_mp4.stat().st_size > 20000
    print(f"\nMP4 READY: {out_mp4} ({out_mp4.stat().st_size:,} bytes)")
