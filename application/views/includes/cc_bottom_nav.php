<?php
/**
 * Shared Figma 5-Tab Bottom Navigation Bar.
 * Exact Figma measurements:
 * - Bar bg: #FFFFFF, shadow: 0 -14px 44.8px -4px rgba(0,0,0,0.15)
 * - Center elevated FAB: 68x68 #B20000 outer ring (NO box-shadow), 56x56 #FFFFFF inner circle
 * - IMPORTANT (DO NOT OVERWRITE): FAB MUST stay in flex-column flow (position: relative, negative margin-top)
 *   above .cc-nav-center-label and .cc-bottom-nav-wrap MUST use min-height: calc(70px + env(safe-area-inset-bottom))
 *   instead of fixed height: 76px so real Android 15 / iOS safe-area insets and OS font scaling NEVER crush icons
 *   to the top edge or make the red FAB overlap the "Scan QR" text.
 * - All 5 labels aligned on the exact same horizontal bottom baseline (Inter Regular 400 8px)
 * - Stakeholder mandate: center FAB stays Scan QR across ALL roles (Advisor, Partner, Client)
 *   and never changes to Connect AI; slot 5 is Profile (home/profile) across ALL roles.
 *
 * Expected optional variables:
 *   $cc_active_nav ('beranda' | 'training' | 'scanqr' | 'milestone' | 'profile')
 */
$cc_active = isset($cc_active_nav) ? $cc_active_nav : 'beranda';

$cc_center_href = base_url('home?open_scan=1');
$cc_center_cls = 'js-cc-scan-qr';
$cc_center_label = 'Scan QR';
$cc_center_onclick = "if(typeof scanQR==='function'){event.preventDefault();scanQR();}";

$cc_slot5_href = base_url('home/profile');
$cc_slot5_label = 'Profile';
?>
<nav class="cc-bottom-nav-wrap" aria-label="Navigasi Utama">
  <a href="<?php echo base_url('home'); ?>" class="cc-nav-item <?php echo $cc_active === 'beranda' ? 'active' : ''; ?>" data-nav="beranda">
    <svg width="23" height="22" viewBox="0 0 28 24" fill="currentColor" aria-hidden="true">
      <path d="M14 1.5L1.5 12h3.5v10.5h6.5V16h5v6.5H23V12h3.5L14 1.5z"/>
    </svg>
    <span>Beranda</span>
  </a>

  <a href="<?php echo base_url('home/timeline'); ?>" class="cc-nav-item <?php echo $cc_active === 'training' ? 'active' : ''; ?>" data-nav="training">
    <svg width="24" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/>
      <path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
    </svg>
    <span>Training</span>
  </a>

  <a href="<?php echo $cc_center_href; ?>"
     class="cc-nav-center-slot <?php echo $cc_center_cls; ?>"
     data-nav="scanqr"
     onclick="<?php echo $cc_center_onclick; ?>"
     aria-label="<?php echo htmlspecialchars($cc_center_label, ENT_QUOTES, 'UTF-8'); ?>">
    <span class="cc-nav-center-fab">
      <span class="cc-nav-center-inner">
        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="#BD0306" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3"/>
          <rect x="8" y="8" width="3" height="3" fill="#BD0306" stroke="none"/>
          <rect x="13" y="8" width="3" height="3" fill="#BD0306" stroke="none"/>
          <rect x="8" y="13" width="3" height="3" fill="#BD0306" stroke="none"/>
          <rect x="13" y="13" width="3" height="3" fill="#BD0306" stroke="none"/>
        </svg>
      </span>
    </span>
    <span class="cc-nav-center-label"><?php echo htmlspecialchars($cc_center_label, ENT_QUOTES, 'UTF-8'); ?></span>
  </a>

  <a href="<?php echo base_url('quest/milestone'); ?>" class="cc-nav-item <?php echo $cc_active === 'milestone' ? 'active' : ''; ?>" data-nav="milestone">
    <svg width="26" height="22" viewBox="0 0 27 22" fill="currentColor" aria-hidden="true">
      <circle cx="19.2" cy="4.2" r="2.3"/>
      <path d="M16.4 8.2c0-.9.7-1.6 1.6-1.6h2.4c.9 0 1.6.7 1.6 1.6v4.6h-1.4v6.6h-2.8v-6.6h-1.4V8.2z"/>
      <path d="M2.2 3.2h9.2c2.1 0 3.5 1.1 3.5 2.7 0 1.4-1.1 2.4-2.8 2.9l-3.6 1c-.9.25-1.3.7-1.3 1.35 0 .75.65 1.25 1.9 1.25h4.3c.7 0 1.2.5 1.2 1.2v.4c0 .7-.5 1.2-1.2 1.2H8.4c-2.6 0-4.4-1.4-4.4-3.5 0-1.9 1.3-3.2 3.7-3.8l3.2-.85c.8-.2 1.2-.55 1.2-.95 0-.5-.5-.85-1.5-.85H2.2a1.05 1.05 0 0 1 0-2.1z"/>
      <path d="M10.4 17.6h5.4c.6 0 1.1.45 1.1 1.05S16.4 19.7 15.8 19.7h-5.4c-.6 0-1.1-.45-1.1-1.05s.5-1.05 1.1-1.05z"/>
    </svg>
    <span>Milestone</span>
  </a>

  <a href="<?php echo $cc_slot5_href; ?>" class="cc-nav-item <?php echo ($cc_active === 'profile' || $cc_active === 'invite') ? 'active' : ''; ?>" data-nav="profile">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <circle cx="12" cy="8" r="4"/>
      <path d="M4.5 19.5c0-3.6 3.4-5.8 7.5-5.8s7.5 2.2 7.5 5.8V21h-15v-1.5z"/>
    </svg>
    <span><?php echo htmlspecialchars($cc_slot5_label, ENT_QUOTES, 'UTF-8'); ?></span>
  </a>
</nav>
<script>
(function () {
  /* Android 15 / One UI 7 (e.g. Samsung Z Fold 5) 3-button nav WebViews often report
     48px env(safe-area-inset-bottom) even when already seated above the black nav bar. */
  if (/Android/i.test(navigator.userAgent || '')) {
    document.documentElement.style.setProperty('--cc-nav-safe-bottom', '0px');
  }
})();
</script>
