<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Presence</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
  <link rel="stylesheet" href="<?php echo base_url('dist/css/cc-public-figma.css?v=' . (int) @filemtime(FCPATH . 'dist/css/cc-public-figma.css')); ?>">
  <style>
    .file-upload-container {
      width: 100%;
      /*max-width: 400px;*/
      margin: auto;
      padding: 20px;
      border: 2px dashed #ccc;
      text-align: center;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .file-input {
      display: none;
    }

    .file-upload-label {
      display: block;
      padding: 13px 18px;
      background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%);
      color: white;
      border-radius: 999px;
      cursor: pointer;
      margin-bottom: 15px;
      font-family: 'Montserrat', sans-serif;
      font-size: 14px;
      font-weight: 700;
      box-shadow: 0 4px 12px rgba(189, 3, 6, 0.24);
      transition: filter 0.2s ease;
    }

    .file-upload-label:hover {
      filter: brightness(0.95);
    }

    .file-preview {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      justify-content: center;
    }

    .file-preview div {
      position: relative;
      display: inline-block;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s ease;
    }

    .file-preview div:hover {
      transform: scale(1.05);
    }

    .file-preview img {
      width: min(100%, 600px);
      max-width: 100%;
      height: auto;
      object-fit: cover;
      border-radius: 10px;
      transition: opacity 0.3s ease;
    }

    .col-md-3 img {
      max-width: 90%;
      height: auto;
    }

    .file-preview img:hover {
      opacity: 0.8;
    }

    .remove-button {
      position: absolute;
      top: -3px;
      right: -3px;
      background: red;
      color: white;
      border: none;
      border-radius: 50%;
      width: 25px;
      height: 25px;
      font-size: 16px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
      transition: background-color 0.3s ease;
    }

    .remove-button:hover {
      background-color: darkred;
    }

    .pictureprof {
      text-align: right;
      padding-right: 30px;
      width: 180px
    }

    .namaprof {
      font-family: Montserrat;
      font-size: 35px;
      font-weight: 700;
      line-height: 28.67px;
    }

    .col-md-8 {
      vertical-align: middle;
      padding: 25px 0px;
      width: calc(100% - 480px)
    }

    .editprofbutton {
      text-align: right;
      padding-right: 50px;
      width: 300px;
    }

    .editprof {
      font-family: Montserrat;
      border-radius: 12px;
      padding: 8px 20px;
      border: thin solid #DEDEDE;
      font-size: 12px;
      font-weight: 600;
      background: #fff;
      line-height: 14.63px;
    }

    .field1 {
      padding: 22px;
      border-radius: 10px;
      border: 1px solid black;
      font-family: Montserrat;
      font-size: 32px;
      font-weight: 700;
    }

    #imgPhoto {
      margin-right: -36px;
    }

    .col-md-12 {
      border: thin solid #CECECE;
      padding: 30px 60px 30px 60px;
      border-radius: 15px
    }

    .personalprof {
      border: thin solid #CECECE;
/*      margin-top: 20px;*/
      padding: 10px 10px 0px 10px;
      border-radius: 15px;
    }

    .tableprofile2 {
      display: none;
    }

    .personalinfobox {
      vertical-align: middle;
      padding: 25px 40px;
      /* width: calc(105% - 380px); */
      width: 100%;
    }

    .personalcontent {
      font-family: Montserrat;
      font-size: 15px;
      margin-top: 34px;
      padding-left: 30px;
      font-weight: 400;
      line-height: 19.29px;
      max-width: 600px;
    }

    .referalcodeprof {
      border: thin solid #CECECE;
      margin-top: 20px;
      padding: 10px 60px 30px 60px;
      border-radius: 15px;
    }

    .value-left {
      font-family: Montserrat;
      font-size: 15px;
      padding-right: 24px;
      margin-top: 10px;
      font-weight: 700;
      line-height: 14.63px;
    }

    @media (max-width: 768px) {
      .pictureprof {
        text-align: right;
        padding-right: 70px;
        width: 180px
      }

      .col-md-8 {
        vertical-align: middle;
        padding: 0px 0px;
        text-align: center;
        margin-top: 15px;
        width: 100% !important;
      }

      .value1 {
        text-align: center;
      }

      .namaprof {
        font-family: Montserrat;
        font-size: 20px;
        font-weight: 700;
        line-height: 15px;
        text-align: center;
      }

      .col-md-2,
      .col-md-5 {
        width: 100% !important;
      }

      .personalcontent {
        padding-left: 0px;
      }

      .value-left {
        padding-right: 0px !important;
      }

      .col-md-10 {
        width: 100% !important;
      }

      /*.col-md-8 {
        vertical-align: middle;
        text-align: center;
        padding: 0px 0px;
        width: calc(100% - 480px)
      }*/

      .editprof {
        font-family: Montserrat;
        border-radius: 12px;
        padding: 8px 20px;
        border: thin solid #DEDEDE;
        font-size: 12px;
        font-weight: 600;
        background: #fff;
        line-height: 14.63px;
        display: contents;
      }

      .editprofbutton {
        text-align: center;
        padding-right: 0px;
        padding-left: 0px;
        width: 100%;
        margin-bottom: 20px;
      }

      .field1 {
        padding: 22px;
        border-radius: 10px;
        border: 1px solid black;
        font-family: Montserrat;
        font-size: 12px;
        font-weight: 700;
      }

      .col-md-2 {
        text-align: center !important;
        padding-right: 15px !important;
      }



      .col-md-12 {
        border: thin solid #CECECE;
        padding: 30px 30px 0px 30px;
        border-radius: 15px
      }

      .form-control {
        width: 100% !important;
      }

      #txtLink {
        width: 100% !important;
      }

      .personalprof {
        border: thin solid #CECECE;
/*        margin-top: 20px;*/
        padding: 10px 0px 0px 0px;
        text-align: center;
        border-radius: 15px;
      }

      /* .tableprofile {
        display: none;
      }*/

      .tableprofile2 {
        display: contents;
      }

      .personalinfobox {
        vertical-align: middle;
        padding: 25px 10px;
        width: 100%;
        /*width: calc(100% - 300px)*/
      }

      .referalcodeprof {
        border: thin solid #CECECE;
        margin-top: 20px;
        padding: 10px 0px 30px 0px;
        border-radius: 15px;
      }

      #txtLink {
        font-size: 10pt !important;
      }

      #btChangePass {
        margin-bottom: 10px;
      }
    }

    @media (max-width: 440px) {

      .col-xs-12 {
        width: 100% !important;
      }
    }
  </style>
</head>

<body class="bd-absence hold-transition cc-figma-body cc-pub-body cc-pub-presence">
  <header class="cc-pub-hero">
    <div class="cc-pub-hero-inner">
      <div class="cc-pub-hero-top">
        <a href="<?php echo base_url('home'); ?>" class="cc-pub-brand">
          <img src="<?php echo base_url('dist/img/logo_white.png'); ?>" alt="Connect Collaborate" />
          <span>CONNECT</span>
        </a>
        <a href="<?php echo base_url('absence'); ?>" class="cc-pub-back">&larr; Absensi</a>
      </div>
      <h1 class="cc-pub-title">QR Presence</h1>
      <p class="cc-pub-sub">Informasi kehadiran dan lokasi aktif Anda</p>
    </div>
  </header>

  <main class="cc-pub-shell">
    <div id="flash-message" class="alert alert-success" style="display: none;"></div>
    <div id="toastContainer"></div>
    <div id="snake-message" class="alert alert-success" style="display: none;"></div>
    <div class="col-lg-12" style="padding:0;float:none;">

      <form id="productView" method="POST" action="<?php echo base_url() ?>Home/profile">
        <section class="content" style="padding:0 !important">
          <div class="row">
            <div class="col-xs-12">
              <div class="box-body" style="background: #fff; border-radius: 15px;">

                <div class="col-md-12 d_none">
                  <div class="col-md-2" style="width: 180px">
                    <img src="<?php echo base_url() ?>uploads/profile/<?php echo $users->Photo ?>" onerror="this.src=base_url + 'dist/img/default-photo.png'" id="imgPhoto" style="border-radius: 100%;width: 110px;height: 110px" />
                    <button class="badge btn btn-warning vfield1" type="button" id="btUploadPhoto" style="position:relative;top:-32px;padding:10px;border-radius: 100%"><span class="fa fa-camera"></span></button>
                    <input type="file" class="d_none" id="fnPhoto" name="fnPhoto" accept="image/jpeg, image/png" />
                    <input type="hidden" id="photoUrl" name="photoUrl" value="<?php echo $users->Photo ?>" />
                  </div>
                  <div class="col-md-5">
                    <p class="namaprof">
                      <span class="value1" id="valName"><?php echo $users->employee_name ?></span>
                    </p>
                    <p class="value1" style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 19.29px;"><?php echo $users->Position ?></p>
                  </div>
                  <div class="col-md-4 text-center">
                    <?php // if ($this->session->userdata("position") == "Advisor") { ?>
                      <button type="button" id="btSubmitAbsence" class="btn btn-success" style="font-family: Montserrat;border-radius:12px;padding:8px 20px;border: thin solid #DEDEDE;font-size: 12px;font-weight: 600;line-height: 14.63px">Submit Absensi &nbsp;<span class="fa fa-map-marker"></span></button>
                      <br /><br />
                    <?php // } ?>
                  </div>
                </div>

                <div class="col-md-12 personalprof">
                  <div class="col-md-3" style="padding: 15px 0px">
                    <input type="hidden" id="qr" name="qr" value="<?php echo $qr->qrCode ?>" />
                    <?php 
                    $outputPath = "dist/qr/qr_absence_".time().".png";
                    $logoPath = "dist/img/logo_red.png";

                    $qrgen->print($outputPath, $logoPath, md5($qr->qrCode.$this->session->userdata("userID").time()), "270px", "270px");
                    ?>
                    <div style="width: 270px;">
                    <center><b style="font-size:13pt"><?php echo $qr->qrName ?></b></center></div>
                  </div>
                  <div class="col-md-9" style="padding: 0px 0px">
                    <p style="font-family: Montserrat;font-size: 24px;font-weight: bold;line-height: 14.63px;">
                      <!-- <?php if ($qr->qrType == "quests") { ?>
                        <span class="fa fa-star"></span> &nbsp;<?php echo $qr->qrName ?>
                        <span class="badge label-danger"><?php echo ucfirst($qr->qrType) ?></span>
                      <?php } else { ?>
                        <span class="fa fa-calendar"></span> &nbsp;Attendance information
                      <?php } ?> -->
                    </p>
                    <div style="margin-top: 30px">
                      <table width="100%" class="tableprofile">
                        <tr>
                          <td valign="top">
                            <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Address Locations</div>
                            <div class="value-left">
                              <input type="hidden" id="hid_address" name="hid_address" />
                              <input type="hidden" id="hid_city" name="hid_city" />
                              <input type="hidden" id="hid_country" name="hid_country" />
                              <span class="value2" id="span_addr">-</span>
                            </div>
                          </td>
                          <td width="35%" valign="top">
                            <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Atts Time</div>
                            <div style="font-family: Montserrat;font-size: 15px;margin-top:10px;font-weight: 700;line-height: 14.63px;">
                              <span class="value2" id="clock"></span>
                              <input type="hidden" id="base_time" name="base_time" value="<?php echo time() * 1000; ?>" />
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td style="padding-top: 30px" colspan="2">
                            <div style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 12px;">Keterangan</div>
                            <div>
                              <textarea id="txtKeterangan" name="txtKeterangan" class="form-control" rows="4" style="width:100% !important;padding:12px;border-radius: 10px;border: 1px solid black;font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;"></textarea>
                            </div>
                          </td>
                        </tr>
                        <tr class="d_none">
                          <td colspan="2">
                            <div class="file-upload-container">
                              <input type="file" id="file-upload" class="file-input d_none" multiple>
                              <label for="file-upload" class="file-upload-label">
                                Tap to upload files or drag them here
                              </label>
                              <div class="file-preview" id="file-preview"></div>
                            </div>
                          </td>
                        </tr>
                      </table>
                    </div>
                  </div>
                </div>

                <div class="col-md-12 referalcodeprof d_none" style="padding:20px">
                  <div id="maps" style="width: 100%;height: 520px">
                    <!-- Maps Here... -->
                  </div>
                </div>

              </div>
            </div>
          </div>
        </section>
      </form>
    </div>
  </main>
  <!-- ./wrapper -->
  <script src="https://maps.googleapis.com/maps/api/js?key=REDACTED_GOOGLE_API_KEY&callback=initMap" defer></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/presence.js?t=<?php echo time() ?>"></script>
</body>

</html>