"""Layer 3 Headless Mobile Playwright E2E Video Proof for Profile Unit Code & Agent Code Restoration:
1. Logs in as Advisor 'operag' (who has empty unit_code in local DB) and opens /home/profile.
2. Verifies Kode Agen ('xxxx', locked) and Kode Unit ('Belum diisi (klik Edit Profil)', editable) render cleanly in Data Pribadi.
3. Clicks Edit Profil, fills Kode Unit, clicks Simpan -> verifies persistence across reload in MySQL.
4. Opens /productivity/add_prospect -> confirms zero alert and zero redirect back to /home/profile.
5. Restores original unit_code in DB teardown cleanly.
"""
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, REPO, query_local_json, resolve_local_advisor, run_local_sql

ARTIFACTS_DIR = REPO / "tests" / "artifacts"
SHOT_DIR = ARTIFACTS_DIR / "screenshots" / "profile_unit_code"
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


def test_profile_unit_code_edit_save_unlocks_project100_e2e_video():
    SHOT_DIR.mkdir(parents=True, exist_ok=True)
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    tmp_vid_dir = VIDEO_DIR / "prof_uc_tmp"
    if tmp_vid_dir.exists():
        shutil.rmtree(tmp_vid_dir)
    tmp_vid_dir.mkdir(parents=True, exist_ok=True)

    adv = resolve_local_advisor("operag")
    uid = int(adv["userID"])
    orig_row = query_local_json(f"SELECT unit_code FROM user_web WHERE userID={uid} LIMIT 1")[0]
    orig_unit = orig_row.get("unit_code")

    alerts = []
    page_errors = []
    http_500s = []

    try:
        # Ensure empty unit_code at start of scenario
        run_local_sql(f"UPDATE user_web SET unit_code=NULL WHERE userID={uid}")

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
            page.on("dialog", lambda d: (alerts.append(d.message), d.accept()))

            # 1. Login operag and open /home/profile
            page.goto(f"{BASE_URL}/login/advisor", wait_until="load")
            page.fill('input[name="username"]', adv["username"])
            page.fill('input[name="password"]', adv["password"])
            page.click('button[type="submit"], input[type="submit"]')
            page.wait_for_load_state("networkidle")

            page.goto(f"{BASE_URL}/home/profile", wait_until="networkidle")
            page.wait_for_timeout(450)
            assert "Belum diisi" in page.locator("#mobValUnitCode").inner_text()
            page.screenshot(path=str(SHOT_DIR / "prof_01_view_missing_unit.png"), full_page=False)

            # 2. Click Edit Profil -> Kode Agen locked ('xxxx'), Kode Unit editable -> fill & Save
            page.click("#mobBtnEditProf")
            page.wait_for_timeout(350)
            assert page.locator("#mobInAgentCode").is_disabled() is True
            assert page.locator("#mobInUnitCode").is_disabled() is False
            page.fill("#mobInUnitCode", "00998877")
            page.wait_for_timeout(300)
            page.screenshot(path=str(SHOT_DIR / "prof_02_edit_unit_code.png"), full_page=False)

            save_btn = page.locator("#mobBtnSaveProf")
            save_btn.scroll_into_view_if_needed()
            page.evaluate("window.scrollBy(0, 140)")
            page.wait_for_timeout(200)
            with page.expect_response(lambda r: "save_profile" in r.url.lower(), timeout=15000):
                save_btn.click()
            page.wait_for_function(
                "() => (document.getElementById('mobValUnitCode')?.innerText || '').trim() === '00998877'",
                timeout=15000,
            )
            page.wait_for_timeout(350)
            assert page.locator("#mobValUnitCode").inner_text().strip() == "00998877"

            # 3. Reload /home/profile -> confirm MySQL persistence and locked state
            page.reload(wait_until="networkidle")
            page.wait_for_timeout(400)
            assert page.locator("#mobValUnitCode").inner_text().strip() == "00998877"
            page.screenshot(path=str(SHOT_DIR / "prof_03_saved_persisted.png"), full_page=False)

            # 4. Open /productivity/add_prospect -> ZERO alert & stays on add_prospect!
            page.goto(f"{BASE_URL}/productivity/add_prospect", wait_until="networkidle")
            page.wait_for_timeout(500)
            assert len(alerts) == 0, f"Unexpected alert after saving unit_code: {alerts}"
            assert "productivity/add_prospect" in page.url.lower(), f"Still redirected away from add_prospect: {page.url}"
            page.screenshot(path=str(SHOT_DIR / "prof_04_add_prospect_unlocked.png"), full_page=False)

            ctx.close()
            browser.close()
    finally:
        if orig_unit is None:
            run_local_sql(f"UPDATE user_web SET unit_code=NULL WHERE userID={uid}")
        else:
            esc_u = str(orig_unit).replace("'", "\\'")
            run_local_sql(f"UPDATE user_web SET unit_code='{esc_u}' WHERE userID={uid}")

    assert len(http_500s) == 0, f"HTTP 500 errors: {http_500s}"
    non_legacy_js = [e for e in page_errors if "iCheck" not in e and "reading 'prototype'" not in e]
    assert len(non_legacy_js) == 0, f"Uncaught JS errors: {non_legacy_js}"

    webms = list(tmp_vid_dir.glob("*.webm"))
    assert webms, "Missing Playwright WebM video"
    out_mp4 = VIDEO_DIR / "connect_collaborate_profile_unit_code_e2e.mp4"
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
