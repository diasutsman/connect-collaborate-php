"""True End-to-End Admin -> Live User GrowthHub Sync Test with H.264 MP4 Video & Screenshot Verification.

Proves that EVERY single change made by Admin in /backend/Growthhub & /backend/Growthhub/data
immediately changes what the live Advisor sees on /growthhub, /growthhub/job, and /quest:
  1. xp_per_level (1000 -> 500) -> updates XP bar max & Level on /growthhub and /growthhub/job
  2. world_boss_title, world_boss_subtitle, world_boss_target -> updates /quest World Boss card
  3. habit_core_xp (25 -> 75) -> awards +75 XP live when user checks off a core habit
  4. max_custom_habits (10 -> 3) -> blocks adding 4th custom habit with inline error message
  5. Master Core Habit Add + Sort Order + Deactivate -> appears at top on /growthhub, then disappears when deactivated
  6. Master Job Class Edit (Shifter -> Master Shifter + new tagline) -> updates /growthhub/job live
  7. Admin Edit Advisor XP Bonus in /backend/Growthhub/data -> updates Advisor's live XP on /growthhub
  8. Edge Cases in live browser:
     - Duplicate habit_key in #habitModal -> red .alert-danger flash ("sudah digunakan"), zero HTTP 500
     - Core habit toggle OFF -> live XP deduction (-75 XP) + persistence across reload
     - Stale AJAX POST /growthhub/toggle_habit on deactivated Core Habit -> rejected ({ ok: false })
     - Deactivate Job Class 'fighter' -> hidden on /growthhub/job & direct AJAX select_job rejected ({ ok: false })
     - Restricted Admin (Adrian01, settings=none & mission_list=none) -> HTTP 404 on /backend/Growthhub, /data, /export
"""
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
sys.path.insert(0, str(Path(__file__).resolve().parents[1] / "integration"))
from _local_auth_helper import BASE_URL, REPO, query_local_json, resolve_local_advisor, run_local_sql
from test_growthhub_backend_integration import BACKEND_BASE, resolve_local_backend_admin

ARTIFACTS_DIR = REPO / "tests" / "artifacts"
VIDEO_DIR = ARTIFACTS_DIR / "videos"
SHOT_DIR = ARTIFACTS_DIR / "screenshots"
FFMPEG_BIN = (
    shutil.which("ffmpeg")
    or r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffmpeg.exe"
)
FFPROBE_BIN = (
    shutil.which("ffprobe")
    or r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffprobe.exe"
)


def _sql_esc(val: str) -> str:
    return val.replace("\\", "\\\\").replace("'", "\\'")


def test_growthhub_admin_changes_reflect_live_on_user_screens_with_video():
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    SHOT_DIR.mkdir(parents=True, exist_ok=True)
    tmp_vid_dir = VIDEO_DIR / "gh_sync_tmp"
    if tmp_vid_dir.exists():
        shutil.rmtree(tmp_vid_dir)
    tmp_vid_dir.mkdir(parents=True, exist_ok=True)

    admin_creds = resolve_local_backend_admin("ricia.albert")
    user_creds = resolve_local_advisor("operag")
    uid = int(user_creds["userID"])

    # Snapshot original DB state so teardown restores 100% cleanly
    orig_settings = query_local_json("SELECT * FROM cc_growthhub_settings ORDER BY id ASC LIMIT 1")[0]
    orig_shifter = query_local_json("SELECT * FROM cc_growthhub_master_jobs WHERE job_key='shifter' LIMIT 1")[0]
    orig_fighter = query_local_json("SELECT * FROM cc_growthhub_master_jobs WHERE job_key='fighter' LIMIT 1")[0]
    orig_prof_rows = query_local_json(f"SELECT * FROM cc_growthhub_profile WHERE userID={uid} LIMIT 1")
    orig_xp_bonus = int(orig_prof_rows[0]["xp_bonus"]) if orig_prof_rows else 0
    orig_job_key = str(orig_prof_rows[0]["job_key"]) if orig_prof_rows else "shifter"

    page_errors = []
    http_500s = []

    try:
        with sync_playwright() as p:
            browser = None
            for launch_kwargs in (
                {"headless": True, "channel": "msedge"},
                {"headless": True, "channel": "chrome"},
                {"headless": True},
            ):
                try:
                    browser = p.chromium.launch(**launch_kwargs)
                    break
                except Exception:
                    continue
            assert browser is not None, "No headless Chromium/Edge/Chrome browser available"

            # Record full visual journey on a 1280x800 canvas switching cleanly between Admin (/backend) and User (/growthhub)
            context = browser.new_context(
                viewport={"width": 1280, "height": 800},
                record_video_dir=str(tmp_vid_dir),
                record_video_size={"width": 1280, "height": 800},
            )
            admin_page = context.new_page()
            user_page = browser.new_context(
                viewport={"width": 402, "height": 874},
                is_mobile=True,
                has_touch=True,
                device_scale_factor=2,
                record_video_dir=str(tmp_vid_dir / "user_vid"),
                record_video_size={"width": 402, "height": 874},
            ).new_page()
            user_ctx = user_page.context

            for pg in (admin_page, user_page):
                pg.on("pageerror", lambda err: page_errors.append(str(err)))
                pg.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

            # 1. Login User (Advisor operag) and capture BEFORE baseline on /growthhub
            user_page.goto(f"{BASE_URL}/login/advisor", wait_until="load")
            user_page.fill('input[name="username"]', user_creds["username"])
            user_page.fill('input[name="password"]', user_creds["password"])
            user_page.click('button[type="submit"], input[type="submit"]')
            user_page.wait_for_load_state("networkidle")
            user_page.goto(f"{BASE_URL}/growthhub", wait_until="networkidle")
            user_page.wait_for_timeout(450)
            before_xp_txt = user_page.locator(".gh-xp-label").inner_text()
            assert "/ 1.000" in before_xp_txt, f"Expected baseline XP max 1.000, got: {before_xp_txt}"
            import re
            m_before = re.search(r"XP\s+([\d\.]+)\s*/", before_xp_txt)
            assert m_before is not None, f"Could not parse baseline XP from: {before_xp_txt}"
            before_xp_cur = int(m_before.group(1).replace(".", ""))
            exp_after_bonus = (before_xp_cur + 200) % 500
            exp_after_toggle = (exp_after_bonus + 75) % 500
            user_page.screenshot(path=str(SHOT_DIR / "sync_00_user_growthhub_before.png"), full_page=True)

            # 2. Login Admin (/backend) and update ALL GrowthHub Variables
            admin_page.goto(f"{BACKEND_BASE}/Login", wait_until="domcontentloaded")
            admin_page.fill('input[name="username"]', admin_creds["username"])
            admin_page.fill('input[name="password"]', admin_creds["password"])
            admin_page.click("#kt_login_signin_submit")
            admin_page.wait_for_load_state("networkidle")

            admin_page.goto(f"{BACKEND_BASE}/Growthhub", wait_until="networkidle")
            admin_page.wait_for_timeout(300)
            admin_page.fill("#xp_per_level", "500")
            admin_page.fill("#world_boss_target", "40000")
            admin_page.fill("#world_boss_title", "SHADOW TITAN")
            admin_page.fill("#world_boss_subtitle", "Boss Kolaborasi E2E")
            admin_page.fill("#habit_core_xp", "75")
            admin_page.fill("#max_custom_habits", "3")
            admin_page.click("#btnSaveGhSettings")
            admin_page.wait_for_load_state("networkidle")
            admin_page.wait_for_timeout(400)
            assert "berhasil disimpan" in admin_page.content().lower()
            admin_page.screenshot(path=str(SHOT_DIR / "sync_admin_01_vars_saved.png"), full_page=True)

            # 3. Admin adds a new Master Core Habit at sort_order=0
            admin_page.click('a[href="#tab-habits"]')
            admin_page.wait_for_timeout(300)

            # Edge Case A: Duplicate habit_key ('core_say_hi') -> clean red alert flash, zero HTTP 500
            admin_page.click("#btnAddMasterHabit")
            admin_page.wait_for_timeout(350)
            admin_page.fill("#mh_key", "core_say_hi")
            admin_page.fill("#mh_title", "Duplicate Habit Should Fail")
            admin_page.fill("#mh_subtitle", "Should show flash error")
            admin_page.click("#btnSubmitMasterHabit")
            admin_page.wait_for_load_state("networkidle")
            admin_page.wait_for_timeout(400)
            dup_alert = admin_page.locator(".alert-danger").inner_text()
            assert "sudah digunakan" in dup_alert.lower(), f"Expected duplicate habit_key error alert, got: {dup_alert}"
            assert admin_page.locator(".alert-success").count() == 0, "Stale green success banner lingered alongside duplicate error alert!"
            admin_page.screenshot(path=str(SHOT_DIR / "sync_admin_02_duplicate_key_error.png"), full_page=True)

            # Now add the valid new Master Core Habit
            admin_page.click("#btnAddMasterHabit")
            admin_page.wait_for_timeout(350)
            admin_page.fill("#mh_key", "core_e2e_followup")
            admin_page.fill("#mh_title", "Follow Up 5 Prospek")
            admin_page.fill("#mh_subtitle", "Hubungi 5 prospek prioritas hari ini")
            admin_page.select_option("#mh_icon", "chat")
            admin_page.fill("#mh_sort", "0")
            admin_page.click("#btnSubmitMasterHabit")
            admin_page.wait_for_load_state("networkidle")
            admin_page.wait_for_timeout(400)
            assert "Follow Up 5 Prospek" in admin_page.content()

            # 4. Admin edits Master Job Class 'Shifter' -> 'Master Shifter' + new tagline
            admin_page.click('a[href="#tab-jobs"]')
            admin_page.wait_for_timeout(350)
            admin_page.locator("#MasterJobsTable tbody tr").filter(has_text="shifter").locator("button[title='Edit Job']").first.click()
            admin_page.wait_for_timeout(350)
            admin_page.fill("#mj_name", "Master Shifter")
            admin_page.fill("#mj_tagline", "Lincah & Adaptif E2E")
            admin_page.click("#btnSubmitMasterJob")
            admin_page.wait_for_load_state("networkidle")
            admin_page.wait_for_timeout(400)
            assert "Master Shifter" in admin_page.content()

            # 5. Admin edits Advisor (operag) XP Bonus (+200) in /backend/Growthhub/data
            admin_page.goto(f"{BACKEND_BASE}/Growthhub/data", wait_until="networkidle")
            admin_page.wait_for_timeout(400)
            admin_page.locator("#GhProfilesTable tbody tr").filter(has_text="operag").locator("button[title='Edit Job / XP Bonus']").first.click()
            admin_page.wait_for_timeout(350)
            admin_page.select_option("#ep_job", "shifter")
            admin_page.fill("#ep_bonus", str(orig_xp_bonus + 200))
            admin_page.click("#btnSubmitEditProfile")
            admin_page.wait_for_load_state("networkidle")
            admin_page.wait_for_timeout(400)

            # 6. LIVE USER VERIFICATION #1: /growthhub reflects XP/500, +200 XP bonus, new Core Habit at top, +75 XP on toggle, max_custom_habits=3!
            user_page.goto(f"{BASE_URL}/growthhub", wait_until="networkidle")
            user_page.wait_for_timeout(500)
            after_xp_txt = user_page.locator(".gh-xp-label").inner_text()
            assert "/ 500" in after_xp_txt, f"Admin xp_per_level=500 did NOT reflect on /growthhub! Got: {after_xp_txt}"
            assert f"XP {exp_after_bonus} / 500" in after_xp_txt, f"Admin xp_bonus +200 did NOT reflect on /growthhub! Expected {exp_after_bonus}, got: {after_xp_txt}"

            first_habit_title = user_page.locator(".gh-habit-title").first.inner_text().strip()
            assert first_habit_title == "Follow Up 5 Prospek", f"New Admin Core Habit (sort=1) not at top! First title='{first_habit_title}'"
            assert "Hubungi 5 prospek prioritas hari ini" in user_page.content()
            user_page.screenshot(path=str(SHOT_DIR / "sync_01_user_growthhub_updated.png"), full_page=True)

            # Toggle the new Core Habit ON -> verify live +75 XP (habit_core_xp=75) without page reload!
            user_page.locator('.js-toggle-core[data-key="core_e2e_followup"]').click()
            user_page.wait_for_timeout(600)
            xp_after_toggle = user_page.locator(".gh-xp-label").inner_text()
            assert f"XP {exp_after_toggle} / 500" in xp_after_toggle, f"habit_core_xp=75 did NOT award +75 XP live! Expected {exp_after_toggle}, got: {xp_after_toggle}"

            # Edge Case B: Toggle the Core Habit OFF -> live -75 XP deduction + reload persistence!
            user_page.locator('.js-toggle-core[data-key="core_e2e_followup"]').click()
            user_page.wait_for_timeout(600)
            xp_after_uncheck = user_page.locator(".gh-xp-label").inner_text()
            assert f"XP {exp_after_bonus} / 500" in xp_after_uncheck, f"Unchecking core habit did NOT deduct 75 XP live! Expected {exp_after_bonus}, got: {xp_after_uncheck}"
            user_page.reload(wait_until="networkidle")
            user_page.wait_for_timeout(400)
            assert f"XP {exp_after_bonus} / 500" in user_page.locator(".gh-xp-label").inner_text(), "Unchecked XP deduction did not persist after reload!"
            # Re-check ON so active toggled state is clearly visible on screen
            user_page.locator('.js-toggle-core[data-key="core_e2e_followup"]').click()
            user_page.wait_for_timeout(500)
            assert f"XP {exp_after_toggle} / 500" in user_page.locator(".gh-xp-label").inner_text()

            # Try adding a 4th custom habit when max_custom_habits=3 -> verify inline error!
            user_page.click("#btnOpenAddHabit")
            user_page.wait_for_selector("#addHabitModal.open", timeout=3000)
            user_page.fill("#habitTitleInput", "Extra Habit Should Block")
            user_page.click('#formAddHabit button[type="submit"]')
            user_page.wait_for_selector("#addHabitError", state="visible", timeout=3000)
            err_txt = user_page.locator("#addHabitError").inner_text()
            assert "Maksimal 3 custom habit" in err_txt, f"Expected max_custom_habits=3 block error, got: {err_txt}"
            user_page.screenshot(path=str(SHOT_DIR / "sync_02_user_max_custom_limit.png"), full_page=False)
            user_page.click("#btnCloseAddHabit")

            # 7. LIVE USER VERIFICATION #2: /growthhub/job reflects Master Shifter + tagline + XP/500!
            user_page.goto(f"{BASE_URL}/growthhub/job", wait_until="networkidle")
            user_page.wait_for_timeout(450)
            job_name_txt = user_page.locator("#activeJobName").inner_text().strip()
            job_sub_txt = user_page.locator("#activeJobSub").inner_text().strip()
            job_xp_txt = user_page.locator(".job-xp-label").inner_text().strip()
            assert job_name_txt == "Master Shifter", f"Admin Job Name did NOT reflect on /growthhub/job! Got: {job_name_txt}"
            assert job_sub_txt == "Lincah & Adaptif E2E", f"Admin Job Tagline did NOT reflect on /growthhub/job! Got: {job_sub_txt}"
            assert "/ 500" in job_xp_txt, f"Admin xp_per_level=500 did NOT reflect on /growthhub/job! Got: {job_xp_txt}"
            user_page.screenshot(path=str(SHOT_DIR / "sync_03_user_job_updated.png"), full_page=True)

            # 8. LIVE USER VERIFICATION #3: /quest reflects SHADOW TITAN / Boss Kolaborasi E2E / 40,000!
            user_page.goto(f"{BASE_URL}/quest", wait_until="networkidle")
            user_page.wait_for_timeout(450)
            quest_html = user_page.content()
            assert "SHADOW TITAN" in quest_html, "Admin world_boss_title did NOT reflect on /quest!"
            assert "Boss Kolaborasi E2E" in quest_html, "Admin world_boss_subtitle did NOT reflect on /quest!"
            assert "/ 40,000" in quest_html, "Admin world_boss_target=40000 did NOT reflect on /quest!"
            user_page.screenshot(path=str(SHOT_DIR / "sync_04_user_quest_worldboss_updated.png"), full_page=True)

            # 9. Admin DEACTIVATES 'Follow Up 5 Prospek' -> User reloads /growthhub -> habit IMMEDIATELY disappears & stale AJAX toggle blocked!
            admin_page.goto(f"{BACKEND_BASE}/Growthhub#tab-habits", wait_until="networkidle")
            admin_page.wait_for_timeout(350)
            admin_page.locator("#MasterHabitsTable tbody tr").filter(has_text="core_e2e_followup").locator("a[title='Aktif / Nonaktif']").first.click()
            admin_page.wait_for_load_state("networkidle")
            admin_page.wait_for_timeout(400)

            user_page.goto(f"{BASE_URL}/growthhub", wait_until="networkidle")
            user_page.wait_for_timeout(450)
            assert "Follow Up 5 Prospek" not in user_page.content(), "Deactivated Master Core Habit still visible on /growthhub!"
            user_page.screenshot(path=str(SHOT_DIR / "sync_05_user_growthhub_deactivated.png"), full_page=True)

            # Edge Case C: Stale AJAX POST /growthhub/toggle_habit for deactivated Core Habit must be rejected
            stale_toggle_resp = user_page.evaluate(
                """async (baseUrl) => {
                    const fd = new FormData();
                    fd.append('habit_key', 'core_e2e_followup');
                    const r = await fetch(baseUrl + '/growthhub/toggle_habit', { method: 'POST', body: fd, credentials: 'same-origin' });
                    return await r.json();
                }""",
                BASE_URL,
            )
            assert stale_toggle_resp.get("ok") is False, f"Stale toggle on inactive core habit should fail, got: {stale_toggle_resp}"

            # Edge Case D: Admin DEACTIVATES Job Class 'fighter' -> hidden on /growthhub/job & direct AJAX select_job blocked!
            admin_page.click('a[href="#tab-jobs"]')
            admin_page.wait_for_timeout(350)
            admin_page.locator("#MasterJobsTable tbody tr").filter(has_text="fighter").locator("button[title='Edit Job']").first.click()
            admin_page.wait_for_timeout(350)
            admin_page.select_option("#mj_active", "0")
            admin_page.click("#btnSubmitMasterJob")
            admin_page.wait_for_load_state("networkidle")
            admin_page.wait_for_timeout(400)

            user_page.goto(f"{BASE_URL}/growthhub/job", wait_until="networkidle")
            user_page.wait_for_timeout(450)
            assert user_page.locator('.js-select-job[data-job="fighter"]').count() == 0, "Inactive Job 'fighter' is still visible on /growthhub/job!"
            inactive_job_resp = user_page.evaluate(
                """async (baseUrl) => {
                    const fd = new FormData();
                    fd.append('job_key', 'fighter');
                    const r = await fetch(baseUrl + '/growthhub/select_job', { method: 'POST', body: fd, credentials: 'same-origin' });
                    return await r.json();
                }""",
                BASE_URL,
            )
            assert inactive_job_resp.get("ok") is False and inactive_job_resp.get("job") is None, (
                f"AJAX select_job should block inactive 'fighter', got: {inactive_job_resp}"
            )
            user_page.screenshot(path=str(SHOT_DIR / "sync_06_user_job_fighter_hidden.png"), full_page=True)

            # Edge Case D2: Admin ADDS a brand-new dynamic Job Class -> Advisor sees & selects it live -> Admin deletes with confirm() -> vanishes on Advisor UI!
            admin_page.click("#btnAddMasterJob")
            admin_page.wait_for_timeout(350)
            admin_page.fill("#mj_key", "e2e_vanguard")
            admin_page.fill("#mj_name", "Vanguard")
            admin_page.fill("#mj_tagline", "Pelopor kolaborasi dinamis")
            admin_page.fill("#mj_desc", "Job class tambahan dinamis dari admin untuk bukti sync live.")
            admin_page.select_option("#mj_icon", "shield")
            admin_page.fill("#mj_sort", "6")
            admin_page.click("#btnSubmitMasterJob")
            admin_page.wait_for_load_state("networkidle")
            admin_page.wait_for_timeout(400)
            assert "Vanguard" in admin_page.content()

            user_page.goto(f"{BASE_URL}/growthhub/job", wait_until="networkidle")
            user_page.wait_for_timeout(450)
            assert user_page.locator('.js-select-job[data-job="e2e_vanguard"]').count() == 1, "Newly added dynamic Job 'Vanguard' did NOT render on /growthhub/job!"
            user_page.locator('.js-select-job[data-job="e2e_vanguard"]').click()
            user_page.wait_for_timeout(550)
            assert user_page.locator("#activeJobName").inner_text().strip() == "Vanguard"
            user_page.screenshot(path=str(SHOT_DIR / "sync_07_user_dynamic_job_selected.png"), full_page=True)

            # Admin deletes 'Vanguard' with native confirm() -> Advisor UI removes it & auto-reassigns cleanly
            admin_page.once("dialog", lambda dlg: dlg.accept())
            admin_page.locator("#MasterJobsTable tbody tr").filter(has_text="e2e_vanguard").locator("a[title='Hapus']").first.click()
            admin_page.wait_for_load_state("networkidle")
            admin_page.wait_for_timeout(400)
            assert "berhasil dihapus" in admin_page.content().lower()

            user_page.goto(f"{BASE_URL}/growthhub/job", wait_until="networkidle")
            user_page.wait_for_timeout(400)
            assert user_page.locator('.js-select-job[data-job="e2e_vanguard"]').count() == 0, "Deleted dynamic Job 'Vanguard' still visible on /growthhub/job!"

            # Edge Case E: Restricted Admin (Adrian01: settings=none, mission_list=none) receives HTTP 404 in browser!
            restricted_creds = resolve_local_backend_admin("Adrian01")
            restricted_ctx = browser.new_context(viewport={"width": 1280, "height": 800})
            restricted_page = restricted_ctx.new_page()
            restricted_page.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)
            restricted_page.goto(f"{BACKEND_BASE}/Login", wait_until="domcontentloaded")
            restricted_page.fill('input[name="username"]', restricted_creds["username"])
            restricted_page.fill('input[name="password"]', restricted_creds["password"])
            restricted_page.click("#kt_login_signin_submit")
            restricted_page.wait_for_load_state("networkidle")
            for blocked_url in (
                f"{BACKEND_BASE}/Growthhub",
                f"{BACKEND_BASE}/Growthhub/data",
                f"{BACKEND_BASE}/Growthhub/export?type=all",
            ):
                resp = restricted_page.goto(blocked_url, wait_until="domcontentloaded")
                assert resp is not None and resp.status == 404, (
                    f"Restricted admin should get HTTP 404 on {blocked_url}, got: {resp.status if resp else None}"
                )
            restricted_ctx.close()

            user_ctx.close()
            context.close()
            browser.close()
    finally:
        # Clean DB teardown: restore original settings, Shifter job, Advisor profile, and remove E2E habit rows
        run_local_sql(
            f"UPDATE cc_growthhub_settings SET "
            f"xp_per_level={int(orig_settings['xp_per_level'])}, "
            f"world_boss_target={int(orig_settings['world_boss_target'])}, "
            f"world_boss_title='{_sql_esc(str(orig_settings['world_boss_title']))}', "
            f"world_boss_subtitle='{_sql_esc(str(orig_settings['world_boss_subtitle']))}', "
            f"habit_core_xp={int(orig_settings['habit_core_xp'])}, "
            f"habit_custom_xp={int(orig_settings['habit_custom_xp'])}, "
            f"max_custom_habits={int(orig_settings['max_custom_habits'])} "
            f"WHERE id={int(orig_settings['id'])}"
        )
        run_local_sql("DELETE FROM cc_growthhub_master_habits WHERE habit_key='core_e2e_followup'")
        run_local_sql("DELETE FROM cc_growthhub_master_jobs WHERE job_key='e2e_vanguard'")
        run_local_sql(f"DELETE FROM cc_growthhub_habits WHERE habit_key='core_e2e_followup'")
        run_local_sql(f"DELETE FROM cc_growthhub_habit_logs WHERE habit_key='core_e2e_followup'")
        run_local_sql(
            f"UPDATE cc_growthhub_master_jobs SET "
            f"job_name='{_sql_esc(str(orig_shifter['job_name']))}', "
            f"tagline='{_sql_esc(str(orig_shifter['tagline']))}', "
            f"is_active={int(orig_shifter['is_active'])} "
            f"WHERE id={int(orig_shifter['id'])}"
        )
        run_local_sql(
            f"UPDATE cc_growthhub_master_jobs SET "
            f"job_name='{_sql_esc(str(orig_fighter['job_name']))}', "
            f"tagline='{_sql_esc(str(orig_fighter['tagline']))}', "
            f"is_active={int(orig_fighter['is_active'])} "
            f"WHERE id={int(orig_fighter['id'])}"
        )
        run_local_sql(
            f"UPDATE cc_growthhub_profile SET job_key='{_sql_esc(orig_job_key)}', xp_bonus={orig_xp_bonus} WHERE userID={uid}"
        )

    assert len(http_500s) == 0, f"HTTP 500 errors: {http_500s}"
    non_legacy_js_errors = [
        e for e in page_errors
        if "iCheck" not in e and "reading 'prototype'" not in e
    ]
    assert len(non_legacy_js_errors) == 0, f"Uncaught GrowthHub JS errors: {non_legacy_js_errors}"

    # Transcode User Mobile verification video to playable H.264 MP4 (primary proof of live User changes!)
    user_webms = list((tmp_vid_dir / "user_vid").glob("*.webm"))
    admin_webms = list(tmp_vid_dir.glob("*.webm"))
    assert user_webms and admin_webms, "Missing Playwright WebM recordings"

    mp4_user = VIDEO_DIR / "connect_collaborate_growthhub_admin_to_user_sync_e2e.mp4"
    subprocess.run(
        [
            FFMPEG_BIN, "-y", "-i", str(user_webms[0]),
            "-c:v", "libx264", "-pix_fmt", "yuv420p", "-movflags", "+faststart",
            str(mp4_user),
        ],
        check=True,
        capture_output=True,
    )
    shutil.rmtree(tmp_vid_dir, ignore_errors=True)

    probe = subprocess.run(
        [FFPROBE_BIN, "-v", "error", "-show_entries", "format=duration", "-of", "default=noprint_wrappers=1:nokey=1", str(mp4_user)],
        capture_output=True,
        text=True,
        check=True,
    )
    assert float(probe.stdout.strip() or "0") > 0, "Invalid MP4 duration"
