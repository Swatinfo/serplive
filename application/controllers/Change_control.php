<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';
//require_once("./vendor/dompdf/dompdf/autoload.inc.php");
require_once("./vendor/autoload.php");

use Dompdf\Dompdf;
use Dompdf\Options;

class Change_control extends Secure_area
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

        /* Set Title */
        $this->layouts->set_title(PRODUCT_NAME ." Management:Change Control");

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

        $data['permissions'] = $this->Change_control_model->get_permissions($this->session->userdata('id'));

        $this->layouts->view("ChangeControl/change_control_list", array(), $data, true);
    }

    public function get_data()
    {
        echo $this->Change_control_model->get_data();
    }

    public function get_test_search()
    {
        $searchTerm = $this->input->post('query');
        $client_id = $this->input->post('client_id');
        $terms = explode(",", $searchTerm);
        $terms1 = $terms;

        $searchTerm = end($terms1);
//        echo print_r($terms, true);
        unset($terms[count($terms) - 1]);

//        echo print_r($terms, true);

        $data = $this->Change_control_model->get_test_search($searchTerm, $terms, $client_id);
        $return_data = "";
        if (!empty($data)) {
            $return_data = '<ul class="list-unstyled">';
            foreach ($data as $key => $search) {
                $expiry_date = $search->expiry_date;
                $product_name = $search->product_name;
                $batch_no = $search->batch_no;
                $return_data .= '<li class="testli" data-id="' . $search->id . '" data-product="' . $product_name . '" data-expiry="' . $expiry_date . '" data-batch="' . $batch_no . '">' . $search->stock_reference_no . '</li>';
            }
            $return_data .= '</ul>';
            echo $return_data;
        }
    }

    public function view_change_control($id)
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");
        $data['permissions'] = $this->Change_control_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;

        if ($data['permissions']->edit_rec === '1') {

            $this->ckeditor->basePath = '../../assets/ckeditor/';
            $this->ckeditor->config['language'] = 'en';
            $this->ckfinder->SetupCKEditor($this->ckeditor, '../../asset/ckfinder/');

            $data['all_users'] = $this->Change_control_model->get_all_user();
            $data['all_departments'] = $this->Change_control_model->get_departments();
            $data['all_impact_changes_all'] = $this->Change_control_model->get_add_impact_of_changes();
            $data['all_impact_changes_master'] = $this->Change_control_model->get_add_impact_of_changes_master();
            $data['all_clients'] = $this->Client_products_model->get_clients();

            $data['change_control_master'] = $this->Change_control_model->get_change_control_master($id);

            $this->layouts->view("ChangeControl/view_change_control", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function add()
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");
        $data['permissions'] = $this->Change_control_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;

        if ($data['permissions']->add_rec === '1') {

            $this->ckeditor->basePath = '../../assets/ckeditor/';
            $this->ckeditor->config['language'] = 'en';
            $this->ckfinder->SetupCKEditor($this->ckeditor, '../../asset/ckfinder/');

            $data['users'] = $this->Change_control_model->get_all_user();
            $data['departments'] = $this->Change_control_model->get_departments();
            $data['impact_changes_all'] = $this->Change_control_model->get_add_impact_of_changes();
            $data['impact_changes_master'] = $this->Change_control_model->get_add_impact_of_changes_master();
            $data['clients'] = $this->Client_products_model->get_clients();


            $year = date("Y");
            $ref_no = $this->Document_records_model->get_ref_num("CC", $is_year = 1);

            $ref_no = $ref_no[0]->total_record + 1;
            $ref_no = sprintf('%04d', $ref_no);
            $data['ref_no'] = "CC/" . $year . "/" . $ref_no;
            $this->layouts->view("ChangeControl/add_change_control", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function print_change_control($id)
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");
        $data['permissions'] = $this->Change_control_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;

        if ($data['permissions']->edit_rec === '1') {

            $this->ckeditor->basePath = '../../assets/ckeditor/';
            $this->ckeditor->config['language'] = 'en';
            $this->ckfinder->SetupCKEditor($this->ckeditor, '../../asset/ckfinder/');

            $data['users'] = $this->Change_control_model->get_all_user();
            $data['all_departments'] = $this->Change_control_model->get_departments();
            $data['all_impact_changes_all'] = $this->Change_control_model->get_add_impact_of_changes();
            $data['all_impact_changes_master'] = $this->Change_control_model->get_add_impact_of_changes_master();
            $data['all_clients'] = $this->Client_products_model->get_clients();

            $data['change_control_master'] = $this->Change_control_model->get_change_control_master($id);

//            $this->layouts->view("ChangeControl/change_control_print_html", array(), $data, false);
//            return;
            $html = $this->load->view('ChangeControl/change_control_print_html', $data, true);
            $target_dir = "uploads/ChangeControl/" . $id;
            if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
            endif;
            $ref_no = $data['change_control_master']->cc_ref_no;
            $ref_no = str_replace("/", "_", $ref_no);
            $file_name = $ref_no . ".pdf";
            $file_name = str_replace(array(" ", "\n", "\t", "\r"), '_', $file_name);

            $file_name = str_replace("_.", ".", $file_name);
            $file_name = str_replace("-", "_", $file_name);

            $target_dir = "/uploads/ChangeControl/" . $id . "/" . $file_name;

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
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function save_change_control()
    {
        $return = array();


        $cc_title = $this->input->post('cc_title');
        $cc_ref_no = $this->input->post('cc_ref_no');
        $classification_type = $this->input->post('classification_type');
        $reason_for_change = $this->input->post('reason_for_change');
        $client_id = 0;
        if ($reason_for_change == 3) {
            $other_change_reason = $this->input->post('other_change_reason');
            $client_id = $this->input->post('client_id');
        } else {
            if ($reason_for_change == 1) {
                $client_id = $this->input->post('client_id');
            }
            $other_change_reason = "";
        }

        $initial_date = date("Y-m-d H:i:s");
        $department = $this->input->post('department');
        $change_owner = 0;
        $implementation_target_date = date("Y-m-d", strtotime($this->input->post('implementation_target_date')));
        $has_stock_reference_no = $this->input->post('stock_reference_no');
        $sys_po_act = $this->input->post('sys_po_act');
        $change_details = $this->input->post('change_details');
        $reason_for_change_details = $this->input->post('reason_for_change_details');
        $has_actions = 0;
        $has_stationery = 0;
//        $change_initiator = $this->input->post('change_initiator');
        $change_initiator = $this->session->userdata('id');
        $intiate_date = date("Y-m-d H:i:s");

        if ($this->input->post('document_type')) {
            $has_stationery = 1;
        }

        if ($this->input->post('action_plan')) {
            $has_actions = 1;
        }

        if ($this->input->post('cc_changes') && (count($this->input->post('cc_changes')) > 0)) {
            $has_changes = 1;
        }

        sleep(2);
        $year = date("Y");
        $ref_no = $this->Document_records_model->get_ref_num("CC", $is_year = 1);
        $ref_no = $ref_no[0]->total_record + 1;
        $ref_no = sprintf('%04d', $ref_no);
        $cc_ref_no = "CC/" . $year . "/" . $ref_no;

        $this->Document_records_model->update_ref_num("CC");

        $change_control_master = array(
            'cc_title' => "$cc_title",
            'cc_ref_no' => "$cc_ref_no",
            'classification_type' => "$classification_type",
            'reason_for_change' => "$reason_for_change",
            'client_id' => "$client_id",
            'other_change_reason' => "$other_change_reason",
            'initial_date' => "$initial_date",
            'department' => "$department",
            'has_stock_reference_no' => "$has_stock_reference_no",
            'sys_po_act' => "$sys_po_act",
            'change_owner' => "$change_owner",
            'implementation_target_date' => "$implementation_target_date",
            'change_details' => "$change_details",
            'reason_for_change_details' => "$reason_for_change_details",
            'has_actions' => "$has_actions",
            'change_initiator' => "$change_initiator",
            'intiate_date' => "$intiate_date",
            'created_at' => date("Y-m-d H:i:s"),
            'created_by' => $this->session->userdata('id'),
        );
//        echo "<pre>" . print_r($change_control_master, true) . "</pre>";
        $this->db->insert('change_control_master', $change_control_master);
        $change_master_id = $this->db->insert_id();
        $changeComment = array(
            'table_name' => 'change_control_master',
            'record_id' => $change_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$cc_ref_no - Created",
            'comment' => "$cc_ref_no - Created",
        );
        $this->Change_control_model->enter_comment($changeComment);
        $return['change_master_id'] = $change_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record added successfully.";
        $return['error'] = "";

        if ($has_stock_reference_no == 1) {
            $test_list = explode(",", $this->input->post('stock_reference_no'));
            $product_list = explode(",", $this->input->post('product_name'));
            $batch_list = explode(",", $this->input->post('batch_no'));
            foreach ($test_list as $testKey => $test) {
                if (trim($test_list[$testKey]) != "") {
                    $refData = array(
                        'cc_master_id' => $change_master_id,
                        'stock_reference_no' => $test_list[$testKey],
                        'product' => $product_list[$testKey],
                        'batch_no' => $batch_list[$testKey],
                        'created_at' => date("Y-m-d H:i:s"),
                        'created_by' => $this->session->userdata('id'),
                    );
                    $this->db->insert('change_control_ref_nos', $refData);

                }
            }
        }
//        $change_master_id = 5;
        if ($has_changes) {
            $others = $this->input->post('other');
            $cc_changes_master = $this->input->post('cc_changes_master');
            $changes = array();
            $old_desc = "";
            $impact_change_master_id = 0;
            $desc = "";
            $change_start = 0;
            foreach ($this->input->post('cc_changes') as $key => $change) {
                $imp_date = "0000-00-00";
                if ($this->input->post('cc_date_' . $change) && $this->input->post('cc_date_' . $change) != "") {
                    $imp_date = date("Y-m-d", strtotime($this->input->post('cc_date_' . $change)));
                }

                $impact_change_master_id = $cc_changes_master[$key];
                if (isset($others[$impact_change_master_id . "-other"])) {
                    $desc = $others[$impact_change_master_id . "-other"];
                }


                $is_checked = 0;
                if ($change != 0) {
                    $is_checked = 1;
                }

                $changes[] = array(
                    'cc_master_id' => $change_master_id,
                    'cc_impact_change_master_id' => $impact_change_master_id,
                    'cc_impact_child_id' => $key,
                    'is_checked' => $is_checked,
                    'text' => $desc,
                    'description' => $desc,
                    'implementation_date' => "$imp_date",
                    'created_at' => date("Y-m-d H:i:s"),
                    'created_by' => $this->session->userdata('id'),
                );

            }
            $this->db->insert_batch('cc_master_changes', $changes);
//            echo "<pre>" . print_r($changes, true) . "</pre>";
        }
        if ($has_stationery) {
            $final_stationery_files_count = 0;
            $stationery_title = $this->input->post('document_type');
            $stationery_comment = $this->input->post('document_comment');
            $stationery_attachment_count = $this->input->post('document_count');
            foreach ($this->input->post('document_type') as $stationerykey => $stationery) {

                $stationeryData = array(
                    'cc_master_id' => $change_master_id,
                    'title' => $stationery_title[$stationerykey],
                    'comment' => $stationery_comment[$stationerykey],
                    'created_at' => date("Y-m-d H:i:s"),
                    'created_by' => $this->session->userdata('id'),
                );
                $this->db->insert('cc_master_stationery', $stationeryData);
                $stationery_id = $this->db->insert_id();;
//                $stationery_id = rand(0, 100);

//                echo "<pre>" . print_r($stationeryData, true) . "</pre>";
                $target_dir = "uploads/ChangeControl/" . $change_master_id . "/stationery_files";
                if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                endif;
                $stationery_attachment_count_file_total = $stationery_attachment_count[$stationerykey];
                for ($i = 0; $i < $stationery_attachment_count_file_total; $i++) {

                    $tmp_nm = $_FILES["document_files"]["tmp_name"][$final_stationery_files_count + $i];
                    $file_nm = basename($_FILES["document_files"]['name'][$final_stationery_files_count + $i]);

                    if ($_FILES["document_files"]["error"][$final_stationery_files_count + $i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

                        $stationery_files_dir = $target_dir . "/" . $stationery_id;
                        if (!is_dir($stationery_files_dir)): mkdir($stationery_files_dir, 0777, true);
                        endif;

                        $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                        $ext = strtolower($ext);
                        $fname = str_replace("." . $ext, "", $file_nm);
                        $fname = $fname . "-" . time() . "." . $ext;
                        $file_nm_upload = $fname;

//                        echo "\n<br /> Stationery File" . ($stationerykey + 1) . $stationery_files_dir_upload = $stationery_files_dir . "/" . $file_nm_upload;
                        $stationery_files_dir_upload = $stationery_files_dir . "/" . $file_nm_upload;
                        if (move_uploaded_file($tmp_nm, $stationery_files_dir_upload)) {
                            $data_files = array(
                                'cc_master_id' => $change_master_id,
                                'name' => $fname,
                                'document_type' => 1, /* stationery */
                                'created_at' => date('Y-m-d'),
                                'stationery_id' => $stationery_id
                            );
//                                echo "<pre>" . print_r($data_files, true);
                            $this->Change_control_model->save_file_upload($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
                if ($stationery_attachment_count[$stationerykey] == 0) {
                    $final_stationery_files_count = $final_stationery_files_count + 1;
                } else {
                    $final_stationery_files_count = $final_stationery_files_count + $stationery_attachment_count_file_total;
                }


            }
        }
        if ($has_actions) {
            $final_action_files_count = 0;
            $action_plan = $this->input->post('action_plan');
            $action_verification_comment = $this->input->post('action_verification_comment');
            $action_owner = $this->input->post('action_owner');
            $due_date = $this->input->post('due_date');
            $change_attachment_count = $this->input->post('change_attachment_count');
            foreach ($this->input->post('action_plan') as $actionkey => $action) {

                $actions = array(
                    'cc_master_id' => $change_master_id,
                    'action_plan' => $action,
                    'action_verification_comment' => "",
                    'action_owner' => $action_owner[$actionkey],
                    'due_date' => date("Y-m-d", strtotime($due_date[$actionkey])),
                    'verified_by' => 0,
                    'verification_date' => "0000-00-00",
                    'created_at' => date("Y-m-d H:i:s"),
                    'created_by' => $this->session->userdata('id'),
                );
                $this->db->insert('cc_master_actions', $actions);
                $actions_id = $this->db->insert_id();;
//                $actions_id = rand(0, 100);
//                echo "<pre>" . print_r($actions, true) . "</pre>";
                $target_dir = "uploads/ChangeControl/" . $change_master_id . "/action_files";
                if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                endif;
                $change_attachment_count_file_total = $change_attachment_count[$actionkey];
                for ($i = 0; $i < $change_attachment_count_file_total; $i++) {

                    $tmp_nm = $_FILES["change_attachment"]["tmp_name"][$final_action_files_count + $i];
                    $file_nm = basename($_FILES["change_attachment"]['name'][$final_action_files_count + $i]);

                    if ($_FILES["change_attachment"]["error"][$final_action_files_count + $i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

                        $action_files_dir = $target_dir . "/" . $actions_id;
                        if (!is_dir($action_files_dir)): mkdir($action_files_dir, 0777, true);
                        endif;

                        $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                        $ext = strtolower($ext);
                        $fname = str_replace("." . $ext, "", $file_nm);
                        $fname = $fname . "-" . time() . "." . $ext;
                        $file_nm_upload = $fname;

//                        echo "\n<br /> Action File" . ($actionkey + 1) . $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                        $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                        if (move_uploaded_file($tmp_nm, $action_files_dir_upload)) {
                            $data_files = array(
                                'cc_master_id' => $change_master_id,
                                'name' => $fname,
                                'document_type' => 2, /* action */
                                'created_at' => date('Y-m-d'),
                                'action_id' => $actions_id
                            );
//                                echo "<pre>" . print_r($data_files, true);
                            $this->Change_control_model->save_file_upload($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
                if ($change_attachment_count[$actionkey] == 0) {
                    $final_action_files_count = $final_action_files_count + 1;
                } else {
                    $final_action_files_count = $final_action_files_count + $change_attachment_count_file_total;
                }


            }
        }
        echo json_encode($return);
    }

    public function edit_change_control($id)
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");
        $data['permissions'] = $this->Change_control_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;

        if ($data['permissions']->edit_rec === '1') {

            $this->ckeditor->basePath = '../../assets/ckeditor/';
            $this->ckeditor->config['language'] = 'en';
            $this->ckfinder->SetupCKEditor($this->ckeditor, '../../asset/ckfinder/');

            $data['all_users'] = $this->Change_control_model->get_all_user();
            $data['all_departments'] = $this->Change_control_model->get_departments();
            $data['all_impact_changes_all'] = $this->Change_control_model->get_add_impact_of_changes();
            $data['all_impact_changes_master'] = $this->Change_control_model->get_add_impact_of_changes_master();
            $data['all_clients'] = $this->Client_products_model->get_clients();

            $data['change_control_master'] = $this->Change_control_model->get_change_control_master($id);

            $this->layouts->view("ChangeControl/edit_change_control", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function update_change_control()
    {

        $return = array();
        $change_master_id = $this->input->post('cc_master_id');
//        $return['change_master_id'] = $change_master_id;
//        $return['status'] = "FALSE";
//        $return['message'] = " <br /> Record Updated successfully.";
//        $return['error'] = "";
//        echo json_encode($return);
//        return;

        $cc_title = $this->input->post('cc_title');
        $cc_ref_no = $this->input->post('cc_ref_no');
        $classification_type = $this->input->post('classification_type');
        $reason_for_change = $this->input->post('reason_for_change');
        $client_id = 0;
        if ($reason_for_change == 3) {
            $other_change_reason = $this->input->post('other_change_reason');
            $client_id = $this->input->post('client_id');
        } else {
            if ($reason_for_change == 1) {
                $client_id = $this->input->post('client_id');
            }
            $other_change_reason = "";
        }

        $initial_date = date("Y-m-d", strtotime($this->input->post('initial_date')));
        $department = $this->input->post('department');
        $change_owner = 0;
        $implementation_target_date = date("Y-m-d", strtotime($this->input->post('implementation_target_date')));
        $has_stock_reference_no = $this->input->post('has_stock_reference_no');
        $sys_po_act = $this->input->post('sys_po_act');
        $change_details = $this->input->post('change_details');
        $reason_for_change_details = $this->input->post('reason_for_change_details');
        $has_actions = 0;
        $has_stationery = 0;
        $change_initiator = $this->input->post('change_initiator');
//        $intiate_date = date("Y-m-d", strtotime($this->input->post('initial_date')));

        if ($this->input->post('document_type')) {
            $has_stationery = 1;
        }

        if ($this->input->post('action_plan')) {
            $has_actions = 1;
        }

        if ($this->input->post('cc_changes') && (count($this->input->post('cc_changes')) > 0)) {
            $has_changes = 1;
        }

        $change_control_master = array(
            'cc_title' => "$cc_title",
            'classification_type' => "$classification_type",
            'reason_for_change' => "$reason_for_change",
            'client_id' => "$client_id",
            'other_change_reason' => "$other_change_reason",
            'department' => "$department",
            'has_stock_reference_no' => "$has_stock_reference_no",
            'sys_po_act' => "$sys_po_act",
            'implementation_target_date' => "$implementation_target_date",
            'change_details' => "$change_details",
            'reason_for_change_details' => "$reason_for_change_details",
            'has_actions' => "$has_actions",
            'updated_at' => date("Y-m-d H:i:s"),
            'updated_by' => $this->session->userdata('id'),
        );
//        echo "<pre>" . print_r($change_control_master, true) . "</pre>";

        $this->db->where('id', $this->input->post('cc_master_id'));
        $this->db->update('change_control_master', $change_control_master);

        $activity = $this->input->post('reviewcomment');
        if ($activity == "") {
            $activity = "updated";
        } else {
            $activity = $activity . " updated";
        }
        $changeComment = array(
            'table_name' => 'change_control_master',
            'record_id' => $change_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$cc_ref_no - " . $activity,
            'comment' => "$cc_ref_no - " . $activity,
        );
        $this->Change_control_model->enter_comment($changeComment);
        $return['change_master_id'] = $change_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record Updated successfully.";
        $return['error'] = "";

        if ($has_stock_reference_no == 1) {

            $old_test_list_ids = $this->input->post('old_testing_ref_id');
            $old_test_list = $this->input->post('old_stock_reference_no');
            $old_product_list = $this->input->post('old_test_product');
            $old_batch_list = $this->input->post('old_testing_batch_no');

            $test_list = explode(",", $this->input->post('stock_reference_no'));
            $product_list = explode(",", $this->input->post('product_name'));
            $batch_list = explode(",", $this->input->post('batch_no'));


            foreach ($test_list as $testKey => $test) {

                if (trim($test_list[$testKey]) != "") {

                    if (in_array(trim($test_list[$testKey]), $old_test_list)) {
                        if (($searcKey = array_search(trim($test_list[$testKey]), $old_test_list)) !== FALSE) {
                            $listId = $old_test_list_ids[$searcKey];

                            $refData = array(
                                'stock_reference_no' => trim($test_list[$testKey]),
                                'product' => trim($product_list[$testKey]),
                                'batch_no' => trim($batch_list[$testKey]),
                                'updated_by' => $this->session->userdata('id'),
                                'updated_at' => date("Y-m-d H:i:s"),
                            );
                            $this->db->where('id', $listId);
                            $this->db->update('change_control_ref_nos', $refData);
                            unset($old_test_list_ids[$searcKey]);
//                            echo "update $test_list[$testKey] where id = $listId";
//                            echo "<pre>" . print_r($refData, true) . "</pre>";
                        }
                    } else {
                        $refData = array(
                            'cc_master_id' => $change_master_id,
                            'stock_reference_no' => trim($test_list[$testKey]),
                            'product' => trim($product_list[$testKey]),
                            'batch_no' => trim($batch_list[$testKey]),
                            'created_by' => $this->session->userdata('id'),
                            'created_at' => date("Y-m-d H:i:s"),
                        );
//                        echo "create new record";
//                        echo "<pre>" . print_r($refData, true) . "</pre>";
                        $this->db->insert('change_control_ref_nos', $refData);
                    }
                }
            }
            if (!empty($old_test_list_ids)) {
                foreach ($old_test_list_ids as $testId) {
//                    echo "delete test..." . $testId;
                    $refData = array(
                        'deleted_by' => $this->session->userdata('id'),
                        'deleted_at' => date("Y-m-d H:i:s"),
                        'is_deleted' => 1,
                    );
                    $this->db->where('id', $testId);
                    $this->db->update('change_control_ref_nos', $refData);
                }
            }
        }
//        $change_master_id = 5;
        if ($has_changes) {
            $others = $this->input->post('other');
            $cc_changes_master = $this->input->post('cc_changes_master');
            $cc_records_ids = $this->input->post('cc_record_id');
            $changes = array();
            $old_desc = "";
            $impact_change_master_id = 0;
            $desc = "";
            $change_start = 0;
            foreach ($this->input->post('cc_changes') as $key => $change) {
                $imp_date = "0000-00-00";
                if ($this->input->post('cc_date_' . $key) && $this->input->post('cc_date_' . $key) != "") {
                    $imp_date = date("Y-m-d", strtotime($this->input->post('cc_date_' . $key)));
                }

                $impact_change_master_id = $cc_changes_master[$key];
                if (isset($others[$impact_change_master_id . "-other"])) {
                    $desc = $others[$impact_change_master_id . "-other"];
                }


                $is_checked = 0;
                if ($change != 0) {
                    $is_checked = 1;
                }
                if ($cc_records_ids[$key] != "") {
                    $changes = array(
                        'cc_master_id' => $change_master_id,
                        'cc_impact_change_master_id' => $impact_change_master_id,
                        'cc_impact_child_id' => $key,
                        'is_checked' => $is_checked,
                        'text' => $desc,
                        'description' => $desc,
                        'implementation_date' => "$imp_date",
                        'updated_by' => $this->session->userdata('id'),
                        'updated_at' => date("Y-m-d H:i:s"),
                    );
                    $this->db->where('id', $cc_records_ids[$key]);
                    $this->db->update('cc_master_changes', $changes);
                } else {
                    $changes = array(
                        'cc_master_id' => $change_master_id,
                        'cc_impact_change_master_id' => $impact_change_master_id,
                        'cc_impact_child_id' => $key,
                        'is_checked' => $is_checked,
                        'text' => $desc,
                        'description' => $desc,
                        'implementation_date' => "$imp_date",
                        'created_at' => date("Y-m-d H:i:s"),
                        'created_by' => $this->session->userdata('id'),
                    );
                    $this->db->insert('cc_master_changes', $changes);
//            echo "<pre>" . print_r($changes, true) . "</pre>";
                }

            }
        }

        if ($has_stationery) {
            $final_stationery_files_count = 0;
            $stationery_title = $this->input->post('document_type');
            $stationery_comment = $this->input->post('document_comment');
            $stationery_attachment_count = $this->input->post('document_count');
            $stationery_record_ids = $this->input->post('document_id');
            foreach ($this->input->post('document_type') as $stationerykey => $stationery) {

                $stationery_id = 0;
                if ($stationery_record_ids[$stationerykey] != 0) {
                    $stationery_id = $stationery_record_ids[$stationerykey];
                    $changes = array(
                        'cc_master_id' => $change_master_id,
                        'title' => $stationery_title[$stationerykey],
                        'comment' => $stationery_comment[$stationerykey],
                        'updated_at' => date("Y-m-d H:i:s"),
                        'updated_by' => $this->session->userdata('id'),
                    );
//                    echo "update stationery record with id $stationery_id";
//                    echo "<pre>" . print_r($changes, true) . "</pre>";
                    $this->db->where('id', $stationery_id);
                    $this->db->update('cc_master_stationery', $changes);
                } else {
                    $stationeryData = array(
                        'cc_master_id' => $change_master_id,
                        'title' => $stationery_title[$stationerykey],
                        'comment' => $stationery_comment[$stationerykey],
                        'created_at' => date("Y-m-d H:i:s"),
                        'created_by' => $this->session->userdata('id'),
                    );
//                    $stationery_id = rand(1, 50);
//                    echo "add stationery record";
//                    echo "<pre>" . print_r($stationeryData, true) . "</pre>";
                    $this->db->insert('cc_master_stationery', $stationeryData);
                    $stationery_id = $this->db->insert_id();;
                }


//                echo "<pre>" . print_r($stationeryData, true) . "</pre>";
                $target_dir = "uploads/ChangeControl/" . $change_master_id . "/stationery_files";
                if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                endif;
                $stationery_attachment_count_file_total = $stationery_attachment_count[$stationerykey];
                for ($i = 0; $i < $stationery_attachment_count_file_total; $i++) {

                    $tmp_nm = $_FILES["document_files"]["tmp_name"][$final_stationery_files_count + $i];
                    $file_nm = basename($_FILES["document_files"]['name'][$final_stationery_files_count + $i]);

                    if ($_FILES["document_files"]["error"][$final_stationery_files_count + $i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

                        $stationery_files_dir = $target_dir . "/" . $stationery_id;
                        if (!is_dir($stationery_files_dir)): mkdir($stationery_files_dir, 0777, true);
                        endif;

                        $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                        $ext = strtolower($ext);
                        $fname = str_replace("." . $ext, "", $file_nm);
                        $fname = $fname . "-" . time() . "." . $ext;
                        $file_nm_upload = $fname;

//                        echo "\n<br /> Stationery File" . ($stationerykey + 1) . $stationery_files_dir_upload = $stationery_files_dir . "/" . $file_nm_upload;
                        $stationery_files_dir_upload = $stationery_files_dir . "/" . $file_nm_upload;
//                        echo "upload new stationery file with stationery id ... $stationery_id";
                        if (move_uploaded_file($tmp_nm, $stationery_files_dir_upload)) {
                            $data_files = array(
                                'cc_master_id' => $change_master_id,
                                'name' => $fname,
                                'document_type' => 1, // stationery
                                'created_at' => date('Y-m-d'),
                                'stationery_id' => $stationery_id
                            );
//                                echo "<pre>" . print_r($data_files, true);
                            $this->Change_control_model->save_file_upload($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
                if ($stationery_attachment_count[$stationerykey] == 0) {
                    $final_stationery_files_count = $final_stationery_files_count + 1;
                } else {
                    $final_stationery_files_count = $final_stationery_files_count + $stationery_attachment_count_file_total;
                }


            }
        }
//        return;
        if ($has_actions) {
            $final_action_files_count = 0;
            $action_plan = $this->input->post('action_plan');
            $action_verification_comment = $this->input->post('action_verification_comment');
            $action_owner = $this->input->post('action_owner');
            $due_date = $this->input->post('due_date');
            $change_attachment_count = $this->input->post('change_attachment_count');
            $action_record_ids = $this->input->post('action_id');
            foreach ($this->input->post('action_plan') as $actionkey => $action) {

                $actions_id = 0;
                if ($action_record_ids[$actionkey] != 0) {
                    $actions_id = $action_record_ids[$actionkey];
                    $changes = array(
                        'cc_master_id' => $change_master_id,
                        'action_plan' => $action,
                        'action_verification_comment' => "",
                        'action_owner' => $action_owner[$actionkey],
                        'due_date' => date("Y-m-d", strtotime($due_date[$actionkey])),
                        'verified_by' => 0,
                        'verification_date' => "0000-00-00",
                        'updated_at' => date("Y-m-d H:i:s"),
                        'updated_by' => $this->session->userdata('id'),
                    );
                    $this->db->where('id', $actions_id);
                    $this->db->update('cc_master_actions', $changes);
                } else {

                    $actions = array(
                        'cc_master_id' => $change_master_id,
                        'action_plan' => $action,
                        'action_verification_comment' => "",
                        'action_owner' => $action_owner[$actionkey],
                        'due_date' => date("Y-m-d", strtotime($due_date[$actionkey])),
                        'verified_by' => 0,
                        'verification_date' => "0000-00-00",
                        'created_at' => date("Y-m-d H:i:s"),
                        'created_by' => $this->session->userdata('id'),
                    );
                    $this->db->insert('cc_master_actions', $actions);
                    $actions_id = $this->db->insert_id();;
                }
//                $actions_id = rand(0, 100);
//                echo "<pre>" . print_r($actions, true) . "</pre>";
                $target_dir = "uploads/ChangeControl/" . $change_master_id . "/action_files";
                if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                endif;
                $change_attachment_count_file_total = $change_attachment_count[$actionkey];
                for ($i = 0; $i < $change_attachment_count_file_total; $i++) {

                    $tmp_nm = $_FILES["change_attachment"]["tmp_name"][$final_action_files_count + $i];
                    $file_nm = basename($_FILES["change_attachment"]['name'][$final_action_files_count + $i]);

                    if ($_FILES["change_attachment"]["error"][$final_action_files_count + $i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

                        $action_files_dir = $target_dir . "/" . $actions_id;
                        if (!is_dir($action_files_dir)): mkdir($action_files_dir, 0777, true);
                        endif;

                        $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                        $ext = strtolower($ext);
                        $fname = str_replace("." . $ext, "", $file_nm);
                        $fname = $fname . "-" . time() . "." . $ext;
                        $file_nm_upload = $fname;

//                        echo "\n<br /> Action File" . ($actionkey + 1) . $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                        $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                        if (move_uploaded_file($tmp_nm, $action_files_dir_upload)) {
                            $data_files = array(
                                'cc_master_id' => $change_master_id,
                                'name' => $fname,
                                'document_type' => 2, /* action */
                                'created_at' => date('Y-m-d'),
                                'action_id' => $actions_id
                            );
//                                echo "<pre>" . print_r($data_files, true);
                            $this->Change_control_model->save_file_upload($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
                if ($change_attachment_count[$actionkey] == 0) {
                    $final_action_files_count = $final_action_files_count + 1;
                } else {
                    $final_action_files_count = $final_action_files_count + $change_attachment_count_file_total;
                }


            }
        }
        echo json_encode($return);
    }

    public function delete_change_control($id)
    {
        return true;
    }

    public function send_for_review()
    {
        $change_master_id = $this->input->post('id');
        $review = $this->input->post('review');
        $cc_ref_no = $this->input->post('ref_no');

        $change_control_master = array(
            'is_in_review' => 1,
            'updated_at' => date("Y-m-d H:i:s"),
            'updated_by' => $this->session->userdata('id'),
        );
        $this->db->where('id', $change_master_id);
        $this->db->update('change_control_master', $change_control_master);

        $changeComment = array(
            'table_name' => 'change_control_master',
            'record_id' => $change_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$cc_ref_no - sent for review",
            'comment' => "$cc_ref_no - $review",
        );
        $this->Change_control_model->enter_comment($changeComment);

    }

    public function send_it_back()
    {

        $change_master_id = $this->input->post('id');
        $review = $this->input->post('review');
        $cc_ref_no = $this->input->post('ref_no');

        $change_control_master = array(
            'is_in_review' => 0,
            'is_in_approval' => 0,
            'is_approved' => 0,

            'updated_at' => date("Y-m-d H:i:s"),
            'updated_by' => $this->session->userdata('id'),
        );
        $this->db->where('id', $change_master_id);
        $this->db->update('change_control_master', $change_control_master);

        $changeComment = array(
            'table_name' => 'change_control_master',
            'record_id' => $change_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$cc_ref_no - sent back for changes",
            'comment' => "$cc_ref_no - $review",
        );
        $this->Change_control_model->enter_comment($changeComment);

    }

    public function send_for_approval()
    {

        $change_master_id = $this->input->post('id');
        $review = $this->input->post('review');
        $cc_ref_no = $this->input->post('ref_no');

        $change_control_master = array(
            'is_in_review' => 0,
            'is_old_reviewed' => 1,
            'is_in_approval' => 1,
            'is_approved' => 0,
            'reviewd_by' => $this->session->userdata('id'),
            'reviewd_date' => date("Y-m-d H:i:s"),
            'updated_at' => date("Y-m-d H:i:s"),
            'updated_by' => $this->session->userdata('id'),
        );
        $this->db->where('id', $change_master_id);
        $this->db->update('change_control_master', $change_control_master);

        $changeComment = array(
            'table_name' => 'change_control_master',
            'record_id' => $change_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$cc_ref_no - sent for approval",
            'comment' => "$cc_ref_no -  $review",
        );
        $this->Change_control_model->enter_comment($changeComment);

    }

    public function approve_change_control()
    {

        $change_master_id = $this->input->post('id');
        $review = $this->input->post('review');
        $cc_ref_no = $this->input->post('ref_no');

        $change_control_master = array(
            'is_in_review' => 0,
            'is_old_reviewed' => 1,
            'is_in_approval' => 0,
            'is_approved' => 1,
            'approved_by' => $this->session->userdata('id'),
            'approval_date' => date("Y-m-d H:i:s"),
            'updated_at' => date("Y-m-d H:i:s"),
            'updated_by' => $this->session->userdata('id'),
        );
        $this->db->where('id', $change_master_id);
        $this->db->update('change_control_master', $change_control_master);

        $changeComment = array(
            'table_name' => 'change_control_master',
            'record_id' => $change_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$cc_ref_no - Approved",
            'comment' => "$cc_ref_no - $review",
        );
        $this->Change_control_model->enter_comment($changeComment);

    }

    public function save_approval_status()
    {


        $change_master_id = $this->input->post('id');
        $change_decision = $this->input->post('change_decision');
        $approval_comment = $this->input->post('approval_comment');
        $final_classification_type = $this->input->post('final_classification_type');
        $cust_notification_req = $this->input->post('cust_notification_req');
        $cust_notification_date = $this->input->post('cust_notification_date');
        $cust_approval_req = $this->input->post('cust_approval_req');
        $cust_approval_date = $this->input->post('cust_approval_date');
        $cc_ref_no = $this->input->post('ref_no');
        $review = $this->input->post('approval_comment');

        $is_closed = 0;
        $closed_by = 0;
        $closed_date = "0000-00-00 00:00:00";
        $close_comment = "";
        if ($change_decision == 0) {
            $is_closed = 1;
            $closed_by = $this->session->userdata('id');
            $closed_date = date("Y-m-d H:i:s");
            $close_comment = $approval_comment;
        }
        if ($cust_notification_req == 1) {
            $cust_notification_date = date("Y-m-d", strtotime($this->input->post('cust_notification_date')));
        } else {
            $cust_notification_date = "0000-00-00";
        }
        if ($cust_approval_req == 1) {
            $cust_approval_date = date("Y-m-d", strtotime($this->input->post('cust_approval_date')));
        } else {
            $cust_approval_date = "0000-00-00";
        }
        $change_control_master = array(
            'change_decision' => $change_decision,
            'approval_comment' => $approval_comment,
            'final_classification_type' => $final_classification_type,
            'cust_notification_req' => $cust_notification_req,
            'cust_notification_date' => $cust_notification_date,
            'cust_approval_req' => $cust_approval_req,
            'cust_approval_date' => $cust_approval_date,
            'is_decision_taken' => 1,
            'is_closed' => $is_closed,
            'closed_by' => $closed_by,
            'closed_date' => $closed_date,
            'close_comment' => $close_comment,
            'change_decision_taken_by' => $this->session->userdata('id'),
            'change_decision_taken_date' => date("Y-m-d H:i:s"),
            'updated_at' => date("Y-m-d H:i:s"),
            'updated_by' => $this->session->userdata('id'),
        );
        $this->db->where('id', $change_master_id);
        $this->db->update('change_control_master', $change_control_master);

        $changeComment = array(
            'table_name' => 'change_control_master',
            'record_id' => $change_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$cc_ref_no - change decision taken",
            'comment' => "$cc_ref_no - $review",
        );
        $this->Change_control_model->enter_comment($changeComment);

        $change_attachment_count_file_total = $this->input->post('cust_notofication_files_count');
        if ($change_attachment_count_file_total > 0) {
            $target_dir = "uploads/ChangeControl/" . $change_master_id . "/customer_files";
            if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
            endif;
            $final_action_files_count = 0;
            for ($i = 0; $i < $change_attachment_count_file_total; $i++) {

                $tmp_nm = $_FILES["cust_notofication_files"]["tmp_name"][$final_action_files_count + $i];
                $file_nm = basename($_FILES["cust_notofication_files"]['name'][$final_action_files_count + $i]);

                if ($_FILES["cust_notofication_files"]["error"][$final_action_files_count + $i] > 0) {
                    $return['status'] = "FALSE";
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

                    $action_files_dir = $target_dir;
                    if (!is_dir($action_files_dir)): mkdir($action_files_dir, 0777, true);
                    endif;

                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

//                        echo "\n<br /> Action File" . ($actionkey + 1) . $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                    $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
//                echo  "upload file $action_files_dir_upload";
                    if (move_uploaded_file($tmp_nm, $action_files_dir_upload)) {
                        $data_files = array(
                            'cc_master_id' => $change_master_id,
                            'name' => $fname,
                            'document_type' => 4,
                            'created_at' => date('Y-m-d'),
                            'action_id' => 0
                        );
//                                echo "<pre>" . print_r($data_files, true);
                        $this->Change_control_model->save_file_upload($data_files);
                    } else {
                        $return['status'] = "FALSE";
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }

        $change_attachment_count_file_total = $this->input->post('cust_approval_files_count');
        if ($change_attachment_count_file_total > 0) {
            $target_dir = "uploads/ChangeControl/" . $change_master_id . "/customer_files";
            if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
            endif;
            $final_action_files_count = 0;
            for ($i = 0; $i < $change_attachment_count_file_total; $i++) {

                $tmp_nm = $_FILES["cust_approval_files"]["tmp_name"][$final_action_files_count + $i];
                $file_nm = basename($_FILES["cust_approval_files"]['name'][$final_action_files_count + $i]);

                if ($_FILES["cust_approval_files"]["error"][$final_action_files_count + $i] > 0) {
                    $return['status'] = "FALSE";
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

                    $action_files_dir = $target_dir;
                    if (!is_dir($action_files_dir)): mkdir($action_files_dir, 0777, true);
                    endif;

                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

//                        echo "\n<br /> Action File" . ($actionkey + 1) . $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                    $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
//                echo  "upload file $action_files_dir_upload";
                    if (move_uploaded_file($tmp_nm, $action_files_dir_upload)) {
                        $data_files = array(
                            'cc_master_id' => $change_master_id,
                            'name' => $fname,
                            'document_type' => 4,
                            'created_at' => date('Y-m-d'),
                            'action_id' => 0
                        );
//                                echo "<pre>" . print_r($data_files, true);
                        $this->Change_control_model->save_file_upload($data_files);
                    } else {
                        $return['status'] = "FALSE";
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }

    }

    public function send_for_closing()
    {
        $change_master_id = $this->input->post('id');
        $cc_ref_no = $this->input->post('ref_no');

        $change_control_master = array(
            'is_in_close' => 1,
            'updated_at' => date("Y-m-d H:i:s"),
            'updated_by' => $this->session->userdata('id'),
        );
        $this->db->where('id', $change_master_id);
        $this->db->update('change_control_master', $change_control_master);
        $changeComment = array(
            'table_name' => 'change_control_master',
            'record_id' => $change_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$cc_ref_no - sent for closer",
            'comment' => "$cc_ref_no - sent for closer",
        );
        $this->Change_control_model->enter_comment($changeComment);
    }

    public function close_change_control()
    {

        $change_master_id = $this->input->post('id');
        $cc_ref_no = $this->input->post('cc_ref_no');
        $close_comment = $this->input->post('close_comment');
        $close_action_complete = $this->input->post('close_action_complete');
        $close_additional_action = $this->input->post('close_additional_action');
        $close_extension = $this->input->post('close_extension');
        $close_effective_review_required = $this->input->post('close_effective_review_required');
        $close_effective_review_date = "0000:00:00";
        if ($close_effective_review_required == 1) {
            $close_effective_review_date = date("Y-m-d H:i:s", strtotime($this->input->post('close_effective_review_date')));
        }


        $closed_by = $this->session->userdata('id');
        $closed_date = date("Y-m-d H:i:s");

        $change_control_master = array(
            'close_action_complete' => $close_action_complete,
            'close_additional_action' => $close_additional_action,
            'close_extension' => $close_extension,
            'close_effective_review_required' => $close_effective_review_required,
            'close_effective_review_date' => $close_effective_review_date,
            'is_in_close' => 0,
            'is_closed' => 1,
            'closed_by' => $closed_by,
            'closed_date' => $closed_date,
            'close_comment' => $close_comment,
            'updated_at' => date("Y-m-d H:i:s"),
            'updated_by' => $this->session->userdata('id'),
        );
//        echo "<pre>" . print_r($change_control_master, true) . "</pre>";
//        exit;
        $this->db->where('id', $change_master_id);
        $this->db->update('change_control_master', $change_control_master);

        $changeComment = array(
            'table_name' => 'change_control_master',
            'record_id' => $change_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$cc_ref_no - change control closed",
            'comment' => "$cc_ref_no - $close_comment",
        );
        $this->Change_control_model->enter_comment($changeComment);


    }

    public function save_close_effective_review()
    {

        $change_master_id = $this->input->post('change_master_id');
        $cc_ref_no = $this->input->post('cc_ref_no');
        $close_effective_review_comment = $this->input->post('close_comment');
        $close_effective_reviewed_by = $this->session->userdata('id');
        $close_effective_reviewed_date = date("Y-m-d H:i:s");

        $return['change_master_id'] = $change_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record Updated successfully.";
        $return['error'] = "";


        $change_control_master = array(
            'close_effective_review_comment' => $close_effective_review_comment,
            'close_effective_reviewed_by' => $close_effective_reviewed_by,
            'close_effective_reviewed_date' => $close_effective_reviewed_date,
            'updated_at' => date("Y-m-d H:i:s"),
            'updated_by' => $this->session->userdata('id'),
        );
//        echo "<pre>" . print_r($change_control_master, true) . "</pre>";
//        exit;
        $this->db->where('id', $change_master_id);
        $this->db->update('change_control_master', $change_control_master);

        $changeComment = array(
            'table_name' => 'change_control_master',
            'record_id' => $change_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$cc_ref_no - effectiveness checked",
            'comment' => "$cc_ref_no - $close_effective_review_comment",
        );
        $this->Change_control_model->enter_comment($changeComment);


        $target_dir = "uploads/ChangeControl/" . $change_master_id . "/effectiveness_files";
        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;
        $final_action_files_count = 0;
        $change_attachment_count_file_total = count($_FILES);
        for ($i = 0; $i < $change_attachment_count_file_total; $i++) {

            $tmp_nm = $_FILES["close_effective_review_docs"]["tmp_name"][$final_action_files_count + $i];
            $file_nm = basename($_FILES["close_effective_review_docs"]['name'][$final_action_files_count + $i]);

            if ($_FILES["close_effective_review_docs"]["error"][$final_action_files_count + $i] > 0) {
                $return['status'] = "FALSE";
                $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
            } else {

                $action_files_dir = $target_dir;
                if (!is_dir($action_files_dir)): mkdir($action_files_dir, 0777, true);
                endif;

                $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                $ext = strtolower($ext);
                $fname = str_replace("." . $ext, "", $file_nm);
                $fname = $fname . "-" . time() . "." . $ext;
                $file_nm_upload = $fname;

//                        echo "\n<br /> Action File" . ($actionkey + 1) . $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
//                echo  "upload file $action_files_dir_upload";
                if (move_uploaded_file($tmp_nm, $action_files_dir_upload)) {
                    $data_files = array(
                        'cc_master_id' => $change_master_id,
                        'name' => $fname,
                        'document_type' => 3,
                        'created_at' => date('Y-m-d'),
                        'action_id' => 0
                    );
//                                echo "<pre>" . print_r($data_files, true);
                    $this->Change_control_model->save_file_upload($data_files);
                } else {
                    $return['status'] = "FALSE";
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                }
            }
        }
        echo json_encode($return);
    }

    public function extend_action_date()
    {

        $actions_id = $this->input->post('action_id');
        $change_master_id = $this->input->post('change_master_id');
        $cc_ref_no = $this->input->post('cc_ref_no');
        $text = $this->input->post('text');
        $plan = $this->input->post('plan');

        $return['change_master_id'] = $change_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record Updated successfully.";
        $return['error'] = "";


        $actionUpdate = array(
            'is_in_extention' => 1,
            'action_verification_comment' => $text,
        );
        $this->db->where('id', $actions_id);
        $this->db->update('cc_master_actions', $actionUpdate);

        $changeComment = array(
            'table_name' => 'change_control_master',
            'record_id' => $change_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$cc_ref_no action $plan extension request sent",
            'comment' => "$cc_ref_no action $plan extension request sent",
        );
        $this->Change_control_model->enter_comment($changeComment);
        $target_dir = "uploads/ChangeControl/" . $change_master_id . "/action_files";
        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;
        $final_action_files_count = 0;
        $change_attachment_count_file_total = count($_FILES);
        for ($i = 0; $i < $change_attachment_count_file_total; $i++) {

            $tmp_nm = $_FILES["change_attachment"]["tmp_name"][$final_action_files_count + $i];
            $file_nm = basename($_FILES["change_attachment"]['name'][$final_action_files_count + $i]);

            if ($_FILES["change_attachment"]["error"][$final_action_files_count + $i] > 0) {
                $return['status'] = "FALSE";
                $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
            } else {

                $action_files_dir = $target_dir . "/" . $actions_id;
                if (!is_dir($action_files_dir)): mkdir($action_files_dir, 0777, true);
                endif;

                $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                $ext = strtolower($ext);
                $fname = str_replace("." . $ext, "", $file_nm);
                $fname = $fname . "-" . time() . "." . $ext;
                $file_nm_upload = $fname;

//                        echo "\n<br /> Action File" . ($actionkey + 1) . $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
//                echo  "upload file $action_files_dir_upload";
                if (move_uploaded_file($tmp_nm, $action_files_dir_upload)) {
                    $data_files = array(
                        'cc_master_id' => $change_master_id,
                        'name' => $fname,
                        'document_type' => 2,
                        'created_at' => date('Y-m-d'),
                        'action_id' => $actions_id
                    );
//                                echo "<pre>" . print_r($data_files, true);
                    $this->Change_control_model->save_file_upload($data_files);
                } else {
                    $return['status'] = "FALSE";
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                }
            }
        }
        echo json_encode($return);
    }

    public function approve_extension()
    {


        $approve_date = date("Y-m-d", strtotime($this->input->post('approve_date')));

        $actions_id = $this->input->post('action_id');
        $change_master_id = $this->input->post('change_master_id');
        $cc_ref_no = $this->input->post('cc_ref_no');
        $text = $this->input->post('text');
        $plan = $this->input->post('plan');

        $return['change_master_id'] = $change_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record Updated successfully.";
        $return['error'] = "";


        $actionUpdate = array(
            'is_in_extention' => 0,
            'is_extended' => 1,
            'exntended_date' => $approve_date,
        );
        $this->db->where('id', $actions_id);
        $this->db->update('cc_master_actions', $actionUpdate);

        $changeComment = array(
            'table_name' => 'change_control_master',
            'record_id' => $change_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$cc_ref_no - $plan date extension approved",
            'comment' => "$cc_ref_no - $plan date extension approved",
        );
        $this->Change_control_model->enter_comment($changeComment);


        echo json_encode($return);
    }

    public function close_change_action()
    {

        $actions_id = $this->input->post('action_id');
        $change_master_id = $this->input->post('change_master_id');
        $cc_ref_no = $this->input->post('cc_ref_no');
        $text = $this->input->post('text');
        $plan = $this->input->post('plan');

        $return['change_master_id'] = $change_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record Updated successfully.";
        $return['error'] = "";


        $actionUpdate = array(
            'action_verification_comment' => $text,
            'is_verified' => 1,
            'verified_by' => $this->session->userdata('id'),
            'verification_date' => date("Y-m-d H:i:s")
        );
        $this->db->where('id', $actions_id);
        $this->db->update('cc_master_actions', $actionUpdate);
        $changeComment = array(
            'table_name' => 'change_control_master',
            'record_id' => $change_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$cc_ref_no - action $plan closed",
            'comment' => "$cc_ref_no - action $plan closed",
        );
        $this->Change_control_model->enter_comment($changeComment);
        $this->db->select('*');
        $this->db->from('cc_master_actions');
        $this->db->where('cc_master_id', $change_master_id);
        $this->db->where('is_delete', 0);
        $this->db->where('is_verified', '0');
        $masterRes = $this->db->get();
        if (empty($masterRes->result_array())) {


            $change_control_master = array(
                'is_in_close' => 1,
                'updated_at' => date("Y-m-d H:i:s"),
                'updated_by' => $this->session->userdata('id'),
            );
            $this->db->where('id', $change_master_id);
            $this->db->update('change_control_master', $change_control_master);
            $changeComment = array(
                'table_name' => 'change_control_master',
                'record_id' => $change_master_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => "$cc_ref_no - sent for close",
                'comment' => "$cc_ref_no - sent for close",
            );
            $this->Change_control_model->enter_comment($changeComment);
        }


        $target_dir = "uploads/ChangeControl/" . $change_master_id . "/action_files";
        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;
        $final_action_files_count = 0;
        $change_attachment_count_file_total = count($_FILES);
        for ($i = 0; $i < $change_attachment_count_file_total; $i++) {

            $tmp_nm = $_FILES["change_attachment"]["tmp_name"][$final_action_files_count + $i];
            $file_nm = basename($_FILES["change_attachment"]['name'][$final_action_files_count + $i]);

            if ($_FILES["change_attachment"]["error"][$final_action_files_count + $i] > 0) {
                $return['status'] = "FALSE";
                $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
            } else {

                $action_files_dir = $target_dir . "/" . $actions_id;
                if (!is_dir($action_files_dir)): mkdir($action_files_dir, 0777, true);
                endif;

                $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                $ext = strtolower($ext);
                $fname = str_replace("." . $ext, "", $file_nm);
                $fname = $fname . "-" . time() . "." . $ext;
                $file_nm_upload = $fname;

//                        echo "\n<br /> Action File" . ($actionkey + 1) . $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
//                echo  "upload file $action_files_dir_upload";
                if (move_uploaded_file($tmp_nm, $action_files_dir_upload)) {
                    $data_files = array(
                        'cc_master_id' => $change_master_id,
                        'name' => $fname,
                        'document_type' => 2,
                        'created_at' => date('Y-m-d'),
                        'action_id' => $actions_id
                    );
//                                echo "<pre>" . print_r($data_files, true);
                    $this->Change_control_model->save_file_upload($data_files);
                } else {
                    $return['status'] = "FALSE";
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                }
            }
        }
        echo json_encode($return);
    }






    public function get_review()
    {
        $id = $this->input->post('id');
        $table = 'change_control_master';
        $user_id = $this->input->post('user_id');
        $data = $this->Change_control_model->get_review($id, $table);
        echo json_encode($data);
    }

    function remove_single_stationery()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $master_id = $this->input->post('master_id');
        $data = $this->Change_control_model->remove_single_stationery($id, $name, $master_id);
        echo json_encode($data);
    }

    function remove_main_stationery()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $master_id = $this->input->post('master_id');
        $data = $this->Change_control_model->remove_main_stationery($id, $name, $master_id);
        echo json_encode($data);
    }

    function remove_single_action()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $master_id = $this->input->post('master_id');
        $data = $this->Change_control_model->remove_single_action($id, $name, $master_id);
        echo json_encode($data);
    }

    function remove_main_action()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $master_id = $this->input->post('master_id');
        $data = $this->Change_control_model->remove_main_action($id, $name, $master_id);
        echo json_encode($data);
    }

}