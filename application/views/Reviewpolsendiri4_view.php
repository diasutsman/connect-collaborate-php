<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Review Polis</title>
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
            border: 1px solid #ddd;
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
    </style>
</head>

<body class="bd-review hold-transition sidebar-mini bd-gray">
    <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
    <div class="wrapper">

        <!-- Header Navbar: style can be found in header.less -->
        <?php require("includes/header.php") ?>

        <!-- Left side column. contains the logo and sidebar -->
        <?php require("includes/navigation.php") ?>
        <div class="content-wrapper">
            <section class="content-header">
                <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
                    Review Polis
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


                                        <b style="font-size: 14px;margin-left: 50px;">Apakah anda telah memiliki Health Insurance? </b>
                                        <div style="display: flex;margin-left: 50px; margin-top: 20px;">
                                            <button style="margin-right: 10px; height:36px; background-color: #545454; color: white; border-radius: 18px; padding: 6px 36px; border: none;"><b>Yes</b></button>
                                            <button style="background-color: #545454; height:36px; color: white; border-radius: 18px; padding: 6px 36px; border: none;"><b>No</b></button>
                                        </div>
                                        <hr style="border: 1px solid #978383;width: 90%;">
                                        <b style="font-size: 14px;margin-left: 50px;">Berapakah limit harian kamar rumah sakit anda?</b>
                                        <div style="display: flex;margin-left: 50px; margin-top: 10px;">
                                            <input type="text" style="width:40%;margin-top: 10px; border-radius: 20px; padding: 10px; border: 1px solid #ccc;">
                                        </div>
                                        <hr style="border: 1px solid #978383;width: 90%;">
                                        <b style="font-size: 14px;margin-left: 50px;">dimanakah coverege area rumah sakit anda? </b>
                                        <div style="margin-left: 50px;margin-top: 16px">
                                            <div style="margin-right: 20px;">
                                                <input type="radio" id="choice1" name="insurance_amount" value="option1">
                                                <label for="choice1">Indonesia</label><br>
                                            </div>
                                            <div style="margin-right: 20px;">
                                                <input type="radio" id="choice2" name="insurance_amount" value="option2">
                                                <label for="choice2">Asia kecuali singapore</label><br>
                                            </div>
                                            <div>
                                                <input type="radio" id="choice3" name="insurance_amount" value="option3">
                                                <label for="choice3">Asia</label>
                                            </div>
                                            <div>
                                                <input type="radio" id="choice3" name="insurance_amount" value="option3">
                                                <label for="choice3">Seluruh dunia</label>
                                            </div>
                                            <div>
                                                <input type="radio" id="choice3" name="insurance_amount" value="option3">
                                                <label for="choice3">Tidak tahu</label>
                                            </div>
                                        </div>
                                        <hr style="border: 1px solid #978383;width: 90%;">
                                        <b style="font-size: 14px;margin-left: 50px;">Apakah anda mengerti pengecualian klaim manfaat rumah sakit? </b>
                                        <div style="display: flex;margin-left: 50px; margin-top: 20px;">
                                            <button style="margin-right: 10px; height:36px; background-color: #545454; color: white; border-radius: 18px; padding: 6px 36px; border: none;"><b>Yes</b></button>
                                            <button style="background-color: #545454; height:36px; color: white; border-radius: 18px; padding: 6px 36px; border: none;"><b>No</b></button>
                                        </div>
                                        <br/>
                                        <div class="pull-right" style="margin-top: 80px;">
                                            <a href="<?php echo base_url(); ?>polis/revsendiri4">
                                                <button type="button" class="btn-start" style="padding:6px 30px">SUBMIT</button>
                                            </a>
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

    <!-- ./wrapper -->
    <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/user.js"></script>
</body>

</html>