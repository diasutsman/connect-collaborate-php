<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Town Hall Leaderboard</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include "includes/cc_figma_head.php"; ?>
  <style>
    @media (min-width: 769px) {
      .cc-lb-mobile-shell { display: block !important; }
      .cc-legacy-desktop-hidden { display: none !important; }
    }
    @media (max-width: 768px) {
      body { background: #FFFFFF !important; }
      .cc-legacy-desktop-hidden, .main-header, .main-sidebar, .main-footer .icon-grid2, .floating-wrapper { display: none !important; }
      .wrapper.cc-figma-desktop-wrapper,
      .wrapper.cc-figma-desktop-wrapper > .content-wrapper {
        margin: 0 !important;
        padding: 0 !important;
        min-height: 0 !important;
        background: transparent !important;
        overflow: visible !important;
      }
      .main-footer {
        display: block !important;
        background: transparent !important;
        border: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        height: 0 !important;
        min-height: 0 !important;
        overflow: visible !important;
      }
      .cc-lb-mobile-shell { display: block !important; }
    }

    /* Legacy Desktop AdminLTE Leaderboard CSS (exact prod_branch parity >=769px) */
    .nav-container {
      text-align: center;
      margin: 20px;
    }
    .nav-tabs.navs-head {
      display: inline-block;
      border-bottom: none;
    }
    .nav-tabs.navs-head>li>a {
      display: inline-flex;
      align-items: center;
      padding: 12px 24px;
      font-size: 20px;
      color: white;
      background-color: #BEBEBE;
      border-radius: 15px;
      text-decoration: none;
      outline: none;
      height: 110px;
      width: 230px;
      padding-left: 5px;
      transition: all 360ms;
      -moz-transition: all 360ms;
      -webkit-transition: all 360ms;
      -ms-transition: all 360ms;
      -o-transition: all 360ms;
    }
    .nav-tabs.navs-head>li>a:hover {
      background-color: #C40000;
      color: white;
    }
    .nav-tabs.navs-head>li.active>a,
    .nav-tabs.navs-head>li.active>a:hover,
    .nav-tabs.navs-head>li.active>a:focus {
      background-color: #C40000;
      color: white;
      outline: none;
      height: 110px;
      width: 230px;
    }
    .nav-tabs.navs-head>li>img {
      margin-right: 10px;
    }
    .tab-content {
      padding: 20px;
      border-radius: 15px;
      border-top: none;
    }
    .containers {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
      width: 100%;
      margin-bottom: 20px;
    }
    .content-box {
      background-color: white;
      padding: 10px;
      border-radius: 10px;
      border: 1px solid #ddd;
      box-sizing: border-box;
      width: 100%;
      margin-bottom: 20px;
    }
    .next-button {
      background-color: red;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      grid-column: span 2;
      justify-self: end;
      margin-top: 20px;
    }
    .next-button:hover {
      background-color: darkred;
    }
    .card-winner {
      width: 371px;
      height: 226px;
      padding: 30px 20px;
      position: relative;
      text-align: center;
      margin: 20px 40px 40px 0px;
      border-radius: 15px;
      border: 1px solid #C40000;
      max-width: 100%;
    }
    .card-winner .col-md-4 {
      width: 33.33%;
      float: left;
    }
    .card-top {
      width: 280px;
      height: 226px;
      padding: 30px 20px;
      position: relative;
      text-align: center;
      margin: 20px 40px 40px 0px;
      border-radius: 15px;
      border: 1px solid #A6A6A6;
      max-width: 100%;
    }
    .card-top .col-md-4 {
      width: 33.33%;
      float: left;
    }
    .card-leader {
      width: 280px;
      height: 226px;
      padding: 30px 20px;
      position: relative;
      text-align: center;
      margin: 20px 0px 40px 0px;
      border-radius: 15px;
      border: 1px solid #A6A6A6;
      max-width: 100%;
    }
    .card-leader .col-md-4 {
      width: 33.33%;
      float: left;
    }
    .radio-container {
      display: inline-block;
      margin-right: 20px;
      margin-left: 50px;
    }
  </style>
</head>
<body class="bd-productivity hold-transition sidebar-mini bd-gray">
  <div class="wrapper cc-figma-desktop-wrapper cc-lb-desktop-shell">
    <?php require("includes/header.php"); ?>
    <?php require("includes/navigation.php"); ?>
    <div class="content-wrapper">
      <div class="cc-legacy-desktop-hidden">
      <section class="content-header">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">Leaderboard</h1>
      </section>
      <section class="content">
        <div class="row">
          <div class="col-xs-12">
            <div class="box-body">
              <?php include "includes/tab_leaderboard_partner.php"; ?>
            </div>
          </div>
        </div>
      </section>
      </div>

      <!-- Unified Figma Town Hall (7A / 7B / 7C — Mobile 1:1 & Desktop Responsive) -->
      <div class="cc-lb-mobile-shell">
        <?php include APPPATH . "views/includes/cc_townhall_body.php"; ?>
      </div>
    </div>
  </div>
  <?php $cc_has_custom_figma_nav = true; ?>
  <?php include "includes/footer.php"; ?>
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/leaderboard.js"></script>
</body>
</html>
