"""Layer 2 Integration Tests: Live XAMPP Apache + MySQL CodeIgniter 3 routes, AJAX contracts, and DB persistence."""
import sys
import urllib.parse
import urllib.request
import http.cookiejar
import json
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from _local_auth_helper import BASE_URL, resolve_local_advisor, run_local_sql

PHP_ERROR_SIGNATURES = [
    "Fatal error:",
    "Parse error:",
    "Uncaught Error:",
    "A PHP Error was encountered",
    "A Database Error Occurred",
    "Call to undefined",
]


def make_logged_in_opener(username: str = "operag"):
    creds = resolve_local_advisor(username)
    jar = http.cookiejar.CookieJar()
    opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar))

    # Load login page first to establish CI session cookie
    opener.open(f"{BASE_URL}/login/advisor", timeout=15).read()

    form = urllib.parse.urlencode({
        "username": creds["username"],
        "password": creds["password"],
    }).encode("utf-8")
    req = urllib.request.Request(f"{BASE_URL}/login/confirm", data=form, method="POST")
    resp = opener.open(req, timeout=15)
    body = resp.read().decode("utf-8", errors="ignore")
    assert "Wrong username or password" not in body, "Advisor login failed"
    assert "/home" in resp.geturl().lower() or "Connect" in body, f"Unexpected post-login URL: {resp.geturl()}"
    return opener, creds


def test_all_redesigned_routes_render_cleanly_without_php_errors():
    opener, _ = make_logged_in_opener("operag")
    routes = [
        "/home",
        "/polis",
        "/polis/revsendiri",
        "/polis/revsendiri?mode=other",
        "/polis/revsendiri2",
        "/polis/result",
        "/checkfin",
        "/checkfin/start",
        "/checkfin/start?mode=other",
        "/checkfin/result",
        "/growthhub",
        "/growthhub/job",
        "/growthhub/evolution",
        "/growthhub/townhall",
        "/growthhub/townhall?tab=hof",
        "/growthhub/townhall?tab=medal",
        "/growthhub/stats",
        "/growthhub/stats?tab=detail",
        "/growthhub/stats?tab=detail&month=2026-12",
        "/growthhub/stats?tab=history",
        "/growthhub/stats?tab=history&range=monthly",
        "/quest",
        "/quest?tab=weekly",
        "/quest?tab=quest&sub=daily",
        "/quest?tab=quest&sub=weekly",
        "/quest?tab=quest&sub=lifetime",
        "/leaderboard",
        "/leaderboard?tab=ranking&metric=api",
        "/productivity",
        "/productivity/mobile",
        "/productivity/result",
        "/tryme",
        "/tryme?screen=unlimited",
        "/tryme?screen=quickdrill",
        "/tryme?screen=custom",
        "/tryme?screen=custom_wizard",
    ]
    for route in routes:
        resp = opener.open(f"{BASE_URL}{route}", timeout=15)
        assert resp.status == 200, f"Route {route} returned HTTP {resp.status}"
        html = resp.read().decode("utf-8", errors="ignore")
        assert len(html) > 500, f"Route {route} returned unexpectedly tiny HTML ({len(html)} bytes)"
        for sig in PHP_ERROR_SIGNATURES:
            assert sig not in html, f"PHP error '{sig}' detected on {route}"


def test_connect_ai_dashboard_json_contract():
    opener, _ = make_logged_in_opener("operag")
    resp = opener.open(f"{BASE_URL}/connect-ai/dashboard", timeout=15)
    assert resp.status == 200
    payload = json.loads(resp.read().decode("utf-8"))
    assert payload.get("ok") is True
    assert "kpi" in payload.get("data", {})


def test_multi_user_real_db_purity_no_hardcoded_mock_data():
    """Adversarial multi-user purity test: prove ZERO hardcoded mock values and distinct real DB outputs across two Advisor accounts."""
    opener_a, creds_a = make_logged_in_opener("delvincs01@gmail.com")
    opener_b, creds_b = make_logged_in_opener("william.prawira.lim@gmail.com")
    assert creds_a["userID"] != creds_b["userID"]
    assert creds_a["name"] != creds_b["name"]

    forbidden_global = [
        "Andi Saputra",
        "Catherine L.",
        "73,580,000",
        "73.580.000",
        "1,240,000",
        "1.240.000",
        "Lim Willy San",
        "October 2026",
        "Level 42",
        "24 / 31",
    ]

    check_routes = [
        "/home",
        "/polis",
        "/checkfin",
        "/growthhub",
        "/growthhub/townhall",
        "/growthhub/stats",
        "/growthhub/stats?tab=detail&month=2026-12",
        "/growthhub/stats?tab=history&range=monthly",
        "/quest",
        "/quest?tab=quest&sub=daily",
        "/quest?tab=quest&sub=weekly",
        "/quest?tab=quest&sub=lifetime",
        "/leaderboard?tab=ranking&metric=api",
        "/productivity/mobile",
        "/tryme",
    ]

    pages = {"a": {}, "b": {}}
    for tag, opener in (("a", opener_a), ("b", opener_b)):
        for route in check_routes:
            resp = opener.open(f"{BASE_URL}{route}", timeout=15)
            assert resp.status == 200, f"[{tag}] {route} returned HTTP {resp.status}"
            html = resp.read().decode("utf-8", errors="ignore")
            for sig in PHP_ERROR_SIGNATURES:
                assert sig not in html, f"[{tag}] PHP error '{sig}' on {route}"
            for bad in forbidden_global:
                assert bad not in html, f"[{tag}] Hardcoded mockup leak '{bad}' detected on {route}"
            pages[tag][route] = html

        # Zero hardcoded '+12%' on Home when 7-day delta is null/0
        assert "+12%" not in pages[tag]["/home"], f"[{tag}] Hardcoded '+12%' leak on /home"

    # 1. Distinct real user identity on /home and /growthhub
    assert creds_a["name"] in pages["a"]["/home"]
    assert creds_b["name"] in pages["b"]["/home"]
    assert creds_a["name"] not in pages["b"]["/home"]
    assert creds_b["name"] not in pages["a"]["/home"]

    assert creds_a["name"] in pages["a"]["/growthhub"]
    assert creds_b["name"] in pages["b"]["/growthhub"]
    # David Beckham (userID 31, ~30 XP -> Level 1) vs William Prawira (userID 36, ~5400 XP -> Level 6)
    assert "Level <span>1</span>" in pages["a"]["/growthhub"], "David Beckham should render real DB Level 1"
    assert "Level <span>6</span>" in pages["b"]["/growthhub"], "William Prawira should render real DB Level 6"

    # 2. Distinct real Connect AI JSON KPIs from DB
    dash_a = json.loads(opener_a.open(f"{BASE_URL}/connect-ai/dashboard", timeout=15).read().decode("utf-8"))
    dash_b = json.loads(opener_b.open(f"{BASE_URL}/connect-ai/dashboard", timeout=15).read().decode("utf-8"))
    assert dash_a["ok"] is True and dash_b["ok"] is True
    assert int(dash_a["data"]["authenticated_user"]["userID"]) == creds_a["userID"]
    assert int(dash_b["data"]["authenticated_user"]["userID"]) == creds_b["userID"]
    kpi_a = dash_a["data"]["kpi"]
    kpi_b = dash_b["data"]["kpi"]
    assert kpi_a["team_active"] != kpi_b["team_active"], f"Expected distinct team_active KPIs, both got {kpi_a['team_active']}"
    assert kpi_a["closing"] != kpi_b["closing"], f"Expected distinct closing KPIs, both got {kpi_a['closing']}"

    # 3. Distinct real Polis & Checkfin history state (User A has DB answers; User B has 0)
    assert "Hasil Terakhir" in pages["a"]["/polis"], "User A (2 DB polis_answer rows) should show Hasil Terakhir"
    assert "Belum ada hasil" in pages["b"]["/polis"] or "Hasil Terakhir" not in pages["b"]["/polis"], \
        "User B (0 DB polis_answer rows) must NOT show fake Polis result"

    assert "Sudah pernah test" in pages["a"]["/checkfin"] and "Lihat Hasil Lengkap" in pages["a"]["/checkfin"], \
        "User A (2 DB checkfin_answer rows) should show tested Checkfin status"
    assert "Sudah pernah test" not in pages["b"]["/checkfin"], \
        "User B (0 DB checkfin_answer rows) must NOT show fake tested Checkfin status"

    # 4. Distinct real Project 100 counts (User A vs User B = 60 nasabah)
    import re
    m_a = re.search(r'id="p100KpiTotal">(\d+)<', pages["a"]["/productivity/mobile"])
    m_b = re.search(r'id="p100KpiTotal">(\d+)<', pages["b"]["/productivity/mobile"])
    assert m_a and m_b, "Missing #p100KpiTotal in Project 100 mobile view"
    p100_a, p100_b = int(m_a.group(1)), int(m_b.group(1))
    assert p100_a != p100_b, f"Expected distinct Project 100 totals across users, both got {p100_a}"
    assert p100_b == 60, f"Expected William Prawira Project 100 total=60, got {p100_b}"

    # 5. Direct route shorthand /quest?tab=weekly opens Weekly Quest active panel
    q_wk_html = opener_a.open(f"{BASE_URL}/quest?tab=weekly", timeout=15).read().decode("utf-8", errors="ignore")
    assert 'id="panel-quest"' in q_wk_html and 'class="cc-wb-panel active" id="panel-quest"' in q_wk_html, \
        "/quest?tab=weekly must activate #panel-quest"
    assert 'class="cc-qsub-panel active" id="qsub-weekly"' in q_wk_html, \
        "/quest?tab=weekly must activate #qsub-weekly"

    # 6. Tryme/evaluate real rubric scoring + persistence + cleanup
    eval_req = urllib.request.Request(
        f"{BASE_URL}/tryme/evaluate",
        data=urllib.parse.urlencode({
            "mode": "Quick Drill",
            "skill": "Handling Objection",
            "difficulty": "Intermediate",
            "scenario": "Nasabah pengusaha merasa sudah cukup dengan asuransi kantor.",
            "answer": "Terima kasih Pak, saya paham sekali pertimbangan Bapak. Boleh saya tahu apakah proteksi kantor tersebut tetap aktif jika suatu saat Bapak fokus penuh di bisnis sendiri? Bagaimana kalau kita jadwalkan review 15 menit minggu ini untuk melihat potensi gap proteksi keluarga?",
            "use_ai": "0",
        }).encode("utf-8"),
        method="POST",
    )
    eval_resp = opener_a.open(eval_req, timeout=15)
    assert eval_resp.status == 200
    eval_json = json.loads(eval_resp.read().decode("utf-8"))
    assert eval_json.get("ok") is True
    assert eval_json["evaluation"]["score"] >= 50
    assert len(eval_json["evaluation"]["criteria"]) == 4
    run_id = int(eval_json["run"]["id"])
    assert run_id > 0
    try:
        tm_html = opener_a.open(f"{BASE_URL}/tryme", timeout=15).read().decode("utf-8", errors="ignore")
        assert "Handling Objection" in tm_html
    finally:
        run_local_sql(f"DELETE FROM cc_tryme_history WHERE id = {run_id} AND userID = {creds_a['userID']}")


def test_polis_and_checkfin_persistence_and_cleanup():
    opener, _ = make_logged_in_opener("operag")

    # 1. Submit real Financial Snapshot -> verify DB row & result page -> cleanup
    snap_data = urllib.parse.urlencode({
        "life_income": "1",
        "life_amt": "1000000000",
        "life_long": "30 Tahun",
        "crisis_cover": "1",
        "money": "1000000000",
        "crisis_long": "Usia 75 Tahun",
        "insurance_amount": "5",
        "health": "1",
        "limit_harian": "1500000",
        "coverage": "Asia",
        "klaim": "0",
        "biaya_hidup": "8000000",
        "cicilan_rumah": "0",
        "cicilan_mobil": "0",
        "cicilan_gadget": "0",
        "cicilan_lainnya": "0",
        "biaya_anak": "0",
        "biaya_ortu": "0",
        "biaya_lainnya": "0",
        "dana_darurat": "0",
    }).encode("utf-8")
    r_snap = opener.open(urllib.request.Request(f"{BASE_URL}/Polis/answer", data=snap_data, method="POST"), timeout=15)
    snap_id = int(r_snap.read().decode("utf-8").strip())
    assert snap_id > 0
    try:
        res_html = opener.open(f"{BASE_URL}/Polis/result?id={snap_id}", timeout=15).read().decode("utf-8", errors="ignore")
        assert "Health Score" in res_html
        assert "41,7%" in res_html
    finally:
        run_local_sql(f"DELETE FROM polis_answer WHERE answerID = {snap_id}")

    # 2. Submit real Financial Health Check -> verify DB row & result page -> cleanup
    fhc_data = urllib.parse.urlencode({
        "name": "QA Integration Test",
        "gender": "Pria",
        "dob": "1992-11-19",
        "tanggungan": "2",
        "tanggungan2": "1",
        "goals": "Membeli Rumah / Properti, Dana Pensiun Nyaman",
        "pensiun": "55 Tahun",
        "saving": "Kalau lagi ada maunya",
        "spending": "Tahu anggaran tapi tidak mencatat",
        "amount": "10%-30%",
        "budget": "25000000",
        "dana": "3-6 kali pengeluaran bulanan",
        "proteksi": "Asuransi Jiwa, Asuransi Kesehatan",
        "investasi": "Kadang-kadang saja",
        "rencana": "Deposito / Tabungan, Reksa Dana",
        "fund": "16000000",
        "jsonDetail": "[]",
        "jsonDetailRS": "[]",
        "jsonDetailJiwa": "[]",
    }).encode("utf-8")
    r_fhc = opener.open(urllib.request.Request(f"{BASE_URL}/Checkfin/answer", data=fhc_data, method="POST"), timeout=15)
    fhc_id = int(r_fhc.read().decode("utf-8").strip())
    assert fhc_id > 0
    try:
        res_html = opener.open(f"{BASE_URL}/Checkfin/result?id={fhc_id}", timeout=15).read().decode("utf-8", errors="ignore")
        assert "Your Financial" in res_html
        assert "Financial Blueprint" in res_html
    finally:
        run_local_sql(f"DELETE FROM checkfin_answer WHERE answerID = {fhc_id}")


def test_growthhub_and_tryme_ajax_persistence_and_cleanup():
    opener, creds = make_logged_in_opener("operag")
    uid = creds["userID"]

    # Ensure initial rows seeded
    opener.open(f"{BASE_URL}/growthhub", timeout=15).read()

    # Toggle core habit twice (restoring original state)
    req_t1 = urllib.request.Request(
        f"{BASE_URL}/growthhub/toggle_habit",
        data=urllib.parse.urlencode({"habit_key": "core_say_hi"}).encode("utf-8"),
        method="POST",
    )
    j1 = json.loads(opener.open(req_t1, timeout=15).read().decode("utf-8"))
    assert j1.get("ok") is True

    req_t2 = urllib.request.Request(
        f"{BASE_URL}/growthhub/toggle_habit",
        data=urllib.parse.urlencode({"habit_key": "core_say_hi"}).encode("utf-8"),
        method="POST",
    )
    j2 = json.loads(opener.open(req_t2, timeout=15).read().decode("utf-8"))
    assert j2.get("ok") is True
    assert j2["completed_today"] != j1["completed_today"]

    # Select job -> verify persisted -> restore 'shifter'
    req_job = urllib.request.Request(
        f"{BASE_URL}/growthhub/select_job",
        data=urllib.parse.urlencode({"job_key": "fighter"}).encode("utf-8"),
        method="POST",
    )
    jj = json.loads(opener.open(req_job, timeout=15).read().decode("utf-8"))
    assert jj.get("ok") is True and jj["job"]["name"] == "Fighter"
    job_html = opener.open(f"{BASE_URL}/growthhub/job", timeout=15).read().decode("utf-8", errors="ignore")
    assert "Fighter" in job_html
    opener.open(urllib.request.Request(
        f"{BASE_URL}/growthhub/select_job",
        data=urllib.parse.urlencode({"job_key": "shifter"}).encode("utf-8"),
        method="POST",
    ), timeout=15).read()

    # Save Try Me run -> verify persisted -> cleanup
    req_tm = urllib.request.Request(
        f"{BASE_URL}/tryme/save_run",
        data=urllib.parse.urlencode({
            "mode": "Quick Drill",
            "skill": "Objection Handling",
            "difficulty": "Intermediate",
            "score": "88",
            "summary": "QA Integration Try Me Run",
        }).encode("utf-8"),
        method="POST",
    )
    jt = json.loads(opener.open(req_tm, timeout=15).read().decode("utf-8"))
    assert jt.get("ok") is True and jt["run"]["id"] > 0
    try:
        tm_html = opener.open(f"{BASE_URL}/tryme", timeout=15).read().decode("utf-8", errors="ignore")
        assert "Objection Handling" in tm_html
    finally:
        run_local_sql(f"DELETE FROM cc_tryme_history WHERE id = {int(jt['run']['id'])} AND userID = {uid}")
