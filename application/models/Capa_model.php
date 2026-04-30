<?php

class Capa_model extends CI_Model
{

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'capa');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_ref_num($type = "", $is_year = 0)
    {
        $year = "";
        if ($is_year == 1) {
            $year = date("Y");
        }

        $this->db->select('*');
        $this->db->from('document_records');
        $this->db->where('is_delete', '0');
        $this->db->where('material_type_id', $type);
        if ($is_year == 1) {
            $this->db->where('year', $year);
        }
        $data = $this->db->get()->result();
//        echo $this->db->last_query();
        if (empty($data)) {
            $data = array(
                "material_type_id" => $type,
                "total_record" => "0",
                "year" => $year,
                "used_for" => "Documentation",
                "is_delete" => 0,
                "created" => date('Y-m-d H:i:s'),
                "updated" => date('Y-m-d H:i:s'),
            );
            $this->db->insert('document_records', $data);

            $this->db->select('*');
            $this->db->from('document_records');
            $this->db->where('is_delete', '0');
            $this->db->where('material_type_id', $type);
            if ($is_year == 1) {
                $this->db->where('year', $year);
            }
            $data = $this->db->get()->result();
        }
        return $data;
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


    function get_data()
    {
        $this->db->save_queries = false;

        $permissions = $this->get_permissions($this->session->userdata('id'));

        $aColumns = array('capa_master.capa_reference_no',
            'capa_master.type',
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
        $this->db->where('capa_master.is_delete', '0');

        $this->db->order_by('capa_master.updated_date', 'DESC');

        if (isset($sSearch) && !empty($sSearch)) {
            $this->db->group_start();
            foreach ($aColumns as $key => $column) {
                $this->db->or_like($column, $this->db->escape_like_str($sSearch));
            }
            $this->db->group_end();
        }

        $this->db->select('SQL_CALC_FOUND_ROWS capa_master.*,users.username', FALSE);
        $this->db->from('capa_master');
        $this->db->join('users', 'users.id = capa_master.created_by');
        $this->db->group_by('capa_master.id');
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


            $capaMaster = (object)$t;

            if ($capaMaster->reference_id > 0 && $capaMaster->is_approved == 0) {
                continue;
            }

            $title = "Edit";
            $class = "btn-primary";
            $display = "display:none;";


            if ($capaMaster->status == 2) {
                $title = "";
            }
            $first_td = "";
            $second_td = "";
            $third_td = "";
            $fourth_td = "";
            $fifth_td = "";
            $sixth_td = "";
            if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td = "<a href='" . site_url() . "capa/view_capa/" . $capaMaster->id . "' class='btn btn-primary'>View</a>";
            }
            if ($capaMaster->type == 25) {
                if ($capaMaster->is_in_review == 1) {
                    $title = "Review";
                    $class = "btn-success";
                    if ($permissions->review_doc === '1') {
                        $first_td .= '<a href="' . site_url() . 'capa/edit_capa/' . $capaMaster->id . '" class="btn ' . $class . '">' . $title . '</a>';
                    }
                }
            }
            if ($capaMaster->type == 25) {
                if ($capaMaster->is_in_approve == 1) {
                    $title = "Approve";
                    $class = "btn-success";
                    if ($permissions->approve_doc === '1') {
                        $first_td .= '<a href="' . site_url() . 'capa/edit_capa/' . $capaMaster->id . '" class="btn ' . $class . '">' . $title . '</a>';
                    }
                }
            }

            if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                if ($title == "Edit" && $capaMaster->reference_id == 0 && $capaMaster->is_approved == 0) {
                    $class = "btn-primary";
                    $first_td .= '<a href="' . site_url() . 'capa/edit_capa/' . $capaMaster->id . '" class="btn ' . $class . '">' . $title . '</a>';
                } else {
                    if ($capaMaster->type == 25 && $capaMaster->is_approved == 1) {
                        $class = "btn-primary";
                        $title = "Complete Actions";
                    } elseif ($capaMaster->type != 25) {
                        $class = "btn-primary";
                        $title = "Complete Actions";
                    }

                }
            }

            if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td .= '<input type="hidden" name="name" id="name" value="' . $capaMaster->capa_reference_no . '" />';
                $first_td .= '<button type="button" id="delete" class="btn btn-danger delete" value="' . $capaMaster->id . '">Delete</button>';
            }

            if ($permissions->close_doc === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                if ($capaMaster->is_in_close == 1) {
                    $title = "Close CAPA";
                    $class = "btn-success";
                    $first_td .= '<a href="' . site_url() . 'capa/review_capa/' . $capaMaster->id . '" class="btn ' . $class . '">' . $title . '</a>';
                }
            }
            if ($permissions->close_doc === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                if ($capaMaster->is_effective_required == 1) {
                    $title = "Check Effectiveness";
                    $class = "btn-success";
                    $first_td .= '<a href="' . site_url() . 'capa/review_capa/' . $capaMaster->id . '" class="btn ' . $class . '">' . $title . '</a>';
                }
            }
            if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                if ($title == "Complete Actions" && $capaMaster->is_closed == 0) {
                    $class = 'btn-success';
                    $first_td .= '<a href="' . site_url() . 'capa/review_capa/' . $capaMaster->id . '" class="btn ' . $class . '">Complete Action</a>';
                }
            }

            if ($capaMaster->status == 2) {
                $class = 'btn-success';
                $first_td .= '<a target="_blank" href="' . site_url() . 'capa/print_capa/' . $capaMaster->id . '" class="btn ' . $class . '">Print</a>';
            }

            $second_td = $capaMaster->capa_reference_no;
            if ($capaMaster->status == 1) {
                $third_td = "Open";
            } else {
                $third_td = "Closed";
            }

            if ($capaMaster->type == 1) {
                $fourth_td = "SOP";
                $this->db->select('ref_no');
                $this->db->from('sop_master');
                $this->db->where('sop_master.id', $capaMaster->reference_id);
                $this->db->where('sop_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $fourth_td .= "<br />" . $record->ref_no;
                }
            } else if ($capaMaster->type == 2) {
                $fourth_td = "Deviation";
                $this->db->select('deviation_ref_no');
                $this->db->from('deviation_master');
                $this->db->where('deviation_master.id', $capaMaster->reference_id);
                $this->db->where('deviation_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $fourth_td .= "<br />" . $record->deviation_ref_no;
                }
            } else if ($capaMaster->type == 3) {
                $fourth_td = "OOS";
                $this->db->select('reference_no');
                $this->db->from('oos_master');
                $this->db->where('oos_master.id', $capaMaster->reference_id);
                $this->db->where('oos_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $fourth_td .= "<br />" . $record->reference_no;
                }
            } else if ($capaMaster->type == 4) {
                $fourth_td = "Change Control";
                $this->db->select('cc_ref_no');
                $this->db->from('change_control_master');
                $this->db->where('change_control_master.id', $capaMaster->reference_id);
                $this->db->where('change_control_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $fourth_td .= "<br />" . $record->cc_ref_no;
                }
            } else if ($capaMaster->type == 5) {
                $fourth_td = "Incident";
                $this->db->select('reference_no');
                $this->db->from('incident_master');
                $this->db->where('incident_master.id', $capaMaster->reference_id);
                $this->db->where('incident_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $fourth_td .= "<br />" . $record->reference_no;
                }
            } else if ($capaMaster->type == 6) {
                $fourth_td = "-";

            } else if ($capaMaster->type == 7) {
                $fourth_td = "Internal Audit";
                $this->db->select('audit_master.arc_ref_no');
                $this->db->from('audit_transaction');
                $this->db->join('audit_master', 'audit_master.id = audit_transaction.audit_master_id');
                $this->db->where('audit_transaction.id', $capaMaster->reference_id);
                $this->db->where('audit_transaction.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $fourth_td .= "<br />" . $record->arc_ref_no;
                }

            } else if ($capaMaster->type == 8) {
                $fourth_td = "External Audit";
                $this->db->select('audit_master.arc_ref_no');
                $this->db->from('audit_transaction');
                $this->db->join('audit_master', 'audit_master.id = audit_transaction.audit_master_id');
                $this->db->where('audit_transaction.id', $capaMaster->reference_id);
                $this->db->where('audit_transaction.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $fourth_td .= "<br />" . $record->arc_ref_no;
                }
            } else if ($capaMaster->type == 9) {
                $fourth_td = "Partner Audit";
                $this->db->select('audit_master.arc_ref_no');
                $this->db->from('audit_transaction');
                $this->db->join('audit_master', 'audit_master.id = audit_transaction.audit_master_id');
                $this->db->where('audit_transaction.id', $capaMaster->reference_id);
                $this->db->where('audit_transaction.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $fourth_td .= "<br />" . $record->arc_ref_no;
                }
            } else if ($capaMaster->type == 25) {
                $fourth_td = "Other";
            }

            $fifth_td = $capaMaster->username . ' ' . date('d-M-Y H:i:s', strtotime($capaMaster->created_date));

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
        $rResult->free_result();
    }

    function view_capa($id)
    {
        $this->db->select('cm.*,ct.*, user.username as capa_creator,cm.capa_description as main_description,
                        user1.username as capa_owner_name,
                        ct.id as capa_transaction_id,
                        ct.created_by as capa_tran_created_by,
                        cm.reference_id as main_table_id,
                        cm.id as main_capa_id,cm.is_in_close as main_is_in_close,cm.is_closed as main_is_closed,cm.created_date as master_created_date');
        $this->db->from('capa_master cm');
        $this->db->join('capa_transaction ct', 'ct.capa_master_id = cm.id', 'left');
        $this->db->join('users user', 'cm.created_by = user.id', 'left');
        $this->db->join('users user1', 'ct.capa_owner = user1.id', 'left');
        $this->db->where('cm.id', $id);
        $this->db->where('cm.is_delete', '0');
        return $this->db->get()->result();
    }

    function get_capa_master($id)
    {
        $this->db->select('cm.*');
        $this->db->from('capa_master cm');
        $this->db->join('users user', 'cm.created_by = user.id', 'left');
        $this->db->where('cm.id', $id);
        $this->db->where('cm.is_delete', '0');
        $res = $this->db->get()->row();
        return $res;
    }


    function get_capa_transactions($id)
    {
        $this->db->save_queries = false;
        $this->db->select('ct.*');
        $this->db->from('capa_transaction ct');
        $this->db->join('capa_master cm', 'ct.capa_master_id = cm.id', 'left');
        $this->db->where('ct.capa_master_id', $id);
        $this->db->where('cm.id', $id);
        $this->db->where('cm.is_delete', '0');
        $this->db->where('ct.is_delete', '0');
        $data = $this->db->get()->result();
//        echo "...".$this->db->last_query();
        return $data;
    }

    function get_capa_action_transactions($id)
    {
        $this->db->save_queries = false;
        $this->db->select('cma.*,user.username as action_owner_name');
        $this->db->from('capa_master_actions cma');
        $this->db->join('capa_master cm', 'cma.capa_master_id = cm.id', 'left');
        $this->db->join('users user', 'cma.action_owner = user.id', 'left');
        $this->db->where('cma.capa_master_id', $id);
        $this->db->where('cm.id', $id);
        $this->db->where('cm.is_delete', '0');
        $this->db->where('cma.is_delete', '0');
        $data = $this->db->get()->result();
//        echo "...".$this->db->last_query();
        return $data;
    }

    function get_capa_files($id)
    {
        $this->db->save_queries = false;
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', 4);
        $this->db->where('sub_type', "capa_files");
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }


    function get_capa_files_from_parent_record($id)
    {
//        $this->db->save_queries = true;
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', 4);
        $this->db->where('sub_type', "capa_files");
        $this->db->where('is_delete', '0');
        $data = $this->db->get()->result();
//        echo $this->db->last_query();
        return $data;
    }

    function get_capa_action_files($id)
    {
        $this->db->save_queries = false;
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', 4);
        $this->db->where('sub_type', "capa_action_files");
        $this->db->where('is_delete', '0');
        return $this->db->get()->result();
    }

    function capa_delete_matster($id, $data, $comment, $commentTransaction)
    {
        $this->db->where('id', $id);
        $this->db->update('capa_master', $data);
        $this->db->insert('arc_logs', $comment);

        $this->db->where('capa_master_id', $id);
        $this->db->update('capa_transaction', $data);
        $this->db->insert('arc_logs', $commentTransaction);

    }

    function capa_delete_transaction($id, $data, $comment)
    {
        $this->db->where('capa_master_id', $id);
        $this->db->update('capa_transaction', $data);
        $this->db->insert('arc_logs', $comment);
    }

    function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }

    function get_review($id, $table)
    {
//        echo '<br /><br /> \n\n select if( comment="",activity,comment ) as comment,DATE_FORMAT(created,"%d-%b-%Y %H:%i:%s") as created from arc_logs where record_id =  ' . $id . ' and table_name = "' . $table . '"';
        $res = $this->db->query('select if( comment="",activity,comment ) as comment,DATE_FORMAT(created,"%d-%b-%Y %H:%i:%s") as created from arc_logs where record_id =  ' . $id . ' and table_name = "' . $table . '"');
        $res = $res->result();
        return $res;
    }

    function remove_single_capa_file($id, $name, $master_id)
    {
        $this->db->set('is_delete', '1');
//        $this->db->set('deleted_at', date("Y-m-d H:i:s"));
//        $this->db->set('deleted_by', $this->session->userdata('id'));
        $this->db->where('id', $id);
        $this->db->update('document_master');


        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "CAPA files $name deleted",
            'created' => date("Y-m-d H:i:s")
        );
        $this->enter_comment($comment);
        return true;
    }

}