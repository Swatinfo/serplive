<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ProductStock_model extends CI_Model
{


    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'left');
        $this->db->where('um.module_name', 'ProductStock');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }


    public function getAjaxTable()
    {
        $this->db->save_queries = true;

        $permissions = $this->get_permissions($this->session->userdata('id'));


        $aColumns = array(
            'ps.stock_reference_no',
            's.name',
            'ps.id',
            'c.name',
            'cp.name',
            'ps.batch_no',
            'ps.actual_expiry',
            'ps.expiry_date',
            'ps.created_at',

        );
        $iDisplayStart = $this->input->get_post('iDisplayStart', true);
        $iDisplayLength = $this->input->get_post('iDisplayLength', true);
        $iSortCol_0 = $this->input->get_post('iSortCol_0', true);
        $iSortingCols = $this->input->get_post('iSortingCols', true);
        $sSearch = $this->input->get_post('sSearch', true);

        $product_id = $this->input->get_post('product_id', true);
        $status_id = $this->input->get_post('status_id', true);

        $sEcho = $this->input->get_post('sEcho', true);
        // Paging
        if (isset($iDisplayStart) && $iDisplayLength != '-1') {
            $this->db->limit($this->db->escape_str($iDisplayLength), $this->db->escape_str($iDisplayStart));
        }
        $this->db->order_by('status_id', 'ASC');
        // Ordering
        if (isset($iSortCol_0)) {
            //            echo $iSortingCols;
            for ($i = 0; $i < intval($iSortingCols); $i++) {
                $iSortCol = $this->input->get_post('iSortCol_' . $i, true);
                $bSortable = $this->input->get_post('bSortable_' . intval($iSortCol), true);
                $sSortDir = $this->input->get_post('sSortDir_' . $i, true);

                if ($bSortable == 'true') {
                    $this->db->order_by($aColumns[intval($this->db->escape_str($iSortCol))], $this->db->escape_str($sSortDir));
                }
            }
        } else {
        }

        $this->db->order_by('ps.updated_at', 'DESC');
        $this->db->where('ps.is_delete', '0');
        if (isset($sSearch) && !empty($sSearch)) {
            $this->db->group_start();
            foreach ($aColumns as $key => $column) {
                if ($column == "ps.created") {
                    $searchDate = date("Y-m-d H:i:s", strtotime($this->db->escape_like_str($sSearch)));
                    $this->db->or_where($column . " >=", $searchDate);
                } else {
                    if ($column == "user.username") {
                    } else {
                        $this->db->or_like($column, $this->db->escape_like_str($sSearch));
                    }
                }
                //                $this->db->or_like($column, $this->db->escape_like_str($sSearch));
            }
            $this->db->or_like("user.username", $this->db->escape_like_str($sSearch));
            $this->db->group_end();
        }



        $this->db->select('
            ps.stock_reference_no,
            ps.id as product_stock_id,
            c.client_code as client_name,
            CONCAT_WS(" ", cp.name,cp.strength, u.short_name) as product_name,
            ps.batch_no,
            actual_expiry,
            DATE_FORMAT(ps.expiry_date,"%d-%b-%Y") as expiry_date,
            FORMAT(SUM(ps.no_of_boxes),0) as total_no_of_boxes,
            FORMAT(no_unit_per_box,0) as no_unit_per_box,
            FORMAT(boxes_per_pallet,0) as boxes_per_pallet,
            FORMAT(SUM(ps.total_units),0) as total_units,
            FORMAT(SUM(ps.available_quantity),0) as total_available_units,
            FORMAT(SUM(ps.total_pallets),0) as total_pallets,
            s.name as status_name,
            s.color as status_color,
            s.font_color as status_font_color,
            CONCAT_WS(" ", user.username,  DATE_FORMAT(ps.created_at,"%d-%b-%Y")) as created_by', FALSE);

        // $this->db->from('arc_inventories a');
        $this->db->from('product_stock ps');
        $this->db->join('client_products cp', 'ps.product_id = cp.id', 'left');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'ps.status_id = s.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('users user', 'user.id = ps.created_by', 'left');

        if ($status_id > 0) {
            $this->db->where('ps.status_id', $status_id);
        }
        if ($product_id != 0) {
            $this->db->where('ps.product_id', $product_id);
        }


        // $this->db->group_by(['ps.batch_no', 'ps.expiry_date', 'ps.product_id', 'ps.status_id', 'ps.no_unit_per_box']);
        $this->db->group_by(['ps.id']);

        // $rResult = $this->db->get();
        $rResultArray = $this->db->get()->result_array();
        $query = $this->db->last_query();

        $total_records = $this->get_grouped_stock_count($product_id, $status_id, $sSearch, 0);
        $query1 = $this->get_grouped_stock_count($product_id, $status_id, $sSearch, 1);

        $query = str_replace("\n", " ", $query);
        $query = str_replace('"', "'", $query);

        $query1 = str_replace("\n", " ", $query1);
        $query1 = str_replace('"', "'", $query1);

        if (count($rResultArray) > 0) {
            foreach ($rResultArray as $resKey => $result) {
                // unset($rResultArray[$resKey]['product_stock_id']);

                $statusInfo = "<label style='background-color:" . $result['status_color'] . "; color:" . $result['status_font_color'] . ";padding: 8px;border-radius: 25px;'>" . $result['status_name'] . "</label>";

                $rResultArray[$resKey]['status_name'] = $statusInfo;
                $action = "";
                if ($result['status_name'] == "Hold") {

                    $action = "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-quarantine quarantine_stock'>Quarantine Stock</a>";


                    // $action .= "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-print-unit print_unit_label'>Print Unit Label</a>";

                    //  $action .= "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-print-pallet print_pallet_label'>Print Pallet Label</a>";


                    $encoded = strtr($this->encryption->encrypt($result['product_stock_id']), '+/=', '-_,');


                    $action .= "<a target='_blank' href='" .  site_url() . "/generate_barcode/generate_barcode_print/" . $encoded . "/1/stock_unit' class='btn btn-print-unit print_unit_label'>Print Unit Label</a>";

                    $action .= "<a target='_blank' href='" .  site_url() . "/generate_barcode/generate_barcode_print/" . $encoded . "/1/stock_pallets' class='btn btn-print-pallet print_pallet_label'>Print Pallet Label</a>";
                } elseif ($result['status_name'] == "Quarantine") {

                    $action = "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-approve approve_stock'>Approve Stock</a>";

                    $action .= "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-recall recall_stock'>Recall Stock</a>";

                    $action .= "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-reject reject_stock'>Reject Stock</a>";
                } elseif ($result['status_name'] == "Approved") {

                    $action .= "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-release release_stock'>Release Stock</a>";
                } elseif ($result['status_name'] == "Released") {

                    $action .= "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-ship ship_stock'>Ship Stock</a>";

                    /*$action = "<a href='" . site_url('ProductStock/ship_stock/' . $this->encryption->encrypt($result['product_stock_id'])) . "' class='btn btn-ship ship_stock'>Ship Stock</a>";*/
                } elseif ($result['status_name'] == "Recall") {

                    $action = "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-approve approve_stock'>Approve Stock</a>";


                    $action .= "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-reject reject_stock'>Reject Stock</a>";
                } elseif ($result['status_name'] == "Discarded") {

                    // $action = "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-approve approve_stock'>Approve Stock</a>";


                    // $action .= "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-reject reject_stock'>Reject Stock</a>";
                } elseif ($result['status_name'] == "Lost") {

                    // $action = "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-approve approve_stock'>Approve Stock</a>";


                    // $action .= "<a href='#' data-id='" . $this->encryption->encrypt($result['product_stock_id']) . "' class='btn btn-reject reject_stock'>Reject Stock</a>";
                }



                $rResultArray[$resKey]['action'] = $action;
            }
        }

        $output = array(
            'sEcho' => intval($sEcho),
            'draw' => intval($this->input->post('draw')),
            'recordsTotal' => $total_records,
            'recordsFiltered' => $total_records,
            'data' => $rResultArray,
            'query' => $query,
            'query1' => $query1,
        );

        echo json_encode($output);
        // $rResult->free_result();
    }

    // Add stock and locations
    public function get_stock_by_id($stock_id)
    {
        $this->db->select('*');
        $this->db->from('product_stock ps');
        $this->db->where('ps.is_delete', 0); // not deleted
        $this->db->where('ps.id', $stock_id); // not deleted
        return $this->db->get()->row();
    }

    public function get_complete_stock_info_by_id($stock_id)
    {
        // cp.name as product_name,
        $this->db->select('
            ps.stock_reference_no,
            ps.id as product_stock_id,
            c.client_code as client_name,
            CONCAT_WS(" ", cp.name,cp.strength, u.short_name) as product_name,
            ps.batch_no,
            ps.actual_expiry,
            DATE_FORMAT(ps.expiry_date,"%d-%b-%Y") as expiry_date,
            ps.no_of_boxes as total_no_of_boxes,
            no_unit_per_box as no_unit_per_box,
            ps.boxes_per_pallet as boxes_per_pallet,
            ps.total_units as total_units,
            ps.available_quantity as total_available_units,
            ps.total_pallets as total_pallets,
            s.name as status_name,
            CONCAT_WS(" ", user.username,  DATE_FORMAT(ps.created_at,"%d-%b-%Y")) as created_by
        ');
        $this->db->from('product_stock ps');
        $this->db->join('client_products cp', 'ps.product_id = cp.id', 'left');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'ps.status_id = s.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('users user', 'user.id = ps.created_by', 'left');
        // $this->db->group_by(['ps.batch_no', 'ps.expiry_date', 'ps.product_id', 'ps.status_id', 'ps.no_unit_per_box']);
        $this->db->group_by(['ps.id']);


        $this->db->where('ps.id', $stock_id);
        return $this->db->get()->row();
    }
    public function get_complete_stock_info_by_id_with_transactions($stock_id)
    {
        // cp.name as product_name,
        $this->db->select('
            ps.stock_reference_no,
            ps.id as product_stock_id,
            c.client_code as client_name,
            CONCAT_WS(" ", cp.name,cp.strength, u.short_name) as product_name,
            ps.batch_no,
            ps.actual_expiry,
            DATE_FORMAT(ps.expiry_date,"%d-%b-%Y") as expiry_date,
            ps.no_of_boxes as total_no_of_boxes,
            ps.no_unit_per_box as no_unit_per_box,
            ps.boxes_per_pallet as boxes_per_pallet,
            ps.total_units as total_units,
            ps.available_quantity as total_available_units,
            ps.total_pallets as total_pallets,
            s.name as status_name,
            locations.name as location_name,
            CONCAT_WS(" ", user.username,  DATE_FORMAT(ps.created_at,"%d-%b-%Y")) as created_by
        ');
        $this->db->from('product_stock ps');
        $this->db->join('client_products cp', 'ps.product_id = cp.id', 'left');
        $this->db->join('stock_transactions st', 'st.product_stock_id = ps.id', 'left');
        $this->db->join('locations', 'locations.id = st.location_id', 'left');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'ps.status_id = s.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('users user', 'user.id = ps.created_by', 'left');
        // $this->db->group_by(['ps.batch_no', 'ps.expiry_date', 'ps.product_id', 'ps.status_id', 'ps.no_unit_per_box']);
        // $this->db->group_by(['ps.id']);


        $this->db->where('ps.id', $stock_id);
        return $this->db->get()->result();
    }
    public function update_stock_status($stock_id, $data)
    {
        $this->db->where('id', $stock_id);
        $this->db->update('product_stock', $data);
    }
    public function update_stock_transaction_status($stock_id, $data)
    {
        $this->db->where('product_stock_id', $stock_id);
        $this->db->update('stock_transactions', $data);
    }
    public function in_stock($stock, $locations)
    {
        $this->db->trans_start();

        // Insert stock data
        $this->db->insert('product_stock', $stock);
        $stock_id = $this->db->insert_id();

        $this->Document_records_model->update_ref_num(STOCK_SERIES);

        // Associate locations
        $location_data = [];
        foreach ($locations as $location_id) {
            $stock_transactions_data[] = [
                'transaction_date'        =>  $stock['transaction_date'],
                'product_stock_id' => $stock_id,
                'location_id'      => $location_id,
                'transaction_type' => 'in',
                'no_of_boxes'        => $stock['no_of_boxes'],
                'no_unit_per_box'        => $stock['no_unit_per_box'],
                'boxes_per_pallet'        => $stock['boxes_per_pallet'],
                'total_units'        => $stock['total_units'],
                'total_pallets'        => 1,
                'created_by'            => $this->session->userdata('id'),
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_by'            => $this->session->userdata('id'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ];
        }

        $this->db->insert_batch('stock_transactions', $stock_transactions_data);

        // Mark locations as occupied
        $this->db->where_in('id', $locations);
        $this->db->update('locations', ['is_occupied' => 1]);


        $this->db->trans_complete();

        $comment = array(
            'table_name' => 'product_stock',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $stock['stock_reference_no'] . ' created.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->enter_comment($comment);

        return $this->db->trans_status();
    }

    // Remove stock
    public function out_stock($stock_id, $quantity, $locations)
    {
        $this->db->trans_start();

        // Deduct stock quantity
        $this->db->set('available_quantity', 'available_quantity - ' . (int)$quantity, FALSE);
        $this->db->where('id', $stock_id);
        $this->db->update('product_stock');

        // Mark locations as free if stock becomes zero
        $this->db->select('available_quantity');
        $this->db->where('id', $stock_id);
        $current_quantity = $this->db->get('product_stock')->row()->available_quantity;
        if ($current_quantity <= 0) {
            $this->db->where_in('id', $locations);
            $this->db->update('locations', ['is_occupied' => 0]);
        }

        // Record transaction
        /* $this->db->insert('stock_transactions', [
            'product_stock_id' => $stock_id,
            'transaction_type' => 'out',
            'total_units'         => $quantity,
            'created_by'       => 1 // Assume user ID 1 for simplicity
        ]);*/


        $stock_transactions_data[] = [
            'transaction_date'        =>  $stock['transaction_date'],
            'product_stock_id' => $stock_id,
            'location_id'      => $location_id,
            'transaction_type' => 'in',
            'no_of_boxes'        => $stock['no_of_boxes'],
            'no_unit_per_box'        => $stock['no_unit_per_box'],
            'boxes_per_pallet'        => $stock['boxes_per_pallet'],
            'total_units'        => $stock['total_units'],
            'total_pallets'        => 1,
            'created_by'            => $this->session->userdata('id'),
            'created_at'            => date('Y-m-d H:i:s'),
            'updated_by'            => $this->session->userdata('id'),
            'updated_at'            => date('Y-m-d H:i:s'),
        ];

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    // Get stock history for ledger view
    public function get_stock_history_ledger()
    {
        $this->db->select('st.transaction_date, st.transaction_type, st.total_units, ps.batch_no, ps.expiry_date, ps.product_id');
        $this->db->from('stock_transactions st');
        $this->db->join('product_stock ps', 'st.product_stock_id = ps.id');
        $this->db->order_by('st.transaction_date', 'ASC');
        $this->db->where('ps.is_delete', 0); // not deleted
        $this->db->where('st.is_delete', 0); // not deleted
        return $this->db->get()->result();
    }

    // Get free locations
    public function get_free_locations()
    {
        $this->db->select('id, name');
        $this->db->from('locations');
        $this->db->where('is_occupied', 0); // Free locations
        $this->db->where('is_delete', 0); // not deleted
        return $this->db->get()->result();
    }

    // Get approved stock
    public function get_approved_stock()
    {
        $this->db->select('ps.*, lm.name as location_name');
        $this->db->from('product_stock ps');
        $this->db->join('stock_transactions st', 'ps.id = st.product_stock_id');
        $this->db->join('locations lm', 'st.location_id = lm.id');
        $this->db->where('ps.is_delete', 0); // not deleted
        $this->db->where('st.is_delete', 0); // not deleted
        $this->db->where('lm.is_delete', 0); // not deleted
        $this->db->where('ps.status_id', ("SELECT id FROM status WHERE upper(name) = 'APPROVED'"));
        return $this->db->get()->result();
    }

    public function get_stock_status()
    {
        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('is_delete', 0); // not deleted
        return $this->db->get()->result();
    }


    public function get_all_stock_status()
    {
        $this->db->select('*');
        $this->db->from('status_masters');
        // $this->db->where('used_by', 1); // used by serp
        $this->db->where('is_delete', 0); // not deleted
        return $this->db->get()->result();
    }

    public function get_serp_stock_status()
    {
        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('used_by', 1); // used by serp
        $this->db->where('is_delete', 0); // not deleted
        return $this->db->get()->result();
    }


    public function get_client_stock_status()
    {
        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('used_by', 2); // used by client
        $this->db->where('is_delete', 0); // not deleted
        return $this->db->get()->result();
    }

    function get_client_products($material_type_id = "", $client_id = "")
    {
        $this->db->select('cp.*, u.id as u_id, u.short_name, mt.prefix, mt.product_used_for,ct.client_code');
        $this->db->from('client_products cp');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('material_types mt', 'mt.id = cp.material_type_id', 'left');
        $this->db->join('clients ct', 'ct.id = cp.client_id', 'left');
        if ($material_type_id != "") {
            $this->db->where('material_type_id', $material_type_id);
        }
        if ($client_id != "") {
            $this->db->where('client_id', $client_id);
        }
        $this->db->where('status_master_id', 1);
        $this->db->where('cp.is_delete', '0'); // not deleted
        $this->db->where('ct.is_delete', '0'); // not deleted
        $this->db->where('ct.status', '1'); // active client
        $this->db->order_by('mt.prefix', 'ASC');
        return $this->db->get()->result();
    }

    function get_client_products_search($material_type_id = "", $client_id = "")
    {
        $this->db->select('cp.*, u.id as u_id, u.short_name, mt.prefix, mt.product_used_for,ct.client_code');
        $this->db->from('client_products cp');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('material_types mt', 'mt.id = cp.material_type_id', 'left');
        $this->db->join('clients ct', 'ct.id = cp.client_id', 'left');
        if ($material_type_id != "") {
            $this->db->where('material_type_id', $material_type_id);
        }
        if ($client_id != "") {
            $this->db->where('client_id', $client_id);
        }
        // $this->db->where('status_master_id', 1);
        $this->db->where('cp.is_delete', '0'); // not deleted
        $this->db->where('ct.is_delete', '0'); // not deleted
        $this->db->order_by('mt.prefix', 'ASC');
        return $this->db->get()->result();
    }


    public function get_grouped_stock_data($product_id = null, $status_id = null, $limit = null, $offset = null, $search = null, $columns = [])
    {
        // cp.name as product_name,
        $this->db->select('
            ps.stock_reference_no,
            ps.id as product_stock_id,
            c.client_code as client_name,
            CONCAT_WS(" ", cp.name,cp.strength, u.short_name) as product_name,
            ps.batch_no,
            actual_expiry,
            DATE_FORMAT(ps.expiry_date,"%d-%b-%Y") as expiry_date,
            FORMAT(SUM(ps.no_of_boxes),0) as total_no_of_boxes,
            FORMAT(no_unit_per_box,0) as no_unit_per_box,
            FORMAT(boxes_per_pallet,0) as boxes_per_pallet,
            FORMAT(SUM(ps.total_units),0) as total_units,
            FORMAT(SUM(ps.available_quantity),0) as total_available_units,
            FORMAT(SUM(ps.total_pallets),0) as total_pallets,
            s.name as status_name,
            CONCAT_WS(" ", user.username,  DATE_FORMAT(ps.created_at,"%d-%b-%Y")) as created_by
        ');
        $this->db->from('product_stock ps');
        // $this->db->join('client_products cp', 'ps.product_id = cp.id');
        // $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        // $this->db->join('status_masters s', 'ps.status_id = s.id');
        // $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');

        $this->db->join('client_products cp', 'ps.product_id = cp.id', 'left');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'ps.status_id = s.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('users user', 'user.id = ps.created_by', 'left');

        // $this->db->group_by(['ps.batch_no', 'ps.expiry_date', 'ps.product_id', 'ps.status_id', 'ps.no_unit_per_box']);
        $this->db->group_by(['ps.id']);

        if ($product_id) {
            $this->db->where('ps.product_id', $product_id);
        }

        if ($status_id) {
            $this->db->where('ps.status_id', $status_id);
        }

        if ($search) {
            $this->db->group_start();
            $this->db->like('cp.name', $search);
            $this->db->or_like('ps.batch_no', $search);
            $this->db->or_like('s.name', $search);
            $this->db->group_end();
        }

        if ($limit !== null && $offset !== null) {
            $this->db->limit($limit, $offset);
        }

        $this->db->order_by('ps.expiry_date', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_grouped_stock_count($product_id = null, $status_id = null, $search = null, $print_query = 0)
    {
        $this->db->select('count(*) as count');
        $this->db->from('product_stock ps');
        $this->db->join('client_products cp', 'ps.product_id = cp.id');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'ps.status_id = s.id');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        // $this->db->group_by(['ps.batch_no', 'ps.expiry_date', 'ps.product_id', 'ps.status_id', 'ps.no_unit_per_box']);


        if ($product_id) {
            $this->db->where('ps.product_id', $product_id);
        }

        if ($status_id) {
            $this->db->where('ps.status_id', $status_id);
        }

        if ($search) {
            $this->db->group_start();
            $this->db->like('cp.name', $search);
            $this->db->or_like('ps.batch_no', $search);
            $this->db->or_like('s.name', $search);
            $this->db->group_end();
        }


        $this->db->order_by('ps.expiry_date', 'ASC');
        $result = $this->db->get()->row();
        if ($print_query) {
            return $query = ($result ? $result->count + 1 : 0) . "..." . $this->db->last_query();
        }
        return $result ? $result->count + 1 : 0;
    }

    public function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }
    public function release_location_from_transaction($stock_id)
    {
        $this->db->select('*');
        $this->db->from('product_stock ps');
        $this->db->where('ps.is_delete', 0); // not deleted
        $this->db->where('ps.id', $stock_id); // stock id
        $master_stock = $this->db->get()->row();

        if ($master_stock) {
            $this->db->select('*');
            $this->db->from('stock_transactions pt');
            $this->db->where('pt.is_delete', 0); // not deleted
            $this->db->where('pt.product_stock_id', $stock_id); // not product_stock_id
            $transaction_stock = $this->db->get()->result();
            foreach ($transaction_stock as $transaction) {
                $this->db->where('id', $transaction->location_id);
                $this->db->update('locations', ['is_occupied' => 0]);
            }
        }
    }
}
