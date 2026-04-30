<?php

class Testing_tracker_model extends CI_Model
{

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'testing_tracker');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_info()
    {
        $this->db->select('a.*, s.id as s_id, s.name as s_name, s.color,a.id as t_id, cp.id as cp_id, cp.name as cp_name,cp.strength, u.id as u_id, u.short_name, c.id as c_id, c.name as c_name, c.client_code as c_code, loc.id as loc_id, loc.name as loc_name,user.username');
        $this->db->from('arc_inventories a');
        $this->db->join('client_products cp', 'a.client_product_id = cp.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('clients c', 'a.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'a.status_master_id = s.id', 'left');
        $this->db->join('users user', 'user.id = a.created_by', 'left');
        $this->db->join('locations loc', 'a.location_id = loc.id', 'left');
        $this->db->where('a.is_delete', '0');
        $this->db->order_by('a.updated', 'DESC');
        return $this->db->get()->result();
    }

    function get_data()
    {

        $this->db->save_queries = true;

        $permissions = $this->get_permissions($this->session->userdata('id'));


        $aColumns = array('a.id',
            's.id',
            'a.arc_ref',
            'CONCAT_WS(cp.id, cp.name,cp.strength, u.short_name)',
            'a.batch_no',
            'a.expiry_date',
            'a.qty',
            'a.packsize',
            'u.short_name',
            'CONCAT_WS(c.id, c.client_code, c.name)',
            'a.created',
            'user.username',
        );
        $iDisplayStart = $this->input->get_post('iDisplayStart', true);
        $iDisplayLength = $this->input->get_post('iDisplayLength', true);
        $iSortCol_0 = $this->input->get_post('iSortCol_0', true);
        $iSortingCols = $this->input->get_post('iSortingCols', true);
        $sSearch = $this->input->get_post('sSearch', true);

        $from_date = $this->input->get_post('from_date', true);
        $to_date = $this->input->get_post('to_date', true);
        $status = $this->input->get_post('status', true);
        $client_id = $this->input->get_post('client_id', true);
        $client_product_id = $this->input->get_post('client_product_id', true);

//print_r($_POST);

        $sEcho = $this->input->get_post('sEcho', true);
        // Paging
        if (isset($iDisplayStart) && $iDisplayLength != '-1') {
            $this->db->limit($this->db->escape_str($iDisplayLength), $this->db->escape_str($iDisplayStart));
        }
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
        }
        /*
         * Filtering
         * NOTE this does not match the built-in DataTables filtering which does it
         * word by word on any field. It's possible to do here, but concerned about efficiency
         * on very large tables, and MySQL's regex functionality is very limited
         */
//        $this->db->where('application_form.is_delete', 0);
        $this->db->where('a.is_delete', '0');
        $this->db->order_by('a.updated', 'DESC');
        if (isset($sSearch) && !empty($sSearch)) {
            $this->db->group_start();
            foreach ($aColumns as $key => $column) {
                if($column == "a.created"){
                    $searchDate = date("Y-m-d H:i:s",strtotime($this->db->escape_like_str($sSearch)));
                    $this->db->or_where($column ." >=", $searchDate);
                }else {
                    if($column == "user.username"){

                    }else {
                        $this->db->or_like($column, $this->db->escape_like_str($sSearch));
                    }
                }
//                $this->db->or_like($column, $this->db->escape_like_str($sSearch));
            }
            $this->db->like("user.username", $this->db->escape_like_str($sSearch));
            $this->db->group_end();

//            $student_name_parts = explode(" ", $sSearch);
////            print_r($student_name_parts);
//            if (count($student_name_parts) == 2) {
//                $this->db->like($aColumns[1], $this->db->escape_like_str($student_name_parts[0]));
////                $this->db->where($aColumns[4], $this->db->escape_like_str($student_name_parts[1]));
//                $this->db->like($aColumns[6], $this->db->escape_like_str($student_name_parts[1]));
//            } else if (count($student_name_parts) == 3) {
//                $this->db->like($aColumns[1], $this->db->escape_like_str($student_name_parts[0]));
//                $this->db->like($aColumns[5], $this->db->escape_like_str($student_name_parts[1]));
//                $this->db->like($aColumns[6], $this->db->escape_like_str($student_name_parts[2]));
//            } else {
//                if (strpos($student_name_parts[0], '_') !== false) {
//                    $this->db->like($aColumns[0], $student_name_parts[0]);
//                } elseif (strpos($student_name_parts[0], '-') !== false) {
//                    $this->db->where($aColumns[7], date('Y-m-d', strtotime($student_name_parts[0])));
//                    $this->db->or_where($aColumns[12], date('Y-m-d', strtotime($student_name_parts[0])));
////                    $this->db->like($aColumns[12], $student_name_parts[0]);
//                } else {
//                    $this->db->like($aColumns[0], $this->db->escape_like_str($student_name_parts[0]));
//                }
//            }
        }
//
//
//        $this->db->where('1', '1');

        $this->db->select('SQL_CALC_FOUND_ROWS a.*,
        CONCAT_WS(cp.id, cp.name,cp.strength, u.short_name) as product_name,
        CONCAT_WS(c.id, c.client_code, c.name) as client_name,
        CONCAT_WS(user.username, a.created) as user_by, 
        s.id as s_id, 
        s.name as s_name, 
        s.color,a.id as t_id, 
        cp.id as cp_id, 
        cp.name as cp_name,
        cp.strength, 
        u.id as u_id, 
        u.short_name, 
        c.id as c_id, 
        c.name as c_name, 
        c.client_code as c_code, 
        plm.name as plm_name,
        loc.id as loc_id, loc.name as loc_name,user.username,csm.specification_id,csm.is_confirm,csm.created_by as csm_created_by,stm.arc_ref as stm_arc_ref', FALSE);
        $this->db->from('arc_inventories a');
        $this->db->join('client_products cp', 'a.client_product_id = cp.id', 'left');
        $this->db->join('client_specification_master csm', 'csm.product_id = a.client_product_id AND csm.client_id = a.client_id', 'left');
//        $this->db->join('client_specification_master csm1', 'csm.product_id = a.client_product_id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('clients c', 'a.client_id = c.id', 'left');
        $this->db->join('plan_masters plm', 'a.plan_master_id = plm.id', 'left');
        $this->db->join('stability_tranactions st', 'st.moved_ref_id = a.id', 'left');
        $this->db->join('stability_master stm', 'stm.id = st.stability_id', 'left');
        $this->db->join('status_masters s', 'a.status_master_id = s.id', 'left');
        $this->db->join('users user', 'user.id = a.created_by', 'left');
        $this->db->join('locations loc', 'a.location_id = loc.id', 'left');
        if ($status > 0) {
            $this->db->where('a.status_master_id', $status);
        }
        if ($client_id != 0) {
            $this->db->where('a.client_id', $client_id);
        }
        if ($from_date != "") {
            $from_date = date('Y-m-d', strtotime($from_date));
            if ($status == 1) {
                $this->db->where('a.created >=', $from_date);
            }
            if ($status == 2) {
                $this->db->where('a.analysis_start_date >=', $from_date);
            }
            if ($status == 3) {
                $this->db->where('a.coa_sent_date >=', $from_date);
            }
        }
        if ($to_date != "") {
            $to_date = date('Y-m-d', strtotime($to_date));
            if ($status == 1) {
                $this->db->where('a.created <=', $to_date);
            }
            if ($status == 2) {
                $this->db->where('a.analysis_start_date <=', $to_date);
            }
            if ($status == 3) {
                $this->db->where('a.coa_sent_date <=', $to_date);
            }
        }

        if ($client_product_id != 0) {
            $this->db->where('a.client_product_id', $client_product_id);
        }
        $rResult = $this->db->get();
        $query = $this->db->last_query();
        $this->db->select('FOUND_ROWS() AS found_rows');
        $iFilteredTotal = $this->db->get()->row()->found_rows;

        // Total data set length
        $iTotal = $rResult->num_rows();
        // Output
        $output = array(
//            'query' => $query . " <br> \n",
            'sEcho' => intval($sEcho),
            'iTotalRecords' => $iTotal,
            'iTotalDisplayRecords' => $iFilteredTotal,
            'aaData' => array(),
            'query' => $query,
        );


//        $this->db->select('a.*, s.id as s_id, s.name as s_name, s.color,a.id as t_id, cp.id as cp_id, cp.name as cp_name,cp.strength, u.id as u_id, u.short_name, c.id as c_id, c.name as c_name, c.client_code as c_code, loc.id as loc_id, loc.name as loc_name,user.username');
//        $this->db->from('arc_inventories a');
//        $this->db->join('client_products cp', 'a.client_product_id = cp.id', 'left');
//        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
//        $this->db->join('clients c', 'a.client_id = c.id', 'left');
//        $this->db->join('status_masters s', 'a.status_master_id = s.id', 'left');
//        $this->db->join('users user', 'user.id = a.created_by', 'left');
//        $this->db->join('locations loc', 'a.location_id = loc.id', 'left');
//        $this->db->where('a.is_delete', '0');
//        $this->db->order_by('a.updated', 'DESC');
//        return $this->db->get()->result();

        foreach ($rResult->result_array() as $key => $t) {
            $t = (object)$t;
//            $test = $this->Testing_tracker_model->view_testing($t->t_id);
////                                echo '<pre>';
////                                print_r($test);
////                                echo '</pre>';
//            foreach ($test as $t1) {
//                
//            }
//                                echo "c_pro_id->".$t1->client_product_id."  c_id->".$t1->client_id;
            $reference = $this->pdf_model->get_ref($t->client_product_id, $t->client_id);
//                                echo '<pre>';
//                                print_r($reference);
//                                echo '</pre>';
            $first_td = "";

//            if (!(empty($reference))) {
//                foreach ($reference as $ref) {
//                    
//                }


            $first_td .= "&nbsp;";


            $first_td .= "<input type='hidden' id='location_id' value='" . $t->loc_id . "'>";

            if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {

                $first_td .= "<a href='" . site_url() . "/testing_tracker/view/" . $t->t_id . "' class='btn btn-primary'>View</a>";
            }

            if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {

                if ($t->created_by !== $this->session->userdata('id')) {

                    if ($permissions->edit_rec === '1') {
                        $edit_disabled = '';
                    }
                } else {
                    if ($t->created_by == $this->session->userdata('id') && $this->session->userdata('group_name') == "QA") {
                        if ($permissions->edit_rec === '1') {
                            $edit_disabled = '';
                        }
                    } else {
                        $edit_disabled = ' disabled';
                    }
                }
                if ($t->coa_sent_date !== "0000-00-00" || $t->coa_sent_date === "") {
                    $edit_disabled = ' disabled';
                }

                $first_td .= "<a href='" . site_url() . "/testing_tracker/edit/" . $t->t_id . "/" . $t->specification_id . "' class='btn btn-primary" . $edit_disabled . "'>Edit</a>";
            }
            if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                if ($t->coa_sent_date !== "0000-00-00" || $t->coa_sent_date === "") {
                    $edit_disabled = ' disabled';
                }
                if ($this->session->userdata('is_sys_admin') === '1') {
                    $edit_disabled = '';
                }

                $first_td .= "<button type='button' id='delete' class='btn btn-danger delete " . $edit_disabled . " value='" . $t->t_id . "'>Delete</button>";
            }
            if ($t->is_confirm === '1') {
                $first_td .= '<br>
                            <input type="hidden" id="testing_tracker_id" value="' . $t->t_id . '">
                            <input type="hidden" id="created_by" value="' . $t->csm_created_by . '">
                            <input type="hidden" id="allow_ws_print" value="' . $t->allow_ws_print . '">
                            <input type="hidden" id="sent_for_review" value="' . $t->sent_for_review . '">
                            <input type="hidden" id="applied_for_result_approval" value="' . $t->applied_for_result_approval . '">
                            <input type="hidden" id="result_confirmed" value="' . $t->result_confirmed . '">
                            <input type="hidden" id="is_result" value="' . $t->is_result . '">
                            <input type="hidden" id="specification_id" value="' . $t->specification_id . '">
                            <input type="hidden" id="user_id" value="' . $this->session->userdata('id') . '">
                            <input type="hidden" id="user_group" value="' . $this->session->userdata('group_name') . '">
                            <input type="hidden" id="client_product_id" value="' . $t->client_product_id . '">
                            <input type="hidden" id="client_id" value="' . $t->client_id . '">';

                if ($permissions->print_worksheet === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                    if ($t->allow_ws_print === '0') {

                        $disabled = ' disabled';
                    } else {
                        $disabled = ' ';
                    }
//                    if($this->session->userdata('is_sys_admin') === '1'){
//                        $disabled = '';
//                    }

                    $first_td .= '<a href="' . site_url() . '/print_worksheet/print_pdf/' . $t->t_id . '" value="' . $t->t_id . '" target="_blank" id="worksheet_' . $t->specification_id . '" style="margin-top:3px; margin-bottom:3px;" class="btn btn-success worksheet ' . $disabled . '">Worksheet</a>';
                }
                if ($permissions->enter_result === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                    if ($t->s_name === 'Pending') {
                        $result_disabled = 'disabled';
                    } else {
                        $result_disabled = '';
                    }
                    if ($t->coa_sent_date !== "0000-00-00" || $t->coa_sent_date === "") {
                        $result_disabled = ' disabled';
                    }
                    if ($t->applied_for_result_approval == "1") {
                        $result_disabled = ' disabled';
                    }
                    if ($t->sent_for_review === '0' && $t->result_confirmed == '0') {

                        $first_td .= '<a href="' . site_url() . '/client_specification/enter_result/' . $t->t_id . '/' . $t->specification_id . '" class="btn btn-primary enter_result ' . $result_disabled . '" style="margin-top: 3px; margin-bottom:3px;">Enter Result</a>';
                    } else {
                        $first_td .= '<a href="' . site_url() . '/client_specification/enter_result/' . $t->t_id . '/' . $t->specification_id . '" class="btn btn-primary enter_result disabled" style="margin-top: 3px; margin-bottom:3px;">Enter Result</a>';
                    }
                }

                $result_reviewd_by = explode(',', $t->res_reviewed_by);
                $current_user = $this->session->userdata('id');
                $allow_review = "true";
                /* if (in_array($current_user, $result_reviewd_by)) {
                  $allow_review = "false";
                  } */


                if ($permissions->review_coa === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {

                    if ($current_user !== $t->created_by || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') == "QA" || $this->session->userdata('group_name') === 'Administration') {

                        if ($t->sent_for_review === '1' && ($allow_review == "true" || $this->session->userdata('is_sys_admin') === '1')) {

                            $first_td .= '<a href="' . site_url() . '/client_specification/review_generate_coa/' . $t->t_id . '/' . $t->specification_id . '" class="btn btn-success review_and_generate_coa">Review</a>';
                        } else {
                            $first_td .= '<a href="' . site_url() . '/client_specification/review_generate_coa/' . $t->t_id . '/' . $t->specification_id . '" class="btn btn-success review_and_generate_coa disabled">Review</a>';
                        }
                    }
                }
                if ($permissions->approve_coa === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                    if ($current_user !== $t->created_by || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') == "QA" || $this->session->userdata('group_name') === 'Administration') {
                        if ($t->applied_for_result_approval === '1' && ($this->session->userdata('group_name') == "QA" || $this->session->userdata('is_sys_admin') === '1')) {

                            $first_td .= '<br><a href="' . site_url() . '/client_specification/review_generate_coa/' . $t->t_id . '/' . $t->specification_id . '" class="btn btn-success review_and_generate_coa">Approve</a>';
                        } else {
                            $first_td .= '<br><a href="' . site_url() . '/client_specification/review_generate_coa/' . $t->t_id . '/' . $t->specification_id . '" class="btn btn-success review_and_generate_coa disabled">Approve</a>';
                        }
                    }
                }
                if ($permissions->print_coa === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                    $coa_disabled = '';
                    if ($t->result_confirmed === '1') {
                        if ($this->session->userdata('group_name') == "QA" || $this->session->userdata('is_sys_admin') === '1') {
                            //$coa_disabled = ' ';
                            if ($t->allow_coa_print == "1") {
                                $coa_disabled = '';
                            } else {
                                $coa_disabled = 'disabled';
                            }
                        } else {


                            if ($t->allow_coa_print == "1") {
                                $coa_disabled = '';
                            } else {
                                $coa_disabled = 'disabled';
                            }
                        }
                    } else {
                        $coa_disabled = 'disabled';
                    }

                    $first_td .= '<a href="' . site_url() . '/print_coa/print_pdf/' . $t->t_id . '" target="_blank" class="btn btn-success print_coa ' . $coa_disabled . '">Print COA</a>';
                }
            }

            $allow_print = "disabled=''";
            if ($t->allow_print_label == "1") {
                $allow_print = "";
            }

            $first_td .= '<a ' . $allow_print . ' target="_blank" href="' . site_url() . '/generate_barcode/generate_barcode_print/' . $t->arc_ref . '/' . $t->qty . '/testingtracker" class="btn btn-success print_barcode">Print Label</a>';
            if (($this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('id') === '4') && $t->coa_sent_date !== '0000-00-00' && $t->is_invoiced == 0) {
                $first_td .= '<a href="#" class="btn btn-success send_invoice" data-tid="' . $t->t_id . '">Send Invoice</a>';
            }
            if ($t->stm_arc_ref != "") {
                $first_td .= "<br /> From Stability " . $t->stm_arc_ref;
            }
//            }
            $second_td = "";
            $second_td .= '<td id="id">';
            $second_td .= "<font style='display:none;'>" . $t->s_id . "</font>";
//            $second_td .= '<div class="col-sm-3 col-sm-push-4" style="width:30px; height: 30px; border-radius: 50px; background-color: ' . $t->color . '">';
            $second_td .= '<div class="" style="width:50px; height: 35px; border-radius: 50px; background-color: ' . $t->color . ';text-align:center;">';

            $second_td_print = "";
            if ($t->is_microtest == "Yes") {
                $second_td_print .= 'M';
            }
            if ($t->add_note !== "" && $t->add_note !== ".") {
                $second_td_print .= 'A';
            }
            $planText = "";
//            if ($t->plan_master_id == 1) {
            $planText = strtoupper(substr($t->plm_name, 0, 1));

//            } else if ($t->plan_master_id == 2) {
//                $planText = "G";
//            } else if ($t->plan_master_id == 3) {
//                $planText = "P";
//            }
            $tColor = "Black";
            if ($t->s_id == 2 || $t->s_id == 3) {
                $tColor = "white";
            }
            if ($second_td_print == "MA" || $second_td_print == "AM") {
//                $second_td .= '<div style="margin-top:0.5rem;margin-left: -1.25rem;color: black;display:inline-block;font-weight: bold;">' . $second_td_print;
                $second_td .= '<div style="margin-top:0.75rem;color: ' . $tColor . ';display:inline-block;font-weight: bold;">' . $second_td_print;
            } else {
//                $second_td .= '<div style="margin-top:0.5rem;margin-left: -0.5rem;color: black;display:inline-block;font-weight: bold;">' . $second_td_print;
                $second_td .= '<div style="margin-top:0.75rem;color: ' . $tColor . ';display:inline-block;font-weight: bold;">' . $second_td_print;
            }
            $second_td .= $planText;
            $second_td .= '</div>';
            $second_td .= '</div>';
            $second_td .= '</td>';
            $third_td = "";
            $third_td .= '<td id="arc_ref">' . $t->arc_ref . '</td>';
            $fourth_td = "";
            $fourth_td .= '<a href="' . site_url() . '/client_products/view/' . $t->cp_id . '">' . $t->cp_name . ' ' . $t->strength . $t->short_name . '</a>';
            $fifth_td = "";
            $fifth_td .= $t->batch_no;
            $sixth_td = "";
            $sixth_td .= $t->expiry_date;
            $seventh_td = "";
            $seventh_td .= $t->qty;
            $eighth_td = "";
            $eighth_td .= $t->packsize;
            $ninth_td = "";
            $ninth_td .= $t->short_name;
            $tenth_td = "";
            $tenth_td .= '<a href="' . site_url() . '/clients/view/' . $t->c_id . '">' . $t->c_code . ' - ' . $t->c_name . '</a>';
            $eleventh_td = "";
            $eleventh_td .= $t->username . ' ' . date('d-M-Y H:i:s', strtotime($t->created));
            $twelth_td = "";
            $twelth_td .= date('d/M/Y', strtotime($t->date));
            $thirtinth_td = "";
            $thirtinth_td .= $t->c_code;

            $coa_sent_date = "";
            $analysis_end_date = "";
            $analysis_start_date = "";
            $days_taken = $t->taken_analysis_days;


            if ($t->analysis_end_date !== "0000-00-00") {
                $analysis_end_date = date('d/M/Y', strtotime($t->analysis_end_date));
            }
            if ($t->analysis_start_date !== "0000-00-00") {
                $analysis_start_date = date('d/M/Y', strtotime($t->analysis_start_date));
            }
            if ($t->coa_sent_date !== "0000-00-00") {
                $coa_sent_date = date('d/M/Y', strtotime($t->coa_sent_date));
            }

            if ($t->status_master_id == 3) {
                $start_time = date('Y-m-d', strtotime($t->created));
                $end_time = date('Y-m-d', strtotime($t->coa_sent_date));
                $diff = strtotime($start_time) - strtotime($end_time);

                $holidays = array();

                $getWorkingDays = $this->getWorkingDays($start_time, $end_time, $holidays);

//                $days_taken .= " = " . ceil(abs($diff / 86400)) . " = " . $getWorkingDays;
                $days_taken = $getWorkingDays;
            } else {
                $start_time = date('Y-m-d', strtotime($t->created));
                $end_time = date('Y-m-d');
                $holidays = array();
                $days_taken = $this->getWorkingDays($start_time, $end_time, $holidays);
            }

            $fourteenth_td = "";
            if ($t->is_invoiced == 1) {
                $fourteenth_td .= "Yes";
            } else {
                $fourteenth_td .= "No";
            }


            $fiftheenth_td = "";
            $fiftheenth_td .= $analysis_end_date;
            $sixteenth_td = "";
            $sixteenth_td .= $coa_sent_date;
            $seventeenth_td = "";
            $seventeenth_td = $t->material_desc;
            $eighteenth_td = $t->add_note;

            $nineteenth_td = $analysis_start_date;
            $twenty_td = $days_taken;

            $row = array(
                $first_td,
                $second_td,
                $third_td,
                $fourth_td,
                $fifth_td,
                $sixth_td,
                $seventh_td,
                $eighth_td,
                $ninth_td,
                $tenth_td,
                $eleventh_td,
                $twelth_td,
                $thirtinth_td,
                $fourteenth_td,
                $fiftheenth_td,
                $sixteenth_td,
                $seventeenth_td,
                $eighteenth_td,
                $nineteenth_td,
                $twenty_td,
                $planText,
            );


            $output['aaData'][] = $row;
        }
        $output['start_date'] = $from_date;
        $output['end_date'] = $to_date;
        echo json_encode($output);
        $rResult->free_result();
    }

    function getWorkingDays($startDate, $endDate, $holidays)
    {
// do strtotime calculations just once
        $endDate = strtotime($endDate);
        $startDate = strtotime($startDate);

//The total number of days between the two dates. We compute the no. of seconds and divide it to 60*60*24
//We add one to inlude both dates in the interval.
        $days = ($endDate - $startDate) / 86400 + 1;

        $no_full_weeks = floor($days / 7);
        $no_remaining_days = fmod($days, 7);

//It will return 1 if it's Monday,.. ,7 for Sunday
        $the_first_day_of_week = date("N", $startDate);
        $the_last_day_of_week = date("N", $endDate);

//---->The two can be equal in leap years when february has 29 days, the equal sign is added here
//In the first case the whole interval is within a week, in the second case the interval falls in two weeks.
        if ($the_first_day_of_week <= $the_last_day_of_week) {
            if ($the_first_day_of_week <= 6 && 6 <= $the_last_day_of_week)
                $no_remaining_days--;
            if ($the_first_day_of_week <= 7 && 7 <= $the_last_day_of_week)
                $no_remaining_days--;
        } else {
// (edit by Tokes to fix an edge case where the start day was a Sunday
// and the end day was NOT a Saturday)         
// the day of the week for start is later than the day of the week for end         
            if ($the_first_day_of_week == 7) {
// if the start date is a Sunday, then we definitely subtract 1 day
                $no_remaining_days--;
                if ($the_last_day_of_week == 6) {
// if the end date is a Saturday, then we subtract another day
                    $no_remaining_days--;
                }
            } else {
// the start date was a Saturday (or earlier), and the end date was (Mon..Fri)
// so we skip an entire weekend and subtract 2 days
                $no_remaining_days -= 2;
            }
        }
//The no. of business days is: (number of weeks between the two dates) * (5 working days) + the remainder //---->february in none leap years gave a remainder of 0 but still calculated weekends between first and last day, this is one way to fix it
        $workingDays = $no_full_weeks * 5;
        if ($no_remaining_days > 0) {
            $workingDays += $no_remaining_days;
        }

//We subtract the holidays
        foreach ($holidays as $holiday) {
            $time_stamp = strtotime($holiday);
//If the holiday doesn't fall in weekend
            if ($startDate <= $time_stamp && $time_stamp <= $endDate && date("N", $time_stamp) != 6 && date("N", $time_stamp) != 7)
                $workingDays--;
        }

        return $workingDays;
    }

    function send_invoice($t_id, $data)
    {
        $this->db->where('id', $t_id);
        $this->db->update('arc_inventories', $data);
    }

    function get_testing_tracker_user($reference_no)
    {
        $this->db->select('a.*');
        $this->db->from('arc_inventories a');
        $this->db->where('a.arc_ref', $reference_no);
        return $this->db->get()->row();
    }

    function get_client_speci()
    {
        $this->db->select('*');
        $this->db->from('client_specification_master');
        return $this->db->get()->result();
    }

    function get_client_products($material_type_id, $client_id)
    {
        $this->db->select('cp.*, u.id as u_id, u.short_name');
        $this->db->from('client_products cp');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');

        $this->db->where('material_type_id', $material_type_id);

        $this->db->where('client_id', $client_id);
        $this->db->where('status_master_id', 1);
        $this->db->where('cp.is_delete', '0');
        return $this->db->get()->result();
    }

    function get_client_products_search($material_type_id, $client_id)
    {
        $this->db->select('cp.*, u.id as u_id, u.short_name, mt.prefix, mt.product_used_for');
        $this->db->from('client_products cp');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('material_types mt', 'mt.id = cp.material_type_id', 'left');
        if ($material_type_id != "") {
            $this->db->where('material_type_id', $material_type_id);
        }
        $this->db->where('client_id', $client_id);
        $this->db->where('status_master_id', 1);
        $this->db->where('cp.is_delete', '0');
        $this->db->order_by('mt.prefix', 'ASC');
        return $this->db->get()->result();
    }

    function get_specification_version($client_product_id)
    {
        $this->db->select('csv.*');
        $this->db->from('client_specification_versions csv');
        $this->db->join('client_specification_master csm', 'csm.specification_id = csv.client_specification_id');
        $this->db->join('client_products cp', 'cp.id   = csm.product_id');
        $this->db->where('cp.id', $client_product_id);
        $this->db->order_by("version", "desc");
        $this->db->limit(1);
        return $this->db->get()->result();
    }

    function get_product_from_reference($reference_no)
    {
        $this->db->select('ai.id,ai.arc_ref,ai.expiry_date,ai.batch_no,cp.name,cp.strength,cp.product_code,u.short_name,clients.client_code');
        $this->db->from('arc_inventories ai');
        $this->db->join('client_products cp', 'ai.client_product_id = cp.id', 'left');
        $this->db->join('clients', 'ai.client_id = clients.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->where('ai.arc_ref', $reference_no);
        $this->db->where('ai.is_delete', '0');
        $res = $this->db->get()->row();

        return $res;
    }

    function get_client_product_id($location_id)
    {
//        $this->db->select('client_product_id');
//        $this->db->from('arc_inventories');
//        $this->db->where('location_id', $location_id);
//        $this->db->where('is_delete', '0');
//        return $this->db->get()->result();
//        return $this->db->last_query();

        $this->db->select('a.client_product_id, a.location_id, a.is_delete, cp.id, cp.product_code');
        $this->db->from('arc_inventories a');
        $this->db->join('client_products cp', 'a.client_product_id = cp.id', 'right');
        $this->db->where('a.location_id', $location_id);
        $this->db->where('a.is_delete', '0');
        return $this->db->get()->result();
    }

//    function get_client_product_id($location_id) {
//        $this->db->select('client_product_id');
//        $this->db->from('arc_inventories');
//        $this->db->where('location_id', $location_id);
////        $this->db->where('is_delete', '0');
//        return $this->db->get()->result();
//    }

    function get_edit_client_products($material_type_id)
    {

        $this->db->select('*');
        $this->db->from('client_products');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function get_materials()
    {
        /* $this->db->distinct('year');
          $this->db->select('m.*, m.id as m_id, m_records.*');
          $this->db->from('material_types m');
          $this->db->join('material_type_records m_records', 'm.prefix = m_records.material_type_id');
          $this->db->where('m.is_delete', '0');
          $this->db->where('m_records.is_delete', '0');
          $this->db->where('m.product_used_for', 'Client Product');
          $this->db->order_by('m_records.year', 'desc'); */


        $sql = "SELECT DISTINCT `m_records`.`year`, `m`.*, `m`.`id` as m_id, `m_records`.* FROM (`material_types` m) JOIN `material_type_records` m_records ON `m`.`prefix` = `m_records`.`material_type_id` WHERE `m`.`is_delete` = '0' AND `m_records`.`is_delete` = '0' AND (`m`.`product_used_for` = 'Client Product' OR `m`.`product_used_for` = 'Both') ORDER BY `m`.`prefix` ASC, `m_records`.`year` DESC";
        $res = $this->db->query($sql);
//        $this->db->last_query();
        $materials_reocrds = $res->result();
        /* return $materials_reocrds; */
        $old_name = "";
        $add_material_type_records = array();
        $current_year = date("Y");

        $data = array();
        foreach ($materials_reocrds as $material) {

            if ($material->year === $current_year) {
                $data[] = $material->prefix;
            } else {
//                echo "Old records" . print_r($data) . "<br>";
                if (!in_array($material->prefix, $data)) {
                    $add_material_type_records[] = array(
                        "material_type_id" => $material->prefix,
                        "year" => $current_year,
                        "used_for" => 'Client Product',
                        "total_record" => '0',
                        'created' => date('Y-m-d H:i:s', time())
                    );
                    $data[] = $material->prefix;
                }
            }
        }

        foreach ($add_material_type_records as $add_record) {
            $this->db->insert('material_type_records', $add_record);
        }


        $this->db->select('m.*, m.id as m_id, m_records.*');
        $this->db->from('material_types m');
        $this->db->join('material_type_records m_records', 'm.prefix = m_records.material_type_id');
        $this->db->where('m.is_delete', '0');
        $this->db->where('m_records.is_delete', '0');

        $this->db->where('m_records.year', $current_year);
        $this->db->where('m.product_used_for', 'Client Product');
        $this->db->or_where('m.product_used_for', 'Both');
        $this->db->order_by('m_records.year', 'desc');


        $materials_reocrds = $this->db->get()->result();
//        echo $this->db->last_query();
        return $materials_reocrds;
    }

    function get_active_partners()
    {
        $this->db->select('*');
        $this->db->from('arc_partners');
        $this->db->where('is_delete', '0');
        $this->db->where('status', '1');
        return $this->db->get()->result();
    }

    function get_locations()
    {
        $this->db->select('*');
        $this->db->from('locations');
        $this->db->where('is_delete', '0');
//        $this->db->where('is_occupied', '0');
        return $this->db->get()->result();
    }

    function get_edit_locations($loc_id)
    {
        $this->db->select('*');
        $this->db->from('locations');
        $this->db->where('is_delete', '0');
        $this->db->where('is_occupied', '0');
        $this->db->or_where('id', $loc_id);
        return $this->db->get()->result();
    }

    function add_testing($testing, $year, $prefix, $material, $location_id, $location)
    {
        /* $this->db->insert('arc_inventories', $testing);

          $this->db->where('material_type_id', $prefix);
          $this->db->where('year', $year);
          $this->db->where('used_for', 'Client Product');
          $this->db->update('material_type_records', $material);

          $this->db->where('id', $location_id);
          $this->db->update('locations', $location); */
        /* $this->db->insert('arc_inventories', $testing); */

        /* $this->db->where('material_type_id', $prefix);
          $this->db->where('year', $year);
          $this->db->where('used_for', 'Client Product');
          $this->db->update('material_type_records', $material); */
        $year = date("Y");

        $data = array(
            "material_type_id" => $prefix,
            "year" => $year,
            "used_for" => 'Client Product',
        );

        $sql = $this->db->insert_string('material_type_records', $data) . ' ON DUPLICATE KEY UPDATE total_record = total_record + 1';
        $this->db->query($sql);

        $this->db->where('id', $location_id);
        $this->db->update('locations', $location);

        $this->db->insert('arc_inventories', $testing);
        return $id = $this->db->insert_id();
    }

    function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }

    function view_testing($id)
    {
        $this->db->select('a.*, c.id as c_id, c.name as c_name, m.id as m_id, m.name as m_name, ap.id as partner_id, ap.name as partner_name, cp.id as cp_id, cp.name as cp_name,cp.strength, c.id as c_id, c.name as c_name, u.id as u_id, u.short_name, loc.id as loc_id, loc.name as loc_name, s.id as s_id, s.name as s_name, p.id as p_id, p.name as p_name,user.username');
        $this->db->from('arc_inventories a');
        $this->db->join('material_types m', 'a.material_type_id = m.id', 'left');
        $this->db->join('client_products cp', 'a.client_product_id = cp.id', 'left');
        $this->db->join('clients c', 'a.client_id = c.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('locations loc', 'a.location_id = loc.id', 'left');
        $this->db->join('status_masters s', 'a.status_master_id = s.id', 'left');
        $this->db->join('plan_masters p', 'a.plan_master_id = p.id', 'left');
        $this->db->join('arc_partners ap', 'a.arc_partner_id = ap.id', 'left');
        $this->db->join('users user', 'user.id = a.created_by', 'left');
        $this->db->where('a.id', $id);
        $this->db->where('a.is_delete', '0');
        return $this->db->get()->result();
//        echo $this->db->last_query();
    }

    function print_worksheet_allow($testing_tracker_id, $data)
    {
        $this->db->where('id', $testing_tracker_id);
        $this->db->update('arc_inventories', $data);
    }

    function status_ongoing($t_id, $data)
    {
        $this->db->where('id', $t_id);
        $this->db->update('arc_inventories', $data);
    }

    function status_completed($t_id, $data)
    {
        $this->db->where('id', $t_id);
        $this->db->update('arc_inventories', $data);
    }

    /* Testing Tracker Result Entering to Approval Process Starts ** */

    function send_testing_for_result_review($t_id, $data)
    {
        $this->db->where('id', $t_id);
        $this->db->update('arc_inventories', $data);
    }

    function send_result_review_back($id, $data, $review)
    {
        $this->db->where('id', $id);
        $this->db->update('arc_inventories', $data);
        $this->db->insert('arc_logs', $review);
    }

    function send_result_for_approval($id, $data, $review)
    {
        $this->db->where('id', $id);
        $this->db->update('arc_inventories', $data);
        $this->db->insert('arc_logs', $review);
    }

    function approve_result_review($id, $data, $review)
    {
        $this->db->where('id', $id);
        $this->db->update('arc_inventories', $data);
        $this->db->insert('arc_logs', $review);
    }

    function get_result_review($id)
    {
        $this->db->select('comment');
        $this->db->from('arc_logs');
        $this->db->where('record_id', $id);
        $this->db->where('table_name', 'testing_tracker');
//        $this->db->order_by('id', 'DESC');
//        $this->db->limit('1');
        return $this->db->get()->result();
    }

    /* Testing Tracker Result Entering to Approval Process Ends ** */

    function update_testing($t_id, $testing, $year, $prefix, $material, $location_id, $new_location, $old_location_id, $old_location, $comment, $old_arc_ref, $new_arc_ref)
    {
        $this->db->where('id', $t_id);
        $this->db->update('arc_inventories', $testing);

        $this->db->where('id', $old_location_id);
        $this->db->update('locations', $old_location);

        $this->db->where('id', $location_id);
        $this->db->update('locations', $new_location);

        /* $this->db->where('material_type_id', $prefix);
          $this->db->where('year', $year);
          $this->db->where('used_for', 'Client Product');
          $this->db->update('material_type_records', $material); */
        $arc_ref = $old_arc_ref;
        if ($old_arc_ref !== $new_arc_ref) {
            $year = date("Y");

            $data = array(
                "material_type_id" => $prefix,
                "year" => $year,
                "used_for" => 'Client Product',
            );

            $sql = $this->db->insert_string('material_type_records', $data) . ' ON DUPLICATE KEY UPDATE total_record = total_record + 1';
            $this->db->query($sql);

            $this->db->select('total_record');
            $this->db->where('year', $year);
            $this->db->where('used_for', 'Client Product');
            $this->db->where('material_type_id', $prefix);
            $q = $this->db->get('material_type_records');
//if id is unique we want just one row to be returned
            $total_data = array_shift($q->result_array());

            $year = date("y");
            $pad_zero = strlen($total_data['total_record']);
            $final_ref_no = $total_data['total_record'];
            for ($i = $pad_zero; $i <= 4; $i++) {
                $final_ref_no = "0" . $final_ref_no;
            }
            $arc_ref = $year . $prefix . $final_ref_no;
            $this->db->where('id', $t_id);
            $testing = array(
                'arc_ref' => $arc_ref
            );
            $this->db->update('arc_inventories', $testing);
        }

        /* Comment */
//        if ($this->session->userdata('id') != 1) {
        $this->db->insert('arc_logs', $comment);
//        }

//        if ($this->session->userdata('id') != 1) {
        $all_users = $this->Users_model->get_all_user();
        // roles : 1. Administration, 2. QA
        //$all_users = $this->Users_model->get_user_by_role(2);


        foreach ($all_users as $user) {
            if ($user->id != $this->session->userdata('id')) {
                $notification[] = array(
                    'record_id' => $t_id,
                    'ref_number' => $arc_ref,
                    'user_id' => $user->id,
                    'module_id' => 'testing_tracker',
                    'action_type' => 'update',
                    'added_by' => $this->session->userdata('id'),
                    'is_read' => '0',
                );
            }
        }
        if (count($notification) > 0) {
            $this->Dashbord->add_notification($notification);
        }
//        }
    }

    function delete_testing($id, $data, $location_id, $location)
    {
        $this->db->where('id', $id);
        $this->db->update('arc_inventories', $data);

        $this->db->where('id', $location_id);
        $this->db->update('locations', $location);
    }

}

?>