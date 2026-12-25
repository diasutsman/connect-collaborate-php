<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Log in</title>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    .form-control {
      border-radius: 10px;
      /* Adjust the value as needed */
    }
  </style>
</head>
<body class="loaded">
  
  <div class="row">
    <div class="col-md-5">
      <div style="position:absolute">
        <!-- <img src="<?php echo base_url() ?>dist/img/Tangan.png" /> -->
        <img style="height: 1024px;width: 735px;" src="<?php echo base_url() ?>dist/img/bg-hand2.png" />
        <img src="<?php echo base_url() ?>dist/img/logo_white.png" width="96px" style="position: absolute;left:55px;top:64px" />
        <div style="width: 310px;position:absolute;top: calc(50% - 170px);left: 58px;font-family: Montserrat;font-size: 70px;font-weight: 700;line-height: 85.33px;color:#fff">
          Connect Collaborate
        </div>
        <div style="width: 599px;position:absolute;top: calc(50% + 25px);left: 58px;font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;color:#fff;">
          Lorem Ipsum is simply dummy text of the printing and typesetting industry.
Lorem Ipsum has been the industry's standard dummy text ever since 
the 1500s,
        </div>
      </div>
    </div>
    <div class="col-md-7">
      <div style="position:relative">
        <center>
        <form action="<?php echo base_url() ?>Login/confirm" style="position: relative; width:443px; margin-top: calc(50% - 331px);" method="post" id="login_form">
          <center><h4><b style="font-family: Montserrat;font-size: 20px;font-weight: 600;line-height: 24.38px;">Welcome to</b></h4></center>
          <br/>  
          <center><img height="56px" src="<?php echo base_url() ?>dist/img/logo_red.png" /> &nbsp;<span style="font-family: Montserrat Subrayada;font-size: 25px;font-weight: 700;vertical-align: middle">CONNECT COLLABORATE</span></center>   
          <center>
            <div style="width: 315px;margin-top: 50px;font-family: Montserrat;font-size: 11pt;font-weight: 600;line-height: 24px;text-align: center;color: #CECECE;">Log in to get in the moment updates on the things that interest you</div>
          </center>     
          <!-- <div class="row" style="text-align: center;">
            <a href="<?php echo base_url() ?>Login/guest">
            <button type="button" class="btn btn-primary" style="padding:10px 27px;margin-top: 24px;border-radius: 12px;font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;background: #C40000"><b>CONTINUE AS GUEST</b></button></a>
          </div> -->
          <div style="width: 443px;height: 122px;margin-top: 32px;border-top: 1px solid #CECECE; position: absolute">
            <center>
              <!-- <span style="top: -10px;position:relative;font-family: Montserrat;font-size: 15px;background:#fff;font-weight: 600;line-height: 18.29px;color: #CECECE;">&nbsp; OR &nbsp;</span> -->
              <div style="margin-top: 27px;margin-bottom:16px;font-family: Montserrat;font-size: 11pt;font-weight: 600;line-height: 20px;">Continue with Social Media</div>
              <a href="javascript:void(0)" onclick="showFBLogin();" style="margin-right: 42px">
                <img height="40px" class="icon" src="<?php echo base_url() ?>dist/img/logos_facebook.png" />
              </a>
              <a href="<?php echo base_url() ?>login/glogin"><img height="36px" class="icon" src="<?php echo base_url() ?>dist/img/logos_google-gmail.png" /></a>
              <!-- <fb:login-button 
                scope="public_profile,email"
                onlogin="checkLoginState();">
              </fb:login-button> -->
            </center>
          </div>
        </form>
      </center>
      </div>
    </div>
  </div>
  <?php include "includes/footer.php"; ?>
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/login.js"></script>
</body>
</html>