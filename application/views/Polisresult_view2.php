<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Polis Review Result</title>
    <?php include "includes/include_js_css.php"; ?>
    <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
    <link rel="stylesheet" href="<?php echo base_url('dist/css/cc-public-figma.css?v=' . (int) @filemtime(FCPATH . 'dist/css/cc-public-figma.css')); ?>">
    <style>
      .startblock {
        padding: 18px 30px 36px 30px;
        margin-right: 120px;
        margin-left: 90px;
        background: #fff;
      }

      .punc {
        margin-right: 80px;
      }

      .highcharts-data-label span {
        color: red !important;
        margin-top: -75px !important;
        font-family: Montserrat !important;
        font-size: 40pt !important;
        font-weight: bold !important;
      }

      .cracked-heart {
          position: relative;
          display: inline-block;
      }

      .cracked-heart .fa-heart {
          color: white;
          /*font-size: 48px;*/
      }

      .cracked-heart .fa-bolt {
          position: absolute;
          top: 5px;
          left: 15px;
          color: orange;
          font-size: 16px;
          transform: rotate(30deg);
      }

      .table-legend tr td {
        border: none !important;
      }

      .table-legend {
        margin-top: 70px;
      }

      .divup {
        margin-left: 30px;
      }

      .highcharts-data-label .labelspan {
        font-size: 9.5pt !important;
        color: #000 !important;
      }

      #chart_4 .highcharts-legend {
          display: inline-flex;
          flex-direction: column; /* Display items in a row */
          flex-wrap: wrap; /* Wrap items to next line if they overflow */
          justify-content: center; /* Center the legend items */
          align-items: center;
      }

      .description-text {
        font-size: 12pt;
        text-align: justify;
      }

      @media (max-width: 768px) {
        .col-md-4 {
          padding: 18px 30px 36px 30px;
          margin-right: 0px;
          margin-left: 0px;
          margin-bottom: 10px;
          background: #fff;
        }

        .col-container {
          padding: 0px;
        }

        .table-legend {
          margin-top: 0px;
        }

        .highcharts-data-label span {
            color: red !important;
            margin-top: -35px !important;
            font-family: Montserrat !important;
            font-size: 30pt !important;
            font-weight: bold !important;
        }

        .divup {
          margin-left: 0px !important;
        }

        .startblock {
          padding: 18px 30px 36px 30px;
          margin-right: 0px;
          margin-left: 0px;
          background: #fff;
        }

        .col-xs-12 {
          padding-left: 0px;
          padding-right: 0px;
        }

        .col-md-4, .col-md-8 {
          width: 100%;
          text-align: center;
        }

        .profile {
          padding-bottom: 0px;
        }

        .col-md-3 {
          width: 100%;
          text-align: center !important;
        }

        .punc {
          display: none;
        }

      }
    </style>
</head>

<?php $cc_has_custom_figma_nav = true; ?>
<body class="bd-review hold-transition sidebar-mini bd-gray cc-figma-body cc-pub-body cc-pub-result">
    <header class="cc-pub-hero">
      <div class="cc-pub-hero-inner">
        <div class="cc-pub-hero-top">
          <a href="<?php echo base_url('home'); ?>" class="cc-pub-brand">
            <img src="<?php echo base_url('dist/img/logo_white.png'); ?>" alt="Connect Collaborate" />
            <span>CONNECT COLLABORATE</span>
          </a>
        </div>
        <h1 class="cc-pub-title">Review Polis</h1>
        <p class="cc-pub-sub">Ringkasan Hasil Analisa Proteksi &amp; Nilai Ekonomi</p>
      </div>
    </header>
    <div class="wrapper">

        <div class="col-md-12">
            <section class="content-header" style="margin-left: 20px">
                <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
                    Review Polis
                </h1>
                <p style="font-family: Montserrat;color:#000;font-size: 13px;font-weight: 300;line-height: 18.29px;">Review Result</p>
            </section>

            <!-- <form id="productView" method="POST" action="<?php echo base_url() ?>User"> -->
            <section class="content" style="padding:0 !important">
                <div class="hero-unit" style="height: 100%;width: auto;color:#fff;margin:6px 22px;border-radius:12px;padding:40px;background-color:#fff;background-repeat:no-repeat;background-position: center">
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <?php
                                $ccPrPhoto = trim((string) $this->session->userdata('photo'));
                                $ccPrAvatar = $ccPrPhoto !== '' ? base_url('uploads/profile/' . $ccPrPhoto) : base_url('dist/img/default-photo.png');
                                ?>
                                <div class="col-md-3 text-center">
                                    <img src="<?php echo $ccPrAvatar; ?>" onerror="this.onerror=null;this.src='<?php echo base_url('dist/img/default-photo.png'); ?>'" style="width:116px !important;height:116px !important;object-fit:cover;border-radius: 100%" class="user-image" alt="User Image">
                                    <p style="margin-top: 20px">
                                        <b style="color: black;font-size: 16px"><?php echo $this->session->userdata("name") ?></b>
                                    </p>
                                </div>
                                <div class="col-md-9" style="padding-left: 0px">
                                  <div class="row">
                                      <div class="col-md-4" style="font-size: 18pt;color:#000">
                                          <red><span class="fa fa-money" style="font-size: 18pt"></span></red> &nbsp; Nilai Ekonomi 
                                      </div>
                                      <div class="col-md-8" style="font-size: 18pt;color:#000">
                                          <?php $nilai_ekonomi = ($answer->biaya_hidup + $answer->cicilan_rumah + $answer->cicilan_mobil + $answer->cicilan_gadget + $answer->cicilan_lainnya + $answer->biaya_anak + $answer->biaya_ortu + $answer->biaya_lainnya) * 12; ?>
                                          <span class="punc">:</span><strong style="font-size:16pt;width: 20px"><?php echo "Rp. ".number_format($nilai_ekonomi,2,",",".") ?></strong>
                                      </div>
                                  </div>
                                  <br/>
                                  <div class="row">
                                      <div class="col-md-4" style="font-size: 18pt;color:#000">
                                          <red><span class="fa fa-heart" style="font-size: 18pt"></span></red> &nbsp; UP Jiwa Ideal 
                                      </div>
                                      <div class="col-md-8" style="font-size: 18pt;color:#000">
                                          <?php $up_jiwa_ideal = $nilai_ekonomi / 0.04; ?>
                                          <span class="punc">:</span><strong style="font-size:16pt;width: 20px"><?php echo "Rp. ".number_format($up_jiwa_ideal,2,",",".") ?></strong>
                                      </div>
                                  </div>
                                  <br/>
                                  <div class="row" style="padding-top: 10px">
                                      <div class="col-md-4" style="font-size: 18pt;color:#000">
                                          <red><span class="fa fa-heartbeat" style="font-size: 18pt"></span></red> &nbsp; Nilai Sakit Kritis Ideal 
                                      </div>
                                      <div class="col-md-8" style="font-size: 18pt;color:#000">
                                          <?php $nilai_sakit_kritis = $nilai_ekonomi * 5; ?>
                                          <span class="punc">:</span><strong style="font-size:16pt;width: 20px"><?php echo "Rp. ".number_format($nilai_sakit_kritis,2,",",".") ?></strong>
                                      </div>
                                  </div>
                              </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End of Banner -->

            </section>
            <section class="content" style="padding: 0 !important">
                <div class="hero-unit" style="width: auto;margin-bottom: 40px;margin:10px 24px;border-radius:12px;padding:40px; background-color:white;background-repeat:no-repeat;background-position: right;background-size: 30%;">
                    <div class="form-group row">
                        <div class="col-lg-12">
                          
                          <div class="divup" style="font-size:20px;">
                            Total UP saat ini :  
                            <div class="row">
                              <div class="col-md-6 col-container">
                                <div id="container" style="width: 100%"></div>
                              </div>
                              <div class="col-md-6">
                                <?php $up = ($up_jiwa_ideal > 0) ? $answer->sum_insured / $up_jiwa_ideal * 100 : 0; ?>
                                <table class="table table-legend" width="100%">
                                  <?php if ($up <= 25) { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left" style="border-radius: 100%; background: red; padding: 3px 8px;display: inline-block;color:white"><span class="fa fa-asterisk"></span>
                                        </div><div class="pull-left"> &nbsp; High Risk</div>
                                      </td>
                                    </tr>
                                  <?php } else if ($up <= 50) { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left cracked-heart" style="border-radius: 100%; background: orange; padding: 3px 8px; color:white; display: inline-block;"><i class="fa fa-heart"></i><i class="fa fa-bolt"></i>
                                        </div><div class="pull-left"> &nbsp; Vulnerable</div>
                                      </td>
                                    </tr>
                                  <?php } else if ($up <= 75) { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left" style="border-radius: 100%; background: #FFD029; padding: 3px 10px; color:white; display: inline-block;"><span class="fa fa-shield"></span>
                                        </div><div class="pull-left"> &nbsp; Fully Protected</div>
                                      </td>
                                    </tr>
                                  <?php } else { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left" style="border-radius: 100%; background: green; padding: 3px 4px; color: white; display: inline-block;"><span class="fa fa-handshake-o"></span>
                                        </div><div class="pull-left"> &nbsp; Smart Investor</div>
                                      </td>
                                    </tr>
                                  <?php } ?>

                                  <?php if ($up <= 25) { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left description-text">
                                          The policy review indicates that the activity or investment falls into the "High Risk" or "Vulnerable" category. This designation signifies the presence of significant risk factors that could negatively impact the organization's operations, finances, strategy, or compliance.
                                        </div>
                                      </td>
                                    </tr>
                                  <?php } else if ($up <= 50) { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left description-text">
                                          This classification highlights that the you will faces significant risk factors that could negatively affect their financial stability and ability to meet obligations. Key vulnerabilities identified include high levels of debt, irregular income, limited financial literacy, and susceptibility to market fluctuations. Consequently, you requires tailored support, enhanced monitoring, and proactive financial guidance to manage and mitigate these risks effectively.
                                        </div>
                                      </td>
                                    </tr>
                                  <?php } else if ($up <= 75) { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left description-text">
                                           You have robust safeguards in place, ensuring financial stability and security. Key factors include comprehensive insurance coverage, diversified investments, stable income sources, and strong financial literacy. As a result, you are well-prepared to withstand financial uncertainties and risks, with a high level of resilience against potential adverse events.
                                        </div>
                                      </td>
                                    </tr>
                                  <?php } else { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left description-text">
                                           You demonstrates exceptional financial acumen and strategic investment skills. Key factors include a well-diversified portfolio, consistent achievement of investment goals, thorough market research, and informed decision-making. As a result, you effectively maximizes returns while minimizing risks, showcasing a strong capability to navigate financial markets successfully.
                                        </div>
                                      </td>
                                    </tr>
                                  <?php } ?>
                                </table>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- <div class="form-group row">
                        <div class="col-xl-12 col-lg-12 text-center">
                            
                          <div class="image-input image-input-outline" id="kt_profile_avatar">
                            <button type="button" <?php echo ($up <= 25) ? "" : "disabled" ?> class="btn <?php echo ($up <= 25) ? "strong" : "btn-sm" ?> btn-danger">High Risk</button>
                            <button type="button" <?php echo ($up > 25 && $up <= 50) ? "" : "disabled" ?> class="btn <?php echo ($up > 25 && $up <= 50) ? "strong" : "btn-sm" ?> btn-warning">Vulnerable</button>
                            <button type="button" <?php echo ($up > 50 && $up <= 75) ? "" : "disabled" ?> class="btn <?php echo ($up > 50 && $up <= 75) ? "strong" : "btn-sm" ?> btn-default" style="background: yellow">Fully Protected</button>
                            <button type="button" <?php echo ($up > 75) ? "" : "disabled" ?> class="btn <?php echo ($up > 75) ? "strong" : "btn-sm" ?> btn-success">Smart Investor</button>
                          </div>
                        </div>
                      </div> -->
                </div>
            </section>

            <section class="content" style="padding: 0 !important">
                <div class="hero-unit" style="width: auto;margin-bottom: 40px;margin:10px 24px;border-radius:12px;padding:40px; background-color:white;background-repeat:no-repeat;background-position: right;background-size: 30%;">
                    <div class="form-group row">
                        <div class="col-lg-12">
                          
                          <div class="divup" style="font-size:20px">
                            Total UP Kritis saat ini :  
                            <div class="row">
                              <div class="col-md-6 col-container">
                                <div id="container2"></div>
                              </div>
                              <div class="col-md-6">
                                <?php $up_kritis = ($nilai_sakit_kritis > 0) ? $answer->sum_insured / $nilai_sakit_kritis * 100 : 0; ?>
                                <table class="table table-legend" width="100%">
                                  <?php if ($up_kritis <= 25) { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left" style="border-radius: 100%; background: red; padding: 3px 8px;display: inline-block;color:white"><span class="fa fa-asterisk"></span>
                                        </div><div class="pull-left"> &nbsp; High Risk</div>
                                      </td>
                                    </tr>
                                  <?php } else if ($up_kritis <= 50) { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left cracked-heart" style="border-radius: 100%; background: orange; padding: 3px 8px; color:white; display: inline-block;"><i class="fa fa-heart"></i><i class="fa fa-bolt"></i>
                                        </div><div class="pull-left"> &nbsp; Vulnerable</div>
                                      </td>
                                    </tr>
                                  <?php } else if ($up_kritis <= 75) { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left" style="border-radius: 100%; background: #FFD029; padding: 3px 10px; color:white; display: inline-block;"><span class="fa fa-shield"></span>
                                        </div><div class="pull-left"> &nbsp; Fully Protected</div>
                                      </td>
                                    </tr>
                                  <?php } else { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left" style="border-radius: 100%; background: green; padding: 3px 4px; color: white; display: inline-block;"><span class="fa fa-handshake-o"></span>
                                        </div><div class="pull-left"> &nbsp; Smart Investor</div>
                                      </td>
                                    </tr>
                                  <?php } ?>

                                  <?php if ($up_kritis <= 25) { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left description-text">
                                          The policy review indicates that the activity or investment falls into the "High Risk" or "Vulnerable" category. This designation signifies the presence of significant risk factors that could negatively impact the organization's operations, finances, strategy, or compliance.
                                        </div>
                                      </td>
                                    </tr>
                                  <?php } else if ($up_kritis <= 50) { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left description-text">
                                          This classification highlights that the you will faces significant risk factors that could negatively affect their financial stability and ability to meet obligations. Key vulnerabilities identified include high levels of debt, irregular income, limited financial literacy, and susceptibility to market fluctuations. Consequently, you requires tailored support, enhanced monitoring, and proactive financial guidance to manage and mitigate these risks effectively.
                                        </div>
                                      </td>
                                    </tr>
                                  <?php } else if ($up_kritis <= 75) { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left description-text">
                                           You have robust safeguards in place, ensuring financial stability and security. Key factors include comprehensive insurance coverage, diversified investments, stable income sources, and strong financial literacy. As a result, you are well-prepared to withstand financial uncertainties and risks, with a high level of resilience against potential adverse events.
                                        </div>
                                      </td>
                                    </tr>
                                  <?php } else { ?>
                                    <tr>
                                      <td style="vertical-align: middle; padding: 15px 0px" >
                                        <div class="pull-left description-text">
                                           You demonstrates exceptional financial acumen and strategic investment skills. Key factors include a well-diversified portfolio, consistent achievement of investment goals, thorough market research, and informed decision-making. As a result, you effectively maximizes returns while minimizing risks, showcasing a strong capability to navigate financial markets successfully.
                                        </div>
                                      </td>
                                    </tr>
                                  <?php } ?>
                                </table>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                </div>
            </section>

            <section class="content" style="padding: 0 !important">
                <div class="hero-unit" style="width: auto;margin:0px 24px;border-radius:12px;padding:40px 28px; background-color:white">
                   <div class="col-lg-12" style="font-size: 20px">
                      <div class="divup">
                       Karena Alokasi Budget Anda
                       <div id="chart_4"></div>
                         <center>
                          <p class="highcharts-description">
                          Dengan mempertimbangkan prioritas anda saat ini, 
                          </p>
                          <!-- <p class="highcharts-description" style="font-size: 20px">Pernikahan Anda</p>
                          <b class="highcharts-description" style="font-size:12px"><img src="<?php echo base_url() ?>dist/img/icon/Frame.png" style="height:40px;width:30px"><img src="<?php echo base_url() ?>dist/img/icon/Frame-1.png" style="height:40px;width:30px"></b>
                          <p class="highcharts-description" style="font-size: 20px">Dan Jumlah Tanggungan Anda Sebanyak </p>
                          <b class="highcharts-description" style="font-size:12px"><img src="<?php echo base_url() ?>dist/img/icon/Group2.png" style="height:40px;width:30px"><img src="<?php echo base_url() ?>dist/img/icon/Group-1.png" style="height:40px;width:30px"></b> -->
                          <p class="highcharts-description" style="font-size: 22px"><b>Pastikan anda meneliti produk yang dipilih.</b></p>
                          </center>
                        </div>
                    </div>
                    <div class="clear"></div>
                </div>
            </section>
            <!-- </form> -->
        </div>
        <?php include "includes/footer.php";
        ?>
    </div>
    <!-- ./wrapper -->
    <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/user.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/highcharts-more.js"></script>
    <script src="https://code.highcharts.com/modules/variable-pie.js"></script>
    <script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script>
    (function() {
    // Data retrieved from: https://www.uefa.com/uefachampionsleague/history/
    <?php
    $cc_pr_biaya_hidup     = (float) (isset($answer->biaya_hidup)     && is_numeric($answer->biaya_hidup)     ? $answer->biaya_hidup     : 0);
    $cc_pr_cicilan_rumah   = (float) (isset($answer->cicilan_rumah)   && is_numeric($answer->cicilan_rumah)   ? $answer->cicilan_rumah   : 0);
    $cc_pr_cicilan_mobil   = (float) (isset($answer->cicilan_mobil)   && is_numeric($answer->cicilan_mobil)   ? $answer->cicilan_mobil   : 0);
    $cc_pr_cicilan_gadget  = (float) (isset($answer->cicilan_gadget)  && is_numeric($answer->cicilan_gadget)  ? $answer->cicilan_gadget  : 0);
    $cc_pr_cicilan_lainnya = (float) (isset($answer->cicilan_lainnya) && is_numeric($answer->cicilan_lainnya) ? $answer->cicilan_lainnya : 0);
    $cc_pr_biaya_anak      = (float) (isset($answer->biaya_anak)      && is_numeric($answer->biaya_anak)      ? $answer->biaya_anak      : 0);
    $cc_pr_biaya_ortu      = (float) (isset($answer->biaya_ortu)      && is_numeric($answer->biaya_ortu)      ? $answer->biaya_ortu      : 0);
    $cc_pr_biaya_lainnya   = (float) (isset($answer->biaya_lainnya)   && is_numeric($answer->biaya_lainnya)   ? $answer->biaya_lainnya   : 0);
    $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    ?>
    if (typeof Highcharts !== 'undefined' && Highcharts.seriesTypes && Highcharts.seriesTypes.solidgauge && Highcharts.seriesTypes.variablepie) {
    <?php
    if (strpos($user_agent, 'Mobile') !== false || strpos($user_agent, 'Android') !== false || strpos($user_agent, 'iPhone') !== false) { ?>
      Highcharts.chart('chart_4', {
          chart: {
              type: 'variablepie'
          },
          title: {
              text: '',
              align: 'left'
          },
          tooltip: {
              headerFormat: '',
              pointFormat: '<span style="color:{point.color}">\u25CF</span> <b>{point.icon} {point.name}:</b> {point.formattedY}<br/>',
              style: {
                  fontSize: '14px' // Set your desired font size here
              },
              useHTML: true // Enable HTML to render the icons correctly
          },
          legend: {
              enabled: true,
              layout: 'horizontal',
              align: 'center',
              itemStyle: {
                  fontSize: '12px' // Set your desired legend font size here
              },
              floating: false,
              useHTML: true // Enable HTML to render the icons correctly
          },
          plotOptions: {
              variablepie: {
                  dataLabels: {
                      enabled: false
                  }
              }
          },
          series: [{
              minPointSize: 10,
              innerSize: '20%',
              zMin: 0,
              name: 'biaya',
              borderRadius: 5,
              showInLegend: true, 
              data: [{
                  name: 'Biaya Hidup',
                  y: <?php echo json_encode($cc_pr_biaya_hidup); ?>,
                  z: <?php echo json_encode($cc_pr_biaya_hidup); ?>,
                  icon: '<i class="fa fa-money"></i>',
                  formattedY: formatNumber(<?php echo json_encode($cc_pr_biaya_hidup); ?>)
              },
              {
                  name: 'Cicilan Rumah',
                  y: <?php echo json_encode($cc_pr_cicilan_rumah); ?>,
                  z: <?php echo json_encode($cc_pr_cicilan_rumah); ?>,
                  icon: '<i class="fa fa-home"></i>',
                  formattedY: formatNumber(<?php echo json_encode($cc_pr_cicilan_rumah); ?>)
              },
              {
                  name: 'Cicilan Mobil',
                  y: <?php echo json_encode($cc_pr_cicilan_mobil); ?>,
                  z: <?php echo json_encode($cc_pr_cicilan_mobil); ?>,
                  icon: '<i class="fa fa-car"></i>',
                  formattedY: formatNumber(<?php echo json_encode($cc_pr_cicilan_mobil); ?>)
              },
              {
                  name: 'Cicilan Gadget',
                  y: <?php echo json_encode($cc_pr_cicilan_gadget); ?>,
                  z: <?php echo json_encode($cc_pr_cicilan_gadget); ?>,
                  icon: '<i class="fa fa-mobile"></i>',
                  formattedY: formatNumber(<?php echo json_encode($cc_pr_cicilan_gadget); ?>)
              },
              {
                  name: 'Cicilan Lainnya',
                  y: <?php echo json_encode($cc_pr_cicilan_lainnya); ?>,
                  z: <?php echo json_encode($cc_pr_cicilan_lainnya); ?>,
                  icon: '<i class="fa fa-credit-card"></i>',
                  formattedY: formatNumber(<?php echo json_encode($cc_pr_cicilan_lainnya); ?>)
              },
              {
                  name: 'Biaya Anak',
                  y: <?php echo json_encode($cc_pr_biaya_anak); ?>,
                  z: <?php echo json_encode($cc_pr_biaya_anak); ?>,
                  icon: '<i class="fa fa-child"></i>',
                  formattedY: formatNumber(<?php echo json_encode($cc_pr_biaya_anak); ?>)
              },
              {
                  name: 'Biaya Orang Tua',
                  y: <?php echo json_encode($cc_pr_biaya_ortu); ?>,
                  z: <?php echo json_encode($cc_pr_biaya_ortu); ?>,
                  icon: '<i class="fa fa-heart"></i>',
                  formattedY: formatNumber(<?php echo json_encode($cc_pr_biaya_ortu); ?>)
              },
              {
                  name: 'Biaya Lainnya',
                  y: <?php echo json_encode($cc_pr_biaya_lainnya); ?>,
                  z: <?php echo json_encode($cc_pr_biaya_lainnya); ?>,
                  icon: '<i class="fa fa-money"></i>',
                  formattedY: formatNumber(<?php echo json_encode($cc_pr_biaya_lainnya); ?>)
              }]
          }],
          colors: [
              '#4caefe',
              '#3dc3e8',
              '#2dd9db',
              '#1feeaf',
              '#0ff3a0',
              '#00e887',
              '#23e274'
          ]
      });
    <?php } else { ?>
      Highcharts.chart('chart_4', {
          chart: {
              type: 'variablepie'
          },
          title: {
              text: '',
              align: 'left'
          },
          tooltip: {
              headerFormat: '',
              pointFormat: '<span style="color:{point.color}">\u25CF</span> <b>{point.icon} {point.name}:</b> {point.formattedY}<br/>',
              style: {
                  fontSize: '14px' // Set your desired font size here
              },
              useHTML: true // Enable HTML to render the icons correctly
          },
          legend: {
              itemStyle: {
                  fontSize: '14px' // Set your desired legend font size here
              }
          },
          plotOptions: {
              variablepie: {
                  dataLabels: {
                      enabled: true,
                      format: '<span class="labelspan">{point.icon} {point.name}</span>',
                      connectorColor: 'silver',
                      useHTML: true, // Enable HTML to render the icons correctly
                      allowOverlap: true,
                      crop: false,
                      overflow: 'allow'
                  }
              }
          },
          series: [{
              minPointSize: 10,
              innerSize: '20%',
              zMin: 0,
              name: 'biaya',
              borderRadius: 5,
              data: [{
                name: 'Biaya Hidup',
                y: <?php echo json_encode($cc_pr_biaya_hidup); ?>,
                z: <?php echo json_encode($cc_pr_biaya_hidup); ?>,
                icon: '<i class="fa fa-money"></i>',
                formattedY: formatNumber(<?php echo json_encode($cc_pr_biaya_hidup); ?>)
              },
              {
                name: 'Cicilan Rumah',
                y: <?php echo json_encode($cc_pr_cicilan_rumah); ?>,
                z: <?php echo json_encode($cc_pr_cicilan_rumah); ?>,
                icon: '<i class="fa fa-home"></i>',
                formattedY: formatNumber(<?php echo json_encode($cc_pr_cicilan_rumah); ?>)
              },
              {
                name: 'Cicilan Mobil',
                y: <?php echo json_encode($cc_pr_cicilan_mobil); ?>,
                z: <?php echo json_encode($cc_pr_cicilan_mobil); ?>,
                icon: '<i class="fa fa-car"></i>',
                formattedY: formatNumber(<?php echo json_encode($cc_pr_cicilan_mobil); ?>)
              },
              {
                name: 'Cicilan Gadget',
                y: <?php echo json_encode($cc_pr_cicilan_gadget); ?>,
                z: <?php echo json_encode($cc_pr_cicilan_gadget); ?>,
                icon: '<i class="fa fa-mobile"></i>',
                formattedY: formatNumber(<?php echo json_encode($cc_pr_cicilan_gadget); ?>)
              },
              {
                name: 'Cicilan Lainnya',
                y: <?php echo json_encode($cc_pr_cicilan_lainnya); ?>,
                z: <?php echo json_encode($cc_pr_cicilan_lainnya); ?>,
                icon: '<i class="fa fa-credit-card"></i>',
                formattedY: formatNumber(<?php echo json_encode($cc_pr_cicilan_lainnya); ?>)
              },
              {
                name: 'Biaya Anak',
                y: <?php echo json_encode($cc_pr_biaya_anak); ?>,
                z: <?php echo json_encode($cc_pr_biaya_anak); ?>,
                icon: '<i class="fa fa-child"></i>',
                formattedY: formatNumber(<?php echo json_encode($cc_pr_biaya_anak); ?>)
              },
              {
                name: 'Biaya Orang Tua',
                y: <?php echo json_encode($cc_pr_biaya_ortu); ?>,
                z: <?php echo json_encode($cc_pr_biaya_ortu); ?>,
                icon: '<i class="fa fa-heart"></i>',
                formattedY: formatNumber(<?php echo json_encode($cc_pr_biaya_ortu); ?>)
              },
              {
                name: 'Biaya Lainnya',
                y: <?php echo json_encode($cc_pr_biaya_lainnya); ?>,
                z: <?php echo json_encode($cc_pr_biaya_lainnya); ?>,
                icon: '<i class="fa fa-money"></i>',
                formattedY: formatNumber(<?php echo json_encode($cc_pr_biaya_lainnya); ?>)
              }
            ]
          }],
          colors: [
                  '#4caefe',
                  '#3dc3e8',
                  '#2dd9db',
                  '#1feeaf',
                  '#0ff3a0',
                  '#00e887',
                  '#23e274'
              ]
          // }]
      });
    <?php } ?>

    <?php if (strpos($user_agent, 'Mobile') !== false || strpos($user_agent, 'Android') !== false || strpos($user_agent, 'iPhone') !== false) { ?>
    const gaugeOptions = {
      chart: {
          type: 'solidgauge',
          height: 225
      },

      title: null,

      pane: {
          center: ['50%', '85%'],
          size: '140%',
          startAngle: -90,
          endAngle: 90,
          background: {
              backgroundColor:
                  Highcharts.defaultOptions.legend.backgroundColor || '#fafafa',
              borderRadius: 5,
              innerRadius: '60%',
              outerRadius: '100%',
              shape: 'arc'
          }
      },

      exporting: {
          enabled: false
      },

      tooltip: {
          enabled: false
      },

      // the value axis
      yAxis: {
          stops: [
              [0.0, '#DF5353'], // red
              [0.25, '#FFA500'], // orange
              [0.50, '#DDDF0D'], // yellow
              [0.75, '#55BF3B'] // green
          ],
          lineWidth: 0,
          tickWidth: 0,
          minorTickInterval: null,
          tickAmount: 0,
          title: {
              y: -70
          },
          labels: {
              enabled: false // Hide the labels
          }
      },

      plotOptions: {
          solidgauge: {
              borderRadius: 3,
              dataLabels: {
                  y: 5,
                  borderWidth: 0,
                  useHTML: true
              }
          }
      }
  };
    <?php } else { ?>
    const gaugeOptions = {
      chart: {
          type: 'solidgauge'
      },

      title: null,

      pane: {
          center: ['50%', '85%'],
          size: '140%',
          startAngle: -90,
          endAngle: 90,
          background: {
              backgroundColor:
                  Highcharts.defaultOptions.legend.backgroundColor || '#fafafa',
              borderRadius: 5,
              innerRadius: '60%',
              outerRadius: '100%',
              shape: 'arc'
          }
      },

      exporting: {
          enabled: false
      },

      tooltip: {
          enabled: false
      },

      // the value axis
      yAxis: {
          stops: [
              [0.0, '#DF5353'], // red
              [0.25, '#FFA500'], // orange
              [0.50, '#DDDF0D'], // yellow
              [0.75, '#55BF3B'] // green
          ],
          lineWidth: 0,
          tickWidth: 0,
          minorTickInterval: null,
          tickAmount: 0,
          title: {
              y: -70
          },
          labels: {
              enabled: false // Hide the labels
          }
      },

      plotOptions: {
          solidgauge: {
              borderRadius: 3,
              dataLabels: {
                  y: 5,
                  borderWidth: 0,
                  useHTML: true
              }
          }
      }
  };
    <?php } ?>

// The RPM gauge
const chartRpm = Highcharts.chart(
    'container', Highcharts.merge(gaugeOptions, {
        yAxis: {
            min: 0,
            max: 100,
            title: {
                text: ''
            }
        },

        series: [{
            name: 'UP Jiwa',
            data: [<?php echo number_format((float)$up, 2, '.', '') ?>],
            dataLabels: {
                format:
                '<div style="text-align:center">' +
                <?php if (strpos($user_agent, 'Mobile') !== false || strpos($user_agent, 'Android') !== false || strpos($user_agent, 'iPhone') !== false) { ?>
                  <?php if ($up > 75) { ?>
                    '<i class="fa fa-handshake-o" style="font-size:32px;left:-102px;color:#fff;top:36px;position:relative"></i><br/>' +
                  <?php } else if ($up > 50) {  ?>
                    '<i class="fa fa-shield" style="font-size:32px;left:-102px;color:#fff;top:36px;position:relative"></i><br/>' +
                  <?php } else if ($up > 25) {  ?>
                    '<div class="cracked-heart" style="left:-100px;top:36px;display:inline-block"><i class="fa fa-heart"></i><i class="fa fa-bolt" style="font-size:25px; top:8px;left:14px"></i></div><br/>' +
                  <?php } else { ?>
                    '<i class="fa fa-asterisk" style="font-size:32px;left:-102px;color:#fff;top:36px;position:relative"></i><br/>' +
                  <?php } ?>
                <?php } else { ?>
                  <?php if ($up > 75) { ?>
                    '<i class="fa fa-handshake-o" style="left:-192px;top:36px;font-size:25px;position:relative;color:#fff"></i><br/>' +
                  <?php } else if ($up > 50) {  ?>
                    '<i class="fa fa-shield" style="left:-192px;top:36px;font-size:25px;position:relative;color:#fff"></i><br/>' +
                  <?php } else if ($up > 25) {  ?>
                    '<div class="cracked-heart" style="left:-192px;top:36px;display:inline-block"><i class="fa fa-heart"></i><i class="fa fa-bolt" style="font-size:25px; top:10px;left:18px"></i></div><br/>' +
                  <?php } else { ?>
                    '<i class="fa fa-asterisk" style="left:-192px;top:36px;font-size:25px;position:relative;color:#fff"></i><br/>' +
                  <?php } ?>
                <?php } ?>
                '<span style="font-size:25px">{y:.1f}%</span><br/>' +
                '</span>' +
                '</div>'
            },
            tooltip: {
                valueSuffix: ' Nilai UP Jiwa Ideal'
            }
        }]

    }));

const chartRpm2 = Highcharts.chart(
    'container2', Highcharts.merge(gaugeOptions, {
        yAxis: {
            min: 0,
            max: 100,
            title: {
                text: ''
            }
        },

        series: [{
            name: 'UP Sakit Kritis',
            data: [<?php echo number_format((float)$up_kritis, 2, '.', '') ?>],
            dataLabels: {
                format:
                '<div style="text-align:center">' +
                <?php if (strpos($user_agent, 'Mobile') !== false || strpos($user_agent, 'Android') !== false || strpos($user_agent, 'iPhone') !== false) { ?>
                  <?php if ($up_kritis > 75) { ?>
                    '<i class="fa fa-handshake-o" style="font-size:32px;left:-102px;color:#fff;top:36px;position:relative"></i><br/>' +
                  <?php } else if ($up_kritis > 50) {  ?>
                    '<i class="fa fa-shield" style="font-size:32px;left:-102px;color:#fff;top:36px;position:relative"></i><br/>' +
                  <?php } else if ($up_kritis > 25) {  ?>
                    '<div class="cracked-heart" style="left:-100px;top:36px;display:inline-block"><i class="fa fa-heart"></i><i class="fa fa-bolt" style="font-size:25px; top:8px;left:14px"></i></div><br/>' +
                  <?php } else { ?>
                    '<i class="fa fa-asterisk" style="font-size:32px;left:-102px;color:#fff;top:36px;position:relative"></i><br/>' +
                  <?php } ?>
                <?php } else { ?>
                  <?php if ($up_kritis > 75) { ?>
                    '<i class="fa fa-handshake-o" style="left:-192px;top:36px;font-size:25px;color:#fff;position:relative"></i><br/>' +
                  <?php } else if ($up_kritis > 50) {  ?>
                    '<i class="fa fa-shield" style="left:-192px;top:36px;font-size:25px;color:#fff;position:relative"></i><br/>' +
                  <?php } else if ($up_kritis > 25) {  ?>
                    '<div class="cracked-heart" style="left:-192px;top:36px;display:inline-block"><i class="fa fa-heart"></i><i class="fa fa-bolt" style="font-size:25px; top:10px;left:18px"></i></div><br/>' +
                  <?php } else { ?>
                    '<i class="fa fa-asterisk" style="left:-192px;top:36px;font-size:25px;color:#fff;position:relative"></i><br/>' +
                  <?php } ?>
                <?php } ?>
                '<span style="font-size:25px">{y:.1f}%</span><br/>' +
                '</span>' +
                '</div>'
            },
            tooltip: {
                valueSuffix: ' Nilai UP Sakit Kritis Ideal'
            }
        }]

    }));

    // Add some life
    setInterval(() => {
        const chart = Highcharts.charts && Highcharts.charts[0];
        if (chart && !chart.renderer.forExport && chart.series && chart.series[0] && chart.series[0].points && chart.series[0].points[0]) {
            const point = chart.series[0].points[0],
                inc = Math.round((Math.random() - 0.5) * 20);

            let newVal = point.y + inc;
            if (newVal < 0 || newVal > 200) {
                newVal = point.y - inc;
            }

            point.update(newVal);
        }

    }, 3000);
    } else {
        // Offline / ORB-safe inline SVG gauge & budget breakdown fallback
        var ccFmtRp = function(val) {
            if (typeof formatNumber === 'function') {
                return 'Rp ' + formatNumber(val);
            }
            return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
        };
        var ccRenderGauge = function(elId, rawVal, subtitle) {
            var el = document.getElementById(elId);
            if (!el) return;
            var val = Math.max(0, Number(rawVal) || 0);
            var clamped = Math.min(100, val);
            var color = clamped <= 25 ? '#DF5353' : (clamped <= 50 ? '#FFA500' : (clamped <= 75 ? '#D4A106' : '#55BF3B'));
            var arcLen = 314.16;
            var fillLen = (clamped / 100) * arcLen;
            el.innerHTML =
                '<div style="max-width:300px;margin:16px auto 8px;text-align:center;">' +
                  '<svg viewBox="0 0 240 148" style="width:100%;height:auto;display:block;overflow:visible;" role="img" aria-label="' + subtitle + ' ' + val.toFixed(1) + '%">' +
                    '<path d="M 20 130 A 100 100 0 0 1 220 130" fill="none" stroke="#EFEFEF" stroke-width="22" stroke-linecap="round"/>' +
                    (fillLen > 0 ? '<path d="M 20 130 A 100 100 0 0 1 220 130" fill="none" stroke="' + color + '" stroke-width="22" stroke-linecap="round" stroke-dasharray="' + fillLen.toFixed(2) + ' ' + arcLen + '"/>' : '') +
                    '<text x="120" y="106" text-anchor="middle" style="font-family:Montserrat,sans-serif;font-size:32px;font-weight:800;fill:' + color + ';">' + val.toFixed(1) + '%</text>' +
                    '<text x="120" y="130" text-anchor="middle" style="font-family:Montserrat,sans-serif;font-size:12px;font-weight:600;fill:#6B7280;">' + subtitle + '</text>' +
                  '</svg>' +
                '</div>';
        };
        ccRenderGauge('container', <?php echo json_encode((float) round((float)$up, 2)); ?>, 'Nilai UP Jiwa Ideal');
        ccRenderGauge('container2', <?php echo json_encode((float) round((float)$up_kritis, 2)); ?>, 'Nilai UP Sakit Kritis Ideal');

        var chart4El = document.getElementById('chart_4');
        if (chart4El) {
            var items = [
                { name: 'Biaya Hidup', val: <?php echo json_encode($cc_pr_biaya_hidup); ?>, color: '#E22528', icon: 'fa-money' },
                { name: 'Cicilan Rumah', val: <?php echo json_encode($cc_pr_cicilan_rumah); ?>, color: '#BD0306', icon: 'fa-home' },
                { name: 'Cicilan Mobil', val: <?php echo json_encode($cc_pr_cicilan_mobil); ?>, color: '#F59E0B', icon: 'fa-car' },
                { name: 'Cicilan Gadget', val: <?php echo json_encode($cc_pr_cicilan_gadget); ?>, color: '#3B82F6', icon: 'fa-mobile' },
                { name: 'Cicilan Lainnya', val: <?php echo json_encode($cc_pr_cicilan_lainnya); ?>, color: '#8B5CF6', icon: 'fa-credit-card' },
                { name: 'Biaya Anak', val: <?php echo json_encode($cc_pr_biaya_anak); ?>, color: '#10B981', icon: 'fa-child' },
                { name: 'Biaya Orang Tua', val: <?php echo json_encode($cc_pr_biaya_ortu); ?>, color: '#EC4899', icon: 'fa-heart' },
                { name: 'Biaya Lainnya', val: <?php echo json_encode($cc_pr_biaya_lainnya); ?>, color: '#14B8A6', icon: 'fa-money' }
            ];
            var total = items.reduce(function(acc, it) { return acc + (Number(it.val) || 0); }, 0);
            var rowsHtml = items.map(function(it) {
                var v = Number(it.val) || 0;
                var pct = total > 0 ? Math.round((v / total) * 100) : 0;
                return '<div style="margin-bottom:10px;text-align:left;">' +
                    '<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;font-family:Montserrat,sans-serif;font-size:12.5px;margin-bottom:4px;">' +
                      '<span style="color:#1F2937;font-weight:600;"><i class="fa ' + it.icon + '" style="color:' + it.color + ';width:18px;text-align:center;"></i> ' + it.name + '</span>' +
                      '<span style="color:#374151;font-weight:700;white-space:nowrap;">' + ccFmtRp(v) + (total > 0 ? ' (' + pct + '%)' : '') + '</span>' +
                    '</div>' +
                    '<div style="height:8px;background:#F3F4F6;border-radius:999px;overflow:hidden;">' +
                      '<div style="height:100%;width:' + pct + '%;background:' + it.color + ';border-radius:999px;"></div>' +
                    '</div>' +
                  '</div>';
            }).join('');
            chart4El.innerHTML = '<div style="max-width:680px;margin:18px auto 16px;padding:16px;background:#FAFAFB;border:1px solid #ECEEF2;border-radius:16px;">' + rowsHtml + '</div>';
        }
    }
    })();
    </script>
</body>

</html>