"""Layer 2 Integration Tests: Live /backend/Growthhub Master CRUD, Data Viewer, and Multi-Sheet XLSX Export."""
import http.cookiejar
import io
import json
import subprocess
import urllib.parse
import urllib.request
import zipfile
from pathlib import Path

REPO = Path(__file__).resolve().parents[2]
PHP_BIN = r"D:\xampp\php\php.exe"
BACKEND_BASE = "http://127.0.0.1/connect-collaborate/backend"


def resolve_local_backend_admin(username: str = "ricia.albert") -> dict:
    script = f"""
$_SERVER['HTTP_HOST'] = '127.0.0.1';
$_SERVER['DOCUMENT_ROOT'] = 'd:/xampp/htdocs';
$_SERVER['SCRIPT_NAME'] = '/connect-collaborate/backend/index.php';
function log_message($l, $m) {{}}
define('BASEPATH', 'd:/xampp/htdocs/connect-collaborate/system/');
define('APPPATH', 'd:/xampp/htdocs/connect-collaborate/backend/application/');
require_once BASEPATH . 'libraries/Encryption.php';
$config = array();
include 'd:/xampp/htdocs/connect-collaborate/backend/application/config/config.php';
$enc = new CI_Encryption(array('key' => $config['encryption_key']));
$m = new mysqli('localhost', 'root', '', 'advisor_portal_db');
$stmt = $m->prepare("SELECT userID, username, employee_name, password FROM user_web WHERE username=? AND Position='Admin' AND active=1 LIMIT 1");
$u = {json.dumps(username)};
$stmt->bind_param('s', $u);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) {{ echo json_encode(array('error' => 'not_found')); exit(1); }}
echo json_encode(array('userID' => (int)$row['userID'], 'username' => $row['username'], 'name' => $row['employee_name'], 'password' => $enc->decrypt($row['password'])));
"""
    proc = subprocess.run([PHP_BIN, "-r", script], capture_output=True, text=True, check=True)
    data = json.loads(proc.stdout.strip().splitlines()[-1])
    assert data.get("password"), f"Failed to resolve backend admin {username}"
    return data


def _login_backend():
    creds = resolve_local_backend_admin()
    cj = http.cookiejar.CookieJar()
    opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))
    form = urllib.parse.urlencode({"username": creds["username"], "password": creds["password"]}).encode("utf-8")
    req = urllib.request.Request(f"{BACKEND_BASE}/Login/confirm", data=form, method="POST")
    resp = opener.open(req)
    assert resp.status == 200
    assert "/home" in resp.geturl().lower(), f"Expected backend /home redirect, got {resp.geturl()}"
    return opener


def test_backend_growthhub_master_and_data_render_cleanly():
    opener = _login_backend()

    r1 = opener.open(f"{BACKEND_BASE}/Growthhub")
    h1 = r1.read().decode("utf-8", "ignore")
    assert r1.status == 200
    assert "Master GrowthHub" in h1
    assert "Variabel Konfigurasi" in h1
    assert "Master Core Habits" in h1
    assert "Master Job Classes" in h1
    assert "A PHP Error was encountered" not in h1

    r2 = opener.open(f"{BACKEND_BASE}/Growthhub/data")
    h2 = r2.read().decode("utf-8", "ignore")
    assert r2.status == 200
    assert "Data &amp; Export GrowthHub" in h2
    assert "Export Excel (Semua Sheet)" in h2
    assert "A PHP Error was encountered" not in h2


def test_backend_growthhub_settings_and_habit_crud_roundtrip():
    opener = _login_backend()

    # 1. Update xp_per_level to 1250 then restore back to 1000
    upd = urllib.parse.urlencode({
        "id": "1",
        "xp_per_level": "1250",
        "world_boss_target": "25000",
        "world_boss_title": "THE FOG",
        "world_boss_subtitle": "World Boss",
        "habit_core_xp": "25",
        "habit_custom_xp": "15",
        "max_custom_habits": "10",
    }).encode("utf-8")
    opener.open(urllib.request.Request(f"{BACKEND_BASE}/Growthhub/save_settings", data=upd, method="POST"))
    html_after = opener.open(f"{BACKEND_BASE}/Growthhub").read().decode("utf-8", "ignore")
    assert 'value="1250"' in html_after

    # Restore to default 1000
    restore = urllib.parse.urlencode({
        "id": "1",
        "xp_per_level": "1000",
        "world_boss_target": "25000",
        "world_boss_title": "THE FOG",
        "world_boss_subtitle": "World Boss",
        "habit_core_xp": "25",
        "habit_custom_xp": "15",
        "max_custom_habits": "10",
    }).encode("utf-8")
    opener.open(urllib.request.Request(f"{BACKEND_BASE}/Growthhub/save_settings", data=restore, method="POST"))

    # 2. Create temporary Core Habit -> verify -> delete cleanup
    add_h = urllib.parse.urlencode({
        "id": "0",
        "habit_key": "core_qa_temp_habit",
        "title": "QA Temp Core Habit",
        "subtitle": "Temporary integration test habit",
        "icon_key": "leaf",
        "sort_order": "99",
        "is_active": "1",
    }).encode("utf-8")
    opener.open(urllib.request.Request(f"{BACKEND_BASE}/Growthhub/save_habit", data=add_h, method="POST"))
    html_h = opener.open(f"{BACKEND_BASE}/Growthhub").read().decode("utf-8", "ignore")
    assert "QA Temp Core Habit" in html_h

    # Clean up via SQL to leave DB pristine
    subprocess.run(
        [PHP_BIN, "-r", "$m = new mysqli('localhost','root','','advisor_portal_db'); $m->query(\"DELETE FROM cc_growthhub_master_habits WHERE habit_key='core_qa_temp_habit'\");"],
        check=True,
    )


def test_backend_growthhub_excel_export_returns_valid_multisheet_xlsx():
    opener = _login_backend()
    resp = opener.open(f"{BACKEND_BASE}/Growthhub/export?type=all")
    assert resp.status == 200
    ctype = resp.headers.get("Content-Type", "")
    assert "spreadsheetml.sheet" in ctype, f"Unexpected Content-Type: {ctype}"
    raw = resp.read()
    assert len(raw) > 1000 and raw[:2] == b"PK", "Invalid XLSX binary response"

    with zipfile.ZipFile(io.BytesIO(raw), "r") as zf:
        wb_xml = zf.read("xl/workbook.xml").decode("utf-8")
        for expected_sheet in ("Profil XP Advisor", "Habits Advisor", "Habit Logs", "Riwayat Try Me"):
            assert expected_sheet in wb_xml, f"Missing sheet {expected_sheet} in exported workbook"


def test_backend_growthhub_edge_cases():
    opener = _login_backend()

    # 1. Duplicate habit_key must show graceful flash error instead of HTTP 500
    dup = urllib.parse.urlencode({
        "id": "0",
        "habit_key": "core_say_hi",
        "title": "Duplicate Key Test",
        "subtitle": "Should be rejected cleanly",
        "icon_key": "people",
        "sort_order": "5",
        "is_active": "1",
    }).encode("utf-8")
    resp = opener.open(urllib.request.Request(f"{BACKEND_BASE}/Growthhub/save_habit", data=dup, method="POST"))
    html_dup = resp.read().decode("utf-8", "ignore")
    assert resp.status == 200
    assert "sudah digunakan" in html_dup.lower(), "Duplicate habit_key did not show graceful error message"
    assert "A Database Error Occurred" not in html_dup

    # 2. Extreme/invalid numbers (0, negative, >30) must clamp safely without div-by-zero
    bad_nums = urllib.parse.urlencode({
        "id": "1",
        "xp_per_level": "-500",
        "world_boss_target": "0",
        "world_boss_title": "",
        "world_boss_subtitle": "World Boss",
        "habit_core_xp": "-10",
        "habit_custom_xp": "-5",
        "max_custom_habits": "999",
    }).encode("utf-8")
    opener.open(urllib.request.Request(f"{BACKEND_BASE}/Growthhub/save_settings", data=bad_nums, method="POST"))
    html_clamped = opener.open(f"{BACKEND_BASE}/Growthhub").read().decode("utf-8", "ignore")
    assert 'id="xp_per_level"' in html_clamped and 'value="100"' in html_clamped
    assert 'id="max_custom_habits"' in html_clamped and 'value="30"' in html_clamped
    # Restore clean defaults
    restore = urllib.parse.urlencode({
        "id": "1",
        "xp_per_level": "1000",
        "world_boss_target": "25000",
        "world_boss_title": "THE FOG",
        "world_boss_subtitle": "World Boss",
        "habit_core_xp": "25",
        "habit_custom_xp": "15",
        "max_custom_habits": "10",
    }).encode("utf-8")
    opener.open(urllib.request.Request(f"{BACKEND_BASE}/Growthhub/save_settings", data=restore, method="POST"))

    # 3. Empty-result filtered Excel export must still produce valid 4-sheet XLSX
    empty_resp = opener.open(f"{BACKEND_BASE}/Growthhub/export?type=all&q=ZZZ_NO_MATCH_99999&sd=2099-01-01&ed=2099-01-02")
    assert empty_resp.status == 200
    empty_raw = empty_resp.read()
    assert empty_raw[:2] == b"PK" and len(empty_raw) > 800
    with zipfile.ZipFile(io.BytesIO(empty_raw), "r") as zf:
        wb_xml = zf.read("xl/workbook.xml").decode("utf-8")
        assert "Profil XP Advisor" in wb_xml and "Riwayat Try Me" in wb_xml

    # 4. Restricted Admin (Adrian01: settings=none, mission_list=none) must get HTTP 404 on /backend/Growthhub
    restricted = resolve_local_backend_admin("Adrian01")
    cj2 = http.cookiejar.CookieJar()
    op2 = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj2))
    op2.open(urllib.request.Request(
        f"{BACKEND_BASE}/Login/confirm",
        data=urllib.parse.urlencode({"username": restricted["username"], "password": restricted["password"]}).encode("utf-8"),
        method="POST",
    ))
    for restricted_url in (f"{BACKEND_BASE}/Growthhub", f"{BACKEND_BASE}/Growthhub/data", f"{BACKEND_BASE}/Growthhub/export?type=all"):
        try:
            op2.open(restricted_url)
            assert False, f"Restricted admin should receive 404 on {restricted_url}"
        except urllib.error.HTTPError as e:
            assert e.code == 404, f"Expected 404 for restricted admin on {restricted_url}, got {e.code}"


def _sql_json(sql: str):
    script = (
        "$m=new mysqli('localhost','root','','advisor_portal_db');"
        f"$res=$m->query({json.dumps(sql)});"
        "$out=array(); if($res instanceof mysqli_result){while($r=$res->fetch_assoc()){$out[]=$r;}}"
        "echo json_encode($out);"
    )
    proc = subprocess.run([PHP_BIN, "-r", script], capture_output=True, text=True, check=True)
    return json.loads(proc.stdout.strip() or "[]")


def test_soft_coded_daily4_triggers_tryme_project100_and_backend_config():
    import sys

    sys.path.insert(0, str(REPO / "tests"))
    from _local_auth_helper import BASE_URL, resolve_local_advisor

    admin_op = _login_backend()

    # 1. Load Master GrowthHub -> triggers schema migration & renders soft-coded trigger controls
    master_html = admin_op.open(f"{BACKEND_BASE}/Growthhub").read().decode("utf-8", "ignore")
    assert "Validasi / Koneksi Fitur" in master_html
    assert "Say Hi to 2 People" in master_html
    assert "Say Hi to 1 Existing Client / Partner" in master_html
    assert "Solve 1 Study Case" in master_html
    assert "Add 1 New Name to Project 100" in master_html

    # Verify DB values for the 4 active defaults
    rows = _sql_json(
        "SELECT id, habit_key, title, trigger_type, target_count, action_url FROM cc_growthhub_master_habits WHERE is_active=1 ORDER BY sort_order ASC"
    )
    by_key = {r["habit_key"]: r for r in rows}
    assert by_key["core_say_hi"]["trigger_type"] == "manual"
    assert by_key["core_f2f"]["trigger_type"] == "manual"
    assert by_key["core_learn"]["trigger_type"] == "tryme_any"
    assert by_key["core_learn"]["action_url"] == "tryme"
    assert by_key["core_ai"]["trigger_type"] == "project100_prospect"
    assert by_key["core_ai"]["action_url"] == "productivity/add_prospect"

    # 2. Login as Advisor to test manual vs auto-validated toggle + Try Me (low score) + Project 100 add name
    adv = resolve_local_advisor("operag")
    uid = int(adv["userID"])
    today = subprocess.run([PHP_BIN, "-r", "echo date('Y-m-d');"], capture_output=True, text=True, check=True).stdout.strip()

    cj_u = http.cookiejar.CookieJar()
    user_op = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj_u))
    user_op.open(
        urllib.request.Request(
            f"{BASE_URL}/login/confirm",
            data=urllib.parse.urlencode({"username": adv["username"], "password": adv["password"]}).encode("utf-8"),
            method="POST",
        )
    )

    orig_xp_rows = _sql_json(f"SELECT xp_bonus FROM cc_growthhub_profile WHERE userID={uid}")
    orig_xp = int(orig_xp_rows[0]["xp_bonus"]) if orig_xp_rows else 0
    qa_prospect_name = "QA_DAILY4_PROSPECT_AUTO"

    try:
        # Clean today's logs/runs for this advisor so test starts from 0
        _sql_json(f"DELETE FROM cc_growthhub_habit_logs WHERE userID={uid} AND log_date='{today}'")
        _sql_json(f"DELETE FROM cc_tryme_history WHERE userID={uid} AND DATE(created_at)='{today}'")
        _sql_json(f"DELETE FROM user_web WHERE advisorID={uid} AND employee_name='{qa_prospect_name}'")
        _sql_json(f"DELETE FROM hist_log WHERE userID={uid} AND actions='Add New Prospect' AND dataText LIKE '%{qa_prospect_name}%'")

        # 2a. Auto-validated habits MUST reject manual toggle via API
        for auto_key in ("core_learn", "core_ai"):
            res = json.loads(
                user_op.open(
                    urllib.request.Request(
                        f"{BASE_URL}/growthhub/toggle_habit",
                        data=urllib.parse.urlencode({"habit_key": auto_key}).encode("utf-8"),
                        method="POST",
                    )
                ).read().decode("utf-8")
            )
            assert res["ok"] is False and res.get("auto_validated") is True, f"Expected auto_validated block for {auto_key}: {res}"

        # 2b. Manual habits MUST toggle cleanly without validation
        for manual_key in ("core_say_hi", "core_f2f"):
            res = json.loads(
                user_op.open(
                    urllib.request.Request(
                        f"{BASE_URL}/growthhub/toggle_habit",
                        data=urllib.parse.urlencode({"habit_key": manual_key}).encode("utf-8"),
                        method="POST",
                    )
                ).read().decode("utf-8")
            )
            assert res["ok"] is True and int(res["completed_today"]) == 1, f"Manual habit {manual_key} toggle failed: {res}"

        # 2c. Completing Try Me with a LOW (non-passing) score 35 MUST still auto-complete Solve 1 Study Case!
        tm_res = json.loads(
            user_op.open(
                urllib.request.Request(
                    f"{BASE_URL}/tryme/evaluate",
                    data=urllib.parse.urlencode({
                        "mode": "Unlimited Case",
                        "skill": "Handling Objection",
                        "difficulty": "Basic",
                        "selected_option": "D",
                        "option_score": "35",
                        "option_scores": json.dumps({"empathy": 8, "discovery": 9, "value": 9, "cta": 9}),
                        "best_option": "A",
                        "answer": "Jawaban percobaan skor rendah untuk uji auto-checklist Try Me.",
                    }).encode("utf-8"),
                    method="POST",
                )
            ).read().decode("utf-8")
        )
        assert tm_res["ok"] is True
        auto_done = tm_res.get("auto_completed_habits") or []
        assert any(h["habit_key"] == "core_learn" for h in auto_done), f"Expected core_learn auto-completed after Try Me: {tm_res}"

        # Running a 2nd Try Me case today must NOT double-complete or double-award XP
        tm_res2 = json.loads(
            user_op.open(
                urllib.request.Request(
                    f"{BASE_URL}/tryme/evaluate",
                    data=urllib.parse.urlencode({
                        "mode": "Unlimited Case",
                        "skill": "Closing",
                        "difficulty": "Basic",
                        "selected_option": "A",
                        "option_score": "92",
                        "option_scores": json.dumps({"empathy": 23, "discovery": 23, "value": 23, "cta": 23}),
                        "best_option": "A",
                        "answer": "Jawaban kedua hari ini.",
                    }).encode("utf-8"),
                    method="POST",
                )
            ).read().decode("utf-8")
        )
        assert tm_res2["ok"] is True
        assert not any(h["habit_key"] == "core_learn" for h in (tm_res2.get("auto_completed_habits") or []))

        # 2d. Adding 1 new name in Project 100 (/productivity/insert) MUST auto-complete Add 1 New Name to Project 100!
        user_op.open(
            urllib.request.Request(
                f"{BASE_URL}/productivity/insert",
                data=urllib.parse.urlencode({
                    "name": qa_prospect_name,
                    "gender": "M",
                    "address": "Jakarta",
                    "phone": "081200009999",
                    "email": "qa.prospect@example.com",
                    "region": "Jakarta",
                    "jobs": "Wiraswasta",
                    "budget": "2000000",
                    "estimate": "2026-12-30",
                    "datefrom": today,
                    "dateto": today,
                }).encode("utf-8"),
                method="POST",
            )
        )
        logs_today = _sql_json(f"SELECT habit_key FROM cc_growthhub_habit_logs WHERE userID={uid} AND log_date='{today}'")
        done_keys = {r["habit_key"] for r in logs_today}
        assert {"core_say_hi", "core_f2f", "core_learn", "core_ai"}.issubset(done_keys), f"Missing completed Daily 4 keys: {done_keys}"

        # 2e. Verify live /home and /growthhub HTML render zero old tooltip text and natural done toast messages
        for page_url in (f"{BASE_URL}/home", f"{BASE_URL}/growthhub"):
            pg_html = user_op.open(page_url).read().decode("utf-8", "ignore")
            assert "Buka fitur terkait untuk menyelesaikan tugas ini" not in pg_html
            assert "Terverifikasi otomatis dari aktivitas aplikasi" not in pg_html
            assert "Kamu sudah menambahkan 1 nama prospek baru di Project 100." in pg_html
            assert "Kamu sudah menyelesaikan 1 studi kasus di Try Me." in pg_html

        # Clicking completed auto-habit via API also returns friendly done message
        done_api = json.loads(
            user_op.open(
                urllib.request.Request(
                    f"{BASE_URL}/growthhub/toggle_habit",
                    data=urllib.parse.urlencode({"habit_key": "core_ai"}).encode("utf-8"),
                    method="POST",
                )
            ).read().decode("utf-8")
        )
        assert done_api["ok"] is False and done_api.get("completed_today") == 1
        assert "Project 100" in str(done_api.get("message", ""))
        assert "aktivitas aplikasi" not in str(done_api.get("message", "")).lower()

        # 3. Verify soft-coded Backend edit works (change target_count=2 then restore back to 1)
        learn_id = str(by_key["core_learn"]["id"])
        admin_op.open(
            urllib.request.Request(
                f"{BACKEND_BASE}/Growthhub/save_habit",
                data=urllib.parse.urlencode({
                    "id": learn_id,
                    "title": "Solve 1 Study Case",
                    "subtitle": "Selesaikan 1 studi kasus di Try Me",
                    "icon_key": "book",
                    "trigger_type": "tryme_any",
                    "target_count": "2",
                    "action_url": "tryme",
                    "sort_order": "3",
                    "is_active": "1",
                }).encode("utf-8"),
                method="POST",
            )
        )
        chk_t = _sql_json(f"SELECT target_count FROM cc_growthhub_master_habits WHERE id={int(learn_id)}")
        assert int(chk_t[0]["target_count"]) == 2
        # Restore target_count back to 1
        admin_op.open(
            urllib.request.Request(
                f"{BACKEND_BASE}/Growthhub/save_habit",
                data=urllib.parse.urlencode({
                    "id": learn_id,
                    "title": "Solve 1 Study Case",
                    "subtitle": "Selesaikan 1 studi kasus di Try Me",
                    "icon_key": "book",
                    "trigger_type": "tryme_any",
                    "target_count": "1",
                    "action_url": "tryme",
                    "sort_order": "3",
                    "is_active": "1",
                }).encode("utf-8"),
                method="POST",
            )
        )
    finally:
        _sql_json(f"DELETE FROM cc_growthhub_habit_logs WHERE userID={uid} AND log_date='{today}'")
        _sql_json(f"DELETE FROM cc_tryme_history WHERE userID={uid} AND DATE(created_at)='{today}'")
        _sql_json(f"DELETE FROM user_web WHERE advisorID={uid} AND employee_name='{qa_prospect_name}'")
        _sql_json(f"DELETE FROM hist_log WHERE userID={uid} AND actions='Add New Prospect' AND dataText LIKE '%{qa_prospect_name}%'")
        _sql_json(f"UPDATE cc_growthhub_profile SET xp_bonus={orig_xp} WHERE userID={uid}")


def test_dynamic_master_jobs_quests_medals_tryme_crud_and_live_frontend_sync():
    """Verify full dynamic Add/Edit/Toggle/Delete for Jobs, Quests, Medals, and Try Me Skills reflects live on Advisor screens."""
    import sys

    sys.path.insert(0, str(REPO / "tests"))
    from _local_auth_helper import BASE_URL, resolve_local_advisor

    admin_op = _login_backend()
    adv = resolve_local_advisor("operag")
    uid = int(adv["userID"])

    cj_u = http.cookiejar.CookieJar()
    user_op = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj_u))
    user_op.open(
        urllib.request.Request(
            f"{BASE_URL}/login/confirm",
            data=urllib.parse.urlencode({"username": adv["username"], "password": adv["password"]}).encode("utf-8"),
            method="POST",
        )
    )

    orig_prof = _sql_json(f"SELECT job_key, xp_bonus FROM cc_growthhub_profile WHERE userID={uid}")
    orig_job_key = orig_prof[0]["job_key"] if orig_prof else "shifter"
    orig_xp_bonus = int(orig_prof[0]["xp_bonus"]) if orig_prof else 0

    qa_job_key = "qa_navigator"
    qa_quest_key = "weekly_qa_dyn_quest"
    qa_medal_key = "qa_dyn_medal"
    qa_skill_key = "qa_dyn_skill"

    try:
        # Pre-clean any leftover QA records
        _sql_json(f"DELETE FROM cc_growthhub_master_jobs WHERE job_key='{qa_job_key}'")
        _sql_json(f"DELETE FROM cc_growthhub_master_quests WHERE quest_key='{qa_quest_key}'")
        _sql_json(f"DELETE FROM cc_growthhub_master_medals WHERE medal_key='{qa_medal_key}'")
        _sql_json(f"DELETE FROM cc_growthhub_master_tryme_skills WHERE skill_key='{qa_skill_key}'")

        # 1) Add new Master Job Class with custom icon, perks, skills, and tiers
        add_job_form = urllib.parse.urlencode([
            ("id", "0"),
            ("has_job_advanced", "1"),
            ("job_key", qa_job_key),
            ("job_name", "Navigator QA"),
            ("tagline", "Arah strategi dinamis"),
            ("description", "Job class tambahan untuk verifikasi dinamis backend ke frontend."),
            ("icon_key", "compass"),
            ("sort_order", "9"),
            ("is_active", "1"),
            ("perk_icon[]", "people"),
            ("perk_accent[]", "+18% XP"),
            ("perk_text[]", "dari Navigasi Tim"),
            ("perk_badge[]", "+8%"),
            ("perk_badge_type[]", "green"),
            ("skill_icon[]", "target"),
            ("skill_name[]", "Strategy Compass"),
            ("tier_title[1]", "Scout Navigator"),
            ("tier_desc[1]", "Memulai navigasi strategi harian."),
        ]).encode("utf-8")
        r_add = admin_op.open(urllib.request.Request(f"{BACKEND_BASE}/Growthhub/save_job", data=add_job_form, method="POST"))
        h_add = r_add.read().decode("utf-8", "ignore")
        assert r_add.status == 200
        assert "Navigator QA" in h_add and "berhasil ditambahkan" in h_add.lower()

        # Duplicate job_key MUST show clean flash error (zero HTTP 500)
        r_dup = admin_op.open(urllib.request.Request(f"{BACKEND_BASE}/Growthhub/save_job", data=add_job_form, method="POST"))
        h_dup = r_dup.read().decode("utf-8", "ignore")
        assert r_dup.status == 200
        assert "sudah digunakan" in h_dup.lower()
        assert "A Database Error Occurred" not in h_dup

        # Advisor can select newly added Job Class dynamically (NO hardcoded 5-job lock!)
        sel_res = json.loads(
            user_op.open(
                urllib.request.Request(
                    f"{BASE_URL}/growthhub/select_job",
                    data=urllib.parse.urlencode({"job_key": qa_job_key}).encode("utf-8"),
                    method="POST",
                )
            ).read().decode("utf-8")
        )
        assert sel_res["ok"] is True and sel_res["job"]["name"] == "Navigator QA", f"select_job failed: {sel_res}"

        # Verify live rendering on /growthhub/job, /growthhub/evolution, and /growthhub/townhall?tab=hof
        job_html = user_op.open(f"{BASE_URL}/growthhub/job").read().decode("utf-8", "ignore")
        assert "Navigator QA" in job_html
        assert "+18% XP" in job_html
        assert "Strategy Compass" in job_html

        evo_html = user_op.open(f"{BASE_URL}/growthhub/evolution").read().decode("utf-8", "ignore")
        assert "Navigator QA" in evo_html
        assert "Scout<br>Navigator" in evo_html
        assert "Field<br>Navigator QA" in evo_html

        hof_html = user_op.open(f"{BASE_URL}/growthhub/townhall?tab=hof").read().decode("utf-8", "ignore")
        assert "Navigator QA" in hof_html

        # Verify Admin /backend/Growthhub/update_profile accepts custom job_key cleanly
        admin_op.open(
            urllib.request.Request(
                f"{BACKEND_BASE}/Growthhub/update_profile",
                data=urllib.parse.urlencode({"userID": str(uid), "job_key": qa_job_key, "xp_bonus": str(orig_xp_bonus)}).encode("utf-8"),
                method="POST",
            )
        )
        prof_after = _sql_json(f"SELECT job_key FROM cc_growthhub_profile WHERE userID={uid}")
        assert prof_after[0]["job_key"] == qa_job_key, "update_advisor_profile rejected custom dynamic job_key!"

        # Delete custom job while assigned to Advisor -> MUST succeed and auto-reassign Advisor to active fallback job!
        job_row = _sql_json(f"SELECT id FROM cc_growthhub_master_jobs WHERE job_key='{qa_job_key}'")[0]
        r_del = admin_op.open(f"{BACKEND_BASE}/Growthhub/delete_job?id={int(job_row['id'])}")
        h_del = r_del.read().decode("utf-8", "ignore")
        assert r_del.status == 200
        assert "berhasil dihapus" in h_del.lower()
        assert len(_sql_json(f"SELECT id FROM cc_growthhub_master_jobs WHERE job_key='{qa_job_key}'")) == 0
        prof_reassigned = _sql_json(f"SELECT job_key FROM cc_growthhub_profile WHERE userID={uid}")
        assert prof_reassigned[0]["job_key"] != qa_job_key, "Advisor job_key was not safely reassigned after job deletion!"

        # Deleted job MUST vanish immediately on /growthhub/job
        job_html_after = user_op.open(f"{BASE_URL}/growthhub/job").read().decode("utf-8", "ignore")
        assert "Navigator QA" not in job_html_after

        # 2) Master Quest (Weekly) Add -> Live on /quest -> Delete
        admin_op.open(
            urllib.request.Request(
                f"{BACKEND_BASE}/Growthhub/save_quest",
                data=urllib.parse.urlencode({
                    "id": "0",
                    "quest_type": "weekly",
                    "quest_key": qa_quest_key,
                    "title": "QA Weekly Sprint",
                    "description": "Uji dinamis weekly quest",
                    "metric_key": "say_hi",
                    "target_value": "7",
                    "icon_key": "flag",
                    "sort_order": "99",
                    "is_active": "1",
                }).encode("utf-8"),
                method="POST",
            )
        )
        q_html = user_op.open(f"{BASE_URL}/quest?tab=quest&sub=weekly").read().decode("utf-8", "ignore")
        assert "QA Weekly Sprint" in q_html
        q_row = _sql_json(f"SELECT id FROM cc_growthhub_master_quests WHERE quest_key='{qa_quest_key}'")[0]
        admin_op.open(f"{BACKEND_BASE}/Growthhub/delete_quest?id={int(q_row['id'])}")
        assert len(_sql_json(f"SELECT id FROM cc_growthhub_master_quests WHERE quest_key='{qa_quest_key}'")) == 0

        # 3) Master Medal Add -> Live on /growthhub/townhall?tab=medal -> Delete
        admin_op.open(
            urllib.request.Request(
                f"{BACKEND_BASE}/Growthhub/save_medal",
                data=urllib.parse.urlencode({
                    "id": "0",
                    "medal_key": qa_medal_key,
                    "name_line1": "Dynamic",
                    "name_line2": "Pioneer",
                    "metric_key": "outreach",
                    "target_value": "12",
                    "unit_label": "Act",
                    "img_file": "medal_08_growth_driver.png",
                    "sort_order": "99",
                    "is_active": "1",
                }).encode("utf-8"),
                method="POST",
            )
        )
        m_html = user_op.open(f"{BASE_URL}/growthhub/townhall?tab=medal").read().decode("utf-8", "ignore")
        assert "Dynamic" in m_html and "Pioneer" in m_html
        m_row = _sql_json(f"SELECT id FROM cc_growthhub_master_medals WHERE medal_key='{qa_medal_key}'")[0]
        admin_op.open(f"{BACKEND_BASE}/Growthhub/delete_medal?id={int(m_row['id'])}")
        assert len(_sql_json(f"SELECT id FROM cc_growthhub_master_medals WHERE medal_key='{qa_medal_key}'")) == 0

        # 4) Master Try Me Skill Add -> Live on /tryme -> Delete
        admin_op.open(
            urllib.request.Request(
                f"{BACKEND_BASE}/Growthhub/save_tryme_skill",
                data=urllib.parse.urlencode({
                    "id": "0",
                    "skill_key": qa_skill_key,
                    "skill_name": "Referral Pitch QA",
                    "description": "Latihan meminta referral secara natural",
                    "show_in_quickdrill": "1",
                    "show_in_custom": "1",
                    "sort_order": "99",
                    "is_active": "1",
                }).encode("utf-8"),
                method="POST",
            )
        )
        tm_html = user_op.open(f"{BASE_URL}/tryme").read().decode("utf-8", "ignore")
        assert "Referral Pitch QA" in tm_html
        ts_row = _sql_json(f"SELECT id FROM cc_growthhub_master_tryme_skills WHERE skill_key='{qa_skill_key}'")[0]
        admin_op.open(f"{BACKEND_BASE}/Growthhub/delete_tryme_skill?id={int(ts_row['id'])}")
        assert len(_sql_json(f"SELECT id FROM cc_growthhub_master_tryme_skills WHERE skill_key='{qa_skill_key}'")) == 0

        # 5) RBAC: Restricted admin Adrian01 gets 404 on new mutating routes
        restricted = resolve_local_backend_admin("Adrian01")
        cj2 = http.cookiejar.CookieJar()
        op2 = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj2))
        op2.open(urllib.request.Request(
            f"{BACKEND_BASE}/Login/confirm",
            data=urllib.parse.urlencode({"username": restricted["username"], "password": restricted["password"]}).encode("utf-8"),
            method="POST",
        ))
        for route in ("delete_job?id=1", "toggle_job?id=1", "delete_quest?id=1", "delete_medal?id=1", "delete_tryme_skill?id=1"):
            try:
                op2.open(f"{BACKEND_BASE}/Growthhub/{route}")
                assert False, f"Restricted admin should receive 404 on Growthhub/{route}"
            except urllib.error.HTTPError as e:
                assert e.code == 404
    finally:
        _sql_json(f"DELETE FROM cc_growthhub_master_jobs WHERE job_key='{qa_job_key}'")
        _sql_json(f"DELETE FROM cc_growthhub_master_quests WHERE quest_key='{qa_quest_key}'")
        _sql_json(f"DELETE FROM cc_growthhub_master_medals WHERE medal_key='{qa_medal_key}'")
        _sql_json(f"DELETE FROM cc_growthhub_master_tryme_skills WHERE skill_key='{qa_skill_key}'")
        _sql_json(f"UPDATE cc_growthhub_profile SET job_key='{orig_job_key}', xp_bonus={orig_xp_bonus} WHERE userID={uid}")

