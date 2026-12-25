<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Timeline</title>
  <?php include "includes/include_js_css.php"; ?>
  <style>
    .pictureprof {
      text-align: right;
      padding-right: 30px;
      width: 180px
    }

    .namaprof {
      font-family: Montserrat;
      font-size: 35px;
      font-weight: 700;
      line-height: 28.67px;
    }

    .col-md-10 {
      vertical-align: middle;
      padding: 25px 0px;
      width: calc(100% - 180px - 25%);
    }

    .editprofbutton {
      text-align: right;
      padding-right: 50px;
      /*width: 300px !important;*/
    }

    .editprof {
      font-family: Montserrat;
      border-radius: 12px;
      padding: 8px 20px;
      border: thin solid #DEDEDE;
      font-size: 12px;
      font-weight: 600;
      background: #fff;
      line-height: 14.63px;
    }

    .field1 {
      padding: 22px;
      border-radius: 10px;
      border: 1px solid black;
      font-family: Montserrat;
      font-size: 32px;
      font-weight: 700;
    }

    #imgPhoto {
      margin-right: -36px;
    }

    .col-md-12 {
      border: thin solid #CECECE;
      padding: 30px 60px 30px 60px;
      border-radius: 15px
    }

    .personalprof {
      border: thin solid #CECECE;
      margin-top: 20px;
      padding: 10px 60px 30px 60px;
      border-radius: 15px;
    }

    .tableprofile2 {
      display: none;
    }

    .personalinfobox {
      vertical-align: middle;
      padding: 25px 40px;
      /*width: calc(100% - 300px)*/
    }

    .personalcontent {
      font-family: Montserrat;
      font-size: 15px;
      margin-top:4px;
      padding:24px 14px;
      font-weight: 400;
      line-height: 19.29px; 
      max-width: 100%;
      border-bottom: thin solid #DFDFDF;
    }

    .referalcodeprof {
      border: thin solid #CECECE;
      margin-top: 20px;
      padding: 10px 60px 30px 60px;
      border-radius: 15px;
    }

    .value-left {
      font-family: Montserrat;
      font-size: 15px;
      padding-right:24px;
      margin-top:10px;
      font-weight: 700;
      line-height: 14.63px;
    }

    @media (max-width: 768px) {
      .pictureprof {
        text-align: right;
        padding-right: 70px;
        width: 180px
      }

      .col-md-10 {
        vertical-align: middle;
        padding: 0px 0px;
        text-align: center;
        margin-top: 15px;
        width: 100% !important;
      }

      .namaprof {
        font-family: Montserrat;
        font-size: 20px;
        font-weight: 700;
        line-height: 15px;
      }

      .col-md-2, .col-md-5 {
        width: 100% !important;
      }

      .personalcontent {
        padding-left:0px;
      }

      .value-left {
        padding-right:0px !important;
      }

      .col-md-10 {
        width: 100% !important;
      }

      /*.col-md-8 {
        vertical-align: middle;
        text-align: center;
        padding: 0px 0px;
        width: calc(100% - 480px)
      }*/

      .editprof {
        font-family: Montserrat;
        border-radius: 12px;
        padding: 8px 20px;
        border: thin solid #DEDEDE;
        font-size: 12px;
        font-weight: 600;
        background: #fff;
        line-height: 14.63px;
        display: contents;
      }

      .editprofbutton {
        text-align: center;
        padding-right: 0px;
        padding-left: 0px;
        width: 100%;
        margin-bottom: 20px;
      }

      .field1 {
        padding: 22px;
        border-radius: 10px;
        border: 1px solid black;
        font-family: Montserrat;
        font-size: 12px;
        font-weight: 700;
      }

      .col-md-2 {
        text-align: center !important;
        padding-right: 15px !important;
      }

      

      .col-md-12 {
        border: thin solid #CECECE;
        padding: 18px 14px 12px 14px;
        border-radius: 15px
      }

      .form-control {
        width: 100% !important;
      }

      #txtLink {
        width: 100% !important;
      }

      .personalprof {
        border: thin solid #CECECE;
        margin-top: 20px;
        padding: 10px 0px 30px 0px;
/*        text-align: center;*/
        border-radius: 15px;
      }

      .tableprofile {
        display: none;
      }

      .tableprofile2 {
        display: contents;
      }

      .personalinfobox {
        vertical-align: middle;
        padding: 25px 10px;
        width: 100%;
        /*width: calc(100% - 300px)*/
      }

      .referalcodeprof {
      border: thin solid #CECECE;
      margin-top: 20px;
      padding: 10px 0px 30px 0px;
      border-radius: 15px;
    }

      #txtLink {
        font-size: 10pt !important;
      }

      #btChangePass {
        margin-bottom: 10px;
      }
      .cw-timeline .box-body {
        padding: 16px 14px !important;
      }
    }

    .ati_post_banner img {
      max-width: 100%;
      height: auto;
      border-radius: 12px;
    }

    @media (max-width: 1024px) {
      .editprofbutton {
        width: auto !important;
      }

      .col-md-10 {
        width: 100% !important;
      }
    }
  </style>
</head>

<body class="bd-profile hold-transition sidebar-mini bd-gray">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <div class="wrapper">

    <!-- Header Navbar: style can be found in header.less -->
    <?php require("includes/header.php") ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php require("includes/navigation.php") ?>
    <div class="content-wrapper cw-timeline">
      <section class="content-header desktop">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Timeline
        </h1>
      </section>

      <form id="productView" method="POST" action="<?php echo base_url() ?>Home/profile">
        <section class="content">
          <div class="row" style="margin-top: 10px">
            <div class="col-xs-12">
              <div class="box-body" style="background: #fff; border-radius: 15px; padding:40px">

                <div class="col-md-12 desktop">
                  <div class="col-md-2" style="width: 180px">
                    <img src="<?php echo base_url() ?>uploads/profile/<?php echo $users->Photo ?>" onerror="this.src=base_url + 'dist/img/default-photo.png'" id="imgPhoto" style="border-radius: 100%;width: 110px;height: 110px" />
                  </div>
                  <div class="col-md-10">
                    <p class="namaprof">
                      <span class="value1" id="valName"><?php echo $users->employee_name ?></span>
                      <input type="textbox" id="txtName" name="name" class="form-control field1" value="<?php echo $users->employee_name ?>" style="" />
                    </p>
                    <p class="value1 desktop" style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 19.29px;"><?php echo $users->Position ?></p>
                  </div>
                </div>
                <div class="col-md-12 mobile" style="padding:30px 10px 0px 10px">
                  <div class="ati_post_banner">
                    <a href="<?php echo $settings->link_path ?>" target="_blank">
                      <img src="<?php echo base_url() ?>backend/uploads/attachment/<?php echo $settings->banner_path ?>" class="" alt="" srcset="">
                    </a>
                  </div>
                </div>

                <div class="col-md-12 personalprof">
                  <div class="personalinfobox" style="padding-left:15px;" >
                    <p style="font-family: Montserrat;font-size: 15px;font-weight: 600;line-height: 14.63px;">My Activity</p>
                    <?php 
                    if (sizeof($timelines) > 0) {
                      foreach($timelines as $t) { ?>
                    <div class="personalcontent">
                      <div class="col-md-1">
                        <img src="<?php echo base_url() ?>dist/img/timeline_icon.png" style="height: 40px" />
                      </div>
                      <div class="col-md-9" style="padding: 12px 0px">
                        <strong><?php echo $t->activityText ?></strong><br/>
                        <span class="mobile"><?php echo date("d F Y H:i:s", strtotime($t->last_update)) ?></span>
                      </div>
                      <div class="col-md-2 desktop" style="padding: 12px 0px; text-align: right;">
                        <strong><?php echo date("d F Y H:i:s", strtotime($t->last_update)) ?></strong>
                      </div>
                      <div style="clear:both"></div>
                    </div>
                    <?php } 
                    } else { ?>
                      <div style="padding: 20px; font-size: 16pt; text-align:center;">
                        <strong><span class="fa fa-exclamation-circle"></span> &nbsp;There is no activity detected !</strong>
                      </div>
                    <?php } ?>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </section>
      </form>
    </div>
    <?php include "includes/footer.php"; 
    ?>
  </div>
  <!-- ./wrapper -->
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/user.js"></script>
</body>

</html>