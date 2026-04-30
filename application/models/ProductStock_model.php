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
            'sm.id',
            'sm.stock_reference_no',
            's.name',
            'c.name',
            'cp.name',
            'sm.batch_no',
            'sm.pack_size',
            'sm.actual_expiry',
            'sm.expiry_date',
            'sm.no_of_boxes',
            'sm.no_unit_per_box',
            'sm.total_units',
            'sm.available_quantity',
            'sm.boxes_per_pallet',
            'sm.total_pallets',
            'sm.created_at',
        );
        $iDisplayStart = $this->input->get_post('iDisplayStart', true);
        $iDisplayLength = $this->input->get_post('iDisplayLength', true);
        $iSortCol_0 = $this->input->get_post('iSortCol_0', true);
        $iSortingCols = $this->input->get_post('iSortingCols', true);
        $sSearch = $this->input->get_post('sSearch', true);

        $product_id = $this->input->get_post('product_id', true);
        $status_id = $this->input->get_post('status_id', true);
        $locations = $this->input->get_post('locations', true);
        $client_id = $this->input->get_post('client_id', true);



        $sEcho = $this->input->get_post('sEcho', true);
        // Paging
        if (isset($iDisplayStart) && $iDisplayLength != '-1') {
            $this->db->limit($this->db->escape_str($iDisplayLength), $this->db->escape_str($iDisplayStart));
        }

        $ordering = " no order";
        $defaultOrder = true;
        // Ordering
        if (isset($iSortCol_0)) {
            //            echo $iSortingCols;
            $ordering = " user order";

            for ($i = 0; $i < intval($iSortingCols); $i++) {
                $iSortCol = $this->input->get_post('iSortCol_' . $i, true);
                $bSortable = $this->input->get_post('bSortable_' . intval($iSortCol), true);
                $sSortDir = $this->input->get_post('sSortDir_' . $i, true);

                if ($bSortable == 'true') {
                    $this->db->order_by($aColumns[intval($this->db->escape_str($iSortCol))], $this->db->escape_str($sSortDir));
                    $defaultOrder = false;
                }
            }
        } else {
            $ordering = "default order ";

            $this->db->order_by('sm.updated_at', 'DESC');
            $this->db->order_by('sm.status_id', 'ASC');
        }
        if ($defaultOrder) {
            $ordering = "default order 1 ";

            $this->db->order_by('sm.updated_at', 'DESC');
            $this->db->order_by('sm.status_id', 'ASC');
        }

        $this->db->where('sm.is_delete', '0');
        if (isset($sSearch) && !empty($sSearch)) {
            $this->db->group_start();
            foreach ($aColumns as $key => $column) {
                if ($column == "sm.created") {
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



        $this->db->select(
            'sm.stock_reference_no,
            sm.id as stock_master_id,
            /*locations.name as location_name,*/
            c.client_code as client_name,
            CONCAT_WS(" ", cp.name,cp.strength, u.short_name) as product_name,
            sm.batch_no,
            sm.pack_size,
            sm.add_note,
            sm.print_unit_label,
            sm.print_pallet_label,
            sm.actual_expiry,
            DATE_FORMAT(sm.expiry_date,"%d-%b-%Y") as expiry_date,

            FORMAT(SUM(sm.no_of_boxes),0) as total_no_of_boxes,
            FORMAT(sm.no_unit_per_box,0) as no_unit_per_box,
            FORMAT(sm.boxes_per_pallet,0) as boxes_per_pallet,
            FORMAT(SUM(sm.total_units),0) as total_units,
            FORMAT(SUM(sm.available_quantity),0) as total_available_units,
            FORMAT(SUM(sm.total_pallets),0) as total_pallets,

            FORMAT(SUM(sm.rejected_stock),0) as total_rejected_stock,
            FORMAT(SUM(sm.recalled_stock),0) as total_recalled_stock,
            FORMAT(SUM(sm.shipped_stock),0) as total_shipped_stock,
            FORMAT(SUM(sm.discarded_stock),0) as total_discarded_stock,
            FORMAT(SUM(sm.returned_stock),0) as total_returned_stock,
            FORMAT(SUM(sm.lost_stock),0) as total_lost_stock,

            s.name as status_name,
            s.display_name as status_display_name,
            s.color as status_color,
            s.font_color as status_font_color,
            CONCAT_WS(" ", user.username,  DATE_FORMAT(sm.created_at,"%d-%b-%Y")) as created_by',
            FALSE
        );

        // $this->db->from('arc_inventories a');
        $this->db->from('stock_master sm');
        $this->db->join('client_products cp', 'sm.product_id = cp.id', 'left');
        // $this->db->join('stock_transactions st', 'st.stock_master_id =  sm.id');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'sm.status_id = s.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('users user', 'user.id = sm.created_by', 'left');
        // $this->db->join('locations', 'locations.id = st.location_id');

        if ($status_id > 0) {
            $this->db->where('sm.status_id', $status_id);
        }
        if ($product_id != 0) {
            $this->db->where('sm.product_id', $product_id);
        }
        if ($client_id != 0) {
            $this->db->where('c.id', $client_id);
        }
        if ($locations != "") {
            $this->db->join('stock_transactions st', 'st.stock_master_id =  sm.id');
            $this->db->join('locations', 'locations.id = st.location_id');
            $locations = explode(",", $locations);
            $this->db->where_in('locations.id', $locations);
        }

        $this->db->where('sm.is_delete', 0);
        $this->db->where('cp.is_delete', 0);
        $this->db->where('c.is_delete', 0);
        $this->db->where('s.is_delete', 0);
        $this->db->where('u.is_delete', 0);
        $this->db->where('user.is_delete', 0);

        // $this->db->group_by(['sm.batch_no', 'sm.pack_size,'sm.expiry_date', 'sm.product_id', 'sm.status_id', 'sm.no_unit_per_box']);
        // $this->db->group_by(['st.stock_master_id', 'sm.id']);
        $this->db->group_by(['sm.id']);

        // $rResult = $this->db->get();
        $rResultArray = $this->db->get()->result_array();
        $query = $this->db->last_query();

        $total_records = $this->get_grouped_stock_count($product_id, $status_id, $locations, $sSearch, 0);
        $query1 = $this->get_grouped_stock_count($product_id, $status_id, $locations, $sSearch, 1);

        $query = str_replace("\n", " ", $query);
        $query = str_replace('"', "'", $query);

        $query1 = str_replace("\n", " ", $query1);
        $query1 = str_replace('"', "'", $query1);

        if (count($rResultArray) > 0) {
            foreach ($rResultArray as $resKey => $result) {
                // unset($rResultArray[$resKey]['stock_master_id']);

                $addNote = "";
                if ($result['add_note'] != "") {
                    $rResultArray[$resKey]['product_name'] = "<label class='label_gray'>" . $rResultArray[$resKey]['product_name'] . "</label>";
                    $addNote = "<sup> N</sup>";
                }

                $statusInfo = "<label class='nowrap' style='background-color:" . $result['status_color'] . "; color:" . $result['status_font_color'] . ";padding: 8px;border-radius: 25px;'>" . $result['status_display_name'] . " $addNote </label>";

                $rResultArray[$resKey]['status_name'] = $statusInfo;
                $action = "";
                $encoded = strtr($this->encryption->encrypt($result['stock_master_id']), '+/=', '-_,');
                $total_available_units = $result['total_available_units'];
                $stock_reference_no = $result['stock_reference_no'];


                if ($permissions->view_rec === '1') {
                    $action .= "<a href='" . site_url() . "/ProductStock/view_stock/" . $encoded . "' class='btn btn-warning view_stock'>View Stock</a>";
                }


                if ($result['status_name'] == "Hold") {


                    if ($permissions->edit_rec === '1') {
                        $action .= "<a href='" . site_url() . "/ProductStock/edit_stock/" . $encoded . "' class='btn btn-info edit_stock'>Edit Stock</a>";
                    }

                    if ($permissions->quarantine_stock === '1' && $result['total_available_units'] > 0) {
                        $action .= "<a href='#' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-quarantine quarantine_stock'>Quarantine Stock</a>";
                    }
                } elseif ($result['status_name'] == "Quarantine") {

if ($permissions->edit_rec === '1') {
                        $action .= "<a href='" . site_url() . "/ProductStock/edit_stock/" . $encoded . "' class='btn btn-info edit_stock'>Edit Stock</a>";
                    }
                    if (
                        ($permissions->print_unit_label === '1' && ($result['print_unit_label'] === '0'))
                        // 
                    ) {
                        $action .= "<a target='_blank' href='" . site_url() . "/generate_barcode/generate_barcode_print/" . $encoded . "/1/stock_unit' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-print-unit print_unit_label'>Print Unit Label</a>";
                    }

                    if (
                        ($permissions->print_pallet_label === '1' && ($result['print_pallet_label'] === '0'))
                        // 
                    ) {
                        $action .= "<a target='_blank' href='" . site_url() . "/generate_barcode/generate_barcode_print/" . $encoded . "/1/stock_pallets' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-print-pallet print_pallet_label'>Print Pallet Label</a>";
                    }

                    if ($permissions->quarantine_stock === '1' && $result['total_available_units'] > 0) {
                        $action .= "<a href='#' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-hold hold_stock'>Hold Stock</a>";
                    }

                    if ($permissions->approve_stock === '1' && $result['total_available_units'] > 0) {
                        $action .= "<a href='#' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-approve approve_stock'>Approve Stock</a>";
                    }
                    if ($permissions->reject_stock === '1' && $result['total_available_units'] > 0) {
                        $action .= "<a href='#' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-reject reject_stock'>Reject Stock</a>";
                    }
                } elseif ($result['status_name'] == "Approved") {
                    if ($permissions->release_stock === '1' && $result['total_available_units'] > 0) {
                        $action .= "<a href='#' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-release release_stock'>Release Stock</a>";
                    }
                    if ($permissions->reject_stock === '1' && $result['total_available_units'] > 0) {
                        $action .= "<a href='#' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-reject reject_stock'>Reject Stock</a>";
                    }
                } elseif ($result['status_name'] == "Rejected") {
                    if ($permissions->reject_stock === '1' && $result['total_available_units'] > 0) {
                        $action .= "<a href='#' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-release discard_stock'>Discard Stock</a>";
                    }
                } elseif ($result['status_name'] == "Released") {
					if ($permissions->edit_rec === '1') {
                        $action .= "<a href='" . site_url() . "/ProductStock/edit_stock/" . $encoded . "' class='btn btn-info edit_stock'>Edit Stock</a>";
                    }
					 if (
                        ($permissions->print_unit_label === '1' && ($result['print_unit_label'] === '0'))
                        // 
                    ) {
                        $action .= "<a target='_blank' href='" . site_url() . "/generate_barcode/generate_barcode_print/" . $encoded . "/1/stock_unit' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-print-unit print_unit_label'>Print Unit Label</a>";
                    }

                    if (
                        ($permissions->print_pallet_label === '1' && ($result['print_pallet_label'] === '0'))
                        // 
                    ) {
                        $action .= "<a target='_blank' href='" . site_url() . "/generate_barcode/generate_barcode_print/" . $encoded . "/1/stock_pallets' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-print-pallet print_pallet_label'>Print Pallet Label</a>";
                    }
                    if ($permissions->ship_stock === '1' && $result['total_available_units'] > 0) {
                        $action .= "<a href='" . site_url('ProductStock/ship_stock/' . $encoded) . "' data-id='" . $encoded . "' class='btn btn-ship ship_stock'>Ship Stock</a>";
                    }
                    if ($permissions->reject_stock === '1' && $result['total_available_units'] > 0) {
                        $action .= "<a href='#' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-reject reject_stock'>Reject Stock</a>";
                    }
                } elseif ($result['status_name'] == "Recall") {
                    if ($permissions->approve_stock === '1') {
                        $action .= "<a href='#' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-approve approve_stock'>Approve Stock</a>";
                    }
                    if ($permissions->reject_stock === '1' && $result['total_available_units'] > 0) {

                        $action .= "<a href='#' data-qty='" . $total_available_units . "' data-ref-no='" . $stock_reference_no . "' data-id='" . $encoded . "' class='btn btn-reject reject_stock'>Reject Stock</a>";
                    }
                } elseif ($result['status_name'] == "Discarded") {
                } elseif ($result['status_name'] == "Lost") {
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
            'ordering' => $ordering,
        );

        echo json_encode($output);
        // $rResult->free_result();
    }

    // get stock master by id
    public function get_stock_by_id($stock_id)
    {
        $this->db->select('*');
        $this->db->from('stock_master sm');
        $this->db->where('sm.is_delete', 0); // not deleted
        $this->db->where('sm.id', $stock_id); // not deleted
        return $this->db->get()->row();
    }
    // get stock master by reference no
    public function get_stock_by_reference_no($stock_reference_no)
    {
        $this->db->select('*');
        $this->db->from('stock_master sm');
        $this->db->where('sm.is_delete', 0); // not deleted
        $this->db->where('sm.stock_reference_no', $stock_reference_no); // reference no
        return $this->db->get()->row();
    }
    // get stock master by id
    public function get_stock_transaction_by_id($stock_transaction_id)
    {

        $this->db->save_queries = true;
        $this->db->select('st.*,ap.name as client_name');
        $this->db->from('stock_transactions st');
        $this->db->join('arc_partners ap', 'st.vendor_id = ap.id', 'left');
        $this->db->where('st.is_delete', 0); // not deleted
        $this->db->where('st.id', $stock_transaction_id); // not deleted        
        $return = $this->db->get()->row();
        // return $this->db->last_query();
        return $return;
    }

    public function get_view_edit_stock($stock_id)
    {
        // cp.name as product_name,
        $this->db->select('
            sm.*,
            sm.id as stock_master_id,
            st.location_id,
            GROUP_CONCAT(st.location_id SEPARATOR ", ") as selected_locations
        ');
        $this->db->from('stock_master sm');
        $this->db->join('client_products cp', 'sm.product_id = cp.id', 'left');
        $this->db->join('stock_transactions st', 'st.stock_master_id = sm.id', 'left');
        $this->db->join('locations', 'locations.id = st.location_id', 'left');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'sm.status_id = s.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('users user', 'user.id = sm.created_by', 'left');
        // $this->db->group_by(['sm.batch_no','sm.pack_size, 'sm.expiry_date', 'sm.product_id', 'sm.status_id', 'sm.no_unit_per_box']);
        $this->db->group_by(['sm.id']);


        $this->db->where('sm.id', $stock_id);
        $this->db->where('sm.is_delete', 0);
        $this->db->where('st.is_delete', 0);
        // $this->db->where('locations.is_delete', 0);
        $this->db->where('c.is_delete', 0);
        $this->db->where('s.is_delete', 0);
        $this->db->where('u.is_delete', 0);
        $this->db->where('user.is_delete', 0);
        return $this->db->get()->result();
    }
    public function get_stock_history($stock_id)
    {
        $this->db->save_queries = true;
        // cp.name as product_name,
        $this->db->select('
        sm.stock_reference_no,
        sm.id as stock_master_id,        
        st.id as stock_transaction_id,        
        DATE_FORMAT(sm.expiry_date,"%d-%b-%Y") as expiry_date,
        DATE_FORMAT(st.transaction_date,"%d-%b-%Y") as transaction_date,        
        st.no_of_boxes as total_no_of_boxes,
        st.no_unit_per_box as no_unit_per_box,
        st.boxes_per_pallet as boxes_per_pallet,
        FORMAT(SUM(st.total_units),0) as total_units,
        s.name as status_name,
        st.pack_size,
        st.transaction_type,
        ap.name as vendor_name,
        ap.partner_code as vendor_code,        
        st.transport_name,
        st.transport_contact_info,        
        st.out_note,        
        locations.name as location_name,        
        CONCAT_WS(" ", user.username,  DATE_FORMAT(st.created_at,"%d-%b-%Y")) as created_by,
        st.created_at,
        DATE_FORMAT(st.created_at,"%d-%b-%Y %H:%i:%S") as created_at_print
    ');
        $this->db->from('stock_master sm');
        $this->db->join('client_products cp', 'sm.product_id = cp.id', 'left');
        $this->db->join('stock_transactions st', 'st.stock_master_id = sm.id', 'left');
        $this->db->join('arc_partners ap', 'st.vendor_id = ap.id', 'left');
        $this->db->join('locations', 'locations.id = st.location_id', 'left');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'sm.status_id = s.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('users user', 'user.id = sm.created_by', 'left');
        // $this->db->group_by(['sm.batch_no','sm.pack_size, 'sm.expiry_date', 'sm.product_id', 'sm.status_id', 'sm.no_unit_per_box']);
        // $this->db->group_by(['sm.id']);
        $this->db->group_by(['st.transaction_date', 'st.created_at', 'st.status_id']);

        $this->db->order_by('st.created_at', 'ASC');
        $this->db->where('sm.id', $stock_id);
        $this->db->where('cp.is_delete', 0);
        $this->db->where('st.is_delete', 0);
        // $this->db->where('ap.is_delete', 0);
        // $this->db->where('locations.is_delete', 0);
        $this->db->where('c.is_delete', 0);
        $this->db->where('s.is_delete', 0);
        $this->db->where('u.is_delete', 0);
        $this->db->where('user.is_delete', 0);
        $return = $this->db->get()->result();
        // echo $this->db->last_query();
        return $return;
    }
    public function get_complete_stock_info_by_id($stock_id)
    {
        // cp.name as product_name,
        $this->db->select('
            sm.stock_reference_no,
            sm.id as stock_master_id,
            c.client_code as client_name,
            CONCAT_WS(" ", cp.name,cp.strength, u.short_name) as product_name,
            sm.batch_no,
            sm.pack_size,
            sm.add_note,
            sm.actual_expiry,
            DATE_FORMAT(sm.expiry_date,"%d-%b-%Y") as expiry_date,
            sm.no_of_boxes as total_no_of_boxes,
            no_unit_per_box as no_unit_per_box,
            sm.boxes_per_pallet as boxes_per_pallet,
            sm.total_units as total_units,
            sm.available_quantity as total_available_units,
            sm.total_pallets as total_pallets,
            s.name as status_name,
            CONCAT_WS(" ", user.username,  DATE_FORMAT(sm.created_at,"%d-%b-%Y")) as created_by
        ');
        $this->db->from('stock_master sm');
        $this->db->join('client_products cp', 'sm.product_id = cp.id', 'left');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'sm.status_id = s.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('users user', 'user.id = sm.created_by', 'left');
        // $this->db->group_by(['sm.batch_no','sm.pack_size', 'sm.expiry_date', 'sm.product_id', 'sm.status_id', 'sm.no_unit_per_box']);
        $this->db->group_by(['sm.id']);


        $this->db->where('sm.id', $stock_id);
        $this->db->where('sm.is_delete', 0);
        $this->db->where('cp.is_delete', 0);
        $this->db->where('c.is_delete', 0);
        $this->db->where('s.is_delete', 0);
        $this->db->where('u.is_delete', 0);
        $this->db->where('user.is_delete', 0);
        return $this->db->get()->row();
    }
    public function get_complete_stock_info_by_id_with_transactions($stock_id)
    {
        // cp.name as product_name,
        $this->db->select('
            sm.stock_reference_no,
            sm.id as stock_master_id,
            c.client_code as client_name,
            CONCAT_WS(" ", cp.name,cp.strength, u.short_name) as product_name,
            sm.batch_no,
            sm.pack_size as master_pack_size,
            st.pack_size,
            sm.add_note,
            sm.actual_expiry,
            DATE_FORMAT(sm.expiry_date,"%d-%b-%Y") as expiry_date,
            sm.no_of_boxes as total_no_of_boxes,
            sm.no_unit_per_box as no_unit_per_box,
            sm.boxes_per_pallet as boxes_per_pallet,
            sm.total_units as total_units,
            sm.available_quantity as total_available_units,
            sm.total_pallets as total_pallets,
            s.name as status_name,
            locations.name as location_name,
            CONCAT_WS(" ", user.username,  DATE_FORMAT(sm.created_at,"%d-%b-%Y")) as created_by
        ');
        $this->db->from('stock_master sm');
        $this->db->join('client_products cp', 'sm.product_id = cp.id', 'left');
        $this->db->join('stock_transactions st', 'st.stock_master_id = sm.id', 'left');
        $this->db->join('locations', 'locations.id = st.location_id', 'left');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'sm.status_id = s.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('users user', 'user.id = sm.created_by', 'left');
        // $this->db->group_by(['sm.batch_no','sm.pack_size, 'sm.expiry_date', 'sm.product_id', 'sm.status_id', 'sm.no_unit_per_box']);
        // $this->db->group_by(['sm.id']);


        $this->db->where('sm.id', $stock_id);
        $this->db->where('sm.is_delete', 0);
        $this->db->where('st.is_delete', 0);
        // $this->db->where('locations.is_delete', 0);
        $this->db->where('c.is_delete', 0);
        $this->db->where('s.is_delete', 0);
        $this->db->where('u.is_delete', 0);
        $this->db->where('user.is_delete', 0);
        return $this->db->get()->result();
    }
    public function update_stock_status($stock_id, $data)
    {
        $this->db->where('id', $stock_id);
        $this->db->update('stock_master', $data);
    }
    public function update_stock_transaction_status($stock_id, $data)
    {
        $this->db->where('stock_master_id', $stock_id);
        $this->db->where('transaction_type', 'in');
        $this->db->update('stock_transactions', $data);
    }

    public function in_stock($stock, $locations)
    {
        $this->db->trans_start();

        // Insert stock data


        $this->db->insert('stock_master', $stock);
        $stock_id = $this->db->insert_id();

        $year = date("Y");
        $this->Document_records_model->update_ref_num_yearwise(STOCK_SERIES, $year);

        $total_units = $stock['total_units'];

        $created_by = $this->session->userdata('id');
        $updated_by = $this->session->userdata('id');
        $created_at = date('Y-m-d H:i:s');
        $updated_at = date('Y-m-d H:i:s');

        if ($this->session->userdata('id') == 1) {
            $created_at = date("Y-m-d", strtotime($this->input->post('transaction_date'))) . " " . date("H:i:s");
            $updated_at = date("Y-m-d", strtotime($this->input->post('transaction_date'))) . " " . date("H:i:s");;
        }

        // Associate locations
        $location_data = [];
        foreach ($locations as $location_id) {

            $local_units = ($stock['no_unit_per_box'] * $stock['boxes_per_pallet']);
            if (($total_units - $local_units) > 0) {
                $total_units = $total_units - $local_units;
            } else {
                $local_units = $total_units;
            }

            $stock_transactions_data[] = [
                'transaction_date' => $stock['transaction_date'],
                'stock_master_id' => $stock_id,
                'location_id' => $location_id,
                'transaction_type' => 'in',
                'pack_size' => $stock['pack_size'],
                'no_of_boxes' => $stock['no_of_boxes'],
                'no_unit_per_box' => $stock['no_unit_per_box'],
                'boxes_per_pallet' => $stock['boxes_per_pallet'],
                'total_units' => $local_units,
                'total_pallets' => 1,
                'created_by' => $created_by,
                'created_at' => $created_at,
                'updated_by' => $updated_by,
                'updated_at' => $updated_at,
            ];
        }

        $this->db->insert_batch('stock_transactions', $stock_transactions_data);

        // Mark locations as occupied
        $this->db->where_in('id', $locations);
        $this->db->update('locations', [
            'is_occupied' => 1,
            'updated' => date('Y-m-d H:i:s')
        ]);


        $this->db->trans_complete();

        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $stock['stock_reference_no'] . ' created.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->enter_comment($comment);

        return $this->db->trans_status();
    }

    public function update_in_stock($stock, $stock_id, $edit_reason, $locations, $old_locations)
    {
        $this->db->trans_start();

        // Insert stock data


        $this->db->where('id', $stock_id);
        $this->db->update('stock_master', $stock);


        $total_units = $stock['total_units'];
        // foreach ($old_locations as $old_location_id) {

        // }

        $this->db->where_in('id', $old_locations);
        $this->db->update('locations', [
            'is_occupied' => 0,

            'updated' => date('Y-m-d H:i:s')
        ]);



        $this->db->where('stock_master_id', $stock_id);
        $this->db->where_in('location_id', $old_locations);
        $this->db->update('stock_transactions', [
            'is_delete' => 1,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
            'deleted_by' => $this->session->userdata('id'),
            'deleted_at' => date('Y-m-d H:i:s'),
        ]);


        $created_by = $this->session->userdata('id');
        $updated_by = $this->session->userdata('id');
        $created_at = date('Y-m-d H:i:s');
        $updated_at = date('Y-m-d H:i:s');

        if ($this->session->userdata('id') == 1) {
            $created_at = date("Y-m-d", strtotime($this->input->post('transaction_date'))) . " " . date("H:i:s");
            $updated_at = date("Y-m-d", strtotime($this->input->post('transaction_date'))) . " " . date("H:i:s");;
        }


        // Associate locations
        $location_data = [];
        foreach ($locations as $location_id) {

            $local_units = ($stock['no_unit_per_box'] * $stock['boxes_per_pallet']);
            if (($total_units - $local_units) > 0) {
                $total_units = $total_units - $local_units;
            } else {
                $local_units = $total_units;
            }

            $stock_transactions_data[] = [
                'transaction_date' => $stock['transaction_date'],
                'stock_master_id' => $stock_id,
                'location_id' => $location_id,
                'transaction_type' => 'in',
                'pack_size' => $stock['pack_size'],
                'no_of_boxes' => $stock['no_of_boxes'],
                'no_unit_per_box' => $stock['no_unit_per_box'],
                'boxes_per_pallet' => $stock['boxes_per_pallet'],
                'total_units' => $local_units,
                'total_pallets' => 1,
                'created_by' => $created_by,
                'created_at' => $created_at,
                'updated_by' => $updated_by,
                'updated_at' => $updated_at,
            ];
        }

        $this->db->insert_batch('stock_transactions', $stock_transactions_data);

        // Mark locations as occupied
        $this->db->where_in('id', $locations);
        $this->db->update('locations', [
            'is_occupied' => 1,

            'updated' => date('Y-m-d H:i:s')
        ]);

        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'comment' => $edit_reason,
            'activity' => $stock['stock_reference_no'] . ' updated.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->enter_comment($comment);

        $this->db->trans_complete();



        return $this->db->trans_status();
    }
    // Remove stock
    public function out_stock($stock_id, $stock_reference_no, $out_note, $quantity, $stockTransaction, $client_name, $available_quantity)
    {
        $this->db->trans_start();


        // echo $available_quantity . "..." . $quantity . "<br />";
        // echo $remainingQty = $available_quantity - $quantity;

        // return;

        // Deduct stock quantity
        $this->db->set('available_quantity', 'available_quantity - ' . (int) $quantity, FALSE);
        $this->db->set('shipped_stock', 'shipped_stock + ' . (int) $quantity, FALSE);
        $this->db->set('updated_by', $this->session->userdata('id'));
        $this->db->set('updated_by', $this->session->userdata('id'));
        $this->db->set('updated_at', date('Y-m-d H:i:s'));
        $this->db->where('id', $stock_id);
        $this->db->update('stock_master');

        if (((int) $available_quantity - (int) $quantity) <= 0) {

            $this->db->set('status_id', $stockTransaction['status_id']);
            $this->db->set('updated_by', $this->session->userdata('id'));
            $this->db->set('updated_at', date('Y-m-d H:i:s'));
            $this->db->where('id', $stock_id);
            $this->db->update('stock_master');
        }


        $this->db->select('*');
        $this->db->from('stock_transactions st');
        $this->db->where('st.stock_master_id', $stock_id);
        $this->db->where('st.is_delete', 0); // not deleted
        $this->db->where('st.location_id IS NOT NULL'); // not null
        // $this->db->where('st.status_id', 7);
        $transactions = $this->db->get();
        foreach ($transactions->result() as $transaction) {
            // echo "<pre>" . print_r($transaction, true) . "</pre>";

            // echo "Update locations set is_occupied = 0, updated_by = " . $transaction->created_by . ", updated_at = '" . date('Y-m-d H:i:s') . "' where id = " . $transaction->location_id . ";<br>";

            $this->db->trans_start();

            $data = array(
                'is_occupied' => 0,
                'updated_by' => $transaction->created_by,
                'updated' => date('Y-m-d H:i:s')
            );

            $this->db->where('id', $transaction->location_id);
            $this->db->update('locations', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                // echo "Transaction failed<br>";
            } else {
                // echo "Location updated successfully<br>";
            }
        }


        // // Record transaction
        $this->db->insert('stock_transactions', $stockTransaction);


        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'comment' => $out_note,
            'activity' => $stock_reference_no . " stock qty: " . $quantity . ' sent to ' . $client_name . ' transport/logistics provided by: ' . $stockTransaction['transport_name'] . ' - ' . $stockTransaction['transport_contact_info'] . '.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->enter_comment($comment);

        $this->db->trans_complete();
        return $this->db->trans_status();
    }



    // Get all locations
    public function get_all_locations()
    {
        $this->db->select('id, name');
        $this->db->from('locations');
        // $this->db->where('is_occupied', 0); // Free locations
        $this->db->where('is_delete', 0); // not deleted
        return $this->db->get()->result();
    }

    public function get_specific_locations($ids)
    {
        $ids = explode(",", $ids);
        $this->db->select('id, name');
        $this->db->from('locations');
        $this->db->where_in('id', $ids);
        // $this->db->where('is_occupied', 0); // Free locations
        $this->db->where('is_delete', 0); // not deleted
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
        $this->db->select('sm.*, lm.name as location_name');
        $this->db->from('stock_master sm');
        $this->db->join('stock_transactions st', 'sm.id = st.stock_master_id');
        $this->db->join('locations lm', 'st.location_id = lm.id');
        $this->db->where('sm.status_id', ("SELECT id FROM status WHERE upper(name) = 'APPROVED'"));
        $this->db->where('sm.is_delete', 0); // not deleted
        $this->db->where('st.is_delete', 0); // not deleted
        $this->db->where('lm.is_delete', 0); // not deleted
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
        $this->db->where('u.is_delete', '0'); // not deleted
        $this->db->where('ct.is_delete', '0'); // not deleted
        $this->db->where('ct.status', '1'); // active client
        $this->db->order_by('mt.prefix', 'ASC');
        return $this->db->get()->result();
    }
    function get_client_vendors($material_type_id = "", $client_id = "")
    {
        $this->db->select('*');
        $this->db->from('arc_partners cp');
        $this->db->where('cp.status', 1);
        $this->db->where('cp.is_delete', '0'); // not deleted            
        $this->db->order_by('name', 'ASC');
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
        $this->db->where('u.is_delete', '0'); // not deleted
        $this->db->order_by('mt.prefix', 'ASC');
        return $this->db->get()->result();
    }


    // public function get_grouped_stock_data($product_id = null, $status_id = null, $limit = null, $offset = null, $search = null, $columns = [])
    // {
    //     // cp.name as product_name,
    //     // $this->db->select('
    //     //     sm.stock_reference_no,
    //     //     sm.id as stock_master_id,
    //     //     c.client_code as client_name,
    //     //     CONCAT_WS(" ", cp.name,cp.strength, u.short_name) as product_name,
    //     //     sm.batch_no,
    //     //     sm.pack_size,
    //     //     sm.add_note,
    //     //     sm.actual_expiry,
    //     //     DATE_FORMAT(sm.expiry_date,"%d-%b-%Y") as expiry_date,
    //     //     FORMAT(SUM(sm.no_of_boxes),0) as total_no_of_boxes,
    //     //     FORMAT(sm.no_unit_per_box,0) as no_unit_per_box,
    //     //     FORMAT(sm.boxes_per_pallet,0) as boxes_per_pallet,
    //     //     FORMAT(SUM(sm.total_units),0) as total_units,
    //     //     FORMAT(SUM(sm.available_quantity),0) as total_available_units,
    //     //     FORMAT(SUM(sm.total_pallets),0) as total_pallets,
    //     //     s.name as status_name,
    //     //     CONCAT_WS(" ", user.username,  DATE_FORMAT(sm.created_at,"%d-%b-%Y")) as created_by
    //     // ');

    //     $this->db->select(
    //         'sm.stock_reference_no,
    //         sm.id as stock_master_id,
    //         c.client_code as client_name,
    //         CONCAT_WS(" ", cp.name,cp.strength, u.short_name) as product_name,
    //         sm.batch_no,
    //         sm.pack_size,
    //         sm.add_note,
    //         sm.print_unit_label,
    //         sm.print_pallet_label,
    //         sm.actual_expiry,
    //         DATE_FORMAT(sm.expiry_date,"%d-%b-%Y") as expiry_date,

    //         FORMAT(SUM(sm.no_of_boxes),0) as total_no_of_boxes,
    //         FORMAT(sm.no_unit_per_box,0) as no_unit_per_box,
    //         FORMAT(sm.boxes_per_pallet,0) as boxes_per_pallet,
    //         FORMAT(SUM(sm.total_units),0) as total_units,
    //         FORMAT(SUM(sm.available_quantity),0) as total_available_units,
    //         FORMAT(SUM(sm.total_pallets),0) as total_pallets,

    //         FORMAT(SUM(sm.rejected_stock),0) as total_rejected_stock,
    //         FORMAT(SUM(sm.recalled_stock),0) as total_recalled_stock,
    //         FORMAT(SUM(sm.shipped_stock),0) as total_shipped_stock,
    //         FORMAT(SUM(sm.discarded_stock),0) as total_discarded_stock,
    //         FORMAT(SUM(sm.returned_stock),0) as total_returned_stock,
    //         FORMAT(SUM(sm.lost_stock),0) as total_lost_stock,

    //         s.name as status_name,
    //         s.display_name as status_display_name,
    //         s.color as status_color,
    //         s.font_color as status_font_color,
    //         CONCAT_WS(" ", user.username,  DATE_FORMAT(sm.created_at,"%d-%b-%Y")) as created_by',
    //         FALSE
    //     );
    //     $this->db->from('stock_master sm');
    //     // $this->db->join('client_products cp', 'sm.product_id = cp.id');
    //     // $this->db->join('clients c', 'cp.client_id = c.id', 'left');
    //     // $this->db->join('status_masters s', 'sm.status_id = s.id');
    //     // $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');

    //     $this->db->join('client_products cp', 'sm.product_id = cp.id', 'left');
    //     $this->db->join('clients c', 'cp.client_id = c.id', 'left');
    //     $this->db->join('status_masters s', 'sm.status_id = s.id', 'left');
    //     $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
    //     $this->db->join('users user', 'user.id = sm.created_by', 'left');

    //     // $this->db->group_by(['sm.batch_no','sm.pack_size', 'sm.expiry_date', 'sm.product_id', 'sm.status_id', 'sm.no_unit_per_box']);
    //     $this->db->group_by(['sm.id']);

    //     if ($product_id) {
    //         $this->db->where('sm.product_id', $product_id);
    //     }

    //     if ($status_id) {
    //         $this->db->where('sm.status_id', $status_id);
    //     }

    //     if ($search) {
    //         $this->db->group_start();
    //         $this->db->like('cp.name', $search);
    //         $this->db->or_like('sm.batch_no', $search);
    //         $this->db->or_like('s.name', $search);
    //         $this->db->group_end();
    //     }

    //     if ($limit !== null && $offset !== null) {
    //         $this->db->limit($limit, $offset);
    //     }

    //     $this->db->order_by('sm.expiry_date', 'ASC');
    //     return $this->db->get()->result_array();
    // }


    public function get_grouped_stock_count($product_id = null, $status_id = null, $locations = null, $search = null, $print_query = 0)
    {
        $this->db->save_queries = true;
        /*  $this->db->select('count(*) as count');
        $this->db->from('stock_master sm');
        $this->db->join('client_products cp', 'sm.product_id = cp.id');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'sm.status_id = s.id');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');*/
        // $this->db->group_by(['sm.batch_no','sm.pack_size', 'sm.expiry_date', 'sm.product_id', 'sm.status_id', 'sm.no_unit_per_box']);

        $this->db->select('count(*) as count');
        $this->db->from('stock_master sm');
        $this->db->join('client_products cp', 'sm.product_id = cp.id', 'left');
        // $this->db->join('stock_transactions st', 'st.stock_master_id =  sm.id');
        $this->db->join('clients c', 'cp.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'sm.status_id = s.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('users user', 'user.id = sm.created_by', 'left');
        // $this->db->join('locations', 'locations.id = st.location_id');

        if ($status_id > 0) {
            $this->db->where('sm.status_id', $status_id);
        }
        if ($product_id != 0) {
            $this->db->where('sm.product_id', $product_id);
        }
        if ($locations != 0) {
            // $this->db->where_in('st.location_id', $locations);
        }
        $this->db->where('sm.is_delete', 0);
        $this->db->where('cp.is_delete', 0);
        $this->db->where('c.is_delete', 0);
        $this->db->where('s.is_delete', 0);
        $this->db->where('u.is_delete', 0);
        $this->db->where('user.is_delete', 0);


        // $this->db->group_by(['sm.batch_no', 'sm.pack_size,'sm.expiry_date', 'sm.product_id', 'sm.status_id', 'sm.no_unit_per_box']);
        // $this->db->group_by(['st.stock_master_id', 'sm.id']);
        $this->db->group_by(['sm.id']);

        if ($search) {
            $this->db->group_start();
            $this->db->like('cp.name', $search);
            $this->db->or_like('sm.batch_no', $search);
            $this->db->or_like('s.name', $search);
            // $this->db->or_like('st.location_id', $search);
            $this->db->group_end();
        }


        $this->db->order_by('sm.expiry_date', 'ASC');
        $result = $this->db->get()->num_rows();
        if ($print_query) {
            // return $query = ($result ? $result->count + 1 : 0) . "..." . $this->db->last_query();
            return $query = ($result ? $result : 0) . "..." . $this->db->last_query();
        }
        // return $result ? $result->count + 1 : 0;
        return $result;
    }

    public function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }
    public function release_location_from_transaction($stock_id)
    {
        $this->db->select('*');
        $this->db->from('stock_master sm');
        $this->db->where('sm.is_delete', 0); // not deleted
        $this->db->where('sm.id', $stock_id); // stock id
        $master_stock = $this->db->get()->row();

        if ($master_stock) {
            $this->db->select('*');
            $this->db->from('stock_transactions st');
            $this->db->where('st.is_delete', 0); // not deleted
            $this->db->where('st.stock_master_id', $stock_id); // not stock_master_id
            $transaction_stock = $this->db->get()->result();
            foreach ($transaction_stock as $transaction) {
                $this->db->where('id', $transaction->location_id);
                $this->db->update('locations', [
                    'is_occupied' => 0,
                    'updated' => date('Y-m-d H:i:s')
                ]);
            }
        }
    }


    /**
     * Get stock master ID by reference number and batch number
     *
     * @param string $refNo
     * @param string $batchNo
     * @return int|null
     */
    public function get_stock_master_id($refNo = "", $batchNo = "")
    {
        $this->db->save_queries = true;

        $this->db->select('id')
            ->from('stock_master');

        if ($refNo != "") {
            $this->db->where('stock_reference_no', $refNo);
        }
        if ($batchNo != "") {
            $this->db->where('batch_no', $batchNo);
        }
        // ->where('stock_reference_no', $refNo)
        // ->where('batch_no', $batchNo);

        $query = $this->db->get();


        // return null;

        if ($query->num_rows() > 0) {
            return $query->row()->id;
        } else {
            // return $this->db->last_query();
        }

        // Log if stock master not found
        log_message('warning', "Stock master not found: Ref No - $refNo, Batch No - $batchNo");
        return null;
    }

    public function update_location($conditions, $updateData)
    {

        // echo "<pre>".print_r($updateData)."</pre>";
        // echo "<pre>".print_r($conditions)."</pre>";
        // Add default update fields
        /*$updateData['updated_at'] = date('Y-m-d H:i:s');
        $updateData['updated_by'] = $this->session->userdata('user_id') ?? 1;

        // Update the stock transaction
        $this->db->where($conditions);
        $result = $this->db->update('stock_transactions', $updateData);*/

        log_message('info', 'Stock transaction location updated: update stock_transaction set location_id = ' . $updateData['location_id'] . ' where stock_master_id=' . $conditions['stock_master_id'] . ' and location_id = ' . $conditions['location_id']);

        return true;

        // Log the update
        if ($result) {
            log_message('info', 'Stock transaction location updated: ' . json_encode($conditions));
        } else {
            log_message('warning', 'Failed to update stock transaction location: ' . json_encode($conditions));
        }

        return $result;
    }
}
