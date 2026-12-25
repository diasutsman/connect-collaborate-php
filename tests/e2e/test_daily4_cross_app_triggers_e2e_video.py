"""Layer 3 Headless E2E + H.264 MP4 Video: Soft-Coded Daily 4 Cross-App Triggers (Manual + Try Me + Project 100 + Backend Config)."""
import json
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
sys.path.insert(0, str(Path(__file__).resolve().parents[1] / "integration"))
from _local_auth_helper import BASE_URL, resolve_local_advisor
from test_growthhub_backend_integration import BACKEND_BASE, REPO, resolve_local_backend_admin

PHP_BIN = r"D:\xampp\php\php.exe"
FFMPEG_BIN = shutil.which("ffmpeg") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffmpeg.exe"
FFPROBE_BIN = shutil.which("ffprobe") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffprobe.exe"
ARTIFACTS_DIR = REPO / "tests" / "artifacts"
VIDEOS_DIR = ARTIFACTS_DIR / "videos"
SHOTS_DIR = ARTIFACTS_DIR / "screenshots" / "daily4_triggers"


def _sql_json(sql: str):
    script = (
        "$m=new mysqli('localhost','root','','advisor_portal_db');"
        f"$res=$m->query({json.dumps(sql)});"
        "$out=array(); if($res instanceof mysqli_result){while($r=$res->fetch_assoc()){$out[]=$r;}}"
        "echo json_encode($out);"
    )
    proc = subprocess.run([PHP_BIN, "-r", script], capture_output=True, text=True, check=True)
    return json.loads(proc.stdout.strip() or "[]")


def _concat_to_mp4(webms: list[Path], out_mp4: Path):
    norm_files = []
    for idx, wm in enumerate(webms):
        seg = out_mp4.parent / f"_d4_seg_{idx}.mp4"
        subprocess.run(
            [
                FFMPEG_BIN, "-y", "-i", str(wm),
                "-vf", "scale=1280:800:force_original_aspect_ratio=decrease,pad=1280:800:(ow-iw)/2:(oh-ih)/2:color=#111318,fps=25",
                "-c:v", "libx264", "-preset", "fast", "-crf", "23", "-pix_fmt", "yuv420p", "-an",
                str(seg),
            ],
            check=True,
            capture_output=True,
        )
        norm_files.append(seg)
    concat_txt = out_mp4.parent / "_d4_concat.txt"
    concat_txt.write_text("\n".join(f"file '{p.as_posix()}'" for p in norm_files), encoding="utf-8")
    subprocess.run(
        [
            FFMPEG_BIN, "-y", "-f", "concat", "-safe", "0", "-i", str(concat_txt),
            "-c:v", "libx264", "-preset", "fast", "-crf", "22", "-pix_fmt", "yuv420p", "-movflags", "+faststart",
            str(out_mp4),
        ],
        check=True,
        capture_output=True,
    )
    concat_txt.unlink(missing_ok=True)
    for seg in norm_files:
        seg.unlink(missing_ok=True)


def test_daily4_cross_app_triggers_and_backend_soft_code_e2e_video():
    VIDEOS_DIR.mkdir(parents=True, exist_ok=True)
    SHOTS_DIR.mkdir(parents=True, exist_ok=True)

    admin = resolve_local_backend_admin()
    adv = resolve_local_advisor("delvincs01@gmail.com")
    uid = int(adv["userID"])
    today = subprocess.run([PHP_BIN, "-r", "echo date('Y-m-d');"], capture_output=True, text=True, check=True).stdout.strip()
    qa_prospect = "Budi Santoso QA Daily4"

    orig_xp_rows = _sql_json(f"SELECT xp_bonus FROM cc_growthhub_profile WHERE userID={uid}")
    orig_xp = int(orig_xp_rows[0]["xp_bonus"]) if orig_xp_rows else 0

    raw_webms: list[Path] = []
    page_errors: list[str] = []
    http_500s: list[str] = []

    try:
        # Clean today's state for clean 0/4 -> 4/4 live walkthrough
        _sql_json(f"DELETE FROM cc_growthhub_habit_logs WHERE userID={uid} AND log_date='{today}'")
        _sql_json(f"DELETE FROM cc_tryme_history WHERE userID={uid} AND DATE(created_at)='{today}'")
        _sql_json(f"DELETE FROM user_web WHERE advisorID={uid} AND employee_name='{qa_prospect}'")
        _sql_json(f"DELETE FROM hist_log WHERE userID={uid} AND actions='Add New Prospect' AND dataText LIKE '%{qa_prospect}%'")

        with sync_playwright() as p:
            try:
                browser = p.chromium.launch(headless=True, channel="chrome")
            except Exception:
                browser = p.chromium.launch(headless=True)

            # 1) Admin Backend: Master Core Habits soft-coded trigger table & modal
            ctx_admin = browser.new_context(
                viewport={"width": 1280, "height": 800},
                record_video_dir=str(VIDEOS_DIR),
                record_video_size={"width": 1280, "height": 800},
            )
            ap = ctx_admin.new_page()
            ap.on("pageerror", lambda err: page_errors.append(f"admin: {err}"))
            ap.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

            ap.goto(f"{BACKEND_BASE}/Login", wait_until="domcontentloaded", timeout=30000)
            ap.fill('input[name="username"]', admin["username"])
            ap.fill('input[name="password"]', admin["password"])
            ap.click("#kt_login_signin_submit")
            ap.wait_for_load_state("networkidle", timeout=30000)

            ap.goto(f"{BACKEND_BASE}/Growthhub#tab-habits", wait_until="networkidle", timeout=30000)
            ap.wait_for_timeout(500)
            assert ap.locator("#MasterHabitsTable").is_visible()
            body_txt = ap.locator("#MasterHabitsTable").inner_text()
            for expected in ("Say Hi to 2 People", "Say Hi to 1 Existing Client / Partner", "Solve 1 Study Case", "Add 1 New Name to Project 100", "Auto · Try Me", "Auto · Project 100"):
                assert expected in body_txt, f"Missing '{expected}' in Admin Master Core Habits table"
            ap.screenshot(path=str(SHOTS_DIR / "01_admin_master_habits_triggers.png"), full_page=False)

            # Open Edit modal on Solve 1 Study Case -> verify trigger dropdown + target + action_url
            ap.locator('#MasterHabitsTable tbody tr:has-text("Solve 1 Study Case") button[title="Edit"]').click()
            ap.wait_for_timeout(450)
            assert ap.locator("#habitModal.show").is_visible()
            assert ap.locator("#mh_trigger").input_value() == "tryme_any"
            assert ap.locator("#mh_target").input_value() == "1"
            assert ap.locator("#mh_action_url").input_value() == "tryme"
            ap.screenshot(path=str(SHOTS_DIR / "02_admin_habit_trigger_modal.png"), full_page=False)

            raw_webms.append(Path(ap.video.path()))
            ctx_admin.close()

            # 2) Frontend Mobile (402x874): Daily 4 (0/4) -> Manual 2/4 -> Try Me Auto 3/4 -> Project 100 Auto 4/4
            ctx_mob = browser.new_context(
                viewport={"width": 402, "height": 874},
                record_video_dir=str(VIDEOS_DIR),
                record_video_size={"width": 402, "height": 874},
            )
            mp = ctx_mob.new_page()
            mp.on("pageerror", lambda err: page_errors.append(f"mobile: {err}"))
            mp.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

            mp.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded", timeout=30000)
            mp.fill('input[name="username"]', adv["username"])
            mp.fill('input[name="password"]', adv["password"])
            with mp.expect_navigation(wait_until="domcontentloaded", timeout=30000):
                mp.locator('button[type="submit"], input[type="submit"]').first.click()
            mp.wait_for_timeout(700)

            mp.goto(f"{BASE_URL}/home", wait_until="domcontentloaded", timeout=30000)
            mp.wait_for_timeout(700)
            mp.locator("#homeDaily4Section").scroll_into_view_if_needed()
            mp.wait_for_timeout(400)
            assert mp.locator("#homeDaily4Count").inner_text().strip() == "(0/4)"
            assert mp.locator('#homeDaily4List a.is-auto-go[data-key="core_learn"]').is_visible()
            assert mp.locator('#homeDaily4List a.is-auto-go[data-key="core_ai"]').is_visible()
            mp.screenshot(path=str(SHOTS_DIR / "03_mobile_home_daily4_initial_0_of_4.png"))

            # Toggle 2 manual habits on Home -> (2/4)
            mp.click('#homeDaily4List button.js-home-toggle-d4[data-key="core_say_hi"]')
            mp.wait_for_timeout(450)
            mp.click('#homeDaily4List button.js-home-toggle-d4[data-key="core_f2f"]')
            mp.wait_for_timeout(450)
            assert mp.locator("#homeDaily4Count").inner_text().strip() == "(2/4)"
            mp.screenshot(path=str(SHOTS_DIR / "04_mobile_home_daily4_manual_2_of_4.png"))

            # Click arrow on Solve 1 Study Case -> jumps straight to /tryme
            with mp.expect_navigation(wait_until="domcontentloaded", timeout=30000):
                mp.click('#homeDaily4List a.is-auto-go[data-key="core_learn"]')
            mp.wait_for_timeout(600)
            assert "/tryme" in mp.url.lower()

            # Complete 1 Unlimited Case in Try Me (pick any option, e.g. last/non-best option)
            mp.click('.js-goto-screen[data-screen="unlimited"]')
            mp.wait_for_timeout(400)
            mp.click("#btnStartUnlimitedCase")
            mp.wait_for_timeout(500)
            mp.locator("#tmMcqOptions .js-mcq-pick").last.click()
            mp.wait_for_timeout(300)
            mp.click("#tmSubmitSim")
            mp.wait_for_selector(".tm-auto-habit-banner", timeout=15000)
            mp.wait_for_timeout(400)
            assert "Solve 1 Study Case" in mp.locator(".tm-auto-habit-banner").inner_text()
            mp.screenshot(path=str(SHOTS_DIR / "05_mobile_tryme_auto_completed_banner.png"))

            # Return to GrowthHub -> Solve 1 Study Case is green-checked automatically!
            mp.goto(f"{BASE_URL}/growthhub", wait_until="domcontentloaded", timeout=30000)
            mp.wait_for_timeout(600)
            assert mp.locator('#ghCoreHabits .is-auto-done[data-key="core_learn"]').is_visible()
            assert mp.locator('#ghCoreHabits a.is-auto-go[data-key="core_ai"]').is_visible()
            mp.screenshot(path=str(SHOTS_DIR / "06_mobile_growthhub_3_of_4.png"))

            # Click arrow on Add 1 New Name to Project 100 -> jumps straight to /productivity/add_prospect
            with mp.expect_navigation(wait_until="domcontentloaded", timeout=30000):
                mp.click('#ghCoreHabits a.is-auto-go[data-key="core_ai"]')
            mp.wait_for_timeout(600)
            assert "add_prospect" in mp.url.lower()

            # Fill and submit 1 new prospect name (all required fields on Add_prospect_view.php)
            mp.fill('input[name="name"]', qa_prospect)
            mp.select_option('select[name="gender"]', "M")
            mp.fill('input[name="address"]', "Jakarta Selatan")
            mp.fill('input[name="phone"]', "081234567890")
            mp.fill('input[name="email"]', "budi.daily4@example.com")
            mp.fill('input[name="region"]', "Jakarta")
            mp.fill('input[name="jobs"]', "Wiraswasta")
            mp.fill('input[name="budget"]', "2000000")
            mp.fill('input[name="estimate"]', "15000000")
            mp.fill('input[name="datefrom"]', today)
            mp.fill('input[name="dateto"]', today)
            mp.locator("#btsave_prospek").scroll_into_view_if_needed()
            with mp.expect_navigation(wait_until="domcontentloaded", timeout=30000):
                mp.click("#btsave_prospek")
            mp.wait_for_timeout(600)

            # Verify GrowthHub & Home Daily 4 now show ALL 4/4 completed!
            mp.goto(f"{BASE_URL}/growthhub", wait_until="domcontentloaded", timeout=30000)
            mp.wait_for_timeout(600)
            assert mp.locator('#ghCoreHabits .is-auto-done[data-key="core_learn"]').is_visible()
            assert mp.locator('#ghCoreHabits .is-auto-done[data-key="core_ai"]').is_visible()
            assert mp.locator("#ghCoreHabits .gh-check-btn.done").count() == 4
            mp.screenshot(path=str(SHOTS_DIR / "07_mobile_growthhub_all_4_of_4.png"))

            mp.goto(f"{BASE_URL}/home", wait_until="domcontentloaded", timeout=30000)
            mp.wait_for_timeout(600)
            mp.locator("#homeDaily4Section").scroll_into_view_if_needed()
            mp.wait_for_timeout(400)
            assert mp.locator("#homeDaily4Count").inner_text().strip() == "(4/4)"
            mp.screenshot(path=str(SHOTS_DIR / "08_mobile_home_daily4_all_4_of_4.png"))

            raw_webms.append(Path(mp.video.path()))
            ctx_mob.close()

            # 3) Desktop (1440x900) visual verification of Home Daily 4 & GrowthHub (4/4)
            ctx_desk = browser.new_context(
                viewport={"width": 1440, "height": 900},
                record_video_dir=str(VIDEOS_DIR),
                record_video_size={"width": 1440, "height": 900},
            )
            dp = ctx_desk.new_page()
            dp.on("pageerror", lambda err: page_errors.append(f"desktop: {err}"))
            dp.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

            dp.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded", timeout=30000)
            dp.fill('input[name="username"]', adv["username"])
            dp.fill('input[name="password"]', adv["password"])
            with dp.expect_navigation(wait_until="domcontentloaded", timeout=30000):
                dp.locator('button[type="submit"], input[type="submit"]').first.click()
            dp.wait_for_timeout(600)

            dp.goto(f"{BASE_URL}/growthhub", wait_until="domcontentloaded", timeout=30000)
            dp.wait_for_timeout(600)
            assert dp.locator("#ghCoreHabits .gh-check-btn.done").count() == 4
            dp.screenshot(path=str(SHOTS_DIR / "09_desktop_growthhub_all_4_of_4.png"))

            raw_webms.append(Path(dp.video.path()))
            ctx_desk.close()
            browser.close()
    finally:
        _sql_json(f"DELETE FROM cc_growthhub_habit_logs WHERE userID={uid} AND log_date='{today}'")
        _sql_json(f"DELETE FROM cc_tryme_history WHERE userID={uid} AND DATE(created_at)='{today}'")
        _sql_json(f"DELETE FROM user_web WHERE advisorID={uid} AND employee_name='{qa_prospect}'")
        _sql_json(f"DELETE FROM hist_log WHERE userID={uid} AND actions='Add New Prospect' AND dataText LIKE '%{qa_prospect}%'")
        _sql_json(f"UPDATE cc_growthhub_profile SET xp_bonus={orig_xp} WHERE userID={uid}")

    real_errors = [e for e in page_errors if "iCheck" not in e and "reading 'prototype'" not in e and "Highcharts" not in e]
    assert not real_errors, f"Uncaught JS errors: {real_errors}"
    assert not http_500s, f"HTTP 500 responses: {http_500s}"

    out_mp4 = VIDEOS_DIR / "connect_collaborate_daily4_cross_app_triggers_e2e.mp4"
    _concat_to_mp4(raw_webms, out_mp4)
    for wm in raw_webms:
        wm.unlink(missing_ok=True)

    probe = subprocess.run(
        [FFPROBE_BIN, "-v", "error", "-show_entries", "format=duration", "-of", "default=noprint_wrappers=1:nokey=1", str(out_mp4)],
        capture_output=True,
        text=True,
        check=True,
    )
    dur = float(probe.stdout.strip() or "0")
    assert out_mp4.exists() and dur > 0, f"Invalid MP4 duration: {dur}"
