<?php

class Client_products_model extends CI_Model {

    function get_permissions($user_id) {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'client_products');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_all_products() {
        $this->db->select('cp.*, c.id as c_id, c.name as client_name, c.client_code, user.username,m.name as m_type, u.id as u_id, u.short_name');
        $this->db->from('client_products cp');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('users user', 'cp.created_by = user.id', 'left');
        $this->db->join('material_types m', 'cp.material_type_id = m.id', 'left');
//        $this->db->where('cp.id','1');
        $this->db->where('cp.is_delete', '0');
        $this->db->where('c.is_delete', '0');
        $this->db->where('u.is_delete', '0');
        $this->db->order_by("cp.updated", "DESC");
        return $this->db->get()->result();
    }

    function get_units() {
        $this->db->select('*');
        $this->db->from('unit_masters');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function get_clients() {
        $this->db->select('*');
        $this->db->from('clients');
        $this->db->where('is_delete', '0');
        $this->db->where('status', '1');
        return $this->db->get()->result();
    }
    function get_all_clients() {
        $this->db->select('*');
        $this->db->from('clients');
        $this->db->where('is_delete', '0');
//        $this->db->where('status', '1');
        return $this->db->get()->result();
    }

    function get_materials() {
        $this->db->select('*');
        $this->db->from('material_types');
        $this->db->where('is_delete', '0');
//        $this->db->where('product_used_for', 'Client Product');
        // $this->db->where("(product_used_for = 'Client Product' OR product_used_for = 'Both')");
        return $this->db->get()->result();
    }

    function get_status() {
        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function client_products_add($data) {
        $this->db->insert('client_products', $data);
        return $this->db->insert_id();
    }

    function enter_comment($comment) {
        $this->db->insert('arc_logs', $comment);
    }

    function view_client_products($id) {
        $this->db->select('cp.*, user.username, c.id as c_id, c.name as client_name, c.client_code, m.id as m_id, m.name as material_name, u.id as u_id, u.short_name');
        $this->db->from('client_products cp');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('material_types m', 'cp.material_type_id = m.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('users user', 'cp.created_by = user.id', 'left');
        $this->db->where('cp.id', $id);
        return $this->db->get()->result();
    }

    function client_products_update($id, $data, $comment) {
        $this->db->where('id', $id);
        $this->db->update('client_products', $data);

        $this->db->insert('arc_logs', $comment);
    }

    function client_products_delete($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('client_products', $data);
    }

}

?>