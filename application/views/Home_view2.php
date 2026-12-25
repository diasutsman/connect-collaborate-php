<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1, maximum-scale=1">

    <title><?php echo APP_NAME; ?> | Dashboard</title>

    <?php include "includes/include_js_css.php"; ?>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Montserrat, Arial, sans-serif;
        }

        a,
        a:hover,
        a:focus {
            text-decoration: none;
        }


        /* ==========================================================
           DISPLAY MODE
        ========================================================== */

        .mobile-ai-layout {
            display: none;
        }

        .desktop-dashboard-layout {
            display: block;
        }



        /* ==========================================================
           DESKTOP
           STRUKTUR SEPERTI SCREENSHOT KEDUA
        ========================================================== */

        @media (min-width: 769px) {

            body {
                background: #edf1f6 !important;
            }

            /*
             * JANGAN hide header/sidebar.
             */

            .main-header {
                display: block !important;
            }

            .main-sidebar {
                display: block !important;
            }

            .desktop-dashboard-layout {
                display: block !important;
            }

            .mobile-ai-layout {
                display: none !important;
            }

            /*
             * Sesuaikan dengan lebar sidebar project Anda.
             * screenshot sekitar 260-280px
             */

            .content-wrapper {
                margin-left: 270px !important;
                background: #edf1f6 !important;
                min-height: 100vh !important;
            }

            .desktop-dashboard-content {
                padding: 30px 30px 45px;
            }

            .desktop-page-title {
                font-size: 26px;
                font-weight: 800;
                margin: 0 0 20px;
            }


            /* ==============================
               CONNECT AI DESKTOP HEADER
            ============================== */

            .desktop-ai-header {
                background: #fff;

                border-radius: 18px;

                padding: 24px 28px;

                display: flex;

                align-items: center;
                justify-content: space-between;

                margin-bottom: 20px;

                border: 1px solid #e8e8e8;
            }

            .desktop-ai-brand {
                font-size: 29px;

                font-weight: 800;

                line-height: 1.1;
            }

            .desktop-ai-brand span {
                color: #d50000;
            }

            .desktop-ai-subtitle {
                margin-top: 6px;

                font-size: 13px;

                color: #777;
            }

            .desktop-ai-bot {
                font-size: 45px;
            }


            /* ==============================
               GREETING DESKTOP
            ============================== */

            .desktop-greeting {
                padding: 27px 30px;

                border-radius: 18px;

                background:
                    linear-gradient(
                        110deg,
                        #fffafa,
                        #ffffff,
                        #fff6f6
                    );

                border: 1px solid #f0dcdc;

                display: flex;

                align-items: center;

                justify-content: space-between;

                margin-bottom: 20px;
            }

            .desktop-greeting-title {
                font-size: 25px;

                font-weight: 800;

                margin-bottom: 8px;
            }

            .desktop-greeting-desc {
                color: #666;

                font-size: 14px;

                line-height: 1.55;
            }

            .desktop-greeting-desc strong {
                color: #cf0000;
            }

            .desktop-ask-ai {
                height: 50px;

                min-width: 145px;

                border-radius: 12px;

                background: #d50000;

                display: flex;

                align-items: center;

                justify-content: center;

                color: #fff !important;

                font-weight: 700;
            }


            /* ==============================
               KPI DESKTOP
            ============================== */

            .desktop-kpi-grid {
                display: grid;

                grid-template-columns:
                    repeat(4, minmax(0,1fr));

                gap: 16px;

                margin-bottom: 20px;
            }

            .desktop-kpi {
                background: white;

                border: 1px solid #e3e6ea;

                border-radius: 16px;

                min-height: 145px;

                padding: 19px;

                box-shadow:
                    0 3px 12px rgba(0,0,0,.025);
            }

            .desktop-kpi-icon {
                width: 38px;
                height: 38px;

                display: flex;

                align-items: center;

                justify-content: center;

                border-radius: 9px;

                margin-bottom: 13px;
            }

            .icon-red {
                color: #d50000;
                background: #fff0f0;
            }

            .icon-yellow {
                color: #ed9c00;
                background: #fff7e7;
            }

            .icon-green {
                color: #19a35a;
                background: #eaf9f1;
            }

            .icon-purple {
                color: #7051dc;
                background: #f1edff;
            }

            .desktop-kpi-title {
                font-size: 12px;

                font-weight: 700;

                margin-bottom: 7px;
            }

            .desktop-kpi-value {
                font-size: 30px;

                font-weight: 800;

                display: inline-block;
            }

            .desktop-kpi-trend {
                font-size: 11px;

                font-weight: 700;

                margin-left: 7px;
            }

            .green {
                color: #159852;
            }

            .red {
                color: #d50000;
            }

            .desktop-kpi-caption {
                margin-top: 7px;

                color: #888;

                font-size: 10px;
            }



            /* ==============================
               DESKTOP MAIN GRID
            ============================== */

            .desktop-main-grid {
                display: grid;

                grid-template-columns:
                    minmax(0, 1.65fr)
                    minmax(310px, .85fr);

                gap: 20px;
            }

            .desktop-panel {
                background: #fff;

                border: 1px solid #e5e5e5;

                border-radius: 18px;

                padding: 22px;
            }

            .desktop-panel-header {
                display: flex;

                align-items: center;

                justify-content: space-between;

                margin-bottom: 18px;
            }

            .desktop-panel-title {
                font-size: 18px;

                font-weight: 800;
            }

            .desktop-see-all {
                color: #d00000;

                font-size: 11px;

                font-weight: 700;
            }



            /* ==============================
               PRIORITY DESKTOP
            ============================== */

            .desktop-priority-list {
                display: flex;

                flex-direction: column;

                gap: 10px;
            }

            .desktop-priority-item {
                border: 1px solid #ededed;

                border-radius: 14px;

                min-height: 88px;

                padding: 12px;

                display: grid;

                grid-template-columns:
                    35px
                    175px
                    minmax(0,1fr)
                    35px;

                align-items: center;
            }

            .desktop-priority-no {
                width: 31px;
                height: 31px;

                border-radius: 50%;

                color: #fff;

                display: flex;

                align-items: center;

                justify-content: center;

                font-weight: 800;
            }

            .p1 {
                background: #d60000;
            }

            .p2 {
                background: #ffad13;
            }

            .p3 {
                background: #28aa66;
            }

            .desktop-user {
                display: flex;

                align-items: center;

                gap: 9px;
            }

            .desktop-user-avatar {
                width: 45px;
                height: 45px;

                border-radius: 50%;

                background: #eee;

                display: flex;

                align-items: center;

                justify-content: center;

                color: #777;
            }

            .desktop-user-name {
                font-size: 12px;

                font-weight: 800;
            }

            .desktop-user-area {
                font-size: 9px;

                color: #777;

                margin-top: 2px;
            }

            .desktop-priority-info {
                border-left: 1px solid #eee;

                padding-left: 18px;
            }

            .desktop-priority-info strong {
                display: block;

                font-size: 12px;

                margin-bottom: 4px;
            }

            .desktop-priority-info span {
                font-size: 10px;

                color: #777;
            }

            .desktop-priority-arrow {
                width: 32px;
                height: 40px;

                background: #fff0f0;

                border-radius: 9px;

                display: flex;

                align-items: center;

                justify-content: center;

                color: #d00000;
            }



            /* ==============================
               INSIGHT DESKTOP
            ============================== */

            .desktop-insight-list {
                display: flex;

                flex-direction: column;

                gap: 12px;
            }

            .desktop-insight {
                border-radius: 13px;

                padding: 15px;
            }

            .desktop-insight.green-box {
                background: #effbf4;
            }

            .desktop-insight.yellow-box {
                background: #fff8e9;
            }

            .desktop-insight.red-box {
                background: #fff0f0;
            }

            .desktop-insight-label {
                font-size: 11px;

                font-weight: 700;
            }

            .desktop-insight-value {
                font-size: 24px;

                font-weight: 800;

                margin-top: 3px;
            }

            .desktop-insight-desc {
                color: #777;

                font-size: 10px;

                margin-top: 6px;
            }

        }



        /* ==========================================================
           TABLET
        ========================================================== */

        @media (min-width: 769px) and (max-width: 1100px) {

            .content-wrapper {
                margin-left: 220px !important;
            }

            .desktop-dashboard-content {
                padding: 22px 20px 35px;
            }

            .desktop-main-grid {
                grid-template-columns: 1fr;
            }

            .desktop-kpi-grid {
                grid-template-columns:
                    repeat(2,1fr);
            }

        }



        /* ==========================================================
           MOBILE
           CONNECT AI MOCKUP
        ========================================================== */

        @media (max-width: 768px) {

            body {
                background: #fff !important;

                padding-bottom:
                    calc(
                        80px +
                        env(safe-area-inset-bottom)
                    );
            }

            /*
             * Desktop navigation hidden only on mobile.
             */

            .main-header,
            .main-sidebar {
                display: none !important;
            }

            .desktop-dashboard-layout {
                display: none !important;
            }

            .mobile-ai-layout {
                display: block !important;
            }

            .content-wrapper {
                margin-left: 0 !important;

                background: #fff !important;

                min-height: auto !important;
            }


            /* ==============================
               MOBILE PAGE
            ============================== */

            .mobile-ai-page {
                width: 100%;

                max-width: 600px;

                margin: auto;

                padding:
                    max(
                        22px,
                        env(safe-area-inset-top)
                    )
                    16px
                    25px;
            }


            /* HEADER */

            .mobile-ai-header {
                display: flex;

                justify-content: space-between;

                align-items: flex-start;

                margin-bottom: 25px;
            }

            .mobile-ai-title {
                font-size: 27px;

                font-weight: 800;

                line-height: 1.1;
            }

            .mobile-ai-title span {
                color: #d00000;
            }

            .mobile-ai-subtitle {
                margin-top: 7px;

                color: #555;

                font-size: 12px;
            }

            .mobile-ai-robot {
                font-size: 45px;
            }


            /* GREETING */

            .mobile-greeting {
                border: 1px solid #f1dddd;

                border-radius: 17px;

                padding: 17px 14px;

                display: flex;

                align-items: center;

                justify-content: space-between;

                background:
                    linear-gradient(
                        110deg,
                        #fffafa,
                        #fff,
                        #fff7f7
                    );

                margin-bottom: 24px;
            }

            .mobile-greeting-title {
                font-size: 20px;

                font-weight: 800;

                margin-bottom: 6px;
            }

            .mobile-greeting-desc {
                font-size: 11px;

                line-height: 1.55;

                color: #555;
            }

            .mobile-greeting-desc strong {
                color: #cf0000;
            }

            .mobile-ask {
                min-width: 105px;

                height: 45px;

                background: #d50000;

                border-radius: 11px;

                display: flex;

                align-items: center;

                justify-content: center;

                color: white !important;

                font-size: 11px;

                font-weight: 800;
            }


            /* KPI */

            .mobile-kpi-grid {
                display: grid;

                grid-template-columns:
                    repeat(4,minmax(0,1fr));

                gap: 7px;

                margin-bottom: 22px;
            }

            .mobile-kpi-card {
                height: 143px;

                border: 1px solid #ededed;

                border-radius: 15px;

                padding: 11px 8px;

                background: white;
            }

            .mobile-kpi-icon {
                width: 31px;

                height: 31px;

                border-radius: 8px;

                display: flex;

                align-items: center;

                justify-content: center;

                margin-bottom: 11px;
            }

            .mobile-kpi-label {
                font-size: 9.5px;

                font-weight: 700;

                white-space: nowrap;

                margin-bottom: 7px;
            }

            .mobile-kpi-value {
                font-size: 21px;

                font-weight: 800;

                display: inline-block;
            }

            .mobile-kpi-trend {
                font-size: 7px;

                font-weight: 800;

                margin-left: 2px;
            }

            .mobile-kpi-caption {
                color: #777;

                font-size: 7.5px;

                margin-top: 8px;
            }


            /* SECTIONS */

            .mobile-section {
                border: 1px solid #ededed;

                border-radius: 17px;

                padding: 18px 13px 14px;

                margin-bottom: 20px;
            }

            .mobile-section-header {
                display: flex;

                justify-content: space-between;

                align-items: flex-start;

                margin-bottom: 17px;
            }

            .mobile-section-title {
                font-size: 17px;

                font-weight: 800;
            }

            .mobile-section-subtitle {
                font-size: 9px;

                color: #777;

                margin-top: 3px;
            }

            .mobile-see-all {
                color: #d00000;

                font-size: 9px;

                font-weight: 700;
            }


            /* PRIORITY */

            .mobile-priority-list {
                display: flex;

                flex-direction: column;

                gap: 9px;
            }

            .mobile-priority {
                min-height: 88px;

                display: grid;

                grid-template-columns:
                    33px
                    136px
                    minmax(0,1fr)
                    33px;

                align-items: center;

                padding: 9px 8px;

                border: 1px solid #eee;

                border-radius: 13px;
            }

            .mobile-priority-no {
                width: 30px;

                height: 30px;

                border-radius: 50%;

                display: flex;

                align-items: center;

                justify-content: center;

                color: #fff;

                font-size: 14px;

                font-weight: 800;
            }

            .mobile-user {
                display: flex;

                align-items: center;

                gap: 7px;
            }

            .mobile-avatar {
                width: 43px;

                height: 43px;

                border-radius: 50%;

                background: #eee;

                display: flex;

                align-items: center;

                justify-content: center;

                color: #777;
            }

            .mobile-user-name {
                font-size: 11px;

                font-weight: 800;
            }

            .mobile-user-city {
                font-size: 8px;

                color: #777;

                margin-top: 2px;
            }

            .mobile-priority-info {
                padding-left: 10px;

                border-left: 1px solid #eee;
            }

            .mobile-priority-info strong {
                font-size: 10px;

                display: block;
            }

            .mobile-priority-info span {
                font-size: 8px;

                color: #666;
            }

            .mobile-arrow {
                width: 30px;

                height: 39px;

                background: #fff0f0;

                border-radius: 9px;

                color: #d00000;

                display: flex;

                justify-content: center;

                align-items: center;
            }


            /* INSIGHT */

            .mobile-insight-grid {
                display: grid;

                grid-template-columns:
                    repeat(3,minmax(0,1fr));

                gap: 7px;
            }

            .mobile-insight {
                min-height: 175px;

                padding: 10px 8px;

                border-radius: 13px;

                display: flex;

                flex-direction: column;
            }

            .mobile-insight.green-box {
                background: #effbf4;
            }

            .mobile-insight.yellow-box {
                background: #fff8e9;
            }

            .mobile-insight.red-box {
                background: #fff1f1;
            }

            .mobile-insight-label {
                font-size: 8px;

                font-weight: 700;
            }

            .mobile-insight-value {
                font-size: 18px;

                font-weight: 800;

                margin-top: 3px;
            }

            .mobile-insight-small {
                font-size: 8px;

                color: #666;

                line-height: 1.4;

                margin-top: 8px;
            }


            /* BOTTOM NAV */

            .mobile-bottom-nav {
                position: fixed;

                z-index: 9999;

                bottom: 0;

                left: 0;

                width: 100%;

                height:
                    calc(
                        77px +
                        env(safe-area-inset-bottom)
                    );

                display: grid;

                grid-template-columns:
                    repeat(5,1fr);

                background: white;

                border-top: 1px solid #eee;

                border-radius:
                    24px
                    24px
                    0
                    0;

                box-shadow:
                    0 -5px 20px rgba(0,0,0,.06);
            }

            .mobile-nav {
                display: flex;

                flex-direction: column;

                justify-content: center;

                align-items: center;

                gap: 4px;

                font-size: 9px;

                color: #555 !important;
            }

            .mobile-nav i {
                font-size: 21px;
            }

            .mobile-nav.active {
                color: #d00000 !important;

                font-weight: 800;
            }

            .mobile-center-ai {
                transform: translateY(-17px);
            }

            .mobile-center-circle {
                width: 63px;

                height: 63px;

                border: 5px solid white;

                border-radius: 50%;

                background: #cc0000;

                color: white;

                display: flex;

                justify-content: center;

                align-items: center;

                font-size: 25px;

                box-shadow:
                    0 5px 13px rgba(180,0,0,.25);
            }

        }


        @media (max-width: 370px) {

            .mobile-priority {
                grid-template-columns:
                    30px
                    120px
                    minmax(0,1fr)
                    30px;
            }

        }

    </style>

</head>


<body class="hold-transition sidebar-mini">

<?php

$userName = $this->session->userdata("name");

if (!$userName) {
    $userName = "Hanafi";
}

?>


<div class="wrapper">


    <!-- =========================================================
         DESKTOP HEADER + SIDEBAR
         TETAP PAKAI PUNYA PROJECT LAMA
    ========================================================== -->

    <?php include "includes/header_home.php"; ?>

    <?php include "includes/hidden.php"; ?>

    <?php include "includes/navigation.php"; ?>



    <!-- =========================================================
         CONTENT WRAPPER
    ========================================================== -->

    <div class="content-wrapper">


        <!-- =====================================================
             DESKTOP
        ====================================================== -->

        <div class="desktop-dashboard-layout">

            <div class="desktop-dashboard-content">


                <h1 class="desktop-page-title">
                    Dashboard
                </h1>


                <!-- AI HEADER -->

                <div class="desktop-ai-header">

                    <div>

                        <div class="desktop-ai-brand">

                            Connect <span>AI ✦</span>

                        </div>

                        <div class="desktop-ai-subtitle">

                            Your AI Copilot for Smarter Actions

                        </div>

                    </div>

                    <div class="desktop-ai-bot">

                        🤖

                    </div>

                </div>



                <!-- GREETING -->

                <div class="desktop-greeting">


                    <div>

                        <div class="desktop-greeting-title">

                            Hi,
                            <?php echo htmlspecialchars($userName); ?>!
                            👋

                        </div>


                        <div class="desktop-greeting-desc">

                            Saya sudah menganalisis data tim Anda.

                            <br>

                            Fokus hari ini ada

                            <strong>
                                3 prioritas utama
                            </strong>

                            yang berdampak paling besar.

                        </div>

                    </div>


                    <a href="#"
                       class="desktop-ask-ai">

                        ✦ &nbsp; Tanya AI

                    </a>

                </div>



                <!-- KPI -->

                <div class="desktop-kpi-grid">


                    <div class="desktop-kpi">

                        <div class="desktop-kpi-icon icon-red">

                            <i class="fa fa-users"></i>

                        </div>

                        <div class="desktop-kpi-title">
                            Tim Aktif
                        </div>

                        <span class="desktop-kpi-value">
                            128
                        </span>

                        <span class="desktop-kpi-trend red">
                            +12%
                        </span>

                        <div class="desktop-kpi-caption">
                            vs minggu lalu
                        </div>

                    </div>



                    <div class="desktop-kpi">

                        <div class="desktop-kpi-icon icon-yellow">

                            <i class="fa fa-bar-chart"></i>

                        </div>

                        <div class="desktop-kpi-title">
                            Pipeline
                        </div>

                        <span class="desktop-kpi-value">
                            85
                        </span>

                        <span class="desktop-kpi-trend red">
                            -5%
                        </span>

                        <div class="desktop-kpi-caption">
                            vs minggu lalu
                        </div>

                    </div>



                    <div class="desktop-kpi">

                        <div class="desktop-kpi-icon icon-green">

                            <i class="fa fa-bullseye"></i>

                        </div>

                        <div class="desktop-kpi-title">
                            Closing
                        </div>

                        <span class="desktop-kpi-value">
                            32
                        </span>

                        <span class="desktop-kpi-trend green">
                            +8%
                        </span>

                        <div class="desktop-kpi-caption">
                            vs minggu lalu
                        </div>

                    </div>



                    <div class="desktop-kpi">

                        <div class="desktop-kpi-icon icon-purple">

                            <i class="fa fa-heartbeat"></i>

                        </div>

                        <div class="desktop-kpi-title">
                            Team Health
                        </div>

                        <span class="desktop-kpi-value">
                            72%
                        </span>

                        <span class="desktop-kpi-trend green">
                            Baik
                        </span>

                        <div class="desktop-kpi-caption">
                            vs minggu lalu
                        </div>

                    </div>


                </div>



                <!-- DESKTOP CONTENT GRID -->

                <div class="desktop-main-grid">


                    <!-- PRIORITY LEFT -->

                    <section class="desktop-panel">


                        <div class="desktop-panel-header">

                            <div class="desktop-panel-title">

                                ✦ 3 Prioritas Hari Ini

                            </div>

                            <a href="#"
                               class="desktop-see-all">

                                Lihat Semua

                                <i class="fa fa-chevron-right"></i>

                            </a>

                        </div>



                        <div class="desktop-priority-list">


                            <div class="desktop-priority-item">

                                <div class="desktop-priority-no p1">
                                    1
                                </div>


                                <div class="desktop-user">

                                    <div class="desktop-user-avatar">

                                        <i class="fa fa-user"></i>

                                    </div>

                                    <div>

                                        <div class="desktop-user-name">
                                            Kevin
                                        </div>

                                        <div class="desktop-user-area">
                                            AAB • Jakarta
                                        </div>

                                    </div>

                                </div>


                                <div class="desktop-priority-info">

                                    <strong>
                                        Risiko resign 78%
                                    </strong>

                                    <span>
                                        Aktivitas turun 60%
                                        (7 hari terakhir)
                                    </span>

                                </div>


                                <div class="desktop-priority-arrow">

                                    <i class="fa fa-chevron-right"></i>

                                </div>

                            </div>



                            <div class="desktop-priority-item">

                                <div class="desktop-priority-no p2">
                                    2
                                </div>


                                <div class="desktop-user">

                                    <div class="desktop-user-avatar">

                                        <i class="fa fa-user"></i>

                                    </div>

                                    <div>

                                        <div class="desktop-user-name">
                                            Bella
                                        </div>

                                        <div class="desktop-user-area">
                                            AAB • Bandung
                                        </div>

                                    </div>

                                </div>


                                <div class="desktop-priority-info">

                                    <strong>
                                        Tinggal 1 closing
                                    </strong>

                                    <span>
                                        92% chance to hit Bali
                                    </span>

                                </div>


                                <div class="desktop-priority-arrow">

                                    <i class="fa fa-chevron-right"></i>

                                </div>

                            </div>



                            <div class="desktop-priority-item">

                                <div class="desktop-priority-no p3">
                                    3
                                </div>


                                <div class="desktop-user">

                                    <div class="desktop-user-avatar">

                                        <i class="fa fa-user"></i>

                                    </div>

                                    <div>

                                        <div class="desktop-user-name">
                                            Joy
                                        </div>

                                        <div class="desktop-user-area">
                                            AAB • Surabaya
                                        </div>

                                    </div>

                                </div>


                                <div class="desktop-priority-info">

                                    <strong>
                                        Presentasi turun 40%
                                    </strong>

                                    <span>
                                        vs minggu lalu
                                    </span>

                                </div>


                                <div class="desktop-priority-arrow">

                                    <i class="fa fa-chevron-right"></i>

                                </div>

                            </div>


                        </div>

                    </section>



                    <!-- INSIGHT RIGHT -->

                    <section class="desktop-panel">


                        <div class="desktop-panel-header">

                            <div class="desktop-panel-title">

                                Insight Cepat

                            </div>

                            <a href="#"
                               class="desktop-see-all">

                                Lihat Semua

                            </a>

                        </div>



                        <div class="desktop-insight-list">


                            <div class="desktop-insight green-box">

                                <div class="desktop-insight-label">
                                    📈 Momentum Naik
                                </div>

                                <div class="desktop-insight-value">
                                    12 Orang
                                </div>

                                <div class="desktop-insight-desc">
                                    ↑ 18% dari minggu lalu
                                    <br>
                                    Siap didorong lebih jauh
                                </div>

                            </div>



                            <div class="desktop-insight yellow-box">

                                <div class="desktop-insight-label">
                                    👤 Perlu Perhatian
                                </div>

                                <div class="desktop-insight-value">
                                    9 Orang
                                </div>

                                <div class="desktop-insight-desc">
                                    Butuh coaching segera
                                </div>

                            </div>



                            <div class="desktop-insight red-box">

                                <div class="desktop-insight-label">
                                    ⚠ Risiko Resign
                                </div>

                                <div class="desktop-insight-value">
                                    5 Orang
                                </div>

                                <div class="desktop-insight-desc">
                                    Lakukan tindakan cepat
                                </div>

                            </div>


                        </div>

                    </section>


                </div>


            </div>

        </div>



        <!-- =====================================================
             MOBILE CONNECT AI
        ====================================================== -->

        <div class="mobile-ai-layout">

            <div class="mobile-ai-page">


                <!-- HEADER -->

                <div class="mobile-ai-header">

                    <div>

                        <div class="mobile-ai-title">

                            Connect <span>AI ✦</span>

                        </div>

                        <div class="mobile-ai-subtitle">

                            Your AI Copilot for Smarter Actions

                        </div>

                    </div>

                    <div class="mobile-ai-robot">
                        🤖
                    </div>

                </div>



                <!-- GREETING -->

                <div class="mobile-greeting">


                    <div>

                        <div class="mobile-greeting-title">

                            Hi,
                            <?php echo htmlspecialchars($userName); ?>!
                            👋

                        </div>

                        <div class="mobile-greeting-desc">

                            Saya sudah menganalisis data tim Anda.

                            <br>

                            Fokus hari ini ada

                            <strong>
                                3 prioritas utama
                            </strong>

                            <br>

                            yang berdampak paling besar.

                        </div>

                    </div>


                    <a href="#"
                       class="mobile-ask">

                        ✦ Tanya AI

                    </a>

                </div>



                <!-- KPI -->

                <div class="mobile-kpi-grid">


                    <div class="mobile-kpi-card">

                        <div class="mobile-kpi-icon icon-red">

                            <i class="fa fa-users"></i>

                        </div>

                        <div class="mobile-kpi-label">
                            Tim Aktif
                        </div>

                        <span class="mobile-kpi-value">
                            128
                        </span>

                        <span class="mobile-kpi-trend red">
                            +12%
                        </span>

                        <div class="mobile-kpi-caption">
                            vs minggu lalu
                        </div>

                    </div>



                    <div class="mobile-kpi-card">

                        <div class="mobile-kpi-icon icon-yellow">

                            <i class="fa fa-bar-chart"></i>

                        </div>

                        <div class="mobile-kpi-label">
                            Pipeline
                        </div>

                        <span class="mobile-kpi-value">
                            85
                        </span>

                        <span class="mobile-kpi-trend red">
                            -5%
                        </span>

                        <div class="mobile-kpi-caption">
                            vs minggu lalu
                        </div>

                    </div>



                    <div class="mobile-kpi-card">

                        <div class="mobile-kpi-icon icon-green">

                            <i class="fa fa-bullseye"></i>

                        </div>

                        <div class="mobile-kpi-label">
                            Closing
                        </div>

                        <span class="mobile-kpi-value">
                            32
                        </span>

                        <span class="mobile-kpi-trend green">
                            +8%
                        </span>

                        <div class="mobile-kpi-caption">
                            vs minggu lalu
                        </div>

                    </div>



                    <div class="mobile-kpi-card">

                        <div class="mobile-kpi-icon icon-purple">

                            <i class="fa fa-heartbeat"></i>

                        </div>

                        <div class="mobile-kpi-label">
                            Team Health
                        </div>

                        <span class="mobile-kpi-value">
                            72%
                        </span>

                        <span class="mobile-kpi-trend green">
                            Baik
                        </span>

                        <div class="mobile-kpi-caption">
                            vs minggu lalu
                        </div>

                    </div>


                </div>



                <!-- PRIORITIES -->

                <section class="mobile-section">


                    <div class="mobile-section-header">

                        <div>

                            <div class="mobile-section-title">

                                ✦ 3 Prioritas Hari Ini

                            </div>

                            <div class="mobile-section-subtitle">

                                Fokus ke hal yang memberi hasil terbesar

                            </div>

                        </div>

                        <a href="#"
                           class="mobile-see-all">

                            Lihat Semua >

                        </a>

                    </div>



                    <div class="mobile-priority-list">


                        <div class="mobile-priority">

                            <div class="mobile-priority-no p1">
                                1
                            </div>


                            <div class="mobile-user">

                                <div class="mobile-avatar">

                                    <i class="fa fa-user"></i>

                                </div>

                                <div>

                                    <div class="mobile-user-name">
                                        Kevin
                                    </div>

                                    <div class="mobile-user-city">
                                        AAB • Jakarta
                                    </div>

                                </div>

                            </div>


                            <div class="mobile-priority-info">

                                <strong>
                                    Risiko resign 78%
                                </strong>

                                <span>
                                    Aktivitas turun 60%
                                </span>

                            </div>


                            <div class="mobile-arrow">

                                <i class="fa fa-chevron-right"></i>

                            </div>

                        </div>



                        <div class="mobile-priority">

                            <div class="mobile-priority-no p2">
                                2
                            </div>


                            <div class="mobile-user">

                                <div class="mobile-avatar">

                                    <i class="fa fa-user"></i>

                                </div>

                                <div>

                                    <div class="mobile-user-name">
                                        Bella
                                    </div>

                                    <div class="mobile-user-city">
                                        AAB • Bandung
                                    </div>

                                </div>

                            </div>


                            <div class="mobile-priority-info">

                                <strong>
                                    Tinggal 1 closing
                                </strong>

                                <span>
                                    92% chance to hit Bali
                                </span>

                            </div>


                            <div class="mobile-arrow">

                                <i class="fa fa-chevron-right"></i>

                            </div>

                        </div>



                        <div class="mobile-priority">

                            <div class="mobile-priority-no p3">
                                3
                            </div>


                            <div class="mobile-user">

                                <div class="mobile-avatar">

                                    <i class="fa fa-user"></i>

                                </div>

                                <div>

                                    <div class="mobile-user-name">
                                        Joy
                                    </div>

                                    <div class="mobile-user-city">
                                        AAB • Surabaya
                                    </div>

                                </div>

                            </div>


                            <div class="mobile-priority-info">

                                <strong>
                                    Presentasi turun 40%
                                </strong>

                                <span>
                                    vs minggu lalu
                                </span>

                            </div>


                            <div class="mobile-arrow">

                                <i class="fa fa-chevron-right"></i>

                            </div>

                        </div>


                    </div>

                </section>



                <!-- INSIGHT -->

                <section class="mobile-section">


                    <div class="mobile-section-header">

                        <div class="mobile-section-title">

                            💡 Insight Cepat

                        </div>

                        <a href="#"
                           class="mobile-see-all">

                            Lihat Semua >

                        </a>

                    </div>


                    <div class="mobile-insight-grid">


                        <div class="mobile-insight green-box">

                            <div class="mobile-insight-label">
                                📈 Momentum Naik
                            </div>

                            <div class="mobile-insight-value">
                                12 Orang
                            </div>

                            <div class="mobile-insight-small">
                                ↑ 18% dari minggu lalu
                                <br><br>
                                Siap didorong lebih jauh
                            </div>

                        </div>



                        <div class="mobile-insight yellow-box">

                            <div class="mobile-insight-label">
                                👤 Perlu Perhatian
                            </div>

                            <div class="mobile-insight-value">
                                9 Orang
                            </div>

                            <div class="mobile-insight-small">
                                ↑ 3% dari minggu lalu
                                <br><br>
                                Butuh coaching segera
                            </div>

                        </div>



                        <div class="mobile-insight red-box">

                            <div class="mobile-insight-label">
                                ⚠ Risiko Resign
                            </div>

                            <div class="mobile-insight-value">
                                5 Orang
                            </div>

                            <div class="mobile-insight-small">
                                ↑ 2% dari minggu lalu
                                <br><br>
                                Lakukan tindakan cepat
                            </div>

                        </div>


                    </div>


                </section>


            </div>


            <!-- MOBILE BOTTOM NAV -->

            <nav class="mobile-bottom-nav">


                <a href="<?php echo base_url(); ?>home"
                   class="mobile-nav">

                    <i class="fa fa-home"></i>

                    Home

                </a>


                <a href="#"
                   class="mobile-nav">

                    <i class="fa fa-newspaper-o"></i>

                    Training

                </a>


                <a href="#"
                   class="mobile-nav mobile-center-ai">

                    <div class="mobile-center-circle">
                        ☺
                    </div>

                </a>


                <a href="#"
                   class="mobile-nav">

                    <i class="fa fa-qrcode"></i>

                    Scan QR

                </a>


                <a href="#"
                   class="mobile-nav active">

                    <span style="font-size:23px;">
                        ✦
                    </span>

                    Connect AI

                </a>


            </nav>

        </div>


    </div>

</div>


</body>

</html>