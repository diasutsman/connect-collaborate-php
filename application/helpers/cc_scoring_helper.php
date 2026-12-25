<?php
defined('BASEPATH') OR defined('CC_UNIT_TEST') OR exit('No direct script access allowed');

if (!function_exists('cc_num')) {
    function cc_num($val)
    {
        if (is_int($val) || is_float($val)) {
            return (float) $val;
        }
        $clean = preg_replace('/[^0-9\-]/', '', (string) $val);
        return $clean === '' || $clean === '-' ? 0.0 : (float) $clean;
    }
}

if (!function_exists('cc_format_rupiah')) {
    function cc_format_rupiah($amount)
    {
        $n = round(max(0.0, (float) $amount));
        return 'Rp ' . number_format($n, 0, ',', '.');
    }
}

if (!function_exists('cc_format_pct')) {
    function cc_format_pct($pct, $decimals = 1)
    {
        return number_format((float) $pct, $decimals, ',', '.') . '%';
    }
}

if (!function_exists('cc_format_date_id')) {
    function cc_format_date_id($dateStr)
    {
        if (empty($dateStr)) {
            return '-';
        }
        $ts = strtotime((string) $dateStr);
        if ($ts === false) {
            return (string) $dateStr;
        }
        $months = array(
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        );
        $m = (int) date('n', $ts);
        return date('d', $ts) . ' ' . $months[$m] . ' ' . date('Y', $ts);
    }
}

if (!function_exists('cc_compute_snapshot_metrics')) {
    /**
     * Pure calculation engine for Financial Snapshot (Protection Health Check / Polis).
     * Accepts a DB row object or associative array from `polis_answer`.
     */
    function cc_compute_snapshot_metrics($answer)
    {
        $row = is_object($answer) ? (array) $answer : (is_array($answer) ? $answer : array());
        $has_data = !empty($row);

        $biaya_hidup     = cc_num(isset($row['biaya_hidup']) ? $row['biaya_hidup'] : 0);
        $cicilan_rumah   = cc_num(isset($row['cicilan_rumah']) ? $row['cicilan_rumah'] : 0);
        $cicilan_mobil   = cc_num(isset($row['cicilan_mobil']) ? $row['cicilan_mobil'] : 0);
        $cicilan_gadget  = cc_num(isset($row['cicilan_gadget']) ? $row['cicilan_gadget'] : 0);
        $cicilan_lainnya = cc_num(isset($row['cicilan_lainnya']) ? $row['cicilan_lainnya'] : 0);
        $biaya_anak      = cc_num(isset($row['biaya_anak']) ? $row['biaya_anak'] : 0);
        $biaya_ortu      = cc_num(isset($row['biaya_ortu']) ? $row['biaya_ortu'] : 0);
        $biaya_lainnya   = cc_num(isset($row['biaya_lainnya']) ? $row['biaya_lainnya'] : 0);
        $dana_darurat    = cc_num(isset($row['dana_darurat']) ? $row['dana_darurat'] : 0);

        $total_cicilan    = $cicilan_rumah + $cicilan_mobil + $cicilan_gadget + $cicilan_lainnya;
        $total_tanggungan = $biaya_anak + $biaya_ortu + $biaya_lainnya;
        $monthly_expense  = $biaya_hidup + $total_cicilan + $total_tanggungan;
        $nilai_ekonomi    = $monthly_expense * 12.0;

        $up_jiwa_ideal   = $nilai_ekonomi > 0 ? ($nilai_ekonomi / 0.04) : 0.0;
        $up_kritis_ideal = $nilai_ekonomi * 5.0;

        $life_amt    = cc_num(isset($row['life_amt']) ? $row['life_amt'] : 0);
        $sum_insured = cc_num(isset($row['sum_insured']) ? $row['sum_insured'] : 0);

        // Legacy fallback ONLY when life_amt wasn't stored in rupiah (< 1000) and sum_insured is a real rupiah amount (>= 1M).
        $up_jiwa_actual = ($life_amt < 1000.0 && $sum_insured >= 1000000.0) ? $sum_insured : $life_amt;

        // NEVER copy life_amt into up_kritis_actual when crisis_cover == 0.
        $crisis_cover_flag = array_key_exists('crisis_cover', $row)
            ? (!empty($row['crisis_cover']) && (string) $row['crisis_cover'] !== '0')
            : ($sum_insured > 0.0);
        $up_kritis_actual = $crisis_cover_flag ? $sum_insured : 0.0;

        $pct_jiwa   = $up_jiwa_ideal > 0 ? round(($up_jiwa_actual / $up_jiwa_ideal) * 100.0, 1) : 0.0;
        $pct_kritis = $up_kritis_ideal > 0 ? round(($up_kritis_actual / $up_kritis_ideal) * 100.0, 1) : 0.0;

        $gap_jiwa   = max(0.0, $up_jiwa_ideal - $up_jiwa_actual);
        $gap_kritis = max(0.0, $up_kritis_ideal - $up_kritis_actual);
        $kritis_multiple = $up_kritis_ideal > 0 ? round($up_kritis_actual / $up_kritis_ideal, 2) : 0.0;

        $has_health   = !empty($row['health_insurance']) && (string) $row['health_insurance'] !== '0';
        $limit_harian = $has_health ? cc_num(isset($row['limit_harian']) ? $row['limit_harian'] : 0) : 0.0;
        $know_claim   = !empty($row['exception_claim']) && (string) $row['exception_claim'] !== '0';
        $health_ok    = ($has_health && $limit_harian >= 1000000.0 && $know_claim);
        $health_score = $health_ok ? 100.0 : ($has_health ? 50.0 : 0.0);
        $health_label = $health_ok ? 'Memadai' : 'Perlu Ditinjau';

        $emergency_months = $monthly_expense > 0 ? (int) floor($dana_darurat / $monthly_expense) : 0;
        $emergency_score  = min(100.0, ($emergency_months / 6.0) * 100.0);

        $jiwa_score   = min(100.0, $pct_jiwa);
        $kritis_score = min(100.0, $pct_kritis);

        $protection_score = (int) round(
            ($jiwa_score * 0.35) +
            ($kritis_score * 0.25) +
            ($health_score * 0.20) +
            ($emergency_score * 0.20)
        );
        $protection_score = max(0, min(100, $protection_score));

        if ($protection_score >= 80) {
            $status_label = 'Strong';
            $status_desc  = 'Perlindungan finansial Anda sudah kuat dan siap menghadapi berbagai risiko penting.';
        } elseif ($protection_score >= 50) {
            $status_label = 'Moderate';
            $status_desc  = 'Perlindungan Anda sudah ada, namun masih perlu penguatan di beberapa area penting.';
        } else {
            $status_label = 'Needs Review';
            $status_desc  = 'Perlindungan finansial Anda masih rentan terhadap risiko besar dan perlu segera diperkuat.';
        }

        $recommendations = array();
        if ($gap_jiwa > 0) {
            $recommendations[] = 'Tingkatkan perlindungan jiwa sebesar ' . cc_format_rupiah($gap_jiwa) . ' agar sesuai kebutuhan keluarga.';
        } elseif ($up_jiwa_actual <= 0.0 || $up_jiwa_ideal <= 0.0) {
            $recommendations[] = 'Lengkapi data polis jiwa dan pengeluaran bulanan untuk menghitung kebutuhan perlindungan jiwa Anda.';
        } else {
            $recommendations[] = 'Pertahankan uang pertanggungan jiwa Anda dan tinjau berkala seiring perubahan tanggungan.';
        }
        if (!$health_ok) {
            $recommendations[] = 'Evaluasi kembali manfaat kesehatan (limit, jaringan dan pengecualian).';
        } else {
            $recommendations[] = 'Pastikan jaringan rumah sakit dan batas limit kamar rawat inap tetap sesuai inflasi medis.';
        }

        $ideal_min = $monthly_expense > 0 ? ($monthly_expense * 3.0) : 0.0;
        $ideal_max = $monthly_expense > 0 ? ($monthly_expense * 6.0) : 0.0;
        if ($monthly_expense <= 0.0) {
            $recommendations[] = 'Lengkapi pengeluaran bulanan untuk menghitung dana darurat ideal.';
        } elseif ($emergency_months < 6) {
            $recommendations[] = 'Siapkan dana darurat minimal 3-6 bulan pengeluaran (' . cc_format_rupiah($ideal_min) . ' - ' . cc_format_rupiah($ideal_max) . ').';
        } else {
            $recommendations[] = 'Dana darurat Anda sudah ideal (' . $emergency_months . ' bulan pengeluaran); alokasikan surplus ke investasi jangka panjang.';
        }

        $coverage_raw = isset($row['coverage_hospital']) ? trim((string) $row['coverage_hospital']) : '';

        return array(
            'has_data'           => $has_data,
            'monthly_expense'    => $monthly_expense,
            'total_cicilan'      => $total_cicilan,
            'total_tanggungan'   => $total_tanggungan,
            'nilai_ekonomi'      => $nilai_ekonomi,
            'up_jiwa_actual'     => $up_jiwa_actual,
            'up_jiwa_ideal'      => $up_jiwa_ideal,
            'pct_jiwa'           => $pct_jiwa,
            'gap_jiwa'           => $gap_jiwa,
            'crisis_cover'       => $crisis_cover_flag,
            'up_kritis_actual'   => $up_kritis_actual,
            'up_kritis_ideal'    => $up_kritis_ideal,
            'pct_kritis'         => $pct_kritis,
            'gap_kritis'         => $gap_kritis,
            'kritis_multiple'    => $kritis_multiple,
            'has_health'         => $has_health,
            'limit_harian'       => $limit_harian,
            'coverage_hospital'  => $coverage_raw !== '' ? $coverage_raw : '-',
            'know_claim'         => $know_claim,
            'health_ok'          => $health_ok,
            'health_label'       => $health_label,
            'dana_darurat'       => $dana_darurat,
            'emergency_months'   => $emergency_months,
            'emergency_min'      => $ideal_min,
            'emergency_max'      => $ideal_max,
            'protection_score'   => $protection_score,
            'status_label'       => $status_label,
            'status_desc'        => $status_desc,
            'recommendations'    => $recommendations,
            'last_update_label'  => cc_format_date_id(isset($row['last_update']) ? $row['last_update'] : ''),
        );
    }
}

if (!function_exists('cc_compute_health_check_metrics')) {
    /**
     * Pure calculation engine for Connect AI Financial Health Check (`checkfin_answer`).
     * Preserves legacy 16-point scoring rules and maps them to Figma's 6-pillar 0-100 index.
     * Returns has_data=false and score=0 when input is null/empty (never fabricates fake scores).
     */
    function cc_compute_health_check_metrics($checkfin)
    {
        $row = is_object($checkfin) ? (array) $checkfin : (is_array($checkfin) ? $checkfin : array());

        $saving   = isset($row['saving']) ? trim((string) $row['saving']) : '';
        $dana     = isset($row['dana']) ? trim((string) $row['dana']) : '';
        $spending = isset($row['spending']) ? trim((string) $row['spending']) : '';
        $amount   = isset($row['amount']) ? trim((string) $row['amount']) : '';
        $proteksi = isset($row['proteksi']) ? trim((string) $row['proteksi']) : '';
        $invest   = isset($row['investasi']) ? trim((string) $row['investasi']) : '';
        $rencana  = isset($row['rencana']) ? trim((string) $row['rencana']) : '';
        $goals    = isset($row['goals']) ? trim((string) $row['goals']) : '';

        $has_any_answer = ($saving !== '' || $dana !== '' || $spending !== '' || $amount !== '' || $proteksi !== '' || $invest !== '' || $rencana !== '' || $goals !== '');

        if (empty($row) || !$has_any_answer) {
            return array(
                'has_data'          => false,
                'overall_score'     => 0,
                'status'            => 'BELUM DIISI',
                'badge_class'       => 'cc-badge-yellow',
                'summary'           => 'Belum ada hasil Financial Health Check. Mulai pengisian untuk melihat kondisi 6 pilar finansialmu.',
                'pillars'           => array(
                    array('key' => 'cashflow', 'label' => 'Cash flow', 'short' => 'Cashflow', 'score' => 0, 'icon' => 'coins'),
                    array('key' => 'dana_darurat', 'label' => 'Dana Darurat', 'short' => 'Dana Darurat', 'score' => 0, 'icon' => 'briefcase'),
                    array('key' => 'utang', 'label' => 'Utang', 'short' => 'Utang', 'score' => 0, 'icon' => 'wallet'),
                    array('key' => 'proteksi', 'label' => 'Proteksi', 'short' => 'Proteksi', 'score' => 0, 'icon' => 'shield'),
                    array('key' => 'investasi', 'label' => 'Investasi', 'short' => 'Investasi', 'score' => 0, 'icon' => 'growth'),
                    array('key' => 'tujuan', 'label' => 'Tujuan Finansial', 'short' => 'Tujuan', 'score' => 0, 'icon' => 'target'),
                ),
                'blind_spots'       => array(),
                'blueprint_focus'   => 'Lengkapi Financial Health Check terlebih dahulu untuk melihat prioritas fokus keuanganmu.',
                'next_steps'        => array(
                    'Mulai Financial Health Check untuk memetakan kondisi 6 pilar finansialmu.',
                ),
                'last_update_label' => '-',
            );
        }

        // Pillar 1: Cash flow (saving + spending)
        $p_saving = 2;
        if (stripos($saving, 'rutin & konsisten') !== false || stripos($saving, 'rutin dan konsisten') !== false) $p_saving = 4;
        elseif (stripos($saving, 'ada maunya') !== false) $p_saving = 3;
        elseif (stripos($saving, 'uang lebih') !== false) $p_saving = 2;
        elseif (stripos($saving, 'habis terus') !== false) $p_saving = 1;

        $p_spend = 2;
        if (stripos($spending, 'mencatat semua') !== false) $p_spend = 4;
        elseif (stripos($spending, 'tidak mencatat') !== false) $p_spend = 3;
        elseif (stripos($spending, 'spontan') !== false) $p_spend = 2;
        elseif (stripos($spending, 'semua barang') !== false) $p_spend = 1;

        $cashflow_score = (int) round((($p_saving + $p_spend) / 8.0) * 100);

        // Pillar 2: Dana Darurat
        $p_dana = 2;
        if ((stripos($dana, '6 kali') !== false || stripos($dana, '≥ 6') !== false || stripos($dana, '>= 6') !== false) && stripos($dana, '3-6') === false) $p_dana = 4;
        elseif (stripos($dana, '3-6') !== false) $p_dana = 3;
        elseif (stripos($dana, '3 kali') !== false || stripos($dana, '< 3') !== false || stripos($dana, 'dibawah 3') !== false) $p_dana = 2;
        elseif (stripos($dana, 'tidak punya') !== false || stripos($dana, 'belum punya') !== false) $p_dana = 1;
        $dana_score = $p_dana * 25;

        // Pillar 3: Utang / Spending ratio
        $p_amount = 3;
        if (stripos($amount, '10%-30%') !== false) $p_amount = 4;
        elseif (stripos($amount, '30%-50%') !== false) $p_amount = 3;
        elseif (stripos($amount, '50%-70%') !== false) $p_amount = 2;
        elseif (stripos($amount, '>70%') !== false) $p_amount = 1;
        $utang_score = min(100, (int) round($p_amount * 22.5 + 10));

        // Pillar 4: Proteksi
        if ($proteksi === '' || stripos($proteksi, 'belum memiliki') !== false) {
            $proteksi_score = 35;
        } else {
            $items = array_filter(array_map('trim', explode(',', $proteksi)));
            $proteksi_score = min(95, 45 + count($items) * 15);
        }

        // Pillar 5: Investasi
        $inv_base = 40;
        if (stripos($invest, 'ya,') !== false || stripos($invest, 'rutin') !== false) $inv_base = 70;
        elseif (stripos($invest, 'kadang') !== false) $inv_base = 55;
        elseif (stripos($invest, 'tidak') !== false || stripos($invest, 'belum') !== false) $inv_base = 30;
        $inst_count = $rencana !== '' ? count(array_filter(array_map('trim', explode(',', $rencana)))) : 0;
        $investasi_score = min(96, $inv_base + min(26, $inst_count * 8));

        // Pillar 6: Tujuan Finansial
        $goal_count = $goals !== '' ? count(array_filter(array_map('trim', explode(',', $goals)))) : 0;
        $tujuan_score = $goal_count >= 3 ? 80 : ($goal_count === 2 ? 72 : ($goal_count === 1 ? 65 : 50));

        $overall = (int) round(($cashflow_score + $dana_score + $utang_score + $proteksi_score + $investasi_score + $tujuan_score) / 6.0);
        $overall = max(0, min(100, $overall));

        $legacy_pts = $p_saving + $p_dana + $p_spend + $p_amount;
        if ($legacy_pts >= 15 || $overall >= 82) {
            $status = 'HEALTHY/FIT';
            $badge_class = 'cc-badge-green';
            $summary = 'Kondisi finansialmu sangat baik! Pertahankan disiplin cash flow, proteksi, dan investasi secara konsisten.';
        } elseif ($legacy_pts >= 12 || $overall >= 74) {
            $status = 'AVERAGE';
            $badge_class = 'cc-badge-yellow';
            $summary = 'Kondisi finansialmu cukup baik namun masih ada beberapa area penting yang perlu diperkuat.';
        } elseif ($legacy_pts >= 8 || $overall >= 55) {
            $status = 'BORDERLINE';
            $badge_class = 'cc-badge-yellow';
            $summary = 'Kondisi finansialmu cukup baik namun masih ada beberapa area penting yang perlu diperkuat.';
        } else {
            $status = 'SYMPTOMATIC';
            $badge_class = 'cc-badge-red';
            $summary = 'Kondisi finansialmu memerlukan perhatian segera untuk menata arus kas, dana darurat, dan proteksi keluarga.';
        }

        $pillars = array(
            array('key' => 'cashflow', 'label' => 'Cash flow', 'short' => 'Cashflow', 'score' => $cashflow_score, 'icon' => 'coins'),
            array('key' => 'dana_darurat', 'label' => 'Dana Darurat', 'short' => 'Dana Darurat', 'score' => $dana_score, 'icon' => 'briefcase'),
            array('key' => 'utang', 'label' => 'Utang', 'short' => 'Utang', 'score' => $utang_score, 'icon' => 'wallet'),
            array('key' => 'proteksi', 'label' => 'Proteksi', 'short' => 'Proteksi', 'score' => $proteksi_score, 'icon' => 'shield'),
            array('key' => 'investasi', 'label' => 'Investasi', 'short' => 'Investasi', 'score' => $investasi_score, 'icon' => 'growth'),
            array('key' => 'tujuan', 'label' => 'Tujuan Finansial', 'short' => 'Tujuan', 'score' => $tujuan_score, 'icon' => 'target'),
        );

        // Dynamic blind spots ordered by lowest-scoring pillars
        $sorted = $pillars;
        usort($sorted, function ($a, $b) {
            return $a['score'] <=> $b['score'];
        });

        $blind_catalog = array(
            'proteksi'     => array('icon' => 'shield', 'title' => 'Proteksi Belum Optimal', 'desc' => 'Perlindungan finansial keluarga masih bisa diperkuat.'),
            'dana_darurat' => array('icon' => 'briefcase', 'title' => 'Dana Darurat Perlu Ditingkatkan', 'desc' => 'Idealnya minimal 6 kali pengeluaran bulanan.'),
            'investasi'    => array('icon' => 'growth', 'title' => 'Investasi Belum Konsisten', 'desc' => 'Perlu strategi yang lebih terstruktur sesuai tujuanmu.'),
            'cashflow'     => array('icon' => 'coins', 'title' => 'Cash Flow Perlu Ditata', 'desc' => 'Catat pemasukan dan pengeluaran rutin agar surplus terjaga.'),
            'utang'        => array('icon' => 'wallet', 'title' => 'Rasio Pengeluaran & Cicilan Tinggi', 'desc' => 'Jaga rasio kewajiban bulanan tetap sehat di bawah 30% penghasilan.'),
            'tujuan'       => array('icon' => 'target', 'title' => 'Tujuan Finansial Belum Terpetakan', 'desc' => 'Tetapkan 1-3 prioritas utama jangka menengah dan panjang.'),
        );

        $blind_spots = array();
        foreach ($sorted as $sp) {
            if ($sp['score'] < 85 && isset($blind_catalog[$sp['key']])) {
                $blind_spots[] = $blind_catalog[$sp['key']];
            }
            if (count($blind_spots) >= 3) {
                break;
            }
        }
        if (empty($blind_spots)) {
            $blind_spots[] = array(
                'icon' => 'shield',
                'title' => 'Review Berkala Tahunan',
                'desc' => 'Pastikan proteksi dan alokasi aset tetap selaras dengan pertumbuhan penghasilan.'
            );
        }

        // Dynamic blueprint focus & next steps from user's lowest-scoring pillars
        $focus_phrases = array(
            'proteksi'     => 'perkuat proteksi keluarga',
            'dana_darurat' => 'tingkatkan dana darurat',
            'investasi'    => 'konsistenkan strategi investasi',
            'cashflow'     => 'rapikan arus kas bulanan',
            'utang'        => 'kendalikan porsi cicilan & pengeluaran',
            'tujuan'       => 'pertajam roadmap tujuan finansial',
        );
        $weak = array_values(array_filter($sorted, function ($p) {
            return $p['score'] < 80;
        }));
        if (count($weak) >= 2) {
            $blueprint_focus = ucfirst($focus_phrases[$weak[0]['key']]) . ' & ' . $focus_phrases[$weak[1]['key']] . '.';
        } elseif (count($weak) === 1) {
            $blueprint_focus = ucfirst($focus_phrases[$weak[0]['key']]) . ' sambil menjaga pilar finansial lainnya tetap stabil.';
        } else {
            $blueprint_focus = 'Pertahankan keseimbangan seluruh pilar & optimalkan pertumbuhan investasi jangka panjang.';
        }

        $step_catalog = array(
            'proteksi'     => 'Evaluasi & optimalkan proteksi (jiwa, kesehatan, sakit kritis, warisan)',
            'dana_darurat' => 'Tingkatkan dana darurat menuju minimal 6x pengeluaran bulanan',
            'investasi'    => 'Buat rencana investasi yang lebih konsisten & sesuai profil risiko',
            'cashflow'     => 'Catat arus kas bulanan & sisihkan tabungan otomatis di awal bulan',
            'utang'        => 'Review porsi pengeluaran & cicilan agar tetap sehat di bawah 30% penghasilan',
            'tujuan'       => 'Susun roadmap keuangan jangka menengah & panjang (rumah, pensiun, pendidikan anak)',
        );
        $next_steps = array();
        foreach ($sorted as $sp) {
            if (isset($step_catalog[$sp['key']])) {
                $next_steps[] = $step_catalog[$sp['key']];
            }
            if (count($next_steps) >= 4) {
                break;
            }
        }

        return array(
            'has_data'          => true,
            'overall_score'     => $overall,
            'status'            => $status,
            'badge_class'       => $badge_class,
            'summary'           => $summary,
            'pillars'           => $pillars,
            'blind_spots'       => $blind_spots,
            'blueprint_focus'   => $blueprint_focus,
            'next_steps'        => $next_steps,
            'last_update_label' => cc_format_date_id(isset($row['last_update']) ? $row['last_update'] : ''),
        );
    }
}

if (!function_exists('cc_render_share_dialog_fallback')) {
    /**
     * Renders a GD-independent #shareDialog modal with a real scannable SVG QR code
     * via bundled phpqrcode::text() whenever PHP GD (imagecreate) is not loaded.
     */
    function cc_render_share_dialog_fallback($linkUrl)
    {
        $url = trim((string) $linkUrl);
        $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        $qrSvg = '';
        if ($url !== '' && defined('APPPATH')) {
            if (!class_exists('QRcode')) {
                $libPath = APPPATH . 'libraries/phpqrcode/qrlib.php';
                if (file_exists($libPath)) {
                    require_once $libPath;
                }
            }
            if (class_exists('QRcode')) {
                $matrix = @QRcode::text($url, false, QR_ECLEVEL_M);
                if (is_array($matrix) && count($matrix) > 0) {
                    $sz = count($matrix);
                    $pad = 2;
                    $vb = $sz + ($pad * 2);
                    $rects = '';
                    for ($ry = 0; $ry < $sz; $ry++) {
                        $line = (string) $matrix[$ry];
                        $len = strlen($line);
                        for ($rx = 0; $rx < $len; $rx++) {
                            if ($line[$rx] === '1') {
                                $rects .= '<rect x="' . ($rx + $pad) . '" y="' . ($ry + $pad) . '" width="1" height="1" fill="#000000"/>';
                            }
                        }
                    }
                    $qrSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="220" height="220" viewBox="0 0 ' . $vb . ' ' . $vb . '" shape-rendering="crispEdges" role="img" aria-label="QR Code Share Link" style="background:#fff;border:1px solid #eee;border-radius:10px;display:inline-block;">'
                           . '<rect width="100%" height="100%" fill="#ffffff"/>' . $rects . '</svg>';
                }
            }
        }
        $copyIcon = function_exists('base_url') ? base_url('dist/img/icon_copy.png') : 'dist/img/icon_copy.png';
        return '<div class="modal fade" id="shareDialog" tabindex="-1" role="dialog">'
            . '<div class="modal-dialog modal-viewdet" role="document">'
            . '<div class="modal-content">'
            . '<div class="modal-header" style="padding-top:0px; padding-bottom:0px;">'
            . '<h3><span class="fa fa-share-alt"></span> &nbsp;Share Result'
            . '<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button></h3>'
            . '</div>'
            . '<div class="modal-body" style="overflow-y:hidden;">'
            . '<div class="col-md-12 text-center">'
            . '<div class="row" style="padding:10px 0;">' . $qrSvg . '</div>'
            . '<hr/>'
            . '<div class="form-group has-feedback col-md-12" style="padding-right: 0; padding-left: 0; margin-top: 16px;">'
            . '<input type="text" id="txtLink2" readonly class="form-control icon" value="' . $safeUrl . '" style="padding:18px;text-align:center;border-radius: 15px;border: 1px solid black;font-family: Montserrat;font-size: 12pt;font-weight: 700;line-height: 14.63px;" />'
            . '<img src="' . htmlspecialchars($copyIcon, ENT_QUOTES, 'UTF-8') . '" style="width:24px;height:24px;margin:8px;cursor:pointer;" class="form-control-feedback icon" alt="Copy" onclick="var i=document.getElementById(\'txtLink2\');if(i){i.select();if(navigator.clipboard){navigator.clipboard.writeText(i.value);}else{document.execCommand(\'copy\');}}" />'
            . '</div>'
            . '</div>'
            . '</div>'
            . '</div>'
            . '</div>'
            . '</div>';
    }
}
