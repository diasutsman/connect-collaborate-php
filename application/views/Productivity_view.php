<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Productivity Support</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include "includes/cc_figma_head.php"; ?>
  <style>
    @media (min-width: 769px) {
      body:not(.cc-p100-mobile-active) .cc-prod-mobile-p100,
      .cc-prod-mobile-switcher { display: none !important; }
      body.cc-p100-mobile-active .cc-prod-legacy-body { display: none !important; }
      body.cc-p100-mobile-active .cc-prod-mobile-p100 { display: block !important; }
    }
    @media (max-width: 768px) {
      body.cc-p100-mobile-active { background: #F4F4F4 !important; }
      body.cc-p100-mobile-active .cc-prod-legacy-body,
      body.cc-p100-mobile-active .main-header,
      body.cc-p100-mobile-active .main-sidebar,
      body.cc-p100-mobile-active .floating-wrapper,
      body.cc-p100-mobile-active .main-footer .icon-grid2 { display: none !important; }
      body.cc-p100-mobile-active .wrapper.cc-figma-desktop-wrapper,
      body.cc-p100-mobile-active .wrapper.cc-figma-desktop-wrapper > .content-wrapper {
        margin: 0 !important;
        padding: 0 !important;
        min-height: 0 !important;
        background: transparent !important;
        overflow: visible !important;
      }
      body.cc-p100-mobile-active .main-footer {
        display: block !important;
        background: transparent !important;
        border: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        height: 0 !important;
        min-height: 0 !important;
        overflow: visible !important;
      }
      body.cc-p100-mobile-active .cc-prod-mobile-p100 { display: block !important; }
      .cc-prod-mobile-switcher {
        display: flex;
        align-items: center;
        gap: 6px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        padding: 10px 12px;
        background: #FFFFFF;
        border-bottom: 1px solid #EAEAEA;
        margin: 0 -15px 12px;
        font-family: 'Montserrat', sans-serif;
      }
      .cc-prod-mobile-switcher::-webkit-scrollbar { display: none; }
      .cc-prod-msw-pill {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        height: 30px;
        padding: 0 12px;
        border-radius: 18px;
        font-size: 11.5px;
        font-weight: 700;
        color: #222222;
        background: #F2F2F2;
        text-decoration: none !important;
        white-space: nowrap;
      }
      .cc-prod-msw-pill.active {
        background: var(--cc-grad-pill);
        color: #FFFFFF !important;
      }
    }
  </style>

  <style>
    /* Custom styling for nav tabs */
    .nav-container {
      text-align: center;
      /* Center the tabs within the container */
      margin: 20px;
      /* Add margin around the container */
    }

    .nav-tabs.navs-head {
      display: inline-block;
      /* Display tabs as inline-block */
      border-bottom: none;
      /* Remove the bottom border */
    }

    .nav-tabs.navs-head>li>a {
      display: inline-flex;
      /* Use inline-flex to align icon and text */
      align-items: center;
      /* Center the icon and text vertically */
      padding: 12px 24px;
      /* Increase padding */
      font-size: 20px;
      /* Increase font size */
      color: white;
      /* Text color */
      background-color: #BEBEBE;
      /* Inactive tab background color */
      border-radius: 15px;
      /* Optional: Rounded corners */
      text-decoration: none;
      outline: none;
      /* Remove default focus outline */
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

    /* Styling for the active tab */
    .nav-tabs.navs-head>li.active>a,
    .nav-tabs.navs-head>li.active>a:hover,
    .nav-tabs.navs-head>li.active>a:focus {
      background-color: #C40000;
      /* Active tab background color */
      color: white;
      /* Active tab text color */
      outline: none;
      /* Remove focus outline */
      height: 110px;
      width: 230px;
    }

    /* Styling for the icon */
    .nav-tabs.navs-head>li>img {
      margin-right: 10px;
      /* Add margin to the right of the icon */
    }

    /* Styling the tab content container */
    .tab-content {
      padding: 20px;
      /*border: 1px solid #ddd;*/
      border-radius: 15px;
      /* Round all corners */
      border-top: none;
      /* Remove top border to match tabs */
    }



    /* Container style */
    .containers {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      /* Define two equal columns */
      gap: 20px;
      /* Gap between grid items */
      width: 100%;
      /* Container takes full width */
      margin-bottom: 20px;
      /* Optional spacing below the container */
    }

    /* Content box style */
    .content-box {
      background-color: white;
      padding: 10px;
      border-radius: 10px;
      border: 1px solid #ddd;
      box-sizing: border-box;
      /* Include padding and border in width */
      width: 100%;
      /* Allow the content box to occupy the full column width */
      margin-bottom: 20px;
      /* Optional spacing below the content box */
    }

    /* Next button style */
    .next-button {
      background-color: red;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      grid-column: span 2;
      /* Make the button span both columns */
      justify-self: end;
      /* Align button to the right */
      margin-top: 20px;
      /* Space above the button */
    }

    .next-button:hover {
      background-color: darkred;
    }

    .radio-container {
      display: inline-block;
      margin-right: 20px;
      margin-left: 50px
    }

    .tabsmall {
      width: 18.5%;
      margin-right: 1.5%
    }

    .nav-tabs-custom {
      overflow-x: auto;
    }

    .no1loeaderboard {
      width: 371px;
      height: 226px;
      padding: 30px 20px;
      position: relative;
      text-align: center;
      margin: 20px 40px 40px 0px;
      border-radius: 15px;
      border: 1px solid #C40000;
    }

    .no2loeaderboard {
      width: 280px;
      height: 226px;
      padding: 30px 20px;
      position: relative;
      text-align: center;
      margin: 20px 40px 40px 0px;
      border-radius: 15px;
      border: 1px solid #A6A6A6
    }

    .no3leaderboard {
      width: 280px;
      height: 226px;
      padding: 30px 20px;
      position: relative;
      text-align: center;
      margin: 20px 0px 40px 0px;
      border-radius: 15px;
      border: 1px solid #A6A6A6;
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
      max-width: 100% !important;
    }

    .card-winner .col-md-4 {
      width: 30%;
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

    .card-top2 {
      width: 280px;
      height: 226px;
      padding: 30px 20px;
      position: relative;
      text-align: center;
      margin: 20px 15px 40px 0px;;
      border-radius: 15px;
      border: 1px solid #A6A6A6;
      max-width: 100%;
    }

    .card-top2 .col-md-4 {
      width: 33.33%;
      float: left;
    }

    .card-winner2 {
      width: 371px;
      height: 226px;
      padding: 30px 20px;
      position: relative;
      text-align: center;
      margin: 20px 10px 40px 0px;;
      border-radius: 15px;
      border: 1px solid #C40000;
      max-width: 100% !important;
    }

    .card-winner2 .col-md-4 {
      width: 30%;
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

    .box-body2 {
      padding-left: 40px;
    }


    hr {
      width: 87% !important;
    }

    .hero-unit {
/*      width: 92%;*/
      color: #fff;
      margin-top: 24px;
      border-radius: 12px;
      padding: 1px;
      background-color: #fff;
      background-repeat: no-repeat;
      background-position: center
    }

    @media (max-width: 1367px) {
      .box-body2 {
        padding-left: 10px;
        padding-right: 10px;
      }

      .box-body {
        padding-left: 10px;
/*        padding-right: 80px;*/
      }

      .hero-unit {
        width: 75%;
        color: #fff;
        margin-top: 24px;
        border-radius: 12px;
        padding: 1px;
        background-color: #fff;
        background-repeat: no-repeat;
        background-position: center
      }
    }

    @media (max-width: 1024px) {

      .hero-unit {
        width: 75%;
        color: #fff;
        margin-top: 24px;
        border-radius: 12px;
        padding: 1px;
        background-color: #fff;
        background-repeat: no-repeat;
        background-position: center
      }

      .tabsmall {
        width: 28.5%;
        ;
        margin-right: 1.5%
      }

      .form__input {
        width: 85% !important;
      }

      .nav-tabs.horizontal {
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        /* Optional: smooth scrolling on iOS */
      }

      .nav-tabs.horizontal li {
        flex: 0 0 auto;
      }

      .containers {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        /* Define two equal columns */
        gap: 20px;
        /* Gap between grid items */
        width: 100%;
        /* Container takes full width */
        margin-bottom: 20px;
        /* Optional spacing below the container */
      }

      hr {
        width: auto !important;
      }

      .overflow-auto {
        overflow: auto;
      }

      .overflow-x-auto {
        overflow-x: auto;
      }

      .box-body2 {
        padding-left: 10px;
        padding-right: 10px;
      }

      .box-body {
        padding-left: 10px;
/*        padding-right: 80px;*/
      }

      /*.bingobook {
        width: 700px;
      }*/

      /* .leaderbook{
        width: 6000px;
      } */

      .bingobook {
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding-left: 6px !important;
        padding-right: 6px !important;
      }

      /*input[type="text"],
      input[type="email"],
      input[type="file"] {
        width: 80% !important;
      }*/

      .row_spaj {
        display: none;
      }

      /* Adjust font size */
      b {
        font-size: 12px !important;
      }


      .no1loeaderboard {
        width: 276px;
        height: 294px;
        padding: 30px 20px;
        position: relative;
        text-align: center;
        margin: 20px 40px 40px 0px;
        border-radius: 15px;
        border: 1px solid #C40000;
      }

      .no2loeaderboard {
        width: 276px;
        height: 294px;
        padding: 30px 20px;
        position: relative;
        text-align: center;
        margin: 20px 40px 40px 0px;
        border-radius: 15px;
        border: 1px solid #C40000;
      }

      .no3leaderboard {
        width: 276px;
        height: 294px;
        padding: 30px 20px;
        position: relative;
        text-align: center;
        margin: 20px 40px 40px 0px;
        border-radius: 15px;
        border: 1px solid #C40000;
      }

      .col-xs-12 {
        width: 100% !important;
      }

    }

    @media (max-width: 768px) {
      .tabsmall {
        width: 60.5%;
        ;
        margin-right: 1.5%
      }

      .form__input {
        width: 100% !important;
      }

      .nav-tabs.horizontal {
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        /* Optional: smooth scrolling on iOS */
      }

      .nav-tabs.horizontal li {
        flex: 0 0 auto;
      }

      .containers {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        /* Define two equal columns */
        gap: 20px;
        /* Gap between grid items */
        width: 100%;
        /* Container takes full width */
        margin-bottom: 20px;
        /* Optional spacing below the container */
      }

      hr {
        width: auto !important;
      }

      .overflow-auto {
        overflow: auto;
      }

      .overflow-x-auto {
        overflow-x: auto;
      }

      .box-body2 {
        padding-left: 10px;
      }

      /*.bingobook {
        width: 700px;
      }*/

      /* .leaderbook{
        width: 6000px;
      } */

      .bingobook {
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding-left: 6px !important;
        padding-right: 6px !important;
      }

      /*input[type="text"],
      input[type="email"],
      input[type="file"] {
        width: 80% !important;
      }*/

      .row_spaj {
        display: none;
      }

      /* Adjust font size */
      b {
        font-size: 12px !important;
      }


      .no1loeaderboard {
        width: 276px;
        height: 294px;
        padding: 30px 20px;
        position: relative;
        text-align: center;
        margin: 20px 40px 40px 0px;
        border-radius: 15px;
        border: 1px solid #C40000;
      }

      .no2loeaderboard {
        width: 276px;
        height: 294px;
        padding: 30px 20px;
        position: relative;
        text-align: center;
        margin: 20px 40px 40px 0px;
        border-radius: 15px;
        border: 1px solid #C40000;
      }

      .no3leaderboard {
        width: 276px;
        height: 294px;
        padding: 30px 20px;
        position: relative;
        text-align: center;
        margin: 20px 40px 40px 0px;
        border-radius: 15px;
        border: 1px solid #C40000;
      }



    }

    @media (min-width: 380px) and (max-width: 440px) {
      .col-xs-12 {
        width: 100% !important;
      }
    }

    @media (max-width: 440px) {
      .tabsmall {
        width: 60.5%;
        ;
        margin-right: 1.5%
      }

      .form__input {
        width: 100% !important;
      }

      .nav-tabs.horizontal {
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        /* Optional: smooth scrolling on iOS */
      }

      .nav-tabs.horizontal li {
        flex: 0 0 auto;
      }

      .containers {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        /* Define two equal columns */
        gap: 20px;
        /* Gap between grid items */
        width: 100%;
        /* Container takes full width */
        margin-bottom: 20px;
        /* Optional spacing below the container */
      }

      hr {
        width: auto !important;
      }

      .overflow-auto {
        overflow: auto;
      }

      .overflow-x-auto {
        overflow-x: auto;
      }

      .box-body2 {
        padding-left: 10px;
      }

      /*.bingobook {
        width: 700px;
      }*/

      /* .leaderbook{
        width: 6000px;
      } */

      .bingobook {
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding-left: 0px !important;
        padding-right: 0px !important;
      }

      /*input[type="text"],
      input[type="email"],
      input[type="file"] {
        width: 80% !important;
      }*/

      .row_spaj {
        display: none;
      }

      /* Adjust font size */
      b {
        font-size: 12px !important;
      }


      .no1loeaderboard {
        width: 276px;
        height: 294px;
        padding: 30px 20px;
        position: relative;
        text-align: center;
        margin: 20px 40px 40px 0px;
        border-radius: 15px;
        border: 1px solid #C40000;
      }

      .no2loeaderboard {
        width: 276px;
        height: 294px;
        padding: 30px 20px;
        position: relative;
        text-align: center;
        margin: 20px 40px 40px 0px;
        border-radius: 15px;
        border: 1px solid #C40000;
      }

      .no3leaderboard {
        width: 276px;
        height: 294px;
        padding: 30px 20px;
        position: relative;
        text-align: center;
        margin: 20px 40px 40px 0px;
        border-radius: 15px;
        border: 1px solid #C40000;
      }

      

      .content-box {
        background-color: white;
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #ddd;
        box-sizing: border-box;
        /* Include padding and border in width */
        width: 100%;
        /* Allow the content box to occupy the full column width */
        margin-bottom: 20px;
        /* Optional spacing below the content box */
      }

      .hero-unit {
        width: 100%;
        color: #fff;
        margin-top: 24px;
        border-radius: 12px;
        padding: 1px;
        background-color: #fff;
        background-repeat: no-repeat;
        background-position: center
      }

      .tab-content {
        width: 100%;
      }

      .col-sm-12 {
        width: 100%;
      }

    }


    @media (max-width: 370px) {
      .tab-content {
        width: 120%;
      }
    }

    .nav-arrow {
      top: 100px;
      position: absolute;
      font-size: 26pt;
      left: -3px;
    }

    .nav-arrow2 {
      top: 100px;
      right: 0px;
      position: absolute;
      font-size: 26pt;
    }
  </style>
</head>

<?php $isMobileP100 = (isset($tab) && $tab === 'p10000'); ?>
<body class="bd-productivity hold-transition sidebar-mini bd-gray <?php echo $isMobileP100 ? 'cc-p100-mobile-active' : ''; ?>">
  <div class="wrapper <?php echo $isMobileP100 ? 'cc-figma-desktop-wrapper' : ''; ?> cc-prod-desktop-wrap">

    <!-- Header Navbar: style can be found in header.less -->
    <?php require("includes/header.php") ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php require("includes/navigation.php") ?>
    <div class="content-wrapper">
      <?php if ($isMobileP100): ?>
        <div class="cc-prod-mobile-p100">
          <?php include APPPATH . "views/includes/cc_project100_mobile.php"; ?>
        </div>
      <?php endif; ?>
      <div class="cc-prod-legacy-body">
      <section class="content-header">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          <?php
          if ($hide == 1 && $tab == "bingo")
            echo "Form Bingo";
          else if ($hide == 1 && $tab == "apiu")
            echo "Alteration";
          else if ($hide == 1 && $tab == "leaderboard")
            echo "Leaderboard";
          else if ($hide == 1 && $tab == "p10000")
            echo "Connections";
          else if ($hide == 1 && $tab == "market_research")
            echo "Market Research";
          ?>
        </h1>
      </section>
      <section class="content">
        <nav class="cc-prod-mobile-switcher" aria-label="Productivity Tabs">
          <a href="<?php echo base_url('productivity?tab=p10000'); ?>" class="cc-prod-msw-pill <?php echo ($tab === 'p10000') ? 'active' : ''; ?>">Project 100</a>
          <a href="<?php echo base_url('productivity?tab=bingo'); ?>" class="cc-prod-msw-pill <?php echo ($tab === '' || $tab === null || $tab === 'bingo') ? 'active' : ''; ?>">Form Bingo</a>
          <a href="<?php echo base_url('productivity?tab=apiu'); ?>" class="cc-prod-msw-pill <?php echo ($tab === 'apiu') ? 'active' : ''; ?>">Alteration</a>
          <a href="<?php echo base_url('productivity?tab=leaderboard'); ?>" class="cc-prod-msw-pill <?php echo ($tab === 'leaderboard') ? 'active' : ''; ?>">Leaderboard</a>
          <a href="<?php echo base_url('Productivity/market_research'); ?>" class="cc-prod-msw-pill <?php echo ($tab === 'market_research') ? 'active' : ''; ?>">Market Research</a>
        </nav>
        <?php if ($hide != 1) { ?>
          <div class="hero-unit" style="">
            <div class="nav-container">
              <ul class="nav nav-tabs navs-head horizontal" style="width: 100%">
                <li class="<?php echo ($tab == '' || $tab == "bingo") ? 'active' : '' ?> tabsmall">
                  <a href="#bingo" data-toggle="tab" style="width:100%; font-size: 20px; display: block;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;margin-top: 10px;">
                      <img width="32px" src="<?php echo base_url() ?>dist/img/icon_bingo.png" alt="Form Bingo" />
                      <br />
                      Form Bingo
                    </div>
                  </a>
                </li>
                <li class="<?php echo ($tab == 'apiu') ? 'active' : '' ?> tabsmall">
                  <a href="#apiu" data-toggle="tab" style="width:100%; font-size: 18px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;margin-top: -25px;">
                      <img width="32px" src="<?php echo base_url() ?>dist/img/icon/protect.png" alt="Update API" />
                      <br />
                      Alteration
                    </div>
                  </a>
                </li>
                <li class="<?php echo ($tab == 'leaderboard') ? 'active' : '' ?> tabsmall">
                  <a href="#leaderboard" style="width:100%; font-size: 20px;" data-toggle="tab">
                    <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;margin-top: -25px;">
                      <img width="32px" src="<?php echo base_url() ?>dist/img/icon_leaderboard.png" alt="Leaderboard" />
                      <br>
                      Leaderboard
                    </div>
                  </a>
                </li>
                <li class="<?php echo ($tab == 'p10000') ? 'active' : '' ?> tabsmall">
                  <a href="<?php echo base_url('productivity?tab=p10000'); ?>" style="width:100%; font-size: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;margin-top: -25px;">
                      <img width="32px" src="<?php echo base_url() ?>dist/img/icon_project.png" alt="Project 10,000" />
                      <br />
                      Project 100
                    </div>
                  </a>
                </li>
                <li class="<?php echo ($tab == 'market_research') ? 'active' : '' ?> tabsmall">
                  <a href="<?php echo base_url() ?>Productivity/market_research" style="width:100%;font-size: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;">
                      <img width="32px" src="<?php echo base_url() ?>dist/img/icon_market.png" alt="Market Research" />
                      <br />
                      Market Research
                    </div>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        <?php } ?>
        <!-- End of Banner -->

        <div class="row">
          <div class="col-xs-12">
            <div class="box-body">
              <div class="nav-tabs-custom" style="margin-top: 25px;box-shadow: none">
                <div class="tab-content" style="padding:0;border:none">
                  <div class="tab-pane <?php echo ($tab == '' || $tab == "bingo") ? 'active' : '' ?>" id="bingo">
                    <?php include "includes/tab_bingo.php" ?>
                  </div>
                  <div class="tab-pane <?php echo ($tab == 'apiu') ? 'active' : '' ?>" id="apiu">
                    <?php include "includes/tab_api.php" ?>
                  </div>
                  <div class="tab-pane <?php echo ($tab == 'leaderboard') ? 'active' : '' ?>" id="leaderboard">
                    <?php
                    if ($this->session->userdata("position") == "Partner")
                      include "includes/tab_leaderboard_partner.php";
                    else
                      include "includes/tab_leaderboard.php";
                    ?>
                  </div>
                  <div class="tab-pane <?php echo ($tab == 'p10000') ? 'active' : '' ?>" id="project">
                    <?php include "includes/tab_project.php" ?>
                  </div>
                  <!-- <div class="tab-pane" id="market">
                    <?php // include "includes/tab_marketres.php" 
                    ?>
                  </div> -->
                </div>
              </div>
              <!-- <a href="<?php echo base_url(); ?>User/add_user_view"><input type="button" class="form-control" name="addBttn" id="addBttn" value="Add New"></a> -->
            </div>
          </div>
        </div>
      </section>
      <!-- </form> -->
      </div>
    </div>

    <?php include "includes/viewdet-dialog.php"; ?>
    <?php include "includes/api-dialog.php"; ?>
    <?php include "includes/addnotes_view.php"; ?>
    <?php include "includes/update_status.php"; ?>
    <?php include "includes/reason-dialog.php"; ?>
    <?php include "includes/reject-dialog.php"; ?>
  </div>
  <!-- ./wrapper -->
  <?php if (!empty($isMobileP100)) { $cc_has_custom_figma_nav = true; } ?>
  <?php include "includes/footer.php"; ?>
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/productivity.js?t=<?php echo time() ?>"></script>
  <script>
    var currIdx = 0;
    function showCurrPrize() {
	var count = parseFloat($("#prizeCount").val());
	$(".prizeDiv").hide();
	$(".prizeDiv[data-idx='" + currIdx + "']").show();
	if (currIdx <= 0)
		$(".nav-arrow").hide();
	else
		$(".nav-arrow").show();

	if (currIdx >= count - 1)
		$(".nav-arrow2").hide();
	else
		$(".nav-arrow2").show();
}

    $(document).ready(function() {
      showCurrPrize();

	$("body").on("click", ".nav-arrow", function(e) {
		if (currIdx > 0) {
			currIdx--;
			showCurrPrize();
		}
	});

	$("body").on("click", ".nav-arrow2", function(e) {
		var count = parseFloat($("#prizeCount").val());
		if (currIdx < count - 1) {
			currIdx++;
			showCurrPrize();
		}
	});
      // Add click event listener to "Next" buttons
      $(".next-button").click(function() {
        // Get the parent tab-pane element of the current button
        var currentTabPane = $(this).closest('.tab-pane');
        // Get the next tab-pane element
        var nextTabPane = currentTabPane.next('.tab-pane');

        // Check if there is a next tab-pane
        if (nextTabPane.length > 0) {
          // Remove 'active' class from current tab-pane and its associated nav item
          currentTabPane.removeClass('active');
          currentTabPane.closest('.nav-tabs').find('li.active').removeClass('active');
          // Add 'active' class to the next tab-pane and its associated nav item
          nextTabPane.addClass('active');
          var nextTabLinkId = '#' + nextTabPane.attr('id');
          nextTabPane.closest('.nav-tabs').find('a[href="' + nextTabLinkId + '"]').closest('li').addClass('active');

          // Scroll the tab header to make the active tab header visible
          var tabHeader = nextTabPane.closest('.nav-tabs');
          var activeTab = tabHeader.find('li.active');
          var tabHeaderWidth = tabHeader.width();
          var activeTabPosition = activeTab.position().left;

          // Check if the active tab is not fully visible, then scroll the tab header to make it fully visible
          if (activeTabPosition < 0 || activeTabPosition + activeTab.outerWidth() > tabHeaderWidth) {
            tabHeader.scrollLeft(tabHeader.scrollLeft() + activeTabPosition);
          }
        }
      });
    });
  </script>
  <script>
    // Get radio buttons and table rows
    const radioPolis = document.getElementById('radio_polis');
    const radioSpaj = document.getElementById('radio_spaj');
    const rowPolis = document.getElementById('row_polis');
    const rowSpaj = document.getElementById('row_spaj');

    // Function to toggle visibility based on radio selection
    function toggleVisibility() {
      if (radioPolis.checked) {
        $(".row_polis").show();
        $(".row_spaj").hide();
        // rowPolis.style.display = 'table-row';
        // rowSpaj.style.display = 'none';
      } else if (radioSpaj.checked) {
        $(".row_polis").hide();
        $(".row_spaj").show();
        // rowPolis.style.display = 'none';
        // rowSpaj.style.display = 'table-row';
      }
    }

    // Attach event listeners to radio buttons
    if (radioPolis && radioSpaj) {
      radioPolis.addEventListener('change', toggleVisibility);
      radioSpaj.addEventListener('change', toggleVisibility);
      toggleVisibility();
    }
  </script>
</body>

</html>