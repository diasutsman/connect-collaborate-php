<!DOCTYPE html>
<html>

<head>
  <title><?php echo APP_NAME; ?> | Dashboard</title>
  <?php include "includes/include_js_css.php"; ?>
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
    margin-top:24px;
    border-radius:12px;
    padding:28px; 
    background-image: url('<?php echo base_url(); ?>dist/img/banner2.png');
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

.div-icon-sm {
  /* background-color: #C40000; or visibility: hidden; */
  padding:8px;
  margin-right:9px;
  background: #C40000;
  display:inline-block;
  border-radius: 100%;
}

  .cardbody{
    width: 27%;
  }

  .cc-qd-card {
    background: #FFFFFF;
    border-radius: 18px;
    border: 1px solid rgba(15, 23, 42, 0.06);
    box-shadow: 0 6px 22px rgba(15, 23, 42, 0.07);
    padding: 20px 18px 22px;
    margin-top: 8px;
  }
  .cc-qd-title {
    font-family: 'Montserrat', sans-serif;
    font-size: 18px;
    font-weight: 800;
    color: #111827;
    margin: 0 0 6px;
    line-height: 1.3;
  }
  .cc-qd-sub {
    font-size: 12.5px;
    font-weight: 600;
    color: #6B7280;
    margin: 0 0 14px;
    line-height: 1.45;
  }
  .cc-qd-desc {
    font-size: 13px;
    font-weight: 500;
    color: #4B5563;
    line-height: 1.6;
    margin: 0 0 18px;
  }
  .cc-qd-meta-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 10px;
    margin-bottom: 18px;
  }
  .cc-qd-meta-item {
    background: #F8FAFC;
    border: 1px solid #EEF2F6;
    border-radius: 14px;
    padding: 12px 14px;
  }
  .cc-qd-meta-lbl {
    font-size: 11.5px;
    font-weight: 700;
    color: #BD0306;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .cc-qd-meta-val {
    font-size: 13px;
    font-weight: 700;
    color: #111827;
  }
  @media (min-width: 769px) {
    .cc-qd-card {
      padding: 28px 32px;
    }
    .cc-qd-meta-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 14px;
    }
  }
</style>

<body class="bd-quest hold-transition sidebar-mini">
  <div class="wrapper">
    <?php include "includes/header.php" ?>
    <!-- Hidden Value -->
    <?php include "includes/hidden.php" ?>
    <!-- Navigation Bar -->
    <?php include "includes/navigation.php" ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper cw-quest">
      <!-- Content Header (Page header) -->
      <!-- <section class="content-header"> -->
        <!-- <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Dashboard
        </h1> -->
        <!-- <ol class="breadcrumb">
          <li class="active"><a href="#"><i class="fa fa-home"></i> Home</a></li>
          <li><a href="<?php echo base_url() ?>home/beranda">Home Screen</a></li>
        </ol> -->
      <!-- </section> -->

      <!-- Main content -->
      <section class="content desktop">
        <div class="card ati_banner" style="background-image: url('<?php echo base_url(); ?>dist/img/quest/banner.svg')">
          <h3>My Mission</h3>
          <p>All missions to reach financial freedom.</p>
        </div>
        <!-- End of Rows -->

      </section>
      <!-- /.content -->

      <section class="content">
        <div class="row">
          <div class="col-xs-12">
            <?php if (!empty($questdet->title)): ?>
              <h2 style="font-family:'Montserrat',sans-serif;font-weight:800;font-size:20px;color:#111827;margin:4px 0 10px;"><?php echo htmlspecialchars((string) $questdet->title, ENT_QUOTES, 'UTF-8'); ?></h2>
            <?php endif; ?>
            <div class="cc-qd-card">
              <h3 class="cc-qd-title"><?php echo htmlspecialchars((string) ($questdet->titledet ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
              <?php if (!empty($questdet->titledesc)): ?>
                <p class="cc-qd-sub"><?php echo htmlspecialchars((string) $questdet->titledesc, ENT_QUOTES, 'UTF-8'); ?></p>
              <?php endif; ?>
              <?php if (!empty($questdet->description)): ?>
                <p class="cc-qd-desc"><?php echo nl2br(htmlspecialchars((string) $questdet->description, ENT_QUOTES, 'UTF-8')); ?></p>
              <?php endif; ?>

              <div class="cc-qd-meta-grid">
                <div class="cc-qd-meta-item">
                  <div class="cc-qd-meta-lbl"><span class="fa fa-clock-o"></span> Time</div>
                  <div class="cc-qd-meta-val"><?php echo !empty($questdet->time) ? date("l, d F Y H:i", strtotime($questdet->time)) . ' WIB' : '-'; ?></div>
                </div>
                <div class="cc-qd-meta-item">
                  <div class="cc-qd-meta-lbl"><span class="fa fa-map-marker"></span> Location</div>
                  <div class="cc-qd-meta-val"><?php echo htmlspecialchars((string) ($questdet->location ?? '-'), ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
              </div>
              <div class="clear"></div>
              <?php
                $levels   = ($questdet->numLevel <= 0) ? 1 : $questdet->numLevel;
                $jmlTimes = max(1, (int) ($questdet->jml_times ?? 1));
                $real_progress = ((float) ($questdet->real_fulfill ?? 0)) / $jmlTimes * 100;
                $progress = ((float) ($questdet->fulfill ?? 0)) / $jmlTimes * 100;
                if ($questdet->fulfill >= $questdet->jml_times) {
                ?>
                    <div style="margin-top: 42px;">
                        <a href="<?php echo base_url() ?>quest/detail?id=<?php echo $questdet->idQuestdet ?>">
                            <img src="<?php echo base_url() ?>dist/img/game-icons_achievement.png" width="20px">
                            <span class="spText" style="color: #000">Mission completed!</b></span>
                        </a>
                        <?php if ($questdet->redeemable == 1 && ($questdet->redeem <= 0 || ($questdet->redeem > 0 && $questdet->repeatable == 1) )) { 
                                if ($real_progress >= (100 / $levels)) {
                          ?>
                            <br/>
                            <button type="button" class="icon btRedeemPrize" data-id="<?php echo $questdet->idQuestdet ?>" style="padding:6px 15px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px;margin-top: 13px">Redeem reward</button> &nbsp;&nbsp; <span class="fa fa-star"></span> <b>x <?php echo number_format($questdet->redeem) ?></b>
                        <?php } 
                          }
                        ?>
                    </div>
                <?php
                } else if ($questdet->fulfill > 0) { ?>
                    <div style="margin-top: 26px;">
                      <div class="col-md-4">
                      <?php 
                      $d = $questdet;
                      if ($d->numLevel > 1) { ?>
                        <?php
                          $levels   = $d->numLevel;
                          $progress = $d->fulfill / $d->jml_times * 100; // persen
                          $colors   = ['#e74c3c', '#e67e22', '#f1c40f', '#27ae60', '#2ecc71'];

                          // tentukan warna aktif berdasarkan progress
                          $levelIndex = floor(($progress / 100) * $levels);
                          if ($levelIndex >= $levels) $levelIndex = $levels - 1;
                          $activeColor = $colors[$levelIndex];
                        ?>
                        <div class="progress-wrap">
                          <div class="progress-mini" 
                               style="--levels: <?= $levels ?>; 
                                      --value: <?= $progress ?>%; 
                                      --bar-color: <?= $activeColor ?>;">
                            <div class="progress-bar"></div>
                          </div>
                          <div class="progress-ticks">
                            <?php for ($i = 0; $i <= $levels; $i++): 
                              $pos = ($i / $levels) * 100;
                              $isActive = ($progress >= $pos) ? 'active' : '';
                              
                            ?>
                              <div class="tick <?= $isActive ?>" style="left: <?= $pos ?>%;">
                                <div class="line"></div>
                                <div class="label">
                                    <?php 
                                    if ($i == $levels) 
                                        echo "<span class='fa fa-star'></span>";
                                    else if ($i == 0) 
                                        echo "<span class='fa fa-flag'></span>";
                                    else 
                                        echo "Lv ".$i;
                                    ?></div>
                              </div>
                            <?php endfor; ?>
                          </div>
                        </div>
                      <?php } ?>
                    </div>
                    <div style="clear: both"></div>
                        <a href="<?php echo base_url() ?>quest/detail?id=<?php echo $questdet->idQuestdet ?>" style="margin-top:10px">
                            <div class="pull-left"><strong style="font-size: 16pt; margin-right: 10px; color:#C40000"><?php echo $questdet->fulfill ?>/<?php echo $questdet->jml_times ?></strong></div>
                            <div class="pull-left" style="padding-top: 6px">
                            <span class="spText" style="color:#000">You are in progress to fulfill this mission</span></div>
                        </a>
                    </div>
                <?php 
                } else { ?>
                    <div style="margin-top: 28px;">
                      <div class="col-md-4">
                        <?php 
                      $d = $questdet;
                      if ($d->numLevel > 1) { ?>
                        <?php
                          $levels   = $d->numLevel;
                          $progress = $d->fulfill / $d->jml_times * 100; // persen
                          $colors   = ['#e74c3c', '#e67e22', '#f1c40f', '#27ae60', '#2ecc71'];

                          // tentukan warna aktif berdasarkan progress
                          $levelIndex = floor(($progress / 100) * $levels);
                          if ($levelIndex >= $levels) $levelIndex = $levels - 1;
                          $activeColor = $colors[$levelIndex];
                        ?>
                        <div class="progress-wrap">
                          <div class="progress-mini" 
                               style="--levels: <?= $levels ?>; 
                                      --value: <?= $progress ?>%; 
                                      --bar-color: <?= $activeColor ?>;">
                            <div class="progress-bar"></div>
                          </div>
                          <div class="progress-ticks">
                            <?php for ($i = 0; $i <= $levels; $i++): 
                              $pos = ($i / $levels) * 100;
                              $isActive = ($progress >= $pos) ? 'active' : '';
                              
                            ?>
                              <div class="tick <?= $isActive ?>" style="left: <?= $pos ?>%;">
                                <div class="line"></div>
                                <div class="label">
                                    <?php 
                                    if ($i == $levels) 
                                        echo "<span class='fa fa-star'></span>";
                                    else if ($i == 0) 
                                        echo "<span class='fa fa-flag'></span>";
                                    else 
                                        echo "Lv ".$i;
                                    ?></div>
                              </div>
                            <?php endfor; ?>
                          </div>
                        </div>
                      <?php } ?>
                    </div>
                    <div style="clear: both"></div>
                        <?php if ($questdet->growthProject == 1) { 
                          if ($questdet->parentNm == "" || ($questdet->parentNm != "" && $questdet->parentStats == "A")) {
                          if ($questdet->stats == "A") { ?>
                            <img src="<?php echo base_url() ?>dist/img/game-icons_achievement.png" width="20px">
                             <span class="spText" style="color: #000">Mission completed!</b></span>
                          <?php } else if ($questdet->stats == "P") { ?>
                            <div style="padding-top: 4px;margin-top: 12px">
                                <span class="spText" style="color:#000;">Your progress is being reviewed !</span>
                            </div>
                          <?php } else if ($questdet->stats == "R") { ?>
                            <a href="javascript:void(0)" class="btViewReason" data-reason="<?php echo $questdet->reason ?>">
                                <div class="pull-left" style="padding-top: 4px;margin-top: 12px">
                                    <span class="spText" style="color:#000;">Your progress has been rejected <b>(View reason..)</b></span>
                                </div>
                            </a>
                          <?php } ?>

                          <?php if ($questdet->stats == "R" || $questdet->stats == "") { ?>
                            <a href="<?php echo base_url() ?>progress?q=<?php echo $questdet->idQuestdet ?>"><button type="button" class="icon btClickHere" style="padding:6px 15px;margin-top:2px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px">Submit Progress</button></a>
                          <?php }
                          } else { ?>
                            <div style="padding-top: 4px;margin-top: 12px">
                                <span class="spText" style="color:#000;"><span class="fa fa-lock"></span> &nbsp;<b>Locked until <?php echo $d->parentNm ?> finished !</b></span>
                            </div>
                        <?php 
                          }
                        } else { ?>
                          <a href="javascript:void(0)" onclick="scanQR()"><button type="button" class="icon btClickHere" style="padding:6px 15px;margin-top:10px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px">Scan QR to join</button></a>
                        <?php } ?>
                    </div>
                    
                <?php } ?>
            </div>
          </div>
        </div>
      </section>
    </div>
    <!-- /.content-wrapper -->

    <?php include "includes/footer.php"; ?>
    <?php include "includes/notify-dialog.php"; ?>
  </div>
</body>

</html>
<script type="text/javascript">
  $(document).ready(function(e) {
    $("body").on("click", ".btRedeemPrize", function(e) {
        var id = $(this).attr("data-id");
        $.ajax({
            url: base_url + "Quest/redeem",
            type: "POST",
            dataType: "html",
            data: "quest=" + id,
            success: function(result) {
                console.log(result);
                $("#notifyDialog").modal("show");
            },
            error: function(result) {
                alert("Error when redeem this quest's prize !");
                console.log(result);
            }
        });
        
    });
  });
</script>