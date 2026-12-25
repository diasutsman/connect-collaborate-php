<?php
require_once 'Custom_CI_Controller.php';

class Tryme extends Custom_CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Growthhub_model', 'gh');
    }

    private function json_out($payload, $code = 200)
    {
        return $this->output
            ->set_status_header($code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function normalize_skill($skill)
    {
        $s = trim((string) $skill);
        if (strcasecmp($s, 'Objection Handling') === 0 || strcasecmp($s, 'Handling Objection') === 0) {
            return 'Handling Objection';
        }
        if (strcasecmp($s, 'Approaching') === 0) {
            return 'Approaching';
        }
        if (strcasecmp($s, 'Presentasi Ide') === 0) {
            return 'Presentasi Ide';
        }
        if (strcasecmp($s, 'Closing') === 0) {
            return 'Closing';
        }
        if (strcasecmp($s, 'Leadership Coaching') === 0 || strcasecmp($s, 'Coaching Agent') === 0 || strcasecmp($s, 'Leadership') === 0) {
            return 'Leadership Coaching';
        }
        return $s !== '' ? $s : 'Handling Objection';
    }

    private function load_skill_mastery($userID)
    {
        if (method_exists($this->gh, 'get_tryme_skill_mastery')) {
            $res = $this->gh->get_tryme_skill_mastery($userID);
            if (is_array($res)) {
                return $res;
            }
        }
        $skills = array(
            'Approaching'         => array('avg' => 0, 'runs' => 0),
            'Presentasi Ide'      => array('avg' => 0, 'runs' => 0),
            'Handling Objection'  => array('avg' => 0, 'runs' => 0),
            'Closing'             => array('avg' => 0, 'runs' => 0),
            'Leadership Coaching' => array('avg' => 0, 'runs' => 0),
        );
        $rows = $this->db->select('skill, score')
            ->where('userID', (int) $userID)
            ->get('cc_tryme_history')
            ->result_array();
        $sums = array();
        $cnts = array();
        foreach ($rows as $r) {
            $k = $this->normalize_skill(isset($r['skill']) ? $r['skill'] : '');
            if (!isset($skills[$k])) {
                continue;
            }
            $sums[$k] = (isset($sums[$k]) ? $sums[$k] : 0) + max(0, min(100, (int) ($r['score'] ?? 0)));
            $cnts[$k] = (isset($cnts[$k]) ? $cnts[$k] : 0) + 1;
        }
        foreach ($skills as $k => $_) {
            if (!empty($cnts[$k])) {
                $skills[$k] = array(
                    'avg'  => (int) round($sums[$k] / $cnts[$k]),
                    'runs' => (int) $cnts[$k],
                );
            }
        }
        return $skills;
    }

    private function evaluate_with_rubric($answer, $skill, $difficulty, $scenario = '', $customCtx = '')
    {
        $clean = trim(preg_replace('/\s+/', ' ', (string) $answer));
        $lower = function_exists('mb_strtolower') ? mb_strtolower($clean, 'UTF-8') : strtolower($clean);
        $words = preg_split('/[^\p{L}\p{N}]+/u', $lower, -1, PREG_SPLIT_NO_EMPTY);
        $wordCount = is_array($words) ? count($words) : 0;
        $uniqueWords = is_array($words) ? count(array_unique($words)) : 0;
        $diversity = $wordCount > 0 ? ($uniqueWords / $wordCount) : 0.0;

        $countHits = function ($keywords) use ($lower) {
            $hits = 0;
            foreach ($keywords as $kw) {
                if (strpos($lower, $kw) !== false) {
                    $hits++;
                }
            }
            return $hits;
        };

        // 1. Empathy & Listening (0-25)
        $empHits = $countHits(array(
            'paham', 'mengerti', 'wajar', 'terima kasih', 'bagus', 'setuju', 'betul',
            'apresiasi', 'menarik', 'benar', 'senang', 'selamat', 'bapak', 'ibu',
            'pak ', 'bu ', 'hebat', 'keren', 'penting sekali', 'masuk akal', 'setuju sekali'
        ));
        $empathy = min(25, ($empHits > 0 ? 10 : 4) + $empHits * 5);

        // 2. Discovery & Probing Question (0-25)
        $hasQMark = strpos($clean, '?') !== false;
        $discHits = $countHits(array(
            'apakah', 'bagaimana', 'berapa', 'apa yang', 'sejauh mana', 'sudahkah',
            'boleh saya tahu', 'kalau boleh tahu', 'menurut', 'rencana', 'prioritas',
            'kebutuhan', 'tujuan', 'target', 'khawatir', 'impian', 'pertimbangkan'
        ));
        $discovery = min(25, ($hasQMark ? 11 : 3) + $discHits * 5);

        // 3. Value Framing & Scenario Relevance (0-25)
        $valHits = $countHits(array(
            'proteksi', 'perlindungan', 'income', 'penghasilan', 'dana', 'limit',
            'pensiun', 'keluarga', 'anak', 'bisnis', 'aset', 'risiko', 'kritis',
            'jiwa', 'kesehatan', 'warisan', 'premi', 'manfaat', 'gap', 'tambahan',
            'solusi', 'jangka panjang', 'nilai', 'asuransi', 'polis', 'kantor',
            'pendidikan', 'darurat', 'biaya', 'investasi', 'keamanan'
        ));
        // Scenario overlap bonus
        $ctxLower = function_exists('mb_strtolower') ? mb_strtolower($scenario . ' ' . $customCtx, 'UTF-8') : strtolower($scenario . ' ' . $customCtx);
        $ctxTokens = preg_split('/[^\p{L}\p{N}]+/u', $ctxLower, -1, PREG_SPLIT_NO_EMPTY);
        $overlap = 0;
        if (is_array($ctxTokens) && is_array($words)) {
            $ctxSet = array();
            foreach ($ctxTokens as $t) {
                if (strlen($t) >= 5) {
                    $ctxSet[$t] = true;
                }
            }
            foreach (array_unique($words) as $w) {
                if (isset($ctxSet[$w])) {
                    $overlap++;
                }
            }
        }
        $value = min(25, ($valHits > 0 ? 7 : 3) + $valHits * 4 + min(6, $overlap * 2));

        // 4. Clear Next-Step CTA (0-25)
        $ctaHits = $countHits(array(
            'jadwalkan', 'jadwal', 'ketemu', 'meeting', 'review', 'bandingkan',
            'hitung', 'simulasi', 'diskusi', '15 menit', '30 menit', 'besok',
            'minggu ini', 'kirim', 'lihat', 'cek', 'mulai', 'lanjut', 'bantu',
            'siapkan', 'opsi', 'pilihan', 'langkah', 'sesi', 'waktu'
        ));
        $cta = min(25, ($ctaHits > 0 ? 9 : 3) + $ctaHits * 5);

        // Penalize repetitive/spam or ultra-short replies, calibrate by difficulty
        $minWords = ($difficulty === 'Advanced') ? 18 : (($difficulty === 'Intermediate') ? 12 : 8);
        $lengthFactor = ($wordCount >= $minWords) ? 1.0 : max(0.55, $wordCount / max(1, $minWords));
        $diversityFactor = ($diversity >= 0.45) ? 1.0 : max(0.35, $diversity / 0.45);
        $factor = $lengthFactor * $diversityFactor;

        $empathy   = (int) round($empathy * $factor);
        $discovery = (int) round($discovery * $factor);
        $value     = (int) round($value * $factor);
        $cta       = (int) round($cta * $factor);

        $total = max(5, min(100, $empathy + $discovery + $value + $cta));

        $criteria = array(
            array('key' => 'empathy',   'label' => 'Empati & Listening',     'score' => $empathy,   'max' => 25),
            array('key' => 'discovery', 'label' => 'Pertanyaan Discovery',   'score' => $discovery, 'max' => 25),
            array('key' => 'value',     'label' => 'Value Framing & Konteks','score' => $value,     'max' => 25),
            array('key' => 'cta',       'label' => 'Next-Step CTA',          'score' => $cta,       'max' => 25),
        );

        $best = $criteria[0];
        $weak = $criteria[0];
        foreach ($criteria as $c) {
            if ($c['score'] > $best['score']) $best = $c;
            if ($c['score'] < $weak['score']) $weak = $c;
        }

        $tips = array(
            'empathy'   => 'Awali dengan validasi perasaan atau situasi nasabah terlebih dahulu sebelum menawarkan solusi.',
            'discovery' => 'Sisipkan minimal 1 pertanyaan terbuka ("bagaimana" / "sejauh mana") agar nasabah bercerita lebih dalam.',
            'value'     => 'Kaitkan manfaat proteksi/solusi langsung ke risiko finansial spesifik dalam konteks nasabah.',
            'cta'       => 'Tutup dengan ajakan langkah berikutnya yang spesifik dan ringan (misal: review 15 menit minggu ini).',
        );

        $summary = 'Kuat di ' . $best['label'] . ' (' . $best['score'] . '/25); tingkatkan ' . $weak['label'] . ' (' . $weak['score'] . '/25).';

        return array(
            'score'        => $total,
            'criteria'     => $criteria,
            'summary'      => $summary,
            'coaching_tip' => $tips[$weak['key']],
            'evaluator'    => 'rubric',
        );
    }

    private function try_openclaw_eval($userID, $mode, $skill, $difficulty, $scenario, $answer, $customCtx)
    {
        if (!file_exists(APPPATH . 'libraries/Openclaw_client.php')) {
            return null;
        }
        try {
            $this->config->load('openclaw', TRUE);
            $cfg = $this->config->item('openclaw');
            if (!is_array($cfg) || empty($cfg['openclaw_token']) || empty($cfg['openclaw_base_url'])) {
                return null;
            }
            $parts = parse_url((string) $cfg['openclaw_base_url']);
            if (empty($parts['host'])) {
                return null;
            }
            $port = isset($parts['port']) ? (int) $parts['port'] : ((isset($parts['scheme']) && $parts['scheme'] === 'https') ? 443 : 80);
            $errno = 0;
            $errstr = '';
            $fp = @fsockopen($parts['host'], $port, $errno, $errstr, 1.5);
            if (!$fp) {
                return null;
            }
            fclose($fp);

            $this->load->library('openclaw_client');
            $sysPrompt = 'Anda adalah Sales & Leadership Coach untuk advisor asuransi/finansial. '
                . 'Nilai jawaban roleplay user secara objektif dalam JSON murni tanpa markdown: '
                . '{"score":0-100,"empathy":0-25,"discovery":0-25,"value":0-25,"cta":0-25,"summary":"maks 140 karakter Bahasa Indonesia","coaching_tip":"maks 160 karakter Bahasa Indonesia"}. '
                . 'Pastikan score = empathy + discovery + value + cta.';
            $usrPrompt = "Mode: {$mode}\nSkill: {$skill}\nKesulitan: {$difficulty}\n"
                . ($customCtx !== '' ? "Konteks Custom: {$customCtx}\n" : '')
                . "Skenario: {$scenario}\nJawaban User: {$answer}";

            $resp = $this->openclaw_client->chat(
                array(
                    array('role' => 'system', 'content' => $sysPrompt),
                    array('role' => 'user',   'content' => $usrPrompt),
                ),
                'tryme_' . (int) $userID
            );
            if (!is_array($resp) || empty($resp['ok']) || empty($resp['content'])) {
                return null;
            }
            $raw = trim((string) $resp['content']);
            if (preg_match('/\{[\s\S]*\}/', $raw, $m)) {
                $raw = $m[0];
            }
            $parsed = json_decode($raw, true);
            if (!is_array($parsed) || !isset($parsed['score']) || !is_numeric($parsed['score'])) {
                return null;
            }
            $emp  = max(0, min(25, (int) ($parsed['empathy'] ?? round($parsed['score'] * 0.25))));
            $disc = max(0, min(25, (int) ($parsed['discovery'] ?? round($parsed['score'] * 0.25))));
            $val  = max(0, min(25, (int) ($parsed['value'] ?? round($parsed['score'] * 0.25))));
            $cta  = max(0, min(25, (int) ($parsed['cta'] ?? round($parsed['score'] * 0.25))));
            $score = max(0, min(100, (int) $parsed['score']));
            return array(
                'score'    => $score,
                'criteria' => array(
                    array('key' => 'empathy',   'label' => 'Empati & Listening',      'score' => $emp,  'max' => 25),
                    array('key' => 'discovery', 'label' => 'Pertanyaan Discovery',    'score' => $disc, 'max' => 25),
                    array('key' => 'value',     'label' => 'Value Framing & Konteks', 'score' => $val,  'max' => 25),
                    array('key' => 'cta',       'label' => 'Next-Step CTA',           'score' => $cta,  'max' => 25),
                ),
                'summary'      => trim((string) ($parsed['summary'] ?? 'Evaluasi AI selesai.')),
                'coaching_tip' => trim((string) ($parsed['coaching_tip'] ?? 'Teruskan latihan konsisten pada fokus skill ini.')),
                'evaluator'    => 'openclaw_ai',
            );
        } catch (Throwable $e) {
            return null;
        }
    }

    public function index()
    {
        $userID = (int) $this->session->userdata('userID');
        $rawScreen = (string) ($this->input->get('screen') ?: 'home');
        $allowedScreens = array('home', 'unlimited', 'leadership', 'quickdrill', 'custom', 'custom_wizard');
        $screen = in_array($rawScreen, $allowedScreens, true) ? $rawScreen : 'home';

        $data = array(
            'screen'        => $screen,
            'history'       => $this->gh->get_tryme_history($userID, 20),
            'skill_mastery' => $this->load_skill_mastery($userID),
            'master_skills' => $this->gh->get_master_tryme_skills(),
        );
        $this->load->view('Tryme_view', $data);
    }

    public function evaluate()
    {
        $userID         = (int) $this->session->userdata('userID');
        $mode           = trim((string) ($this->input->post('mode') ?: 'Unlimited Case'));
        $skill          = $this->normalize_skill($this->input->post('skill') ?: 'Handling Objection');
        $difficulty     = trim((string) ($this->input->post('difficulty') ?: 'Intermediate'));
        $scenario       = trim((string) ($this->input->post('scenario') ?: ''));
        $customCtx      = trim((string) ($this->input->post('custom_ctx') ?: ''));
        $selectedOption = strtoupper(trim((string) ($this->input->post('selected_option') ?: '')));
        $answer         = trim((string) ($this->input->post('answer') ?: ''));
        $useAi          = (string) ($this->input->post('use_ai') ?? '1');

        if (in_array($selectedOption, array('A', 'B', 'C', 'D'), true)) {
            $rawSub = json_decode((string) ($this->input->post('option_scores') ?: '{}'), true);
            $emp  = max(0, min(25, (int) ($rawSub['empathy'] ?? 18)));
            $disc = max(0, min(25, (int) ($rawSub['discovery'] ?? 18)));
            $val  = max(0, min(25, (int) ($rawSub['value'] ?? 18)));
            $cta  = max(0, min(25, (int) ($rawSub['cta'] ?? 18)));
            $score = max(0, min(100, (int) ($this->input->post('option_score') ?? ($emp + $disc + $val + $cta))));
            $optFeedback = trim((string) ($this->input->post('option_feedback') ?: ''));
            $bestOpt = strtoupper(trim((string) ($this->input->post('best_option') ?: '')));

            $criteria = array(
                array('key' => 'empathy',   'label' => 'Empati & Listening',      'score' => $emp,  'max' => 25),
                array('key' => 'discovery', 'label' => 'Pertanyaan Discovery',    'score' => $disc, 'max' => 25),
                array('key' => 'value',     'label' => 'Value Framing & Konteks', 'score' => $val,  'max' => 25),
                array('key' => 'cta',       'label' => 'Next-Step CTA',           'score' => $cta,  'max' => 25),
            );
            $summary = 'Opsi ' . $selectedOption . ' (' . $score . '/100)' . ($bestOpt !== '' && $selectedOption === $bestOpt ? ' — Jawaban Paling Tepat!' : ($bestOpt !== '' ? ' · Opsi optimal: ' . $bestOpt : ''));
            $eval = array(
                'score'           => $score,
                'selected_option' => $selectedOption,
                'best_option'     => $bestOpt,
                'criteria'        => $criteria,
                'summary'         => $summary,
                'coaching_tip'    => $optFeedback !== '' ? $optFeedback : 'Pertahankan pendekatan empatik, pertanyaan terbuka, dan ajakan langkah lanjut yang spesifik.',
                'evaluator'       => 'mcq_rubric',
            );
        } else {
            $len = function_exists('mb_strlen') ? mb_strlen($answer, 'UTF-8') : strlen($answer);
            if ($len < 10) {
                return $this->json_out(array(
                    'ok'    => false,
                    'error' => 'Pilih salah satu dari 4 opsi jawaban atau tuliskan respons minimal 10 karakter.',
                ));
            }

            $eval = null;
            if ($useAi === '1') {
                $eval = $this->try_openclaw_eval($userID, $mode, $skill, $difficulty, $scenario, $answer, $customCtx);
            }
            if ($eval === null) {
                $eval = $this->evaluate_with_rubric($answer, $skill, $difficulty, $scenario, $customCtx);
            }
        }

        $saved = $this->gh->record_tryme_run(
            $userID,
            $mode,
            $skill,
            $difficulty,
            $eval['score'],
            $eval['summary']
        );

        return $this->json_out(array(
            'ok'                    => true,
            'run'                   => $saved,
            'evaluation'            => $eval,
            'skill_mastery'         => $this->load_skill_mastery($userID),
            'auto_completed_habits' => isset($saved['auto_completed_habits']) && is_array($saved['auto_completed_habits']) ? $saved['auto_completed_habits'] : array(),
        ));
    }

    public function save_run()
    {
        $userID     = (int) $this->session->userdata('userID');
        $mode       = trim((string) ($this->input->post('mode') ?: 'Unlimited Case'));
        $skillRaw   = trim((string) ($this->input->post('skill') ?: 'Closing'));
        $difficulty = trim((string) ($this->input->post('difficulty') ?: 'Intermediate'));
        $answer     = trim((string) ($this->input->post('answer') ?: ''));
        $rawScore   = $this->input->post('score');

        if ($answer !== '' && ($rawScore === null || $rawScore === '')) {
            $eval = $this->evaluate_with_rubric(
                $answer,
                $this->normalize_skill($skillRaw),
                $difficulty,
                (string) ($this->input->post('scenario') ?: ''),
                (string) ($this->input->post('custom_ctx') ?: '')
            );
            $score = $eval['score'];
            $summary = $eval['summary'];
        } else {
            $score = is_numeric($rawScore) ? max(0, min(100, (int) $rawScore)) : 0;
            $summary = trim((string) ($this->input->post('summary') ?: 'Simulasi selesai.'));
        }

        $saved = $this->gh->record_tryme_run($userID, $mode, $skillRaw, $difficulty, $score, $summary);
        return $this->json_out(array(
            'ok'                    => true,
            'run'                   => $saved,
            'skill_mastery'         => $this->load_skill_mastery($userID),
            'auto_completed_habits' => isset($saved['auto_completed_habits']) && is_array($saved['auto_completed_habits']) ? $saved['auto_completed_habits'] : array(),
        ));
    }
}
