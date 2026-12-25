<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Poin</title>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    .backgroundpoin {
      height: 193px;
      width: 100%;
      color: #fff;
      margin-top: 24px;
      border-radius: 12px;
      padding: 28px;
      background-image: url('<?php echo base_url(); ?>dist/img/banner_poin.png');
      background-color: #fff;
      background-repeat: no-repeat;
      background-position: center
    }

    

    @media (max-width: 1024px) {
      .backgroundpoin {
        height: 150px;
/*        width: 74%;*/
        color: #fff;
        margin-top: 24px;
        border-radius: 12px;
        padding: 28px;
        background-image: url('<?php echo base_url(); ?>dist/img/banner_poin.png');
        background-color: #fff;
        background-repeat: no-repeat;
        background-position: top left;
        background-size: 760px 150px;
      }


      .overflow-x-auto {
        overflow-x: auto;
      }

      /*.col-xs-12 {
      width: 80% !important;
    }*/
    }

    @media (max-width: 820px) {
      .backgroundpoin {
        height: 150px;
/*        width: 67%;*/
        color: #fff;
        margin-top: 24px;
        border-radius: 12px;
        padding: 28px;
        background-image: url('<?php echo base_url(); ?>dist/img/banner_poin.png');
        background-color: #fff;
        background-repeat: no-repeat;
        background-position: top left;
        background-size: 540px 150px;
      }


      .overflow-x-auto {
        overflow-x: auto;
      }

      .col-xs-12 {
      width: 100% !important;
    }
    }

    @media (max-width: 768px) {
      .backgroundpoin {
        height: 150px;
        width: 100%;
        color: #fff;
        margin-top: 24px;
        border-radius: 12px;
        padding: 28px;
        background-image: url('<?php echo base_url(); ?>dist/img/banner_poin.png');
        background-color: #fff;
        background-repeat: no-repeat;
        background-position: top left;
        background-size: 350px 120px;
      }


      .overflow-x-auto {
        overflow-x: auto;
      }
    }

    @media (max-width: 440px) {
      .backgroundpoin {
        height: 150px;
        width: 100%;
        color: #fff;
        margin-top: 24px;
        border-radius: 12px;
        padding: 28px;
        background-image: url('<?php echo base_url(); ?>dist/img/banner_poin.png');
        background-color: #fff;
        background-repeat: no-repeat;
        background-position: top left;
        background-size: 350px 120px;
      }


      .overflow-x-auto {
        overflow-x: auto;
      }

      .col-xs-12 {
      width: 100% !important;
    }
    }
  </style>
</head>

<body class="bd-poin hold-transition sidebar-mini bd-gray">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <div class="wrapper">

    <!-- Header Navbar: style can be found in header.less -->
    <?php require("includes/header.php") ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php require("includes/navigation.php") ?>
    <div class="content-wrapper">
      <section class="content-header">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Jumlah Poin
        </h1>
      </section>

      <form id="productView" method="POST" action="<?php echo base_url() ?>User">
        <section class="content">
          <div class="hero-unit backgroundpoin">
            <p style="font-family: Montserrat;color:#000;font-size: 15px;font-weight: 700;line-height: 18.29px;">Jumlah poin</p>
            <p style="margin-top: 20px"><span style="font-family: Montserrat;font-size: 60px;font-weight: 700;color:#C40000;line-height: 73.14px;"><?php echo number_format($users->poin) ?></span> &nbsp; <span style="font-family: Montserrat;font-size: 20px;font-weight: 700;line-height: 24.38px;color:#C40000;">Poin</span></p>
          </div>
          <!-- End of Banner -->

          <div class="row">
            <div class="col-xs-12">
              <div class="box-body">
                <div class="nav-tabs-custom overflow-x-auto" style="margin-top: 25px;">
                    <div style="overflow-x: auto;overflow-y: hidden">
                      <ul class="nav nav-tabs" style="width: 400px">
                        <li class="active"><a href="#overall" data-toggle="tab">Overall</a></li>
                        <li><a href="#complete" data-toggle="tab">Complete</a></li>
                        <li><a href="#pending" data-toggle="tab">Pending</a></li>
                        <li><a href="#cancel" data-toggle="tab">Cancel</a></li>
                      </ul>
                    </div>
                  <div class="tab-content">
                    <div class="tab-pane active" id="overall">
                      <br />
                      <table id="histTable" class="table table-hover">
                        <thead>
                          <tr>
                            <th class="text-center" width="35px">#</th>
                            <th width="22%">Keterangan</th>
                            <th width="12%" data-breakpoints="xs sm">Referral code</th>
                            <th data-breakpoints="xs sm">Client & Partner</th>
                            <th width="12%">Poin</th>
                            <th width="12%" data-breakpoints="xs sm">Date</th>
                            <th width="15%" data-breakpoints="xs sm">Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 1;
                          foreach ($poins as $p) {
                          ?>
                            <tr>
                              <td align="center"><?php echo $i ?></td>
                              <td><?php echo $p->judul ?></td>
                              <td><?php echo $p->referral_code ?></td>
                              <td><?php echo $p->employee_name ?></td>
                              <td><?php echo ($p->poin >= 0) ? "+" . $p->poin : $p->poin ?></td>
                              <td><?php echo date("Y-m-d H:i:s", strtotime($p->last_update)) ?></td>
                              <td>
                                <?php if ($p->stats == "A") { ?>
                                  <span class="badge label-success">Complete</span>
                                <?php } else if ($p->stats == "P") { ?>
                                  <span class="badge label-warning">Pending</span>
                                <?php } else if ($p->stats == "R") { ?>
                                  <span class="badge label-danger">Canceled</span>
                                <?php } ?>
                              </td>
                            </tr>
                          <?php
                            $i++;
                          }
                          ?>
                        </tbody>
                      </table>
                    </div>
                    <div class="tab-pane" id="complete">
                      <br />
                      <table id="apvTable" class="table table-hover">
                        <thead>
                          <tr>
                            <th class="text-center" width="35px">#</th>
                            <th width="22%">Keterangan</th>
                            <th width="12%" data-breakpoints="xs sm">Referral code</th>
                            <th data-breakpoints="xs">Client & Partner</th>
                            <th width="12%">Poin</th>
                            <th width="12%" data-breakpoints="xs sm">Date</th>
                            <th width="15%" data-breakpoints="xs sm">Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 1;
                          foreach ($poins as $p) {
                            if ($p->stats == "A") {
                          ?>
                              <tr>
                                <td align="center"><?php echo $i ?></td>
                                <td><?php echo $p->judul ?></td>
                                <td><?php echo $p->referral_code ?></td>
                                <td><?php echo $p->employee_name ?></td>
                                <td><?php echo ($p->poin >= 0) ? "+" . $p->poin : $p->poin ?></td>
                                <td><?php echo date("Y-m-d H:i:s", strtotime($p->last_update)) ?></td>
                                <td>
                                  <?php if ($p->stats == "A") { ?>
                                    <span class="badge label-success">Complete</span>
                                  <?php } else if ($p->stats == "P") { ?>
                                    <span class="badge label-warning">Pending</span>
                                  <?php } else if ($p->stats == "R") { ?>
                                    <span class="badge label-danger">Canceled</span>
                                  <?php } ?>
                                </td>
                              </tr>
                          <?php
                              $i++;
                            }
                          }
                          ?>
                        </tbody>
                      </table>
                    </div>
                    <div class="tab-pane" id="pending">
                      <br />
                      <table id="pdgTable" class="table table-hover">
                        <thead>
                          <tr>
                            <th class="text-center" width="35px">#</th>
                            <th width="22%">Keterangan</th>
                            <th width="12%" data-breakpoints="xs sm">Referral code</th>
                            <th data-breakpoints="xs sm">Client & Partner</th>
                            <th width="12%">Poin</th>
                            <th width="12%" data-breakpoints="xs sm">Date</th>
                            <th width="15%" data-breakpoints="xs sm">Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 1;
                          foreach ($poins as $p) {
                            if ($p->stats == "P") {
                          ?>
                              <tr>
                                <td align="center"><?php echo $i ?></td>
                                <td><?php echo $p->judul ?></td>
                                <td><?php echo $p->referral_code ?></td>
                                <td><?php echo $p->employee_name ?></td>
                                <td><?php echo ($p->poin >= 0) ? "+" . $p->poin : $p->poin ?></td>
                                <td><?php echo date("Y-m-d H:i:s", strtotime($p->last_update)) ?></td>
                                <td>
                                  <?php if ($p->stats == "A") { ?>
                                    <span class="badge label-success">Complete</span>
                                  <?php } else if ($p->stats == "P") { ?>
                                    <span class="badge label-warning">Pending</span>
                                  <?php } else if ($p->stats == "R") { ?>
                                    <span class="badge label-danger">Canceled</span>
                                  <?php } ?>
                                </td>
                              </tr>
                          <?php
                              $i++;
                            }
                          }
                          ?>
                        </tbody>
                      </table>
                    </div>
                    <div class="tab-pane" id="cancel">
                      <br />
                      <table id="rjcTable" class="table table-hover">
                        <thead>
                          <tr>
                            <th class="text-center" width="35px">#</th>
                            <th width="22%">Keterangan</th>
                            <th width="12%" data-breakpoints="xs sm">Referral code</th>
                            <th data-breakpoints="xs sm">Client & Partner</th>
                            <th width="12%">Poin</th>
                            <th width="12%" data-breakpoints="xs sm">Date</th>
                            <th width="15%" data-breakpoints="xs sm">Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 1;
                          foreach ($poins as $p) {
                            if ($p->stats == "R") {
                          ?>
                              <tr>
                                <td align="center"><?php echo $i ?></td>
                                <td><?php echo $p->judul ?></td>
                                <td><?php echo $p->referral_code ?></td>
                                <td><?php echo $p->employee_name ?></td>
                                <td><?php echo ($p->poin >= 0) ? "+" . $p->poin : $p->poin ?></td>
                                <td><?php echo date("Y-m-d H:i:s", strtotime($p->last_update)) ?></td>
                                <td>
                                  <?php if ($p->stats == "A") { ?>
                                    <span class="badge label-success">Complete</span>
                                  <?php } else if ($p->stats == "P") { ?>
                                    <span class="badge label-warning">Pending</span>
                                  <?php } else if ($p->stats == "R") { ?>
                                    <span class="badge label-danger">Canceled</span>
                                  <?php } ?>
                                </td>
                              </tr>
                          <?php
                              $i++;
                            }
                          }
                          ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
                <!-- <a href="<?php echo base_url(); ?>User/add_user_view"><input type="button" class="form-control" name="addBttn" id="addBttn" value="Add New"></a> -->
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
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/poin.js"></script>
</body>

</html>