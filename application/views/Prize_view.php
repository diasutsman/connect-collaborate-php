<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Tukar Hadiah</title>
  <?php include "includes/include_js_css.php"; ?>
  <style>
    .backgroundpoin {
      width: 100%;
      max-width: 515px;
      min-height: 81px;
      border-radius: 15px;
      background: #C40000
    }

    .scroll-container {
      width: 100%;
      padding: 10px 24px
    }

    @media (max-width: 1024px) {

      .col-xs-12 {
        width: 100% !important;
      }

     
    }

    @media (max-width: 820px) {
      .scroll-container {
        width: 100% !important;
        padding: 10px 12px;
      }

      .col-xs-12 {
        width: 100% !important;
      }
    }

    @media (max-width: 768px) {
      .backgroundpoin {
        width: 100%;
        max-width: 100%;
        min-height: 81px;
        border-radius: 15px;
        background: #C40000
      }

      .overflow-auto {
        overflow: visible;
      }

      .overflow-x-auto {
        overflow-x: auto;
      }
    }

    @media (max-width: 440px) {
      .backgroundpoin {
        width: 100%;
        min-height: 81px;
        border-radius: 15px;
        opacity: 0px;
        background: #C40000
      }

      .overflow-auto {
        overflow: visible;
      }

      .overflow-x-auto {
        overflow-x: auto;
      }

      .scroll-container {
      width: 100% !important;
      padding: 10px 24px
    }

      .col-xs-12 {
        width: 100% !important;
      }
    }
    
  </style>
</head>

<body class="bd-hadiah hold-transition sidebar-mini bd-gray">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <div class="wrapper">

    <!-- Header Navbar: style can be found in header.less -->
    <?php require("includes/header.php") ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php require("includes/navigation.php") ?>
    <div class="content-wrapper">
      <section class="content-header">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Daftar penukaran hadiah
        </h1>
      </section>

      <form id="productView" method="POST" action="<?php echo base_url() ?>User">
        <section class="content">
          <div class="row" style="padding:12px 24px">
            <div class="backgroundpoin">
              <div class="col-md-8" style="font-size: 15px;padding:32px 36px;font-weight: 700;line-height: 19px;color:#fff">
                Your points
              </div>
              <div class="col-md-4" style="font-size: 50px;text-align:right;padding:10px 32px 10px 6px;font-weight: 700;line-height: 61px;color:#fff">
                <?php echo number_format($users->tmp_poin) ?>
              </div>
            </div>
          </div>
          <div class="row overflow-auto">
            <div class="scroll-container" style="">
              <div style="width: <?php echo sizeof($hadiahs) * 220 ?>px">
                <?php foreach ($hadiahs as $h) { ?>
                  <div class="pull-left" style="width: 200px;margin-right: 20px">
                    <img src="<?php echo base_url() ?>uploads/hadiah/<?php echo $h->hadiahImg ?>" height="198px" />
                    <p style="font-family: Montserrat;margin-top:16px;text-align:center;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo $h->hadiahNm ?></p>
                    <p style="font-family: Montserrat;text-align:center;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo number_format($h->req_poin) ?> Poin</p>
                    <center><button type="button" class="icon btTukar" data-id="<?php echo $h->hadiahID ?>" data-img="<?php echo $h->hadiahImg ?>" data-title="<?php echo $h->hadiahNm ?>" data-desc="<?php echo $h->shortDesc ?>" style="padding:6px 15px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px">Tukar poin</button></center>
                  </div>
                <?php } ?>
              </div>
            </div>
          </div>

          <div class="row" style="margin-top: 20px">
            <div class="col-xs-12">
              <div class="box-body" style="background: #fff">
                <div class="nav-tabs-custom overflow-x-auto">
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
                            <th>Hadiah</th>
                            <th width="12%">Poin</th>
                            <th width="90px" data-breakpoints="xs sm">Jumlah</th>
                            <th width="13%" data-breakpoints="xs sm">Total Poin</th>
                            <th width="15%" data-breakpoints="xs sm">Date</th>
                            <th width="15%" data-breakpoints="xs sm">Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 1;
                          foreach ($requests as $r) {
                          ?>
                            <tr>
                              <td align="center"><?php echo $i ?></td>
                              <td><?php echo $r->hadiahNm ?></td>
                              <td><?php echo number_format($r->req_poin) ?> Poin</td>
                              <td><?php echo $r->qty ?></td>
                              <td><?php echo number_format($r->req_poin * $r->qty) ?> Poin</td>
                              <td><?php echo date("d/m/Y H:i", strtotime($r->requestDt)) ?></td>
                              <td>
                                <?php if ($r->stats == "A") { ?>
                                  <span class="badge label-success">Complete</span>
                                <?php } else if ($r->stats == "P") { ?>
                                  <span class="badge label-warning">Pending</span>
                                <?php } else if ($r->stats == "R") { ?>
                                  <span class="badge label-danger">Rejected <a href="javascript:void(0)" class="btViewReason" data-reason="<?php echo $r->reason ?>">(View Reason..)</a></span>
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
                            <th>Hadiah</th>
                            <th width="12%">Poin</th>
                            <th width="90px" data-breakpoints="xs sm">Jumlah</th>
                            <th width="13%" data-breakpoints="xs sm">Total Poin</th>
                            <th width="15%" data-breakpoints="xs sm">Date</th>
                            <th width="15%" data-breakpoints="xs sm">Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 1;
                          foreach ($requests as $r) {
                            if ($r->stats == "A") {
                          ?>
                              <tr>
                                <td align="center"><?php echo $i ?></td>
                                <td><?php echo $r->hadiahNm ?></td>
                                <td><?php echo number_format($r->req_poin) ?> Poin</td>
                                <td><?php echo $r->qty ?></td>
                                <td><?php echo number_format($r->req_poin * $r->qty) ?> Poin</td>
                                <td><?php echo date("d/m/Y H:i", strtotime($r->requestDt)) ?></td>
                                <td>
                                  <?php if ($r->stats == "A") { ?>
                                    <span class="badge label-success">Complete</span>
                                  <?php } else if ($r->stats == "P") { ?>
                                    <span class="badge label-warning">Pending</span>
                                  <?php } else if ($r->stats == "R") { ?>
                                    <span class="badge label-danger">Rejected <a href="javascript:void(0)" class="btViewReason" data-reason="<?php echo $r->reason ?>">(View Reason..)</a></span>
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
                            <th>Hadiah</th>
                            <th width="12%">Poin</th>
                            <th width="90px" data-breakpoints="xs sm">Jumlah</th>
                            <th width="13%" data-breakpoints="xs sm">Total Poin</th>
                            <th width="15%" data-breakpoints="xs sm">Date</th>
                            <th width="15%" data-breakpoints="xs sm">Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 1;
                          foreach ($requests as $r) {
                            if ($r->stats == "P") {
                          ?>
                              <tr>
                                <td align="center"><?php echo $i ?></td>
                                <td><?php echo $r->hadiahNm ?></td>
                                <td><?php echo number_format($r->req_poin) ?> Poin</td>
                                <td><?php echo $r->qty ?></td>
                                <td><?php echo number_format($r->req_poin * $r->qty) ?> Poin</td>
                                <td><?php echo date("d/m/Y H:i", strtotime($r->requestDt)) ?></td>
                                <td>
                                  <?php if ($r->stats == "A") { ?>
                                    <span class="badge label-success">Complete</span>
                                  <?php } else if ($r->stats == "P") { ?>
                                    <span class="badge label-warning">Pending</span>
                                  <?php } else if ($r->stats == "R") { ?>
                                    <span class="badge label-danger">Rejected <a href="javascript:void(0)" class="btViewReason" data-reason="<?php echo $r->reason ?>">(View Reason..)</a></span>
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
                            <th>Hadiah</th>
                            <th width="12%">Poin</th>
                            <th width="90px" data-breakpoints="xs sm">Jumlah</th>
                            <th width="13%" data-breakpoints="xs sm">Total Poin</th>
                            <th width="15%" data-breakpoints="xs sm">Date</th>
                            <th width="15%" data-breakpoints="xs sm">Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 1;
                          foreach ($requests as $r) {
                            if ($r->stats == "R") {
                          ?>
                              <tr>
                                <td align="center"><?php echo $i ?></td>
                                <td><?php echo $r->hadiahNm ?></td>
                                <td><?php echo number_format($r->req_poin) ?> Poin</td>
                                <td><?php echo $r->qty ?></td>
                                <td><?php echo number_format($r->req_poin * $r->qty) ?> Poin</td>
                                <td><?php echo date("d/m/Y H:i", strtotime($r->requestDt)) ?></td>
                                <td>
                                  <?php if ($r->stats == "A") { ?>
                                    <span class="badge label-success">Complete</span>
                                  <?php } else if ($r->stats == "P") { ?>
                                    <span class="badge label-warning">Pending</span>
                                  <?php } else if ($r->stats == "R") { ?>
                                    <span class="badge label-danger">Rejected <a href="javascript:void(0)" class="btViewReason" data-reason="<?php echo $r->reason ?>">(View Reason..)</a></span>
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
    <?php include "includes/reason-dialog.php"; ?>
    <?php include "includes/tukar-dialog.php"; ?>
  </div>
  <!-- ./wrapper -->
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/prize.js"></script>
</body>

</html>