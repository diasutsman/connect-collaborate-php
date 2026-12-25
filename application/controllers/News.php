<?php
class News extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

        $this->load->library("encryption");
        $this->load->helper("form");
        $this->load->database();
        $this->load->library('pagination');
        $this->load->helper('url');
    }

    function validate($x)
    {
        return $this->db->escape(str_replace("'", "`", str_replace('"', "\"", strip_tags(htmlspecialchars($x)))));
    }

    function index()
    {
        $this->load->model("User_model");
        $this->load->model("Settings_model");
        $this->load->model("News_model");
        $userID = $this->session->userdata("userID");
        $data = array();
        $data["blogList"] = $this->News_model->get_blog("News");
        $data["eventList"] = $this->News_model->get_blog("Events");
        $settings = $this->Settings_model->get_all_settings();
        $data["settings"] = $settings;

        $this->load->view("News_view", $data);
    }

    function search() {
        $this->load->model("News_model");

        // Get Parameter
        $search = $this->input->post("q");

        $blogList = $this->News_model->get_blog("News",$search);
        $eventList = $this->News_model->get_blog("Events",$search);

        $responses = array("blogs" => $blogList, "events" => $eventList);
        echo json_encode($responses);
    }

    function detail($id)
    {
        $this->load->model("User_model");
        $this->load->model("Settings_model");
        $this->load->model("News_model");
        $userID = $this->session->userdata("userID");
        $data = array();
        $data["blogList"] = $this->News_model->get_blog();
        $settings = $this->Settings_model->get_all_settings();
        $blog=$this->News_model->get_blog_by_id($id);
        $data['blog']=$blog;
        $data["settings"] = $settings;

        $this->load->view("News_detail_view",$data);    }
}
