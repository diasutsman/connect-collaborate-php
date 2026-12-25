<?php
if (!function_exists('cc_job_icon_svg')) {
    include_once APPPATH . 'helpers/cc_ui_icons_helper.php';
}
$tab = isset($tab) ? (string) $tab : 'ranking';
$activeTab = in_array($tab, array('ranking', 'hof', 'medal'), true) ? $tab : 'ranking';
$period = isset($period) && in_array($period, array('month', 'ytd', 'all'), true) ? (string) $period : 'month';
$metric = isset($metric) && in_array($metric, array('konsisten', 'points', 'activity', 'api', 'case'), true) ? (string) $metric : 'konsisten';
$routeBase = isset($route_base) && trim((string) $route_base) !== '' ? trim((string) $route_base, '/') : 'growthhub/townhall';
$connectors = isset($connectors) && is_array($connectors) ? $connectors : array();
$medals = isset($medals) && is_array($medals) ? $medals : array();
$unreadNotifs = isset($profile['unread_notifs']) ? (int) $profile['unread_notifs'] : 0;
$avatarFallback = base_url('dist/img/figma/hof_avatar_sample.png');

$metricMeta = array(
    'konsisten' => array('label' => 'Top Konsisten', 'col' => 'Konsistensi', 'sub' => 'Top Konsisten para Connectors'),
    'points'    => array('label' => 'Top Points',    'col' => 'Points',      'sub' => 'Top Points para Connectors'),
    'activity'  => array('label' => 'Top Activity',  'col' => 'Aktivitas',   'sub' => 'Top Activity para Connectors'),
    'api'       => array('label' => 'Top API',       'col' => 'Total API',   'sub' => 'Top API para Connectors'),
    'case'      => array('label' => 'Top Case',      'col' => 'Total Case',  'sub' => 'Top Case para Connectors'),
);
$curMeta = $metricMeta[$metric];
$hofJobs = array();
if (isset($master_jobs) && is_array($master_jobs)) {
    foreach ($master_jobs as $mj) {
        if ((int) ($mj['is_active'] ?? 1) !== 1) {
            continue;
        }
        $jk = strtolower(trim((string) ($mj['job_key'] ?? '')));
        $jn = trim((string) ($mj['job_name'] ?? '')) ?: ucfirst($jk);
        $ji = strtolower(trim((string) ($mj['icon_key'] ?? $jk))) ?: 'star';
        if ($jk !== '') {
            $hofJobs[] = array('key' => $jk, 'name' => $jn, 'icon' => $ji);
        }
    }
}
?>
<style>
    .cc-app.th-shell {
      --cc-shadow-medal: 0 3px 12px -2px rgba(0, 0, 0, 0.16);
    }
    .cc-app.th-shell.th-mode-medal {
      background-color: #FFFFFF;
      background-image:
        linear-gradient(180deg, rgba(255,255,255,0) 0px, rgba(255,255,255,0) 270px, #FFFFFF 365px),
        url('<?php echo base_url("dist/img/figma/medal_sky_bg.png"); ?>');
      background-position: top center;
      background-size: 100% 370px;
      background-repeat: no-repeat;
    }
    .th-tab-wrap { padding: 4px 28px 12px; position: relative; z-index: 6; }
    .th-banner-ranking {
      position: relative;
      height: 178px;
      margin-top: -18px;
      background: url('<?php echo base_url("dist/img/figma/townhall_castle.png"); ?>') right center / cover no-repeat;
      overflow: hidden;
    }
    .th-banner-ranking::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(255,255,255,0.42) 0%, rgba(255,255,255,0) 24%, rgba(255,255,255,0.92) 100%);
    }
    .th-crest-wrap {
      position: relative;
      z-index: 3;
      padding: 36px 0 0 18px;
      width: 248px;
      text-align: center;
    }
    .th-crest-img { width: 226px; height: auto; display: block; margin: 0 auto; }
    .th-crest-sub {
      position: relative;
      z-index: 4;
      font-size: 9px;
      font-weight: 600;
      color: #000000;
      margin-top: 0;
      padding: 0 30px;
      line-height: 1.2;
    }
    .th-filter-row {
      padding: 0 28px 10px;
      margin-top: -16px;
      position: relative;
      z-index: 5;
    }
    .th-dropdown-pill {
      display: inline-flex;
      align-items: center;
      height: 40px;
      padding: 0 16px;
      border-radius: 22px;
      border: 2px solid var(--cc-red-primary);
      background: #FFFFFF;
      color: var(--cc-red-primary);
      font-family: var(--cc-font-sans);
      font-size: 14px;
      font-weight: 700;
      box-shadow: 0 4px 4px rgba(0,0,0,0.2);
      cursor: pointer;
    }
    .th-period-wrap { padding: 2px 28px 10px; }
    .th-table-head {
      display: grid;
      grid-template-columns: 52px 1fr 82px 86px;
      align-items: center;
      height: 53px;
      background: #FFFFFF;
      box-shadow: var(--cc-shadow-pill);
      padding: 0 10px;
      font-size: 12px;
      font-weight: 700;
      color: #000000;
      text-align: center;
      margin-bottom: 10px;
    }
    .th-table-head > div {
      position: relative;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100%;
    }
    .th-table-head > div:not(:last-child)::after {
      content: '';
      position: absolute;
      right: 0;
      top: 50%;
      transform: translateY(-50%);
      width: 1px;
      height: 20px;
      background: #E5F8FF;
    }
    .th-rank-list { padding: 0 8px 18px; display: flex; flex-direction: column; gap: 8px; }
    .th-rank-row {
      display: grid;
      grid-template-columns: 50px 1fr 82px 84px;
      column-gap: 6px;
      align-items: center;
      min-height: 48px;
      background: #FFFFFF;
      border-radius: 29px;
      padding: 4px 12px 4px 6px;
      box-shadow: var(--cc-shadow-pill);
    }
    .th-rank-badge {
      position: relative;
      width: 48px;
      height: 48px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      font-weight: 800;
      color: #000000;
    }
    .th-rank-badge img {
      position: absolute;
      inset: -4px;
      width: 56px;
      height: 56px;
      object-fit: contain;
    }
    .th-rank-badge span { position: relative; z-index: 2; }
    .th-conn-cell {
      display: flex;
      align-items: center;
      gap: 7px;
      min-width: 0;
      padding-right: 6px;
    }
    .th-conn-avatar {
      width: 22px;
      height: 22px;
      border-radius: 50%;
      object-fit: cover;
      flex-shrink: 0;
    }
    .th-conn-name {
      font-size: 11.5px;
      font-weight: 700;
      color: #000000;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .th-job-cell {
      display: flex;
      align-items: center;
      gap: 5px;
      font-size: 11px;
      font-weight: 700;
      color: #000000;
      min-width: 0;
    }
    .th-job-cell span:last-child {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .th-job-dot {
      width: 21px;
      height: 21px;
      border-radius: 50%;
      background: var(--cc-grad-pill);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #FFFFFF;
      flex-shrink: 0;
    }
    .th-bar-cell { text-align: center; }
    .th-bar-pct { font-size: 11px; font-weight: 700; color: #000000; margin-bottom: 3px; white-space: nowrap; }
    .th-bar-track { height: 9px; border-radius: 22px; background: #D9D9D9; overflow: hidden; }
    .th-bar-fill { height: 100%; border-radius: 22px; background: var(--cc-red-primary); }
    .th-empty-state {
      text-align: center;
      padding: 24px 16px;
      font-size: 12px;
      font-weight: 600;
      color: #646464;
      background: #FFFFFF;
      border-radius: 16px;
      box-shadow: var(--cc-shadow-pill);
    }

    /* Hall of Fame Tab (7B) */
    .hof-hero {
      position: relative;
      padding: 8px 16px 10px;
      text-align: center;
      background: url('<?php echo base_url("dist/img/figma/hof_red_ribbon_bg.png"); ?>') center -205px / 132% auto no-repeat;
    }
    .hof-title-img { width: 280px; height: auto; margin: 0 auto 4px; display: block; }
    .hof-podium-wrap {
      position: relative;
      width: 294px;
      height: 177px;
      margin: 0 auto 14px;
    }
    .hof-podium-bg {
      width: 100%;
      height: 100%;
      object-fit: contain;
      display: block;
    }
    .hof-podium-avatar {
      position: absolute;
      width: 55px;
      height: 55px;
      border-radius: 50%;
      object-fit: cover;
      border: 0;
    }
    .hof-av-1 { left: 119px; top: 44px; }
    .hof-av-2 { left: 18px; top: 62px; }
    .hof-av-3 { left: 218px; top: 62px; }
    .hof-job-filters {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px 6px;
      padding: 4px 16px 14px;
    }
    .hof-job-btn {
      flex: 0 0 calc(20% - 6px);
      min-width: 58px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 4px;
      border: 0;
      background: transparent;
      cursor: pointer;
      padding: 0;
    }
    .hof-job-btn-circle {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: #A4A4A4;
      color: #FFFFFF;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.16s ease;
    }
    .hof-job-btn.active .hof-job-btn-circle { background: var(--cc-grad-pill); }
    .hof-job-btn span:last-child { font-size: 10px; font-weight: 600; color: #000000; }

    /* Medal Tab (7C) */
    .medal-hero {
      position: relative;
      padding: 4px 0 12px;
      text-align: center;
      overflow: hidden;
    }
    .medal-hero-inner { position: relative; z-index: 2; padding-top: 4px; }
    .medal-title-img {
      width: 108%;
      max-width: none;
      margin: 0 -4%;
      height: auto;
      display: block;
    }
    .medal-sub { font-size: 11px; font-weight: 700; color: #000000; margin-top: 2px; }
    .medal-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 9px;
      padding: 10px 16px 20px;
    }
    .medal-card {
      background: #FFFFFF;
      border-radius: 12px;
      min-height: 95px;
      padding: 8px 4px 8px;
      text-align: center;
      box-shadow: var(--cc-shadow-medal);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
    }
    .medal-card img {
      width: 68px;
      height: 58px;
      object-fit: contain;
      display: block;
      margin: 0 auto 4px;
    }
    .medal-card.is-locked img {
      filter: grayscale(0.85) opacity(0.45);
    }
    .medal-card-name {
      font-size: 9px;
      font-weight: 600;
      color: #000000;
      line-height: 10px;
    }
    .medal-card.is-locked .medal-card-name {
      color: #646464;
    }
    .medal-card-prog {
      font-size: 7.5px;
      font-weight: 600;
      color: #7A7A7A;
      margin-top: 3px;
      line-height: 1;
    }
    .medal-card.is-earned .medal-card-prog {
      color: #008905;
    }
    .th-panel { display: none; }
    .th-panel.active { display: block; }
    @media (prefers-reduced-motion: reduce) {
      .hof-job-btn-circle { transition: none; }
    }
</style>

<div class="cc-app cc-bg-diag cc-has-nav th-shell <?php echo $activeTab === 'medal' ? 'th-mode-medal' : ''; ?>" id="thAppShell">
  <!-- Brand Header -->
  <header class="cc-brand-header">
    <div class="cc-brand-left">
      <a href="<?php echo base_url('growthhub'); ?>" class="cc-back-btn" aria-label="Kembali ke GrowthHub">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
      </a>
      <div>
        <h1 class="cc-brand-title">Town Hall</h1>
        <p class="cc-brand-subtitle">Recognition | Ranking | Legacy</p>
      </div>
    </div>
    <a href="<?php echo base_url('notif'); ?>" class="cc-notif-btn" aria-label="Notifikasi">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="#000000" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7v4.3l-1.7 2.6A1 1 0 0 0 4.1 17.5h15.8a1 1 0 0 0 .8-1.6L19 13.3V9a7 7 0 0 0-7-7zm0 20a2.5 2.5 0 0 0 2.4-2h-4.8A2.5 2.5 0 0 0 12 22z"/></svg>
      <?php if ($unreadNotifs > 0): ?><span class="cc-notif-dot"></span><?php endif; ?>
    </a>
  </header>

  <!-- Primary 3-Tab Pill -->
  <div class="th-tab-wrap">
    <div class="cc-seg-tabs" role="tablist">
      <button type="button" class="cc-seg-tab <?php echo $activeTab === 'ranking' ? 'active' : ''; ?> js-th-tab" data-tab="ranking">Ranking</button>
      <button type="button" class="cc-seg-tab <?php echo $activeTab === 'hof' ? 'active' : ''; ?> js-th-tab" data-tab="hof">Hall of Fame</button>
      <button type="button" class="cc-seg-tab <?php echo $activeTab === 'medal' ? 'active' : ''; ?> js-th-tab" data-tab="medal">Medal</button>
    </div>
  </div>

  <!-- PANEL 1: RANKING (7A) -->
  <section class="th-panel <?php echo $activeTab === 'ranking' ? 'active' : ''; ?>" id="thPanel-ranking">
    <div class="th-banner-ranking">
      <div class="th-crest-wrap">
        <img src="<?php echo base_url('dist/img/figma/townhall_ranking_crest.png'); ?>" alt="Ranking" class="th-crest-img">
        <div class="th-crest-sub"><?php echo htmlspecialchars($curMeta['sub'], ENT_QUOTES, 'UTF-8'); ?></div>
      </div>
    </div>

    <div class="th-filter-row">
      <select id="thMetricSelect" class="th-dropdown-pill" aria-label="Pilih kategori ranking">
        <?php foreach ($metricMeta as $mKey => $mInfo): ?>
        <option value="<?php echo htmlspecialchars($mKey, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $metric === $mKey ? 'selected' : ''; ?>>
          <?php echo htmlspecialchars($mInfo['label'], ENT_QUOTES, 'UTF-8'); ?>
        </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="th-period-wrap">
      <div class="cc-seg-tabs">
        <a href="<?php echo base_url($routeBase . '?tab=ranking&period=month&metric=' . urlencode($metric)); ?>" class="cc-seg-tab <?php echo $period === 'month' ? 'active' : ''; ?>">Bulan ini</a>
        <span class="cc-seg-divider"></span>
        <a href="<?php echo base_url($routeBase . '?tab=ranking&period=ytd&metric=' . urlencode($metric)); ?>" class="cc-seg-tab <?php echo $period === 'ytd' ? 'active' : ''; ?>">YTD</a>
        <span class="cc-seg-divider"></span>
        <a href="<?php echo base_url($routeBase . '?tab=ranking&period=all&metric=' . urlencode($metric)); ?>" class="cc-seg-tab <?php echo $period === 'all' ? 'active' : ''; ?>">All Time</a>
      </div>
    </div>

    <div class="th-table-head">
      <div>#</div>
      <div>Connector</div>
      <div>Job</div>
      <div><?php echo htmlspecialchars($curMeta['col'], ENT_QUOTES, 'UTF-8'); ?></div>
    </div>

    <div class="th-rank-list">
      <?php if (empty($connectors)): ?>
        <div class="th-empty-state">Belum ada data ranking untuk periode ini.</div>
      <?php else: ?>
        <?php foreach (array_slice($connectors, 0, 12) as $c):
          $rk = (int) ($c['rank'] ?? 0);
          $jobName = (string) ($c['job'] ?? 'Advisor');
          $jobIconKey = (string) ($c['job_icon'] ?? ($c['job_key'] ?? $jobName));
          $barPct = max(0, min(100, (int) ($c['bar_pct'] ?? ($c['consistency'] ?? 0))));
          $valLbl = isset($c['metric_label']) ? (string) $c['metric_label'] : ((int) ($c['consistency'] ?? 0) . '%');
          $pUrl = (string) ($c['photo_url'] ?? '');
        ?>
        <div class="th-rank-row">
          <div class="th-rank-badge">
            <?php if ($rk >= 1 && $rk <= 3): ?>
              <img src="<?php echo base_url('dist/img/figma/rank_laurel_' . $rk . '.png'); ?>" alt="Rank <?php echo $rk; ?>">
            <?php endif; ?>
            <span><?php echo $rk; ?></span>
          </div>
          <div class="th-conn-cell">
            <?php if ($pUrl !== ''): ?>
              <img src="<?php echo htmlspecialchars($pUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars((string) ($c['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" class="th-conn-avatar">
            <?php else: ?>
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="1.8" style="flex-shrink:0;" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="9" r="3"/><path d="M6.5 18.5c1.5-2.5 3.5-3.5 5.5-3.5s4 1 5.5 3.5"/></svg>
            <?php endif; ?>
            <span class="th-conn-name"><?php echo htmlspecialchars((string) ($c['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="th-job-cell">
            <span class="th-job-dot"><?php echo cc_job_icon_svg($jobIconKey, 12, '#FFFFFF'); ?></span>
            <span><?php echo htmlspecialchars($jobName, ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="th-bar-cell">
            <div class="th-bar-pct"><?php echo htmlspecialchars($valLbl, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="th-bar-track"><div class="th-bar-fill" style="width:<?php echo $barPct; ?>%;"></div></div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  <!-- PANEL 2: HALL OF FAME (7B) -->
  <section class="th-panel <?php echo $activeTab === 'hof' ? 'active' : ''; ?>" id="thPanel-hof">
    <div class="hof-hero">
      <img src="<?php echo base_url('dist/img/figma/hof_crown_title.png'); ?>" alt="Hall of Fame" class="hof-title-img">
      <div class="hof-podium-wrap">
        <img src="<?php echo base_url('dist/img/figma/hof_podium_3medals.png'); ?>" alt="Top 3 Podium" class="hof-podium-bg">
        <?php for ($p = 0; $p < 3; $p++):
          $slotCls = $p === 0 ? 'hof-av-1' : ($p === 1 ? 'hof-av-2' : 'hof-av-3');
          $nm = isset($connectors[$p]['name']) ? (string) $connectors[$p]['name'] : 'Top Leader';
          $avUrl = (isset($connectors[$p]['photo_url']) && $connectors[$p]['photo_url'] !== '')
              ? (string) $connectors[$p]['photo_url'] : $avatarFallback;
        ?>
        <img src="<?php echo htmlspecialchars($avUrl, ENT_QUOTES, 'UTF-8'); ?>"
             alt="<?php echo htmlspecialchars($nm, ENT_QUOTES, 'UTF-8'); ?>"
             title="#<?php echo $p + 1; ?> <?php echo htmlspecialchars($nm, ENT_QUOTES, 'UTF-8'); ?>"
             class="hof-podium-avatar <?php echo $slotCls; ?>">
        <?php endfor; ?>
      </div>
    </div>

    <div class="hof-job-filters" role="group" aria-label="Filter kelas Hall of Fame">
      <?php foreach ($hofJobs as $hj): ?>
      <button type="button" class="hof-job-btn js-hof-filter"
              data-job-key="<?php echo htmlspecialchars($hj['key'], ENT_QUOTES, 'UTF-8'); ?>"
              data-job="<?php echo htmlspecialchars($hj['name'], ENT_QUOTES, 'UTF-8'); ?>"
              aria-pressed="false">
        <span class="hof-job-btn-circle">
          <?php echo cc_job_icon_svg($hj['icon'], 20, '#FFFFFF'); ?>
        </span>
        <span><?php echo htmlspecialchars($hj['name'], ENT_QUOTES, 'UTF-8'); ?></span>
      </button>
      <?php endforeach; ?>
    </div>

    <div class="th-rank-list" id="hofRankList">
      <?php
        $hofRows = array_slice($connectors, 3, 12);
        if (empty($hofRows)):
      ?>
        <div class="th-empty-state">Belum ada connector peringkat #4+ untuk periode ini.</div>
      <?php else: ?>
        <?php foreach ($hofRows as $c):
          $jobName = (string) ($c['job'] ?? 'Advisor');
          $jobKeyRow = strtolower(trim((string) ($c['job_key'] ?? '')));
          $jobIconRow = (string) ($c['job_icon'] ?? ($jobKeyRow !== '' ? $jobKeyRow : $jobName));
          $barPct = max(0, min(100, (int) ($c['bar_pct'] ?? ($c['consistency'] ?? 0))));
          $valLbl = isset($c['metric_label']) ? (string) $c['metric_label'] : ((int) ($c['consistency'] ?? 0) . '%');
          $pUrl = (string) ($c['photo_url'] ?? '');
        ?>
        <div class="th-rank-row js-hof-row"
             data-hof-job-key="<?php echo htmlspecialchars($jobKeyRow, ENT_QUOTES, 'UTF-8'); ?>"
             data-hof-job="<?php echo htmlspecialchars(strtolower($jobName), ENT_QUOTES, 'UTF-8'); ?>">
          <div class="th-rank-badge"><span><?php echo (int) ($c['rank'] ?? 0); ?></span></div>
          <div class="th-conn-cell">
            <?php if ($pUrl !== ''): ?>
              <img src="<?php echo htmlspecialchars($pUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars((string) ($c['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" class="th-conn-avatar">
            <?php else: ?>
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="1.8" style="flex-shrink:0;" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="9" r="3"/><path d="M6.5 18.5c1.5-2.5 3.5-3.5 5.5-3.5s4 1 5.5 3.5"/></svg>
            <?php endif; ?>
            <span class="th-conn-name"><?php echo htmlspecialchars((string) ($c['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="th-job-cell">
            <span class="th-job-dot"><?php echo cc_job_icon_svg($jobIconRow, 12, '#FFFFFF'); ?></span>
            <span><?php echo htmlspecialchars($jobName, ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="th-bar-cell">
            <div class="th-bar-pct"><?php echo htmlspecialchars($valLbl, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="th-bar-track"><div class="th-bar-fill" style="width:<?php echo $barPct; ?>%;"></div></div>
          </div>
        </div>
        <?php endforeach; ?>
        <div class="th-empty-state" id="hofEmptyFilter" style="display:none;">Belum ada connector di kelas ini. Ketuk ikon aktif lagi untuk tampilkan semua.</div>
      <?php endif; ?>
    </div>
  </section>

  <!-- PANEL 3: MEDAL (7C) -->
  <section class="th-panel <?php echo $activeTab === 'medal' ? 'active' : ''; ?>" id="thPanel-medal">
    <div class="medal-hero">
      <div class="medal-hero-inner">
        <img src="<?php echo base_url('dist/img/figma/medal_title_emblem.png'); ?>" alt="MEDAL" class="medal-title-img">
        <div class="medal-sub">Pencapaian perjalanan di Connect.</div>
      </div>
    </div>

    <div class="medal-grid">
      <?php foreach ($medals as $m):
        $earned = !empty($m['earned']);
        $l1 = (string) ($m['name_line1'] ?? '');
        $l2 = (string) ($m['name_line2'] ?? '');
        $progLbl = (string) ($m['progress_label'] ?? '');
      ?>
      <div class="medal-card <?php echo $earned ? 'is-earned' : 'is-locked'; ?>"
           title="<?php echo htmlspecialchars((string) ($m['name'] ?? '') . ' (' . $progLbl . ')', ENT_QUOTES, 'UTF-8'); ?>">
        <img src="<?php echo base_url('dist/img/figma/' . basename((string) ($m['img'] ?? 'medal_01_founding_father.png'))); ?>"
             alt="<?php echo htmlspecialchars((string) ($m['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        <div class="medal-card-name">
          <?php echo htmlspecialchars($l1, ENT_QUOTES, 'UTF-8'); ?><br><?php echo htmlspecialchars($l2, ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <div class="medal-card-prog"><?php echo htmlspecialchars($progLbl, ENT_QUOTES, 'UTF-8'); ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <?php $cc_active_nav = 'growthhub'; include APPPATH . 'views/includes/footer.php'; ?>
</div>

<script>
(function(){
  const BASE = <?php echo json_encode(base_url()); ?>;
  const ROUTE_BASE = <?php echo json_encode($routeBase); ?>;
  const PERIOD = <?php echo json_encode($period); ?>;
  const shell = document.getElementById('thAppShell');
  const tabs = document.querySelectorAll('.js-th-tab');
  const panels = {
    ranking: document.getElementById('thPanel-ranking'),
    hof: document.getElementById('thPanel-hof'),
    medal: document.getElementById('thPanel-medal')
  };

  tabs.forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.tab;
      tabs.forEach(t => t.classList.toggle('active', t === btn));
      Object.keys(panels).forEach(k => {
        if (panels[k]) panels[k].classList.toggle('active', k === target);
      });
      if (shell) shell.classList.toggle('th-mode-medal', target === 'medal');
    });
  });

  const metricSelect = document.getElementById('thMetricSelect');
  if (metricSelect) {
    metricSelect.addEventListener('change', () => {
      const m = encodeURIComponent(metricSelect.value);
      const p = encodeURIComponent(PERIOD);
      window.location.href = BASE + ROUTE_BASE + '?tab=ranking&period=' + p + '&metric=' + m;
    });
  }

  let activeHofJobKey = null;
  let activeHofJobName = null;
  const hofButtons = document.querySelectorAll('.js-hof-filter');
  const hofRows = document.querySelectorAll('.js-hof-row');
  const hofEmpty = document.getElementById('hofEmptyFilter');

  hofButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const pickedKey = String(btn.dataset.jobKey || btn.dataset.job || '').toLowerCase();
      const pickedName = String(btn.dataset.job || '').toLowerCase();
      if (activeHofJobKey === pickedKey) {
        activeHofJobKey = null;
        activeHofJobName = null;
      } else {
        activeHofJobKey = pickedKey;
        activeHofJobName = pickedName;
      }
      hofButtons.forEach(b => {
        const bKey = String(b.dataset.jobKey || b.dataset.job || '').toLowerCase();
        const isAct = (activeHofJobKey !== null && bKey === activeHofJobKey);
        b.classList.toggle('active', isAct);
        b.setAttribute('aria-pressed', isAct ? 'true' : 'false');
      });
      let visibleCount = 0;
      hofRows.forEach(row => {
        const rowKey = String(row.dataset.hofJobKey || '').toLowerCase();
        const rowJob = String(row.dataset.hofJob || '').toLowerCase();
        const show = (activeHofJobKey === null || rowKey === activeHofJobKey || rowJob === activeHofJobName);
        row.style.display = show ? '' : 'none';
        if (show) visibleCount++;
      });
      if (hofEmpty) {
        hofEmpty.style.display = (hofRows.length > 0 && visibleCount === 0) ? 'block' : 'none';
      }
    });
  });
})();
</script>
