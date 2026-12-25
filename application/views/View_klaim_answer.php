<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | View Klaim Data</title>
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

        .content-box button.manfaat.pressed,
        .content-box button.hubungan.pressed {
            background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%) !important;
            color: #FFFFFF !important;
            border-color: transparent !important;
            box-shadow: 0 4px 12px rgba(189, 3, 6, 0.25);
        }

        /* Fluid Responsive Klaim Answer View (Zero Horizontal Clipping on Mobile & Desktop) */
        .content-box {
            padding: clamp(18px, 3vw, 32px) !important;
            border-radius: 18px !important;
            border: 1px solid rgba(15, 23, 42, 0.06) !important;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.07) !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .content-box > b {
            display: block;
            margin-left: 0 !important;
            font-family: 'Montserrat', sans-serif;
            font-size: 13.5px !important;
            color: #111111;
            line-height: 1.4;
        }
        .content-box > div {
            margin-left: 0 !important;
            margin-top: 10px !important;
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .content-box > hr {
            width: 100% !important;
            border: 0 !important;
            border-top: 1px solid #ECEEF2 !important;
            margin: 16px 0 !important;
        }
        .content-box button.manfaat,
        .content-box button.hubungan {
            margin-right: 0 !important;
            height: auto !important;
            min-height: 36px;
            padding: 8px 18px !important;
            border-radius: 999px !important;
            background-color: #F3F4F6 !important;
            color: #374151 !important;
            border: 1px solid #E5E7EB !important;
            font-family: 'Montserrat', sans-serif !important;
            font-size: 12.5px !important;
            line-height: 1.25 !important;
            white-space: nowrap;
        }
        .content-box button.manfaat.pressed,
        .content-box button.hubungan.pressed {
            background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%) !important;
            color: #FFFFFF !important;
            border-color: transparent !important;
            box-shadow: 0 4px 12px rgba(189, 3, 6, 0.25);
        }
        .content-box input[type="text"] {
            width: min(100%, 480px) !important;
            max-width: 100% !important;
            margin-top: 4px !important;
            border-radius: 14px !important;
            padding: 11px 14px !important;
            border: 1px solid #E5E7EB !important;
            background: #F9FAFB !important;
            color: #111111 !important;
            font-family: 'Montserrat', sans-serif !important;
            font-size: 13.5px !important;
            font-weight: 600;
            box-sizing: border-box !important;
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
                                <div class="containers">
                                    <div class="content-box" style="padding-top: 40px">


                                        <b style="font-size: 14px;margin-left: 50px;">Jenis manfaat apa yang ingin anda klaim ? </b>
                                        <div style="display: flex;margin-left: 50px; margin-top: 20px;">
                                            <button id="btmanfaat" class="manfaat <?php echo ($klaims->manfaat == 'Rawat Jalan') ? 'pressed' : '' ?>" data-value="Rawat Jalan" style="margin-right: 25px; height:36px; background-color: #545454; color: white; border-radius: 18px; padding: 6px 36px; border: none;"><b>Rawat Jalan</b></button>
                                            <button id="btmanfaat" class="manfaat <?php echo ($klaims->manfaat == 'Rawat Gigi') ? 'pressed' : '' ?>" data-value="Rawat Gigi" style="margin-right: 25px; background-color: #545454; height:36px; color: white; border-radius: 18px; padding: 6px 36px; border: none;"><b>Rawat Gigi</b></button>
                                            <button id="btmanfaat" class="manfaat <?php echo ($klaims->manfaat == 'Sakit Kritis') ? 'pressed' : '' ?>" data-value="Sakit Kritis" style="margin-right: 25px;background-color: #545454; height:36px; color: white; border-radius: 18px; padding: 6px 36px; border: none;"><b>Sakit Kritis</b></button>
                                            <button id="btmanfaat" class="manfaat <?php echo ($klaims->manfaat == 'UP Jiwa') ? 'pressed' : '' ?>" data-value="UP Jiwa" style="background-color: #545454; height:36px; color: white; border-radius: 18px; padding: 6px 36px; border: none;"><b>UP Jiwa</b></button>
                                            <div class="error" style="margin-top: 18px" id="error_manfaat"></div>
                                        </div>
                                        <hr style="border: 1px solid #978383;width: 90%;">
                                        <b style="font-size: 14px;margin-left: 50px;">Apa nomor polis anda ?</b>
                                        <div style="display: flex;margin-left: 50px; margin-top: 10px;">
                                            <input type="text" id="no_polis" name="no_polis" disabled value="<?php echo $klaims->no_polis ?>" style="width:40%;margin-top: 10px; border-radius: 20px; padding: 10px; border: 1px solid #ccc;">
                                            <div class="error" style="margin-top: 18px" id="error_nopolis"></div>
                                        </div>
                                        <hr style="border: 1px solid #978383;width: 90%;">
                                        <b style="font-size: 14px;margin-left: 50px;">Apa nama perusahaan anda ?</b>
                                        <div style="display: flex;margin-left: 50px; margin-top: 10px;">
                                            <input type="text" id="nama_perusahaan" disabled name="nama_perusahaan" value="<?php echo $klaims->nama_perusahaan ?>" style="width:40%;margin-top: 10px; border-radius: 20px; padding: 10px; border: 1px solid #ccc;">
                                            <div class="error" style="margin-top: 18px" id="error_namacorp"></div>
                                        </div>
                                        <hr style="border: 1px solid #978383;width: 90%;">
                                        <b style="font-size: 14px;margin-left: 50px;">Apa nama karyawan anda ?</b>
                                        <div style="display: flex;margin-left: 50px; margin-top: 10px;">
                                            <input type="text" id="nama_karyawan" disabled name="nama_karyawan" value="<?php echo $klaims->nama_karyawan ?>" style="width:40%;margin-top: 10px; border-radius: 20px; padding: 10px; border: 1px solid #ccc;">
                                            <div class="error" style="margin-top: 18px" id="error_karyawan"></div>
                                        </div>
                                        <hr style="border: 1px solid #978383;width: 90%;">
                                        <b style="font-size: 14px;margin-left: 50px;">Apa nomor kepesertaan karyawan ?</b>
                                        <div style="display: flex;margin-left: 50px; margin-top: 10px;">
                                            <input type="text" id="no_peserta" disabled name="no_peserta" value="<?php echo $klaims->no_peserta ?>" style="width:40%;margin-top: 10px; border-radius: 20px; padding: 10px; border: 1px solid #ccc;">
                                            <div class="error" style="margin-top: 18px" id="error_peserta"></div>
                                        </div>
                                        <hr style="border: 1px solid #978383;width: 90%;">
                                        <b style="font-size: 14px;margin-left: 50px;">Siapa nama pasien yang ingin diklaim manfaatnya ?</b>
                                        <div style="display: flex;margin-left: 50px; margin-top: 10px;">
                                            <input type="text" id="nama_pasien" disabled name="nama_pasien" value="<?php echo $klaims->nama_pasien ?>" style="width:40%;margin-top: 10px; border-radius: 20px; padding: 10px; border: 1px solid #ccc;">
                                            <div class="error" style="margin-top: 18px" id="error_pasien"></div>
                                        </div>
                                        <hr style="border: 1px solid #978383;width: 90%;">
                                        <b style="font-size: 14px;margin-left: 50px;">Nomor kepesertaan pasien yang ingin diklaim manfaatnya ?</b>
                                        <div style="display: flex;margin-left: 50px; margin-top: 10px;">
                                            <input type="text" id="no_pasien" disabled name="no_pasien" value="<?php echo $klaims->no_pasien ?>" style="width:40%;margin-top: 10px; border-radius: 20px; padding: 10px; border: 1px solid #ccc;">
                                            <div class="error" style="margin-top: 18px" id="error_nopasien"></div>
                                        </div>
                                        <hr style="border: 1px solid #978383;width: 90%;">
                                        <b style="font-size: 14px;margin-left: 50px;">Apakah hubungan anda dentan pasien ? </b>
                                        <div style="display: flex;margin-left: 50px; margin-top: 20px;">
                                            <button id="btHub1" class="hubungan <?php echo ($klaims->hubungan == 'Diri Sendiri') ? 'pressed' : '' ?>" data-value="Diri Sendiri" style="margin-right: 25px; height:36px; background-color: #545454; color: white; border-radius: 18px; padding: 6px 36px; border: none;"><b>Diri Sendiri</b></button>
                                            <button id="btHub2" class="hubungan <?php echo ($klaims->hubungan == 'Suami/Istri') ? 'pressed' : '' ?>" data-value="Suami/Istri" style="margin-right: 25px; background-color: #545454; height:36px; color: white; border-radius: 18px; padding: 6px 36px; border: none;"><b>Suami/Istri</b></button>
                                            <button id="btHub3" class="hubungan <?php echo ($klaims->hubungan == 'Anak') ? 'pressed' : '' ?>" data-value="Anak" style="background-color: #545454; height:36px; color: white; border-radius: 18px; padding: 6px 36px; border: none;"><b>Anak</b></button>
                                            <div class="error" style="margin-top: 18px" id="error_hubungan"></div>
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
</body>

</html>