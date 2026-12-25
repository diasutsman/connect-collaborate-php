<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Polis Review</title>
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

        .pressed {
            background-color: #C40000 !important;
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
            background-color: grey;
            /* Inactive tab background color */
            border-radius: 15px;
            /* Optional: Rounded corners */
            text-decoration: none;
            outline: none;
            /* Remove default focus outline */
            height: 110px;
            width: 230px;
            padding-left: 5px;
        }

        /* Styling for the active tab */
        .nav-tabs>li.active>a,
        .nav-tabs>li.active>a:hover,
        .nav-tabs>li.active>a:focus {
            background-color: red;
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
            padding: 0px;
            /*border: 1px solid #ddd;*/
            border-radius: 15px;
            /* Round all corners */
            border-top: none;
            /* Remove top border to match tabs */
        }

        /* Container style */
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

        .content-box {
            background-image: url('<?php echo base_url() ?>dist/img/icon/background.png');
            background-size: 105% 100%;
            /* Optional: Adjust background size */
            background-repeat: no-repeat;
            /* Optional: Prevent background from repeating */
            /* Rest of your CSS */
        }

        #rowreview .content-box {
            background-image: none;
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
            height: 100%;
            /* Allow the content box to occupy the full column width */
            margin-bottom: 20px;
            /* Optional spacing below the content box */
        }

        /* Next button style */
        .next-button {
            background-color: red;
            color: white;
            padding: 10px 40px;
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

        .grey-box {
            background-color: #EFEFEF;
            /* Set background color */
            padding: 20px;
            /* Add padding */
            border-radius: 15px;
            /* Optional: Add rounded corners */
        }

        .choice {
            margin-left: 50px;
            margin-top: 25px;
        }

        .form__input {
            width:40%;
            margin-top: 10px;
            border-radius: 20px; 
            padding: 10px; 
            border: 1px solid #ccc;
        }

        .input__bar {
            margin-left: 50px; 
            margin-top: 10px;
        }

        .choice2 {
            margin-left: 50px;
            margin-top: 20px; 
            text-align: left;
        }

        #tab7 h1 {
          color: #16A34A;
          font-weight: 800;
          margin-bottom: 10px;
        }
        #tab7 p {
          color: #404F5E;
          margin: 0;
        }
      #tab7 i.checkmark {
        color: #16A34A;
        font-size: 100px;
        line-height: 200px;
        margin-left:-15px;
      }
      .card {
        background: white;
        padding: 60px;
        border-radius: 4px;
        box-shadow: 0 2px 3px #C8D0D8;
        display: inline-block;
        margin: 0 auto;
      }

        @media (max-width: 768px) {
            .col-xs-6,.col-xs-4,.col-xs-8 {
                width: 100%;
                text-align: center;
            }

            .col-xs-4 img {
                margin-left: 0px !important;
            }

            .content-box {
                background-image: none !important;
                padding: 20px 16px !important;
            }

            .content-box > h3, .content-box > h5 {
                margin-left: 0 !important;
                margin-top: 10px !important;
                text-align: center;
            }

            .col-md-12 {
                text-align: center;
            }

            .col-md-4 {
                text-align: center;
            }

            .content-box b {
                text-align: center !important;
                margin-left: 0px !important;
                padding-left: 0;
                padding-right: 0;
            }

            .content-box p {
                margin-left: 0 !important;
                margin-top: 14px !important;
            }

            .grey-box {
                flex-direction: column;
                padding: 16px !important;
            }

            .grey-box .col-md-8 {
                padding: 14px 4px !important;
                text-align: center !important;
            }

            .choice {
                text-align: center;
                margin-left: 0px;
            }

            .choice2 {
                margin-left: 0;
            }

            .form__input {
                margin-left: 0px;
                width: 100%;
            }

            .input__bar {
                margin-left: 0px;
            }
        }
    </style>
</head>

<?php $cc_has_custom_figma_nav = true; ?>
<body class="bd-review hold-transition sidebar-mini bd-gray cc-figma-body cc-pub-body cc-pub-form">
    <header class="cc-pub-hero">
      <div class="cc-pub-hero-inner">
        <div class="cc-pub-hero-top">
          <a href="<?php echo base_url('home'); ?>" class="cc-pub-brand">
            <img src="<?php echo base_url('dist/img/logo_white.png'); ?>" alt="Connect Collaborate" />
            <span>CONNECT COLLABORATE</span>
          </a>
        </div>
        <h1 class="cc-pub-title">Review Polis</h1>
        <p class="cc-pub-sub">Analisa Kebutuhan Proteksi &amp; Review Polis Asuransi</p>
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
        <!-- <div class="col-md-12"> -->
            <section class="content-header">
                <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
                    Review Polis
                </h1>
                <p style="font-family: Montserrat;color:#000;font-size: 13px;font-weight: 300;line-height: 18.29px;"></p>
            </section>
            <section class="content">
                <div class="row" id="rowfront">
                    <div class="col-xs-12" style="padding-left: 0;padding-right: 0">
                        <div class="box-body">
                            <div class="nav-tabs-custom">
                                <div class="tab-content">
                                    <div class="containers">
                                        <div class="content-box">
                                            <h3 style="margin-top: 60px;margin-left: 50px;color: #C40000"><b>Jika tujuan finasial seperti liburan,</b></h3>
                                            <h5 style="margin-left: 50px;margin-top:20px;color: black"><b>membeli rumah,menikah bahkan pensiun diibaratkan<br> <br>seperti tujuan dari kapal ini berlayar,</b></h5>
                                            <div class="row">
                                                <div class="col-xs-6" style="margin-top:30px; font-size: 13px;line-height: 24px">
                                                    <div class="row">
                                                        <div class="col-xs-4 text-center">
                                                            <img style="margin-left: 45px;margin-top:30px" src="<?php echo base_url() ?>dist/img/icon/kapal.png" alt="review Icon" />
                                                        </div>
                                                        <div class="col-xs-8">
                                                            <p style="margin-left: 10px; color: black;margin-top:40px">
                                                                Badan kapal menggambarkan penghasilan serta tabungan untuk kita berlayar menurut tujuan finansial kita
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-xs-4 text-center">
                                                            <img style="margin-left: 45px;margin-top:30px" src="<?php echo base_url() ?>dist/img/icon/sail.png" alt="review Icon" />
                                                        </div>
                                                        <div class="col-xs-8">
                                                            <p style="margin-left: 10px; color: black;margin-top:40px">
                                                                Badan kapal menggambarkan penghasilan serta tabungan untuk kita berlayar menurut tujuan finansial kita
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-xs-4 text-center">
                                                            <img style="margin-left: 75px;margin-top:30px" height="81px" src="<?php echo base_url() ?>dist/img/lifecape.png" alt="review Icon" />
                                                        </div>
                                                        <div class="col-xs-8">
                                                            <p style="margin-left: 10px; color: black;margin-top:40px">
                                                                Badan kapal menggambarkan penghasilan serta tabungan untuk kita berlayar menurut tujuan finansial kita
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="clear"></div>
                                                
                                            </div>

                                            <div class="col-md-12" style="margin-top: 25px;">
                                                <hr style="border-color:#000; margin-left: 36px;margin-right: 36px;margin-bottom: 24px" />
                                                <div class="row">
                                                    <!-- <center> -->
                                                        <div class="grey-box col-md-9" style="float:none;text-align: center;margin: 0 auto;min-height:191px; display: flex; align-items: center; justify-content: center;">
                                                            <div class="col-md-8">
                                                                <div class="col-md-4">
                                                                    <img src="<?php echo base_url() ?>dist/img/icon_floaties.png" alt="review Icon" style="width: 133px; height: 133px; margin-right: 10px;">
                                                                </div>
                                                                <div class="col-md-8" style="padding:36px 6px;font-family: Montserrat;font-size: 13px;font-weight: 500;line-height: 20px;text-align: left;">
                                                                    Jumlah ban pelampung perlu disesuaikan dengan jumlah penumpang serta bobot dari penumpang yang berada di atas kapal sehingga punya belum tentu berguna
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <!-- </center> -->
                                                </div>
                                                <div class="clear"></div>
                                                <br/><br/>
                                                <div class="pull-right">
                                                    <button type="button" id="btStart" class="btn-start" style="padding:6px 30px">NEXT</button>
                                                    <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: 6px"/>
                                                    <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: -15px"/>
                                                </div>
                                            </div>
                                            
                                            
                                        </div>
                                        <!-- Grey box -->

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row" id="rowreview">
                    <div class="box-body">
                        <div class="nav-tabs-custom">
                            <div class="tab-content" id="tab1">
                                <div class="containers">
                                    <div class="content-box">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <h3 style="margin-top: 60px;margin-left: 50px;color: #C40000"><b>8 dari 10 orang Indonesia ternyata</b></h3>
                                                <h5 style="margin-left: 50px;color: black"><b>tidak mengerti fungsi serta manfaat asuransi yang mereka<br><br> bayarkan setiap bulannya, hingga saat mereka klaim asuransi</b></h5>
                                            </div>
                                            <div class="col-md-4">
                                                <img src="<?php echo base_url() ?>dist/img/icon/group.png" alt="review Icon" style="width: 180px; height: 115px; margin-top: 30px;;margin-right: 10px;">
                                            </div>
                                        </div>
                                        <hr style="border: 1px solid #888888;width: 90%;">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <h3 style="margin-top: 60px;margin-left: 50px;color: #C40000"><b>Mereka seperti membeli kucing dalam karung</b></h3>
                                                <h5 style="margin-left: 50px;margin-top:20px;color: black"><b>merasa memiliki asuransi, tetapi ketika sakit tidak dapat menggunakannya</b></h5>
                                            </div>
                                            <div class="col-md-4">
                                                <img src="<?php echo base_url() ?>dist/img/icon/karung.png" alt="review Icon" style="width: 191px; height: 191px; margin-top: 30px;;margin-right: 10px;">
                                            </div>
                                        </div>
                                        <hr style="border: 1px solid #888888;width: 90%;margin-bottom: 40px">
                                        <div class="col-md-12">
                                            <b style="font-size: 17px;margin-left: 55px;">Apakah anda telah memiliki Polis Asuransi ? </b>
                                            <div class="choice">
                                                <button id="btlife_yes" class="life_income" data-value="1" style="margin-right: 10px; height:36px; background-color: #545454; color: white; border-radius: 18px; padding: 6px 30px; border: none;"><b>Yes</b></button>
                                                <button id="btlife_no" class="life_income" data-value="0" style="background-color: #545454; height:36px; color: white; border-radius: 18px; padding: 6px 30px; border: none;"><b>No</b></button>
                                               
                                                <div class="error" style="margin-top: 18px" id="error_life"></div>
                                            </div> 
                                        </div>
                                        
                                        <div class="clear"></div>
                                        <br/><br/><br/>
                                        <div class="pull-right">
                                            <a href="<?php echo base_url() ?>polis/revsendiri">
                                                <button type="button" class="btn-back" style="padding:6px 30px">Back</button>
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn-start"  id="btnNext1" style="padding:6px 30px">NEXT</button>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: 6px"/>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: -15px"/>
                                        </div>
                                    </div>


                                </div>
                            </div>

                            <div class="tab-content d_none" id="tab2">
                                <div class="containers">
                                    <div class="content-box" style="padding-top:40px">
                                        <div class="col-md-12">
                                            <b style="font-size: 14px;margin-left: 50px;">Berapa nominal life insurance yang telah anda miliki? </b>
                                            <div class="input__bar">
                                                <input type="text" id="life_amt" class="form__input">
                                                <div class="error" style="margin-top: 18px" id="error_life_amt"></div>
                                            </div>
                                            <br/>
                                            <hr style="border: 1px solid #978383;width: 90%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Berapa lama masa pertanggungan anda ? (tahun)</b>
                                            <div class="input__bar">
                                                <input type="text" id="life_long" class="form__input">
                                                <div class="error" style="margin-top: 18px" id="error_life_long"></div>
                                            </div>
                                            <br/>
                                            <hr style="border: 1px solid #978383;width: 90%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Apakah anda telah memiliki crisis cover? </b>
                                            <div class="choice">
                                                <button id="btcrisis_yes" class="crisis_cover" data-value="1" style="margin-right: 10px; height:36px; background-color: #545454; color: white; border-radius: 18px; padding: 6px 30px; border: none;"><b>Yes</b></button>
                                                <button id="btcrisis_no" class="crisis_cover" data-value="0" style="background-color: #545454; height:36px; color: white; border-radius: 18px; padding: 6px 30px; border: none;"><b>No</b></button>
                                                <div class="error" style="margin-top: 18px" id="error_crisis"></div>
                                            </div>
                                            <div class="money_div d_none">
                                                <br/>
                                                <hr style="border: 1px solid #978383;width: 90%;">
                                                <b style="font-size: 14px;margin-left: 50px;">Berapa jumlah uang pertanggungan yang telah anda miliki? </b>
                                                <div class="input__bar">
                                                    <input type="text" id="money" class="form__input">
                                                    <div class="error" style="margin-top: 18px" id="error_money"></div>
                                                </div>
                                                <br/>
                                                <hr style="border: 1px solid #978383;width: 90%;">
                                                <b style="font-size: 14px;margin-left: 50px;">Berapa lama masa crisis cover anda ? (tahun)</b>
                                                <div class="input__bar">
                                                    <input type="text" id="crisis_long" class="form__input">
                                                    <div class="error" style="margin-top: 18px" id="error_crisis_long"></div>
                                                </div>
                                            </div>
                                            <!-- <hr style="border: 1px solid #978383;width: 90%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Berapa jumlah ideal yang pertanggungan yang anda butuhkan? </b>
                                            <div class="choice2">
                                                <div style="margin-right: 20px;">
                                                    <label for="choice1"><input type="radio" id="choice1" class="insurance_amount" name="insurance_amount" value="500 - 1M"> &nbsp;500 - 1M</label><br>
                                                </div>
                                                <div style="margin-right: 20px;">
                                                    <label for="choice2"><input type="radio" id="choice2" class="insurance_amount" name="insurance_amount" value="1 - 2.5M"> &nbsp;1 - 2.5M</label><br>
                                                </div>
                                                <div>
                                                    <label for="choice3"><input type="radio" id="choice3" class="insurance_amount" name="insurance_amount" value="2.5 - 5M"> &nbsp;2.5 - 5M</label>
                                                </div>
                                                <div>
                                                    <label for="choice3"><input type="radio" id="choice3" class="insurance_amount" name="insurance_amount" value="5M"> &nbsp;> 5M</label>
                                                </div>
                                                <div>
                                                    <label for="choice3"><input type="radio" id="choice3" class="insurance_amount" name="insurance_amount" value="Tidak tahu"> &nbsp;Tidak tahu</label>
                                                </div>
                                                <div class="error" style="margin-top: 18px" id="error_insurance"></div>
                                            </div> -->
                                        </div>
                                        <br/>
                                        <div class="pull-right" style="margin-top: 50px;">
                                            <button type="button" class="btn-back" style="padding:6px 30px">Back</button>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn-start" id="btnNext2" style="padding:6px 30px">NEXT</button>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: 6px"/>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: -15px"/>
                                        </div>
                                    </div>


                                </div>
                            </div>

                            <div class="tab-content d_none" id="tab3">
                                <div class="containers">
                                    <div class="content-box" style="padding-top: 40px">
                                        <div class="col-md-12">

                                            <b style="font-size: 14px;margin-left: 50px;">Apakah anda telah memiliki Health Insurance? </b>
                                            <div class="choice">
                                                <button id="bthealth_yes" class="health" data-value="1" style="margin-right: 10px; height:36px; background-color: #545454; color: white; border-radius: 18px; padding: 6px 30px; border: none;"><b>Yes</b></button>
                                                <button id="bthealth_no" class="health" data-value="0" style="background-color: #545454; height:36px; color: white; border-radius: 18px; padding: 6px 30px; border: none;"><b>No</b></button>
                                                <div class="error" style="margin-top: 18px" id="error_health"></div>
                                            </div>
                                            <div class="limit_harian_div d_none">
                                                <hr style="border: 1px solid #978383;width: 90%;">
                                                <b style="font-size: 14px;margin-left: 50px;">Berapakah limit harian kamar rumah sakit anda?</b>
                                                <div class="choice2">
                                                    <input type="text" id="limit_harian" class="limit_harian form__input">
                                                    <div class="error" style="margin-top: 18px" id="error_limit"></div>
                                                </div>
                                                <hr style="border: 1px solid #978383;width: 90%;">
                                                <b style="font-size: 14px;margin-left: 50px;">Dimanakah coverage area rumah sakit anda? </b>
                                                <div class="choice2">
                                                    <div style="margin-right: 20px;">
                                                        <input type="radio" id="choice1" class="coverage_area" name="coverage_area" value="Indonesia">
                                                        <label for="choice1">Indonesia</label><br>
                                                    </div>
                                                    <div style="margin-right: 20px;">
                                                        <input type="radio" id="choice2" class="coverage_area" name="coverage_area" value="Asia kecuali singapore">
                                                        <label for="choice2">Asia kecuali singapore</label><br>
                                                    </div>
                                                    <div>
                                                        <input type="radio" id="choice3" class="coverage_area" name="coverage_area" value="Asia">
                                                        <label for="choice3">Asia</label>
                                                    </div>
                                                    <div>
                                                        <input type="radio" id="choice3" class="coverage_area" name="coverage_area" value="Seluruh dunia">
                                                        <label for="choice3">Seluruh dunia</label>
                                                    </div>
                                                    <div>
                                                        <input type="radio" id="choice3" class="coverage_area" name="coverage_area" value="Tidak tahu">
                                                        <label for="choice3">Tidak tahu</label>
                                                    </div>
                                                    <div class="error" style="margin-top: 18px" id="error_coverage"></div>
                                                </div>
                                            </div>
                                            <hr style="border: 1px solid #978383;width: 90%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Apakah anda mengerti pengecualian klaim manfaat rumah sakit? </b>
                                            <div class="choice">
                                                <button id="btklaim_yes" class="klaim" data-value="1" style="margin-right: 10px; height:36px; background-color: #545454; color: white; border-radius: 18px; padding: 6px 30px; border: none;"><b>Yes</b></button>
                                                <button id="btklaim_no" class="klaim" data-value="0" style="background-color: #545454; height:36px; color: white; border-radius: 18px; padding: 6px 30px; border: none;"><b>No</b></button>
                                                <div class="error" style="margin-top: 18px" id="error_klaim"></div>
                                            </div>
                                        </div>
                                        <br/>
                                        <div class="pull-right" style="margin-top: 60px;">
                                            <button type="button" class="btn-back" style="padding:6px 30px">Back</button>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn-start" id="btnNext3" style="padding:6px 30px">NEXT</button>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: 6px"/>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: -15px"/>
                                        </div>
                                    </div>


                                </div>
                            </div>

                            <div class="tab-content d_none" id="tab4">
                                <div class="containers">
                                    <div class="content-box" style="padding-top: 40px">
                                        <div class="col-md-12">

                                            <b style="font-size: 14px;margin-left: 50px;">Berapakah biaya hidup (makan, transport pulsa, internet, rekreasi, dkk) anda perbulan ? </b>
                                            <div class="choice">
                                                <input type="text" id="biaya_hidup" class="biaya_hidup form__input">
                                                <div class="error" style="margin-top: 18px" id="error_biaya"></div>
                                            </div>
                                        </div>
                                        <br/>
                                        <div class="pull-right" style="margin-top: 60px;">
                                            <button type="button" class="btn-back" style="padding:6px 30px">Back</button>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn-start" id="btnNext4" style="padding:6px 30px">NEXT</button>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: 6px"/>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: -15px"/>
                                        </div>
                                    </div>


                                </div>
                            </div>

                            <div class="tab-content d_none" id="tab5">
                                <div class="containers">
                                    <div class="content-box" style="padding-top: 40px">
                                        <div class="col-md-12">
                                            <b style="font-size: 14px;margin-left: 50px;">Cicilan yang saat ini menjadi tanggungan anda setiap bulan?</b>
                                            <div class="clear"><br/></div>
                                            <b style="font-size: 14px;margin-left: 50px;">Cicilan Rumah/Apt/Ruko per bulan:</b>
                                            <div class="choice" style="margin-top: 0px">
                                                <input type="text" id="cicilan_rumah" class="cicilan_rumah form__input">
                                                <div class="error" style="margin-top: 18px" id="error_cicilan_rumah"></div>
                                            </div>
                                            <div class="clear"><br/></div>
                                            <b style="font-size: 14px;margin-left: 50px;">Cicilan Mobil/Motor per bulan:</b>
                                            <div class="choice" style="margin-top: 0px">
                                                <input type="text" id="cicilan_mobil" class="cicilan_mobil form__input">
                                                <div class="error" style="margin-top: 18px" id="error_cicilan_mobil"></div>
                                            </div>
                                            <div class="clear"><br/></div>
                                            <b style="font-size: 14px;margin-left: 50px;">Cicilan Gadget per bulan:</b>
                                            <div class="choice" style="margin-top: 0px">
                                                <input type="text" id="cicilan_gadget" class="cicilan_gadget form__input">
                                                <div class="error" style="margin-top: 18px" id="error_cicilan_gadget"></div>
                                            </div>
                                            <div class="clear"><br/></div>
                                            <b style="font-size: 14px;margin-left: 50px;">Cicilan lainnya per bulan:</b>
                                            <div class="choice" style="margin-top: 0px">
                                                <input type="text" id="cicilan_lainnya" class="cicilan_lainnya form__input">
                                                <div class="error" style="margin-top: 18px" id="error_cicilan_lainnya"></div>
                                            </div>
                                        </div>
                                        <br/>
                                        <div class="pull-right" style="margin-top: 60px;">
                                            <button type="button" class="btn-back" style="padding:6px 30px">Back</button>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn-start" id="btnNext5" style="padding:6px 30px">NEXT</button>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: 6px"/>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: -15px"/>
                                        </div>
                                    </div>


                                </div>
                            </div>

                            <div class="tab-content d_none" id="tab6">
                                <div class="containers">
                                    <div class="content-box" style="padding-top: 40px">
                                        <div class="col-md-12">
                                            <b style="font-size: 14px;margin-left: 50px;">Biaya tanggungan perbulan saat ini:</b>
                                            <div class="clear"><br/></div>
                                            <b style="font-size: 14px;margin-left: 50px;">Biaya pendidikan anak per bulan:</b>
                                            <div class="choice" style="margin-top: 0px">
                                                <input type="text" id="biaya_anak" class="biaya_anak form__input">
                                                <div class="error" style="margin-top: 18px" id="error_biaya_anak"></div>
                                            </div>
                                            <div class="clear"><br/></div>
                                            <b style="font-size: 14px;margin-left: 50px;">Biaya hidup orang tua per bulan:</b>
                                            <div class="choice" style="margin-top: 0px">
                                                <input type="text" id="biaya_ortu" class="biaya_ortu form__input">
                                                <div class="error" style="margin-top: 18px" id="error_biaya_ortu"></div>
                                            </div>
                                            <div class="clear"><br/></div>
                                            <b style="font-size: 14px;margin-left: 50px;">Biaya lainnya per bulan:</b>
                                            <div class="choice" style="margin-top: 0px">
                                                <input type="text" id="biaya_lainnya" class="biaya_lainnya form__input">
                                                <div class="error" style="margin-top: 18px" id="error_biaya_lainnya"></div>
                                            </div>
                                            <hr style="border: 1px solid #BBBBBB;width: 95%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Dana darurat anda saat ini per bulan?</b>
                                            <div class="choice" style="margin-top: 0px">
                                                <input type="text" id="dana_darurat" class="dana_darurat form__input">
                                                <div class="error" style="margin-top: 18px" id="error_dana_darurat"></div>
                                            </div>
                                        </div>
                                        <br/>
                                        <div class="pull-right" style="margin-top: 60px;">
                                            <button type="button" class="btn-back" style="padding:6px 30px">Back</button>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn-start" id="btnSubmit" style="padding:6px 30px">SUBMIT</button>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: 6px"/>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: -15px"/>
                                        </div>
                                    </div>


                                </div>
                            </div>

                            <div class="tab-content d_none" id="tab7">
                                <div class="containers">
                                    <div class="content-box" style="padding-top: 40px">
                                        <div class="col-md-12 text-center">
                                            <!-- <div class="card"> -->
                                                <div style="border-radius:200px; height:200px; width:200px; background: #F8FAF5; margin:0 auto;">
                                                  <i class="checkmark">✓</i>
                                              </div>
                                              <h1>Thank you</h1> 
                                              <p>Terima kasih telah mengisikan form review polis yang diperuntukkan bagi anda yang telah memiliki  <strong>polis asuransi.</strong></p>
                                              <br/><br/>
                                              <!-- <a href="<?php echo base_url() ?>Productivity"><p><strong>Back to Productivity Support</strong></p></a> -->
                                          <!-- </div> -->
                                        </div>
                                        <br/>
                                        <div class="pull-right" style="margin-top: 60px;">
                                            <a href="<?php echo base_url() ?>Polis">
                                                <button type="button" class="btn-start" style="padding:6px 30px">OK</button>
                                            </a>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: 6px"/>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: -15px"/>
                                        </div>
                                    </div>


                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>
        <!-- </div> -->
    </div>
    <?php include "includes/footer.php"; ?>
    <?php include "includes/login-dialog.php" ?>

    <!-- ./wrapper -->
    <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/review_polis.js"></script>
</body>

</html>