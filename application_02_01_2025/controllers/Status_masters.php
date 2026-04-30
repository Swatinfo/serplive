<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Status_masters extends Secure_area {

    function __construct() {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        $this->layouts->set_title(PRODUCT_NAME ." Management:StatusMasters");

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
        $this->layouts
                ->add_include_css("css/datatable/dataTables.bootstrap.css")
//                ->add_include_css("css/colorpicker/bootstrap-colorpicker.min.css");
                ->add_include_css("css/colorpicker/spectrum.css");

        $this->layouts
                ->add_include_js("js/datatable/jquery.dataTables.min.js")
                ->add_include_js("js/datatable/dataTables.bootstrap.min.js")
//                ->add_include_js("js/colorpicker/bootstrap-colorpicker.min.js");
                ->add_include_js("js/colorpicker/spectrum.js");

        $data['permissions'] = $this->Status_masters_model->get_permissions($this->session->userdata('id'));
        $data['status'] = $this->Status_masters_model->get_all_status();
        $this->layouts->view("status_masters_view", array(), $data, true);
    }

    public function add() {
        $this->layouts->add_include_css("css/colorpicker/spectrum.css");
        $this->layouts->add_include_js("js/colorpicker/spectrum.js");

        $data['permissions'] = $this->Status_masters_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if($data['permissions']->add_rec === '1'){
            $this->layouts->view("status_add");
        }
        else{
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the '.$module_alias);
            $this->layouts->view("dashboard",array(),$data,true);
        }
    }

    function insert() {
        $name = $this->input->post('name');
        echo $res = $this->Status_masters_model->add_status_exist($name);
        if ($res == 'TRUE') {
            $data = array(
                'name' => $this->input->post('name'),
                'color' => $this->input->post('color'),
                'created_by' => $this->session->userdata('id'),
                'created_at' => date('Y-m-d H:i:s', time())
            );
            $this->session->set_flashdata('add_status', array('message' => 'The Status has been Added...', 'class' => 'success'));
            $last_id = $this->Status_masters_model->status_add($data);
            $comment = array(
                'table_name' => 'status_masters',
                'record_id' => $last_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => $name . ' created.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Status_masters_model->enter_comment($comment);
        }
    }

    function view($id) {
        $data['view_status'] = $this->Status_masters_model->view_edit_status($id);
        $data['permissions'] = $this->Status_masters_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if($data['permissions']->view_rec === '1'){
            $this->layouts->view("status_info", array(), $data, true);
        }
        else{
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to view the '.$module_alias);
            $this->layouts->view("dashboard",array(),$data,true);
        }
    }

    function edit($id) {
        $this->layouts->add_include_css("css/colorpicker/spectrum.css");
        $this->layouts->add_include_js("js/colorpicker/spectrum.js");

        $data['edit_status'] = $this->Status_masters_model->view_edit_status($id);
        $data['permissions'] = $this->Status_masters_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if($data['permissions']->edit_rec === '1'){
            $this->layouts->view("status_add", array(), $data, TRUE);
        }
        else{
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the '.$module_alias);
            $this->layouts->view("dashboard",array(),$data,true);
        }
    }

    function update() {
        $id = $this->input->post('id');
        $name = $this->input->post('status_name');
        echo $res = $this->Status_masters_model->update_status_exist($id, $name);

        if ($res == 'TRUE') {
            $data = array(
                'name' => $name,
                'color' => $this->input->post('color')
            );
            $comment = array(
                'table_name' => 'status_masters',
                'record_id' => $id,
                'comment' => trim($this->input->post('comment')),
                'user_id' => $this->session->userdata('id'),
                'activity' => $name. ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->session->set_flashdata('update_status', array('message' => 'The Status has been Updated Successfully...'));
            $this->Status_masters_model->status_update($id, $data, $comment);
        }
    }

    function delete() {
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $data = array('is_delete' => '1');
        $comment = array(
            'table_name' => 'status_masters',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $name. ' deleted.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Status_masters_model->enter_comment($comment);
        $this->Status_masters_model->status_delete($id, $data);
    }

}
