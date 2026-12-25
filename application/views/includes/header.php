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
  /*.search-bar {
    display: none;
  }*/

  .search-bar {
      display: flex;
    }

    .search-bar {
      position: relative;
      /* Allows the icon to be positioned inside the container */
      width: auto;
/*      max-width: 200px;*/
      /* Optional: Set a max width */
      margin: 20px 18px 24px 18px;
      border: 1px solid #aaa;
      border-radius: 24px;
      padding-left: 25px;
      /* Space for the icon */
    }

    .search-bar input {
      width: 100%;
      padding: 8px 12px;
      border: none;
      outline: none;
      font-size: 14px;
      border-radius: 24px;
      background-color: transparent;
      color: black; /* Ensure text color inside input is white */
      /* Make background transparent to blend */
    }

    .search-bar input::placeholder {
        color: #aaa; /* Change placeholder text color to white */
    }

    .search-bar i {
      position: absolute;
      top: 50%;
      left: 10px;
      /* Adjust this value to place the icon inside */
      transform: translateY(-50%);
      /* Vertically center the icon */
      color: #aaa;
      font-size: 18px;
      pointer-events: none;
      /* Prevents the icon from interfering with input */
    }

  @media (max-width: 768px) {
    .main-header .logo .logo-mini {
      display: none;
    }

    .main-header .logo .logo-lg {
      display: contents;
    }

    

  }
</style>
<?php 
if (strtolower($first_segment) == "news") { ?>
  <header class="main-header ati_header_news" style="text-align: center">

  <?php } else { ?>
    <header class="main-header ati_header_home" style="text-align: center">
    <?php }  ?>

    <div id="logo-container" class="mobile" style="<?php //echo (strpos(strtolower(current_url()), "/home") === false && strpos(strtolower(current_url()), "/notif") === false && strpos(strtolower(current_url()), "/quest") === false && strpos(strtolower(current_url()), "/profile") === false) ? 'margin-left: -80px' : ''; 
                                                    ?>">
      <!-- Logo -->
      <div class="backbutton"></div>
      <?php // if (strtolower($first_segment) == "news") { ?>
        <!-- <div class="search-bar white">
          <input type='text' placeholder='Search Here' />
          <i class="fa fa-search" aria-hidden="true"></i>
        </div> -->
      <?php // } ?>

      <div class="ati_box_logo_header cc-sec-mobile-bar">
        <?php
        $cc_seg1 = strtolower((string) $first_segment);
        $cc_seg2 = strtolower((string) $second_segment);
        $cc_is_root_home = ($cc_seg1 === '' || ($cc_seg1 === 'home' && $cc_seg2 === ''));
        $cc_is_bottom_nav_root = (
          $cc_is_root_home
          || ($cc_seg1 === 'home' && in_array($cc_seg2, array('timeline', 'profile'), true))
          || ($cc_seg1 === 'quest' && $cc_seg2 === 'milestone')
        );
        $cc_show_back = !$cc_is_bottom_nav_root;

        $cc_back_href = base_url('home');
        if ($cc_seg1 === 'quest' && $cc_seg2 === 'detail') {
          $cc_back_href = base_url('quest/milestone');
        } elseif ($cc_seg1 === 'home' && $cc_seg2 === 'changepass') {
          $cc_back_href = base_url('home/profile');
        } elseif ($cc_seg1 === 'news' && $cc_seg2 !== '') {
          $cc_back_href = base_url('news');
        } elseif ($cc_seg1 === 'productivity' && $cc_seg2 === '' && isset($_GET['tab']) && $_GET['tab'] === 'leaderboard') {
          $cc_back_href = site_url('productivity/mobile');
        } elseif ($cc_seg1 === 'prize' || $cc_seg1 === 'generate' || $cc_seg1 === 'home' || $cc_seg1 === 'notif' || $cc_seg1 === 'productivity') {
          $cc_back_href = base_url('home');
        } elseif ($cc_seg2 !== '') {
          $cc_back_href = base_url($first_segment);
        }

        $cc_sec_titles = array(
          'quest'        => ($cc_seg2 === 'detail' ? 'Detail Milestone' : 'Milestone'),
          'notif'        => 'Notifikasi',
          'referral'     => 'Jumlah Referral',
          'poin'         => 'Jumlah Poin',
          'prize'        => 'Redeem Poin',
          'absence'      => 'Absensi',
          'client'       => 'Client Dashboard',
          'partner'      => 'Partnership Dashboard',
          'partnership'  => 'Partnership Program',
          'assessment'   => 'Work Life Assessment',
          'coma'         => 'COMA',
          'onfire'       => 'ON FIRE',
          'daftar'       => 'Pendaftaran Peserta',
          'news'         => ($cc_seg2 !== '' ? 'Detail Berita' : 'News & Events'),
          'klaim'        => 'Klaim Support',
          'generate'     => 'Generate Link',
          'productivity' => 'Productivity Support',
          'progress'     => 'Submit Progress',
        );
        if ($cc_seg1 === 'home' && $cc_seg2 === 'timeline') {
          $cc_sec_title = 'Training & Activity';
        } elseif ($cc_seg1 === 'home' && $cc_seg2 === 'changepass') {
          $cc_sec_title = 'Ubah Password';
        } elseif (isset($cc_sec_titles[$cc_seg1])) {
          $cc_sec_title = $cc_sec_titles[$cc_seg1];
        } else {
          $cc_sec_title = 'Connect';
        }
        ?>
        <div class="cc-sec-bar-left">
          <?php if ($cc_show_back): ?>
            <a href="<?php echo $cc_back_href; ?>" class="cc-sec-back-btn ati_logo_mobile" aria-label="Kembali">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
              </svg>
            </a>
            <span class="cc-sec-page-title"><?php echo htmlspecialchars($cc_sec_title, ENT_QUOTES, 'UTF-8'); ?></span>
          <?php elseif (!$cc_is_root_home): ?>
            <span class="cc-sec-page-title"><?php echo htmlspecialchars($cc_sec_title, ENT_QUOTES, 'UTF-8'); ?></span>
          <?php else: ?>
            <a href="<?php echo base_url('home'); ?>" class="cc-sec-brand-link">
              <img src="<?php echo base_url('dist/img/logo_white.png'); ?>" alt="Connect" class="cc-sec-brand-logo" />
              <span class="cc-sec-brand-word">CONNECT</span>
            </a>
          <?php endif; ?>
        </div>
        <div class="cc-sec-bar-right">
          <?php
            $CI = &get_instance();
            $CI->load->model('Notif_model');
            $notifnum = (int)$CI->Notif_model->get_count_notifs($this->session->userdata("userID"), "0", "");
            $notifBadgeText = $notifnum > 99 ? '99+' : (string)$notifnum;
          ?>
          <a href="<?php echo base_url('notif'); ?>" class="cc-sec-icon-btn ati_icon_nav_bar" aria-label="Notifikasi">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
              <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            <?php if ($notifnum > 0): ?>
              <span class="cc-sec-notif-badge"><?php echo $notifBadgeText; ?></span>
            <?php endif; ?>
          </a>
          <a href="<?php echo base_url('home/profile'); ?>" class="cc-sec-icon-btn" aria-label="Profil Saya">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="12" cy="8" r="4"/>
              <path d="M5 20c0-3.8 3.1-6 7-6s7 2.2 7 6"/>
            </svg>
          </a>
        </div>
      </div>
      <div class="ati_header_point">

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
              $ccHdrPhoto = trim((string) $this->session->userdata('photo'));
              $ccHdrPhotoUrl = ($ccHdrPhoto !== '' && file_exists(FCPATH . 'uploads/profile/' . $ccHdrPhoto))
                ? base_url('uploads/profile/' . $ccHdrPhoto)
                : base_url('dist/img/default-photo.png');
            ?>
            <a href="<?php echo base_url(); ?>home/profile" title="Profil Saya">
              <img src="<?php echo $ccHdrPhotoUrl; ?>" onerror="this.onerror=null;this.src='<?php echo base_url('dist/img/default-photo.png'); ?>'" style="height:40px;width:40px;border-radius:50%;object-fit:cover;" class="user-image" alt="User Image">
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