<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Generate referral code</title>
  <?php include "includes/include_js_css.php"; ?>
  <style type="text/css">
    .cc-gen-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 20px;
      width: 100%;
      padding: 0;
    }
    .cc-gen-grid .panel-policy {
      width: 100% !important;
      margin: 0 !important;
      padding: clamp(18px, 3vw, 28px) clamp(16px, 3vw, 28px) 32px !important;
      border-radius: 18px;
      border: 1px solid rgba(15, 23, 42, 0.06);
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.07);
      float: none !important;
    }
    @media (max-width: 768px) {
      .cc-gen-grid {
        grid-template-columns: 1fr;
        gap: 16px;
      }
      .panel-policy {
        margin-bottom: 0;
      }
    }
  </style>
</head>

<body class="bd-generate hold-transition sidebar-mini bd-gray">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <div class="wrapper">

    <!-- Header Navbar: style can be found in header.less -->
    <?php require("includes/header.php") ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php require("includes/navigation.php") ?>
    <div class="content-wrapper">
      <section class="content-header">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Generate referral code
        </h1>
      </section>

      <form id="productView" method="POST" action="<?php echo base_url() ?>User">
        <section class="content">
          <div class="col-md-12 cc-gen-grid" style="margin-top: 16px">
            <div class="col-md-5 col-xs-12 panel-policy" style="padding:18px 30px 90px 30px;margin-right:90px;background: #fff;">
              <p style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><img src="<?php echo base_url() ?>dist/img/icon_file_black.png" /> &nbsp;Financial Checkup
                <a href="<?php echo base_url() ?>Generate/generateqr?type=checkfin"><button type="button" class="pull-right icon" style="padding:6px 24px;background:#C40000;font-family: Montserrat;border:none;font-size: 15px;font-weight: 700;color:#fff;line-height: 20px;border-radius: 15px">Generate</button></a>
              </p>
              <p style="margin-top: 40px">
                <div class="form-group has-feedback">
                  <input type="textbox" id="txtLink1" class="form-control icon" value="<?php echo $link_checkfin ?>" style="padding:18px 40px 18px 15px;text-align:center;border-radius: 15px;border: 1px solid black;font-family: Montserrat;font-size: 14px;font-weight: 700;line-height: 14.63px;" />
                  <img src="<?php echo base_url() ?>dist/img/icon_copy.png" style="width:24px;height:24px;margin:10px;" class="form-control-feedback icon" />
                </div>
              </p>
              <br/>
              <center>
                <?php 
                $outputPath = "dist/qr/qr_checkfin_".time().".png";
                $logoPath = "dist/img/logo_red.png";

                $qrgen->print($outputPath, $logoPath, $link_checkfin, "180px", "180px");
                ?>
                <!-- <img src="<?php // echo base_url() ?>dist/img/qrcode.png" height="180px" /> -->
                <br/><br/>
                 <a href="<?php echo base_url().$outputPath ?>" download><button type="button" class="icon" style="padding:8px 24px;background:#515151;font-family: Montserrat;border:none;font-size: 15px;font-weight: 700;color:#fff;line-height: 20px;border-radius: 15px">Download</button></a>
              </center>
            </div>

            <div class="col-md-5 col-xs-12 panel-policy" style="padding:18px 30px 90px 30px;background: #fff;">
              <p style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><img src="<?php echo base_url() ?>dist/img/icon_rate_generate.png" /> &nbsp;Policy Review
                <a href="<?php echo base_url() ?>Generate/generateqr?type=policyrvw"><button type="button" class="pull-right icon" style="padding:6px 24px;background:#C40000;font-family: Montserrat;border:none;font-size: 15px;font-weight: 700;color:#fff;line-height: 20px;border-radius: 15px">Generate</button></a>
              </p>
              <p style="margin-top: 40px">
                <div class="form-group has-feedback">
                  <input type="textbox" id="txtLink2" class="form-control icon" value="<?php echo $link_policyrvw ?>" style="padding:18px 40px 18px 15px;text-align:center;border-radius: 15px;border: 1px solid black;font-family: Montserrat;font-size: 14px;font-weight: 700;line-height: 14.63px;" />
                  <img src="<?php echo base_url() ?>dist/img/icon_copy.png" style="width:24px;height:24px;margin:10px;" class="form-control-feedback icon" />
                </div>
              </p>
              <br/>
              <center>
                <?php 
                $outputPath = "dist/qr/qr_policyrvw_".time().".png";
                $logoPath = "dist/img/logo_red.png";

                $qrgen->print($outputPath, $logoPath, $link_policyrvw, "180px", "180px");
                ?>
                <!-- <img src="<?php echo base_url() ?>dist/img/qrcode.png" height="180px" /> -->
                <br/><br/>
                <a href="<?php echo base_url().$outputPath ?>" download><button type="button" class="icon" style="padding:8px 24px;background:#515151;font-family: Montserrat;border:none;font-size: 15px;font-weight: 700;color:#fff;line-height: 20px;border-radius: 15px">Download</button></a>
              </center>
            </div>
          </div>
        </section>
      </form>
    </div>

    <?php include "includes/footer.php"; ?>
  </div>
  <!-- ./wrapper -->
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/generate.js"></script>
</body>

</html>