import json
import os
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
PHP_BIN = r"D:\xampp\php\php.exe"


def _run_php(code: str) -> str:
    res = subprocess.run(
        [PHP_BIN, "-r", code],
        cwd=str(ROOT),
        capture_output=True,
        text=True,
        timeout=30,
    )
    assert res.returncode == 0, f"PHP failed ({res.returncode}): {res.stderr}\n{res.stdout}"
    return res.stdout


def test_php_syntax_and_zero_bom_on_all_new_and_updated_files():
    php_files = [
        "application/helpers/cc_wla_helper.php",
        "application/helpers/cc_onfire_helper.php",
        "application/helpers/cc_coma_helper.php",
        "application/models/Polis_model.php",
        "application/models/Onfire_model.php",
        "application/models/Coma_model.php",
        "application/models/Growthhub_model.php",
        "application/controllers/Assessment.php",
        "application/controllers/Onfire.php",
        "application/controllers/Coma.php",
        "application/views/Assessment_view.php",
        "application/views/Success_view10.php",
        "application/views/Onfire_view.php",
        "application/views/Coma_view.php",
        "application/views/Growthhub_stats_view.php",
        "application/views/Quest_view.php",
        "application/views/Home_connect_ai.php",
        "application/views/includes/cc_figma_success_card.php",
        "application/views/includes/header.php",
        "application/views/includes/navigation.php",
        "application/views/Success_view.php",
        "application/views/Success_view2.php",
        "application/views/Success_view3.php",
        "application/views/Success_view4.php",
        "application/views/Success_view5.php",
        "application/views/Success_view6.php",
        "application/views/Success_view7.php",
        "application/views/Success_view8.php",
        "application/views/Success_view9.php",
        "application/views/Success_view11.php",
    ]
    for rel in php_files:
        p = ROOT / rel
        assert p.exists(), f"Missing PHP file: {rel}"
        raw = p.read_bytes()
        assert not raw.startswith(b"\xef\xbb\xbf"), f"UTF-8 BOM detected in {rel}"
        lint = subprocess.run([PHP_BIN, "-l", str(p)], capture_output=True, text=True, timeout=20)
        assert lint.returncode == 0, f"Syntax error in {rel}: {lint.stdout} {lint.stderr}"


def test_wla_helper_scoring_and_radar_geometry():
    code = r"""
    define('BASEPATH', '1');
    require 'application/helpers/cc_wla_helper.php';

    // Case 1: High alignment (point9=0 means hard to replace -> security = (9+9+10)/3 = 9.3)
    $high = cc_wla_compute_result([
        'idAssessment' => 101,
        'name' => 'Budi',
        'point1' => 9, 'point2' => 8, 'point3' => 9, 'point4' => 8, 'point5' => 9, 'point6' => 8,
        'point7' => 9, 'point8' => 9, 'point9' => 0,
        'jobdesc' => 'Tim solid', 'jobsats' => 'Bonus', 'jobneg' => 'Stagnan',
        'jobpros' => 'Fleksibel', 'jobhope' => 'Waktu'
    ]);
    $radar = cc_wla_radar_geometry($high['axes']);

    // Case 2: Low alignment + boundary clamping (>10 and <0)
    $low = cc_wla_compute_result([
        'point1' => -5, 'point2' => 2, 'point3' => 1, 'point4' => 2, 'point5' => 3, 'point6' => 2,
        'point7' => 1, 'point8' => 2, 'point9' => 15,
    ]);

    // Case 3: Empty/null record returns 0 (never hardcoded 72 or 7.5)
    $empty = cc_wla_compute_result(null);

    echo json_encode(['high' => $high, 'low' => $low, 'empty' => $empty, 'radar' => $radar]);
    """
    out = json.loads(_run_php(code))

    high = out["high"]
    assert high["overall_score"] >= 80
    assert high["status_label"] == "Sangat Selaras"
    assert len(high["axes"]) == 7
    assert high["axes"][6]["key"] == "keamanan_masa_depan"
    assert abs(high["axes"][6]["score"] - 9.3) < 0.05
    assert len(high["discussions"]) == 5
    assert high["discussions"][0]["answer"] == "Tim solid"

    low = out["low"]
    assert low["points"][0] == 0  # clamped from -5
    assert low["points"][8] == 10  # clamped from 15
    assert low["overall_score"] < 40
    assert low["status_label"] == "Butuh Perubahan"

    empty = out["empty"]
    assert empty["overall_score"] == 0
    assert all(ax["score"] == 0 for ax in empty["axes"])

    radar = out["radar"]
    assert len(radar["rings"]) == 5
    assert len(radar["spokes"]) == 7
    assert len(radar["data_vertices"]) == 7
    assert len(radar["labels"]) == 7


def test_onfire_helper_target_normalization_and_tiers():
    code = r"""
    define('BASEPATH', '1');
    require 'application/helpers/cc_onfire_helper.php';

    $t1 = cc_onfire_resolve_ape_target(100000, 500000000);
    $t2 = cc_onfire_resolve_ape_target(150000000, 500000000);
    $r1 = cc_onfire_compute_row(1, 'LINA LESTARI', 250000000, 5, $t1);
    $r2 = cc_onfire_compute_row(4, 'HAZRAH DESTA', 73242333, 3, $t1);
    $r3 = cc_onfire_compute_row(12, 'ZERO AGENT', 0, 0, $t1);
    $d1 = cc_onfire_format_date_id('2025-12-21');
    $d2 = cc_onfire_format_date_id('2026-10-28');

    echo json_encode(['t1' => $t1, 't2' => $t2, 'r1' => $r1, 'r2' => $r2, 'r3' => $r3, 'd1' => $d1, 'd2' => $d2]);
    """
    out = json.loads(_run_php(code))
    assert out["t1"] == 100000000
    assert out["t2"] == 150000000
    assert out["r1"]["state"] == "achieved" and out["r1"]["pct"] == 100 and out["r1"]["agent_name"] == "Lina Lestari"
    assert out["r2"]["state"] == "progress" and out["r2"]["pct"] == 73
    assert out["r3"]["state"] == "zero" and out["r3"]["pct"] == 0
    assert out["d1"] == "21 Des 2025"
    assert out["d2"] == "28 Okt 2026"


def test_figma_assets_local_zero_temp_urls_and_no_triangle_logo():
    for asset in [
        "dist/img/figma/wla_hero_mountain.png",
        "dist/img/figma/wla_result_sky.png",
        "dist/img/figma/hero_red_wave.png",
    ]:
        p = ROOT / asset
        assert p.exists() and p.stat().st_size > 10_000, f"Invalid asset: {asset}"

    checked_views = [
        "application/views/Assessment_view.php",
        "application/views/Success_view10.php",
        "application/views/Onfire_view.php",
        "application/views/Coma_view.php",
        "application/views/includes/cc_figma_success_card.php",
    ]
    for rel in checked_views:
        src = (ROOT / rel).read_text(encoding="utf-8", errors="ignore")
        assert "figma.com/api/mcp/asset" not in src, f"Temporary Figma URL leaked in {rel}"
        assert "logo_triangle_red.png" not in src, f"Forbidden triangle logo in {rel}"


def test_activity_summary_titles_updated_to_reconnect_and_open_market():
    stats_src = (ROOT / "application/views/Growthhub_stats_view.php").read_text(encoding="utf-8")
    assert ">Say Hi<" in stats_src
    assert ">re-Connect<" in stats_src
    assert ">Learning<" in stats_src
    assert ">Open Market<" in stats_src
    assert ">Conversation<" not in stats_src
    assert ">AI Reflection<" not in stats_src

    model_src = (ROOT / "application/models/Growthhub_model.php").read_text(encoding="utf-8")
    assert "'title'       => 're-Connect'" in model_src
    assert "'title'       => 'Open Market'" in model_src

    quest_src = (ROOT / "application/views/Quest_view.php").read_text(encoding="utf-8")
    assert "re-Connect</span>" in quest_src
    assert "Open Market</span>" in quest_src
    assert "Conversation</span>" not in quest_src
    assert "AI Reflection</span>" not in quest_src


def test_all_legacy_success_views_use_shared_figma_card():
    for fname in [
        "Success_view.php",
        "Success_view2.php",
        "Success_view3.php",
        "Success_view4.php",
        "Success_view5.php",
        "Success_view6.php",
        "Success_view7.php",
        "Success_view8.php",
        "Success_view9.php",
        "Success_view11.php",
    ]:
        src = (ROOT / "application/views" / fname).read_text(encoding="utf-8")
        assert "cc_figma_success_card.php" in src, f"{fname} does not use shared Figma success card"
        assert "Nunito Sans" not in src
        assert "#EBF0F5" not in src


def test_coma_helper_categories_short_names_and_metric_formatters():
    code = r"""
    define('BASEPATH', '1');
    require 'application/helpers/cc_coma_helper.php';

    $defs = cc_coma_category_definitions();
    $icons = [];
    foreach ($defs as $d) {
        $icons[$d['key']] = strpos(cc_coma_icon_svg($d['icon']), '<svg') === 0;
    }
    echo json_encode([
        'count'      => count($defs),
        'keys'       => array_column($defs, 'key'),
        'icons_ok'   => $icons,
        'short_2'    => cc_coma_format_short_name('LINA LESTARI'),
        'short_3'    => cc_coma_format_short_name('SYLVIA ROSIANA DJUNAEDI'),
        'short_1'    => cc_coma_format_short_name('DENDY'),
        'initials'   => cc_coma_initials('Fransisca Rachelia'),
        'date_full'  => cc_coma_format_date_id('2026-10-28'),
        'date_ym'    => cc_coma_format_date_id('2025-12'),
        'ape_jt'     => cc_coma_format_metric(500000000, 'ape'),
        'ape_delta'  => cc_coma_format_metric(120500000, 'ape_delta'),
        'case_cnt'   => cc_coma_format_metric(10, 'case'),
        'xp_cnt'     => cc_coma_format_metric(8100, 'XP'),
    ]);
    """
    out = json.loads(_run_php(code))
    assert out["count"] == 12
    assert out["keys"] == [
        "top_recruiter",
        "top_producer",
        "top_growth",
        "top_discipline",
        "top_activity",
        "top_consistency",
        "top_collaborate",
        "top_leader",
        "top_momentum",
        "top_servant",
        "top_innovation",
        "top_influencer",
    ]
    assert all(out["icons_ok"].values())
    assert out["short_2"] == "Lina L"
    assert out["short_3"] == "Sylvia R"
    assert out["short_1"] == "Dendy"
    assert out["initials"] == "FR"
    assert out["date_full"] == "28 Okt 2026"
    assert out["date_ym"] == "Des 2025"
    assert out["ape_jt"] == "Rp 500,0 Jt APE"
    assert out["ape_delta"] == "+Rp 120,5 Jt APE"
    assert out["case_cnt"] == "10 case"
    assert out["xp_cnt"] == "8.100 XP"
