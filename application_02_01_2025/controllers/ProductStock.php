<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class ProductStock extends Secure_area
{

    public function __construct()
    {


        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

        $this->layouts->set_title(PRODUCT_NAME . " Management:Product Stock");

        $this->layouts
            ->add_include_css("css/sweetalert.css")
            ->add_include_css("css/bootstrap.min.css")
            ->add_include_css("fonts/font-awesome-4/css/font-awesome.min.css")
            ->add_include_css("css/AdminLTE.min.css")
            ->add_include_css("css/skin-blue.min.css");

        $this->layouts
            ->add_include_js("js/jquery.js")
            //                /->add_include_js("js/jQuery-2.1.4.min.js")
            ->add_include_js("js/validate.js")
            ->add_include_js("js/bootstrap.min.js")
            ->add_include_js("js/app.min.js")
            ->add_include_js("js/datepicker/datepicker.js")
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

        $this->layouts
            //                ->add_include_css("css/datatable/jquery.dataTables.css")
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


        $data['permissions'] = $this->ProductStock_model->get_permissions($this->session->userdata('id'));
        $data['client_products'] = $this->ProductStock_model->get_client_products_search();
        $data['statuses'] = $this->ProductStock_model->get_all_stock_status();
        $this->layouts->view('Stock/stockList', array(), $data, true);

        // $this->layouts->view("testing_view", array(), $data, true);
    }

    // Ajax Data Table Listing
    public function getAjaxTable()
    {
        echo $this->ProductStock_model->getAjaxTable();
    }
    // Add stock
    public function add_stock()
    {
        $data['permissions'] = $this->ProductStock_model->get_permissions($this->session->userdata('id'));
        $data['locations'] = $this->ProductStock_model->get_free_locations();
        $data['client_products'] = $this->ProductStock_model->get_client_products();
        $data['status'] = $this->ProductStock_model->get_serp_stock_status();


        $year = date("Y");
        $ref_no = $this->Document_records_model->get_ref_num(STOCK_SERIES, $is_year = 1);

        $ref_no = $ref_no[0]->total_record + 1;
        // $ref_no = sprintf('%07d', $ref_no);
        $data['ref_no'] = STOCK_SERIES . "/" . $year . "/" . $ref_no;

        $this->layouts->view('Stock/add_stock', array(), $data, true);
    }

    // Save add stock
    public function add_in_stock()
    {
        if ($this->input->is_ajax_request()) {

            $year = date("Y");
            $ref_no = $this->Document_records_model->get_ref_num(STOCK_SERIES, $is_year = 1);

            $ref_no = $ref_no[0]->total_record + 1;
            // $ref_no = sprintf('%07d', $ref_no);
            $data['ref_no'] = STOCK_SERIES . "/" . $year . "/" . $ref_no;

            $stock_reference_no = $this->input->post('stock_reference_no');
            $stock_reference_no = STOCK_SERIES . "/" . $year . "/" . $ref_no;

            $stock = [
                'stock_reference_no'    => $stock_reference_no,
                'transaction_date'   => date("Y-m-d", strtotime($this->input->post('transaction_date'))),
                'status_id'    => $this->input->post('status_id'),
                'product_id'   => $this->input->post('product_id'),
                'batch_no'     => $this->input->post('batch_no'),
                'expiry_date'  =>  date("Y-m-d", strtotime($this->input->post('expiry_date'))),
                'no_of_boxes'     => $this->input->post('no_of_boxes'),
                'no_unit_per_box'    => $this->input->post('no_unit_per_box'),
                'boxes_per_pallet'  => $this->input->post('boxes_per_pallet'),
                'total_units'  => $this->input->post('total_units'),
                'available_quantity'  => $this->input->post('total_units'),
                'total_pallets' => $this->input->post('total_pallets'),
                'created_by'            => $this->session->userdata('id'),
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_by'            => $this->session->userdata('id'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ];

            $locations = $this->input->post('locations');

            if ($this->ProductStock_model->in_stock($stock, $locations)) {
                echo json_encode(['success' => 'Stock added successfully.']);
            } else {
                echo json_encode(['error' => 'Failed to add stock.']);
            }
        }
    }


    // view stock
    public function view_stock($stock_id = NULL)
    {

        // echo "..." . $stock_id = $this->input->get('id', TRUE);

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $data['permissions'] = $this->ProductStock_model->get_permissions($this->session->userdata('id'));
        $data['client_products'] = $this->ProductStock_model->get_client_products();
        $data['status'] = $this->ProductStock_model->get_stock_status();
        $data['stockInfo'] = $this->ProductStock_model->get_view_edit_stock($stock_id);

        // $data['locations'] = $this->ProductStock_model->get_all_locations();
        $data['locations'] = $this->ProductStock_model->get_specific_locations($data['stockInfo'][0]->selected_locations);

        // $this->load->view('Stock/remove_stock', $data, false);
        $this->layouts->view('Stock/view_stock', array(), $data, true);
    }
    // edit stock
    public function edit_stock($stock_id = NULL)
    {

        // echo "..." . $stock_id = $this->input->get('id', TRUE);

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $data['stockInfo'] = $this->ProductStock_model->get_view_edit_stock($stock_id);

        $data['permissions'] = $this->ProductStock_model->get_permissions($this->session->userdata('id'));
        $data['locations'] = $this->ProductStock_model->get_free_locations();
        $current_locations = $this->ProductStock_model->get_specific_locations($data['stockInfo'][0]->selected_locations);
        foreach ($current_locations as $locationData) {
            $data['locations'][] = $locationData;
        }
        $data['client_products'] = $this->ProductStock_model->get_client_products();
        $data['status'] = $this->ProductStock_model->get_stock_status();
        // $this->load->view('Stock/remove_stock', $data, false);
        $this->layouts->view('Stock/edit_stock', array(), $data, true);
    }


    // Remove stock
    public function remove_stock()
    {
        $data['permissions'] = $this->ProductStock_model->get_permissions($this->session->userdata('id'));
        $data['locations'] = $this->ProductStock_model->get_free_locations();
        $data['client_products'] = $this->ProductStock_model->get_client_products();
        $data['status'] = $this->ProductStock_model->get_stock_status();
        // $this->load->view('Stock/remove_stock', $data, false);
        $this->layouts->view('Stock/remove_stock', array(), $data, true);
    }

    // Save remove stock
    public function add_out_stock()
    {
        if ($this->input->is_ajax_request()) {
            $stock = [
                'transaction_date'   => date("Y-m-d", strtotime($this->input->post('transaction_date'))),
                'status_id'    => $this->input->post('status_id'),
                'product_id'   => $this->input->post('product_id'),
                'batch_no'     => $this->input->post('batch_no'),
                'expiry_date'  =>  date("Y-m-d", strtotime($this->input->post('expiry_date'))),
                'no_of_boxes'     => $this->input->post('no_of_boxes'),
                'no_unit_per_box'    => $this->input->post('no_unit_per_box'),
                'boxes_per_pallet'  => $this->input->post('boxes_per_pallet'),
                'total_units'  => $this->input->post('total_units'),
                'available_quantity'  => $this->input->post('total_units'),
                'total_pallets' => $this->input->post('total_pallets'),
                'created_by'            => $this->session->userdata('id'),
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_by'            => $this->session->userdata('id'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ];
            $locations = $this->input->post('locations');

            if ($this->ProductStock_model->out_stock($stock, $locations)) {
                echo json_encode(['success' => 'Stock removed successfully.']);
            } else {
                echo json_encode(['error' => 'Failed to remove stock.']);
            }
        }
    }

    // Stock history
    public function stock_history()
    {
        $data['history'] = $this->ProductStock_model->get_stock_history_ledger();
        $this->load->view('Stock/stock_history', $data, false);
    }


    // Quarantine stock
    public function quarantine_stock()
    {
        $stock_id = $this->input->post('id');

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Quarantine"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status =  $this->db->get()->row();

        $updateInfo = array(
            'status_id' => $status->id,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->ProductStock_model->update_stock_status($stock_id, $updateInfo);
        $this->ProductStock_model->update_stock_transaction_status($stock_id, $updateInfo);

        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $stockInfo->stock_reference_no . ' status changed to ' . $status->name . '.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->ProductStock_model->enter_comment($comment);
        $return = array(
            'success' => 'Stock Quarantine successfully.',
            'id' => $stock_id,
        );
        echo json_encode($return);
    }

    // Approve stock
    public function approve_stock()
    {
        $stock_id = $this->input->post('id');

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Approved"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status =  $this->db->get()->row();

        $updateInfo = array(
            'status_id' => $status->id,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->ProductStock_model->update_stock_status($stock_id, $updateInfo);
        $this->ProductStock_model->update_stock_transaction_status($stock_id, $updateInfo);

        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $stockInfo->stock_reference_no . ' status changed to ' . $status->name . '.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->ProductStock_model->enter_comment($comment);
        $return = array(
            'success' => 'Stock Approved successfully.',
            'id' => $stock_id,
        );
        echo json_encode($return);
    }

    // Release stock
    public function release_stock()
    {
        $stock_id = $this->input->post('id');

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Released"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status =  $this->db->get()->row();

        $updateInfo = array(
            'status_id' => $status->id,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->ProductStock_model->update_stock_status($stock_id, $updateInfo);
        $this->ProductStock_model->update_stock_transaction_status($stock_id, $updateInfo);

        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $stockInfo->stock_reference_no . ' status changed to ' . $status->name . '.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->ProductStock_model->enter_comment($comment);
        $return = array(
            'success' => 'Stock Released successfully.',
            'id' => $stock_id,
        );
        echo json_encode($return);
    }

    // Recall stock
    public function recall_stock()
    {

        $stock_id = $this->input->post('id');

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Recall"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status =  $this->db->get()->row();

        $updateInfo = array(
            'status_id' => $status->id,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->ProductStock_model->update_stock_status($stock_id, $updateInfo);
        $this->ProductStock_model->update_stock_transaction_status($stock_id, $updateInfo);

        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $stockInfo->stock_reference_no . ' status changed to ' . $status->name . '.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->ProductStock_model->enter_comment($comment);
        $return = array(
            'success' => 'Stock Recalled successfully.',
            'id' => $stock_id,
        );
        echo json_encode($return);
    }

    // Reject stock
    public function reject_stock()
    {
        $stock_id = $this->input->post('id');

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);


        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Rejected"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status =  $this->db->get()->row();

        $updateInfo = array(
            'status_id' => $status->id,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->ProductStock_model->update_stock_status($stock_id, $updateInfo);
        $this->ProductStock_model->update_stock_transaction_status($stock_id, $updateInfo);

        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $stockInfo->stock_reference_no . ' status changed to ' . $status->name . '.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->ProductStock_model->enter_comment($comment);
        $return = array(
            'success' => 'Stock Rejected successfully.',
            'id' => $stock_id,
        );
        echo json_encode($return);
    }

    // Ship stock
    public function ship_stock()
    {
        $stock_id = $this->input->post('id');

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Shipped"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status =  $this->db->get()->row();

        $updateInfo = array(
            'status_id' => $status->id,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->ProductStock_model->update_stock_status($stock_id, $updateInfo);
        $this->ProductStock_model->update_stock_transaction_status($stock_id, $updateInfo);
        $this->ProductStock_model->release_location_from_transaction($stock_id);

        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $stockInfo->stock_reference_no . ' status changed to ' . $status->name . '.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->ProductStock_model->enter_comment($comment);
        $return = array(
            'success' => 'Stock Shipped successfully.',
            'id' => $stock_id,
        );
        echo json_encode($return);
    }

    // Print Unit Label
    public function print_unit_label()
    {
        $stock_id = $this->input->post('id');

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Shipped"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status =  $this->db->get()->row();

        $updateInfo = array(
            'print_unit_label' => 1,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->ProductStock_model->update_stock_status($stock_id, $updateInfo);

        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $stockInfo->stock_reference_no . ' unit label printed.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->ProductStock_model->enter_comment($comment);
        $return = array(
            'success' => 'Unit label printed successfully.',
            'id' => $stock_id,
        );
        echo json_encode($return);
    }

    // Print Pallet Label
    public function print_pallet_label()
    {
        $stock_id = $this->input->post('id');

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Shipped"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status =  $this->db->get()->row();

        $updateInfo = array(
            'print_pallet_label' => 1,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->ProductStock_model->update_stock_status($stock_id, $updateInfo);

        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'activity' => $stockInfo->stock_reference_no . ' unit label printed.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->ProductStock_model->enter_comment($comment);
        $return = array(
            'success' => 'Pallet label printed successfully.',
            'id' => $stock_id,
        );
        echo json_encode($return);
    }

    // Fetch group stock
    public function fetch_grouped_stock()
    {
        $this->load->model('ProductStock_model');

        $product_id = $this->input->post('product_id');
        $status_id = $this->input->post('status_id');

        $columns = [
            'stock_reference_no',
            'stock_master_id',
            'client_name',
            'product_name',
            'batch_no',
            'actual_expiry',
            'expiry_date',
            'total_no_of_boxes',
            'no_unit_per_box',
            'boxes_per_pallet',
            'total_units',
            'total_available_units',
            'total_pallets',
            'status_name',
            'created_by'
        ];

        // $limit = $this->input->post('length');
        // $offset = $this->input->post('start');
        // $search = $this->input->post('search')['value'];
        $limit = $this->input->post('iDisplayLength');
        $offset = $this->input->post('iDisplayStart');
        $search = $this->input->get_post('sSearch', true);


        $data = $this->ProductStock_model->get_grouped_stock_data($product_id, $status_id, $limit, $offset, $search, $columns);
        $total_records = $this->ProductStock_model->get_grouped_stock_count($product_id, $status_id, $search);

        echo json_encode([
            'draw' => intval($this->input->post('draw')),
            'recordsTotal' => $total_records,
            'recordsFiltered' => $total_records,
            'data' => $data
        ]);
    }
}
