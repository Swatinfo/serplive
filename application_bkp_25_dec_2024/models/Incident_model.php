<?php

class Incident_model extends CI_Model
{

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'incident');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_test_search($searchTerm, $not_in)
    {
        $this->db->select('ai.id,ai.arc_ref,ai.batch_no,ai.expiry_date,'
            . 'CONCAT_WS(" ", cp.name,cp.strength, u.short_name) as product_name');
        $this->db->from("arc_inventories ai");
        $this->db->join('client_products cp', 'ai.client_product_id = cp.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->like('arc_ref', $searchTerm, 'both');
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
        $this->db->like('arc_ref', $searchTerm, 'both');
        if (!empty($not_in)) {
            $this->db->where_not_in('arc_ref', $not_in);
        }
        $this->db->limit(5);
        return $this->db->get()->result();
    }

    public function get_incident_tests($id)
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

    public function get_material_tests($id)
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

    public function get_incident_capa_documents($id)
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


    public function get_incident_capa_documents_transaction($id)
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

    public function get_incident_documents($id)
    {
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', '6');
        $this->db->where('is_delete', '0');
        $res = $this->db->get();
        //        echo $this->db->last_query();
        return $res->result();
    }

    public function get_capa_reference($id)
    {
        $this->db->select('*,capa_master.id as master_id');
        $this->db->from('capa_master');
        $this->db->join('capa_transaction', 'capa_transaction.capa_master_id = capa_master.id');
        $this->db->where('capa_master.reference_id', $id);
        $this->db->where('capa_master.type', 5);
        $this->db->where('capa_master.is_delete', 0);
        $this->db->where('capa_transaction.is_delete', 0);
        $res = $this->db->get()->result();
        //        echo $this->db->last_query();

        return $res;
    }

    function save_incident($data)
    {
        $this->db->insert('incident_master', $data);
        return $this->db->insert_id();
    }

    public function update_incident($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('incident_master', $data);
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

    function get_specific_incident($id)
    {
        $this->db->select('*');
        $this->db->from('incident_master');
        $this->db->where('id', $id);
        $this->db->where('is_delete', 0);
        //        $this->db->where('document_master.type', '4');
        $res = $this->db->get();
        //        echo $this->db->last_query();
        return $res->result();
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

    function get_all_user_edit()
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

    function get_departments()
    {

        $this->db->select('g.*');
        $this->db->from('departments g');
        $this->db->where('g.is_delete', '0');
        $this->db->order_by('g.name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    function get_all_incidents()
    {

        $permissions = $this->get_permissions($this->session->userdata('id'));
        $aColumns = array(
            'inci.id',
            'inci.reference_no',
            'inci.category',
            'inci.i_type',
            'inci.testing_ref_no',
            'CONCAT_WS(cp.id, cp.name,cp.strength, u.short_name)',
            'ai.batch_no',
            'ai.expiry_date',
            'inci.maintainence_ref_no',
            'inci.created_date',
            'clients.client_code',
            'user.username',
        );
        $iDisplayStart = $this->input->get_post('iDisplayStart', true);
        $iDisplayLength = $this->input->get_post('iDisplayLength', true);
        $iSortCol_0 = $this->input->get_post('iSortCol_0', true);
        $iSortingCols = $this->input->get_post('iSortingCols', true);
        $sSearch = $this->input->get_post('sSearch', true);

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

        //        $this->db->order_by('inci.id');
        $this->db->order_by('inci.updated_date', 'DESC');
        if (isset($sSearch) && !empty($sSearch)) {
            $this->db->group_start();
            foreach ($aColumns as $key => $column) {
                $this->db->or_like($column, $this->db->escape_like_str($sSearch));
            }
            $this->db->group_end();
        }

        $this->db->select('SQL_CALC_FOUND_ROWS inci.*,user.username,ai.batch_no,ai.expiry_date,'
            . 'CONCAT_WS(cp.id, cp.name,cp.strength, u.short_name) as product_name,clients.client_code,', FALSE);
        $this->db->from('incident_master inci');

        $this->db->join('arc_inventories ai', 'FIND_IN_SET(ai.arc_ref, inci.testing_ref_no) > 0', 'left');
        $this->db->join('arc_maintenance am', 'FIND_IN_SET(am.arc_ref, inci.maintainence_ref_no) > 0', 'left');
        $this->db->join('client_products cp', 'ai.client_product_id = cp.id', 'left');
        $this->db->join('clients', 'ai.client_id = clients.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('users user', 'user.id = inci.created_by', 'left');
        $this->db->group_by('inci.id');



        $rResult = $this->db->get();
        $query = $this->db->last_query();
        if ($this->input->ip_address() == "103.86.16.141") {
            // echo $query;
        }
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

        foreach ($rResult->result_array() as $key => $inci) {
            $inci = (object) $inci;

            $first_td = "";
            if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td .= '<a href="' . site_url() . 'incident/view_incident/' . $inci->id . '" class="btn btn-primary">View</a>';
            }
            if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $title = "Edit";
                $class = "btn-primary";
                if ($inci->is_in_review == 1) {
                    $title = "Review";
                    $class = "btn-success";
                }
                if ($inci->is_in_for_approvel == 1) {
                    $title = "Approve";
                    $class = "btn-success";
                }
                if ($title == "Review" && $permissions->review_doc == 1) {
                    $first_td .= ' <a href="' . site_url() . 'incident/edit_incident/' . $inci->id . '" class="btn ' . $class . '">' . $title . '</a>';
                } else if ($title == "Approve" && $permissions->approve_doc == 1) {
                    $first_td .= ' <a href="' . site_url() . 'incident/edit_incident/' . $inci->id . '" class="btn ' . $class . '">' . $title . '</a>';
                } else if ($title == "Edit") {
                    $first_td .= '<a href="' . site_url() . 'incident/edit_incident/' . $inci->id . '" class="btn ' . $class . '">' . $title . '</a>';
                }
            }
            if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {

                $first_td .= " <button type='button' id='delete' class='btn btn-danger delete value='" . $inci->id . "'>Delete</button>";
            }
            if ($permissions->print_doc === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $style = "display:none;";
                if ($inci->is_level_1_approved == 1 && $inci->level_2_required == 0) {
                    $style = "";
                }

                if ($inci->is_level_1_approved == 1 && $inci->is_level_2_approved == 1) {
                    $style = "";
                }
                if ($inci->status == 1) {
                    $style = "display:none";
                }
                $first_td .= ' <a style="' . $style . '" target="_blank" href="' . site_url() . 'incident/print_incident/' . $inci->id . '" class="btn btn-Info">Print</a>';
            }

            $second_td = "";
            $second_td .= $inci->reference_no;

            $third_td = "";
            if ($inci->status == 1) {
                $third_td .= "Open";
            } elseif ($inci->status == 2) {
                $third_td .= "Close";
            }



            $fourth_td = "";
            $type = $inci->i_type;
            if ($type == 1) {
                $type = "Man";
            } elseif ($type == 2) {
                $type = "Materials";
            } elseif ($type == 3) {
                $type = "Method";
            } elseif ($type == 4) {
                $type = "Machines";
            } elseif ($type == 5) {
                $type = "Measurement";
            } elseif ($type == 6) {
                $type = "Mother Nature";
            }

            $fourth_td .= $type;


            $fifth_td = "";
            $fifth_td .= $inci->testing_ref_no;

            $sixth_td = "";
            $sixth_td .= $inci->client_code;

            $seventh_td = "";
            $seventh_td = $inci->username . " " . date('d-M-Y H:i:s', strtotime($inci->created_date));



            $row = array(
                $first_td,
                $second_td,
                $third_td,
                $fourth_td,
                $fifth_td,
                $sixth_td,
                $seventh_td,
            );



            $output['aaData'][] = $row;
        }
        echo json_encode($output);
    }
}
