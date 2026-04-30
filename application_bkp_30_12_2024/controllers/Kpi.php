<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Kpi extends Secure_area {

    function __construct() {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        $this->layouts->set_title(PRODUCT_NAME ."Management:KPI Master");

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
        $this->layouts
//                ->add_include_css("css/datatable/jquery.dataTables.css")
                ->add_include_css("css/datatable/dataTables.bootstrap.min.css")
                ->add_include_css("css/datatable/buttons.bootstrap.min.css");

        $this->layouts
//                ->add_include_js("js/datatable/jquery-1.12.4.js")
                ->add_include_js("js/datatable/jquery.dataTables.min.js")
                ->add_include_js("js/datatable/dataTables.buttons.min.js")
                ->add_include_js("js/datatable/dataTables.bootstrap.min.js")
                ->add_include_js("js/datatable/buttons.bootstrap.min.js")
                ->add_include_js("js/datatable/buttons.flash.js")
                ->add_include_js("js/datatable/jszip.min.js")
                ->add_include_js("js/datatable/pdfmake.min.js")
                ->add_include_js("js/datatable/vfs_fonts.js")
                ->add_include_js("js/datatable/buttons.html5.min.js")
                ->add_include_js("js/datatable/buttons.print.js");
        $permissions = $this->Kpi_model->get_permissions($this->session->userdata('id'));
        $data['permissions'] = $permissions;
        $data['modules'] = $this->pdf_model->get_modules();
//        $data['kpis'] = $this->Kpi_model->get_all_kpi($permissions);
        $this->layouts->view("kpi_add", array(), $data, true);
    }

    public function kpi_report() {

        $this->layouts
//                ->add_include_css("css/datatable/jquery.dataTables.css")
                ->add_include_css("css/datatable/dataTables.bootstrap.min.css")
                ->add_include_css("css/datatable/buttons.bootstrap.min.css");

        $this->layouts
//                ->add_include_js("js/datatable/jquery-1.12.4.js")
                ->add_include_js("js/datatable/jquery.dataTables.min.js")
                ->add_include_js("js/datatable/dataTables.buttons.min.js")
                ->add_include_js("js/datatable/dataTables.bootstrap.min.js")
                ->add_include_js("js/datatable/buttons.bootstrap.min.js")
                ->add_include_js("js/datatable/buttons.flash.js")
                ->add_include_js("js/datatable/jszip.min.js")
                ->add_include_js("js/datatable/pdfmake.min.js")
                ->add_include_js("js/datatable/vfs_fonts.js")
                ->add_include_js("js/datatable/buttons.html5.min.js")
                ->add_include_js("js/datatable/buttons.print.js");

        $data = array();

        $permissions = $this->Kpi_model->get_permissions($this->session->userdata('id'));
        $data['permissions'] = $permissions;
        $data['modules'] = $this->pdf_model->get_modules();
//        $data['kpis'] = $this->Kpi_model->get_all_kpi($permissions);
        $this->layouts->view("kpi_report", array(), $data, true);
    }

    public function get_data() {
        echo $this->Kpi_model->get_data();
    }

    function add_kpi() {

        $kpi_text = $this->input->post('work_done');
        $kpi_created_at = date('Y-m-d', strtotime($this->input->post('work_date')));
        $now = date('H:i:s');
        $kpi_created_at = $kpi_created_at . " " . $now;
        $data = array(
            'kpi_text' => $kpi_text,
            'kpi_created_at' => $kpi_created_at,
            'kpi_created_by' => $this->session->userdata('id')
        );

        $this->Kpi_model->insert_kpi($data);
    }

    function view_kpi($id) {
        $data = array();
        $permissions = $this->Kpi_model->get_permissions($this->session->userdata('id'));
        $data['permissions'] = $permissions;
        $data['modules'] = $this->pdf_model->get_modules();
        $data['view_kpi'] = $this->Kpi_model->get_single_kpi($id);
        $this->layouts->view("kpi_view", array(), $data, true);
    }

    function approve_kpi() {
        $id = $this->input->post('id');
        $kpi_comment = $this->input->post('kpi_comment');

        $data = array(
            'kpi_comment' => $kpi_comment,
            'is_kpi_approved' => 1,
            'kpi_updated_at' => date('Y-m-d H:i:s'),
            'kpi_approved_by' => $this->session->userdata('id'),
            'kpi_updated_by' => $this->session->userdata('id')
        );

        $this->Kpi_model->approve_kpi($id, $data);
    }

}
