<?php

class Dashbord extends CI_Model
{

    function count_arc_product()
    {
        $this->db->select('*');
        $this->db->from('products');
        $this->db->where('is_delete', '0');
        return $this->db->get()->num_rows();
    }
    function count_product_stock()
    {
        $this->db->select('*');
        $this->db->from('product_stock');
        $this->db->where('is_delete', '0');
        return $this->db->get()->num_rows();
    }

    function count_client_product()
    {
        $this->db->select('status_master_id');
        $this->db->from('client_products');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function count_testing_tracker()
    {
        $year = date('Y');
        $created_date = $year . "-01-01 00:00:00";
        $this->db->select('*');
        $this->db->from('arc_inventories');
        $this->db->where('created > ', $created_date);
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function count_arc_partners()
    {
        $this->db->select('*');
        $this->db->from('arc_partners');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function count_client_specification()
    {
        $this->db->select('*');
        $this->db->from('client_specification_master');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function count_suppliers()
    {
        $this->db->select('*');
        $this->db->from('suppliers');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function count_clients()
    {
        $this->db->select('*');
        $this->db->from('clients');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function count_arc_maintenance()
    {
        $this->db->select('*');
        $this->db->from('arc_maintenance');
        $this->db->where('is_delete', '0');
        return $this->db->get()->num_rows();
    }

    function count_oos()
    {
        $this->db->select('*');
        $this->db->from('oos_master');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function count_incident()
    {
        $this->db->select('*');
        $this->db->from('incident_master');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function count_deviation()
    {
        $this->db->select('*');
        $this->db->from('deviation_master');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function count_change_control()
    {
        $this->db->select('*');
        $this->db->from('change_control_master');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }
    function count_sops()
    {
        $this->db->select('*');
        $this->db->from('sop_master');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function count_capa()
    {
        $this->db->select('*');
        $this->db->from('capa_master');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function count_audit()
    {
        $this->db->select('*');
        $this->db->from('audit_master');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function count_stability()
    {
        $this->db->select('*');
        $this->db->from('stability_master');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function count_training()
    {
        $this->db->select('*');
        $this->db->from('training_master');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function add_notification($notifications)
    {
        foreach ($notifications as $notification) {
            $this->db->insert('notification', $notification);
        }
    }

    function get_specific_notification($module_id)
    {
        if ($module_id == "client_specification") {
            $this->db->select('notification.*,client_products.product_code,clients.client_code');
            $this->db->from('notification');
            $this->db->join('client_specification_master', 'client_specification_master.specification_id = notification.record_id');
            $this->db->join('client_products', 'client_specification_master.product_id = client_products.id');
            $this->db->join('clients', 'client_products.client_id = clients.id');
            $this->db->where('module_id', $module_id);
            $this->db->where('is_read', '0');
            $this->db->where('user_id', $this->session->userdata('id'));
            $this->db->order_by('notification_id', 'DESC');
            return $this->db->get()->result();
        } else if ($module_id == "testing_tracker") {

            $year = date('Y');
            $created_date = $year . "-01-01 00:00:00";

            $this->db->select('*');
            $this->db->from('notification');
            $this->db->where('module_id', $module_id);
            $this->db->where('is_read', '0');
            $this->db->where('user_id', $this->session->userdata('id'));
//            $this->db->where('created > ', $created_date);
            $this->db->order_by('notification_id', 'DESC');

            return $this->db->get()->result();
        } else {
            $this->db->select('*');
            $this->db->from('notification');
            $this->db->where('module_id', $module_id);
            $this->db->where('is_read', '0');
            $this->db->where('user_id', $this->session->userdata('id'));
            $this->db->order_by('notification_id', 'DESC');
            return $this->db->get()->result();
        }
    }

    function read_notification($notification_id)
    {
        $data = array('is_read' => 1);
        $this->db->trans_start();
        $this->db->where('notification_id', $notification_id);
        $this->db->update('notification', $data);
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return 'Error';
        } else {
            return 'Success';
        }
    }

    function get_notification()
    {
        $user_id = $this->session->userdata('id');
        // Internal Products
        $return_data['arc_products'] = $this->Dashbord->get_specific_notification('arc_product');
        $return_data['arc_products_count'] = count($return_data['arc_products']);

        // Client Products
        $return_data['client_products'] = $this->Dashbord->get_specific_notification('client_products');
        $return_data['client_products_count'] = count($return_data['client_products']);

        // Equipments
        $return_data['equipment'] = $this->Dashbord->get_specific_notification('arc_maintenance');
        $return_data['equipment_count'] = count($return_data['equipment']);

        // Partners
        $return_data['arc_partners'] = $this->Dashbord->get_specific_notification('arc_partners');
        $return_data['arc_partners_count'] = count($return_data['arc_partners']);

        // Client
        $return_data['clients'] = $this->Dashbord->get_specific_notification('clients');
        $return_data['clients_count'] = count($return_data['clients']);


        // Client Specification
        $return_data['client_specification'] = $this->Dashbord->get_specific_notification('client_specification');
        $return_data['client_specification_count'] = count($return_data['client_specification']);

        // Testing Trackers
        $return_data['testing_tracker'] = $this->Dashbord->get_specific_notification('testing_tracker');
        $return_data['testing_tracker_count'] = count($return_data['testing_tracker']);


        return $return_data;
    }

    function check_data_rec_exists($year, $type)
    {
        $this->db->select('*');
        $this->db->from('document_records');
        $this->db->where('year', $year);
        $this->db->where('material_type_id', $type);
        $query = $this->db->get();
        return $query->row();
    }

    function check_data_exists($year, $type)
    {
        $this->db->select('*');
        $this->db->from('material_type_records');
        $this->db->where('year', $year);
        $this->db->where('used_for', 'Internal Product');
        $this->db->where('material_type_id', $type);
        $query = $this->db->get();
        return $query->row();
    }

}
