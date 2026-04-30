<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';
//require_once("./vendor/dompdf/dompdf/autoload.inc.php");
require_once("./vendor/autoload.php");

use Dompdf\Dompdf;
use Dompdf\Options;

class Oos_master extends Secure_area
{

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     *        http://example.com/index.php/welcome
     *    - or -
     *        http://example.com/index.php/welcome/index
     *    - or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see http://codeigniter.com/user_guide/general/urls.html
     */
    function __construct()
    {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }


        /* if ($this->session->userdata('is_sys_admin') === '1') {
             $this->db->select('*', FALSE);
             $this->db->from('oos_master');
             $rResult = $this->db->get();
             foreach ($rResult->result_array() as $key => $t) {
                 $oos = (object)$t;
                 if ($oos->testing_ref_no != "") {
                     $allTests = explode(",", $oos->testing_ref_no);
                     foreach ($allTests as $test) {
                         if ($test != "") {
                             $this->db->select('id', FALSE);
                             $this->db->from('arc_inventories');
                             $this->db->where('arc_ref', "$test");
                             $query = $this->db->get();
                             if ($query->num_rows() > 0) {
                                 $row = $query->row();
                                 echo "<pre>" . print_r($row, true) . "</pre>";


                                 $this->db->select('*', FALSE);
                                 $this->db->from('oos_testing_ref_no');
                                 $this->db->where('arc_inventories_id', "$row->id");
                                 $this->db->where('master_id', "$oos->id");
                                 $query = $this->db->get();
                                 if ($query->num_rows() > 0) {

                                 } else {
                                     $insertData = array(
                                         'master_id' => $oos->id,
                                         'arc_inventories_id' => $row->id,
                                         'is_delete' => 0,
                                     );
                                     $this->db->insert('oos_testing_ref_no', $insertData);
                                 }

                             }

                         }
                     }

                 }
                 if ($oos->maintainence_ref_no != "") {
                     $allTests = explode(",", $oos->maintainence_ref_no);
                     foreach ($allTests as $test) {
                         if ($test != "") {
                             $this->db->select('id', FALSE);
                             $this->db->from('arc_maintenance');
                             $this->db->where('arc_ref', "$test");
                             $query = $this->db->get();
                             if ($query->num_rows() > 0) {
                                 $row = $query->row();
                                 echo "<pre>" . print_r($row, true) . "</pre>";


                                 $this->db->select('*', FALSE);
                                 $this->db->from('oos_maintainence_ref_no');
                                 $this->db->where('maintainence_id', "$row->id");
                                 $this->db->where('master_id', "$oos->id");
                                 $query = $this->db->get();
                                 if ($query->num_rows() > 0) {

                                 } else {
                                     $insertData = array(
                                         'master_id' => $oos->id,
                                         'maintainence_id' => $row->id,
                                         'is_delete' => 0,
                                     );
                                     $this->db->insert('oos_maintainence_ref_no', $insertData);
                                 }

                             }
                         }
                     }
                 }


             }
             exit;
         }*/

        /* Set Title */
        $this->layouts->set_title(PRODUCT_NAME ." Management:Users");

        /* Include CSS and JS Files */
        $this->layouts
            ->add_include_css("css/sweetalert.css")
            ->add_include_css("css/bootstrap.min.css")
            ->add_include_css("fonts/font-awesome-4/css/font-awesome.min.css")
            ->add_include_css("css/AdminLTE.min.css")
            ->add_include_css("css/skin-blue.min.css");

        $this->layouts
            ->add_include_js("js/jquery.js")
            ->add_include_js("js/validate.js")
            // ->add_include_js("js/jQuery-2.1.4.min.js")
            ->add_include_js("js/bootstrap.min.js")
            ->add_include_js("js/app.min.js")
            ->add_include_js("js/sweetalert.min.js");
    }

    public function redirect_to_dashboard()
    {
        $data['arc_product'] = $this->Dashbord->count_arc_product();
        $data['client_product'] = $this->Dashbord->count_client_product();
        $data['testing_tracker'] = $this->Dashbord->count_testing_tracker();
        $data['arc_partners'] = $this->Dashbord->count_arc_partners();
        return $data;
    }

    public function index()
    {
        /* Include CSS and JS Files */
        //$this->layouts->add_include_css("css/datatable/dataTables.bootstrap.css");
        $this->layouts->add_include_css("css/datatable/dataTables.bootstrap.min.css")
            ->add_include_css("css/datatable/buttons.bootstrap.min.css");

        $this->layouts
            // ->add_include_js("js/datatable/jquery.dataTables.min.js")
            // ->add_include_js("js/datatable/dataTables.bootstrap.min.js");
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

        $data['permissions'] = $this->Oos_model->get_permissions($this->session->userdata('id'));
//        $data['all_oos'] = $this->Oos_model->get_all_oos();
        $this->layouts->view("oos_list", array(), $data, true);
    }

    public function get_data()
    {
        echo $this->Oos_model->get_data();
    }


    public function add()
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckeditor/config.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");
        $year = date("Y");
        $ref_no = $this->Document_records_model->get_ref_num("OOS", $is_year = 1);

        $ref_no = $ref_no[0]->total_record + 1;
        $ref_no = sprintf('%04d', $ref_no);
        $data['users'] = $this->Oos_model->get_all_user();
        $data['ref_no'] = "OOS/" . $year . "/" . $ref_no;
        $data['permissions'] = $this->Oos_model->get_permissions($this->session->userdata('id'));
        $data['departments'] = $this->Oos_model->get_departments();
        $this->layouts->view("oos_add", array(), $data, true);
    }

    public function get_test_search()
    {
        $searchTerm = $this->input->post('query');
        $terms = explode(",", $searchTerm);
        $terms1 = $terms;

        $searchTerm = end($terms1);
//        echo print_r($terms, true);
        unset($terms[count($terms) - 1]);

//        echo print_r($terms, true);

        $data = $this->Incident_model->get_test_search($searchTerm, $terms);
        $return_data = "";
        if (!empty($data)) {
            $return_data = '<ul class="list-unstyled">';
            foreach ($data as $key => $search) {
                $expiry_date = $search->expiry_date;
                $product_name = $search->product_name;
                $batch_no = $search->batch_no;
                $return_data .= '<li class="testli" data-id="' . $search->id . '" data-product="' . $product_name . '" data-expiry="' . $expiry_date . '" data-batch="' . $batch_no . '">' . $search->arc_ref . '</li>';
            }
            $return_data .= '</ul>';
            echo $return_data;
        }
    }

    public function get_maintainence_search()
    {
        $searchTerm = $this->input->post('query');
        $terms = explode(",", $searchTerm);
        $terms1 = $terms;

        $searchTerm = end($terms1);
//        echo print_r($terms, true);
        unset($terms[count($terms) - 1]);


        $data = $this->Incident_model->get_maintainence_search($searchTerm, $terms);
        $return_data = "";
        if (!empty($data)) {
            $return_data = '<ul class="list-unstyled">';
            foreach ($data as $key => $search) {
//                $equipment_details = $search->name . " (M.) " . $search->model . " (S.No.)" . $search->serial_no . " from " . $search->manufacturer;
                $equipment_details = $search->name;
                $return_data .= '<li class="maintainli" data-id="' . $search->id . '" data-details ="' . $equipment_details . '">' . $search->arc_ref . '</li>';
            }
            $return_data .= '</ul>';
            echo $return_data;
        }
    }

    function get_capa_ref_no($print = "1")
    {
        $year = date("Y");
        $ref_no = $this->Document_records_model->get_ref_num("CAPA/OOS", $is_year = 1);
        $ref_no = $ref_no[0]->total_record + 1;
        $ref_no = sprintf('%04d', $ref_no);
        $ref_no = "CAPA/OOS/" . $year . "/" . $ref_no;
        if ($print == "1") {
            echo $ref_no;
        } else {
            return $ref_no;
        }
    }

    function get_oos_ref_no($print = "1")
    {
        $year = date("Y");
        $ref_no = $this->Document_records_model->get_ref_num("OOS", $is_year = 1);

        $ref_no = $ref_no[0]->total_record + 1;
        $ref_no = sprintf('%04d', $ref_no);
        $ref_no = "OOS/" . $year . "/" . $ref_no;

        if ($print == "1") {
            echo $ref_no;
        } else {
            return $ref_no;
        }
    }

    public function save_oos()
    {
        $year = date("Y");
        $return = array();
        $output = $this->input->post();

//        print_r($output);

        $discoverd_on = date('Y-m-d', strtotime($output['discoverd_on']));

        $occured_on = str_replace(' - ', ' ', $output['occured_on']);
        $occured_on = date('Y-m-d H:i:s', strtotime($occured_on));


        $client_notify_email_date = str_replace(' - ', ' ', $output['client_notify_email_date']);
        $client_notify_phone_date = str_replace(' - ', ' ', $output['client_notify_phone_date']);

        $client_notify_email_date = date('Y-m-d H:i:s', strtotime($client_notify_email_date));
        $client_notify_phone_date = date('Y-m-d H:i:s', strtotime($client_notify_phone_date));

        $client_notify_by_email = 0;
        if (isset($output['client_notify_by_email'])) {
            $client_notify_by_email = 1;
        }

        $client_notify_phone = 0;
        if (isset($output['client_notify_phone'])) {
            $client_notify_phone = 1;
        }
        $client_notify_written = 0;
        if (isset($output['client_notify_written'])) {
            $client_notify_written = 1;
        }
        $reference_no = $this->get_oos_ref_no(0);
        $level_1_analyst = implode(",", $output['level_1_analyst']);
        $master_data = array(
            'reference_no' => $reference_no,
            'status' => '1',
            'discoverd_on' => $discoverd_on,
            'occured_on' => $occured_on,
            'testing_ref_no' => $output['testing_ref_no'],
            'maintainence_ref_no' => $output['maintainence_ref_no'],
            'impact' => $output['impact'],
            'details' => $output['details'],
            'client_notify_by_email' => $client_notify_by_email,
            'client_notify_email_date' => $client_notify_email_date,
            'client_notify_phone' => $client_notify_phone,
            'client_notify_phone_date' => $client_notify_phone_date,
//            'client_notify_written' => $client_notify_written,
//            'client_notify_written_date' => $output['client_notify_written_date'],
            'client_approval_required' => $output['client_approval_required'],
            'approval_description' => $output['approval_description'],
            'level_1_description' => $output['level_1_description'],
            'is_capa_required' => $output['is_capa_required'],
            'level_1_analyst' => $level_1_analyst,
            'level_1_reviewed_by' => 0,
            'level_1_approved_by' => 0,
            'is_level_1_approved' => 0,
            'level_2_analyst' => 0,
            'level_2_reviewed_by' => 0,
            'level_2_approved_by' => 0,
            'is_level_2_approved' => 0,
            'level_3_analyst' => 0,
            'level_3_reviewed_by' => 0,
            'level_3_approved_by' => 0,
            'is_level_3_approved' => 0,
            'created_by' => $this->session->userdata('id'),
            'created_at' => date('Y-m-d H:i:s'),
        );

        $oos_id = $this->Oos_model->save_oos($master_data);
//        if ($this->session->userdata('id') == 1) {
            $testing_ref_no = explode(",", $output['testing_ref_no']);

            foreach ($testing_ref_no as $test) {
                if ($test != "") {
                    $this->db->select('id', FALSE);
                    $this->db->from('arc_inventories');
                    $this->db->where('arc_ref', "$test");
                    $query = $this->db->get();
                    if ($query->num_rows() > 0) {
                        $row = $query->row();
//                        echo "<pre>" . print_r($row, true) . "</pre>";
                        $this->db->select('*', FALSE);
                        $this->db->from('oos_testing_ref_no');
                        $this->db->where('arc_inventories_id', "$row->id");
                        $this->db->where('master_id', "$oos_id");
                        $query = $this->db->get();
                        if ($query->num_rows() > 0) {

                        } else {
                            $insertData = array(
                                'master_id' => $oos_id,
                                'arc_inventories_id' => $row->id,
                                'is_delete' => 0,
                            );
                            $this->db->insert('oos_testing_ref_no', $insertData);
                        }
                    }
                }
            }

            $maintainence_ref_no = explode(",", $output['maintainence_ref_no']);
            foreach ($maintainence_ref_no as $test) {
                if ($test != "") {
                    $this->db->select('id', FALSE);
                    $this->db->from('arc_maintenance');
                    $this->db->where('arc_ref', "$test");
                    $query = $this->db->get();
                    if ($query->num_rows() > 0) {
                        $row = $query->row();
//                        echo "<pre>" . print_r($row, true) . "</pre>";


                        $this->db->select('*', FALSE);
                        $this->db->from('oos_maintainence_ref_no');
                        $this->db->where('maintainence_id', "$row->id");
                        $this->db->where('master_id', "$oos_id");
                        $query = $this->db->get();
                        if ($query->num_rows() > 0) {

                        } else {
                            $insertData = array(
                                'master_id' => $oos_id,
                                'maintainence_id' => $row->id,
                                'is_delete' => 0,
                            );
                            $this->db->insert('oos_maintainence_ref_no', $insertData);
                        }
                    }
                }
            }
//        }

        $comment = array(
            'record_id' => $oos_id,
            'table_name' => "oos_master",
            'comment' => "",
            'user_id' => $this->session->userdata('id'),
            'activity' => $reference_no . " - created.",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);

        $this->db->where('material_type_id', 'OOS');
        $this->db->where('year', $year);
        $this->db->set('total_record', 'total_record+1', FALSE);
        $this->db->update('document_records');

        $transaction_data = array(
            'master_id' => $oos_id,
            'l1_calculation' => $output['l1_calculation'],
            'l1_power_fail' => $output['l1_power_fail'],
            'l1_instrument_fail' => $output['l1_instrument_fail'],
            'l1_incorrect_instrument' => $output['l1_incorrect_instrument'],
            'l1_testing_error' => $output['l1_testing_error'],
            'l1_other' => $output['l1_other'],
        );
        $this->Oos_model->save_oos_transaction($transaction_data);
        $return['oos_id'] = $oos_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Recored updated successfully.";
        $return['error'] = "";


        if (isset($_FILES['all_impact_files']) && !empty($_FILES['all_impact_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/impact_files/";
            $no_files = count($_FILES["all_impact_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_impact_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_impact_files"]['name'][$i]);

                if ($_FILES["all_impact_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

//                    echo $target_dir;
                    if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                    endif;
                    $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                    if (file_exists($target_path)) {
                        unlink($target_path);

                        $data_delete = array(
                            'is_delete' => 1,
                        );
                        $fields = array(
                            'name' => $file_nm,
                            'type' => 3,
                            'sub_type' => 'impact_files'
                        );
                        $this->Document_records_model->update_document($data_delete, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $oos_id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 3,
                            'sub_type' => 'impact_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_details_files']) && !empty($_FILES['all_details_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/details_files/";
            $no_files = count($_FILES["all_details_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_details_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_details_files"]['name'][$i]);

                if ($_FILES["all_details_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

//                    echo $target_dir;
                    if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                    endif;
                    $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                    if (file_exists($target_path)) {
                        unlink($target_path);

                        $data_delete = array(
                            'is_delete' => 1,
                        );
                        $fields = array(
                            'name' => $file_nm,
                            'type' => 3,
                            'sub_type' => 'details_files'
                        );
                        $this->Document_records_model->update_document($data_delete, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $oos_id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 3,
                            'sub_type' => 'details_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_client_files']) && !empty($_FILES['all_client_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/client_files/";
            $no_files = count($_FILES["all_client_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_client_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_client_files"]['name'][$i]);

                if ($_FILES["all_client_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

//                    echo $target_dir;
                    if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                    endif;
                    $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                    if (file_exists($target_path)) {
                        unlink($target_path);

                        $data_delete = array(
                            'is_delete' => 1,
                        );
                        $fields = array(
                            'name' => $file_nm,
                            'type' => 3,
                            'sub_type' => 'client_files'
                        );
                        $this->Document_records_model->update_document($data_delete, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $oos_id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 3,
                            'sub_type' => 'client_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_l1_calculation_files']) && !empty($_FILES['all_l1_calculation_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l1_calculation_files/";
            $no_files = count($_FILES["all_l1_calculation_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l1_calculation_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l1_calculation_files"]['name'][$i]);

                if ($_FILES["all_l1_calculation_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

//                    echo $target_dir;
                    if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                    endif;
                    $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                    if (file_exists($target_path)) {
                        unlink($target_path);

                        $data_delete = array(
                            'is_delete' => 1,
                        );
                        $fields = array(
                            'name' => $file_nm,
                            'type' => 3,
                            'sub_type' => 'l1_calculation_files'
                        );
                        $this->Document_records_model->update_document($data_delete, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $oos_id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 3,
                            'sub_type' => 'l1_calculation_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_l1_power_fail_files']) && !empty($_FILES['all_l1_power_fail_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l1_power_fail_files/";
            $no_files = count($_FILES["all_l1_power_fail_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l1_power_fail_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l1_power_fail_files"]['name'][$i]);

                if ($_FILES["all_l1_power_fail_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

//                    echo $target_dir;
                    if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                    endif;
                    $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                    if (file_exists($target_path)) {
                        unlink($target_path);

                        $data_delete = array(
                            'is_delete' => 1,
                        );
                        $fields = array(
                            'name' => $file_nm,
                            'type' => 3,
                            'sub_type' => 'l1_power_fail_files'
                        );
                        $this->Document_records_model->update_document($data_delete, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $oos_id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 3,
                            'sub_type' => 'l1_power_fail_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_l1_instrument_fail_files']) && !empty($_FILES['all_l1_instrument_fail_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l1_instrument_fail_files/";
            $no_files = count($_FILES["all_l1_instrument_fail_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l1_instrument_fail_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l1_instrument_fail_files"]['name'][$i]);

                if ($_FILES["all_l1_instrument_fail_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

//                    echo $target_dir;
                    if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                    endif;
                    $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                    if (file_exists($target_path)) {
                        unlink($target_path);

                        $data_delete = array(
                            'is_delete' => 1,
                        );
                        $fields = array(
                            'name' => $file_nm,
                            'type' => 3,
                            'sub_type' => 'l1_instrument_fail_files'
                        );
                        $this->Document_records_model->update_document($data_delete, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $oos_id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 3,
                            'sub_type' => 'l1_instrument_fail_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_l1_incorrect_instrument_files']) && !empty($_FILES['all_l1_incorrect_instrument_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l1_incorrect_instrument_files/";
            $no_files = count($_FILES["all_l1_incorrect_instrument_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l1_incorrect_instrument_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l1_incorrect_instrument_files"]['name'][$i]);

                if ($_FILES["all_l1_incorrect_instrument_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

//                    echo $target_dir;
                    if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                    endif;
                    $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                    if (file_exists($target_path)) {
                        unlink($target_path);

                        $data_delete = array(
                            'is_delete' => 1,
                        );
                        $fields = array(
                            'name' => $file_nm,
                            'type' => 3,
                            'sub_type' => 'l1_incorrect_instrument_files'
                        );
                        $this->Document_records_model->update_document($data_delete, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $oos_id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 3,
                            'sub_type' => 'l1_incorrect_instrument_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_l1_testing_error_files']) && !empty($_FILES['all_l1_testing_error_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l1_testing_error_files/";
            $no_files = count($_FILES["all_l1_testing_error_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l1_testing_error_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l1_testing_error_files"]['name'][$i]);

                if ($_FILES["all_l1_testing_error_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

//                    echo $target_dir;
                    if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                    endif;
                    $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                    if (file_exists($target_path)) {
                        unlink($target_path);

                        $data_delete = array(
                            'is_delete' => 1,
                        );
                        $fields = array(
                            'name' => $file_nm,
                            'type' => 3,
                            'sub_type' => 'l1_testing_error_files'
                        );
                        $this->Document_records_model->update_document($data_delete, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $oos_id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 3,
                            'sub_type' => 'l1_testing_error_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_l1_other_files']) && !empty($_FILES['all_l1_other_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l1_other_files/";
            $no_files = count($_FILES["all_l1_other_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l1_other_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l1_other_files"]['name'][$i]);

                if ($_FILES["all_l1_other_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

//                    echo $target_dir;
                    if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                    endif;
                    $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                    if (file_exists($target_path)) {
                        unlink($target_path);

                        $data_delete = array(
                            'is_delete' => 1,
                        );
                        $fields = array(
                            'name' => $file_nm,
                            'type' => 3,
                            'sub_type' => 'l1_other_files'
                        );
                        $this->Document_records_model->update_document($data_delete, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $oos_id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 3,
                            'sub_type' => 'l1_other_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_level_1_description_files']) && !empty($_FILES['all_level_1_description_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/level_1_description_files/";
            $no_files = count($_FILES["all_level_1_description_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_level_1_description_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_level_1_description_files"]['name'][$i]);

                if ($_FILES["all_level_1_description_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

//                    echo $target_dir;
                    if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                    endif;
                    $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                    if (file_exists($target_path)) {
                        unlink($target_path);

                        $data_delete = array(
                            'is_delete' => 1,
                        );
                        $fields = array(
                            'name' => $file_nm,
                            'type' => 3,
                            'sub_type' => 'level_1_description_files'
                        );
                        $this->Document_records_model->update_document($data_delete, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $oos_id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 3,
                            'sub_type' => 'level_1_description_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
//        echo print_r($return);
        echo json_encode($return);
    }

    public function update_oos()
    {
        $year = date("Y");
        $return = array();
        $output = $this->input->post();

//        echo "<pre>".print_r($output,true)."</pre>";
//        echo "<pre>".print_r($_FILES,true)."</pre>";
//        return;

        $discoverd_on = date('Y-m-d', strtotime($output['discoverd_on']));

        $occured_on = str_replace(' - ', ' ', $output['occured_on']);
        $occured_on = date('Y-m-d H:i:s', strtotime($occured_on));

        $client_notify_email_date = str_replace(' - ', ' ', $output['client_notify_email_date']);
        $client_notify_phone_date = str_replace(' - ', ' ', $output['client_notify_phone_date']);

        $client_notify_email_date = date('Y-m-d H:i:s', strtotime($client_notify_email_date));
        $client_notify_phone_date = date('Y-m-d H:i:s', strtotime($client_notify_phone_date));

        $client_notify_by_email = 0;
        if (isset($output['client_notify_by_email'])) {
            $client_notify_by_email = 1;
        }

        $client_notify_phone = 0;
        if (isset($output['client_notify_phone'])) {
            $client_notify_phone = 1;
        }
        $client_notify_written = 0;
        if (isset($output['client_notify_written'])) {
            $client_notify_written = 1;
        }
        $level_1_analyst = "";
        $level_2_analyst = "";
        $level_3_analyst = "";
        if ($output['level_1_analyst'] !== "") {
            $level_1_analyst = implode(",", $output['level_1_analyst']);
        }


//        echo "<pre>".print_r($output,true);
        if (isset($output['level_2_analyst']) && $output['level_2_analyst'] !== "") {
            $level_2_analyst = implode(",", $output['level_2_analyst']);
        }
        if (isset($output['level_3_analyst']) && $output['level_3_analyst'] !== "") {
            $level_3_analyst = implode(",", $output['level_3_analyst']);
        }

        if (!isset($output['level_2_required'])) {
            $output['level_2_required'] = 0;
        }
        if (!isset($output['level_3_required'])) {
            $output['level_3_required'] = 0;
        }
        if (!isset($output['is_capa_required'])) {
            $output['is_capa_required'] = 0;
        }
        $master_data = array(
            'reference_no' => $output['reference_no'],
            'status' => '1',
            'discoverd_on' => $discoverd_on,
            'occured_on' => $occured_on,
            'testing_ref_no' => $output['testing_ref_no'],
            'maintainence_ref_no' => $output['maintainence_ref_no'],
            'impact' => $output['impact'],
            'details' => $output['details'],
            'client_notify_by_email' => $client_notify_by_email,
            'client_notify_email_date' => $client_notify_email_date,
            'client_notify_phone' => $client_notify_phone,
            'client_notify_phone_date' => $client_notify_phone_date,
            'client_notify_written' => $client_notify_written,
            'approval_description' => $output['approval_description'],
            'approval_description_2' => $output['approval_description_2'],
            'approval_description_3' => $output['approval_description_3'],
            'level_1_analyst' => $level_1_analyst,
            'level_1_description' => $output['level_1_description'],
            'level_2_required' => $output['level_2_required'],
            'level_2_description' => $output['level_2_description'],
            'level_2_analyst' => $level_2_analyst,
            'level_3_required' => $output['level_3_required'],
            'level_3_description' => $output['level_3_description'],
            'level_3_analyst' => $level_3_analyst,
            'is_capa_required' => $output['is_capa_required'],
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
            'is_updated' => 1,
        );
//        echo "<pre>".print_r($master_data,true);
        $oos_id = $output['oos_id'];
        $this->Oos_model->update_oos($master_data, $oos_id);
//        if ($this->session->userdata('id') == 1) {

            $deleteData = array(
                'is_delete' => 1,
            );
            $this->db->where('master_id', $oos_id);
            $this->db->update('oos_testing_ref_no', $deleteData);

            $this->db->where('master_id', $oos_id);
            $this->db->update('oos_maintainence_ref_no', $deleteData);

            $testing_ref_no = explode(",", $output['testing_ref_no']);

            foreach ($testing_ref_no as $test) {
                if ($test != "") {
                    $this->db->select('id', FALSE);
                    $this->db->from('arc_inventories');
                    $this->db->where('arc_ref', "$test");
                    $query = $this->db->get();
                    if ($query->num_rows() > 0) {
                        $row = $query->row();
//                        echo "<pre>" . print_r($row, true) . "</pre>";
                        $this->db->select('*', FALSE);
                        $this->db->from('oos_testing_ref_no');
                        $this->db->where('arc_inventories_id', "$row->id");
                        $this->db->where('master_id', "$oos_id");
                        $query = $this->db->get();
                        if ($query->num_rows() > 0) {
                            $deleteData = array(
                                'is_delete' => 0,
                            );
                            $this->db->where('arc_inventories_id', $row->id);
                            $this->db->where('master_id', $oos_id);
                            $this->db->update('oos_testing_ref_no', $deleteData);
                        } else {
                            $insertData = array(
                                'master_id' => $oos_id,
                                'arc_inventories_id' => $row->id,
                                'is_delete' => 0,
                            );
                            $this->db->insert('oos_testing_ref_no', $insertData);
                        }
                    }
                }
            }

            $maintainence_ref_no = explode(",", $output['maintainence_ref_no']);
            foreach ($maintainence_ref_no as $test) {
                if ($test != "") {
                    $this->db->select('id', FALSE);
                    $this->db->from('arc_maintenance');
                    $this->db->where('arc_ref', "$test");
                    $query = $this->db->get();
                    if ($query->num_rows() > 0) {
                        $row = $query->row();
//                        echo "<pre>" . print_r($row, true) . "</pre>";


                        $this->db->select('*', FALSE);
                        $this->db->from('oos_maintainence_ref_no');
                        $this->db->where('maintainence_id', "$row->id");
                        $this->db->where('master_id', "$oos_id");
                        $query = $this->db->get();
                        if ($query->num_rows() > 0) {
                            $deleteData = array(
                                'is_delete' => 0,
                            );
                            $this->db->where('maintainence_id', $row->id);
                            $this->db->where('master_id', $oos_id);
                            $this->db->update('oos_maintainence_ref_no', $deleteData);
                        } else {
                            $insertData = array(
                                'master_id' => $oos_id,
                                'maintainence_id' => $row->id,
                                'is_delete' => 0,
                            );
                            $this->db->insert('oos_maintainence_ref_no', $insertData);
                        }
                    }
                }
            }
//        }

        $comment = array(
            'record_id' => $oos_id,
            'table_name' => "oos_master",
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => $output['reference_no'] . " - updated.",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);

        $transaction_id = $output['transaction_id'];
        $transaction_data = array(
            'master_id' => $oos_id,
            'l1_calculation' => $output['l1_calculation'],
            'l1_power_fail' => $output['l1_power_fail'],
            'l1_instrument_fail' => $output['l1_instrument_fail'],
            'l1_incorrect_instrument' => $output['l1_incorrect_instrument'],
            'l1_testing_error' => $output['l1_testing_error'],
            'l1_other' => $output['l1_other'],
            'l2_condition_sample' => $output['l2_condition_sample'],
            'l2_instrument_calibration' => $output['l2_instrument_calibration'],
            'l2_reagent_used' => $output['l2_reagent_used'],
            'l2_volume_solution' => $output['l2_volume_solution'],
            'l2_check_dilution' => $output['l2_check_dilution'],
            'l2_working_standard_check' => $output['l2_working_standard_check'],
            'l2_cst_plate_checked' => $output['l2_cst_plate_checked'],
            'l2_glassware_checked' => $output['l2_glassware_checked'],
            'l2_hplc_check' => $output['l2_hplc_check'],
            'l2_mothod_of_analysis' => $output['l2_mothod_of_analysis'],
            'l2_assay_failure' => $output['l2_assay_failure'],
            'l2_dissilution_failure' => $output['l2_dissilution_failure'],
            'l2_rs_impurity_failure' => $output['l2_rs_impurity_failure'],
            'l2_analyst_trained' => $output['l2_analyst_trained'],
            'l2_concern_conduct' => $output['l2_concern_conduct'],
            'l2_previous_issue' => $output['l2_previous_issue'],
            'l2_other_1' => $output['l2_other_1'],
        );
        $this->Oos_model->update_oos_transaction($transaction_data, $transaction_id);
        $return['oos_id'] = $oos_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Recored updated successfully.";
        $return['error'] = "";
        if (isset($output['capa_action']) && $output['is_capa_required'] == 1) {
//            echo "came here";
            $capa_id = "";
            if ($output['old_capa_ref_no'] == '0') {
                $capa_reference_no = $this->get_capa_ref_no(0);
                $capa_master = array(
                    'capa_reference_no' => $capa_reference_no,
                    'reference_id' => $oos_id,
                    'type' => 3,
                    'status' => 1,
                    'created_by' => $this->session->userdata('id'),
                    'created_date' => date('Y-m-d H:i:s'),
                    'updated_by' => $this->session->userdata('id'),
                    'updated_date' => date('Y-m-d H:i:s'),
                );
                $capa_id = $this->Document_records_model->save_capa_master($capa_master);
                $this->db->where('material_type_id', 'CAPA/OOS');
                $this->db->where('year', $year);
                $this->db->set('total_record', 'total_record+1', FALSE);
                $this->db->update('document_records');
            } else {
                $capa_id = $output['capa_id'];
            }


            foreach ($output['capa_action'] as $key => $capa_action) {

                if ($output['capa_trans_id'][$key] == "") {

                    $capa_child = array(
                        'capa_master_id' => $capa_id,
                        'capa_text' => $capa_action,
                        'capa_owner' => $output['capa_owner'][$key],
                        'target_date' => date('Y-m-d', strtotime($output['closure_date'][$key])),
                        'competion_date' => '0000-00-00',
                        'created_by' => $this->session->userdata('id'),
                        'created_date' => date('Y-m-d H:i:s'),
                    );
//                    print_r($capa_child);
                    $capa_trans_id = $this->Document_records_model->save_capa_transaction($capa_child);
                    if (isset($_FILES['capa_document']) && !empty($_FILES['capa_document'])) {
                        $target_dir = "uploads/OOS/" . $oos_id . "/capa_document/";
                        $no_files = count($_FILES["capa_document"]['name']);

                        $tmp_nm = $_FILES["capa_document"]["tmp_name"][$key];
                        $file_nm = basename($_FILES["capa_document"]['name'][$key]);

                        $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                        $ext = strtolower($ext);
                        $fname = str_replace("." . $ext, "", $file_nm);
                        $fname = $fname . "-" . time() . "." . $ext;
                        $file_nm_upload = $fname;

                        if ($_FILES["capa_document"]["error"][$key] > 0) {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! at capa document <br />";
                        } else {

//                    echo $target_dir;
                            if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                            endif;
                            $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                            if (file_exists($target_path)) {
                                unlink($target_path);

                                $data_delete = array(
                                    'is_delete' => 1,
                                );
                                $fields = array(
                                    'ref_id' => $capa_trans_id,
                                    'name' => $file_nm,
                                    'type' => 4,
                                    'sub_type' => 'capa_files'
                                );
                                $this->Document_records_model->update_document($data_delete, $fields);
                            }

                            if (move_uploaded_file($tmp_nm, $target_path)) {
                                $data_files = array(
                                    'ref_id' => $capa_trans_id,
                                    'name' => $file_nm,
                                    'date' => date('Y-m-d'),
                                    'type' => 4,
                                    'sub_type' => 'capa_files'
                                );
                                $this->Document_records_model->save_document($data_files);
                            } else {
                                $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! at capa document <br />";
                            }
                        }
                    }
                } else {
                    $capa_child = array(
                        'capa_master_id' => $capa_id,
                        'capa_text' => $capa_action,
                        'capa_owner' => $output['capa_owner'][$key],
                        'target_date' => date('Y-m-d', strtotime($output['closure_date'][$key])),
                        'competion_date' => '0000-00-00',
                        'created_by' => $this->session->userdata('id'),
                        'created_date' => date('Y-m-d H:i:s'),
                    );

                    $this->db->where('id', $output['capa_trans_id'][$key]);
                    $this->db->update('capa_transaction', $capa_child);
                    $capa_trans_id = $output['capa_trans_id'][$key];
//                    echo "<pre>" . print_r($_FILES['capa_document'], true) . "</pre>";
                    if (isset($_FILES['capa_document']) && !empty($_FILES['capa_document'])) {
                        $target_dir = "uploads/OOS/" . $oos_id . "/capa_document/";
                        $no_files = count($_FILES["capa_document"]['name']);

                        $tmp_nm = $_FILES["capa_document"]["tmp_name"][$key];
                        $file_nm = basename($_FILES["capa_document"]['name'][$key]);

                        $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                        $ext = strtolower($ext);
                        $fname = str_replace("." . $ext, "", $file_nm);
                        $fname = $fname . "-" . time() . "." . $ext;
                        $file_nm_upload = $fname;

                        if ($_FILES["capa_document"]["name"][$key] == "") {

                        } else {

                            if ($_FILES["capa_document"]["error"][$key] > 0) {
                                $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! at capa document <br />";
                            } else {

//                    echo $target_dir;
                                if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                                endif;
                                $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                                if (file_exists($target_path)) {
                                    unlink($target_path);

                                    $data_delete = array(
                                        'is_delete' => 1,
                                    );
                                    $fields = array(
                                        'ref_id' => $capa_trans_id,
                                        'name' => $file_nm,
                                        'type' => 4,
                                        'sub_type' => 'capa_files'
                                    );
                                    $this->Document_records_model->update_document($data_delete, $fields);
                                }

                                if (move_uploaded_file($tmp_nm, $target_path)) {
                                    $data_files = array(
                                        'ref_id' => $capa_trans_id,
                                        'name' => $file_nm,
                                        'date' => date('Y-m-d'),
                                        'type' => 4,
                                        'sub_type' => 'capa_files'
                                    );
                                    $this->Document_records_model->save_document($data_files);
                                } else {
                                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! at capa document <br />";
                                }
                            }
                        }
                    }
                }
            }
        }


        if (isset($_FILES['all_impact_files']) && !empty($_FILES['all_impact_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/impact_files/";
            $no_files = count($_FILES["all_impact_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_impact_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_impact_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_impact_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'impact_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'impact_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_details_files']) && !empty($_FILES['all_details_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/details_files/";
            $no_files = count($_FILES["all_details_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_details_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_details_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_details_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'details_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'details_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_client_files']) && !empty($_FILES['all_client_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/client_files/";
            $no_files = count($_FILES["all_client_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_client_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_client_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_client_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'client_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'client_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_client_files_2']) && !empty($_FILES['all_client_files_2'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/client_files_2/";
            $no_files = count($_FILES["all_client_files_2"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_client_files_2"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_client_files_2"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_client_files_2"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'client_files_2'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'client_files_2'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_client_files_3']) && !empty($_FILES['all_client_files_3'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/client_files_3/";
            $no_files = count($_FILES["all_client_files_3"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_client_files_3"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_client_files_3"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_client_files_3"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'client_files_3'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'client_files_3'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l1_calculation_files']) && !empty($_FILES['all_l1_calculation_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l1_calculation_files/";
            $no_files = count($_FILES["all_l1_calculation_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l1_calculation_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l1_calculation_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l1_calculation_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l1_calculation_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l1_calculation_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l1_power_fail_files']) && !empty($_FILES['all_l1_power_fail_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l1_power_fail_files/";
            $no_files = count($_FILES["all_l1_power_fail_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l1_power_fail_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l1_power_fail_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l1_power_fail_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l1_power_fail_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l1_power_fail_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l1_instrument_fail_files']) && !empty($_FILES['all_l1_instrument_fail_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l1_instrument_fail_files/";
            $no_files = count($_FILES["all_l1_instrument_fail_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l1_instrument_fail_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l1_instrument_fail_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l1_instrument_fail_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l1_instrument_fail_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l1_instrument_fail_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l1_incorrect_instrument_files']) && !empty($_FILES['all_l1_incorrect_instrument_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l1_incorrect_instrument_files/";
            $no_files = count($_FILES["all_l1_incorrect_instrument_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l1_incorrect_instrument_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l1_incorrect_instrument_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l1_incorrect_instrument_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l1_incorrect_instrument_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l1_incorrect_instrument_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l1_testing_error_files']) && !empty($_FILES['all_l1_testing_error_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l1_testing_error_files/";
            $no_files = count($_FILES["all_l1_testing_error_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l1_testing_error_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l1_testing_error_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l1_testing_error_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l1_testing_error_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l1_testing_error_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l1_other_files']) && !empty($_FILES['all_l1_other_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l1_other_files/";
            $no_files = count($_FILES["all_l1_other_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l1_other_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l1_other_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l1_other_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l1_other_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l1_other_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_level_1_description_files']) && !empty($_FILES['all_level_1_description_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/level_1_description_files/";
            $no_files = count($_FILES["all_level_1_description_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_level_1_description_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_level_1_description_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_level_1_description_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'level_1_description_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'level_1_description_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }


        if (isset($_FILES['all_l2_condition_sample_files']) && !empty($_FILES['all_l2_condition_sample_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_condition_sample_files/";
            $no_files = count($_FILES["all_l2_condition_sample_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_condition_sample_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_condition_sample_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_condition_sample_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_condition_sample_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_condition_sample_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }

        if (isset($_FILES['all_l2_instrument_calibration_files']) && !empty($_FILES['all_l2_instrument_calibration_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_instrument_calibration_files/";
            $no_files = count($_FILES["all_l2_instrument_calibration_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_instrument_calibration_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_instrument_calibration_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_instrument_calibration_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_instrument_calibration_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_instrument_calibration_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }

        if (isset($_FILES['all_l2_reagent_used_files']) && !empty($_FILES['all_l2_reagent_used_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_reagent_used_files/";
            $no_files = count($_FILES["all_l2_reagent_used_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_reagent_used_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_reagent_used_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_reagent_used_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_reagent_used_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_reagent_used_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l2_volume_solution_files']) && !empty($_FILES['all_l2_volume_solution_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_volume_solution_files/";
            $no_files = count($_FILES["all_l2_volume_solution_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_volume_solution_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_volume_solution_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_volume_solution_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_volume_solution_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_volume_solution_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l2_check_dilution_files']) && !empty($_FILES['all_l2_check_dilution_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_check_dilution_files/";
            $no_files = count($_FILES["all_l2_check_dilution_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_check_dilution_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_check_dilution_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_check_dilution_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_check_dilution_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_check_dilution_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l2_working_standard_check_files']) && !empty($_FILES['all_l2_working_standard_check_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_working_standard_check_files/";
            $no_files = count($_FILES["all_l2_working_standard_check_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_working_standard_check_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_working_standard_check_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_working_standard_check_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_working_standard_check_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_working_standard_check_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l2_cst_plate_checked_files']) && !empty($_FILES['all_l2_cst_plate_checked_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_cst_plate_checked_files/";
            $no_files = count($_FILES["all_l2_cst_plate_checked_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_cst_plate_checked_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_cst_plate_checked_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_cst_plate_checked_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_cst_plate_checked_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_cst_plate_checked_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l2_glassware_checked_files']) && !empty($_FILES['all_l2_glassware_checked_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_glassware_checked_files/";
            $no_files = count($_FILES["all_l2_glassware_checked_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_glassware_checked_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_glassware_checked_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_glassware_checked_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_glassware_checked_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_glassware_checked_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }

        if (isset($_FILES['all_l2_hplc_check_files']) && !empty($_FILES['all_l2_hplc_check_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_hplc_check_files/";
            $no_files = count($_FILES["all_l2_hplc_check_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_hplc_check_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_hplc_check_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_hplc_check_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_hplc_check_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_hplc_check_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }

        if (isset($_FILES['all_l2_mothod_of_analysis_files']) && !empty($_FILES['all_l2_mothod_of_analysis_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_mothod_of_analysis_files/";
            $no_files = count($_FILES["all_l2_mothod_of_analysis_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_mothod_of_analysis_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_mothod_of_analysis_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_mothod_of_analysis_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_mothod_of_analysis_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_mothod_of_analysis_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l2_assay_failure_files']) && !empty($_FILES['all_l2_assay_failure_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_assay_failure_files/";
            $no_files = count($_FILES["all_l2_assay_failure_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_assay_failure_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_assay_failure_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_assay_failure_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_assay_failure_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_assay_failure_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l2_dissilution_failure_files']) && !empty($_FILES['all_l2_dissilution_failure_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_dissilution_failure_files/";
            $no_files = count($_FILES["all_l2_dissilution_failure_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_dissilution_failure_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_dissilution_failure_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_dissilution_failure_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_dissilution_failure_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_dissilution_failure_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l2_rs_impurity_failure_files']) && !empty($_FILES['all_l2_rs_impurity_failure_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_rs_impurity_failure_files/";
            $no_files = count($_FILES["all_l2_rs_impurity_failure_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_rs_impurity_failure_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_rs_impurity_failure_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_rs_impurity_failure_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_rs_impurity_failure_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_rs_impurity_failure_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l2_analyst_trained_files']) && !empty($_FILES['all_l2_analyst_trained_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_analyst_trained_files/";
            $no_files = count($_FILES["all_l2_analyst_trained_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_analyst_trained_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_analyst_trained_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_analyst_trained_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_analyst_trained_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_analyst_trained_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l2_concern_conduct_files']) && !empty($_FILES['all_l2_concern_conduct_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_concern_conduct_files/";
            $no_files = count($_FILES["all_l2_concern_conduct_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_concern_conduct_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_concern_conduct_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_concern_conduct_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_concern_conduct_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_concern_conduct_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l2_previous_issue_files']) && !empty($_FILES['all_l2_previous_issue_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_previous_issue_files/";
            $no_files = count($_FILES["all_l2_previous_issue_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_previous_issue_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_previous_issue_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_previous_issue_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_previous_issue_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_previous_issue_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_l2_other_1_files']) && !empty($_FILES['all_l2_other_1_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/l2_other_1_files/";
            $no_files = count($_FILES["all_l2_other_1_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_l2_other_1_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_l2_other_1_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_l2_other_1_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'l2_other_1_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'l2_other_1_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_level_2_description_files']) && !empty($_FILES['all_level_2_description_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/level_2_description_files/";
            $no_files = count($_FILES["all_level_2_description_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_level_2_description_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_level_2_description_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_level_2_description_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'level_2_description_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'level_2_description_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
        if (isset($_FILES['all_level_3_description_files']) && !empty($_FILES['all_level_3_description_files'])) {
            $target_dir = "uploads/OOS/" . $oos_id . "/level_3_description_files/";
            $no_files = count($_FILES["all_level_3_description_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_level_3_description_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_level_3_description_files"]['name'][$i]);
                if ($file_nm == "") {

                } else {
                    if ($_FILES["all_level_3_description_files"]["error"][$i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

//                    echo $target_dir;
                        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                        endif;
                        $target_path = $target_dir . $file_nm;
//                    $file_size = $_FILES["insert_files"]["size"];
                        if (file_exists($target_path)) {
                            unlink($target_path);

                            $data_delete = array(
                                'is_delete' => 1,
                            );
                            $fields = array(
                                'name' => $file_nm,
                                'type' => 3,
                                'sub_type' => 'level_3_description_files'
                            );
                            $this->Document_records_model->update_document($data_delete, $fields);
                        }

                        if (move_uploaded_file($tmp_nm, $target_path)) {
                            $data_files = array(
                                'ref_id' => $oos_id,
                                'name' => $file_nm,
                                'date' => date('Y-m-d'),
                                'type' => 3,
                                'sub_type' => 'level_3_description_files'
                            );
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
        }
//        echo print_r($return);
        echo json_encode($return);
    }

    public function edit_oos($id)
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckeditor/config.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $data['users'] = $this->Oos_model->get_all_user();
        $data['oos_data'] = $this->Oos_model->get_specific_oos($id);
//        echo "<pre>".print_r($data['oos_data'],true)."</pre>";
        $oos_data = $data['oos_data'][0];
        $testing_ref = $oos_data->testing_ref_no;
        $test_references = $this->Oos_model->get_oos_tests($testing_ref);
//        echo "<pre>".print_r($test_references,true)."</pre>";
        $data['product_name'] = "";
        $data['expiry_date'] = "";
        $data['batch_no'] = "";
        foreach ($test_references as $ref) {
            $data['product_name'] .= $ref->product_name . ",";
            $data['expiry_date'] .= $ref->expiry_date . ",";
            $data['batch_no'] .= $ref->batch_no . ",";
        }
        $data['product_name'] = rtrim($data['product_name'], ',');
        $data['expiry_date'] = rtrim($data['expiry_date'], ',');
        $data['batch_no'] = rtrim($data['batch_no'], ',');

        $material_references = $this->Oos_model->get_material_tests($data['oos_data'][0]->maintainence_ref_no);
        $data['equipment_details'] = "";
        foreach ($material_references as $ref) {
            $data['equipment_details'] .= $ref->name . ",";
        }
        $data['equipment_details'] = rtrim($data['equipment_details'], ',');
        $documents = $this->Oos_model->get_oos_documents($id);
        $capa_details = $this->Oos_model->get_capa_reference($id);
        $capa_documents = "";
        if (!empty($capa_details)) {
            $capa_documents = $this->Oos_model->get_oos_capa_documents($capa_details[0]->master_id);
            $data['capa_ref_no'] = $capa_details[0]->capa_reference_no;
        } else {
            $data['capa_ref_no'] = "";
        }
        $data['capa_documents'] = $capa_documents;
        $data['documents'] = $documents;
        $data['capa_details'] = $capa_details;
        $data['permissions'] = $this->Oos_model->get_permissions($this->session->userdata('id'));
        $data['departments'] = $this->Oos_model->get_departments();
        $this->layouts->view("oos_edit", array(), $data, true);
    }

    public function send_for_review()
    {
        $id = $this->input->post('id');
        $level = $this->input->post('level');
        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $ref_no = $this->input->post('ref_no');
        $type = $this->input->post('type');


        $data = array(
            'is_in_review' => 1,
            'is_in_for_approvel' => 0,
            'is_approved' => 0,
            'status' => 1,
            'is_previous_approved' => $is_previous_confirm,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->Oos_model->send_for_review($data, $id, $type);


        $comment = array(
            'record_id' => $id,
            'table_name' => $type,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($ref_no) . ' - sent for review.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);


        $this->db->select('*');
        $this->db->from('capa_master');
        $this->db->where('reference_id', $id);
        $this->db->where('type', 3); /* oos */
        $this->db->where('is_delete', 0);
        $res = $this->db->get()->row();
        if (!empty($res)) {
            $capa_master = array(
                'is_in_review' => 1,
                'is_reviewed' => 0,
                'is_in_approve' => 0,
                'is_approved' => 0,
                'updated_by' => $this->session->userdata('id'),
                'updated_date' => date("Y-m-d H:i:s"),
            );
            $this->db->where('id', $res->id);
            $this->db->update('capa_master', $capa_master);

            $comment = array(
                'table_name' => 'capa_master',
                'record_id' => $res->id,
                'user_id' => $this->session->userdata('id'),
                'activity' => "$res->capa_reference_no - sent for review.",
                'comment' => "$res->capa_reference_no - sent for review.",
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Capa_model->enter_comment($comment);
        }
    }

    public function send_it_back()
    {
        $id = $this->input->post('id');
        $level = $this->input->post('level');
        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $type = $this->input->post('type');
        $ref_no = $this->input->post('ref_no');


        $data = array(
            'is_in_review' => '0',
            'is_in_for_approvel' => '0',
            'status' => 1,
            'is_approved' => '0',
            'is_previous_approved' => $is_previous_confirm,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->Oos_model->send_it_back($data, $id, $type);


        $comment = array(
            'record_id' => $id,
            'table_name' => $type,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($ref_no) . ' - sent back for changes.',
            'created' => date('Y-m-d H:i:s', time()),
        );
        $this->Document_records_model->enter_comment($comment);
    }

    public function send_for_approval()
    {
        $id = $this->input->post('id');
        $level = $this->input->post('level');
        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $type = $this->input->post('type');
        $ref_no = $this->input->post('ref_no');

        $level1 = 'level_' . $level . '_reviewed_by';
        $level_review_at = 'level_' . $level . '_reviewed_at';
        $data = array(
            'is_in_review' => 0,
            $level1 => $this->session->userdata('id'),
            $level_review_at => date('Y-m-d H:i:s'),
            'is_in_for_approvel' => 1,
            'status' => 1,
            'is_approved' => 0,
            'is_previous_approved' => $is_previous_confirm,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->Oos_model->send_for_approval($data, $id, $type);


        $comment = array(
            'record_id' => $id,
            'table_name' => $type,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($ref_no) . ' - sent for approval.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);

        $this->db->select('*');
        $this->db->from('capa_master');
        $this->db->where('reference_id', $id);
        $this->db->where('type', 3); /* oos */
        $this->db->where('is_delete', 0);
        $res = $this->db->get()->row();
        if (!empty($res)) {
            $capa_master = array(
                'is_in_review' => 0,
                'is_reviewed' => 1,
                'is_in_approve' => 1,
                'is_approved' => 0,
                'reviewed_by' => $this->session->userdata('id'),
                'reviewed_on' => date("Y-m-d H:i:s"),
                'updated_by' => $this->session->userdata('id'),
                'updated_date' => date("Y-m-d H:i:s"),
            );
            $this->db->where('id', $res->id);
            $this->db->update('capa_master', $capa_master);

            $comment = array(
                'table_name' => 'capa_master',
                'record_id' => $res->id,
                'user_id' => $this->session->userdata('id'),
                'activity' => "$res->capa_reference_no - sent for approval.",
                'comment' => "$res->capa_reference_no - sent for approval.",
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Capa_model->enter_comment($comment);
        }
    }

    public function approve_oos()
    {
        $id = $this->input->post('id');
        $level = $this->input->post('level');
        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $type = $this->input->post('type');
        $ref_no = $this->input->post('ref_no');

        $level1 = 'level_' . $level . '_approved_by';
        $is_level = 'is_level_' . $level . '_approved';
        $level_approved_at = 'level_' . $level . '_approved_at';
        $data = array(
            'is_in_review' => 0,
            $level1 => $this->session->userdata('id'),
            $level_approved_at => date('Y-m-d H:i:s'),
            $is_level => 1,
            'is_in_for_approvel' => 0,
            'status' => 2,
            'is_approved' => 1,
            'is_previous_approved' => 1,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->Oos_model->send_for_approval($data, $id, $type);


        $comment = array(
            'record_id' => $id,
            'table_name' => $type,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($ref_no) . ' - approved.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);


        $this->db->select('*');
        $this->db->from('capa_master');
        $this->db->where('reference_id', $id);
        $this->db->where('type', 3); /* oos */
        $this->db->where('is_delete', 0);
        $res = $this->db->get()->row();
        if (!empty($res)) {
            $capa_master = array(
                'is_in_review' => 0,
                'is_reviewed' => 0,
                'is_in_approve' => 0,
                'is_approved' => 1,
                'approved_by' => $this->session->userdata('id'),
                'approved_on' => date("Y-m-d H:i:s"),
                'updated_by' => $this->session->userdata('id'),
                'updated_date' => date("Y-m-d H:i:s"),
            );
            $this->db->where('id', $res->id);
            $this->db->update('capa_master', $capa_master);

            $comment = array(
                'table_name' => 'capa_master',
                'record_id' => $res->id,
                'user_id' => $this->session->userdata('id'),
                'activity' => "$res->capa_reference_no - approved.",
                'comment' => "$res->capa_reference_no - approved",
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Capa_model->enter_comment($comment);
        }
    }

    public function make_final_approval()
    {
        $id = $this->input->post('rec_id');
        $query = "update oos_master set is_final_set = 1 where id = " . $id;
        $this->db->query($query);
    }

    public function get_review()
    {
        $id = $this->input->post('id');
        $table = 'oos_master';
        $user_id = $this->input->post('user_id');
        $data = $this->Document_records_model->get_review($id, $table);
        echo json_encode($data);
    }

    public function view_oos($id)
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $data['users'] = $this->Oos_model->get_all_user();
        $data['oos_data'] = $this->Oos_model->get_specific_oos($id);
        $test_references = $this->Oos_model->get_oos_tests($data['oos_data'][0]->testing_ref_no);
        $data['product_name'] = "";
        $data['expiry_date'] = "";
        $data['batch_no'] = "";
        foreach ($test_references as $ref) {
            $data['product_name'] .= $ref->product_name . ",";
            $data['expiry_date'] .= $ref->expiry_date . ",";
            $data['batch_no'] .= $ref->batch_no . ",";
        }
        $data['product_name'] = rtrim($data['product_name'], ',');
        $data['expiry_date'] = rtrim($data['expiry_date'], ',');
        $data['batch_no'] = rtrim($data['batch_no'], ',');

        $material_references = $this->Oos_model->get_material_tests($data['oos_data'][0]->maintainence_ref_no);
        $data['equipment_details'] = "";
        foreach ($material_references as $ref) {
            $data['equipment_details'] .= $ref->name . ",";
        }
        $data['equipment_details'] = rtrim($data['equipment_details'], ',');
        $capa_documents = $this->Oos_model->get_oos_capa_documents($id);
        $documents = $this->Oos_model->get_oos_documents($id);
        $capa_details = $this->Oos_model->get_capa_reference($id);
        if (!empty($capa_details)) {
            $data['capa_ref_no'] = $capa_details[0]->capa_reference_no;
        } else {
            $data['capa_ref_no'] = "";
        }
        $data['capa_documents'] = $capa_documents;
        $data['documents'] = $documents;
        $data['capa_details'] = $capa_details;
        $data['permissions'] = $this->Oos_model->get_permissions($this->session->userdata('id'));
        $data['departments'] = $this->Oos_model->get_departments();
        $this->layouts->view("oos_information", array(), $data, true);
    }

    public function print_oos($id)
    {

        $data['users'] = $this->Oos_model->get_print_users();
        $data['oos_data'] = $this->Oos_model->get_specific_oos($id);
        $test_references = $this->Oos_model->get_oos_tests($data['oos_data'][0]->testing_ref_no);
        $data['product_name'] = "";
        $data['expiry_date'] = "";
        $data['batch_no'] = "";
        foreach ($test_references as $ref) {
            $data['product_name'] .= $ref->product_name . ",";
            $data['expiry_date'] .= $ref->expiry_date . ",";
            $data['batch_no'] .= $ref->batch_no . ",";
        }
        $data['product_name'] = rtrim($data['product_name'], ',');
        $data['expiry_date'] = rtrim($data['expiry_date'], ',');
        $data['batch_no'] = rtrim($data['batch_no'], ',');

        $material_references = $this->Oos_model->get_material_tests($data['oos_data'][0]->maintainence_ref_no);
        $data['equipment_details'] = "";
        foreach ($material_references as $ref) {
            $data['equipment_details'] .= $ref->name . ",";
        }
        $data['equipment_details'] = rtrim($data['equipment_details'], ',');
        $capa_documents = "";
        $documents = $this->Oos_model->get_oos_documents($id);
        $capa_details = $this->Oos_model->get_capa_reference($id);
//        print_r($capa_details);
//        return;
        if (!empty($capa_details)) {
            $data['capa_ref_no'] = $capa_details[0]->capa_reference_no;
            $capa_documents = $this->Oos_model->get_oos_capa_documents($capa_details[0]->master_id);
        } else {
            $data['capa_ref_no'] = "";
        }
        $data['capa_documents'] = $capa_documents;
        $data['documents'] = $documents;

        $data['capa_details'] = $capa_details;
        $data['permissions'] = $this->Oos_model->get_permissions($this->session->userdata('id'));
        $data['departments'] = $this->Oos_model->get_departments();
        $html = $this->load->view('oos_info', $data, true);

        $target_dir = "uploads/OOS/" . $id;
        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;
        $ref_no = $data['oos_data'][0]->reference_no;
        $ref_no = str_replace("/", "_", $ref_no);
        $file_name = $ref_no . ".pdf";
        $file_name = str_replace(array(" ", "\n", "\t", "\r"), '_', $file_name);

        $file_name = str_replace("_.", ".", $file_name);
        $file_name = str_replace("-", "_", $file_name);

        $target_dir = "/uploads/OOS/" . $id . "/" . $file_name;

        $whitelist = array(
            '127.0.0.1',
            '::1'
        );
//        echo $target_dir;
        if (in_array($_SERVER['REMOTE_ADDR'], $whitelist)) {
//            echo "Local host";
            echo $delete_url = $_SERVER['DOCUMENT_ROOT'] . "arclims" . $target_dir;
            if (unlink($delete_url)) {
//                echo "<br /> Deleted <br />";
            } else {
//                echo "<br /> Not  Deleted <br />";
            }
        } else {
//            echo "Server ";
            if (exec("rm -rf '" . $target_dir . "'")) {
//                echo "deleted";
            } else {
//                echo "not deleted";
            }
        }


        $target_dir = "." . $target_dir;
        $options = new Options();
        $options->setIsRemoteEnabled(true);

        $dompdf = new DOMPDF($options);
        $dompdf->loadHtml($html);

        /*$dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $canvas = $dompdf->get_canvas();
        $dompdf->get_canvas()->page_text(265, 805, "Page: {PAGE_NUM} of {PAGE_COUNT}", '', 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(150, 815, "This document has been created, reviewed and approved electronically.", '', 10, array(0, 0, 0));
        $res = file_put_contents($target_dir, $dompdf->output());*/

        $dompdf->setPaper('A3', 'portrait');
        $dompdf->render();
//        $font = Font_Metrics::get_font("helvetica", "bold");
        $canvas = $dompdf->get_canvas();
        $dompdf->get_canvas()->page_text(405, 1145, "Page: {PAGE_NUM} of {PAGE_COUNT}", '', 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(310, 1160, "This document has been created, reviewed and approved electronically.", '', 10, array(0, 0, 0));
        $res = file_put_contents($target_dir, $dompdf->output());


        if ($res) {
//        $this->layouts->view("oos_info", array(), $data, true);
//        echo "<script type='text/javascript' language='Javascript'>window.open('" . base_url($target_dir) . "');</script>";
            header("Location: " . base_url($target_dir));
            exit();
        } else {
            echo $res;
        }
    }

    public function print_preview_oos($id)
    {

        $data['users'] = $this->Oos_model->get_print_users();
        $data['oos_data'] = $this->Oos_model->get_specific_oos($id);
        $test_references = $this->Oos_model->get_oos_tests($data['oos_data'][0]->testing_ref_no);
        $data['product_name'] = "";
        $data['expiry_date'] = "";
        $data['batch_no'] = "";
        foreach ($test_references as $ref) {
            $data['product_name'] .= $ref->product_name . ",";
            $data['expiry_date'] .= $ref->expiry_date . ",";
            $data['batch_no'] .= $ref->batch_no . ",";
        }
        $data['product_name'] = rtrim($data['product_name'], ',');
        $data['expiry_date'] = rtrim($data['expiry_date'], ',');
        $data['batch_no'] = rtrim($data['batch_no'], ',');

        $material_references = $this->Oos_model->get_material_tests($data['oos_data'][0]->maintainence_ref_no);
        $data['equipment_details'] = "";
        foreach ($material_references as $ref) {
            $data['equipment_details'] .= $ref->name . ",";
        }
        $data['equipment_details'] = rtrim($data['equipment_details'], ',');
        $capa_documents = "";
        $documents = $this->Oos_model->get_oos_documents($id);
        $capa_details = $this->Oos_model->get_capa_reference($id);
//        print_r($capa_details);
//        return;
        if (!empty($capa_details)) {
            $data['capa_ref_no'] = $capa_details[0]->capa_reference_no;
            $capa_documents = $this->Oos_model->get_oos_capa_documents($capa_details[0]->master_id);
        } else {
            $data['capa_ref_no'] = "";
        }
        $data['capa_documents'] = $capa_documents;
        $data['documents'] = $documents;

        $data['capa_details'] = $capa_details;
        $data['permissions'] = $this->Oos_model->get_permissions($this->session->userdata('id'));
        $data['departments'] = $this->Oos_model->get_departments();
        $html = $this->load->view('oos_info', $data, true);

//        $this->layouts->view("oos_info_new", array(), $data, false);
//        return;
        $target_dir = "uploads/OOS/" . $id;
        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;
        $ref_no = $data['oos_data'][0]->reference_no;
        $ref_no = str_replace("/", "_", $ref_no);
        $file_name = $ref_no . ".pdf";
        $file_name = str_replace(array(" ", "\n", "\t", "\r"), '_', $file_name);

        $file_name = str_replace("_.", ".", $file_name);
        $file_name = str_replace("-", "_", $file_name);

        $target_dir = "/uploads/OOS/" . $id . "/" . $file_name;

        $whitelist = array(
            '127.0.0.1',
            '::1'
        );
//        echo $target_dir;
        if (in_array($_SERVER['REMOTE_ADDR'], $whitelist)) {
//            echo "Local host";
            echo $delete_url = $_SERVER['DOCUMENT_ROOT'] . "arclims" . $target_dir;
            if (unlink($delete_url)) {
//                echo "<br /> Deleted <br />";
            } else {
//                echo "<br /> Not  Deleted <br />";
            }
        } else {
//            echo "Server ";
            if (exec("rm -rf '" . $target_dir . "'")) {
//                echo "deleted";
            } else {
//                echo "not deleted";
            }
        }


        $target_dir = "." . $target_dir;
        $options = new Options();
        $options->setIsRemoteEnabled(true);

        $dompdf = new DOMPDF($options);
        $dompdf->loadHtml($html);

        $dompdf->setPaper('A3', 'portrait');
        $dompdf->render();
//        $font = Font_Metrics::get_font("helvetica", "bold");
        $canvas = $dompdf->get_canvas();
        $dompdf->get_canvas()->page_text(405, 1145, "Page: {PAGE_NUM} of {PAGE_COUNT}", '', 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(310, 1160, "This document has been created, reviewed and approved electronically.", '', 10, array(0, 0, 0));
        $res = file_put_contents($target_dir, $dompdf->output());

        if ($res) {
//        $this->layouts->view("oos_info", array(), $data, true);
//        echo "<script type='text/javascript' language='Javascript'>window.open('" . base_url($target_dir) . "');</script>";
            header("Location: " . base_url($target_dir));
            exit();
        } else {
            echo $res;
        }
    }

    function update_capa()
    {
        $id = $this->input->post('rec_id');
        $capa_id = $this->input->post('capa_id');
        $oos_id = $this->input->post('oos_id');
        $data = array(
            'is_delete' => 1,
        );
        $table = "capa_transaction";
        $this->Oos_model->update_capa($data, $id, $table);
        $all_capa = $this->Oos_model->get_all_capa($id);


        $data = array(
            'capa_reviewed_by' => 0,
            'capa_reviewed_at' => '0000-00-00 00:00:00',
            'capa_approved_by' => 0,
            'capa_approved_at' => '0000-00-00 00:00:00',
            'is_capa_approved' => 0,
        );
        $this->Oos_model->update_oos($data, $oos_id);

        if (empty($all_capa)) {
//            $data = array(
//                'is_delete' => 1,
//            );
//            $table = "capa_master";
//            $this->Oos_model->update_capa($data, $id, $table);
        }
    }

    public function send_for_review_capa()
    {
        $id = $this->input->post('id');

        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $ref_no = $this->input->post('ref_no');
        $type = $this->input->post('type');


        $data = array(
            'is_in_review' => 1,
            'is_in_for_approvel' => 0,
            'is_approved' => 0,
            'status' => 1,
            'is_previous_approved' => $is_previous_confirm,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->Oos_model->send_for_review($data, $id, $type);


        $comment = array(
            'record_id' => $id,
            'table_name' => $type,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($ref_no) . ' - sent for review.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);

        $this->db->select('*');
        $this->db->from('capa_master');
        $this->db->where('reference_id', $id);
        $this->db->where('type', 3); /* oos */
        $this->db->where('is_delete', 0);
        $res = $this->db->get()->row();
        if (!empty($res)) {
            $capa_master = array(
                'is_in_review' => 1,
                'is_reviewed' => 0,
                'is_in_approve' => 0,
                'is_approved' => 0,
                'updated_by' => $this->session->userdata('id'),
                'updated_date' => date("Y-m-d H:i:s"),
            );
            $this->db->where('id', $res->id);
            $this->db->update('capa_master', $capa_master);

            $comment = array(
                'table_name' => 'capa_master',
                'record_id' => $res->id,
                'user_id' => $this->session->userdata('id'),
                'activity' => "$res->capa_reference_no - sent for review.",
                'comment' => "$res->capa_reference_no - sent for review.",
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Capa_model->enter_comment($comment);
        }
    }

    public function send_it_back_capa()
    {
        $id = $this->input->post('id');

        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $type = $this->input->post('type');
        $ref_no = $this->input->post('ref_no');


        $data = array(
            'is_in_review' => '0',
            'is_in_for_approvel' => '0',
            'status' => 1,
            'is_approved' => '0',
            'is_previous_approved' => $is_previous_confirm,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->Oos_model->send_it_back($data, $id, $type);


        $comment = array(
            'record_id' => $id,
            'table_name' => $type,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($ref_no) . ' - sent back for changes.',
            'created' => date('Y-m-d H:i:s', time()),
        );
        $this->Document_records_model->enter_comment($comment);
    }

    public function send_for_approval_capa()
    {
        $id = $this->input->post('id');

        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $type = $this->input->post('type');
        $ref_no = $this->input->post('ref_no');


        $data = array(
            'capa_reviewed_by' => $this->session->userdata('id'),
            'capa_reviewed_at' => date('Y-m-d H:i:s'),
            'is_in_review' => 0,
            'is_in_for_approvel' => 1,
            'status' => 1,
            'is_approved' => 0,
            'is_previous_approved' => $is_previous_confirm,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->Oos_model->send_for_approval($data, $id, $type);


        $comment = array(
            'record_id' => $id,
            'table_name' => $type,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($ref_no) . ' - sent for approval.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);

        $this->db->select('*');
        $this->db->from('capa_master');
        $this->db->where('reference_id', $id);
        $this->db->where('type', 3); /* oos */
        $this->db->where('is_delete', 0);
        $res = $this->db->get()->row();
        if (!empty($res)) {
            $capa_master = array(
                'is_in_review' => 0,
                'is_reviewed' => 1,
                'is_in_approve' => 1,
                'is_approved' => 0,
                'reviewed_by' => $this->session->userdata('id'),
                'reviewed_on' => date("Y-m-d H:i:s"),
                'updated_by' => $this->session->userdata('id'),
                'updated_date' => date("Y-m-d H:i:s"),
            );
            $this->db->where('id', $res->id);
            $this->db->update('capa_master', $capa_master);

            $comment = array(
                'table_name' => 'capa_master',
                'record_id' => $res->id,
                'user_id' => $this->session->userdata('id'),
                'activity' => "$res->capa_reference_no - sent for approval.",
                'comment' => "$res->capa_reference_no - sent for approval.",
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Capa_model->enter_comment($comment);
        }
    }

    public function approve_oos_capa()
    {
        $id = $this->input->post('id');

        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $type = $this->input->post('type');
        $ref_no = $this->input->post('ref_no');


        $data = array(
            'capa_approved_by' => $this->session->userdata('id'),
            'capa_approved_at' => date('Y-m-d H:i:s'),
            'is_capa_approved' => 1,
            'is_in_review' => 0,
            'is_in_for_approvel' => 0,
            'status' => 2,
            'is_approved' => 1,
            'is_previous_approved' => 1,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->Oos_model->send_for_approval($data, $id, $type);


        $comment = array(
            'record_id' => $id,
            'table_name' => $type,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($ref_no) . ' - approved.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);

        $this->db->select('*');
        $this->db->from('capa_master');
        $this->db->where('reference_id', $id);
        $this->db->where('type', 3); /* oos */
        $this->db->where('is_delete', 0);
        $res = $this->db->get()->row();
        if (!empty($res)) {
            $capa_master = array(
                'is_in_review' => 0,
                'is_reviewed' => 1,
                'is_in_approve' => 0,
                'is_approved' => 1,
                'reviewed_by' => $this->session->userdata('id'),
                'reviewed_on' => date("Y-m-d H:i:s"),
                'updated_by' => $this->session->userdata('id'),
                'updated_date' => date("Y-m-d H:i:s"),
            );
            $this->db->where('id', $res->id);
            $this->db->update('capa_master', $capa_master);

            $comment = array(
                'table_name' => 'capa_master',
                'record_id' => $res->id,
                'user_id' => $this->session->userdata('id'),
                'activity' => "$res->capa_reference_no - approved.",
                'comment' => "$res->capa_reference_no - approved.",
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Capa_model->enter_comment($comment);
        }
    }

}
