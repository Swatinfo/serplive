<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Stock_report_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get stock transactions with filters
     */
    public function get_stock_transactions($filters = array())
    {
        $this->db->select('
            st.id,
            st.transaction_date,
            st.transaction_type,

            sm.no_of_boxes,
            sm.no_unit_per_box,
            sm.boxes_per_pallet,
            sm.total_units,
            sm.total_pallets,
            
            st.transport_name,
            st.out_note,
            sm.batch_no,
            sm.expiry_date,
            sm.pack_size,
            cp.name as product_name,
            cp.strength,
            cp.unit,
            um.short_name as unit_name,
            cp.product_code,
            c.name as client_name,
            c.client_code,
            status.name as status_name,
            status.display_name as status_display_name,
            status.color as status_color
        ');

        $this->db->from('stock_transactions st');
        $this->db->join('stock_master sm', 'st.stock_master_id = sm.id', 'left');
        $this->db->join('client_products cp', 'sm.product_id = cp.id', 'left');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('unit_masters um', 'cp.unit = um.id', 'left');
        $this->db->join('status_masters status', 'st.status_id = status.id', 'left');

        // Apply filters
        if (!empty($filters['date_from'])) {
            $this->db->where('st.transaction_date >=', $filters['date_from']);
        } 

        if (!empty($filters['date_to'])) {
            $this->db->where('st.transaction_date <=', $filters['date_to']);
        } 

        if (!empty($filters['status_id'])) {
            $this->db->where('st.status_id', $filters['status_id']);
        }

        if (!empty($filters['transaction_type'])) {
            $this->db->where('st.transaction_type', $filters['transaction_type']);
        }

        if (!empty($filters['client_id'])) {
            $this->db->where('c.id', $filters['client_id']);
        }

        // Only show non-deleted records
        $this->db->where('st.is_delete', 0);
        $this->db->where('sm.is_delete', 0);
        $this->db->where('cp.is_delete', 0);
        $this->db->where('c.is_delete', 0);

        // Order by transaction date desc
        // $this->db->order_by('st.transaction_type', 'DESC');
        $this->db->order_by('st.transaction_date', 'DESC');        
        $this->db->order_by('st.id', 'DESC');

        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get all active clients for dropdown
     */
    public function get_clients()
    {
        $this->db->select('id, name, client_code');
        $this->db->from('clients');
        $this->db->where('is_delete', 0);
        $this->db->where('status', 1); // Active status
        $this->db->order_by('name', 'ASC');

        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get all status masters for dropdown
     */
    public function get_status_masters()
    {
        $this->db->select('id, name, display_name, color');
        $this->db->from('status_masters');
        $this->db->where('is_delete', 0);
        $this->db->order_by('name', 'ASC');

        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get summary statistics
     */
    public function get_summary_stats($filters = array())
    {
        // Build the same query as get_stock_transactions but with summary selects
        $this->db->select('
            COUNT(st.id) as total_transactions,

            SUM(CASE WHEN st.transaction_type = "in" THEN sm.no_of_boxes ELSE 0 END) as total_in_boxes,
            SUM(CASE WHEN st.transaction_type = "out" THEN sm.no_of_boxes ELSE 0 END) as total_out_boxes,

            SUM(CASE WHEN st.transaction_type = "in" THEN sm.no_unit_per_box ELSE 0 END) as total_in_unit_per_box,
            SUM(CASE WHEN st.transaction_type = "out" THEN sm.no_unit_per_box ELSE 0 END) as total_out_unit_per_box,

            SUM(CASE WHEN st.transaction_type = "in" THEN sm.boxes_per_pallet ELSE 0 END) as total_in_boxes_per_pallet,
            SUM(CASE WHEN st.transaction_type = "out" THEN sm.boxes_per_pallet ELSE 0 END) as total_out_boxes_per_pallet,

            SUM(CASE WHEN st.transaction_type = "in" THEN sm.total_units ELSE 0 END) as total_in_units,
            SUM(CASE WHEN st.transaction_type = "out" THEN sm.total_units ELSE 0 END) as total_out_units,

            SUM(CASE WHEN st.transaction_type = "in" THEN sm.total_pallets ELSE 0 END) as total_in_pallets,
            SUM(CASE WHEN st.transaction_type = "out" THEN sm.total_pallets ELSE 0 END) as total_out_pallets,
        ');

        $this->db->from('stock_transactions st');
        $this->db->join('stock_master sm', 'st.stock_master_id = sm.id', 'left');
        $this->db->join('client_products cp', 'sm.product_id = cp.id', 'left');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');

        // Apply same filters
        if (!empty($filters['date_from'])) {
            $this->db->where('st.transaction_date >=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $this->db->where('st.transaction_date <=', $filters['date_to']);
        }

        if (!empty($filters['status_id'])) {
            $this->db->where('st.status_id', $filters['status_id']);
        }

        if (!empty($filters['transaction_type'])) {
            $this->db->where('st.transaction_type', $filters['transaction_type']);
        }

        if (!empty($filters['client_id'])) {
            $this->db->where('c.id', $filters['client_id']);
        }

        // Only show non-deleted records
        $this->db->where('st.is_delete', 0);
        $this->db->where('sm.is_delete', 0);
        $this->db->where('cp.is_delete', 0);
        $this->db->where('c.is_delete', 0);

        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * Export data to CSV
     */
    public function export_to_csv($filters = array())
    {
        $data = $this->get_stock_transactions($filters);

        if (empty($data)) {
            return false;
        }

        $filename = 'stock_transactions_' . date('Y-m-d_H-i-s') . '.csv';
        $filepath = FCPATH . 'exports/' . $filename;

        // Create exports directory if it doesn't exist
        if (!file_exists(FCPATH . 'exports/')) {
            mkdir(FCPATH . 'exports/', 0777, true);
        }

        $file = fopen($filepath, 'w');


         /*$headers = array(
            'Transaction ID',
            'Transaction Date',
            'Transaction Type',
            'Client Name',
            'Client Code',
            'Product Name',
            'Product Code',
            'Strength',
            'Unit',
            'Batch No',
            'Expiry Date',
            'Pack Size',
            'No of Boxes',
            'Units per Box',
            'Total Units',
            'Total Pallets',
            'Status',
            'Transport Name',
            'Notes'
        );*/

        // CSV Headers
        $headers = array(            
            'Transaction Date',
            'Transaction Type',
            'Client Name',
            // 'Client Code',
            'Product Name',
            // 'Product Code',
            // 'Strength',
            // 'Unit',
            'Batch No',
            // 'Expiry Date',
            // 'Pack Size',
            'Total Boxes',            
            'Units per Box',
            'Boxes per Pallet',
            'Total Units',
            'Total Pallets',
            'Status',
            'Transport Name',
            'Notes'
        );

        fputcsv($file, $headers);

        // CSV Data
        foreach ($data as $row) {
             /*$csv_row = array(
                $row['id'],
                $row['transaction_date'],
                ucfirst($row['transaction_type']),
                $row['client_name'],
                $row['client_code'],
                $row['product_name'],
                $row['product_code'],
                $row['strength'],
                $row['unit'],
                $row['batch_no'],
                $row['expiry_date'],
                $row['pack_size'],
                $row['no_of_boxes'],
                $row['no_unit_per_box'],
                $row['total_units'],
                $row['total_pallets'],
                $row['status_display_name'] ? $row['status_display_name'] : $row['status_name'],
                $row['transport_name'],
                $row['out_note']
            );*/
            $csv_row = array(                
                $row['transaction_date'],
                ucfirst($row['transaction_type']),
                $row['client_name']." ".$row['client_code'],
                $row['product_name'],                                
                $row['batch_no'],

                $row['no_of_boxes'],
                $row['no_unit_per_box'],
                $row['boxes_per_pallet'],
                $row['total_units'],
                $row['total_pallets'],
                $row['status_display_name'] ? $row['status_display_name'] : $row['status_name'],
                $row['transport_name'],
                $row['out_note']
            );
            fputcsv($file, $csv_row);
        }

        fclose($file);

        return $filename;
    }
}