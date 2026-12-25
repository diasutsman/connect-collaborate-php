<?php
/**
 * Layer 1 Unit Tests: cc_scoring_helper.php
 * Tests pure calculation logic, boundary values (EP/BVA), null/dirty inputs,
 * Financial Snapshot metrics, and Financial Health Check 6-pillar scoring.
 */
define('CC_UNIT_TEST', true);
require_once __DIR__ . '/../../application/helpers/cc_scoring_helper.php';

$passed = 0;
$failed = 0;

function assert_eq($actual, $expected, $label)
{
    global $passed, $failed;
    if ($actual === $expected) {
        $passed++;
    } else {
        $failed++;
        echo "FAIL: $label | expected=" . json_encode($expected) . " actual=" . json_encode($actual) . PHP_EOL;
    }
}

function assert_true($cond, $label)
{
    global $passed, $failed;
    if ($cond) {
        $passed++;
    } else {
        $failed++;
        echo "FAIL: $label" . PHP_EOL;
    }
}

// 1. Formatting & numeric parsing helpers
assert_eq(cc_num('Rp 1.000.000'), 1000000.0, 'cc_num strips Rp and dots');
assert_eq(cc_num('25,500,000'), 25500000.0, 'cc_num strips commas');
assert_eq(cc_num(''), 0.0, 'cc_num empty string returns 0');
assert_eq(cc_num(null), 0.0, 'cc_num null returns 0');
assert_eq(cc_format_rupiah(1400000000), 'Rp 1.400.000.000', 'cc_format_rupiah formats billion');
assert_eq(cc_format_rupiah(-500), 'Rp 0', 'cc_format_rupiah clamps negative to 0');
assert_eq(cc_format_pct(41.7), '41,7%', 'cc_format_pct uses comma decimal');
assert_eq(cc_format_date_id('2026-10-28 12:30:00'), '28 Okt 2026', 'cc_format_date_id Indonesian month');

// 2. Snapshot scoring: Empty / Null safety
$emptySnap = cc_compute_snapshot_metrics(null);
assert_eq($emptySnap['has_data'], false, 'Empty snapshot has_data is false');
assert_eq($emptySnap['protection_score'], 0, 'Empty snapshot score is 0');
assert_eq($emptySnap['status_label'], 'Needs Review', 'Empty snapshot status is Needs Review');
assert_eq($emptySnap['emergency_months'], 0, 'Empty snapshot emergency months is 0');
assert_eq($emptySnap['emergency_min'], 0.0, 'Empty snapshot emergency min is 0 (no fake Rp 9M)');
assert_eq($emptySnap['emergency_max'], 0.0, 'Empty snapshot emergency max is 0 (no fake Rp 18M)');
assert_true(count($emptySnap['recommendations']) === 3, 'Empty snapshot produces 3 recommendations');
assert_eq($emptySnap['recommendations'][0], 'Lengkapi data polis jiwa dan pengeluaran bulanan untuk menghitung kebutuhan perlindungan jiwa Anda.', 'Empty snapshot prompts to complete life policy and monthly expense data instead of Pertahankan');
assert_true(stripos($emptySnap['recommendations'][2], 'Lengkapi pengeluaran bulanan') !== false, 'Empty snapshot gives honest emergency fund prompt');

// 2a. Snapshot scoring: Zero UP & zero expenses also outputs honest prompt
$zeroSnap = cc_compute_snapshot_metrics(array(
    'biaya_hidup' => 0,
    'life_amt' => 0,
    'sum_insured' => 0,
));
assert_eq($zeroSnap['recommendations'][0], 'Lengkapi data polis jiwa dan pengeluaran bulanan untuk menghitung kebutuhan perlindungan jiwa Anda.', 'Zero UP and zero expenses prompts to complete data');

// 2b. Snapshot scoring: No cross-contamination when crisis_cover == 0
$noCrisisSnap = cc_compute_snapshot_metrics(array(
    'biaya_hidup' => 8000000,
    'life_amt' => 1000000000,
    'crisis_cover' => 0,
    'sum_insured' => 0,
    'health_insurance' => 0,
    'dana_darurat' => 0,
));
assert_eq($noCrisisSnap['up_jiwa_actual'], 1000000000.0, 'Life UP preserved when crisis_cover is 0');
assert_eq($noCrisisSnap['up_kritis_actual'], 0.0, 'Critical illness UP is 0 when crisis_cover is 0 (no cross-contamination from life_amt)');
assert_eq($noCrisisSnap['pct_kritis'], 0.0, 'Critical illness pct is 0 when crisis_cover is 0');

// 3. Snapshot scoring: Moderate Figma scenario (Jiwa ~41.7%, Kritis ~208.3%, Health needs review, 0 months EF)
$modSnap = cc_compute_snapshot_metrics(array(
    'biaya_hidup' => 8000000,
    'cicilan_rumah' => 0,
    'cicilan_mobil' => 0,
    'cicilan_gadget' => 0,
    'cicilan_lainnya' => 0,
    'biaya_anak' => 0,
    'biaya_ortu' => 0,
    'biaya_lainnya' => 0,
    'life_amt' => 1000000000,
    'sum_insured' => 1000000000,
    'health_insurance' => 1,
    'limit_harian' => 500000,
    'exception_claim' => 0,
    'dana_darurat' => 0,
    'last_update' => '2026-10-28 09:00:00',
));
assert_eq($modSnap['monthly_expense'], 8000000.0, 'Monthly expense exact');
assert_eq($modSnap['nilai_ekonomi'], 96000000.0, 'Annual economic value exact');
assert_eq($modSnap['up_jiwa_ideal'], 2400000000.0, 'Ideal life UP = annual / 4%');
assert_eq($modSnap['pct_jiwa'], 41.7, 'Figma exact 41.7% Jiwa');
assert_eq($modSnap['pct_kritis'], 208.3, 'Figma exact 208.3% Kritis');
assert_eq($modSnap['health_label'], 'Perlu Ditinjau', 'Health needs review Title Case matches Figma');
assert_eq($modSnap['status_label'], 'Moderate', 'Moderate status band');
assert_eq($modSnap['last_update_label'], '28 Okt 2026', 'Formatted date matches Figma');

// 4. Snapshot scoring: Strong scenario (>= 80)
$strongSnap = cc_compute_snapshot_metrics(array(
    'biaya_hidup' => 5000000,
    'life_amt' => 2000000000,
    'sum_insured' => 500000000,
    'health_insurance' => 1,
    'limit_harian' => 2000000,
    'exception_claim' => 1,
    'dana_darurat' => 60000000,
));
assert_eq($strongSnap['status_label'], 'Strong', 'Strong snapshot status');
assert_true($strongSnap['protection_score'] >= 95, 'Strong snapshot score >= 95');
assert_eq($strongSnap['health_ok'], true, 'Health OK when active + limit >= 1M + knows exclusions');
assert_true(stripos($strongSnap['recommendations'][0], 'Pertahankan uang pertanggungan jiwa Anda') !== false, 'Strong snapshot keeps Pertahankan recommendation when UP >= ideal > 0');

// 4b. Financial Health Check scoring: Empty / Null input returns has_data=false, score=0, BELUM DIISI
$emptyFhc = cc_compute_health_check_metrics(null);
assert_eq($emptyFhc['has_data'], false, 'Empty FHC has_data is false');
assert_eq($emptyFhc['overall_score'], 0, 'Empty FHC score is 0 (never fake 51)');
assert_eq($emptyFhc['status'], 'BELUM DIISI', 'Empty FHC status is BELUM DIISI');
assert_eq(count($emptyFhc['pillars']), 6, 'Empty FHC still has 6 zero-scored pillars');
assert_eq($emptyFhc['pillars'][0]['score'], 0, 'Empty FHC pillar score is 0');

// 5. Financial Health Check scoring: Borderline vs Healthy vs Symptomatic
$borderlineFhc = cc_compute_health_check_metrics(array(
    'saving' => 'Kalau lagi ada maunya',
    'spending' => 'Tahu anggaran tapi tidak mencatat',
    'dana' => '3-6 kali pengeluaran bulanan',
    'amount' => '10%-30%',
    'proteksi' => 'Asuransi Jiwa, Asuransi Kesehatan',
    'investasi' => 'Kadang-kadang saja',
    'rencana' => 'Deposito, Reksa Dana',
    'goals' => 'Membeli Rumah, Dana Pensiun',
    'last_update' => '2026-10-28 10:00:00',
));
assert_true($borderlineFhc['overall_score'] >= 60 && $borderlineFhc['overall_score'] <= 85, 'Borderline/Average score in valid mid-range');
assert_eq(count($borderlineFhc['pillars']), 6, 'FHC always returns 6 pillars');
assert_true(count($borderlineFhc['blind_spots']) >= 1, 'FHC identifies blind spots');
assert_eq(count($borderlineFhc['next_steps']), 4, 'FHC returns 4 next steps');

$healthyFhc = cc_compute_health_check_metrics(array(
    'saving' => 'Rutin & konsisten setiap bulan',
    'spending' => 'Mencatat semua pengeluaran',
    'dana' => '> 6 kali pengeluaran bulanan',
    'amount' => '10%-30%',
    'proteksi' => 'Asuransi Jiwa, Asuransi Kesehatan, Asuransi Sakit Kritis, Asuransi Aset',
    'investasi' => 'Ya, rutin berinvestasi',
    'rencana' => 'Deposito, Reksa Dana, Saham, Emas',
    'goals' => 'Rumah, Pendidikan, Pensiun',
));
assert_eq($healthyFhc['has_data'], true, 'Healthy FHC has_data is true');
assert_eq($healthyFhc['status'], 'HEALTHY/FIT', 'Healthy FHC status');
assert_true($healthyFhc['overall_score'] >= 85, 'Healthy FHC score >= 85');
assert_true($healthyFhc['blueprint_focus'] !== $symptFocusCheck = 'Perkuat proteksi keluarga & tingkatkan dana darurat.', 'Healthy FHC blueprint_focus is dynamic');

$symptFhc = cc_compute_health_check_metrics(array(
    'saving' => 'Habis terus setiap bulan',
    'spending' => 'Membeli semua barang yang diinginkan',
    'dana' => 'Tidak punya dana darurat',
    'amount' => '>70%',
    'proteksi' => 'Belum memiliki proteksi',
    'investasi' => 'Tidak / Belum mulai',
    'rencana' => '',
    'goals' => '',
));
assert_eq($symptFhc['status'], 'SYMPTOMATIC', 'Symptomatic FHC status');
assert_true($symptFhc['overall_score'] < 50, 'Symptomatic FHC score < 50');

echo "UNIT TEST RESULT: passed=$passed failed=$failed" . PHP_EOL;
exit($failed > 0 ? 1 : 0);
