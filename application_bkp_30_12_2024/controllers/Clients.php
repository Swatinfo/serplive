<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Clients extends Secure_area
{

    function __construct()
    {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        $this->layouts->set_title(PRODUCT_NAME ." Management:Clients");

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
        $data['permissions'] = $this->Clients_model->get_permissions($this->session->userdata('id'));
        $data['clients'] = $this->Clients_model->get_all_clients();
        $this->layouts->view("clients_view", array(), $data, true);
    }

    public function add()
    {

        $this->layouts
            //                ->add_include_js("js/datepicker/jquery.min.js")
            //                ->add_include_js("js/datepicker/jquery-ui.min.js")
            //                ->add_include_css("css/datepicker/jquery-ui.css")
            ->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/validate.js")
            ->add_include_css("css/datepicker/bootstrap-datepicker3.css");

        $data['permissions'] = $this->Clients_model->get_permissions($this->session->userdata('id'));
        $data['audit_records'] = array();
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->add_rec === '1') {
            $this->layouts->view("clients_add");
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function insert()
    {
        $client_code = $this->input->post('client_code');
        $name = $this->input->post('name');
        echo $res = $this->Clients_model->add_clients_exist($name, $client_code);
        if ($res == 'TRUE') {
            $status = $this->input->post('status');
            if ($status == 'Active')
                $s = '1';
            if ($status == 'Deactive')
                $s = '0';
            if ($status == 'OnHold')
                $s = '2';
            $approval_date = date('Y-m-d', strtotime($this->input->post('approval_date')));
            $data = array(
                'name' => trim($name),
                'email' => trim($this->input->post('email')),
                'address' => trim($this->input->post('address')),
                'address_2' => trim($this->input->post('address2')),
                'address_3' => trim($this->input->post('address3')),
                'client_code' => trim($client_code),
                'qa_contact_person' => trim($this->input->post('qa_contact_person')),
                'qa_phone_number' => trim($this->input->post('qa_phone_number')),
                'commercial_contact_person' => trim($this->input->post('commercial_contact_person')),
                'commercial_phone_number' => trim($this->input->post('commercial_phone_number')),
                'created_by' => $this->session->userdata('id'),
                'created' => date('Y-m-d H:i:s', time()),
                'modified' => date('Y-m-d H:i:s', time()),
                'status' => $s,
                'approval_date' => $approval_date,
            );
            $this->session->set_flashdata('add_client', array('message' => 'The Client has been Added...'));
            $last_id = $this->Clients_model->clients_add($data);
            $comment = array(
                'table_name' => 'clients',
                'record_id' => $last_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => $client_code . ' created.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Clients_model->enter_comment($comment);


            $client_id =  $last_id;
            $client_code = $client_code;
            $last_audit_date = date('Y-m-d', strtotime($this->input->post('last_audit_date')));
            $next_audit_date = date('Y-m-d', strtotime($this->input->post('next_audit_date')));
            // $next_revision_date = date('Y-m-d', strtotime($this->input->post('next_revision_date')));
            $audit_insert_data = array(
                'client_id ' => $client_id,
                'last_audit_date' => $last_audit_date,
                'next_audit_date' => $next_audit_date,
                // 'next_revision_date' => $next_revision_date,
                'is_delete' => 0,
                'created_by' =>  $this->session->userdata('id'),
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->db->insert('client_audit', $audit_insert_data);
            $transaction_id =  $this->db->insert_id();


            $message = "";
            if (isset($_FILES['client_files'])) {

                $client_files = "uploads/clients/" . $client_id;
                foreach ($_FILES['client_files']['tmp_name'] as $key => $tmp_name) {


                    $tmp_nm = $_FILES["client_files"]["tmp_name"][$key];
                    $file_nm = basename($_FILES["client_files"]['name'][$key]);
                    if ($_FILES["client_files"]["error"][$key] > 0) {
                        $message = "Error";
                    } else {
                        $all_audit_file1 = $client_files;
                        if (!is_dir($all_audit_file1)) : mkdir($all_audit_file1, 0777, true);
                        endif;


                        $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                        $ext = strtolower($ext);
                        $fname = str_replace("." . $ext, "", $file_nm);
                        $fname = $fname . "-" . time() . "." . $ext;
                        $file_nm_upload = $fname;

                        $all_audit_files_dir_upload = $all_audit_file1 . "/" . $file_nm_upload;
                        if (move_uploaded_file($tmp_nm, $all_audit_files_dir_upload)) {



                            // $update_sql = "UPDATE `document_master` SET `is_delete` = '1' WHERE `type` = 19 AND `sub_type` = 'client_files' and ref_id = $transaction_id";
                            // $this->db->query($update_sql);

                            $data_files = array(
                                'ref_id' => $transaction_id,
                                'name' => $fname,
                                'date' => date('Y-m-d'),
                                'type' => '20',
                                'sub_type' => 'client_files'
                            );
                            //                        echo "<pre>" . print_r($data_files, true);
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $message = "Error";
                        }
                    }
                }
            }

            $all_users = $this->Users_model->get_all_user();
            // roles : 1. Administration, 2. QA
            // $user_data = $this->Users_model->get_user_by_role(1);
            foreach ($all_users as $user) {
                if ($user->id != $this->session->userdata('id')) {
                    $notification[] = array(
                        'record_id' => $last_id,
                        'ref_number' => trim($client_code),
                        'user_id' => $user->id,
                        'module_id' => 'clients',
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

    function view($id)
    {
        $data['clients'] = $this->Clients_model->view_clients($id);
        $data['permissions'] = $this->Clients_model->get_permissions($this->session->userdata('id'));
        $data['audit_records'] = $this->Clients_model->get_audit_data($id);
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->view_rec === '1') {
            $this->layouts->view("clients_info", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to view the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function edit($id)
    {

        $this->layouts
            //                ->add_include_js("js/datepicker/jquery.min.js")
            //                ->add_include_js("js/datepicker/jquery-ui.min.js")
            //                ->add_include_css("css/datepicker/jquery-ui.css")
            ->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/validate.js")
            ->add_include_css("css/datepicker/bootstrap-datepicker3.css");

        $data['clients'] = $this->Clients_model->view_clients($id);
        $data['permissions'] = $this->Clients_model->get_permissions($this->session->userdata('id'));
        $data['audit_records'] = $this->Clients_model->get_audit_data($id);
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->edit_rec === '1') {
            $this->layouts->view("clients_add", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    function update()
    {
        $id = $this->input->post('id');
        $client_code = $this->input->post('client_code');
        $name = $this->input->post('name');
        echo $res = $this->Clients_model->update_clients_exist($id, $name, $client_code);
        if ($res == 'TRUE') {
            $status = $this->input->post('status');
            if ($status == 'Active')
                $s = '1';
            if ($status == 'Deactive')
                $s = '0';
            if ($status == 'OnHold')
                $s = '2';
            $approval_date = date('Y-m-d', strtotime($this->input->post('approval_date')));
            $data = array(
                'name' => trim($name),
                'email' => trim($this->input->post('email')),
                'address' => trim($this->input->post('address')),
                'address_2' => trim($this->input->post('address2')),
                'address_3' => trim($this->input->post('address3')),
                'client_code' => trim($client_code),
                'qa_contact_person' => trim($this->input->post('qa_contact_person')),
                'qa_phone_number' => trim($this->input->post('qa_phone_number')),
                'commercial_contact_person' => trim($this->input->post('commercial_contact_person')),
                'commercial_phone_number' => trim($this->input->post('commercial_phone_number')),
                'modified' => date('Y-m-d H:i:s', time()),
                'status' => $s,
                'approval_date' => $approval_date,
            );
            $comment = array(
                'table_name' => 'clients',
                'record_id' => $id,
                'comment' => trim($this->input->post('comment')),
                'user_id' => $this->session->userdata('id'),
                'activity' => $client_code . ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );

            $all_users = $this->Users_model->get_all_user();
            // roles : 1. Administration, 2. QA
            // $user_data = $this->Users_model->get_user_by_role(1);
            foreach ($all_users as $user) {
                if ($user->id != $this->session->userdata('id')) {
                    $notification[] = array(
                        'record_id' => $id,
                        'ref_number' => trim($client_code),
                        'user_id' => $user->id,
                        'module_id' => 'clients',
                        'action_type' => 'update',
                        'added_by' => $this->session->userdata('id'),
                        'is_read' => '0',
                    );
                }
            }
            if (count($notification) > 0) {
                $this->Dashbord->add_notification($notification);
            }
            $this->session->set_flashdata('update_client', array('message' => 'The Client Details has been Updated Successfully...'));
            $this->Clients_model->clients_update($id, $data, $comment);
        }
    }

    function add_client_audit_record()
    {
        $client_id = $this->input->post('client_id');
        $client_code = $this->input->post('client_code');
        $last_audit_date = date('Y-m-d', strtotime($this->input->post('last_audit_date')));
        $next_audit_date = date('Y-m-d', strtotime($this->input->post('next_audit_date')));
        // $next_revision_date = date('Y-m-d', strtotime($this->input->post('next_revision_date')));


        $data = array(
            'client_id ' => $client_id,
            'last_audit_date' => $last_audit_date,
            'next_audit_date' => $next_audit_date,
            // 'next_revision_date' => $next_revision_date,
            'is_delete' => 0,
            'created_by' =>  $this->session->userdata('id'),
            'created' => date('Y-m-d H:i:s', time())
        );

        $comment = array(
            'table_name' => 'clients',
            'record_id' => $client_id,
            'comment' => "New revision history added",
            'user_id' => $this->session->userdata('id'),
            'activity' => $client_code . ' updated.',
            'created' => date('Y-m-d H:i:s', time())
        );

        $transaction_id = $this->Clients_model->add_client_audit_record($data, $comment);
        $message = "";
        if (isset($_FILES['audit_add_file'])) {

            $audit_add_file = "uploads/clients/" . $client_id;
            foreach ($_FILES['audit_add_file']['tmp_name'] as $key => $tmp_name) {


                $tmp_nm = $_FILES["audit_add_file"]["tmp_name"][$key];
                $file_nm = basename($_FILES["audit_add_file"]['name'][$key]);
                if ($_FILES["audit_add_file"]["error"][$key] > 0) {
                    $message = "Error";
                } else {
                    $all_audit_file1 = $audit_add_file;
                    if (!is_dir($all_audit_file1)) : mkdir($all_audit_file1, 0777, true);
                    endif;


                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $all_audit_files_dir_upload = $all_audit_file1 . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $all_audit_files_dir_upload)) {



                        // $update_sql = "UPDATE `document_master` SET `is_delete` = '1' WHERE `type` = 19 AND `sub_type` = 'client_files' and ref_id = $transaction_id";
                        // $this->db->query($update_sql);

                        $data_files = array(
                            'ref_id' => $transaction_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => '20',
                            'sub_type' => 'client_files'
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

    function add_audit_files()
    {
        $transaction_id = $this->input->post('trans_id');
        $client_id = $this->input->post('client_id');
        $message = "";
        if (isset($_FILES['all_client_files'])) {



            $all_client_files = "uploads/clients/" . $client_id;
            foreach ($_FILES['all_client_files']['tmp_name'] as $key => $tmp_name) {


                $tmp_nm = $_FILES["all_client_files"]["tmp_name"][$key];
                $file_nm = basename($_FILES["all_client_files"]['name'][$key]);
                if ($_FILES["all_client_files"]["error"][$key] > 0) {
                    $message = "Error";
                } else {
                    $all_audit_file1 = $all_client_files;
                    if (!is_dir($all_audit_file1)) : mkdir($all_audit_file1, 0777, true);
                    endif;


                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $all_audit_files_dir_upload = $all_audit_file1 . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $all_audit_files_dir_upload)) {



                        // $update_sql = "UPDATE `document_master` SET `is_delete` = '1' WHERE `type` = 19 AND `sub_type` = 'client_files' and ref_id = $transaction_id";
                        // $this->db->query($update_sql);

                        $data_files = array(
                            'ref_id' => $transaction_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => '20',
                            'sub_type' => 'client_files'
                        );
                        //                        echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $message = "Error";
                    }
                }
            }

            $updatedata = array(
                'updated_by' =>  $this->session->userdata('id'),
                'updated' => date('Y-m-d H:i:s', time())
            );
            $this->db->where('id', $transaction_id);
            $this->db->update('client_audit', $updatedata);


            $comment = array(
                'table_name' => 'clients',
                'record_id' => $client_id,
                'comment' => "Document attached",
                'user_id' => $this->session->userdata('id'),
                'activity' => $client_code . ' updated.',
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->db->insert('arc_logs', $comment);
        }
    }


    function delete($id)
    {
        $id = $this->input->post('id');
        $client_code = $this->input->post('client_code');
        $data = array('is_delete' => '1');
        $comment = array(
            'table_name' => 'clients',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $client_code . ' deleted.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Clients_model->enter_comment($comment);
        $this->Clients_model->client_delete($id, $data);
    }
}
