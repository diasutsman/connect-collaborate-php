<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Partnership Dashboard</title>
    <?php include "includes/include_js_css.php"; ?>

    <style>

    @media (max-width: 768px) {
      .overflow-auto {
        overflow: auto;
      }

      .overflow-x-auto {
        overflow-x: auto;
      }
    }
  </style>
</head>

<body class="bd-partdash hold-transition sidebar-mini bd-gray">
    <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
    <div class="wrapper">

        <!-- Header Navbar: style can be found in header.less -->
        <?php require("includes/header.php") ?>

        <!-- Left side column. contains the logo and sidebar -->
        <?php require("includes/navigation.php") ?>
        <div class="content-wrapper">
            <section class="content-header">
                <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
                    Partnership Dashboard
                </h1>
            </section>

            <form id="productView" method="POST" action="<?php echo base_url() ?>User">
                <section class="content">


                    <div class="row" style="margin-top: 20px">
                        <div class="col-xs-12">
                            <div class="box-body overflow-x-auto" style="background: #fff">
                                <div class="nav-tabs-custom">
                                    <div style="overflow-x: auto;overflow-y: hidden">
                                        <ul class="nav nav-tabs" style="width: 400px">
                                            <li class="active"><a href="#overall" data-toggle="tab">On Progress</a></li>
                                            <li><a href="#complete" data-toggle="tab">Approved</a></li>
                                            <li><a href="#pending" data-toggle="tab">Rejected</a></li>
                                        </ul>
                                    </div>
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="overall">
                                            <br />
                                            <table id="histTable" class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" width="35px">#</th>
                                                        <th width="12%">Referral Code</th>
                                                        <th width="100px">Client</th>
                                                        <th width="100px" data-breakpoints="xs sm">Email</th>
                                                        <th width="100px" data-breakpoints="xs sm">Status</th>
                                                        <th width="100px" data-breakpoints="xs sm">Date</th>
                                                        <th width="15%" data-breakpoints="xs sm">Action</th>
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
                                                            <td>
                                                                <?php if ($r->stats == "A") { ?>
                                                                    <span class="badge label-success">Complete</span>
                                                                <?php } else if ($r->stats == "P") { ?>
                                                                    <span class="badge label-warning">Pending</span>
                                                                <?php } else if ($r->stats == "N") { ?>
                                                                    <span class="badge label-default">New</span>
                                                                <?php } else if ($r->stats == "R") { ?>
                                                                    <span class="badge label-danger">Rejected <a href="javascript:void(0)" class="btViewReason" data-reason="<?php echo $r->reason ?>">(View Reason..)</a></span>
                                                                <?php } ?>
                                                            </td>
                                                            <td><?php echo $r->last_update ?></td>
                                                            <td>
                                                                <!-- Single button -->
                                                                <div class="btn-group">
                                                                    <button style="background-color: #E7E7E7;border-radius: 12px" type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        Action <span class="caret"></span>
                                                                    </button>
                                                                    <ul class="dropdown-menu">
                                                                        <li>
                                                                            <a style="color: #C40000;" class="btTukar" data-address="<?php echo $r->Address ?>" data-phone="<?php echo $r->Phone ?>" data-email="<?php echo $r->Email ?>" data-id="<?php echo $r->userID ?>" data-img="<?php echo $r->Photo ?>" data-nama="<?php echo $r->employee_name ?>" data-kode="<?php echo $r->kode_agent ?>" data-tglaaji="<?php echo $r->tgl_aaji ?>" data-tglkeluar="<?php echo $r->tgl_keluar ?>" data-tgljoin="<?php echo $r->tgl_bergabung ?>" data-fileaaji="<?php echo $r->file_aaji ?>" data-filepruforce="<?php echo $r->file_pruforce ?>" 
                                                                            data- href="#">
                                                                                View Detail
                                                                            </a>
                                                                        </li>
                                                                        <?php if ($r->stats == "N") { ?>
                                                                            <li>
                                                                                <a href="<?php echo base_url() ?>Partner/form?user=<?php echo $r->userID ?>&req=<?php echo $r->requestID ?>">
                                                                                    Submit Form
                                                                                </a>
                                                                            </li>
                                                                        <?php } ?>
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
                                        <div class="tab-pane" id="complete">
                                        <br />
                                            <table id="apvTable" class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" width="35px">#</th>
                                                        <th width="12%">Referral Code</th>
                                                        <th width="100px">Client</th>
                                                        <th width="100px" data-breakpoints="xs sm">Email</th>
                                                        <th width="100px" data-breakpoints="xs sm">Status</th>
                                                        <th width="100px" data-breakpoints="xs sm">Date</th>
                                                        <th width="15%" data-breakpoints="xs sm">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $i = 1;
                                                    foreach ($clients2 as $r) {
                                                    ?>
                                                        <tr>
                                                            <td align="center"><?php echo $i ?></td>
                                                            <td><?php echo $r->referral_code ?></td>
                                                            <td><?php echo $r->employee_name ?></td>
                                                            <td><?php echo $r->Email ?></td>
                                                            <td>
                                                                <?php if ($r->stats == "A") { ?>
                                                                    <span class="badge label-success">Complete</span>
                                                                <?php } else if ($r->stats == "P") { ?>
                                                                    <span class="badge label-warning">Pending</span>
                                                                <?php } else if ($r->stats == "R") { ?>
                                                                    <span class="badge label-danger">Rejected <a href="javascript:void(0)" class="btViewReason" data-reason="<?php echo $r->reason ?>">(View Reason..)</a></span>
                                                                <?php } ?>
                                                            </td>
                                                            <td><?php echo $r->last_update ?></td>
                                                            <td>
                                                                <!-- Single button -->
                                                                <div class="btn-group">
                                                                    <button style="background-color: #E7E7E7;border-radius: 12px" type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        Action <span class="caret"></span>
                                                                    </button>
                                                                    <ul class="dropdown-menu">
                                                                        <li>
                                                                            <a style="color: #C40000;" class="btTukar" data-address="<?php echo $r->Address ?>" data-phone="<?php echo $r->Phone ?>" data-email="<?php echo $r->Email ?>" data-id="<?php echo $r->userID ?>" data-img="<?php echo $r->Photo ?>" data-nama="<?php echo $r->employee_name ?>"  data-kode="<?php echo $r->kode_agent ?>" data-tglaaji="<?php echo $r->tgl_aaji ?>" data-tglkeluar="<?php echo $r->tgl_keluar ?>" data-tgljoin="<?php echo $r->tgl_bergabung ?>" data-fileaaji="<?php echo $r->file_aaji ?>" data-filepruforce="<?php echo $r->file_pruforce ?>"  href="#">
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
                                        <div class="tab-pane" id="pending">
                                        <br />
                                            <table id="pdgTable" class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" width="35px">#</th>
                                                        <th width="12%">Referral Code</th>
                                                        <th width="100px">Client</th>
                                                        <th width="100px" data-breakpoints="xs sm">Email</th>
                                                        <th width="100px" data-breakpoints="xs sm">Status</th>
                                                        <th width="100px" data-breakpoints="xs sm">Date</th>
                                                        <th width="15%" data-breakpoints="xs sm">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $i = 1;
                                                    foreach ($clients3 as $r) {
                                                    ?>
                                                        <tr>
                                                            <td align="center"><?php echo $i ?></td>
                                                            <td><?php echo $r->referral_code ?></td>
                                                            <td><?php echo $r->employee_name ?></td>
                                                            <td><?php echo $r->Email ?></td>
                                                            <td>
                                                                <?php if ($r->stats == "A") { ?>
                                                                    <span class="badge label-success">Complete</span>
                                                                <?php } else if ($r->stats == "P") { ?>
                                                                    <span class="badge label-warning">Pending</span>
                                                                <?php } else if ($r->stats == "R") { ?>
                                                                    <span class="badge label-danger">Rejected <a href="javascript:void(0)" class="btViewReason" data-reason="<?php echo $r->reason ?>">(View Reason..)</a></span>
                                                                <?php } ?>
                                                            </td>
                                                            <td><?php echo $r->last_update ?></td>
                                                            <td>
                                                                <!-- Single button -->
                                                                <div class="btn-group">
                                                                    <button style="background-color: #E7E7E7;border-radius: 12px" type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        Action <span class="caret"></span>
                                                                    </button>
                                                                    <ul class="dropdown-menu">
                                                                        <li>
                                                                            <a style="color: #C40000;" class="btTukar" data-address="<?php echo $r->Address ?>" data-phone="<?php echo $r->Phone ?>" data-email="<?php echo $r->Email ?>" data-id="<?php echo $r->userID ?>" data-img="<?php echo $r->Photo ?>" data-nama="<?php echo $r->employee_name ?>" data-kode="<?php echo $r->kode_agent ?>" data-tglaaji="<?php echo $r->tgl_aaji ?>" data-tglkeluar="<?php echo $r->tgl_keluar ?>" data-tgljoin="<?php echo $r->tgl_bergabung ?>" data-fileaaji="<?php echo $r->file_aaji ?>" data-filepruforce="<?php echo $r->file_pruforce ?>" href="#">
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
        <?php include "includes/viewpartner-dialog.php"; ?>
    </div>
    <!-- ./wrapper -->
    <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/partner.js"></script>
</body>

</html>