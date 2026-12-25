<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Financial Health Check</title>
    <?php include "includes/include_js_css.php"; ?>
    <?php include "includes/cc_figma_head.php"; ?>
    <style type="text/css">
        /* ==================== DESKTOP ADMINLTE (>=769px) — PROD PARITY ==================== */
        @media (min-width: 769px) {
            body { background: #ecf0f5 !important; }
            .cc-desktop-shell .mobile { display: none; }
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
        }

        /* ==================== MOBILE FIGMA 1:1 (Frame 4) ==================== */
        @media (max-width: 768px) {
            body { margin: 0 !important; padding: 0 !important; background: #FFFFFF !important; overflow-x: hidden !important; }
            .main-footer { display: block !important; background: transparent !important; border: 0 !important; padding: 0 !important; margin: 0 !important; height: 0 !important; min-height: 0 !important; overflow: visible !important; }
            .main-footer .icon-grid2, .floating-wrapper { display: none !important; }
        }

        .cc-fhc-top-wrap {
            position: relative;
        }
        .cc-fhc-share-btn {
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
        .cc-fhc-page {
            padding: 8px 16px 32px;
        }
        .cc-fhc-hero {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 180px;
            align-items: center;
            gap: 12px;
            padding: 8px 4px 14px;
            overflow: visible;
        }
        .cc-fhc-hero-h {
            font-size: 20px;
            font-weight: 700;
            font-style: italic;
            line-height: 22px;
            color: #000000;
            margin: 0 0 10px;
        }
        .cc-fhc-hero-p {
            font-size: 10px;
            font-weight: 500;
            line-height: 18px;
            color: #000000;
            margin: 0;
        }
        .cc-fhc-3d-wrap {
            position: relative;
            width: 180px;
            height: 154px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            overflow: visible;
        }
        .cc-fhc-3d-wrap::after {
            content: '';
            position: absolute;
            bottom: 8px;
            left: 4px;
            right: -4px;
            height: 36px;
            border-radius: 50%;
            background: rgba(251, 165, 167, 0.55);
            filter: blur(12.8px);
            z-index: 1;
        }
        .cc-fhc-3d-wrap img {
            position: relative;
            z-index: 2;
            width: 188px;
            max-width: none;
            height: auto;
            object-fit: contain;
            margin-left: 0;
            margin-right: -8px;
        }
        .cc-fhc-strip {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            background: #F5F5F5;
            border-radius: 15px;
            padding: 13px 10px;
            margin-bottom: 14px;
        }
        .cc-fhc-strip-item {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.24;
            color: #000000;
        }
        .cc-fhc-self-card {
            background: #FFECEC;
            border-radius: 22px;
            padding: 16px 14px 16px;
            margin-bottom: 14px;
        }
        .cc-fhc-self-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 14px;
        }
        .cc-fhc-self-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }
        .cc-fhc-self-title {
            font-size: 15px;
            font-weight: 700;
            color: #000000;
            margin: 0 0 2px;
        }
        .cc-fhc-self-sub {
            font-size: 10px;
            font-weight: 500;
            line-height: 1.32;
            color: #000000;
            margin: 0;
        }
        .cc-fhc-tested-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #FFFFFF;
            border-radius: 26px;
            padding: 3px 9px 3px 4px;
            font-size: 8px;
            font-weight: 500;
            color: #000000;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .cc-fhc-score-box {
            background: #FFFFFF;
            border-radius: 19px;
            padding: 14px 16px;
            display: grid;
            grid-template-columns: 112px minmax(0, 1fr);
            gap: 14px;
            align-items: center;
        }
        .cc-ring-wrap {
            position: relative;
            width: 108px;
            height: 108px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }
        .cc-ring-wrap svg {
            position: absolute;
            inset: 0;
            width: 108px;
            height: 108px;
            transform: rotate(-55deg);
        }
        .cc-ring-val { font-size: 25px; font-weight: 800; line-height: 1; color: #000000; }
        .cc-ring-sub { font-size: 10px; font-weight: 600; color: #000000; margin-top: 2px; }
        .cc-fhc-status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 18px;
            border-radius: 22px;
            background: var(--cc-grad-yellow);
            color: #000000;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 9px;
        }
        .cc-fhc-status-badge.cc-badge-green { background: #A5FFBA; color: #008905; }
        .cc-fhc-status-badge.cc-badge-red { background: #FFD6D6; color: #BD0306; }
        .cc-fhc-status-note {
            font-size: 10px;
            font-weight: 500;
            line-height: 1.4;
            color: #000000;
            margin: 0 0 8px;
        }
        .cc-fhc-status-date {
            font-size: 10px;
            font-weight: 500;
            color: #000000;
            margin: 0;
        }
        .cc-fhc-other-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 22px;
            border: 2px solid #BD0306;
            background: #FFFFFF;
            max-width: 336px;
            margin: 16px auto 0;
            color: #000000 !important;
        }
        .cc-fhc-hist-wrap {
            max-width: 336px;
            margin: 18px auto 0;
        }
        .cc-fhc-hist-hd {
            font-size: 12px;
            font-weight: 700;
            color: #000000;
            margin: 0 0 8px;
        }
        .cc-fhc-hist-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #F5F5F5;
            border-radius: 14px;
            padding: 10px 14px;
            margin-bottom: 8px;
            color: #000000 !important;
        }
        .cc-fhc-hist-name {
            font-size: 12px;
            font-weight: 700;
            color: #000000;
            margin: 0 0 2px;
        }
        .cc-fhc-hist-date {
            font-size: 10px;
            font-weight: 500;
            color: #444444;
            margin: 0;
        }
    </style>
</head>
<body class="bd-finansial hold-transition sidebar-mini bd-gray">
<?php
$hasRow = isset($checkfins) && is_object($checkfins);
$usrObj = isset($users) && is_object($users) ? $users : null;
$histList = isset($checkfinsList) && is_array($checkfinsList) ? $checkfinsList : array();
$m = isset($fhc_metrics) && is_array($fhc_metrics) ? $fhc_metrics : cc_compute_health_check_metrics($hasRow ? $checkfins : null);
$score = (int) $m['overall_score'];
$hasData = !empty($m['has_data']);
$r = 42;
$circ = 2 * pi() * $r;
$dashOffset = $circ * (1 - ($score / 100));
$ansId = ($hasRow && isset($checkfins->answerID)) ? (string) $checkfins->answerID : '';

$pos = (string) $this->session->userdata('position');
$otherHref = ($pos === POSITION_ADVISOR || $pos === POSITION_ADMIN || $pos === POSITION_PARTNER)
    ? base_url('Productivity/market_research')
    : base_url('Checkfin/start?mode=other');

// Safe legacy desktop getters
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
$usrEmpName = ($usrObj && isset($usrObj->employee_name)) ? (string) $usrObj->employee_name : '';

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
      <section class="content-header">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">Financial</h1>
        <p style="font-family: Montserrat;color:#000;font-size: 13px;font-weight: 300;line-height: 18.29px;">Check Up</p>
      </section>

      <?php if ($hasRow) { ?>
        <section class="content" style="padding: 0 !important">
          <div class="hero-unit" style="height: 100%;width: auto;color:#fff;margin:6px 22px;border-radius:12px;padding:40px;background-color:#fff;background-repeat:no-repeat;background-position: center">
            <div class="row">
              <div class="col-md-12" style="margin-left: 20px;font-family: Montserrat;font-size: 20px;color:#888888;font-style: italic;font-weight: 300">
                Result
                <a href="#shareDialog" data-toggle="modal"><button class="btn btn-default pull-right" type="button"><span class="fa fa-share-alt"></span> &nbsp;Share</button></a>
              </div>
              <div class="col-md-4" style="padding:20px">
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo htmlspecialchars((string) $this->session->userdata('photo'), ENT_QUOTES, 'UTF-8'); ?>" onerror="this.src=base_url + 'dist/img/default-photo.png'" style="height:116px !important;border-radius: 100%" class="user-image" alt="User Image">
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
                  <div class="col-md-1">
                    <img src="<?php echo base_url() ?>dist/img/icon/carbon_resultresult.png" style="height:41px;width:41px">
                  </div>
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
                      foreach (array_filter(array_map('trim', explode(",", $cfSaving))) as $a) {
                          echo "<li>" . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                      }
                      foreach (array_filter(array_map('trim', explode(",", $cfDana))) as $a) {
                          echo "<li>Dana darurat saya: " . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                      }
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
                      foreach (array_filter(array_map('trim', explode(",", $cfSpending))) as $a) {
                          echo "<li>" . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                      }
                      foreach (array_filter(array_map('trim', explode(",", $cfAmount))) as $a) {
                          echo "<li>Total spending saya: " . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                      }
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
                      foreach (array_filter(array_map('trim', explode(",", $cfProteksi))) as $a) {
                          echo "<li>" . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                      }
                      foreach (array_filter(array_map('trim', explode(",", $cfBudget))) as $a) {
                          echo "<li>Alokasi " . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                      }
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
                      $invParts = explode(",", str_replace("Tidak,", "Tidak;", str_replace("Ya,", "Ya;", $cfInvest)));
                      foreach ($invParts as $a) {
                          $aTrim = trim($a);
                          if ($aTrim === '') continue;
                          echo "<li>" . htmlspecialchars(str_replace(";", ",", $aTrim), ENT_QUOTES, 'UTF-8') . "</li>";
                      }
                      if ($cfRencana !== '') {
                          echo "<li>Saya berinvestasi di:</li>";
                          foreach (array_filter(array_map('trim', explode(",", $cfRencana))) as $a) {
                              echo "<li>" . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . "</li>";
                          }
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
                  if ($cfDana == "Tidak punya ( Kadang ada/ tidak ada )") { $label1 = "Need a Savior ;p"; }
                  else if ($cfSaving == "Jumlahnya rutin & konsisten setiap bulan" && ($cfDana == "Diatas 6 kali pengeluaran bulanan" || $cfDana == "Di atas 6 kali pengeluaran bulanan")) { $label1 = "Disciplined Saver"; }
                  else if ($cfSaving == "Menabung jika ada uang lebih" || $cfSaving == "Hampir setiap bulan, uang habis terus") { $label1 = "Leftover Saver"; }
                  else { $label1 = "Seasonal Saver"; }
                  echo $label1;
                ?></b></green><br>
                <yellow><b>SPENDING: <?php
                  if ($cfSpending == "Membeli semua barang yang saya mau" && $cfAmount == ">70% dari penghasilan /bln") { $label2 = "Big Spender"; }
                  else if (($cfSpending == "Merencanakan dan mencatat semua pembelian" || $cfSpending == "Merencanakan pembelian tapi tidak mencatat") && $cfAmount == "10%-30% dari penghasilan /bln") { $label2 = "Disciplined Saver"; }
                  else if ($cfAmount == "10%-30% dari penghasilan /bln") { $label2 = "Balanced Spender"; }
                  else { $label2 = "Spontaneous Spender"; }
                  echo $label2;
                ?></b></yellow><br>
                <reds><b>PROTECTION: <?php
                  if ($cfProteksi == "Belum memiliki asuransi" || $cfProteksi === '') { $label3 = "Defenseless & Unprotected"; }
                  else if ($cfBudget == "10%-30% dari penghasilan /bln") { $label3 = "Beginner"; }
                  else if ($cfBudget == "30%-50% dari penghasilan /bln") { $label3 = "Guarded"; }
                  else { $label3 = "Well-guarded Protector"; }
                  echo $label3;
                ?></b></reds>
              </h3>
              <p style="width: 650px;max-width:100%;margin-top:24px;font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 30px;color:black">
                <?php
                  if ($label3 == "Defenseless & Unprotected") {
                    echo "OOW! Jaman now, semakin sedikit loh orang-orang yang tidak memiliki proteksi seperti kamu. But it&rsquo;s never too late to start &amp; the best time to start is NOW! Hurry up, segera atur waktu untuk diskusi kebutuhan asuransimu dengan financial consultant yang kamu percaya sambil lunch or dinner ;)";
                  } else if ($label3 == "Well-guarded Protector") {
                    echo "WOW! Hanya segelintir orang saja loh yang seperti kamu yang sangat percaya &amp; sadar berasuransi. Setelah bagian proteksi terpenuhi, kamu bisa explore lebih banyak ke investasi sesuai profil resiko &amp; financial goals kamu. So, it&rsquo;s time to call your financial consultant &amp; buy them a cup of coffee ;)";
                  } else if ($label3 == "Guarded") {
                    echo "WOHOO! Menurut financial ratio, alokasi premi asuransi kamu termasuk baik loh. Pertahankan terus yah. More advance level untuk kamu, konsultasikan dengan financial consultant yang kamu percaya apakah produk-produk asuransi yang kamu ambil sudah sesuai dengan profil &amp; financial goals kamu.";
                  } else {
                    echo "GOOD START! Kamu adalah bagian dari generasi jaman now di Indonesia yang menyadari pentingnya asuransi untuk mentransfer resiko. Saatnya yang tepat bagi kamu meningkatkan proteksi kamu. Konsultasikan dengan financial consultant yang kamu percaya, tanyakan program apa yang cocok untuk melengkapi program asuransi yang sudah kamu miliki.";
                  }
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
                <p class="top-text2" style="font-size: 15px"><?php echo htmlspecialchars($usrEmpName, ENT_QUOTES, 'UTF-8'); ?></p>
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
            <div class="col-md-1">
              <img src="<?php echo base_url() ?>dist/img/icon/icon-park_future-build-three.png" style="height:48px;width:48px">
            </div>
            <div class="col-md-11" style="color: #000;">
              <b style="font-size: 20px;">Future Forecast</b>
              <p style="font-size:12px;margin-top:16px;line-height:22px;font-weight: 400;">
                <?php
                  if ($big_label == "HEALTHY/FIT") {
                    echo "Tidak sulit bagi kamu untuk memiliki pensiun terjamin, ga tergantung anak &amp; ga harus terus aktif bekerja. Kamu on-track untuk memiliki pensiun yang ideal &amp; hidup mengandalkan passive income.<br/><br/>Hidup lebih bermakna karena bisa menjadi seorang filantrofis, berbagi berkat bagi sesama, bekerja/aktifitas cuma karena suka bukan karena harus.<br/><br/>Semua terbentang di masa depanmu jika kamu terus melakukan apa yang sudah kamu lakukan selama ini.";
                  } else if ($big_label == "AVERAGE") {
                    echo "Hidup layak, cukup makan cukup tidur sudah tersedia di masa pensiun kamu. Namun untuk hidup sesuai keinginan, kamu masih butuh perencanaan keuangan yang lebih baik.<br/><br/>Kebiasaan menabung hanya untuk jangka pendek mengancam kamu pada masa pensiun masih harus bekerja loh.<br/><br/>Jika kamu belum bisa memperbaiki pola menabung, maka besar kemungkinan aset yang kamu kumpulkan harus siap kamu lepas jika ada keperluan mendesak.";
                  } else if ($big_label == "BORDERLINE") {
                    echo "Pensiun tanpa perlu memikirkan financial problems masih tanda tanya. Di hari pensiun nanti besar kemungkinan kamu masih harus bekerja atau mengelola bisnis yang menghasilkan, karena kamu masih mengandalkan active income atau 'pro-active' income (alias minta ke anak); kamu sendiri yang menentukan.<br/>Dalam 2-3 tahun ke depan, perubahan mengelola uang akan merupakan hal urgent yang perlu kamu benahi. Ingat loh penyesalan selalu datang terlambat &amp; bukan karena apa yang kamu sudah lakukan tapi karena apa yang TIDAK kamu lakukan. Pastinya kamu gak mau sengsara di hari tua kan?<br/><br/><i>Let&rsquo;s change!</i>";
                  } else {
                    echo "<i>financial problems</i> sudah dalam antrian, masa depanmu tidaklah lebih baik dari hari ini. Jika kamu terus membiasakan diri dengan gaya hidup hari ini, maka ancaman-ancaman seperti perceraian, anak-anak trauma kemiskinan, terlilit hutang yang tidak terselesaikan, stress berkepanjangan, depresi, dll bukan tidak mungkin akan menjadi bagian dari keseharian hidup kamu di depan loh.<br/><br/>Jangan biarkan ini terjadi, ubah masa depan hidupmu SEKARANG!";
                  }
                ?>
              </p>
            </div>
            <div class="clear"></div>
          </div>
        </section>
      <?php } ?>

      <section class="content">
        <div class="row">
          <div class="col-xs-12">
            <section class="content">
              <div class="col-md-12" style="margin-top: 30px">
                <div class="col-md-4" style="padding:18px 30px 36px 30px;margin-right:120px;margin-left:50px;background: #fff;">
                  <p style="font-family: Montserrat;font-size: 15px;width:100%; text-align: center; font-weight: 700;line-height: 18.29px;"><img src="<?php echo base_url() ?>dist/img/icon_file_black.png" /> &nbsp;Top 2 Histori Cek Finansial</p>
                  <div class="col-md-12" style="padding-left: 0px;padding-right: 0px">
                    <?php foreach ($histList as $k) { ?>
                      <div style="border-radius: 15px;border: thin solid #000; padding:6px 15px;width: 100%; margin-bottom: 20px">
                        <div class="col-md-9 ask-div" data-id="<?php echo htmlspecialchars((string) ($k->answerID ?? ''), ENT_QUOTES, 'UTF-8'); ?>" style="margin:0; padding: 0">
                          <div class="col-md-3 text-center" style="padding-left:0px">
                            <img src="<?php echo base_url() ?>dist/img/default-photo2.png" width="46px" height="46px" style="border-radius: 100%" />
                          </div>
                          <div class="col-md-9" style="vertical-align: middle; padding: 6px 0px;">
                            <p style="font-family: Montserrat;font-size: 13px;font-weight: 700;line-height: 14.63px;margin:0">
                              <span class="value1"><?php echo htmlspecialchars((string) ($k->nama_kontak ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                            </p>
                            <i style="font-size: 13px"><?php echo htmlspecialchars((string) ($k->email_kontak ?? ''), ENT_QUOTES, 'UTF-8'); ?></i>
                            <p style="font-family: Montserrat;font-size: 11px;font-weight: 400;line-height: 9.75px;margin:0;margin-top:4px"><?php echo !empty($k->last_update) && strtotime($k->last_update) ? date("d F Y H:i:s", strtotime($k->last_update)) : '-'; ?></p>
                          </div>
                        </div>
                        <div class="col-md-3" style="padding: 10px 0px; text-align: right;">
                          <a href="<?php echo base_url() ?>Checkfin/view_result?id=<?php echo urlencode((string) ($k->answerID ?? '')); ?>" target="_blank"><img src="<?php echo base_url() ?>dist/img/icon_edit.png" height="18px" /></a>
                        </div>
                        <div class="clear"></div>
                      </div>
                    <?php } ?>
                  </div>
                </div>

                <div class="col-md-4" style="padding:18px 30px 36px 30px;background: #fff;">
                  <p style="font-family: Montserrat;font-size: 15px;width:100%; text-align: center;font-weight: 700;line-height: 18.29px;"><img src="<?php echo base_url() ?>dist/img/icon_review_sendiri.png" /> &nbsp;Cek Finansial Lagi</p>
                  <br/>
                  <center>
                    <a href="<?php echo base_url() ?>Checkfin/start">
                      <button type="button" class="btn-start">Start</button>
                    </a>
                  </center>
                </div>
              </div>
            </section>
          </div>
        </div>
      </section>
    </div>

<!-- ==================== FIGMA SHELL (Frame 4 — Mobile 1:1 & Desktop Responsive) ==================== -->
<div class="cc-mobile-shell">
  <main class="cc-app cc-bg-diag">
    <header class="cc-connectai-top cc-fhc-top-wrap">
      <a href="<?php echo base_url('home'); ?>" class="cc-connectai-brand">
        <svg width="34" height="20" viewBox="0 0 40 22" fill="none" aria-hidden="true">
          <path d="M11.2 4.2C7.4 4.2 4.3 7.2 4.3 11s3.1 6.8 6.9 6.8c3.3 0 5.6-2.3 8.8-6.8 3.2-4.5 5.5-6.8 8.8-6.8 3.8 0 6.9 3 6.9 6.8s-3.1 6.8-6.9 6.8c-3.3 0-5.6-2.3-8.8-6.8-3.2-4.5-5.5-6.8-8.8-6.8z" stroke="#BD0306" stroke-width="3.6" stroke-linecap="round"/>
        </svg>
        <span>Connect AI</span>
      </a>
      <div class="cc-connectai-sub">Financial Health Check</div>
      <?php if ($hasData): ?>
        <a href="#shareDialog" data-toggle="modal" class="cc-fhc-share-btn" aria-label="Share Result">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.6" y1="13.5" x2="15.4" y2="17.5"/><line x1="15.4" y1="6.5" x2="8.6" y2="10.5"/></svg>
        </a>
      <?php endif; ?>
    </header>

    <div class="cc-fhc-page">
      <section class="cc-fhc-hero">
        <div>
          <h1 class="cc-fhc-hero-h">Financial<br>Health Check</h1>
          <p class="cc-fhc-hero-p">Pahami kondisi finansialmu saat ini, temukan area yang perlu diperkuat dan dapatkan rekomendasi langkah berikutnya.</p>
        </div>
        <div class="cc-fhc-3d-wrap">
          <img src="<?php echo base_url('dist/img/figma/fhc_3d_chart_shield.png'); ?>" alt="Financial Health Check">
        </div>
      </section>

      <section class="cc-fhc-strip">
        <div class="cc-fhc-strip-item">
          <svg width="27" height="27" viewBox="0 0 24 24" fill="none" style="flex-shrink:0"><circle cx="12" cy="12" r="9" stroke="#D50200" stroke-width="2"/><circle cx="12" cy="12" r="5" stroke="#D50200" stroke-width="2"/><circle cx="12" cy="12" r="2" fill="#D50200"/></svg>
          <span>Personal<br>&amp; Relevan</span>
        </div>
        <div class="cc-fhc-strip-item">
          <svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="2" style="flex-shrink:0"><rect x="3" y="13" width="4" height="8" rx="1"/><rect x="10" y="9" width="4" height="12" rx="1"/><rect x="17" y="4" width="4" height="17" rx="1"/></svg>
          <span>Berdasarkan<br>Kondisi Nyata</span>
        </div>
        <div class="cc-fhc-strip-item">
          <svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="2" style="flex-shrink:0"><path d="M12 2l8 4v6c0 5-3.4 9.2-8 10-4.6-.8-8-5-8-10V6l8-4z"/><path d="M9 12l2 2 4-4"/></svg>
          <span>Rekomendasi<br>Praktis</span>
        </div>
      </section>

      <section class="cc-fhc-self-card">
        <div class="cc-fhc-self-head">
          <div class="cc-fhc-self-left">
            <span class="cc-circle-red">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="#FFFFFF"><circle cx="12" cy="8" r="4"/><path d="M4.5 19.5c0-3.6 3.4-5.8 7.5-5.8s7.5 2.2 7.5 5.8V21h-15v-1.5z"/></svg>
            </span>
            <div>
              <div class="cc-fhc-self-title">Untuk Diri Sendiri</div>
              <p class="cc-fhc-self-sub"><?php echo $hasData ? 'Lihat hasil assessment yang terakhir kamu lakukan.' : 'Mulai assessment untuk melihat skor 6 pilar finansialmu.'; ?></p>
            </div>
          </div>
          <?php if ($hasData): ?>
            <span class="cc-fhc-tested-pill">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="9.5" fill="#0D914B"/><path d="M6 10.2l2.6 2.6L14 7.4" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <span>Sudah pernah test</span>
            </span>
          <?php endif; ?>
        </div>

        <?php if ($hasData): ?>
          <div class="cc-fhc-score-box">
            <div class="cc-ring-wrap">
              <svg viewBox="0 0 108 108" aria-hidden="true">
                <defs>
                  <linearGradient id="fhcTrack4" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#DFDFDF"/>
                    <stop offset="100%" stop-color="#F8F8F8"/>
                  </linearGradient>
                  <linearGradient id="fhcArc4" x1="100%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#E22528"/>
                    <stop offset="100%" stop-color="#BD0306"/>
                  </linearGradient>
                </defs>
                <circle cx="54" cy="54" r="<?php echo $r; ?>" fill="none" stroke="url(#fhcTrack4)" stroke-width="14"/>
                <circle cx="54" cy="54" r="<?php echo $r; ?>" fill="none" stroke="url(#fhcArc4)" stroke-width="14" stroke-linecap="round"
                        stroke-dasharray="<?php echo round($circ, 1); ?>"
                        stroke-dashoffset="<?php echo round($dashOffset, 1); ?>"/>
              </svg>
              <div class="cc-ring-val"><?php echo $score; ?></div>
              <div class="cc-ring-sub">/100</div>
            </div>

            <div>
              <div class="cc-fhc-status-badge <?php echo htmlspecialchars($m['badge_class'], ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars($m['status'], ENT_QUOTES, 'UTF-8'); ?>
              </div>
              <p class="cc-fhc-status-note"><?php echo htmlspecialchars($m['summary'], ENT_QUOTES, 'UTF-8'); ?></p>
              <p class="cc-fhc-status-date">Terakhir diisi : <?php echo htmlspecialchars($m['last_update_label'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
          </div>
        <?php else: ?>
          <div style="background:#FFFFFF;border-radius:19px;padding:16px;text-align:center;">
            <p class="cc-fhc-status-note" style="margin:0 0 12px;"><?php echo htmlspecialchars($m['summary'], ENT_QUOTES, 'UTF-8'); ?></p>
            <a href="<?php echo base_url('Checkfin/start'); ?>" class="cc-btn-red cc-btn-block">Mulai Sekarang</a>
          </div>
        <?php endif; ?>
      </section>

      <?php if ($hasData): ?>
        <div style="display:flex;flex-direction:column;gap:11px;">
          <a href="<?php echo base_url('Checkfin/start'); ?>" class="cc-btn-silver cc-btn-block">
            <span>Update Nilai</span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-15.5-6.3L3 8m0-5v5h5"/><path d="M3 12a9 9 0 0 0 15.5 6.3L21 16m0 5v-5h-5"/></svg>
          </a>
          <a href="<?php echo base_url('Checkfin/result?id=' . urlencode($ansId)); ?>" class="cc-btn-red cc-btn-block">
            <span>Lihat Hasil Lengkap</span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h4"/></svg>
          </a>
        </div>
      <?php endif; ?>

      <a href="<?php echo $otherHref; ?>" class="cc-fhc-other-card">
        <span class="cc-circle-gray">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="#FFFFFF"><circle cx="9.5" cy="8.5" r="3.4"/><path d="M3.5 19c0-3 2.7-4.8 6-4.8s6 1.8 6 4.8v1.2h-12V19z"/><circle cx="16.5" cy="9.5" r="2.6"/><path d="M15.4 14.3c2.4.4 4.6 1.8 4.6 4.4V20h-4v-1.3c0-1.6-.6-3-1.6-4.1.3-.2.7-.3 1-.3z"/></svg>
        </span>
        <div>
          <div class="cc-fhc-self-title">Untuk Orang Lain</div>
          <p class="cc-fhc-self-sub" style="font-size:11px;">Bantu keluarga, pasangan, atau klien Anda mengecek kebutuhannya.</p>
        </div>
      </a>

      <?php if (count($histList) > 0): ?>
        <section class="cc-fhc-hist-wrap">
          <h2 class="cc-fhc-hist-hd">Histori Cek Finansial (Top 2)</h2>
          <?php foreach ($histList as $k): ?>
            <a href="<?php echo base_url('Checkfin/view_result?id=' . urlencode((string) ($k->answerID ?? ''))); ?>" class="cc-fhc-hist-item">
              <div>
                <div class="cc-fhc-hist-name"><?php echo htmlspecialchars((string) ($k->nama_kontak ?? 'Hasil Cek Finansial'), ENT_QUOTES, 'UTF-8'); ?></div>
                <p class="cc-fhc-hist-date"><?php echo !empty($k->last_update) && strtotime($k->last_update) ? date("d M Y H:i", strtotime($k->last_update)) : '-'; ?></p>
              </div>
              <svg width="10" height="16" viewBox="0 0 10 18" fill="none" aria-hidden="true"><path d="M2 2l6 7-6 7" stroke="#BD0306" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
          <?php endforeach; ?>
        </section>
      <?php endif; ?>
    </div>
  </main>
</div>
  </div>
</div>

<?php include "includes/footer.php"; ?>
<?php include "includes/reason-dialog.php"; ?>
<?php if (function_exists('imagecreate') && isset($qrgen) && is_object($qrgen)): ?>
<?php include "includes/share_dialog.php"; ?>
<?php else: ?>
<?php echo cc_render_share_dialog_fallback(isset($linkUrl) ? $linkUrl : ''); ?>
<?php endif; ?>

<script>
if (window.matchMedia && window.matchMedia('(min-width: 769px)').matches) {
    var s = document.createElement('script');
    s.src = '<?php echo base_url("dist/js/has_klaim.js"); ?>?v=20261209';
    document.body.appendChild(s);
}
</script>
</body>
</html>
