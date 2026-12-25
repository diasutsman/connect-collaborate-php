<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Forgot Password</title>
  <?php include "includes/include_js_css.php"; ?>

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
      .loginpart {
        margin-top: 715px;
        margin-left: 0px;
      }

      .picturebg {
        height: 550px;
        width: 100%;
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
      /*width:370px; */
      width: 95%;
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
  </style>
</head>
<body class="loaded">
  
  <div class="row">
    <div class="col-md-5">
      <div style="position:absolute" class="sidepicture">
        <!-- <img src="<?php echo base_url() ?>dist/img/Tangan.png" /> -->
        <img class="picturebg" src="<?php echo base_url() ?>dist/img/bg-hand2.png" />
        <img src="<?php echo base_url() ?>dist/img/logo_white.png" width="96px" class="connectlogo" />
        <div class="connect">
          Connect Collaborate
        </div>
        <div class="connectdesc">
          Leading life through planning your financial life.
        </div>
      </div>
    </div>

    <div class="col-md-7 loginpart">
      <div>
        <center>
          <form action="<?php echo base_url() ?>Login/confirm_forgot" class="loginsize" method="post" id="login_form">
            <center><h4><b style="font-family: Montserrat;font-size: 20px;font-weight: 600;line-height: 24.38px;">Welcome to</b></h4></center>
            <br/>  
            <center>
              <div style="display:inline-flex;align-items:center;justify-content:center;gap:10px;">
                <img height="42px" src="<?php echo base_url() ?>dist/img/logo_red.png" alt="Connect" />
                <span style="font-family: Montserrat, sans-serif;font-size: 20px;font-weight: 900;letter-spacing: 0.4px;color:#111111;">CONNECT COLLABORATE</span>
              </div>
            </center>
            <center>
              <div style="width: 100%;max-width: 360px;margin-top: 20px;font-family: Montserrat, sans-serif;font-size: 13px;font-weight: 500;line-height: 1.55;text-align: center;color: #6B7280;">Masukkan username dan captcha untuk mengatur ulang kata sandi akun Anda.</div>
            </center>     
            <!-- <div class="row" style="text-align: center;">
              <a href="<?php echo base_url() ?>Login/guest">
              <button type="button" class="btn btn-primary" style="padding:10px 27px;margin-top: 24px;border-radius: 12px;font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;background: #C40000"><b>CONTINUE AS GUEST</b></button></a>
            </div> -->
            <!-- <form action="<?php echo base_url() ?>Login/send_forgot" method="post" > -->
              <?php
                  if (isset($err)) {
              ?>
                  <h3 style="color:red"><?php echo $err ?></h3>
              <?php
                  }
              ?>
              <div style="max-width: 448px;margin-top: 30px">
                <div class="form-group has-feedback">
                  <input type="text" class="form-control" name="username" id="username" style="border-radius: 15px;padding:20px;border-color: #000" placeholder="Username">
                </div>
                <p><?php echo $captcha ?></p>
                <div class="form-group has-feedback">
                  <input type="text" class="form-control" name="captcha" id="captcha" style="border-radius: 15px;padding:20px;border-color: #000"  placeholder="Captcha">
                </div>
                <div class="row" style="margin-top: 32px">
                  <!-- /.col -->
                  <div class="col-xs-3">
                    <button type="submit" class="btn-start">Send</button>
                  </div>
                  <div class="col-xs-9">
                    <a href="<?php echo base_url() ?>Login/<?php echo ($ref == 1) ? 'mobile' : 'advisor' ?>" class="pull-right">Have account ? Login..</a>
                  </div>
                  <!-- /.col -->
                </div>
              </div>
            <!-- </form> -->

          </form>
        </center>
      </div>
    </div>
  </div>
  <?php //vinclude "includes/footer.php"; ?>
  <!-- <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/login.js"></script> -->
</body>
</html>