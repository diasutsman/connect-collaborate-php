<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Klaim Support</title>
    <?php include "includes/include_js_css.php"; ?>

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
            /* background-image: url('<?php echo base_url() ?>dist/img/icon/background.png');
            background-size: 105% 100%; */
            /* Optional: Adjust background size */
            /* background-repeat: no-repeat; */
            /* Optional: Prevent background from repeating */
            /* Rest of your CSS */
        }

        .choice {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-left: 0;
            margin-top: 14px;
        }

        /* Content box style */
        .content-box {
            background-color: white;
            padding: clamp(18px, 3vw, 32px) !important;
            border-radius: 18px;
            border: 1px solid rgba(15, 23, 42, 0.06);
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
            box-sizing: border-box;
            width: 100%;
            height: 100%;
            margin-bottom: 20px;
        }

        .content-box > .col-md-12 > b {
            margin-left: 0 !important;
            display: block;
            color: #111827;
            font-family: 'Montserrat', sans-serif;
        }

        .content-box hr {
            border: 0 !important;
            border-top: 1px solid #ECEEF2 !important;
            width: 100% !important;
            margin: 20px 0 !important;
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
            justify-self: end;
            margin-top: 20px;
        }

        .choice-pills {
            margin-right: 0;
            min-height: 44px;
            height: auto;
            background-color: #F3F4F6;
            color: #374151;
            border: 1.5px solid #E5E7EB;
            border-radius: 999px;
            padding: 10px 22px;
            font-family: 'Montserrat', sans-serif;
            font-size: 13px;
            font-weight: 700;
            transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .choice-pills:hover {
            border-color: #BD0306;
            color: #BD0306;
        }

        .choice-pills.pressed {
            background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%) !important;
            color: #FFFFFF !important;
            border-color: transparent !important;
            box-shadow: 0 4px 12px rgba(189, 3, 6, 0.24);
        }

        .content-box > .pull-right {
            float: none !important;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-top: 28px !important;
            padding: 0 15px;
            width: 100%;
            box-sizing: border-box;
        }

        .next-button:hover {
            background-color: darkred;
        }

        label {
            font-weight: normal;
        }

        .grey-box {
            /* background-color: #d1c8c8; */
            /* Set background color */
            padding: 20px;
            /* Add padding */
            border-radius: 15px;
            /* Optional: Add rounded corners */
        }

        .form__input {
            width: min(100%, 460px);
            margin-top: 10px;
            border-radius: 14px;
            padding: 10px 14px;
            border: 1.5px solid #E5E7EB;
            background: #F9FAFB;
        }

        .pressed {
            background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%) !important;
            color: #FFFFFF !important;
        }

        .input__bar {
            margin-left: 0;
            margin-top: 10px;
        }

        @media (max-width: 1367px) {
            .containers {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 20px;
            width: 100%;
            margin-bottom: 20px;
        }
        }

        @media (max-width: 1024px) {
            .containers {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 20px;
            width: 100%;
            margin-bottom: 20px;
        }
        }

        @media (max-width: 768px) {
            .col-md-12 {
                text-align: center;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            .tab-content {
                padding: 0 !important;
                padding-right: 0 !important;
            }
            .grey-box {
                padding: 0 !important;
            }
            .containers {
                width: 100% !important;
                gap: 14px !important;
            }
            .content-box {
                padding: 18px 16px !important;
                border-radius: 18px !important;
                border: 1px solid rgba(15, 23, 42, 0.05) !important;
                box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06) !important;
                margin-bottom: 14px !important;
            }
            .choice-pills {
                width: 100% !important;
                height: 46px !important;
                padding: 8px 14px !important;
                margin-right: 0 !important;
                margin-bottom: 10px !important;
                border-radius: 14px !important;
                font-family: 'Montserrat', sans-serif !important;
                font-size: 13px !important;
                font-weight: 700 !important;
            }
            .choice-pills.pressed {
                background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%) !important;
            }
            .content-box b {
                text-align: center !important;
                margin-left: 0px !important;
                padding-left: 4px;
                padding-right: 4px;
                display: block;
                font-size: 13.5px;
                line-height: 1.4;
            }
            .choice {
                display: block;
                margin-left: 0px;
                margin-top: 12px;
            }
            .form__input {
                margin-left: 0px;
                width: 100% !important;
                border-radius: 14px !important;
                border: 1.5px solid #E5E7EB !important;
                padding: 10px 14px !important;
            }
            .input__bar {
                margin-left: 0px;
            }
            .next-button {
                width: 100% !important;
                border-radius: 999px !important;
                background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%) !important;
                font-family: 'Montserrat', sans-serif !important;
                font-weight: 700 !important;
                padding: 12px 24px !important;
            }
        }

        @media (max-width: 440px) {
            .containers {
                display: grid;
                grid-template-columns: repeat(1, 1fr);
                gap: 14px;
                width: 100% !important;
                margin-bottom: 20px;
            }
            .col-md-12 {
                text-align: center;
            }
            .choice-pills {
                width: 100% !important;
                padding: 8px 14px;
                margin-bottom: 8px;
            }
            .content-box b {
                text-align: center !important;
                margin-left: 0px !important;
                padding-left: 8px;
                padding-right: 8px;
            }
            .choice {
                display: block;
                margin-left: 0px;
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

<body class="bd-klaim hold-transition sidebar-mini bd-gray">
    <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
    <div class="wrapper">

        <!-- Header Navbar: style can be found in header.less -->
        <?php require("includes/header.php") ?>

        <!-- Left side column. contains the logo and sidebar -->
        <?php require("includes/navigation.php") ?>
        <div class="content-wrapper">
            <section class="content-header">
                <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
                    Klaim Support
                </h1>
                <p style="font-family: Montserrat;color:#000;font-size: 13px;font-weight: 300;line-height: 18.29px;"></p>
            </section>
            <section class="content">
                <div class="row">
                    <div class="box-body">
                        <div class="nav-tabs-custom">
                            <div class="tab-content">
                                <div class="containers" style="overflow: auto;">
                                    <div class="content-box" style="padding-top: 40px">
                                        <div class="col-md-12">
                                            <b style="font-size: 14px;margin-left: 50px;">Jenis manfaat apa yang ingin anda klaim ? </b>
                                            <div class="choice">
                                                <button id="btmanfaat" class="manfaat choice-pills" data-value="Rawat Jalan"><b>Rawat Jalan</b></button>
                                                <button id="btmanfaat" class="manfaat choice-pills" data-value="Rawat Inap"><b>Rawat Inap</b></button>
                                                <button id="btmanfaat" class="manfaat choice-pills" data-value="Sakit Kritis"><b>Sakit Kritis</b></button>
                                                <button id="btmanfaat" class="manfaat choice-pills" data-value="UP Jiwa"><b>UP Jiwa</b></button>
                                                <div class="error" style="margin-top: 18px" id="error_manfaat"></div>
                                            </div>
                                            <hr style="border: 1px solid #978383;width: 90%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Apa nomor polis anda ?</b>
                                            <div class="input__bar">
                                                <input type="text" id="no_polis" name="no_polis" class="form__input">
                                                <div class="error" style="margin-top: 18px" id="error_nopolis"></div>
                                            </div>
                                            <hr style="border: 1px solid #978383;width: 90%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Apa nama perusahaan anda ?</b>
                                            <div class="input__bar">
                                                <input type="text" id="nama_perusahaan" name="nama_perusahaan" class="form__input">
                                                <div class="error" style="margin-top: 18px" id="error_namacorp"></div>
                                            </div>
                                            <hr style="border: 1px solid #978383;width: 90%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Apa nama karyawan anda ?</b>
                                            <div class="input__bar">
                                                <input type="text" id="nama_karyawan" name="nama_karyawan" class="form__input">
                                                <div class="error" style="margin-top: 18px" id="error_karyawan"></div>
                                            </div>
                                            <hr style="border: 1px solid #978383;width: 90%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Apa nomor kepesertaan karyawan ?</b>
                                            <div class="input__bar">
                                                <input type="text" id="no_peserta" name="no_peserta" class="form__input">
                                                <div class="error" style="margin-top: 18px" id="error_peserta"></div>
                                            </div>
                                            <hr style="border: 1px solid #978383;width: 90%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Siapa nama pasien yang ingin diklaim manfaatnya ?</b>
                                            <div class="input__bar">
                                                <input type="text" id="nama_pasien" name="nama_pasien" class="form__input">
                                                <div class="error" style="margin-top: 18px" id="error_pasien"></div>
                                            </div>
                                            <hr style="border: 1px solid #978383;width: 90%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Nomor kepesertaan pasien yang ingin diklaim manfaatnya ?</b>
                                            <div class="input__bar">
                                                <input type="text" id="no_pasien" name="no_pasien" class="form__input">
                                                <div class="error" style="margin-top: 18px" id="error_nopasien"></div>
                                            </div>
                                            <hr style="border: 1px solid #978383;width: 90%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Apakah hubungan anda dentan pasien ? </b>
                                            <div class="choice">
                                                <button id="btHub1" class="hubungan choice-pills" data-value="Diri Sendiri"><b>Diri Sendiri</b></button>
                                                <button id="btHub2" class="hubungan choice-pills" data-value="Suami/Istri"><b>Suami/Istri</b></button>
                                                <button id="btHub3" class="hubungan choice-pills" data-value="Anak"><b>Anak</b></button>
                                                <div class="error" style="margin-top: 18px" id="error_hubungan"></div>
                                            </div>
                                            <hr style="border: 1px solid #978383;width: 90%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Berapa nominal yang ingin diklaim manfaatnya ?</b>
                                            <div class="input__bar">
                                                <input type="text" id="nominal_klaim" name="nominal_klaim" class="form__input">
                                                <div class="error" style="margin-top: 18px" id="error_nominal"></div>
                                            </div>
                                            <hr style="border: 1px solid #978383;width: 90%;">
                                            <b style="font-size: 14px;margin-left: 50px;">Apa keterangan diagnosa yang mendukung klaim tersebut ?</b>
                                            <div class="input__bar">
                                                <input type="text" id="ket_diagnosa" name="ket_diagnosa" class="form__input">
                                                <div class="error" style="margin-top: 18px" id="error_diagnosa"></div>
                                            </div>
                                        </div>
                                        <br/>
                                        <div class="pull-right" style="margin-top: 80px;">
                                            <button type="button" id="btsubmit" class="btn-start" style="padding:6px 30px">SUBMIT</button>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: 6px"/>
                                            <img src="<?php echo base_url() ?>dist/img/icon_next.png" width="21px" height="21px" style="margin-left: -15px"/>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
            </section>
        </div>
    </div>
<?php include "includes/footer.php"; ?>
    <!-- ./wrapper -->
    <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/klaim.js"></script>
</body>

</html>