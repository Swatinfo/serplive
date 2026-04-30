<?php

class Unit_masters_model extends CI_Model
{
    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up','um.module_id = up.module_id','inner');
        $this->db->where('um.module_name','unit_masters');
        $this->db->where('up.user_id',$user_id);
        return $this->db->get()->row();
    }
    
    function get_all_units() {
        $this->db->select('u.*, user.username');
        $this->db->from('unit_masters u');
        $this->db->join('users user', 'u.created_by = user.id', 'left');
        $this->db->where('u.is_delete','0');
        $this->db->order_by('u.updated', 'DESC');
        return $this->db->get()->result();
    }
    
    function add_unit_exist($sname)
    {
        $this->db->where('short_name',$sname);
        $this->db->where('is_delete','0');
        $query = $this->db->get('unit_masters');
        if($query->num_rows() > 0)
            return 'FALSE';
        else
            return 'TRUE';
    }

    function unit_add($data)
    {
        $this->db->insert('unit_masters',$data);
        return $this->db->insert_id();
    }
    
    function enter_comment($comment) {
        $this->db->insert('arc_logs', $comment);
    }

    function view_unit($id)
    {
        $this->db->select('u.*, user.username');
        $this->db->from('unit_masters u');
        $this->db->join('users user', 'u.created_by = user.id', 'left');
        $this->db->where('u.id',$id);
        return $this->db->get()->result();
    }
    
    function update_unit_exist($id,$sname)
    {
        $this->db->where('short_name',$sname);
        $this->db->where('is_delete','0');
        $this->db->where('id !=',$id);
        $query = $this->db->get('unit_masters');
        if($query->num_rows() > 0)
            return 'FALSE';
        else
            return 'TRUE';
    }
    
    function unit_update($id,$data,$comment)
    {
        $this->db->where('id',$id);
        $this->db->update('unit_masters',$data);
        /* Comment */
        $this->db->insert('arc_logs',$comment);
    }

    function unit_delete($id,$data)
    {
        $this->db->where('id',$id);
        $this->db->update('unit_masters',$data);
        
//        $this->db->where('unit_master_id',$id);
//        $this->db->update('products',$data);
//        
//        $this->db->where('unit_master_id',$id);
//        $this->db->update('arc_inventories',$data);
    }
}
?>