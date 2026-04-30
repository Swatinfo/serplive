<?php

class Client_specification_model extends CI_Model
{

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'client_specification');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_data()
    {

        $this->db->save_queries = true;

        $permissions = $this->get_permissions($this->session->userdata('id'));
        $aColumns = array('csm.specification_id',
            'CONCAT_WS(cp.id, cp.name,cp.strength, u.short_name)',
            'CONCAT_WS(c.id, c.client_code, c.name)',
            'csm.client_specific_reference_no',
            'csm.client_method_reference_no',
            'csm.arc_specific_reference_no',
            'csm.arc_method_reference_no',
            'CONCAT_WS(user.username, csm.created_by)',
        );
        $iDisplayStart = $this->input->get_post('iDisplayStart', true);
        $iDisplayLength = $this->input->get_post('iDisplayLength', true);
        $iSortCol_0 = $this->input->get_post('iSortCol_0', true);
        $iSortingCols = $this->input->get_post('iSortingCols', true);
        $sSearch = $this->input->get_post('sSearch', true);


        $sEcho = $this->input->get_post('sEcho', true);
        if (isset($iDisplayStart) && $iDisplayLength != '-1') {
            $this->db->limit($this->db->escape_str($iDisplayLength), $this->db->escape_str($iDisplayStart));
        }

        if (isset($iSortCol_0)) {

            for ($i = 0; $i < intval($iSortingCols); $i++) {
                if ($i == $iSortCol_0) {
                    $iSortCol = $this->input->get_post('iSortCol_' . $i, true);
                    $bSortable = $this->input->get_post('bSortable_' . intval($iSortCol), true);
                    $sSortDir = $this->input->get_post('sSortDir_' . $i, true);

                    if ($bSortable == 'true') {
                        $this->db->order_by($aColumns[intval($this->db->escape_str($iSortCol))], $this->db->escape_str($sSortDir));
                    }
                }
            }
        }

        $this->db->where('csm.is_delete', '0');
        $this->db->order_by('csm.updated', 'DESC');
        if (isset($sSearch) && !empty($sSearch)) {
            $this->db->group_start();
            foreach ($aColumns as $key => $column) {
                $this->db->or_like($column, $this->db->escape_like_str($sSearch));
            }
            $this->db->group_end();
        }

        /* cs.*,
        g.*,
        g.name as g_name,
        cs.created_by as user_id,
        user.*,
        c.id as c_id, c.name as client_name, c.client_code as c_code,
        cp.id as p_id, cp.name as p_name,cp.strength,cp.status_master_id,
        user.username as created_by, u.id as u_id, u.short_name */

        $this->db->select('SQL_CALC_FOUND_ROWS csm.*,
        CONCAT_WS(cp.id, cp.name,cp.strength, u.short_name) as product_name,
        CONCAT_WS(c.id, c.client_code, c.name) as client_name,
        CONCAT_WS(user.username, csm.created_by) as csm_created_by,
        user.username,
        cp.id as p_id, cp.name as p_name,cp.strength,cp.status_master_id,
        g.name as g_name,u.short_name,
        c.id as c_id, c.name as client_name, c.client_code as c_code, 
        csm.created_by as user_id', FALSE);
        $this->db->from('client_specification_master csm');


        $this->db->join('client_products cp', 'csm.product_id = cp.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('clients c', 'csm.client_id = c.id', 'left');
        $this->db->join('users user', 'csm.created_by = user.id', 'left');
        $this->db->join('groups_lims g', 'user.group_id = g.id', 'left');

        $rResult = $this->db->get();
        $query = $this->db->last_query();
        $this->db->select('FOUND_ROWS() AS found_rows');
        $iFilteredTotal = $this->db->get()->row()->found_rows;

// Total data set length
        $iTotal = $rResult->num_rows();
// Output
        $output = array(
            'query' => $query . " <br> \n",
            'sEcho' => intval($sEcho),
            'iTotalRecords' => $iTotal,
            'iTotalDisplayRecords' => $iFilteredTotal,
            'aaData' => array(),
        );


        foreach ($rResult->result_array() as $key => $t) {
            $cs = (object)$t;


            $disabled = "";
            $first_td = "";
            $first_td .= "&nbsp;";
            $first_td .= "<input type='hidden' id='specification_id' value='" . $cs->specification_id . "'>";

            if ($cs->status_master_id != 1) {
                $disabled = "disabled";
            }
            if ($this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration' || $this->session->userdata('group_name') === 'QA' || $cs->is_confirm == "1") {

                if ($cs->user_id !== $this->session->userdata('id') && ($cs->is_edit == "1" || $cs->is_confirm == "1")) {

                    if ($cs->is_previous_confirm == "1" && $permissions->edit_rec === '1') {
                        //$first_td .= '<a href="' . site_url() . '/client_specification/edit/' . $cs->specification_id . '" ' . $disabled . ' class="btn btn-success">Edit</a>';
                    }
                }
            }
            if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                if (($cs->is_review === '0' && $cs->applied_for_confirm == '0') && ($cs->is_edit === '1' || $cs->is_confirm === '1' || $cs->is_previous_confirm == "1")) {
                    $spec_disabled = "";
                    if ($cs->allow_edit_sepc == 0) {
                        $spec_disabled = " disabled ";
                    }
                    $first_td .= '<a ' . $spec_disabled . ' href="' . site_url() . '/client_specification/edit/' . $cs->specification_id . '" ' . $disabled . ' class="btn btn-success">Edit</a>';
                }
            }

            if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                if ($cs->user_id === $this->session->userdata('id') && $cs->is_review === '1') {

                    $first_td .= '<a href="' . site_url() . '/client_specification/view/' . $cs->specification_id . '" ' . $disabled . ' class="btn btn-success">View</a>';

                }
//                                            echo $cs->user_id;
                if ($cs->user_id === $this->session->userdata('id') && $cs->is_review === '0') {
                    $first_td .= '<a href="' . site_url() . '/client_specification/view/' . $cs->specification_id . '" ' . $disabled . ' class="btn btn-success">View</a>';

                }
                if ($cs->user_id !== $this->session->userdata('id') && ($cs->is_edit === '1' || $cs->is_confirm === '1')) {
                    $first_td .= '<a href="' . site_url() . '/client_specification/view/' . $cs->specification_id . '" ' . $disabled . ' class="btn btn-success">View</a>';
                }
            }


            if ($permissions->review_cs === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                if ($cs->user_id !== $this->session->userdata('id') && $cs->is_review === '1') {
                    $first_td .= '<a href="' . site_url() . '/client_specification/edit/' . $cs->specification_id . '" ' . $disabled . ' class="btn btn-success">Review</a>';
                }
            }
            if ($permissions->approve_cs === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {

                if ($cs->user_id !== $this->session->userdata('id') && $this->session->userdata('group_name') === 'QA' && $cs->applied_for_confirm === '1') {

                    $first_td .= '<a href="' . site_url() . '/client_specification/edit/' . $cs->specification_id . '" ' . $disabled . 'class="btn btn-success">Approve</a>';

                }
            }
            if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td .= '<button type="button" id="delete" class="btn btn-danger delete" value="' . $cs->specification_id . '" ' . $disabled . ' > Delete </button>';
            }

            if ($cs->is_confirm === '1' || $this->session->userdata('is_sys_admin') === '1') {
                //$coa_disabled = ' ';
//                                            if ($t->allow_coa_print == "1") {
//                                                $coa_disabled = '';
//                                            } else {
//                                                $coa_disabled = 'disabled';
//                                            }
//                                        } else {
//                                            if ($t->allow_coa_print == "1") {
//                                                $coa_disabled = '';
//                                            } else {
//                                                $coa_disabled = 'disabled';
//                                            }
            }
            if ($permissions->print_master_worksheet === '1' && $cs->is_confirm === '1') {
                $first_td .= '<br>';
                $first_td .= '<a href="' . site_url() . '/print_master_specification/print_pdf/' . $cs->specification_id . '" 
                        target="_blank" ' . $disabled . ' class="btn btn-success print_coa style="margin-top:3px;margin-bottom: 3px;">Print Master Specs.</a>';
            }
            $second_td = $cs->p_name . ' ' . $cs->strength . $cs->short_name;
            $third_td = $cs->c_code . ' - ' . $cs->client_name;
            $fourth_td = $cs->client_specific_reference_no;
            $fifth_td = $cs->client_method_reference_no;
            $sixth_td = $cs->arc_specific_reference_no;
            $seventh_td = $cs->arc_method_reference_no;
            $eighth_td = $cs->username . ' ' . date('d-M-Y H:i:s', strtotime($cs->created_time));


            $row = array(
                $first_td,
                $second_td,
                $third_td,
                $fourth_td,
                $fifth_td,
                $sixth_td,
                $seventh_td,
                $eighth_td,
            );

            $output['aaData'][] = $row;

        }
        echo json_encode($output);
        $rResult->free_result();
    }

    function add_time_clients_product($client_id)
    {
        $this->db->select('*');
        $this->db->from('client_products');
        $this->db->where('client_id', $client_id);
        $this->db->where('status_master_id', '1');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function check_client_product($product_id, $client_id)
    {
        $this->db->select('*');
        $this->db->from('client_specification_master');
        $this->db->where('product_id', $product_id);
        $this->db->where('client_id', $client_id);
        $this->db->where('is_delete', '0');
        return $this->db->get()->num_rows();
    }

    function edit_check_client_product($product_id, $client_id, $specification_id)
    {
        $this->db->select('*');
        $this->db->from('client_specification_master');
        $this->db->where('product_id', $product_id);
        $this->db->where('client_id', $client_id);
        $this->db->where('specification_id !=', $specification_id);
        $this->db->where('is_delete', '0');
        return $this->db->get()->num_rows();
    }

    function add_version($specification_id, $versions)
    {
        $this->db->insert('client_specification_versions', $versions);
//        return $this->db->insert_id();
    }

    function max_version($specification_id)
    {
        $this->db->select_max('version');
        $this->db->from('client_specification_versions');
        $this->db->where('client_specification_id', $specification_id);
        return $this->db->get()->result();
    }

    function get_old_version($specification_id, $version)
    {
        $this->db->select('*');
        $this->db->from('client_specification_versions');
        $this->db->where('client_specification_id', $specification_id);
        $this->db->where('version', $version);
        return $this->db->get()->row();
    }

    function check_first_version_exists($specification_id)
    {
        $this->db->select('*');
        $this->db->from('client_specification_versions');
        $this->db->where('client_specification_id', $specification_id);
        $this->db->where('version', '1');
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            return 'FALSE';
        } else {
            return 'TRUE';
        }
    }

    function new_records_version_assign($specification_id, $max)
    {
        $this->db->select('*');
        $this->db->from('method_specification_master');
        $this->db->where('specification_id', $specification_id);
        $method_speci_master = $this->db->get()->result();
        foreach ($method_speci_master as $master) {
            $master_versions = $master->version;
            $specification_master_id = $master->specification_master_id;
            if ($master_versions === '') {
                $this->db->set('version', $max);
                $this->db->where('specification_master_id', $specification_master_id);
//$this->db->where('version', '');
                $this->db->update('method_specification_master');
            } else {
                $versions = explode(',', $master_versions);
                if (!(in_array($max, $versions))) {
                    array_push($versions, $max);
                    $final_master_versions = implode(',', $versions);

                    $this->db->set('version', $final_master_versions);
                    $this->db->where('specification_master_id', $specification_master_id);
                    $this->db->update('method_specification_master');
                }
            }
        }
        $this->db->select('*');
        $this->db->from('method_specification_child_master');
        $this->db->where('specification_id', $specification_id);
        $method_speci_child = $this->db->get()->result();
        foreach ($method_speci_child as $child) {
            $child_versions = $child->version;
            $child_specification_master_id = $child->child_specification_master_id;
            if ($child->version === '') {
                $this->db->set('version', $max);
                $this->db->where('child_specification_master_id', $child_specification_master_id);
                $this->db->update('method_specification_child_master');
            } else {
                $c_versions = explode(',', $child_versions);
                if (!(in_array($max, $c_versions))) {
                    array_push($c_versions, $max);
                    $final_child_versions = implode(',', $c_versions);

                    $this->db->set('version', $final_child_versions);
                    $this->db->where('child_specification_master_id', $child_specification_master_id);
                    $this->db->update('method_specification_child_master');
                }
            }
        }
    }

    function get_specification_review($specification_id)
    {
        $this->db->select('comment');
        $this->db->from('arc_logs');
        $this->db->where('record_id', $specification_id);
        $this->db->where('table_name', 'client_specification');
        return $this->db->get()->result();
    }

    /* Specification  Approval Process Starts *** */

    function send_specification_review($id, $data)
    { // For Specification only
        $this->db->where('specification_id', $id);
        $this->db->update('client_specification_master', $data);
    }

    function send_it_back_specification($id, $data, $review)
    { // For Specification only send it back
        $this->db->where('specification_id', $id);
        $this->db->update('client_specification_master', $data);
        $this->db->insert('arc_logs', $review);
    }

    function send_specification_for_approve($id, $data, $review)
    {
        $this->db->where('specification_id', $id);
        $this->db->update('client_specification_master', $data);
        $this->db->insert('arc_logs', $review);
    }

    function confirm_specification_review($id, $data, $review)
    {
        $this->db->where('specification_id', $id);
        $this->db->update('client_specification_master', $data);
        $this->db->insert('arc_logs', $review);
    }

    /* Specification  Approval Process Ends *** */

    function get_all_client_specification()
    {   //, csv.max(version) as current_version
        $this->db->select('cs.*,g.*,g.name as g_name, cs.created_by as user_id,user.*, c.id as c_id, c.name as client_name, c.client_code as c_code, cp.id as p_id, cp.name as p_name,cp.strength,cp.status_master_id,user.username as created_by, u.id as u_id, u.short_name');
        $this->db->from('client_specification_master cs');
        $this->db->join('client_products cp', 'cs.product_id = cp.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('clients c', 'cs.client_id = c.id', 'left');
        $this->db->join('users user', 'cs.created_by = user.id', 'left');
        $this->db->join('groups_lims g', 'user.group_id = g.id', 'left');
//        $this->db->join('client_specification_versions csv', 'cs.specification_id = csv.client_specification_id', 'left');
        $this->db->order_by('cs.updated', 'DESC');
        $this->db->where('cs.is_delete', '0');
        return $this->db->get()->result();
    }

    function get_arc_inv_data($arc_inv_id)
    {
        $this->db->select('a.*,csv.version as specification_version,status.name as status_level');
        $this->db->from('arc_inventories a');
        $this->db->join('client_specification_versions csv', 'csv.id = a.version');
        $this->db->join('status_masters status', 'status.id = a.status_master_id');
        $this->db->where('a.id', $arc_inv_id);
        $data = $this->db->get()->row();
//        echo $this->db->last_query();
        return $data;
    }

    function get_client_product()
    {
        $this->db->select('*');
        $this->db->from('client_products');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function add_client_specification_master($data)
    {
        $this->db->insert('client_specification_master', $data);
        return $this->db->insert_id();
    }

    function add_check_existing_test($specification_id, $specification_name)
    {
        $this->db->where('specification_name', $specification_name);
        $this->db->where('specification_id', $specification_id);
        $this->db->where('is_delete', '0');
        $q = $this->db->get('method_specification_master');
        if ($q->num_rows() > 0) {
            return 'FALSE';
        } else {
            return 'TRUE';
        }
    }

    function add_method_specification_master($data, $specification_id, $client_speci)
    {
        $this->db->insert('method_specification_master', $data);
        $last_insert_id = $this->db->insert_id();

        $this->db->where('specification_id', $specification_id);
        $this->db->update('client_specification_master', $client_speci);

        return $last_insert_id;
    }

    function add_method_specification_child_master($data)
    {
        $this->db->insert('method_specification_child_master', $data);
        return $this->db->insert_id();
    }

    function get_client_speci($id)
    {
        $this->db->select('cs.*, p.id as p_id, p.name as p_name, c.id as c_id, c.name as c_name');
        $this->db->from('client_specification_master cs');
        $this->db->join('client_products p', 'cs.product_id = p.id', 'left');
        $this->db->join('clients c', 'cs.client_id = c.id', 'left');
        $this->db->where('cs.specification_id', $id);
        return $this->db->get()->row();
    }

    function get_client_speci_user($id)
    {
        $this->db->select('cs.*');
        $this->db->from('client_specification_master cs');
        $this->db->where('cs.specification_id', $id);
        return $this->db->get()->row();
    }

    function get_client_specification_version_from_specification($id)
    {
        $this->db->select('*');
        $this->db->from('client_specification_versions');
        $this->db->where('client_specification_id', $id);
        $this->db->order_by('version', 'desc');
        $this->db->limit('1');
        return $this->db->get()->row();
    }

    function edit_get_client_specification($id)
    {

        $version_data = $this->get_client_specification_version_from_specification($id);
        $this->db->select('*');
        $this->db->from('client_specification_master');
        $this->db->where('specification_id', $id);

        $specification_master_data = $this->db->get()->result();

        $this->db->select('cs.*, ms.*, ms.specification_id as ms_specification_id, u.id as u_id, u.short_name');
        $this->db->from('client_specification_master cs');
        $this->db->join('method_specification_master ms', 'cs.specification_id = ms.specification_id');
        $this->db->join('unit_masters u', 'ms.specification_unit = u.id');
        $this->db->where('cs.specification_id', $id);
        $this->db->where('ms.is_delete', '0');
        if ($specification_master_data[0]->is_previous_confirm != 0) {
            if (!empty($version_data)) {
//            print_r($version_data);
                $run = "(FIND_IN_SET('" . $version_data->version . "', ms.version)";
                $this->db->where($run);
                $this->db->or_where("ms.version = '')");
            }
        }

        $this->db->order_by('ms.order', 'asc');
        $this->db->order_by('ms.specification_master_id', 'asc');
        $res = $this->db->get()->result();
        if ($this->session->userdata('is_sys_admin') == 1) {
//            echo "<br><br>1..." . $this->db->last_query();
        }
        return $res;
    }

    function edit_get_method_speci($specification_master_id, $specification_id = "")
    {
        $version_data = $this->get_client_specification_version_from_specification($specification_id);

        if ($specification_id != "") {
            $this->db->select('*');
            $this->db->from('client_specification_master');
            $this->db->where('specification_id', $specification_id);

            $specification_master_data = $this->db->get()->result();
//            echo "<br><br>1..." . $this->db->last_query();
        }
        $this->db->select('ms.*, u.id as u_id, u.short_name');
        $this->db->from('method_specification_child_master ms');
        $this->db->join('unit_masters u', 'ms.specification_unit = u.id');
        $this->db->where('ms.specification_master_id', $specification_master_id);

        $this->db->order_by('ms.child_specification_master_id', 'ASC');
        $this->db->where('ms.is_delete', '0');
        if ($specification_master_data[0]->is_previous_confirm != 0) {
            if (!empty($version_data)) {
//            print_r($version_data);
                $run = "(FIND_IN_SET('" . $version_data->version . "', ms.version)";
                $this->db->where($run);
                $this->db->or_where("ms.version = '')");
            }
        }
        $res = $this->db->get()->result();
//        echo "<br><br>2...".$this->db->last_query();
        return $res;
    }

//ms.result as ms_result, ms.status as ms_status,
    function get_client_specification($id, $version, $arc_inv_id, $isOldVersion = 0, $print = 0)
    {

        $this->db->select('cs.*, ms.*, ms.specification_id as ms_specification_id, u.id as u_id, u.short_name,inv_res_master.*');
        $this->db->from('client_specification_master cs');
        $this->db->join('method_specification_master ms', 'cs.specification_id = ms.specification_id', 'inner');
        $this->db->join('arc_inv_res_master inv_res_master', 'inv_res_master.method_master_id = ms.specification_master_id', 'left');
        $this->db->join('unit_masters u', 'ms.specification_unit = u.id');
        $this->db->where('cs.specification_id', $id);
        $this->db->where('inv_res_master.arc_inv_id', $arc_inv_id);

        $run = "FIND_IN_SET('" . $version . "', ms.version)";
        $this->db->where($run);
        if ($isOldVersion == 0) {
            $this->db->where('ms.is_delete', '0');
        }
        $this->db->group_by('ms.specification_master_id');

        if($id == "874"){
            $this->db->order_by('ms.order', 'asc');
            $this->db->order_by('ms.specification_master_id', 'asc');
        }else{
//            $this->db->order_by('ms.order', 'asc');
            $this->db->order_by('ms.order', 'asc');
            $this->db->order_by('ms.specification_master_id', 'asc');
        }
//        return $this->db->get()->result();
        $method_specification_master = $this->db->get()->result();
//echo $this->db->last_query();

        if (count($method_specification_master) == 0) {
//            echo "came here";
            $this->db->select('cs.*, ms.*, ms.specification_id as ms_specification_id, u.id as u_id, u.short_name,inv_res_master.*');
            $this->db->from('client_specification_master cs');
            $this->db->join('method_specification_master ms', 'cs.specification_id = ms.specification_id', 'inner');
            $this->db->join('arc_inv_res_master inv_res_master', 'inv_res_master.method_master_id = ms.specification_master_id', 'left');
            $this->db->join('unit_masters u', 'ms.specification_unit = u.id');
            $this->db->where('cs.specification_id', $id);
//$this->db->where('inv_res_master.arc_inv_id', $arc_inv_id);
            $run = "FIND_IN_SET('" . $version . "', ms.version)";
            $this->db->where($run);
            if ($isOldVersion == 0) {
                $this->db->where('ms.is_delete', '0');
            }

            $this->db->group_by('ms.specification_master_id');
            $this->db->order_by('ms.order', 'asc');
            $this->db->order_by('ms.specification_master_id', 'asc');
            if ($print == 1) {
                $this->db->save_queries = FALSE;
//                echo "came here 3 <br/>";
                $this->db->get()->result();
//                echo $this->db->last_query();
                return;
            }
            return $this->db->get()->result();
        } else {
            if ($print == 1) {
                $this->db->save_queries = FALSE;

//                echo "came here 4 <br/>";
                $this->db->last_query();
                return;
            }
            return $method_specification_master;
        }
    }

    function enter_all_result($arc_inv_id, $master_data, $child_data, $comment)
    {
        for ($i = 0; $i < sizeOf($master_data['master_id']); $i++) {
            $master_id = $master_data['master_id'][$i];

            $this->db->query("INSERT INTO arc_inv_res_master "
                . "(arc_inv_id,method_master_id,method_result,method_status)"
                . " VALUES ('" . $arc_inv_id . "','" . $master_id . "','" . htmlentities($master_data['result'][$i]) . "','" . $master_data['status'][$i] . "') "
                . "ON DUPLICATE KEY UPDATE method_result='" . htmlentities($master_data['result'][$i]) . "',method_status = '" . $master_data['status'][$i] . "'");
        }
        for ($i = 0; $i < sizeOf($child_data['child_id']); $i++) {
            $child_id = $child_data['child_id'][$i];

            $this->db->query("INSERT INTO arc_inv_res_child "
                . "(arc_inv_id,method_child_id,method_result,method_status)"
                . " VALUES ('" . $arc_inv_id . "','" . $child_id . "','" . htmlentities($child_data['result'][$i]) . "','" . $child_data['status'][$i] . "') "
                . "ON DUPLICATE KEY UPDATE method_result='" . htmlentities($child_data['result'][$i]) . "',method_status = '" . $child_data['status'][$i] . "'");
        }

        $this->db->where('id', $arc_inv_id);
        $this->db->set('comment', $comment);
        $this->db->update('arc_inventories');
    }

    function get_method_speci($specification_master_id, $version, $arc_inv_id, $isOldVersion = 0, $print = 0)
    {
        $this->db->select('ms.*, u.id as u_id, u.short_name,inv_res_child.*');
        $this->db->from('method_specification_child_master ms');
        $this->db->join('unit_masters u', 'ms.specification_unit = u.id');
        $this->db->join('arc_inv_res_child inv_res_child', 'ms.child_specification_master_id = inv_res_child.method_child_id', 'left');
        $this->db->where('ms.specification_master_id', $specification_master_id);
        $this->db->where('inv_res_child.arc_inv_id', $arc_inv_id);
        $run = "FIND_IN_SET('" . $version . "', ms.version)";
        $this->db->where($run);
        if ($isOldVersion == 0) {
            $this->db->where('ms.is_delete', '0');
        }
        $this->db->group_by('ms.child_specification_master_id');
        $this->db->order_by('ms.child_specification_master_id', 'ASC');
        $method_specification_child = $this->db->get()->result();
        if (count($method_specification_child) == 0) {
            $this->db->select('ms.*, u.id as u_id, u.short_name,inv_res_child.*');
            $this->db->from('method_specification_child_master ms');
            $this->db->join('unit_masters u', 'ms.specification_unit = u.id');
            $this->db->join('arc_inv_res_child inv_res_child', 'ms.child_specification_master_id = inv_res_child.method_child_id', 'left');
            $this->db->where('ms.specification_master_id', $specification_master_id);
//$this->db->where('inv_res_child.arc_inv_id', $arc_inv_id);
            $run = "FIND_IN_SET('" . $version . "', ms.version)";

            $this->db->where($run);
            if ($isOldVersion == 0) {
                $this->db->where('ms.is_delete', '0');
            }
            $this->db->group_by('ms.child_specification_master_id');
            $this->db->order_by('ms.child_specification_master_id', 'ASC');

            if ($print == 1) {
                $this->db->save_queries = FALSE;
                $this->db->get()->result();
//                echo $this->db->last_query();
                return;
            }
            return $this->db->get()->result();
        } else {
            if ($print == 1) {
                $this->db->save_queries = FALSE;
//                echo $this->db->last_query();
                return;
            }
            return $method_specification_child;
        }
    }

    function get_autocomplete($search)
    {
        $this->db->distinct();
        $this->db->select('specification_name');
        $this->db->from('method_specification_master');
        $this->db->like('specification_name', $search);
        $this->db->limit(10);
        $res = $this->db->get()->result();
        return $res;
    }

    function update_check_existing_test($specification_id, $specification_name)
    {
        $this->db->where('specification_name', $specification_name);
        $this->db->where('specification_id', $specification_id);
        $this->db->where('is_delete', '0');
        $q = $this->db->get('method_specification_master');
        if ($q->num_rows() > 0) {
            return 'FALSE';
        } else {
            return 'TRUE';
        }
    }

    function update_client_specification_master($id, $data)
    {
        $this->db->where('specification_id', $id);
        $this->db->update('client_specification_master', $data);
    }

    function update_method_specification_master($data, $specification_id, $operations)
    {
        $this->db->where('specification_id', $specification_id);
        $this->db->update('client_specification_master', $operations);

        $this->db->insert('method_specification_master', $data);
        return $last_insert_id = $this->db->insert_id();
    }

    function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }

    function delete_client_specification($specification_id, $data)
    {
        $this->db->where('specification_id', $specification_id);
        $this->db->update('client_specification_master', $data);

        $this->db->where('specification_id', $specification_id);
        $this->db->update('method_specification_master', $data);

        $this->db->where('specification_id', $specification_id);
        $this->db->update('method_specification_child_master', $data);
    }

    function delete_method_specification_master($id, $data)
    {
//        $this->db->set('a.is_delete', '1');
//        $this->db->set('b.is_delete', '1');
//        $this->db->where('a.specification_master_id', $id);
//        $this->db->where('b.specification_master_id', $id);
////        $this->db->update('method_specification_master a join method_specification_child_master b on a.specification_master_id = b.specification_master_id');
//        $this->db->update('method_specification_master a inner join method_specification_child_master b on a.specification_master_id = b.specification_master_id');

        $query = "UPDATE `method_specification_master` a inner join method_specification_child_master b on a.specification_master_id =b.specification_master_id "
            . " SET a.is_delete = '1', b.is_delete = '1' "
            . " WHERE `a`.`specification_master_id` = '" . $id . "' "
            . " AND `b`.`specification_master_id` = '" . $id . "'";
        $this->db->query($query);

//        echo "<br/><br/>".$this->db->last_query();
        if ($this->db->affected_rows() === 0) {
            $this->db->where('specification_master_id', $id);
            $this->db->update('method_specification_master', $data);
        }
        $this->db->select('specification_master_id,specification_name');
        $this->db->from('method_specification_master');
        $this->db->where('specification_master_id', $id);
        return $this->db->get()->result();
    }

    function delete_method_specification_child_master($id, $data)
    {
        $this->db->where('child_specification_master_id', $id);
        $this->db->update('method_specification_child_master', $data);
    }

}

?>