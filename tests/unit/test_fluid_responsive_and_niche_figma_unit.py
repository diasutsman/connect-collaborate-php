import re
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
PHP_BIN = r"D:\xampp\php\php.exe"


def test_all_modified_niche_and_responsive_php_files_valid_and_zero_bom():
    files = [
        "application/views/Absence_view.php",
        "application/views/Add_alteration_view.php",
        "application/views/Add_partnership_view.php",
        "application/views/Add_prospect_view.php",
        "application/views/Change_pass_view.php",
        "application/views/Checkfinresult_view2.php",
        "application/views/Client_view.php",
        "application/views/Daftar_view.php",
        "application/views/Forgot_view.php",
        "application/views/Generate_link_view.php",
        "application/views/Generate_view.php",
        "application/views/Guest_view.php",
        "application/views/Has_klaim_view.php",
        "application/views/Home_connect_ai.php",
        "application/views/Klaim_view.php",
        "application/views/Leaderboard_view.php",
        "application/views/Market_checkfin_view.php",
        "application/views/Market_research_view.php",
        "application/views/News_detail_view.php",
        "application/views/News_view.php",
        "application/views/Partnership_view.php",
        "application/views/Polis_review_view.php",
        "application/views/Polis_view.php",
        "application/views/Polisresult_view.php",
        "application/views/Polisresult_view2.php",
        "application/views/Presence_view.php",
        "application/views/Privacypolicy.php",
        "application/views/Prize_view.php",
        "application/views/Productivity_mobile_view.php",
        "application/views/Productivity_view.php",
        "application/views/Profile_view.php",
        "application/views/Redeem_view.php",
        "application/views/Reviewadvisor_view.php",
        "application/views/Submit_view.php",
        "application/views/Timeline_view.php",
        "application/views/View_klaim_answer.php",
        "application/views/includes/advisor-dialog.php",
        "application/views/includes/api-dialog.php",
        "application/views/includes/cc_figma_success_card.php",
        "application/views/includes/cc_home_mobile_shell.php",
        "application/views/includes/cc_project100_mobile.php",
        "application/views/includes/tab_project.php",
    ]
    for rel in files:
        p = ROOT / rel
        assert p.exists(), f"Missing file: {rel}"
        raw = p.read_bytes()
        assert not raw.startswith(b"\xef\xbb\xbf"), f"UTF-8 BOM detected in {rel}"
        lint = subprocess.run([PHP_BIN, "-l", str(p)], capture_output=True, text=True, timeout=20)
        assert lint.returncode == 0, f"PHP syntax error in {rel}: {lint.stdout} {lint.stderr}"
        text = raw.decode("utf-8", errors="ignore")
        assert "logo_triangle_red.png" not in text, f"Forbidden triangle logo in {rel}"


def test_no_hardcoded_430px_or_480px_outer_shell_caps():
    tokens = (ROOT / "dist/css/cc-figma-tokens.css").read_text(encoding="utf-8")
    m_app = re.search(r"\.cc-app\s*\{[^}]+\}", tokens)
    assert m_app and "max-width: 430px" not in m_app.group(0), ".cc-app still hardcodes max-width: 430px"

    p100 = (ROOT / "application/views/includes/cc_project100_mobile.php").read_text(encoding="utf-8")
    assert "max-width: 430px" not in p100, "cc_project100_mobile.php still hardcodes max-width: 430px"

    hm = (ROOT / "application/views/includes/cc_home_mobile_shell.php").read_text(encoding="utf-8")
    assert "max-width: 430px" not in hm, "cc_home_mobile_shell.php still hardcodes max-width: 430px"

    succ = (ROOT / "application/views/includes/cc_figma_success_card.php").read_text(encoding="utf-8")
    m_succ = re.search(r"\.cc-succ-main\s*\{[^}]+\}", succ)
    assert m_succ and "max-width: 480px" not in m_succ.group(0), ".cc-succ-main still hardcodes max-width: 480px"

    prof = (ROOT / "application/views/Profile_view.php").read_text(encoding="utf-8")
    assert "width: 200px !important;" not in prof, "Profile_view.php still locks .form-control to 200px"

    home_ai = (ROOT / "application/views/Home_connect_ai.php").read_text(encoding="utf-8")
    assert ".content-wrapper { margin-left: 220px !important; }" not in home_ai, (
        "Home_connect_ai.php still overrides iPad sidebar margin to 220px"
    )


def test_polis_highcharts_safe_numeric_js_casting_and_fallback():
    pr2 = (ROOT / "application/views/Polisresult_view2.php").read_text(encoding="utf-8")
    for field in (
        "cc_pr_biaya_hidup",
        "cc_pr_cicilan_rumah",
        "cc_pr_cicilan_mobil",
        "cc_pr_cicilan_gadget",
        "cc_pr_cicilan_lainnya",
        "cc_pr_biaya_anak",
        "cc_pr_biaya_ortu",
        "cc_pr_biaya_lainnya",
    ):
        assert f"${field}" in pr2, f"Polisresult_view2.php missing safe cast variable ${field}"
        assert f"json_encode(${field})" in pr2, f"Polisresult_view2.php missing json_encode(${field})"

    assert "typeof Highcharts !== 'undefined'" in pr2, "Polisresult_view2.php must guard Highcharts availability"
    assert "ccRenderGauge" in pr2, "Polisresult_view2.php must provide inline SVG gauge fallback when Highcharts fails"
    assert "Highcharts.charts && Highcharts.charts[0]" in pr2, "Polisresult_view2.php setInterval must guard Highcharts.charts"

    body_close = pr2.lower().rfind("</body>")
    hc_script = pr2.find("code.highcharts.com/highcharts.js")
    assert body_close != -1 and hc_script != -1 and hc_script < body_close, (
        "Polisresult_view2.php Highcharts scripts must be inside <body> before </body>"
    )

    for rel in ("application/views/Polisresult_view.php", "application/views/Polis_view.php"):
        txt = (ROOT / rel).read_text(encoding="utf-8")
        assert "json_encode((float) round((float)$up, 2))" in txt, f"{rel} must safely json_encode $up"
        assert "json_encode((float) round((float)$up_kritis, 2))" in txt, f"{rel} must safely json_encode $up_kritis"


def test_single_bottom_nav_and_public_views_suppress_advisor_nav():
    for rel in (
        "application/views/Leaderboard_view.php",
        "application/views/Productivity_mobile_view.php",
    ):
        txt = (ROOT / rel).read_text(encoding="utf-8")
        nav_pos = txt.find("$cc_has_custom_figma_nav = true;")
        footer_pos = txt.find('include "includes/footer.php"')
        assert nav_pos != -1 and footer_pos != -1 and nav_pos < footer_pos, (
            f"{rel} must set $cc_has_custom_figma_nav = true before includes/footer.php"
        )

    prod = (ROOT / "application/views/Productivity_view.php").read_text(encoding="utf-8")
    p_nav_pos = prod.find("$cc_has_custom_figma_nav = true;")
    p_footer_pos = prod.find('include "includes/footer.php"')
    assert p_nav_pos != -1 and p_footer_pos != -1 and p_nav_pos < p_footer_pos
    assert "!empty($isMobileP100)" in prod

    for rel in (
        "application/views/Checkfinresult_view2.php",
        "application/views/Polisresult_view2.php",
        "application/views/Polis_review_view.php",
        "application/views/Market_checkfin_view.php",
    ):
        txt = (ROOT / rel).read_text(encoding="utf-8")
        assert "$cc_has_custom_figma_nav = true;" in txt, f"Public view {rel} must suppress logged-in Advisor bottom nav"
        assert "cc-public-figma.css" in txt, f"Public view {rel} missing cc-public-figma.css"
        assert "cc-pub-hero" in txt, f"Public view {rel} missing .cc-pub-hero Figma header"

    priv = (ROOT / "application/views/Privacypolicy.php").read_text(encoding="utf-8")
    assert "/cdn-cgi/" not in priv, "Privacypolicy.php still references dead Cloudflare /cdn-cgi/ asset"
    assert "mailto:ricia.albert@bertubi.com" in priv, "Privacypolicy.php missing plain mailto contact link"

    cf2 = (ROOT / "application/views/Checkfinresult_view2.php").read_text(encoding="utf-8")
    assert cf2.count('href="#shareDialog"') == 1, "Checkfinresult_view2.php should render a single Share button in hero"
    assert 'data-target="#shareDialog"' not in cf2, "Checkfinresult_view2.php still has duplicate inner Share button"


def test_niche_views_and_theme_invariants():
    guest = (ROOT / "application/views/Guest_view.php").read_text(encoding="utf-8")
    assert "Lorem Ipsum" not in guest, "Guest_view still contains Lorem Ipsum placeholder"
    assert "loginAsGuest" in guest and 'id="login_form"' in guest

    mob = (ROOT / "dist/css/cc-figma-mobile-theme.css").read_text(encoding="utf-8")
    assert ".wrapper .hero-unit:not(.backgroundpoin)" in mob, "Mobile hero-unit rule must not override .backgroundpoin"
    assert "display: table !important;" in mob, "Mobile DataTable must use display: table to avoid 60% empty collapse"
    assert "td.dataTables_empty ~ td" in mob, "Mobile theme must hide FooTable phantom sibling cells on empty DataTables"
    assert "body:has(.cc-prod-mobile-p100) .cc-secondary-bottom-nav" in mob
    assert "body:has(.cc-p100-mobile-shell) .cc-secondary-bottom-nav" in mob

    desk = (ROOT / "dist/css/cc-figma-desktop-theme.css").read_text(encoding="utf-8")
    assert "margin-left: 260px !important;" in desk, "Desktop sidebar offset must align to 260px rail"
    assert ".content-wrapper > form > .content" in desk, "Form-wrapped desktop pages need fluid content padding"
    assert "padding-right: 26px !important;" in desk, "Desktop DataTables sort arrows need right padding"
    assert ".content-wrapper .nav-tabs-custom > div > .nav-tabs" in desk, (
        "Desktop theme must style wrapped overflow-x nav-tabs containers"
    )

    forms_css = (ROOT / "dist/css/cc-figma-forms.css").read_text(encoding="utf-8")
    assert ":not(.d_none):not(.file-input)" in forms_css, "cc-figma-forms.css must not unhide .d_none/.file-input uploads"

    for rel in ("application/views/Klaim_view.php", "application/views/Daftar_view.php"):
        txt = (ROOT / rel).read_text(encoding="utf-8")
        assert "flex-wrap: wrap;" in txt, f"{rel} .choice must allow wrapping on tablet 820px"
        assert "padding-right: 80px !important;" not in txt, f"{rel} still has legacy right-edge 80px padding clipping"

    redeem = (ROOT / "application/views/Redeem_view.php").read_text(encoding="utf-8")
    assert "#BD0306" in redeem and ".prizeDiv" in redeem, "Redeem_view.php must style crimson nav arrows and prize cards"

    pub_css = ROOT / "dist/css/cc-public-figma.css"
    pub_txt = pub_css.read_text(encoding="utf-8")
    assert pub_css.exists() and pub_css.stat().st_size > 2000
    assert "body.cc-pub-result .wrapper .hero-unit:not(.backgroundpoin)" in pub_txt
    for rel in (
        "application/views/Privacypolicy.php",
        "application/views/Presence_view.php",
        "application/views/Checkfinresult_view2.php",
        "application/views/Polisresult_view2.php",
        "application/views/Polis_review_view.php",
        "application/views/Market_checkfin_view.php",
    ):
        txt = (ROOT / rel).read_text(encoding="utf-8")
        assert "cc-public-figma.css" in txt, f"{rel} missing cc-public-figma.css"


def test_no_preview_role_backdoor_in_application():
    home_ctrl = ROOT / "application/controllers/Home.php"
    assert home_ctrl.exists(), "Missing application/controllers/Home.php"
    raw = home_ctrl.read_bytes()
    assert not raw.startswith(b"\xef\xbb\xbf"), "UTF-8 BOM detected in Home.php"
    lint = subprocess.run([PHP_BIN, "-l", str(home_ctrl)], capture_output=True, text=True, timeout=20)
    assert lint.returncode == 0, f"PHP syntax error in Home.php: {lint.stdout} {lint.stderr}"

    offenders = []
    for p in (ROOT / "application").rglob("*.php"):
        txt = p.read_text(encoding="utf-8", errors="ignore")
        for forbidden in ("preview_role", "cc_nav_position_override"):
            if forbidden in txt:
                offenders.append(f"{p.relative_to(ROOT)}:{forbidden}")
    assert not offenders, f"Forbidden local preview backdoor found in application/: {offenders}"
