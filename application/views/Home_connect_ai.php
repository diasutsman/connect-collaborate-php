<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo APP_NAME; ?> | Dashboard</title>

    <?php include "includes/include_js_css.php"; ?>
    <?php include "includes/cc_figma_head.php"; ?>

    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Montserrat', Arial, sans-serif; }
        a, a:hover, a:focus { text-decoration: none; }

        .mobile-ai-layout { display: none; }
        .desktop-dashboard-layout { display: block; }

        /* ==================== DESKTOP UNIFIED FIGMA STANDARD (>=769px) ==================== */
        @media (min-width: 769px) {
            body { background: #F4F4F4 !important; }
            .main-header, .main-sidebar { display: block !important; }
            .desktop-dashboard-layout { display: none !important; }
            .mobile-ai-layout { display: block !important; }
            .content-wrapper { background: #F4F4F4 !important; min-height: 100vh !important; }
            .desktop-dashboard-content { padding: 30px 30px 45px; }
            .desktop-page-title { font-size: 26px; font-weight: 800; margin: 0 0 20px; }
            .desktop-ai-header { background: #fff; border-radius: 18px; padding: 24px 28px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; border: 1px solid #e8e8e8; }
            .desktop-ai-brand { font-size: 29px; font-weight: 800; line-height: 1.1; }
            .desktop-ai-brand span { color: #d50000; }
            .desktop-ai-subtitle { margin-top: 6px; font-size: 13px; color: #777; }
            .desktop-greeting { padding: 27px 30px; border-radius: 18px; background: linear-gradient(110deg, #fffafa, #ffffff, #fff6f6); border: 1px solid #f0dcdc; display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
            .desktop-greeting-title { font-size: 25px; font-weight: 800; margin-bottom: 8px; }
            .desktop-greeting-desc { color: #666; font-size: 14px; line-height: 1.55; }
            .desktop-greeting-desc strong { color: #cf0000; }
            .desktop-ask-ai { height: 50px; min-width: 145px; border-radius: 12px; background: #d50000; display: flex; align-items: center; justify-content: center; color: #fff !important; font-weight: 700; }
            .desktop-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 16px; margin-bottom: 20px; }
            .desktop-kpi { background: white; border: 1px solid #e3e6ea; border-radius: 16px; min-height: 145px; padding: 19px; box-shadow: 0 3px 12px rgba(0,0,0,.025); }
            .desktop-kpi-icon { width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 9px; margin-bottom: 13px; }
            .icon-red { color: #d50000; background: #fff0f0; }
            .icon-yellow { color: #ed9c00; background: #fff7e7; }
            .icon-green { color: #19a35a; background: #eaf9f1; }
            .icon-purple { color: #7051dc; background: #f1edff; }
            .desktop-kpi-title { font-size: 12px; font-weight: 700; margin-bottom: 7px; }
            .desktop-kpi-value { font-size: 30px; font-weight: 800; display: inline-block; }
            .desktop-kpi-caption { margin-top: 7px; color: #888; font-size: 10px; }
            .desktop-main-grid { display: grid; grid-template-columns: minmax(0, 1.65fr) minmax(310px, .85fr); gap: 20px; }
            .desktop-panel { background: #fff; border: 1px solid #e5e5e5; border-radius: 18px; padding: 22px; }
            .desktop-panel-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
            .desktop-panel-title { font-size: 18px; font-weight: 800; }
            .desktop-see-all { color: #d00000; font-size: 11px; font-weight: 700; }
            .desktop-priority-list { display: flex; flex-direction: column; gap: 10px; }
            .desktop-priority-item { border: 1px solid #ededed; border-radius: 14px; min-height: 88px; padding: 12px; display: grid; grid-template-columns: 35px 175px minmax(0,1fr) 35px; align-items: center; }
            .desktop-priority-no { width: 31px; height: 31px; border-radius: 50%; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; }
            .p1 { background: #d60000; }
            .p2 { background: #ffad13; }
            .p3 { background: #28aa66; }
            .desktop-user { display: flex; align-items: center; gap: 9px; }
            .desktop-user-avatar { width: 45px; height: 45px; border-radius: 50%; background: #eee; display: flex; align-items: center; justify-content: center; color: #777; }
            .desktop-user-name { font-size: 12px; font-weight: 800; }
            .desktop-user-area { font-size: 9px; color: #777; margin-top: 2px; }
            .desktop-priority-info { border-left: 1px solid #eee; padding-left: 18px; }
            .desktop-priority-info strong { display: block; font-size: 12px; margin-bottom: 4px; }
            .desktop-priority-info span { font-size: 10px; color: #777; }
            .desktop-priority-arrow { width: 32px; height: 40px; background: #fff0f0; border-radius: 9px; display: flex; align-items: center; justify-content: center; color: #d00000; }
            .desktop-insight-list { display: flex; flex-direction: column; gap: 12px; }
            .desktop-insight { border-radius: 13px; padding: 15px; }
            .desktop-insight.green-box { background: #effbf4; }
            .desktop-insight.yellow-box { background: #fff8e9; }
            .desktop-insight.red-box { background: #fff0f0; }
            .desktop-insight-label { font-size: 11px; font-weight: 700; }
            .desktop-insight-value { font-size: 24px; font-weight: 800; margin-top: 3px; }
            .desktop-insight-desc { color: #777; font-size: 10px; margin-top: 6px; }
        }
        @media (min-width: 769px) and (max-width: 1100px) {
            .desktop-dashboard-content { padding: 22px 20px 35px; }
            .desktop-main-grid { grid-template-columns: 1fr; }
            .desktop-kpi-grid { grid-template-columns: repeat(2,1fr); }
        }

        .ai-priority-link,
        .ai-all-priority-link {
            color: inherit;
            display: block;
            text-decoration: none;
        }

        /* ==================== MOBILE FIGMA 1:1 (CATALYST-adept man / man-1) ==================== */
        @media (max-width: 768px) {
            html, body {
                height: auto !important;
                min-height: 100vh !important;
                background: #FFFFFF !important;
                padding: 0 !important;
                overflow-x: hidden !important;
                overflow-y: auto !important;
            }
            .main-header, .main-sidebar, .main-footer .icon-grid2, .floating-wrapper, .desktop-dashboard-layout {
                display: none !important;
            }
            /* Keep .main-footer itself renderable so #scanner-modal, #qrResultModal, #warningLocation work for scanQR() */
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
            .wrapper, .content-wrapper {
                height: auto !important;
                min-height: 100vh !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #FFFFFF !important;
                overflow: visible !important;
            }
        }
            .mobile-ai-layout {
                display: block !important;
                width: 100%;
                max-width: 100%;
                margin: 0 auto;
                min-height: 100vh;
                background: linear-gradient(180deg, #FFFFFF 0px, #FFFFFF 411px, #F2F2F2 411px, #F2F2F2 100%);
                padding-bottom: 104px;
                position: relative;
                overflow-x: hidden;
            }

            /* Subtle top-right utility drawer button (preserves Scan QR, Notif, Profile, Redeem, Training, Logout on mobile) */
            .cc-home-util-btn {
                position: absolute;
                top: 14px;
                right: 14px;
                z-index: 8;
                width: 32px;
                height: 32px;
                border-radius: 50%;
                border: 1px solid rgba(255, 255, 255, 0.45);
                background: rgba(15, 23, 42, 0.34);
                color: #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                padding: 0;
            }
            .cc-home-util-dot {
                position: absolute;
                top: -2px;
                right: -2px;
                min-width: 14px;
                height: 14px;
                padding: 0 3px;
                border-radius: 99px;
                background: #E22528;
                color: #FFFFFF;
                font-size: 8px;
                font-weight: 700;
                line-height: 14px;
                text-align: center;
            }

            /* Hero Sunset Mountain + Adept Character (Exact 108:1016 & 108:1315 framing) */
            .cc-home-hero {
                position: relative;
                width: 100%;
                height: 304px;
                background: #141926 url('<?php echo base_url("dist/img/figma/home_mountain_sunset.png"); ?>') center top / cover no-repeat;
                overflow: hidden;
            }
            .cc-home-hero::after {
                content: '';
                position: absolute;
                left: 0;
                right: 0;
                bottom: 0;
                height: 78px;
                background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.68) 68%, #FFFFFF 100%);
                pointer-events: none;
                z-index: 1;
            }
            .cc-home-avatar {
                position: absolute;
                object-fit: contain;
                z-index: 2;
                pointer-events: none;
                user-select: none;
            }
            .cc-home-avatar.is-mascot {
                left: -4px;
                bottom: 18px;
                width: 192px;
                height: auto;
                object-fit: contain;
                object-position: bottom left;
                filter: drop-shadow(0 6px 14px rgba(15, 23, 42, 0.24));
            }
            .cc-home-hero-right {
                position: relative;
                z-index: 4;
                padding: 72px 16px 0 0;
                display: flex;
                flex-direction: column;
                align-items: flex-end;
            }
            .cc-home-brand-wrap {
                width: 100%;
                text-align: left;
                padding-left: min(189px, 46%);
                margin-bottom: 10px;
            }
            .cc-home-brand-row {
                display: inline-flex;
                align-items: center;
                justify-content: flex-start;
                gap: 4px;
                font-size: 20px;
                font-weight: 700;
                color: #FFFFFF;
                line-height: 19px;
                text-shadow: none;
            }
            .cc-home-brand-row em {
                font-style: italic;
                font-weight: 800;
            }
            .cc-home-sparkle-img {
                width: 24px;
                height: 24px;
                object-fit: contain;
                margin-left: 2px;
                transform: translateY(-2px);
            }
            .cc-home-brand-sub {
                font-size: 10px;
                font-weight: 400;
                line-height: 19px;
                color: #FFFFFF;
                margin-top: 2px;
                text-shadow: none;
            }
            .cc-home-greet-card {
                width: 243px;
                max-width: calc(100% - 140px);
                min-height: 68px;
                background: rgba(255, 255, 255, 0.90);
                border-radius: 8px;
                padding: 8px 10px 9px;
                box-shadow: none;
                margin-bottom: 9px;
            }
            .cc-home-greet-head {
                display: flex;
                align-items: center;
                gap: 6px;
                margin-bottom: 3px;
            }
            .cc-home-robot-img {
                width: 29px;
                height: 26px;
                object-fit: contain;
                flex-shrink: 0;
            }
            .cc-home-greet-title {
                font-size: 15px;
                font-weight: 700;
                color: #000000;
                line-height: 19px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .cc-home-greet-desc {
                font-size: 8px;
                font-weight: 400;
                line-height: 10px;
                color: #000000;
                padding-left: 35px;
            }
            .cc-home-greet-desc strong {
                color: #C3080B;
                font-weight: 900;
            }
            .cc-home-ask-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                min-width: 101px;
                height: 29px;
                padding: 0 13px;
                border-radius: 8px;
                background: linear-gradient(184.71deg, #FF4043 7.99%, #BD0306 68.64%);
                color: #FFFFFF !important;
                font-size: 12px;
                font-weight: 600;
                box-shadow: none;
            }

            /* Floating 8-icon Menu Card */
            .cc-home-menu-card {
                position: relative;
                z-index: 5;
                margin: -18px 16px 14px;
                background: #FFFFFF;
                border-radius: 15px;
                padding: 14px 10px 12px;
                box-shadow: var(--cc-shadow-soft);
            }
            .cc-home-menu-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                row-gap: 12px;
                column-gap: 6px;
            }
            .cc-home-menu-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                color: #000000 !important;
            }
            .cc-home-menu-circle {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: var(--cc-grad-pill);
                display: flex;
                align-items: center;
                justify-content: center;
                color: #FFFFFF;
                margin-bottom: 5px;
                box-shadow: none;
            }
            .cc-home-menu-item.is-primary .cc-home-menu-circle {
                background: var(--cc-grad-pill);
                box-shadow: none;
            }
            .cc-home-menu-label {
                font-size: 10px;
                font-weight: 600;
                line-height: 1.1;
                color: #000000;
                max-width: 80px;
            }
            .cc-home-menu-item.is-coming-soon {
                position: relative;
                cursor: pointer;
            }
            .cc-home-menu-item.is-coming-soon .cc-home-menu-circle {
                background: #C4C4C4;
                opacity: 0.85;
            }
            .cc-home-menu-item.is-coming-soon .cc-home-menu-label {
                color: #6B7280;
            }
            .cc-home-soon-badge {
                position: absolute;
                top: -4px;
                right: 6px;
                z-index: 2;
                background: #FFF1F2;
                color: #D11619;
                border: 1px solid #FECDD3;
                border-radius: 999px;
                font-size: 7.5px;
                font-weight: 700;
                line-height: 1;
                padding: 2px 5px;
                letter-spacing: 0.02em;
                pointer-events: none;
            }
            .cc-home-toast {
                position: fixed;
                left: 50%;
                bottom: 104px;
                transform: translateX(-50%) translateY(14px);
                background: #1A1A1A;
                color: #FFFFFF;
                padding: 11px 16px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 600;
                line-height: 1.4;
                width: min(350px, calc(100vw - 32px));
                max-width: calc(100vw - 32px);
                text-align: center;
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.22);
                opacity: 0;
                pointer-events: none;
                transition: opacity 180ms ease, transform 180ms ease;
                z-index: 1050;
            }
            .cc-home-toast.is-visible {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
                pointer-events: auto;
                cursor: pointer;
            }
            .cc-home-toast.is-success {
                background: #14532D;
                border: 1px solid rgba(134, 239, 172, 0.35);
                color: #FFFFFF;
            }

            /* My Performance Red Mountain Banner */
            .cc-home-perf-card {
                position: relative;
                margin: 0 16px 12px;
                border-radius: 14px;
                overflow: hidden;
                background-color: #7A0406;
                background-image: url('<?php echo base_url("dist/img/figma/home_perf_red_mountain.png"); ?>');
                background-position: center 55%;
                background-size: 115% 162%;
                background-repeat: no-repeat;
                padding: 15px 16px 15px;
                color: #FFFFFF;
                box-shadow: none;
            }
            .cc-home-perf-card::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(88.69deg, rgba(143, 6, 6, 0.18) 0.34%, rgba(194, 0, 0, 0.24) 101.33%);
                mix-blend-mode: multiply;
                pointer-events: none;
            }
            .cc-home-perf-inner {
                position: relative;
                z-index: 2;
            }
            .cc-home-perf-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 12px;
            }
            .cc-home-perf-title-row {
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .cc-home-perf-title {
                font-size: 15px;
                font-weight: 700;
                line-height: 1.1;
                color: #FFFFFF;
            }
            .cc-home-perf-sub {
                font-size: 8px;
                font-weight: 400;
                color: #FFFFFF;
                margin-top: 2px;
            }
            .cc-home-perf-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 5px;
                min-width: 107px;
                height: 23px;
                padding: 0 9px;
                border-radius: 11px;
                border: 1px solid #FFFFFF;
                background: transparent;
                color: #FFFFFF !important;
                font-size: 8px;
                font-weight: 500;
                white-space: nowrap;
            }
            .cc-home-perf-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 6px;
            }
            .cc-home-perf-col-head {
                display: flex;
                align-items: center;
                gap: 4px;
                font-size: 8px;
                font-weight: 500;
                color: #FFFFFF;
                margin-bottom: 4px;
                white-space: nowrap;
            }
            .cc-home-perf-val-row {
                display: flex;
                align-items: center;
                gap: 4px;
            }
            .cc-home-perf-val {
                font-size: 20px;
                font-weight: 700;
                line-height: 1;
                color: #FFFFFF;
            }
            .cc-home-delta-pill {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 32px;
                height: 13px;
                padding: 0 5px;
                border-radius: 12px;
                background: #A5FFBA;
                color: #008905;
                font-size: 8px;
                font-weight: 700;
                line-height: 1;
            }
            .cc-home-delta-pill.is-neg {
                background: #FFD6D6;
                color: #BD0306;
            }

            /* Section Cards (Prioritas Hari Ini & Insight Cepat — NO outer shadow per Figma) */
            .cc-home-section-card {
                margin: 0 16px 12px;
                background: #FFFFFF;
                border-radius: 15px;
                padding: 14px 12px 13px;
                box-shadow: none;
            }
            .cc-home-sec-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
            }
            .cc-home-sec-title-wrap {
                display: flex;
                align-items: center;
                gap: 7px;
            }
            .cc-home-sec-title {
                font-size: 15px;
                font-weight: 700;
                color: #000000;
                line-height: 1.15;
            }
            .cc-home-count-circle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 23px;
                height: 23px;
                padding: 0 5px;
                border-radius: 50%;
                background: #FFC1C1;
                color: #000000;
                font-size: 15px;
                font-weight: 700;
                line-height: 1;
            }
            .cc-home-sec-sub {
                font-size: 8px;
                font-weight: 400;
                color: #000000;
                margin: 5px 0 10px 2px;
            }
            .cc-home-see-all-pill {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 4px;
                min-width: 80px;
                height: 23px;
                padding: 0 9px;
                border-radius: 11px;
                border: 1px solid #D20000;
                background: #FFFFFF;
                color: #D20000 !important;
                font-size: 8px;
                font-weight: 500;
                white-space: nowrap;
            }

            /* Priority Rows */
            .cc-home-prio-list {
                display: flex;
                flex-direction: column;
                gap: 7px;
            }
            .cc-home-prio-row {
                display: flex;
                align-items: center;
                gap: 9px;
                min-height: 38px;
                padding: 7px 10px;
                border: 1px solid #C7C7C7;
                border-radius: 14px;
                background: #FFFFFF;
            }
            .cc-home-prio-row.is-done {
                background: #FAFAFA;
                opacity: 0.72;
            }
            .cc-home-prio-num {
                width: 17px;
                height: 17px;
                border-radius: 50%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                color: #FFFFFF;
                font-size: 12px;
                font-weight: 700;
                flex-shrink: 0;
            }
            .cc-home-prio-num.n1 { background: #E30000; }
            .cc-home-prio-num.n2 { background: #FCB605; }
            .cc-home-prio-num.n3 { background: #009607; }
            .cc-home-prio-num.n4 { background: #008EE6; }
            .cc-home-prio-link {
                flex: 1;
                min-width: 0;
                display: block;
                color: #000000 !important;
            }
            .cc-home-prio-title {
                font-size: 10px;
                font-weight: 700;
                color: #000000;
                line-height: 1.25;
                margin-bottom: 2px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .cc-home-prio-desc {
                font-size: 7px;
                font-weight: 400;
                color: #000000;
                line-height: 1.25;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .cc-home-prio-check {
                width: 19px;
                height: 19px;
                border-radius: 50%;
                border: 1px solid #959595;
                background: #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                padding: 0;
                flex-shrink: 0;
            }
            .cc-home-prio-row.is-done .cc-home-prio-check {
                background: #0D914B;
                border-color: #0D914B;
                color: #FFFFFF;
            }

            /* Daily 4 (Synced live from GrowthHub core habits) */
            .cc-home-daily4-card {
                padding: 15px 14px 16px;
            }
            .cc-d4-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
                margin-bottom: 12px;
            }
            .cc-d4-head-left {
                display: flex;
                align-items: center;
                gap: 8px;
                min-width: 0;
                flex-wrap: nowrap;
            }
            .cc-d4-title {
                font-size: 19px;
                font-weight: 800;
                font-style: italic;
                color: #8B0000;
                line-height: 1.05;
                white-space: nowrap;
            }
            .cc-d4-sep {
                width: 1.5px;
                height: 17px;
                background: #D1D5DB;
                flex-shrink: 0;
            }
            .cc-d4-sub {
                font-size: 10.5px;
                font-weight: 500;
                font-style: italic;
                color: #374151;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .cc-d4-badge {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 4px 10px;
                border-radius: 99px;
                background: #F3F4F6;
                color: #4B5563;
                font-size: 11.5px;
                font-weight: 800;
                line-height: 1;
                flex-shrink: 0;
                transition: background-color 0.16s ease, color 0.16s ease;
            }
            .cc-d4-badge.has-done {
                background: #EAF6EC;
                color: #2E7D32;
            }
            .cc-d4-list {
                display: flex;
                flex-direction: column;
                gap: 9px;
            }
            .cc-d4-row {
                display: flex;
                align-items: center;
                gap: 11px;
                padding: 10px 12px;
                border-radius: 14px;
                background: #FFFFFF;
                border: 1px solid #EEF1F5;
                box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
            }
            .cc-d4-icon {
                width: 40px;
                height: 40px;
                border-radius: 10px;
                background: #FFF1F2;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            .cc-d4-body {
                flex: 1;
                min-width: 0;
            }
            .cc-d4-item-title {
                font-size: 13px;
                font-weight: 800;
                color: #111827;
                line-height: 1.25;
            }
            .cc-d4-item-sub {
                font-size: 10.5px;
                font-weight: 400;
                color: #555555;
                line-height: 1.3;
                margin-top: 2px;
            }
            .cc-d4-auto-tag {
                display: inline-flex;
                align-items: center;
                margin-top: 4px;
                padding: 1px 7px;
                border-radius: 99px;
                font-size: 9.5px;
                font-weight: 700;
                background: #FFF1F2;
                color: #BD0306;
            }
            .cc-d4-auto-tag.done {
                background: #EAF6EC;
                color: #2E7D32;
            }
            .cc-d4-check.is-auto-go {
                border-color: #D50200;
                background: #FFF1F2;
                color: #D50200;
                text-decoration: none;
            }
            .cc-d4-check.is-auto-go:hover {
                background: #D50200;
                color: #FFFFFF;
            }
            .cc-d4-check.is-auto-done {
                cursor: pointer;
            }
            .cc-d4-check {
                width: 26px;
                height: 26px;
                border-radius: 50%;
                border: 2px solid #CBD5E1;
                background: #FFFFFF;
                color: #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                cursor: pointer;
                padding: 0;
                transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.14s ease;
            }
            .cc-d4-check:active { transform: scale(0.92); }
            .cc-d4-check.done {
                background: #34A853;
                border-color: #34A853;
            }
            .cc-home-insight-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 8px;
                margin-top: 12px;
            }
            .cc-home-insight-card {
                border-radius: 10px;
                padding: 9px 9px 10px;
                min-height: 97px;
                display: flex;
                flex-direction: column;
                box-shadow: var(--cc-shadow-soft);
                overflow: hidden;
                min-width: 0;
            }
            .cc-home-insight-card.tone-cream { background: #FDF7E8; }
            .cc-home-insight-card.tone-pink { background: #FEE9EE; }
            .cc-home-insight-card.tone-green { background: #EBF6EB; }
            .cc-home-insight-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 5px;
            }
            .cc-home-insight-label {
                font-size: 10px;
                font-weight: 700;
                line-height: 1.25;
                color: #000000;
                margin-bottom: 3px;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                word-break: break-word;
            }
            .cc-home-insight-val {
                font-size: 20px;
                font-weight: 700;
                color: #000000;
                line-height: 1.1;
                margin-bottom: 5px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .cc-home-insight-val.is-compact {
                font-size: 18px;
            }
            .cc-home-insight-desc {
                font-size: 7px;
                font-weight: 400;
                color: #000000;
                line-height: 1.3;
            }

            /* Utility Drawer Sheet */
            .cc-util-list {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
                margin-top: 14px;
            }
            .cc-util-item {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px;
                border-radius: 14px;
                background: #F7F7F7;
                color: #000000 !important;
                font-size: 12px;
                font-weight: 600;
                border: 0;
                text-align: left;
                cursor: pointer;
                width: 100%;
            }
            .cc-util-item.is-danger {
                background: #FFECEC;
                color: #BD0306 !important;
            }
            .cc-util-badge {
                margin-left: auto;
                min-width: 18px;
                height: 18px;
                padding: 0 5px;
                border-radius: 99px;
                background: #BD0306;
                color: #FFFFFF;
                font-size: 10px;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

        /* ==================== AI CHAT & LIST MODALS (PRESERVED) ==================== */
        .ai-modal-backdrop { display:none; position:fixed; inset:0; z-index:20000; padding:18px; align-items:center; justify-content:center; background:rgba(18,24,38,.58); backdrop-filter:blur(3px); -webkit-backdrop-filter:blur(3px); }
        .ai-modal-backdrop.open { display:flex; }
        .ai-modal { width:min(620px,100%); height:min(720px,88vh); max-height:88vh; background:#f5f6f8; border-radius:24px; overflow:hidden; display:flex; flex-direction:column; border:1px solid rgba(255,255,255,.7); box-shadow:0 30px 80px rgba(15,23,42,.28); }
        .ai-modal-head { min-height:78px; padding:14px 17px; background:#fff; border-bottom:1px solid #eceef2; display:flex; align-items:center; justify-content:space-between; gap:12px; }
        .ai-chat-brand { display:flex; align-items:center; min-width:0; gap:11px; }
        .ai-chat-avatar { width:46px; height:46px; flex:0 0 46px; border-radius:15px; overflow:hidden; background:#fff0f0; border:1px solid #f4dddd; display:flex; align-items:center; justify-content:center; }
        .ai-chat-avatar img { width:100%; height:100%; object-fit:cover; }
        .ai-chat-name { font-size:15px; line-height:1.2; font-weight:800; color:#18181b; }
        .ai-chat-status { margin-top:4px; display:flex; align-items:center; gap:6px; color:#6b7280; font-size:10px; font-weight:600; }
        .ai-chat-status-dot { width:7px; height:7px; border-radius:50%; background:#22a564; box-shadow:0 0 0 3px #e9f8f0; }
        .ai-modal-close { width:38px; height:38px; border:0; border-radius:12px; background:#f3f4f6; color:#4b5563; font-size:20px; line-height:1; cursor:pointer; }
        .ai-chat-context { padding:10px 16px; display:flex; gap:8px; align-items:flex-start; background:#fff; border-bottom:1px solid #eceef2; color:#6b7280; font-size:10px; line-height:1.45; }
        .ai-chat-context i { color:#d50000; margin-top:2px; }
        .ai-chat-body { flex:1 1 auto; min-height:0; overflow-y:auto; padding:20px 18px 14px; scroll-behavior:smooth; }
        .ai-message-row { display:flex; align-items:flex-end; gap:8px; margin:0 0 14px; }
        .ai-message-row.me { justify-content:flex-end; }
        .ai-message-mini-avatar { width:28px; height:28px; flex:0 0 28px; border-radius:9px; background:#fff; border:1px solid #e8e8e8; display:flex; align-items:center; justify-content:center; overflow:hidden; }
        .ai-message-mini-avatar img { width:100%; height:100%; object-fit:cover; }
        .ai-msg { width:auto; max-width:78%; margin:0; padding:11px 14px; border-radius:18px; font-size:12px; line-height:1.55; white-space:pre-wrap; overflow-wrap:anywhere; }
        .ai-msg.bot { color:#31343a; background:#fff; border:1px solid #e8e9ed; border-bottom-left-radius:6px; }
        .ai-msg.me { color:#fff; background:linear-gradient(135deg,#d50000,#aa0000); border-bottom-right-radius:6px; }
        .ai-msg-meta { margin-top:4px; color:#9ca3af; font-size:8px; line-height:1; }
        .ai-message-row.me .ai-msg-meta { text-align:right; }
        .ai-chat-suggestions { padding:0 18px 12px; display:flex; gap:7px; overflow-x:auto; scrollbar-width:none; }
        .ai-chat-suggestions::-webkit-scrollbar { display:none; }
        .ai-suggestion-chip { flex:0 0 auto; min-height:34px; padding:8px 11px; border-radius:18px; border:1px solid #e1e3e8; background:#fff; color:#555c68; font:600 9px Montserrat,Arial,sans-serif; cursor:pointer; white-space:nowrap; }
        .ai-chat-form-wrap { background:#fff; border-top:1px solid #e7e9ed; padding:12px 14px 14px; }
        .ai-chat-form { display:flex; align-items:flex-end; gap:9px; padding:5px 5px 5px 14px; border:1px solid #dfe2e7; border-radius:18px; background:#fff; }
        .ai-chat-form textarea { flex:1; width:100%; min-width:0; min-height:42px; max-height:110px; resize:none; border:0; outline:0; background:transparent; padding:10px 0 8px; color:#222; font:500 12px Montserrat,Arial,sans-serif; line-height:1.45; }
        .ai-chat-send { width:44px; height:44px; flex:0 0 44px; border:0; border-radius:14px; background:#d50000; color:#fff; display:flex; align-items:center; justify-content:center; font-size:15px; cursor:pointer; }
        .ai-chat-hint { margin-top:7px; padding:0 3px; display:flex; align-items:center; justify-content:space-between; color:#a1a1aa; font-size:8px; }
        .ai-typing { min-width:62px; display:flex; align-items:center; gap:4px; padding-top:14px; padding-bottom:14px; }
        .ai-typing-dot { width:6px; height:6px; border-radius:50%; background:#9ca3af; animation:aiTyping 1.1s infinite ease-in-out; }
        .ai-typing-dot:nth-child(2){ animation-delay:.15s; }
        .ai-typing-dot:nth-child(3){ animation-delay:.30s; }
        @keyframes aiTyping { 0%,60%,100%{transform:translateY(0);opacity:.45} 30%{transform:translateY(-4px);opacity:1} }
        .ai-msg-formatted { white-space:normal; line-height:1.68; }
        .ai-msg-formatted strong { font-weight:800; color:#1f2937; }
        .ai-msg-formatted .ai-md-line { display:block; margin:0 0 7px; }
        .ai-msg-formatted .ai-md-bullet { display:flex; align-items:flex-start; gap:7px; margin:4px 0; }
        .ai-msg-formatted .ai-md-dot { color:#d50000; font-weight:900; flex:0 0 auto; }
        .ai-list-modal-backdrop { display:none; position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:20010; padding:18px; align-items:center; justify-content:center; }
        .ai-list-modal-backdrop.open { display:flex; }
        .ai-list-modal { width:min(860px,100%); max-height:86vh; background:#fff; border-radius:18px; display:flex; flex-direction:column; overflow:hidden; box-shadow:0 20px 60px rgba(0,0,0,.2); }
        .ai-list-modal-head { padding:17px 20px; border-bottom:1px solid #eee; display:flex; align-items:center; justify-content:space-between; gap:12px; }
        .ai-list-modal-title { font-weight:800; font-size:18px; }
        .ai-list-modal-subtitle { font-size:11px; color:#777; margin-top:3px; }
        .ai-list-modal-close { border:0; background:#f4f4f4; border-radius:9px; width:36px; height:36px; font-size:20px; flex:0 0 auto; cursor:pointer; }
        .ai-list-modal-body { padding:16px; overflow:auto; background:#fafbfc; }
        .ai-all-list { display:flex; flex-direction:column; gap:10px; }
        .ai-all-item { background:#fff; border:1px solid #e8e8e8; border-radius:14px; padding:14px; display:grid; grid-template-columns:38px minmax(0,1fr); gap:12px; align-items:flex-start; }
        .ai-all-rank { width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:800; background:#fff0f0; color:#d00000; }
        .ai-all-title { font-size:13px; font-weight:800; margin-bottom:4px; }
        .ai-all-meta { font-size:10px; color:#777; margin-bottom:5px; }
        .ai-all-detail { font-size:11px; line-height:1.55; color:#555; }
        .ai-all-action { font-size:11px; line-height:1.5; color:#222; margin-top:7px; padding-top:7px; border-top:1px dashed #eee; }
        .ai-action-destination { display:inline-flex; align-items:center; gap:5px; margin-top:8px; color:#c90000; font-size:9px; font-weight:800; }
        .ai-empty-state { padding:24px 16px; text-align:center; color:#777; background:#fff; border:1px dashed #ddd; border-radius:14px; }
        .ai-priority-count { display:inline-flex; align-items:center; justify-content:center; min-width:24px; height:24px; padding:0 7px; margin-left:5px; border-radius:12px; background:#fff0f0; color:#d00000; font-size:11px; font-weight:800; vertical-align:middle; }
        @media (max-width: 768px) {
            .ai-modal-backdrop { padding:10px; align-items:flex-end; }
            .ai-modal { width:100%; height:min(690px,88vh); border-radius:22px 22px 16px 16px; }
            .ai-list-modal-backdrop { padding:10px; }
            .ai-list-modal { max-height:90vh; border-radius:16px; }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
<?php
$userName = $this->session->userdata("name");
if (!$userName && isset($users) && !empty($users->employee_name)) {
    $userName = $users->employee_name;
}
if (!$userName) {
    $userName = "Advisor";
}
$heroAvatarImg = base_url('dist/img/figma/home_connect_ai_mascot.png');
$heroAvatarCls = 'is-mascot';
$notifCount = 0;
$daily4Habits = array();
$daily4DoneCount = 0;
if (!function_exists('cc_icon_people_svg')) {
    include_once APPPATH . 'helpers/cc_ui_icons_helper.php';
}
try {
    $CI_home =& get_instance();
    $CI_home->load->model('Notif_model');
    $notifCount = (int) $CI_home->Notif_model->get_count_notifs($this->session->userdata("userID"), "0", "");
    $CI_home->load->model('Growthhub_model', 'gh_home');
    $ghHabits = $CI_home->gh_home->get_habits((int) $this->session->userdata("userID"));
    if (is_array($ghHabits) && !empty($ghHabits['core']) && is_array($ghHabits['core'])) {
        $daily4Habits = array_slice($ghHabits['core'], 0, 4);
        foreach ($daily4Habits as $dh) {
            if ((int) ($dh['completed_today'] ?? 0) === 1) {
                $daily4DoneCount++;
            }
        }
    }
} catch (Throwable $e) {
    $notifCount = 0;
}
$daily4Total = count($daily4Habits);
?>

<div class="wrapper">
    <?php include "includes/header_home.php"; ?>
    <?php include "includes/hidden.php"; ?>
    <?php include "includes/navigation.php"; ?>

    <div class="content-wrapper">
        <!-- ==================== DESKTOP LAYOUT (UNCHANGED) ==================== -->
        <div class="desktop-dashboard-layout">
            <div class="desktop-dashboard-content">
                <h1 class="desktop-page-title">Dashboard</h1>
                <div class="desktop-ai-header">
                    <div>
                        <div class="desktop-ai-brand">Connect <span>AI ✦</span></div>
                        <div class="desktop-ai-subtitle">Your AI Copilot for Smarter Actions</div>
                    </div>
                    <div class="desktop-ai-bot">
                        <img src="<?php echo base_url(); ?>dist/img/icon_connect.jpg" height="80px" alt="Connect AI" />
                    </div>
                </div>

                <div class="desktop-greeting">
                    <div>
                        <div class="desktop-greeting-title">Hi, <?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?>! 👋</div>
                        <div class="desktop-greeting-desc">
                            Saya sudah menganalisis pipeline dan aktivitas Anda.<br>
                            Fokus hari ini ada <strong><span id="aiPriorityGreetingDesktop">prioritas sedang dianalisis</span></strong> yang berdampak paling besar.
                        </div>
                    </div>
                    <a href="#" class="desktop-ask-ai js-open-ai">✦ &nbsp; Tanya AI</a>
                </div>

                <div class="desktop-kpi-grid">
                    <div class="desktop-kpi">
                        <div class="desktop-kpi-icon icon-red"><i class="fa fa-users"></i></div>
                        <div class="desktop-kpi-title">Data Aktif</div>
                        <span class="desktop-kpi-value" id="aiTeamActiveDesktop">-</span>
                        <div class="desktop-kpi-caption">assigned ke advisor ini</div>
                    </div>
                    <div class="desktop-kpi">
                        <div class="desktop-kpi-icon icon-yellow"><i class="fa fa-bar-chart"></i></div>
                        <div class="desktop-kpi-title">Pipeline</div>
                        <span class="desktop-kpi-value" id="aiPipelineDesktop">-</span>
                        <div class="desktop-kpi-caption">prospect aktif</div>
                    </div>
                    <div class="desktop-kpi">
                        <div class="desktop-kpi-icon icon-green"><i class="fa fa-bullseye"></i></div>
                        <div class="desktop-kpi-title">Closing</div>
                        <span class="desktop-kpi-value" id="aiClosingDesktop">-</span>
                        <div class="desktop-kpi-caption">nasabah / client / polis</div>
                    </div>
                    <div class="desktop-kpi">
                        <div class="desktop-kpi-icon icon-purple"><i class="fa fa-heartbeat"></i></div>
                        <div class="desktop-kpi-title">Conversion</div>
                        <span class="desktop-kpi-value" id="aiHealthDesktop">-</span>
                        <div class="desktop-kpi-caption">closing ÷ (pipeline + closing)</div>
                    </div>
                </div>

                <div class="desktop-main-grid" style="grid-template-columns: 1fr;">
                    <!-- Hidden per stakeholder request (Prioritas Hari Ini + 4 items hidden temporarily) -->
                    <section class="desktop-panel" id="desktopPriorityPanel" style="display:none !important;">
                        <div class="desktop-panel-header">
                            <div class="desktop-panel-title">✦ Prioritas Hari Ini <span class="ai-priority-count" id="aiPriorityCountDesktop">...</span></div>
                            <a href="#" class="desktop-see-all js-see-all-priority">Lihat Semua <i class="fa fa-chevron-right"></i></a>
                        </div>
                        <div class="desktop-priority-list" id="aiPriorityDesktop"></div>
                    </section>
                    <section class="desktop-panel">
                        <div class="desktop-panel-header">
                            <div class="desktop-panel-title">Insight Cepat</div>
                            <a href="#" class="desktop-see-all js-see-all-insight">Lihat Semua</a>
                        </div>
                        <div class="desktop-insight-list" id="aiInsightDesktop"></div>
                    </section>
                </div>
            </div>
        </div>

        <!-- ==================== MOBILE FIGMA LAYOUT (CATALYST-adept man / man-1) ==================== -->
        <div class="mobile-ai-layout">
            <header class="cc-home-hero">
                <button type="button" class="cc-home-util-btn" id="btnOpenMobileUtil" aria-label="Menu Akun & Utilitas">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                    <?php if ($notifCount > 0): ?>
                        <span class="cc-home-util-dot"><?php echo $notifCount > 9 ? '9+' : $notifCount; ?></span>
                    <?php endif; ?>
                </button>

                <img class="cc-home-avatar <?php echo $heroAvatarCls; ?>" src="<?php echo $heroAvatarImg; ?>" alt="Connect AI Mascot">

                <div class="cc-home-hero-right">
                    <div class="cc-home-brand-wrap">
                        <div class="cc-home-brand-row">
                            <span>Connect</span>
                            <em>AI</em>
                            <svg class="cc-home-sparkle-img" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                <defs>
                                    <linearGradient id="ccSparkGrad" x1="100%" y1="0%" x2="0%" y2="100%">
                                        <stop offset="0%" stop-color="#E22528"/>
                                        <stop offset="97.69%" stop-color="#BD0306"/>
                                    </linearGradient>
                                </defs>
                                <path d="M16.5 1.5L19.1 9.4L27 12L19.1 14.6L16.5 22.5L13.9 14.6L6 12L13.9 9.4L16.5 1.5Z" fill="url(#ccSparkGrad)"/>
                                <path d="M5.5 15.5L6.8 19.4L10.7 20.7L6.8 22L5.5 25.9L4.2 22L0.3 20.7L4.2 19.4L5.5 15.5Z" fill="url(#ccSparkGrad)"/>
                            </svg>
                        </div>
                        <div class="cc-home-brand-sub">Your AI copilot for Smarter Actions</div>
                    </div>

                    <div class="cc-home-greet-card">
                        <div class="cc-home-greet-head">
                            <img class="cc-home-robot-img" src="<?php echo base_url('dist/img/figma/home_robot_icon.png'); ?>" alt="AI">
                            <div class="cc-home-greet-title">Hi, <?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?>!</div>
                        </div>
                        <div class="cc-home-greet-desc">
                            Saya sudah menganalisis aktivitas Anda. Fokus hari ini ada <strong id="aiPriorityGreetingMobile">prioritas sedang dianalisis</strong> yang berdampak paling besar.
                        </div>
                    </div>

                    <a href="#open-ai" class="cc-home-ask-btn js-open-ai">
                        <svg width="15" height="13" viewBox="0 0 18 15" fill="none" aria-hidden="true">
                            <path d="M11.5 0L12.9 4.1L17 5.5L12.9 6.9L11.5 11L10.1 6.9L6 5.5L10.1 4.1L11.5 0Z" fill="#FFFFFF"/>
                            <path d="M3.5 7L4.3 9.3L6.6 10.1L4.3 10.9L3.5 13.2L2.7 10.9L0.4 10.1L2.7 9.3L3.5 7Z" fill="#FFFFFF"/>
                        </svg>
                        <span>Tanya AI</span>
                    </a>
                </div>
            </header>

            <!-- Floating 8-Icon Quick Menu Card -->
            <section class="cc-home-menu-card" aria-label="Menu Cepat">
                <div class="cc-home-menu-grid">
                    <!-- Baris Atas (kiri ke kanan): Project 100, Financial Check, Policy Review, Work Life Assessment -->
                    <a id="mobile-mn-connections" class="cc-home-menu-item" href="<?php echo base_url('productivity?tab=p10000&hide=1'); ?>">
                        <span class="cc-home-menu-circle">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <circle cx="9" cy="8" r="3.2"/>
                                <path d="M3.5 18.2c0-2.6 2.5-4.4 5.5-4.4s5.5 1.8 5.5 4.4V20h-11v-1.8z"/>
                                <circle cx="16.5" cy="9.2" r="2.5"/>
                                <path d="M15.4 13.9c2.4.4 4.6 1.8 4.6 4.3V20h-4v-1.8c0-1.7-.7-3.2-1.8-4.2.4-.1.8-.1 1.2-.1z"/>
                            </svg>
                        </span>
                        <span class="cc-home-menu-label">Project 100</span>
                    </a>

                    <a id="mobile-mn-finansial" class="cc-home-menu-item" href="<?php echo base_url('checkfin'); ?>">
                        <span class="cc-home-menu-circle">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7.5 10.5a3 3 0 1 1 3-3v9a3 3 0 1 1-3-3h9a3 3 0 1 1-3 3v-9a3 3 0 1 1 3 3h-9z"/>
                            </svg>
                        </span>
                        <span class="cc-home-menu-label">Financial<br>Check</span>
                    </a>

                    <a id="mobile-mn-review" class="cc-home-menu-item" href="<?php echo base_url('polis'); ?>">
                        <span class="cc-home-menu-circle">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <path d="M14 2v6h6M9 14l2 2 4-4"/>
                            </svg>
                        </span>
                        <span class="cc-home-menu-label">Policy<br>Review</span>
                    </a>

                    <a id="mobile-mn-assessment" class="cc-home-menu-item" href="<?php echo base_url('Assessment'); ?>">
                        <span class="cc-home-menu-circle">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="5" y="3" width="14" height="18" rx="2"/>
                                <path d="M9 8h6M9 12h6M9 16h4"/>
                            </svg>
                        </span>
                        <span class="cc-home-menu-label">Work Life<br>Assessment</span>
                    </a>

                    <!-- Baris Bawah (kiri ke kanan): GrowthHub, TRY ME, COMA, ON FIRE -->
                    <a id="mobile-mn-growthhub" class="cc-home-menu-item is-primary" href="<?php echo base_url('growthhub'); ?>">
                        <span class="cc-home-menu-circle">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <rect x="3" y="13" width="4.5" height="8" rx="1.2"/>
                                <rect x="9.75" y="8" width="4.5" height="13" rx="1.2"/>
                                <rect x="16.5" y="3" width="4.5" height="18" rx="1.2"/>
                            </svg>
                        </span>
                        <span class="cc-home-menu-label">GrowthHub</span>
                    </a>

                    <a id="mobile-mn-tryme" class="cc-home-menu-item" href="<?php echo base_url('tryme'); ?>">
                        <span class="cc-home-menu-circle">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M13 2L4.5 13.5H11L10 22l9.5-11.5H13L13 2z"/>
                            </svg>
                        </span>
                        <span class="cc-home-menu-label">TRY ME</span>
                    </a>

                    <a id="mobile-mn-coma" class="cc-home-menu-item is-primary" href="<?php echo base_url('coma'); ?>">
                        <span class="cc-home-menu-circle">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 2.4l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.2 6.2 20.3l1.1-6.5-4.7-4.6 6.5-.9L12 2.4z"/>
                            </svg>
                        </span>
                        <span class="cc-home-menu-label">COMA</span>
                    </a>

                    <a id="mobile-mn-onfire" class="cc-home-menu-item is-primary" href="<?php echo base_url('onfire'); ?>">
                        <span class="cc-home-menu-circle">
                            <svg width="19" height="19" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                                <path d="M8 16c3.314 0 6-2 6-5.5 0-1.5-.5-4-2.5-6 .25 1.5-1.25 2-1.25 2C11 4 9 .5 6 0c.357 2 .5 4-2 6-1.25 1-2 2.729-2 4.5C2 14 4.686 16 8 16m0-1c-1.657 0-3-1-3-2.75 0-.75.25-2 1.25-3C6.125 10 7 10.5 7 10.5c-.375-1.25.5-3.25 2-3.5-.179 1-.25 2 1 3 .625.5 1 1.364 1 2.25C11 14 9.657 15 8 15"/>
                            </svg>
                        </span>
                        <span class="cc-home-menu-label">ON FIRE</span>
                    </a>
                </div>
            </section>

            <!-- My Performance Red Mountain Card -->
            <section class="cc-home-perf-card" aria-label="My Performance">
                <div class="cc-home-perf-inner">
                    <div class="cc-home-perf-top">
                        <div class="cc-home-perf-title-row">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="#FFFFFF" aria-hidden="true">
                                <rect x="2" y="13" width="5" height="9" rx="1"/>
                                <rect x="9.5" y="8" width="5" height="14" rx="1"/>
                                <rect x="17" y="3" width="5" height="19" rx="1"/>
                            </svg>
                            <div>
                                <div class="cc-home-perf-title">My Performance</div>
                                <div class="cc-home-perf-sub">Aktivitas Anda Hari Ini.</div>
                            </div>
                        </div>
                        <a href="<?php echo base_url('growthhub/stats'); ?>" class="cc-home-perf-btn">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M3 20h18M6 16v-4M12 16V8M18 16V5"/>
                            </svg>
                            <span>Lihat Statistik</span>
                            <svg width="6" height="10" viewBox="0 0 7 12" fill="none" aria-hidden="true">
                                <path d="M1.5 1.5L5.5 6L1.5 10.5" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>

                    <div class="cc-home-perf-grid">
                        <div>
                            <div class="cc-home-perf-col-head">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3 19c0-2.8 2.7-4.5 6-4.5s6 1.7 6 4.5v1H3v-1zm13.5-8.5a2.8 2.8 0 1 0 0-5.6 2.8 2.8 0 0 0 0 5.6zm.5 2c2.2.4 4 1.8 4 4.2V20h-4.2v-1.4c0-1.6-.6-3-1.5-4.1h1.7z"/></svg>
                                <span>Data Aktif</span>
                            </div>
                            <div class="cc-home-perf-val-row">
                                <span class="cc-home-perf-val" id="aiTeamActiveMobile">-</span>
                                <span class="cc-home-delta-pill" id="aiDeltaActiveMobile" style="display:none;"></span>
                            </div>
                        </div>

                        <div>
                            <div class="cc-home-perf-col-head">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" style="transform:rotate(45deg)" aria-hidden="true"><circle cx="6" cy="12" r="2.6"/><circle cx="18" cy="6" r="2.6"/><circle cx="18" cy="18" r="2.6"/><path d="M8.3 10.9l7.4-3.8M8.3 13.1l7.4 3.8" stroke="currentColor" stroke-width="2"/></svg>
                                <span>Pipeline</span>
                            </div>
                            <div class="cc-home-perf-val-row">
                                <span class="cc-home-perf-val" id="aiPipelineMobile">-</span>
                                <span class="cc-home-delta-pill" id="aiDeltaPipelineMobile" style="display:none;"></span>
                            </div>
                        </div>

                        <div>
                            <div class="cc-home-perf-col-head">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/><path d="M15.5 8.5L21 3m0 0h-3.5M21 3v3.5" stroke-linecap="round"/></svg>
                                <span>Closing</span>
                            </div>
                            <div class="cc-home-perf-val-row">
                                <span class="cc-home-perf-val" id="aiClosingMobile">-</span>
                                <span class="cc-home-delta-pill" id="aiDeltaClosingMobile" style="display:none;"></span>
                            </div>
                        </div>

                        <div>
                            <div class="cc-home-perf-col-head">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 4h18l-7 8.5V19l-4 2v-8.5L3 4z"/></svg>
                                <span>Conversion</span>
                            </div>
                            <div class="cc-home-perf-val-row">
                                <span class="cc-home-perf-val" id="aiHealthMobile">-</span>
                                <span class="cc-home-delta-pill" id="aiDeltaHealthMobile" style="display:none;"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Prioritas Hari Ini Card (Hidden temporarily per stakeholder request) -->
            <section class="cc-home-section-card" id="mobilePrioritySection" aria-label="Prioritas Hari Ini" style="display:none !important;">
                <div class="cc-home-sec-head">
                    <div class="cc-home-sec-title-wrap">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="12" r="9.5" stroke="#D01518" stroke-width="2"/>
                            <circle cx="12" cy="12" r="5.5" stroke="#D01518" stroke-width="2"/>
                            <circle cx="12" cy="12" r="2" fill="#D01518"/>
                            <path d="M15.5 8.5L21 3m0 0h-3.5M21 3v3.5" stroke="#D01518" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span class="cc-home-sec-title">Prioritas Hari Ini</span>
                        <span class="cc-home-count-circle" id="aiPriorityCountMobile">...</span>
                    </div>
                    <a href="#" class="cc-home-see-all-pill js-see-all-priority">
                        <span>Lihat semua</span>
                        <svg width="6" height="10" viewBox="0 0 7 12" fill="none" aria-hidden="true">
                            <path d="M1.5 1.5L5.5 6L1.5 10.5" stroke="#D20000" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
                <div class="cc-home-sec-sub">Fokus ke hal yang memberi hasil terbesar</div>

                <div class="cc-home-prio-list" id="aiPriorityMobile">
                    <div style="padding:12px;font-size:10px;color:#646464;text-align:center;">Memuat prioritas hari ini...</div>
                </div>
            </section>

            <!-- Daily 4 Card (Synced live from GrowthHub Core Daily Habits) -->
            <section class="cc-home-section-card cc-home-daily4-card" id="homeDaily4Section" aria-label="Daily 4">
                <div class="cc-d4-head">
                    <div class="cc-d4-head-left">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#C3080B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="17" rx="3"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <polyline points="8.5 13.5 11 16 16 10.5"/>
                        </svg>
                        <span class="cc-d4-title">Daily 4</span>
                        <span class="cc-d4-sep" aria-hidden="true"></span>
                        <span class="cc-d4-sub">Small habits. Big impact.</span>
                    </div>
                    <span class="cc-d4-badge <?php echo $daily4DoneCount > 0 ? 'has-done' : ''; ?>" id="homeDaily4Count" data-total="<?php echo (int) $daily4Total; ?>">(<?php echo (int) $daily4DoneCount; ?>/<?php echo (int) $daily4Total; ?>)</span>
                </div>

                <div class="cc-d4-list" id="homeDaily4List">
                    <?php if (empty($daily4Habits)): ?>
                        <div style="padding:12px;font-size:11px;color:#646464;text-align:center;">
                            Belum ada Daily 4 aktif. <a href="<?php echo base_url('growthhub'); ?>" style="color:#BD0306;font-weight:700;">Buka GrowthHub</a>
                        </div>
                    <?php else: foreach ($daily4Habits as $dh):
                        $dDone = ((int) ($dh['completed_today'] ?? 0) === 1);
                        $dKey  = (string) ($dh['habit_key'] ?? '');
                        $dIcon = (string) ($dh['icon_key'] ?? 'robot');
                        $dAuto = !empty($dh['is_auto']);
                        $dTrigLbl = (string) ($dh['trigger_label'] ?? '');
                        $dTarget = max(1, (int) ($dh['target_count'] ?? 1));
                        $dProg = min($dTarget, max(0, (int) ($dh['progress_cur'] ?? 0)));
                        $dActRel = trim((string) ($dh['action_url'] ?? ''));
                        $dActHref = $dActRel !== '' ? base_url($dActRel) : base_url('tryme');
                        $dDoneMsg = (string) ($dh['auto_done_message'] ?? 'Tugas hari ini sudah selesai!');
                    ?>
                    <div class="cc-d4-row" data-home-habit="<?php echo htmlspecialchars($dKey, ENT_QUOTES, 'UTF-8'); ?>" data-trigger="<?php echo htmlspecialchars((string) ($dh['trigger_type'] ?? 'manual'), ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="cc-d4-icon" aria-hidden="true">
                            <?php if ($dIcon === 'people'): ?>
                                <?php echo cc_icon_people_svg(24, '#D50200'); ?>
                            <?php elseif ($dIcon === 'book'): ?>
                                <?php echo cc_icon_open_book_svg(22, '#D50200'); ?>
                            <?php elseif ($dIcon === 'chat'): ?>
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="2" stroke-linejoin="round"><path d="M9.5 4C5.4 4 2 6.8 2 10.2c0 1.8.9 3.4 2.3 4.5L3 18.5l4.1-1.5c.8.2 1.6.3 2.4.3 4.1 0 7.5-2.8 7.5-6.2S13.6 4 9.5 4z"/><path d="M16.5 9.8c3.1.5 5.5 2.7 5.5 5.4 0 1.4-.7 2.7-1.8 3.6l1 2.8-3.2-1.1c-.7.2-1.4.3-2.2.3-2.9 0-5.4-1.5-6.2-3.7"/></svg>
                            <?php else: ?>
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="7" width="16" height="12" rx="3"/><line x1="12" y1="3" x2="12" y2="7"/><circle cx="12" cy="2.5" r="1.2" fill="#D50200"/><path d="M2 12h2M20 12h2M7.5 13h2l1-2 2 4 1-2h3"/></svg>
                            <?php endif; ?>
                        </div>
                        <div class="cc-d4-body">
                            <div class="cc-d4-item-title"><?php echo htmlspecialchars((string) ($dh['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="cc-d4-item-sub"><?php echo htmlspecialchars((string) ($dh['subtitle'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                            <?php if ($dAuto): ?>
                                <span class="cc-d4-auto-tag <?php echo $dDone ? 'done' : ''; ?>">
                                    <?php echo htmlspecialchars($dTrigLbl, ENT_QUOTES, 'UTF-8'); ?><?php echo $dTarget > 1 ? ' (' . $dProg . '/' . $dTarget . ')' : ($dDone ? ' · Selesai' : ''); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <?php if ($dAuto): ?>
                            <?php if ($dDone): ?>
                                <!-- IMPORTANT (DO NOT OVERWRITE): No HTML title attribute here so legacy jQuery UI tooltip never hijacks mobile taps -->
                                <button type="button"
                                        class="cc-d4-check done is-auto-done js-home-auto-done"
                                        data-key="<?php echo htmlspecialchars($dKey, ENT_QUOTES, 'UTF-8'); ?>"
                                        data-done-msg="<?php echo htmlspecialchars($dDoneMsg, ENT_QUOTES, 'UTF-8'); ?>"
                                        aria-label="Sudah selesai: <?php echo htmlspecialchars((string) ($dh['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                </button>
                            <?php else: ?>
                                <!-- IMPORTANT (DO NOT OVERWRITE): No HTML title attribute here so tapping navigates directly without a pre-navigation tooltip box -->
                                <a href="<?php echo htmlspecialchars($dActHref, ENT_QUOTES, 'UTF-8'); ?>"
                                   class="cc-d4-check is-auto-go"
                                   data-key="<?php echo htmlspecialchars($dKey, ENT_QUOTES, 'UTF-8'); ?>"
                                   aria-label="Mulai <?php echo htmlspecialchars((string) ($dh['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <button type="button"
                                    class="cc-d4-check <?php echo $dDone ? 'done' : ''; ?> js-home-toggle-d4"
                                    data-key="<?php echo htmlspecialchars($dKey, ENT_QUOTES, 'UTF-8'); ?>"
                                    aria-pressed="<?php echo $dDone ? 'true' : 'false'; ?>"
                                    aria-label="Tandai <?php echo htmlspecialchars((string) ($dh['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                                <?php if ($dDone): ?>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <?php endif; ?>
                            </button>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </section>

            <?php
            $cc_active_nav = 'beranda';
            $cc_ai_modal_trigger = true;
            include "includes/cc_bottom_nav.php";
            ?>
        </div>

        <!-- Mobile Utility Drawer (Account & Utility items; Scan QR, Project 100, and Training live in main nav/grid) -->
        <div class="cc-modal-backdrop" id="ccUtilityDrawer" aria-hidden="true">
            <div class="cc-modal-sheet" role="dialog" aria-modal="true" aria-labelledby="ccUtilTitle">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
                    <div>
                        <div id="ccUtilTitle" style="font-size:16px;font-weight:700;color:#000;"><?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?></div>
                        <div style="font-size:11px;color:#646464;">Menu Akun &amp; Utilitas</div>
                    </div>
                    <button type="button" id="btnCloseMobileUtil" style="width:32px;height:32px;border:0;border-radius:50%;background:#F2F2F2;font-size:18px;cursor:pointer;" aria-label="Tutup">&times;</button>
                </div>
                <div class="cc-util-list">
                    <a href="<?php echo base_url('notif'); ?>" class="cc-util-item">
                        <i class="fa fa-bell" style="color:#BD0306;font-size:15px;"></i>
                        <span>Notifikasi</span>
                        <?php if ($notifCount > 0): ?><span class="cc-util-badge"><?php echo $notifCount; ?></span><?php endif; ?>
                    </a>
                    <a href="<?php echo base_url('prize/redeem'); ?>" class="cc-util-item">
                        <i class="fa fa-gift" style="color:#BD0306;font-size:16px;"></i>
                        <span>Redeem Poin</span>
                    </a>
                    <a href="<?php echo base_url('referral'); ?>" class="cc-util-item">
                        <i class="fa fa-user-plus" style="color:#BD0306;font-size:15px;"></i>
                        <span>Invite / Referral</span>
                    </a>
                    <a href="<?php echo base_url('home/profile'); ?>" class="cc-util-item">
                        <i class="fa fa-user" style="color:#BD0306;font-size:15px;"></i>
                        <span>Profil Saya</span>
                    </a>
                    <a href="<?php echo base_url('home/changepass'); ?>" class="cc-util-item">
                        <i class="fa fa-lock" style="color:#BD0306;font-size:15px;"></i>
                        <span>Ubah Password</span>
                    </a>
                    <a href="<?php echo base_url('home/logout'); ?>" class="cc-util-item is-danger">
                        <i class="fa fa-sign-out" style="color:#BD0306;font-size:15px;"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>

<!-- List Modal -->
<div class="ai-list-modal-backdrop" id="aiListModal">
  <div class="ai-list-modal" role="dialog" aria-modal="true" aria-labelledby="aiListModalTitle">
    <div class="ai-list-modal-head">
      <div>
        <div class="ai-list-modal-title" id="aiListModalTitle">Lihat Semua</div>
        <div class="ai-list-modal-subtitle" id="aiListModalSubtitle"></div>
      </div>
      <button type="button" class="ai-list-modal-close" id="aiListModalClose">&times;</button>
    </div>
    <div class="ai-list-modal-body" id="aiListModalBody"></div>
  </div>
</div>

<!-- Connect AI Chat Modal -->
<div class="ai-modal-backdrop" id="aiModal">
  <div class="ai-modal" role="dialog" aria-modal="true" aria-labelledby="aiChatTitle">
    <div class="ai-modal-head">
      <div class="ai-chat-brand">
        <div class="ai-chat-avatar">
          <img src="<?php echo base_url('dist/img/figma/home_robot_icon.png'); ?>" alt="Connect AI">
        </div>
        <div>
          <div class="ai-chat-name" id="aiChatTitle">Connect AI</div>
          <div class="ai-chat-status">
            <span class="ai-chat-status-dot"></span>
            <span>AI Assistant &bull; Siap membantu</span>
          </div>
        </div>
      </div>
      <button type="button" class="ai-modal-close" id="aiModalClose" aria-label="Tutup chat">&times;</button>
    </div>

    <div class="ai-chat-context">
      <i class="fa fa-lock"></i>
      <span>Pertanyaan dijawab berdasarkan data dashboard personal Anda. Anda juga bisa bertanya seputar pipeline, closing, aktivitas, dan Leadlife.</span>
    </div>

    <div class="ai-chat-body" id="aiChatBody">
      <div class="ai-message-row bot">
        <div class="ai-message-mini-avatar">
          <img src="<?php echo base_url('dist/img/figma/home_robot_icon.png'); ?>" alt="">
        </div>
        <div>
          <div class="ai-msg bot">Halo <?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?> &#128075;
Ada yang ingin Anda cek hari ini?

Saya bisa bantu membaca pipeline, menentukan follow-up prioritas, mengecek closing, atau memberi saran aktivitas.</div>
          <div class="ai-msg-meta">Connect AI</div>
        </div>
      </div>
    </div>

    <div class="ai-chat-suggestions" id="aiChatSuggestions">
      <button type="button" class="ai-suggestion-chip">Siapa yang perlu saya follow up?</button>
      <button type="button" class="ai-suggestion-chip">Apa fokus saya hari ini?</button>
      <button type="button" class="ai-suggestion-chip">Bagaimana meningkatkan closing?</button>
      <button type="button" class="ai-suggestion-chip">Analisis pipeline saya</button>
    </div>

    <div class="ai-chat-form-wrap">
      <form class="ai-chat-form" id="aiChatForm">
        <textarea id="aiQuestion" maxlength="1200" rows="1" placeholder="Ketik pertanyaan Anda..."></textarea>
        <button type="submit" class="ai-chat-send" id="aiChatSend" aria-label="Kirim pesan">
          <i class="fa fa-paper-plane"></i>
        </button>
      </form>
      <div class="ai-chat-hint">
        <span>Enter untuk kirim &bull; Shift+Enter untuk baris baru</span>
        <span id="aiCharCount">0/1200</span>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
    const BASE = <?php echo json_encode(base_url()); ?>;
    const CSRF_NAME = <?php echo json_encode($this->security->get_csrf_token_name()); ?>;
    let CSRF_HASH = <?php echo json_encode($this->security->get_csrf_hash()); ?>;

    const esc = s => String(s == null ? '' : s).replace(/[&<>"']/g, m => ({
        '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;'
    }[m]));

    function formatAIMessage(message) {
        let safe = esc(message || '');
        safe = safe.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        safe = safe.replace(/(^|[\s(])\*([^*\n]+?)\*(?=$|[\s).,!?:;])/g, '$1<em>$2</em>');
        const lines = safe.split(/\r?\n/);
        const rendered = [];
        lines.forEach(line => {
            const trimmed = line.trim();
            if (!trimmed) { rendered.push('<span class="ai-md-line">&nbsp;</span>'); return; }
            const bullet = trimmed.match(/^[-•]\s+(.+)$/);
            if (bullet) {
                rendered.push('<span class="ai-md-bullet"><span class="ai-md-dot">&bull;</span><span>' + bullet[1] + '</span></span>');
                return;
            }
            rendered.push('<span class="ai-md-line">' + line + '</span>');
        });
        return rendered.join('');
    }

    let dashboardContext = null;
    let allPriorities = [];
    let allInsights = [];
    let doneMap = <?php echo json_encode((isset($home_done_priorities) && is_array($home_done_priorities) && !empty($home_done_priorities)) ? $home_done_priorities : new stdClass()); ?>;

    function txt(id, val) {
        const e = document.getElementById(id);
        if (e) e.textContent = val;
    }

    function normalizePriority(x, index) {
        x = x || {};
        return {
            rank: Number(x.rank || (index + 1)),
            kind: x.kind || (x.userID ? 'prospect' : 'action'),
            userID: Number(x.userID || 0),
            name: x.name || '',
            area: x.area || '',
            title: x.title || (x.kind === 'action' || !x.userID ? 'Aksi yang disarankan' : 'Follow-up ' + (x.name || 'Prospect')),
            detail: x.detail || x.reason || '',
            evidence: x.evidence || '',
            action: x.action || '',
            url: x.url || '',
            severity: x.severity || 'medium',
            score: Number(x.score || 0)
        };
    }

    function rawCandidatesToPriorities(items) {
        return (items || []).map((x, i) => normalizePriority({
            rank: i + 1,
            kind: 'prospect',
            userID: x.userID,
            name: x.name,
            area: x.area,
            title: 'Follow-up ' + (x.name || 'Prospect'),
            detail: x.reason || 'Perbarui status dan langkah lanjutan pada data aktif.',
            evidence: x.days_idle != null && x.days_idle !== 999 ? ('Tidak di-update ' + x.days_idle + ' hari') : '',
            action: 'Hubungi prospect dan perbarui status/progress hasil follow-up.',
            severity: x.score >= 45 ? 'high' : (x.score >= 25 ? 'medium' : 'low'),
            score: x.score
        }, i));
    }

    function buildFallbackSuggestions(ctx) {
        if (!ctx) return [];

        const k = ctx.kpi || {};
        const a = ctx.activity || {};
        const out = [];

        const add = (title, detail, evidence, action, url, severity='medium') => out.push(normalizePriority({
            rank: out.length + 1,
            kind: 'action',
            userID: 0,
            name: '',
            area: '',
            title,
            detail,
            evidence,
            action,
            url,
            severity
        }, out.length));

        const pipeline = Number(k.pipeline || 0);
        const closing = Number(k.closing || 0);
        const active = Number(k.team_active || 0);
        const att7 = Number(a.attendance_7d || 0);
        const prog7 = Number(a.progress_7d || 0);
        const mtdCase = Number(k.mtd_weighted_case || 0);

        if (pipeline <= 0) {
            add('Tambah prospect baru', 'Pipeline saat ini belum memiliki prospect aktif.', 'Pipeline = 0', 'Mulai prospecting dari referral, networking, komunitas, atau event yang relevan.', BASE + 'Productivity/add_prospect', 'high');
        }
        if (active <= 0) {
            add('Bangun database calon nasabah', 'Belum ada data aktif yang assigned ke akun Anda.', 'Data Aktif = 0', 'Tambahkan dan lengkapi calon nasabah agar aktivitas follow-up dapat dipantau.', BASE + 'Productivity/add_prospect', 'high');
        }
        if (pipeline > 0 && closing <= 0) {
            add('Fokus follow-up menuju closing', 'Sudah ada pipeline tetapi belum ada closing pada scope saat ini.', 'Pipeline = ' + pipeline + ', Closing = 0', 'Pilih prospect dengan kebutuhan paling jelas, jadwalkan follow-up, dan perbarui hasilnya.', BASE + 'Productivity', 'high');
        }
        if (att7 <= 0) {
            add('Tingkatkan aktivitas & attendance', 'Belum ada attendance tercatat dalam 7 hari terakhir.', 'Attendance 7 hari = 0', 'Lakukan aktivitas lapangan yang relevan dan pastikan attendance tercatat.', BASE + 'Absence', 'medium');
        } else if (att7 < 3) {
            add('Jaga ritme aktivitas lapangan', 'Attendance 7 hari masih relatif sedikit.', 'Attendance 7 hari = ' + att7, 'Tambahkan aktivitas lapangan yang produktif dan konsisten sepanjang minggu.', BASE + 'Absence', 'medium');
        }
        if (prog7 <= 0) {
            add('Perbarui progress aktivitas', 'Belum ada progress tercatat dalam 7 hari terakhir.', 'Progress 7 hari = 0', 'Catat hasil prospecting, follow-up, meeting, dan next action.', BASE + 'Progress', 'medium');
        }
        if (mtdCase <= 0) {
            add('Dorong aktivitas produksi bulan ini', 'Production MTD belum tercatat pada context saat ini.', 'MTD Weighted Case = 0', 'Prioritaskan aktivitas yang mendorong prospect menjadi proposal atau closing.', BASE + 'Productivity', 'medium');
        }

        if (!out.length) {
            add('Review prioritas harian', 'Data aktivitas tersedia dan tidak menunjukkan gap utama.', 'Gunakan pipeline dan progress terbaru', 'Fokus pada prospect dengan follow-up paling lama, deadline terdekat, atau status belum lengkap.', BASE + 'Productivity', 'low');
            add('Cari peluang prospecting baru', 'Menambah sumber prospect membantu menjaga pipeline tetap sehat.', 'Rekomendasi pengembangan pipeline', 'Gunakan referral, networking, komunitas, atau event yang relevan.', BASE + 'Referral', 'low');
        }

        return out.slice(0, 6).map((x, i) => Object.assign({}, x, { rank: i + 1 }));
    }

    function setDeltaPill(id, pct) {
        const el = document.getElementById(id);
        if (!el) return;
        if (pct === null || pct === undefined || Number.isNaN(Number(pct))) {
            el.style.display = 'none';
            el.textContent = '';
            el.classList.remove('is-neg');
            return;
        }
        const n = Math.round(Number(pct));
        el.textContent = (n >= 0 ? '+' : '') + n + '%';
        el.classList.toggle('is-neg', n < 0);
        el.style.display = 'inline-flex';
    }

    function formatDeltaText(pct) {
        if (pct === null || pct === undefined || Number.isNaN(Number(pct))) return null;
        const n = Math.round(Number(pct));
        return { text: (n >= 0 ? '+' : '') + n + '%', isNeg: n < 0 };
    }

    function extractCompactMetric(val, fallbackDesc) {
        const s = String(val == null ? '' : val).trim();
        if (!s) return { metric: '-', extraDesc: '' };
        if (s.length <= 6) return { metric: s, extraDesc: '' };
        const m = s.match(/^([+\-]?\d+(?:[.,]\d+)?%?)\s+(.+)$/);
        if (m) {
            return { metric: m[1], extraDesc: m[2] };
        }
        return { metric: s.slice(0, 8), extraDesc: fallbackDesc || '' };
    }

    function resolvePriorityUrl(x) {
        x = x || {};
        if (x.url) return x.url;
        const h = [x.title || '', x.detail || '', x.evidence || '', x.action || ''].join(' ').toLowerCase();
        if (h.includes('tambah prospect') || h.includes('prospek baru') || h.includes('bangun database')) return BASE + 'Productivity/add_prospect';
        if (h.includes('attendance') || h.includes('absen')) return BASE + 'Absence';
        if (h.includes('progress') || h.includes('next action')) return BASE + 'Progress';
        if (h.includes('referral') || h.includes('referal')) return BASE + 'Referral';
        if (h.includes('quest') || h.includes('misi') || h.includes('training')) return BASE + 'Quest';
        if (Number(x.userID || 0) > 0 || h.includes('prospect') || h.includes('pipeline') || h.includes('follow') || h.includes('closing') || h.includes('presentasi')) return BASE + 'Productivity';
        return BASE + 'home';
    }

    function priorityDestinationLabel(url) {
        const u = String(url || '').toLowerCase();
        if (u.includes('productivity/add_prospect')) return 'Tambah Prospect';
        if (u.includes('/absence')) return 'Buka Attendance';
        if (u.includes('/progress')) return 'Buka Progress';
        if (u.includes('/referral')) return 'Buka Referral';
        if (u.includes('/quest')) return 'Buka Mission';
        if (u.includes('/productivity')) return 'Buka Productivity';
        return 'Buka menu terkait';
    }

    function priorityHTML(items, mobile) {
        const normalized = (items || []).map(normalizePriority);
        if (!normalized.length) return '<div style="padding:12px;color:#777">Belum ada prioritas yang dapat ditampilkan.</div>';

        const limit = mobile ? 4 : 3;
        return normalized.slice(0, limit).map((x, i) => {
            const url = resolvePriorityUrl(x);
            const destination = priorityDestinationLabel(url);
            if (mobile) {
                const isAction = x.kind === 'action' || !x.userID;
                const displayName = isAction ? '' : (x.name || 'Prospect');
                const area = isAction ? '' : (x.area || '');
                const mobileTitle = (!isAction && displayName && x.title.toLowerCase().indexOf(displayName.toLowerCase()) === -1)
                    ? (displayName + (area ? ' (' + area + ')' : '') + ' — ' + x.title)
                    : (x.title + (!isAction && area && x.title.toLowerCase().indexOf(area.toLowerCase()) === -1 ? ' • ' + area : ''));
                const key = ('p_' + (x.userID || i) + '_' + String(x.title || '').slice(0, 24)).replace(/[^a-zA-Z0-9_-]/g, '_');
                const isDone = !!doneMap[key];
                const nCls = 'n' + Math.min(i + 1, 4);
                return `<div class="cc-home-prio-row ${isDone ? 'is-done' : ''}" data-prio-key="${esc(key)}">
                    <span class="cc-home-prio-num ${nCls}">${i + 1}</span>
                    <a href="${esc(url)}" class="cc-home-prio-link" title="${esc(destination)}">
                        <div class="cc-home-prio-title">${esc(mobileTitle)}</div>
                        <div class="cc-home-prio-desc">${esc(x.detail || x.action || x.evidence)}</div>
                    </a>
                    <button type="button" class="cc-home-prio-check js-toggle-prio" data-prio-key="${esc(key)}" aria-label="Tandai selesai">
                        ${isDone ? '<svg width="11" height="11" viewBox="0 0 16 16" fill="none"><path d="M3 8.5l3.2 3.2L13 5" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>' : ''}
                    </button>
                </div>`;
            }

            const isAction = x.kind === 'action' || !x.userID;
            const displayName = isAction ? 'Saran Aktivitas' : (x.name || 'Prospect');
            const area = isAction ? (x.evidence || 'Berdasarkan aktivitas Anda') : (x.area || '');
            const pClass = 'p' + Math.min(i + 1, 3);
            return `<a href="${esc(url)}" class="ai-priority-link" title="${esc(destination)}">
                <div class="desktop-priority-item">
                    <div class="desktop-priority-no ${pClass}">${i + 1}</div>
                    <div class="desktop-user">
                        <div class="desktop-user-avatar"><i class="fa ${isAction ? 'fa-lightbulb-o' : 'fa-user'}"></i></div>
                        <div>
                            <div class="desktop-user-name">${esc(displayName)}</div>
                            <div class="desktop-user-area">${esc(area)}</div>
                        </div>
                    </div>
                    <div class="desktop-priority-info">
                        <strong>${esc(x.title)}</strong>
                        <span>${esc(x.detail)}</span>
                    </div>
                    <div class="desktop-priority-arrow"><i class="fa fa-chevron-right"></i></div>
                </div>
            </a>`;
        }).join('');
    }

    function insightHTML(items, mobile) {
        const list = (items && items.length) ? items.slice(0, 3) : [];
        if (mobile) {
            const k = (dashboardContext && dashboardContext.kpi) || {};
            const teamActive = Number(k.team_active != null ? k.team_active : 0);
            const pipeline = Number(k.pipeline != null ? k.pipeline : 0);
            const closing = Number(k.closing != null ? k.closing : 0);
            const pipeline7d = Number(k.pipeline_7d || 0);
            const closing7d = Number(k.closing_7d || 0);

            const pipeDesc = pipeline7d > 0
                ? ('+' + pipeline7d + ' prospek 7 hari terakhir')
                : (pipeline > 0 ? ('Total ' + pipeline + ' prospek aktif') : 'Belum ada prospek baru 7 hari terakhir');
            const closeDesc = closing7d > 0
                ? (closing7d + ' closing 7 hari terakhir')
                : (closing > 0 ? ('Total ' + closing + ' closing tercatat') : 'Belum ada closing 7 hari terakhir');

            const fallbackCards = [
                { label: 'Data Aktif', value: String(teamActive), description: 'Terdapat ' + teamActive + ' data aktif dalam scope personal', delta: formatDeltaText(k.active_delta_pct), tone: 'tone-cream', icon: 'people' },
                { label: 'Pipeline', value: String(pipeline), description: pipeDesc, delta: formatDeltaText(k.pipeline_delta_pct), tone: 'tone-pink', icon: 'share' },
                { label: 'Closing', value: String(closing), description: closeDesc, delta: formatDeltaText(k.closing_delta_pct), tone: 'tone-pink', icon: 'target' }
            ];
            const cards = list.length >= 3
                ? list.map((x, idx) => {
                    const compact = extractCompactMetric(x.value, x.description);
                    const descRaw = compact.extraDesc && (!x.description || x.description.toLowerCase().indexOf(compact.extraDesc.toLowerCase()) === -1)
                        ? (compact.extraDesc + (x.description ? ' — ' + x.description : ''))
                        : (x.description || fallbackCards[idx].description);
                    const descTrimmed = String(descRaw || '').trim();
                    const descCombined = descTrimmed ? (descTrimmed.charAt(0).toUpperCase() + descTrimmed.slice(1)) : '';
                    return {
                        label: x.label || fallbackCards[idx].label,
                        value: compact.metric,
                        description: descCombined,
                        delta: fallbackCards[idx].delta,
                        tone: idx === 0 ? 'tone-cream' : (x.type === 'positive' ? 'tone-green' : 'tone-pink'),
                        icon: fallbackCards[idx].icon
                    };
                })
                : fallbackCards;

            const iconSvg = (type) => {
                if (type === 'people') return '<svg width="19" height="19" viewBox="0 0 24 24" fill="#B20000"><circle cx="9" cy="8" r="3.5"/><path d="M3 19c0-2.8 2.7-4.5 6-4.5s6 1.7 6 4.5v1H3v-1zm13.5-8.5a2.8 2.8 0 1 0 0-5.6 2.8 2.8 0 0 0 0 5.6zm.5 2c2.2.4 4 1.8 4 4.2V20h-4.2v-1.4c0-1.6-.6-3-1.5-4.1h1.7z"/></svg>';
                if (type === 'share') return '<svg width="19" height="19" viewBox="0 0 24 24" fill="#B20000" style="transform:rotate(45deg)"><circle cx="6" cy="12" r="2.6"/><circle cx="18" cy="6" r="2.6"/><circle cx="18" cy="18" r="2.6"/><path d="M8.3 10.9l7.4-3.8M8.3 13.1l7.4 3.8" stroke="#B20000" stroke-width="2"/></svg>';
                return '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="2"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/><path d="M15.5 8.5L21 3m0 0h-3.5M21 3v3.5" stroke-linecap="round"/></svg>';
            };

            return cards.map(c => `<div class="cc-home-insight-card ${c.tone}">
                <div class="cc-home-insight-top">
                    ${iconSvg(c.icon)}
                    ${c.delta ? '<span class="cc-home-delta-pill ' + (c.delta.isNeg ? 'is-neg' : '') + '">' + esc(c.delta.text) + '</span>' : ''}
                </div>
                <div class="cc-home-insight-label">${esc(c.label)}</div>
                <div class="cc-home-insight-val ${String(c.value || '').length > 4 ? 'is-compact' : ''}">${esc(c.value)}</div>
                <div class="cc-home-insight-desc">${esc(c.description)}</div>
            </div>`).join('');
        }

        const cls = t => t === 'positive' ? 'green-box' : (t === 'danger' ? 'red-box' : 'yellow-box');
        if (!list.length) return '<div style="padding:12px;color:#777">Insight belum tersedia.</div>';
        return list.map(x => `<div class="desktop-insight ${cls(x.type)}"><div class="desktop-insight-label">${esc(x.label)}</div><div class="desktop-insight-value">${esc(x.value)}</div><div class="desktop-insight-desc">${esc(x.description)}</div></div>`).join('');
    }

    function updatePriorityCount() {
        const count = allPriorities.length;
        txt('aiPriorityCountDesktop', count);
        txt('aiPriorityCountMobile', count);
        const wording = count > 0 ? (count + ' prioritas utama') : 'belum ada prioritas';
        txt('aiPriorityGreetingDesktop', wording);
        txt('aiPriorityGreetingMobile', wording);
    }

    function renderPriorities() {
        document.getElementById('aiPriorityDesktop').innerHTML = priorityHTML(allPriorities, false);
        document.getElementById('aiPriorityMobile').innerHTML = priorityHTML(allPriorities, true);
        updatePriorityCount();
    }

    function renderInsights() {
        const dEl = document.getElementById('aiInsightDesktop');
        const mEl = document.getElementById('aiInsightMobile');
        if (dEl) dEl.innerHTML = insightHTML(allInsights, false);
        if (mEl) mEl.innerHTML = insightHTML(allInsights, true);
    }

    (function bindHomeDaily4() {
        const listEl = document.getElementById('homeDaily4List');
        const badgeEl = document.getElementById('homeDaily4Count');
        if (!listEl) return;
        const D4_CHECK_SVG = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';

        function refreshDaily4Badge() {
            if (!badgeEl) return;
            const rows = listEl.querySelectorAll('.cc-d4-row');
            const total = rows.length;
            const doneCnt = listEl.querySelectorAll('.cc-d4-check.done').length;
            badgeEl.textContent = '(' + doneCnt + '/' + total + ')';
            badgeEl.classList.toggle('has-done', doneCnt > 0);
        }

        listEl.addEventListener('click', async function(e) {
            const autoDoneBtn = e.target.closest('.js-home-auto-done');
            if (autoDoneBtn) {
                const msg = autoDoneBtn.getAttribute('data-done-msg') || 'Tugas hari ini sudah selesai!';
                showHomeToast(msg, true);
                return;
            }
            const btn = e.target.closest('.js-home-toggle-d4');
            if (!btn || btn.disabled) return;
            const key = btn.getAttribute('data-key');
            if (!key) return;
            btn.disabled = true;
            try {
                const fd = new FormData();
                fd.append('habit_key', key);
                if (CSRF_NAME && CSRF_HASH) fd.append(CSRF_NAME, CSRF_HASH);
                const res = await fetch(BASE + 'growthhub/toggle_habit', { method: 'POST', body: fd, credentials: 'same-origin' });
                const j = await res.json();
                if (j && j.ok) {
                    const isDone = Number(j.completed_today) === 1;
                    btn.classList.toggle('done', isDone);
                    btn.setAttribute('aria-pressed', isDone ? 'true' : 'false');
                    btn.innerHTML = isDone ? D4_CHECK_SVG : '';
                    refreshDaily4Badge();
                }
            } catch (err) {
                // Keep existing state on network failure
            } finally {
                btn.disabled = false;
            }
        });
    })();

    document.getElementById('aiPriorityMobile').addEventListener('click', async function(e) {
        const btn = e.target.closest('.js-toggle-prio');
        if (!btn) return;
        e.preventDefault();
        const key = btn.getAttribute('data-prio-key');
        if (!key) return;
        const prev = !!doneMap[key];
        doneMap[key] = !prev;
        renderPriorities();
        try {
            const fd = new FormData();
            fd.append('prio_key', key);
            if (CSRF_NAME && CSRF_HASH) fd.append(CSRF_NAME, CSRF_HASH);
            const res = await fetch(BASE + 'growthhub/toggle_priority', { method: 'POST', body: fd, credentials: 'same-origin' });
            const json = await res.json();
            if (json && json.ok) {
                if (json.done) doneMap[key] = true;
                else delete doneMap[key];
                renderPriorities();
            } else {
                doneMap[key] = prev;
                renderPriorities();
            }
        } catch (err) {
            doneMap[key] = prev;
            renderPriorities();
        }
    });

    function allPriorityHTML(items) {
        if (!items || !items.length) return '<div class="ai-empty-state">Belum ada prioritas yang tersedia.</div>';
        return '<div class="ai-all-list">' + items.map((x, i) => {
            x = normalizePriority(x, i);
            const who = (x.kind === 'action' || !x.userID) ? 'Saran Aktivitas' : (x.name || 'Prospect');
            const meta = [who, x.area, x.evidence].filter(Boolean).join(' • ');
            const url = resolvePriorityUrl(x);
            const destination = priorityDestinationLabel(url);
            return `<a href="${esc(url)}" class="ai-all-priority-link"><div class="ai-all-item"><div class="ai-all-rank">${i+1}</div><div><div class="ai-all-title">${esc(x.title)}</div><div class="ai-all-meta">${esc(meta)}</div><div class="ai-all-detail">${esc(x.detail || '')}</div>${x.action ? '<div class="ai-all-action"><strong>Aksi:</strong> ' + esc(x.action) + '</div>' : ''}<div class="ai-action-destination"><i class="fa fa-external-link"></i> ${esc(destination)}</div></div></div></a>`;
        }).join('') + '</div>';
    }

    function allInsightHTML(items) {
        if (!items || !items.length) return '<div class="ai-empty-state">Insight belum tersedia.</div>';
        return '<div class="ai-all-list">' + items.map((x, i) => `<div class="ai-all-item"><div class="ai-all-rank">${i+1}</div><div><div class="ai-all-title">${esc(x.label || 'Insight')}</div><div class="ai-all-meta">${esc(x.value || '')}</div><div class="ai-all-detail">${esc(x.description || '')}</div></div></div>`).join('') + '</div>';
    }

    const listModal = document.getElementById('aiListModal');
    function openListModal(type) {
        if (type === 'priority') {
            txt('aiListModalTitle', '✦ Semua Prioritas Hari Ini');
            txt('aiListModalSubtitle', allPriorities.length + ' prioritas ditemukan.');
            document.getElementById('aiListModalBody').innerHTML = allPriorityHTML(allPriorities);
        } else {
            txt('aiListModalTitle', '💡 Semua Insight');
            txt('aiListModalSubtitle', allInsights.length + ' insight berdasarkan data dan aktivitas Anda.');
            document.getElementById('aiListModalBody').innerHTML = allInsightHTML(allInsights);
        }
        listModal.classList.add('open');
    }
    document.querySelectorAll('.js-see-all-priority').forEach(a => a.addEventListener('click', e => { e.preventDefault(); openListModal('priority'); }));
    document.querySelectorAll('.js-see-all-insight').forEach(a => a.addEventListener('click', e => { e.preventDefault(); openListModal('insight'); }));
    document.getElementById('aiListModalClose').onclick = () => listModal.classList.remove('open');
    listModal.addEventListener('click', e => { if (e.target === listModal) listModal.classList.remove('open'); });

    async function loadDashboard() {
        try {
            const r = await fetch(BASE + 'connect-ai/dashboard', { credentials: 'same-origin' });
            const j = await r.json();
            if (!j.ok) throw Error(j.error || 'Gagal');
            dashboardContext = j.data;
            const k = j.data.kpi || {};
            txt('aiTeamActiveDesktop', k.team_active);
            txt('aiPipelineDesktop', k.pipeline);
            txt('aiClosingDesktop', k.closing);
            txt('aiHealthDesktop', (k.team_health || 0) + '%');
            txt('aiTeamActiveMobile', k.team_active);
            txt('aiPipelineMobile', k.pipeline);
            txt('aiClosingMobile', k.closing);
            txt('aiHealthMobile', (k.team_health || 0) + '%');

            setDeltaPill('aiDeltaActiveMobile', k.active_delta_pct);
            setDeltaPill('aiDeltaPipelineMobile', k.pipeline_delta_pct);
            setDeltaPill('aiDeltaClosingMobile', k.closing_delta_pct);
            setDeltaPill('aiDeltaHealthMobile', k.conversion_delta_pct);

            const candidates = rawCandidatesToPriorities(j.data.priority_candidates || []);
            allPriorities = candidates.length ? candidates : buildFallbackSuggestions(j.data);
            renderPriorities();
            renderInsights();
        } catch (e) {
            allPriorities = [normalizePriority({
                kind: 'action',
                title: 'Periksa koneksi dashboard',
                detail: 'Data dashboard belum berhasil dimuat.',
                evidence: 'Endpoint dashboard tidak tersedia',
                action: 'Refresh halaman atau periksa endpoint Connect AI.',
                severity: 'high'
            }, 0)];
            renderPriorities();
            renderInsights();
        }
    }

    async function loadInsights() {
        try {
            const r = await fetch(BASE + 'connect-ai/insights', { credentials: 'same-origin' });
            const j = await r.json();
            if (!j.ok) throw Error(j.error || 'AI gagal');
            const d = j.data || {};
            const aiPriorities = (d.priorities || []).map(normalizePriority);
            const raw = rawCandidatesToPriorities((dashboardContext && dashboardContext.priority_candidates) || []);
            if (raw.length) {
                const byId = {};
                raw.forEach(x => { if (x.userID) byId[x.userID] = x; });
                const merged = [];
                aiPriorities.filter(x => x.kind !== 'action' && x.userID && byId[x.userID]).forEach(x => {
                    merged.push(Object.assign({}, byId[x.userID], x));
                    delete byId[x.userID];
                });
                raw.forEach(x => { if (byId[x.userID]) { merged.push(x); delete byId[x.userID]; } });
                allPriorities = merged.map((x, i) => Object.assign({}, x, { rank: i + 1 }));
            } else if (aiPriorities.length) {
                allPriorities = aiPriorities.map((x, i) => Object.assign({}, x, { rank: i + 1 }));
            } else if (!allPriorities.length) {
                allPriorities = buildFallbackSuggestions(dashboardContext);
            }
            allInsights = d.insights || [];
            renderPriorities();
            renderInsights();
        } catch (e) {
            if (!allPriorities.length) allPriorities = buildFallbackSuggestions(dashboardContext);
            renderPriorities();
            if (!allInsights.length) {
                allInsights = [{
                    type: 'warning',
                    label: 'AI belum tersedia',
                    value: '-',
                    description: 'Dashboard tetap menampilkan prioritas berbasis data lokal. Insight AI dapat dicoba kembali nanti.'
                }];
                renderInsights();
            }
        }
    }

    // Mobile Utility Drawer handlers
    const utilDrawer = document.getElementById('ccUtilityDrawer');
    const btnOpenUtil = document.getElementById('btnOpenMobileUtil');
    const btnCloseUtil = document.getElementById('btnCloseMobileUtil');
    if (btnOpenUtil && utilDrawer) {
        btnOpenUtil.addEventListener('click', () => {
            utilDrawer.classList.add('open');
            utilDrawer.setAttribute('aria-hidden', 'false');
        });
    }
    if (btnCloseUtil && utilDrawer) {
        btnCloseUtil.addEventListener('click', () => {
            utilDrawer.classList.remove('open');
            utilDrawer.setAttribute('aria-hidden', 'true');
        });
        utilDrawer.addEventListener('click', e => {
            if (e.target === utilDrawer) {
                utilDrawer.classList.remove('open');
                utilDrawer.setAttribute('aria-hidden', 'true');
            }
        });
    }

    const modal = document.getElementById('aiModal');
    const chatBody = document.getElementById('aiChatBody');
    const chatForm = document.getElementById('aiChatForm');
    const chatQuestion = document.getElementById('aiQuestion');
    const chatSend = document.getElementById('aiChatSend');
    const charCount = document.getElementById('aiCharCount');

    function chatTime() {
        try { return new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit' }).format(new Date()); } catch (e) { return ''; }
    }
    function scrollChatToBottom() { requestAnimationFrame(() => { chatBody.scrollTop = chatBody.scrollHeight; }); }
    function addUserMessage(message) {
        chatBody.insertAdjacentHTML('beforeend', `<div class="ai-message-row me"><div><div class="ai-msg me">${esc(message)}</div><div class="ai-msg-meta">${esc(chatTime())}</div></div></div>`);
    }
    function addBotMessage(message) {
        chatBody.insertAdjacentHTML('beforeend', `<div class="ai-message-row bot"><div class="ai-message-mini-avatar"><img src="${BASE}dist/img/figma/home_robot_icon.png" alt=""></div><div><div class="ai-msg bot ai-msg-formatted">${formatAIMessage(message)}</div><div class="ai-msg-meta">Connect AI &bull; ${esc(chatTime())}</div></div></div>`);
    }
    function showTyping() {
        removeTyping();
        chatBody.insertAdjacentHTML('beforeend', `<div class="ai-message-row bot" id="aiTyping"><div class="ai-message-mini-avatar"><img src="${BASE}dist/img/figma/home_robot_icon.png" alt=""></div><div><div class="ai-msg bot ai-typing"><span class="ai-typing-dot"></span><span class="ai-typing-dot"></span><span class="ai-typing-dot"></span></div><div class="ai-msg-meta">Connect AI sedang mengetik...</div></div></div>`);
        scrollChatToBottom();
    }
    function removeTyping() { const t = document.getElementById('aiTyping'); if (t) t.remove(); }
    function resizeChatInput() {
        chatQuestion.style.height = 'auto';
        chatQuestion.style.height = Math.min(chatQuestion.scrollHeight, 110) + 'px';
        charCount.textContent = chatQuestion.value.length + '/1200';
    }
    function openAiModal() {
        modal.classList.add('open');
        setTimeout(() => { chatQuestion.focus(); scrollChatToBottom(); }, 80);
    }

    document.querySelectorAll('.js-open-ai').forEach(a => a.addEventListener('click', e => { e.preventDefault(); openAiModal(); }));

    let homeToastTimer = null;
    function showHomeToast(message, isSuccess) {
        let toast = document.getElementById('ccComingSoonToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'ccComingSoonToast';
            toast.className = 'cc-home-toast';
            toast.setAttribute('role', 'status');
            toast.setAttribute('aria-live', 'polite');
            toast.addEventListener('click', () => {
                toast.classList.remove('is-visible');
                if (homeToastTimer) clearTimeout(homeToastTimer);
            });
            document.body.appendChild(toast);
        }
        toast.classList.toggle('is-success', !!isSuccess);
        toast.textContent = message;
        toast.classList.add('is-visible');
        if (homeToastTimer) clearTimeout(homeToastTimer);
        homeToastTimer = setTimeout(() => { toast.classList.remove('is-visible'); }, isSuccess ? 3000 : 2600);
    }
    function showComingSoonToast(featureName) {
        showHomeToast('Fitur ' + featureName + ' sedang dalam pengembangan dan akan segera hadir.', false);
    }
    document.querySelectorAll('.js-coming-soon').forEach(el => {
        el.addEventListener('click', e => {
            e.preventDefault();
            showComingSoonToast(el.getAttribute('data-feature') || 'ini');
        });
    });
    document.getElementById('aiModalClose').onclick = () => modal.classList.remove('open');
    modal.addEventListener('click', e => { if (e.target === modal) modal.classList.remove('open'); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal.classList.contains('open')) modal.classList.remove('open'); });
    document.querySelectorAll('.ai-suggestion-chip').forEach(btn => {
        btn.addEventListener('click', () => { chatQuestion.value = btn.textContent.trim(); resizeChatInput(); chatQuestion.focus(); });
    });
    chatQuestion.addEventListener('input', resizeChatInput);
    chatQuestion.addEventListener('keydown', e => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); if (chatQuestion.value.trim()) chatForm.requestSubmit(); } });

    chatForm.addEventListener('submit', async e => {
        e.preventDefault();
        const val = chatQuestion.value.trim();
        if (!val || chatSend.disabled) return;
        addUserMessage(val);
        chatQuestion.value = '';
        resizeChatInput();
        chatSend.disabled = true;
        showTyping();
        try {
            const fd = new FormData();
            fd.append('question', val);
            if (CSRF_NAME && CSRF_HASH) fd.append(CSRF_NAME, CSRF_HASH);
            const r = await fetch(BASE + 'connect-ai/ask', { method: 'POST', body: fd, credentials: 'same-origin' });
            const j = await r.json();
            if (j.csrf && j.csrf.hash) CSRF_HASH = j.csrf.hash;
            removeTyping();
            addBotMessage(j.ok ? (j.answer || 'Saya belum menemukan jawaban dari data yang tersedia.') : (j.error || 'Maaf, terjadi kendala saat memproses pertanyaan Anda.'));
        } catch (err) {
            removeTyping();
            addBotMessage('Maaf, saya sedang tidak dapat terhubung. Silakan coba lagi beberapa saat.');
        } finally {
            chatSend.disabled = false;
            chatQuestion.focus();
            scrollChatToBottom();
        }
    });

    resizeChatInput();
    if (new URLSearchParams(window.location.search).get('open_ai') === '1') {
        openAiModal();
    }
    window.addEventListener('pageshow', function(e) {
        if (e.persisted) window.location.reload();
    });
    loadDashboard().then(loadInsights);
})();
</script>
</body>
</html>
