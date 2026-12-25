<?php
/**
 * Shared Connect Collaborate Figma Success Card Template
 * Used across Success_view.php, Success_view2..9.php, and Success_view11.php
 * while preserving each view's exact message, links, button IDs, and routes.
 *
 * Expected vars:
 *   $cc_success_title       (string, default 'Berhasil!')
 *   $cc_success_message     (string HTML)
 *   $cc_success_primary     (array|null: ['href' => ..., 'label' => ..., 'id' => ...])
 *   $cc_success_secondary   (array|null: ['href' => ..., 'label' => ..., 'id' => ...])
 */
$sTitle     = isset($cc_success_title) ? (string) $cc_success_title : 'Success';
$sMessage   = isset($cc_success_message) ? (string) $cc_success_message : 'Data berhasil disimpan.';
$sPrimary   = isset($cc_success_primary) && is_array($cc_success_primary) ? $cc_success_primary : null;
$sSecondary = isset($cc_success_secondary) && is_array($cc_success_secondary) ? $cc_success_secondary : null;
$skyUrl     = base_url('dist/img/figma/wla_result_sky.png?v=' . (int) @filemtime(FCPATH . 'dist/img/figma/wla_result_sky.png'));
$logoUrl    = base_url('dist/img/logo_white.png');
?>
<!DOCTYPE html>
<html lang="id" class="cc-figma-html">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <link href="<?php echo base_url('dist/img/logo_red.png'); ?>" rel="shortcut icon" />
  <title><?php echo APP_NAME; ?> | <?php echo htmlspecialchars($sTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <?php include APPPATH . 'views/includes/include_js_css.php'; ?>
  <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
  <style>
    body.cc-succ-body {
      margin: 0 !important;
      padding: 0 !important;
      min-height: 100dvh;
      background: #F4F4F4 !important;
      font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
      color: #111111;
      display: flex;
      flex-direction: column;
    }
    .cc-succ-hero {
      position: relative;
      width: 100%;
      min-height: 210px;
      padding: 28px 20px 64px;
      background-color: #8F0002;
      background-image: linear-gradient(180deg, rgba(15, 25, 53, 0.32) 0%, rgba(189, 3, 6, 0.16) 52%, rgba(244, 244, 244, 0.96) 100%),
                        url('<?php echo $skyUrl; ?>');
      background-size: cover;
      background-position: center top;
      display: flex;
      align-items: flex-start;
      justify-content: center;
    }
    .cc-succ-brand {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      color: #FFFFFF;
      font-size: 16px;
      font-weight: 800;
      letter-spacing: 0.2px;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.24);
    }
    .cc-succ-brand img {
      height: 28px;
      width: auto;
      display: block;
    }
    .cc-succ-main {
      flex: 1;
      width: 100%;
      max-width: 100%;
      margin: -92px auto 0;
      padding: 0 clamp(16px, 4vw, 32px) 36px;
      position: relative;
      z-index: 2;
    }
    .cc-succ-card {
      width: min(100%, 620px);
      margin: 0 auto;
      background: #FFFFFF;
      border-radius: 24px;
      padding: 36px 26px 30px;
      text-align: center;
      box-shadow: 0 12px 34px rgba(15, 23, 42, 0.10);
      border: 1px solid rgba(15, 23, 42, 0.05);
    }
    .cc-succ-icon-ring {
      width: 92px;
      height: 92px;
      border-radius: 50%;
      margin: 0 auto 20px;
      background: linear-gradient(145deg, #E8FFF0 0%, #C9FFD6 100%);
      border: 4px solid #FFFFFF;
      box-shadow: 0 8px 22px rgba(13, 145, 75, 0.18);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #0D914B;
    }
    .cc-succ-title {
      font-size: 26px;
      font-weight: 800;
      line-height: 1.2;
      color: #111111;
      margin: 0 0 12px;
    }
    .cc-succ-desc {
      font-size: 14.5px;
      font-weight: 500;
      line-height: 1.65;
      color: #4B5563;
      margin: 0 0 26px;
    }
    .cc-succ-desc strong {
      color: #111111;
      font-weight: 700;
    }
    .cc-succ-actions {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .cc-succ-btn-primary,
    .cc-succ-btn-secondary {
      width: 100%;
      min-height: 48px;
      padding: 12px 22px;
      border-radius: 22px;
      border: 0;
      font-family: 'Montserrat', sans-serif;
      font-size: 14.5px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none !important;
      cursor: pointer;
      transition: transform 0.14s ease, filter 0.14s ease;
    }
    .cc-succ-btn-primary {
      background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%);
      color: #FFFFFF !important;
      box-shadow: 0 8px 20px rgba(189, 3, 6, 0.25);
    }
    .cc-succ-btn-secondary {
      background: linear-gradient(192.47deg, #F2F2F2 0.66%, #C8C8C8 56.31%);
      color: #111111 !important;
    }
    .cc-succ-btn-primary:hover,
    .cc-succ-btn-secondary:hover {
      filter: brightness(1.03);
    }
    .cc-succ-btn-primary:active,
    .cc-succ-btn-secondary:active {
      transform: scale(0.985);
    }
  </style>
</head>
<body class="cc-figma-body cc-succ-body">
  <header class="cc-succ-hero">
    <div class="cc-succ-brand">
      <img src="<?php echo $logoUrl; ?>" alt="Connect Collaborate">
      <span>Connect Collaborate</span>
    </div>
  </header>

  <main class="cc-succ-main">
    <section class="cc-succ-card" aria-live="polite">
      <div class="cc-succ-icon-ring" aria-hidden="true">
        <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 12.5l4.5 4.5L19 7.5"/>
        </svg>
      </div>
      <h1 class="cc-succ-title"><?php echo htmlspecialchars($sTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
      <p class="cc-succ-desc"><?php echo $sMessage; ?></p>

      <?php if ($sPrimary || $sSecondary): ?>
      <div class="cc-succ-actions">
        <?php if ($sPrimary): ?>
          <a href="<?php echo htmlspecialchars((string) $sPrimary['href'], ENT_QUOTES, 'UTF-8'); ?>"
             class="cc-succ-btn-primary"
             <?php echo !empty($sPrimary['id']) ? 'id="' . htmlspecialchars((string) $sPrimary['id'], ENT_QUOTES, 'UTF-8') . '"' : ''; ?>>
            <span><?php echo htmlspecialchars((string) $sPrimary['label'], ENT_QUOTES, 'UTF-8'); ?></span>
          </a>
        <?php endif; ?>
        <?php if ($sSecondary): ?>
          <a href="<?php echo htmlspecialchars((string) $sSecondary['href'], ENT_QUOTES, 'UTF-8'); ?>"
             class="cc-succ-btn-secondary"
             <?php echo !empty($sSecondary['id']) ? 'id="' . htmlspecialchars((string) $sSecondary['id'], ENT_QUOTES, 'UTF-8') . '"' : ''; ?>>
            <span><?php echo htmlspecialchars((string) $sSecondary['label'], ENT_QUOTES, 'UTF-8'); ?></span>
          </a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
