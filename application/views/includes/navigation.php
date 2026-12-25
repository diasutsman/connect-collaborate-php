
<?php
$cc_nav_seg1 = strtolower((string) $this->uri->segment(1));
$cc_nav_seg2 = strtolower((string) $this->uri->segment(2));
$cc_nav_tab  = strtolower((string) $this->input->get('tab'));
$cc_nav_pos  = $this->session->userdata("position");
$cc_is_home_active        = ($cc_nav_seg1 === '' || ($cc_nav_seg1 === 'home' && $cc_nav_seg2 !== 'profile' && $cc_nav_seg2 !== 'timeline' && $cc_nav_seg2 !== 'changepass'));
$cc_is_gh_root_active     = ($cc_nav_seg1 === 'growthhub' && $cc_nav_seg2 === '');
$cc_is_gh_stats_active    = ($cc_nav_seg1 === 'growthhub' && $cc_nav_seg2 === 'stats');
$cc_is_gh_job_active      = ($cc_nav_seg1 === 'growthhub' && ($cc_nav_seg2 === 'job' || $cc_nav_seg2 === 'evolution'));
$cc_is_gh_quest_active    = ($cc_nav_seg1 === 'quest' && $cc_nav_seg2 !== 'milestone' && $cc_nav_seg2 !== 'detail');
$cc_is_gh_townhall_active = (($cc_nav_seg1 === 'growthhub' && $cc_nav_seg2 === 'townhall') || $cc_nav_seg1 === 'leaderboard');
$cc_is_gh_any_active      = ($cc_is_gh_root_active || $cc_is_gh_stats_active || $cc_is_gh_job_active || $cc_is_gh_quest_active || $cc_is_gh_townhall_active);
$cc_is_ms_active          = ($cc_nav_seg1 === 'quest' && ($cc_nav_seg2 === 'milestone' || $cc_nav_seg2 === 'detail'));
$cc_is_p100_active        = ($cc_nav_seg1 === 'productivity' && $cc_nav_tab === 'p10000');
$cc_is_bingo_active       = ($cc_nav_seg1 === 'productivity' && $cc_nav_tab === 'bingo');
$cc_is_profile_active     = ($cc_nav_seg1 === 'home' && $cc_nav_seg2 === 'profile');
$cc_is_timeline_active    = ($cc_nav_seg1 === 'home' && $cc_nav_seg2 === 'timeline');
$cc_is_changepass_active  = ($cc_nav_seg1 === 'home' && $cc_nav_seg2 === 'changepass');
$cc_is_onfire_active      = ($cc_nav_seg1 === 'onfire');
$cc_is_coma_active        = ($cc_nav_seg1 === 'coma');
?>
<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section class="sidebar" id="sidebar">
    <!-- search form -->

    <!-- /.search form -->
    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu">
      <!-- <li class="header">MAIN NAVIGATION</li> -->

      <li class="treeview <?php echo $cc_is_home_active ? 'active' : ''; ?>">
        <a id="mn-dashboard" href="<?php echo base_url(); ?>home" title="Overview">
          <div class="div-icon">
            <img width="32px" src="<?php echo base_url() ?>dist/img/icon_home.png" />
          </div>
          <div class="div-text">
            <span>Overview</span>
          </div>
          <span class="pull-right-container">
          </span>
        </a>
      </li>

      <li class="treeview cc-sb-gh-group <?php echo $cc_is_gh_any_active ? 'is-open' : ''; ?> <?php echo $cc_is_gh_root_active ? 'active' : ''; ?> <?php echo ($cc_is_gh_any_active && !$cc_is_gh_root_active) ? 'has-active-child' : ''; ?>" id="ccSbGhGroup" data-gh-route="<?php echo $cc_is_gh_any_active ? '1' : '0'; ?>">
        <div class="cc-sb-gh-row">
          <a id="mn-growthhub" href="<?php echo base_url(); ?>growthhub" title="GrowthHub">
            <div class="div-icon cc-sb-svg-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <rect x="3" y="13" width="4.5" height="8" rx="1.2"/>
                <rect x="9.75" y="8" width="4.5" height="13" rx="1.2"/>
                <rect x="16.5" y="3" width="4.5" height="18" rx="1.2"/>
              </svg>
            </div>
            <div class="div-text">
              <span>GrowthHub</span>
            </div>
          </a>
          <button type="button" id="btnToggleGhNav" class="cc-gh-toggle-btn" aria-label="Buka atau tutup submenu GrowthHub" aria-expanded="<?php echo $cc_is_gh_any_active ? 'true' : 'false'; ?>" aria-controls="ccGhSubmenu">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
        </div>

        <ul class="cc-gh-submenu" id="ccGhSubmenu">
          <li class="cc-sb-sub-item <?php echo $cc_is_gh_stats_active ? 'active' : ''; ?>">
            <a id="mn-gh-stats" href="<?php echo base_url('growthhub/stats'); ?>" title="GrowthHub Stats">
              <div class="div-icon cc-sb-svg-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="8" stroke-dasharray="3 2"/><polygon points="10,8.5 16,12 10,15.5" fill="currentColor" stroke="none"/></svg>
              </div>
              <div class="div-text"><span>GrowthHub Stats</span></div>
            </a>
          </li>

          <li class="cc-sb-sub-item <?php echo $cc_is_gh_job_active ? 'active' : ''; ?>">
            <a id="mn-gh-job" href="<?php echo base_url('growthhub/job'); ?>" title="Job Class">
              <div class="div-icon cc-sb-svg-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="6" y="4" width="12" height="17" rx="2"/><path d="M9.5 2h5v3h-5z"/></svg>
              </div>
              <div class="div-text"><span>Job Class</span></div>
            </a>
          </li>

          <li class="cc-sb-sub-item <?php echo $cc_is_gh_quest_active ? 'active' : ''; ?>">
            <a id="mn-gh-quest" href="<?php echo base_url('quest'); ?>" title="World Boss &amp; Quest">
              <div class="div-icon cc-sb-svg-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 3v18h2.2v-7h10.5l-2-4 2-4H7.2V3H5z"/></svg>
              </div>
              <div class="div-text"><span>World Boss &amp; Quest</span></div>
            </a>
          </li>

          <li class="cc-sb-sub-item <?php echo $cc_is_gh_townhall_active ? 'active' : ''; ?>">
            <a id="mn-gh-townhall" href="<?php echo base_url('growthhub/townhall'); ?>" title="Town Hall">
              <div class="div-icon cc-sb-svg-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 4a2 2 0 0 0-2 2v1H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3V6a2 2 0 0 0-2-2H9zm0 3V6h6v1H9z"/></svg>
              </div>
              <div class="div-text"><span>Town Hall</span></div>
            </a>
          </li>
        </ul>
      </li>

      <li class="treeview <?php echo $cc_is_coma_active ? 'active' : ''; ?>">
        <a id="mn-coma" href="<?php echo base_url('coma'); ?>" title="COMA - Connect Monthly Award">
          <div class="div-icon cc-sb-svg-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M12 2.4l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.2 6.2 20.3l1.1-6.5-4.7-4.6 6.5-.9L12 2.4z"/>
            </svg>
          </div>
          <div class="div-text"><span>COMA</span></div>
        </a>
      </li>

      <li class="treeview <?php echo $cc_is_onfire_active ? 'active' : ''; ?>">
        <a id="mn-onfire" href="<?php echo base_url('onfire'); ?>" title="ON FIRE">
          <div class="div-icon cc-sb-svg-icon">
            <svg width="18" height="18" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
              <path d="M8 16c3.314 0 6-2 6-5.5 0-1.5-.5-4-2.5-6 .25 1.5-1.25 2-1.25 2C11 4 9 .5 6 0c.357 2 .5 4-2 6-1.25 1-2 2.729-2 4.5C2 14 4.686 16 8 16m0-1c-1.657 0-3-1-3-2.75 0-.75.25-2 1.25-3C6.125 10 7 10.5 7 10.5c-.375-1.25.5-3.25 2-3.5-.179 1-.25 2 1 3 .625.5 1 1.364 1 2.25C11 14 9.657 15 8 15"/>
            </svg>
          </div>
          <div class="div-text"><span>ON FIRE</span></div>
        </a>
      </li>

      <li class="treeview">
        <a id="mn-scan-qr" href="<?php echo base_url('home?open_scan=1'); ?>" title="Scan QR" onclick="if(typeof scanQR==='function'){event.preventDefault();scanQR();}">
          <div class="div-icon cc-sb-svg-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
              <path d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3"/>
              <rect x="8" y="8" width="3" height="3" fill="currentColor" stroke="none"/>
              <rect x="13" y="8" width="3" height="3" fill="currentColor" stroke="none"/>
              <rect x="8" y="13" width="3" height="3" fill="currentColor" stroke="none"/>
              <rect x="13" y="13" width="3" height="3" fill="currentColor" stroke="none"/>
            </svg>
          </div>
          <div class="div-text"><span>Scan QR</span></div>
        </a>
      </li>

      

      <?php if ($this->session->userdata("position") == POSITION_PARTNER) :  ?>
        <li class="treeview">
          <a id="mn-referral" href="<?php echo base_url(); ?>referral">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_list.png" />
            </div>
            <div class="div-text">
              <span>Jumlah referral</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-poin" href="<?php echo base_url(); ?>poin">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_productivity.png" />
            </div>
            <div class="div-text">
              <span>Jumlah poin</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-hadiah" href="<?php echo base_url(); ?>prize">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon-game-white.png" />
            </div>
            <div class="div-text">
              <span>Daftar penukaran<br />hadiah</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-finansial" href="<?php echo base_url(); ?>checkfin">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_list.png" />
            </div>
            <div class="div-text">
              <span>Cek Finansial</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-assessment" href="<?php echo base_url(); ?>assessment">
            <div class="div-icon">
              <span class="fa fa-edit" style="font-size: 30px; margin:2px; color:white"></span>
            </div>
            <div class="div-text">
              <span>Work Life<br/>Assessment</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-review" href="<?php echo base_url(); ?>polis">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_review.png" />
            </div>
            <div class="div-text">
              <span>Review Polis</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-klaim" href="<?php echo base_url(); ?>klaim">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_klaim.png" />
            </div>
            <div class="div-text">
              <span>Klaim Support</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <!-- <li class="treeview">
          <a id="mn-productivity" href="<?php echo base_url(); ?>productivity">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_productivity.png" />
            </div>
            <div class="div-text">
              <span>Productivity Support</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li> -->

        <li class="treeview <?php echo $cc_is_ms_active ? 'active' : ''; ?>">
          <a id="mn-quest" href="<?php echo base_url(); ?>quest/milestone">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_quest.png" />
            </div>
            <div class="div-text">
              <span>Milestone</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview <?php echo $cc_is_p100_active ? 'active' : ''; ?>">
          <a id="mn-p100-partner" href="<?php echo base_url(); ?>productivity?tab=p10000&hide=1">
            <div class="div-icon cc-sb-svg-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 18.2c0-2.6 2.5-4.4 5.5-4.4s5.5 1.8 5.5 4.4V20h-11v-1.8z"/><circle cx="16.5" cy="9.2" r="2.5"/><path d="M15.4 13.9c2.4.4 4.6 1.8 4.6 4.3V20h-4v-1.8c0-1.7-.7-3.2-1.8-4.2.4-.1.8-.1 1.2-.1z"/></svg>
            </div>
            <div class="div-text"><span>Connections / Project 100</span></div>
          </a>
        </li>
        <li class="treeview <?php echo $cc_is_bingo_active ? 'active' : ''; ?>">
          <a id="mn-bingo-partner" href="<?php echo base_url(); ?>productivity?tab=bingo&hide=1">
            <div class="div-icon cc-sb-svg-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.4l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.2 6.2 20.3l1.1-6.5-4.7-4.6 6.5-.9L12 2.4z"/></svg>
            </div>
            <div class="div-text"><span>Bingo</span></div>
          </a>
        </li>
         <li class="treeview">
          <a id="mn-news" href="<?php echo base_url(); ?>news">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/news_icon.png" />
            </div>
            <div class="div-text">
              <span>News</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-productivity" href="<?php echo base_url(); ?>productivity">
            <div class="div-icon"> 
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_productivity.png" />
            </div>
            <div class="div-text"> 
              <span>Productivity Support</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-generate" href="<?php echo base_url(); ?>generate">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_generate.png" />
            </div>
            <div class="div-text">
              <span>Generate referral<br />code</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>

      <?php endif; ?>

      <?php if ($this->session->userdata("position") == POSITION_CLIENT) :  ?>
        <li class="treeview">
          <a id="mn-finansial" href="<?php echo base_url(); ?>checkfin">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_list.png" />
            </div>
            <div class="div-text">
              <span>Cek Finansial</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-assessment" href="<?php echo base_url(); ?>assessment">
            <div class="div-icon">
              <span class="fa fa-edit" style="font-size: 30px; margin:2px; color:white"></span>
            </div>
            <div class="div-text">
              <span>Work Life<br/>Assessment</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-review" href="<?php echo base_url(); ?>polis">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_review.png" />
            </div>
            <div class="div-text">
              <span>Review Polis</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-klaim" href="<?php echo base_url(); ?>klaim">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_klaim.png" />
            </div>
            <div class="div-text">
              <span>Klaim Support</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview <?php echo $cc_nav_seg1 === 'partnership' ? 'active' : ''; ?>">
          <a id="mn-partnership" href="<?php echo base_url(); ?>partnership">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_partnership.png" />
            </div>
            <div class="div-text">
              <span>Partnership Program</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview <?php echo $cc_is_ms_active ? 'active' : ''; ?>">
          <a id="mn-quest-client" href="<?php echo base_url(); ?>quest/milestone">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_quest.png" />
            </div>
            <div class="div-text"><span>Milestone</span></div>
          </a>
        </li>
        <li class="treeview <?php echo $cc_nav_seg1 === 'news' ? 'active' : ''; ?>">
          <a id="mn-news-client" href="<?php echo base_url(); ?>news">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/news_icon.png" />
            </div>
            <div class="div-text"><span>Join The Hype</span></div>
          </a>
        </li>
      <?php endif; ?>

      <?php if ($this->session->userdata("position") == POSITION_ADVISOR) :  ?>
        <li class="treeview <?php echo $cc_nav_seg1 === 'tryme' ? 'active' : ''; ?>">
          <a id="mn-tryme" href="<?php echo base_url(); ?>tryme">
            <div class="div-icon cc-sb-svg-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M13 2L4.5 13.5H11L10 22l9.5-11.5H13L13 2z"/>
              </svg>
            </div>
            <div class="div-text">
              <span>TRY ME</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview <?php echo $cc_is_p100_active ? 'active' : ''; ?>">
          <a id="mn-project100" href="<?php echo base_url(); ?>productivity?tab=p10000&hide=1">
            <div class="div-icon cc-sb-svg-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <circle cx="9" cy="8" r="3.2"/>
                <path d="M3.5 18.2c0-2.6 2.5-4.4 5.5-4.4s5.5 1.8 5.5 4.4V20h-11v-1.8z"/>
                <circle cx="16.5" cy="9.2" r="2.5"/>
                <path d="M15.4 13.9c2.4.4 4.6 1.8 4.6 4.3V20h-4v-1.8c0-1.7-.7-3.2-1.8-4.2.4-.1.8-.1 1.2-.1z"/>
              </svg>
            </div>
            <div class="div-text">
              <span>Project 100</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview <?php echo $cc_nav_seg1 === 'checkfin' ? 'active' : ''; ?>">
          <a id="mn-finansial-adv" href="<?php echo base_url(); ?>checkfin">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_list.png" />
            </div>
            <div class="div-text">
              <span>Financial Check</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview <?php echo $cc_nav_seg1 === 'polis' ? 'active' : ''; ?>">
          <a id="mn-review-adv" href="<?php echo base_url(); ?>polis">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_review.png" />
            </div>
            <div class="div-text">
              <span>Policy Review</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview <?php echo $cc_nav_seg1 === 'referral' ? 'active' : ''; ?>">
          <a id="mn-referral" href="<?php echo base_url(); ?>referral">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_list.png" />
            </div>
            <div class="div-text">
              <span>Jumlah referral</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-poin" href="<?php echo base_url(); ?>poin">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_productivity.png" />
            </div>
            <div class="div-text">
              <span>Jumlah poin</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-redeem" href="<?php echo base_url(); ?>prize/redeem">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon-game-white.png" />
            </div>
            <div class="div-text">
              <span>Redeem poin</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-absence" href="<?php echo base_url(); ?>Absence">
            <div class="div-icon">
              <span class="fa fa-map" style="font-size: 30px; margin:2px; color:white"></span>
            </div>
            <div class="div-text" style="margin-top: -8px">
              <span>Absensi</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-client" href="<?php echo base_url(); ?>Client">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/ion_people.png" />
            </div>
            <div class="div-text">
              <span>Client Dashboard</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-partdash" href="<?php echo base_url(); ?>Partner">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/ri_shake-hands-fill.png" />
            </div>
            <div class="div-text">
              <span>Partnership<br />Dashboard</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-assessment" href="<?php echo base_url(); ?>assessment">
            <div class="div-icon">
              <span class="fa fa-edit" style="font-size: 30px; margin:2px; color:white"></span>
            </div>
            <div class="div-text">
              <span>Work Life<br/>Assessment</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-productivity" href="<?php echo base_url(); ?>productivity">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_productivity.png" />
            </div>
            <div class="div-text">
              <span>Productivity Support</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview <?php echo $cc_is_ms_active ? 'active' : ''; ?>">
          <a id="mn-quest" href="<?php echo base_url(); ?>quest/milestone">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_quest.png" />
            </div>
            <div class="div-text">
              <span>Milestone</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-news" href="<?php echo base_url(); ?>news">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/news_icon.png" />
            </div>
            <div class="div-text">
              <span>News</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        <li class="treeview">
          <a id="mn-generate2" href="<?php echo base_url(); ?>generate/link">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_generate.png" />
            </div>
            <div class="div-text">
              <span>Generate link<br />financial checkup</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
      <?php endif; ?>

      <li class="treeview <?php echo $cc_is_profile_active ? 'active' : ''; ?>">
        <a id="mn-profile" href="<?php echo base_url('home/profile'); ?>">
          <div class="div-icon cc-sb-svg-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.5 20c0-3.6 3.4-5.8 7.5-5.8s7.5 2.2 7.5 5.8v1h-15v-1z"/></svg>
          </div>
          <div class="div-text"><span>Profil Saya</span></div>
        </a>
      </li>

      <li class="treeview <?php echo $cc_is_timeline_active ? 'active' : ''; ?>">
        <a id="mn-timeline" href="<?php echo base_url('home/timeline'); ?>">
          <div class="div-icon cc-sb-svg-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg>
          </div>
          <div class="div-text"><span>Training / Timeline</span></div>
        </a>
      </li>

      <li class="treeview <?php echo $cc_is_changepass_active ? 'active' : ''; ?>">
        <a id="mn-changepass" href="<?php echo base_url('home/changepass'); ?>">
          <div class="div-icon cc-sb-svg-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
          </div>
          <div class="div-text"><span>Ubah Password</span></div>
        </a>
      </li>
      
        <!-- <li class="treeview">
          <a id="mn-daftar" href="<?php echo base_url(); ?>daftar">
            <div class="div-icon">
              <img width="32px" src="<?php echo base_url() ?>dist/img/icon_generate.png" />
            </div>
            <div class="div-text">
              <span>Pendaftaran</span>
            </div>
            <span class="pull-right-container">
            </span>
          </a>
        </li> -->
    </ul>
    </ul>
    
    
  </section>
  <!-- /.sidebar -->
</aside>

<script>
  function checkScreenSize() {
    var firstSegment = '<?php echo $this->uri->segment(1); ?>';
    var iconGrid = document.querySelector('.icon-grid');
    var sidebar = document.querySelector('.sidebar-toggle');
    var navbar = document.querySelector('.navbar-custom-menu');
    var mainfoot = document.querySelector('.main-footer');
    var logoContainer = document.getElementById('logo-container');
    


    if (firstSegment != 'home') {
      var backtogle = document.querySelector('.backbutton');
      if (window.innerWidth > 767) {
        if (backtogle) backtogle.classList.add('hidden');
        if (logoContainer) logoContainer.style.display = '';
      } else {
        if (backtogle) backtogle.classList.remove('hidden');
        if (logoContainer) logoContainer.style.display = 'inline-block';
      }
    } else {
      var backtogle = document.querySelector('.backbutton');
      if (backtogle) backtogle.classList.add('hidden');
      if (logoContainer) logoContainer.style.display = '';
    }

    if (iconGrid) {
      if (window.innerWidth > 767) {
        iconGrid.classList.add('hidden');
      } else {
        iconGrid.classList.remove('hidden');
      }
    }

    if (mainfoot != null) {
      if (window.innerWidth >= 767) {
        mainfoot.classList.add('hidden');
      } else {
        mainfoot.classList.remove('hidden');
      }
    }

    if (sidebar) {
      if (window.innerWidth <= 767) {
        sidebar.classList.add('hidden');
      } else {
        sidebar.classList.remove('hidden');
      }
    }

    if (navbar) {
      if (window.innerWidth <= 767) {
        navbar.classList.add('hidden');
      } else {
        navbar.classList.remove('hidden');
      }
    }

    if (typeof $ !== 'undefined') {
      var isFigmaDesktopWrap = document.querySelector('.cc-figma-desktop-wrapper') !== null;
      var navbarHeight = $(".main-sidebar").height() || 0;
      var wrapperHeight = $(".content-wrapper").height() || 0;
      var bodyWidth = $("body").width() || window.innerWidth;
      if (bodyWidth > 768) {
        if (navbarHeight + 20 > wrapperHeight) {
          $(".content-wrapper").css("min-height", navbarHeight + 40);
        } else {
          $(".content-wrapper").css("min-height", "");
        }
      } else if (!isFigmaDesktopWrap) {
        $(".content-wrapper").css("min-height", navbarHeight + 40);
      } else {
        $(".content-wrapper").css("min-height", "");
      }
    }
    // alert(navbarHeight + " " + bodyWidth + " " + wrapperHeight);
  }

  window.onload = checkScreenSize;
  window.onresize = checkScreenSize;

  (function initGrowthHubSidebarAccordion() {
    var grp = document.getElementById('ccSbGhGroup');
    var btn = document.getElementById('btnToggleGhNav');
    if (!grp || !btn || btn.dataset.ccBound === '1') return;
    btn.dataset.ccBound = '1';

    var isGhRoute = grp.getAttribute('data-gh-route') === '1';
    try {
      var saved = window.sessionStorage.getItem('cc_sb_gh_open');
      if (saved === '1') {
        grp.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
      } else if (saved === '0' && !isGhRoute) {
        grp.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
      }
    } catch (e) {}

    btn.addEventListener('click', function (ev) {
      ev.preventDefault();
      ev.stopPropagation();
      var open = grp.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      try {
        window.sessionStorage.setItem('cc_sb_gh_open', open ? '1' : '0');
      } catch (e) {}
    });
  })();
</script>