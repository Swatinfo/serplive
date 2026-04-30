<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Locations extends Secure_area {

    function __construct() {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        /* Set Title */
        $this->layouts->set_title(PRODUCT_NAME ." Management:Locations");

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

        $data['permissions'] = $this->Locations_model->get_permissions($this->session->userdata('id'));
        $data['locations'] = $this->Locations_model->get_all_locations();
        $this->layouts->view("locations_view", array(), $data, true);
    }

    public function add() {
        $data['permissions'] = $this->Locations_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if($data['permissions']->add_rec === '1'){
            $this->layouts->view("location_add");
        }
        else{
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the '.$module_alias);
            $this->layouts->view("dashboard",array(),$data,true);
        }
    }

    function insert() {
        $name = $this->input->post('name');
        echo $res = $this->Locations_model->add_location_exist($name);
        if ($res == 'TRUE') {
            $data = array(
                'name' => $this->input->post('name'),
                'created_by' => $this->session->userdata('id'),
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->session->set_flashdata('add_location', array('message' => 'The Location has been Added...', 'class' => 'success'));
            $last_id = $this->Locations_model->location_add($data);
            $comment = array(
                'table_name' => 'locations',
                'record_id' => $last_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => $name . ' created.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Locations_model->enter_comment($comment);
        }
    }

    function view($id) {
        $data['view_location'] = $this->Locations_model->view_location($id);
        $data['permissions'] = $this->Locations_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if($data['permissions']->view_rec === '1'){
            $this->layouts->view("location_info", array(), $data, true);
        }
        else{
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to view the '.$module_alias);
            $this->layouts->view("dashboard",array(),$data,true);
        }
    }

    function edit($id) {
        $data['edit_location'] = $this->Locations_model->view_location($id);
        $data['permissions'] = $this->Locations_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if($data['permissions']->edit_rec === '1'){
            $this->layouts->view("location_add", array(), $data, true);
        }
        else{
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the '.$module_alias);
            $this->layouts->view("dashboard",array(),$data,true);
        }
    }

    function update() {
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        echo $res = $this->Locations_model->update_location_exist($id, $name);
        if ($res == 'TRUE') {
            $data = array('name' => $name,'updated_by' => $this->session->userdata('id'), 'updated' => date('Y-m-d H:i:s', time()));
            $comment = array(
                'table_name' => 'locations',
                'record_id' => $id,
                'comment' => trim($this->input->post('comment')),
                'user_id' => $this->session->userdata('id'),
                'activity' => $name. ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->session->set_flashdata('update_location', array('message' => 'The Location has been Updated Successfully...'));
            $this->Locations_model->location_update($id, $data, $comment);
        }
    }

    function delete() {
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $data = array('is_delete' => '1');
        $comment = array(
            'table_name' => 'locations',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $name. ' deleted.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Locations_model->enter_comment($comment);
        $this->Locations_model->location_delete($id, $data);
    }

}

?>