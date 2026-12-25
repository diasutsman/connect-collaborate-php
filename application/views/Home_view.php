<!DOCTYPE html>
<html>

<head>
  <title><?php echo APP_NAME; ?> | Dashboard</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include "includes/cc_figma_head.php"; ?>
</head>
<style>
  .card {
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border: 1px solid #e3e6f0;
    border-radius: 0.35rem;
  }

  .border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
  }

  .shadow {
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
  }

  .h-100 {
    height: 100% !important;
  }

  .pt-2,
  .py-2 {
    padding-top: 0.5rem !important;
  }

  .card-body {
    flex: 1 1 auto;
    min-height: 1px;
    padding: 1.25rem;
  }

  .row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -0.75rem;
    margin-left: -0.75rem;
  }

  .no-gutters {
    margin-right: 0;
    margin-left: 0;
  }

  .no-gutters>.col,
  .no-gutters>[class*="col-"] {
    padding-right: 0;
    padding-left: 0;
  }

  .align-items-center {
    align-items: center !important;
  }

  .mr-2,
  .mx-2 {
    margin-right: 0.5rem !important;
  }

  .text-xs {
    font-size: 1.5rem;
  }

  .font-weight-bold {
    font-weight: 700 !important;
  }

  .text-primary {
    color: #4e73df !important;
  }

  .text-uppercase,
  .dropdown .dropdown-menu .dropdown-header,
  .sidebar .sidebar-heading {
    text-transform: uppercase !important;
  }


  h1,
  h2,
  h3,
  h4,
  h5,
  h6 {
    margin-top: 0;
    margin-bottom: 0.5rem;
  }

  h1,
  h2,
  h3,
  h4,
  h5,
  h6,
  .h1,
  .h2,
  .h3,
  .h4,
  .h5,
  .h6 {
    margin-bottom: 0.5rem;
    font-weight: 400;
    line-height: 1.2;
  }

  h5,
  .h5 {
    font-size: 1.25rem;
  }


  .col {
    flex-basis: 0;
    flex-grow: 1;
    max-width: 100%;
  }

  .col-auto {
    flex: 0 1 auto;
    width: auto;
    max-width: 100%;
  }

  .col-1,
  .col-2,
  .col-3,
  .col-4,
  .col-5,
  .col-6,
  .col-7,
  .col-8,
  .col-9,
  .col-10,
  .col-11,
  .col-12,
  .col,
  .col-auto,
  .col-sm-1,
  .col-sm-2,
  .col-sm-4,
  .col-sm-5,
  .col-sm-6,
  .col-sm-7,
  .col-sm-8,
  .col-sm-10,
  .col-sm-11,
  .col-sm-12,
  .col-sm,
  .col-sm-auto,
  .col-md-1,
  .col-md-2,
  .col-md-4,
  .col-md-5,
  .col-md-6,
  .col-md-7,
  .col-md-8,
  .col-md-9,
  .col-md-10,
  .col-md-12,
  .col-md,
  .col-md-auto,
  .col-lg-1,
  .col-lg-2,
  .col-lg-3,
  .col-lg-4,
  .col-lg-5,
  .col-lg-6,
  .col-lg-7,
  .col-lg-8,
  .col-lg-9,
  .col-lg-10,
  .col-lg-11,
  .col-lg-12,
  .col-lg,
  .col-lg-auto,
  .col-xl-1,
  .col-xl-2,
  .col-xl-3,
  .col-xl-4,
  .col-xl-5,
  .col-xl-6,
  .col-xl-7,
  .col-xl-8,
  .col-xl-9,
  .col-xl-10,
  .col-xl-11,
  .col-xl-12,
  .col-xl,
  .col-xl-auto {
    position: relative;
    /* width: 100%; */
    padding-right: 0.75rem;
    padding-left: 0.75rem;
  }

  

  .text-gray-300 {
    color: #dddfeb !important;
  }

  /* .col-md-6 {
        flex: 0 0 50%;
        max-width: 50%;
    } */

  .col-xl-3 {
    flex: 0 0 25%;
    max-width: 25%;
  }

  .mb-4,
  .my-4 {
    margin-bottom: 1.5rem !important;
  }

  .border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
  }

  .border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
  }

  .border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
  }

  .border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
  }

  .divbackground{
      min-height: 193px;
/*    width: 81%;*/
    color:#fff;
    margin-bottom: 40px;
    margin-top:24px;
    border-radius:12px;
    padding:28px; 
    background-image: url('<?php echo base_url(); ?>dist/img/banner.png');
    background-color:#C40000;
    background-repeat:no-repeat;
    background-position: center;

    }

  .icon-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    justify-items: center; /* Centers individual items horizontally within their grid cell */
    text-align: center;
    justify-content: center; 
    margin-bottom: 10px;
  }

  .icon-item {
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .icon-item i {
    font-size: 20px;
    margin-bottom: 10px;
  }

  .icon-label {
    font-size: 9px;
    color: grey;
    line-height: 1.5;
  }

  .hidden {
  display: none; /* or visibility: hidden; */
}

/*
.cardbody{
    width: 27%;
  }*/

  @media (max-width: 1024px) {
    .hero-unit.divbackground {
    min-height: 193px;
/*    width: 81%;*/
    color: #fff;
    margin-bottom: 40px;
    margin-top: 24px;
    border-radius: 12px;
    padding: 28px;
    background-image: url('<?php echo base_url(); ?>dist/img/banner.png');
    background-color: #C40000;
    background-repeat: no-repeat;
    background-position: center right; 
    background-size: 500px 158px;
  }

  .content-wrapper {
    min-height: 0px !important;
  }

  .tulisandiv {
    margin-top: 10px;
  }

  .descperson {
    width: 100% !important;
  }

  /* .row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -0.75rem;
    margin-left: -0.75rem;
    width: 315px;
  } */

  .cardbody {
    width: 33.3% !important;
  }
}

@media (max-width: 820px) {
    .hero-unit.divbackground {
    min-height: 193px;
    width: 68%;
    color: #fff;
    margin-bottom: 40px;
    margin-top: 24px;
    border-radius: 12px;
    padding: 28px;
    background-image: url('<?php echo base_url(); ?>dist/img/banner.png');
    background-color: #C40000;
    background-repeat: no-repeat;
    background-position: center right; 
    background-size: 500px 158px;
  }

  .div-icon-sm {
    margin-right: 0px;
  }

  .tulisandiv {
    margin-top: 10px;
  }

  .descperson {
    width: 100% !important;
  }

  /* .row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -0.75rem;
    margin-left: -0.75rem;
    width: 315px;
  } */

  .cardbody {
    width: 23% !important;
  }
}

@media (max-width: 768px) {
  .hero-unit.divbackground{
      min-height: 400px;
    width: 100%;
    color:#fff;
    margin-bottom: 40px;
    margin-top:24px;
    border-radius:12px;
    padding:28px; 
    background-image: url('<?php echo base_url(); ?>dist/img/banner.png');
    background-color:#C40000;
    background-repeat:no-repeat;
    background-position: top right;
    background-size: 700px 185px;

    }

    .tulisandiv{
      margin-top:170px;
    }

    .descperson{
      width: 100% !important;
    }

    /* .row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -0.75rem;
    margin-left: -0.75rem;
    width: 315px;
  } */

  .cardbody {
    width: 100% !important;
  }

  }
  
</style>

<body class="bd-dashboard hold-transition sidebar-mini bd-gray">
  <div class="wrapper">
    <?php include "includes/header_home.php" ?>
    <!-- Hidden Value -->
    <?php include "includes/hidden.php" ?>
    <!-- Navigation Bar -->
    <?php include "includes/navigation.php" ?>
          

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      
      <!-- Content Header (Page header) -->
      <section class="content-header desktop">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Dashboard
        </h1>
        <!-- <ol class="breadcrumb">
          <li class="active"><a href="#"><i class="fa fa-home"></i> Home</a></li>
          <li><a href="<?php echo base_url() ?>home/beranda">Home Screen</a></li>
        </ol> -->
      </section>

      <!-- Main content -->
      <section class="content cc-home-role-desktop">
        <div class="hero-unit divbackground desktop">
          <p  class="tulisandiv" style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Hello</p>
          <h3 style="font-family: Montserrat;font-size: 32px;font-weight: 700;line-height: 39.01px;"><?php 
          if ($this->session->userdata("gender") == "M") 
              echo "Mr";
          else if ($this->session->userdata("gender") == "F")
              echo "Mrs" ?> <?php echo $this->session->userdata("name") ?>!</h3>
          <p class="descperson" style="width: 480px;margin-top:10px;font-family: Montserrat;font-size: 14px;font-weight: 400;line-height: 20px;">Financial freedom is a mental, emotional and educational process.</p>
          <?php if ($settings->daily_limit > 0) { ?>
            Market research point to be obtained today are <b><?php echo number_format($os_daily_point) ?></b> Points.<br/>
          <?php } ?>
          <?php if ($settings->weekly_limit > 0) { ?>
            Market research point to be obtained this week are <b><?php echo number_format($os_weekly_point) ?></b> Points.
          <?php } ?>
        </div>
        <!-- End of Rows -->

        <div class="row board-box desktop">

          <div class="col-xl-4 col-md-4 mb-4 cardbody">
            <div class="card border-left-success shadow h-100 py-2" style="border-radius: 15px">
              <div class="card-body">
                <div class="row no-gutters">
                  <div class="col mr-2">
                    <div style="color:#000; font-family: Montserrat;font-size: 10pt;font-weight: 700;line-height: 12.19px;" class="text-xs font-weight-bold text-success mb-1">
                      <span class="desktop">Jumlah Poin</span>
                      <span class="mobile">Poin</span>
                    </div>
                    <div  class="h1 mb-0 font-weight-bold text-gray-800 board-nums"><?php echo number_format($users->poin) ?></div>
                  </div>
                  <div class="col-auto desktop">
                    <img src="<?php echo base_url() ?>dist/img/icon_poin_dashboard.png" width="64px" />
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div  class="col-xl-4 col-md-4 mb-4 cardbody">
            <div class="card border-left-primary shadow h-100 py-2" style="border-radius: 15px">
              <div class="card-body">
                <div class="row no-gutters">
                  <div class="col mr-2">
                    <div style="color:#000; font-family: Montserrat;font-size: 10pt;font-weight: 700;line-height: 12.19px;" class="text-xs font-weight-bold text-success mb-1">
                      <span class="desktop">Jumlah Referral</span>
                      <span class="mobile">Referral</span>
                    </div>
                    <div class="h1 mb-0 font-weight-bold text-gray-800 board-nums"><?php echo number_format($users->jml_referrals) ?></div>
                  </div>
                  <div class="col-auto desktop">
                    <img src="<?php echo base_url() ?>dist/img/icon_client.png" width="50px" />
                  </div>
                </div>
              </div>
            </div>
          </div>
          

          <div class="col-xl-4 col-md-4 mb-4 cardbody">
            <div class="card border-left-warning shadow h-100 py-2" style="border-radius: 15px">
              <div class="card-body">
                <div class="row no-gutters">
                  <div class="col mr-2">
                    <div style="color:#000; font-family: Montserrat;font-size: 10pt;font-weight: 700;line-height: 12.19px;" class="text-xs font-weight-bold text-success mb-1">
                      <span class="desktop">Daftar Penukaran Hadiah</span>
                      <span class="mobile">Tukar Hadiah</span>
                    </div>
                    <div class="h1 mb-0 font-weight-bold text-gray-800 board-nums"><?php echo number_format($users->jml_requests) ?></div>
                  </div>
                  <div class="col-auto desktop">
                    <img src="<?php echo base_url() ?>dist/img/icon_partner.png" width="50px" />
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>


        <?php if ($this->session->userdata("position") == POSITION_PARTNER) :  ?>
            <div class="icon-grid">
            <a id="mn-finansial" href="<?php echo base_url(); ?>checkfin">
              <div class="icon-item">
                <i>
                  <div class="div-icon-sm">
                    <img width="40px" src="<?php echo base_url() ?>dist/img/financial_icon.png" />
                  </div>
                </i>
                <div class="icon-label"><b>Financial Check</b></div>
              </div>
            </a>
            <!-- <a id="mn-referral" href="<?php echo base_url(); ?>referral">
              <div class="icon-item">
                <i>
                  <div class="div-icon-sm">
                    <img src="<?php echo base_url() ?>dist/img/referal_icon.png" />
                  </div>
                </i>
                <div class="icon-label"><b>Jumlah referral</b></div>
              </div>
            </a> -->
            <a id="mn-klaim" href="<?php echo base_url() ?>Assessment">
              <div class="icon-item">
                <i>
                  <div class="div-icon-sm">
                    <img width="40px" src="<?php echo base_url() ?>dist/img/absensi_icon.png" />
                  </div>
                </i>
                <div class="icon-label"><b>Work Life Assessment</b></div>
              </div>
            </a>
            <a id="mn-review" href="<?php echo base_url(); ?>polis">
              <div class="icon-item">
                <i>
                  <div class="div-icon-sm">
                    <img width="40px" src="<?php echo base_url() ?>dist/img/product_icon.png" />
                  </div>
                </i>
                <div class="icon-label"><b>Policy Review</b></div>
              </div>
            </a>
            <!-- <a id="mn-poin" href="<?php echo base_url(); ?>poin">
              <div class="icon-item">
                <i>
                  <div class="div-icon-sm">
                    <img src="<?php echo base_url() ?>dist/img/bingo_icon.png" />
                  </div>
                </i>
                <div class="icon-label"><b>Jumlah poin</b></div>
              </div>
            </a> -->
            <a id="mn-redeem" href="<?php echo base_url(); ?>prize/redeem">
              <div class="icon-item">
                <i>
                  <div class="div-icon-sm">
                    <img src="<?php echo base_url() ?>dist/img/redeem_icon.png" />
                  </div>
                </i>
                <div class="icon-label"><b>Redeem Reward</b></div>
              </div>
            </a>
            <a id="mn-absence" href="<?php echo base_url(); ?>news">
              <div class="icon-item">
                <i>
                  <div class="div-icon-sm">
                    <img src="<?php echo base_url() ?>dist/img/referal_icon.png" />
                  </div>
                </i>
                <div class="icon-label"><b>Join The Hype</b></div>
              </div>
            </a>
            <!-- <a id="mn-client" href="<?php echo base_url(); ?>Client">
              <div class="icon-item">
                <i>
                  <div class="div-icon-sm">
                    <img src="<?php echo base_url() ?>dist/img/icon_client2.png" />
                  </div>
                </i>
                <div class="icon-label"><b>Client</b></div>
              </div>
            </a>
            <a id="mn-partdash" href="<?php echo base_url(); ?>Partner">
              <div class="icon-item">
                <i>
                  <div class="div-icon-sm">
                    <img src="<?php echo base_url() ?>dist/img/partner_icon.png" />
                  </div>
                </i>
                <div class="icon-label"><b>Partner</b></div>
              </div>
            </a> -->
            <a id="mn-productivity" href="<?php echo base_url(); ?>productivity?tab=bingo&hide=1">
              <div class="icon-item">
                <i>
                  <div class="div-icon-sm">
                    <img src="<?php echo base_url() ?>dist/img/star_icon.png" />
                  </div>
                </i>
                <div class="icon-label"><b>Bingo</b></div>
              </div>
            </a>
            <a id="mn-generate2" href="<?php echo base_url(); ?>productivity?tab=p10000&hide=1">
              <div class="icon-item">
                <i>
                  <div class="div-icon-sm">
                    <img src="<?php echo base_url() ?>dist/img/partner_icon.png" />
                  </div>
                </i>
                <div class="icon-label"><b>Connections</b></div>
              </div>
            </a>
            <a id="mn-productivity" href="<?php echo base_url(); ?>productivity/mobile">
              <div class="icon-item">
                <i>
                  <div class="div-icon-sm">
                    <img src="<?php echo base_url() ?>dist/img/more_icon.png" />
                  </div>
                </i>
                <div class="icon-label"><b>More</b></div>
              </div>
            </a>
          </div>
            <!-- <div class="icon-grid">
              <a id="mn-poin" href="<?php echo base_url(); ?>poin">
                <div class="icon-item">
                  <i>
                    <div class="div-icon-sm">
                      <img width="40px" src="<?php echo base_url() ?>dist/img/bingo_icon.png" />
                    </div>
                  </i>
                  <div class="icon-label"><b>Poin</b></div>
                </div>
              </a>
              <a id="mn-hadiah" href="<?php echo base_url(); ?>prize">
                <div class="icon-item">
                  <i>
                    <div class="div-icon-sm">
                      <img width="40px" src="<?php echo base_url() ?>dist/img/redeem_icon.png" />
                    </div>
                  </i>
                  <div class="icon-label"><b>Redeem</b></div>
                </div>
              </a>
              <a id="mn-finansial" href="<?php echo base_url(); ?>checkfin">
                <div class="icon-item">
                  <i>
                    <div class="div-icon-sm">
                      <img width="40px" src="<?php echo base_url() ?>dist/img/referal_icon.png" />
                    </div>
                  </i>
                  <div class="icon-label"><b>Cek Finansial</b></div>
                </div>
              </a>
              <a id="mn-review" href="<?php echo base_url(); ?>polis">
                <div class="icon-item">
                  <i>
                    <div class="div-icon-sm">
                      <img width="40px" src="<?php echo base_url() ?>dist/img/partner_icon.png" />
                    </div>
                  </i>
                  <div class="icon-label"><b>Review Polis</b></div>
                </div>
              </a>
              <a id="mn-klaim" href="<?php echo base_url(); ?>klaim">
                <div class="icon-item">
                  <i>
                    <div class="div-icon-sm">
                      <img width="40px" src="<?php echo base_url() ?>dist/img/absensi_icon.png" />
                    </div>
                  </i>
                  <div class="icon-label"><b>Klaim Support</b></div>
                </div>
              </a>
              <a id="mn-productivity" href="<?php echo base_url(); ?>productivity">
                <div class="icon-item">
                  <i>
                    <div class="div-icon-sm">
                      <img width="40px" src="<?php echo base_url() ?>dist/img/product_icon.png" />
                    </div>
                  </i>
                  <div class="icon-label"><b>Productivity</b></div>
                </div>
              </a>
              <a id="mn-generate" href="<?php echo base_url(); ?>generate">
                <div class="icon-item">
                  <i>
                    <div class="div-icon-sm">
                      <img width="40px" src="<?php echo base_url() ?>dist/img/financial_icon.png" />
                    </div>
                  </i>
                  <div class="icon-label"><b>Referral code</b></div>
                </div>
              </a>
              
            </div> -->
            
          <?php endif; ?>

          <section class="ati_events_section mobile">
            <div class="container">
              <div class="ati_title_events">
                <h4>Upcoming Event</h4>
                <a href="<?php echo base_url() ?>news" class="ati_btn_see_events">See All <span><i class="fa fa-arrow-right"></i></span></a>
              </div>
              <div class="ati_post_banner">
                <a href="<?php echo $settings->link_path ?>" target="_blank">
                  <img src="<?php echo base_url() ?>backend/uploads/attachment/<?php echo $settings->banner_path ?>" class="" alt="" srcset="">
                </a>
              </div>
            </div>
          </section>

          <section class="ati_events_section desktop">
            <div class="col-md-12">
              <div class="ati_title_events">
                <h4>Upcoming Event</h4>
                <a href="<?php echo base_url() ?>news" class="ati_btn_see_events">See All <span><i class="fa fa-arrow-right"></i></span></a>
              </div>
              <div class="ati_post_banner">
                <a href="<?php echo $settings->link_path ?>" target="_blank">
                  <img src="<?php echo base_url() ?>backend/uploads/attachment/<?php echo $settings->banner_path ?>" class="" alt="" srcset="">
                </a>
              </div>
            </div>
            <div style="clear: both"></div>
          </section>
        

        <!-- Example row of columns -->


      </section>
      <!-- /.content -->
      <?php $cc_home_role = 'partner'; include "includes/cc_home_mobile_shell.php"; ?>
    </div>
    <!-- /.content-wrapper -->

    <?php $cc_has_custom_figma_nav = true; include "includes/footer.php"; ?>
  </div>
</body>

</html>
<script type="text/javascript">
  $(document).ready(function(e) {
    $(".mnstar").click(function(e) {
      var href = $(this).attr("data-href");
      alert("You ask admin to become an advisor first to proceed !");
      // window.location = base_url + "partnership";
    })
  });
</script>
