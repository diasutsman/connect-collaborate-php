<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Productivity Support</title>
    <?php include "includes/include_js_css.php"; ?>
    <style>
        /* Custom styling for nav tabs */
        .nav-container {
          text-align: center;
          /* Center the tabs within the container */
          margin: 20px;
          /* Add margin around the container */
        }

        .nav-tabs.navs-head {
          display: inline-block;
          /* Display tabs as inline-block */
          border-bottom: none;
          /* Remove the bottom border */
        }

        .nav-tabs.navs-head>li>a {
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

        .nav-tabs.navs-head>li>a:hover {
          background-color: #C40000;
          color: white;
        }

        /* Styling for the active tab */
        .nav-tabs.navs-head>li.active>a,
        .nav-tabs.navs-head>li.active>a:hover,
        .nav-tabs.navs-head>li.active>a:focus {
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
        .nav-tabs.navs-head>li>img {
          margin-right: 10px;
          /* Add margin to the right of the icon */
        }

        /* Styling the tab content container */
        .tab-content {
          padding: 20px;
          /*border: 1px solid #ddd;*/
          border-radius: 15px;
          /* Round all corners */
          border-top: none;
          /* Remove top border to match tabs */
        }

        /* Container style */
        .containers {
          display: grid;
          /*grid-template-columns: repeat(2, 1fr);*/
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

        .radio-container {
          display: inline-block;
          margin-right: 20px;
          margin-left: 50px
        }

        .tabsmall {
          width: 18.5%;
          margin-right: 1.5%
        }

        .no1loeaderboard {
          width: 371px;
          height: 226px;
          padding: 30px 20px;
          position: relative;
          text-align: center;
          margin: 20px 40px 40px 0px;
          border-radius: 15px;
          border: 1px solid #C40000;
        }

        .no2loeaderboard {
          width: 280px;
          height: 226px;
          padding: 30px 20px;
          position: relative;
          text-align: center;
          margin: 20px 40px 40px 0px;
          border-radius: 15px;
          border: 1px solid #A6A6A6
        }

        .no3leaderboard {
          width: 280px;
          height: 226px;
          padding: 30px 20px;
          position: relative;
          text-align: center;
          margin: 20px 0px 40px 0px;
          border-radius: 15px;
          border: 1px solid #A6A6A6;
        }

        .card-winner {
            width: 371px;
            height: 226px;
            padding: 30px 20px;
            position:relative;
            text-align:center;
            margin:20px 40px 40px 0px;
            border-radius: 15px;
            border: 1px solid #C40000;
            max-width: 100% !important;
          }

          .card-winner .col-md-4 {
            width: 33.33%;
            float: left;
          }

          .card-top {
            width: 280px;
            height: 226px;
            padding: 30px 20px;
            position:relative;
            text-align:center;
            margin:20px 40px 40px 0px;
            border-radius: 15px;
            border: 1px solid #A6A6A6;
            max-width: 100%;
          }

          .card-top .col-md-4 {
            width: 33.33%;
            float: left;
          }

          .card-leader {
            width: 280px;
            height: 226px;
            padding: 30px 20px;
            position:relative;
            text-align:center;
            margin:20px 0px 40px 0px;
            border-radius: 15px;
            border: 1px solid #A6A6A6;
            max-width: 100%;
          }

          .card-leader .col-md-4 {
            width: 33.33%;
            float: left;
          }

        .box-body2 {
            padding-left: 40px;
          }

          hr {
            width: 87% !important;
          }


        @media (max-width: 768px) {
          .tabsmall {
            width: 60.5%;;
            margin-right: 1.5%
          }

          .form__input {
            width: 100% !important;
          }

          .nav-tabs.horizontal {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            /* Optional: smooth scrolling on iOS */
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

          hr {
            width: auto !important;
          }

          .overflow-auto {
            overflow: auto;
          }

          .overflow-x-auto {
            overflow-x: auto;
          }

          .box-body2 {
            padding-left: 10px;
          }

          /*.bingobook {
            width: 700px;
          }*/

          /* .leaderbook{
            width: 6000px;
          } */

          .bingobook {
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding-left: 6px !important;
            padding-right: 6px !important;
          }

          /*input[type="text"],
          input[type="email"],
          input[type="file"] {
            width: 80% !important;
          }*/

          .row_spaj {
            display: none;
          }

          /* Adjust font size */
          b {
            font-size: 12px !important;
          }


          .no1loeaderboard {
            width: 276px;
            height: 294px;
            padding: 30px 20px;
            position: relative;
            text-align: center;
            margin: 20px 40px 40px 0px;
            border-radius: 15px;
            border: 1px solid #C40000;
          }

          .no2loeaderboard {
            width: 276px;
            height: 294px;
            padding: 30px 20px;
            position: relative;
            text-align: center;
            margin: 20px 40px 40px 0px;
            border-radius: 15px;
            border: 1px solid #C40000;
          }

          .no3leaderboard {
            width: 276px;
            height: 294px;
            padding: 30px 20px;
            position: relative;
            text-align: center;
            margin: 20px 40px 40px 0px;
            border-radius: 15px;
            border: 1px solid #C40000;
          }
        }

        /* Fluid Responsive Form Overrides */
        .content-box.box-body2 {
          padding: clamp(18px, 3vw, 32px) !important;
          border-radius: 18px !important;
          border: 1px solid rgba(15, 23, 42, 0.06) !important;
          box-shadow: 0 4px 16px rgba(15, 23, 42, 0.07) !important;
        }
        .content-box.box-body2 hr {
          width: 100% !important;
          margin: 22px 0 !important;
          border: 0 !important;
          border-top: 1px solid #ECEEF2 !important;
        }
        .content-box.box-body2 .form__input {
          width: 100% !important;
          max-width: 100% !important;
          box-sizing: border-box !important;
        }
        .content-box.box-body2 .radio-container {
          margin-left: 0 !important;
          margin-right: 20px !important;
        }
        .content-box.box-body2 .pull-right {
          margin-right: 0 !important;
        }
        @media (max-width: 768px) {
          .content-box.box-body2 > b,
          .content-box.box-body2 > p {
            margin-left: 0 !important;
          }
          .content-box.box-body2 .pull-right {
            float: none !important;
            width: 100% !important;
            text-align: center;
          }
          .content-box.box-body2 #btsave_alteration {
            width: 100% !important;
            padding: 12px 24px !important;
          }
        }
      </style>
</head>

<body class="bd-productivity hold-transition sidebar-mini bd-gray">
    <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
    <div class="wrapper">

        <!-- Header Navbar: style can be found in header.less -->
        <?php require("includes/header.php") ?>

        <!-- Left side column. contains the logo and sidebar -->
        <?php require("includes/navigation.php") ?>
        <div class="content-wrapper">
            <section class="content-header">
                <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
                    Productivity Support
                </h1>
                <p style="font-family: Montserrat;color:#000;font-size: 13px;font-weight: 300;line-height: 18.29px;"></p>
            </section>
            <section class="content">
                <div class="row">
                    <div class="box-body">
                        <div class="nav-tabs-custom">
                            <div class="tab-content" style="border: none">
                                <div class="containers">
                                    <div class="content-box box-body2" style="padding-top: 40px">
                                        <b style="font-size: 30px;margin-left: 24px;">Add New Alteration</b>
                                        <p style="font-size: 12px;margin-left: 24px;">Profile</p>
                                        <form method="post" action="<?php echo base_url() ?>productivity/insertalteration" enctype="multipart/form-data">
                                            <div class="col-md-12" style="padding: 0">
                                                <div class="col-md-6">
                                                    <br>
                                                    <b style="font-size: 14px;"><red>*</red>Nama Pemegang Polis</b>
                                                    <div style="margin-top: 10px;">
                                                        <input type="text" id="name" name="name" required class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <br>
                                                    <b style="font-size: 14px"><red>*</red>Email</b>
                                                    <div style="margin-top: 10px;">
                                                        <input type="email" id="email" name="email" required class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                                    </div>
                                                </div>
                                                <div class="clear"></div>
                                                <hr style="border: 1px solid #BBB;width: 85%;margin:40px 50px 20px 50px">
                                                <div class="col-md-6">
                                                    <br>
                                                    <b style="font-size: 14px;">Address</b>
                                                    <div style="margin-top: 10px;">
                                                        <input type="text" id="address" name="address" class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <br>
                                                    <b style="font-size: 14px"><red>*</red>Phone</b>
                                                    <div style="margin-top: 10px;">
                                                        <input type="text" id="phone" name="phone" class="form__input" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                                    </div>
                                                </div>
                                                <div class="clear"></div>
                                                <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                                <div class="col-md-6">
                                                    <b style="font-size: 14px;"><red>*</red>NIK</b>
                                                    <div style="margin-top: 10px;">
                                                        <input type="text" id="nik" name="nik" class="form__input" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                </div>
                                                <div class="clear"></div>
                                                <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                                <div class="col-md-6">
                                                    <b style="font-size: 14px;"><red>*</red>Jenis Dokumen</b>
                                                    <br><br>
                                                    <div>
                                                        <div class="radio-container">
                                                            <input type="radio" id="radio_polis" name="jenis" value="polis" checked>
                                                            <label for="radio_polis">No Polis</label>
                                                        </div>
                                                        <div class="radio-container">
                                                            <input type="radio" id="radio_spaj" name="jenis" value="spaj">
                                                            <label for="radio_spaj">No. SPAJ</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                </div>
                                                <div class="clear"></div>
                                                <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                                <div class="col-md-6" id="divPolis">
                                                    <b style="font-size: 14px;"><red>*</red>No Polis</b>
                                                    <div style="margin-top: 10px;">
                                                        <input type="text" id="polis" name="polis" class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                                    </div>
                                                </div>
                                                <div class="col-md-6" id="divSpaj">
                                                    <b style="font-size: 14px;"><red>*</red>No. SPAJ</b>
                                                    <div style="display: flex; margin-top: 10px;">
                                                        <input type="text" id="spaj" name="spaj" class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                                    </div>
                                                </div>
                                                <div class="clear"></div>
                                                <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                                <div class="col-md-6">
                                                    <b style="font-size: 14px;"><red>*</red>Old API</b>
                                                    <div style="margin-top: 10px;">
                                                        <input type="text" id="old_api" name="old_api" class="form__input" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <b style="font-size: 14px;"><red>*</red>New API</b>
                                                    <div style="margin-top: 10px;">
                                                        <input type="text" id="new_api" name="new_api" class="form__input" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                                    </div>
                                                </div>
                                                <div class="clear"></div>
                                                <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                                <div class="col-md-6">
                                                    <b style="font-size: 14px;"><red>*</red>Upload screenshot ilustrasi</b>
                                                    <div style="margin-top: 10px;">
                                                        <input type="file" id="ilustrasi" name="ilustrasi" required class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                </div>
                                                <div class="clear"></div>
                                                <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                                <div class="col-md-6">
                                                    <b style="font-size: 14px;"><red>*</red>Upload KTP</b>
                                                    <div style="margin-top: 10px;">
                                                        <input type="file" id="ktp" name="ktp" class="form__input" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                </div>
                                                <div class="clear"></div>
                                                <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                                <div class="col-md-6">
                                                    <b style="font-size: 14px;"><red>*</red>Upload bukti bayar</b>
                                                    <div style="margin-top: 10px;">
                                                        <input type="file" id="bukti" name="bukti" required class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                </div>
                                                <div class="clear"></div>
                                                <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                                <div class="pull-right" style="margin-right: 100px;">
                                                    <a>
                                                        <button type="submit" class="btn-start" style="padding:6px 30px" id="btsave_alteration">Submit</button>
                                                    </a>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- ./wrapper -->
    <?php include "includes/footer.php"; ?>
    <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/productivity.js"></script>
</body>

</html>