<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Log_report extends Secure_area {

    function __construct() {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        $this->layouts->set_title(PRODUCT_NAME ." Management:Log Report");

        $this->layouts
                ->add_include_css("css/sweetalert.css")
                ->add_include_css("css/bootstrap.min.css")
                ->add_include_css("fonts/font-awesome-4/css/font-awesome.min.css")
                ->add_include_css("css/AdminLTE.min.css")
                ->add_include_css("css/skin-blue.min.css")
//                ->add_include_css("css/datepicker/jquery-ui.css")
                ->add_include_css("css/datepicker/bootstrap-datepicker3.css");

        $this->layouts
                ->add_include_js("js/jquery.js")
                ->add_include_js("js/validate.js")
                ->add_include_js("js/bootstrap.min.js")
                ->add_include_js("js/datepicker/bootstrap-datepicker.js")
//                ->add_include_js("js/datepicker/jquery.min.js")
//                ->add_include_js("js/datepicker/jquery-ui.min.js")
                ->add_include_js("js/sweetalert.min.js")
                ->add_include_js("js/app.min.js");
    }

    public function index() {
        $data = array();
//        $data['permissions'] = $this->Maintenance_model->get_permissions($this->session->userdata('id'));
        $data['modules'] = $this->get_modules();
//        echo "<pre>".print_r($this->pdf_model->get_modules(),true)."</pre>";
        $this->layouts->view("arclog_report_view", array(), $data, true);
    }

    function get_modules()
    {
        $this->db->select('*');
        $this->db->from('users_modules');
        $this->db->where('show_menu', 1);
        $this->db->order_by('module_name', 'ASC');
        return $this->db->get()->result();
    }

//    public function redirect_to_dashboard() {
//        $data['arc_product'] = $this->Dashbord->count_arc_product();
//        $data['client_product'] = $this->Dashbord->count_client_product();
//        $data['testing_tracker'] = $this->Dashbord->count_testing_tracker();
//        $data['arc_partners'] = $this->Dashbord->count_arc_partners();
//        $data['permissions'] = $this->Groups_model->get_permissions($this->session->userdata('id'));
//        return $data;
//    }
}
