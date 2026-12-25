<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Klaim Support</title>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    .startblock {
      padding: clamp(18px, 3vw, 28px);
      margin: 0 0 18px 0;
      background: #fff;
      border-radius: 18px;
      border: 1px solid rgba(15, 23, 42, 0.06);
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.07);
    }

    @media (min-width: 769px) {
      .cc-klaim-hub-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.3fr) minmax(260px, 0.7fr);
        gap: 20px;
        align-items: start;
      }
      .cc-klaim-hub-grid > .col-md-4 {
        width: 100% !important;
        float: none !important;
        margin: 0 !important;
        border-radius: 18px;
        border: 1px solid rgba(15, 23, 42, 0.06);
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.07);
      }
    }

    @media (max-width: 768px) {
      .col-md-4 {
        padding: 18px 16px 24px;
        margin-right: 0px;
        margin-left: 0px;
        margin-bottom: 14px;
        background: #fff;
        border-radius: 18px;
      }

      .startblock {
        padding: 18px 16px 24px;
        margin-right: 0px;
        margin-left: 0px;
        background: #fff;
      }

      .col-md-9 {
        width: 100%;
        text-align: center !important;
      }

      .col-md-3 {
        width: 100%;
        text-align: center !important;
      }

      .col-xs-12 {
        padding: 0px;
      }

    }
  </style>
</head>

<body class="bd-klaim hold-transition sidebar-mini bd-gray" style="background: #ecf0f5">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <div class="wrapper">

    <!-- Header Navbar: style can be found in header.less -->
    <?php require("includes/header.php") ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php require("includes/navigation.php") ?>
    <div class="content-wrapper">
      <section class="content-header">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Klaim Support
        </h1>
      </section>

      <form id="productView" method="POST" action="<?php echo base_url() ?>User">
        <section class="content">

          <div class="row">
            <div class="col-xs-12">
              <section class="content">
                  <div class="col-md-12 cc-klaim-hub-grid" style="margin-top: 16px">
                    <div class="col-md-4 startblock" >
                      <p style="font-family: Montserrat;font-size: 15px;width:100%; text-align: center; font-weight: 700;line-height: 18.29px;"><img src="<?php echo base_url() ?>dist/img/icon_file_black.png" /> &nbsp;Histori Pengajuan Klaim
                      </p>
                      <div class="col-md-12" style="padding-left: 0px;padding-right: 0px">
                        
                        <?php foreach($klaims as $k) { ?>
                          <div style="border-radius: 15px;border: thin solid #000; padding:6px 12px;width: 100%;margin-bottom: 12px">
                            <div class="col-md-9 ask-div" data-id="<?php echo $k->answerID ?>" style="margin:0; padding: 0">
                              <div class="col-md-3" style="padding-left: 6px">
                                <img src="<?php echo base_url() ?>dist/img/app-icon.png" width="46px" height="46px" style="border-radius: 100%" /> 
                              </div>
                              <div class="col-md-9" style="vertical-align: middle; padding: 10px 0px;">
                                <p style="font-family: Montserrat;font-size: 13px;font-weight: 700;line-height: 14.63px;margin:0"> 
                                  <span class="value1"><?php echo $k->manfaat ?> - <?php echo $k->no_polis ?></span>
                                </p> 
                                <p style="font-family: Montserrat;font-size: 11px;font-weight: 400;line-height: 9.75px;margin:0;margin-top:4px"><?php echo $k->nama_pasien ?><?php echo $k->no_peserta != "" ? " (".$k->no_peserta.")" : "" ?></p>
                              </div>
                            </div>
                            <div class="col-md-3" style="padding: 10px 0px; text-align: right !important;">
                              <?php if ($k->stats == "A") { ?>
                                <span class="fa fa-check-circle green" style="font-size: 14pt"></span>
                              <?php } else if ($k->stats == "R") { ?>
                                <span class="fa fa-times-circle red" style="font-size: 14pt"></span>
                                &nbsp;
                                <a href="javascript:void(0)" class="btReason" data-reason="<?php echo $k->reason ?>"><span class="fa fa-comment red" style="font-size: 14pt"></span></a>
                              <?php } else { ?>
                                <span class="fa fa-hourglass" style="font-size: 13pt"></span>
                              <?php } ?>
                              &nbsp;&nbsp;
                              <a href="<?php echo base_url() ?>Klaim/view?id=<?php echo $k->answerID ?>"><img src="<?php echo base_url() ?>dist/img/icon_edit.png" height="18px" /></a>
                            </div>
                            <div class="clear"></div>
                          </div>
                        <?php } ?>
                      </div>
                    </div>

                    <div class="col-md-4" style="padding:18px 30px 36px 30px;background: #fff;">
                      <p style="font-family: Montserrat;font-size: 15px;width:100%; text-align: center;font-weight: 700;line-height: 18.29px;"><img src="<?php echo base_url() ?>dist/img/icon_review_sendiri.png" /> &nbsp;Klaim Support Baru
                      </p>
                      <br/>
                      <center>
                        <a href="<?php echo base_url() ?>Klaim/start">
                          <button type="button" class="btn-start">Start</button>
                        </a>
                      </center>
                    </div>
                  </div>
                
              </section>
            </div>
          </div>
        </section>
      </form>
    </div>

    <?php include "includes/footer.php"; ?>
    <?php include "includes/reason-dialog.php"; ?>
  </div>
  <!-- ./wrapper -->
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/has_klaim.js"></script>
</body>

</html>