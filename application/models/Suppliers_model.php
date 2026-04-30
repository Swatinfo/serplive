<?php

class Suppliers_model extends CI_Model
{

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'suppliers');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_all_user()
    {
        $this->db->select('s.*, user.username');
        $this->db->from('suppliers s');
        $this->db->join('users user', 's.created_by = user.id', 'left');
        $this->db->where('s.is_delete', '0');
        $this->db->order_by('s.updated', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    function add_suppliers_exist($name, $supplier_code)
    {
        $this->db->where('supplier_code', $supplier_code);
        $this->db->where('is_delete', '0');
        $query = $this->db->get('suppliers');

        $this->db->where('name', $name);
        $this->db->where('is_delete', '0');
        $query1 = $this->db->get('suppliers');

        if ($query->num_rows() > 0) {
            return 'Code';
        } else if ($query1->num_rows() > 0) {
            return 'Name';
        } else {
            return 'TRUE';
        }
    }

    function suppliers_add($data)
    {
        $this->db->insert('suppliers', $data);
        return $this->db->insert_id();
    }

    function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }

    function view_suppliers($id)
    {
        $this->db->select('s.*, user.username');
        $this->db->from('suppliers s');
        $this->db->join('users user', 's.created_by = user.id', 'left');
        $this->db->where('s.id', $id);
        // return $this->db->get()->result();
        $res = $this->db->get();
        return $res->row();
    }

    function get_audit_data($id)
    {

        $this->db->select('ca.*, u.username');
        $this->db->from('supplier_audit ca');
        $this->db->join('users u', 'ca.created_by = u.id', 'left');
        $this->db->where('ca.supplier_id', $id);
        $this->db->where('ca.is_delete', '0');
        $this->db->order_by('ca.id', 'DESC');
        return $this->db->get()->result();
    }

    function get_audit_docs($id)
    {
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', 21);
        $this->db->where('sub_type', 'supplier_files');
        $this->db->where('is_delete', '0');
        $this->db->order_by('id', 'ASC');
        $res = $this->db->get()->result();
        return $res;
    }

    function update_suppliers_exist($id, $supplier_code, $name)
    {
        $this->db->where('supplier_code', $supplier_code);
        $this->db->where('is_delete', '0');
        $this->db->where('id !=', $id);
        $query = $this->db->get('suppliers');

        $this->db->where('name', $name);
        $this->db->where('is_delete', '0');
        $this->db->where('id !=', $id);
        $query1 = $this->db->get('suppliers');

        if ($query->num_rows() > 0) {
            return 'Code';
        } else if ($query1->num_rows() > 0) {
            return 'Name';
        } else {
            return 'TRUE';
        }
    }

    function suppliers_update($id, $data, $comment)
    {
        $this->db->where('id', $id);
        $this->db->update('suppliers', $data);
        /* Comment */
        $this->db->insert('arc_logs', $comment);
    }

    function supplier_delete($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('suppliers', $data);
    }

    function add_supplier_audit_record($data, $comment)
    {
        $this->db->insert('supplier_audit', $data);
        $insert_id =  $this->db->insert_id();
        /* Comment */
        $this->db->insert('arc_logs', $comment);
        return $insert_id;
    }
}
