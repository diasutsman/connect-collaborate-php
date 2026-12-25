"""Layer 3 E2E Test: Headless Desktop Playwright walkthrough of /backend/Growthhub Master, Data & Excel Export with H.264 MP4 Video."""
import shutil
import subprocess
import sys
import zipfile
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1] / "integration"))
from test_growthhub_backend_integration import BACKEND_BASE, REPO, resolve_local_backend_admin

ARTIFACTS_DIR = REPO / "tests" / "artifacts"
VIDEO_DIR = ARTIFACTS_DIR / "videos"
SHOT_DIR = ARTIFACTS_DIR / "screenshots"
FFMPEG_BIN = shutil.which("ffmpeg") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffmpeg.exe"
FFPROBE_BIN = shutil.which("ffprobe") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffprobe.exe"


def test_growthhub_backend_e2e_with_mp4_video():
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    SHOT_DIR.mkdir(parents=True, exist_ok=True)
    tmp_vid_dir = VIDEO_DIR / "gh_backend_tmp"
    if tmp_vid_dir.exists():
        shutil.rmtree(tmp_vid_dir)
    tmp_vid_dir.mkdir(parents=True, exist_ok=True)

    creds = resolve_local_backend_admin()
    console_errors = []
    page_errors = []
    http_500s = []

    with sync_playwright() as p:
        try:
            browser = p.chromium.launch(headless=True, channel="chrome")
        except Exception:
            browser = p.chromium.launch(headless=True)

        context = browser.new_context(
            viewport={"width": 1280, "height": 800},
            accept_downloads=True,
            record_video_dir=str(tmp_vid_dir),
            record_video_size={"width": 1280, "height": 800},
        )
        page = context.new_page()
        page.on("console", lambda m: console_errors.append(m.text) if m.type == "error" else None)
        page.on("pageerror", lambda err: page_errors.append(str(err)))
        page.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

        # 1. Login to /backend
        page.goto(f"{BACKEND_BASE}/Login", wait_until="domcontentloaded")
        page.wait_for_timeout(500)
        page.fill('input[name="username"]', creds["username"])
        page.fill('input[name="password"]', creds["password"])
        page.click('#kt_login_signin_submit')
        page.wait_for_load_state("networkidle")
        page.wait_for_timeout(600)

        # 2. Navigate to Master GrowthHub (/backend/Growthhub)
        page.goto(f"{BACKEND_BASE}/Growthhub", wait_until="networkidle")
        page.wait_for_timeout(500)
        assert page.locator("#xp_per_level").is_visible()
        assert page.locator("#world_boss_target").is_visible()
        page.screenshot(path=str(SHOT_DIR / "backend_01_growthhub_master_vars.png"), full_page=True)

        # Switch to Tab 2: Master Core Habits + open modal
        page.click('a[href="#tab-habits"]')
        page.wait_for_timeout(400)
        assert page.locator("#MasterHabitsTable").is_visible()
        page.screenshot(path=str(SHOT_DIR / "backend_02_growthhub_master_habits.png"), full_page=True)
        page.click("#btnAddMasterHabit")
        page.wait_for_timeout(400)
        assert page.locator("#habitModal.show").is_visible()
        page.screenshot(path=str(SHOT_DIR / "backend_03_growthhub_add_habit_modal.png"), full_page=False)
        page.click('#habitModal .modal-footer button[data-dismiss="modal"]')
        page.wait_for_timeout(300)

        # Switch to Tab 3: Master Job Classes
        page.click('a[href="#tab-jobs"]')
        page.wait_for_timeout(400)
        assert page.locator("#MasterJobsTable").is_visible()
        page.screenshot(path=str(SHOT_DIR / "backend_04_growthhub_master_jobs.png"), full_page=True)

        # 3. Navigate to Data & Export GrowthHub (/backend/Growthhub/data)
        page.goto(f"{BACKEND_BASE}/Growthhub/data", wait_until="networkidle")
        page.wait_for_timeout(500)
        assert page.locator("#GhProfilesTable").is_visible()
        page.screenshot(path=str(SHOT_DIR / "backend_05_growthhub_data_profiles.png"), full_page=True)

        # Check remaining data tabs
        for tab_href in ("#data-habits", "#data-logs", "#data-tryme"):
            page.click(f'a[href="{tab_href}"]')
            page.wait_for_timeout(350)

        # 4. Trigger Export Excel (.xlsx) download & verify valid multi-sheet workbook
        with page.expect_download(timeout=15000) as dl_info:
            page.click("#btnExportGhAll")
        dl = dl_info.value
        xlsx_path = ARTIFACTS_DIR / "growthhub_e2e_export.xlsx"
        dl.save_as(str(xlsx_path))
        assert xlsx_path.exists() and xlsx_path.stat().st_size > 1000
        with zipfile.ZipFile(xlsx_path, "r") as zf:
            wb_xml = zf.read("xl/workbook.xml").decode("utf-8")
            assert "Profil XP Advisor" in wb_xml
            assert "Habits Advisor" in wb_xml
            assert "Habit Logs" in wb_xml
            assert "Riwayat Try Me" in wb_xml

        page.wait_for_timeout(400)
        context.close()
        browser.close()

    assert len(http_500s) == 0, f"HTTP 500 responses: {http_500s}"
    assert len(page_errors) == 0, f"Uncaught page errors: {page_errors}"

    # Transcode WebM to H.264 MP4
    webms = list(tmp_vid_dir.glob("*.webm"))
    assert webms, "No WebM video recorded by Playwright"
    mp4_out = VIDEO_DIR / "connect_collaborate_growthhub_backend_e2e.mp4"
    subprocess.run(
        [
            FFMPEG_BIN, "-y", "-i", str(webms[0]),
            "-c:v", "libx264", "-pix_fmt", "yuv420p", "-movflags", "+faststart",
            str(mp4_out),
        ],
        check=True,
        capture_output=True,
    )
    shutil.rmtree(tmp_vid_dir, ignore_errors=True)
    probe = subprocess.run(
        [FFPROBE_BIN, "-v", "error", "-show_entries", "format=duration", "-of", "default=noprint_wrappers=1:nokey=1", str(mp4_out)],
        capture_output=True,
        text=True,
        check=True,
    )
    dur = float(probe.stdout.strip() or "0")
    assert dur > 0, f"Invalid MP4 duration: {dur}"
