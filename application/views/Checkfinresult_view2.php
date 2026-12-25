<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?> | Cek Finansial</title>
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

        table {
            border-collapse: collapse;
        }

        td {
            padding-top: .5em;
            padding-bottom: .5em;
        }

        .content {
            padding: 0;
        }

        .top-text {
            font-family: Montserrat;
            font-size: 20px;
            font-weight: 700;
            line-height: 18.29px;
            color:#C40000;
        }

        .top-text2 {
            font-family: Montserrat;
            font-size: 20px;
            font-weight: 700;
            line-height: 18.29px;
            color:#C40000;
            margin-left: 60px;
        }

        .mobile {
            display: none;
        }

        @media (max-width: 768px) {
            .col-md-4, .col-md-1, .col-md-11, .col-md-8, .col-md-6 {
                text-align: center;
            }

            .title .top-text,.title .top-text2 {
                font-size: 10px !important;
                margin-left: 0px !important;
            }

            .part {
                width: 50%;
                float:left;
            }

            .mobile {
                display: inline-block;
            }

            .desktop {
                display: none;
            }

            .cc-cf-profile-col {
                padding: 6px 12px 14px !important;
            }
        }
    </style>
</head>

<?php $cc_has_custom_figma_nav = true; ?>
<body class="bd-finansial hold-transition sidebar-mini bd-gray cc-figma-body cc-pub-body cc-pub-result">
    <header class="cc-pub-hero">
      <div class="cc-pub-hero-inner">
        <div class="cc-pub-hero-top">
          <a href="<?php echo base_url('home'); ?>" class="cc-pub-brand">
            <img src="<?php echo base_url('dist/img/logo_white.png'); ?>" alt="Connect Collaborate" />
            <span>CONNECT COLLABORATE</span>
          </a>
          <a href="#shareDialog" data-toggle="modal" class="cc-pub-back"><span class="fa fa-share-alt"></span> Share</a>
        </div>
        <h1 class="cc-pub-title">Financial Check Up</h1>
        <p class="cc-pub-sub">Ringkasan Hasil Analisa Kesehatan Finansial</p>
      </div>
    </header>
    <div class="wrapper">
        <div class="content">
            <section class="content-header" style="margin-left: 20px">
                <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
                    Financial
                </h1>
                <p style="font-family: Montserrat;color:#000;font-size: 13px;font-weight: 300;line-height: 18.29px;">Check Up Result</p>
            </section>

            <!-- <form id="productView" method="POST" action="<?php echo base_url() ?>User"> -->
            <section class="content" style="padding: 0 !important">
                <div class="hero-unit" style="height: 100%;width: auto;color:#fff;margin:6px 22px;border-radius:12px;padding:40px;background-color:#fff;background-repeat:no-repeat;background-position: center">
                    
                    <div class="row">
                        <div class="col-md-12" style="font-family: Montserrat;font-size: 16px;color:#6B7280;font-style: italic;font-weight: 500;margin-bottom: 6px;">
                            Result
                        </div>
                        <?php
                        $ccCfPhoto = trim((string) (($checkfins->foto_kontak != '') ? $checkfins->foto_kontak : $this->session->userdata('photo')));
                        $ccCfAvatar = $ccCfPhoto !== '' ? base_url('uploads/profile/' . $ccCfPhoto) : base_url('dist/img/default-photo.png');
                        ?>
                        <div class="col-md-4 cc-cf-profile-col" style="padding:14px 20px">
                            <img src="<?php echo $ccCfAvatar; ?>" onerror="this.onerror=null;this.src='<?php echo base_url('dist/img/default-photo.png'); ?>'" style="width:116px !important;height:116px !important;object-fit:cover;border-radius: 100%" class="user-image" alt="User Image">
                            <p style="margin-top: 20px">
                                <b style="color: black;font-size: 20px"><?php echo $checkfins->nama_kontak ?></b>
                                <p style="color: black;font-size: 15px"><?php 
                                    // Define the original dates
                                    $date1 = date("Y-m-d", strtotime($checkfins->dob_kontak));
                                    $date2 = date("Y-m-d");

                                    // Convert the dates to Unix timestamps using strtotime
                                    $timestamp1 = strtotime($date1);
                                    $timestamp2 = strtotime($date2);

                                    // Calculate the difference in seconds between the two timestamps
                                    $diffInSeconds = abs($timestamp2 - $timestamp1);

                                    // Convert the difference in seconds to years
                                    $diffInYears = $diffInSeconds / (365*60*60*24);

                                    // Output the difference in years
                                    echo floor($diffInYears);
                                ?> tahun</p>
                            </p>
                            <div class="col-md-6" style="padding-left: 0;padding-right: 0">
                                <table width="100%" style="color:black">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <p style="font-size: 10px">Birth<br/>
                                                <b style="font-size:12px"><?php echo date("d F Y",strtotime($checkfins->dob_kontak)) ?></b></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <p style="font-size: 12px;margin-bottom: 0px">Tanggungan Orang Tua<br/>
                                                <div><img src="<?php echo base_url() ?>dist/img/icon/Frame.png" style="margin-top: 18px" height="38px" /><img src="<?php echo base_url() ?>dist/img/icon/Frame-1.png" height="38px" style="margin-top: 10px" /></div></p>
                                                <span class="mobile" style="font-size:40px"><b><?php echo number_format($checkfins->tanggungan) ?></b></span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <p style="font-size: 12px;margin-bottom: 0px">Tanggungan Anak<br/>
                                                <div><img src="<?php echo base_url() ?>dist/img/icon/Group-1.png" height="38px" style="margin-top: 10px" /><img src="<?php echo base_url() ?>dist/img/icon/Group2.png" height="38px" style="margin-top: 10px" /></div></p>
                                                <span class="mobile" style="font-size:40px"><b><?php echo number_format($checkfins->tanggungan2) ?></b></span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6" style="padding-left: 0;padding-right: 0;">
                                <table width="100%" style="margin-bottom:20px;color:black">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <p style="font-size: 10px">Gender<br/>
                                                <b style="font-size:12px"><?php 
                                                if ($checkfins->gender_kontak != "")
                                                    echo $checkfins->gender_kontak == "M" ? "Male" : "Female";
                                                else 
                                                    echo $users->Sex == "M" ? "Male" : "Female" ?></b></p>

                                            </td>
                                        </tr>
                                        <tr class="desktop">
                                            <td>
                                                <p><br/><span style="font-size:40px"><b><?php echo number_format($checkfins->tanggungan) ?></b></span></p>
                                            </td>
                                        </tr>
                                        <tr class="desktop">
                                            <td>
                                                <p><br/><span style="font-size:40px"><b><?php echo number_format($checkfins->tanggungan2) ?></b></span></p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-8" style="color: #000">
                            <div class="row">
                                <div class="col-md-1">
                                    <img src="<?php echo base_url() ?>dist/img/icon/carbon_resultresult.png" style="height:41px;width:41px">
                                </div>
                                <div class="col-md-11" >
                                    <b style="font-size: 20px;"><?php 
                                        $poin1 = 0;
                                        if ($checkfins->saving == "Jumlahnya rutin & konsisten setiap bulan")
                                            $poin1 += 4;
                                        else if ($checkfins->saving == "Rutin nabung bila ada maunya (beli rumah/liburan/hobi)")
                                            $poin1 += 3;
                                        else if ($checkfins->saving == "Menabung jika ada uang lebih")
                                            $poin1 += 2;
                                        else if ($checkfins->saving == "Hampir setiap bulan, uang habis terus")
                                            $poin1 += 1;

                                        if ($checkfins->dana == "Diatas 6 kali pengeluaran bulanan")
                                            $poin1 += 4;
                                        else if ($checkfins->dana == "3-6 kali pengeluaran bulanan")
                                            $poin1 += 3;
                                        else if ($checkfins->dana == "Dibawah 3 kali pengeluaran bulanan")
                                            $poin1 += 2;
                                        else if ($checkfins->dana == "Tidak punya ( Kadang ada/ tidak ada )")
                                            $poin1 += 1;

                                        if ($checkfins->spending == "Merencanakan dan mencatat semua pembelian")
                                            $poin1 += 4;
                                        else if ($checkfins->spending == "Merencanakan pembelian tapi tidak mencatat")
                                            $poin1 += 3;
                                        else if ($checkfins->spending == "Cenderung spontan tanpa perencanaan sebelumnya")
                                            $poin1 += 2;
                                        else if ($checkfins->spending == "Membeli semua barang yang saya mau")
                                            $poin1 += 1;

                                        if ($checkfins->amount == "10%-30% dari penghasilan /bln")
                                            $poin1 += 4;
                                        else if ($checkfins->amount == "30%-50% dari penghasilan /bln")
                                            $poin1 += 3;
                                        else if ($checkfins->amount == "50%-70% dari penghasilan /bln")
                                            $poin1 += 2;
                                        else if ($checkfins->amount == ">70% dari penghasilan /bln")
                                            $poin1 += 1;

                                        $big_label = "";
                                        if ($poin1 >= 16) {
                                            echo "<green>HEALTHY/FIT</green>"; 
                                            $big_label = "HEALTHY/FIT";
                                        } else if ($poin1 >= 13) {
                                            echo "<green>AVERAGE</green>"; 
                                            $big_label = "AVERAGE";
                                        } else if ($poin1 >= 8) {
                                            echo "<yellow>BORDERLINE</yellow>"; 
                                            $big_label = "BORDERLINE";
                                        } else {
                                            echo "<reds>SYMPTOMATIC</reds>";
                                            $big_label = "SYMPTOMATIC";
                                        }
                                    ?></b>

                                    <p style="font-size:12px;margin-top:16px;line-height:22px;font-weight: 400;">
                                        <?php 
                                            if ($poin1 >= 16) {
                                                echo "CONGRATULATION! Perjalanan menuju financial goals kamu on-track! Lanjutkan kebiasaan disiplin menabung & merencanakan pengeluaran, sangat baik jika kamu bisa lebih memperdalam pengetahuan dalam hal pengelolaan keuangan, investasi & proteksi agar SEMUA financial goals kamu jadi nyata.
                                                    <br/><br/>
                                                    Temui financial consultant secara rutin agar semakin banyak hal baik yang bisa kamu lakukan dengan keuanganmu."; 
                                            } else if ($poin1 >= 13) {
                                                echo "HEBAT! Kamu sanggup mengendalikan keinginan untuk menggunakan uang, pertahankan ya! Kamu juga sudah punya kebiasaan dan pola efektif untuk menabung, namun hasilnya akan sangat terasa jika nominal & frekuensinya menjadi teratur. Yuk, mulai tanamkan pada pikiran kamu bahwa menabung bukanlah untuk tujuan-tujuan jangka pendek, tetapi untuk mencapai financial goals kamu.
                                                    <br/><br/>
                                                    Berdiskusilah dengan financial consultant yang bisa diandalkan agar kamu bisa mencapai financial freedom saat pensiun."; 
                                            } else if ($poin1 >= 8) {
                                                echo "WEW! Pengeluaran terlalu ‘mepet’ dengan pemasukan. Yuk, mulai kebiasaan menabung dengan teratur & disiplin, serta merencanakan setiap pembelian, supaya kamu terhindar dari financial problems khususnya bila ada keperluan mendadak. Hidup penuh dengan kejutan-kejutan tak terduga, baik yang menyenangkan maupun menegangkan & kondisi itu menuntut kamu menyiapkan emergency fund dalam jumlah tidak sedikit.
                                                    <br/><br/>
                                                    Jangan menunda untuk mencari financial consultant yang baik & kerjakan apa yang sudah kamu rencanakan bersamanya."; 
                                            } else {
                                                echo "MAYDAY MAYDAY!!! Keuangan kamu dalam BAHAYA. Selain tidak memiliki tabungan yang stabil, kamu juga sulit mengendalikan keinginan untuk menggunakan uang.
                                                    <br/><br/>
                                                    Saatnya untuk berbalik 180 derajat, sebelum semua financial problems tidak dapat kamu kendalikan.
                                                    <br/><br/>
                                                    Carilah financial consultant yang baik, bicarakan semua hal yang perlu mereka ketahui, mulailah sesegera mungkin menyusun financial goals.";
                                            }
                                        ?>
                                    </p>

                                    <p style="font-size:12px;margin-top:20px;line-height: 2.5;"><i>Berdiskusilah dengan financial consultant yang bisa diandalkan agar kamu bisa mencapai financial freedom  saat pensiun.</i></p>
                                </div>
                            </div>
                            <hr style="border: 1px solid #D0D0D0;width: 100%;">
                            <div class="row">
                                <div class="col-md-1">
                                    <img src="<?php echo base_url() ?>dist/img/icon/Goalsres.png" style="height:41px;width:41px">
                                </div>
                                <div class="col-md-11" >
                                    <b style="font-size: 18px;color:#C40000">Goals</b>
                                    <p style="font-size: 12px;">My Financial Goals</p>

                                    <p style="font-size: 12px;line-height: 22px">
                                        <ul style="list-style-type: '-  ';padding-left: 12px">
                                            <?php 
                                            $answers = explode(",", str_replace("travelling, melakukan hobi, beli mobil"," travelling; melakukan hobi; beli mobil",$checkfins->goals));
                                            foreach ($answers as $a) {
                                                echo "<li>".($a == "Lainnya" ? $checkfins->goals_lainnya : str_replace(";",",",$a))."</li>";
                                            }
                                            ?>
                                        </ul>
                                    </p>
                                </div>
                            </div>
                            <hr style="border: 1px solid #D0D0D0;width: 100%;">
                            <div class="row">
                                <div class="col-md-1">
                                    <img src="<?php echo base_url() ?>dist/img/icon/tdesign_moneyres.png" style="height:41px;width:41px">
                                </div>
                                <div class="col-md-11" >
                                    <b style="font-size: 18px;color:#C40000">Savings</b>
                                    <p style="font-size: 12px;">My Saving</p>

                                    <p style="font-size: 12px;line-height: 22px">
                                        <ul style="list-style-type: '-  ';padding-left: 12px">
                                            <?php 
                                            $answers = explode(",", $checkfins->saving);
                                            foreach ($answers as $a) {
                                                echo "<li>".$a."</li>";
                                            }
                                            $answers = explode(",", $checkfins->dana);
                                            foreach ($answers as $a) {
                                                echo "<li>Dana darurat saya: ".$a."</li>";
                                            }
                                            ?>
                                        </ul>
                                    </p>
                                </div>
                            </div>
                            <hr style="border: 1px solid #D0D0D0;width: 100%;">
                            <div class="row">
                                <div class="col-md-1">
                                    <img src="<?php echo base_url() ?>dist/img/icon/fluent_money-calculator-24-regular.png" style="height:41px;width:41px">
                                </div>
                                <div class="col-md-11" >
                                    <b style="font-size: 18px;color:#C40000">Spendings</b>
                                    <p style="font-size: 12px;">Tipe Spending Saya</p>

                                    <p style="font-size: 12px;line-height: 22px">
                                        <ul style="list-style-type: '-  ';padding-left: 12px">
                                            <?php 
                                            $answers = explode(",", $checkfins->spending);
                                            foreach ($answers as $a) {
                                                echo "<li>".$a."</li>";
                                            }
                                            $answers = explode(",", $checkfins->amount);
                                            foreach ($answers as $a) {
                                                echo "<li>Total spending saya: ".$a."</li>";
                                            }
                                            ?>
                                        </ul>
                                    </p>
                                </div>
                            </div>
                            <hr style="border: 1px solid #D0D0D0;width: 100%;">
                            <div class="row">
                                <div class="col-md-1">
                                    <img src="<?php echo base_url() ?>dist/img/icon/icon-park-outline_protect.png" style="height:41px;width:41px">
                                </div>
                                <div class="col-md-11" >
                                    <b style="font-size: 18px;color:#C40000">Protection</b>
                                    <p style="font-size: 12px;">Jenis Proteksi</p>

                                    <p style="font-size: 10px;">
                                        <ul style="list-style-type: '-  ';padding-left: 12px">
                                            <?php 
                                            $answers = explode(",", $checkfins->proteksi);
                                            foreach ($answers as $a) {
                                                echo "<li>".$a."</li>";
                                            } 
                                            $answers = explode(",", $checkfins->budget);
                                            foreach ($answers as $a) {
                                                echo "<li>Alokasi ".$a."</li>";
                                            }
                                            ?>
                                        </ul>
                                    </p>
                                </div>
                            </div>
                            <hr style="border: 1px solid #D0D0D0;width: 100%;">
                            <div class="row">
                                <div class="col-md-1">
                                    <img src="<?php echo base_url() ?>dist/img/icon/carbon_crop-growth.png" style="height:41px;width:41px">
                                </div>
                                <div class="col-md-11" >
                                    <b style="font-size: 18px;color:#C40000">Investment</b>
                                    <p style="font-size: 12px;">Jenis Investasi</p>

                                    <p style="font-size: 10px;">
                                        <ul style="list-style-type: '-  ';padding-left: 12px">
                                            <?php 
                                            $answers = explode(",", str_replace("Tidak,", "Tidak;",str_replace("Ya,","Ya;",$checkfins->investasi)));
                                            foreach ($answers as $a) {
                                                echo "<li>".str_replace(";",",",$a)."</li>";
                                            }
                                            if (!in_array("Tidak; saya tidak berinvestasi", $answers)) {
                                                echo "<li>Saya berinvestasi di:</li>";
                                                $answers = explode(",", $checkfins->rencana);
                                                foreach ($answers as $a) {
                                                    echo "<li>".$a."</li>";
                                                }
                                            }
                                            ?>
                                        </ul>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End of Banner -->

            </section>
            <section class="content" style="padding: 0 !important; margin-top: 20px">
                <div class="hero-unit" style="width: auto;color:#fff;margin-bottom: 40px;margin:10px 24px;border-radius:12px;padding:40px; background-image: url('<?php echo base_url(); ?>dist/img/icon/frame background.png');background-color:white;background-repeat:no-repeat;background-position: right top;background-size: 30%;">
                    <div style="width:100%">
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;line-height: 18.29px;color:#C40000">MY HABIT ON...</p>
                        <?php 
                        $label1 = "";
                        $label2 = "";
                        $label3 = "";
                        ?>
                        <h3 style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 17px;color:black">
                            <green><b>SAVING: <?php 
                                if ($checkfins->dana == "Tidak punya ( Kadang ada/ tidak ada )") {
                                    echo "Need a Savior ;p";
                                    $label1 = "Need a Savior ;p";
                                } else if ($checkfins->saving == "Jumlahnya rutin & konsisten setiap bulan" && $checkfins->dana == "Diatas 6 kali pengeluaran bulanan") {
                                    echo "Disciplined Saver";
                                    $label1 = "Disciplined Saver";
                                } else if ($checkfins->spending == "Menabung jika ada uang lebih" || $checkfins->spending == "Hampir setiap bulan, uang habis terus") {
                                    echo "Leftover Saver";
                                    $label1 = "Leftover Saver";
                                } else {
                                    echo "Seasonal Saver";
                                    $label1 = "Seasonal Saver";
                                }
                            ?></b></green><br>
                            <yellow><b>SPENDING: <?php 
                                if ($checkfins->spending == "Membeli semua barang yang saya mau" && $checkfins->amount == ">70% dari penghasilan /bln") {
                                    echo "Big Spender";
                                    $label2 = "Big Spender";
                                } else if (($checkfins->spending == "Merencanakan dan mencatat semua pembelian" || $checkfins->spending == "Merencanakan pembelian tapi tidak mencatat") && $checkfins->spending == "10%-30% dari penghasilan /bln") {
                                    echo "Disciplined Saver";
                                    $label2 = "Disciplined Saver";
                                } else if ($checkfins->spending == "10%-30% dari penghasilan /bln") {
                                    echo "Balanced Spender";
                                    $label2 = "Balanced Spender";
                                } else {
                                    echo "Spontaneous Spender";
                                    $label2 = "Spontaneous Spender";
                                }
                            ?></b></yellow><br>
                            <reds><b>PROTECTION: <?php 
                                if ($checkfins->proteksi == "Belum memiliki asuransi") {
                                    echo "Defenseless & Unprotected";
                                    $label3 = "Defenseless & Unprotected";
                                } else if ($checkfins->budget == "10%-30% dari penghasilan /bln") {
                                    echo "Beginner";
                                    $label3 = "Beginner";
                                } else if ($checkfins->budget == "30%-50% dari penghasilan /bln") {
                                    echo "Guarded";
                                    $label3 = "Guarded";
                                } else {
                                    echo "Well-guarded Protector";
                                    $label3 = "Well-guarded Protector";
                                }
                            ?></b></reds>
                        </h3>
                        <p style="width: 650px;max-width:100%;margin-top:24px;font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 30px;color:black">
                            <?php
                            if ($label3 == "Defenseless & Unprotected") {
                                echo "OOW! Jaman now, semakin sedikit loh orang-orang yang tidak memiliki proteksi seperti kamu. But it’s never too late to start & the best time to start is NOW! Hurry up, segera atur waktu untuk diskusi kebutuhan asuransimu dengan financial consultant yang kamu percaya sambil lunch or dinner ;)";
                            } else if ($label3 == "Well-guarded Protector") {
                                echo "WOW! Hanya segelintir orang saja loh yang seperti kamu yang sangat percaya & sadar berasuransi. Setelah bagian proteksi terpenuhi, kamu bisa explore lebih banyak ke investasi sesuai profil resiko & financial goals kamu. So, it’s time to call your financial consultant & buy them a cup of coffee ;)";
                            } else if ($label3 == "Guarded") {
                                echo "WOHOO! Menurut financial ratio, alokasi premi asuransi kamu termasuk baik loh. Pertahankan terus yah. More advance level untuk kamu, konsultasikan dengan financial consultant yang kamu percaya apakah produk-produk asuransi yang kamu ambil sudah sesuai dengan profil & financial goals kamu.";
                            } else if ($label3 == "Beginner") {
                                echo "GOOD START! Kamu adalah bagian dari generasi jaman now di Indonesia yang menyadari pentingnya asuransi untuk mentransfer resiko. Saatnya yang tepat bagi kamu meningkatkan proteksi kamu. Konsultasikan dengan financial consultant yang kamu percaya, tanyakan program apa yang cocok untuk melengkapi program asuransi yang sudah kamu miliki.";
                            }
                            ?>
                        </p>
                    </div>
                </div>
            </section>
            <section class="content" style="padding: 0 !important; margin-top: 20px">
                <div class="hero-unit" style="width: auto;color:#fff;margin:0px 24px;border-radius:12px;padding:40px 28px; background-color:white">
                    <div class="row">
                        <div class="col-md-6 part title pull-left" style="width:50%;text-align: right;">
                            <p class="top-text" style="font-size: 15px">Rujukan</p>
                            
                        </div>
                        <div class="col-md-6 part title pull-left" style="width:50%;text-align: left;">
                            <p class="top-text2" style="font-size: 15px"><?php echo $checkfins->nama_kontak ?></p>
                        </div>
                        <div style="clear: both;"></div>
                        <div class="col-md-12 text-center">
                            <div class="col-md-6 part pull-left" style="width:50%;text-align: left;position: relative;">
                                <span class="top-text levels2 text-right" id="level1" style="right:130px; top: 45px; width:90px; position: absolute;">
                                    <span style="color: #43cdff">20-30%</span>
                                </span>
                                <span class="top-text levels2 text-right" id="level2" style="right:170px; top: 125px; width:90px; position: absolute;">
                                    <span style="color: #ff43a7"><20%</span>
                                </span>
                                <span class="top-text levels2 text-right" id="level3" style="right:210px; top: 205px; width:90px; position: absolute;">
                                    <span style="color: #ff9421"><10%</span>
                                </span>
                                <span class="top-text levels2 text-right" id="level4" style="right:275px; top: 285px; width:90px; position: absolute;">
                                    <span style="color: #ff506f">3-6 Bln</span>
                                </span>
                                <span class="top-text levels2 text-right" id="level5" style="right:320px; top: 365px; width:90px; position: absolute;">
                                    <span style="color: #ab4aff">30-60%</span>
                                </span>
                            </div>
                            <div class="col-md-6 part pull-right" style="width:50%;text-align: left;position: relative;">
                                <span class="top-text levels text-left" id="level1" style="right:130px; top: 45px; width:90px; position: absolute;"><?php
                                    if ($checkfins->fund == "< 10% dari penghasilan /bln") {
                                        echo "<reds>< 10%</reds>";
                                    } else if ($checkfins->fund == "10%-20% dari penghasilan /bln") {
                                        echo "<green>10-20%</green>";
                                    } else if ($checkfins->fund == "20%-30% dari penghasilan /bln") {
                                        echo "<green>20-30%</green>";
                                    } else if ($checkfins->fund == ">30% dari penghasilan /bln") {
                                        echo "<green>> 30%</green>";
                                    } else 
                                        echo "<reds>0%</reds>";
                                ?></span>
                                <span class="top-text levels text-left" id="level2" style="right:170px; top: 125px; width:90px; position: absolute;"><?php
                                    if ($checkfins->pensiun == "Ya") {
                                        echo "<green>10-20%</green>";
                                    } else if ($checkfins->pensiun == "Tidak") {
                                        echo "<reds>0%</reds>";
                                    }
                                ?></span>
                                <span class="top-text levels text-left" id="level3" style="right:210px; top: 205px; width:90px; position: absolute;"><?php
                                    if ($checkfins->budget == "10%-30% dari penghasilan /bln") {
                                        echo "<green>10-30%</green>";
                                    } else if ($checkfins->budget == "30%-50% dari penghasilan /bln") {
                                        echo "<green>30-50%</green>";
                                    } else if ($checkfins->budget == "50%-70% dari penghasilan /bln") {
                                        echo "<green>50-70%</green>";
                                    } else if ($checkfins->budget == ">70% dari penghasilan /bln") {
                                        echo "<green>> 70%</green>";
                                    } else {
                                        echo "<reds>0%</reds>";
                                    }
                                ?></span>
                                <span class="top-text levels text-left" id="level4" style="right:275px; top: 285px; width:90px; position: absolute;"><?php
                                    if ($checkfins->dana == "Di atas 6 kali pengeluaran bulanan") {
                                        echo "<green>> 6 Bln</green>";
                                    } else if ($checkfins->dana == "3-6 kali pengeluaran bulanan") {
                                        echo "<green>3-6 Bln</green>";
                                    } else if ($checkfins->dana == "Dibawah 3 kali pengeluaran bulanan") {
                                        echo "<reds>< 3 Bln</reds>";
                                    } else {
                                        echo "<reds>0 Bln</reds>";
                                    }
                                ?></span>
                                <span class="top-text levels text-left" id="level5" style="right:320px; top: 365px; width:90px; position: absolute;"><?php
                                    if ($checkfins->amount == "10%-30% dari penghasilan /bln") {
                                        echo "<green>10-30%</green>";
                                    } else if ($checkfins->amount == "30%-50% dari penghasilan /bln") {
                                        echo "<green>30-50%</green>";
                                    } else if ($checkfins->amount == "50%-70% dari penghasilan /bln") {
                                        echo "<reds>50-70%</reds>";
                                    } else if ($checkfins->amount == ">70% dari penghasilan /bln") {
                                        echo "<reds>>70%</reds>";
                                    } else {
                                        echo "<green>0%</green>";
                                    }
                                ?></span>
                            </div>
                            <div style="clear: both;"></div>
                            <img src="<?php echo base_url(); ?>dist/img/icon/Piramida2.png" id="piramida" style="max-width: 100%" />
                            
                        </div>
                    </div>
                    
                </div>
            </section>
            <section class="content" style="padding:0 !important; margin-top: 20px">
                <div class="hero-unit" style="height: 100%;width: auto;color:#fff;margin:10px 24px;border-radius:12px;padding:40px 20px;background-color:#fff;background-repeat:no-repeat;background-position: center">
                    <div class="col-md-1">
                        <img src="<?php echo base_url() ?>dist/img/icon/icon-park_future-build-three.png" style="height:48px;width:48px">
                    </div>
                    <div class="col-md-11" style="color: #000;">
                        <b style="font-size: 20px;">Future Forecast</b>

                        <p style="font-size:12px;margin-top:16px;line-height:22px;font-weight: 400;">
                            <?php
                            if ($big_label == "HEALTHY/FIT") {
                                echo "Tidak sulit bagi kamu untuk memiliki pensiun terjamin, ga tergantung anak & ga harus terus aktif bekerja. Kamu on-track untuk memiliki pensiun yang ideal & hidup mengandalkan passive income.
                                    <br/><br/>
                                    Hidup lebih bermakna karena bisa menjadi seorang filantrofis, berbagi berkat bagi sesama, bekerja/aktifitas cuma karena suka bukan karena harus.
                                    <br/><br/>
                                    Semua terbentang di masa depanmu jika kamu terus melakukan apa yang sudah kamu lakukan selama ini.";
                            } else if ($big_label == "AVERAGE") {
                                echo "Hidup layak, cukup makan cukup tidur sudah tersedia di masa pensiun kamu. Namun untuk hidup sesuai keinginan, kamu masih butuh perencanaan keuangan yang lebih baik.
                                    <br/><br/>
                                    Kebiasaan menabung hanya untuk jangka pendek mengancam kamu pada masa pensiun masih harus bekerja loh.
                                    <br/><br/>
                                    Jika kamu belum bisa memperbaiki pola menabung, maka besar kemungkinan aset yang kamu kumpulkan harus siap kamu lepas jika ada keperluan mendesak.";
                            } else if ($big_label == "BORDERLINE") {
                                echo "Pensiun tanpa perlu memikirkan financial problems masih tanda tanya. Di hari pensiun nanti besar kemungkinan kamu masih harus bekerja atau mengelola bisnis yang menghasilkan, karena kamu masih mengandalkan active income atau 'pro-active' income (alias minta ke anak); kamu sendiri yang menentukan.
                                    <br/>
                                    Dalam 2-3 tahun ke depan, perubahan mengelola uang akan merupakan hal urgent yang perlu kamu benahi. Ingat loh penyesalan selalu datang terlambat & bukan karena apa yang kamu sudah lakukan tapi karena apa yang TIDAK kamu lakukan. Pastinya kamu gak mau sengsara di hari tua kan?
                                    <br/><br/>
                                    <i>Let’s change!</i>";
                            } else if ($big_label == "SYMPTOMATIC") {
                                echo "<i>financial problems</i> sudah dalam antrian, masa depanmu tidaklah lebih baik dari hari ini. Jika kamu terus membiasakan diri dengan gaya hidup hari ini, maka ancaman-ancaman seperti perceraian, anak-anak trauma kemiskinan, terlilit hutang yang tidak terselesaikan, stress berkepanjangan, depresi, dll bukan tidak mungkin akan menjadi bagian dari keseharian hidup kamu di depan loh.
                                    <br/><br/>
                                    Jangan biarkan ini terjadi, ubah masa depan hidupmu SEKARANG!";
                            }
                            ?>
                        </p>
                    </div>
                    <div class="clear"></div>
                </div>
            </section>
            <!-- </form> -->
        </div>
        <?php include "includes/footer.php"; ?>
        <?php include "includes/share_dialog.php"; ?>
    </div>
    <!-- ./wrapper -->
    <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/checkfinresult.js"></script>
</body>

</html>