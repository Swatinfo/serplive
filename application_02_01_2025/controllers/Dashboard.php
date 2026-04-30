<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';
require_once("./vendor/autoload.php");

use Dompdf\Dompdf;
use Dompdf\Options;
use Spipu\Html2Pdf\Html2Pdf;

class Dashboard extends Secure_area
{

    public function index()
    {


        $module_permissions = array();
        $permissions = $this->Users_model->get_all_permissions($this->session->userdata('id'));
        foreach ($permissions as $permission) {
            $module_permissions[$permission->module_name] = $permission->show_module;
        }
        $this->session->set_userdata('module_permission', $module_permissions);

        if ($this->session->userdata('id') == 1) {
            //            echo print_r($this->session->userdata['module_permission'], true);
        }


        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }
        /* Set Title */
        $this->layouts->set_title(PRODUCT_NAME . " Management:Pages");
        $this->layouts
            ->add_include_css("css/sweetalert.css")
            ->add_include_css("css/bootstrap.min.css")
            ->add_include_css("fonts/font-awesome-4/css/font-awesome.min.css")
            ->add_include_css("css/AdminLTE.min.css")
            ->add_include_css("css/skin-blue.min.css")
            ->add_include_css("css/datatable/dataTables.bootstrap.min.css")
            ->add_include_css("css/datatable/buttons.bootstrap.min.css");

        $this->layouts
            ->add_include_js("js/jquery.js")
            ->add_include_js("js/jQuery-2.1.4.min.js")
            ->add_include_js("js/validate.js")
            ->add_include_js("js/bootstrap.min.js")
            ->add_include_js("js/app.min.js")
            ->add_include_js("js/sweetalert.min.js")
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


        $curdate = strtotime(date('Y-m-d'));
        $mydate = strtotime(date('Y-m-15'));

        if ($curdate <= $mydate && $this->session->userdata('id') == 1) {
            $this->db->select('*');
            $this->db->from('material_types');
            $this->db->where('is_delete', 0);
            $materials = $this->db->get()->result();
            $year = date("Y");
            foreach ($materials as $material) {
                $pdata = $this->Dashbord->check_data_exists($year, $material->prefix);
                if (empty($pdata)) {

                    $data = array(
                        "material_type_id" => $material->prefix,
                        "year" => $year,
                        "used_for" => trim($material->product_used_for),
                        "total_record" => '0',
                        'created' => date('Y-m-d H:i:S')
                    );
                    $sql = $this->db->insert_string('material_type_records', $data) . ' ON DUPLICATE KEY UPDATE updated = "' . date('Y-m-d H:i:S') . '"';
                    $this->db->query($sql);
                }
            }

            $this->db->select('*');
            $this->db->from('document_types');
            $this->db->where('is_delete', 0);
            $materials = $this->db->get()->result();
            $year = date("Y");
            foreach ($materials as $material) {
                $pdata = $this->Dashbord->check_data_exists($year, $material->prefix);
                if (empty($pdata)) {
                    $data = array(
                        "material_type_id" => $material->prefix,
                        "total_record" => "0",
                        "year" => $year,
                        "used_for" => "Documentation",
                        "is_delete" => 0,
                        "created" => date('Y-m-d H:i:s'),
                        "updated" => date('Y-m-d H:i:s'),
                    );
                    $sql = $this->db->insert_string('material_type_records', $data) . ' ON DUPLICATE KEY UPDATE updated = "' . date('Y-m-d H:i:S') . '"';
                    $this->db->query($sql);
                }
            }
        }

        if ($this->session->userdata('id') == 1) {

            /*$client_specification_master1 = $this->db->query("SELECT * FROM `arc_logs` WHERE `table_name` LIKE 'client_specification' AND `comment` LIKE 'Approved' AND `activity` LIKE '%approved%' AND `created` >= '2023-01-01 00:00:00' GROUP by record_id ORDER BY `created` DESC");
            foreach ($client_specification_master1->result() as $index => $speci) {

                $update_speci = array(
                    'updated' => $speci->created
                );
                echo "($index + 1)...$speci->record_id....<pre>" . print_r($update_speci, true) . "</pre>";
//                $this->db->where('specification_id', $speci->record_id);
//                $this->db->update('client_specification_master', $update_speci);
            }*/
            $client_specification_master = $this->db->query("SELECT * FROM client_specification_master where allow_edit_sepc = 0 and is_delete = 0");
            foreach ($client_specification_master->result() as $index => $speci) {
                $query = $this->db->query("SELECT id FROM arc_inventories where status_master_id in(1,2)  and client_product_id = " . $speci->product_id . " and is_delete = 0");
                if ($query->num_rows() == 0) {
                    $update_speci = array(
                        'allow_edit_sepc' => 1,
                        'updated' => $speci->updated
                    );
                    //                    echo ($index + 1) . "...$speci->specification_id....<pre>" . print_r($update_speci, true) . "</pre>";
                    $this->db->where('specification_id', $speci->specification_id);
                    $this->db->update('client_specification_master', $update_speci);
                }
            }
        }
        //
        //            $year = date("Y");
        //
        //            $doc_types = array('OOS', 'DEV', 'CC', 'INS', 'CUC', 'IAUDIT', 'EAUDIT', 'PAUDIT', 'STB', 'CAPA/OOS', 'CAPA/DEV', 'CAPA/CC', 'CAPA/INS', 'CAPA/CUC', 'CAPA/IAUDIT', 'CAPA/EAUDIT', 'CAPA/PAUDIT', 'CAPA/STB');
        //            foreach ($doc_types as $key => $value) {
        //                $pdata = $this->Dashbord->check_data_rec_exists($year, $value);
        //                if (empty($pdata)) {
        //                    $data = array(
        //                        "material_type_id" => $value,
        //                        "total_record" => "0",
        //                        "year" => $year,
        //                        "used_for" => "Documentation",
        //                        "is_delete" => 0,
        //                        "created" => date('Y-m-d H:i:s'),
        //                        "updated" => date('Y-m-d H:i:s'),
        //                    );
        //                    $this->db->insert('document_records', $data);
        //                }
        //            }
        //            $m_types = array('S', 'L', 'COL', 'STD', 'MISC', 'CDSTD');
        //            foreach ($m_types as $key => $value) {
        //
        //                $pdata = $this->Dashbord->check_data_exists($year, $value);
        //                if (empty($pdata)) {
        //                    $data = array(
        //                        "material_type_id" => $value,
        //                        "year" => $year,
        //                        "used_for" => 'Internal Product',
        //                        "total_record" => '0',
        //                        'created' => date('Y-m-d H:i:S')
        //                    );
        //                    $sql = $this->db->insert_string('material_type_records', $data) . ' ON DUPLICATE KEY UPDATE updated = "' . date('Y-m-d H:i:S') . '"';
        //                    $this->db->query($sql);
        //                }
        //            }
        //        }
        /* $data['arc_product'] = $this->Dashbord->count_arc_product();
          $data['client_product'] = $this->count_client_product();
          $data['testing_tracker'] = $this->count_testing_tracker();
          $data['arc_partners'] = $this->count_arc_partners(); */

        $this->layouts->view("dashboard", array(), array(), true);
    }


    public function download_worksheet()
    {
        require 'vendor/autoload.php';
        echo "came here....<br />";
        //        echo "came here 11....<br />";
        //        echo "came here 11 111....<br />";
        //        use PhpOffice\PhpSpreadsheet\Spreadsheet;
        //        use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

        $inputFileType = 'Xls';
        $inputFileName = WEBSITE_DIRECTORY . '/application/controllers/worksheet_download.xls';
        $sheetname = 'Sheet #1';

        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileName);

        /**  Advise the Reader that we only want to load cell data  * */
        //        $reader->setReadDataOnly(true);
        //        $reader->setLoadSheetsOnly($sheetname);
        //
        //        /**  Load $inputFileName to a Spreadsheet Object  * */
        //        $spreadsheet = $reader->load($inputFileName);


        $rows = $reader->getSheet(0)->getRowIterator();
        $count = 1;

        foreach ($rows as $row) {
            $columns = $row->getCellIterator();
            $record_id = "";
            $record_time = "";
            foreach ($columns as $col_index => $column) {
                //                echo ".....".$col_index."...";
                if ($col_index == "A") {
                    $record_id = $column->getCalculatedValue();
                } else {
                    $record_time = $column->getValue();
                    $record_time = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($record_time);
                }
            }

            //            echo "<br />" . $record_id . "..." . date_format($record_time, 'd-M-Y H:i:s') . ".....";
            echo $count . $url = "<br />" . WEBSITE_URL . "/print_worksheet/print_pdf_admin/$record_id/" . date_format($record_time, 'd-M-Y H:i:s') . "<br />";
            //            

            $count++;
        }

        //        echo "<pre>" . print_r($spreadsheet, true) . "</pre>";
    }

    public function set_arc_training_log($user_id = 0)
    {
        echo "<br /> Started at..." . date("Y-m-d H:i:s") . "<br /><br />";
        echo $sql1 = "SELECT * FROM `arc_logs` WHERE `table_name` = 'training' AND `created` <= '2020-07-14 23:59:59' and activity like '%has comple%' ORDER BY `arc_logs`.`created` ASC";
        $result = $this->db->query($sql1)->result();
        echo "...." . count($result) . "<br /><br />";
        echo $sql = "SELECT * FROM `training_participants` WHERE `completed_date` <= '2020-07-14' and completed_date != '0000-00-00' ORDER BY `training_participants`.`completed_date` ASC, `training_participants`.`user_id` ASC, `training_participants`.`training_id` ASC";
        $result = $this->db->query($sql)->result();
        $total_entries = 0;

        if (!empty($sql)) {
            $i = 1;
            foreach ($result as $result_key => $row) {
                echo "<br />" . $i++;

                echo "...." . $sql_training_log = "select * from arc_logs WHERE `table_name` LIKE 'training' AND `record_id` = " . $row->training_id . " AND user_id =  " . $row->user_id . " AND activity LIKE '%has compl%'";
                $result_log = $this->db->query($sql_training_log)->result();
                echo "..." . count($result_log);
                if (count($result_log) > 1) {
                    //                    $total_entries = $total_entries + count($result_log);
                    $total_entries = $total_entries + 1;
                } else {
                    $total_entries = $total_entries + count($result_log);
                }


                //                echo "<br />" . $sql_training_log = "SELECT * FROM `arc_logs` WHERE `table_name` LIKE 'training' AND `user_id` = $row->user_id AND `created` LIKE '%$row->completed_date%' ORDER BY `created` ASC";
                //                $result_log = $this->db->query($sql_training_log)->result();
                //                $total_entries = $total_entries + count($result_log);
                //                if (!empty($result_log)) {
                //                    $log_time = "";
                //                    foreach ($result_log as $log_key => $log_data) {
                //                        if ($log_key == 0) {
                //                            $log_time = $log_data->created;
                //                            echo "<br /> $i update arc_logs set created = '" . $log_data->created . "' where id = " . $log_data->id;
                //                        } else {
                //                            $rand = rand(300, 420);
                //                            $newtimestamp = strtotime($log_data->created) + $rand;
                //                            $log_time = date("Y-m-d H:i:s", $newtimestamp);
                //                            echo "<br /> $i update arc_logs set created = '" . $log_time . "' where id = " . $log_data->id;
                //                        }
                //                        $i++;
                //                    }
                //                }
            }
        }
        echo "<br /> Ends at..." . date("Y-m-d H:i:s");
        echo "<br /><br />Total Records...." . $total_entries;
    }

    public function update_user_permissions($main_user, $update_user)
    {

        $this->db->select('*');
        $this->db->from('users_permissions');
        $this->db->where('user_id', $main_user);
        $user_data = $this->db->get()->result();
        foreach ($user_data as $data) {
            $update_data = (array)$data;

            $update_data['user_id'] = $update_user;
            unset($update_data['id']);
            unset($update_data['user_id']);
            unset($update_data['module_id']);
            echo "<pre>" . print_r($data, true) . "</pre>";
            echo "<pre>" . print_r($update_data, true) . "</pre>";

            $this->db->where('user_id', $update_user);
            $this->db->where('module_id', $data->module_id);
            $this->db->update('users_permissions', $update_data);
            echo $this->db->last_query();
            //exit;
        }
    }

    public function update_training_log()
    {
        return;
        /*
          if ($this->session->userdata('id') == 1) {
          $this->db->select('training_participants.*,users.username,training_master.ref_no,training_master.version');
          $this->db->from('training_participants');
          $this->db->join('users', 'users.id = training_participants.user_id');
          $this->db->join('training_master', 'training_master.id = training_participants.training_id');
          $this->db->where('completed_date !=', '0000-00-00');
          //            $this->db->where('completed_date <=', '2020-07-14');
          $trainings = $this->db->get()->result();

          foreach ($trainings as $trainings_key => $training_res) {
          // user dpipaliya has completed the traing for Reference QA018 version  2.
          $this->db->select('*');
          $this->db->from('arc_logs');
          $this->db->where('table_name LIKE', '%training%');
          $this->db->where('comment LIKE', '%has completed the traing%');
          $this->db->where('record_id', $training_res->training_id);
          $this->db->where('user_id', $training_res->user_id);
          $find_log = $this->db->get()->result();
          if (!empty($find_log)) {
          foreach ($find_log as $log) {
          $log->comment = str_replace("traing", "training", $log->comment);
          $log->activity = str_replace("traing", "training", $log->activity);

          $sql = "UPDATE arc_logs SET comment = '" . $log->comment . "', activity = '" . $log->activity . "' WHERE id = " . $log->id;
          if ($this->db->query($sql)) {
          echo "<br /> Exists " . ($trainings_key + 1) . " Updated...";
          } else {
          echo "<br /> Exists " . ($trainings_key + 1) . " Not-Updated...";
          }
          }
          } else {
          $comment = " user " . $training_res->username . " has completed the training for Recerence " . $training_res->ref_no . " version " . $training_res->version . ".";
          $insert_array = array(
          'table_name' => 'training',
          'record_id' => $training_res->training_id,
          'comment' => $comment,
          'user_id' => $training_res->user_id,
          'activity' => $comment,
          'created' => $training_res->completed_date . " " . rand(8, 17) . ":" . rand(5, 59) . ":" . rand(5, 59),
          );
          //                    echo "<br /><br />" . print_r($insert_array);
          $insert = $this->db->insert('arc_logs', $insert_array);
          if ($insert) {
          echo "<br /> Created " . ($trainings_key + 1);
          } else {
          echo "<br /> Not-created " . ($trainings_key + 1);
          }
          }
          }
          return;
          } */
    }

    public function get_training_docs()
    {

        $all_trainings = $this->Training_model->get_all_trainings();
        foreach ($all_trainings as $training) {
            $training_documents = $this->Training_model->get_all_training_docs($training->id);
            foreach ($training_documents as $doc) {

                $doc_url = WEBSITE_DIRECTORY . '/uploads/Training/' . $training->id . '/' . $doc->name;
                if (!file_exists($doc_url)) {
                    echo "<br /> File not Exists .." . $training->id . "... " . $doc->name . "....." . $doc_url;
                }
            }
            if ($training->type == 1) {
                $ref = $this->Document_records_model->get_document_by_ref_no($training->ref_no, 'sop_master');
                $main_documents = $this->Document_records_model->get_all_sop_documents($ref->id);
                $version = $training->version;
                foreach ($main_documents as $key => $sop_document) {
                    $name = $sop_document->name;
                    $name_parts = explode("_", $name);

                    if ((count($name_parts) > 1) && $name_parts[1] == $version) {

                        $doc_url = WEBSITE_DIRECTORY . '/uploads/SOP/' . $sop_document->ref_id . '/' . $sop_document->name;

                        if (!file_exists($doc_url)) {
                            echo "<br /> File not Exists .." . $training->id . "... " . $sop_document->name . "....." . $doc_url;
                        }
                    }
                }
            }
        }
    }

    public function get_date_time()
    {
        echo date('l d F Y H:i:s');
    }

    public function switch_user()
    {
        //        $allpost = $this->input->post('postdata');
        //        parse_str($allpost, $output);
        //        print_r($output);
        $id = $this->input->post('user_id');
        $this->Welcomemodel->switch_user($id);
    }

    public function switch_back()
    {
        //        $allpost = $this->input->post('postdata');
        //        parse_str($allpost, $output);
        //        print_r($output);
        $id = $this->session->userdata('origianl_user_id');
        $this->Welcomemodel->switch_user($id);
    }

    public function read_notification()
    {
        echo $this->Dashbord->read_notification($this->input->post('notification_id'));
    }

    public function add_module_permissions($id)
    {
        $module_id = $id;

        $module_exists = $this->Users_model->check_module_exists($module_id);
        if (empty($module_exists)) {
            echo "Module Does not exists";
            return;
        }

        $users = $this->Users_model->get_all_user_for_permission();
        if (!empty($users)) {
            foreach ($users as $key => $user) {

                $user_id = $user->id;
                $exists = $this->Users_model->check_permission_exists($module_id, $user_id);
                if (empty($exists)) {
                    $fields = $this->db->list_fields('users_permissions');
                    $permission_array = array();
                    if ($user->is_sys_admin == 1) {

                        foreach ($fields as $key_id => $field) {
                            if ($key_id !== 0) {
                                if ($key_id === 1) {
                                    $permission_array[$field] = $user_id;
                                } else if ($key_id === 2) {
                                    $permission_array[$field] = $module_id;
                                } else {
                                    $permission_array[$field] = 1;
                                }
                            }
                        }
                    } else if ($user_id == 2) {

                        foreach ($fields as $key_id => $field) {
                            if ($key_id !== 0) {
                                if ($key_id === 1) {
                                    $permission_array[$field] = $user_id;
                                } else if ($key_id === 2) {
                                    $permission_array[$field] = $module_id;
                                } else if ($key_id === 7) {
                                    $permission_array[$field] = 0;
                                } else {
                                    $permission_array[$field] = 1;
                                }
                            }
                        }
                    } else if ($user_id == 3) {

                        foreach ($fields as $key_id => $field) {
                            if ($key_id !== 0) {
                                if ($key_id === 1) {
                                    $permission_array[$field] = $user_id;
                                } else if ($key_id === 2) {
                                    $permission_array[$field] = $module_id;
                                } else if ($key_id === 7) {
                                    $permission_array[$field] = 0;
                                } else {
                                    $permission_array[$field] = 1;
                                }
                            }
                        }
                    } else {

                        foreach ($fields as $key_id => $field) {
                            if ($key_id !== 0) {
                                if ($key_id === 1) {
                                    $permission_array[$field] = $user_id;
                                } else if ($key_id === 2) {
                                    $permission_array[$field] = $module_id;
                                } else if ($key_id === 3 || $key_id === 4 || $key_id === 5) {
                                    $permission_array[$field] = 1;
                                } else {
                                    $permission_array[$field] = 0;
                                }
                            }
                        }
                    }
                    $this->Users_model->save_new_permissions_dashboard($permission_array);
                    echo "<br /><br />" . print_r($permission_array, true) . "<br /><br />";
                }
            }
        }
    }

    public function updateTraning()
    {
        if ($this->session->userdata('id') == 1) {
            return;
            //            $this->db->select('training_participants.*,users.username,training_master.ref_no,training_master.version');
            //            $this->db->from('training_participants');
            //            $this->db->join('users', 'users.id = training_participants.user_id');
            //            $this->db->join('training_master', 'training_master.id = training_participants.training_id');
            //            $this->db->where('training_master.id', 250);
            //            $trainings = $this->db->get()->result();

            /*    $trainings = array(
                    array(
                        "participant_id" => 10284,
                        "user_name" => "apatel",
                        "user_id" => 4,
                        "completed_date" => "2021-12-23 10:55:54"),
                    array(
                        "participant_id" => 10273,
                        "user_name" => "mvaghasiya",
                        "user_id" => 9,
                        "completed_date" => "2021-12-15 13:50:41"),
                    array(
                        "participant_id" => 10263,
                        "user_name" => "gshekhda",
                        "user_id" => 10,
                        "completed_date" => "2021-12-22 12:52:30"),
                    array(
                        "participant_id" => 10262,
                        "user_name" => "dshekhda",
                        "user_id" => 11,
                        "completed_date" => "2021-12-22 14:49:10"),
                    array(
                        "participant_id" => 10266,
                        "user_name" => "jpatel",
                        "user_id" => 14,
                        "completed_date" => "2021-12-16 10:42:39"),
                    array(
                        "participant_id" => 10282,
                        "user_name" => "ymalvankar",
                        "user_id" => 15,
                        "completed_date" => "2021-12-14 10:15:44"),
                    array(
                        "participant_id" => 10279,
                        "user_name" => "tpatel",
                        "user_id" => 27,
                        "completed_date" => "2021-12-29 12:05:48"),
                    array(
                        "participant_id" => 10260,
                        "user_name" => "dpatel",
                        "user_id" => 30,
                        "completed_date" => "2021-12-15 12:04:35"),
                    array(
                        "participant_id" => 10269,
                        "user_name" => "kpatel",
                        "user_id" => 31,
                        "completed_date" => "2021-12-17 13:04:15"),
                    array(
                        "participant_id" => 10257,
                        "user_name" => "abariya",
                        "user_id" => 32,
                        "completed_date" => "2021-12-20 14:50:48"),
                    array(
                        "participant_id" => 10261,
                        "user_name" => "dpipaliya",
                        "user_id" => 33,
                        "completed_date" => "2021-12-23 12:32:32"),
                    array(
                        "participant_id" => 10267,
                        "user_name" => "jprajapati",
                        "user_id" => 37,
                        "completed_date" => "2021-12-22 13:04:56"),
                    array(
                        "participant_id" => 10264,
                        "user_name" => "hvekariya",
                        "user_id" => 39,
                        "completed_date" => "2021-12-23 10:26:46"),
                    array(
                        "participant_id" => 10275,
                        "user_name" => "ppipaliya",
                        "user_id" => 40,
                        "completed_date" => "2022-01-04 13:38:00"),
                    array(
                        "participant_id" => 10274,
                        "user_name" => "npatel",
                        "user_id" => 44,
                        "completed_date" => "2021-12-24 12:19:09"),
                    array(
                        "participant_id" => 10270,
                        "user_name" => "kppatel",
                        "user_id" => 48,
                        "completed_date" => "2021-12-15 17:28:09"),
                    array(
                        "participant_id" => 10272,
                        "user_name" => "mspatel",
                        "user_id" => 49,
                        "completed_date" => "2021-12-23 11:30:18"),
                    array(
                        "participant_id" => 10281,
                        "user_name" => "ygohil",
                        "user_id" => 50,
                        "completed_date" => "2021-12-17 09:04:28"),
                    array(
                        "participant_id" => 10271,
                        "user_name" => "lilavanti",
                        "user_id" => 51,
                        "completed_date" => "2021-12-20 07:50:04"),
                    array(
                        "participant_id" => 10258,
                        "user_name" => "bhavna",
                        "user_id" => 52,
                        "completed_date" => "2021-12-17 09:07:02"),
                    array(
                        "participant_id" => 10277,
                        "user_name" => "pypatel",
                        "user_id" => 53,
                        "completed_date" => "2021-12-29 12:07:33"),
                    array(
                        "participant_id" => 10276,
                        "user_name" => "pvyas",
                        "user_id" => 54,
                        "completed_date" => "2021-12-30 10:07:33"),
                    array(
                        "participant_id" => 10265,
                        "user_name" => "jkhunt",
                        "user_id" => 55,
                        "completed_date" => "2021-12-24 08:27:31"),
                    array(
                        "participant_id" => 10278,
                        "user_name" => "ssatasia",
                        "user_id" => 57,
                        "completed_date" => "2021-12-16 09:52:31"),
                    array(
                        "participant_id" => 10280,
                        "user_name" => "vvanpariya",
                        "user_id" => 58,
                        "completed_date" => "2021-12-30 09:16:26"),
                    array(
                        "participant_id" => 10268,
                        "user_name" => "knakarani",
                        "user_id" => 59,
                        "completed_date" => "2021-12-18 08:58:29"),
                    array(
                        "participant_id" => 10259,
                        "user_name" => "dmavani",
                        "user_id" => 61,
                        "completed_date" => "2021-12-20 16:07:28"),
                    array(
                        "participant_id" => 10283,
                        "user_name" => "zpatel",
                        "user_id" => 62,
                        "completed_date" => "2022-03-18 12:03:14")
                );

                $que1 = array(
                    array(
                        "training_id" => 250,
                        "participant_id" => 10284,
                        "user_id" => 4,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10273,
                        "user_id" => 9,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10263,
                        "user_id" => 10,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10262,
                        "user_id" => 11,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10266,
                        "user_id" => 14,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10282,
                        "user_id" => 15,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10279,
                        "user_id" => 27,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10260,
                        "user_id" => 30,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10269,
                        "user_id" => 31,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10257,
                        "user_id" => 32,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10261,
                        "user_id" => 33,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10267,
                        "user_id" => 37,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10264,
                        "user_id" => 39,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10275,
                        "user_id" => 40,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10274,
                        "user_id" => 44,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10270,
                        "user_id" => 48,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10272,
                        "user_id" => 49,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10281,
                        "user_id" => 50,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10271,
                        "user_id" => 51,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10258,
                        "user_id" => 52,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10277,
                        "user_id" => 53,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10276,
                        "user_id" => 54,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10265,
                        "user_id" => 55,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10278,
                        "user_id" => 57,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10280,
                        "user_id" => 58,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10268,
                        "user_id" => 59,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10259,
                        "user_id" => 61,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10283,
                        "user_id" => 62,
                        "question_id" => 823,
                        "answer" => 2,
                        "is_correct" => 1)
                );

                $que2 = array(
                    array(
                        "training_id" => 250,
                        "participant_id" => 10284,
                        "user_id" => 4,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10273,
                        "user_id" => 9,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10263,
                        "user_id" => 10,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10262,
                        "user_id" => 11,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10266,
                        "user_id" => 14,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10282,
                        "user_id" => 15,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10279,
                        "user_id" => 27,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10260,
                        "user_id" => 30,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10269,
                        "user_id" => 31,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10257,
                        "user_id" => 32,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10261,
                        "user_id" => 33,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10267,
                        "user_id" => 37,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10264,
                        "user_id" => 39,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10275,
                        "user_id" => 40,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10274,
                        "user_id" => 44,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10270,
                        "user_id" => 48,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10272,
                        "user_id" => 49,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10281,
                        "user_id" => 50,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10271,
                        "user_id" => 51,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10258,
                        "user_id" => 52,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10277,
                        "user_id" => 53,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10276,
                        "user_id" => 54,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10265,
                        "user_id" => 55,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10278,
                        "user_id" => 57,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10280,
                        "user_id" => 58,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10268,
                        "user_id" => 59,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10259,
                        "user_id" => 61,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10283,
                        "user_id" => 62,
                        "question_id" => 824,
                        "answer" => 3,
                        "is_correct" => 1)
                );

                $que3 = array(
                    array(
                        "training_id" => 250,
                        "participant_id" => 10284,
                        "user_id" => 4,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10273,
                        "user_id" => 9,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10263,
                        "user_id" => 10,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10262,
                        "user_id" => 11,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10266,
                        "user_id" => 14,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10282,
                        "user_id" => 15,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10279,
                        "user_id" => 27,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10260,
                        "user_id" => 30,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10269,
                        "user_id" => 31,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10257,
                        "user_id" => 32,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10261,
                        "user_id" => 33,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10267,
                        "user_id" => 37,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10264,
                        "user_id" => 39,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10275,
                        "user_id" => 40,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10274,
                        "user_id" => 44,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10270,
                        "user_id" => 48,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10272,
                        "user_id" => 49,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10281,
                        "user_id" => 50,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10271,
                        "user_id" => 51,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10258,
                        "user_id" => 52,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10277,
                        "user_id" => 53,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10276,
                        "user_id" => 54,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10265,
                        "user_id" => 55,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10278,
                        "user_id" => 57,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10280,
                        "user_id" => 58,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10268,
                        "user_id" => 59,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10259,
                        "user_id" => 61,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10283,
                        "user_id" => 62,
                        "question_id" => 825,
                        "answer" => 2,
                        "is_correct" => 1)
                );

                $que4 = array(
                    array(
                        "training_id" => 250,
                        "participant_id" => 10284,
                        "user_id" => 4,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10273,
                        "user_id" => 9,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10263,
                        "user_id" => 10,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10262,
                        "user_id" => 11,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10266,
                        "user_id" => 14,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10282,
                        "user_id" => 15,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10279,
                        "user_id" => 27,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10260,
                        "user_id" => 30,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10269,
                        "user_id" => 31,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10257,
                        "user_id" => 32,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10261,
                        "user_id" => 33,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10267,
                        "user_id" => 37,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10264,
                        "user_id" => 39,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10275,
                        "user_id" => 40,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10274,
                        "user_id" => 44,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10270,
                        "user_id" => 48,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10272,
                        "user_id" => 49,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10281,
                        "user_id" => 50,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10271,
                        "user_id" => 51,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10258,
                        "user_id" => 52,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10277,
                        "user_id" => 53,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10276,
                        "user_id" => 54,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10265,
                        "user_id" => 55,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10278,
                        "user_id" => 57,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10280,
                        "user_id" => 58,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10268,
                        "user_id" => 59,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10259,
                        "user_id" => 61,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1),
                    array(
                        "training_id" => 250,
                        "participant_id" => 10283,
                        "user_id" => 62,
                        "question_id" => 826,
                        "answer" => 2,
                        "is_correct" => 1)
                );
                echo "<br /><br />" . count($trainings) . "<br /><br />>";
                foreach ($trainings as $trainings_key => $training_res) {
    //                echo $training_res->username."<br />";

    //                echo "<pre>" . print_r($training_res, true);
    //                echo "<pre>" . print_r($que1[$trainings_key], true);
    //                echo "<pre>" . print_r($que2[$trainings_key], true);
    //                echo "<pre>" . print_r($que3[$trainings_key], true);
    //                echo "<pre>" . print_r($que4[$trainings_key], true);


                    echo "<br />" . $sql = "UPDATE training_participants SET completed_date = '" . $training_res['completed_date'] . "', attempt_count = 1, effectivness_check = 1, is_accepted = 1  WHERE id = " . $training_res['participant_id'];
                    if ($this->db->query($sql)) {
                        echo "<br /> Exists " . ($trainings_key + 1) . " Updated...";
                    } else {
                        echo "<br /> Exists " . ($trainings_key + 1) . " Not-Updated...";
                    }
                    $insert = $this->db->insert('training_result', $que1[$trainings_key]);
                    if ($insert) {
                        echo "<br /> Created " . ($trainings_key + 1);
                    } else {
                        echo "<br /> Not-created " . ($trainings_key + 1);
                    }

                    $insert = $this->db->insert('training_result', $que2[$trainings_key]);
                    if ($insert) {
                        echo "<br /> Created " . ($trainings_key + 1);
                    } else {
                        echo "<br /> Not-created " . ($trainings_key + 1);
                    }

                    $insert = $this->db->insert('training_result', $que3[$trainings_key]);
                    if ($insert) {
                        echo "<br /> Created " . ($trainings_key + 1);
                    } else {
                        echo "<br /> Not-created " . ($trainings_key + 1);
                    }

                    $insert = $this->db->insert('training_result', $que4[$trainings_key]);
                    if ($insert) {
                        echo "<br /> Created " . ($trainings_key + 1);
                    } else {
                        echo "<br /> Not-created " . ($trainings_key + 1);
                    }

                    $comment = array(
                        'table_name' => 'training',
                        'record_id' => 250,
                        'comment' => "user " . $training_res['user_name'] . "  has completed the training for Reference QC008 version  3.",
                        'user_id' => $training_res['user_id'],
                        'activity' => "user " . $training_res['user_name'] . "  has completed the training for Reference QC008 version  3.",
                        'created' => $training_res['completed_date'],

                    );
                    $insert = $this->db->insert('arc_logs', $comment);
                    if ($insert) {
                        echo "<br /> Created " . ($trainings_key + 1);
                    } else {
                        echo "<br /> Not-created " . ($trainings_key + 1);
                    }

                    echo "<br />";
                }*/

            return;
        }
    }


    public function generateOOSDocument($id = 1)
    {
        return false;

        $sop_version = 0;
        $data = array();
        $sops = $this->Document_records_model->get_single_sops($id);
        $sop_transactions = $this->Document_records_model->get_all_sop_transaction($id);
        $sop = $sops[0];
        $sop_transaction = $sop_transactions[0];
        $data['sop'] = $sop;
        $data['users'] = $this->Document_records_model->get_all_user();
        $data['purpose'] = $sop_transaction->purpose;
        $data['scope'] = $sop_transaction->scope;
        $data['responsibility'] = $sop_transaction->responsibility;
        $data['procedure'] = $sop_transaction->procedure;
        $data['effective_date'] = $sop->effective_date;
        $data['definition'] = $sop_transaction->definition;
        $data['references'] = $sop_transaction->references;
        $data['revision_history'] = $sop->revision_history;
        $data['sop_title'] = $sop->sop_title;
        $data['sop_department'] = $sop->dept_name;
        $supersedes = $sop_version;
        $supersedes = sprintf("%02d", $sop_version);
        $data['sop_ref_no'] = $sop->ref_no . "/" . $supersedes;
        $data['sop_revisions'] = $this->Document_records_model->get_sop_revisions($sop->id);
        //        $supersedes = substr($supersedes, 2);
        //        echo $supersedes;

        $supersedes = $supersedes - 1;
        $num_padded = sprintf("%02d", $supersedes);
        $data['supersedes'] = $num_padded;
        $data['sop_documents'] = $this->Document_records_model->get_all_sop_documents($id, $sop->version);


        $html = $this->load->view('sop_html', $data, true);
        //        echo $html;
        //        $target_dir = "uploads/SOP/" . $id;
        //        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        //        endif;
        //
        //        $file_name = $sop->ref_no . "-" . $sop_version . "-" . $sop->sop_title . ".pdf";
        //        $file_name = str_replace(array(" ", "\n", "\t", "\r"), '_', $file_name);
        //
        //        $file_name = str_replace("_.", ".", $file_name);
        //        $file_name = str_replace("-", "_", $file_name);
        //
        //        $target_dir = "/uploads/SOP/" . $id . "/" . $file_name;
        //        if (exec("rm -rf '" . $target_dir . "'")) {
        //            echo "deleted";
        //        } else {
        //            echo "not deleted";
        //        }

        $target_dir = WEBSITE_DIRECTORY . "/uploads/SOP/" . $id;
        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;

        $file_name = $sop->ref_no . "-" . $sop_version . "-" . $sop->sop_title . ".pdf";
        $file_name = str_replace(array(" ", "\n", "\t", "\r"), '_', $file_name);

        $file_name = str_replace("_.", ".", $file_name);
        $file_name = str_replace("-", "_", $file_name);


        $target_dir = WEBSITE_DIRECTORY . "/uploads/SOP/" . $id . "/" . $file_name;
        //        if (exec("rm -rf '" . $target_dir . "'")) {
        if (file_exists($target_dir)) {
            if (unlink($target_dir)) {
                //            echo "deleted";
            } else {
                //            echo "not deleted";
            }
        }

        // echo "...===".$target_dir = "." . $target_dir;
        // echo "...===".$target_dir;
        $options = new Options();
        $options->setIsRemoteEnabled(true);

        $dompdf = new DOMPDF($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $canvas = $dompdf->get_canvas();
        $company_name = $this->session->userdata('company_name');
        //        $dompdf->get_canvas()->page_text(265, 805, "Page: {PAGE_NUM} of {PAGE_COUNT}", '', 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(40, 805, " This document is confidential to " . $company_name . ". User is responsible for confirming the current version prior to use.", '', 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(150, 815, "This document has been created, reviewed and approved electronically.", '', 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(265, 825, "Page: {PAGE_NUM} of {PAGE_COUNT}", '', 10, array(0, 0, 0));
        file_put_contents($target_dir, $dompdf->output());
    }
}
