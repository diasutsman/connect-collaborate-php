<?php
$questList     = isset($quest) && is_array($quest) ? $quest : array();
$questDetList  = isset($questdet) && is_array($questdet) ? $questdet : array();
$quest2List    = isset($quest2) && is_array($quest2) ? $quest2 : array();
$questDet2List = isset($questdet2) && is_array($questdet2) ? $questdet2 : array();
$unreadNotifs  = isset($unread_notifs) ? (int) $unread_notifs : 0;

$b = isset($boss_data) && is_array($boss_data) ? $boss_data : array(
    'season'           => 'SEASON ' . date('n'),
    'boss_name'        => 'THE FOG',
    'community_damage' => 0,
    'community_target' => 25000,
    'community_pct'    => 0,
    'top_contributors' => array(),
    'user_damage'      => 0,
    'user_rank'        => null,
    'habits'           => array('core' => array(), 'custom' => array()),
    'weekly_stats'     => array('say_hi' => 0, 'conversation' => 0, 'learning' => 0, 'prospecting' => 0, 'reflection' => 0),
    'all_time_counts'  => array('outreach' => 0, 'conversation' => 0, 'learning' => 0, 'business_builder' => 0, 'reflection' => 0),
    'active_tab'       => 'worldboss',
    'active_subtab'    => 'daily',
);

$activeTab = ($b['active_tab'] ?? 'worldboss') === 'quest' ? 'quest' : 'worldboss';
$activeSub = in_array($b['active_subtab'] ?? 'daily', array('daily', 'weekly', 'lifetime'), true) ? $b['active_subtab'] : 'daily';
$laurels   = array('rank_laurel_1.png', 'rank_laurel_2.png', 'rank_laurel_3.png');

$coreHabits = (isset($b['habits']['core']) && is_array($b['habits']['core'])) ? $b['habits']['core'] : array();
$dailyDone  = 0;
foreach ($coreHabits as $ch) {
    if (!empty($ch['completed_today'])) {
        $dailyDone++;
    }
}
$dailyTotal = count($coreHabits);

$weeklyTasks = (isset($b['weekly_quests']) && is_array($b['weekly_quests'])) ? $b['weekly_quests'] : array();
$weeklyDone = 0;
foreach ($weeklyTasks as $wt) {
    if ((int) ($wt['cur'] ?? 0) >= max(1, (int) ($wt['target'] ?? 1))) {
        $weeklyDone++;
    }
}
$weeklyTotal = count($weeklyTasks);

$lifetimeItems = (isset($b['lifetime_quests']) && is_array($b['lifetime_quests'])) ? $b['lifetime_quests'] : array();

if (!function_exists('cc_q_icon_svg')) {
    function cc_q_icon_svg($type, $size = 36)
    {
        $s = (int) $size;
        if ($type === 'people') {
            return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 28 24" fill="#D50200" aria-hidden="true">'
                . '<circle cx="14" cy="7" r="3.1"/><path d="M8.8 18.6c0-2.8 2.3-4.6 5.2-4.6s5.2 1.8 5.2 4.6v1.4H8.8v-1.4z"/>'
                . '<circle cx="6.2" cy="8.8" r="2.3"/><path d="M2 18.5c0-2.1 1.6-3.5 4.2-3.5.7 0 1.4.1 2 .3-.8 1-1.2 2.2-1.2 3.7v.8H2v-1.3z"/>'
                . '<circle cx="21.8" cy="8.8" r="2.3"/><path d="M19.8 15.3c.6-.2 1.3-.3 2-.3 2.6 0 4.2 1.4 4.2 3.5v1.3h-5v-.8c0-1.5-.4-2.7-1.2-3.7z"/>'
                . '</svg>';
        }
        if ($type === 'book') {
            return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="2" stroke-linejoin="round" aria-hidden="true">'
                . '<path d="M2 5.5h7a3 3 0 0 1 3 3V20a2.2 2.2 0 0 0-2.2-2.2H2V5.5zm20 0h-7a3 3 0 0 0-3 3V20a2.2 2.2 0 0 1 2.2-2.2H22V5.5z"/>'
                . '</svg>';
        }
        if ($type === 'chat') {
            return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                . '<path d="M14.5 9.2c0-2.9-2.8-5.2-6.2-5.2S2 6.3 2 9.2c0 1.3.6 2.5 1.5 3.4L2.5 16l3.3-1.1c.8.3 1.6.4 2.5.4"/>'
                . '<path d="M15.8 9.8c3.4 0 6.2 2.2 6.2 5s-2.8 5-6.2 5c-.9 0-1.7-.1-2.5-.4L10 20.5l1-3.1c-.9-.9-1.4-2-1.4-3.2 0-2.5 2.7-4.4 6.2-4.4z"/>'
                . '</svg>';
        }
        if ($type === 'flag') {
            return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="#D50200" aria-hidden="true">'
                . '<path d="M5 3v18h2.2v-7.2h10.8c.7 0 1.1-.7.8-1.3l-1.9-3.6 1.9-3.6c.3-.6-.1-1.3-.8-1.3H7.2V3H5z"/>'
                . '</svg>';
        }
        if ($type === 'briefcase') {
            return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="#D50200" aria-hidden="true">'
                . '<path d="M9 4a2 2 0 0 0-2 2v1H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3V6a2 2 0 0 0-2-2H9zm0 3V6h6v1H9zm1 5h4v2h-4v-2z"/>'
                . '</svg>';
        }
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="#D50200" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . '<circle cx="12" cy="3.5" r="1.2" fill="#D50200" stroke="none"/>'
            . '<path d="M12 4.7V7"/>'
            . '<rect x="5" y="7" width="14" height="12" rx="3.2"/>'
            . '<path d="M3 11.5v3M21 11.5v3"/>'
            . '<circle cx="9.2" cy="11.5" r="1" fill="#D50200" stroke="none"/>'
            . '<circle cx="14.8" cy="11.5" r="1" fill="#D50200" stroke="none"/>'
            . '<path d="M8.5 15.2h2l1-1.4 1.2 2.2 1-0.8h1.8"/>'
            . '</svg>';
    }
}

if (!function_exists('cc_life_icon_svg')) {
    function cc_life_icon_svg($type)
    {
        if ($type === 'chat') {
            return '<svg width="24" height="24" viewBox="0 0 24 24" fill="#BD0306" style="flex-shrink:0" aria-hidden="true">'
                . '<path d="M12 3C6.8 3 2.5 6.6 2.5 11.1c0 2.1.9 4 2.5 5.4L3.6 20.6l4.4-1.6c1.2.4 2.6.6 4 .6 5.2 0 9.5-3.6 9.5-8.1S17.2 3 12 3zm-3.6 9.2a1.2 1.2 0 1 1 0-2.4 1.2 1.2 0 0 1 0 2.4zm3.6 0a1.2 1.2 0 1 1 0-2.4 1.2 1.2 0 0 1 0 2.4zm3.6 0a1.2 1.2 0 1 1 0-2.4 1.2 1.2 0 0 1 0 2.4z"/>'
                . '</svg>';
        }
        if ($type === 'book') {
            return '<svg width="24" height="24" viewBox="0 0 24 24" fill="#BD0306" style="flex-shrink:0" aria-hidden="true">'
                . '<path d="M2 5.5h7.2a3.3 3.3 0 0 1 2.8 1.6 3.3 3.3 0 0 1 2.8-1.6H22v13.2h-7.2c-1 0-2 .4-2.8 1.2-.8-.8-1.8-1.2-2.8-1.2H2V5.5zm9.2 3.2c0-.9-.8-1.6-1.8-1.6H3.8v9.8h5.6c.7 0 1.3.2 1.8.6V8.7zm1.6 0v8.8c.5-.4 1.1-.6 1.8-.6h5.6V7.1h-5.6c-1 0-1.8.7-1.8 1.6z"/>'
                . '</svg>';
        }
        if ($type === 'briefcase') {
            return '<svg width="24" height="24" viewBox="0 0 24 24" fill="#BD0306" style="flex-shrink:0" aria-hidden="true">'
                . '<path d="M9 4a2 2 0 0 0-2 2v1H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3V6a2 2 0 0 0-2-2H9zm0 3V6h6v1H9zm1 5h4v2h-4v-2z"/>'
                . '</svg>';
        }
        // Complete 2-person silhouette
        return '<svg width="24" height="24" viewBox="0 0 28 24" fill="#BD0306" style="flex-shrink:0" aria-hidden="true">'
            . '<circle cx="9.5" cy="7.5" r="3.5"/><path d="M2.5 19.2c0-3.1 3-5 7-5s7 1.9 7 5v1.3h-14v-1.3z"/>'
            . '<circle cx="19.2" cy="8.5" r="2.8"/><path d="M17.2 13.8c.9-.2 1.7-.3 2.5-.3 3.3 0 5.8 1.6 5.8 4.4v1.6h-7v-1c0-1.9-.5-3.4-1.3-4.7z"/>'
            . '</svg>';
    }
}

$oliveLeftSvg = '<svg width="28" height="48" viewBox="0 0 28 48" fill="#FFEBBA" stroke="#EBC66C" stroke-width="0.9" style="flex-shrink:0" aria-hidden="true">'
    . '<path d="M20 43C9 36 6 20 15 6" fill="none" stroke="#EBC66C" stroke-width="1.6" stroke-linecap="round"/>'
    . '<ellipse cx="9" cy="11" rx="3.2" ry="6" transform="rotate(-24 9 11)"/>'
    . '<ellipse cx="18" cy="12" rx="2.8" ry="5.2" transform="rotate(28 18 12)"/>'
    . '<ellipse cx="6.5" cy="21" rx="3.2" ry="6" transform="rotate(-36 6.5 21)"/>'
    . '<ellipse cx="15" cy="22" rx="2.8" ry="5.2" transform="rotate(24 15 22)"/>'
    . '<ellipse cx="8.5" cy="32" rx="3.2" ry="6" transform="rotate(-48 8.5 32)"/>'
    . '<ellipse cx="17.5" cy="33" rx="2.8" ry="5.2" transform="rotate(14 17.5 33)"/>'
    . '<ellipse cx="15" cy="41" rx="3" ry="5.2" transform="rotate(-68 15 41)"/>'
    . '</svg>';
$oliveRightSvg = '<svg width="28" height="48" viewBox="0 0 28 48" fill="#FFEBBA" stroke="#EBC66C" stroke-width="0.9" style="flex-shrink:0;transform:scaleX(-1);" aria-hidden="true">'
    . '<path d="M20 43C9 36 6 20 15 6" fill="none" stroke="#EBC66C" stroke-width="1.6" stroke-linecap="round"/>'
    . '<ellipse cx="9" cy="11" rx="3.2" ry="6" transform="rotate(-24 9 11)"/>'
    . '<ellipse cx="18" cy="12" rx="2.8" ry="5.2" transform="rotate(28 18 12)"/>'
    . '<ellipse cx="6.5" cy="21" rx="3.2" ry="6" transform="rotate(-36 6.5 21)"/>'
    . '<ellipse cx="15" cy="22" rx="2.8" ry="5.2" transform="rotate(24 15 22)"/>'
    . '<ellipse cx="8.5" cy="32" rx="3.2" ry="6" transform="rotate(-48 8.5 32)"/>'
    . '<ellipse cx="17.5" cy="33" rx="2.8" ry="5.2" transform="rotate(14 17.5 33)"/>'
    . '<ellipse cx="15" cy="41" rx="3" ry="5.2" transform="rotate(-68 15 41)"/>'
    . '</svg>';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?php echo APP_NAME; ?> | World Boss &amp; Quest</title>
    <?php include "includes/include_js_css.php"; ?>
    <?php include "includes/cc_figma_head.php"; ?>
    <style>
        /* Unified Figma Shell across Mobile (<=768px) & Desktop (>=769px inside sidebar shell) */
        @media (min-width: 769px) {
            .cc-mobile-shell { display: block !important; }
            .cc-legacy-desktop-hidden { display: none !important; }
        }
        @media (max-width: 768px) {
            body.bd-quest { background: #FFFFFF !important; margin: 0 !important; padding: 0 !important; }
            .cc-legacy-desktop-hidden,
            .main-header,
            .main-sidebar,
            .main-footer .icon-grid2,
            .floating-wrapper { display: none !important; }
            .wrapper.cc-figma-desktop-wrapper,
            .wrapper.cc-figma-desktop-wrapper > .content-wrapper {
                margin: 0 !important;
                padding: 0 !important;
                min-height: 0 !important;
                background: transparent !important;
                overflow: visible !important;
            }
            .main-footer {
                display: block !important;
                background: transparent !important;
                border: 0 !important;
                padding: 0 !important;
                margin: 0 !important;
                height: 0 !important;
                min-height: 0 !important;
                overflow: visible !important;
            }
            .cc-mobile-shell { display: block !important; }
        }

        /* ==============================================================
           DESKTOP ADMINLTE LEGACY STYLES (scoped strictly to .cc-desktop-shell)
           ============================================================== */
        .cc-desktop-shell .headDiv { margin-bottom: 12px; margin-top: 14px; cursor: pointer; }
        .cc-desktop-shell .ati_title_mission { color: #C40000; }
        .cc-desktop-shell .mission-progress-wrap { position: relative; margin-top: 4px; }
        .cc-desktop-shell .mission-indicator { position: absolute; top: -12px; transform: translateX(-50%); font-size: 14px; color: #333; z-index: 10; }
        .cc-desktop-shell .mission-card { width: 100%; max-width: 520px; margin-top: -16px; background: #f6f6f6; border-radius: 18px; box-shadow: 0 4px 8px rgba(0,0,0,0.18); padding: 18px 18px 20px; position: relative; font-family: Arial, sans-serif; }
        .cc-desktop-shell .mission-title { font-size: 24px; font-family: Montserrat, sans-serif; color: #C40000; margin: 0 0 8px 0; line-height: 1.1; }
        .cc-desktop-shell .mission-subtitle { font-size: 13px; color: #bdbdbd; font-weight: 700; margin: 0 0 10px 0; }
        .cc-desktop-shell .mission-badge { position: absolute; top: 10px; right: 14px; text-align: center; }
        .cc-desktop-shell .mission-badge-icon { width: 36px; height: 36px; border-radius: 12px; background: linear-gradient(180deg, #ffbf4d 0%, #ff9628 100%); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold; box-shadow: 0 2px 4px rgba(0,0,0,0.15); margin: 0 auto; }
        .cc-desktop-shell .mission-badge-ribbon { top: -20px; display: inline-block; background: #d60000; color: #ffd66b; font-size: 7px; font-weight: 700; padding: 1px 6px; border-radius: 2px; position: relative; line-height: 1.2; }
        .cc-desktop-shell .mission-progress2 { display: flex; align-items: stretch; height: 15px; overflow: visible; }
        .cc-desktop-shell .mission-step { position: relative; height: 15px; flex: 1; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 800; color: #fff; line-height: 1; clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 50%, calc(100% - 10px) 100%, 0 100%, 10px 50%); margin-left: -6px; }
        .cc-desktop-shell .mission-step:first-child { margin-left: 0; clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 50%, calc(100% - 10px) 100%, 0 100%); }
        .cc-desktop-shell .mission-step:last-child { clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%, 10px 50%); }
        .cc-desktop-shell .m-step-1 { background: #ffd6dc; color: #000; }
        .cc-desktop-shell .m-step-2 { background: #ff8a9a; }
        .cc-desktop-shell .m-step-3 { background: #ff3b55; }
        .cc-desktop-shell .m-step-4 { background: #8b0000; }
        .cc-desktop-shell .headDiv h1 { font-size: 24px !important; display: inline-block; width: calc(100% - 60px); margin-left: 10px; }
        .cc-desktop-shell .headDiv button::before { content: '+'; }
        .cc-desktop-shell .headDiv.active button::before { content: '-'; }
        .cc-desktop-shell .nav-mission .nav.nav-tabs li { width: 48%; }
        .cc-desktop-shell .nav-mission .nav.nav-tabs li a { padding: 10px !important; text-align: center !important; font-size: 16pt !important; }
        .cc-desktop-shell .dates,
        .cc-desktop-shell .spText { font-family: Montserrat, sans-serif; font-size: 12px; font-weight: 600; line-height: 14.63px; text-align: left; }

        /* ==============================================================
           MOBILE FIGMA SHELL STYLES (8A / 8B / 8C / 8D)
           ============================================================== */
        .cc-mobile-shell,
        .cc-mobile-shell *,
        .cc-mobile-shell *::before,
        .cc-mobile-shell *::after { box-sizing: border-box; }
        .cc-mobile-shell .cc-app { font-family: var(--cc-font-sans); line-height: 1.3; color: #000000; }
        .cc-mobile-shell a,
        .cc-mobile-shell a:hover,
        .cc-mobile-shell a:focus { text-decoration: none; }

        .cc-wb-tabs-wrap { padding: 4px 32px 12px; position: relative; z-index: 6; }
        .cc-wb-panel { display: none; }
        .cc-wb-panel.active { display: block; }

        /* 8A: World Boss Hero */
        .cc-wb-hero {
            position: relative;
            width: 100%;
            height: 224px;
            margin-top: -22px;
            background: #1B0E2E url('<?php echo base_url("dist/img/figma/worldboss_the_fog.png"); ?>') center top / cover no-repeat;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            padding-bottom: 34px;
            text-align: center;
            overflow: hidden;
        }
        .cc-wb-hero::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 70px;
            background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.92) 100%);
            pointer-events: none;
        }
        .cc-wb-hero-inner { position: relative; z-index: 2; }
        .cc-season-badge {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 132px;
            height: 36px;
            margin-bottom: 4px;
            background: url('<?php echo base_url("dist/img/figma/worldboss_season_pill.png"); ?>') center / contain no-repeat;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 800;
            font-style: italic;
            letter-spacing: 0.4px;
        }
        .cc-boss-name {
            font-size: 30px;
            font-weight: 800;
            font-style: italic;
            line-height: 1.05;
            margin: 0;
            background: linear-gradient(86deg, #FFFFFF 0%, #D4D4D4 48%, #FFFFFF 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.65));
        }
        .cc-boss-sub {
            font-size: 12px;
            font-weight: 600;
            color: #FFFFFF;
            text-shadow: 0 1px 4px rgba(0,0,0,0.6);
            margin-top: 2px;
        }

        .cc-wb-content { padding: 0 24px 20px; position: relative; z-index: 4; margin-top: -20px; }
        .cc-wb-card {
            background: #FFFFFF;
            border-radius: 14px;
            padding: 15px 16px;
            box-shadow: 0 3px 12px -4px rgba(0, 0, 0, 0.22);
            margin-bottom: 12px;
        }
        .cc-dmg-head { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
        .cc-dmg-lbl { font-size: 10.5px; font-weight: 700; color: #000000; margin-bottom: 2px; }
        .cc-dmg-nums { display: flex; align-items: baseline; gap: 6px; flex-wrap: wrap; }
        .cc-dmg-cur { font-size: 20px; font-weight: 800; color: #000000; }
        .cc-dmg-max { font-size: 14px; font-weight: 500; color: #222222; }
        .cc-dmg-bar-track {
            position: relative;
            width: 100%;
            height: 20px;
            border-radius: 24px;
            background: #D9D9D9;
            overflow: hidden;
        }
        .cc-dmg-bar-fill {
            height: 100%;
            border-radius: 24px;
            background: var(--cc-grad-pill);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 10px;
            color: #FFFFFF;
            font-size: 10px;
            font-weight: 700;
        }
        .cc-dmg-bar-pct-out {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 10px;
            display: flex;
            align-items: center;
            font-size: 10px;
            font-weight: 700;
            color: #333333;
        }
        .cc-card-sec-head {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 700;
            color: #000000;
            margin-bottom: 12px;
        }
        .cc-dmg-list { display: flex; flex-direction: column; gap: 10px; padding: 0 4px; }
        .cc-dmg-row { display: flex; align-items: center; justify-content: space-between; font-size: 12px; }
        .cc-dmg-row-l { display: flex; align-items: center; gap: 12px; font-weight: 500; color: #000000; }
        .cc-dmg-row-r { font-weight: 700; color: #BD0306; }

        .cc-contrib-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 4px 0; }
        .cc-contrib-left { display: flex; align-items: center; gap: 9px; min-width: 0; }
        .cc-contrib-laurel-wrap {
            position: relative;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .cc-contrib-laurel { width: 42px; height: 42px; object-fit: contain; display: block; }
        .cc-contrib-rank-num {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-bottom: 3px;
            font-size: 15px;
            font-weight: 700;
            color: #000000;
            line-height: 1;
            pointer-events: none;
        }
        .cc-contrib-ava { width: 22px; height: 22px; border-radius: 50%; object-fit: cover; flex-shrink: 0; }
        .cc-contrib-name { font-size: 12px; font-weight: 700; color: #000000; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .cc-contrib-val { font-size: 12px; font-weight: 700; color: #BD0306; flex-shrink: 0; }
        .cc-contrib-empty { text-align: center; padding: 14px 8px; font-size: 12px; font-weight: 500; color: #646464; }

        .cc-my-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 4px; }
        .cc-my-card {
            background: #FFFFFF;
            border-radius: 11px;
            padding: 12px 6px 14px;
            box-shadow: 0 4px 4px 0 rgba(0, 0, 0, 0.25);
            text-align: center;
        }
        .cc-my-head { display: flex; align-items: center; justify-content: center; gap: 6px; font-size: 12px; font-weight: 700; color: #000000; margin-bottom: 6px; }
        .cc-my-val-wrap { display: flex; align-items: center; justify-content: center; gap: 2px; }
        .cc-my-val { font-size: 20px; font-weight: 700; color: #BD0306; line-height: 1.1; }

        /* 8B..8D Quest Panels */
        .cc-quest-wrap { padding: 0 16px 24px; }
        .cc-quest-banner {
            position: relative;
            width: 100%;
            height: 208px;
            border-radius: 18px;
            overflow: hidden;
            margin-top: -22px;
            margin-bottom: 14px;
            padding: 36px 20px 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-size: cover;
            background-position: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
        }
        .cc-quest-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(16,10,36,0.68) 0%, rgba(16,10,36,0.16) 72%);
        }
        .cc-quest-banner-inner { position: relative; z-index: 2; max-width: 245px; }
        .cc-quest-banner-h { font-size: 25px; font-weight: 700; font-style: italic; color: #FFFFFF; margin: 0 0 6px; line-height: 1.15; }
        .cc-quest-banner-p { font-size: 15px; font-weight: 600; color: #FFFFFF; line-height: 1.3; margin: 0; }

        .cc-qsub-panel { display: none; }
        .cc-qsub-panel.active { display: block; }

        .cc-qprog-card {
            background: #FFFFFF;
            border-radius: 14px;
            padding: 13px 16px 15px;
            box-shadow: 0 3px 10px -4px rgba(0, 0, 0, 0.22);
            margin: 14px 0;
        }
        .cc-qprog-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; font-size: 12px; font-weight: 700; color: #000000; }

        /* Interlocking curved-cap segmented progress bar */
        .cc-qprog-seg {
            display: flex;
            align-items: stretch;
            height: 20px;
            border-radius: 24px;
            background: #D9D9D9;
            overflow: hidden;
        }
        .cc-qprog-seg .cc-qcap {
            flex: 1 1 0;
            position: relative;
            border-radius: 24px;
            border: 1px solid transparent;
            background: transparent;
            margin-left: -14px;
            transition: background 0.18s ease, border-color 0.18s ease;
        }
        .cc-qprog-seg .cc-qcap:first-child { margin-left: 0; }
        .cc-qprog-seg .cc-qcap.filled {
            background: var(--cc-grad-pill);
            border-color: #FFFFFF;
        }

        .cc-qitem-list { display: flex; flex-direction: column; gap: 11px; margin-bottom: 18px; }
        .cc-qitem {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 15px;
            background: linear-gradient(180deg, #FFFFFF 0%, #EEF8FF 100%);
            box-shadow: var(--cc-shadow-card);
        }
        .cc-qitem-body { flex: 1; min-width: 0; }
        .cc-qitem-h { font-size: 14.5px; font-weight: 700; color: #000000; margin: 0 0 2px; line-height: 1.25; }
        .cc-qitem-p { font-size: 11.5px; font-weight: 400; color: #222222; margin: 0; line-height: 1.3; }
        .cc-qitem-right { display: flex; flex-direction: column; align-items: center; gap: 4px; flex-shrink: 0; }
        .cc-qitem-ratio { font-size: 11.5px; font-weight: 700; color: #000000; }

        /* Uncompleted: empty 36x36 2px solid #000 transparent circle; Completed: filled #0D914B with white check */
        .cc-qitem-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 2px solid #000000;
            background: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
            transition: background 0.16s ease, border-color 0.16s ease;
        }
        .cc-qitem-btn svg { display: none; }
        .cc-qitem-btn.done {
            background: #0D914B;
            border-color: #0D914B;
        }
        .cc-qitem-btn.done svg { display: block; }
        .cc-qitem-btn.static { cursor: default; }

        .cc-reward-banner {
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 19px;
            padding: 12px 16px;
            background: var(--cc-grad-reward);
            color: #FFFFFF;
            box-shadow: 0 6px 16px rgba(189, 3, 6, 0.28);
            text-decoration: none !important;
        }
        .cc-reward-banner img.cc-exp-img { width: 140px; height: 94px; object-fit: contain; flex-shrink: 0; }
        .cc-reward-h { font-size: 19px; font-weight: 800; color: #FFFFFF; margin: 0 0 4px; line-height: 1.15; }
        .cc-reward-exp {
            font-size: 25px;
            font-weight: 700;
            line-height: 1.1;
            background: linear-gradient(90deg, #FEC130 0%, #FFCD49 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .cc-reward-sub { font-size: 11.5px; font-weight: 500; color: rgba(255,255,255,0.92); line-height: 1.35; margin: 0; }

        /* Legacy Milestone & Growth Project Collapsible on Mobile */
        .cc-legacy-qdetails {
            margin-top: 14px;
            background: #FFFFFF;
            border-radius: 14px;
            padding: 12px 14px;
            box-shadow: 0 2px 10px -3px rgba(0, 0, 0, 0.16);
        }
        .cc-legacy-qdetails summary {
            font-size: 13px;
            font-weight: 700;
            color: #000000;
            cursor: pointer;
            list-style: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .cc-legacy-qdetails summary::-webkit-details-marker { display: none; }
        .cc-legacy-qitem {
            padding: 10px 0;
            border-top: 1px solid #F0F0F0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .cc-legacy-qitem:first-child { margin-top: 10px; }
        .cc-legacy-qacts { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
        .cc-legacy-qbtn {
            display: inline-flex;
            align-items: center;
            height: 28px;
            padding: 0 12px;
            border-radius: 14px;
            border: 0;
            background: #BD0306;
            color: #FFFFFF !important;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }
        .cc-legacy-qbtn.alt { background: #F2F2F2; color: #222222 !important; }

        /* 8D Lifetime Shield Cards — 2-column compact layout */
        .cc-life-card {
            background: #FFFFFF;
            border-radius: 14px;
            padding: 12px 12px 12px 14px;
            box-shadow: 0 2px 10px -3px rgba(0, 0, 0, 0.2);
            margin-bottom: 11px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .cc-life-col-left { flex: 1; min-width: 0; }
        .cc-life-head-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
        }
        .cc-life-meta { display: flex; align-items: flex-start; gap: 9px; min-width: 0; }
        .cc-life-h { font-size: 13px; font-weight: 700; color: #000000; margin: 0 0 2px; line-height: 1.2; }
        .cc-life-p { font-size: 10px; font-weight: 500; color: #444444; margin: 0; line-height: 1.25; }
        .cc-life-ratio { font-size: 12px; font-weight: 700; color: #000000; white-space: nowrap; flex-shrink: 0; }
        .cc-life-track { width: 100%; height: 14px; border-radius: 24px; background: #D9D9D9; overflow: hidden; }
        .cc-life-fill { height: 100%; border-radius: 24px; background: linear-gradient(252deg, #FF4043 10%, #BD0306 85%); }
        .cc-life-col-right { display: flex; align-items: center; gap: 4px; flex-shrink: 0; }
        .cc-life-shield { width: 54px; height: 46px; object-fit: contain; display: block; }

        @media (prefers-reduced-motion: reduce) {
            .cc-mobile-shell * { transition: none !important; animation: none !important; }
        }
    </style>
</head>
<body class="bd-quest hold-transition sidebar-mini bd-gray">

<!-- =========================================================================
     DESKTOP ADMINLTE SHELL (>=769px — 100% prod_branch parity)
     ========================================================================= -->
<div class="wrapper cc-figma-desktop-wrapper cc-desktop-shell">
    <?php include "includes/header.php"; ?>
    <?php include "includes/hidden.php"; ?>
    <?php include "includes/navigation.php"; ?>

    <div class="content-wrapper">
        <div class="cc-legacy-desktop-hidden">
        <section class="content desktop">
            <div class="hero-unit divbackground">
                <p class="tulisandiv" style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">&nbsp;</p>
                <h3 style="font-family: Montserrat;font-size: 32px;font-weight: 700;line-height: 38.01px;">My Mission</h3>
                <p class="descperson" style="width: 480px;margin-top:10px;font-family: Montserrat;font-size: 14px;font-weight: 400;line-height: 20px;">All missions to reach financial freedom.</p>
            </div>

            <div class="nav-tabs-custom nav-mission">
                <ul class="nav nav-tabs" role="tablist">
                    <li role="presentation" class="active">
                        <a href="#tab1" aria-controls="tab1" role="tab" data-toggle="tab">
                            <i class="fa fa-flag"></i> &nbsp;Milestone
                        </a>
                    </li>
                    <li role="presentation">
                        <a href="#tab2" aria-controls="tab2" role="tab" data-toggle="tab">
                            <i class="fa fa-briefcase"></i> &nbsp;Growth Project
                        </a>
                    </li>
                </ul>

                <div class="tab-content" style="margin-top:15px;">
                    <div role="tabpanel" class="tab-pane active" id="tab1">
                        <div class="ati_row_missions">
                            <?php foreach ($questList as $r):
                                $qid = (string) ($r->idQuest ?? '');
                                $fulfillTot = 0;
                                $totDet = 0;
                                foreach ($questDetList as $d) {
                                    if (($d->idQuest ?? '') === $qid) {
                                        if ((int) ($d->fulfill ?? 0) >= max(1, (int) ($d->jml_times ?? 1))) {
                                            $fulfillTot++;
                                        }
                                        $totDet++;
                                    }
                                }
                                $pctQuest = $totDet > 0 ? round(($fulfillTot / $totDet) * 100) : 0;
                            ?>
                            <div class="row">
                                <div class="col-xs-12 col-md-12 col-lg-12 headDiv" data-button="headDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>" id="headDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>" data-notarget="noDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>" data-target="subDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>">
                                    <button class="fab" type="button"></button>
                                    <h1 class="ati_title_mission">
                                        <div class="mission-head"><?php echo htmlspecialchars((string) ($r->title ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                                        <div data-notarget="noDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>" id="noDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>" class="mission-card d_none">
                                            <div class="mission-badge">
                                                <div class="mission-badge-icon">&#10004;</div>
                                                <div class="mission-badge-ribbon">QUEST</div>
                                            </div>
                                            <div class="mission-title"><?php echo htmlspecialchars((string) ($r->title ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                                            <div class="mission-subtitle">
                                                <?php echo htmlspecialchars((string) ($r->titleDesc ?? ''), ENT_QUOTES, 'UTF-8'); ?><br/>
                                                <?php
                                                if ($totDet > 0 && $fulfillTot >= $totDet) {
                                                    echo "Progress mission complete";
                                                } elseif ($fulfillTot <= 0) {
                                                    echo "Progress has not been executed !";
                                                } else {
                                                    echo "Mission in progress of " . $pctQuest . "%";
                                                }
                                                ?>
                                            </div>
                                            <div class="mission-progress-wrap">
                                                <div class="mission-indicator" style="left:<?php echo $pctQuest; ?>%">&#9660;</div>
                                                <div class="mission-progress2">
                                                    <div class="mission-step m-step-1"><span>25%</span></div>
                                                    <div class="mission-step m-step-2"><span>50%</span></div>
                                                    <div class="mission-step m-step-3"><span>75%</span></div>
                                                    <div class="mission-step m-step-4"><span>100%</span></div>
                                                </div>
                                            </div>
                                        </div>
                                    </h1>
                                </div>
                                <div id="subDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php foreach ($questDetList as $d):
                                        if (($d->idQuest ?? '') !== $qid) continue;
                                        $dFulfill = (int) ($d->fulfill ?? 0);
                                        $dRealFulfill = isset($d->real_fulfill) ? (int) $d->real_fulfill : $dFulfill;
                                        $dJml = max(1, (int) ($d->jml_times ?? 1));
                                        $dLevels = max(1, (int) ($d->numLevel ?? 1));
                                        $dRedeemable = (int) ($d->redeemable ?? 0);
                                        $dRedeem = (int) ($d->redeem ?? 0);
                                        $dRepeatable = (int) ($d->repeatable ?? 0);
                                        $realProgress = ($dRealFulfill / $dJml) * 100;
                                        $progress = min(100, ($dFulfill / $dJml) * 100);
                                        $cardBg = '';
                                        if ($dLevels > 1) {
                                            if ($dFulfill >= $dJml) $cardBg = '#FF6C6C';
                                            elseif ($realProgress >= (100 / $dLevels)) $cardBg = 'yellow';
                                        }
                                    ?>
                                    <div class="col-md-4">
                                        <div class="ati_box_col_misssion is-future" <?php echo $cardBg !== '' ? 'style="background-color:' . $cardBg . '"' : ''; ?>>
                                            <div class="ati_mission_detail">
                                                <div class="ati_text_mission">
                                                    <a href="<?php echo base_url('quest/detail?id=' . urlencode((string) ($d->idQuestdet ?? ''))); ?>">
                                                        <h2 style="color:#000000"><?php echo htmlspecialchars((string) ($d->titledet ?? ''), ENT_QUOTES, 'UTF-8'); ?></h2>
                                                        <span class="dates" style="color:#BBBBBB"><?php echo htmlspecialchars((string) ($d->titledesc ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                                                    </a>
                                                    <?php if ($dFulfill >= $dJml): ?>
                                                    <div style="width:100%; align-items: center; gap: 10px; margin-top: 42px;">
                                                        <a href="<?php echo base_url('quest/detail?id=' . urlencode((string) ($d->idQuestdet ?? ''))); ?>">
                                                            <img src="<?php echo base_url('dist/img/game-icons_achievement.png'); ?>" width="20" alt="">
                                                            <span class="spText" style="color: #000">Mission completed!</span>
                                                        </a>
                                                        <?php if ($dRedeemable === 1 && ($dRedeem <= 0 || ($dRedeem > 0 && $dRepeatable === 1)) && $realProgress >= (100 / $dLevels)): ?>
                                                            <button type="button" class="icon pull-right btRedeemPrize" data-id="<?php echo htmlspecialchars((string) ($d->idQuestdet ?? ''), ENT_QUOTES, 'UTF-8'); ?>" style="padding:6px 15px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px">Redeem</button> &nbsp;&nbsp;<span class="fa fa-star"></span> <b>x <?php echo number_format($dRedeem); ?></b>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php elseif ($dFulfill > 0): ?>
                                                    <div style="align-items: center; gap: 10px; margin-top: 30px;">
                                                        <a href="<?php echo base_url('quest/detail?id=' . urlencode((string) ($d->idQuestdet ?? ''))); ?>">
                                                            <div class="pull-left"><strong style="font-size: 16pt; margin-right:10px; color:#C40000"><?php echo $dFulfill; ?>/<?php echo $dJml; ?></strong></div>
                                                            <div class="pull-left" style="padding-top: 4px"><span class="spText" style="color:#000;">You are in progress to fulfill this mission</span></div>
                                                        </a>
                                                    </div>
                                                    <?php else: ?>
                                                    <div style="align-items: center; gap: 10px; margin-top: 30px;">
                                                        <a href="<?php echo base_url('quest/detail?id=' . urlencode((string) ($d->idQuestdet ?? ''))); ?>"><button type="button" class="icon btClickHere" style="padding:6px 15px;margin-top:2px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px">Click Here</button></a>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="ati_badge_mission">
                                                    <img src="<?php echo base_url('dist/img/mission_success.png'); ?>" alt="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div role="tabpanel" class="tab-pane" id="tab2">
                        <div class="ati_row_missions">
                            <?php foreach ($quest2List as $r):
                                $qid = (string) ($r->idQuest ?? '');
                                $fulfillTot = 0;
                                $totDet = 0;
                                foreach ($questDet2List as $d) {
                                    if (($d->idQuest ?? '') === $qid) {
                                        $isFin = (isset($d->finish) && (string) $d->finish === '1') || (isset($d->stats) && $d->stats === 'A');
                                        if ($isFin) $fulfillTot++;
                                        $totDet++;
                                    }
                                }
                                $pctQuest = $totDet > 0 ? round(($fulfillTot / $totDet) * 100) : 0;
                            ?>
                            <div class="row">
                                <div class="col-xs-12 col-md-12 col-lg-12 headDiv" data-button="headDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>" id="headDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>" data-notarget="noDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>" data-target="subDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>">
                                    <button class="fab" type="button"></button>
                                    <h1 class="ati_title_mission">
                                        <div class="mission-head"><?php echo htmlspecialchars((string) ($r->title ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                                        <div data-notarget="noDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>" id="noDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>" class="mission-card d_none">
                                            <div class="mission-badge">
                                                <div class="mission-badge-icon">&#10004;</div>
                                                <div class="mission-badge-ribbon">QUEST</div>
                                            </div>
                                            <div class="mission-title"><?php echo htmlspecialchars((string) ($r->title ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                                            <div class="mission-subtitle">
                                                <?php echo htmlspecialchars((string) ($r->titleDesc ?? ''), ENT_QUOTES, 'UTF-8'); ?><br/>
                                                <?php
                                                if ($totDet > 0 && $fulfillTot >= $totDet) echo "Progress mission complete";
                                                elseif ($fulfillTot <= 0) echo "Progress has not been executed !";
                                                else echo "Mission in progress of " . $pctQuest . "%";
                                                ?>
                                            </div>
                                            <div class="mission-progress-wrap">
                                                <div class="mission-indicator" style="left:<?php echo $pctQuest; ?>%">&#9660;</div>
                                                <div class="mission-progress2">
                                                    <div class="mission-step m-step-1"><span>25%</span></div>
                                                    <div class="mission-step m-step-2"><span>50%</span></div>
                                                    <div class="mission-step m-step-3"><span>75%</span></div>
                                                    <div class="mission-step m-step-4"><span>100%</span></div>
                                                </div>
                                            </div>
                                        </div>
                                    </h1>
                                </div>
                                <div id="subDiv<?php echo htmlspecialchars($qid, ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php foreach ($questDet2List as $d):
                                        if (($d->idQuest ?? '') !== $qid) continue;
                                        $parentNm = (string) ($d->parentNm ?? '');
                                        $parentStats = (string) ($d->parentStats ?? '');
                                        $dStats = (string) ($d->stats ?? '');
                                        $dReason = (string) ($d->reason ?? '');
                                        $dRedeemable = (int) ($d->redeemable ?? 0);
                                        $dRedeem = (int) ($d->redeem ?? 0);
                                        $dRepeatable = (int) ($d->repeatable ?? 0);
                                    ?>
                                    <div class="col-md-4">
                                        <div class="ati_box_col_misssion is-future">
                                            <div class="ati_mission_detail">
                                                <div class="ati_text_mission">
                                                    <a href="<?php echo base_url('quest/detail?id=' . urlencode((string) ($d->idQuestdet ?? ''))); ?>">
                                                        <h2 style="color:#000000"><?php echo htmlspecialchars((string) ($d->titledet ?? ''), ENT_QUOTES, 'UTF-8'); ?></h2>
                                                        <span class="dates" style="color:#BBBBBB"><?php echo htmlspecialchars((string) ($d->titledesc ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                                                    </a>
                                                    <?php if ($parentNm === '' || $parentStats === 'A'): ?>
                                                        <?php if ($dStats === 'A'): ?>
                                                        <div style="width:100%; align-items: center; gap: 10px; margin-top: 42px;">
                                                            <a href="<?php echo base_url('quest/detail?id=' . urlencode((string) ($d->idQuestdet ?? ''))); ?>">
                                                                <img src="<?php echo base_url('dist/img/game-icons_achievement.png'); ?>" width="20" alt="">
                                                                <span class="spText" style="color: #000">Mission completed!</span>
                                                            </a>
                                                            <?php if ($dRedeemable === 1 && ($dRedeem <= 0 || ($dRedeem > 0 && $dRepeatable === 1))): ?>
                                                                <button type="button" class="icon pull-right btRedeemPrize" data-id="<?php echo htmlspecialchars((string) ($d->idQuestdet ?? ''), ENT_QUOTES, 'UTF-8'); ?>" style="padding:6px 15px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px">Redeem</button> &nbsp;&nbsp;<span class="fa fa-star"></span> <b>x <?php echo number_format($dRedeem); ?></b>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php else: ?>
                                                        <div style="align-items: center; gap: 10px; margin-top: 30px;">
                                                            <a href="<?php echo base_url('quest/detail?id=' . urlencode((string) ($d->idQuestdet ?? ''))); ?>"><button type="button" class="icon btClickHere" style="padding:6px 15px;margin-top:2px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px">Click Here</button></a>
                                                            <?php if ($dStats === '' || $dStats === 'R'): ?>
                                                                <a href="<?php echo base_url('progress?q=' . urlencode((string) ($d->idQuestdet ?? ''))); ?>"><button type="button" class="icon btClickHere" style="padding:6px 15px;margin-top:2px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px">Submit Progress</button></a>
                                                            <?php endif; ?>
                                                            <?php if ($dStats === 'R'): ?>
                                                                <a href="javascript:void(0)" class="btViewReason" data-reason="<?php echo htmlspecialchars($dReason, ENT_QUOTES, 'UTF-8'); ?>">
                                                                    <div class="pull-left" style="padding-top: 4px;margin-top: 12px">
                                                                        <span class="spText" style="color:#000;">Your progress has been rejected <b>(View reason..)</b></span>
                                                                    </div>
                                                                </a>
                                                            <?php elseif ($dStats === 'P'): ?>
                                                                <div style="padding-top: 4px;margin-top: 12px">
                                                                    <span class="spText" style="color:#000;">Your progress is being reviewed !</span>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <div style="padding-top: 4px;margin-top: 12px">
                                                            <span class="spText" style="color:#000;"><span class="fa fa-lock"></span> &nbsp;Locked until <?php echo htmlspecialchars($parentNm, ENT_QUOTES, 'UTF-8'); ?> finished !</span>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="ati_badge_mission">
                                                    <img src="<?php echo base_url('dist/img/mission_success.png'); ?>" alt="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        </div>

<!-- =========================================================================
     UNIFIED FIGMA SHELL (Exact Frames 8A / 8B / 8C / 8D — Mobile 1:1 & Desktop Fluid)
     ========================================================================= -->
<div class="cc-mobile-shell">
<main class="cc-app cc-bg-diag cc-has-nav">
    <header class="cc-brand-header">
        <div class="cc-brand-left">
            <a href="<?php echo base_url('growthhub'); ?>" class="cc-back-btn" aria-label="Kembali ke GrowthHub">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="cc-brand-title">World Boss &amp; Quest</h1>
                <p class="cc-brand-subtitle">GrowthHub Challenge</p>
            </div>
        </div>
        <a href="<?php echo base_url('notif'); ?>" class="cc-notif-btn" aria-label="Notifikasi">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="#000000" aria-hidden="true"><path d="M12 22a2.2 2.2 0 0 0 2.2-2.2h-4.4A2.2 2.2 0 0 0 12 22zm6.8-6v-5.2c0-3.3-1.8-6-5-6.8V3.2a1.8 1.8 0 0 0-3.6 0V4c-3.2.8-5 3.5-5 6.8V16l-2 2v1h17.6v-1l-2-2z"/></svg>
            <?php if ($unreadNotifs > 0): ?><span class="cc-notif-dot"></span><?php endif; ?>
        </a>
    </header>

    <!-- Top Switch: World Boss | Quest -->
    <div class="cc-wb-tabs-wrap">
        <div class="cc-seg-tabs" role="tablist">
            <button type="button" class="cc-seg-tab <?php echo $activeTab === 'worldboss' ? 'active' : ''; ?>" data-wbtab="worldboss">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="M4 2.2c.4 2.6 1.5 4.3 3 5.2C8.4 6.7 10.1 6.3 12 6.3s3.6.4 5 1.1c1.5-.9 2.6-2.6 3-5.2.9 2.2 1 5 .1 7.3.5 1.1.7 2.2.7 3.4 0 4.6-3.9 8.9-8.8 8.9S3.2 17.5 3.2 12.9c0-1.2.2-2.3.7-3.4-.9-2.3-.8-5.1.1-7.3zm2.6 8.9l4.1 1.7-3.4 1.4c-.9-.6-1.2-1.9-.7-3.1zm10.8 0c.5 1.2.2 2.5-.7 3.1l-3.4-1.4 4.1-1.7zm-8.4 5.7h6c-.7 1.5-1.7 2.2-3 2.2s-2.3-.7-3-2.2z"/></svg>
                <span>World Boss</span>
            </button>
            <button type="button" class="cc-seg-tab <?php echo $activeTab === 'quest' ? 'active' : ''; ?>" data-wbtab="quest">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10h-2a8 8 0 1 1-8-8V2zm0 4a6 6 0 1 0 6 6h-2a4 4 0 1 1-4-4V6zm0 4a2 2 0 1 0 2 2c0-.3-.07-.58-.18-.83l3.9-3.9 2.02.42 2.4-2.4-2.16-.45-.45-2.16-2.4 2.4.42 2.02-3.9 3.9A2 2 0 0 0 12 10z"/></svg>
                <span>Quest</span>
            </button>
        </div>
    </div>

    <!-- PANEL 1: 8A WORLD BOSS -->
    <section class="cc-wb-panel <?php echo $activeTab === 'worldboss' ? 'active' : ''; ?>" id="panel-worldboss">
        <div class="cc-wb-hero">
            <div class="cc-wb-hero-inner">
                <div class="cc-season-badge"><?php echo htmlspecialchars((string) $b['season'], ENT_QUOTES, 'UTF-8'); ?></div>
                <h2 class="cc-boss-name"><?php echo htmlspecialchars((string) $b['boss_name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                <div class="cc-boss-sub"><?php echo htmlspecialchars((string) ($b['boss_sub'] ?? 'World Boss'), ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
        </div>

        <div class="cc-wb-content">
            <?php $commPct = max(0, min(100, (int) $b['community_pct'])); ?>
            <div class="cc-wb-card">
                <div class="cc-dmg-head">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="#BD0306" style="flex-shrink:0" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10h-2a8 8 0 1 1-8-8V2zm0 4a6 6 0 1 0 6 6h-2a4 4 0 1 1-4-4V6zm0 4a2 2 0 1 0 2 2c0-.3-.07-.58-.18-.83l3.9-3.9 2.02.42 2.4-2.4-2.16-.45-.45-2.16-2.4 2.4.42 2.02-3.9 3.9A2 2 0 0 0 12 10z"/></svg>
                    <div>
                        <div class="cc-dmg-lbl">Total Damage Komunitas</div>
                        <div class="cc-dmg-nums">
                            <span class="cc-dmg-cur"><?php echo number_format((int) $b['community_damage']); ?></span>
                            <span class="cc-dmg-max">/ <?php echo number_format((int) $b['community_target']); ?></span>
                        </div>
                    </div>
                </div>
                <div class="cc-dmg-bar-track">
                    <div class="cc-dmg-bar-fill" style="width:<?php echo $commPct; ?>%;"><?php if ($commPct >= 14): echo $commPct . '%'; endif; ?></div>
                    <?php if ($commPct < 14): ?><span class="cc-dmg-bar-pct-out"><?php echo $commPct; ?>%</span><?php endif; ?>
                </div>
            </div>

            <div class="cc-wb-card">
                <div class="cc-card-sec-head">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="#BD0306" aria-hidden="true"><path d="M13 2L4.5 13.5H11L10 22l9.5-11.5H13L13 2z"/></svg>
                    <span>Damage Info (per aktivitas)</span>
                </div>
                <div class="cc-dmg-list">
                    <div class="cc-dmg-row"><span class="cc-dmg-row-l"><?php echo cc_q_icon_svg('people', 20); ?> Say Hi</span><span class="cc-dmg-row-r">10 DMG</span></div>
                    <div class="cc-dmg-row"><span class="cc-dmg-row-l"><?php echo cc_q_icon_svg('chat', 20); ?> re-Connect</span><span class="cc-dmg-row-r">30 DMG</span></div>
                    <div class="cc-dmg-row"><span class="cc-dmg-row-l"><?php echo cc_q_icon_svg('book', 20); ?> Learning</span><span class="cc-dmg-row-r">50 DMG</span></div>
                    <div class="cc-dmg-row"><span class="cc-dmg-row-l"><?php echo cc_q_icon_svg('flag', 20); ?> Activity / Prospecting</span><span class="cc-dmg-row-r">100 DMG</span></div>
                    <div class="cc-dmg-row"><span class="cc-dmg-row-l"><?php echo cc_q_icon_svg('robot', 20); ?> Open Market</span><span class="cc-dmg-row-r">50 DMG</span></div>
                </div>
            </div>

            <div class="cc-wb-card">
                <div class="cc-card-sec-head">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="#BD0306" aria-hidden="true"><path d="M6 3h12v4a6 6 0 0 1-12 0V3zm-3 1h3v3H4a1 1 0 0 1-1-1V4zm15 0h3v2a1 1 0 0 1-1 1h-2V4zm-7 10h2v4h3v2H8v-2h3v-4z"/></svg>
                    <span>Top Damage Contributor</span>
                </div>
                <?php $contribs = is_array($b['top_contributors']) ? $b['top_contributors'] : array(); ?>
                <?php if (empty($contribs)): ?>
                    <div class="cc-contrib-empty">Belum ada kontributor periode ini</div>
                <?php else: foreach ($contribs as $idx => $c):
                    $laurel = isset($laurels[$idx]) ? $laurels[$idx] : $laurels[2];
                    $rankDigit = isset($c['rank']) ? (int) $c['rank'] : ($idx + 1);
                    $cPhoto = isset($c['photo_url']) ? trim((string) $c['photo_url']) : '';
                ?>
                <div class="cc-contrib-row">
                    <div class="cc-contrib-left">
                        <span class="cc-contrib-laurel-wrap">
                            <img class="cc-contrib-laurel" src="<?php echo base_url('dist/img/figma/' . $laurel); ?>" alt="#<?php echo $rankDigit; ?>">
                            <span class="cc-contrib-rank-num"><?php echo $rankDigit; ?></span>
                        </span>
                        <?php if ($cPhoto !== ''): ?>
                            <img class="cc-contrib-ava" src="<?php echo htmlspecialchars($cPhoto, ENT_QUOTES, 'UTF-8'); ?>" alt="">
                        <?php else: ?>
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="1.8" style="flex-shrink:0" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="9" r="3"/><path d="M6.5 19c1.2-2.4 3.2-3.5 5.5-3.5s4.3 1.1 5.5 3.5"/></svg>
                        <?php endif; ?>
                        <span class="cc-contrib-name"><?php echo htmlspecialchars((string) ($c['name'] ?? 'Advisor'), ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <span class="cc-contrib-val"><?php echo number_format((int) ($c['damage'] ?? 0)); ?></span>
                </div>
                <?php endforeach; endif; ?>
            </div>

            <div class="cc-my-grid">
                <div class="cc-my-card">
                    <div class="cc-my-head">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="#BD0306" aria-hidden="true"><path d="M19.8 2.8l-7.9 7.9-1.8-1.8-1.5 1.5 1.6 1.6-6.2 6.2c-.4.4-.4 1 0 1.4l.8.8c.4.4 1 .4 1.4 0l6.2-6.2 1.6 1.6 1.5-1.5-1.8-1.8 7.9-7.9.4-2.2-2.2.4z"/></svg>
                        <span>My Damage</span>
                    </div>
                    <div class="cc-my-val-wrap">
                        <?php echo $oliveLeftSvg; ?>
                        <span class="cc-my-val"><?php echo number_format((int) $b['user_damage']); ?></span>
                        <?php echo $oliveRightSvg; ?>
                    </div>
                </div>
                <div class="cc-my-card">
                    <div class="cc-my-head">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#BD0306" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
                            <polygon points="12,1.8 13.1,4.1 15.6,4.4 13.8,6.2 14.2,8.7 12,7.5 9.8,8.7 10.2,6.2 8.4,4.4 10.9,4.1" fill="#BD0306" stroke="none"/>
                            <rect x="2.5" y="14.5" width="5.5" height="6.5" rx="0.8"/>
                            <rect x="9.2" y="10.5" width="5.6" height="10.5" rx="0.8"/>
                            <rect x="16" y="13" width="5.5" height="8" rx="0.8"/>
                        </svg>
                        <span>My Rank</span>
                    </div>
                    <div class="cc-my-val-wrap">
                        <?php echo $oliveLeftSvg; ?>
                        <span class="cc-my-val"><?php echo $b['user_rank'] !== null ? ('#' . (int) $b['user_rank']) : '#—'; ?></span>
                        <?php echo $oliveRightSvg; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PANEL 2: 8B / 8C / 8D QUESTS -->
    <section class="cc-wb-panel <?php echo $activeTab === 'quest' ? 'active' : ''; ?>" id="panel-quest">
        <div class="cc-quest-wrap">
            <div class="cc-qsub-panel <?php echo $activeSub === 'daily' ? 'active' : ''; ?>" id="qsub-daily">
                <div class="cc-quest-banner" style="background-image:url('<?php echo base_url("dist/img/figma/quest_daily_banner.png"); ?>');">
                    <div class="cc-quest-banner-inner">
                        <h2 class="cc-quest-banner-h">Daily Quest</h2>
                        <p class="cc-quest-banner-p">Bangun momentum setiap hari.</p>
                    </div>
                </div>
            </div>

            <div class="cc-qsub-panel <?php echo $activeSub === 'weekly' ? 'active' : ''; ?>" id="qsub-weekly">
                <div class="cc-quest-banner" style="background-image:url('<?php echo base_url("dist/img/figma/quest_weekly_banner.png"); ?>');">
                    <div class="cc-quest-banner-inner">
                        <h2 class="cc-quest-banner-h">Weekly Quest</h2>
                        <p class="cc-quest-banner-p">Jaga konsistensi sepanjang minggu.</p>
                    </div>
                </div>
            </div>

            <div class="cc-qsub-panel <?php echo $activeSub === 'lifetime' ? 'active' : ''; ?>" id="qsub-lifetime">
                <div class="cc-quest-banner" style="background-image:url('<?php echo base_url("dist/img/figma/quest_lifetime_banner.png"); ?>');">
                    <div class="cc-quest-banner-inner">
                        <h2 class="cc-quest-banner-h">Lifetime Quest</h2>
                        <p class="cc-quest-banner-p">Tantangan jangka panjang untuk legacy di Connect.</p>
                    </div>
                </div>
            </div>

            <div class="cc-seg-tabs" style="max-width:336px;" role="tablist">
                <button type="button" class="cc-seg-tab <?php echo $activeSub === 'daily' ? 'active' : ''; ?>" data-qsub="daily">Daily</button>
                <button type="button" class="cc-seg-tab <?php echo $activeSub === 'weekly' ? 'active' : ''; ?>" data-qsub="weekly">Weekly</button>
                <button type="button" class="cc-seg-tab <?php echo $activeSub === 'lifetime' ? 'active' : ''; ?>" data-qsub="lifetime">Lifetime</button>
            </div>

            <!-- Daily Content (8B) -->
            <div class="cc-qsub-panel <?php echo $activeSub === 'daily' ? 'active' : ''; ?>" data-qbody="daily">
                <div class="cc-qprog-card">
                    <div class="cc-qprog-top">
                        <span style="display:inline-flex;align-items:center;gap:7px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#BD0306" stroke-width="2.2"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 10h18M8 2v4M16 2v4"/></svg> Progress Hari ini</span>
                        <span id="dailyProgText"><?php echo $dailyDone; ?> / <?php echo $dailyTotal; ?></span>
                    </div>
                    <div class="cc-qprog-seg" id="dailyProgBar">
                        <?php for ($ci = 0; $ci < max(1, $dailyTotal); $ci++): ?>
                            <span class="cc-qcap <?php echo $ci < $dailyDone ? 'filled' : ''; ?>" style="z-index:<?php echo max(1, $dailyTotal) - $ci; ?>;"></span>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="cc-qitem-list">
                    <?php if (empty($coreHabits)): ?>
                        <div class="cc-wb-card" style="text-align:center;color:#646464;font-size:12px;">Belum ada Daily Quest aktif hari ini.</div>
                    <?php else: foreach ($coreHabits as $h):
                        $isDone = !empty($h['completed_today']);
                        $hKey = (string) ($h['habit_key'] ?? '');
                    ?>
                    <div class="cc-qitem" data-daily-item="<?php echo htmlspecialchars($hKey, ENT_QUOTES, 'UTF-8'); ?>">
                        <span style="flex-shrink:0"><?php echo cc_q_icon_svg((string) ($h['icon_key'] ?? 'people'), 38); ?></span>
                        <div class="cc-qitem-body">
                            <div class="cc-qitem-h"><?php echo htmlspecialchars((string) ($h['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                            <p class="cc-qitem-p"><?php echo htmlspecialchars((string) ($h['subtitle'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                        <div class="cc-qitem-right">
                            <span class="cc-qitem-ratio js-daily-ratio"><?php echo $isDone ? '1 / 1' : '0 / 1'; ?></span>
                            <button type="button" class="cc-qitem-btn js-toggle-daily <?php echo $isDone ? 'done' : ''; ?>" data-habit-key="<?php echo htmlspecialchars($hKey, ENT_QUOTES, 'UTF-8'); ?>" aria-pressed="<?php echo $isDone ? 'true' : 'false'; ?>" aria-label="Tandai <?php echo htmlspecialchars((string) ($h['title'] ?? 'Quest'), ENT_QUOTES, 'UTF-8'); ?>">
                                <svg width="17" height="17" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M5 10.5l3.2 3.2L15 7" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; endif; ?>
                </div>

                <div class="cc-reward-banner">
                    <img class="cc-exp-img" src="<?php echo base_url('dist/img/figma/quest_exp_ticket.png'); ?>" alt="EXP">
                    <div>
                        <div class="cc-reward-h">Daily Reward</div>
                        <div class="cc-reward-exp">+100 EXP</div>
                    </div>
                </div>
            </div>

            <!-- Weekly Content (8C) -->
            <div class="cc-qsub-panel <?php echo $activeSub === 'weekly' ? 'active' : ''; ?>" data-qbody="weekly">
                <div class="cc-qprog-card">
                    <div class="cc-qprog-top">
                        <span style="display:inline-flex;align-items:center;gap:7px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#BD0306" stroke-width="2.2"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 10h18M8 2v4M16 2v4"/></svg> Progress Minggu ini</span>
                        <span id="weeklyProgText"><?php echo $weeklyDone; ?> / <?php echo $weeklyTotal; ?></span>
                    </div>
                    <div class="cc-qprog-seg">
                        <?php for ($wi = 0; $wi < $weeklyTotal; $wi++): ?>
                            <span class="cc-qcap <?php echo $wi < $weeklyDone ? 'filled' : ''; ?>" style="z-index:<?php echo $weeklyTotal - $wi; ?>;"></span>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="cc-qitem-list">
                    <?php if (empty($weeklyTasks)): ?>
                        <div class="cc-wb-card" style="text-align:center;color:#646464;font-size:12px;">Belum ada Weekly Quest aktif.</div>
                    <?php else: foreach ($weeklyTasks as $t):
                        $wDone = ($t['cur'] >= $t['target']);
                    ?>
                    <div class="cc-qitem">
                        <span style="flex-shrink:0"><?php echo cc_q_icon_svg($t['icon'], 38); ?></span>
                        <div class="cc-qitem-body">
                            <div class="cc-qitem-h"><?php echo htmlspecialchars($t['title'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <p class="cc-qitem-p"><?php echo htmlspecialchars($t['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                        <div class="cc-qitem-right">
                            <span class="cc-qitem-ratio"><?php echo (int) min($t['cur'], $t['target']); ?> / <?php echo (int) $t['target']; ?></span>
                            <span class="cc-qitem-btn static <?php echo $wDone ? 'done' : ''; ?>" aria-label="<?php echo $wDone ? 'Selesai' : 'Belum selesai'; ?>">
                                <svg width="17" height="17" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M5 10.5l3.2 3.2L15 7" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; endif; ?>
                </div>

                <div class="cc-reward-banner">
                    <img class="cc-exp-img" src="<?php echo base_url('dist/img/figma/quest_exp_ticket.png'); ?>" alt="EXP">
                    <div>
                        <div class="cc-reward-h">Weekly Reward</div>
                        <div class="cc-reward-exp">+500 EXP</div>
                    </div>
                </div>

                <?php if (!empty($questDetList) || !empty($questDet2List)): ?>
                <details class="cc-legacy-qdetails">
                    <summary>
                        <span>Milestone &amp; Growth Project Missions (<?php echo count($questDetList) + count($questDet2List); ?>)</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#222" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
                    </summary>
                    <?php foreach ($questDetList as $d):
                        $dFulfill = (int) ($d->fulfill ?? 0);
                        $dJml = max(1, (int) ($d->jml_times ?? 1));
                        $dRedeemable = (int) ($d->redeemable ?? 0);
                        $dRedeem = (int) ($d->redeem ?? 0);
                        $dRepeatable = (int) ($d->repeatable ?? 0);
                    ?>
                    <div class="cc-legacy-qitem">
                        <div style="font-size:12.5px;font-weight:700;color:#000;"><?php echo htmlspecialchars((string) ($d->titledet ?? ''), ENT_QUOTES, 'UTF-8'); ?> <span style="color:#BD0306;">(<?php echo $dFulfill; ?>/<?php echo $dJml; ?>)</span></div>
                        <?php if (!empty($d->titledesc)): ?><div style="font-size:11px;color:#555;"><?php echo htmlspecialchars((string) $d->titledesc, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
                        <div class="cc-legacy-qacts">
                            <a class="cc-legacy-qbtn alt" href="<?php echo base_url('quest/detail?id=' . urlencode((string) ($d->idQuestdet ?? ''))); ?>">Detail</a>
                            <?php if ($dFulfill >= $dJml && $dRedeemable === 1 && ($dRedeem <= 0 || ($dRedeem > 0 && $dRepeatable === 1))): ?>
                                <button type="button" class="cc-legacy-qbtn btRedeemPrize" data-id="<?php echo htmlspecialchars((string) ($d->idQuestdet ?? ''), ENT_QUOTES, 'UTF-8'); ?>">Redeem</button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php foreach ($questDet2List as $d):
                        $parentNm = (string) ($d->parentNm ?? '');
                        $parentStats = (string) ($d->parentStats ?? '');
                        $dStats = (string) ($d->stats ?? '');
                        $dReason = (string) ($d->reason ?? '');
                        $dRedeemable = (int) ($d->redeemable ?? 0);
                        $dRedeem = (int) ($d->redeem ?? 0);
                        $dRepeatable = (int) ($d->repeatable ?? 0);
                    ?>
                    <div class="cc-legacy-qitem">
                        <div style="font-size:12.5px;font-weight:700;color:#000;"><?php echo htmlspecialchars((string) ($d->titledet ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php if (!empty($d->titledesc)): ?><div style="font-size:11px;color:#555;"><?php echo htmlspecialchars((string) $d->titledesc, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
                        <div class="cc-legacy-qacts">
                            <a class="cc-legacy-qbtn alt" href="<?php echo base_url('quest/detail?id=' . urlencode((string) ($d->idQuestdet ?? ''))); ?>">Detail</a>
                            <?php if ($parentNm === '' || $parentStats === 'A'): ?>
                                <?php if ($dStats === 'A'): ?>
                                    <span style="font-size:11px;font-weight:700;color:#0D914B;">Completed</span>
                                    <?php if ($dRedeemable === 1 && ($dRedeem <= 0 || ($dRedeem > 0 && $dRepeatable === 1))): ?>
                                        <button type="button" class="cc-legacy-qbtn btRedeemPrize" data-id="<?php echo htmlspecialchars((string) ($d->idQuestdet ?? ''), ENT_QUOTES, 'UTF-8'); ?>">Redeem</button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <?php if ($dStats === '' || $dStats === 'R'): ?>
                                        <a class="cc-legacy-qbtn" href="<?php echo base_url('progress?q=' . urlencode((string) ($d->idQuestdet ?? ''))); ?>">Submit Progress</a>
                                    <?php endif; ?>
                                    <?php if ($dStats === 'R'): ?>
                                        <button type="button" class="cc-legacy-qbtn alt btViewReason" data-reason="<?php echo htmlspecialchars($dReason, ENT_QUOTES, 'UTF-8'); ?>">View Reason</button>
                                    <?php elseif ($dStats === 'P'): ?>
                                        <span style="font-size:11px;font-weight:600;color:#9C6500;">Sedang direview</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php else: ?>
                                <span style="font-size:11px;color:#646464;">Terkunci hingga <?php echo htmlspecialchars($parentNm, ENT_QUOTES, 'UTF-8'); ?> selesai</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </details>
                <?php endif; ?>
            </div>

            <!-- Lifetime Content (8D) -->
            <div class="cc-qsub-panel <?php echo $activeSub === 'lifetime' ? 'active' : ''; ?>" data-qbody="lifetime" style="margin-top:14px;">
                <?php if (empty($lifetimeItems)): ?>
                    <div class="cc-wb-card" style="text-align:center;color:#646464;font-size:12px;">Belum ada Lifetime Quest aktif.</div>
                <?php else: foreach ($lifetimeItems as $li):
                    $curVal = max(0, (int) $li['cur']);
                    $tgtVal = max(1, (int) $li['target']);
                    $pct = min(100, (int) round(($curVal / $tgtVal) * 100));
                ?>
                <a href="<?php echo base_url('growthhub/townhall?tab=medal'); ?>" class="cc-life-card" style="text-decoration:none;color:inherit;">
                    <div class="cc-life-col-left">
                        <div class="cc-life-head-row">
                            <div class="cc-life-meta">
                                <?php echo cc_life_icon_svg($li['icon']); ?>
                                <div style="min-width:0;">
                                    <div class="cc-life-h"><?php echo htmlspecialchars($li['title'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <p class="cc-life-p"><?php echo htmlspecialchars($li['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                                </div>
                            </div>
                            <span class="cc-life-ratio"><?php echo $curVal; ?> / <?php echo $tgtVal; ?></span>
                        </div>
                        <div class="cc-life-track"><div class="cc-life-fill" style="width:<?php echo $pct; ?>%;"></div></div>
                    </div>
                    <div class="cc-life-col-right">
                        <img class="cc-life-shield" src="<?php echo base_url('dist/img/figma/' . $li['shield']); ?>" alt="">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#222222" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                    </div>
                </a>
                <?php endforeach; endif; ?>

                <a href="<?php echo base_url('growthhub/townhall?tab=hof'); ?>" class="cc-reward-banner" style="margin-top:16px;">
                    <img src="<?php echo base_url('dist/img/figma/quest_hof_crown.png'); ?>" alt="Hall of Fame" style="width:86px;height:78px;object-fit:contain;flex-shrink:0;">
                    <div>
                        <div class="cc-reward-h">Hall of Fame</div>
                        <p class="cc-reward-sub">Kumpulkan semua emblem Lifetime Quest dan abadikan pencapaianmu di Hall of Fame</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <?php $cc_active_nav = 'growthhub'; include "includes/cc_bottom_nav.php"; ?>
</main>
</div>
    </div>
</div>

<!-- Shared Footer & Legacy Modals (outside hidden desktop shell so Scan QR modals work on mobile too) -->
<?php include "includes/footer.php"; ?>
<?php include "includes/notify-dialog.php"; ?>
<?php include "includes/reason-dialog.php"; ?>

<script>
(function() {
    var BASE = <?php echo json_encode(base_url()); ?>;

    // Mobile tab switching
    document.querySelectorAll('[data-wbtab]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var target = btn.getAttribute('data-wbtab');
            document.querySelectorAll('[data-wbtab]').forEach(function(b) { b.classList.toggle('active', b === btn); });
            document.querySelectorAll('.cc-wb-panel').forEach(function(p) { p.classList.toggle('active', p.id === 'panel-' + target); });
        });
    });

    document.querySelectorAll('[data-qsub]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var sub = btn.getAttribute('data-qsub');
            document.querySelectorAll('[data-qsub]').forEach(function(b) { b.classList.toggle('active', b === btn); });
            document.querySelectorAll('[id^="qsub-"]').forEach(function(el) { el.classList.toggle('active', el.id === 'qsub-' + sub); });
            document.querySelectorAll('[data-qbody]').forEach(function(el) { el.classList.toggle('active', el.getAttribute('data-qbody') === sub); });
        });
    });

    // Real persisted Daily Quest habit toggle -> POST growthhub/toggle_habit
    function refreshDailyProgress() {
        var dailyBtns = document.querySelectorAll('[data-qbody="daily"] .js-toggle-daily');
        var doneCount = 0;
        dailyBtns.forEach(function(b) { if (b.classList.contains('done')) doneCount++; });
        var txtEl = document.getElementById('dailyProgText');
        if (txtEl) txtEl.textContent = doneCount + ' / ' + dailyBtns.length;
        var segs = document.querySelectorAll('#dailyProgBar .cc-qcap');
        segs.forEach(function(s, i) { s.classList.toggle('filled', i < doneCount); });
    }

    document.querySelectorAll('.js-toggle-daily').forEach(function(btn) {
        btn.addEventListener('click', async function() {
            var key = btn.getAttribute('data-habit-key');
            if (!key || btn.disabled) return;
            btn.disabled = true;
            try {
                var fd = new FormData();
                fd.append('habit_key', key);
                var resp = await fetch(BASE + 'growthhub/toggle_habit', { method: 'POST', body: fd, credentials: 'same-origin' });
                var json = await resp.json();
                if (json && json.ok) {
                    var isDone = Number(json.completed_today) === 1;
                    btn.classList.toggle('done', isDone);
                    btn.setAttribute('aria-pressed', isDone ? 'true' : 'false');
                    var item = btn.closest('.cc-qitem');
                    var ratioEl = item ? item.querySelector('.js-daily-ratio') : null;
                    if (ratioEl) ratioEl.textContent = isDone ? '1 / 1' : '0 / 1';
                    refreshDailyProgress();
                }
            } finally {
                btn.disabled = false;
            }
        });
    });

    // Legacy Desktop + Shared Redeem & Reason handlers
    if (window.jQuery) {
        jQuery(function($) {
            $('body').on('click', '.btRedeemPrize', function() {
                var id = $(this).attr('data-id');
                $.ajax({
                    url: BASE + 'Quest/redeem',
                    type: 'POST',
                    dataType: 'html',
                    data: 'quest=' + encodeURIComponent(id),
                    success: function() {
                        $('#notifyDialog').modal('show');
                    },
                    error: function() {
                        alert('Error when redeem this quest\'s prize !');
                    }
                });
            });

            $('body').on('click', '.btViewReason', function() {
                var reason = $(this).attr('data-reason') || '';
                $('#reasonBox').val(reason);
                $('#reasonDialog').modal('show');
            });

            $('body').on('click', '.cc-desktop-shell .headDiv', function() {
                var target = $(this).attr('data-target');
                var notarget = $(this).attr('data-notarget');
                var button = $(this).attr('data-button');
                if ($('#' + target).is(':visible')) {
                    $('#' + notarget).show();
                    $('#' + button + ' .mission-head').hide();
                } else {
                    $('#' + notarget).hide();
                    $('#' + button + ' .mission-head').show();
                }
                $('#' + target).slideToggle();
                $('#' + button).toggleClass('active');
            });

            function collapseDesktopHeadDivs() {
                $('.cc-desktop-shell .active .headDiv').each(function() {
                    var target = $(this).attr('data-target');
                    var notarget = $(this).attr('data-notarget');
                    var button = $(this).attr('data-button');
                    $('#' + target).hide();
                    $('#' + notarget).show();
                    $('#' + button + ' .mission-head').hide();
                    $('#' + button).removeClass('active');
                });
            }

            $('.cc-desktop-shell a[data-toggle="tab"]').on('shown.bs.tab', collapseDesktopHeadDivs);
            collapseDesktopHeadDivs();
        });
    }
})();
</script>
</body>
</html>
