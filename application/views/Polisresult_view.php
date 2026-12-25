<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Hasil Financial Snapshot</title>
    <?php include "includes/include_js_css.php"; ?>
    <?php include "includes/cc_figma_head.php"; ?>
    <style>
        /* ==================== DESKTOP ADMINLTE (>=769px) — PROD PARITY ==================== */
        @media (min-width: 769px) {
            body { background: #ecf0f5 !important; }
            .cc-desktop-shell .punc { margin-right: 80px; }
            .cc-desktop-shell .table-legend tr td { border: none !important; }
            .cc-desktop-shell .table-legend { margin-top: 70px; }
            .cc-desktop-shell .divup { margin-left: 30px; }
            .cc-desktop-shell .description-text { font-size: 12pt; text-align: justify; }
            .cc-desktop-shell .cracked-heart { position: relative; display: inline-block; }
            .cc-desktop-shell .cracked-heart .fa-heart { color: white; }
            .cc-desktop-shell .cracked-heart .fa-bolt { position: absolute; top: 5px; left: 15px; color: orange; font-size: 16px; transform: rotate(30deg); }
        }

        /* ==================== MOBILE FIGMA 1:1 (1L..1P) ==================== */
        @media (max-width: 768px) {
            body { margin: 0 !important; padding: 0 !important; background: #FFFFFF !important; overflow-x: hidden !important; }
            .main-footer { display: block !important; background: transparent !important; border: 0 !important; padding: 0 !important; margin: 0 !important; height: 0 !important; min-height: 0 !important; overflow: visible !important; }
            .main-footer .icon-grid2, .floating-wrapper { display: none !important; }
        }

        /* 1L Hero Score Section */
        .cc-res-hero {
            position: relative;
            padding: 46px 28px 205px;
            background: #FFFFFF url('<?php echo base_url("dist/img/figma/snapshot_result_mountains.png"); ?>') center bottom / 100% auto no-repeat;
            overflow: hidden;
            text-align: center;
        }
        .cc-res-hero::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 82%;
            background: linear-gradient(180deg, #FFFFFF 0%, #FFFFFF 74%, rgba(255,255,255,0.45) 88%, rgba(255,255,255,0) 100%);
            pointer-events: none;
        }
        .cc-res-hero-inner { position: relative; z-index: 2; }
        .cc-res-head-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 24px;
        }
        .cc-res-title { font-size: 32px; font-weight: 800; color: #000000; text-align: left; margin: 0 0 4px; line-height: 1.1; }
        .cc-res-sub { font-size: 20px; font-weight: 600; color: #000000; text-align: left; margin: 0; }
        .cc-res-share-btn {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid #DFDFDF;
            background: #FFFFFF;
            color: #BD0306 !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            cursor: pointer;
        }
        .cc-big-gauge {
            position: relative;
            width: 254px;
            height: 174px;
            margin: 0 auto 22px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
        }
        .cc-big-gauge svg {
            position: absolute;
            top: 0;
            left: 0;
            width: 254px;
            height: 152px;
        }
        .cc-big-gauge-val { font-size: 64px; font-weight: 800; line-height: 1; color: #000000; }
        .cc-big-gauge-lbl { font-size: 20px; font-weight: 600; line-height: 1.15; color: #000000; margin-top: 6px; }
        .cc-status-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 266px;
            height: 48px;
            padding: 0 26px;
            border-radius: 22px;
            background: var(--cc-grad-cta);
            color: #FFFFFF;
            margin: 8px auto 24px;
        }
        .cc-status-pill span { font-size: 15px; font-weight: 600; }
        .cc-status-pill strong { font-size: 25px; font-weight: 600; }
        .cc-res-summary {
            text-align: left;
            font-size: 15px;
            font-weight: 600;
            line-height: 27px;
            color: #000000;
            margin: 0;
        }

        /* 1M..1O Segmented Tabs & Breakdown */
        .cc-res-detail-section {
            background: var(--cc-grad-page);
            padding: 26px 18px 34px;
        }
        .cc-tab-panel { display: none; margin-top: 26px; }
        .cc-tab-panel.active { display: block; }

        /* 1M Ringkasan (NO border-bottom dividers per Figma 20:1227) */
        .cc-snap-row {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 15px 4px;
            border-bottom: 0;
        }
        .cc-snap-row img { width: 52px; height: 52px; object-fit: contain; flex-shrink: 0; }
        .cc-snap-row-body { flex: 1; min-width: 0; }
        .cc-snap-row-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 4px;
        }
        .cc-snap-row-title { font-size: 15px; font-weight: 700; color: #000000; }
        .cc-snap-row-pct { font-size: 20px; font-weight: 700; }
        .cc-snap-row-pct.is-red { color: #D50200; }
        .cc-snap-row-pct.is-green { color: #009623; }
        .cc-snap-row-line { font-size: 15px; font-weight: 500; color: #000000; line-height: 1.42; }
        .cc-1m-status-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 111px;
            height: 38px;
            padding: 0 14px;
            border-radius: 22px;
            background: var(--cc-grad-yellow);
            color: #D50200;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }
        .cc-1m-status-pill.is-ok {
            background: #A5FFBA;
            color: #008905;
        }

        /* 1N & 1O Exact Figma Analysis Tab Layout */
        .cc-ana-title { font-size: 20px; font-weight: 700; color: #000000; margin: 0 0 18px; }
        .cc-ana-pct {
            text-align: center;
            font-size: 64px;
            font-weight: 800;
            line-height: 1.02;
            margin: 6px 0 18px;
        }
        .cc-ana-pct.is-red { color: #D81B1E; }
        .cc-ana-pct.is-green { color: #009623; }
        .cc-ana-bar-track {
            width: 100%;
            height: 17px;
            border-radius: 21px;
            background: #DFDFDF;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .cc-ana-bar-fill { height: 100%; border-radius: 21px; }
        .cc-ana-bar-fill.is-red { background: #D81B1E; }
        .cc-ana-bar-fill.is-green { background: #009623; }
        .cc-ana-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 18px;
        }
        .cc-ana-tile {
            background: #F4F4F4;
            border-radius: 10px;
            padding: 16px 10px;
            text-align: center;
        }
        .cc-ana-tile-lbl { font-size: 15px; font-weight: 700; color: #D81B1E; margin: 0 0 6px; }
        .cc-ana-tile-val { font-size: 15px; font-weight: 700; color: #000000; margin: 0; }
        .cc-ana-banner {
            border-radius: 11px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 24px;
        }
        .cc-ana-banner.is-alert { background: #FFECEC; }
        .cc-ana-banner.is-ok { background: #C9FFD6; }
        .cc-ana-banner-title { font-size: 15px; font-weight: 700; margin: 0 0 3px; }
        .cc-ana-banner.is-alert .cc-ana-banner-title { color: #D81B1E; }
        .cc-ana-banner.is-ok .cc-ana-banner-title { color: #009623; line-height: 1.35; }
        .cc-ana-banner-val { font-size: 15px; font-weight: 700; color: #000000; margin: 0; }
        .cc-impact-head { font-size: 15px; font-weight: 700; color: #000000; margin: 0 0 18px; }
        .cc-impact-list { display: flex; flex-direction: column; gap: 18px; }
        .cc-impact-row { display: flex; align-items: center; gap: 18px; font-size: 15px; font-weight: 500; line-height: 1.45; color: #000000; }

        /* Tab Sehat clean card */
        .cc-detail-card {
            background: #FFFFFF;
            border-radius: 15px;
            padding: 18px;
            box-shadow: var(--cc-shadow-soft);
            margin-bottom: 16px;
        }
        .cc-detail-kv {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #F0F0F0;
            font-size: 14px;
        }
        .cc-detail-kv:last-child { border-bottom: 0; }
        .cc-detail-kv span { color: #555555; font-weight: 500; }
        .cc-detail-kv strong { color: #000000; font-weight: 700; }

        /* 1P Recommendations */
        .cc-reco-section {
            padding: 28px 22px 32px;
            background: var(--cc-grad-page);
        }
        .cc-reco-title { font-size: 20px; font-weight: 700; color: #000000; margin: 0 0 20px; }
        .cc-reco-list { display: flex; flex-direction: column; gap: 18px; margin-bottom: 28px; }
        .cc-reco-item { display: flex; align-items: flex-start; gap: 14px; }
        .cc-reco-num {
            width: 33px;
            height: 33px;
            border-radius: 50%;
            background: var(--cc-grad-pill);
            color: #FFFFFF;
            font-size: 20px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cc-reco-text { font-size: 15px; font-weight: 500; line-height: 1.45; color: #000000; padding-top: 4px; }
        .cc-toast-ok {
            display: none;
            margin-top: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            background: #EBF6EB;
            color: #0D914B;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
        }
        .cc-toast-ok.show { display: block; }
        .cc-reco-section .cc-btn-row {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .cc-reco-section .cc-btn-row .cc-btn-silver {
            flex: 1;
            min-width: 0;
            height: 42px;
            font-size: 13px;
            padding: 0 10px;
            white-space: nowrap;
            justify-content: center;
            text-align: center;
        }
    </style>
</head>
<body class="bd-review hold-transition sidebar-mini bd-gray">
<?php
$ansObj = (isset($answer) && is_object($answer)) ? $answer : null;
$m = isset($snapshot_metrics) && is_array($snapshot_metrics) ? $snapshot_metrics : cc_compute_snapshot_metrics($ansObj);
$score = (int) $m['protection_score'];
$arcLen = 308;
$arcOffset = $arcLen * (1 - ($score / 100));
$advObj = (isset($advisor) && is_object($advisor)) ? $advisor : null;
$advisorId = $advObj ? (int) $advObj->userID : 0;
$link_policyrvw = isset($link_policyrvw) ? $link_policyrvw : '';

$nilai_ekonomi = (float) $m['nilai_ekonomi'];
$up_jiwa_ideal = (float) $m['up_jiwa_ideal'];
$nilai_sakit_kritis = (float) $m['up_kritis_ideal'];
$up = (float) $m['pct_jiwa'];
$up_kritis = (float) $m['pct_kritis'];

$tipsIconSvg = '<svg width="26" height="26" viewBox="0 0 28 28" fill="none" style="flex-shrink:0" aria-hidden="true"><path d="M14 3C8 3 3.5 7.2 3.5 12.6c0 2.5 1 4.8 2.6 6.5L4.8 24l5.3-1.8c1.2.4 2.5.6 3.9.6 6 0 10.5-4.2 10.5-9.6S20 3 14 3z" stroke="#BD0306" stroke-width="2.6" stroke-linejoin="round"/><path d="M14 8.5v5.2" stroke="#BD0306" stroke-width="2.6" stroke-linecap="round"/><circle cx="14" cy="17.2" r="1.4" fill="#BD0306"/></svg>';
$alertIconSvg = '<svg width="41" height="41" viewBox="0 0 42 42" fill="none" style="flex-shrink:0" aria-hidden="true"><circle cx="21" cy="21" r="18" stroke="#D81B1E" stroke-width="3"/><path d="M21 12v11" stroke="#D81B1E" stroke-width="3.2" stroke-linecap="round"/><circle cx="21" cy="29" r="2" fill="#D81B1E"/></svg>';
$okIconSvg = '<svg width="41" height="41" viewBox="0 0 42 42" fill="none" style="flex-shrink:0" aria-hidden="true"><circle cx="21" cy="21" r="18" stroke="#009623" stroke-width="3"/><path d="M13.5 21.5l5 5 10.5-10.5" stroke="#009623" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<!-- ==================== UNIFIED DESKTOP + MOBILE FIGMA SHELL ==================== -->
<div class="wrapper cc-figma-desktop-wrapper">
    <?php require("includes/header.php"); ?>
    <?php require("includes/navigation.php"); ?>
    <div class="content-wrapper">
        <div class="cc-legacy-desktop-hidden">
            <section class="content-header" style="margin-left: 20px">
                <?php if (!empty($referral_code)): ?>
                    <a href="#shareDialog" data-toggle="modal"><button class="btn btn-default pull-right" type="button" style="margin-right:24px;"><span class="fa fa-share-alt"></span> &nbsp;Share</button></a>
                <?php endif; ?>
                <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">Review Polis</h1>
                <p style="font-family: Montserrat;color:#000;font-size: 13px;font-weight: 300;">Review Result</p>
            </section>

            <?php if ($ansObj !== null): ?>
                <section class="content" style="padding:0 !important">
                    <div class="hero-unit" style="height:100%;width:auto;color:#fff;margin:6px 22px;border-radius:12px;padding:40px;background-color:#fff;">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <img src="<?php echo base_url() ?>uploads/profile/<?php echo htmlspecialchars((string)$this->session->userdata('photo'), ENT_QUOTES, 'UTF-8'); ?>" onerror="this.src=base_url + 'dist/img/default-photo.png'" style="height:116px !important;border-radius:100%" class="user-image" alt="User Image">
                                <p style="margin-top:20px"><b style="color:black;font-size:16px"><?php echo htmlspecialchars((string)$this->session->userdata("name"), ENT_QUOTES, 'UTF-8'); ?></b></p>
                            </div>
                            <div class="col-md-9" style="padding-left:0">
                                <div class="row"><div class="col-md-4" style="font-size:18pt;color:#000"><red><span class="fa fa-money"></span></red> &nbsp; Nilai Ekonomi</div><div class="col-md-8" style="font-size:18pt;color:#000"><span class="punc">:</span><strong style="font-size:16pt;"><?php echo "Rp. " . number_format($nilai_ekonomi, 2, ",", "."); ?></strong></div></div><br/>
                                <div class="row"><div class="col-md-4" style="font-size:18pt;color:#000"><red><span class="fa fa-heart"></span></red> &nbsp; UP Jiwa Ideal</div><div class="col-md-8" style="font-size:18pt;color:#000"><span class="punc">:</span><strong style="font-size:16pt;"><?php echo "Rp. " . number_format($up_jiwa_ideal, 2, ",", "."); ?></strong></div></div><br/>
                                <div class="row" style="padding-top:10px"><div class="col-md-4" style="font-size:18pt;color:#000"><red><span class="fa fa-heartbeat"></span></red> &nbsp; Nilai Sakit Kritis Ideal</div><div class="col-md-8" style="font-size:18pt;color:#000"><span class="punc">:</span><strong style="font-size:16pt;"><?php echo "Rp. " . number_format($nilai_sakit_kritis, 2, ",", "."); ?></strong></div></div>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="content" style="padding:0 !important">
                    <div class="hero-unit" style="width:auto;margin:10px 24px 24px;border-radius:12px;padding:40px;background-color:#fff;">
                        <div class="divup" style="font-size:20px;">Total UP Jiwa saat ini : <b><?php echo cc_format_rupiah($m['up_jiwa_actual']); ?> (<?php echo cc_format_pct($up); ?>)</b>
                            <div id="container" style="width:100%;max-width:460px;"></div>
                        </div>
                    </div>
                </section>
                <section class="content" style="padding:0 !important">
                    <div class="hero-unit" style="width:auto;margin:10px 24px 24px;border-radius:12px;padding:40px;background-color:#fff;">
                        <div class="divup" style="font-size:20px;">Total UP Kritis saat ini : <b><?php echo cc_format_rupiah($m['up_kritis_actual']); ?> (<?php echo cc_format_pct($up_kritis); ?>)</b>
                            <div id="container2" style="width:100%;max-width:460px;"></div>
                        </div>
                    </div>
                </section>
                <section class="content" style="padding:0 !important">
                    <div class="hero-unit" style="width:auto;margin:0 24px 30px;border-radius:12px;padding:40px 28px;background-color:#fff;">
                        <div class="divup" style="font-size:20px;">Karena Alokasi Budget Anda<div id="chart_4"></div></div>
                    </div>
                </section>
            <?php else: ?>
                <section class="content"><div class="alert alert-info" style="margin:20px;">Belum ada data hasil Review Polis. <a href="<?php echo base_url('Polis/revsendiri'); ?>">Mulai Review Polis</a>.</div></section>
            <?php endif; ?>
        </div>

<!-- ==================== FIGMA SHELL (1L..1P — Mobile 1:1 & Desktop Responsive) ==================== -->
<main class="cc-app cc-mobile-shell">
    <!-- 1L: Score Overview -->
    <section class="cc-res-hero">
        <div class="cc-res-hero-inner">
            <div class="cc-res-head-row">
                <div>
                    <h1 class="cc-res-title">Financial Snapshot</h1>
                    <p class="cc-res-sub">Hasil Protection Health Check</p>
                </div>
                <?php if (!empty($referral_code)): ?>
                    <a href="#shareDialog" data-toggle="modal" class="cc-res-share-btn" aria-label="Bagikan Hasil">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"/></svg>
                    </a>
                <?php endif; ?>
            </div>

            <div class="cc-big-gauge">
                <svg viewBox="0 0 254 152" aria-hidden="true">
                    <defs>
                        <linearGradient id="ccBigGaugeGrad" x1="100%" y1="0%" x2="0%" y2="0%">
                            <stop offset="3.22%" stop-color="#E22528"/>
                            <stop offset="61.69%" stop-color="#BD0306"/>
                        </linearGradient>
                    </defs>
                    <path d="M24 136 A103 103 0 0 1 230 136" fill="none" stroke="#E1E1E1" stroke-width="19" stroke-linecap="round"/>
                    <path d="M24 136 A103 103 0 0 1 230 136" fill="none" stroke="url(#ccBigGaugeGrad)" stroke-width="19" stroke-linecap="round"
                          stroke-dasharray="<?php echo $arcLen; ?>"
                          stroke-dashoffset="<?php echo round($arcOffset, 1); ?>"/>
                </svg>
                <div class="cc-big-gauge-val"><?php echo $score; ?>%</div>
                <div class="cc-big-gauge-lbl">Protection<br>Health Score</div>
            </div>

            <div class="cc-status-pill">
                <span>Status :</span>
                <strong><?php echo htmlspecialchars($m['status_label'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <p class="cc-res-summary"><?php echo htmlspecialchars($m['status_desc'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    </section>

    <!-- 1M..1O: Tabbed Breakdown -->
    <section class="cc-res-detail-section">
        <div class="cc-seg-tabs cc-seg-gray" role="tablist">
            <button type="button" class="cc-seg-tab active" data-tab="ringkasan">Ringkasan</button>
            <button type="button" class="cc-seg-tab" data-tab="jiwa">Jiwa</button>
            <button type="button" class="cc-seg-tab" data-tab="kritis">Kritis</button>
            <button type="button" class="cc-seg-tab" data-tab="sehat">Sehat</button>
        </div>

        <!-- Tab: Ringkasan (1M) -->
        <div class="cc-tab-panel active" id="tab-ringkasan">
            <div class="cc-snap-row">
                <img src="<?php echo base_url('dist/img/figma/icon_red_shield.png'); ?>" alt="">
                <div class="cc-snap-row-body">
                    <div class="cc-snap-row-top">
                        <span class="cc-snap-row-title">Perlindungan Jiwa</span>
                        <span class="cc-snap-row-pct <?php echo $m['pct_jiwa'] >= 100 ? 'is-green' : 'is-red'; ?>"><?php echo cc_format_pct($m['pct_jiwa']); ?></span>
                    </div>
                    <div class="cc-snap-row-line">UP : <?php echo cc_format_rupiah($m['up_jiwa_actual']); ?></div>
                    <div class="cc-snap-row-line">Ideal : <?php echo cc_format_rupiah($m['up_jiwa_ideal']); ?></div>
                </div>
            </div>

            <div class="cc-snap-row">
                <img src="<?php echo base_url('dist/img/figma/icon_red_heart_pulse.png'); ?>" alt="">
                <div class="cc-snap-row-body">
                    <div class="cc-snap-row-top">
                        <span class="cc-snap-row-title">Sakit Kritis</span>
                        <span class="cc-snap-row-pct <?php echo $m['pct_kritis'] >= 100 ? 'is-green' : 'is-red'; ?>"><?php echo cc_format_pct($m['pct_kritis']); ?></span>
                    </div>
                    <div class="cc-snap-row-line">UP : <?php echo cc_format_rupiah($m['up_kritis_actual']); ?></div>
                    <div class="cc-snap-row-line">Ideal : <?php echo cc_format_rupiah($m['up_kritis_ideal']); ?></div>
                </div>
            </div>

            <div class="cc-snap-row">
                <img src="<?php echo base_url('dist/img/figma/icon_red_medkit.png'); ?>" alt="">
                <div class="cc-snap-row-body">
                    <div class="cc-snap-row-top">
                        <span class="cc-snap-row-title">Kesehatan</span>
                        <span class="cc-1m-status-pill <?php echo $m['health_ok'] ? 'is-ok' : ''; ?>">
                            <?php echo htmlspecialchars($m['health_label'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </div>
                    <div class="cc-snap-row-line">Limit : <?php echo cc_format_rupiah($m['limit_harian']); ?></div>
                    <div class="cc-snap-row-line">Cakupan : <?php echo htmlspecialchars(!empty($m['coverage_hospital']) ? $m['coverage_hospital'] : '-', ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            </div>

            <div class="cc-snap-row">
                <img src="<?php echo base_url('dist/img/figma/icon_red_coins.png'); ?>" alt="">
                <div class="cc-snap-row-body">
                    <div class="cc-snap-row-top">
                        <span class="cc-snap-row-title">Dana Darurat</span>
                        <span class="cc-snap-row-pct <?php echo $m['emergency_months'] >= 6 ? 'is-green' : 'is-red'; ?>"><?php echo (int) $m['emergency_months']; ?> Bulan</span>
                    </div>
                    <div class="cc-snap-row-line">Saat ini : <?php echo cc_format_rupiah($m['dana_darurat']); ?></div>
                    <div class="cc-snap-row-line">Ideal : 3 - 6 bulan pengeluaran</div>
                </div>
            </div>
        </div>

        <!-- Tab: Jiwa (1N — Exact Figma Layout) -->
        <div class="cc-tab-panel" id="tab-jiwa">
            <?php
            $jiwaOk = ($m['pct_jiwa'] >= 100);
            $jiwaTone = $jiwaOk ? 'is-green' : 'is-red';
            $jiwaBarW = max(0, min(100, (float) $m['pct_jiwa']));
            ?>
            <h2 class="cc-ana-title">Analisis Perlindungan Jiwa</h2>
            <div class="cc-ana-pct <?php echo $jiwaTone; ?>"><?php echo cc_format_pct($m['pct_jiwa']); ?></div>
            <div class="cc-ana-bar-track">
                <div class="cc-ana-bar-fill <?php echo $jiwaTone; ?>" style="width:<?php echo round($jiwaBarW, 1); ?>%;"></div>
            </div>

            <div class="cc-ana-grid">
                <div class="cc-ana-tile">
                    <div class="cc-ana-tile-lbl">UP Saat ini</div>
                    <div class="cc-ana-tile-val"><?php echo cc_format_rupiah($m['up_jiwa_actual']); ?></div>
                </div>
                <div class="cc-ana-tile">
                    <div class="cc-ana-tile-lbl">UP Ideal</div>
                    <div class="cc-ana-tile-val"><?php echo cc_format_rupiah($m['up_jiwa_ideal']); ?></div>
                </div>
            </div>

            <?php if ($m['gap_jiwa'] > 0): ?>
                <div class="cc-ana-banner is-alert">
                    <?php echo $alertIconSvg; ?>
                    <div>
                        <div class="cc-ana-banner-title">Kekurangan Perlindungan</div>
                        <div class="cc-ana-banner-val"><?php echo cc_format_rupiah($m['gap_jiwa']); ?></div>
                    </div>
                </div>
            <?php else: ?>
                <div class="cc-ana-banner is-ok">
                    <?php echo $okIconSvg; ?>
                    <div>
                        <div class="cc-ana-banner-title">Perlindungan jiwa Anda sudah memenuhi kebutuhan ideal keluarga</div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="cc-impact-head">Dampak jika terjadi resiko</div>
            <div class="cc-impact-list">
                <div class="cc-impact-row">
                    <img src="<?php echo base_url('dist/img/figma/icon_red_family.png'); ?>" width="46" height="46" style="object-fit:contain;flex-shrink:0" alt="">
                    <div>Kebutuhan keluarga berpotensi tidak terpenuhi</div>
                </div>
                <div class="cc-impact-row">
                    <svg width="46" height="46" viewBox="0 0 48 48" fill="none" style="flex-shrink:0" aria-hidden="true">
                        <path d="M41 7L6 21l14 6 6 14 15-34z" stroke="#D81B1E" stroke-width="3.2" stroke-linejoin="round"/>
                        <path d="M41 7L20 27" stroke="#D81B1E" stroke-width="3.2" stroke-linecap="round"/>
                    </svg>
                    <div>Tujuan jangka panjang (pendidikan, rumah, pensiun) bisa tertunda</div>
                </div>
            </div>
        </div>

        <!-- Tab: Kritis (1O — Exact Figma Layout) -->
        <div class="cc-tab-panel" id="tab-kritis">
            <?php
            $kritisOk = ($m['pct_kritis'] >= 100);
            $kritisTone = $kritisOk ? 'is-green' : 'is-red';
            $kritisBarW = max(0, min(100, (float) $m['pct_kritis']));
            ?>
            <h2 class="cc-ana-title">Analisis Penyakit Kritis</h2>
            <div class="cc-ana-pct <?php echo $kritisTone; ?>"><?php echo cc_format_pct($m['pct_kritis']); ?></div>
            <div class="cc-ana-bar-track">
                <div class="cc-ana-bar-fill <?php echo $kritisTone; ?>" style="width:<?php echo round($kritisBarW, 1); ?>%;"></div>
            </div>

            <div class="cc-ana-grid">
                <div class="cc-ana-tile">
                    <div class="cc-ana-tile-lbl">UP Saat ini</div>
                    <div class="cc-ana-tile-val"><?php echo cc_format_rupiah($m['up_kritis_actual']); ?></div>
                </div>
                <div class="cc-ana-tile">
                    <div class="cc-ana-tile-lbl">UP Ideal</div>
                    <div class="cc-ana-tile-val"><?php echo cc_format_rupiah($m['up_kritis_ideal']); ?></div>
                </div>
            </div>

            <?php if ($kritisOk): ?>
                <div class="cc-ana-banner is-ok">
                    <?php echo $okIconSvg; ?>
                    <div>
                        <div class="cc-ana-banner-title">Perlindungan sudah lebih dari cukup (<?php echo number_format((float)$m['kritis_multiple'], 2, ',', '.'); ?>x kebutuhan)</div>
                    </div>
                </div>
            <?php else: ?>
                <div class="cc-ana-banner is-alert">
                    <?php echo $alertIconSvg; ?>
                    <div>
                        <div class="cc-ana-banner-title">Kekurangan Perlindungan</div>
                        <div class="cc-ana-banner-val"><?php echo cc_format_rupiah($m['gap_kritis']); ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="cc-tips-box">
                <?php echo $tipsIconSvg; ?>
                <div>
                    <div class="cc-tips-title">Saran</div>
                    <p class="cc-tips-text">Pastikan manfaat dan ketentuan polis tetap sesuai dengan kebutuhan Anda.</p>
                </div>
            </div>
        </div>

        <!-- Tab: Sehat -->
        <div class="cc-tab-panel" id="tab-sehat">
            <div class="cc-detail-card">
                <div class="cc-detail-kv"><span>Asuransi Kesehatan</span><strong><?php echo $m['has_health'] ? 'Aktif' : 'Belum Ada'; ?></strong></div>
                <div class="cc-detail-kv"><span>Limit Harian / Kamar</span><strong><?php echo cc_format_rupiah($m['limit_harian']); ?></strong></div>
                <div class="cc-detail-kv"><span>Wilayah Cakupan</span><strong><?php echo htmlspecialchars(!empty($m['coverage_hospital']) ? $m['coverage_hospital'] : '-', ENT_QUOTES, 'UTF-8'); ?></strong></div>
                <div class="cc-detail-kv"><span>Paham Pengecualian Klaim</span><strong><?php echo $m['know_claim'] ? 'Ya' : 'Perlu Ditinjau'; ?></strong></div>
                <div class="cc-detail-kv"><span>Dana Darurat</span><strong><?php echo (int) $m['emergency_months']; ?> Bulan</strong></div>
            </div>
        </div>
    </section>

    <!-- 1P: Rekomendasi untuk Anda -->
    <section class="cc-reco-section">
        <h2 class="cc-reco-title">Rekomendasi untuk Anda</h2>
        <div class="cc-reco-list">
            <?php foreach ($m['recommendations'] as $idx => $rec): ?>
                <div class="cc-reco-item">
                    <span class="cc-reco-num"><?php echo $idx + 1; ?></span>
                    <div class="cc-reco-text"><?php echo htmlspecialchars($rec, ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <button type="button" class="cc-btn-red cc-btn-block" id="btnDiskusiAdvisor">
            <span>Diskusikan dengan Advisor</span>
            <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
        </button>
        <div class="cc-toast-ok" id="advisorToast">Permintaan konsultasi telah dikirim ke Advisor Anda.</div>

        <?php if ($advObj !== null && (!empty($advObj->Phone) || !empty($advObj->Email))): ?>
            <div class="cc-btn-row">
                <?php if (!empty($advObj->Phone)): ?>
                    <a href="https://api.whatsapp.com/send?phone=<?php echo urlencode((string)$advObj->Phone); ?>&text=Hello%20<?php echo rawurlencode((string)$advObj->employee_name); ?>" class="cc-btn-silver">WhatsApp Advisor</a>
                <?php endif; ?>
                <?php if (!empty($advObj->Email)): ?>
                    <a href="mailto:<?php echo htmlspecialchars((string)$advObj->Email, ENT_QUOTES, 'UTF-8'); ?>" class="cc-btn-silver">Email Advisor</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div style="margin-top:12px;">
            <a href="<?php echo base_url('polis'); ?>" class="cc-btn-silver cc-btn-block">Kembali ke Financial Snapshot</a>
        </div>
    </section>
</main>
    </div>
</div>

<?php include "includes/footer.php"; ?>
<?php include "includes/advisor-dialog.php"; ?>
<?php if (function_exists('imagecreate') && isset($qrgen) && is_object($qrgen)): ?>
<?php include "includes/share_dialog.php"; ?>
<?php else: ?>
<?php echo cc_render_share_dialog_fallback(isset($linkUrl) ? $linkUrl : ''); ?>
<?php endif; ?>
<script type="text/javascript" src="<?php echo base_url(); ?>dist/js/polis.js"></script>
<script>
(function() {
    document.querySelectorAll('.cc-seg-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.cc-seg-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.cc-tab-panel').forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            const target = document.getElementById('tab-' + tab.getAttribute('data-tab'));
            if (target) target.classList.add('active');
        });
    });

    const btnAdv = document.getElementById('btnDiskusiAdvisor');
    const toast = document.getElementById('advisorToast');
    const advId = <?php echo (int) $advisorId; ?>;
    if (btnAdv) {
        btnAdv.addEventListener('click', async () => {
            if (!advId && window.jQuery && jQuery('#advisorDialog').length) {
                jQuery('#advisorDialog').modal('show');
                return;
            }
            btnAdv.disabled = true;
            try {
                const fd = new FormData();
                fd.append('advisorID', String(advId));
                await fetch(<?php echo json_encode(base_url('Polis/send_review')); ?>, {
                    method: 'POST',
                    body: fd,
                    credentials: 'same-origin'
                });
                toast.classList.add('show');
            } catch (e) {
                toast.textContent = 'Terjadi kendala mengirim permintaan. Silakan coba lagi.';
                toast.classList.add('show');
            } finally {
                btnAdv.disabled = false;
            }
        });
    }
})();
</script>
<?php if ($ansObj !== null): ?>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/highcharts-more.js"></script>
<script src="https://code.highcharts.com/modules/variable-pie.js"></script>
<script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
<script>
(function() {
    if (window.innerWidth < 769 || typeof Highcharts === 'undefined') return;
    function fmtDesktopNum(v) { return 'Rp ' + Number(v || 0).toLocaleString('id-ID'); }
    Highcharts.chart('chart_4', {
        chart: { type: 'variablepie' }, title: { text: '' },
        series: [{
            minPointSize: 10, innerSize: '20%', zMin: 0, name: 'biaya', borderRadius: 5,
            data: [
                { name: 'Biaya Hidup', y: <?php echo (float)$ansObj->biaya_hidup; ?>, z: <?php echo (float)$ansObj->biaya_hidup; ?>, formattedY: fmtDesktopNum(<?php echo (float)$ansObj->biaya_hidup; ?>) },
                { name: 'Cicilan Rumah', y: <?php echo (float)$ansObj->cicilan_rumah; ?>, z: <?php echo (float)$ansObj->cicilan_rumah; ?>, formattedY: fmtDesktopNum(<?php echo (float)$ansObj->cicilan_rumah; ?>) },
                { name: 'Cicilan Mobil', y: <?php echo (float)$ansObj->cicilan_mobil; ?>, z: <?php echo (float)$ansObj->cicilan_mobil; ?>, formattedY: fmtDesktopNum(<?php echo (float)$ansObj->cicilan_mobil; ?>) },
                { name: 'Cicilan Gadget', y: <?php echo (float)$ansObj->cicilan_gadget; ?>, z: <?php echo (float)$ansObj->cicilan_gadget; ?>, formattedY: fmtDesktopNum(<?php echo (float)$ansObj->cicilan_gadget; ?>) },
                { name: 'Cicilan Lainnya', y: <?php echo (float)$ansObj->cicilan_lainnya; ?>, z: <?php echo (float)$ansObj->cicilan_lainnya; ?>, formattedY: fmtDesktopNum(<?php echo (float)$ansObj->cicilan_lainnya; ?>) },
                { name: 'Biaya Anak', y: <?php echo (float)$ansObj->biaya_anak; ?>, z: <?php echo (float)$ansObj->biaya_anak; ?>, formattedY: fmtDesktopNum(<?php echo (float)$ansObj->biaya_anak; ?>) },
                { name: 'Biaya Orang Tua', y: <?php echo (float)$ansObj->biaya_ortu; ?>, z: <?php echo (float)$ansObj->biaya_ortu; ?>, formattedY: fmtDesktopNum(<?php echo (float)$ansObj->biaya_ortu; ?>) },
                { name: 'Biaya Lainnya', y: <?php echo (float)$ansObj->biaya_lainnya; ?>, z: <?php echo (float)$ansObj->biaya_lainnya; ?>, formattedY: fmtDesktopNum(<?php echo (float)$ansObj->biaya_lainnya; ?>) }
            ]
        }]
    });
    const gOpt = {
        chart: { type: 'solidgauge' }, title: null, exporting: { enabled: false }, tooltip: { enabled: false },
        pane: { center: ['50%', '85%'], size: '140%', startAngle: -90, endAngle: 90, background: { backgroundColor: '#fafafa', innerRadius: '60%', outerRadius: '100%', shape: 'arc' } },
        yAxis: { stops: [[0, '#DF5353'], [0.25, '#FFA500'], [0.5, '#DDDF0D'], [0.75, '#55BF3B']], lineWidth: 0, tickWidth: 0, minorTickInterval: null, tickAmount: 0, labels: { enabled: false } },
        plotOptions: { solidgauge: { borderRadius: 3, dataLabels: { y: 5, borderWidth: 0, useHTML: true } } }
    };
    Highcharts.chart('container', Highcharts.merge(gOpt, { yAxis: { min: 0, max: 100 }, series: [{ name: 'UP Jiwa', data: [<?php echo json_encode((float) round((float)$up, 2)); ?>] }] }));
    Highcharts.chart('container2', Highcharts.merge(gOpt, { yAxis: { min: 0, max: 100 }, series: [{ name: 'UP Kritis', data: [<?php echo json_encode((float) round((float)$up_kritis, 2)); ?>] }] }));
})();
</script>
<?php endif; ?>
</body>
</html>
