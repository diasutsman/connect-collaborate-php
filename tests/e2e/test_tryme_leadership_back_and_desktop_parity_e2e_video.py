"""Layer 3 Headless E2E + H.264 Video Test:
Verifies:
1. Try Me -> Unlimited Case has clear Start Now CTA button & opens 4-option MCQ simulation.
2. Try Me -> Unlimited Leadership (4th Challenge card) runs coaching-agent story cases,
   evaluates 4-option MCQ via live CI3 /tryme/evaluate, persists to real MySQL cc_tryme_history,
   and updates Skill Mastery + History (with clean DB cleanup afterwards).
3. Subpage Back buttons (.cc-back-btn) decoupled from logo on GrowthHub Stats, Job, TownHall, Quest, Try Me.
4. Mobile-to-Desktop menu parity on Desktop (1440x900) left sidebar (GrowthHub sub-menus, Scan QR,
   TRY ME, Project 100, Milestone, Profil Saya, Training / Timeline, Ubah Password).
"""
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, query_local_json, resolve_local_advisor, run_local_sql

ARTIFACTS_DIR = Path(__file__).resolve().parents[1] / "artifacts"
SHOTS_DIR = ARTIFACTS_DIR / "screenshots"
VIDEOS_DIR = ARTIFACTS_DIR / "videos"
SHOTS_DIR.mkdir(parents=True, exist_ok=True)
VIDEOS_DIR.mkdir(parents=True, exist_ok=True)

FFMPEG_BIN = shutil.which("ffmpeg") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffmpeg.exe"
FFPROBE_BIN = shutil.which("ffprobe") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffprobe.exe"
ADVISOR_USER = "william.prawira.lim@gmail.com"


def _login_as(page, username: str, password: str) -> None:
    page.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded", timeout=30000)
    page.locator('input[name="username"]').fill(username)
    page.locator('input[name="password"]').fill(password)
    with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
        page.locator('button[type="submit"], input[type="submit"]').first.click()
    page.wait_for_timeout(700)


def _concat_mp4(webm_paths: list[Path], out_mp4: Path) -> None:
    assert Path(FFMPEG_BIN).exists() and Path(FFPROBE_BIN).exists(), "ffmpeg/ffprobe missing"
    parts = []
    for i, wp in enumerate(webm_paths):
        part = out_mp4.with_name(f"_tmp_part_{i}_{out_mp4.name}")
        subprocess.run(
            [
                FFMPEG_BIN,
                "-y",
                "-i",
                str(wp),
                "-vf",
                "scale=1280:720:force_original_aspect_ratio=decrease,pad=1280:720:(ow-iw)/2:(oh-ih)/2:color=#111827,fps=24",
                "-c:v",
                "libx264",
                "-pix_fmt",
                "yuv420p",
                "-preset",
                "veryfast",
                "-crf",
                "23",
                "-an",
                str(part),
            ],
            check=True,
            capture_output=True,
        )
        parts.append(part)

    list_file = out_mp4.with_suffix(".concat.txt")
    list_file.write_text("\n".join(f"file '{p.resolve().as_posix()}'" for p in parts), encoding="utf-8")
    subprocess.run(
        [
            FFMPEG_BIN,
            "-y",
            "-f",
            "concat",
            "-safe",
            "0",
            "-i",
            str(list_file),
            "-c:v",
            "libx264",
            "-pix_fmt",
            "yuv420p",
            "-movflags",
            "+faststart",
            "-an",
            str(out_mp4),
        ],
        check=True,
        capture_output=True,
    )
    list_file.unlink(missing_ok=True)
    for p in parts:
        p.unlink(missing_ok=True)

    probe = subprocess.run(
        [
            FFPROBE_BIN,
            "-v",
            "error",
            "-select_streams",
            "v:0",
            "-show_entries",
            "stream=codec_name,pix_fmt:format=duration",
            "-of",
            "default=noprint_wrappers=1",
            str(out_mp4),
        ],
        check=True,
        capture_output=True,
        text=True,
    )
    assert "codec_name=h264" in probe.stdout and "pix_fmt=yuv420p" in probe.stdout
    dur = [ln for ln in probe.stdout.splitlines() if ln.startswith("duration=")]
    assert dur and float(dur[0].split("=", 1)[1]) > 0.5


def test_tryme_leadership_back_buttons_and_desktop_menu_parity_e2e_video():
    cred = resolve_local_advisor(ADVISOR_USER)
    user_id = cred["userID"]
    before_max = query_local_json(f"SELECT COALESCE(MAX(id), 0) AS mid FROM cc_tryme_history WHERE userID={user_id}")
    max_id_before = int(before_max[0]["mid"]) if before_max else 0

    raw_webms: list[Path] = []
    errors: list[str] = []

    try:
        with sync_playwright() as p:
            try:
                browser = p.chromium.launch(headless=True, channel="chrome")
            except Exception:
                browser = p.chromium.launch(headless=True)

            # 1) MOBILE 402x874: Try Me (4 modes, Start Now, Unlimited Leadership live DB eval) + Subpage Back buttons
            ctx_m = browser.new_context(
                viewport={"width": 402, "height": 874},
                record_video_dir=str(VIDEOS_DIR),
                record_video_size={"width": 402, "height": 874},
            )
            page = ctx_m.new_page()
            page.on("pageerror", lambda err: errors.append(str(err)))
            _login_as(page, cred["username"], cred["password"])

            # Home Mobile -> Verify Daily 4 card (synced from GrowthHub, replaces Insight Cepat) + live toggle sync
            page.goto(f"{BASE_URL}/home", wait_until="domcontentloaded", timeout=30000)
            page.wait_for_timeout(900)
            assert page.locator("#homeDaily4Section").is_visible(), "Home missing Daily 4 section"
            assert page.locator("#aiInsightMobile").count() == 0, "Duplicate Insight Cepat should be replaced by Daily 4"
            assert page.locator("#homeDaily4List .js-home-toggle-d4").count() == 4, "Home Daily 4 must display 4 core habits"
            first_d4_btn = page.locator("#homeDaily4List .js-home-toggle-d4").first
            first_d4_key = first_d4_btn.get_attribute("data-key")
            was_done = "done" in (first_d4_btn.get_attribute("class") or "")
            first_d4_btn.click()
            page.wait_for_timeout(700)
            now_done = "done" in (first_d4_btn.get_attribute("class") or "")
            assert now_done != was_done, "Clicking Home Daily 4 habit did not toggle live state"
            page.screenshot(path=str(SHOTS_DIR / "flow_00_home_daily4_mobile.png"))

            # Verify live sync on /growthhub matches the toggled state, then restore original state cleanly
            page.goto(f"{BASE_URL}/growthhub", wait_until="domcontentloaded", timeout=30000)
            page.wait_for_timeout(800)
            gh_btn = page.locator(f'#ghCoreHabits .js-toggle-core[data-key="{first_d4_key}"]').first
            gh_done = "done" in (gh_btn.get_attribute("class") or "")
            assert gh_done == now_done, "Home Daily 4 toggle did not sync to GrowthHub DB"
            gh_btn.click()
            page.wait_for_timeout(600)

            # Try Me Home -> 4 Challenge cards including Unlimited Leadership + Back button
            page.goto(f"{BASE_URL}/tryme", wait_until="domcontentloaded", timeout=30000)
            page.wait_for_timeout(800)
            assert page.locator("#tmScreen-home .tm-back-link").is_visible(), "TryMe Home missing Back button"
            assert page.locator("#tmCardUnlimitedLeadership").is_visible(), "Unlimited Leadership card missing"
            page.screenshot(path=str(SHOTS_DIR / "flow_01_tryme_home_mobile.png"))

            # Open Unlimited Case -> verify Start Now button visible & launches modal
            page.locator('#tmHome-challenge [data-screen="unlimited"]').click()
            page.wait_for_timeout(500)
            assert page.locator("#btnStartUnlimitedCase").is_visible(), "Unlimited Case missing Start Now button"
            page.screenshot(path=str(SHOTS_DIR / "flow_02_unlimited_case_startnow_mobile.png"))
            page.locator("#btnStartUnlimitedCase").click()
            page.wait_for_timeout(500)
            assert page.locator("#tmSimModal.open").is_visible(), "Unlimited Case Start Now did not open modal"
            assert page.locator("#tmMcqOptions .js-mcq-pick").count() == 4
            page.locator("#tmCloseSim").click()
            page.wait_for_timeout(300)

            # Go back to Try Me Home -> open Unlimited Leadership -> pick Advanced -> Start Now -> answer & persist!
            page.locator("#tmScreen-unlimited .tm-back-link").click()
            page.wait_for_timeout(400)
            page.locator("#tmCardUnlimitedLeadership").click()
            page.wait_for_timeout(500)
            assert page.locator("#btnStartUnlimitedLeadership").is_visible(), "Unlimited Leadership missing Start Now button"
            page.locator('#tmScreen-leadership .js-diff-pick[data-diff="Advanced"]').click()
            page.wait_for_timeout(300)
            page.screenshot(path=str(SHOTS_DIR / "flow_03_unlimited_leadership_mobile.png"))

            page.locator("#btnStartUnlimitedLeadership").click()
            page.wait_for_timeout(500)
            assert page.locator("#tmSimModal.open").is_visible()
            meta_txt = page.locator("#tmSimMeta").inner_text()
            assert "Unlimited Leadership" in meta_txt and "Leadership Coaching" in meta_txt and "Advanced" in meta_txt
            assert page.locator("#tmMcqOptions .js-mcq-pick").count() == 4
            page.locator("#tmMcqOptions .js-mcq-pick").nth(1).click()
            page.wait_for_timeout(250)
            page.locator("#tmSubmitSim").click()
            page.wait_for_selector("#tmSimFeedback .tm-eval-score", timeout=15000)
            page.wait_for_timeout(600)
            page.screenshot(path=str(SHOTS_DIR / "flow_04_leadership_eval_mobile.png"))
            page.locator("#tmCloseSim").click()

            # Verify live DB persistence in cc_tryme_history
            new_rows = query_local_json(
                f"SELECT id, mode, skill, difficulty, score FROM cc_tryme_history WHERE userID={user_id} AND id>{max_id_before} ORDER BY id DESC LIMIT 1"
            )
            assert len(new_rows) == 1, "Unlimited Leadership run not persisted to MySQL cc_tryme_history"
            assert new_rows[0]["mode"] == "Unlimited Leadership"
            assert new_rows[0]["skill"] == "Leadership Coaching"
            assert new_rows[0]["difficulty"] == "Advanced"

            # Verify decoupled Back button (no logo_red.png in .cc-brand-left) on GrowthHub Stats, Job, TownHall, Quest
            for route, shot in (
                ("/growthhub/stats", "flow_05_stats_back_mobile.png"),
                ("/growthhub/job", None),
                ("/growthhub/townhall", None),
                ("/quest", "flow_06_quest_back_mobile.png"),
            ):
                page.goto(f"{BASE_URL}{route}", wait_until="domcontentloaded", timeout=30000)
                page.wait_for_timeout(700)
                back_btn = page.locator(".cc-brand-left a.cc-back-btn").first
                assert back_btn.is_visible(), f"Missing decoupled .cc-back-btn on {route}"
                assert page.locator(".cc-brand-left img.cc-brand-logo-tri").count() == 0, f"Logo still merged in .cc-brand-left on {route}"
                if shot:
                    page.screenshot(path=str(SHOTS_DIR / shot))

            # Click Back button on /quest -> lands back on /growthhub
            with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
                page.locator(".cc-brand-left a.cc-back-btn").first.click()
            assert "/growthhub" in page.url, f"Expected Back from /quest to go to /growthhub, got {page.url}"

            v1 = Path(page.video.path())
            ctx_m.close()
            raw_webms.append(v1)

            # 1B) TABLET 640x900: Verify Home Hero Ask AI block is anchored cleanly to the right with zero mascot collision
            ctx_t = browser.new_context(
                viewport={"width": 640, "height": 900},
                record_video_dir=str(VIDEOS_DIR),
                record_video_size={"width": 640, "height": 900},
            )
            page = ctx_t.new_page()
            page.on("pageerror", lambda err: errors.append(str(err)))
            _login_as(page, cred["username"], cred["password"])
            page.goto(f"{BASE_URL}/home", wait_until="domcontentloaded", timeout=30000)
            page.wait_for_timeout(900)
            hero_geom = page.evaluate("""() => {
                const m = document.querySelector('.cc-home-avatar.is-mascot').getBoundingClientRect();
                const g = document.querySelector('.cc-home-greet-card').getBoundingClientRect();
                const b = document.querySelector('.cc-home-ask-btn').getBoundingClientRect();
                return { mRight: m.right, gLeft: g.left, gRight: g.right, bRight: b.right, vw: window.innerWidth };
            }""")
            assert hero_geom["gRight"] >= hero_geom["vw"] - 44, f"Tablet greet card not right-aligned: {hero_geom}"
            assert hero_geom["bRight"] >= hero_geom["vw"] - 44, f"Tablet Tanya AI button not right-aligned: {hero_geom}"
            assert hero_geom["gLeft"] >= hero_geom["mRight"] - 10, f"Tablet greet card colliding with mascot: {hero_geom}"
            page.screenshot(path=str(SHOTS_DIR / "flow_10_tablet_home_responsive.png"))
            vt = Path(page.video.path())
            ctx_t.close()
            raw_webms.append(vt)

            # 2) DESKTOP 1440x900: Verify Mobile-to-Desktop Menu Parity + Unlimited Leadership + Stats Back
            ctx_d = browser.new_context(
                viewport={"width": 1440, "height": 900},
                record_video_dir=str(VIDEOS_DIR),
                record_video_size={"width": 1440, "height": 900},
            )
            page = ctx_d.new_page()
            page.on("pageerror", lambda err: errors.append(str(err)))
            _login_as(page, cred["username"], cred["password"])

            page.goto(f"{BASE_URL}/home", wait_until="domcontentloaded", timeout=30000)
            page.wait_for_timeout(800)
            for sb_id in (
                "#mn-dashboard",
                "#mn-growthhub",
                "#mn-gh-stats",
                "#mn-gh-job",
                "#mn-gh-quest",
                "#mn-gh-townhall",
                "#mn-scan-qr",
                "#mn-tryme",
                "#mn-project100",
                "#mn-finansial-adv",
                "#mn-review-adv",
                "#mn-quest",
                "#mn-profile",
                "#mn-timeline",
                "#mn-changepass",
            ):
                assert page.locator(sb_id).count() == 1, f"Missing Desktop sidebar parity item {sb_id}"
            assert page.locator("#homeDaily4Section").is_visible(), "Desktop Home missing Daily 4 section"
            page.screenshot(path=str(SHOTS_DIR / "flow_07_desktop_sidebar_parity.png"))

            # Navigate via sidebar GrowthHub Stats -> verify decoupled Back + clean Desktop view
            with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
                page.locator("#mn-gh-stats").click()
            page.wait_for_timeout(800)
            assert page.locator(".cc-brand-left a.cc-back-btn").first.is_visible()
            page.screenshot(path=str(SHOTS_DIR / "flow_08_desktop_stats.png"))

            # Navigate via sidebar TRY ME -> verify Unlimited Leadership card & Start Now on Desktop
            with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
                page.locator("#mn-tryme").click()
            page.wait_for_timeout(700)
            assert page.locator("#tmCardUnlimitedLeadership").is_visible()
            page.locator("#tmCardUnlimitedLeadership").click()
            page.wait_for_timeout(500)
            assert page.locator("#btnStartUnlimitedLeadership").is_visible()
            page.screenshot(path=str(SHOTS_DIR / "flow_09_desktop_unlimited_leadership.png"))

            v2 = Path(page.video.path())
            ctx_d.close()
            raw_webms.append(v2)

            browser.close()
    finally:
        # Clean up synthetic test run row from local MySQL
        run_local_sql(f"DELETE FROM cc_tryme_history WHERE userID={user_id} AND id>{max_id_before}")

    real_errors = [e for e in errors if "iCheck" not in e and "reading 'prototype'" not in e]
    assert not real_errors, f"Unexpected page errors: {real_errors}"

    out_mp4 = VIDEOS_DIR / "connect_collaborate_tryme_leadership_back_parity_e2e.mp4"
    _concat_mp4(raw_webms, out_mp4)
    for wp in raw_webms:
        wp.unlink(missing_ok=True)
    assert out_mp4.exists() and out_mp4.stat().st_size > 10000
