<?php

class Welcomemodel extends CI_Model
{
    /*
      Attempts to login User and set session
     */

    public $outputData;  /* Holds the output data for each view */
    public $loggedInUser;

    function get_permissions($user_id)
    {
        $this->db->select('id, user_id, module_id, show_module');
        $this->db->from('users_permissions');
        $this->db->where('user_id', $user_id);
        return $this->db->get()->result();
    }

    function login($username, $password, $master_password = "", $ip = "")
    {
        $query = "";
        $status;
        $attampt = $this->db->query("Select u.*,g.id as g_id,g.name as g_name"
            . " from users u "
            . " left join groups_lims g on u.group_id = g.id "
            . "where (u.username='" . $username . "') "
            . "and u.is_delete = '0' ");
        //        echo $this->db->last_query();
        if ($attampt->num_rows() == 1) {
            $attampt_row = $attampt->row();
            //            echo "<br />came here";
            //            echo "<br />".$attampt_row->attampt;
            if ($attampt_row->attampt >= 3) {
                if ($attampt_row->attampt == 3) {
                    $comment = array(
                        'table_name' => 'users',
                        'record_id' => $attampt_row->id,
                        'user_id' => $attampt_row->id,
                        'activity' => $attampt_row->username . ' has been locked.',
                        'created' => date('Y-m-d H:i:s', time())
                    );
                    $this->Users_model->enter_comment($comment);
                }
                return "loginfailed";
            }
        }
        $company_name = "";
        $company_address = "";
        $allowed_ips = $this->Company_masters_model->get_all_companies();
        $found_ips = array();
        foreach ($allowed_ips as $allowed_ip) {
            $company_name = $allowed_ip->name;
            $company_address = $allowed_ip->address;
            $ips = explode(",", $allowed_ip->allowed_ips);
            $found_ips = array_merge($ips, $found_ips);
            $found_ips[] = $ip;
        }

        //        $this->db->set('is_logged_in', 0);
        //        $this->db->update('users');

        if (in_array($ip, $found_ips)) {
            //        if ($ip !== "") {

            $query = $this->db->query("Select u.*,g.id as g_id,g.name as g_name,group_id from users u left join groups_lims g on u.group_id = g.id where (u.username='" . $username . "') and u.password='" . md5($password) . "' and u.is_delete = '0' ");
        } else {
            $query = $this->db->query("Select u.*,g.id as g_id,g.name as g_name,group_id"
                . " from users u "
                . " left join groups_lims g on u.group_id = g.id "
                . " where (u.username='" . $username . "') "
                . " and u.password='" . md5($password) . "' "
                . " and u.allow_out_of_office_access=1"
                . " and u.master_password='" . md5($master_password) . "' "
                . "and u.is_delete = '0' ");
        }


        $token = "";
        $codeAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $codeAlphabet .= "abcdefghijklmnopqrstuvwxyz";
        $codeAlphabet .= "0123456789";
        $max = strlen($codeAlphabet); // edited
        $length = 15;

        /* for ($i = 0; $i < $length; $i++) {
            $token .= $codeAlphabet[random_int(0, $max - 1)];
        }*/


        /* $query = $this->db->get_where('user_master', array('username' => $username, 'password'=>md5($password), 'active'=> 0), 1); */
        //        echo $this->db->last_query();
        if ($query->num_rows() == 1) {
            $row = $query->row();

            if ($row->status === '1') {
                if ($row->is_sys_admin == 1) {
                    $this->session->set_userdata('id', $row->id);
                    $this->session->set_userdata('main_id', '1');
                    $this->session->set_userdata('origianl_user_id', $row->id);
                    $this->session->set_userdata('username', $row->username);
                    $this->session->set_userdata('email', $row->email);
                    $this->session->set_userdata('department', $row->department);
                    $this->session->set_userdata('job_title', $row->job_title);
                    $this->session->set_userdata('created', $row->created);
                    $this->session->set_userdata('group_name', $row->g_name);
                    $this->session->set_userdata('group_id', $row->group_id);
                    $this->session->set_userdata('is_sys_admin', $row->is_sys_admin);
                    $this->session->set_userdata('edit_permission', $row->edit_permission);
                    $this->session->set_userdata('remove_user_lock', $row->remove_user_lock);
                    $this->session->set_userdata('company_name', $company_name);
                    $this->session->set_userdata('company_address', $company_address);

                    $module_permissions = array();
                    $permissions = $this->Users_model->get_all_permissions($row->id);
                    foreach ($permissions as $permission) {
                        $module_permissions[$permission->module_name] = $permission->show_module;
                    }
                    $this->session->set_userdata('module_permission', $module_permissions);
                    $data_update = array(
                        'is_logged_in' => 1,
                        'attampt' => 0,
                        'last_logged_in' => date('Y-m-d H:i:s', time())
                    );
                    $this->db->where('id', $row->id);
                    $this->db->update('users', $data_update);
                    if ($this->session->userdata('id') > 1) {
                        $comment = array(
                            'table_name' => 'users',
                            'record_id' => $this->session->userdata('id'),
                            'user_id' => $this->session->userdata('id'),
                            'activity' => $this->session->userdata('username') . ' has Logged In.',
                            'created' => date('Y-m-d H:i:s', time())
                        );
                        $this->Users_model->enter_comment($comment);
                    }
                    return "true";
                } else {
                    if ($row->is_logged_in == 0) {

                        $this->session->set_userdata('id', $row->id);
                        $this->session->set_userdata('main_id', $row->id);
                        $this->session->set_userdata('origianl_user_id', $row->id);
                        $this->session->set_userdata('username', $row->username);
                        $this->session->set_userdata('email', $row->email);
                        $this->session->set_userdata('department', $row->department);
                        $this->session->set_userdata('job_title', $row->job_title);
                        $this->session->set_userdata('created', $row->created);
                        $this->session->set_userdata('group_name', $row->g_name);
                        $this->session->set_userdata('group_id', $row->group_id);
                        $this->session->set_userdata('is_sys_admin', $row->is_sys_admin);
                        $this->session->set_userdata('edit_permission', $row->edit_permission);
                        $this->session->set_userdata('remove_user_lock', $row->remove_user_lock);
                        $this->session->set_userdata('company_name', $company_name);
                        $this->session->set_userdata('company_address', $company_address);

                        $module_permissions = array();
                        $permissions = $this->Users_model->get_all_permissions($row->id);
                        foreach ($permissions as $permission) {
                            $module_permissions[$permission->module_name] = $permission->show_module;
                        }
                        $this->session->set_userdata('module_permission', $module_permissions);
                        $data_update = array(
                            'is_logged_in' => 1,
                            'attampt' => 0,
                            'last_logged_in' => date('Y-m-d H:i:s', time())
                        );
                        $this->db->where('id', $row->id);
                        $this->db->update('users', $data_update);
                        if ($this->session->userdata('id') > 1) {
                            $comment = array(
                                'table_name' => 'users',
                                'record_id' => $this->session->userdata('id'),
                                'user_id' => $this->session->userdata('id'),
                                'activity' => $this->session->userdata('username') . ' has Logged In.',
                                'created' => date('Y-m-d H:i:s', time())
                            );
                            $this->Users_model->enter_comment($comment);
                        }
                        return "true";
                    } else {
                        return "loggedin";
                    }
                }
            } else {
                return "false";
            }
        } else {
            //            $data_update = array(
            //                'attampt' => 1
            //            );
            $this->db->where('username', $username);
            $this->db->set('attampt', 'attampt+1', FALSE);
            $this->db->update('users');
            return 'false';
        }
    }

    function switch_back($id) {}

    function switch_user($id, $switch_back = 0)
    {
        $query = "";
        //        echo "Select u.*,g.id as g_id,g.name as g_name from users u left join groups_lims g on u.group_id = g.id where (u.id='" . $id . "') and u.is_delete = '0'";


        $company_name = "";
        $company_address = "";
        $allowed_ips = $this->Company_masters_model->get_all_companies();
        $found_ips = array();
        foreach ($allowed_ips as $allowed_ip) {
            $company_name = $allowed_ip->name;
            $company_address = $allowed_ip->address;
            $ips = explode(",", $allowed_ip->allowed_ips);
            $found_ips = array_merge($ips, $found_ips);
            $found_ips[] = $this->input->ip_address();
        }


        $query = $this->db->query("Select u.*,g.id as g_id,g.name as g_name,group_id from users u left join groups_lims g on u.group_id = g.id where (u.id='" . $id . "') and u.is_delete = '0' ");

        if ($query->num_rows() == 1) {
            $row = $query->row();
            //            print_r($row);
            if ($row->status === '1') {



                $this->session->set_userdata('id', $row->id);
                $this->session->set_userdata('origianl_user_id', 1);
                $this->session->set_userdata('username', $row->username);
                $this->session->set_userdata('email', $row->email);
                $this->session->set_userdata('department', $row->department);
                $this->session->set_userdata('job_title', $row->job_title);
                $this->session->set_userdata('created', $row->created);
                $this->session->set_userdata('group_name', $row->g_name);
                $this->session->set_userdata('group_id', $row->group_id);
                $this->session->set_userdata('is_sys_admin', $row->is_sys_admin);
                $this->session->set_userdata('edit_permission', $row->edit_permission);
                $this->session->set_userdata('remove_user_lock', $row->remove_user_lock);
                $this->session->set_userdata('company_name', $company_name);
                $this->session->set_userdata('company_address', $company_address);
                $module_permissions = array();
                $permissions = $this->Users_model->get_all_permissions($row->id);
                foreach ($permissions as $permission) {
                    $module_permissions[$permission->module_name] = $permission->show_module;
                }
                $this->session->set_userdata('module_permission', $module_permissions);
                $data_update = array(
                    //                        'is_logged_in' => 1,
                    'attampt' => 0,
                    //                        'last_logged_in' => date('Y-m-d H:i:s', time())
                );
                $this->db->where('id', $row->id);
                $this->db->update('users', $data_update);
                if ($this->session->userdata('id') > 1) {
                    //                        $comment = array(
                    //                            'table_name' => 'users',
                    //                            'record_id' => $this->session->userdata('id'),
                    //                            'user_id' => $this->session->userdata('id'),
                    //                            'activity' => $this->session->userdata('username') . ' has Logged In.',
                    //                            'created' => date('Y-m-d H:i:s', time())
                    //                        );
                    //                        $this->Users_model->enter_comment($comment);
                }
                echo "true";
            } else {
                echo "error";
            }
        }
    }

    /*
      Determins if a employee is logged in
     */

    function is_logged_in()
    {
        return $this->session->userdata('id') !== false;
    }

    /*
      Gets information about the currently logged in employee.
     */

    function get_logged_in_employee_info()
    {
        if ($this->is_logged_in()) {

            //            echo print_r($this->session->userdata);
            return $this->get_info($this->session->userdata('id'));
        }
        return false;
    }

    function logout()
    {



        $this->auth_model->clearUserSession();
        $this->auth_model->clearUserCookie(array('username', 'password'));
        $this->session->sess_destroy();

        redirect('welcome');
    }

    /*
      Gets information about a particular user
     */

    function get_info($employee_id)
    {
        $permission = array();
        $query = $this->db->query("Select * from users where id='" . $employee_id . "'");
        if ($query->num_rows() != 0) {
            $a = $query->row();

            return $a;
        } else {
            //Get empty base parent object, as $employee_id is NOT an employee
            $person_obj = parent::get_info(-1);
            //Get all the fields from employee table
            $fields = $this->db->list_fields('users');
            //append those fields to base parent object, we we have a complete empty object
            foreach ($fields as $field) {
                $person_obj->$field = '';
            }
            return $person_obj;
        }
    }

    function file_upload($id, $image)
    {
        $this->db->where('id', $id);
        $this->db->update('users', $image);
    }
}
