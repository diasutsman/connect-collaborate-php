"""Layer 1 Unit Tests: Verify Simple_xlsx OOXML generator and GrowthHub backend files."""
import io
import subprocess
import xml.etree.ElementTree as ET
import zipfile
from pathlib import Path

REPO = Path(__file__).resolve().parents[2]
PHP_BIN = r"D:\xampp\php\php.exe"


def test_simple_xlsx_generates_valid_multisheet_ooxml():
    script = r"""
define('BASEPATH', 'dummy/');
require 'backend/application/libraries/Simple_xlsx.php';
$x = new Simple_xlsx();
$x->add_sheet('Profil XP', array('No', 'Nama', 'XP'), array(
    array(1, 'Albert & Team <Test>', 4500),
    array(2, 'William', 1200),
));
$x->add_sheet('Habit Logs', array('Tanggal', 'Habit'), array(
    array('2026-12-13', 'Say Hi to 3 People'),
));
echo base64_encode($x->build_binary());
"""
    proc = subprocess.run([PHP_BIN, "-r", script], cwd=str(REPO), capture_output=True, text=True, check=True)
    import base64
    raw = base64.b64decode(proc.stdout.strip())
    assert raw[:2] == b"PK", "XLSX output must be a valid PKZIP archive"

    with zipfile.ZipFile(io.BytesIO(raw), "r") as zf:
        names = set(zf.namelist())
        assert "[Content_Types].xml" in names
        assert "xl/workbook.xml" in names
        assert "xl/styles.xml" in names
        assert "xl/worksheets/sheet1.xml" in names
        assert "xl/worksheets/sheet2.xml" in names

        wb = ET.fromstring(zf.read("xl/workbook.xml"))
        ns = {"s": "http://schemas.openxmlformats.org/spreadsheetml/2006/main"}
        sheet_names = [el.attrib["name"] for el in wb.findall(".//s:sheet", ns)]
        assert sheet_names == ["Profil XP", "Habit Logs"]

        s1 = zf.read("xl/worksheets/sheet1.xml").decode("utf-8")
        assert "Albert &amp; Team &lt;Test&gt;" in s1
        assert "<v>4500</v>" in s1


def test_backend_growthhub_files_and_sidebar_present():
    assert (REPO / "backend" / "application" / "controllers" / "Growthhub.php").exists()
    assert (REPO / "backend" / "application" / "models" / "Growthhub_model.php").exists()
    assert (REPO / "backend" / "application" / "views" / "Growthhub_master_view.php").exists()
    assert (REPO / "backend" / "application" / "views" / "Growthhub_data_view.php").exists()
    nav = (REPO / "backend" / "application" / "views" / "includes" / "navigation_new.php").read_text(encoding="utf-8")
    assert "Master GrowthHub" in nav
    assert "Data &amp; Export GrowthHub" in nav
    master_view = (REPO / "backend" / "application" / "views" / "Growthhub_master_view.php").read_text(encoding="utf-8")
    for token in ('id="mh_trigger"', 'id="mh_target"', 'id="mh_action_url"', "Validasi / Koneksi Fitur"):
        assert token in master_view, f"Missing soft-coded trigger control in Growthhub_master_view.php: {token}"


def test_growthhub_trigger_catalog_and_sanitization():
    import json

    script = r"""
define('BASEPATH', 'dummy/');
class CI_Model { public function __construct() {} }
require 'application/models/Growthhub_model.php';
echo json_encode(array(
    'keys'        => array_keys(Growthhub_model::trigger_catalog()),
    'norm_valid'  => Growthhub_model::normalize_trigger_type('TRYME_ANY'),
    'norm_bad'    => Growthhub_model::normalize_trigger_type('bogus_trigger'),
    'url_default' => Growthhub_model::resolve_action_url('project100_prospect', ''),
    'url_custom'  => Growthhub_model::resolve_action_url('tryme_any', '/tryme?screen=unlimited'),
    'url_xss'     => Growthhub_model::resolve_action_url('tryme_any', 'javascript:alert(1)'),
    'url_trav'    => Growthhub_model::resolve_action_url('project100_prospect', '../secret'),
));
"""
    proc = subprocess.run([PHP_BIN, "-r", script], cwd=str(REPO), capture_output=True, text=True, check=True)
    res = json.loads(proc.stdout.strip())
    assert "manual" in res["keys"]
    assert "tryme_any" in res["keys"]
    assert "project100_prospect" in res["keys"]
    assert res["norm_valid"] == "tryme_any"
    assert res["norm_bad"] == "manual"
    assert res["url_default"] == "productivity/add_prospect"
    assert res["url_custom"] == "tryme?screen=unlimited"
    assert res["url_xss"] == "tryme"
    assert res["url_trav"] == "productivity/add_prospect"


def test_dynamic_growthhub_catalog_helper_and_job_icons():
    import json

    script = r"""
define('BASEPATH', 'dummy/');
require 'application/helpers/cc_growthhub_catalog_helper.php';
require 'application/helpers/cc_ui_icons_helper.php';

$customRow = array(
    'id'          => 99,
    'job_key'     => 'navigator',
    'job_name'    => 'Navigator',
    'tagline'     => 'Penentu arah strategi tim',
    'description' => 'Memimpin peta strategi pertumbuhan nasabah.',
    'icon_key'    => 'compass',
    'perks_json'  => json_encode(array(
        array('icon' => 'people', 'accent' => '+14% XP', 'text' => 'dari Strategi', 'badge' => '+7%', 'badge_type' => 'green'),
    )),
    'skills_json' => json_encode(array(
        array('icon' => 'target', 'name' => 'Route Mastery'),
    )),
    'tiers_json'  => json_encode(array(
        '1' => array('Scout Navigator', 'Memetakan peluang awal.'),
        '2' => array('Lead Navigator',  'Mengarahkan strategi tim.'),
    )),
    'sort_order'  => 6,
    'is_active'   => 1,
);
$hydrated = cc_gh_hydrate_job_entry($customRow, 1);

$iconSvgs = array();
foreach (array_keys(cc_gh_job_icon_catalog()) as $ik) {
    $svg = cc_job_icon_svg($ik, 20, '#FFFFFF');
    $iconSvgs[$ik] = (strpos($svg, '<svg') === 0);
}

echo json_encode(array(
    'slug_custom'   => cc_gh_normalize_slug('My Super Job!!', 'Fallback', '', 32),
    'slug_fallback' => cc_gh_normalize_slug('', 'Growth Leader 2026', '', 32),
    'slug_prefix'   => cc_gh_normalize_slug('weekly_bonus', 'Bonus', 'weekly_', 64),
    'hydrated_key'  => $hydrated['key'],
    'hydrated_icon' => $hydrated['icon_key'],
    'hydrated_perk' => $hydrated['perks'][0]['accent'],
    'hydrated_sk'   => $hydrated['skills'][0]['name'],
    'hydrated_evo'  => $hydrated['evo_name'],
    'hydrated_next' => $hydrated['next_name'],
    'hydrated_t5'   => $hydrated['tiers'][5][0],
    'seed_jobs'     => count(cc_gh_default_jobs_seed()),
    'seed_quests'   => count(cc_gh_default_quests_seed()),
    'seed_medals'   => count(cc_gh_default_medals_seed()),
    'seed_skills'   => count(cc_gh_default_tryme_skills_seed()),
    'all_icons_ok'  => !in_array(false, $iconSvgs, true),
    'icon_count'    => count($iconSvgs),
));
"""
    proc = subprocess.run([PHP_BIN, "-r", script], cwd=str(REPO), capture_output=True, text=True, check=True)
    res = json.loads(proc.stdout.strip())
    assert res["slug_custom"] == "my_super_job"
    assert res["slug_fallback"] == "growth_leader_2026"
    assert res["slug_prefix"] == "weekly_bonus"
    assert res["hydrated_key"] == "navigator"
    assert res["hydrated_icon"] == "compass"
    assert res["hydrated_perk"] == "+14% XP"
    assert res["hydrated_sk"] == "Route Mastery"
    assert res["hydrated_evo"] == "Lv.1 Scout Navigator"
    assert res["hydrated_next"] == "Lv.2 Lead Navigator"
    assert res["hydrated_t5"] == "Master Navigator"
    assert res["seed_jobs"] == 5
    assert res["seed_quests"] == 11
    assert res["seed_medals"] == 16
    assert res["seed_skills"] == 5
    assert res["all_icons_ok"] is True and res["icon_count"] >= 12


def test_no_hardcoded_job_whitelists_and_all_master_tabs_have_crud_confirm():
    import re

    bad_patterns = (
        r"array\(\s*'shifter'\s*,\s*'fighter'\s*,\s*'sniper'",
        r"array\(\s*'Shifter'\s*,\s*'Fighter'\s*,\s*'Sniper'",
        r"5 Job Class GrowthHub",
    )
    for folder in (REPO / "application", REPO / "backend" / "application"):
        for php_file in folder.rglob("*.php"):
            txt = php_file.read_text(encoding="utf-8", errors="ignore")
            for pat in bad_patterns:
                assert not re.search(pat, txt), f"Hardcoded job pattern {pat} found in {php_file}"

    partials = REPO / "backend" / "application" / "views" / "growthhub_partials"
    for partial_name, add_btn_id, del_route in (
        ("tab_jobs.php", 'id="btnAddMasterJob"', "Growthhub/delete_job"),
        ("tab_quests.php", 'id="btnAddMasterQuest"', "Growthhub/delete_quest"),
        ("tab_medals.php", 'id="btnAddMasterMedal"', "Growthhub/delete_medal"),
        ("tab_tryme_skills.php", 'id="btnAddMasterTrymeSkill"', "Growthhub/delete_tryme_skill"),
    ):
        html = (partials / partial_name).read_text(encoding="utf-8")
        assert add_btn_id in html, f"Missing Add button {add_btn_id} in {partial_name}"
        assert del_route in html, f"Missing Delete route {del_route} in {partial_name}"
        assert "return confirm(" in html, f"Missing delete confirmation dialog in {partial_name}"


def test_daily4_auto_habits_have_no_tooltip_attr_and_friendly_done_copy():
    """Auto-validated Daily 4 & GrowthHub buttons must never carry HTML title tooltips (hijacked by jQuery UI on mobile)."""
    import json

    for rel in (
        "application/views/Home_connect_ai.php",
        "application/views/Growthhub_view.php",
    ):
        html = (REPO / rel).read_text(encoding="utf-8")
        assert "Buka fitur terkait untuk menyelesaikan tugas ini" not in html, f"Old pre-nav tooltip still in {rel}"
        assert "Terverifikasi otomatis dari aktivitas aplikasi" not in html, f"Old awkward copy still in {rel}"
        assert 'class="cc-d4-check is-auto-go"' in html or 'class="gh-check-btn is-auto-go"' in html
        assert "data-done-msg=" in html, f"Missing data-done-msg toast hook in {rel}"

    script = r"""
define('BASEPATH', 'd:/xampp/htdocs/connect-collaborate/system/');
class CI_Model {}
require_once 'd:/xampp/htdocs/connect-collaborate/application/models/Growthhub_model.php';
echo json_encode(array(
    'p100_1' => Growthhub_model::build_auto_done_message('project100_prospect', 1, 'Add 1 New Name to Project 100'),
    'p100_3' => Growthhub_model::build_auto_done_message('project100_prospect', 3, 'Add 3 Names'),
    'tryme_1' => Growthhub_model::build_auto_done_message('tryme_any', 1, 'Solve 1 Study Case'),
    'tryme_2' => Growthhub_model::build_auto_done_message('tryme_any', 2, 'Solve 2 Study Cases'),
    'ai' => Growthhub_model::build_auto_done_message('connect_ai_chat', 1, 'Chat AI'),
    'fallback' => Growthhub_model::build_auto_done_message('unknown', 1, 'Custom Auto'),
), JSON_UNESCAPED_UNICODE);
"""
    proc = subprocess.run([PHP_BIN, "-r", script], cwd=str(REPO), capture_output=True, text=True, check=True)
    res = json.loads(proc.stdout.strip())
    assert "Project 100" in res["p100_1"] and "1 nama prospek baru" in res["p100_1"]
    assert "3 nama prospek baru" in res["p100_3"]
    assert "Try Me" in res["tryme_1"] and "1 studi kasus" in res["tryme_1"]
    assert "2 studi kasus" in res["tryme_2"]
    assert "Connect AI" in res["ai"]
    assert "Custom Auto" in res["fallback"]
    for v in res.values():
        assert "aktivitas aplikasi" not in v.lower()


def test_profile_figma_shell_exposes_agent_code_and_unit_code_inputs():
    """Unified Figma Profile shell must expose Agent Code & Unit Code fields for Advisors/Partners and submit them on save."""
    html = (REPO / "application" / "views" / "Profile_view.php").read_text(encoding="utf-8")
    assert 'id="mobInAgentCode"' in html
    assert 'id="mobInUnitCode"' in html
    assert 'id="mobValAgentCode"' in html
    assert 'id="mobValUnitCode"' in html
    assert "fd.append('unit_code', unitCode);" in html
    assert "fd.append('agent_code', agentCode);" in html



