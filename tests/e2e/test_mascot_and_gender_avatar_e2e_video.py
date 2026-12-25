"""Layer 3 Headless E2E + H.264 Video Test:
Verifies Connect AI Mascot on Home (Advisor) and Gender-Switched Transparent Avatars
(Male vs Female from real local DB user_web.Sex) on GrowthHub across Mobile (402x874)
and Desktop (1440x900), recording an H.264 .mp4 proof video and PNG checkpoints.
"""
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, query_local_json, resolve_local_advisor

ARTIFACTS_DIR = Path(__file__).resolve().parents[1] / "artifacts"
SHOTS_DIR = ARTIFACTS_DIR / "screenshots"
VIDEOS_DIR = ARTIFACTS_DIR / "videos"
SHOTS_DIR.mkdir(parents=True, exist_ok=True)
VIDEOS_DIR.mkdir(parents=True, exist_ok=True)

FFMPEG_BIN = shutil.which("ffmpeg") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffmpeg.exe"
FFPROBE_BIN = shutil.which("ffprobe") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffprobe.exe"

def _pick_advisor_by_sex(sex: str) -> dict:
    rows = query_local_json(
        f"SELECT username FROM user_web WHERE Position='Advisor' AND active=1 AND UPPER(TRIM(COALESCE(Sex,'')))='{sex}' "
        "AND password IS NOT NULL AND password <> '' ORDER BY userID ASC LIMIT 5"
    )
    for r in rows:
        try:
            return resolve_local_advisor(r["username"])
        except Exception:
            continue
    raise AssertionError(f"No active Advisor with Sex={sex} and decryptable password found in local DB")


def _login_as(page, username: str, password: str) -> None:
    page.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded", timeout=30000)
    page.locator('input[name="username"]').fill(username)
    page.locator('input[name="password"]').fill(password)
    with page.expect_navigation(wait_until="domcontentloaded", timeout=30000):
        page.locator('button[type="submit"], input[type="submit"]').first.click()
    page.wait_for_timeout(800)


def _assert_img_loaded(page, selector: str, expected_substring: str) -> dict:
    info = page.evaluate(
        """(sel) => {
            const el = document.querySelector(sel);
            if (!el) return { found: false };
            const r = el.getBoundingClientRect();
            return {
                found: true,
                src: el.getAttribute('src') || '',
                complete: !!el.complete,
                naturalWidth: el.naturalWidth || 0,
                naturalHeight: el.naturalHeight || 0,
                width: Math.round(r.width),
                height: Math.round(r.height),
                overflowX: document.documentElement.scrollWidth - window.innerWidth,
            };
        }""",
        selector,
    )
    assert info.get("found"), f"Element {selector} not found on {page.url}"
    assert expected_substring in info["src"], f"Expected {expected_substring} in {info['src']} on {page.url}"
    assert info["complete"] and info["naturalWidth"] > 0, f"Image failed to load: {info}"
    assert info["width"] > 40 and info["height"] > 40, f"Image rendered too small: {info}"
    assert info["overflowX"] <= 2, f"Horizontal overflow detected on {page.url}: {info['overflowX']}px"
    return info


def _concat_and_transcode_mp4(webm_paths: list[Path], out_mp4: Path) -> None:
    ffmpeg = FFMPEG_BIN
    ffprobe = FFPROBE_BIN
    assert Path(ffmpeg).exists() and Path(ffprobe).exists(), "ffmpeg/ffprobe must be available for mandatory H.264 .mp4 proof"

    list_file = out_mp4.with_suffix(".concat.txt")
    # Re-encode each segment to uniform 1280x720 H.264 before concatenating so mixed mobile/desktop viewports join cleanly
    norm_parts = []
    for i, wp in enumerate(webm_paths):
        part_mp4 = out_mp4.with_name(f"_part_{i}_{out_mp4.name}")
        subprocess.run(
            [
                ffmpeg,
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
                str(part_mp4),
            ],
            check=True,
            capture_output=True,
        )
        norm_parts.append(part_mp4)

    list_file.write_text(
        "\n".join(f"file '{p.resolve().as_posix()}'" for p in norm_parts),
        encoding="utf-8",
    )
    subprocess.run(
        [
            ffmpeg,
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
    for p in norm_parts:
        p.unlink(missing_ok=True)

    probe = subprocess.run(
        [
            ffprobe,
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
    out_text = probe.stdout
    assert "codec_name=h264" in out_text, f"Expected h264 codec: {out_text}"
    assert "pix_fmt=yuv420p" in out_text, f"Expected yuv420p: {out_text}"
    dur_line = [ln for ln in out_text.splitlines() if ln.startswith("duration=")]
    assert dur_line and float(dur_line[0].split("=", 1)[1]) > 0.5, f"Invalid duration: {out_text}"


def test_home_mascot_and_growthhub_gender_avatars_e2e_video():
    male_cred = _pick_advisor_by_sex("M")
    female_cred = _pick_advisor_by_sex("F")
    raw_webms: list[Path] = []
    console_errors: list[str] = []

    with sync_playwright() as p:
        try:
            browser = p.chromium.launch(headless=True, channel="chrome")
        except Exception:
            browser = p.chromium.launch(headless=True)

        # 1) Mobile 402x874: Male Advisor (Home mascot + GrowthHub male avatar + Job male avatar)
        ctx_m_mob = browser.new_context(
            viewport={"width": 402, "height": 874},
            record_video_dir=str(VIDEOS_DIR),
            record_video_size={"width": 402, "height": 874},
        )
        page = ctx_m_mob.new_page()
        page.on("pageerror", lambda err: console_errors.append(f"pageerror: {err}"))
        _login_as(page, male_cred["username"], male_cred["password"])

        page.goto(f"{BASE_URL}/home", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1200)
        _assert_img_loaded(page, ".cc-home-avatar.is-mascot", "home_connect_ai_mascot.png")
        page.screenshot(path=str(SHOTS_DIR / "mascot_01_home_mobile.png"))

        page.goto(f"{BASE_URL}/growthhub", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1200)
        _assert_img_loaded(page, ".gh-hero-char", "growthhub_avatar_male.png")
        page.screenshot(path=str(SHOTS_DIR / "mascot_03_growthhub_male_mobile.png"))

        page.goto(f"{BASE_URL}/growthhub/job", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(900)
        _assert_img_loaded(page, ".job-hero-char", "growthhub_avatar_male.png")

        page.goto(f"{BASE_URL}/growthhub/stats", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1200)
        _assert_img_loaded(page, ".st-hero-char", "growthhub_avatar_male.png")
        st_flip_m = page.eval_on_selector(".st-hero-char", "el => getComputedStyle(el).transform")
        assert st_flip_m.startswith("matrix(-1"), f"Expected .st-hero-char to be horizontally flipped, got {st_flip_m}"
        page.screenshot(path=str(SHOTS_DIR / "mascot_07_stats_male_mobile.png"))

        page.goto(f"{BASE_URL}/tryme", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1200)
        _assert_img_loaded(page, ".tm-hero-cutout.is-mascot", "tryme_mascot_thinking.png")
        page.screenshot(path=str(SHOTS_DIR / "mascot_11_tryme_thinking_mobile.png"))

        v1 = Path(page.video.path())
        ctx_m_mob.close()
        raw_webms.append(v1)

        # 2) Mobile 402x874: Female Advisor (Home mascot + GrowthHub female avatar + Job female avatar)
        ctx_f_mob = browser.new_context(
            viewport={"width": 402, "height": 874},
            record_video_dir=str(VIDEOS_DIR),
            record_video_size={"width": 402, "height": 874},
        )
        page = ctx_f_mob.new_page()
        page.on("pageerror", lambda err: console_errors.append(f"pageerror: {err}"))
        _login_as(page, female_cred["username"], female_cred["password"])

        page.goto(f"{BASE_URL}/home", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1000)
        _assert_img_loaded(page, ".cc-home-avatar.is-mascot", "home_connect_ai_mascot.png")

        page.goto(f"{BASE_URL}/growthhub", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1200)
        _assert_img_loaded(page, ".gh-hero-char.is-female", "growthhub_avatar_female.png")
        page.screenshot(path=str(SHOTS_DIR / "mascot_05_growthhub_female_mobile.png"))

        page.goto(f"{BASE_URL}/growthhub/job", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(900)
        _assert_img_loaded(page, ".job-hero-char.is-female", "growthhub_avatar_female.png")

        page.goto(f"{BASE_URL}/growthhub/stats", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1200)
        _assert_img_loaded(page, ".st-hero-char.is-female", "growthhub_avatar_female.png")
        st_flip_f = page.eval_on_selector(".st-hero-char.is-female", "el => getComputedStyle(el).transform")
        assert st_flip_f.startswith("matrix(-1"), f"Expected .st-hero-char.is-female to be horizontally flipped, got {st_flip_f}"
        page.screenshot(path=str(SHOTS_DIR / "mascot_08_stats_female_mobile.png"))

        v2 = Path(page.video.path())
        ctx_f_mob.close()
        raw_webms.append(v2)

        # 3) Desktop 1440x900: Male Home + Male GrowthHub + Female GrowthHub
        ctx_desk_m = browser.new_context(
            viewport={"width": 1440, "height": 900},
            record_video_dir=str(VIDEOS_DIR),
            record_video_size={"width": 1440, "height": 900},
        )
        page = ctx_desk_m.new_page()
        page.on("pageerror", lambda err: console_errors.append(f"pageerror: {err}"))
        _login_as(page, male_cred["username"], male_cred["password"])

        page.goto(f"{BASE_URL}/home", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1200)
        _assert_img_loaded(page, ".cc-home-avatar.is-mascot", "home_connect_ai_mascot.png")
        page.screenshot(path=str(SHOTS_DIR / "mascot_02_home_desktop.png"))

        page.goto(f"{BASE_URL}/growthhub", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1200)
        _assert_img_loaded(page, ".gh-hero-char", "growthhub_avatar_male.png")
        page.screenshot(path=str(SHOTS_DIR / "mascot_04_growthhub_male_desktop.png"))

        page.goto(f"{BASE_URL}/growthhub/stats", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1200)
        _assert_img_loaded(page, ".st-hero-char", "growthhub_avatar_male.png")
        page.screenshot(path=str(SHOTS_DIR / "mascot_09_stats_male_desktop.png"))

        page.goto(f"{BASE_URL}/tryme", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1200)
        _assert_img_loaded(page, ".tm-hero-cutout.is-mascot", "tryme_mascot_thinking.png")
        page.screenshot(path=str(SHOTS_DIR / "mascot_12_tryme_thinking_desktop.png"))

        v3 = Path(page.video.path())
        ctx_desk_m.close()
        raw_webms.append(v3)

        ctx_desk_f = browser.new_context(
            viewport={"width": 1440, "height": 900},
            record_video_dir=str(VIDEOS_DIR),
            record_video_size={"width": 1440, "height": 900},
        )
        page = ctx_desk_f.new_page()
        page.on("pageerror", lambda err: console_errors.append(f"pageerror: {err}"))
        _login_as(page, female_cred["username"], female_cred["password"])

        page.goto(f"{BASE_URL}/growthhub", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1200)
        _assert_img_loaded(page, ".gh-hero-char.is-female", "growthhub_avatar_female.png")
        page.screenshot(path=str(SHOTS_DIR / "mascot_06_growthhub_female_desktop.png"))

        page.goto(f"{BASE_URL}/growthhub/stats", wait_until="domcontentloaded", timeout=30000)
        page.wait_for_timeout(1200)
        _assert_img_loaded(page, ".st-hero-char.is-female", "growthhub_avatar_female.png")
        page.screenshot(path=str(SHOTS_DIR / "mascot_10_stats_female_desktop.png"))

        v4 = Path(page.video.path())
        ctx_desk_f.close()
        raw_webms.append(v4)

        browser.close()

    real_errors = [
        e for e in console_errors
        if "iCheck" not in e and "reading 'prototype'" not in e
    ]
    assert not real_errors, f"Page JS errors detected: {real_errors}"
    out_mp4 = VIDEOS_DIR / "connect_collaborate_mascot_gender_avatar_e2e.mp4"
    _concat_and_transcode_mp4(raw_webms, out_mp4)
    for wp in raw_webms:
        wp.unlink(missing_ok=True)
    assert out_mp4.exists() and out_mp4.stat().st_size > 10000
