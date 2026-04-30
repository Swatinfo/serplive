<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Unit_masters extends Secure_area {

    function __construct() {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        /* Set Title */
        $this->layouts->set_title(PRODUCT_NAME ." Management:UnitMasters");

        /* Include CSS and JS Files */
        $this->layouts
                ->add_include_css("css/sweetalert.css")
                ->add_include_css("css/bootstrap.min.css")
                ->add_include_css("fonts/font-awesome-4/css/font-awesome.min.css")
                ->add_include_css("css/AdminLTE.min.css")
                ->add_include_css("css/skin-blue.min.css");

        $this->layouts
                ->add_include_js("js/jquery.js")
                ->add_include_js("js/validate.js")
                // ->add_include_js("js/jQuery-2.1.4.min.js")
                ->add_include_js("js/bootstrap.min.js")
                ->add_include_js("js/app.min.js")
                ->add_include_js("js/sweetalert.min.js");
    }

    public function redirect_to_dashboard() {
        $data['arc_product'] = $this->Dashbord->count_arc_product();
        $data['client_product'] = $this->Dashbord->count_client_product();
        $data['testing_tracker'] = $this->Dashbord->count_testing_tracker();
        $data['arc_partners'] = $this->Dashbord->count_arc_partners();
        return $data;
    }

    public function index() {
        /* Include CSS and JS Files */
        $this->layouts->add_include_css("css/datatable/dataTables.bootstrap.css");

        $this->layouts
                ->add_include_js("js/datatable/jquery.dataTables.min.js")
                ->add_include_js("js/datatable/dataTables.bootstrap.min.js");

        $data['permissions'] = $this->Unit_masters_model->get_permissions($this->session->userdata('id'));
        $data['unit'] = $this->Unit_masters_model->get_all_units();
        $this->layouts->view("unit_masters_view", array(), $data, true);
    }

    public function add() {
        $data['permissions'] = $this->Unit_masters_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_rec === '1') {
            $this->layouts->view("unit_add");
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function insert() {
        $sname = $this->input->post('short_name');
        echo $res = $this->Unit_masters_model->add_unit_exist($sname);
        if ($res == 'TRUE') {
            $data = array(
                'short_name' => $sname,
                'full_name' => $this->input->post('full_name'),
                'created_by' => $this->session->userdata('id'),
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->session->set_flashdata('add_unit', array('message' => 'The Unit has been Added...'));
            $last_id = $this->Unit_masters_model->unit_add($data);
            $comment = array(
                'table_name' => 'unit_masters',
                'record_id' => $last_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => $sname . ' created.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Unit_masters_model->enter_comment($comment);
        }
    }

    function view($id) {
        $data['view_unit'] = $this->Unit_masters_model->view_unit($id);
        $data['permissions'] = $this->Unit_masters_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->view_rec === '1') {
            $this->layouts->view("unit_info", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to view the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function edit($id) {
        $data['edit_unit'] = $this->Unit_masters_model->view_unit($id);
        $data['permissions'] = $this->Unit_masters_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->edit_rec === '1') {
            $this->layouts->view("unit_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function update() {
        $id = $this->input->post('id');
        $sname = $this->input->post('sname');
        echo $res = $this->Unit_masters_model->update_unit_exist($id, $sname);
        if ($res == 'TRUE') {
            $data = array(
                'short_name' => $sname,
                'full_name' => $this->input->post('fname')
            );
            $comment = array(
                'table_name' => 'unit_masters',
                'record_id' => $id,
                'comment' => trim($this->input->post('comment')),
                'user_id' => $this->session->userdata('id'),
                'activity' => $sname. ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->session->set_flashdata('update_unit', array('message' => 'The Unit has been Updated Successfully...'));
            $this->Unit_masters_model->unit_update($id, $data, $comment);
        }
    }

    function delete() {
        $id = $this->input->post('id');
        $sname = $this->input->post('sname');
        $data = array('is_delete' => '1');
        $comment = array(
            'table_name' => 'unit_masters',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $sname. ' deleted.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Client_products_model->enter_comment($comment);
        $this->Unit_masters_model->unit_delete($id, $data);
    }

}
