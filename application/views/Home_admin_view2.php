<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <title><?php echo APP_NAME; ?> | Connect AI</title>

    <?php include "includes/include_js_css.php"; ?>

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Montserrat, Arial, sans-serif;
            color: #151515;
        }

        body {
            padding-bottom: 95px;
        }

        a,
        a:hover,
        a:focus {
            color: inherit;
            text-decoration: none;
        }

        /* =========================================================
           PAGE
        ========================================================= */

        .connect-page {
            width: 100%;
            max-width: 760px;
            margin: auto;
            padding: 24px 20px 30px 20px;
            background: #fff;
        }

        /* =========================================================
           HEADER
        ========================================================= */

        .connect-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding: 5px 5px 0;
        }

        .connect-header-title {
            margin: 0;
            font-size: 35px;
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .connect-header-title .ai-text {
            color: #d90000;
        }

        .spark {
            color: #d90000;
            font-size: 28px;
            vertical-align: top;
        }

        .connect-header-subtitle {
            margin-top: 8px;
            font-size: 16px;
            color: #555;
            font-weight: 500;
        }

        .robot-logo {
            width: 79px;
            height: 79px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 49px;
            background:
                radial-gradient(circle at center,
                    rgba(220, 0, 0, .15),
                    rgba(255, 255, 255, 0) 68%);
            flex-shrink: 0;
        }

        /* =========================================================
           GREETING
        ========================================================= */

        .greeting-card {
            border-radius: 20px;
            border: 1px solid #f5dede;
            background:
                linear-gradient(105deg, #fffafa 0%, #fff 52%, #fff7f7 100%);
            padding: 24px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 26px;
            box-shadow: 0 2px 10px rgba(190, 0, 0, 0.025);
        }

        .greeting-content {
            flex: 1;
        }

        .greeting-title {
            font-size: 25px;
            margin: 0 0 8px;
            font-weight: 800;
        }

        .greeting-desc {
            font-size: 15px;
            color: #5a5a5a;
            line-height: 1.55;
            margin: 0;
        }

        .greeting-desc strong {
            color: #cf0000;
        }

        .btn-ai {
            min-width: 145px;
            height: 55px;
            border: 0;
            outline: 0;
            border-radius: 13px;
            background: #d40000;
            color: #fff !important;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            box-shadow: 0 7px 20px rgba(210, 0, 0, .18);
            transition: .2s;
        }

        .btn-ai:hover {
            background: #b80000;
            transform: translateY(-1px);
        }

        /* =========================================================
           KPI
        ========================================================= */

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .kpi-card {
            min-height: 180px;
            border: 1px solid #eeeeee;
            border-radius: 20px;
            padding: 19px 15px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,.015);
        }

        .kpi-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            font-size: 21px;
        }

        .kpi-red {
            color: #d40000;
            background: #fff0f0;
        }

        .kpi-orange {
            color: #f2a000;
            background: #fff7e7;
        }

        .kpi-green {
            color: #24ae65;
            background: #ecfbf2;
        }

        .kpi-purple {
            color: #744fdf;
            background: #f3efff;
        }

        .kpi-label {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .kpi-main {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            white-space: nowrap;
        }

        .kpi-value {
            font-size: 31px;
            font-weight: 800;
            line-height: 1;
        }

        .kpi-change {
            font-size: 13px;
            font-weight: 700;
            padding-bottom: 3px;
        }

        .text-up {
            color: #15934f;
        }

        .text-down {
            color: #d80000;
        }

        .kpi-footer {
            margin-top: 10px;
            color: #777;
            font-size: 11px;
            line-height: 1.4;
        }

        /* =========================================================
           SECTION
        ========================================================= */

        .dashboard-section {
            border: 1px solid #eeeeee;
            border-radius: 20px;
            background: #fff;
            padding: 22px 18px 18px;
            margin-bottom: 24px;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 18px;
        }

        .section-title-wrap {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .section-icon {
            width: 35px;
            color: #d40000;
            font-size: 27px;
            text-align: center;
            line-height: 1;
        }

        .section-title {
            font-size: 21px;
            font-weight: 800;
            line-height: 1.2;
            margin: 0;
        }

        .section-subtitle {
            margin-top: 4px;
            color: #777;
            font-size: 12px;
        }

        .section-see-all {
            font-size: 13px;
            color: #d40000 !important;
            font-weight: 700;
            white-space: nowrap;
        }

        .section-see-all i {
            margin-left: 6px;
        }

        /* =========================================================
           PRIORITY
        ========================================================= */

        .priority-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .priority-item {
            display: grid;
            grid-template-columns: 46px 195px 1fr 50px;
            align-items: center;
            min-height: 104px;
            padding: 13px 16px;
            border: 1px solid #eeeeee;
            border-radius: 17px;
            background: #fff;
        }

        .priority-number {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
        }

        .priority-number.red {
            background: #d40000;
        }

        .priority-number.orange {
            background: #ffad10;
        }

        .priority-number.green {
            background: #2bb46c;
        }

        .priority-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .priority-avatar {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            object-fit: cover;
            background: #f0f0f0;
            border: 1px solid #ececec;
        }

        .avatar-placeholder {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            color: #777;
            flex-shrink: 0;
        }

        .priority-name {
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 3px;
        }

        .priority-area {
            font-size: 12px;
            color: #777;
            margin-bottom: 5px;
        }

        .priority-badge {
            display: inline-block;
            border-radius: 20px;
            padding: 3px 7px;
            font-size: 9px;
            font-weight: 700;
        }

        .badge-danger {
            background: #fff1f1;
            color: #d30000;
        }

        .badge-warning {
            background: #fff7e8;
            color: #e69a00;
        }

        .badge-success {
            background: #eaf9f1;
            color: #159b55;
        }

        .priority-info {
            border-left: 1px solid #eee;
            padding-left: 22px;
            min-height: 64px;
            display: flex;
            justify-content: center;
            flex-direction: column;
        }

        .priority-info-title {
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .priority-info-desc {
            font-size: 13px;
            color: #666;
            line-height: 1.45;
        }

        .priority-arrow {
            margin-left: auto;
            width: 46px;
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            color: #cf0000;
            background: #fff1f1;
            font-size: 22px;
        }

        .priority-footer {
            margin-top: 13px;
            height: 49px;
            border-radius: 12px;
            background: #fff0f0;
            color: #d00000 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            font-size: 14px;
            font-weight: 800;
        }

        /* =========================================================
           INSIGHT
        ========================================================= */

        .insight-section {
            padding-bottom: 16px;
        }

        .insight-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .insight-card {
            border-radius: 18px;
            padding: 18px 15px 14px;
            min-height: 205px;
            display: flex;
            flex-direction: column;
        }

        .insight-green {
            background: #f0fcf5;
            border: 1px solid #e0f6e9;
        }

        .insight-orange {
            background: #fff9ed;
            border: 1px solid #faefd6;
        }

        .insight-red {
            background: #fff2f2;
            border: 1px solid #f8dddd;
        }

        .insight-top {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 5px;
        }

        .insight-icon {
            font-size: 27px;
        }

        .insight-green .insight-icon {
            color: #14a45a;
        }

        .insight-orange .insight-icon {
            color: #f4a000;
        }

        .insight-red .insight-icon {
            color: #d30000;
        }

        .insight-label {
            font-size: 12px;
            font-weight: 700;
        }

        .insight-value {
            font-size: 25px;
            font-weight: 800;
            margin: 3px 0 8px;
        }

        .insight-change {
            font-size: 12px;
            color: #666;
            margin-bottom: 10px;
        }

        .insight-desc {
            font-size: 12px;
            line-height: 1.45;
            color: #555;
            margin-bottom: 13px;
            min-height: 37px;
        }

        .insight-btn {
            margin-top: auto;
            height: 40px;
            border-radius: 10px;
            padding: 0 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 700;
            font-size: 12px;
        }

        .insight-green .insight-btn {
            background: #e2f9ec;
            color: #159957;
        }

        .insight-orange .insight-btn {
            background: #fff1d5;
            color: #e99900;
        }

        .insight-red .insight-btn {
            background: #ffe4e4;
            color: #d00000;
        }

        /* =========================================================
           BOTTOM NAV
        ========================================================= */

        .connect-bottom-nav {
            position: fixed;
            z-index: 9999;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 760px;
            height: 82px;
            padding: 10px 13px 7px;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            align-items: center;
            background: #fff;
            border-top: 1px solid #eee;
            border-radius: 25px 25px 0 0;
            box-shadow: 0 -5px 22px rgba(0,0,0,.06);
        }

        .bottom-nav-item {
            height: 65px;
            color: #606060 !important;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            font-size: 11px;
            font-weight: 500;
        }

        .bottom-nav-item i {
            font-size: 24px;
        }

        .bottom-nav-item.active {
            color: #d00000 !important;
            font-weight: 700;
        }

        .bottom-ai-wrap {
            transform: translateY(-19px);
        }

        .bottom-ai-button {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background:
                radial-gradient(circle at 35% 30%, #ec3333, #b60000 68%);
            border: 5px solid #fff;
            box-shadow: 0 4px 12px rgba(170, 0, 0, .25);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 35px;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 600px) {

            body {
                background: #fff;
            }

            .connect-page {
                padding: 21px 17px 20px;
            }

            .connect-header {
                margin-bottom: 21px;
            }

            .connect-header-title {
                font-size: 29px;
            }

            .connect-header-subtitle {
                font-size: 14px;
            }

            .robot-logo {
                width: 65px;
                height: 65px;
                font-size: 40px;
            }

            .greeting-card {
                padding: 20px 18px;
                border-radius: 17px;
            }

            .greeting-title {
                font-size: 22px;
            }

            .greeting-desc {
                font-size: 13px;
            }

            .btn-ai {
                min-width: 130px;
                height: 51px;
                font-size: 14px;
            }

            .kpi-grid {
                gap: 10px;
            }

            .kpi-card {
                padding: 14px 11px;
                min-height: 157px;
                border-radius: 16px;
            }

            .kpi-icon {
                width: 36px;
                height: 36px;
                margin-bottom: 14px;
                font-size: 18px;
            }

            .kpi-label {
                font-size: 12px;
            }

            .kpi-value {
                font-size: 27px;
            }

            .kpi-change {
                font-size: 10px;
            }

            .kpi-footer {
                font-size: 9px;
            }

            .dashboard-section {
                padding: 19px 14px 15px;
            }

            .section-title {
                font-size: 18px;
            }

            .priority-item {
                grid-template-columns: 42px 175px 1fr 42px;
                padding: 11px;
            }

            .priority-avatar,
            .avatar-placeholder {
                width: 50px;
                height: 50px;
            }

            .priority-info {
                padding-left: 16px;
            }
        }

        @media (max-width: 480px) {

            .connect-page {
                padding-left: 14px;
                padding-right: 14px;
            }

            .connect-header-title {
                font-size: 25px;
            }

            .connect-header-subtitle {
                font-size: 12px;
            }

            .robot-logo {
                width: 57px;
                height: 57px;
                font-size: 35px;
            }

            .greeting-card {
                gap: 10px;
                padding: 17px 14px;
            }

            .greeting-title {
                font-size: 19px;
            }

            .greeting-desc {
                font-size: 11px;
            }

            .btn-ai {
                min-width: 105px;
                padding: 0 10px;
                height: 45px;
                font-size: 12px;
            }

            .kpi-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 7px;
            }

            .kpi-card {
                min-height: 139px;
                padding: 11px 8px;
            }

            .kpi-icon {
                width: 31px;
                height: 31px;
                font-size: 15px;
                margin-bottom: 11px;
            }

            .kpi-label {
                font-size: 10px;
                white-space: nowrap;
            }

            .kpi-value {
                font-size: 22px;
            }

            .kpi-change {
                font-size: 8px;
            }

            .kpi-footer {
                font-size: 8px;
            }

            .section-title {
                font-size: 16px;
            }

            .section-subtitle {
                font-size: 9px;
            }

            .section-see-all {
                font-size: 10px;
            }

            .priority-item {
                grid-template-columns: 34px 135px 1fr 35px;
                min-height: 87px;
                padding: 10px 9px;
            }

            .priority-number {
                width: 31px;
                height: 31px;
                font-size: 15px;
            }

            .priority-avatar,
            .avatar-placeholder {
                width: 44px;
                height: 44px;
            }

            .priority-user {
                gap: 7px;
            }

            .priority-name {
                font-size: 11px;
            }

            .priority-area {
                font-size: 9px;
            }

            .priority-badge {
                font-size: 7px;
                padding: 2px 4px;
            }

            .priority-info {
                padding-left: 10px;
                min-height: 53px;
            }

            .priority-info-title {
                font-size: 11px;
                margin-bottom: 3px;
            }

            .priority-info-desc {
                font-size: 9px;
            }

            .priority-arrow {
                width: 33px;
                height: 42px;
                font-size: 16px;
            }

            .insight-grid {
                gap: 7px;
            }

            .insight-card {
                padding: 13px 9px 10px;
                min-height: 185px;
            }

            .insight-icon {
                font-size: 20px;
            }

            .insight-label {
                font-size: 9px;
            }

            .insight-value {
                font-size: 20px;
            }

            .insight-change {
                font-size: 9px;
            }

            .insight-desc {
                font-size: 9px;
                min-height: 40px;
            }

            .insight-btn {
                font-size: 9px;
                height: 34px;
                padding: 0 8px;
            }
        }

        @media (max-width: 370px) {

            .kpi-grid {
                overflow-x: auto;
                grid-template-columns: repeat(4, 90px);
            }

            .priority-item {
                grid-template-columns: 32px 120px 1fr 32px;
            }
        }
    </style>
</head>

<body>

<?php

/* ================================================================
   CONTOH DATA
   Nanti bagian ini tinggal diganti dari database/controller.
================================================================ */

$namaUser = $this->session->userdata("name");

if (!$namaUser) {
    $namaUser = "Chris";
}


/* KPI */

$timAktif = 128;
$pipeline = 85;
$closing = 32;
$teamHealth = 72;


/* PRIORITY */

$priorities = array(

    array(
        "no" => 1,
        "number_class" => "red",
        "name" => "Kevin",
        "area" => "AAB • Jakarta",
        "badge" => "RISIKO TINGGI",
        "badge_class" => "badge-danger",
        "badge_icon" => "fa fa-exclamation-circle",
        "title" => "Risiko resign 78%",
        "desc" => "Aktivitas turun 60%<br>(7 hari terakhir)",
        "photo" => ""
    ),

    array(
        "no" => 2,
        "number_class" => "orange",
        "name" => "Bella",
        "area" => "AAB • Bandung",
        "badge" => "MOMENTUM TINGGI",
        "badge_class" => "badge-warning",
        "badge_icon" => "fa fa-fire",
        "title" => "Tinggal 1 closing",
        "desc" => "92% chance<br>to hit Bali",
        "photo" => ""
    ),

    array(
        "no" => 3,
        "number_class" => "green",
        "name" => "Joy",
        "area" => "AAB • Surabaya",
        "badge" => "PERFORMANCE TURUN",
        "badge_class" => "badge-success",
        "badge_icon" => "fa fa-arrow-down",
        "title" => "Presentasi turun 40%",
        "desc" => "vs minggu lalu",
        "photo" => ""
    )

);

?>

<div class="connect-page">

    <!-- =========================================================
         HEADER
    ========================================================== -->

    <div class="connect-header">

        <div>

            <div class="connect-header-title">
                Connect <span class="ai-text">AI</span>
                <span class="spark">✦</span>
            </div>

            <div class="connect-header-subtitle">
                Your AI Copilot for Smarter Actions
            </div>

        </div>

        <div class="robot-logo">
            🤖
        </div>

    </div>


    <!-- =========================================================
         GREETING
    ========================================================== -->

    <div class="greeting-card">

        <div class="greeting-content">

            <div class="greeting-title">
                Hi, <?php echo htmlspecialchars($namaUser); ?>! 👋
            </div>

            <p class="greeting-desc">
                Saya sudah menganalisis data tim Anda.<br>
                Fokus hari ini ada
                <strong>3 prioritas utama</strong><br>
                yang berdampak paling besar.
            </p>

        </div>

        <a href="<?php echo base_url(); ?>connectai"
           class="btn-ai">

            <span>✦</span>
            Tanya AI

        </a>

    </div>


    <!-- =========================================================
         KPI
    ========================================================== -->

    <div class="kpi-grid">

        <!-- Tim Aktif -->

        <div class="kpi-card">

            <div class="kpi-icon kpi-red">
                <i class="fa fa-users"></i>
            </div>

            <div class="kpi-label">
                Tim Aktif
            </div>

            <div class="kpi-main">

                <div class="kpi-value">
                    <?php echo number_format($timAktif); ?>
                </div>

                <div class="kpi-change text-down">
                    +12%
                </div>

            </div>

            <div class="kpi-footer">
                vs minggu lalu
            </div>

        </div>


        <!-- Pipeline -->

        <div class="kpi-card">

            <div class="kpi-icon kpi-orange">
                <i class="fa fa-line-chart"></i>
            </div>

            <div class="kpi-label">
                Pipeline
            </div>

            <div class="kpi-main">

                <div class="kpi-value">
                    <?php echo number_format($pipeline); ?>
                </div>

                <div class="kpi-change text-down">
                    -5%
                </div>

            </div>

            <div class="kpi-footer">
                vs minggu lalu
            </div>

        </div>


        <!-- Closing -->

        <div class="kpi-card">

            <div class="kpi-icon kpi-green">
                <i class="fa fa-bullseye"></i>
            </div>

            <div class="kpi-label">
                Closing
            </div>

            <div class="kpi-main">

                <div class="kpi-value">
                    <?php echo number_format($closing); ?>
                </div>

                <div class="kpi-change text-up">
                    +8%
                </div>

            </div>

            <div class="kpi-footer">
                vs minggu lalu
            </div>

        </div>


        <!-- Team Health -->

        <div class="kpi-card">

            <div class="kpi-icon kpi-purple">
                <i class="fa fa-heartbeat"></i>
            </div>

            <div class="kpi-label">
                Team Health
            </div>

            <div class="kpi-main">

                <div class="kpi-value">
                    <?php echo $teamHealth; ?>%
                </div>

                <div class="kpi-change text-up">
                    Baik
                </div>

            </div>

            <div class="kpi-footer">
                vs minggu lalu
            </div>

        </div>

    </div>


    <!-- =========================================================
         PRIORITAS
    ========================================================== -->

    <section class="dashboard-section">

        <div class="section-header">

            <div class="section-title-wrap">

                <div class="section-icon">
                    ✦
                </div>

                <div>

                    <div class="section-title">
                        3 Prioritas Hari Ini
                    </div>

                    <div class="section-subtitle">
                        Fokus ke hal yang memberi hasil terbesar
                    </div>

                </div>

            </div>

            <a href="<?php echo base_url(); ?>priority"
               class="section-see-all">

                Lihat Semua
                <i class="fa fa-chevron-right"></i>

            </a>

        </div>


        <div class="priority-list">

            <?php foreach ($priorities as $priority) { ?>

                <a href="#"
                   class="priority-item">

                    <div>

                        <div class="priority-number <?php echo $priority["number_class"]; ?>">
                            <?php echo $priority["no"]; ?>
                        </div>

                    </div>


                    <div class="priority-user">

                        <?php if ($priority["photo"] != "") { ?>

                            <img
                                src="<?php echo $priority["photo"]; ?>"
                                class="priority-avatar"
                                alt="">

                        <?php } else { ?>

                            <div class="avatar-placeholder">
                                <i class="fa fa-user"></i>
                            </div>

                        <?php } ?>


                        <div>

                            <div class="priority-name">
                                <?php echo $priority["name"]; ?>
                            </div>

                            <div class="priority-area">
                                <?php echo $priority["area"]; ?>
                            </div>

                            <span class="priority-badge <?php echo $priority["badge_class"]; ?>">

                                <i class="<?php echo $priority["badge_icon"]; ?>"></i>

                                <?php echo $priority["badge"]; ?>

                            </span>

                        </div>

                    </div>


                    <div class="priority-info">

                        <div class="priority-info-title">
                            <?php echo $priority["title"]; ?>
                        </div>

                        <div class="priority-info-desc">
                            <?php echo $priority["desc"]; ?>
                        </div>

                    </div>


                    <div class="priority-arrow">

                        <i class="fa fa-chevron-right"></i>

                    </div>

                </a>

            <?php } ?>

        </div>


        <a href="<?php echo base_url(); ?>priority"
           class="priority-footer">

            Lihat Semua Prioritas (7)

            <i class="fa fa-chevron-right"></i>

        </a>

    </section>


    <!-- =========================================================
         INSIGHT
    ========================================================== -->

    <section class="dashboard-section insight-section">

        <div class="section-header">

            <div class="section-title-wrap">

                <div class="section-icon">
                    <i class="fa fa-lightbulb-o"></i>
                </div>

                <div class="section-title">
                    Insight Cepat
                </div>

            </div>

            <a href="<?php echo base_url(); ?>insight"
               class="section-see-all">

                Lihat Semua
                <i class="fa fa-chevron-right"></i>

            </a>

        </div>


        <div class="insight-grid">


            <!-- Momentum -->

            <div class="insight-card insight-green">

                <div class="insight-top">

                    <div class="insight-icon">
                        <i class="fa fa-line-chart"></i>
                    </div>

                    <div>

                        <div class="insight-label">
                            Momentum Naik
                        </div>

                        <div class="insight-value">
                            12 Orang
                        </div>

                    </div>

                </div>


                <div class="insight-change">
                    ↑ 18% dari minggu lalu
                </div>

                <div class="insight-desc">
                    Siap didorong lebih jauh
                </div>

                <a href="#"
                   class="insight-btn">

                    Lihat Siapa Saja

                    <i class="fa fa-chevron-right"></i>

                </a>

            </div>


            <!-- Attention -->

            <div class="insight-card insight-orange">

                <div class="insight-top">

                    <div class="insight-icon">
                        <i class="fa fa-user"></i>
                    </div>

                    <div>

                        <div class="insight-label">
                            Perlu Perhatian
                        </div>

                        <div class="insight-value">
                            9 Orang
                        </div>

                    </div>

                </div>


                <div class="insight-change">
                    ↑ 3% dari minggu lalu
                </div>

                <div class="insight-desc">
                    Butuh coaching segera
                </div>

                <a href="#"
                   class="insight-btn">

                    Lihat Daftar

                    <i class="fa fa-chevron-right"></i>

                </a>

            </div>


            <!-- Resign -->

            <div class="insight-card insight-red">

                <div class="insight-top">

                    <div class="insight-icon">
                        <i class="fa fa-exclamation-triangle"></i>
                    </div>

                    <div>

                        <div class="insight-label">
                            Risiko Resign
                        </div>

                        <div class="insight-value">
                            5 Orang
                        </div>

                    </div>

                </div>


                <div class="insight-change">
                    ↑ <strong style="color:#d00000;">2%</strong>
                    dari minggu lalu
                </div>

                <div class="insight-desc">
                    Lakukan tindakan cepat
                </div>

                <a href="#"
                   class="insight-btn">

                    Lihat Daftar

                    <i class="fa fa-chevron-right"></i>

                </a>

            </div>

        </div>

    </section>

</div>


<!-- =============================================================
     BOTTOM NAVIGATION
============================================================= -->

<nav class="connect-bottom-nav">

    <a href="<?php echo base_url(); ?>home"
       class="bottom-nav-item">

        <i class="fa fa-home"></i>

        <span>
            Home
        </span>

    </a>


    <a href="<?php echo base_url(); ?>training"
       class="bottom-nav-item">

        <i class="fa fa-newspaper-o"></i>

        <span>
            Training
        </span>

    </a>


    <a href="<?php echo base_url(); ?>ai"
       class="bottom-nav-item bottom-ai-wrap">

        <div class="bottom-ai-button">
            🤖
        </div>

    </a>


    <a href="<?php echo base_url(); ?>scan"
       class="bottom-nav-item">

        <i class="fa fa-qrcode"></i>

        <span>
            Scan QR
        </span>

    </a>


    <a href="<?php echo base_url(); ?>connectai"
       class="bottom-nav-item active">

        <span style="
            font-size:25px;
            line-height:25px;
        ">
            ✦
        </span>

        <span>
            Connect AI
        </span>

    </a>

</nav>


</body>
</html>