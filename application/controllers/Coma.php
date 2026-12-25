<?php
require_once 'Custom_CI_Controller.php';

class Coma extends Custom_CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Coma_model');
        $this->load->helper('cc_coma');
    }

    public function index()
    {
        $month = trim((string) $this->input->get('month'));
        if ($month !== '' && !preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = '';
        }

        $board = $this->Coma_model->get_awards_board($month);
        $data = array(
            'board' => $board,
        );
        $this->load->view('Coma_view', $data);
    }
}
