<?php

class Clients_model extends CI_Model
{

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'clients');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_all_clients()
    {
        $this->db->select('c.* , user.username');
        $this->db->from('clients c');
        $this->db->join('users user', 'c.created_by = user.id', 'left');
        $this->db->where('c.is_delete', '0');
        $this->db->order_by('c.updated', 'DESC');
        return $this->db->get()->result();
    }

    function add_time_clients_product($client_id)
    {
        $this->db->select('*');
        $this->db->from('client_products');
        $this->db->where('client_id', $client_id);
        //        $this->db->where('status_master_id', '1');
        $this->db->where('is_delete', '0');
        $this->db->order_by('product_code', 'ASC');
        $res = $this->db->get()->result();
        //        echo $this->db->last_query();

        return $res;
    }
    function add_time_clients_product_report($client_id, $product_id = 0)
    {
        $this->db->select('client_products.*,unit_masters.short_name');
        $this->db->from('client_products');
        $this->db->join('unit_masters', 'unit_masters.id = client_products.unit', 'left');
        $this->db->where('client_id', $client_id);
        if ($product_id > 0) {
            $this->db->where('client_products.id', $product_id);
        }

        //        $this->db->where('status_master_id', '1');
        $this->db->where('client_products.is_delete', '0');
        $this->db->where('unit_masters.is_delete', '0');
        $this->db->order_by('product_code', 'ASC');
        $res = $this->db->get()->result();
        //        echo $this->db->last_query();

        return $res;
    }

    function add_clients_exist($name, $client_code)
    {
        $this->db->where('client_code', $client_code);
        $this->db->where('is_delete', '0');
        $query = $this->db->get('clients');

        $this->db->where('name', $name);
        $this->db->where('is_delete', '0');
        $query1 = $this->db->get('clients');

        if ($query->num_rows() > 0) {
            return 'Code';
        } else if ($query1->num_rows() > 0) {
            return 'Name';
        } else {
            return 'TRUE';
        }
    }

    function clients_add($data)
    {
        $this->db->insert('clients', $data);
        return $this->db->insert_id();
    }

    function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }

    function view_clients($id)
    {
        $this->db->select('c.* , user.username');
        $this->db->from('clients c');
        $this->db->join('users user', 'c.created_by = user.id', 'left');
        $this->db->where('c.id', $id);
        $res = $this->db->get();
        return $res->row();
    }
    function get_audit_data($id)
    {

        $this->db->select('ca.*, u.username');
        $this->db->from('client_audit ca');
        $this->db->join('users u', 'ca.created_by = u.id', 'left');
        $this->db->where('ca.client_id', $id);
        $this->db->where('ca.is_delete', '0');
        $this->db->order_by('ca.id', 'DESC');
        return $this->db->get()->result();
    }

    function get_audit_docs($id)
    {
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', 20);
        $this->db->where('sub_type', 'client_files');
        $this->db->where('is_delete', '0');
        $this->db->order_by('id', 'ASC');
        $res = $this->db->get()->result();
        return $res;
    }

    function update_clients_exist($id, $name, $client_code)
    {
        $this->db->where('client_code', $client_code);
        $this->db->where('is_delete', '0');
        $this->db->where('id !=', $id);
        $query = $this->db->get('clients');

        $this->db->where('name', $name);
        $this->db->where('is_delete', '0');
        $this->db->where('id !=', $id);
        $query1 = $this->db->get('clients');

        if ($query->num_rows() > 0) {
            return 'Code';
        } else if ($query1->num_rows() > 0) {
            return 'Name';
        } else {
            return 'TRUE';
        }
    }

    function clients_update($id, $data, $comment)
    {
        $this->db->where('id', $id);
        $this->db->update('clients', $data);
        /* Comment */
        $this->db->insert('arc_logs', $comment);
    }

    function client_delete($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('clients', $data);

        $this->db->where('client_id', $id);
        $this->db->update('client_products', $data);

        $this->db->where('client_id', $id);
        $this->db->update('arc_inventories', $data);

        $this->db->where('client_id', $id);
        $this->db->update('client_specification_master', $data);
    }

    function add_client_audit_record($data, $comment)
    {
        $this->db->insert('client_audit', $data);
        $insert_id =  $this->db->insert_id();
        /* Comment */
        $this->db->insert('arc_logs', $comment);
        return $insert_id;
    }
}
