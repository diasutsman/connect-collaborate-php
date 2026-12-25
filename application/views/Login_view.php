<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title><?php echo APP_NAME; ?> | Log in</title>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    *, *::before, *::after {
      box-sizing: border-box;
    }

    html, body.cc-login-figma-page {
      margin: 0 !important;
      padding: 0 !important;
      width: 100%;
      min-height: 100vh;
      min-height: 100dvh;
      background: #0F1935 !important;
      font-family: 'Montserrat', sans-serif !important;
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
    }

    .cc-login-shell {
      position: relative;
      width: 100%;
      min-height: 100vh;
      min-height: 100dvh;
      display: flex;
      justify-content: center;
      background: #0F1935;
      overflow: hidden;
    }

    /* Full-bleed Figma Waterfront Sunset Panorama (node 159:46) — fluid edge-to-edge at every mobile/tablet width (never letterbox!) */
    .cc-login-canvas {
      position: relative;
      width: 100%;
      max-width: none;
      min-height: 100vh;
      min-height: 100dvh;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: clamp(110px, 19vh, 181px) clamp(24px, 8.5vw, 56px) clamp(52px, 10vh, 110px);
      isolation: isolate;
    }

    .cc-login-bg {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center 46%;
      z-index: 0;
      pointer-events: none;
      user-select: none;
    }

    /* Exact Figma bottom gradient scrim (node 153:152) */
    .cc-login-scrim {
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      height: 264px;
      background: linear-gradient(180.45deg, rgba(102, 102, 102, 0) 2.63%, rgb(15, 25, 53) 103.17%);
      z-index: 1;
      pointer-events: none;
    }

    .cc-login-top {
      position: relative;
      z-index: 2;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }

    /* Exact Figma "Welcome to" (node 159:7) */
    .cc-login-welcome-title {
      margin: 0 0 22px;
      font-family: 'Montserrat', sans-serif;
      font-size: 36px;
      font-weight: 700;
      line-height: 1.05;
      color: #FFFFFF;
      letter-spacing: -0.01em;
    }

    /* Exact Figma white brand lockup (node 153:158: original white Connect logo + Connect Collaborate) */
    .cc-login-lockup {
      display: block;
      width: min(325px, 100%);
      height: auto;
      margin: 0 0 28px;
    }

    /* Exact Figma subtitle (node 159:5) */
    .cc-login-subtitle {
      margin: 0;
      font-family: 'Montserrat', sans-serif;
      font-size: 12px;
      font-weight: 500;
      line-height: 15px;
      color: #FFFFFF;
      max-width: 325px;
    }

    /* Bottom glassmorphic social buttons stack (nodes 159:54 & 159:53) */
    .cc-login-actions {
      position: relative;
      z-index: 2;
      display: flex;
      flex-direction: column;
      gap: 11px;
      width: 100%;
      margin-top: auto;
      padding-top: 32px;
    }

    .cc-login-glass-btn {
      position: relative;
      display: flex;
      align-items: center;
      width: 100%;
      height: 54px;
      padding: 0 18px 0 16px;
      border-radius: 22px;
      /* Exact Figma node 159:42 / 159:56 (Rectangle 143): zero stroke/border, pure left-to-right translucent white->gray gradient */
      background: linear-gradient(90deg, rgba(255, 255, 255, 0.54) 0%, rgba(153, 153, 153, 0.29) 100%);
      border: none;
      color: #FFFFFF !important;
      text-decoration: none !important;
      cursor: pointer;
      transition: transform 0.16s ease, background 0.16s ease;
    }

    .cc-login-glass-btn:hover,
    .cc-login-glass-btn:focus {
      background: linear-gradient(90deg, rgba(255, 255, 255, 0.64) 0%, rgba(153, 153, 153, 0.38) 100%);
      outline: none;
    }

    .cc-login-glass-btn:active {
      transform: scale(0.985);
    }

    .cc-login-glass-icon {
      width: 40px;
      height: 40px;
      flex-shrink: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-right: 16px;
    }

    .cc-login-glass-icon img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      display: block;
    }

    .cc-login-glass-icon.is-google {
      width: 39px;
      height: 39px;
      margin-right: 17px;
    }

    .cc-login-glass-label {
      flex: 1;
      font-family: 'Kanit', 'Montserrat', sans-serif !important;
      font-size: 15px !important;
      font-weight: 400 !important;
      line-height: 1.2;
      color: #FFFFFF;
      text-align: left;
      white-space: nowrap;
    }

    .cc-login-glass-chevron {
      width: 24px;
      height: 24px;
      flex-shrink: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transform: rotate(180deg);
    }

    .cc-login-glass-chevron img {
      width: 24px;
      height: 24px;
      display: block;
    }

    .cc-login-store-row {
      display: none;
      margin-top: 18px;
      padding-top: 14px;
      border-top: 1px solid rgba(255, 255, 255, 0.22);
      justify-content: center;
      align-items: center;
      gap: 16px;
    }

    .cc-login-store-row img {
      height: 34px;
      width: auto;
      display: block;
    }

    .cc-login-desk-head {
      display: none;
    }

    /* Responsive Desktop (>=769px): True fluid full-bleed split-screen (Zero narrow phone box) */
    @media (min-width: 769px) {
      html, body.cc-login-figma-page {
        background: #FFFFFF !important;
      }

      .cc-login-shell {
        width: 100%;
        min-height: 100vh;
        display: block;
        background: #FFFFFF;
      }

      .cc-login-canvas {
        max-width: none;
        width: 100%;
        min-height: 100vh;
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(380px, 0.85fr);
        padding: 0;
        border-radius: 0;
        box-shadow: none;
        border: none;
      }

      .cc-login-visual-pane {
        position: relative;
        min-height: 100vh;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        padding: clamp(72px, 12vh, 140px) clamp(40px, 5vw, 76px) 56px;
        isolation: isolate;
      }

      .cc-login-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center 48%;
      }

      .cc-login-welcome-title {
        font-size: clamp(38px, 3.8vw, 54px);
        margin-bottom: 22px;
      }

      .cc-login-lockup {
        width: min(420px, 90%);
        margin-bottom: 24px;
      }

      .cc-login-subtitle {
        font-size: clamp(14px, 1.25vw, 17px);
        line-height: 1.55;
        max-width: 440px;
      }

      .cc-login-actions {
        background: #FFFFFF;
        min-height: 100vh;
        padding: 48px clamp(32px, 4.5vw, 64px);
        margin-top: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 14px;
        box-shadow: -12px 0 40px rgba(15, 25, 53, 0.10);
      }

      .cc-login-desk-head {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
        max-width: 390px;
        margin-bottom: 14px;
      }

      .cc-login-desk-brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
      }

      .cc-login-desk-brand img {
        width: 38px;
        height: 38px;
        object-fit: contain;
        display: block;
      }

      .cc-login-desk-brand span {
        font-family: 'Montserrat', sans-serif;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: 0.04em;
        color: #111827;
      }

      .cc-login-desk-title {
        margin: 0 0 8px;
        font-family: 'Montserrat', sans-serif;
        font-size: 26px;
        font-weight: 800;
        line-height: 1.2;
        color: #111827;
      }

      .cc-login-desk-sub {
        margin: 0;
        font-family: 'Montserrat', sans-serif;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
        color: #6B7280;
      }

      .cc-login-glass-btn {
        max-width: 390px;
        height: 56px;
        border-radius: 16px;
        background: #FFFFFF;
        border: 1.5px solid #E5E7EB;
        color: #111827 !important;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
        backdrop-filter: none;
        -webkit-backdrop-filter: none;
      }

      .cc-login-glass-btn:hover,
      .cc-login-glass-btn:focus {
        background: #FFF8F8;
        border-color: #BD0306;
        box-shadow: 0 8px 22px rgba(189, 3, 6, 0.12);
      }

      .cc-login-glass-label {
        color: #111827;
        font-family: 'Montserrat', sans-serif;
        font-size: 14.5px;
        font-weight: 600;
      }

      .cc-login-glass-chevron img {
        filter: brightness(0) saturate(100%) opacity(0.45);
      }

      .cc-login-store-row {
        display: flex;
        width: 100%;
        max-width: 390px;
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid #F1F5F9;
        justify-content: flex-start;
        gap: 14px;
      }
    }

    @media (max-width: 768px) {
      .cc-login-visual-pane {
        display: contents;
      }
    }

    /* Loading overlay preserved from legacy Login_view.php */
    .d_none {
      display: none;
    }

    .modal-backdrop {
      opacity: 0.86 !important;
    }

    .lds-ring {
      color: #C40000;
      position: absolute;
      left: calc(50% - 32px);
      top: calc(50% - 32px);
      display: inline-block;
      width: 80px;
      height: 80px;
    }

    .lds-ring div {
      box-sizing: border-box;
      display: block;
      position: absolute;
      width: 64px;
      height: 64px;
      margin: 8px;
      border: 8px solid currentColor;
      border-radius: 50%;
      animation: lds-ring 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
      border-color: currentColor transparent transparent transparent;
    }

    .lds-ring div:nth-child(1) { animation-delay: -0.45s; }
    .lds-ring div:nth-child(2) { animation-delay: -0.3s; }
    .lds-ring div:nth-child(3) { animation-delay: -0.15s; }

    @keyframes lds-ring {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    @media (prefers-reduced-motion: reduce) {
      .cc-login-glass-btn { transition: none; }
      .lds-ring div { animation: none; }
    }
  </style>
</head>

<body class="cc-login-figma-page">
  <main class="cc-login-shell">
    <section class="cc-login-canvas" aria-label="Connect Collaborate Login">
      <div class="cc-login-visual-pane">
        <img src="<?php echo base_url('dist/img/login-figma/login_waterfront_sunset.png'); ?>" alt="" class="cc-login-bg">
        <div class="cc-login-scrim" aria-hidden="true"></div>

        <div class="cc-login-top">
          <h1 class="cc-login-welcome-title">Welcome to</h1>
          <img src="<?php echo base_url('dist/img/login-figma/login_brand_lockup.svg'); ?>" alt="Connect Collaborate" class="cc-login-lockup">
          <p class="cc-login-subtitle">
            Log in to get moment updates<br>
            on the things that interest you
          </p>
        </div>
      </div>

      <div class="cc-login-actions">
        <div class="cc-login-desk-head">
          <div class="cc-login-desk-brand">
            <img src="<?php echo base_url('dist/img/logo_red.png'); ?>" alt="Connect">
            <span>CONNECT COLLABORATE</span>
          </div>
          <h2 class="cc-login-desk-title">Sign in to your account</h2>
          <p class="cc-login-desk-sub">Log in to get moment updates on the things that interest you.</p>
        </div>

        <a href="javascript:void(0)" onclick="showFBLogin();" class="cc-login-glass-btn" id="btnLoginFacebook">
          <span class="cc-login-glass-icon">
            <img src="<?php echo base_url('dist/img/login-figma/login_icon_facebook.svg'); ?>" alt="Facebook">
          </span>
          <span class="cc-login-glass-label">Continue with facebook</span>
          <span class="cc-login-glass-chevron" aria-hidden="true">
            <img src="<?php echo base_url('dist/img/login-figma/login_icon_chevron.svg'); ?>" alt="">
          </span>
        </a>

        <a href="<?php echo base_url('login/glogin'); ?>" class="cc-login-glass-btn" id="btnLoginGoogle">
          <span class="cc-login-glass-icon is-google">
            <img src="<?php echo base_url('dist/img/login-figma/login_icon_google.svg'); ?>" alt="Gmail">
          </span>
          <span class="cc-login-glass-label">Continue with gmail</span>
          <span class="cc-login-glass-chevron" aria-hidden="true">
            <img src="<?php echo base_url('dist/img/login-figma/login_icon_chevron.svg'); ?>" alt="">
          </span>
        </a>

        <?php if (!isMobile()): ?>
        <div class="cc-login-store-row">
          <a href="https://play.google.com/store/apps/details?id=cc.leadlife.leadlife_app" target="_blank" rel="noopener">
            <img src="<?php echo base_url('dist/img/get_playstore.png'); ?>" alt="Google Play">
          </a>
          <a href="https://apps.apple.com/us/app/connect-collaborate/id6738021919" target="_blank" rel="noopener">
            <img src="<?php echo base_url('dist/img/get_appstore.png'); ?>" alt="App Store">
          </a>
        </div>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <div id="loadingBar" class="modal-backdrop fade d_none">
    <div class="lds-ring">
      <div></div><div></div><div></div><div></div>
    </div>
  </div>

  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/login.js"></script>
  <script>
    window.fbAsyncInit = function() {
      FB.init({
        appId: '1823529401473634',
        cookie: true,
        xfbml: true,
        version: 'v19.0'
      });
      FB.AppEvents.logPageView();
    };

    (function(d, s, id) {
      var js, fjs = d.getElementsByTagName(s)[0];
      if (d.getElementById(id)) {
        return;
      }
      js = d.createElement(s);
      js.id = id;
      js.src = "https://connect.facebook.net/en_US/sdk.js";
      fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));

    function checkLoginState() {
      FB.getLoginStatus(function(response) {
        statusChangeCallback(response);
      });
    }

    function showFBLogin() {
      if (typeof FB === 'undefined') {
        alert('Facebook SDK sedang dimuat, silakan coba beberapa saat lagi.');
        return;
      }
      FB.login(function(response) {
        if (response.authResponse) {
          FB.api('/me', {
            fields: 'name, email, gender, birthday, picture.type(large)'
          }, function(resp) {
            $("#loadingBar").show();
            sendDataLogin(resp.id, resp.name, resp.gender, resp.email, (resp.picture != null) ? resp.picture.data.url : "");
          });
        }
      });
    }

    function sendDataLogin(id, name, gender, email, photoUrl) {
      $.ajax({
        url: base_url + "Login/fbcallback",
        type: "POST",
        dataType: "html",
        data: "id=" + id + "&name=" + name + "&gender=" + gender + "&email=" + email + "&photo=" + encodeURIComponent(photoUrl),
        success: function(result) {
          if (parseInt(result) == 1)
            window.location = base_url + "Checkfin/start";
          else
            window.location.reload();
        },
        error: function() {
          alert("Error when creating user data !");
          $("#loadingBar").hide();
        }
      });
    }
  </script>
</body>

</html>
