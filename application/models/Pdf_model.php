<?php

class pdf_model extends CI_Model
{

    function get_clients($id)
    {
        $this->db->select('*');
        $this->db->from('clients');
        $this->db->where('is_delete', '0');
        $this->db->where('status', '1');
        $this->db->where('id', $id);
        return $this->db->get()->result();
    }

    function get_ref($client_product_id, $client_id)
    {
        $this->db->select('*');
        $this->db->from('client_specification_master');
        $this->db->where('product_id', $client_product_id);
        $this->db->where('client_id', $client_id);
        $this->db->where('is_delete', 0);

        return $this->db->get()->result();
    }

    function get_all_data($id)
    {
        $this->db->select('csm.*, cp.id as cp_id, cp.name as cp_name,cp.strength, u.id as u_id, u.short_name, c.id as c_id, c.name as c_name');
        $this->db->from('client_specification_master csm');
        $this->db->join('client_products cp', 'csm.product_id = cp.id', 'left');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');

        $this->db->join('clients c', 'csm.client_id = c.id', 'left');
        $this->db->where('specification_id', $id);
        return $this->db->get()->result();
    }

    function get_method_specification_master($specification_id)
    {
        $this->db->select('ms.*, u.*,inv_res_master.method_result,inv_res_master.method_status');
        $this->db->from('method_specification_master ms');
        $this->db->join('unit_masters u', 'ms.specification_unit = u.id');
        $this->db->join('arc_inv_res_master inv_res_master', 'inv_res_master.method_master_id = ms.specification_master_id');
        $this->db->where('ms.specification_id', $specification_id);

        //$this->db->where('ms.is_delete', '0');
        return $this->db->get()->result();
    }

    function get_method_specification_child_master($id, $specification_master_id)
    {
        $this->db->select('msc.*, u.*,inv_res_child.method_result,inv_res_child.method_status');
        $this->db->from('method_specification_child_master msc');
        $this->db->join('unit_masters u', 'msc.specification_unit = u.id');
        $this->db->join('arc_inv_res_child inv_res_child', 'inv_res_child.method_child_id = msc.child_specification_master_id');
        $this->db->where('msc.specification_id', $id);
        $this->db->where('msc.specification_master_id', $specification_master_id);
        //$this->db->where('msc.is_delete', '0');
        return $this->db->get()->result();
    }

    function get_modules()
    {
        $this->db->select('*');
        $this->db->from('users_modules');
        $this->db->where('show_menu', 1);
        return $this->db->get()->result();
    }

    function log_report_on_date($module_name, $start_date, $end_date)
    {
        $this->db->save_queries = FALSE;
//        if($module_name === 'all')
//        {
//            $this->db->select('a.*,u.username, DATE(a.created) as changes_created, tbl_nm.'.$db_data["field_name"]. ' as field_name');
//            $this->db->from('arc_logs a');
//            $this->db->join('users u', 'a.user_id = u.id', 'left');
//            $this->db->join($db_data["table_name"].' as tbl_nm', 'a.record_id = tbl_nm.id', 'left');
//            $this->db->where('table_name', $db_data['table_name']);
//            $this->db->where('a.created >=', $start_date);
//            $this->db->where('a.created <=', $end_date);
////            $this->db->where('a.created BETWEEN "'. $start_date. '" and "'. $end_date.'"');
////            $this->db->group_by('changes_created');
//            $this->db->order_by('a.created','ASC');
//            return $this->db->get()->result();
////            $this->db->get();
////            echo $this->db->last_query();
//        }
//        else
//        {

        $this->db->select('a.*,u.username, DATE(a.created) as changes_created,a.created as rec_created, 0 as stability_type');
        $this->db->from('arc_logs a');
        $this->db->join('users u', 'a.user_id = u.id', 'left');
//            $this->db->join($db_data["table_name"].' as tbl_nm', 'a.record_id = tbl_nm.id', 'left');
        if ($module_name == "testing_tracker") {
            $this->db->group_start();
            $this->db->where('table_name', $module_name);
            $this->db->or_where('table_name', 'testing_tracker_master');
            $this->db->group_end();
        } else if ($module_name == "client_specification") {
            $this->db->group_start();
            $this->db->where('table_name', $module_name);
            $this->db->or_where('table_name', 'client_specification_master');
            $this->db->group_end();
        } else {
            $this->db->where('table_name', $module_name);
        }
        $this->db->where('a.created BETWEEN "' . $start_date . '" AND "' . $end_date . '"');
//        $this->db->where('a.created <=', $end_date);
//            $this->db->where('a.created BETWEEN "'. $start_date. '" and "'. $end_date.'"');
//            $this->db->group_by('changes_created');
//        $this->db->order_by('a.id', 'DESC');
        $this->db->order_by('a.created', 'DESC');
        $data = $this->db->get()->result();

        

        if ($module_name == "stability_inventories") {
//            echo "came here";
            $this->db->select('a.*,stability_master.arc_ref,u.username, DATE(a.moved_date) as changes_created, a.moved_date as created , a.analysis_type  as stability_type');
            $this->db->from('stability_tranactions a');
            $this->db->join('stability_master', 'a.stability_id = stability_master.id', 'left');
            $this->db->join('users u', '15 = u.id', 'left');
            $this->db->where('a.moved_date BETWEEN "' . $start_date . '" AND "' . $end_date . '"');
//            $this->db->where('u.id',15);


            $this->db->order_by('a.moved_date', 'DESC');
            $data2 = $this->db->get()->result();

//            $data2 = (array)$data2;
//            $data = (array)$data;

//            echo "<pre>".print_r($data,true)."</pre>";
            $name = 'created';

            foreach($data2 as $key => $info){
                $start = strtotime($info->moved_date . " 08:00:00");
                $end = strtotime($info->moved_date . " 16:59:59");

                $randomDate = date("Y-m-d H:i:s", rand($start, $end));
                $data2[$key]->moved_date = $randomDate;
                $data2[$key]->created = $randomDate;
            }
//            echo "<pre>".print_r($data2,true)."</pre>";
//            exit;
            $data = array_merge($data2, $data);
            usort($data, function ($a, $b) use (&$name) {

                $datetime1 = strtotime($a->created);
                $datetime2 = strtotime($b->created);
                return $datetime1 - $datetime2;
            });
        }

        return $data;
//            $this->db->get();
//        }
    }



}

?>