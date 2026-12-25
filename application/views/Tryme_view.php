<?php
$mastery = isset($skill_mastery) && is_array($skill_mastery) ? $skill_mastery : array();
$masterSkillsList = isset($master_skills) && is_array($master_skills) ? $master_skills : array();
$progressSkillNames = array();
$quickDrillSkills = array();
$customCaseSkills = array();
foreach ($masterSkillsList as $msRow) {
    $sn = trim((string) ($msRow['skill_name'] ?? ''));
    if ($sn === '') {
        continue;
    }
    $progressSkillNames[] = $sn;
    if ((int) ($msRow['show_in_quickdrill'] ?? 1) === 1) {
        $quickDrillSkills[] = array(
            'name' => $sn,
            'desc' => trim((string) ($msRow['description'] ?? '')),
        );
    }
    if ((int) ($msRow['show_in_custom'] ?? 1) === 1) {
        $customCaseSkills[] = $sn;
    }
}
foreach (array_keys($mastery) as $mName) {
    if (!in_array($mName, $progressSkillNames, true)) {
        $progressSkillNames[] = $mName;
    }
}
$defaultPickedSkill = !empty($quickDrillSkills) ? $quickDrillSkills[0]['name'] : (!empty($progressSkillNames) ? $progressSkillNames[0] : 'Handling Objection');
$historyList = isset($history) && is_array($history) ? $history : array();

$starSvg = '<svg width="19" height="19" viewBox="0 0 24 24" fill="#FCD53F" aria-hidden="true"><path d="M12 2.4c.5 0 .95.28 1.17.73l2.36 4.78 5.27.77c.5.07.91.42 1.06.9.16.48.03 1.01-.33 1.36l-3.82 3.72.9 5.25c.09.5-.12 1-.52 1.29a1.3 1.3 0 0 1-1.38.1L12 18.82l-4.71 2.48a1.3 1.3 0 0 1-1.38-.1c-.4-.29-.61-.79-.52-1.29l.9-5.25-3.82-3.72a1.3 1.3 0 0 1-.33-1.36c.15-.48.56-.83 1.06-.9l5.27-.77 2.36-4.78c.22-.45.67-.73 1.17-.73z"/></svg>';
$checkSvg = '<svg width="11" height="11" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3.2 8.4l3.1 3.1 6.5-6.8" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$arrowRight24 = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>';
$backArrowSvg = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="11 6 5 12 11 18"/></svg>';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?php echo APP_NAME; ?> | TRY ME</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
  <style>
    .tm-screen { display: none; }
    .tm-screen.active { display: block; }

    /* 11A Hero */
    .tm-hero {
      position: relative;
      height: 274px;
      background: url('<?php echo base_url("dist/img/figma/hero_red_wave.png"); ?>') center / cover no-repeat;
      overflow: hidden;
    }
    .tm-hero-cutout {
      position: absolute;
      left: 10px;
      bottom: 0;
      width: auto;
      height: 222px;
      object-fit: contain;
      object-position: bottom left;
      z-index: 2;
      pointer-events: none;
    }
    .tm-hero-copy {
      position: absolute;
      right: 12px;
      top: 52px;
      width: 218px;
      z-index: 3;
      color: #FFFFFF;
    }
    .tm-hero-title-row { display: flex; align-items: center; gap: 8px; }
    .tm-hero-title {
      font-size: 35px;
      font-weight: 800;
      font-style: italic;
      line-height: 1;
      margin: 0;
      letter-spacing: -0.3px;
    }
    .tm-hero-sub { font-size: 11.5px; font-weight: 700; margin-top: 3px; line-height: 1.2; }
    .tm-hero-desc {
      margin-left: 58px;
      margin-top: 18px;
      font-size: 15px;
      font-weight: 500;
      line-height: 18px;
      max-width: 148px;
      color: #FFFFFF;
    }
    .tm-tabs-float {
      position: relative;
      z-index: 6;
      margin: -21px 28px 18px;
    }
    .tm-mode-list { padding: 0 16px; display: flex; flex-direction: column; gap: 14px; }

    /* Sub-Hero (11B, 11C, 11C-1, 11C-2) */
    .tm-sub-hero {
      position: relative;
      min-height: 210px;
      background: url('<?php echo base_url("dist/img/figma/hero_red_wave.png"); ?>') center / cover no-repeat;
      padding: 48px 24px 44px;
      text-align: center;
      color: #FFFFFF;
    }
    .tm-sub-hero.compact {
      min-height: 138px;
      padding: 46px 24px 36px;
    }
    .tm-back-link {
      position: absolute;
      left: 16px;
      top: 18px;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: rgba(255,255,255,0.2);
      color: #FFFFFF;
      border: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }
    .tm-sub-title {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      font-size: 27px;
      font-weight: 800;
      font-style: italic;
      margin: 0 0 10px;
    }
    .tm-wizard-hero-title {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      font-size: 15px;
      font-weight: 800;
      font-style: italic;
      line-height: 1.2;
      margin: 0;
    }
    .tm-sub-desc {
      font-size: 12.5px;
      font-weight: 500;
      line-height: 1.45;
      max-width: 280px;
      margin: 0 auto;
    }
    .tm-sheet {
      position: relative;
      z-index: 5;
      margin: -24px 16px 18px;
      background: #FFFFFF;
      border-radius: 18px;
      padding: 18px 16px 22px;
      box-shadow: var(--cc-shadow-soft);
      min-height: 460px;
    }

    /* 11B Difficulty Cards */
    .tm-diff-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
      margin: 16px 0 20px;
    }
    .tm-diff-card {
      position: relative;
      border: 1px solid #D2D2D2;
      border-radius: 10px;
      background: #FFFFFF;
      padding: 16px 6px 14px;
      text-align: center;
      box-shadow: 0 3px 10px rgba(0,0,0,0.08);
      cursor: pointer;
      transition: background 0.15s ease, border-color 0.15s ease, transform 0.14s ease;
    }
    .tm-diff-card.selected {
      background: #FEE9EE;
      border-color: transparent;
    }
    .tm-diff-check {
      display: none;
      position: absolute;
      top: 7px;
      right: 7px;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: var(--cc-red-primary);
      color: #FFFFFF;
      align-items: center;
      justify-content: center;
    }
    .tm-diff-card.selected .tm-diff-check { display: inline-flex; }
    .tm-stars {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 2px;
      margin-bottom: 8px;
      min-height: 20px;
    }
    .tm-diff-name { font-size: 12.5px; font-weight: 800; color: #000000; margin-bottom: 6px; }
    .tm-diff-desc { font-size: 9.5px; font-weight: 500; color: #222222; line-height: 1.32; }

    /* 11C Radio Cards */
    .tm-radio-card {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      border: 1px solid #C7C7C7;
      border-radius: 14px;
      min-height: 49px;
      padding: 10px 14px;
      margin-bottom: 12px;
      cursor: pointer;
      background: #FFFFFF;
      transition: border-color 0.14s ease, background 0.14s ease;
    }
    .tm-radio-card.selected {
      border-color: var(--cc-red-primary);
      background: #FFF7F7;
    }
    .tm-radio-title { font-size: 15px; font-weight: 700; color: #000000; line-height: 1.25; margin-bottom: 2px; }
    .tm-radio-desc { font-size: 10px; font-weight: 400; color: #333333; line-height: 1.3; }
    .tm-radio-dot {
      width: 19px;
      height: 19px;
      border-radius: 50%;
      border: 1px solid #959595;
      flex-shrink: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .tm-radio-card.selected .tm-radio-dot {
      border-color: var(--cc-red-primary);
      background: var(--cc-red-primary);
      box-shadow: inset 0 0 0 3.5px #FFFFFF;
    }

    /* 11C-2 Stepper & Toggle */
    .tm-stepper {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 6px;
      position: relative;
      margin-bottom: 22px;
      text-align: center;
    }
    .tm-stepper::before {
      content: '';
      position: absolute;
      top: 20px;
      left: 12%;
      right: 12%;
      height: 1px;
      background: #C0C0C0;
      z-index: 0;
    }
    .tm-step-node { position: relative; z-index: 1; background: transparent; border: 0; padding: 0; cursor: pointer; font-family: var(--cc-font-sans); }
    .tm-step-circle {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      margin: 0 auto 6px;
      background: #A4A4A4;
      color: #FFFFFF;
      font-size: 20px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.16s ease;
    }
    .tm-step-node.active .tm-step-circle,
    .tm-step-node.done .tm-step-circle {
      background: var(--cc-grad-pill);
    }
    .tm-step-label { font-size: 10px; font-weight: 600; color: #000000; }
    .tm-wstep-panel { display: none; }
    .tm-wstep-panel.active { display: block; }

    .tm-switch {
      position: relative;
      width: 77px;
      height: 32px;
      display: inline-block;
      flex-shrink: 0;
    }
    .tm-switch input { opacity: 0; width: 0; height: 0; }
    .tm-slider {
      position: absolute;
      inset: 0;
      border-radius: 20px;
      background: #C8C8C8;
      transition: background 0.2s ease;
      cursor: pointer;
    }
    .tm-slider::before {
      content: '';
      position: absolute;
      width: 25px;
      height: 25px;
      left: 4px;
      top: 3.5px;
      border-radius: 50%;
      background: #FFFFFF;
      box-shadow: 0 1px 4px rgba(0,0,0,0.22);
      transition: transform 0.2s ease;
    }
    .tm-switch input:checked + .tm-slider {
      background: linear-gradient(215deg, #FF4043 10%, #BD0306 78%);
    }
    .tm-switch input:checked + .tm-slider::before {
      transform: translateX(44px);
    }

    /* 4-Option Multiple Choice Cards */
    .tm-mcq-list {
      display: flex;
      flex-direction: column;
      gap: 9px;
      margin-top: 6px;
    }
    .tm-mcq-card {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 11px 12px;
      border-radius: 13px;
      background: #FFFFFF;
      border: 1.5px solid #DFDFDF;
      cursor: pointer;
      text-align: left;
      width: 100%;
      transition: border-color 0.14s ease, background-color 0.14s ease, box-shadow 0.14s ease;
    }
    .tm-mcq-card:hover {
      border-color: #E22528;
    }
    .tm-mcq-card.selected {
      border-color: #BD0306;
      background: #FFF6F6;
      box-shadow: 0 2px 8px rgba(189, 3, 6, 0.12);
    }
    .tm-mcq-card.is-best {
      border-color: #0D914B;
      background: #EFFBF4;
    }
    .tm-mcq-card.is-picked-warn {
      border-color: #D97706;
      background: #FFFBEB;
    }
    .tm-mcq-badge {
      width: 24px;
      height: 24px;
      border-radius: 8px;
      background: #F1F1F3;
      color: #222222;
      font-size: 12px;
      font-weight: 800;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      margin-top: 1px;
    }
    .tm-mcq-card.selected .tm-mcq-badge {
      background: #BD0306;
      color: #FFFFFF;
    }
    .tm-mcq-card.selected .tm-radio-dot {
      border-color: #BD0306;
      background: #BD0306;
      box-shadow: inset 0 0 0 4px #FFFFFF;
    }
    .tm-mcq-card.is-best .tm-mcq-badge {
      background: #0D914B;
      color: #FFFFFF;
    }
    .tm-mcq-text {
      flex: 1;
      font-size: 12px;
      font-weight: 500;
      line-height: 1.42;
      color: #111111;
    }
    .tm-mcq-best-tag {
      display: inline-block;
      margin-top: 4px;
      padding: 2px 8px;
      border-radius: 10px;
      background: #DCFCE7;
      color: #0D914B;
      font-size: 10px;
      font-weight: 700;
    }

    /* Evaluation Breakdown */
    .tm-eval-box {
      margin-top: 14px;
      background: #FFF6F6;
      border: 1px solid #F6D0D2;
      border-radius: 14px;
      padding: 14px;
    }
    .tm-eval-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 10px;
    }
    .tm-eval-score { font-size: 20px; font-weight: 800; color: #BD0306; }
    .tm-eval-tag {
      font-size: 10px;
      font-weight: 700;
      padding: 3px 9px;
      border-radius: 12px;
      background: #FFFFFF;
      color: #555555;
      border: 1px solid #E2E2E2;
    }
    .tm-crit-row { margin-bottom: 8px; }
    .tm-crit-top { display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; margin-bottom: 3px; color: #111111; }
    .tm-crit-track { height: 7px; border-radius: 10px; background: #E7E7E7; overflow: hidden; }
    .tm-crit-fill { height: 100%; border-radius: 10px; background: linear-gradient(90deg, #FF4043 0%, #BD0306 100%); }
    .tm-err-msg {
      margin-top: 8px;
      padding: 9px 12px;
      border-radius: 10px;
      background: #FFF0F0;
      border: 1px solid #F2B8B5;
      color: #BD0306;
      font-size: 12px;
      font-weight: 600;
      display: none;
    }

    @media (prefers-reduced-motion: reduce) {
      .tm-diff-card, .tm-radio-card, .tm-step-circle, .tm-slider, .tm-slider::before {
        transition: none !important;
      }
    }
  </style>
</head>
<body class="hold-transition sidebar-mini cc-figma-body">
<?php include APPPATH . 'views/includes/cc_desktop_shell_start.php'; ?>
<div class="cc-app cc-bg-canvas cc-has-nav">

  <!-- SCREEN 11A: TRY ME HOME -->
  <div class="tm-screen <?php echo $screen === 'home' ? 'active' : ''; ?>" id="tmScreen-home">
    <header class="tm-hero">
      <a href="<?php echo base_url('home'); ?>" class="tm-back-link" aria-label="Kembali ke Beranda" style="z-index:8;"><?php echo $backArrowSvg; ?></a>
      <img src="<?php echo base_url('dist/img/figma/tryme_mascot_thinking.png'); ?>" alt="Try Me Connect AI Mascot" class="tm-hero-cutout is-mascot">
      <div class="tm-hero-copy">
        <div class="tm-hero-title-row">
          <svg width="50" height="50" viewBox="0 0 24 24" fill="#FFFFFF" style="flex-shrink:0" aria-hidden="true">
            <path d="M12 2a10 10 0 1 0 10 10h-2a8 8 0 1 1-8-8V2zm0 4a6 6 0 1 0 6 6h-2a4 4 0 1 1-4-4V6zm0 4a2 2 0 1 0 2 2c0-.3-.07-.58-.18-.83l3.9-3.9 2.02.42 2.4-2.4-2.16-.45-.45-2.16-2.4 2.4.42 2.02-3.9 3.9A2 2 0 0 0 12 10z"/>
          </svg>
          <div>
            <h1 class="tm-hero-title">TRY ME</h1>
            <div class="tm-hero-sub">Think you can close?</div>
          </div>
        </div>
        <div class="tm-hero-desc">Uji skill sales &amp; leadership lewat simulasi nyata.</div>
      </div>
    </header>

    <div class="tm-tabs-float">
      <div class="cc-seg-tabs" role="tablist">
        <button type="button" class="cc-seg-tab active js-tm-home-tab" data-htab="challenge">Challenge</button>
        <button type="button" class="cc-seg-tab js-tm-home-tab" data-htab="progress">Progress</button>
        <button type="button" class="cc-seg-tab js-tm-home-tab" data-htab="history">History</button>
      </div>
    </div>

    <div id="tmHome-challenge" class="tm-mode-list">
      <a href="javascript:void(0)" class="cc-card-ice js-goto-screen" data-screen="unlimited">
        <div style="width:46px;color:#D50200;display:flex;justify-content:center;flex-shrink:0;">
          <svg width="42" height="24" viewBox="0 0 40 22" fill="none" stroke="currentColor" stroke-width="3.4"><path d="M11 4.2C7.4 4.2 4.3 7.2 4.3 11s3.1 6.8 6.9 6.8c3.3 0 5.6-2.3 8.8-6.8 3.2-4.5 5.5-6.8 8.8-6.8 3.8 0 6.9 3 6.9 6.8s-3.1 6.8-6.9 6.8c-3.3 0-5.6-2.3-8.8-6.8-3.2-4.5-5.5-6.8-8.8-6.8z"/></svg>
        </div>
        <div style="flex:1;">
          <div style="font-size:15px;font-weight:800;margin-bottom:3px;">Unlimited Case</div>
          <div style="font-size:11.5px;color:#222;line-height:1.3;">Simulasi lengkap &amp; random studi kasus baru setiap kali.</div>
        </div>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2.2"><polyline points="9 18 15 12 9 6"/></svg>
      </a>

      <a href="javascript:void(0)" class="cc-card-ice js-goto-screen" data-screen="quickdrill">
        <div style="width:46px;color:#D50200;display:flex;justify-content:center;flex-shrink:0;">
          <svg width="32" height="40" viewBox="0 0 24 30" fill="currentColor"><polygon points="14,1 3,17 11,17 9,29 21,12 13,12"/></svg>
        </div>
        <div style="flex:1;">
          <div style="font-size:15px;font-weight:800;margin-bottom:3px;">Quick Drill</div>
          <div style="font-size:11.5px;color:#222;line-height:1.3;">Latihan singkat &amp; fokus pada satu skill tertentu.</div>
        </div>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2.2"><polyline points="9 18 15 12 9 6"/></svg>
      </a>

      <a href="javascript:void(0)" class="cc-card-ice js-goto-screen" data-screen="custom">
        <div style="width:46px;color:#D50200;display:flex;justify-content:center;flex-shrink:0;">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="4" y1="6" x2="20" y2="6"/><circle cx="15" cy="6" r="2.2" fill="currentColor"/><line x1="4" y1="12" x2="20" y2="12"/><circle cx="9" cy="12" r="2.2" fill="currentColor"/><line x1="4" y1="18" x2="20" y2="18"/><circle cx="14" cy="18" r="2.2" fill="currentColor"/></svg>
        </div>
        <div style="flex:1;">
          <div style="font-size:15px;font-weight:800;margin-bottom:3px;">Custom Case</div>
          <div style="font-size:11.5px;color:#222;line-height:1.3;">Atur sendiri profil nasabah, situasi dan tantangan</div>
        </div>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2.2"><polyline points="9 18 15 12 9 6"/></svg>
      </a>

      <a href="javascript:void(0)" class="cc-card-ice js-goto-screen" data-screen="leadership" id="tmCardUnlimitedLeadership">
        <div style="width:46px;color:#D50200;display:flex;justify-content:center;flex-shrink:0;">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2l2.1 4.2 4.6.7-3.3 3.2.8 4.6L12 12.6 7.8 14.7l.8-4.6-3.3-3.2 4.6-.7L12 2z"/>
            <path d="M5 19.5c0-2.3 3.1-3.8 7-3.8s7 1.5 7 3.8V21H5v-1.5z"/>
          </svg>
        </div>
        <div style="flex:1;">
          <div style="font-size:15px;font-weight:800;margin-bottom:3px;">Unlimited Leadership</div>
          <div style="font-size:11.5px;color:#222;line-height:1.3;">Soal cerita untuk coaching agent, bangun mindset &amp; performa tim.</div>
        </div>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2.2"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
    </div>

    <div id="tmHome-progress" class="tm-mode-list" style="display:none;">
      <div class="cc-card-white" id="tmMasteryCard">
        <div style="font-size:15px;font-weight:800;margin-bottom:12px;">Skill Mastery Progress</div>
        <?php foreach ($progressSkillNames as $sk):
          $mItem = isset($mastery[$sk]) && is_array($mastery[$sk]) ? $mastery[$sk] : array('avg' => 0, 'runs' => 0);
          $avgPct = max(0, min(100, (int) ($mItem['avg'] ?? 0)));
          $runs = max(0, (int) ($mItem['runs'] ?? 0));
          $metaTxt = $runs > 0 ? ($avgPct . '% · ' . $runs . ' sesi') : '0% · Belum dicoba';
        ?>
        <div style="margin-bottom:12px;" data-mastery-skill="<?php echo htmlspecialchars($sk, ENT_QUOTES, 'UTF-8'); ?>">
          <div style="display:flex;justify-content:space-between;align-items:center;font-size:12px;font-weight:700;margin-bottom:4px;">
            <span><?php echo htmlspecialchars($sk, ENT_QUOTES, 'UTF-8'); ?></span>
            <span class="js-mastery-meta" style="color:<?php echo $runs > 0 ? '#000000' : '#646464'; ?>;"><?php echo htmlspecialchars($metaTxt, ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="cc-progress-track"><div class="cc-progress-fill js-mastery-bar" style="width:<?php echo $avgPct; ?>%;"></div></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div id="tmHome-history" class="tm-mode-list" style="display:none;">
      <?php if (empty($historyList)): ?>
        <div class="cc-card-white" id="tmHistoryEmpty" style="text-align:center;color:#646464;font-size:13px;">Belum ada riwayat simulasi. Pilih salah satu mode Challenge untuk mulai berlatih.</div>
      <?php else: foreach ($historyList as $h): ?>
        <div class="cc-card-ice">
          <div style="flex:1;">
            <div style="font-size:14px;font-weight:800;"><?php echo htmlspecialchars((string) ($h['mode'] ?? ''), ENT_QUOTES, 'UTF-8'); ?><?php if (!empty($h['skill'])): ?> &middot; <?php echo htmlspecialchars((string) $h['skill'], ENT_QUOTES, 'UTF-8'); ?><?php endif; ?> &middot; <?php echo htmlspecialchars((string) ($h['difficulty'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
            <div style="font-size:11px;color:#444;margin-top:2px;"><?php echo htmlspecialchars((string) ($h['summary'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
          </div>
          <span class="cc-pill-green"><?php echo (int) ($h['score'] ?? 0); ?>/100</span>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>

  <!-- SCREEN 11B: UNLIMITED CASE -->
  <div class="tm-screen <?php echo $screen === 'unlimited' ? 'active' : ''; ?>" id="tmScreen-unlimited">
    <div class="tm-sub-hero">
      <button type="button" class="tm-back-link js-goto-screen" data-screen="home" aria-label="Kembali"><?php echo $backArrowSvg; ?></button>
      <div class="tm-sub-title">
        <svg width="36" height="22" viewBox="0 0 40 22" fill="none" stroke="#FFFFFF" stroke-width="3.6"><path d="M11 4.2C7.4 4.2 4.3 7.2 4.3 11s3.1 6.8 6.9 6.8c3.3 0 5.6-2.3 8.8-6.8 3.2-4.5 5.5-6.8 8.8-6.8 3.8 0 6.9 3 6.9 6.8s-3.1 6.8-6.9 6.8c-3.3 0-5.6-2.3-8.8-6.8-3.2-4.5-5.5-6.8-8.8-6.8z"/></svg>
        <span>Unlimited Case</span>
      </div>
      <p class="tm-sub-desc">Simulasi lengkap dari approaching sampai closing, Kasus baru digenerate setiap kali.</p>
    </div>

    <div class="tm-sheet">
      <h2 style="font-size:16px;font-weight:800;margin:0;">Pilih Tingkat Tantangan</h2>
      <div class="tm-diff-grid">
        <div class="tm-diff-card js-diff-pick" data-diff="Basic" role="button" tabindex="0">
          <span class="tm-diff-check"><?php echo $checkSvg; ?></span>
          <div class="tm-stars"><?php echo $starSvg; ?></div>
          <div class="tm-diff-name">Basic</div>
          <div class="tm-diff-desc">Situasi umum dan fundamental</div>
        </div>
        <div class="tm-diff-card selected js-diff-pick" data-diff="Intermediate" role="button" tabindex="0">
          <span class="tm-diff-check"><?php echo $checkSvg; ?></span>
          <div class="tm-stars"><?php echo $starSvg . $starSvg; ?></div>
          <div class="tm-diff-name">Intermediate</div>
          <div class="tm-diff-desc">Variasi situasi dengan tantangan lebih kompleks.</div>
        </div>
        <div class="tm-diff-card js-diff-pick" data-diff="Advanced" role="button" tabindex="0">
          <span class="tm-diff-check"><?php echo $checkSvg; ?></span>
          <div class="tm-stars"><?php echo $starSvg . $starSvg . $starSvg; ?></div>
          <div class="tm-diff-name">Advanced</div>
          <div class="tm-diff-desc">Situasi dinamis, objection berlapis dan pengambilan keputusan cepat.</div>
        </div>
      </div>

      <div class="cc-card-ice" style="margin-bottom:18px;">
        <div style="width:42px;color:#D50200;flex-shrink:0;">
          <svg width="38" height="22" viewBox="0 0 40 22" fill="none" stroke="currentColor" stroke-width="3.4"><path d="M11 4.2C7.4 4.2 4.3 7.2 4.3 11s3.1 6.8 6.9 6.8c3.3 0 5.6-2.3 8.8-6.8 3.2-4.5 5.5-6.8 8.8-6.8 3.8 0 6.9 3 6.9 6.8s-3.1 6.8-6.9 6.8c-3.3 0-5.6-2.3-8.8-6.8-3.2-4.5-5.5-6.8-8.8-6.8z"/></svg>
        </div>
        <div>
          <div style="font-size:15px;font-weight:800;margin-bottom:2px;">Unlimited Case</div>
          <div style="font-size:11.5px;color:#222;">Tidak ada batasan, generasi kasus acak setiap kali bermain.</div>
        </div>
      </div>

      <button type="button" class="cc-btn-red cc-btn-block js-start-sim" data-mode="Unlimited Case" id="btnStartUnlimitedCase">
        <span>Start Now</span>
        <?php echo $arrowRight24; ?>
      </button>
    </div>
  </div>

  <!-- SCREEN 11B-2: UNLIMITED LEADERSHIP (SOAL CERITA COACHING AGENT) -->
  <div class="tm-screen <?php echo $screen === 'leadership' ? 'active' : ''; ?>" id="tmScreen-leadership">
    <div class="tm-sub-hero">
      <button type="button" class="tm-back-link js-goto-screen" data-screen="home" aria-label="Kembali"><?php echo $backArrowSvg; ?></button>
      <div class="tm-sub-title">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="#FFFFFF" aria-hidden="true">
          <path d="M12 2l2.1 4.2 4.6.7-3.3 3.2.8 4.6L12 12.6 7.8 14.7l.8-4.6-3.3-3.2 4.6-.7L12 2z"/>
          <path d="M5 19.5c0-2.3 3.1-3.8 7-3.8s7 1.5 7 3.8V21H5v-1.5z"/>
        </svg>
        <span>Unlimited Leadership</span>
      </div>
      <p class="tm-sub-desc">Simulasi soal cerita untuk coaching agent, bangun mindset &amp; akselerasi performa tim.</p>
    </div>

    <div class="tm-sheet">
      <h2 style="font-size:16px;font-weight:800;margin:0;">Pilih Tingkat Tantangan</h2>
      <div class="tm-diff-grid">
        <div class="tm-diff-card js-diff-pick" data-diff="Basic" data-scope="leadership" role="button" tabindex="0">
          <span class="tm-diff-check"><?php echo $checkSvg; ?></span>
          <div class="tm-stars"><?php echo $starSvg; ?></div>
          <div class="tm-diff-name">Basic</div>
          <div class="tm-diff-desc">Pendampingan agent baru &amp; kebiasaan dasar</div>
        </div>
        <div class="tm-diff-card selected js-diff-pick" data-diff="Intermediate" data-scope="leadership" role="button" tabindex="0">
          <span class="tm-diff-check"><?php echo $checkSvg; ?></span>
          <div class="tm-stars"><?php echo $starSvg . $starSvg; ?></div>
          <div class="tm-diff-name">Intermediate</div>
          <div class="tm-diff-desc">Motivasi pipeline macet, disiplin &amp; coaching 1-on-1</div>
        </div>
        <div class="tm-diff-card js-diff-pick" data-diff="Advanced" data-scope="leadership" role="button" tabindex="0">
          <span class="tm-diff-check"><?php echo $checkSvg; ?></span>
          <div class="tm-stars"><?php echo $starSvg . $starSvg . $starSvg; ?></div>
          <div class="tm-diff-name">Advanced</div>
          <div class="tm-diff-desc">Konflik tim, retensi top performer &amp; cetak leader baru</div>
        </div>
      </div>

      <div class="cc-card-ice" style="margin-bottom:18px;">
        <div style="width:42px;color:#D50200;flex-shrink:0;display:flex;justify-content:center;">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2l2.1 4.2 4.6.7-3.3 3.2.8 4.6L12 12.6 7.8 14.7l.8-4.6-3.3-3.2 4.6-.7L12 2z"/>
            <path d="M5 19.5c0-2.3 3.1-3.8 7-3.8s7 1.5 7 3.8V21H5v-1.5z"/>
          </svg>
        </div>
        <div>
          <div style="font-size:15px;font-weight:800;margin-bottom:2px;">Unlimited Leadership</div>
          <div style="font-size:11.5px;color:#222;">Tidak ada batasan, soal cerita coaching agent acak setiap kali bermain.</div>
        </div>
      </div>

      <button type="button" class="cc-btn-red cc-btn-block js-start-sim" data-mode="Unlimited Leadership" id="btnStartUnlimitedLeadership">
        <span>Start Now</span>
        <?php echo $arrowRight24; ?>
      </button>
    </div>
  </div>

  <!-- SCREEN 11C: QUICK DRILL -->
  <div class="tm-screen <?php echo $screen === 'quickdrill' ? 'active' : ''; ?>" id="tmScreen-quickdrill">
    <div class="tm-sub-hero">
      <button type="button" class="tm-back-link js-goto-screen" data-screen="home" aria-label="Kembali"><?php echo $backArrowSvg; ?></button>
      <div class="tm-sub-title">
        <svg width="26" height="32" viewBox="0 0 24 30" fill="#FFFFFF"><polygon points="14,1 3,17 11,17 9,29 21,12 13,12"/></svg>
        <span>Quick Drill</span>
      </div>
      <p class="tm-sub-desc">Latihan singkat untuk mengasah satu skill spesifik dalam 3-5 pertanyaan.</p>
    </div>

    <div class="tm-sheet">
      <h2 style="font-size:16px;font-weight:800;margin:0 0 14px;">Pilih Fokus Skill</h2>
      <?php
        foreach ($quickDrillSkills as $idx => $sk):
      ?>
      <div class="tm-radio-card <?php echo $idx === 0 ? 'selected' : ''; ?> js-skill-pick" data-skill="<?php echo htmlspecialchars($sk['name'], ENT_QUOTES, 'UTF-8'); ?>" role="radio" aria-checked="<?php echo $idx === 0 ? 'true' : 'false'; ?>" tabindex="0">
        <div>
          <div class="tm-radio-title"><?php echo htmlspecialchars($sk['name'], ENT_QUOTES, 'UTF-8'); ?></div>
          <div class="tm-radio-desc"><?php echo htmlspecialchars($sk['desc'], ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
        <span class="tm-radio-dot"></span>
      </div>
      <?php endforeach; ?>

      <h2 style="font-size:16px;font-weight:800;margin:18px 0 12px;">Pilih Tingkat Kesulitan</h2>
      <div class="cc-seg-tabs" style="margin-bottom:18px;">
        <button type="button" class="cc-seg-tab js-qd-diff" data-diff="Basic">Basic</button>
        <button type="button" class="cc-seg-tab active js-qd-diff" data-diff="Intermediate">Intermediate</button>
        <button type="button" class="cc-seg-tab js-qd-diff" data-diff="Advanced">Advanced</button>
      </div>

      <button type="button" class="cc-btn-red cc-btn-block js-start-sim" data-mode="Quick Drill">
        <span>Mulai Quick Drill</span>
        <?php echo $arrowRight24; ?>
      </button>
    </div>
  </div>

  <!-- SCREEN 11C-1: CUSTOM CASE OVERVIEW -->
  <div class="tm-screen <?php echo $screen === 'custom' ? 'active' : ''; ?>" id="tmScreen-custom">
    <div class="tm-sub-hero">
      <button type="button" class="tm-back-link js-goto-screen" data-screen="home" aria-label="Kembali"><?php echo $backArrowSvg; ?></button>
      <div class="tm-sub-title">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"><line x1="4" y1="6" x2="20" y2="6"/><circle cx="15" cy="6" r="2.2" fill="#FFFFFF"/><line x1="4" y1="12" x2="20" y2="12"/><circle cx="9" cy="12" r="2.2" fill="#FFFFFF"/><line x1="4" y1="18" x2="20" y2="18"/><circle cx="14" cy="18" r="2.2" fill="#FFFFFF"/></svg>
        <span>Custom Case</span>
      </div>
      <p class="tm-sub-desc">Buat simulasi sesuai kebutuhanmu. cocok untuk persiapan ketemu nasabah tertentu.</p>
    </div>

    <div class="tm-sheet" style="display:flex;flex-direction:column;gap:12px;">
      <h2 style="font-size:16px;font-weight:800;margin:0 0 4px;">Atur Parameter Kasus</h2>

      <a href="javascript:void(0)" class="cc-card-ice js-goto-screen" data-screen="custom_wizard" data-step="1">
        <div style="width:44px;color:#D50200;display:flex;justify-content:center;flex-shrink:0;">
          <svg width="42" height="34" viewBox="0 0 24 20" fill="currentColor" aria-hidden="true"><rect x="1" y="1" width="22" height="18" rx="2.2"/><rect x="4" y="4.8" width="6.2" height="6.2" rx="1" fill="#fff"/><rect x="12" y="5" width="8" height="2.2" rx="0.8" fill="#fff"/><rect x="12" y="9" width="6" height="2.2" rx="0.8" fill="#fff"/><rect x="4" y="13.2" width="16" height="2.2" rx="0.8" fill="#fff"/></svg>
        </div>
        <div style="flex:1;">
          <div style="font-size:15px;font-weight:800;">Profil Nasabah</div>
          <div style="font-size:11px;color:#333;">Usia, profesi, penghasilan, status</div>
        </div>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2.2"><polyline points="9 18 15 12 9 6"/></svg>
      </a>

      <a href="javascript:void(0)" class="cc-card-ice js-goto-screen" data-screen="custom_wizard" data-step="2">
        <div style="width:44px;color:#D50200;display:flex;justify-content:center;flex-shrink:0;">
          <svg width="42" height="40" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 3h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H8l-4 3V5a2 2 0 0 1 2-2zm3.5 9.2a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm4.5 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm4.5 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/></svg>
        </div>
        <div style="flex:1;">
          <div style="font-size:15px;font-weight:800;">Situasi</div>
          <div style="font-size:11px;color:#333;">Cara bertemu &amp; konteks percakapan</div>
        </div>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2.2"><polyline points="9 18 15 12 9 6"/></svg>
      </a>

      <a href="javascript:void(0)" class="cc-card-ice js-goto-screen" data-screen="custom_wizard" data-step="3">
        <div style="width:44px;color:#D50200;display:flex;justify-content:center;flex-shrink:0;">
          <svg width="42" height="42" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M6 3h12v3h3v3c0 2.8-2 5-4.7 5.4A5.5 5.5 0 0 1 13 17v2h3v2H8v-2h3v-2a5.5 5.5 0 0 1-3.3-2.6C5 14 3 11.8 3 9V6h3V3zm-1 5v1c0 1.6 1 3 2.5 3.3V8H5zm14 0h-2.5v4.3C18 12 19 10.6 19 9V8z"/>
            <polygon points="12,5.6 13.05,7.8 15.4,8.1 13.7,9.75 14.1,12.1 12,11 9.9,12.1 10.3,9.75 8.6,8.1 10.95,7.8" fill="#FFFFFF"/>
          </svg>
        </div>
        <div style="flex:1;">
          <div style="font-size:15px;font-weight:800;">Kebutuhan/Tujuan</div>
          <div style="font-size:11px;color:#333;">Fokus kebutuhan finansial</div>
        </div>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2.2"><polyline points="9 18 15 12 9 6"/></svg>
      </a>

      <a href="javascript:void(0)" class="cc-card-ice js-goto-screen" data-screen="custom_wizard" data-step="4">
        <div style="width:44px;color:#D50200;display:flex;justify-content:center;flex-shrink:0;">
          <svg width="42" height="42" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2L4 5v6.1c0 5 3.4 9.7 8 10.9 4.6-1.2 8-5.9 8-10.9V5l-8-3zm1.1 13.4h-2.2v-2.2h2.2v2.2zm0-4.2h-2.2V6.2h2.2v5z"/></svg>
        </div>
        <div style="flex:1;">
          <div style="font-size:15px;font-weight:800;">Tantangan</div>
          <div style="font-size:11px;color:#333;">Jenis objection &amp; tingkat kesulitan</div>
        </div>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2.2"><polyline points="9 18 15 12 9 6"/></svg>
      </a>

      <div class="cc-tips-box" style="margin-top:4px;">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="#D50200" style="flex-shrink:0;" aria-hidden="true"><path d="M19.14 12.94c.04-.31.06-.63.06-.94s-.02-.63-.06-.94l2.03-1.58a.5.5 0 0 0 .12-.64l-1.92-3.32a.5.5 0 0 0-.61-.22l-2.39.96a7.1 7.1 0 0 0-1.62-.94l-.36-2.54a.5.5 0 0 0-.5-.42h-3.84a.5.5 0 0 0-.5.42l-.36 2.54c-.58.23-1.12.55-1.62.94l-2.39-.96a.5.5 0 0 0-.61.22L2.71 8.84a.5.5 0 0 0 .12.64l2.03 1.58c-.04.31-.06.63-.06.94s.02.63.06.94l-2.03 1.58a.5.5 0 0 0-.12.64l1.92 3.32a.5.5 0 0 0 .61.22l2.39-.96c.5.39 1.04.71 1.62.94l.36 2.54a.5.5 0 0 0 .5.42h3.84a.5.5 0 0 0 .5-.42l.36-2.54c.58-.23 1.12-.55 1.62-.94l2.39.96a.5.5 0 0 0 .61-.22l1.92-3.32a.5.5 0 0 0-.12-.64l-2.03-1.58zM12 15.5A3.5 3.5 0 1 1 12 8.5a3.5 3.5 0 0 1 0 7z"/></svg>
        <div>
          <div style="font-size:15px;font-weight:800;margin-bottom:4px;">Contoh:</div>
          <div style="font-size:12px;line-height:1.45;color:#111;">Pengusaha 45 tahun, sudah punya asuransi, keberatan tambah premi, fokus proteksi income.</div>
        </div>
      </div>
    </div>
  </div>

  <!-- SCREEN 11C-2: CUSTOM CASE 4-STEP WIZARD -->
  <div class="tm-screen <?php echo $screen === 'custom_wizard' ? 'active' : ''; ?>" id="tmScreen-custom_wizard">
    <div class="tm-sub-hero compact">
      <button type="button" class="tm-back-link js-goto-screen" data-screen="custom" aria-label="Kembali"><?php echo $backArrowSvg; ?></button>
      <div class="tm-wizard-hero-title">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"><line x1="4" y1="6" x2="20" y2="6"/><circle cx="15" cy="6" r="2.2" fill="#FFFFFF"/><line x1="4" y1="12" x2="20" y2="12"/><circle cx="9" cy="12" r="2.2" fill="#FFFFFF"/><line x1="4" y1="18" x2="20" y2="18"/><circle cx="14" cy="18" r="2.2" fill="#FFFFFF"/></svg>
        <span>Custom Case</span>
      </div>
    </div>

    <div class="tm-sheet">
      <div class="tm-stepper" role="tablist" aria-label="Langkah Custom Case">
        <button type="button" class="tm-step-node active js-wstep-jump" data-ws="1"><div class="tm-step-circle">1</div><div class="tm-step-label">Profil</div></button>
        <button type="button" class="tm-step-node js-wstep-jump" data-ws="2"><div class="tm-step-circle">2</div><div class="tm-step-label">Situasi</div></button>
        <button type="button" class="tm-step-node js-wstep-jump" data-ws="3"><div class="tm-step-circle">3</div><div class="tm-step-label">Kebutuhan</div></button>
        <button type="button" class="tm-step-node js-wstep-jump" data-ws="4"><div class="tm-step-circle">4</div><div class="tm-step-label">Tantangan</div></button>
      </div>

      <h2 style="font-size:15.5px;font-weight:800;margin:0 0 14px;" id="tmWizardTitle">Profil Nasabah</h2>

      <!-- STEP 1: Profil Nasabah -->
      <div class="tm-wstep-panel active" data-wpanel="1">
        <div class="cc-field-group">
          <label class="cc-field-label" for="tmUsia">Usia</label>
          <div class="cc-select-wrap">
            <select id="tmUsia" class="cc-select-pill">
              <option>25 - 35 Tahun</option>
              <option>35 - 45 Tahun</option>
              <option selected>40 - 50 Tahun</option>
              <option>50 - 60 Tahun</option>
            </select>
          </div>
        </div>

        <div class="cc-field-group">
          <label class="cc-field-label" for="tmProfesi">Profesi</label>
          <div class="cc-select-wrap">
            <select id="tmProfesi" class="cc-select-pill">
              <option selected>Pengusaha</option>
              <option>Eksekutif / Profesional</option>
              <option>Dokter / Spesialis</option>
              <option>Karyawan Korporasi</option>
            </select>
          </div>
        </div>

        <div class="cc-field-group">
          <label class="cc-field-label" for="tmIncome">Penghasilan</label>
          <div class="cc-select-wrap">
            <select id="tmIncome" class="cc-select-pill">
              <option>Rp 15 - 25 Juta / bulan</option>
              <option>Rp 25 - 50 Juta / bulan</option>
              <option>Rp 50 - 100 Juta / bulan</option>
              <option selected>&gt; Rp 100.000.000 / bulan</option>
            </select>
          </div>
        </div>

        <div class="cc-field-group">
          <label class="cc-field-label" for="tmStatus">Status &amp; Tanggungan</label>
          <div class="cc-select-wrap">
            <select id="tmStatus" class="cc-select-pill">
              <option>Lajang</option>
              <option>Menikah, 1 anak</option>
              <option selected>Menikah, 2 anak</option>
              <option>Menikah, 3+ anak</option>
            </select>
          </div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin:18px 0 22px;">
          <span style="font-size:15px;font-weight:700;">Sudah memiliki asuransi</span>
          <label class="tm-switch">
            <input type="checkbox" id="tmHasIns" checked>
            <span class="tm-slider"></span>
          </label>
        </div>

        <button type="button" class="cc-btn-red cc-btn-block js-wstep-next">
          <span>Lanjutkan</span>
          <?php echo $arrowRight24; ?>
        </button>
      </div>

      <!-- STEP 2: Situasi -->
      <div class="tm-wstep-panel" data-wpanel="2">
        <div class="cc-field-group">
          <label class="cc-field-label" for="tmCaraBertemu">Cara Bertemu</label>
          <div class="cc-select-wrap">
            <select id="tmCaraBertemu" class="cc-select-pill">
              <option selected>Referral dari klien lama</option>
              <option>Kenalan baru di komunitas / networking</option>
              <option>Kontak lama (re-approach)</option>
              <option>Follow-up setelah seminar / event</option>
            </select>
          </div>
        </div>

        <div class="cc-field-group">
          <label class="cc-field-label" for="tmKonteks">Konteks Percakapan</label>
          <div class="cc-select-wrap">
            <select id="tmKonteks" class="cc-select-pill">
              <option selected>Coffee chat santai 1-on-1</option>
              <option>Meeting formal di kantor nasabah</option>
              <option>Percakapan WhatsApp / Telepon</option>
              <option>Review polis berkala</option>
            </select>
          </div>
        </div>

        <div class="cc-field-group">
          <label class="cc-field-label" for="tmKeterbukaan">Sikap Nasabah</label>
          <div class="cc-select-wrap">
            <select id="tmKeterbukaan" class="cc-select-pill">
              <option>Terbuka &amp; penasaran</option>
              <option selected>Sibuk &amp; terburu-buru</option>
              <option>Skeptis terhadap asuransi</option>
            </select>
          </div>
        </div>

        <div class="cc-btn-row" style="margin-top:22px;">
          <button type="button" class="cc-btn-silver js-wstep-prev">Kembali</button>
          <button type="button" class="cc-btn-red js-wstep-next"><span>Lanjutkan</span><?php echo $arrowRight24; ?></button>
        </div>
      </div>

      <!-- STEP 3: Kebutuhan / Tujuan -->
      <div class="tm-wstep-panel" data-wpanel="3">
        <div class="cc-field-group">
          <label class="cc-field-label" for="tmKebutuhan">Fokus Kebutuhan Finansial</label>
          <div class="cc-select-wrap">
            <select id="tmKebutuhan" class="cc-select-pill">
              <option selected>Proteksi Income &amp; Jiwa</option>
              <option>Dana Pendidikan Anak</option>
              <option>Proteksi Kesehatan &amp; Penyakit Kritis</option>
              <option>Dana Pensiun &amp; Warisan (Legacy)</option>
            </select>
          </div>
        </div>

        <div class="cc-field-group">
          <label class="cc-field-label" for="tmHorizon">Horizon Tujuan</label>
          <div class="cc-select-wrap">
            <select id="tmHorizon" class="cc-select-pill">
              <option>Jangka pendek (1 - 3 tahun)</option>
              <option selected>Jangka menengah (3 - 10 tahun)</option>
              <option>Jangka panjang (&gt; 10 tahun)</option>
            </select>
          </div>
        </div>

        <div class="cc-field-group">
          <label class="cc-field-label" for="tmKebutuhanCatatan">Catatan Tambahan (Opsional)</label>
          <input type="text" id="tmKebutuhanCatatan" class="cc-input-pill" placeholder="Misal: ingin pastikan biaya kuliah di luar negeri aman">
        </div>

        <div class="cc-btn-row" style="margin-top:22px;">
          <button type="button" class="cc-btn-silver js-wstep-prev">Kembali</button>
          <button type="button" class="cc-btn-red js-wstep-next"><span>Lanjutkan</span><?php echo $arrowRight24; ?></button>
        </div>
      </div>

      <!-- STEP 4: Tantangan -->
      <div class="tm-wstep-panel" data-wpanel="4">
        <div class="cc-field-group">
          <label class="cc-field-label" for="tmObjection">Jenis Objection Utama</label>
          <div class="cc-select-wrap">
            <select id="tmObjection" class="cc-select-pill">
              <option selected>Keberatan tambah premi / budget sedang fokus ekspansi</option>
              <option>Sudah punya asuransi dari kantor</option>
              <option>Ingin diskusi dulu dengan pasangan</option>
              <option>Merasa masih sehat &amp; belum butuh proteksi tambahan</option>
            </select>
          </div>
        </div>

        <div class="cc-field-group">
          <label class="cc-field-label" for="tmCustomSkill">Fokus Skill yang Dilatih</label>
          <div class="cc-select-wrap">
            <select id="tmCustomSkill" class="cc-select-pill">
              <?php foreach ($customCaseSkills as $cIdx => $csName): ?>
                <option <?php echo ($csName === 'Handling Objection' || ($cIdx === 0 && !in_array('Handling Objection', $customCaseSkills, true))) ? 'selected' : ''; ?>><?php echo htmlspecialchars($csName, ENT_QUOTES, 'UTF-8'); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="cc-field-group">
          <label class="cc-field-label" for="tmCustomDiff">Tingkat Kesulitan</label>
          <div class="cc-select-wrap">
            <select id="tmCustomDiff" class="cc-select-pill">
              <option>Basic</option>
              <option selected>Intermediate</option>
              <option>Advanced</option>
            </select>
          </div>
        </div>

        <div class="cc-btn-row" style="margin-top:22px;">
          <button type="button" class="cc-btn-silver js-wstep-prev">Kembali</button>
          <button type="button" class="cc-btn-red js-start-sim" data-mode="Custom Case"><span>Mulai Simulasi</span><?php echo $arrowRight24; ?></button>
        </div>
      </div>
    </div>
  </div>

  <?php $cc_active_nav = 'beranda'; $cc_has_custom_figma_nav = true; include APPPATH . 'views/includes/cc_bottom_nav.php'; include APPPATH . 'views/includes/footer.php'; ?>
</div>
<?php include APPPATH . 'views/includes/cc_desktop_shell_end.php'; ?>

<!-- Simulation Roleplay & Evaluation Modal -->
<div class="cc-modal-backdrop" id="tmSimModal">
  <div class="cc-modal-sheet">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
      <div>
        <strong style="font-size:17px;">Simulasi Roleplay</strong>
        <div id="tmSimMeta" style="font-size:11px;color:#646464;margin-top:2px;"></div>
      </div>
      <button type="button" id="tmCloseSim" style="border:0;background:#F2F2F2;width:32px;height:32px;border-radius:50%;font-size:18px;cursor:pointer;" aria-label="Tutup">&times;</button>
    </div>
    <p id="tmSimPrompt" style="font-size:13px;line-height:1.5;margin:0 0 14px;color:#222;background:#F7F9FC;padding:12px;border-radius:12px;"></p>
    <div class="cc-field-group" style="margin-bottom:12px;">
      <label class="cc-field-label" style="font-size:13px;">Pilih Respons Terbaik (4 Opsi Pilihan Ganda)</label>
      <div id="tmMcqOptions" class="tm-mcq-list" role="radiogroup" aria-label="Pilih 1 dari 4 opsi jawaban"></div>
      <div id="tmSimError" class="tm-err-msg"></div>
    </div>
    <button type="button" id="tmSubmitSim" class="cc-btn-red cc-btn-block">Kirim Jawaban &amp; Lihat Skor</button>
    <div id="tmSimFeedback" style="display:none;"></div>
  </div>
</div>

<script>
(function(){
  const BASE = <?php echo json_encode(base_url()); ?>;
  let pickedDiff = 'Intermediate';
  let pickedLeadershipDiff = 'Intermediate';
  let pickedSkill = <?php echo json_encode($defaultPickedSkill); ?>;
  let activeMode = 'Unlimited Case';
  let activeScenario = '';
  let activeCustomCtx = '';
  let activeMcqBank = null;
  let activeMcqOptions = [];
  let selectedOptionKey = '';
  let wizardStep = 1;
  let lastUnlimitedIdx = -1;
  let lastLeadershipIdx = -1;

  const MCQ_BY_SKILL = {
    'Approaching': {
      best: 'B',
      options: [
        { key: 'A', text: 'Langsung mengirimkan brosur ilustrasi premi dan meminta KTP hari ini agar proses pengajuan cepat selesai.', score: 42, sub: { empathy: 8, discovery: 8, value: 14, cta: 12 }, tip: 'Terlalu cepat menjual sebelum mendengar situasi nasabah membuat prospek cenderung defensif.' },
        { key: 'B', text: 'Validasi kesibukan/fokusnya terlebih dahulu, lalu ajukan 1 pertanyaan terbuka tentang prioritas perlindungan keluarga & rencana jangka pendek sebelum menawarkan review singkat 15 menit.', score: 94, sub: { empathy: 24, discovery: 24, value: 23, cta: 23 }, tip: 'Sangat baik: empatik, memancing discovery alami, dan menutup dengan CTA ringan.' },
        { key: 'C', text: 'Menanyakan langsung berapa gaji bulanan saat ini dan membandingkannya dengan polis kompetitor.', score: 54, sub: { empathy: 11, discovery: 14, value: 15, cta: 14 }, tip: 'Pertanyaan finansial sensitif sebaiknya didahului oleh pembangunan trust dan konteks.' },
        { key: 'D', text: 'Mengucapkan terima kasih lalu meninggalkan kartu nama tanpa menanyakan kabar atau menjadwalkan tindak lanjut.', score: 66, sub: { empathy: 20, discovery: 14, value: 16, cta: 16 }, tip: 'Sopan, tetapi belum menggali kebutuhan maupun mengunci next step yang jelas.' }
      ]
    },
    'Presentasi Ide': {
      best: 'C',
      options: [
        { key: 'A', text: 'Membacakan seluruh tabel manfaat teknis polis dari halaman pertama sampai akhir tanpa jeda.', score: 48, sub: { empathy: 10, discovery: 10, value: 16, cta: 12 }, tip: 'Terlalu banyak istilah teknis membuat nasabah bingung; fokuslah pada manfaat relevan.' },
        { key: 'B', text: 'Menekankan bahwa jika tidak beli hari ini, harga premi bulan depan pasti naik drastis.', score: 40, sub: { empathy: 8, discovery: 8, value: 12, cta: 12 }, tip: 'Pendekatan tekanan urgensi tanpa value framing merusak kredibilitas advisor.' },
        { key: 'C', text: 'Menghubungkan risiko spesifik nasabah dengan perlindungan income & dana keluarga menggunakan analogi sederhana, memastikan pemahaman nasabah, lalu mengajak simulasi angka sesuai budget.', score: 95, sub: { empathy: 23, discovery: 24, value: 25, cta: 23 }, tip: 'Tepat: presentasi berbasis nilai (value framing), relevan dengan konteks, dan punya next step jelas.' },
        { key: 'D', text: 'Menjelaskan singkat bahwa asuransi itu penting untuk investasi jangka panjang tanpa mengaitkan kondisi keluarga.', score: 68, sub: { empathy: 16, discovery: 16, value: 18, cta: 18 }, tip: 'Sudah cukup baik, namun perlu dikaitkan lebih spesifik dengan kebutuhan proteksi nasabah.' }
      ]
    },
    'Handling Objection': {
      best: 'A',
      options: [
        { key: 'A', text: 'Mengapresiasi kehati-hatian nasabah ("Sangat wajar Pak/Bu..."), menggali kekhawatiran utamanya dengan pertanyaan terbuka, menjelaskan celah proteksi yang belum ter-cover, dan mengajak cek gap 15 menit.', score: 96, sub: { empathy: 25, discovery: 24, value: 24, cta: 23 }, tip: 'Respons terbaik: empati tinggi, validasi keberatan, edukasi berbasis fakta, dan CTA terukur.' },
        { key: 'B', text: 'Membantah langsung bahwa asuransi kantor atau BPJS pasti tidak cukup dan berisiko besar.', score: 36, sub: { empathy: 6, discovery: 8, value: 12, cta: 10 }, tip: 'Mendebat nasabah secara frontal memicu penolakan emosional.' },
        { key: 'C', text: 'Langsung menawarkan diskon atau menurunkan manfaat seminimal mungkin tanpa mencari akar keberatan.', score: 58, sub: { empathy: 14, discovery: 12, value: 16, cta: 16 }, tip: 'Belum menggali apakah keberatannya soal budget, manfaat, atau kepercayaan.' },
        { key: 'D', text: 'Setuju saja dengan keberatan nasabah dan langsung mengakhiri pertemuan tanpa edukasi.', score: 44, sub: { empathy: 18, discovery: 8, value: 10, cta: 8 }, tip: 'Empatik, tetapi kehilangan kesempatan memberi edukasi nilai proteksi.' }
      ]
    },
    'Closing': {
      best: 'D',
      options: [
        { key: 'A', text: 'Memaksa tanda tangan SPAJ sekarang juga sebelum diskusi selesai agar target bulanan tercapai.', score: 34, sub: { empathy: 6, discovery: 8, value: 10, cta: 10 }, tip: 'Hard-closing agresif menurunkan kepercayaan dan meningkatkan risiko batal polis.' },
        { key: 'B', text: 'Menjawab "Oke Pak/Bu, kabari saya kapan saja ya" tanpa menentukan tanggal follow-up.', score: 56, sub: { empathy: 18, discovery: 12, value: 14, cta: 12 }, tip: 'Terlalu pasif; tanpa kesepakatan waktu, prospek mudah lupa dan dingin.' },
        { key: 'C', text: 'Mengirim ulang PDF ilustrasi panjang via WhatsApp tanpa merangkum poin keputusan utama.', score: 66, sub: { empathy: 16, discovery: 16, value: 18, cta: 16 }, tip: 'Lebih baik sertakan ringkasan 2 opsi paling pas dan jadwal konfirmasi spesifik.' },
        { key: 'D', text: 'Merangkum manfaat utama yang sudah disepakati, menawarkan 2 opsi premi sesuai kenyamanan cashflow, dan mengunci jadwal konkret langkah berikutnya bersama pasangan/keluarga.', score: 95, sub: { empathy: 24, discovery: 23, value: 24, cta: 24 }, tip: 'Closing konsultatif yang sangat kuat: mempersempit pilihan dan mengunci komitmen nyata.' }
      ]
    }
  };

  function getMcqForSkill(skill) {
    if (activeMcqBank && Array.isArray(activeMcqBank.options) && activeMcqBank.options.length) {
      return activeMcqBank;
    }
    return MCQ_BY_SKILL[skill] || MCQ_BY_SKILL['Handling Objection'];
  }

  function renderMcqOptions(skill) {
    const bank = getMcqForSkill(skill);
    activeMcqOptions = bank.options || [];
    selectedOptionKey = '';
    const container = document.getElementById('tmMcqOptions');
    if (!container) return;
    container.innerHTML = activeMcqOptions.map(opt => (
      '<button type="button" class="tm-mcq-card js-mcq-pick" data-opt="' + esc(opt.key) + '" role="radio" aria-checked="false">'
      + '<span class="tm-mcq-badge">' + esc(opt.key) + '</span>'
      + '<span class="tm-mcq-text">' + esc(opt.text) + '</span>'
      + '<span class="tm-radio-dot"></span>'
      + '</button>'
    )).join('');
    container.querySelectorAll('.js-mcq-pick').forEach(card => {
      card.addEventListener('click', () => {
        if (submitBtn.disabled) return;
        selectedOptionKey = card.getAttribute('data-opt') || '';
        container.querySelectorAll('.js-mcq-pick').forEach(c => {
          const on = c === card;
          c.classList.toggle('selected', on);
          c.setAttribute('aria-checked', on ? 'true' : 'false');
        });
        simError.style.display = 'none';
      });
    });
  }

  const WIZARD_TITLES = {
    1: 'Profil Nasabah',
    2: 'Situasi Pertemuan',
    3: 'Kebutuhan & Tujuan Finansial',
    4: 'Tantangan & Objection'
  };

  const UNLIMITED_BANK = {
    Basic: [
      { skill: 'Approaching', text: 'Anda baru berkenalan dengan seorang karyawan 30 tahun yang baru menikah di acara komunitas. Ia berkata: "Saya belum kepikiran soal asuransi, masih fokus cicilan rumah." Bagaimana Anda membuka percakapan dengan empatik?' },
      { skill: 'Presentasi Ide', text: 'Seorang ibu rumah tangga dengan 1 balita bertanya: "Sebenarnya bedanya dana darurat sama proteksi jiwa/kesehatan apa ya?" Jelaskan dengan sederhana dan relevan.' },
      { skill: 'Handling Objection', text: 'Prospek berusia 33 tahun berkata: "Saya sudah punya BPJS dan asuransi dari kantor, jadi rasanya sudah cukup." Bagaimana Anda merespons tanpa memaksa?' },
      { skill: 'Closing', text: 'Setelah diskusi 20 menit, prospek terlihat setuju bahwa proteksi keluarga penting tapi berkata: "Nanti saya kabari lagi ya." Bagaimana Anda mengarahkan ke langkah konkret berikutnya?' }
    ],
    Intermediate: [
      { skill: 'Approaching', text: 'Anda bertemu eksekutif 41 tahun via referral klien lama di coffee chat 20 menit. Ia tampak sibuk mengecek ponsel dan berkata: "Langsung to the point saja ya, saya cuma punya waktu sebentar." Bagaimana Anda membuka percakapan?' },
      { skill: 'Presentasi Ide', text: 'Seorang pengusaha 44 tahun dengan 2 anak mengeluhkan cashflow bisnis yang naik-turun. Bagaimana Anda membingkai proteksi income agar terasa sebagai pengaman bisnis, bukan sekadar beban premi?' },
      { skill: 'Handling Objection', text: 'Manajer senior 39 tahun berkata: "Premi bulanan tambahan itu sayang, mending uangnya saya putar di saham atau reksa dana saja." Bagaimana Anda menangani keberatan ini?' },
      { skill: 'Closing', text: 'Nasabah potensial sudah memahami gap proteksi jiwanya Rp 1,5 Miliar namun masih ragu memilih skema premi dan ingin menunda sampai akhir tahun. Bagaimana Anda mendorong komitmen hari ini?' }
    ],
    Advanced: [
      { skill: 'Approaching', text: 'Direktur perusahaan 49 tahun yang skeptis berkata sejak awal meeting: "Jujur saya kurang suka ditawari asuransi, dulu teman saya pernah ribet saat klaim." Bagaimana Anda membangun ulang trust dan menggali kebutuhannya?' },
      { skill: 'Presentasi Ide', text: 'Dokter spesialis 47 tahun berpenghasilan >Rp 120 juta/bulan memiliki aset properti tapi belum punya rencana proteksi penyakit kritis & suksesi keluarga. Sampaikan value proposition strategis dalam 1 pitch.' },
      { skill: 'Handling Objection', text: 'Pengusaha 50 tahun melontarkan objection berlapis: "Saya sudah punya 2 polis lama, bisnis lagi ekspansi, dan istri saya kurang setuju nambah pengeluaran bulanan." Bagaimana Anda memetakan dan menjawabnya?' },
      { skill: 'Closing', text: 'Pada sesi final review proposal proteksi income & warisan, nasabah membandingkan dengan kompetitor yang preminya 15% lebih murah dan minta diskon. Bagaimana Anda menjaga nilai solusi dan menutup komitmen?' }
    ]
  };

  const LEADERSHIP_BANK = {
    Basic: [
      {
        skill: 'Leadership Coaching',
        text: 'Raka, agent baru yang baru bergabung 3 minggu, datang ke sesi 1-on-1 dengan wajah murung. Ia baru saja ditolak 5 prospek berturut-turut dan berkata: "Kayaknya saya tidak berbakat jualan deh, Pak/Bu. Malu banget ditolak terus." Bagaimana langkah coaching terbaik Anda?',
        best: 'B',
        options: [
          { key: 'A', text: 'Langsung menegur bahwa 5 penolakan itu angka yang sangat kecil dan menyuruhnya menelepon 30 orang lagi hari ini tanpa membahas rasa takutnya.', score: 42, sub: { empathy: 8, discovery: 8, value: 14, cta: 12 }, tip: 'Menekan tanpa mendengar emosi agent baru justru mempercepat burnout dan berhenti.' },
          { key: 'B', text: 'Validasi perasaannya bahwa penolakan di awal itu wajar, ajak membedah 1 percakapan terakhir untuk menemukan hal yang bisa diperbaiki, lalu jadwalkan 2 joint fieldwork bareng minggu ini.', score: 96, sub: { empathy: 25, discovery: 24, value: 24, cta: 23 }, tip: 'Coaching ideal: empati, refleksi berbasis fakta, dan pendampingan konkret di lapangan.' },
          { key: 'C', text: 'Meminta Raka istirahat dulu seminggu dari prospek agar mentalnya tenang tanpa target aktivitas.', score: 56, sub: { empathy: 18, discovery: 12, value: 14, cta: 12 }, tip: 'Empatik, tetapi jeda tanpa evaluasi justru membuat rasa takut prospek semakin besar.' },
          { key: 'D', text: 'Mengambil alih seluruh daftar kontak Raka agar Anda saja yang menghubungi nasabahnya sampai closing.', score: 46, sub: { empathy: 12, discovery: 10, value: 12, cta: 12 }, tip: 'Mengerjakan semua tugas agent menghambat kemandirian dan skill Raka.' }
        ]
      },
      {
        skill: 'Leadership Coaching',
        text: 'Sinta, agent pemula di tim Anda, rajin ikut training namun sudah 2 minggu daftar Project 100-nya masih kosong karena ia merasa sungkan menghubungi teman lama. Bagaimana Anda membimbingnya memulai?',
        best: 'C',
        options: [
          { key: 'A', text: 'Membiarkannya mengisi daftar nama kapan pun ia siap agar tidak merasa tertekan.', score: 48, sub: { empathy: 16, discovery: 10, value: 12, cta: 10 }, tip: 'Tanpa struktur dan target kecil, agent baru akan terus menunda langkah pertama.' },
          { key: 'B', text: 'Mengancam tidak akan membantunya lagi jika besok 100 nama belum lengkap di sistem.', score: 38, sub: { empathy: 6, discovery: 8, value: 12, cta: 12 }, tip: 'Ancaman menumbuhkan rasa takut, bukan pemahaman manfaat Project 100.' },
          { key: 'C', text: 'Gali alasan rasa sungkannya, ubah mindset dari "menjual" menjadi "silaturahmi & peduli", bantu tulis 15 nama terdekat sekarang juga, dan roleplay kalimat sapaan ringan untuk 3 orang hari ini.', score: 95, sub: { empathy: 24, discovery: 24, value: 24, cta: 23 }, tip: 'Sangat baik: memecah target besar menjadi aksi mikro + simulasi langsung.' },
          { key: 'D', text: 'Menyuruhnya fokus menyebar brosur ke orang asing di mal agar tidak perlu menghubungi teman.', score: 58, sub: { empathy: 14, discovery: 14, value: 16, cta: 14 }, tip: 'Cold approach lebih berat bagi pemula dibanding melatih percakapan hangat terlebih dahulu.' }
        ]
      },
      {
        skill: 'Leadership Coaching',
        text: 'Deni baru closing polis pertamanya namun terlihat bingung saat harus melakukan review polis dan follow-up rutin. Ia bertanya: "Kalau sudah closing bukannya tugas kita selesai ya?" Bagaimana Anda mengarahkannya?',
        best: 'A',
        options: [
          { key: 'A', text: 'Apresiasi closing pertamanya, tanyakan pengalaman pelayanan yang ia harapkan bila menjadi nasabah, jelaskan bahwa after-sales adalah sumber trust & referral terbesar, lalu buat checklist follow-up 30 hari bersama.', score: 96, sub: { empathy: 24, discovery: 24, value: 24, cta: 24 }, tip: 'Tepat: merayakan keberhasilan sambil menanamkan standar pelayanan profesional jangka panjang.' },
          { key: 'B', text: 'Menjawab singkat "Nanti juga paham sendiri, fokus cari nasabah baru dulu saja."', score: 44, sub: { empathy: 10, discovery: 8, value: 14, cta: 12 }, tip: 'Mengabaikan after-sales berisiko menurunkan persistency dan merusak reputasi advisor.' },
          { key: 'C', text: 'Mengirimkan PDF SOP setebal 40 halaman lewat WhatsApp dan menyuruhnya membaca sendiri malam ini.', score: 58, sub: { empathy: 12, discovery: 12, value: 18, cta: 16 }, tip: 'Materi tanpa diskusi praktis jarang diterapkan oleh agent baru.' },
          { key: 'D', text: 'Menyerahkan seluruh proses after-sales ke admin cabang agar Deni tidak perlu belajar.', score: 50, sub: { empathy: 14, discovery: 10, value: 14, cta: 12 }, tip: 'Hubungan dengan nasabah tetap harus dibangun oleh advisor yang dipercaya.' }
        ]
      },
      {
        skill: 'Leadership Coaching',
        text: 'Nadia sering terlambat menghadiri morning briefing dan jarang mencatat aktivitas hariannya di GrowthHub. Saat ditanya, ia menjawab: "Saya kerja kok di lapangan, cuma lupa isi laporan." Apa respons coaching Anda?',
        best: 'D',
        options: [
          { key: 'A', text: 'Menyindirnya di grup WhatsApp tim agar agent lain ikut disiplin.', score: 34, sub: { empathy: 6, discovery: 6, value: 12, cta: 10 }, tip: 'Teguran di depan umum merusak psikologis dan trust dalam tim.' },
          { key: 'B', text: 'Tidak masalah asalkan akhir bulan ia tetap bisa menghasilkan closing.', score: 52, sub: { empathy: 16, discovery: 10, value: 14, cta: 12 }, tip: 'Tanpa data aktivitas, leader tidak bisa mendiagnosis akar masalah saat performa turun.' },
          { key: 'C', text: 'Langsung memotong jadwal pendampingannya sampai ia datang tepat waktu 1 bulan penuh.', score: 44, sub: { empathy: 8, discovery: 10, value: 14, cta: 12 }, tip: 'Menarik dukungan tanpa menggali kendala membuat masalah disiplin berlarut.' },
          { key: 'D', text: 'Ajak bicara 1-on-1, apresiasi upayanya di lapangan, tanyakan kendala waktunya di pagi hari, tunjukkan bagaimana tracking GrowthHub membantu melacak konversi, lalu sepakati jadwal pengisian 5 menit setiap sore.', score: 95, sub: { empathy: 24, discovery: 24, value: 23, cta: 24 }, tip: 'Coaching berbasis solusi: tegas pada kebiasaan, empatik pada konteks, dan terukur.' }
        ]
      }
    ],
    Intermediate: [
      {
        skill: 'Leadership Coaching',
        text: 'Budi, advisor senior 1 tahun, punya 25 nama di pipeline Project 100 tetapi belum ada satu pun yang closing selama 6 minggu terakhir. Ia merasa sudah bekerja keras setiap hari. Bagaimana Anda melakukan sesi coaching berbasis data?',
        best: 'B',
        options: [
          { key: 'A', text: 'Menyuruhnya membuang semua 25 prospek lama dan mencari 50 prospek baru dari nol.', score: 48, sub: { empathy: 10, discovery: 10, value: 14, cta: 14 }, tip: 'Membuang pipeline tanpa membedah titik macet membuat pola kesalahan terulang.' },
          { key: 'B', text: 'Review bersama rasio konversi dari approaching ke closing di 5 prospek terhangat, gali di tahap mana nasabah berhenti, roleplay bagian tersebut, dan kunci target 3 follow-up berkualitas minggu ini.', score: 96, sub: { empathy: 24, discovery: 25, value: 24, cta: 23 }, tip: 'Coaching berbasis data dan latihan terarah sangat efektif membongkar bottleneck pipeline.' },
          { key: 'C', text: 'Memberi motivasi umum "Semangat terus Bud, rezeki tidak ke mana" tanpa memeriksa isi pipeline-nya.', score: 54, sub: { empathy: 18, discovery: 10, value: 14, cta: 12 }, tip: 'Semangat tanpa diagnosis teknis tidak memperbaiki tingkat konversi.' },
          { key: 'D', text: 'Membandingkannya secara langsung dengan top producer tim agar ia merasa tertantang.', score: 40, sub: { empathy: 8, discovery: 8, value: 12, cta: 12 }, tip: 'Perbandingan personal sering menimbulkan defensif dan rendah diri.' }
        ]
      },
      {
        skill: 'Leadership Coaching',
        text: 'Clara selalu rajin closing polis kesehatan dasar dengan premi kecil, namun selalu menghindar setiap kali diminta menawarkan proteksi income atau penyakit kritis ke nasabah mapan karena merasa "tidak enak menawarkan angka besar". Bagaimana Anda meng-coach Clara?',
        best: 'C',
        options: [
          { key: 'A', text: 'Memaksanya menaikkan target premi 3 kali lipat bulan depan tanpa mengubah cara presentasinya.', score: 42, sub: { empathy: 8, discovery: 8, value: 14, cta: 12 }, tip: 'Target angka tanpa membenahi mindset dan skrip presentasi hanya menambah stres.' },
          { key: 'B', text: 'Membiarkannya tetap di polis kecil saja karena yang penting jumlah nasabah banyak.', score: 56, sub: { empathy: 16, discovery: 12, value: 14, cta: 14 }, tip: 'Nasabah mapan berisiko under-insured dan potensi karier Clara tidak berkembang.' },
          { key: 'C', text: 'Gali keyakinan pembatasnya soal "angka besar", ajak menghitung kebutuhan proteksi riil nasabah lewat Financial Check, lalu lakukan roleplay presentasi berbasis risiko keluarga sebelum meeting berikutnya.', score: 95, sub: { empathy: 24, discovery: 24, value: 24, cta: 23 }, tip: 'Menggeser fokus dari "harga premi" ke "kebutuhan riil nasabah" menghilangkan mental block.' },
          { key: 'D', text: 'Menyuruhnya membawa Anda ke setiap meeting nasabah mapan seterusnya agar Anda yang closing.', score: 54, sub: { empathy: 14, discovery: 12, value: 14, cta: 14 }, tip: 'Joint call baik untuk 1-2 contoh awal, bukan ketergantungan permanen.' }
        ]
      },
      {
        skill: 'Leadership Coaching',
        text: 'Tiga bulan menjelang kualifikasi kontes tahunan, Kevin terlihat kehilangan fokus karena ia merasa selisih targetnya terlalu jauh (baru tercapai 45%). Ia berkata: "Kayaknya tahun ini lepas aja deh, ngejar tahun depan." Apa respons coaching terbaik Anda?',
        best: 'A',
        options: [
          { key: 'A', text: 'Dengarkan rasa lelahnya, hubungkan kembali ke alasan pribadi ("why") ia mengejar kualifikasi, pecah sisa target 55% menjadi target mingguan & harian yang realistis, lalu sepakati check-in setiap Jumat.', score: 96, sub: { empathy: 24, discovery: 24, value: 24, cta: 24 }, tip: 'Sangat kuat: menghidupkan ulang motivasi internal + memecah gunung besar menjadi langkah mingguan.' },
          { key: 'B', text: 'Setuju saja untuk menyerah tahun ini agar Kevin tidak kecewa di akhir tahun.', score: 44, sub: { empathy: 16, discovery: 8, value: 10, cta: 10 }, tip: 'Menyerah terlalu cepat membiasakan tim berhenti saat menghadapi tekanan.' },
          { key: 'C', text: 'Menjanjikan hadiah pribadi tambahan dari kantong Anda tanpa membahas strategi penjualannya.', score: 52, sub: { empathy: 14, discovery: 10, value: 14, cta: 14 }, tip: 'Insentif sesaat tidak menggantikan kejelasan strategi dan disiplin eksekusi.' },
          { key: 'D', text: 'Mengingatkannya dengan keras bahwa ia akan malu di depan cabang jika gagal lolos.', score: 36, sub: { empathy: 6, discovery: 8, value: 12, cta: 10 }, tip: 'Tekanan berbasis rasa malu justru menurunkan performa dan kepercayaan diri.' }
        ]
      },
      {
        skill: 'Leadership Coaching',
        text: 'Dalam sesi review bulanan, Maya sering menyalahkan kondisi ekonomi, harga premi, dan ketatnya persaingan setiap kali targetnya meleset. Bagaimana Anda membantunya beralih dari mindset menyalahkan ke ownership?',
        best: 'D',
        options: [
          { key: 'A', text: 'Langsung berdebat dan membuktikan bahwa advisor lain tetap bisa closing meski ekonomi sulit.', score: 46, sub: { empathy: 8, discovery: 10, value: 16, cta: 12 }, tip: 'Debat langsung memicu sikap defensif dan menutup ruang refleksi.' },
          { key: 'B', text: 'Mengiyakan seluruh keluhannya agar suasana review tetap nyaman dan cepat selesai.', score: 48, sub: { empathy: 18, discovery: 8, value: 10, cta: 12 }, tip: 'Terlalu permisif memperkuat kebiasaan mencari alasan eksternal.' },
          { key: 'C', text: 'Mengurangi kuota targetnya sementara waktu tanpa mengevaluasi aktivitas prospeknya.', score: 50, sub: { empathy: 14, discovery: 10, value: 14, cta: 12 }, tip: 'Menurunkan standar tanpa coaching tidak menyelesaikan akar masalah.' },
          { key: 'D', text: 'Akui bahwa pasar memang menantang, lalu ajukan pertanyaan coaching: "Dari semua faktor, 2 hal apa yang 100% ada dalam kendali Maya minggu ini?" dan kunci rencana aksi spesifiknya.', score: 95, sub: { empathy: 24, discovery: 25, value: 23, cta: 23 }, tip: 'Pertanyaan coaching yang fokus pada "circle of control" membangun ownership sejati.' }
        ]
      }
    ],
    Advanced: [
      {
        skill: 'Leadership Coaching',
        text: 'Dua advisor andalan di tim Anda, Andre dan Reza, berselisih paham karena merasa menghubungi prospek yang sama dari satu komunitas, dan suasana di grup WhatsApp tim mulai memanas. Bagaimana Anda menangani konflik ini?',
        best: 'B',
        options: [
          { key: 'A', text: 'Membahas siapa yang benar dan siapa yang salah secara terbuka di grup WhatsApp tim agar transparan.', score: 34, sub: { empathy: 6, discovery: 8, value: 10, cta: 10 }, tip: 'Menyelesaikan konflik personal di grup publik memperkeruh suasana dan memecah tim.' },
          { key: 'B', text: 'Meredam chat grup secara profesional, mendengar kedua pihak terpisah secara objektif berbasis timeline interaksi, memfasilitasi mediasi win-win (misal split case / etika ownership), lalu merumuskan aturan main bersama tim.', score: 96, sub: { empathy: 25, discovery: 24, value: 24, cta: 23 }, tip: 'Kepemimpinan matang: adil, berbasis fakta, menjaga harmoni tim, dan mencegah konflik berulang.' },
          { key: 'C', text: 'Memihak advisor yang omzetnya lebih besar agar top producer tidak kecewa.', score: 38, sub: { empathy: 6, discovery: 8, value: 12, cta: 12 }, tip: 'Standar ganda menghancurkan kepercayaan dan budaya integritas seluruh tim.' },
          { key: 'D', text: 'Membiarkan mereka menyelesaikan sendiri karena keduanya sudah dewasa.', score: 46, sub: { empathy: 10, discovery: 10, value: 14, cta: 12 }, tip: 'Konflik yang dibiarkan berpotensi menular dan merusak kolaborasi tim.' }
        ]
      },
      {
        skill: 'Leadership Coaching',
        text: 'Dina, top producer tim Anda selama 2 tahun terakhir, diam-diam mengaku sedang burnout dan mulai mempertimbangkan tawaran pindah ke agensi lain karena merasa "sudah mentok dan hanya mengejar angka". Bagaimana Anda melakukan retention coaching?',
        best: 'C',
        options: [
          { key: 'A', text: 'Mengingatkannya pada jasa Anda saat dulu melatihnya dari nol agar ia merasa tidak enak jika pindah.', score: 36, sub: { empathy: 6, discovery: 8, value: 12, cta: 10 }, tip: 'Guilt-tripping tidak membangun loyalitas jangka panjang.' },
          { key: 'B', text: 'Mengabaikan keluhannya karena menganggap itu hanya kelelahan sementara akhir kuartal.', score: 40, sub: { empathy: 8, discovery: 8, value: 12, cta: 12 }, tip: 'Mengabaikan sinyal burnout top performer adalah penyebab utama kehilangan talenta terbaik.' },
          { key: 'C', text: 'Dengarkan secara mendalam aspirasi jangka panjang & sumber kelelahannya, bantu tata ulang ritme kerja yang sehat, dan petakan jalur karier baru (misal membangun unit / mentoring) dengan milestone 90 hari bersama.', score: 96, sub: { empathy: 25, discovery: 24, value: 24, cta: 23 }, tip: 'Retensi kelas atas: memberi makna baru, keseimbangan, dan jenjang pertumbuhan nyata.' },
          { key: 'D', text: 'Langsung mencabut seluruh targetnya selama 3 bulan tanpa menyusun rencana pengembangan peran.', score: 56, sub: { empathy: 18, discovery: 12, value: 14, cta: 12 }, tip: 'Istirahat perlu diiringi peta pertumbuhan baru agar rasa "mentok" benar-benar teratasi.' }
        ]
      },
      {
        skill: 'Leadership Coaching',
        text: 'Hendra adalah penjual pribadi yang sangat hebat, tetapi sejak dipromosikan menjadi leader baru ia kesulitan membina 4 agent juniornya dan mengeluh: "Lebih cepat saya jualan sendiri daripada ngajarin mereka yang lambat." Bagaimana Anda membimbing transisi leadership-nya?',
        best: 'A',
        options: [
          { key: 'A', text: 'Apresiasi kekuatan penjualannya, bantu ia melihat pergeseran peran dari "pemain bintang" ke "pelatih yang menggandakan dampak", latih teknik coaching GROW 15 menit, dan dampingi sesi coaching pertamanya bersama 1 agent.', score: 96, sub: { empathy: 24, discovery: 24, value: 24, cta: 24 }, tip: 'Transisi leader yang tepat: menggeser mindset leverage dan melatih skill coaching secara praktis.' },
          { key: 'B', text: 'Mengambil alih kembali pembinaan ke-4 junior tersebut agar Hendra fokus jualan pribadi saja.', score: 48, sub: { empathy: 14, discovery: 10, value: 12, cta: 12 }, tip: 'Mengambil alih tugasnya membuat Hendra tidak pernah tumbuh sebagai leader.' },
          { key: 'C', text: 'Menyuruhnya lebih keras dan menuntut agar agent juniornya langsung bisa secepat dirinya.', score: 38, sub: { empathy: 6, discovery: 8, value: 12, cta: 12 }, tip: 'Memaksakan standar senior secara instan membuat agent junior cepat patah semangat.' },
          { key: 'D', text: 'Menyarankan untuk mengganti semua agent juniornya dengan rekrutan baru yang sudah berpengalaman.', score: 50, sub: { empathy: 10, discovery: 12, value: 14, cta: 14 }, tip: 'Masalah utamanya adalah metode coaching leader, bukan semata-mata kualitas rekrutan.' }
        ]
      },
      {
        skill: 'Leadership Coaching',
        text: 'Salah satu agent senior di tim sering melontarkan komentar sinis saat meeting tim soal kebijakan baru dan program GrowthHub sehingga agent-agent baru ikut ragu dan pasif. Apa strategi leadership Anda?',
        best: 'D',
        options: [
          { key: 'A', text: 'Berdebat sengit dengannya di depan seluruh peserta meeting untuk menunjukkan otoritas leader.', score: 38, sub: { empathy: 6, discovery: 8, value: 12, cta: 12 }, tip: 'Konfrontasi terbuka merusak psikologis ruangan dan membuat peserta lain tegang.' },
          { key: 'B', text: 'Berpura-pura tidak mendengar komentarnya agar meeting cepat selesai.', score: 44, sub: { empathy: 10, discovery: 8, value: 14, cta: 12 }, tip: 'Membiarkan sinisme terbuka menggerogoti budaya positif dan semangat agent baru.' },
          { key: 'C', text: 'Mengeluarkannya dari undangan meeting tim seterusnya tanpa berdiskusi dengannya.', score: 42, sub: { empathy: 8, discovery: 10, value: 12, cta: 12 }, tip: 'Eksklusi sepihak memicu resistensi yang lebih besar di belakang layar.' },
          { key: 'D', text: 'Jaga forum tetap konstruktif dengan memarkir masukannya ke sesi khusus, lalu ajak bicara 1-on-1 untuk menggali kekhawatiran aslinya, jelaskan dampak pengaruh seniornya pada junior, dan libatkan ia memberi solusi konstruktif.', score: 95, sub: { empathy: 24, discovery: 24, value: 24, cta: 23 }, tip: 'Sangat efektif: melindungi budaya forum sekaligus mengubah kritik senior menjadi kontribusi positif.' }
        ]
      }
    ]
  };

  const QUICK_DRILL_BANK = {
    'Approaching': {
      Basic: 'Kenalan baru (31 thn, menikah) baru saja punya anak pertama. Susun kalimat pembuka hangat + 1 pertanyaan discovery untuk memahami prioritas keluarganya.',
      Intermediate: 'Kontak lama (40 thn, manajer) membalas chat Anda dengan singkat: "Lagi sibuk banget nih akhir-akhir ini." Buat pendekatan empatik yang memicu percakapan finansial tanpa terkesan hard-selling.',
      Advanced: 'Pemilik bisnis (48 thn, skeptis) hanya memberi Anda 10 menit di sela meeting. Buat pembukaan berwibawa yang langsung memancing refleksi risiko bisnis & income keluarganya.'
    },
    'Presentasi Ide': {
      Basic: 'Jelaskan konsep perlindungan penghasilan (income protection) kepada karyawan 29 tahun yang baru mulai menabung, lalu tawarkan langkah review sederhana.',
      Intermediate: 'Presentasikan mengapa asuransi kesehatan kantor tetap memiliki celah (limit tahunan & risiko pindah kerja/pensiun) kepada profesional 38 tahun dengan 2 anak.',
      Advanced: 'Presentasikan strategi kombinasi proteksi penyakit kritis & legacy planning kepada pengusaha 46 tahun agar likuiditas perusahaan dan keluarga sama-sama terjaga.'
    },
    'Handling Objection': {
      Basic: 'Nasabah berkata: "Saya masih muda dan jarang sakit, nanti saja kalau umur sudah 40-an." Susun respons empatik + edukasi risiko waktu & kesehatan.',
      Intermediate: 'Nasabah berkata: "Saya sudah punya asuransi dari kantor, jadi belum perlu proteksi tambahan saat ini." Bagaimana Anda merespons secara terstruktur?',
      Advanced: 'Nasabah berkata: "Saya pernah dengar klaim asuransi itu dipersulit dan uang premi hangus kalau tidak dipakai. Kenapa saya harus percaya?" Jawab dengan transparan & tenang.'
    },
    'Closing': {
      Basic: 'Nasabah menyukai ilustrasi yang Anda tunjukkan dan berkata "Bagus sih, tapi saya pikir-pikir dulu ya." Arahkan ke komitmen jadwal tindak lanjut yang jelas.',
      Intermediate: 'Nasabah sudah cocok dengan manfaatnya namun masih ragu antara 2 opsi premi dan ingin izin pasangan dulu. Susun closing yang membantu keputusan bersama pasangan.',
      Advanced: 'Nasabah berpenghasilan tinggi setuju dengan konsep proteksi tapi terus menunda tanda tangan dengan alasan menunggu proyek selesai 3 bulan lagi. Dorong keputusan terukur hari ini.'
    }
  };

  const esc = s => String(s == null ? '' : s).replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;' }[m]));

  function setWizardStep(step) {
    wizardStep = Math.max(1, Math.min(4, Number(step) || 1));
    document.getElementById('tmWizardTitle').textContent = WIZARD_TITLES[wizardStep] || 'Profil Nasabah';
    document.querySelectorAll('.tm-step-node').forEach(node => {
      const ws = Number(node.getAttribute('data-ws'));
      node.classList.toggle('active', ws === wizardStep);
      node.classList.toggle('done', ws < wizardStep);
    });
    document.querySelectorAll('.tm-wstep-panel').forEach(p => {
      p.classList.toggle('active', Number(p.getAttribute('data-wpanel')) === wizardStep);
    });
  }

  function showScreen(name, step) {
    document.querySelectorAll('.tm-screen').forEach(s => s.classList.remove('active'));
    const el = document.getElementById('tmScreen-' + name);
    if (el) el.classList.add('active');
    if (name === 'custom_wizard') {
      setWizardStep(step || 1);
    }
    window.scrollTo(0, 0);
  }

  document.querySelectorAll('.js-goto-screen').forEach(btn => {
    btn.addEventListener('click', () => {
      showScreen(btn.dataset.screen, btn.dataset.step ? Number(btn.dataset.step) : 1);
    });
  });

  document.querySelectorAll('.js-wstep-jump').forEach(btn => {
    btn.addEventListener('click', () => setWizardStep(Number(btn.dataset.ws)));
  });
  document.querySelectorAll('.js-wstep-next').forEach(btn => {
    btn.addEventListener('click', () => setWizardStep(wizardStep + 1));
  });
  document.querySelectorAll('.js-wstep-prev').forEach(btn => {
    btn.addEventListener('click', () => setWizardStep(wizardStep - 1));
  });

  document.querySelectorAll('.js-tm-home-tab').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.js-tm-home-tab').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const ht = btn.dataset.htab;
      ['challenge','progress','history'].forEach(k => {
        document.getElementById('tmHome-' + k).style.display = (k === ht) ? 'flex' : 'none';
      });
    });
  });

  document.querySelectorAll('.js-diff-pick').forEach(card => {
    card.addEventListener('click', () => {
      const scopeEl = card.closest('.tm-diff-grid') || document;
      scopeEl.querySelectorAll('.js-diff-pick').forEach(c => c.classList.remove('selected'));
      card.classList.add('selected');
      if (card.dataset.scope === 'leadership') {
        pickedLeadershipDiff = card.dataset.diff;
      } else {
        pickedDiff = card.dataset.diff;
      }
    });
  });

  document.querySelectorAll('.js-skill-pick').forEach(card => {
    card.addEventListener('click', () => {
      document.querySelectorAll('.js-skill-pick').forEach(c => {
        c.classList.remove('selected');
        c.setAttribute('aria-checked', 'false');
      });
      card.classList.add('selected');
      card.setAttribute('aria-checked', 'true');
      pickedSkill = card.dataset.skill;
    });
  });

  document.querySelectorAll('.js-qd-diff').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.js-qd-diff').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      pickedDiff = btn.dataset.diff;
    });
  });

  const simModal = document.getElementById('tmSimModal');
  const simMeta = document.getElementById('tmSimMeta');
  const simPrompt = document.getElementById('tmSimPrompt');
  const simFeedback = document.getElementById('tmSimFeedback');
  const simError = document.getElementById('tmSimError');
  const submitBtn = document.getElementById('tmSubmitSim');

  function buildScenario(mode) {
    activeCustomCtx = '';
    activeMcqBank = null;
    if (mode === 'Unlimited Case') {
      const pool = UNLIMITED_BANK[pickedDiff] || UNLIMITED_BANK.Intermediate;
      let idx = Math.floor(Math.random() * pool.length);
      if (pool.length > 1 && idx === lastUnlimitedIdx) {
        idx = (idx + 1) % pool.length;
      }
      lastUnlimitedIdx = idx;
      const item = pool[idx];
      pickedSkill = item.skill;
      return item.text;
    }
    if (mode === 'Unlimited Leadership') {
      const pool = LEADERSHIP_BANK[pickedLeadershipDiff] || LEADERSHIP_BANK.Intermediate;
      let idx = Math.floor(Math.random() * pool.length);
      if (pool.length > 1 && idx === lastLeadershipIdx) {
        idx = (idx + 1) % pool.length;
      }
      lastLeadershipIdx = idx;
      const item = pool[idx];
      pickedSkill = item.skill || 'Leadership Coaching';
      activeMcqBank = { best: item.best, options: item.options };
      return item.text;
    }
    if (mode === 'Quick Drill') {
      const bySkill = QUICK_DRILL_BANK[pickedSkill];
      if (bySkill) {
        return bySkill[pickedDiff] || bySkill.Intermediate;
      }
      return 'Latihan Quick Drill (' + pickedDiff + ') untuk skill ' + pickedSkill + ': Susun pendekatan empatik, ajukan pertanyaan terbuka untuk menggali situasi nasabah, sampaikan value yang relevan, dan tutup dengan langkah tindak lanjut yang jelas.';
    }
    // Custom Case — synthesize from ALL 4 wizard steps
    const usia = document.getElementById('tmUsia').value;
    const profesi = document.getElementById('tmProfesi').value;
    const income = document.getElementById('tmIncome').value;
    const status = document.getElementById('tmStatus').value;
    const hasIns = document.getElementById('tmHasIns').checked ? 'sudah memiliki asuransi sebelumnya' : 'belum memiliki asuransi';
    const cara = document.getElementById('tmCaraBertemu').value;
    const konteks = document.getElementById('tmKonteks').value;
    const sikap = document.getElementById('tmKeterbukaan').value;
    const kebutuhan = document.getElementById('tmKebutuhan').value;
    const horizon = document.getElementById('tmHorizon').value;
    const catatan = document.getElementById('tmKebutuhanCatatan').value.trim();
    const objection = document.getElementById('tmObjection').value;
    pickedSkill = document.getElementById('tmCustomSkill').value;
    pickedDiff = document.getElementById('tmCustomDiff').value;

    activeCustomCtx = [usia, profesi, income, status, hasIns, cara, konteks, sikap, kebutuhan, horizon, objection, catatan].filter(Boolean).join(' | ');
    return 'Nasabah ' + profesi + ' (' + usia + ', ' + status + ', penghasilan ' + income + ', ' + hasIns + '). '
      + 'Anda bertemu lewat ' + cara + ' dalam konteks ' + konteks + ' dengan sikap nasabah yang ' + sikap + '. '
      + 'Kebutuhan utama: ' + kebutuhan + ' (' + horizon + ')' + (catatan ? ' — ' + catatan : '') + '. '
      + 'Nasabah menyampaikan tantangan: "' + objection + '." Bagaimana respons ' + pickedSkill + ' Anda?';
  }

  function updateMasteryDom(mastery) {
    if (!mastery || typeof mastery !== 'object') return;
    Object.keys(mastery).forEach(sk => {
      const row = document.querySelector('[data-mastery-skill="' + sk + '"]');
      if (!row) return;
      const item = mastery[sk] || { avg: 0, runs: 0 };
      const avg = Math.max(0, Math.min(100, Number(item.avg) || 0));
      const runs = Math.max(0, Number(item.runs) || 0);
      const metaEl = row.querySelector('.js-mastery-meta');
      const barEl = row.querySelector('.js-mastery-bar');
      if (metaEl) {
        metaEl.textContent = runs > 0 ? (avg + '% · ' + runs + ' sesi') : '0% · Belum dicoba';
        metaEl.style.color = runs > 0 ? '#000000' : '#646464';
      }
      if (barEl) barEl.style.width = avg + '%';
    });
  }

  function prependHistoryDom(run) {
    if (!run) return;
    const container = document.getElementById('tmHome-history');
    const emptyEl = document.getElementById('tmHistoryEmpty');
    if (emptyEl) emptyEl.remove();
    const card = document.createElement('div');
    card.className = 'cc-card-ice';
    const title = esc(run.mode) + (run.skill ? ' &middot; ' + esc(run.skill) : '') + ' &middot; ' + esc(run.difficulty);
    card.innerHTML = '<div style="flex:1;"><div style="font-size:14px;font-weight:800;">' + title + '</div>'
      + '<div style="font-size:11px;color:#444;margin-top:2px;">' + esc(run.summary) + '</div></div>'
      + '<span class="cc-pill-green">' + (Number(run.score) || 0) + '/100</span>';
    container.prepend(card);
  }

  document.querySelectorAll('.js-start-sim').forEach(btn => {
    btn.addEventListener('click', () => {
      activeMode = btn.dataset.mode || 'Unlimited Case';
      activeScenario = buildScenario(activeMode);
      const activeDiffLabel = (activeMode === 'Unlimited Leadership') ? pickedLeadershipDiff : pickedDiff;
      simMeta.textContent = activeMode + ' · ' + pickedSkill + ' · ' + activeDiffLabel;
      simPrompt.textContent = activeScenario;
      simFeedback.style.display = 'none';
      simFeedback.innerHTML = '';
      simError.style.display = 'none';
      simError.textContent = '';
      renderMcqOptions(pickedSkill);
      simModal.classList.add('open');
    });
  });

  document.getElementById('tmCloseSim').addEventListener('click', () => simModal.classList.remove('open'));
  simModal.addEventListener('click', e => { if (e.target === simModal) simModal.classList.remove('open'); });

  submitBtn.addEventListener('click', async () => {
    const pickedObj = activeMcqOptions.find(o => o.key === selectedOptionKey);
    simError.style.display = 'none';
    if (!pickedObj) {
      simError.textContent = 'Pilih salah satu dari 4 opsi jawaban terlebih dahulu.';
      simError.style.display = 'block';
      return;
    }

    const bank = getMcqForSkill(pickedSkill);
    const bestKey = bank.best || 'A';

    submitBtn.disabled = true;
    const origText = submitBtn.textContent;
    submitBtn.textContent = 'Menilai pilihan Anda...';

    try {
      const fd = new FormData();
      fd.append('mode', activeMode);
      fd.append('skill', pickedSkill);
      fd.append('difficulty', (activeMode === 'Unlimited Leadership') ? pickedLeadershipDiff : pickedDiff);
      fd.append('scenario', activeScenario);
      fd.append('custom_ctx', activeCustomCtx);
      fd.append('selected_option', pickedObj.key);
      fd.append('option_score', String(pickedObj.score));
      fd.append('option_scores', JSON.stringify(pickedObj.sub || {}));
      fd.append('option_feedback', pickedObj.tip || '');
      fd.append('best_option', bestKey);
      fd.append('answer', pickedObj.text);

      const r = await fetch(BASE + 'tryme/evaluate', { method: 'POST', body: fd, credentials: 'same-origin' });
      const j = await r.json();
      if (!j.ok) {
        simError.textContent = j.error || 'Gagal menilai simulasi.';
        simError.style.display = 'block';
        return;
      }

      document.querySelectorAll('#tmMcqOptions .js-mcq-pick').forEach(c => {
        const k = c.getAttribute('data-opt');
        c.classList.remove('is-best', 'is-picked-warn');
        if (k === bestKey) {
          c.classList.add('is-best');
          const txtEl = c.querySelector('.tm-mcq-text');
          if (txtEl && !txtEl.querySelector('.tm-mcq-best-tag')) {
            txtEl.insertAdjacentHTML('beforeend', '<br><span class="tm-mcq-best-tag">Jawaban Terbaik</span>');
          }
        } else if (k === pickedObj.key) {
          c.classList.add('is-picked-warn');
        }
      });

      const ev = j.evaluation || {};
      const critHtml = (ev.criteria || []).map(c => {
        const pct = Math.min(100, Math.round(((Number(c.score) || 0) / Math.max(1, Number(c.max) || 25)) * 100));
        return '<div class="tm-crit-row"><div class="tm-crit-top"><span>' + esc(c.label) + '</span><span>' + (Number(c.score) || 0) + ' / ' + (Number(c.max) || 25) + '</span></div>'
          + '<div class="tm-crit-track"><div class="tm-crit-fill" style="width:' + pct + '%;"></div></div></div>';
      }).join('');

      const autoHabits = Array.isArray(j.auto_completed_habits) ? j.auto_completed_habits : [];
      const autoHabitHtml = autoHabits.length
        ? '<div class="tm-auto-habit-banner" style="margin-top:10px;padding:8px 11px;border-radius:10px;background:#EAF6EC;border:1px solid #B7E1BF;color:#1B5E20;font-size:11.5px;font-weight:700;">'
          + '&#10003; Daily 4 otomatis tercentang: '
          + autoHabits.map(h => esc(h.title || '') + (Number(h.xp_awarded) > 0 ? ' (+' + Number(h.xp_awarded) + ' XP)' : '')).join(', ')
          + '</div>'
        : '';

      simFeedback.style.display = 'block';
      simFeedback.innerHTML = '<div class="tm-eval-box">'
        + '<div class="tm-eval-head"><span class="tm-eval-score">Skor: ' + (Number(ev.score) || 0) + '/100</span><span class="tm-eval-tag">Pilihan Ganda</span></div>'
        + critHtml
        + '<p style="font-size:12px;font-weight:600;color:#111;margin:8px 0 4px;">' + esc(ev.summary || '') + '</p>'
        + '<p style="font-size:11.5px;color:#444;margin:0;line-height:1.4;"><strong>Saran latihan:</strong> ' + esc(ev.coaching_tip || '') + '</p>'
        + autoHabitHtml
        + '</div>';

      updateMasteryDom(j.skill_mastery);
      prependHistoryDom(j.run);
    } catch (err) {
      simError.textContent = 'Terjadi gangguan jaringan saat mengirim jawaban.';
      simError.style.display = 'block';
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = origText;
    }
  });
})();
</script>
</body>
</html>
