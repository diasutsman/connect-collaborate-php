<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Log in</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include "includes/cc_figma_head.php"; ?>

  <style>
    .form-control {
      border-radius: 10px;
      /* Adjust the value as needed */
    }

    .picturebg {
      height: 1024px;
      width: 735px;
    }

    .connect {
      width: 310px;
      position: absolute;
      top: calc(50% - 170px);
      left: 58px;
      font-family: Montserrat;
      font-size: 70px;
      font-weight: 700;
      line-height: 85.33px;
      color: #fff
    }

    .connectdesc {
      width: 599px;
      position: absolute;
      top: calc(50% + 25px);
      left: 58px;
      font-family: Montserrat;
      font-size: 15px;
      font-weight: 700;
      line-height: 18.29px;
      color: #fff;
    }

    .connectlogo {
      position: absolute;
      left: 55px;
      top: 64px
    }

    .loginsize{
      position: relative; 
      width:443px; 
      margin-top: calc(50% - 331px);
    }

    .logindesc{
      width: 315px;
      margin-top: 50px;
      font-family: Montserrat;
      font-size: 11pt;
      font-weight: 600;
      line-height: 24px;
      text-align: center;
      color: #CECECE;
    }

    .logindesc2{
      width: 443px;
      height: 122px;
      margin-top: 32px;
      border-top: 1px solid #CECECE; 
      position: absolute
    }

    .mobile {
      display: none;
    }

    .desktop {
      display: block;
    }

    .modal-backdrop {
      opacity: 0.86 !important;
    }

    .lds-ring {
      /* change color here */
      color: #C40000;
      position: absolute;
      left:calc(50% - 32px);
      top:calc(50% - 32px);
    }
    .lds-ring,
    .lds-ring div {
      box-sizing: border-box;
    }
    .lds-ring {
      display: inline-block;
      position: relative;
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
    .lds-ring div:nth-child(1) {
      animation-delay: -0.45s;
    }
    .lds-ring div:nth-child(2) {
      animation-delay: -0.3s;
    }
    .lds-ring div:nth-child(3) {
      animation-delay: -0.15s;
    }
    @keyframes lds-ring {
      0% {
        transform: rotate(0deg);
      }
      100% {
        transform: rotate(360deg);
      }
    }

    @media (max-width: 1185px) {
      .loginpart {
        margin-top: 180px;
        margin-left: 510px;
      }

      .picturebg {
        height: 820px;
        width: 560px;
      }

      .sidepicture {
        width: 560px;
      }

      .col-md-5 {
        text-align: center;
      }

      .connect {
        width: 200px;
        position: absolute;
        top: calc(60% - 170px);
        left: calc(50% - 110px);
        font-family: Montserrat;
        font-size: 40px;
        font-weight: 700;
        line-height: 50px;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
      }

      .connectdesc {
        width: 250px;
        height: 100px;
        /* Assuming a height for vertical centering */
        position: absolute;
        top: 50%;
        left: 48%;
        transform: translate(-50%, 40%);
        /* Center horizontally and vertically */
        font-family: Montserrat;
        font-size: 15px;
        font-weight: 700;
        line-height: 18.29px;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        /* Center text within the element */
      }

      .connectlogo {
        position: absolute;
        left: calc(50% - 61px);
        top: 65px;
      }

      .loginsize{
      position: relative; 
      width:370px; 
      margin-top: calc(50% - 331px);
    }

    @media (max-width: 1152px) {
      .loginpart {
        margin-top: 515px;
        margin-left: 510px;
      }

      .picturebg {
        height: 1367px;
        width: 560px;
      }

      .sidepicture {
        width: 100%;
      }

      .col-md-5 {
        text-align: center;
      }

      .connect {
        width: 200px;
        position: absolute;
        top: calc(60% - 170px);
        left: 80px;
        font-family: Montserrat;
        font-size: 40px;
        font-weight: 700;
        line-height: 50px;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
      }

      .connectdesc {
        width: 250px;
        height: 100px;
        /* Assuming a height for vertical centering */
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, 40%);
        /* Center horizontally and vertically */
        font-family: Montserrat;
        font-size: 15px;
        font-weight: 700;
        line-height: 18.29px;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        /* Center text within the element */
      }

      .connectlogo {
        position: absolute;
        left: 125px;
        top: 65px;
      }

      .loginsize{
      position: relative; 
      width:370px; 
      margin-top: calc(50% - 331px);
    }

    .logindesc{
      width: 315px;
      margin-top: 10px;
      font-family: Montserrat;
      font-size: 11pt;
      font-weight: 600;
      line-height: 24px;
      text-align: center;
      color: #CECECE;
    }

    .logindesc2{
      width: 360px;
      height: 122px;
      margin-top: 10px;
      border-top: 1px solid #CECECE; 
      position: absolute
    }

    .connect {
      left: calc(50% - 110px);
    }

    .connectlogo {
      left: calc(50% - 61px);
    }

    .connectdesc {
      left: 48%;
    }

    }

    @media (max-width: 1024px) {
      .loginpart {
        margin-top: 515px;
        margin-left: 420px;
      }

      .picturebg {
        height: 1320px;
        width: 440px;
      }

      .sidepicture {
        width: 440px;
      }

      .col-md-5 {
        text-align: left;
      }

      .connect {
        width: 200px;
        position: absolute;
        top: calc(60% - 170px);
        left: 80px;
        font-family: Montserrat;
        font-size: 40px;
        font-weight: 700;
        line-height: 50px;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
      }

      .connectdesc {
        width: 250px;
        height: 100px;
        /* Assuming a height for vertical centering */
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, 40%);
        /* Center horizontally and vertically */
        font-family: Montserrat;
        font-size: 15px;
        font-weight: 700;
        line-height: 18.29px;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        /* Center text within the element */
      }

      .connectlogo {
        position: absolute;
        left: 125px;
        top: 65px;
      }

      .loginsize{
      position: relative; 
      width:370px; 
      margin-top: calc(50% - 331px);
    }

    .logindesc{
      width: 315px;
      margin-top: 10px;
      font-family: Montserrat;
      font-size: 11pt;
      font-weight: 600;
      line-height: 24px;
      text-align: center;
      color: #CECECE;
    }

    .logindesc2{
      width: 360px;
      height: 122px;
      margin-top: 10px;
      border-top: 1px solid #CECECE; 
      position: absolute
    }

    .connect {
      left: calc(50% - 110px);
    }

    .connectlogo {
      left: calc(50% - 61px);
    }

    .connectdesc {
      left: 48%;
    }

    }

    @media (max-width: 768px) {
      html, body.loaded {
        background: #F4F4F4 !important;
        font-family: 'Montserrat', sans-serif;
        margin: 0;
        padding: 0;
        overflow-x: hidden;
      }
      .cc-login-row {
        margin: 0 !important;
        min-height: 100vh;
        background: #F4F4F4;
        display: flex;
        flex-direction: column;
        align-items: center;
      }
      .cc-login-row > .col-md-5 {
        width: 100% !important;
        max-width: 100%;
        padding: 0 !important;
        margin: 0 !important;
        float: none !important;
      }
      .cc-login-row > .col-md-7 {
        width: 100% !important;
        max-width: 540px;
        padding: 0 !important;
        margin: 0 !important;
        float: none !important;
      }
      .sidepicture {
        position: relative !important;
        width: 100% !important;
        height: 228px;
        background: #9E0205 url('<?php echo base_url("dist/img/figma/hero_red_wave.png"); ?>') center / cover no-repeat;
        border-bottom-left-radius: 50% 30px;
        border-bottom-right-radius: 50% 30px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 28px 24px 44px;
        box-sizing: border-box;
      }
      .sidepicture .picturebg {
        display: none !important;
      }
      .sidepicture .connectlogo {
        position: static !important;
        width: 56px !important;
        height: auto;
        margin-bottom: 10px;
      }
      .sidepicture .connect {
        position: static !important;
        width: auto !important;
        font-family: 'Montserrat', sans-serif !important;
        font-size: 23px !important;
        font-weight: 800 !important;
        font-style: italic;
        line-height: 1.2 !important;
        color: #FFFFFF !important;
        margin-bottom: 6px;
      }
      .sidepicture .connectdesc {
        position: static !important;
        transform: none !important;
        width: auto !important;
        max-width: 280px;
        height: auto !important;
        font-family: 'Montserrat', sans-serif !important;
        font-size: 11px !important;
        font-weight: 500 !important;
        line-height: 1.45 !important;
        color: rgba(255, 255, 255, 0.92) !important;
      }
      .loginpart {
        margin: -34px 0 28px !important;
        padding: 0 16px !important;
        z-index: 2;
      }
      .loginsize {
        width: 100% !important;
        margin: 0 !important;
        background: #FFFFFF;
        border-radius: 18px;
        box-shadow: var(--cc-shadow-card, -1px 2px 8.9px -1px rgba(0, 0, 0, 0.25));
        padding: 24px 20px 26px;
        box-sizing: border-box;
        text-align: center;
      }
      .cc-login-welcome,
      .cc-login-welcome b {
        font-family: 'Montserrat', sans-serif !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #666666 !important;
        margin: 0 0 6px !important;
      }
      .cc-login-brand {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-bottom: 8px;
      }
      .cc-login-brand img {
        height: 36px !important;
        width: auto;
      }
      .cc-login-brand span {
        font-family: 'Montserrat', sans-serif !important;
        font-size: 17px !important;
        font-weight: 800 !important;
        letter-spacing: 0.2px;
        color: #000000 !important;
      }
      .cc-login-sub {
        width: auto !important;
        margin: 4px auto 20px !important;
        font-family: 'Montserrat', sans-serif !important;
        font-size: 11px !important;
        font-weight: 500 !important;
        line-height: 1.45 !important;
        color: #6E6E6E !important;
      }
      .cc-login-err {
        background: #FFECEC;
        border: 1px solid #FF9E9E;
        color: #BD0306;
        border-radius: 10px;
        padding: 9px 12px;
        font-size: 12px;
        font-weight: 600;
        margin: 0 0 14px;
      }
      .loginbox .form-group {
        margin-bottom: 12px;
      }
      .loginbox .form-control {
        height: 44px !important;
        border-radius: 21px !important;
        padding: 0 18px !important;
        border: 1.5px solid #D9D9D9 !important;
        background: #FFFFFF !important;
        color: #000000 !important;
        font-family: 'Montserrat', sans-serif !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        box-shadow: none !important;
      }
      .loginbox .form-control:focus {
        border-color: #BD0306 !important;
        outline: none;
      }
      .cc-login-actions {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 18px !important;
      }
      .cc-login-actions > .col-xs-4,
      .cc-login-actions > .col-xs-8 {
        width: 100% !important;
        padding: 0 !important;
        float: none !important;
      }
      .loginbox .btn-start {
        width: 100% !important;
        height: 44px !important;
        border: none !important;
        border-radius: 29px !important;
        background: var(--cc-grad-cta, linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%)) !important;
        color: #FFFFFF !important;
        font-family: 'Montserrat', sans-serif !important;
        font-size: 15px !important;
        font-weight: 700 !important;
        cursor: pointer;
      }
      .cc-login-forgot {
        float: none !important;
        display: inline-block;
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 600;
        color: #BD0306 !important;
        text-decoration: none;
      }
      .cc-login-mobile-badge {
        display: inline-block;
        margin-bottom: 10px;
        padding: 3px 10px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #FFFFFF;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.4px;
      }
    }
    @media (min-width: 769px) {
      .cc-login-mobile-badge { display: none; }
      .cc-login-err { color: #C40000; font-size: 16px; font-weight: 700; margin: 10px 0; }
    }
  </style>
</head>

<body class="loaded">

  <div class="row cc-login-row">
    <div class="col-md-5">
      <div style="position:absolute" class="sidepicture">
        <img class="picturebg" src="<?php echo base_url() ?>dist/img/bg-hand2.png" />
        <img src="<?php echo base_url() ?>dist/img/logo_white.png?t=<?php echo time() ?>" width="96px" class="connectlogo" />
        <span class="cc-login-mobile-badge">ADVISOR PORTAL</span>
        <div class="connect">
          Connect Collaborate
        </div>
        <div class="connectdesc">
          Leading life through planning your financial life.
        </div>
      </div>
    </div>
    <div class="col-md-7 loginpart">
      <div style="position:relative">
        <center>
          <form action="<?php echo base_url() ?>Login/confirm" class="loginsize" method="post" id="login_form">
            <h4 class="cc-login-welcome"><b style="font-family: Montserrat;font-size: 20px;font-weight: 600;line-height: 24.38px;">Welcome to</b></h4>
            <div class="cc-login-brand" style="margin-top:12px;">
              <img height="56px" src="<?php echo base_url() ?>dist/img/logo_red.png?t=<?php echo time() ?>" />
              <span style="font-family: Montserrat Subrayada;font-size: 25px;font-weight: 700;vertical-align: middle">CONNECT COLLABORATE</span>
            </div>
            <div class="cc-login-sub" style="width: 315px;margin-top: 34px;font-family: Montserrat;font-size: 11pt;font-weight: 600;line-height: 24px;text-align: center;color: #CECECE;">Log in to get in the moment updates on the things that interest you</div>
            <?php if (isset($err)) { ?>
              <div class="cc-login-err"><?php echo $err; ?></div>
            <?php } ?>
            <div class="loginbox">
              <div class="form-group has-feedback">
                <input type="text" class="form-control" name="username" id="username" style="border-radius: 15px;padding:20px;border-color: #000" placeholder="Username">
              </div>
              <div class="form-group has-feedback">
                <input type="password" class="form-control" name="password" id="password" style="border-radius: 15px;padding:20px;border-color: #000" placeholder="Password">
              </div>
              <div class="row cc-login-actions" style="margin-top: 32px">
                <div class="col-xs-4">
                  <button type="submit" class="btn-start">Login</button>
                </div>
                <div class="col-xs-8">
                  <a href="<?php echo base_url() ?>Login/Forgot" class="pull-right cc-login-forgot">Forgot Password ?</a>
                </div>
              </div>
            </div>
          </form>
        </center>
      </div>
    </div>
  </div>
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/login.js"></script>
</body>

</html>