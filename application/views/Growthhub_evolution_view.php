<?php
if (!function_exists('cc_job_icon_svg')) {
    include_once APPPATH . 'helpers/cc_ui_icons_helper.php';
}
$rawSex = strtoupper(trim((string) ($profile['sex'] ?? ($profile['user']['Sex'] ?? 'M'))));
$isFemale = in_array($rawSex, array('F', 'P', 'FEMALE', 'PEREMPUAN', 'WANITA'), true);
$unreadNotifs = (int) ($profile['unread_notifs'] ?? 0);
$level = max(1, (int) ($profile['level'] ?? 1));
$jobLevel = max(1, min(5, (int) ($profile['job_level'] ?? 1)));
$xpCurFmt = number_format((int) ($profile['xp_cur'] ?? 0), 0, ',', '.');
$xpMaxFmt = number_format((int) ($profile['xp_max'] ?? 1000), 0, ',', '.');
$xpPct = max(0, min(100, (int) ($profile['xp_pct'] ?? 0)));
$jobKey = (string) ($active_job['key'] ?? '');
$jobIcon = (string) ($active_job['icon_key'] ?? $jobKey);
$jobLabel = (string) ($active_job['name'] ?? 'Advisor');
$evoPerks = isset($active_job['evo_perks']) && is_array($active_job['evo_perks'])
    ? $active_job['evo_perks']
    : (isset($active_job['perks']) && is_array($active_job['perks']) ? $active_job['perks'] : array());

$evo = isset($evolution) && is_array($evolution) ? $evolution : array();
$reqOutreach = $evo['outreach'] ?? array('cur' => 0, 'target' => 150, 'pct' => 0);
$reqPrud = $evo['prudential_acts'] ?? array('cur' => 0, 'target' => 150, 'pct' => 0);
$reqGreen = $evo['green_acts'] ?? array('cur' => 0, 'target' => 150, 'pct' => 0);

$rawTiers = isset($active_job['tiers']) && is_array($active_job['tiers']) ? $active_job['tiers'] : array();
$defaultPrefixes = array(1 => 'Novice', 2 => 'Field', 3 => 'Growth', 4 => 'Strategic', 5 => 'Master');
$tiers = array();
for ($ti = 1; $ti <= 5; $ti++) {
    $fullTitle = isset($rawTiers[$ti][0]) ? trim((string) $rawTiers[$ti][0]) : ($defaultPrefixes[$ti] . ' ' . $jobLabel);
    $parts = preg_split('/\s+/', $fullTitle, 2);
    $tiers[] = array(
        'num'    => $ti,
        'lv'     => 'Lv.' . $ti,
        'prefix' => isset($parts[0]) && $parts[0] !== '' ? $parts[0] : $defaultPrefixes[$ti],
        'job'    => isset($parts[1]) && $parts[1] !== '' ? $parts[1] : $jobLabel,
    );
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?php echo APP_NAME; ?> | Job Evolution</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
  <style>
    .evo-hero {
      position: relative;
      height: 368px;
      background: url('<?php echo base_url("dist/img/figma/home_mountain_sunset.png"); ?>') 62% 58% / cover no-repeat;
      overflow: hidden;
    }
    .evo-hero::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(226,222,250,0.92) 0%, rgba(244,234,252,0.58) 28%, rgba(255,255,255,0.06) 54%, rgba(24,32,62,0.22) 100%);
      pointer-events: none;
      z-index: 1;
    }
    .evo-hero-top {
      position: relative;
      z-index: 4;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 20px 0;
    }
    .evo-hero-char {
      position: absolute;
      left: -14px;
      bottom: 0;
      width: auto;
      height: 300px;
      object-fit: contain;
      object-position: bottom left;
      z-index: 2;
      pointer-events: none;
    }
    .evo-hero-char.is-female {
      left: -14px;
      height: 300px;
    }
    .evo-hero-info {
      position: absolute;
      right: 18px;
      bottom: 24px;
      z-index: 4;
      width: 196px;
    }
    .evo-level-pill {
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
    .evo-level-pill span { color: #F4B801; font-weight: 700; }
    .evo-class-row { display: flex; align-items: center; gap: 6px; }
    .evo-class-icon {
      width: 42px;
      height: 42px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .evo-class-name {
      font-size: 20px;
      font-weight: 700;
      color: #FFFFFF;
      line-height: 19px;
    }
    .evo-class-sub {
      font-size: 10px;
      font-weight: 400;
      color: #FFFFFF;
      line-height: 1.3;
      margin-top: 3px;
    }
    .evo-xp-label {
      font-size: 10px;
      font-weight: 600;
      color: #FFFFFF;
      text-align: right;
      margin: 10px 0 4px;
    }
    .evo-xp-track {
      width: 100%;
      height: 11px;
      border-radius: 19px;
      background: #D9D9D9;
      overflow: hidden;
    }
    .evo-xp-fill {
      height: 100%;
      border-radius: 19px;
      background: #EDA200;
    }
    .evo-tier-bar {
      position: relative;
      z-index: 6;
      background: #FFFFFF;
      border-radius: 10px;
      margin: -10px 0 0;
      padding: 16px 10px 14px;
      box-shadow: var(--cc-shadow-soft);
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 4px;
      text-align: center;
    }
    .evo-tier-circle {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      margin: 0 auto 6px;
      background: var(--cc-grad-pill);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #FFFFFF;
    }
    .evo-tier-circle.locked { background: #A4A4A4; }
    .evo-tier-lv { font-size: 15px; font-weight: 600; color: #000000; line-height: 1.15; }
    .evo-tier-name { font-size: 8px; font-weight: 600; color: #000000; line-height: 9px; margin-top: 3px; }
    .evo-body { padding: 16px; display: flex; flex-direction: column; gap: 16px; }
    .evo-current-card {
      background: #FFFFFF;
      border-radius: 10px;
      padding: 14px 16px;
      box-shadow: var(--cc-shadow-soft);
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .evo-perks-card {
      background: #FFFFFF;
      border-radius: 10px;
      padding: 16px;
      box-shadow: var(--cc-shadow-soft);
    }
    .evo-perk-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      padding: 8px 0;
      font-size: 12px;
      font-weight: 700;
      color: #000000;
    }
    .evo-perk-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .evo-badge-new {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 3px 12px;
      border-radius: 22px;
      background: var(--cc-red-primary);
      color: #FFFFFF;
      font-size: 11px;
      font-weight: 700;
      flex-shrink: 0;
    }
    .evo-next-box {
      background: var(--cc-bg-pink-soft);
      border-radius: 10px;
      padding: 16px 14px;
      box-shadow: var(--cc-shadow-soft);
    }
    .evo-next-title {
      font-size: 20px;
      font-weight: 700;
      color: var(--cc-red-primary);
      margin: 0 0 12px;
    }
    .evo-next-head {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 14px;
    }
    .evo-lock-circle {
      width: 53px;
      height: 53px;
      border-radius: 50%;
      background: #A4A4A4;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #FFFFFF;
      flex-shrink: 0;
    }
    .evo-req-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 8px;
    }
    .evo-req-card {
      background: #FFFFFF;
      border-radius: 10px;
      padding: 12px 8px;
      text-align: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.06);
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .evo-req-icon {
      height: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .evo-req-label { font-size: 10px; font-weight: 700; margin: 6px 0 4px; color: #000000; }
    .evo-req-val { font-size: 10px; font-weight: 600; color: #000000; margin-bottom: 6px; }
    .evo-req-track {
      width: 100%;
      height: 6px;
      border-radius: 8px;
      background: #D9D9D9;
      overflow: hidden;
    }
    .evo-req-fill {
      height: 100%;
      border-radius: 8px;
      background: #FF4043;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini cc-figma-body">
<?php include APPPATH . 'views/includes/cc_desktop_shell_start.php'; ?>
<div class="cc-app cc-bg-diag cc-has-nav">
  <header class="evo-hero">
    <div class="evo-hero-top">
      <div class="cc-brand-left">
        <a href="<?php echo base_url('growthhub/job'); ?>" class="cc-back-btn" aria-label="Kembali ke Job">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <div>
          <h1 class="cc-brand-title">Job <span class="accent">Evolution</span></h1>
          <p class="cc-brand-subtitle">GrowthHub</p>
        </div>
      </div>
      <a href="<?php echo base_url('notif'); ?>" class="cc-notif-btn" aria-label="Notifikasi">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#000000" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7v4.3l-1.7 2.6A1 1 0 0 0 4.1 17.5h15.8a1 1 0 0 0 .8-1.6L19 13.3V9a7 7 0 0 0-7-7zm0 20a2.5 2.5 0 0 0 2.4-2h-4.8A2.5 2.5 0 0 0 12 22z"/></svg>
        <?php if ($unreadNotifs > 0): ?><span class="cc-notif-dot"></span><?php endif; ?>
      </a>
    </div>

    <?php if ($isFemale): ?>
      <img src="<?php echo base_url('dist/img/figma/growthhub_avatar_female.png?v=' . (int) @filemtime(FCPATH . 'dist/img/figma/growthhub_avatar_female.png')); ?>" alt="Hero" class="evo-hero-char is-female">
    <?php else: ?>
      <img src="<?php echo base_url('dist/img/figma/growthhub_avatar_male.png?v=' . (int) @filemtime(FCPATH . 'dist/img/figma/growthhub_avatar_male.png')); ?>" alt="Hero" class="evo-hero-char">
    <?php endif; ?>

    <div class="evo-hero-info">
      <div class="evo-level-pill">Level <span><?php echo $level; ?></span></div>
      <div class="evo-class-row">
        <span class="evo-class-icon"><?php echo cc_job_icon_svg($jobIcon, 42, '#FFFFFF'); ?></span>
        <div>
          <div class="evo-class-name"><?php echo htmlspecialchars($jobLabel, ENT_QUOTES, 'UTF-8'); ?></div>
          <div class="evo-class-sub"><?php echo htmlspecialchars((string) ($active_job['subtitle'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
      </div>
      <div class="evo-xp-label">XP <?php echo $xpCurFmt; ?> / <?php echo $xpMaxFmt; ?></div>
      <div class="evo-xp-track">
        <div class="evo-xp-fill" style="width:<?php echo $xpPct; ?>%;"></div>
      </div>
    </div>
  </header>

  <!-- 5 Evolution Level Circles (dynamically unlocked by real job_level) -->
  <section class="evo-tier-bar">
    <?php foreach ($tiers as $t):
      $locked = ($t['num'] > $jobLevel);
    ?>
    <div>
      <div class="evo-tier-circle <?php echo $locked ? 'locked' : ''; ?>">
        <?php if ($locked): ?>
          <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 10h-1V7a4 4 0 0 0-8 0v3H7a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2zm-7-3a2 2 0 0 1 4 0v3h-4V7z"/></svg>
        <?php else: ?>
          <?php echo cc_job_icon_svg($jobIcon, 19, '#FFFFFF'); ?>
        <?php endif; ?>
      </div>
      <div class="evo-tier-lv"><?php echo htmlspecialchars($t['lv'], ENT_QUOTES, 'UTF-8'); ?></div>
      <div class="evo-tier-name"><?php echo htmlspecialchars($t['prefix'], ENT_QUOTES, 'UTF-8'); ?><br><?php echo htmlspecialchars($t['job'], ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
    <?php endforeach; ?>
  </section>

  <main class="evo-body">
    <div class="evo-current-card">
      <div class="cc-circle-red">
        <?php echo cc_job_icon_svg($jobIcon, 22, '#FFFFFF'); ?>
      </div>
      <div>
        <div style="font-size:18px;font-weight:800;color:#000000;"><?php echo htmlspecialchars((string) ($active_job['evo_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
        <div style="font-size:11.5px;color:#363333;"><?php echo htmlspecialchars((string) ($active_job['evo_desc'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
      </div>
    </div>

    <div class="evo-perks-card">
      <div style="font-size:14px;font-weight:800;margin-bottom:8px;">Job Perks (Lv.<?php echo $jobLevel; ?>)</div>
      <?php foreach ($evoPerks as $pk): ?>
      <div class="evo-perk-item">
        <div class="evo-perk-left">
          <?php if (($pk['icon'] ?? '') === 'people'): ?>
            <?php echo cc_icon_people_svg(26, '#D50200'); ?>
          <?php elseif (($pk['icon'] ?? '') === 'flame'): ?>
            <?php echo cc_icon_flame_svg(22, '#D50200'); ?>
          <?php else: ?>
            <?php echo cc_icon_network_nodes_svg(22, '#D50200'); ?>
          <?php endif; ?>
          <div>
            <?php if (($pk['accent'] ?? '') !== ''): ?><span style="color:var(--cc-red-primary);"><?php echo htmlspecialchars((string) $pk['accent'], ENT_QUOTES, 'UTF-8'); ?></span> <?php endif; ?>
            <?php echo htmlspecialchars((string) ($pk['text'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
          </div>
        </div>
        <?php if (($pk['badge_type'] ?? '') === 'red'): ?>
          <span class="evo-badge-new"><?php echo htmlspecialchars((string) ($pk['badge'] ?? 'New'), ENT_QUOTES, 'UTF-8'); ?></span>
        <?php else: ?>
          <span class="cc-pill-green">&uarr; <?php echo htmlspecialchars((string) ($pk['badge'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="evo-next-box">
      <div class="evo-next-title"><?php echo !empty($evo['is_max_level']) ? 'Max Evolution Reached' : 'Next Evolution'; ?></div>
      <div class="evo-next-head">
        <div class="evo-lock-circle">
          <?php if (!empty($evo['is_max_level'])): ?>
            <?php echo cc_job_icon_svg($jobIcon, 24, '#FFFFFF'); ?>
          <?php else: ?>
            <svg width="24" height="24" viewBox="0 0 24 24" fill="#FFFFFF" aria-hidden="true"><path d="M17 10h-1V7a4 4 0 0 0-8 0v3H7a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2zm-7-3a2 2 0 0 1 4 0v3h-4V7z"/></svg>
          <?php endif; ?>
        </div>
        <div>
          <div style="font-size:17px;font-weight:800;color:#000000;"><?php echo htmlspecialchars((string) ($active_job['next_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
          <div style="font-size:11px;color:#363333;"><?php echo htmlspecialchars((string) ($active_job['next_desc'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
      </div>
      <div class="evo-req-grid">
        <div class="evo-req-card">
          <div class="evo-req-icon"><?php echo cc_icon_people_svg(34, '#BD0306'); ?></div>
          <div class="evo-req-label">Outreach</div>
          <div class="evo-req-val"><?php echo (int) $reqOutreach['cur']; ?> / <?php echo (int) $reqOutreach['target']; ?></div>
          <div class="evo-req-track"><div class="evo-req-fill" style="width:<?php echo (int) $reqOutreach['pct']; ?>%;"></div></div>
        </div>
        <div class="evo-req-card">
          <div class="evo-req-icon"><?php echo cc_icon_shield_check_svg(34, '#BD0306'); ?></div>
          <div class="evo-req-label">Prudential Acts</div>
          <div class="evo-req-val"><?php echo (int) $reqPrud['cur']; ?> / <?php echo (int) $reqPrud['target']; ?></div>
          <div class="evo-req-track"><div class="evo-req-fill" style="width:<?php echo (int) $reqPrud['pct']; ?>%;"></div></div>
        </div>
        <div class="evo-req-card">
          <div class="evo-req-icon"><?php echo cc_icon_leaf_svg(36, '#059203'); ?></div>
          <div class="evo-req-label">Green Acts</div>
          <div class="evo-req-val"><?php echo (int) $reqGreen['cur']; ?> / <?php echo (int) $reqGreen['target']; ?></div>
          <div class="evo-req-track"><div class="evo-req-fill" style="width:<?php echo (int) $reqGreen['pct']; ?>%;"></div></div>
        </div>
      </div>
    </div>
  </main>

  <?php $cc_active_nav = 'growthhub'; include APPPATH . 'views/includes/footer.php'; ?>
</div>
<?php include APPPATH . 'views/includes/cc_desktop_shell_end.php'; ?>
</body>
</html>
