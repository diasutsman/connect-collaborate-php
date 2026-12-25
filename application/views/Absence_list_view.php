<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Attendance List</title>
    <?php include "includes/include_js_css.php"; ?>

    <style>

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
  </style>
</head>

<body class="bd-absence hold-transition sidebar-mini bd-gray">
    <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
    <div class="wrapper">

        <!-- Header Navbar: style can be found in header.less -->
        <?php require("includes/header.php") ?>

        <!-- Left side column. contains the logo and sidebar -->
        <?php require("includes/navigation.php") ?>
        <div class="content-wrapper">
            <section class="content-header">
                <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
                    Attendance List
                </h1>
            </section>

            <form id="productView" method="POST" action="<?php echo base_url() ?>User">
                <section class="content">


                    <div class="row" style="margin-top: 20px">
                        <div class="col-xs-12">
                            <div class="box-body overflow-x-auto" style="background: #fff">
                                <br />
                                <table id="histTable" class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-center" width="35px">#</th>
                                            <th width="140px">Attendace Date</th>
                                            <th width="270px">Location</th>
                                            <th width="110px" data-breakpoints="xs sm">City</th>
                                            <th width="110px" data-breakpoints="xs">Country</th>
                                            <th width="80px" data-breakpoints="xs">Foto</th>
                                            <th data-breakpoints="xs sm">Keterangan</th>
                                            <th width="70px" data-breakpoints="xs sm">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        foreach ($attendance as $r) {
                                        ?>
                                            <tr>
                                                <td align="center"><?php echo $i ?></td>
                                                <td><?php echo date("Y-m-d H:i:s", strtotime($r->attendanceDt)) ?></td>
                                                <td><?php echo $r->location ?></td>
                                                <td><?php echo $r->city ?></td>
                                                <td><?php echo $r->country ?></td>
                                                <td>
                                                <?php if ($r->photo != "") { ?>
                                                  <a href="<?php echo base_url() ?>uploads/attachment/<?php echo $r->photo ?>" target="_blank">View Photo..</a>
                                                <?php } else { ?>
                                                  -
                                                <?php } ?>
                                                </td>
                                                <td><?php echo $r->keterangan ?></td>
                                                <td>
                                                    <!-- Single button -->
                                                    <div class="btn-group">
                                                        <button style="background-color: #E7E7E7;border-radius: 12px" type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <b>Action</b> <span class="caret"></span>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                            <a href="https://www.google.com/maps?q=<?php echo $r->latitude ?>,<?php echo $r->langitude ?>" target="_blank">
                                                                View Location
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
    </div>
    <!-- ./wrapper -->
    <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/attendance.js"></script>
    <script>
        $(document).ready(function() {
            $('.dropdown-toggle').dropdown();
        });
    </script>
</body>

</html>