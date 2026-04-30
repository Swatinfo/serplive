<?php

class Oos_model extends CI_Model
{

    public function get_all_oos()
    {
        $this->db->select('oos_master.*,users.username,clients.client_code');
        $this->db->from('oos_master');
        $this->db->join('users', 'users.id = oos_master.created_by');
        $this->db->join('arc_inventories', 'FIND_IN_SET(arc_inventories.arc_ref, oos_master.testing_ref_no) > 0');
        $this->db->join('clients', 'arc_inventories.client_id = clients.id');
        $this->db->where('oos_master.is_delete', 0);
        $this->db->group_by('oos_master.id');
        $this->db->order_by('updated_at', 'DESC');
        $res = $this->db->get();
//        echo $this->db->last_query();
        return $res->result();

    }

    function get_data()
    {
        $this->db->save_queries = true;

        $permissions = $this->get_permissions($this->session->userdata('id'));


        $iDisplayStart = $this->input->get_post('iDisplayStart', true);
        $iDisplayLength = $this->input->get_post('iDisplayLength', true);
        $iSortCol_0 = $this->input->get_post('iSortCol_0', true);
        $iSortingCols = $this->input->get_post('iSortingCols', true);
        $sSearch = $this->input->get_post('sSearch', true);

        $sEcho = $this->input->get_post('sEcho', true);


        if (isset($sSearch) && !empty($sSearch)) {
            $aColumns = array('oos_master.reference_no',
                'oos_master.testing_ref_no',
                'oos_master.maintainence_ref_no',
                'users.username',
                'clients.client_code',
            );
        } else {
            $aColumns = array('oos_master.reference_no',
                'oos_master.testing_ref_no',
                'oos_master.maintainence_ref_no',
                'users.username',
//                'clients.client_code',
            );
        }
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
        $this->db->where('oos_master.is_delete', '0');
        $this->db->order_by('oos_master.updated_at', 'DESC');

        if (isset($sSearch) && !empty($sSearch)) {

            $this->db->where('oos_maintainence_ref_no.is_delete', '0');
            $this->db->where('oos_testing_ref_no.is_delete', '0');


            $this->db->group_start();
            foreach ($aColumns as $key => $column) {
                $this->db->or_like($column, $this->db->escape_like_str($sSearch));
            }
            $this->db->group_end();
        }

//        $this->db->select('SQL_CALC_FOUND_ROWS oos_master.*,users.username,clients.client_code', FALSE);
        $this->db->select('SQL_CALC_FOUND_ROWS oos_master.*,users.username', FALSE);
        $this->db->from('oos_master');
        $this->db->join('users', 'users.id = oos_master.created_by');
        if (isset($sSearch) && !empty($sSearch)) {
            $this->db->join('oos_maintainence_ref_no', 'oos_maintainence_ref_no.master_id = oos_master.id', 'left');
            $this->db->join('arc_maintenance', 'arc_maintenance.id = oos_maintainence_ref_no.maintainence_id', 'left');
            $this->db->join('oos_testing_ref_no', 'oos_testing_ref_no.master_id = oos_master.id', 'left');
            $this->db->join('arc_inventories', 'arc_inventories.id = oos_testing_ref_no.arc_inventories_id', 'left');
//            $this->db->join('arc_inventories', 'FIND_IN_SET(arc_inventories.arc_ref, oos_master.testing_ref_no) > 0');
            $this->db->join('clients', 'arc_inventories.client_id = clients.id', 'left');
        }
        $this->db->group_by('oos_master.id');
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
            $oos = (object)$t;

            $title = "Edit";
            $class = "btn-primary";
            $display = "display:none;";


            if ($oos->is_level_1_approved == 1 && $oos->level_2_required == 0 && $oos->level_3_required == 0) {
                $display = "";
            }
            if ($oos->is_level_1_approved == 1 && $oos->is_level_2_approved == 1 && $oos->is_level_3_approved == 0) {
                $display = "";
            }
            if ($oos->is_level_1_approved == 1 && $oos->is_level_2_approved == 1 && $oos->is_level_3_approved == 1) {
                $display = "";
            }
            if ($oos->status == 1) {
                $display = "display:none;";
            }

            if ($oos->level_1_reviewed_by == 0 && $oos->is_in_review == 1) {
                $title = "Review";
                $class = "btn-success";
            } else if ($oos->level_1_approved_by == 0 && $oos->is_in_for_approvel == 1) {
                $title = "Approve";
                $class = "btn-success";
            } else {
                $title = "Edit";
                $class = "btn-primary";
            }


            if ($oos->level_2_required == 1) {


                if ($oos->level_2_reviewed_by == 0 && $oos->is_in_review == 1) {
                    $title = "Review";
                    $class = "btn-success";
                } else if ($oos->level_2_approved_by == 0 && $oos->is_in_for_approvel == 1) {
                    $title = "Approve";
                    $class = "btn-success";
                } else {
                    $title = "Edit";
                    $class = "btn-primary";
                }
            }
            if ($oos->level_3_required == 1) {


                if ($oos->level_3_reviewed_by == 0 && $oos->is_in_review == 1) {
                    $title = "Review";
                    $class = "btn-success";
                } else if ($oos->level_3_approved_by == 0 && $oos->is_in_for_approvel == 1) {
                    $title = "Approve";
                    $class = "btn-success";
                } else {
                    $title = "Edit";
                    $class = "btn-primary";
                }
            }
            $first_td = "";
            $second_td = "";
            $third_td = "";
            $fourth_td = "";
            $fifth_td = "";
            $sixth_td = "";
            if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td = "<a href='" . site_url() . "oos_master/view_oos/" . $oos->id . "' class='btn btn-primary'>View</a>";
            }
            if ($oos->is_final_set == 0) {
                if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {

                    if ($title == "Review" && $permissions->review_doc == 1) {
                        $first_td .= '<a href="' . site_url() . 'oos_master/edit_oos/' . $oos->id . '" class="btn ' . $class . '">' . $title . '</a>';
                    } else if ($title == "Approve" && $permissions->approve_doc == 1) {
                        $first_td .= '<a href="' . site_url() . 'oos_master/edit_oos/' . $oos->id . '" class="btn ' . $class . '">' . $title . '</a>';
                    } else if ($title == "Edit") {
                        $first_td .= '<a href="' . site_url() . 'oos_master/edit_oos/' . $oos->id . '" class="btn ' . $class . '">' . $title . '</a>';
                    }
                }
            }
            if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {

                $first_td .= '<button type="button" id="delete" class="btn btn-danger delete" value="' . $oos->id . '">Delete</button>';
            }
            if ($permissions->print_doc === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td .= '<a style="' . $display . '" target="_blank" href="' . site_url() . 'oos_master/print_oos/' . $oos->id . '" class="btn btn-Info">Print</a>';
            }
            $second_td = $oos->reference_no;
            if ($oos->status == 1) {
                $third_td = "Open";
            } else {
                $third_td = "Closed";
            }

            $fourth_td = $oos->testing_ref_no;
            $client_cods = "";
            $testing_ref_no = rtrim($oos->testing_ref_no, ',');

            $testing_ref_no = explode(",", $testing_ref_no);
            $this->db->select('clients.client_code');
            $this->db->from('arc_inventories');
            $this->db->join('clients', 'arc_inventories.client_id = clients.id');
            $this->db->where_in('arc_ref', $testing_ref_no);
            $this->db->group_by('clients.client_code');
            $query1 = $this->db->get();
            $query11 = $this->db->last_query();
            $ret = $query1->result();
            if (!empty($ret)) {
                foreach ($ret as $r) {
                    $client_cods .= $r->client_code . ",";
                }
            }
            $client_cods = rtrim($client_cods, ',');
//            $fifth_td = $oos->client_code;
            $fifth_td = $client_cods;
            $sixth_td = $oos->username . ' ' . date('d-M-Y H:i:s', strtotime($oos->created_at));

            $row = array(
                $first_td,
                $second_td,
                $third_td,
                $fourth_td,
                $fifth_td,
                $sixth_td,
            );


            $output['aaData'][] = $row;
        }

        echo json_encode($output);
        $rResult->free_result();
    }

    public
    function get_specific_oos($id)
    {
        $this->db->select('*,oos_master.id as oos_master_id,oos_transaction.id as oos_transaction_id');
        $this->db->from('oos_master');
        $this->db->join('oos_transaction', 'oos_transaction.master_id = oos_master.id');
//        $this->db->join('document_master', 'document_master.ref_id = oos_master.id','left');
        $this->db->where('oos_master.id', $id);
        $this->db->where('oos_master.is_delete', 0);
//        $this->db->where('document_master.type', '4');
        $res = $this->db->get();
//        echo $this->db->last_query();
        return $res->result();
    }

    public
    function get_oos_capa_documents($id)
    {
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', '4');
        $this->db->where('is_delete', '0');
        $res = $this->db->get();
//        echo $this->db->last_query();
        return $res->result();
    }

    public
    function get_oos_documents($id)
    {
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', '3');
        $this->db->where('is_delete', '0');
        $res = $this->db->get();
//        echo $this->db->last_query();
        return $res->result();
    }

    public
    function get_capa_reference($id)
    {
        $this->db->select('*,capa_master.id as master_id');
        $this->db->from('capa_master');
        $this->db->join('capa_transaction', 'capa_transaction.capa_master_id = capa_master.id');
        $this->db->where('capa_master.reference_id', $id);
        $this->db->where('capa_master.type', 3);
        $this->db->where('capa_master.is_delete', 0);
        $this->db->where('capa_transaction.is_delete', 0);
        $res = $this->db->get()->result();
//        echo $this->db->last_query();

        return $res;
    }

    public
    function get_oos_tests($id)
    {
        $ref_nos = $id;
        $ref_nos = rtrim($ref_nos, ',');
        $ref_nos = str_replace(",", "','", $ref_nos);

        $query = " Select ai.id,ai.arc_ref,ai.batch_no,ai.expiry_date, "
            . " CONCAT_WS(' ', cp.name,cp.strength, u.short_name) as product_name from arc_inventories ai "
            . " left join client_products cp on ai.client_product_id = cp.id "
            . " left join unit_masters u on cp.unit = u.id "
            . " where arc_ref in('" . $ref_nos . "') and ai.is_delete = 0";
        $query_res = $this->db->query($query);
//        echo $this->db->last_query();
        $res = $query_res->result();
        return $res;
    }

    public
    function get_material_tests($id)
    {
        $ref_nos = $id;
        $ref_nos = rtrim($ref_nos, ',');
        $ref_nos = str_replace(",", "','", $ref_nos);

        $query = " Select * from arc_maintenance"
            . " where arc_ref in('" . $ref_nos . "') and arc_maintenance.is_delete = 0";
        $query_res = $this->db->query($query);
//        echo $this->db->last_query();
        $res = $query_res->result();
        return $res;
    }

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'oos_master');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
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

    function get_test_search($searchTerm, $not_in)
    {
        $this->db->select('ai.id,ai.arc_ref,ai.batch_no,ai.expiry_date,'
            . 'CONCAT_WS(" ", cp.name,cp.strength, u.short_name) as product_name');
        $this->db->from("arc_inventories ai");
        $this->db->join('client_products cp', 'ai.client_product_id = cp.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->like('arc_ref', $searchTerm, 'both');
        $this->db->where('ai.is_delete', 0);
        if (!empty($not_in)) {
            $this->db->where_not_in('arc_ref', $not_in);
        }
        $this->db->limit(5);
        $res = $this->db->get()->result();
//            echo $this->db->last_query();
        return $res;
    }

    function get_maintainence_search($searchTerm, $not_in)
    {
        $this->db->select('*');
        $this->db->from("arc_maintenance");
        $this->db->where('is_delete', 0);
        $this->db->like('arc_ref', $searchTerm, 'both');
        if (!empty($not_in)) {
            $this->db->where_not_in('arc_ref', $not_in);
        }
        $this->db->limit(5);
        return $this->db->get()->result();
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

    public
    function save_oos($data)
    {
        $this->db->insert('oos_master', $data);
        return $this->db->insert_id();
    }

    public
    function update_oos($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('oos_master', $data);
    }

    public
    function save_oos_transaction($data)
    {
        $this->db->insert('oos_transaction', $data);
        return $this->db->insert_id();
    }

    public
    function update_oos_transaction($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('oos_transaction', $data);
    }

    function send_it_back($data, $id, $table)
    {
        $this->db->where('id', $id);
        $this->db->update($table, $data);
    }

    function send_for_review($data, $id, $table)
    {
        $this->db->where('id', $id);
        $this->db->update($table, $data);
    }

    function send_for_approval($data, $id, $table)
    {
        $this->db->where('id', $id);
        $this->db->update($table, $data);
    }

    function update_capa($data, $id, $table)
    {
        $this->db->where('id', $id);
        $this->db->update($table, $data);
//        echo $this->db->last_query();
    }

    function get_all_capa($id)
    {
        $this->db->select('*');
        $this->db->from('capa_transaction');
        $this->db->where('id', $id);
        $this->db->where('is_delete', 0);
        $query = $this->db->get();
        return $query->result();
    }

    public function get_oos_capa_documents_transaction($id)
    {
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', '4');
        $this->db->where('is_delete', '0');
        $res = $this->db->get();
//        echo $this->db->last_query();
        return $res->result();
    }

}

?>