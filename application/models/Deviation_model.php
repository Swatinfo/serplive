<?php

class Deviation_model extends CI_Model
{

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'deviation');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }


    function get_data()
    {
        $this->db->save_queries = false;

        $permissions = $this->get_permissions($this->session->userdata('id'));

        $aColumns = array('deviation_master.reference_no',
            'deviation_master.deviation_title',
            'deviation_master.classification_type',
            'users.username',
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
        $this->db->where('deviation_master.is_delete', '0');
        $this->db->order_by('deviation_master.updated_at', 'DESC');

        if (isset($sSearch) && !empty($sSearch)) {
            $this->db->group_start();
            foreach ($aColumns as $key => $column) {
                $this->db->or_like($column, $this->db->escape_like_str($sSearch));
            }
            $this->db->group_end();
        }

        $this->db->select('SQL_CALC_FOUND_ROWS deviation_master.*,users.username,clients.client_code', FALSE);
        $this->db->from('deviation_master');
        $this->db->join('users', 'users.id = deviation_master.change_initiator');
        $this->db->join('clients', 'clients.id = deviation_master.client_id', 'left');
        $this->db->group_by('deviation_master.id');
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
//        echo json_encode($output);
//        $rResult->free_result();
        foreach ($rResult->result_array() as $key => $t) {
            $changeMaster = (object)$t;

            $title = "Edit";
            $class = "btn-primary";
            $display = "display:none;";


            $first_td = "";
            $second_td = "";
            $third_td = "";
            $fourth_td = "";
            $fifth_td = "";
            $sixth_td = "";
            $seventh_td = "";
            $eighth_td = "";

            $fourth_td = "Created";
            if ($changeMaster->is_in_review == 1) {
                $title = "Review";
                $class = "btn-warning";
                $fourth_td = "In-Review";
            }
            if ($changeMaster->is_in_approval == 1) {
                $title = "Approve";
                $class = "btn-warning";
                $fourth_td = "In-Approval";
            }

            if ($changeMaster->is_approved == 1 && $changeMaster->is_decision_taken == 0) {
                $title = "Take Decision";
                $class = "btn-warning";
                $fourth_td = "Decision Pending";
            }

            if ($changeMaster->is_decision_taken == 1 && $changeMaster->change_decision == 1) {
                $title = "Complete Actions";
                $class = "btn-success";
                $fourth_td = "Action Pending";
            }

            if ($changeMaster->is_in_close == 1) {
                $title = "Close";
                $class = "btn-success";
                $fourth_td = "In-close";
            }
            if ($changeMaster->is_closed == 1) {
                $title = "";
                $class = "";
                $fourth_td = "Closed";
            }

            if ($changeMaster->is_closed == 1) {
                $title = "Print";
                $class = "btn-info";
                $fourth_td = "Closed";
            }


            if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1'
                || $this->session->userdata('group_name') === 'Administration') {
                $first_td = "<a href='" . site_url() . "deviation/view_deviation/" . $changeMaster->id . "' class='btn btn-primary'>View</a>";
            }

            if (($permissions->edit_rec === '1' && $changeMaster->is_in_review == 0 && $changeMaster->is_in_approval == 0
                    && $changeMaster->is_approved == 0) || ($this->session->userdata('is_sys_admin') === '1'
                    || $this->session->userdata('group_name') === 'Administration')) {
                if ($title == "Edit") {
                    $first_td .= ' <a href="' . site_url() . 'deviation/edit_deviation/' . $changeMaster->id . '" class="btn ' . $class . '">' . $title . '</a>';
                }
            }
            if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1'
                || $this->session->userdata('group_name') === 'Administration') {
                if ($changeMaster->is_closed == 1) {
                    if ($title == "Print") {
                        $first_td .= ' <a target="_blank" href="' . site_url() . 'deviation/print_deviation/' . $changeMaster->id . '" class="btn ' . $class . '">' . $title . '</a>';
                    }
                }
            }

            if ($permissions->review_doc === '1' || $this->session->userdata('is_sys_admin') === '1'
                || $this->session->userdata('group_name') === 'Administration') {
                if ($title == "Review") {
                    if ($this->session->userdata('id') != $changeMaster->created_by || $this->session->userdata('is_sys_admin') == 1) {
                        $first_td .= ' <a href="' . site_url() . 'deviation/edit_deviation/' . $changeMaster->id . '" class="btn ' . $class . '">' . $title . '</a>';
                    }
                }
            }
            if ($permissions->approve_doc === '1' || $this->session->userdata('is_sys_admin') === '1'
                || $this->session->userdata('group_name') === 'Administration') {
                if ($title == "Approve") {
                    if ($this->session->userdata('id') != $changeMaster->created_by || $this->session->userdata('is_sys_admin') == 1) {
                        $first_td .= ' <a href="' . site_url() . 'deviation/edit_deviation/' . $changeMaster->id . '" class="btn ' . $class . '">' . $title . '</a>';
                    }
                }
            }

            if ($permissions->approve_doc === '1' || $this->session->userdata('is_sys_admin') === '1'
                || $this->session->userdata('group_name') === 'Administration') {
                if ($title == "Take Decision") {
                    if ($this->session->userdata('id') != $changeMaster->created_by || $this->session->userdata('is_sys_admin') == 1) {
                        $first_td .= ' <a href="' . site_url() . 'deviation/edit_deviation/' . $changeMaster->id . '" class="btn ' . $class . '">' . $title . '</a>';
                    }
                }
            }
            if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1'
                || $this->session->userdata('group_name') === 'Administration') {
                if ($title == "Complete Actions") {
                    $first_td .= ' <a href="' . site_url() . 'deviation/edit_deviation/' . $changeMaster->id . '" class="btn ' . $class . '">' . $title . '</a>';
                }
            }
            if ($permissions->close_doc === '1' || $this->session->userdata('is_sys_admin') === '1'
                || $this->session->userdata('group_name') === 'Administration') {
                if ($title == "Close") {
                    if ($this->session->userdata('id') != $changeMaster->created_by || $this->session->userdata('is_sys_admin') == 1) {
                        $first_td .= ' <a href="' . site_url() . 'deviation/edit_deviation/' . $changeMaster->id . '" class="btn ' . $class . '">' . $title . '</a>';
                    }
                }
            }


            if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1'
                || $this->session->userdata('group_name') === 'Administration') {
                $first_td .= ' <input type="hidden" name="name" id="name" value="' . $changeMaster->deviation_ref_no . '" />';
                $first_td .= ' <button type="button" id="delete" class="btn btn-danger delete" value="' . $changeMaster->id . '">Delete</button>';
            }


            $second_td = $changeMaster->deviation_ref_no;
            $fifth_td = "";
//1-Minor Permanent,2-Major Permanent, 3- Minor Temporary,4- Major Temporary
            if ($changeMaster->is_closed == 1) {
                if ($changeMaster->final_classification_type == 1) {
                    $third_td = "Critical";
                } elseif ($changeMaster->final_classification_type == 2) {
                    $third_td = "Major";
                } elseif ($changeMaster->final_classification_type == 3) {
                    $third_td = "Minor";
                }
                $fifth_td = date("d-M-Y", strtotime($changeMaster->closed_date));
            } else {
                if ($changeMaster->classification_type == 1) {
                    $third_td = "Critical";
                } elseif ($changeMaster->classification_type == 2) {
                    $third_td = "Major";
                } elseif ($changeMaster->classification_type == 3) {
                    $third_td = "Minor";
                }
            }
//
//            $fourth_td = "Other";

            $sixth_td = date("d-M-Y", strtotime($changeMaster->implementation_target_date));

            if ($changeMaster->client_code == "") {
                $seventh_td = PRODUCT_NAME ;
            } else {
                $seventh_td = $changeMaster->client_code;
            }

            $eighth_td = $changeMaster->username . ' ' . date('d-M-Y H:i:s', strtotime($changeMaster->initial_date));

            $row = array(
                $first_td,
                $second_td,
                $third_td,
                $fourth_td,
                $fifth_td,
                $sixth_td,
                $seventh_td,
                $eighth_td
            );


            $output['aaData'][] = $row;
        }

        echo json_encode($output);
        $rResult->free_result();
    }

    function get_deviation_master($id)
    {
        $this->db->select('*');
        $this->db->from('deviation_master');
        $this->db->where('deviation_master.is_delete', '0');
        $this->db->where('deviation_master.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    function get_edit_deviation_files($id, $type, $master_id)
    {
        $this->db->select('*');
        $this->db->from('deviation_master_documents');
        $this->db->where('deviation_master_documents.is_delete', '0');
        $this->db->where('deviation_master_documents.deviation_master_id', $master_id);
        $this->db->where('deviation_master_documents.document_type', $type);
        if ($type == 1) {
            $this->db->where('deviation_master_documents.stationery_id', $id);
        } else if ($type == 2) {
            $this->db->where('deviation_master_documents.action_id', $id);
        }
        $query = $this->db->get();
        return $query->result();
    }

    function get_edit_deviation_stationery($id)
    {
        $this->db->select('*');
        $this->db->from('deviation_master_stationery');
        $this->db->where('deviation_master_stationery.is_delete', '0');
        $this->db->where('deviation_master_stationery.deviation_master_id', $id);
        $query = $this->db->get();
        return $query->result();
    }


    function get_edit_deviation_actions($id)
    {
        $this->db->select('*');
        $this->db->from('deviation_master_actions');
        $this->db->where('deviation_master_actions.is_delete', '0');
        $this->db->where('deviation_master_actions.deviation_master_id', $id);
        $query = $this->db->get();
        return $query->result();
    }

    function get_edit_deviation_test_ref_no($id)
    {
        $this->db->select('GROUP_CONCAT(stock_reference_no) AS stock_reference_no,GROUP_CONCAT(product) AS product,GROUP_CONCAT(batch_no) AS batch_no', FALSE);
        $this->db->from('deviation_ref_nos');
        $this->db->join('deviation_master as ccm', 'ccm.id = deviation_ref_nos.deviation_master_id', 'left');
        $this->db->where('deviation_ref_nos.deviation_master_id', $id);
        $this->db->where('deviation_ref_nos.is_deleted', 0);
        $this->db->group_by('deviation_ref_nos.deviation_master_id');
        $query = $this->db->get();
        return $query->row();
    }

    function get_edit_deviation_test_ref_no_all($id)
    {
        $this->db->select('deviation_ref_nos.*');
        $this->db->from('deviation_ref_nos');
        $this->db->join('deviation_master as ccm', 'ccm.id = deviation_ref_nos.deviation_master_id', 'left');
        $this->db->where('deviation_ref_nos.deviation_master_id', $id);
        $this->db->where('deviation_ref_nos.is_deleted', 0);
//        $this->db->group_by('deviation_ref_nos.deviation_master_id');
        $query = $this->db->get();
        return $query->result();
    }

    function get_edit_deviation_equipment_ref_no($id)
    {
        $this->db->select('GROUP_CONCAT(maintainence_ref_no) AS maintainence_ref_no,GROUP_CONCAT(equipment_details) AS equipment_details', FALSE);
        $this->db->from('deviation_maintainance_ref_nos');
        $this->db->join('deviation_master as ccm', 'ccm.id = deviation_maintainance_ref_nos.deviation_master_id', 'left');
        $this->db->where('deviation_maintainance_ref_nos.deviation_master_id', $id);
        $this->db->where('deviation_maintainance_ref_nos.is_deleted', 0);
        $this->db->group_by('deviation_maintainance_ref_nos.deviation_master_id');
        $query = $this->db->get();
        return $query->row();
    }

    function get_edit_deviation_equipment_ref_no_all($id)
    {
        $this->db->select('deviation_maintainance_ref_nos.*');
        $this->db->from('deviation_maintainance_ref_nos');
        $this->db->join('deviation_master as ccm', 'ccm.id = deviation_maintainance_ref_nos.deviation_master_id', 'left');
        $this->db->where('deviation_maintainance_ref_nos.deviation_master_id', $id);
        $this->db->where('deviation_maintainance_ref_nos.is_deleted', 0);
//        $this->db->group_by('deviation_maintainance_ref_nos.deviation_master_id');
        $query = $this->db->get();
        return $query->result();
    }

    function get_all_user()
    {
        $this->db->select('u.*, g.name, user.username as u_username,d.name as department_name');
        $this->db->from('users u');
        $this->db->join('groups_lims g', 'u.group_id = g.id', 'left');
        $this->db->join('departments d', 'u.departments_id = d.id', 'left');
        $this->db->join('users user', 'u.created_by = user.id', 'left');
        $this->db->where('u.is_delete', '0');
        $this->db->where('u.status', '1');
//        $this->db->where('u.is_sys_admin', '0');
//        $this->db->where('g.is_delete', '0');
        $this->db->order_by('d.name', 'DESC');
        $this->db->order_by('u.username', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    function get_departments()
    {

        $this->db->select('g.*');
        $this->db->from('departments g');
        $this->db->where('g.is_delete', '0');
        $this->db->order_by('g.name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    function get_add_impact_of_changes_master()
    {
        $this->db->select('icm.id,icm.change_type');
        $this->db->from("deviation_impact_changes_master icm");
        $this->db->where('icm.is_delete', 0);
        $res = $this->db->get()->result();
//            echo $this->db->last_query();
        return $res;
    }

    function get_add_impact_of_changes_child($id)
    {
        $this->db->select('icc.id,icc.deviation_impact_change_master_id,icc.child_change_type,icc.has_date,icc.is_other');
        $this->db->from("deviation_impact_changes_child icc");
        $this->db->join('deviation_impact_changes_master icm', 'icm.id = icc.deviation_impact_change_master_id', 'left');
        $this->db->where('icm.is_delete', 0);
        $this->db->where('icc.is_delete', 0);
        $this->db->where('icc.deviation_impact_change_master_id', $id);
        $res = $this->db->get()->result();
//            echo $this->db->last_query();
        return $res;
    }


    function get_edit_impact_of_changes_child_print($id, $deviation_master_id)
    {
        $this->db->select('icc.id,icc.deviation_impact_change_master_id,icc.child_change_type,icc.has_date,icc.is_other,cmc.id as record_id,cmc.is_checked,cmc.text,cmc.description,cmc.implementation_date');
        $this->db->from("deviation_impact_changes_child icc");
        $this->db->join('deviation_impact_changes_master icm', 'icm.id = icc.deviation_impact_change_master_id', 'left');
        $this->db->join('deviation_master_changes cmc', 'cmc.deviation_impact_child_id = icc.id', 'left');
        $this->db->where('cmc.is_delete', 0);
        $this->db->where('icm.is_delete', 0);
        $this->db->where('icc.is_delete', 0);
        $this->db->where('icc.deviation_impact_change_master_id', $id);
        $this->db->where('cmc.deviation_master_id', $deviation_master_id);
        $res = $this->db->get()->result();
//            echo $this->db->last_query();
        return $res;
    }

    function get_edit_impact_of_changes_child($id, $deviation_master_id)
    {
//        $this->db->save_queries = true;
        $this->db->select('icc.id,icc.deviation_impact_change_master_id,icc.child_change_type,icc.has_date,icc.is_other,cmc.id as record_id,cmc.is_checked,cmc.text,cmc.description,cmc.implementation_date');
        $this->db->from("deviation_impact_changes_child icc");
        $this->db->join('deviation_impact_changes_master icm', 'icm.id = icc.deviation_impact_change_master_id', 'left');
        $this->db->join('deviation_master_changes cmc', "icc.id = cmc.deviation_impact_child_id AND cmc.deviation_master_id = $deviation_master_id AND cmc.is_delete = 0", 'left');
//        $this->db->where('cmc.is_delete', 0);
        $this->db->where('icm.is_delete', 0);
        $this->db->where('icc.is_delete', 0);
        $this->db->where('icc.deviation_impact_change_master_id', $id);
//        $this->db->where('cmc.deviation_master_id', $deviation_master_id);
        $res = $this->db->get()->result();
//        echo $this->db->last_query();
        return $res;
    }

    function get_add_impact_of_changes()
    {
//        $this->db->save_queries = true;
        $this->db->select('icm.id as master_id,icm.change_type,icc.id as child_id,icc.deviation_impact_change_master_id,icc.child_change_type,icc.has_date,icc.is_other');
        $this->db->from("deviation_impact_changes_child icc");
        $this->db->join('deviation_impact_changes_master icm', 'icm.id = icc.deviation_impact_change_master_id', 'left');
        $this->db->where('icm.is_delete', 0);
        $this->db->where('icc.is_delete', 0);
        $res = $this->db->get()->result();
//        echo $this->db->last_query();
        return $res;
    }

    function get_test_search($searchTerm, $not_in, $client_id)
    {
        $this->db->select('sm.id,sm.stock_reference_no,sm.batch_no,sm.actual_expiry as expiry_date,'
            . 'CONCAT_WS(" ", cp.name,cp.strength, u.short_name) as product_name');
        $this->db->from("stock_master sm");
        $this->db->join('client_products cp', 'sm.product_id = cp.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->like('stock_reference_no', $searchTerm, 'both');
        $this->db->where('sm.is_delete', 0);
        $this->db->where('cp.client_id', $client_id);
        if (!empty($not_in)) {
            $this->db->where_not_in('stock_reference_no', $not_in);
        }
        $this->db->limit(5);
        $res = $this->db->get()->result();
//            echo $this->db->last_query();
        return $res;
    }
    function get_test_search_stability($searchTerm, $not_in, $client_id)
    {
        $this->db->select('sm.id,sm.arc_ref,sm.batch_no,sm.expiry_date,'
            . 'CONCAT_WS(" ", cp.name,cp.strength, u.short_name) as product_name');
        $this->db->from("stability_master sm");
        $this->db->join('client_products cp', 'sm.client_product_id = cp.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->like('arc_ref', $searchTerm, 'both');
        $this->db->where('sm.is_delete', 0);
        $this->db->where('cp.client_id', $client_id);
        if (!empty($not_in)) {
            $this->db->where_not_in('arc_ref', $not_in);
        }
        $this->db->limit(5);
        $res = $this->db->get()->result();
//            echo $this->db->last_query();
        return $res;
    }

    function get_print_users()
    {
        $this->db->select('u.*, g.name, user.username as u_username,d.name as department_name');
        $this->db->from('users u');
        $this->db->join('groups_lims g', 'u.group_id = g.id', 'left');
        $this->db->join('departments d', 'u.departments_id = d.id', 'left');
        $this->db->join('users user', 'u.created_by = user.id', 'left');
//        $this->db->where('u.is_delete', '0');
//        $this->db->where('u.status', '1');
//        $this->db->where('u.is_sys_admin', '0');
//        $this->db->where('g.is_delete', '0');
        $this->db->order_by('d.name', 'DESC');
        $this->db->order_by('u.username', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    function view_deviation($id)
    {
        $this->db->select('cm.*,ct.*, user.username as capa_creator,user1.username as capa_owner_name,ct.created_by as capa_tran_created_by');
        $this->db->from('capa_master cm');
        $this->db->join('capa_transaction ct', 'ct.capa_master_id = cm.id', 'left');
        $this->db->join('users user', 'cm.created_by = user.id', 'left');
        $this->db->join('users user1', 'ct.capa_owner = user1.id', 'left');
        $this->db->where('cm.id', $id);
        $this->db->where('cm.is_delete', '0');
        return $this->db->get()->result();
    }

    function delete_deviation($id, $data, $comment, $commentTransaction)
    {
        $this->db->where('id', $id);
        $this->db->update('capa_master', $data);
        $this->db->insert('arc_logs', $comment);

        $this->db->where('capa_master_id', $id);
        $this->db->update('capa_transaction', $data);
        $this->db->insert('arc_logs', $commentTransaction);

    }

    function save_file_upload($data)
    {
        $this->db->insert('deviation_master_documents', $data);
        $name = $data['name'];
        $docType = "";
        if ($data['document_type'] == 1) {
            $docType = " Stationery ";
        } else if ($data['document_type'] == 2) {
            $docType = " Action ";
        }
        $comment = array(
            'table_name' => 'deviation_master',
            'record_id' => $data['deviation_master_id'],
            'user_id' => $this->session->userdata('id'),
            'activity' => "$docType document $name added",
            'created' => date("Y-m-d H:i:s")
        );
        $this->enter_comment($comment);
    }

    function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }

    function get_review($id, $table)
    {
//        echo '<br /><br /> \n\n select if( comment="",activity,comment ) as comment,DATE_FORMAT(created,"%d-%b-%Y %H:%i:%s") as created from arc_logs where record_id =  ' . $id . ' and table_name = "' . $table . '"';
        $res = $this->db->query('select if( comment="",activity,comment ) as comment,DATE_FORMAT(created,"%d-%b-%Y %H:%i:%s") as created from arc_logs where record_id =  ' . $id . ' and table_name = "' . $table . '" order by id asc');
        $res = $res->result();
        return $res;
    }

    function remove_single_stationery($id, $name, $master_id)
    {

        $this->db->set('is_delete', '1');
        $this->db->set('deleted_at', date("Y-m-d H:i:s"));
        $this->db->set('deleted_by', $this->session->userdata('id'));
        $this->db->where('id', $id);
        $this->db->update('deviation_master_documents');

        $comment = array(
            'table_name' => 'deviation_master',
            'record_id' => $master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "Stationery document $name deleted",
            'created' => date("Y-m-d H:i:s")
        );
        $this->enter_comment($comment);
        return true;
    }

    function remove_main_stationery($id, $name, $master_id)
    {
        $this->db->set('is_delete', '1');
        $this->db->set('deleted_at', date("Y-m-d H:i:s"));
        $this->db->set('deleted_by', $this->session->userdata('id'));
        $this->db->where('id', $id);
        $this->db->update('deviation_master_stationery');

        $this->db->set('is_delete', '1');
        $this->db->set('deleted_at', date("Y-m-d H:i:s"));
        $this->db->set('deleted_by', $this->session->userdata('id'));
        $this->db->where('stationery_id', $id);
        $this->db->update('deviation_master_documents');

        $comment = array(
            'table_name' => 'deviation_master',
            'record_id' => $master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "Stationery $name deleted",
            'created' => date("Y-m-d H:i:s")
        );
        $this->enter_comment($comment);
        return true;
    }

    function remove_single_action($id, $name, $master_id)
    {
        $this->db->set('is_delete', '1');
        $this->db->set('deleted_at', date("Y-m-d H:i:s"));
        $this->db->set('deleted_by', $this->session->userdata('id'));
        $this->db->where('id', $id);
        $this->db->update('deviation_master_documents');

        $comment = array(
            'table_name' => 'deviation_master',
            'record_id' => $master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "Action document $name deleted",
            'created' => date("Y-m-d H:i:s")
        );
        $this->enter_comment($comment);
        return true;
    }

    function remove_main_action($id, $name, $master_id)
    {
        $this->db->set('is_delete', '1');
        $this->db->set('deleted_at', date("Y-m-d H:i:s"));
        $this->db->set('deleted_by', $this->session->userdata('id'));
        $this->db->where('id', $id);
        $this->db->update('deviation_master_actions');

        $this->db->set('is_delete', '1');
        $this->db->set('deleted_at', date("Y-m-d H:i:s"));
        $this->db->set('deleted_by', $this->session->userdata('id'));
        $this->db->where('action_id', $id);
        $this->db->update('deviation_master_documents');

        $comment = array(
            'table_name' => 'deviation_master',
            'record_id' => $master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "Action $name deleted",
            'created' => date("Y-m-d H:i:s")
        );
        $this->enter_comment($comment);
        return true;
    }

    function remove_capa($id, $name, $master_id)
    {
        $this->db->set('is_delete', '1');
        $this->db->set('deleted_at', date("Y-m-d H:i:s"));
        $this->db->set('deleted_by', $this->session->userdata('id'));
        $this->db->where('id', $id);
        $this->db->update('capa_transaction');


        $comment = array(
            'table_name' => 'deviation_master',
            'record_id' => $master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "CAPA $name deleted",
            'created' => date("Y-m-d H:i:s")
        );
        $this->enter_comment($comment);
        return true;
    }

    function remove_single_capa_file($id, $name, $master_id)
    {
        $this->db->set('is_delete', '1');
//        $this->db->set('deleted_at', date("Y-m-d H:i:s"));
//        $this->db->set('deleted_by', $this->session->userdata('id'));
        $this->db->where('id', $id);
        $this->db->update('document_master');


        $comment = array(
            'table_name' => 'deviation_master',
            'record_id' => $master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "CAPA files $name deleted",
            'created' => date("Y-m-d H:i:s")
        );
        $this->enter_comment($comment);
        return true;
    }

    public function get_deviation_capa_document($id)
    {
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', 4);
        $this->db->where('sub_type', 'capa_files');
        $this->db->where('is_delete', 0);
        $query = $this->db->get();
//        echo $this->db->last_query();
        return $query->result();
    }


    public function get_deviation_capa($id)
    {
        $this->db->select('capa_transaction.*,capa_master.capa_reference_no,capa_master.id as main_capa_id');
        $this->db->from('capa_transaction');
        $this->db->join('capa_master', 'capa_master.id = capa_transaction.capa_master_id');
        $this->db->join('deviation_master', 'deviation_master.id = capa_master.reference_id');

        $this->db->where_in('capa_master.type', 2);
        $this->db->where('deviation_master.id', $id);
        $this->db->where('capa_master.reference_id', $id);

        $this->db->where('deviation_master.is_delete', 0);
        $this->db->where('capa_transaction.is_delete', 0);
        $this->db->where('capa_master.is_delete', 0);

        $this->db->group_by('capa_transaction.id');
        $query = $this->db->get();
//        echo $this->db->last_query();
        return $query->result();
    }


}