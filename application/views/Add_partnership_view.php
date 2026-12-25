<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Register Partner</title>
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

        /* Fluid Responsive Form Override (Zero Mobile Table Clipping, Preserves All IDs & Actions) */
        .content-box {
            padding: clamp(18px, 3vw, 32px) !important;
            border-radius: 18px !important;
            border: 1px solid rgba(15, 23, 42, 0.06) !important;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.07) !important;
        }
        .content-box > b,
        .content-box > p,
        .content-box form b,
        .content-box form div {
            margin-left: 0 !important;
        }
        .content-box form table {
            width: 100% !important;
            border-collapse: separate;
            border-spacing: 0;
        }
        .content-box form table td {
            vertical-align: top;
            padding: 8px 12px 10px 0;
            width: 50%;
        }
        .content-box form .form__input {
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            margin-top: 6px !important;
        }
        .content-box form .pull-right {
            margin-right: 0 !important;
        }
        @media (max-width: 768px) {
            .content-box form table,
            .content-box form table tbody,
            .content-box form table tr,
            .content-box form table td {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 4px 0 !important;
            }
            .content-box form table br {
                display: none;
            }
            .content-box form .pull-right {
                float: none !important;
                width: 100% !important;
                text-align: center;
            }
            .content-box form #btsave_nasabah {
                width: 100% !important;
                margin: 14px 0 4px !important;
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
                    Partnership Dashboard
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
                                        <b style="font-size: 30px;margin-left: 50px;">Add Recruitment</b>
                                        <p style="font-size: 12px;margin-left: 50px;">Profile</p>
                                        <form method="post" action="<?php echo base_url() ?>partner/register" onsubmit="return validate()" enctype="multipart/form-data">
                                            <input type="hidden" id="req" name="req" value="<?php echo $req ?>" />
                                            <input type="hidden" id="users" name="users" value="<?php echo $users->userID ?>" />
                                            <table style="width: 100%;">
                                                <tr>
                                                    <td>
                                                        <br>
                                                        <b style="font-size: 14px;margin-left: 50px;">Kode Agent</b>
                                                        <div style="display: flex;margin-left: 50px; margin-top: 10px;">
                                                            <input type="text" id="kode_agent" name="kode_agent" required class="form__input" style="width:80%;margin-top: 10px; padding: 10px;">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <br>
                                                        <b style="font-size: 14px">Nama Agent</b>
                                                        <div style="display: flex; margin-top: 10px;">
                                                            <input type="text" id="nama_agent" name="nama_agent" value="<?php echo $users->employee_name ?>" required class="form__input" style="width:80%;margin-top: 10px; padding: 10px;">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <b style="font-size: 14px;margin-left: 50px;">Tanggal Keluar Kode Agent</b>
                                                        <div style="display: flex;margin-left: 50px; margin-top: 10px;">
                                                            <input type="date" id="tgl_keluar" name="tgl_keluar" required class="form__input" placeholder="Tgl Keluar.." style="width:80%;margin-top: 10px; padding: 10px;">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <br>
                                                        <b style="font-size: 14px">Tanggal Bergabung</b>
                                                        <div style="display: flex; margin-top: 10px;">
                                                            <input type="date" id="tgl_bergabung" name="tgl_bergabung" required class="form__input" placeholder="Tgl Bergabung.." style="width:80%;margin-top: 10px; padding: 10px;">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <b style="font-size: 14px;margin-left: 50px;">Tanggal AAJI</b>
                                                        <div style="display: flex;margin-left: 50px; margin-top: 10px;">
                                                            <input type="date" id="tgl_aaji" name="tgl_aaji" required class="form__input" placeholder="Tgl AAJI.." style="width:80%;margin-top: 10px; padding: 10px;">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <br/>
                                                        <b style="font-size: 14px;margin-left: 50px;">Upload Bukti Lulus AAJI</b>
                                                        <div style="display: flex;margin-left: 50px; margin-top: 10px;">
                                                            <input type="file" id="file_aaji" name="file_aaji" required class="form__input" style="width:80%;margin-top: 10px; padding: 10px;">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <br/>
                                                        <b style="font-size: 14px;">Upload Screenshot Pruforce Agent</b>
                                                        <div style="display: flex;margin-top: 10px;">
                                                            <input type="file" id="file_pruforce" name="file_pruforce" required class="form__input" style="width:80%;margin-top: 10px; padding: 10px;">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">
                                                        <div class="pull-right" style="margin-right: 100px;">
                                                            <br/>
                                                            <a>
                                                                <button type="submit" class="btn-start" style="padding:6px 30px; margin: 24px 45px" id="btsave_nasabah">Submit</button>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </form>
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
    <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/addpartner.js"></script>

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