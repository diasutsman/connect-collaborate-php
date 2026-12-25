"""Layer 3 Headless Mobile Playwright E2E Video Proof for Daily 4 & GrowthHub Auto-Habit UX Fix:
1. Tapping red arrow (->) on uncompleted 'Add 1 New Name to Project 100' navigates DIRECTLY to /productivity/add_prospect with ZERO .ui-tooltip box before navigation.
2. Adding 1 new prospect in Project 100 auto-completes 'Add 1 New Name to Project 100' on /home -> Daily 4 becomes (1/4) with green checkmark.
3. Tapping the completed green checkmark on /home shows a sleek styled toast with natural Indonesian copy (ZERO .ui-tooltip box, ZERO awkward 'Terverifikasi otomatis dari aktivitas aplikasi').
4. Tapping red arrow (->) on 'Solve 1 Study Case' navigates DIRECTLY to /tryme with ZERO .ui-tooltip box; finishing 1 Try Me study case auto-completes it.
5. On /growthhub, tapping the completed green checkmark shows the same clean toast with natural Try Me copy and ZERO .ui-tooltip box.
"""
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, PHP_BIN, REPO, query_local_json, resolve_local_advisor, run_local_sql

ARTIFACTS_DIR = REPO / "tests" / "artifacts"
SHOT_DIR = ARTIFACTS_DIR / "screenshots" / "daily4_ux"
VIDEO_DIR = ARTIFACTS_DIR / "videos"
FFMPEG_BIN = (
    shutil.which("ffmpeg")
    or r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffmpeg.exe"
)
FFPROBE_BIN = (
    shutil.which("ffprobe")
    or r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffprobe.exe"
)


def _launch_headless(p):
    for kwargs in (
        {"headless": True, "channel": "msedge"},
        {"headless": True, "channel": "chrome"},
        {"headless": True},
    ):
        try:
            return p.chromium.launch(**kwargs)
        except Exception:
            continue
    raise RuntimeError("No headless browser available")


def test_daily4_auto_habit_direct_navigation_and_friendly_done_toast_e2e_video():
    SHOT_DIR.mkdir(parents=True, exist_ok=True)
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    tmp_vid_dir = VIDEO_DIR / "d4_ux_tmp"
    if tmp_vid_dir.exists():
        shutil.rmtree(tmp_vid_dir)
    tmp_vid_dir.mkdir(parents=True, exist_ok=True)

    # Use an active Advisor with a valid unit_code (so legacy productivity.js checkUnitCode does not redirect to /home/profile)
    adv = resolve_local_advisor("william.prawira.lim@gmail.com")
    uid = int(adv["userID"])
    today = subprocess.run([PHP_BIN, "-r", "echo date('Y-m-d');"], capture_output=True, text=True, check=True).stdout.strip()
    orig_xp_rows = query_local_json(f"SELECT xp_bonus FROM cc_growthhub_profile WHERE userID={uid} LIMIT 1")
    orig_xp = int(orig_xp_rows[0]["xp_bonus"]) if orig_xp_rows else 0
    qa_prospect_name = "QA_D4_UX_PROSPECT"

    page_errors = []
    http_500s = []

    try:
        # Clean today's logs/runs so Advisor starts at (0/4)
        run_local_sql(f"DELETE FROM cc_growthhub_habit_logs WHERE userID={uid} AND log_date='{today}'")
        run_local_sql(f"DELETE FROM cc_tryme_history WHERE userID={uid} AND DATE(created_at)='{today}'")
        run_local_sql(f"DELETE FROM user_web WHERE advisorID={uid} AND employee_name='{qa_prospect_name}'")
        run_local_sql(f"DELETE FROM hist_log WHERE userID={uid} AND actions='Add New Prospect' AND dataText LIKE '%{qa_prospect_name}%'")

        with sync_playwright() as p:
            browser = _launch_headless(p)
            ctx = browser.new_context(
                viewport={"width": 402, "height": 874},
                is_mobile=True,
                has_touch=True,
                device_scale_factor=2,
                record_video_dir=str(tmp_vid_dir),
                record_video_size={"width": 402, "height": 874},
            )
            page = ctx.new_page()
            page.on("pageerror", lambda err: page_errors.append(str(err)))
            page.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

            # 1. Login Advisor and open /home -> Daily 4 (0/4)
            page.goto(f"{BASE_URL}/login/advisor", wait_until="load")
            page.fill('input[name="username"]', adv["username"])
            page.fill('input[name="password"]', adv["password"])
            page.click('button[type="submit"], input[type="submit"]')
            page.wait_for_load_state("networkidle")
            page.goto(f"{BASE_URL}/home", wait_until="networkidle")
            page.wait_for_timeout(450)

            d4_section = page.locator("#homeDaily4Section")
            d4_section.scroll_into_view_if_needed()
            page.wait_for_timeout(300)
            assert page.locator("#homeDaily4Count").inner_text().strip() == "(0/4)"

            # Verify ZERO title attribute on auto-go arrows & hover produces ZERO .ui-tooltip!
            p100_go = page.locator('.cc-d4-check.is-auto-go[data-key="core_ai"]')
            tryme_go = page.locator('.cc-d4-check.is-auto-go[data-key="core_learn"]')
            assert p100_go.get_attribute("title") is None, "Project 100 arrow must NOT have title attribute!"
            assert tryme_go.get_attribute("title") is None, "Try Me arrow must NOT have title attribute!"

            p100_go.scroll_into_view_if_needed()
            page.evaluate("window.scrollBy(0, 120)")
            page.wait_for_timeout(250)
            p100_go.hover()
            page.wait_for_timeout(350)
            assert page.locator(".ui-tooltip").count() == 0, "jQuery UI tooltip popped up on Project 100 arrow!"
            page.screenshot(path=str(SHOT_DIR / "d4_01_home_zero_tooltip.png"), full_page=False)

            # 2. Tap Project 100 arrow -> navigates directly to /productivity/add_prospect
            p100_go.click()
            page.wait_for_load_state("networkidle")
            page.wait_for_timeout(450)
            assert "productivity/add_prospect" in page.url.lower(), f"Expected direct navigation to Project 100 add_prospect, got: {page.url}"
            assert page.locator(".ui-tooltip").count() == 0
            page.screenshot(path=str(SHOT_DIR / "d4_02_project100_direct.png"), full_page=False)

            # 3. Fill & submit 1 new prospect in Project 100 -> auto-verifies 'Add 1 New Name to Project 100'
            page.fill("#name", qa_prospect_name)
            page.select_option("#gender", "M")
            page.fill("#address", "Jakarta Selatan")
            page.fill("#phone", "081299990001")
            page.fill("#email", "qa.d4.ux@example.com")
            page.fill("#region", "Jakarta")
            page.fill("#jobs", "Pengusaha")
            page.fill("#budget", "3000000")
            page.fill("#estimate", "20000000")
            page.fill("#datefrom", today)
            page.fill("#dateto", today)
            page.click("#btsave_prospek")
            page.wait_for_load_state("networkidle")
            page.wait_for_timeout(350)

            # 4. Return to /home -> verify (1/4) & green checkmark; click green checkmark -> friendly toast, ZERO .ui-tooltip!
            page.goto(f"{BASE_URL}/home", wait_until="networkidle")
            page.wait_for_timeout(450)
            d4_section.scroll_into_view_if_needed()
            page.evaluate("window.scrollBy(0, 120)")
            page.wait_for_timeout(300)
            assert page.locator("#homeDaily4Count").inner_text().strip() == "(1/4)"

            p100_done = page.locator('.js-home-auto-done[data-key="core_ai"]')
            assert p100_done.count() == 1
            assert p100_done.get_attribute("title") is None, "Completed green checkmark must NOT have title attribute!"
            p100_done.click()
            page.wait_for_timeout(450)
            assert page.locator(".ui-tooltip").count() == 0, "Ugly jQuery UI tooltip still appeared on completed checkmark!"
            toast = page.locator("#ccComingSoonToast.is-visible.is-success")
            assert toast.count() == 1, "Friendly green done toast did not appear on /home!"
            toast_txt = toast.inner_text().strip()
            assert "Tugas hari ini sudah selesai!" in toast_txt and "Project 100" in toast_txt, f"Unexpected toast text: {toast_txt}"
            page.screenshot(path=str(SHOT_DIR / "d4_03_home_done_friendly_toast.png"), full_page=False)

            # 5. Tap 'Solve 1 Study Case' arrow -> navigates directly to /tryme with ZERO .ui-tooltip!
            tryme_go_2 = page.locator('.cc-d4-check.is-auto-go[data-key="core_learn"]')
            tryme_go_2.hover()
            page.wait_for_timeout(250)
            assert page.locator(".ui-tooltip").count() == 0
            tryme_go_2.click()
            page.wait_for_load_state("networkidle")
            page.wait_for_timeout(350)
            assert "/tryme" in page.url.lower(), f"Expected direct navigation to /tryme, got: {page.url}"

            # 6. Complete 1 Try Me study case to the end -> auto-verifies 'Solve 1 Study Case'
            page.locator('.js-goto-screen[data-screen="unlimited"]').first.click()
            page.wait_for_timeout(350)
            page.locator('.js-start-sim[data-mode="Unlimited Case"]').first.click()
            page.wait_for_selector("#tmSimModal.open", timeout=5000)
            page.wait_for_timeout(300)
            page.locator('#tmMcqOptions .js-mcq-pick[data-opt="A"]').first.click()
            page.wait_for_timeout(250)
            page.click("#tmSubmitSim")
            page.wait_for_selector(".tm-eval-box", state="visible", timeout=10000)
            page.wait_for_timeout(450)
            assert page.locator(".tm-auto-habit-banner").count() == 1, "Expected auto-completed Daily 4 banner in Try Me!"
            page.screenshot(path=str(SHOT_DIR / "d4_04_tryme_done_banner.png"), full_page=False)

            # 7. Open /growthhub -> verify BOTH auto-habits are green & clicking Try Me green checkmark shows friendly toast with ZERO .ui-tooltip!
            page.goto(f"{BASE_URL}/growthhub", wait_until="networkidle")
            page.wait_for_timeout(450)
            gh_tryme_done = page.locator('.js-gh-auto-done[data-key="core_learn"]')
            gh_p100_done = page.locator('.js-gh-auto-done[data-key="core_ai"]')
            assert gh_tryme_done.count() == 1 and gh_p100_done.count() == 1
            assert gh_tryme_done.get_attribute("title") is None
            gh_tryme_done.scroll_into_view_if_needed()
            page.wait_for_timeout(250)
            gh_tryme_done.click()
            page.wait_for_timeout(450)
            assert page.locator(".ui-tooltip").count() == 0
            gh_toast = page.locator("#ghAutoDoneToast.is-visible")
            assert gh_toast.count() == 1, "Friendly green done toast did not appear on /growthhub!"
            gh_toast_txt = gh_toast.inner_text().strip()
            assert "Tugas hari ini sudah selesai!" in gh_toast_txt and "Try Me" in gh_toast_txt, f"Unexpected GrowthHub toast text: {gh_toast_txt}"
            page.screenshot(path=str(SHOT_DIR / "d4_05_growthhub_done_friendly_toast.png"), full_page=False)

            ctx.close()
            browser.close()
    finally:
        run_local_sql(f"DELETE FROM cc_growthhub_habit_logs WHERE userID={uid} AND log_date='{today}'")
        run_local_sql(f"DELETE FROM cc_tryme_history WHERE userID={uid} AND DATE(created_at)='{today}'")
        run_local_sql(f"DELETE FROM user_web WHERE advisorID={uid} AND employee_name='{qa_prospect_name}'")
        run_local_sql(f"DELETE FROM hist_log WHERE userID={uid} AND actions='Add New Prospect' AND dataText LIKE '%{qa_prospect_name}%'")
        run_local_sql(f"UPDATE cc_growthhub_profile SET xp_bonus={orig_xp} WHERE userID={uid}")

    assert len(http_500s) == 0, f"HTTP 500 errors: {http_500s}"
    non_legacy_js = [e for e in page_errors if "iCheck" not in e and "reading 'prototype'" not in e]
    assert len(non_legacy_js) == 0, f"Uncaught JS errors: {non_legacy_js}"

    webms = list(tmp_vid_dir.glob("*.webm"))
    assert webms, "Missing Playwright WebM video"
    out_mp4 = VIDEO_DIR / "connect_collaborate_daily4_auto_habit_ux_e2e.mp4"
    subprocess.run(
        [
            FFMPEG_BIN, "-y", "-i", str(webms[0]),
            "-c:v", "libx264", "-pix_fmt", "yuv420p", "-movflags", "+faststart",
            str(out_mp4),
        ],
        check=True,
        capture_output=True,
    )
    shutil.rmtree(tmp_vid_dir, ignore_errors=True)

    probe = subprocess.run(
        [FFPROBE_BIN, "-v", "error", "-select_streams", "v:0",
         "-show_entries", "stream=codec_name,pix_fmt,width,height:format=duration,size",
         "-of", "default=noprint_wrappers=1", str(out_mp4)],
        capture_output=True, text=True, check=True,
    )
    print("FFPROBE:\n" + probe.stdout.strip())
    assert "codec_name=h264" in probe.stdout and "pix_fmt=yuv420p" in probe.stdout
