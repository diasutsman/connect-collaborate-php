<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Client Dashboard</title>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    @media (max-width: 1366px) {
      .overflow-auto {
        overflow: auto;
      }

      .overflow-x-auto {
        overflow-x: auto;
      }

      .modal-viewdet .row {
        margin-bottom: 20px;
      }
    }

    @media (max-width: 1367px) {
      .overflow-auto {
        overflow: auto;
      }

      .overflow-x-auto {
        overflow-x: auto;
      }

      .modal-viewdet .row {
        margin-bottom: 20px;
      }

      .col-xs-12 {
        width: 100%;
      }
    }

    @media (max-width: 1024px) {
      .overflow-auto {
        overflow: auto;
      }

      .overflow-x-auto {
        overflow-x: auto;
      }

      .modal-viewdet .row {
        margin-bottom: 20px;
      }

      .col-xs-12 {
        width: 100%;
      }
    }

    @media (max-width: 768px) {
      .overflow-auto {
        overflow: auto;
      }

      .overflow-x-auto {
        overflow-x: auto;
      }

      .modal-viewdet .row {
        margin-bottom: 20px;
      }
    }

    @media (max-width: 440px) {
      .overflow-auto {
        overflow: auto;
      }

      .overflow-x-auto {
        overflow-x: auto;
      }

      .modal-viewdet .row {
        margin-bottom: 20px;
      }

      .col-xs-12 {
        width: 100%;
      }
    }
  </style>
</head>

<body class="bd-client hold-transition sidebar-mini bd-gray">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <div class="wrapper">

    <!-- Header Navbar: style can be found in header.less -->
    <?php require("includes/header.php") ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php require("includes/navigation.php") ?>
    <div class="content-wrapper">
      <section class="content-header">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Client Dashboard
        </h1>
      </section>

      <form id="productView" method="POST" action="<?php echo base_url() ?>User">
        <section class="content">


          <div class="row" style="margin-top: 20px;">
            <div class="col-xs-12">
              <div class="box-body overflow-x-auto" style="background: #fff">
                <br />
                <table id="histTable" class="table table-hover">
                  <thead>
                    <tr>
                      <th class="text-center" width="35px">#</th>
                      <th width="12%">Referral Code</th>
                      <th width="100px">Client</th>
                      <th width="100px" data-breakpoints="xs sm">Email</th>
                      <th width="90px" data-breakpoints="xs">Address</th>
                      <th width="15%" data-breakpoints="xs sm">Phone</th>
                      <th width="80px" data-breakpoints="xs sm">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 1;
                    foreach ($clients as $r) {
                    ?>
                      <tr>
                        <td align="center"><?php echo $i ?></td>
                        <td><?php echo $r->referral_code ?></td>
                        <td><?php echo $r->employee_name ?></td>
                        <td><?php echo $r->Email ?></td>
                        <td><?php echo $r->Address ?></td>
                        <td><?php echo $r->Phone ?></td>
                        <td>
                          <!-- Single button -->
                          <div class="btn-group">
                            <button style="background-color: #E7E7E7;border-radius: 12px" type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <b>Action</b> <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                              <li>
                                <a style="color: #C40000;" class="btTukar" data-title="Client" data-address="<?php echo $r->Address ?>" data-phone="<?php echo $r->Phone ?>" data-email="<?php echo $r->Email ?>" data-id="<?php echo $r->userID ?>" data-img="<?php echo $r->Photo ?>" data-nama="<?php echo $r->employee_name ?>" href="#">
                                  View Detail
                                </a>
                              </li>

                            </ul>
                          </div>
                        </td>

                      </tr>
                    <?php
                      $i++;
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </section>
      </form>
    </div>

    <?php include "includes/footer.php";
    ?>
    <?php include "includes/reason-dialog.php"; ?>
    <?php include "includes/viewdet-dialog.php"; ?>
  </div>
  <!-- ./wrapper -->
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/client.js"></script>
  <script>
    $(document).ready(function() {
      $('.dropdown-toggle').dropdown();
    });
  </script>
</body>

</html>