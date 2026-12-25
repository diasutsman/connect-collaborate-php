<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Financial Health Index</title>
    <?php include "includes/include_js_css.php"; ?>
    <?php include "includes/cc_figma_head.php"; ?>
    <style>
        /* ==================== DESKTOP ADMINLTE (>=769px) — PROD PARITY ==================== */
        @media (min-width: 769px) {
            body { background: #ecf0f5 !important; }
            .cc-desktop-shell table { border-collapse: collapse; }
            .cc-desktop-shell td { padding-top: .5em; padding-bottom: .5em; }
            .cc-desktop-shell .content { padding: 10px !important; }
            .cc-desktop-shell .top-text {
                font-family: Montserrat, sans-serif;
                font-size: 20px;
                font-weight: 700;
                line-height: 18.29px;
                color: #C40000;
            }
            .cc-desktop-shell .top-text2 {
                font-family: Montserrat, sans-serif;
                font-size: 20px;
                font-weight: 700;
                line-height: 18.29px;
                color: #C40000;
                margin-left: 60px;
            }
            .cc-desktop-shell .mobile { display: none; }
        }

        /* ==================== MOBILE FIGMA 1:1 (2I..2M) ==================== */
        @media (max-width: 768px) {
            body { margin: 0 !important; padding: 0 !important; background: #FFFFFF !important; overflow-x: hidden !important; }
            .main-footer { display: block !important; background: transparent !important; border: 0 !important; padding: 0 !important; margin: 0 !important; height: 0 !important; min-height: 0 !important; overflow: visible !important; }
            .main-footer .icon-grid2, .floating-wrapper { display: none !important; }
        }

        .cc-fhc-res-top { position: relative; }
        .cc-fhc-res-share {
            position: absolute;
            right: 16px;
            top: 16px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid #E2E2E2;
            background: #FFFFFF;
            color: #BD0306 !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 5;
        }
        .cc-fhc-res-sec {
            padding: 16px 16px 32px;
            border-bottom: 1px solid #F0F0F0;
        }
        .cc-fhc-res-h1 {
            text-align: center;
            font-size: 30px;
            font-weight: 800;
            line-height: 1.14;
            color: #000000;
            margin: 10px 0 20px;
        }
        .cc-big-ring {
            position: relative;
            width: 187px;
            height: 187px;
            margin: 0 auto 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .cc-big-ring svg {
            position: absolute;
            inset: 0;
            width: 187px;
            height: 187px;
            transform: rotate(-55deg);
        }
        .cc-big-ring-num { font-size: 64px; font-weight: 800; line-height: 1; color: #000000; }
        .cc-big-ring-den { font-size: 20px; font-weight: 600; color: #000000; margin-top: 2px; }
        .cc-status-yellow {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 187px;
            height: 38px;
            margin: 0 auto 18px;
            border-radius: 22px;
            background: var(--cc-grad-yellow);
            color: #000000;
            font-size: 20px;
            font-weight: 700;
        }
        .cc-status-yellow.cc-badge-green { background: #A5FFBA; color: #008905; }
        .cc-status-yellow.cc-badge-red { background: #FFD6D6; color: #BD0306; }
        .cc-fhc-res-desc {
            text-align: center;
            font-size: 14.5px;
            font-weight: 500;
            line-height: 1.48;
            color: #000000;
            max-width: 318px;
            margin: 0 auto 24px;
        }

        /* 2I: 6 mini pillar tiles — exact Figma sharp corners, no shadow, 25px 600 */
        .cc-pillar-mini-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 5px;
            margin-bottom: 26px;
        }
        .cc-pillar-mini {
            background: linear-gradient(180deg, #FFFFFF 0%, #E2EEFF 100%);
            border-radius: 0;
            box-shadow: none;
            padding: 8px 3px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .cc-pillar-mini-lbl {
            font-size: 8px;
            font-weight: 600;
            color: #000000;
            margin: 6px 0 4px;
            line-height: 1.15;
            min-height: 18px;
            display: flex;
            align-items: center;
        }
        .cc-pillar-mini-val {
            font-size: 25px;
            font-weight: 600;
            color: #000000;
            line-height: 1;
        }
        .cc-2i-cta {
            display: flex;
            max-width: 303px;
            width: 100%;
            margin: 0 auto;
            justify-content: space-between;
            padding: 0 22px;
        }

        /* 2J: Detail Analisis progress cards — NO shadow, two-tone amber/black score, right chevron */
        .cc-detail-stack { display: flex; flex-direction: column; gap: 12px; }
        .cc-detail-bar-card {
            background: linear-gradient(180deg, #FFFFFF 0%, #E2EEFF 100%);
            border-radius: 22px;
            padding: 14px 18px 16px;
            box-shadow: none;
        }
        .cc-detail-bar-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }
        .cc-detail-bar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            font-weight: 700;
            color: #000000;
            min-width: 0;
        }
        .cc-detail-bar-right {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .cc-detail-bar-score {
            line-height: 1;
            white-space: nowrap;
        }
        .cc-detail-bar-score-num {
            color: #EDA200;
            font-size: 25px;
            font-weight: 600;
        }
        .cc-detail-bar-score-den {
            color: #000000;
            font-size: 20px;
            font-weight: 600;
        }
        .cc-detail-track {
            width: 100%;
            max-width: 293px;
            height: 11px;
            border-radius: 19px;
            background: #D9D9D9;
            overflow: hidden;
        }
        .cc-detail-fill { height: 100%; border-radius: 19px; }
        .cc-detail-fill.is-green { background: #0D914B; }
        .cc-detail-fill.is-amber { background: #EDA200; }

        /* 2K: Financial Blind Spots — subtitle, unboxed 60-66px red outline icons, r=15px, 20px/15px */
        .cc-blind-sub {
            text-align: center;
            font-size: 15px;
            font-weight: 700;
            line-height: 24px;
            color: #000000;
            max-width: 330px;
            margin: -8px auto 20px;
        }
        .cc-blind-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px 18px;
            border-radius: 15px;
            background: linear-gradient(180deg, #FFFFFF 0%, #EEF8FF 100%);
            box-shadow: var(--cc-shadow-card);
            margin-bottom: 14px;
        }
        .cc-blind-icon {
            width: 64px;
            min-width: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cc-blind-title { font-size: 20px; font-weight: 700; line-height: 24px; color: #000000; margin: 0 0 4px; }
        .cc-blind-desc { font-size: 15px; font-weight: 500; line-height: 24px; color: #000000; margin: 0; }

        /* 2L: Financial Blueprint Pyramid */
        .cc-blueprint-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 14px 0 16px;
        }
        .cc-blueprint-svg {
            width: 100%;
            max-width: 360px;
            height: auto;
            display: block;
        }
        .cc-blueprint-ideal-note {
            font-size: 11px;
            font-weight: 600;
            color: #555555;
            text-align: center;
            margin: 8px 0 12px;
        }
        .cc-blueprint-actual-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            width: 100%;
            margin-bottom: 18px;
        }
        .cc-blueprint-actual-pill {
            background: #F5F5F5;
            border-radius: 12px;
            padding: 8px 6px;
            text-align: center;
        }
        .cc-blueprint-actual-lbl { font-size: 10px; font-weight: 600; color: #444444; margin-bottom: 2px; }
        .cc-blueprint-actual-val { font-size: 15px; font-weight: 800; color: #BD0306; }

        /* 2M: Next Steps */
        .cc-next-sub {
            text-align: center;
            font-size: 15px;
            font-weight: 700;
            line-height: 24px;
            color: #000000;
            margin: 0 0 20px;
        }
        .cc-next-list { display: flex; flex-direction: column; gap: 16px; margin: 0 0 28px; }
        .cc-next-item { display: flex; align-items: flex-start; gap: 14px; }
        .cc-next-check {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #BD0306;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cc-next-text { font-size: 15px; font-weight: 500; line-height: 24px; color: #000000; padding-top: 2px; }

        .cc-fhc-empty-box {
            background: #FFECEC;
            border-radius: 18px;
            padding: 18px;
            text-align: center;
            margin: 0 0 22px;
        }

        @media print {
            .cc-bottom-nav-wrap, .no-print, .cc-fhc-res-share { display: none !important; }
            .cc-app { max-width: 100% !important; box-shadow: none !important; padding-bottom: 0 !important; }
        }
    </style>
</head>
<body class="bd-finansial hold-transition sidebar-mini bd-gray">
<?php
$hasRow = isset($checkfins) && is_object($checkfins);
$usrObj = isset($users) && is_object($users) ? $users : null;
$advObj = isset($advisor) && is_object($advisor) ? $advisor : null;
$m = isset($fhc_metrics) && is_array($fhc_metrics) ? $fhc_metrics : cc_compute_health_check_metrics($hasRow ? $checkfins : null);
$hasData = !empty($m['has_data']);
$score = (int) $m['overall_score'];
$r = 78;
$circ = 2 * pi() * $r;
$dashOffset = $circ * (1 - ($score / 100));

// Map pillar scores for blueprint actual callout
$pillarMap = array();
foreach ($m['pillars'] as $pItem) {
    $pillarMap[$pItem['key']] = (int) $pItem['score'];
}
$invScore = isset($pillarMap['investasi']) ? $pillarMap['investasi'] : 0;
$savScore = (int) round(((isset($pillarMap['dana_darurat']) ? $pillarMap['dana_darurat'] : 0) + (isset($pillarMap['tujuan']) ? $pillarMap['tujuan'] : 0)) / 2);
$protScore = isset($pillarMap['proteksi']) ? $pillarMap['proteksi'] : 0;

// Role-aware consultation CTA
$pos = (string) $this->session->userdata('position');
$isAdvisorRole = ($pos === POSITION_ADVISOR || $pos === POSITION_ADMIN);
$advPhoneClean = '';
if ($advObj && !empty($advObj->Phone)) {
    $advPhoneClean = preg_replace('/[^0-9]/', '', (string) $advObj->Phone);
    if (strpos($advPhoneClean, '0') === 0) {
        $advPhoneClean = '62' . substr($advPhoneClean, 1);
    }
}
$waMsg = rawurlencode('Halo, saya baru saja menyelesaikan Financial Health Check dengan skor ' . $score . '/100 (' . $m['status'] . '). Mohon bantu konsultasi perencanaan keuangan saya.');

if (!function_exists('cc_fhc_pillar_svg')) {
    function cc_fhc_pillar_svg($icon) {
        switch ($icon) {
            case 'coins':
                return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2"><ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6"/><path d="M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/></svg>';
            case 'briefcase':
                return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>';
            case 'wallet':
                return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M15 10h6v4h-6a2 2 0 0 1 0-4z"/></svg>';
            case 'shield':
                return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2"><path d="M12 2l8 4v6c0 5-3.4 9.2-8 10-4.6-.8-8-5-8-10V6l8-4z"/><path d="M9 12l2 2 4-4"/></svg>';
            case 'growth':
                return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2"><path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/></svg>';
            default:
                return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="2" fill="#FFFFFF"/></svg>';
        }
    }
}

if (!function_exists('cc_fhc_blind_icon_html')) {
    function cc_fhc_blind_icon_html($icon) {
        switch ($icon) {
            case 'shield':
                return '<img src="' . base_url('dist/img/figma/icon_red_shield.png') . '" width="60" height="66" style="object-fit:contain;display:block;" alt="">';
            case 'briefcase':
                return '<svg width="62" height="62" viewBox="0 0 64 64" fill="none" stroke="#D50200" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8" y="18" width="48" height="36" rx="5"/><path d="M22 18v-5a4 4 0 0 1 4-4h12a4 4 0 0 1 4 4v5"/><path d="M8 33h48"/><path d="M28 33v6h8v-6"/></svg>';
            case 'growth':
                return '<svg width="64" height="64" viewBox="0 0 64 64" fill="none" stroke="#D50200" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 52h44"/><path d="M14 44l12-12 10 8 16-18"/><path d="M40 22h12v12"/><path d="M26 24V10h12l-3 4 3 4H26"/></svg>';
            case 'coins':
                return '<svg width="62" height="62" viewBox="0 0 64 64" fill="none" stroke="#D50200" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="26" cy="18" rx="14" ry="6"/><path d="M12 18v12c0 3.3 6.3 6 14 6s14-2.7 14-6V18"/><path d="M12 30v12c0 3.3 6.3 6 14 6 4 0 7.5-.7 10-1.9"/><ellipse cx="42" cy="34" rx="12" ry="5"/><path d="M30 34v10c0 2.8 5.4 5 12 5s12-2.2 12-5V34"/></svg>';
            case 'wallet':
                return '<svg width="62" height="62" viewBox="0 0 64 64" fill="none" stroke="#D50200" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8" y="14" width="48" height="36" rx="6"/><path d="M40 27h16v10H40a5 5 0 0 1 0-10z"/><circle cx="42" cy="32" r="2" fill="#D50200"/></svg>';
            default:
                return '<svg width="62" height="62" viewBox="0 0 64 64" fill="none" stroke="#D50200" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="32" cy="32" r="22"/><circle cx="32" cy="32" r="13"/><circle cx="32" cy="32" r="4" fill="#D50200"/></svg>';
        }
    }
}

// Safe legacy desktop getters
$cfFoto     = $hasRow ? (string) ($checkfins->foto_kontak ?? '') : '';
$cfNama     = $hasRow ? (string) ($checkfins->nama_kontak ?? '') : '';
$cfDob      = $hasRow ? (string) ($checkfins->dob_kontak ?? '') : '';
$cfGender   = $hasRow ? (string) ($checkfins->gender_kontak ?? '') : '';
$cfTang1    = $hasRow ? (float) ($checkfins->tanggungan ?? 0) : 0;
$cfTang2    = $hasRow ? (float) ($checkfins->tanggungan2 ?? 0) : 0;
$cfGoals    = $hasRow ? (string) ($checkfins->goals ?? '') : '';
$cfGoalsL   = $hasRow ? (string) ($checkfins->goals_lainnya ?? '') : '';
$cfSaving   = $hasRow ? (string) ($checkfins->saving ?? '') : '';
$cfDana     = $hasRow ? (string) ($checkfins->dana ?? '') : '';
$cfPensiun  = $hasRow ? (string) ($checkfins->pensiun ?? '') : '';
$cfSpending = $hasRow ? (string) ($checkfins->spending ?? '') : '';
$cfAmount   = $hasRow ? (string) ($checkfins->amount ?? '') : '';
$cfBudget   = $hasRow ? (string) ($checkfins->budget ?? '') : '';
$cfProteksi = $hasRow ? (string) ($checkfins->proteksi ?? '') : '';
$cfInvest   = $hasRow ? (string) ($checkfins->investasi ?? '') : '';
$cfRencana  = $hasRow ? (string) ($checkfins->rencana ?? '') : '';
$cfFund     = $hasRow ? (string) ($checkfins->fund ?? '') : '';
$usrSex     = ($usrObj && isset($usrObj->Sex)) ? (string) $usrObj->Sex : '';

$ageYears = 0;
$dobLabelDesktop = '-';
if ($cfDob !== '' && strtotime($cfDob)) {
    $ts1 = strtotime(date("Y-m-d", strtotime($cfDob)));
    $ts2 = strtotime(date("Y-m-d"));
    $ageYears = (int) floor(abs($ts2 - $ts1) / (365 * 60 * 60 * 24));
    $dobLabelDesktop = date("d F Y", strtotime($cfDob));
}
?>

<!-- ==================== UNIFIED DESKTOP + MOBILE FIGMA SHELL ==================== -->
<div class="wrapper cc-figma-desktop-wrapper">
  <?php require("includes/header.php"); ?>
  <?php require("includes/navigation.php"); ?>
  <div class="content-wrapper">
    <div class="cc-legacy-desktop-hidden">
      <section class="content-header" style="margin-left: 20px">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">Financial</h1>
        <p style="font-family: Montserrat;color:#000;font-size: 13px;font-weight: 300;line-height: 18.29px;">Check Up Result</p>
      </section>

      <?php if (!$hasRow): ?>
        <section class="content" style="padding: 20px !important">
          <div class="hero-unit" style="background:#fff;border-radius:12px;padding:40px;margin:6px 22px;text-align:center;color:#000;">
            <h3>Data hasil Financial Check Up tidak ditemukan.</h3>
            <p>Silakan mulai pengisian Financial Health Check untuk melihat hasil lengkap Anda.</p>
            <a href="<?php echo base_url('Checkfin/start'); ?>" class="btn-start" style="display:inline-block;padding:10px 28px;margin-top:12px;">Mulai Cek Finansial</a>
          </div>
        </section>
      <?php else: ?>
        <section class="content" style="padding: 0 !important">
          <div class="hero-unit" style="height: 100%;width: auto;color:#fff;margin:6px 22px;border-radius:12px;padding:40px;background-color:#fff;background-repeat:no-repeat;background-position: center">
            <div class="row">
              <div class="col-md-12" style="margin-left: 20px;font-family: Montserrat;font-size: 20px;color:#888888;font-style: italic;font-weight: 300">
                Result
                <a href="#shareDialog" data-toggle="modal"><button class="btn btn-default pull-right" type="button"><span class="fa fa-share-alt"></span> &nbsp;Share</button></a>
              </div>
              <div class="col-md-4" style="padding:20px">
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo htmlspecialchars($cfFoto !== '' ? $cfFoto : (string) $this->session->userdata('photo'), ENT_QUOTES, 'UTF-8'); ?>" onerror="this.src=base_url + 'dist/img/default-photo.png'" style="width:116px !important; height:116px !important;border-radius: 100%" class="user-image" alt="User Image">
                <p style="margin-top: 20px">
                  <b style="color: black;font-size: 20px"><?php echo htmlspecialchars($cfNama, ENT_QUOTES, 'UTF-8'); ?></b>
                  <p style="color: black;font-size: 15px"><?php echo $ageYears; ?> tahun</p>
                </p>
                <div class="col-md-6" style="padding-left: 0;padding-right: 0">
                  <table width="100%" style="color:black">
                    <tbody>
                      <tr>
                        <td>
                          <p style="font-size: 10px">Birth<br/>
                          <b style="font-size:12px"><?php echo htmlspecialchars($dobLabelDesktop, ENT_QUOTES, 'UTF-8'); ?></b></p>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <p style="font-size: 12px;margin-bottom: 0px">Tanggungan Orang Tua<br/>
                          <div><img src="<?php echo base_url() ?>dist/img/icon/Frame.png" style="margin-top: 18px" height="38px" /><img src="<?php echo base_url() ?>dist/img/icon/Frame-1.png" height="38px" style="margin-top: 10px" /></div></p>
                          <span class="mobile" style="font-size:40px"><b><?php echo number_format($cfTang1); ?></b></span>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <p style="font-size: 12px;margin-bottom: 0px">Tanggungan Anak<br/>
                          <div><img src="<?php echo base_url() ?>dist/img/icon/Group-1.png" height="38px" style="margin-top: 10px" /><img src="<?php echo base_url() ?>dist/img/icon/Group2.png" height="38px" style="margin-top: 10px" /></div></p>
                          <span class="mobile" style="font-size:40px"><b><?php echo number_format($cfTang2); ?></b></span>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="col-md-6" style="padding-left: 0;padding-right: 0;">
                  <table width="100%" style="margin-bottom:20px;color:black">
                    <tbody>
                      <tr>
                        <td>
                          <p style="font-size: 10px">Gender<br/>
                          <b style="font-size:12px"><?php echo ($cfGender !== '' ? ($cfGender === 'M' ? 'Male' : 'Female') : ($usrSex === 'M' ? 'Male' : 'Female')); ?></b></p>
                        </td>
                      </tr>
                      <tr class="desktop">
                        <td><p><br/><span style="font-size:40px"><b><?php echo number_format($cfTang1); ?></b></span></p></td>
                      </tr>
                      <tr class="desktop">
                        <td><p><br/><span style="font-size:40px"><b><?php echo number_format($cfTang2); ?></b></span></p></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-8" style="color: #000">
                <div class="row">
                  <div class="col-md-1"><img src="<?php echo base_url() ?>dist/img/icon/carbon_resultresult.png" style="height:41px;width:41px"></div>
                  <div class="col-md-11">
                    <b style="font-size: 20px;"><?php
                      $poin1 = 0;
                      if ($cfSaving == "Jumlahnya rutin & konsisten setiap bulan") $poin1 += 4;
                      else if ($cfSaving == "Rutin nabung bila ada maunya (beli rumah/liburan/hobi)") $poin1 += 3;
                      else if ($cfSaving == "Menabung jika ada uang lebih") $poin1 += 2;
                      else if ($cfSaving == "Hampir setiap bulan, uang habis terus") $poin1 += 1;

                      if ($cfDana == "Diatas 6 kali pengeluaran bulanan" || $cfDana == "Di atas 6 kali pengeluaran bulanan") $poin1 += 4;
                      else if ($cfDana == "3-6 kali pengeluaran bulanan") $poin1 += 3;
                      else if ($cfDana == "Dibawah 3 kali pengeluaran bulanan") $poin1 += 2;
                      else if ($cfDana == "Tidak punya ( Kadang ada/ tidak ada )") $poin1 += 1;

                      if ($cfSpending == "Merencanakan dan mencatat semua pembelian") $poin1 += 4;
                      else if ($cfSpending == "Merencanakan pembelian tapi tidak mencatat") $poin1 += 3;
                      else if ($cfSpending == "Cenderung spontan tanpa perencanaan sebelumnya") $poin1 += 2;
                      else if ($cfSpending == "Membeli semua barang yang saya mau") $poin1 += 1;

                      if ($cfAmount == "10%-30% dari penghasilan /bln") $poin1 += 4;
                      else if ($cfAmount == "30%-50% dari penghasilan /bln") $poin1 += 3;
                      else if ($cfAmount == "50%-70% dari penghasilan /bln") $poin1 += 2;
                      else if ($cfAmount == ">70% dari penghasilan /bln") $poin1 += 1;

                      $big_label = "";
                      if ($poin1 >= 16) { echo "<green>HEALTHY/FIT</green>"; $big_label = "HEALTHY/FIT"; }
                      else if ($poin1 >= 13) { echo "<green>AVERAGE</green>"; $big_label = "AVERAGE"; }
                      else if ($poin1 >= 8) { echo "<yellow>BORDERLINE</yellow>"; $big_label = "BORDERLINE"; }
                      else { echo "<reds>SYMPTOMATIC</reds>"; $big_label = "SYMPTOMATIC"; }
                    ?></b>
                    <p style="font-size:12px;margin-top:16px;line-height:22px;font-weight: 400;">
                      <?php
                        if ($poin1 >= 16) {
                          echo "CONGRATULATION! Perjalanan menuju financial goals kamu on-track! Lanjutkan kebiasaan disiplin menabung &amp; merencanakan pengeluaran, sangat baik jika kamu bisa lebih memperdalam pengetahuan dalam hal pengelolaan keuangan, investasi &amp; proteksi agar SEMUA financial goals kamu jadi nyata.<br/><br/>Temui financial consultant secara rutin agar semakin banyak hal baik yang bisa kamu lakukan dengan keuanganmu.";
                        } else if ($poin1 >= 13) {
                          echo "HEBAT! Kamu sanggup mengendalikan keinginan untuk menggunakan uang, pertahankan ya! Kamu juga sudah punya kebiasaan dan pola efektif untuk menabung, namun hasilnya akan sangat terasa jika nominal &amp; frekuensinya menjadi teratur. Yuk, mulai tanamkan pada pikiran kamu bahwa menabung bukanlah untuk tujuan-tujuan jangka pendek, tetapi untuk mencapai financial goals kamu.<br/><br/>Berdiskusilah dengan financial consultant yang bisa diandalkan agar kamu bisa mencapai financial freedom saat pensiun.";
                        } else if ($poin1 >= 8) {
                          echo "WEW! Pengeluaran terlalu &lsquo;mepet&rsquo; dengan pemasukan. Yuk, mulai kebiasaan menabung dengan teratur &amp; disiplin, serta merencanakan setiap pembelian, supaya kamu terhindar dari financial problems khususnya bila ada keperluan mendadak. Hidup penuh dengan kejutan-kejutan tak terduga, baik yang menyenangkan maupun menegangkan &amp; kondisi itu menuntut kamu menyiapkan emergency fund dalam jumlah tidak sedikit.<br/><br/>Jangan menunda untuk mencari financial consultant yang baik &amp; kerjakan apa yang sudah kamu rencanakan bersamanya.";
                        } else {
                          echo "MAYDAY MAYDAY!!! Keuangan kamu dalam BAHAYA. Selain tidak memiliki tabungan yang stabil, kamu juga sulit mengendalikan keinginan untuk menggunakan uang.<br/><br/>Saatnya untuk berbalik 180 derajat, sebelum semua financial problems tidak dapat kamu kendalikan.<br/><br/>Carilah financial consultant yang baik, bicarakan semua hal yang perlu mereka ketahui, mulailah sesegera mungkin menyusun financial goals.";
                        }
                      ?>
                    </p>
                    <p style="font-size:12px;margin-top:20px;line-height: 2.5;"><i>Berdiskusilah dengan financial consultant yang bisa diandalkan agar kamu bisa mencapai financial freedom saat pensiun.</i></p>
                  </div>
                </div>
                <hr style="border: 1px solid #D0D0D0;width: 100%;">
                <div class="row">
                  <div class="col-md-1"><img src="<?php echo base_url() ?>dist/img/icon/Goalsres.png" style="height:41px;width:41px"></div>
                  <div class="col-md-11">
                    <b style="font-size: 18px;color:#C40000">Goals</b>
                    <p style="font-size: 12px;">My Financial Goals</p>
                    <ul style="list-style-type: '-  ';padding-left: 12px;font-size:12px;line-height:22px;">
                      <?php
                      $answers = explode(",", str_replace("travelling, melakukan hobi, beli mobil", " travelling; melakukan hobi; beli mobil", $cfGoals));
                      foreach ($answers as $a) {
                          $aTrim = trim($a);
                          if ($aTrim === '') continue;
                          echo "<li>" . htmlspecialchars($aTrim === "Lainnya" ? ($cfGoalsL !== '' ? $cfGoalsL : 'Lainnya') : str_replace(";", ",", $aTrim), ENT_QUOTES, 'UTF-8') . "</li>";
                      }
                      ?>
                    </ul>
                  </div>
                </div>
                <hr style="border: 1px solid #D0D0D0;width: 100%;">
                <div class="row">
                  <div class="col-md-1"><img src="<?php echo base_url() ?>dist/img/icon/tdesign_moneyres.png" style="height:41px;width:41px"></div>
                  <div class="col-md-11">
                    <b style="font-size: 18px;color:#C40000">Savings</b>
                    <p style="font-size: 12px;">My Saving</p>
                    <ul style="list-style-type: '-  ';padding-left: 12px;font-size:12px;line-height:22px;">
                      <?php
                      foreach (array_filter(array_map('trim', explode(",", $cfSaving))) as $a) echo "<li>" . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                      foreach (array_filter(array_map('trim', explode(",", $cfDana))) as $a) echo "<li>Dana darurat saya: " . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                      ?>
                    </ul>
                  </div>
                </div>
                <hr style="border: 1px solid #D0D0D0;width: 100%;">
                <div class="row">
                  <div class="col-md-1"><img src="<?php echo base_url() ?>dist/img/icon/fluent_money-calculator-24-regular.png" style="height:41px;width:41px"></div>
                  <div class="col-md-11">
                    <b style="font-size: 18px;color:#C40000">Spendings</b>
                    <p style="font-size: 12px;">Tipe Spending Saya</p>
                    <ul style="list-style-type: '-  ';padding-left: 12px;font-size:12px;line-height:22px;">
                      <?php
                      foreach (array_filter(array_map('trim', explode(",", $cfSpending))) as $a) echo "<li>" . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                      foreach (array_filter(array_map('trim', explode(",", $cfAmount))) as $a) echo "<li>Total spending saya: " . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                      ?>
                    </ul>
                  </div>
                </div>
                <hr style="border: 1px solid #D0D0D0;width: 100%;">
                <div class="row">
                  <div class="col-md-1"><img src="<?php echo base_url() ?>dist/img/icon/icon-park-outline_protect.png" style="height:41px;width:41px"></div>
                  <div class="col-md-11">
                    <b style="font-size: 18px;color:#C40000">Protection</b>
                    <p style="font-size: 12px;">Jenis Proteksi</p>
                    <ul style="list-style-type: '-  ';padding-left: 12px;font-size:12px;line-height:22px;">
                      <?php
                      foreach (array_filter(array_map('trim', explode(",", $cfProteksi))) as $a) echo "<li>" . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                      foreach (array_filter(array_map('trim', explode(",", $cfBudget))) as $a) echo "<li>Alokasi " . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                      ?>
                    </ul>
                  </div>
                </div>
                <hr style="border: 1px solid #D0D0D0;width: 100%;">
                <div class="row">
                  <div class="col-md-1"><img src="<?php echo base_url() ?>dist/img/icon/carbon_crop-growth.png" style="height:41px;width:41px"></div>
                  <div class="col-md-11">
                    <b style="font-size: 18px;color:#C40000">Investment</b>
                    <p style="font-size: 12px;">Jenis Investasi</p>
                    <ul style="list-style-type: '-  ';padding-left: 12px;font-size:12px;line-height:22px;">
                      <?php
                      $invAnswers = explode(",", str_replace("Tidak,", "Tidak;", str_replace("Ya,", "Ya;", $cfInvest)));
                      foreach ($invAnswers as $a) {
                          $aTrim = trim($a);
                          if ($aTrim === '') continue;
                          echo "<li>" . htmlspecialchars(str_replace(";", ",", $aTrim), ENT_QUOTES, 'UTF-8') . "</li>";
                      }
                      if (!in_array("Tidak; saya tidak berinvestasi", $invAnswers, true) && $cfRencana !== '') {
                          echo "<li>Saya berinvestasi di:</li>";
                          foreach (array_filter(array_map('trim', explode(",", $cfRencana))) as $a) echo "<li>" . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                      }
                      ?>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="content" style="padding: 0 !important; margin-top: 20px">
          <div class="hero-unit" style="width: auto;color:#fff;margin-bottom: 40px;margin:10px 24px;border-radius:12px;padding:40px; background-image: url('<?php echo base_url(); ?>dist/img/icon/frame background.png');background-color:white;background-repeat:no-repeat;background-position: right top;background-size: 30%;">
            <div style="width:100%">
              <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;line-height: 18.29px;color:#C40000">MY HABIT ON...</p>
              <?php
                $label1 = "";
                $label2 = "";
                $label3 = "";
              ?>
              <h3 style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 17px;color:black">
                <green><b>SAVING: <?php
                  if ($cfDana == "Tidak punya ( Kadang ada/ tidak ada )") $label1 = "Need a Savior ;p";
                  else if ($cfSaving == "Jumlahnya rutin & konsisten setiap bulan" && ($cfDana == "Diatas 6 kali pengeluaran bulanan" || $cfDana == "Di atas 6 kali pengeluaran bulanan")) $label1 = "Disciplined Saver";
                  else if ($cfSaving == "Menabung jika ada uang lebih" || $cfSaving == "Hampir setiap bulan, uang habis terus") $label1 = "Leftover Saver";
                  else $label1 = "Seasonal Saver";
                  echo $label1;
                ?></b></green><br>
                <yellow><b>SPENDING: <?php
                  if ($cfSpending == "Membeli semua barang yang saya mau" && $cfAmount == ">70% dari penghasilan /bln") $label2 = "Big Spender";
                  else if (($cfSpending == "Merencanakan dan mencatat semua pembelian" || $cfSpending == "Merencanakan pembelian tapi tidak mencatat") && $cfAmount == "10%-30% dari penghasilan /bln") $label2 = "Disciplined Saver";
                  else if ($cfAmount == "10%-30% dari penghasilan /bln") $label2 = "Balanced Spender";
                  else $label2 = "Spontaneous Spender";
                  echo $label2;
                ?></b></yellow><br>
                <reds><b>PROTECTION: <?php
                  if ($cfProteksi == "Belum memiliki asuransi" || $cfProteksi === '') $label3 = "Defenseless & Unprotected";
                  else if ($cfBudget == "10%-30% dari penghasilan /bln") $label3 = "Beginner";
                  else if ($cfBudget == "30%-50% dari penghasilan /bln") $label3 = "Guarded";
                  else $label3 = "Well-guarded Protector";
                  echo $label3;
                ?></b></reds>
              </h3>
              <p style="width: 650px;max-width:100%;margin-top:24px;font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 30px;color:black">
                <?php
                  if ($label3 == "Defenseless & Unprotected") echo "OOW! Jaman now, semakin sedikit loh orang-orang yang tidak memiliki proteksi seperti kamu. But it&rsquo;s never too late to start &amp; the best time to start is NOW! Hurry up, segera atur waktu untuk diskusi kebutuhan asuransimu dengan financial consultant yang kamu percaya sambil lunch or dinner ;)";
                  else if ($label3 == "Well-guarded Protector") echo "WOW! Hanya segelintir orang saja loh yang seperti kamu yang sangat percaya &amp; sadar berasuransi. Setelah bagian proteksi terpenuhi, kamu bisa explore lebih banyak ke investasi sesuai profil resiko &amp; financial goals kamu. So, it&rsquo;s time to call your financial consultant &amp; buy them a cup of coffee ;)";
                  else if ($label3 == "Guarded") echo "WOHOO! Menurut financial ratio, alokasi premi asuransi kamu termasuk baik loh. Pertahankan terus yah. More advance level untuk kamu, konsultasikan dengan financial consultant yang kamu percaya apakah produk-produk asuransi yang kamu ambil sudah sesuai dengan profil &amp; financial goals kamu.";
                  else echo "GOOD START! Kamu adalah bagian dari generasi jaman now di Indonesia yang menyadari pentingnya asuransi untuk mentransfer resiko. Saatnya yang tepat bagi kamu meningkatkan proteksi kamu. Konsultasikan dengan financial consultant yang kamu percaya, tanyakan program apa yang cocok untuk melengkapi program asuransi yang sudah kamu miliki.";
                ?>
              </p>
            </div>
          </div>
        </section>

        <section class="content" style="padding: 0 !important; margin-top: 20px">
          <div class="hero-unit" style="width: auto;color:#fff;margin:0px 24px;border-radius:12px;padding:40px 28px; background-color:white">
            <div class="row">
              <div class="col-md-6 title part pull-left" style="width:50%;text-align: right;">
                <p class="top-text" style="font-size: 15px">Rujukan</p>
              </div>
              <div class="col-md-6 title part pull-left" style="width:50%;text-align: left;">
                <p class="top-text2" style="font-size: 15px"><?php echo htmlspecialchars($cfNama, ENT_QUOTES, 'UTF-8'); ?></p>
              </div>
              <div style="clear: both;"></div>
              <div class="col-md-12 text-center">
                <div class="col-md-6 part pull-left" style="width:50%;text-align: left;position: relative;">
                  <span class="top-text levels2 text-right" style="right:130px; top: 45px; width:90px; position: absolute;"><span style="color: #43cdff">20-30%</span></span>
                  <span class="top-text levels2 text-right" style="right:170px; top: 125px; width:90px; position: absolute;"><span style="color: #ff43a7">&lt;20%</span></span>
                  <span class="top-text levels2 text-right" style="right:210px; top: 205px; width:90px; position: absolute;"><span style="color: #ff9421">&lt;10%</span></span>
                  <span class="top-text levels2 text-right" style="right:275px; top: 285px; width:90px; position: absolute;"><span style="color: #ff506f">3-6 Bln</span></span>
                  <span class="top-text levels2 text-right" style="right:320px; top: 365px; width:90px; position: absolute;"><span style="color: #ab4aff">30-60%</span></span>
                </div>
                <div class="col-md-6 part pull-right" style="width:50%;text-align: left;position: relative;">
                  <span class="top-text levels text-left" style="right:130px; top: 45px; width:90px; position: absolute;"><?php
                    if ($cfFund == "< 10% dari penghasilan /bln") echo "<reds>&lt; 10%</reds>";
                    else if ($cfFund == "10%-20% dari penghasilan /bln") echo "<green>10-20%</green>";
                    else if ($cfFund == "20%-30% dari penghasilan /bln") echo "<green>20-30%</green>";
                    else if ($cfFund == ">30% dari penghasilan /bln") echo "<green>&gt; 30%</green>";
                    else echo "<reds>0%</reds>";
                  ?></span>
                  <span class="top-text levels text-left" style="right:170px; top: 125px; width:90px; position: absolute;"><?php
                    if ($cfPensiun == "Ya") echo "<green>10-20%</green>";
                    else echo "<reds>0%</reds>";
                  ?></span>
                  <span class="top-text levels text-left" style="right:210px; top: 205px; width:90px; position: absolute;"><?php
                    if ($cfBudget == "10%-30% dari penghasilan /bln") echo "<green>10-30%</green>";
                    else if ($cfBudget == "30%-50% dari penghasilan /bln") echo "<green>30-50%</green>";
                    else if ($cfBudget == "50%-70% dari penghasilan /bln") echo "<green>50-70%</green>";
                    else if ($cfBudget == ">70% dari penghasilan /bln") echo "<green>&gt; 70%</green>";
                    else echo "<reds>0%</reds>";
                  ?></span>
                  <span class="top-text levels text-left" style="right:275px; top: 285px; width:90px; position: absolute;"><?php
                    if ($cfDana == "Di atas 6 kali pengeluaran bulanan" || $cfDana == "Diatas 6 kali pengeluaran bulanan") echo "<green>&gt; 6 Bln</green>";
                    else if ($cfDana == "3-6 kali pengeluaran bulanan") echo "<green>3-6 Bln</green>";
                    else if ($cfDana == "Dibawah 3 kali pengeluaran bulanan") echo "<reds>&lt; 3 Bln</reds>";
                    else echo "<reds>0 Bln</reds>";
                  ?></span>
                  <span class="top-text levels text-left" style="right:320px; top: 365px; width:90px; position: absolute;"><?php
                    if ($cfAmount == "10%-30% dari penghasilan /bln") echo "<green>10-30%</green>";
                    else if ($cfAmount == "30%-50% dari penghasilan /bln") echo "<green>30-50%</green>";
                    else if ($cfAmount == "50%-70% dari penghasilan /bln") echo "<reds>50-70%</reds>";
                    else if ($cfAmount == ">70% dari penghasilan /bln") echo "<reds>&gt;70%</reds>";
                    else echo "<green>0%</green>";
                  ?></span>
                </div>
                <div style="clear: both;"></div>
                <img src="<?php echo base_url(); ?>dist/img/icon/Piramida2.png" id="piramida" style="max-width: 100%" />
              </div>
            </div>
          </div>
        </section>

        <section class="content" style="padding:0 !important; margin-top: 20px">
          <div class="hero-unit" style="height: 100%;width: auto;color:#fff;margin:10px 24px;border-radius:12px;padding:40px 20px;background-color:#fff;background-repeat:no-repeat;background-position: center">
            <div class="col-md-1"><img src="<?php echo base_url() ?>dist/img/icon/icon-park_future-build-three.png" style="height:48px;width:48px"></div>
            <div class="col-md-11" style="color: #000;">
              <b style="font-size: 20px;">Future Forecast</b>
              <p style="font-size:12px;margin-top:16px;line-height:22px;font-weight: 400;">
                <?php
                  if ($big_label == "HEALTHY/FIT") echo "Tidak sulit bagi kamu untuk memiliki pensiun terjamin, ga tergantung anak &amp; ga harus terus aktif bekerja. Kamu on-track untuk memiliki pensiun yang ideal &amp; hidup mengandalkan passive income.<br/><br/>Hidup lebih bermakna karena bisa menjadi seorang filantrofis, berbagi berkat bagi sesama, bekerja/aktifitas cuma karena suka bukan karena harus.<br/><br/>Semua terbentang di masa depanmu jika kamu terus melakukan apa yang sudah kamu lakukan selama ini.";
                  else if ($big_label == "AVERAGE") echo "Hidup layak, cukup makan cukup tidur sudah tersedia di masa pensiun kamu. Namun untuk hidup sesuai keinginan, kamu masih butuh perencanaan keuangan yang lebih baik.<br/><br/>Kebiasaan menabung hanya untuk jangka pendek mengancam kamu pada masa pensiun masih harus bekerja loh.<br/><br/>Jika kamu belum bisa memperbaiki pola menabung, maka besar kemungkinan aset yang kamu kumpulkan harus siap kamu lepas jika ada keperluan mendesak.";
                  else if ($big_label == "BORDERLINE") echo "Pensiun tanpa perlu memikirkan financial problems masih tanda tanya. Di hari pensiun nanti besar kemungkinan kamu masih harus bekerja atau mengelola bisnis yang menghasilkan, karena kamu masih mengandalkan active income atau 'pro-active' income (alias minta ke anak); kamu sendiri yang menentukan.<br/>Dalam 2-3 tahun ke depan, perubahan mengelola uang akan merupakan hal urgent yang perlu kamu benahi. Ingat loh penyesalan selalu datang terlambat &amp; bukan karena apa yang kamu sudah lakukan tapi karena apa yang TIDAK kamu lakukan. Pastinya kamu gak mau sengsara di hari tua kan?<br/><br/><i>Let&rsquo;s change!</i>";
                  else echo "<i>financial problems</i> sudah dalam antrian, masa depanmu tidaklah lebih baik dari hari ini. Jika kamu terus membiasakan diri dengan gaya hidup hari ini, maka ancaman-ancaman seperti perceraian, anak-anak trauma kemiskinan, terlilit hutang yang tidak terselesaikan, stress berkepanjangan, depresi, dll bukan tidak mungkin akan menjadi bagian dari keseharian hidup kamu di depan loh.<br/><br/>Jangan biarkan ini terjadi, ubah masa depan hidupmu SEKARANG!";
                ?>
              </p>
            </div>
            <div class="clear"></div>
          </div>
        </section>
      <?php endif; ?>
    </div>

<!-- ==================== FIGMA SHELL (2I..2M — Mobile 1:1 & Desktop Responsive) ==================== -->
<div class="cc-mobile-shell">
  <main class="cc-app cc-bg-diag">
    <header class="cc-connectai-top cc-fhc-res-top">
      <a href="<?php echo base_url('home'); ?>" class="cc-connectai-brand">
        <svg width="34" height="20" viewBox="0 0 40 22" fill="none"><path d="M11.2 4.2C7.4 4.2 4.3 7.2 4.3 11s3.1 6.8 6.9 6.8c3.3 0 5.6-2.3 8.8-6.8 3.2-4.5 5.5-6.8 8.8-6.8 3.8 0 6.9 3 6.9 6.8s-3.1 6.8-6.9 6.8c-3.3 0-5.6-2.3-8.8-6.8-3.2-4.5-5.5-6.8-8.8-6.8z" stroke="#BD0306" stroke-width="3.6" stroke-linecap="round"/></svg>
        <span>Connect AI</span>
      </a>
      <div class="cc-connectai-sub">Financial Health Check</div>
      <?php if ($hasData): ?>
        <a href="#shareDialog" data-toggle="modal" class="cc-fhc-res-share" aria-label="Share Result">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.6" y1="13.5" x2="15.4" y2="17.5"/><line x1="15.4" y1="6.5" x2="8.6" y2="10.5"/></svg>
        </a>
      <?php endif; ?>
    </header>

    <!-- 2I: Your Financial Health Index -->
    <section class="cc-fhc-res-sec" id="sec-index">
      <h1 class="cc-fhc-res-h1">Your Financial<br>Health Index</h1>

      <?php if (!$hasData): ?>
        <div class="cc-fhc-empty-box">
          <p class="cc-fhc-res-desc" style="margin-bottom:14px;"><?php echo htmlspecialchars($m['summary'], ENT_QUOTES, 'UTF-8'); ?></p>
          <a href="<?php echo base_url('Checkfin/start'); ?>" class="cc-btn-red cc-2i-cta no-print">
            <span>Mulai Health Check</span>
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M5 14h18m0 0l-6.5-6.5M23 14l-6.5 6.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        </div>
      <?php endif; ?>

      <div class="cc-big-ring">
        <svg viewBox="0 0 187 187" aria-hidden="true">
          <defs>
            <linearGradient id="fhcBigTrack" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#DFDFDF"/>
              <stop offset="100%" stop-color="#F8F8F8"/>
            </linearGradient>
            <linearGradient id="fhcBigArc" x1="100%" y1="0%" x2="0%" y2="100%">
              <stop offset="0%" stop-color="#E22528"/>
              <stop offset="100%" stop-color="#BD0306"/>
            </linearGradient>
          </defs>
          <circle cx="93.5" cy="93.5" r="<?php echo $r; ?>" fill="none" stroke="url(#fhcBigTrack)" stroke-width="14"/>
          <circle cx="93.5" cy="93.5" r="<?php echo $r; ?>" fill="none" stroke="url(#fhcBigArc)" stroke-width="14" stroke-linecap="round"
                  stroke-dasharray="<?php echo round($circ, 1); ?>"
                  stroke-dashoffset="<?php echo round($dashOffset, 1); ?>"/>
        </svg>
        <div class="cc-big-ring-num"><?php echo $score; ?></div>
        <div class="cc-big-ring-den">/100</div>
      </div>

      <div class="cc-status-yellow <?php echo htmlspecialchars($m['badge_class'], ENT_QUOTES, 'UTF-8'); ?>">
        <?php echo htmlspecialchars($m['status'], ENT_QUOTES, 'UTF-8'); ?>
      </div>

      <p class="cc-fhc-res-desc"><?php echo htmlspecialchars($m['summary'], ENT_QUOTES, 'UTF-8'); ?></p>

      <div class="cc-pillar-mini-grid">
        <?php foreach ($m['pillars'] as $p): ?>
          <div class="cc-pillar-mini">
            <span class="cc-circle-red sm"><?php echo cc_fhc_pillar_svg($p['icon']); ?></span>
            <div class="cc-pillar-mini-lbl"><?php echo htmlspecialchars($p['short'], ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="cc-pillar-mini-val"><?php echo (int) $p['score']; ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <a href="#sec-detail" class="cc-btn-red cc-2i-cta no-print">
        <span>Lihat Detail Analisis</span>
        <svg width="28" height="28" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M5 14h18m0 0l-6.5-6.5M23 14l-6.5 6.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </a>
    </section>

    <!-- 2J: Detail Analisis -->
    <section class="cc-fhc-res-sec" id="sec-detail">
      <h2 class="cc-fhc-res-h1" style="margin-top:8px;">Detail Analisis</h2>
      <div class="cc-detail-stack">
        <?php foreach ($m['pillars'] as $p): ?>
          <?php $fillCls = ((int) $p['score'] >= 70) ? 'is-green' : 'is-amber'; ?>
          <a href="#sec-blindspots" class="cc-detail-bar-card" style="display:block;text-decoration:none;color:inherit;">
            <div class="cc-detail-bar-top">
              <div class="cc-detail-bar-left">
                <span class="cc-circle-red sm"><?php echo cc_fhc_pillar_svg($p['icon']); ?></span>
                <span><?php echo htmlspecialchars($p['label'], ENT_QUOTES, 'UTF-8'); ?></span>
              </div>
              <div class="cc-detail-bar-right">
                <div class="cc-detail-bar-score"><span class="cc-detail-bar-score-num"><?php echo (int) $p['score']; ?></span><span class="cc-detail-bar-score-den">/100</span></div>
                <svg width="10" height="18" viewBox="0 0 10 18" fill="none" aria-hidden="true"><path d="M2 2l6 7-6 7" stroke="#000000" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </div>
            </div>
            <div class="cc-detail-track">
              <div class="cc-detail-fill <?php echo $fillCls; ?>" style="width:<?php echo $hasData ? max(5, min(100, (int) $p['score'])) : 0; ?>%;"></div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- 2K: Financial Blind Spots -->
    <section class="cc-fhc-res-sec" id="sec-blindspots">
      <h2 class="cc-fhc-res-h1" style="margin-top:8px;">Financial<br>Blind Spots</h2>
      <p class="cc-blind-sub">Prioritas perencanaan keuangan menarik berdasarkan hasil analisis</p>
      <?php if (empty($m['blind_spots'])): ?>
        <div class="cc-blind-card">
          <div class="cc-blind-icon"><?php echo cc_fhc_blind_icon_html('shield'); ?></div>
          <div>
            <div class="cc-blind-title">Belum Ada Blind Spot Terdeteksi</div>
            <p class="cc-blind-desc">Lengkapi pengisian Financial Health Check untuk melihat area prioritasmu.</p>
          </div>
        </div>
      <?php else: ?>
        <?php foreach ($m['blind_spots'] as $bs): ?>
          <div class="cc-blind-card">
            <div class="cc-blind-icon"><?php echo cc_fhc_blind_icon_html($bs['icon']); ?></div>
            <div>
              <div class="cc-blind-title"><?php echo htmlspecialchars($bs['title'], ENT_QUOTES, 'UTF-8'); ?></div>
              <p class="cc-blind-desc"><?php echo htmlspecialchars($bs['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

    <!-- 2L: Financial Blueprint (Segitiga Keuanganmu) -->
    <section class="cc-fhc-res-sec" id="sec-blueprint">
      <h2 class="cc-fhc-res-h1" style="margin-bottom:4px;">Financial Blueprint</h2>
      <p style="text-align:center;font-size:15px;font-weight:700;margin:0 0 14px;color:#000;">(Segitiga Keuanganmu)</p>

      <div class="cc-blueprint-wrap">
        <svg class="cc-blueprint-svg" viewBox="0 0 360 390" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Segitiga Keuanganmu">
          <defs>
            <linearGradient id="triBlue" x1="0" y1="0" x2="0" y2="1">
              <stop offset="19.23%" stop-color="#94C3F0"/>
              <stop offset="100%" stop-color="#258DEF"/>
            </linearGradient>
            <linearGradient id="triOrange" x1="0" y1="0" x2="0" y2="1">
              <stop offset="35.1%" stop-color="#FFAA75"/>
              <stop offset="100%" stop-color="#FF7B2A"/>
            </linearGradient>
            <linearGradient id="triRed" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stop-color="#FE484B"/>
              <stop offset="100%" stop-color="#A50104"/>
            </linearGradient>
          </defs>
          <!-- Top Triangle: Investasi -->
          <path d="M167 16 Q180 0 193 16 L278 134 Q287 148 271 148 L89 148 Q73 148 82 134 Z" fill="url(#triBlue)"/>
          <text x="180" y="84" text-anchor="middle" fill="#FFFFFF" font-family="Montserrat,sans-serif" font-size="18" font-weight="700">Investasi</text>
          <text x="180" y="104" text-anchor="middle" fill="#FFFFFF" font-family="Montserrat,sans-serif" font-size="16.5" font-weight="700">(20 - 30%)</text>
          <text x="180" y="122" text-anchor="middle" fill="#FFFFFF" font-family="Montserrat,sans-serif" font-size="11.5" font-weight="500">Pertumbuhan</text>
          <text x="180" y="136" text-anchor="middle" fill="#FFFFFF" font-family="Montserrat,sans-serif" font-size="11.5" font-weight="500">&amp; jangka panjang</text>

          <!-- Middle Trapezoid: Savings & Goals -->
          <path d="M92 156 L268 156 Q279 156 284 167 L315 254 Q321 268 306 268 L54 268 Q39 268 45 254 L76 167 Q81 156 92 156 Z" fill="url(#triOrange)"/>
          <text x="180" y="196" text-anchor="middle" fill="#FFFFFF" font-family="Montserrat,sans-serif" font-size="20" font-weight="700">Savings &amp; Goals</text>
          <text x="180" y="220" text-anchor="middle" fill="#FFFFFF" font-family="Montserrat,sans-serif" font-size="18" font-weight="700">(20 - 30%)</text>
          <text x="180" y="246" text-anchor="middle" fill="#FFFFFF" font-family="Montserrat,sans-serif" font-size="12" font-weight="500">Dana darurat &amp; tujuan finansial</text>

          <!-- Bottom Trapezoid: Financial Protection -->
          <path d="M64 276 L296 276 Q307 276 313 287 L349 370 Q355 384 340 384 L20 384 Q5 384 11 370 L47 287 Q53 276 64 276 Z" fill="url(#triRed)"/>
          <text x="180" y="314" text-anchor="middle" fill="#FFFFFF" font-family="Montserrat,sans-serif" font-size="20" font-weight="700">Financial Protection</text>
          <text x="180" y="338" text-anchor="middle" fill="#FFFFFF" font-family="Montserrat,sans-serif" font-size="18" font-weight="700">(20 - 30%)</text>
          <text x="180" y="363" text-anchor="middle" fill="#FFFFFF" font-family="Montserrat,sans-serif" font-size="12" font-weight="500">Perlindungan penghasilan &amp; keluarga</text>
        </svg>
      </div>

      <p class="cc-blueprint-ideal-note">Target Ideal Alokasi Keuangan vs Skor Pilar Aktual Kamu:</p>
      <div class="cc-blueprint-actual-row">
        <div class="cc-blueprint-actual-pill">
          <div class="cc-blueprint-actual-lbl">Proteksi</div>
          <div class="cc-blueprint-actual-val"><?php echo $protScore; ?>/100</div>
        </div>
        <div class="cc-blueprint-actual-pill">
          <div class="cc-blueprint-actual-lbl">Savings &amp; Goals</div>
          <div class="cc-blueprint-actual-val"><?php echo $savScore; ?>/100</div>
        </div>
        <div class="cc-blueprint-actual-pill">
          <div class="cc-blueprint-actual-lbl">Investasi</div>
          <div class="cc-blueprint-actual-val"><?php echo $invScore; ?>/100</div>
        </div>
      </div>

      <div class="cc-tips-box">
        <svg width="48" height="48" viewBox="0 0 48 48" fill="none" stroke="#AB0608" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0" aria-hidden="true">
          <path d="M24 4v4M10 10l3 3M38 10l-3 3M4 24h4M40 24h4"/>
          <path d="M18 35h12M19.5 40h9M24 12a10 10 0 0 0-6.2 17.8c1 .8 1.7 2 1.7 3.2h9c0-1.2.7-2.4 1.7-3.2A10 10 0 0 0 24 12z"/>
        </svg>
        <div>
          <div class="cc-tips-title">Fokus utama kamu saat ini</div>
          <p class="cc-tips-text"><?php echo htmlspecialchars($m['blueprint_focus'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
      </div>
    </section>

    <!-- 2M: Rekomendasi & Next Step -->
    <section class="cc-fhc-res-sec" style="border-bottom:0;" id="sec-next">
      <h2 class="cc-fhc-res-h1" style="margin-bottom:6px;">Rekomendasi &amp;<br>Next Step</h2>
      <p class="cc-next-sub">Langkah praktis yang bisa kamu mulai:</p>

      <div class="cc-next-list">
        <?php foreach ($m['next_steps'] as $step): ?>
          <div class="cc-next-item">
            <span class="cc-next-check">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5.5 12.5l4.2 4.2L18.5 8" stroke="#FFFFFF" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <div class="cc-next-text"><?php echo htmlspecialchars($step, ENT_QUOTES, 'UTF-8'); ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="no-print" style="display:flex;flex-direction:column;gap:12px;">
        <?php if ($isAdvisorRole): ?>
          <a href="<?php echo base_url('home?open_ai=1'); ?>" class="cc-btn-red cc-btn-block">
            <span>Jadwalkan Konsultasi</span>
            <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
          </a>
        <?php elseif ($advPhoneClean !== ''): ?>
          <a href="https://wa.me/<?php echo htmlspecialchars($advPhoneClean, ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo $waMsg; ?>" target="_blank" rel="noopener" class="cc-btn-red cc-btn-block">
            <span>Konsultasi via WhatsApp</span>
            <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
          </a>
        <?php else: ?>
          <a href="#advisorDialog" data-toggle="modal" class="cc-btn-red cc-btn-block">
            <span>Hubungi Advisor</span>
            <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
          </a>
        <?php endif; ?>

        <button type="button" class="cc-btn-silver cc-btn-block" onclick="window.print();">
          <span>Unduh Hasil (PDF)</span>
          <svg width="33" height="33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M12 18v-6m0 6l-3-3m3 3l3-3"/></svg>
        </button>

        <?php if ($hasData): ?>
          <a href="#shareDialog" data-toggle="modal" class="cc-btn-silver cc-btn-block" style="background:#FFFFFF;border:1.5px solid #D9D9D9;">
            <span>Bagikan Hasil (QR / Link)</span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.6" y1="13.5" x2="15.4" y2="17.5"/><line x1="15.4" y1="6.5" x2="8.6" y2="10.5"/></svg>
          </a>
        <?php endif; ?>
      </div>
    </section>
  </main>
</div>
  </div>
</div>

<?php include "includes/footer.php"; ?>
<?php if (function_exists('imagecreate') && isset($qrgen) && is_object($qrgen)): ?>
<?php include "includes/share_dialog.php"; ?>
<?php else: ?>
<?php echo cc_render_share_dialog_fallback(isset($linkUrl) ? $linkUrl : ''); ?>
<?php endif; ?>
<?php include "includes/advisor-dialog.php"; ?>
<script type="text/javascript" src="<?php echo base_url(); ?>dist/js/polis.js"></script>

<script>
if (window.matchMedia && window.matchMedia('(min-width: 769px)').matches) {
    var s = document.createElement('script');
    s.src = '<?php echo base_url("dist/js/checkfinresult.js"); ?>?v=20261209';
    document.body.appendChild(s);
}
</script>
</body>
</html>
