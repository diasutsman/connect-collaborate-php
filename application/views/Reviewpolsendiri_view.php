<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Financial Snapshot</title>
    <?php include "includes/include_js_css.php"; ?>
    <?php include "includes/cc_figma_head.php"; ?>
    <style>
        /* ==================== DESKTOP ADMINLTE (>=769px) — PROD PARITY ==================== */
        @media (min-width: 769px) {
            body { background: #ecf0f5 !important; }
            .cc-desktop-shell .containers { display: grid; grid-template-columns: repeat(1, 1fr); gap: 20px; width: 100%; margin-bottom: 20px; }
            .cc-desktop-shell .content-box {
                background-color: white;
                background-image: url('<?php echo base_url() ?>dist/img/icon/background.png');
                background-size: 105% 100%;
                background-repeat: no-repeat;
                padding: 10px;
                border-radius: 10px;
                border: 1px solid #ddd;
                width: 100%;
                margin-bottom: 20px;
            }
            .cc-desktop-shell .grey-box { background-color: #EFEFEF; padding: 20px; border-radius: 15px; }
            .cc-desktop-shell .pressed { background-color: #C40000 !important; }
            .cc-desktop-shell .choice { margin-left: 50px; margin-top: 25px; }
            .cc-desktop-shell .form__input { width: 40%; margin-top: 10px; border-radius: 20px; padding: 10px; border: 1px solid #ccc; }
            .cc-desktop-shell .input__bar { margin-left: 50px; margin-top: 10px; }
            .cc-desktop-shell .choice2 { margin-left: 50px; margin-top: 20px; text-align: left; }
        }

        /* ==================== MOBILE FIGMA 1:1 (1A..1K) ==================== */
        @media (max-width: 768px) {
            body { margin: 0 !important; padding: 0 !important; background: #FFFFFF !important; overflow-x: hidden !important; }
            .main-footer { display: block !important; background: transparent !important; border: 0 !important; padding: 0 !important; margin: 0 !important; height: 0 !important; min-height: 0 !important; overflow: visible !important; }
            .main-footer .icon-grid2, .floating-wrapper { display: none !important; }
        }

        .cc-wiz-step { display: none; min-height: 100vh; position: relative; }
        .cc-wiz-step.active { display: flex; flex-direction: column; }

        /* 1A Splash */
        .cc-1a-screen {
            background: #0F1935 url('<?php echo base_url("dist/img/figma/snapshot_sailboat_sunset.png"); ?>') center 60% / cover no-repeat;
            padding: 58px 34px 48px;
            justify-content: space-between;
            overflow: hidden;
        }
        .cc-1a-screen::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15,25,53,0.72) 0%, rgba(15,25,53,0.08) 45%, rgba(0,0,0,0.82) 100%);
            pointer-events: none;
        }
        .cc-1a-top, .cc-1a-bottom { position: relative; z-index: 2; }
        .cc-1a-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #FFFFFF;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 44px;
        }
        .cc-1a-title {
            font-size: 40px;
            font-weight: 700;
            font-style: italic;
            line-height: 1.05;
            color: #FFFFFF;
            margin: 0 0 12px;
        }
        .cc-1a-sub { font-size: 20px; font-weight: 500; color: #FFFFFF; margin: 0; }
        .cc-1a-desc { font-size: 15px; font-weight: 500; line-height: 29px; color: #FFFFFF; margin: 0 0 26px; }
        .cc-1a-cta { max-width: 303px; width: 100%; margin: 0 auto; display: flex; justify-content: space-between; padding: 0 22px; }

        /* 1B Why Snapshot */
        .cc-1b-screen {
            background: #FFFFFF url('<?php echo base_url("dist/img/figma/snapshot_mountain_hiker.png"); ?>') center bottom / 100% auto no-repeat;
            padding: 58px 20px 38px;
            justify-content: space-between;
        }
        .cc-1b-screen::before {
            content: '';
            position: absolute;
            left: 0; right: 0; top: 0; height: 62%;
            background: linear-gradient(180deg, #FFFFFF 70%, rgba(255,255,255,0) 100%);
            pointer-events: none;
        }
        .cc-1b-content { position: relative; z-index: 2; }
        .cc-1b-title { font-size: 30px; font-weight: 800; line-height: 1.12; color: #000000; margin: 0 14px 28px; }
        .cc-1b-cards { display: flex; flex-direction: column; gap: 16px; }
        .cc-1b-card {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 18px 20px;
            border-radius: 15px;
            background: var(--cc-grad-ice-card);
            box-shadow: var(--cc-shadow-card);
        }
        .cc-1b-card-text { font-size: 15px; font-weight: 500; line-height: 1.42; color: #000000; }

        /* 1C Ship Analogy — Locked 402px aspect box so SVG callout leader lines anchor 100% to icons + boat */
        .cc-1c-screen {
            background: #FFFFFF;
            padding: 54px 0 34px;
            justify-content: space-between;
            overflow: hidden;
        }
        .cc-1c-top { position: relative; z-index: 3; padding: 0 28px; }
        .cc-1c-title { font-size: 30px; font-weight: 800; line-height: 1.12; color: #010101; margin: 0 0 8px; }
        .cc-1c-title span { color: #D50200; }
        .cc-1c-diagram {
            position: relative;
            width: 100%;
            aspect-ratio: 402 / 540;
            background: url('<?php echo base_url("dist/img/figma/snapshot_ship_water.png"); ?>') 88% 84% / 142% auto no-repeat;
            overflow: hidden;
            flex-shrink: 0;
        }
        .cc-1c-diagram::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, #FFFFFF 0%, rgba(255,255,255,0.65) 14%, rgba(255,255,255,0) 34%, rgba(255,255,255,0) 78%, rgba(255,255,255,0.85) 94%, #FFFFFF 100%);
            pointer-events: none;
            z-index: 1;
        }
        .cc-callout-lines {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 2;
        }
        .cc-callout {
            position: absolute;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            z-index: 3;
        }
        .cc-callout-icon {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: var(--cc-grad-pill);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: none;
        }
        .cc-callout-h { font-size: 18px; font-weight: 700; color: #010101; line-height: 1.15; margin: 0 0 3px; }
        .cc-callout-p { font-size: 14px; font-weight: 500; color: #000000; line-height: 1.28; margin: 0; }
        .cc-callout-sail { left: 48.5%; top: 5.4%; width: 49%; }
        .cc-callout-hull { left: 8.95%; top: 27.4%; width: 47%; }
        .cc-callout-buoy { left: 38.3%; top: 75.5%; width: 59%; }

        /* Pager dots + circle next (NO shadow per Figma 1C) */
        .cc-pager-row {
            position: relative;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 44px;
            padding: 12px 24px 0;
        }
        .cc-pager-dots { display: flex; align-items: center; gap: 19px; }
        .cc-pager-dot {
            width: 13px;
            height: 13px;
            border-radius: 50%;
            background: #FFFFFF;
            opacity: 0.92;
            cursor: pointer;
        }
        .cc-1c-screen .cc-pager-dot {
            background: #D9D9D9;
            opacity: 1;
        }
        .cc-pager-dot.active,
        .cc-1c-screen .cc-pager-dot.active { background: #D50200; opacity: 1; }
        .cc-pager-next {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 0;
            background: var(--cc-grad-pill);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: none;
        }

        /* 1D Menu Overview */
        .cc-1d-screen {
            background: var(--cc-grad-page);
            padding: 54px 16px 32px;
            justify-content: space-between;
        }
        .cc-1d-head { padding: 0 18px 18px; }
        .cc-1d-title { font-size: 32px; font-weight: 800; color: #000000; margin: 0 0 4px; }
        .cc-1d-sub { font-size: 20px; font-weight: 600; color: #000000; margin: 0; }
        .cc-1d-list { display: flex; flex-direction: column; gap: 13px; margin-bottom: 24px; }
        .cc-1d-card {
            display: flex;
            align-items: center;
            gap: 18px;
            height: 87px;
            padding: 0 22px 0 18px;
            border-radius: 15px;
            background: var(--cc-grad-ice-card);
            box-shadow: var(--cc-shadow-card);
            cursor: pointer;
            border: 0;
            width: 100%;
            text-align: left;
        }
        .cc-1d-card img { width: 52px; height: 52px; object-fit: contain; flex-shrink: 0; }
        .cc-1d-card-h { font-size: 15px; font-weight: 700; color: #000000; margin: 0 0 2px; }
        .cc-1d-card-p { font-size: 15px; font-weight: 500; font-style: italic; color: #000000; margin: 0; }
        .cc-1d-chev { margin-left: auto; flex-shrink: 0; }

        /* 1E..1J Form Steps */
        .cc-form-screen {
            background: var(--cc-grad-page);
            padding: 26px 26px 34px;
            justify-content: space-between;
        }
        .cc-step-header { display: flex; align-items: center; gap: 14px; margin: 22px 0 26px; }
        .cc-step-icon-circle {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: var(--cc-grad-pill);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cc-step-icon-circle img { width: 40px; height: 40px; object-fit: contain; filter: brightness(0) invert(1); }
        .cc-step-h { font-size: 20px; font-weight: 700; color: #000000; margin: 0 0 2px; }
        .cc-step-sub { font-size: 15px; font-weight: 500; font-style: italic; color: #000000; margin: 0; }
        .cc-form-footer { padding-top: 22px; }
        .cc-form-footer .cc-btn-silver,
        .cc-form-footer .cc-btn-red {
            justify-content: space-between;
            padding: 0 18px;
            font-size: 15px;
            line-height: 18px;
        }
        .cc-total-box {
            background: #FFECEC;
            border-radius: 11px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 14px;
        }
        .cc-total-box img { width: 39px; height: 40px; object-fit: contain; }
        .cc-total-lbl { font-size: 20px; font-weight: 700; color: #BD0306; margin: 0 0 2px; }
        .cc-total-val { font-size: 24px; font-weight: 700; color: #000000; margin: 0; }
        .cc-field-icon-label {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            font-weight: 700;
            color: #000000;
            margin-bottom: 10px;
        }
        .cc-cond-disabled { opacity: 0.48; pointer-events: none; }

        /* 1K Analyzing Screen (Exact Figma 20:1054) */
        .cc-1k-screen {
            background: #FFFFFF url('<?php echo base_url("dist/img/figma/bg_white_diagonal.png"); ?>') center / cover no-repeat;
            align-items: center;
            justify-content: flex-start;
            text-align: center;
            padding: 58px 28px 40px;
        }
        .cc-1k-brand {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #BD0306;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 52px;
        }
        .cc-1k-ring-box {
            position: relative;
            width: 142px;
            height: 142px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 32px;
        }
        .cc-1k-ring-svg {
            position: absolute;
            inset: 0;
            width: 142px;
            height: 142px;
        }
        .cc-analyze-title { font-size: 20px; font-weight: 700; color: #000000; margin: 0 0 34px; line-height: 1.3; }
        .cc-1k-checklist {
            width: 100%;
            max-width: 316px;
            display: flex;
            flex-direction: column;
            gap: 18px;
            text-align: left;
        }
        .cc-1k-check-item {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.3;
            color: #000000;
        }
        .cc-1k-check-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--cc-grad-pill);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
    </style>
</head>
<body class="bd-review hold-transition sidebar-mini bd-gray">
<?php
$mode = (isset($mode) && $mode === 'other') ? 'other' : 'self';
$ex = ($mode === 'self' && isset($existing) && is_object($existing)) ? $existing : null;
$startStep = isset($start_step) ? (int) $start_step : 0;

// Real DB values only — NEVER pre-fill fabricated rupiah defaults when $ex is null or mode=other!
$fmtReal = function ($val) {
    if ($val === null || $val === '') {
        return '';
    }
    $n = (int) preg_replace('/[^0-9]/', '', (string) $val);
    return $n > 0 ? ('Rp ' . number_format($n, 0, ',', '.')) : '';
};

$curLifeLong = ($ex && isset($ex->life_long) && (int)$ex->life_long > 0) ? (int)$ex->life_long : 0;
$curCrisisCover = ($ex && isset($ex->crisis_cover)) ? ((string)$ex->crisis_cover === '1' ? '1' : '0') : '1';
$curCrisisLong = ($ex && isset($ex->crisis_long) && (int)$ex->crisis_long > 0) ? (int)$ex->crisis_long : 0;
$curHealth = ($ex && isset($ex->health_insurance)) ? ((string)$ex->health_insurance === '1' ? '1' : '0') : '1';
$curCoverage = ($ex && !empty($ex->coverage_hospital)) ? trim((string)$ex->coverage_hospital) : '';
$curKlaim = ($ex && isset($ex->exception_claim)) ? ((string)$ex->exception_claim === '1' ? '1' : '0') : '0';

$tipsIconSvg = '<svg width="26" height="26" viewBox="0 0 28 28" fill="none" style="flex-shrink:0" aria-hidden="true"><path d="M14 3C8 3 3.5 7.2 3.5 12.6c0 2.5 1 4.8 2.6 6.5L4.8 24l5.3-1.8c1.2.4 2.5.6 3.9.6 6 0 10.5-4.2 10.5-9.6S20 3 14 3z" stroke="#BD0306" stroke-width="2.6" stroke-linejoin="round"/><path d="M14 8.5v5.2" stroke="#BD0306" stroke-width="2.6" stroke-linecap="round"/><circle cx="14" cy="17.2" r="1.4" fill="#BD0306"/></svg>';
$yaIconSvg = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="#FFFFFF"/><path d="M7.5 12.4l3 3 6-6.2" stroke="#BD0306" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$tidakIconSvg = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="#000000"/><path d="M8.5 8.5l7 7M15.5 8.5l-7 7" stroke="#FFFFFF" stroke-width="2.3" stroke-linecap="round"/></svg>';
$arrowLeftSvg = '<svg width="26" height="26" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 14H6m6-6l-6 6 6 6"/></svg>';
$arrowRightSvg = '<svg width="26" height="26" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 14h16m-6-6l6 6-6 6"/></svg>';
$chevRightSvg = '<svg class="cc-1d-chev" width="13" height="24" viewBox="0 0 14 26" fill="none" aria-hidden="true"><path d="M2 2l10 11L2 24" stroke="#000000" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<!-- ==================== UNIFIED DESKTOP + MOBILE FIGMA SHELL ==================== -->
<div class="wrapper cc-figma-desktop-wrapper">
    <?php require("includes/header.php"); ?>
    <?php require("includes/navigation.php"); ?>
    <div class="content-wrapper">
        <div class="cc-legacy-desktop-hidden">
            <section class="content-header">
                <h1 style="font-family: Montserrat;font-size: 25px;color:#000;font-weight: 700;line-height: 30.48px;">Review Polis</h1>
            </section>
            <?php if (!empty($cc_rev2_desktop)): ?>
                <section class="content">
                    <div class="row">
                        <div class="box-body">
                            <div class="nav-tabs-custom">
                                <div class="tab-content" id="tab1">
                                    <div class="containers"><div class="content-box" style="background-image:none;">
                                        <div class="row">
                                            <div class="col-md-8"><h3 style="margin-top:40px;margin-left:50px;color:#C40000"><b>8 dari 10 orang Indonesia ternyata</b></h3><h5 style="margin-left:50px;color:black"><b>tidak mengerti fungsi serta manfaat asuransi yang mereka bayarkan setiap bulannya, hingga saat mereka klaim asuransi</b></h5></div>
                                            <div class="col-md-4"><img src="<?php echo base_url() ?>dist/img/icon/group.png" alt="" style="width:180px;height:115px;margin-top:30px;"></div>
                                        </div>
                                        <hr style="border:1px solid #888;width:90%;">
                                        <div class="row">
                                            <div class="col-md-8"><h3 style="margin-top:30px;margin-left:50px;color:#C40000"><b>Mereka seperti membeli kucing dalam karung</b></h3><h5 style="margin-left:50px;margin-top:16px;color:black"><b>merasa memiliki asuransi, tetapi ketika sakit tidak dapat menggunakannya</b></h5></div>
                                            <div class="col-md-4"><img src="<?php echo base_url() ?>dist/img/icon/karung.png" alt="" style="width:170px;height:170px;margin-top:20px;"></div>
                                        </div>
                                        <hr style="border:1px solid #888;width:90%;margin-bottom:30px">
                                        <div class="col-md-12">
                                            <b style="font-size:17px;margin-left:55px;">Apakah anda telah memiliki Polis Asuransi ?</b>
                                            <div class="choice">
                                                <button type="button" id="btlife_yes" class="life_income" data-value="1" style="margin-right:10px;height:36px;background-color:#545454;color:white;border-radius:18px;padding:6px 30px;border:none;"><b>Yes</b></button>
                                                <button type="button" id="btlife_no" class="life_income" data-value="0" style="background-color:#545454;height:36px;color:white;border-radius:18px;padding:6px 30px;border:none;"><b>No</b></button>
                                                <div class="error" style="margin-top:18px" id="error_life"></div>
                                            </div>
                                        </div>
                                        <div class="clear"></div><br/>
                                        <div class="pull-right" style="margin-right:70px;">
                                            <button type="button" class="btn-back" style="padding:6px 30px">Back</button>&nbsp;&nbsp;
                                            <button type="button" class="btn-start" id="btnNext1" style="padding:6px 30px">NEXT</button>
                                        </div>
                                    </div></div>
                                </div>

                                <div class="tab-content d_none" id="tab2">
                                    <div class="containers"><div class="content-box" style="padding-top:40px;background-image:none;">
                                        <div class="col-md-12">
                                            <b style="font-size:14px;margin-left:50px;">Berapa nominal life insurance yang telah anda miliki?</b>
                                            <div class="input__bar"><input type="text" id="life_amt" class="form__input"><div class="error" style="margin-top:12px" id="error_life_amt"></div></div>
                                            <hr style="border:1px solid #978383;width:90%;">
                                            <b style="font-size:14px;margin-left:50px;">Berapa lama masa pertanggungan anda ? (tahun)</b>
                                            <div class="input__bar"><input type="text" id="life_long" class="form__input"><div class="error" style="margin-top:12px" id="error_life_long"></div></div>
                                            <hr style="border:1px solid #978383;width:90%;">
                                            <b style="font-size:14px;margin-left:50px;">Apakah anda telah memiliki crisis cover?</b>
                                            <div class="choice">
                                                <button type="button" id="btcrisis_yes" class="crisis_cover" data-value="1" style="margin-right:10px;height:36px;background-color:#545454;color:white;border-radius:18px;padding:6px 30px;border:none;"><b>Yes</b></button>
                                                <button type="button" id="btcrisis_no" class="crisis_cover" data-value="0" style="background-color:#545454;height:36px;color:white;border-radius:18px;padding:6px 30px;border:none;"><b>No</b></button>
                                                <div class="error" style="margin-top:12px" id="error_crisis"></div>
                                            </div>
                                            <div class="money_div d_none">
                                                <hr style="border:1px solid #978383;width:90%;">
                                                <b style="font-size:14px;margin-left:50px;">Berapa jumlah uang pertanggungan yang telah anda miliki?</b>
                                                <div class="input__bar"><input type="text" id="money" class="form__input"><div class="error" style="margin-top:12px" id="error_money"></div></div>
                                                <hr style="border:1px solid #978383;width:90%;">
                                                <b style="font-size:14px;margin-left:50px;">Berapa lama masa crisis cover anda ? (tahun)</b>
                                                <div class="input__bar"><input type="text" id="crisis_long" class="form__input"><div class="error" style="margin-top:12px" id="error_crisis_long"></div></div>
                                            </div>
                                        </div>
                                        <div class="pull-right" style="margin-top:40px;">
                                            <button type="button" class="btn-back" style="padding:6px 30px">Back</button>&nbsp;&nbsp;
                                            <button type="button" class="btn-start" id="btnNext2" style="padding:6px 30px">NEXT</button>
                                        </div>
                                    </div></div>
                                </div>

                                <div class="tab-content d_none" id="tab3">
                                    <div class="containers"><div class="content-box" style="padding-top:40px;background-image:none;">
                                        <div class="col-md-12">
                                            <b style="font-size:14px;margin-left:50px;">Apakah anda telah memiliki Health Insurance?</b>
                                            <div class="choice">
                                                <button type="button" id="bthealth_yes" class="health" data-value="1" style="margin-right:10px;height:36px;background-color:#545454;color:white;border-radius:18px;padding:6px 30px;border:none;"><b>Yes</b></button>
                                                <button type="button" id="bthealth_no" class="health" data-value="0" style="background-color:#545454;height:36px;color:white;border-radius:18px;padding:6px 30px;border:none;"><b>No</b></button>
                                                <div class="error" style="margin-top:12px" id="error_health"></div>
                                            </div>
                                            <div class="limit_harian_div d_none">
                                                <hr style="border:1px solid #978383;width:90%;">
                                                <b style="font-size:14px;margin-left:50px;">Berapakah limit harian kamar rumah sakit anda?</b>
                                                <div class="choice2"><input type="text" id="limit_harian" class="limit_harian form__input"><div class="error" style="margin-top:12px" id="error_limit"></div></div>
                                                <hr style="border:1px solid #978383;width:90%;">
                                                <b style="font-size:14px;margin-left:50px;">Dimanakah coverage area rumah sakit anda?</b>
                                                <div class="choice2">
                                                    <div><label><input type="radio" class="coverage_area" name="coverage_area" value="Indonesia"> Indonesia</label></div>
                                                    <div><label><input type="radio" class="coverage_area" name="coverage_area" value="Asia kecuali singapore"> Asia kecuali singapore</label></div>
                                                    <div><label><input type="radio" class="coverage_area" name="coverage_area" value="Asia"> Asia</label></div>
                                                    <div><label><input type="radio" class="coverage_area" name="coverage_area" value="Seluruh dunia"> Seluruh dunia</label></div>
                                                    <div><label><input type="radio" class="coverage_area" name="coverage_area" value="Tidak tahu"> Tidak tahu</label></div>
                                                    <div class="error" style="margin-top:12px" id="error_coverage"></div>
                                                </div>
                                            </div>
                                            <hr style="border:1px solid #978383;width:90%;">
                                            <b style="font-size:14px;margin-left:50px;">Apakah anda mengerti pengecualian klaim manfaat rumah sakit?</b>
                                            <div class="choice">
                                                <button type="button" id="btklaim_yes" class="klaim" data-value="1" style="margin-right:10px;height:36px;background-color:#545454;color:white;border-radius:18px;padding:6px 30px;border:none;"><b>Yes</b></button>
                                                <button type="button" id="btklaim_no" class="klaim" data-value="0" style="background-color:#545454;height:36px;color:white;border-radius:18px;padding:6px 30px;border:none;"><b>No</b></button>
                                                <div class="error" style="margin-top:12px" id="error_klaim"></div>
                                            </div>
                                        </div>
                                        <div class="pull-right" style="margin-top:40px;">
                                            <button type="button" class="btn-back" style="padding:6px 30px">Back</button>&nbsp;&nbsp;
                                            <button type="button" class="btn-start" id="btnNext2" style="padding:6px 30px">NEXT</button>
                                        </div>
                                    </div></div>
                                </div>

                                <div class="tab-content d_none" id="tab4">
                                    <div class="containers"><div class="content-box" style="padding-top:40px;background-image:none;">
                                        <div class="col-md-12">
                                            <b style="font-size:14px;margin-left:50px;">Berapakah biaya hidup (makan, transport pulsa, internet, rekreasi, dkk) anda perbulan ?</b>
                                            <div class="choice"><input type="text" id="biaya_hidup" class="biaya_hidup form__input"><div class="error" style="margin-top:12px" id="error_biaya"></div></div>
                                        </div>
                                        <div class="pull-right" style="margin-top:40px;">
                                            <button type="button" class="btn-back" style="padding:6px 30px">Back</button>&nbsp;&nbsp;
                                            <button type="button" class="btn-start" id="btnNext3" style="padding:6px 30px">NEXT</button>
                                        </div>
                                    </div></div>
                                </div>

                                <div class="tab-content d_none" id="tab5">
                                    <div class="containers"><div class="content-box" style="padding-top:40px;background-image:none;">
                                        <div class="col-md-12">
                                            <b style="font-size:14px;margin-left:50px;">Cicilan yang saat ini menjadi tanggungan anda setiap bulan?</b>
                                            <div class="clear"><br/></div>
                                            <b style="font-size:14px;margin-left:50px;">Cicilan Rumah/Apt/Ruko per bulan:</b>
                                            <div class="choice" style="margin-top:0"><input type="text" id="cicilan_rumah" class="cicilan_rumah form__input"><div class="error" id="error_cicilan_rumah"></div></div>
                                            <div class="clear"><br/></div>
                                            <b style="font-size:14px;margin-left:50px;">Cicilan Mobil/Motor per bulan:</b>
                                            <div class="choice" style="margin-top:0"><input type="text" id="cicilan_mobil" class="cicilan_mobil form__input"><div class="error" id="error_cicilan_mobil"></div></div>
                                            <div class="clear"><br/></div>
                                            <b style="font-size:14px;margin-left:50px;">Cicilan Gadget per bulan:</b>
                                            <div class="choice" style="margin-top:0"><input type="text" id="cicilan_gadget" class="cicilan_gadget form__input"><div class="error" id="error_cicilan_gadget"></div></div>
                                            <div class="clear"><br/></div>
                                            <b style="font-size:14px;margin-left:50px;">Cicilan lainnya per bulan:</b>
                                            <div class="choice" style="margin-top:0"><input type="text" id="cicilan_lainnya" class="cicilan_lainnya form__input"><div class="error" id="error_cicilan_lainnya"></div></div>
                                        </div>
                                        <div class="pull-right" style="margin-top:40px;">
                                            <button type="button" class="btn-back" style="padding:6px 30px">Back</button>&nbsp;&nbsp;
                                            <button type="button" class="btn-start" id="btnNext4" style="padding:6px 30px">NEXT</button>
                                        </div>
                                    </div></div>
                                </div>

                                <div class="tab-content d_none" id="tab6">
                                    <div class="containers"><div class="content-box" style="padding-top:40px;background-image:none;">
                                        <div class="col-md-12">
                                            <b style="font-size:14px;margin-left:50px;">Biaya tanggungan perbulan saat ini:</b>
                                            <div class="clear"><br/></div>
                                            <b style="font-size:14px;margin-left:50px;">Biaya pendidikan anak per bulan:</b>
                                            <div class="choice" style="margin-top:0"><input type="text" id="biaya_anak" class="biaya_anak form__input"><div class="error" id="error_biaya_anak"></div></div>
                                            <div class="clear"><br/></div>
                                            <b style="font-size:14px;margin-left:50px;">Biaya hidup orang tua per bulan:</b>
                                            <div class="choice" style="margin-top:0"><input type="text" id="biaya_ortu" class="biaya_ortu form__input"><div class="error" id="error_biaya_ortu"></div></div>
                                            <div class="clear"><br/></div>
                                            <b style="font-size:14px;margin-left:50px;">Biaya lainnya per bulan:</b>
                                            <div class="choice" style="margin-top:0"><input type="text" id="biaya_lainnya" class="biaya_lainnya form__input"><div class="error" id="error_biaya_lainnya"></div></div>
                                            <hr style="border:1px solid #BBBBBB;width:95%;">
                                            <b style="font-size:14px;margin-left:50px;">Dana darurat anda saat ini:</b>
                                            <div class="choice" style="margin-top:0"><input type="text" id="dana_darurat" class="dana_darurat form__input"><div class="error" id="error_dana_darurat"></div></div>
                                        </div>
                                        <div class="pull-right" style="margin-top:40px;">
                                            <button type="button" class="btn-back" style="padding:6px 30px">Back</button>&nbsp;&nbsp;
                                            <button type="button" class="btn-start" id="btnSubmit" style="padding:6px 30px">SUBMIT</button>
                                        </div>
                                    </div></div>
                                </div>

                                <div class="tab-content d_none" id="tab7">
                                    <div class="containers"><div class="content-box" style="padding-top:40px;background-image:none;">
                                        <div class="col-md-12 text-center">
                                            <h2 style="color:#88B04B;font-weight:900;">Thank you</h2>
                                            <p>Terima kasih telah mengisikan form review polis.</p>
                                        </div>
                                        <div class="pull-right" style="margin-top:40px;">
                                            <a href="<?php echo base_url() ?>Polis"><button type="button" class="btn-start" style="padding:6px 30px">OK</button></a>
                                        </div>
                                    </div></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            <?php else: ?>
                <section class="content">
                    <div class="row">
                        <div class="col-xs-12" style="padding-left: 0;padding-right: 0">
                            <div class="box-body">
                                <div class="nav-tabs-custom">
                                    <div class="tab-content">
                                        <div class="containers">
                                            <div class="content-box">
                                                <h3 style="margin-top: 60px;margin-left: 50px;color: #C40000"><b>Jika tujuan finansial seperti liburan,</b></h3>
                                                <h5 style="margin-left: 50px;margin-top:20px;color: black"><b>membeli rumah, menikah bahkan pensiun diibaratkan<br><br>seperti tujuan dari kapal ini berlayar,</b></h5>
                                                <div class="row">
                                                    <div class="col-xs-6" style="margin-top:30px; font-size: 13px;line-height: 24px">
                                                        <div class="row">
                                                            <div class="col-xs-4 text-center"><img style="margin-left: 45px;margin-top:30px" src="<?php echo base_url() ?>dist/img/icon/kapal.png" alt="Kapal" /></div>
                                                            <div class="col-xs-8"><p style="margin-left: 10px; color: black;margin-top:40px">Badan kapal menggambarkan penghasilan serta tabungan untuk kita berlayar menuju tujuan finansial kita</p></div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-xs-4 text-center"><img style="margin-left: 45px;margin-top:30px" src="<?php echo base_url() ?>dist/img/icon/sail.png" alt="Layar" /></div>
                                                            <div class="col-xs-8"><p style="margin-left: 10px; color: black;margin-top:40px">Layar menjaga kondisi saat sakit (perlindungan kesehatan) agar perjalanan tetap melaju</p></div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-xs-4 text-center"><img style="margin-left: 75px;margin-top:30px" height="81px" src="<?php echo base_url() ?>dist/img/lifecape.png" alt="Pelampung" /></div>
                                                            <div class="col-xs-8"><p style="margin-left: 10px; color: black;margin-top:40px">Pelampung menjaga kestabilan keuangan dan dana darurat saat menghadapi badai tak terduga</p></div>
                                                        </div>
                                                    </div>
                                                    <div class="clear"></div>
                                                </div>
                                                <div class="col-md-12" style="margin-top: 25px;">
                                                    <hr style="border-color:#000; margin-left: 36px;margin-right: 36px;margin-bottom: 24px" />
                                                    <div class="row">
                                                        <div class="grey-box col-md-9" style="float:none;text-align: center;margin: 0 auto;min-height:191px; display: flex; align-items: center; justify-content: center;">
                                                            <div class="col-md-8">
                                                                <div class="col-md-4"><img src="<?php echo base_url() ?>dist/img/icon_floaties.png" alt="Pelampung" style="width: 133px; height: 133px; margin-right: 10px;"></div>
                                                                <div class="col-md-8" style="padding:36px 30px;font-family: Montserrat;font-size: 13px;font-weight: 500;line-height: 20px;text-align: left;">
                                                                    Jumlah ban pelampung perlu disesuaikan dengan jumlah penumpang serta bobot dari penumpang yang berada di atas kapal sehingga punya belum tentu berguna
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="clear"></div>
                                                    <br /><br />
                                                    <div class="pull-right">
                                                        <a href="<?php echo base_url('polis/revsendiri2' . ($mode === 'other' ? '?mode=other' : '')); ?>">
                                                            <button type="button" class="btn-start" style="padding:6px 30px">NEXT</button>
                                                        </a>
                                                        <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: 6px" alt="" />
                                                        <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: -15px" alt="" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
        </div>

<!-- ==================== FIGMA SHELL (1A..1K — Mobile 1:1 & Desktop Responsive) ==================== -->
<main class="cc-app cc-mobile-shell">
    <form id="snapshotWizardForm" onsubmit="return false;">
        <input type="hidden" name="mode" id="inp_snap_mode" value="<?php echo htmlspecialchars($mode, ENT_QUOTES, 'UTF-8'); ?>">

        <!-- STEP 0: 1A Splash -->
        <section class="cc-wiz-step cc-1a-screen <?php echo $startStep === 0 ? 'active' : ''; ?>" data-step="0">
            <div class="cc-1a-top">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                    <a href="<?php echo base_url('home'); ?>" class="cc-back-btn is-light" aria-label="Kembali ke Beranda">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    </a>
                    <div class="cc-1a-brand" style="margin-bottom:0;">
                        <span>Financial Snapshot</span>
                    </div>
                    <span style="width:38px;"></span>
                </div>
                <h1 class="cc-1a-title">Financial<br>Snapshot</h1>
                <p class="cc-1a-sub">Protection Health Check</p>
            </div>
            <div class="cc-1a-bottom">
                <p class="cc-1a-desc">Cek kondisi perlindungan finansial Anda. pastikan siap untuk diri Anda dan keluarga.</p>
                <button type="button" class="cc-btn-red cc-1a-cta js-next-step" data-go="1">
                    <span>Mulai Sekarang</span>
                    <?php echo $arrowRightSvg; ?>
                </button>
            </div>
        </section>

        <!-- STEP 1: 1B Why Snapshot -->
        <section class="cc-wiz-step cc-1b-screen <?php echo $startStep === 1 ? 'active' : ''; ?>" data-step="1">
            <div class="cc-1b-content">
                <h2 class="cc-1b-title">Kenapa Perlu<br>Financial<br>Snapshot?</h2>
                <div class="cc-1b-cards">
                    <div class="cc-1b-card">
                        <img src="<?php echo base_url('dist/img/figma/icon_red_shield.png'); ?>" width="61" height="68" style="object-fit:contain;flex-shrink:0" alt="">
                        <div class="cc-1b-card-text">Mengetahui kecukupan perlindungan Anda<br>(Jiwa, Sakit Kritis, Kesehatan)</div>
                    </div>
                    <div class="cc-1b-card">
                        <svg width="64" height="64" viewBox="0 0 48 48" fill="#D50200" style="flex-shrink:0" aria-hidden="true">
                            <rect x="6" y="24" width="9" height="18" rx="2.5"/>
                            <rect x="19.5" y="10" width="9" height="32" rx="2.5"/>
                            <rect x="33" y="18" width="9" height="24" rx="2.5"/>
                        </svg>
                        <div class="cc-1b-card-text">Melihat kondisi<br>cash flow &amp; dana darurat</div>
                    </div>
                    <div class="cc-1b-card">
                        <svg width="64" height="64" viewBox="0 0 48 48" fill="none" style="flex-shrink:0" aria-hidden="true">
                            <circle cx="24" cy="24" r="18" stroke="#D50200" stroke-width="4.5"/>
                            <circle cx="24" cy="24" r="10.5" stroke="#D50200" stroke-width="4"/>
                            <circle cx="24" cy="24" r="4" fill="#D50200"/>
                            <path d="M12 12l11 11M12 12h7M12 12v7" stroke="#D50200" stroke-width="3.5" stroke-linecap="round"/>
                        </svg>
                        <div class="cc-1b-card-text">Mendapat rekomendasi yang sesuai dengan prioritas Anda</div>
                    </div>
                </div>
            </div>
            <div class="cc-pager-row">
                <div class="cc-pager-dots">
                    <span class="cc-pager-dot js-next-step" data-go="0"></span>
                    <span class="cc-pager-dot active"></span>
                    <span class="cc-pager-dot js-next-step" data-go="2"></span>
                    <span class="cc-pager-dot js-next-step" data-go="3"></span>
                </div>
                <button type="button" class="cc-pager-next js-next-step" data-go="2" aria-label="Berikutnya">
                    <?php echo $arrowRightSvg; ?>
                </button>
            </div>
        </section>

        <!-- STEP 2: 1C Ship Analogy -->
        <section class="cc-wiz-step cc-1c-screen <?php echo $startStep === 2 ? 'active' : ''; ?>" data-step="2">
            <div class="cc-1c-top">
                <h2 class="cc-1c-title">Perlindungan<br>Finansial Seperti<br><span>Sebuah Kapal</span></h2>
            </div>

            <div class="cc-1c-diagram">
                <svg class="cc-callout-lines" viewBox="0 0 402 540" preserveAspectRatio="none" fill="none" aria-hidden="true">
                    <!-- Layar icon center (218, 52) -> drop from bottom (218, 80) to (218, 136) -> diagonal to red sail (284, 202) -->
                    <polyline points="218,80 218,136 284,202" stroke="#000000" stroke-width="1.2"/>
                    <!-- Badan Kapal icon center (59, 171) -> drop from bottom (59, 199) to (59, 328) -> right to dark boat hull (214, 328) -->
                    <polyline points="59,199 59,328 214,328" stroke="#000000" stroke-width="1.2"/>
                    <!-- Pelampung icon center (177, 431) -> rise UP from top (177, 403) to (177, 367) -> right to lifebuoy (254, 367) -->
                    <polyline points="177,403 177,367 254,367" stroke="#000000" stroke-width="1.2"/>
                </svg>

                <div class="cc-callout cc-callout-sail">
                    <span class="cc-callout-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="#FFFFFF"><path d="M12 3L4 19h8V3zm2 5v11h6L14 8zM3 20.5h18v1.5H3v-1.5z"/></svg>
                    </span>
                    <div>
                        <div class="cc-callout-h">Layar</div>
                        <p class="cc-callout-p">Menjaga kondisi saat sakit (kesehatan)</p>
                    </div>
                </div>

                <div class="cc-callout cc-callout-hull">
                    <span class="cc-callout-icon">
                        <img src="<?php echo base_url('dist/img/figma/icon_red_shield.png'); ?>" width="24" height="24" style="filter:brightness(0) invert(1);object-fit:contain" alt="">
                    </span>
                    <div>
                        <div class="cc-callout-h">Badan Kapal</div>
                        <p class="cc-callout-p">Menjaga keluarga dari resiko besar (jiwa &amp; sakit kritis)</p>
                    </div>
                </div>

                <div class="cc-callout cc-callout-buoy">
                    <span class="cc-callout-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/><path d="M5.6 5.6l3.5 3.5M14.9 14.9l3.5 3.5M18.4 5.6l-3.5 3.5M9.1 14.9l-3.5 3.5"/></svg>
                    </span>
                    <div>
                        <div class="cc-callout-h">Pelampung</div>
                        <p class="cc-callout-p">Menjaga kestabilan keuangan (dana darurat)</p>
                    </div>
                </div>
            </div>

            <div class="cc-pager-row">
                <div class="cc-pager-dots">
                    <span class="cc-pager-dot js-next-step" data-go="0"></span>
                    <span class="cc-pager-dot js-next-step" data-go="1"></span>
                    <span class="cc-pager-dot active"></span>
                    <span class="cc-pager-dot js-next-step" data-go="3"></span>
                </div>
                <button type="button" class="cc-pager-next js-next-step" data-go="3" aria-label="Berikutnya">
                    <?php echo $arrowRightSvg; ?>
                </button>
            </div>
        </section>

        <!-- STEP 3: 1D 6-Category Menu (With all 6 bold black right chevrons) -->
        <section class="cc-wiz-step cc-1d-screen <?php echo $startStep === 3 ? 'active' : ''; ?>" data-step="3">
            <div>
                <div class="cc-1d-head">
                    <h2 class="cc-1d-title">Financial Snapshot</h2>
                    <p class="cc-1d-sub">Protection Health Check</p>
                </div>
                <div class="cc-1d-list">
                    <button type="button" class="cc-1d-card js-next-step" data-go="4">
                        <img src="<?php echo base_url('dist/img/figma/icon_red_shield.png'); ?>" alt="">
                        <div><div class="cc-1d-card-h">Polis Jiwa</div><div class="cc-1d-card-p">Life Insurance</div></div>
                        <?php echo $chevRightSvg; ?>
                    </button>
                    <button type="button" class="cc-1d-card js-next-step" data-go="5">
                        <img src="<?php echo base_url('dist/img/figma/icon_red_heart_pulse.png'); ?>" alt="">
                        <div><div class="cc-1d-card-h">Polis Sakit Kritis</div><div class="cc-1d-card-p">Critical Illness</div></div>
                        <?php echo $chevRightSvg; ?>
                    </button>
                    <button type="button" class="cc-1d-card js-next-step" data-go="6">
                        <img src="<?php echo base_url('dist/img/figma/icon_red_medkit.png'); ?>" alt="">
                        <div><div class="cc-1d-card-h">Polis Kesehatan</div><div class="cc-1d-card-p">Health Insurance</div></div>
                        <?php echo $chevRightSvg; ?>
                    </button>
                    <button type="button" class="cc-1d-card js-next-step" data-go="7">
                        <svg width="52" height="52" viewBox="0 0 48 48" fill="none" style="flex-shrink:0"><rect x="6" y="10" width="36" height="28" rx="6" stroke="#D50200" stroke-width="4"/><path d="M30 20h12v8H30a4 4 0 0 1 0-8z" stroke="#D50200" stroke-width="3.5"/><circle cx="32" cy="24" r="2" fill="#D50200"/></svg>
                        <div><div class="cc-1d-card-h">Pengeluaran Bulanan</div><div class="cc-1d-card-p">Monthly Expense</div></div>
                        <?php echo $chevRightSvg; ?>
                    </button>
                    <button type="button" class="cc-1d-card js-next-step" data-go="8">
                        <img src="<?php echo base_url('dist/img/figma/icon_red_family.png'); ?>" alt="">
                        <div><div class="cc-1d-card-h">Tanggungan Keluarga</div><div class="cc-1d-card-p">Family Dependents</div></div>
                        <?php echo $chevRightSvg; ?>
                    </button>
                    <button type="button" class="cc-1d-card js-next-step" data-go="9">
                        <img src="<?php echo base_url('dist/img/figma/icon_red_coins.png'); ?>" alt="">
                        <div><div class="cc-1d-card-h">Dana Darurat</div><div class="cc-1d-card-p">Emergency Fund</div></div>
                        <?php echo $chevRightSvg; ?>
                    </button>
                </div>
            </div>
            <button type="button" class="cc-btn-red cc-btn-block js-next-step" data-go="4">
                <span>Mulai Pengisian</span>
                <?php echo $arrowRightSvg; ?>
            </button>
        </section>

        <!-- STEP 4: 1E (1 dari 6) Polis Jiwa -->
        <section class="cc-wiz-step cc-form-screen <?php echo $startStep === 4 ? 'active' : ''; ?>" data-step="4">
            <div>
                <div class="cc-wizard-step-label">1 dari 6</div>
                <div class="cc-progress-track"><div class="cc-progress-fill" style="width:18%;"></div></div>

                <div class="cc-step-header">
                    <span class="cc-step-icon-circle"><img src="<?php echo base_url('dist/img/figma/icon_red_shield.png'); ?>" alt=""></span>
                    <div><h2 class="cc-step-h">Polis Jiwa</h2><p class="cc-step-sub">Life Insurance</p></div>
                </div>

                <div class="cc-field-group">
                    <label class="cc-field-label" for="inp_life_amt">Berapa nominal Life insurance yang Anda miliki?</label>
                    <input type="text" id="inp_life_amt" name="life_amt" class="cc-input-pill js-rupiah" inputmode="numeric"
                           placeholder="Rp 0"
                           value="<?php echo htmlspecialchars($fmtReal($ex ? $ex->life_amt : null), ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="cc-field-group">
                    <label class="cc-field-label" for="inp_life_long">Berapa lama masa pertanggungan?</label>
                    <div class="cc-select-wrap">
                        <select id="inp_life_long" name="life_long" class="cc-select-pill">
                            <option value="10" <?php echo $curLifeLong === 10 ? 'selected' : ''; ?>>10 Tahun</option>
                            <option value="20" <?php echo $curLifeLong === 20 ? 'selected' : ''; ?>>20 Tahun</option>
                            <option value="30" <?php echo ($curLifeLong === 30 || $curLifeLong === 0) ? 'selected' : ''; ?>>30 Tahun</option>
                            <option value="99" <?php echo $curLifeLong >= 99 ? 'selected' : ''; ?>>Seumur Hidup</option>
                        </select>
                    </div>
                </div>

                <div class="cc-tips-box">
                    <?php echo $tipsIconSvg; ?>
                    <div>
                        <div class="cc-tips-title">Tips</div>
                        <p class="cc-tips-text">UP jiwa ideal umumnya disesuaikan dengan kebutuhan keluarga dan penggantian penghasilan (minimal 10x pengeluaran tahunan).</p>
                    </div>
                </div>
            </div>
            <div class="cc-form-footer cc-btn-row">
                <button type="button" class="cc-btn-silver js-next-step" data-go="3"><?php echo $arrowLeftSvg; ?><span>Kembali</span></button>
                <button type="button" class="cc-btn-red js-next-step" data-go="5"><span>Lanjutkan</span><?php echo $arrowRightSvg; ?></button>
            </div>
        </section>

        <!-- STEP 5: 1F (2 dari 6) Polis Sakit Kritis -->
        <section class="cc-wiz-step cc-form-screen" data-step="5">
            <div>
                <div class="cc-wizard-step-label">2 dari 6</div>
                <div class="cc-progress-track"><div class="cc-progress-fill" style="width:34%;"></div></div>

                <div class="cc-step-header">
                    <span class="cc-step-icon-circle"><img src="<?php echo base_url('dist/img/figma/icon_red_heart_pulse.png'); ?>" alt=""></span>
                    <div><h2 class="cc-step-h">Polis Sakit Kritis</h2><p class="cc-step-sub">Critical Illness</p></div>
                </div>

                <div class="cc-field-group">
                    <div class="cc-field-label">Apakah Anda memiliki perlindungan sakit kritis?</div>
                    <input type="hidden" name="crisis_cover" id="inp_crisis_cover" value="<?php echo $curCrisisCover; ?>">
                    <div class="cc-yn-row" data-target="inp_crisis_cover" data-cond-wrap="crisisDetailsWrap">
                        <button type="button" class="cc-yn-btn <?php echo $curCrisisCover === '1' ? 'active' : ''; ?>" data-val="1"><span>Ya</span><?php echo $yaIconSvg; ?></button>
                        <button type="button" class="cc-yn-btn <?php echo $curCrisisCover === '0' ? 'active' : ''; ?>" data-val="0"><span>Tidak</span><?php echo $tidakIconSvg; ?></button>
                    </div>
                </div>

                <div id="crisisDetailsWrap" class="<?php echo $curCrisisCover === '0' ? 'cc-cond-disabled' : ''; ?>">
                    <div class="cc-field-group">
                        <label class="cc-field-label" for="inp_money">Nominal Uang Pertanggungan Sakit Kritis</label>
                        <input type="text" id="inp_money" name="money" class="cc-input-pill js-rupiah" inputmode="numeric"
                               placeholder="Rp 0"
                               value="<?php echo htmlspecialchars($fmtReal($ex ? $ex->sum_insured : null), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="cc-field-group">
                        <label class="cc-field-label" for="inp_crisis_long">Masa Pertanggungan</label>
                        <div class="cc-select-wrap">
                            <select id="inp_crisis_long" name="crisis_long" class="cc-select-pill">
                                <option value="65" <?php echo $curCrisisLong === 65 ? 'selected' : ''; ?>>Usia 65 Tahun</option>
                                <option value="75" <?php echo ($curCrisisLong === 75 || $curCrisisLong === 0) ? 'selected' : ''; ?>>Usia 75 Tahun</option>
                                <option value="85" <?php echo $curCrisisLong === 85 ? 'selected' : ''; ?>>Usia 85 Tahun</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="cc-tips-box">
                    <?php echo $tipsIconSvg; ?>
                    <div>
                        <div class="cc-tips-title">Tips</div>
                        <p class="cc-tips-text">UP sakit kritis ideal minimal setara 3&ndash;5 tahun biaya hidup agar proses pemulihan tidak mengganggu aset keluarga.</p>
                    </div>
                </div>
            </div>
            <div class="cc-form-footer cc-btn-row">
                <button type="button" class="cc-btn-silver js-next-step" data-go="4"><?php echo $arrowLeftSvg; ?><span>Kembali</span></button>
                <button type="button" class="cc-btn-red js-next-step" data-go="6"><span>Lanjutkan</span><?php echo $arrowRightSvg; ?></button>
            </div>
        </section>

        <!-- STEP 6: 1G (3 dari 6) Polis Kesehatan -->
        <section class="cc-wiz-step cc-form-screen" data-step="6">
            <div>
                <div class="cc-wizard-step-label">3 dari 6</div>
                <div class="cc-progress-track"><div class="cc-progress-fill" style="width:50%;"></div></div>

                <div class="cc-step-header">
                    <span class="cc-step-icon-circle"><img src="<?php echo base_url('dist/img/figma/icon_red_medkit.png'); ?>" alt=""></span>
                    <div><h2 class="cc-step-h">Polis Kesehatan</h2><p class="cc-step-sub">Health Insurance</p></div>
                </div>

                <div class="cc-field-group">
                    <div class="cc-field-label">Apakah Anda memiliki Health Insurance?</div>
                    <input type="hidden" name="health" id="inp_health" value="<?php echo $curHealth; ?>">
                    <div class="cc-yn-row" data-target="inp_health" data-cond-wrap="healthDetailsWrap">
                        <button type="button" class="cc-yn-btn <?php echo $curHealth === '1' ? 'active' : ''; ?>" data-val="1"><span>Ya</span><?php echo $yaIconSvg; ?></button>
                        <button type="button" class="cc-yn-btn <?php echo $curHealth === '0' ? 'active' : ''; ?>" data-val="0"><span>Tidak</span><?php echo $tidakIconSvg; ?></button>
                    </div>
                </div>

                <div id="healthDetailsWrap" class="<?php echo $curHealth === '0' ? 'cc-cond-disabled' : ''; ?>">
                    <div class="cc-field-group">
                        <label class="cc-field-label" for="inp_limit_harian">Limit harian kamar rawat inap</label>
                        <input type="text" id="inp_limit_harian" name="limit_harian" class="cc-input-pill js-rupiah" inputmode="numeric"
                               placeholder="Rp 0"
                               value="<?php echo htmlspecialchars($fmtReal($ex ? $ex->limit_harian : null), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="cc-field-group">
                        <label class="cc-field-label" for="inp_coverage">Coverage area rumah sakit</label>
                        <div class="cc-select-wrap">
                            <select id="inp_coverage" name="coverage" class="cc-select-pill">
                                <option value="Asia (kecuali Singapura)" <?php echo ($curCoverage === '' || stripos($curCoverage, 'kecuali') !== false) ? 'selected' : ''; ?>>Asia (kecuali Singapura)</option>
                                <option value="Indonesia" <?php echo strcasecmp($curCoverage, 'Indonesia') === 0 ? 'selected' : ''; ?>>Indonesia</option>
                                <option value="Asia" <?php echo strcasecmp($curCoverage, 'Asia') === 0 ? 'selected' : ''; ?>>Asia</option>
                                <option value="Seluruh Dunia" <?php echo strcasecmp($curCoverage, 'Seluruh Dunia') === 0 ? 'selected' : ''; ?>>Seluruh Dunia</option>
                                <option value="Tidak tahu" <?php echo strcasecmp($curCoverage, 'Tidak tahu') === 0 ? 'selected' : ''; ?>>Tidak tahu</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="cc-field-group">
                    <div class="cc-field-label">Apakah Anda mengerti pengecualian klaim?</div>
                    <input type="hidden" name="klaim" id="inp_klaim" value="<?php echo $curKlaim; ?>">
                    <div class="cc-yn-row" data-target="inp_klaim">
                        <button type="button" class="cc-yn-btn <?php echo $curKlaim === '1' ? 'active' : ''; ?>" data-val="1"><span>Ya</span><?php echo $yaIconSvg; ?></button>
                        <button type="button" class="cc-yn-btn <?php echo $curKlaim === '0' ? 'active' : ''; ?>" data-val="0"><span>Tidak</span><?php echo $tidakIconSvg; ?></button>
                    </div>
                </div>

                <div class="cc-tips-box">
                    <?php echo $tipsIconSvg; ?>
                    <div>
                        <div class="cc-tips-title">Tips</div>
                        <p class="cc-tips-text">Pastikan memahami limit, jaringan rumah sakit dan pengecualian klaim</p>
                    </div>
                </div>
            </div>
            <div class="cc-form-footer cc-btn-row">
                <button type="button" class="cc-btn-silver js-next-step" data-go="5"><?php echo $arrowLeftSvg; ?><span>Kembali</span></button>
                <button type="button" class="cc-btn-red js-next-step" data-go="7"><span>Lanjutkan</span><?php echo $arrowRightSvg; ?></button>
            </div>
        </section>

        <!-- STEP 7: 1H (4 dari 6) Pengeluaran Bulanan -->
        <section class="cc-wiz-step cc-form-screen" data-step="7">
            <div>
                <div class="cc-wizard-step-label">4 dari 6</div>
                <div class="cc-progress-track"><div class="cc-progress-fill" style="width:66%;"></div></div>

                <div class="cc-step-header">
                    <span class="cc-step-icon-circle">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M15 10h6v4h-6a2 2 0 0 1 0-4z"/></svg>
                    </span>
                    <div><h2 class="cc-step-h">Pengeluaran Bulanan</h2><p class="cc-step-sub">Monthly Expense</p></div>
                </div>

                <div class="cc-field-group">
                    <label class="cc-field-label" for="inp_biaya_hidup">Biaya Hidup Rutin per Bulan</label>
                    <input type="text" id="inp_biaya_hidup" name="biaya_hidup" class="cc-input-pill js-rupiah" inputmode="numeric"
                           placeholder="Rp 0"
                           value="<?php echo htmlspecialchars($fmtReal($ex ? $ex->biaya_hidup : null), ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <p style="font-size:15px;font-weight:700;margin:0 0 14px;color:#000;">Cicilan yang menjadi tanggungan setiap bulan :</p>

                <div class="cc-field-group">
                    <label class="cc-field-icon-label" for="inp_cicilan_rumah">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="#000000" aria-hidden="true"><path d="M12 3L2 12h3v9h5.5v-6h3v6H19v-9h3L12 3z"/></svg>
                        <span>Rumah / Apt / Ruko</span>
                    </label>
                    <input type="text" id="inp_cicilan_rumah" name="cicilan_rumah" class="cc-input-pill js-rupiah js-cicilan-calc" inputmode="numeric"
                           placeholder="Rp 0"
                           value="<?php echo htmlspecialchars($fmtReal($ex ? $ex->cicilan_rumah : null), ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="cc-field-group">
                    <label class="cc-field-icon-label" for="inp_cicilan_mobil">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="#000000" aria-hidden="true"><path d="M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11h1a1 1 0 0 1 1 1v6h-2v-2H5v2H3v-6a1 1 0 0 1 1-1h1zm2.5 3.5a1.3 1.3 0 1 0 0-2.6 1.3 1.3 0 0 0 0 2.6zm9 0a1.3 1.3 0 1 0 0-2.6 1.3 1.3 0 0 0 0 2.6z"/></svg>
                        <span>Mobil / Motor</span>
                    </label>
                    <input type="text" id="inp_cicilan_mobil" name="cicilan_mobil" class="cc-input-pill js-rupiah js-cicilan-calc" inputmode="numeric"
                           placeholder="Rp 0"
                           value="<?php echo htmlspecialchars($fmtReal($ex ? $ex->cicilan_mobil : null), ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="cc-field-group">
                    <label class="cc-field-icon-label" for="inp_cicilan_gadget">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="2.2" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="2.5"/><circle cx="12" cy="18.5" r="1.2" fill="#000000"/></svg>
                        <span>Gadget</span>
                    </label>
                    <input type="text" id="inp_cicilan_gadget" name="cicilan_gadget" class="cc-input-pill js-rupiah js-cicilan-calc" inputmode="numeric"
                           placeholder="Rp 0"
                           value="<?php echo htmlspecialchars($fmtReal($ex ? $ex->cicilan_gadget : null), ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="cc-field-group">
                    <label class="cc-field-icon-label" for="inp_cicilan_lainnya">
                        <svg width="38" height="20" viewBox="0 0 40 16" fill="#000000" aria-hidden="true"><circle cx="8" cy="8" r="3.2"/><circle cx="20" cy="8" r="3.2"/><circle cx="32" cy="8" r="3.2"/></svg>
                        <span>Lainnya</span>
                    </label>
                    <input type="text" id="inp_cicilan_lainnya" name="cicilan_lainnya" class="cc-input-pill js-rupiah js-cicilan-calc" inputmode="numeric"
                           placeholder="Rp 0"
                           value="<?php echo htmlspecialchars($fmtReal($ex ? $ex->cicilan_lainnya : null), ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="cc-total-box">
                    <img src="<?php echo base_url('dist/img/figma/icon_red_coins.png'); ?>" alt="">
                    <div>
                        <div class="cc-total-lbl">Total Cicilan</div>
                        <div class="cc-total-val" id="totalCicilanDisplay">Rp 0</div>
                    </div>
                </div>
            </div>
            <div class="cc-form-footer cc-btn-row">
                <button type="button" class="cc-btn-silver js-next-step" data-go="6"><?php echo $arrowLeftSvg; ?><span>Kembali</span></button>
                <button type="button" class="cc-btn-red js-next-step" data-go="8"><span>Lanjutkan</span><?php echo $arrowRightSvg; ?></button>
            </div>
        </section>

        <!-- STEP 8: 1I (5 dari 6) Tanggungan Keluarga -->
        <section class="cc-wiz-step cc-form-screen" data-step="8">
            <div>
                <div class="cc-wizard-step-label">5 dari 6</div>
                <div class="cc-progress-track"><div class="cc-progress-fill" style="width:82%;"></div></div>

                <div class="cc-step-header">
                    <span class="cc-step-icon-circle"><img src="<?php echo base_url('dist/img/figma/icon_red_family.png'); ?>" alt=""></span>
                    <div><h2 class="cc-step-h">Tanggungan Keluarga</h2><p class="cc-step-sub">Family Dependents</p></div>
                </div>

                <p style="font-size:15px;font-weight:700;margin:0 0 18px;color:#000;">Biaya tanggungan per bulan:</p>

                <div class="cc-field-group">
                    <label class="cc-field-icon-label" for="inp_biaya_anak">
                        <svg width="38" height="34" viewBox="0 0 28 24" fill="#000000" aria-hidden="true"><path d="M14 2L1 8.5 14 15l10.5-5.25V16h2V8.5L14 2zM6 12.6V17c0 2.2 3.6 4 8 4s8-1.8 8-4v-4.4l-8 4-8-4z"/></svg>
                        <span>Pendidikan anak</span>
                    </label>
                    <input type="text" id="inp_biaya_anak" name="biaya_anak" class="cc-input-pill js-rupiah" inputmode="numeric"
                           placeholder="Rp 0"
                           value="<?php echo htmlspecialchars($fmtReal($ex ? $ex->biaya_anak : null), ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="cc-field-group">
                    <label class="cc-field-icon-label" for="inp_biaya_ortu">
                        <svg width="38" height="34" viewBox="0 0 28 24" fill="none" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10" cy="7.5" r="3.5"/><path d="M3.5 20.5c0-3.5 2.9-5.8 6.5-5.8s6.5 2.3 6.5 5.8"/><circle cx="19.5" cy="9" r="2.8"/><path d="M18.2 14.4c2.8.5 5.3 2.3 5.3 5.6"/></svg>
                        <span>Biaya hidup orang tua</span>
                    </label>
                    <input type="text" id="inp_biaya_ortu" name="biaya_ortu" class="cc-input-pill js-rupiah" inputmode="numeric"
                           placeholder="Rp 0"
                           value="<?php echo htmlspecialchars($fmtReal($ex ? $ex->biaya_ortu : null), ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="cc-field-group">
                    <label class="cc-field-icon-label" for="inp_biaya_lainnya">
                        <svg width="38" height="20" viewBox="0 0 40 16" fill="#000000" aria-hidden="true"><circle cx="8" cy="8" r="3.2"/><circle cx="20" cy="8" r="3.2"/><circle cx="32" cy="8" r="3.2"/></svg>
                        <span>Lainnya</span>
                    </label>
                    <input type="text" id="inp_biaya_lainnya" name="biaya_lainnya" class="cc-input-pill js-rupiah" inputmode="numeric"
                           placeholder="Rp 0"
                           value="<?php echo htmlspecialchars($fmtReal($ex ? $ex->biaya_lainnya : null), ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="cc-tips-box" style="margin-top:18px;">
                    <?php echo $tipsIconSvg; ?>
                    <div>
                        <div class="cc-tips-title">Tips</div>
                        <p class="cc-tips-text">Masukan biaya rutin yang menjadi tanggungan jawab Anda.</p>
                    </div>
                </div>
            </div>
            <div class="cc-form-footer cc-btn-row">
                <button type="button" class="cc-btn-silver js-next-step" data-go="7"><?php echo $arrowLeftSvg; ?><span>Kembali</span></button>
                <button type="button" class="cc-btn-red js-next-step" data-go="9"><span>Lanjutkan</span><?php echo $arrowRightSvg; ?></button>
            </div>
        </section>

        <!-- STEP 9: 1J (6 dari 6) Dana Darurat -->
        <section class="cc-wiz-step cc-form-screen" data-step="9">
            <div>
                <div class="cc-wizard-step-label">6 dari 6</div>
                <div class="cc-progress-track"><div class="cc-progress-fill" style="width:100%;"></div></div>

                <div class="cc-step-header">
                    <span class="cc-step-icon-circle"><img src="<?php echo base_url('dist/img/figma/icon_red_coins.png'); ?>" alt=""></span>
                    <div><h2 class="cc-step-h">Dana Darurat</h2><p class="cc-step-sub">Emergency Fund</p></div>
                </div>

                <div class="cc-field-group">
                    <label class="cc-field-label" for="inp_dana_darurat">Berapa total dana darurat likuid yang Anda miliki saat ini?</label>
                    <input type="text" id="inp_dana_darurat" name="dana_darurat" class="cc-input-pill js-rupiah" inputmode="numeric"
                           placeholder="Rp 0"
                           value="<?php echo htmlspecialchars($fmtReal($ex ? $ex->dana_darurat : null), ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="cc-tips-box">
                    <?php echo $tipsIconSvg; ?>
                    <div>
                        <div class="cc-tips-title">Tips</div>
                        <p class="cc-tips-text">Dana darurat ideal adalah 3&ndash;6 bulan total pengeluaran rutin bagi lajang dan 6&ndash;12 bulan bagi keluarga dengan tanggungan.</p>
                    </div>
                </div>
            </div>
            <div class="cc-form-footer cc-btn-row">
                <button type="button" class="cc-btn-silver js-next-step" data-go="8"><?php echo $arrowLeftSvg; ?><span>Kembali</span></button>
                <button type="button" class="cc-btn-red" id="btnSubmitSnapshot"><span>Lihat Hasil</span><?php echo $arrowRightSvg; ?></button>
            </div>
        </section>

        <!-- STEP 10: 1K Analyzing (Exact Figma 20:1054) -->
        <section class="cc-wiz-step cc-1k-screen" data-step="10">
            <div class="cc-1k-brand">
                <svg width="34" height="30" viewBox="0 0 36 32" fill="none" aria-hidden="true">
                    <path d="M16 4C9.4 4 4 9.4 4 16s5.4 12 12 12c4.4 0 8.3-2.4 10.4-6h-5.3c-1.3 1.4-3.1 2.2-5.1 2.2-4.5 0-8.2-3.7-8.2-8.2S11.5 7.8 16 7.8c2 0 3.8.8 5.1 2.2h5.3C24.3 6.4 20.4 4 16 4z" fill="#BD0306"/>
                    <circle cx="16" cy="16" r="3.6" fill="#BD0306"/>
                    <path d="M24 11.5c2.2 1.2 3.7 2.8 3.7 4.5s-1.5 3.3-3.7 4.5" stroke="#BD0306" stroke-width="2.4" stroke-linecap="round"/>
                    <path d="M27.8 8.8c2.8 1.8 4.6 4.3 4.6 7.2s-1.8 5.4-4.6 7.2" stroke="#BD0306" stroke-width="2.4" stroke-linecap="round"/>
                </svg>
                <span>Connect Collaborate</span>
            </div>

            <div class="cc-1k-ring-box" aria-hidden="true">
                <svg class="cc-1k-ring-svg cc-analyze-spinner" viewBox="0 0 142 142">
                    <defs>
                        <linearGradient id="cc1kGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#E22528"/>
                            <stop offset="100%" stop-color="#BD0306"/>
                        </linearGradient>
                    </defs>
                    <circle cx="71" cy="71" r="62" fill="none" stroke="#E1E1E1" stroke-width="14"/>
                    <circle cx="71" cy="71" r="62" fill="none" stroke="url(#cc1kGrad)" stroke-width="14" stroke-linecap="round"
                            stroke-dasharray="235 160" transform="rotate(-35 71 71)"/>
                </svg>
                <svg width="64" height="64" viewBox="0 0 48 48" fill="#D50200" style="position:relative;z-index:2">
                    <rect x="6" y="24" width="9" height="18" rx="2.5"/>
                    <rect x="19.5" y="10" width="9" height="32" rx="2.5"/>
                    <rect x="33" y="18" width="9" height="24" rx="2.5"/>
                </svg>
            </div>

            <h2 class="cc-analyze-title">Menganalisis<br>Kondisi Finansial Anda...</h2>

            <div class="cc-1k-checklist">
                <div class="cc-1k-check-item">
                    <span class="cc-1k-check-circle"><svg width="16" height="16" viewBox="0 0 20 20" fill="none"><path d="M4.5 10.5l3.5 3.5L15.5 6.5" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    <span>Menghitung kebutuhan perlindungan</span>
                </div>
                <div class="cc-1k-check-item">
                    <span class="cc-1k-check-circle"><svg width="16" height="16" viewBox="0 0 20 20" fill="none"><path d="M4.5 10.5l3.5 3.5L15.5 6.5" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    <span>Menganalisis kecukupan polis</span>
                </div>
                <div class="cc-1k-check-item">
                    <span class="cc-1k-check-circle"><svg width="16" height="16" viewBox="0 0 20 20" fill="none"><path d="M4.5 10.5l3.5 3.5L15.5 6.5" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    <span>Mengukur kesehatan cash flow</span>
                </div>
                <div class="cc-1k-check-item">
                    <span class="cc-1k-check-circle"><svg width="16" height="16" viewBox="0 0 20 20" fill="none"><path d="M4.5 10.5l3.5 3.5L15.5 6.5" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    <span>Mengukur rekomendasi prioritas</span>
                </div>
            </div>
        </section>
    </form>
</main>
    </div>
</div>

<script>
(function() {
    const BASE = <?php echo json_encode(base_url()); ?>;
    const steps = document.querySelectorAll('.cc-wiz-step');

    function parseNum(v) {
        const clean = String(v || '').replace(/[^0-9]/g, '');
        return clean ? parseInt(clean, 10) : 0;
    }
    function fmtRp(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    }
    function goStep(n) {
        steps.forEach(s => s.classList.toggle('active', Number(s.getAttribute('data-step')) === Number(n)));
        window.scrollTo({ top: 0, behavior: 'instant' });
    }
    function recalcTotals() {
        const cicilan = parseNum(document.getElementById('inp_cicilan_rumah').value)
            + parseNum(document.getElementById('inp_cicilan_mobil').value)
            + parseNum(document.getElementById('inp_cicilan_gadget').value)
            + parseNum(document.getElementById('inp_cicilan_lainnya').value);
        const elCicilan = document.getElementById('totalCicilanDisplay');
        if (elCicilan) elCicilan.textContent = fmtRp(cicilan);
    }

    document.querySelectorAll('.js-next-step').forEach(btn => {
        btn.addEventListener('click', () => goStep(btn.getAttribute('data-go')));
    });

    document.querySelectorAll('.cc-yn-row').forEach(row => {
        const targetId = row.getAttribute('data-target');
        const condWrapId = row.getAttribute('data-cond-wrap');
        row.querySelectorAll('.cc-yn-btn').forEach(b => {
            b.addEventListener('click', () => {
                row.querySelectorAll('.cc-yn-btn').forEach(x => x.classList.remove('active'));
                b.classList.add('active');
                const val = b.getAttribute('data-val');
                const hidden = document.getElementById(targetId);
                if (hidden) hidden.value = val;
                if (condWrapId) {
                    const wrap = document.getElementById(condWrapId);
                    if (wrap) wrap.classList.toggle('cc-cond-disabled', val === '0');
                }
            });
        });
    });

    document.querySelectorAll('.js-rupiah').forEach(inp => {
        inp.addEventListener('input', () => {
            const raw = String(inp.value || '').replace(/[^0-9]/g, '');
            inp.value = raw === '' ? '' : fmtRp(parseInt(raw, 10));
            recalcTotals();
        });
    });

    document.getElementById('btnSubmitSnapshot').addEventListener('click', async () => {
        goStep(10);
        const fd = new FormData();
        const lifeAmt = parseNum(document.getElementById('inp_life_amt').value);
        const crisisCover = document.getElementById('inp_crisis_cover').value;
        const health = document.getElementById('inp_health').value;

        fd.append('mode', document.getElementById('inp_snap_mode').value || 'self');
        fd.append('life_income', lifeAmt > 0 ? '1' : '0');
        fd.append('life_amt', String(lifeAmt));
        fd.append('life_long', document.getElementById('inp_life_long').value || '0');
        fd.append('crisis_cover', crisisCover);
        fd.append('money', crisisCover === '1' ? String(parseNum(document.getElementById('inp_money').value)) : '0');
        fd.append('crisis_long', crisisCover === '1' ? (document.getElementById('inp_crisis_long').value || '0') : '0');
        fd.append('insurance_amount', '');
        fd.append('health', health);
        fd.append('limit_harian', health === '1' ? String(parseNum(document.getElementById('inp_limit_harian').value)) : '0');
        fd.append('coverage', health === '1' ? (document.getElementById('inp_coverage').value || '') : '');
        fd.append('klaim', document.getElementById('inp_klaim').value || '0');
        fd.append('biaya_hidup', String(parseNum(document.getElementById('inp_biaya_hidup').value)));
        fd.append('cicilan_rumah', String(parseNum(document.getElementById('inp_cicilan_rumah').value)));
        fd.append('cicilan_mobil', String(parseNum(document.getElementById('inp_cicilan_mobil').value)));
        fd.append('cicilan_gadget', String(parseNum(document.getElementById('inp_cicilan_gadget').value)));
        fd.append('cicilan_lainnya', String(parseNum(document.getElementById('inp_cicilan_lainnya').value)));
        fd.append('biaya_anak', String(parseNum(document.getElementById('inp_biaya_anak').value)));
        fd.append('biaya_ortu', String(parseNum(document.getElementById('inp_biaya_ortu').value)));
        fd.append('biaya_lainnya', String(parseNum(document.getElementById('inp_biaya_lainnya').value)));
        fd.append('dana_darurat', String(parseNum(document.getElementById('inp_dana_darurat').value)));

        try {
            const res = await fetch(BASE + 'Polis/answer', {
                method: 'POST',
                body: fd,
                credentials: 'same-origin'
            });
            const idText = (await res.text()).trim();
            setTimeout(() => {
                window.location.href = BASE + 'Polis/result?id=' + encodeURIComponent(idText);
            }, 650);
        } catch (err) {
            goStep(9);
            alert('Gagal menyimpan Financial Snapshot. Silakan coba lagi.');
        }
    });

    recalcTotals();
})();
</script>
<?php if (!empty($cc_rev2_desktop)): ?>
<script type="text/javascript" src="<?php echo base_url(); ?>dist/js/revpolsendiri.js"></script>
<?php endif; ?>
</body>
</html>
