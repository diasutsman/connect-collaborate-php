<?php
if (!function_exists('cc_job_icon_svg')) {
    include_once APPPATH . 'helpers/cc_ui_icons_helper.php';
}
$empName = isset($profile['employee_name']) && trim((string) $profile['employee_name']) !== ''
    ? (string) $profile['employee_name']
    : (isset($profile['user']['employee_name']) && trim((string) $profile['user']['employee_name']) !== ''
        ? (string) $profile['user']['employee_name'] : 'Advisor');
$rawSex = strtoupper(trim((string) ($profile['sex'] ?? ($profile['user']['Sex'] ?? 'M'))));
$isFemale = in_array($rawSex, array('F', 'P', 'FEMALE', 'PEREMPUAN', 'WANITA'), true);
$xpCurFmt = number_format((int) ($profile['xp_cur'] ?? 0), 0, ',', '.');
$xpMaxFmt = number_format((int) ($profile['xp_max'] ?? 1000), 0, ',', '.');
$xpPct = max(0, min(100, (int) ($profile['xp_pct'] ?? 0)));
$level = max(1, (int) ($profile['level'] ?? 1));
$coreHabits = isset($habits['core']) && is_array($habits['core']) ? $habits['core'] : array();
$customHabits = isset($habits['custom']) && is_array($habits['custom']) ? $habits['custom'] : array();
$days = array('M', 'T', 'W', 'T', 'F', 'S', 'S');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?php echo APP_NAME; ?> | GrowthHub</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
  <style>
    .gh-hero {
      position: relative;
      height: 395px;
      background: url('<?php echo base_url("dist/img/figma/home_mountain_sunset.png"); ?>') 62% 58% / cover no-repeat;
      overflow: hidden;
    }
    .gh-hero::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(226,222,250,0.92) 0%, rgba(244,234,252,0.58) 28%, rgba(255,255,255,0.06) 54%, rgba(24,32,62,0.22) 100%);
      pointer-events: none;
      z-index: 1;
    }
    .gh-hero-top {
      position: relative;
      z-index: 4;
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 20px 20px 0;
    }
    .gh-desktop-brand-logo { display: none; }
    .gh-hero-char {
      position: absolute;
      left: -14px;
      bottom: 0;
      width: auto;
      height: 316px;
      object-fit: contain;
      object-position: bottom left;
      z-index: 2;
      pointer-events: none;
    }
    .gh-hero-char.is-female {
      left: -14px;
      height: 316px;
    }
    .gh-hero-info {
      position: absolute;
      right: 18px;
      bottom: 52px;
      z-index: 4;
      width: 190px;
      text-align: left;
    }
    .gh-level-pill {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 4px;
      min-width: 75px;
      height: 26px;
      padding: 0 12px;
      border-radius: 17px;
      background: #000000;
      border: 1px solid #F5B801;
      color: #FFFFFF;
      font-size: 12px;
      font-weight: 700;
      line-height: 1;
      margin-bottom: 7px;
    }
    .gh-level-pill span {
      color: #F4B801;
      font-weight: 700;
    }
    .gh-user-name {
      font-size: 20px;
      font-weight: 700;
      color: #FFFFFF;
      line-height: 19px;
      margin: 0;
      word-break: break-word;
    }
    .gh-user-role {
      font-size: 10px;
      font-weight: 400;
      color: #FFFFFF;
      line-height: 1.3;
      margin: 3px 0 10px;
    }
    .gh-xp-label {
      font-size: 10px;
      font-weight: 600;
      color: #FFFFFF;
      text-align: right;
      margin-bottom: 4px;
    }
    .gh-xp-track {
      width: 100%;
      height: 11px;
      border-radius: 19px;
      background: #D9D9D9;
      overflow: hidden;
    }
    .gh-xp-fill {
      height: 100%;
      border-radius: 19px;
      background: #EDA200;
    }
    .gh-subnav-wrap {
      position: relative;
      z-index: 6;
      margin: -30px 16px 14px;
      background: #FFFFFF;
      border-radius: 15px;
      padding: 10px 6px;
      box-shadow: var(--cc-shadow-soft);
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 4px;
    }
    .gh-subnav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 4px;
      text-decoration: none;
      color: #000000;
    }
    .gh-subnav-circle {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #A4A4A4;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #FFFFFF;
    }
    .gh-subnav-item.active .gh-subnav-circle {
      background: var(--cc-grad-pill);
    }
    .gh-subnav-label {
      font-size: 10px;
      font-weight: 600;
      text-align: center;
      line-height: 1.1;
    }
    .gh-section { padding: 0 16px; }
    .gh-habit-list { display: flex; flex-direction: column; gap: 12px; }
    .gh-habit-icon {
      width: 46px;
      height: 44px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--cc-red-icon);
      flex-shrink: 0;
    }
    .gh-habit-body { flex: 1; min-width: 0; }
    .gh-habit-title { font-size: 15px; font-weight: 700; color: #000000; line-height: 1.25; margin: 0 0 3px; }
    .gh-habit-sub { font-size: 12px; font-weight: 400; color: #000000; line-height: 1.3; margin: 0; }
    .gh-check-btn {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      border: 2px solid #000000;
      background: transparent;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      cursor: pointer;
      padding: 0;
      transition: background 0.16s ease, border-color 0.16s ease;
    }
    .gh-check-btn.done {
      border-color: var(--cc-green-check);
      background: var(--cc-green-check);
      color: #FFFFFF;
    }
    .gh-check-btn.is-auto-go {
      border-color: #D50200;
      background: #FFF1F2;
      color: #D50200;
      text-decoration: none;
    }
    .gh-check-btn.is-auto-go:hover {
      background: #D50200;
      color: #FFFFFF;
    }
    .gh-check-btn.is-auto-done {
      cursor: pointer;
    }
    .gh-toast {
      position: fixed;
      left: 50%;
      bottom: 104px;
      transform: translateX(-50%) translateY(14px);
      background: #14532D;
      border: 1px solid rgba(134, 239, 172, 0.35);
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
    .gh-toast.is-visible {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
      pointer-events: auto;
      cursor: pointer;
    }
    .gh-auto-pill {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      margin-top: 5px;
      padding: 2px 8px;
      border-radius: 99px;
      font-size: 10px;
      font-weight: 700;
      background: #FFF1F2;
      color: #BD0306;
    }
    .gh-auto-pill.done {
      background: #EAF6EC;
      color: #2E7D32;
    }
    .gh-custom-card {
      margin: 18px 16px 0;
      background: #FFFFFF;
      border-radius: 22px;
      padding: 18px 14px 16px;
      box-shadow: none;
    }
    .gh-custom-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
      gap: 6px;
    }
    .gh-custom-head-left {
      display: flex;
      align-items: center;
      gap: 8px;
      min-width: 0;
    }
    .gh-custom-title {
      font-size: 20px;
      font-weight: 700;
      color: #000000;
      margin: 0;
      white-space: nowrap;
    }
    .gh-custom-pill {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 82px;
      height: 28px;
      padding: 0 12px;
      border-radius: 26px;
      background: #FFECEC;
      color: #E22528;
      font-size: 15px;
      font-weight: 700;
      line-height: 1;
      flex-shrink: 0;
    }
    .gh-custom-all {
      font-size: 12px;
      font-weight: 700;
      color: #000000;
      display: inline-flex;
      align-items: center;
      gap: 2px;
      white-space: nowrap;
      flex-shrink: 0;
    }
    .gh-matrix-head, .gh-matrix-row {
      display: grid;
      grid-template-columns: 128px repeat(7, 1fr);
      align-items: center;
      gap: 4px;
    }
    .gh-matrix-head {
      margin-bottom: 10px;
      text-align: center;
      font-size: 12px;
      font-weight: 700;
      color: #000000;
    }
    .gh-matrix-row {
      padding: 9px 0;
    }
    .gh-matrix-name {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 12px;
      font-weight: 700;
      color: #000000;
      min-width: 0;
    }
    .gh-matrix-icon {
      width: 34px;
      height: 34px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .gh-matrix-name span.gh-matrix-label {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .gh-day-btn {
      width: 17px;
      height: 17px;
      margin: 0 auto;
      border-radius: 50%;
      border: 1px solid #000000;
      background: transparent;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0;
      cursor: pointer;
      transition: background 0.14s ease, border-color 0.14s ease;
    }
    .gh-day-btn.done {
      border-color: var(--cc-green-check);
      background: var(--cc-green-check);
      color: #FFFFFF;
    }
    .gh-empty-custom {
      text-align: center;
      font-size: 12px;
      color: #646464;
      padding: 14px 8px;
    }
    @media (prefers-reduced-motion: reduce) {
      .gh-check-btn, .gh-day-btn { transition: none; }
    }
  </style>
</head>
<body class="hold-transition sidebar-mini cc-figma-body">
<?php include APPPATH . 'views/includes/cc_desktop_shell_start.php'; ?>
<div class="cc-app cc-bg-soft cc-has-nav">
  <!-- Hero Banner -->
  <header class="gh-hero">
    <div class="gh-hero-top">
      <a href="<?php echo base_url('home'); ?>" class="cc-back-btn gh-mobile-back-btn" aria-label="Kembali ke Beranda">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
      </a>
      <img src="<?php echo base_url('dist/img/logo_red.png'); ?>" alt="GrowthHub" class="cc-brand-logo-tri gh-desktop-brand-logo">
      <div>
        <h1 class="cc-brand-title">Growth<span class="accent">Hub</span></h1>
        <p class="cc-brand-subtitle">Your Growth Journey in Connect</p>
      </div>
    </div>

    <?php if ($isFemale): ?>
      <img src="<?php echo base_url('dist/img/figma/growthhub_avatar_female.png?v=' . (int) @filemtime(FCPATH . 'dist/img/figma/growthhub_avatar_female.png')); ?>" alt="Growth Explorer" class="gh-hero-char is-female">
    <?php else: ?>
      <img src="<?php echo base_url('dist/img/figma/growthhub_avatar_male.png?v=' . (int) @filemtime(FCPATH . 'dist/img/figma/growthhub_avatar_male.png')); ?>" alt="Growth Explorer" class="gh-hero-char">
    <?php endif; ?>

    <div class="gh-hero-info">
      <div class="gh-level-pill">Level <span><?php echo $level; ?></span></div>
      <div class="gh-user-name"><?php echo htmlspecialchars($empName, ENT_QUOTES, 'UTF-8'); ?></div>
      <div class="gh-user-role">Growth Explorer</div>
      <div class="gh-xp-label">XP <?php echo $xpCurFmt; ?> / <?php echo $xpMaxFmt; ?></div>
      <div class="gh-xp-track">
        <div class="gh-xp-fill" style="width: <?php echo $xpPct; ?>%;"></div>
      </div>
    </div>
  </header>

  <!-- 5 Sub-Navigation Circles -->
  <nav class="gh-subnav-wrap" aria-label="Menu GrowthHub">
    <a href="<?php echo base_url('growthhub'); ?>" class="gh-subnav-item active">
      <span class="gh-subnav-circle">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="3" y="13" width="4" height="8" rx="1"/><rect x="10" y="9" width="4" height="12" rx="1"/><rect x="17" y="4" width="4" height="17" rx="1"/></svg>
      </span>
      <span class="gh-subnav-label">GrowthHub</span>
    </a>
    <a href="<?php echo base_url('growthhub/stats'); ?>" class="gh-subnav-item">
      <span class="gh-subnav-circle">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="8" stroke-dasharray="3 2"/><polygon points="10,8.5 16,12 10,15.5" fill="currentColor" stroke="none"/></svg>
      </span>
      <span class="gh-subnav-label">Stats</span>
    </a>
    <a href="<?php echo base_url('growthhub/job'); ?>" class="gh-subnav-item">
      <span class="gh-subnav-circle">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="6" y="4" width="12" height="16" rx="2"/><path d="M9 4V2h6v2"/><polygon points="10,10 15,12.5 10,15" fill="currentColor" stroke="none"/></svg>
      </span>
      <span class="gh-subnav-label">Job</span>
    </a>
    <a href="<?php echo base_url('quest'); ?>" class="gh-subnav-item">
      <span class="gh-subnav-circle">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 3v18h2v-7h12l-2.5-4L19 6H7V3H5z"/></svg>
      </span>
      <span class="gh-subnav-label">Quest</span>
    </a>
    <a href="<?php echo base_url('growthhub/townhall'); ?>" class="gh-subnav-item">
      <span class="gh-subnav-circle">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M10 4h4a2 2 0 0 1 2 2v1h4a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h4V6a2 2 0 0 1 2-2zm0 3h4V6h-4v1z"/></svg>
      </span>
      <span class="gh-subnav-label">Town Hall</span>
    </a>
  </nav>

  <!-- 4 Core Daily Habit Cards -->
  <section class="gh-section">
    <div class="gh-habit-list" id="ghCoreHabits">
      <?php foreach ($coreHabits as $h):
        $done = ((int) ($h['completed_today'] ?? 0) === 1);
        $hKey = (string) ($h['habit_key'] ?? '');
        $iconKey = (string) ($h['icon_key'] ?? 'robot');
        $isAuto = !empty($h['is_auto']);
        $trigLabel = (string) ($h['trigger_label'] ?? '');
        $targetCnt = max(1, (int) ($h['target_count'] ?? 1));
        $progCur = min($targetCnt, max(0, (int) ($h['progress_cur'] ?? 0)));
        $actionRel = trim((string) ($h['action_url'] ?? ''));
        $actionHref = $actionRel !== '' ? base_url($actionRel) : base_url('tryme');
        $hDoneMsg = (string) ($h['auto_done_message'] ?? 'Tugas hari ini sudah selesai!');
      ?>
      <div class="cc-card-ice" data-habit-card="<?php echo htmlspecialchars($hKey, ENT_QUOTES, 'UTF-8'); ?>" data-trigger="<?php echo htmlspecialchars((string) ($h['trigger_type'] ?? 'manual'), ENT_QUOTES, 'UTF-8'); ?>">
        <div class="gh-habit-icon">
          <?php if ($iconKey === 'people'): ?>
            <?php echo cc_icon_people_svg(44, '#D50200'); ?>
          <?php elseif ($iconKey === 'book'): ?>
            <?php echo cc_icon_open_book_svg(40, '#D50200'); ?>
          <?php elseif ($iconKey === 'chat'): ?>
            <svg width="42" height="38" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="1.9" stroke-linejoin="round" aria-hidden="true"><path d="M9.5 4C5.4 4 2 6.8 2 10.2c0 1.8.9 3.4 2.3 4.5L3 18.5l4.1-1.5c.8.2 1.6.3 2.4.3 4.1 0 7.5-2.8 7.5-6.2S13.6 4 9.5 4z"/><path d="M16.5 9.8c3.1.5 5.5 2.7 5.5 5.4 0 1.4-.7 2.7-1.8 3.6l1 2.8-3.2-1.1c.7.2-1.4.3-2.2.3-2.9 0-5.4-1.5-6.2-3.7"/></svg>
          <?php elseif ($iconKey === 'dumbbell'): ?>
            <?php echo cc_icon_dumbbell_svg(38, '#D50200'); ?>
          <?php elseif ($iconKey === 'meditation'): ?>
            <?php echo cc_icon_meditation_svg(38, '#D50200'); ?>
          <?php elseif ($iconKey === 'leaf'): ?>
            <?php echo cc_icon_leaf_svg(36, '#059203'); ?>
          <?php else: ?>
            <svg width="42" height="38" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="7" width="16" height="12" rx="3"/><line x1="12" y1="3" x2="12" y2="7"/><circle cx="12" cy="2.5" r="1.2" fill="#D50200"/><path d="M2 12h2M20 12h2M7.5 13h2l1-2 2 4 1-2h3"/></svg>
          <?php endif; ?>
        </div>
        <div class="gh-habit-body">
          <div class="gh-habit-title"><?php echo htmlspecialchars((string) ($h['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
          <div class="gh-habit-sub"><?php echo htmlspecialchars((string) ($h['subtitle'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
          <?php if ($isAuto): ?>
            <span class="gh-auto-pill <?php echo $done ? 'done' : ''; ?>">
              <?php echo htmlspecialchars($trigLabel, ENT_QUOTES, 'UTF-8'); ?><?php echo $targetCnt > 1 ? ' (' . $progCur . '/' . $targetCnt . ')' : ($done ? ' · Selesai' : ''); ?>
            </span>
          <?php endif; ?>
        </div>
        <?php if ($isAuto): ?>
          <?php if ($done): ?>
            <!-- IMPORTANT (DO NOT OVERWRITE): No HTML title attribute here so legacy jQuery UI tooltip never hijacks mobile taps -->
            <button type="button"
                    class="gh-check-btn done is-auto-done js-gh-auto-done"
                    data-key="<?php echo htmlspecialchars($hKey, ENT_QUOTES, 'UTF-8'); ?>"
                    data-done-msg="<?php echo htmlspecialchars($hDoneMsg, ENT_QUOTES, 'UTF-8'); ?>"
                    aria-label="Sudah selesai: <?php echo htmlspecialchars((string) ($h['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            </button>
          <?php else: ?>
            <!-- IMPORTANT (DO NOT OVERWRITE): No HTML title attribute here so tapping navigates directly without a pre-navigation tooltip box -->
            <a href="<?php echo htmlspecialchars($actionHref, ENT_QUOTES, 'UTF-8'); ?>"
               class="gh-check-btn is-auto-go"
               data-key="<?php echo htmlspecialchars($hKey, ENT_QUOTES, 'UTF-8'); ?>"
               aria-label="Mulai <?php echo htmlspecialchars((string) ($h['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
            </a>
          <?php endif; ?>
        <?php else: ?>
          <button type="button"
                  class="gh-check-btn <?php echo $done ? 'done' : ''; ?> js-toggle-core"
                  data-key="<?php echo htmlspecialchars($hKey, ENT_QUOTES, 'UTF-8'); ?>"
                  aria-pressed="<?php echo $done ? 'true' : 'false'; ?>"
                  aria-label="Tandai <?php echo htmlspecialchars((string) ($h['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
            <?php if ($done): ?>
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            <?php endif; ?>
          </button>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- My Habits Custom Weekly Matrix -->
  <section class="gh-custom-card">
    <div class="gh-custom-head">
      <div class="gh-custom-head-left">
        <?php echo cc_icon_leaf_svg(28, '#059203'); ?>
        <h2 class="gh-custom-title">My Habits</h2>
        <span class="gh-custom-pill">Custom</span>
      </div>
      <a href="<?php echo base_url('growthhub/stats?tab=detail'); ?>" class="gh-custom-all">Lihat semua &rsaquo;</a>
    </div>

    <div class="gh-matrix-head">
      <div></div>
      <?php foreach ($days as $d): ?><div><?php echo $d; ?></div><?php endforeach; ?>
    </div>

    <div id="ghCustomMatrix">
      <?php if (empty($customHabits)): ?>
        <div class="gh-empty-custom">Belum ada custom habit. Tambahkan habit pertama Anda di bawah.</div>
      <?php else: ?>
        <?php foreach ($customHabits as $ch):
          $mask = str_pad((string) ($ch['week_mask'] ?? '0000000'), 7, '0');
          $cKey = (string) ($ch['habit_key'] ?? '');
          $cIcon = (string) ($ch['icon_key'] ?? 'leaf');
        ?>
        <div class="gh-matrix-row" data-custom-row="<?php echo htmlspecialchars($cKey, ENT_QUOTES, 'UTF-8'); ?>">
          <div class="gh-matrix-name">
            <span class="gh-matrix-icon">
              <?php if ($cIcon === 'dumbbell'): ?>
                <?php echo cc_icon_dumbbell_svg(34, '#D50200'); ?>
              <?php elseif ($cIcon === 'book'): ?>
                <?php echo cc_icon_open_book_svg(34, '#D50200'); ?>
              <?php elseif ($cIcon === 'meditation'): ?>
                <?php echo cc_icon_meditation_svg(34, '#D50200'); ?>
              <?php else: ?>
                <?php echo cc_icon_leaf_svg(28, '#059203'); ?>
              <?php endif; ?>
            </span>
            <span class="gh-matrix-label"><?php echo htmlspecialchars((string) ($ch['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <?php for ($i = 0; $i < 7; $i++):
            $dDone = (isset($mask[$i]) && $mask[$i] === '1');
          ?>
          <button type="button"
                  class="gh-day-btn <?php echo $dDone ? 'done' : ''; ?> js-toggle-day"
                  data-key="<?php echo htmlspecialchars($cKey, ENT_QUOTES, 'UTF-8'); ?>"
                  data-day="<?php echo $i; ?>"
                  aria-pressed="<?php echo $dDone ? 'true' : 'false'; ?>"
                  aria-label="<?php echo htmlspecialchars((string) ($ch['title'] ?? '') . ' hari ' . $days[$i], ENT_QUOTES, 'UTF-8'); ?>">
            <?php if ($dDone): ?>
              <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            <?php endif; ?>
          </button>
          <?php endfor; ?>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div style="margin-top: 16px;">
      <button type="button" id="btnOpenAddHabit" class="cc-btn-red cc-btn-block">
        <span>Add Habit</span>
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      </button>
    </div>
  </section>

  <?php $cc_active_nav = 'growthhub'; include APPPATH . 'views/includes/footer.php'; ?>
</div>
<?php include APPPATH . 'views/includes/cc_desktop_shell_end.php'; ?>

<!-- Add Custom Habit Modal -->
<div class="cc-modal-backdrop" id="addHabitModal">
  <div class="cc-modal-sheet">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
      <h3 style="margin:0;font-size:18px;font-weight:800;">Tambah Custom Habit</h3>
      <button type="button" id="btnCloseAddHabit" style="border:0;background:#F2F2F2;width:32px;height:32px;border-radius:50%;font-size:18px;cursor:pointer;" aria-label="Tutup">&times;</button>
    </div>
    <form id="formAddHabit">
      <div class="cc-field-group">
        <label class="cc-field-label" for="habitTitleInput">Nama Habit</label>
        <input type="text" id="habitTitleInput" class="cc-input-pill" placeholder="Contoh: Journaling 10 menit" required maxlength="80">
      </div>
      <div class="cc-field-group">
        <label class="cc-field-label" for="habitIconSelect">Kategori Ikon</label>
        <div class="cc-select-wrap">
          <select id="habitIconSelect" class="cc-select-pill">
            <option value="dumbbell">Fitness / Workout</option>
            <option value="book">Reading / Learning</option>
            <option value="meditation">Mindfulness / Reflection</option>
          </select>
        </div>
      </div>
      <div id="addHabitError" style="display:none;margin-bottom:12px;padding:10px 12px;border-radius:12px;background:#FFF5F5;border:1px solid #FECACA;color:#B91C1C;font-size:12px;font-weight:600;"></div>
      <button type="submit" class="cc-btn-red cc-btn-block">Simpan Habit</button>
    </form>
  </div>
</div>

<script>
(function(){
  const BASE = <?php echo json_encode(base_url()); ?>;
  const CHECK_SVG = '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';
  const DAY_SVG = '<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';

  function fmtNumId(n) {
    return Number(n || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  function applyLiveProfile(prof) {
    if (!prof) return;
    const pill = document.querySelector('.gh-level-pill');
    const lbl = document.querySelector('.gh-xp-label');
    const fill = document.querySelector('.gh-xp-fill');
    if (pill) pill.innerHTML = 'Level <span>' + Number(prof.level || 1) + '</span>';
    if (lbl) lbl.textContent = 'XP ' + fmtNumId(prof.xp_cur) + ' / ' + fmtNumId(prof.xp_max);
    if (fill) fill.style.width = Math.max(0, Math.min(100, Number(prof.xp_pct || 0))) + '%';
  }

  let ghToastTimer = null;
  function showGhToast(message) {
    let toast = document.getElementById('ghAutoDoneToast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'ghAutoDoneToast';
      toast.className = 'gh-toast';
      toast.setAttribute('role', 'status');
      toast.setAttribute('aria-live', 'polite');
      toast.addEventListener('click', () => {
        toast.classList.remove('is-visible');
        if (ghToastTimer) clearTimeout(ghToastTimer);
      });
      document.body.appendChild(toast);
    }
    toast.textContent = message;
    toast.classList.add('is-visible');
    if (ghToastTimer) clearTimeout(ghToastTimer);
    ghToastTimer = setTimeout(() => { toast.classList.remove('is-visible'); }, 3000);
  }

  document.querySelectorAll('.js-gh-auto-done').forEach(btn => {
    btn.addEventListener('click', () => {
      showGhToast(btn.getAttribute('data-done-msg') || 'Tugas hari ini sudah selesai!');
    });
  });

  document.querySelectorAll('.js-toggle-core').forEach(btn => {
    btn.addEventListener('click', async () => {
      const fd = new FormData();
      fd.append('habit_key', btn.dataset.key);
      const r = await fetch(BASE + 'growthhub/toggle_habit', { method: 'POST', body: fd, credentials: 'same-origin' });
      const j = await r.json();
      if (j.ok) {
        const done = Number(j.completed_today) === 1;
        btn.classList.toggle('done', done);
        btn.setAttribute('aria-pressed', done ? 'true' : 'false');
        btn.innerHTML = done ? CHECK_SVG : '';
        if (j.profile) applyLiveProfile(j.profile);
      }
    });
  });

  function bindDayButtons(root) {
    root.querySelectorAll('.js-toggle-day').forEach(btn => {
      btn.addEventListener('click', async () => {
        const fd = new FormData();
        fd.append('habit_key', btn.dataset.key);
        fd.append('day_idx', btn.dataset.day);
        const r = await fetch(BASE + 'growthhub/toggle_habit', { method: 'POST', body: fd, credentials: 'same-origin' });
        const j = await r.json();
        if (j.ok && j.week_mask) {
          const done = j.week_mask[Number(btn.dataset.day)] === '1';
          btn.classList.toggle('done', done);
          btn.setAttribute('aria-pressed', done ? 'true' : 'false');
          btn.innerHTML = done ? DAY_SVG : '';
          if (j.profile) applyLiveProfile(j.profile);
        }
      });
    });
  }
  bindDayButtons(document);

  const modal = document.getElementById('addHabitModal');
  const errEl = document.getElementById('addHabitError');
  document.getElementById('btnOpenAddHabit').addEventListener('click', () => {
    if (errEl) { errEl.style.display = 'none'; errEl.textContent = ''; }
    modal.classList.add('open');
  });
  document.getElementById('btnCloseAddHabit').addEventListener('click', () => modal.classList.remove('open'));
  modal.addEventListener('click', e => { if (e.target === modal) modal.classList.remove('open'); });

  document.getElementById('formAddHabit').addEventListener('submit', async e => {
    e.preventDefault();
    if (errEl) { errEl.style.display = 'none'; errEl.textContent = ''; }
    const titleEl = document.getElementById('habitTitleInput');
    const iconEl = document.getElementById('habitIconSelect');
    const fd = new FormData();
    fd.append('title', titleEl.value.trim());
    fd.append('icon_key', iconEl.value);
    const r = await fetch(BASE + 'growthhub/add_habit', { method: 'POST', body: fd, credentials: 'same-origin' });
    const j = await r.json();
    if (j.ok && j.habit) {
      window.location.reload();
    } else if (j.error && errEl) {
      errEl.textContent = j.error;
      errEl.style.display = 'block';
    }
  });
  window.addEventListener('pageshow', function(e) {
    if (e.persisted) window.location.reload();
  });
})();
</script>
</body>
</html>
