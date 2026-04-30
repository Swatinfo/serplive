<?php

class Company_masters_model extends CI_Model {

    function get_permissions($user_id) {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'users');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_all_companies() {
        $this->db->select('cm.*, user.username');
        $this->db->from('company_masters cm');
        $this->db->join('users user', 'cm.created_by = user.id', 'left');
        $this->db->where('cm.is_delete', '0');
        $this->db->order_by('cm.updated', 'DESC');
        return $this->db->get()->result();
    }

    function add_company_exist($company_name) {
        $this->db->where('name', $company_name);
        $query = $this->db->get('company_masters');

        if ($query->num_rows() > 0) {
            return 'FALSE';
        } else {
            return 'TRUE';
        }
    }

    function company_add($data) {
        $this->db->insert('company_masters', $data);
        return $this->db->insert_id();
    }

    function enter_comment($comment) {
        $this->db->insert('arc_logs', $comment);
    }

    function view_companies($id) {
        $this->db->select('cm.*, user.username');
        $this->db->from('company_masters cm');
        $this->db->join('users user', 'cm.created_by = user.id', 'left');
        $this->db->where('cm.id', $id);
        return $this->db->get()->result();
    }

    function get_version() {
        $this->db->select('version');
        $this->db->from('company_masters');
        return $this->db->get()->row();
    }

    function company_delete($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('company_masters', $data);
    }

    function update_company_exist($id, $company_name) {
        $this->db->select('name');
        $this->db->from('company_masters');
        $this->db->where('name', $company_name);
        $this->db->where('id !=', $id);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return 'FALSE';
        } else {
            return 'TRUE';
        }
    }

    function company_update($id, $data, $comment) {
        $this->db->where('id', $id);
        $this->db->update('company_masters', $data);
        /* Comment */
        $this->db->insert('arc_logs', $comment);
    }

}

?>