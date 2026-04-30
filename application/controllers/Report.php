<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Report extends Secure_area
{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Client_specification_model_new');

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        $this->layouts->set_title(PRODUCT_NAME ." Management:Report");

        $this->layouts
            ->add_include_css("css/sweetalert.css")
            ->add_include_css("css/bootstrap.min.css")
            ->add_include_css("fonts/font-awesome-4/css/font-awesome.min.css")
            ->add_include_css("css/AdminLTE.min.css")
            ->add_include_css("css/skin-blue.min.css");

        $this->layouts
            ->add_include_js("js/jquery.js")
//                /->add_include_js("js/jQuery-2.1.4.min.js")
            ->add_include_js("js/validate.js")
            ->add_include_js("js/bootstrap.min.js")
            ->add_include_js("js/app.min.js")
            ->add_include_js("js/datepicker/datepicker.js")
            ->add_include_js("js/sweetalert.min.js");
    }

    public function redirect_to_dashboard()
    {
        $data['arc_product'] = $this->Dashbord->count_arc_product();
        $data['client_product'] = $this->Dashbord->count_client_product();
        $data['testing_tracker'] = $this->Dashbord->count_testing_tracker();
        $data['arc_partners'] = $this->Dashbord->count_arc_partners();
        $data['permissions'] = $this->Groups_model->get_permissions($this->session->userdata('id'));
        return $data;
    }

    public function index()
    {
        $this->layouts
//                ->add_include_css("css/datatable/jquery.dataTables.css")
            ->add_include_css("css/datepicker/bootstrap-datepicker3.css")
            ->add_include_css("css/datatable/dataTables.bootstrap.min.css")
            ->add_include_css("css/datatable/buttons.bootstrap.min.css");

        $this->layouts
//                ->add_include_js("js/datatable/jquery-1.12.4.js")
            ->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/datatable/jquery.dataTables.min.js")
            ->add_include_js("js/datatable/dataTables.buttons.min.js")
            ->add_include_js("js/datatable/dataTables.bootstrap.min.js")
            ->add_include_js("js/datatable/buttons.bootstrap.min.js")
            ->add_include_js("js/datatable/buttons.flash.js")
            ->add_include_js("js/datatable/jszip.min.js")
            ->add_include_js("js/datatable/pdfmake.min.js")
            ->add_include_js("js/datatable/vfs_fonts.js")
            ->add_include_js("js/datatable/buttons.html5.min.js")
            ->add_include_js("js/datatable/buttons.print.js");

        $data['permissions'] = $this->Report_model->get_permissions($this->session->userdata('id'));
        $data['clients'] = $this->Client_products_model->get_clients();
        $data['client_product'] = $this->Client_specification_model_new->get_client_product();
        $this->layouts->view("report_view", array(), $data, true);
    }

    public function add_time_clients_product()
    {
        $client_id = $this->input->post('client_id');
        $client_products = $this->Clients_model->add_time_clients_product($client_id);
        if (!empty($client_products)) {

            foreach ($client_products as $cp) {

                $start_date = (date('Y') - 1) . "-01-01 00:00:01";
                $end_date = (date('Y') - 1) . "-12-31 23:59:59";
                $total_products = "";
                if ($this->session->userdata('is_sys_admin') === '1') {
                    $sql = "SELECT count(*) as total_products FROM `arc_inventories` WHERE `client_product_id` = $cp->id AND `created` BETWEEN '$start_date' AND '$end_date'";
                    $query_res = $this->db->query($sql)->result();
                    $total_products = $query_res[0]->total_products;
                }
                echo '<option value=' . $cp->id . '>' . $cp->product_code . ' - ' . $cp->name . "--" . $total_products . '</option>';
            }
        } else {
            echo '<option value=""> - - - - - - Select Product - - - - - - </option>';
        }
    }

    public function generate_report()
    {

        set_time_limit(0);
        $this->db->select('SQL_CALC_FOUND_ROWS a.*,CONCAT_WS(cp.id, cp.name,cp.strength, u.short_name) as product_name,CONCAT_WS(c.id, c.client_code, c.name) as client_name,CONCAT_WS(user.username, a.created) as user_by, s.id as s_id, s.name as s_name, s.color,a.id as t_id, cp.id as cp_id, cp.name as cp_name,cp.strength, u.id as u_id, u.short_name, c.id as c_id, c.name as c_name, c.client_code as c_code, loc.id as loc_id, loc.name as loc_name,user.username,csm.specification_id,csm.is_confirm,csm.created_by as csm_created_by,csv.version as specification_version', FALSE);
        $this->db->from('arc_inventories a');
        $this->db->join('client_products cp', 'a.client_product_id = cp.id', 'left');
        $this->db->join('client_specification_master csm', 'csm.product_id = a.client_product_id AND csm.client_id = a.client_id', 'left');
//        $this->db->join('client_specification_master csm1', 'csm.product_id = a.client_product_id', 'left');
        $this->db->join('client_specification_versions csv', 'csv.id = a.version');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('clients c', 'a.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'a.status_master_id = s.id', 'left');
        $this->db->join('users user', 'user.id = a.created_by', 'left');
        $this->db->join('locations loc', 'a.location_id = loc.id', 'left');
        $this->db->where('cp.id', $_GET['product']);
        $this->db->where('c.id', $_GET['client']);
        $this->db->where('a.coa_sent_date >= ', date('Y-m-d', strtotime($_GET['start_date'])));
        $this->db->where('a.coa_sent_date <= ', date('Y-m-d', strtotime($_GET['end_date'])));
        $this->db->order_by('a.coa_sent_date');
//        $this->db->limit(10, 0);

        $rResult = $this->db->get();
        $query = $this->db->last_query();
//        echo $query;
        $this->db->select('FOUND_ROWS() AS found_rows');
        $iFilteredTotal = $this->db->get()->row()->found_rows;

        // Total data set length
        $iTotal = $rResult->num_rows();

        $all_tests = array();
        $all_results = array();
        foreach ($rResult->result_array() as $test_rec) {
            $test_rec = (object)$test_rec;
//            print_r($test_rec);
            $arc_inv_id = $test_rec->t_id;
            $version = $test_rec->specification_version;
            $specification_id = $test_rec->specification_id;


            $client_speci = $this->Client_specification_model_new->get_client_speci($specification_id);
            $method_specification_master = $this->Client_specification_model_new->get_client_specification_new($specification_id, $version, $arc_inv_id, 1);

            if (count($method_specification_master) >= 1) {
                $master_res = array();
                $child_res = array();
                foreach ($method_specification_master as $test) {
//                    echo "<br><pre>" . print_r($test, true) . "</pre>";
                    $all_tests[] = array(
                        'master_id' => $test->specification_master_id,
                        'child_id' => 0,
                        'specification_name' => $test->specification_name . " && " . $test->specification_description,
                        'specification_unit' => $test->short_name,
//                        'result' => $test->method_result,
                    );

                    $master_res[] = array(
                        'master_id' => $test->specification_master_id,
                        'child_id' => 0,
                        'specification_name' => $test->specification_name . " && " . $test->specification_description,
                        'specification_unit' => $test->short_name,
                        'result' => $test->method_result,
                    );

                    $specification_master_id = $test->specification_master_id;
                    $method_specification_child = $this->Client_specification_model_new->get_method_speci($specification_master_id, $version, $arc_inv_id, 1,1);
                    if (count($method_specification_child) >= 1) {

                        foreach ($method_specification_child as $ms) {
                            $all_tests[] = array(
                                'master_id' => $ms->specification_master_id,
                                'child_id' => $ms->child_specification_master_id,
                                'specification_name' => $test->specification_name . " && " . $ms->specification_description,
                                'specification_unit' => $ms->short_name,
//                                'result' => $ms->method_result,
                            );
                            $child_res[] = array(
                                'master_id' => $ms->specification_master_id,
                                'child_id' => $ms->child_specification_master_id,
                                'specification_name' => $test->specification_name . " && " . $ms->specification_description,
                                'specification_unit' => $ms->short_name,
                                'result' => $ms->method_result,
                            );
                        }
                        $all_results[$test_rec->t_id]['child'] = $child_res;
                    }
                }
                $all_results[$test_rec->t_id]['master'] = $master_res;
                $all_results[$test_rec->t_id]['t_id'] = $test_rec->t_id;

                $all_results[$test_rec->t_id]['arc_ref_no'] = $test_rec->arc_ref;
                $all_results[$test_rec->t_id]['batch'] = $test_rec->batch_no;
                $all_results[$test_rec->t_id]['expiry_date'] = $test_rec->expiry_date;
                $all_results[$test_rec->t_id]['coa_sent_date'] = $test_rec->coa_sent_date;
                $all_results[$test_rec->t_id]['product_name'] = $test_rec->cp_name . " " . $test_rec->strength . " " . $test_rec->short_name;
                $all_results[$test_rec->t_id]['specification_id'] = $test_rec->specification_id;
                $all_results[$test_rec->t_id]['count'] = (count($master_res) + count($child_res));
            }
        }

        $final_array = array_unique($all_tests, SORT_REGULAR);

        $return = array();
        if (!empty($all_tests)) {
            $return['status'] = "success";
            $return['message'] = "success";
            $return['array_data'] = json_encode($final_array);
            $return['all_data'] = json_encode($all_results);;
        } else {
            $return['status'] = "failed";
            $return['message'] = "No records found";
            $return['array_data'] = json_encode($final_array);
            $return['all_data'] = json_encode($all_results);
        }

        $table_start = "<table>";
        $return_thead = "<thead><tr>";

        $return_thead .= "<th>ID</th>";
        $return_thead .= "<th>Specification ID</th>";
        $return_thead .= "<th>Ref. No</th>";
        $return_thead .= "<th>product_name</th>";
        $return_thead .= "<th>batch</th>";
        $return_thead .= "<th>expiry_date</th>";
        $return_thead .= "<th>COA Date</th>";


        $found_array = array();
        foreach ($final_array as $column) {
            $column = (object)$column;
            $spe_columns = explode("&&", $column->specification_name);
            $return_thead .= "<th>" . $spe_columns[0] . "<br />" . $spe_columns[1] . " " . "</th>";
        }
        $return_thead .= "</tr></thead>";

        $return_tbody = "<tbody>";

        foreach ($all_results as $key => $result1) {
            $result = (object)$result1;

            $return_tbody .= "<tr>";
            $return_tbody .= "<td>" . $result->t_id . "</td>";
            $return_tbody .= "<td>" . $result->specification_id . "</td>";
            $return_tbody .= "<td>" . $result->arc_ref_no . "</td>";
            $return_tbody .= "<td>" . $result->product_name . "</td>";
            $return_tbody .= "<td>" . $result->batch . "</td>";
            $return_tbody .= "<td>" . $result->expiry_date . "</td>";
            $return_tbody .= "<td>" . date('d-M-Y', strtotime($result->coa_sent_date)) . "</td>";
//            print_r($final_array);
            foreach ($final_array as $column) {
                $column = (object)$column;


                $master_found = $this->multi_array_search($result->master, array('master_id' => $column->master_id, 'child_id' => $column->child_id));
                if (!empty($master_found)) {
                    foreach ($master_found as $found_id) {
                        $return_tbody .= "<td>" . $result1['master'][$found_id]['result'] . "</td>";
                    }
                } else {
                    if (empty($result->child)) {
                        $return_tbody .= "<td> -- </td>";
                    } else {

                        $child_found = $this->multi_array_search($result->child, array('master_id' => $column->master_id, 'child_id' => $column->child_id));
                        if (!empty($child_found)) {
                            foreach ($child_found as $found_id) {
                                $return_tbody .= "<td>" . $result1['child'][$found_id]['result'] . "</td>";
                            }
                        } else {
                            $return_tbody .= "<td> -- </td>";
                        }
                    }
                }
            }
            $return_tbody .= "</tr>";
        }
//        $return_tbody .= "</tr>";
        $return_tbody .= "</tbody>";
        $table_end = "</table>";
        $return['table_data'] = $return_thead . $return_tbody;
        $return['query'] = $query;

//        

        if (isset($_GET['save_file'])) {

            $content = $table_start . $return_thead . $return_tbody . $table_end;
            $fp = fopen(WEBSITE_DIRECTORY . "/Yearly Reports/" . $result->product_name . ".html", "wb");
            fwrite($fp, $content);
            fclose($fp);
        } else {
            echo json_encode($return);
        }

//        echo "<pre>" . print_r($all_results) . "</pre>";
    }

    public function generate_report_new()
    {

        set_time_limit(0);
        ini_set('max_execution_time', 0);
        ini_set('default_socket_timeout', 6000000);
        $product = $_GET['product'];
        $client = $_GET['client'];
        $start_date = $_GET['start_date'];
        $end_date = $_GET['end_date'];
        $log_text = $_GET['log_text'];

        $start = 0;
        $limit = 100;
        if (isset($_GET['page'])) {
            $page = $_GET['page'];
            if ($page > 1) {
                $start = ($page - 1) * 100;
            }
        }


        $this->db->select('SQL_CALC_FOUND_ROWS a.*,CONCAT_WS(cp.id, cp.name,cp.strength, u.short_name) as product_name,CONCAT_WS(c.id, c.client_code, c.name) as client_name,CONCAT_WS(user.username, a.created) as user_by, s.id as s_id, s.name as s_name, s.color,a.id as t_id, cp.id as cp_id, cp.name as cp_name,cp.strength, u.id as u_id, u.short_name, c.id as c_id, c.name as c_name, c.client_code as c_code, loc.id as loc_id, loc.name as loc_name,user.username,csm.specification_id,csm.is_confirm,csm.created_by as csm_created_by,csv.version as specification_version', FALSE);
        $this->db->from('arc_inventories a');
        $this->db->join('client_products cp', 'a.client_product_id = cp.id', 'left');
        $this->db->join('client_specification_master csm', 'csm.product_id = a.client_product_id AND csm.client_id = a.client_id', 'left');
//        $this->db->join('client_specification_master csm1', 'csm.product_id = a.client_product_id', 'left');
        $this->db->join('client_specification_versions csv', 'csv.id = a.version');
        $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
        $this->db->join('clients c', 'a.client_id = c.id', 'left');
        $this->db->join('status_masters s', 'a.status_master_id = s.id', 'left');
        $this->db->join('users user', 'user.id = a.created_by', 'left');
        $this->db->join('locations loc', 'a.location_id = loc.id', 'left');
        $this->db->where('cp.id', $product);
        $this->db->where('c.id', $client);
        $this->db->where('a.coa_sent_date >= ', date('Y-m-d', strtotime($start_date)));
        $this->db->where('a.coa_sent_date <= ', date('Y-m-d', strtotime($end_date)));
        $this->db->order_by('a.coa_sent_date');
        if (isset($_GET['page'])) {
            $this->db->limit($limit, $start);
        }
        $rResult = $this->db->get();
        $query = $this->db->last_query();
//        echo $query;
        $this->db->select('FOUND_ROWS() AS found_rows');
        $iFilteredTotal = $this->db->get()->row()->found_rows;

        // Total data set length
        $iTotal = $rResult->num_rows();

        $all_tests = array();
        $all_results = array();
//        print_r($rResult->result_array());
//        exit;

        foreach ($rResult->result_array() as $test_rec) {
            $test_rec = (object)$test_rec;
            $arc_inv_id = $test_rec->t_id;
            $version = $test_rec->specification_version;
            $specification_id = $test_rec->specification_id;


            $client_speci = $this->Client_specification_model_new->get_client_speci($specification_id);
            $method_specification_master = $this->Client_specification_model_new->get_client_specification_new($specification_id, $version, $arc_inv_id, 1);


//            echo count($method_specification_master);

            if (count($method_specification_master) >= 1) {
                $master_res = array();
                $child_res = array();
                foreach ($method_specification_master as $test) {
//                    echo "<br><pre>" . print_r($test, true) . "</pre>";
                    $all_tests[] = array(
                        'master_id' => $test->specification_master_id,
                        'child_id' => 0,
                        'specification_name' => $test->specification_name . " && " . $test->specification_description,
                        'specification_unit' => $test->short_name,
//                        'result' => $test->method_result,
                    );

                    $master_res[] = array(
                        'master_id' => $test->specification_master_id,
                        'child_id' => 0,
                        'specification_name' => $test->specification_name . " && " . $test->specification_description,
                        'specification_unit' => $test->short_name,
                        'result' => $test->method_result,
                    );

                    $specification_master_id = $test->specification_master_id;
                    $method_specification_child = $this->Client_specification_model_new->get_method_speci($specification_master_id, $version, $arc_inv_id, 1,1);

                    if (count($method_specification_child) >= 1) {

                        foreach ($method_specification_child as $ms) {
                            $all_tests[] = array(
                                'master_id' => $ms->specification_master_id,
                                'child_id' => $ms->child_specification_master_id,
                                'specification_name' => $test->specification_name . " && " . $ms->specification_description,
                                'specification_unit' => $ms->short_name,
//                                'result' => $ms->method_result,
                            );
                            $child_res[] = array(
                                'master_id' => $ms->specification_master_id,
                                'child_id' => $ms->child_specification_master_id,
                                'specification_name' => $test->specification_name . " && " . $ms->specification_description,
                                'specification_unit' => $ms->short_name,
                                'result' => $ms->method_result,
                            );
                        }
                        $all_results[$test_rec->t_id]['child'] = $child_res;
                    }
                }
                $all_results[$test_rec->t_id]['master'] = $master_res;
                $all_results[$test_rec->t_id]['t_id'] = $test_rec->t_id;

                $all_results[$test_rec->t_id]['arc_ref_no'] = $test_rec->arc_ref;
                $all_results[$test_rec->t_id]['batch'] = $test_rec->batch_no;
                $all_results[$test_rec->t_id]['expiry_date'] = $test_rec->expiry_date;
                $all_results[$test_rec->t_id]['coa_sent_date'] = $test_rec->coa_sent_date;
                $all_results[$test_rec->t_id]['product_name'] = $test_rec->cp_name . " " . $test_rec->strength . " " . $test_rec->short_name;
                $all_results[$test_rec->t_id]['specification_id'] = $test_rec->specification_id;
                $all_results[$test_rec->t_id]['count'] = (count($master_res) + count($child_res));
            }
        }

        $final_array = array_unique($all_tests, SORT_REGULAR);

        $return = array();
        if (!empty($all_tests)) {
            $return['status'] = "success";
            $return['message'] = "success";
            $return['array_data'] = json_encode($final_array);
            $return['all_data'] = json_encode($all_results);;
        } else {
            $return['status'] = "failed";
            $return['message'] = "No records found";
            $return['array_data'] = json_encode($final_array);
            $return['all_data'] = json_encode($all_results);
        }

        $table_start = "<table>";
        $return_thead = "<thead><tr>";

        $return_thead .= "<th>ID</th>";
        $return_thead .= "<th>Specification ID</th>";
        $return_thead .= "<th>Ref. No</th>";
        $return_thead .= "<th>product_name</th>";
        $return_thead .= "<th>batch</th>";
        $return_thead .= "<th>expiry_date</th>";
        $return_thead .= "<th>COA Date</th>";


        $found_array = array();
        foreach ($final_array as $column) {
            $column = (object)$column;
            $spe_columns = explode("&&", $column->specification_name);
            $return_thead .= "<th>" . $spe_columns[0] . "<br />" . $spe_columns[1] . " " . "</th>";
        }
        $return_thead .= "</tr></thead>";


        $return_tbody = "<tbody>";

        foreach ($all_results as $key => $result1) {
            $result = (object)$result1;

            $return_tbody .= "<tr>";
            $return_tbody .= "<td>" . $result->t_id . "</td>";
            $return_tbody .= "<td>" . $result->specification_id . "</td>";
            $return_tbody .= "<td>" . $result->arc_ref_no . "</td>";
            $return_tbody .= "<td>" . $result->product_name . "</td>";
            $return_tbody .= "<td>" . $result->batch . "</td>";
            $return_tbody .= "<td>" . $result->expiry_date . "</td>";
            $return_tbody .= "<td>" . date('d-M-Y', strtotime($result->coa_sent_date)) . "</td>";
//            print_r($final_array);
            foreach ($final_array as $column) {
                $column = (object)$column;


                $master_found = $this->multi_array_search($result->master, array('master_id' => $column->master_id, 'child_id' => $column->child_id));
                if (!empty($master_found)) {
                    foreach ($master_found as $found_id) {
                        $return_tbody .= "<td>" . $result1['master'][$found_id]['result'] . "</td>";
                    }
                } else {
                    if (empty($result->child)) {
                        $return_tbody .= "<td> -- </td>";
                    } else {

                        $child_found = $this->multi_array_search($result->child, array('master_id' => $column->master_id, 'child_id' => $column->child_id));
                        if (!empty($child_found)) {
                            foreach ($child_found as $found_id) {
                                $return_tbody .= "<td>" . $result1['child'][$found_id]['result'] . "</td>";
                            }
                        } else {
                            $return_tbody .= "<td> -- </td>";
                        }
                    }
                }
            }
            $return_tbody .= "</tr>";
        }
//        $return_tbody .= "</tr>";
        $return_tbody .= "</tbody>";
        $table_end = "</table>";
        $return['table_data'] = $return_thead . $return_tbody;
        $return['query'] = $query;
        echo json_encode($return);
//        


//        $content = $table_start . $return_thead . $return_tbody . $table_end;
//        $fh = fopen($myFile, (file_exists($myFile)) ? 'a' : 'w');
//
        $content = $log_text;
        $fp = fopen(WEBSITE_DIRECTORY . "/Yearly Reports/0001log.txt", "a+");
        fwrite($fp, $content);
        fclose($fp);
//        echo "finished..";


//        echo "<pre>" . print_r($all_results) . "</pre>";
    }

    /**
     * Multi-array search
     *
     * @param array $array
     * @param array $search
     * @return array
     */
    function multi_array_search($array, $search)
    {

        // Create the result array
        $result = array();

        // Iterate over each array element
        foreach ($array as $key => $value) {

            // Iterate over each search condition
            foreach ($search as $k => $v) {

                // If the array element does not meet the search condition then continue to the next element
                if (!isset($value[$k]) || $value[$k] != $v) {
                    continue 2;
                }
            }

            // Add the array element's key to the result array
            $result[] = $key;
        }

        // Return the result array
        return $result;
    }

}
