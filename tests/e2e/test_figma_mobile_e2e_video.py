"""Layer 3 E2E Test: Mobile Playwright (402x874 Figma exact + 390x844 responsive) with H.264 MP4 Video & PNG Audit."""
import shutil
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, REPO, resolve_local_advisor, run_local_sql

ARTIFACTS_DIR = REPO / "tests" / "artifacts"
VIDEO_DIR = ARTIFACTS_DIR / "videos"
SHOT_DIR = ARTIFACTS_DIR / "screenshots"
FFMPEG_BIN = shutil.which("ffmpeg") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffmpeg.exe"
FFPROBE_BIN = shutil.which("ffprobe") or r"C:\Users\Dias\AppData\Local\Microsoft\WinGet\Links\ffprobe.exe"

HUD_AND_CURSOR_JS = """
(() => {
  if (document.getElementById('cc-qa-hud')) return;
  const hud = document.createElement('div');
  hud.id = 'cc-qa-hud';
  hud.style.cssText = 'position:fixed;top:6px;left:50%;transform:translateX(-50%);z-index:999999;background:rgba(15,23,42,0.82);color:#fff;font:600 10px/1.2 Montserrat,sans-serif;padding:4px 10px;border-radius:12px;pointer-events:none;white-space:nowrap;box-shadow:0 2px 8px rgba(0,0,0,0.3);';
  hud.textContent = 'QA Mobile E2E (402x874)';
  document.body.appendChild(hud);

  const cur = document.createElement('div');
  cur.id = 'cc-qa-cursor';
  cur.style.cssText = 'position:fixed;width:22px;height:22px;border-radius:50%;border:2.5px solid #E22528;background:rgba(226,37,40,0.22);pointer-events:none;z-index:999998;transform:translate(-50%,-50%);transition:left .18s ease,top .18s ease;left:-40px;top:-40px;';
  document.body.appendChild(cur);
})();
"""


def set_hud(page, label: str, visible: bool = True):
    page.evaluate(HUD_AND_CURSOR_JS)
    page.evaluate(
        """([txt, vis]) => {
            const h = document.getElementById('cc-qa-hud');
            if (h) { h.textContent = txt; h.style.display = vis ? 'block' : 'none'; }
        }""",
        [label, visible],
    )


def clean_shot(page, filename: str, full_page: bool = True):
    # Hide QA overlay and dock fixed bottom nav at bottom during full-page capture so PNG matches Figma artboard cleanly
    page.evaluate(
        """(fp) => {
            const h = document.getElementById('cc-qa-hud');
            const c = document.getElementById('cc-qa-cursor');
            if (h) h.style.display = 'none';
            if (c) c.style.display = 'none';
            if (fp) {
                document.querySelectorAll('.cc-bottom-nav-wrap').forEach(nav => {
                    nav.dataset.prevPos = nav.style.position || '';
                    nav.style.position = 'absolute';
                    nav.style.bottom = '0px';
                });
            }
        }""",
        full_page,
    )
    page.wait_for_timeout(180)
    page.screenshot(path=str(SHOT_DIR / filename), full_page=full_page)
    page.evaluate(
        """(fp) => {
            const h = document.getElementById('cc-qa-hud');
            const c = document.getElementById('cc-qa-cursor');
            if (h) h.style.display = 'block';
            if (c) c.style.display = 'block';
            if (fp) {
                document.querySelectorAll('.cc-bottom-nav-wrap').forEach(nav => {
                    nav.style.position = nav.dataset.prevPos || '';
                });
            }
        }""",
        full_page,
    )


def assert_no_input_overflow(page, route_label: str):
    """Ensure no visible input/textarea/select overflows its modal/card container or viewport."""
    issues = page.evaluate(
        """() => {
            const vw = window.innerWidth;
            const out = [];
            for (const el of document.querySelectorAll('input, textarea, select')) {
                if (['hidden', 'checkbox', 'radio', 'file'].includes(el.type)) continue;
                const cs = window.getComputedStyle(el);
                if (cs.display === 'none' || cs.visibility === 'hidden' || parseFloat(cs.opacity) === 0) continue;
                const r = el.getBoundingClientRect();
                if (r.width < 2 || r.height < 2) continue;
                let hiddenAnc = false;
                let p = el.parentElement;
                while (p) {
                    const pcs = window.getComputedStyle(p);
                    if (pcs.display === 'none' || pcs.visibility === 'hidden') { hiddenAnc = true; break; }
                    p = p.parentElement;
                }
                if (hiddenAnc) continue;
                const container = el.closest('.cc-modal-sheet, .ai-modal, .modal-content, .cc-card-white, form, .cc-app');
                const cr = container ? container.getBoundingClientRect() : null;
                const idDesc = el.tagName.toLowerCase() + (el.id ? '#' + el.id : '');
                if (r.right > vw + 1.5 || r.left < -1.5) {
                    out.push({ kind: 'viewport_overflow', el: idDesc, left: r.left, right: r.right, vw });
                }
                if (cr && cr.width > 40 && r.right > cr.right + 1.5) {
                    out.push({ kind: 'container_overflow', el: idDesc, right: r.right, parentRight: cr.right });
                }
                if (cs.boxSizing !== 'border-box' && r.width > 100) {
                    out.push({ kind: 'content_box_input', el: idDesc, boxSizing: cs.boxSizing });
                }
            }
            return out;
        }"""
    )
    assert len(issues) == 0, f"{route_label}: form/modal input overflow or content-box defect: {issues}"


def assert_mobile_health(page, route_label: str):
    # Check 0 broken images & 0px horizontal overflow (scrollWidth <= innerWidth + 1)
    metrics = page.evaluate(
        """() => {
            const imgs = Array.from(document.querySelectorAll('img')).filter(i => {
                const st = window.getComputedStyle(i);
                return st.display !== 'none' && st.visibility !== 'hidden' && i.offsetParent !== null;
            });
            const broken = imgs.filter(i => !i.complete || i.naturalWidth === 0).map(i => i.src);
            const triangleLogos = Array.from(document.querySelectorAll('img'))
                .filter(i => (i.src || '').includes('logo_triangle_red'))
                .map(i => i.src);
            const overflow = document.documentElement.scrollWidth - window.innerWidth;
            const faviconHref = Array.from(document.querySelectorAll('link[rel*="icon"]'))
                .map(l => l.getAttribute('href') || '')
                .find(h => h.includes('logo_red.png')) || '';
            return { broken, triangleLogos, overflow, faviconHref, imgCount: imgs.length, bodyLen: document.body.innerText.trim().length };
        }"""
    )
    assert metrics["bodyLen"] > 20, f"{route_label}: blank screen detected"
    assert len(metrics["broken"]) == 0, f"{route_label}: broken visible images: {metrics['broken']}"
    assert len(metrics["triangleLogos"]) == 0, f"{route_label}: disallowed triangle logo rendered: {metrics['triangleLogos']}"
    assert metrics["faviconHref"], f"{route_label}: missing favicon <link rel='icon'> pointing to dist/img/logo_red.png"
    assert metrics["overflow"] <= 1, f"{route_label}: horizontal overflow of {metrics['overflow']}px at mobile width"
    assert_no_input_overflow(page, route_label)


def assert_bottom_nav_figma_spec(page, route_label: str):
    """Programmatic getComputedStyle & getBoundingClientRect check on shared 5-tab bottom nav."""
    nav = page.evaluate(
        """() => {
            const wrap = document.querySelector('.cc-bottom-nav-wrap');
            if (!wrap) return { exists: false };
            const labels = Array.from(wrap.querySelectorAll('.cc-nav-item > span, .cc-nav-center-label'));
            const fab = wrap.querySelector('.cc-nav-center-fab');
            const fabStyle = fab ? window.getComputedStyle(fab) : null;
            return {
                exists: true,
                labelCount: labels.length,
                labels: labels.map(el => {
                    const st = window.getComputedStyle(el);
                    const r = el.getBoundingClientRect();
                    return {
                        text: el.textContent.trim(),
                        fontFamily: st.fontFamily,
                        fontSize: st.fontSize,
                        fontWeight: st.fontWeight,
                        bottom: r.bottom,
                    };
                }),
                fabBoxShadow: fabStyle ? fabStyle.boxShadow : null,
            };
        }"""
    )
    assert nav["exists"], f"{route_label}: missing .cc-bottom-nav-wrap"
    assert nav["labelCount"] == 5, f"{route_label}: expected 5 bottom nav labels, got {nav['labelCount']}"
    bottoms = []
    for item in nav["labels"]:
        assert "inter" in item["fontFamily"].lower(), f"{route_label}: nav label '{item['text']}' fontFamily='{item['fontFamily']}' missing Inter"
        assert item["fontSize"] == "8px", f"{route_label}: nav label '{item['text']}' fontSize='{item['fontSize']}' != 8px"
        assert item["fontWeight"] == "400", f"{route_label}: nav label '{item['text']}' fontWeight='{item['fontWeight']}' != 400"
        bottoms.append(item["bottom"])
    delta = max(bottoms) - min(bottoms)
    assert delta <= 2.5, f"{route_label}: bottom nav label vertical alignment delta={delta:.2f}px > 2.5px ({nav['labels']})"
    assert nav["fabBoxShadow"] == "none", f"{route_label}: FAB boxShadow='{nav['fabBoxShadow']}' != 'none'"
    center_label = nav["labels"][2]["text"]
    assert center_label == "Scan QR", f"{route_label}: center FAB must be 'Scan QR', got '{center_label}'"
    slot5_label = nav["labels"][4]["text"]
    assert slot5_label == "Profile", f"{route_label}: slot 5 must be 'Profile', got '{slot5_label}'"


def smooth_tap(page, selector: str, label: str):
    set_hud(page, label, True)
    loc = page.locator(selector).first
    loc.scroll_into_view_if_needed()
    box = loc.bounding_box()
    if box:
        cx, cy = box["x"] + box["width"] / 2, box["y"] + box["height"] / 2
        page.evaluate(
            """([x, y]) => {
                const c = document.getElementById('cc-qa-cursor');
                if (c) { c.style.left = x + 'px'; c.style.top = y + 'px'; }
            }""",
            [cx, cy],
        )
        page.wait_for_timeout(280)
    loc.click()
    page.wait_for_timeout(450)


def test_mobile_figma_redesign_full_e2e_with_video():
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    SHOT_DIR.mkdir(parents=True, exist_ok=True)
    for old in VIDEO_DIR.glob("*.webm"):
        old.unlink()

    creds = resolve_local_advisor("william.prawira.lim@gmail.com")
    # Also seed a temporary polis_answer & checkfin_answer for William so Frame 3 & Frame 4 render full populated scores, then delete after test
    created_polis_id = None
    created_fhc_id = None

    console_errors = []
    page_errors = []
    http_500s = []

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
            record_video_dir=str(VIDEO_DIR),
            record_video_size={"width": 402, "height": 874},
        )
        page = context.new_page()

        page.on("console", lambda m: console_errors.append(m.text) if m.type == "error" else None)
        page.on("pageerror", lambda err: page_errors.append(f"{page.url} :: {err}"))
        page.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

        try:
            # 0. Verify new Figma Login page (/Login, node 153:147) at 402x874
            page.goto(f"{BASE_URL}/Login", wait_until="domcontentloaded")
            page.wait_for_timeout(600)
            assert_mobile_health(page, "Login Client Figma 153:147")
            assert page.locator("#btnLoginFacebook").is_visible(), "Missing Continue with facebook glass button"
            assert page.locator("#btnLoginGoogle").is_visible(), "Missing Continue with gmail glass button"
            set_hud(page, "Step 0: Login Client Figma (402x874)")
            clean_shot(page, "00_login_client_figma.png", full_page=False)

            # 1. Real Advisor Login at mobile resolution (402x874)
            page.goto(f"{BASE_URL}/login/advisor", wait_until="networkidle")
            set_hud(page, "Step 1: Login Advisor (402x874)")
            page.fill('input[name="username"]', creds["username"])
            page.fill('input[name="password"]', creds["password"])
            page.click('button[type="submit"], input[type="submit"]')
            page.wait_for_load_state("networkidle")
            page.wait_for_timeout(900)
            assert "/home" in page.url.lower(), f"Expected redirect to /home, got {page.url}"
            assert_mobile_health(page, "Home Beranda")
            assert_bottom_nav_figma_spec(page, "Home Beranda")
            # Stakeholder Round-5 assertions: 0px top gap on hero, zoomed avatar (perut ke atas), + COMA/ON FIRE Coming Soon
            hero_top = page.evaluate("() => { const el = document.querySelector('.cc-home-hero'); return el ? Math.round(el.getBoundingClientRect().top) : -1; }")
            assert hero_top == 0, f"Home hero has unwanted white top gap: {hero_top}px (expected 0px)"
            avatar_w = page.evaluate("() => { const el = document.querySelector('.cc-home-avatar'); return el ? el.getBoundingClientRect().width : 0; }")
            assert avatar_w >= 500, f"Home hero avatar should be zoomed (width >= 500px), got {avatar_w}px"
            page.click("#mobile-mn-coma")
            page.wait_for_selector("#ccComingSoonToast.is-visible", timeout=3000)
            assert "COMA" in page.inner_text("#ccComingSoonToast")
            assert "/home" in page.url.lower(), "Tapping COMA (Coming Soon) must not navigate away from /home"
            page.click("#mobile-mn-onfire")
            page.wait_for_selector("#ccComingSoonToast.is-visible", timeout=3000)
            assert "ON FIRE" in page.inner_text("#ccComingSoonToast")
            assert "/home" in page.url.lower(), "Tapping ON FIRE (Coming Soon) must not navigate away from /home"
            set_hud(page, "Step 2: Beranda / Connect AI (CATALYST-adept man)")
            clean_shot(page, "01_home_beranda.png", full_page=True)

            # Open Connect AI Chat Modal & close
            smooth_tap(page, ".cc-home-ask-btn", "Step 2b: Open Tanya AI Chat Modal")
            page.wait_for_selector("#aiModal.open", timeout=5000)
            page.wait_for_timeout(350)
            smooth_tap(page, "#aiModalClose", "Step 2c: Close Tanya AI Chat Modal")

            # Verify Prioritas Hari Ini section is hidden per stakeholder request
            prio_hidden = page.evaluate(
                "() => { const el = document.getElementById('mobilePrioritySection'); return !el || getComputedStyle(el).display === 'none'; }"
            )
            assert prio_hidden, "Mobile Prioritas Hari Ini section should be hidden per stakeholder request"

            # Verify center Scan QR FAB invokes scanQR() cleanly (seed GPS hidden inputs so #scanner-modal opens directly)
            page.evaluate(
                """() => {
                    const lat = document.getElementById('hid_latitude2');
                    const lng = document.getElementById('hid_langitude2');
                    if (lat) lat.value = '-6.2088';
                    if (lng) lng.value = '106.8456';
                }"""
            )
            smooth_tap(page, ".cc-bottom-nav-wrap .cc-nav-center-slot", "Step 2d: Tap Center Scan QR FAB")
            page.wait_for_timeout(300)
            scan_state = page.evaluate(
                """() => {
                    const sm = document.getElementById('scanner-modal');
                    return { scannerOpen: !!(sm && getComputedStyle(sm).display !== 'none') };
                }"""
            )
            assert scan_state["scannerOpen"], f"Tapping Scan QR FAB did not open #scanner-modal: {scan_state}"
            page.click("#close-scanner")
            page.wait_for_timeout(200)

            # 2. Financial Snapshot Wizard (1A -> 1B -> 1C -> 1D -> 1E..1J -> Submit -> 1L..1P) & Landing (3)
            page.goto(f"{BASE_URL}/polis/revsendiri", wait_until="networkidle")
            assert_mobile_health(page, "Snapshot 1A")
            clean_shot(page, "02_snapshot_1a_splash.png", full_page=False)
            smooth_tap(page, '[data-step="0"] .js-next-step', "Step 3: Snapshot 1A -> 1B")
            clean_shot(page, "03_snapshot_1b_why.png", full_page=False)
            smooth_tap(page, '[data-step="1"] .cc-pager-next', "Step 3b: Snapshot 1B -> 1C Kapal")
            clean_shot(page, "04_snapshot_1c_kapal.png", full_page=False)
            smooth_tap(page, '[data-step="2"] .cc-pager-next', "Step 3c: Snapshot 1C -> 1D Menu")
            clean_shot(page, "05_snapshot_1d_menu.png", full_page=True)
            smooth_tap(page, '[data-step="3"] .cc-btn-red', "Step 3d: Snapshot 1D -> 1E Polis Jiwa")
            page.fill('#inp_life_amt', '1000000000')
            clean_shot(page, "06_snapshot_1e_jiwa.png", full_page=True)
            smooth_tap(page, '[data-step="4"] .cc-btn-red', "Step 3e: 1E -> 1F")
            smooth_tap(page, '[data-step="5"] .cc-btn-red', "Step 3f: 1F -> 1G")
            smooth_tap(page, '[data-step="6"] .cc-btn-red', "Step 3g: 1G -> 1H")
            page.fill('#inp_biaya_hidup', '8000000')
            clean_shot(page, "07_snapshot_1h_expense.png", full_page=True)
            smooth_tap(page, '[data-step="7"] .cc-btn-red', "Step 3h: 1H -> 1I")
            smooth_tap(page, '[data-step="8"] .cc-btn-red', "Step 3i: 1I -> 1J")
            smooth_tap(page, "#btnSubmitSnapshot", "Step 3j: Submit Snapshot -> Analyzing -> Result")
            page.wait_for_url("**/Polis/result?id=**", timeout=20000, wait_until="domcontentloaded")
            page.wait_for_timeout(800)
            created_polis_id = int(page.url.split("id=")[-1].split("&")[0])
            assert_mobile_health(page, "Snapshot Result 1L-1P")
            clean_shot(page, "08_snapshot_result_1l_1p.png", full_page=True)

            # Now visit Polis landing (Frame 3) which shows populated Hasil Terakhir with today's submission date!
            page.goto(f"{BASE_URL}/polis", wait_until="networkidle")
            assert_mobile_health(page, "Polis Landing Frame 3")
            polis_landing_txt = page.inner_text(".cc-mobile-shell")
            assert "13 Agu 2024" not in polis_landing_txt, "Polis landing leaked user_web.last_update instead of polis_answer.last_update!"
            set_hud(page, "Step 4: Financial Snapshot Landing (Frame 3)")
            clean_shot(page, "09_polis_landing_frame3.png", full_page=True)

            # 3. Connect AI Financial Health Check (2A..2H -> Submit -> 2I..2M -> Landing Frame 4)
            page.goto(f"{BASE_URL}/checkfin/start", wait_until="networkidle")
            assert_mobile_health(page, "Checkfin 2A")
            clean_shot(page, "10_checkfin_2a_splash.png", full_page=False)
            smooth_tap(page, '[data-step="0"] .js-fhc-go', "Step 5: Checkfin 2A -> 2B Profile")
            clean_shot(page, "11_checkfin_2b_profile.png", full_page=True)
            # Fill realistic options across steps 2-6 so 2I-2M and Frame 4 render populated real DB scores
            smooth_tap(page, '[data-step="1"] .cc-btn-red', "Step 5b: Checkfin 2B -> 2C Goals")
            page.locator('#fhcGoalsList .cc-check-item').nth(0).click()
            page.locator('#fhcGoalsList .cc-check-item').nth(1).click()
            smooth_tap(page, '[data-step="2"] .cc-btn-red', "Step 5c: Checkfin 2C -> 2D Cashflow")
            page.fill('#fhc_income', '25000000')
            page.fill('#fhc_expense', '16000000')
            smooth_tap(page, '[data-step="3"] .cc-btn-red', "Step 5d: Checkfin 2D -> 2E Dana Darurat")
            page.locator('#fhcDanaList .cc-check-item').nth(1).click()
            smooth_tap(page, '[data-step="4"] .cc-btn-red', "Step 5e: Checkfin 2E -> 2F Proteksi")
            page.locator('#fhcProtList .cc-check-item').nth(0).click()
            smooth_tap(page, '[data-step="5"] .cc-btn-red', "Step 5f: Checkfin 2F -> 2G Investasi")
            page.locator('#fhcInvList .cc-check-item').nth(1).click()
            smooth_tap(page, "#btnSubmitFhc", "Step 5g: Submit Financial Health Check")
            page.wait_for_url("**/Checkfin/result?id=**", timeout=20000, wait_until="domcontentloaded")
            page.wait_for_timeout(800)
            created_fhc_id = int(page.url.split("id=")[-1].split("&")[0])
            assert_mobile_health(page, "Checkfin Result 2I-2M")
            clean_shot(page, "12_checkfin_result_2i_2m.png", full_page=True)

            page.goto(f"{BASE_URL}/checkfin", wait_until="networkidle")
            assert_mobile_health(page, "Checkfin Landing Frame 4")
            set_hud(page, "Step 6: Financial Health Check Landing (Frame 4)")
            clean_shot(page, "13_checkfin_landing_frame4.png", full_page=True)

            # 4. GrowthHub (5), Job (6A), Evolution (6B), Town Hall (7A/7B/7C)
            page.goto(f"{BASE_URL}/growthhub", wait_until="networkidle")
            assert_mobile_health(page, "GrowthHub Frame 5")
            assert_bottom_nav_figma_spec(page, "GrowthHub Frame 5")

            # Exact Figma Node 50:341 computed style verification on GrowthHub Hero
            gh_styles = page.evaluate(
                """() => {
                    const pill = document.querySelector('.gh-level-pill');
                    const name = document.querySelector('.gh-user-name');
                    const fill = document.querySelector('.gh-xp-fill');
                    return {
                        pillBg: pill ? window.getComputedStyle(pill).backgroundColor : null,
                        pillBorderTop: pill ? window.getComputedStyle(pill).borderTopColor : null,
                        nameSize: name ? window.getComputedStyle(name).fontSize : null,
                        nameWeight: name ? window.getComputedStyle(name).fontWeight : null,
                        xpFillBg: fill ? window.getComputedStyle(fill).backgroundColor : null,
                    };
                }"""
            )
            assert gh_styles["pillBg"] == "rgb(0, 0, 0)", f"GrowthHub .gh-level-pill bg={gh_styles['pillBg']} != rgb(0, 0, 0)"
            assert gh_styles["pillBorderTop"] == "rgb(245, 184, 1)", f"GrowthHub .gh-level-pill border={gh_styles['pillBorderTop']} != rgb(245, 184, 1)"
            assert gh_styles["nameSize"] == "20px", f"GrowthHub .gh-user-name fontSize={gh_styles['nameSize']} != 20px"
            assert gh_styles["nameWeight"] == "700", f"GrowthHub .gh-user-name fontWeight={gh_styles['nameWeight']} != 700"
            assert gh_styles["xpFillBg"] == "rgb(237, 162, 0)", f"GrowthHub .gh-xp-fill bg={gh_styles['xpFillBg']} != rgb(237, 162, 0)"

            set_hud(page, "Step 7: GrowthHub Main (Frame 5)")
            clean_shot(page, "14_growthhub_frame5.png", full_page=True)

            # Verify Add Custom Habit modal input containment (border-box & aligned width with select)
            smooth_tap(page, "#btnOpenAddHabit", "Step 7b: Open GrowthHub Add Custom Habit Modal")
            page.wait_for_selector("#addHabitModal.open", timeout=3000)
            assert_no_input_overflow(page, "GrowthHub Add Custom Habit Modal")
            modal_box = page.evaluate(
                """() => {
                    const sheet = document.querySelector('#addHabitModal .cc-modal-sheet').getBoundingClientRect();
                    const inp = document.getElementById('habitTitleInput').getBoundingClientRect();
                    const sel = document.getElementById('habitIconSelect').getBoundingClientRect();
                    return {
                        sheetRight: sheet.right,
                        inpRight: inp.right,
                        selRight: sel.right,
                        widthDiff: Math.abs(inp.width - sel.width),
                    };
                }"""
            )
            assert modal_box["inpRight"] <= modal_box["sheetRight"] - 12, (
                f"GrowthHub #habitTitleInput overflows modal sheet: {modal_box}"
            )
            assert modal_box["widthDiff"] <= 1.5, (
                f"GrowthHub #habitTitleInput width differs from #habitIconSelect: {modal_box}"
            )
            clean_shot(page, "14b_growthhub_add_habit_modal.png", full_page=False)
            page.click("#btnCloseAddHabit")
            page.wait_for_timeout(200)

            page.goto(f"{BASE_URL}/growthhub/job", wait_until="networkidle")
            assert_mobile_health(page, "GrowthHub Job Frame 6A")
            assert_bottom_nav_figma_spec(page, "GrowthHub Job Frame 6A")
            clean_shot(page, "15_growthhub_job_6a.png", full_page=True)

            page.goto(f"{BASE_URL}/growthhub/evolution", wait_until="networkidle")
            assert_mobile_health(page, "GrowthHub Evolution Frame 6B")
            assert_bottom_nav_figma_spec(page, "GrowthHub Evolution Frame 6B")
            clean_shot(page, "16_growthhub_evo_6b.png", full_page=True)

            page.goto(f"{BASE_URL}/growthhub/townhall", wait_until="networkidle")
            assert_mobile_health(page, "Town Hall Ranking 7A")
            assert_bottom_nav_figma_spec(page, "Town Hall Ranking 7A")
            clean_shot(page, "17_townhall_ranking_7a.png", full_page=True)
            smooth_tap(page, '[data-tab="hof"]', "Step 7e: Town Hall -> Hall of Fame (7B)")
            assert_mobile_health(page, "Town Hall HoF 7B")
            clean_shot(page, "18_townhall_hof_7b.png", full_page=True)
            smooth_tap(page, '[data-tab="medal"]', "Step 7f: Town Hall -> Medal (7C)")
            assert_mobile_health(page, "Town Hall Medal 7C")
            clean_shot(page, "19_townhall_medal_7c.png", full_page=True)

            # 5. World Boss (8A) & Quests (8B Daily, 8C Weekly, 8D Lifetime)
            page.goto(f"{BASE_URL}/quest", wait_until="networkidle")
            assert_mobile_health(page, "World Boss 8A")
            assert_bottom_nav_figma_spec(page, "World Boss 8A")
            set_hud(page, "Step 8: World Boss Season THE FOG (8A)")
            clean_shot(page, "20_worldboss_8a.png", full_page=True)
            smooth_tap(page, '[data-wbtab="quest"]', "Step 8b: World Boss -> Daily Quest (8B)")
            assert_mobile_health(page, "Quest Daily 8B")
            clean_shot(page, "21_quest_daily_8b.png", full_page=True)
            smooth_tap(page, '[data-qsub="weekly"]', "Step 8c: Quest -> Weekly Quest (8C)")
            assert_mobile_health(page, "Quest Weekly 8C")
            clean_shot(page, "21b_quest_weekly_8c.png", full_page=True)
            smooth_tap(page, '[data-qsub="lifetime"]', "Step 8d: Quest -> Lifetime Quest (8D)")
            assert_mobile_health(page, "Quest Lifetime 8D")
            clean_shot(page, "22_quest_lifetime_8d.png", full_page=True)

            # 6. Stats Overview (9A), Detail Calendar (9B), History Chart (9C)
            page.goto(f"{BASE_URL}/growthhub/stats", wait_until="networkidle")
            assert_mobile_health(page, "Stats Overview 9A")
            assert_bottom_nav_figma_spec(page, "Stats Overview 9A")

            # Verify Stats 9A hero banner ::before horizontal flip (scaleX(-1) -> matrix(-1, ...))
            hero_before_transform = page.evaluate(
                """() => {
                    const el = document.querySelector('.st-hero-card');
                    return el ? window.getComputedStyle(el, '::before').transform : null;
                }"""
            )
            assert hero_before_transform and ("matrix(-1," in hero_before_transform or "-1" in hero_before_transform), \
                f"Stats 9A .st-hero-card::before missing horizontal flip: {hero_before_transform}"

            clean_shot(page, "23_stats_overview_9a.png", full_page=True)
            smooth_tap(page, '.js-st-tab[data-tab="detail"]', "Step 8f: Stats -> Detail Calendar (9B)")
            assert_mobile_health(page, "Stats Detail 9B")
            clean_shot(page, "23b_stats_detail_9b.png", full_page=True)
            smooth_tap(page, '.js-st-tab[data-tab="history"]', "Step 8g: Stats -> History Charts (9C)")
            assert_mobile_health(page, "Stats History 9C")
            clean_shot(page, "23c_stats_history_9c.png", full_page=True)

            # 7. Project 100 (10A) with real William Prawira prospects (60 rows!)
            page.goto(f"{BASE_URL}/productivity/mobile", wait_until="networkidle")
            assert_mobile_health(page, "Project 100 Frame 10A")
            assert_bottom_nav_figma_spec(page, "Project 100 Frame 10A")
            set_hud(page, "Step 9: Project 100 Live Prospects (10A)")
            clean_shot(page, "24_project100_10a.png", full_page=True)

            # 8. Try Me (11A Home, 11B Unlimited, 11C Quick Drill, 11C-1 Custom Overview, 11C-2 Custom Wizard)
            page.goto(f"{BASE_URL}/tryme", wait_until="networkidle")
            assert_mobile_health(page, "Try Me Frame 11A")
            assert_bottom_nav_figma_spec(page, "Try Me Frame 11A")
            set_hud(page, "Step 10: Try Me Roleplay Hub (11A)")
            clean_shot(page, "25_tryme_11a.png", full_page=True)

            smooth_tap(page, '.js-goto-screen[data-screen="unlimited"]', "Step 10b: Try Me -> Unlimited Case (11B)")
            assert_mobile_health(page, "Try Me Unlimited 11B")
            clean_shot(page, "26_tryme_unlimited_11b.png", full_page=True)

            smooth_tap(page, '#tmScreen-unlimited .tm-back-link', "Step 10c: Back to Try Me Home")
            smooth_tap(page, '.js-goto-screen[data-screen="quickdrill"]', "Step 10d: Try Me -> Quick Drill (11C)")
            assert_mobile_health(page, "Try Me Quick Drill 11C")
            clean_shot(page, "27_tryme_quickdrill_11c.png", full_page=True)

            smooth_tap(page, '#tmScreen-quickdrill .tm-back-link', "Step 10e: Back to Try Me Home")
            smooth_tap(page, '.js-goto-screen[data-screen="custom"]', "Step 10f: Try Me -> Custom Case Overview (11C-1)")
            assert_mobile_health(page, "Try Me Custom Overview 11C-1")
            clean_shot(page, "28_tryme_custom_11c1.png", full_page=True)

            smooth_tap(page, '.js-goto-screen[data-screen="custom_wizard"]', "Step 10g: Try Me -> Custom Case 4-Step Wizard (11C-2)")
            assert_mobile_health(page, "Try Me Custom Wizard 11C-2")
            clean_shot(page, "29_tryme_custom_wizard_11c2.png", full_page=True)

            # 8b. Leaderboard mobile Town Hall shell check
            page.goto(f"{BASE_URL}/leaderboard", wait_until="networkidle")
            assert_mobile_health(page, "Leaderboard Mobile Town Hall")
            assert_bottom_nav_figma_spec(page, "Leaderboard Mobile Town Hall")
            clean_shot(page, "30_leaderboard_mobile.png", full_page=True)

            # 9. Quick 390x844 iPhone 14 responsiveness check on Home, GrowthHub, Quest, Stats, Project 100 & Try Me
            # Unified Secondary Pages Figma Theme Audit (all remaining legacy routes)
            secondary_routes = [
                ("Referral", "/referral", "18_secondary_referral.png"),
                ("Notifikasi", "/notif", "19_secondary_notif.png"),
                ("Work Life Assessment", "/Assessment", "20_secondary_assessment.png"),
                ("Timeline", "/home/timeline", "21_secondary_timeline.png"),
                ("Change Password", "/home/changepass", "22_secondary_changepass.png"),
                ("Redeem Poin", "/prize/redeem", "23_secondary_redeem.png"),
                ("Jumlah Poin", "/poin", "24_secondary_poin.png"),
                ("News", "/news", "25_secondary_news.png"),
                ("Klaim Support", "/klaim", "26_secondary_klaim.png"),
                ("Absensi", "/absence", "27_secondary_absence.png"),
            ]
            for s_label, s_route, s_shot in secondary_routes:
                page.goto(f"{BASE_URL}{s_route}", wait_until="domcontentloaded")
                page.wait_for_timeout(450)
                assert_mobile_health(page, f"Secondary {s_label}")
                sec_check = page.evaluate(
                    """() => {
                        const oldFab = Array.from(document.querySelectorAll('.floating-wrapper')).filter(n => getComputedStyle(n).display !== 'none').length;
                        const oldNav = Array.from(document.querySelectorAll('.icon-grid2')).filter(n => getComputedStyle(n).display !== 'none').length;
                        const hdr = document.querySelector('.main-header');
                        const hdrTop = (hdr && getComputedStyle(hdr).display !== 'none') ? Math.round(hdr.getBoundingClientRect().top) : 0;
                        return { oldFab, oldNav, hdrTop };
                    }"""
                )
                assert sec_check["oldFab"] == 0, f"Secondary {s_label}: legacy cartoon astronaut FAB leaked!"
                assert sec_check["oldNav"] == 0, f"Secondary {s_label}: legacy Scan QR bottom nav leaked!"
                assert sec_check["hdrTop"] == 0, f"Secondary {s_label}: unwanted top gap {sec_check['hdrTop']}px!"
                if s_route == "/klaim":
                    klaim_box_right = page.evaluate("() => { const b = document.querySelector('.content-box'); return b ? Math.round(b.getBoundingClientRect().right) : 0; }")
                    assert klaim_box_right <= 402, f"Klaim Support .content-box overflows viewport: right={klaim_box_right}px > 402px"
                set_hud(page, f"Secondary Figma: {s_label}")
                clean_shot(page, s_shot, full_page=False)

            page.set_viewport_size({"width": 390, "height": 844})
            for resp_route, resp_lbl in (
                ("/home", "Home 390x844"),
                ("/growthhub", "GrowthHub 390x844"),
                ("/quest", "Quest 390x844"),
                ("/growthhub/stats", "Stats 390x844"),
                ("/productivity/mobile", "Project 100 390x844"),
                ("/tryme", "Try Me 390x844"),
                ("/referral", "Referral 390x844"),
            ):
                page.goto(f"{BASE_URL}{resp_route}", wait_until="networkidle")
                page.wait_for_timeout(250)
                assert_mobile_health(page, resp_lbl)

            # Verify unified Figma Logout Confirmation Dialog (Cancel keeps session, Confirm logs out cleanly to /Login)
            page.set_viewport_size({"width": 402, "height": 874})
            page.goto(f"{BASE_URL}/home/profile", wait_until="domcontentloaded")
            page.wait_for_timeout(450)
            smooth_tap(page, "#mobBtnSignout", "Logout Dialog: Open Confirmation")
            page.wait_for_selector("#ccLogoutConfirmModal.is-open", timeout=3000)
            clean_shot(page, "28_logout_confirm_modal.png", full_page=False)
            smooth_tap(page, "#ccLogoutCancelBtn", "Logout Dialog: Cancel stays logged in")
            page.wait_for_timeout(250)
            assert "/home/profile" in page.url.lower(), "Cancel must keep user on /home/profile"
            assert page.locator("#ccLogoutConfirmModal.is-open").count() == 0, "Logout modal must close on Cancel"
            smooth_tap(page, "#mobBtnSignout", "Logout Dialog: Re-open & Confirm Logout")
            page.wait_for_selector("#ccLogoutConfirmModal.is-open", timeout=3000)
            page.click("#ccLogoutConfirmBtn")
            page.wait_for_url("**/Login**", timeout=15000, wait_until="domcontentloaded")
            assert "/login" in page.url.lower(), f"Expected redirect to /Login after logout confirm, got {page.url}"

        finally:
            context.close()
            browser.close()
            if created_polis_id:
                run_local_sql(f"DELETE FROM polis_answer WHERE answerID = {created_polis_id}")
            if created_fhc_id:
                run_local_sql(f"DELETE FROM checkfin_answer WHERE answerID = {created_fhc_id}")

    # Assert zero runtime/browser errors from redesigned screens (excluding untouched legacy login iCheck / AdminLTE highcharts CDN plugin noise)
    app_page_errors = [
        e for e in page_errors
        if "iCheck is not a function" not in e and "reading 'prototype'" not in e
    ]
    assert len(app_page_errors) == 0, f"Uncaught page errors in redesigned views: {app_page_errors}"
    assert len(http_500s) == 0, f"HTTP >=500 errors: {http_500s}"
    local_console_errs = [e for e in console_errors if ("127.0.0.1" in e or "localhost" in e) and "favicon" not in e.lower()]
    assert len(local_console_errs) == 0, f"Local console errors: {local_console_errs}"

    # Rename .webm & transcode to H.264 .mp4 with even-dimension pad + faststart
    webms = sorted(VIDEO_DIR.glob("*.webm"), key=lambda f: f.stat().st_mtime, reverse=True)
    assert webms, "Playwright did not produce a .webm video recording"
    final_webm = VIDEO_DIR / "connect_collaborate_figma_mobile_e2e.webm"
    if webms[0] != final_webm:
        if final_webm.exists():
            final_webm.unlink()
        webms[0].rename(final_webm)

    final_mp4 = VIDEO_DIR / "connect_collaborate_figma_mobile_e2e.mp4"
    subprocess.run(
        [
            FFMPEG_BIN, "-y", "-i", str(final_webm),
            "-vf", "pad=ceil(iw/2)*2:ceil(ih/2)*2",
            "-c:v", "libx264", "-pix_fmt", "yuv420p", "-movflags", "+faststart",
            str(final_mp4),
        ],
        check=True,
        capture_output=True,
    )
    assert final_mp4.exists() and final_mp4.stat().st_size > 10_000, "Transcoded MP4 missing or empty"
    probe = subprocess.run(
        [FFPROBE_BIN, "-v", "error", "-select_streams", "v:0", "-show_entries", "stream=codec_name,width,height", "-of", "csv=p=0", str(final_mp4)],
        check=True,
        capture_output=True,
        text=True,
    )
    assert "h264" in probe.stdout.lower(), f"Expected h264 stream, got: {probe.stdout}"


def test_desktop_adminlte_regression_all_hybrid_routes():
    """Verify Desktop (>=769px at 1280x800) renders unified Figma UI inside the shared left sidebar shell (with GrowthHub in sidebar) and hides mobile bottom dock."""
    creds = resolve_local_advisor("william.prawira.lim@gmail.com")
    php_error_sigs = [
        "Fatal error:",
        "Parse error:",
        "Uncaught Error:",
        "A PHP Error was encountered",
        "A Database Error Occurred",
        "Call to undefined",
    ]
    unified_desktop_routes = [
        ("/home", ".mobile-ai-layout", ".desktop-dashboard-layout"),
        ("/growthhub", ".gh-hero", None),
        ("/growthhub/job", ".job-hero", None),
        ("/growthhub/evolution", ".evo-hero", None),
        ("/growthhub/townhall", ".th-shell", None),
        ("/growthhub/stats", ".st-hero-card", None),
        ("/tryme", ".tm-hero", None),
        ("/home/profile", ".cc-prof-mobile-shell", ".cc-legacy-desktop-hidden"),
        ("/polis", ".cc-mobile-shell", ".cc-legacy-desktop-hidden"),
        ("/checkfin", ".cc-mobile-shell", ".cc-legacy-desktop-hidden"),
        ("/quest", ".cc-mobile-shell", ".cc-legacy-desktop-hidden"),
        ("/leaderboard", ".cc-lb-mobile-shell", ".cc-legacy-desktop-hidden"),
        ("/productivity", ".cc-prod-legacy-body", ".cc-prod-mobile-switcher"),
        ("/productivity?tab=p10000", ".cc-prod-mobile-p100", ".cc-prod-legacy-body"),
        ("/productivity/mobile", ".cc-p100-mobile-shell", ".cc-legacy-desktop-hidden"),
    ]
    page_errors = []
    http_500s = []

    with sync_playwright() as p:
        try:
            browser = p.chromium.launch(headless=True, channel="chrome")
        except Exception:
            browser = p.chromium.launch(headless=True)
        context = browser.new_context(viewport={"width": 1280, "height": 800})
        page = context.new_page()
        page.on("pageerror", lambda err: page_errors.append(f"{page.url} :: {err}"))
        page.on("response", lambda r: http_500s.append(f"{r.status} {r.url}") if r.status >= 500 else None)

        try:
            page.goto(f"{BASE_URL}/login/advisor", wait_until="domcontentloaded")
            page.fill('input[name="username"]', creds["username"])
            page.fill('input[name="password"]', creds["password"])
            page.click('button[type="submit"], input[type="submit"]')
            page.wait_for_load_state("domcontentloaded")
            page.wait_for_timeout(800)

            for route, active_sel, hidden_sel in unified_desktop_routes:
                page.goto(f"{BASE_URL}{route}", wait_until="domcontentloaded")
                page.wait_for_timeout(650)
                html = page.content()
                for sig in php_error_sigs:
                    assert sig not in html, f"Desktop {route}: PHP error '{sig}'"

                check = page.evaluate(
                    """([aSel, hSel]) => {
                        const sb = document.querySelector('.main-sidebar');
                        const ghLink = document.querySelector('.main-sidebar a#mn-growthhub');
                        const bnav = document.querySelector('.cc-bottom-nav-wrap');
                        const a = document.querySelector(aSel);
                        const h = hSel ? document.querySelector(hSel) : null;
                        const sbSt = sb ? window.getComputedStyle(sb) : null;
                        const bnavSt = bnav ? window.getComputedStyle(bnav) : null;
                        const aSt = a ? window.getComputedStyle(a) : null;
                        const hSt = h ? window.getComputedStyle(h) : null;
                        const aRect = a ? a.getBoundingClientRect() : null;
                        const overflow = document.documentElement.scrollWidth - window.innerWidth;
                        return {
                            sbVisible: !!(sb && sbSt && sbSt.display !== 'none' && sb.getBoundingClientRect().width >= 80),
                            hasGhMenu: !!ghLink,
                            bnavHidden: !bnav || (bnavSt && bnavSt.display === 'none'),
                            aExists: !!a,
                            aDisplay: aSt ? aSt.display : null,
                            aHeight: aRect ? aRect.height : 0,
                            hDisplay: hSt ? hSt.display : null,
                            overflow,
                        };
                    }""",
                    [active_sel, hidden_sel],
                )
                assert check["sbVisible"], f"Desktop {route}: unified left sidebar .main-sidebar not visible!"
                assert check["hasGhMenu"], f"Desktop {route}: GrowthHub link (#mn-growthhub) missing from left sidebar!"
                assert check["bnavHidden"], f"Desktop {route}: mobile bottom nav leaked on desktop!"
                assert check["aExists"], f"Desktop {route}: missing unified Figma container {active_sel}"
                assert check["aDisplay"] != "none", f"Desktop {route}: unified Figma container {active_sel} is hidden"
                assert check["aHeight"] > 80, f"Desktop {route}: unified Figma container {active_sel} collapsed (height={check['aHeight']})"
                if hidden_sel:
                    assert check["hDisplay"] in (None, "none"), f"Desktop {route}: legacy container {hidden_sel} leaked (display={check['hDisplay']})"
                assert check["overflow"] <= 2, f"Desktop {route}: horizontal overflow {check['overflow']}px at 1280x800"
                if route in ("/home", "/growthhub"):
                    logo_top = page.evaluate("() => { const img = document.querySelector('.main-header .logo-lg img'); return img ? Math.round(img.getBoundingClientRect().top) : -1; }")
                    assert 0 <= logo_top <= 24, f"Desktop {route} logo has unwanted top gap: logoTop={logo_top}px (expected <= 24px)"
        finally:
            context.close()
            browser.close()

    app_page_errors = [
        e for e in page_errors
        if "iCheck is not a function" not in e and "reading 'prototype'" not in e
    ]
    assert len(app_page_errors) == 0, f"Desktop uncaught JS errors: {app_page_errors}"
    assert len(http_500s) == 0, f"Desktop HTTP >=500 errors: {http_500s}"
