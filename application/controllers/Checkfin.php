<?php
require_once 'Custom_CI_Controller.php';

class Checkfin extends Custom_CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->library("qrgen");
        $this->load->helper("cc_scoring");
    }

    private function _resolve_advisor($users)
    {
        if (is_object($users) && !empty($users->advisorID)) {
            return $this->User_model->get_one_user_by_id($users->advisorID);
        }
        return null;
    }

    private function _load_result_view($id, $allowFallbackToLatest)
    {
        $this->load->model("User_model");
        $this->load->model("Checkfin_model");

        $userID = $this->session->userdata("userID");
        $users = $this->User_model->get_one_user_by_id($userID);

        if (($id === null || $id === '') && $allowFallbackToLatest) {
            $list = $this->Checkfin_model->get_top_checkfin_requests($userID);
            if (is_array($list) && count($list) > 0 && isset($list[0]->answerID)) {
                $id = $list[0]->answerID;
            }
        }

        $checkfin = ($id !== null && $id !== '')
            ? $this->Checkfin_model->get_one_checkfin_requests($id)
            : null;

        $data = array();
        $data["users"] = $users;
        $data["advisor"] = $this->_resolve_advisor($users);
        $data["link_policyrvw"] = "";
        $data["checkfins"] = $checkfin;
        $data["fhc_metrics"] = cc_compute_health_check_metrics($checkfin);

        $ref_code = base64_encode((string) ($checkfin && isset($checkfin->answerID) ? $checkfin->answerID : $id));
        $data["referral_code"] = rawurlencode($ref_code);
        $data["linkUrl"] = $this->config->item("resultfin_url") . $ref_code;
        $data["qrgen"] = $this->qrgen;

        $this->load->view("Checkfinresult_view", $data);
    }

    public function index()
    {
        $this->load->model("Checkfin_model");
        $this->load->model("User_model");

        $userID = $this->session->userdata("userID");
        $checkfins = $this->Checkfin_model->get_top_checkfin_requests($userID);
        $hasCheckfins = is_array($checkfins) && count($checkfins) > 0;
        $firstId = ($hasCheckfins && isset($checkfins[0]->answerID)) ? $checkfins[0]->answerID : "";

        $users = $this->User_model->get_one_user_by_id($userID);

        $data = array();
        $data["checkfinsList"] = $hasCheckfins ? $checkfins : array();
        $ref_code = base64_encode((string) $firstId);
        $data["users"] = $users;
        $data["advisor"] = $this->_resolve_advisor($users);
        $data["link_policyrvw"] = "";
        $data["referral_code"] = rawurlencode($ref_code);
        $data["linkUrl"] = $this->config->item("resultfin_url") . $ref_code;
        $data["qrgen"] = $this->qrgen;

        if ($hasCheckfins) {
            $data["checkfins"] = $this->Checkfin_model->get_one_checkfin_requests($firstId);
            $data["fhc_metrics"] = cc_compute_health_check_metrics($data["checkfins"]);
            $this->load->view("Has_checkfin_view", $data);
        } else {
            $data["latest"] = null;
            $data["mode"] = "self";
            $this->load->view("Checkfin_view", $data);
        }
    }

    public function start()
    {
        $this->load->model("Checkfin_model");
        $this->load->model("User_model");

        $userID = $this->session->userdata("userID");
        $mode = ($this->input->get("mode") === "other") ? "other" : "self";

        $latest = null;
        if ($mode === "self") {
            $checkfins = $this->Checkfin_model->get_top_checkfin_requests($userID);
            if (is_array($checkfins) && count($checkfins) > 0) {
                $latest = $checkfins[0];
            }
        }

        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["latest"] = $latest;
        $data["mode"] = $mode;

        $this->load->view("Checkfin_view", $data);
    }

    public function result()
    {
        $this->_load_result_view($this->input->get("id"), true);
    }

    public function view_result()
    {
        // Preserve strict ?id= lookup so invalid/missing IDs never silently substitute another record.
        $this->_load_result_view($this->input->get("id"), false);
    }

    public function answer()
    {
        $this->load->model("User_model");
        $this->load->model("Checkfin_model");

        $mode = ($this->input->post("mode") === "other") ? "other" : "self";
        $userID = $this->session->userdata("userID");
        $users = $this->User_model->get_one_user_by_id($userID);
        $empName = ($users && !empty($users->employee_name)) ? (string) $users->employee_name : "User";

        $name = trim((string) ($this->input->post("name") ?? ''));
        $genderRaw = trim((string) ($this->input->post("gender") ?? ''));
        $genderLower = strtolower($genderRaw);
        if (in_array($genderLower, array('f', 'female', 'wanita', 'perempuan'), true)) {
            $gender = 'F';
        } elseif (in_array($genderLower, array('m', 'male', 'pria', 'laki-laki'), true)) {
            $gender = 'M';
        } else {
            $gender = ($mode === 'self' && $users && !empty($users->Sex)) ? (string) $users->Sex : 'M';
        }

        $email   = trim((string) ($this->input->post("email") ?? ''));
        $address = trim((string) ($this->input->post("address") ?? ''));
        $phone   = trim((string) ($this->input->post("phone") ?? ''));
        $dobRaw  = trim((string) ($this->input->post("dob") ?? ''));
        $dobTs   = ($dobRaw !== '') ? strtotime($dobRaw) : false;
        $dobFormatted = $dobTs ? date("Y-m-d", $dobTs) : null;

        $tang1Clean = preg_replace('/[^0-9]/', '', (string) ($this->input->post("tanggungan") ?? '0'));
        $tang2Clean = preg_replace('/[^0-9]/', '', (string) ($this->input->post("tanggungan2") ?? '0'));
        $tanggungan  = $tang1Clean !== '' ? (int) $tang1Clean : 0;
        $tanggungan2 = $tang2Clean !== '' ? (int) $tang2Clean : 0;

        $goals        = trim((string) ($this->input->post("goals") ?? ''));
        $goalsLainnya = trim((string) ($this->input->post("goals_lainnya") ?? ''));
        $saving       = trim((string) ($this->input->post("saving") ?? ''));
        $dana         = trim((string) ($this->input->post("dana") ?? ''));
        $pensiun      = trim((string) ($this->input->post("pensiun") ?? ''));
        $spending     = trim((string) ($this->input->post("spending") ?? ''));
        $amount       = trim((string) ($this->input->post("amount") ?? ''));
        $budget       = trim((string) ($this->input->post("budget") ?? ''));
        $proteksi     = trim((string) ($this->input->post("proteksi") ?? ''));
        $investasi    = trim((string) ($this->input->post("investasi") ?? ''));
        $rencana      = trim((string) ($this->input->post("rencana") ?? ''));
        $fund         = trim((string) ($this->input->post("fund") ?? ''));

        $jsonDetail     = (string) ($this->input->post("jsonDetail") ?? '[]');
        $jsonDetailRS   = (string) ($this->input->post("jsonDetailRS") ?? '[]');
        $jsonDetailJiwa = (string) ($this->input->post("jsonDetailJiwa") ?? '[]');

        $dataList     = json_decode($jsonDetail);
        $dataListRS   = json_decode($jsonDetailRS);
        $dataListJiwa = json_decode($jsonDetailJiwa);

        $data = array(
            "userID"         => ($mode === "other") ? 0 : $userID,
            "nama_kontak"    => $name !== '' ? $name : ($mode === "self" ? $empName : "Klien"),
            "gender_kontak"  => $gender,
            "email_kontak"   => $email !== '' ? $email : ($mode === "self" && $users && isset($users->Email) ? (string) $users->Email : ''),
            "address_kontak" => $address,
            "phone_kontak"   => $phone !== '' ? $phone : ($mode === "self" && $users && isset($users->Phone) ? (string) $users->Phone : ''),
            "dob_kontak"     => $dobFormatted,
            "tanggungan"     => $tanggungan,
            "tanggungan2"    => $tanggungan2,
            "goals"          => $goals,
            "goals_lainnya"  => $goalsLainnya,
            "saving"         => $saving,
            "dana"           => $dana,
            "pensiun"        => $pensiun,
            "spending"       => $spending,
            "amount"         => $amount,
            "budget"         => $budget,
            "proteksi"       => $proteksi,
            "investasi"      => $investasi,
            "rencana"        => $rencana,
            "fund"           => $fund,
            "last_update"    => date('Y-m-d H:i'),
            "is_research"    => ($mode === "other") ? 1 : 0
        );

        $id = $this->Checkfin_model->add($data);

        if (is_array($dataList)) {
            foreach ($dataList as $d) {
                if (!is_object($d)) continue;
                $this->Checkfin_model->add_table("checkfin_kritis", array(
                    "answerID" => $id,
                    "col"      => isset($d->col) ? (string) $d->col : '',
                    "row"      => isset($d->row) ? (string) $d->row : '',
                    "val"      => isset($d->val) ? (string) $d->val : ''
                ));
            }
        }

        if (is_array($dataListRS)) {
            foreach ($dataListRS as $d) {
                if (!is_object($d)) continue;
                $this->Checkfin_model->add_table("checkfin_rs", array(
                    "answerID" => $id,
                    "col"      => isset($d->col) ? (string) $d->col : '',
                    "row"      => isset($d->row) ? (string) $d->row : '',
                    "val"      => isset($d->val) ? (string) $d->val : ''
                ));
            }
        }

        if (is_array($dataListJiwa)) {
            foreach ($dataListJiwa as $d) {
                if (!is_object($d)) continue;
                $this->Checkfin_model->add_table("checkfin_jiwa", array(
                    "answerID" => $id,
                    "col"      => isset($d->col) ? (string) $d->col : '',
                    "row"      => isset($d->row) ? (string) $d->row : '',
                    "val"      => isset($d->val) ? (string) $d->val : ''
                ));
            }
        }

        $notifMsg = ($mode === "other")
            ? ($empName . " melakukan cek finansial untuk orang lain (" . $data["nama_kontak"] . ").")
            : ($empName . " melakukan cek finansial secara mandiri.");
        $this->insert_notif($notifMsg, "#", "Admin");
        $this->insertHistory($userID, "Submit Financial Check", json_encode($data));

        echo $id;
    }

    public function success()
    {
        $this->load->view("Success_view3");
    }
}
