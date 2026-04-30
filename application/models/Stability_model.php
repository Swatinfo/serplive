<?php

class Stability_model extends CI_Model
{

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'stability_product');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function update_print_label($table_name, $reference_no, $data)
    {
        $this->db->where('arc_ref', $reference_no);
        $this->db->update($table_name, $data);
    }

    function get_arc_ref_no($year = "")
    {
        if ($year == "") {
            $year = date('Y');
        }
        $this->db->select('*');
        $this->db->from('document_records');
        $this->db->where('year', $year);
        $this->db->where('material_type_id', 'STB');
        $stb_rec = $this->db->get()->row();
        if (empty($stb_rec)) {
            $ins_data = array(
                'material_type_id' => 'STB',
                'total_record' => 0,
                'year' => $year,
                'used_for' => 'Documentation',
                'created' => date('Y-m-d H:i:s'),
                'updated' => date('Y-m-d H:i:s'),
            );
            $this->db->insert('document_records', $ins_data);
            return 1;
        } else {
            return ($stb_rec->total_record + 1);
        }
    }

    function get_material_arc_ref_no($type, $year = "")
    {
        if ($year == "") {
            $year = date('Y');
        }
        $this->db->select('*');
        $this->db->from('material_type_records');
        $this->db->where('year', $year);
        $this->db->where('material_type_id', $type);
        $this->db->where('used_for', 'Client Product');
        $material_rec = $this->db->get()->row();
        if (empty($material_rec)) {
            $ins_array = array(
                "material_type_id" => $type,
                "year" => $year,
                "used_for" => 'Client Product',
                "total_record" => '0',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->db->insert('material_type_records', $ins_array);
            return 1;
        } else {
            return ($material_rec->total_record + 1);
        }
    }

    function get_data()
    {


        $permissions = $this->get_permissions($this->session->userdata('id'));
        $permissions = $this->get_permissions($this->session->userdata('id'));


        $aColumns = array('a.id',
//            's.id',
            'a.arc_ref',
            'CONCAT_WS(cp.id, cp.name,cp.strength, u.short_name)',
            'a.batch_no',
            'a.expiry_date',
            'a.qty',
            'a.packsize',
            'u.short_name',
            'CONCAT_WS(c.id, c.client_code, c.name)',
            'CONCAT_WS(user.username, a.created_at)',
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
        $this->db->where('a.is_delete', '0');
        $this->db->order_by('a.updated_at', 'DESC');
        if (isset($sSearch) && !empty($sSearch)) {
            $this->db->group_start();
            foreach ($aColumns as $key => $column) {
                $this->db->or_like($column, $this->db->escape_like_str($sSearch));
            }
            $this->db->group_end();
        }


        $this->db->select('SQL_CALC_FOUND_ROWS a.*,CONCAT_WS(cp.id, cp.name,cp.strength, u.short_name) as product_name,CONCAT_WS(c.id, c.client_code, c.name) as client_name,CONCAT_WS(user.username, a.created_at) as user_by'
            . ', a.id as t_id, cp.id as cp_id, cp.name as cp_name,cp.strength, u.id as u_id, u.short_name, c.id as c_id, c.name as c_name, '
            . 'c.client_code as c_code, user.username,csm.specification_id,csm.is_confirm,csm.created_by as csm_created_by', FALSE);
        $this->db->from('stability_master a');
        $this->db->join('client_products cp', 'a.client_product_id = cp.id', 'left');
        $this->db->join('client_specification_master csm', 'csm.product_id = a.client_product_id AND csm.client_id = a.client_id', 'left');
//        $this->db->join('client_specification_master csm1', 'csm.product_id = a.client_product_id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('clients c', 'a.client_id = c.id', 'left');
//        $this->db->join('status_masters s', 'a.status_master_id = s.id', 'left');
        $this->db->join('users user', 'user.id = a.created_by', 'left');
//        $this->db->join('locations loc', 'a.location_id = loc.id', 'left');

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
            $t = (object)$t;


            $reference = $this->pdf_model->get_ref($t->client_product_id, $t->client_id);

            $first_td = "";


            $first_td .= "&nbsp;";
            $allow_print = "disabled=''";
            $allow_buttons = "";
            if ($t->is_completed == 1) {
                $allow_buttons = "disabled = ''";
            }
            if ($t->allow_print_label == "1") {
                $allow_print = "";
            }

            $first_td .= '<a ' . $allow_print . ' target="_blank" href="' . site_url() . '/generate_barcode/generate_barcode_print/' . $t->arc_ref . '/' . $t->qty . '/stability" class="btn btn-success print_barcode">Print Label</a>';

            if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {

                $first_td .= "<a href='" . site_url() . "/Stability_product/view/" . $t->t_id . "' class='btn btn-primary'>View</a>";
            }
            $edit_disabled = ' disabled ';
            if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                if ($t->created_by !== $this->session->userdata('id')) {

                    if ($permissions->edit_rec === '1') {
                        $edit_disabled = '';
                    }
                }

                $first_td .= "<a href='" . site_url() . "/Stability_product/edit/" . $t->t_id . "' class='btn btn-primary" . $edit_disabled . " " . $allow_buttons . "'>Edit</a>";
            }
            if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {

                if ($this->session->userdata('is_sys_admin') === '1') {
                    $edit_disabled = '';
                }

                $first_td .= "<button type='button' id='delete' class='btn btn-danger delete " . $edit_disabled . " " . $allow_buttons . "' value='" . $t->t_id . "'>Delete</button>";
            }


            if ($this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_id') == 2) {
                $edit_disabled = '';
                $first_td .= "<a href='" . site_url() . "/Stability_product/stabilit_print/" . $t->t_id . "' class='btn btn-info" . $edit_disabled . "'>Print</a>";
            }


            $second_td = "";
            $second_td .= '<td id="id">';
            $second_td .= "<font style='display:none;'></font>";
            $second_td .= '</td>';
            $third_td = "";
            if ($t->is_completed == 1) {
                $third_td .= '<td id="arc_ref"><span style="color:red;">' . $t->arc_ref . '</span></td>';
            } else {
                $third_td .= '<td id="arc_ref">' . $t->arc_ref . '</td>';
            }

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
            $eleventh_td .= $t->username . ' ' . date('d-M-Y H:i:s', strtotime($t->created_at));
            $twelth_td = "";
            $twelth_td .= $t->material_desc;
            $thirtinth_td = "";
            $thirtinth_td .= $t->stability_reference;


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
            );


            $output['aaData'][] = $row;
        }
        echo json_encode($output);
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
        $this->db->from('stability_master ai');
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

        $this->db->select('a.client_product_id, a.location_id, a.is_delete, cp.id, cp.product_code');
        $this->db->from('stability_master a');
        $this->db->join('client_products cp', 'a.client_product_id = cp.id', 'right');
        $this->db->where('a.location_id', $location_id);
        $this->db->where('a.is_delete', '0');
        return $this->db->get()->result();
    }

    function get_edit_client_products($material_type_id)
    {

        $this->db->select('*');
        $this->db->from('client_products');
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function get_materials()
    {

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

    function add_stability_matser($master_data)
    {


        $this->db->insert('stability_master', $master_data);
        $id = $this->db->insert_id();
//        $this->Document_records_model->update_ref_num('STB');

        $year = date("Y");
        $this->db->set('total_record', 'total_record+1', FALSE);
        $this->db->where('material_type_id', 'STB');
        $this->db->where('year', $year);
        $this->db->update('document_records');

        return $id;
    }

    function add_stability_transaction($data)
    {


        $this->db->insert('stability_tranactions', $data);
        $id = $this->db->insert_id();
        return $id;
    }

    function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }

    /* Testing Tracker Result Entering to Approval Process Ends ** */

    function update_stability_matser($data)
    {

    }

    function get_stability_rec($id)
    {
        $this->db->select('*');
        $this->db->from('stability_master');
        $this->db->where('id', $id);
        $this->db->where('stability_master.is_delete', 0);
        $query = $this->db->get();
//        echo $this->db->last_query();
        return $query->result();
    }

    public function get_all_stability_transactions($id)
    {

        $this->db->select('stability_tranactions.*');
        $this->db->from('stability_tranactions');
        $this->db->where('stability_id', $id);
        $this->db->where('stability_tranactions.is_delete', 0);
        $query = $this->db->get();
        return $query->result();
    }

    public function get_stability_documents($id)
    {
        $this->db->select('document_master.*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', 11);
        $this->db->where('sub_type', 'stability_protocol_file');
        $this->db->where('is_delete', 0);
        $query = $this->db->get();
//        echo $this->db->last_query();
        return $query->result();
    }

    function get_stability_transaction($id)
    {
        $this->db->select('stability_tranactions.*,stability_master.*');
        $this->db->from('stability_tranactions');
        $this->db->join('stability_master', 'stability_master.id = stability_tranactions.stability_id');
        $this->db->where('stability_tranactions.id', $id);
        $query = $this->db->get();
//        echo $this->db->last_query();
        return $query->result();
    }

    function delete_testing($id, $data, $location_id, $location)
    {
        $this->db->where('id', $id);
        $this->db->update('stability_master', $data);

        $this->db->where('id', $location_id);
        $this->db->update('locations', $location);
    }

    function get_stability_date_data($date)
    {
        $this->db->select('*');
        $this->db->from('stability_tranactions st');
        $this->db->join('stability_master sm', 'sm.id = st.stability_id');
        $this->db->where('st.next_pull_date', $date);
        $this->db->where('st.is_moved', '0');
        $this->db->where('st.is_delete', '0');
        $this->db->where('sm.is_delete', '0');
        $this->db->order_by('st.id', 'DESC');
//        echo $this->db->last_query();
        return $this->db->get()->result();
    }

    function get_stability_date_data_period($start_date, $end_date)
    {
        $this->db->select('*,CONCAT_WS("-", cp.name,cp.strength, u.short_name) as product_name,CONCAT_WS("-",  c.client_code, c.name) as client_name, loc.name as location_name');
        $this->db->from('stability_tranactions st');
        $this->db->join('stability_master sm', 'sm.id = st.stability_id');

        $this->db->join('client_products cp', 'sm.client_product_id = cp.id', 'left');
        $this->db->join('client_specification_master csm', 'csm.product_id = sm.client_product_id AND csm.client_id = sm.client_id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('clients c', 'sm.client_id = c.id', 'left');
        $this->db->join('locations loc', 'st.location_id = loc.id', 'left');

        $this->db->where('st.pull_start_date >= ', $start_date);
        $this->db->where('st.pull_start_date <= ', $end_date);
        $this->db->where('st.is_moved', '0');
        $this->db->where('st.is_delete', '0');
        $this->db->where('sm.is_delete', '0');
        $this->db->order_by('st.id', 'DESC');

        $result = $this->db->get()->result();
//        echo $this->db->last_query();

        return $result;
    }

}

?>