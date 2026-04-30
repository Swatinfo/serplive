<?php

class Test_review_model extends CI_Model
{
//    function check_client_product($product_id,$client_id)
//    {
//        $this->db->select('*');
//        $this->db->from('client_specification_master');
//        $this->db->where('product_id', $product_id);
//        $this->db->where('client_id', $client_id);
//        return $this->db->get()->num_rows();
//    }
//    
//    function edit_check_client_product($product_id,$client_id,$specification_id)
//    {
//        $this->db->select('*');
//        $this->db->from('client_specification_master');
//        $this->db->where('product_id', $product_id);
//        $this->db->where('client_id', $client_id);
//        $this->db->where('specification_id !=', $specification_id);
//        return $this->db->get()->num_rows();
//    }
//    
//    function send_review($id,$data)
//    {
//        $this->db->where('specification_id',$id);
//        $this->db->update('client_specification_master',$data);
//    }
    
    function get_all_client_specification()
    {
        $this->db->select('cs.*, c.id as c_id, c.name as client_name, p.id as p_id, p.name as p_name');
        $this->db->from('client_specification_master cs');
        $this->db->join('products p', 'cs.product_id = p.id', 'left');
        $this->db->join('clients c', 'cs.client_id = c.id', 'left');
        $this->db->where('cs.is_review','1');
        $this->db->order_by('cs.specification_id');
        return $this->db->get()->result();
    }
    
//    function get_client_product()
//    {
//        $this->db->select('*');
//        $this->db->from('client_products');
//        $this->db->where('is_delete','0');
//        return $this->db->get()->result();
//    }
//   
//    function add_client_specification_master($data)
//    {
//        $this->db->insert('client_specification_master',$data);
//        return $this->db->insert_id();
//    }
//    function add_check_existing_test($specification_id,$specification_name)
//    {
//        $this->db->where('specification_name',$specification_name);
//        $this->db->where('specification_id',$specification_id);
//        $this->db->where('is_delete','0');
//        $q = $this->db->get('method_specification_master');
//        if($q->num_rows() > 0){
//            return 'FALSE';
//        }
//        else{
//            return 'TRUE';
//        }
//    }
//    function add_method_specification_master($data,$specification_id,$client_speci)
//    {
//        $this->db->insert('method_specification_master',$data);
//        $last_insert_id = $this->db->insert_id();
//        
//        $this->db->where('specification_id',$specification_id);
//        $this->db->update('client_specification_master',$client_speci);
//        
//        return $last_insert_id;
//    }
//    function add_method_specification_child_master($data)
//    {
//        $this->db->insert('method_specification_child_master',$data);
//        return $this->db->insert_id();
//    }
//
//    function get_client_speci($id)
//    {
//        $this->db->select('cs.*, p.id as p_id, p.name as p_name, c.id as c_id, c.name as c_name');
//        $this->db->from('client_specification_master cs');
//        $this->db->join('products p', 'cs.product_id = p.id', 'left');
//        $this->db->join('clients c', 'cs.client_id = c.id', 'left');
//        $this->db->where('cs.specification_id', $id);
//        return $this->db->get()->result();
//    }
//    function get_client_specification($id)
//    {
//        $this->db->select('cs.*, ms.*, ms.specification_id as ms_specification_id');
//        $this->db->from('client_specification_master cs');
//        $this->db->join('method_specification_master ms', 'cs.specification_id = ms.specification_id');
//        $this->db->where('cs.specification_id', $id);
//        $this->db->where('ms.is_delete','0');
//        return $this->db->get()->result();
//    }
//    function get_method_speci($specification_master_id)
//    {
//        $this->db->select('*');
//        $this->db->from('method_specification_child_master');
//        $this->db->where('specification_master_id', $specification_master_id);
//        $this->db->where('is_delete','0');
//        return $this->db->get()->result();
//    }
//    
//    function update_check_existing_test($specification_id,$specification_name)
//    {
//        $this->db->where('specification_name',$specification_name);
//        $this->db->where('specification_id',$specification_id);
//        $this->db->where('is_delete','0');
//        $q = $this->db->get('method_specification_master');
//        if($q->num_rows() > 0){
//            return 'FALSE';
//        }
//        else{
//            return 'TRUE';
//        }
//    }
//    
//    function update_client_specification_master($id,$data)
//    {
//        $this->db->where('specification_id',$id);
//        $this->db->update('client_specification_master',$data);
//    }
//
//    function update_method_specification_master($data,$specification_id)
//    {
//        $this->db->insert('method_specification_master',$data);
//        return $last_insert_id = $this->db->insert_id();
//    }
//    
//
//    function delete_method_specification_master($id,$data)
//    {
//        $this->db->set('a.is_delete','1');
//        $this->db->set('b.is_delete','1');
//        $this->db->where('a.specification_master_id', $id);
//        $this->db->where('b.specification_master_id', $id);
//        $this->db->update('method_specification_master a join method_specification_child_master b on a.specification_master_id = b.specification_master_id');
//        if( $this->db->affected_rows() === 0 )
//        {
//            $this->db->where('specification_master_id',$id);
//            $this->db->update('method_specification_master',$data);
//        }
//        $this->db->select('specification_master_id,specification_name');
//        $this->db->from('method_specification_master');
//        $this->db->where('specification_master_id',$id);
//        return $this->db->get()->result();
//    }
//    function delete_method_specification_child_master($id,$data)
//    {
//        $this->db->where('child_specification_master_id',$id);
//        $this->db->update('method_specification_child_master',$data);
//    }
}
?>