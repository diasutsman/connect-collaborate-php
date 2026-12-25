<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Cek Finansial</title>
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

    /* Fluid Figma Card Grid (1 col Mobile, 2 col Tablet/Desktop) */
    .containers {
        display: grid;
        grid-template-columns: 1fr;
        gap: 14px;
        width: 100%;
        margin-bottom: 20px;
    }

    @media (min-width: 640px) {
        .containers {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }
    }

    .content-box {
        position: relative;
        width: 100%;
        max-width: 100%;
        background-color: #FFFFFF;
        padding: 20px;
        border-radius: 18px;
        border: 1px solid rgba(15, 23, 42, 0.06);
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.07);
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .content-box .contents {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        width: 100%;
        flex-wrap: wrap;
    }

    .content-box .contents h4 {
        margin: 0 !important;
        font-family: 'Montserrat', sans-serif;
        font-size: 15px;
        color: #111111;
        text-align: left;
    }

    .next-button {
        background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%);
        color: #FFFFFF;
        padding: 10px 24px;
        border: none;
        border-radius: 999px;
        font-family: 'Montserrat', sans-serif;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(189, 3, 6, 0.25);
        white-space: nowrap;
    }

    .next-button:hover {
        filter: brightness(0.95);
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
                    <div class="col-xs-12">
                        <div class="box-body">
                            <div class="nav-tabs-custom" style="margin-top: 25px;">
                                <div class="tab-pane" id="savings">
                                    <div class="containers">
                                        <div class="content-box" >
                                            <div class="contents" style="display: flex">
                                                <h4 style="margin-right: 20px;"> <b>Request Refererral Code</b></h4>
                                                <a  href="">
                                                <button class="next-button">Request</button>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="content-box" >
                                            <div class="contents" style="display: flex">
                                                <h4 style="margin-right: 20px;"> <b>Find me an advisor</b></h4>
                                                <a  href="">
                                                <button class="next-button">Find</button>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!-- <a href="<?php echo base_url(); ?>User/add_user_view"><input type="button" class="form-control" name="addBttn" id="addBttn" value="Add New"></a> -->
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php include "includes/footer.php"; 
        ?>
    </div>
    <!-- ./wrapper -->
    <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/user.js"></script>
</body>

</html>