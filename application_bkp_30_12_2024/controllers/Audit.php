<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';
require_once("./vendor/autoload.php");

use Dompdf\Dompdf;
use Dompdf\Options;

class Audit extends Secure_area
{

    function __construct()
    {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }
        $this->load->model('Audit_model');
        $this->output->nocache();
        $this->layouts->set_title(PRODUCT_NAME ." Management:Audit");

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

        $data['permissions'] = $this->Audit_model->get_permissions($this->session->userdata('id'));
        $data['product'] = $this->Product_model->get_all_products();
        $this->layouts->view("Audit/audit_list", array(), $data, true);
    }


    public function view_audit($id)
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");


        $data['users'] = $this->Audit_model->get_all_user(1);
        $data['audit_data'] = $this->Audit_model->get_specific_audit($id);
        $data['permissions'] = $this->Audit_model->get_permissions($this->session->userdata('id'));


        $audit_transactions = $this->Audit_model->get_all_audit_transactions($id);

        if (empty($audit_transactions)) {
            $audit_transactions = array();
        }


        $capa_array = array();
        foreach ($audit_transactions as $transaction) {
            $audit_details_files_files = $this->Audit_model->get_audit_documents($transaction->id, 'audit_details_files');
            $transaction->documents_audit_files = $audit_details_files_files;

            $audit_response_details_files = $this->Audit_model->get_audit_documents($transaction->id, 'audit_response_details_files');
            $transaction->documents_response_files = $audit_response_details_files;


            $capa_details = $this->Audit_model->get_all_capa($transaction->id);
            $capa_array = array();
            foreach ($capa_details as $capa) {
                $capa->documents = $this->Audit_model->get_audit_capa_documents($capa->id);
                $capa_array[] = $capa;
            }
            $transaction->capa = $capa_array;
            $data['audit_transactions'][] = $transaction;
        }

//        $data['capa_details'] = $capa_array;


        $this->layouts->view("Audit/audit_view", array(), $data, true);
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


        $data['ref_no'] = "";
        $data['users'] = $this->Audit_model->get_all_user();
        $data['permissions'] = $this->Audit_model->get_permissions($this->session->userdata('id'));
        $this->layouts->view("Audit/audit_add", array(), $data, true);
    }


    public function save_audit()
    {

//        echo print_r($this->input->post(), true);
//        echo print_r($_FILES, true);
////        return;

        $year = date("Y");
        $return = array();
        $output = $this->input->post();

        $final_details_files_count = 0;
        $total_details_file_count = 0;

        $final_response_detail_files_count = 0;
        $total_response_file_count = 0;

        $final_capa_files_count = 0;
        $total_capa_file_count = 0;


        $total_capa_count = 0;
        $total_capa_count_file = 0;
        $audit_doc_type = "IAUDIT";


        $audit_type = $output['audit_type'];
        $capa_type = "CAPA/IAUDIT";
        $capa_reference_no = "";
        $audit_file_type = 8;
        $capa_master_type = 7;
        if ($audit_type == 2) {
            $capa_type = "CAPA/EAUDIT";
            $audit_doc_type = "EAUDIT";
            $audit_file_type = 9;
            $capa_master_type = 8;
        } else if ($audit_type == 3) {

            $capa_type = "CAPA/PAUDIT";
            $audit_doc_type = "PAUDIT";
            $audit_file_type = 10;
            $capa_master_type = 9;
        }


        $audit_master = array(
            "audit_date" => date("Y-m-d H:i:s", strtotime($output['audit_date'])),
            "arc_ref_no" => $output['reference_no'],
            "audit_type" => $output['audit_type'],
            "prepared_by" => $this->session->userdata('id'),
            "level_1_analyst" => $this->session->userdata('id'),
            'is_in_review' => 0,
            'is_in_for_approvel' => 0,
            'is_approved' => 0,
            'is_previous_approved' => 0,
            'is_delete' => 0,
            'created_date' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('id'),
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date('Y-m-d H:i:s'),
        );
//        echo "<pre>" . print_r($audit_master, true);
        $audit_id = $this->Audit_model->save_audit($audit_master);
        $this->db->where('material_type_id', $audit_doc_type);
        $this->db->where('year', $year);
        $this->db->set('total_record', 'total_record+1', FALSE);
        $this->db->update('document_records');


        $comment = array(
            'record_id' => $audit_id,
            'table_name' => 'audit_master',
            'comment' => trim($output['reference_no']) . ' - created.',
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($output['reference_no']) . ' - created.',
            'created' => date('Y-m-d H:i:s', time()),
        );
        $this->Document_records_model->enter_comment($comment);

//        $audit_id = 1;

        $details_files_dir = "uploads/Audit/" . $audit_id . "/details_files/";
        $response_detail_files_dir = "uploads/Audit/" . $audit_id . "/response_detail_files/";
        $capa_dir = "uploads/Audit/" . $audit_id . "/capa_document/";

        $return['audit_id'] = $audit_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Recored updated successfully.";
        $return['error'] = "";
        $rec_index = 0;
//        $audit_transaction_id = 0;
        foreach ($output['observation_type'] as $rec_index => $observation) {
            $audit_transaction = array(
                'audit_master_id' => $audit_id,
                'is_capa_required' => $output['is_capa_required'][$rec_index],
                'observation_type' => $output['observation_type'][$rec_index],
                'details' => $output['details'][$rec_index],
                'response_details' => $output['response_details'][$rec_index],
                'capa_ref_no' => "",
//                'target_date' => date("Y-m-d", strtotime($output['target_date'][$rec_index])),
            );
//            echo "<pre>" . print_r($audit_transaction, true);
            $audit_transaction_id = $this->Audit_model->save_audit_transaction($audit_transaction);
//            $audit_transaction_id = ($rec_index + 1);


            /* observation details file upload */
            $details_files_count = $output['details_files_count'][$rec_index];

//            echo "\n Details files count..." . $details_files_count;

            $file_total = 0;


            for ($i = $final_details_files_count; $i < ($final_details_files_count + $details_files_count); $i++) {
                $file_total++;
                $tmp_nm = $_FILES["details_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["details_files"]['name'][$i]);
                if ($_FILES["details_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {
                    $details_files_dir1 = $details_files_dir . "/" . $audit_transaction_id;
                    if (!is_dir($details_files_dir1)): mkdir($details_files_dir1, 0777, true);
                    endif;


                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $details_files_dir_upload = $details_files_dir1 . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $details_files_dir_upload)) {
                        $data_files = array(
                            'ref_id' => $audit_transaction_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => $audit_file_type,
                            'sub_type' => 'audit_details_files'
                        );
//                        echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
            if ($output['details_files_count'][$rec_index] == 0) {
                $final_details_files_count = $final_details_files_count + 1;
            } else {
                $final_details_files_count = $final_details_files_count + $file_total;
            }

            /* observation response details file upload */
            $response_detail_files_count = $output['response_detail_files_count'][$rec_index];
//            echo "\n response files count..." . $response_detail_files_count;

            $file_total = 0;
            for ($i = $final_response_detail_files_count; $i < ($final_response_detail_files_count + $response_detail_files_count); $i++) {
                $file_total++;
                $tmp_nm = $_FILES["response_detail_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["response_detail_files"]['name'][$i]);
                if ($_FILES["response_detail_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {
                    $response_detail_files_dir1 = $response_detail_files_dir . "/" . $audit_transaction_id;
                    if (!is_dir($response_detail_files_dir1)): mkdir($response_detail_files_dir1, 0777, true);
                    endif;


                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $response_detail_files_dir_upload = $response_detail_files_dir1 . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $response_detail_files_dir_upload)) {
                        $data_files = array(
                            'ref_id' => $audit_transaction_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => $audit_file_type,
                            'sub_type' => 'audit_response_details_files'
                        );
//                        echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
            if ($output['response_detail_files_count'][$rec_index] == 0) {
                $final_response_detail_files_count = $final_response_detail_files_count + 1;
            } else {
                $final_response_detail_files_count = $final_response_detail_files_count + $file_total;
            }

            /* capa creation and file upload */
//            echo "\n..".$rec_index;
            if ($output['is_capa_required'][$rec_index] == 1) {
//                echo "came here";
                $capa_count = 1;
                $capa_master_id = 0;

                foreach ($output['capa_owner'] as $capa_index => $capa) {
                    $capa_index = $total_capa_count;

                    if ($capa_count > $output['capa_rec_count'][$rec_index]) {
                        continue;
                    }
                    $year = date("Y");
                    $ref_no = $this->Document_records_model->get_ref_num($capa_type, $is_year = 1);
                    $ref_no = $ref_no[0]->total_record + 1;
                    $ref_no = sprintf('%04d', $ref_no);
                    $capa_reference_no = $capa_type . "/" . $year . "/" . $ref_no;
                    if ($capa_count == 1) {
                        $capa_master = array(
                            'capa_reference_no' => $capa_reference_no,
                            'reference_id' => $audit_transaction_id,
                            'type' => $capa_master_type,
                            'status' => 1,
                            'created_by' => $this->session->userdata('id'),
                            'created_date' => date('Y-m-d H:i:s'),
                            'updated_by' => $this->session->userdata('id'),
                            'updated_date' => date('Y-m-d H:i:s'),
                        );
//                        echo "<pre>" . print_r($capa_master, true);
                        $capa_master_id = $this->Document_records_model->save_capa_master($capa_master);
//                        $capa_master_id = ($capa_index + 1);
                        $update_capa_ref = array(
                            'capa_ref_no' => $capa_reference_no,
//                            'id' => $capa_master_id,
                        );
//                        $this->db->set('capa_ref_no', $capa_reference_no);
//                        $this->db->where('id', $capa_reference_no);

                        $this->db->where('material_type_id', $capa_type);
                        $this->db->where('year', $year);
                        $this->db->set('total_record', 'total_record+1', FALSE);
                        $this->db->update('document_records');
//                        echo "<pre>" . print_r($update_capa_ref, true);
                    }

                    $capa_child = array(
                        'capa_master_id' => $capa_master_id,
                        'capa_text' => $output['capa_action'][$capa_index],
                        'capa_owner' => $output['capa_owner'][$capa_index],
                        'target_date' => date('Y-m-d', strtotime($output['closure_date'][$capa_index])),
                        'competion_date' => '0000-00-00',
                        'created_by' => $this->session->userdata('id'),
                        'created_date' => date('Y-m-d H:i:s'),
                    );
//                    echo "<pre" . print_r($capa_child, true);
                    $capa_transaction_id = $this->Document_records_model->save_capa_transaction($capa_child);
//                    $capa_transaction_id = ($capa_index + 1);


                    /* capa file upload */


                    $response_capa_files_count = $output['capa_files_count'][$total_capa_count];
//                    echo "\n Capa Count $total_capa_count File count...".$response_capa_files_count;
                    $file_total = 0;
//                    echo "\n Capa File count..." . $response_capa_files_count . "...." . $total_capa_file_count . "\n";

                    for ($i = 0; $i < $response_capa_files_count; $i++) {

//                        echo "\n update file ".($total_capa_file_count + $i);
                        $file_total++;
                        $tmp_nm = $_FILES["capa_files"]["tmp_name"][$total_capa_file_count + $i];
                        $file_nm = basename($_FILES["capa_files"]['name'][$total_capa_file_count + $i]);
//                        echo $file_nm . "\n";
//                        echo "\n".print_r($_FILES["capa_files"]["error"][$total_capa_file_count  + $i],true)."<br />";
                        if ($_FILES["capa_files"]["error"][$total_capa_file_count + $i] > 0) {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        } else {
                            $capa_dir1 = $capa_dir . "/" . $capa_transaction_id;
                            if (!is_dir($capa_dir1)): mkdir($capa_dir1, 0777, true);
                            endif;


                            $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                            $ext = strtolower($ext);
                            $fname = str_replace("." . $ext, "", $file_nm);
                            $fname = $fname . "-" . time() . "." . $ext;
                            $file_nm_upload = $fname;

                            $capa_dir_upload = $capa_dir1 . "/" . $file_nm_upload;
                            if (move_uploaded_file($tmp_nm, $capa_dir_upload)) {
                                $data_files = array(
                                    'ref_id' => $capa_transaction_id,
                                    'name' => $fname,
                                    'date' => date('Y-m-d'),
                                    'type' => $audit_file_type,
                                    'sub_type' => 'capa_files'
                                );
//                                echo "<pre>" . print_r($data_files, true);
                                $this->Document_records_model->save_document($data_files);
                            } else {
                                $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                            }
                        }
                    }
                    if ($output['capa_files_count'][$total_capa_count] == 0) {
                        $total_capa_file_count = $total_capa_file_count + 1;
                    } else {
                        $total_capa_file_count = $total_capa_file_count + $response_capa_files_count;
                    }


                    $final_capa_files_count = $final_capa_files_count + $file_total;
                    $capa_count++;
                    $total_capa_count++;
                }
            } else {
                $total_capa_count++;
                $total_capa_file_count++;
            }
        }

        echo json_encode($return);
    }

    public function edit_audit($id)
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");


        $data['users'] = $this->Audit_model->get_all_user(1);
        $data['audit_data'] = $this->Audit_model->get_specific_audit($id);
        $data['permissions'] = $this->Audit_model->get_permissions($this->session->userdata('id'));


        $audit_transactions = $this->Audit_model->get_all_audit_transactions($id);

        if (empty($audit_transactions)) {
            $audit_transactions = array();
        }


        $capa_array = array();
        foreach ($audit_transactions as $transaction) {
            $audit_details_files_files = $this->Audit_model->get_audit_documents($transaction->id, 'audit_details_files');
            $transaction->documents_audit_files = $audit_details_files_files;

            $audit_response_details_files = $this->Audit_model->get_audit_documents($transaction->id, 'audit_response_details_files');
            $transaction->documents_response_files = $audit_response_details_files;


            $capa_details = $this->Audit_model->get_all_capa($transaction->id);
            $capa_array = array();
            foreach ($capa_details as $capa) {
                $capa->documents = $this->Audit_model->get_audit_capa_documents($capa->id);
                $capa_array[] = $capa;
            }
            $transaction->capa = $capa_array;
            $data['audit_transactions'][] = $transaction;
        }

//        $data['capa_details'] = $capa_array;


        $this->layouts->view("Audit/audit_edit", array(), $data, true);
    }

    public function update_audit()
    {
        echo "<pre>" . print_r($_POST, true) . "</pre>";
        echo "<pre>" . print_r($_FILES, true) . "</pre>";
    }

    public function delete_transaction()
    {

        $id = $this->input->post('id');


        $audit_details_files_files = $this->Audit_model->get_audit_documents($id, 'audit_details_files');
        foreach ($audit_details_files_files as $audit_file) {
            $this->db->set('is_delete', 1);
            $this->db->where('id', $audit_file->id);
            $this->db->update('document_master');
        }

        $audit_response_details_files = $this->Audit_model->get_audit_documents($id, 'audit_response_details_files');
        foreach ($audit_response_details_files as $audit_file) {
            $this->db->set('is_delete', 1);
            $this->db->where('id', $audit_file->id);
            $this->db->update('document_master');
        }


        $capa_details = $this->Audit_model->get_all_capa($id);

//        echo print_r($capa_details, true);

        foreach ($capa_details as $capa) {

//            
            $capa_documents = $this->Audit_model->get_audit_capa_documents($capa->id);
            foreach ($capa_documents as $doc) {
//                echo print_r($doc, trur);

                $this->db->set('is_delete', 1);
                $this->db->where('id', $doc->id);
                $this->db->update('document_master');
            }

            $this->db->set('is_delete', 1);
            $this->db->where('id', $capa->capa_master_id);
            $this->db->update('capa_master');

            $this->db->set('is_delete', 1);
            $this->db->where('id', $capa->id);
            $this->db->update('capa_transaction');
        }

        $this->db->set('is_delete', 1);
        $this->db->set('deleted_by', $this->session->userdata('id'));
        $this->db->set('deleted_at', date('Y-m-d H:i:s'));
        $this->db->where('id', $id);
        $this->db->update('audit_transaction');
    }

    public function get_data()
    {
        echo $this->Audit_model->get_all_audits();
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
        $this->Audit_model->send_it_back($data, $id, $type);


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
        $this->Audit_model->send_for_review($data, $id, $type);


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
        $this->db->from('audit_master');
        $this->db->where('id', $id);
        $this->db->where('is_delete', 0);
        $auditMaster = $this->db->get()->row();

        $capa_master_type = 7; /* internal audit */
        if ($auditMaster->audit_type == 2) {
            $capa_master_type = 8; /* external audit */
        } else if ($auditMaster->audit_type == 3) {
            $capa_master_type = 9; /* partner audit */
        }
        $audit_transactions = $this->Audit_model->get_all_audit_transactions($id);
        foreach ($audit_transactions as $trans) {

            $this->db->select('*');
            $this->db->from('capa_master');
            $this->db->where('reference_id', $trans->id);
            $this->db->where('type', $capa_master_type);
            $this->db->where('is_delete', 0);
            $resCapa = $this->db->get();
//            if (!empty($resCapa)) {
            foreach ($resCapa->result() as $res) {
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
//            }
        }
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
        $this->Audit_model->send_for_approval($data, $id, $type);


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
        $this->db->from('audit_master');
        $this->db->where('id', $id);
        $this->db->where('is_delete', 0);
        $auditMaster = $this->db->get()->row();

        $capa_master_type = 7; /* internal audit */
        if ($auditMaster->audit_type == 2) {
            $capa_master_type = 8; /* external audit */
        } else if ($auditMaster->audit_type == 3) {
            $capa_master_type = 9; /* partner audit */
        }
        $audit_transactions = $this->Audit_model->get_all_audit_transactions($id);
        foreach ($audit_transactions as $trans) {

            $this->db->select('*');
            $this->db->from('capa_master');
            $this->db->where('reference_id', $trans->id);
            $this->db->where('type', $capa_master_type);
            $this->db->where('is_delete', 0);
            $resCapa = $this->db->get();
//            if (!empty($resCapa)) {
            foreach ($resCapa->result() as $res) {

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
//        }

        }
    }

    public
    function approve_audit()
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
        $this->Audit_model->send_for_approval($data, $id, $type);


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
        $this->db->from('audit_master');
        $this->db->where('id', $id);
        $this->db->where('is_delete', 0);
        $auditMaster = $this->db->get()->row();

        $capa_master_type = 7; /* internal audit */
        if ($auditMaster->audit_type == 2) {
            $capa_master_type = 8; /* external audit */
        } else if ($auditMaster->audit_type == 3) {
            $capa_master_type = 9; /* partner audit */
        }
        $audit_transactions = $this->Audit_model->get_all_audit_transactions($id);
        foreach ($audit_transactions as $trans) {

            $this->db->select('*');
            $this->db->from('capa_master');
            $this->db->where('reference_id', $trans->id);
            $this->db->where('type', $capa_master_type);
            $this->db->where('is_delete', 0);
            $resCapa = $this->db->get();
//            if (!empty($resCapa)) {
            foreach ($resCapa->result() as $res) {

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
                    'comment' => "$res->capa_reference_no - approved.",
                    'created' => date('Y-m-d H:i:s', time())
                );
                $this->Capa_model->enter_comment($comment);
            }
//            }
        }
    }

    public
    function get_review()
    {
        $id = $this->input->post('id');
        $table = 'audit_master';
        $user_id = $this->input->post('user_id');
        $data = $this->Document_records_model->get_review($id, $table);
        echo json_encode($data);
    }

    function chmod_r($path)
    {
        $dir = new DirectoryIterator($path);
        foreach ($dir as $item) {
            @chmod($item->getPathname(), 0777);
            if ($item->isDir() && !$item->isDot()) {
                $this->chmod_r($item->getPathname());
            }
        }
    }

    public
    function print_audit($id)
    {

        $data['users'] = $this->Audit_model->get_all_user(1);
        $data['audit_data'] = $this->Audit_model->get_specific_audit($id);
        $data['permissions'] = $this->Audit_model->get_permissions($this->session->userdata('id'));


        $audit_transactions = $this->Audit_model->get_all_audit_transactions($id);

        if (empty($audit_transactions)) {
            $audit_transactions = array();
        }


        $capa_array = array();
        foreach ($audit_transactions as $transaction) {
            $audit_details_files_files = $this->Audit_model->get_audit_documents($transaction->id, 'audit_details_files');
            $transaction->documents_audit_files = $audit_details_files_files;

            $audit_response_details_files = $this->Audit_model->get_audit_documents($transaction->id, 'audit_response_details_files');
            $transaction->documents_response_files = $audit_response_details_files;


            $capa_details = $this->Audit_model->get_all_capa($transaction->id);
            $capa_array = array();
            foreach ($capa_details as $capa) {
                $capa->documents = $this->Audit_model->get_audit_capa_documents($capa->id);
                $capa_array[] = $capa;
            }
            $transaction->capa = $capa_array;
            $data['audit_transactions'][] = $transaction;
        }

        $data['permissions'] = $this->Audit_model->get_permissions($this->session->userdata('id'));

//        echo $html = $this->load->view('Audit/audit_info', $data, true);
//        exit;
        $html = $this->load->view('Audit/audit_html', $data, true);


        $target_dir = "uploads/Audit/" . $id;
        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;

        if (@chmod("/" . $target_dir, 0777)) {
//            echo "made writable";
        } else {
            exec("find ../../$target_dir -type d -exec chmod 0755 {} +");
            exec("find ../../$target_dir -type f -exec chmod 0755 {} +");
//            echo "exec done";
        }
        $ref_no = $data['audit_data'][0]->arc_ref_no;
        $ref_no = str_replace("/", "_", $ref_no);
        $file_name = $ref_no . ".pdf";
        $file_name = str_replace(array(" ", "\n", "\t", "\r"), '_', $file_name);

        $file_name = str_replace("_.", ".", $file_name);
        $file_name = str_replace("-", "_", $file_name);

        $target_dir = "/uploads/Audit/" . $id . "/" . $file_name;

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
            $target_dir1 = "../.." . $target_dir;
            echo "Server " . $target_dir1;
            if (exec("rm -rf '" . $target_dir1 . "'")) {
                echo "deleted";
            } else {
                echo "not deleted";
            }
        }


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
//        $this->layouts->view("audit_info", array(), $data, true);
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
        $audit_id = $this->input->post('audit_id');
        $data = array(
            'is_delete' => 1,
        );
        $table = "capa_transaction";
        $this->Audit_model->update_capa($data, $id, $table);
        $all_capa = $this->Audit_model->get_all_capa($id);


        $data = array(
            'capa_reviewed_by' => 0,
            'capa_reviewed_at' => '0000-00-00 00:00:00',
            'capa_approved_by' => 0,
            'capa_approved_at' => '0000-00-00 00:00:00',
            'is_capa_approved' => 0,
        );
        $this->Audit_model->update_audit($data, $audit_id);

        if (empty($all_capa)) {
//            $data = array(
//                'is_delete' => 1,
//            );
//            $table = "capa_master";
//            $this->Audit_model->update_capa($data, $id, $table);
        }
    }

}
