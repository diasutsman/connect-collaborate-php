<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Connect Collaborate — Work Life Assessment (WLA) Scoring & Radar Geometry Helper
 *
 * Computes real overall score (0-100), 7-axis radar profile (0.0-10.0),
 * dynamic alignment tier/summary, and discussion summary purely from
 * persisted `assessment` DB records (zero hardcoded mock scores).
 */

if (!function_exists('cc_wla_clamp_score')) {
    function cc_wla_clamp_score($value, $default = 0)
    {
        if ($value === null || $value === '') {
            return (int) $default;
        }
        $n = (int) round((float) $value);
        if ($n < 0) {
            return 0;
        }
        if ($n > 10) {
            return 10;
        }
        return $n;
    }
}

if (!function_exists('cc_wla_get_field')) {
    function cc_wla_get_field($row, $key, $default = '')
    {
        if (is_array($row)) {
            return isset($row[$key]) ? $row[$key] : $default;
        }
        if (is_object($row)) {
            return isset($row->$key) ? $row->$key : $default;
        }
        return $default;
    }
}

if (!function_exists('cc_wla_compute_result')) {
    function cc_wla_compute_result($row)
    {
        $hasRecord = is_array($row) || is_object($row);

        $p1 = cc_wla_clamp_score(cc_wla_get_field($row, 'point1', 0));
        $p2 = cc_wla_clamp_score(cc_wla_get_field($row, 'point2', 0));
        $p3 = cc_wla_clamp_score(cc_wla_get_field($row, 'point3', 0));
        $p4 = cc_wla_clamp_score(cc_wla_get_field($row, 'point4', 0));
        $p5 = cc_wla_clamp_score(cc_wla_get_field($row, 'point5', 0));
        $p6 = cc_wla_clamp_score(cc_wla_get_field($row, 'point6', 0));
        $p7 = cc_wla_clamp_score(cc_wla_get_field($row, 'point7', 0));
        $p8 = cc_wla_clamp_score(cc_wla_get_field($row, 'point8', 0));
        $p9 = cc_wla_clamp_score(cc_wla_get_field($row, 'point9', 0));

        // point9 asks "Apakah posisimu dapat digantikan oleh pemain/orang baru?"
        // Lower replaceability indicates stronger career security -> invert (10 - point9).
        $securityScore = $hasRecord ? round(($p7 + $p8 + (10 - $p9)) / 3.0, 1) : 0.0;

        $axes = array(
            array(
                'key'    => 'dampak_pekerjaan',
                'label'  => 'Dampak Pekerjaan',
                'lines'  => array('Dampak', 'Pekerjaan'),
                'score'  => round((float) $p1, 1),
            ),
            array(
                'key'    => 'finansial',
                'label'  => 'Finansial',
                'lines'  => array('Finansial'),
                'score'  => round((float) $p2, 1),
            ),
            array(
                'key'    => 'waktu_keluarga',
                'label'  => 'Waktu Keluarga',
                'lines'  => array('Waktu', 'Keluarga'),
                'score'  => round((float) $p3, 1),
            ),
            array(
                'key'    => 'peluang_karir',
                'label'  => 'Peluang Karir',
                'lines'  => array('Peluang', 'Karir'),
                'score'  => round((float) $p4, 1),
            ),
            array(
                'key'    => 'pengembangan_diri',
                'label'  => 'Pengembangan Diri',
                'lines'  => array('Pengembangan', 'Diri'),
                'score'  => round((float) $p5, 1),
            ),
            array(
                'key'    => 'apresiasi',
                'label'  => 'Apresiasi',
                'lines'  => array('Apresiasi'),
                'score'  => round((float) $p6, 1),
            ),
            array(
                'key'    => 'keamanan_masa_depan',
                'label'  => 'Keamanan & Masa Depan',
                'lines'  => array('Keamanan', '& Masa Depan'),
                'score'  => $securityScore,
            ),
        );

        $axisSum = 0.0;
        foreach ($axes as $ax) {
            $axisSum += (float) $ax['score'];
        }
        $overallScore = $hasRecord ? (int) round(($axisSum / count($axes)) * 10.0) : 0;
        if ($overallScore < 0) {
            $overallScore = 0;
        }
        if ($overallScore > 100) {
            $overallScore = 100;
        }

        if ($overallScore >= 80) {
            $statusLabel = 'Sangat Selaras';
            $statusTone = 'high';
            $summaryText = 'Pekerjaanmu saat ini sudah sangat selaras dengan tujuan dan kualitas hidup yang kamu harapkan. Pertahankan momentum positif ini dan terus maksimalkan potensi terbaikmu.';
        } elseif ($overallScore >= 60) {
            $statusLabel = 'Cukup Selaras';
            $statusTone = 'mid-high';
            $summaryText = 'Secara umum, kamu sudah cukup puas dengan pekerjaanmu, namun masih ada beberapa area penting yang bisa ditingkatkan agar lebih selaras dengan kehidupan yang kamu inginkan.';
        } elseif ($overallScore >= 40) {
            $statusLabel = 'Perlu Penyelarasan';
            $statusTone = 'mid-low';
            $summaryText = 'Ada beberapa kesenjangan penting antara pekerjaanmu saat ini dengan kehidupan ideal yang kamu inginkan. Ini saat yang tepat untuk mengevaluasi ulang arah karir dan peluang barumu.';
        } else {
            $statusLabel = 'Butuh Perubahan';
            $statusTone = 'low';
            $summaryText = 'Tingkat keselarasan pekerjaanmu saat ini masih rendah di banyak aspek utama. Kamu membutuhkan langkah perubahan nyata untuk membuka peluang yang lebih mendukung masa depanmu.';
        }

        $discussions = array(
            array(
                'key'    => 'jobdesc',
                'title'  => 'Yang Kamu Sukai:',
                'answer' => trim((string) cc_wla_get_field($row, 'jobdesc', '')),
            ),
            array(
                'key'    => 'jobsats',
                'title'  => 'Yang Ingin Kamu Ubah:',
                'answer' => trim((string) cc_wla_get_field($row, 'jobsats', '')),
            ),
            array(
                'key'    => 'jobneg',
                'title'  => 'Dampak Jika Tidak Berubah:',
                'answer' => trim((string) cc_wla_get_field($row, 'jobneg', '')),
            ),
            array(
                'key'    => 'jobpros',
                'title'  => 'Kondisi Ideal Yang Kamu Inginkan:',
                'answer' => trim((string) cc_wla_get_field($row, 'jobpros', '')),
            ),
            array(
                'key'    => 'jobhope',
                'title'  => 'Hambatan Saat Ini:',
                'answer' => trim((string) cc_wla_get_field($row, 'jobhope', '')),
            ),
        );

        return array(
            'has_record'    => $hasRecord,
            'id'            => (int) cc_wla_get_field($row, 'idAssessment', 0),
            'name'          => trim((string) cc_wla_get_field($row, 'name', '')),
            'jobnow'        => trim((string) cc_wla_get_field($row, 'jobnow', '')),
            'date_reg'      => trim((string) cc_wla_get_field($row, 'dateReg', '')),
            'points'        => array($p1, $p2, $p3, $p4, $p5, $p6, $p7, $p8, $p9),
            'axes'          => $axes,
            'overall_score' => $overallScore,
            'status_label'  => $statusLabel,
            'status_tone'   => $statusTone,
            'summary_text'  => $summaryText,
            'discussions'   => $discussions,
        );
    }
}

if (!function_exists('cc_wla_radar_geometry')) {
    /**
     * Generates deterministic SVG coordinates for the 7-axis WLA radar chart.
     */
    function cc_wla_radar_geometry($axes, $cx = 180.0, $cy = 162.0, $radius = 96.0)
    {
        $n = max(3, count($axes));
        $rings = array();
        foreach (array(0.2, 0.4, 0.6, 0.8, 1.0) as $ratio) {
            $pts = array();
            for ($i = 0; $i < $n; $i++) {
                $angle = deg2rad(-90.0 + ($i * (360.0 / $n)));
                $x = round($cx + ($radius * $ratio * cos($angle)), 2);
                $y = round($cy + ($radius * $ratio * sin($angle)), 2);
                $pts[] = $x . ',' . $y;
            }
            $rings[] = implode(' ', $pts);
        }

        $spokes = array();
        $dataVertices = array();
        $dataPoints = array();
        $labels = array();

        for ($i = 0; $i < $n; $i++) {
            $angle = deg2rad(-90.0 + ($i * (360.0 / $n)));
            $cosA = cos($angle);
            $sinA = sin($angle);

            $outerX = round($cx + ($radius * $cosA), 2);
            $outerY = round($cy + ($radius * $sinA), 2);
            $spokes[] = array('x1' => $cx, 'y1' => $cy, 'x2' => $outerX, 'y2' => $outerY);

            $score = isset($axes[$i]['score']) ? max(0.0, min(10.0, (float) $axes[$i]['score'])) : 0.0;
            $rVal = ($score / 10.0) * $radius;
            $vx = round($cx + ($rVal * $cosA), 2);
            $vy = round($cy + ($rVal * $sinA), 2);
            $dataVertices[] = array('x' => $vx, 'y' => $vy, 'score' => $score);
            $dataPoints[] = $vx . ',' . $vy;

            $labelRadius = $radius + 31.0;
            if ($i === 0) {
                $labelRadius = $radius + 36.0;
            } elseif ($i === 3 || $i === 4) {
                $labelRadius = $radius + 28.0;
            } elseif ($i === 2 || $i === 5) {
                $labelRadius = $radius + 34.0;
            }
            $lx = round($cx + ($labelRadius * $cosA), 2);
            $ly = round($cy + ($labelRadius * $sinA), 2);

            $anchor = 'middle';
            if ($cosA > 0.25) {
                $anchor = 'start';
            } elseif ($cosA < -0.25) {
                $anchor = 'end';
            }

            $labels[] = array(
                'x'      => $lx,
                'y'      => $ly,
                'anchor' => $anchor,
                'lines'  => isset($axes[$i]['lines']) ? $axes[$i]['lines'] : array($axes[$i]['label']),
                'score'  => number_format($score, 1, '.', ''),
            );
        }

        return array(
            'rings'          => $rings,
            'spokes'         => $spokes,
            'data_polygon'   => implode(' ', $dataPoints),
            'data_vertices'  => $dataVertices,
            'labels'         => $labels,
        );
    }
}
