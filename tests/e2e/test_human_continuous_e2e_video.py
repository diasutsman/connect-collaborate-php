"""Single Continuous Human-Like E2E Walkthrough Video (Login -> All 11 Journeys -> Logout).

Records ONE UNBROKEN H.264 MP4 + WebM mobile video (402x874) simulating a real human QA tester:
- Smooth curved fingertip glides, tap ripples, character-by-character typing, incremental scrolling
- Cross-checks live rendered KPIs/counts directly against MySQL `advisor_portal_db`
- Verifies reload persistence on real MySQL mutations (Prioritas, Polis, Checkfin, Habits, Job, Try Me)
- Cleans up all temporary test records after verifying so the local database stays spotless
"""
from __future__ import annotations

import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
sys.path.insert(0, str(Path(__file__).resolve().parent))

from _local_auth_helper import BASE_URL, REPO, query_local_json, resolve_local_advisor, run_local_sql
from human_qa_driver import HumanQADriver

ARTIFACTS_DIR = REPO / "tests" / "artifacts"
VIDEO_DIR = ARTIFACTS_DIR / "videos"
RAW_VIDEO_SUBDIR = VIDEO_DIR / "_human_continuous_raw"
SHOT_DIR = ARTIFACTS_DIR / "screenshots" / "human_continuous"
FFMPEG_BIN = shutil.which("ffmpeg") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffmpeg.exe"
FFPROBE_BIN = shutil.which("ffprobe") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffprobe.exe"


def test_human_continuous_full_journey_single_video():
    """One unbroken human-like mobile walkthrough across every module with live MySQL verification."""
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    if RAW_VIDEO_SUBDIR.exists():
        shutil.rmtree(RAW_VIDEO_SUBDIR)
    RAW_VIDEO_SUBDIR.mkdir(parents=True, exist_ok=True)
    SHOT_DIR.mkdir(parents=True, exist_ok=True)

    creds = resolve_local_advisor("william.prawira.lim@gmail.com")
    uid = int(creds["userID"])

    # Read live MySQL truth BEFORE starting browser so we verify UI == Real DB
    db_user = query_local_json(
        f"SELECT employee_name, Position, poin, poin_master, tmp_poin FROM user_web WHERE userID = {uid} LIMIT 1"
    )[0]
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
    db_orig_job_rows = query_local_json(
        f"SELECT job_key FROM cc_growthhub_profile WHERE userID = {uid} LIMIT 1"
    )
    orig_job = db_orig_job_rows[0]["job_key"] if db_orig_job_rows else "shifter"
    db_max_tryme_id = int(
        query_local_json(f"SELECT COALESCE(MAX(id), 0) AS mid FROM cc_tryme_history WHERE userID = {uid}")[0]["mid"]
    )

    created_polis_id = None
    created_fhc_id = None
    toggled_prio_key = None
    console_errors: list[str] = []
    page_errors: list[str] = []
    http_500s: list[str] = []

    with sync_playwright() as p:
        try:
            browser = p.chromium.launch(headless=True, channel="chrome")
        except Exception:
            browser = p.chromium.launch(headless=True)

        context = browser.new_context(
            viewport={"width": 402, "height": 874},
            is_mobile=True,
            has_touch=True,
            device_scale_factor=2,
            record_video_dir=str(RAW_VIDEO_SUBDIR),
            record_video_size={"width": 402, "height": 874},
        )
        page = context.new_page()
        page.on("console", lambda m: console_errors.append(m.text) if m.type == "error" else None)
        page.on("pageerror", lambda err: page_errors.append(f"{page.url} :: {err}"))
        page.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

        qa = HumanQADriver(page, SHOT_DIR)

        try:
            # =================================================================
            # JOURNEY 1: LOGIN ADVISOR (/login/advisor -> /home)
            # =================================================================
            qa.goto(f"{BASE_URL}/login/advisor", "1/11 · Login Advisor (402x874)", pause_ms=500)
            qa.assert_clean_screen("Login Advisor")
            qa.checkpoint("01_login_advisor.png")

            qa.type_human('input[name="username"]', creds["username"], "1/11 · Ketik Email Advisor", delay_ms=22)
            qa.type_human('input[name="password"]', creds["password"], "1/11 · Ketik Password", delay_ms=22)
            qa.tap('button[type="submit"], input[type="submit"]', "1/11 · Tap Tombol Login", pause_after_ms=600, wait_nav=True)
            assert "/home" in page.url.lower(), f"Expected /home after login, got {page.url}"
            page.wait_for_selector("#aiInsightMobile .cc-home-insight-val", timeout=10000)
            qa.pause(450, "2/11 · Beranda Connect AI (Live DB)")
            qa.assert_clean_screen("Beranda Connect AI")

            # Verify live KPIs rendered from real MySQL
            home_txt = page.inner_text(".mobile-ai-layout")
            assert str(db_contacts_cnt) in home_txt, f"Expected Data Aktif {db_contacts_cnt} from DB on Home"
            qa.checkpoint("02_home_beranda.png")

            # =================================================================
            # JOURNEY 2: BERANDA — PRIORITAS PERSISTENCE, TANYA AI & UTILITY DRAWER
            # =================================================================
            qa.scroll_human(380, steps=8, step_ms=36)
            first_prio_btn = page.locator("#aiPriorityMobile .js-toggle-prio").first
            if first_prio_btn.count() > 0:
                toggled_prio_key = first_prio_btn.get_attribute("data-prio-key")
                was_done = first_prio_btn.locator("svg").count() > 0
                qa.tap(first_prio_btn, "2/11 · Centang Prioritas (Simpan ke MySQL)", pause_after_ms=500)
                qa.reload("2/11 · Reload Halaman -> Cek Persistensi DB", pause_ms=650)
                page.wait_for_selector("#aiPriorityMobile .js-toggle-prio", timeout=10000)
                qa.scroll_human(360, steps=6, step_ms=30)
                after_btn = page.locator(f'#aiPriorityMobile .js-toggle-prio[data-prio-key="{toggled_prio_key}"]').first
                now_done = after_btn.locator("svg").count() > 0
                assert now_done != was_done, "Home Prioritas toggle did not persist in MySQL across reload!"
                qa.tap(after_btn, "2/11 · Kembalikan Status Prioritas", pause_after_ms=420)
                toggled_prio_key = None

            qa.scroll_to_top(steps=6)
            qa.tap(".cc-home-ask-btn", "2/11 · Buka Modal Tanya Connect AI", pause_after_ms=500)
            page.wait_for_selector("#aiModal.open", timeout=5000)
            qa.checkpoint("03_home_ai_modal.png")
            qa.tap("#aiModalClose", "2/11 · Tutup Modal Tanya AI", pause_after_ms=300)

            qa.tap(".cc-home-util-btn", "2/11 · Buka Drawer Utilitas Akun", pause_after_ms=450)
            page.wait_for_selector("#ccUtilityDrawer.open", timeout=5000)
            qa.tap("#btnCloseMobileUtil", "2/11 · Tutup Drawer Utilitas", pause_after_ms=300)

            # =================================================================
            # JOURNEY 3: POLICY ASSESSMENT / FINANCIAL SNAPSHOT (1A..1P)
            # =================================================================
            qa.tap('a[href*="/polis"], a[href*="Polis"]', "3/11 · Buka Policy Assessment", pause_after_ms=450, wait_nav=True)
            qa.assert_clean_screen("Polis Landing")
            qa.tap('a[href*="revsendiri"]', "3/11 · Mulai Snapshot Untuk Diri Sendiri", pause_after_ms=450, wait_nav=True)
            qa.assert_clean_screen("Snapshot 1A")
            qa.tap('[data-step="0"] .js-next-step', "3/11 · Snapshot 1A -> 1B", pause_after_ms=320)
            qa.tap('[data-step="1"] .cc-pager-next', "3/11 · Snapshot 1B -> 1C", pause_after_ms=320)
            qa.tap('[data-step="2"] .cc-pager-next', "3/11 · Snapshot 1C -> 1D", pause_after_ms=320)
            qa.tap('[data-step="3"] .cc-btn-red', "3/11 · Snapshot 1D -> 1E Jiwa", pause_after_ms=320)
            qa.type_human("#inp_life_amt", "1000000000", "3/11 · Isi UP Jiwa Rp 1 Miliar", delay_ms=25)
            qa.tap('[data-step="4"] .cc-btn-red', "3/11 · Lanjut 1F Kritis", pause_after_ms=280)
            qa.tap('[data-step="5"] .cc-btn-red', "3/11 · Lanjut 1G Kesehatan", pause_after_ms=280)
            qa.tap('[data-step="6"] .cc-btn-red', "3/11 · Lanjut 1H Pengeluaran", pause_after_ms=280)
            qa.type_human("#inp_biaya_hidup", "8000000", "3/11 · Isi Biaya Hidup Rp 8 Juta", delay_ms=25)
            qa.tap('[data-step="7"] .cc-btn-red', "3/11 · Lanjut 1I", pause_after_ms=280)
            qa.tap('[data-step="8"] .cc-btn-red', "3/11 · Lanjut 1J Konfirmasi", pause_after_ms=300)
            qa.tap("#btnSubmitSnapshot", "3/11 · Submit Snapshot -> Simpan MySQL", pause_after_ms=600)
            page.wait_for_url("**/Polis/result?id=**", timeout=15000)
            page.wait_for_load_state("networkidle")
            qa.ensure_overlay()
            created_polis_id = int(page.url.split("id=")[-1].split("&")[0])
            qa.assert_clean_screen("Polis Result 1L-1P")
            qa.checkpoint("04_polis_result.png")

            # Verify DB row truly exists in polis_answer
            polis_db = query_local_json(f"SELECT answerID FROM polis_answer WHERE answerID = {created_polis_id}")
            assert len(polis_db) == 1, f"polis_answer row {created_polis_id} missing in MySQL!"

            qa.scroll_human(380, steps=7, step_ms=32)
            for tab_lbl in ("jiwa", "kritis", "sehat", "ringkasan"):
                tab_loc = page.locator(f'.cc-mobile-shell [data-tab="{tab_lbl}"]').first
                if tab_loc.count() > 0 and tab_loc.is_visible():
                    qa.tap(tab_loc, f"3/11 · Cek Tab Hasil: {tab_lbl.title()}", pause_after_ms=280)

            qa.reload("3/11 · Reload Hasil Polis (Persistensi DB)", pause_ms=450)
            qa.assert_clean_screen("Polis Result Reload")

            # =================================================================
            # JOURNEY 4: FINANCIAL HEALTH CHECK / CHECKFIN (2A..2M)
            # =================================================================
            qa.goto(f"{BASE_URL}/checkfin", "4/11 · Financial Health Check Landing", pause_ms=420)
            qa.assert_clean_screen("Checkfin Landing")
            qa.tap('a[href*="checkfin/start"], a[href*="Checkfin/start"]', "4/11 · Mulai Checkfin Diri Sendiri", pause_after_ms=420, wait_nav=True)
            qa.tap('[data-step="0"] .js-fhc-go', "4/11 · Checkfin 2A -> 2B Profil", pause_after_ms=320)
            qa.tap('[data-step="1"] .cc-btn-red', "4/11 · 2B -> 2C Goals", pause_after_ms=320)
            qa.tap(page.locator("#fhcGoalsList .cc-check-item").nth(0), "4/11 · Pilih Financial Goal #1", pause_after_ms=220)
            qa.tap(page.locator("#fhcGoalsList .cc-check-item").nth(1), "4/11 · Pilih Financial Goal #2", pause_after_ms=220)
            qa.tap('[data-step="2"] .cc-btn-red', "4/11 · 2C -> 2D Cashflow", pause_after_ms=320)
            qa.type_human("#fhc_income", "25000000", "4/11 · Isi Pemasukan Rp 25 Juta", delay_ms=24)
            qa.type_human("#fhc_expense", "16000000", "4/11 · Isi Pengeluaran Rp 16 Juta", delay_ms=24)
            qa.tap('[data-step="3"] .cc-btn-red', "4/11 · 2D -> 2E Dana Darurat", pause_after_ms=300)
            qa.tap(page.locator("#fhcDanaList .cc-check-item").nth(1), "4/11 · Pilih Dana Darurat", pause_after_ms=240)
            qa.tap('[data-step="4"] .cc-btn-red', "4/11 · 2E -> 2F Proteksi", pause_after_ms=300)
            qa.tap(page.locator("#fhcProtList .cc-check-item").nth(0), "4/11 · Pilih Status Proteksi", pause_after_ms=240)
            qa.tap('[data-step="5"] .cc-btn-red', "4/11 · 2F -> 2G Investasi", pause_after_ms=300)
            qa.tap(page.locator("#fhcInvList .cc-check-item").nth(1), "4/11 · Pilih Profil Investasi", pause_after_ms=240)
            qa.tap("#btnSubmitFhc", "4/11 · Submit Checkfin -> Simpan MySQL", pause_after_ms=600)
            page.wait_for_url("**/Checkfin/result?id=**", timeout=15000)
            page.wait_for_load_state("networkidle")
            qa.ensure_overlay()
            created_fhc_id = int(page.url.split("id=")[-1].split("&")[0])
            qa.assert_clean_screen("Checkfin Result 2I-2M")
            qa.checkpoint("05_checkfin_result.png")

            fhc_db = query_local_json(f"SELECT answerID FROM checkfin_answer WHERE answerID = {created_fhc_id}")
            assert len(fhc_db) == 1, f"checkfin_answer row {created_fhc_id} missing in MySQL!"

            qa.scroll_human(520, steps=8, step_ms=34)
            # Test Wave-2 clickable Detail Analisis card jumping smoothly to #sec-blindspots
            qa.tap(".cc-detail-bar-card", "4/11 · Tap Detail Pilar -> Blind Spots", pause_after_ms=420)
            qa.scroll_human(560, steps=8, step_ms=34)

            # =================================================================
            # JOURNEY 5: GROWTHHUB, REAL HABITS PERSISTENCE, JOB & EVOLUTION
            # =================================================================
            qa.goto(f"{BASE_URL}/growthhub", "5/11 · GrowthHub Main (Live Level & XP)", pause_ms=450)
            qa.assert_clean_screen("GrowthHub Main")
            qa.checkpoint("06_growthhub_main.png")

            # Toggle Core Habit #1 -> reload -> prove MySQL persistence -> restore
            core_btn = page.locator("#ghCoreHabits .js-toggle-core").first
            core_key = core_btn.get_attribute("data-key")
            core_was_done = "done" in (core_btn.get_attribute("class") or "")
            qa.tap(core_btn, "5/11 · Toggle Core Habit (Simpan ke MySQL)", pause_after_ms=480)
            qa.reload("5/11 · Reload GrowthHub -> Cek Persistensi Habit", pause_ms=520)
            core_after = page.locator(f'#ghCoreHabits .js-toggle-core[data-key="{core_key}"]').first
            core_now_done = "done" in (core_after.get_attribute("class") or "")
            assert core_now_done != core_was_done, "Core Habit toggle did not persist in MySQL!"
            qa.tap(core_after, "5/11 · Kembalikan Core Habit", pause_after_ms=420)

            # Scroll to My Habits matrix -> toggle Monday custom dot -> reload -> verify -> restore
            qa.scroll_human(460, steps=8, step_ms=34)
            custom_dot = page.locator("#ghCustomMatrix .js-toggle-day").first
            c_key = custom_dot.get_attribute("data-key")
            c_day = custom_dot.get_attribute("data-day")
            c_was_done = "done" in (custom_dot.get_attribute("class") or "")
            qa.tap(custom_dot, "5/11 · Toggle Custom Habit Hari Senin", pause_after_ms=450)
            qa.reload("5/11 · Reload -> Cek Persistensi Custom Habit", pause_ms=480)
            qa.scroll_human(460, steps=6, step_ms=28)
            custom_after = page.locator(f'#ghCustomMatrix .js-toggle-day[data-key="{c_key}"][data-day="{c_day}"]').first
            c_now_done = "done" in (custom_after.get_attribute("class") or "")
            assert c_now_done != c_was_done, "Custom Habit day toggle did not persist in MySQL!"
            qa.tap(custom_after, "5/11 · Kembalikan Custom Habit", pause_after_ms=380)

            # Subnav -> Job (6A): Switch job -> reload -> verify DB -> restore
            qa.scroll_to_top(steps=6)
            qa.tap('a.gh-subnav-item[href*="growthhub/job"]', "5/11 · Buka GrowthHub Job (6A)", pause_after_ms=450, wait_nav=True)
            qa.assert_clean_screen("GrowthHub Job")
            target_job = "fighter" if orig_job != "fighter" else "sniper"
            qa.tap(f'.js-select-job[data-job="{target_job}"]', f"5/11 · Pilih Job {target_job.title()} (Simpan DB)", pause_after_ms=480)
            qa.reload("5/11 · Reload -> Cek Job Tersimpan di DB", pause_ms=480)
            active_name = page.inner_text("#activeJobName").strip().lower()
            assert active_name == target_job, f"Expected job '{target_job}' persisted after reload, got '{active_name}'"
            qa.tap(f'.js-select-job[data-job="{orig_job}"]', f"5/11 · Kembalikan Job {orig_job.title()}", pause_after_ms=420)

            # Job Evolution (6B): Verify fixed Strategic title & real DB requirements
            qa.scroll_human(320, steps=6, step_ms=30)
            qa.tap('a[href*="growthhub/evolution"]', "5/11 · Buka Job Evolution (6B)", pause_after_ms=450, wait_nav=True)
            qa.assert_clean_screen("GrowthHub Evolution")
            evo_txt = page.inner_text(".cc-app")
            assert "Strategi\n" not in evo_txt and "Strategi Shifter" not in evo_txt, "Evolution typo 'Strategi' still present!"
            qa.scroll_human(380, steps=7, step_ms=34)

            # =================================================================
            # JOURNEY 6: STATISTICS (9A 3/6 Months Dropdown, 9B Detail, 9C History)
            # =================================================================
            qa.goto(f"{BASE_URL}/growthhub/stats", "6/11 · Statistics Overview (9A)", pause_ms=450)
            qa.assert_clean_screen("Stats Overview 9A")
            qa.scroll_human(280, steps=6, step_ms=32)
            # Wave-2 real 6-month dropdown switch!
            qa.select_human("#stTrendSelect", "6", "6/11 · Ubah Grafik ke Last 6 Months", pause_after_ms=450, wait_nav=True)
            assert "trend=6" in page.url, f"Expected trend=6 in URL, got {page.url}"
            qa.assert_clean_screen("Stats Overview 6 Months")
            qa.checkpoint("07_stats_6months.png")

            qa.scroll_to_top(steps=5)
            qa.tap('.js-st-tab[data-tab="detail"]', "6/11 · Stats -> Tab Detail Kalender (9B)", pause_after_ms=400)
            qa.scroll_human(360, steps=7, step_ms=32)
            qa.scroll_to_top(steps=5)
            qa.tap('.js-st-tab[data-tab="history"]', "6/11 · Stats -> Tab History (9C)", pause_after_ms=400)
            qa.scroll_human(440, steps=7, step_ms=32)

            # =================================================================
            # JOURNEY 7: TOWN HALL (7A Ranking + All Time Points, 7B HoF, 7C Medal)
            # =================================================================
            qa.goto(f"{BASE_URL}/growthhub/townhall", "7/11 · Town Hall Ranking (7A)", pause_ms=450)
            qa.assert_clean_screen("Town Hall 7A")
            qa.select_human("#thMetricSelect", "points", "7/11 · Ubah Metrik -> Points", pause_after_ms=420, wait_nav=True)
            all_time_link = page.locator('a[href*="period=all"]').first
            if all_time_link.count() > 0:
                qa.tap(all_time_link, "7/11 · Filter Periode -> All Time", pause_after_ms=420, wait_nav=True)
            qa.scroll_human(300, steps=6, step_ms=32)
            qa.scroll_to_top(steps=5)
            qa.tap('[data-tab="hof"]', "7/11 · Town Hall -> Hall of Fame (7B)", pause_after_ms=400)
            qa.scroll_human(260, steps=6, step_ms=32)
            qa.scroll_to_top(steps=5)
            qa.tap('[data-tab="medal"]', "7/11 · Town Hall -> Medal Showcase (7C)", pause_after_ms=420)
            qa.scroll_human(360, steps=7, step_ms=34)

            # =================================================================
            # JOURNEY 8: WORLD BOSS (8A) & QUESTS (8B Daily, 8C Weekly+Legacy, 8D Lifetime)
            # =================================================================
            qa.tap('.cc-bottom-nav-wrap a[href*="/quest"]', "8/11 · Tap Bottom Nav -> Milestone / World Boss", pause_after_ms=450, wait_nav=True)
            qa.assert_clean_screen("World Boss 8A")
            qa.scroll_human(380, steps=7, step_ms=34)
            qa.scroll_to_top(steps=5)
            qa.tap('[data-wbtab="quest"]', "8/11 · Tab Quest -> Daily Quest (8B)", pause_after_ms=380)
            qa.scroll_human(260, steps=6, step_ms=30)
            qa.scroll_to_top(steps=5)
            qa.tap('[data-qsub="weekly"]', "8/11 · Sub-Tab Weekly Quest (8C)", pause_after_ms=380)
            qa.scroll_human(380, steps=7, step_ms=34)
            legacy_det = page.locator(".cc-legacy-details summary").first
            if legacy_det.count() > 0 and legacy_det.is_visible():
                qa.tap(legacy_det, "8/11 · Buka Accordion Legacy Milestone", pause_after_ms=380)
                qa.scroll_human(220, steps=5, step_ms=30)
            qa.scroll_to_top(steps=6)
            qa.tap('[data-qsub="lifetime"]', "8/11 · Sub-Tab Lifetime Quest (8D)", pause_after_ms=380)
            qa.scroll_human(320, steps=6, step_ms=32)

            # =================================================================
            # JOURNEY 9: PROJECT 100 (10A — Live DB Search, Bulk Action Bar & Detail)
            # =================================================================
            qa.goto(f"{BASE_URL}/productivity/mobile", "9/11 · Project 100 Live Prospects (10A)", pause_ms=450)
            qa.assert_clean_screen("Project 100")
            p100_total = page.inner_text("#p100KpiTotal").strip()
            p100_closing = page.inner_text("#p100KpiFollow").strip()
            assert int(p100_total) == db_contacts_cnt, f"Project 100 Total ({p100_total}) != DB ({db_contacts_cnt})"
            assert int(p100_closing) == db_closing_cnt, f"Project 100 Closing ({p100_closing}) != DB ({db_closing_cnt})"
            assert "Closing" in page.inner_text(".cc-p100-kpi.k3"), "KPI #3 label should read 'Closing'"

            qa.type_human("#p100SearchInput", "ALDY", "9/11 · Cari Nama Prospek 'ALDY'", delay_ms=38)
            assert "ALDY" in page.inner_text("#p100TableBody").upper(), "Expected real DB prospect ALDY in table"
            qa.checkpoint("08_project100_search.png")
            qa.type_human("#p100SearchInput", "", "9/11 · Reset Pencarian", clear_first=True)
            page.locator("#p100SearchInput").dispatch_event("input")
            qa.pause(280)

            # Test Wave-2 Bulk Action Bar!
            first_cb = page.locator("#p100TableBody .js-p100-row-check").first
            qa.tap(first_cb, "9/11 · Centang Prospek -> Bulk Action Bar", pause_after_ms=380)
            assert page.locator("#p100BulkBar.is-open").count() == 1, "Bulk Action Bar failed to appear!"
            qa.tap("#p100BulkClear", "9/11 · Batalkan Pilihan Massal", pause_after_ms=280)

            # Open Row Action -> View Detail modal with real DB fields
            qa.tap("#p100TableBody .js-open-p100-act", "9/11 · Buka Menu Aksi Prospek", pause_after_ms=360)
            qa.tap("#p100ViewDetailBtn", "9/11 · Lihat Detail Prospek (Real DB)", pause_after_ms=420)
            page.wait_for_selector("#p100DetailModal.open", timeout=5000)
            qa.tap("#p100DetClose", "9/11 · Tutup Modal Detail", pause_after_ms=280)

            # =================================================================
            # JOURNEY 10: TRY ME AI ROLEPLAY (11A -> 11C-1 -> 11C-2 -> SUBMIT -> DB)
            # =================================================================
            qa.goto(f"{BASE_URL}/tryme", "10/11 · Try Me Roleplay Hub (11A)", pause_ms=450)
            qa.assert_clean_screen("Try Me 11A")
            qa.tap('.js-goto-screen[data-screen="custom"]', "10/11 · Custom Case Overview (11C-1)", pause_after_ms=380)
            assert "Atur Parameter Kasus" in page.inner_text("#tmScreen-custom"), "Expected fixed heading 'Atur Parameter Kasus'"
            qa.tap('.js-goto-screen[data-screen="custom_wizard"]', "10/11 · Custom Wizard Step 1 (11C-2)", pause_after_ms=340)
            qa.tap('.tm-wstep-panel[data-wpanel="1"] .js-wstep-next', "10/11 · Custom Wizard Step 2", pause_after_ms=280)
            qa.tap('.tm-wstep-panel[data-wpanel="2"] .js-wstep-next', "10/11 · Custom Wizard Step 3", pause_after_ms=280)
            qa.tap('.tm-wstep-panel[data-wpanel="3"] .js-wstep-next', "10/11 · Custom Wizard Step 4", pause_after_ms=300)
            qa.tap('.tm-wstep-panel[data-wpanel="4"] .js-start-sim', "10/11 · Mulai Simulasi Roleplay", pause_after_ms=420)
            page.wait_for_selector("#tmSimModal.open", timeout=5000)

            qa.tap('#tmMcqOptions .js-mcq-pick[data-opt="A"]', "10/11 · Pilih Opsi A (Pilihan Ganda)", pause_after_ms=350)
            qa.tap("#tmSubmitSim", "10/11 · Submit Simulasi -> Nilai & Simpan DB", pause_after_ms=750)
            page.wait_for_selector("#tmSimFeedback", state="visible", timeout=8000)
            qa.checkpoint("09_tryme_score.png")

            # Verify new score persisted into MySQL cc_tryme_history!
            new_tryme_rows = query_local_json(
                f"SELECT id, score FROM cc_tryme_history WHERE userID = {uid} AND id > {db_max_tryme_id}"
            )
            assert len(new_tryme_rows) >= 1, "Try Me simulation score did not persist into cc_tryme_history!"
            qa.tap("#tmCloseSim", "10/11 · Tutup Modal Hasil Simulasi", pause_after_ms=300)

            # =================================================================
            # JOURNEY 11: SECONDARY PAGES & CLEAN LOGOUT (/Assessment -> /home/profile -> /home/logout)
            # =================================================================
            qa.goto(f"{BASE_URL}/Assessment", "11/11 · Secondary Page: Work Life Assessment", pause_ms=420)
            qa.assert_clean_screen("Assessment Mobile")
            qa.scroll_human(280, steps=6, step_ms=32)

            qa.goto(f"{BASE_URL}/home/profile", "11/11 · Secondary Page: Profil Saya", pause_ms=420)
            qa.assert_clean_screen("Profile Mobile")
            assert db_user["employee_name"].split()[0].lower() in page.inner_text("body").lower()

            qa.goto(f"{BASE_URL}/home/logout", "11/11 · Logout -> Kembali ke Halaman Login", pause_ms=550)
            assert "/login" in page.url.lower(), f"Expected redirect to /login after logout, got {page.url}"
            qa.assert_clean_screen("Post-Logout Login")
            qa.checkpoint("10_logout_login.png")
            qa.pause(550, "SELESAI · 11/11 Alur Lulus & Terverifikasi DB!")

        finally:
            context.close()
            browser.close()
            # Clean up all temporary test DB artifacts so local DB stays 100% spotless
            if created_polis_id:
                run_local_sql(f"DELETE FROM polis_answer WHERE answerID = {created_polis_id}")
            if created_fhc_id:
                run_local_sql(f"DELETE FROM checkfin_answer WHERE answerID = {created_fhc_id}")
            if toggled_prio_key:
                run_local_sql(
                    f"DELETE FROM cc_growthhub_habit_logs WHERE userID = {uid} AND habit_key LIKE 'prio_%'"
                )
            run_local_sql(f"DELETE FROM cc_tryme_history WHERE userID = {uid} AND id > {db_max_tryme_id}")
            run_local_sql(
                f"UPDATE cc_growthhub_profile SET job_key = '{orig_job}' WHERE userID = {uid}"
            )

    # Zero runtime error assertions (excluding untouched legacy iCheck plugin on old AdminLTE script)
    app_page_errors = [
        e for e in page_errors
        if "iCheck is not a function" not in e and "reading 'prototype'" not in e
    ]
    assert len(app_page_errors) == 0, f"Uncaught page errors: {app_page_errors}"
    assert len(http_500s) == 0, f"HTTP >=500 errors: {http_500s}"
    local_console_errs = [
        e for e in console_errors
        if ("127.0.0.1" in e or "localhost" in e) and "favicon" not in e.lower()
    ]
    assert len(local_console_errs) == 0, f"Local console errors: {local_console_errs}"

    # Collect the SINGLE continuous WebM and transcode to H.264 MP4
    webms = sorted(RAW_VIDEO_SUBDIR.glob("*.webm"), key=lambda f: f.stat().st_mtime, reverse=True)
    assert len(webms) == 1, f"Expected exactly 1 continuous .webm recording, found {len(webms)}"

    final_webm = VIDEO_DIR / "connect_collaborate_human_continuous_e2e.webm"
    if final_webm.exists():
        final_webm.unlink()
    shutil.move(str(webms[0]), str(final_webm))
    shutil.rmtree(RAW_VIDEO_SUBDIR, ignore_errors=True)

    final_mp4 = VIDEO_DIR / "connect_collaborate_human_continuous_e2e.mp4"
    subprocess.run(
        [
            FFMPEG_BIN, "-y", "-i", str(final_webm),
            "-vf", "pad=ceil(iw/2)*2:ceil(ih/2)*2",
            "-c:v", "libx264", "-preset", "medium", "-crf", "22",
            "-pix_fmt", "yuv420p", "-movflags", "+faststart",
            str(final_mp4),
        ],
        check=True,
        capture_output=True,
    )
    assert final_mp4.exists() and final_mp4.stat().st_size > 100_000, "Continuous MP4 missing or too small"

    probe = subprocess.run(
        [
            FFPROBE_BIN, "-v", "error", "-select_streams", "v:0",
            "-show_entries", "stream=codec_name,width,height,duration",
            "-of", "csv=p=0", str(final_mp4),
        ],
        check=True,
        capture_output=True,
        text=True,
    )
    assert "h264" in probe.stdout.lower(), f"Expected h264 codec, got: {probe.stdout}"
    print(f"\n[CONTINUOUS HUMAN E2E VIDEO READY] {final_mp4} | ffprobe={probe.stdout.strip()}")
