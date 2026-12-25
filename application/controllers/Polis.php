<?php
require_once 'Custom_CI_Controller.php';

class Polis extends Custom_CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->library("qrgen");
        $this->load->helper("cc_scoring");
    }

    public function index()
    {
        $this->load->model("User_model");
        $this->load->model("Polis_model");

        $userID = $this->session->userdata("userID");
        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $advisorID = ($data["users"] && isset($data["users"]->advisorID)) ? $data["users"]->advisorID : 0;
        $data["advisor"] = $advisorID ? $this->User_model->get_one_user_by_id($advisorID) : null;
        $data["answers"] = $this->Polis_model->get_one_polis_answers_by_user($userID);
        $ansId = ($data["answers"] != null) ? $data["answers"]->answerID : "";
        $data["answer"] = ($ansId !== "") ? $this->Polis_model->get_one_polis_answers_by_id($ansId) : null;
        $ref_code = base64_encode((string) $ansId);
        $data["referral_code"] = $ansId !== "" ? rawurlencode($ref_code) : "";
        $data["linkUrl"] = $this->config->item("resultrvw_url") . $ref_code;
        $data["link_policyrvw"] = "";
        $data["qrgen"] = $this->qrgen;
        $data["snapshot_metrics"] = ($data["answer"] != null) ? cc_compute_snapshot_metrics($data["answer"]) : null;

        $this->load->view("Polis_view", $data);
    }

    public function revsendiri()
    {
        $this->load->model("User_model");
        $this->load->model("Polis_model");

        $userID = $this->session->userdata("userID");
        $mode = ($this->input->get("mode") === "other") ? "other" : "self";
        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        // Never pre-fill advisor's self data when assessing "Untuk Orang Lain"
        $data["existing"] = ($mode === "self") ? $this->Polis_model->get_one_polis_answers_by_user($userID) : null;
        $data["mode"] = $mode;
        $data["start_step"] = $this->input->get("step") ? (int) $this->input->get("step") : 0;

        $this->load->view("Reviewpolsendiri_view", $data);
    }

    public function revsendiri2()
    {
        $this->load->model("User_model");
        $this->load->model("Polis_model");

        $userID = $this->session->userdata("userID");
        $mode = ($this->input->get("mode") === "other") ? "other" : "self";
        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["existing"] = ($mode === "self") ? $this->Polis_model->get_one_polis_answers_by_user($userID) : null;
        $data["mode"] = $mode;
        $data["start_step"] = 4;

        $this->load->view("Reviewpolsendiri2_view", $data);
    }

    public function revadvisor()
    {
        $this->load->view("Reviewadvisor_view");
    }

    public function send_review()
    {
        $this->load->model("Polis_model");
        $this->load->model("User_model");

        $userID = $this->session->userdata("userID");
        $advisorID = $this->input->post("advisorID");
        $users = $this->User_model->get_one_user_by_id($userID);
        $advisor = $advisorID ? $this->User_model->get_one_user_by_id($advisorID) : null;

        $empName = $users ? $users->employee_name : "User";
        $advName = $advisor ? $advisor->employee_name : "Advisor";

        $data = array(
            "userID" => $userID,
            "advisorID" => $advisorID ? $advisorID : 0,
            "last_update" => date("Y-m-d H:i:s"),
            "title" => "Request Policy Review from " . $empName
        );
        $this->Polis_model->add($data);

        $this->insert_notif(
            $empName . " mengirimkan permintaan review polis",
            $empName . " mengirimkan permintaan review polis kepada " . $advName,
            "#"
        );

        echo 0;
    }

    public function answer()
    {
        $this->load->model("User_model");
        $this->load->model("Polis_model");

        $cleanNum = function ($val) {
            $s = preg_replace('/[^0-9]/', '', (string) ($val !== null ? $val : '0'));
            return $s === '' ? '0' : $s;
        };

        $parseYearsInt = function ($val, $default = 0) {
            $raw = trim((string) ($val !== null ? $val : ''));
            if ($raw === '') {
                return (int) $default;
            }
            if (stripos($raw, 'seumur') !== false) {
                return 99;
            }
            $digits = preg_replace('/[^0-9]/', '', $raw);
            return $digits !== '' ? (int) $digits : (int) $default;
        };

        $mode             = (string) ($this->input->post("mode") ?? 'self');
        $life_amt         = $cleanNum($this->input->post("life_amt"));
        $life_income_raw  = $this->input->post("life_income");
        $life_income      = ($life_income_raw !== null && $life_income_raw !== '')
            ? (string) $life_income_raw
            : (((float) $life_amt > 0) ? '1' : '0');
        $life_long        = $parseYearsInt($this->input->post("life_long"), 0);
        $crisis_cover     = ((string) ($this->input->post("crisis_cover") ?? '0') === '1') ? '1' : '0';
        $money            = ($crisis_cover === '1') ? $cleanNum($this->input->post("money")) : '0';
        $crisis_long      = ($crisis_cover === '1') ? $parseYearsInt($this->input->post("crisis_long"), 0) : 0;
        $insurance_amount = (string) ($this->input->post("insurance_amount") ?? '');
        $health           = ((string) ($this->input->post("health") ?? '0') === '1') ? '1' : '0';
        $limit_harian     = ($health === '1') ? $cleanNum($this->input->post("limit_harian")) : '0';
        $coverage         = ($health === '1') ? (string) ($this->input->post("coverage") ?? '') : '';
        $klaim            = ((string) ($this->input->post("klaim") ?? '0') === '1') ? '1' : '0';

        $biaya_hidup     = $cleanNum($this->input->post("biaya_hidup"));
        $cicilan_rumah   = $cleanNum($this->input->post("cicilan_rumah"));
        $cicilan_mobil   = $cleanNum($this->input->post("cicilan_mobil"));
        $cicilan_gadget  = $cleanNum($this->input->post("cicilan_gadget"));
        $cicilan_lainnya = $cleanNum($this->input->post("cicilan_lainnya"));
        $biaya_anak      = $cleanNum($this->input->post("biaya_anak"));
        $biaya_ortu      = $cleanNum($this->input->post("biaya_ortu"));
        $biaya_lainnya   = $cleanNum($this->input->post("biaya_lainnya"));
        $dana_darurat    = $cleanNum($this->input->post("dana_darurat"));

        $userID = $this->session->userdata("userID");
        $users = $this->User_model->get_one_user_by_id($userID);
        $empName = $users ? $users->employee_name : "User";

        // When mode === 'other', store with userID = 0 so advisor's own self polis_answer is never overwritten
        $recordUserId = ($mode === 'other') ? 0 : $userID;

        $data = array(
            "userID" => $recordUserId,
            "life_income" => $life_income,
            "life_amt" => $life_amt,
            "life_long" => $life_long,
            "crisis_cover" => $crisis_cover,
            "sum_insured" => $money,
            "crisis_long" => $crisis_long,
            "ideal_insured" => $insurance_amount,
            "health_insurance" => $health,
            "limit_harian" => $limit_harian,
            "coverage_hospital" => $coverage,
            "exception_claim" => $klaim,
            "biaya_hidup" => $biaya_hidup,
            "cicilan_rumah" => $cicilan_rumah,
            "cicilan_mobil" => $cicilan_mobil,
            "cicilan_gadget" => $cicilan_gadget,
            "cicilan_lainnya" => $cicilan_lainnya,
            "biaya_anak" => $biaya_anak,
            "biaya_ortu" => $biaya_ortu,
            "biaya_lainnya" => $biaya_lainnya,
            "dana_darurat" => $dana_darurat,
            "last_update" => date('Y-m-d H:i')
        );

        $id = $this->Polis_model->add_answer($data);
        $this->insert_notif($empName . " melakukan review polis secara mandiri.", "#", "Admin");

        echo $id;
    }

    public function success()
    {
        $id = $this->input->get("id");
        if ($id != "") {
            $data = array("id" => $id);
            $this->load->view("Success_view4", $data);
        } else {
            show_404();
        }
    }

    public function result()
    {
        $this->load->model("Polis_model");
        $this->load->model("User_model");

        $id = $this->input->get("id");
        $userID = $this->session->userdata("userID");

        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $advisorID = ($data["users"] && isset($data["users"]->advisorID)) ? $data["users"]->advisorID : 0;
        $data["advisor"] = $advisorID ? $this->User_model->get_one_user_by_id($advisorID) : null;

        if ($id) {
            $data["answer"] = $this->Polis_model->get_one_polis_answers_by_id($id);
        } else {
            $latest = $this->Polis_model->get_one_polis_answers_by_user($userID);
            $id = $latest ? $latest->answerID : "";
            $data["answer"] = $latest;
        }

        $ref_code = base64_encode((string) $id);
        $data["referral_code"] = $id !== "" ? rawurlencode($ref_code) : "";
        $data["linkUrl"] = $this->config->item("resultrvw_url") . $ref_code;
        $data["link_policyrvw"] = "";
        $data["qrgen"] = $this->qrgen;
        $data["snapshot_metrics"] = cc_compute_snapshot_metrics($data["answer"]);

        $this->load->view("Polisresult_view", $data);
    }
}
