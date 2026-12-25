"""Layer 1 Unit Tests: Verify all 65 extracted Figma assets, exact live Figma MCP CSS tokens, typography head, and view asset references."""
import re
from pathlib import Path

REPO = Path(__file__).resolve().parents[2]
FIGMA_IMG_DIR = REPO / "dist" / "img" / "figma"
TOKENS_CSS = REPO / "dist" / "css" / "cc-figma-tokens.css"
FIGMA_HEAD = REPO / "application" / "views" / "includes" / "cc_figma_head.php"
VIEWS_DIR = REPO / "application" / "views"

REQUIRED_TOKENS = [
    "--cc-red-primary: #BD0306",
    "--cc-red-bright: #E22528",
    "--cc-red-vivid: #FF4043",
    "--cc-grad-cta: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%)",
    "--cc-grad-pill: linear-gradient(196deg, #FF4043 8%, #BD0306 68.6%)",
    "--cc-grad-tab-pill: linear-gradient(228deg, #FF4043 18.3%, #BD0306 50.4%)",
    "--cc-grad-reward: linear-gradient(223deg, #FF4043 17.8%, #BD0306 38.2%, #560002 59.5%)",
    "--cc-grad-project: linear-gradient(125.5deg, #FF4043 10.2%, #BD0306 39.1%, #680002 74.8%)",
    "--cc-grad-silver: linear-gradient(186.06deg, #F2F2F2 0.66%, #C8C8C8 56.31%)",
    "--cc-grad-yellow: linear-gradient(274.5deg, #FFEB85 3.22%, #F8CA12 61.69%)",
    "--cc-grad-ice-card: linear-gradient(180deg, #FFFFFF 0%, #EEF8FF 100%)",
    "--cc-grad-page: linear-gradient(169.18deg, #FFFFFF 60.95%, #F2F2F2 100%)",
    "--cc-shadow-card: -1px 2px 8.9px -1px rgba(0, 0, 0, 0.25)",
    "--cc-shadow-nav: 0 -14px 44.8px -4px rgba(0, 0, 0, 0.15)",
]


def test_figma_png_assets_present_and_valid():
    pngs = sorted(FIGMA_IMG_DIR.glob("*.png"))
    assert len(pngs) == 71, f"Expected 71 Figma PNG assets (69 base + 2 WLA), found {len(pngs)}"
    for p in pngs:
        header = p.read_bytes()[:8]
        assert header == b"\x89PNG\r\n\x1a\n", f"Invalid PNG header: {p.name}"
        assert p.stat().st_size > 200, f"Suspiciously tiny PNG: {p.name}"


def test_figma_tokens_css_exact_values():
    css = TOKENS_CSS.read_text(encoding="utf-8")
    for token in REQUIRED_TOKENS:
        assert token in css, f"Missing exact Figma MCP token in cc-figma-tokens.css: {token}"

    # Verify exact Figma bottom-nav Inter 8px Regular 400 and shadow-free FAB
    nav_item_block = re.search(r"\.cc-nav-item\s*\{([^}]+)\}", css)
    assert nav_item_block, "Missing .cc-nav-item rule in cc-figma-tokens.css"
    nav_css = nav_item_block.group(1)
    assert "font-family: var(--cc-font-nav)" in nav_css
    assert "font-size: 8px" in nav_css
    assert "font-weight: 400" in nav_css

    center_lbl_block = re.search(r"\.cc-nav-center-label\s*\{([^}]+)\}", css)
    assert center_lbl_block, "Missing .cc-nav-center-label rule in cc-figma-tokens.css"
    assert "font-family: var(--cc-font-nav)" in center_lbl_block.group(1)
    assert "font-size: 8px" in center_lbl_block.group(1)
    assert "font-weight: 400" in center_lbl_block.group(1)

    fab_block = re.search(r"\.cc-nav-center-fab\s*\{([^}]+)\}", css)
    assert fab_block and "box-shadow: none" in fab_block.group(1), "FAB must have box-shadow: none per Figma spec"


def test_figma_head_loads_montserrat_900_and_inter():
    head_php = FIGMA_HEAD.read_text(encoding="utf-8")
    assert "Inter:wght@400" in head_php, "cc_figma_head.php must load Inter weight 400"
    assert "Montserrat:" in head_php and "0,900" in head_php, "cc_figma_head.php must load Montserrat 0,900 (Black)"
    assert "cc-figma-tokens.css" in head_php


def test_every_figma_img_referenced_in_views_exists():
    pattern = re.compile(r"dist/img/figma/([A-Za-z0-9_\-]+\.png)")
    checked = 0
    for php_file in list(VIEWS_DIR.glob("*.php")) + list((VIEWS_DIR / "includes").glob("*.php")):
        text = php_file.read_text(encoding="utf-8", errors="ignore")
        for match in pattern.findall(text):
            checked += 1
            target = FIGMA_IMG_DIR / match
            assert target.exists(), f"{php_file.name} references missing asset: {match}"
    assert checked >= 20, f"Expected >=20 Figma asset references across views, found {checked}"


def test_no_drifted_pre_mcp_gradient_stops_in_views():
    """Ensure all redesigned Figma views consume exact live Figma MCP gradient tokens rather than pre-MCP drifted stops."""
    drifted_patterns = [
        "linear-gradient(196deg, #FF4043 12%, #BD0306 78%)",
        "linear-gradient(223deg, #FF4043 10%, #BD0306 52%, #560002 94%)",
        "linear-gradient(310deg, #E22528",
        "linear-gradient(310deg, #FFEB85",
    ]
    for php_file in list(VIEWS_DIR.glob("*.php")) + list((VIEWS_DIR / "includes").glob("*.php")):
        text = php_file.read_text(encoding="utf-8", errors="ignore")
        for pat in drifted_patterns:
            assert pat not in text, f"{php_file.name} still contains drifted pre-MCP gradient '{pat}' instead of CSS token"


def test_no_triangle_logo_referenced_in_views():
    """Stakeholder mandate: Connect logo must remain the original logo (logo_red.png / logo_white.png), never triangle."""
    for php_file in list(VIEWS_DIR.glob("*.php")) + list((VIEWS_DIR / "includes").glob("*.php")):
        text = php_file.read_text(encoding="utf-8", errors="ignore")
        assert "logo_triangle_red.png" not in text, (
            f"{php_file.name} still references disallowed triangle logo (logo_triangle_red.png); "
            "use dist/img/logo_red.png or dist/img/logo_white.png instead."
        )


def test_modal_and_input_box_sizing_invariants():
    """Guard against content-box input overflow inside .cc-modal-sheet portals rendered outside .cc-app."""
    css = TOKENS_CSS.read_text(encoding="utf-8")
    assert ".cc-modal-backdrop" in css and ".cc-modal-sheet *" in css, (
        "cc-figma-tokens.css must scope box-sizing: border-box to .cc-modal-backdrop and .cc-modal-sheet descendants"
    )
    input_block = re.search(r"\.cc-input-pill,\s*\.cc-select-pill\s*\{([^}]+)\}", css)
    assert input_block, "Missing .cc-input-pill, .cc-select-pill block in cc-figma-tokens.css"
    blk = input_block.group(1)
    assert "box-sizing: border-box" in blk, ".cc-input-pill must explicitly set box-sizing: border-box"
    assert "max-width: 100%" in blk, ".cc-input-pill must explicitly cap max-width: 100%"


def test_bottom_nav_stays_scan_qr_and_favicons_present():
    """Stakeholder mandate: bottom nav center FAB must remain Scan QR (never Connect AI), and every page must load favicon."""
    nav_php = (VIEWS_DIR / "includes" / "cc_bottom_nav.php").read_text(encoding="utf-8")
    assert "$cc_center_label = 'Scan QR';" in nav_php, "cc_bottom_nav.php center FAB must stay Scan QR"
    assert "'Connect AI'" not in nav_php, "cc_bottom_nav.php must never switch center FAB to Connect AI"
    assert "$cc_slot5_label = 'Profile';" in nav_php, "cc_bottom_nav.php slot 5 must stay Profile"
    assert "base_url('home/profile')" in nav_php, "cc_bottom_nav.php slot 5 must link to home/profile"

    head_php = FIGMA_HEAD.read_text(encoding="utf-8")
    inc_php = (VIEWS_DIR / "includes" / "include_js_css.php").read_text(encoding="utf-8")
    assert 'rel="icon"' in head_php and "dist/img/logo_red.png" in head_php, "cc_figma_head.php must include favicon"
    assert 'rel="icon"' in inc_php and "dist/img/logo_red.png" in inc_php, "include_js_css.php must include favicon"
    assert (REPO / "favicon.ico").exists() and (REPO / "favicon.ico").stat().st_size > 100, "Root favicon.ico missing"

    for php_file in sorted(VIEWS_DIR.glob("*.php")):
        txt = php_file.read_text(encoding="utf-8", errors="ignore")
        if "<head" not in txt.lower():
            continue
        has_favicon = (
            "include_js_css.php" in txt
            or "cc_figma_head.php" in txt
            or "shortcut icon" in txt.lower()
            or 'rel="icon"' in txt.lower()
        )
        assert has_favicon, f"{php_file.name} has <head> but lacks favicon include or <link rel='icon'>"


def test_home_mascot_and_growthhub_gender_avatars_wired():
    """Verify Connect AI mascots on Home & Try Me and transparent gender-switched avatars on GrowthHub hero banners."""
    for name in ("home_connect_ai_mascot.png", "tryme_mascot_thinking.png", "growthhub_avatar_male.png", "growthhub_avatar_female.png"):
        p = FIGMA_IMG_DIR / name
        assert p.exists() and p.stat().st_size > 10000, f"Missing or tiny asset: {name}"

    for rel in ("Home_connect_ai.php", "includes/cc_home_mobile_shell.php"):
        txt = (VIEWS_DIR / rel).read_text(encoding="utf-8")
        assert "home_connect_ai_mascot.png" in txt, f"{rel} must use home_connect_ai_mascot.png"

    tryme_txt = (VIEWS_DIR / "Tryme_view.php").read_text(encoding="utf-8")
    assert "tryme_mascot_thinking.png" in tryme_txt, "Tryme_view.php must use tryme_mascot_thinking.png"
    assert "tryme_man_cutout.png" not in tryme_txt, "Tryme_view.php must replace tryme_man_cutout.png with thinking mascot"

    for rel in ("Growthhub_view.php", "Growthhub_job_view.php", "Growthhub_evolution_view.php", "Growthhub_stats_view.php"):
        txt = (VIEWS_DIR / rel).read_text(encoding="utf-8")
        assert "growthhub_avatar_female.png" in txt, f"{rel} must use growthhub_avatar_female.png for female users"
        assert "growthhub_avatar_male.png" in txt, f"{rel} must use growthhub_avatar_male.png for male users"
        assert "growthhub_sunrise_bg.png" not in txt, f"{rel} must not use old growthhub_sunrise_bg.png (had baked-in male avatar)"
        assert "stats_growth_banner.png" not in txt, f"{rel} must not use old stats_growth_banner.png (had baked-in male avatar)"


def test_tryme_start_now_unlimited_leadership_back_buttons_and_desktop_parity():
    """Verify Unlimited Case Start Now CTA, Unlimited Leadership mode, decoupled Back buttons, and Desktop sidebar parity."""
    tm = (VIEWS_DIR / "Tryme_view.php").read_text(encoding="utf-8")
    for token in (
        'id="btnStartUnlimitedCase"',
        'id="tmCardUnlimitedLeadership"',
        'id="tmScreen-leadership"',
        'id="btnStartUnlimitedLeadership"',
        "LEADERSHIP_BANK",
        "Leadership Coaching",
        "Start Now",
    ):
        assert token in tm, f"Tryme_view.php missing required token: {token}"

    for rel in (
        "Growthhub_stats_view.php",
        "Growthhub_job_view.php",
        "Growthhub_evolution_view.php",
        "includes/cc_townhall_body.php",
        "Quest_view.php",
    ):
        txt = (VIEWS_DIR / rel).read_text(encoding="utf-8")
        assert 'class="cc-back-btn"' in txt, f"{rel} must render standalone .cc-back-btn"
        assert 'logo_red.png' not in txt, f"{rel} must remove logo_red.png from back-button header"

    nav = (VIEWS_DIR / "includes" / "navigation.php").read_text(encoding="utf-8")
    for nav_id in (
        'id="mn-growthhub"',
        'id="mn-gh-stats"',
        'id="mn-gh-job"',
        'id="mn-gh-quest"',
        'id="mn-gh-townhall"',
        'id="mn-scan-qr"',
        'id="mn-tryme"',
        'id="mn-project100"',
        'id="mn-profile"',
        'id="mn-timeline"',
        'id="mn-changepass"',
        'id="btnToggleGhNav"',
        'id="ccGhSubmenu"',
    ):
        assert nav_id in nav, f"navigation.php missing Desktop parity item {nav_id}"

    desk_css = (REPO / "dist" / "css" / "cc-figma-desktop-theme.css").read_text(encoding="utf-8")
    assert "body.sidebar-mini.sidebar-collapse .wrapper > .main-sidebar" in desk_css
    assert ".cc-gh-submenu" in desk_css

    home_ai = (VIEWS_DIR / "Home_connect_ai.php").read_text(encoding="utf-8")
    assert 'id="homeDaily4Section"' in home_ai, "Home_connect_ai.php must render Daily 4 section"
    assert "Small habits. Big impact." in home_ai, "Home_connect_ai.php Daily 4 subtitle missing"
    assert "growthhub/toggle_habit" in home_ai, "Home_connect_ai.php Daily 4 must sync live via growthhub/toggle_habit"
    assert 'id="aiInsightMobile"' not in home_ai, "Home_connect_ai.php must replace duplicate Insight Cepat with Daily 4"


def test_global_figma_form_controls_loaded_with_caret_and_focus():
    """Legacy forms must load cc-figma-forms.css with visible red caret, outlined field, and focus ring."""
    css = (REPO / "dist" / "css" / "cc-figma-forms.css").read_text(encoding="utf-8")
    for token in (
        "caret-color: var(--cc-field-caret) !important",
        "--cc-field-caret: #000000",
        "--cc-field-focus: #BD0306",
        "border: 1.5px solid var(--cc-field-border)",
        "border-radius: var(--cc-field-radius)",
        "box-shadow: 0 0 0 3px var(--cc-field-ring)",
        "::placeholder",
        ":not(.cc-app *)",
    ):
        assert token in css, f"cc-figma-forms.css missing: {token}"
    inc = (VIEWS_DIR / "includes" / "include_js_css.php").read_text(encoding="utf-8")
    assert inc.index("cc-figma-desktop-theme.css") < inc.index("cc-figma-forms.css"), "cc-figma-forms.css must load after the desktop theme"
    tokens_css = (REPO / "dist" / "css" / "cc-figma-tokens.css").read_text(encoding="utf-8")
    assert "caret-color: #000000" in tokens_css


def test_bottom_nav_training_slot_and_deduped_utility_drawer():
    """Slot 2 of bottom nav must be Training (/home/timeline); top-right utility drawer must not duplicate Scan QR, Project 100, or Training."""
    nav = (VIEWS_DIR / "includes" / "cc_bottom_nav.php").read_text(encoding="utf-8")
    assert "base_url('home/timeline')" in nav
    assert 'data-nav="training"' in nav
    assert "<span>Training</span>" in nav
    assert 'data-nav="growthhub"' not in nav

    home = (VIEWS_DIR / "Home_connect_ai.php").read_text(encoding="utf-8")
    drawer_start = home.index('id="ccUtilityDrawer"')
    drawer_end = home.index('<?php include "includes/footer.php"; ?>', drawer_start)
    drawer_html = home[drawer_start:drawer_end]
    for removed in ("Scan QR", "Project 100", "Training / Timeline", "btnUtilScanQr"):
        assert removed not in drawer_html, f"Duplicate item still in #ccUtilityDrawer: {removed}"
    for kept in ("Notifikasi", "Redeem Poin", "Invite / Referral", "Profil Saya", "Ubah Password", "Logout"):
        assert kept in drawer_html, f"Missing expected item in #ccUtilityDrawer: {kept}"

    role_shell = (VIEWS_DIR / "includes" / "cc_home_mobile_shell.php").read_text(encoding="utf-8")
    r_start = role_shell.index('id="ccRoleUtilDrawer"')
    r_end = role_shell.index("<script>", r_start)
    role_drawer = role_shell[r_start:r_end]
    assert "Scan QR" not in role_drawer
    assert "Training / Timeline" not in role_drawer


def test_bottom_nav_safe_area_and_fab_no_overlap_invariants():
    """Guard against Android 15/Z Fold 5 giant bottom white gap, safe-area crush, and FAB label overlap."""
    tokens_css = TOKENS_CSS.read_text(encoding="utf-8")
    mobile_css = (REPO / "dist" / "css" / "cc-figma-mobile-theme.css").read_text(encoding="utf-8")

    for name, css in (("cc-figma-tokens.css", tokens_css), ("cc-figma-mobile-theme.css", mobile_css)):
        wrap_m = re.search(r"\.cc-bottom-nav-wrap\s*\{([^}]+)\}", css)
        assert wrap_m, f"{name}: missing .cc-bottom-nav-wrap block"
        wrap_css = wrap_m.group(1)
        assert "height: auto" in wrap_css, f"{name}: .cc-bottom-nav-wrap must use height: auto (not fixed 76px)"
        assert "--cc-nav-safe-bottom" in wrap_css, f"{name}: must use capped --cc-nav-safe-bottom variable"
        assert "min(env(safe-area-inset-bottom, 0px), 16px)" in wrap_css, (
            f"{name}: safe-area fallback must be capped at 16px to prevent 48-60px Android 15 white gap"
        )
        assert "text-size-adjust: 100%" in wrap_css, f"{name}: missing text-size-adjust guard"

        fab_m = re.search(r"\.cc-nav-center-fab\s*\{([^}]+)\}", css)
        assert fab_m, f"{name}: missing .cc-nav-center-fab block"
        fab_css = fab_m.group(1)
        assert "position: relative" in fab_css, f"{name}: .cc-nav-center-fab must stay in flex flow (position: relative)"
        assert "top: -34px" not in fab_css, f"{name}: remove legacy top: -34px that overlaps Scan QR text"

    nav_php = (VIEWS_DIR / "includes" / "cc_bottom_nav.php").read_text(encoding="utf-8")
    assert 'href="javascript:void(0)<?php' not in nav_php, "cc_bottom_nav.php center link must not concatenate javascript:void(0) with URL"
    assert "--cc-nav-safe-bottom', '0px'" in nav_php, "cc_bottom_nav.php must zero --cc-nav-safe-bottom on Android to prevent Z Fold 5 white gap"

    inc_php = (VIEWS_DIR / "includes" / "include_js_css.php").read_text(encoding="utf-8")
    assert "Inter:wght@400" in inc_php, "include_js_css.php must load Inter font for secondary-page bottom nav"
    assert "viewport-fit=contain" in inc_php, "include_js_css.php must use viewport-fit=contain to prevent Android 15 3-button nav ghost gap"
    assert "filemtime(FCPATH . 'dist/css/cc-figma-mobile-theme.css')" in inc_php, "cc-figma-mobile-theme.css must cache-bust via filemtime"

    head_php = (VIEWS_DIR / "includes" / "cc_figma_head.php").read_text(encoding="utf-8")
    assert "viewport-fit=contain" in head_php, "cc_figma_head.php must use viewport-fit=contain"
