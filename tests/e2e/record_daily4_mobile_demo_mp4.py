"""Record a clean, vanilla mobile-resolution (402x874) H.264 MP4 video simulating real manual phone testing
of the Daily 4 feedback items (no text overlays, no captions, no desktop cursor — subtle Android touch dot only):
1. Login Advisor (demo_video) -> Beranda Daily 4 (0/4)
2. Tap red arrow on 'Add 1 New Name to Project 100' -> direct jump to Project 100 Add New Prospect (zero tooltip)
3. Fill 1 new prospect -> Submit -> return to Beranda -> Daily 4 auto-verified (1/4)
4. Tap green checkmark on 'Add 1 New Name to Project 100' -> clean green toast with natural copy
5. Tap red arrow on 'Solve 1 Study Case' -> direct jump to Try Me (zero tooltip)
6. Complete 1 Unlimited Case study case -> evaluation + auto-check banner -> return to Beranda -> Daily 4 (2/4)
7. Tap green checkmark on 'Solve 1 Study Case' -> clean green toast -> open GrowthHub -> verify synced green + toast
"""
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, PHP_BIN, REPO, resolve_local_advisor, run_local_sql

ARTIFACTS_DIR = REPO / "tests" / "artifacts"
VIDEO_DIR = ARTIFACTS_DIR / "videos"
SHOT_DIR = ARTIFACTS_DIR / "screenshots" / "daily4_mobile_demo"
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
        border: 2px solid rgba(17, 24, 39, 0.32);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.22);
        pointer-events: none;
        z-index: 2147483647;
        animation: __cc_tap_fade 0.48s ease-out forwards;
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
      setTimeout(() => d.remove(), 500);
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


def smooth_scroll(page, total_y: int, steps: int = 16, step_ms: int = 34):
    per = total_y / steps
    for _ in range(steps):
        page.evaluate("(dy) => window.scrollBy(0, dy)", per)
        page.wait_for_timeout(step_ms)


def scroll_to_element_centered(page, locator, pause_ms: int = 350):
    loc = locator.first
    loc.wait_for(state="visible", timeout=15000)
    target_dy = loc.evaluate("""(el) => {
        const r = el.getBoundingClientRect();
        const desiredY = window.innerHeight * 0.44;
        return Math.round(r.top - desiredY);
    }""")
    if abs(target_dy) > 20:
        steps = max(10, min(24, abs(target_dy) // 25))
        smooth_scroll(page, target_dy, steps=steps, step_ms=30)
    page.wait_for_timeout(pause_ms)
    return loc


def human_tap(page, locator, pause_before_ms: int = 320, pause_after_ms: int = 550):
    loc = scroll_to_element_centered(page, locator, pause_ms=pause_before_ms)
    loc.tap()
    if pause_after_ms > 0:
        page.wait_for_timeout(pause_after_ms)
    return loc


def human_type(page, locator, text: str, delay_ms: int = 40):
    loc = scroll_to_element_centered(page, locator, pause_ms=160)
    loc.tap()
    page.wait_for_timeout(120)
    loc.fill("")
    page.keyboard.type(text, delay=delay_ms)
    page.wait_for_timeout(180)


def main():
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    SHOT_DIR.mkdir(parents=True, exist_ok=True)
    tmp_vid = VIDEO_DIR / "d4_mobile_demo_tmp"
    if tmp_vid.exists():
        shutil.rmtree(tmp_vid)
    tmp_vid.mkdir(parents=True, exist_ok=True)

    adv = resolve_local_advisor("demo_video")
    uid = int(adv["userID"])
    today = subprocess.run([PHP_BIN, "-r", "echo date('Y-m-d');"], capture_output=True, text=True, check=True).stdout.strip()
    demo_prospect = "Budi Santoso"

    try:
        # Start 100% clean (0/4)
        run_local_sql(f"DELETE FROM cc_growthhub_habit_logs WHERE userID={uid}")
        run_local_sql(f"DELETE FROM cc_growthhub_habits WHERE userID={uid}")
        run_local_sql(f"DELETE FROM cc_growthhub_profile WHERE userID={uid}")
        run_local_sql(f"DELETE FROM cc_tryme_history WHERE userID={uid}")
        run_local_sql(f"DELETE FROM user_web WHERE advisorID={uid} AND Position='Prospect'")
        run_local_sql(f"DELETE FROM hist_log WHERE userID={uid}")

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
            page.wait_for_timeout(700)
            human_type(page, page.locator('input[name="username"]'), adv["username"], delay_ms=48)
            human_type(page, page.locator('input[name="password"]'), adv["password"], delay_ms=48)
            login_btn = scroll_to_element_centered(page, page.locator('button[type="submit"], input[type="submit"]'), pause_ms=260)
            with page.expect_navigation(timeout=20000):
                login_btn.tap()
            page.wait_for_load_state("networkidle")
            page.wait_for_timeout(900)

            # 2. Scroll naturally down Beranda to Daily 4 (0/4)
            scroll_to_element_centered(page, page.locator("#homeDaily4Section"), pause_ms=1100)
            assert page.locator("#homeDaily4Count").inner_text().strip() == "(0/4)"
            page.screenshot(path=str(SHOT_DIR / "demo_01_home_daily4_start.png"), full_page=False)

            # 3. Tap red arrow on 'Add 1 New Name to Project 100' -> direct jump with ZERO tooltip!
            p100_go = scroll_to_element_centered(page, page.locator('.cc-d4-check.is-auto-go[data-key="core_ai"]'), pause_ms=450)
            with page.expect_navigation(timeout=20000):
                p100_go.tap()
            page.wait_for_load_state("networkidle")
            assert "productivity/add_prospect" in page.url.lower(), f"Got URL: {page.url}"
            assert page.locator(".ui-tooltip").count() == 0
            page.wait_for_timeout(850)

            # 4. Fill 1 new prospect naturally & Submit
            human_type(page, page.locator("#name"), demo_prospect, delay_ms=45)
            page.locator("#gender").select_option("M")
            page.wait_for_timeout(200)
            human_type(page, page.locator("#address"), "Jl. Sudirman No. 18, Jakarta", delay_ms=34)
            human_type(page, page.locator("#phone"), "081288997766", delay_ms=38)
            human_type(page, page.locator("#email"), "budi.santoso@example.com", delay_ms=34)
            human_type(page, page.locator("#region"), "Jakarta Selatan", delay_ms=36)
            human_type(page, page.locator("#jobs"), "Manager", delay_ms=40)
            human_type(page, page.locator("#budget"), "5000000", delay_ms=40)
            human_type(page, page.locator("#estimate"), "25000000", delay_ms=40)
            scroll_to_element_centered(page, page.locator("#datefrom"), pause_ms=180)
            page.fill("#datefrom", today)
            page.fill("#dateto", today)
            page.wait_for_timeout(300)
            save_prospek_btn = scroll_to_element_centered(page, page.locator("#btsave_prospek"), pause_ms=350)
            with page.expect_navigation(timeout=20000):
                save_prospek_btn.tap()
            page.wait_for_load_state("networkidle")
            page.wait_for_timeout(1200)

            # 5. Return to Beranda -> Daily 4 is now (1/4) with green checkmark!
            page.goto(f"{BASE_URL}/home", wait_until="networkidle")
            page.wait_for_timeout(600)
            scroll_to_element_centered(page, page.locator("#homeDaily4Section"), pause_ms=950)
            assert page.locator("#homeDaily4Count").inner_text().strip() == "(1/4)"

            # 6. Tap completed green checkmark -> show clean green toast with natural Project 100 copy!
            p100_done = page.locator('.js-home-auto-done[data-key="core_ai"]')
            human_tap(page, p100_done, pause_before_ms=400, pause_after_ms=1800)
            assert page.locator("#ccComingSoonToast.is-visible.is-success").count() == 1
            assert page.locator(".ui-tooltip").count() == 0
            page.screenshot(path=str(SHOT_DIR / "demo_02_home_p100_done_toast.png"), full_page=False)
            page.wait_for_timeout(900)

            # 7. Tap red arrow on 'Solve 1 Study Case' -> direct jump to Try Me with ZERO tooltip!
            tryme_go = scroll_to_element_centered(page, page.locator('.cc-d4-check.is-auto-go[data-key="core_learn"]'), pause_ms=450)
            with page.expect_navigation(timeout=20000):
                tryme_go.tap()
            page.wait_for_load_state("networkidle")
            assert "/tryme" in page.url.lower(), f"Got URL: {page.url}"
            assert page.locator(".ui-tooltip").count() == 0
            page.wait_for_timeout(900)

            # 8. Complete 1 Try Me Unlimited Case study case to the end
            human_tap(page, page.locator('.js-goto-screen[data-screen="unlimited"]'), pause_before_ms=350, pause_after_ms=700)
            human_tap(page, page.locator('.js-start-sim[data-mode="Unlimited Case"]'), pause_before_ms=400, pause_after_ms=750)
            page.wait_for_selector("#tmSimModal.open", timeout=5000)
            page.wait_for_timeout(1000)

            # Pick option D (or A) inside modal and submit
            opt_loc = page.locator('#tmMcqOptions .js-mcq-pick[data-opt="D"]').first
            if opt_loc.count() == 0:
                opt_loc = page.locator('#tmMcqOptions .js-mcq-pick').first
            opt_loc.scroll_into_view_if_needed()
            page.wait_for_timeout(250)
            opt_loc.tap()
            page.wait_for_timeout(500)

            sub_btn = page.locator("#tmSubmitSim")
            sub_btn.scroll_into_view_if_needed()
            page.wait_for_timeout(250)
            sub_btn.tap()
            page.wait_for_selector(".tm-eval-box", state="visible", timeout=10000)
            page.wait_for_timeout(600)
            page.locator(".tm-auto-habit-banner").scroll_into_view_if_needed()
            page.wait_for_timeout(1800)
            page.screenshot(path=str(SHOT_DIR / "demo_03_tryme_eval_autocheck.png"), full_page=False)

            # Close modal and tap Beranda in bottom nav
            page.locator("#tmCloseSim").tap()
            page.wait_for_timeout(450)
            with page.expect_navigation(timeout=20000):
                page.locator('.cc-bottom-nav-wrap a[href*="/home"]').first.tap()
            page.wait_for_load_state("networkidle")
            page.wait_for_timeout(700)

            # 9. On Beranda -> Daily 4 is now (2/4)! Tap green checkmark on 'Solve 1 Study Case' -> natural Try Me toast!
            scroll_to_element_centered(page, page.locator("#homeDaily4Section"), pause_ms=950)
            assert page.locator("#homeDaily4Count").inner_text().strip() == "(2/4)"
            tryme_done = page.locator('.js-home-auto-done[data-key="core_learn"]')
            human_tap(page, tryme_done, pause_before_ms=400, pause_after_ms=2000)
            assert page.locator("#ccComingSoonToast.is-visible.is-success").count() == 1
            page.screenshot(path=str(SHOT_DIR / "demo_04_home_tryme_done_toast.png"), full_page=False)
            page.wait_for_timeout(800)

            # 10. Scroll up -> open GrowthHub -> verify both auto-habits synced green & tap Try Me checkmark toast
            smooth_scroll(page, -480, steps=14, step_ms=28)
            page.wait_for_timeout(400)
            gh_menu = scroll_to_element_centered(page, page.locator("#mobile-mn-growthhub"), pause_ms=350)
            with page.expect_navigation(timeout=20000):
                gh_menu.tap()
            page.wait_for_load_state("networkidle")
            page.wait_for_timeout(700)
            gh_done = page.locator('.js-gh-auto-done[data-key="core_learn"]')
            human_tap(page, gh_done, pause_before_ms=500, pause_after_ms=2200)
            assert page.locator("#ghAutoDoneToast.is-visible").count() == 1
            page.screenshot(path=str(SHOT_DIR / "demo_05_growthhub_done_toast.png"), full_page=False)
            page.wait_for_timeout(600)

            ctx.close()
            browser.close()
    finally:
        # Leave demo_video 100% clean (0/4) ready for any manual follow-up
        run_local_sql(f"DELETE FROM cc_growthhub_habit_logs WHERE userID={uid}")
        run_local_sql(f"DELETE FROM cc_growthhub_habits WHERE userID={uid}")
        run_local_sql(f"DELETE FROM cc_growthhub_profile WHERE userID={uid}")
        run_local_sql(f"DELETE FROM cc_tryme_history WHERE userID={uid}")
        run_local_sql(f"DELETE FROM user_web WHERE advisorID={uid} AND Position='Prospect'")
        run_local_sql(f"DELETE FROM hist_log WHERE userID={uid}")

    webms = list(tmp_vid.glob("*.webm"))
    assert webms, "Missing Playwright WebM video"
    out_mp4 = VIDEO_DIR / "connect_collaborate_daily4_mobile_manual_demo.mp4"
    subprocess.run(
        [
            FFMPEG_BIN, "-y", "-i", str(webms[0]),
            "-c:v", "libx264", "-preset", "medium", "-crf", "20",
            "-pix_fmt", "yuv420p", "-movflags", "+faststart",
            str(out_mp4),
        ],
        check=True,
        capture_output=True,
    )
    shutil.rmtree(tmp_vid, ignore_errors=True)

    probe = subprocess.run(
        [FFPROBE_BIN, "-v", "error", "-select_streams", "v:0",
         "-show_entries", "stream=codec_name,pix_fmt,width,height:format=duration,size",
         "-of", "default=noprint_wrappers=1", str(out_mp4)],
        capture_output=True, text=True, check=True,
    )
    print("VIDEO READY:", out_mp4)
    print(probe.stdout.strip())


if __name__ == "__main__":
    main()
