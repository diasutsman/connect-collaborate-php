<?php
require_once 'Custom_CI_Controller.php';

class Onfire extends Custom_CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Onfire_model');
        $this->load->helper('cc_onfire');
    }

    public function index()
    {
        $periodId = (int) $this->input->get('period_id');
        $showAll = ((string) $this->input->get('show') === 'all');
        $limit = $showAll ? 500 : 50;

        $board = $this->Onfire_model->get_leaderboard($periodId, $limit);
        $data = array(
            'board'    => $board,
            'show_all' => $showAll,
        );
        $this->load->view('Onfire_view', $data);
    }
}
