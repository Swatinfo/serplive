<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Welcome extends CI_Controller
{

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
    protected $ip = "";

    function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        /* used to load the required css and js files to display the login form to user */


        /* Set Title */
        $this->layouts->set_title(PRODUCT_NAME . " - " . PRODUCT_DISPLAY_NAME);
        $this->ip = $this->input->ip_address();

        $allowed_ips = $this->Company_masters_model->get_all_companies();
        $found_ips = array();
        foreach ($allowed_ips as $allowed_ip) {
            $ips = explode(",", $allowed_ip->allowed_ips);
            $found_ips = array_merge($ips, $found_ips);
            $found_ips[] = $this->input->ip_address();
        }

        /* Set Data */

        $data['company'] = "";
        $data['found_ips'] = $found_ips;
        //        echo $this->ip;
        $data['ip'] = $this->ip;
        $this->layouts
            ->add_include_js("js/validate.js")
            ->add_include_js("js/jquery.js")
            ->add_include_js("js/bootstrap/dist/js/bootstrap.min.js")
            ->add_include_js("plugins/jQuery/jQuery-2.1.4.min.js")
            ->add_include_js("plugins/iCheck/icheck.min.js")
            ->add_include_js("js/jquery.flot/jquery.flot.pie.js")
            ->add_include_js("js/jquery.flot/jquery.flot.resize.js")
            ->add_include_js("js/bootstrap.datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/jquery.flot/jquery.flot.labels.js")
            ->add_include_js("js/behaviour/login_general.js")
            ->add_include_js("js/sweetalert.min.js");


        $this->layouts
            ->add_include_css("css/sweetalert.css")
            ->add_include_css("css/bootstrap.min.css")
            ->add_include_css("fonts/font-awesome-4/css/font-awesome.min.css")
            ->add_include_css("css/AdminLTE.min.css");

        /* check if user loggedin or not if loggedin redirect to dashboard */
        if ($this->Welcomemodel->is_logged_in()) {
            redirect('dashboard');
        }


        /* set the form validation rules */
        $this->form_validation->set_rules('password', 'lang:login_password', '');
        $this->form_validation->set_rules('master_password', 'lang:login_password', '');
        $this->form_validation->set_rules('username', 'lang:login_username', 'callback_login_check');
        $this->form_validation->set_error_delimiters('<div class="alert alert-danger">', '</div>');

        /* redirect to login page if validation fails redirect to dashboard otherwise */
        if ($this->form_validation->run() === FALSE) {

            $this->layouts->view("welcome_message", array(), $data, false);
        } else {
            redirect('dashboard');
        }
    }

    function login_check($username)
    {
        $password = $this->input->post("password");
        $master_password = $this->input->post("master_password");
        $ip = $this->ip;

        /* get the loggedin status form the model */
        $status = $this->Welcomemodel->login($username, $password, $master_password, $ip);
        if ($status == "loggedin") {
            $this->form_validation->set_message('login_check', $this->lang->line('login_already_login'));
            return false;
        } else if ($status == "false") {
            $this->form_validation->set_message('login_check', $this->lang->line('login_invalid_username_and_password'));
            return false;
        } elseif ($status == "loginfailed") {
            $this->form_validation->set_message('login_check', "Your account blocked as you have entered wrong password for 3 or more times. Please contact administrator to unlock your account");
            return false;
        } else {
            return true;
        }
    }

    function logout()
    {
        /* when logging out wipe the session and update the attampt to 0 and set already loggedin to 0 */
        if ($this->Welcomemodel->is_logged_in()) {
            $data_update = array(
                'is_logged_in' => 0,
                'attampt' => 0
            );
            $this->db->where('id', $this->session->userdata('id'));
            $this->db->update('users', $data_update);

            if ($this->session->userdata('id') > 1) {
                /* record the logout activity to user log */
                $comment = array(
                    'table_name' => 'users',
                    'record_id' => $this->session->userdata('id'),
                    'user_id' => $this->session->userdata('id'),
                    'activity' => $this->session->userdata('username') . ' has Logged Out.',
                    'created' => date('Y-m-d H:i:s', time())
                );
                $this->Users_model->enter_comment($comment);
            }
            $this->Welcomemodel->logout();
        } else {
            $this->Welcomemodel->logout();
        }
    }
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */