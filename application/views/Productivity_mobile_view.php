<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Productivity Support</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include "includes/cc_figma_head.php"; ?>

  <style>
    @media (min-width: 769px) {
      .cc-p100-mobile-shell { display: block !important; }
      .cc-legacy-desktop-hidden { display: none !important; }
    }
    @media (max-width: 768px) {
      body.bd-productivity { background: #F4F4F4 !important; margin: 0 !important; padding: 0 !important; }
      .cc-legacy-desktop-hidden,
      .main-header,
      .main-sidebar,
      .main-footer .icon-grid2,
      .floating-wrapper { display: none !important; }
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
      .cc-p100-mobile-shell { display: block !important; }
    }

    .cc-p100-desktop-shell .content-wrapper {
      min-height: 0px !important;
    }
    .cc-p100-desktop-shell .cc-prod-desktop-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 180px));
      gap: 24px;
      justify-items: center;
      text-align: center;
      justify-content: center;
      margin: 40px 0 20px;
    }
    .cc-p100-desktop-shell .icon-item {
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .cc-p100-desktop-shell .icon-item i {
      font-size: 30px;
      margin-bottom: 10px;
    }
    .cc-p100-desktop-shell .icon-label {
      font-size: 13px;
      color: grey;
    }
    .cc-p100-desktop-shell .div-icon-sm {
      padding: 8px;
      background: #C40000;
      width: 60px;
      display: inline-block;
      border-radius: 100%;
    }
  </style>
</head>

<body class="bd-productivity hold-transition sidebar-mini bd-gray">
  <div class="wrapper cc-figma-desktop-wrapper cc-p100-desktop-shell">
    <?php require("includes/header.php"); ?>
    <?php require("includes/navigation.php"); ?>
    <div class="content-wrapper">
      <div class="cc-legacy-desktop-hidden">
      <section class="content-header">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Productivity Support
        </h1>
      </section>
      <section class="content">
        <div class="cc-prod-desktop-grid">
          <a href="<?php echo base_url(); ?>productivity?tab=p10000&amp;hide=1">
            <div class="icon-item">
              <i>
                <div class="div-icon-sm">
                  <img width="40" src="<?php echo base_url(); ?>dist/img/icon_project2.png" alt="Project 100" />
                </div>
              </i>
              <div class="icon-label"><b>Project 100</b></div>
            </div>
          </a>
          <a href="<?php echo base_url(); ?>productivity?tab=leaderboard&amp;hide=1">
            <div class="icon-item">
              <i>
                <div class="div-icon-sm">
                  <img width="40" src="<?php echo base_url(); ?>dist/img/icon_leaderboard2.png" alt="Leaderboard" />
                </div>
              </i>
              <div class="icon-label"><b>Leaderboard</b></div>
            </div>
          </a>
          <a href="<?php echo base_url(); ?>productivity?tab=bingo&amp;hide=1">
            <div class="icon-item">
              <i>
                <div class="div-icon-sm">
                  <img width="40" src="<?php echo base_url(); ?>dist/img/icon_bingo2.png" alt="Form Bingo" />
                </div>
              </i>
              <div class="icon-label"><b>Form Bingo</b></div>
            </div>
          </a>
        </div>
      </section>
      </div>

      <!-- Unified Figma Project 100 Shell (Frame 10A — Mobile 1:1 & Desktop Responsive) -->
      <div class="cc-p100-mobile-shell">
        <?php include "includes/cc_project100_mobile.php"; ?>
      </div>
    </div>
  </div>
  <?php $cc_has_custom_figma_nav = true; ?>
  <?php include "includes/footer.php"; ?>
</body>

</html>
