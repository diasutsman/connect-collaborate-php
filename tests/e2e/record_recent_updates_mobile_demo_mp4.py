"""Record ONE clean, vanilla mobile-resolution (402x874) H.264 MP4 demo video simulating
real brisk manual phone usage across all newly added / updated pages:
  1. Login Advisor (demo_video) -> Beranda (COMA & ON FIRE live)
  2. COMA (/coma) - 12 live award cards, detail modal, Tentang COMA, month switching
  3. ON FIRE (/onfire) - live achievers, progress bars, period switching
  4. GrowthHub Stats & World Boss - revised Activity titles (re-Connect & Open Market)
  5. Work Life Assessment (/assessment -> /assessment/success) - full 20-screen Figma flow

Vanilla phone simulation ONLY: subtle Android touch-tap circle, ZERO text overlays/HUD/captions.
Brisk randomized natural pacing: 320-580ms between quick taps, 550-980ms reading beats (max ~1s).
"""
import os
import random
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, PHP_BIN, REPO, resolve_local_advisor

ARTIFACTS_DIR = REPO / "tests" / "artifacts"
VIDEO_DIR = ARTIFACTS_DIR / "videos"
SHOT_DIR = ARTIFACTS_DIR / "screenshots" / "recent_updates_mobile_demo"
FFMPEG_BIN = (
    shutil.which("ffmpeg")
    or r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffmpeg.exe"
)
FFPROBE_BIN = (
    shutil.which("ffprobe")
    or r"C:\Users\Dias\AppData\Local\hermes\tools\ffmpeg-9.0.1-win32-x64\bin\ffprobe.exe"
)

# Subtle Android "Show taps" translucent touch circle ONLY (zero text, zero captions, zero mouse cursor)
TOUCH_DOT_JS = """
(() => {
  if (window.__ccTouchDotReady) return;
  window.__ccTouchDotReady = true;
  const init = () => {
    if (!document.head || document.getElementById('__cc_touch_style')) return;
    const st = document.createElement('style');
    st.id = '__cc_touch_style';
    st.textContent = `
      .__cc_tap_dot {
        position: fixed;
        width: 34px;
        height: 34px;
        margin-left: -17px;
        margin-top: -17px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.55);
        border: 2px solid rgba(17, 24, 39, 0.34);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.22);
        pointer-events: none;
        z-index: 2147483647;
        animation: __cc_tap_fade 0.42s ease-out forwards;
      }
      @keyframes __cc_tap_fade {
        0%   { transform: scale(0.65); opacity: 0.95; }
        55%  { transform: scale(1.05); opacity: 0.72; }
        100% { transform: scale(1.3);  opacity: 0; }
      }
    `;
    document.head.appendChild(st);
    const spawn = (x, y) => {
      if (!document.body) return;
      const d = document.createElement('div');
      d.className = '__cc_tap_dot';
      d.style.left = x + 'px';
      d.style.top = y + 'px';
      document.body.appendChild(d);
      setTimeout(() => d.remove(), 460);
    };
    window.addEventListener('pointerdown', (e) => spawn(e.clientX, e.clientY), { passive: true, capture: true });
    window.addEventListener('touchstart', (e) => {
      if (e.touches && e.touches[0]) spawn(e.touches[0].clientX, e.touches[0].clientY);
    }, { passive: true, capture: true });
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
"""

RNG = random.Random(20261223)


def beat_quick(page, lo=300, hi=520):
    page.wait_for_timeout(RNG.randint(lo, hi))


def beat_read(page, lo=550, hi=960):
    page.wait_for_timeout(RNG.randint(lo, hi))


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


def smooth_scroll(page, total_y: int, steps: int = 12, step_ms: int = 24):
    per = total_y / max(1, steps)
    for _ in range(steps):
        page.evaluate("(dy) => window.scrollBy(0, dy)", per)
        page.wait_for_timeout(step_ms)


def scroll_to_el(page, locator, pause_lo=260, pause_hi=440):
    loc = locator.first
    loc.wait_for(state="visible", timeout=15000)
    target_dy = loc.evaluate("""(el) => {
        const r = el.getBoundingClientRect();
        const desiredY = window.innerHeight * 0.45;
        return Math.round(r.top - desiredY);
    }""")
    if abs(target_dy) > 28:
        steps = max(8, min(18, abs(target_dy) // 32))
        smooth_scroll(page, target_dy, steps=steps, step_ms=22)
    beat_quick(page, pause_lo, pause_hi)
    return loc


def human_tap(page, locator, after_lo=450, after_hi=820):
    loc = scroll_to_el(page, locator, 240, 420)
    loc.tap()
    beat_quick(page, after_lo, after_hi)
    return loc


def human_type(page, locator, text: str):
    loc = scroll_to_el(page, locator, 180, 320)
    loc.tap()
    page.wait_for_timeout(RNG.randint(120, 220))
    loc.fill("")
    page.keyboard.type(text, delay=RNG.randint(16, 26))
    beat_quick(page, 220, 380)


def _cleanup_demo_wla():
    php = r"""
    $c = new mysqli('localhost', 'root', '', 'advisor_portal_db');
    $c->query("DELETE FROM assessment WHERE email = 'demo.wla.video@example.com'");
    $c->query("DELETE FROM hist_log WHERE userID = 3272 AND actions = 'Work Life Assessment' AND dataText LIKE '%demo.wla.video@example.com%'");
    $c->query("DELETE FROM notification WHERE notifTitle LIKE '%Demo Video Advisor telah mengisi work life assessment%'");
    """
    subprocess.run([PHP_BIN, "-r", php], check=True)


def main():
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    SHOT_DIR.mkdir(parents=True, exist_ok=True)
    tmp_vid = VIDEO_DIR / "recent_updates_mobile_tmp"
    if tmp_vid.exists():
        shutil.rmtree(tmp_vid)
    tmp_vid.mkdir(parents=True, exist_ok=True)

    adv = resolve_local_advisor("demo_video")
    _cleanup_demo_wla()

    try:
        with sync_playwright() as p:
            browser = _launch_headless(p)
            ctx = browser.new_context(
                viewport={"width": 402, "height": 874},
                is_mobile=True,
                has_touch=True,
                device_scale_factor=2,
                record_video_dir=str(tmp_vid),
                record_video_size={"width": 402, "height": 874},
            )
            ctx.add_init_script(TOUCH_DOT_JS)
            page = ctx.new_page()

            # 1. Login Advisor cleanly
            page.goto(f"{BASE_URL}/login/advisor", wait_until="networkidle")
            beat_quick(page, 400, 620)
            human_type(page, page.locator('input[name="username"]'), adv["username"])
            human_type(page, page.locator('input[name="password"]'), adv["password"])
            login_btn = scroll_to_el(page, page.locator('button[type="submit"], input[type="submit"]'), 220, 360)
            with page.expect_navigation(timeout=20000):
                login_btn.tap()
            page.wait_for_load_state("networkidle")
            beat_read(page, 620, 920)
            page.screenshot(path=str(SHOT_DIR / "01_beranda_live_menus.png"))

            # 2. COMA (/coma) - tap from Beranda
            coma_menu = scroll_to_el(page, page.locator("#mobile-mn-coma"), 260, 420)
            with page.expect_navigation(timeout=20000):
                coma_menu.tap()
            page.wait_for_load_state("networkidle")
            beat_read(page, 650, 950)
            page.screenshot(path=str(SHOT_DIR / "02_coma_top.png"))

            # Tap Top Leader card to inspect Top 3 podium detail
            human_tap(page, page.locator('.js-coma-card[data-category="top_leader"]'), 720, 980)
            page.wait_for_selector("#comaDetailModal.is-open", timeout=5000)
            page.screenshot(path=str(SHOT_DIR / "03_coma_detail_modal.png"))
            page.locator("#comaDetailModal .js-coma-modal-close").tap()
            beat_quick(page, 340, 520)

            # Smooth scroll down through 12 COMA cards -> tap Tentang COMA
            smooth_scroll(page, 520, steps=15, step_ms=22)
            beat_quick(page, 380, 560)
            human_tap(page, page.locator("#comaAboutBtn"), 720, 980)
            page.wait_for_selector("#comaAboutModal.is-open", timeout=5000)
            page.locator("#comaAboutModal .js-coma-modal-close").tap()
            beat_quick(page, 340, 520)

            # Scroll back up & switch COMA month via '<' chevron to Okt 2026
            smooth_scroll(page, -520, steps=14, step_ms=20)
            beat_quick(page, 300, 460)
            with page.expect_navigation(timeout=20000):
                page.locator("#comaPrevPeriod").tap()
            page.wait_for_load_state("networkidle")
            beat_read(page, 580, 880)
            with page.expect_navigation(timeout=20000):
                page.locator("#comaPrevPeriod").tap()
            page.wait_for_load_state("networkidle")
            beat_read(page, 620, 920)
            page.screenshot(path=str(SHOT_DIR / "04_coma_okt2026.png"))

            # Back to Beranda -> tap ON FIRE
            with page.expect_navigation(timeout=20000):
                page.locator(".cc-cm-hero-back").tap()
            page.wait_for_load_state("networkidle")
            beat_quick(page, 400, 620)

            # 3. ON FIRE (/onfire) - live achievers, scroll to progress bars, switch period
            onfire_menu = scroll_to_el(page, page.locator("#mobile-mn-onfire"), 240, 400)
            with page.expect_navigation(timeout=20000):
                onfire_menu.tap()
            page.wait_for_load_state("networkidle")
            beat_read(page, 650, 950)
            page.screenshot(path=str(SHOT_DIR / "05_onfire_top.png"))

            smooth_scroll(page, 560, steps=15, step_ms=22)
            beat_read(page, 580, 880)
            smooth_scroll(page, -560, steps=14, step_ms=20)
            beat_quick(page, 320, 480)

            # Switch ON FIRE period to 30 Sep 2025
            with page.expect_navigation(timeout=20000):
                page.select_option("#onfirePeriodSelect", "12")
            page.wait_for_load_state("networkidle")
            beat_read(page, 620, 920)

            # Back to Beranda
            with page.expect_navigation(timeout=20000):
                page.locator(".cc-of-hero-back").tap()
            page.wait_for_load_state("networkidle")
            beat_quick(page, 380, 560)

            # 4. Activity Summary revised titles (re-Connect & Open Market) on GrowthHub Stats + World Boss
            gh_menu = scroll_to_el(page, page.locator("#mobile-mn-growthhub"), 240, 380)
            with page.expect_navigation(timeout=20000):
                gh_menu.tap()
            page.wait_for_load_state("networkidle")
            beat_quick(page, 420, 650)

            stats_link = scroll_to_el(page, page.locator('.gh-subnav-item[href*="growthhub/stats"]'), 240, 380)
            with page.expect_navigation(timeout=20000):
                stats_link.tap()
            page.wait_for_load_state("networkidle")
            beat_read(page, 680, 960)
            page.screenshot(path=str(SHOT_DIR / "06_stats_reconnect_openmarket.png"))

            # Tap Detail tab & History tab
            human_tap(page, page.locator('button.js-st-tab[data-tab="detail"]'), 620, 920)
            human_tap(page, page.locator('button.js-st-tab[data-tab="history"]'), 620, 920)
            smooth_scroll(page, 260, steps=10, step_ms=22)
            beat_read(page, 550, 840)

            # Open World Boss (/quest) to show Damage Info titles -> return to Beranda
            page.goto(f"{BASE_URL}/quest", wait_until="networkidle")
            beat_quick(page, 420, 650)
            smooth_scroll(page, 440, steps=14, step_ms=22)
            beat_read(page, 600, 900)

            with page.expect_navigation(timeout=20000):
                page.locator('.cc-bottom-nav-wrap a[href*="/home"]').first.tap()
            page.wait_for_load_state("networkidle")
            beat_quick(page, 380, 560)

            # 5. Work Life Assessment (/assessment) - full 20-screen Figma flow
            wla_menu = scroll_to_el(page, page.locator("#mobile-mn-assessment"), 240, 400)
            with page.expect_navigation(timeout=20000):
                wla_menu.tap()
            page.wait_for_load_state("networkidle")
            beat_read(page, 680, 960)
            page.screenshot(path=str(SHOT_DIR / "07_wla_splash.png"))

            # Start WLA
            human_tap(page, page.locator("#btnWlaStart"), 420, 620)

            # Steps 1..9: brisk natural slider adjustments + Lanjutkan
            slider_vals = [8, 7, 6, 7, 9, 8, 7, 8, 2]
            for idx, val in enumerate(slider_vals, start=1):
                rng = page.locator(f"#wlaRange_point{idx}")
                rng.wait_for(state="visible", timeout=8000)
                box = rng.bounding_box()
                if box:
                    tap_x = box["x"] + box["width"] * (val / 10.0)
                    tap_y = box["y"] + box["height"] / 2.0
                    page.touchscreen.tap(tap_x, tap_y)
                rng.evaluate(f"el => {{ el.value = '{val}'; el.dispatchEvent(new Event('input', {{bubbles:true}})); }}")
                beat_quick(page, 280, 460)
                page.locator(f"#wlaStep{idx} .js-wla-next").tap()
                beat_quick(page, 300, 480)

            # Steps 10..14: brisk natural reflections
            reflections = [
                (10, "jobdesc", "Tim suportif dan dampak nyata bagi keluarga nasabah."),
                (11, "jobsats", "Target income lebih jelas dan jenjang karir terukur."),
                (12, "jobneg", "Pertumbuhan finansial terasa stagnan tanpa arah baru."),
                (13, "jobpros", "Waktu fleksibel bersama keluarga dengan bisnis mandiri."),
                (14, "jobhope", "Perlu sistem mentoring dan kolaborasi tim yang konsisten."),
            ]
            for step_n, fid, ans in reflections:
                loc = page.locator(f"#{fid}")
                loc.wait_for(state="visible", timeout=8000)
                loc.tap()
                page.wait_for_timeout(RNG.randint(120, 200))
                page.keyboard.type(ans, delay=RNG.randint(12, 20))
                beat_quick(page, 260, 420)
                page.locator(f"#wlaStep{step_n} .js-wla-next").tap()
                beat_quick(page, 280, 440)

            # Step 15: Data Diri
            human_type(page, page.locator("#fullname"), "Budi Pratama")
            human_tap(page, page.locator('.js-wla-marriage[data-value="Married"]'), 280, 420)
            page.evaluate("() => { const d = document.getElementById('datebirth'); d.value = '1992-11-19'; d.dispatchEvent(new Event('change', {bubbles:true})); }")
            beat_quick(page, 280, 440)
            human_type(page, page.locator("#jobnow"), "Financial Advisor")
            human_type(page, page.locator("#joblength"), "3 tahun")
            human_type(page, page.locator("#phonenum"), "081234567890")
            human_type(page, page.locator("#email"), "demo.wla.video@example.com")
            submit_btn = scroll_to_el(page, page.locator("#btnSubmit"), 260, 420)
            with page.expect_navigation(timeout=20000):
                submit_btn.tap()
            page.wait_for_load_state("networkidle")
            beat_read(page, 720, 980)
            page.screenshot(path=str(SHOT_DIR / "08_wla_result_score.png"))

            # WLA 16 -> 17 (Radar) -> 18 (Rangkuman) -> 19 (Next Step) -> Beranda
            human_tap(page, page.locator("#wlaResStep16 .cc-wla-btn-next"), 720, 980)
            page.screenshot(path=str(SHOT_DIR / "09_wla_result_radar.png"))

            human_tap(page, page.locator("#wlaResStep17 .cc-wla-btn-next"), 550, 820)
            smooth_scroll(page, 260, steps=10, step_ms=22)
            beat_read(page, 550, 820)

            human_tap(page, page.locator("#wlaResStep18 .cc-wla-btn-next"), 720, 980)
            page.screenshot(path=str(SHOT_DIR / "10_wla_result_nextstep.png"))

            home_cta = scroll_to_el(page, page.locator('#wlaResStep19 a[href*="/home"]'), 280, 440)
            with page.expect_navigation(timeout=20000):
                home_cta.tap()
            page.wait_for_load_state("networkidle")
            beat_read(page, 600, 860)

            ctx.close()
            browser.close()
    finally:
        _cleanup_demo_wla()

    webms = list(tmp_vid.glob("*.webm"))
    assert webms, "Missing Playwright WebM video"
    out_mp4 = VIDEO_DIR / "connect_collaborate_recent_updates_mobile_demo.mp4"
    subprocess.run(
        [
            FFMPEG_BIN, "-y", "-i", str(webms[0]),
            "-c:v", "libx264", "-preset", "medium", "-crf", "20",
            "-pix_fmt", "yuv420p", "-movflags", "+faststart",
            "-vf", "scale=trunc(iw/2)*2:trunc(ih/2)*2",
            str(out_mp4),
        ],
        check=True,
        capture_output=True,
    )
    shutil.rmtree(tmp_vid, ignore_errors=True)

    probe = subprocess.run(
        [
            FFPROBE_BIN, "-v", "error", "-select_streams", "v:0",
            "-show_entries", "stream=codec_name,pix_fmt,width,height:format=duration,size",
            "-of", "default=noprint_wrappers=1", str(out_mp4),
        ],
        capture_output=True,
        text=True,
        check=True,
    )
    print("SINGLE DEMO VIDEO READY:", out_mp4)
    print(probe.stdout.strip())


if __name__ == "__main__":
    main()
