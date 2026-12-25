<!-- <div id="preloader">
    <div class="preloader-wrapper">
        
            <img src="<?php echo base_url(); ?>dist/img/1485.gif" alt="">
        
    </div>
</div> -->
<!-- Flash message container -->
<?php // Get the first segment of the URL
$first_segment = $this->uri->segment(1);

// Get the second segment of the URL
$second_segment = $this->uri->segment(2); ?>
<div id="flash-message" class="alert alert-success" style="display: none;"></div>
<!-- Container for toast message -->
<div id="toastContainer"></div>
<!-- Flash message container -->
<div id="snake-message" class="alert alert-success" style="display: none;"></div>
<style>
  @media (max-width: 768px) {
    .main-header .logo .logo-mini {
      display: none;
    }

    .main-header .logo .logo-lg {
      display: contents;
    }

  }
</style>
<header class="main-header ati_header_home" style="text-align: center;">
  <div class="backbutton pull-left" style="display:inline-block">
    <?php 
    if (strpos(strtolower(current_url()), "/home") === false && strpos(strtolower(current_url()), "/notif") === false && strpos(strtolower(current_url()), "/quest") === false 
         && strpos(strtolower(current_url()), "/profile") === false) {
    ?>
    <?php if (strtolower($first_segment) == "productivity" && $second_segment == '') { ?>
      <a href="<?php echo site_url('productivity/mobile') ?>" class="back-toggle" role="button">
    <?php } else if (strtolower($first_segment) == "productivity") { ?>
      <a href="<?php echo base_url() ?>" class="back-toggle" role="button">
    <?php } else if ($second_segment == '' || strtolower($second_segment) == "redeem") { ?>
      <a href="<?php echo base_url() ?>" class="back-toggle" role="button">
      <?php } else { ?>
        <a href="<?php echo base_url($first_segment) ?>" class="back-toggle" role="button" >
        <?php } ?>
        <div style="display: flex; align-items: center;margin-top: 10px">
          <img src="<?php echo base_url() ?>dist/img/left-arrow.png" style="width: 50px;margin-bottom: 5px;" />
          <span class="sr-only">Back</span>
        </div>
      </a>
    <?php } else { ?>
      <div style="display: flex; align-items: center;">
      </div>
    <?php } ?>
  </div>
  <div id="logo-container" class="mobile" style="<?php echo (strpos(strtolower(current_url()), "/home") === false && strpos(strtolower(current_url()), "/notif") === false && strpos(strtolower(current_url()), "/quest") === false
         && strpos(strtolower(current_url()), "/profile") === false) ? 'margin-left: -80px' : ''; ?>">
    <!-- Logo -->
     <div class="ati_box_logo_header">
      <a href="#" class="ati_logo_mobile">
        <img src="<?php echo base_url() ?>dist/img/logo_small.png?t=<?php echo time() ?>"/>
      </a>
      <a href="<?php echo base_url() ?>notif" class="ati_icon_nav_bar" style="z-index:777">
        <img src="<?php echo base_url() ?>dist/img/bar.png">
      </a>
     </div>
     <div class="ati_header_point">
        <div class="row">
            <?php if ($this->session->userdata("position") != POSITION_CLIENT) { ?>
              <div class="col-xs-12 ati_row_point ati_point_hustle">
                <!-- <div class="col-xs-6"> -->
                  <h2><?php echo number_format($users->poin) ?></h2>
                  <p><span><img src="<?php echo base_url(); ?>dist/img/icon_poin.png"></span> Hustle Point</p>
                <!-- </div>
                <div class="col-xs-6"> -->
                  <!-- <h2><?php echo number_format($users->poin_master) ?></h2>
                  <p><span><img src="<?php echo base_url(); ?>dist/img/icon_diamond.png"></span> Master Point</p> -->
                <!-- </div> -->
              </div>
            <?php } else { ?>
              <div class="col-xs-12 ati_row_point ati_point_hustle">
                  <h2 style="font-size: 26px">Join us</h2>
                  <p style="font-size: 12px"><span><img src="<?php echo base_url(); ?>dist/img/icon_poin.png"></span> Gain more rewards <span><img src="<?php echo base_url(); ?>dist/img/icon_poin.png"></span></p>
              </div>
            <?php } ?>
           <!--  <?php if ($this->session->userdata("position") == POSITION_ADVISOR || $this->session->userdata("position") == POSITION_PARTNER) { ?>
              
              <?php if ($this->session->userdata("position") == POSITION_ADVISOR) { ?>
              <div class="col-xs-6 ati_point_hustle">
                <h2><?php echo number_format($users->jml_partners) ?></h2>
                <p><span><img class="ati_icon_header_small" src="<?php echo base_url(); ?>dist/img/ion_people.png"></span> Partners</p>
              </div>
              <?php } else if ($this->session->userdata("position") == POSITION_PARTNER) {  ?>
                <div class="col-xs-6 ati_point_hustle">
                  <h2><?php echo number_format($users->jml_partners) ?></h2>
                  <p><span><img class="ati_icon_header_small" src="<?php echo base_url(); ?>dist/img/ion_people.png"></span> Prospect</p>
                </div>
                <div class="col-xs-6 ati_point_hustle">
                <h2><?php echo number_format($users->jml_requests) ?></h2>
                <p><span><img class="ati_icon_header_small" src="<?php echo base_url(); ?>dist/img/icon_leaderboard.png"></span> Penukaran Hadiah</p>
              </div>
            <?php } ?>
            <div class="col-xs-6 ati_point_hustle">
                <h2><?php echo number_format($users->jml_clients) ?></h2>
                <p><span><img class="ati_icon_header_small" src="<?php echo base_url(); ?>dist/img/handshake.png"></span> Clients</p>
            </div>
           <?php } ?> -->
        </div>
     </div>
  </div>
  <div id="logo-container" class="desktop">
    <!-- Logo -->
    <a href="<?php echo base_url() ?>" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><img src="<?php echo base_url() ?>dist/img/logo_small.png" width="60px" style="margin-top: 50px" /></span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><img src="<?php echo base_url() ?>dist/img/logo_huge.png" width="203px" style="margin-top: 50px" /></span>
    </a>
  </div>
  <nav class="navbar navbar-static-top" style="background: #ecf0f5;padding-top: 38px">
    <!-- Sidebar toggle button-->
    <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
      <img src="<?php echo base_url() ?>dist/img/icon_burger.png" />
      <span class="sr-only">Toggle navigation</span>
    </a>


    <!-- Navbar Right Menu -->
    <div class="navbar-custom-menu">
      <ul class="nav navbar-nav">
        <!-- Notifications: style can be found in dropdown.less -->
        <?php
        $CI = &get_instance(); // Get CodeIgniter instance
        $CI->load->model('Notif_model'); // Load the model
        $notifnum = $CI->Notif_model->get_count_notifs($this->session->userdata("userID"), "0", "");
        ?>
        <li>
          <a href="<?php echo base_url() ?>notif">
            <img src="<?php echo base_url() ?>dist/img/icon_notif.png" style="height:40px;width:40px" class="user-image" alt="Notifications" />
            <?php if ($notifnum > 0) { ?>
              <span class="label label-warning" style="padding:6px"><?php echo $notifnum ?></span>
            <?php } ?>
          </a>
        </li>
        <li>
          <a href="<?php echo base_url() ?>home/timeline">
            <span class="fa fa-clock-o" style="font-size:40px;color:#BEBEBE"></span>
          </a>
        </li>
        <li class="dropdown user user-menu">
          <?php
            $ccHdrHomePhoto = trim((string) $this->session->userdata('photo'));
            $ccHdrHomePhotoUrl = ($ccHdrHomePhoto !== '' && file_exists(FCPATH . 'uploads/profile/' . $ccHdrHomePhoto))
              ? base_url('uploads/profile/' . $ccHdrHomePhoto)
              : base_url('dist/img/default-photo.png');
          ?>
          <a href="<?php echo base_url(); ?>home/profile" title="Profil Saya">
            <img src="<?php echo $ccHdrHomePhotoUrl; ?>" onerror="this.onerror=null;this.src='<?php echo base_url('dist/img/default-photo.png'); ?>'" style="height:40px;width:40px;border-radius:50%;object-fit:cover;" class="user-image" alt="User Image">
            <div style="clear:both"></div>
            <!-- <span class="hidden-xs"><?php echo $this->session->userdata("name") ?></span> -->
          </a>
          <!-- <ul class="dropdown-menu" > -->
          <!-- <li>
              <a href="<?php echo base_url(); ?>home/changepass"><i class="fa fa-lock"></i> Change Password</a>
            </li> -->
          <?php // if ($this->session->userdata("position") != POSITION_PESERTA) { 
          ?>
          <!-- <li>
                <a href="<?php echo base_url(); ?>home/profile"><i class="fa fa-user"></i> Profil Saya</a>
              </li> -->
          <?php // } 
          ?>
          <!-- </ul> -->
        </li>

        <li style="margin-top: 6px">
          <a href="<?php echo base_url(); ?>home/logout">
            <img src="<?php echo base_url() ?>dist/img/icon_logout.png" height="16px" class="user-image" alt="User Image">
            <div style="clear:both"></div>
          </a>
        </li>
      </ul>
    </div>

  </nav>
</header>

<input type="hidden" id="hid_position" name="hid_position" value="<?php echo $this->session->userdata('position') ?>" />