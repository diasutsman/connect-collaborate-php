<?php
if (!function_exists('cc_job_icon_svg')) {
    include_once APPPATH . 'helpers/cc_ui_icons_helper.php';
}
$activeTab = in_array((string) ($tab ?? 'overview'), array('overview', 'detail', 'history'), true) ? (string) $tab : 'overview';
$unreadNotifs = isset($profile['unread_notifs']) ? (int) $profile['unread_notifs'] : 0;
$rawSex = strtoupper(trim((string) ($profile['sex'] ?? ($profile['user']['Sex'] ?? 'M'))));
$isFemale = in_array($rawSex, array('F', 'P', 'FEMALE', 'PEREMPUAN', 'WANITA'), true);

$detail = isset($stats['detail']) && is_array($stats['detail']) ? $stats['detail'] : array();
$calStates = isset($detail['calendar']) && is_array($detail['calendar']) ? $detail['calendar'] : array();
$firstWeekday = max(1, min(7, (int) ($detail['first_weekday'] ?? 1)));
$monthYm = (string) ($detail['month_ym'] ?? date('Y-m'));
$monthLabel = (string) ($detail['month_label'] ?? date('F Y'));
$prevMonthYm = (string) ($detail['prev_month_ym'] ?? date('Y-m', strtotime('-1 month')));
$nextMonthYm = (string) ($detail['next_month_ym'] ?? date('Y-m', strtotime('+1 month')));
$detailCats = isset($detail['categories']) && is_array($detail['categories']) ? $detail['categories'] : array();
$sayHiCat = $detailCats['say_hi'] ?? array('active_days' => 0, 'days' => (int) date('t'), 'delta' => '0%', 'dir' => 'flat');
$otherCatKeys = array('learning', 'conversation', 'ai_reflect');

$history = isset($stats['history']) && is_array($stats['history']) ? $stats['history'] : array();
$histRange = (string) ($history['range'] ?? 'monthly');
$histEndYm = (string) ($history['end_ym'] ?? date('Y-m'));
$histPrevEnd = (string) ($history['prev_end_ym'] ?? date('Y-m', strtotime('-1 month')));
$histNextEnd = (string) ($history['next_end_ym'] ?? date('Y-m', strtotime('+1 month')));
$histRangeLabel = (string) ($history['range_label'] ?? '');
$bars = isset($history['bars']) && is_array($history['bars']) ? $history['bars'] : (isset($stats['monthly_bars']) && is_array($stats['monthly_bars']) ? $stats['monthly_bars'] : array());
$cmp = isset($history['compare']) && is_array($history['compare']) ? $history['compare'] : array(
    'current_head'  => 'This Month',
    'current_sub'   => '',
    'current_total' => 0,
    'prev_head'     => 'Last Month',
    'prev_sub'      => '',
    'prev_total'    => 0,
    'delta'         => '0%',
    'dir'           => 'flat',
    'vs_label'      => 'vs Last Month',
);

$trend = isset($stats['trend']) && is_array($stats['trend']) ? $stats['trend'] : array();
$trendMonths = isset($trend_months) ? (int) $trend_months : (int) ($stats['trend_months'] ?? 3);
if ($trendMonths !== 6) {
    $trendMonths = 3;
}

$renderDeltaPill = function ($deltaLabel, $dir = 'flat', $extraStyle = '') {
    $cls = 'st-delta-pill';
    $arrow = '';
    if ($dir === 'up') {
        $cls .= ' is-up';
        $arrow = '&uarr; ';
    } elseif ($dir === 'down') {
        $cls .= ' is-down';
        $arrow = '&darr; ';
    } else {
        $cls .= ' is-flat';
    }
    $styleAttr = $extraStyle !== '' ? ' style="' . htmlspecialchars($extraStyle, ENT_QUOTES, 'UTF-8') . '"' : '';
    return '<span class="' . $cls . '"' . $styleAttr . '>' . $arrow . htmlspecialchars((string) $deltaLabel, ENT_QUOTES, 'UTF-8') . '</span>';
};

// Dynamic 9A Growth Trend SVG geometry (supports 3 or 6 months cleanly)
$trendCount = count($trend);
if ($trendCount === 6) {
    $trendXs = array(34, 86, 138, 190, 242, 294);
    $trendPillW = 46;
    $trendPillFont = 10.5;
    $trendLblFont = 9.2;
} else {
    $trendXs = array(66, 164, 264);
    $trendPillW = 60;
    $trendPillFont = 14;
    $trendLblFont = 10.5;
}
$trendMax = 0;
foreach ($trend as $tp) {
    $v = (int) ($tp['val'] ?? 0);
    if ($v > $trendMax) {
        $trendMax = $v;
    }
}
$trendPts = array();
foreach ($trend as $idx => $tp) {
    if (!isset($trendXs[$idx])) {
        break;
    }
    $v = (int) ($tp['val'] ?? 0);
    $x = $trendXs[$idx];
    // Plot between y=44 (top) and y=102 (bottom); flat at y=100 if all zero
    $y = $trendMax > 0 ? (int) round(100 - (($v / $trendMax) * 54)) : 100;
    $trendPts[] = array(
        'x'     => $x,
        'y'     => $y,
        'label' => (string) ($tp['label'] ?? ''),
        'pct'   => (string) ($tp['pct'] ?? '0%'),
        'dir'   => (string) ($tp['dir'] ?? 'flat'),
        'val'   => $v,
    );
}

// Dynamic 9C Multi-series Line Chart geometry (10-step Y-axis gridlines)
$lineXs = array(52, 118, 184, 250, 308);
$rawSeriesMax = 0;
foreach ($bars as $b) {
    foreach (array('say_hi', 'conv', 'learn', 'ai') as $sk) {
        $v = (int) ($b[$sk] ?? 0);
        if ($v > $rawSeriesMax) {
            $rawSeriesMax = $v;
        }
    }
}
$yStepCount = 10;
$yMax = max(10, (int) (ceil($rawSeriesMax / 10) * 10));
if ($rawSeriesMax > 0 && $rawSeriesMax <= 10) {
    $yMax = 10;
}
$yTop = 14;
$yBot = 134;
$ySpan = $yBot - $yTop;

$seriesDefs = array(
    'sayhi' => array('field' => 'say_hi', 'color' => '#BD0306', 'width' => 2.2),
    'conv'  => array('field' => 'conv',   'color' => '#EDA200', 'width' => 2.0),
    'learn' => array('field' => 'learn',  'color' => '#258DEF', 'width' => 2.0),
    'ai'    => array('field' => 'ai',     'color' => '#8E44AD', 'width' => 2.0),
);
$seriesCoords = array();
foreach ($seriesDefs as $sKey => $def) {
    $pts = array();
    foreach (array_slice($bars, 0, 5) as $idx => $b) {
        $x = $lineXs[$idx];
        $val = (int) ($b[$def['field']] ?? 0);
        $y = round($yBot - (($val / max(1, $yMax)) * $ySpan), 1);
        $pts[] = array('x' => $x, 'y' => $y, 'val' => $val);
    }
    $seriesCoords[$sKey] = $pts;
}

// Dynamic 9C Stacked Bar Chart scale
$maxBarTotal = 0;
foreach ($bars as $b) {
    $t = (int) ($b['total'] ?? 0);
    if ($t > $maxBarTotal) {
        $maxBarTotal = $t;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?php echo APP_NAME; ?> | Statistics</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
  <style>
    .st-tab-wrap { padding: 4px 28px 12px; position: relative; z-index: 6; }
    .st-panel { display: none; padding: 0 16px 20px; }
    .st-panel.active { display: block; }
    .st-hero-card {
      position: relative;
      height: 208px;
      border-radius: 18px;
      overflow: hidden;
      margin-top: -16px;
      margin-bottom: 18px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 20px;
    }
    .st-hero-card::before {
      content: '';
      position: absolute;
      inset: 0;
      background: url('<?php echo base_url("dist/img/figma/home_mountain_sunset.png"); ?>') 38% 58% / cover no-repeat;
      transform: scaleX(-1);
      z-index: 0;
    }
    .st-hero-card::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(90deg, rgba(16,22,48,0.44) 0%, rgba(16,22,48,0.12) 55%, transparent 100%);
      pointer-events: none;
      z-index: 1;
    }
    .st-hero-char {
      position: absolute;
      right: -4px;
      bottom: 0;
      height: 86%;
      width: auto;
      object-fit: contain;
      object-position: bottom right;
      transform: scaleX(-1);
      z-index: 2;
      pointer-events: none;
    }
    .st-hero-char.is-female {
      right: -4px;
      height: 86%;
    }
    .st-hero-title,
    .st-hero-sub { position: relative; z-index: 3; }
    .st-hero-title {
      font-size: 25px;
      font-weight: 700;
      font-style: italic;
      color: #FFFFFF;
      line-height: 1.15;
      margin: 0 0 6px;
    }
    .st-hero-sub {
      font-size: 15px;
      font-weight: 600;
      color: #FFFFFF;
      line-height: 19px;
      max-width: 196px;
    }
    .st-sec-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 12px;
    }
    .st-sec-left { display: flex; align-items: center; gap: 8px; font-size: 15px; font-weight: 800; }
    .st-sec-right { font-size: 10px; font-weight: 500; color: #000000; }
    .st-kpi-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-bottom: 16px;
    }
    .st-kpi-card {
      background: #FFFFFF;
      border-radius: 14px;
      padding: 12px 12px 10px;
      box-shadow: var(--cc-shadow-tile);
    }
    .st-kpi-top { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; }
    .st-kpi-name { font-size: 13.5px; font-weight: 700; color: #000000; }
    .st-kpi-bot { display: flex; align-items: flex-end; justify-content: space-between; gap: 6px; }
    .st-kpi-val { font-size: 30px; font-weight: 800; line-height: 1; color: #000000; }
    .st-kpi-vs { font-size: 11px; font-weight: 700; color: #000000; text-align: right; margin-top: 3px; }
    .st-delta-pill {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 3px;
      padding: 3px 9px;
      border-radius: 22px;
      font-size: 11px;
      font-weight: 700;
      white-space: nowrap;
    }
    .st-delta-pill.is-up { background: #A5FFBA; color: #008905; }
    .st-delta-pill.is-down { background: #FFDFDF; color: #BD0306; }
    .st-delta-pill.is-flat { background: #ECECEC; color: #555555; }
    .st-chart-card {
      background: #FFFFFF;
      border-radius: 19px;
      padding: 14px 16px;
      box-shadow: 0 0 4px rgba(0,0,0,0.25);
      margin-bottom: 14px;
    }
    .st-chart-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
    .st-range-pill {
      padding: 4px 10px;
      border-radius: 28px;
      border: 1px solid #AAAAAA;
      background: #FFFFFF;
      font-family: 'Montserrat', sans-serif;
      font-size: 10px;
      font-weight: 600;
      color: #000000;
      cursor: pointer;
    }
    .st-month-banner {
      background: #FFDFDF;
      border-radius: 12px;
      padding: 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }
    .st-month-pct {
      font-size: 30px;
      font-weight: 700;
      line-height: 1;
      color: #000000;
    }

    /* Detail Tab Calendar Heatmap (9B) */
    .st-month-nav {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
      background: #FFFFFF;
      border-radius: 29px;
      padding: 8px 18px;
      box-shadow: var(--cc-shadow-pill);
      margin: 0 auto 14px;
    }
    .st-month-nav a,
    .st-month-nav button {
      border: 0;
      background: transparent;
      font-size: 17px;
      font-weight: 800;
      color: #000000;
      cursor: pointer;
      padding: 0 4px;
      line-height: 1;
      text-decoration: none;
    }
    .st-cal-card {
      background: #FFFFFF;
      border-radius: 18px;
      padding: 16px 14px;
      box-shadow: var(--cc-shadow-tile);
      margin-bottom: 14px;
    }
    .st-sayhi-circle {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: linear-gradient(169deg, #4FE64D 0%, #179A00 100%);
      color: #FFFFFF;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .st-cal-weekdays, .st-cal-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 6px;
      text-align: center;
    }
    .st-cal-weekdays { font-size: 10px; font-weight: 700; margin: 12px 0 8px; color: #000000; }
    .st-cal-cell {
      border-radius: 3px;
      padding: 5px 2px 5px;
      font-size: 12px;
      font-weight: 700;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 3px;
      min-height: 40px;
    }
    .st-cal-cell.empty { background: transparent; }
    .st-cal-cell.ok { background: #A3FFA0; color: #000000; }
    .st-cal-cell.miss { background: #FFBCBC; color: #FC0000; }
    .st-cal-cell.dot { background: #E5E5E5; color: #000000; }
    .st-cal-dot-mark {
      width: 5px;
      height: 5px;
      border-radius: 50%;
      background: #363333;
      display: inline-block;
    }
    .st-detail-stack { display: flex; flex-direction: column; gap: 12px; }

    /* History Tab (9C) */
    .st-hist-pills { display: flex; align-items: center; justify-content: space-between; gap: 4px; padding-bottom: 8px; flex-wrap: nowrap; }
    .st-hist-pill {
      padding: 5px 8px;
      border-radius: 16px;
      border: 1px solid #DCDCDC;
      background: #FFFFFF;
      font-family: var(--cc-font-sans);
      font-size: 9.5px;
      font-weight: 600;
      color: #000000;
      white-space: nowrap;
      cursor: pointer;
    }
    .st-hist-pill.active {
      background: var(--cc-grad-cta);
      border-color: transparent;
      color: #FFFFFF;
    }
    .st-compare-grid {
      display: grid;
      grid-template-columns: 1fr auto 1fr;
      align-items: center;
      gap: 8px;
      text-align: center;
      margin-top: 8px;
    }
    .st-compare-box {
      background: #F4F6FA;
      border-radius: 12px;
      padding: 10px 8px;
    }
    .js-series { transition: opacity 0.16s ease; }
    @media (prefers-reduced-motion: reduce) {
      .js-series { transition: none; }
    }
  </style>
</head>
<body class="hold-transition sidebar-mini cc-figma-body">
<?php include APPPATH . 'views/includes/cc_desktop_shell_start.php'; ?>
<div class="cc-app cc-bg-diag cc-has-nav">
  <header class="cc-brand-header">
    <div class="cc-brand-left">
      <a href="<?php echo base_url('growthhub'); ?>" class="cc-back-btn" aria-label="Kembali ke GrowthHub">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
      </a>
      <div>
        <h1 class="cc-brand-title">Statistics</h1>
        <p class="cc-brand-subtitle">Your Growth Progress &amp; Impact</p>
      </div>
    </div>
    <a href="<?php echo base_url('notif'); ?>" class="cc-notif-btn" aria-label="Notifikasi">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="#000000" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7v4.3l-1.7 2.6A1 1 0 0 0 4.1 17.5h15.8a1 1 0 0 0 .8-1.6L19 13.3V9a7 7 0 0 0-7-7zm0 20a2.5 2.5 0 0 0 2.4-2h-4.8A2.5 2.5 0 0 0 12 22z"/></svg>
      <?php if ($unreadNotifs > 0): ?><span class="cc-notif-dot"></span><?php endif; ?>
    </a>
  </header>

  <div class="st-tab-wrap">
    <div class="cc-seg-tabs" role="tablist">
      <button type="button" class="cc-seg-tab <?php echo $activeTab === 'overview' ? 'active' : ''; ?> js-st-tab" data-tab="overview">Overview</button>
      <button type="button" class="cc-seg-tab <?php echo $activeTab === 'detail' ? 'active' : ''; ?> js-st-tab" data-tab="detail">Detail</button>
      <button type="button" class="cc-seg-tab <?php echo $activeTab === 'history' ? 'active' : ''; ?> js-st-tab" data-tab="history">History</button>
    </div>
  </div>

  <!-- TAB 1: OVERVIEW (9A) -->
  <section class="st-panel <?php echo $activeTab === 'overview' ? 'active' : ''; ?>" id="stPanel-overview">
    <div class="st-hero-card">
      <?php if ($isFemale): ?>
        <img src="<?php echo base_url('dist/img/figma/growthhub_avatar_female.png?v=' . (int) @filemtime(FCPATH . 'dist/img/figma/growthhub_avatar_female.png')); ?>" alt="Growth Explorer" class="st-hero-char is-female">
      <?php else: ?>
        <img src="<?php echo base_url('dist/img/figma/growthhub_avatar_male.png?v=' . (int) @filemtime(FCPATH . 'dist/img/figma/growthhub_avatar_male.png')); ?>" alt="Growth Explorer" class="st-hero-char">
      <?php endif; ?>
      <div class="st-hero-title">Growth progress</div>
      <div class="st-hero-sub">Bangun momentum setiap hari.</div>
    </div>

    <div class="st-sec-head">
      <div class="st-sec-left">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="#BD0306" aria-hidden="true"><rect x="3" y="13" width="4" height="8" rx="1"/><rect x="10" y="9" width="4" height="12" rx="1"/><rect x="17" y="4" width="4" height="17" rx="1"/></svg>
        <span>Activity Summary</span>
      </div>
      <span class="st-sec-right">This Month vs Last Month</span>
    </div>

    <div class="st-kpi-grid">
      <div class="st-kpi-card">
        <div class="st-kpi-top">
          <?php echo cc_icon_people_svg(26, '#D50200'); ?>
          <span class="st-kpi-name">Say Hi</span>
        </div>
        <div class="st-kpi-bot">
          <div class="st-kpi-val"><?php echo (int) ($stats['say_hi']['value'] ?? 0); ?></div>
          <div>
            <?php echo $renderDeltaPill($stats['say_hi']['delta'] ?? '0%', $stats['say_hi']['dir'] ?? 'flat'); ?>
            <div class="st-kpi-vs">vs <?php echo (int) ($stats['say_hi']['prev'] ?? 0); ?></div>
          </div>
        </div>
      </div>

      <div class="st-kpi-card">
        <div class="st-kpi-top">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="#D50200" aria-hidden="true"><path d="M12 3C6.5 3 2 6.8 2 11.5c0 2.1.9 4 2.4 5.5L3 21l4.4-1.5c1.4.5 3 .8 4.6.8 5.5 0 10-3.8 10-8.5S17.5 3 12 3zm-4 9.5a1.2 1.2 0 1 1 0-2.4 1.2 1.2 0 0 1 0 2.4zm4 0a1.2 1.2 0 1 1 0-2.4 1.2 1.2 0 0 1 0 2.4zm4 0a1.2 1.2 0 1 1 0-2.4 1.2 1.2 0 0 1 0 2.4z"/></svg>
          <span class="st-kpi-name">re-Connect</span>
        </div>
        <div class="st-kpi-bot">
          <div class="st-kpi-val"><?php echo (int) ($stats['conversation']['value'] ?? 0); ?></div>
          <div>
            <?php echo $renderDeltaPill($stats['conversation']['delta'] ?? '0%', $stats['conversation']['dir'] ?? 'flat'); ?>
            <div class="st-kpi-vs">vs <?php echo (int) ($stats['conversation']['prev'] ?? 0); ?></div>
          </div>
        </div>
      </div>

      <div class="st-kpi-card">
        <div class="st-kpi-top">
          <svg width="24" height="22" viewBox="0 0 24 24" fill="#D50200" aria-hidden="true"><path d="M2 5c3-.8 6.5-.3 9.5 1.5V20C8.5 18.2 5 17.8 2 18.5V5zm20 0c-3-.8-6.5-.3-9.5 1.5V20c3-1.8 6.5-2.2 9.5-1.5V5z"/></svg>
          <span class="st-kpi-name">Learning</span>
        </div>
        <div class="st-kpi-bot">
          <div class="st-kpi-val"><?php echo (int) ($stats['learning']['value'] ?? 0); ?></div>
          <div>
            <?php echo $renderDeltaPill($stats['learning']['delta'] ?? '0%', $stats['learning']['dir'] ?? 'flat'); ?>
            <div class="st-kpi-vs">vs <?php echo (int) ($stats['learning']['prev'] ?? 0); ?></div>
          </div>
        </div>
      </div>

      <div class="st-kpi-card">
        <div class="st-kpi-top">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="#D50200" aria-hidden="true"><rect x="4" y="7" width="16" height="12" rx="3"/><line x1="12" y1="3" x2="12" y2="7" stroke="#D50200" stroke-width="2"/><circle cx="12" cy="2.5" r="1.5"/><circle cx="9" cy="13" r="1.4" fill="#fff"/><circle cx="15" cy="13" r="1.4" fill="#fff"/></svg>
          <span class="st-kpi-name">Open Market</span>
        </div>
        <div class="st-kpi-bot">
          <div class="st-kpi-val"><?php echo (int) ($stats['ai_reflect']['value'] ?? 0); ?></div>
          <div>
            <?php echo $renderDeltaPill($stats['ai_reflect']['delta'] ?? '0%', $stats['ai_reflect']['dir'] ?? 'flat'); ?>
            <div class="st-kpi-vs">vs <?php echo (int) ($stats['ai_reflect']['prev'] ?? 0); ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Dynamic Growth Trend Area Chart (built from real DB trend) -->
    <div class="st-chart-card">
      <div class="st-chart-head">
        <div style="display:flex;align-items:center;gap:8px;font-size:15px;font-weight:800;">
          <svg width="22" height="16" viewBox="0 0 24 16" fill="none" stroke="#BD0306" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="2 14 9 7 13 11 22 2"/><polyline points="16 2 22 2 22 8"/></svg>
          <span>Growth Trend</span>
        </div>
        <select id="stTrendSelect" class="st-range-pill" aria-label="Rentang Growth Trend">
          <option value="3" <?php echo $trendMonths === 3 ? 'selected' : ''; ?>>Last 3 Months</option>
          <option value="6" <?php echo $trendMonths === 6 ? 'selected' : ''; ?>>Last 6 Months</option>
        </select>
      </div>
      <?php
        $polyPts = array();
        foreach ($trendPts as $pt) {
            $polyPts[] = $pt['x'] . ',' . $pt['y'];
        }
        $polyStr = implode(' ', $polyPts);
        $areaPath = '';
        if (count($trendPts) >= 2) {
            $first = $trendPts[0];
            $last = $trendPts[count($trendPts) - 1];
            $segs = array();
            foreach ($trendPts as $i => $pt) {
                $segs[] = ($i === 0 ? 'M' : 'L') . $pt['x'] . ' ' . $pt['y'];
            }
            $areaPath = implode(' ', $segs) . ' L' . $last['x'] . ' 112 L' . $first['x'] . ' 112 Z';
        }
      ?>
      <svg viewBox="0 0 330 138" width="100%" style="display:block;" role="img" aria-label="Growth Trend <?php echo $trendMonths; ?> Bulan Terakhir">
        <defs>
          <linearGradient id="trendGrad" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#FF8282" stop-opacity="0.82"/>
            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.05"/>
          </linearGradient>
        </defs>
        <?php if ($areaPath !== ''): ?>
          <path d="<?php echo $areaPath; ?>" fill="url(#trendGrad)"/>
          <polyline points="<?php echo $polyStr; ?>" fill="none" stroke="#BD0306" stroke-width="2.2"/>
        <?php endif; ?>
        <line x1="16" y1="112" x2="314" y2="112" stroke="#ADADAD" stroke-width="1"/>
        <?php foreach ($trendPts as $pt):
          $pillBg = $pt['dir'] === 'up' ? '#A5FFBA' : ($pt['dir'] === 'down' ? '#FFDFDF' : '#ECECEC');
          $pillFg = $pt['dir'] === 'up' ? '#008905' : ($pt['dir'] === 'down' ? '#BD0306' : '#555555');
          $pillY = max(4, $pt['y'] - 34);
          $pillW = $trendPillW;
          $pillX = $pt['x'] - ($pillW / 2);
        ?>
          <rect x="<?php echo $pillX; ?>" y="<?php echo $pillY; ?>" width="<?php echo $pillW; ?>" height="24" rx="12" fill="<?php echo $pillBg; ?>"/>
          <text x="<?php echo $pt['x']; ?>" y="<?php echo $pillY + 16; ?>" text-anchor="middle" font-size="<?php echo $trendPillFont; ?>" font-weight="700" fill="<?php echo $pillFg; ?>"><?php echo htmlspecialchars($pt['pct'], ENT_QUOTES, 'UTF-8'); ?></text>
          <circle cx="<?php echo $pt['x']; ?>" cy="<?php echo $pt['y']; ?>" r="4" fill="#BD0306"/>
          <text x="<?php echo $pt['x']; ?>" y="130" text-anchor="middle" font-size="<?php echo $trendLblFont; ?>" font-weight="600" fill="#000000"><?php echo htmlspecialchars($pt['label'], ENT_QUOTES, 'UTF-8'); ?></text>
        <?php endforeach; ?>
      </svg>
    </div>

    <!-- Bottom Monthly Progress Banner -->
    <div class="st-month-banner">
      <div style="display:flex;align-items:center;gap:10px;">
        <?php echo cc_icon_target_dart_svg(32, '#BD0306'); ?>
        <div style="font-size:12px;font-weight:800;line-height:1.25;color:#000000;">This month's<br>progress</div>
      </div>
      <div>
        <div class="st-month-pct"><?php echo (int) ($stats['completion'] ?? 0); ?>%</div>
        <div style="font-size:8.5px;font-weight:600;margin-top:2px;color:#000000;">Core habits completion</div>
      </div>
      <div style="text-align:right;">
        <?php echo $renderDeltaPill($stats['completion_delta'] ?? '0%', $stats['completion_dir'] ?? 'flat'); ?>
        <div style="font-size:8.5px;font-weight:600;margin-top:4px;color:#000000;">vs Last month</div>
      </div>
    </div>
  </section>

  <!-- TAB 2: DETAIL (9B) -->
  <section class="st-panel <?php echo $activeTab === 'detail' ? 'active' : ''; ?>" id="stPanel-detail">
    <div style="text-align:center;">
      <div class="st-month-nav">
        <a href="<?php echo base_url('growthhub/stats?tab=detail&month=' . urlencode($prevMonthYm)); ?>" aria-label="Bulan sebelumnya">&lsaquo;</a>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="#BD0306" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><line x1="3" y1="9" x2="21" y2="9" stroke="#fff" stroke-width="2"/></svg>
        <strong id="stMonthLabel" style="font-size:14px;"><?php echo htmlspecialchars($monthLabel, ENT_QUOTES, 'UTF-8'); ?></strong>
        <a href="<?php echo base_url('growthhub/stats?tab=detail&month=' . urlencode($nextMonthYm)); ?>" aria-label="Bulan berikutnya">&rsaquo;</a>
      </div>
    </div>

    <div class="st-cal-card">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
        <div style="display:flex;align-items:center;gap:12px;">
          <span class="st-sayhi-circle">
            <?php echo cc_icon_people_two_svg(24, '#FFFFFF'); ?>
          </span>
          <div>
            <div style="font-size:15px;font-weight:800;color:#000000;">Say Hi</div>
            <div style="font-size:11px;color:#333333;">Target: 3 orang / hari</div>
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
          <strong style="font-size:13px;"><?php echo (int) $sayHiCat['active_days']; ?> / <?php echo (int) $sayHiCat['days']; ?></strong>
          <?php echo $renderDeltaPill($sayHiCat['delta'] ?? '0%', $sayHiCat['dir'] ?? 'flat'); ?>
        </div>
      </div>

      <div class="st-cal-weekdays">
        <div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div><div>Sun</div>
      </div>
      <div class="st-cal-grid">
        <?php for ($pad = 1; $pad < $firstWeekday; $pad++): ?>
          <div class="st-cal-cell empty" aria-hidden="true"></div>
        <?php endfor; ?>
        <?php foreach ($calStates as $dayNum => $st): ?>
        <div class="st-cal-cell <?php echo htmlspecialchars($st, ENT_QUOTES, 'UTF-8'); ?>">
          <span><?php echo (int) $dayNum; ?></span>
          <?php if ($st === 'ok'): ?>
            <svg width="11" height="11" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10.5l4 4L16 6" stroke="#008905" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <?php elseif ($st === 'miss'): ?>
            <svg width="10" height="10" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4 4l8 8M12 4l-8 8" stroke="#FC0000" stroke-width="2.4" stroke-linecap="round"/></svg>
          <?php else: ?>
            <span class="st-cal-dot-mark" aria-hidden="true"></span>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="st-detail-stack">
      <?php foreach ($otherCatKeys as $ck):
        $oc = $detailCats[$ck] ?? array('title' => ucfirst($ck), 'target' => '', 'icon' => 'robot', 'active_days' => 0, 'days' => (int) ($detail['days_in_month'] ?? 30), 'delta' => '0%', 'dir' => 'flat');
      ?>
      <div class="cc-card-ice">
        <div style="width:44px;color:#D50200;display:flex;justify-content:center;flex-shrink:0;">
          <?php if ($oc['icon'] === 'book'): ?>
            <?php echo cc_icon_open_book_svg(34, '#D50200'); ?>
          <?php elseif ($oc['icon'] === 'chat'): ?>
            <svg width="36" height="32" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="2" aria-hidden="true"><path d="M9.5 4C5.4 4 2 6.8 2 10.2c0 1.8.9 3.4 2.3 4.5L3 18.5l4.1-1.5c.8.2 1.6.3 2.4.3 4.1 0 7.5-2.8 7.5-6.2S13.6 4 9.5 4z"/><path d="M16.5 9.8c3.1.5 5.5 2.7 5.5 5.4 0 1.4-.7 2.7-1.8 3.6l1 2.8-3.2-1.1"/></svg>
          <?php else: ?>
            <svg width="36" height="34" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="2" aria-hidden="true"><rect x="4" y="7" width="16" height="12" rx="3"/><line x1="12" y1="3" x2="12" y2="7"/><path d="M7.5 13h2l1-2 2 4 1-2h3"/></svg>
          <?php endif; ?>
        </div>
        <div style="flex:1;">
          <div style="font-size:15px;font-weight:800;color:#000000;"><?php echo htmlspecialchars((string) $oc['title'], ENT_QUOTES, 'UTF-8'); ?></div>
          <div style="font-size:11px;color:#333333;"><?php echo htmlspecialchars((string) $oc['target'], ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
        <div style="text-align:right;">
          <div style="font-size:12px;font-weight:800;margin-bottom:4px;"><?php echo (int) $oc['active_days']; ?> / <?php echo (int) $oc['days']; ?></div>
          <?php echo $renderDeltaPill($oc['delta'] ?? '0%', $oc['dir'] ?? 'flat'); ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- TAB 3: HISTORY (9C) -->
  <section class="st-panel <?php echo $activeTab === 'history' ? 'active' : ''; ?>" id="stPanel-history">
    <div style="padding:0 12px 10px;">
      <div class="cc-seg-tabs">
        <a href="<?php echo base_url('growthhub/stats?tab=history&range=weekly'); ?>" class="cc-seg-tab <?php echo $histRange === 'weekly' ? 'active' : ''; ?>">Weekly</a>
        <a href="<?php echo base_url('growthhub/stats?tab=history&range=monthly'); ?>" class="cc-seg-tab <?php echo $histRange === 'monthly' ? 'active' : ''; ?>">Monthly</a>
        <a href="<?php echo base_url('growthhub/stats?tab=history&range=all'); ?>" class="cc-seg-tab <?php echo $histRange === 'all' ? 'active' : ''; ?>">All time</a>
      </div>
    </div>

    <div style="text-align:center;">
      <div class="st-month-nav">
        <?php if ($histRange === 'monthly'): ?>
          <a href="<?php echo base_url('growthhub/stats?tab=history&range=monthly&end=' . urlencode($histPrevEnd)); ?>" aria-label="Periode sebelumnya">&lsaquo;</a>
        <?php endif; ?>
        <strong style="font-size:13px;"><?php echo htmlspecialchars($histRangeLabel, ENT_QUOTES, 'UTF-8'); ?></strong>
        <?php if ($histRange === 'monthly'): ?>
          <a href="<?php echo base_url('growthhub/stats?tab=history&range=monthly&end=' . urlencode($histNextEnd)); ?>" aria-label="Periode berikutnya">&rsaquo;</a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Stacked Bar Chart Card (100% real DB bars) -->
    <div class="st-chart-card">
      <div style="display:flex;align-items:center;gap:8px;font-size:14px;font-weight:800;margin-bottom:10px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="#BD0306" aria-hidden="true"><rect x="3" y="13" width="4" height="8" rx="1"/><rect x="10" y="9" width="4" height="12" rx="1"/><rect x="17" y="4" width="4" height="17" rx="1"/></svg>
        <span>Total Aktivitas <?php echo $histRange === 'weekly' ? 'Mingguan' : ($histRange === 'all' ? 'Kuartalan' : 'Bulanan'); ?></span>
      </div>
      <div style="display:grid;grid-template-columns:1fr 94px;gap:8px;align-items:center;">
        <svg viewBox="0 0 250 120" width="100%" role="img" aria-label="Grafik Total Aktivitas">
          <?php
            $yBase = 98;
            $maxBarH = 74;
            $scale = $maxBarTotal > 0 ? ($maxBarH / $maxBarTotal) : 0;
            foreach (array_slice($bars, 0, 5) as $i => $b):
              $x = 8 + $i * 48;
              $h1 = round(((int) ($b['say_hi'] ?? 0)) * $scale, 1);
              $h2 = round(((int) ($b['conv'] ?? 0)) * $scale, 1);
              $h3 = round(((int) ($b['learn'] ?? 0)) * $scale, 1);
              $h4 = round(((int) ($b['ai'] ?? 0)) * $scale, 1);
              $y1 = $yBase - $h1;
              $y2 = $y1 - $h2;
              $y3 = $y2 - $h3;
              $y4 = $y3 - $h4;
              $tot = (int) ($b['total'] ?? 0);
          ?>
            <text x="<?php echo $x + 17; ?>" y="<?php echo max(11, $y4 - 4); ?>" text-anchor="middle" font-size="9.5" font-weight="800" fill="#000000"><?php echo $tot; ?></text>
            <?php if ($h4 > 0): ?><rect x="<?php echo $x; ?>" y="<?php echo $y4; ?>" width="34" height="<?php echo $h4; ?>" rx="2" fill="#F4BAC2"/><?php endif; ?>
            <?php if ($h3 > 0): ?><rect x="<?php echo $x; ?>" y="<?php echo $y3; ?>" width="34" height="<?php echo $h3; ?>" fill="#EB8B93"/><?php endif; ?>
            <?php if ($h2 > 0): ?><rect x="<?php echo $x; ?>" y="<?php echo $y2; ?>" width="34" height="<?php echo $h2; ?>" fill="#DD5759"/><?php endif; ?>
            <?php if ($h1 > 0): ?><rect x="<?php echo $x; ?>" y="<?php echo $y1; ?>" width="34" height="<?php echo $h1; ?>" fill="#B21818"/><?php endif; ?>
            <text x="<?php echo $x + 17; ?>" y="114" text-anchor="middle" font-size="8.5" font-weight="600" fill="#333333"><?php echo htmlspecialchars((string) ($b['label'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></text>
          <?php endforeach; ?>
          <line x1="4" y1="98" x2="246" y2="98" stroke="#CCCCCC" stroke-width="1"/>
        </svg>
        <div style="font-size:9.5px;font-weight:600;display:flex;flex-direction:column;gap:6px;">
          <div><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#B21818;margin-right:5px;"></span>Say Hi</div>
          <div><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#DD5759;margin-right:5px;"></span>re-Connect</div>
          <div><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#EB8B93;margin-right:5px;"></span>Learning</div>
          <div><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#F4BAC2;margin-right:5px;"></span>Open Market</div>
        </div>
      </div>
    </div>

    <!-- Dynamic Multi-series Line Chart Card (100% real DB 5-bucket series + 10-step Y gridlines + pink fill + dots on ALL 4 series) -->
    <div class="st-chart-card">
      <div style="display:flex;align-items:center;gap:8px;font-size:14px;font-weight:800;margin-bottom:8px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#BD0306" stroke-width="2.2" aria-hidden="true"><circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><line x1="8.2" y1="10.7" x2="15.8" y2="6.3"/><line x1="8.2" y1="13.3" x2="15.8" y2="17.7"/></svg>
        <span>Tren per aktivitas</span>
      </div>
      <div class="st-hist-pills">
        <button type="button" class="st-hist-pill active js-line-filter" data-series="all">All</button>
        <button type="button" class="st-hist-pill js-line-filter" data-series="sayhi">Say Hi</button>
        <button type="button" class="st-hist-pill js-line-filter" data-series="conv">re-Connect</button>
        <button type="button" class="st-hist-pill js-line-filter" data-series="learn">Learning</button>
        <button type="button" class="st-hist-pill js-line-filter" data-series="ai">Open Market</button>
      </div>
      <svg viewBox="0 0 330 156" width="100%" role="img" aria-label="Tren per aktivitas">
        <defs>
          <linearGradient id="histSayHiFill" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#F6A6AE" stop-opacity="0.45"/>
            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.02"/>
          </linearGradient>
        </defs>
        <!-- 10-step horizontal gridlines -->
        <g stroke="#EAEAEA" stroke-width="1">
          <?php for ($step = 0; $step <= $yStepCount; $step++):
            $gy = round($yTop + ($step * ($ySpan / $yStepCount)), 1);
          ?>
            <line x1="30" y1="<?php echo $gy; ?>" x2="316" y2="<?php echo $gy; ?>" <?php echo $step === $yStepCount ? 'stroke="#CCCCCC"' : ''; ?>/>
          <?php endfor; ?>
        </g>
        <g font-size="8.5" fill="#555555" text-anchor="end">
          <?php for ($step = 0; $step <= $yStepCount; $step++):
            $gy = round($yTop + ($step * ($ySpan / $yStepCount)), 1);
            $tickVal = (int) round($yMax - ($step * ($yMax / $yStepCount)));
          ?>
            <text x="25" y="<?php echo $gy + 3; ?>"><?php echo $tickVal; ?></text>
          <?php endfor; ?>
        </g>

        <!-- Soft pink area fill under red Say Hi series -->
        <?php if (!empty($seriesCoords['sayhi'])):
          $shPts = $seriesCoords['sayhi'];
          $shD = array();
          foreach ($shPts as $i => $p) {
              $shD[] = ($i === 0 ? 'M' : 'L') . $p['x'] . ' ' . $p['y'];
          }
          $shArea = implode(' ', $shD) . ' L' . $shPts[count($shPts) - 1]['x'] . ' ' . $yBot . ' L' . $shPts[0]['x'] . ' ' . $yBot . ' Z';
        ?>
          <path class="js-series" data-s="sayhi" d="<?php echo $shArea; ?>" fill="url(#histSayHiFill)"/>
        <?php endif; ?>

        <!-- All 4 dynamic series lines + r=3.5 markers -->
        <?php foreach ($seriesDefs as $sKey => $def):
          $pts = $seriesCoords[$sKey] ?? array();
          if (empty($pts)) {
              continue;
          }
          $pathSegs = array();
          foreach ($pts as $i => $p) {
              $pathSegs[] = ($i === 0 ? 'M' : 'L') . $p['x'] . ' ' . $p['y'];
          }
          $pathD = implode(' ', $pathSegs);
        ?>
          <g class="js-series" data-s="<?php echo $sKey; ?>">
            <path d="<?php echo $pathD; ?>" fill="none" stroke="<?php echo $def['color']; ?>" stroke-width="<?php echo $def['width']; ?>"/>
            <?php foreach ($pts as $p): ?>
              <circle cx="<?php echo $p['x']; ?>" cy="<?php echo $p['y']; ?>" r="3.5" fill="<?php echo $def['color']; ?>"/>
            <?php endforeach; ?>
          </g>
        <?php endforeach; ?>

        <!-- X-axis dynamic labels -->
        <g font-size="9" fill="#333333" text-anchor="middle">
          <?php foreach (array_slice($bars, 0, 5) as $idx => $b): ?>
            <text x="<?php echo $lineXs[$idx]; ?>" y="150"><?php echo htmlspecialchars((string) ($b['label'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></text>
          <?php endforeach; ?>
        </g>
      </svg>
    </div>

    <!-- Period Comparison (100% real DB comparison) -->
    <div class="st-chart-card">
      <div style="display:flex;align-items:center;gap:8px;font-size:14px;font-weight:800;margin-bottom:6px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="#BD0306" aria-hidden="true"><rect x="3" y="13" width="4" height="8" rx="1"/><rect x="10" y="9" width="4" height="12" rx="1"/><rect x="17" y="4" width="4" height="17" rx="1"/></svg>
        <span>Perbandingan periode</span>
      </div>
      <div class="st-compare-grid">
        <div class="st-compare-box">
          <div style="font-size:10px;font-weight:700;"><?php echo htmlspecialchars((string) $cmp['current_head'], ENT_QUOTES, 'UTF-8'); ?></div>
          <div style="font-size:9px;color:#555555;"><?php echo htmlspecialchars((string) $cmp['current_sub'], ENT_QUOTES, 'UTF-8'); ?></div>
          <div style="font-size:26px;font-weight:800;margin:4px 0;"><?php echo (int) $cmp['current_total']; ?></div>
          <div style="font-size:9px;color:#333333;">Total Aktivitas</div>
        </div>
        <div>
          <?php echo $renderDeltaPill($cmp['delta'] ?? '0%', $cmp['dir'] ?? 'flat', 'font-size:13px;padding:5px 12px;'); ?>
          <div style="font-size:9.5px;font-weight:600;margin-top:6px;"><?php echo htmlspecialchars((string) $cmp['vs_label'], ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
        <div class="st-compare-box">
          <div style="font-size:10px;font-weight:700;"><?php echo htmlspecialchars((string) $cmp['prev_head'], ENT_QUOTES, 'UTF-8'); ?></div>
          <div style="font-size:9px;color:#555555;"><?php echo htmlspecialchars((string) $cmp['prev_sub'], ENT_QUOTES, 'UTF-8'); ?></div>
          <div style="font-size:26px;font-weight:800;margin:4px 0;"><?php echo (int) $cmp['prev_total']; ?></div>
          <div style="font-size:9px;color:#333333;">Total Aktivitas</div>
        </div>
      </div>
    </div>
  </section>

  <?php $cc_active_nav = 'growthhub'; include APPPATH . 'views/includes/footer.php'; ?>
</div>
<?php include APPPATH . 'views/includes/cc_desktop_shell_end.php'; ?>

<script>
(function(){
  const tabs = document.querySelectorAll('.js-st-tab');
  const panels = {
    overview: document.getElementById('stPanel-overview'),
    detail: document.getElementById('stPanel-detail'),
    history: document.getElementById('stPanel-history')
  };
  tabs.forEach(btn => {
    btn.addEventListener('click', () => {
      const t = btn.dataset.tab;
      tabs.forEach(b => b.classList.toggle('active', b === btn));
      Object.keys(panels).forEach(k => {
        if (panels[k]) panels[k].classList.toggle('active', k === t);
      });
    });
  });

  const trendSel = document.getElementById('stTrendSelect');
  if (trendSel) {
    trendSel.addEventListener('change', () => {
      const url = new URL(window.location.href);
      url.searchParams.set('tab', 'overview');
      url.searchParams.set('trend', trendSel.value);
      window.location.href = url.toString();
    });
  }

  document.querySelectorAll('.js-line-filter').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.js-line-filter').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const s = btn.dataset.series;
      document.querySelectorAll('.js-series').forEach(el => {
        el.style.opacity = (s === 'all' || el.dataset.s === s) ? '1' : '0.14';
      });
    });
  });
})();
</script>
</body>
</html>
