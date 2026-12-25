<?php
$tempDate=array();
$tempValue=array();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME ?> | Dashboard</title>
  <?php include "includes/include_js_css.php"; ?>
</head>
<body class="bd-dashboard hold-transition skin-red sidebar-mini">
  <?php include "includes/hidden.php"; ?>
  <div class="wrapper">
    <!-- Header Navbar: style can be found in header.less -->

    <?php require("includes/header.php"); ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php require("includes/navigation.php"); ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <h1>
          Dashboard
        </h1>
        <ol class="breadcrumb pull-right">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Dashboard</li>
        </ol>
        <div style="clear:both"></div>
      </section>

      <!-- Main content -->
      <section class="content">
        <!-- Info boxes -->
        <div class="row">
          <div class="col-md-3 col-sm-6 col-xs-12">
            <a href="#">
              <div class="info-box">
                <span class="info-box-icon bg-aqua"><i class="fa fa-certificate"></i></span>


                <div class="info-box-content">
                  <span class="info-box-text">Requests</span>
                  <span class="info-box-number"><?php echo $cert_count; ?></span>
                </div></a>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-md-3 col-sm-6 col-xs-12">
              <a href="#">
                <div class="info-box">
                  <span class="info-box-icon bg-yellow"><i class="fa fa-asterisk"></i></span>


                  <div class="info-box-content">
                    <span class="info-box-text">New Requests</span>
                    <span class="info-box-number"><?php echo number_format($cert_new); ?></span>
                  </div>
                </a>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->

            <!-- fix for small devices only -->

            <div class="clearfix visible-sm-block"></div>
            <div class="col-md-3 col-sm-6 col-xs-12">
              <a href="#">
                <div class="info-box">
                  <span class="info-box-icon bg-green"><i class="fa fa-check-square-o"></i></span>

                  <div class="info-box-content">
                    <span class="info-box-text">Approved</span>
                    <span class="info-box-number"><?php echo number_format($cert_apv) ?></span>
                  </div>
                  <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
              </div>
            </a>
            <!-- /.col -->
            <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
                <span class="info-box-icon bg-red"><i class="fa fa-remove"></i></span>

                <a href="#">
                  <div class="info-box-content">
                    <span class="info-box-text">Rejected</span>
                    <span class="info-box-number"><?php echo number_format($cert_rejected) ?></span>
                  </div>
                </a>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->

          <?php

          if(isset($_GET['t'])){
            ?>
            <input type="hidden" name="dayAct" id="dayAct" value="<?php echo $_GET['t'] ?>" />
            <?php
          }
          ?>


          <div class="row">
            <div class="col-md-12">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Recapitulation Report</h3>

                  <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                  </div>
                </div>
                  <!-- /.box-header -->
                  <div class="box-body">
                    <div class="row">

                      <form id="productView" action="<?php echo base_url(); ?>home/index" method="GET">
                       <div class="pull-right" style="margin-top:10px;margin-right:18px;">
                        <input type="text" class="date" value="<?php echo $sd ?>" readonly name="sd" id="startDt" placeholder="Start Date" />&nbsp; <strong>s/d</strong> &nbsp; 
                        <input type="text" class="date" value="<?php echo $ed ?>" readonly name="ed" id="endDt" placeholder="End Date" />
                        <div class="btn-group">
                          <div class="form-group">
                            <select name="t" id="t" style="margin-top:10px">
                              <option <?php echo ($param == "day") ? "selected" : ""; ?> value="day">Day</option>
                              <option <?php echo ($param == "month") ? "selected" : ""; ?> value="month">Month</option>
                              <option <?php echo ($param == "year") ? "selected" : ""; ?> value="year">Year</option>
                            </select>
                          </div>

                        </div>
                        <button type="button" id="btfilter" name="btfilter" onclick="doit()">Filter</button>
                      </div>
                      </form>

                      <div class="col-md-8">
                        <p class="text-center">
                          <strong><span id="dayText"><?php if ($this->input->get("t")!==null) {
                            echo ucfirst($this->input->get("t"));
                          }  ?></span></strong>
                        </p>


                        <div class="chart">
                          

                          <!-- Sales Chart Canvas -->
                          <div id="chartsa" style="min-width: 310px; height: 400px; margin: 0 auto"></div>

                        </div>
                        <!-- /.chart-responsive -->
                      </div>
                      <!-- /.col -->
                      <div class="col-md-4">
                        <p class="text-center">
                          <strong>Current Completion</strong>
                        </p>

                        <div class="progress-group">
                          <span class="progress-text">Total Requests</span>
                          <span class="progress-number"><b><?php echo number_format($cert_count) ?></b>/<?php echo number_format($cert_count) ?></span>

                          <div class="progress sm">
                            <?php 

                            $total= $cert_count / $cert_count * 100; 
                            if ($total>=100) {
                             $total='100';
                           }
                           else if ($total < 0) {
                             $total = '0';
                           } ?>
                           <div class="progress-bar progress-bar-aqua" style="width: <?php echo $total ?>%"></div>
                         </div>
                       </div>
                       <!-- /.progress-group -->
                       <div class="progress-group">
                        <span class="progress-text">New Requests</span>
                        <span class="progress-number"><b><?php echo number_format($cert_new) ?></b>/<?php echo number_format($cert_count) ?></span>

                        <div class="progress sm">
                          <?php $total=($cert_new/$cert_count)*100;
                          if ($total>=100) {
                           $total='100';
                         }
                         else if ($total < 0) {
                           $total = '0';
                         } ?>
                         <div class="progress-bar progress-bar-yellow" style="width: <?php echo $total ?>%"></div>
                       </div>
                     </div>
                       <!-- /.progress-group -->
                       <div class="progress-group">
                        <span class="progress-text">On Progress Requests</span>
                        <span class="progress-number"><b><?php echo number_format($cert_pending) ?></b>/<?php echo number_format($cert_count) ?></span>

                        <div class="progress sm">
                          <?php $total=($cert_pending/$cert_count)*100;
                          if ($total>=100) {
                           $total='100';
                         }
                         else if ($total < 0) {
                           $total = '0';
                         } ?>
                         <div class="progress-bar progress-bar-blue" style="width: <?php echo $total ?>%"></div>
                       </div>
                     </div>
                   <!-- /.progress-group -->
                   <div class="progress-group">
                    <span class="progress-text">Approved Requests</span>
                    <span class="progress-number"><b><?php echo number_format($cert_apv) ?></b>/<?php echo number_format($cert_count) ?></span>

                    <div class="progress sm">
                      <?php $total=($cert_apv/$cert_count)*100;
                      if ($total>=100) {
                       $total='100';
                     }
                     else if ($total < 0) {
                       $total = '0';
                     } ?>
                     <div class="progress-bar progress-bar-green" style="width: <?php echo $total ?>%"></div>
                   </div>
                 </div>
                 <!-- /.progress-group -->
                 <div class="progress-group">
                    <span class="progress-text">Rejected Requests</span>
                    <span class="progress-number"><b><?php echo number_format($cert_rejected) ?></b>/<?php echo number_format($cert_count) ?></span>

                    <div class="progress sm">
                      <?php $total=($cert_rejected/$cert_count)*100;
                      if ($total>=100) {
                       $total='100';
                     }
                     else if ($total < 0) {
                       $total = '0';
                     } ?>
                     <div class="progress-bar progress-bar-red" style="width: <?php echo $total ?>%"></div>
                   </div>
                 </div>
                 <!-- /.progress-group -->
               </div>
               <!-- /.col -->


               

             </div>
             <!-- /.row -->
           </div>
           <!-- ./box-body -->
        </div>
        <!-- /.box -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->

    <!-- Main row -->
    <div class="row">
      <!-- Left col -->
      <div class="col-md-8">
        <!-- TABLE: LATEST ORDERS -->
        <div class="box box-info">
          <div class="box-header with-border">
            <h3 class="box-title">On Progress Activation Process</h3>

            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
              </button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
            </div>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <div class="table-responsive">
              <table class="table no-margin">
                <thead>
                  <tr>
                    <th>Lembaga Pengguna</th>
                    <th>Tgl Requests</th>
                    <th>No. Permintaan</th>
                    <th style="text-align:center">Judul Permintaan</th>
                    <th style="text-align:center">Jml Mesin</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if (count($unfinish_certif)==0) {
                  ?>
                      <tr>
                        <td colspan="5" align="center">[Tidak ada data]</td>
                      </tr>
                  <?php
                  }
                  else{
                    foreach ($unfinish_certif as $value) {
                      ?>
                      <tr>
                        <td><?php echo $value->employee_name; ?></a></td>
                        <td><?php echo date('d M Y H:i', strtotime($value->request_date)); ?></td>
                        <td><?php echo $value->request_no; ?></td>
                        <td><?php echo $value->request_title; ?></td>
                        <td align="center"><?php echo $value->jml_mesin; ?></td>
                      </tr>
                      <?php
                    }
                  }
                  ?>
                </tbody>
              </table>
            </div>
            <!-- /.table-responsive -->
          </div>
          <!-- /.box-body -->
          <div class="box-footer clearfix">
          </div>
          <!-- /.box-footer -->
        </div>
        <!-- /.box -->
      </div>
      <!-- /.col -->

      <div class="col-md-4">

        <div class="box box-default">
          <div class="box-header with-border">
            <h3 class="box-title">On Progress (Pengguna)</h3>

            <div class="box-tools pull-right">
              <span class="label label-success"><?php echo count($group); ?> data</span>
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
              </button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i>
              </button>
            </div>
          </div>
          <!-- /.box-header -->
              <div class="box-body no-padding">
                <div class="table-responsive">
                  <table class="table no-margin">
                    <tbody>
                      <?php
                      if (count($group)==0) {
                        ?>
                        <tr>
                          <td align="center">[Tidak ada data]</td>
                        </tr>
                      <?php 
                      }
                      else{
                        $i = 1;
                        foreach ($group as $key => $value) {
                          if ($i > 6) break;
                          ?>
                          <tr>
                            <td><span class="fa fa-fort-awesome"></span> &nbsp; <strong><?php echo $value->employee_name ?> - (<?php echo $value->request_title; ?>)</strong></td>
                          </tr>
                          <?php
                          $i++;
                        }
                      }
                      
                      ?>
                    </tbody>
                  </table>
                </div>
                <!-- /.users-list -->
              </div>
              <!-- /.box-body -->
              <div class="box-footer text-center">
                <a href="<?php echo base_url(); ?>member" class="uppercase">Lihat selengkapnya</a>
              </div>
              <!-- /.box-footer -->
        </div>
        <!-- /.box -->

      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php include "includes/footer.php"; ?>
<!-- Control Sidebar -->

<!-- /.control-sidebar -->
<div class="control-sidebar-bg"></div>
</div>
<script src="<?php echo base_url(); ?>dist/js/home.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=REDACTED_GOOGLE_API_KEY&callback=initMap"
async defer></script>
</body>
</html>
