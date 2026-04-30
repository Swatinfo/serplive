<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';
//require_once("./vendor/dompdf/dompdf/autoload.inc.php");
require_once("./vendor/autoload.php");

use Dompdf\Dompdf;
use Dompdf\Options;

class Incident extends Secure_area
{
    function __construct()
    {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }
        $this->output->nocache();
        $this->layouts->set_title(PRODUCT_NAME ." Management:Incident");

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
        $this->layouts
            //                ->add_include_css("css/datatable/jquery.dataTables.css")
            ->add_include_css("css/datatable/dataTables.bootstrap.min.css")
            ->add_include_css("css/datatable/buttons.bootstrap.min.css")
            ->add_include_css("css/datepicker/bootstrap-datepicker3.css");

        $this->layouts
            //                ->add_include_js("js/datatable/jquery-1.12.4.js")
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

        $data['permissions'] = $this->Product_model->get_permissions($this->session->userdata('id'));
        $data['product'] = $this->Product_model->get_all_products();
        $this->layouts->view("incident_list", array(), $data, true);
    }

    public function add()
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js");
        //                ->add_include_js("assets/ckeditor/ckeditor.js")
        //                ->add_include_js("assets/ckfinder/ckfinder.js");

        $year = date("Y");
        $ref_no = $this->Document_records_model->get_ref_num("INS", $is_year = 1);
        $ref_no = $ref_no[0]->total_record + 1;
        $ref_no = sprintf('%04d', $ref_no);

        $data['ref_no'] = "INS/" . $year . "/" . $ref_no;
        $data['users'] = $this->Incident_model->get_all_user();
        $data['permissions'] = $this->Product_model->get_permissions($this->session->userdata('id'));
        $data['indidents'] = $this->layouts->view("incident_add", array(), $data, true);
    }

    public function edit_incident($id)
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");


        $data['users'] = $this->Incident_model->get_all_user();
        $data['incidents_data'] = $this->Incident_model->get_specific_incident($id);

        $test_references = $this->Incident_model->get_incident_tests($data['incidents_data'][0]->testing_ref_no);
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

        $material_references = $this->Incident_model->get_material_tests($data['incidents_data'][0]->maintainence_ref_no);
        $data['equipment_details'] = "";
        foreach ($material_references as $ref) {
            $data['equipment_details'] .= $ref->name . ",";
        }
        $data['equipment_details'] = rtrim($data['equipment_details'], ',');
        $capa_documents = "";
        $documents = $this->Incident_model->get_incident_documents($id);
        $capa_details = $this->Incident_model->get_capa_reference($id);
        if (!empty($capa_details)) {
            $capa_documents = $this->Incident_model->get_incident_capa_documents($capa_details[0]->master_id);
            $data['capa_ref_no'] = $capa_details[0]->capa_reference_no;
        } else {
            $data['capa_ref_no'] = "";
        }
        $data['capa_documents'] = $capa_documents;
        $data['documents'] = $documents;
        $data['capa_details'] = $capa_details;

        $data['permissions'] = $this->Incident_model->get_permissions($this->session->userdata('id'));
        $data['indidents'] = $this->layouts->view("incident_edit", array(), $data, true);
    }

    public function view_incident($id)
    {
        $this->layouts->add_include_css("css/datepicker/datepicker.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");


        $data['users'] = $this->Incident_model->get_all_user();
        $data['incidents_data'] = $this->Incident_model->get_specific_incident($id);

        $test_references = $this->Incident_model->get_incident_tests($data['incidents_data'][0]->testing_ref_no);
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

        $material_references = $this->Incident_model->get_material_tests($data['incidents_data'][0]->maintainence_ref_no);
        $data['equipment_details'] = "";
        foreach ($material_references as $ref) {
            $data['equipment_details'] .= $ref->name . ",";
        }
        $data['equipment_details'] = rtrim($data['equipment_details'], ',');
        $capa_documents = "";
        $documents = $this->Incident_model->get_incident_documents($id);
        $capa_details = $this->Incident_model->get_capa_reference($id);
        if (!empty($capa_details)) {
            $capa_documents = $this->Incident_model->get_incident_capa_documents($capa_details[0]->master_id);
            $data['capa_ref_no'] = $capa_details[0]->capa_reference_no;
        } else {
            $data['capa_ref_no'] = "";
        }
        $data['capa_documents'] = $capa_documents;
        $data['documents'] = $documents;
        $data['capa_details'] = $capa_details;

        $data['permissions'] = $this->Product_model->get_permissions($this->session->userdata('id'));
        $data['indidents'] = $this->layouts->view("incident_info", array(), $data, true);
    }

    function get_capa_ref_no($print = "1")
    {
        $year = date("Y");
        $ref_no = $this->Document_records_model->get_ref_num("CAPA/INS", $is_year = 1);
        $ref_no = $ref_no[0]->total_record + 1;
        $ref_no = sprintf('%04d', $ref_no);
        $ref_no = "CAPA/INS/" . $year . "/" . $ref_no;
        if ($print == "1") {
            echo $ref_no;
        } else {
            return $ref_no;
        }
    }

    function get_incident_ref_no($print = "1")
    {
        $year = date("Y");
        $ref_no = $this->Document_records_model->get_ref_num("INS", $is_year = 1);

        $ref_no = $ref_no[0]->total_record + 1;
        $ref_no = sprintf('%04d', $ref_no);
        $ref_no = "INS/" . $year . "/" . $ref_no;

        if ($print == "1") {
            echo $ref_no;
        } else {
            return $ref_no;
        }
    }

    public function save_incident()
    {
        $year = date("Y");
        $return = array();
        $output = $this->input->post();

        //        print_r($output);
        //        print_r($_FILES);
        $reference_no = $this->get_incident_ref_no(0);
        $output['incident_date'] = str_replace(" - ", " ", $output['incident_date']);
        $level_1_analyst = implode(",", $output['level_1_analyst']);
        $data = array(
            'reference_no' => $reference_no,
            'i_type' => $output['i_type'],
            'incident_date' => date('Y-m-d H:i:s', strtotime($output['incident_date'])),
            'incident_init_date' => date('Y-m-d', strtotime($output['incident_init_date'])),
            'testing_ref_no' => $output['testing_ref_no'],
            'maintainence_ref_no' => $output['maintainence_ref_no'],
            'details' => $output['details'],
            'impact' => $output['impact'],
            'has_history' => $output['has_history'],
            'investigation' => $output['investigation'],
            'level_1_analyst' => $level_1_analyst,
            'secondary_investigation' => $output['secondary_investigation'],
            'corrective_action' => $output['corrective_action'],
            'category' => $output['category'],
            'is_capa_required' => $output['is_capa_required'],
            'prepared_by' => $this->session->userdata('id'),
            'is_in_review' => 0,
            'is_in_for_approvel' => 0,
            'is_approved' => 0,
            'is_previous_approved' => 0,
            'is_delete' => 0,
            'created_date' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('id'),
            'updated_by' => 0,
            'updated_date' => '0000-00-00 00:00:00',
        );
        //        print_r($data);
        $id = $this->Incident_model->save_incident($data);

        $comment = array(
            'record_id' => $id,
            'table_name' => "incident_master",
            'comment' => "",
            'user_id' => $this->session->userdata('id'),
            'activity' => $reference_no . " - created.",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);

        $this->db->where('material_type_id', 'INS');
        $this->db->where('year', $year);
        $this->db->set('total_record', 'total_record+1', FALSE);
        $this->db->update('document_records');

        $return['incident_id'] = $id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Recored updated successfully.";
        $return['error'] = "";

        if (isset($_FILES['all_impact_files']) && !empty($_FILES['all_impact_files'])) {
            $target_dir = "uploads/Incident/" . $id . "/impact_files/";
            $no_files = count($_FILES["all_impact_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_impact_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_impact_files"]['name'][$i]);

                if ($_FILES["all_impact_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

                    //                    echo $target_dir;
                    if (!is_dir($target_dir)) : mkdir($target_dir, 0777, true);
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
                            'type' => 6,
                            'sub_type' => 'incident_impact_files'
                        );
                        $this->Document_records_model->update_document($data, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 6,
                            'sub_type' => 'incident_impact_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_details_files']) && !empty($_FILES['all_details_files'])) {
            $target_dir = "uploads/Incident/" . $id . "/details_files/";
            $no_files = count($_FILES["all_details_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_details_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_details_files"]['name'][$i]);

                if ($_FILES["all_details_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

                    //                    echo $target_dir;
                    if (!is_dir($target_dir)) : mkdir($target_dir, 0777, true);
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
                            'type' => 6,
                            'sub_type' => 'incident_details_files'
                        );
                        $this->Document_records_model->update_document($data, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 6,
                            'sub_type' => 'incident_details_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_investigation_files']) && !empty($_FILES['all_investigation_files'])) {
            $target_dir = "uploads/Incident/" . $id . "/investingation_files/";
            $no_files = count($_FILES["all_investigation_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_investigation_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_investigation_files"]['name'][$i]);

                if ($_FILES["all_investigation_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

                    //                    echo $target_dir;
                    if (!is_dir($target_dir)) : mkdir($target_dir, 0777, true);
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
                            'type' => 6,
                            'sub_type' => 'incident_investigation_files'
                        );
                        $this->Document_records_model->update_document($data, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 6,
                            'sub_type' => 'incident_investigation_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_corrective_action_files']) && !empty($_FILES['all_corrective_action_files'])) {
            $target_dir = "uploads/Incident/" . $id . "/corrective_files/";
            $no_files = count($_FILES["all_corrective_action_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_corrective_action_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_corrective_action_files"]['name'][$i]);

                if ($_FILES["all_corrective_action_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

                    //                    echo $target_dir;
                    if (!is_dir($target_dir)) : mkdir($target_dir, 0777, true);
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
                            'type' => 6,
                            'sub_type' => 'incident_corrective_action_files'
                        );
                        $this->Document_records_model->update_document($data, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 6,
                            'sub_type' => 'incident_corrective_action_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        echo json_encode($return);
    }

    public function update_incident()
    {
        $year = date("Y");
        $return = array();
        $output = $this->input->post();

        //        print_r($output);
        //        print_r($_FILES);
        $id = $output['incident_id'];

        $reference_no = $output['reference_no'];
        $output['incident_date'] = str_replace(" - ", " ", $output['incident_date']);
        $level_1_analyst = implode(",", $output['level_1_analyst']);
        $data = array(
            'reference_no' => $reference_no,
            'i_type' => $output['i_type'],
            'incident_date' => date('Y-m-d H:i:s', strtotime($output['incident_date'])),
            'incident_init_date' => date('Y-m-d', strtotime($output['incident_init_date'])),
            'testing_ref_no' => $output['testing_ref_no'],
            'maintainence_ref_no' => $output['maintainence_ref_no'],
            'level_1_analyst' => $level_1_analyst,
            'details' => $output['details'],
            'impact' => $output['impact'],
            'has_history' => $output['has_history'],
            'investigation' => $output['investigation'],
            'secondary_investigation' => $output['secondary_investigation'],
            'corrective_action' => $output['corrective_action'],
            'category' => $output['category'],
            'is_capa_required' => $output['is_capa_required'],
            'level_2_required' => $output['level_2_required'],
            'is_in_review' => 0,
            'is_in_for_approvel' => 0,
            'is_approved' => 0,
            'is_delete' => 0,
            'status' => 1,
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date('Y-m-d H:i:s')
        );
        //        print_r($data);
        $this->Incident_model->update_incident($data, $id);

        $comment = array(
            'record_id' => $id,
            'table_name' => "incident_master",
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => $reference_no . " - updated.",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);

        $return['incident_id'] = $id;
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
                    'reference_id' => $id,
                    'type' => 5,
                    'status' => 1,
                    'created_by' => $this->session->userdata('id'),
                    'created_date' => date('Y-m-d H:i:s'),
                    'updated_by' => $this->session->userdata('id'),
                    'updated_date' => date('Y-m-d H:i:s'),
                );
                $capa_id = $this->Document_records_model->save_capa_master($capa_master);
                $this->db->where('material_type_id', 'CAPA/INS');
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
                        $target_dir = "uploads/Incident/" . $id . "/capa_document/";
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
                            if (!is_dir($target_dir)) : mkdir($target_dir, 0777, true);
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
                        $target_dir = "uploads/Incident/" . $id . "/capa_document/";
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
                                if (!is_dir($target_dir)) : mkdir($target_dir, 0777, true);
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
            $target_dir = "uploads/Incident/" . $id . "/impact_files/";
            $no_files = count($_FILES["all_impact_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_impact_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_impact_files"]['name'][$i]);

                if ($_FILES["all_impact_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

                    //                    echo $target_dir;
                    if (!is_dir($target_dir)) : mkdir($target_dir, 0777, true);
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
                            'type' => 6,
                            'sub_type' => 'incident_impact_files'
                        );
                        $this->Document_records_model->update_document($data, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 6,
                            'sub_type' => 'incident_impact_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_details_files']) && !empty($_FILES['all_details_files'])) {
            $target_dir = "uploads/Incident/" . $id . "/details_files/";
            $no_files = count($_FILES["all_details_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_details_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_details_files"]['name'][$i]);

                if ($_FILES["all_details_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

                    //                    echo $target_dir;
                    if (!is_dir($target_dir)) : mkdir($target_dir, 0777, true);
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
                            'type' => 6,
                            'sub_type' => 'incident_details_files'
                        );
                        $this->Document_records_model->update_document($data, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 6,
                            'sub_type' => 'incident_details_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_investigation_files']) && !empty($_FILES['all_investigation_files'])) {
            $target_dir = "uploads/Incident/" . $id . "/investingation_files/";
            $no_files = count($_FILES["all_investigation_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_investigation_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_investigation_files"]['name'][$i]);

                if ($_FILES["all_investigation_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

                    //                    echo $target_dir;
                    if (!is_dir($target_dir)) : mkdir($target_dir, 0777, true);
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
                            'type' => 6,
                            'sub_type' => 'incident_investigation_files'
                        );
                        $this->Document_records_model->update_document($data, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 6,
                            'sub_type' => 'incident_investigation_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        if (isset($_FILES['all_corrective_action_files']) && !empty($_FILES['all_corrective_action_files'])) {
            $target_dir = "uploads/Incident/" . $id . "/corrective_files/";
            $no_files = count($_FILES["all_corrective_action_files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["all_corrective_action_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["all_corrective_action_files"]['name'][$i]);

                if ($_FILES["all_corrective_action_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

                    //                    echo $target_dir;
                    if (!is_dir($target_dir)) : mkdir($target_dir, 0777, true);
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
                            'type' => 6,
                            'sub_type' => 'incident_corrective_action_files'
                        );
                        $this->Document_records_model->update_document($data, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 6,
                            'sub_type' => 'incident_corrective_action_files'
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }
        echo json_encode($return);
    }

    public function get_data()
    {
        echo $this->Incident_model->get_all_incidents();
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
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date('Y-m-d H:i:s'),
            'is_previous_approved' => $is_previous_confirm
        );
        $this->Incident_model->send_it_back($data, $id, $type);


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
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date('Y-m-d H:i:s'),
            'is_previous_approved' => $is_previous_confirm
        );
        $this->Incident_model->send_for_review($data, $id, $type);


        $comment = array(
            'record_id' => $id,
            'table_name' => $type,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($ref_no) . ' - sent for review.',
            'created' => date('Y-m-d H:i:s', time())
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
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date('Y-m-d H:i:s'),
            'is_previous_approved' => $is_previous_confirm
        );
        $this->Incident_model->send_for_approval($data, $id, $type);


        $comment = array(
            'record_id' => $id,
            'table_name' => $type,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($ref_no) . ' - sent for approval.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);
    }

    public function approve_incident()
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
            $is_level => 1,
            $level_approved_at => date('Y-m-d H:i:s'),
            'is_in_for_approvel' => 0,
            'status' => 2,
            'is_approved' => 1,
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date('Y-m-d H:i:s'),
            'is_previous_approved' => 1
        );
        $this->Incident_model->send_for_approval($data, $id, $type);


        $comment = array(
            'record_id' => $id,
            'table_name' => $type,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($ref_no) . ' - approved.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);
    }

    public function get_review()
    {
        $id = $this->input->post('id');
        $table = 'incident_master';
        $user_id = $this->input->post('user_id');
        $data = $this->Document_records_model->get_review($id, $table);
        echo json_encode($data);
    }

    public function print_incident($id)
    {

        $data['users'] = $this->Incident_model->get_print_users();
        $data['incident_data'] = $this->Incident_model->get_specific_incident($id);
        $test_references = $this->Incident_model->get_incident_tests($data['incident_data'][0]->testing_ref_no);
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

        $material_references = $this->Incident_model->get_material_tests($data['incident_data'][0]->maintainence_ref_no);
        $data['equipment_details'] = "";
        foreach ($material_references as $ref) {
            $data['equipment_details'] .= $ref->name . ",";
        }
        $data['equipment_details'] = rtrim($data['equipment_details'], ',');

        $documents = $this->Incident_model->get_incident_documents($id);
        $capa_details = $this->Incident_model->get_capa_reference($id);
        //        print_r($capa_details);
        //        return;
        $capa_documents = array();
        if (!empty($capa_details)) {
            $capa_documents = $this->Incident_model->get_incident_capa_documents($capa_details[0]->master_id);
            $data['capa_ref_no'] = $capa_details[0]->capa_reference_no;
        } else {
            $data['capa_ref_no'] = "";
        }
        $data['capa_documents'] = $capa_documents;
        $data['documents'] = $documents;

        $data['capa_details'] = $capa_details;
        $data['permissions'] = $this->Incident_model->get_permissions($this->session->userdata('id'));
        $data['departments'] = $this->Incident_model->get_departments();
        $html = $this->load->view('incident_html', $data, true);

        $target_dir = "uploads/Incident/" . $id;
        if (!is_dir($target_dir)) : mkdir($target_dir, 0777, true);
        endif;
        $ref_no = $data['incident_data'][0]->reference_no;
        $ref_no = str_replace("/", "_", $ref_no);
        $file_name = $ref_no . ".pdf";
        $file_name = str_replace(array(" ", "\n", "\t", "\r"), '_', $file_name);

        $file_name = str_replace("_.", ".", $file_name);
        $file_name = str_replace("-", "_", $file_name);

        $target_dir = "/uploads/Incident/" . $id . "/" . $file_name;

        $whitelist = array(
            '127.0.0.1',
            '::1'
        );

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

        /* echo $html;
          return; */
        $target_dir = "." . $target_dir;
        $options = new Options();
        $options->setIsRemoteEnabled(true);

        $dompdf = new DOMPDF($options);
        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        //        $font = Font_Metrics::get_font("helvetica", "bold");
        $canvas = $dompdf->get_canvas();
        $dompdf->get_canvas()->page_text(265, 805, "Page: {PAGE_NUM} of {PAGE_COUNT}", '', 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(150, 815, "This document has been created, reviewed and approved electronically.", '', 10, array(0, 0, 0));

        $res = file_put_contents($target_dir, $dompdf->output());
        if ($res) {
            //        $this->layouts->view("incident_info", array(), $data, true);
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
        $incident_id = $this->input->post('incident_id');
        $data = array(
            'is_delete' => 1,
        );
        $table = "capa_transaction";
        $this->Incident_model->update_capa($data, $id, $table);
        $all_capa = $this->Incident_model->get_all_capa($id);


        $data = array(
            'capa_reviewed_by' => 0,
            'capa_reviewed_at' => '0000-00-00 00:00:00',
            'capa_approved_by' => 0,
            'capa_approved_at' => '0000-00-00 00:00:00',
            'is_capa_approved' => 0,
        );
        $this->Incident_model->update_incident($data, $incident_id);

        if (empty($all_capa)) {
            //            $data = array(
            //                'is_delete' => 1,
            //            );
            //            $table = "capa_master";
            //            $this->Incident_model->update_capa($data, $id, $table);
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
            'updated_date' => date('Y-m-d H:i:s'),
        );
        $this->Incident_model->send_it_back($data, $id, $type);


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
            'updated_date' => date('Y-m-d H:i:s'),
        );
        $this->Incident_model->send_for_review($data, $id, $type);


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
        $this->db->from('incident_master');
        $this->db->where('id', $id);
        $this->db->where('is_delete', 0);
        $incidentMaster = $this->db->get()->row();
        if ($incidentMaster->is_capa_required == 1) {
            $this->db->select('*');
            $this->db->from('capa_master');
            $this->db->where('reference_id', $id);
            $this->db->where('type', 5); // incident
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
            'updated_date' => date('Y-m-d H:i:s'),
        );
        $this->Incident_model->send_for_approval($data, $id, $type);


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
        $this->db->from('incident_master');
        $this->db->where('id', $id);
        $this->db->where('is_delete', 0);
        $incidentMaster = $this->db->get()->row();
        if ($incidentMaster->is_capa_required == 1) {

            $this->db->select('*');
            $this->db->from('capa_master');
            $this->db->where('reference_id', $id);
            $this->db->where('type', 5); // incident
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
    }

    public function approve_incident_capa()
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
            'updated_date' => date('Y-m-d H:i:s'),
        );
        $this->Incident_model->send_for_approval($data, $id, $type);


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
        $this->db->from('incident_master');
        $this->db->where('id', $id);
        $this->db->where('is_delete', 0);
        $incidentMaster = $this->db->get()->row();
        if ($incidentMaster->is_capa_required == 1) {
            $this->db->select('*');
            $this->db->from('capa_master');
            $this->db->where('reference_id', $id);
            $this->db->where('type', 5); // incident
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
    }
}
