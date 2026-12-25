<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Log in</title>
  <link rel="stylesheet" href="<?php echo base_url() ?>dist/css/splash.css">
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

  <!-- <div id="main-content"> -->
    <div class="row">
      <div class="col-md-5">
        <div style="position:absolute" class="sidepicture">
          <!-- <img src="<?php echo base_url() ?>dist/img/Tangan.png" /> -->
          <img class="picturebg" src="<?php echo base_url() ?>dist/img/bg-hand2.png" />
          <img src="<?php echo base_url() ?>dist/img/logo_white.png?t=<?php echo time() ?>" width="96px" class="connectlogo" />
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
            <form action="<?php echo base_url() ?>Login/confirm" class="loginsize" method="post" id="login_form">
              <center>
                <h4><b style="font-family: Montserrat;font-size: 20px;font-weight: 600;line-height: 24.38px;">Welcome to</b></h4>
              </center>
              <br />
              <center><img height="56px" src="<?php echo base_url() ?>dist/img/logo_red.png?t=<?php echo time() ?>" /> &nbsp;<span style="font-family: Montserrat Subrayada;font-size: 25px;font-weight: 700;vertical-align: middle">CONNECT COLLABORATE</span></center>
              <center>
                <div class="logindesc">Log in to get in the moment updates on the things that interest you</div>
              </center>
              <div class="row" id="optionBox" style="text-align: center;margin-top: 40px">
                <a href="javascript:void(0)" id="btClient"><button type="button" class="btn btn-default btbig-box"><img src="<?php echo base_url()?>dist/img/icon_choose1.png" height="55px" /><br/><br/><b>Saya ingin tahu</b><br/>pilih ekonomi saya</button></a>
                <a href="javascript:void(0)" id="btAdvisor"><button type="button" class="btn btn-default btbig-box"><img src="<?php echo base_url()?>dist/img/icon_choose2.png" height="55px" /><br/><br/><b>Saya telah</b><br/>terdaftar</button></a>
              </div>

              <div id="loginclient" class="logindesc2 d_none">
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
                <br/>
                <div class="row" style="text-align: center;margin-top:10px; border-top: 1px solid #CECECE">
                    <button type="button" class="btn btn-primary btBack" style="padding:10px 27px;margin-top: 24px;border-radius: 12px;font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;background: #C40000"><b>BACK TO OPTIONS</b></button>
                </div>
              </div>

              <div id="loginadvisor" style="margin-top: 12px" class="d_none">
                <!-- <form action="<?php echo base_url() ?>Login/confirm" method="post"> -->
                  <h3 style="color:red" class="d_none" id="errorText"></h3>
                  <div class="loginbox">
                    <div class="form-group has-feedback">
                      <input type="text" class="form-control" name="username" id="username" style="border-radius: 15px;padding:20px;border-color: #000" placeholder="Username">
                    </div>
                    <div class="form-group has-feedback">
                      <input type="password" class="form-control" name="password" id="password" style="border-radius: 15px;padding:20px;border-color: #000" placeholder="Password">
                    </div>
                    <div class="row" style="margin-top: 32px">
                      <!-- /.col -->
                      <div class="col-xs-3">
                        <button type="button" id="btLogin" style="padding: 8px 20px" class="btn-start">Login</button>
                      </div>
                      <div class="col-xs-3">
                        <button type="button" style="padding: 8px 20px" class="btn-start btBack"><b>BACK</b></button>
                      </div>
                      <div class="col-xs-6">
                        <a href="<?php echo base_url() ?>Login/Forgot?ref=1" class="pull-right">Forgot Password ?</a>
                      </div>
                      <!-- /.col -->
                    </div>
                  </div>
                <!-- </form> -->
              </div>
            </form>
          </center>
        </div>
      </div>
    </div>
  <!-- </div> -->
  <div id="loadingBar" class="modal-backdrop fade d_none">
    <div class="lds-ring"><div></div><div></div><div></div><div></div></div>
  </div>

  <!-- Splash Screen -->
  <!-- <div id="splash">
      <div class="splash-content">
          <img src="<?php echo base_url() ?>dist/img/logo_white.png" alt="Connect Collaborate" class="splash-image">
          <h2><b>Connect Collaborate</b></h2>
      </div>
  </div> -->
  <!-- <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/login.js"></script> -->
</body>
<script>
  function loginAsGuest() {
    // Replace 'guest_username' and 'guest_password' with actual guest credentials
    var username = 'guest_name';
    var password = 'guest_password';

    // Insert username and password into the login form fields
    document.getElementById('username').value = username;
    document.getElementById('password').value = password;

    // Submit the form
    document.getElementById('login_form').submit();
  }
</script>
<!-- <script type="text/javascript">
  window.addEventListener('load', function() {
      // Timeout to simulate a loading delay
      setTimeout(function() {
          // Hide the splash screen
          document.getElementById('splash').style.display = 'none';

          // Show the main content
          document.getElementById('main-content').classList.remove('hidden');
      }, 3000); // Change the delay as needed (3000ms = 3 seconds)
  });

</script> -->
</html>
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
    FB.login(function(response) {
      if (response.authResponse) {
        console.log('Welcome!  Fetching your information.... ');
        FB.api('/me', {
          fields: 'name, email, gender, birthday, picture.type(large)'
        }, function(response) {
          console.log(response);
          $("#loadingBar").show();
          sendDataLogin(response.id, response.name, response.gender, response.email, (response.picture != null) ? response.picture.data.url : "");
          // alert("Good to see you, " + response.name + ", gender " + response.gender + ". i see your email address is " + response.email);
          console.log(response);
          // document.getElementById("profile").innerHTML = 
        });
      } else {
        console.log('User cancelled login or did not fully authorize.');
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
        console.log(result);
        if (parseInt(result) == 1)
          window.location = base_url + "Checkfin/start";
        else if (parseInt(result) == 1)
          window.location = base_url + "Polis/revsendiri";
        else
          window.location.reload();
        
      },
      error: function(result) {
        console.log(result);
        alert("Error when creating user data !");
        $("#loadingBar").hide();
      }
    })
  }

  $(document).ready(function(e) {
    $("#btClient").click(function(e) {
      $("#loginclient").show();
      $("#loginadvisor").hide();
      $("#optionBox").hide();
    });

    $("#btAdvisor").click(function(e) {
      $("#loginclient").hide();
      $("#loginadvisor").show();
      $("#optionBox").hide();
    });

    $(".btBack").click(function(e) {
      $("#loginclient").hide();
      $("#loginadvisor").hide();
      $("#optionBox").show();
    });

    $("#btLogin").click(function(e) {
      var username = $("#username").val();
      var password = $("#password").val();

      $.ajax({
        url: base_url + "Login/ajax_confirm",
        type: "POST",
        dataType: "html",
        data: "username=" + username + "&password=" + password,
        success: function(result) {
          console.log(result);
          if (result == "0") {
            window.location = base_url + "Home";
          } else {
            $("#errorText").html(result);
            $("#errorText").show();
          }
        },
        error: function(result) {
          console.log(result);
          alert("Error when confirming your account ")
        }
      })
    });
  })
</script>