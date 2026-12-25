<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Poin</title>
  <?php include "includes/include_js_css.php"; ?>

  <style>
  /* Base state for .custom-col */
  /*.custom-col {
    width: 84% !important;
  }*/

  /* For larger screens */
 /* @media (max-width: 1024px) {
    .custom-col {
      width: 80% !important;
    }
  }*/

  /*@media (max-width: 820px) {
    .custom-col {
        width: 70% !important;
    }
  }*/

  /* For small screens */
  @media (max-width: 768px) {
    .overflow-x-auto {
      overflow-x: auto;
    }

    .custom-col {
      width: 100% !important;
    }
  }
</style>

</head>

<body class="bd-referral hold-transition sidebar-mini bd-gray">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <div class="wrapper">

    <!-- Header Navbar: style can be found in header.less -->
    <?php require("includes/header.php") ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php require("includes/navigation.php") ?>
    <div class="content-wrapper">
      <section class="content-header">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Jumlah Referral
        </h1>
      </section>

      <form id="productView" method="POST" action="<?php echo base_url() ?>User">
        <section class="content">
          <?php
            $refTotal = is_array($poins) ? count($poins) : 0;
            $refCheckfin = 0;
            $refPolicy = 0;
            if (is_array($poins)) {
              foreach ($poins as $rp) {
                if (isset($rp->referral_type) && $rp->referral_type === 'checkfin') $refCheckfin++;
                elseif (isset($rp->referral_type) && $rp->referral_type === 'policyrvw') $refPolicy++;
              }
            }
          ?>
          <div class="cc-sec-mobile-only cc-ref-kpi-strip" aria-label="Ringkasan Referral">
            <div class="cc-ref-kpi-card is-primary">
              <div class="cc-ref-kpi-val"><?php echo $refTotal; ?></div>
              <div class="cc-ref-kpi-lbl">Total Referral</div>
            </div>
            <div class="cc-ref-kpi-card">
              <div class="cc-ref-kpi-val"><?php echo $refCheckfin; ?></div>
              <div class="cc-ref-kpi-lbl">Cek Finansial</div>
            </div>
            <div class="cc-ref-kpi-card">
              <div class="cc-ref-kpi-val"><?php echo $refPolicy; ?></div>
              <div class="cc-ref-kpi-lbl">Polis Review</div>
            </div>
          </div>
          <div class="row" style="margin-top: 10px">
            <div class="col-xs-12 custom-col">
              <div class="box-body" style="background: #fff">
                <div class="nav-tabs-custom overflow-x-auto">
                  <ul class="nav nav-tabs">
                    <li class="active"><a href="#overall" data-toggle="tab">All</a></li>
                    <li><a href="#checkfin" data-toggle="tab">Cek Finansial</a></li>
                    <li><a href="#policyrvw" data-toggle="tab">Polis Review</a></li>
                  </ul>
                  <div class="tab-content">
                    <div class="tab-pane active" id="overall">
                      <br />
                      <table id="histTable" class="table table-hover">
                        <thead>
                          <tr>
                            <th class="text-center" width="35px">#</th>
                            <th data-breakpoints="xs sm" width="22%">Link Url</th>
                            <th width="12%">Referral code</th>
                            <th>Client & Partner</th>
                            <th width="12%" data-breakpoints="xs sm">Position</th>
                            <th width="12%" data-breakpoints="xs sm">Date</th>
                            <th width="15%" data-breakpoints="xs sm">Referral Type</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 1;
                          foreach ($poins as $p) {
                          ?>
                            <tr>
                              <td align="center"><?php echo $i ?></td>
                              <td style="word-break: break-all;"><a href="<?php echo $p->linkUrl ?>" target="_blank"><?php echo $p->linkUrl ?></a></td>
                              <td><?php echo $p->referral_code ?></td>
                              <td><?php echo $p->employee_name ?></td>
                              <td><?php echo $p->Position ?></td>
                              <td><?php echo date("Y-m-d H:i:s", strtotime($p->last_update)) ?></td>
                              <td>
                                <?php if ($p->referral_type == "checkfin") { ?>
                                  <span class="badge label-success">Financial Checkup</span>
                                <?php } else if ($p->referral_type == "policyrvw") { ?>
                                  <span class="badge label-warning">Policy Review</span>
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
                    <div class="tab-pane" id="checkfin">
                      <br />
                      <table id="finTable" class="table table-hover">
                        <thead>
                          <tr>
                            <th class="text-center" width="35px">#</th>
                            <th data-breakpoints="xs sm" width="22%">Link Url</th>
                            <th width="12%">Referral code</th>
                            <th>Client & Partner</th>
                            <th width="12%" data-breakpoints="xs sm">Position</th>
                            <th width="12%" data-breakpoints="xs sm">Date</th>
                            <th width="15%" data-breakpoints="xs sm">Referral Type</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 1;
                          foreach ($poins as $p) {
                            if ($p->referral_type == "checkfin") {
                          ?>
                              <tr>
                                <td align="center"><?php echo $i ?></td>
                                <td style="word-break: break-all;"><a href="<?php echo $p->linkUrl ?>" target="_blank"><?php echo $p->linkUrl ?></a></td>
                                <td><?php echo $p->referral_code ?></td>
                                <td><?php echo $p->employee_name ?></td>
                                <td><?php echo $p->Position ?></td>
                                <td><?php echo date("Y-m-d H:i:s", strtotime($p->last_update)) ?></td>
                                <td>
                                  <?php if ($p->referral_type == "checkfin") { ?>
                                    <span class="badge label-success">Financial Checkup</span>
                                  <?php } else if ($p->referral_type == "policyrvw") { ?>
                                    <span class="badge label-warning">Policy Review</span>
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
                    <div class="tab-pane" id="policyrvw">
                      <br />
                      <table id="polTable" class="table table-hover">
                        <thead>
                          <tr>
                            <th class="text-center" width="35px">#</th>
                            <th width="12%" data-breakpoints="xs sm" width="22%">Link Url</th>
                            <th width="12%">Referral code</th>
                            <th data-breakpoints="xs">Client & Partner</th>
                            <th>Position</th>
                            <th width="12%" data-breakpoints="xs sm">Date</th>
                            <th width="15%" data-breakpoints="xs sm">Referral Type</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 1;
                          foreach ($poins as $p) {
                            if ($p->referral_type == "policyrvw") {
                          ?>
                              <tr>
                                <td align="center"><?php echo $i ?></td>
                                <td style="word-break: break-all;"><a href="<?php echo $p->linkUrl ?>" target="_blank"><?php echo $p->linkUrl ?></a></td>
                                <td><?php echo $p->referral_code ?></td>
                                <td><?php echo $p->employee_name ?></td>
                                <td><?php echo $p->Position ?></td>
                                <td><?php echo date("Y-m-d H:i:s", strtotime($p->last_update)) ?></td>
                                <td>
                                  <?php if ($p->referral_type == "checkfin") { ?>
                                    <span class="badge label-success">Financial Checkup</span>
                                  <?php } else if ($p->referral_type == "policyrvw") { ?>
                                    <span class="badge label-warning">Policy Review</span>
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
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/referral.js"></script>
</body>

</html>