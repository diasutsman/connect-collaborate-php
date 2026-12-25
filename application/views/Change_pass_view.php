<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Change Password</title>
  <?php include "includes/include_js_css.php"; ?>
</head>

<body class="bd-finance hold-transition sidebar-mini">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <div class="wrapper">

    <!-- Header Navbar: style can be found in header.less -->
    <?php require("includes/header.php") ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php require("includes/navigation.php") ?>
      <div class="content-wrapper" style="width: auto;">
        <section class="content-header">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Change Password
        </h1>
      </section>
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div align="center" class="box-header">
                  <?php if (isset($err)) {
                  ?>
                    <h3 align="center" style="color:red"><?php echo $err; ?></h3>

                  <?php
                  }
                  ?>
                </div>

                <div class="box-body">
                  <form method="POST" action="<?php echo base_url(); ?>home/submitpass">
                    <div class="form-group row">
                      <label for="" class="col-sm-3 col-form-label">Old Password</label>
                      <div class="col-sm-9">
                        <input type="password" placeholder="Old Password" style="width:100% !important" class="form-control" name="oldpass" id="oldpass" />
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="" class="col-sm-3 col-form-label">New Password</label>
                      <div class="col-sm-9">
                        <input type="password" placeholder="New Password" style="width:100% !important" class="form-control" name="newpass" id="newpass" />
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="" class="col-sm-3 col-form-label">Confirmation Password</label>
                      <div class="col-sm-9">
                        <input type="password" placeholder="Confirm Password" style="width:100% !important" class="form-control" name="confirm" id="confirm" />
                      </div>
                    </div>
                    <br/><br/>
                    <button type="submit" class="btn btn-success pull-left" style="font-family: Montserrat;border-radius:12px;padding:8px 20px;border: thin solid #DEDEDE;font-size: 12px;font-weight: 600;line-height: 14.63px;" name="sbmtBttn" id="sbmtBttn"><span class="fa fa-lock"></span> &nbsp; Change My Password</button>
                  </form>
                </div>

              </div>
            </div>
          </div>
        </section>
      </div>

      <?php include "includes/footer.php"; ?>
  </div>
</body>

</html>