<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Stability_product extends Secure_area
{

    function __construct()
    {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        $this->load->model('Stability_model');

        $this->layouts->set_title(PRODUCT_NAME ." Management:Stability");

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
        $data['stability_product'] = $this->Dashbord->count_arc_product();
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
            ->add_include_css("css/datatable/buttons.bootstrap.min.css");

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

        $data['permissions'] = $this->Stability_model->get_permissions($this->session->userdata('id'));
//        $data['stability'] = $this->Stability_model->get_info();
        $data['client_speci'] = $this->Stability_model->get_client_speci();

//        $this->output->enable_profiler(TRUE);
        $this->update_stability_complete();
        $this->layouts->view("Stability/stability_view", array(), $data, true);
    }

    public function add()
    {
        $data = $this->drop_downs();
        $data['locations'] = $this->Stability_model->get_locations();
        $data['client_product_id'] = '';

        $data['arc_ref_count'] = $this->Stability_model->get_arc_ref_no();
        $data['edit_stability'] = array();
        $data['permissions'] = $this->Stability_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_rec === '1') {
            $this->layouts->view("Stability/stability_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function view($id)
    {
        $data = $this->drop_downs();
        $data['locations'] = $this->Stability_model->get_locations();
        $data['client_product_id'] = '';

        $data['edit_stability'] = $this->Stability_model->get_stability_rec($id);

        $get_initial_client_product = $data['edit_stability'][0]->material_type_id;
        $get_initial_client_id = $data['edit_stability'][0]->client_id;
        $data['client_products'] = $this->Testing_tracker_model->get_client_products($get_initial_client_product, $get_initial_client_id);
        $client_product_id = $data['edit_stability'][0]->client_product_id;
        $data['specification_versions'] = $this->Testing_tracker_model->get_specification_version($client_product_id);


        $data['stability_transaction'] = $this->Stability_model->get_all_stability_transactions($id);

        $data['stability_documents'] = $this->Stability_model->get_stability_documents($id);


        $data['permissions'] = $this->Stability_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->view_rec === '1') {
            $this->layouts->view("Stability/stability_info", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function stabilit_print($id)
    {
        $data = $this->drop_downs();
        $data['locations'] = $this->Stability_model->get_locations();
        $data['client_product_id'] = '';

        $data['edit_stability'] = $this->Stability_model->get_stability_rec($id);

        $get_initial_client_product = $data['edit_stability'][0]->material_type_id;
        $get_initial_client_id = $data['edit_stability'][0]->client_id;
        $data['client_products'] = $this->Testing_tracker_model->get_client_products($get_initial_client_product, $get_initial_client_id);
        $client_product_id = $data['edit_stability'][0]->client_product_id;
        $data['specification_versions'] = $this->Testing_tracker_model->get_specification_version($client_product_id);


        $data['stability_transaction'] = $this->Stability_model->get_all_stability_transactions($id);

        $data['stability_documents'] = $this->Stability_model->get_stability_documents($id);


        $data['permissions'] = $this->Stability_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_rec === '1') {
            $this->layouts->view("Stability/stability_print", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function edit($id)
    {
        $data = $this->drop_downs();
        $data['locations'] = $this->Stability_model->get_locations();
        $data['client_product_id'] = '';

        $data['edit_stability'] = $this->Stability_model->get_stability_rec($id);

        $get_initial_client_product = $data['edit_stability'][0]->material_type_id;
        $get_initial_client_id = $data['edit_stability'][0]->client_id;
        $data['client_products'] = $this->Testing_tracker_model->get_client_products($get_initial_client_product, $get_initial_client_id);
        $client_product_id = $data['edit_stability'][0]->client_product_id;
        $data['specification_versions'] = $this->Testing_tracker_model->get_specification_version($client_product_id);


        $data['stability_transaction'] = $this->Stability_model->get_all_stability_transactions($id);;
        $data['stability_documents'] = $this->Stability_model->get_stability_documents($id);;

        $data['permissions'] = $this->Stability_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_rec === '1') {
            $this->layouts->view("Stability/stability_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function move_to_testing_tracker()
    {
        $id = $this->input->post('id');
        $transaction = $this->Stability_model->get_stability_transaction($id);
        if (!empty($transaction)) {
//            echo print_r($transaction[0], true);

            $transaction = $transaction[0];

            $output = (array)$transaction;
            $prefix = "";
            if ($output['material_type_id'] == 1) {
                $prefix = "G";
            } else if ($output['material_type_id'] == 2) {
                $prefix = "F";
            } else if ($output['material_type_id'] == 8) {
                $prefix = "CD";
            }

            $last_number = $this->Stability_model->get_material_arc_ref_no($prefix);
            $last_number = str_pad($last_number, 5, '0', STR_PAD_LEFT);
            $arc_ref_no = date('y') . $prefix . $last_number;


            $ins_data = array(
                'date' => date('Y-m-d'),
                'material_type_id' => (int)trim($output['material_type_id']),
                'client_product_id' => (int)trim($output['client_product_id']),
                'version' => (int)trim($output['version']),
                'arc_ref' => $arc_ref_no,
                'material_desc' => trim($output['material_desc']),
                'add_note' => ".",
                'batch_no' => trim($output['batch_no']),
                'expiry_date' => trim($output['expiry_date']),
                'client_id' => (int)trim($output['client_id']),
                'qty' => (int)trim($output['qty']),
                'packsize' => trim($output['packsize']),
                'unit_master_id' => '0',
                'location_id' => (int)trim($output['location_id']),
                'status_master_id' => 1,
                'plan_master_id' => 2,
                'is_microtest' => 'No',
                'target_date' => date('Y-m-d', strtotime("+" . 7 . " days", strtotime(date('Y-m-d')))),
                'analysis_start_date' => "",
                'analysis_end_date' => '',
                'taken_analysis_days' => 0,
                'coa_sent_date' => '',
                'close_out_days' => 0,
                'comment' => '',
                'user_id' => $this->session->userdata('id'),
                'created_by' => $this->session->userdata('id'),
                'created' => date('Y-m-d H:i:s')
            );
//            echo "<pre>" . print_r($ins_data);
            $this->db->insert('arc_inventories', $ins_data);
            $last_id = $this->db->insert_id();

            /* added by vipul on 01-01-2023*/
            $referenceData = $this->pdf_model->get_ref((int)trim($output['client_product_id']), (int)trim($output['client_id']));
            if ($referenceData) {
                $clientIDNumber = (int)trim($output['client_id']);
                $clientInfo = $this->pdf_model->get_clients($clientIDNumber);
                $referenceData = $referenceData[0];

                $clientInfoName = "";
                $clientInfoAddress = "";
                foreach ($clientInfo as $c) {
                    $clientInfoName = $c->name;
                    $clientInfoAddress = $c->address . ' ' . $c->address_2 . '<br>' . $c->address_3;
                }
                $coa_ref_no = array(
                    'ref_no' => $last_id,
                    'arc_ref_no' => $arc_ref_no,
                    'record_type' => 1,
                    'client_specific_reference_no' => $referenceData->client_specific_reference_no,
                    'arc_specific_reference_no' => $referenceData->arc_specific_reference_no,
                    'arc_method_reference_no' => $referenceData->arc_method_reference_no,
                    'client_method_reference_no' => $referenceData->client_method_reference_no,
                    'client_name' => $clientInfoName,
                    'client_address' => $clientInfoAddress,
                );
                $this->db->insert('coa_ref_no', $coa_ref_no);
            }

            $update_array = array(
                'is_moved' => 1,
                'moved_ref_id' => $last_id,
                'moved_location' => $arc_ref_no,
                'moved_date' => date('Y-m-d'),
            );
            $this->db->where('id', $id);
            $this->db->update('stability_tranactions', $update_array);

            $comment = array(
                'table_name' => 'testing_tracker_master',
                'record_id' => $last_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => trim($arc_ref_no . " created from stability " . $output['arc_ref']),
                'created' => date('Y-m-d H:i:s')
            );
            $this->Stability_model->enter_comment($comment);

            $year = date("Y");
            $data = array(
                "material_type_id" => $prefix,
                "year" => $year,
                "used_for" => 'Client Product',
            );
            $sql = $this->db->insert_string('material_type_records', $data) . ' ON DUPLICATE KEY UPDATE total_record = total_record + 1';
            $this->db->query($sql);


            $all_users = $this->Users_model->get_all_user();
            // roles : 1. Administration, 2. QA
            //$all_users = $this->Users_model->get_user_by_role(2);


            foreach ($all_users as $user) {
                if ($user->id != $this->session->userdata('id')) {
                    $notification[] = array(
                        'record_id' => $last_id,
                        'ref_number' => trim($output['arc_ref']),
                        'user_id' => $user->id,
                        'module_id' => 'testing_tracker',
                        'action_type' => 'add',
                        'added_by' => $this->session->userdata('id'),
                        'is_read' => '0',
                    );
                }
            }
            if (count($notification) > 0) {
                $this->Dashbord->add_notification($notification);
            }

            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'error'));
        }
    }

    function insert()
    {
        $allpost = $this->input->post();
//        echo '<pre>';
//        print_r($allpost);
//        print_r($_FILES);
//        echo '</pre>';
//        parse_str($allpost, $output);

        $master_data = array(
            'stability_date' => date('Y-m-d', strtotime($this->input->post('stability_date'))),
            'initial_start_date' => date('Y-m-d', strtotime($this->input->post('initial_start_date'))),
            'stability_length' => $this->input->post('stability_length'),
            'material_type_id' => $this->input->post('material_type_id'),
            'client_id' => $this->input->post('client_id'),
            'client_product_id' => $this->input->post('client_product_id'),
            'arc_ref' => $this->input->post('arc_ref'),
            'version' => $this->input->post('specification_version'),
            'material_desc' => $this->input->post('description'),
            'stability_reference' => $this->input->post('stability_reference'),
            'batch_no' => $this->input->post('batch_no'),
            'expiry_date' => $this->input->post('expiry_date'),
            'qty' => $this->input->post('qty'),
            'menu_date' => $this->input->post('menu_date'),
            'packsize' => $this->input->post('packsize'),
            'packtype' => $this->input->post('packtype'),
            'unit_master_id' => $this->input->post('unit_master_id'),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('id'),
        );

//        echo "<pre>" . print_r($master_data, true);
        $master_id = $this->Stability_model->add_stability_matser($master_data);

        $return['stability_master_id'] = $master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Recored updated successfully.";
        $return['error'] = "";

        $comment = array(
            'table_name' => 'stability_inventories',
            'record_id' => $master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $this->input->post('arc_ref') . ' created.',
            'created' => date('Y-m-d H:i:s')
        );
        $this->Stability_model->enter_comment($comment);

        for ($rec = 0; $rec < count($this->input->post('storage_condition')); $rec++) {
            $transaction_data = array(
                'stability_id' => $master_id,
                'storage_condition' => $this->input->post('storage_condition')[$rec],
                'no_of_sample' => $this->input->post('no_of_sample')[$rec],
                'schedule_pull_frequency' => $this->input->post('schedule_pull_frequency')[$rec],
                'next_pull_date' => date('Y-m-d', strtotime($this->input->post('next_pull_date')[$rec])),
                'location_id' => $this->input->post('location_id')[$rec],
                'pull_days' => $this->input->post('pull_days')[$rec],
                'pull_start_date' => date('Y-m-d', strtotime($this->input->post('pull_start_date')[$rec])),
                'pull_end_date' => date('Y-m-d', strtotime($this->input->post('pull_end_date')[$rec])),
                'test_before_days' => $this->input->post('test_before_days')[$rec],
                'test_end_date' => date('Y-m-d', strtotime($this->input->post('test_end_date')[$rec])),
                'balance_qty' => $this->input->post('balance_qty')[$rec],
                'analysis_type' => $this->input->post('analysis_type')[$rec],
            );
//            echo "<pre>" . print_r($transaction_data, true);
            $this->Stability_model->add_stability_transaction($transaction_data);
        }

        $stability_protocol_file = "uploads/Stability/" . $master_id . "/stability_protocol_file/";
        if (isset($_FILES['stability_protocol_file'])) {


            foreach ($_FILES['stability_protocol_file']['tmp_name'] as $key => $tmp_name) {


                $tmp_nm = $_FILES["stability_protocol_file"]["tmp_name"][$key];
                $file_nm = basename($_FILES["stability_protocol_file"]['name'][$key]);
                if ($_FILES["stability_protocol_file"]["error"][$key] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {
                    $stability_protocol_file1 = $stability_protocol_file . "/" . $master_id;
                    if (!is_dir($stability_protocol_file1)): mkdir($stability_protocol_file1, 0777, true);
                    endif;


                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $stability_reference_dir_upload = $stability_protocol_file1 . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $stability_reference_dir_upload)) {
                        $data_files = array(
                            'ref_id' => $master_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => '11',
                            'sub_type' => 'stability_protocol_file'
                        );
//                        echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }

        echo json_encode($return);
    }

    function update()
    {
//        $allpost = $this->input->post();
//        echo '<pre>';
//        print_r($allpost);
//        print_r($_FILES);
//        echo '</pre>';

//        parse_str($allpost, $output);

        $stabilit_master_id = $this->input->post('stability_master_id');
        $master_data = array(
            'stability_date' => date('Y-m-d', strtotime($this->input->post('stability_date'))),
            'initial_start_date' => date('Y-m-d', strtotime($this->input->post('initial_start_date'))),
            'stability_length' => $this->input->post('stability_length'),
            'material_type_id' => $this->input->post('material_type_id'),
            'client_id' => $this->input->post('client_id'),
            'client_product_id' => $this->input->post('client_product_id'),
            'arc_ref' => $this->input->post('arc_ref'),
            'version' => $this->input->post('specification_version'),
            'material_desc' => $this->input->post('description'),
            'stability_reference' => $this->input->post('stability_reference'),
            'batch_no' => $this->input->post('batch_no'),
            'expiry_date' => $this->input->post('expiry_date'),
            'qty' => $this->input->post('qty'),
            'menu_date' => $this->input->post('menu_date'),
            'packsize' => $this->input->post('packsize'),
            'packtype' => $this->input->post('packtype'),
            'unit_master_id' => $this->input->post('unit_master_id'),
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->session->userdata('id'),
        );
        $this->db->where('id', $stabilit_master_id);
        $this->db->update('stability_master', $master_data);


        $return['stability_master_id'] = $stabilit_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Recored updated successfully.";
        $return['error'] = "";

        $comment = array(
            'table_name' => 'stability_inventories',
            'record_id' => $stabilit_master_id,
            'user_id' => $this->session->userdata('id'),
            'comment' => $this->input->post('review'),
            'activity' => $this->input->post('arc_ref') . ' updated.',
            'created' => date('Y-m-d H:i:s')
        );
        $this->Stability_model->enter_comment($comment);

        $stability_protocol_file = "uploads/Stability/" . $stabilit_master_id . "/stability_protocol_file/";
        if (isset($_FILES['stability_protocol_file'])) {


            foreach ($_FILES['stability_protocol_file']['tmp_name'] as $key => $tmp_name) {


                $tmp_nm = $_FILES["stability_protocol_file"]["tmp_name"][$key];
                $file_nm = basename($_FILES["stability_protocol_file"]['name'][$key]);
                if ($_FILES["stability_protocol_file"]["error"][$key] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {
                    $stability_protocol_file1 = $stability_protocol_file . "/" . $stabilit_master_id;
                    if (!is_dir($stability_protocol_file1)): mkdir($stability_protocol_file1, 0777, true);
                    endif;


                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $stability_reference_dir_upload = $stability_protocol_file1 . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $stability_reference_dir_upload)) {
                        $data_files = array(
                            'ref_id' => $stabilit_master_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => '11',
                            'sub_type' => 'stability_protocol_file'
                        );
//                        echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }


        for ($rec = 0; $rec < count($this->input->post('storage_condition')); $rec++) {

            $stability_tranaction_id = $this->input->post('stability_transaction_id')[$rec];
            if ($stability_tranaction_id != 0) {
                $transaction_data = array(
                    'stability_id' => $stabilit_master_id,
                    'storage_condition' => $this->input->post('storage_condition')[$rec],
                    'no_of_sample' => $this->input->post('no_of_sample')[$rec],
                    'schedule_pull_frequency' => $this->input->post('schedule_pull_frequency')[$rec],
                    'next_pull_date' => date('Y-m-d', strtotime($this->input->post('next_pull_date')[$rec])),
                    'location_id' => $this->input->post('location_id')[$rec],
                    'pull_days' => $this->input->post('pull_days')[$rec],
                    'pull_start_date' => date('Y-m-d', strtotime($this->input->post('pull_start_date')[$rec])),
                    'pull_end_date' => date('Y-m-d', strtotime($this->input->post('pull_end_date')[$rec])),
                    'test_before_days' => $this->input->post('test_before_days')[$rec],
                    'test_end_date' => date('Y-m-d', strtotime($this->input->post('test_end_date')[$rec])),
                    'balance_qty' => $this->input->post('balance_qty')[$rec],
                    'analysis_type' => $this->input->post('analysis_type')[$rec],
                );
//            echo "<pre>" . print_r($transaction_data, true);
                $this->db->where('id', $stability_tranaction_id);
                $this->db->update('stability_tranactions', $transaction_data);
            } else {
                $transaction_data = array(
                    'stability_id' => $stabilit_master_id,
                    'storage_condition' => $this->input->post('storage_condition')[$rec],
                    'no_of_sample' => $this->input->post('no_of_sample')[$rec],
                    'schedule_pull_frequency' => $this->input->post('schedule_pull_frequency')[$rec],
                    'next_pull_date' => date('Y-m-d', strtotime($this->input->post('next_pull_date')[$rec])),
                    'location_id' => $this->input->post('location_id')[$rec],
                    'pull_days' => $this->input->post('pull_days')[$rec],
                    'pull_start_date' => date('Y-m-d', strtotime($this->input->post('pull_start_date')[$rec])),
                    'pull_end_date' => date('Y-m-d', strtotime($this->input->post('pull_end_date')[$rec])),
                    'test_before_days' => $this->input->post('test_before_days')[$rec],
                    'test_end_date' => date('Y-m-d', strtotime($this->input->post('test_end_date')[$rec])),
                    'balance_qty' => $this->input->post('balance_qty')[$rec],
                    'analysis_type' => $this->input->post('analysis_type')[$rec],
                );
//            echo "<pre>" . print_r($transaction_data, true);
                $this->Stability_model->add_stability_transaction($transaction_data);
            }
        }

        echo json_encode($return);
    }

    function pull_stability()
    {
        $allpost = $this->input->post();
//        echo '<pre>';
//        print_r($allpost);
//        print_r($_FILES);
//        echo '</pre>';
//        parse_str($allpost, $output);

        $this->db->trans_start();

        $this->db->set('is_moved', 1);
        $this->db->set('moved_location', $this->input->post('moved_location'));
        $this->db->set('moved_date', date('Y-m-d', strtotime($this->input->post('moved_date'))));
        $this->db->where('id', $this->input->post('moved_transaction_id'));

//        $update_array = array(
//            'is_moved' => 1,
//            'moved_location' => $this->input->post('moved_location'),
//            'moved_date' => date('Y-m-d', strtotime($this->input->post('moved_date'))),
//        );

        $this->db->update('stability_tranactions');
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {


            echo json_encode(array('status' => 'error'));
        } else {
            echo json_encode(array('status' => 'success'));
        }
    }

    function update_stability_complete()
    {
        $this->db->select('*');
        $this->db->from('stability_master');
        $this->db->where('is_delete', 0);
//        $this->db->where('is_completed', 0);

        $data = $this->db->get();
        foreach ($data->result() as $key => $rec) {

            $this->db->select('*');
            $this->db->from('stability_tranactions');
            $this->db->where('is_delete', 0);
            $this->db->where('is_moved', 0);
            $this->db->where('stability_id', $rec->id);
            $child_data = $this->db->get()->result();

            if (!empty($child_data)) {
//                echo "Pending..." . $rec->id . "...." . $rec->updated_at . "...." . $rec->updated_by . "...." . $rec->arc_ref . "...0 <br />";
            } else {
                if ($rec->is_completed == 1) {
//                    echo "Completed...<b style='font-size: 25px;'>" . $rec->id . "</b>...." . $rec->updated_at . "...." . $rec->updated_by . "...." . $rec->arc_ref . "...1 <br />";
                } else {
//                    echo "Getting Updated...<b style='font-size: 25px;'>" . $rec->id . "</b>...." . $rec->updated_at . "...." . $rec->updated_by . "...." . $rec->arc_ref . "...0 <br />";
                    $update_data = array(
                        'is_completed' => 1,
                        'updated_by' => $rec->created_by,
                        'updated_at' => date('Y-m-d H:i:s', strtotime($rec->updated_at))
                    );
//                echo "<pre>".print_r($update_data,true)."</pre>";
                    $this->db->where('id', $rec->id);
                    $this->db->update('stability_master', $update_data);
                }
            }
        }
    }

    function delete()
    {
        $id = $this->input->post('id');
        $location_id = $this->input->post('location_id');
        $arc_ref = $this->input->post('arc_ref');
        $data = array('is_delete' => '1', 'updated_by' => $this->session->userdata('id'), 'updated_at' => date('Y-m-d H:i:s'));
        $location = array('is_occupied' => '0');
        $comment = array(
            'table_name' => 'stability_inventories',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $arc_ref . ' deleted.',
            'created' => date('Y-m-d H:i:s')
        );
        $this->Stability_model->enter_comment($comment);
        $this->Stability_model->delete_testing($id, $data, $location_id, $location);
    }

    public function get_data()
    {

        echo $this->Stability_model->get_data();
    }

    public function get_review()
    {
        $id = $this->input->post('id');
        $table = 'stability_inventories';
        $user_id = $this->input->post('user_id');
        $data = $this->Document_records_model->get_review($id, $table);
        echo json_encode($data);
    }

    public function add_monts($date_str, $months)
    {
        $date = new DateTime($date_str);
        $start_day = $date->format('j');

        $date->modify("+{$months} month");
        $end_day = $date->format('j');

        if ($start_day != $end_day)
            $date->modify('last day of last month');

        return $date->format('d-M-Y');
    }

    public function add_stabilit_transaction_html()
    {

        $allpost = $this->input->post();
//        echo '<pre>';
//        print_r($allpost);
//        echo '</pre>';
        $storage_codition_val = $this->input->post('storage_codition_val');
        $storage_codition = $this->input->post('storage_codition');
        $no_of_sample = $this->input->post('no_of_sample');
        $schedule_pull_frequency = $this->input->post('schedule_pull_frequency');
        $start_date = $this->input->post('start_date');

        $storage_location_val = $this->input->post('storage_location_val');
        $storage_location = $this->input->post('storage_location');

        $pull_days = $this->input->post('pull_days');
        $tested_days = $this->input->post('tested_days');

        $balance_qty = $this->input->post('balance_qty');
        $is_edit = $this->input->post('is_edit');

        $analysis_type = $this->input->post('analysis_type');
        $analysis_type_val = $this->input->post('analysis_type_val');


        $start_date = $start_date;
        $next_pull_date = $this->add_monts($start_date, $schedule_pull_frequency);
        $next_pull_date = date('d-M-Y', strtotime($next_pull_date));
        $pull_start_date = date('d-M-Y', strtotime("-" . $pull_days . " days", strtotime($next_pull_date)));
        $pull_end_date = date('d-M-Y', strtotime("+" . $pull_days . " days", strtotime($next_pull_date)));

        $test_end_date = date('d-M-Y', strtotime("+" . $tested_days . " days", strtotime($next_pull_date)));


        $but_disabled = " disabled ";
        $today = date('Y-m-d');
        if (($today >= $pull_start_date && $today <= $pull_end_date) || ($today >= $pull_end_date && $today <= $test_end_date)) {
            $but_disabled = "";
        }
        $stability_transaction_id = $this->input->post('stability_transaction_id');


        $markup = "<tr>";
        $markup .= "<td><input type='hidden' style='width: 25%;' readonly name='storage_condition[]' class='storage_condition' value='" . $storage_codition_val . "'>" . $storage_codition;
        $markup .= "<input type='hidden'  name='stability_transaction_id[]' class='stability_transaction_id' value='" . $stability_transaction_id . "' />";
        $markup .= "</td>";

        $markup .= "<td><input type='text' style='width: 25%;' readonly name='no_of_sample[]'  class='no_of_sample' value='" . $no_of_sample . "' ></td>";
        $markup .= "<td><input type='text' style='width: 25%;' readonly name='schedule_pull_frequency[]' class='schedule_pull_frequency' value='" . $schedule_pull_frequency . "' ></td>";
        $markup .= "<td><input type='text' style='width: 80%;' readonly name='next_pull_date[]' class='next_pull_date' value='" . $next_pull_date . "' ></td>";
        $markup .= "<td><input type='hidden' style='width: 25%;' readonly name='location_id[]' class='location_id'  value='" . $storage_location_val . "' >" . $storage_location . "</td>";
        $markup .= "<td>";
        $markup .= "<input type='hidden' style='width: 25%;' readonly name='pull_days[]' class='pull_days' value='" . $pull_days . "'>";
        $markup .= "<input type='text' style='width: 80%;' readonly name='pull_start_date[]' class='pull_start_date' value='" . $pull_start_date . "'>";
        $markup .= "<input type='text' style='width: 80%;' readonly name='pull_end_date[]' class='pull_end_date' value='" . $pull_end_date . "'>";
        $markup .= "</td>";
        $markup .= "<td>";
        $markup .= "<input type='hidden' style='width: 25%;' readonly name='test_before_days[]' class='test_before_days' value='" . $tested_days . "'>";
        $markup .= "<input type='text' style='width: 80%;' readonly name='test_end_date[]' class='test_end_date' value='" . $test_end_date . "'>";
        $markup .= "</td>";


        $markup .= "<td><input type='hidden' style='width: 25%;' readonly name='analysis_type[]' class='analysis_type' value='" . $analysis_type_val . "'>" . $analysis_type . "</td>";


        $markup .= "<td>";
        $markup .= "<input type='text' style='width: 40%;' readonly name='balance_qty[]' class='balance_qty' value='" . $balance_qty . "' />";
        $markup .= "</td>";

//        if ($is_edit == 1) {
        $markup .= "<td><input type='button' value='remove' class='remove_stability_rec btn btn-sm btn-danger' /></td>";
//        } else {
//            if ($analysis_type_val == 1) {
//                $markup .= "<td><input type='button' " . $but_disabled . " data-transaction_id='" . $stability_transaction_id . "' value='Move to Testing' class='move_to_testing btn btn-sm btn-primary' /></td>";
//            } else if ($analysis_type_val == 2) {
//                $markup .= "<td><input type='button' " . $but_disabled . " data-transaction_id='" . $stability_transaction_id . "' value='Pull for testing' class='pull_testing btn btn-sm btn-success' /></td>";
//            }
//        }
        $markup .= "</tr>";

        echo $markup;
    }

    public function add_stabilit_transaction_html_after_delete()
    {

//        $allpost = $this->input->post();
//        echo '<pre>';
//        print_r($allpost);
//        echo '</pre>';

        $storage_codition_val = $this->input->post('storage_codition_val');
        $storage_codition = $this->input->post('storage_codition');
        $no_of_sample = $this->input->post('no_of_sample');
        $schedule_pull_frequency = $this->input->post('schedule_pull_frequency');
        $start_date = $this->input->post('start_date');

        $storage_location_val = $this->input->post('storage_location_val');
        $storage_location = $this->input->post('storage_location');

        $pull_days = $this->input->post('pull_days');
        $tested_days = $this->input->post('tested_days');

        $balance_qty = $this->input->post('balance_qty');


        $start_date = $start_date;
        $next_pull_date = $this->add_monts($start_date, $schedule_pull_frequency);
        $next_pull_date = date('d-M-Y', strtotime($next_pull_date));
        $pull_start_date = date('d-M-Y', strtotime("-" . $pull_days . " days", strtotime($next_pull_date)));
        $pull_end_date = date('d-M-Y', strtotime("+" . $pull_days . " days", strtotime($next_pull_date)));

        $test_end_date = date('d-M-Y', strtotime("+" . $tested_days . " days", strtotime($next_pull_date)));
        $is_edit = $this->input->post('is_edit');

        $analysis_type = $this->input->post('analysis_type');
        $analysis_type_val = $this->input->post('analysis_type_val');

        $but_disabled = " disabled ";
        $today = date('Y-m-d');
        if (($today >= $pull_start_date && $today <= $pull_end_date) || ($today >= $pull_end_date && $today <= $test_end_date)) {
            $but_disabled = "";
        }
        $stability_transaction_id = $this->input->post('stability_transaction_id');


        $markup = "<tr>";
        $markup .= "<td><input type='hidden' style='width: 25%;' readonly name='storage_condition[]' class='storage_condition' value='" . $storage_codition_val . "'>" . $storage_codition;
        $markup .= "<input type='hidden'  name='stability_transaction_id[]' class='stability_transaction_id' value='" . $stability_transaction_id . "' />";
        $markup .= "</td>";
        $markup .= "<td><input type='text' style='width: 25%;' readonly name='no_of_sample[]'  class='no_of_sample' value='" . $no_of_sample . "' ></td>";
        $markup .= "<td><input type='text' style='width: 25%;' readonly name='schedule_pull_frequency[]' class='schedule_pull_frequency' value='" . $schedule_pull_frequency . "' ></td>";
        $markup .= "<td><input type='text' style='width: 80%;' readonly name='next_pull_date[]' class='next_pull_date' value='" . $next_pull_date . "' ></td>";
        $markup .= "<td><input type='hidden' style='width: 25%;' readonly name='location_id[]' class='location_id'  value='" . $storage_location_val . "' >" . $storage_location . "</td>";
        $markup .= "<td>";
        $markup .= "<input type='hidden' style='width: 25%;' readonly name='pull_days[]' class='pull_days' value='" . $pull_days . "'>";
        $markup .= "<input type='text' style='width: 80%;' readonly name='pull_start_date[]' class='pull_start_date' value='" . $pull_start_date . "'>";
        $markup .= "<input type='text' style='width: 80%;' readonly name='pull_end_date[]' class='pull_end_date' value='" . $pull_end_date . "'>";
        $markup .= "</td>";
        $markup .= "<td>";
        $markup .= "<input type='hidden' style='width: 25%;' readonly name='test_before_days[]' class='test_before_days' value='" . $tested_days . "'>";
        $markup .= "<input type='text' style='width: 80%;' readonly name='test_end_date[]' class='test_end_date' value='" . $test_end_date . "'>";
        $markup .= "</td>";


        $markup .= "<td><input type='hidden' style='width: 25%;' readonly name='analysis_type[]' class='analysis_type' value='" . $analysis_type_val . "'>" . $analysis_type . "</td>";


        $markup .= "<td>";
        $markup .= "<input type='text' style='width: 40%;' readonly name='balance_qty[]' class='balance_qty' value='" . $balance_qty . "' />";
        $markup .= "</td>";

        if ($is_edit == 0) {
            $markup .= "<td><input type='button' value='remove' class='remove_stability_rec btn btn-sm btn-danger' /></td>";
        } else {
            if ($analysis_type_val == 1) {
                $markup .= "<td><input type='button' " . $but_disabled . " data-transaction_id='" . $stability_transaction_id . "' value='Move to Testing' class='move_to_testing btn btn-sm btn-primary' /></td>";
            } else if ($analysis_type_val == 2) {
                $markup .= "<td><input type='button' " . $but_disabled . " data-transaction_id='" . $stability_transaction_id . "' value='Pull for testing' class='pull_testing btn btn-sm btn-success' /></td>";
            }
        }
        $markup .= "</tr>";

        echo $markup;
    }

    public function drop_downs()
    {
        $this->layouts
//                ->add_include_js("js/datepicker/jquery.min.js")
//                ->add_include_js("js/datepicker/jquery-ui.min.js")
            ->add_include_js("js/validate.js")
            ->add_include_css("css/datepicker/datepicker-new.css");

        $data['materials'] = $this->Stability_model->get_materials();

        $data['clients'] = $this->Client_products_model->get_clients();
        $data['status'] = $this->Client_products_model->get_status();
        $data['arc_partners'] = $this->Stability_model->get_active_partners();
        $data['plan'] = $this->Plan_masters_model->get_all_plan();
        $data['units'] = $this->Unit_masters_model->get_all_units();
        return $data;
    }

    public function get_client_product()
    {
        $material_type_id = $this->input->post('material_type_id');
        $client_product_id = $this->input->post('client_product_id');
        $client_id = $this->input->post('client_id');
        $client_product_found = "false";
        $selected_product_id = "";
        if ($client_product_id = $this->input->post('client_product_id')) {
            $client_products = $this->Stability_model->get_client_products($material_type_id, $client_id);
            if (!empty($client_products)) {
                echo '<option value=""> - - - - - Select Product - - - - - </option>';
                foreach ($client_products as $client_pro) {
                    if ($client_pro->id === $client_product_id) {
                        $selected = ' selected';
                        $client_product_found = "true";
                        $selected_product_id = $client_product_id;
                    } else {
                        $selected = '';
                    }
                    echo '<option value="' . $client_pro->id . $selected . '">' . $client_pro->product_code . ' - ' . $client_pro->name . ' ' . $client_pro->strength . $client_pro->short_name . '</option>';
                }
            } else {
                echo '<option value=""> - - - - - Select Product - - - - - </option>';
            }
        } else {
            $client_products = $this->Stability_model->get_client_products($material_type_id, $client_id);
            if (!empty($client_products)) {
                echo '<option value=""> - - - - - Select Product - - - - - </option>';
                foreach ($client_products as $client_pro) {
                    echo '<option value="' . $client_pro->id . $selected . '">' . $client_pro->product_code . ' - ' . $client_pro->name . ' ' . $client_pro->strength . $client_pro->short_name . '</option>';
                }
            } else {
                echo '<option value=""> - - - - - Select Product - - - - - </option>';
            }
        }
    }

    public function get_specification_version()
    {

        $client_product_id = $this->input->post('client_product_id');

        if ($client_product_id) {
            $specification_versions = $this->Stability_model->get_specification_version($client_product_id);
            if (!empty($specification_versions)) {
                //echo '<option value=""> - - - - - Select Specification Version - - - - - </option>';
                foreach ($specification_versions as $version) {

                    echo '<option value="' . $version->id . '">' . $version->version . '</option>';
                }
            } else {
                //echo '<option value=""> - - - - - Select Specification Version - - - - - </option>';
            }
        } else {

            echo '<option value=""> - - - - - Select Specification Version - - - - - </option>';
        }
    }

    function enable_buttons()
    {
        $data = array('allow_print_label' => '1', 'updated_by' => $this->session->userdata('id'), 'updated_at' => date('Y-m-d H:i:s'));
        $activity = " Label reprint allowed ";


        $code = $this->input->post('arc_ref');

        $activity = $code . "  " . $activity;


        $comment = array(
            'table_name' => 'stability_inventories',
            'record_id' => $this->input->post('id'),
            'comment' => $this->input->post('comment'),
            'user_id' => $this->session->userdata('id'),
            'activity' => $activity,
            'created' => date('Y-m-d H:i:s')
        );

        $this->Stability_model->update_print_label("stability_master", $code, $data);
        $this->Stability_model->enter_comment($comment);
    }

}
