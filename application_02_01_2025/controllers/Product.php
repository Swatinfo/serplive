<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Product extends Secure_area
{

    function __construct()
    {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }
        $this->output->nocache();
        $this->layouts->set_title(PRODUCT_NAME ." Management:Product");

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
        $this->layouts->add_include_css("css/datatable/jquery.dataTables.css")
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

        $data['permissions'] = $this->Product_model->get_permissions($this->session->userdata('id'));
//        $data['product'] =  $this->Product_model->get_all_products();
//        $this->layouts->view("arc_product_view", array(), $data, true);
        $data['product'] = array();
        $data['materials'] = $this->Product_model->get_materials();
//        if ($this->session->userdata('id') == 1) {
        $data['arcProducts'] = $this->getProducts();


//            echo "<pre>".print_r($data['arcProducts'],true)."</pre>";
        foreach ($data['arcProducts'] as $infoKey => $p) {
            $p = (object)$p;
            $p_ori = $p;
            $pdate = "";
            $edate = "";
            if ($p->expiry_date !== "N.A" && $p->expiry_date !== "N A" && $p->expiry_date !== "N/A" && $p->expiry_date !== "N / A" && $p->expiry_date !== "n/a") {
                $ori = $p->expiry_date;
                $sdate = explode(".", trim($p->expiry_date));
                if (count($sdate) == 2) {
                    if (strlen($sdate[1]) == 2) {
                        $sdate[1] = "20" . $sdate[1];
                    }
                    $p->expiry_date = "01-" . $sdate[0] . "-" . $sdate[1];
                    $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                } else if (count($sdate) == 3) {
//                                            print_r($sdate);
                    if (strlen($sdate[2]) == 2) {
                        $sdate[2] = "20" . $sdate[2];
                    }
                    $p->expiry_date = "01-" . $sdate[1] . "-" . $sdate[2];
                    $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                }

                $new_sdate = str_replace(" ", "-", trim($p->expiry_date));
                $new_sdate = explode("-", $new_sdate);
                if (count($new_sdate) == 2) {
                    if (strlen($new_sdate[1]) == 2) {
                        $new_sdate[1] = "20" . $new_sdate[1];
                    }
                    $p->expiry_date = "01" . "-" . $new_sdate[0] . "-" . $new_sdate[1];
                    $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                } else if (count($new_sdate) == 3) {
                    if (strlen($new_sdate[2]) == 2) {
                        $new_sdate[2] = "20" . $new_sdate[2];
                    }
                    $p_ori->expiry_date = $new_sdate[0] . "-" . $new_sdate[1] . "-" . $new_sdate[2];
                    $p->expiry_date = "01" . "-" . $new_sdate[1] . "-" . $new_sdate[2];
                    $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                }

                $sdate = explode("-", trim($p->expiry_date));
                if (count($sdate) == 2) {
                    if (strlen($sdate[1]) == 2) {
                        $sdate[1] = "20" . $sdate[1];
                    }
                    $p->expiry_date = "01-" . $sdate[0] . "-" . $sdate[1];
                    $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                } elseif (count($sdate) == 3) {
//                    if ($this->session->userdata('id') == 1) {

                    if (strlen($sdate[2]) == 2) {
                        $sdate[2] = "20" . $sdate[2];
                    }
                    if (is_int($sdate[1])) {
                        $pdate = $sdate[0] . "-" . $sdate[1] . "-" . $sdate[2];
                    } else {
                        $pdate = date("d-m-Y", strtotime($sdate[0] . "-" . $sdate[1] . "-" . $sdate[2]));
                    }
                    $p->expiry_date = $pdate;
                }

                $sdate = explode("/", trim($p->expiry_date));


                if (count($sdate) == 2) {
                    if (strlen($sdate[1]) == 2) {
                        $sdate[1] = "20" . $sdate[1];
                    }
                    $p->expiry_date = "01-" . $sdate[0] . "-" . $sdate[1];
                    $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                } elseif (count($sdate) == 3) {
                    if (strlen($sdate[2]) == 2) {
                        $sdate[2] = "20" . $sdate[2];
                    }
                    if (strlen($sdate[2]) == 4) {
                        $sdate[2] = $sdate[2];
                    }

                    if (is_int($sdate[1])) {
                        $pdate = $sdate[0] . "-" . $sdate[1] . "-" . $sdate[2];
                    } else {
                        $pdate = date("d-m-Y", strtotime($sdate[0] . "-" . $sdate[1] . "-" . $sdate[2]));
                    }
                    if ($pdate == "01-01-1970" || $pdate == "31-01-1970" || $pdate == "1970-01-31" || $pdate == "1970-01-01") {
                        $pdate = date('d-m-Y', strtotime(trim($p->expiry_date)));
                    }
                    $p->expiry_date = $pdate;
                }
                $edate = str_replace(" ", '-', trim($p->expiry_date));
                $edate = str_replace("/", "-", $edate);
                $edate = date("Y-m-d", strtotime($edate));
            } else {
                $ori = "N/A";
                $edate = "N/A";
            }
//                echo $p->id . "....." . $edate . "..." . $p->expiry_date . "...." . $ori . "<br />";

            if ($edate != "N/A") {

                $updateArray = array(
                    'calculated_date' => $edate,
                    'updated' => $p->updated
                );
                $this->db->where('id', $p->id);
//                    $this->db->update('products_clone', $updateArray);
                $this->db->update('products', $updateArray);
            } else {
                $updateArray = array(
                    'calculated_date' => "NA",
                    'updated' => $p->updated
                );
                $this->db->where('id', $p->id);
//                    $this->db->update('products_clone', $updateArray);
                $this->db->update('products', $updateArray);
            }
        }
//        }

        $this->layouts->view("arc_product_view_new", array(), $data, true);
    }

    public function newList()
    {
        $this->layouts->add_include_css("css/datatable/jquery.dataTables.css")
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

        $data['permissions'] = $this->Product_model->get_permissions($this->session->userdata('id'));
//        $data['product'] =  $this->Product_model->get_all_products();
//        $this->layouts->view("arc_product_view", array(), $data, true);
        $data['product'] = array();
        $data['materials'] = $this->Product_model->get_materials();

        if ($this->session->userdata('id') == 1) {
            $data['arcProducts'] = $this->getProducts();

//            echo "<pre>".print_r($data['arcProducts'],true)."</pre>";
            foreach ($data['arcProducts'] as $infoKey => $p) {
                $p = (object)$p;
                $p_ori = $p;
                $pdate = "";
                $edate = "";
                if ($p->expiry_date !== "N.A" && $p->expiry_date !== "N A" && $p->expiry_date !== "N/A" && $p->expiry_date !== "N / A" && $p->expiry_date !== "n/a") {
                    $ori = $p->expiry_date;
                    $sdate = explode(".", trim($p->expiry_date));
                    if (count($sdate) == 2) {
                        if (strlen($sdate[1]) == 2) {
                            $sdate[1] = "20" . $sdate[1];
                        }
                        $p->expiry_date = "01-" . $sdate[0] . "-" . $sdate[1];
                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                    } else if (count($sdate) == 3) {
//                                            print_r($sdate);
                        if (strlen($sdate[2]) == 2) {
                            $sdate[2] = "20" . $sdate[2];
                        }
                        $p->expiry_date = "01-" . $sdate[1] . "-" . $sdate[2];
                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                    }

                    $new_sdate = str_replace(" ", "-", trim($p->expiry_date));
                    $new_sdate = explode("-", $new_sdate);
                    if (count($new_sdate) == 2) {
                        if (strlen($new_sdate[1]) == 2) {
                            $new_sdate[1] = "20" . $new_sdate[1];
                        }
                        $p->expiry_date = "01" . "-" . $new_sdate[0] . "-" . $new_sdate[1];
                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                    } else if (count($new_sdate) == 3) {
                        if (strlen($new_sdate[2]) == 2) {
                            $new_sdate[2] = "20" . $new_sdate[2];
                        }
                        $p_ori->expiry_date = $new_sdate[0] . "-" . $new_sdate[1] . "-" . $new_sdate[2];
                        $p->expiry_date = "01" . "-" . $new_sdate[1] . "-" . $new_sdate[2];
                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                    }

                    $sdate = explode("-", trim($p->expiry_date));
                    if (count($sdate) == 2) {
                        if (strlen($sdate[1]) == 2) {
                            $sdate[1] = "20" . $sdate[1];
                        }
                        $p->expiry_date = "01-" . $sdate[0] . "-" . $sdate[1];
                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                    } elseif (count($sdate) == 3) {
//                    if ($this->session->userdata('id') == 1) {

                        if (strlen($sdate[2]) == 2) {
                            $sdate[2] = "20" . $sdate[2];
                        }
                        if (is_int($sdate[1])) {
                            $pdate = $sdate[0] . "-" . $sdate[1] . "-" . $sdate[2];
                        } else {
                            $pdate = date("d-m-Y", strtotime($sdate[0] . "-" . $sdate[1] . "-" . $sdate[2]));
                        }
                        $p->expiry_date = $pdate;
                    }

                    $sdate = explode("/", trim($p->expiry_date));


                    if (count($sdate) == 2) {
                        if (strlen($sdate[1]) == 2) {
                            $sdate[1] = "20" . $sdate[1];
                        }
                        $p->expiry_date = "01-" . $sdate[0] . "-" . $sdate[1];
                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                    } elseif (count($sdate) == 3) {
                        if (strlen($sdate[2]) == 2) {
                            $sdate[2] = "20" . $sdate[2];
                        }
                        if (strlen($sdate[2]) == 4) {
                            $sdate[2] = $sdate[2];
                        }

                        if (is_int($sdate[1])) {
                            $pdate = $sdate[0] . "-" . $sdate[1] . "-" . $sdate[2];
                        } else {
                            $pdate = date("d-m-Y", strtotime($sdate[0] . "-" . $sdate[1] . "-" . $sdate[2]));
                        }
                        if ($pdate == "01-01-1970" || $pdate == "31-01-1970" || $pdate == "1970-01-31" || $pdate == "1970-01-01") {
                            $pdate = date('d-m-Y', strtotime(trim($p->expiry_date)));
                        }
                        $p->expiry_date = $pdate;
                    }
                    $edate = str_replace(" ", '-', trim($p->expiry_date));
                    $edate = str_replace("/", "-", $edate);
                    $edate = date("Y-m-d", strtotime($edate));
                } else {
                    $ori = "N/A";
                    $edate = "N/A";
                }
//                echo $p->id . "....." . $edate . "..." . $p->expiry_date . "...." . $ori . "<br />";

                if ($edate != "N/A") {

                    $updateArray = array(
                        'calculated_date' => $edate,
                        'updated' => $p->updated
                    );
                    $this->db->where('id', $p->id);
//                    $this->db->update('products_clone', $updateArray);
                    $this->db->update('products', $updateArray);
                } else {
                    $updateArray = array(
                        'calculated_date' => "NA",
                        'updated' => $p->updated
                    );
                    $this->db->where('id', $p->id);
//                    $this->db->update('products_clone', $updateArray);
                    $this->db->update('products', $updateArray);
                }
            }
        }

        $this->layouts->view("arc_product_view_new_list", array(), $data, true);
    }

    public function getProducts()
    {
        return $this->Product_model->getProducts();
    }

    public function ajax_index()
    {
        $this->layouts->add_include_css("css/datatable/jquery.dataTables.css")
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

        $data['permissions'] = $this->Product_model->get_permissions($this->session->userdata('id'));
        $data['product'] = array();
        $this->layouts->view("arc_product_view_new", array(), $data, true);
    }

    public function get_data()
    {
        echo $this->Product_model->get_all_products_ajax();
    }

    public function get_data_new()
    {

        echo $this->Product_model->get_all_products_ajax1();
    }

    public function add()
    {
        $this->layouts->add_include_css("css/datepicker/datepicker.css");
        $this->layouts->add_include_js("js/datepicker/bootstrap-datepicker.js");

        $data['materials'] = $this->Product_model->get_materials();
        $data['units'] = $this->Client_products_model->get_units();
        $data['suppliers'] = $this->Product_model->get_all_suppliers();

        $data['permissions'] = $this->Product_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_rec === '1') {
            $this->layouts->view("arc_product_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function insert()
    {
        $allpost = $this->input->post('postdata');
        parse_str($allpost, $output);


        $tmp_nm = $_FILES['insert_files']['tmp_name'];
        $file_nm = basename($_FILES['insert_files']['name']);
        $target_dir = "uploads/Products/";
        if (!is_dir($target_dir)): mkdir($target_dir, 0777);
        endif;
        $target_file = $target_dir . $file_nm;
        $file_size = $_FILES["insert_files"]["size"];

        $expDate = $output['expiry_date'];
        $expDate = str_replace(" ", "", $expDate);
        $expDate = str_replace("/", "", $expDate);
        $expDate = strtolower($expDate);
        if (strtoupper($expDate) != "na") {
            $expDate = date('Y-m-d', strtotime($output['calculated_date']));
        }else{
            // $expDate = date('Y-m-d', strtotime($output['calculated_date']));
            $expDate = "N/A";
        }

        if (move_uploaded_file($tmp_nm, $target_file)) {
            $year = $this->input->post('year');
            $prefix = $this->input->post('prefix');
            //$date = date('Y-m-d', strtotime($output['expiry_date']));
            $date = $output['expiry_date'];
            $product = array(
                'name' => trim($output['name']),
                'material_type_id' => (int)trim($output['material_type_id']),
                'material_desc' => trim($output['description']),
                'batch_no' => trim($output['batch_no']),
                'expiry_date' => $date,
                'calculated_date' => $expDate,
                'supplier_id' => (int)trim($output['supplier_id']),
                'qty' => (int)trim($output['qty']),
                'packsize' => trim($output['packsize']),
                'unit_master_id' => (int)trim($output['unit_master_id']),
                'arc_ref' => trim($output['arc_ref']),
                'attachment' => $target_file,
                'created_by' => $this->session->userdata('id'),
                'created' => date('Y-m-d H:i:s', time())
            );

            $pdate = "";
            $edate = "";

            $material = array('total_record' => $this->input->post('count'));
            $this->session->set_flashdata('add_arc_product', array('message' => 'The Product has been Added...'));
            $last_id = $this->Product_model->arc_product_add($product, $year, $prefix, $material);
            $comment = array(
                'table_name' => 'arc_product',
                'record_id' => $last_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => trim($output['arc_ref']) . ' created.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Product_model->enter_comment($comment);
            $all_users = $this->Users_model->get_all_user();
            // roles : 1. Administration, 2. QA
            // $user_data = $this->Users_model->get_user_by_role(1);
            foreach ($all_users as $user) {
                if ($user->id != $this->session->userdata('id')) {
                    $notification[] = array(
                        'record_id' => $last_id,
                        'ref_number' => trim($output['arc_ref']),
                        'user_id' => $user->id,
                        'module_id' => 'arc_product',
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
            echo "file not uploaded";
        }
    }

    function view($id)
    {
        $data['view_arc_product'] = $this->Product_model->view_arc_products($id);
        $data['permissions'] = $this->Product_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->view_rec === '1') {
            $this->layouts->view("arc_product_info", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to view the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function enable_print_label()
    {
        $data = array('allow_print' => '1');
        $code = $this->input->post('arc_ref');

        $comment = array(
            'table_name' => 'arc_product',
            'record_id' => $this->input->post('id'),
            'comment' => $this->input->post('comment'),
            'user_id' => $this->session->userdata('id'),
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Product_model->update_print_label("products", $code, $data);
        $this->Product_model->enter_comment($comment);
    }

    function edit($id)
    {
        $this->layouts->add_include_css("css/datepicker/datepicker.css");
        $this->layouts->add_include_js("js/datepicker/bootstrap-datepicker.js");

        $data['materials'] = $this->Product_model->get_materials();
        $data['units'] = $this->Client_products_model->get_units();
        $data['suppliers'] = $this->Product_model->get_all_suppliers();
        $data['edit_arc_product'] = $this->Product_model->view_arc_products($id);
        $data['permissions'] = $this->Product_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->edit_rec === '1') {
            $this->layouts->view("arc_product_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function update()
    {
        $allpost = $this->input->post('postdata');
        parse_str($allpost, $output);
        $is_edit = 1;

        if (!empty($_FILES)) {


            $tmp_nm = $_FILES['update_files']['tmp_name'];
            $file_nm = basename($_FILES['update_files']['name']);
            $target_dir = "uploads/Products/";
            if (!is_dir($target_dir)): mkdir($target_dir, 0777);
            endif;
            $target_file = $target_dir . $file_nm;
            $file_size = $_FILES["update_files"]["size"];

            if (move_uploaded_file($tmp_nm, $target_file)) {
                $p_id = $this->input->post('p_id');
                $year = $this->input->post('year');
                $prefix = $this->input->post('prefix');
                //$date = date('Y-m-d', strtotime($output['expiry_date']));
                $date = $output['expiry_date'];


                $expDate = $output['expiry_date'];
                $expDate = str_replace(" ", "", $expDate);
                $expDate = str_replace("/", "", $expDate);
                $expDate = strtolower($expDate);
                if (strtoupper($expDate) != "na") {
                    $expDate = date('Y-m-d', strtotime($output['calculated_date']));
                }else{
                    // $expDate = date('Y-m-d', strtotime($output['calculated_date']));
                    $expDate = "N/A";
                }
                $product = array(
                    'name' => trim($output['name']),
                    'material_type_id' => (int)trim($output['material_type_id']),
                    'material_desc' => trim($output['description']),
                    'batch_no' => trim($output['batch_no']),
                    'expiry_date' => $date,
                    'calculated_date' => $expDate,
                    'supplier_id' => (int)trim($output['supplier_id']),
                    'qty' => (int)trim($output['qty']),
                    'packsize' => trim($output['packsize']),
                    'unit_master_id' => (int)trim($output['unit_master_id']),
                    'arc_ref' => trim($output['arc_ref']),
                    'attachment' => $target_file,
                );

                $material = array('total_record' => $this->input->post('count'));

                $comment = array(
                    'table_name' => 'arc_product',
                    'record_id' => $p_id,
                    'comment' => trim($output['comment']),
                    'user_id' => $this->session->userdata('id'),
                    'activity' => trim($output['arc_ref']) . ' updated.',
                    'created' => date('Y-m-d H:i:s', time())
                );


                $all_users = $this->Users_model->get_all_user();
                // roles : 1. Administration, 2. QA
                // $user_data = $this->Users_model->get_user_by_role(1);
                foreach ($all_users as $user) {
                    if ($user->id != $this->session->userdata('id')) {
                        $notification[] = array(
                            'record_id' => $p_id,
                            'ref_number' => trim($output['arc_ref']),
                            'user_id' => $user->id,
                            'module_id' => 'arc_product',
                            'action_type' => 'update',
                            'added_by' => $this->session->userdata('id'),
                            'is_read' => '0',
                        );
                    }
                }
                if (count($notification) > 0) {
                    $this->Dashbord->add_notification($notification);
                }

                $this->Product_model->arc_product_update($p_id, $product, $year, $prefix, $material, $comment, $is_edit);
                $this->session->set_flashdata('update_arc_product', array('message' => 'The Product has been Updated Successfully 1...'));

            }
        } else {
            $p_id = $this->input->post('p_id');
            $year = $this->input->post('year');
            $prefix = $this->input->post('prefix');
            //$date = date('Y-m-d', strtotime($output['expiry_date']));
            $date = $output['expiry_date'];

            $expDate = $output['expiry_date'];
            $expDate = str_replace(" ", "", $expDate);
            $expDate = str_replace("/", "", $expDate);
            $expDate = strtolower($expDate);
            if (strtoupper($expDate) != "na") {
                $expDate = date('Y-m-d', strtotime($output['calculated_date']));
            }else{
                $expDate = "N/A";
            }
            $product = array(
                'name' => trim($output['name']),
                'material_type_id' => (int)trim($output['material_type_id']),
                'material_desc' => trim($output['description']),
                'batch_no' => trim($output['batch_no']),
                'expiry_date' => $date,
                'calculated_date' => $expDate,
                'supplier_id' => (int)trim($output['supplier_id']),
                'qty' => (int)trim($output['qty']),
                'packsize' => trim($output['packsize']),
                'unit_master_id' => (int)trim($output['unit_master_id']),
                'arc_ref' => trim($output['arc_ref']),
//                'attachment' => $target_file,
            );

            $material = array('total_record' => $this->input->post('count'));

            $comment = array(
                'table_name' => 'arc_product',
                'record_id' => $p_id,
                'comment' => trim($output['comment']),
                'user_id' => $this->session->userdata('id'),
                'activity' => trim($output['arc_ref']) . ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );

            $all_users = $this->Users_model->get_all_user();
            // roles : 1. Administration, 2. QA
            // $user_data = $this->Users_model->get_user_by_role(1);
            foreach ($all_users as $user) {
                if ($user->id != $this->session->userdata('id')) {
                    $notification[] = array(
                        'record_id' => $p_id,
                        'ref_number' => trim($output['arc_ref']),
                        'user_id' => $user->id,
                        'module_id' => 'arc_product',
                        'action_type' => 'update',
                        'added_by' => $this->session->userdata('id'),
                        'is_read' => '0',
                    );
                }
            }
            if (count($notification) > 0) {
                $this->Dashbord->add_notification($notification);
            }

            $this->Product_model->arc_product_update($p_id, $product, $year, $prefix, $material, $comment, $is_edit);
            $this->session->set_flashdata('update_arc_product', array('message' => 'The Product has been Updated Successfully...'));
        }
    }

    function delete()
    {
        $id = $this->input->post('id');
        $arc_ref = $this->input->post('arc_ref');
        $data = array('is_delete' => '1');
        $comment = array(
            'table_name' => 'arc_product',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $arc_ref . ' deleted.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Product_model->enter_comment($comment);
        $this->Product_model->arc_product_delete($id, $data, $comment);
    }

}
