<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Training_questions extends Secure_area {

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

    function add_questions($id) {
        /* Include CSS and JS Files */


        $this->layouts->add_include_css("css/datepicker/datepicker.css")
                ->add_include_css("css/datatable/dataTables.bootstrap.css");

        $this->layouts->add_include_js("js/datatable/jquery.dataTables.min.js")
                ->add_include_js("js/datatable/dataTables.bootstrap.min.js")
                ->add_include_js("js/datepicker/bootstrap-datepicker.js")
                ->add_include_js("js/multiSelect.js")
                ->add_include_js("assets/ckeditor/ckeditor.js")
                ->add_include_js("assets/ckfinder/ckfinder.js");



        $data['trainings'] = $this->Training_model->get_all_training_questions($id);
        $data['training_id'] = $id;
//        print_r($data);


        $data['permissions'] = $this->Training_model->get_permissions($this->session->userdata('id'));
//        $data['users'] = $this->Users_model->get_all_user();
        $this->layouts->view("training_questions", array(), $data, true);
    }

    function save_question() {
        $return = array();
        $allpost = $this->input->post('postdata');
        parse_str($allpost, $output);
        $id = $output['training_id'];

//        print_r($output);
        $data = array(
            'training_id' => $output['training_id'],
            'question' => $output['question'],
            'option1' => $output['option1'],
            'option2' => $output['option2'],
            'option3' => $output['option3'],
            'option4' => $output['option4'],
            'answer' => trim(str_replace("option", "", $output['answer'])),
            'created_date' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('id')
        );
        $return['id'] = $this->Training_model->save_question($data);

        $return['status'] = "TRUE";
        $return['message'] = " <br /> Question updated successfully.";

        $return['question'] = $output['question'];
        $return['option1'] = $output['option1'];
        $return['option2'] = $output['option2'];
        $return['option3'] = $output['option3'];
        $return['option4'] = $output['option4'];
        $answer_text = trim(str_replace("option", "", $output['answer']));

        $answer = "";
        if ($answer_text == 1) {
            $answer = "A";
        } else if ($answer_text == 2) {
            $answer = "B";
        } else if ($answer_text == 3) {
            $answer = "C";
        } else {
            $answer = "D";
        }
        $return['answer'] = $answer;
        $return['created_date'] = date('d-M-Y H:i:s');
        $return['created_by'] = $this->session->userdata('username');
         echo json_encode($return);
    }

    function delete_question() {
        $id = $this->input->post('id');
        $fields = array(
            'id' => $id
        );
        $data = array(
            'is_delete' => 1,
        );
        $this->Training_model->update_question($data, $fields);
    }

}
