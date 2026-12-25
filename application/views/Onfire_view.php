<?php
$board = isset($board) && is_array($board) ? $board : array();
$rows = isset($board['rows']) && is_array($board['rows']) ? $board['rows'] : array();
$periods = isset($board['periods']) && is_array($board['periods']) ? $board['periods'] : array();
$selectedPeriod = isset($board['selected_period']) && is_array($board['selected_period']) ? $board['selected_period'] : null;
$selectedPeriodId = $selectedPeriod ? (int) $selectedPeriod['period_id'] : 0;
$dateLabel = (string) ($board['date_label'] ?? date('d M Y'));
$momentumName = (string) ($board['momentum_name'] ?? 'ON FIRE');
$achievedCount = (int) ($board['achieved_count'] ?? 0);
$progressCount = (int) ($board['progress_count'] ?? 0);
$totalAgents = (int) ($board['total_agents'] ?? 0);
$hasMore = !empty($board['has_more']);
$showAll = !empty($show_all);

$ofCssVer = (int) @filemtime(FCPATH . 'dist/css/cc-onfire-figma.css');
$laurelSvg = '<svg viewBox="0 0 18 30" fill="none" aria-hidden="true"><path d="M13 3C7 6 4 11 4 15c0 4 3 9 9 12" stroke="#B77905" stroke-width="2" stroke-linecap="round"/><path d="M8 6c-2.2-.3-3.8.5-4.5 2 1.8.8 3.4.5 4.5-2Zm-2.5 5c-2.2 0-3.7 1-4.1 2.6 1.9.5 3.4 0 4.1-2.6Zm-.2 5.4c-2.1.5-3.4 1.8-3.5 3.4 2 .2 3.3-.6 3.5-3.4Zm2.3 5c-1.8 1-2.6 2.5-2.3 4.1 1.9-.3 2.9-1.4 2.3-4.1Z" fill="#D99B16"/></svg>';
$crownSvg = '<svg width="13" height="11" viewBox="0 0 24 20" fill="currentColor" aria-hidden="true"><path d="M2 16L4 5l5.5 4.5L12 3l2.5 6.5L20 5l2 11H2Zm1 2h18v2H3v-2Z"/></svg>';
$userOutlineSvg = '<svg class="cc-of-avatar-svg" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="18" r="15"/><circle cx="18" cy="13.5" r="4.6"/><path d="M9.5 28.2c1.8-4.1 5-6.2 8.5-6.2s6.7 2.1 8.5 6.2"/></svg>';

$cc_has_custom_figma_nav = true;
$cc_active_nav = 'home';
?>
<!DOCTYPE html>
<html lang="id" class="cc-figma-html">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | ON FIRE</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
  <link rel="stylesheet" href="<?php echo base_url('dist/css/cc-onfire-figma.css?v=' . $ofCssVer); ?>">
</head>
<body class="hold-transition sidebar-mini cc-figma-body cc-onfire-body">
<?php include APPPATH . 'views/includes/cc_desktop_shell_start.php'; ?>

<main class="cc-of-shell" id="onfireRoot">
  <!-- Curved Crimson Wave Hero (Matches Figma ON FIRE.png 1:1) -->
  <header class="cc-of-hero">
    <div class="cc-of-hero-inner">
      <div class="cc-of-hero-top">
        <a href="<?php echo base_url('home'); ?>" class="cc-of-hero-back" aria-label="Kembali ke Beranda">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <a href="<?php echo base_url('leaderboard'); ?>" class="cc-of-podium-btn" aria-label="Buka Leaderboard">
          <svg width="28" height="24" viewBox="0 0 28 24" fill="currentColor" aria-hidden="true">
            <rect x="16" y="2" width="10" height="4.2" rx="2.1"/>
            <rect x="9" y="9.5" width="17" height="4.2" rx="2.1"/>
            <rect x="2" y="17" width="24" height="4.2" rx="2.1"/>
          </svg>
        </a>
      </div>

      <div class="cc-of-brand-row">
        <svg class="cc-of-flame-svg" viewBox="0 0 40 46" fill="none" aria-hidden="true">
          <path d="M18.2 2.5C21.4 9.2 15.8 14.3 13 18.8C10.5 22.8 11.4 27.6 15.2 29.8C13.6 26.8 14.9 23.6 17.6 21.8C18.2 26.4 22.7 28.4 23.2 33.4C23.5 36.4 21.6 39.2 18.8 40.5C26.5 39.4 33 32.8 33 24.4C33 19.3 30.8 14.5 27.2 11C27.5 14.6 25.3 17.4 22.7 18.4C25.2 12.6 24.1 6.4 18.2 2.5Z" fill="#FFFFFF"/>
          <path d="M18.6 43.2C10.2 43.2 4 36.9 4 28.5C4 21.8 8.3 16.5 13 12C15.9 9.2 17.7 6 17.6 2C24.5 5.4 26.5 12 24 17.8C26.4 16.6 28.2 13.7 27.9 10.2C32.4 14 35 19.6 35 25.4C35 35.3 27.7 43.2 18.6 43.2ZM19.4 39.4C22.2 38.4 24.4 35.8 24.4 32.5C24.4 28.2 20.6 25.7 19.4 21.8C16.9 23.8 15.6 26.7 16.6 29.8C13.9 28.2 12.6 25.2 13.5 22.1C10.9 24.4 9.5 27.4 9.5 30.8C9.5 35.8 13.8 39.4 19.4 39.4Z" fill="#FFFFFF"/>
        </svg>
        <div class="cc-of-wordmark">
          <span class="cc-of-word-on">ON</span>
          <span class="cc-of-word-fire"><span>FIRE</span></span>
        </div>
      </div>

      <p class="cc-of-subtitle">Momentum, Pencapaian dan Para Achiever</p>
    </div>
  </header>

  <section class="cc-of-content">
    <!-- Desktop Summary KPI Strip (>=769px only; mobile stays 1:1 clean Figma) -->
    <div class="cc-of-kpi-strip" aria-label="Ringkasan Pencapaian">
      <div class="cc-of-kpi-box">
        <div class="cc-of-kpi-lbl">Total Achiever</div>
        <div class="cc-of-kpi-val is-red"><?php echo number_format($achievedCount); ?></div>
      </div>
      <div class="cc-of-kpi-box">
        <div class="cc-of-kpi-lbl">Sedang Berjalan</div>
        <div class="cc-of-kpi-val"><?php echo number_format($progressCount); ?></div>
      </div>
      <div class="cc-of-kpi-box">
        <div class="cc-of-kpi-lbl">Total Advisor</div>
        <div class="cc-of-kpi-val"><?php echo number_format($totalAgents); ?></div>
      </div>
    </div>

    <div class="cc-of-card">
      <div class="cc-of-card-head">
        <div class="cc-of-trophy-wrap">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M6 3h12v2h3v3.2a4 4 0 0 1-3.4 3.96A5.6 5.6 0 0 1 13 15.8V18h3.5v2h-9v-2H11v-2.2a5.6 5.6 0 0 1-4.6-3.64A4 4 0 0 1 3 8.2V5h3V3Zm-1 4v1.2a2 2 0 0 0 1.2 1.84A5.5 5.5 0 0 1 6 8.5V7H5Zm14 0h-1v1.5c0 .52-.07 1.03-.2 1.54A2 2 0 0 0 19 8.2V7Z"/>
            <path d="M12 6.2l.85 1.72 1.9.28-1.38 1.34.33 1.9L12 10.55l-1.7.89.33-1.9-1.38-1.34 1.9-.28L12 6.2Z" fill="#FFFFFF"/>
          </svg>
          <span class="cc-of-campaign-tag"><?php echo htmlspecialchars($momentumName, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>

        <label class="cc-of-date-pill-wrap" aria-label="Pilih Periode Tanggal">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/><circle cx="8" cy="14" r="1" fill="currentColor"/><circle cx="12" cy="14" r="1" fill="currentColor"/><circle cx="16" cy="14" r="1" fill="currentColor"/></svg>
          <span id="onfireDateLabel"><?php echo htmlspecialchars($dateLabel, ENT_QUOTES, 'UTF-8'); ?></span>
          <?php if (count($periods) > 1): ?>
            <select id="onfirePeriodSelect" class="cc-of-date-select" aria-label="Pilih Periode ON FIRE">
              <?php foreach ($periods as $p): ?>
                <option value="<?php echo (int) $p['period_id']; ?>" <?php echo ((int) $p['period_id'] === $selectedPeriodId) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($p['date_label'] . ' (' . $p['period_type'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                </option>
              <?php endforeach; ?>
            </select>
          <?php endif; ?>
        </label>
      </div>

      <?php if (empty($rows)): ?>
        <div class="cc-of-empty">Belum ada data pencapaian produksi untuk periode ini.</div>
      <?php else: ?>
        <div class="cc-of-list" id="onfireList">
          <?php foreach ($rows as $r):
            $rank = (int) $r['rank'];
            $rankCls = $rank <= 3 ? ('is-rank-' . $rank) : '';
            $state = (string) $r['state'];
            $pct = (int) $r['pct'];
            $barWidth = max(32, min(100, $pct));
          ?>
          <div class="cc-of-row" data-rank="<?php echo $rank; ?>" data-state="<?php echo htmlspecialchars($state, ENT_QUOTES, 'UTF-8'); ?>">
            <span class="cc-of-rank-dot <?php echo $rankCls; ?>"><?php echo $rank; ?></span>

            <?php if ($r['photo_url'] !== ''): ?>
              <img class="cc-of-avatar" src="<?php echo htmlspecialchars($r['photo_url'], ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy">
            <?php else: ?>
              <?php echo $userOutlineSvg; ?>
            <?php endif; ?>

            <div class="cc-of-name" title="<?php echo htmlspecialchars($r['agent_name'], ENT_QUOTES, 'UTF-8'); ?>">
              <?php echo htmlspecialchars($r['agent_name'], ENT_QUOTES, 'UTF-8'); ?>
            </div>

            <?php if ($state === 'achieved'): ?>
              <div class="cc-of-achieved-badge" aria-label="Achieved">
                <span class="cc-of-laurel-l"><?php echo $laurelSvg; ?></span>
                <?php echo $crownSvg; ?>
                <span>ACHIEVED</span>
                <span class="cc-of-laurel-r"><?php echo $laurelSvg; ?></span>
              </div>
            <?php elseif ($state === 'progress'): ?>
              <div class="cc-of-bar-track" role="progressbar" aria-valuenow="<?php echo $pct; ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="cc-of-bar-fill" style="width:<?php echo $barWidth; ?>%;">
                  <span class="cc-of-bar-pct"><?php echo $pct; ?>%</span>
                </div>
              </div>
            <?php else: ?>
              <div class="cc-of-bar-zero" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>

        <?php if ($hasMore && !$showAll): ?>
          <div class="cc-of-more-wrap">
            <a class="cc-of-more-btn" href="<?php echo base_url('onfire?period_id=' . $selectedPeriodId . '&show=all'); ?>">
              Tampilkan Semua (<?php echo number_format($totalAgents); ?> Advisor)
            </a>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php include APPPATH . 'views/includes/cc_bottom_nav.php'; ?>
<?php include APPPATH . 'views/includes/footer.php'; ?>
<?php include APPPATH . 'views/includes/cc_desktop_shell_end.php'; ?>

<script>
(function () {
  var sel = document.getElementById('onfirePeriodSelect');
  if (sel) {
    sel.addEventListener('change', function () {
      var url = new URL(window.location.href);
      url.searchParams.set('period_id', sel.value);
      window.location.href = url.toString();
    });
  }
})();
</script>
</body>
</html>
