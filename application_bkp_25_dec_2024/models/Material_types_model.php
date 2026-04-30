<?php

class Material_types_model extends CI_Model
{
    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up','um.module_id = up.module_id','inner');
        $this->db->where('um.module_name','material_types');
        $this->db->where('up.user_id',$user_id);
        return $this->db->get()->row();
    }
    
    function get_all_materials()
    {
        $this->db->select('m.*, user.username');
        $this->db->from('material_types m');
        $this->db->join('users user', 'm.created_by = user.id', 'left');
        $this->db->where('m.is_delete','0');
        $this->db->order_by('m.updated','DESC');
        return $this->db->get()->result();
    }
    
    function add_material_exist($name,$prefix)
    {
        $this->db->where('name',$name);
        $this->db->where('is_delete','0');
        $query = $this->db->get('material_types');
        
        $this->db->where('prefix',$prefix);
        $this->db->where('is_delete','0');
        $query1 = $this->db->get('material_types');
        
        if($query->num_rows() > 0)
        {
            return 'Name';
        }
        if($query1->num_rows() > 0)
        {
            return 'Prefix';
        }
        else
        {
            return 'TRUE';
        }
    }

    function material_add($data,$data1)
    {
        $this->db->insert('material_type_records',$data1);
        $this->db->insert('material_types',$data);
        return $this->db->insert_id();
    }
    
    function enter_comment($comment) {
        $this->db->insert('arc_logs', $comment);
    }

    function view_materials($id)
    {
        $this->db->select('m.*, user.username');
        $this->db->from('material_types m');
        $this->db->join('users user', 'm.created_by = user.id', 'left');
        $this->db->where('m.id',$id);
        $this->db->where('m.is_delete','0');
        return $this->db->get()->result();
    }
    
    function update_material_exist($id,$name,$prefix)
    {
        $this->db->where('name',$name);
        $this->db->where('id !=',$id);
        $this->db->where('is_delete','0');
        $query = $this->db->get('material_types');
        
        $this->db->where('prefix',$prefix);
        $this->db->where('id !=',$id);
        $this->db->where('is_delete','0');
        $query1 = $this->db->get('material_types');
        
        if($query->num_rows() > 0)
        {
            return 'Name';
        }
        if($query1->num_rows() > 0)
        {
            return 'Prefix';
        }
        else
        {
            return 'TRUE';
        }
    }
    
    function material_update($id,$h_prefix,$data,$data1,$comment)
    {
        $this->db->where('id',$id);
        $this->db->update('material_types',$data);
        $this->db->where('material_type_id',$h_prefix);
        $this->db->update('material_type_records',$data1);
        /* Comment */
        $this->db->insert('arc_logs',$comment);
    }

    function material_types_delete($id,$prefix,$data)
    {
        $this->db->where('id',$id);
        $this->db->update('material_types',$data);
        
        $this->db->where('material_type_id',$prefix);
        $this->db->update('material_type_records',$data);

        $this->db->where('material_type_id',$id);
        $this->db->update('client_products',$data);
    }
}
?>