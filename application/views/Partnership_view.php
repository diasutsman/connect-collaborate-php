<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Partnership Program</title>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    .startblock {
      width: min(100%, 560px) !important;
      float: none !important;
      padding: clamp(20px, 3vw, 32px);
      margin: 0 auto;
      background: #fff;
      border-radius: 18px;
      border: 1px solid rgba(15, 23, 42, 0.06);
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.07);
    }

    @media (max-width: 768px) {
      .col-md-4 {
        width: 100% !important;
        margin-left:0px !important;
        margin-right:0px !important;
        padding-right: 15px !important;
        padding-left: 15px !important;
      }

      #divContact {
        margin-top: 18px;
      }

      .col-md-3 {
        padding-right: 0px !important;
        text-align: center !important;
      }

      .col-md-9 {
        text-align: center;
      }

      .startblock {
        width: 100% !important;
        padding: 20px 18px 28px;
        margin: 0;
        background: #fff;
      }
    }
  </style>
</head>

<body class="bd-partnership hold-transition sidebar-mini bd-gray" style="background: #ecf0f5">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <div class="wrapper">

    <!-- Header Navbar: style can be found in header.less -->
    <?php require("includes/header.php") ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php require("includes/navigation.php") ?>
    <div class="content-wrapper">
      <section class="content-header">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Partnership Program
        </h1>
      </section>

      <form id="productView" method="POST" action="<?php echo base_url() ?>User">
        <section class="content">

          <div class="row">
            <div class="col-xs-12">
              <section class="content">
                <?php if ($users->advisorID != "" && $users->advisorID != null) { ?>
                  <div class="col-md-12" style="margin-top: 30px">
                    <div class="col-md-4 startblock">
                      <p style="font-family: Montserrat;font-size: 15px;width:100%; text-align: center; font-weight: 700;line-height: 18.29px;"><img src="<?php echo base_url() ?>dist/img/icon_ask_advisor.png" /> &nbsp;Request Partnership
                      </p>
                      <div class="col-md-12" style="padding-left: 0px;margin-bottom:30px;padding-right: 0px">
                        <div style="border-radius: 15px;border: thin solid #000; padding:6px 15px;width: 100%">
                          <div class="col-md-9 ask-div" data-id="<?php echo $users->advisorID ?>" style="margin:0; padding: 0">
                            <div class="col-md-4">
                              <img src="<?php echo base_url() ?>uploads/profile/<?php echo $advisor->Photo ?>" width="46px" height="46px" style="border-radius: 100%" /> 
                            </div>
                            <div class="col-md-5" style="vertical-align: middle; padding: 10px 0px;">
                              <p style="font-family: Montserrat;font-size: 14px;font-weight: 700;line-height: 14.63px;margin:0"> 
                                <span class="value1"><?php echo $advisor->employee_name ?></span>
                              </p> 
                              <p style="font-family: Montserrat;font-size: 11px;font-weight: 400;line-height: 9.75px;margin:0"><?php echo $advisor->Position ?></p>
                            </div>
                          </div>
                          <div class="col-md-3" style="padding: 10px 0px; text-align: right;">
                            <a href="https://api.whatsapp.com/send?phone=<?php echo $advisor->Phone ?>&text=Hello%20<?php echo $advisor->employee_name ?>"><img src="<?php echo base_url() ?>dist/img/icon_wa.png" width="24px" height="24px" /></a>
                            &nbsp;&nbsp;&nbsp;
                            <a href="mailto:<?php echo $advisor->Email ?>"><img src="<?php echo base_url() ?>dist/img/logos_google-gmail.png" height="18px" /></a>
                          </div>
                          <div class="clear"></div>
                        </div>
                      </div>
                      <?php if ($partnership != null && ($partnership->stats == "P" || $partnership->stats == "N") ) { ?>
                        <center>
                          <span style="font-size:12pt;font-weight: bold"><span class="fa fa-exclamation-circle"></span> &nbsp;Requests has been submitted and waiting approval !</span>
                        </center>
                      <?php } else if ($partnership != null && $partnership->stats == "A") { ?>
                        <center>
                          <span style="font-size:12pt;font-weight: bold"><span class="fa fa-check"></span> &nbsp;Requests has been approved !</span>
                        </center>
                      <?php } else if ($partnership != null && $partnership->stats == "R") { ?>
                        <center>
                          <span style="font-size:12pt;font-weight: bold"><span class="fa fa-remove"></span> &nbsp;Requests has been rejected ! &nbsp;<br/><a href="javascript:void(0)" id="btViewReason" data-reason="<?php echo $partnership->reason ?>">(View Reason..)</a></span>
                          <br/><br/>
                          <button type="button" id="btSubmitReq" class="btn-start">Resubmit Request</button>
                        </center>
                      <?php } else { ?>
                        <center>
                          <button type="button" id="btSubmitReq" class="btn-start">Submit Request</button>
                        </center>
                      <?php } ?>
                    </div>
                  </div>
                <?php } else { ?>
                  <div class="col-md-12" style="margin-top: 30px">
                    <div class="col-md-4 startblock">
                      <p style="font-family: Montserrat;font-size: 15px;width:100%; text-align: center; font-weight: 700;line-height: 18.29px;"><img src="<?php echo base_url() ?>dist/img/icon_ask_advisor.png" /> &nbsp;Request Partnership
                      </p>
                      <br/>
                      <center>
                        <button type="button" id="btAskAdvisor" class="btn-start">Start</button>
                      </center>
                    </div>
                  </div>
                <?php } ?>
              </section>
            </div>
          </div>
        </section>
      </form>
    </div>

    <?php include "includes/footer.php"; ?>
    <?php include "includes/advisor-dialog.php"; ?>
    <?php include "includes/reason-dialog.php"; ?>
  </div>
  <!-- ./wrapper -->
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/partnership.js"></script>
</body>

</html>