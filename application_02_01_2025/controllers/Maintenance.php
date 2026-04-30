<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Maintenance extends Secure_area {

    function __construct() {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        $this->layouts->set_title(PRODUCT_NAME ." Management:Maintenance");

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

    public function redirect_to_dashboard() {
        $data['arc_product'] = $this->Dashbord->count_arc_product();
        $data['client_product'] = $this->Dashbord->count_client_product();
        $data['testing_tracker'] = $this->Dashbord->count_testing_tracker();
        $data['arc_partners'] = $this->Dashbord->count_arc_partners();
        $data['permissions'] = $this->Groups_model->get_permissions($this->session->userdata('id'));
        return $data;
    }

    public function index() {
//        $this->layouts->add_include_css("css/datatable/dataTables.bootstrap.css");
        $this->layouts->add_include_css("css/datatable/dataTables.bootstrap.min.css")
                ->add_include_css("css/datatable/buttons.bootstrap.min.css");

        $this->layouts
//                ->add_include_js("js/datatable/jquery.dataTables.min.js")
//                ->add_include_js("js/datatable/dataTables.bootstrap.min.js");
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

        $data['permissions'] = $this->Maintenance_model->get_permissions($this->session->userdata('id'));
        $data['maintenance'] = $this->Maintenance_model->get_all_records();
        $this->layouts->view("arc_maintenance_view", array(), $data, true);
    }

    public function add() {
        $this->layouts
//                ->add_include_js("js/datepicker/jquery.min.js")
//                ->add_include_js("js/datepicker/jquery-ui.min.js")
//                ->add_include_css("css/datepicker/jquery-ui.css")
                ->add_include_js("js/datepicker/bootstrap-datepicker.js")
                ->add_include_js("js/validate.js")
                ->add_include_css("css/datepicker/bootstrap-datepicker3.css");

        $data['num_of_records'] = $this->Maintenance_model->count_records();

        $data['permissions'] = $this->Maintenance_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_rec === '1') {
            $this->layouts->view("arc_maintenance_master_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function send_email() {
        $this->load->library('email');

        $data['emails'] = "";

        $email_config['charset'] = 'iso-8859-1';
        $email_config['wordwrap'] = TRUE;
        $email_config['mailtype'] = 'html';
        $email_config['crlf'] = '\r\n';
        $email_config['newline'] = '\r\n';
        $email_config['priority'] = '1';
        $this->email->initialize($email_config);

        $from_email = FROM_EMAIL;        
        $to_email = QA_EMAIL.",".QC_EMAIL;

        $before_days[] = date('Y-m-d', strtotime("+30 days"));
        $before_days[] = date('Y-m-d', strtotime("+15 days"));
        $before_days[] = date('Y-m-d', strtotime("+7 days"));
        $before_days[] = date('Y-m-d', strtotime("+3 days"));
        $before_days[] = date('Y-m-d', strtotime("+1 days"));

        foreach ($before_days as $key => $days) {

            $calibration_records = $this->Maintenance_model->get_calibration_date_data($days);

            $maintenance_records = $this->Maintenance_model->get_maintenance_date_data($days);


            if (count($calibration_records) > 0) {

                foreach ($calibration_records as $key => $callibration_data) {

                    $email_subject = "Calibration For " . $callibration_data->name . " with reference no " . $callibration_data->arc_ref . " needs to be done by ";

                    $email_subject .= date('d-M-Y', strtotime($days));
                    $email_content = "Hello \r\n Calibration for " . $callibration_data->name . "\r\n model no " . $callibration_data->model . "\r\n serial no " . $callibration_data->serial_no . "\r\n menufectured by " . $callibration_data->manufacturer . "\r\n with reference no " . $callibration_data->arc_ref . "  needs to be done by " . date('d-M-Y', strtotime($days));
                    $email_content .= "\r\n sent at " . date('d-M-Y H:i:s');

                    $this->email->from($from_email, PRODUCT_NAME .' System Administrator');
                    $this->email->to($to_email);
                    $this->email->subject($email_subject);
                    $this->email->message($email_content);
                    if ($this->email->send())
                        $data['emails'][] = "Email sent for " . $callibration_data->arc_ref . " <br> " . $email_subject . " <br> " . $email_content;
                    else
                        $data['emails'][] = "Email could not be sent for " . $callibration_data->arc_ref . " <br> " . $email_subject . " <br> " . $email_content;
                }
            }
            if (count($maintenance_records) > 0) {

                foreach ($maintenance_records as $key => $maintenance_data) {


                    $email_subject = "Maintenance For " . $maintenance_data->name . " with reference no " . $maintenance_data->arc_ref . " needs to be done by ";

                    $email_subject .= date('d-M-Y', strtotime($days));

                    $email_content = "Hello \r\n Maintenance for " . $maintenance_data->name . "\r\n model no " . $maintenance_data->model . "\r\n serial no " . $maintenance_data->serial_no . "\r\n menufectured by " . $maintenance_data->manufacturer . "\r\n with reference no " . $maintenance_data->arc_ref . "  needs to be done by " . date('d-M-Y', strtotime($days));
                    $email_content .= "\r\n sent at " . date('d-M-Y H:i:s');

                    $this->email->from($from_email, PRODUCT_NAME .' System Administrator');
                    $this->email->to($to_email);
                    $this->email->subject($email_subject);
                    $this->email->message($email_content);
                    if ($this->email->send())
                        $data['emails'][] = "Email sent for " . $maintenance_data->arc_ref . " <br> " . $email_subject . " <br> " . $email_content;
                    else
                        $data['emails'][] = "Email could not be sent for " . $maintenance_data->arc_ref . " <br> " . $email_subject . " <br> " . $email_content;
                }
            }
        }
        $this->layouts->view("email_form", array(), $data, true);
    }

    function insert() {
        $name = trim($this->input->post('name'));
        $initial_calibration_date = date('Y-m-d', strtotime($this->input->post('initial_calibration_date')));
        $initial_maintenance_date = date('Y-m-d', strtotime($this->input->post('initial_maintenance_date')));
        $manufacturer = trim($this->input->post('manufacturer'));

        $calibration_performed_by = trim($this->input->post('calibration_performed_by'));
        $maintenance_performed_by = trim($this->input->post('maintenance_performed_by'));

        $e_type = trim($this->input->post('e_type'));
        $arc_ref = trim($this->input->post('arc_ref'));
        echo $res = $this->Maintenance_model->add_arc_maintenance_exist($name);
        if ($res == 'TRUE') {
            $master_data = array(
                'name' => $name,
                'model' => trim($this->input->post('model')),
                'serial_no' => trim($this->input->post('serial_no')),
                'arc_ref' => $arc_ref,
                'manufacturer' => $manufacturer,
                'e_type' => $e_type,
                'initial_installation_date' => date('Y-m-d', strtotime($this->input->post('initial_installation_date'))),
                'initial_calibration_date' => $initial_calibration_date,
                'calibration_frequency' => trim($this->input->post('calibration_frequency')),
                'initial_maintenance' => trim($this->input->post('initial_maintenance')),
                'initial_maintenance_date' => $initial_maintenance_date,
                'maintenance_frequency' => trim($this->input->post('maintenance_frequency')),
                'status' => $this->input->post('status'),
                'created_by' => $this->session->userdata('id'),
                'created' => date('Y-m-d H:i:s', time())
            );
            $last_id = $this->Maintenance_model->arc_maintenance_add($master_data);

            $comment = array(
                'table_name' => 'arc_maintenance',
                'record_id' => $last_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => $arc_ref . ' created.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Maintenance_model->enter_comment($comment);
            $calibration_transaction = array();


            $maintenance_transaction = array(
                'arc_maintenance_id' => $last_id,
                'maintenance_date' => $initial_maintenance_date,
                'maintenance_due_date' => date('Y-m-d', strtotime($this->input->post('maintenance_due_date'))),
                'maintenance_type' => $this->input->post('maintenance_type'),
                'maintenance_performed_by' => $maintenance_performed_by,
//                "document_url" => $all_maintenance_files_dir_upload,
                'created_by' => $this->session->userdata('id'),
                'created' => date('Y-m-d H:i:s', time())
            );

            if ($this->input->post('e_type') == 2) {
                $calibration_transaction = array(
                    'arc_maintenance_id' => $last_id,
                    'calibration_date' => $initial_calibration_date,
                    'calibration_due_date' => date('Y-m-d', strtotime($this->input->post('calibration_due_date'))),
                    'calibration_type' => $this->input->post('calibration_type'),
//                    "document_url" => $all_calibration_files_dir_upload,
                    'calibration_performed_by' => $calibration_performed_by,
                    'created_by' => $this->session->userdata('id'),
                    'created' => date('Y-m-d H:i:s', time())
                );
            }


            $maintenance_id = $this->Maintenance_model->add_maintenance_transaction($maintenance_transaction);
            if ($this->input->post('e_type') == 2) {
                $calibration_id = $this->Maintenance_model->add_calibration_transaction($calibration_transaction);
            }


            $all_maintenance_files_dir_upload = "";
            $all_calibration_files_dir_upload = "";

            $message = "";
            if (isset($_FILES['all_maintenance_files'])) {

                $all_maintenance_files = "uploads/maintenance/" . $last_id . "/m/";
                foreach ($_FILES['all_maintenance_files']['tmp_name'] as $key => $tmp_name) {


                    $tmp_nm = $_FILES["all_maintenance_files"]["tmp_name"][$key];
                    $file_nm = basename($_FILES["all_maintenance_files"]['name'][$key]);
                    if ($_FILES["all_maintenance_files"]["error"][$key] > 0) {
                        $message .= "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {
                        $all_maintenance_files1 = $all_maintenance_files;
                        if (!is_dir($all_maintenance_files1)): mkdir($all_maintenance_files1, 0777, true);
                        endif;


                        $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                        $ext = strtolower($ext);
                        $fname = str_replace("." . $ext, "", $file_nm);
                        $fname = $fname . "-" . time() . "." . $ext;
                        $file_nm_upload = $fname;

                        $all_maintenance_files_dir_upload = $all_maintenance_files1 . "/" . $file_nm_upload;
                        if (move_uploaded_file($tmp_nm, $all_maintenance_files_dir_upload)) {
                            $data_files = array(
                                'ref_id' => $maintenance_id,
                                'name' => $fname,
                                'date' => date('Y-m-d'),
                                'type' => '12',
                                'sub_type' => 'maintenance_file'
                            );
//                        echo "<pre>" . print_r($data_files, true);
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $message .= "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
            if (isset($_FILES['all_calibration_files'])) {

                $all_calibration_files = "uploads/maintenance/" . $last_id . "/c/";
                foreach ($_FILES['all_calibration_files']['tmp_name'] as $key => $tmp_name) {


                    $tmp_nm = $_FILES["all_calibration_files"]["tmp_name"][$key];
                    $file_nm = basename($_FILES["all_calibration_files"]['name'][$key]);
                    if ($_FILES["all_calibration_files"]["error"][$key] > 0) {
                        $message .= "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {
                        $all_calibration_files1 = $all_calibration_files;
                        if (!is_dir($all_calibration_files1)): mkdir($all_calibration_files1, 0777, true);
                        endif;


                        $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                        $ext = strtolower($ext);
                        $fname = str_replace("." . $ext, "", $file_nm);
                        $fname = $fname . "-" . time() . "." . $ext;
                        $file_nm_upload = $fname;

                        $all_calibration_files_dir_upload = $all_calibration_files1 . "/" . $file_nm_upload;
                        if (move_uploaded_file($tmp_nm, $all_calibration_files_dir_upload)) {
                            $data_files = array(
                                'ref_id' => $calibration_id,
                                'name' => $fname,
                                'date' => date('Y-m-d'),
                                'type' => '12',
                                'sub_type' => 'calibration_file'
                            );
//                        echo "<pre>" . print_r($data_files, true);
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $message .= "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }







            $this->session->set_flashdata('add_arc_maintenance', array('message' => 'The arc maintenance has been added...' . $message));
//            $this->Maintenance_model->calibration_maintenance_transaction_add($calibration_transaction, $maintenance_transaction);

            $all_users = $this->Users_model->get_all_user();
            // roles : 1. Administration, 2. QA
            // $user_data = $this->Users_model->get_user_by_role(1);
            foreach ($all_users as $user) {
                if ($user->id != $this->session->userdata('id')) {
                    $notification[] = array(
                        'record_id' => $last_id,
                        'ref_number' => trim($arc_ref),
                        'user_id' => $user->id,
                        'module_id' => 'arc_maintenance',
                        'action_type' => 'add',
                        'added_by' => $this->session->userdata('id'),
                        'is_read' => '0',
                    );
                }
            }
            if (count($notification) > 0) {
                $this->Dashbord->add_notification($notification);
            }
        }
    }

    function view($id) {
        $data['view_arc_maintenance'] = $this->Maintenance_model->view_arc_maintenance($id);

        $data['permissions'] = $this->Maintenance_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->view_rec === '1') {
            $this->layouts->view("arc_maintenance_info", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to view the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function edit($id) {
        $this->layouts
//                ->add_include_js("js/datepicker/jquery.min.js")
//                ->add_include_js("js/datepicker/jquery-ui.min.js")
                ->add_include_js("js/datepicker/bootstrap-datepicker.js")
                ->add_include_js("js/validate.js")
                ->add_include_css("css/datepicker/bootstrap-datepicker3.css");


        $data['edit_arc_maintenance'] = $this->Maintenance_model->get_arc_maintenance_data($id);
        $data['initial_maintenance_data'] = $this->Maintenance_model->get_arc_initial_maintenance_data($id);
        $data['initial_calibration_data'] = $this->Maintenance_model->get_arc_initial_calibration_data($id);

        $data['permissions'] = $this->Maintenance_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->edit_rec === '1') {
            $this->layouts->view("arc_maintenance_master_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function update() {

        $id = $this->input->post('id');
        $name = trim($this->input->post('name'));
        $initial_calibration_date = date('Y-m-d', strtotime($this->input->post('initial_calibration_date')));
        $initial_maintenance_date = date('Y-m-d', strtotime($this->input->post('initial_maintenance_date')));
        $manufacturer = trim($this->input->post('manufacturer'));
        echo $res = $this->Maintenance_model->edit_arc_maintenance_exist($id, $name);
        if ($res == 'TRUE') {
            $calibration_data = $this->Maintenance_model->get_calibration_due_date($id);
            $maintenance_data = $this->Maintenance_model->get_maintenance_due_date($id);
            $cal_days = trim($this->input->post('calibration_frequency'));
            $maint_days = trim($this->input->post('maintenance_frequency'));
            $e_type = trim($this->input->post('e_type'));

            $next_date = $calibration_data->calibration_date;
            $new_calibration_due_date = date('Y-m-d', strtotime($next_date . ' +' . $cal_days . ' days'));

            $next_date = $maintenance_data->maintenance_date;
            $new_maintenance_due_date = date('Y-m-d', strtotime($next_date . ' +' . $maint_days . ' days'));


//            $new_calibration_due_date = date('Y-m-d', strtotime($this->input->post('calibration_due_date')));
//            $new_maintenance_due_date = date('Y-m-d', strtotime($this->input->post('maintenance_due_date')));
            $arc_ref = trim($this->input->post('arc_ref'));

            $this->Maintenance_model->change_due_dates($calibration_data->id, $new_calibration_due_date, $maintenance_data->id, $new_maintenance_due_date);






            $master_data = array(
                'name' => $name,
                'model' => trim($this->input->post('model')),
                'serial_no' => trim($this->input->post('serial_no')),
                'arc_ref' => $arc_ref,
                'manufacturer' => $manufacturer,
                "e_type" => $e_type,
                'initial_installation_date' => date('Y-m-d', strtotime($this->input->post('initial_installation_date'))),
                'initial_calibration_date' => $initial_calibration_date,
                'calibration_frequency' => trim($this->input->post('calibration_frequency')),
                'initial_maintenance' => trim($this->input->post('initial_maintenance')),
                'initial_maintenance_date' => $initial_maintenance_date,
                'maintenance_frequency' => trim($this->input->post('maintenance_frequency')),
                'status' => $this->input->post('status'),
                'updated' => date('Y-m-d H:i:s')
            );


            $maintenance_performed_by = trim($this->input->post('maintenance_performed_by'));

            $this->db->select('*');
            $this->db->from('maintenance_transaction');
            $this->db->where('arc_maintenance_id', $id);
            $this->db->where('is_delete', '0');
            $this->db->order_by('id', 'ASC');
            $this->db->limit('1');
            $maintenance_last_rec = $this->db->get()->row();
            if (!empty($maintenance_last_rec)) {

                $this->db->where('id', $maintenance_last_rec->id);
                $this->db->set('maintenance_performed_by', $maintenance_performed_by);
                $this->db->update('maintenance_transaction');
            } else {
                $maintenance_transaction = array(
                    'arc_maintenance_id' => $id,
                    'maintenance_date' => $initial_maintenance_date,
                    'maintenance_due_date' => date('Y-m-d', strtotime($this->input->post('maintenance_due_date'))),
                    'maintenance_type' => $this->input->post('maintenance_type'),
                    'maintenance_performed_by' => $maintenance_performed_by,
                    'created_by' => $this->session->userdata('id'),
                    'created' => date('Y-m-d H:i:s', time())
                );
                $this->Maintenance_model->add_maintenance_transaction($maintenance_transaction);
            }


            if ($this->input->post('e_type') == 2) {
                $calibration_performed_by = trim($this->input->post('calibration_performed_by'));
                $this->db->select('*');
                $this->db->from('calibration_transaction');
                $this->db->where('arc_maintenance_id', $id);
                $this->db->where('is_delete', '0');
                $this->db->order_by('id', 'ASC');
                $this->db->limit('1');
                $calibration_last_rec = $this->db->get()->row();
                if (!empty($calibration_last_rec)) {
//                    echo "\n".$calibration_last_rec->id;
                    $this->db->where('id', $calibration_last_rec->id);
                    $this->db->set('calibration_performed_by', $calibration_performed_by);
                    $this->db->update('calibration_transaction');
                } else {
                    $calibration_transaction = array(
                        'arc_maintenance_id' => $id,
                        'calibration_date' => $initial_calibration_date,
                        'calibration_due_date' => date('Y-m-d', strtotime($this->input->post('calibration_due_date'))),
                        'calibration_type' => $this->input->post('calibration_type'),
                        'calibration_performed_by' => $calibration_performed_by,
                        'created_by' => $this->session->userdata('id'),
                        'created' => date('Y-m-d H:i:s', time())
                    );
                    $this->Maintenance_model->add_calibration_transaction($calibration_transaction);
                }
            }


            $comment = array(
                'table_name' => 'arc_maintenance',
                'record_id' => $id,
                'comment' => $this->input->post('comment'),
                'user_id' => $this->session->userdata('id'),
                'activity' => $arc_ref . ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );

            $this->session->set_flashdata('update_arc_maintenance', array('message' => 'The arc maintenance has been updated successfully...'));
            $this->Maintenance_model->arc_maintenance_update($id, $master_data, $comment);



            $all_users = $this->Users_model->get_all_user();
            // roles : 1. Administration, 2. QA
            // $user_data = $this->Users_model->get_user_by_role(1);
            foreach ($all_users as $user) {
                if ($user->id != $this->session->userdata('id')) {
                    $notification[] = array(
                        'record_id' => $id,
                        'ref_number' => trim($arc_ref),
                        'user_id' => $user->id,
                        'module_id' => 'arc_maintenance',
                        'action_type' => 'update',
                        'added_by' => $this->session->userdata('id'),
                        'is_read' => '0',
                    );
                }
            }
            if (count($notification) > 0) {
                $this->Dashbord->add_notification($notification);
            }
        }
    }

    function calibration($id) {
        $this->layouts
                ->add_include_js("js/datepicker/bootstrap-datepicker.js")
                ->add_include_js("js/validate.js")
                ->add_include_css("css/datepicker/bootstrap-datepicker3.css");

        $data['calibration_frequency'] = $this->Maintenance_model->get_frequency($id);
        $data['calibration'] = $this->Maintenance_model->get_all_calibration_records($id);

        $data['permissions'] = $this->Maintenance_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_calibration === '1') {
            $this->layouts->view("arc_calibration_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add calibration of ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function maintenance($id) {
        $this->layouts
                ->add_include_js("js/datepicker/bootstrap-datepicker.js")
                ->add_include_js("js/validate.js")
                ->add_include_css("css/datepicker/bootstrap-datepicker3.css");

//        $this->layouts->add_include_css("css/datatable/dataTables.bootstrap.css");
//        $this->layouts
//                ->add_include_js("js/datatable/jquery.dataTables.min.js")
//                ->add_include_js("js/datatable/dataTables.bootstrap.min.js");

        $data['maintenance_frequency'] = $this->Maintenance_model->get_frequency($id);
        $data['maintenance'] = $this->Maintenance_model->get_all_maintenance_records($id);
        $data['edit_arc_maintenance'] = $this->Maintenance_model->get_arc_maintenance_data($id);

        $data['permissions'] = $this->Maintenance_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_maintenance === '1') {
            $this->layouts->view("arc_maintenance_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add maintenance of ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function add_maintenance_files() {
        echo $transaction_id = $this->input->post('trans_id');
        echo $maintenance_id = $this->input->post('maintenance_id');
        $message = "";
        if (isset($_FILES['all_maintenance_files'])) {

            $all_maintenance_files = "uploads/maintenance/" . $maintenance_id . "/m/";
            foreach ($_FILES['all_maintenance_files']['tmp_name'] as $key => $tmp_name) {


                $tmp_nm = $_FILES["all_maintenance_files"]["tmp_name"][$key];
                $file_nm = basename($_FILES["all_maintenance_files"]['name'][$key]);
                if ($_FILES["all_maintenance_files"]["error"][$key] > 0) {
                    $message = "Error";
                } else {
                    $all_maintenance_files1 = $all_maintenance_files;
                    if (!is_dir($all_maintenance_files1)): mkdir($all_maintenance_files1, 0777, true);
                    endif;


                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $all_maintenance_files_dir_upload = $all_maintenance_files1 . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $all_maintenance_files_dir_upload)) {

                        /* $this->db->select('*');
                          $this->db->from('document_master');
                          $this->db->where('ref_id', $transaction_id);
                          $this->db->where('type', '12');
                          $this->db->where('sub_type', 'maintenance_file');
                          $exists = $this->db->get()->row();
                          if (!empty($exists)) {
                          $this->db->set('is_delete', 1);
                          $this->db->where('id', $exists->id);
                          $this->db->update('document_master');
                          } */

                        $update_sql = "UPDATE `document_master` SET `is_delete` = '1' WHERE `type` = 12 AND `sub_type` = 'maintenance_file' and ref_id = $transaction_id";
                        $this->db->query($update_sql);

                        $existing = $data_files = array(
                            'ref_id' => $transaction_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => '12',
                            'sub_type' => 'maintenance_file'
                        );
//                        echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $message = "Error";
                    }
                }
            }
        }
    }

    function add_calibration_files() {
        $transaction_id = $this->input->post('trans_id');
        $maintenance_id = $this->input->post('maintenance_id');
        $message = "";
        if (isset($_FILES['all_calibration_files'])) {

            $all_calibration_files = "uploads/maintenance/" . $maintenance_id . "/c/";
            foreach ($_FILES['all_calibration_files']['tmp_name'] as $key => $tmp_name) {


                $tmp_nm = $_FILES["all_calibration_files"]["tmp_name"][$key];
                $file_nm = basename($_FILES["all_calibration_files"]['name'][$key]);
                if ($_FILES["all_calibration_files"]["error"][$key] > 0) {
                    $message = "Error";
                } else {
                    $all_calibration_files1 = $all_calibration_files;
                    if (!is_dir($all_calibration_files1)): mkdir($all_calibration_files1, 0777, true);
                    endif;


                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $all_calibration_files_dir_upload = $all_calibration_files1 . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $all_calibration_files_dir_upload)) {



                        $update_sql = "UPDATE `document_master` SET `is_delete` = '1' WHERE `type` = 12 AND `sub_type` = 'calibration_file' and ref_id = $transaction_id";
                        $this->db->query($update_sql);

                        $data_files = array(
                            'ref_id' => $transaction_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => '12',
                            'sub_type' => 'calibration_file'
                        );
//                        echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $message = "Error";
                    }
                }
            }
        }
    }

    function add_maintenance() {
        $arc_maintenance_id = $this->input->post('arc_maintenance_id');
        $maintenance_transaction = array(
            'arc_maintenance_id' => $arc_maintenance_id,
            'maintenance_date' => date('Y-m-d', strtotime($this->input->post('maintenance_date'))),
            'maintenance_due_date' => date('Y-m-d', strtotime($this->input->post('maintenance_due_date'))),
            'maintenance_type' => $this->input->post('maintenance_type'),
            'maintenance_performed_by' => $this->input->post('maintenance_performed_by'),
            'created_by' => $this->session->userdata('id'),
            'created' => date('Y-m-d H:i:s', time())
        );

        $last_id = $this->Maintenance_model->add_maintenance($maintenance_transaction);


        $message = "";
        if (isset($_FILES['all_maintenance_files'])) {

            $all_maintenance_files = "uploads/maintenance/" . $arc_maintenance_id . "/m/";
            foreach ($_FILES['all_maintenance_files']['tmp_name'] as $key => $tmp_name) {


                $tmp_nm = $_FILES["all_maintenance_files"]["tmp_name"][$key];
                $file_nm = basename($_FILES["all_maintenance_files"]['name'][$key]);
                if ($_FILES["all_maintenance_files"]["error"][$key] > 0) {
                    $message .= "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {
                    $all_maintenance_files1 = $all_maintenance_files;
                    if (!is_dir($all_maintenance_files1)): mkdir($all_maintenance_files1, 0777, true);
                    endif;


                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $all_maintenance_files_dir_upload = $all_maintenance_files1 . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $all_maintenance_files_dir_upload)) {
                        $data_files = array(
                            'ref_id' => $last_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => '12',
                            'sub_type' => 'maintenance_file'
                        );
//                        echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $message .= "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }


        $this->session->set_flashdata('add_maintenance', array('message' => 'The maintenance has been added successfully...' . $message));

        $comment = array(
            'table_name' => 'arc_maintenance',
            'record_id' => $arc_maintenance_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => 'maintenance done.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Maintenance_model->enter_comment($comment);
    }

    function add_calibration() {
        $arc_maintenance_id = $this->input->post('arc_maintenance_id');
        $calibration_transaction = array(
            'arc_maintenance_id' => $arc_maintenance_id,
            'calibration_date' => date('Y-m-d', strtotime($this->input->post('calibration_date'))),
            'calibration_due_date' => date('Y-m-d', strtotime($this->input->post('calibration_due_date'))),
            'calibration_type' => $this->input->post('calibration_type'),
            'calibration_performed_by' => $this->input->post('calibration_performed_by'),
            'created_by' => $this->session->userdata('id'),
            'created' => date('Y-m-d H:i:s', time())
        );

        $last_id = $this->Maintenance_model->add_calibration($calibration_transaction);

        $message = "";

        if (isset($_FILES['all_calibration_files'])) {

            $all_calibration_files = "uploads/maintenance/" . $arc_maintenance_id . "/c/";
            foreach ($_FILES['all_calibration_files']['tmp_name'] as $key => $tmp_name) {


                $tmp_nm = $_FILES["all_calibration_files"]["tmp_name"][$key];
                $file_nm = basename($_FILES["all_calibration_files"]['name'][$key]);
                if ($_FILES["all_calibration_files"]["error"][$key] > 0) {
                    $message .= "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {
                    $all_calibration_files1 = $all_calibration_files;
                    if (!is_dir($all_calibration_files1)): mkdir($all_calibration_files1, 0777, true);
                    endif;


                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $all_calibration_files_dir_upload = $all_calibration_files1 . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $all_calibration_files_dir_upload)) {
                        $data_files = array(
                            'ref_id' => $last_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => '12',
                            'sub_type' => 'calibration_file'
                        );
//                        echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $message .= "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }

        $this->session->set_flashdata('add_calibration', array('message' => 'The calibration has been added successfully...' . $message));

        $comment = array(
            'table_name' => 'arc_maintenance',
            'record_id' => $arc_maintenance_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => 'calibration done.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Maintenance_model->enter_comment($comment);
    }

    function delete() {
        $id = $this->input->post('id');
        $arc_ref = $this->input->post('arc_ref');
        $data = array('is_delete' => '1');
        $comment = array(
            'table_name' => 'arc_maintenance',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $arc_ref . ' deleted.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Maintenance_model->enter_comment($comment);
        $this->Maintenance_model->arc_maintenance_delete($id, $data);
    }

}
