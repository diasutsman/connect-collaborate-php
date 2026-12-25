<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Financial Health Check</title>
    <?php include "includes/include_js_css.php"; ?>
    <?php include "includes/cc_figma_head.php"; ?>
    <style>
        /* ==================== DESKTOP ADMINLTE (>=769px) — PROD PARITY ==================== */
        @media (min-width: 769px) {
            body { background: #ecf0f5 !important; }
            .cc-desktop-shell .nav-container { text-align: left; margin: 20px; }
            .cc-desktop-shell .nav-tabs { display: inline-block; border-bottom: none; }
            .cc-desktop-shell .nav-tabs>li>a {
                display: inline-flex;
                align-items: center;
                padding: 12px 24px 12px 5px;
                font-size: 20px;
                color: white;
                background-color: #BEBEBE;
                border-radius: 15px;
                text-decoration: none;
                outline: none;
                height: 110px;
                width: 180px;
                transition: all 360ms;
            }
            .cc-desktop-shell .nav-tabs>li>a:hover,
            .cc-desktop-shell .nav-tabs>li.active>a,
            .cc-desktop-shell .nav-tabs>li>a.pass,
            .cc-desktop-shell .nav-tabs>li.active>a:hover,
            .cc-desktop-shell .nav-tabs>li.active>a:focus {
                background-color: #C40000;
                color: white;
                outline: none;
                height: 110px;
                width: 180px;
            }
            .cc-desktop-shell .tab-content { padding: 20px; border: 1px solid #ddd; border-radius: 15px; border-top: none; }
            .cc-desktop-shell .containers { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; width: 100%; margin-bottom: 20px; }
            .cc-desktop-shell .content-box { background-color: white; padding: 10px; border-radius: 10px; border: 1px solid #ddd; box-sizing: border-box; width: 100%; margin-bottom: 20px; }
            .cc-desktop-shell .tabsmall { width: 15.66%; margin-right: 1%; }
            .cc-desktop-shell .hero-unit { height: 154px; width: 100%; color: #fff; margin: 24px 10px 0; border-radius: 12px; padding: 1px; background-color: #fff; }
            .cc-desktop-shell .tab-links { width: 100%; font-size: 20px; display: inline-block; }
            .cc-desktop-shell .tab-contents { display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px; margin-top: 10px; }
            .cc-desktop-shell .tab-icons { width: 32px; }
            .cc-desktop-shell .tab-descriptions { font-family: Montserrat, sans-serif; font-size: 10px; font-weight: 300; }
        }
        @media (min-width: 769px) and (max-width: 1368px) {
            .cc-desktop-shell .tabsmall { width: 17.5%; margin-right: 0.5%; }
            .cc-desktop-shell .nav-tabs>li>a,
            .cc-desktop-shell .nav-tabs>li.active>a,
            .cc-desktop-shell .nav-tabs>li>a.pass { width: 100%; }
            .cc-desktop-shell .containers { grid-template-columns: repeat(1, 1fr); }
        }

        /* ==================== MOBILE FIGMA 1:1 (2A..2H) ==================== */
        @media (max-width: 768px) {
            body { margin: 0 !important; padding: 0 !important; background: #FFFFFF !important; overflow-x: hidden !important; }
            .main-footer { display: block !important; background: transparent !important; border: 0 !important; padding: 0 !important; margin: 0 !important; height: 0 !important; min-height: 0 !important; overflow: visible !important; }
            .main-footer .icon-grid2, .floating-wrapper { display: none !important; }
        }

        .cc-fhc-step { display: none; min-height: 100vh; flex-direction: column; justify-content: space-between; padding: 16px 26px 34px; }
        .cc-fhc-step.active { display: flex; }

        /* 2A Splash */
        .cc-2a-h1 { font-size: 40px; font-weight: 700; font-style: italic; line-height: 40px; color: #000000; margin: 14px 0 12px; }
        .cc-2a-desc { font-size: 15px; font-weight: 500; line-height: 25px; color: #000000; margin: 0 0 14px; }
        .cc-2a-visual {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 8px 0 18px;
        }
        .cc-2a-visual::after {
            content: '';
            position: absolute;
            bottom: 4px;
            width: 280px;
            height: 54px;
            border-radius: 50%;
            background: rgba(251, 165, 167, 0.52);
            filter: blur(12.8px);
            z-index: 1;
        }
        .cc-2a-visual img { position: relative; z-index: 2; width: 330px; max-width: 96%; height: auto; object-fit: contain; }
        .cc-2a-bullets { display: flex; flex-direction: column; gap: 14px; margin: 10px 0 24px; }
        .cc-2a-bullet { display: flex; align-items: center; gap: 14px; font-size: 15px; font-weight: 600; color: #000000; }
        .cc-2a-cta {
            max-width: 303px;
            width: 100%;
            margin: 0 auto;
            justify-content: space-between;
            padding: 0 24px;
        }

        /* Form steps 2B..2G */
        .cc-fhc-step-head { display: flex; align-items: center; gap: 14px; margin: 20px 0 18px; }
        .cc-fhc-step-title { font-size: 20px; font-weight: 700; line-height: 25px; color: #000000; margin: 0; }
        .cc-fhc-intro { font-size: 15px; font-weight: 700; line-height: 22px; color: #000000; margin: 0 0 18px; }

        /* 2B Borderless Gender Pills */
        .cc-gender-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .cc-gender-btn {
            height: 57px;
            border-radius: 21px;
            border: 0;
            background: #F4F4F4;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 0 12px;
            font-family: var(--cc-font-sans);
            font-size: 15px;
            font-weight: 600;
            color: #000000;
            cursor: pointer;
            transition: background 0.14s ease;
        }
        .cc-gender-btn.active {
            background: #FFECEC;
            color: #000000;
        }

        /* 2B Styled DOB Pill */
        .cc-dob-wrap {
            position: relative;
            height: 51px;
            border-radius: 21px;
            background: #F4F4F4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 18px 0 22px;
            cursor: pointer;
        }
        .cc-dob-left {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            font-weight: 600;
            color: #000000;
            min-width: 0;
        }
        .cc-dob-left.is-placeholder { color: #7A7A7A; font-weight: 500; }
        .cc-dob-native {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 3;
        }

        /* 2B Centered Tanggungan Select Pills */
        .cc-2col { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .cc-select-center {
            text-align: center;
            text-align-last: center;
            padding-left: 14px !important;
            padding-right: 34px !important;
            font-weight: 700 !important;
        }

        /* Collapsible optional contact/habit drawer */
        .cc-fhc-opt-details {
            margin-top: 14px;
            border-radius: 14px;
            background: #F8F8F8;
            padding: 10px 14px;
        }
        .cc-fhc-opt-details summary {
            font-size: 12px;
            font-weight: 600;
            color: #555555;
            cursor: pointer;
            list-style: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .cc-fhc-opt-details summary::-webkit-details-marker { display: none; }
        .cc-fhc-opt-body { margin-top: 12px; }

        /* 2C/2F/2G Checkboxes + Detail chip */
        .cc-fhc-check-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .cc-fhc-detail-chip {
            border: 1.5px solid #BD0306;
            background: #FFECEC;
            color: #BD0306;
            border-radius: 14px;
            padding: 4px 10px;
            font-family: var(--cc-font-sans);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            flex-shrink: 0;
        }
        .cc-fhc-hint-msg {
            font-size: 12px;
            font-weight: 600;
            color: #BD0306;
            margin: 8px 0 0;
            min-height: 16px;
        }
        .cc-check-item.is-disabled { opacity: 0.45; pointer-events: none; }

        /* 2D Sisa dana box */
        .cc-sisa-box {
            background: #F5F5F5;
            border-radius: 11px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 8px;
        }
        .cc-sisa-lbl { font-size: 20px; font-weight: 700; line-height: 24px; color: #BD0306; margin: 0 0 3px; }
        .cc-sisa-val { font-size: 24px; font-weight: 700; line-height: 28px; color: #000000; margin: 0; }

        /* Footer nav arrows */
        .cc-fhc-nav-row { padding-top: 20px; }
        .cc-fhc-nav-row .cc-btn-silver,
        .cc-fhc-nav-row .cc-btn-red {
            justify-content: space-between;
            padding: 0 18px;
            font-size: 15px;
        }

        /* 2H Analyzing Screen */
        .cc-2h-screen {
            align-items: center;
            justify-content: space-between;
            text-align: center;
            padding-top: 12px;
        }
        .cc-2h-rings {
            position: relative;
            width: 158px;
            height: 158px;
            margin: 18px auto 26px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cc-2h-outer-spin {
            position: absolute;
            inset: 0;
            width: 158px;
            height: 158px;
            animation: ccSpin 6s linear infinite;
        }
        .cc-2h-inner-ring {
            position: absolute;
            width: 142px;
            height: 142px;
            border-radius: 50%;
            border: 10px solid #E6E6E6;
        }
        .cc-2h-title {
            font-size: 20px;
            font-weight: 700;
            line-height: 26px;
            color: #000000;
            margin: 0 0 26px;
        }
        .cc-2h-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
            width: 100%;
            max-width: 312px;
            margin: 0 auto;
            text-align: left;
        }
        .cc-2h-row {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 15px;
            font-weight: 600;
            line-height: 20px;
            color: #000000;
        }
        .cc-2h-check {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #BD0306;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        @media (prefers-reduced-motion: reduce) {
            .cc-2h-outer-spin { animation: none !important; }
        }
    </style>
</head>
<body class="bd-finansial hold-transition sidebar-mini bd-gray">
<?php
$modeVal = (isset($mode) && $mode === 'other') ? 'other' : 'self';
$isSelf = ($modeVal === 'self');
$usr = isset($users) && is_object($users) ? $users : null;
$lat = ($isSelf && isset($latest) && is_object($latest)) ? $latest : null;

$defName = ($lat && !empty($lat->nama_kontak))
    ? (string) $lat->nama_kontak
    : ($isSelf && $usr && !empty($usr->employee_name) ? (string) $usr->employee_name : '');

$rawGender = ($lat && !empty($lat->gender_kontak))
    ? (string) $lat->gender_kontak
    : ($isSelf && $usr && !empty($usr->Sex) ? (string) $usr->Sex : 'M');
$defGender = (in_array(strtolower($rawGender), array('f', 'female', 'wanita', 'perempuan'), true)) ? 'F' : 'M';

$defDob = ($lat && !empty($lat->dob_kontak) && strtotime($lat->dob_kontak))
    ? date('Y-m-d', strtotime($lat->dob_kontak))
    : '';
$defEmail = ($lat && !empty($lat->email_kontak))
    ? (string) $lat->email_kontak
    : ($isSelf && $usr && !empty($usr->Email) ? (string) $usr->Email : '');
$defPhone = ($lat && !empty($lat->phone_kontak))
    ? (string) $lat->phone_kontak
    : ($isSelf && $usr && !empty($usr->Phone) ? (string) $usr->Phone : '');
$defAddr = ($lat && !empty($lat->address_kontak)) ? (string) $lat->address_kontak : '';

$defTang1 = ($lat && isset($lat->tanggungan) && $lat->tanggungan !== '') ? max(0, min(10, (int) $lat->tanggungan)) : 0;
$defTang2 = ($lat && isset($lat->tanggungan2) && $lat->tanggungan2 !== '') ? max(0, min(10, (int) $lat->tanggungan2)) : 0;

$latGoalsStr   = ($lat && isset($lat->goals)) ? (string) $lat->goals : '';
$latGoalsOther = ($lat && isset($lat->goals_lainnya)) ? (string) $lat->goals_lainnya : '';
$latDana       = ($lat && isset($lat->dana)) ? (string) $lat->dana : '';
$latProtStr    = ($lat && isset($lat->proteksi)) ? (string) $lat->proteksi : '';
$latInvest     = ($lat && isset($lat->investasi)) ? (string) $lat->investasi : '';
$latRencanaStr = ($lat && isset($lat->rencana)) ? (string) $lat->rencana : '';
$latSaving     = ($lat && isset($lat->saving)) ? (string) $lat->saving : '';
$latSpending   = ($lat && isset($lat->spending)) ? (string) $lat->spending : '';
$latAmount     = ($lat && isset($lat->amount)) ? (string) $lat->amount : '';
$latPensiun    = ($lat && isset($lat->pensiun)) ? (string) $lat->pensiun : '';

// Only pre-fill income/expense if previous record actually stored numeric rupiah (not legacy % bracket strings)
$defIncomeNum = ($lat && isset($lat->budget) && preg_match('/^\d{5,}$/', trim((string) $lat->budget))) ? (int) $lat->budget : 0;
$defExpenseNum = ($lat && isset($lat->fund) && preg_match('/^\d{5,}$/', trim((string) $lat->fund))) ? (int) $lat->fund : 0;
$defIncomeFmt = $defIncomeNum > 0 ? ('Rp ' . number_format($defIncomeNum, 0, ',', '.')) : '';
$defExpenseFmt = $defExpenseNum > 0 ? ('Rp ' . number_format($defExpenseNum, 0, ',', '.')) : '';

$monthsId = array(1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember');
$defDobDisplay = 'Pilih tanggal lahir';
if ($defDob !== '' && strtotime($defDob)) {
    $tsDob = strtotime($defDob);
    $defDobDisplay = date('j', $tsDob) . ' ' . $monthsId[(int) date('n', $tsDob)] . ' ' . date('Y', $tsDob);
}

$deskName  = $isSelf ? (string) $this->session->userdata('name') : '';
$deskEmail = $isSelf ? (string) $this->session->userdata('email') : '';
$deskPhone = $isSelf ? (string) $this->session->userdata('phone') : '';
$deskSex   = ($isSelf && $usr && isset($usr->Sex)) ? (string) $usr->Sex : '';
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

      <section class="content">
        <div class="hero-unit">
          <div class="nav-container">
            <ul class="nav nav-tabs horizontal">
              <li class="active tabsmall">
                <a href="#profile" id="tab1" aria-selected="false" class="tab-links">
                  <div class="tab-contents">
                    <img class="tab-icons" src="<?php echo base_url() ?>dist/img/icon_klaim.png" alt="Profile" />
                    Profile<br><br>
                    <p class="tab-descriptions">My Profile Data</p>
                  </div>
                </a>
              </li>
              <li class="tabsmall">
                <a href="#goals" id="tab2" aria-selected="false" class="tab-links">
                  <div class="tab-contents">
                    <img class="tab-icons" src="<?php echo base_url() ?>dist/img/icon/goals.png" alt="Goals Icon" />
                    Goals<br><br>
                    <p class="tab-descriptions">My Financial Goals</p>
                  </div>
                </a>
              </li>
              <li class="tabsmall">
                <a href="#savings" aria-selected="false" id="tab3" class="tab-links">
                  <div class="tab-contents">
                    <img class="tab-icons" src="<?php echo base_url() ?>dist/img/icon/money.png" alt="Saving Icon" />
                    Savings<br><br>
                    <p class="tab-descriptions">My Savings</p>
                  </div>
                </a>
              </li>
              <li class="tabsmall">
                <a href="#spending" id="tab4" aria-selected="false" class="tab-links">
                  <div class="tab-contents">
                    <img class="tab-icons" src="<?php echo base_url() ?>dist/img/icon/spending.png" alt="Spending Icon" />
                    Spending<br><br>
                    <p class="tab-descriptions">Tipe Spending Saya</p>
                  </div>
                </a>
              </li>
              <li class="tabsmall">
                <a href="#protection" id="tab5" aria-selected="false" class="tab-links">
                  <div class="tab-contents">
                    <img class="tab-icons" src="<?php echo base_url() ?>dist/img/icon/protect.png" alt="Protection Icon" />
                    Protection<br><br>
                    <p class="tab-descriptions">Proteksi yang di miliki</p>
                  </div>
                </a>
              </li>
              <li class="tabsmall">
                <a href="#investment" id="tab6" aria-selected="false" class="tab-links">
                  <div class="tab-contents">
                    <img class="tab-icons" src="<?php echo base_url() ?>dist/img/icon/invest.png" alt="Investment Icon" />
                    Investment<br><br>
                    <p class="tab-descriptions">Investasi yang di miliki</p>
                  </div>
                </a>
              </li>
            </ul>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <div class="box-body">
              <div class="nav-tabs-custom" style="margin-top: 25px;box-shadow: none">
                <div class="tab-content" style="padding:0;border:none">
                  <div class="tab-pane active" id="profile">
                    <div class="content-box" style="padding: 50px">
                      <div class="col-md-12"><h4><b>Questionaire Profile</b></h4></div>
                      <div class="col-md-6">
                        <br><b style="font-size: 14px">Nama</b>
                        <div style="display: flex;margin-top: 10px;">
                          <input type="text" id="txtname" name="name" value="<?php echo htmlspecialchars($deskName, ENT_QUOTES, 'UTF-8'); ?>" required class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                        </div>
                        <div class="error" style="margin-top: 18px;" id="error_name"></div>
                      </div>
                      <div class="col-md-6">
                        <br><b style="font-size: 14px">Jenis Kelamin</b><br><br>
                        <div class="radio-container">
                          <input type="radio" id="radio_male" name="gender" value="M" <?php echo ($deskSex === "M") ? "checked" : ""; ?>>
                          <label for="radio_male">Male</label>
                          &nbsp;&nbsp;
                          <input type="radio" id="radio_female" name="gender" value="F" <?php echo ($deskSex === "F") ? "checked" : ""; ?>>
                          <label for="radio_female">Female</label>
                        </div>
                        <div class="error" style="margin-top: 18px;" id="error_gender"></div>
                      </div>
                      <div class="clear"></div>
                      <hr style="border: 1px solid #BBB;width: 96%;margin:40px 0px 10px 0px">
                      <div class="col-md-6">
                        <br><b style="font-size: 14px">Email</b>
                        <div style="display: flex; margin-top: 10px;">
                          <input type="email" id="txtemail" name="email" value="<?php echo htmlspecialchars($deskEmail, ENT_QUOTES, 'UTF-8'); ?>" required class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                        </div>
                        <div class="error" style="margin-top: 18px;" id="error_email"></div>
                      </div>
                      <div class="col-md-6">
                        <br /><b style="font-size: 14px">Address</b>
                        <div style="display: flex; margin-top: 10px;">
                          <input type="text" id="txtaddress" name="address" class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                        </div>
                        <div class="error" style="margin-top: 18px;" id="error_address"></div>
                      </div>
                      <div class="clear"></div>
                      <hr style="border: 1px solid #BBB;width: 96%;margin:40px 0px 10px 0px">
                      <div class="col-md-6">
                        <br /><b style="font-size: 14px">Phone</b>
                        <div style="display: flex; margin-top: 10px;">
                          <input type="text" id="txtphone" name="phone" class="form__input" value="<?php echo htmlspecialchars($deskPhone, ENT_QUOTES, 'UTF-8'); ?>" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                        </div>
                        <div class="error" style="margin-top: 18px;" id="error_phone"></div>
                      </div>
                      <div class="col-md-6">
                        <br /><b style="font-size: 14px;">Tanggal Lahir</b>
                        <div style="display: flex;margin-top: 10px;">
                          <input type="date" id="txtdob" name="dob" class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                        </div>
                        <div class="error" style="margin-top: 18px;" id="error_dob"></div>
                      </div>
                      <div class="clear"></div>
                      <hr style="border: 1px solid #BBB;width: 96%;margin:40px 0px 10px 0px">
                      <div class="col-md-6">
                        <br /><b style="font-size: 14px">Jumlah Tanggungan Orang Tua</b>
                        <div style="display: flex; margin-top: 10px;">
                          <input type="text" id="txttanggungan" name="tanggungan" class="form__input" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                        </div>
                        <div class="error" style="margin-top: 18px;" id="error_tanggungan"></div>
                      </div>
                      <div class="col-md-6">
                        <br /><b style="font-size: 14px">Jumlah Tanggungan Anak</b>
                        <div style="display: flex; margin-top: 10px;">
                          <input type="text" id="txttanggungan2" name="tanggungan2" class="form__input" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                        </div>
                        <div class="error" style="margin-top: 18px;" id="error_tanggungan2"></div>
                      </div>
                      <div class="clear"></div>
                    </div>
                  </div>

                  <div class="tab-pane" id="goals">
                    <div class="containers">
                      <div class="content-box" style="padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">My financial goals (maksimal pilih 3)</div>
                        <div style="margin-top: 14px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="goals" class="goals" value="Melunasi hutang dan bisa bernapas lega">&nbsp; Melunasi hutang dan bisa bernapas lega</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="goals" class="goals" value="Membeli rumah pertama & bebas dari kontraktor">&nbsp; Membeli rumah pertama &amp; bebas dari kontraktor</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="goals" class="goals" value="Menikmati hidup ( travelling, melakukan hobi, beli mobil )">&nbsp; Menikmati hidup ( travelling, melakukan hobi, beli mobil )</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="goals" class="goals" value="Menyiapkan anak bisa kuliah di tempat terbaik">&nbsp; Menyiapkan anak bisa kuliah di tempat terbaik</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="goals" class="goals" value="Menyiapkan pesiun yang asik & tidak bergantung dengan orang lain">&nbsp; Menyiapkan pesiun yang asik &amp; tidak bergantung dengan orang lain</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="goals" class="goals" value="Menyiapkan warisan">&nbsp; Menyiapkan warisan</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="goals" class="goals" value="Charity & kegiatan sosial">&nbsp; Charity &amp; kegiatan sosial</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="goals" class="goals" value="Ibadah keagamaan">&nbsp; Ibadah keagamaan</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" id="lainnya" name="goals" class="goals" value="Lainnya">&nbsp; Lainnya</label></div>
                        <div style="display: flex; margin-left: 15px;"><input type="text" id="goals_lainnya" name="goals_lainnya" class="form__input" style="border-radius: 20px;width:80%;margin-top: 8px; padding: 4px;"></div>
                        <div class="error" style="margin-top: 18px" id="error_goals"></div>
                      </div>
                    </div>
                  </div>

                  <div class="tab-pane" id="savings">
                    <div class="containers">
                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;">Cara Saya menabung setiap bulan</div>
                        <div style="margin-top: 14px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="saving" class="saving" value="Jumlahnya rutin & konsisten setiap bulan">&nbsp; Jumlahnya rutin &amp; konsisten setiap bulan</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="saving" class="saving" value="Rutin nabung bila ada maunya (beli rumah/liburan/hobi)">&nbsp; Rutin nabung bila ada maunya (beli rumah/liburan/hobi)</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="saving" class="saving" value="Menabung jika ada uang lebih">&nbsp; Menabung jika ada uang lebih</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="saving" class="saving" value="Hampir setiap bulan, uang habis terus">&nbsp; Hampir setiap bulan, uang habis terus</label></div>
                        <div class="error" style="margin-top: 18px" id="error_saving"></div>
                      </div>
                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;">Dana darurat yang saya miliki</div>
                        <div style="margin-top: 14px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="dana" class="dana" value="Di atas 6 kali pengeluaran bulanan">&nbsp; Di atas 6 kali pengeluaran bulanan</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="dana" class="dana" value="3-6 kali pengeluaran bulanan">&nbsp; 3-6 kali pengeluaran bulanan</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="dana" class="dana" value="Dibawah 3 kali pengeluaran bulanan">&nbsp; Dibawah 3 kali pengeluaran bulanan</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="dana" class="dana" value="Tidak punya ( Kadang ada/ tidak ada )">&nbsp; Tidak punya ( Kadang ada/ tidak ada )</label></div>
                        <div class="error" style="margin-top: 18px" id="error_dana"></div>
                      </div>
                      <div class="content-box" style="height: 270px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;">Rutin menyisihkan 10-20% penghasilan untuk dana masa depan ( pendidikan anak &amp; pensiun )</div>
                        <div style="margin-top: 14px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="pensiun" class="pensiun" value="Ya">&nbsp; Ya</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="pensiun" class="pensiun" value="Tidak">&nbsp; Tidak</label></div>
                        <div class="error" style="margin-top: 18px" id="error_pensiun"></div>
                      </div>
                    </div>
                  </div>

                  <div class="tab-pane" id="spending">
                    <div class="containers">
                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;">Tipe spending saya</div>
                        <div style="margin-top: 14px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="spending" class="spending" value="Merencanakan dan mencatat semua pembelian">&nbsp; Merencanakan dan mencatat semua pembelian</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="spending" class="spending" value="Merencanakan pembelian tapi tidak mencatat">&nbsp; Merencanakan pembelian tapi tidak mencatat</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="spending" class="spending" value="Cenderung spontan tanpa perencanaan sebelumnya">&nbsp; Cenderung spontan tanpa perencanaan sebelumnya</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="spending" class="spending" value="Membeli semua barang yang saya mau">&nbsp; Membeli semua barang yang saya mau</label></div>
                        <div class="error" style="margin-top: 18px" id="error_spending"></div>
                      </div>
                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;">Total spending saya</div>
                        <div style="margin-top: 14px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="amount" class="amount" value="10%-30% dari penghasilan /bln">&nbsp; 10%-30% dari penghasilan /bln</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="amount" class="amount" value="30%-50% dari penghasilan /bln">&nbsp; 30%-50% dari penghasilan /bln</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="amount" class="amount" value="50%-70% dari penghasilan /bln">&nbsp; 50%-70% dari penghasilan /bln</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="amount" class="amount" value=">70% dari penghasilan /bln">&nbsp; &gt;70% dari penghasilan /bln</label></div>
                        <div class="error" style="margin-top: 18px" id="error_amount"></div>
                      </div>
                    </div>
                  </div>

                  <div class="tab-pane" id="protection">
                    <div class="containers">
                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;">Jenis proteksi yang saya miliki saat ini (Boleh pilih lebih dari satu)</div>
                        <div style="margin-top: 14px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="proteksi" class="proteksi" id="jiwa" value="Asuransi jiwa">&nbsp; Asuransi jiwa &nbsp;<button type="button" style="padding:6px 30px" data-ans="Asuransi jiwa" class="btn-start btDetailJiwa">Detail</button></label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="proteksi" class="proteksi" id="rs" value="Kartu asuransi rumah sakit (pribadi / kantor)">&nbsp; Kartu asuransi rumah sakit (pribadi / kantor) &nbsp;<button type="button" style="padding:6px 30px" data-ans="Kartu asuransi rumah sakit (pribadi / kantor)" class="btn-start btDetailRS">Detail</button></label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="proteksi" class="proteksi" id="kritis" value="Sakit kritis">&nbsp; Sakit kritis &nbsp;<button type="button" data-ans="Sakit kritis" style="padding:6px 30px" class="btn-start btDetail">Detail</button></label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="proteksi" class="proteksi" value="Proteksi Hutang">&nbsp; Proteksi Hutang</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="proteksi" class="proteksi" value="Warisan">&nbsp; Warisan</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="proteksi" class="proteksi" id="no-protection" value="Belum memiliki asuransi">&nbsp; Belum memiliki asuransi</label></div>
                        <div class="error" style="margin-top: 18px" id="error_proteksi"></div>
                      </div>
                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;">Alokasi budget rutin untuk proteksi</div>
                        <div style="margin-top: 14px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="budget" class="budget" value="10%-30% dari penghasilan /bln">&nbsp; 10%-30% dari penghasilan /bln</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="budget" class="budget" value="30%-50% dari penghasilan /bln">&nbsp; 30%-50% dari penghasilan /bln</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="budget" class="budget" value="50%-70% dari penghasilan /bln">&nbsp; 50%-70% dari penghasilan /bln</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="budget" class="budget" value=">70% dari penghasilan /bln">&nbsp; &gt;70% dari penghasilan /bln</label></div>
                        <div class="error" style="margin-top: 18px" id="error_budget"></div>
                      </div>
                    </div>
                  </div>

                  <div class="tab-pane" id="investment">
                    <div class="containers">
                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;">Apakah saya rutin berinvestasi</div>
                        <div style="margin-top: 14px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="investasi" class="investasi" value="Ya, saya selalu menyisihkan sebagian penghasilan saya untuk berinvestasi">&nbsp; Ya, saya selalu menyisihkan sebagian penghasilan saya untuk berinvestasi</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="investasi" class="investasi" value="Kadang-kadang sesuai keadaan">&nbsp; Kadang-kadang sesuai keadaan</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" id="chkNotInvest" name="investasi" class="investasi" value="Tidak, saya tidak berinvestasi">&nbsp; Tidak, saya tidak berinvestasi</label></div>
                        <div class="error" style="margin-top: 18px" id="error_investasi"></div>
                      </div>
                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;">Saya berinvestasi di ( boleh pilih lebih dari satu )</div>
                        <div style="margin-top: 14px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="rencana" class="rencana" value="Logam mulia">&nbsp; Logam mulia</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="rencana" class="rencana" value="Deposito">&nbsp; Deposito</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="rencana" class="rencana" value="Obligasi">&nbsp; Obligasi</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="rencana" class="rencana" value="Reksa dana">&nbsp; Reksa dana</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="rencana" class="rencana" value="Saham">&nbsp; Saham</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="rencana" class="rencana" value="Peer to peer landing">&nbsp; Peer to peer landing</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="rencana" class="rencana" value="Properti">&nbsp; Properti</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="rencana" class="rencana" value="Valuta asing">&nbsp; Valuta asing</label></div>
                        <div class="error" style="margin-top: 18px" id="error_rencana"></div>
                      </div>
                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;">Alokasi dana untuk investasi saya</div>
                        <div style="margin-top: 14px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="fund" class="fund" value="< 10% dari penghasilan /bln">&nbsp; &lt; 10% dari penghasilan /bln</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="fund" class="fund" value="10%-20% dari penghasilan /bln">&nbsp; 10%-20% dari penghasilan /bln</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="fund" class="fund" value="20%-30% dari penghasilan /bln">&nbsp; 20%-30% dari penghasilan /bln</label></div>
                        <div style="margin-top: 10px;"><label style="font-family: Montserrat;font-size: 15px;font-weight: 400;"><input type="checkbox" name="fund" class="fund" value=">30% dari penghasilan /bln">&nbsp; &gt;30% dari penghasilan /bln</label></div>
                        <div class="error" style="margin-top: 18px" id="error_fund"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="text-right" style="width: 100%;margin-top:25px; padding-right: 80px">
              <button type="button" class="btn-back" style="padding:6px 30px" id="btback">Back</button>
              &nbsp;&nbsp;
              <button type="button" class="btn-start" style="padding:6px 30px" id="btnext">Next</button>
              <button type="button" class="btn-start d_none" style="padding:6px 30px" id="btsubmit">Submit</button>
            </div>
          </div>
        </div>
      </section>
    </div>

<!-- ==================== FIGMA SHELL (2A..2H — Mobile 1:1 & Desktop Responsive) ==================== -->
<div class="cc-mobile-shell">
  <main class="cc-app cc-bg-diag">
    <form id="fhcWizardForm" onsubmit="return false;">
      <input type="hidden" id="fhc_mode" value="<?php echo htmlspecialchars($modeVal, ENT_QUOTES, 'UTF-8'); ?>">

      <!-- STEP 0: 2A Splash -->
      <section class="cc-fhc-step active" data-step="0">
        <div>
          <div class="cc-connectai-top" style="padding-top:10px;position:relative;">
            <a href="<?php echo base_url('home'); ?>" class="cc-back-btn" aria-label="Kembali ke Beranda" style="position:absolute;left:0;top:6px;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            </a>
            <div class="cc-connectai-sub" style="padding-top:10px;font-weight:700;color:#BD0306;">Financial Health Check</div>
          </div>

          <h1 class="cc-2a-h1">Financial<br>Health Check</h1>
          <p class="cc-2a-desc">Temukan kondisi keuangan, risiko yang perlu diantisipasi, dan rencana keuangan yang paling relevan untuk Anda.</p>

          <div class="cc-2a-visual">
            <img src="<?php echo base_url('dist/img/figma/fhc_3d_chart_shield.png'); ?>" alt="Financial Health Check">
          </div>

          <div class="cc-2a-bullets">
            <div class="cc-2a-bullet">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="none" style="flex-shrink:0"><circle cx="12" cy="12" r="9" stroke="#D50200" stroke-width="2"/><circle cx="12" cy="12" r="5" stroke="#D50200" stroke-width="2"/><circle cx="12" cy="12" r="2" fill="#D50200"/></svg>
              <span>Cek Kesehatan Finansial</span>
            </div>
            <div class="cc-2a-bullet">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="6"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/><circle cx="12" cy="12" r="2" fill="#D50200"/></svg>
              <span>Temukan Area Perbaikan</span>
            </div>
            <div class="cc-2a-bullet">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="2" style="flex-shrink:0"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
              <span>Dapatkan Rekomendasi Personal</span>
            </div>
          </div>
        </div>
        <button type="button" class="cc-btn-red cc-2a-cta js-fhc-go" data-go="1">
          <span>Mulai Sekarang</span>
          <svg width="28" height="28" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M5 14h18m0 0l-6.5-6.5M23 14l-6.5 6.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </section>

      <!-- STEP 1: 2B (1 dari 6) Profile Pribadi -->
      <section class="cc-fhc-step" data-step="1">
        <div>
          <div class="cc-wizard-step-label">1 dari 6</div>
          <div class="cc-progress-track"><div class="cc-progress-fill" style="width:16%;"></div></div>

          <div class="cc-fhc-step-head">
            <span class="cc-circle-red lg">
              <svg width="39" height="39" viewBox="0 0 40 40" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="20" cy="20" r="16"/>
                <circle cx="20" cy="15" r="5"/>
                <path d="M10.5 31.5c2.2-4.6 5.6-6.8 9.5-6.8s7.3 2.2 9.5 6.8"/>
              </svg>
            </span>
            <h2 class="cc-fhc-step-title">Profile Pribadi</h2>
          </div>

          <p class="cc-fhc-intro">Data ini membantu kami untuk memberikan hasil yang lebih akurat.</p>

          <div class="cc-field-group">
            <label class="cc-field-label" for="fhc_name">Nama Lengkap</label>
            <input type="text" id="fhc_name" name="name" class="cc-input-pill" value="<?php echo htmlspecialchars($defName, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Masukkan nama lengkap">
          </div>

          <div class="cc-field-group">
            <div class="cc-field-label">Jenis Kelamin</div>
            <input type="hidden" id="fhc_gender" name="gender" value="<?php echo htmlspecialchars($defGender, ENT_QUOTES, 'UTF-8'); ?>">
            <div class="cc-gender-grid">
              <button type="button" class="cc-gender-btn <?php echo ($defGender === 'M') ? 'active' : ''; ?>" data-gender="M">
                <svg width="35" height="35" viewBox="0 0 36 36" fill="none" stroke="#BD0306" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="15" cy="21" r="7.5"/>
                  <path d="M20.5 15.5L28 8M22 8h6v6"/>
                </svg>
                <span>Laki-laki</span>
              </button>
              <button type="button" class="cc-gender-btn <?php echo ($defGender === 'F') ? 'active' : ''; ?>" data-gender="F">
                <svg width="35" height="35" viewBox="0 0 36 36" fill="none" stroke="#BD0306" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="18" cy="14" r="7.5"/>
                  <path d="M18 21.5V31M13.5 27h9"/>
                </svg>
                <span>Perempuan</span>
              </button>
            </div>
          </div>

          <div class="cc-field-group">
            <label class="cc-field-label" for="fhc_dob">Tanggal Lahir</label>
            <div class="cc-dob-wrap">
              <div class="cc-dob-left <?php echo ($defDob === '') ? 'is-placeholder' : ''; ?>" id="fhcDobText">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#BD0306" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                <span id="fhcDobLabel"><?php echo htmlspecialchars($defDobDisplay, ENT_QUOTES, 'UTF-8'); ?></span>
              </div>
              <svg width="16" height="10" viewBox="0 0 18 11" fill="none" aria-hidden="true"><path d="M2 2.5l7 6 7-6" stroke="#000000" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <input type="date" id="fhc_dob" name="dob" class="cc-dob-native" value="<?php echo htmlspecialchars($defDob, ENT_QUOTES, 'UTF-8'); ?>">
            </div>
          </div>

          <div class="cc-2col">
            <div class="cc-field-group">
              <label class="cc-field-label" for="fhc_tang1">Tanggungan<br>Orangtua</label>
              <div class="cc-select-wrap">
                <select id="fhc_tang1" name="tanggungan" class="cc-select-pill cc-select-center">
                  <?php for ($i = 0; $i <= 10; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo ($defTang1 === $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                  <?php endfor; ?>
                </select>
              </div>
            </div>
            <div class="cc-field-group">
              <label class="cc-field-label" for="fhc_tang2">Tanggungan<br>Anak</label>
              <div class="cc-select-wrap">
                <select id="fhc_tang2" name="tanggungan2" class="cc-select-pill cc-select-center">
                  <?php for ($i = 0; $i <= 10; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo ($defTang2 === $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                  <?php endfor; ?>
                </select>
              </div>
            </div>
          </div>

          <details class="cc-fhc-opt-details">
            <summary>
              <span>Kontak Tambahan (Opsional)</span>
              <span>&#9662;</span>
            </summary>
            <div class="cc-fhc-opt-body">
              <div class="cc-field-group">
                <label class="cc-field-label" for="fhc_email">Email</label>
                <input type="email" id="fhc_email" class="cc-input-pill" value="<?php echo htmlspecialchars($defEmail, ENT_QUOTES, 'UTF-8'); ?>" placeholder="email@contoh.com">
              </div>
              <div class="cc-field-group">
                <label class="cc-field-label" for="fhc_phone">Nomor Telepon</label>
                <input type="tel" id="fhc_phone" class="cc-input-pill" value="<?php echo htmlspecialchars($defPhone, ENT_QUOTES, 'UTF-8'); ?>" placeholder="08xxxxxxxxxx">
              </div>
              <div class="cc-field-group" style="margin-bottom:0;">
                <label class="cc-field-label" for="fhc_address">Alamat</label>
                <input type="text" id="fhc_address" class="cc-input-pill" value="<?php echo htmlspecialchars($defAddr, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Kota / alamat domisili">
              </div>
            </div>
          </details>
        </div>
        <div class="cc-btn-row cc-fhc-nav-row">
          <button type="button" class="cc-btn-silver js-fhc-go" data-go="0">
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M23 14H5m0 0l6.5-6.5M5 14l6.5 6.5" stroke="#000000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>Kembali</span>
          </button>
          <button type="button" class="cc-btn-red js-fhc-go" data-go="2">
            <span>Lanjutkan</span>
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M5 14h18m0 0l-6.5-6.5M23 14l-6.5 6.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </section>

      <!-- STEP 2: 2C (2 dari 6) Tujuan Finansial -->
      <section class="cc-fhc-step" data-step="2">
        <div>
          <div class="cc-wizard-step-label">2 dari 6</div>
          <div class="cc-progress-track"><div class="cc-progress-fill" style="width:33%;"></div></div>

          <div class="cc-fhc-step-head">
            <span class="cc-circle-red lg">
              <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="2" fill="#FFFFFF"/></svg>
            </span>
            <h2 class="cc-fhc-step-title">Tujuan Finansial</h2>
          </div>

          <p class="cc-fhc-intro">Pilih maksimal 3 tujuan utama kamu.</p>

          <div class="cc-check-list" id="fhcGoalsList">
            <?php
            $goalOpts = array(
                array('val' => 'Melunasi hutang dan bisa bernapas lega', 'lbl' => 'Melunasi hutang & bisa bernapas lega'),
                array('val' => 'Membeli rumah pertama & bebas dari kontraktor', 'lbl' => 'Membeli rumah pertama & bebas dari kontraktor'),
                array('val' => 'Menikmati hidup ( travelling, melakukan hobi, beli mobil )', 'lbl' => 'Menikmati hidup (travelling, hobi dan beli mobil)'),
                array('val' => 'Menyiapkan anak bisa kuliah di tempat terbaik', 'lbl' => 'Menyiapkan anak bisa kuliah di tempat terbaik'),
                array('val' => 'Menyiapkan pesiun yang asik & tidak bergantung dengan orang lain', 'lbl' => 'Menyiapkan pensiun yang asik & tidak bergantung orang lain'),
                array('val' => 'Menyiapkan warisan', 'lbl' => 'Warisan & perencanaan keluarga'),
                array('val' => 'Lainnya', 'lbl' => 'Lainnya'),
            );
            foreach ($goalOpts as $g):
                $checked = ($latGoalsStr !== '' && (stripos($latGoalsStr, $g['val']) !== false || ($g['val'] === 'Lainnya' && stripos($latGoalsStr, 'Lainnya') !== false)));
            ?>
              <label class="cc-check-item">
                <input type="checkbox" class="js-goal-cb" <?php echo ($g['val'] === 'Lainnya') ? 'id="fhc_goal_lainnya_cb"' : ''; ?> value="<?php echo htmlspecialchars($g['val'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo $checked ? 'checked' : ''; ?>>
                <span class="cc-check-box"></span>
                <span><?php echo htmlspecialchars($g['lbl'], ENT_QUOTES, 'UTF-8'); ?></span>
              </label>
            <?php endforeach; ?>
          </div>

          <div id="fhcGoalsOtherWrap" style="margin-top:12px;<?php echo (stripos($latGoalsStr, 'Lainnya') !== false) ? '' : 'display:none;'; ?>">
            <input type="text" id="fhc_goals_lainnya" class="cc-input-pill" value="<?php echo htmlspecialchars($latGoalsOther, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Tuliskan tujuan finansial lainnya">
          </div>
          <div class="cc-fhc-hint-msg" id="fhcGoalsHint" aria-live="polite"></div>
        </div>
        <div class="cc-btn-row cc-fhc-nav-row">
          <button type="button" class="cc-btn-silver js-fhc-go" data-go="1">
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M23 14H5m0 0l6.5-6.5M5 14l6.5 6.5" stroke="#000000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>Kembali</span>
          </button>
          <button type="button" class="cc-btn-red js-fhc-go" data-go="3">
            <span>Lanjutkan</span>
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M5 14h18m0 0l-6.5-6.5M23 14l-6.5 6.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </section>

      <!-- STEP 3: 2D (3 dari 6) Arus Kas (Income & Spending) -->
      <section class="cc-fhc-step" data-step="3">
        <div>
          <div class="cc-wizard-step-label">3 dari 6</div>
          <div class="cc-progress-track"><div class="cc-progress-fill" style="width:50%;"></div></div>

          <div class="cc-fhc-step-head">
            <span class="cc-circle-red lg">
              <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2"><ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6"/><path d="M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/></svg>
            </span>
            <h2 class="cc-fhc-step-title">Arus Kas<br>(Income &amp; Spending)</h2>
          </div>

          <p class="cc-fhc-intro">Ceritakan gambaran keuangan bulananmu.</p>

          <div class="cc-field-group">
            <label class="cc-field-label" for="fhc_income">Total penghasilan per bulan</label>
            <input type="text" id="fhc_income" class="cc-input-pill js-fhc-rp" inputmode="numeric" value="<?php echo htmlspecialchars($defIncomeFmt, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Rp 0">
          </div>
          <div class="cc-field-group">
            <label class="cc-field-label" for="fhc_expense">Total pengeluaran per bulan</label>
            <input type="text" id="fhc_expense" class="cc-input-pill js-fhc-rp" inputmode="numeric" value="<?php echo htmlspecialchars($defExpenseFmt, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Rp 0">
          </div>

          <div class="cc-sisa-box">
            <img src="<?php echo base_url('dist/img/figma/icon_red_coins.png'); ?>" width="39" height="40" style="object-fit:contain;flex-shrink:0" alt="">
            <div>
              <div class="cc-sisa-lbl">Sisa dana per bulan</div>
              <div class="cc-sisa-val" id="fhcSurplusDisplay">Rp 0</div>
            </div>
          </div>

          <details class="cc-fhc-opt-details">
            <summary>
              <span>Detail Kebiasaan Arus Kas (Opsional)</span>
              <span>&#9662;</span>
            </summary>
            <div class="cc-fhc-opt-body">
              <div class="cc-field-group">
                <label class="cc-field-label" for="fhc_saving">Kebiasaan Menabung</label>
                <div class="cc-select-wrap">
                  <select id="fhc_saving" class="cc-select-pill">
                    <option value="">Otomatis dari rasio arus kas</option>
                    <option value="Jumlahnya rutin & konsisten setiap bulan" <?php echo ($latSaving === 'Jumlahnya rutin & konsisten setiap bulan') ? 'selected' : ''; ?>>Rutin &amp; konsisten setiap bulan</option>
                    <option value="Rutin nabung bila ada maunya (beli rumah/liburan/hobi)" <?php echo ($latSaving === 'Rutin nabung bila ada maunya (beli rumah/liburan/hobi)') ? 'selected' : ''; ?>>Rutin nabung bila ada maunya</option>
                    <option value="Menabung jika ada uang lebih" <?php echo ($latSaving === 'Menabung jika ada uang lebih') ? 'selected' : ''; ?>>Menabung jika ada uang lebih</option>
                    <option value="Hampir setiap bulan, uang habis terus" <?php echo ($latSaving === 'Hampir setiap bulan, uang habis terus') ? 'selected' : ''; ?>>Hampir setiap bulan, uang habis terus</option>
                  </select>
                </div>
              </div>
              <div class="cc-field-group">
                <label class="cc-field-label" for="fhc_spending">Pola Pengeluaran</label>
                <div class="cc-select-wrap">
                  <select id="fhc_spending" class="cc-select-pill">
                    <option value="">Otomatis dari rasio arus kas</option>
                    <option value="Merencanakan dan mencatat semua pembelian" <?php echo ($latSpending === 'Merencanakan dan mencatat semua pembelian') ? 'selected' : ''; ?>>Merencanakan &amp; mencatat semua pembelian</option>
                    <option value="Merencanakan pembelian tapi tidak mencatat" <?php echo ($latSpending === 'Merencanakan pembelian tapi tidak mencatat') ? 'selected' : ''; ?>>Merencanakan tapi tidak mencatat</option>
                    <option value="Cenderung spontan tanpa perencanaan sebelumnya" <?php echo ($latSpending === 'Cenderung spontan tanpa perencanaan sebelumnya') ? 'selected' : ''; ?>>Cenderung spontan tanpa perencanaan</option>
                    <option value="Membeli semua barang yang saya mau" <?php echo ($latSpending === 'Membeli semua barang yang saya mau') ? 'selected' : ''; ?>>Membeli semua barang yang saya mau</option>
                  </select>
                </div>
              </div>
              <div class="cc-field-group" style="margin-bottom:0;">
                <label class="cc-field-label" for="fhc_pensiun">Sisihkan 10-20% untuk Dana Masa Depan?</label>
                <div class="cc-select-wrap">
                  <select id="fhc_pensiun" class="cc-select-pill">
                    <option value="">Otomatis dari surplus bulanan</option>
                    <option value="Ya" <?php echo ($latPensiun === 'Ya') ? 'selected' : ''; ?>>Ya</option>
                    <option value="Tidak" <?php echo ($latPensiun === 'Tidak') ? 'selected' : ''; ?>>Tidak</option>
                  </select>
                </div>
              </div>
            </div>
          </details>
        </div>
        <div class="cc-btn-row cc-fhc-nav-row">
          <button type="button" class="cc-btn-silver js-fhc-go" data-go="2">
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M23 14H5m0 0l6.5-6.5M5 14l6.5 6.5" stroke="#000000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>Kembali</span>
          </button>
          <button type="button" class="cc-btn-red js-fhc-go" data-go="4">
            <span>Lanjutkan</span>
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M5 14h18m0 0l-6.5-6.5M23 14l-6.5 6.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </section>

      <!-- STEP 4: 2E (4 dari 6) Dana Darurat -->
      <section class="cc-fhc-step" data-step="4">
        <div>
          <div class="cc-wizard-step-label">4 dari 6</div>
          <div class="cc-progress-track"><div class="cc-progress-fill" style="width:67%;"></div></div>

          <div class="cc-fhc-step-head">
            <span class="cc-circle-red lg">
              <svg width="42" height="42" viewBox="0 0 36 36" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <ellipse cx="14" cy="10" rx="8" ry="3.5"/>
                <path d="M6 10v6c0 1.9 3.6 3.5 8 3.5s8-1.6 8-3.5v-6"/>
                <path d="M6 16v6c0 1.9 3.6 3.5 8 3.5 1.8 0 3.5-.3 4.8-.8"/>
                <ellipse cx="23" cy="18" rx="7" ry="3"/>
                <path d="M16 18v5c0 1.7 3.1 3 7 3s7-1.3 7-3v-5"/>
                <path d="M16 23v5c0 1.7 3.1 3 7 3s7-1.3 7-3v-5"/>
              </svg>
            </span>
            <h2 class="cc-fhc-step-title">Dana Darurat</h2>
          </div>

          <p class="cc-fhc-intro">Berapa besar dana darurat yang kamu miliki saat ini?</p>
          <div class="cc-check-list" id="fhcDanaList">
            <?php
            $danaOpts = array(
                array('val' => 'Diatas 6 kali pengeluaran bulanan', 'lbl' => '≥ 6 kali pengeluaran bulanan'),
                array('val' => '3-6 kali pengeluaran bulanan', 'lbl' => '3-6 kali pengeluaran bulanan'),
                array('val' => 'Dibawah 3 kali pengeluaran bulanan', 'lbl' => '< 3 kali pengeluaran bulanan'),
                array('val' => 'Tidak punya ( Kadang ada/ tidak ada )', 'lbl' => 'Belum punya'),
            );
            foreach ($danaOpts as $dOpt):
                $dMatch = ($latDana !== '' && (
                    strcasecmp($latDana, $dOpt['val']) === 0
                    || ($dOpt['val'] === 'Diatas 6 kali pengeluaran bulanan' && stripos($latDana, '6 kali') !== false && stripos($latDana, '3-6') === false)
                ));
            ?>
              <label class="cc-check-item">
                <input type="checkbox" class="js-dana-cb" value="<?php echo htmlspecialchars($dOpt['val'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo $dMatch ? 'checked' : ''; ?>>
                <span class="cc-check-box"></span>
                <span><?php echo htmlspecialchars($dOpt['lbl'], ENT_QUOTES, 'UTF-8'); ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="cc-btn-row cc-fhc-nav-row">
          <button type="button" class="cc-btn-silver js-fhc-go" data-go="3">
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M23 14H5m0 0l6.5-6.5M5 14l6.5 6.5" stroke="#000000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>Kembali</span>
          </button>
          <button type="button" class="cc-btn-red js-fhc-go" data-go="5">
            <span>Lanjutkan</span>
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M5 14h18m0 0l-6.5-6.5M23 14l-6.5 6.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </section>

      <!-- STEP 5: 2F (5 dari 6) Proteksi (Asuransi) -->
      <section class="cc-fhc-step" data-step="5">
        <div>
          <div class="cc-wizard-step-label">5 dari 6</div>
          <div class="cc-progress-track"><div class="cc-progress-fill" style="width:84%;"></div></div>

          <div class="cc-fhc-step-head">
            <span class="cc-circle-red lg">
              <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2"><path d="M12 2l8 4v6c0 5-3.4 9.2-8 10-4.6-.8-8-5-8-10V6l8-4z"/><path d="M9 12l2 2 4-4"/></svg>
            </span>
            <h2 class="cc-fhc-step-title">Proteksi (Asuransi)</h2>
          </div>

          <p class="cc-fhc-intro">Jenis proteksi yang kamu miliki (boleh pilih lebih dari satu)</p>
          <div class="cc-check-list" id="fhcProtList">
            <?php
            $protOpts = array(
                array('val' => 'Asuransi jiwa', 'lbl' => 'Asuransi jiwa', 'modal' => '#protectDialogJiwa'),
                array('val' => 'Kartu asuransi rumah sakit (pribadi / kantor)', 'lbl' => 'Asuransi kesehatan (pribadi/kantor)', 'modal' => '#protectDialogRS'),
                array('val' => 'Sakit kritis', 'lbl' => 'Sakit Kritis', 'modal' => '#protectDialog'),
                array('val' => 'Proteksi Hutang', 'lbl' => 'Proteksi hutang', 'modal' => ''),
                array('val' => 'Warisan', 'lbl' => 'Warisan / perencanaan waris', 'modal' => ''),
                array('val' => 'Belum memiliki asuransi', 'lbl' => 'Belum memiliki asuransi', 'modal' => '', 'is_none' => true),
            );
            $noneProtChecked = ($latProtStr !== '' && stripos($latProtStr, 'Belum memiliki') !== false);
            foreach ($protOpts as $p):
                $isNone = !empty($p['is_none']);
                $pChecked = $isNone
                    ? $noneProtChecked
                    : (!$noneProtChecked && $latProtStr !== '' && (stripos($latProtStr, $p['val']) !== false || ($p['val'] === 'Kartu asuransi rumah sakit (pribadi / kantor)' && stripos($latProtStr, 'kesehatan') !== false)));
            ?>
              <div class="cc-fhc-check-row">
                <label class="cc-check-item <?php echo (!$isNone && $noneProtChecked) ? 'is-disabled' : ''; ?>" style="flex:1;">
                  <input type="checkbox" class="js-prot-cb" <?php echo $isNone ? 'id="fhc_no_prot"' : ''; ?> <?php echo !empty($p['modal']) ? 'data-modal="' . $p['modal'] . '"' : ''; ?> value="<?php echo htmlspecialchars($p['val'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo $pChecked ? 'checked' : ''; ?> <?php echo (!$isNone && $noneProtChecked) ? 'disabled' : ''; ?>>
                  <span class="cc-check-box"></span>
                  <span><?php echo htmlspecialchars($p['lbl'], ENT_QUOTES, 'UTF-8'); ?></span>
                </label>
                <?php if (!empty($p['modal'])): ?>
                  <button type="button" class="cc-fhc-detail-chip js-fhc-open-protect" data-target-modal="<?php echo $p['modal']; ?>" style="<?php echo $pChecked ? '' : 'display:none;'; ?>">Detail Polis</button>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="cc-btn-row cc-fhc-nav-row">
          <button type="button" class="cc-btn-silver js-fhc-go" data-go="4">
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M23 14H5m0 0l6.5-6.5M5 14l6.5 6.5" stroke="#000000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>Kembali</span>
          </button>
          <button type="button" class="cc-btn-red js-fhc-go" data-go="6">
            <span>Lanjutkan</span>
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M5 14h18m0 0l-6.5-6.5M23 14l-6.5 6.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </section>

      <!-- STEP 6: 2G (6 dari 6) Investasi & Aset -->
      <section class="cc-fhc-step" data-step="6">
        <div>
          <div class="cc-wizard-step-label">6 dari 6</div>
          <div class="cc-progress-track"><div class="cc-progress-fill" style="width:100%;"></div></div>

          <div class="cc-fhc-step-head">
            <span class="cc-circle-red lg">
              <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2"><path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/></svg>
            </span>
            <h2 class="cc-fhc-step-title">Investasi &amp; Aset</h2>
          </div>

          <p class="cc-fhc-intro">Apakah kamu sudah berinvestasi secara rutin?</p>
          <div class="cc-check-list" id="fhcInvList" style="margin-bottom:22px;">
            <?php
            $invOpts = array(
                array('val' => 'Ya, saya selalu menyisihkan sebagian penghasilan saya untuk berinvestasi', 'lbl' => 'Ya, rutin dan konsisten'),
                array('val' => 'Kadang-kadang sesuai keadaan', 'lbl' => 'Kadang-kadang sesuai keadaan'),
                array('val' => 'Tidak, saya tidak berinvestasi', 'lbl' => 'Tidak, saya tidak berinvestasi', 'is_none' => true),
            );
            $notInvChecked = ($latInvest !== '' && (stripos($latInvest, 'Tidak') !== false || stripos($latInvest, 'Belum') !== false));
            foreach ($invOpts as $io):
                $isNoneInv = !empty($io['is_none']);
                $ioChecked = $isNoneInv
                    ? $notInvChecked
                    : ($latInvest !== '' && (
                        ($io['val'] === 'Kadang-kadang sesuai keadaan' && stripos($latInvest, 'Kadang') !== false)
                        || (stripos($io['val'], 'Ya,') === 0 && (stripos($latInvest, 'Ya,') !== false || stripos($latInvest, 'rutin') !== false))
                    ));
            ?>
              <label class="cc-check-item">
                <input type="checkbox" class="js-inv-cb" <?php echo $isNoneInv ? 'id="fhc_not_invest"' : ''; ?> value="<?php echo htmlspecialchars($io['val'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo $ioChecked ? 'checked' : ''; ?>>
                <span class="cc-check-box"></span>
                <span><?php echo htmlspecialchars($io['lbl'], ENT_QUOTES, 'UTF-8'); ?></span>
              </label>
            <?php endforeach; ?>
          </div>

          <p class="cc-fhc-intro">Instrumen investasi yang kamu miliki (boleh pilih lebih dari satu)</p>
          <div class="cc-check-list" id="fhcInstList">
            <?php
            $instOpts = array('Logam Mulia', 'Deposito', 'Obligasi', 'Reksa Dana', 'Saham', 'Properti', 'Valuta asing', 'Lainnya');
            foreach ($instOpts as $ins):
                $insChecked = (!$notInvChecked && $latRencanaStr !== '' && stripos($latRencanaStr, $ins) !== false);
            ?>
              <label class="cc-check-item <?php echo $notInvChecked ? 'is-disabled' : ''; ?>">
                <input type="checkbox" class="js-inst-cb" value="<?php echo htmlspecialchars($ins, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $insChecked ? 'checked' : ''; ?> <?php echo $notInvChecked ? 'disabled' : ''; ?>>
                <span class="cc-check-box"></span>
                <span><?php echo htmlspecialchars($ins, ENT_QUOTES, 'UTF-8'); ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="cc-btn-row cc-fhc-nav-row">
          <button type="button" class="cc-btn-silver js-fhc-go" data-go="5">
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M23 14H5m0 0l6.5-6.5M5 14l6.5 6.5" stroke="#000000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>Kembali</span>
          </button>
          <button type="button" class="cc-btn-red" id="btnSubmitFhc">
            <span>Lihat Hasil</span>
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M5 14h18m0 0l-6.5-6.5M23 14l-6.5 6.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </section>

      <!-- STEP 7: 2H Analyzing -->
      <section class="cc-fhc-step cc-2h-screen" data-step="7">
        <div class="cc-connectai-top" style="width:100%;">
          <div class="cc-connectai-brand">
            <svg width="34" height="20" viewBox="0 0 40 22" fill="none"><path d="M11.2 4.2C7.4 4.2 4.3 7.2 4.3 11s3.1 6.8 6.9 6.8c3.3 0 5.6-2.3 8.8-6.8 3.2-4.5 5.5-6.8 8.8-6.8 3.8 0 6.9 3 6.9 6.8s-3.1 6.8-6.9 6.8c-3.3 0-5.6-2.3-8.8-6.8-3.2-4.5-5.5-6.8-8.8-6.8z" stroke="#BD0306" stroke-width="3.6" stroke-linecap="round"/></svg>
            <span>Connect AI</span>
          </div>
          <div class="cc-connectai-sub">Financial Health Check</div>
        </div>

        <div style="width:100%;display:flex;flex-direction:column;align-items:center;">
          <div class="cc-2h-rings" aria-hidden="true">
            <svg class="cc-2h-outer-spin" viewBox="0 0 158 158" fill="none">
              <defs>
                <linearGradient id="fhcDotGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#FFD1D2"/>
                  <stop offset="35%" stop-color="#BD0306"/>
                  <stop offset="70%" stop-color="#F26A6C"/>
                  <stop offset="100%" stop-color="#570103"/>
                </linearGradient>
              </defs>
              <circle cx="79" cy="79" r="74" stroke="url(#fhcDotGrad)" stroke-width="4.5" stroke-dasharray="2 8" stroke-linecap="round"/>
            </svg>
            <div class="cc-2h-inner-ring"></div>
            <svg width="66" height="28" viewBox="0 0 76 34" fill="none" style="position:relative;z-index:2;">
              <path d="M21 6.5C13.5 6.5 7.5 11.2 7.5 17s6 10.5 13.5 10.5c6.5 0 11.2-3.8 17-10.5 5.8-6.7 10.5-10.5 17-10.5 7.5 0 13.5 4.7 13.5 10.5s-6 10.5-13.5 10.5c-6.5 0-11.2-3.8-17-10.5C32.2 10.3 27.5 6.5 21 6.5z" stroke="#BD0306" stroke-width="8.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>

          <h2 class="cc-2h-title">Menganalisis<br>Kondisi Finansial Anda...</h2>

          <div class="cc-2h-list">
            <div class="cc-2h-row">
              <span class="cc-2h-check">
                <svg width="16" height="16" viewBox="0 0 20 20" fill="none"><path d="M5 10.5l3.2 3.2L15 7" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
              <span>Mengolah profil keuangan</span>
            </div>
            <div class="cc-2h-row">
              <span class="cc-2h-check">
                <svg width="16" height="16" viewBox="0 0 20 20" fill="none"><path d="M5 10.5l3.2 3.2L15 7" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
              <span>Menganalisis 6 aspek finansial</span>
            </div>
            <div class="cc-2h-row">
              <span class="cc-2h-check">
                <svg width="16" height="16" viewBox="0 0 20 20" fill="none"><path d="M5 10.5l3.2 3.2L15 7" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
              <span>Menyusun hasil &amp; rekomendasi</span>
            </div>
          </div>
        </div>
        <div></div>
      </section>
    </form>
  </main>
</div>
  </div>
</div>

<?php include "includes/footer.php"; ?>
<?php include "includes/protect-dialog.php"; ?>
<?php include "includes/protect-dialog-rs.php"; ?>
<?php include "includes/protect-dialog-jiwa.php"; ?>

<script>
if (window.matchMedia && window.matchMedia('(min-width: 769px)').matches) {
    var s = document.createElement('script');
    s.src = '<?php echo base_url("dist/js/checkfin.js"); ?>?v=20261209';
    document.body.appendChild(s);
}
</script>
<script>
(function() {
    var BASE = <?php echo json_encode(base_url()); ?>;
    var MONTHS_ID = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    var steps = document.querySelectorAll('.cc-fhc-step');

    function parseNum(v) {
        var clean = String(v || '').replace(/[^0-9]/g, '');
        return clean ? parseInt(clean, 10) : 0;
    }
    function fmtRp(n) {
        return 'Rp ' + Number(Math.max(0, n || 0)).toLocaleString('id-ID');
    }
    function goStep(n) {
        steps.forEach(function(s) {
            s.classList.toggle('active', Number(s.getAttribute('data-step')) === Number(n));
        });
        window.scrollTo({ top: 0, behavior: 'instant' });
    }
    function calcSurplus() {
        var inc = parseNum(document.getElementById('fhc_income').value);
        var exp = parseNum(document.getElementById('fhc_expense').value);
        var surplus = inc - exp;
        var el = document.getElementById('fhcSurplusDisplay');
        el.textContent = (surplus < 0 ? '-Rp ' + Math.abs(surplus).toLocaleString('id-ID') : fmtRp(surplus));
    }

    document.querySelectorAll('.js-fhc-go').forEach(function(b) {
        b.addEventListener('click', function() { goStep(b.getAttribute('data-go')); });
    });

    // 2B Gender buttons (submit M/F for legacy schema parity)
    document.querySelectorAll('.cc-gender-btn').forEach(function(b) {
        b.addEventListener('click', function() {
            document.querySelectorAll('.cc-gender-btn').forEach(function(x) { x.classList.remove('active'); });
            b.classList.add('active');
            document.getElementById('fhc_gender').value = b.getAttribute('data-gender');
        });
    });

    // 2B DOB formatted display
    var dobInput = document.getElementById('fhc_dob');
    var dobLabel = document.getElementById('fhcDobLabel');
    var dobWrap = document.getElementById('fhcDobText');
    if (dobInput) {
        dobInput.addEventListener('change', function() {
            var val = dobInput.value;
            if (!val) {
                dobLabel.textContent = 'Pilih tanggal lahir';
                dobWrap.classList.add('is-placeholder');
                return;
            }
            var parts = val.split('-');
            if (parts.length === 3) {
                var mIdx = parseInt(parts[1], 10) - 1;
                var dNum = parseInt(parts[2], 10);
                dobLabel.textContent = dNum + ' ' + (MONTHS_ID[mIdx] || parts[1]) + ' ' + parts[0];
                dobWrap.classList.remove('is-placeholder');
            }
        });
    }

    // 2C Max 3 goals + Lainnya input toggle
    var goalHint = document.getElementById('fhcGoalsHint');
    document.querySelectorAll('.js-goal-cb').forEach(function(cb) {
        cb.addEventListener('change', function() {
            var checked = document.querySelectorAll('.js-goal-cb:checked');
            if (checked.length > 3) {
                cb.checked = false;
                if (goalHint) goalHint.textContent = 'Maksimal memilih 3 tujuan utama.';
            } else if (goalHint) {
                goalHint.textContent = '';
            }
            var otherCb = document.getElementById('fhc_goal_lainnya_cb');
            var otherWrap = document.getElementById('fhcGoalsOtherWrap');
            if (otherCb && otherWrap) {
                otherWrap.style.display = otherCb.checked ? '' : 'none';
            }
        });
    });

    // 2D Rupiah live formatting
    document.querySelectorAll('.js-fhc-rp').forEach(function(inp) {
        inp.addEventListener('input', function() {
            var num = parseNum(inp.value);
            inp.value = num > 0 ? fmtRp(num) : '';
            calcSurplus();
        });
    });

    // 2E Single-select checkbox behavior
    document.querySelectorAll('.js-dana-cb').forEach(function(cb) {
        cb.addEventListener('change', function() {
            if (cb.checked) {
                document.querySelectorAll('.js-dana-cb').forEach(function(other) {
                    if (other !== cb) other.checked = false;
                });
            }
        });
    });

    // 2F Proteksi mutual exclusivity + detail modal chips
    function syncProtState() {
        var noneCb = document.getElementById('fhc_no_prot');
        var isNone = noneCb && noneCb.checked;
        document.querySelectorAll('.js-prot-cb').forEach(function(cb) {
            if (cb === noneCb) return;
            var lbl = cb.closest('.cc-check-item');
            if (isNone) {
                cb.checked = false;
                cb.disabled = true;
                if (lbl) lbl.classList.add('is-disabled');
            } else {
                cb.disabled = false;
                if (lbl) lbl.classList.remove('is-disabled');
            }
            var modalSel = cb.getAttribute('data-modal');
            if (modalSel) {
                var row = cb.closest('.cc-fhc-check-row');
                var chip = row ? row.querySelector('.js-fhc-open-protect') : null;
                if (chip) chip.style.display = cb.checked ? '' : 'none';
            }
        });
    }
    document.querySelectorAll('.js-prot-cb').forEach(function(cb) {
        cb.addEventListener('change', syncProtState);
    });
    document.querySelectorAll('.js-fhc-open-protect').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var sel = btn.getAttribute('data-target-modal');
            if (window.jQuery && sel) window.jQuery(sel).modal('show');
        });
    });
    // Ensure modal save/reset buttons work on mobile too
    if (window.jQuery) {
        window.jQuery('#btSaveProtect').on('click', function() { window.jQuery('#protectDialog').modal('hide'); });
        window.jQuery('#btSaveProtectRS').on('click', function() { window.jQuery('#protectDialogRS').modal('hide'); });
        window.jQuery('#btSaveProtectJiwa').on('click', function() { window.jQuery('#protectDialogJiwa').modal('hide'); });
        window.jQuery('#btResetProtect').on('click', function() { window.jQuery('.field').val(''); window.jQuery('select.field').val('YA'); });
        window.jQuery('#btResetProtectRS').on('click', function() { window.jQuery('.fieldrs').val(''); window.jQuery('select.fieldrs').val('YA'); });
        window.jQuery('#btResetProtectJiwa').on('click', function() { window.jQuery('.fieldjw').val(''); window.jQuery('select.fieldjw').val('YA'); });
    }

    // 2G Single-select Part 1 + mutual exclusivity disabling Part 2 instruments
    function syncInvestState() {
        var notInv = document.getElementById('fhc_not_invest');
        var isNot = notInv && notInv.checked;
        document.querySelectorAll('.js-inst-cb').forEach(function(cb) {
            var lbl = cb.closest('.cc-check-item');
            if (isNot) {
                cb.checked = false;
                cb.disabled = true;
                if (lbl) lbl.classList.add('is-disabled');
            } else {
                cb.disabled = false;
                if (lbl) lbl.classList.remove('is-disabled');
            }
        });
    }
    document.querySelectorAll('.js-inv-cb').forEach(function(cb) {
        cb.addEventListener('change', function() {
            if (cb.checked) {
                document.querySelectorAll('.js-inv-cb').forEach(function(other) {
                    if (other !== cb) other.checked = false;
                });
            }
            syncInvestState();
        });
    });

    function collectModalFields(selector) {
        var out = [];
        var inputs = document.querySelectorAll(selector);
        var byRow = {};
        inputs.forEach(function(el) {
            var r = el.getAttribute('data-row') || '1';
            var c = el.getAttribute('data-col') || '';
            var v = (el.value || '').trim();
            if (!byRow[r]) byRow[r] = { hasData: false, items: [] };
            if (v !== '' && c !== 'agent_aktif') byRow[r].hasData = true;
            byRow[r].items.push({ row: r, col: c, val: v });
        });
        Object.keys(byRow).forEach(function(r) {
            if (byRow[r].hasData) {
                byRow[r].items.forEach(function(it) { out.push(it); });
            }
        });
        return JSON.stringify(out);
    }

    document.getElementById('btnSubmitFhc').addEventListener('click', async function() {
        goStep(7);
        var goals = Array.from(document.querySelectorAll('.js-goal-cb:checked')).map(function(c) { return c.value; }).join(',');
        var danaEl = document.querySelector('.js-dana-cb:checked');
        var danaVal = danaEl ? danaEl.value : '';
        var proteksi = Array.from(document.querySelectorAll('.js-prot-cb:checked')).map(function(c) { return c.value; }).join(',');
        var invEl = document.querySelector('.js-inv-cb:checked');
        var invVal = invEl ? invEl.value : '';
        var rencana = Array.from(document.querySelectorAll('.js-inst-cb:checked')).map(function(c) { return c.value; }).join(',');

        var inc = parseNum(document.getElementById('fhc_income').value);
        var exp = parseNum(document.getElementById('fhc_expense').value);

        // Derive schema-compatible legacy brackets deterministically from real cashflow when user entered income/expense
        var savingVal = document.getElementById('fhc_saving').value;
        var spendingVal = document.getElementById('fhc_spending').value;
        var pensiunVal = document.getElementById('fhc_pensiun').value;
        var amountVal = '';
        var budgetVal = '';
        var fundVal = '';

        if (inc > 0) {
            var ratio = exp / inc;
            if (ratio <= 0.30) {
                amountVal = '10%-30% dari penghasilan /bln';
                if (!savingVal) savingVal = 'Jumlahnya rutin & konsisten setiap bulan';
                if (!spendingVal) spendingVal = 'Merencanakan dan mencatat semua pembelian';
                if (!pensiunVal) pensiunVal = 'Ya';
            } else if (ratio <= 0.50) {
                amountVal = '30%-50% dari penghasilan /bln';
                if (!savingVal) savingVal = 'Rutin nabung bila ada maunya (beli rumah/liburan/hobi)';
                if (!spendingVal) spendingVal = 'Merencanakan pembelian tapi tidak mencatat';
                if (!pensiunVal) pensiunVal = 'Ya';
            } else if (ratio <= 0.70) {
                amountVal = '50%-70% dari penghasilan /bln';
                if (!savingVal) savingVal = 'Menabung jika ada uang lebih';
                if (!spendingVal) spendingVal = 'Cenderung spontan tanpa perencanaan sebelumnya';
                if (!pensiunVal) pensiunVal = (ratio <= 0.65) ? 'Ya' : 'Tidak';
            } else {
                amountVal = '>70% dari penghasilan /bln';
                if (!savingVal) savingVal = 'Hampir setiap bulan, uang habis terus';
                if (!spendingVal) spendingVal = 'Membeli semua barang yang saya mau';
                if (!pensiunVal) pensiunVal = 'Tidak';
            }

            if (proteksi && proteksi.indexOf('Belum memiliki') === -1) {
                budgetVal = '10%-30% dari penghasilan /bln';
            }
            if (invVal && invVal.indexOf('Tidak') === -1) {
                var surplusRatio = Math.max(0, (inc - exp) / inc);
                if (surplusRatio >= 0.30) fundVal = '>30% dari penghasilan /bln';
                else if (surplusRatio >= 0.20) fundVal = '20%-30% dari penghasilan /bln';
                else if (surplusRatio >= 0.10) fundVal = '10%-20% dari penghasilan /bln';
                else fundVal = '< 10% dari penghasilan /bln';
            }
        }

        var fd = new FormData();
        fd.append('mode', document.getElementById('fhc_mode').value || 'self');
        fd.append('name', document.getElementById('fhc_name').value || '');
        fd.append('gender', document.getElementById('fhc_gender').value || 'M');
        fd.append('email', (document.getElementById('fhc_email') && document.getElementById('fhc_email').value) || '');
        fd.append('phone', (document.getElementById('fhc_phone') && document.getElementById('fhc_phone').value) || '');
        fd.append('address', (document.getElementById('fhc_address') && document.getElementById('fhc_address').value) || '');
        fd.append('dob', document.getElementById('fhc_dob').value || '');
        fd.append('tanggungan', document.getElementById('fhc_tang1').value || '0');
        fd.append('tanggungan2', document.getElementById('fhc_tang2').value || '0');
        fd.append('goals', goals);
        fd.append('goals_lainnya', (document.getElementById('fhc_goals_lainnya') && document.getElementById('fhc_goals_lainnya').value) || '');
        fd.append('pensiun', pensiunVal);
        fd.append('saving', savingVal);
        fd.append('spending', spendingVal);
        fd.append('amount', amountVal);
        fd.append('budget', budgetVal);
        fd.append('dana', danaVal);
        fd.append('proteksi', proteksi);
        fd.append('investasi', invVal);
        fd.append('rencana', rencana);
        fd.append('fund', fundVal);
        fd.append('jsonDetail', collectModalFields('.field'));
        fd.append('jsonDetailRS', collectModalFields('.fieldrs'));
        fd.append('jsonDetailJiwa', collectModalFields('.fieldjw'));

        try {
            var res = await fetch(BASE + 'Checkfin/answer', {
                method: 'POST',
                body: fd,
                credentials: 'same-origin'
            });
            var idText = (await res.text()).trim();
            setTimeout(function() {
                window.location.href = BASE + 'Checkfin/result?id=' + encodeURIComponent(idText);
            }, 650);
        } catch (err) {
            goStep(6);
            alert('Gagal menyimpan Financial Health Check. Silakan coba lagi.');
        }
    });

    calcSurplus();
})();
</script>
</body>
</html>
