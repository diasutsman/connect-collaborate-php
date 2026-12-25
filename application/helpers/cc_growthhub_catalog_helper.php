<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Canonical shared catalog & pure normalization helpers for GrowthHub Master Data.
 * Used by both frontend (application/) and backend (backend/application/) so defaults,
 * icon catalogs, metric catalogs, and JSON hydration stay 100% consistent with zero duplication.
 */

if (!function_exists('cc_gh_normalize_slug')) {
    function cc_gh_normalize_slug($rawKey, $fallbackLabel = '', $prefix = '', $maxLen = 32)
    {
        $source = trim((string) $rawKey);
        if ($source === '') {
            $source = trim((string) $fallbackLabel);
        }
        $slug = strtolower($source);
        $slug = preg_replace('/[^a-z0-9]+/', '_', $slug);
        $slug = trim((string) $slug, '_');
        if ($slug === '') {
            $slug = 'item_' . substr(md5($fallbackLabel . microtime(true)), 0, 8);
        }
        if ($prefix !== '' && strpos($slug, $prefix) !== 0) {
            $slug = $prefix . $slug;
        }
        return substr($slug, 0, max(8, (int) $maxLen));
    }
}

if (!function_exists('cc_gh_job_icon_catalog')) {
    function cc_gh_job_icon_catalog()
    {
        return array(
            'shifter'  => 'Petir (Shifter / Speed)',
            'fighter'  => 'Pedang (Fighter / Eksekusi)',
            'sniper'   => 'Target (Sniper / Presisi)',
            'sage'     => 'Buku (Sage / Edukasi)',
            'catalyst' => 'Labu (Catalyst / Kolaborasi)',
            'star'     => 'Bintang (Umum / Rising Star)',
            'crown'    => 'Mahkota (Leader / Elite)',
            'shield'   => 'Perisai (Proteksi / Guardian)',
            'rocket'   => 'Roket (Growth / Akselerasi)',
            'compass'  => 'Kompas (Navigator / Strategi)',
            'trophy'   => 'Piala (Champion / Top Performer)',
            'flame'    => 'Api (Momentum / Energi)',
        );
    }
}

if (!function_exists('cc_gh_build_default_job_perks')) {
    function cc_gh_build_default_job_perks($jobName)
    {
        $label = trim((string) $jobName) ?: 'Advisor';
        return array(
            array('icon' => 'people', 'accent' => '+10% XP', 'text' => 'dari Aktivitas ' . $label, 'badge' => '+5%', 'badge_type' => 'green'),
            array('icon' => 'flame',  'accent' => '+5%',     'text' => 'World Boss Damage',        'badge' => '+5%', 'badge_type' => 'green'),
            array('icon' => 'chat',   'accent' => '',        'text' => 'Buka Skill: ' . $label . ' Mastery', 'badge' => 'New', 'badge_type' => 'red'),
        );
    }
}

if (!function_exists('cc_gh_build_default_job_skills')) {
    function cc_gh_build_default_job_skills($jobName)
    {
        $label = trim((string) $jobName) ?: 'Advisor';
        return array(
            array('icon' => 'handshake', 'name' => $label . ' Connect'),
            array('icon' => 'people',    'name' => $label . ' Momentum'),
            array('icon' => 'target',    'name' => $label . ' Focus'),
        );
    }
}

if (!function_exists('cc_gh_build_default_job_tiers')) {
    function cc_gh_build_default_job_tiers($jobName, $tagline = '')
    {
        $label = trim((string) $jobName) ?: 'Advisor';
        $tag = trim((string) $tagline);
        return array(
            1 => array('Novice ' . $label,    'Memulai perjalanan sebagai ' . $label . '.'),
            2 => array('Field ' . $label,     'Aktif membangun konsistensi harian di lapangan.'),
            3 => array('Growth ' . $label,    'Meningkatkan kualitas hasil dan dampak aktivitas.'),
            4 => array('Strategic ' . $label, $tag !== '' ? $tag : ('Menjalankan strategi ' . $label . ' secara terukur.')),
            5 => array('Master ' . $label,    'Menjadi panutan dan teladan ' . $label . ' di tim.'),
        );
    }
}

if (!function_exists('cc_gh_default_jobs_seed')) {
    function cc_gh_default_jobs_seed()
    {
        $jobs = array(
            array(
                'job_key'     => 'shifter',
                'job_name'    => 'Shifter',
                'tagline'     => 'Adaptif & lincah membangun koneksi baru',
                'description' => 'Fokus membangun momentum harian, prospecting aktif, dan memperluas jaringan nasabah.',
                'icon_key'    => 'shifter',
                'sort_order'  => 1,
                'is_active'   => 1,
                'perks'       => array(
                    array('icon' => 'people', 'accent' => '+10% XP', 'text' => 'dari Outreach', 'badge' => '+5%', 'badge_type' => 'green'),
                    array('icon' => 'flame',  'accent' => '+5%',     'text' => 'World Boss Damage', 'badge' => '+5%', 'badge_type' => 'green'),
                    array('icon' => 'chat',   'accent' => '',        'text' => 'Buka Skill: Rapid Connect', 'badge' => 'New', 'badge_type' => 'red'),
                ),
                'skills'      => array(
                    array('icon' => 'handshake', 'name' => 'Rapid Connect'),
                    array('icon' => 'people',    'name' => 'Network Boost'),
                    array('icon' => 'target',    'name' => 'Follow Up Mastery'),
                ),
                'tiers'       => array(
                    1 => array('Novice Shifter',    'Memulai langkah membangun relasi baru.'),
                    2 => array('Field Shifter',     'Aktif menjangkau prospek di lapangan.'),
                    3 => array('Growth Shifter',    'Mengembangkan koneksi berkualitas konsisten.'),
                    4 => array('Strategic Shifter', 'Membangun jaringan bernilai.'),
                    5 => array('Master Shifter',    'Menciptakan peluang baru'),
                ),
            ),
            array(
                'job_key'     => 'fighter',
                'job_name'    => 'Fighter',
                'tagline'     => 'Tangguh dalam follow-up & eksekusi target',
                'description' => 'Unggul dalam konsistensi appointment, handling objection, dan menjaga disiplin closing.',
                'icon_key'    => 'fighter',
                'sort_order'  => 2,
                'is_active'   => 1,
                'perks'       => array(
                    array('icon' => 'people', 'accent' => '+12% XP', 'text' => 'dari Closing Aktivitas', 'badge' => '+5%', 'badge_type' => 'green'),
                    array('icon' => 'flame',  'accent' => '+10%',    'text' => 'World Boss Damage', 'badge' => '+10%', 'badge_type' => 'green'),
                    array('icon' => 'chat',   'accent' => '',        'text' => 'Buka Skill: Objection Breaker', 'badge' => 'New', 'badge_type' => 'red'),
                ),
                'skills'      => array(
                    array('icon' => 'handshake', 'name' => 'Closing Strike'),
                    array('icon' => 'people',    'name' => 'Pipeline Surge'),
                    array('icon' => 'target',    'name' => 'Deal Focus'),
                ),
                'tiers'       => array(
                    1 => array('Novice Fighter',    'Memulai disiplin eksekusi harian.'),
                    2 => array('Field Fighter',     'Menjaga momentum follow-up prospek.'),
                    3 => array('Growth Fighter',    'Meningkatkan rasio konversi aktivitas.'),
                    4 => array('Vanguard Fighter',  'Menuntaskan pipeline dengan disiplin tinggi.'),
                    5 => array('Champion Fighter',  'Konsisten mencapai target produksi bulanan'),
                ),
            ),
            array(
                'job_key'     => 'sniper',
                'job_name'    => 'Sniper',
                'tagline'     => 'Presisi tinggi dalam analisa & closing',
                'description' => 'Tajam dalam financial check, policy review, dan menyajikan solusi proteksi tepat sasaran.',
                'icon_key'    => 'sniper',
                'sort_order'  => 3,
                'is_active'   => 1,
                'perks'       => array(
                    array('icon' => 'people', 'accent' => '+10% XP', 'text' => 'dari Presentasi & F2F', 'badge' => '+5%', 'badge_type' => 'green'),
                    array('icon' => 'flame',  'accent' => '+8%',     'text' => 'World Boss Damage', 'badge' => '+8%', 'badge_type' => 'green'),
                    array('icon' => 'chat',   'accent' => '',        'text' => 'Buka Skill: Precision Pitch', 'badge' => 'New', 'badge_type' => 'red'),
                ),
                'skills'      => array(
                    array('icon' => 'target',    'name' => 'Precision Pitch'),
                    array('icon' => 'handshake', 'name' => 'High-Value Lock'),
                    array('icon' => 'people',    'name' => 'Warm Referral'),
                ),
                'tiers'       => array(
                    1 => array('Novice Sniper',     'Mempelajari pemetaan prospek potensial.'),
                    2 => array('Field Sniper',      'Menyaring kebutuhan nasabah secara terarah.'),
                    3 => array('Growth Sniper',     'Menyusun solusi tepat sasaran.'),
                    4 => array('Precision Sniper',  'Membidik prospek bernilai tinggi secara tepat.'),
                    5 => array('Master Sniper',     'Konversi tinggi dari setiap presentasi'),
                ),
            ),
            array(
                'job_key'     => 'sage',
                'job_name'    => 'Sage',
                'tagline'     => 'Bijak membimbing nasabah & tim',
                'description' => 'Kuat dalam edukasi finansial, refleksi diri, dan menjadi mentor bagi rekan advisor.',
                'icon_key'    => 'sage',
                'sort_order'  => 4,
                'is_active'   => 1,
                'perks'       => array(
                    array('icon' => 'people', 'accent' => '+15% XP', 'text' => 'dari Learning & AI Reflection', 'badge' => '+5%', 'badge_type' => 'green'),
                    array('icon' => 'flame',  'accent' => '+5%',     'text' => 'World Boss Damage', 'badge' => '+5%', 'badge_type' => 'green'),
                    array('icon' => 'chat',   'accent' => '',        'text' => 'Buka Skill: Deep Consultation', 'badge' => 'New', 'badge_type' => 'red'),
                ),
                'skills'      => array(
                    array('icon' => 'handshake', 'name' => 'Financial Clarity'),
                    array('icon' => 'target',    'name' => 'Policy Insight'),
                    array('icon' => 'people',    'name' => 'Mentor Aura'),
                ),
                'tiers'       => array(
                    1 => array('Novice Sage',       'Membangun fondasi literasi finansial.'),
                    2 => array('Field Sage',        'Berbagi edukasi proteksi ke sekitar.'),
                    3 => array('Growth Sage',       'Menjadi pendamping finansial terpercaya.'),
                    4 => array('Wise Sage',         'Mengedukasi nasabah dengan wawasan finansial.'),
                    5 => array('Grand Sage',        'Menjadi rujukan perencanaan finansial utama'),
                ),
            ),
            array(
                'job_key'     => 'catalyst',
                'job_name'    => 'Catalyst',
                'tagline'     => 'Penggerak kolaborasi & pertumbuhan leader',
                'description' => 'Mengakselerasi pertumbuhan komunitas, referral, dan pencapaian target bersama.',
                'icon_key'    => 'catalyst',
                'sort_order'  => 5,
                'is_active'   => 1,
                'perks'       => array(
                    array('icon' => 'people', 'accent' => '+10% XP', 'text' => 'dari Team & Referral', 'badge' => '+5%', 'badge_type' => 'green'),
                    array('icon' => 'flame',  'accent' => '+7%',     'text' => 'World Boss Damage', 'badge' => '+7%', 'badge_type' => 'green'),
                    array('icon' => 'chat',   'accent' => '',        'text' => 'Buka Skill: Momentum Spark', 'badge' => 'New', 'badge_type' => 'red'),
                ),
                'skills'      => array(
                    array('icon' => 'people',    'name' => 'Momentum Spark'),
                    array('icon' => 'handshake', 'name' => 'Team Synergy'),
                    array('icon' => 'target',    'name' => 'Leader Magnet'),
                ),
                'tiers'       => array(
                    1 => array('Novice Catalyst',   'Menyalakan semangat kolaborasi tim.'),
                    2 => array('Field Catalyst',    'Mengajak rekan bertumbuh bersama.'),
                    3 => array('Growth Catalyst',   'Mendorong budaya konsistensi di unit.'),
                    4 => array('Adept Catalyst',    'Menggerakkan momentum tim dan kolaborasi.'),
                    5 => array('Master Catalyst',   'Melahirkan leader baru di komunitas'),
                ),
            ),
        );

        $out = array();
        foreach ($jobs as $j) {
            $out[] = array(
                'job_key'     => $j['job_key'],
                'job_name'    => $j['job_name'],
                'tagline'     => $j['tagline'],
                'description' => $j['description'],
                'icon_key'    => $j['icon_key'],
                'perks_json'  => json_encode($j['perks'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'skills_json' => json_encode($j['skills'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'tiers_json'  => json_encode($j['tiers'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'sort_order'  => $j['sort_order'],
                'is_active'   => $j['is_active'],
            );
        }
        return $out;
    }
}

if (!function_exists('cc_gh_hydrate_job_entry')) {
    function cc_gh_hydrate_job_entry(array $row, $jobLevel = 1)
    {
        $lv = max(1, min(5, (int) $jobLevel));
        $nextLv = min(5, $lv + 1);
        $sk1Lv = 'Lv.' . min(5, max(1, (int) ceil($lv * 0.75)));
        $sk2Lv = 'Lv.' . min(5, max(1, (int) floor(($lv + 1) / 2)));

        $jobKey = strtolower(trim((string) ($row['job_key'] ?? '')));
        $jobName = trim((string) ($row['job_name'] ?? '')) ?: ucfirst($jobKey);
        $tagline = trim((string) ($row['tagline'] ?? ''));
        $desc = trim((string) ($row['description'] ?? ''));
        $iconKey = strtolower(trim((string) ($row['icon_key'] ?? '')));
        $iconCatalog = cc_gh_job_icon_catalog();
        if ($iconKey === '' || !isset($iconCatalog[$iconKey])) {
            $iconKey = isset($iconCatalog[$jobKey]) ? $jobKey : 'star';
        }

        // Perks
        $perksRaw = json_decode((string) ($row['perks_json'] ?? ''), true);
        $perks = array();
        if (is_array($perksRaw)) {
            foreach ($perksRaw as $pk) {
                if (!is_array($pk)) {
                    continue;
                }
                $txt = trim((string) ($pk['text'] ?? ''));
                $acc = trim((string) ($pk['accent'] ?? ''));
                if ($txt === '' && $acc === '') {
                    continue;
                }
                $pIcon = strtolower(trim((string) ($pk['icon'] ?? 'people')));
                if (!in_array($pIcon, array('people', 'flame', 'chat', 'network'), true)) {
                    $pIcon = 'people';
                }
                $bType = strtolower(trim((string) ($pk['badge_type'] ?? 'green')));
                if (!in_array($bType, array('green', 'red'), true)) {
                    $bType = 'green';
                }
                $perks[] = array(
                    'icon'       => $pIcon,
                    'accent'     => $acc,
                    'text'       => $txt,
                    'badge'      => trim((string) ($pk['badge'] ?? ($bType === 'red' ? 'New' : '+5%'))),
                    'badge_type' => $bType,
                );
            }
        }
        if (empty($perks)) {
            $perks = cc_gh_build_default_job_perks($jobName);
        }

        $evoPerks = array();
        foreach ($perks as $idx => $pk) {
            $ep = $pk;
            if ($idx === count($perks) - 1 && ($ep['icon'] ?? '') === 'chat') {
                $ep['icon'] = 'network';
            }
            $evoPerks[] = $ep;
        }

        // Skills
        $skillsRaw = json_decode((string) ($row['skills_json'] ?? ''), true);
        $skills = array();
        if (is_array($skillsRaw)) {
            foreach ($skillsRaw as $idx => $sk) {
                if (!is_array($sk)) {
                    continue;
                }
                $sName = trim((string) ($sk['name'] ?? ''));
                if ($sName === '') {
                    continue;
                }
                $sIcon = strtolower(trim((string) ($sk['icon'] ?? 'handshake')));
                if (!in_array($sIcon, array('handshake', 'people', 'target'), true)) {
                    $sIcon = 'handshake';
                }
                $skills[] = array(
                    'icon' => $sIcon,
                    'name' => $sName,
                    'lv'   => ($idx === 0) ? $sk1Lv : $sk2Lv,
                );
            }
        }
        if (empty($skills)) {
            $defSk = cc_gh_build_default_job_skills($jobName);
            foreach ($defSk as $idx => $sk) {
                $sk['lv'] = ($idx === 0) ? $sk1Lv : $sk2Lv;
                $skills[] = $sk;
            }
        }

        // 5 Evolution Tiers
        $tiersRaw = json_decode((string) ($row['tiers_json'] ?? ''), true);
        $defTiers = cc_gh_build_default_job_tiers($jobName, $tagline);
        $tiers = array();
        for ($ti = 1; $ti <= 5; $ti++) {
            $tRow = null;
            if (is_array($tiersRaw)) {
                if (isset($tiersRaw[$ti]) && is_array($tiersRaw[$ti])) {
                    $tRow = $tiersRaw[$ti];
                } elseif (isset($tiersRaw[(string) $ti]) && is_array($tiersRaw[(string) $ti])) {
                    $tRow = $tiersRaw[(string) $ti];
                }
            }
            $tTitle = is_array($tRow) ? trim((string) ($tRow[0] ?? ($tRow['title'] ?? ''))) : '';
            $tDesc = is_array($tRow) ? trim((string) ($tRow[1] ?? ($tRow['desc'] ?? ''))) : '';
            $tiers[$ti] = array(
                $tTitle !== '' ? $tTitle : $defTiers[$ti][0],
                $tDesc !== '' ? $tDesc : $defTiers[$ti][1],
            );
        }

        $curTier = $tiers[$lv];
        $nextTier = $tiers[$nextLv];

        return array(
            'id'          => (int) ($row['id'] ?? 0),
            'key'         => $jobKey,
            'name'        => $jobName,
            'subtitle'    => $tagline,
            'description' => $desc,
            'icon_key'    => $iconKey,
            'sort_order'  => (int) ($row['sort_order'] ?? 99),
            'is_active'   => (int) ($row['is_active'] ?? 1),
            'perks'       => $perks,
            'evo_perks'   => $evoPerks,
            'skills'      => $skills,
            'tiers'       => $tiers,
            'evo_name'    => 'Lv.' . $lv . ' ' . $curTier[0],
            'evo_desc'    => $curTier[1],
            'next_name'   => 'Lv.' . $nextLv . ' ' . $nextTier[0],
            'next_desc'   => $nextTier[1],
        );
    }
}

/* ======================== MASTER QUESTS (WEEKLY & LIFETIME) ======================== */

if (!function_exists('cc_gh_quest_metric_catalog')) {
    function cc_gh_quest_metric_catalog()
    {
        return array(
            'say_hi'           => array('label' => 'Weekly: Say Hi / Koneksi Baru',            'scope' => 'weekly'),
            'learning'         => array('label' => 'Learning / Training / Quest',               'scope' => 'both'),
            'conversation'     => array('label' => 'Conversation / Progress Aktivitas',         'scope' => 'both'),
            'prospecting'      => array('label' => 'Weekly: Prospecting / Polis / Checkfin',    'scope' => 'weekly'),
            'reflection'       => array('label' => 'AI Reflection / Connect AI Chat',           'scope' => 'both'),
            'outreach'         => array('label' => 'Lifetime: Total Outreach (Prospek+Ref)',    'scope' => 'lifetime'),
            'business_builder' => array('label' => 'Lifetime: Aktivitas Bisnis (Polis/Nasabah)','scope' => 'lifetime'),
        );
    }
}

if (!function_exists('cc_gh_quest_icon_catalog')) {
    function cc_gh_quest_icon_catalog()
    {
        return array(
            'people'    => 'People (Outreach / Koneksi)',
            'book'      => 'Book (Learning / Training)',
            'chat'      => 'Chat (Conversation)',
            'flag'      => 'Flag (Prospecting / Aktivitas)',
            'robot'     => 'Robot (Connect AI / Refleksi)',
            'briefcase' => 'Briefcase (Business Builder)',
        );
    }
}

if (!function_exists('cc_gh_quest_shield_catalog')) {
    function cc_gh_quest_shield_catalog()
    {
        return array(
            'shield_01_bronze_people.png'    => 'Shield 1 - Bronze People',
            'shield_02_silver_people.png'    => 'Shield 2 - Silver People',
            'shield_03_gold_people.png'      => 'Shield 3 - Gold People',
            'shield_04_bronze_chat.png'      => 'Shield 4 - Bronze Chat',
            'shield_05_silver_book.png'      => 'Shield 5 - Silver Book',
            'shield_06_gold_briefcase.png'   => 'Shield 6 - Gold Briefcase',
        );
    }
}

if (!function_exists('cc_gh_default_quests_seed')) {
    function cc_gh_default_quests_seed()
    {
        return array(
            array('quest_key' => 'weekly_new_connection',    'quest_type' => 'weekly',   'title' => 'New Connection',              'description' => 'Tambah minimal 15 orang baru',                              'metric_key' => 'say_hi',           'target_value' => 15,  'icon_key' => 'people',    'shield_img' => '',                            'sort_order' => 1, 'is_active' => 1),
            array('quest_key' => 'weekly_learning',          'quest_type' => 'weekly',   'title' => 'Learning',                    'description' => 'Selesaikan minimal 2 sesi training atau reading',           'metric_key' => 'learning',         'target_value' => 2,   'icon_key' => 'book',      'shield_img' => '',                            'sort_order' => 2, 'is_active' => 1),
            array('quest_key' => 'weekly_conversation',      'quest_type' => 'weekly',   'title' => 'Quality Conversation',        'description' => 'Lakukan minimal 5 percakapan berkualitas (30-60menit)',     'metric_key' => 'conversation',     'target_value' => 5,   'icon_key' => 'chat',      'shield_img' => '',                            'sort_order' => 3, 'is_active' => 1),
            array('quest_key' => 'weekly_prospecting',       'quest_type' => 'weekly',   'title' => 'Activity / Prospecting',      'description' => 'Lakukan minimal 2 aktivitas (meeting / presentasi / F2F)',  'metric_key' => 'prospecting',      'target_value' => 2,   'icon_key' => 'flag',      'shield_img' => '',                            'sort_order' => 4, 'is_active' => 1),
            array('quest_key' => 'weekly_ai_reflect',        'quest_type' => 'weekly',   'title' => 'Tell Your Day to Connect AI', 'description' => 'Ceritakan hari lo, refleksi dan rencana berikutnya',        'metric_key' => 'reflection',       'target_value' => 5,   'icon_key' => 'robot',     'shield_img' => '',                            'sort_order' => 5, 'is_active' => 1),
            array('quest_key' => 'life_outreach_master',     'quest_type' => 'lifetime', 'title' => 'Outreach Master',             'description' => 'Lakukan total 100 Outreach',                                'metric_key' => 'outreach',         'target_value' => 100, 'icon_key' => 'people',    'shield_img' => 'shield_01_bronze_people.png', 'sort_order' => 1, 'is_active' => 1),
            array('quest_key' => 'life_outreach_elite',      'quest_type' => 'lifetime', 'title' => 'Outreach Elite',              'description' => 'Lakukan total 200 Outreach',                                'metric_key' => 'outreach',         'target_value' => 200, 'icon_key' => 'people',    'shield_img' => 'shield_02_silver_people.png', 'sort_order' => 2, 'is_active' => 1),
            array('quest_key' => 'life_outreach_legend',     'quest_type' => 'lifetime', 'title' => 'Outreach Legend',             'description' => 'Lakukan total 500 Outreach',                                'metric_key' => 'outreach',         'target_value' => 500, 'icon_key' => 'people',    'shield_img' => 'shield_03_gold_people.png',   'sort_order' => 3, 'is_active' => 1),
            array('quest_key' => 'life_conversation_master', 'quest_type' => 'lifetime', 'title' => 'Conversation Master',         'description' => 'Total 100 Conversation',                                    'metric_key' => 'conversation',     'target_value' => 100, 'icon_key' => 'chat',      'shield_img' => 'shield_04_bronze_chat.png',   'sort_order' => 4, 'is_active' => 1),
            array('quest_key' => 'life_learning_master',     'quest_type' => 'lifetime', 'title' => 'Learning Master',             'description' => 'Total 100 hari learning',                                   'metric_key' => 'learning',         'target_value' => 100, 'icon_key' => 'book',      'shield_img' => 'shield_05_silver_book.png',   'sort_order' => 5, 'is_active' => 1),
            array('quest_key' => 'life_business_builder',    'quest_type' => 'lifetime', 'title' => 'Business Builder',            'description' => 'Total 50 aktivitas bisnis (meeting / presentasi / policy)', 'metric_key' => 'business_builder', 'target_value' => 50,  'icon_key' => 'briefcase', 'shield_img' => 'shield_06_gold_briefcase.png','sort_order' => 6, 'is_active' => 1),
        );
    }
}

/* ======================== MASTER MEDALS (TOWN HALL) ======================== */

if (!function_exists('cc_gh_medal_metric_catalog')) {
    function cc_gh_medal_metric_catalog()
    {
        return array(
            'joined_early'      => 'Member Awal (Early Member)',
            'referrals'         => 'Jumlah Referral',
            'api_million'       => 'Total API (dalam Juta Rp)',
            'partners'          => 'Jumlah Tim / Partner',
            'outreach'          => 'Total Outreach (Prospek + Ref + Say Hi)',
            'conversation'      => 'Total Conversation / Progress',
            'learning'          => 'Total Learning (Absen + Quest + Habit)',
            'total_xp'          => 'Total XP GrowthHub',
            'team_builder'      => 'Total Team Builder (Ref + Partner)',
            'approved_progress' => 'Progress Disetujui (Approved)',
            'attendance'        => 'Total Kehadiran Event',
            'client_protector'  => 'Client Protector (Polis + Checkfin + Nasabah)',
            'quests_completed'  => 'Total Quest Diselesaikan',
            'active_days'       => 'Jumlah Hari Aktif Konsisten',
            'nasabah'           => 'Total Nasabah Closing',
            'ai_reflection'     => 'Total Refleksi Connect AI',
        );
    }
}

if (!function_exists('cc_gh_medal_image_catalog')) {
    function cc_gh_medal_image_catalog()
    {
        return array(
            'medal_01_founding_father.png'     => '01 - Founding Father',
            'medal_02_top_recruiter.png'       => '02 - Top Recruiter',
            'medal_03_top_producer.png'        => '03 - Top Producer',
            'medal_04_top_leader.png'          => '04 - Top Leader',
            'medal_05_outreach_master.png'     => '05 - Outreach Master',
            'medal_06_conversation_master.png' => '06 - Conversation Master',
            'medal_07_learning_champion.png'   => '07 - Learning Champion',
            'medal_08_growth_driver.png'       => '08 - Growth Driver',
            'medal_09_team_builder.png'        => '09 - Team Builder',
            'medal_10_mentor_excellence.png'   => '10 - Mentor Excellence',
            'medal_11_event_champion.png'      => '11 - Event Champion',
            'medal_12_client_protector.png'    => '12 - Client Protector',
            'medal_13_community_impact.png'    => '13 - Community Impact',
            'medal_14_consistency_hero.png'    => '14 - Consistency Hero',
            'medal_15_legacy_builder.png'      => '15 - Legacy Builder',
            'medal_16_vision_bearer.png'       => '16 - Vision Bearer',
        );
    }
}

if (!function_exists('cc_gh_default_medals_seed')) {
    function cc_gh_default_medals_seed()
    {
        return array(
            array('medal_key' => 'founding_father',     'name_line1' => 'Founding',     'name_line2' => 'Father',     'metric_key' => 'joined_early',      'target_value' => 1,    'unit_label' => 'Early Member', 'img_file' => 'medal_01_founding_father.png',     'sort_order' => 1,  'is_active' => 1),
            array('medal_key' => 'top_recruiter',       'name_line1' => 'Top',          'name_line2' => 'Recruiter',  'metric_key' => 'referrals',         'target_value' => 3,    'unit_label' => 'Ref',          'img_file' => 'medal_02_top_recruiter.png',       'sort_order' => 2,  'is_active' => 1),
            array('medal_key' => 'top_producer',        'name_line1' => 'Top',          'name_line2' => 'Producer',   'metric_key' => 'api_million',       'target_value' => 100,  'unit_label' => 'Jt',           'img_file' => 'medal_03_top_producer.png',        'sort_order' => 3,  'is_active' => 1),
            array('medal_key' => 'top_leader',          'name_line1' => 'Top',          'name_line2' => 'Leader',     'metric_key' => 'partners',          'target_value' => 3,    'unit_label' => 'Tim',          'img_file' => 'medal_04_top_leader.png',          'sort_order' => 4,  'is_active' => 1),
            array('medal_key' => 'outreach_master',     'name_line1' => 'Outreach',     'name_line2' => 'Master',     'metric_key' => 'outreach',          'target_value' => 50,   'unit_label' => '',             'img_file' => 'medal_05_outreach_master.png',     'sort_order' => 5,  'is_active' => 1),
            array('medal_key' => 'conversation_master', 'name_line1' => 'Conversation', 'name_line2' => 'Master',     'metric_key' => 'conversation',      'target_value' => 20,   'unit_label' => '',             'img_file' => 'medal_06_conversation_master.png', 'sort_order' => 6,  'is_active' => 1),
            array('medal_key' => 'learning_champion',   'name_line1' => 'Learning',     'name_line2' => 'Champion',   'metric_key' => 'learning',          'target_value' => 20,   'unit_label' => '',             'img_file' => 'medal_07_learning_champion.png',   'sort_order' => 7,  'is_active' => 1),
            array('medal_key' => 'growth_driver',       'name_line1' => 'Growth',       'name_line2' => 'Driver',     'metric_key' => 'total_xp',          'target_value' => 3000, 'unit_label' => 'XP',           'img_file' => 'medal_08_growth_driver.png',       'sort_order' => 8,  'is_active' => 1),
            array('medal_key' => 'team_builder',        'name_line1' => 'Team',         'name_line2' => 'Builder',    'metric_key' => 'team_builder',      'target_value' => 5,    'unit_label' => '',             'img_file' => 'medal_09_team_builder.png',        'sort_order' => 9,  'is_active' => 1),
            array('medal_key' => 'mentor_excellence',   'name_line1' => 'Mentor',       'name_line2' => 'Excellence', 'metric_key' => 'approved_progress', 'target_value' => 10,   'unit_label' => '',             'img_file' => 'medal_10_mentor_excellence.png',   'sort_order' => 10, 'is_active' => 1),
            array('medal_key' => 'event_champion',      'name_line1' => 'Event',        'name_line2' => 'Champion',   'metric_key' => 'attendance',        'target_value' => 15,   'unit_label' => '',             'img_file' => 'medal_11_event_champion.png',      'sort_order' => 11, 'is_active' => 1),
            array('medal_key' => 'client_protector',    'name_line1' => 'Client',       'name_line2' => 'Protector',  'metric_key' => 'client_protector',  'target_value' => 5,    'unit_label' => '',             'img_file' => 'medal_12_client_protector.png',    'sort_order' => 12, 'is_active' => 1),
            array('medal_key' => 'community_impact',    'name_line1' => 'Community',    'name_line2' => 'Impact',     'metric_key' => 'quests_completed',  'target_value' => 10,   'unit_label' => '',             'img_file' => 'medal_13_community_impact.png',    'sort_order' => 13, 'is_active' => 1),
            array('medal_key' => 'consistency_hero',    'name_line1' => 'Consistency',  'name_line2' => 'Hero',       'metric_key' => 'active_days',       'target_value' => 14,   'unit_label' => 'hr',           'img_file' => 'medal_14_consistency_hero.png',    'sort_order' => 14, 'is_active' => 1),
            array('medal_key' => 'legacy_builder',      'name_line1' => 'Legacy',       'name_line2' => 'Builder',    'metric_key' => 'nasabah',           'target_value' => 25,   'unit_label' => '',             'img_file' => 'medal_15_legacy_builder.png',      'sort_order' => 15, 'is_active' => 1),
            array('medal_key' => 'vision_bearer',       'name_line1' => 'Vision',       'name_line2' => 'Bearer',     'metric_key' => 'ai_reflection',     'target_value' => 10,   'unit_label' => '',             'img_file' => 'medal_16_vision_bearer.png',       'sort_order' => 16, 'is_active' => 1),
        );
    }
}

/* ======================== MASTER TRY ME SKILLS ======================== */

if (!function_exists('cc_gh_default_tryme_skills_seed')) {
    function cc_gh_default_tryme_skills_seed()
    {
        return array(
            array('skill_key' => 'approaching',         'skill_name' => 'Approaching',         'description' => 'Membuka percakapan & menggali kebutuhan',           'show_in_quickdrill' => 1, 'show_in_custom' => 1, 'sort_order' => 1, 'is_active' => 1),
            array('skill_key' => 'presentasi_ide',      'skill_name' => 'Presentasi Ide',      'description' => 'Menyampaikan solusi & value',                       'show_in_quickdrill' => 1, 'show_in_custom' => 1, 'sort_order' => 2, 'is_active' => 1),
            array('skill_key' => 'handling_objection',  'skill_name' => 'Handling Objection',  'description' => 'Menangani keberatan dengan tepat',                  'show_in_quickdrill' => 1, 'show_in_custom' => 1, 'sort_order' => 3, 'is_active' => 1),
            array('skill_key' => 'closing',             'skill_name' => 'Closing',             'description' => 'Mendorong keputusan & komitmen',                    'show_in_quickdrill' => 1, 'show_in_custom' => 1, 'sort_order' => 4, 'is_active' => 1),
            array('skill_key' => 'leadership_coaching', 'skill_name' => 'Leadership Coaching', 'description' => 'Coaching agent, bangun mindset & performa tim',     'show_in_quickdrill' => 0, 'show_in_custom' => 0, 'sort_order' => 5, 'is_active' => 1),
        );
    }
}
