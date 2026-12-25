<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Market Research</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
  <link rel="stylesheet" href="<?php echo base_url('dist/css/cc-public-figma.css?v=' . (int) @filemtime(FCPATH . 'dist/css/cc-public-figma.css')); ?>">

  <style>
    /* Custom styling for nav tabs */
    .nav-container {
      text-align: center;
      /* Center the tabs within the container */
      margin: 20px;
      /* Add margin around the container */
    }

    .nav-tabs {
      display: inline-block;
      /* Display tabs as inline-block */
      border-bottom: none;
      /* Remove the bottom border */
    }

    .nav-tabs>li>a {
      display: inline-flex;
      /* Use inline-flex to align icon and text */
      align-items: center;
      /* Center the icon and text vertically */
      padding: 12px 24px;
      /* Increase padding */
      font-size: 20px;
      /* Increase font size */
      color: white;
      /* Text color */
      background-color: #BEBEBE;
      /* Inactive tab background color */
      border-radius: 15px;
      /* Optional: Rounded corners */
      text-decoration: none;
      outline: none;
      /* Remove default focus outline */
      height: 110px;
      width: 230px;
      padding-left: 5px;
      transition: all 360ms;
      -moz-transition: all 360ms;
      -webkit-transition: all 360ms;
      -ms-transition: all 360ms;
      -o-transition: all 360ms;
    }

    .nav-tabs>li>a:hover {
      background-color: #C40000;
      color: white;
    }

    /* Styling for the active tab */
    .nav-tabs>li.active>a,
    .nav-tabs>li>a.pass,
    .nav-tabs>li.active>a:hover,
    .nav-tabs>li.active>a:focus {
      background-color: #C40000;
      /* Active tab background color */
      color: white;
      /* Active tab text color */
      outline: none;
      /* Remove focus outline */
      height: 110px;
      width: 230px;
    }

    /* Styling for the icon */
    .nav-tabs>li>img {
      margin-right: 10px;
      /* Add margin to the right of the icon */
    }

    /* Styling the tab content container */
    .tab-content {
      padding: 20px;
      border: 1px solid #ddd;
      border-radius: 15px;
      /* Round all corners */
      border-top: none;
      /* Remove top border to match tabs */
    }

    /* Container style */
    .containers {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      /* Define two equal columns */
      gap: 20px;
      /* Gap between grid items */
      width: 100%;
      /* Container takes full width */
      margin-bottom: 20px;
      /* Optional spacing below the container */
    }


    /* Content box style */
    .content-box {
      background-color: white;
      padding: 10px;
      border-radius: 10px;
      border: 1px solid #ddd;
      box-sizing: border-box;
      /* Include padding and border in width */
      width: 100%;
      /* Allow the content box to occupy the full column width */
      margin-bottom: 20px;
      /* Optional spacing below the content box */
    }

    /* Next button style */
    .next-button {
      background-color: red;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      grid-column: span 2;
      /* Make the button span both columns */
      justify-self: end;
      /* Align button to the right */
      margin-top: 20px;
      /* Space above the button */
    }

    .next-button:hover {
      background-color: darkred;
    }

    .tabsmall {
        width: 15.66%;
        margin-right: 1%;
      }

    @media (max-width: 768px) {
      .tabsmall {
        width: 57.5%;
        margin-right: 2.5%;
      }

      .form__input {
        width: 100% !important;
      }

      .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
      }

      .col-xs-12,
      .box-body,
      .wrapper .tab-content,
      .content-box > .col-md-6,
      .content-box > .col-md-12 {
        padding-left: 0 !important;
        padding-right: 0 !important;
      }

      .wrapper .tab-content {
        padding: 0 !important;
      }

      .content-box {
        padding: 18px 16px !important;
      }

      .text-right {
        padding-right: 0 !important;
      }

      hr {
        margin-left: 0 !important;
        width: 100% !important;
      }

      .nav-tabs.horizontal {
      display: flex;
      flex-wrap: nowrap;
      overflow-x: auto;
      overflow-y: hidden;
      -webkit-overflow-scrolling: touch; /* Optional: smooth scrolling on iOS */
    }

    .nav-tabs.horizontal li {
      flex: 0 0 auto;
    }

    .containers {
      display: grid;
      grid-template-columns: repeat(1, 1fr);
      /* Define two equal columns */
      gap: 20px;
      /* Gap between grid items */
      width: 100%;
      /* Container takes full width */
      margin-bottom: 20px;
      /* Optional spacing below the container */
    }

    }
  </style>
</head>

<?php $cc_has_custom_figma_nav = true; ?>
<body class="bd-finansial hold-transition sidebar-mini bd-gray cc-figma-body cc-pub-body cc-pub-form">
  <header class="cc-pub-hero">
    <div class="cc-pub-hero-inner">
      <div class="cc-pub-hero-top">
        <a href="<?php echo base_url('home'); ?>" class="cc-pub-brand">
          <img src="<?php echo base_url('dist/img/logo_white.png'); ?>" alt="Connect Collaborate" />
          <span>CONNECT COLLABORATE</span>
        </a>
      </div>
      <h1 class="cc-pub-title">Market Research</h1>
      <p class="cc-pub-sub">Analisa Profil &amp; Perencanaan Keuangan Anda</p>
    </div>
  </header>
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <div class="wrapper">

    <!-- Header Navbar: style can be found in header.less -->
    <?php // require("includes/header.php") ?>

    <!-- Left side column. contains the logo and sidebar -->
    <?php // require("includes/navigation.php") ?>
    <input type="hidden" id="token" name="token" value="<?php echo $token ?>">
    <input type="hidden" id="type" name="type" value="<?php echo $type ?>">
    <div class="content">
      
      <section class="content-header">
        <!-- <a href="<?php echo base_url() ?>Productivity">
          <button type="button" class="btn-start icon pull-right" style="padding:5px 10px;border-radius: 100%" id="btclose">&times;</button>
        </a> -->
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          Market Research
        </h1>
        <p style="font-family: Montserrat;color:#000;font-size: 13px;font-weight: 300;line-height: 18.29px;">Productivity Support</p>
      </section>

      <!-- <form id="productView" method="POST" action="<?php echo base_url() ?>User"> -->
        <section class="content">
          <div class="hero-unit" style="height: 154px;width: auto;color:#fff;margin-top:24px;margin-left: 10px;margin-right: 10px;border-radius:12px;padding:1px;background-color:#fff;background-repeat:no-repeat;background-position: center">
            <div class="nav-container" >
              <ul class="nav nav-tabs horizontal" style="width: 100%;">
                <li class="active tabsmall">
                  <a href="#profile" id="tab1" aria-selected="false" style="width:100%; font-size: 20px; display: inline-block;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;margin-top: 10px;">
                      <img width="32px" src="<?php echo base_url() ?>dist/img/icon_klaim.png" alt="Profile" />
                      Profile
                      <br>
                      <br>
                      <p style="font-family: Montserrat;font-size: 10px;font-weight: 300;">My Profile Data</p>
                    </div>
                  </a>
                </li>
                <li class="tabsmall">
                  <a href="#goals" id="tab2" aria-selected="false" style="width:100%; font-size: 20px; display: inline-block;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;margin-top: 10px;">
                      <img width="32px" src="<?php echo base_url() ?>dist/img/icon/goals.png" alt="Goals Icon" />
                      Goals
                      <br>
                      <br>
                      <p style="font-family: Montserrat;font-size: 10px;font-weight: 300;">My Financial Goals</p>
                    </div>
                  </a>
                </li>
                <li class="tabsmall">
                  <a href="#savings" aria-selected="false" style="width:100%; font-size: 20px;" id="tab3">
                    <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;">
                      <img width="32px" src="<?php echo base_url() ?>dist/img/icon/money.png" alt="Saving Icon" />
                      Savings
                      <br>
                      <br>
                      <p style="font-family: Montserrat;font-size: 10px;font-weight: 300;">My Savings</p>
                    </div>
                  </a>
                </li>
                <li class="tabsmall">
                  <a href="#spending" style="width:100%; font-size: 20px;" id="tab4" aria-selected="false">
                    <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;">
                      <img width="32px" src="<?php echo base_url() ?>dist/img/icon/spending.png" alt="Spending Icon" />
                      Spending
                      <br>
                      <br>
                      <p style="font-family: Montserrat;font-size: 10px;font-weight: 300;">Tipe Spending Saya</p>
                    </div>
                  </a>
                </li>
                <li class="tabsmall">
                  <a href="#protection" style="width:100%;font-size: 20px;" id="tab5" aria-selected="false">
                    <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;">
                      <img width="32px" src="<?php echo base_url() ?>dist/img/icon/protect.png" alt="Protection Icon" />
                      Protection
                      <br>
                      <br>
                      <p style="font-family: Montserrat;font-size: 10px;font-weight: 300;">Proteksi yang di miliki</p>
                    </div>
                  </a>
                </li>
                <li class="tabsmall">
                  <a href="#investment" style="width:100%; font-size: 20px;" id="tab6" aria-selected="false">
                    <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;">
                      <img width="32px" src="<?php echo base_url() ?>dist/img/icon/invest.png" alt="Protection Icon" />
                      Investment
                      <br>
                      <br>
                      <p style="font-family: Montserrat;font-size: 10px;font-weight: 300;">Investasi yang di miliki</p>
                    </div>
                  </a>
                </li>
              </ul>
            </div>
          </div>
          <!-- End of Banner -->

          <div class="row">
            <div class="col-xs-12">
              <div class="box-body" style="padding-right: 0px">
                <div class="nav-tabs-custom" style="margin-top: 25px;box-shadow: none">

                    <div class="tab-content" style="padding:0;border:none">
                        <div class="tab-content" style="padding:0;border:none">
                    <div class="tab-pane active" id="profile">
                            
                        <div class="content-box" style="padding: 50px">
                            <div class="col-md-12">
                              <h4><b>Questionaire Profile</b></h4>
                            </div>
                            <div class="col-md-6">
                               <br>
                                <b style="font-size: 14px">Nama</b>
                                <div style="display: flex;margin-top: 10px;">
                                    <input type="text" id="txtname" name="name" value="<?php echo $this->session->userdata('name') ?>" required class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                </div>
                                <div class="error" style="margin-top: 18px;" id="error_name"></div>
                            </div>
                            <div class="col-md-6">
                              <br>
                              <b style="font-size: 14px">Jenis Kelamin</b>
                              <br><br>
                              <div class="radio-container">
                                  <input type="radio" id="radio_male" name="gender" value="M" <?php echo $this->session->userdata('Sex') == "M" ? "checked" : "" ?>>
                                  <label for="radio_male">Male</label>
                                  &nbsp;&nbsp;
                                  <input type="radio" id="radio_female" name="gender" value="F" <?php echo $this->session->userdata('Sex') == "F" ? "checked" : "" ?>>
                                  <label for="radio_female">Female</label>
                              </div>
                              <div class="error" style="margin-top: 18px;" id="error_gender"></div>
                            </div>
                            <div class="clear"></div>
                            <hr style="border: 1px solid #BBB;width: 96%;margin:40px 0px 10px 0px">
                            <div class="col-md-6">
                              <br>
                              <b style="font-size: 14px">Email</b>
                              <div style="display: flex; margin-top: 10px;">
                                  <input type="email" id="txtemail" name="email" value="<?php echo $this->session->userdata('email') ?>" required class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                              </div>
                              <div class="error" style="margin-top: 18px;" id="error_email"></div>
                            </div>
                            <div class="col-md-6">
                              <br/>
                              <b style="font-size: 14px">Address</b>
                              <div style="display: flex; margin-top: 10px;">
                                  <input type="text" id="txtaddress" name="address" class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                              </div>
                              <div class="error" style="margin-top: 18px;" id="error_address"></div>
                            </div>
                            <div class="clear"></div>
                            <hr style="border: 1px solid #BBB;width: 96%;margin:40px 0px 10px 0px">
                            <div class="col-md-6">
                              <br/>
                              <b style="font-size: 14px">Phone</b>
                              <div style="display: flex; margin-top: 10px;">
                                  <input type="text" id="txtphone" name="phone" class="form__input" value="<?php echo $this->session->userdata('phone') ?>" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                              </div>
                              <div class="error" style="margin-top: 18px;" id="error_phone"></div>
                            </div>
                            <div class="col-md-6">
                              <br/>
                              <b style="font-size: 14px;">Tanggal Lahir</b>
                              <div style="display: flex;margin-top: 10px;">
                                  <input type="date" id="txtdob" name="dob" class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                              </div>
                              <div class="error" style="margin-top: 18px;" id="error_dob"></div>
                            </div>
                            <div class="clear"></div>
                            <hr style="border: 1px solid #BBB;width: 96%;margin:40px 0px 10px 0px">
                            <div class="col-md-6">
                              <br/>
                              <b style="font-size: 14px">Jumlah Tanggungan Orang Tua</b>
                              <div style="display: flex; margin-top: 10px;">
                                  <input type="text" id="txttanggungan" name="tanggungan" class="form__input" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                              </div>
                              <div class="error" style="margin-top: 18px;" id="error_tanggungan"></div>
                            </div>
                            <div class="col-md-6">
                              <br/>
                              <b style="font-size: 14px">Jumlah Tanggungan Anak</b>
                              <div style="display: flex; margin-top: 10px;">
                                  <input type="text" id="txttanggungan2" name="tanggungan2" class="form__input" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                              </div>
                              <div class="error" style="margin-top: 18px;" id="error_tanggungan2"></div>
                            </div>
                            <div class="clear"></div>

                            <!-- Add the red Next button -->
                            <!-- <button class="next-button">Next</button> -->
                        </div>

                    </div>

                    <div class="tab-pane" id="goals">
                      <div class="containers">
                        <div class="content-box" style="padding:30px">
                          <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">My financial goals (maksimal pilih 3)</div>
                          <div style="margin-top: 14px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Melunasi hutang dan bisa bernapas lega">&nbsp;
                            Melunasi hutang dan bisa bernapas lega</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Membeli rumah pertama & bebas dari kontraktor">&nbsp;
                            Membeli rumah pertama & bebas dari kontraktor</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Menikmati hidup ( travelling, melakukan hobi, beli mobil )">&nbsp;
                            Menikmati hidup ( travelling, melakukan hobi, beli mobil )</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Menyiapkan anak bisa kuliah di tempat terbaik">&nbsp;
                            Menyiapkan anak bisa kuliah di tempat terbaik</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Menyiapkan pesiun yang asik & tidak bergantung dengan orang lain">&nbsp;
                            Menyiapkan pesiun yang asik & tidak bergantung dengan orang lain</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Menyiapkan warisan">&nbsp;
                            Menyiapkan warisan</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Charity & kegiatan sosial">&nbsp;
                            Charity & kegiatan sosial</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Ibadah keagamaan">&nbsp;
                            Ibadah keagamaan</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" id="lainnya" name="goals" class="goals" value="Lainnya">&nbsp;
                            Lainnya</label>
                        </div>
                        <div style="display: flex; margin-left: 15px;">
                            <input type="email" id="goals_lainnya" name="goals_lainnya" required class="form__input" style="border-radius: 20px;width:80%;margin-top: 8px; padding: 4px;">
                        </div>
                        <div class="error" style="margin-top: 18px" id="error_goals"></div>

                        <!-- Add the red Next button -->
                        <!-- <button class="next-button">Next</button> -->
                      </div>
                    </div>

                  </div>
                  <div class="tab-pane" id="savings">
                    <div class="containers">
                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Cara Saya menabung setiap bulan</div>

                        <div style="margin-top: 14px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="saving" class="saving" value="Jumlahnya rutin & konsisten setiap bulan">&nbsp;
                            Jumlahnya rutin & konsisten setiap bulan</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="saving" class="saving" value="Rutin nabung bila ada maunya (beli rumah/liburan/hobi)">&nbsp;
                            Rutin nabung bila ada maunya (beli rumah/liburan/hobi)</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="saving" class="saving" value="Menabung jika ada uang lebih">&nbsp;
                            Menabung jika ada uang lebih</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="saving" class="saving" value="Hampir setiap bulan, uang habis terus">&nbsp;
                            Hampir setiap bulan, uang habis terus</label>
                        </div>
                        <div class="error" style="margin-top: 18px" id="error_saving"></div>
                      </div>

                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Dana darurat yang saya miliki</div>

                        <div style="margin-top: 14px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="dana" class="dana" value="Di atas 6 kali pengeluaran bulanan">&nbsp;
                            Di atas 6 kali pengeluaran bulanan</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="dana" class="dana" value="3-6 kali pengeluaran bulanan">&nbsp;
                            3-6 kali pengeluaran bulanan</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="dana" class="dana" value="Dibawah 3 kali pengeluaran bulanan">&nbsp;
                            Dibawah 3 kali pengeluaran bulanan</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="dana" class="dana" value="Tidak punya ( Kadang ada/ tidak ada )">&nbsp;
                            Tidak punya ( Kadang ada/ tidak ada )</label>
                        </div>
                        <div class="error" style="margin-top: 18px" id="error_dana"></div>
                      </div>

                      <div class="content-box" style="height: 270px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Rutin menyisihkan 10-20% penghasilan untuk dana masa depan ( pendidikan anak & pensiun )</div>

                        <div style="margin-top: 14px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="pensiun" class="pensiun" value="Ya">&nbsp;
                            Ya</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="pensiun" class="pensiun" value="Tidak">&nbsp;
                            Tidak</label>
                        </div>
                        <div class="error" style="margin-top: 18px" id="error_pensiun"></div>

                      </div>
                    </div>

                  </div>
                  <div class="tab-pane" id="spending">
                    <div class="containers">
                      <div class="content-box" style="margin-bottom: 0px; padding:30px">

                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Tipe spending saya</div>

                        <div style="margin-top: 14px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="spending" class="spending" value=">Merencanakan dan mencatat semua pembelian">&nbsp;
                            Merencanakan dan mencatat semua pembelian</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="spending" class="spending" value="Merencanakan pembelian tapi tidak mencatat">&nbsp;
                            Merencanakan pembelian tapi tidak mencatat</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="spending" class="spending" value="Cenderung spontan tanpa perencanaan sebelumnya">&nbsp;
                            Cenderung spontan tanpa perencanaan sebelumnya</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="spending" class="spending" value="Membeli semua barang yang saya mau">&nbsp;
                            Membeli semua barang yang saya mau</label>
                        </div>
                        <div class="error" style="margin-top: 18px" id="error_spending"></div>

                      </div>

                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Total spending saya</div>

                        <div style="margin-top: 14px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="amount" class="amount" value="10%-30% dari penghasilan /bln">&nbsp;
                            >10%-30% dari penghasilan /bln</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="amount" class="amount" value="30%-50% dari penghasilan /bln">&nbsp;
                            30%-50% dari penghasilan /bln</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="amount" class="amount" value="50%-70% dari penghasilan /bln">&nbsp;
                            50%-70% dari penghasilan /bln</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="amount" class="amount" value=">70% dari penghasilan /bln">&nbsp;
                            >70% dari penghasilan /bln</label>
                        </div>
                        <div class="error" style="margin-top: 18px" id="error_amount"></div>

                        <!-- <button class="next-button ">Next</button> -->
                      </div>
                    </div>
                  </div>

                  <div class="tab-pane" id="protection">
                          <div class="containers">
                            <div class="content-box" style="margin-bottom: 0px; padding:30px">
                              <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Jenis proteksi yang saya miliki saat ini (Boleh pilih lebih dari satu)</div>

                              <div style="margin-top: 14px;">
                                <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="proteksi" class="proteksi" id="jiwa" value="Asuransi jiwa">&nbsp;
                                Asuransi jiwa &nbsp;<button type="button" style="padding:6px 30px" data-ans="Asuransi jiwa" class="btn-start btDetailJiwa">Detail</button></label>
                              </div>
                              <div style="margin-top: 10px;">
                                <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="proteksi" class="proteksi" id="rs" value="Kartu asuransi rumah sakit (pribadi / kantor)">&nbsp;
                                Kartu asuransi rumah sakit (pribadi / kantor) &nbsp;<button type="button" style="padding:6px 30px" data-ans="Kartu asuransi rumah sakit (pribadi / kantor)" class="btn-start btDetailRS">Detail</button></label>
                              </div>
                              <div style="margin-top: 10px;">
                                <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="proteksi" class="proteksi" id="kritis" value="Sakit kritis">&nbsp;
                                Sakit kritis &nbsp;<button type="button" data-ans="Sakit kritis" style="padding:6px 30px" class="btn-start btDetail">Detail</button></label>
                              </div>
                              <div style="margin-top: 10px;">
                                <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="proteksi" class="proteksi" value="Proteksi Hutang">&nbsp;
                                Proteksi Hutang</label>
                              </div>
                              <div style="margin-top: 10px;">
                                <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="proteksi" class="proteksi" value="Warisan">&nbsp;
                                Warisan</label>
                              </div>
                              <div style="margin-top: 10px;">
                                <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="proteksi" class="proteksi" id="no-protection" value="Belum memiliki asuransi">&nbsp;
                                Belum memiliki asuransi</label>
                              </div>
                              <div class="error" style="margin-top: 18px" id="error_proteksi"></div>

                            </div>

                            <div class="content-box" style="margin-bottom: 0px; padding:30px">
                              <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Alokasi budget rutin untuk proteksi</div>

                              <div style="margin-top: 14px;">
                                <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="budget" class="budget" value="10%-30% dari penghasilan /bln">&nbsp;
                                10%-30% dari penghasilan /bln</label>
                              </div>
                              <div style="margin-top: 10px;">
                                <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="budget" class="budget" value="30%-50% dari penghasilan /bln">&nbsp;
                                30%-50% dari penghasilan /bln</label>
                              </div>
                              <div style="margin-top: 10px;">
                                <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="budget" class="budget" value="50%-70% dari penghasilan /bln">&nbsp;
                                50%-70% dari penghasilan /bln</label>
                              </div>
                              <div style="margin-top: 10px;">
                                <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="budget" class="budget" value=">70% dari penghasilan /bln">&nbsp;
                                >70% dari penghasilan /bln</label>
                              </div>
                              <div class="error" style="margin-top: 18px" id="error_budget"></div>

                            </div>
                          </div>
                  </div>

                  <div class="tab-pane" id="investment">
                    <div class="containers">
                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Apakah saya rutin berinvestasi</div>

                        <div style="margin-top: 14px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="investasi" class="investasi" value="Ya, saya selalu menyisihkan sebagian penghasilan saya untuk berinvestasi">&nbsp;
                            Ya, saya selalu menyisihkan sebagian penghasilan saya untuk berinvestasi</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="investasi" class="investasi" value="Kadang-kadang sesuai keadaan">&nbsp;
                            Kadang-kadang sesuai keadaan</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="investasi" id="chkNotInvest" class="investasi" value="Tidak, saya tidak berinvestasi">&nbsp;
                            Tidak, saya tidak berinvestasi</label>
                        </div>
                        <div class="error" style="margin-top: 18px" id="error_investment"></div>

                      </div>

                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Saya berinvestasi di ( boleh pilih lebih dari satu )</div>

                        <div style="margin-top: 14px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Logam mulia">&nbsp;
                            Logam mulia</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Deposito">&nbsp;
                            Deposito</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Obligasi">&nbsp;
                            Obligasi</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Reksa dana">&nbsp;
                            Reksa dana</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Saham">&nbsp;
                            Saham</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Peer to peer landing">&nbsp;
                            Peer to peer landing</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Properti">&nbsp;
                            Properti</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Valuta asing">&nbsp;
                            Valuta asing</label>
                        </div>
                        <div class="error" style="margin-top: 18px" id="error_rencana"></div>

                        <!-- <a id="mn-client" href="<?php echo base_url(); ?>checkfin/result"><button class="next-button">Next</button></a> -->
                      </div>

                      <div class="content-box" style="margin-bottom: 0px; padding:30px">
                        <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Alokasi dana untuk investasi saya</div>

                        <div style="margin-top: 14px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="fund" class="fund" value="< 10% dari penghasilan /bln">&nbsp;
                          < 10% dari penghasilan /bln</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="fund" class="fund" value="10%-20% dari penghasilan /bln">&nbsp;
                          10%-20% dari penghasilan /bln</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="fund" class="fund" value="20%-30% dari penghasilan /bln">&nbsp;
                          20%-30% dari penghasilan /bln</label>
                        </div>
                        <div style="margin-top: 10px;">
                          <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="fund" class="fund" value=">30% dari penghasilan /bln">&nbsp;
                          >30% dari penghasilan /bln</label>
                        </div>
                        <div class="error" style="margin-top: 18px" id="error_fund"></div>

                      </div>
                    </div>
                  </div>
                    </div>
                </div>
              </div>
              <div class="text-right" style="width: 100%;margin-top:25px; padding-right: 40px">
                  <button type="button" class="btn-back" style="padding:6px 30px" id="btback">Back</button>
                  &nbsp;&nbsp;
                  <button type="button" class="btn-start" style="padding:6px 30px" id="btnext">Next</button>
                  <button type="button" class="btn-start d_none" style="padding:6px 30px" id="btsubmit">Submit</button>
              </div>
            </div>
          </div>
        </section>
      <!-- </form> -->
    </div>
	<?php include "includes/footer.php"; ?>
    <?php include "includes/protect-dialog.php";?>
    <?php include "includes/protect-dialog-rs.php";?>
    <?php include "includes/protect-dialog-jiwa.php";?>
    <?php include "includes/login-dialog.php";?>
  </div>
  <!-- ./wrapper -->
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/marketcheck.js?t=<?php echo time() ?>"></script>
</body>

</html>