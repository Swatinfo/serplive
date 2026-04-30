<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Client_specification extends Secure_area
{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Client_specification_model_new');

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }
        $this->layouts->set_title(PRODUCT_NAME . " Management:ClientSpecification");

        $this->layouts
            ->add_include_css("css/bootstrap.min.css")
            ->add_include_css("fonts/font-awesome-4/css/font-awesome.min.css")
            ->add_include_css("css/AdminLTE.min.css")
            ->add_include_css("css/skin-blue.min.css")
            ->add_include_css("css/sweetalert.css");

        $this->layouts
            ->add_include_js("js/jquery.js")
            ->add_include_js("js/validate.js")
            ->add_include_js("css/sweetalert/dist/sweetalert.min.js")
            ->add_include_js("js/bootstrap.min.js")
            ->add_include_js("js/app.min.js");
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
            ->add_include_css("css/datatable/dataTables.bootstrap.min.css")
            ->add_include_css("css/datatable/buttons.bootstrap.min.css");

        $this->layouts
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


        /* if ($this->session->userdata('id') == 1) {
            $client_specification_master = $this->db->query("SELECT * FROM client_specification_master where is_delete = 0");
            $allids = array();
            $allIdData = array();
            foreach ($client_specification_master->result() as $index => $speci) {
                $allids[] = $speci->specification_id;
                $allIdData[$speci->specification_id] = $speci->updated;
            }
            $tags = implode(', ', $allids);

            $last_updated = $this->db->query("SELECT * FROM arc_logs WHERE table_name LIKE 'client_specification' AND record_id IN($tags) AND COMMENT LIKE '%Approved%' AND activity LIKE '%approved%' AND id IN( SELECT MAX(id) FROM arc_logs GROUP BY record_id )");
            foreach ($last_updated->result() as $index1 => $updated) {
                echo "<br />" . $updated->record_id . "...." . $updated->created . "...." . $allIdData[$speci->specification_id];

                /*$update_speci = array(
                    'updated' => $updated->created
                );
//                    echo ($index + 1) . "...$speci->specification_id....<pre>" . print_r($update_speci, true) . "</pre>";
                $this->db->where('specification_id', $updated->record_id);
                $this->db->update('client_specification_master', $update_speci);*/
        /*}
        }*/
        $client_specification_master = $this->db->query("SELECT * FROM client_specification_master where allow_edit_sepc = 0 and is_delete = 0");
        foreach ($client_specification_master->result() as $index => $speci) {
            $query = $this->db->query("SELECT id FROM arc_inventories where status_master_id in(1,2)  and client_product_id = " . $speci->product_id . " and is_delete = 0");
            if ($query->num_rows() == 0) {
                $update_speci = array(
                    'allow_edit_sepc' => 1,
                    'updated' => $speci->updated
                );
                $this->db->where('specification_id', $speci->specification_id);
                $this->db->update('client_specification_master', $update_speci);
            }
        }

        $data['permissions'] = $this->Client_specification_model->get_permissions($this->session->userdata('id'));
        $data['client_specification'] = $this->Client_specification_model->get_all_client_specification();
        $data['groups'] = $this->Groups_model->group_info();
        $this->layouts->view("client_specification_view", array(), $data, true);
    }

    public function get_data()
    {
        //        $data['permissions'] = $this->Testing_tracker_model->get_permissions($this->session->userdata('id'));
        //        $data['testing'] = $this->Testing_tracker_model->get_info();
        //        $data['client_speci'] = $this->Testing_tracker_model->get_client_speci();
        //        $this->output->enable_profiler(TRUE);
        echo $this->Client_specification_model->get_data();
        //        print_r($data);
    }

    public function add_time_clients_product()
    {
        $client_id = $this->input->post('client_id');
        $client_products = $this->Client_specification_model->add_time_clients_product($client_id);
        if (!empty($client_products)) {
            foreach ($client_products as $cp) {
                echo '<option value=' . $cp->id . '>' . $cp->product_code . ' - ' . $cp->name . '</option>';
            }
        } else {
            echo '<option value=""> - - - - - - Select Product - - - - - - </option>';
        }
    }

    public function check_client_product()
    {
        $product_id = trim($this->input->post('product_id'));
        $client_id = trim($this->input->post('client_id'));
        if ($specification_id = trim($this->input->post('specification_id'))) {
            echo $this->Client_specification_model->edit_check_client_product($product_id, $client_id, $specification_id);
        } else {
            echo $this->Client_specification_model->check_client_product($product_id, $client_id);
        }
    }

    public function add()
    {
        $this->layouts->add_include_js("js/icheck.min.js");
        $this->layouts->add_include_css("css/iCheck/all.css");

        $data['units'] = $this->Client_products_model->get_units();
        $data['clients'] = $this->Client_products_model->get_clients();
        $data['client_product'] = $this->Client_specification_model->get_client_product();

        $data['permissions'] = $this->Client_specification_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_rec === '1') {
            $this->layouts->view("client_specification_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function add_client_specification()
    {
        return $data = array(
            'product_id' => trim($this->input->post('product_id')),
            'created_by' => trim($this->input->post('user_id')),
            'client_specific_reference_no' => trim($this->input->post('client_specific_reference_no')),
            'client_method_reference_no' => trim($this->input->post('client_method_reference_no')),
            'arc_specific_reference_no' => trim($this->input->post('arc_specific_reference_no')),
            'arc_method_reference_no' => trim($this->input->post('arc_method_reference_no')),
            'client_id' => trim($this->input->post('client_id')),
            'created_time' => date('Y-m-d H:i:s', time())
        );
    }

    public function add_client_specification_master()
    {
        if ($this->input->post('specification_id') == '') {
            $data = $this->add_client_specification();
            echo $last_id = $this->Client_specification_model->add_client_specification_master($data);
            $comment = array(
                'table_name' => 'client_specification_master',
                'record_id' => $last_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => trim($this->input->post('arc_specific_reference_no')) . ' created.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Unit_masters_model->enter_comment($comment);

            $all_users = $this->Users_model->get_all_user();
            // roles : 1. Administration, 2. QA
            // $user_data = $this->Users_model->get_user_by_role(1);
            foreach ($all_users as $user) {
                if ($user->id != $this->session->userdata('id')) {
                    $notification[] = array(
                        'record_id' => $last_id,
                        'ref_number' => $this->input->post('arc_specific_reference_no'),
                        'user_id' => $user->id,
                        'module_id' => 'client_specification',
                        'action_type' => 'add',
                        'added_by' => $this->session->userdata('id'),
                        'is_read' => '0',
                    );
                }
            }
            if (count($notification) > 0) {
                $this->Dashbord->add_notification($notification);
            }
        } else {
            echo $this->input->post('specification_id');
        }
    }

    public function get_specification_review()
    {
        $specification_id = $this->input->post('specification_id');
        $user_id = $this->input->post('user_id');
        $data = $this->Client_specification_model->get_specification_review($specification_id);
        echo json_encode($data);
    }

    public function send_specification_review()
    {
        $id = $this->input->post('specification_id');
        $data = array('is_edit' => '0', 'is_review' => '1', 'applied_for_confirm' => '0', 'is_confirm' => '0');
        echo $this->Client_specification_model->send_specification_review($id, $data);


        $all_users = $this->Users_model->get_all_user();
        // roles : 1. Administration, 2. QA
        // $user_data = $this->Users_model->get_user_by_role(1);
        $creator_data = $this->Client_specification_model->get_client_speci_user($id);
        foreach ($all_users as $user) {
            if ($user->id != $this->session->userdata('id') && $creator_data->id != $user->id) {
                $notification[] = array(
                    'record_id' => $id,
                    'ref_number' => $creator_data->arc_specific_reference_no,
                    'user_id' => $user->id,
                    'module_id' => 'client_specification',
                    'action_type' => 'sentforreview',
                    'added_by' => $this->session->userdata('id'),
                    'is_read' => '0',
                );
            }
        }
        if (count($notification) > 0) {
            $this->Dashbord->add_notification($notification);
        }

        $comment = array(
            'table_name' => 'client_specification',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($this->input->post('arc_specific_reference_no')) . ' - sent for review.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Client_specification_model->enter_comment($comment);
    }

    public function send_it_back_specification()
    {
        $id = $this->input->post('specification_id');
        $data = array('is_review' => '0', 'is_edit' => '1', 'applied_for_confirm' => '0', 'is_confirm' => '0');
        $review = array(
            'table_name' => 'client_specification',
            'record_id' => $id,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($this->input->post('arc_specific_reference_no')) . ' - sent back for changes.',
            'created' => date('Y-m-d H:i:s', time())
        );
        echo $this->Client_specification_model->send_it_back_specification($id, $data, $review);


        $creator_data = $this->Client_specification_model->get_client_speci_user($id);
        //$all_users = $this->Users_model->get_specific_user_by_id($creator_data->created_by);
        // roles : 1. Administration, 2. QA
        // $user_data = $this->Users_model->get_user_by_role(1);


        $notification[] = array(
            'record_id' => $id,
            'ref_number' => $creator_data->arc_specific_reference_no,
            'user_id' => $creator_data->created_by,
            'module_id' => 'client_specification',
            'action_type' => 'senditback',
            'added_by' => $this->session->userdata('id'),
            'is_read' => '0',
        );

        if (count($notification) > 0) {
            $this->Dashbord->add_notification($notification);
        }
    }

    public function send_specification_for_approve()
    {
        $id = $this->input->post('specification_id');
        $data = array('is_review' => '0', 'is_edit' => '0', 'is_confirm' => '0', 'applied_for_confirm' => '1');
        $review = array(
            'table_name' => 'client_specification',
            'record_id' => $id,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($this->input->post('arc_specific_reference_no')) . ' - sent for approval.',
            'created' => date('Y-m-d H:i:s', time())
        );


        $creator_data = $this->Client_specification_model->get_client_speci_user($id);
        //$all_users = $this->Users_model->get_specific_user_by_id($creator_data->created_by);
        // roles : 1. Administration, 2. QA
        $all_users = $this->Users_model->get_user_by_role('2');


        foreach ($all_users as $user) {


            $notification[] = array(
                'record_id' => $id,
                'ref_number' => $creator_data->arc_specific_reference_no,
                'user_id' => $user->id,
                'module_id' => 'client_specification',
                'action_type' => 'sentforapproval',
                'added_by' => $this->session->userdata('id'),
                'is_read' => '0',
            );
        }
        if (count($notification) > 0) {
            $this->Dashbord->add_notification($notification);
        }

        echo $this->Client_specification_model->send_specification_for_approve($id, $data, $review);
    }

    public function no_new_version()
    {
        $specification_id = $this->input->post('specification_id');
        $approved_by = $this->input->post('approved_by');
        $data = array('is_review' => '0', 'is_edit' => '1', 'is_confirm' => '1', 'is_previous_confirm' => '1', 'applied_for_confirm' => '0', 'approved_by' => $approved_by);
        $review = array(
            'table_name' => 'client_specification',
            'record_id' => $specification_id,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($this->input->post('arc_specific_reference_no')) . ' - approved.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Client_specification_model->confirm_specification_review($specification_id, $data, $review);
        $max_version = $this->Client_specification_model->max_version($specification_id);
        $max = '';
        foreach ($max_version as $version) {
            $max = $version->version;
        }
        $new_records_version_assign = $this->Client_specification_model->new_records_version_assign($specification_id, $max);
    }

    public function confirm_specification_review()
    {
        $specification_id = $this->input->post('specification_id');
        $approved_by = $this->input->post('approved_by');
        $data = array('is_review' => '0', 'is_edit' => '1', 'is_confirm' => '1', 'is_previous_confirm' => '1', 'applied_for_confirm' => '0', 'approved_by' => $approved_by);
        $review = array(
            'table_name' => 'client_specification',
            'record_id' => $specification_id,
            'comment' => $this->input->post('review'),
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($this->input->post('arc_specific_reference_no')) . ' - approved.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Client_specification_model->confirm_specification_review($specification_id, $data, $review);
        $max_version = $this->Client_specification_model->max_version($specification_id);
        $max = '';
        foreach ($max_version as $version) {
            $max = $version->version + 1;
        }
        $old_client_specific_reference_no = "";
        $old_client_method_reference_no = "";
        $arc_specific_reference_no = "";
        $arc_method_reference_no = "";

        $versions = array(
            'client_specification_id' => $specification_id,
            'version' => $max,
            'old_client_specific_reference_no' => $old_client_specific_reference_no,
            'old_client_method_reference_no' => $old_client_method_reference_no,
            'old_arc_specific_reference_no' => $arc_specific_reference_no,
            'old_arc_method_reference_no' => $arc_method_reference_no
        );

        $add_version = $this->Client_specification_model->add_version($specification_id, $versions);
        $new_records_version_assign = $this->Client_specification_model->new_records_version_assign($specification_id, $max);
    }

    public function add_method_specification_master()
    {
        $specification_id = trim($this->input->post('specification_id'));
        $specification_name = trim($this->input->post('specification_name'));
        $test_name = $this->Client_specification_model->add_check_existing_test($specification_id, $specification_name);
        if ($test_name == 'TRUE') {
            $client_speci = $this->add_client_specification();
            $data = array(
                'specification_id' => $specification_id,
                'specification_name' => $specification_name,
                'specification_description' => trim($this->input->post('specification_description')),
                'specification_unit' => trim($this->input->post('specification_unit')),
                'specification_input_type' => trim($this->input->post('specification_input_type')),
                'input_text' => trim($this->input->post('input_text')),
                'maximum_val' => trim($this->input->post('maximum_val')),
                'minimum_val' => trim($this->input->post('minimum_val')),
                'order' => trim($this->input->post('order'))
            );


            $versions_exists = $this->Client_specification_model->check_first_version_exists($specification_id);
            if ($versions_exists == "TRUE") {

                $versions = array(
                    'client_specification_id' => $specification_id,
                    'version' => 1
                );
                $versions = array('client_specification_id' => $specification_id, 'version' => '1');
                $this->Client_specification_model->add_version($specification_id, $versions);
            }

            $last_spec_id = $this->Client_specification_model->add_method_specification_master($data, $specification_id, $client_speci);
            $return_array = array('test_status' => $test_name, 'specification_id' => $last_spec_id, 'specification_name' => $specification_name);
            echo json_encode($return_array);
        } else {
            $return_array = array('test_status' => $test_name);
            echo json_encode($return_array);
        }
    }

    public function add_method_specification_child_master()
    {
        $data = array(
            'specification_master_id' => trim($this->input->post('specification_master_id')),
            'specification_id' => trim($this->input->post('specification_id')),
            'specification_name' => trim($this->input->post('specification_name')),
            'specification_description' => trim($this->input->post('specification_description')),
            'specification_unit' => trim($this->input->post('specification_unit')),
            'specification_input_type' => trim($this->input->post('specification_input_type')),
            'input_text' => trim($this->input->post('input_text')),
            'maximum_val' => trim($this->input->post('maximum_val')),
            'minimum_val' => trim($this->input->post('minimum_val'))
        );
        echo $this->Client_specification_model->add_method_specification_child_master($data);
        if ($this->input->post('is_previous_confirm') === '1') {
            $comment = array(
                'table_name' => 'client_specification',
                'record_id' => trim($this->input->post('specification_id')),
                'user_id' => $this->session->userdata('id'),
                'activity' => trim($this->input->post('arc_specific_reference_no')) . ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Client_specification_model->enter_comment($comment);
        }
    }

    function view($id)
    {
        $this->layouts->add_include_js("js/icheck.min.js");
        $this->layouts->add_include_css("css/iCheck/all.css");

        $data['units'] = $this->Client_products_model->get_units();
        $data['clients'] = $this->Client_products_model->get_clients();

        $client_speci = $this->Client_specification_model->get_client_speci($id);
        $data['client_product'] = $this->Client_specification_model->add_time_clients_product($client_speci->client_id);
        $tests = array();
        $method_specification = '';
        $client_specification = $this->Client_specification_model->edit_get_client_specification($id);

        if (count($client_specification) >= 1) {
            foreach ($client_specification as $test) {
                $specification_master_id = $test->specification_master_id;
                $specification_id = $test->specification_id;
                $method_specification = $this->Client_specification_model->edit_get_method_speci($specification_master_id, $specification_id);
                $sub_tests = [];

                if (count($method_specification) >= 1) {
                    foreach ($method_specification as $ms) {
                        $sub_tests[] = array(
                            'child_specification_master_id' => $ms->child_specification_master_id,
                            'specification_master_id' => $ms->specification_master_id,
                            'specification_id' => $ms->specification_id,
                            'specification_name' => $ms->specification_name,
                            'specification_description' => $ms->specification_description,
                            'specification_unit' => $ms->short_name,
                            'specification_input_type' => $ms->specification_input_type,
                            'input_text' => $ms->input_text,
                            'maximum_val' => $ms->maximum_val,
                            'minimum_val' => $ms->minimum_val,
                        );
                    }
                } else {
                    $sub_tests[] = array(
                        'child_specification_master_id' => '',
                        'specification_master_id' => '',
                        'specification_id' => '',
                        'specification_name' => '',
                        'specification_description' => '',
                        'specification_unit' => '',
                        'specification_input_type' => '',
                        'input_text' => '',
                        'maximum_val' => '',
                        'minimum_val' => '',
                    );
                }

                $tests[] = array(
                    'ms_specification_id' => $test->ms_specification_id,
                    'specification_master_id' => $test->specification_master_id,
                    'specification_name' => $test->specification_name,
                    'specification_description' => $test->specification_description,
                    'specification_unit' => $test->short_name,
                    'specification_input_type' => $test->specification_input_type,
                    'input_text' => $test->input_text,
                    'maximum_val' => $test->maximum_val,
                    'minimum_val' => $test->minimum_val,
                    'ms_specification_id' => $test->ms_specification_id,
                    'created_by' => $test->created_by,
                    'is_review' => $test->is_review,
                    'is_confirm' => $test->is_confirm,
                    'applied_for_confirm' => $test->applied_for_confirm,
                    'is_previous_confirm' => $test->is_previous_confirm,
                    'is_edit' => $test->is_edit,
                    'order' => $test->order,
                    'sub_tests' => $sub_tests
                );
            }
        } else {
            $sub_tests = [];
            $tests[] = array(
                'ms_specification_id' => '',
                'specification_master_id' => '',
                'specification_name' => '',
                'specification_description' => '',
                'specification_unit' => '',
                'specification_input_type' => '',
                'input_text' => '',
                'maximum_val' => '',
                'minimum_val' => '',
                'ms_specification_id' => '',
                'created_by' => '',
                'is_review' => '',
                'is_confirm' => '',
                'applied_for_confirm' => '',
                'is_previous_confirm' => '',
                'is_edit' => '',
                'order' => '',
                'sub_tests' => $sub_tests
            );
        }

        $data['return_data'] = array(
            'specification_id' => $client_speci->specification_id,
            'product_id' => $client_speci->product_id,
            'client_specific_reference_no' => $client_speci->client_specific_reference_no,
            'client_method_reference_no' => $client_speci->client_method_reference_no,
            'arc_specific_reference_no' => $client_speci->arc_specific_reference_no,
            'arc_method_reference_no' => $client_speci->arc_method_reference_no,
            'client_id' => $client_speci->client_id,
            'created_by' => $client_speci->created_by,
            'barcode' => $client_speci->barcode,
            'is_review' => $client_speci->is_review,
            'is_confirm' => $client_speci->is_confirm,
            'applied_for_confirm' => $client_speci->applied_for_confirm,
            'is_edit' => $client_speci->is_edit,
            'is_previous_confirm' => $client_speci->is_previous_confirm,
            'c_id' => $client_speci->c_id,
            'c_name' => $client_speci->c_name,
            'p_id' => $client_speci->p_id,
            'p_name' => $client_speci->p_name,
            'tests' => $tests
        );
        //        echo '<pre>';
        //        print_r($data['return_data']);
        //        echo '</pre>';
        //        echo '<pre>';
        //        print_r($tests);
        //        echo '</pre>';

        $data['permissions'] = $this->Client_specification_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->edit_rec === '1' || $data['permissions']->review_cs === '1' || $data['permissions']->view_rec) {
            $this->layouts->view("client_specification_viewinfo", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function edit($id)
    {
        $this->layouts->add_include_js("js/icheck.min.js");
        $this->layouts->add_include_css("css/iCheck/all.css");

        $data['units'] = $this->Client_products_model->get_units();
        $data['clients'] = $this->Client_products_model->get_clients();

        $client_speci = $this->Client_specification_model->get_client_speci($id);


        $data['client_product'] = $this->Client_specification_model->add_time_clients_product($client_speci->client_id);
        $tests = array();
        $method_specification = '';
        $client_specification = $this->Client_specification_model->edit_get_client_specification($id);

        if (count($client_specification) >= 1) {
            foreach ($client_specification as $test) {
                $specification_master_id = $test->specification_master_id;
                $specification_id = $test->specification_id;
                $method_specification = $this->Client_specification_model->edit_get_method_speci($specification_master_id, $specification_id);
                $sub_tests = [];

                if (count($method_specification) >= 1) {
                    foreach ($method_specification as $ms) {
                        $sub_tests[] = array(
                            'child_specification_master_id' => $ms->child_specification_master_id,
                            'specification_master_id' => $ms->specification_master_id,
                            'specification_id' => $ms->specification_id,
                            'specification_name' => $ms->specification_name,
                            'specification_description' => $ms->specification_description,
                            'specification_unit' => $ms->short_name,
                            'specification_input_type' => $ms->specification_input_type,
                            'input_text' => $ms->input_text,
                            'maximum_val' => $ms->maximum_val,
                            'minimum_val' => $ms->minimum_val,
                        );
                    }
                } else {
                    $sub_tests[] = array(
                        'child_specification_master_id' => '',
                        'specification_master_id' => '',
                        'specification_id' => '',
                        'specification_name' => '',
                        'specification_description' => '',
                        'specification_unit' => '',
                        'specification_input_type' => '',
                        'input_text' => '',
                        'maximum_val' => '',
                        'minimum_val' => '',
                    );
                }

                $tests[] = array(
                    'ms_specification_id' => $test->ms_specification_id,
                    'specification_master_id' => $test->specification_master_id,
                    'specification_name' => $test->specification_name,
                    'specification_description' => $test->specification_description,
                    'specification_unit' => $test->short_name,
                    'specification_input_type' => $test->specification_input_type,
                    'input_text' => $test->input_text,
                    'maximum_val' => $test->maximum_val,
                    'minimum_val' => $test->minimum_val,
                    'ms_specification_id' => $test->ms_specification_id,
                    'created_by' => $test->created_by,
                    'is_review' => $test->is_review,
                    'is_confirm' => $test->is_confirm,
                    'applied_for_confirm' => $test->applied_for_confirm,
                    'is_previous_confirm' => $test->is_previous_confirm,
                    'is_edit' => $test->is_edit,
                    'order' => $test->order,
                    'sub_tests' => $sub_tests
                );
            }
        } else {
            $sub_tests = [];
            $tests[] = array(
                'ms_specification_id' => '',
                'specification_master_id' => '',
                'specification_name' => '',
                'specification_description' => '',
                'specification_unit' => '',
                'specification_input_type' => '',
                'input_text' => '',
                'maximum_val' => '',
                'minimum_val' => '',
                'ms_specification_id' => '',
                'created_by' => '',
                'is_review' => '',
                'is_confirm' => '',
                'applied_for_confirm' => '',
                'is_previous_confirm' => '',
                'is_edit' => '',
                'order' => '',
                'sub_tests' => $sub_tests
            );
        }

        $data['return_data'] = array(
            'specification_id' => $client_speci->specification_id,
            'product_id' => $client_speci->product_id,
            'client_specific_reference_no' => $client_speci->client_specific_reference_no,
            'client_method_reference_no' => $client_speci->client_method_reference_no,
            'arc_specific_reference_no' => $client_speci->arc_specific_reference_no,
            'arc_method_reference_no' => $client_speci->arc_method_reference_no,
            'client_id' => $client_speci->client_id,
            'created_by' => $client_speci->created_by,
            'barcode' => $client_speci->barcode,
            'is_review' => $client_speci->is_review,
            'is_confirm' => $client_speci->is_confirm,
            'applied_for_confirm' => $client_speci->applied_for_confirm,
            'is_edit' => $client_speci->is_edit,
            'is_previous_confirm' => $client_speci->is_previous_confirm,
            'c_id' => $client_speci->c_id,
            'c_name' => $client_speci->c_name,
            'p_id' => $client_speci->p_id,
            'p_name' => $client_speci->p_name,
            'tests' => $tests
        );
        //        echo '<pre>';
        //        print_r($data['return_data']);
        //        echo '</pre>';
        //        echo '<pre>';
        //        print_r($tests);
        //        echo '</pre>';

        $data['permissions'] = $this->Client_specification_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->edit_rec === '1' || $data['permissions']->review_cs === '1' || $data['permissions']->view_rec) {
            $this->layouts->view("client_specification_edit", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function autocomplete()
    {
        $search = $this->input->post('queryString');
        $query = $this->Client_specification_model->get_autocomplete($search);
        echo '<ul class="result_list">';
        foreach ($query as $row):
            echo "<li class='autosuggest_value'>" . $row->specification_name . "</li>";
        endforeach;
        echo '</ul>';
    }

    public function update_client_specification_master()
    {
        $id = trim($this->input->post('specification_id'));
        $is_previous_confirm = trim($this->input->post('is_previous_confirm'));
        $data = array(
            'product_id' => trim($this->input->post('product_id')),
            'client_specific_reference_no' => trim($this->input->post('client_specific_reference_no')),
            'client_method_reference_no' => trim($this->input->post('client_method_reference_no')),
            'arc_specific_reference_no' => trim($this->input->post('arc_specific_reference_no')),
            'arc_method_reference_no' => trim($this->input->post('arc_method_reference_no')),
            'client_id' => trim($this->input->post('client_id')),
            'updated' => date('Y-m-d H:i:s', time())
        );
        echo $this->Client_specification_model->update_client_specification_master($id, $data);

        $all_users = $this->Users_model->get_all_user();
        // roles : 1. Administration, 2. QA
        // $user_data = $this->Users_model->get_user_by_role(1);
        foreach ($all_users as $user) {
            if ($user->id != $this->session->userdata('id')) {
                $notification[] = array(
                    'record_id' => $id,
                    'ref_number' => trim($this->input->post('arc_specific_reference_no')),
                    'user_id' => $user->id,
                    'module_id' => 'client_specification',
                    'action_type' => 'update',
                    'added_by' => $this->session->userdata('id'),
                    'is_read' => '0',
                );
            }
        }
        if (count($notification) > 0) {
            $this->Dashbord->add_notification($notification);
        }

        if ($is_previous_confirm === '1') {
            $comment = array(
                'table_name' => 'client_specification_master',
                'record_id' => $id,
                'user_id' => $this->session->userdata('id'),
                'activity' => trim($this->input->post('arc_specific_reference_no')) . ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );
            //            $this->Client_specification_model->enter_comment($comment);
        }
    }

    public function update_method_specification_master()
    {
        $this->update_client_specification_master();
        $specification_master_id = trim($this->input->post('specification_master_id'));
        $is_previous_confirm = trim($this->input->post('is_previous_confirm'));
        $specification_id = trim($this->input->post('specification_id'));
        $specification_name = trim($this->input->post('specification_name'));
        $test_name = $this->Client_specification_model->update_check_existing_test($specification_id, $specification_name);
        if ($test_name == 'TRUE') {
            $data = array(
                'specification_id' => $specification_id,
                'specification_name' => $specification_name,
                'specification_description' => trim($this->input->post('specification_description')),
                'specification_unit' => trim($this->input->post('specification_unit')),
                'specification_input_type' => trim($this->input->post('specification_input_type')),
                'input_text' => trim($this->input->post('input_text')),
                'maximum_val' => trim($this->input->post('maximum_val')),
                'minimum_val' => trim($this->input->post('minimum_val')),
                'order' => trim($this->input->post('order')),

            );
            $operations = array('is_edit' => '1', 'is_review' => '0', 'applied_for_confirm' => '0', 'updated' => date('Y-m-d H:i:s', time()));
            $last_spec_id = $this->Client_specification_model->update_method_specification_master($data, $specification_id, $operations);
            $return_array = array('test_status' => $test_name, 'specification_id' => $last_spec_id, 'specification_name' => $specification_name);
            echo json_encode($return_array);
            if ($is_previous_confirm === '1') {
                $comment = array(
                    'table_name' => 'client_specification',
                    'record_id' => $specification_id,
                    'user_id' => $this->session->userdata('id'),
                    'activity' => trim($this->input->post('arc_specific_reference_no')) . ' updated.',
                    'created' => date('Y-m-d H:i:s', time())
                );
                $this->Client_specification_model->enter_comment($comment);
            }
        } else {
            $return_array = array('test_status' => $test_name);
            echo json_encode($return_array);
        }
    }

    function delete_client_specification()
    {
        $specification_id = $this->input->post('specification_id');
        $arc_specific_reference_no = trim($this->input->post('arc_specific_reference_no'));
        $data = array('is_delete' => '1');
        $a = $this->Client_specification_model->delete_client_specification($specification_id, $data);
        $comment = array(
            'table_name' => 'client_specification',
            'record_id' => $specification_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $arc_specific_reference_no . ' deleted.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Client_specification_model->enter_comment($comment);
    }

    function delete_method_specification_master()
    {
        $specification_id = $this->input->post('specification_id');
        $id = $this->input->post('specification_master_id');
        $arc_specific_reference_no = trim($this->input->post('arc_specific_reference_no'));
        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $data = array('is_delete' => '1');
        $a = $this->Client_specification_model->delete_method_specification_master($id, $data);
        echo json_encode($a);
        if ($is_previous_confirm === '1') {
            $comment = array(
                'table_name' => 'client_specification',
                'record_id' => $specification_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => $arc_specific_reference_no . ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Client_specification_model->enter_comment($comment);
        }
    }

    function delete_method_specification_child_master()
    {
        $specification_id = $this->input->post('specification_id');
        echo $id = $this->input->post('specification_child_master_id');
        $is_previous_confirm = $this->input->post('is_previous_confirm');
        $arc_specific_reference_no = trim($this->input->post('arc_specific_reference_no'));
        $data = array('is_delete' => '1');
        $this->Client_specification_model->delete_method_specification_child_master($id, $data);
        if ($is_previous_confirm === '1') {
            $comment = array(
                'table_name' => 'client_specification',
                'record_id' => $specification_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => $arc_specific_reference_no . ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Client_specification_model->enter_comment($comment);
        }
    }

    function enter_result($arc_inv_id, $specification_id)
    {
        $this->layouts->add_include_js("js/icheck.min.js");
        $this->layouts->add_include_css("css/iCheck/all.css");


        $data['arc_inv_id'] = $arc_inv_id;
        $data['specification_id'] = $specification_id;
        //        if($this->session->userdata('is_sys_admin') == 1){
        // echo "start1..".date('d-m-Y H:i:s');
        //        }
        $data['arc_inv_data'] = $this->Client_specification_model->get_arc_inv_data($arc_inv_id);

        $version = $data['arc_inv_data']->specification_version;
        $isOldVersion = 0;
        //        if ($this->session->userdata('is_sys_admin') == 1) {
        $latestVersions = $this->Client_specification_model->max_version($specification_id);
        if (!empty($latestVersions)) {
            $latestVersions = $latestVersions[0];
            //                echo "<pre>" . print_r($latestVersions,true) . "</pre>";
            //                echo "....".$version."...".$latestVersions->version."...";
            if ($version < $latestVersions->version) {
                $isOldVersion = 1;
            }
        }
        //            echo "....Version.." . $isOldVersion . "<br />";
        // echo "start2..".date('d-m-Y H:i:s');
        //        }
        $data['units'] = $this->Client_products_model->get_units();
        //        if($this->session->userdata('is_sys_admin') == 1){
        // echo "start3..".date('d-m-Y H:i:s');
        //        }
        $data['clients'] = $this->Client_products_model->get_clients();
        //        if($this->session->userdata('is_sys_admin') == 1){
        // echo "start4..".date('d-m-Y H:i:s');
        //        }
        $data['client_product'] = $this->Client_specification_model->get_client_product();

        //        if($this->session->userdata('is_sys_admin') == 1){
        // echo "start5..".date('d-m-Y H:i:s');
        //        }
        $client_speci = $this->Client_specification_model->get_client_speci($specification_id);
        $tests = array();
        $method_specification = '';

        /* echo "Specification ID " . $specification_id . '<br>';
          echo "Specification Version " . $version; */

        /* commented by vipul on 24-02-2020 */
        //        if($this->session->userdata('is_sys_admin') == 1){
        // echo "start6..".date('d-m-Y H:i:s');
        //        }
        $method_specification_master = array();
        if ($this->session->userdata('is_sys_admin') == 1) {
            //            echo "came here <br />";
            $method_specification_master = $this->Client_specification_model->get_client_specification($specification_id, $version, $arc_inv_id, $isOldVersion, 0);
        } else {
            $method_specification_master = $this->Client_specification_model->get_client_specification($specification_id, $version, $arc_inv_id, $isOldVersion, 0);
        }
        //        $method_specification_master = $this->Client_specification_model_new->get_client_specification($specification_id, $version, $arc_inv_id);


        if (count($method_specification_master) >= 1) {
            foreach ($method_specification_master as $test) {
                $specification_master_id = $test->specification_master_id;
                $method_specification_child = array();
                if ($this->session->userdata('is_sys_admin') == 1) {
                    //                    echo "came here 1<br />";
                    $method_specification_child = $this->Client_specification_model->get_method_speci($specification_master_id, $version, $arc_inv_id, $isOldVersion, 0);
                } else {
                    /* commented by vipul on 24-02-2020 */
                    $method_specification_child = $this->Client_specification_model->get_method_speci($specification_master_id, $version, $arc_inv_id, $isOldVersion, 0);
                    //                $method_specification_child = $this->Client_specification_model_new->get_method_speci($specification_master_id, $version, $arc_inv_id);
                }
                /* commented by vipul on 24-02-2020 */
                //                $method_specification_child = $this->Client_specification_model->get_method_speci($specification_master_id, $version, $arc_inv_id);
                //                $method_specification_child = $this->Client_specification_model_new->get_method_speci($specification_master_id, $version, $arc_inv_id);
                $sub_tests = [];
                //                echo '<pre>';
                //                print_r($method_specification);
                //                echo '</pre>';
                if (count($method_specification_child) >= 1) {
                    foreach ($method_specification_child as $ms) {
                        if ($ms->arc_inv_id == $arc_inv_id) {
                            $sub_tests[] = array(
                                'child_specification_master_id' => $ms->child_specification_master_id,
                                'specification_master_id' => $ms->specification_master_id,
                                'specification_id' => $ms->specification_id,
                                'specification_name' => $ms->specification_name,
                                'specification_description' => $ms->specification_description,
                                'specification_unit' => $ms->short_name,
                                'specification_input_type' => $ms->specification_input_type,
                                'input_text' => $ms->input_text,
                                'maximum_val' => $ms->maximum_val,
                                'minimum_val' => $ms->minimum_val,
                                'result' => $ms->method_result,
                                'status' => $ms->method_status
                            );
                        } else {
                            $sub_tests[] = array(
                                'child_specification_master_id' => $ms->child_specification_master_id,
                                'specification_master_id' => $ms->specification_master_id,
                                'specification_id' => $ms->specification_id,
                                'specification_name' => $ms->specification_name,
                                'specification_description' => $ms->specification_description,
                                'specification_unit' => $ms->short_name,
                                'specification_input_type' => $ms->specification_input_type,
                                'input_text' => $ms->input_text,
                                'maximum_val' => $ms->maximum_val,
                                'minimum_val' => $ms->minimum_val,
                                'result' => "",
                                'status' => ""
                            );
                        }
                    }
                } else {
                    $sub_tests[] = array(
                        'child_specification_master_id' => '',
                        'specification_master_id' => '',
                        'specification_id' => '',
                        'specification_name' => '',
                        'specification_description' => '',
                        'specification_unit' => '',
                        'specification_input_type' => '',
                        'input_text' => '',
                        'maximum_val' => '',
                        'minimum_val' => '',
                        'result' => '',
                        'status' => ''
                    );
                }

                if ($test->arc_inv_id == $arc_inv_id) {
                    $tests[] = array(
                        'ms_specification_id' => $test->ms_specification_id,
                        'specification_master_id' => $test->specification_master_id,
                        'specification_name' => $test->specification_name,
                        'specification_description' => $test->specification_description,
                        'specification_unit' => $test->short_name,
                        'specification_input_type' => $test->specification_input_type,
                        'input_text' => $test->input_text,
                        'maximum_val' => $test->maximum_val,
                        'minimum_val' => $test->minimum_val,
                        'ms_specification_id' => $test->ms_specification_id,
                        'created_by' => $data['arc_inv_data']->created_by,
                        'is_review' => $test->is_review,
                        'is_confirm' => $test->is_confirm,
                        'is_previous_confirm' => $test->is_previous_confirm,
                        'sent_for_review' => $data['arc_inv_data']->sent_for_review,
                        'result_confirmed' => $data['arc_inv_data']->result_confirmed,
                        'is_result' => $data['arc_inv_data']->is_result,
                        'is_edit' => $test->is_edit,
                        'comment' => $data['arc_inv_data']->comment,
                        'applied_for_result_approval' => $data['arc_inv_data']->applied_for_result_approval,
                        'order' => $test->order,
                        'result' => $test->method_result,
                        'status' => $test->method_status,
                        'sub_tests' => $sub_tests
                    );
                } else {
                    $tests[] = array(

                        'ms_specification_id' => $test->ms_specification_id,
                        'specification_master_id' => $test->specification_master_id,
                        'specification_name' => $test->specification_name,
                        'specification_description' => $test->specification_description,
                        'specification_unit' => $test->short_name,
                        'specification_input_type' => $test->specification_input_type,
                        'input_text' => $test->input_text,
                        'maximum_val' => $test->maximum_val,
                        'minimum_val' => $test->minimum_val,
                        'ms_specification_id' => $test->ms_specification_id,
                        'created_by' => $data['arc_inv_data']->created_by,
                        'is_review' => $test->is_review,
                        'is_confirm' => $test->is_confirm,
                        'is_previous_confirm' => $test->is_previous_confirm,
                        'sent_for_review' => $data['arc_inv_data']->sent_for_review,
                        'result_confirmed' => $data['arc_inv_data']->result_confirmed,
                        'is_result' => $data['arc_inv_data']->is_result,
                        'is_edit' => $test->is_edit,
                        'comment' => $data['arc_inv_data']->comment,
                        'applied_for_result_approval' => $data['arc_inv_data']->applied_for_result_approval,
                        'order' => $test->order,
                        'result' => "",
                        'status' => "",
                        'sub_tests' => $sub_tests
                    );
                }
            }
        } else {
            $sub_tests = [];
            $tests[] = array(
                'ms_specification_id' => '',
                'specification_master_id' => '',
                'specification_name' => '',
                'specification_description' => '',
                'specification_unit' => '',
                'specification_input_type' => '',
                'input_text' => '',
                'maximum_val' => '',
                'minimum_val' => '',
                'ms_specification_id' => '',
                'created_by' => '',
                'is_review' => '',
                'is_confirm' => '',
                'is_previous_confirm' => '',
                'sent_for_review' => '',
                'result_confirmed' => '',
                'is_result' => '',
                'applied_for_result_approval' => '',
                'is_edit' => '',
                'order' => '',
                'result' => '',
                'status' => '',
                'sub_tests' => $sub_tests
            );
        }
        $cs = $client_speci;
        /* foreach ($client_speci as $cs) {

          } */
        if ($cs->product_id == 55 || $cs->product_id == 56) {
            if ($version == 5) {
                //                if ($this->session->userdata('is_sys_admin') == 1) {
                $latestVersionsData = $this->Client_specification_model->get_old_version($specification_id, 5);
                if (!empty($latestVersionsData)) {
                    //                        echo "...<pre>" . print_r($latestVersionsData, true) . "</pre>";
                    $cs->client_specific_reference_no = $latestVersionsData->old_client_specific_reference_no;
                    $cs->client_method_reference_no = $latestVersionsData->old_client_method_reference_no;
                    $cs->arc_specific_reference_no = $latestVersionsData->old_arc_specific_reference_no;
                    $cs->arc_method_reference_no = $latestVersionsData->old_arc_method_reference_no;
                }

                //                }
            }
        }
        $data['return_data'] = array(
            'specification_id' => $cs->specification_id,
            'product_id' => $cs->product_id,
            'client_specific_reference_no' => $cs->client_specific_reference_no,
            'client_method_reference_no' => $cs->client_method_reference_no,
            'arc_specific_reference_no' => $cs->arc_specific_reference_no,
            'arc_method_reference_no' => $cs->arc_method_reference_no,
            'client_id' => $cs->client_id,
            'created_by' => $cs->created_by,
            'barcode' => $cs->barcode,
            'is_review' => $cs->is_review,
            'is_confirm' => $cs->is_confirm,
            'is_edit' => $cs->is_edit,
            'applied_for_result_approval' => $data['arc_inv_data']->applied_for_result_approval,
            'is_previous_confirm' => $cs->is_previous_confirm,
            'sent_for_review' => $data['arc_inv_data']->sent_for_review,
            'result_confirmed' => $data['arc_inv_data']->result_confirmed,
            'is_result' => $data['arc_inv_data']->is_result,
            'c_id' => $cs->c_id,
            'c_name' => $cs->c_name,
            'p_id' => $cs->p_id,
            'p_name' => $cs->p_name,
            'tests' => $tests
        );
        //        echo '<pre>';
        //        print_r($data['return_data']);
        //        echo '</pre>';
        //        echo '<pre>';
        //        print_r($tests);
        //        echo '</pre>';
        //        if($this->session->userdata('is_sys_admin') == 1){
        // echo "start8..".date('d-m-Y H:i:s');
        //        }
        $data['permissions'] = $this->Testing_tracker_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->enter_result === '1' || $this->session->userdata('is_sys_admin') == 1) {
            /* if($this->session->userdata('is_sys_admin') == 1){
                 $sections = array(
                     'session_data'  => FALSE,
                 );
                 $this->output->set_profiler_sections($sections);

                 $this->output->enable_profiler(TRUE);
             }*/
            $this->layouts->view("client_specification_result", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function review_generate_coa($arc_inv_id, $id)
    {
        $this->layouts->add_include_js("js/icheck.min.js");
        $this->layouts->add_include_css("css/iCheck/all.css");

        $data['arc_inv_id'] = $arc_inv_id;
        $data['specification_id'] = $id;
        $data['arc_inv_data'] = $this->Client_specification_model->get_arc_inv_data($arc_inv_id);

        $version = $data['arc_inv_data']->specification_version;

        $data['units'] = $this->Client_products_model->get_units();
        $data['clients'] = $this->Client_products_model->get_clients();
        $data['client_product'] = $this->Client_specification_model->get_client_product();

        $client_speci = $this->Client_specification_model->get_client_speci($id);
        $tests = array();
        $method_specification = '';

        $isOldVersion = 0;
        $specification_id = $id;
        //        if ($this->session->userdata('is_sys_admin') == 1) {
        $latestVersions = $this->Client_specification_model->max_version($specification_id);
        if (!empty($latestVersions)) {
            $latestVersions = $latestVersions[0];
            //                echo "<pre>" . print_r($latestVersions,true) . "</pre>";
            //                echo "....".$version."...".$latestVersions->version."...";
            if ($version < $latestVersions->version) {
                $isOldVersion = 1;
            }
        }
        $method_specification_master = array();
        if ($this->session->userdata('is_sys_admin') == 1) {
            //            echo "came here <br />";
            $method_specification_master = $this->Client_specification_model->get_client_specification($specification_id, $version, $arc_inv_id, $isOldVersion, 0);
        } else {
            $method_specification_master = $this->Client_specification_model->get_client_specification($specification_id, $version, $arc_inv_id, $isOldVersion, 0);
        }
        /* commented by vipul on 24-02-2020 */
        //        $method_specification_master = $this->Client_specification_model->get_client_specification($id, $version, $arc_inv_id);
        //        $method_specification_master = $this->Client_specification_model_new->get_client_specification($id, $version, $arc_inv_id);

        if (count($method_specification_master) >= 1) {
            foreach ($method_specification_master as $test) {

                $specification_master_id = $test->specification_master_id;
                $method_specification_child = array();
                if ($this->session->userdata('is_sys_admin') == 1) {
                    //                    echo "came here 1<br />";
                    $method_specification_child = $this->Client_specification_model->get_method_speci($specification_master_id, $version, $arc_inv_id, $isOldVersion, 0);
                } else {
                    /* commented by vipul on 24-02-2020 */
                    $method_specification_child = $this->Client_specification_model->get_method_speci($specification_master_id, $version, $arc_inv_id, $isOldVersion, 0);
                    //                $method_specification_child = $this->Client_specification_model_new->get_method_speci($specification_master_id, $version, $arc_inv_id);
                }


                /* commented by vipul on 24-02-2020 */
                //                $method_specification_child = $this->Client_specification_model->get_method_speci($specification_master_id, $version, $arc_inv_id);
                //                $method_specification_child = $this->Client_specification_model_new->get_method_speci($specification_master_id, $version, $arc_inv_id);
                $sub_tests = [];
                if (count($method_specification_child) >= 1) {
                    foreach ($method_specification_child as $ms) {
                        $sub_tests[] = array(
                            'child_specification_master_id' => $ms->child_specification_master_id,
                            'specification_master_id' => $ms->specification_master_id,
                            'specification_id' => $ms->specification_id,
                            'specification_name' => $ms->specification_name,
                            'specification_description' => $ms->specification_description,
                            'specification_unit' => $ms->short_name,
                            'specification_input_type' => $ms->specification_input_type,
                            'input_text' => $ms->input_text,
                            'maximum_val' => $ms->maximum_val,
                            'minimum_val' => $ms->minimum_val,
                            'result' => $ms->method_result,
                            'status' => $ms->method_status
                        );
                    }
                } else {
                    $sub_tests[] = array(
                        'child_specification_master_id' => '',
                        'specification_master_id' => '',
                        'specification_id' => '',
                        'specification_name' => '',
                        'specification_description' => '',
                        'specification_unit' => '',
                        'specification_input_type' => '',
                        'input_text' => '',
                        'maximum_val' => '',
                        'minimum_val' => '',
                        'result' => '',
                        'status' => ''
                    );
                }

                $tests[] = array(
                    'ms_specification_id' => $test->ms_specification_id,
                    'specification_master_id' => $test->specification_master_id,
                    'specification_name' => $test->specification_name,
                    'specification_description' => $test->specification_description,
                    'specification_unit' => $test->short_name,
                    'specification_input_type' => $test->specification_input_type,
                    'input_text' => $test->input_text,
                    'maximum_val' => $test->maximum_val,
                    'minimum_val' => $test->minimum_val,
                    'ms_specification_id' => $test->ms_specification_id,
                    'created_by' => $test->created_by,
                    'is_review' => $test->is_review,
                    'is_confirm' => $test->is_confirm,
                    'is_previous_confirm' => $test->is_previous_confirm,
                    'sent_for_review' => $data['arc_inv_data']->sent_for_review,
                    'result_confirmed' => $data['arc_inv_data']->result_confirmed,
                    'applied_for_result_approval' => $data['arc_inv_data']->applied_for_result_approval,
                    'comment' => $data['arc_inv_data']->comment,
                    'is_edit' => $test->is_edit,
                    'is_result' => $data['arc_inv_data']->is_result,
                    'order' => $test->order,
                    'result' => $test->method_result,
                    'status' => $test->method_status,
                    'sub_tests' => $sub_tests
                );
            }
        } else {
            $sub_tests = [];
            $tests[] = array(
                'ms_specification_id' => '',
                'specification_master_id' => '',
                'specification_name' => '',
                'specification_description' => '',
                'specification_unit' => '',
                'specification_input_type' => '',
                'input_text' => '',
                'maximum_val' => '',
                'minimum_val' => '',
                'ms_specification_id' => '',
                'created_by' => '',
                'is_review' => '',
                'is_confirm' => '',
                'is_previous_confirm' => '',
                'sent_for_review' => '',
                'result_confirmed' => '',
                'applied_for_result_approval' => '',
                'is_edit' => '',
                'is_result' => '',
                'order' => '',
                'result' => '',
                'status' => '',
                'sub_tests' => $sub_tests
            );
        }
        $cs = $client_speci;
        /* foreach ($client_speci as $cs) {

          } */

        if ($cs->product_id == 55 || $cs->product_id == 56) {
            if ($version == 5) {
                //                if ($this->session->userdata('is_sys_admin') == 1) {
                $latestVersionsData = $this->Client_specification_model->get_old_version($specification_id, 5);
                if (!empty($latestVersionsData)) {
                    //                        echo "...<pre>" . print_r($latestVersionsData, true) . "</pre>";
                    $cs->client_specific_reference_no = $latestVersionsData->old_client_specific_reference_no;
                    $cs->client_method_reference_no = $latestVersionsData->old_client_method_reference_no;
                    $cs->arc_specific_reference_no = $latestVersionsData->old_arc_specific_reference_no;
                    $cs->arc_method_reference_no = $latestVersionsData->old_arc_method_reference_no;
                }

                //                }
            }
        }
        $data['return_data'] = array(
            'specification_id' => $cs->specification_id,
            'product_id' => $cs->product_id,
            'client_specific_reference_no' => $cs->client_specific_reference_no,
            'client_method_reference_no' => $cs->client_method_reference_no,
            'arc_specific_reference_no' => $cs->arc_specific_reference_no,
            'arc_method_reference_no' => $cs->arc_method_reference_no,
            'client_id' => $cs->client_id,
            'created_by' => $cs->created_by,
            'barcode' => $cs->barcode,
            'is_review' => $cs->is_review,
            'is_confirm' => $cs->is_confirm,
            'comment' => $data['arc_inv_data']->comment,
            'is_edit' => $cs->is_edit,
            'is_previous_confirm' => $cs->is_previous_confirm,
            'sent_for_review' => $data['arc_inv_data']->sent_for_review,
            'result_confirmed' => $data['arc_inv_data']->result_confirmed,
            'applied_for_result_approval' => $data['arc_inv_data']->applied_for_result_approval,
            'is_result' => $data['arc_inv_data']->is_result,
            'c_id' => $cs->c_id,
            'c_name' => $cs->c_name,
            'p_id' => $cs->p_id,
            'p_name' => $cs->p_name,
            'tests' => $tests
        );
        //        echo '<pre>';
        //        print_r($data['return_data']);
        //        echo '</pre>';
        //        echo '<pre>';
        //        print_r($tests);
        //        echo '</pre>';

        $data['permissions'] = $this->Testing_tracker_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->review_coa === '1' || $data['permissions']->approve_coa === '1') {
            $this->layouts->view("review_generate_coa", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function enter_all_result()
    {
        $arc_inv_id = $this->input->post('arc_inv_id');
        $comment = $this->input->post('comment');
        $master_data['master_id'] = $this->input->post('master_id');
        $master_data['result'] = $this->input->post('master_result');
        $master_data['status'] = $this->input->post('master_status');

        $child_data['child_id'] = $this->input->post('child_id');
        $child_data['result'] = $this->input->post('child_result');
        $child_data['status'] = $this->input->post('child_status');

        //        $data = array('is_result' => '0');

        $this->Client_specification_model->enter_all_result($arc_inv_id, $master_data, $child_data, $comment);
    }
}
