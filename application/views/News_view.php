<!DOCTYPE html>
<html>

<head>
  <title><?php echo APP_NAME; ?> | Dashboard</title>
  <?php include "includes/include_js_css.php"; ?>
</head>
<style>
  
  .single_blog_2 {
    flex: 1;
    display: flex;
    flex-direction: column; /* Stacks content vertically */
    justify-content: space-between; /* Pushes content to the top and bottom */
    margin-top: 25px;
    border-radius: 10px;
    overflow: hidden;
    background: var(--colorWhite);
    filter: drop-shadow(0px 30px 40px rgba(8, 5, 33, 0.10));
    -webkit-border-radius: 10px;
    -moz-border-radius: 10px;
    -ms-border-radius: 10px;
    -o-border-radius: 10px;
    height: 100%; /* Ensures consistent height */
}


.single_blog_2_img {
    position: relative;
    display: block;
    width: 100%; /* Ensures the container takes the full width */
    height: 200px; /* Adjust this height as needed */
    overflow: hidden; /* Ensures excess parts of the image are hidden */
}

.single_blog_2_img img {
    object-fit: cover; /* Stretches the image to cover the container without distortion */
    width: 100%; /* Ensures the image spans the width of the container */
    height: 100%; /* Ensures the image spans the height of the container */
    display: block; /* Removes extra spacing below the image */
    transition: all linear .3s;
    -webkit-transition: all linear .3s;
    -moz-transition: all linear .3s;
    -ms-transition: all linear .3s;
    -o-transition: all linear .3s;
}

.single_blog_2_text {
    padding-left: 20px;
    padding-top: 10px;
    padding-bottom: 10px;
}

.single_blog_2_text2 {
    padding-left: 20px;
}

.single_blog_2_text ul {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    margin-bottom: 25px;
}

.single_blog_2_text ul li {
    color: var(--colorBlack);
    font-family: var(--headingFont);
    font-size: 14px;
    font-weight: 500;
    text-transform: uppercase;
}

.single_blog_2_text ul li a {
    background: var(--colorPrimary);
    color: var(--colorWhite);
    font-family: var(--headingFont);
    font-size: 14px;
    font-weight: 500;
    text-transform: uppercase;
    padding: 3px 13px;
    border-radius: 50px;
    margin-right: 12px;
    -webkit-border-radius: 50px;
    -moz-border-radius: 50px;
    -ms-border-radius: 50px;
    -o-border-radius: 50px;
}

.single_blog_2_text ul li span {
    display: inline-block;
    margin-right: 2px;
    width: 17px;
}

.single_blog_2_text .title {
    font-weight: 600;
    margin-bottom: 27px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-transform: uppercase;
}

.single_blog_2_text .read_btn {
    margin-bottom: 5px;
}

.single_blog_2:hover .single_blog_2_img img {
    transform: scale(1.05);
    -webkit-transform: scale(1.05);
    -moz-transform: scale(1.05);
    -ms-transform: scale(1.05);
    -o-transform: scale(1.05);
}

.blog-rectangle {
  border: 2px solid #ddd; /* Light grey border */
  border-radius: 10px; /* Rounded corners */
  padding: 0px; /* Space inside the rectangle */
  min-height: 415px;
  background-color: #fff; /* White background for contrast */
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Optional shadow for depth */
  margin-bottom: 20px; /* Space between blog posts */
  transition: transform 0.3s ease, box-shadow 0.3s ease; /* Smooth hover effect */
}

.blog-rectangle:hover {
  transform: translateY(-5px); /* Slightly lift the rectangle */
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); /* Enhance shadow on hover */
}

  .card {
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border: 1px solid #e3e6f0;
    border-radius: 0.35rem;
  }

  .border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
  }

  .shadow {
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
  }

  .h-100 {
    height: 100% !important;
  }

  .pt-2,
  .py-2 {
    padding-top: 0.5rem !important;
  }

  .card-body {
    flex: 1 1 auto;
    min-height: 1px;
    padding: 1.25rem;
  }


  .no-gutters {
    margin-right: 0;
    margin-left: 0;
  }

  .no-gutters>.col,
  .no-gutters>[class*="col-"] {
    padding-right: 0;
    padding-left: 0;
  }

  .align-items-center {
    align-items: center !important;
  }

  .mr-2,
  .mx-2 {
    margin-right: 0.5rem !important;
  }

  .text-xs {
    font-size: 1.5rem;
  }

  .font-weight-bold {
    font-weight: 700 !important;
  }

  .text-primary {
    color: #4e73df !important;
  }

  .text-uppercase,
  .dropdown .dropdown-menu .dropdown-header,
  .sidebar .sidebar-heading {
    text-transform: uppercase !important;
  }


  h1,
  h2,
  h3,
  h4,
  h5,
  h6 {
    margin-top: 0;
    margin-bottom: 0.5rem;
  }

  h1,
  h2,
  h3,
  h4,
  h5,
  h6,
  .h1,
  .h2,
  .h3,
  .h4,
  .h5,
  .h6 {
    margin-bottom: 0.5rem;
    font-weight: 400;
    line-height: 1.2;
  }

  h5,
  .h5 {
    font-size: 1.25rem;
  }


  .col {
    flex-basis: 0;
    flex-grow: 1;
    max-width: 100%;
  }

  .col-auto {
    flex: 0 1 auto;
    width: auto;
    max-width: 100%;
  }

  .col-1,
  .col-2,
  .col-3,
  .col-4,
  .col-5,
  .col-6,
  .col-7,
  .col-8,
  .col-9,
  .col-10,
  .col-11,
  .col-12,
  .col,
  .col-auto,
  .col-sm-1,
  .col-sm-2,
  .col-sm-4,
  .col-sm-5,
  .col-sm-6,
  .col-sm-7,
  .col-sm-8,
  .col-sm-10,
  .col-sm-11,
  .col-sm-12,
  .col-sm,
  .col-sm-auto,
  .col-md-1,
  .col-md-2,
  .col-md-5,
  .col-md-6,
  .col-md-7,
  .col-md-8,
  .col-md-9,
  .col-md-10,
  .col-md-12,
  .col-md,
  .col-md-auto,
  .col-lg-1,
  .col-lg-2,
  .col-lg-3,
  .col-lg-4,
  .col-lg-5,
  .col-lg-6,
  .col-lg-7,
  .col-lg-8,
  .col-lg-9,
  .col-lg-10,
  .col-lg-11,
  .col-lg-12,
  .col-lg,
  .col-lg-auto,
  .col-xl-1,
  .col-xl-2,
  .col-xl-3,
  .col-xl-5,
  .col-xl-6,
  .col-xl-7,
  .col-xl-8,
  .col-xl-9,
  .col-xl-10,
  .col-xl-11,
  .col-xl-12,
  .col-xl,
  .col-xl-auto {
    position: relative;
    /* width: 100%; */
    padding-right: 0.75rem;
    padding-left: 0.75rem;
  }

  

  .text-gray-300 {
    color: #dddfeb !important;
  }

  /* .col-md-6 {
        flex: 0 0 50%;
        max-width: 50%;
    } */

  .col-xl-3 {
    flex: 0 0 25%;
    max-width: 25%;
  }

  .mb-4,
  .my-4 {
    margin-bottom: 1.5rem !important;
  }

  .border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
  }

  .border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
  }

  .border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
  }

  .border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
  }

  .divbackground{
      min-height: 193px;
    width: 100%;
    color:#fff;
    margin-bottom: 40px;
    margin-top:24px;
    border-radius:12px;
    padding:28px; 
    background-image: url('<?php echo base_url(); ?>dist/img/holdhand.png');
    background-color:#C40000;
    background-repeat:no-repeat;
    background-position: center;
    background-size: cover;

    }

  .icon-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    justify-items: center; /* Centers individual items horizontally within their grid cell */
    text-align: center;
    justify-content: center; 
    margin-bottom: 10px;
  }

  .icon-item {
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .icon-item i {
    font-size: 20px;
    margin-bottom: 10px;
  }

  .icon-label {
    font-size: 9px;
    color: grey;
    line-height: 1.5;
  }

  .hidden {
  display: none; /* or visibility: hidden; */
}

.div-icon-sm {
  /* background-color: #C40000; or visibility: hidden; */
  padding:8px;
  margin-right:9px;
  background: #C40000;
  display:inline-block;
  border-radius: 100%;
}

.row {
    display: flex;
    flex-wrap: wrap;
    padding-left: 15px;
  }

.col-md-4 {
    width: 33.33333333%; /* Retains the width */
    display: flex; /* Makes the column a flex container */
    flex-direction: column; /* Ensures content stacks vertically */
    justify-content: stretch; /* Ensures equal height */
}

.cardbody{
    width: 27%;
  }

  @media (max-width: 1024px) {
    .content-header{
      display: none;
    }

    .hero-unit.divbackground {
    min-height: 193px;
    width: 100%;
    color: #fff;
    margin-bottom: 40px;
    margin-top: 24px;
    border-radius: 12px;
    padding: 28px;
    background-image: url('<?php echo base_url(); ?>dist/img/holdhand.png');
    background-color: #C40000;
    background-repeat: no-repeat;
    background-position: center right; 
    background-size: cover;
    background-size: 500px 158px;
  }

  .tulisandiv {
    margin-top: 10px;
  }

  .descperson {
    width: 100% !important;
  }

  /* .row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -0.75rem;
    margin-left: -0.75rem;
    width: 315px;
  } */

  .cardbody {
    width: 25% !important;
  }
}

@media (max-width: 820px) {
    .content-header{
      display: none;
    }

    .ati_berita_rutin {
      margin-bottom: 20px;
    }

    .news_card {
      height: 160px !important;
    }

    .hero-unit.divbackground {
    min-height: 193px;
    width: 100%;
    color: #fff;
    margin-bottom: 40px;
    margin-top: 24px;
    border-radius: 12px;
    padding: 28px;
    background-image: url('<?php echo base_url(); ?>dist/img/holdhand.png');
    background-color: #C40000;
    background-repeat: no-repeat;
    background-position: center right; 
    background-size: cover;
    background-size: 500px 158px;
  }

  .tulisandiv {
    margin-top: 10px;
  }

  .descperson {
    width: 100% !important;
  }

  .cardbody {
    width: 100% !important;
  }

 
}

@media (max-width: 768px) {
  .content-header{
    display: none;
  }

  .blog-rectangle {
    border: 2px solid #ddd; /* Light grey border */
    border-radius: 10px; /* Rounded corners */
    padding: 0px; /* Space inside the rectangle */
    min-height: 0px;
    background-color: #fff; /* White background for contrast */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Optional shadow for depth */
    margin-bottom: 20px; /* Space between blog posts */
    transition: transform 0.3s ease, box-shadow 0.3s ease; /* Smooth hover effect */
  }
  .hero-unit.divbackground{
      min-height: 400px;
    width: 100%;
    color:#fff;
    margin-bottom: 40px;
    margin-top:24px;
    border-radius:12px;
    padding:28px; 
    background-image: url('<?php echo base_url(); ?>dist/img/holdhand.png');
    background-color:#C40000;
    background-repeat:no-repeat;
    background-position: top right;
    background-size: cover;
    background-size: 700px 185px;

    }

    .tulisandiv{
      margin-top:170px;
    }

    .descperson{
      width: 100% !important;
    }

    .row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -0.75rem;
    margin-left: -0.75rem;
    /* width: 315px; */
/*    padding-bottom: 190px;*/
  }

  .cardbody {
    width: 100% !important;
  }

  .col-md-4 {
    width: 100%; 
    display: flex; /* Makes the column a flex container */
    flex-direction: column; /* Ensures content stacks vertically */
    justify-content: stretch; /* Ensures equal height */
}

.single_blog_2_text {
    padding-left: 10px;
    padding-top: 10px;
    padding-bottom: 10px;
}

.single_blog_2_text2 {
    padding-left: 10px;
}

.single_blog_2_text {
    font-size: 12px !important;
}

.single_blog_2_text2 {
  font-size: 8px !important;
}


.dateby{
  font-size: 8px !important;
}

.single_blog_2_img {
    position: relative;
    display: block;
    width: 100%; /* Ensures the container takes the full width */
    height: 100px; /* Adjust this height as needed */
    overflow: hidden; /* Ensures excess parts of the image are hidden */
}

  }

  
.mt_95 {
	margin-top: 95px !important;
}

.w-100 {
  width: 100%;
}

.news_card {
  height: 280px;
}


</style>

<body class="bd-news hold-transition sidebar-mini bd-gray">
  <div class="wrapper">
    <?php include "includes/header.php" ?>
    <!-- Hidden Value -->
    <?php include "includes/hidden.php" ?>
    <!-- Navigation Bar -->
    <?php include "includes/navigation.php" ?>
          

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      
      <!-- Content Header (Page header) -->
      <section class="content-header mobile">
        <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
          News &amp; Events
        </h1>
        <!-- <ol class="breadcrumb">
          <li class="active"><a href="#"><i class="fa fa-home"></i> Home</a></li>
          <li><a href="<?php echo base_url() ?>home/beranda">Home Screen</a></li>
        </ol> -->
      </section>

      <!-- Main content -->
      <section class="content content-header">
        <div class="divbackground">
          <p  class="tulisandiv" style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"></p>
          <h3 style="font-family: Montserrat;font-size: 32px;font-weight: 700;line-height: 39.01px;">News &amp; Events</h3>
          <p class="descperson" style="width: 100%;max-width: 480px;margin-top:10px;font-family: Montserrat;font-size: 14px;font-weight: 400;line-height: 20px;">Financial freedom is a mental, emotional and educational process.</p>
         
        </div>
      </section>
      <div class="search-bar white">
          <input type='text' id="txtSearch" name="txtSearch" placeholder='Search Here' />
          <i class="fa fa-search" aria-hidden="true"></i>
        </div>
      <section class="pb-10">
        <div style="font-size:20px;margin-bottom: 20px;padding-left: 16px">
          <b>Events</b>
        </div>
        <div id="events_result">
          <div class="newsSlider">
            <?php
              $child = 1;
              foreach ($eventList as $blog) : ?>
                <div class="col-xl-4 col-md-4 col-xs-12 wow fadeInUp">
                  <div class="ati_berita_rutin <?php echo ($child > 3) ? "more" : "" ?>" style="min-height:285px;background: #fff;">
                    <a href="<?php echo base_url(); ?>news/detail/<?php echo $blog->idblog; ?>">
                      <div class="ati_berita_rutin_img">
                          <img src="<?php echo base_url(); ?>images/blog/<?php echo $blog->image; ?>" alt="blog" class="img-fluid w-100" style="border-top-left-radius:10px;border-top-right-radius:10px;max-height: 140px;">
                      </div>
                      <div class="ati_berita_rutin_teks" style="min-height: 100px;">
                          <a href="<?php echo base_url(); ?>news/detail/<?php echo $blog->idblog; ?>" style="color:black"><b>
                            <?php echo $blog->title;
                          ?>
                        </b></a>
                        <p>
                          <?php echo $blog->subtitle; ?>
                        </p>
                      </div>
                       <div class="single_blog_2_text dateby" style="font-size:10px;margin-top: auto !important">
                      
                        <!-- <div class="col-md-7" style="padding:6px 0px">
                          By Admin &nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-calendar"></span>&nbsp;&nbsp;<b><?php echo date('d F Y - H:i', strtotime($blog->created_date)); ?></b>
                        </div> -->
                        <div class="col-md-5 pull-left" style="padding-left:0;width:40%;font-size: 12px;opacity: 0.7;">
                          <span class="badge label-danger" style="font-size: 11px; padding:4px 8px 4px 8px;"><?php echo $blog->type ?></span>
                        </div>
                        <?php if ($blog->type == "Events" && $blog->name == "") { ?>
                          <div class="col-md-5 pull-right" style="width:60%;text-align: right; gap: 10px;">
                            <a href="<?php echo base_url() ?>daftar?id=<?php echo $blog->idblog ?>"><button type="button" class="icon btRegisterHere" style="padding:6px 15px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px">Join Now</button></a>
                          </div>
                        <?php } else if ($blog->type == "Events") { ?>
                          <div class="col-md-5 pull-right" style="width:60%;padding-right:16px;padding-top:6px;text-align: right; gap: 10px;">
                            <b>Registered on <?php echo date("d M Y H:i", strtotime($blog->dateReg)) ?></b>
                          </div>
                        <?php } ?>
                        <div style="clear:both"></div>
                      </div>
                    </a>
                  </div>
                </div>
            <?php 
              $child++;
            endforeach;  ?>
            <div style="clear: both"><br/></div>
            <?php if (sizeof($eventList) > 3) { ?>
                <center>
                 <a href="javascript:void(0)" id="btMore"><button type="button" class="icon btRegisterHere" style="padding:6px 15px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px"><span class="fa fa-eye"></span> &nbsp;View More...</button></a>
               </center>
            <?php } ?>
          </div>
          
        </div>
        
      </section>
      <center><hr style="border-color:#bebebe;margin:0;width:86%" /></center>
      <section>
      <!-- <div class="row" style="width:100%"> -->
        <div style="padding-left: 20px;font-size:20px;margin-bottom: 20px;margin-top: 40px">
          <b>News</b>
        </div>
        <!-- <div class="search-bar white">
          <input type='text' id="txtSearch" name="txtSearch" placeholder='Search Here' />
          <i class="fa fa-search" aria-hidden="true"></i>
        </div> -->
        <div id='search_result' class='row' style="width:100%">
      <?php
				if (sizeof($blogList) > 0) {
					foreach ($blogList as $blog) : ?>
						<div class="col-xl-4 col-md-4 col-xs-12 wow fadeInUp">
              <a href="<?php echo base_url(); ?>news/detail/<?php echo $blog->idblog; ?>">
                <div class="ati_news_card">
                  <div class="news_card" style="background-image: url(<?php echo base_url(); ?>images/blog/<?php echo $blog->image; ?>);border-radius:10px;width: 100%;background-size: cover;">
                    <!-- <img src="" alt="blog" class="img-fluid w-100"> -->
                  </div>
                </div>
              </a>
						</div>
					<?php endforeach;
				} else { ?>
          <div style="width:100%">
  					<center>
  						<h2 style="margin: 100px 0px 50px 0px">There is no news &amp; events !</h2>
  					</center>
          </div>
				<?php } ?>
      </div>
            <!-- </div> -->
	</section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <?php include "includes/footer.php"; ?>
  </div>
</body>

</html>
<script type="text/javascript" src="<?php echo base_url() ?>dist/js/news.js"></script>
