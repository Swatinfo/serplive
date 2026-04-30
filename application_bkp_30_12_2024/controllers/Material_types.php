<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Material_types extends Secure_area {

    function __construct() {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        $this->layouts->set_title(PRODUCT_NAME ." Management:MaterialTypes");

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
        $this->layouts->add_include_css("css/datatable/dataTables.bootstrap.css");

        $this->layouts
                ->add_include_js("js/datatable/jquery.dataTables.min.js")
                ->add_include_js("js/datatable/dataTables.bootstrap.min.js");

        $data['permissions'] = $this->Material_types_model->get_permissions($this->session->userdata('id'));
        $data['materials'] = $this->Material_types_model->get_all_materials();
        $this->layouts->view("material_types_view", array(), $data, true);
    }

    public function add() {
        $data['permissions'] = $this->Material_types_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if($data['permissions']->add_rec === '1'){
            $this->layouts->view("material_types_add");
        }
        else{
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the '.$module_alias);
            $this->layouts->view("dashboard",array(),$data,true);
        }
    }

    function insert() {
        $name = trim($this->input->post('name'));
        $prefix = trim($this->input->post('prefix'));
        echo $res = $this->Material_types_model->add_material_exist($name, $prefix);
        if ($res == 'TRUE') {
            $data = array(
                'name' => $name,
                'description' => trim($this->input->post("description")),
                'prefix' => $prefix,
                'product_used_for' => trim($this->input->post('product_used_for')),
                'created_by' => $this->session->userdata('id'),
                'created' => date('Y-m-d H:i:s', time())
            );
            $data1 = array(
                'material_type_id' => $prefix,
                'total_record' => '0',
                'year' => date('Y', time()),
                'used_for' => trim($this->input->post('product_used_for')),
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->session->set_flashdata('add_material', array('message' => 'The Material Type has been Added...'));
            $last_id = $this->Material_types_model->material_add($data, $data1);
            $comment = array(
                'table_name' => 'material_types',
                'record_id' => $last_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => $name . ' created.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Material_types_model->enter_comment($comment);
        }
    }

    function view($id) {
        $data['view_material'] = $this->Material_types_model->view_materials($id);
        $data['permissions'] = $this->Material_types_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if($data['permissions']->view_rec === '1'){
            $this->layouts->view("material_types_info", array(), $data, true);
        }
        else{
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to view the '.$module_alias);
            $this->layouts->view("dashboard",array(),$data,true);
        }
    }

    function edit($id) {
        $data['edit_material'] = $this->Material_types_model->view_materials($id);
        $data['permissions'] = $this->Material_types_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if($data['permissions']->edit_rec === '1'){
            $this->layouts->view("material_types_add", array(), $data, true);
        }
        else{
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the '.$module_alias);
            $this->layouts->view("dashboard",array(),$data,true);
        }
    }

    function update() {
        $id = $this->input->post('id');
        $name = trim($this->input->post('name'));
        $prefix = trim($this->input->post('prefix'));
        $h_prefix = trim($this->input->post('h_prefix'));
        echo $res = $this->Material_types_model->update_material_exist($id, $name, $prefix);
        if ($res == 'TRUE') {
            $data = array(
                'name' => $name,
                'description' => trim($this->input->post("description")),
                'prefix' => $prefix,
                'product_used_for' => trim($this->input->post('product_used_for'))
            );
            $data1 = array(
                'material_type_id' => $prefix,
                'used_for' => trim($this->input->post('product_used_for'))
            );
            $comment = array(
                'table_name' => 'material_types',
                'record_id' => $id,
                'comment' => trim($this->input->post('comment')),
                'user_id' => $this->session->userdata('id'),
                'activity' => $name. ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->session->set_flashdata('update_material', array('message' => 'The Material Type has been Updated Successfully...', 'class' => 'success'));
            $this->Material_types_model->material_update($id, $h_prefix, $data, $data1, $comment);
        }
    }

    function delete() {
        $id = $this->input->post('id');
        $prefix = $this->input->post('prefix');
        $name = $this->input->post('name');
        $data = array('is_delete' => '1');
        $comment = array(
            'table_name' => 'material_types',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $name. ' deleted.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Client_products_model->enter_comment($comment);
        $this->Material_types_model->material_types_delete($id, $prefix, $data);
    }

}

?>