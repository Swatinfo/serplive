<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Test_review extends Secure_area
{
    function __construct() {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }
        $this->layouts->set_title(PRODUCT_NAME ." Management:TestReview");

        $this->layouts
                ->add_include_css("css/bootstrap.min.css")
                ->add_include_css("fonts/font-awesome-4/css/font-awesome.min.css")
                ->add_include_css("css/AdminLTE.min.css")
                ->add_include_css("css/skin-blue.min.css")
                ->add_include_css("css/sweetalert/dist/sweetalert.css")
                ->add_include_css("css/sweetalert/themes/facebook/facebook.css");

        $this->layouts
                ->add_include_js("js/jquery.js")
                ->add_include_js("js/validate.js")
                 ->add_include_js("css/sweetalert/dist/sweetalert.min.js")
                ->add_include_js("js/bootstrap.min.js")
                ->add_include_js("js/app.min.js");
    }

    public function index() {
        $this->layouts->add_include_css("css/datatable/dataTables.bootstrap.css");

        $this->layouts
                ->add_include_js("js/datatable/jquery.dataTables.min.js")
                ->add_include_js("js/datatable/dataTables.bootstrap.min.js");

        $data['client_specification'] = $this->Test_review_model->get_all_client_specification();
        $this->layouts->view("test_review_view", array(), $data, true);
    }
//    public function check_client_product()
//    {
//        $product_id = trim($this->input->post('product_id'));
//        $client_id = trim($this->input->post('client_id'));
//        if($specification_id = trim($this->input->post('specification_id')))
//        {
//            echo $this->Client_specification_model->edit_check_client_product($product_id,$client_id,$specification_id);
//        }
//        else
//        {
//            echo $this->Client_specification_model->check_client_product($product_id,$client_id);
//        }
//    }
//    public function add() {
//        $this->layouts->add_include_js("js/icheck.min.js");
//        $this->layouts->add_include_css("css/iCheck/all.css");
//
//        $data['units'] = $this->Client_products_model->get_units();
//        $data['clients'] = $this->Client_products_model->get_clients();
//        $data['client_product'] = $this->Client_specification_model->get_client_product();
//        $this->layouts->view("client_specification_add", array(), $data, true);
//    }
//
//    function add_client_specification() {
//        return $data = array(
//            'product_id' => trim($this->input->post('product_id')),
//            'client_specific_reference_no' => trim($this->input->post('client_specific_reference_no')),
//            'client_method_reference_no' => trim($this->input->post('client_method_reference_no')),
//            'arc_specific_reference_no' => trim($this->input->post('arc_specific_reference_no')),
//            'arc_method_reference_no' => trim($this->input->post('arc_method_reference_no')),
//            'client_id' => trim($this->input->post('client_id'))
//        );
//    }
//
//    public function add_client_specification_master() {
//        if ($this->input->post('specification_id') == '') {
//            $data = $this->add_client_specification();
//            echo $this->Client_specification_model->add_client_specification_master($data);
//        } else {
//            echo $this->input->post('specification_id');
//        }
//    }
//
//    public function send_review()
//    {
//        $id = $this->input->post('specification_id');
//        $data = array('is_review' => '1');
//        echo $this->Client_specification_model->send_review($id,$data);
//    }
//    public function add_method_specification_master() {
//        $specification_id = trim($this->input->post('specification_id'));
//        $specification_name = trim($this->input->post('specification_name'));
//        $test_name = $this->Client_specification_model->add_check_existing_test($specification_id, $specification_name);
//        if ($test_name == 'TRUE') {
//            $client_speci = $this->add_client_specification();
//            $data = array(
//                'specification_id' => $specification_id,
//                'specification_name' => $specification_name,
//                'specification_description' => trim($this->input->post('specification_description')),
//                'specification_unit' => trim($this->input->post('specification_unit')),
//                'specification_input_type' => trim($this->input->post('specification_input_type')),
//                'maximum_val' => trim($this->input->post('maximum_val')),
//                'minimum_val' => trim($this->input->post('minimum_val')),
//                'order' => trim($this->input->post('order'))
//            );
//            $last_spec_id = $this->Client_specification_model->add_method_specification_master($data, $specification_id, $client_speci);
//            $return_array = array('test_status' => $test_name, 'specification_id' => $last_spec_id, 'specification_name' => $specification_name);
//            echo json_encode($return_array);
//        } else {
//            $return_array = array('test_status' => $test_name);
//            echo json_encode($return_array);
//        }
//    }
//
//    public function add_method_specification_child_master() {
//        $data = array(
//            'specification_master_id' => trim($this->input->post('specification_master_id')),
//            'specification_id' => trim($this->input->post('specification_id')),
//            'specification_name' => trim($this->input->post('specification_name')),
//            'specification_description' => trim($this->input->post('specification_description')),
//            'specification_unit' => trim($this->input->post('specification_unit')),
//            'specification_input_type' => trim($this->input->post('specification_input_type')),
//            'maximum_val' => trim($this->input->post('maximum_val')),
//            'minimum_val' => trim($this->input->post('minimum_val'))
//        );
//        echo $this->Client_specification_model->add_method_specification_child_master($data);
//    }

    function view($id)
    {
        $data['units'] = $this->Client_products_model->get_units();
        $data['clients'] = $this->Client_products_model->get_clients();
        $data['client_product'] = $this->Client_specification_model->get_client_product();

        $client_speci = $this->Client_specification_model->get_client_speci($id);
        $tests = '';
        $method_specification = '';
        $client_specification = $this->Client_specification_model->get_client_specification($id);
        foreach ($client_specification as $test)
        {
            $specification_master_id = $test->specification_master_id;
            $method_specification = $this->Client_specification_model->get_method_speci($specification_master_id);
            $sub_tests = array();
            if(count($method_specification) >= 1)
            {
                foreach ($method_specification as $ms)
                {
                    $sub_tests[] = array(
                        'child_specification_master_id' => $ms->child_specification_master_id,
                        'specification_master_id' => $ms->specification_master_id,
                        'specification_id' => $ms->specification_id,
                        'specification_name' => $ms->specification_name,
                        'specification_description' => $ms->specification_description,
                        'specification_unit' => $ms->specification_unit,
                        'specification_input_type' => $ms->specification_input_type,
                        'maximum_val' => $ms->maximum_val,
                        'minimum_val' => $ms->minimum_val
                    );
                }
            }
            
            $tests[] = array(
                'ms_specification_id' => $test->ms_specification_id,
                'specification_master_id' => $test->specification_master_id,
                'specification_name' => $test->specification_name,
                'specification_description' => $test->specification_description,
                'specification_unit' => $test->specification_unit,
                'specification_input_type' => $test->specification_input_type,
                'maximum_val' => $test->maximum_val,
                'minimum_val' => $test->minimum_val,
                'order' => $test->order,
                'ms_specification_id' => $test->ms_specification_id,
                'sub_tests' => $sub_tests
            );
        }
        
        foreach ($client_speci as $cs)
        {}
            $data['return_data'] = array(
                'specification_id' => $cs->specification_id,
                'product_id' => $cs->product_id,
                'client_specific_reference_no' => $cs->client_specific_reference_no,
                'client_method_reference_no' => $cs->client_method_reference_no,
                'arc_specific_reference_no' => $cs->arc_specific_reference_no,
                'arc_method_reference_no' => $cs->arc_method_reference_no,
                'client_id' => $cs->client_id,
                'barcode' => $cs->barcode,
                'is_review' => $cs->is_review,
                'is_confirm' => $cs->is_confirm,
                'c_id' => $cs->c_id,
                'c_name' => $cs->c_name,
                'p_id' => $cs->p_id,
                'p_name' => $cs->p_name,
                'tests' => $tests
            );
        $this->layouts->view("test_review_send", array(), $data, true);
    }
    
//    public function update_client_specification_master() {
//        $id = trim($this->input->post('specification_id'));
//        $data = array(
//            'product_id' => trim($this->input->post('product_id')),
//            'client_specific_reference_no' => trim($this->input->post('client_specific_reference_no')),
//            'client_method_reference_no' => trim($this->input->post('client_method_reference_no')),
//            'arc_specific_reference_no' => trim($this->input->post('arc_specific_reference_no')),
//            'arc_method_reference_no' => trim($this->input->post('arc_method_reference_no')),
//            'client_id' => trim($this->input->post('client_id'))
//        );
//        echo $this->Client_specification_model->update_client_specification_master($id,$data);
//    }
//    
//    public function update_method_specification_master() {
//        $this->update_client_specification_master();
//        $specification_master_id = trim($this->input->post('specification_master_id'));
//        $specification_id = trim($this->input->post('specification_id'));
//        $specification_name = trim($this->input->post('specification_name'));
//        $test_name = $this->Client_specification_model->update_check_existing_test($specification_id, $specification_name);
//        if ($test_name == 'TRUE') {
//            $data = array(
//                'specification_id' => $specification_id,
//                'specification_name' => $specification_name,
//                'specification_description' => trim($this->input->post('specification_description')),
//                'specification_unit' => trim($this->input->post('specification_unit')),
//                'specification_input_type' => trim($this->input->post('specification_input_type')),
//                'maximum_val' => trim($this->input->post('maximum_val')),
//                'minimum_val' => trim($this->input->post('minimum_val')),
//                'order' => trim($this->input->post('order'))
//            );
//            $last_spec_id = $this->Client_specification_model->update_method_specification_master($data, $specification_id);
//            $return_array = array('test_status' => $test_name, 'specification_id' => $last_spec_id, 'specification_name' => $specification_name);
//            echo json_encode($return_array);
//        } else {
//            $return_array = array('test_status' => $test_name);
//            echo json_encode($return_array);
//        }
//    }
//
//    function delete_method_specification_master()
//    {
//        $id = $this->input->post('specification_master_id');
//        $data = array( 'is_delete' => '1' );
//        $a = $this->Client_specification_model->delete_method_specification_master($id,$data);
//        echo json_encode($a);
//    }
//    function delete_method_specification_child_master()
//    {
//        echo $id = $this->input->post('specification_child_master_id');
//        $data = array( 'is_delete' => '1' );
//        $this->Client_specification_model->delete_method_specification_child_master($id,$data);
//    }
}

?>