<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Users extends Secure_area
{

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     *        http://example.com/index.php/welcome
     *    - or -
     *        http://example.com/index.php/welcome/index
     *    - or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see http://codeigniter.com/user_guide/general/urls.html
     */
    function __construct()
    {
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

    public function redirect_to_dashboard()
    {
        $data['arc_product'] = $this->Dashbord->count_arc_product();
        $data['client_product'] = $this->Dashbord->count_client_product();
        $data['testing_tracker'] = $this->Dashbord->count_testing_tracker();
        $data['arc_partners'] = $this->Dashbord->count_arc_partners();
        return $data;
    }

    public function index()
    {
        /* Include CSS and JS Files */
        $this->layouts->add_include_css("css/datatable/dataTables.bootstrap.min.css")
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

        $data['permissions'] = $this->Users_model->get_permissions($this->session->userdata('id'));
        //        $data['users'] = $this->Users_model->get_all_user();
        $data['users'] = $this->Users_model->get_all_user_index();

        /*if ($this->session->userdata('is_sys_admin') === '1') {
            foreach ($data['users'] as $userInfo) {
                if ($userInfo->id >= 64) {
                    $old_user_job_title = array(
                        'user_id' => $userInfo->id,
                        'designation' => trim($userInfo->job_title),
                        'username' => trim($userInfo->username),
                        'change_date' => date('Y-m-d H:i:s', strtotime($userInfo->created))
                    );
                    $this->Users_model->old_user_job_title_update($old_user_job_title);
                }
            }
        }*/

        $this->layouts->view("users_view", array(), $data, true);


        //        $this->db->select('*');
        //        $this->db->from('users');
        //        $this->db->where('is_delete', '0');
        //        $userData = $this->db->get()->result();
        //        foreach($userData as $userInfo){
        //            $old_user_job_title = array(
        //                'user_id' => $userInfo->id,
        //                'designation' => $userInfo->job_title,
        //                'username' => $userInfo->username,
        //                'change_date' => $userInfo->created
        //            );
        //            $this->Users_model->old_user_job_title_update($old_user_job_title);
        //        }
    }

    public function users_add($id = null)
    {
        $data['groups'] = $this->Groups_model->group_info();
        $data['departments'] = $this->Users_model->department_info();
        $data['edit_user'] = $this->Users_model->edit_users($id);
        $data['modules'] = $this->Users_model->get_all_modules();

        $data['permissions'] = $this->Users_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_rec === '1') {
            $this->layouts->view("users_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function insert()
    {
        $username = $this->input->post('username');
        $email = $this->input->post('email');
        echo $res = $this->Users_model->add_user_exist($username, $email);
        if ($res == 'TRUE') {
            $post = array();
            foreach ($_POST as $key => $value) {
                $post[$key] = $this->input->post($key);
            }

            $edit_permission = "";
            if (isset($post['edit_permission'])) {
                $edit_permission = "1";
            } else {
                $edit_permission = "0";
            }
            $remove_user_lock = "";
            if (isset($post['remove_user_lock'])) {
                $remove_user_lock = "1";
            } else {

                $remove_user_lock = "0";
            }

            $data = array(
                $unm = $this->input->post("username"),
                $pass = md5($this->input->post("password")),
                $email = $this->input->post("email"),
                $grp_id = $this->input->post("group_id"),
                $job_ttl = $this->input->post("job_title"),
                $desg = $this->input->post("departments_id"),
                $created_by = $this->session->userdata('id'),
                $date = date('Y-m-d H:i:s', time()),
                $edit_permission = $edit_permission,
                $status = $this->input->post('status'),
                $master_pass = md5($this->input->post("master_password")),
                $allow_out_of_office_access = $this->input->post("allow_out_of_office_access"),
                $remove_user_lock = $remove_user_lock,
                $first_name = $this->input->post("first_name"),
                $last_name = $this->input->post("last_name"),
            );


            $last_id = $this->Users_model->user_add($data);
            $old_user_job_title = array(
                'user_id' => $last_id,
                'designation' => trim($job_ttl),
                'username' => trim($this->input->post('username')),
                'full_name' => trim($this->input->post("first_name")) . " " . trim($this->input->post("last_name")),
                'change_date' => date('Y-m-d H:i:s')
            );
            $this->Users_model->old_user_job_title_update($old_user_job_title);

            $user_data = $this->Users_model->get_specific_user($username);
            if ($this->session->userdata('edit_permission') === '1' || $this->session->userdata('is_sys_admin') === '1') {
                $this->Users_model->add_edit_permissions($post, $user_data->id);
            }

            $this->session->set_flashdata('add_user', array('message' => 'The User has been Added...', 'class' => 'success'));
            $comment = array(
                'table_name' => 'users',
                'record_id' => $last_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => $username . ' created.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Users_model->enter_comment($comment);
        }
    }

    function update()
    {
        $id = $this->input->post('id');
        $username = $this->input->post('username');
        $email = $this->input->post('email');
        echo $res = $this->Users_model->update_user_exist($id, $username, $email);
        if ($res == 'TRUE') {

            $post = array();
            foreach ($_POST as $key => $value) {
                $post[$key] = $this->input->post($key);
            }


            $edit_permission = "";
            if (isset($post['edit_permission'])) {
                $edit_permission = "1";
            } else {

                $edit_permission = "0";
            }
            $remove_user_lock = "";
            if (isset($post['remove_user_lock'])) {
                $remove_user_lock = "1";
            } else {

                $remove_user_lock = "0";
            }

            if (trim($this->input->post('password') != "")) {
                $data = array(
                    'username' => $this->input->post('username'),
                    'password' => md5($this->input->post('password')),
                    'email' => $this->input->post('email'),
                    'group_id' => $this->input->post('group_id'),
                    'job_title' => $this->input->post('job_title'),
                    'departments_id' => $this->input->post('departments_id'),
                    'edit_permission' => $edit_permission,
                    'remove_user_lock' => $remove_user_lock,
                    'status' => $this->input->post('status'),
                    'first_name' => $this->input->post("first_name"),
                    'last_name' => $this->input->post("last_name"),
                );
            } else {
                $data = array(
                    'username' => $this->input->post('username'),
                    //'password' => md5($this->input->post('password')),
                    'group_id' => $this->input->post('group_id'),
                    'email' => $this->input->post('email'),
                    'job_title' => $this->input->post('job_title'),
                    'departments_id' => $this->input->post('departments_id'),
                    'edit_permission' => $edit_permission,
                    'remove_user_lock' => $remove_user_lock,
                    'status' => $this->input->post('status'),
                    'first_name' => $this->input->post("first_name"),
                    'last_name' => $this->input->post("last_name"),
                );
            }

            if (trim($this->input->post('old_job_title')) != trim($this->input->post('job_title'))) {
                $old_user_job_title = array(
                    'user_id' => $id,
                    'designation' => trim($this->input->post('old_job_title')),
                    'username' => trim($this->input->post('username')),
                    'full_name' => trim($this->input->post("first_name")) . " " . trim($this->input->post("last_name")),
                    'change_date' => date('Y-m-d H:i:s')
                );
                $this->Users_model->old_user_job_title_update($old_user_job_title);
            }
            $comment = array(
                'table_name' => 'users',
                'record_id' => $id,
                'comment' => trim($this->input->post('comment')),
                'user_id' => $this->session->userdata('id'),
                'activity' => $username . ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );
            if ($this->session->userdata('id') != 1) {
                $this->Users_model->user_update($id, $data, $comment);
            }else{
                $comment = array();
                $this->Users_model->user_update($id, $data, $comment);
            }
            if (trim($this->input->post('master_password') != "")) {

                $this->db->set('master_password', md5($this->input->post('master_password')));
                $this->db->set('allow_out_of_office_access', $this->input->post('allow_out_of_office_access'));
                $this->db->where('id', $id);
                $this->db->update('users');
            }
            if ($this->session->userdata('edit_permission') === '1' || $this->session->userdata('is_sys_admin') === '1') {

                $a = $this->Users_model->add_edit_permissions($post, $id);
            }

            $this->session->set_flashdata('update_user', array('message' => 'The User has been Updated Successfully...', 'class' => 'success'));
        }
    }

    function view($id)
    {
        $data['view_user'] = $this->Users_model->view_users($id);
        $data['permissions'] = $this->Users_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->view_rec === '1') {

            /*foreach ($data['view_user'] as $a) {
                $old_user_job_title = array(
                    'user_id' => $id,
                    'username' => trim($a->username),
                    'designation' => trim($a->job_title),
                    'username' => trim($this->input->post('username')),
                    'change_date' => date('Y-m-d H:i:s',strtotime($a->created)
                );
                $this->Users_model->old_user_job_title_update($old_user_job_title);
            }*/

            $this->layouts->view("user_info", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to view the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function edit($id)
    {
        $data['edit_user'] = $this->Users_model->edit_users($id);
        $data['groups'] = $this->Groups_model->group_info();
        $data['departments'] = $this->Users_model->department_info();
        $data['permission'] = $this->Users_model->get_all_permissions($id);

        $data['permissions'] = $this->Users_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->edit_rec === '1') {
            $this->layouts->view("users_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function delete()
    {
        $id = $this->input->post('id');
        $username = $this->input->post('username');
        $data = array('is_delete' => '1');
        $comment = array(
            'table_name' => 'users',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $username . ' deleted.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Users_model->enter_comment($comment);
        $this->Users_model->user_delete($id, $data);
    }

    function remove_user_lock()
    {
        $id = $this->input->post('id');
        $username = $this->input->post('username');
        $data = array('is_logged_in' => '0', 'attampt' => '0');

        $comment = array(
            'table_name' => 'users',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $username . ' unlocked.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Users_model->enter_comment($comment);
        $this->Users_model->user_unlock($id, $data);
    }

    function change_password($id)
    {


        $this->layouts->view("change_password");
        //        $this->layouts->view("dashboard", array(), $data, true);
    }

    function get_old_password()
    {
        $id = $this->input->post('user_id');
        $old_password = md5($this->input->post('old_password'));
        echo $this->Users_model->get_old_password($id, $old_password);
    }

    function set_new_password()
    {
        $id = $this->input->post('user_id');
        $new_password = md5($this->input->post('new_password'));
        $this->Users_model->set_new_password($id, $new_password);


        $comment = array(
            'table_name' => 'users',
            'record_id' => $this->session->userdata('id'),
            'user_id' => $this->session->userdata('id'),
            'activity' => $this->session->userdata('username') . ' has changed password.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Users_model->enter_comment($comment);
    }
}
