<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

//require_once("./vendor/dompdf/dompdf/autoload.inc.php");
require_once("./vendor/autoload.php");

use Dompdf\Dompdf;
use Dompdf\Options;

class Training extends Secure_area
{

    function __construct()
    {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        $this->layouts->set_title(PRODUCT_NAME . " Management:Training");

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

    public function index()
    {
        /* Include CSS and JS Files */
        $this->layouts->add_include_css("css/datatable/dataTables.bootstrap.css");

        $this->layouts
            ->add_include_js("js/datatable/jquery.dataTables.min.js")
            ->add_include_js("js/datatable/dataTables.bootstrap.min.js");

        $data['trainings'] = $this->Training_model->get_all_trainings();
        $data['status'] = $this->Status_masters_model->get_all_status();

        //        print_r($data);


        $data['permissions'] = $this->Training_model->get_permissions($this->session->userdata('id'));
        //        $data['users'] = $this->Users_model->get_all_user();
        $this->layouts->view("training_list", array(), $data, true);
    }

    public function get_ref_no()
    {
        $type = $this->input->post('type');
        $field = $this->input->post('field');
        if ($type == "") {
            echo "<option value=''> - - - - - SELECT - - - - - </option>";
        }
        $ref_nos = $this->Training_model->get_all_ref_no($field, $type);
        $return = "<option value=''> - - - - - SELECT - - - - - </option>";
        foreach ($ref_nos as $ref) {
            $return .= '<option value="' . $ref->$field . '">' . $ref->$field . '</option>';
        }
        echo $return;
    }

    public function get_ref_no_version()
    {
        $type = $this->input->post('type');
        $ref_no = $this->input->post('ref_no');
        if ($type == "") {
            echo "<option value=''> - - - - - SELECT - - - - - </option>";
        }
        $ref_nos = $this->Training_model->get_all_ref_no_versions($type, $ref_no);
        $return = "<option value=''> - - - - - SELECT - - - - - </option>";
        //        foreach ($ref_nos as $ref) {
        for ($i = 0; $i <= $ref_nos->version; $i++) {
            $return .= '<option value="' . $i . '">' . $i . '</option>';
        }
        //        }
        echo $return;
    }

    public function start_training($id)
    {
        $this->layouts->add_include_css("css/datepicker/datepicker.css");
        $this->layouts->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/jquery.fileDownload.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckeditor/config.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $training = $this->Training_model->get_training($id);
        $data['trainings'] = $training;

        $data['training_documents'] = $this->Training_model->get_all_training_docs($id);
        if ($training->type == 1) {
            $ref = $this->Document_records_model->get_document_by_ref_no($training->ref_no, 'sop_master');
            $data['main_documents'] = $this->Document_records_model->get_all_sop_documents($ref->id);
        }
        $data['users'] = $this->Training_model->get_all_users();
        $data['training_users'] = $this->Training_model->get_all_training_users_status($id);

        $data['training_questions'] = $this->Training_model->get_all_training_questions($id);
        $data['training_id'] = $id;
        $data['permissions'] = $this->Training_model->get_permissions($this->session->userdata('id'));
        $this->ckeditor->basePath = '../../assets/ckeditor/';
        $this->ckeditor->config['language'] = 'en';


        $this->ckfinder->SetupCKEditor($this->ckeditor, '../../asset/ckfinder/');
        $this->layouts->view("start_training", array(), $data, true);
    }

    public function start_exam($id)
    {
        $this->layouts->add_include_css("css/datepicker/datepicker.css");
        $this->layouts->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/jquery.fileDownload.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckeditor/config.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $training = $this->Training_model->get_training($id);
        $data['trainings'] = $training;

        $data['training_documents'] = $this->Training_model->get_all_training_docs($id);
        if ($training->type == 1) {
            $ref = $this->Document_records_model->get_document_by_ref_no($training->ref_no, 'sop_master');
            $data['main_documents'] = $this->Document_records_model->get_all_sop_documents($ref->id);
        }
        $data['users'] = $this->Training_model->get_all_users();
        //        $data['training_users'] = $this->Training_model->get_all_training_users_status($id);

        $data['training_questions'] = $this->Training_model->get_all_training_questions($id);
        $data['training_id'] = $id;
        $data['permissions'] = $this->Training_model->get_permissions($this->session->userdata('id'));
        $this->ckeditor->basePath = '../../assets/ckeditor/';
        $this->ckeditor->config['language'] = 'en';

        $this->ckfinder->SetupCKEditor($this->ckeditor, '../../asset/ckfinder/');
        $this->layouts->view("start_exam", array(), $data, true);
    }

    public function add_training()
    {

        $this->layouts->add_include_css("css/datepicker/datepicker.css")
            ->add_include_css("css/multiSelect.css");

        $this->layouts->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckeditor/config.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $data = array();
        $data['users'] = $this->Training_model->get_all_users();
        $this->layouts->view("training_add", array(), $data, true);
    }

    public function edit_training($id)
    {

        $this->layouts->add_include_css("css/datepicker/datepicker.css")
            ->add_include_css("css/multiSelect.css");

        $this->layouts->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckeditor/config.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $data = array();
        $data['users'] = $this->Training_model->get_all_users();
        $data['training_users'] = $this->Training_model->get_all_training_users($id);
        $data['training_docs'] = $this->Training_model->get_all_training_docs($id);
        $training = $this->Training_model->get_training($id);
        $data['training'] = $training;
        $type = "";
        $field = "";
        //        if ($data['training']->type == 1) {
        $type = "sop_master";
        $field = "ref_no";
        $data['field'] = $field;
        $data['type'] = $type;
        $data['ref_nos'] = $this->Training_model->get_all_ref_no($field, $type);
        $data['versions'] = 0;
        if ($data['training']->type == 1) {
            $data['versions'] = $this->Training_model->get_all_ref_no_versions($data['training']->type, $data['training']->ref_no);
            $data['versions'] = $data['versions']->version;
        } else {
            $data['versions'] = 1;
        }




        if ($training->type == 1) {
            $ref = $this->Document_records_model->get_document_by_ref_no($training->ref_no, 'sop_master');
            $data['main_documents'] = $this->Document_records_model->get_all_sop_documents($ref->id);
        }
        //        }

        $this->layouts->view("training_edit", array(), $data, true);
    }

    public function get_training_name()
    {

        $ref_no = $this->input->post('ref_no');
        $version = $this->input->post('version');
        $version = sprintf("%02d", $version);

        $name = $this->Training_model->get_sop_name($ref_no, $version);
        if (!empty($name)) {
            echo $ref_no . "-" . $version . "-" . $name->sop_title;
        }
    }

    public function view_training($id)
    {



        $this->layouts->add_include_css("css/datepicker/datepicker.css");
        $this->layouts->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/jquery.fileDownload.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckeditor/config.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $training = $this->Training_model->get_training($id);
        $data['trainings'] = $training;

        $data['training_documents'] = $this->Training_model->get_all_training_docs($id);
        if ($training->type == 1) {
            $ref = $this->Document_records_model->get_document_by_ref_no($training->ref_no, 'sop_master');
            $data['main_documents'] = $this->Document_records_model->get_all_sop_documents($ref->id);
        }
        $data['users'] = $this->Training_model->get_all_users();
        $data['training_users'] = $this->Training_model->get_all_training_users_status($id);

        $data['training_questions'] = $this->Training_model->get_all_training_questions($id);
        $data['training_id'] = $id;
        $data['permissions'] = $this->Training_model->get_permissions($this->session->userdata('id'));
        $this->ckeditor->basePath = '../../assets/ckeditor/';
        $this->ckeditor->config['language'] = 'en';

        $this->ckfinder->SetupCKEditor($this->ckeditor, '../../asset/ckfinder/');
        $this->layouts->view("training_view", array(), $data, true);
    }

    public function view_training_status($id)
    {



        $this->layouts->add_include_css("css/datepicker/datepicker.css");
        $this->layouts->add_include_js("js/datepicker/bootstrap-datepicker.js")
            ->add_include_js("js/jquery.fileDownload.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckeditor/config.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $training = $this->Training_model->get_training($id);
        $data['trainings'] = $training;

        $data['all_status'] = $this->Training_model->get_all_training_users_status_export_view($id);


        $data['training_id'] = $id;
        $data['permissions'] = $this->Training_model->get_permissions($this->session->userdata('id'));

        $this->layouts->view("view_training_status", array(), $data, true);
    }

    public function download_certificate($id)
    {
        $data = array();


        $training = $this->Training_model->get_training($id);
        $training_user = $this->Training_model->get_all_training_users_status_single($id, $this->session->userdata('id'));
        $training_user = $training_user[0];
        $data['trainings'] = $training;
        $data['training_user'] = $training_user;

        $filename = $training->name . "-" . ucfirst($training_user->first_name) . " " . ucfirst($training_user->last_name);

        $html = $this->load->view('training_certificate', $data, true);
        //        $this->load->view("training_certificate", $data);


        $options = new Options();
        $options->setIsRemoteEnabled(true);

        $dompdf = new DOMPDF($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream($filename);
    }

    public function update_attempt_count()
    {
        $return = array();
        $allpost = $this->input->post('postdata');
        parse_str($allpost, $output);
        //        print_r($output);
        $query = "update training_participants set attempt_count = attempt_count + 1 where id = " . $output['participent_id'];
        $this->db->query($query);
        $return['status'] = "TRUE";
        echo json_encode($return);
    }

    public function unblock_user()
    {
        $id = $this->input->post('id');
        $user_name = $this->input->post('user_name');
        $training_name = $this->input->post('training_name');

        echo $query = "update training_participants set attempt_count = 0 where id = " . $id;
        $this->db->query($query);

        $comment = array(
            'record_id' => $id,
            'table_name' => 'training',
            'comment' => "user $user_name unblock for training $training_name.",
            'user_id' => $this->session->userdata('id'),
            'activity' => "user $user_name unblock for training $training_name.",
            'created' => date('Y-m-d H:i:s', time())
        );
        //        print_r($comment);
        $this->Training_model->enter_comment($comment);
    }

    public function update_read_accept()
    {
        $return = array();
        $allpost = $this->input->post('postdata');
        parse_str($allpost, $output);
        //        print_r($output);
        $query = "update training_participants set is_accepted = 1 where id = " . $output['participent_id'];
        $this->db->query($query);
        $return['status'] = "TRUE";
        echo json_encode($return);
    }

    public function complete_training()
    {
        $return = array();
        $allpost = $this->input->post('postdata');
        parse_str($allpost, $output);
        //        print_r($output);

        $correct_answers = explode(",", $output['correct_answers']);
        //        print_r($correct_answers);
        $percentage = 60;
        $totalPer = count($output['radiobutton']);



        $finalPer = ($percentage / 100) * $totalPer;
        $total = 0;
        $index = 0;
        $return['total_score'] = $totalPer;
        foreach ($output['radiobutton'] as $key => $value) {
            $correct = 0;
            if ($value == $correct_answers[$index]) {
                $total++;
                $correct = 1;
            }
            $insert_data = array(
                'training_id' => $output['exam_id'],
                'participant_id' => $output['participent_id'],
                'user_id' => $this->session->userdata('id'),
                'question_id' => $key,
                'answer' => $correct_answers[$index],
                'is_correct' => $correct
            );
            $this->Training_model->save_exam($insert_data);
            $index++;
        }
        if ($total >= $finalPer) {
            $update_data = array(
                'completed_date' => date('Y-m-d'),
                'effectivness_check' => '1',
            );
            $this->Training_model->update_trining_result($update_data, $output['participent_id']);
            $return['status'] = "TRUE";
            $return['message'] = "Congratulations! You have completed the training. <br /><br /> Your score: " . $total . "/" . $totalPer;
            $return['achived_score'] = $total;



            $this->db->select('training_master.*,users.username');
            $this->db->from('training_master');
            $this->db->join('users', 'users.id = ' . $this->session->userdata('id'));
            $this->db->where('training_master.id', $output['exam_id']);

            $training_data = $this->db->get()->row();

            $comment = array(
                "table_name" => 'training',
                "record_id" => $output['exam_id'],
                "comment" => "user $training_data->username  has completed the training for Reference $training_data->ref_no version  $training_data->version.",
                "user_id" => $this->session->userdata('id'),
                "activity" => "user $training_data->username  has completed the training for Reference $training_data->ref_no version  $training_data->version.",
                "created" => date("Y-m-d H:i:s"),
            );
            $this->db->insert('arc_logs', $comment);
        } else {
            $return['status'] = "FALSE";
            $return['message'] = "Sorry you have not given the minimum required correct answers.Please Try again. <br /><br /> Your score: " . $total . "/" . $totalPer;
            $return['achived_score'] = $total;
        }
        $all_status = $this->Training_model->get_all_training_users_status($output['exam_id']);
        $completed = 1;
        foreach ($all_status as $status) {
            if ($status->effectivness_check == 0) {
                $completed = 0;
            }
        }
        if ($completed == 1) {
            $query = "update training_master set status = 3 where id = " . $output['exam_id'];
            $this->db->query($query);
        }
        session_start();
        if (isset($_SESSION["start_time"])) {
            unset($_SESSION["start_time"]);
        }
        echo json_encode($return);
    }

    public function save_training()
    {
        $return = array();
        $allpost = $this->input->post('postdata');
        parse_str($allpost, $output);
        //        print_r($output);

        if ($output['target_date'] != "") {
            $target_date = date('Y-m-d', strtotime($output['target_date']));
        } else {
            $target_date = "0000-00-00";
        }
        $ref_no = "";
        $version = "";
        if ($output['training_type'] !== "1") {
            $ref_no = $output['refrence_no_other'];
            $version = $output['version_other'];
        } else {
            $ref_no = $output['refrence_no'];
            $version = $output['version'];
        }

        $data = array(
            'type' => $output['training_type'],
            'ref_no' => $ref_no,
            'version' => $version,
            'name' => $output['training_name'],
            'target_date' => $target_date,
            'status' => 1,
            'created' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('id')
        );
        //        print_r($data);
        $id = $this->Training_model->save_training($data);


        $comment = array(
            'record_id' => $id,
            'table_name' => 'training',
            'comment' => '',
            'user_id' => $this->session->userdata('id'),
            'activity' => $output['training_name'] . ' - created.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Training_model->enter_comment($comment);

        foreach ($output['users'] as $key => $user) {
            $data_participants = array(
                'training_id' => $id,
                'user_id' => $user,
                'result' => '0',
                'completed_date' => '0000-00-00',
                'target_date' => $target_date,
                'is_delete' => 0,
                'effectivness_check' => 0
            );
            $this->Training_model->save_training_participants($data_participants);
        }

        $return['training_id'] = $id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Recored added successfully.";


        if (isset($_FILES['files']) && !empty($_FILES['files'])) {
            $target_dir = "uploads/Training/" . $id . "/";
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
                            'training_id' => $id
                        );
                        $this->Training_model->update_document($data, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'training_id' => $id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                        );
                        $this->Training_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }


        $comment = array(
            'table_name' => 'training_master',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($output['training_name']) . ' - Created.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);

        echo json_encode($return);
    }

    function start_stop_training()
    {
        $id = $this->input->post('id');
        $start_training = $this->input->post('start_training');

        $data = array(
            'start_training' => $start_training
        );
        $this->Training_model->update_training($data, $id);
    }

    function update_training()
    {
        $return = array();
        $allpost = $this->input->post('postdata');
        parse_str($allpost, $output);
        $id = $output['training_id'];
        if ($output['target_date'] != "") {
            $target_date = date('Y-m-d', strtotime($output['target_date']));
        } else {
            $target_date = "0000-00-00";
        }
        $ref_no = "";
        $version = "";
        if ($output['training_type'] !== "1") {
            $ref_no = $output['refrence_no_other'];
            $version = $output['version_other'];
        } else {
            $ref_no = $output['refrence_no'];
            $version = $output['version'];
        }

        $data = array(
            'type' => $output['training_type'],
            'ref_no' => $ref_no,
            'version' => $version,
            'name' => $output['training_name'],
            'target_date' => $target_date,
            'status' => 1,
            'updated' => date('Y-m-d H:i:s'),
            'updated_by' => $this->session->userdata('id')
        );
        $this->Training_model->update_training($data, $id);


        $comment = array(
            'record_id' => $id,
            'table_name' => 'training',
            'comment' => '',
            'user_id' => $this->session->userdata('id'),
            'activity' => $output['training_name'] . ' - updated.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Training_model->enter_comment($comment);

        $all_users = explode(",", $output['old_users']);
        $del_users = array_diff($all_users, $output['users']);
        //        print_r($del_users);
        foreach ($del_users as $key => $user) {
            $data_delete = array(
                'is_delete' => 1,
            );
            $fields = array(
                'user_id' => $user,
                'training_id' => $id
            );
            $this->Training_model->update_training_participants($data_delete, $fields);
        }
        foreach ($output['users'] as $key => $user) {
            $data_participants = array(
                'training_id' => $id,
                'user_id' => $user,
                'result' => '0',
                'completed_date' => '0000-00-00',
                'target_date' => $target_date,
                'is_delete' => 0,
                'effectivness_check' => 0
            );
            $this->Training_model->save_training_participants($data_participants);
        }

        $return['training_id'] = $id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Recored added successfully.";


        if (isset($_FILES['files']) && !empty($_FILES['files'])) {
            $target_dir = "uploads/Training/" . $id . "/";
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
                            'training_id' => $id
                        );
                        $this->Training_model->update_document($data_delete, $fields);
                    }

                    if (move_uploaded_file($tmp_nm, $target_path)) {
                        $data_files = array(
                            'training_id' => $id,
                            'name' => $file_nm,
                            'date' => date('Y-m-d'),
                        );
                        $this->Training_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }



        $comment = array(
            'table_name' => 'training_master',
            'record_id' => $id,
            'user_id' => $this->session->userdata('id'),
            'activity' => trim($output['training_name']) . ' - Updated.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Document_records_model->enter_comment($comment);

        echo json_encode($return);
    }

    public function delete_training()
    {
        $id = $this->input->post('id');
        $data = array(
            'is_delete' => 1
        );
        $this->Training_model->delete_training($data, $id);
    }

    function cleanData($str)
    {

        // escape tab characters
        $str = preg_replace("/\t/", "\\t", $str);

        // escape new lines
        $str = preg_replace("/\r?\n/", "\\n", $str);

        // convert 't' and 'f' to boolean values
        if ($str == 't')
            $str = 'TRUE';
        if ($str == 'f')
            $str = 'FALSE';

        // force certain number/date formats to be imported as strings
        if (preg_match("/^0/", $str) || preg_match("/^\+?\d{8,}$/", $str) || preg_match("/^\d{4}.\d{1,2}.\d{1,2}/", $str)) {
            $str = "'$str";
        }

        // escape fields that include double quotes
        if (strstr($str, '"'))
            $str = '"' . str_replace('"', '""', $str) . '"';

        return $str;
    }

    public function download_results($id)
    {



        $all_status = $this->Training_model->get_all_training_users_status_export($id);
        //        echo "<pre>" . print_r($all_status, true) . "</pre>";
        $filename = $all_status[0]['Training_name'];


        header("Content-Disposition: attachment; filename=\"$filename\".xls");
        header("Content-Type: application/vnd.ms-excel");


        $columnHeader = '';
        $columnHeader = "Trainee Name" . "\t" . "Target Date" . "\t" . "Completed Date" . "\t";

        $setData = '';
        $data = '';
        $flag = false;
        foreach ($all_status as $row) {
            if ($row['userStatus'] == 1 && $row['is_delete'] == 1) {
                continue;
            }
            if ($row['userStatus'] != 1 && $row['Completed_date'] == "00-00-0000") {
                $row['Completed_date'] = "No longer with " . PRODUCT_NAME;
            }
            unset($row['userStatus']);
            unset($row['UserId']);
            unset($row['is_delete']);
            $data = "";
            unset($row['Training_name']);
            if (!$flag) {
                echo implode("\t", array_keys($row)) . "\r\n";
                $flag = true;
            }
            $data = implode("\t", array_values($row));
            $data = $this->cleanData($data);
            $data = implode("\t", array_values($row));
            echo $data . "\r\n";
            //            echo "\t". array_values($row)) . "\r\n";
            //            $rowData = '';
            //            foreach ($row as $key => $value) {
            //                if ($key == "Training_name") {
            //                    continue;
            //                }
            //                $value = '"' . $value . '"' . "\t";
            //                $rowData .= $value;
            //            }
            //            $setData .= trim($rowData) . "\r\n";
        }
        exit;
        //        echo ucwords($columnHeader) . "\r\n" . $setData . "\r\n";
        //        header("Content-type: application/octet-stream");
        //        header("Content-Disposition: attachment; filename=$filename.xls");
        //        header("Pragma: no-cache");
        //        header("Expires: 0");
    }
}
