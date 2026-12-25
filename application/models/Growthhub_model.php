<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Growthhub_model extends CI_Model
{
    private const XP_PER_LEVEL = 1000;
    private const WORLD_BOSS_TARGET = 25000;
    private $masterSettingsCache = null;
    private $triggerProgressCache = array();

    public static function trigger_catalog()
    {
        return array(
            'manual' => array(
                'label'       => 'Manual (Checklist Sendiri Tanpa Validasi)',
                'short'       => 'Manual',
                'default_url' => '',
            ),
            'tryme_any' => array(
                'label'       => 'Otomatis: Selesaikan Studi Kasus di Try Me',
                'short'       => 'Auto · Try Me',
                'default_url' => 'tryme',
            ),
            'project100_prospect' => array(
                'label'       => 'Otomatis: Tambah Nama Baru di Project 100',
                'short'       => 'Auto · Project 100',
                'default_url' => 'productivity/add_prospect',
            ),
            'connect_ai_chat' => array(
                'label'       => 'Otomatis: Chat / Refleksi dengan Connect AI',
                'short'       => 'Auto · Connect AI',
                'default_url' => 'home',
            ),
            'polis_review' => array(
                'label'       => 'Otomatis: Submit Policy Review',
                'short'       => 'Auto · Policy Review',
                'default_url' => 'polis',
            ),
            'checkfin_review' => array(
                'label'       => 'Otomatis: Submit Financial Check',
                'short'       => 'Auto · Financial Check',
                'default_url' => 'checkfin',
            ),
            'referral_add' => array(
                'label'       => 'Otomatis: Tambah Referral Baru',
                'short'       => 'Auto · Referral',
                'default_url' => 'referral',
            ),
        );
    }

    public static function normalize_trigger_type($raw)
    {
        $key = strtolower(trim((string) $raw));
        $cat = self::trigger_catalog();
        return isset($cat[$key]) ? $key : 'manual';
    }

    public static function resolve_action_url($triggerType, $customUrl = '')
    {
        $clean = ltrim(trim((string) $customUrl), '/');
        if ($clean !== '' && strpos($clean, '..') === false && stripos($clean, 'javascript:') !== 0) {
            return $clean;
        }
        $cat = self::trigger_catalog();
        $tk = self::normalize_trigger_type($triggerType);
        return isset($cat[$tk]['default_url']) ? (string) $cat[$tk]['default_url'] : '';
    }

    public static function build_auto_done_message($triggerType, $targetCount = 1, $habitTitle = '')
    {
        $tk = self::normalize_trigger_type($triggerType);
        $target = max(1, (int) $targetCount);
        if ($tk === 'project100_prospect') {
            return $target > 1
                ? ('Tugas hari ini sudah selesai! Kamu sudah menambahkan ' . $target . ' nama prospek baru di Project 100.')
                : 'Tugas hari ini sudah selesai! Kamu sudah menambahkan 1 nama prospek baru di Project 100.';
        }
        if ($tk === 'tryme_any') {
            return $target > 1
                ? ('Tugas hari ini sudah selesai! Kamu sudah menyelesaikan ' . $target . ' studi kasus di Try Me.')
                : 'Tugas hari ini sudah selesai! Kamu sudah menyelesaikan 1 studi kasus di Try Me.';
        }
        if ($tk === 'connect_ai_chat') {
            return 'Tugas hari ini sudah selesai! Sesi refleksi dengan Connect AI hari ini sudah tercatat.';
        }
        if ($tk === 'polis_review') {
            return 'Tugas hari ini sudah selesai! Policy Review hari ini sudah tercatat.';
        }
        if ($tk === 'checkfin_review') {
            return 'Tugas hari ini sudah selesai! Financial Check hari ini sudah tercatat.';
        }
        if ($tk === 'referral_add') {
            return 'Tugas hari ini sudah selesai! Referral baru hari ini sudah tercatat.';
        }
        $cleanTitle = trim((string) $habitTitle);
        return $cleanTitle !== ''
            ? ('Tugas "' . $cleanTitle . '" hari ini sudah selesai!')
            : 'Tugas hari ini sudah selesai!';
    }

    public function get_master_jobs_map()
    {
        if (!$this->db->table_exists('cc_growthhub_master_jobs')) {
            return array();
        }
        $rows = $this->db->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('cc_growthhub_master_jobs')->result_array();
        $map = array();
        foreach ($rows as $r) {
            $k = strtolower(trim((string) ($r['job_key'] ?? '')));
            if ($k !== '') {
                $map[$k] = $r;
            }
        }
        return $map;
    }

    public function get_active_master_jobs()
    {
        if (!$this->db->table_exists('cc_growthhub_master_jobs')) {
            return array();
        }
        return $this->db->where('is_active', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('cc_growthhub_master_jobs')
            ->result_array();
    }

    public function get_default_job_key()
    {
        $jobs = $this->get_master_jobs_map();
        foreach ($jobs as $k => $row) {
            if ((int) ($row['is_active'] ?? 1) === 1) {
                return $k;
            }
        }
        foreach ($jobs as $k => $_) {
            return $k;
        }
        return 'shifter';
    }

    public function get_master_quests_by_type($type = null)
    {
        if (!$this->db->table_exists('cc_growthhub_master_quests')) {
            return array();
        }
        $this->db->where('is_active', 1);
        if ($type !== null && $type !== '') {
            $this->db->where('quest_type', strtolower((string) $type));
        }
        return $this->db->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('cc_growthhub_master_quests')
            ->result_array();
    }

    public function get_master_tryme_skills()
    {
        if (!$this->db->table_exists('cc_growthhub_master_tryme_skills')) {
            return array();
        }
        return $this->db->where('is_active', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('cc_growthhub_master_tryme_skills')
            ->result_array();
    }

    private function adjust_user_xp_bonus($userID, $delta)
    {
        $userID = (int) $userID;
        $delta = (int) $delta;
        if ($delta === 0) {
            return;
        }
        $row = $this->db->where('userID', $userID)->get('cc_growthhub_profile')->row_array();
        if (!is_array($row)) {
            $initBonus = max(0, $delta);
            $defJob = $this->get_default_job_key();
            $this->db->query(
                "INSERT IGNORE INTO cc_growthhub_profile (userID, job_key, job_level, xp_bonus) VALUES (?, ?, 1, ?)",
                array($userID, $defJob, $initBonus)
            );
            return;
        }
        $nextBonus = max(0, (int) ($row['xp_bonus'] ?? 0) + $delta);
        $this->db->where('userID', $userID)->update('cc_growthhub_profile', array('xp_bonus' => $nextBonus));
    }

    public function get_custom_habit_count($userID)
    {
        $userID = (int) $userID;
        $this->ensure_user_habits_initialized($userID);
        return (int) $this->db->where('userID', $userID)->where('is_custom', 1)->count_all_results('cc_growthhub_habits');
    }

    public function get_master_settings()
    {
        if (is_array($this->masterSettingsCache)) {
            return $this->masterSettingsCache;
        }
        $defaults = array(
            'xp_per_level'        => self::XP_PER_LEVEL,
            'world_boss_target'   => self::WORLD_BOSS_TARGET,
            'world_boss_title'    => 'THE FOG',
            'world_boss_subtitle' => 'Kolaborasi tim untuk mencapai target bersama bulan ini.',
            'habit_core_xp'       => 25,
            'habit_custom_xp'     => 15,
            'max_custom_habits'   => 10,
            'evo_target_lv1'      => 30,
            'evo_target_lv2'      => 60,
            'evo_target_lv3'      => 100,
            'evo_target_lv4'      => 150,
            'evo_target_lv5'      => 150,
            'wb_dmg_say_hi'       => 10,
            'wb_dmg_conv'         => 30,
            'wb_dmg_learn'        => 50,
            'wb_dmg_prosp'        => 100,
            'wb_dmg_ai'           => 50,
        );
        if ($this->db->table_exists('cc_growthhub_settings')) {
            $row = $this->db->order_by('id', 'ASC')->limit(1)->get('cc_growthhub_settings')->row_array();
            if (is_array($row)) {
                $defaults['xp_per_level'] = max(100, (int) ($row['xp_per_level'] ?? self::XP_PER_LEVEL));
                $defaults['world_boss_target'] = max(100, (int) ($row['world_boss_target'] ?? self::WORLD_BOSS_TARGET));
                $wbTitle = trim((string) ($row['world_boss_title'] ?? ''));
                if ($wbTitle !== '') {
                    $defaults['world_boss_title'] = $wbTitle;
                }
                $defaults['world_boss_subtitle'] = (string) ($row['world_boss_subtitle'] ?? $defaults['world_boss_subtitle']);
                $defaults['habit_core_xp'] = max(0, (int) ($row['habit_core_xp'] ?? 25));
                $defaults['habit_custom_xp'] = max(0, (int) ($row['habit_custom_xp'] ?? 15));
                $defaults['max_custom_habits'] = max(1, (int) ($row['max_custom_habits'] ?? 10));
                foreach (array('evo_target_lv1', 'evo_target_lv2', 'evo_target_lv3', 'evo_target_lv4', 'evo_target_lv5') as $ef) {
                    if (isset($row[$ef])) {
                        $defaults[$ef] = max(1, (int) $row[$ef]);
                    }
                }
                foreach (array('wb_dmg_say_hi', 'wb_dmg_conv', 'wb_dmg_learn', 'wb_dmg_prosp', 'wb_dmg_ai') as $wf) {
                    if (isset($row[$wf])) {
                        $defaults[$wf] = max(0, (int) $row[$wf]);
                    }
                }
            }
        }
        $this->masterSettingsCache = $defaults;
        return $defaults;
    }

    public function __construct()
    {
        parent::__construct();
        if (!function_exists('cc_gh_default_jobs_seed')) {
            $helperPath = APPPATH . 'helpers/cc_growthhub_catalog_helper.php';
            if (is_file($helperPath)) {
                require_once $helperPath;
            }
        }
        $this->ensure_state_tables();
    }

    private function ensure_state_tables()
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `cc_growthhub_habits` (
                `id` INT NOT NULL AUTO_INCREMENT,
                `userID` BIGINT NOT NULL,
                `habit_key` VARCHAR(64) NOT NULL,
                `title` VARCHAR(120) NOT NULL,
                `subtitle` VARCHAR(200) DEFAULT '',
                `is_custom` TINYINT(1) NOT NULL DEFAULT 0,
                `icon_key` VARCHAR(40) DEFAULT 'leaf',
                `week_mask` VARCHAR(16) DEFAULT '0000000',
                `completed_today` TINYINT(1) NOT NULL DEFAULT 0,
                `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_user_habit` (`userID`, `habit_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `cc_growthhub_habit_logs` (
                `id` INT NOT NULL AUTO_INCREMENT,
                `userID` BIGINT NOT NULL,
                `habit_key` VARCHAR(64) NOT NULL,
                `log_date` DATE NOT NULL,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_user_habit_day` (`userID`, `habit_key`, `log_date`),
                KEY `idx_habit_logs_user_date` (`userID`, `log_date`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `cc_growthhub_profile` (
                `userID` BIGINT NOT NULL,
                `job_key` VARCHAR(32) NOT NULL DEFAULT 'shifter',
                `job_level` INT NOT NULL DEFAULT 1,
                `xp_bonus` INT NOT NULL DEFAULT 0,
                `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`userID`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `cc_tryme_history` (
                `id` INT NOT NULL AUTO_INCREMENT,
                `userID` BIGINT NOT NULL,
                `mode` VARCHAR(32) NOT NULL,
                `skill` VARCHAR(64) DEFAULT '',
                `difficulty` VARCHAR(32) DEFAULT 'Intermediate',
                `score` INT NOT NULL DEFAULT 0,
                `summary` VARCHAR(255) DEFAULT '',
                `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `idx_tryme_user` (`userID`, `created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->ensure_master_habits_schema();
        $this->ensure_dynamic_master_tables();
    }

    private function ensure_dynamic_master_tables()
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `cc_growthhub_settings` (
                `id` INT NOT NULL AUTO_INCREMENT,
                `xp_per_level` INT NOT NULL DEFAULT 1000,
                `world_boss_target` INT NOT NULL DEFAULT 25000,
                `world_boss_title` VARCHAR(120) NOT NULL DEFAULT 'THE FOG',
                `world_boss_subtitle` VARCHAR(255) NOT NULL DEFAULT 'World Boss',
                `habit_core_xp` INT NOT NULL DEFAULT 25,
                `habit_custom_xp` INT NOT NULL DEFAULT 15,
                `max_custom_habits` INT NOT NULL DEFAULT 10,
                `evo_target_lv1` INT NOT NULL DEFAULT 30,
                `evo_target_lv2` INT NOT NULL DEFAULT 60,
                `evo_target_lv3` INT NOT NULL DEFAULT 100,
                `evo_target_lv4` INT NOT NULL DEFAULT 150,
                `evo_target_lv5` INT NOT NULL DEFAULT 150,
                `wb_dmg_say_hi` INT NOT NULL DEFAULT 10,
                `wb_dmg_conv` INT NOT NULL DEFAULT 30,
                `wb_dmg_learn` INT NOT NULL DEFAULT 50,
                `wb_dmg_prosp` INT NOT NULL DEFAULT 100,
                `wb_dmg_ai` INT NOT NULL DEFAULT 50,
                `seeded_flags` VARCHAR(255) NOT NULL DEFAULT '',
                `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        foreach (array(
            'evo_target_lv1' => "INT NOT NULL DEFAULT 30",
            'evo_target_lv2' => "INT NOT NULL DEFAULT 60",
            'evo_target_lv3' => "INT NOT NULL DEFAULT 100",
            'evo_target_lv4' => "INT NOT NULL DEFAULT 150",
            'evo_target_lv5' => "INT NOT NULL DEFAULT 150",
            'wb_dmg_say_hi'  => "INT NOT NULL DEFAULT 10",
            'wb_dmg_conv'    => "INT NOT NULL DEFAULT 30",
            'wb_dmg_learn'   => "INT NOT NULL DEFAULT 50",
            'wb_dmg_prosp'   => "INT NOT NULL DEFAULT 100",
            'wb_dmg_ai'      => "INT NOT NULL DEFAULT 50",
            'seeded_flags'   => "VARCHAR(255) NOT NULL DEFAULT ''",
        ) as $col => $ddl) {
            if (!$this->db->field_exists($col, 'cc_growthhub_settings')) {
                $this->db->query("ALTER TABLE `cc_growthhub_settings` ADD COLUMN `{$col}` {$ddl}");
            }
        }
        if ((int) $this->db->count_all('cc_growthhub_settings') === 0) {
            $this->db->insert('cc_growthhub_settings', array('xp_per_level' => 1000, 'seeded_flags' => ''));
        }

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `cc_growthhub_master_jobs` (
                `id` INT NOT NULL AUTO_INCREMENT,
                `job_key` VARCHAR(32) NOT NULL,
                `job_name` VARCHAR(80) NOT NULL,
                `tagline` VARCHAR(160) NOT NULL DEFAULT '',
                `description` TEXT,
                `icon_key` VARCHAR(40) NOT NULL DEFAULT 'star',
                `perks_json` TEXT NULL,
                `skills_json` TEXT NULL,
                `tiers_json` TEXT NULL,
                `sort_order` INT NOT NULL DEFAULT 1,
                `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_master_job_key` (`job_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        foreach (array(
            'icon_key'    => "VARCHAR(40) NOT NULL DEFAULT 'star' AFTER `description`",
            'perks_json'  => "TEXT NULL AFTER `icon_key`",
            'skills_json' => "TEXT NULL AFTER `perks_json`",
            'tiers_json'  => "TEXT NULL AFTER `skills_json`",
        ) as $col => $ddl) {
            if (!$this->db->field_exists($col, 'cc_growthhub_master_jobs')) {
                $this->db->query("ALTER TABLE `cc_growthhub_master_jobs` ADD COLUMN `{$col}` {$ddl}");
            }
        }

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `cc_growthhub_master_quests` (
                `id` INT NOT NULL AUTO_INCREMENT,
                `quest_key` VARCHAR(64) NOT NULL,
                `quest_type` VARCHAR(16) NOT NULL DEFAULT 'weekly',
                `title` VARCHAR(120) NOT NULL,
                `description` VARCHAR(255) NOT NULL DEFAULT '',
                `metric_key` VARCHAR(40) NOT NULL DEFAULT 'say_hi',
                `target_value` INT NOT NULL DEFAULT 1,
                `icon_key` VARCHAR(40) NOT NULL DEFAULT 'people',
                `shield_img` VARCHAR(120) NOT NULL DEFAULT '',
                `sort_order` INT NOT NULL DEFAULT 1,
                `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_master_quest_key` (`quest_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `cc_growthhub_master_medals` (
                `id` INT NOT NULL AUTO_INCREMENT,
                `medal_key` VARCHAR(64) NOT NULL,
                `name_line1` VARCHAR(60) NOT NULL,
                `name_line2` VARCHAR(60) NOT NULL DEFAULT '',
                `metric_key` VARCHAR(40) NOT NULL DEFAULT 'outreach',
                `target_value` INT NOT NULL DEFAULT 1,
                `unit_label` VARCHAR(32) NOT NULL DEFAULT '',
                `img_file` VARCHAR(120) NOT NULL DEFAULT 'medal_01_founding_father.png',
                `sort_order` INT NOT NULL DEFAULT 1,
                `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_master_medal_key` (`medal_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `cc_growthhub_master_tryme_skills` (
                `id` INT NOT NULL AUTO_INCREMENT,
                `skill_key` VARCHAR(64) NOT NULL,
                `skill_name` VARCHAR(80) NOT NULL,
                `description` VARCHAR(200) NOT NULL DEFAULT '',
                `show_in_quickdrill` TINYINT(1) NOT NULL DEFAULT 1,
                `show_in_custom` TINYINT(1) NOT NULL DEFAULT 1,
                `sort_order` INT NOT NULL DEFAULT 1,
                `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_master_tryme_skill_key` (`skill_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $settingsRow = $this->db->order_by('id', 'ASC')->limit(1)->get('cc_growthhub_settings')->row_array();
        $settingsId = is_array($settingsRow) ? (int) ($settingsRow['id'] ?? 1) : 1;
        $flags = array_filter(array_map('trim', explode(',', (string) ($settingsRow['seeded_flags'] ?? ''))));
        $flagSet = array_fill_keys($flags, true);
        $changed = false;

        if (!isset($flagSet['jobs']) && function_exists('cc_gh_default_jobs_seed')) {
            $seedJobs = cc_gh_default_jobs_seed();
            if ((int) $this->db->count_all('cc_growthhub_master_jobs') === 0) {
                $this->db->insert_batch('cc_growthhub_master_jobs', $seedJobs);
            } else {
                foreach ($seedJobs as $sj) {
                    $ex = $this->db->where('job_key', $sj['job_key'])->get('cc_growthhub_master_jobs')->row_array();
                    if (is_array($ex)) {
                        $patch = array();
                        if (trim((string) ($ex['icon_key'] ?? '')) === '' || $ex['icon_key'] === 'star') {
                            $patch['icon_key'] = $sj['icon_key'];
                        }
                        if (trim((string) ($ex['perks_json'] ?? '')) === '') {
                            $patch['perks_json'] = $sj['perks_json'];
                        }
                        if (trim((string) ($ex['skills_json'] ?? '')) === '') {
                            $patch['skills_json'] = $sj['skills_json'];
                        }
                        if (trim((string) ($ex['tiers_json'] ?? '')) === '') {
                            $patch['tiers_json'] = $sj['tiers_json'];
                        }
                        if (!empty($patch)) {
                            $this->db->where('id', (int) $ex['id'])->update('cc_growthhub_master_jobs', $patch);
                        }
                    }
                }
            }
            $flagSet['jobs'] = true;
            $changed = true;
        }
        if (!isset($flagSet['quests']) && function_exists('cc_gh_default_quests_seed')) {
            if ((int) $this->db->count_all('cc_growthhub_master_quests') === 0) {
                $this->db->insert_batch('cc_growthhub_master_quests', cc_gh_default_quests_seed());
            }
            $flagSet['quests'] = true;
            $changed = true;
        }
        if (!isset($flagSet['medals']) && function_exists('cc_gh_default_medals_seed')) {
            if ((int) $this->db->count_all('cc_growthhub_master_medals') === 0) {
                $this->db->insert_batch('cc_growthhub_master_medals', cc_gh_default_medals_seed());
            }
            $flagSet['medals'] = true;
            $changed = true;
        }
        if (!isset($flagSet['tryme_skills']) && function_exists('cc_gh_default_tryme_skills_seed')) {
            if ((int) $this->db->count_all('cc_growthhub_master_tryme_skills') === 0) {
                $this->db->insert_batch('cc_growthhub_master_tryme_skills', cc_gh_default_tryme_skills_seed());
            }
            $flagSet['tryme_skills'] = true;
            $changed = true;
        }
        if ($changed) {
            $this->db->where('id', $settingsId)->update('cc_growthhub_settings', array(
                'seeded_flags' => implode(',', array_keys($flagSet)),
            ));
        }
    }

    private function ensure_master_habits_schema()
    {
        if (!$this->db->table_exists('cc_growthhub_master_habits')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `cc_growthhub_master_habits` (
                    `id` INT NOT NULL AUTO_INCREMENT,
                    `habit_key` VARCHAR(64) NOT NULL,
                    `title` VARCHAR(120) NOT NULL,
                    `subtitle` VARCHAR(200) NOT NULL DEFAULT '',
                    `icon_key` VARCHAR(40) NOT NULL DEFAULT 'people',
                    `trigger_type` VARCHAR(40) NOT NULL DEFAULT 'manual',
                    `target_count` INT NOT NULL DEFAULT 1,
                    `action_url` VARCHAR(160) NOT NULL DEFAULT '',
                    `sort_order` INT NOT NULL DEFAULT 1,
                    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uq_master_habit_key` (`habit_key`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }

        $justAddedTrigger = false;
        if (!$this->db->field_exists('trigger_type', 'cc_growthhub_master_habits')) {
            $this->db->query("ALTER TABLE `cc_growthhub_master_habits` ADD COLUMN `trigger_type` VARCHAR(40) NOT NULL DEFAULT 'manual' AFTER `icon_key`");
            $justAddedTrigger = true;
        }
        if (!$this->db->field_exists('target_count', 'cc_growthhub_master_habits')) {
            $this->db->query("ALTER TABLE `cc_growthhub_master_habits` ADD COLUMN `target_count` INT NOT NULL DEFAULT 1 AFTER `trigger_type`");
        }
        if (!$this->db->field_exists('action_url', 'cc_growthhub_master_habits')) {
            $this->db->query("ALTER TABLE `cc_growthhub_master_habits` ADD COLUMN `action_url` VARCHAR(160) NOT NULL DEFAULT '' AFTER `target_count`");
        }

        if ((int) $this->db->count_all('cc_growthhub_master_habits') === 0) {
            $this->db->insert_batch('cc_growthhub_master_habits', array(
                array('habit_key' => 'core_say_hi', 'title' => 'Say Hi to 2 People',                   'subtitle' => 'Sapa 2 orang baru hari ini',                     'icon_key' => 'people', 'trigger_type' => 'manual',              'target_count' => 1, 'action_url' => '',                          'sort_order' => 1, 'is_active' => 1),
                array('habit_key' => 'core_f2f',    'title' => 'Say Hi to 1 Existing Client / Partner', 'subtitle' => 'Sapa 1 nasabah atau partner existing hari ini',  'icon_key' => 'chat',   'trigger_type' => 'manual',              'target_count' => 1, 'action_url' => '',                          'sort_order' => 2, 'is_active' => 1),
                array('habit_key' => 'core_learn',  'title' => 'Solve 1 Study Case',                    'subtitle' => 'Selesaikan 1 studi kasus di Try Me',             'icon_key' => 'book',   'trigger_type' => 'tryme_any',           'target_count' => 1, 'action_url' => 'tryme',                     'sort_order' => 3, 'is_active' => 1),
                array('habit_key' => 'core_ai',     'title' => 'Add 1 New Name to Project 100',         'subtitle' => 'Tambahkan 1 nama prospek baru di Project 100',   'icon_key' => 'people', 'trigger_type' => 'project100_prospect', 'target_count' => 1, 'action_url' => 'productivity/add_prospect', 'sort_order' => 4, 'is_active' => 1),
            ));
            return;
        }

        // One-time migration when trigger_type column is first added: upgrade untouched legacy seeded rows
        if ($justAddedTrigger) {
            $legacyUpgrades = array(
                'core_say_hi' => array(
                    'match_title' => 'Say Hi to 3 People',
                    'update' => array(
                        'title' => 'Say Hi to 2 People',
                        'subtitle' => 'Sapa 2 orang baru hari ini',
                        'icon_key' => 'people',
                        'trigger_type' => 'manual',
                        'target_count' => 1,
                        'action_url' => '',
                        'sort_order' => 1,
                    ),
                ),
                'core_f2f' => array(
                    'match_title' => '1 Face-to-Face Conversation',
                    'update' => array(
                        'title' => 'Say Hi to 1 Existing Client / Partner',
                        'subtitle' => 'Sapa 1 nasabah atau partner existing hari ini',
                        'icon_key' => 'chat',
                        'trigger_type' => 'manual',
                        'target_count' => 1,
                        'action_url' => '',
                        'sort_order' => 2,
                    ),
                ),
                'core_learn' => array(
                    'match_title' => 'Learn for 5 minutes',
                    'update' => array(
                        'title' => 'Solve 1 Study Case',
                        'subtitle' => 'Selesaikan 1 studi kasus di Try Me',
                        'icon_key' => 'book',
                        'trigger_type' => 'tryme_any',
                        'target_count' => 1,
                        'action_url' => 'tryme',
                        'sort_order' => 3,
                    ),
                ),
                'core_ai' => array(
                    'match_title' => 'Tell Your Day to Connect AI',
                    'update' => array(
                        'title' => 'Add 1 New Name to Project 100',
                        'subtitle' => 'Tambahkan 1 nama prospek baru di Project 100',
                        'icon_key' => 'people',
                        'trigger_type' => 'project100_prospect',
                        'target_count' => 1,
                        'action_url' => 'productivity/add_prospect',
                        'sort_order' => 4,
                    ),
                ),
            );
            foreach ($legacyUpgrades as $hk => $spec) {
                $this->db->where('habit_key', $hk)
                    ->where('title', $spec['match_title'])
                    ->update('cc_growthhub_master_habits', $spec['update']);
            }
        }
    }

    private function resolve_photo_url($photoFile)
    {
        $file = trim((string) $photoFile);
        if ($file === '') {
            return '';
        }
        $clean = basename($file);
        if ($clean === '' || !is_file(FCPATH . 'uploads/profile/' . $clean)) {
            return '';
        }
        return base_url('uploads/profile/' . rawurlencode($clean));
    }

    private function compute_real_xp($user, $xpBonus = 0)
    {
        $tmpPoin = (int) ($user['tmp_poin'] ?? 0);
        $poin = (int) ($user['poin'] ?? 0);
        $poinMaster = (int) ($user['poin_master'] ?? 0);
        return max(0, max($tmpPoin, $poin) + $poinMaster + (int) $xpBonus);
    }

    private function get_iso_week_dates()
    {
        $today = date('Y-m-d');
        $dow = (int) date('N'); // 1=Mon .. 7=Sun
        $mondayTs = strtotime('-' . ($dow - 1) . ' days', strtotime($today));
        $dates = array();
        for ($i = 0; $i < 7; $i++) {
            $dates[$i] = date('Y-m-d', strtotime('+' . $i . ' days', $mondayTs));
        }
        return array(
            'today'  => $today,
            'monday' => $dates[0],
            'sunday' => $dates[6],
            'dates'  => $dates,
        );
    }

    private function format_delta($cur, $prev)
    {
        $cur = (int) $cur;
        $prev = (int) $prev;
        if ($prev > 0) {
            $pct = (int) round((($cur - $prev) / $prev) * 100);
            return array(
                'label' => ($pct > 0 ? '+' : '') . $pct . '%',
                'dir'   => $pct > 0 ? 'up' : ($pct < 0 ? 'down' : 'flat'),
                'pct'   => $pct,
            );
        }
        if ($cur > 0) {
            return array('label' => 'Baru', 'dir' => 'up', 'pct' => 100);
        }
        return array('label' => '0%', 'dir' => 'flat', 'pct' => 0);
    }

    private function scalar_int($sql, $params = array())
    {
        $row = $this->db->query($sql, $params)->row_array();
        if (!is_array($row) || empty($row)) {
            return 0;
        }
        $val = reset($row);
        return (int) $val;
    }

    private function map_ym_counts($sql, $params = array())
    {
        $rows = $this->db->query($sql, $params)->result_array();
        $out = array();
        foreach ($rows as $r) {
            if (!empty($r['ym'])) {
                $out[(string) $r['ym']] = (int) ($r['cnt'] ?? 0);
            }
        }
        return $out;
    }

    private function map_day_set($sql, $params = array())
    {
        $rows = $this->db->query($sql, $params)->result_array();
        $set = array();
        foreach ($rows as $r) {
            $d = (int) ($r['d'] ?? 0);
            if ($d >= 1 && $d <= 31) {
                $set[$d] = true;
            }
        }
        return $set;
    }

    /**
     * Canonical user profile state computed purely from real advisor_portal_db records.
     */
    public function get_user_profile($userID)
    {
        $userID = (int) $userID;
        $user = $this->db->select('userID, employee_name, Sex, Position, poin, poin_master, tmp_poin, Photo')
            ->where('userID', $userID)
            ->get('user_web')
            ->row_array();
        if (!is_array($user)) {
            $user = array();
        }

        $row = $this->db->where('userID', $userID)->get('cc_growthhub_profile')->row_array();
        $xpBonus = is_array($row) ? (int) ($row['xp_bonus'] ?? 0) : 0;
        $masterJobs = $this->get_master_jobs_map();
        $defaultJobKey = $this->get_default_job_key();
        $jobKey = is_array($row) && !empty($row['job_key']) ? strtolower(trim((string) $row['job_key'])) : $defaultJobKey;
        if (!empty($masterJobs) && !isset($masterJobs[$jobKey])) {
            $jobKey = $defaultJobKey;
        }

        $ms = $this->get_master_settings();
        $xpPerLevel = max(100, (int) ($ms['xp_per_level'] ?? self::XP_PER_LEVEL));
        $realXp = $this->compute_real_xp($user, $xpBonus);
        $level = 1 + (int) floor($realXp / $xpPerLevel);
        $xpCur = $realXp % $xpPerLevel;
        $xpMax = $xpPerLevel;
        $xpPct = (int) round(($xpCur / $xpMax) * 100);
        $jobLevel = min(5, max(1, $level));

        if (!is_array($row)) {
            $this->db->query(
                "INSERT IGNORE INTO cc_growthhub_profile (userID, job_key, job_level, xp_bonus) VALUES (?, ?, ?, 0)",
                array($userID, $jobKey, $jobLevel)
            );
        } elseif ((int) ($row['job_level'] ?? 0) !== $jobLevel) {
            $this->db->where('userID', $userID)->update('cc_growthhub_profile', array('job_level' => $jobLevel));
        }

        $unreadNotifs = $this->scalar_int(
            "SELECT COUNT(*) AS cnt FROM notification WHERE userID = ? AND notifRead = 0",
            array($userID)
        );

        $empName = trim((string) ($user['employee_name'] ?? ''));
        if ($empName === '') {
            $sessName = trim((string) $this->session->userdata('name'));
            $empName = $sessName !== '' ? $sessName : 'Advisor';
        }

        $rawSex = strtoupper(trim((string) ($user['Sex'] ?? '')));
        $sex = in_array($rawSex, array('F', 'P', 'FEMALE', 'PEREMPUAN', 'WANITA'), true) ? 'F' : 'M';
        $position = trim((string) ($user['Position'] ?? '')) ?: 'Advisor';
        $photoFile = trim((string) ($user['Photo'] ?? ''));
        $photoUrl = $this->resolve_photo_url($photoFile);
        $validPhoto = $photoUrl !== '' ? basename($photoFile) : '';

        return array(
            'userID'        => $userID,
            'employee_name' => $empName,
            'position'      => $position,
            'sex'           => $sex,
            'photo'         => $validPhoto,
            'photo_url'     => $photoUrl,
            'unread_notifs' => $unreadNotifs,
            'user'          => array(
                'userID'        => $userID,
                'employee_name' => $empName,
                'Sex'           => $sex,
                'Position'      => $position,
                'Photo'         => $validPhoto,
                'poin'          => (int) ($user['poin'] ?? 0),
                'poin_master'   => (int) ($user['poin_master'] ?? 0),
                'tmp_poin'      => (int) ($user['tmp_poin'] ?? 0),
            ),
            'job_key'       => $jobKey,
            'job_level'     => $jobLevel,
            'total_xp'      => $realXp,
            'level'         => $level,
            'xp_cur'        => $xpCur,
            'xp_max'        => $xpMax,
            'xp_pct'        => $xpPct,
        );
    }

    /**
     * Backward-compatible alias for get_user_profile().
     */
    public function get_profile_state($userID)
    {
        return $this->get_user_profile($userID);
    }

    public function set_job($userID, $jobKey)
    {
        $userID = (int) $userID;
        $jobKey = strtolower(trim((string) $jobKey));
        if ($jobKey === '') {
            return false;
        }
        $masterJobs = $this->get_master_jobs_map();
        if (!isset($masterJobs[$jobKey]) || (int) ($masterJobs[$jobKey]['is_active'] ?? 0) !== 1) {
            return false;
        }
        $profile = $this->get_user_profile($userID);
        $jobLevel = (int) ($profile['job_level'] ?? 1);
        $this->db->query(
            "INSERT INTO cc_growthhub_profile (userID, job_key, job_level, xp_bonus) VALUES (?, ?, ?, 0)
             ON DUPLICATE KEY UPDATE job_key = VALUES(job_key), job_level = VALUES(job_level)",
            array($userID, $jobKey, $jobLevel)
        );
        return true;
    }

    private function ensure_user_habits_initialized($userID)
    {
        $userID = (int) $userID;
        $existingKeys = array();
        $rows = $this->db->select('habit_key')->where('userID', $userID)->get('cc_growthhub_habits')->result_array();
        foreach ($rows as $r) {
            $existingKeys[(string) $r['habit_key']] = true;
        }

        $coreDefaults = array(
            array('userID' => $userID, 'habit_key' => 'core_say_hi', 'title' => 'Say Hi to 2 People',                   'subtitle' => 'Sapa 2 orang baru hari ini',                    'is_custom' => 0, 'icon_key' => 'people', 'week_mask' => '0000000', 'completed_today' => 0),
            array('userID' => $userID, 'habit_key' => 'core_f2f',    'title' => 'Say Hi to 1 Existing Client / Partner', 'subtitle' => 'Sapa 1 nasabah atau partner existing hari ini', 'is_custom' => 0, 'icon_key' => 'chat',   'week_mask' => '0000000', 'completed_today' => 0),
            array('userID' => $userID, 'habit_key' => 'core_learn',  'title' => 'Solve 1 Study Case',                    'subtitle' => 'Selesaikan 1 studi kasus di Try Me',            'is_custom' => 0, 'icon_key' => 'book',   'week_mask' => '0000000', 'completed_today' => 0),
            array('userID' => $userID, 'habit_key' => 'core_ai',     'title' => 'Add 1 New Name to Project 100',         'subtitle' => 'Tambahkan 1 nama prospek baru di Project 100',  'is_custom' => 0, 'icon_key' => 'people', 'week_mask' => '0000000', 'completed_today' => 0),
        );
        if ($this->db->table_exists('cc_growthhub_master_habits')) {
            $hasAnyMasterHabits = ((int) $this->db->count_all('cc_growthhub_master_habits') > 0);
            $masterRows = $this->db->where('is_active', 1)->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('cc_growthhub_master_habits')->result_array();
            if ($hasAnyMasterHabits) {
                $coreDefaults = array();
                foreach ($masterRows as $mr) {
                    $coreDefaults[] = array(
                        'userID'          => $userID,
                        'habit_key'       => (string) $mr['habit_key'],
                        'title'           => (string) $mr['title'],
                        'subtitle'        => (string) ($mr['subtitle'] ?? ''),
                        'is_custom'       => 0,
                        'icon_key'        => (string) ($mr['icon_key'] ?? 'people'),
                        'week_mask'       => '0000000',
                        'completed_today' => 0,
                    );
                }
            }
        }
        $customDefaults = array(
            array('userID' => $userID, 'habit_key' => 'custom_workout',    'title' => 'Workout',                     'subtitle' => 'Olahraga 30 menit',                              'is_custom' => 1, 'icon_key' => 'dumbbell',   'week_mask' => '0000000', 'completed_today' => 0),
            array('userID' => $userID, 'habit_key' => 'custom_read',       'title' => 'Read a book',                 'subtitle' => 'Baca minimal 10 halaman',                        'is_custom' => 1, 'icon_key' => 'book',       'week_mask' => '0000000', 'completed_today' => 0),
            array('userID' => $userID, 'habit_key' => 'custom_meditation', 'title' => 'Meditation',                  'subtitle' => 'Fokus & refleksi 10 menit',                      'is_custom' => 1, 'icon_key' => 'meditation', 'week_mask' => '0000000', 'completed_today' => 0),
        );
        $defaults = array_merge($coreDefaults, $customDefaults);

        if (empty($existingKeys)) {
            $this->db->insert_batch('cc_growthhub_habits', $defaults);
            return;
        }

        // Ensure all 4 core habits always exist cleanly (without re-seeding deleted custom ones)
        $toInsert = array();
        foreach ($defaults as $d) {
            if ((int) $d['is_custom'] === 0 && !isset($existingKeys[$d['habit_key']])) {
                $toInsert[] = $d;
            }
        }
        if (!empty($toInsert)) {
            $this->db->insert_batch('cc_growthhub_habits', $toInsert);
        }
    }

    private function sync_habit_row_from_logs($userID, $habitKey)
    {
        $userID = (int) $userID;
        $week = $this->get_iso_week_dates();
        $logs = $this->db->select('log_date')
            ->where('userID', $userID)
            ->where('habit_key', $habitKey)
            ->where('log_date >=', $week['monday'])
            ->where('log_date <=', $week['sunday'])
            ->get('cc_growthhub_habit_logs')
            ->result_array();

        $dateSet = array();
        foreach ($logs as $l) {
            $dateSet[(string) $l['log_date']] = true;
        }

        $mask = '';
        for ($i = 0; $i < 7; $i++) {
            $mask .= isset($dateSet[$week['dates'][$i]]) ? '1' : '0';
        }
        $completedToday = isset($dateSet[$week['today']]) ? 1 : 0;

        $this->db->where('userID', $userID)
            ->where('habit_key', $habitKey)
            ->update('cc_growthhub_habits', array(
                'week_mask'       => $mask,
                'completed_today' => $completedToday,
            ));

        return array(
            'week_mask'       => $mask,
            'completed_today' => $completedToday,
        );
    }

    public function count_trigger_progress($userID, $triggerType, $date = null)
    {
        $userID = (int) $userID;
        $trigger = self::normalize_trigger_type($triggerType);
        if ($userID <= 0 || $trigger === 'manual') {
            return 0;
        }
        $day = $date ?: date('Y-m-d');
        $cacheKey = $userID . '|' . $trigger . '|' . $day;
        if (isset($this->triggerProgressCache[$cacheKey])) {
            return $this->triggerProgressCache[$cacheKey];
        }

        $startDt = $day . ' 00:00:00';
        $endDt = $day . ' 23:59:59';
        $count = 0;

        if ($trigger === 'tryme_any') {
            $count = $this->scalar_int(
                "SELECT COUNT(*) AS cnt FROM cc_tryme_history WHERE userID = ? AND created_at >= ? AND created_at <= ?",
                array($userID, $startDt, $endDt)
            );
        } elseif ($trigger === 'project100_prospect') {
            $uCnt = $this->scalar_int(
                "SELECT COUNT(*) AS cnt FROM user_web WHERE advisorID = ? AND LOWER(TRIM(COALESCE(Position, ''))) = 'prospect' AND last_update >= ? AND last_update <= ?",
                array($userID, $startDt, $endDt)
            );
            $hCnt = 0;
            if ($this->db->table_exists('hist_log')) {
                $hCnt = $this->scalar_int(
                    "SELECT COUNT(*) AS cnt FROM hist_log WHERE userID = ? AND actions = 'Add New Prospect' AND logDt >= ? AND logDt <= ?",
                    array($userID, $startDt, $endDt)
                );
            }
            $count = max($uCnt, $hCnt);
        } elseif ($trigger === 'connect_ai_chat') {
            if ($this->db->table_exists('chats')) {
                $count = $this->scalar_int(
                    "SELECT COUNT(*) AS cnt FROM chats WHERE userID = ? AND is_ai = 0 AND last_update >= ? AND last_update <= ?",
                    array($userID, $startDt, $endDt)
                );
            }
        } elseif ($trigger === 'polis_review') {
            if ($this->db->table_exists('polis_answer')) {
                $count = $this->scalar_int(
                    "SELECT COUNT(*) AS cnt FROM polis_answer WHERE userID = ? AND last_update >= ? AND last_update <= ?",
                    array($userID, $startDt, $endDt)
                );
            }
        } elseif ($trigger === 'checkfin_review') {
            if ($this->db->table_exists('checkfin_answer')) {
                $count = $this->scalar_int(
                    "SELECT COUNT(*) AS cnt FROM checkfin_answer WHERE userID = ? AND last_update >= ? AND last_update <= ?",
                    array($userID, $startDt, $endDt)
                );
            }
        } elseif ($trigger === 'referral_add') {
            if ($this->db->table_exists('referrals')) {
                $count = $this->scalar_int(
                    "SELECT COUNT(*) AS cnt FROM referrals WHERE userID = ? AND last_update >= ? AND last_update <= ?",
                    array($userID, $startDt, $endDt)
                );
            }
        }

        $this->triggerProgressCache[$cacheKey] = max(0, (int) $count);
        return $this->triggerProgressCache[$cacheKey];
    }

    public function get_core_habit_rule($habitKey)
    {
        $habitKey = trim((string) $habitKey);
        if ($habitKey === '' || !$this->db->table_exists('cc_growthhub_master_habits')) {
            return null;
        }
        $row = $this->db->where('habit_key', $habitKey)->get('cc_growthhub_master_habits')->row_array();
        if (!is_array($row)) {
            return null;
        }
        $trigger = self::normalize_trigger_type($row['trigger_type'] ?? 'manual');
        $row['trigger_type'] = $trigger;
        $row['target_count'] = max(1, (int) ($row['target_count'] ?? 1));
        $row['action_url'] = self::resolve_action_url($trigger, $row['action_url'] ?? '');
        $row['is_auto'] = ($trigger !== 'manual');
        return $row;
    }

    /**
     * Evaluate active auto-validated core habits for today and log/award XP idempotently once reached.
     * Returns list of habits newly completed during this sync call.
     */
    public function sync_auto_core_habits($userID, $filterTriggers = null)
    {
        $userID = (int) $userID;
        if ($userID <= 0 || !$this->db->table_exists('cc_growthhub_master_habits')) {
            return array();
        }

        $this->db->where('is_active', 1)->where('trigger_type !=', 'manual');
        if (is_array($filterTriggers) && !empty($filterTriggers)) {
            $this->db->where_in('trigger_type', $filterTriggers);
        }
        $autoRows = $this->db->order_by('sort_order', 'ASC')->get('cc_growthhub_master_habits')->result_array();
        if (empty($autoRows)) {
            return array();
        }

        // Clear cache for filtered triggers so freshly inserted Try Me / Project 100 records are read immediately
        if (is_array($filterTriggers) && !empty($filterTriggers)) {
            $todayKey = date('Y-m-d');
            foreach ($filterTriggers as $ft) {
                unset($this->triggerProgressCache[$userID . '|' . self::normalize_trigger_type($ft) . '|' . $todayKey]);
            }
        }

        $this->ensure_user_habits_initialized($userID);
        $today = date('Y-m-d');
        $ms = $this->get_master_settings();
        $coreXp = max(0, (int) ($ms['habit_core_xp'] ?? 25));
        $newlyCompleted = array();

        foreach ($autoRows as $mr) {
            $hKey = (string) ($mr['habit_key'] ?? '');
            $trigger = self::normalize_trigger_type($mr['trigger_type'] ?? 'manual');
            $target = max(1, (int) ($mr['target_count'] ?? 1));
            if ($hKey === '' || $trigger === 'manual') {
                continue;
            }
            $cur = $this->count_trigger_progress($userID, $trigger, $today);
            if ($cur < $target) {
                continue;
            }
            $exists = $this->db->select('id')
                ->where('userID', $userID)
                ->where('habit_key', $hKey)
                ->where('log_date', $today)
                ->get('cc_growthhub_habit_logs')
                ->row_array();
            if (is_array($exists)) {
                continue;
            }
            $this->db->query(
                "INSERT IGNORE INTO cc_growthhub_habit_logs (userID, habit_key, log_date, created_at) VALUES (?, ?, ?, NOW())",
                array($userID, $hKey, $today)
            );
            if ((int) $this->db->affected_rows() > 0) {
                $this->adjust_user_xp_bonus($userID, $coreXp);
                $this->sync_habit_row_from_logs($userID, $hKey);
                $newlyCompleted[] = array(
                    'habit_key'    => $hKey,
                    'title'        => (string) ($mr['title'] ?? $hKey),
                    'trigger_type' => $trigger,
                    'xp_awarded'   => $coreXp,
                );
            }
        }

        return $newlyCompleted;
    }

    /**
     * Get core & custom habits with 100% real date-keyed status from cc_growthhub_habit_logs.
     */
    public function get_habits($userID)
    {
        $userID = (int) $userID;
        $this->ensure_user_habits_initialized($userID);
        $this->sync_auto_core_habits($userID);

        // Clean up any legacy pre-seeded fake defaults when the user has 0 real habit logs
        $totalLogs = $this->scalar_int(
            "SELECT COUNT(*) AS cnt FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key NOT LIKE 'prio_%'",
            array($userID)
        );
        if ($totalLogs === 0) {
            $this->db->query(
                "UPDATE cc_growthhub_habits SET week_mask = '0000000', completed_today = 0
                 WHERE userID = ? AND (week_mask != '0000000' OR completed_today != 0)",
                array($userID)
            );
        }

        $week = $this->get_iso_week_dates();
        $weekLogs = $this->db->select('habit_key, log_date')
            ->where('userID', $userID)
            ->where('log_date >=', $week['monday'])
            ->where('log_date <=', $week['sunday'])
            ->get('cc_growthhub_habit_logs')
            ->result_array();

        $byKey = array();
        foreach ($weekLogs as $wl) {
            $k = (string) $wl['habit_key'];
            $byKey[$k][(string) $wl['log_date']] = true;
        }

        // Load active master core habits map so Admin add/edit/deactivate/delete/reorder reflects immediately
        $masterCoreMap = null;
        if ($this->db->table_exists('cc_growthhub_master_habits')) {
            $mRows = $this->db->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('cc_growthhub_master_habits')->result_array();
            $masterCoreMap = array();
            foreach ($mRows as $mr) {
                if ((int) ($mr['is_active'] ?? 1) === 1) {
                    $masterCoreMap[(string) $mr['habit_key']] = $mr;
                }
            }
        }

        $rows = $this->db->where('userID', $userID)
            ->order_by('is_custom', 'ASC')
            ->order_by('id', 'ASC')
            ->get('cc_growthhub_habits')
            ->result_array();

        $triggerCatalog = self::trigger_catalog();
        $core = array();
        $custom = array();
        foreach ($rows as $r) {
            $k = (string) $r['habit_key'];
            $isCustom = ((int) $r['is_custom'] === 1);
            $triggerType = 'manual';
            $targetCount = 1;
            $actionUrl = '';
            if (!$isCustom && is_array($masterCoreMap)) {
                if (!isset($masterCoreMap[$k])) {
                    continue; // Hidden/deactivated/deleted by Admin in Master Core Habits
                }
                $r['title'] = (string) $masterCoreMap[$k]['title'];
                $r['subtitle'] = (string) ($masterCoreMap[$k]['subtitle'] ?? '');
                $r['icon_key'] = (string) ($masterCoreMap[$k]['icon_key'] ?? 'people');
                $r['_sort'] = (int) ($masterCoreMap[$k]['sort_order'] ?? 99);
                $triggerType = self::normalize_trigger_type($masterCoreMap[$k]['trigger_type'] ?? 'manual');
                $targetCount = max(1, (int) ($masterCoreMap[$k]['target_count'] ?? 1));
                $actionUrl = self::resolve_action_url($triggerType, $masterCoreMap[$k]['action_url'] ?? '');
            }
            $mask = '';
            $weekCount = 0;
            for ($i = 0; $i < 7; $i++) {
                $hit = isset($byKey[$k][$week['dates'][$i]]);
                $mask .= $hit ? '1' : '0';
                if ($hit) {
                    $weekCount++;
                }
            }
            $completedToday = isset($byKey[$k][$week['today']]) ? 1 : 0;
            $progressCur = ($triggerType !== 'manual')
                ? $this->count_trigger_progress($userID, $triggerType, $week['today'])
                : $completedToday;

            // Keep denormalized cache columns aligned with real log truth
            if ((string) $r['week_mask'] !== $mask || (int) $r['completed_today'] !== $completedToday) {
                $this->db->where('id', (int) $r['id'])->update('cc_growthhub_habits', array(
                    'week_mask'       => $mask,
                    'completed_today' => $completedToday,
                ));
            }

            $item = array(
                'id'              => (int) $r['id'],
                'userID'          => $userID,
                'habit_key'       => $k,
                'title'           => (string) $r['title'],
                'subtitle'        => (string) ($r['subtitle'] ?? ''),
                'is_custom'       => (int) $r['is_custom'],
                'icon_key'        => (string) ($r['icon_key'] ?? 'leaf'),
                'trigger_type'      => $triggerType,
                'trigger_label'     => isset($triggerCatalog[$triggerType]['short']) ? (string) $triggerCatalog[$triggerType]['short'] : 'Manual',
                'is_auto'           => ($triggerType !== 'manual'),
                'auto_done_message' => ($triggerType !== 'manual') ? self::build_auto_done_message($triggerType, $targetCount, (string) $r['title']) : '',
                'target_count'      => $targetCount,
                'progress_cur'    => $progressCur,
                'action_url'      => $actionUrl,
                'week_mask'       => $mask,
                'week_count'      => $weekCount,
                'completed_today' => $completedToday,
                'sort_order'      => (int) ($r['_sort'] ?? 99),
            );
            if ($isCustom) {
                $custom[] = $item;
            } else {
                $core[] = $item;
            }
        }

        if (is_array($masterCoreMap) && count($core) > 1) {
            usort($core, function ($a, $b) {
                $sa = (int) ($a['sort_order'] ?? 99);
                $sb = (int) ($b['sort_order'] ?? 99);
                return ($sa !== $sb) ? ($sa <=> $sb) : ((int) $a['id'] <=> (int) $b['id']);
            });
        }

        return array('core' => $core, 'custom' => $custom);
    }

    public function toggle_core_habit($userID, $habitKey)
    {
        $userID = (int) $userID;
        $habitKey = trim((string) $habitKey);
        if ($habitKey === '') {
            return null;
        }
        $this->ensure_user_habits_initialized($userID);

        $row = $this->db->where('userID', $userID)->where('habit_key', $habitKey)->get('cc_growthhub_habits')->row_array();
        if (!is_array($row)) {
            return null;
        }
        if ((int) ($row['is_custom'] ?? 0) === 0 && $this->db->table_exists('cc_growthhub_master_habits')) {
            $masterRow = $this->db->select('is_active, trigger_type')->where('habit_key', $habitKey)->get('cc_growthhub_master_habits')->row_array();
            if (!is_array($masterRow) || (int) ($masterRow['is_active'] ?? 0) !== 1) {
                return null;
            }
            if (self::normalize_trigger_type($masterRow['trigger_type'] ?? 'manual') !== 'manual') {
                return null;
            }
        }

        $today = date('Y-m-d');
        $exists = $this->db->where('userID', $userID)
            ->where('habit_key', $habitKey)
            ->where('log_date', $today)
            ->get('cc_growthhub_habit_logs')
            ->row_array();

        $ms = $this->get_master_settings();
        $coreXp = max(0, (int) ($ms['habit_core_xp'] ?? 25));

        if (is_array($exists)) {
            $this->db->where('id', (int) $exists['id'])->delete('cc_growthhub_habit_logs');
            $this->adjust_user_xp_bonus($userID, -$coreXp);
        } else {
            $this->db->query(
                "INSERT IGNORE INTO cc_growthhub_habit_logs (userID, habit_key, log_date, created_at) VALUES (?, ?, ?, NOW())",
                array($userID, $habitKey, $today)
            );
            $this->adjust_user_xp_bonus($userID, $coreXp);
        }

        $synced = $this->sync_habit_row_from_logs($userID, $habitKey);
        return (int) $synced['completed_today'];
    }

    public function toggle_custom_day($userID, $habitKey, $dayIdx)
    {
        $userID = (int) $userID;
        $habitKey = trim((string) $habitKey);
        $dayIdx = (int) $dayIdx;
        if ($habitKey === '' || $dayIdx < 0 || $dayIdx > 6) {
            return null;
        }
        $this->ensure_user_habits_initialized($userID);

        $row = $this->db->where('userID', $userID)->where('habit_key', $habitKey)->get('cc_growthhub_habits')->row_array();
        if (!is_array($row) || (int) ($row['is_custom'] ?? 0) !== 1) {
            return null;
        }

        $week = $this->get_iso_week_dates();
        $targetDate = $week['dates'][$dayIdx];

        $exists = $this->db->where('userID', $userID)
            ->where('habit_key', $habitKey)
            ->where('log_date', $targetDate)
            ->get('cc_growthhub_habit_logs')
            ->row_array();

        $ms = $this->get_master_settings();
        $customXp = max(0, (int) ($ms['habit_custom_xp'] ?? 15));

        if (is_array($exists)) {
            $this->db->where('id', (int) $exists['id'])->delete('cc_growthhub_habit_logs');
            $this->adjust_user_xp_bonus($userID, -$customXp);
        } else {
            $this->db->query(
                "INSERT IGNORE INTO cc_growthhub_habit_logs (userID, habit_key, log_date, created_at) VALUES (?, ?, ?, NOW())",
                array($userID, $habitKey, $targetDate)
            );
            $this->adjust_user_xp_bonus($userID, $customXp);
        }

        $synced = $this->sync_habit_row_from_logs($userID, $habitKey);
        return (string) $synced['week_mask'];
    }

    public function add_custom_habit($userID, $title, $iconKey = 'leaf')
    {
        $userID = (int) $userID;
        $title = trim((string) $title);
        if ($title === '') {
            return null;
        }
        $this->ensure_user_habits_initialized($userID);

        $key = 'custom_' . substr(md5($userID . '|' . $title . '|' . microtime(true)), 0, 10);
        $cleanIcon = preg_replace('/[^a-z0-9_]/', '', strtolower((string) $iconKey));
        if (!in_array($cleanIcon, array('dumbbell', 'book', 'meditation', 'leaf'), true)) {
            $cleanIcon = 'leaf';
        }
        $data = array(
            'userID'          => $userID,
            'habit_key'       => $key,
            'title'           => mb_substr($title, 0, 80),
            'subtitle'        => 'Custom habit',
            'is_custom'       => 1,
            'icon_key'        => $cleanIcon,
            'week_mask'       => '0000000',
            'completed_today' => 0,
        );
        $this->db->insert('cc_growthhub_habits', $data);
        $data['id'] = (int) $this->db->insert_id();
        $data['week_count'] = 0;
        return $data;
    }

    private function normalize_prio_habit_key($prioKey)
    {
        $clean = preg_replace('/[^a-zA-Z0-9_-]/', '_', trim((string) $prioKey));
        $clean = substr((string) $clean, 0, 56);
        return $clean !== '' ? ('prio_' . $clean) : '';
    }

    public function get_daily_priorities_done($userID)
    {
        $userID = (int) $userID;
        $today = date('Y-m-d');
        $rows = $this->db->select('habit_key')
            ->where('userID', $userID)
            ->where('log_date', $today)
            ->like('habit_key', 'prio_', 'after')
            ->get('cc_growthhub_habit_logs')
            ->result_array();
        $out = array();
        foreach ($rows as $r) {
            $k = (string) ($r['habit_key'] ?? '');
            if (strpos($k, 'prio_') === 0) {
                $out[substr($k, 5)] = true;
            }
        }
        return $out;
    }

    public function toggle_daily_priority($userID, $prioKey)
    {
        $userID = (int) $userID;
        $habitKey = $this->normalize_prio_habit_key($prioKey);
        if ($userID <= 0 || $habitKey === '') {
            return null;
        }
        $today = date('Y-m-d');
        $exists = $this->db->where('userID', $userID)
            ->where('habit_key', $habitKey)
            ->where('log_date', $today)
            ->get('cc_growthhub_habit_logs')
            ->row_array();
        if (is_array($exists)) {
            $this->db->where('id', (int) $exists['id'])->delete('cc_growthhub_habit_logs');
            return false;
        }
        $this->db->query(
            "INSERT IGNORE INTO cc_growthhub_habit_logs (userID, habit_key, log_date, created_at) VALUES (?, ?, ?, NOW())",
            array($userID, $habitKey, $today)
        );
        return true;
    }

    /**
     * Real Job Evolution requirements computed purely from advisor_portal_db.
     */
    public function get_evolution_progress($userID)
    {
        $userID = (int) $userID;
        $profile = $this->get_user_profile($userID);
        $curLv = (int) ($profile['job_level'] ?? 1);
        $nextLv = min(5, $curLv + 1);
        $ms = $this->get_master_settings();
        $targetsByLevel = array(
            1 => max(1, (int) ($ms['evo_target_lv1'] ?? 30)),
            2 => max(1, (int) ($ms['evo_target_lv2'] ?? 60)),
            3 => max(1, (int) ($ms['evo_target_lv3'] ?? 100)),
            4 => max(1, (int) ($ms['evo_target_lv4'] ?? 150)),
            5 => max(1, (int) ($ms['evo_target_lv5'] ?? 150)),
        );
        $target = isset($targetsByLevel[$curLv]) ? $targetsByLevel[$curLv] : 150;

        $outreach = $this->scalar_int("SELECT COUNT(*) FROM user_web WHERE advisorID = ?", array($userID))
            + $this->scalar_int("SELECT COUNT(*) FROM referrals WHERE userID = ?", array($userID))
            + $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_say_hi'", array($userID));

        $prudentialActs = $this->scalar_int("SELECT COUNT(*) FROM attendance WHERE userID = ?", array($userID))
            + $this->scalar_int("SELECT COUNT(*) FROM progress WHERE userID = ? AND stats = 'A'", array($userID))
            + $this->scalar_int("SELECT COUNT(*) FROM polis_answer WHERE userID = ?", array($userID))
            + $this->scalar_int("SELECT COUNT(*) FROM checkfin_answer WHERE userID = ?", array($userID));

        $greenActs = $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key NOT LIKE 'prio_%'", array($userID));

        return array(
            'current_level'   => $curLv,
            'next_level'      => $nextLv,
            'is_max_level'    => ($curLv >= 5),
            'outreach'        => array(
                'cur'    => $outreach,
                'target' => $target,
                'pct'    => min(100, (int) round(($outreach / max(1, $target)) * 100)),
            ),
            'prudential_acts' => array(
                'cur'    => $prudentialActs,
                'target' => $target,
                'pct'    => min(100, (int) round(($prudentialActs / max(1, $target)) * 100)),
            ),
            'green_acts'      => array(
                'cur'    => $greenActs,
                'target' => $target,
                'pct'    => min(100, (int) round(($greenActs / max(1, $target)) * 100)),
            ),
        );
    }

    /**
     * 100% real Town Hall / Leaderboard query supporting period (month|ytd|all) and metric (konsisten|points|activity|api|case).
     */
    public function get_leaderboard_connectors($period = 'month', $metric = 'konsisten', $limit = 20)
    {
        // Backward compatibility: older callers passed ($period, $limit)
        if (is_int($metric) || ctype_digit((string) $metric)) {
            $limit = (int) $metric;
            $metric = 'konsisten';
        }

        $period = in_array($period, array('month', 'ytd', 'all'), true) ? $period : 'month';
        $metric = in_array($metric, array('konsisten', 'points', 'activity', 'api', 'case'), true) ? $metric : 'konsisten';
        $limit = max(1, min(50, (int) $limit));

        $nowYm = date('Y-m');
        $nowY = date('Y');
        if ($period === 'month') {
            $startDt = $nowYm . '-01 00:00:00';
            $startDate = $nowYm . '-01';
            $elapsedDays = max(1, (int) date('j'));
        } elseif ($period === 'ytd') {
            $startDt = $nowY . '-01-01 00:00:00';
            $startDate = $nowY . '-01-01';
            $elapsedDays = max(1, (int) date('z') + 1);
        } else {
            $startDt = null;
            $startDate = null;
            $elapsedDays = 365;
        }

        $attWhere = $startDt !== null ? " AND attendanceDt >= " . $this->db->escape($startDt) : "";
        $progWhere = $startDt !== null ? " AND progressDt >= " . $this->db->escape($startDt) : "";
        $hlWhere = $startDate !== null ? " AND log_date >= " . $this->db->escape($startDate) : "";
        $phWhere = $startDt !== null ? " AND last_update >= " . $this->db->escape($startDt) : "";
        $nasWhere = $startDt !== null ? " AND last_update >= " . $this->db->escape($startDt) : "";

        $apiNumExpr = "CASE WHEN REPLACE(REPLACE(TRIM(COALESCE(api, '')), '.', ''), ',', '') REGEXP '^[0-9]+$'
                       THEN CAST(REPLACE(REPLACE(TRIM(COALESCE(api, '')), '.', ''), ',', '') AS DECIMAL(20,0))
                       ELSE 0 END";

        $sql = "
            SELECT
                u.userID,
                u.employee_name,
                u.Photo,
                u.Position,
                gp.job_key,
                (GREATEST(COALESCE(u.tmp_poin, 0), COALESCE(u.poin, 0)) + COALESCE(u.poin_master, 0) + COALESCE(gp.xp_bonus, 0)) AS all_points,
                COALESCE(act_days.active_days, 0) AS active_days,
                COALESCE(att_agg.att_cnt, 0) AS att_cnt,
                COALESCE(prog_agg.prog_cnt, 0) AS prog_cnt,
                COALESCE(hl_agg.hl_cnt, 0) AS hl_cnt,
                COALESCE(ph_agg.period_poin, 0) AS period_poin,
                COALESCE(nas_agg.total_api, 0) AS total_api,
                COALESCE(nas_agg.total_case, 0) AS total_case
            FROM user_web u
            LEFT JOIN cc_growthhub_profile gp ON gp.userID = u.userID
            LEFT JOIN (
                SELECT d.userID, COUNT(DISTINCT d.act_day) AS active_days
                FROM (
                    SELECT userID, DATE(attendanceDt) AS act_day FROM attendance WHERE attendanceDt IS NOT NULL {$attWhere}
                    UNION
                    SELECT userID, log_date AS act_day FROM cc_growthhub_habit_logs WHERE habit_key NOT LIKE 'prio_%' {$hlWhere}
                ) d
                GROUP BY d.userID
            ) act_days ON act_days.userID = u.userID
            LEFT JOIN (
                SELECT userID, COUNT(*) AS att_cnt FROM attendance WHERE attendanceDt IS NOT NULL {$attWhere} GROUP BY userID
            ) att_agg ON att_agg.userID = u.userID
            LEFT JOIN (
                SELECT userID, COUNT(*) AS prog_cnt FROM progress WHERE progressDt IS NOT NULL {$progWhere} GROUP BY userID
            ) prog_agg ON prog_agg.userID = u.userID
            LEFT JOIN (
                SELECT userID, COUNT(*) AS hl_cnt FROM cc_growthhub_habit_logs WHERE habit_key NOT LIKE 'prio_%' {$hlWhere} GROUP BY userID
            ) hl_agg ON hl_agg.userID = u.userID
            LEFT JOIN (
                SELECT userID, SUM(COALESCE(poin, 0)) AS period_poin FROM poin_hists WHERE stats = 'A' {$phWhere} GROUP BY userID
            ) ph_agg ON ph_agg.userID = u.userID
            LEFT JOIN (
                SELECT advisorID AS userID, COUNT(*) AS total_case, SUM({$apiNumExpr}) AS total_api
                FROM user_web
                WHERE Position = 'Nasabah' AND advisorID IS NOT NULL {$nasWhere}
                GROUP BY advisorID
            ) nas_agg ON nas_agg.userID = u.userID
            WHERE u.active = 1
              AND u.employee_name IS NOT NULL
              AND TRIM(u.employee_name) != ''
              AND u.Position IN ('Advisor', 'Partner')
        ";

        if ($metric === 'points') {
            $orderExpr = ($period === 'all') ? "all_points DESC" : "period_poin DESC, all_points DESC";
        } elseif ($metric === 'activity') {
            $orderExpr = "(COALESCE(att_agg.att_cnt, 0) + COALESCE(prog_agg.prog_cnt, 0) + COALESCE(hl_agg.hl_cnt, 0)) DESC, all_points DESC";
        } elseif ($metric === 'api') {
            $orderExpr = "total_api DESC, total_case DESC, all_points DESC";
        } elseif ($metric === 'case') {
            $orderExpr = "total_case DESC, total_api DESC, all_points DESC";
        } else {
            $orderExpr = "active_days DESC, (COALESCE(att_agg.att_cnt, 0) + COALESCE(prog_agg.prog_cnt, 0)) DESC, all_points DESC";
        }

        $sql .= " ORDER BY {$orderExpr}, u.userID ASC LIMIT ?";
        $rows = $this->db->query($sql, array($limit))->result_array();

        // Find max value for proportional bar scaling on non-percentage metrics
        $maxMetricVal = 0;
        foreach ($rows as $r) {
            $v = $this->extract_connector_metric_val($r, $period, $metric, $elapsedDays);
            if ($v > $maxMetricVal) {
                $maxMetricVal = $v;
            }
        }

        $masterJobs = $this->get_master_jobs_map();
        $out = array();
        foreach ($rows as $idx => $r) {
            $jobKey = !empty($r['job_key']) ? strtolower(trim((string) $r['job_key'])) : '';
            if ($jobKey !== '' && isset($masterJobs[$jobKey])) {
                $jobLabel = trim((string) ($masterJobs[$jobKey]['job_name'] ?? '')) ?: ucfirst($jobKey);
                $jobIcon = strtolower(trim((string) ($masterJobs[$jobKey]['icon_key'] ?? $jobKey))) ?: $jobKey;
            } else {
                $jobLabel = trim((string) ($r['Position'] ?? '')) ?: 'Advisor';
                $jobIcon = $jobKey !== '' ? $jobKey : 'star';
            }

            $activeDays = (int) ($r['active_days'] ?? 0);
            $consistency = min(100, (int) round(($activeDays / max(1, $elapsedDays)) * 100));
            $points = ($period === 'all') ? (int) ($r['all_points'] ?? 0) : (int) ($r['period_poin'] ?? 0);
            $activity = (int) ($r['att_cnt'] ?? 0) + (int) ($r['prog_cnt'] ?? 0) + (int) ($r['hl_cnt'] ?? 0);
            $totalApi = (float) ($r['total_api'] ?? 0);
            $totalCase = (int) ($r['total_case'] ?? 0);

            $metricVal = $this->extract_connector_metric_val($r, $period, $metric, $elapsedDays);
            if ($metric === 'konsisten') {
                $barPct = $consistency;
                $metricLabel = $consistency . '%';
            } elseif ($metric === 'points') {
                $barPct = $maxMetricVal > 0 ? min(100, (int) round(($metricVal / $maxMetricVal) * 100)) : 0;
                $metricLabel = number_format((int) $points, 0, ',', '.') . ' pts';
            } elseif ($metric === 'activity') {
                $barPct = $maxMetricVal > 0 ? min(100, (int) round(($metricVal / $maxMetricVal) * 100)) : 0;
                $metricLabel = number_format($activity, 0, ',', '.') . ' akt';
            } elseif ($metric === 'api') {
                $barPct = $maxMetricVal > 0 ? min(100, (int) round(($metricVal / $maxMetricVal) * 100)) : 0;
                if ($totalApi >= 1000000000) {
                    $metricLabel = 'Rp ' . number_format($totalApi / 1000000000, 1, ',', '.') . 'M';
                } elseif ($totalApi >= 1000000) {
                    $metricLabel = 'Rp ' . number_format($totalApi / 1000000, 1, ',', '.') . 'Jt';
                } else {
                    $metricLabel = 'Rp ' . number_format($totalApi, 0, ',', '.');
                }
            } else {
                $barPct = $maxMetricVal > 0 ? min(100, (int) round(($metricVal / $maxMetricVal) * 100)) : 0;
                $metricLabel = number_format($totalCase, 0, ',', '.') . ' case';
            }

            $photoUrl = $this->resolve_photo_url($r['Photo'] ?? '');

            $out[] = array(
                'rank'         => $idx + 1,
                'userID'       => (int) $r['userID'],
                'name'         => trim((string) $r['employee_name']),
                'photo'        => $photoUrl !== '' ? basename((string) $r['Photo']) : '',
                'photo_url'    => $photoUrl,
                'job_key'      => $jobKey,
                'job_icon'     => $jobIcon,
                'job'          => $jobLabel,
                'points'       => $points,
                'all_points'   => (int) ($r['all_points'] ?? 0),
                'activity'     => $activity,
                'api'          => $totalApi,
                'cases'        => $totalCase,
                'active_days'  => $activeDays,
                'consistency'  => $consistency,
                'metric_value' => $metricVal,
                'metric_label' => $metricLabel,
                'bar_pct'      => $barPct,
            );
        }

        return $out;
    }

    private function extract_connector_metric_val($r, $period, $metric, $elapsedDays)
    {
        if ($metric === 'points') {
            return ($period === 'all') ? (int) ($r['all_points'] ?? 0) : (int) ($r['period_poin'] ?? 0);
        }
        if ($metric === 'activity') {
            return (int) ($r['att_cnt'] ?? 0) + (int) ($r['prog_cnt'] ?? 0) + (int) ($r['hl_cnt'] ?? 0);
        }
        if ($metric === 'api') {
            return (float) ($r['total_api'] ?? 0);
        }
        if ($metric === 'case') {
            return (int) ($r['total_case'] ?? 0);
        }
        return min(100, (int) round(((int) ($r['active_days'] ?? 0) / max(1, $elapsedDays)) * 100));
    }

    /**
     * Evaluate all 16 Town Hall medals dynamically from real advisor_portal_db counts.
     */
    public function get_user_medals($userID)
    {
        $userID = (int) $userID;
        $profile = $this->get_user_profile($userID);
        $realXp = (int) ($profile['total_xp'] ?? 0);

        $userRow = $this->db->select('userID, tgl_bergabung, active')
            ->where('userID', $userID)->get('user_web')->row_array();
        $joinedEarly = false;
        if (is_array($userRow)) {
            $tgl = trim((string) ($userRow['tgl_bergabung'] ?? ''));
            if ($tgl !== '' && strtotime($tgl) !== false && strtotime($tgl) <= strtotime('2025-12-31')) {
                $joinedEarly = true;
            } elseif ((int) ($userRow['userID'] ?? 0) > 0 && (int) ($userRow['userID'] ?? 0) <= 50 && (int) ($userRow['active'] ?? 0) === 1) {
                $joinedEarly = true;
            }
        }

        $refCnt = $this->scalar_int("SELECT COUNT(*) FROM referrals WHERE userID = ?", array($userID));
        $partnerCnt = $this->scalar_int("SELECT COUNT(*) FROM user_web WHERE advisorID = ? AND Position = 'Partner'", array($userID));
        $nasabahCnt = $this->scalar_int("SELECT COUNT(*) FROM user_web WHERE advisorID = ? AND Position = 'Nasabah'", array($userID));
        $prospectAll = $this->scalar_int("SELECT COUNT(*) FROM user_web WHERE advisorID = ?", array($userID));
        $apiRow = $this->db->query(
            "SELECT COALESCE(SUM(
                CASE WHEN REPLACE(REPLACE(TRIM(COALESCE(api, '')), '.', ''), ',', '') REGEXP '^[0-9]+$'
                     THEN CAST(REPLACE(REPLACE(TRIM(COALESCE(api, '')), '.', ''), ',', '') AS DECIMAL(20,0))
                     ELSE 0 END
            ), 0) AS total_api
             FROM user_web WHERE advisorID = ? AND Position = 'Nasabah'",
            array($userID)
        )->row_array();
        $totalApi = (float) ($apiRow['total_api'] ?? 0);
        $apiJt = (int) floor($totalApi / 1000000);

        $attCnt = $this->scalar_int("SELECT COUNT(*) FROM attendance WHERE userID = ?", array($userID));
        $progAll = $this->scalar_int("SELECT COUNT(*) FROM progress WHERE userID = ?", array($userID));
        $progApproved = $this->scalar_int("SELECT COUNT(*) FROM progress WHERE userID = ? AND stats = 'A'", array($userID));
        $polisCnt = $this->scalar_int("SELECT COUNT(*) FROM polis_answer WHERE userID = ?", array($userID));
        $checkfinCnt = $this->scalar_int("SELECT COUNT(*) FROM checkfin_answer WHERE userID = ?", array($userID));
        $questCnt = $this->scalar_int("SELECT COUNT(*) FROM user_quests WHERE userID = ?", array($userID));
        $chatCnt = $this->scalar_int("SELECT COUNT(*) FROM chats WHERE userID = ? AND is_ai = 0", array((string) $userID));

        $hlSayHi = $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_say_hi'", array($userID));
        $hlF2f = $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_f2f'", array($userID));
        $hlLearn = $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_learn'", array($userID));
        $hlAi = $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_ai'", array($userID));

        $activeDays = $this->scalar_int(
            "SELECT COUNT(DISTINCT d.act_day) FROM (
                SELECT DATE(attendanceDt) AS act_day FROM attendance WHERE userID = ? AND attendanceDt IS NOT NULL
                UNION
                SELECT log_date AS act_day FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key NOT LIKE 'prio_%'
            ) d",
            array($userID, $userID)
        );

        $outreachCnt = $prospectAll + $refCnt + $hlSayHi;
        $convCnt = $progAll + $hlF2f;
        $learnCnt = $attCnt + $questCnt + $hlLearn;
        $teamCnt = $refCnt + $partnerCnt;
        $protectCnt = $polisCnt + $checkfinCnt + $nasabahCnt;
        $aiCnt = $chatCnt + $hlAi;

        $metricValues = array(
            'joined_early'      => $joinedEarly ? 1 : 0,
            'referrals'         => $refCnt,
            'api_million'       => $apiJt,
            'partners'          => $partnerCnt,
            'outreach'          => $outreachCnt,
            'conversation'      => $convCnt,
            'learning'          => $learnCnt,
            'total_xp'          => $realXp,
            'team_builder'      => $teamCnt,
            'approved_progress' => $progApproved,
            'attendance'        => $attCnt,
            'client_protector'  => $protectCnt,
            'quests_completed'  => $questCnt,
            'active_days'       => $activeDays,
            'nasabah'           => $nasabahCnt,
            'ai_reflection'     => $aiCnt,
        );

        $masterRows = array();
        if ($this->db->table_exists('cc_growthhub_master_medals')) {
            $masterRows = $this->db->where('is_active', 1)
                ->order_by('sort_order', 'ASC')
                ->order_by('id', 'ASC')
                ->get('cc_growthhub_master_medals')
                ->result_array();
        } elseif (function_exists('cc_gh_default_medals_seed')) {
            $masterRows = cc_gh_default_medals_seed();
        }

        $medals = array();
        foreach ($masterRows as $d) {
            $mKey = strtolower(trim((string) ($d['metric_key'] ?? 'outreach')));
            $cur = isset($metricValues[$mKey]) ? (int) $metricValues[$mKey] : 0;
            $target = max(1, (int) ($d['target_value'] ?? 1));
            $unit = trim((string) ($d['unit_label'] ?? ''));
            $earned = ($cur >= $target);

            if ($mKey === 'joined_early') {
                $progLabel = $earned ? 'Tercapai' : ($unit !== '' ? $unit : 'Early Member');
            } elseif ($mKey === 'total_xp') {
                $targetFmt = ($target >= 1000 && $target % 1000 === 0)
                    ? ((int) ($target / 1000) . 'rb')
                    : number_format($target, 0, ',', '.');
                $progLabel = number_format($cur, 0, ',', '.') . '/' . $targetFmt . ($unit !== '' ? ' ' . $unit : ' XP');
            } else {
                $progLabel = $cur . '/' . $target . ($unit !== '' ? ' ' . $unit : '');
            }

            $l1 = (string) ($d['name_line1'] ?? '');
            $l2 = (string) ($d['name_line2'] ?? '');
            $medals[] = array(
                'key'            => (string) ($d['medal_key'] ?? ''),
                'img'            => basename((string) ($d['img_file'] ?? 'medal_01_founding_father.png')),
                'name'           => trim($l1 . ' ' . $l2),
                'name_line1'     => $l1,
                'name_line2'     => $l2,
                'earned'         => $earned,
                'current'        => $cur,
                'target'         => $target,
                'progress_label' => $progLabel,
            );
        }

        return $medals;
    }

    /**
     * 100% real multi-month Activity Stats for Overview (9A), Detail Calendar (9B), and History (9C).
     */
    public function get_activity_stats($userID, $monthYm = null, $range = 'monthly', $histEndYm = null, $trendMonths = 3)
    {
        $userID = (int) $userID;
        $nowYm = date('Y-m');
        $today = date('Y-m-d');
        $trendMonths = ((int) $trendMonths === 6) ? 6 : 3;

        if (!is_string($monthYm) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $monthYm)) {
            $monthYm = $nowYm;
        }
        $range = in_array($range, array('weekly', 'monthly', 'all'), true) ? $range : 'monthly';
        if (!is_string($histEndYm) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $histEndYm)) {
            $histEndYm = $nowYm;
        }

        // Build 7 months ending at current month (so M-5..M-0 all have prior-month delta baselines)
        $curTs = strtotime($nowYm . '-01');
        $curWindowStart = date('Y-m-01', strtotime('-6 months', $curTs));
        $curWindowEnd = date('Y-m-t', $curTs);
        $monthlySeries = $this->query_monthly_activity_buckets($userID, $curWindowStart, $curWindowEnd);

        $curYm = date('Y-m', $curTs);
        $prevYm = date('Y-m', strtotime('-1 month', $curTs));
        $curBucket = $monthlySeries[$curYm] ?? array('say_hi' => 0, 'conv' => 0, 'learn' => 0, 'ai' => 0, 'total' => 0);
        $prevBucket = $monthlySeries[$prevYm] ?? array('say_hi' => 0, 'conv' => 0, 'learn' => 0, 'ai' => 0, 'total' => 0);

        $dSayHi = $this->format_delta($curBucket['say_hi'], $prevBucket['say_hi']);
        $dConv = $this->format_delta($curBucket['conv'], $prevBucket['conv']);
        $dLearn = $this->format_delta($curBucket['learn'], $prevBucket['learn']);
        $dAi = $this->format_delta($curBucket['ai'], $prevBucket['ai']);

        // Real 3-month or 6-month trend ending at current month
        $trend = array();
        for ($offset = $trendMonths - 1; $offset >= 0; $offset--) {
            $mTs = strtotime('-' . $offset . ' months', $curTs);
            $pTs = strtotime('-' . ($offset + 1) . ' months', $curTs);
            $ymKey = date('Y-m', $mTs);
            $pKey = date('Y-m', $pTs);
            $curTot = (int) ($monthlySeries[$ymKey]['total'] ?? 0);
            $prevTot = (int) ($monthlySeries[$pKey]['total'] ?? 0);
            $d = $this->format_delta($curTot, $prevTot);
            $trend[] = array(
                'ym'    => $ymKey,
                'label' => date('M y', $mTs),
                'pct'   => $d['label'],
                'dir'   => $d['dir'],
                'val'   => $curTot,
            );
        }

        // Real this-month & last-month core completion % (active days across 4 core categories / (4 * elapsedDays))
        $curDetail = $this->build_month_detail($userID, $curYm, $today);
        $prevDetail = $this->build_month_detail($userID, $prevYm, $today);
        $elapsedCur = max(1, (int) date('j'));
        $curSumDays = $curDetail['sum_category_days'];
        $completion = min(100, (int) round(($curSumDays / (4 * $elapsedCur)) * 100));
        $prevDaysInMonth = max(1, (int) $prevDetail['days_in_month']);
        $prevCompletion = min(100, (int) round(($prevDetail['sum_category_days'] / (4 * $prevDaysInMonth)) * 100));
        $compDelta = $this->format_delta($completion, $prevCompletion);

        // Detail Tab (9B) for requested ?month=YYYY-MM
        $detail = ($monthYm === $curYm) ? $curDetail : $this->build_month_detail($userID, $monthYm, $today);

        // History Tab (9C) bars & comparison for requested ?range=weekly|monthly|all & ?end=YYYY-MM
        $history = $this->build_history_series($userID, $range, $histEndYm);

        return array(
            'say_hi'           => array('value' => (int) $curBucket['say_hi'], 'prev' => (int) $prevBucket['say_hi'], 'delta' => $dSayHi['label'], 'dir' => $dSayHi['dir']),
            'conversation'     => array('value' => (int) $curBucket['conv'],   'prev' => (int) $prevBucket['conv'],   'delta' => $dConv['label'],  'dir' => $dConv['dir']),
            'learning'         => array('value' => (int) $curBucket['learn'],  'prev' => (int) $prevBucket['learn'],  'delta' => $dLearn['label'], 'dir' => $dLearn['dir']),
            'ai_reflect'       => array('value' => (int) $curBucket['ai'],     'prev' => (int) $prevBucket['ai'],     'delta' => $dAi['label'],    'dir' => $dAi['dir']),
            'completion'       => $completion,
            'completion_delta' => $compDelta['label'],
            'completion_dir'   => $compDelta['dir'],
            'trend_months'     => $trendMonths,
            'trend'            => $trend,
            'detail'           => $detail,
            'monthly_bars'     => $history['bars'],
            'history'          => $history,
        );
    }

    private function query_monthly_activity_buckets($userID, $startDate, $endDate)
    {
        $startDt = $startDate . ' 00:00:00';
        $endDt = $endDate . ' 23:59:59';

        $prospYm = $this->map_ym_counts(
            "SELECT DATE_FORMAT(last_update, '%Y-%m') AS ym, COUNT(*) AS cnt
             FROM user_web WHERE advisorID = ? AND last_update BETWEEN ? AND ? GROUP BY ym",
            array($userID, $startDt, $endDt)
        );
        $refYm = $this->map_ym_counts(
            "SELECT DATE_FORMAT(last_update, '%Y-%m') AS ym, COUNT(*) AS cnt
             FROM referrals WHERE userID = ? AND last_update BETWEEN ? AND ? GROUP BY ym",
            array($userID, $startDt, $endDt)
        );
        $hlSayHiYm = $this->map_ym_counts(
            "SELECT DATE_FORMAT(log_date, '%Y-%m') AS ym, COUNT(*) AS cnt
             FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_say_hi' AND log_date BETWEEN ? AND ? GROUP BY ym",
            array($userID, $startDate, $endDate)
        );

        $progYm = $this->map_ym_counts(
            "SELECT DATE_FORMAT(progressDt, '%Y-%m') AS ym, COUNT(*) AS cnt
             FROM progress WHERE userID = ? AND progressDt BETWEEN ? AND ? GROUP BY ym",
            array($userID, $startDt, $endDt)
        );
        $hlF2fYm = $this->map_ym_counts(
            "SELECT DATE_FORMAT(log_date, '%Y-%m') AS ym, COUNT(*) AS cnt
             FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_f2f' AND log_date BETWEEN ? AND ? GROUP BY ym",
            array($userID, $startDate, $endDate)
        );

        $attYm = $this->map_ym_counts(
            "SELECT DATE_FORMAT(attendanceDt, '%Y-%m') AS ym, COUNT(*) AS cnt
             FROM attendance WHERE userID = ? AND attendanceDt BETWEEN ? AND ? GROUP BY ym",
            array($userID, $startDt, $endDt)
        );
        $uqYm = $this->map_ym_counts(
            "SELECT DATE_FORMAT(last_update, '%Y-%m') AS ym, COUNT(*) AS cnt
             FROM user_quests WHERE userID = ? AND last_update BETWEEN ? AND ? GROUP BY ym",
            array($userID, $startDt, $endDt)
        );
        $hlLearnYm = $this->map_ym_counts(
            "SELECT DATE_FORMAT(log_date, '%Y-%m') AS ym, COUNT(*) AS cnt
             FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_learn' AND log_date BETWEEN ? AND ? GROUP BY ym",
            array($userID, $startDate, $endDate)
        );

        $chatYm = $this->map_ym_counts(
            "SELECT DATE_FORMAT(last_update, '%Y-%m') AS ym, COUNT(*) AS cnt
             FROM chats WHERE userID = ? AND is_ai = 0 AND last_update BETWEEN ? AND ? GROUP BY ym",
            array((string) $userID, $startDt, $endDt)
        );
        $hlAiYm = $this->map_ym_counts(
            "SELECT DATE_FORMAT(log_date, '%Y-%m') AS ym, COUNT(*) AS cnt
             FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_ai' AND log_date BETWEEN ? AND ? GROUP BY ym",
            array($userID, $startDate, $endDate)
        );

        $allYms = array_unique(array_merge(
            array_keys($prospYm), array_keys($refYm), array_keys($hlSayHiYm),
            array_keys($progYm), array_keys($hlF2fYm),
            array_keys($attYm), array_keys($uqYm), array_keys($hlLearnYm),
            array_keys($chatYm), array_keys($hlAiYm)
        ));

        $buckets = array();
        foreach ($allYms as $ym) {
            $sayHi = (int) ($prospYm[$ym] ?? 0) + (int) ($refYm[$ym] ?? 0) + (int) ($hlSayHiYm[$ym] ?? 0);
            $conv = (int) ($progYm[$ym] ?? 0) + (int) ($hlF2fYm[$ym] ?? 0);
            $learn = (int) ($attYm[$ym] ?? 0) + (int) ($uqYm[$ym] ?? 0) + (int) ($hlLearnYm[$ym] ?? 0);
            $ai = (int) ($chatYm[$ym] ?? 0) + (int) ($hlAiYm[$ym] ?? 0);
            $buckets[$ym] = array(
                'say_hi' => $sayHi,
                'conv'   => $conv,
                'learn'  => $learn,
                'ai'     => $ai,
                'total'  => $sayHi + $conv + $learn + $ai,
            );
        }
        return $buckets;
    }

    private function query_category_active_days_in_month($userID, $monthYm)
    {
        $ts = strtotime($monthYm . '-01');
        $startDate = date('Y-m-01', $ts);
        $endDate = date('Y-m-t', $ts);
        $startDt = $startDate . ' 00:00:00';
        $endDt = $endDate . ' 23:59:59';

        $sayHiDays = $this->map_day_set(
            "SELECT DISTINCT d FROM (
                SELECT DAY(last_update) AS d FROM user_web WHERE advisorID = ? AND last_update BETWEEN ? AND ?
                UNION
                SELECT DAY(last_update) AS d FROM referrals WHERE userID = ? AND last_update BETWEEN ? AND ?
                UNION
                SELECT DAY(log_date) AS d FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_say_hi' AND log_date BETWEEN ? AND ?
            ) t",
            array($userID, $startDt, $endDt, $userID, $startDt, $endDt, $userID, $startDate, $endDate)
        );

        $learnDays = $this->map_day_set(
            "SELECT DISTINCT d FROM (
                SELECT DAY(attendanceDt) AS d FROM attendance WHERE userID = ? AND attendanceDt BETWEEN ? AND ?
                UNION
                SELECT DAY(last_update) AS d FROM user_quests WHERE userID = ? AND last_update BETWEEN ? AND ?
                UNION
                SELECT DAY(log_date) AS d FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_learn' AND log_date BETWEEN ? AND ?
            ) t",
            array($userID, $startDt, $endDt, $userID, $startDt, $endDt, $userID, $startDate, $endDate)
        );

        $convDays = $this->map_day_set(
            "SELECT DISTINCT d FROM (
                SELECT DAY(progressDt) AS d FROM progress WHERE userID = ? AND progressDt BETWEEN ? AND ?
                UNION
                SELECT DAY(log_date) AS d FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_f2f' AND log_date BETWEEN ? AND ?
            ) t",
            array($userID, $startDt, $endDt, $userID, $startDate, $endDate)
        );

        $aiDays = $this->map_day_set(
            "SELECT DISTINCT d FROM (
                SELECT DAY(last_update) AS d FROM chats WHERE userID = ? AND is_ai = 0 AND last_update BETWEEN ? AND ?
                UNION
                SELECT DAY(log_date) AS d FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_ai' AND log_date BETWEEN ? AND ?
            ) t",
            array((string) $userID, $startDt, $endDt, $userID, $startDate, $endDate)
        );

        $anyHabitDays = $this->map_day_set(
            "SELECT DISTINCT DAY(log_date) AS d FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key NOT LIKE 'prio_%' AND log_date BETWEEN ? AND ?",
            array($userID, $startDate, $endDate)
        );

        $overall = $sayHiDays + $learnDays + $convDays + $aiDays + $anyHabitDays;

        return array(
            'say_hi'  => $sayHiDays,
            'learn'   => $learnDays,
            'conv'    => $convDays,
            'ai'      => $aiDays,
            'overall' => $overall,
        );
    }

    private function build_month_detail($userID, $monthYm, $today)
    {
        $ts = strtotime($monthYm . '-01');
        $daysInMonth = (int) date('t', $ts);
        $firstWeekday = (int) date('N', $ts); // 1=Mon .. 7=Sun
        $prevYm = date('Y-m', strtotime('-1 month', $ts));
        $nextYm = date('Y-m', strtotime('+1 month', $ts));

        $curSets = $this->query_category_active_days_in_month($userID, $monthYm);
        $prevSets = $this->query_category_active_days_in_month($userID, $prevYm);

        $calendar = array();
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dayDate = sprintf('%s-%02d', $monthYm, $d);
            if (isset($curSets['say_hi'][$d])) {
                $calendar[$d] = 'ok';
            } elseif ($dayDate < $today) {
                $calendar[$d] = 'miss';
            } else {
                $calendar[$d] = 'dot';
            }
        }

        $dOverall = $this->format_delta(count($curSets['overall']), count($prevSets['overall']));
        $dSayHi = $this->format_delta(count($curSets['say_hi']), count($prevSets['say_hi']));
        $dLearn = $this->format_delta(count($curSets['learn']), count($prevSets['learn']));
        $dConv = $this->format_delta(count($curSets['conv']), count($prevSets['conv']));
        $dAi = $this->format_delta(count($curSets['ai']), count($prevSets['ai']));

        $sumCatDays = count($curSets['say_hi']) + count($curSets['learn']) + count($curSets['conv']) + count($curSets['ai']);

        return array(
            'month_ym'          => $monthYm,
            'month_label'       => date('F Y', $ts),
            'prev_month_ym'     => $prevYm,
            'next_month_ym'     => $nextYm,
            'days_in_month'     => $daysInMonth,
            'first_weekday'     => $firstWeekday,
            'overall_active'    => count($curSets['overall']),
            'overall_delta'     => $dOverall['label'],
            'overall_dir'       => $dOverall['dir'],
            'calendar'          => $calendar,
            'sum_category_days' => $sumCatDays,
            'categories'        => array(
                'say_hi' => array(
                    'title'       => 'Say Hi',
                    'target'      => 'Target: 3 orang / hari',
                    'icon'        => 'people',
                    'active_days' => count($curSets['say_hi']),
                    'days'        => $daysInMonth,
                    'delta'       => $dSayHi['label'],
                    'dir'         => $dSayHi['dir'],
                ),
                'learning' => array(
                    'title'       => 'Learning',
                    'target'      => 'Target: 1 belajar / hari',
                    'icon'        => 'book',
                    'active_days' => count($curSets['learn']),
                    'days'        => $daysInMonth,
                    'delta'       => $dLearn['label'],
                    'dir'         => $dLearn['dir'],
                ),
                'conversation' => array(
                    'title'       => 're-Connect',
                    'target'      => 'Target: 1 re-Connect / hari',
                    'icon'        => 'chat',
                    'active_days' => count($curSets['conv']),
                    'days'        => $daysInMonth,
                    'delta'       => $dConv['label'],
                    'dir'         => $dConv['dir'],
                ),
                'ai_reflect' => array(
                    'title'       => 'Open Market',
                    'target'      => 'Target: 1 open market / hari',
                    'icon'        => 'robot',
                    'active_days' => count($curSets['ai']),
                    'days'        => $daysInMonth,
                    'delta'       => $dAi['label'],
                    'dir'         => $dAi['dir'],
                ),
            ),
        );
    }

    private function query_window_activity_counts($userID, $startDate, $endDate)
    {
        $startDt = $startDate . ' 00:00:00';
        $endDt = $endDate . ' 23:59:59';

        $sayHi = $this->scalar_int("SELECT COUNT(*) FROM user_web WHERE advisorID = ? AND last_update BETWEEN ? AND ?", array($userID, $startDt, $endDt))
            + $this->scalar_int("SELECT COUNT(*) FROM referrals WHERE userID = ? AND last_update BETWEEN ? AND ?", array($userID, $startDt, $endDt))
            + $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_say_hi' AND log_date BETWEEN ? AND ?", array($userID, $startDate, $endDate));

        $conv = $this->scalar_int("SELECT COUNT(*) FROM progress WHERE userID = ? AND progressDt BETWEEN ? AND ?", array($userID, $startDt, $endDt))
            + $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_f2f' AND log_date BETWEEN ? AND ?", array($userID, $startDate, $endDate));

        $learn = $this->scalar_int("SELECT COUNT(*) FROM attendance WHERE userID = ? AND attendanceDt BETWEEN ? AND ?", array($userID, $startDt, $endDt))
            + $this->scalar_int("SELECT COUNT(*) FROM user_quests WHERE userID = ? AND last_update BETWEEN ? AND ?", array($userID, $startDt, $endDt))
            + $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_learn' AND log_date BETWEEN ? AND ?", array($userID, $startDate, $endDate));

        $ai = $this->scalar_int("SELECT COUNT(*) FROM chats WHERE userID = ? AND is_ai = 0 AND last_update BETWEEN ? AND ?", array((string) $userID, $startDt, $endDt))
            + $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_ai' AND log_date BETWEEN ? AND ?", array($userID, $startDate, $endDate));

        return array(
            'say_hi' => $sayHi,
            'conv'   => $conv,
            'learn'  => $learn,
            'ai'     => $ai,
            'total'  => $sayHi + $conv + $learn + $ai,
        );
    }

    private function build_history_series($userID, $range, $histEndYm)
    {
        $endTs = strtotime($histEndYm . '-01');
        $bars = array();

        if ($range === 'weekly') {
            $week = $this->get_iso_week_dates();
            $curMonTs = strtotime($week['monday']);
            for ($w = 4; $w >= 0; $w--) {
                $wStartTs = strtotime('-' . ($w * 7) . ' days', $curMonTs);
                $wEndTs = strtotime('+6 days', $wStartTs);
                $c = $this->query_window_activity_counts($userID, date('Y-m-d', $wStartTs), date('Y-m-d', $wEndTs));
                $bars[] = array(
                    'label'  => date('d M', $wStartTs),
                    'total'  => $c['total'],
                    'say_hi' => $c['say_hi'],
                    'conv'   => $c['conv'],
                    'learn'  => $c['learn'],
                    'ai'     => $c['ai'],
                );
            }
            $firstLabel = date('d M Y', strtotime('-28 days', $curMonTs));
            $lastLabel = date('d M Y', strtotime('+6 days', $curMonTs));
            $rangeLabel = $firstLabel . ' - ' . $lastLabel;
            $curHead = 'This Week';
            $curSub = '(' . $bars[4]['label'] . ')';
            $prevHead = 'Last Week';
            $prevSub = '(' . $bars[3]['label'] . ')';
            $vsLabel = 'vs Last Week';
        } elseif ($range === 'all') {
            // Last 5 quarters ending at current quarter
            $curY = (int) date('Y');
            $curQ = (int) ceil(((int) date('n')) / 3);
            for ($qOff = 4; $qOff >= 0; $qOff--) {
                $qIndex = ($curY * 4 + ($curQ - 1)) - $qOff;
                $y = (int) floor($qIndex / 4);
                $q = ($qIndex % 4) + 1;
                $mStart = ($q - 1) * 3 + 1;
                $mEnd = $mStart + 2;
                $sDate = sprintf('%04d-%02d-01', $y, $mStart);
                $eDate = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $y, $mEnd)));
                $c = $this->query_window_activity_counts($userID, $sDate, $eDate);
                $bars[] = array(
                    'label'  => 'Q' . $q . " '" . substr((string) $y, 2),
                    'total'  => $c['total'],
                    'say_hi' => $c['say_hi'],
                    'conv'   => $c['conv'],
                    'learn'  => $c['learn'],
                    'ai'     => $c['ai'],
                );
            }
            $rangeLabel = $bars[0]['label'] . ' - ' . $bars[4]['label'];
            $curHead = 'This Quarter';
            $curSub = '(' . $bars[4]['label'] . ')';
            $prevHead = 'Last Quarter';
            $prevSub = '(' . $bars[3]['label'] . ')';
            $vsLabel = 'vs Last Quarter';
        } else {
            // 5 calendar months ending at $histEndYm
            $startTs = strtotime('-4 months', $endTs);
            $buckets = $this->query_monthly_activity_buckets($userID, date('Y-m-01', $startTs), date('Y-m-t', $endTs));
            for ($m = 4; $m >= 0; $m--) {
                $mTs = strtotime('-' . $m . ' months', $endTs);
                $ym = date('Y-m', $mTs);
                $b = $buckets[$ym] ?? array('say_hi' => 0, 'conv' => 0, 'learn' => 0, 'ai' => 0, 'total' => 0);
                $bars[] = array(
                    'label'  => date("M 'y", $mTs),
                    'full'   => date("F 'y", $mTs),
                    'total'  => (int) $b['total'],
                    'say_hi' => (int) $b['say_hi'],
                    'conv'   => (int) $b['conv'],
                    'learn'  => (int) $b['learn'],
                    'ai'     => (int) $b['ai'],
                );
            }
            $rangeLabel = date('M Y', $startTs) . ' - ' . date('M Y', $endTs);
            $curHead = 'This Month';
            $curSub = '(' . ($bars[4]['full'] ?? $bars[4]['label']) . ')';
            $prevHead = 'Last Month';
            $prevSub = '(' . ($bars[3]['full'] ?? $bars[3]['label']) . ')';
            $vsLabel = 'vs Last Month';
        }

        $curTotal = (int) ($bars[4]['total'] ?? 0);
        $prevTotal = (int) ($bars[3]['total'] ?? 0);
        $dCmp = $this->format_delta($curTotal, $prevTotal);

        return array(
            'range'        => $range,
            'end_ym'       => $histEndYm,
            'prev_end_ym'  => date('Y-m', strtotime('-1 month', $endTs)),
            'next_end_ym'  => date('Y-m', strtotime('+1 month', $endTs)),
            'range_label'  => $rangeLabel,
            'bars'         => $bars,
            'compare'      => array(
                'current_head'  => $curHead,
                'current_sub'   => $curSub,
                'current_total' => $curTotal,
                'prev_head'     => $prevHead,
                'prev_sub'      => $prevSub,
                'prev_total'    => $prevTotal,
                'delta'         => $dCmp['label'],
                'dir'           => $dCmp['dir'],
                'vs_label'      => $vsLabel,
            ),
        );
    }

    /**
     * Real World Boss & Quest telemetry contract (used by Quest.php / Quest_view.php).
     * Monthly Damage formula: 10*say_hi + 30*conv + 50*learn + 100*prospecting + 50*ai
     */
    public function get_world_boss_data($userID)
    {
        $userID = (int) $userID;
        $monthStartDate = date('Y-m-01');
        $monthStartDt = $monthStartDate . ' 00:00:00';

        $seasonRow = $this->db->order_by('seasonID', 'DESC')->limit(1)->get('db_season')->row_array();
        $seasonLabel = (is_array($seasonRow) && !empty($seasonRow['seasonNm']))
            ? strtoupper(trim((string) $seasonRow['seasonNm']))
            : 'SEASON ' . date('n');

        $sql = "
            SELECT
                u.userID,
                u.employee_name,
                u.Photo,
                (COALESCE(hl_sh.cnt, 0) + COALESCE(ref_m.cnt, 0)) AS say_hi_cnt,
                (COALESCE(prog_m.cnt, 0) + COALESCE(hl_f2f.cnt, 0)) AS conv_cnt,
                (COALESCE(att_m.cnt, 0) + COALESCE(uq_m.cnt, 0) + COALESCE(hl_lrn.cnt, 0)) AS learn_cnt,
                (COALESCE(prosp_m.cnt, 0) + COALESCE(pa_m.cnt, 0) + COALESCE(cf_m.cnt, 0)) AS prosp_cnt,
                (COALESCE(ch_m.cnt, 0) + COALESCE(hl_ai.cnt, 0)) AS ai_cnt
            FROM user_web u
            LEFT JOIN (
                SELECT userID, COUNT(*) AS cnt FROM cc_growthhub_habit_logs
                WHERE habit_key = 'core_say_hi' AND log_date >= ? GROUP BY userID
            ) hl_sh ON hl_sh.userID = u.userID
            LEFT JOIN (
                SELECT userID, COUNT(*) AS cnt FROM referrals WHERE last_update >= ? GROUP BY userID
            ) ref_m ON ref_m.userID = u.userID
            LEFT JOIN (
                SELECT userID, COUNT(*) AS cnt FROM progress WHERE progressDt >= ? GROUP BY userID
            ) prog_m ON prog_m.userID = u.userID
            LEFT JOIN (
                SELECT userID, COUNT(*) AS cnt FROM cc_growthhub_habit_logs
                WHERE habit_key = 'core_f2f' AND log_date >= ? GROUP BY userID
            ) hl_f2f ON hl_f2f.userID = u.userID
            LEFT JOIN (
                SELECT userID, COUNT(*) AS cnt FROM attendance WHERE attendanceDt >= ? GROUP BY userID
            ) att_m ON att_m.userID = u.userID
            LEFT JOIN (
                SELECT userID, COUNT(*) AS cnt FROM user_quests WHERE last_update >= ? GROUP BY userID
            ) uq_m ON uq_m.userID = u.userID
            LEFT JOIN (
                SELECT userID, COUNT(*) AS cnt FROM cc_growthhub_habit_logs
                WHERE habit_key = 'core_learn' AND log_date >= ? GROUP BY userID
            ) hl_lrn ON hl_lrn.userID = u.userID
            LEFT JOIN (
                SELECT advisorID AS userID, COUNT(*) AS cnt FROM user_web
                WHERE advisorID IS NOT NULL AND last_update >= ? GROUP BY advisorID
            ) prosp_m ON prosp_m.userID = u.userID
            LEFT JOIN (
                SELECT userID, COUNT(*) AS cnt FROM polis_answer WHERE last_update >= ? GROUP BY userID
            ) pa_m ON pa_m.userID = u.userID
            LEFT JOIN (
                SELECT userID, COUNT(*) AS cnt FROM checkfin_answer WHERE last_update >= ? GROUP BY userID
            ) cf_m ON cf_m.userID = u.userID
            LEFT JOIN (
                SELECT CAST(userID AS UNSIGNED) AS uid, COUNT(*) AS cnt FROM chats
                WHERE is_ai = 0 AND last_update >= ? GROUP BY uid
            ) ch_m ON ch_m.uid = u.userID
            LEFT JOIN (
                SELECT userID, COUNT(*) AS cnt FROM cc_growthhub_habit_logs
                WHERE habit_key = 'core_ai' AND log_date >= ? GROUP BY userID
            ) hl_ai ON hl_ai.userID = u.userID
            WHERE u.active = 1
              AND u.employee_name IS NOT NULL
              AND TRIM(u.employee_name) != ''
              AND u.Position IN ('Advisor', 'Partner')
        ";

        $params = array(
            $monthStartDate,
            $monthStartDt,
            $monthStartDt,
            $monthStartDate,
            $monthStartDt,
            $monthStartDt,
            $monthStartDate,
            $monthStartDt,
            $monthStartDt,
            $monthStartDt,
            $monthStartDt,
            $monthStartDate,
        );
        $rows = $this->db->query($sql, $params)->result_array();

        $ms = $this->get_master_settings();
        $wSayHi = max(0, (int) ($ms['wb_dmg_say_hi'] ?? 10));
        $wConv  = max(0, (int) ($ms['wb_dmg_conv'] ?? 30));
        $wLearn = max(0, (int) ($ms['wb_dmg_learn'] ?? 50));
        $wProsp = max(0, (int) ($ms['wb_dmg_prosp'] ?? 100));
        $wAi    = max(0, (int) ($ms['wb_dmg_ai'] ?? 50));

        $ranked = array();
        $communityDamage = 0;
        $userDamage = 0;
        $userMonthly = array('say_hi' => 0, 'conversation' => 0, 'learning' => 0, 'prospecting' => 0, 'reflection' => 0);

        foreach ($rows as $r) {
            $uid = (int) $r['userID'];
            $sh = (int) ($r['say_hi_cnt'] ?? 0);
            $cv = (int) ($r['conv_cnt'] ?? 0);
            $lr = (int) ($r['learn_cnt'] ?? 0);
            $pr = (int) ($r['prosp_cnt'] ?? 0);
            $ai = (int) ($r['ai_cnt'] ?? 0);
            $dmg = ($wSayHi * $sh) + ($wConv * $cv) + ($wLearn * $lr) + ($wProsp * $pr) + ($wAi * $ai);

            $communityDamage += $dmg;
            if ($uid === $userID) {
                $userDamage = $dmg;
                $userMonthly = array(
                    'say_hi'       => $sh,
                    'conversation' => $cv,
                    'learning'     => $lr,
                    'prospecting'  => $pr,
                    'reflection'   => $ai,
                );
            }
            if ($dmg > 0) {
                $ranked[] = array(
                    'userID'    => $uid,
                    'name'      => trim((string) $r['employee_name']),
                    'damage'    => $dmg,
                    'photo_url' => $this->resolve_photo_url($r['Photo'] ?? ''),
                );
            }
        }

        usort($ranked, function ($a, $b) {
            if ($a['damage'] === $b['damage']) {
                return $a['userID'] <=> $b['userID'];
            }
            return $b['damage'] <=> $a['damage'];
        });

        $topContributors = array();
        $userRank = null;
        foreach ($ranked as $idx => $entry) {
            $pos = $idx + 1;
            if ($idx < 3) {
                $topContributors[] = array(
                    'rank'      => $pos,
                    'userID'    => $entry['userID'],
                    'name'      => $entry['name'],
                    'damage'    => $entry['damage'],
                    'photo_url' => $entry['photo_url'],
                );
            }
            if ($entry['userID'] === $userID) {
                $userRank = $pos;
            }
        }

        // Current ISO week (7-day Mon..Sun) real counts for Weekly Quest
        $week = $this->get_iso_week_dates();
        $wCounts = $this->query_window_activity_counts($userID, $week['monday'], $week['sunday']);
        $wStartDt = $week['monday'] . ' 00:00:00';
        $wEndDt = $week['sunday'] . ' 23:59:59';
        $wProspecting = $this->scalar_int("SELECT COUNT(*) FROM user_web WHERE advisorID = ? AND last_update BETWEEN ? AND ?", array($userID, $wStartDt, $wEndDt))
            + $this->scalar_int("SELECT COUNT(*) FROM polis_answer WHERE userID = ? AND last_update BETWEEN ? AND ?", array($userID, $wStartDt, $wEndDt))
            + $this->scalar_int("SELECT COUNT(*) FROM checkfin_answer WHERE userID = ? AND last_update BETWEEN ? AND ?", array($userID, $wStartDt, $wEndDt));

        // Real uncapped all-time counts for Lifetime Quest
        $allOutreach = $this->scalar_int("SELECT COUNT(*) FROM user_web WHERE advisorID = ?", array($userID))
            + $this->scalar_int("SELECT COUNT(*) FROM referrals WHERE userID = ?", array($userID))
            + $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_say_hi'", array($userID));
        $allConv = $this->scalar_int("SELECT COUNT(*) FROM progress WHERE userID = ?", array($userID))
            + $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_f2f'", array($userID));
        $allLearn = $this->scalar_int("SELECT COUNT(*) FROM attendance WHERE userID = ?", array($userID))
            + $this->scalar_int("SELECT COUNT(*) FROM user_quests WHERE userID = ?", array($userID))
            + $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_learn'", array($userID));
        $allBusiness = $this->scalar_int("SELECT COUNT(*) FROM progress WHERE userID = ? AND stats = 'A'", array($userID))
            + $this->scalar_int("SELECT COUNT(*) FROM polis_answer WHERE userID = ?", array($userID))
            + $this->scalar_int("SELECT COUNT(*) FROM checkfin_answer WHERE userID = ?", array($userID))
            + $this->scalar_int("SELECT COUNT(*) FROM user_web WHERE advisorID = ? AND Position = 'Nasabah'", array($userID));
        $allAi = $this->scalar_int("SELECT COUNT(*) FROM chats WHERE userID = ? AND is_ai = 0", array((string) $userID))
            + $this->scalar_int("SELECT COUNT(*) FROM cc_growthhub_habit_logs WHERE userID = ? AND habit_key = 'core_ai'", array($userID));

        $target = max(100, (int) ($ms['world_boss_target'] ?? self::WORLD_BOSS_TARGET));
        $bossTitle = trim((string) ($ms['world_boss_title'] ?? 'THE FOG')) ?: 'THE FOG';
        $bossSub = trim((string) ($ms['world_boss_subtitle'] ?? 'World Boss')) ?: 'World Boss';
        $pct = (int) min(100, floor(($communityDamage / max(1, $target)) * 100));

        $weeklyStatsMap = array(
            'say_hi'       => (int) $wCounts['say_hi'],
            'conversation' => (int) $wCounts['conv'],
            'learning'     => (int) $wCounts['learn'],
            'reflection'   => (int) $wCounts['ai'],
            'prospecting'  => (int) $wProspecting,
            'outreach'     => (int) $wCounts['say_hi'],
            'business_builder' => (int) $wProspecting,
        );
        $allTimeMap = array(
            'outreach'         => $allOutreach,
            'say_hi'           => $allOutreach,
            'conversation'     => $allConv,
            'learning'         => $allLearn,
            'business_builder' => $allBusiness,
            'prospecting'      => $allBusiness,
            'reflection'       => $allAi,
        );

        $weeklyQuests = array();
        foreach ($this->get_master_quests_by_type('weekly') as $wq) {
            $mk = strtolower(trim((string) ($wq['metric_key'] ?? 'say_hi')));
            $weeklyQuests[] = array(
                'key'    => (string) ($wq['quest_key'] ?? ''),
                'title'  => (string) ($wq['title'] ?? ''),
                'desc'   => (string) ($wq['description'] ?? ''),
                'cur'    => max(0, (int) ($weeklyStatsMap[$mk] ?? 0)),
                'target' => max(1, (int) ($wq['target_value'] ?? 1)),
                'icon'   => (string) ($wq['icon_key'] ?? 'people'),
            );
        }

        $lifetimeQuests = array();
        foreach ($this->get_master_quests_by_type('lifetime') as $lq) {
            $mk = strtolower(trim((string) ($lq['metric_key'] ?? 'outreach')));
            $lifetimeQuests[] = array(
                'key'    => (string) ($lq['quest_key'] ?? ''),
                'title'  => (string) ($lq['title'] ?? ''),
                'desc'   => (string) ($lq['description'] ?? ''),
                'cur'    => max(0, (int) ($allTimeMap[$mk] ?? 0)),
                'target' => max(1, (int) ($lq['target_value'] ?? 1)),
                'icon'   => (string) ($lq['icon_key'] ?? 'people'),
                'shield' => basename((string) ($lq['shield_img'] ?? 'shield_01_bronze_people.png')),
            );
        }

        return array(
            'season'           => $seasonLabel,
            'boss_name'        => $bossTitle,
            'boss_sub'         => $bossSub,
            'community_damage' => $communityDamage,
            'community_target' => $target,
            'community_pct'    => $pct,
            'user_damage'      => $userDamage,
            'user_rank'        => $userRank,
            'top_contributors' => $topContributors,
            'stats'            => array(
                'say_hi'       => (int) $wCounts['say_hi'],
                'conversation' => (int) $wCounts['conv'],
                'learning'     => (int) $wCounts['learn'],
                'reflection'   => (int) $wCounts['ai'],
                'prospecting'  => (int) $wProspecting,
            ),
            'monthly_stats'    => $userMonthly,
            'all_time_counts'  => array(
                'outreach'         => $allOutreach,
                'conversation'     => $allConv,
                'learning'         => $allLearn,
                'business_builder' => $allBusiness,
                'reflection'       => $allAi,
            ),
            'weekly_quests'    => $weeklyQuests,
            'lifetime_quests'  => $lifetimeQuests,
        );
    }

    /**
     * Real Try Me skill mastery computed from cc_tryme_history (0 / 0 if user has no runs).
     */
    public function get_tryme_skill_mastery($userID)
    {
        $userID = (int) $userID;
        $mastery = array();
        $aliases = array(
            'objection handling' => 'Handling Objection',
            'coaching agent'     => 'Leadership Coaching',
            'leadership'         => 'Leadership Coaching',
        );
        foreach ($this->get_master_tryme_skills() as $ms) {
            $sName = trim((string) ($ms['skill_name'] ?? ''));
            if ($sName !== '') {
                $mastery[$sName] = array('avg' => 0, 'runs' => 0);
                $aliases[strtolower($sName)] = $sName;
            }
        }

        $rows = $this->db->query(
            "SELECT skill, ROUND(AVG(score)) AS avg_score, COUNT(*) AS runs
             FROM cc_tryme_history
             WHERE userID = ? AND skill IS NOT NULL AND TRIM(skill) != ''
             GROUP BY skill",
            array($userID)
        )->result_array();

        $accum = array();
        foreach ($rows as $r) {
            $rawSkill = trim((string) ($r['skill'] ?? ''));
            if ($rawSkill === '') {
                continue;
            }
            $lower = strtolower($rawSkill);
            $canon = isset($aliases[$lower]) ? $aliases[$lower] : $rawSkill;
            $runs = (int) ($r['runs'] ?? 0);
            $avg = (int) ($r['avg_score'] ?? 0);
            if (!isset($accum[$canon])) {
                $accum[$canon] = array('sum' => 0, 'runs' => 0);
            }
            $accum[$canon]['sum'] += ($avg * $runs);
            $accum[$canon]['runs'] += $runs;
        }

        foreach ($accum as $skillName => $agg) {
            $runs = (int) $agg['runs'];
            $mastery[$skillName] = array(
                'avg'  => $runs > 0 ? (int) round($agg['sum'] / $runs) : 0,
                'runs' => $runs,
            );
        }

        return $mastery;
    }

    public function record_tryme_run($userID, $mode, $skill, $difficulty, $score, $summary)
    {
        $row = array(
            'userID'     => (int) $userID,
            'mode'       => mb_substr((string) $mode, 0, 32),
            'skill'      => mb_substr((string) $skill, 0, 64),
            'difficulty' => mb_substr((string) $difficulty, 0, 32),
            'score'      => max(0, min(100, (int) $score)),
            'summary'    => mb_substr((string) $summary, 0, 250),
        );
        $this->db->insert('cc_tryme_history', $row);
        $row['id'] = (int) $this->db->insert_id();
        $row['auto_completed_habits'] = $this->sync_auto_core_habits((int) $userID, array('tryme_any'));
        return $row;
    }

    public function get_tryme_history($userID, $limit = 10)
    {
        return $this->db->where('userID', (int) $userID)
            ->order_by('id', 'DESC')
            ->limit((int) $limit)
            ->get('cc_tryme_history')
            ->result_array();
    }
}
