<?php

class Users_model extends CI_Model
{

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'users');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_all_user_index()
    {
        $this->db->select('u.*, g.name, user.username as u_username,d.name as department_name');
        $this->db->from('users u');
        $this->db->join('groups_lims g', 'u.group_id = g.id', 'left');
        $this->db->join('departments d', 'u.departments_id = d.id', 'left');
        $this->db->join('users user', 'u.created_by = user.id', 'left');
        $this->db->where('u.is_delete', '0');
        //        $this->db->where('u.status', '1');
        //        $this->db->where('u.is_sys_admin', '0');
        $this->db->where('u.id > ', '1');
        $this->db->where('g.is_delete', '0');
        $this->db->order_by('u.updated', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    function get_all_user()
    {
        $this->db->select('u.*, g.name, user.username as u_username,d.name as department_name');
        $this->db->from('users u');
        $this->db->join('groups_lims g', 'u.group_id = g.id', 'left');
        $this->db->join('departments d', 'u.departments_id = d.id', 'left');
        $this->db->join('users user', 'u.created_by = user.id', 'left');
        $this->db->where('u.is_delete', '0');
        //        $this->db->where('u.status', '1');
        $this->db->where('u.is_sys_admin', '0');
        $this->db->where('g.is_delete', '0');
        $this->db->order_by('u.updated', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    function get_all_switch_user()
    {
        $this->db->select('u.*, g.name, user.username as u_username,d.name as department_name');
        $this->db->from('users u');
        $this->db->join('groups_lims g', 'u.group_id = g.id', 'left');
        $this->db->join('departments d', 'u.departments_id = d.id', 'left');
        $this->db->join('users user', 'u.created_by = user.id', 'left');
        $this->db->where('u.is_delete', '0');
        $this->db->where('u.status', '1');
        //        $this->db->where('u.is_sys_admin', '0');
        $this->db->where('g.is_delete', '0');
        $this->db->order_by('u.username', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    function get_all_user_login_reset()
    {
        $this->db->select('u.*, g.name, user.username as u_username,d.name as department_name');
        $this->db->from('users u');
        $this->db->join('groups_lims g', 'u.group_id = g.id', 'left');
        $this->db->join('departments d', 'u.departments_id = d.id', 'left');
        $this->db->join('users user', 'u.created_by = user.id', 'left');
        $this->db->where('u.is_delete', '0');
        //        $this->db->where('u.status', '1');
        //        $this->db->where('u.is_sys_admin', '0');
        $this->db->where('g.is_delete', '0');
        $this->db->order_by('u.id', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    function get_user_by_role($group_id)
    {
        $this->db->select('u.*, g.name, user.username as u_username');
        $this->db->from('users u');
        $this->db->join('groups_lims g', 'u.group_id = g.id', 'left');
        $this->db->join('users user', 'u.created_by = user.id', 'left');
        $this->db->where('u.is_delete', '0');
        $this->db->where('u.is_sys_admin', '0');
        $this->db->where('g.is_delete', '0');
        $this->db->where('u.group_id', $group_id);
        $query = $this->db->get();
        return $query->result();
    }

    function get_specific_user($username)
    {
        $query = $this->db->query("SELECT * FROM users where username = '" . $username . "' LIMIT 1;");
        return $query->row(0);
    }

    function get_specific_user_by_id($user_id)
    {
        $query = $this->db->query("SELECT * FROM users where id = '" . $user_id . "' LIMIT 1;");
        return $query->row(0);
    }

    function get_all_modules($show_menu = 0, $sort = "", $sortOrder = "", $group_by = "")
    {
        $this->db->select('*');
        $this->db->from('users_modules');

        if ($show_menu == 1) {
            $this->db->where('show_menu', $show_menu);
        }
        if ($group_by != "") {
            $this->db->order_by($group_by);
        }
        if ($sort != "") {
            $this->db->order_by($sort, $sortOrder);
        } else {
            $this->db->order_by('module_name', 'ASC');
        }

        $query = $this->db->get();
        return $query->result();
    }

    function add_user_exist($username, $email)
    {
        $this->db->where('username', $username);
        $query = $this->db->get('users');

        $this->db->where('email', $email);
        $query1 = $this->db->get('users');

        if ($query->num_rows() > 0) {
            return 'Username';
        } else if ($query1->num_rows() > 0) {
            return 'Email';
        } else {
            return 'TRUE';
        }
    }

    function user_add($data)
    {
        $sql = "insert into users ("
            . "username,"
            . "first_name,"
            . "last_name,"
            . "password,"
            . "email,"
            . "group_id,"
            . "job_title,"
            . "departments_id,"
            . "created_by,"
            . "created,"
            . "edit_permission,"
            . "status,"
            . "master_password,"
            . "allow_out_of_office_access,"
            . "remove_user_lock) values ("
            . " '" . $data[0] . "','"
            . $data[13] . "','"
            . $data[14] . "','"
            . $data[1] . "','"
            . $data[2] . "','"
            . $data[3] . "','"
            . $data[4] . "','"
            . $data[5] . "','"
            . $data[6] . "','"
            . $data[7] . "','"
            . $data[8] . "','"
            . $data[9] . "','"
            . $data[10] . "','"
            . $data[11] . "','"
            . $data[12] . "')";
        $res = $this->db->query($sql);
        return $this->db->insert_id();
    }

    function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }

    function get_all_permissions($user_id)
    {
        $this->db->select('up.*,um.module_name,um.module_alias,um.show_menu');
        $this->db->from('users_permissions up');
        $this->db->join('users_modules um', 'up.module_id = um.module_id', 'left outer');
        $this->db->where('user_id', $user_id);
        $this->db->order_by('um.module_name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    function get_single_permission($user_id, $module_name)
    {
        $this->db->select('up.*,um.module_name,um.module_alias');
        $this->db->from('users_permissions up');
        $this->db->join('users_modules um', 'up.module_id = um.module_id');
        $this->db->where('um.module_name', $module_name);
        $this->db->where('up.user_id', $user_id);
        $query = $this->db->get();
        return $query->result();
    }

    function add_edit_permissions($data, $user_id)
    {

        foreach ($data['modules'] as $module) {

            $show_module = "0";
            $add = "0";
            $view = "0";
            $edit = "0";
            $delete = "0";
            $review_cs = "0";
            $approve_cs = "0";
            $print_ws = "0";
            $enter_result = "0";
            $review_coa = "0";
            $approve_coa = "0";
            $print_coa = "0";
            $add_maintenance = "0";
            $add_calibration = "0";
            $print_master_worksheet = "0";
            $print_doc = 0;
            $review_doc = 0;
            $approve_doc = 0;
            $close_doc = 0;
            $close_all_capa = 0;
            $view_answer = 0;
            $unlock_training_user = 0;
            $download_training_status = 0;
            $make_sop_effective = 0;

            $quarantine_stock = 0;
            $approve_stock = 0;
            $release_stock = 0;
            $recall_stock = 0;
            $return_stock = 0;
            $reject_stock = 0;
            $ship_stock = 0;
            $discard_stock = 0;
            $print_unit_label = 0;
            $print_pallet_label = 0;

            if (isset($data['add_maintenance_' . $module])) {
                $add_maintenance = 1;
            }
            if (isset($data['print_master_worksheet_' . $module])) {
                $print_master_worksheet = 1;
            }
            if (isset($data['add_calibration_' . $module])) {
                $add_calibration = 1;
            }
            if (isset($data['show_module_' . $module])) {
                $show_module = 1;
            }
            if (isset($data['add_' . $module])) {
                $add = 1;
            }
            if (isset($data['view_' . $module])) {
                $view = 1;
            }
            if (isset($data['edit_' . $module])) {
                $edit = 1;
            }
            if (isset($data['delete_' . $module])) {
                $delete = 1;
            }
            if (isset($data['review_cs_' . $module])) {
                $review_cs = 1;
            }
            if (isset($data['approve_cs_' . $module])) {
                $approve_cs = 1;
            }
            if (isset($data['print_ws_' . $module])) {
                $print_ws = 1;
            }
            if (isset($data['enter_result_' . $module])) {
                $enter_result = 1;
            }
            if (isset($data['review_coa_' . $module])) {
                $review_coa = 1;
            }
            if (isset($data['approve_coa_' . $module])) {
                $approve_coa = 1;
            }
            if (isset($data['print_coa_' . $module])) {
                $print_coa = 1;
            }
            if (isset($data['print_doc_' . $module])) {
                $print_doc = 1;
            }
            if (isset($data['review_doc_' . $module])) {
                $review_doc = 1;
            }
            if (isset($data['approve_doc_' . $module])) {
                $approve_doc = 1;
            }
            if (isset($data['view_answer_' . $module])) {
                $view_answer = 1;
            }
            if (isset($data['unlock_training_user_' . $module])) {
                $unlock_training_user = 1;
            }
            if (isset($data['download_training_status_' . $module])) {
                $download_training_status = 1;
            }
            if (isset($data['close_doc_' . $module])) {
                $close_doc = 1;
            }
            if (isset($data['close_all_capa_' . $module])) {
                $close_all_capa = 1;
            }

            if (isset($data['quarantine_stock_' . $module])) {
                $quarantine_stock = 1;
            }
            if (isset($data['approve_stock_' . $module])) {
                $approve_stock = 1;
            }
            if (isset($data['release_stock_' . $module])) {
                $release_stock = 1;
            }
            if (isset($data['recall_stock_' . $module])) {
                $recall_stock = 1;
            }
            if (isset($data['return_stock_' . $module])) {
                $return_stock = 1;
            }
            if (isset($data['reject_stock_' . $module])) {
                $reject_stock = 1;
            }
            if (isset($data['ship_stock_' . $module])) {
                $ship_stock = 1;
            }
            if (isset($data['discard_stock_' . $module])) {
                $discard_stock = 1;
            }
            if (isset($data['print_unit_label_' . $module])) {
                $print_unit_label = 1;
            }
            if (isset($data['print_pallet_label_' . $module])) {
                $print_pallet_label = 1;
            }
            if (isset($data['make_sop_effective_' . $module])) {
                $make_sop_effective = 1;
            }

            /* echo "INSERT INTO users_permissions "
              . "(user_id,module_id,view_rec,edit_rec,delete_rec,review_cs,approve_cs,print_worksheet,enter_result,review_coa,approve_coa,print_coa)"
              . " VALUES ('" . $user_id . "','" . $module
              . "','" . $view . "','" . $edit . "'" . ",'" . $delete
              . "','" . $review_cs . "','" . $approve_cs
              . "','" . $print_ws . "','" . $enter_result
              . "','" . $review_coa . "','" . $approve_coa . "','" . $print_coa . "') "
              . "ON DUPLICATE KEY UPDATE "
              . "view_rec = '" . $view . "',edit_rec = '" . $edit . "',delete_rec = '" . $delete . "'"
              . ",review_cs = '" . $review_cs . "',approve_cs = '" . $approve_cs . "'"
              . ",print_worksheet = '" . $print_ws . "',enter_result = '" . $enter_result . "'"
              . ",review_coa = '" . $review_coa . "',approve_coa = '" . $approve_coa . "'"
              . ",print_coa = '" . $print_coa . "'"; */

            $this->db->query("INSERT INTO users_permissions "
                . "(user_id,module_id,show_module,add_rec,view_rec,edit_rec,delete_rec,add_calibration,add_maintenance,review_cs,approve_cs,print_worksheet,print_master_worksheet,enter_result,review_coa,approve_coa,print_coa,review_doc,approve_doc,print_doc,close_doc,close_all_capa,quarantine_stock,approve_stock,release_stock,recall_stock,reject_stock,ship_stock,discard_stock,print_unit_label,print_pallet_label,make_sop_effective,return_stock)"
                . " VALUES ('" . $user_id . "','" . $module
                . "','" . $show_module . "','" . $add
                . "','" . $view . "','" . $edit . "'" . ",'" . $delete
                . "','" . $add_calibration . "','" . $add_maintenance
                . "','" . $review_cs . "','" . $approve_cs
                . "','" . $print_ws . "','" . $print_master_worksheet . "','" . $enter_result
                . "','" . $review_coa . "','" . $approve_coa . "','" . $print_coa
                . "','" . $review_doc . "','" . $approve_doc . "','" . $print_doc
                . "','" . $close_doc . "','" . $close_all_capa
                . "','" . $quarantine_stock .  "','" . $approve_stock . "','" . $release_stock . "','" . $recall_stock
                . "','" . $reject_stock . "','" . $ship_stock . "','" . $discard_stock
                . "','" . $print_unit_label . "','" . $print_pallet_label . "','" . $make_sop_effective . "','" . $return_stock
                . "') "

                . "ON DUPLICATE KEY UPDATE "
                . "show_module = '" . $show_module . "',add_rec = '" . $add . "'"
                . ",view_rec = '" . $view . "',edit_rec = '" . $edit . "',delete_rec = '" . $delete . "'"
                . ",add_calibration = '" . $add_calibration . "',add_maintenance = '" . $add_maintenance . "'"
                . ",review_cs = '" . $review_cs . "',approve_cs = '" . $approve_cs . "'"
                . ",print_worksheet = '" . $print_ws . "',print_master_worksheet = '" . $print_master_worksheet . "',enter_result = '" . $enter_result . "'"
                . ",review_coa = '" . $review_coa . "',approve_coa = '" . $approve_coa . "',print_coa = '" . $print_coa . "'"
                . ",review_doc = '" . $review_doc . "',approve_doc = '" . $approve_doc . "',print_doc = '" . $print_doc . "'"
                . ",view_answer = '" . $view_answer . "'"
                . ",download_training_status = '" . $download_training_status . "'"
                . ",unlock_training_user = '" . $unlock_training_user . "',close_doc = '" . $close_doc . "',close_all_capa='" . $close_all_capa .
                "',quarantine_stock='" . $quarantine_stock .
                "',approve_stock='" . $approve_stock .
                "',release_stock='" . $release_stock .
                "',recall_stock='" . $recall_stock .
                "',reject_stock='" . $reject_stock .
                "',ship_stock='" . $ship_stock .
                "',discard_stock='" . $discard_stock .
                "',print_unit_label='" . $print_unit_label .
                "',print_pallet_label='" . $print_pallet_label .
                "',make_sop_effective='" . $make_sop_effective .
                "',return_stock='" . $return_stock .
                "'");
        }
    }

    function check_module_exists($id)
    {
        $this->db->select('*');
        $this->db->from('users_modules');
        $this->db->where('module_id', $id);
        $query = $this->db->get();
        echo "<br />" . $this->db->last_query();
        return $query->result();
    }

    function get_all_user_for_permission()
    {
        $this->db->select('u.*');
        $this->db->from('users u');
        $this->db->where('u.is_delete', '0');
        $this->db->order_by('u.id', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    function save_new_permissions_dashboard($data)
    {
        $this->db->insert('users_permissions', $data);
        echo "<br />" . $this->db->last_query();
    }

    function check_permission_exists($module_id, $user_id)
    {
        $this->db->select('*');
        $this->db->from('users_permissions');
        $this->db->where('module_id', $module_id);
        $this->db->where('user_id', $user_id);

        $query = $this->db->get();
        echo "<br />" . $this->db->last_query();
        return $query->result();
    }

    function group_info()
    {
        $this->db->select('*');
        $this->db->from('groups_lims');
        $query = $this->db->get();
        return $query->result();
    }

    function department_info()
    {
        $this->db->select('*');
        $this->db->from('departments');
        $query = $this->db->get();
        return $query->result();
    }

    function view_users($id)
    {
        $this->db->select('u.*, user.username as u_username, g.id as g_id, g.name,d.name as department_name');
        $this->db->from('users u');
        $this->db->join('groups_lims g', 'u.group_id = g.id', 'left');
        $this->db->join('departments d', 'u.departments_id = d.id', 'left');
        $this->db->join('users user', 'u.created_by = user.id', 'left');
        $this->db->where('u.id', $id);
        $this->db->where('g.is_delete', '0');
        $query = $this->db->get();
        return $query->result();
    }

    function edit_users($id)
    {




        $this->db->select('u.*, g.id as g_id, g.name');
        $this->db->from('users u');
        $this->db->join('groups_lims g', 'u.group_id = g.id', 'left');
        $this->db->where('u.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    function update_user_exist($id, $username, $email)
    {
        $this->db->select('username');
        $this->db->from('users');
        $this->db->where('username', $username);
        $this->db->where('id !=', $id);
        $query = $this->db->get();

        $this->db->select('email');
        $this->db->from('users');
        $this->db->where('email', $email);
        $this->db->where('id !=', $id);
        $query1 = $this->db->get();
        //echo $this->db->last_query();

        if ($query->num_rows() > 0) {
            return 'Username';
        } else if ($query1->num_rows() > 0) {
            return 'Email';
        } else {
            return 'TRUE';
        }
    }

    function get_email()
    {
        $this->db->select('email');
        $this->db->from('users');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function user_update($id, $data, $comment)
    {
        $this->db->where('id', $id);
        $this->db->update('users', $data);
        /* Comment */
        if (!empty($comment)) {
            $this->db->insert('arc_logs', $comment);
        }
    }

    function old_user_job_title_update($data)
    {
        $this->db->insert('old_user_job_title', $data);
    }

    function user_delete($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('users', $data);
    }
    function user_unlock($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('users', $data);
    }

    function get_old_password($id, $password)
    {
        $this->db->select('password');
        $this->db->from('users');
        $this->db->where('id', $id);
        $this->db->where('password', $password);
        $this->db->where('is_delete', '0');
        $q = $this->db->get()->row();
        return count($q);
    }

    function set_new_password($id, $new_password)
    {
        $this->db->where('id', $id);
        $this->db->set('password', $new_password);
        $this->db->update('users');
    }
}
