<?php

class Report_model extends CI_Model {    

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up','um.module_id = up.module_id','inner');
        $this->db->where('um.module_name','report');
        $this->db->where('up.user_id',$user_id);
        return $this->db->get()->row();
    }
    
    
}
?>