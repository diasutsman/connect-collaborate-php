import json
import subprocess
import urllib.parse
import urllib.request
import http.cookiejar
from pathlib import Path

BASE = "http://127.0.0.1/connect-collaborate"
ROOT = Path(__file__).resolve().parents[2]
PHP_BIN = r"D:\xampp\php\php.exe"


def _login_session():
    cj = http.cookiejar.CookieJar()
    opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))
    form = urllib.parse.urlencode({"username": "demo_video", "password": "Demo1234!"}).encode("utf-8")
    req = urllib.request.Request(f"{BASE}/Login/confirm", data=form, method="POST")
    # Hit login page first so session cookie initializes cleanly
    opener.open(f"{BASE}/login/advisor", timeout=15).read()
    resp = opener.open(req, timeout=15)
    body = resp.read().decode("utf-8", errors="ignore")
    assert "Home" in resp.geturl() or "Daily 4" in body or "Beranda" in body
    return opener


def _db_json(php_code: str):
    res = subprocess.run(
        [PHP_BIN, "-r", php_code],
        cwd=str(ROOT),
        capture_output=True,
        text=True,
        timeout=20,
    )
    assert res.returncode == 0, f"DB helper failed: {res.stderr}\n{res.stdout}"
    return json.loads(res.stdout)


def test_wla_submit_persists_real_db_row_and_renders_computed_results():
    opener = _login_session()
    inserted_id = 0
    unique_marker = "E2E_INT_WLA_MARKER_2026 & Fokus + Integritas"
    try:
        payload = {
            "point1": "9",
            "point2": "7",
            "point3": "8",
            "point4": "6",
            "point5": "9",
            "point6": "8",
            "point7": "7",
            "point8": "9",
            "point9": "2",
            "crisis_cover": "",
            "jobdesc": unique_marker,
            "jobsats": "Ingin memperbesar passive income & jaringan bisnis",
            "jobneg": "Pertumbuhan finansial akan melambat signifikan",
            "jobpros": "Memiliki bisnis mandiri dan waktu keluarga fleksibel",
            "jobhope": "Belum memiliki sistem kolaborasi yang terstruktur",
            "fullname": "Integration Test WLA",
            "marriage": "Married",
            "datebirth": "1994-05-12",
            "jobnow": "Senior Advisor",
            "joblength": "4 tahun",
            "phonenum": "081299990001",
            "email": "int.wla.test@example.com",
        }
        data = urllib.parse.urlencode(payload).encode("utf-8")
        req = urllib.request.Request(
            f"{BASE}/Assessment/answer",
            data=data,
            headers={"Content-Type": "application/x-www-form-urlencoded; charset=UTF-8"},
            method="POST",
        )
        resp = opener.open(req, timeout=15)
        raw_id = resp.read().decode("utf-8").strip()
        assert raw_id.isdigit(), f"Expected numeric assessment ID, got: {raw_id!r}"
        inserted_id = int(raw_id)
        assert inserted_id > 0

        # Verify persisted row in MySQL (special chars & + preserved!)
        db_row = _db_json(
            f"""
            $c = new mysqli('localhost','root','','advisor_portal_db');
            $r = $c->query("SELECT * FROM assessment WHERE idAssessment = {inserted_id}")->fetch_assoc();
            echo json_encode($r);
            """
        )
        assert db_row is not None
        assert db_row["name"] == "Integration Test WLA"
        assert db_row["marriage"] == "Married"
        assert db_row["jobdesc"] == unique_marker
        assert db_row["point1"] == "9" and db_row["point9"] == "2"

        # Expected score: axes = [9, 7, 8, 6, 9, 8, round((7+9+(10-2))/3, 1)=8.0] -> avg=55/7*10 = 79
        res_html = opener.open(f"{BASE}/Assessment/success?id={inserted_id}", timeout=15).read().decode("utf-8", errors="ignore")
        assert 'id="wlaOverallScore">79<' in res_html
        assert "Cukup Selaras" in res_html
        assert "E2E_INT_WLA_MARKER_2026 &amp; Fokus + Integritas" in res_html
        assert "(8.0)" in res_html  # Keamanan & Masa Depan real computed value
        assert "Lanjut ke eksplorasi" in res_html
    finally:
        if inserted_id > 0:
            _db_json(
                f"""
                $c = new mysqli('localhost','root','','advisor_portal_db');
                $c->query("DELETE FROM assessment WHERE idAssessment = {inserted_id}");
                $c->query("DELETE FROM hist_log WHERE userID = 3272 AND actions = 'Work Life Assessment' AND dataText LIKE '%Integration Test WLA%'");
                $c->query("DELETE FROM notification WHERE notifTitle LIKE '%Demo Video Advisor telah mengisi work life assessment%'");
                echo json_encode(['cleaned' => true]);
                """
            )


def test_onfire_live_db_leaderboard_and_period_switching():
    opener = _login_session()
    html = opener.open(f"{BASE}/onfire", timeout=15).read().decode("utf-8", errors="ignore")
    assert "Momentum, Pencapaian dan Para Achiever" in html
    assert "ACHIEVED" in html
    assert "Lina Lestari" in html  # real top agent in period_id=6 (2025-12-21)
    assert "Lim Willy San" not in html  # zero hardcoded Figma placeholder names
    assert "21 Des 2025" in html

    # Switch to period_id=12 (30 Sep 2025)
    html_sep = opener.open(f"{BASE}/onfire?period_id=12", timeout=15).read().decode("utf-8", errors="ignore")
    assert "30 Sep 2025" in html_sep
    assert "Winny Wyllim" in html_sep
    # Verify deduplication (Gabriele Valentina must appear only once in period_id=12)
    assert html_sep.count("Gabriele Valentina") == 2  # title attr + text content in 1 row only


def test_activity_summary_titles_and_figma_success_view_live():
    opener = _login_session()
    for tab in ("overview", "detail", "history"):
        html = opener.open(f"{BASE}/growthhub/stats?tab={tab}", timeout=15).read().decode("utf-8", errors="ignore")
        assert "re-Connect" in html, f"Missing re-Connect on stats tab={tab}"
        assert "Open Market" in html, f"Missing Open Market on stats tab={tab}"
        assert ">Conversation<" not in html, f"Old Conversation still shown on stats tab={tab}"
        assert ">AI Reflection<" not in html, f"Old AI Reflection still shown on stats tab={tab}"

    quest_html = opener.open(f"{BASE}/quest", timeout=15).read().decode("utf-8", errors="ignore")
    assert "re-Connect" in quest_html
    assert "Open Market" in quest_html

    succ_html = opener.open(f"{BASE}/productivity/success", timeout=15).read().decode("utf-8", errors="ignore")
    assert "cc-succ-card" in succ_html
    assert "Back to Connections" in succ_html
    assert "Nunito Sans" not in succ_html


def test_coma_live_db_12_categories_and_period_switching():
    opener = _login_session()
    html = opener.open(f"{BASE}/coma", timeout=20).read().decode("utf-8", errors="ignore")
    assert "Connect Monthly Award" in html
    assert "Tentang COMA" in html
    assert "Gina S" not in html  # zero hardcoded Figma placeholder names
    for expected_title in (
        "Top Recruiter",
        "Top Producer",
        "Top Growth",
        "Top Discipline",
        "Top Activity",
        "Top Consistency",
        "Top Collaborate",
        "Top Leader",
        "Top Momentum",
        "Top Servant",
        "Top Innovation",
        "Top Influencer",
    ):
        assert expected_title in html, f"Missing COMA category: {expected_title}"
    assert html.count("js-coma-card") >= 12

    # Verify real period switching (?month=2026-10)
    html_oct = opener.open(f"{BASE}/coma?month=2026-10", timeout=20).read().decode("utf-8", errors="ignore")
    assert "Okt 2026" in html_oct
    assert "Fransisca R" in html_oct  # real Oct 2026 attendance winner in DB

    # Verify Beranda links both COMA and ON FIRE live (no Soon badge)
    home_html = opener.open(f"{BASE}/home", timeout=15).read().decode("utf-8", errors="ignore")
    assert 'id="mobile-mn-coma"' in home_html
    assert '/coma"' in home_html
    assert 'data-coming-soon="1"' not in home_html
