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
            .cc-desktop-shell .startblock {
                padding: 18px 30px 36px 30px;
                margin-right: 120px;
                margin-left: 90px;
                background: #fff;
            }
            .cc-desktop-shell .punc { margin-right: 80px; }
            .cc-desktop-shell .highcharts-data-label span {
                color: red !important;
                margin-top: -75px !important;
                font-family: Montserrat !important;
                font-size: 40pt !important;
                font-weight: bold !important;
            }
            .cc-desktop-shell .cracked-heart { position: relative; display: inline-block; }
            .cc-desktop-shell .cracked-heart .fa-heart { color: white; }
            .cc-desktop-shell .cracked-heart .fa-bolt {
                position: absolute; top: 5px; left: 15px; color: orange; font-size: 16px; transform: rotate(30deg);
            }
            .cc-desktop-shell .table-legend tr td { border: none !important; }
            .cc-desktop-shell .table-legend { margin-top: 70px; }
            .cc-desktop-shell .divup { margin-left: 30px; }
            .cc-desktop-shell .highcharts-data-label .labelspan { font-size: 9.5pt !important; color: #000 !important; }
            .cc-desktop-shell .description-text { font-size: 12pt; text-align: justify; }
        }

        /* ==================== MOBILE FIGMA 1:1 (FRAME 3) ==================== */
        @media (max-width: 768px) {
            body {
                margin: 0 !important;
                padding: 0 !important;
                background: #FFFFFF !important;
                overflow-x: hidden !important;
            }
            .main-footer {
                display: block !important;
                background: transparent !important;
                border: 0 !important;
                padding: 0 !important;
                margin: 0 !important;
                height: 0 !important;
                min-height: 0 !important;
                overflow: visible !important;
            }
            .main-footer .icon-grid2,
            .floating-wrapper {
                display: none !important;
            }
        }

        .cc-snap-hero {
            position: relative;
            width: 100%;
            min-height: 435px;
            background: #0F1935 url('<?php echo base_url("dist/img/figma/snapshot_sailboat_sunset.png"); ?>') center 68% / cover no-repeat;
            padding: 36px 28px 28px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            overflow: hidden;
        }
        .cc-snap-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, #0F1935 1%, rgba(102,102,102,0) 50%, rgba(255,255,255,0) 74%, #FFFFFF 100%);
            pointer-events: none;
        }
        .cc-snap-hero-inner {
            position: relative;
            z-index: 2;
        }
        .cc-snap-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 30px;
        }
        .cc-app a.cc-snap-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #FFFFFF !important;
            font-size: 17px;
            font-weight: 700;
        }
        .cc-snap-top-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .cc-snap-top-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.55);
            background: rgba(15, 25, 53, 0.38);
            color: #FFFFFF !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
        }
        .cc-snap-h1 {
            font-size: 40px;
            font-weight: 700;
            font-style: italic;
            line-height: 39px;
            color: #FFFFFF;
            margin: 0 0 12px;
            text-shadow: none;
        }
        .cc-snap-sub {
            font-size: 18px;
            font-weight: 600;
            color: #FFFFFF;
            margin: 0 0 12px;
            text-shadow: none;
        }
        .cc-snap-desc {
            font-size: 12px;
            font-weight: 500;
            line-height: 1.48;
            color: #FFFFFF;
            max-width: 265px;
            margin: 0;
            text-shadow: none;
        }
        .cc-snap-body {
            position: relative;
            z-index: 3;
            margin-top: -78px;
            padding: 0 16px 34px;
        }
        .cc-snap-inner-pad {
            padding: 0 12px;
        }
        .cc-choice-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 22px;
            border: 2px solid #BD0306;
            background: #FFFFFF;
            margin-bottom: 12px;
            text-decoration: none !important;
            color: #000000;
        }
        .cc-choice-card.is-active {
            background: #FFECEC;
        }
        .cc-choice-title {
            font-size: 15px;
            font-weight: 700;
            color: #000000;
            margin: 0 0 3px;
        }
        .cc-choice-desc {
            font-size: 12px;
            font-weight: 500;
            line-height: 1.35;
            color: #1A1A1A;
            margin: 0;
        }
        .cc-done-banner {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #F7F7F7;
            border-radius: 22px;
            padding: 18px 20px;
            margin: 18px 0 14px;
        }
        .cc-done-text {
            font-size: 12.5px;
            font-weight: 500;
            line-height: 1.4;
            color: #000000;
        }
        .cc-last-card {
            background: #F7F7F7;
            border-radius: 22px;
            padding: 16px 18px 20px;
            margin-bottom: 24px;
        }
        .cc-last-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }
        .cc-last-tag {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 24px;
            padding: 0 13px;
            border-radius: 17px;
            background: #C4090C;
            color: #FFFFFF;
            font-size: 10px;
            font-weight: 600;
        }
        .cc-last-date {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 10px;
            font-weight: 600;
            color: #000000;
        }
        .cc-last-grid {
            display: grid;
            grid-template-columns: 102px minmax(0, 1fr);
            gap: 12px;
            align-items: center;
        }
        .cc-mini-gauge-wrap {
            position: relative;
            width: 96px;
            height: 82px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            margin: 0 auto;
        }
        .cc-mini-gauge-svg {
            position: absolute;
            top: 0;
            left: 2px;
            width: 92px;
            height: 60px;
        }
        .cc-mini-gauge-val {
            font-size: 25px;
            font-weight: 800;
            color: #000000;
            line-height: 1;
            margin-top: 16px;
        }
        .cc-mini-gauge-lbl {
            font-size: 10px;
            font-weight: 600;
            color: #000000;
            text-align: center;
            line-height: 1.15;
            margin-top: 4px;
        }
        .cc-metric-rows {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }
        .cc-metric-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
        }
        .cc-metric-left {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 10px;
            font-weight: 600;
            color: #000000;
        }
        .cc-metric-left img {
            width: 18px;
            height: 18px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .cc-metric-val {
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }
        .cc-metric-val.is-red { color: #BD0306; }
        .cc-metric-val.is-green { color: #009623; }
        .cc-pill-review {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 81px;
            height: 22px;
            padding: 0 10px;
            border-radius: 22px;
            background: var(--cc-grad-yellow);
            color: #BD0306;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }
        .cc-pill-review.is-ok {
            background: #A5FFBA;
            color: #008905;
        }
        .cc-snap-cta-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            width: 100%;
        }
        .cc-snap-cta-row .cc-btn-silver,
        .cc-snap-cta-row .cc-btn-red {
            padding: 0 14px;
            gap: 8px;
            font-size: 15px;
            line-height: 18px;
            font-weight: 700;
            white-space: nowrap;
        }
        .cc-advisor-strip {
            margin-top: 16px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #F7F7F7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
    </style>
</head>
<body class="bd-review hold-transition sidebar-mini bd-gray">
<?php
$usrObj = (isset($users) && is_object($users)) ? $users : null;
$advObj = (isset($advisor) && is_object($advisor)) ? $advisor : null;
$ansObj = (isset($answer) && is_object($answer)) ? $answer : null;
$hasAnswer = ($ansObj !== null && isset($snapshot_metrics) && is_array($snapshot_metrics));
$score = $hasAnswer ? (int) $snapshot_metrics['protection_score'] : 0;
$arcLen = 120;
$arcOffset = $arcLen * (1 - ($score / 100));
$answerId = ($hasAnswer && isset($ansObj->answerID)) ? $ansObj->answerID : '';
$link_policyrvw = isset($link_policyrvw) ? $link_policyrvw : '';

$nilai_ekonomi = 0.0;
$up_jiwa_ideal = 0.0;
$nilai_sakit_kritis = 0.0;
$up = 0.0;
$up_kritis = 0.0;
if ($ansObj !== null) {
    $mDesktop = isset($snapshot_metrics) && is_array($snapshot_metrics) ? $snapshot_metrics : cc_compute_snapshot_metrics($ansObj);
    $nilai_ekonomi = (float) $mDesktop['nilai_ekonomi'];
    $up_jiwa_ideal = (float) $mDesktop['up_jiwa_ideal'];
    $nilai_sakit_kritis = (float) $mDesktop['up_kritis_ideal'];
    $up = (float) $mDesktop['pct_jiwa'];
    $up_kritis = (float) $mDesktop['pct_kritis'];
}
?>

<!-- ==================== UNIFIED DESKTOP + MOBILE FIGMA SHELL ==================== -->
<div class="wrapper cc-figma-desktop-wrapper">
    <?php require("includes/header.php"); ?>
    <?php require("includes/navigation.php"); ?>
    <div class="content-wrapper">
        <div class="cc-legacy-desktop-hidden">
            <section class="content-header">
                <?php if (!empty($referral_code)): ?>
                    <a href="#shareDialog" data-toggle="modal"><button class="btn btn-default pull-right" type="button"><span class="fa fa-share-alt"></span> &nbsp;Share</button></a>
                <?php endif; ?>
                <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">Review Polis</h1>
            </section>

            <form id="productView" method="POST" action="<?php echo base_url() ?>User">
                <section class="content">
                    <div class="row">
                        <div class="col-xs-12" style="padding: 0">
                            <?php if ($ansObj !== null): ?>
                                <section class="content" style="padding:0 !important">
                                    <div class="hero-unit" style="height: 100%;width: auto;color:#fff;margin:6px 22px;border-radius:12px;padding:40px;background-color:#fff;">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-3 text-center">
                                                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo htmlspecialchars((string)$this->session->userdata('photo'), ENT_QUOTES, 'UTF-8'); ?>" onerror="this.src=base_url + 'dist/img/default-photo.png'" style="height:116px !important;border-radius: 100%" class="user-image" alt="User Image">
                                                        <p style="margin-top: 20px">
                                                            <b style="color: black;font-size: 16px"><?php echo htmlspecialchars((string)$this->session->userdata("name"), ENT_QUOTES, 'UTF-8'); ?></b>
                                                        </p>
                                                    </div>
                                                    <div class="col-md-9" style="padding-left: 0px">
                                                        <div class="row">
                                                            <div class="col-md-5" style="font-size: 18pt;color:#000"><red><span class="fa fa-money" style="font-size: 18pt"></span></red> &nbsp; Nilai Ekonomi</div>
                                                            <div class="col-md-7" style="font-size: 18pt;color:#000"><span class="punc">:</span><strong style="font-size:16pt;"><?php echo "Rp. " . number_format($nilai_ekonomi, 2, ",", "."); ?></strong></div>
                                                        </div>
                                                        <br/>
                                                        <div class="row">
                                                            <div class="col-md-5" style="font-size: 18pt;color:#000"><red><span class="fa fa-heart" style="font-size: 18pt"></span></red> &nbsp; UP Jiwa Ideal</div>
                                                            <div class="col-md-7" style="font-size: 18pt;color:#000"><span class="punc">:</span><strong style="font-size:16pt;"><?php echo "Rp. " . number_format($up_jiwa_ideal, 2, ",", "."); ?></strong></div>
                                                        </div>
                                                        <br/>
                                                        <div class="row" style="padding-top: 10px">
                                                            <div class="col-md-5" style="font-size: 18pt;color:#000"><red><span class="fa fa-heartbeat" style="font-size: 18pt"></span></red> &nbsp; Nilai Sakit Kritis Ideal</div>
                                                            <div class="col-md-7" style="font-size: 18pt;color:#000"><span class="punc">:</span><strong style="font-size:16pt;"><?php echo "Rp. " . number_format($nilai_sakit_kritis, 2, ",", "."); ?></strong></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>

                                <section class="content" style="padding: 0 !important">
                                    <div class="hero-unit" style="width: auto;margin:10px 24px 40px;border-radius:12px;padding:40px; background-color:white;">
                                        <div class="divup" style="font-size:20px;">
                                            Total UP saat ini :
                                            <div class="row">
                                                <div class="col-md-6 col-container"><div id="container" style="width: 100%"></div></div>
                                                <div class="col-md-6">
                                                    <table class="table table-legend" width="100%">
                                                        <?php if ($up <= 25): ?>
                                                            <tr><td style="padding:15px 0"><div class="pull-left" style="border-radius:100%;background:red;padding:3px 8px;color:white"><span class="fa fa-asterisk"></span></div><div class="pull-left"> &nbsp; High Risk</div></td></tr>
                                                            <tr><td style="padding:15px 0"><div class="pull-left description-text">The policy review indicates that the coverage falls into the "High Risk" category and requires immediate strengthening.</div></td></tr>
                                                        <?php elseif ($up <= 50): ?>
                                                            <tr><td style="padding:15px 0"><div class="pull-left cracked-heart" style="border-radius:100%;background:orange;padding:3px 8px;color:white"><i class="fa fa-heart"></i><i class="fa fa-bolt"></i></div><div class="pull-left"> &nbsp; Vulnerable</div></td></tr>
                                                            <tr><td style="padding:15px 0"><div class="pull-left description-text">This classification highlights significant protection gaps that require tailored support and proactive financial guidance.</div></td></tr>
                                                        <?php elseif ($up <= 75): ?>
                                                            <tr><td style="padding:15px 0"><div class="pull-left" style="border-radius:100%;background:#FFD029;padding:3px 10px;color:white"><span class="fa fa-shield"></span></div><div class="pull-left"> &nbsp; Fully Protected</div></td></tr>
                                                            <tr><td style="padding:15px 0"><div class="pull-left description-text">You have solid safeguards in place, ensuring strong financial stability and resilience against potential adverse events.</div></td></tr>
                                                        <?php else: ?>
                                                            <tr><td style="padding:15px 0"><div class="pull-left" style="border-radius:100%;background:green;padding:3px 4px;color:white"><span class="fa fa-handshake-o"></span></div><div class="pull-left"> &nbsp; Smart Investor</div></td></tr>
                                                            <tr><td style="padding:15px 0"><div class="pull-left description-text">You demonstrate strong financial protection and strategic readiness across key life and family risks.</div></td></tr>
                                                        <?php endif; ?>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>

                                <section class="content" style="padding: 0 !important">
                                    <div class="hero-unit" style="width: auto;margin:10px 24px 40px;border-radius:12px;padding:40px; background-color:white;">
                                        <div class="divup" style="font-size:20px;">
                                            Total UP Kritis saat ini :
                                            <div class="row">
                                                <div class="col-md-6 col-container"><div id="container2"></div></div>
                                                <div class="col-md-6">
                                                    <table class="table table-legend" width="100%">
                                                        <?php if ($up_kritis <= 25): ?>
                                                            <tr><td style="padding:15px 0"><div class="pull-left" style="border-radius:100%;background:red;padding:3px 8px;color:white"><span class="fa fa-asterisk"></span></div><div class="pull-left"> &nbsp; High Risk</div></td></tr>
                                                        <?php elseif ($up_kritis <= 50): ?>
                                                            <tr><td style="padding:15px 0"><div class="pull-left cracked-heart" style="border-radius:100%;background:orange;padding:3px 8px;color:white"><i class="fa fa-heart"></i><i class="fa fa-bolt"></i></div><div class="pull-left"> &nbsp; Vulnerable</div></td></tr>
                                                        <?php elseif ($up_kritis <= 75): ?>
                                                            <tr><td style="padding:15px 0"><div class="pull-left" style="border-radius:100%;background:#FFD029;padding:3px 10px;color:white"><span class="fa fa-shield"></span></div><div class="pull-left"> &nbsp; Fully Protected</div></td></tr>
                                                        <?php else: ?>
                                                            <tr><td style="padding:15px 0"><div class="pull-left" style="border-radius:100%;background:green;padding:3px 4px;color:white"><span class="fa fa-handshake-o"></span></div><div class="pull-left"> &nbsp; Smart Investor</div></td></tr>
                                                        <?php endif; ?>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>

                                <section class="content" style="padding: 0 !important">
                                    <div class="hero-unit" style="width: auto;margin:0px 24px;border-radius:12px;padding:40px 28px; background-color:white">
                                        <div class="col-lg-12" style="font-size: 20px">
                                            <div class="divup">
                                                Karena Alokasi Budget Anda
                                                <div id="chart_4"></div>
                                                <center>
                                                    <p class="highcharts-description">Dengan mempertimbangkan prioritas anda saat ini,</p>
                                                    <p class="highcharts-description" style="font-size: 22px"><b>Pastikan anda meneliti produk yang dipilih.</b></p>
                                                </center>
                                            </div>
                                        </div>
                                        <div class="clear"></div>
                                    </div>
                                </section>
                            <?php endif; ?>

                            <section class="content">
                                <?php if ($usrObj && !empty($usrObj->advisorID) && $advObj !== null): ?>
                                    <div class="col-md-12" style="margin-top: 30px">
                                        <div class="col-md-4 startblock">
                                            <p style="font-family: Montserrat;font-size: 15px;width:100%; text-align: center; font-weight: 700;"><img src="<?php echo base_url() ?>dist/img/icon_ask_advisor.png" alt="" /> &nbsp;Ask Advisor</p>
                                            <div class="col-md-12" style="padding-left: 0;padding-right: 0">
                                                <div style="border-radius: 15px;border: thin solid #000; padding:6px 15px;width: 100%">
                                                    <div class="col-md-9 ask-div" data-id="<?php echo (int)$usrObj->advisorID; ?>" style="margin:0; padding: 0; cursor: pointer;">
                                                        <div class="col-md-4 profile">
                                                            <img src="<?php echo base_url() ?>uploads/profile/<?php echo htmlspecialchars((string)$advObj->Photo, ENT_QUOTES, 'UTF-8'); ?>" onerror="this.src=base_url + 'dist/img/default-photo.png'" width="46px" height="46px" style="border-radius: 100%" alt="" />
                                                        </div>
                                                        <div class="col-md-5" style="vertical-align: middle; padding: 10px 0px;">
                                                            <p style="font-family: Montserrat;font-size: 14px;font-weight: 700;margin:0"><span class="value1"><?php echo htmlspecialchars((string)$advObj->employee_name, ENT_QUOTES, 'UTF-8'); ?></span></p>
                                                            <p style="font-family: Montserrat;font-size: 11px;font-weight: 400;margin:0"><?php echo htmlspecialchars((string)$advObj->Position, ENT_QUOTES, 'UTF-8'); ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3" style="padding: 10px 0px; text-align: right;">
                                                        <a href="https://api.whatsapp.com/send?phone=<?php echo urlencode((string)$advObj->Phone); ?>&text=Hello%20<?php echo rawurlencode((string)$advObj->employee_name); ?>"><img src="<?php echo base_url() ?>dist/img/icon_wa.png" width="24px" height="24px" alt="WhatsApp" /></a>
                                                        &nbsp;&nbsp;&nbsp;
                                                        <a href="mailto:<?php echo htmlspecialchars((string)$advObj->Email, ENT_QUOTES, 'UTF-8'); ?>"><img src="<?php echo base_url() ?>dist/img/logos_google-gmail.png" height="18px" alt="Email" /></a>
                                                    </div>
                                                    <div class="clear"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4" style="padding:18px 30px 36px 30px;background: #fff;">
                                            <p style="font-family: Montserrat;font-size: 15px;width:100%; text-align: center;font-weight: 700;"><img src="<?php echo base_url() ?>dist/img/icon_review_sendiri.png" alt="" /> &nbsp;Review Sendiri</p>
                                            <br />
                                            <center>
                                                <a href="<?php echo base_url() ?>Polis/revsendiri"><button type="button" class="btn-start">Start</button></a>
                                            </center>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="col-md-12" style="margin-top: 30px">
                                        <div class="col-md-4 startblock">
                                            <p style="font-family: Montserrat;font-size: 15px;width:100%; text-align: center; font-weight: 700;"><img src="<?php echo base_url() ?>dist/img/icon_ask_advisor.png" alt="" /> &nbsp;Ask Advisor</p>
                                            <br />
                                            <center><button type="button" id="btAskAdvisor" class="btn-start">Start</button></center>
                                        </div>
                                        <div class="col-md-4" style="padding:18px 30px 36px 30px;background: #fff;">
                                            <p style="font-family: Montserrat;font-size: 15px;width:100%; text-align: center;font-weight: 700;"><img src="<?php echo base_url() ?>dist/img/icon_review_sendiri.png" alt="" /> &nbsp;Review Sendiri</p>
                                            <br />
                                            <center><a href="<?php echo base_url() ?>Polis/revsendiri"><button type="button" class="btn-start">Start</button></a></center>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </section>
                        </div>
                    </div>
                </section>
            </form>
        </div>

<!-- ==================== FIGMA SHELL (FRAME 3 — Mobile 1:1 & Desktop Responsive) ==================== -->
<main class="cc-app cc-mobile-shell">
    <section class="cc-snap-hero">
        <div class="cc-snap-hero-inner">
            <div class="cc-snap-topbar">
                <a href="<?php echo base_url('home'); ?>" class="cc-snap-brand" aria-label="Connect Collaborate">
                    <svg width="32" height="28" viewBox="0 0 36 32" fill="none" aria-hidden="true">
                        <path d="M16 4C9.4 4 4 9.4 4 16s5.4 12 12 12c4.4 0 8.3-2.4 10.4-6h-5.3c-1.3 1.4-3.1 2.2-5.1 2.2-4.5 0-8.2-3.7-8.2-8.2S11.5 7.8 16 7.8c2 0 3.8.8 5.1 2.2h5.3C24.3 6.4 20.4 4 16 4z" fill="#FFFFFF"/>
                        <circle cx="16" cy="16" r="3.6" fill="#FFFFFF"/>
                        <path d="M24 11.5c2.2 1.2 3.7 2.8 3.7 4.5s-1.5 3.3-3.7 4.5" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round"/>
                        <path d="M27.8 8.8c2.8 1.8 4.6 4.3 4.6 7.2s-1.8 5.4-4.6 7.2" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round"/>
                    </svg>
                    <span>Connect Collaborate</span>
                </a>
                <div class="cc-snap-top-actions">
                    <?php if (!empty($referral_code)): ?>
                        <a href="#shareDialog" data-toggle="modal" class="cc-snap-top-btn" aria-label="Bagikan Hasil">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"/></svg>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <h1 class="cc-snap-h1">Financial<br>Snapshot</h1>
            <p class="cc-snap-sub">Protection Health Check</p>
            <p class="cc-snap-desc">Cek kondisi perlindungan finansial Anda. pastikan siap untuk diri Anda dan keluarga.</p>
        </div>
    </section>

    <section class="cc-snap-body">
        <div class="cc-snap-inner-pad">
            <a href="<?php echo base_url('Polis/revsendiri'); ?>" class="cc-choice-card is-active" id="btnSnapshotSelf">
                <span class="cc-circle-red">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="#FFFFFF" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4.5 19.5c0-3.6 3.4-5.8 7.5-5.8s7.5 2.2 7.5 5.8V21h-15v-1.5z"/>
                    </svg>
                </span>
                <div>
                    <div class="cc-choice-title">Untuk Diri Sendiri</div>
                    <p class="cc-choice-desc">Cek &amp; review kondisi perlindungan finansial Anda.</p>
                </div>
            </a>

            <a href="<?php echo base_url('Polis/revsendiri?mode=other'); ?>" class="cc-choice-card" id="btnSnapshotOther">
                <span class="cc-circle-gray">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="#FFFFFF" aria-hidden="true">
                        <circle cx="9.5" cy="8.5" r="3.4"/>
                        <path d="M3.5 19c0-3 2.7-4.8 6-4.8s6 1.8 6 4.8v1.2h-12V19z"/>
                        <circle cx="16.5" cy="9.5" r="2.6"/>
                        <path d="M15.4 14.3c2.4.4 4.6 1.8 4.6 4.4V20h-4v-1.3c0-1.6-.6-3-1.6-4.1.3-.2.7-.3 1-.3z"/>
                    </svg>
                </span>
                <div>
                    <div class="cc-choice-title">Untuk Orang Lain</div>
                    <p class="cc-choice-desc">Bantu keluarga, pasangan, atau klien Anda mengecek kebutuhannya.</p>
                </div>
            </a>

            <?php if ($hasAnswer): ?>
                <div class="cc-done-banner">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" style="flex-shrink:0" aria-hidden="true">
                        <circle cx="16" cy="16" r="15" fill="#0D914B"/>
                        <path d="M10 16.4l4.1 4.1L22.5 12" stroke="#FFFFFF" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <div class="cc-done-text">Anda sudah pernah melakukan<br>Financial Snapshot</div>
                </div>

                <div class="cc-last-card">
                    <div class="cc-last-head">
                        <span class="cc-last-tag">Hasil Terakhir</span>
                        <span class="cc-last-date">
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                                <rect x="3" y="6" width="2" height="2" rx=".4"/>
                                <rect x="7" y="6" width="2" height="2" rx=".4"/>
                                <rect x="11" y="6" width="2" height="2" rx=".4"/>
                            </svg>
                            <span><?php echo htmlspecialchars($snapshot_metrics['last_update_label'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </span>
                    </div>

                    <div class="cc-last-grid">
                        <div class="cc-mini-gauge-wrap">
                            <svg class="cc-mini-gauge-svg" viewBox="0 0 96 60" aria-hidden="true">
                                <defs>
                                    <linearGradient id="ccMiniGaugeGrad" x1="100%" y1="0%" x2="0%" y2="0%">
                                        <stop offset="3.22%" stop-color="#E22528"/>
                                        <stop offset="61.69%" stop-color="#BD0306"/>
                                    </linearGradient>
                                </defs>
                                <path d="M10 52 A38 38 0 0 1 86 52" fill="none" stroke="#E1E1E1" stroke-width="10" stroke-linecap="round"/>
                                <path d="M10 52 A38 38 0 0 1 86 52" fill="none" stroke="url(#ccMiniGaugeGrad)" stroke-width="10" stroke-linecap="round"
                                      stroke-dasharray="<?php echo $arcLen; ?>"
                                      stroke-dashoffset="<?php echo round($arcOffset, 1); ?>"/>
                            </svg>
                            <div class="cc-mini-gauge-val"><?php echo $score; ?>%</div>
                            <div class="cc-mini-gauge-lbl">Protection<br>Health Score</div>
                        </div>

                        <div class="cc-metric-rows">
                            <div class="cc-metric-row">
                                <span class="cc-metric-left">
                                    <img src="<?php echo base_url('dist/img/figma/icon_red_shield.png'); ?>" alt="">
                                    <span>Jiwa</span>
                                </span>
                                <span class="cc-metric-val <?php echo $snapshot_metrics['pct_jiwa'] >= 100 ? 'is-green' : 'is-red'; ?>">
                                    <?php echo cc_format_pct($snapshot_metrics['pct_jiwa']); ?>
                                </span>
                            </div>

                            <div class="cc-metric-row">
                                <span class="cc-metric-left">
                                    <img src="<?php echo base_url('dist/img/figma/icon_red_heart_pulse.png'); ?>" alt="">
                                    <span>Sakit Kritis</span>
                                </span>
                                <span class="cc-metric-val <?php echo $snapshot_metrics['pct_kritis'] >= 100 ? 'is-green' : 'is-red'; ?>">
                                    <?php echo cc_format_pct($snapshot_metrics['pct_kritis']); ?>
                                </span>
                            </div>

                            <div class="cc-metric-row">
                                <span class="cc-metric-left">
                                    <img src="<?php echo base_url('dist/img/figma/icon_red_medkit.png'); ?>" alt="">
                                    <span>Kesehatan</span>
                                </span>
                                <span class="cc-pill-review <?php echo $snapshot_metrics['health_ok'] ? 'is-ok' : ''; ?>">
                                    <?php echo htmlspecialchars($snapshot_metrics['health_label'], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </div>

                            <div class="cc-metric-row">
                                <span class="cc-metric-left">
                                    <img src="<?php echo base_url('dist/img/figma/icon_red_coins.png'); ?>" alt="">
                                    <span>Dana Darurat</span>
                                </span>
                                <span class="cc-metric-val <?php echo $snapshot_metrics['emergency_months'] >= 6 ? 'is-green' : 'is-red'; ?>">
                                    <?php echo (int) $snapshot_metrics['emergency_months']; ?> Bulan
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($hasAnswer): ?>
            <div class="cc-snap-cta-row">
                <a href="<?php echo base_url('Polis/revsendiri?step=4'); ?>" class="cc-btn-silver">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12a9 9 0 0 0-15.5-6.3L3 8m0-5v5h5"/>
                        <path d="M3 12a9 9 0 0 0 15.5 6.3L21 16m0 5v-5h-5"/>
                    </svg>
                    <span>Update Nilai</span>
                </a>
                <a href="<?php echo base_url('Polis/result?id=' . urlencode($answerId)); ?>" class="cc-btn-red">
                    <span>Lihat Hasil</span>
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14m-6-6l6 6-6 6"/>
                    </svg>
                </a>
            </div>
        <?php else: ?>
            <div class="cc-snap-inner-pad" style="margin-top:24px;">
                <a href="<?php echo base_url('Polis/revsendiri'); ?>" class="cc-btn-red cc-btn-block">
                    <span>Mulai Sekarang</span>
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14m-6-6l6 6-6 6"/>
                    </svg>
                </a>
            </div>
        <?php endif; ?>

        <!-- Legacy Ask Advisor / Bind Advisor parity strip (WhatsApp / Email / Bind Modal) -->
        <div class="cc-snap-inner-pad">
            <div class="cc-advisor-strip">
                <?php if ($usrObj && !empty($usrObj->advisorID) && $advObj !== null): ?>
                    <div style="min-width:0;">
                        <div style="font-size:11px;font-weight:700;color:#000;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Advisor: <?php echo htmlspecialchars((string)$advObj->employee_name, ENT_QUOTES, 'UTF-8'); ?></div>
                        <div style="font-size:10px;color:#646464;"><?php echo htmlspecialchars((string)$advObj->Position, ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;flex-shrink:0;">
                        <?php if (!empty($advObj->Phone)): ?>
                            <a href="https://api.whatsapp.com/send?phone=<?php echo urlencode((string)$advObj->Phone); ?>&text=Hello%20<?php echo rawurlencode((string)$advObj->employee_name); ?>" aria-label="WhatsApp Advisor"><img src="<?php echo base_url('dist/img/icon_wa.png'); ?>" width="24" height="24" alt="WhatsApp"></a>
                        <?php endif; ?>
                        <?php if (!empty($advObj->Email)): ?>
                            <a href="mailto:<?php echo htmlspecialchars((string)$advObj->Email, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Email Advisor"><img src="<?php echo base_url('dist/img/logos_google-gmail.png'); ?>" height="18" alt="Email"></a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div style="font-size:11px;font-weight:600;color:#000;">Butuh konsultasi polis dengan Advisor?</div>
                    <button type="button" onclick="if(window.jQuery){jQuery('#advisorDialog').modal('show');}" style="border:0;border-radius:16px;padding:6px 12px;background:var(--cc-grad-cta);color:#fff;font-size:11px;font-weight:700;cursor:pointer;white-space:nowrap;">Ask Advisor</button>
                <?php endif; ?>
            </div>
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
<?php if ($ansObj !== null): ?>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/highcharts-more.js"></script>
<script src="https://code.highcharts.com/modules/variable-pie.js"></script>
<script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
<script>
(function() {
    if (window.innerWidth < 769 || typeof Highcharts === 'undefined') return;
    function fmtDesktopNum(v) {
        return 'Rp ' + Number(v || 0).toLocaleString('id-ID');
    }
    Highcharts.chart('chart_4', {
        chart: { type: 'variablepie' },
        title: { text: '', align: 'left' },
        tooltip: {
            headerFormat: '',
            pointFormat: '<span style="color:{point.color}">\u25CF</span> <b>{point.icon} {point.name}:</b> {point.formattedY}<br/>',
            style: { fontSize: '14px' },
            useHTML: true
        },
        plotOptions: {
            variablepie: {
                dataLabels: { enabled: true, format: '<span class="labelspan">{point.icon} {point.name}</span>', useHTML: true }
            }
        },
        series: [{
            minPointSize: 10, innerSize: '20%', zMin: 0, name: 'biaya', borderRadius: 5,
            data: [
                { name: 'Biaya Hidup', y: <?php echo (float)$ansObj->biaya_hidup; ?>, z: <?php echo (float)$ansObj->biaya_hidup; ?>, icon: '<i class="fa fa-money"></i>', formattedY: fmtDesktopNum(<?php echo (float)$ansObj->biaya_hidup; ?>) },
                { name: 'Cicilan Rumah', y: <?php echo (float)$ansObj->cicilan_rumah; ?>, z: <?php echo (float)$ansObj->cicilan_rumah; ?>, icon: '<i class="fa fa-home"></i>', formattedY: fmtDesktopNum(<?php echo (float)$ansObj->cicilan_rumah; ?>) },
                { name: 'Cicilan Mobil', y: <?php echo (float)$ansObj->cicilan_mobil; ?>, z: <?php echo (float)$ansObj->cicilan_mobil; ?>, icon: '<i class="fa fa-car"></i>', formattedY: fmtDesktopNum(<?php echo (float)$ansObj->cicilan_mobil; ?>) },
                { name: 'Cicilan Gadget', y: <?php echo (float)$ansObj->cicilan_gadget; ?>, z: <?php echo (float)$ansObj->cicilan_gadget; ?>, icon: '<i class="fa fa-mobile"></i>', formattedY: fmtDesktopNum(<?php echo (float)$ansObj->cicilan_gadget; ?>) },
                { name: 'Cicilan Lainnya', y: <?php echo (float)$ansObj->cicilan_lainnya; ?>, z: <?php echo (float)$ansObj->cicilan_lainnya; ?>, icon: '<i class="fa fa-credit-card"></i>', formattedY: fmtDesktopNum(<?php echo (float)$ansObj->cicilan_lainnya; ?>) },
                { name: 'Biaya Anak', y: <?php echo (float)$ansObj->biaya_anak; ?>, z: <?php echo (float)$ansObj->biaya_anak; ?>, icon: '<i class="fa fa-child"></i>', formattedY: fmtDesktopNum(<?php echo (float)$ansObj->biaya_anak; ?>) },
                { name: 'Biaya Orang Tua', y: <?php echo (float)$ansObj->biaya_ortu; ?>, z: <?php echo (float)$ansObj->biaya_ortu; ?>, icon: '<i class="fa fa-heart"></i>', formattedY: fmtDesktopNum(<?php echo (float)$ansObj->biaya_ortu; ?>) },
                { name: 'Biaya Lainnya', y: <?php echo (float)$ansObj->biaya_lainnya; ?>, z: <?php echo (float)$ansObj->biaya_lainnya; ?>, icon: '<i class="fa fa-money"></i>', formattedY: fmtDesktopNum(<?php echo (float)$ansObj->biaya_lainnya; ?>) }
            ]
        }]
    });

    const gaugeOptions = {
        chart: { type: 'solidgauge' },
        title: null,
        pane: {
            center: ['50%', '85%'], size: '140%', startAngle: -90, endAngle: 90,
            background: { backgroundColor: '#fafafa', borderRadius: 5, innerRadius: '60%', outerRadius: '100%', shape: 'arc' }
        },
        exporting: { enabled: false },
        tooltip: { enabled: false },
        yAxis: {
            stops: [[0.0, '#DF5353'], [0.25, '#FFA500'], [0.50, '#DDDF0D'], [0.75, '#55BF3B']],
            lineWidth: 0, tickWidth: 0, minorTickInterval: null, tickAmount: 0, labels: { enabled: false }
        },
        plotOptions: { solidgauge: { borderRadius: 3, dataLabels: { y: 5, borderWidth: 0, useHTML: true } } }
    };

    Highcharts.chart('container', Highcharts.merge(gaugeOptions, {
        yAxis: { min: 0, max: 100 },
        series: [{ name: 'UP Jiwa', data: [<?php echo json_encode((float) round((float)$up, 2)); ?>], dataLabels: { format: '<div style="text-align:center"><span style="font-size:25px">{y:.1f}%</span></div>' } }]
    }));
    Highcharts.chart('container2', Highcharts.merge(gaugeOptions, {
        yAxis: { min: 0, max: 100 },
        series: [{ name: 'UP Sakit Kritis', data: [<?php echo json_encode((float) round((float)$up_kritis, 2)); ?>], dataLabels: { format: '<div style="text-align:center"><span style="font-size:25px">{y:.1f}%</span></div>' } }]
    }));
})();
</script>
<?php endif; ?>
</body>
</html>
