<?php

class Document_records_model extends CI_Model
{

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'sop');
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

    function update_ref_num($type)
    {
        $year = date("Y");
        $this->db->set('total_record', 'total_record+1', FALSE);
        $this->db->where('material_type_id', $type);
        //        $this->db->where('year', $year);
        $this->db->update('document_records');
    }
    function update_ref_num_sop($type)
    {
        $year = date("Y");
        $this->db->set('total_record', 'total_record+1', FALSE);
        $this->db->where('material_type_id', $type);
        $this->db->where('year', 0);
        $this->db->update('document_records');
    }
    function update_ref_num_yearwise($type, $year)
    {

        $year = date("Y");
        $this->db->set('total_record', 'total_record+1', FALSE);
        $this->db->where('material_type_id', $type);
        $this->db->where('year', $year);
        $this->db->update('document_records');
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

    function get_review($id, $table)
    {
        //        echo '<br /><br /> \n\n select if( comment="",activity,comment ) as comment,DATE_FORMAT(created,"%d-%b-%Y %H:%i:%s") as created from arc_logs where record_id =  ' . $id . ' and table_name = "' . $table . '"';
        $res = $this->db->query('select if( comment="",activity,comment ) as comment,DATE_FORMAT(created,"%d-%b-%Y %H:%i:%s") as created from arc_logs where record_id =  ' . $id . ' and table_name = "' . $table . '"');
        $res = $res->result();
        return $res;
    }

    function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }

    /* Operations Related to SOP */

    function get_all_sops()
    {
        $this->db->select('sop_master.*,users.username');
        $this->db->from('sop_master');
        $this->db->join('users', 'sop_master.created_by = users.id');
        $this->db->where('sop_master.is_delete', 0);
        $res = $this->db->get();
        return $res->result();
    }

    function get_single_sops($id)
    {
        $this->db->select('sop_master.*,users.username,departments.name as dept_name');
        $this->db->from('sop_master');
        $this->db->join('users', 'sop_master.created_by = users.id');
        $this->db->join('departments', 'sop_master.department = departments.id');
        $this->db->where('sop_master.id', $id);
        $this->db->where('sop_master.is_delete', 0);
        $res = $this->db->get();
        return $res->result();
    }

    function get_all_sop_transaction($id)
    {
        $this->db->select('*');
        $this->db->from('sop_transaction');
        $this->db->where('master_id', $id);
        $this->db->where('is_delete', 0);
        $res = $this->db->get();
        return $res->result();
    }

    function get_all_sop_documents($id)
    {
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', 1);
        $this->db->where('is_delete', 0);
        $res = $this->db->get();
        //        echo $this->db->last_query();
        return $res->result();
    }

    function get_all_sop_documents_by_version($id, $version)
    {
        $this->db->select('*');
        $this->db->from('document_master');
        $this->db->where('ref_id', $id);
        $this->db->where('type', 1);
        $this->db->where('version', $version);
        $this->db->where('is_delete', 0);
        $res = $this->db->get();
        //        echo $this->db->last_query();
        return $res->result();
    }

    function save_sop_master($data)
    {
        $this->db->insert('sop_master', $data);
        return $this->db->insert_id();
    }

    function save_sop_revisions($data)
    {
        $this->db->insert('sop_revisions', $data);
        return $this->db->insert_id();
    }

    function update_sop_revisions($date, $id)
    {
        $this->db->set('effective_date', $date);
        $this->db->where('id', $id);
        $this->db->update('sop_revisions');
        //        return $this->db->insert_id();
    }

    function get_sop_revisions($id)
    {
        $this->db->select('*');
        $this->db->from('sop_revisions');
        $this->db->where('sop_id', $id);
        $res = $this->db->get();
        return $res->result();
    }

    function get_last_sop_revisions($id)
    {
        $this->db->select('*');
        $this->db->from('sop_revisions');
        $this->db->where('sop_id', $id);
        $this->db->order_by('id', 'DESC');
        $res = $this->db->get()->row();
        return $res;
    }

    function delete_sop_revisions($sop_id)
    {
        $this->db->where('sop_id', $sop_id);
        $this->db->delete('sop_revisions');
    }

    function delete_specific_sop_revisions($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('sop_revisions');
    }

    function update_sop_master($data, $id)
    {

        $this->db->where('id', $id);
        $this->db->update('sop_master', $data);
        //        echo $this->db->last_query();
    }

    function save_sop_transaction($data)
    {
        $this->db->insert('sop_transaction', $data);
    }

    function update_sop_transaction($data, $id)
    {

        $this->db->where('id', $id);
        $this->db->update('sop_transaction', $data);
    }


    function save_document($data)
    {
        $this->db->insert('document_master', $data);
    }

    function update_document($data, $fields)
    {
        foreach ($fields as $key => $value) {
            $this->db->where($key, $value);
        }

        $this->db->update('document_master', $data);
        //        echo "\n" . $this->db->last_query();
    }

    function save_capa_master($data)
    {
        $this->db->insert('capa_master', $data);
        $id = $this->db->insert_id();

        $comment = array(
            'record_id' => $id,
            'table_name' => "capa_master",
            'comment' => $data['capa_reference_no'] . " - created",
            'user_id' => $this->session->userdata('id'),
            'activity' => $data['capa_reference_no'] . " - created",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->db->insert('arc_logs', $comment);
        return $id;
    }

    function save_capa_transaction($data)
    {
        $this->db->insert('capa_transaction', $data);
        return $this->db->insert_id();
    }

    /* Operations Related to SOP Ends */

    function get_document_by_ref_no($ref, $table)
    {
        $this->db->select('*');
        $this->db->from($table);
        $this->db->where('ref_no', $ref);
        $this->db->where('is_delete', 0);
        $res = $this->db->get();
        return $res->row();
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

    function get_all_user_all_time()
    {
        $this->db->select('u.*, g.name, user.username as u_username,d.name as department_name');
        $this->db->from('users u');
        $this->db->join('groups_lims g', 'u.group_id = g.id', 'left');
        $this->db->join('departments d', 'u.departments_id = d.id', 'left');
        $this->db->join('users user', 'u.created_by = user.id', 'left');
        $this->db->where('u.is_delete', '0');
        //        $this->db->where('u.status', '1');
        //        $this->db->where('u.is_sys_admin', '0');
        //        $this->db->where('g.is_delete', '0');
        $this->db->order_by('d.name', 'DESC');
        $this->db->order_by('u.username', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
}
