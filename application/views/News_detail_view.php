<!DOCTYPE html>
<html>

<head>
    <title><?php echo APP_NAME; ?> | Dashboard</title>
    <?php include "includes/include_js_css.php"; ?>
</head>
<style>
    .post-media .xs-overlay {
        opacity: .3;
    }

    .post-media .gloosy-btn {
        width: 60px;
        height: 60px;
        line-height: 63px;
        font-size: 0.88235rem;
    }

    .post:not(.post-details) .post-body {
        background-color: #f8fafe;
        padding: 10px 30px 0px;
    }

    .post:not(.format-audio):not(.post-details) .post-media+.post-body {
        width: calc(100% - 60px);
        margin: 0 auto;
        /* margin-top: -22px; */
        z-index: 1;
        position: relative;
    }

    .post .post-media {
        position: relative;
    }

    .post .post-media iframe {
        width: 100%;
        max-width: 680px;
        display: block;
    }

    .container {
        margin-right: auto;
        margin-left: 10px;
        padding-left: 15px;
        padding-right: 15px;
    }

  /* Full-width outer rectangle */
.post-rectangle-full {
  border: 1px solid rgba(15, 23, 42, 0.06);
  border-radius: 18px;
  padding: clamp(16px, 3vw, 28px);
  background-color: #FFFFFF;
  box-shadow: 0 4px 16px rgba(15, 23, 42, 0.07);
  margin-bottom: 24px;
  overflow: hidden;
  box-sizing: border-box;
  margin-left: 15px;
  margin-right: 15px;
  padding-bottom: 32px;
}

.post {
    position: relative; /* Ensures proper positioning for inner elements */
    width: 100%;
    height: 100%; /* Ensures the container can define the image's size */
    overflow: hidden; /* Prevents image overflow if needed */
}

.post-media {
    width: 100%;
    height: 100%; /* Matches the parent's height */
}

.post-image {
    width: 100%;
    height: 300px;
    object-fit: cover; /* Ensures the image covers the entire container */
    border-radius: 8px; /* Optional: Add rounded corners */
}


/* Ensure text wraps properly in post-details */
.post-details .entry-content {
  word-wrap: break-word;
  line-height: 2;
  font-size: 12px;
}

.col-lg-8 {
        width: 100%;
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
            <!-- <section class="content-header mobile">
                <h1 style="font-family: Montserrat;font-size: 25px;font-weight: 700;line-height: 30.48px;">
                    Dashboard
                </h1>
            </section> -->
            <section>
        <div style="padding-left: 25px;margin-bottom:10px;font-size:20px">
        <b>NEWS</b>
        </div>
      </section>
            <section class="xs-section-padding">
                <div class="container-fluid post-rectangle-full">
                    <div class="row">
                        <div class="col-md-7 col-lg-8 mx-auto">
                            <div class="blog-post-group">
                                <!-- Picture Rectangle -->
                                <div class="post post-picture">
                                    <div class="post-media">
                                        <img class="post-image" src="<?php echo base_url(); ?>images/blog/<?php echo $blog->image; ?>" alt="Blog Image">
                                    </div><!-- .post-media END -->
                                </div>
                                <!-- Description Rectangle -->
                                <div class="post post-details">
                                    <div class="post-body">
                                        <div class="entry-header">
                                            <div style="font-size: 12px;opacity: 0.7;padding-top:20px">
                                                <span class="badge label-danger"><?php echo $blog->type ?></span>
                                            </div>
                                            <br/>
                                            <div class="entry-title" style="font-size: 25px;color:black">
                                                <b><?php echo $blog->title; ?></b>
                                            </div><!-- .entry-title END -->
                                            
                                            <div class="entry-subtitle">
                                                <?php echo $blog->subtitle; ?>
                                            </div><!-- .entry-content END -->
                                            <div class="post-meta" style="padding-top:8px;">
                                                <div class="col-md-8" style="padding:6px 0px">
                                                    <span class="post-meta-date" style="font-size: 12px;opacity: 0.7;">
                                                    By Admin &nbsp;&nbsp;&nbsp;<span class="fa fa-calendar"></span>&nbsp;&nbsp;<b><?php echo date('d F Y - H:i', strtotime($blog->created_date)); ?></b>
                                                    </span>
                                                </div>
                                                
                                                <div class="clear"></div>
                                            </div><!-- .post-meta END -->
                                            <div class="entry-content" style="font-size:12pt;padding-top:24px;">
                                                <?php echo $blog->blog_text; ?>
                                            </div>
                                            
                                        
                                        </div><!-- .entry-header END -->
                                    </div><!-- .post-body END -->

                                </div>

                            </div>

                        </div>
                    </div><!-- .row END -->

                </div><!-- .container-fluid END -->
                <?php if ($blog->type == "Events" && $blog->name == "") { ?>
                <div class="col-md-12" style="padding-right: 0px;">
                  <a href="<?php echo base_url() ?>daftar?id=<?php echo isset($blog->idblog) ? $blog->idblog : ''; ?>"><button type="button" class="col-md-12 icon btRegisterHere" style="padding:18px;background:#C40000;font-family: Montserrat;border:none;font-size: 16pt;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px"><span class="fa fa-sign-in"></span> &nbsp;Register Yourself Here...</button></a>
                </div>
                <?php } else if ($blog->type == "Events") { ?>
                <div class="col-md-12" style="text-align: right; gap: 10px;">
                    <button type="button" class="col-md-12 icon btRegisterHere" disabled style="padding:18px;font-family: Montserrat;border:none;font-size: 16pt;font-weight: 800;color:#fff;background:#777;line-height: 14.63px;border-radius: 15px"><span class="fa fa-check-circle"></span> &nbsp;<b>You have been registered on <?php echo date("d M Y H:i", strtotime($blog->dateReg)) ?></b></button>
                  
                </div>
              <?php } ?>
              <div class="clear"><br/></div>
            </section>

        </div>
        <?php include "includes/footer.php"; ?>
    </div>
</body>

</html>