<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Client_products extends Secure_area {

    function __construct() {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }
        $this->layouts->set_title(PRODUCT_NAME ." Management:ClientProducts");

        $this->layouts
                ->add_include_css("css/bootstrap.min.css")
                ->add_include_css("fonts/font-awesome-4/css/font-awesome.min.css")
                ->add_include_css("css/AdminLTE.min.css")
                ->add_include_css("css/skin-blue.min.css")
                ->add_include_css("css/sweetalert.css");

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
                ->add_include_css("css/datatable/dataTables.bootstrap.min.css")
                ->add_include_css("css/datatable/buttons.bootstrap.min.css");

        $this->layouts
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

        $data['permissions'] = $this->Client_products_model->get_permissions($this->session->userdata('id'));
        $data['client_products'] = $this->Client_products_model->get_all_products();
        $this->layouts->view("client_products_view", array(), $data, true);
    }

    public function add() {
        $data['units'] = $this->Client_products_model->get_units();
        $data['clients'] = $this->Client_products_model->get_clients();
        $data['materials'] = $this->Client_products_model->get_materials();
        $data['status'] = $this->Client_products_model->get_status();

        $data['permissions'] = $this->Client_products_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_rec === '1') {
            $this->layouts->view("client_products_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function insert() {
        $status = $this->input->post('status');
        if ($status == 'Active')
            $s = '1';
        if ($status == 'Deactive')
            $s = '0';
        if ($status == 'OnHold')
            $s = '2';
        $data = array(
            'name' => trim($this->input->post('name')),
            'strength' => trim($this->input->post('strength')),
            'unit' => trim($this->input->post('unit')),
            'suffix' => trim($this->input->post('suffix')),
            'client_id' => trim($this->input->post('client_id')),
            'product_code' => trim($this->input->post('product_code')),
            'material_type_id' => trim($this->input->post('material_type_id')),
            'status_master_id' => $s,
            'created_by' => $this->session->userdata('id'),
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->session->set_flashdata('add_client_product', array('message' => 'The Client Product has been Added...'));
        $last_id = $this->Client_products_model->client_products_add($data);
        $comment = array(
            'table_name' => 'client_products',
            'record_id' => $last_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($this->input->post('product_code')) . ' created.',
            'created' => date('Y-m-d H:i:s', time())
        );


        $all_users = $this->Users_model->get_all_user();
        // roles : 1. Administration, 2. QA
        // $user_data = $this->Users_model->get_user_by_role(1);
        foreach ($all_users as $user) {
            if ($user->id != $this->session->userdata('id')) {
                $notification[] = array(
                    'record_id' => $last_id,
                    'ref_number' => trim($this->input->post('product_code')),
                    'user_id' => $user->id,
                    'module_id' => 'client_products',
                    'action_type' => 'add',
                    'added_by' => $this->session->userdata('id'),
                    'is_read' => '0',
                );
            }
        }
        if (count($notification) > 0) {
            $this->Dashbord->add_notification($notification);
        }
    }

    function view($id) {
        $data['c_products'] = $this->Client_products_model->view_client_products($id);
        $data['permissions'] = $this->Client_products_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->view_rec === '1') {
            $this->layouts->view("client_products_info", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to view the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function edit($id) {
        $data['units'] = $this->Client_products_model->get_units();
        $data['clients'] = $this->Client_products_model->get_clients();
        $data['materials'] = $this->Client_products_model->get_materials();
        $data['edit_products'] = $this->Client_products_model->view_client_products($id);
        $data['permissions'] = $this->Client_products_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->edit_rec === '1') {
            $this->layouts->view("client_products_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function update() {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        if ($status == 'Active')
            $s = '1';
        if ($status == 'Deactive')
            $s = '0';
        if ($status == 'OnHold')
            $s = '2';
        $data = array(
            'name' => trim($this->input->post('name')),
            'strength' => trim($this->input->post('strength')),
            'unit' => trim($this->input->post('unit')),
            'suffix' => trim($this->input->post('suffix')),
            'client_id' => trim($this->input->post('client_id')),
            'product_code' => trim($this->input->post('product_code')),
            'material_type_id' => trim($this->input->post('material_type_id')),
            'status_master_id' => $s
        );
        $comment = array(
            'table_name' => 'client_products',
            'record_id' => $id,
            'comment' => trim($this->input->post('comment')),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($this->input->post('product_code')) . ' updated.',
            'created' => date('Y-m-d H:i:s', time())
        );

        $all_users = $this->Users_model->get_all_user();
        // roles : 1. Administration, 2. QA
        // $user_data = $this->Users_model->get_user_by_role(1);
        foreach ($all_users as $user) {
            if ($user->id != $this->session->userdata('id')) {
                $notification[] = array(
                    'record_id' => $id,
                    'ref_number' => trim($this->input->post('product_code')),
                    'user_id' => $user->id,
                    'module_id' => 'client_products',
                    'action_type' => 'update',
                    'added_by' => $this->session->userdata('id'),
                    'is_read' => '0',
                );
            }
        }
        if (count($notification) > 0) {
            $this->Dashbord->add_notification($notification);
        }
        $this->session->set_flashdata('update_client_product', array('message' => 'The Client Product has been Updated Successfully...'));
        $this->Client_products_model->client_products_update($id, $data, $comment);
    }

    function delete() {
        $id = $this->input->post('id');
        $product_code = $this->input->post('product_code');
        $data = array('is_delete' => '1');
        $comment = array(
            'table_name' => 'client_products',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $product_code . ' deleted.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Client_products_model->enter_comment($comment);
        $this->Client_products_model->client_products_delete($id, $data);
    }

}

?>