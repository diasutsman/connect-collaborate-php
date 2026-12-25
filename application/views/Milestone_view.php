<?php
$questList     = isset($quest) && is_array($quest) ? $quest : array();
$questDetList  = isset($questdet) && is_array($questdet) ? $questdet : array();
$quest2List    = isset($quest2) && is_array($quest2) ? $quest2 : array();
$questDet2List = isset($questdet2) && is_array($questdet2) ? $questdet2 : array();
$unreadNotifs  = isset($unread_notifs) ? (int) $unread_notifs : 0;
$activeTab     = (isset($active_tab) && $active_tab === 'growth') ? 'growth' : 'milestone';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Mission</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
  <style>
    .cc-ms-hero {
      position: relative;
      background: #8D0204 url('<?php echo base_url("dist/img/figma/home_perf_red_mountain.png"); ?>') center 40% / cover no-repeat;
      padding: 18px 20px 42px;
      color: #FFFFFF;
      overflow: hidden;
    }
    .cc-ms-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(122, 4, 6, 0.88) 0%, rgba(189, 3, 6, 0.72) 55%, rgba(92, 0, 2, 0.88) 100%);
      z-index: 0;
    }
    .cc-ms-hero-inner {
      position: relative;
      z-index: 2;
      max-width: 1140px;
      margin: 0 auto;
    }
    .cc-ms-toprow {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 14px;
    }
    .cc-ms-brand {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: #FFFFFF !important;
      text-decoration: none !important;
    }
    .cc-ms-brand img { width: 28px; height: 28px; object-fit: contain; }
    .cc-ms-brand span {
      font-size: 16px;
      font-weight: 800;
      font-style: italic;
      letter-spacing: 0.4px;
      color: #FFFFFF;
    }
    .cc-ms-h1 {
      font-size: 28px;
      font-weight: 800;
      line-height: 1.15;
      margin: 0 0 6px;
      color: #FFFFFF;
    }
    .cc-ms-sub {
      font-size: 13px;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.92);
      margin: 0;
      line-height: 1.45;
    }
    .cc-ms-tabs-float {
      position: relative;
      z-index: 4;
      margin: -22px auto 18px;
      padding: 0 20px;
    }
    .cc-ms-body {
      max-width: 1140px;
      margin: 0 auto;
      padding: 0 16px 36px;
    }
    .cc-ms-panel { display: none; }
    .cc-ms-panel.active { display: block; }

    /* prod_branch Mission Group Card styled in Figma tokens */
    .cc-ms-group {
      margin-bottom: 20px;
    }
    .cc-ms-group-card {
      position: relative;
      background: #FFFFFF;
      border-radius: 18px;
      box-shadow: 0 6px 20px -6px rgba(0, 0, 0, 0.14);
      border: 1px solid rgba(0, 0, 0, 0.05);
      padding: 18px 18px 20px;
      cursor: pointer;
      transition: box-shadow 0.16s ease, transform 0.16s ease;
    }
    .cc-ms-group-card:hover {
      box-shadow: 0 10px 26px -8px rgba(189, 3, 6, 0.22);
    }
    .cc-ms-group-head-row {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding-right: 54px;
    }
    .cc-ms-fab {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      border: 0;
      background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%);
      color: #FFFFFF;
      font-size: 17px;
      font-weight: 800;
      line-height: 1;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      margin-top: 2px;
      cursor: pointer;
    }
    .cc-ms-fab::before { content: '-'; }
    .cc-ms-group.collapsed .cc-ms-fab::before { content: '+'; }
    .cc-ms-group.collapsed .cc-ms-cards { display: none; }

    .cc-ms-badge-quest {
      position: absolute;
      top: 14px;
      right: 16px;
      text-align: center;
    }
    .cc-ms-badge-icon {
      width: 38px;
      height: 38px;
      border-radius: 12px;
      background: linear-gradient(180deg, #FFCA4B 0%, #F59E0B 100%);
      color: #FFFFFF;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      font-weight: 800;
      box-shadow: 0 3px 10px rgba(245, 158, 11, 0.35);
      margin: 0 auto;
    }
    .cc-ms-badge-ribbon {
      display: inline-block;
      margin-top: -7px;
      background: #BD0306;
      color: #FFEB85;
      font-size: 8px;
      font-weight: 800;
      letter-spacing: 0.5px;
      padding: 2px 7px;
      border-radius: 4px;
      position: relative;
      line-height: 1.2;
    }
    .cc-ms-title {
      font-family: var(--cc-font-sans);
      font-size: 19px;
      font-weight: 800;
      color: #BD0306;
      margin: 0 0 5px;
      line-height: 1.18;
    }
    .cc-ms-subtitle {
      font-size: 12px;
      font-weight: 600;
      color: #6B7280;
      margin: 0 0 14px;
      line-height: 1.4;
    }

    /* Exact prod_branch 4-step Chevron Progress Bar (25% | 50% | 75% | 100%) in Figma crimson */
    .cc-ms-progress-wrap {
      position: relative;
      margin-top: 8px;
      padding-top: 10px;
    }
    .cc-ms-indicator {
      position: absolute;
      top: -4px;
      transform: translateX(-50%);
      font-size: 12px;
      color: #111111;
      z-index: 5;
      line-height: 1;
    }
    .cc-ms-steps {
      display: flex;
      align-items: stretch;
      height: 18px;
      overflow: visible;
    }
    .cc-ms-step {
      position: relative;
      flex: 1;
      height: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
      font-weight: 800;
      color: #FFFFFF;
      line-height: 1;
      clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 50%, calc(100% - 10px) 100%, 0 100%, 10px 50%);
      margin-left: -6px;
    }
    .cc-ms-step:first-child {
      margin-left: 0;
      border-radius: 6px 0 0 6px;
      clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 50%, calc(100% - 10px) 100%, 0 100%);
    }
    .cc-ms-step:last-child {
      border-radius: 0 6px 6px 0;
      clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%, 10px 50%);
    }
    .cc-ms-step.s1 { background: #FFD6DC; color: #7A0406; }
    .cc-ms-step.s2 { background: #FF8A9A; color: #FFFFFF; }
    .cc-ms-step.s3 { background: #E22528; color: #FFFFFF; }
    .cc-ms-step.s4 { background: #8B0002; color: #FFFFFF; }

    /* Sub-mission cards grid (exact prod_branch data + Figma card polish) */
    .cc-ms-cards {
      margin-top: 14px;
      display: grid;
      grid-template-columns: 1fr;
      gap: 12px;
    }
    .cc-ms-item {
      background: #FFFFFF;
      border-radius: 16px;
      padding: 16px;
      box-shadow: 0 4px 16px -6px rgba(0, 0, 0, 0.12);
      border: 1px solid rgba(0, 0, 0, 0.05);
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
    }
    .cc-ms-item.tint-done { background: #FFF0F0; border-color: #F8B4B4; }
    .cc-ms-item.tint-mid  { background: #FEF9E7; border-color: #F8CA12; }
    .cc-ms-item-main {
      flex: 1;
      min-width: 0;
    }
    .cc-ms-item-title {
      font-size: 14.5px;
      font-weight: 800;
      color: #000000;
      margin: 0 0 4px;
      line-height: 1.3;
    }
    .cc-ms-item-desc {
      font-size: 11.5px;
      font-weight: 500;
      color: #6B7280;
      display: block;
      line-height: 1.4;
    }
    .cc-ms-item-foot {
      margin-top: 14px;
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
    }
    .cc-ms-ratio-big {
      font-size: 18px;
      font-weight: 800;
      color: #BD0306;
      line-height: 1;
    }
    .cc-ms-status-txt {
      font-size: 11.5px;
      font-weight: 600;
      color: #111111;
      line-height: 1.35;
    }
    .cc-ms-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      height: 32px;
      padding: 0 16px;
      border-radius: 18px;
      border: 0;
      background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%);
      color: #FFFFFF !important;
      font-family: var(--cc-font-sans);
      font-size: 11.5px;
      font-weight: 700;
      cursor: pointer;
      text-decoration: none !important;
    }
    .cc-ms-btn.alt {
      background: #FFFFFF;
      color: #BD0306 !important;
      border: 1.5px solid #E5B4B5;
    }
    .cc-ms-badge-right {
      width: 44px;
      height: 44px;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0.92;
    }
    .cc-ms-badge-right img {
      width: 40px;
      height: 40px;
      object-fit: contain;
    }
    .cc-ms-empty {
      background: #FFFFFF;
      border-radius: 16px;
      padding: 32px 20px;
      text-align: center;
      color: #646464;
      font-size: 13px;
      font-weight: 600;
      box-shadow: 0 4px 16px -6px rgba(0, 0, 0, 0.08);
    }
    @media (min-width: 769px) {
      .cc-ms-toprow { display: none !important; }
      .cc-ms-hero {
        padding: 32px clamp(24px, 4vw, 48px) 52px;
        border-bottom-left-radius: 28px;
        border-bottom-right-radius: 28px;
      }
      .cc-ms-h1 { font-size: 32px; }
      .cc-ms-sub { font-size: 14px; }
      .cc-ms-group-card { max-width: 680px; }
      .cc-ms-cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
      }
      .cc-ms-body { padding: 0 clamp(24px, 4vw, 48px) 44px; }
    }
    @media (min-width: 1200px) {
      .cc-ms-cards {
        grid-template-columns: repeat(3, minmax(0, 1fr));
      }
    }
  </style>
</head>
<body class="hold-transition sidebar-mini cc-figma-body bd-milestone">
<?php include APPPATH . 'views/includes/cc_desktop_shell_start.php'; ?>
<div class="cc-app cc-bg-canvas cc-has-nav">
  <header class="cc-ms-hero">
    <div class="cc-ms-hero-inner">
      <div class="cc-ms-toprow">
        <a href="<?php echo base_url('home'); ?>" class="cc-ms-brand">
          <img src="<?php echo base_url('dist/img/logo_white.png'); ?>" alt="Connect">
          <span>CONNECT</span>
        </a>
        <a href="<?php echo base_url('notif'); ?>" class="cc-notif-btn" aria-label="Notifikasi" style="color:#FFFFFF;">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="#FFFFFF" aria-hidden="true"><path d="M12 22a2.2 2.2 0 0 0 2.2-2.2h-4.4A2.2 2.2 0 0 0 12 22zm6.8-6v-5.2c0-3.3-1.8-6-5-6.8V3.2a1.8 1.8 0 0 0-3.6 0V4c-3.2.8-5 3.5-5 6.8V16l-2 2v1h17.6v-1l-2-2z"/></svg>
          <?php if ($unreadNotifs > 0): ?><span class="cc-notif-dot" style="background:#FFEB85;"></span><?php endif; ?>
        </a>
      </div>
      <h1 class="cc-ms-h1">My Mission</h1>
      <p class="cc-ms-sub">All missions to reach financial freedom.</p>
    </div>
  </header>

  <div class="cc-ms-tabs-float">
    <div class="cc-seg-tabs" role="tablist">
      <button type="button" class="cc-seg-tab <?php echo $activeTab === 'milestone' ? 'active' : ''; ?>" data-mstab="milestone" role="tab">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 3v18h2.2v-7.2h10.8c.7 0 1.1-.7.8-1.3l-1.9-3.6 1.9-3.6c.3-.6-.1-1.3-.8-1.3H7.2V3H5z"/></svg>
        <span>Milestone</span>
      </button>
      <span class="cc-seg-divider"></span>
      <button type="button" class="cc-seg-tab <?php echo $activeTab === 'growth' ? 'active' : ''; ?>" data-mstab="growth" role="tab">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 4a2 2 0 0 0-2 2v1H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3V6a2 2 0 0 0-2-2H9zm0 3V6h6v1H9z"/></svg>
        <span>Growth Project</span>
      </button>
    </div>
  </div>

  <main class="cc-ms-body">
    <!-- TAB 1: MILESTONE (exact prod_branch data structure + Figma design) -->
    <section class="cc-ms-panel <?php echo $activeTab === 'milestone' ? 'active' : ''; ?>" id="mspanel-milestone">
      <?php if (empty($questList)): ?>
        <div class="cc-ms-empty">Belum ada Milestone aktif saat ini.</div>
      <?php else: ?>
        <?php foreach ($questList as $r):
          $qid = (string) ($r->idQuest ?? '');
          $fulfillTot = 0;
          $totDet = 0;
          $items = array();
          foreach ($questDetList as $d) {
              if ((string) ($d->idQuest ?? '') === $qid) {
                  $items[] = $d;
                  if ((int) ($d->fulfill ?? 0) >= max(1, (int) ($d->jml_times ?? 1))) {
                      $fulfillTot++;
                  }
                  $totDet++;
              }
          }
          $pctQuest = $totDet > 0 ? round(($fulfillTot / $totDet) * 100) : 0;
          if ($totDet > 0 && $fulfillTot >= $totDet) {
              $statusLine = 'Progress mission complete';
          } elseif ($fulfillTot <= 0) {
              $statusLine = 'Progress has not been executed !';
          } else {
              $statusLine = 'Mission in progress of ' . $pctQuest . '%';
          }
        ?>
        <article class="cc-ms-group">
          <div class="cc-ms-group-card js-ms-toggle" role="button" tabindex="0" aria-expanded="true">
            <div class="cc-ms-badge-quest">
              <div class="cc-ms-badge-icon">&#10004;</div>
              <div class="cc-ms-badge-ribbon">QUEST</div>
            </div>
            <div class="cc-ms-group-head-row">
              <button type="button" class="cc-ms-fab" aria-label="Toggle Mission Group"></button>
              <div>
                <h2 class="cc-ms-title"><?php echo htmlspecialchars((string) ($r->title ?? ''), ENT_QUOTES, 'UTF-8'); ?></h2>
                <div class="cc-ms-subtitle">
                  <?php if (!empty($r->titleDesc)): ?>
                    <?php echo htmlspecialchars((string) $r->titleDesc, ENT_QUOTES, 'UTF-8'); ?><br>
                  <?php endif; ?>
                  <?php echo htmlspecialchars($statusLine, ENT_QUOTES, 'UTF-8'); ?>
                </div>
              </div>
            </div>
            <div class="cc-ms-progress-wrap">
              <div class="cc-ms-indicator" style="left:<?php echo max(2, min(98, (int) $pctQuest)); ?>%;">&#9660;</div>
              <div class="cc-ms-steps">
                <div class="cc-ms-step s1"><span>25%</span></div>
                <div class="cc-ms-step s2"><span>50%</span></div>
                <div class="cc-ms-step s3"><span>75%</span></div>
                <div class="cc-ms-step s4"><span>100%</span></div>
              </div>
            </div>
          </div>

          <div class="cc-ms-cards">
            <?php foreach ($items as $d):
              $dFulfill     = (int) ($d->fulfill ?? 0);
              $dRealFulfill = isset($d->real_fulfill) ? (int) $d->real_fulfill : $dFulfill;
              $dJml         = max(1, (int) ($d->jml_times ?? 1));
              $dLevels      = max(1, (int) ($d->numLevel ?? 1));
              $dRedeemable  = (int) ($d->redeemable ?? 0);
              $dRedeem      = (int) ($d->redeem ?? 0);
              $dRepeatable  = (int) ($d->repeatable ?? 0);
              $realProgress = ($dRealFulfill / $dJml) * 100;
              $tintCls      = '';
              if ($dLevels > 1) {
                  if ($dFulfill >= $dJml) $tintCls = 'tint-done';
                  elseif ($realProgress >= (100 / $dLevels)) $tintCls = 'tint-mid';
              }
              $detailUrl = base_url('quest/detail?id=' . urlencode((string) ($d->idQuestdet ?? '')));
            ?>
            <div class="cc-ms-item <?php echo $tintCls; ?>">
              <div class="cc-ms-item-main">
                <a href="<?php echo $detailUrl; ?>">
                  <h3 class="cc-ms-item-title"><?php echo htmlspecialchars((string) ($d->titledet ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
                  <span class="cc-ms-item-desc"><?php echo htmlspecialchars((string) ($d->titledesc ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                </a>

                <div class="cc-ms-item-foot">
                  <?php if ($dFulfill >= $dJml): ?>
                    <a href="<?php echo $detailUrl; ?>" style="display:inline-flex;align-items:center;gap:6px;">
                      <img src="<?php echo base_url('dist/img/game-icons_achievement.png'); ?>" width="20" height="20" alt="">
                      <span class="cc-ms-status-txt">Mission completed!</span>
                    </a>
                    <?php if ($dRedeemable === 1 && ($dRedeem <= 0 || ($dRedeem > 0 && $dRepeatable === 1)) && $realProgress >= (100 / $dLevels)): ?>
                      <button type="button" class="cc-ms-btn btRedeemPrize" data-id="<?php echo htmlspecialchars((string) ($d->idQuestdet ?? ''), ENT_QUOTES, 'UTF-8'); ?>">Redeem</button>
                      <span style="font-size:11.5px;font-weight:700;color:#111;"><i class="fa fa-star" style="color:#F59E0B;"></i> x <?php echo number_format($dRedeem); ?></span>
                    <?php endif; ?>
                  <?php elseif ($dFulfill > 0): ?>
                    <a href="<?php echo $detailUrl; ?>" style="display:inline-flex;align-items:center;gap:8px;">
                      <strong class="cc-ms-ratio-big"><?php echo $dFulfill; ?>/<?php echo $dJml; ?></strong>
                      <span class="cc-ms-status-txt">You are in progress to fulfill this mission</span>
                    </a>
                  <?php else: ?>
                    <a href="<?php echo $detailUrl; ?>" class="cc-ms-btn">Click Here</a>
                  <?php endif; ?>
                </div>
              </div>
              <div class="cc-ms-badge-right">
                <img src="<?php echo base_url('dist/img/mission_success.png'); ?>" alt="">
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

    <!-- TAB 2: GROWTH PROJECT (exact prod_branch data structure + Figma design) -->
    <section class="cc-ms-panel <?php echo $activeTab === 'growth' ? 'active' : ''; ?>" id="mspanel-growth">
      <?php if (empty($quest2List)): ?>
        <div class="cc-ms-empty">Belum ada Growth Project aktif saat ini.</div>
      <?php else: ?>
        <?php foreach ($quest2List as $r):
          $qid = (string) ($r->idQuest ?? '');
          $fulfillTot = 0;
          $totDet = 0;
          $items = array();
          foreach ($questDet2List as $d) {
              if ((string) ($d->idQuest ?? '') === $qid) {
                  $items[] = $d;
                  $isFin = (isset($d->finish) && (string) $d->finish === '1') || (isset($d->stats) && (string) $d->stats === 'A');
                  if ($isFin) $fulfillTot++;
                  $totDet++;
              }
          }
          $pctQuest = $totDet > 0 ? round(($fulfillTot / $totDet) * 100) : 0;
          if ($totDet > 0 && $fulfillTot >= $totDet) {
              $statusLine = 'Progress mission complete';
          } elseif ($fulfillTot <= 0) {
              $statusLine = 'Progress has not been executed !';
          } else {
              $statusLine = 'Mission in progress of ' . $pctQuest . '%';
          }
        ?>
        <article class="cc-ms-group">
          <div class="cc-ms-group-card js-ms-toggle" role="button" tabindex="0" aria-expanded="true">
            <div class="cc-ms-badge-quest">
              <div class="cc-ms-badge-icon">&#10004;</div>
              <div class="cc-ms-badge-ribbon">QUEST</div>
            </div>
            <div class="cc-ms-group-head-row">
              <button type="button" class="cc-ms-fab" aria-label="Toggle Growth Project Group"></button>
              <div>
                <h2 class="cc-ms-title"><?php echo htmlspecialchars((string) ($r->title ?? ''), ENT_QUOTES, 'UTF-8'); ?></h2>
                <div class="cc-ms-subtitle">
                  <?php if (!empty($r->titleDesc)): ?>
                    <?php echo htmlspecialchars((string) $r->titleDesc, ENT_QUOTES, 'UTF-8'); ?><br>
                  <?php endif; ?>
                  <?php echo htmlspecialchars($statusLine, ENT_QUOTES, 'UTF-8'); ?>
                </div>
              </div>
            </div>
            <div class="cc-ms-progress-wrap">
              <div class="cc-ms-indicator" style="left:<?php echo max(2, min(98, (int) $pctQuest)); ?>%;">&#9660;</div>
              <div class="cc-ms-steps">
                <div class="cc-ms-step s1"><span>25%</span></div>
                <div class="cc-ms-step s2"><span>50%</span></div>
                <div class="cc-ms-step s3"><span>75%</span></div>
                <div class="cc-ms-step s4"><span>100%</span></div>
              </div>
            </div>
          </div>

          <div class="cc-ms-cards">
            <?php foreach ($items as $d):
              $parentNm    = (string) ($d->parentNm ?? '');
              $parentStats = (string) ($d->parentStats ?? '');
              $dStats      = (string) ($d->stats ?? '');
              $dReason     = (string) ($d->reason ?? '');
              $dRedeemable = (int) ($d->redeemable ?? 0);
              $dRedeem     = (int) ($d->redeem ?? 0);
              $dRepeatable = (int) ($d->repeatable ?? 0);
              $detailUrl   = base_url('quest/detail?id=' . urlencode((string) ($d->idQuestdet ?? '')));
            ?>
            <div class="cc-ms-item">
              <div class="cc-ms-item-main">
                <a href="<?php echo $detailUrl; ?>">
                  <h3 class="cc-ms-item-title"><?php echo htmlspecialchars((string) ($d->titledet ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
                  <span class="cc-ms-item-desc"><?php echo htmlspecialchars((string) ($d->titledesc ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                </a>

                <div class="cc-ms-item-foot">
                  <?php if ($parentNm === '' || $parentStats === 'A'): ?>
                    <?php if ($dStats === 'A'): ?>
                      <a href="<?php echo $detailUrl; ?>" style="display:inline-flex;align-items:center;gap:6px;">
                        <img src="<?php echo base_url('dist/img/game-icons_achievement.png'); ?>" width="20" height="20" alt="">
                        <span class="cc-ms-status-txt">Mission completed!</span>
                      </a>
                      <?php if ($dRedeemable === 1 && ($dRedeem <= 0 || ($dRedeem > 0 && $dRepeatable === 1))): ?>
                        <button type="button" class="cc-ms-btn btRedeemPrize" data-id="<?php echo htmlspecialchars((string) ($d->idQuestdet ?? ''), ENT_QUOTES, 'UTF-8'); ?>">Redeem</button>
                        <span style="font-size:11.5px;font-weight:700;color:#111;"><i class="fa fa-star" style="color:#F59E0B;"></i> x <?php echo number_format($dRedeem); ?></span>
                      <?php endif; ?>
                    <?php else: ?>
                      <a href="<?php echo $detailUrl; ?>" class="cc-ms-btn alt">Click Here</a>
                      <?php if ($dStats === '' || $dStats === 'R'): ?>
                        <a href="<?php echo base_url('progress?q=' . urlencode((string) ($d->idQuestdet ?? ''))); ?>" class="cc-ms-btn">Submit Progress</a>
                      <?php endif; ?>
                      <?php if ($dStats === 'R'): ?>
                        <a href="javascript:void(0)" class="btViewReason cc-ms-status-txt" style="width:100%;color:#BD0306;" data-reason="<?php echo htmlspecialchars($dReason, ENT_QUOTES, 'UTF-8'); ?>">
                          Your progress has been rejected <b>(View reason..)</b>
                        </a>
                      <?php elseif ($dStats === 'P'): ?>
                        <span class="cc-ms-status-txt" style="width:100%;color:#9C6500;">Your progress is being reviewed !</span>
                      <?php endif; ?>
                    <?php endif; ?>
                  <?php else: ?>
                    <span class="cc-ms-status-txt" style="color:#6B7280;"><i class="fa fa-lock"></i> &nbsp;Locked until <?php echo htmlspecialchars($parentNm, ENT_QUOTES, 'UTF-8'); ?> finished !</span>
                  <?php endif; ?>
                </div>
              </div>
              <div class="cc-ms-badge-right">
                <img src="<?php echo base_url('dist/img/mission_success.png'); ?>" alt="">
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  </main>

  <?php $cc_active_nav = 'milestone'; $cc_has_custom_figma_nav = true; include APPPATH . 'views/includes/cc_bottom_nav.php'; include APPPATH . 'views/includes/footer.php'; ?>
</div>
<?php include APPPATH . 'views/includes/cc_desktop_shell_end.php'; ?>

<?php include "includes/notify-dialog.php"; ?>
<?php include "includes/reason-dialog.php"; ?>

<script>
(function() {
  var BASE = <?php echo json_encode(base_url()); ?>;

  document.querySelectorAll('[data-mstab]').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var target = btn.getAttribute('data-mstab');
      document.querySelectorAll('[data-mstab]').forEach(function(b) { b.classList.toggle('active', b === btn); });
      document.querySelectorAll('.cc-ms-panel').forEach(function(p) { p.classList.toggle('active', p.id === 'mspanel-' + target); });
    });
  });

  document.querySelectorAll('.js-ms-toggle').forEach(function(card) {
    card.addEventListener('click', function() {
      var grp = card.closest('.cc-ms-group');
      if (!grp) return;
      var collapsed = grp.classList.toggle('collapsed');
      card.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
    });
  });

  if (window.jQuery) {
    jQuery(function($) {
      $('body').on('click', '.btRedeemPrize', function() {
        var id = $(this).attr('data-id');
        $.ajax({
          url: BASE + 'Quest/redeem',
          type: 'POST',
          dataType: 'html',
          data: 'quest=' + encodeURIComponent(id),
          success: function() { $('#notifyDialog').modal('show'); },
          error: function() { alert('Error when redeem this quest\'s prize !'); }
        });
      });

      $('body').on('click', '.btViewReason', function() {
        var reason = $(this).attr('data-reason') || '';
        $('#reasonBox').val(reason);
        $('#reasonDialog').modal('show');
      });
    });
  }
})();
</script>
</body>
</html>
