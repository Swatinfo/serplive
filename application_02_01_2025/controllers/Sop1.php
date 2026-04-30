<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';
require_once("./vendor/autoload.php");

use Spipu\Html2Pdf\Html2Pdf;

class Sop1 extends Secure_area
{

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     * 		http://example.com/index.php/welcome
     * 	- or -  
     * 		http://example.com/index.php/welcome/index
     * 	- or -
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

        /* Set Title */
        $this->layouts->set_title(PRODUCT_NAME ." Management:Users");

        /* Include CSS and JS Files */
        $this->layouts
            ->add_include_css("css/sweetalert.css")
            ->add_include_css("css/bootstrap.min.css")
            ->add_include_css("fonts/font-awesome-4/css/font-awesome.min.css")
            ->add_include_css("css/AdminLTE.min.css")
            ->add_include_css("css/skin-blue.min.css")
            ->add_include_css("css/datepicker/bootstrap-datepicker3.css");
        $this->layouts
            ->add_include_js("js/jquery.js")
            ->add_include_js("js/validate.js")
            // ->add_include_js("js/jQuery-2.1.4.min.js")
            ->add_include_js("js/bootstrap.min.js")
            ->add_include_js("js/app.min.js")
            ->add_include_js("js/sweetalert.min.js")
            ->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/validate.js");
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
        $this->layouts->add_include_css("css/datatable/dataTables.bootstrap.css")
            ->add_include_css("css/datepicker/bootstrap-datepicker3.css");

        $this->layouts
            ->add_include_js("js/datatable/jquery.dataTables.min.js")
            ->add_include_js("js/datatable/dataTables.bootstrap.min.js")
            ->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/validate.js");

        $data['sops'] = $this->Document_records_model->get_all_sops();
        //        print_r($data);


        $data['permissions'] = $this->Document_records_model->get_permissions($this->session->userdata('id'));
        //        $data['users'] = $this->Users_model->get_all_user();
        $this->layouts->view("sop_list", array(), $data, true);
    }

    public function add_sop()
    {

        $this->layouts->add_include_css("css/datepicker/datepicker.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckeditor/config.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $data['departments'] = $this->Departments_model->departments_info();


        $this->ckeditor->basePath = '../../assets/ckeditor/';
        $this->ckeditor->config['language'] = 'en';

        $this->ckfinder->SetupCKEditor($this->ckeditor, '../../asset/ckfinder/');
        $this->layouts->view("sop_add", array(), $data, true);
    }

    public function set_effective_date()
    {
        $id = $this->input->post('id');
        $effective_date = $this->input->post('effective_date');
        $next_review_date = $this->input->post('next_review_date');
        $effective_date = date('Y-m-d', strtotime($effective_date));

        $data = array(
            'effective_date' => date('Y-m-d', strtotime($effective_date)),
            'next_review_date' => date('Y-m-d', strtotime($next_review_date))
        );

        //        print_r($data);
        //        echo "<br ><br > Id...".$id."<br />";

        $this->Document_records_model->update_sop_master($data, $id);
        $ref_no = $this->input->post('ref_no');
        $sop_rev = $this->Document_records_model->get_last_sop_revisions($id);
        //        print_r($sop_rev);
        if ($sop_rev->effective_date == "0000-00-00") {
            $this->Document_records_model->update_sop_revisions($effective_date, $sop_rev->id);
        }

        $comment = array(
            'table_name' => 'sop_master',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "Sop " . $ref_no . ' - Go live.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);
        $type = 'sop_master';
        $this->generate_pdf($id, $type, $effective_date);
    }

    public function generate_pdf_html($id = "", $type = "", $effective_date = "")
    {






        $sops = $this->Document_records_model->get_single_sops($id);
        $sop_transactions = $this->Document_records_model->get_all_sop_transaction($id);
        $sop = $sops[0];
        $sop_transaction = $sop_transactions[0];


        $data['sop'] = $sop;
        $data['users'] = $this->Document_records_model->get_all_user();
        $data['purpose'] = $sop_transaction->purpose;
        $data['scope'] = $sop_transaction->scope;
        $data['responsibility'] = $sop_transaction->responsibility;
        $data['procedure'] = $sop_transaction->procedure;
        $data['definition'] = $sop_transaction->definition;
        $data['references'] = $sop_transaction->references;
        $data['revision_history'] = $sop->revision_history;
        $data['sop_title'] = $sop->sop_title;
        $data['sop_department'] = $sop->dept_name;
        $data['effective_date'] = $sop->effective_date;
        $sop_version = $sop->version;
        $supersedes = $sop->version;
        $supersedes = sprintf("%02d", $sop->version);
        $data['sop_ref_no'] = $sop->ref_no . "/" . $supersedes;
        $data['sop_revisions'] = $this->Document_records_model->get_sop_revisions($sop->id);
        //        $supersedes = substr($supersedes, 2);
        //        echo $supersedes;
        $supersedes = $supersedes - 1;
        $num_padded = sprintf("%02d", $supersedes);
        $data['supersedes'] = $num_padded;

        $data['sop_documents'] = $this->Document_records_model->get_all_sop_documents_by_version($id, $sop_version);
        $html = $this->load->view('sop_html', $data, true);
        //        echo $html;

        $html2pdf = new Html2Pdf('P', 'A4', 'en');
        $html2pdf->pdf->SetDisplayMode('fullpage');
        $html2pdf->writeHTML($content);
        $html2pdf->output('example04.pdf');
    }

    public function generate_pdf($id = "", $type = "", $effective_date = "")
    {
        //        $id = $this->input->post('id');
        //        $is_previous_confirm = $this->input->post('is_previous_confirm');
        //        $type = $this->input->post('type');
        //        $ref_no = $this->input->post('ref_no');
        //        $sop_version = $this->input->post('sop_version');

        $sops = $this->Document_records_model->get_single_sops($id);
        $sop_transactions = $this->Document_records_model->get_all_sop_transaction($id);
        $sop = $sops[0];
        $sop_transaction = $sop_transactions[0];


        $data['sop'] = $sop;
        $data['users'] = $this->Document_records_model->get_all_user();
        $data['purpose'] = $sop_transaction->purpose;
        $data['scope'] = $sop_transaction->scope;
        $data['responsibility'] = $sop_transaction->responsibility;
        $data['procedure'] = $sop_transaction->procedure;
        $data['definition'] = $sop_transaction->definition;
        $data['references'] = $sop_transaction->references;
        $data['revision_history'] = $sop->revision_history;
        $data['sop_title'] = $sop->sop_title;
        $data['sop_department'] = $sop->dept_name;
        $data['effective_date'] = $sop->effective_date;
        $sop_version = $sop->version;
        $supersedes = $sop->version;
        $supersedes = sprintf("%02d", $sop->version);
        $data['sop_ref_no'] = $sop->ref_no . "/" . $supersedes;
        $data['sop_revisions'] = $this->Document_records_model->get_sop_revisions($sop->id);
        //        $supersedes = substr($supersedes, 2);
        //        echo $supersedes;
        $supersedes = $supersedes - 1;
        $num_padded = sprintf("%02d", $supersedes);
        $data['supersedes'] = $num_padded;

        $data['sop_documents'] = $this->Document_records_model->get_all_sop_documents_by_version($id, $sop_version);
        $html = $this->load->view('sop_html', $data, true);
        //        if ($id == 33) {
        //            echo $html;
        //            return;
        //        }
        $target_dir = WEBSITE_DIRECTORY . "/uploads/SOP/" . $id;
        //        $target_dir = "/home/admin/web/arclims.co.uk/public_html/uploads/SOP/" . $id;
        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;

        $file_name = $sop->ref_no . "-" . $sop_version . "-" . $sop->sop_title . ".pdf";
        $file_name = str_replace(array(" ", "\n", "\t", "\r"), '_', $file_name);

        $file_name = str_replace("_.", ".", $file_name);
        $file_name = str_replace("-", "_", $file_name);

        $target_dir = WEBSITE_DIRECTORY . "/uploads/SOP/" . $id . "/" . $file_name;
        //        $target_dir = "/home/admin/web/arclims.co.uk/public_html/uploads/SOP/" . $id . "/" . $file_name;
        //        if (exec("rm -rf '" . $target_dir . "'")) {
        if (file_exists($target_dir)) {
            if (unlink($target_dir)) {
                //            echo "deleted";
            } else {
                //            echo "not deleted";
            }
        }


        $data_delete = array(
            'is_delete' => 1,
        );
        $fields = array(
            'name' => $file_name,
            'type' => 1
        );
        if ($id != 33) {
            $this->Document_records_model->update_document($data_delete, $fields);
        }
        //        $target_dir = "." . $target_dir;
        $options = new Options();
        $options->setIsRemoteEnabled(true);

        $dompdf = new DOMPDF($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->set_option('isHtml5ParserEnabled', true);
        $dompdf->set_option('defaultFont', 'Arial');
        $dompdf->render();
        $canvas = $dompdf->get_canvas();
        //        $font = Font_Metrics::get_font("Arial", "normal");
        $company_name = $this->session->userdata('company_name');
        $dompdf->get_canvas()->page_text(20, 805, " This document is confidential to " . $company_name . ". User is responsible for confirming the current version prior to use.", '', 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(150, 815, "This document has been created, reviewed and approved electronically.", '', 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(265, 825, "Page: {PAGE_NUM} of {PAGE_COUNT}", '', 10, array(0, 0, 0));
        file_put_contents($target_dir, $dompdf->output());
        //        $dompdf->stream();
        //        $dompdf->stream("dompdf_out.pdf", array("Attachment" => false));
        //        exit(0);
        //        $target_path = $target_dir . $file_nm;
        //                    $file_size = $_FILES["insert_files"]["size"];

        $data_files = array(
            'ref_id' => $id,
            'name' => $file_name,
            'date' => date('Y-m-d'),
            'type' => 1,
            'version' => $sop_version
        );
        if ($id != 33) {
            $this->Document_records_model->save_document($data_files);
        }

        $file = $target_dir;

        header('Content-type: application/pdf');
        header('Content-Disposition: inline; filename="' . $file_name . '"');
        header('Content-Transfer-Encoding: binary');
        header('Accept-Ranges: bytes');
        @readfile($file);
    }

    public function get_sop_reference($type = "", $print = "")
    {
        if ($type == "") {
            $type = $this->input->post('type_val');
        }
        if ($print == "") {
            $print = $this->input->post('print_val');
        }
        $ref_num = $this->Document_records_model->get_ref_num($type, 0);
        $ref_number = $ref_num[0]->total_record;
        $ref_number = $ref_number + 1;
        $ref_number = sprintf("%03d", $ref_number);
        if ($print == "true") {
            echo $type . $ref_number;
        } else {
            $ref = $type . $ref_number;
            return $ref;
        }
    }

    public function download_file()
    {
        $filename = $this->input->post('file_name'); // of course find the exact filename....        
        header('Pragma: public');
        header('Expires: 0');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Cache-Control: private', false); // required for certain browsers 
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($filename) . '";');
        header('Content-Transfer-Encoding: binary');
        header('Content-Length: ' . filesize($filename));
        readfile($filename);
        exit;
    }

    public function view_sop($id)
    {



        $this->layouts->add_include_css("css/datepicker/datepicker.css");
        $this->layouts->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/jquery.fileDownload.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckeditor/config.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $data['sops'] = $this->Document_records_model->get_single_sops($id);
        $data['departments'] = $this->Departments_model->departments_info();
        $data['sop_transactions'] = $this->Document_records_model->get_all_sop_transaction($id);
        $data['sop_documents'] = $this->Document_records_model->get_all_sop_documents_by_version($id, $data['sops'][0]->version);
        $this->ckeditor->basePath = '../../assets/ckeditor/';
        $this->ckeditor->config['language'] = 'en';

        $this->ckfinder->SetupCKEditor($this->ckeditor, '../../asset/ckfinder/');
        $this->layouts->view("sop_view", array(), $data, true);
    }

    public function edit_sop($id)
    {



        //        $query = "update sop_master set is_edit = 1 where id = " . $id;
        //        $this->db->query($query);

        $this->layouts->add_include_css("css/datepicker/datepicker.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckeditor/config.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");


        $data['sops'] = $this->Document_records_model->get_single_sops($id);
        $data['sop_transactions'] = $this->Document_records_model->get_all_sop_transaction($id);
        $data['sop_revisions'] = $this->Document_records_model->get_sop_revisions($id);
        $data['sop_documents'] = $this->Document_records_model->get_all_sop_documents_by_version($id, $data['sops'][0]->version);
        $data['permissions'] = $this->Document_records_model->get_permissions($this->session->userdata('id'));
        $data['departments'] = $this->Departments_model->departments_info();
        $this->ckeditor->basePath = '../../assets/ckeditor/';
        $this->ckeditor->config['language'] = 'en';

        $this->ckfinder->SetupCKEditor($this->ckeditor, '../../asset/ckfinder/');
        $this->layouts->view("sop_edit", array(), $data, true);
    }

    public function delete_sop()
    {
        $id = $this->input->post('id');
        $data = array(
            'is_delete' => 1,
        );
        $this->Document_records_model->update_sop_master($data, $id);
    }

    public function get_review()
    {
        $id = $this->input->post('id');
        $table = 'sop_master';
        $user_id = $this->input->post('user_id');
        $data = $this->Document_records_model->get_review($id, $table);
        echo json_encode($data);
    }

    public function save_sop()
    {

        $return = array();
        $allpost = $this->input->post('postdata');
        parse_str($allpost, $output);





        $next_review_date = "0000-00-00 00:00:00";

        $effective_date = "0000-00-00 00:00:00";

        $type = "QA";
        if ($output['department'] == 1) {
            $type = "SA";
        }
        if ($output['department'] == 2) {
            $type = "QA";
        }

        if ($output['department'] == 3) {
            $type = "QC";
        }
        if ($output['department'] == 4) {
            $type = "IT";
        }
        if ($output['department'] == 5) {
            $type = "SM";
        }
        if ($output['department'] == 6) {
            $type = "HR";
        }

        $ref_no = $this->get_sop_reference($type, false);
        $data = array(
            'department' => $output['department'],
            'ref_no' => $ref_no,
            'version' => $output['sop_version'],
            'sop_title' => $output['sop_title'],
            'is_edit' => 1,
            //            'revision_history' => $output['revision_history'],
            'stationary' => $output['stationary'],
            'prepared_by' => $this->session->userdata('id'),
            'effective_date' => $effective_date,
            'next_review_date' => $next_review_date,
            //            'training_required' => $output['training'],
            'created_date' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('id')
        );
        //        print_r($data);
        //        exit;

        $id = $this->Document_records_model->save_sop_master($data);

        foreach ($output['revision_nos'] as $key => $value) {
            $revision_date = "";
            if ($output['revision_dates'][$key] == "") {
                $revision_date = "0000-00-00";
            } else {
                $revision_date = date('Y-m-d', strtotime($output['revision_dates'][$key]));
            }
            $revision_data = array(
                'sop_id' => $id,
                'revision_no' => $value,
                'effective_date' => $revision_date,
                'summary' => $output['revision_texts'][$key]
            );
            $this->Document_records_model->save_sop_revisions($revision_data);
        }

        $this->Document_records_model->update_ref_num($type);
        $trans_data = array(
            'master_id' => $id,
            'version' => $output['sop_version'],
            'purpose' => $output['purpose'],
            'scope' => $output['scope'],
            'definition' => $output['definitions'],
            'responsibility' => $output['responsibility'],
            'procedure' => $output['procedure'],
            'references' => $output['references'],
            'created_date' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('id')
        );

        $this->Document_records_model->save_sop_transaction($trans_data);
        $return['sop_id'] = $id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Recored updated successfully.";
        if (isset($_FILES['files']) && !empty($_FILES['files'])) {
            $target_dir = WEBSITE_DIRECTORY . "/uploads/SOP/" . $id . "/";
            //            $target_dir = "/home/admin/web/arclims.co.uk/public_html/uploads/SOP/" . $id . "/";
            $no_files = count($_FILES["files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["files"]['name'][$i]);

                if ($_FILES["files"]["error"][$i] > 0) {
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
                            'type' => 1
                        );
                        $this->Document_records_model->update_document($data_delete, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 1,
                            'version' => $output['sop_version']
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }


        $comment = array(
            'table_name' => 'sop_master',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($output['reference_no']) . ' - Created.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);

        echo json_encode($return);
    }

    public function update_sop()
    {

        $return = array();
        $allpost = $this->input->post('postdata');

        parse_str($allpost, $output);

        $id = $output['sop_id'];
        $trans_id = $output['sop_transction_id'];

        $next_review_date = "0000-00-00 00:00:00";

        $effective_date = "0000-00-00 00:00:00";

        $data = array(
            'department' => $output['department'],
            'is_approved' => 0,
            'is_in_review' => 0,
            'is_in_for_approvel' => 0,
            'ref_no' => $output['reference_no'],
            'version' => $output['sop_version'],
            'sop_title' => $output['sop_title'],
            //            'is_edit' => 0,
            //            'revision_history' => $output['revision_history'],
            'stationary' => $output['stationary'],
            'prepared_by' => $this->session->userdata('id'),
            //            'effective_date' => $effective_date,
            //            'next_review_date' => $next_review_date,
            //            'training_required' => $output['training'],
            'updated_date' => date('Y-m-d'),
            'updated_by' => $this->session->userdata('id')
        );
        $this->Document_records_model->update_sop_master($data, $id);
        //        $this->Document_records_model->update_ref_num("QA");
        $trans_data = array(
            'master_id' => $id,
            'version' => $output['sop_version'],
            'purpose' => $output['purpose'],
            'scope' => $output['scope'],
            'definition' => $output['definitions'],
            'responsibility' => $output['responsibility'],
            'procedure' => $output['procedure'],
            'references' => $output['references'],
            'updated_date' => date('Y-m-d'),
            'updated_by' => $this->session->userdata('id')
        );
        $this->Document_records_model->update_sop_transaction($trans_data, $trans_id);

        $this->Document_records_model->delete_sop_revisions($id);
        foreach ($output['revision_nos'] as $key => $value) {
            $revision_date = "";
            if ($output['revision_dates'][$key] == "") {
                $revision_date = "0000-00-00";
            } else {
                $revision_date = date('Y-m-d', strtotime($output['revision_dates'][$key]));
            }
            $revision_data = array(
                'sop_id' => $id,
                'revision_no' => $value,
                'effective_date' => $revision_date,
                'summary' => $output['revision_texts'][$key]
            );
            $this->Document_records_model->save_sop_revisions($revision_data);
        }

        $return['sop_id'] = $id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Recored updated successfully.";
        if (isset($_FILES['files']) && !empty($_FILES['files'])) {
            $target_dir = WEBSITE_DIRECTORY . "/uploads/SOP/" . $id . "/";
            //            $target_dir = "/home/admin/web/arclims.co.uk/public_html/uploads/SOP/" . $id . "/";
            $no_files = count($_FILES["files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
                $tmp_nm = $_FILES["files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["files"]['name'][$i]);

                if ($_FILES["files"]["error"][$i] > 0) {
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
                            'type' => 1
                        );
                        $this->Document_records_model->update_document($data_delete, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'ref_id' => $id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                            'type' => 1,
                            'version' => $output['sop_version']
                        );
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }


        $comment = array(
            'table_name' => 'sop_master',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($output['reference_no']) . ' - updated.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);

        echo json_encode($return);
    }

    public function delete_sop_revision()
    {
        $id = $this->input->post('id');
        $this->Document_records_model->delete_specific_sop_revisions($id);
    }

    public function send_for_review()
    {
        $id = $this->input->post('id');
        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $type = $this->input->post('type');
        $ref_no = $this->input->post('ref_no');
        //        $table = 'sop_master';

        $data = array(
            'is_in_review' => 1,
            'is_in_for_approvel' => 0,
            'is_approved' => 0,
            'is_edit' => 0,
        );
        $this->Document_records_model->send_for_review($data, $id, $type);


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

    public function send_it_back()
    {
        $id = $this->input->post('id');
        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $type = $this->input->post('type');
        $ref_no = $this->input->post('ref_no');
        //        $table = 'sop_master';


        $data = array('is_in_review' => '0', 'is_in_for_approvel' => '0', 'is_approved' => '0', 'is_edit' => '1');
        $this->Document_records_model->send_it_back($data, $id, $type);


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
        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $type = $this->input->post('type');
        $ref_no = $this->input->post('ref_no');
        //        $table = 'sop_master';

        $data = array(
            'is_in_review' => 0,
            'reviewed_at' => date('Y-m-d H:i"s'),
            'reviewed_by' => $this->session->userdata('id'),
            'is_in_for_approvel' => 1,
            'is_approved' => 0,
            'is_edit' => 0,
        );
        $this->Document_records_model->send_for_review($data, $id, $type);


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

    public function get_sop_data($id)
    {
        $sops = $this->Document_records_model->get_single_sops($id);
        $sop_transactions = $this->Document_records_model->get_all_sop_transaction($id);
        $sop = $sops[0];
        $sop_transaction = $sop_transactions[0];

        $data['purpose'] = $sop_transaction->purpose;
        $data['scope'] = $sop_transaction->scope;
        $data['responsibility'] = $sop_transaction->responsibility;
        $data['procedure'] = $sop_transaction->procedure;
        $data['definition'] = $sop_transaction->definition;
        $data['references'] = $sop_transaction->references;
        $data['revision_history'] = $sop->revision_history;
        $data['sop_title'] = $sop->sop_title;
        $data['sop_department'] = $sop->dept_name;
        $data['sop_ref_no'] = $sop->ref_no;
        $data['sop_revisions'] = $this->Document_records_model->get_sop_revisions($sop->id);
        $supersedes = $sop->ref_no;
        $supersedes = substr($supersedes, 2);
        //        echo $supersedes;
        $data['supersedes'] = $supersedes - 1;
        $file_name = $sop->ref_no . "-" . $sop->sop_title . ".pdf";
        $file_name = str_replace(array(" ", "\n", "\t", "\r"), '_', $file_name);

        $file_name = str_replace("_.", ".", $file_name);
        $file_name = str_replace("-", "_", $file_name);
        $data['file_name'] = $file_name;

        $this->load->view('sop_html', $data);
    }

    public function approve_sop()
    {

        $id = $this->input->post('id');
        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $type = $this->input->post('type');
        $ref_no = $this->input->post('ref_no');
        $sop_version = $this->input->post('sop_version');
        $old_sop_version = $this->input->post('sop_version');
        $update_version = $this->input->post('update_version');
        //        $version = $sop_version;
        if ($update_version == 1) {

            $sop_version = $sop_version + 1;

            $query = "select * from document_master where ref_id = " . $id . " and version = " . $old_sop_version . " and is_delete = 0";
            $data_res = $this->db->query($query);
            foreach ($data_res->result() as $row) {
                $ins_data = array(
                    'ref_id' => $id,
                    'name' => $row->name,
                    'version' => $sop_version,
                    'date' => $row->date,
                    'type' => 1,
                );
                $this->Document_records_model->save_document($ins_data);
            }
        }


        $table = 'sop_master';
        $data = array();


        if ($update_version == 1) {
            $data = array(
                'version' => $sop_version,
                'effective_date' => '0000-00-00',
                'next_review_date' => '0000-00-00',
                'is_in_review' => 0,
                'is_in_for_approvel' => 0,
                'is_approved' => 1,
                'is_edit' => 1,
                'approved_at' => date('Y-m-d H:i"s'),
                'approved_by' => $this->session->userdata('id'),
                'is_previous_approved' => 1
            );
        } else {
            $data = array(
                'version' => $sop_version,
                'is_in_review' => 0,
                'is_in_for_approvel' => 0,
                'is_edit' => 1,
                'approved_at' => date('Y-m-d H:i"s'),
                'is_approved' => 1,
                'approved_by' => $this->session->userdata('id'),
                'is_previous_approved' => 1
            );
        }


        $this->Document_records_model->send_for_review($data, $id, $type);
        $data = array();
        $sops = $this->Document_records_model->get_single_sops($id);
        $sop_transactions = $this->Document_records_model->get_all_sop_transaction($id);
        $sop = $sops[0];
        $sop_transaction = $sop_transactions[0];
        $data['sop'] = $sop;
        $data['users'] = $this->Document_records_model->get_all_user();
        $data['purpose'] = $sop_transaction->purpose;
        $data['scope'] = $sop_transaction->scope;
        $data['responsibility'] = $sop_transaction->responsibility;
        $data['procedure'] = $sop_transaction->procedure;
        $data['effective_date'] = $sop->effective_date;
        $data['definition'] = $sop_transaction->definition;
        $data['references'] = $sop_transaction->references;
        $data['revision_history'] = $sop->revision_history;
        $data['sop_title'] = $sop->sop_title;
        $data['sop_department'] = $sop->dept_name;
        $supersedes = $sop_version;
        $supersedes = sprintf("%02d", $sop_version);
        $data['sop_ref_no'] = $sop->ref_no . "/" . $supersedes;
        $data['sop_revisions'] = $this->Document_records_model->get_sop_revisions($sop->id);
        //        $supersedes = substr($supersedes, 2);
        //        echo $supersedes;

        $supersedes = $supersedes - 1;
        $num_padded = sprintf("%02d", $supersedes);
        $data['supersedes'] = $num_padded;
        $data['sop_documents'] = $this->Document_records_model->get_all_sop_documents($id, $sop->version);


        $html = $this->load->view('sop_html', $data, true);
        //        echo $html;
        //        $target_dir = "uploads/SOP/" . $id;
        //        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        //        endif;
        //
        //        $file_name = $sop->ref_no . "-" . $sop_version . "-" . $sop->sop_title . ".pdf";
        //        $file_name = str_replace(array(" ", "\n", "\t", "\r"), '_', $file_name);
        //
        //        $file_name = str_replace("_.", ".", $file_name);
        //        $file_name = str_replace("-", "_", $file_name);
        //
        //        $target_dir = "/uploads/SOP/" . $id . "/" . $file_name;
        //        if (exec("rm -rf '" . $target_dir . "'")) {
        //            echo "deleted";
        //        } else {
        //            echo "not deleted";
        //        }


        $target_dir = WEBSITE_DIRECTORY . "/uploads/SOP/" . $id;
        //        $target_dir = "/home/admin/web/arclims.co.uk/public_html/uploads/SOP/" . $id;
        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;

        $file_name = $sop->ref_no . "-" . $sop_version . "-" . $sop->sop_title . ".pdf";
        $file_name = str_replace(array(" ", "\n", "\t", "\r"), '_', $file_name);

        $file_name = str_replace("_.", ".", $file_name);
        $file_name = str_replace("-", "_", $file_name);

        $target_dir = WEBSITE_DIRECTORY . "/uploads/SOP/" . $id . "/" . $file_name;
        //        $target_dir = "/home/admin/web/arclims.co.uk/public_html/uploads/SOP/" . $id . "/" . $file_name;
        //        if (exec("rm -rf '" . $target_dir . "'")) {
        if (file_exists($target_dir)) {
            if (unlink($target_dir)) {
                //            echo "deleted";
            } else {
                //            echo "not deleted";
            }
        }

        $target_dir = "." . $target_dir;
        $options = new Options();
        $options->setIsRemoteEnabled(true);

        $dompdf = new DOMPDF($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $canvas = $dompdf->get_canvas();
        //        $dompdf->get_canvas()->page_text(265, 805, "Page: {PAGE_NUM} of {PAGE_COUNT}", '', 10, array(0, 0, 0));
        $company_name = $this->session->userdata('company_name');
        $dompdf->get_canvas()->page_text(40, 805, " This document is confidential to " . $company_name . ". User is responsible for confirming the current version prior to use.", '', 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(150, 815, "This document has been created, reviewed and approved electronically.", '', 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(265, 825, "Page: {PAGE_NUM} of {PAGE_COUNT}", '', 10, array(0, 0, 0));
        file_put_contents($target_dir, $dompdf->output());
        //        $target_path = $target_dir . $file_nm;
        //                    $file_size = $_FILES["insert_files"]["size"];


        $data_delete = array(
            'is_delete' => 1,
        );
        $fields = array(
            'name' => $file_name,
            'type' => 1
        );
        $this->Document_records_model->update_document($data_delete, $fields);

        $data_files = array(
            'ref_id' => $id,
            'name' => $file_name,
            'date' => date('Y-m-d'),
            'type' => 1,
            'version' => $sop_version
        );
        $this->Document_records_model->save_document($data_files);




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

    function delete_sop_document()
    {

        $id = $this->input->post('id');
        $data_delete = array(
            'is_delete' => 1,
        );
        $fields = array(
            'id' => $id,
        );
        $this->Document_records_model->update_document($data_delete, $fields);
    }
}
