<?php

class Audit_model extends CI_Model
{

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'audit');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    public function get_all_audit_transactions($id)
    {

        $this->db->select('audit_transaction.*');
        $this->db->from('audit_transaction');
        $this->db->where('audit_master_id', $id);
        $this->db->where('audit_transaction.is_delete', 0);
        $query = $this->db->get();
        return $query->result();
    }

    public function get_audit_capa_documents($id)
    {
        $this->db->select('document_master.*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where_in('type', array(8, 9, 10));
        $this->db->where('sub_type = ', 'capa_files');
        $this->db->where('is_delete', 0);
        $query = $this->db->get();
//        echo $this->db->last_query();
        return $query->result();
    }

    public function get_audit_documents($id, $audit_details_files)
    {
        $this->db->select('document_master.*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where_in('type', array(8, 9, 10));
        $this->db->group_start();
        $this->db->where('sub_type = ', $audit_details_files);
        $this->db->where('is_delete', 0);
        $this->db->group_end();
        $query = $this->db->get();
//        echo $this->db->last_query();
        return $query->result();
    }

    function save_audit($data)
    {
        $this->db->insert('audit_master', $data);
        return $this->db->insert_id();
    }

    function save_audit_transaction($data)
    {
        $this->db->insert('audit_transaction', $data);
        return $this->db->insert_id();
    }

    public function update_audit($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('audit_master', $data);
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
        $this->db->select('capa_transaction.*,capa_master.capa_reference_no');
        $this->db->from('capa_transaction');
        $this->db->join('capa_master', 'capa_master.id = capa_transaction.capa_master_id');
        $this->db->join('audit_transaction', 'audit_transaction.id = capa_master.reference_id');

        $this->db->where_in('capa_master.type', array(7, 8, 9));
        $this->db->where('audit_transaction.id', $id);
        $this->db->where('capa_master.reference_id', $id);

        $this->db->where('audit_transaction.is_delete', 0);
        $this->db->where('capa_transaction.is_delete', 0);
        $this->db->where('capa_master.is_delete', 0);

        $this->db->group_by('capa_transaction.id');
        $query = $this->db->get();
//        echo $this->db->last_query();
        return $query->result();
    }

    function get_specific_audit($id)
    {
        $this->db->select('*');
        $this->db->from('audit_master');
        $this->db->where('id', $id);
        $this->db->where('is_delete', 0);
//        $this->db->where('document_master.type', '2');
        $res = $this->db->get();
//        echo $this->db->last_query();
        return $res->result();
    }

    function get_all_user($show_all = "")
    {
        $this->db->select('u.*, g.name, user.username as u_username,d.name as department_name');
        $this->db->from('users u');
        $this->db->join('groups_lims g', 'u.group_id = g.id', 'left');
        $this->db->join('departments d', 'u.departments_id = d.id', 'left');
        $this->db->join('users user', 'u.created_by = user.id', 'left');
        $this->db->where('u.is_delete', '0');
        if ($show_all == "") {
            $this->db->where('u.status', '1');
        }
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

    function get_all_audits()
    {

        $permissions = $this->get_permissions($this->session->userdata('id'));
        $aColumns = array('audit.id',
            'audit.arc_ref_no',
            'audit.audit_date',
            'audit.type',
            'audit.created_date',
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

//        $this->db->order_by('devi.id');
        $this->db->order_by('audit.updated_date', 'DESC');
        if (isset($sSearch) && !empty($sSearch)) {
            $this->db->group_start();
            foreach ($aColumns as $key => $column) {
                if ($column != "audit.type") {

                    $this->db->or_like($column, $this->db->escape_like_str($sSearch));
                }
            }
            $this->db->group_end();
        }

        $this->db->select('SQL_CALC_FOUND_ROWS audit.*,user.username,', FALSE);
        $this->db->from('audit_master audit');
        $this->db->join('users user', 'user.id = audit.created_by', 'left');
        $this->db->where('audit.is_delete', 0);


        $rResult = $this->db->get();
        $query = $this->db->last_query();
//        echo $query;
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

        foreach ($rResult->result_array() as $key => $devi) {
            $devi = (object)$devi;

            $first_td = "";
            if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td .= '<a href="' . site_url() . 'audit/view_audit/' . $devi->id . '" class="btn btn-primary">View</a>';
            }
            if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $title = "Edit";
                $class = "btn-primary";
                if ($devi->is_in_review == 1) {
                    $title = "Review";
                    $class = "btn-success";
                }
                if ($devi->is_in_for_approvel == 1) {
                    $title = "Approve";
                    $class = "btn-success";
                }
                if ($title == "Review" && $permissions->review_doc == 1) {
                    $first_td .= ' <a href="' . site_url() . 'audit/edit_audit/' . $devi->id . '" class="btn ' . $class . '">' . $title . '</a>';
                } else if ($title == "Approve" && $permissions->approve_doc == 1) {
                    $first_td .= ' <a href="' . site_url() . 'audit/edit_audit/' . $devi->id . '" class="btn ' . $class . '">' . $title . '</a>';
                } else if ($title == "Edit") {
                    if($devi->is_approved == 0) {
                        $first_td .= '<a href="' . site_url() . 'audit/edit_audit/' . $devi->id . '" class="btn ' . $class . '">' . $title . '</a>';
                    }
                }
            }
            if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {

                $first_td .= " <button type='button' id='delete' class='btn btn-danger delete value='" . $devi->id . "'>Delete</button>";
            }
            if ($permissions->print_doc === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $style = "display:none;";
                if ($devi->is_level_1_approved == 1) {
                    $style = "";
                }

                $first_td .= ' <a style="' . $style . '" target="_blank" href="' . site_url() . 'audit/print_audit/' . $devi->id . '" class="btn btn-Info">Print</a>';
            }

            $second_td = "";
            $second_td .= $devi->arc_ref_no;

            $third_td = "";
            $third_td .= date('d-M-Y', strtotime($devi->audit_date));


            $fourth_td = "";
            $type = $devi->audit_type;
            if ($type == 1) {
                $type = "Internal";
            } elseif ($type == 2) {
                $type = "External";
            } elseif ($type == 3) {
                $type = "Partner";
            }

            $fourth_td .= $type;

            $fifth_td = "";
            $fifth_td .= $devi->username . " " . date('d-M-Y H:i:s', strtotime($devi->created_date));

            $row = array(
                $first_td,
                $second_td,
                $third_td,
                $fourth_td,
                $fifth_td,
            );


            $output['aaData'][] = $row;
        }
        echo json_encode($output);
    }

}

?>