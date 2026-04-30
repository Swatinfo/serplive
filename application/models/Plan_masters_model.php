<?php

class Plan_masters_model extends CI_Model {

    function get_permissions($user_id) {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'plan_masters');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_all_plan() {
        $this->db->select('p.*, user.username');
        $this->db->from('plan_masters p');
        $this->db->join('users user', 'p.created_by = user.id', 'left');
        $this->db->where('p.is_delete', '0');
        $this->db->order_by('p.updated', 'DESC');
        return $this->db->get()->result();
    }

    function add_plan_exist($name) {
        $this->db->where('name', $name);
        $this->db->where('is_delete', '0');
        $query = $this->db->get('plan_masters');
        if ($query->num_rows() > 0)
            return 'FALSE';
        else
            return 'TRUE';
    }

    function plan_add($data) {
        $sql = "insert into plan_masters (name,days,created_by,created) values ('" . $data[0] . "','" . $data[1] . "','" . $data[2] . "','" . $data[3] . "')";
        $res = $this->db->query($sql);
        return $this->db->insert_id();
    }

    function enter_comment($comment) {
        $this->db->insert('arc_logs', $comment);
    }

    function view_plan($id) {
        $this->db->select('p.*, user.username');
        $this->db->from('plan_masters p');
        $this->db->join('users user', 'p.created_by = user.id', 'left');
        $this->db->where('p.id', $id);
        return $this->db->get()->result();
    }

    function edit_plan($id) {
        $this->db->select('*');
        $this->db->from('plan_masters');
        $this->db->where('id', $id);
        $query = $this->db->get();
        return $query->result();
    }

    function update_plan_exist($id, $name) {
        $this->db->where('name', $name);
        $this->db->where('is_delete', '0');
        $this->db->where('id !=', $id);
        $query = $this->db->get('plan_masters');
        if ($query->num_rows() > 0)
            return 'FALSE';
        else
            return 'TRUE';
    }

    function plan_update($id, $data, $comment) {
        $this->db->where('id', $id);
        $this->db->update('plan_masters', $data);
        /* Comment */
        $this->db->insert('arc_logs', $comment);
    }

    function plan_delete($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('plan_masters', $data);
    }

}

?>