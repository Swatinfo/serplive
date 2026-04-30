<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Departments extends Secure_area {

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     * 		http://example.com/index.php/welcome
     * 	- or -  
     * 		http://example.com/index.php/welcome/index
     * 	- or -
     * Since this controller is set as the default controller in 
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see http://codeigniter.com/user_guide/general/urls.html
     */
    function __construct() {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        /* Set Title */
        $this->layouts->set_title(PRODUCT_NAME ." Management:Departments");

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
                //->add_include_js("js/jQuery-2.1.4.min.js")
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

        $data['permissions'] = $this->Departments_model->get_permissions($this->session->userdata('id'));
        $data['departments'] = $this->Departments_model->departments_info();
        /* Render View */
        $this->layouts->view("departments_view", array(), $data, true);
    }

    public function departments_add() {
        $data['permissions'] = $this->Departments_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if($data['permissions']->add_rec === '1'){
            $this->layouts->view("departments_add");
        }
        else{
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the '.$module_alias);
            $this->layouts->view("dashboard",array(),$data,true);
        }
    }

    public function edit($id) {
        $data['departments'] = $this->Departments_model->departments_edit($id);

        $data['permissions'] = $this->Departments_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if($data['permissions']->edit_rec === '1'){
            $this->layouts->view("departments_add", array(), $data, true);
        }
        else{
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the '.$module_alias);
            $this->layouts->view("dashboard",array(),$data,true);
        }
        
    }

    function insert() {
        $grp_name = $this->input->post("grp_name");
        $date = date('Y-m-d H:i:s', time());
        $created_by = $this->session->userdata('id');
        echo $res = $this->Departments_model->add_departments_exist($grp_name);
        if ($res == 'TRUE')
        {
            $this->session->set_flashdata('add', array('message' => 'The department has been Added...', 'class' => 'success'));
            $last_id = $this->Departments_model->departments_add($grp_name, $created_by, $date);
            $comment = array(
                'table_name' => 'departments',
                'record_id' => $last_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => $grp_name . ' created.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Departments_model->enter_comment($comment);
        }
    }

    function update() {
        $grp_name = $this->input->post("grp_name");
        $id = $this->input->post("id");
        echo $res = $this->Departments_model->update_departments_exist($id, $grp_name);
        if ($res == 'TRUE') {
            $data = array('name' => $this->input->post("grp_name"));
            $comment = array(
                'table_name' => 'departments',
                'record_id' => $id,
                'comment' => trim($this->input->post('comment')),
                'user_id' => $this->session->userdata('id'),
                'activity' => $grp_name. ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->session->set_flashdata('update', array('message' => 'The department has been Updated Successfully...', 'class' => 'success'));
            $this->Departments_model->departments_update($id, $data, $comment);
        }
    }

    function delete() {
        $id = $this->input->post("id");
        $grp_name = $this->input->post('name');
        $data = array('is_delete' => '1');
        $comment = array(
            'table_name' => 'departments',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $grp_name. ' deleted.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Departments_model->enter_comment($comment);
        $this->Departments_model->departments_delete($id, $data);
    }

    function view($id) {

        $grp_record = $this->Departments_model->grp_record($id);
        if (count($grp_record) <= 0) {
            $grp_record = $this->Departments_model->departments_edit($id);
            $return_res = array();

            foreach ($grp_record as $grp_data) {
                
            }
            $data['return_data'] = array(
                'id' => $grp_data->id,
                'name' => $grp_data->name,
                'created_by' => $grp_data->username,
                'created' => $grp_data->created,
                'child' => $return_res
            );
        } else {
            if (count($grp_record) > 0) {
                foreach ($grp_record as $grp_data) {
                    $return_res[] = array(
                        'user_id' => $grp_data->u_id,
                        'unm' => $grp_data->username,
                        'grp_id' => $grp_data->departments_id,
                        'u_created_by' => $grp_data->u_username,
                        'created' => $grp_data->u_created
                    );
                }
            }

            $data['return_data'] = array(
                'id' => $grp_data->id,
                'name' => $grp_data->name,
                'created_by' => $grp_data->username,
                'created' => $grp_data->created,
                'child' => $return_res
            );
        }
        
        $data['permissions'] = $this->Departments_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if($data['permissions']->view_rec === '1'){
            $this->layouts->view("department_info", array(), $data, true);
        }
        else{
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to view the '.$module_alias);
            $this->layouts->view("dashboard",array(),$data,true);
        }
    }

}

//parsana.vipul
//        vj%7854