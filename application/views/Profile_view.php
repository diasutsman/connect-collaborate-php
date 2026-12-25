<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Profile</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include "includes/cc_figma_head.php"; ?>
  <style>
    @media (min-width: 769px) {
      .cc-prof-mobile-shell { display: block !important; }
      .cc-legacy-desktop-hidden { display: none !important; }
    }
    @media (max-width: 768px) {
      body.bd-profile { background: #F4F4F4 !important; margin: 0 !important; padding: 0 !important; }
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
      .cc-prof-mobile-shell { display: block !important; }
    }

    /* Mobile Figma Profile Styles */
    .cc-prof-mobile-shell,
    .cc-prof-mobile-shell *,
    .cc-prof-mobile-shell *::before,
    .cc-prof-mobile-shell *::after { box-sizing: border-box; }
    .cc-prof-app {
      width: 100%;
      max-width: 100%;
      margin: 0 auto;
      min-height: 100vh;
      background: #F4F4F4;
      padding-bottom: 102px;
      font-family: var(--cc-font-sans, 'Montserrat', sans-serif);
      color: #111111;
    }
    .cc-prof-hero {
      position: relative;
      background: #8D0204 url('<?php echo base_url("dist/img/figma/home_mountain_sunset.png"); ?>') center / cover no-repeat;
      padding: 16px 18px 46px;
      color: #FFFFFF;
      text-align: center;
      overflow: hidden;
    }
    .cc-prof-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(165, 1, 4, 0.72) 0%, rgba(189, 3, 6, 0.56) 55%, rgba(120, 0, 2, 0.82) 100%);
      z-index: 0;
    }
    .cc-prof-hero > * { position: relative; z-index: 2; }
    .cc-prof-wave {
      position: absolute;
      left: 0;
      right: 0;
      bottom: -1px;
      width: 100%;
      height: 28px;
      z-index: 2;
      pointer-events: none;
    }
    .cc-prof-topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 14px;
    }
    .cc-prof-brand {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none !important;
      color: #FFFFFF !important;
    }
    .cc-prof-brand img {
      height: 24px;
      width: auto;
      display: block;
    }
    .cc-prof-brand span {
      font-family: 'Montserrat', sans-serif;
      font-size: 16px;
      font-weight: 800;
      font-style: italic;
      letter-spacing: 0.4px;
      color: #FFFFFF;
    }
    .cc-prof-top-actions {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .cc-prof-top-icon {
      position: relative;
      width: 30px;
      height: 30px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #FFFFFF !important;
      text-decoration: none !important;
    }
    .cc-prof-top-dot {
      position: absolute;
      top: 2px;
      right: 2px;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #FF3B30;
      border: 1.5px solid #FFFFFF;
    }
    .cc-prof-avatar-wrap {
      position: relative;
      width: 102px;
      height: 102px;
      margin: 0 auto 10px;
    }
    .cc-prof-avatar {
      width: 102px;
      height: 102px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #FFFFFF;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.28);
      background: #FFFFFF;
      display: block;
    }
    .cc-prof-cam-btn {
      position: absolute;
      right: -2px;
      bottom: 2px;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      border: 1.5px solid #F0D0D0;
      background: #FFFFFF;
      color: #BD0306;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.22);
      cursor: pointer;
      padding: 0;
    }
    .cc-prof-name {
      font-size: 21px;
      font-weight: 800;
      line-height: 1.2;
      color: #FFFFFF;
      margin: 0 0 6px;
    }
    .cc-prof-role-pill {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 3px 16px;
      border-radius: 14px;
      background: linear-gradient(196deg, #FF5A36 8%, #BD0306 78%);
      border: 1px solid rgba(255, 255, 255, 0.35);
      font-size: 11.5px;
      font-weight: 700;
      color: #FFFFFF;
      margin-bottom: 6px;
    }
    .cc-prof-code-row {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      font-size: 13.5px;
      font-weight: 700;
      color: #FFFFFF;
    }
    .cc-prof-copy-inline {
      border: 0;
      background: transparent;
      color: #FFFFFF;
      padding: 2px 4px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
    }
    .cc-prof-body {
      padding: 0 16px;
      margin-top: -12px;
      position: relative;
      z-index: 3;
    }
    .cc-prof-actions-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
      margin-bottom: 14px;
    }
    .cc-prof-action-card {
      background: #FFFFFF;
      border-radius: 14px;
      padding: 12px 6px;
      box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 6px;
      text-decoration: none !important;
      color: #111111 !important;
      font-size: 11px;
      font-weight: 700;
      line-height: 1.2;
      text-align: center;
      border: 0;
      cursor: pointer;
    }
    .cc-prof-card {
      background: #FFFFFF;
      border-radius: 18px;
      padding: 14px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.07);
      margin-bottom: 14px;
    }
    .cc-prof-card-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      cursor: pointer;
      background: transparent;
      border: 0;
      width: 100%;
      padding: 0;
      text-align: left;
    }
    .cc-prof-card-title {
      display: flex;
      align-items: center;
      gap: 9px;
      font-size: 14.5px;
      font-weight: 800;
      color: #111111;
    }
    .cc-prof-badge-sq {
      width: 24px;
      height: 24px;
      border-radius: 7px;
      background: #BD0306;
      color: #FFFFFF;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .cc-prof-info-list {
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin-top: 12px;
    }
    .cc-prof-info-row {
      display: flex;
      align-items: center;
      gap: 10px;
      background: #F6F6F7;
      border-radius: 12px;
      padding: 8px 11px;
    }
    .cc-prof-info-ico {
      width: 30px;
      height: 30px;
      border-radius: 9px;
      background: #FDECEC;
      color: #BD0306;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .cc-prof-info-lbl {
      font-size: 10px;
      font-weight: 500;
      color: #666666;
      line-height: 1.2;
    }
    .cc-prof-info-val {
      font-size: 12.5px;
      font-weight: 700;
      color: #111111;
      line-height: 1.3;
      word-break: break-word;
    }
    .cc-prof-edit-input {
      width: 100%;
      height: 34px;
      border-radius: 9px;
      border: 1.5px solid #D5D5D5;
      padding: 0 10px;
      font-family: 'Montserrat', sans-serif;
      font-size: 12px;
      font-weight: 600;
      color: #111111;
      background: #FFFFFF;
      margin-top: 3px;
    }
    .cc-prof-edit-input:disabled {
      background: #EFEFEF;
      color: #6B7280;
      border-color: #E2E2E2;
      cursor: not-allowed;
    }
    .cc-prof-missing-hint {
      color: #BD0306;
      font-size: 11.5px;
      font-weight: 600;
    }
    .cc-prof-ref-top {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 10px;
    }
    .cc-prof-ref-box {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: #EAEAEA;
      border-radius: 12px;
      padding: 10px 14px;
      gap: 10px;
    }
    .cc-prof-ref-code {
      flex: 1;
      text-align: center;
      font-size: 14.5px;
      font-weight: 800;
      color: #111111;
      letter-spacing: 0.3px;
    }
    .cc-prof-toast {
      position: fixed;
      left: 50%;
      bottom: 92px;
      transform: translateX(-50%);
      background: rgba(17, 24, 39, 0.92);
      color: #FFFFFF;
      font-size: 12px;
      font-weight: 600;
      padding: 8px 16px;
      border-radius: 20px;
      z-index: 9999;
      display: none;
      white-space: nowrap;
    }
  </style>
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

    .col-md-5 {
      vertical-align: middle;
      /*padding: 25px 0px;*/
/*      width: calc(100% - 180px - 41.67%);*/
    }

    .col-md-5.new {
      vertical-align: middle;
      padding: 25px 0px 0px 0px;
      width: calc(100% - 180px - 41.67%);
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
      margin-top:34px;
      padding-left:30px;
      font-weight: 400;
      line-height: 19.29px; 
      max-width: 600px;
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

      .col-md-5 {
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
        padding: 30px 30px 0px 30px;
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
        text-align: center;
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

     @media (max-width: 1024px) {
      .editprofbutton {
        width: auto !important;
      }

      .col-md-7 {
        min-width: 100% !important;
      }
     }
      #txtLink {
        font-size: 10pt !important;
      }

      #btChangePass, #btPartner {
        margin-bottom: 10px;
      }
    }
  </style>
</head>

<body class="bd-profile hold-transition sidebar-mini bd-gray">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <div class="wrapper cc-figma-desktop-wrapper cc-prof-desktop-shell">

    <!-- Header Navbar: style can be found in header.less -->
    <?php require("includes/header.php") ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php require("includes/navigation.php") ?>
    <div class="content-wrapper cw-profile" style="width: auto;">
      <div class="cc-legacy-desktop-hidden">
      <section class="content-header desktop">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          User Profile
        </h1>
      </section>

      <form id="productView" method="POST" action="<?php echo base_url() ?>Home/profile">
        <section class="content">
          <div class="row" style="margin-top: 10px">
            <div class="col-xs-12">
              <div class="box-body" style="background: #fff; border-radius: 15px; padding:40px">

                <div class="col-md-12" style="">
                  <div class="col-md-2" style="width: 180px">
                    <img src="<?php echo base_url() ?>uploads/profile/<?php echo $users->Photo ?>" onerror="this.src=base_url + 'dist/img/default-photo.png'" id="imgPhoto" style="border-radius: 100%;width: 110px;height: 110px" />
                    <button class="badge btn btn-warning vfield1" type="button" id="btUploadPhoto" style="position:relative;top:-32px;padding:10px;border-radius: 100%"><span class="fa fa-camera"></span></button>
                    <input type="file" class="d_none" id="fnPhoto" name="fnPhoto" accept="image/jpeg, image/png" />
                    <input type="hidden" id="photoUrl" name="photoUrl" value="<?php echo $users->Photo ?>" />
                  </div>
                  <div class="col-md-5 new">
                    <p class="namaprof">
                      <span class="value1" id="valName"><?php echo $users->employee_name ?></span>
                      <input type="textbox" id="txtName" name="name" class="form-control field1" value="<?php echo $users->employee_name ?>" style="" />
                    </p>
                    <p class="value1" style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 19.29px;"><?php echo (strtolower($users->Position) == "client") ? "Member" : $users->Position; ?><?php echo ((strtolower($users->Position) == "advisor" || strtolower($users->Position) == "partner") && $users->agent_code != "") ? "<br/><b style='font-size:14px'>(".$users->agent_code.")</b>" : ""?></p>
                  </div>
                  <div class="col-md-5 editprofbutton">
                    <center class="mobile"><a href="<?php echo base_url() ?>Home/logout">
                      <button type="button" id="btSignout" class="btn btn-danger" style="font-family: Montserrat;border-radius:12px;padding:8px 20px;border: thin solid #DEDEDE;font-size: 12px;font-weight: 600;line-height: 14.63px">Sign out &nbsp;<span class="fa fa-sign-out"></span></button>
                    </a></center>
                    <!-- <a href="<?php echo base_url() ?>Home/timeline">
                      <button type="button" id="btChangePass" class="btn btn-danger" style="font-family: Montserrat;border-radius:12px;padding:8px 20px;border: thin solid #DEDEDE;font-size: 12px;font-weight: 600;line-height: 14.63px">Timeline &nbsp;<span class="fa fa-clock-o"></span></button>
                    </a> -->
                    <?php if ($this->session->userdata("position") == "Client") { ?>
                      <a href="<?php echo base_url() ?>partnership">
                        <button type="button" id="btPartner" class="btn btn-danger" style="font-family: Montserrat;border-radius:12px;padding:8px 20px;border: thin solid #DEDEDE;font-size: 12px;font-weight: 600;line-height: 14.63px">Join Partner &nbsp;<span class="fa fa-users"></span></button>
                      </a>
                    <?php } ?>
                    <?php if ($this->session->userdata("position") == "Advisor") { ?>
                      <a href="<?php echo base_url() ?>Home/changepass">
                        <button type="button" id="btChangePass" class="btn btn-danger" style="font-family: Montserrat;border-radius:12px;padding:8px 20px;border: thin solid #DEDEDE;font-size: 12px;font-weight: 600;line-height: 14.63px">Password &nbsp;<span class="fa fa-lock"></span></button>
                      </a>
                    <?php } ?>
                    <div class="mobile" style="clear: both;"></div>
                    <button type="button" class="btn btn-default" id="btEdit1" style="font-family: Montserrat;border-radius:12px;padding:8px 20px;border: thin solid #DEDEDE;font-size: 12px;font-weight: 600;background:#fff;line-height: 14.63px;">Edit &nbsp;<img src="<?php echo base_url() ?>dist/img/icon_edit.png" height="15px" /></button>
                    <button type="button" class="btn btn-success" id="btSave1" style="font-family: Montserrat;border-radius:12px;padding:8px 20px;border: thin solid #DEDEDE;font-size: 12px;font-weight: 600;line-height: 14.63px;">Simpan &nbsp;<span class="fa fa-check"></span></button>
                    <button type="button" class="btn btn-danger" id="btCancel1" style="font-family: Montserrat;border-radius:12px;padding:8px 20px;border: thin solid #DEDEDE;font-size: 12px;font-weight: 600;line-height: 14.63px;">Batal &nbsp;<span class="fa fa-remove"></span></button>
                  </div>
                </div>

                <div class="col-md-12 personalprof">
                  <div class="col-md-9 personalinfobox" style="">
                    <p style="font-family: Montserrat;font-size: 15px;font-weight: 600;line-height: 14.63px;">Personal information</p>
                    <div class="personalcontent">
                      <table width="100%" class="tableprofile">
                        <?php if ($this->session->userdata("position") == "Advisor" || $this->session->userdata("position") == "Partner") { ?>
                          <tr>
                            <td width="300px" style="padding-bottom: 30px">
                              <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Agent Code</div>
                              <div class="value-left">
                                <span class="value2" id="valAgentCode"><?php echo ($users->agent_code != "") ? $users->agent_code : "<red>*Klik edit untuk mengisi agent code !</red>" ?></span>
                                <input type="number" <?php echo ($users->agent_code != "") ? "disabled" : "" ?> id="txtAgentCode" class="form-control field2" value="<?php echo $users->agent_code ?>" style="padding:12px;border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;" />
                              </div>
                            </td>
                            <td style="padding-bottom: 30px">
                              <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Unit Code</div>
                              <div class="value-left">
                                <span class="value2" id="valUnitCode"><?php echo $users->unit_code  == "" ? "-" : $users->unit_code ?></span>
                                <input type="number" id="txtUnitCode" <?php echo ($users->unit_code != "") ? "disabled" : "" ?> class="form-control field2" value="<?php echo $users->unit_code ?>" style="padding:12px;border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;" />
                              </div>
                            </td>
                          </tr>
                        <?php } ?>
                        <tr>
                          <td width="300px">
                            <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Full Name</div>
                            <div class="value-left">
                              <span class="value2" id="valFullName"><?php echo $users->employee_name ?></span>
                              <input type="textbox" id="txtFullName" class="form-control field2" value="<?php echo $users->employee_name ?>" style="padding:12px;border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;" />
                            </div>
                          </td>
                          <td>
                            <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Gender</div>
                            <div style="font-family: Montserrat;font-size: 15px;margin-top:10px;font-weight: 700;line-height: 14.63px;">
                              <span class="value2" id="valGender"><?php echo $users->Sex == "M" ? "Male" : "Female" ?></span>
                              <select id="cbGender" class="form-control field2" value="<?php echo $users->employee_name ?>" style="border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;">
                                <option value=""></option>
                                <option value="M" <?php echo ($users->Sex == "M") ? "selected" : "" ?>>Male</option>
                                <option value="F" <?php echo ($users->Sex == "F") ? "selected" : "" ?>>Female</option>
                              </select>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td style="padding-top: 30px">
                            <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Email</div>
                            <div class="value-left">
                              <span class="value2" id="valEmail"><?php echo $users->Email ?></span>
                              <input type="textbox" id="txtEmail" class="form-control field2" value="<?php echo $users->Email ?>" style="padding:12px;border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;" />
                            </div>
                          </td>
                          <td style="padding-top: 30px">
                            <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Phone number</div>
                            <div style="font-family: Montserrat;font-size: 15px;margin-top:10px;font-weight: 700;line-height: 14.63px;">
                              <span class="value2" id="valPhone"><?php echo $users->Phone == "" ? "-" : $users->Phone ?></span>
                              <input type="textbox" id="txtPhone" class="form-control field2" value="<?php echo $users->Phone ?>" style="padding:12px;border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;" />
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td style="padding-top: 30px">
                            <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Spouse Name</div>
                            <div class="value-left">
                              <span class="value2" id="valSpouseName"><?php echo $users->spouseNm  == "" ? "-" : $users->spouseNm ?></span>
                              <input type="textbox" id="txtSpouseName" class="form-control field2" value="<?php echo $users->spouseNm ?>" style="padding:12px;border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;" />
                            </div>
                          </td>
                          <td style="padding-top: 30px">
                            <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Spouse Agent Code</div>
                            <div class="value-left">
                              <span class="value2" id="valSpouseCode"><?php echo $users->spouse_code  == "" ? "-" : $users->spouse_code ?></span>
                              <div class="field2">
                                <select id="cbSpouseCode" class="chosen form-control" value="<?php echo $users->employee_name ?>" style="border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;">
                                  <option value=""></option>
                                  <?php foreach($agents as $a) { ?>
                                    <option value="<?php echo $a->agent_code ?>" <?php echo ($users->spouse_code == $a->agent_code) ? "selected" : "" ?>><?php echo $a->agent_code ?> - <?php echo $a->employee_name ?></option>
                                  <?php } ?>
                                </select>
                              </div>
                            </div>
                          </td>
                        </tr>
                      </table>

                      <table width="100%" class="tableprofile2">
                        <?php if ($this->session->userdata("position") == "Advisor" || $this->session->userdata("position") == "Partner") { ?>
                          <tr>
                            <td style="padding-bottom: 30px">
                              <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Agent Code</div>
                              <div class="value-left">
                                <span class="value2" id="valAgentCode2"><?php echo ($users->agent_code != "") ? $users->agent_code : "<red>*Ketik edit untuk mengisi agent code !</red>" ?></span>
                                <input type="number" <?php echo ($users->agent_code != "") ? "disabled" : "" ?> id="txtAgentCode2" class="form-control num field2" value="<?php echo $users->agent_code ?>" style="padding:12px;border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;" />
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td style="padding-bottom: 30px">
                              <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Unit Code</div>
                              <div class="value-left">
                                <span class="value2" id="valUnitCode2"><?php echo ($users->unit_code != "") ? $users->unit_code : "<red>*Ketik edit untuk mengisi unit code !</red>" ?></span>
                                <input type="number" <?php echo ($users->unit_code != "") ? "disabled" : "" ?> id="txtUnitCode2" class="form-control num field2" value="<?php echo $users->unit_code ?>" style="padding:12px;border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;" />
                              </div>
                            </td>
                          </tr>
                        <?php } ?>
                        
                        <tr>
                          <td width="300px">
                            <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Full Name</div>
                            <div class="value-left">
                              <span class="value2" id="valFullName2"><?php echo $users->employee_name ?></span>
                              <input type="textbox" id="txtFullName2" class="form-control field2" value="<?php echo $users->employee_name ?>" style="padding:12px;border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;" />
                            </div>
                          </td>

                        </tr>

                        <tr>
                          <td style="padding-top: 30px">
                            <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Gender</div>
                            <div style="font-family: Montserrat;font-size: 15px;margin-top:10px;font-weight: 700;line-height: 14.63px;">
                              <span class="value2" id="valGender2"><?php echo $users->Sex == "M" ? "Male" : "Female" ?></span>
                              <select id="cbGender2" class="form-control field2" value="<?php echo $users->employee_name ?>" style="border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;">
                                <option value="M" <?php echo ($users->Sex == "M") ? "selected" : "" ?>>Male</option>
                                <option value="F" <?php echo ($users->Sex == "F") ? "selected" : "" ?>>Female</option>
                              </select>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td style="padding-top: 30px">
                            <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Email</div>
                            <div class="value-left">
                              <span class="value2" id="valEmail2"><?php echo $users->Email ?></span>
                              <input type="textbox" id="txtEmail2" class="form-control field2" value="<?php echo $users->Email ?>" style="padding:12px;border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;" />
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td style="padding-top: 30px">
                            <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Phone number</div>
                            <div style="font-family: Montserrat;font-size: 15px;margin-top:10px;font-weight: 700;line-height: 14.63px;">
                              <span class="value2" id="valPhone2"><?php echo $users->Phone == "" ? "-" : $users->Phone ?></span>
                              <input type="textbox" id="txtPhone2" class="form-control field2" value="<?php echo $users->Phone ?>" style="padding:12px;border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;" />
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td style="padding-top: 30px">
                              <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Spouse Name</div>
                              <div class="value-left">
                                <span class="value2" id="valSpouseName2"><?php echo $users->spouseNm  == "" ? "-" : $users->spouseNm  ?></span>
                                <input type="textbox" id="txtSpouseName2" class="form-control field2" value="<?php echo $users->spouseNm ?>" style="padding:12px;border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;" />
                              </div>
                          </td>
                        </tr>
                        <tr>
                            <td style="padding-top: 30px">
                              <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Spouse Agent Code</div>
                              <div class="value-left">
                                <span class="value2" id="valSpouseCode2"><?php echo $users->spouse_code  == "" ? "-" : $users->spouse_code  ?></span>
                                <div class="field2">
                                  <select id="cbSpouseCode2" class="chosen form-control" value="<?php echo $users->employee_name ?>" style="border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;">
                                    <option value=""></option>
                                    <?php foreach($agents as $a) { ?>
                                      <option value="<?php echo $a->agent_code ?>" <?php echo ($users->spouse_code == $a->agent_code) ? "selected" : "" ?>><?php echo $a->agent_code ?> - <?php echo $a->employee_name ?></option>
                                    <?php } ?>
                                  </select>
                                </div>
                              </div>
                            </td>
                          </tr>
                      </table>
                    </div>
                  </div>
                  <div class="col-md-3" style="text-align: right;padding-right:50px;">
                    <button type="button" class="btn btn-default" id="btEdit2" style="font-family: Montserrat;border-radius:12px;padding:8px 20px;border: thin solid #DEDEDE;font-size: 12px;font-weight: 600;background:#fff;line-height: 14.63px;">Edit &nbsp;<img src="<?php echo base_url() ?>dist/img/icon_edit.png" height="15px" /></button>
                    <button type="button" class="btn btn-success" id="btSave2" style="font-family: Montserrat;border-radius:12px;padding:8px 20px;border: thin solid #DEDEDE;font-size: 12px;font-weight: 600;line-height: 14.63px;">Simpan &nbsp;<span class="fa fa-check"></span></button>
                    <button type="button" class="btn btn-danger" id="btCancel2" style="font-family: Montserrat;border-radius:12px;padding:8px 20px;border: thin solid #DEDEDE;font-size: 12px;font-weight: 600;line-height: 14.63px;">Batal &nbsp;<span class="fa fa-remove"></span></button>
                  </div>
                </div>

                <?php if ($this->session->userdata("position") == "Advisor") { ?>
                  <div class="col-md-12 referalcodeprof" style="">
                    <div class="col-md-10" style="vertical-align: middle; padding: 25px 40px; width: calc(100% - 180px)">
                      <p style="font-family: Montserrat;font-size: 15px;font-weight: 600;line-height: 14.63px;">Referral code</p>
                      <p style="margin-top: 16px;">
                      <div class="form-group has-feedback col-md-5" style="padding-right: 0; padding-left: 0">
                        <input type="textbox" id="txtLink" readonly class="form-control icon" value="<?php echo $users->referral_code ?>" style="padding:18px;text-align:center;border-radius: 15px;border: 1px solid black;font-family: Montserrat;font-size: 12pt;font-weight: 700;line-height: 14.63px;" />
                        <img src="<?php echo base_url() ?>dist/img/icon_copy.png" style="width:24px;height:24px;margin:8px;" class="form-control-feedback icon" />
                      </div>
                      </p>
                    </div>
                  </div>
                <?php } ?>

              </div>
            </div>
          </div>
        </section>
      </form>
      </div>

  <!-- =========================================================================
       UNIFIED FIGMA PROFILE SHELL (Mobile 1:1 & Desktop Responsive inside Sidebar)
       ========================================================================= -->
  <?php
    $profPosRaw = (string) ($users->Position ?? 'Advisor');
    $profPosLower = strtolower(trim($profPosRaw));
    $profRoleLabel = ($profPosLower === 'client') ? 'Member' : $profPosRaw;
    $profGenderLabel = ((string) ($users->Sex ?? 'M') === 'F') ? 'Perempuan' : 'Laki-laki';
    $profUnread = isset($unread_notifs) ? (int) $unread_notifs : 0;
  ?>
  <div class="cc-prof-mobile-shell">
    <main class="cc-prof-app">
      <header class="cc-prof-hero">
        <div class="cc-prof-topbar">
          <a href="<?php echo base_url('home'); ?>" class="cc-prof-brand">
            <img src="<?php echo base_url('dist/img/logo_white.png'); ?>" alt="Connect">
            <span>CONNECT</span>
          </a>
          <div class="cc-prof-top-actions">
            <a href="<?php echo base_url('notif'); ?>" class="cc-prof-top-icon" aria-label="Notifikasi">
              <svg width="21" height="21" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 22a2.2 2.2 0 0 0 2.2-2.2h-4.4A2.2 2.2 0 0 0 12 22zm6.8-6v-5.2c0-3.3-1.8-6-5-6.8V3.2a1.8 1.8 0 0 0-3.6 0V4c-3.2.8-5 3.5-5 6.8V16l-2 2v1h17.6v-1l-2-2z"/></svg>
              <?php if ($profUnread > 0): ?><span class="cc-prof-top-dot"></span><?php endif; ?>
            </a>
            <a href="<?php echo base_url('Home/changepass'); ?>" class="cc-prof-top-icon" aria-label="Pengaturan Akun">
              <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.77 1.02 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            </a>
          </div>
        </div>

        <div class="cc-prof-avatar-wrap">
          <img src="<?php echo base_url('uploads/profile/' . ($users->Photo ?? '')); ?>"
               onerror="this.src='<?php echo base_url('dist/img/default-photo.png'); ?>'"
               alt="Foto Profil"
               id="mobImgPhoto"
               class="cc-prof-avatar">
          <button type="button" id="btUploadPhotoMob" class="cc-prof-cam-btn" aria-label="Ganti Foto Profil">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
          </button>
          <input type="file" id="mobFnPhoto" accept="image/jpeg, image/png" style="display:none;">
        </div>

        <h1 class="cc-prof-name" id="mobValName"><?php echo htmlspecialchars((string) ($users->employee_name ?? ''), ENT_QUOTES, 'UTF-8'); ?></h1>
        <div class="cc-prof-role-pill"><?php echo htmlspecialchars($profRoleLabel, ENT_QUOTES, 'UTF-8'); ?></div>

        <?php if (!empty($users->agent_code)): ?>
        <div>
          <span class="cc-prof-code-row">
            <span id="mobAgentCodeTxt"><?php echo htmlspecialchars((string) $users->agent_code, ENT_QUOTES, 'UTF-8'); ?></span>
            <button type="button" class="cc-prof-copy-inline js-copy-text" data-copy="<?php echo htmlspecialchars((string) $users->agent_code, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Salin Kode Agen">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
            </button>
          </span>
        </div>
        <?php endif; ?>

        <svg class="cc-prof-wave" viewBox="0 0 402 28" preserveAspectRatio="none" aria-hidden="true">
          <path d="M0,0 C110,28 292,28 402,0 L402,28 L0,28 Z" fill="#F4F4F4"/>
        </svg>
      </header>

      <div class="cc-prof-body">
        <!-- 3 Quick Action Cards -->
        <div class="cc-prof-actions-grid">
          <button type="button" id="mobBtnEditProf" class="cc-prof-action-card">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#BD0306" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            <span>Edit Profil</span>
          </button>

          <?php if ($profPosLower === 'client'): ?>
            <a href="<?php echo base_url('partnership'); ?>" class="cc-prof-action-card">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#BD0306" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              <span>Join Partner</span>
            </a>
          <?php else: ?>
            <a href="<?php echo base_url('Home/changepass'); ?>" class="cc-prof-action-card">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#BD0306" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              <span>Ubah<br>Password</span>
            </a>
          <?php endif; ?>

          <a href="<?php echo base_url('Home/logout'); ?>" id="mobBtnSignout" class="cc-prof-action-card">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#BD0306" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            <span>Sign Out</span>
          </a>
        </div>

        <!-- Collapsible Data Pribadi Card -->
        <section class="cc-prof-card">
          <button type="button" id="mobTogglePersonal" class="cc-prof-card-head" aria-expanded="true">
            <span class="cc-prof-card-title">
              <span class="cc-prof-badge-sq">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-3.6 3.6-5.8 8-5.8s8 2.2 8 5.8v1H4v-1z"/></svg>
              </span>
              <span>Data Pribadi</span>
            </span>
            <svg id="mobPersonalChevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="transition:transform .2s;"><polyline points="18 15 12 9 6 15"/></svg>
          </button>

          <div class="cc-prof-info-list" id="mobPersonalBody">
            <?php if ($profPosLower === 'advisor' || $profPosLower === 'partner'):
              $mobAgentCodeVal = trim((string) ($users->agent_code ?? ''));
              $mobUnitCodeVal = trim((string) ($users->unit_code ?? ''));
            ?>
            <!-- IMPORTANT (DO NOT OVERWRITE): Restores legacy prod_branch Agent Code & Unit Code fields required by productivity.js checkUnitCode() -->
            <div class="cc-prof-info-row">
              <span class="cc-prof-info-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M15 9h3M15 13h3M6 16c.8-1.5 2-2.2 3-2.2s2.2.7 3 2.2"/></svg></span>
              <div style="flex:1;min-width:0;">
                <div class="cc-prof-info-lbl">Kode Agen (Agent Code)</div>
                <div class="cc-prof-info-val mob-view-val" id="mobValAgentCode"><?php echo $mobAgentCodeVal !== '' ? htmlspecialchars($mobAgentCodeVal, ENT_QUOTES, 'UTF-8') : '<span class="cc-prof-missing-hint">Belum diisi (klik Edit Profil)</span>'; ?></div>
                <input type="text" inputmode="numeric" id="mobInAgentCode" class="cc-prof-edit-input mob-edit-inp" placeholder="Masukkan Kode Agen" value="<?php echo htmlspecialchars($mobAgentCodeVal, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $mobAgentCodeVal !== '' ? 'disabled' : ''; ?> style="display:none;">
              </div>
            </div>

            <div class="cc-prof-info-row">
              <span class="cc-prof-info-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/></svg></span>
              <div style="flex:1;min-width:0;">
                <div class="cc-prof-info-lbl">Kode Unit (Unit Code)</div>
                <div class="cc-prof-info-val mob-view-val" id="mobValUnitCode"><?php echo $mobUnitCodeVal !== '' ? htmlspecialchars($mobUnitCodeVal, ENT_QUOTES, 'UTF-8') : '<span class="cc-prof-missing-hint">Belum diisi (klik Edit Profil)</span>'; ?></div>
                <input type="text" inputmode="numeric" id="mobInUnitCode" class="cc-prof-edit-input mob-edit-inp" placeholder="Masukkan Kode Unit" value="<?php echo htmlspecialchars($mobUnitCodeVal, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $mobUnitCodeVal !== '' ? 'disabled' : ''; ?> style="display:none;">
              </div>
            </div>
            <?php endif; ?>

            <div class="cc-prof-info-row">
              <span class="cc-prof-info-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-3.5 3.6-5.5 8-5.5s8 2 8 5.5"/></svg></span>
              <div style="flex:1;min-width:0;">
                <div class="cc-prof-info-lbl">Nama Lengkap</div>
                <div class="cc-prof-info-val mob-view-val" id="mobValFullName"><?php echo htmlspecialchars((string) ($users->employee_name ?? '-'), ENT_QUOTES, 'UTF-8'); ?></div>
                <input type="text" id="mobInFullName" class="cc-prof-edit-input mob-edit-inp" value="<?php echo htmlspecialchars((string) ($users->employee_name ?? ''), ENT_QUOTES, 'UTF-8'); ?>" style="display:none;">
              </div>
            </div>

            <div class="cc-prof-info-row">
              <span class="cc-prof-info-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="14" r="5"/><path d="M14 10l6-6m0 0h-4m4 0v4"/></svg></span>
              <div style="flex:1;min-width:0;">
                <div class="cc-prof-info-lbl">Jenis Kelamin</div>
                <div class="cc-prof-info-val mob-view-val" id="mobValGender"><?php echo $profGenderLabel; ?></div>
                <select id="mobInGender" class="cc-prof-edit-input mob-edit-inp" style="display:none;">
                  <option value="M" <?php echo ((string) ($users->Sex ?? 'M') === 'M') ? 'selected' : ''; ?>>Laki-laki</option>
                  <option value="F" <?php echo ((string) ($users->Sex ?? '') === 'F') ? 'selected' : ''; ?>>Perempuan</option>
                </select>
              </div>
            </div>

            <div class="cc-prof-info-row">
              <span class="cc-prof-info-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/></svg></span>
              <div style="flex:1;min-width:0;">
                <div class="cc-prof-info-lbl">Email</div>
                <div class="cc-prof-info-val mob-view-val" id="mobValEmail"><?php echo htmlspecialchars((string) (($users->Email ?? '') !== '' ? $users->Email : '-'), ENT_QUOTES, 'UTF-8'); ?></div>
                <input type="email" id="mobInEmail" class="cc-prof-edit-input mob-edit-inp" value="<?php echo htmlspecialchars((string) ($users->Email ?? ''), ENT_QUOTES, 'UTF-8'); ?>" style="display:none;">
              </div>
            </div>

            <div class="cc-prof-info-row">
              <span class="cc-prof-info-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
              <div style="flex:1;min-width:0;">
                <div class="cc-prof-info-lbl">Nomor Handphone</div>
                <div class="cc-prof-info-val mob-view-val" id="mobValPhone"><?php echo htmlspecialchars((string) (($users->Phone ?? '') !== '' ? $users->Phone : '-'), ENT_QUOTES, 'UTF-8'); ?></div>
                <input type="text" id="mobInPhone" class="cc-prof-edit-input mob-edit-inp" value="<?php echo htmlspecialchars((string) ($users->Phone ?? ''), ENT_QUOTES, 'UTF-8'); ?>" style="display:none;">
              </div>
            </div>

            <div class="cc-prof-info-row">
              <span class="cc-prof-info-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-2.5 2.7-4 6-4s6 1.5 6 4"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14c2.4.4 4 1.7 4 4"/></svg></span>
              <div style="flex:1;min-width:0;">
                <div class="cc-prof-info-lbl">Nama Pasangan</div>
                <div class="cc-prof-info-val mob-view-val" id="mobValSpouseNm"><?php echo htmlspecialchars((string) (($users->spouseNm ?? '') !== '' ? $users->spouseNm : '-'), ENT_QUOTES, 'UTF-8'); ?></div>
                <input type="text" id="mobInSpouseNm" class="cc-prof-edit-input mob-edit-inp" value="<?php echo htmlspecialchars((string) ($users->spouseNm ?? ''), ENT_QUOTES, 'UTF-8'); ?>" style="display:none;">
              </div>
            </div>

            <div class="cc-prof-info-row">
              <span class="cc-prof-info-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="12" r="2"/><line x1="13" y1="10" x2="19" y2="10"/><line x1="13" y1="14" x2="17" y2="14"/></svg></span>
              <div style="flex:1;min-width:0;">
                <div class="cc-prof-info-lbl">Kode Agen Pasangan</div>
                <div class="cc-prof-info-val mob-view-val" id="mobValSpouseCode"><?php echo htmlspecialchars((string) (($users->spouse_code ?? '') !== '' ? $users->spouse_code : '-'), ENT_QUOTES, 'UTF-8'); ?></div>
                <select id="mobInSpouseCode" class="cc-prof-edit-input mob-edit-inp" style="display:none;">
                  <option value="">-</option>
                  <?php if (isset($agents) && is_array($agents)): foreach ($agents as $a): ?>
                    <option value="<?php echo htmlspecialchars((string) $a->agent_code, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ((string) ($users->spouse_code ?? '') === (string) $a->agent_code) ? 'selected' : ''; ?>>
                      <?php echo htmlspecialchars($a->agent_code . ' - ' . $a->employee_name, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                  <?php endforeach; endif; ?>
                </select>
              </div>
            </div>

            <div id="mobEditBtns" class="cc-btn-row" style="display:none;margin-top:6px;">
              <button type="button" id="mobBtnCancelProf" class="cc-btn-silver">Batal</button>
              <button type="button" id="mobBtnSaveProf" class="cc-btn-red">Simpan</button>
            </div>
          </div>
        </section>

        <?php if ($profPosLower === 'advisor' || !empty($users->referral_code)): ?>
        <!-- Referral Code Card -->
        <section class="cc-prof-card">
          <div class="cc-prof-ref-top">
            <div style="flex:1;">
              <div class="cc-prof-card-title" style="margin-bottom:4px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="#BD0306" aria-hidden="true"><path d="M20 7h-2.18A3 3 0 0 0 12 5.35 3 3 0 0 0 6.18 7H4a2 2 0 0 0-2 2v2a1 1 0 0 0 1 1h1v7a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7h1a1 1 0 0 0 1-1V9a2 2 0 0 0-2-2zm-8-1a1.5 1.5 0 0 1 1.5 1.5V8H11V7.5A1.5 1.5 0 0 1 12 6zM8.5 7.5A1.5 1.5 0 0 1 10 6v2H8.5a1.5 1.5 0 0 1 0-0.5zM11 19H6v-7h5v7zm7 0h-5v-7h5v7z"/></svg>
                <span>Referral Code</span>
              </div>
              <p style="font-size:11px;color:#555555;line-height:1.35;margin:0;">Bagikan kode referral Anda untuk mengajak calon advisor baru.</p>
            </div>
            <img src="<?php echo base_url('dist/img/figma/quest_hof_crown.png'); ?>" alt="" style="width:54px;height:48px;object-fit:contain;flex-shrink:0;">
          </div>

          <div class="cc-prof-ref-box">
            <span class="cc-prof-ref-code" id="mobRefCodeVal"><?php echo htmlspecialchars((string) (($users->referral_code ?? '') !== '' ? $users->referral_code : '-'), ENT_QUOTES, 'UTF-8'); ?></span>
            <button type="button" class="js-copy-text" data-copy="<?php echo htmlspecialchars((string) ($users->referral_code ?? ''), ENT_QUOTES, 'UTF-8'); ?>" style="border:0;background:transparent;color:#111111;padding:2px 4px;cursor:pointer;display:inline-flex;" aria-label="Salin Referral Code">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
            </button>
          </div>

          <a href="<?php echo base_url('referral'); ?>" style="display:flex;align-items:center;justify-content:center;gap:6px;margin-top:12px;height:40px;border-radius:14px;background:linear-gradient(276deg,#E22528 3.22%,#BD0306 61.69%);color:#FFFFFF;font-size:12.5px;font-weight:700;text-decoration:none;">
            <span>Buka Halaman Invite / Referral</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
          </a>
        </section>
        <?php endif; ?>
      </div>

      <?php $cc_active_nav = 'profile'; include "includes/cc_bottom_nav.php"; ?>
    </main>
    <div id="mobProfToast" class="cc-prof-toast"></div>
  </div>
    </div>
  </div>
  <!-- ./wrapper -->

  <?php $cc_has_custom_figma_nav = true; include "includes/footer.php"; ?>
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/user.js?t=<?php echo time() ?>"></script>
  <script>
  (function(){
    var BASE = <?php echo json_encode(base_url()); ?>;
    var toast = document.getElementById('mobProfToast');
    function showMobToast(msg) {
      if (!toast) return;
      toast.textContent = msg;
      toast.style.display = 'block';
      clearTimeout(window.__mobProfTmr);
      window.__mobProfTmr = setTimeout(function(){ toast.style.display = 'none'; }, 2400);
    }

    document.querySelectorAll('.js-copy-text').forEach(function(btn){
      btn.addEventListener('click', function(){
        var val = btn.getAttribute('data-copy') || '';
        if (!val || val === '-') return;
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(val).then(function(){ showMobToast('Disalin: ' + val); });
        } else {
          showMobToast('Kode: ' + val);
        }
      });
    });

    var toggleBtn = document.getElementById('mobTogglePersonal');
    var personalBody = document.getElementById('mobPersonalBody');
    var chevron = document.getElementById('mobPersonalChevron');
    if (toggleBtn && personalBody) {
      toggleBtn.addEventListener('click', function(){
        var open = personalBody.style.display !== 'none';
        personalBody.style.display = open ? 'none' : 'flex';
        toggleBtn.setAttribute('aria-expanded', open ? 'false' : 'true');
        if (chevron) chevron.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
      });
    }

    function setMobEditMode(editing) {
      document.querySelectorAll('.mob-view-val').forEach(function(el){ el.style.display = editing ? 'none' : 'block'; });
      document.querySelectorAll('.mob-edit-inp').forEach(function(el){ el.style.display = editing ? 'block' : 'none'; });
      var btns = document.getElementById('mobEditBtns');
      if (btns) btns.style.display = editing ? 'grid' : 'none';
      if (editing && personalBody && personalBody.style.display === 'none') {
        personalBody.style.display = 'flex';
        if (chevron) chevron.style.transform = 'rotate(0deg)';
      }
    }

    var editBtn = document.getElementById('mobBtnEditProf');
    var cancelBtn = document.getElementById('mobBtnCancelProf');
    var saveBtn = document.getElementById('mobBtnSaveProf');
    if (editBtn) editBtn.addEventListener('click', function(){ setMobEditMode(true); });
    if (cancelBtn) cancelBtn.addEventListener('click', function(){ setMobEditMode(false); });
    if (saveBtn) {
      saveBtn.addEventListener('click', async function(){
        var name = (document.getElementById('mobInFullName').value || '').trim();
        var gender = document.getElementById('mobInGender').value || 'M';
        var email = (document.getElementById('mobInEmail').value || '').trim();
        var phone = (document.getElementById('mobInPhone').value || '').trim();
        var spouseNm = (document.getElementById('mobInSpouseNm').value || '').trim();
        var spouseCode = document.getElementById('mobInSpouseCode').value || '';
        var agentInp = document.getElementById('mobInAgentCode');
        var unitInp = document.getElementById('mobInUnitCode');
        var agentCode = agentInp ? (agentInp.value || '').trim() : <?php echo json_encode((string) ($users->agent_code ?? '')); ?>;
        var unitCode = unitInp ? (unitInp.value || '').trim() : <?php echo json_encode((string) ($users->unit_code ?? '')); ?>;
        var fd = new FormData();
        fd.append('name', name);
        fd.append('gender', gender);
        fd.append('email', email);
        fd.append('phone', phone);
        fd.append('spouseNm', spouseNm);
        fd.append('spouse_code', spouseCode);
        fd.append('agent_code', agentCode);
        fd.append('unit_code', unitCode);
        saveBtn.disabled = true;
        try {
          await fetch(BASE + 'Home/save_profile', { method: 'POST', body: fd, credentials: 'same-origin' });
          document.getElementById('mobValName').textContent = name || '-';
          document.getElementById('mobValFullName').textContent = name || '-';
          document.getElementById('mobValGender').textContent = (gender === 'F') ? 'Perempuan' : 'Laki-laki';
          document.getElementById('mobValEmail').textContent = email || '-';
          document.getElementById('mobValPhone').textContent = phone || '-';
          document.getElementById('mobValSpouseNm').textContent = spouseNm || '-';
          document.getElementById('mobValSpouseCode').textContent = spouseCode || '-';
          var valAgentEl = document.getElementById('mobValAgentCode');
          var valUnitEl = document.getElementById('mobValUnitCode');
          var heroAgentEl = document.getElementById('mobAgentCodeTxt');
          if (valAgentEl) {
            if (agentCode) {
              valAgentEl.textContent = agentCode;
              if (agentInp) agentInp.disabled = true;
            } else {
              valAgentEl.innerHTML = '<span class="cc-prof-missing-hint">Belum diisi (klik Edit Profil)</span>';
            }
          }
          if (valUnitEl) {
            if (unitCode) {
              valUnitEl.textContent = unitCode;
              if (unitInp) unitInp.disabled = true;
            } else {
              valUnitEl.innerHTML = '<span class="cc-prof-missing-hint">Belum diisi (klik Edit Profil)</span>';
            }
          }
          if (heroAgentEl && agentCode) heroAgentEl.textContent = agentCode;
          setMobEditMode(false);
          showMobToast('Profil berhasil disimpan');
        } catch (err) {
          showMobToast('Gagal menyimpan profil');
        } finally {
          saveBtn.disabled = false;
        }
      });
    }

    var camBtn = document.getElementById('btUploadPhotoMob');
    var fileInp = document.getElementById('mobFnPhoto');
    var mobPhoto = document.getElementById('mobImgPhoto');
    if (camBtn && fileInp) {
      camBtn.addEventListener('click', function(){ fileInp.click(); });
      fileInp.addEventListener('change', async function(){
        if (!fileInp.files || !fileInp.files.length) return;
        var file = fileInp.files[0];
        var reader = new FileReader();
        reader.onload = function(ev){ if (mobPhoto) mobPhoto.src = ev.target.result; };
        reader.readAsDataURL(file);
        var fd = new FormData();
        fd.append('fnPhoto', file);
        fd.append('name', document.getElementById('mobValFullName').textContent.trim());
        try {
          var res = await fetch(BASE + 'Home/save_name', { method: 'POST', body: fd, credentials: 'same-origin' });
          var txt = await res.text();
          if (txt && txt.trim() !== '' && mobPhoto) {
            mobPhoto.src = BASE + 'uploads/profile/' + txt.trim();
          }
          showMobToast('Foto profil diperbarui');
        } catch (err) {
          showMobToast('Gagal mengunggah foto');
        }
      });
    }
  })();
  </script>
</body>

</html>