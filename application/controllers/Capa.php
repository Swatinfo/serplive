<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';
//require_once("./vendor/dompdf/dompdf/autoload.inc.php");
require_once("./vendor/autoload.php");

use Dompdf\Dompdf;
use Dompdf\Options;

class Capa extends Secure_area
{

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     *        http://example.com/index.php/welcome
     *    - or -
     *        http://example.com/index.php/welcome/index
     *    - or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see http://codeigniter.com/user_guide/general/urls.html
     */
    function __construct()
    {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        /* Set Title */
        $this->layouts->set_title(PRODUCT_NAME." Management:Users");

        /* Include CSS and JS Files */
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
        /* Include CSS and JS Files */
        //$this->layouts->add_include_css("css/datatable/dataTables.bootstrap.css");
        $this->layouts->add_include_css("css/datatable/dataTables.bootstrap.min.css")
            ->add_include_css("css/datatable/buttons.bootstrap.min.css");

        $this->layouts
            // ->add_include_js("js/datatable/jquery.dataTables.min.js")
            // ->add_include_js("js/datatable/dataTables.bootstrap.min.js");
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

        $data['permissions'] = $this->Capa_model->get_permissions($this->session->userdata('id'));

        $this->layouts->view("Capa/capa_list", array(), $data, true);
    }

    public function get_data()
    {
        echo $this->Capa_model->get_data();
    }

    public function view_capa($id)
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $data['view_capa_master'] = $this->Capa_model->view_capa($id);
        $capaMaster = $data['view_capa_master'][0];
        $data['permissions'] = $this->Capa_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        $data['capa_ref_record'] = "";
        $data['capa_upload_dir'] = "uploads/CAPA/" . $id . "/capa_document";
        $data['capa_upload_dir_has_transaction_dir'] = 0;
        $data['capa_upload_action_dir'] = "uploads/CAPA/" . $id . "/action_files";
        $data['capa_upload_dir_transaction_id'] = "";
        $data['capa_parent_table_rec'] = "";

        $data['capa_upload_dir_has_transaction_dir'] = 0;
        if ($data['permissions']->edit_rec === '1') {

            if ($capaMaster->type == 1) {
                $fourth_td = "SOP";
                $this->db->select('ref_no,id');
                $this->db->from('sop_master');
                $this->db->where('sop_master.id', $capaMaster->reference_id);
                $this->db->where('sop_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->ref_no;
                    $data['capa_upload_dir'] = "uploads/CAPA/" . $record->id . "/SOP/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 0;
                    $data['capa_upload_dir_transaction_id'] = "";
                }
            } else if ($capaMaster->type == 2) {
                $fourth_td = "Deviation";
                $this->db->select('deviation_ref_no,id');
                $this->db->from('deviation_master');
                $this->db->where('deviation_master.id', $capaMaster->reference_id);
                $this->db->where('deviation_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->deviation_ref_no;
                    $data['capa_upload_dir'] = "uploads/Deviation/" . $record->id . "/capa_files";
                    $data['capa_upload_dir_has_transaction_dir'] = 1;
                    $data['capa_upload_dir_transaction_id'] = $capaMaster->reference_id;
                }
            } else if ($capaMaster->type == 3) {
                $fourth_td = "OOS";
                $this->db->select('reference_no,id');
                $this->db->from('oos_master');
                $this->db->where('oos_master.id', $capaMaster->reference_id);
                $this->db->where('oos_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->reference_no;
                    $data['capa_upload_dir'] = "uploads/OOS/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 0;
                    $data['capa_upload_dir_transaction_id'] = $capaMaster->reference_id;
                }
            } else if ($capaMaster->type == 4) {
                $fourth_td = "Change Control";
                $this->db->select('cc_ref_no,id');
                $this->db->from('change_control_master');
                $this->db->where('change_control_master.id', $capaMaster->reference_id);
                $this->db->where('change_control_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->cc_ref_no;
                    $data['capa_upload_dir'] = "uploads/CAPA/" . $record->id . "/ChangeControl/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 0;
                    $data['capa_upload_dir_transaction_id'] = "";
                }
            } else if ($capaMaster->type == 5) {
                $fourth_td = "Incident";
                $this->db->select('reference_no,id');
                $this->db->from('incident_master');
                $this->db->where('incident_master.id', $capaMaster->reference_id);
                $this->db->where('incident_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->reference_no;
                    $data['capa_upload_dir'] = $target_dir = "uploads/Incident/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 0;
                    $data['capa_upload_dir_transaction_id'] = $capaMaster->reference_id;
                }
            } else if ($capaMaster->type == 6) {
                $fourth_td = "-";
                $data['capa_ref_record'] = "-";
                $data['capa_upload_dir'] = "uploads/CAPA/" . $id . "/capa_document";
                $data['capa_upload_dir_has_transaction_dir'] = 1;
            } else if ($capaMaster->type == 7) {
                $fourth_td = "Internal Audit";
                $this->db->select('audit_master.arc_ref_no,audit_master.id');
                $this->db->from('audit_transaction');
                $this->db->join('audit_master', 'audit_master.id = audit_transaction.audit_master_id');
                $this->db->where('audit_transaction.id', $capaMaster->reference_id);
                $this->db->where('audit_transaction.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->arc_ref_no;
                    $data['capa_upload_dir'] = "uploads/Audit/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 1;
                    $data['capa_upload_dir_transaction_id'] = $capaMaster->reference_id;
                }
            } else if ($capaMaster->type == 8) {
                $fourth_td = "External Audit";
                $this->db->select('audit_master.arc_ref_no,audit_master.id');
                $this->db->from('audit_transaction');
                $this->db->join('audit_master', 'audit_master.id = audit_transaction.audit_master_id');
                $this->db->where('audit_transaction.id', $capaMaster->reference_id);
                $this->db->where('audit_transaction.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->arc_ref_no;
                    $data['capa_upload_dir'] = "uploads/Audit/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 1;
                    $data['capa_upload_dir_transaction_id'] = $capaMaster->reference_id;
                }
            } else if ($capaMaster->type == 9) {
                $fourth_td = "Partner Audit";
                $this->db->select('audit_master.arc_ref_no,audit_master.id');
                $this->db->from('audit_transaction');
                $this->db->join('audit_master', 'audit_master.id = audit_transaction.audit_master_id');
                $this->db->where('audit_transaction.id', $capaMaster->reference_id);
                $this->db->where('audit_transaction.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->arc_ref_no;
                    $data['capa_upload_dir'] = "uploads/Audit/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 1;
                    $data['capa_upload_dir_transaction_id'] = $capaMaster->reference_id;
                }
            } else if ($capaMaster->type == 25) {
                $fourth_td = "Other";
                $data['capa_ref_record'] = "Other";
                $data['capa_upload_dir'] = "uploads/CAPA/" . $id . "/capa_document";
                $data['capa_upload_dir_has_transaction_dir'] = 1;
                $data['capa_upload_dir_transaction_id'] = "";
            }
            $this->layouts->view("Capa/capa_info", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function review_capa($id)
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $data['view_capa_master'] = $this->Capa_model->view_capa($id);
        $capaMaster = $data['view_capa_master'][0];
        $data['permissions'] = $this->Capa_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        $data['capa_ref_record'] = "";
        $data['capa_upload_dir'] = "uploads/CAPA/" . $id . "/capa_document";
        $data['capa_upload_dir_has_transaction_dir'] = 0;
        $data['capa_upload_action_dir'] = "uploads/CAPA/" . $id . "/action_files";
        $data['capa_upload_dir_transaction_id'] = "";

        $data['capa_parent_table_rec'] = "";





        $data['capa_upload_dir_has_transaction_dir'] = 0;
        if ($data['permissions']->edit_rec === '1') {

            if ($capaMaster->type == 1) {
                $fourth_td = "SOP";
                $this->db->select('ref_no,id');
                $this->db->from('sop_master');
                $this->db->where('sop_master.id', $capaMaster->reference_id);
                $this->db->where('sop_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->ref_no;
                    $data['capa_upload_dir'] = "uploads/CAPA/" . $record->id . "/SOP/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 0;
                    $data['capa_upload_dir_transaction_id'] = "";
                }
            } else if ($capaMaster->type == 2) {
                $fourth_td = "Deviation";
                $this->db->select('deviation_ref_no,id');
                $this->db->from('deviation_master');
                $this->db->where('deviation_master.id', $capaMaster->reference_id);
                $this->db->where('deviation_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->deviation_ref_no;
                    $data['capa_upload_dir'] = "uploads/Deviation/" . $record->id . "/capa_files";
                    $data['capa_upload_dir_has_transaction_dir'] = 1;
                    $data['capa_upload_dir_transaction_id'] = $capaMaster->reference_id;
                }
            } else if ($capaMaster->type == 3) {
                $fourth_td = "OOS";
                $this->db->select('reference_no,id');
                $this->db->from('oos_master');
                $this->db->where('oos_master.id', $capaMaster->reference_id);
                $this->db->where('oos_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->reference_no;
                    $data['capa_upload_dir'] = "uploads/OOS/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 0;
                    $data['capa_upload_dir_transaction_id'] = $capaMaster->reference_id;
                }
            } else if ($capaMaster->type == 4) {
                $fourth_td = "Change Control";
                $this->db->select('cc_ref_no,id');
                $this->db->from('change_control_master');
                $this->db->where('change_control_master.id', $capaMaster->reference_id);
                $this->db->where('change_control_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->cc_ref_no;
                    $data['capa_upload_dir'] = "uploads/CAPA/" . $record->id . "/ChangeControl/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 0;
                    $data['capa_upload_dir_transaction_id'] = "";
                }
            } else if ($capaMaster->type == 5) {
                $fourth_td = "Incident";
                $this->db->select('reference_no,id');
                $this->db->from('incident_master');
                $this->db->where('incident_master.id', $capaMaster->reference_id);
                $this->db->where('incident_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->reference_no;
                    $data['capa_upload_dir'] = $target_dir = "uploads/Incident/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 1;
                    $data['capa_upload_dir_transaction_id'] = $capaMaster->reference_id;
                }
            } else if ($capaMaster->type == 6) {
                $fourth_td = "-";
                $data['capa_ref_record'] = "-";
                $data['capa_upload_dir'] = "uploads/CAPA/" . $id . "/capa_document";
                $data['capa_upload_dir_has_transaction_dir'] = 1;
            } else if ($capaMaster->type == 7) {
                $fourth_td = "Internal Audit";
                $this->db->select('audit_master.arc_ref_no,audit_master.id');
                $this->db->from('audit_transaction');
                $this->db->join('audit_master', 'audit_master.id = audit_transaction.audit_master_id');
                $this->db->where('audit_transaction.id', $capaMaster->reference_id);
                $this->db->where('audit_transaction.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->arc_ref_no;
                    $data['capa_upload_dir'] = "uploads/Audit/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 1;
                    $data['capa_upload_dir_transaction_id'] = $capaMaster->reference_id;
                }
            } else if ($capaMaster->type == 8) {
                $fourth_td = "External Audit";
                $this->db->select('audit_master.arc_ref_no,audit_master.id');
                $this->db->from('audit_transaction');
                $this->db->join('audit_master', 'audit_master.id = audit_transaction.audit_master_id');
                $this->db->where('audit_transaction.id', $capaMaster->reference_id);
                $this->db->where('audit_transaction.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->arc_ref_no;
                    $data['capa_upload_dir'] = "uploads/Audit/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 1;
                    $data['capa_upload_dir_transaction_id'] = $capaMaster->reference_id;
                }
            } else if ($capaMaster->type == 9) {
                $fourth_td = "Partner Audit";
                $this->db->select('audit_master.arc_ref_no,audit_master.id');
                $this->db->from('audit_transaction');
                $this->db->join('audit_master', 'audit_master.id = audit_transaction.audit_master_id');
                $this->db->where('audit_transaction.id', $capaMaster->reference_id);
                $this->db->where('audit_transaction.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->arc_ref_no;
                    $data['capa_upload_dir'] = "uploads/Audit/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 1;
                    $data['capa_upload_dir_transaction_id'] = $capaMaster->reference_id;
                }
            } else if ($capaMaster->type == 25) {
                $fourth_td = "Other";
                $data['capa_ref_record'] = "Other";
                $data['capa_upload_dir'] = "uploads/CAPA/" . $id . "/capa_document";
                $data['capa_upload_dir_has_transaction_dir'] = 1;
                $data['capa_upload_dir_transaction_id'] = "";
            }
            $this->layouts->view("Capa/capa_review", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function print_capa($id)
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $data['view_capa_master'] = $this->Capa_model->view_capa($id);
        $capaMaster = $data['view_capa_master'][0];
        $data['permissions'] = $this->Capa_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        $data['capa_ref_record'] = "";
        $data['capa_upload_dir'] = "uploads/CAPA/" . $id . "/capa_document";
        $data['capa_upload_dir_has_transaction_dir'] = 0;
        $data['capa_upload_action_dir'] = "uploads/CAPA/" . $id . "/action_files";

        $data['capa_upload_dir_has_transaction_dir'] = 0;

        $data['capa_source'] = "Other";
        $data['capa_parent_table_rec'] = "";
        $data['users'] = $this->Capa_model->get_all_user();

        if ($data['permissions']->edit_rec === '1') {

            if ($capaMaster->type == 1) {
                $fourth_td = "SOP";
                $this->db->select('ref_no,id');
                $this->db->from('sop_master');
                $this->db->where('sop_master.id', $capaMaster->reference_id);
                $this->db->where('sop_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->ref_no;
                    $data['capa_upload_dir'] = "uploads/CAPA/" . $record->id . "/SOP/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 0;
                }
                $data['capa_source'] = "SOP";
            } else if ($capaMaster->type == 2) {
                $fourth_td = "Deviation";
                $this->db->select('deviation_ref_no,id');
                $this->db->from('deviation_master');
                $this->db->where('deviation_master.id', $capaMaster->reference_id);
                $this->db->where('deviation_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->deviation_ref_no;
                    $data['capa_upload_dir'] = "uploads/Deviation/" . $record->id . "/capa_files";
                    $data['capa_upload_dir_has_transaction_dir'] = 1;
                }
                $data['capa_source'] = "Deviation";
            } else if ($capaMaster->type == 3) {
                $fourth_td = "OOS";
                $this->db->select('reference_no,id');
                $this->db->from('oos_master');
                $this->db->where('oos_master.id', $capaMaster->reference_id);
                $this->db->where('oos_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->reference_no;
                    $data['capa_upload_dir'] = "uploads/OOS/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 0;
                }
                $data['capa_source'] = "OOS";
            } else if ($capaMaster->type == 4) {
                $fourth_td = "Change Control";
                $this->db->select('cc_ref_no,id');
                $this->db->from('change_control_master');
                $this->db->where('change_control_master.id', $capaMaster->reference_id);
                $this->db->where('change_control_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->cc_ref_no;
                    $data['capa_upload_dir'] = "uploads/CAPA/" . $record->id . "/ChangeControl/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 0;
                }
                $data['capa_source'] = "Change Control";
            } else if ($capaMaster->type == 5) {
                $fourth_td = "Incident";
                $this->db->select('reference_no,id');
                $this->db->from('incident_master');
                $this->db->where('incident_master.id', $capaMaster->reference_id);
                $this->db->where('incident_master.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->reference_no;
                    $data['capa_upload_dir'] = $target_dir = "uploads/Incident/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 0;
                }
                $data['capa_source'] = "Incident";
            } else if ($capaMaster->type == 6) {
                $fourth_td = "-";
                $data['capa_ref_record'] = "-";
                $data['capa_upload_dir'] = "uploads/CAPA/" . $id . "/capa_document";
                $data['capa_upload_dir_has_transaction_dir'] = 1;
            } else if ($capaMaster->type == 7) {
                $fourth_td = "Internal Audit";
                $this->db->select('audit_master.arc_ref_no,audit_master.id');
                $this->db->from('audit_transaction');
                $this->db->join('audit_master', 'audit_master.id = audit_transaction.audit_master_id');
                $this->db->where('audit_transaction.id', $capaMaster->reference_id);
                $this->db->where('audit_transaction.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->arc_ref_no;
                    $data['capa_upload_dir'] = "uploads/Audit/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 1;
                }
                $data['capa_source'] = "Internal Audit";
            } else if ($capaMaster->type == 8) {
                $fourth_td = "External Audit";
                $this->db->select('audit_master.arc_ref_no,audit_master.id');
                $this->db->from('audit_transaction');
                $this->db->join('audit_master', 'audit_master.id = audit_transaction.audit_master_id');
                $this->db->where('audit_transaction.id', $capaMaster->reference_id);
                $this->db->where('audit_transaction.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->arc_ref_no;
                    $data['capa_upload_dir'] = "uploads/Audit/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 1;
                }
                $data['capa_source'] = "External Audit";
            } else if ($capaMaster->type == 9) {
                $fourth_td = "Partner Audit";
                $this->db->select('audit_master.arc_ref_no,audit_master.id');
                $this->db->from('audit_transaction');
                $this->db->join('audit_master', 'audit_master.id = audit_transaction.audit_master_id');
                $this->db->where('audit_transaction.id', $capaMaster->reference_id);
                $this->db->where('audit_transaction.is_delete', '0');
                $record = $this->db->get();
                if ($record) {
                    $record = $record->row();
                    $data['capa_parent_table_rec'] = $record;
                    $data['capa_ref_record'] = $record->arc_ref_no;
                    $data['capa_upload_dir'] = "uploads/Audit/" . $record->id . "/capa_document";
                    $data['capa_upload_dir_has_transaction_dir'] = 1;
                }
                $data['capa_source'] = "Partner Audit";
            } else if ($capaMaster->type == 25) {
                $fourth_td = "Other";
                $data['capa_ref_record'] = "Other";
                $data['capa_upload_dir'] = "uploads/CAPA/" . $id . "/capa_document";
                $data['capa_upload_dir_has_transaction_dir'] = 1;
                $data['capa_source'] = "Other";
            }
            //    $this->layouts->view("Capa/capa_print_html", array(), $data, false);
            //    return;
            $html = $this->load->view('Capa/capa_print_html', $data, true);

            $target_dir = "uploads/CAPA/" . $id;
            if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
            endif;
            $ref_no = $capaMaster->capa_reference_no;
            $ref_no = str_replace("/", "_", $ref_no);
            $file_name = $ref_no . ".pdf";
            $file_name = str_replace(array(" ", "\n", "\t", "\r"), '_', $file_name);

            $file_name = str_replace("_.", ".", $file_name);
            $file_name = str_replace("-", "_", $file_name);

            $target_dir = "/uploads/CAPA/" . $id . "/" . $file_name;

            $whitelist = array(
                '127.0.0.1',
                '::1'
            );
            //        echo $target_dir;
            if (in_array($_SERVER['REMOTE_ADDR'], $whitelist)) {
                //            echo "Local host";
                echo $delete_url = $_SERVER['DOCUMENT_ROOT'] . "arclims" . $target_dir;
                if (unlink($delete_url)) {
                    //                echo "<br /> Deleted <br />";
                } else {
                    //                echo "<br /> Not  Deleted <br />";
                }
            } else {
                //            echo "Server ";
                if (exec("rm -rf '" . $target_dir . "'")) {
                    //                echo "deleted";
                } else {
                    //                echo "not deleted";
                }
            }


            $target_dir = "." . $target_dir;
            $options = new Options();
            $options->setIsRemoteEnabled(true);

            $dompdf = new DOMPDF($options);
            $dompdf->loadHtml($html);

            $dompdf->setPaper('A3', 'portrait');
            $dompdf->render();
            //        $font = Font_Metrics::get_font("helvetica", "bold");
            $canvas = $dompdf->get_canvas();
            $dompdf->get_canvas()->page_text(405, 1145, "Page: {PAGE_NUM} of {PAGE_COUNT}", '', 10, array(0, 0, 0));
            $dompdf->get_canvas()->page_text(310, 1160, "This document has been created, reviewed and approved electronically.", '', 10, array(0, 0, 0));
            $res = file_put_contents($target_dir, $dompdf->output());

            if ($res) {
                //        $this->layouts->view("oos_info", array(), $data, true);
                //        echo "<script type='text/javascript' language='Javascript'>window.open('" . base_url($target_dir) . "');</script>";
                header("Location: " . base_url($target_dir));
                exit();
            } else {
                echo $res;
            }
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function add_capa()
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");
        $data['permissions'] = $this->Capa_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        $data['capa_upload_dir'] = "uploads/CAPA/";
        $data['capa_upload_dir_has_transaction_dir'] = 0;
        $data['users'] = $this->Capa_model->get_all_user();
        if ($data['permissions']->add_rec === '1') {

            $capa_type = "CAPA/OTHER";
            $year = date("Y");
            $ref_no = $this->Document_records_model->get_ref_num($capa_type, $is_year = 1);
            $ref_no = $ref_no[0]->total_record + 1;
            $ref_no = sprintf('%04d', $ref_no);
            $data['capa_reference_no'] = $capa_type . "/" . $year . "/" . $ref_no;


            $data['capa_ref_record'] = "Other";
            $data['capa_upload_dir'] = "uploads/CAPA/";
            $data['capa_upload_dir_has_transaction_dir'] = 1;

            $this->layouts->view("Capa/capa_create", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to add the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function save_capa()
    {


        $capa_type = "CAPA/OTHER";
        $year = date("Y");
        $capa_reference_no = trim($this->input->post('capa_reference_no'));
        $main_description = trim($this->input->post('main_description'));
        $final_capa_files_count = 0;

        $query = "select * from capa_master where lower(capa_reference_no) = '" . strtolower(trim($capa_reference_no)) . "'";
        $query_res = $this->db->query($query);
        $row = $query_res->row();
        $updateCapaDocument = 1;
        if (!empty($row)) {
            $this->db->set('total_record', 'total_record+1', FALSE);
            $this->db->where('material_type_id', $capa_type);
            $this->db->where('year', $year);
            $this->db->update('document_records');
            $updateCapaDocument = 0;

            $capa_type = "CAPA/OTHER";
            $year = date("Y");
            $ref_no = $this->Document_records_model->get_ref_num($capa_type, $is_year = 1);
            $ref_no = $ref_no[0]->total_record + 1;
            $ref_no = sprintf('%04d', $ref_no);
            $capa_reference_no = $capa_type . "/" . $year . "/" . $ref_no;
        }


        $capa_master = array(
            'capa_reference_no' => $capa_reference_no,
            'capa_description' => $main_description,
            'reference_id' => 0,
            'type' => 25, // other type of apa
            'status' => 1,
            'created_date' => date("Y-m-d H:i:s"),
            'created_by' => $this->session->userdata('id'),
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date("Y-m-d H:i:s"),
        );
        $capa_master_id = $this->Document_records_model->save_capa_master($capa_master);
        if ($updateCapaDocument == 1) {
            $this->db->set('total_record', 'total_record+1', FALSE);
            $this->db->where('material_type_id', $capa_type);
            $this->db->where('year', $year);
            $this->db->update('document_records');
        }

        //        $comment = array(
        //            'table_name' => 'capa_master',
        //            'record_id' => $capa_master_id,
        //            'user_id' => $this->session->userdata('id'),
        //            'activity' => "$capa_reference_no - created.",
        //            'comment' => "$capa_reference_no - created",
        //            'created' => date('Y-m-d H:i:s', time())
        //        );
        //        $this->Capa_model->enter_comment($comment);


        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record created successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/edit_capa/' . $capa_master_id;

        $final_action_files_count = 0;
        $action_plan = $this->input->post('action_plan');
        $action_verification_comment = $this->input->post('action_verification_comment');
        $action_owner = $this->input->post('action_owner');
        $due_date = $this->input->post('due_date');
        $change_attachment_count = $this->input->post('change_attachment_count');
        foreach ($this->input->post('action_plan') as $actionkey => $action) {

            $actions = array(
                'capa_master_id' => $capa_master_id,
                'action_plan' => $action,
                'action_verification_comment' => "",
                'action_owner' => $action_owner[$actionkey],
                'due_date' => date("Y-m-d", strtotime($due_date[$actionkey])),
                'verified_by' => 0,
                'verification_date' => "0000-00-00",
                'created_at' => date("Y-m-d H:i:s"),
                'created_by' => $this->session->userdata('id'),
            );
            $this->db->insert('capa_master_actions', $actions);
            $actions_id = $this->db->insert_id();;
            //                $actions_id = rand(0, 100);
            //                echo "<pre>" . print_r($actions, true) . "</pre>";
            $target_dir = "uploads/CAPA/" . $capa_master_id . "/action_files";
            if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
            endif;
            $change_attachment_count_file_total = $change_attachment_count[$actionkey];
            for ($i = 0; $i < $change_attachment_count_file_total; $i++) {

                $tmp_nm = $_FILES["change_attachment"]["tmp_name"][$final_action_files_count + $i];
                $file_nm = basename($_FILES["change_attachment"]['name'][$final_action_files_count + $i]);
                if ($file_nm != "") {
                    if ($_FILES["change_attachment"]["error"][$final_action_files_count + $i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

                        $action_files_dir = $target_dir . "/" . $actions_id;
                        if (!is_dir($action_files_dir)): mkdir($action_files_dir, 0777, true);
                        endif;

                        $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                        $ext = strtolower($ext);
                        $fname = str_replace("." . $ext, "", $file_nm);
                        $fname = $fname . "-" . time() . "." . $ext;
                        $file_nm_upload = $fname;

                        //                        echo "\n<br /> Action File" . ($actionkey + 1) . $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                        $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                        if (move_uploaded_file($tmp_nm, $action_files_dir_upload)) {
                            $data_files = array(
                                'ref_id' => $actions_id,
                                'name' => $fname,
                                'date' => date('Y-m-d'),
                                'type' => 4,
                                'sub_type' => 'capa_action_files'
                            );
                            //                                echo "<pre>" . print_r($data_files, true);
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
            }
            if ($change_attachment_count[$actionkey] == 0) {
                $final_action_files_count = $final_action_files_count + 1;
            } else {
                $final_action_files_count = $final_action_files_count + $change_attachment_count_file_total;
            }
        }

        $capa_action = $this->input->post('capa_action');
        $capa_owner = $this->input->post('capa_owner');
        $due_date = $this->input->post('closure_date');
        $capa_attachment_count = $this->input->post('capa_files_count');


        foreach ($this->input->post('capa_action') as $actionkey => $action) {
            $capa_transactions = array(
                'capa_master_id' => $capa_master_id,
                'capa_text' => $capa_action[$actionkey],
                'capa_description' => "",
                'capa_owner' => $capa_owner[$actionkey],
                'target_date' => date("Y-m-d", strtotime($due_date[$actionkey])),
                'competion_date' => "0000-00-00",
                'created_date' => date("Y-m-d H:i:s"),
                'created_by' => $this->session->userdata('id'),
            );
            $capa_transaction_id = $this->Document_records_model->save_capa_transaction($capa_transactions);

            //                $capa_transaction_id = rand(0, 100);
            //                echo "<pre>" . print_r($capa_transactions, true) . "</pre>";
            $target_dir = "uploads/CAPA/" . $capa_master_id . "/capa_files";
            if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
            endif;
            $capa_attachment_count_file_total = $capa_attachment_count[$actionkey];
            for ($i = 0; $i < $capa_attachment_count_file_total; $i++) {

                $tmp_nm = $_FILES["capa_files"]["tmp_name"][$final_capa_files_count + $i];
                $file_nm = basename($_FILES["capa_files"]['name'][$final_capa_files_count + $i]);

                if ($_FILES["capa_files"]["error"][$final_capa_files_count + $i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {

                    $capa_files_dir = $target_dir . "/" . $capa_transaction_id;
                    if (!is_dir($capa_files_dir)): mkdir($capa_files_dir, 0777, true);
                    endif;

                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    //                        echo "\n<br /> CAPA File" . ($actionkey + 1) . $capa_files_dir_upload = $capa_files_dir . "/" . $file_nm_upload;
                    $capa_files_dir_upload = $capa_files_dir . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $capa_files_dir_upload)) {
                        $data_files = array(
                            'ref_id' => $capa_transaction_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => 4,
                            'sub_type' => 'capa_files'
                        );
                        //                                echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
            if ($capa_attachment_count[$actionkey] == 0) {
                $final_capa_files_count = $final_capa_files_count + 1;
            } else {
                $final_capa_files_count = $final_capa_files_count + $capa_attachment_count_file_total;
            }
        }


        echo json_encode($return);
    }

    public function edit_capa($id)
    {
        $this->layouts->add_include_css("assets/datetimepicker/css/bootstrap-datetimepicker.min.css")
            ->add_include_css("css/multiSelect.css");
        $this->layouts->add_include_js("assets/datetimepicker/js/bootstrap-datetimepicker.min.js")
            ->add_include_js("js/multiSelect.js")
            ->add_include_js("assets/ckeditor/ckeditor.js")
            ->add_include_js("assets/ckfinder/ckfinder.js");

        $data['capa_master'] = $this->Capa_model->get_capa_master($id);
        $data['users'] = $this->Capa_model->get_all_user();
        $data['permissions'] = $this->Capa_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        $data['capa_upload_dir'] = "uploads/CAPA/";
        $data['capa_upload_dir_has_transaction_dir'] = 0;

        if ($data['permissions']->edit_rec === '1' || $data['permissions']->approv_doc === '1' || $data['permissions']->review_doc === '1') {


            $data['capa_ref_record'] = "Other";
            $data['capa_upload_dir'] = "uploads/CAPA/" . $id . "/capa_document";
            $data['capa_upload_dir_has_transaction_dir'] = 1;

            $this->layouts->view("Capa/capa_edit", array(), $data, true);
        } else {
            $data = $this->redirect_to_dashboard();
            $data['message'] = array('msg' => 'Sorry, You have no permission to edit the ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function update_capa()
    {

        //        echo "<pre>" . print_r($_POST, true) . "</pre>";
        //        echo "<pre>" . print_r($_FILES, true) . "</pre>";
        //        exit;
        $final_capa_files_count = 0;
        $final_action_files_count = 0;
        $capa_master_id = $this->input->post('capa_id');
        $capa_reference_no = $this->input->post('capa_reference_no');
        $main_description = trim($this->input->post('main_description'));
        $capa_master = array(
            'capa_description' => $main_description,
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date("Y-m-d H:i:s"),
        );
        $this->db->where('id', $capa_master_id);
        $this->db->update('capa_master', $capa_master);

        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $capa_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$capa_reference_no - updated.",
            'comment' => "$capa_reference_no - updated",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Capa_model->enter_comment($comment);


        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record updated successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/edit_capa/' . $capa_master_id;


        $action_owner = $this->input->post('action_owner');
        $due_date = $this->input->post('due_date');
        $change_attachment_count = $this->input->post('change_attachment_count');
        $action_ids = $this->input->post('action_ids');

        if ($this->input->post('action_plan')) {
            foreach ($this->input->post('action_plan') as $actionkey => $action) {

                $actions_id = $action_ids[$actionkey];
                if ($action_ids[$actionkey] == 0) {
                    $actions = array(
                        'capa_master_id' => $capa_master_id,
                        'action_plan' => $action,
                        'action_verification_comment' => "",
                        'action_owner' => $action_owner[$actionkey],
                        'due_date' => date("Y-m-d", strtotime($due_date[$actionkey])),
                        'verified_by' => 0,
                        'verification_date' => "0000-00-00",
                        'created_at' => date("Y-m-d H:i:s"),
                        'created_by' => $this->session->userdata('id'),
                    );
                    $this->db->insert('capa_master_actions', $actions);
                    $actions_id = $this->db->insert_id();;
                } else {

                    $actions = array(
                        'action_plan' => $action,
                        'action_verification_comment' => "",
                        'action_owner' => $action_owner[$actionkey],
                        'due_date' => date("Y-m-d", strtotime($due_date[$actionkey])),
                        'verified_by' => 0,
                        'verification_date' => "0000-00-00",
                        'updated_at' => date("Y-m-d H:i:s"),
                        'updated_by' => $this->session->userdata('id'),
                    );
                    $this->db->where('id', $actions_id);
                    $this->db->update('capa_master_actions', $actions);
                }
                //                $actions_id = rand(0, 100);
                //                echo "<pre>" . print_r($actions, true) . "</pre>";
                $target_dir = "uploads/CAPA/" . $capa_master_id . "/action_files";
                if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                endif;

                $change_attachment_count_file_total = $change_attachment_count[$actionkey];
                for ($i = 0; $i < $change_attachment_count_file_total; $i++) {

                    $tmp_nm = $_FILES["change_attachment"]["tmp_name"][$final_action_files_count + $i];
                    $file_nm = basename($_FILES["change_attachment"]['name'][$final_action_files_count + $i]);
                    if ($file_nm != "") {
                        if ($_FILES["change_attachment"]["error"][$final_action_files_count + $i] > 0) {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        } else {

                            $action_files_dir = $target_dir . "/" . $actions_id;
                            if (!is_dir($action_files_dir)): mkdir($action_files_dir, 0777, true);
                            endif;

                            $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                            $ext = strtolower($ext);
                            $fname = str_replace("." . $ext, "", $file_nm);
                            $fname = $fname . "-" . time() . "." . $ext;
                            $file_nm_upload = $fname;

                            //                        echo "\n<br /> Action File" . ($actionkey + 1) . $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                            $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                            if (move_uploaded_file($tmp_nm, $action_files_dir_upload)) {
                                $data_files = array(
                                    'ref_id' => $actions_id,
                                    'name' => $fname,
                                    'date' => date('Y-m-d'),
                                    'type' => 4,
                                    'sub_type' => 'capa_action_files'
                                );
                                //                                echo "<pre>" . print_r($data_files, true);
                                $this->Document_records_model->save_document($data_files);
                            } else {
                                $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                            }
                        }
                    }
                }
                if ($change_attachment_count[$actionkey] == 0) {
                    $final_action_files_count = $final_action_files_count + 1;
                } else {
                    $final_action_files_count = $final_action_files_count + $change_attachment_count_file_total;
                }
            }
        }

        if ($this->input->post('remove_action_ids')) {
            $removeIds = $this->input->post('remove_action_ids');
            $remove_action_plan = $this->input->post('remove_action_plan');
            foreach ($this->input->post('remove_action_ids') as $removekey => $remove) {

                $action_transaction_id = $removeIds[$removekey];
                $action_transactions = array(
                    'is_delete' => 1,
                    'deleted_by' => $this->session->userdata('id'),
                    'deleted_at' => date("Y-m-d H:i:s"),
                    'updated_by' => $this->session->userdata('id'),
                    'updated_at' => date("Y-m-d H:i:s"),
                );
                $this->db->where('id', $action_transaction_id);
                $this->db->update('capa_master_actions', $action_transactions);


                $comment = array(
                    'table_name' => 'capa_master',
                    'record_id' => $capa_master_id,
                    'user_id' => $this->session->userdata('id'),
                    'activity' => "$capa_reference_no $remove_action_plan[$removekey] - removed.",
                    'comment' => " $capa_reference_no $remove_action_plan[$removekey] - removed.",
                    'created' => date('Y-m-d H:i:s', time())
                );
                $this->Capa_model->enter_comment($comment);
            }
        }


        $capa_action = $this->input->post('capa_action');
        $capa_owner = $this->input->post('capa_owner');
        $due_date = $this->input->post('closure_date');
        $capa_attachment_count = $this->input->post('capa_files_count');
        $transactions_ids = $this->input->post('transactions_ids');


        if ($this->input->post('capa_action')) {
            foreach ($this->input->post('capa_action') as $actionkey => $action) {
                $capa_transaction_id = $transactions_ids[$actionkey];
                if ($transactions_ids[$actionkey] == 0) {
                    $capa_transactions = array(
                        'capa_master_id' => $capa_master_id,
                        'capa_text' => $capa_action[$actionkey],
                        'capa_description' => "",
                        'capa_owner' => $capa_owner[$actionkey],
                        'target_date' => date("Y-m-d", strtotime($due_date[$actionkey])),
                        'competion_date' => "0000-00-00",
                        'created_date' => date("Y-m-d H:i:s"),
                        'created_by' => $this->session->userdata('id'),
                    );
                    $capa_transaction_id = $this->Document_records_model->save_capa_transaction($capa_transactions);
                } else {
                    $capa_transactions = array(
                        'capa_master_id' => $capa_master_id,
                        'capa_text' => $capa_action[$actionkey],
                        'capa_description' => "",
                        'capa_owner' => $capa_owner[$actionkey],
                        'target_date' => date("Y-m-d", strtotime($due_date[$actionkey])),
                        'competion_date' => "0000-00-00",
                        'updated_date' => date("Y-m-d H:i:s"),
                        'updated_by' => $this->session->userdata('id'),
                    );
                    $this->db->where('id', $capa_transaction_id);
                    $this->db->update('capa_transaction', $capa_transactions);
                }

                //                $capa_transaction_id = rand(0, 100);
                //                echo "<pre>" . print_r($capa_transactions, true) . "</pre>";
                $target_dir = "uploads/CAPA/" . $capa_master_id . "/capa_files";
                if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
                endif;
                $capa_attachment_count_file_total = $capa_attachment_count[$actionkey];
                for ($i = 0; $i < $capa_attachment_count_file_total; $i++) {

                    $tmp_nm = $_FILES["capa_files"]["tmp_name"][$final_capa_files_count + $i];
                    $file_nm = basename($_FILES["capa_files"]['name'][$final_capa_files_count + $i]);

                    if ($_FILES["capa_files"]["error"][$final_capa_files_count + $i] > 0) {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    } else {

                        $capa_files_dir = $target_dir . "/" . $capa_transaction_id;
                        if (!is_dir($capa_files_dir)): mkdir($capa_files_dir, 0777, true);
                        endif;

                        $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                        $ext = strtolower($ext);
                        $fname = str_replace("." . $ext, "", $file_nm);
                        $fname = $fname . "-" . time() . "." . $ext;
                        $file_nm_upload = $fname;

                        //                        echo "\n<br /> CAPA File" . ($actionkey + 1) . $capa_files_dir_upload = $capa_files_dir . "/" . $file_nm_upload;
                        $capa_files_dir_upload = $capa_files_dir . "/" . $file_nm_upload;
                        if (move_uploaded_file($tmp_nm, $capa_files_dir_upload)) {
                            $data_files = array(
                                'ref_id' => $capa_transaction_id,
                                'name' => $fname,
                                'date' => date('Y-m-d'),
                                'type' => 4,
                                'sub_type' => 'capa_files'
                            );
                            //                                echo "<pre>" . print_r($data_files, true);
                            $this->Document_records_model->save_document($data_files);
                        } else {
                            $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                        }
                    }
                }
                if ($capa_attachment_count[$actionkey] == 0) {
                    $final_capa_files_count = $final_capa_files_count + 1;
                } else {
                    $final_capa_files_count = $final_capa_files_count + $capa_attachment_count_file_total;
                }
            }
        }
        if ($this->input->post('remove_transactions_ids')) {
            $removeIds = $this->input->post('remove_transactions_ids');
            $remove_capa_action = $this->input->post('remove_capa_action');
            foreach ($this->input->post('remove_transactions_ids') as $removekey => $remove) {

                $capa_transaction_id = $removeIds[$removekey];
                $capa_transactions = array(
                    'is_delete' => 1,
                    'deleted_by' => $this->session->userdata('id'),
                    'deleted_at' => date("Y-m-d H:i:s"),
                    'updated_by' => $this->session->userdata('id'),
                    'updated_date' => date("Y-m-d H:i:s"),
                );
                $this->db->where('id', $capa_transaction_id);
                $this->db->update('capa_transaction', $capa_transactions);

                $comment = array(
                    'table_name' => 'capa_master',
                    'record_id' => $capa_master_id,
                    'user_id' => $this->session->userdata('id'),
                    'activity' => "$capa_reference_no $remove_capa_action[$removekey] - removed.",
                    'comment' => " $capa_reference_no $remove_capa_action[$removekey] - removed.",
                    'created' => date('Y-m-d H:i:s', time())
                );
                $this->Capa_model->enter_comment($comment);
            }
        }
        echo json_encode($return);
    }

    public function send_main_capa_for_review()
    {
        $capa_master_id = $this->input->post('capa_id');
        $capa_reference_no = $this->input->post('capa_reference_no');
        $commentText = $this->input->post('comment');
        $capa_master = array(
            'is_in_review' => 1,
            'is_reviewed' => 0,
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date("Y-m-d H:i:s"),
        );
        $this->db->where('id', $capa_master_id);
        $this->db->update('capa_master', $capa_master);


        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $capa_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$capa_reference_no - sent for review.",
            'comment' => "$commentText.",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Capa_model->enter_comment($comment);

        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record updated successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/edit_capa/' . $capa_master_id;
        echo json_encode($return);
    }

    public function send_main_capa_for_approval()
    {
        $capa_master_id = $this->input->post('capa_id');
        $capa_reference_no = $this->input->post('capa_reference_no');
        $commentText = $this->input->post('comment');
        $capa_master = array(
            'is_in_review' => 0,
            'is_reviewed' => 1,
            'is_in_approve' => 1,
            'reviewed_by' => $this->session->userdata('id'),
            'reviewed_on' => date("Y-m-d H:i:s"),
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date("Y-m-d H:i:s"),
        );
        $this->db->where('id', $capa_master_id);
        $this->db->update('capa_master', $capa_master);

        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $capa_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$capa_reference_no - sent for approval.",
            'comment' => "$commentText",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Capa_model->enter_comment($comment);

        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record updated successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/edit_capa/' . $capa_master_id;
        echo json_encode($return);
    }

    public function approve_main_capa()
    {
        $capa_master_id = $this->input->post('capa_id');
        $capa_reference_no = $this->input->post('capa_reference_no');
        $commentText = $this->input->post('comment');
        $capa_master = array(
            'is_in_review' => 0,
            'is_reviewed' => 1,
            'is_in_approve' => 0,
            'is_approved' => 1,
            'approved_by' => $this->session->userdata('id'),
            'approved_on' => date("Y-m-d H:i:s"),
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date("Y-m-d H:i:s"),
        );
        $this->db->where('id', $capa_master_id);
        $this->db->update('capa_master', $capa_master);

        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $capa_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$capa_reference_no - approved.",
            'comment' => "$commentText",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Capa_model->enter_comment($comment);

        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record updated successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/';
        echo json_encode($return);
    }

    public function send_main_capa_back()
    {
        $capa_master_id = $this->input->post('capa_id');
        $capa_reference_no = $this->input->post('capa_reference_no');
        $commentText = $this->input->post('comment');
        $capa_master = array(
            'is_in_review' => 0,
            'is_reviewed' => 0,
            'is_in_approve' => 0,
            'is_approved' => 0,
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date("Y-m-d H:i:s"),
        );
        $this->db->where('id', $capa_master_id);
        $this->db->update('capa_master', $capa_master);

        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $capa_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$capa_reference_no - sent back for changes",
            'comment' => "$commentText",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Capa_model->enter_comment($comment);

        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record updated successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/';
        echo json_encode($return);
    }


    public function extend_action()
    {
        $mainUrl = base_url();
        $action_id = $this->input->post('action_id');
        $capa_master_id = $this->input->post('capa_master_id');
        $capa_reference_no = $this->input->post('capa_reference_no');
        $action_plan = $this->input->post('action_plan');

        $action_verification_comment = $this->input->post('action_verification_comment');
        $extension_comment = $this->input->post('extension_comment');

        $extend_file_count = $this->input->post('extend_file_count');

        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record updated successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/review_capa/' . $capa_master_id;

        $updateData = array(
            'extension_comment' => $extension_comment,
            'is_in_extention' => 1,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s', time())
        );
        $this->db->where('id', $action_id);
        $this->db->update('capa_master_actions', $updateData);


        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $capa_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$capa_reference_no action $action_plan - extension request received.",
            'comment' => "$extension_comment",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Capa_model->enter_comment($comment);

        $target_dir = $target_dir = "uploads/CAPA/" . $capa_master_id . "/action_files/extension";


        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;
        if ($extend_file_count > 0) {
            for ($i = 0; $i < $extend_file_count; $i++) {

                $tmp_nm = $_FILES["extend_file"]["tmp_name"][$i];
                $file_nm = basename($_FILES["extend_file"]['name'][$i]);

                if ($_FILES["extend_file"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {
                    $action_files_dir = $target_dir;
                    if (!is_dir($action_files_dir)): mkdir($action_files_dir, 0777, true);
                    endif;

                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $action_files_dir_upload)) {
                        $data_files = array(
                            'ref_id' => $action_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => 4,
                            'sub_type' => 'capa_action_files'
                        );
                        //                                echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }

        echo json_encode($return);
    }

    public function approve_extend_action()
    {

        $mainUrl = base_url();
        $action_id = $this->input->post('action_id');
        $action_plan = $this->input->post('action_plan');
        $capa_master_id = $this->input->post('capa_master_id');
        $capa_reference_no = $this->input->post('capa_reference_no');

        $extended_date = $this->input->post('extended_date');

        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record updated successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/review_capa/' . $capa_master_id;

        $updateData = array(
            'is_in_extention' => 0,
            'is_extended' => 1,
            'extended_date' => date("Y-m-d", strtotime($extended_date)),
            'extended_by' => $this->session->userdata('id'),
            'extended_on' => date('Y-m-d H:i:s', time()),
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s', time())
        );
        $this->db->where('id', $action_id);
        $this->db->update('capa_master_actions', $updateData);


        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $capa_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$capa_reference_no action $action_plan - extension request approved.",
            'comment' => "extension request approved.",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Capa_model->enter_comment($comment);

        echo json_encode($return);
    }

    public function close_action()
    {

        $mainUrl = base_url();
        $capa_master_id = $this->input->post('capa_master_id');
        $capa_reference_no = $this->input->post('capa_reference_no');

        $action_id = $this->input->post('action_id');
        $action_plan = $this->input->post('action_plan');
        $verification_date = date("Y-m-d", strtotime($this->input->post('verification_date')));
        $action_verification_comment = $this->input->post('action_verification_comment');


        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record updated successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/review_capa/' . $capa_master_id;

        $updateData = array(
            'is_verified' => 1,
            'verified_by' => $this->session->userdata('id'),
            'verification_date' => date('Y-m-d H:i:s', strtotime($verification_date)),
            'action_verification_comment' => $action_verification_comment,

            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s', time())
        );
        $this->db->where('id', $action_id);
        $this->db->update('capa_master_actions', $updateData);


        $updateData = array(
            'is_in_close' => 1,
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date('Y-m-d H:i:s', time())
        );
        $this->db->where('id', $capa_master_id);
        $this->db->update('capa_master', $updateData);


        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $capa_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$capa_reference_no action $action_plan - closed.",
            'comment' => "$action_verification_comment",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Capa_model->enter_comment($comment);

        $close_file_count = $this->input->post('close_file_count');
        $target_dir = "uploads/CAPA/" . $capa_master_id . "/action_files/extension";


        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;
        if ($close_file_count > 0) {
            for ($i = 0; $i < $close_file_count; $i++) {

                $tmp_nm = $_FILES["close_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["close_files"]['name'][$i]);

                if ($_FILES["close_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {
                    $action_files_dir = $target_dir;
                    if (!is_dir($action_files_dir)): mkdir($action_files_dir, 0777, true);
                    endif;

                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $action_files_dir_upload)) {
                        $data_files = array(
                            'ref_id' => $action_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => 4,
                            'sub_type' => 'capa_action_files'
                        );
                        //                                echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }


        $this->db->select('*');
        $this->db->from('capa_master_actions');
        $this->db->where('capa_master_id', $capa_master_id);
        $this->db->where('is_delete', 0);
        $this->db->where('is_verified', 0);
        $masterActionRes = $this->db->get();

        $this->db->select('*');
        $this->db->from('capa_transaction');
        $this->db->where('capa_master_id', $capa_master_id);
        $this->db->where('is_delete', 0);
        $this->db->where('is_closed', 0);
        $masterRes = $this->db->get();
        //        echo "<pre>" . print_r($masterRes, true) . "</pre>";
        if (empty($masterRes->result_array())) {
            if (empty($masterActionRes->result_array())) {
                $updateData = array(
                    'is_in_close' => 0,
                    'updated_by' => $this->session->userdata('id'),
                    'updated_date' => date('Y-m-d H:i:s', time())
                );
                $this->db->where('id', $capa_master_id);
                $this->db->update('capa_master', $updateData);
            }
        }

        /*$this->db->select('*');
        $this->db->from('capa_transaction');
        $this->db->where('capa_master_id', $capa_master_id);
        $this->db->where('is_delete', 0);
        $this->db->where('competion_date', '0000-00-00 00:00:00');
        $masterRes = $this->db->get();
//        echo "<pre>" . print_r($masterRes, true) . "</pre>";
        if (empty($masterRes->result_array())){
            $updateData = array(
                'status' => 2,
                'updated_by' => $this->session->userdata('id'),
                'updated_date' => date('Y-m-d H:i:s', time())
            );
            $this->db->where('id', $capa_master_id);
            $this->db->update('capa_master', $updateData);


            $comment = array(
                'table_name' => 'capa_master',
                'record_id' => $capa_master_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => "$capa_reference_no - closed.",
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Capa_model->enter_comment($comment);
            $return['redirect'] = base_url() . '/capa';
        }*/
        echo json_encode($return);
    }


    public function extend_capa()
    {
        $mainUrl = base_url();
        $transaction_id = $this->input->post('capa_transaction_id');
        $capa_master_id = $this->input->post('capa_master_id');
        $capa_reference_no = $this->input->post('capa_reference_no');
        $capa_text = $this->input->post('capa_text');

        $extend_comment = $this->input->post('extend_comment');
        $capa_files_count = $this->input->post('capa_files_count');
        $capa_upload_dir = $this->input->post('capa_upload_dir');
        $capa_upload_dir_has_transaction_dir = $this->input->post('capa_upload_dir_has_transaction_dir');
        $capa_upload_dir_transaction_id = $this->input->post('capa_upload_dir_transaction_id');

        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record updated successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/review_capa/' . $capa_master_id;

        $updateData = array(
            'extend_comment' => $extend_comment,
            'is_in_extend' => 1,
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date('Y-m-d H:i:s', time())
        );
        $this->db->where('id', $transaction_id);
        $this->db->update('capa_transaction', $updateData);


        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $capa_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$capa_reference_no capa $capa_text - extension request received.",
            'comment' => "$extend_comment",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Capa_model->enter_comment($comment);

        $target_dir = $capa_upload_dir . "/";

        if ($capa_upload_dir_has_transaction_dir == 1) {
            $target_dir .= "/" . $capa_upload_dir_transaction_id;
        };
        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;
        if ($capa_files_count > 0) {
            for ($i = 0; $i < $capa_files_count; $i++) {

                $tmp_nm = $_FILES["capa_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["capa_files"]['name'][$i]);

                if ($_FILES["capa_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {
                    $capa_files_dir = $target_dir;
                    if (!is_dir($capa_files_dir)): mkdir($capa_files_dir, 0777, true);
                    endif;

                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $capa_files_dir_upload = $capa_files_dir . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $capa_files_dir_upload)) {
                        $data_files = array(
                            'ref_id' => $transaction_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => 4,
                            'sub_type' => 'capa_files'
                        );
                        //                                echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }

        echo json_encode($return);
    }

    public function approve_extend_capa()
    {
        //        echo "<pre>" . print_r($_POST, true) . "</pre>";
        //        echo "<pre>" . print_r($_FILES["capa_files"], true) . "</pre>";


        $mainUrl = base_url();
        $transaction_id = $this->input->post('capa_transaction_id');
        $capa_master_id = $this->input->post('capa_master_id');
        $capa_text = $this->input->post('capa_text');
        $extended_date = $this->input->post('extended_date');
        $capa_reference_no = $this->input->post('capa_reference_no');

        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record updated successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/review_capa/' . $capa_master_id;

        $updateData = array(
            'is_in_extend' => 0,
            'is_extended' => 1,
            'extended_date' => date("Y-m-d", strtotime($extended_date)),
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date('Y-m-d H:i:s', time())
        );
        $this->db->where('id', $transaction_id);
        $this->db->update('capa_transaction', $updateData);


        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $capa_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$capa_reference_no capa $capa_text - extension request approved.",
            'comment' => "extension request approved.",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Capa_model->enter_comment($comment);

        echo json_encode($return);
    }

    public function close_capa()
    {

        $mainUrl = base_url();
        $transaction_id = $this->input->post('capa_transaction_id');
        $capa_master_id = $this->input->post('capa_master_id');
        $capa_reference_no = $this->input->post('capa_reference_no');
        $capa_text = $this->input->post('capa_text');
        $competion_date = date("Y-m-d", strtotime($this->input->post('competion_date')));
        $close_comment = $this->input->post('close_comment');
        $capa_upload_dir = $this->input->post('capa_upload_dir');
        $capa_files_count = $this->input->post('capa_files_count');
        $capa_upload_dir_has_transaction_dir = $this->input->post('capa_upload_dir_has_transaction_dir');
        $capa_upload_dir_transaction_id = $this->input->post('capa_upload_dir_transaction_id');

        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record updated successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/review_capa/' . $capa_master_id;

        $updateData = array(
            'competion_date' => $competion_date,
            'completed_by' => $this->session->userdata('id'),
            'is_in_close' => 1,
            'close_comment' => $close_comment,
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date('Y-m-d H:i:s', time())
        );
        $this->db->where('id', $transaction_id);
        $this->db->update('capa_transaction', $updateData);


        $updateData = array(
            'is_in_close' => 1,
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date('Y-m-d H:i:s', time())
        );
        $this->db->where('id', $capa_master_id);
        $this->db->update('capa_master', $updateData);


        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $capa_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$capa_reference_no capa $capa_text - closed.",
            'comment' => "$close_comment",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Capa_model->enter_comment($comment);

        $target_dir = $capa_upload_dir . "/";

        if ($capa_upload_dir_has_transaction_dir == 1) {
            $target_dir .= "/" . $capa_upload_dir_transaction_id;
        };
        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;
        if ($capa_files_count > 0) {
            for ($i = 0; $i < $capa_files_count; $i++) {

                $tmp_nm = $_FILES["capa_files"]["tmp_name"][$i];
                $file_nm = basename($_FILES["capa_files"]['name'][$i]);

                if ($_FILES["capa_files"]["error"][$i] > 0) {
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                } else {
                    $capa_files_dir = $target_dir;
                    if (!is_dir($capa_files_dir)): mkdir($capa_files_dir, 0777, true);
                    endif;

                    $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                    $ext = strtolower($ext);
                    $fname = str_replace("." . $ext, "", $file_nm);
                    $fname = $fname . "-" . time() . "." . $ext;
                    $file_nm_upload = $fname;

                    $capa_files_dir_upload = $capa_files_dir . "/" . $file_nm_upload;
                    if (move_uploaded_file($tmp_nm, $capa_files_dir_upload)) {
                        $data_files = array(
                            'ref_id' => $transaction_id,
                            'name' => $fname,
                            'date' => date('Y-m-d'),
                            'type' => 4,
                            'sub_type' => 'capa_files'
                        );
                        //                                echo "<pre>" . print_r($data_files, true);
                        $this->Document_records_model->save_document($data_files);
                    } else {
                        $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                    }
                }
            }
        }

        $this->db->select('*');
        $this->db->from('capa_master_actions');
        $this->db->where('capa_master_id', $capa_master_id);
        $this->db->where('is_delete', 0);
        $this->db->where('is_verified', 0);
        $masterActionRes = $this->db->get();

        $this->db->select('*');
        $this->db->from('capa_transaction');
        $this->db->where('capa_master_id', $capa_master_id);
        $this->db->where('is_delete', 0);
        $this->db->where('is_closed', 0);
        $masterRes = $this->db->get();
        //        echo "<pre>" . print_r($masterRes, true) . "</pre>";
        if (empty($masterRes->result_array())) {
            if (empty($masterActionRes->result_array())) {
                $updateData = array(
                    'is_in_close' => 0,
                    'updated_by' => $this->session->userdata('id'),
                    'updated_date' => date('Y-m-d H:i:s', time())
                );
                $this->db->where('id', $capa_master_id);
                $this->db->update('capa_master', $updateData);
            }
        }

        /*$this->db->select('*');
        $this->db->from('capa_transaction');
        $this->db->where('capa_master_id', $capa_master_id);
        $this->db->where('is_delete', 0);
        $this->db->where('competion_date', '0000-00-00 00:00:00');
        $masterRes = $this->db->get();
//        echo "<pre>" . print_r($masterRes, true) . "</pre>";
        if (empty($masterRes->result_array())){
            $updateData = array(
                'status' => 2,
                'updated_by' => $this->session->userdata('id'),
                'updated_date' => date('Y-m-d H:i:s', time())
            );
            $this->db->where('id', $capa_master_id);
            $this->db->update('capa_master', $updateData);


            $comment = array(
                'table_name' => 'capa_master',
                'record_id' => $capa_master_id,
                'user_id' => $this->session->userdata('id'),
                'activity' => "$capa_reference_no - closed.",
                'created' => date('Y-m-d H:i:s', time())
            );
            $this->Capa_model->enter_comment($comment);
            $return['redirect'] = base_url() . '/capa';
        }*/
        echo json_encode($return);
    }


    public function final_close_capa_entry()
    {
        //        echo "<pre>" . print_r($_POST, true) . "</pre>";
        //        echo "<pre>" . print_r($_FILES["capa_files"], true) . "</pre>";


        $mainUrl = base_url();
        $transaction_id = $this->input->post('capa_transaction_id');
        $capa_master_id = $this->input->post('capa_master_id');
        $capa_reference_no = $this->input->post('capa_reference_no');
        $capa_text = $this->input->post('capa_text');
        $close_effective_review_comment = $this->input->post('close_effective_review_comment');
        $close_action_complete = $this->input->post('close_action_complete');
        $close_additional_action = $this->input->post('close_additional_action');
        $close_extension = $this->input->post('close_extension');
        $close_effective_review_required = $this->input->post('close_effective_review_required');
        $close_effective_review_date = $this->input->post('close_effective_review_date');

        if ($close_effective_review_required == 1) {
            $close_effective_review_date = date("Y-m-d", strtotime($close_effective_review_date));
        } else {
            $close_effective_review_date = "0000-00-00";
        }

        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record updated successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/review_capa/' . $capa_master_id;

        $updateData = array(
            'is_in_extend' => 0,
            //            'is_extended' => 1,
            'is_closed' => 1,
            'close_action_complete' => $close_action_complete,
            'close_additional_action' => $close_additional_action,
            'close_extension' => $close_extension,
            'close_effective_review_required' => $close_effective_review_required,
            'close_effective_review_date' => $close_effective_review_date,
            'close_effective_review_comment' => $close_effective_review_comment,
            'closed_by' => $this->session->userdata('id'),
            'closed_date' => date('Y-m-d H:i:s', time()),
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date('Y-m-d H:i:s', time())
        );
        $this->db->where('id', $transaction_id);
        $this->db->update('capa_transaction', $updateData);


        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $capa_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$capa_reference_no capa $capa_text - close decision taken.",
            'comment' => "$close_effective_review_comment",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Capa_model->enter_comment($comment);


        $this->db->select('*');
        $this->db->from('capa_master_actions');
        $this->db->where('capa_master_id', $capa_master_id);
        $this->db->where('is_delete', 0);
        $this->db->where('is_verified', 0);
        $masterActionRes = $this->db->get();

        $this->db->select('*');
        $this->db->from('capa_transaction');
        $this->db->where('capa_master_id', $capa_master_id);
        $this->db->where('is_delete', 0);
        $this->db->where('is_closed', 0);
        $masterRes = $this->db->get();
        //        echo "<pre>" . print_r($masterRes, true) . "</pre>";
        if (empty($masterRes->result_array())) {
            if (empty($masterActionRes->result_array())) {
                $updateData = array(
                    'status' => 2,
                    'is_in_close' => 0,
                    'is_closed' => 1,
                    'updated_by' => $this->session->userdata('id'),
                    'updated_date' => date('Y-m-d H:i:s', time())
                );
                $this->db->where('id', $capa_master_id);
                $this->db->update('capa_master', $updateData);

                $comment = array(
                    'table_name' => 'capa_master',
                    'record_id' => $capa_master_id,
                    'user_id' => $this->session->userdata('id'),
                    'activity' => "$capa_reference_no - closed.",
                    'comment' => "$capa_reference_no  closed.",
                    'created' => date('Y-m-d H:i:s', time())
                );
                $this->Capa_model->enter_comment($comment);
                $return['redirect'] = base_url() . '/capa';
            }
        } else {


            //            $updateData = array(
            //                'is_effective_required' => $close_effective_review_required,
            //                'updated_by' => $this->session->userdata('id'),
            //                'updated_date' => date('Y-m-d H:i:s', time())
            //            );
            //            $this->db->where('id', $capa_master_id);
            //            $this->db->update('capa_master', $updateData);
        }

        $this->db->select('*');
        $this->db->from('capa_transaction');
        $this->db->where('capa_master_id', $capa_master_id);
        $this->db->where('close_effective_review_required', 1);
        $this->db->where('is_closed', 1);
        $masterRes1 = $this->db->get();
        if (!empty($masterRes1->result_array())) {
            $updateData = array(
                'is_effective_required' => 1,
                'updated_by' => $this->session->userdata('id'),
                'updated_date' => date('Y-m-d H:i:s', time())
            );
            $this->db->where('id', $capa_master_id);
            $this->db->update('capa_master', $updateData);
        }
        echo json_encode($return);
    }

    public function save_close_effective_review()
    {
        $capa_transaction_id = $this->input->post('capa_transaction_id');
        $capa_master_id = $this->input->post('capa_master_id');
        $capa_reference_no = $this->input->post('capa_reference_no');
        $effective_reviewed_comment = $this->input->post('close_comment');
        $target_dir = $this->input->post('target_dir');

        $close_effective_reviewed_by = $this->session->userdata('id');
        $close_effective_reviewed_date = date("Y-m-d H:i:s");

        $return['capa_master_id'] = $capa_master_id;
        $return['status'] = "TRUE";
        $return['message'] = " <br /> Record updated successfully.";
        $return['error'] = "";
        $return['redirect'] = base_url() . '/capa/review_capa/' . $capa_master_id;


        $capa_transaction = array(
            'effective_reviewed_comment' => $effective_reviewed_comment,
            'effective_reviewed_by' => $close_effective_reviewed_by,
            'effective_reviewed_date' => $close_effective_reviewed_date,
            'updated_by' => $this->session->userdata('id'),
            'updated_date' => date('Y-m-d H:i:s', time())
        );
        //        echo "<pre>" . print_r($change_control_master, true) . "</pre>";
        //        exit;
        $this->db->where('id', $capa_transaction_id);
        $this->db->update('capa_transaction', $capa_transaction);


        $this->db->select('*');
        $this->db->from('capa_transaction');
        $this->db->where('id', $capa_transaction_id);
        $capaRec = $this->db->get()->result();

        if (!empty($capaRec)) {
            // echo "<pre>" . print_r($capaRec, true) . "</pre>";
            $capaRec = $capaRec[0];
        }
        $comment = array(
            'table_name' => 'capa_master',
            'record_id' => $capa_master_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => "$capa_reference_no capa $capaRec->capa_text - effectiveness checked.",
            'comment' => "$capa_reference_no capa $capaRec->capa_text - effectiveness checked.",
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->Capa_model->enter_comment($comment);
        //        $changeComment = array(
        //            'table_name' => 'capa_master',
        //            'record_id' => $capa_master_id,
        //            'user_id' => $this->session->userdata('id'),
        //            'activity' => "$capa_reference_no - effectiveness checked",
        //            'comment' => "$effective_reviewed_comment",
        //        );
        //        $this->Capa_model->enter_comment($changeComment);

        //            echo $target_dir;
        //        $target_dir = "uploads/ChangeControl/" . $change_master_id . "/effectiveness_files";
        if (!is_dir($target_dir)): mkdir($target_dir, 0777, true);
        endif;
        $final_action_files_count = 0;
        $change_attachment_count_file_total = count($_FILES);
        for ($i = 0; $i < $change_attachment_count_file_total; $i++) {

            $tmp_nm = $_FILES["close_effective_review_docs"]["tmp_name"][$final_action_files_count + $i];
            $file_nm = basename($_FILES["close_effective_review_docs"]['name'][$final_action_files_count + $i]);

            if ($_FILES["close_effective_review_docs"]["error"][$final_action_files_count + $i] > 0) {
                $return['status'] = "FALSE";
                $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
            } else {

                $action_files_dir = $target_dir;
                if (!is_dir($action_files_dir)): mkdir($action_files_dir, 0777, true);
                endif;

                $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
                $ext = strtolower($ext);
                $fname = str_replace("." . $ext, "", $file_nm);
                $fname = $fname . "-" . time() . "." . $ext;
                $file_nm_upload = $fname;

                //                        echo "\n<br /> Action File" . ($actionkey + 1) . $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                $action_files_dir_upload = $action_files_dir . "/" . $file_nm_upload;
                //                echo  "upload file $action_files_dir_upload";
                if (move_uploaded_file($tmp_nm, $action_files_dir_upload)) {
                } else {
                    $return['status'] = "FALSE";
                    $return['message'] = $return['error'] . "<br /> There was an error uploading the " . $file_nm . ", please try again! <br />";
                }
            }
        }


        $this->db->select('*');
        $this->db->from('capa_transaction');
        $this->db->where('capa_master_id', $capa_master_id);
        $this->db->where('is_delete', 0);
        $this->db->where('close_effective_review_required', 1);
        $this->db->where('effective_reviewed_by', 0);
        $this->db->where('is_closed', 1);
        $masterRes = $this->db->get();
        // echo "<pre>" . print_r($masterRes, true) . "</pre>";
        if (empty($masterRes->result_array())) {
            /* no records are pending for review */
            $updateData = array(
                'status' => 2,
                'is_in_close' => 0,
                'is_closed' => 1,
                'is_effective_required' => 0,
                'updated_by' => $this->session->userdata('id'),
                'updated_date' => date('Y-m-d H:i:s', time())
            );
            $this->db->where('id', $capa_master_id);
            $this->db->update('capa_master', $updateData);


            $return['redirect'] = base_url() . '/capa';
        } else {
            $updateData = array(
                'is_effective_required' => 1,
                'updated_by' => $this->session->userdata('id'),
                'updated_date' => date('Y-m-d H:i:s', time())
            );
            $this->db->where('id', $capa_master_id);
            $this->db->update('capa_master', $updateData);
        }

        echo json_encode($return);
    }

    public function delete_capa()
    {

        $id = $this->input->post('id');
        $arc_ref = $this->input->post('arc_ref');
        $data = array('is_delete' => '1');

        $this->db->where('id', $id);
        $this->db->update('capa_master', $data);
        //        $comment = array(
        //            'table_name' => 'capa',
        //            'record_id' => $id,
        //            'user_id' => $this->session->userdata('id'),
        //            'activity' => $arc_ref . ' deleted.',
        //            'created' => date('Y-m-d H:i:s', time())
        //        );
        //        $this->Capa_model->enter_comment($comment);

    }

    public function get_review()
    {
        $id = $this->input->post('id');
        $table = 'capa_master';
        $user_id = $this->input->post('user_id');
        $data = $this->Capa_model->get_review($id, $table);
        echo json_encode($data);
    }

    function remove_single_capa_file()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $master_id = $this->input->post('master_id');
        $data = $this->Capa_model->remove_single_capa_file($id, $name, $master_id);
        echo json_encode($data);
    }
}
