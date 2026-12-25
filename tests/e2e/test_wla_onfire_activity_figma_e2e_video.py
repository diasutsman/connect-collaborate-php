import os
import shutil
import subprocess
from pathlib import Path
from playwright.sync_api import sync_playwright

BASE = "http://127.0.0.1/connect-collaborate"
ROOT = Path(__file__).resolve().parents[2]
PHP_BIN = r"D:\xampp\php\php.exe"
FFMPEG_DIR = r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin"
FFMPEG = os.path.join(FFMPEG_DIR, "ffmpeg.exe")
FFPROBE = os.path.join(FFMPEG_DIR, "ffprobe.exe")

SHOT_DIR = ROOT / "tests" / "artifacts" / "screenshots" / "wla_onfire_figma_e2e"
VIDEO_DIR = ROOT / "tests" / "artifacts" / "videos"
RAW_DIR = VIDEO_DIR / "raw_wla_onfire_e2e"


def _cleanup_e2e_assessment_rows():
    php = r"""
    $c = new mysqli('localhost', 'root', '', 'advisor_portal_db');
    $c->query("DELETE FROM assessment WHERE email = 'e2e.wla.figma@example.com'");
    $c->query("DELETE FROM hist_log WHERE userID = 3272 AND actions = 'Work Life Assessment' AND dataText LIKE '%e2e.wla.figma@example.com%'");
    $c->query("DELETE FROM notification WHERE notifTitle LIKE '%Demo Video Advisor telah mengisi work life assessment%'");
    """
    subprocess.run([PHP_BIN, "-r", php], check=True)


def _assert_clean_page(page, console_errors, page_errors, bad_http, label):
    ovf = page.evaluate("() => document.documentElement.scrollWidth - window.innerWidth")
    assert ovf <= 1, f"[{label}] Horizontal overflow detected: {ovf}px"
    tri = page.evaluate("() => Array.from(document.querySelectorAll('img')).filter(i => (i.src||'').includes('logo_triangle_red')).length")
    assert tri == 0, f"[{label}] Forbidden triangle logo rendered"
    broken = page.evaluate(
        "() => Array.from(document.querySelectorAll('img')).filter(i => i.offsetParent !== null && i.complete && i.naturalWidth === 0).map(i => i.src)"
    )
    assert not broken, f"[{label}] Broken visible images: {broken}"
    assert not console_errors, f"[{label}] Console errors: {console_errors}"
    assert not page_errors, f"[{label}] Page errors: {page_errors}"
    assert not bad_http, f"[{label}] Unexpected HTTP errors: {bad_http}"


def test_wla_onfire_activity_and_legacy_figma_e2e_with_mp4_video():
    SHOT_DIR.mkdir(parents=True, exist_ok=True)
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    if RAW_DIR.exists():
        shutil.rmtree(RAW_DIR)
    RAW_DIR.mkdir(parents=True, exist_ok=True)

    _cleanup_e2e_assessment_rows()
    console_errors = []
    page_errors = []
    bad_http = []

    try:
        with sync_playwright() as p:
            try:
                browser = p.chromium.launch(headless=True, channel="msedge")
            except Exception:
                browser = p.chromium.launch(headless=True)

            # ==================== 1. MOBILE FLOW (402x874) WITH VIDEO ====================
            ctx = browser.new_context(
                viewport={"width": 402, "height": 874},
                is_mobile=True,
                has_touch=True,
                record_video_dir=str(RAW_DIR),
                record_video_size={"width": 402, "height": 874},
            )
            page = ctx.new_page()
            page.on("console", lambda m: console_errors.append(m.text) if m.type == "error" else None)
            page.on(
                "pageerror",
                lambda e: page_errors.append(str(e))
                if not any(k in str(e) for k in ("iCheck is not a function", "reading 'prototype'"))
                else None,
            )
            page.on(
                "response",
                lambda r: bad_http.append(f"{r.status} {r.url}")
                if r.status >= 400 and "favicon" not in r.url and "connect-ai/insights" not in r.url
                else None,
            )

            # Login as demo_video
            page.goto(f"{BASE}/login/advisor", wait_until="networkidle")
            page.fill("input[name='username']", "demo_video")
            page.fill("input[name='password']", "Demo1234!")
            page.click("button[type='submit'], input[type='submit']")
            page.wait_for_url("**/Home**", timeout=15000)
            page.wait_for_timeout(800)

            # Check Beranda: Both ON FIRE and COMA active (zero Soon badges)
            onfire_link = page.locator("#mobile-mn-onfire")
            assert onfire_link.is_visible()
            assert "onfire" in (onfire_link.get_attribute("href") or "").lower()
            assert onfire_link.locator(".cc-home-soon-badge").count() == 0
            coma_link = page.locator("#mobile-mn-coma")
            assert coma_link.is_visible()
            assert "coma" in (coma_link.get_attribute("href") or "").lower()
            assert coma_link.locator(".cc-home-soon-badge").count() == 0
            page.screenshot(path=str(SHOT_DIR / "00_beranda_onfire_active.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "Beranda")

            # Click COMA -> verify 12 real DB award cards, category detail modal, Tentang COMA modal, and period switching
            coma_link.click()
            page.wait_for_url("**/coma**", timeout=15000)
            page.wait_for_timeout(800)
            assert page.locator(".js-coma-card").count() == 12
            assert "Gina S" not in page.inner_text("#comaGrid")
            page.screenshot(path=str(SHOT_DIR / "00b_coma_mobile.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "COMA Mobile")

            # Open category modal (Top Producer)
            page.click('.js-coma-card[data-category="top_producer"]')
            page.wait_for_selector("#comaDetailModal.is-open", timeout=5000)
            page.wait_for_timeout(450)
            assert "Lina Lestari" in page.inner_text("#comaModalList")
            page.screenshot(path=str(SHOT_DIR / "00c_coma_detail_modal_mobile.png"))
            page.click("#comaDetailModal .js-coma-modal-close")
            page.wait_for_timeout(300)

            # Scroll down to Tentang COMA and open Tentang modal
            page.locator("#comaAboutBtn").scroll_into_view_if_needed()
            page.wait_for_timeout(400)
            page.screenshot(path=str(SHOT_DIR / "00d_coma_bottom_mobile.png"))
            page.click("#comaAboutBtn")
            page.wait_for_selector("#comaAboutModal.is-open", timeout=5000)
            page.wait_for_timeout(400)
            page.click("#comaAboutModal .js-coma-modal-close")
            page.wait_for_timeout(300)

            # Switch COMA period to 2026-10 via select
            page.select_option("#comaPeriodSelect", "2026-10")
            page.wait_for_url("**month=2026-10**", timeout=15000)
            page.wait_for_timeout(600)
            assert "Okt 2026" in page.inner_text("#comaDateLabel")
            _assert_clean_page(page, console_errors, page_errors, bad_http, "COMA Oct 2026")

            # Return to Beranda -> Click ON FIRE
            page.goto(f"{BASE}/home", wait_until="networkidle")
            page.wait_for_timeout(500)
            page.locator("#mobile-mn-onfire").click()
            page.wait_for_url("**/onfire**", timeout=15000)
            page.wait_for_timeout(900)
            assert page.locator(".cc-of-achieved-badge").count() > 0
            assert page.locator(".cc-of-bar-track").count() > 0
            page.screenshot(path=str(SHOT_DIR / "01_onfire_mobile.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "ON FIRE Mobile")
            page.mouse.wheel(0, 420)
            page.wait_for_timeout(600)
            page.screenshot(path=str(SHOT_DIR / "01b_onfire_scrolled_mobile.png"))

            # Switch ON FIRE period to 30 Sep 2025 (period_id=12)
            page.select_option("#onfirePeriodSelect", "12")
            page.wait_for_url("**period_id=12**", timeout=15000)
            page.wait_for_timeout(700)
            assert "30 Sep 2025" in page.inner_text("#onfireDateLabel")
            _assert_clean_page(page, console_errors, page_errors, bad_http, "ON FIRE Period 12")

            # Check GrowthHub Statistics -> Activity Summary titles (Say Hi, re-Connect, Learning, Open Market)
            page.goto(f"{BASE}/growthhub/stats?tab=overview", wait_until="networkidle")
            page.wait_for_timeout(800)
            stats_text = page.inner_text("#stPanel-overview")
            assert "Say Hi" in stats_text
            assert "re-Connect" in stats_text
            assert "Learning" in stats_text
            assert "Open Market" in stats_text
            assert "Conversation" not in stats_text
            assert "AI Reflection" not in stats_text
            page.screenshot(path=str(SHOT_DIR / "02_stats_activity_titles_mobile.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "GrowthHub Stats Overview")

            # Check Detail & History tabs too
            page.click("button.js-st-tab[data-tab='detail']")
            page.wait_for_timeout(500)
            detail_text = page.inner_text("#stPanel-detail")
            assert "re-Connect" in detail_text and "Open Market" in detail_text
            page.click("button.js-st-tab[data-tab='history']")
            page.wait_for_timeout(500)
            hist_text = page.inner_text("#stPanel-history")
            assert "re-Connect" in hist_text and "Open Market" in hist_text

            # ==================== WORK LIFE ASSESSMENT FULL 20-SCREEN JOURNEY ====================
            page.goto(f"{BASE}/assessment", wait_until="networkidle")
            page.wait_for_timeout(900)
            page.screenshot(path=str(SHOT_DIR / "03_wla_splash_mobile.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "WLA Splash")

            page.click("#btnWlaStart")
            page.wait_for_timeout(500)

            slider_values = [8, 6, 7, 6, 9, 8, 7, 9, 3]
            for idx, val in enumerate(slider_values, start=1):
                rng = page.locator(f"#wlaRange_point{idx}")
                rng.evaluate(f"el => {{ el.value = '{val}'; el.dispatchEvent(new Event('input', {{bubbles:true}})); }}")
                page.wait_for_timeout(220)
                assert page.inner_text(f"#wlaVal_point{idx}").strip() == str(val)
                if idx == 1:
                    page.screenshot(path=str(SHOT_DIR / "04_wla_slider_q1_mobile.png"))
                elif idx == 7:
                    page.screenshot(path=str(SHOT_DIR / "05_wla_slider_q7_mobile.png"))
                page.click(f"#wlaStep{idx} .js-wla-next")
                page.wait_for_timeout(200)

            reflections = {
                10: ("jobdesc", "Lingkungan kerja kolaboratif dan berdampak langsung ke nasabah."),
                11: ("jobsats", "Pendapatan lebih terukur dan jenjang karir lebih jelas."),
                12: ("jobneg", "Potensi diri terasa stagnan dan target keuangan keluarga tertunda."),
                13: ("jobpros", "Fleksibilitas waktu untuk keluarga dengan income bertumbuh."),
                14: ("jobhope", "Belum menemukan sistem mentoring bisnis yang terstruktur."),
            }
            for step_num, (fid, answer) in reflections.items():
                page.fill(f"#{fid}", answer)
                page.wait_for_timeout(220)
                if step_num == 10:
                    page.screenshot(path=str(SHOT_DIR / "06_wla_reflection_q10_mobile.png"))
                page.click(f"#wlaStep{step_num} .js-wla-next")
                page.wait_for_timeout(200)

            # Screen 15: Data Diri
            page.fill("#fullname", "David Pratama E2E")
            page.click(".js-wla-marriage[data-value='Married']")
            page.evaluate("() => { const d = document.getElementById('datebirth'); d.value = '1992-11-19'; d.dispatchEvent(new Event('change', {bubbles:true})); }")
            page.fill("#jobnow", "Financial Consultant")
            page.fill("#joblength", "3 tahun")
            page.fill("#phonenum", "081234567890")
            page.fill("#email", "e2e.wla.figma@example.com")
            page.wait_for_timeout(500)
            page.screenshot(path=str(SHOT_DIR / "07_wla_datadiri_mobile.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "WLA Data Diri")

            # Submit -> WLA 16..19 Result Journey
            page.click("#btnSubmit")
            page.wait_for_url("**/Assessment/success?id=**", timeout=15000)
            page.wait_for_timeout(900)

            # WLA 16: Real computed score
            score_txt = page.inner_text("#wlaOverallScore").strip()
            assert score_txt.isdigit() and 70 <= int(score_txt) <= 80, f"Unexpected computed score: {score_txt}"
            page.screenshot(path=str(SHOT_DIR / "08_wla_result_score_mobile.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "WLA 16 Result Score")

            # Reload persistence check
            page.reload(wait_until="networkidle")
            page.wait_for_timeout(500)
            assert page.inner_text("#wlaOverallScore").strip() == score_txt

            # WLA 17: 7-Axis Radar
            page.click("#wlaResStep16 .cc-wla-btn-next")
            page.wait_for_timeout(700)
            assert page.locator("#wlaRadarSvg polygon").count() == 6  # 5 rings + 1 data polygon
            page.screenshot(path=str(SHOT_DIR / "09_wla_result_radar_mobile.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "WLA 17 Radar")

            # WLA 18: Rangkuman Diskusi (real submitted answers)
            page.click("#wlaResStep17 .cc-wla-btn-next")
            page.wait_for_timeout(700)
            disc_txt = page.inner_text("#wlaResStep18")
            assert "Lingkungan kerja kolaboratif" in disc_txt
            assert "sistem mentoring bisnis" in disc_txt
            page.screenshot(path=str(SHOT_DIR / "10_wla_result_summary_mobile.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "WLA 18 Rangkuman")

            # WLA 19: Next Step
            page.click("#wlaResStep18 .cc-wla-btn-next")
            page.wait_for_timeout(800)
            assert page.locator("#btnWlaExploreBusiness").is_visible()
            page.screenshot(path=str(SHOT_DIR / "11_wla_result_nextstep_mobile.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "WLA 19 Next Step")

            # ==================== POLISHED LEGACY VIEWS CHECK ====================
            page.goto(f"{BASE}/productivity/success", wait_until="networkidle")
            page.wait_for_timeout(500)
            page.screenshot(path=str(SHOT_DIR / "12_success_figma_mobile.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "Figma Success Card")

            page.goto(f"{BASE}/daftar", wait_until="networkidle")
            page.wait_for_timeout(500)
            page.screenshot(path=str(SHOT_DIR / "13_daftar_polished_mobile.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "Daftar Mobile")

            page.goto(f"{BASE}/klaim", wait_until="networkidle")
            page.wait_for_timeout(500)
            page.screenshot(path=str(SHOT_DIR / "14_klaim_polished_mobile.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "Klaim Mobile")

            page.goto(f"{BASE}/productivity/market_research", wait_until="networkidle")
            page.wait_for_timeout(500)
            page.screenshot(path=str(SHOT_DIR / "15_market_research_polished_mobile.png"))
            _assert_clean_page(page, console_errors, page_errors, bad_http, "Market Research Mobile")

            webm_path = page.video.path()
            ctx.close()

            # ==================== 2. DESKTOP FLUID CHECK (1440x900) ====================
            dctx = browser.new_context(viewport={"width": 1440, "height": 900})
            dpage = dctx.new_page()
            dpage.goto(f"{BASE}/login/advisor", wait_until="networkidle")
            dpage.fill("input[name='username']", "demo_video")
            dpage.fill("input[name='password']", "Demo1234!")
            dpage.click("button[type='submit'], input[type='submit']")
            dpage.wait_for_url("**/Home**", timeout=15000)

            dpage.goto(f"{BASE}/assessment", wait_until="networkidle")
            dpage.wait_for_timeout(500)
            dpage.screenshot(path=str(SHOT_DIR / "16_wla_desktop.png"))
            _assert_clean_page(dpage, console_errors, page_errors, bad_http, "WLA Desktop")

            dpage.goto(f"{BASE}/onfire", wait_until="networkidle")
            dpage.wait_for_timeout(600)
            dpage.screenshot(path=str(SHOT_DIR / "17_onfire_desktop.png"))
            _assert_clean_page(dpage, console_errors, page_errors, bad_http, "ON FIRE Desktop")

            dpage.goto(f"{BASE}/coma", wait_until="networkidle")
            dpage.wait_for_timeout(600)
            assert dpage.locator(".js-coma-card").count() == 12
            dpage.screenshot(path=str(SHOT_DIR / "18_coma_desktop.png"))
            _assert_clean_page(dpage, console_errors, page_errors, bad_http, "COMA Desktop")
            dctx.close()
            browser.close()

        # Transcode .webm -> universal H.264 .mp4 (+faststart) & verify duration > 0
        final_webm = VIDEO_DIR / "connect_collaborate_wla_onfire_figma_e2e.webm"
        final_mp4 = VIDEO_DIR / "connect_collaborate_wla_onfire_figma_e2e.mp4"
        shutil.copy2(webm_path, final_webm)
        subprocess.run(
            [
                FFMPEG, "-y", "-i", str(final_webm),
                "-c:v", "libx264", "-preset", "fast", "-crf", "23",
                "-pix_fmt", "yuv420p", "-movflags", "+faststart",
                "-vf", "scale=trunc(iw/2)*2:trunc(ih/2)*2",
                str(final_mp4),
            ],
            check=True,
            capture_output=True,
        )
        assert final_mp4.exists() and final_mp4.stat().st_size > 20_000
        dur = subprocess.check_output(
            [FFPROBE, "-v", "error", "-show_entries", "format=duration", "-of", "default=noprint_wrappers=1:nokey=1", str(final_mp4)],
            text=True,
        ).strip()
        assert float(dur) > 5.0, f"Video duration too short: {dur}s"
        print(f"E2E MP4 verified: {final_mp4} ({final_mp4.stat().st_size:,} bytes, {float(dur):.2f}s)")
    finally:
        _cleanup_e2e_assessment_rows()
