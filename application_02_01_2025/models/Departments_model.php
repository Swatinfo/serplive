<?php

class Departments_model extends CI_Model
{
    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up','um.module_id = up.module_id','inner');
        $this->db->where('um.module_name','departments');
        $this->db->where('up.user_id',$user_id);
        return $this->db->get()->row();
    }
    
    function add_departments_exist($grp_name)
    {
        $this->db->where('name',$grp_name);
        $this->db->where('is_delete','0');
        $query = $this->db->get('departments');
        if ($query->num_rows() > 0){
            return 'FALSE' ;
        }
        else{
            return 'TRUE' ;
        }
    }
    
    function departments_add($grp_name,$created_by,$date)
    {
        $sql = "insert into departments (name,created_by,created) values ('" . $grp_name . "','" . $created_by . "','" . $date . "')";
        $this->db->query($sql);
        return $this->db->insert_id();
    }

    function enter_comment($comment) {
        $this->db->insert('arc_logs', $comment);
    }
    
    function departments_edit($id)
    {
        $this->db->select('*, u.username');
        $this->db->from('departments');
        $this->db->join('users u', 'departments.created_by = u.id' );
        $this->db->where('departments.id',$id);
        return $query = $this->db->get()->result();
    }
    
    function update_departments_exist($id,$grp_name)
    {
        $this->db->where('name',$grp_name);
        $this->db->where('is_delete','0');
        $this->db->where('id !=',$id);
        $query = $this->db->get('departments');
        if ($query->num_rows() > 0){
            return 'FALSE' ;
        }
        else{
            return 'TRUE' ;
        }
    }
    
    function departments_update($id,$data,$comment)
    {
        $this->db->where('id',$id);
        $this->db->update('departments',$data);
        /* Comment */
        $this->db->insert('arc_logs',$comment);
    }
    
    function departments_delete($id,$data)
    {
        $q = $this->db->where('id',$id);
        $q = $this->db->update('departments',$data);
//        $q = $this->db->where('departments_id',$id);
//        $q = $this->db->update('users',$data);
        return $q;
    }
    
    function departments_info() {

        $this->db->select('g.*, u.username');
        $this->db->from('departments g');
        $this->db->join('users u', 'g.created_by = u.id' );
        $this->db->where('g.is_delete','0');
        $this->db->order_by('g.updated', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    function grp_record($id)
    {
        $this->db->select('g.*, user.username as u_username, u.id as u_id,u.username,u.departments_id,u.created_by as u_created_by, u.created as u_created');
        $this->db->from('departments g');
        $this->db->join('users u', 'g.id = u.departments_id' );
        $this->db->join('users user', 'u.created_by = user.id' );
        $this->db->where('g.id',$id);
        $this->db->where('g.is_delete','0');
        $this->db->where('u.is_delete','0');
        $query = $this->db->get();
        return $res = $query->result();
    }
}
?>