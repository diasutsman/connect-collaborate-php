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

        /* Container style */
        .containers2 {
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

        .form__input {
            /* box-sizing: border-box; */
            background-color: transparent;
            padding: 0.7rem;
            border-bottom-right-radius: 15px 3px;
            border-bottom-left-radius: 3px 15px;
            border: solid 3px transparent;
            border-bottom: solid 3px #000;
            /* font-family: 'Gochi Hand', cursive; */
            font-size: 18px;
            color: hsla(260, 2%, 25%, 0.7);
            width: 100%;
            margin-bottom: 20px;

            &:focus {
                outline: none;
                border: solid 3px #000;
            }
        }

        .headline {
            font-size: 14px;
            margin-left: 10px;
        }

        .headline2 {
            font-size: 14px;
        }

        /* Fluid Responsive Form Override (Figma Card + Zero Mobile Clipping) */
        .content-box {
            padding: clamp(18px, 3vw, 32px) !important;
            border-radius: 18px !important;
            border: 1px solid rgba(15, 23, 42, 0.06) !important;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.07) !important;
        }
        .content-box .form__input,
        .content-box select {
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            border-radius: 14px !important;
            border: 1.5px solid #E5E7EB !important;
            background: #FFFFFF !important;
            padding: 10px 14px !important;
            font-family: 'Montserrat', sans-serif !important;
            font-size: 13.5px !important;
            color: #111111 !important;
        }
        .content-box .form__input:focus,
        .content-box select:focus {
            border-color: #BD0306 !important;
            outline: none !important;
        }
        @media (max-width: 768px) {
            .content-box {
                padding: 18px 14px !important;
            }
            .content-box .headline,
            .content-box .headline2,
            .content-box form div {
                margin-left: 0 !important;
            }
            .headline,
            .headline2 {
                font-size: 12.5px;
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
                                    <div class="content-box" style="padding-top: 40px">
                                        <b style="font-size: 20px;margin-left: 10px;">Add New Prospect</b>
                                        <p style="font-size: 12px;margin-left: 10px;">Profile</p>
                                        <form method="post" action="<?php echo base_url() ?>productivity/insert">
                                            <div class="col-md-6">
                                                </br>
                                                <b class="headline">Name</b>
                                                <div style="display: flex;margin-left: 10px; margin-top: 15px;">
                                                    <input type="text" id="name" name="name" required class="form__input" style="width:100%;margin-top: -6px; padding: 10px;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                </br>
                                                <b class="headline2" style="margin-left: 10px;">Gender</b>
                                                <div style="display: flex;margin-left: 10px; margin-top: 10px;">
                                                    <select style="width:100%;margin-top: 10px; padding: 10px;border:none;border-bottom:#000 solid" id="gender" name="gender">
                                                        <option value="M">MALE</option>
                                                        <option value="F">FEMALE</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="clear"></div>
                                            <div class="col-md-6">
                                                <br>
                                                <b class="headline">Address</b>
                                                <div style="display: flex;margin-left: 10px; margin-top: 15px;">
                                                    <input type="text" id="address" name="address" class="form__input" style="width:100%;margin-top: 10px; padding: 10px;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <br>
                                                <b class="headline2" style="margin-left: 10px;">Phone</b>
                                                <div style="display: flex; margin-left: 10px; margin-top: 10px;">
                                                    <input type="text" id="phone" required name="phone" class="form__input" style="width:100%;margin-top: 10px; padding: 10px;">
                                                </div>
                                            </div>
                                            <div class="clear"></div>
                                            <div class="col-md-6">
                                                <br>
                                                <b class="headline">Email</b>
                                                <div style="display: flex;margin-left: 10px; margin-top: 10px;">
                                                    <input type="text" id="email" required name="email" class="form__input" style="width:100%;margin-top: 10px; padding: 10px;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <br>
                                                <b class="headline2" style="margin-left: 10px;">Region</b>
                                                <div style="display: flex; margin-left: 10px; margin-top: 10px;">
                                                    <input type="text" id="region" name="region" class="form__input" style="width:100%;margin-top: 10px; padding: 10px;">
                                                </div>
                                            </div>
                                            <div class="clear"></div>
                                            <div class="col-md-6">
                                                <br>
                                                <b class="headline">Job</b>
                                                <div style="display: flex;margin-left: 10px; margin-top: 10px;">
                                                    <input type="text" id="jobs" name="jobs" class="form__input" style="width:100%;margin-top: 10px; padding: 10px;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">

                                            </div>
                                            <div class="clear"></div>

                                            <p class="headline">Budget</p>
                                            <div class="col-md-6">
                                                <br>
                                                <b class="headline">Budget estimate</b>
                                                <div style="display: flex;margin-left: 10px; margin-top: 10px;">
                                                    <input type="text" id="budget" name="budget" required class="form__input" style="width:100%;margin-top: 10px; padding: 10px;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <br>
                                                <b class="headline2" style="margin-left: 10px;">Income estimate</b>
                                                <div style="display: flex; margin-left: 10px; margin-top: 10px;">
                                                    <input type="text" id="estimate" name="estimate" required class="form__input" style="width:100%;margin-top: 10px; padding: 10px;">
                                                </div>
                                            </div>
                                            <div class="clear"></div>

                                            <p class="headline">Appointment</p>
                                            <div class="col-md-6">
                                                <br>
                                                <b class="headline">Time can be reach</b>
                                                <div style="display: flex;margin-left: 10px; margin-top: 10px;">
                                                    <input type="date" id="datefrom" name="datefrom" required class="form__input" placeholder="From.." style="width:100%;margin-top: 10px; padding: 10px;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <br>
                                                <b class="headline2" aria-hidden="true">&nbsp;</b>
                                                <div style="display: flex; margin-left: 10px; margin-top: 10px;">
                                                    <input type="date" id="dateto" name="dateto" required class="form__input" placeholder="To.." style="width:100%;margin-top: 10px; padding: 10px;">
                                                </div>
                                            </div>
                                            <div class="clear"></div>
                                            <div style="display: flex; justify-content: center; margin-top: 24px; margin-bottom: 12px;">
                                                <button type="submit" class="btn-start" style="padding:10px 44px" id="btsave_prospek">Submit</button>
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
    <?php include "includes/footer.php"; ?>
    <!-- ./wrapper -->
    <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/productivity.js"></script>

    <script>
        $(document).ready(function() {
            $('#budget').on('input', function() {
                // Remove non-numeric characters
                var value = $(this).val().replace(/\D/g, '');

                // Add thousand separators
                $(this).val(value.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.'));
            });

            $('#estimate').on('input', function() {
                // Remove non-numeric characters
                var value = $(this).val().replace(/\D/g, '');

                // Add thousand separators
                $(this).val(value.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.'));
            });
        });
    </script>
</body>

</html>