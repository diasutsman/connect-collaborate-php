<?php
/**
 * Shared Figma Beranda Mobile Shell (<=768px) for Partner (Home_view.php) & Client/Other (Home_client_view.php).
 * Visual design matches Home_connect_ai.php (Advisor) 1:1 while strictly preserving each role's current buttons,
 * permissions (.mnstar Partnership lock for Client), real DB KPIs, and Upcoming Event banner.
 *
 * Expected variable:
 *   $cc_home_role ('partner' | 'client')
 */
$ccRole = isset($cc_home_role) ? strtolower((string) $cc_home_role) : 'client';
$isPartnerRole = ($ccRole === 'partner');

$uName = trim((string) ((is_object($users) && !empty($users->employee_name)) ? $users->employee_name : ($this->session->userdata('name') ?? 'Member')));
$rawSex = strtoupper(trim((string) ((is_object($users) && isset($users->Sex)) ? $users->Sex : ($this->session->userdata('gender') ?? ''))));
$isFemale = ($rawSex === 'F' || $rawSex === 'FEMALE' || $rawSex === 'P' || $rawSex === 'PEREMPUAN');

$uPoin = (is_object($users) && isset($users->poin)) ? (int) $users->poin : 0;
$uRefs = (is_object($users) && isset($users->jml_referrals)) ? (int) $users->jml_referrals : 0;
$uReqs = (is_object($users) && isset($users->jml_requests)) ? (int) $users->jml_requests : 0;
$dailyPts = isset($os_daily_point) ? (int) $os_daily_point : 0;
$weeklyPts = isset($os_weekly_point) ? (int) $os_weekly_point : 0;
$dailyLimitCfg = (is_object($settings) && isset($settings->daily_limit)) ? (int) $settings->daily_limit : 0;
$weeklyLimitCfg = (is_object($settings) && isset($settings->weekly_limit)) ? (int) $settings->weekly_limit : 0;
$unreadCount = isset($unread_notifs) ? (int) $unread_notifs : 0;
$unreadBadge = $unreadCount > 9 ? '9+' : (string) $unreadCount;

$bannerPath = (is_object($settings) && !empty($settings->banner_path)) ? (string) $settings->banner_path : '';
$bannerLink = (is_object($settings) && !empty($settings->link_path)) ? (string) $settings->link_path : base_url('news');
$roleLabel = $isPartnerRole ? 'Partner' : 'Client';
?>
<style>
  @media (min-width: 769px) {
    .cc-home-role-mobile { display: block !important; }
    .cc-home-role-desktop { display: none !important; }
  }
  @media (max-width: 768px) {
    html, body {
      height: auto !important;
      min-height: 100vh !important;
      background: #F4F4F4 !important;
      padding: 0 !important;
      margin: 0 !important;
      overflow-x: hidden !important;
    }
    .cc-home-role-desktop,
    .main-header,
    .main-sidebar,
    .main-footer .icon-grid2,
    .floating-wrapper,
    .cc-secondary-bottom-nav {
      display: none !important;
    }
    /* Keep .main-footer renderable so #scanner-modal, #qrResultModal, #warningLocation work for scanQR() */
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
      background: #F4F4F4 !important;
      overflow: visible !important;
    }
  }
    .cc-home-role-mobile {
      display: block !important;
      width: 100%;
      max-width: 100%;
      margin: 0 auto;
      min-height: 100vh;
      background: linear-gradient(180deg, #FFFFFF 0px, #FFFFFF 411px, #F2F2F2 411px, #F2F2F2 100%);
      padding-bottom: 104px;
      position: relative;
      overflow-x: hidden;
      font-family: var(--cc-font-sans, 'Montserrat', sans-serif);
    }
    .cc-home-role-mobile *,
    .cc-home-role-mobile *::before,
    .cc-home-role-mobile *::after {
      box-sizing: border-box;
    }
    .cc-hm-hero {
      position: relative;
      width: 100%;
      height: 304px;
      background: #141926 url('<?php echo base_url("dist/img/figma/home_mountain_sunset.png"); ?>') center top / cover no-repeat;
      overflow: hidden;
    }
    .cc-hm-hero::after {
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
    .cc-hm-util-btn {
      position: absolute;
      top: 14px;
      right: 14px;
      z-index: 8;
      width: 34px;
      height: 34px;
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
    .cc-hm-util-dot {
      position: absolute;
      top: -3px;
      right: -3px;
      min-width: 16px;
      height: 16px;
      padding: 0 4px;
      border-radius: 99px;
      background: #E22528;
      color: #FFFFFF;
      font-size: 8.5px;
      font-weight: 700;
      line-height: 16px;
      text-align: center;
    }
    .cc-hm-avatar {
      position: absolute;
      object-fit: contain;
      z-index: 2;
      pointer-events: none;
      user-select: none;
    }
    .cc-hm-avatar.is-mascot {
      left: -4px;
      bottom: 18px;
      width: 192px;
      height: auto;
      object-fit: contain;
      object-position: bottom left;
      filter: drop-shadow(0 6px 14px rgba(15, 23, 42, 0.24));
    }
    .cc-hm-hero-right {
      position: relative;
      z-index: 4;
      padding: 66px 16px 0 0;
      display: flex;
      flex-direction: column;
      align-items: flex-end;
    }
    .cc-hm-brand-wrap {
      width: 100%;
      text-align: left;
      padding-left: min(176px, 44%);
      margin-bottom: 10px;
    }
    .cc-hm-brand-row {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 19px;
      font-weight: 800;
      font-style: italic;
      color: #FFFFFF;
      line-height: 1.1;
    }
    .cc-hm-brand-logo {
      width: 22px;
      height: 22px;
      object-fit: contain;
      display: block;
    }
    .cc-hm-brand-sub {
      font-size: 10.5px;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.92);
      margin-top: 2px;
    }
    .cc-hm-greet-card {
      width: min(232px, 59%);
      background: rgba(255, 255, 255, 0.90);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border-radius: 14px;
      padding: 12px 13px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.14);
      color: #111827;
      margin-bottom: 10px;
    }
    .cc-hm-greet-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 6px;
      margin-bottom: 4px;
    }
    .cc-hm-greet-name {
      font-size: 13.5px;
      font-weight: 800;
      color: #111827;
      line-height: 1.2;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
    .cc-hm-role-pill {
      flex-shrink: 0;
      padding: 2px 7px;
      border-radius: 999px;
      background: #FFF1F2;
      color: #BD0306;
      font-size: 8.5px;
      font-weight: 700;
    }
    .cc-hm-greet-quote {
      font-size: 9.5px;
      line-height: 1.38;
      color: #374151;
      margin: 0;
    }
    .cc-hm-hero-cta {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      min-width: 112px;
      height: 30px;
      padding: 0 14px;
      border-radius: 10px;
      background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%);
      color: #FFFFFF !important;
      font-size: 11px;
      font-weight: 700;
      text-decoration: none !important;
      box-shadow: 0 4px 12px rgba(189, 3, 6, 0.34);
    }

    /* Floating White 8-Menu Card (Matches Home_connect_ai.php 4x2 grid) */
    .cc-hm-menu-card {
      position: relative;
      z-index: 5;
      margin: -22px 16px 14px;
      background: #FFFFFF;
      border-radius: 18px;
      padding: 18px 10px 14px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    .cc-hm-menu-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      row-gap: 14px;
      column-gap: 4px;
    }
    .cc-hm-menu-item {
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      text-decoration: none !important;
      color: #000000;
    }
    .cc-hm-menu-circle {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: var(--cc-grad-pill, linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%));
      display: flex;
      align-items: center;
      justify-content: center;
      color: #FFFFFF;
      margin-bottom: 5px;
    }
    .cc-hm-menu-item.is-primary .cc-hm-menu-circle {
      background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%);
    }
    .cc-hm-menu-item.is-locked .cc-hm-menu-circle {
      background: #C4C4C4;
    }
    .cc-hm-lock-pill {
      position: absolute;
      top: -3px;
      right: 12px;
      z-index: 2;
      width: 15px;
      height: 15px;
      border-radius: 50%;
      background: #FFF1F2;
      border: 1px solid #FECDD3;
      color: #D11619;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .cc-hm-menu-label {
      font-size: 10px;
      font-weight: 600;
      line-height: 1.15;
      color: #111827;
      max-width: 82px;
    }

    /* Red Mountain Summary Banner (Matches My Performance on Advisor Beranda) */
    .cc-hm-perf-card {
      position: relative;
      margin: 0 16px 14px;
      border-radius: 14px;
      overflow: hidden;
      background-color: #7A0406;
      background-image: url('<?php echo base_url("dist/img/figma/home_perf_red_mountain.png"); ?>');
      background-position: center 55%;
      background-size: 115% 162%;
      background-repeat: no-repeat;
      padding: 15px 16px;
      color: #FFFFFF;
    }
    .cc-hm-perf-card::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(88.69deg, rgba(143, 6, 6, 0.22) 0.34%, rgba(194, 0, 0, 0.28) 101.33%);
      pointer-events: none;
    }
    .cc-hm-perf-inner { position: relative; z-index: 2; }
    .cc-hm-perf-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 12px;
    }
    .cc-hm-perf-title {
      font-size: 15px;
      font-weight: 700;
      color: #FFFFFF;
      line-height: 1.15;
    }
    .cc-hm-perf-sub {
      font-size: 9px;
      color: rgba(255, 255, 255, 0.88);
      margin-top: 2px;
    }
    .cc-hm-perf-btn {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 4px 10px;
      border-radius: 999px;
      border: 1px solid rgba(255, 255, 255, 0.72);
      background: rgba(255, 255, 255, 0.12);
      color: #FFFFFF !important;
      font-size: 10px;
      font-weight: 600;
      text-decoration: none !important;
      white-space: nowrap;
    }
    .cc-hm-kpi-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 8px;
    }
    .cc-hm-kpi-lbl {
      font-size: 9.5px;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.88);
      margin-bottom: 2px;
    }
    .cc-hm-kpi-val {
      font-size: 20px;
      font-weight: 800;
      color: #FFFFFF;
      line-height: 1.1;
    }
    .cc-hm-limit-note {
      margin-top: 10px;
      padding-top: 8px;
      border-top: 1px solid rgba(255, 255, 255, 0.22);
      font-size: 9.5px;
      color: rgba(255, 255, 255, 0.92);
      line-height: 1.4;
    }

    /* Figma White Section Card (Upcoming Event) */
    .cc-hm-sec-card {
      margin: 0 16px 14px;
      background: #FFFFFF;
      border-radius: 16px;
      padding: 15px 15px 16px;
      box-shadow: 0 3px 14px rgba(0, 0, 0, 0.06);
    }
    .cc-hm-sec-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 12px;
    }
    .cc-hm-sec-title {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      font-size: 15px;
      font-weight: 800;
      color: #111827;
    }
    .cc-hm-sec-more {
      display: inline-flex;
      align-items: center;
      gap: 3px;
      padding: 4px 11px;
      border-radius: 999px;
      border: 1px solid #D11619;
      color: #D11619 !important;
      font-size: 10px;
      font-weight: 700;
      text-decoration: none !important;
    }
    .cc-hm-event-banner {
      display: block;
      border-radius: 12px;
      overflow: hidden;
      border: 1px solid #F1F5F9;
    }
    .cc-hm-event-banner img {
      width: 100%;
      height: auto;
      display: block;
    }

    /* Utility Drawer (Matches Home_connect_ai.php) */
    .cc-hm-drawer-bg {
      display: none;
      position: fixed;
      inset: 0;
      z-index: 1200;
      background: rgba(15, 23, 42, 0.52);
      align-items: flex-end;
      justify-content: center;
    }
    .cc-hm-drawer-bg.open { display: flex; }
    .cc-hm-drawer {
      width: 100%;
      max-width: min(100%, 560px);
      background: #FFFFFF;
      border-radius: 22px 22px 0 0;
      padding: 18px 18px 26px;
      box-shadow: 0 -10px 34px rgba(0, 0, 0, 0.22);
    }
    .cc-hm-drawer-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 14px;
    }
    .cc-hm-drawer-title {
      font-size: 15px;
      font-weight: 800;
      color: #111827;
    }
    .cc-hm-drawer-close {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      border: 0;
      background: #F3F4F6;
      color: #111827;
      font-size: 18px;
      line-height: 1;
      cursor: pointer;
    }
    .cc-hm-drawer-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px;
    }
    .cc-hm-drawer-link {
      display: flex;
      align-items: center;
      gap: 9px;
      padding: 11px 12px;
      border-radius: 12px;
      background: #F8FAFC;
      border: 1px solid #E5E7EB;
      color: #111827 !important;
      font-size: 12px;
      font-weight: 700;
      text-decoration: none !important;
    }
    .cc-hm-drawer-link.is-danger {
      background: #FFF1F2;
      border-color: #FECDD3;
      color: #BD0306 !important;
    }
</style>

<div class="cc-home-role-mobile cc-mobile-shell">
  <!-- Hero Sunset Mountain + Zoomed Avatar (Matches Advisor Beranda) -->
  <header class="cc-hm-hero">
    <button type="button" class="cc-hm-util-btn" id="btnOpenRoleUtil" aria-label="Menu Akun & Utilitas">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
        <path d="M4 7h16M4 12h16M4 17h16"/>
      </svg>
      <?php if ($unreadCount > 0): ?>
        <span class="cc-hm-util-dot"><?php echo htmlspecialchars($unreadBadge, ENT_QUOTES, 'UTF-8'); ?></span>
      <?php endif; ?>
    </button>

    <img src="<?php echo base_url('dist/img/figma/home_connect_ai_mascot.png'); ?>" alt="Connect AI Mascot" class="cc-hm-avatar is-mascot">

    <div class="cc-hm-hero-right">
      <div class="cc-hm-brand-wrap">
        <div class="cc-hm-brand-row">
          <img src="<?php echo base_url('dist/img/logo_white.png'); ?>" alt="Connect" class="cc-hm-brand-logo">
          <span>CONNECT</span>
        </div>
        <div class="cc-hm-brand-sub">Your Growth Companion in Connect</div>
      </div>

      <div class="cc-hm-greet-card">
        <div class="cc-hm-greet-top">
          <span class="cc-hm-greet-name">Hi, <?php echo htmlspecialchars($uName, ENT_QUOTES, 'UTF-8'); ?>!</span>
          <span class="cc-hm-role-pill"><?php echo htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        <p class="cc-hm-greet-quote">Financial freedom is a mental, emotional and educational process.</p>
      </div>

      <?php if ($isPartnerRole): ?>
        <a href="<?php echo base_url('poin'); ?>" class="cc-hm-hero-cta">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
          <span><?php echo number_format($uPoin); ?> Hustle Point</span>
        </a>
      <?php else: ?>
        <a href="<?php echo base_url('partnership'); ?>" class="cc-hm-hero-cta">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
          <span>Join Us &bull; Gain Rewards</span>
        </a>
      <?php endif; ?>
    </div>
  </header>

  <!-- Floating White 8-Menu Card (EXACT Current Buttons & Permissions for Partner / Client) -->
  <section class="cc-hm-menu-card" aria-label="Menu Utama">
    <div class="cc-hm-menu-grid">
      <a id="mob-mn-finansial" class="cc-hm-menu-item is-primary" href="<?php echo base_url('checkfin'); ?>">
        <span class="cc-hm-menu-circle">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/>
            <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/>
          </svg>
        </span>
        <span class="cc-hm-menu-label">Financial<br>Check</span>
      </a>

      <a id="mob-mn-assessment" class="cc-hm-menu-item" href="<?php echo base_url('Assessment'); ?>">
        <span class="cc-hm-menu-circle">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h4"/>
          </svg>
        </span>
        <span class="cc-hm-menu-label">Work Life<br>Assessment</span>
      </a>

      <a id="mob-mn-review" class="cc-hm-menu-item" href="<?php echo base_url('polis'); ?>">
        <span class="cc-hm-menu-circle">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 14l2 2 4-4"/>
          </svg>
        </span>
        <span class="cc-hm-menu-label">Policy<br>Review</span>
      </a>

      <?php if ($isPartnerRole): ?>
        <a id="mob-mn-redeem" class="cc-hm-menu-item" href="<?php echo base_url('prize/redeem'); ?>">
          <span class="cc-hm-menu-circle">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/>
              <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>
            </svg>
          </span>
          <span class="cc-hm-menu-label">Redeem<br>Reward</span>
        </a>
      <?php else: ?>
        <a id="mob-mn-redeem" class="cc-hm-menu-item is-locked mnstar" href="javascript:void(0)" data-href="<?php echo base_url('prize/redeem'); ?>">
          <span class="cc-hm-lock-pill" aria-hidden="true"><svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
          <span class="cc-hm-menu-circle">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/>
            </svg>
          </span>
          <span class="cc-hm-menu-label">Redeem<br>Reward</span>
        </a>
      <?php endif; ?>

      <a id="mob-mn-hype" class="cc-hm-menu-item" href="<?php echo base_url('news'); ?>">
        <span class="cc-hm-menu-circle">
          <svg width="19" height="19" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
            <path d="M8 16c3.314 0 6-2 6-5.5 0-1.5-.5-4-2.5-6 .25 1.5-1.25 2-1.25 2C11 4 9 .5 6 0c.357 2 .5 4-2 6-1.25 1-2 2.729-2 4.5C2 14 4.686 16 8 16"/>
          </svg>
        </span>
        <span class="cc-hm-menu-label">Join The<br>Hype</span>
      </a>

      <?php if ($isPartnerRole): ?>
        <a id="mob-mn-bingo" class="cc-hm-menu-item" href="<?php echo base_url('productivity?tab=bingo&hide=1'); ?>">
          <span class="cc-hm-menu-circle">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M12 2.4l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.2 6.2 20.3l1.1-6.5-4.7-4.6 6.5-.9L12 2.4z"/>
            </svg>
          </span>
          <span class="cc-hm-menu-label">Bingo</span>
        </a>

        <a id="mob-mn-connections" class="cc-hm-menu-item" href="<?php echo base_url('productivity?tab=p10000&hide=1'); ?>">
          <span class="cc-hm-menu-circle">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <circle cx="9" cy="8" r="3.5"/><path d="M2.5 19.5c0-3.2 2.9-5.2 6.5-5.2s6.5 2 6.5 5.2V21h-13v-1.5z"/>
              <circle cx="17.5" cy="9" r="2.7"/><path d="M16.4 14.7c2.6.4 5.1 2 5.1 4.8V21h-4.1v-1.5c0-1.9-.6-3.5-1.8-4.7.3-.1.5-.1.8-.1z"/>
            </svg>
          </span>
          <span class="cc-hm-menu-label">Connections</span>
        </a>

        <a id="mob-mn-more" class="cc-hm-menu-item" href="<?php echo base_url('productivity/mobile'); ?>">
          <span class="cc-hm-menu-circle">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <circle cx="6" cy="12" r="2.2"/><circle cx="12" cy="12" r="2.2"/><circle cx="18" cy="12" r="2.2"/>
            </svg>
          </span>
          <span class="cc-hm-menu-label">More</span>
        </a>
      <?php else: ?>
        <a id="mob-mn-bingo" class="cc-hm-menu-item is-locked mnstar" href="javascript:void(0)" data-href="<?php echo base_url('productivity?tab=bingo&hide=1'); ?>">
          <span class="cc-hm-lock-pill" aria-hidden="true"><svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
          <span class="cc-hm-menu-circle">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M12 2.4l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.2 6.2 20.3l1.1-6.5-4.7-4.6 6.5-.9L12 2.4z"/>
            </svg>
          </span>
          <span class="cc-hm-menu-label">Bingo</span>
        </a>

        <a id="mob-mn-connections" class="cc-hm-menu-item is-locked mnstar" href="javascript:void(0)" data-href="<?php echo base_url('productivity?tab=p10000&hide=1'); ?>">
          <span class="cc-hm-lock-pill" aria-hidden="true"><svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
          <span class="cc-hm-menu-circle">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <circle cx="9" cy="8" r="3.5"/><path d="M2.5 19.5c0-3.2 2.9-5.2 6.5-5.2s6.5 2 6.5 5.2V21h-13v-1.5z"/>
              <circle cx="17.5" cy="9" r="2.7"/><path d="M16.4 14.7c2.6.4 5.1 2 5.1 4.8V21h-4.1v-1.5c0-1.9-.6-3.5-1.8-4.7.3-.1.5-.1.8-.1z"/>
            </svg>
          </span>
          <span class="cc-hm-menu-label">Connections</span>
        </a>

        <a id="mob-mn-more" class="cc-hm-menu-item is-locked mnstar" href="javascript:void(0)" data-href="<?php echo base_url('productivity/mobile'); ?>">
          <span class="cc-hm-lock-pill" aria-hidden="true"><svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
          <span class="cc-hm-menu-circle">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <circle cx="6" cy="12" r="2.2"/><circle cx="12" cy="12" r="2.2"/><circle cx="18" cy="12" r="2.2"/>
            </svg>
          </span>
          <span class="cc-hm-menu-label">More</span>
        </a>
      <?php endif; ?>
    </div>
  </section>

  <!-- Red Mountain Summary Card (Real DB Stats per Role) -->
  <section class="cc-hm-perf-card" aria-label="Ringkasan Akun">
    <div class="cc-hm-perf-inner">
      <?php if ($isPartnerRole): ?>
        <div class="cc-hm-perf-top">
          <div>
            <div class="cc-hm-perf-title">My Summary</div>
            <div class="cc-hm-perf-sub">Ringkasan Aktivitas Partner</div>
          </div>
          <a href="<?php echo base_url('poin'); ?>" class="cc-hm-perf-btn">Lihat Poin &rsaquo;</a>
        </div>
        <div class="cc-hm-kpi-grid">
          <div>
            <div class="cc-hm-kpi-lbl">Jumlah Poin</div>
            <div class="cc-hm-kpi-val"><?php echo number_format($uPoin); ?></div>
          </div>
          <div>
            <div class="cc-hm-kpi-lbl">Referral</div>
            <div class="cc-hm-kpi-val"><?php echo number_format($uRefs); ?></div>
          </div>
          <div>
            <div class="cc-hm-kpi-lbl">Tukar Hadiah</div>
            <div class="cc-hm-kpi-val"><?php echo number_format($uReqs); ?></div>
          </div>
        </div>
      <?php else: ?>
        <div class="cc-hm-perf-top">
          <div>
            <div class="cc-hm-perf-title">Join Partnership</div>
            <div class="cc-hm-perf-sub">Buka akses penuh reward &amp; komunitas Connect</div>
          </div>
          <a href="<?php echo base_url('partnership'); ?>" class="cc-hm-perf-btn">Gabung &rsaquo;</a>
        </div>
        <div class="cc-hm-kpi-grid">
          <div>
            <div class="cc-hm-kpi-lbl">Limit Hari Ini</div>
            <div class="cc-hm-kpi-val"><?php echo number_format($dailyPts); ?></div>
          </div>
          <div>
            <div class="cc-hm-kpi-lbl">Limit Minggu</div>
            <div class="cc-hm-kpi-val"><?php echo number_format($weeklyPts); ?></div>
          </div>
          <div>
            <div class="cc-hm-kpi-lbl">Status</div>
            <div class="cc-hm-kpi-val" style="font-size:15px;padding-top:3px;"><?php echo htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8'); ?></div>
          </div>
        </div>
      <?php endif; ?>

      <?php if ($dailyLimitCfg > 0 || $weeklyLimitCfg > 0): ?>
        <div class="cc-hm-limit-note">
          <?php if ($dailyLimitCfg > 0): ?>
            Market research point hari ini: <strong><?php echo number_format($dailyPts); ?></strong> pts.
          <?php endif; ?>
          <?php if ($weeklyLimitCfg > 0): ?>
            Minggu ini: <strong><?php echo number_format($weeklyPts); ?></strong> pts.
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- Upcoming Event Card (Exact Current Event Banner from DB Settings) -->
  <?php if ($bannerPath !== ''): ?>
  <section class="cc-hm-sec-card" aria-label="Upcoming Event">
    <div class="cc-hm-sec-head">
      <div class="cc-hm-sec-title">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="#D11619" aria-hidden="true">
          <path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V10h14v10z"/>
        </svg>
        <span>Upcoming Event</span>
      </div>
      <a href="<?php echo base_url('news'); ?>" class="cc-hm-sec-more">See All &rsaquo;</a>
    </div>
    <a href="<?php echo htmlspecialchars($bannerLink, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="cc-hm-event-banner">
      <img src="<?php echo base_url('backend/uploads/attachment/' . $bannerPath); ?>" alt="Upcoming Event">
    </a>
  </section>
  <?php endif; ?>

  <?php $cc_active_nav = 'beranda'; $cc_ai_modal_trigger = false; include APPPATH . 'views/includes/cc_bottom_nav.php'; ?>
</div>

<!-- Mobile Utility Drawer -->
<div class="cc-hm-drawer-bg" id="ccRoleUtilDrawer" aria-hidden="true">
  <div class="cc-hm-drawer">
    <div class="cc-hm-drawer-head">
      <div class="cc-hm-drawer-title">Menu &amp; Akun</div>
      <button type="button" class="cc-hm-drawer-close" id="btnCloseRoleUtil" aria-label="Tutup">&times;</button>
    </div>
    <div class="cc-hm-drawer-grid">
      <a href="<?php echo base_url('notif'); ?>" class="cc-hm-drawer-link">Notifikasi<?php if ($unreadCount > 0): ?> (<?php echo $unreadCount; ?>)<?php endif; ?></a>
      <a href="<?php echo base_url('klaim'); ?>" class="cc-hm-drawer-link">Klaim Support</a>
      <?php if ($isPartnerRole): ?>
        <a href="<?php echo base_url('referral'); ?>" class="cc-hm-drawer-link">Jumlah Referral</a>
        <a href="<?php echo base_url('prize/redeem'); ?>" class="cc-hm-drawer-link">Redeem Reward</a>
      <?php else: ?>
        <a href="<?php echo base_url('partnership'); ?>" class="cc-hm-drawer-link">Partnership</a>
        <a href="<?php echo base_url('news'); ?>" class="cc-hm-drawer-link">Join The Hype</a>
      <?php endif; ?>
      <a href="<?php echo base_url('home/profile'); ?>" class="cc-hm-drawer-link">Profil Saya</a>
      <a href="<?php echo base_url('home/changepass'); ?>" class="cc-hm-drawer-link">Ubah Password</a>
      <a href="<?php echo base_url('home/logout'); ?>" class="cc-hm-drawer-link is-danger" style="grid-column:span 2;justify-content:center;">Logout</a>
    </div>
  </div>
</div>

<script>
(function(){
  var openBtn = document.getElementById('btnOpenRoleUtil');
  var closeBtn = document.getElementById('btnCloseRoleUtil');
  var drawer = document.getElementById('ccRoleUtilDrawer');
  if (openBtn && drawer) {
    openBtn.addEventListener('click', function(){ drawer.classList.add('open'); drawer.setAttribute('aria-hidden', 'false'); });
  }
  if (closeBtn && drawer) {
    closeBtn.addEventListener('click', function(){ drawer.classList.remove('open'); drawer.setAttribute('aria-hidden', 'true'); });
  }
  if (drawer) {
    drawer.addEventListener('click', function(e){ if (e.target === drawer) { drawer.classList.remove('open'); drawer.setAttribute('aria-hidden', 'true'); } });
  }
})();
</script>
