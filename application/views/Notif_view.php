<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Notifications</title>
  <?php include "includes/include_js_css.php"; ?>
</head>

<body class="bd-notif hold-transition sidebar-mini bd-gray">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <div class="wrapper">

    <!-- Header Navbar: style can be found in header.less -->
    <?php require("includes/header.php") ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php require("includes/navigation.php") ?>
    <div class="content-wrapper cw-notif">
      <section class="content-header desktop">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Notifications
        </h1>
      </section>

      <form id="productView" method="POST" action="<?php echo base_url() ?>User">
        <section class="content">

          <div class="row">
            <div class="col-xs-12">
            <div class="box-body">
              <div class="nav-tabs-custom" style="margin-top: 25px;">
                <ul class="nav nav-tabs">
                  <li class="active"><a href="#overall" data-toggle="tab">Overall (<?php echo sizeof($notifs) ?>)</a></li>
                  <li><a href="#unread" data-toggle="tab">Unread (<?php echo $unread ?>)</a></li>
                  <li><a href="#read" data-toggle="tab">Read (<?php echo $read ?>)</a></li>
                </ul>
                <div class="tab-content">
                  <div class="tab-pane active" id="overall">
                    <br/>
                    <table id="histTable" class="table table-hover">
                      <thead>
                        <tr>
                          <th class="text-center" width="35px">#</th>
                          <th width="12%" data-breakpoints="xs sm">Date</th>
                          <th>Keterangan</th>
                          <th width="15%" data-breakpoints="xs">From</th>                          
                          <th width="15%" data-breakpoints="xs sm">Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $i = 1;
                        foreach ($notifs as $p) {
                        ?>
                            <tr>
                              <td align="center"><?php echo $i ?></td>
                              <td><?php echo date("Y-m-d H:i:s", strtotime($p->notifDt)) ?></td>
                              <td><?php echo $p->notifTitle ?></td>
                              <td><?php echo $p->employee_name ?></td>                              
                              <td>
                                <?php if ($p->notifRead == 1) { ?>
                                  <span class="badge label-success">Read</span>
                                <?php } else if ($p->notifRead == 0) { ?>
                                  <span class="badge label-danger">Unread</span>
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
                  <div class="tab-pane" id="unread">
                    <br/>
                    <table id="unreadTable" class="table table-hover">
                      <thead>
                        <tr>
                          <th class="text-center" width="35px">#</th>
                          <th width="12%" data-breakpoints="xs sm">Date</th>
                          <th>Keterangan</th>
                          <th width="15%" data-breakpoints="xs">From</th>                          
                          <th width="15%" data-breakpoints="xs sm">Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $i = 1;
                        foreach ($notifs as $p) {
                          if ($p->notifRead == 0) {
                        ?>
                            <tr>
                              <td align="center"><?php echo $i ?></td>
                              <td><?php echo date("Y-m-d H:i:s", strtotime($p->notifDt)) ?></td>
                              <td><?php echo $p->notifTitle ?></td>
                              <td><?php echo $p->employee_name ?></td>                              
                              <td>
                                <?php if ($p->notifRead == 1) { ?>
                                  <span class="badge label-success">Read</span>
                                <?php } else if ($p->notifRead == 0) { ?>
                                  <span class="badge label-danger">Unread</span>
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
                  <div class="tab-pane" id="read">
                    <br/>
                    <table id="readTable" class="table table-hover">
                      <thead>
                        <tr>
                          <th class="text-center" width="35px">#</th>
                          <th width="12%" data-breakpoints="xs sm">Date</th>
                          <th>Keterangan</th>
                          <th width="15%" data-breakpoints="xs">From</th>                          
                          <th width="15%" data-breakpoints="xs sm">Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $i = 1;
                        foreach ($notifs as $p) {
                          if ($p->notifRead == 1) {
                        ?>
                            <tr>
                              <td align="center"><?php echo $i ?></td>
                              <td><?php echo date("Y-m-d H:i:s", strtotime($p->notifDt)) ?></td>
                              <td><?php echo $p->notifTitle ?></td>
                              <td><?php echo $p->employee_name ?></td>                              
                              <td>
                                <?php if ($p->notifRead == 1) { ?>
                                  <span class="badge label-success">Read</span>
                                <?php } else if ($p->notifRead == 0) { ?>
                                  <span class="badge label-danger">Unread</span>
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

    <?php include "includes/footer.php"; ?>
  </div>
  <!-- ./wrapper -->
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/notif.js"></script>
</body>

</html>