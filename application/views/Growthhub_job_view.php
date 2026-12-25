<?php
if (!function_exists('cc_job_icon_svg')) {
    include_once APPPATH . 'helpers/cc_ui_icons_helper.php';
}
$rawSex = strtoupper(trim((string) ($profile['sex'] ?? ($profile['user']['Sex'] ?? 'M'))));
$isFemale = in_array($rawSex, array('F', 'P', 'FEMALE', 'PEREMPUAN', 'WANITA'), true);
$unreadNotifs = (int) ($profile['unread_notifs'] ?? 0);
$level = max(1, (int) ($profile['level'] ?? 1));
$xpCurFmt = number_format((int) ($profile['xp_cur'] ?? 0), 0, ',', '.');
$xpMaxFmt = number_format((int) ($profile['xp_max'] ?? 1000), 0, ',', '.');
$xpPct = max(0, min(100, (int) ($profile['xp_pct'] ?? 0)));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?php echo APP_NAME; ?> | GrowthHub Job</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
  <style>
    .job-hero {
      position: relative;
      height: 368px;
      background: url('<?php echo base_url("dist/img/figma/home_mountain_sunset.png"); ?>') 62% 58% / cover no-repeat;
      overflow: hidden;
    }
    .job-hero::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(226,222,250,0.92) 0%, rgba(244,234,252,0.58) 28%, rgba(255,255,255,0.06) 54%, rgba(24,32,62,0.22) 100%);
      pointer-events: none;
      z-index: 1;
    }
    .job-hero-top {
      position: relative;
      z-index: 4;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 20px 0;
    }
    .job-hero-char {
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
    .job-hero-char.is-female {
      left: -14px;
      height: 300px;
    }
    .job-hero-info {
      position: absolute;
      right: 18px;
      bottom: 24px;
      z-index: 4;
      width: 196px;
    }
    .job-level-pill {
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
    .job-level-pill span { color: #F4B801; font-weight: 700; }
    .job-class-row {
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .job-class-icon {
      width: 42px;
      height: 42px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .job-class-name {
      font-size: 20px;
      font-weight: 700;
      color: #FFFFFF;
      line-height: 19px;
    }
    .job-class-sub {
      font-size: 10px;
      font-weight: 400;
      color: #FFFFFF;
      line-height: 1.3;
      margin-top: 3px;
    }
    .job-xp-label {
      font-size: 10px;
      font-weight: 600;
      color: #FFFFFF;
      text-align: right;
      margin: 10px 0 4px;
    }
    .job-xp-track {
      width: 100%;
      height: 11px;
      border-radius: 19px;
      background: #D9D9D9;
      overflow: hidden;
    }
    .job-xp-fill {
      height: 100%;
      border-radius: 19px;
      background: #EDA200;
    }
    .job-picker-sheet {
      position: relative;
      z-index: 6;
      background: #FFFFFF;
      border-radius: 10px;
      margin: -10px 0 0;
      padding: 16px 16px 18px;
      box-shadow: var(--cc-shadow-soft);
    }
    .job-sec-title {
      font-size: 15px;
      font-weight: 800;
      color: #000000;
      margin: 0 0 14px;
    }
    .job-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px 4px;
    }
    .job-btn {
      flex: 0 0 calc(20% - 4px);
      min-width: 56px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      border: 0;
      background: transparent;
      cursor: pointer;
      padding: 0;
    }
    .job-btn-circle {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #A4A4A4;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #FFFFFF;
      transition: background 0.16s ease;
    }
    .job-btn.active .job-btn-circle {
      background: var(--cc-grad-pill);
    }
    .job-btn-label {
      font-family: var(--cc-font-sans);
      font-size: 10px;
      font-weight: 600;
      color: #000000;
    }
    .job-body {
      padding: 18px 16px 8px;
    }
    .job-perks-card {
      background: #FFFFFF;
      border-radius: 10px;
      padding: 16px;
      box-shadow: var(--cc-shadow-soft);
      display: flex;
      flex-direction: column;
      gap: 14px;
      margin-bottom: 20px;
    }
    .job-perk-row {
      display: flex;
      align-items: center;
      gap: 14px;
      font-size: 12px;
      font-weight: 700;
      color: #000000;
    }
    .job-perk-row .accent { color: var(--cc-red-primary); }
    .job-skills-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
      margin-bottom: 22px;
    }
    .job-skill-card {
      background: #FFFFFF;
      border-radius: 10px;
      padding: 16px 6px 14px;
      text-align: center;
      box-shadow: var(--cc-shadow-soft);
    }
    .job-diamond {
      width: 48px;
      height: 48px;
      margin: 0 auto 14px;
      border-radius: 10px;
      background: linear-gradient(180deg, #F43639 0%, #BD0306 100%);
      transform: rotate(45deg);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .job-diamond > * { transform: rotate(-45deg); }
    .job-skill-name {
      font-size: 10px;
      font-weight: 700;
      color: #000000;
      margin-bottom: 8px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      line-height: 1.3;
    }
    .job-lv-pill {
      display: inline-block;
      padding: 3px 12px;
      border-radius: 12px;
      background: linear-gradient(288deg, #F8CA12 0%, #FFEB85 100%);
      color: #000000;
      font-size: 8px;
      font-weight: 700;
      line-height: 1.2;
    }
    @media (prefers-reduced-motion: reduce) {
      .job-btn-circle { transition: none; }
    }
  </style>
</head>
<body class="hold-transition sidebar-mini cc-figma-body">
<?php include APPPATH . 'views/includes/cc_desktop_shell_start.php'; ?>
<div class="cc-app cc-bg-diag cc-has-nav">
  <header class="job-hero">
    <div class="job-hero-top">
      <div class="cc-brand-left">
        <a href="<?php echo base_url('growthhub'); ?>" class="cc-back-btn" aria-label="Kembali ke GrowthHub">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <div>
          <h1 class="cc-brand-title">Job <span class="accent">Class</span></h1>
          <p class="cc-brand-subtitle">GrowthHub</p>
        </div>
      </div>
      <a href="<?php echo base_url('notif'); ?>" class="cc-notif-btn" aria-label="Notifikasi">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#000000" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7v4.3l-1.7 2.6A1 1 0 0 0 4.1 17.5h15.8a1 1 0 0 0 .8-1.6L19 13.3V9a7 7 0 0 0-7-7zm0 20a2.5 2.5 0 0 0 2.4-2h-4.8A2.5 2.5 0 0 0 12 22z"/></svg>
        <?php if ($unreadNotifs > 0): ?><span class="cc-notif-dot"></span><?php endif; ?>
      </a>
    </div>

    <?php if ($isFemale): ?>
      <img src="<?php echo base_url('dist/img/figma/growthhub_avatar_female.png?v=' . (int) @filemtime(FCPATH . 'dist/img/figma/growthhub_avatar_female.png')); ?>" alt="Hero" class="job-hero-char is-female">
    <?php else: ?>
      <img src="<?php echo base_url('dist/img/figma/growthhub_avatar_male.png?v=' . (int) @filemtime(FCPATH . 'dist/img/figma/growthhub_avatar_male.png')); ?>" alt="Hero" class="job-hero-char">
    <?php endif; ?>

    <div class="job-hero-info">
      <?php
        $actKey = (string) ($active_job['key'] ?? '');
        $actIcon = (string) ($active_job['icon_key'] ?? $actKey);
        $actName = (string) ($active_job['name'] ?? 'Advisor');
        $actPerks = isset($active_job['perks']) && is_array($active_job['perks']) ? $active_job['perks'] : array();
        $actSkills = isset($active_job['skills']) && is_array($active_job['skills']) ? $active_job['skills'] : array();
      ?>
      <div class="job-level-pill">Level <span><?php echo $level; ?></span></div>
      <div class="job-class-row">
        <span class="job-class-icon"><?php echo cc_job_icon_svg($actIcon, 42, '#FFFFFF'); ?></span>
        <div>
          <div class="job-class-name" id="activeJobName"><?php echo htmlspecialchars($actName, ENT_QUOTES, 'UTF-8'); ?></div>
          <div class="job-class-sub" id="activeJobSub"><?php echo htmlspecialchars((string) ($active_job['subtitle'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
      </div>
      <div class="job-xp-label">XP <?php echo $xpCurFmt; ?> / <?php echo $xpMaxFmt; ?></div>
      <div class="job-xp-track"><div class="job-xp-fill" style="width:<?php echo $xpPct; ?>%;"></div></div>
    </div>
  </header>

  <section class="job-picker-sheet">
    <h2 class="job-sec-title">Choose Your Job</h2>
    <div class="job-grid">
      <?php foreach ($catalog as $k => $jobItem): ?>
      <?php if ((int) ($jobItem['is_active'] ?? 1) !== 1 && $k !== $actKey) continue; ?>
      <button type="button"
              class="job-btn <?php echo $k === $actKey ? 'active' : ''; ?> js-select-job"
              data-job="<?php echo htmlspecialchars($k, ENT_QUOTES, 'UTF-8'); ?>">
        <span class="job-btn-circle"><?php echo cc_job_icon_svg((string) ($jobItem['icon_key'] ?? $k), 20, '#FFFFFF'); ?></span>
        <span class="job-btn-label"><?php echo htmlspecialchars((string) ($jobItem['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
      </button>
      <?php endforeach; ?>
    </div>
  </section>

  <main class="job-body">
    <h2 class="job-sec-title">Job Perks</h2>
    <div class="job-perks-card" id="jobPerksList">
      <?php foreach ($actPerks as $pk): ?>
      <div class="job-perk-row">
        <?php if ($pk['icon'] === 'people'): ?>
          <?php echo cc_icon_people_svg(26, '#D50200'); ?>
        <?php elseif ($pk['icon'] === 'flame'): ?>
          <?php echo cc_icon_flame_svg(24, '#D50200'); ?>
        <?php else: ?>
          <?php echo cc_icon_heart_bubble_svg(24, '#D50200'); ?>
        <?php endif; ?>
        <div>
          <?php if (($pk['accent'] ?? '') !== ''): ?><span class="accent"><?php echo htmlspecialchars((string) $pk['accent'], ENT_QUOTES, 'UTF-8'); ?></span> <?php endif; ?>
          <?php echo htmlspecialchars((string) ($pk['text'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <h2 class="job-sec-title">Job Skills</h2>
    <div class="job-skills-grid" id="jobSkillsGrid">
      <?php foreach ($actSkills as $sk): ?>
      <div class="job-skill-card">
        <div class="job-diamond">
          <?php if ($sk['icon'] === 'handshake'): ?>
            <?php echo cc_icon_handshake_svg(26, '#FFFFFF'); ?>
          <?php elseif ($sk['icon'] === 'people'): ?>
            <?php echo cc_icon_people_svg(26, '#FFFFFF'); ?>
          <?php else: ?>
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.8" fill="#FFFFFF"/></svg>
          <?php endif; ?>
        </div>
        <div class="job-skill-name"><?php echo htmlspecialchars((string) ($sk['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
        <span class="job-lv-pill"><?php echo htmlspecialchars((string) ($sk['lv'] ?? 'Lv.1'), ENT_QUOTES, 'UTF-8'); ?></span>
      </div>
      <?php endforeach; ?>
    </div>

    <a href="<?php echo base_url('growthhub/evolution'); ?>" class="cc-btn-red cc-btn-block">
      <span>Job Evolution</span>
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="17 11 12 6 7 11"/><polyline points="17 18 12 13 7 18"/></svg>
    </a>
  </main>

  <?php $cc_active_nav = 'growthhub'; include APPPATH . 'views/includes/footer.php'; ?>
</div>
<?php include APPPATH . 'views/includes/cc_desktop_shell_end.php'; ?>

<script>
(function(){
  const BASE = <?php echo json_encode(base_url()); ?>;
  document.querySelectorAll('.js-select-job').forEach(btn => {
    btn.addEventListener('click', async () => {
      const fd = new FormData();
      fd.append('job_key', btn.dataset.job);
      const r = await fetch(BASE + 'growthhub/select_job', { method: 'POST', body: fd, credentials: 'same-origin' });
      const j = await r.json();
      if (j.ok && j.job) {
        window.location.reload();
      }
    });
  });
})();
</script>
</body>
</html>
