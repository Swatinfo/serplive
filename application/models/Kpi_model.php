<?php

class Kpi_model extends CI_Model {

    function get_permissions($user_id) {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'kpi');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_all_kpi($permission) {
        if ($permission->edit_rec == 1) {
            $this->db->select('kpi.*, u.username');
            $this->db->from('kpi_master kpi');
            $this->db->join('users u', 'kpi.kpi_created_by = u.id', 'left');
            $this->db->order_by('kpi.kpi_created_at', 'DESC');
            return $this->db->get()->result();
        } else {
            $this->db->select('kpi.*, u.username');
            $this->db->from('kpi_master kpi');
            $this->db->join('users u', 'kpi.kpi_created_by = u.id', 'left');
            $this->db->where('kpi.kpi_created_by', $this->session->userdata('id'));
            $this->db->order_by('kpi.kpi_created_at', 'DESC');
            return $this->db->get()->result();
        }
    }

    function get_single_kpi($id) {
        $this->db->select('kpi.*, u.username,u1.username as approver_name');
        $this->db->from('kpi_master kpi');
        $this->db->join('users u', 'kpi.kpi_created_by = u.id', 'left');
        $this->db->join('users u1', 'kpi.kpi_approved_by = u1.id', 'left');
        $this->db->where('kpi.id', $id);
        return $this->db->get()->result();
    }

    function insert_kpi($data) {
        $this->db->insert('kpi_master', $data);
    }

    function approve_kpi($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('kpi_master', $data);
        echo $this->db->last_query();
    }

    function get_data() {

        $permissions = $this->get_permissions($this->session->userdata('id'));
        $aColumns = array('kpi.id',
            'kpi.kpi_text',
            'kpi.is_kpi_approved',
            'kpi.kpi_comment',
            'kpi.kpi_approved_by',
            'kpi.kpi_created_by',
            'kpi.kpi_created_at',
            'kpi.kpi_updated_by',
            'kpi.kpi_updated_at',
            'u.username',
            'u1.username',
            'u2.username'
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
//        $this->db->where('application_form.is_delete', 0);
//        $this->db->where('a.is_delete', '0');

        $from_date = $this->input->get_post('from_date');
        $to_date = $this->input->get_post('to_date');
        if ($from_date !== "" && $from_date !== "0000-00-00") {
            $from_date = date('Y-m-d 00:00:00', strtotime($from_date));
            $this->db->where('kpi.kpi_created_at >= "' . $from_date . '"');
        }
        if ($to_date !== "" && $to_date !== "0000-00-00") {
            $to_date = date('Y-m-d 23:59:59', strtotime($to_date));
            $this->db->where('kpi.kpi_created_at <= "' . $to_date . '"');
        }
        if ($permissions->edit_rec != 1) {
            $this->db->where('kpi.kpi_created_by', $this->session->userdata('id'));
        }
        $this->db->order_by('kpi.kpi_updated_at', 'ASC');
        if (isset($sSearch) && !empty($sSearch)) {
            $this->db->group_start();
            foreach ($aColumns as $key => $column) {
                $this->db->or_like($column, $this->db->escape_like_str($sSearch));
            }
            $this->db->group_end();
        }

        $this->db->select('SQL_CALC_FOUND_ROWS kpi.*,u.username as creator_name,u1.username as updater_name,u2.username as approver_name', FALSE);
        $this->db->from('kpi_master kpi');

        $this->db->join('users u', 'u.id = kpi.kpi_created_by', 'left');
        $this->db->join('users u1', 'u1.id = kpi.kpi_updated_by', 'left');
        $this->db->join('users u2', 'u2.id = kpi.kpi_approved_by', 'left');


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

        foreach ($rResult->result_array() as $key => $kpi) {
            $kpi = (object) $kpi;

            $first_td = "";
            if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td .= '<a href="' . site_url() . '/kpi/view_kpi/' . $kpi->id . '" class="btn btn-primary">View</a>';
            } if (($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') && $kpi->is_kpi_approved === '0') {
                $first_td .= '<button data-id="' . $kpi->id . '" type="button" data-toggle="modal" data-target="#myModal1" id="approve_kpi" class="btn btn-success approve_kpi" value="' . $kpi->id . '">Approve KPI</button>';
            }


            $fourth_td = "";

            $fourth_td .= $kpi->kpi_text;



            $second_td = "";
            $second_td .= $kpi->creator_name;

            $third_td = "";
            $third_td .= date('d-M-Y H:i:s', strtotime($kpi->kpi_created_at));


            $fifth_td = "";
            $fifth_td .= $kpi->kpi_comment;




            $sixth_td = "";
            if ($kpi->is_kpi_approved === '1') {
                $sixth_td .= "Approved";
            } else {
                $sixth_td .= "Awaiting approval";
            }

            $seventh_td = "";
            $seventh_td .= $kpi->approver_name;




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
