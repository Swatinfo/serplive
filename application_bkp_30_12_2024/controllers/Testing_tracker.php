<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Testing_tracker extends Secure_area
{

    function __construct()
    {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        $this->layouts->set_title(PRODUCT_NAME . " Management:Inventories");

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
        $data = $this->drop_downs();
        $data['permissions'] = $this->Testing_tracker_model->get_permissions($this->session->userdata('id'));
        $data['testing'] = $this->Testing_tracker_model->get_info();
        $data['client_speci'] = $this->Testing_tracker_model->get_client_speci();

        //        $this->output->enable_profiler(TRUE);

        $this->layouts->view("testing_view", array(), $data, true);
    }

    public function get_data()
    {
        //        $data['permissions'] = $this->Testing_tracker_model->get_permissions($this->session->userdata('id'));
        //        $data['testing'] = $this->Testing_tracker_model->get_info();
        //        $data['client_speci'] = $this->Testing_tracker_model->get_client_speci();
        //        $this->output->enable_profiler(TRUE);
        echo $this->Testing_tracker_model->get_data();
        //        print_r($data);
    }

    public function drop_downs()
    {
        $this->layouts
            //                ->add_include_js("js/datepicker/jquery.min.js")
            //                ->add_include_js("js/datepicker/jquery-ui.min.js")
            ->add_include_js("js/validate.js")
            ->add_include_css("css/datepicker/datepicker-new.css");

        $data['materials'] = $this->Testing_tracker_model->get_materials();

        $data['clients'] = $this->Client_products_model->get_clients();
        $data['status'] = $this->Client_products_model->get_status();
        $data['arc_partners'] = $this->Testing_tracker_model->get_active_partners();
        $data['plan'] = $this->Plan_masters_model->get_all_plan();
        return $data;
    }

    public function check_batch_no()
    {
        $material_type_id = $this->input->post('material_type_id');
        $client_product_id = $this->input->post('client_product_id');
        $batch_no = strtolower($this->input->post('batch_no'));

        $query = "select * from arc_inventories where lower(batch_no) = '" . $batch_no . "' and material_type_id = $material_type_id and client_product_id = $client_product_id";
        $query_res = $this->db->query($query);
        $row = $query_res->row();
        if (!empty($row)) {
            echo "duplicate";
        } else {
            echo "false";
        }

        //        $this->db->select('*');
        //        $this->db->from('arc_inventories');
        //        $this->db->where('material_type_id', $material_id);
        //        $this->db->where('client_product_id', $client_product_id);
    }

    public function get_client_product()
    {
        $material_type_id = $this->input->post('material_type_id');
        $client_product_id = $this->input->post('client_product_id');
        $client_id = $this->input->post('client_id');
        $client_product_found = "false";
        $selected_product_id = "";
        if ($client_product_id = $this->input->post('client_product_id')) {
            $client_products = $this->Testing_tracker_model->get_client_products($material_type_id, $client_id);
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
            $client_products = $this->Testing_tracker_model->get_client_products($material_type_id, $client_id);
            if (!empty($client_products)) {
                echo '<option value=""> - - - - - Select Product - - - - - </option>';
                foreach ($client_products as $client_pro) {

                    echo '<option value="' . $client_pro->id . '">' . $client_pro->product_code . ' - ' . $client_pro->name . ' ' . $client_pro->strength . $client_pro->short_name . '</option>';
                }
            } else {
                echo '<option value=""> - - - - - Select Product - - - - - </option>';
            }
        }
    }

    public function get_client_product_search()
    {
        $material_type_id = $this->input->post('material_type_id');
        $client_product_id = $this->input->post('client_product_id');
        $client_id = $this->input->post('client_id');
        $client_product_found = "false";
        $selected_product_id = "";
        if ($client_product_id = $this->input->post('client_product_id')) {
            $client_products = $this->Testing_tracker_model->get_client_products_search($material_type_id, $client_id);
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
                    echo '<option value="' . $client_pro->id . $selected . '">' . $client_pro->prefix . "-" . $client_pro->product_code . ' - ' . $client_pro->name . ' ' . $client_pro->strength . $client_pro->short_name . '</option>';
                }
            } else {
                echo '<option value=""> - - - - - Select Product - - - - - </option>';
            }
        } else {
            $client_products = $this->Testing_tracker_model->get_client_products_search($material_type_id, $client_id);
            if (!empty($client_products)) {
                echo '<option value=""> - - - - - Select Product - - - - - </option>';
                foreach ($client_products as $client_pro) {

                    echo '<option value="' . $client_pro->id . '">' . $client_pro->prefix . "-" . $client_pro->product_code . ' - ' . $client_pro->name . ' ' . $client_pro->strength . $client_pro->short_name . '</option>';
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
            $specification_versions = $this->Testing_tracker_model->get_specification_version($client_product_id);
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

    public function add()
    {
        $data = $this->drop_downs();
        $data['locations'] = $this->Testing_tracker_model->get_locations();
        $data['client_product_id'] = '';
        foreach ($data['locations'] as $loc) {
            //            if($loc->is_occupied === '1')
            //            { 
            $data['client_product_id'] = $this->Testing_tracker_model->get_client_product_id($loc->id);
            //            }
        }

        $data['permissions'] = $this->Testing_tracker_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_rec === '1') {
            $this->layouts->view("testing_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function insert()
    {
        $allpost = $this->input->post('postdata');
        //        echo '<pre>';
        //        print_r($allpost);
        //        echo '</pre>';
        parse_str($allpost, $output);

        $year = $this->input->post('year');
        $prefix = $this->input->post('prefix');
        $version = $this->input->post('specification_version');
        $location_id = (int)trim($output['location_id']);
        $arc_ref = trim($output['arc_ref']);


        $query = "select * from arc_inventories where lower(arc_ref) = '" . strtolower(trim($arc_ref)) . "'";
        $query_res = $this->db->query($query);
        $row = $query_res->row();
        if (!empty($row)) {
            $query1 = "select * from material_type_records where lower(material_type_id) = '" . strtolower(trim($prefix)) . "' and year = '" . $year . "'";
            $query_res1 = $this->db->query($query1);
            $row1 = $query_res1->row();
            //            echo "<pre>" . print_r($row1, true) . "</pre>";

            $year = substr($row1->year, -2);
            //            echo "Year..." . $year;
            $record_number = sprintf("%05s", ($row1->total_record + 1));
            //            echo "Record...".$record_number;
            $new_arc_ref = $year . $row1->material_type_id . $record_number;
            //            echo "New Ref..." . $new_arc_ref;

            $arc_ref = $new_arc_ref;
        }

        if ($output['analysis_start_date'] == "") {
            $analysis_start_date = '';
            //            echo $output['analysis_start_date'];
            //            exit();
        } else {
            $analysis_start_date = date('Y-m-d', strtotime($output['analysis_start_date']));
        }
        if ($output['analysis_end_date'] == "") {
            $analysis_end_date = '';
        } else {
            $analysis_end_date = date('Y-m-d', strtotime($output['analysis_end_date']));
        }
        if ($output['coa_sent_date'] == "") {
            $coa_sent_date = '';
        } else {
            $coa_sent_date = date('Y-m-d', strtotime($output['coa_sent_date']));
        }
        if (trim($output['microtest']) === "Yes") {
            $testing = array(
                'date' => date('Y-m-d', strtotime($output['date'])),
                'material_type_id' => (int)trim($output['material_type_id']),
                'client_product_id' => (int)trim($output['client_product_id']),
                'version' => (int)trim($version),
                'arc_ref' => $arc_ref,
                'material_desc' => trim($output['description']),
                'add_note' => trim($output['add_note']),
                'batch_no' => trim($output['batch_no']),
                'expiry_date' => trim($output['expiry_date']),
                'client_id' => (int)trim($output['client_id']),
                'qty' => (int)trim($output['qty']),
                'packsize' => trim($output['packsize']),
                'unit_master_id' => '0',
                'location_id' => $location_id,
                'status_master_id' => (int)trim($output['status_master_id']),
                'plan_master_id' => (int)trim($output['plan_master_id']),
                'is_microtest' => 'Yes',
                'arc_partner_id' => (int)trim($output['arc_partner_id']),
                'target_date' => date('Y-m-d', strtotime($output['target_date'])),
                'analysis_start_date' => $analysis_start_date,
                'analysis_end_date' => $analysis_end_date,
                'taken_analysis_days' => (int)trim($output['taken_analysis_days']),
                'coa_sent_date' => $coa_sent_date,
                'close_out_days' => (int)trim($output['close_out_days']),
                'comment' => trim($output['comment']),
                'user_id' => $this->session->userdata('id'),
                'created_by' => $this->session->userdata('id'),
                'created' => date('Y-m-d H:i:s')
            );
        } else {
            $testing = array(
                'date' => date('Y-m-d', strtotime($output['date'])),
                'material_type_id' => (int)trim($output['material_type_id']),
                'client_product_id' => (int)trim($output['client_product_id']),
                'version' => (int)trim($version),
                'arc_ref' => $arc_ref,
                'material_desc' => trim($output['description']),
                'add_note' => trim($output['add_note']),
                'batch_no' => trim($output['batch_no']),
                'expiry_date' => trim($output['expiry_date']),
                'client_id' => (int)trim($output['client_id']),
                'qty' => (int)trim($output['qty']),
                'packsize' => trim($output['packsize']),
                'unit_master_id' => '0',
                'location_id' => $location_id,
                'status_master_id' => (int)trim($output['status_master_id']),
                'plan_master_id' => (int)trim($output['plan_master_id']),
                'is_microtest' => 'No',
                'target_date' => date('Y-m-d', strtotime($output['target_date'])),
                'analysis_start_date' => $analysis_start_date,
                'analysis_end_date' => $analysis_end_date,
                'taken_analysis_days' => (int)trim($output['taken_analysis_days']),
                'coa_sent_date' => $coa_sent_date,
                'close_out_days' => (int)trim($output['close_out_days']),
                'comment' => trim($output['comment']),
                'user_id' => $this->session->userdata('id'),
                'created_by' => $this->session->userdata('id'),
                'created' => date('Y-m-d H:i:s')
            );
        }

        $material = array('total_record' => $this->input->post('count'));
        $location = array('is_occupied' => '1');
        $this->session->set_flashdata('add_testing', array('message' => 'The Testing Inventory has been Added...'));
        $last_id = $this->Testing_tracker_model->add_testing($testing, $year, $prefix, $material, $location_id, $location);


        $update_speci = array();
        $status_master_id = (int)trim($output['status_master_id']);
        $client_id = (int)trim($output['client_id']);
        $client_product_id = (int)trim($output['client_product_id']);
        if ($status_master_id == 1) {
            $update_speci = array(
                'allow_edit_sepc' => 0,
            );
        }
        if (!empty($update_speci)) {

            $this->db->select('*');
            $this->db->from('client_specification_master');
            $this->db->where('product_id', $client_product_id);
            $this->db->where('client_id', $client_id);
            $this->db->where('is_delete', 0);
            $specification_record = $this->db->get()->result();
            foreach ($specification_record as $speci_rec) {

                $update_speci['updated'] = $speci_rec->updated;
                $this->db->where('specification_id', $speci_rec->specification_id);
                $this->db->update('client_specification_master', $update_speci);
            }
        }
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
                'arc_ref_no' => $arc_ref,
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
        $comment = array(
            'table_name' => 'testing_tracker_master',
            'record_id' => $last_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $arc_ref . ' created.',
            'created' => date('Y-m-d H:i:s')
        );
        $all_users = $this->Users_model->get_all_user();
        // roles : 1. Administration, 2. QA
        //$all_users = $this->Users_model->get_user_by_role(2);


        foreach ($all_users as $user) {
            if ($user->id != $this->session->userdata('id')) {
                $notification[] = array(
                    'record_id' => $last_id,
                    'ref_number' => $arc_ref,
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

        $this->Testing_tracker_model->enter_comment($comment);
    }

    function view($id)
    {
        $data['view_testing'] = $this->Testing_tracker_model->view_testing($id);
        $data['permissions'] = $this->Testing_tracker_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->view_rec === '1') {
            $this->layouts->view("testing_info", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to view the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function send_invoice()
    {
        $id = $this->input->post('id');
        $data = array('is_invoiced' => '1');
        echo $this->Testing_tracker_model->send_invoice($id, $data);
    }

    function enable_buttons()
    {
        $signal = $this->input->post('signal');
        $data = '';
        $activity = "";
        if ($signal === 'enable_worksheet') {
            $data = array('allow_ws_print' => '1');
            $activity = " Worksheet reprinted ";
        }
        if ($signal === 'enable_coa') {
            $data = array('allow_coa_print' => '1');
            $activity = " COA reprinted ";
        }
        if ($signal === 'enable_label') {
            $data = array('allow_print_label' => '1');
            $activity = " Label reprinted ";
        }

        $code = $this->input->post('arc_ref');

        $activity = $code . "  " . $activity;

        $comment = array(
            'table_name' => 'testing_tracker',
            'record_id' => $this->input->post('id'),
            'comment' => $this->input->post('comment'),
            'user_id' => $this->session->userdata('id'),
            'activity' => $activity,
            'created' => date('Y-m-d H:i:s')
        );
        $this->Product_model->update_print_label("arc_inventories", $code, $data);
        $this->Product_model->enter_comment($comment);
    }

    function edit($id, $specification_id)
    {
        $data = $this->drop_downs();
        $data['specification_id'] = $specification_id;

        $data['edit_testing'] = $this->Testing_tracker_model->view_testing($id);
        $loc_id = $data['edit_testing'][0]->location_id;
        $data['edit_locations'] = $this->Testing_tracker_model->get_edit_locations($loc_id);
        $get_initial_client_product = $data['edit_testing'][0]->material_type_id;
        $get_initial_client_id = $data['edit_testing'][0]->client_id;
        $data['client_products'] = $this->Testing_tracker_model->get_client_products($get_initial_client_product, $get_initial_client_id);
        $partner_id = $data['edit_testing'][0]->partner_id;
        $data['arc_partners'] = $this->Testing_tracker_model->get_active_partners($partner_id);
        $client_product_id = $data['edit_testing'][0]->client_product_id;
        $data['specification_versions'] = $this->Testing_tracker_model->get_specification_version($client_product_id);
        $ids = array(29180, 29181, 29182, 29183, 29184, 29185, 29763, 29764, 29765, 29766, 29767, 29768, 29994);

        if (in_array($id, $ids)) {
            //            if ($this->session->userdata('is_sys_admin') == 1) {
            //                echo "<pre>" . print_r($data['specification_versions'], true) . "</pre>";
            //
            //            }
            //            echo "..." . $client_product_id;
            if ($client_product_id == 55) {
                $data['specification_versions'] = array((object)array('id' => 1743, "version" => 6));
            }
            if ($client_product_id == 56) {
                $data['specification_versions'] = array((object)array('id' => 1744, "version" => 6));
            }
            //            if ($this->session->userdata('is_sys_admin') == 1) {
            //                echo "<pre>" . print_r($data['specification_versions'], true) . "</pre>";
            //            }
        }
        $data['permissions'] = $this->Testing_tracker_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;

        if ($data['permissions']->edit_rec === '1') {
            $this->layouts->view("testing_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function print_worksheet_allow($id)
    {
        $testing_tracker_id = $this->input->post('testing_tracker_id');
        $data = array('allow_ws_print' => '0', 'is_result' => '0', 'sent_for_review' => '0', 'applied_for_result_approval' => '0', 'result_confirmed' => '0');
        $this->Testing_tracker_model->print_worksheet_allow($testing_tracker_id, $data);
    }

    function update()
    {
        $version = $this->input->post('specification_version');
        $allpost = $this->input->post('postdata');
        parse_str($allpost, $output);
        $t_id = $this->input->post('t_id');
        $year = $this->input->post('year');
        $prefix = $this->input->post('prefix');
        $location_id = (int)trim($output['location_id']);
        $old_location_id = (int)trim($this->input->post('old_location_id'));
        $analysis_start_date = $this->input->post('analysis_start_date');
        $analysis_end_date = $this->input->post('analysis_end_date');
        $coa_sent_date = $this->input->post('coa_sent_date');
        $version = $this->input->post('specification_version');
        $status_name = $this->input->post('status_name');
        $new_arc_ref = trim($output['arc_ref']);
        $old_arc_ref = $this->input->post('old_arc');

        if ($status_name === 'Ongoing') {
            $data = array('allow_ws_print' => '0', 'is_result' => '1', 'sent_for_review' => '0', 'applied_for_result_approval' => '0', 'result_confirmed' => '0');
            $this->Testing_tracker_model->status_ongoing($t_id, $data);
        }

        if ($status_name === 'Completed') {
            $data = array('allow_ws_print' => '0', 'is_result' => '1', 'sent_for_review' => '0', 'applied_for_result_approval' => '0', 'result_confirmed' => '0');
            $this->Testing_tracker_model->status_completed($t_id, $data);
        }

        if ($analysis_start_date === "") {
            $analysis_start_date = '';
        } else {
            $analysis_start_date = date('Y-m-d', strtotime($this->input->post('analysis_start_date')));
        }

        if ($analysis_end_date === "") {
            $analysis_end_date = '';
        } else {
            $analysis_end_date = date('Y-m-d', strtotime($this->input->post('analysis_end_date')));
        }
        if ($coa_sent_date === "") {
            $coa_sent_date = '';
        } else {
            $coa_sent_date = date('Y-m-d', strtotime($this->input->post('coa_sent_date')));
        }
        if (trim($output['microtest']) === "Yes") {
            $testing = array(
                'date' => date('Y-m-d', strtotime($output['date'])),
                'material_type_id' => (int)trim($output['material_type_id']),
                'client_product_id' => (int)trim($output['client_product_id']),
                'version' => (int)trim($version),
                'arc_ref' => $new_arc_ref,
                'material_desc' => trim($output['description']),
                'add_note' => trim($output['add_note']),
                'batch_no' => trim($output['batch_no']),
                'expiry_date' => trim($output['expiry_date']),
                'client_id' => (int)trim($output['client_id']),
                'qty' => (int)trim($output['qty']),
                'packsize' => trim($output['packsize']),
                'unit_master_id' => '0',
                'location_id' => $location_id,
                'status_master_id' => (int)trim($output['status_master_id']),
                'plan_master_id' => (int)trim($output['plan_master_id']),
                'is_microtest' => "Yes",
                'arc_partner_id' => (int)trim($output['arc_partner_id']),
                'target_date' => date('Y-m-d', strtotime($output['target_date'])),
                'analysis_start_date' => $analysis_start_date,
                'analysis_end_date' => $analysis_end_date,
                'taken_analysis_days' => (int)trim($output['taken_analysis_days']),
                'coa_sent_date' => $coa_sent_date,
                'close_out_days' => (int)trim($output['close_out_days']),
                'comment' => trim($output['comment']),
                'user_id' => $this->session->userdata('id'),
                //                'created' => date('Y-m-d H:i:s')
            );
        } else {
            $testing = array(
                'date' => date('Y-m-d', strtotime($output['date'])),
                'material_type_id' => (int)trim($output['material_type_id']),
                'client_product_id' => (int)trim($output['client_product_id']),
                'version' => (int)trim($version),
                'arc_ref' => $new_arc_ref,
                'material_desc' => trim($output['description']),
                'add_note' => trim($output['add_note']),
                'batch_no' => trim($output['batch_no']),
                'expiry_date' => trim($output['expiry_date']),
                'client_id' => (int)trim($output['client_id']),
                'qty' => (int)trim($output['qty']),
                'packsize' => trim($output['packsize']),
                'unit_master_id' => '0',
                'location_id' => $location_id,
                'status_master_id' => (int)trim($output['status_master_id']),
                'plan_master_id' => (int)trim($output['plan_master_id']),
                'is_microtest' => "No",
                'target_date' => date('Y-m-d', strtotime($output['target_date'])),
                'analysis_start_date' => $analysis_start_date,
                'analysis_end_date' => $analysis_end_date,
                'taken_analysis_days' => (int)trim($output['taken_analysis_days']),
                'coa_sent_date' => $coa_sent_date,
                'close_out_days' => (int)trim($output['close_out_days']),
                'comment' => trim($output['comment']),
                'user_id' => $this->session->userdata('id'),
                //                'created' => date('Y-m-d H:i:s')
            );
        }
        $update_speci = array();
        $status_master_id = (int)trim($output['status_master_id']);
        $client_id = (int)trim($output['client_id']);
        $client_product_id = (int)trim($output['client_product_id']);
        if ($status_master_id == 1) {


            $client = $this->pdf_model->get_clients($client_id);
            $c = $client[0];
            $this->db->select('*');
            $this->db->from('coa_ref_no');
            $this->db->where('record_type', 1);
            $this->db->where('arc_ref_no', "$new_arc_ref");
            $this->db->where('ref_no', $t_id);
            $coa_ref_no_data_array = $this->db->get()->result();

            $reference = $this->pdf_model->get_ref($client_product_id, $client_id);
            foreach ($reference as $ref) {
            }
            foreach ($coa_ref_no_data_array as $coa_ref_no_data) {
            }
            if (empty($coa_ref_no_data_array)) {

                $coa_ref_no = array(
                    'ref_no' => $t_id,
                    'arc_ref_no' => "$new_arc_ref",
                    'record_type' => 1,
                    'client_specific_reference_no' => $ref->client_specific_reference_no,
                    'arc_specific_reference_no' => $ref->arc_specific_reference_no,
                    'arc_method_reference_no' => $ref->arc_method_reference_no,
                    'client_method_reference_no' => $ref->client_method_reference_no,
                    'client_name' => $c->name,
                    'client_address' => $c->address . '' . $c->address_2 . '<br>' . $c->address_3,
                );
                $this->db->insert('coa_ref_no', $coa_ref_no);
            } else {

                $coa_ref_no = array(
                    'ref_no' => $t_id,
                    'arc_ref_no' => "$new_arc_ref",
                    'record_type' => 1,
                    'client_specific_reference_no' => $ref->client_specific_reference_no,
                    'arc_specific_reference_no' => $ref->arc_specific_reference_no,
                    'arc_method_reference_no' => $ref->arc_method_reference_no,
                    'client_method_reference_no' => $ref->client_method_reference_no,
                    'client_name' => $c->name,
                    'client_address' => $c->address . '' . $c->address_2 . '<br>' . $c->address_3,
                );
                $this->db->where('id', $coa_ref_no_data->id);
                $this->db->update('coa_ref_no', $coa_ref_no);
            }

            $update_speci = array(
                'allow_edit_sepc' => 0,
            );
        }


        $comment = array(
            'table_name' => 'testing_tracker_master',
            'record_id' => $t_id,
            'comment' => trim($output['reason']),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($output['arc_ref']) . ' updated.',
            'created' => date('Y-m-d H:i:s')
        );

        $material = array('total_record' => $this->input->post('count'));
        $new_location = array('is_occupied' => '1');
        $old_location = array('is_occupied' => '0');
        $this->session->set_flashdata('update_testing', array('message' => 'The Testing Inventory has been Updated Successfully...'));
        $this->Testing_tracker_model->update_testing($t_id, $testing, $year, $prefix, $material, $location_id, $new_location, $old_location_id, $old_location, $comment, $old_arc_ref, $new_arc_ref);


        if ($status_master_id == 3) {

            //            $this->db->select('id');
            //            $this->db->from('arc_inventories');
            //            $this->db->where('status_master_id !=', 3);
            //            $this->db->where('client_product_id', $client_product_id);
            //            $this->db->where('is_delete', 0);
            //            $testing_records = $this->db->get()->result();
            //            if (!empty($testing_records)) {
            //                $update_speci = array(
            //                    'allow_edit_sepc' => 1,
            //                );
            //            }

            $query = $this->db->query("SELECT id FROM arc_inventories where status_master_id != 3 and client_product_id = $client_product_id and is_delete = 0");
            if ($query->num_rows() == 0) {
                $update_speci = array(
                    'allow_edit_sepc' => 1,
                );
            } else {
                $update_speci = array(
                    'allow_edit_sepc' => 0,
                );
            }
        }
        if (!empty($update_speci)) {

            $this->db->select('*');
            $this->db->from('client_specification_master');
            $this->db->where('product_id', $client_product_id);
            $this->db->where('client_id', $client_id);
            $this->db->where('is_delete', 0);
            $specification_record = $this->db->get()->result();
            foreach ($specification_record as $speci_rec) {
                $update_speci['updated'] = $speci_rec->updated;
                $this->db->where('specification_id', $speci_rec->specification_id);
                $this->db->update('client_specification_master', $update_speci);
            }
        }
    }

    /* Testing Tracker Result Entering to Approval Process Starts ** */

    public function send_testing_for_result_review()
    {
        $id = $this->input->post('arc_inv_id');
        $data = array('allow_ws_print' => '0', 'is_result' => '0', 'sent_for_review' => '1', 'applied_for_result_approval' => '0', 'result_confirmed' => '0');
        $review = array(
            'table_name' => 'testing_tracker',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $this->input->post('arc_ref') . ' - sent for result review.',
            'created' => date('Y-m-d H:i:s')
        );
        $this->Testing_tracker_model->enter_comment($review);
        echo $this->Testing_tracker_model->send_testing_for_result_review($id, $data);

        $all_users = $this->Users_model->get_all_user();
        // roles : 1. Administration, 2. QA
        // $user_data = $this->Users_model->get_user_by_role(1);
        $ref_no = $this->input->post('arc_ref');
        $creator_data = $this->Testing_tracker_model->get_testing_tracker_user($ref_no);
        foreach ($all_users as $user) {
            if ($user->id != $this->session->userdata('id') && $creator_data->id != $user->id) {
                $notification[] = array(
                    'record_id' => $id,
                    'ref_number' => $this->input->post('arc_ref') . '/' . $this->input->post('specification_id'),
                    'user_id' => $user->id,
                    'module_id' => 'testing_tracker',
                    'action_type' => 'sentforreview',
                    'added_by' => $this->session->userdata('id'),
                    'is_read' => '0',
                );
            }
        }
        if (count($notification) > 0) {
            $this->Dashbord->add_notification($notification);
        }
    }

    public function send_result_review_back()
    {
        $id = $this->input->post('arc_inv_id');
        $data = array('sent_for_review' => '0', 'is_result' => '1', 'applied_for_result_approval' => '0', 'result_confirmed' => '0');
        $review = array(
            'table_name' => 'testing_tracker',
            'record_id' => $id,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => $this->input->post('arc_ref') . ' - result sent back for changes.',
            'created' => date('Y-m-d H:i:s')
        );
        echo $this->Testing_tracker_model->send_result_review_back($id, $data, $review);

        $all_users = $this->Users_model->get_all_user();
        // roles : 1. Administration, 2. QA
        //$all_users = $this->Users_model->get_user_by_role(2);


        foreach ($all_users as $user) {
            if ($user->id != $this->session->userdata('id')) {
                $notification[] = array(
                    'record_id' => $id,
                    'ref_number' => $this->input->post('arc_ref') . '/' . $this->input->post('specification_id'),
                    'user_id' => $user->id,
                    'module_id' => 'testing_tracker',
                    'action_type' => 'senditback',
                    'added_by' => $this->session->userdata('id'),
                    'is_read' => '0',
                );
            }
        }
        if (count($notification) > 0) {
            $this->Dashbord->add_notification($notification);
        }
    }

    public function send_result_for_approval()
    {
        $id = $this->input->post('arc_inv_id');
        $data = array('is_result' => '0', 'sent_for_review' => '0', 'applied_for_result_approval' => '1', 'result_confirmed' => '0');
        $review = array(
            'table_name' => 'testing_tracker',
            'record_id' => $id,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => $this->input->post('arc_ref') . ' - result sent for approval.',
            'created' => date('Y-m-d H:i:s')
        );
        echo $this->Testing_tracker_model->send_result_for_approval($id, $data, $review);


        //$all_users = $this->Users_model->get_specific_user_by_id($creator_data->created_by);
        // roles : 1. Administration, 2. QA
        $all_users = $this->Users_model->get_user_by_role(2);
        foreach ($all_users as $user) {

            $notification[] = array(
                'record_id' => $id,
                'ref_number' => $this->input->post('arc_ref') . '/' . $this->input->post('specification_id'),
                'user_id' => $user->id,
                'module_id' => 'testing_tracker',
                'action_type' => 'sentforapproval',
                'added_by' => $this->session->userdata('id'),
                'is_read' => '0',
            );
        }
        if (count($notification) > 0) {
            $this->Dashbord->add_notification($notification);
        }
    }

    public function approve_result_review()
    {
        $id = $this->input->post('arc_inv_id');
        $data = array('is_result' => '0', 'sent_for_review' => '0', 'applied_for_result_approval' => '0', 'result_confirmed' => '1');
        $review = array(
            'table_name' => 'testing_tracker',
            'record_id' => $id,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => $this->input->post('arc_ref') . ' - result approved.',
            'created' => date('Y-m-d H:i:s')
        );
        echo $this->Testing_tracker_model->approve_result_review($id, $data, $review);
    }

    public function get_result_review()
    {
        $id = $this->input->post('arc_inv_id');
        $data = $this->Testing_tracker_model->get_result_review($id);
        echo json_encode($data);
    }

    /* Testing Tracker Result Entering to Approval Process Ends ** */

    function delete()
    {
        $id = $this->input->post('id');
        $location_id = $this->input->post('location_id');
        $arc_ref = $this->input->post('arc_ref');
        $data = array('is_delete' => '1');
        $location = array('is_occupied' => '0');
        $comment = array(
            'table_name' => 'testing_tracker',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $arc_ref . ' deleted.',
            'created' => date('Y-m-d H:i:s')
        );
        $this->Testing_tracker_model->enter_comment($comment);
        $this->Testing_tracker_model->delete_testing($id, $data, $location_id, $location);
    }
}
