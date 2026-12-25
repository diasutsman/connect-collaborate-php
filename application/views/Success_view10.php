<?php
if (!function_exists('cc_wla_compute_result')) {
    include_once APPPATH . 'helpers/cc_wla_helper.php';
}
$wla = isset($wla) && is_array($wla) ? $wla : cc_wla_compute_result(isset($assessment) ? $assessment : null);
$overallScore = (int) ($wla['overall_score'] ?? 0);
$statusLabel  = (string) ($wla['status_label'] ?? 'Cukup Selaras');
$statusTone   = (string) ($wla['status_tone'] ?? 'mid-high');
$summaryText  = (string) ($wla['summary_text'] ?? '');
$axes         = isset($wla['axes']) && is_array($wla['axes']) ? $wla['axes'] : array();
$discussions  = isset($wla['discussions']) && is_array($wla['discussions']) ? $wla['discussions'] : array();
$radar        = cc_wla_radar_geometry($axes, 180.0, 162.0, 96.0);

// SVG ring geometry (r=102, circumference = 2*pi*102 = 640.88)
$ringR = 102;
$ringCirc = round(2 * M_PI * $ringR, 2);
$ringOffset = round($ringCirc * (1 - ($overallScore / 100.0)), 2);

$wlaCssVer   = (int) @filemtime(FCPATH . 'dist/css/cc-wla-figma.css');
$skyImgUrl   = base_url('dist/img/figma/wla_result_sky.png?v=' . (int) @filemtime(FCPATH . 'dist/img/figma/wla_result_sky.png'));
$heroImgUrl  = base_url('dist/img/figma/wla_hero_mountain.png?v=' . (int) @filemtime(FCPATH . 'dist/img/figma/wla_hero_mountain.png'));

$arrowRightSvg = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg>';
$arrowLeftSvg  = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="M11 6l-6 6 6 6"/></svg>';
$checkSvg      = '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 12.5l5 5 10-10.5"/></svg>';
$cc_has_custom_figma_nav = true;
?>
<!DOCTYPE html>
<html lang="id" class="cc-figma-html">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Hasil Work Life Assessment</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
  <link rel="stylesheet" href="<?php echo base_url('dist/css/cc-wla-figma.css?v=' . $wlaCssVer); ?>">
</head>
<body class="hold-transition sidebar-mini cc-figma-body cc-wla-body">
<?php include APPPATH . 'views/includes/cc_desktop_shell_start.php'; ?>

<main class="cc-wla-shell" id="wlaResultRoot" data-assessment-id="<?php echo (int) ($wla['id'] ?? 0); ?>">

  <!-- ==================== SCREEN 16: HASIL ASSESSMENT WORK LIFE (Figma 174:735) ==================== -->
  <section class="cc-wla-step is-active" id="wlaResStep16" data-res-step="16">
    <div>
      <header class="cc-wla-sky-header">
        <img src="<?php echo $skyImgUrl; ?>" alt="" class="cc-wla-sky-bg" aria-hidden="true">
        <div class="cc-wla-sky-fade" aria-hidden="true"></div>
        <h1 class="cc-wla-sky-title">Hasil Assessment<br>Work Life</h1>
      </header>

      <div class="cc-wla-result-main">
        <div class="cc-wla-ring-card" role="img" aria-label="Skor Keseluruhan <?php echo $overallScore; ?> dari 100">
          <svg class="cc-wla-ring-svg" viewBox="0 0 244 244" aria-hidden="true">
            <circle cx="122" cy="122" r="<?php echo $ringR; ?>" fill="none" stroke="#E5E7EB" stroke-width="16"/>
            <circle
              cx="122"
              cy="122"
              r="<?php echo $ringR; ?>"
              fill="none"
              stroke="#BD0306"
              stroke-width="16"
              stroke-linecap="round"
              stroke-dasharray="<?php echo $ringCirc; ?>"
              stroke-dashoffset="<?php echo $ringOffset; ?>"
            />
          </svg>
          <div class="cc-wla-ring-center">
            <div class="cc-wla-ring-score-row">
              <span class="cc-wla-ring-num" id="wlaOverallScore"><?php echo $overallScore; ?></span>
              <span class="cc-wla-ring-den">/100</span>
            </div>
            <div class="cc-wla-ring-caption">Skor Keseluruhan</div>
          </div>
        </div>

        <div class="cc-wla-status-pill <?php echo $statusTone === 'high' ? 'is-high' : ''; ?>" id="wlaStatusPill">
          <?php echo htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8'); ?>
        </div>

        <p class="cc-wla-summary-text" id="wlaSummaryText">
          <?php echo htmlspecialchars($summaryText, ENT_QUOTES, 'UTF-8'); ?>
        </p>

        <div class="cc-wla-step-dots" aria-hidden="true">
          <span class="cc-wla-step-dot is-active"></span>
          <span class="cc-wla-step-dot"></span>
          <span class="cc-wla-step-dot"></span>
          <span class="cc-wla-step-dot"></span>
        </div>
      </div>
    </div>

    <div class="cc-wla-actions">
      <a href="<?php echo base_url('Assessment'); ?>" class="cc-wla-btn-prev">
        <?php echo $arrowLeftSvg; ?>
        <span class="cc-wla-btn-txt">Kembali</span>
      </a>
      <button type="button" class="cc-wla-btn-next js-wla-res-go" data-target="17">
        <span class="cc-wla-btn-txt">Lanjutkan</span>
        <?php echo $arrowRightSvg; ?>
      </button>
    </div>
  </section>

  <!-- ==================== SCREEN 17: PROFIL & INSIGHT KAMU (Figma 174:817) ==================== -->
  <section class="cc-wla-step" id="wlaResStep17" data-res-step="17">
    <div>
      <header class="cc-wla-sky-header">
        <img src="<?php echo $skyImgUrl; ?>" alt="" class="cc-wla-sky-bg" aria-hidden="true">
        <div class="cc-wla-sky-fade" aria-hidden="true"></div>
        <h1 class="cc-wla-sky-title">Profil &amp; Insight Kamu</h1>
      </header>

      <div class="cc-wla-result-main">
        <div class="cc-wla-radar-wrap">
          <svg class="cc-wla-radar-svg" viewBox="-26 0 412 332" role="img" aria-label="Grafik Radar 7 Aspek Work Life Assessment" id="wlaRadarSvg">
            <?php foreach ($radar['rings'] as $ringPts): ?>
              <polygon points="<?php echo $ringPts; ?>" fill="none" stroke="#D1D5DB" stroke-width="1"/>
            <?php endforeach; ?>

            <?php foreach ($radar['spokes'] as $sp): ?>
              <line x1="<?php echo $sp['x1']; ?>" y1="<?php echo $sp['y1']; ?>" x2="<?php echo $sp['x2']; ?>" y2="<?php echo $sp['y2']; ?>" stroke="#E5E7EB" stroke-width="1"/>
            <?php endforeach; ?>

            <polygon
              points="<?php echo $radar['data_polygon']; ?>"
              fill="rgba(216, 28, 31, 0.24)"
              stroke="#BD0306"
              stroke-width="2.4"
              stroke-linejoin="round"
            />

            <?php foreach ($radar['data_vertices'] as $v): ?>
              <circle cx="<?php echo $v['x']; ?>" cy="<?php echo $v['y']; ?>" r="4" fill="#BD0306" stroke="#FFFFFF" stroke-width="1.5"/>
            <?php endforeach; ?>

            <?php foreach ($radar['labels'] as $lbl):
              $lineCount = count($lbl['lines']) + 1;
              $startY = $lbl['y'] - (($lineCount - 1) * 6.5);
            ?>
              <text x="<?php echo $lbl['x']; ?>" y="<?php echo round($startY, 2); ?>" text-anchor="<?php echo $lbl['anchor']; ?>" font-family="Montserrat, sans-serif" font-size="10.5" font-weight="600" fill="#111111">
                <?php foreach ($lbl['lines'] as $li => $lText): ?>
                  <tspan x="<?php echo $lbl['x']; ?>" dy="<?php echo $li === 0 ? '0' : '13'; ?>"><?php echo htmlspecialchars($lText, ENT_QUOTES, 'UTF-8'); ?></tspan>
                <?php endforeach; ?>
                <tspan x="<?php echo $lbl['x']; ?>" dy="13" font-weight="700" fill="#BD0306">(<?php echo htmlspecialchars($lbl['score'], ENT_QUOTES, 'UTF-8'); ?>)</tspan>
              </text>
            <?php endforeach; ?>
          </svg>
        </div>

        <div class="cc-wla-step-dots" aria-hidden="true">
          <span class="cc-wla-step-dot"></span>
          <span class="cc-wla-step-dot is-active"></span>
          <span class="cc-wla-step-dot"></span>
          <span class="cc-wla-step-dot"></span>
        </div>
      </div>
    </div>

    <div class="cc-wla-actions">
      <button type="button" class="cc-wla-btn-prev js-wla-res-go" data-target="16">
        <?php echo $arrowLeftSvg; ?>
        <span class="cc-wla-btn-txt">Kembali</span>
      </button>
      <button type="button" class="cc-wla-btn-next js-wla-res-go" data-target="18">
        <span class="cc-wla-btn-txt">Lanjutkan</span>
        <?php echo $arrowRightSvg; ?>
      </button>
    </div>
  </section>

  <!-- ==================== SCREEN 18: RANGKUMAN DISKUSI (Figma 174:864) ==================== -->
  <section class="cc-wla-step" id="wlaResStep18" data-res-step="18">
    <div>
      <header class="cc-wla-sky-header">
        <img src="<?php echo $skyImgUrl; ?>" alt="" class="cc-wla-sky-bg" aria-hidden="true">
        <div class="cc-wla-sky-fade" aria-hidden="true"></div>
        <h1 class="cc-wla-sky-title">Rangkuman Diskusi</h1>
      </header>

      <div class="cc-wla-result-main">
        <div class="cc-wla-disc-list">
          <?php foreach ($discussions as $disc):
            $ans = trim((string) ($disc['answer'] ?? ''));
          ?>
          <article class="cc-wla-disc-card">
            <div class="cc-wla-disc-check" aria-hidden="true"><?php echo $checkSvg; ?></div>
            <div class="cc-wla-disc-body">
              <h2 class="cc-wla-disc-title"><?php echo htmlspecialchars((string) $disc['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
              <p class="cc-wla-disc-answer"><?php echo htmlspecialchars($ans !== '' ? $ans : '-', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
          </article>
          <?php endforeach; ?>
        </div>

        <div class="cc-wla-step-dots" aria-hidden="true">
          <span class="cc-wla-step-dot"></span>
          <span class="cc-wla-step-dot"></span>
          <span class="cc-wla-step-dot is-active"></span>
          <span class="cc-wla-step-dot"></span>
        </div>
      </div>
    </div>

    <div class="cc-wla-actions">
      <button type="button" class="cc-wla-btn-prev js-wla-res-go" data-target="17">
        <?php echo $arrowLeftSvg; ?>
        <span class="cc-wla-btn-txt">Kembali</span>
      </button>
      <button type="button" class="cc-wla-btn-next js-wla-res-go" data-target="19">
        <span class="cc-wla-btn-txt">Lanjutkan</span>
        <?php echo $arrowRightSvg; ?>
      </button>
    </div>
  </section>

  <!-- ==================== SCREEN 19: NEXT STEP (Figma 174:928) ==================== -->
  <section class="cc-wla-step cc-wla-hero-screen" id="wlaResStep19" data-res-step="19">
    <img src="<?php echo $heroImgUrl; ?>" alt="" class="cc-wla-hero-bg" aria-hidden="true">
    <div class="cc-wla-hero-scrim-top" aria-hidden="true"></div>
    <div class="cc-wla-hero-scrim-bottom" aria-hidden="true"></div>

    <div class="cc-wla-hero-top">
      <div class="cc-wla-hero-nav">
        <button type="button" class="cc-wla-hero-back js-wla-res-go" data-target="18" aria-label="Kembali ke Rangkuman Diskusi">
          <?php echo $arrowLeftSvg; ?>
        </button>
        <span></span>
      </div>

      <span class="cc-wla-nextstep-badge">Next Step</span>

      <p class="cc-wla-splash-sub">
        Mau mengeksplorasi peluang bisnis yang bisa membantu kamu mendekati kondisi ideal tersebut?
      </p>
    </div>

    <div class="cc-wla-hero-bottom">
      <a href="<?php echo base_url('partnership'); ?>" class="cc-wla-btn-cta-full" id="btnWlaExploreBusiness">
        <span class="cc-wla-btn-cta-label is-left">Lanjut ke eksplorasi<br>peluang bisnis</span>
        <?php echo $arrowRightSvg; ?>
      </a>
      <a href="<?php echo base_url('home'); ?>" class="cc-wla-hero-home-link">Kembali ke Beranda</a>
    </div>
  </section>
</main>

<?php include APPPATH . 'views/includes/cc_desktop_shell_end.php'; ?>
<script>
(function () {
  var steps = document.querySelectorAll('#wlaResultRoot [data-res-step]');
  function showResStep(target) {
    steps.forEach(function (el) {
      el.classList.toggle('is-active', String(el.getAttribute('data-res-step')) === String(target));
    });
    window.scrollTo({ top: 0, behavior: 'auto' });
  }
  document.querySelectorAll('.js-wla-res-go').forEach(function (btn) {
    btn.addEventListener('click', function () {
      showResStep(btn.getAttribute('data-target'));
    });
  });
})();
</script>
</body>
</html>
