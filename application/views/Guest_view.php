<?php
$cc_has_custom_figma_nav = true;
$waveUrl = base_url('dist/img/figma/hero_red_wave.png');
?>
<!DOCTYPE html>
<html lang="id" class="cc-figma-html">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Guest</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
  <style>
    body.cc-guest-body {
      margin: 0 !important;
      padding: 0 !important;
      min-height: 100dvh;
      background: #F4F4F4 !important;
      font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
      color: #111111;
      overflow-x: hidden !important;
    }
    body.cc-guest-body * { box-sizing: border-box; }
    body.cc-guest-body .cc-bottom-nav-wrap,
    body.cc-guest-body .cc-secondary-bottom-nav,
    body.cc-guest-body .main-footer .icon-grid2,
    body.cc-guest-body .floating-wrapper { display: none !important; }
    body.cc-guest-body .main-footer {
      background: transparent !important;
      border: 0 !important;
      padding: 0 !important;
      margin: 0 !important;
      height: 0 !important;
      min-height: 0 !important;
    }

    .cc-guest-layout {
      display: flex;
      flex-direction: column;
      min-height: 100dvh;
      width: 100%;
    }
    .cc-guest-hero {
      position: relative;
      width: 100%;
      padding: 36px 24px 56px;
      background-color: #8F0002;
      background-image: linear-gradient(155deg, rgba(118, 0, 2, 0.36) 0%, rgba(168, 0, 3, 0.16) 55%, rgba(120, 0, 2, 0.42) 100%),
                        url('<?php echo $waveUrl; ?>');
      background-size: cover;
      background-position: center 62%;
      border-radius: 0 0 46% 46% / 0 0 28px 28px;
      color: #FFFFFF;
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }
    .cc-guest-hero-logo {
      width: 68px;
      height: auto;
      margin-bottom: 14px;
      filter: drop-shadow(0 6px 16px rgba(0, 0, 0, 0.25));
    }
    .cc-guest-hero-title {
      font-size: clamp(24px, 5vw, 44px);
      font-weight: 800;
      font-style: italic;
      line-height: 1.12;
      margin: 0 0 10px;
      color: #FFFFFF;
    }
    .cc-guest-hero-sub {
      font-size: clamp(12.5px, 2.5vw, 15px);
      font-weight: 500;
      line-height: 1.5;
      color: rgba(255, 255, 255, 0.92);
      max-width: 380px;
      margin: 0;
    }

    .cc-guest-main {
      flex: 1;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0 clamp(16px, 4vw, 40px) 36px;
      margin-top: -28px;
      position: relative;
      z-index: 2;
    }
    .cc-guest-card {
      width: min(100%, 580px);
      background: #FFFFFF;
      border-radius: 24px;
      padding: clamp(24px, 4vw, 38px) clamp(18px, 4vw, 34px);
      box-shadow: 0 14px 36px rgba(15, 23, 42, 0.10);
      border: 1px solid rgba(15, 23, 42, 0.05);
      text-align: center;
    }
    .cc-guest-brand-row {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      margin-bottom: 10px;
    }
    .cc-guest-brand-row img {
      height: 36px;
      width: auto;
    }
    .cc-guest-brand-row span {
      font-size: clamp(18px, 3.6vw, 22px);
      font-weight: 900;
      letter-spacing: 0.4px;
      color: #111111;
    }
    .cc-guest-desc {
      font-size: 13px;
      font-weight: 600;
      color: #6B7280;
      line-height: 1.5;
      margin: 0 0 24px;
    }
    .cc-guest-choices {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 14px;
    }
    .cc-guest-choice-link {
      text-decoration: none !important;
      display: block;
    }
    .cc-guest-choice-btn {
      width: 100%;
      min-height: 158px;
      padding: 20px 14px;
      border: none;
      border-radius: 18px;
      background: linear-gradient(155deg, #E22528 0%, #BD0306 68%, #930104 100%);
      color: #FFFFFF !important;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 10px;
      cursor: pointer;
      box-shadow: 0 8px 20px rgba(189, 3, 6, 0.25);
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .cc-guest-choice-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 26px rgba(189, 3, 6, 0.34);
    }
    .cc-guest-choice-btn img {
      height: 46px;
      width: auto;
      object-fit: contain;
    }
    .cc-guest-choice-title {
      font-size: 14px;
      font-weight: 800;
      line-height: 1.25;
      color: #FFFFFF;
    }
    .cc-guest-choice-sub {
      font-size: 11.5px;
      font-weight: 500;
      line-height: 1.3;
      color: rgba(255, 255, 255, 0.90);
    }
    .cc-guest-back-row {
      margin-top: 22px;
      font-size: 12.5px;
      font-weight: 600;
    }
    .cc-guest-back-row a {
      color: #BD0306;
      text-decoration: none;
    }
    .cc-guest-back-row a:hover {
      text-decoration: underline;
    }

    @media (max-width: 400px) {
      .cc-guest-choices {
        grid-template-columns: 1fr;
      }
      .cc-guest-choice-btn {
        min-height: 124px;
      }
    }

    @media (min-width: 769px) {
      .cc-guest-layout {
        flex-direction: row;
      }
      .cc-guest-hero {
        width: 44%;
        min-height: 100dvh;
        border-radius: 0;
        text-align: left;
        align-items: flex-start;
        padding: 48px clamp(32px, 5vw, 64px);
      }
      .cc-guest-main {
        width: 56%;
        margin-top: 0;
        padding: 40px clamp(24px, 4vw, 56px);
      }
    }
  </style>
</head>
<body class="loaded cc-figma-body cc-guest-body">
  <div class="cc-guest-layout">
    <section class="cc-guest-hero">
      <img src="<?php echo base_url('dist/img/logo_white.png'); ?>" alt="Connect Collaborate" class="cc-guest-hero-logo" />
      <h1 class="cc-guest-hero-title">Connect<br>Collaborate</h1>
      <p class="cc-guest-hero-sub">Leading life through planning your financial life.</p>
    </section>

    <main class="cc-guest-main">
      <form action="<?php echo base_url(); ?>Login/confirm" method="post" id="login_form" class="cc-guest-card">
        <div class="cc-guest-brand-row">
          <img src="<?php echo base_url('dist/img/logo_red.png'); ?>" alt="Connect" />
          <span>CONNECT COLLABORATE</span>
        </div>
        <p class="cc-guest-desc">Financial Check Up, Policy Review, &amp; Klaim Advisory</p>

        <div class="cc-guest-choices">
          <a href="<?php echo base_url(); ?>Home" class="cc-guest-choice-link">
            <button type="button" class="cc-guest-choice-btn btbig-box">
              <img src="<?php echo base_url('dist/img/icon_choose1.png'); ?>" alt="" />
              <span class="cc-guest-choice-title">Saya ingin tahu</span>
              <span class="cc-guest-choice-sub">pilih ekonomi saya</span>
            </button>
          </a>
          <a href="<?php echo base_url(); ?>Home" class="cc-guest-choice-link">
            <button type="button" class="cc-guest-choice-btn btbig-box">
              <img src="<?php echo base_url('dist/img/icon_choose2.png'); ?>" alt="" />
              <span class="cc-guest-choice-title">Saya telah</span>
              <span class="cc-guest-choice-sub">terdaftar</span>
            </button>
          </a>
        </div>

        <div class="cc-guest-back-row">
          <a href="<?php echo base_url('login'); ?>">&larr; Kembali ke halaman Login</a>
        </div>
      </form>
    </main>
  </div>

  <?php include "includes/footer.php"; ?>
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/login.js"></script>
  <script>
  function loginAsGuest() {
      var username = 'guest_name';
      var password = 'guest_password';
      var uEl = document.getElementById('username');
      var pEl = document.getElementById('password');
      if (uEl) uEl.value = username;
      if (pEl) pEl.value = password;
      document.getElementById('login_form').submit();
  }
  </script>
</body>
</html>
