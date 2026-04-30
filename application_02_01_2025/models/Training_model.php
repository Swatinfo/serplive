<?php

class Training_model extends CI_Model
{

    function get_all_trainings()
    {
        /* Old Code 

          $query = 'select training_master.*,users.username,status_masters.name as status,status_masters.color,'
          . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Refresher"  ELSE "" END as training_type'
          //                . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Deviation" WHEN type=3 THEN "CAPA" WHEN type=4 THEN "Change Control" WHEN type=5 then "OOS" ELSE "" END as training_type'
          //                . ', CASE WHEN training_master.status = 1 THEN "Pending" WHEN training_master.status = 2 THEN "Ongoing" WHEN training_master.status=3 THEN "Completed" ELSE "" END as status'
          . ' from training_master '
          . ' inner join training_participants on training_participants.user_id =  ' . $this->session->userdata('id') . ' and training_participants.training_id = training_master.id '
          . ' inner join users on training_master.created_by =  users.id '
          . ' inner join status_masters on status_masters.id =  training_master.status '
          . ' where training_master.is_delete = 0 order by training_master.target_date ASC';
          //
          $res = $this->db->query($query);
          //        echo $this->db->last_query();
          return $res->result();
         * 
         *  Old code ends
         */

        $query = 'select training_master.*,users.username,status_masters.name as status,status_masters.color,'
            . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Refresher"  ELSE "" END as training_type'
//                . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Deviation" WHEN type=3 THEN "CAPA" WHEN type=4 THEN "Change Control" WHEN type=5 then "OOS" ELSE "" END as training_type'
//                . ', CASE WHEN training_master.status = 1 THEN "Pending" WHEN training_master.status = 2 THEN "Ongoing" WHEN training_master.status=3 THEN "Completed" ELSE "" END as status'
            . ' from training_master '
            . ' inner join training_participants on training_participants.user_id  = ' . $this->session->userdata('id') . '  and training_participants.training_id = training_master.id  '
            . ' inner join users on users.id  = training_participants.user_id'
            . ' inner join status_masters on status_masters.id =  training_master.status '
            . ' where training_master.is_delete = 0 and training_participants.is_delete = 0 order by training_master.target_date ASC';
        $res1 = $this->db->query($query);
//        echo $this->db->last_query();

        $res2 = "";
        if ($this->session->userdata('is_sys_admin') != 1) {

            if ($this->session->userdata('group_id') == 2) {
                $query = 'select training_master.*,users.username,status_masters.name as status,status_masters.color,'
                    . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Refresher"  ELSE "" END as training_type'
//                . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Deviation" WHEN type=3 THEN "CAPA" WHEN type=4 THEN "Change Control" WHEN type=5 then "OOS" ELSE "" END as training_type'
//                . ', CASE WHEN training_master.status = 1 THEN "Pending" WHEN training_master.status = 2 THEN "Ongoing" WHEN training_master.status=3 THEN "Completed" ELSE "" END as status'
                    . ' from training_master '
                    . ' inner join users  on training_master.created_by =  users.id '
                    . ' inner join status_masters on status_masters.id =  training_master.status '
//                    . ' where training_master.is_delete = 0 and  ( training_master.created_by = ' . $this->session->userdata('id') . ' ) order by training_master.target_date ASC';
                    . ' where training_master.is_delete = 0  order by training_master.target_date ASC';

                $res2 = $this->db->query($query);
            } else {

                $query = 'select training_master.*,users.username,status_masters.name as status,status_masters.color,'
                    . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Refresher"  ELSE "" END as training_type'
//                . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Deviation" WHEN type=3 THEN "CAPA" WHEN type=4 THEN "Change Control" WHEN type=5 then "OOS" ELSE "" END as training_type'
//                . ', CASE WHEN training_master.status = 1 THEN "Pending" WHEN training_master.status = 2 THEN "Ongoing" WHEN training_master.status=3 THEN "Completed" ELSE "" END as status'
                    . ' from training_master '
                    . ' inner join users  on training_master.created_by =  users.id '
                    . ' inner join status_masters on status_masters.id =  training_master.status '
                    . ' where training_master.is_delete = 0 and  ( training_master.created_by = ' . $this->session->userdata('id') . ' ) order by training_master.target_date ASC';
                $res2 = $this->db->query($query);
            }
        } else {
            $query = 'select training_master.*,users.username,status_masters.name as status,status_masters.color,'
                . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Refresher"  ELSE "" END as training_type'
//                . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Deviation" WHEN type=3 THEN "CAPA" WHEN type=4 THEN "Change Control" WHEN type=5 then "OOS" ELSE "" END as training_type'
//                . ', CASE WHEN training_master.status = 1 THEN "Pending" WHEN training_master.status = 2 THEN "Ongoing" WHEN training_master.status=3 THEN "Completed" ELSE "" END as status'
                . ' from training_master '
                . ' inner join users  on training_master.created_by =  users.id '
                . ' inner join status_masters on status_masters.id =  training_master.status '
                . ' where training_master.is_delete = 0    order by training_master.target_date ASC';
            $res2 = $this->db->query($query);
        }


        $res = array_merge($res1->result(), $res2->result());
//        $res = $this->a_unique($res);
//        $res = array_unique($res);
        if ($this->session->userdata('group_id') == 2) {
            $res = (array)$res;
//            echo "<pre>".print_r($res,true)."</pre>";
            $ids = array_column($res, 'id');
            $ids = array_unique($ids);
            $res = array_filter($res, function ($key, $value) use ($ids) {
                return in_array($value, array_keys($ids));
            }, ARRAY_FILTER_USE_BOTH);
//            echo "<pre>".print_r($res,true)."</pre>";

        }
        $res = array_map("unserialize", array_unique(array_map("serialize", $res)));

//        $res = (object) $res;
//        echo $this->db->last_query();

        return $res;
    }

    function get_training_creator($training_id)
    {
        $query = 'select users.username'
            . ' from users '
            . ' inner join training_master  on training_master.created_by =  users.id ';
        $res2 = $this->db->query($query);
        if ($res2) {
            $user_info = $res2->row();
            return $user_info->username;
        } else {
            return "";
        }
    }

    function get_all_trainings_temp()
    {
        /* Old Code 

          $query = 'select training_master.*,users.username,status_masters.name as status,status_masters.color,'
          . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Refresher"  ELSE "" END as training_type'
          //                . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Deviation" WHEN type=3 THEN "CAPA" WHEN type=4 THEN "Change Control" WHEN type=5 then "OOS" ELSE "" END as training_type'
          //                . ', CASE WHEN training_master.status = 1 THEN "Pending" WHEN training_master.status = 2 THEN "Ongoing" WHEN training_master.status=3 THEN "Completed" ELSE "" END as status'
          . ' from training_master '
          . ' inner join training_participants on training_participants.user_id =  ' . $this->session->userdata('id') . ' and training_participants.training_id = training_master.id '
          . ' inner join users on training_master.created_by =  users.id '
          . ' inner join status_masters on status_masters.id =  training_master.status '
          . ' where training_master.is_delete = 0 order by training_master.target_date ASC';
          //
          $res = $this->db->query($query);
          //        echo $this->db->last_query();
          return $res->result();
         * 
         *  Old code ends
         */

        $query = 'select training_master.*,users.username,status_masters.name as status,status_masters.color,'
            . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Refresher"  ELSE "" END as training_type'
//                . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Deviation" WHEN type=3 THEN "CAPA" WHEN type=4 THEN "Change Control" WHEN type=5 then "OOS" ELSE "" END as training_type'
//                . ', CASE WHEN training_master.status = 1 THEN "Pending" WHEN training_master.status = 2 THEN "Ongoing" WHEN training_master.status=3 THEN "Completed" ELSE "" END as status'
            . ' from training_master '
            . ' inner join training_participants on training_participants.user_id  = ' . $this->session->userdata('id') . '  and training_participants.training_id = training_master.id  '
            . ' inner join users on users.id  = training_participants.user_id'
            . ' inner join status_masters on status_masters.id =  training_master.status '
            . ' where training_master.is_delete = 0 and training_participants.is_delete = 0 order by training_master.target_date ASC';
        $res1 = $this->db->query($query);
//        echo $this->db->last_query();

        $res2 = "";
        if ($this->session->userdata('is_sys_admin') != 1) {
            $query = 'select training_master.*,users.username,status_masters.name as status,status_masters.color,'
                . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Refresher"  ELSE "" END as training_type'
//                . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Deviation" WHEN type=3 THEN "CAPA" WHEN type=4 THEN "Change Control" WHEN type=5 then "OOS" ELSE "" END as training_type'
//                . ', CASE WHEN training_master.status = 1 THEN "Pending" WHEN training_master.status = 2 THEN "Ongoing" WHEN training_master.status=3 THEN "Completed" ELSE "" END as status'
                . ' from training_master '
                . ' inner join users  on training_master.created_by =  users.id '
                . ' inner join status_masters on status_masters.id =  training_master.status '
                . ' where training_master.is_delete = 0 and  ( training_master.created_by = ' . $this->session->userdata('id') . ' ) order by training_master.id ASC';
            $res2 = $this->db->query($query);
        } else {
            $query = 'select training_master.*,users.username,status_masters.name as status,status_masters.color,'
                . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Refresher"  ELSE "" END as training_type'
//                . ' CASE WHEN type = 1 THEN "SOP" WHEN type = 2 THEN "Deviation" WHEN type=3 THEN "CAPA" WHEN type=4 THEN "Change Control" WHEN type=5 then "OOS" ELSE "" END as training_type'
//                . ', CASE WHEN training_master.status = 1 THEN "Pending" WHEN training_master.status = 2 THEN "Ongoing" WHEN training_master.status=3 THEN "Completed" ELSE "" END as status'
                . ' from training_master '
                . ' inner join users  on training_master.created_by =  users.id '
                . ' inner join status_masters on status_masters.id =  training_master.status '
                . ' where training_master.is_delete = 0  order by training_master.id ASC';
            $res2 = $this->db->query($query);
        }


        $res = array_merge($res1->result(), $res2->result());
//        $res = $this->a_unique($res);
//        $res = array_unique($res);
        $res = array_map("unserialize", array_unique(array_map("serialize", $res)));

//        $res = (object) $res;
//        echo $this->db->last_query();

        return $res;
    }

//    function a_unique($array) {
//        $array_unique = array();
//        foreach ($array as $key => $value) {
//            $array_unique["$value->id"] = true;
//        }
//        return array_keys($array_unique);
//    }

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'training');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_training($id)
    {
        $this->db->select('*');
        $this->db->from('training_master');
        $this->db->where('id', $id);
        $res = $this->db->get();
        return $res->row();
    }

    function get_all_ref_no($field = "", $type = "")
    {

        if ($field !== "") {
            $this->db->select($field);
        } else {
            $this->db->select("*");
        }
        $this->db->from($type);
        $this->db->where('is_delete', 0);
        $res = $this->db->get();
//        echo $this->db->last_query();
        return $res->result();
    }

    function get_sop_name($ref_no, $version)
    {
        $this->db->select('*');
        $this->db->from('sop_master');
        $this->db->where('is_delete', 0);
        $this->db->where('ref_no', $ref_no);
        $this->db->order_by('version', 'DESC');
        $res = $this->db->get();
//        echo $this->db->last_query();
        return $res->row();
    }

    function get_all_ref_no_versions($type, $ref_no)
    {
        if ($type == 1 && $ref_no !== "") {
            $this->db->select('version');
            $this->db->from('sop_master');
            $this->db->where('is_delete', 0);
            $this->db->where('ref_no', $ref_no);
            $res = $this->db->get();
//            echo $this->db->last_query();
            return $res->row();
        }
    }

    function save_exam($data)
    {
        $this->db->insert('training_result', $data);
    }

    function get_all_training_users($id)
    {
        $this->db->select('GROUP_CONCAT(user_id) as user_ids');
        $this->db->from('training_participants t');
        $this->db->join('users u', 'u.id = t.user_id');
        $this->db->where('t.training_id', $id);
        $this->db->where('t.is_delete', 0);
        $this->db->group_by('t.training_id');
        $this->db->order_by('u.username', 'ASC');
        $res = $this->db->get();
//        echo $this->db->last_query();
        return $res->row();
    }

    function get_all_training_users_status($id)
    {
        $this->db->select('user_id as user_ids,is_accepted,t.id as participent_id,t.effectivness_check,t.attempt_count,t.completed_date');
        $this->db->from('training_participants t');
        $this->db->join('users u', 'u.id = t.user_id');
        $this->db->where('t.training_id', $id);
        $this->db->where('t.is_delete', 0);
        $this->db->where('u.status', '1');
//        $this->db->group_by('t.training_id');
        $this->db->order_by('u.username', 'ASC');
        $res = $this->db->get();
//        echo $this->db->last_query();
        return $res->result();
    }

    function get_all_training_users_status_single($id, $user_id)
    {
        $this->db->select('user_id as user_ids,is_accepted,t.id as participent_id,t.effectivness_check,t.attempt_count,t.completed_date,u.username,u.first_name,u.last_name');
        $this->db->from('training_participants t');
        $this->db->join('users u', 'u.id = t.user_id');
        $this->db->where('t.training_id', $id);
        $this->db->where('t.user_id', $user_id);
        $this->db->where('t.is_delete', 0);
//        $this->db->group_by('t.training_id');
        $this->db->order_by('u.username', 'ASC');
        $res = $this->db->get();
//        echo $this->db->last_query();
        return $res->result();
    }

    function get_all_training_users_status_export($id)
    {

        $this->db->select('CONCAT(u.first_name, " ", u.last_name) AS Trainee_name,t.is_delete,u.id as UserId,u.status as userStatus,DATE_FORMAT(t.target_date, "%d-%m-%Y") as Targe_date,DATE_FORMAT(t.completed_date, "%d-%m-%Y") as Completed_date,tm.name as Training_name', FALSE);
//        $this->db->select('user_id as user_ids,is_accepted,t.id as participent_id,t.effectivness_check,t.attempt_count,t.completed_date,u.username,u.first_name,u.last_name');
        $this->db->from('training_participants t');
        $this->db->join('users u', 'u.id = t.user_id');
        $this->db->join('training_master tm', 'tm.id = t.training_id');
        $this->db->where('t.training_id', $id);
//        $this->db->where('t.user_id', $user_id);
//        $this->db->where('t.is_delete', 0);
//        $this->db->group_by('t.training_id');
        $this->db->order_by('u.username', 'ASC');
        $this->db->group_by('u.username');
        $res = $this->db->get();
//        echo $this->db->last_query();
        return $res->result('array');
    }
    function get_all_training_users_status_export_view($id)
    {

        $this->db->select('CONCAT(u.first_name,  " ",  , u.last_name) AS Trainee_name,t.is_delete,u.id as UserId,u.status as userStatus,DATE_FORMAT(t.target_date, "%d-%m-%Y") as Targe_date,DATE_FORMAT(t.completed_date, "%d-%m-%Y") as Completed_date,tm.name as Training_name,u.username', FALSE);
//        $this->db->select('user_id as user_ids,is_accepted,t.id as participent_id,t.effectivness_check,t.attempt_count,t.completed_date,u.username,u.first_name,u.last_name');
        $this->db->from('training_participants t');
        $this->db->join('users u', 'u.id = t.user_id');
        $this->db->join('training_master tm', 'tm.id = t.training_id');
        $this->db->where('t.training_id', $id);
//        $this->db->where('t.user_id', $user_id);
//        $this->db->where('t.is_delete', 0);
//        $this->db->group_by('t.training_id');
        $this->db->order_by('u.username', 'ASC');
        $this->db->group_by('u.username');
        $res = $this->db->get();
//        echo $this->db->last_query();
        return $res->result('array');
    }

    function get_all_training_docs($id)
    {
        $this->db->select('*');
        $this->db->from('training_documents');
        $this->db->where('training_id', $id);
        $this->db->where('is_delete', 0);
        $res = $this->db->get();
        return $res->result();
    }

    function save_training($data)
    {
        $this->db->insert('training_master', $data);
        return $this->db->insert_id();
    }

    function update_training($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('training_master', $data);
    }

    function save_training_participants($data)
    {

        $this->db->select('*');
        $this->db->from('training_participants');
        $this->db->where('training_id', $data['training_id']);
        $this->db->where('user_id', $data['user_id']);
        $this->db->where('is_delete', 0);
        $res = $this->db->get()->row();
        if (empty($res)) {
            $this->db->insert('training_participants', $data);
            return $this->db->insert_id();
        }
    }

    function update_training_participants($data, $fields)
    {
        foreach ($fields as $key => $value) {
            $this->db->where($key, $value);
        }
        $this->db->update('training_participants', $data);
//        echo $this->db->last_query();
    }

    function update_trining_result($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('training_participants', $data);
//        echo $this->db->last_query();
    }

    function get_all_users()
    {
        $this->db->select('u.*, d.name as department_name');
        $this->db->from('users u');
        $this->db->join('departments d', 'u.departments_id = d.id', 'left');
        $this->db->where('u.is_delete', '0');
        $this->db->where('u.status', '1');
        $this->db->where('u.is_sys_admin', '0');
        $this->db->order_by('u.username', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    function save_document($data)
    {
        $this->db->insert('training_documents', $data);
    }

    function update_document($data, $fields)
    {
        foreach ($fields as $key => $value) {
            $this->db->where($key, $value);
        }

        $this->db->update('training_documents', $data);
    }

    function delete_training($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('training_master', $data);
    }

    function get_all_training_questions($id)
    {
        $this->db->select('tq.*,u.username');
        $this->db->from('training_questionnaire tq');
        $this->db->join('users u', 'u.id = tq.created_by');
        $this->db->where('training_id', $id);
        $this->db->where('tq.is_delete', 0);
        $res = $this->db->get();
        return $res->result();
    }

    function save_question($data)
    {
        $this->db->insert('training_questionnaire', $data);
        return $this->db->insert_id();
    }

    function update_question($data, $fields)
    {
        foreach ($fields as $key => $value) {
            $this->db->where($key, $value);
        }
        $this->db->update('training_questionnaire', $data);
//        echo $this->db->last_query();
    }

    function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }

}
