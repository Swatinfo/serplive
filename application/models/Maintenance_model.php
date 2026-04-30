<?php

class Maintenance_model extends CI_Model {

    function get_permissions($user_id) {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'maintenance');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_all_records() {
        $this->db->select('am.*, u.username');
        $this->db->from('arc_maintenance am');
        $this->db->join('users u', 'am.created_by = u.id', 'left');
        $this->db->where('am.is_delete', '0');
        $this->db->order_by('am.updated', 'DESC');
        $res =  $this->db->get()->result();
//        echo $this->db->last_query();
        return $res;
    }

    function get_frequency($id) {
        $this->db->select('id,calibration_frequency,maintenance_frequency,arc_ref');
        $this->db->from('arc_maintenance');
        $this->db->where('id', $id);
        return $this->db->get()->row();
    }

    function view_arc_maintenance($id) {
        $this->db->select('am.*, u.username');
        $this->db->from('arc_maintenance am');
        $this->db->join('users u', 'am.created_by = u.id', 'left');
        $this->db->where('am.is_delete', '0');
        $this->db->where('am.id', $id);
        return $this->db->get()->row();
    }

    function count_records() {
        $this->db->select('count(id) as last_arc_ref');
        $this->db->from('arc_maintenance');
        return $this->db->get()->result();
    }

    function add_arc_maintenance_exist($name) {
        $this->db->where('name', $name);
        $this->db->where('is_delete', '0');
        $query = $this->db->get('arc_maintenance');
        if ($query->num_rows() > 0)
            return 'FALSE';
        else
            return 'TRUE';
    }

    function edit_arc_maintenance_exist($id, $name) {
        $this->db->where('name', $name);
        $this->db->where('id !=', $id);
        $this->db->where('is_delete', '0');
        $query = $this->db->get('arc_maintenance');
        if ($query->num_rows() > 0)
            return 'FALSE';
        else
            return 'TRUE';
    }

    function get_calibration_due_date($id) {
        $this->db->select('*');
        $this->db->from('calibration_transaction');
        $this->db->where('arc_maintenance_id', $id);
        $this->db->where('is_delete', '0');
        $this->db->order_by('id', 'DESC');
        $this->db->limit('1');
        return $this->db->get()->row();
    }

    function get_maintenance_due_date($id) {
        $this->db->select('*');
        $this->db->from('maintenance_transaction');
        $this->db->where('arc_maintenance_id', $id);
        $this->db->where('is_delete', '0');
        $this->db->order_by('id', 'DESC');
        $this->db->limit('1');
        return $this->db->get()->row();
    }

    function get_calibration_date_data($date) {
        $this->db->select('ct.id,ct.calibration_due_date,am.name,am.model,am.serial_no,am.arc_ref,am.manufacturer');
        $this->db->from('calibration_transaction ct');
        $this->db->join('arc_maintenance am', 'am.id = ct.arc_maintenance_id');
        $this->db->where('ct.calibration_due_date', $date);
        $this->db->where('ct.is_delete', '0');
        $this->db->order_by('ct.id', 'DESC');
//        echo $this->db->last_query();
        return $this->db->get()->result();
    }

    function get_maintenance_date_data($date) {
        $this->db->select('mt.id,mt.maintenance_due_date,am.name,am.model,am.serial_no,am.arc_ref,am.manufacturer');
        $this->db->from('maintenance_transaction mt');
        $this->db->join('arc_maintenance am', 'am.id = mt.arc_maintenance_id');
        $this->db->where('mt.maintenance_due_date', $date);
        $this->db->where('mt.is_delete', '0');
        $this->db->order_by('mt.id', 'DESC');
        return $this->db->get()->result();
    }

    function check_calibration_exists($date, $id) {
        $this->db->select('ct.id,ct.calibration_due_date,am.name,am.model,am.serial_no,am.arc_ref,am.manufacturer');
        $this->db->from('calibration_transaction ct');
        $this->db->join('arc_maintenance am', 'am.id = ct.arc_maintenance_id');
        $this->db->where('ct.calibration_due_date >', $date);
        $this->db->where('ct.arc_maintenance_id', $id);
        $this->db->where('ct.is_delete', '0');
        $this->db->order_by('ct.id', 'DESC');
//        echo $this->db->last_query();
        return $this->db->get()->result();
    }

    function check_maintenance_exists($date, $id) {
        $this->db->select('mt.id,mt.maintenance_due_date,am.name,am.model,am.serial_no,am.arc_ref,am.manufacturer');
        $this->db->from('maintenance_transaction mt');
        $this->db->join('arc_maintenance am', 'am.id = mt.arc_maintenance_id');
        $this->db->where('mt.maintenance_due_date >', $date);
        $this->db->where('mt.arc_maintenance_id', $id);
        $this->db->where('mt.is_delete', '0');
        $this->db->order_by('mt.id', 'DESC');
        return $this->db->get()->result();
    }

    function arc_maintenance_add($master_data) {
        $this->db->insert('arc_maintenance', $master_data);
        return $this->db->insert_id();
    }

    function enter_comment($comment) {
        $this->db->insert('arc_logs', $comment);
    }

    function add_calibration_transaction($calibration_transaction) {
        $this->db->insert('calibration_transaction', $calibration_transaction);
        return $this->db->insert_id();
    }

    function add_maintenance_transaction($maintenance_transaction) {
        $this->db->insert('maintenance_transaction', $maintenance_transaction);
        return $this->db->insert_id();
    }

    function calibration_maintenance_transaction_add($calibration_transaction, $maintenance_transaction) {
        $this->db->insert('maintenance_transaction', $maintenance_transaction);
        if (!empty($calibration_transaction)) {
            $this->db->insert('calibration_transaction', $calibration_transaction);
        }
    }


    function get_arc_maintenance_data($id) {
        $this->db->select('*');
        $this->db->from('arc_maintenance');
        $this->db->where('id', $id);
        $this->db->where('is_delete', '0');
        return $this->db->get()->row();
    }

    function get_arc_initial_maintenance_data($id) {
        $res = array();
        
        $this->db->select('*');
        $this->db->from('maintenance_transaction');
        $this->db->where('arc_maintenance_id', $id);
        $this->db->order_by('id', 'ASC');
        $res = $this->db->get()->row();
        return $res;
    }
    
    function get_maintenance_docs($id) {
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', 12);
        $this->db->where('sub_type', 'maintenance_file');
        $this->db->where('is_delete', '0');
        $this->db->order_by('id', 'ASC');
        $res = $this->db->get()->result();
        return $res;
    }

    function get_calibration_docs($id) {
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', 12);
        $this->db->where('sub_type', 'calibration_file');
        $this->db->where('is_delete', '0');
        $this->db->order_by('id', 'ASC');
        $res = $this->db->get()->result();
        return $res;
    }

    function get_arc_initial_calibration_data($id) {
        $this->db->select('*');
        $this->db->from('calibration_transaction');
        $this->db->where('arc_maintenance_id', $id);
        $this->db->order_by('id', 'ASC');
        $res = $this->db->get()->row();
        return $res;
    }

    function arc_maintenance_update($id, $master_data, $comment) {
        $this->db->where('id', $id);
        $this->db->update('arc_maintenance', $master_data);

        $this->db->insert('arc_logs', $comment);
    }

    function change_due_dates($calibration_id, $new_calibration_due_date, $maintenance_id, $new_maintenance_due_date) {
        $this->db->where('id', $calibration_id);
        $this->db->set('calibration_due_date', $new_calibration_due_date);
        $this->db->update('calibration_transaction');

        $this->db->where('id', $maintenance_id);
        $this->db->set('maintenance_due_date', $new_maintenance_due_date);
        $this->db->update('maintenance_transaction');
    }

    function add_maintenance($maintenance_transaction) {
        $this->db->insert('maintenance_transaction', $maintenance_transaction);
        return $this->db->insert_id();
    }

    function add_calibration($calibration_transaction) {
        $this->db->insert('calibration_transaction', $calibration_transaction);
        return $this->db->insert_id();
    }

    function get_all_maintenance_records($id) {
        $this->db->select('mt.*, u.username, am.maintenance_frequency');
        $this->db->from('maintenance_transaction mt');
        $this->db->join('users u', 'mt.created_by = u.id', 'left');
        $this->db->join('arc_maintenance am', 'mt.arc_maintenance_id = am.id', 'left');
        $this->db->where('mt.arc_maintenance_id', $id);
        $this->db->where('mt.is_delete', '0');
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result();
    }

    function get_all_calibration_records($id) {
        $this->db->select('ct.*, u.username, am.calibration_frequency');
        $this->db->from('calibration_transaction ct');
        $this->db->join('users u', 'ct.created_by = u.id', 'left');
        $this->db->join('arc_maintenance am', 'ct.arc_maintenance_id = am.id', 'left');
        $this->db->where('ct.arc_maintenance_id', $id);
        $this->db->where('ct.is_delete', '0');
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result();
    }

//    function get_materials()
//    {
//        $this->db->select('m.*, m.id as m_id, m_records.*');
//        $this->db->from('material_types m');
//        $this->db->join('material_type_records m_records', 'm.prefix = m_records.material_type_id');
//        $this->db->where('m.is_delete','0');
//        $this->db->where('m_records.is_delete','0');
//        $this->db->where('m.product_used_for','Internal Product');
//        return $this->db->get()->result();
////        return $this->db->query("SELECT `m`.*, `m`.`id` as m_id, `m_records`.* FROM `material_types` m JOIN `material_type_records` m_records ON `m`.`prefix` = `m_records`.`material_type_id` WHERE `m`.`is_delete` = '0' AND `m`.`product_used_for` = 'Internal Product' AND `is_delete` = '0'")->result();
//    }
//    
//    function get_all_suppliers()
//    {
//        $this->db->select('*');
//        $this->db->from('suppliers');
//        $this->db->where('is_delete','0');
//        $this->db->where('status','1');
//        return $this->db->get()->result();
//    }
//
//
//    function view_arc_products($id)
//    {
//        $this->db->select('p.*, m.id as m_id, m.name as m_name, u.id as u_id, u.short_name, s.id as s_id, s.name as s_name');
//        $this->db->from('products p');
//        $this->db->join('material_types m','p.material_type_id = m.id','left');
//        $this->db->join('unit_masters u','p.unit_master_id = u.id','left');
//        $this->db->join('suppliers s','p.supplier_id = s.id','left');
//        $this->db->where('p.id',$id);
//        $this->db->where('p.is_delete','0');
//        return $this->db->get()->result();
//    }
//
//    function arc_product_update($p_id,$product,$year,$prefix,$material,$comment)
//    {
//        $this->db->where('id',$p_id);
//        $this->db->update('products',$product);
//        
//        $this->db->where('material_type_id',$prefix);
//        $this->db->where('year',$year);
//        $this->db->where('used_for','Internal Product');
//        $this->db->update('material_type_records',$material);
//        /* Comment */
//        $this->db->insert('arc_logs',$comment);
//    }
//
    function arc_maintenance_delete($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('arc_maintenance', $data);

        $this->db->where('arc_maintenance_id', $id);
        $this->db->update('calibration_transaction', $data);

        $this->db->where('arc_maintenance_id', $id);
        $this->db->update('maintenance_transaction', $data);
    }

}

?>