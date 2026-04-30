<?php

class Secure_area extends CI_Controller {
    /*
      Controllers that are considered secure extend Secure_area, optionally a $module_id can
      be set to also check if a user can access a particular module in the system.
     */

    private $user_info = "";

    function __construct($module_id = null) {
        parent::__construct();
        $this->load->model('Welcomemodel');
        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }   
//        echo print_r($this->session->userdata);
        //load up global data
        $this->output->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
        
        $logged_in_user_info = $this->Welcomemodel->get_logged_in_employee_info();
        $user_info = $logged_in_user_info;
        $data['user_info'] = $logged_in_user_info;
        
        $all_users = $this->Users_model->get_all_switch_user();
        $data['all_users'] = $all_users;
        $this->load->vars($data);

        //$data['allowed_modules'] = $this->Module->get_module_name($logged_in_user_info->modid);
    }

}

?>
