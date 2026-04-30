<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Print_arclog extends Secure_area
{

    function __construct()
    {


        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        $this->layouts->set_title(PRODUCT_NAME . " Management:LOG Report");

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

    function char_replace($text)
    {
        $rep_symbol = " ";
        $char = array('%20', '!', '&', '?', '/', '/\/', ':', ';', '#', '<', '>', '=', '^', '@', '~', '`', '[', ']', '{', '}');
        return $name = str_replace($char, $rep_symbol, $text);
    }

    function page_header($module_name, $start_date, $end_date)
    {
        return '<table border="1" cellpadding="1">
                    <tr>
                        <th align="center" bgcolor="#f5f5f5"><b>' . $module_name . ' Details</b></th>
                    </tr>
                    <tr>
                        <td width="25%">Report Name :</td>
                        <td width="75%"><b>' . $module_name . '</b></td>
                    </tr>
                    <tr>
                        <td>From Date :</td>
                        <td><b>' . date('d-M-Y', strtotime($start_date)) . '</b></td>
                    </tr>
                    <tr>
                        <td>To Date :</td>
                        <td><div  style="margin-top : 10;"><b>' . date('d-M-Y', strtotime($end_date)) . '</b></div></td>
                    </tr>
        </table>
        <br><br>';
    }

    function index() {}

    public function log_report_on_date($module_name, $module_alias, $start_date, $end_date)
    {
        // echo "came here...";
        // exit;
        $module_alias = str_replace("|", " ", $module_alias);
        $module_name = strtolower($module_name);
        if ($module_name !== 'all') {
        }
        

        $data1 = array(
            array('module_name' => "product", 'table_name' => 'products', 'field_name' => 'arc_ref'),
            array('module_name' => "client_products", 'table_name' => 'client_products', 'field_name' => 'product_code'),
            //            array("client_specification", '' , ''),
            array('module_name' => "unit_masters", 'table_name' => 'unit_masters', 'field_name' => 'short_name'),
            array('module_name' => "material_types", 'table_name' => 'material_types', 'field_name' => 'name'),
            array('module_name' => "locations", 'table_name' => 'locations', 'field_name' => 'name'),
            array('module_name' => "testing_tracker", 'table_name' => 'arc_inventories', 'field_name' => 'arc_ref'),
            array('module_name' => "clients", 'table_name' => 'clients', 'field_name' => 'client_code'),
            array('module_name' => "partners", 'table_name' => 'arc_partners', 'field_name' => 'partner_code'),
            array('module_name' => "plan_masters", 'table_name' => 'plan_masters', 'field_name' => 'name'),
            array('module_name' => "status_masters", 'table_name' => 'status_masters', 'field_name' => 'name'),
            array('module_name' => "suppliers", 'table_name' => 'suppliers', 'field_name' => 'supplier_code'),
            array('module_name' => "users", 'table_name' => 'users', 'field_name' => 'username'),
            array('module_name' => "groups", 'table_name' => 'groups_lims', 'field_name' => 'name'),
            array('module_name' => "maintenance", 'table_name' => 'arc_maintenance', 'field_name' => 'arc_ref'),
            array('module_name' => "sop_master", 'table_name' => 'sop_master', 'field_name' => 'arc_ref'),
            array('module_name' => "stability", 'table_name' => 'stability_inventories', 'field_name' => 'arc_ref')
        );

        $module_alias = $this->char_replace($module_alias);
        $start_date = date('Y-m-d H:i:s', strtotime($start_date));
        $end_date = date('Y-m-d', strtotime($end_date)) . ' 23:59:59';

        $data_pdf = '';


        $html = "";

        if ($module_name == "sop") {
            $module_name = "sop_master";
        } else if ($module_name == "stability_product") {
            $module_name = "stability_inventories";
        } else if ($module_name == "audit") {
            $module_name = "audit_master";
        } else if ($module_name == "incident") {
            $module_name = "incident_master";
        } else if ($module_name == "oos_master") {
            $module_name = "oos_master";
        } else if ($module_name == "capa") {
            $module_name = "capa_master";
        } else if ($module_name == "change_control") {
            $module_name = "change_control_master";
        } else if ($module_name == "deviation") {
            $module_name = "deviation_master";
        } else if ($module_name == "maintenance") {
            $module_name = "arc_maintenance";
        }
        // else if ($module_name == "ProductStock") {
        //     $module_name = "stock_master";
        // }

        else if ($module_name == "productstock") {
            $module_name = "stock_master";
        }
        else if ($module_name == "partners") {
            $module_name = "arc_partners";
        }

        if ($module_name != "all") {

            $total_rows = 1;
            //            echo $module_name;
            $data_pdf = $this->pdf_model->log_report_on_date($module_name, $start_date, $end_date);

            // echo "<pre>".print_r($data_pdf,true)."</pre>";
            // exit;
            $data['data_pdf'] = $data_pdf;
            $data['start_date'] = $start_date;
            $data['end_date'] = $end_date;

            if ($module_name == "arc_maintenance") {
                $module_name = "equipment";
            }
            else if ($module_name == "stock_master") {
                $module_name = "Stock Management";
            }
            else if ($module_name == "arc_partners") {
                $module_name = "Client Vendors";
            }
            $module_name_ori = $module_name;
            $module_name = ucwords(str_replace("_", " ", $module_name));
            $data['module_name'] = $module_name;
            $data['module_name_ori'] = $module_name_ori;
            $data['module_alias'] = $module_name;

            $this->layouts->set_title("Log report:" . $module_name);

            $this->layouts->add_include_css("assets/DataTables/datatables.min.css")
                ->add_include_css("assets/DataTables/Buttons-1.5.0/css/buttons.bootstrap.min.css");

            $this->layouts
                ->add_include_js("assets/DataTables/datatables.min.js")
                ->add_include_js("assets/DataTables/Buttons-1.5.0/js/buttons.html5.js");

            $data['permissions'] = $this->Maintenance_model->get_permissions($this->session->userdata('id'));
            $data['html'] = $html;

            $data['ip_address'] = $ip_addr = $this->input->ip_address();

            $this->layouts->view("print_pdf.php", array(), $data, true);
        }
    }
}
