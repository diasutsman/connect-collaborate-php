import base64
import http.cookiejar
import json
import re
import subprocess
import urllib.parse
import urllib.request

BASE = "http://127.0.0.1/connect-collaborate"
PHP_BIN = r"D:\xampp\php\php.exe"


def _sample_ids():
    php = r"""
    $db = new mysqli('localhost','root','','advisor_portal_db');
    $out = [];
    foreach (['checkfin_id'=>'checkfin_answer','polis_id'=>'polis_answer','klaim_id'=>'klaim_answer'] as $k=>$t) {
        $pk = $db->query("SHOW KEYS FROM `$t` WHERE Key_name='PRIMARY'")->fetch_assoc()['Column_name'];
        $r = $db->query("SELECT `$pk` id FROM `$t` ORDER BY `$pk` DESC LIMIT 1")->fetch_assoc();
        $out[$k] = $r ? $r['id'] : '';
    }
    echo json_encode($out);
    """
    return json.loads(subprocess.check_output([PHP_BIN, "-r", php], text=True))


def _login_session():
    cj = http.cookiejar.CookieJar()
    opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))
    opener.open(f"{BASE}/login/advisor", timeout=15).read()
    form = urllib.parse.urlencode({"username": "demo_video", "password": "Demo1234!"}).encode("utf-8")
    resp = opener.open(urllib.request.Request(f"{BASE}/Login/confirm", data=form, method="POST"), timeout=15)
    assert resp.status == 200
    return opener


def test_public_niche_figma_pages_preserve_functionality():
    ids = _sample_ids()
    ref_fin = base64.b64encode(str(ids["checkfin_id"]).encode("utf-8")).decode("ascii")
    ref_rvw = base64.b64encode(str(ids["polis_id"]).encode("utf-8")).decode("ascii")
    checks = [
        (
            "/login/guest",
            ["cc-guest-card", 'id="login_form"', "Saya ingin tahu", "Saya telah", "loginAsGuest"],
            ["Lorem Ipsum", "logo_triangle_red.png"],
        ),
        (
            "/login/privacypolicy",
            ["cc-pub-doc-card", "Privacy Policy", "Definitions and key terms", "mailto:ricia.albert@bertubi.com"],
            ["/cdn-cgi/", "logo_triangle_red.png"],
        ),
        (
            "/login/forgot",
            ['action="http://127.0.0.1/connect-collaborate/Login/confirm_forgot"', 'name="username"', 'name="captcha"'],
            ["Montserrat Subrayada", "logo_triangle_red.png"],
        ),
        (
            f"/globals/view_result?id={ids['checkfin_id']}",
            ["cc-pub-hero", "Financial Check Up", 'id="shareDialog"', "checkfinresult.js"],
            ['data-target="#shareDialog"', '<div class="cc-secondary-bottom-nav">', "logo_triangle_red.png"],
        ),
        (
            f"/globals/result_fin?ref={ref_fin}",
            ["cc-pub-hero", "Financial Check Up", 'id="shareDialog"'],
            ['data-target="#shareDialog"', '<div class="cc-secondary-bottom-nav">'],
        ),
        (
            f"/globals/view_review?id={ids['polis_id']}",
            ["cc-pub-hero", "Review Polis", "Nilai Ekonomi", "UP Jiwa Ideal", "typeof Highcharts !== 'undefined'", "ccRenderGauge"],
            ['<div class="cc-secondary-bottom-nav">', "logo_triangle_red.png"],
        ),
        (
            f"/globals/result_rvw?ref={ref_rvw}",
            ["cc-pub-hero", "Review Polis", "UP Jiwa Ideal", "ccRenderGauge"],
            ['<div class="cc-secondary-bottom-nav">'],
        ),
        (
            "/globals/polisreview",
            ["cc-pub-hero", "cc-public-figma.css"],
            ['<div class="cc-secondary-bottom-nav">', "logo_triangle_red.png"],
        ),
        (
            "/globals/marketresreview",
            ["cc-pub-hero", "cc-public-figma.css"],
            ['<div class="cc-secondary-bottom-nav">', "logo_triangle_red.png"],
        ),
    ]
    for path, must_have, must_not in checks:
        resp = urllib.request.urlopen(f"{BASE}{path}", timeout=15)
        assert resp.status == 200, f"{path} returned {resp.status}"
        html = resp.read().decode("utf-8", errors="ignore")
        assert "A PHP Error was encountered" not in html, f"PHP error on {path}"
        for needle in must_have:
            assert needle in html, f"{path} missing expected marker: {needle}"
        for bad in must_not:
            assert bad not in html, f"{path} still contains forbidden marker: {bad}"


def test_polisresult2_safe_numeric_js_and_script_placement():
    ids = _sample_ids()
    html = urllib.request.urlopen(f"{BASE}/globals/view_review?id={ids['polis_id']}", timeout=15).read().decode("utf-8", errors="ignore")
    assert "A PHP Error was encountered" not in html
    assert not re.search(r"\b[yz]:\s*,", html), "Found broken uncast numeric JS property (y: , or z: ,) in Polisresult_view2"
    assert "formatNumber()" not in html, "Found empty formatNumber() call in Polisresult_view2"
    body_close = html.lower().rfind("</body>")
    hc_pos = html.find("code.highcharts.com/highcharts.js")
    assert body_close != -1 and hc_pos != -1 and hc_pos < body_close, "Highcharts script must appear before </body>"


def test_authenticated_niche_pages_preserve_forms_and_figma_styling():
    ids = _sample_ids()
    opener = _login_session()
    checks = [
        ("/home", ["mobile-ai-layout", "cc-home-hero", "home_connect_ai_mascot.png"]),
        ("/polis/revadvisor", ["Request Refererral Code", "Find me an advisor", "next-button"]),
        ("/partner/form", ['action="http://127.0.0.1/connect-collaborate/partner/register"', 'id="kode_agent"', 'id="nama_agent"', 'id="file_aaji"', 'id="btsave_nasabah"']),
        (f"/klaim/view?id={ids['klaim_id']}", ['id="no_polis"', 'id="nama_perusahaan"', 'id="btmanfaat"', 'id="btHub1"']),
        ("/klaim", ["choice-pills"]),
        ("/klaim/start", ["flex-wrap: wrap", "choice-pills"]),
        ("/daftar", ["flex-wrap: wrap", "choice-pills"]),
        ("/absence/presence", ["cc-pub-hero", "QR Presence", 'id="txtKeterangan"', 'id="clock"', "presence.js"]),
        ("/absence", ["min(100%, 600px)"]),
        ("/progress", ["min(100%, 600px)"]),
        ("/poin", ["backgroundpoin", "Jumlah Poin", 'id="histTable"']),
        ("/client", ["Client Dashboard", 'id="histTable"']),
        ("/prize", ["Daftar penukaran hadiah", "scroll-container", "btTukar"]),
        ("/prize/redeem", ["prizeDiv", "#BD0306"]),
        ("/news", ["News"]),
        ("/news/detail/12", ["event 4"]),
        ("/notif", ['id="histTable"']),
        ("/referral", ['id="histTable"']),
        ("/generate", ["Generate"]),
        ("/generate/link", ["Generate"]),
        ("/home/timeline", ["Timeline"]),
        ("/home/changepass", ["Password"]),
        ("/home/profile", ['id="mobInAgentCode"', 'id="mobInUnitCode"']),
        ("/productivity/market_research", ["tab-content"]),
        (f"/polis/result?id={ids['polis_id']}", ["Health Score"]),
        ("/productivity/success", ["cc-succ-card", "Back to Connections"]),
    ]
    for path, must_have in checks:
        resp = opener.open(f"{BASE}{path}", timeout=15)
        assert resp.status == 200, f"{path} returned {resp.status}"
        html = resp.read().decode("utf-8", errors="ignore")
        assert "A PHP Error was encountered" not in html, f"PHP error on {path}"
        assert "logo_triangle_red.png" not in html, f"Forbidden triangle logo on {path}"
        for needle in must_have:
            assert needle in html, f"{path} missing functional/UI marker: {needle}"


def test_single_bottom_nav_on_leaderboard_and_project100_routes():
    opener = _login_session()
    for path, forbid_secondary in (
        ("/leaderboard", False),
        ("/productivity?tab=p10000&hide=1", True),
        ("/productivity/mobile", True),
    ):
        resp = opener.open(f"{BASE}{path}", timeout=15)
        assert resp.status == 200, f"{path} returned {resp.status}"
        html = resp.read().decode("utf-8", errors="ignore")
        assert "A PHP Error was encountered" not in html, f"PHP error on {path}"
        nav_count = html.count('class="cc-bottom-nav-wrap"')
        assert nav_count == 1, f"Expected exactly 1 cc-bottom-nav-wrap on {path}, found {nav_count}"
        if forbid_secondary:
            assert '<div class="cc-secondary-bottom-nav">' not in html, (
                f"Unexpected secondary bottom nav rendered on {path}"
            )


def test_home_ignores_preview_role_query_param():
    opener = _login_session()
    for path in ("/home?preview_role=partner", "/home?preview_role=client"):
        resp = opener.open(f"{BASE}{path}", timeout=15)
        assert resp.status == 200, f"{path} returned {resp.status}"
        html = resp.read().decode("utf-8", errors="ignore")
        assert "A PHP Error was encountered" not in html, f"PHP error on {path}"
        assert "mobile-ai-layout" in html, f"{path} must keep Advisor layout when logged in as Advisor"
        assert "cc-home-role-mobile" not in html, f"{path} must never switch roles via query string"
