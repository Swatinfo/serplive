<?php

class Partners_model extends CI_Model
{

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'partners');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_all_partners()
    {
        $this->db->select('ap.*, user.username');
        $this->db->from('arc_partners ap');
        $this->db->join('users user', 'ap.created_by = user.id', 'left');
        $this->db->where('ap.is_delete', '0');
        $this->db->order_by('ap.updated', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    function add_partners_exist($name, $partner_code)
    {
        $this->db->where('partner_code', $partner_code);
        $this->db->where('is_delete', '0');
        $query = $this->db->get('arc_partners');

        $this->db->where('name', $name);
        $this->db->where('is_delete', '0');
        $query1 = $this->db->get('arc_partners');

        if ($query->num_rows() > 0) {
            return 'Code';
        }
        if ($query1->num_rows() > 0) {
            return 'Name';
        } else {
            return 'TRUE';
        }
    }

    function arcpartners_add($data)
    {
        $this->db->insert('arc_partners', $data);
        return $this->db->insert_id();
    }

    function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }

    function view_partners($id)
    {
        $this->db->select('ap.*, user.username');
        $this->db->from('arc_partners ap');
        $this->db->join('users user', 'ap.created_by = user.id', 'left');
        $this->db->where('ap.id', $id);
        $res = $this->db->get();
        return $res->row();
    }
    function get_audit_data($id)
    {
        // $this->db->select('*');
        // $this->db->from('arc_partner_audit');
        // $this->db->where('partner_id ', $id);
        // $this->db->where('is_delete', '0');
        // return $this->db->get()->result();    


        $this->db->select('apu.*, u.username');
        $this->db->from('arc_partner_audit apu');
        $this->db->join('users u', 'apu.created_by = u.id', 'left');
        $this->db->where('apu.partner_id', $id);
        $this->db->where('apu.is_delete', '0');
        $this->db->order_by('apu.id', 'DESC');
        return $this->db->get()->result();
    }

    function get_audit_docs($id)
    {
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', 19);
        $this->db->where('sub_type', 'audit_files');
        $this->db->where('is_delete', '0');
        $this->db->order_by('id', 'ASC');
        $res = $this->db->get()->result();
        return $res;
    }

    function update_partners_exist($id, $name, $partner_code)
    {
        $this->db->where('partner_code', $partner_code);
        $this->db->where('is_delete', '0');
        $this->db->where('id !=', $id);
        $query = $this->db->get('arc_partners');

        $this->db->where('name', $name);
        $this->db->where('is_delete', '0');
        $this->db->where('id !=', $id);
        $query1 = $this->db->get('arc_partners');

        if ($query->num_rows() > 0) {
            return 'Code';
        } else if ($query1->num_rows() > 0) {
            return 'Name';
        } else {
            return 'TRUE';
        }
    }

    function partners_update($id, $data, $comment)
    {
        $this->db->where('id', $id);
        $this->db->update('arc_partners', $data);
        /* Comment */
        $this->db->insert('arc_logs', $comment);
    }

    function partner_delete($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('arc_partners', $data);
    }

    function add_partner_audit_record($data, $comment)
    {
        $this->db->insert('arc_partner_audit', $data);
        $insert_id =  $this->db->insert_id();
        /* Comment */
        $this->db->insert('arc_logs', $comment);
        return $insert_id;
    }
}
