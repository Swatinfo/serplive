<?php

class Status_masters_model extends CI_Model {

    function get_permissions($user_id) {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'status_masters');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_all_status() {
        $this->db->select('s.*, user.username');
        $this->db->from('status_masters s');
        $this->db->join('users user', 's.created_by = user.id', 'left');
        $this->db->where('s.is_delete', '0');
        $this->db->order_by('s.updated_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    function add_status_exist($name) {
        $this->db->where('name', $name);
        $this->db->where('is_delete', '0');
        $query = $this->db->get('status_masters');
        if ($query->num_rows() > 0)
            return 'FALSE';
        else
            return 'TRUE';
    }

    function status_add($data) {
        $this->db->insert('status_masters', $data);
        return $this->db->insert_id();
    }

    function enter_comment($comment) {
        $this->db->insert('arc_logs', $comment);
    }

    function view_edit_status($id) {
        $this->db->select('s.*, user.username');
        $this->db->from('status_masters s');
        $this->db->join('users user', 's.created_by = user.id', 'left');
        $this->db->where('s.id', $id);
        return $this->db->get()->result();
    }

    function update_status_exist($id, $name) {
        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', $name);
        $this->db->where('is_delete', '0');
        $this->db->where('id !=', $id);
        $query = $this->db->get();
        if ($query->num_rows() > 0)
            return 'FALSE';
        else
            return 'TRUE';
    }

    function status_update($id, $data, $comment) {
        $this->db->where('id', $id);
        $this->db->update('status_masters', $data);
        /* Comment */
        $this->db->insert('arc_logs', $comment);
    }

    function status_delete($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('status_masters', $data);
    }

}

?>