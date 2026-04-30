<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Company_masters extends Secure_area {

    function __construct() {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        /* Set Title */
        $this->layouts->set_title(PRODUCT_NAME ." Management:Users");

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

        $data['permissions'] = $this->Company_masters_model->get_permissions($this->session->userdata('id'));
        $data['companies'] = $this->Company_masters_model->get_all_companies();
        $this->layouts->view("company_masters_view", array(), $data, true);
    }

    public function company_add($id = null) {
        $data['permissions'] = $this->Company_masters_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_rec === '1') {
            $this->layouts->view("company_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function insert() {
        $company_name = $this->input->post('company_name');
        echo $res = $this->Company_masters_model->add_company_exist($company_name);
        if ($res == 'TRUE') {
            $data = array(
                'name' => trim($this->input->post('company_name')),
                'email' => trim($this->input->post('email')),
                'contact_person' => trim($this->input->post('contact_person')),
                'phone_number' => trim($this->input->post('phone_number')),
                'fax' => trim($this->input->post('fax')),
                'address' => trim($this->input->post('address')),
                'created_by' => $this->session->userdata('id'),
                'created' => date('Y-m-d H:i:s', time()),
                'allowed_ips' => trim($this->input->post('allowed_ips'))
            );
            $this->session->set_flashdata('add_company', array('message' => 'The company details has been Added...'));
            $last_id = $this->Company_masters_model->company_add($data);
            $comment = array(
                'table_name' => 'company_masters',
                'record_id' => $last_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => $company_name . ' created.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Company_masters_model->enter_comment($comment);
        }
    }

    function edit($id) {
        $data['companies'] = $this->Company_masters_model->view_companies($id);
        $data['permissions'] = $this->Company_masters_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->edit_rec === '1') {
            $this->layouts->view("company_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function update() {
        $id = $this->input->post('id');
        $company_name = $this->input->post('company_name');
        echo $res = $this->Company_masters_model->update_company_exist($id, $company_name);
        if ($res == 'TRUE') {
            $data = array(
                'name' => trim($this->input->post('company_name')),
                'email' => trim($this->input->post('email')),
                'contact_person' => trim($this->input->post('contact_person')),
                'phone_number' => trim($this->input->post('phone_number')),
                'fax' => trim($this->input->post('fax')),
                'address' => trim($this->input->post('address')),
                'allowed_ips' => trim($this->input->post('allowed_ips'))
            );
            $comment = array(
                'table_name' => 'company_masters',
                'record_id' => $id,
                'comment' => trim($this->input->post('comment')),
                'user_id' => $this->session->userdata('id'),
                'activity' => $company_name . ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );

            $this->session->set_flashdata('update_client_product', array('message' => 'The company masters has been updated successfully...'));
            $this->Company_masters_model->company_update($id, $data, $comment);
        }
    }

    function view($id) {
        $data['view_companies'] = $this->Company_masters_model->view_companies($id);
        $data['permissions'] = $this->Company_masters_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->view_rec === '1') {
            $this->layouts->view("company_info", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to view the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function delete() {
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $data = array('is_delete' => '1');
        $comment = array(
            'table_name' => 'company_masters',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $name . ' deleted.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Company_masters_model->enter_comment($comment);
        $this->Company_masters_model->company_delete($id, $data);
    }
    
}

?>