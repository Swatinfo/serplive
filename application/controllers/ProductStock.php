<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';
require_once("./vendor/autoload.php");

use Dompdf\Dompdf;
use Dompdf\Options;
use Spipu\Html2Pdf\Html2Pdf;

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
            // ->add_include_css("css/sweetalert.css")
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
            // ->add_include_js("js/sweetalert.min.js");
            ->add_include_js("https://cdn.jsdelivr.net/npm/sweetalert2@11", false);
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


        /* $ip_address = $this->input->ip_address();
        if ($ip_address == '122.173.87.25') {


            $this->db->select('*');
            $this->db->from('stock_master sm');
            $this->db->where('sm.is_delete', 0); // not deleted
            $this->db->where('sm.status_id', 7); // not deleted
            $this->db->order_by('stock_reference_no', 'asc');
            $allShipped = $this->db->get();

            foreach ($allShipped->result() as $shipped) {

                echo '<h3>Stock Master ID: ' . $shipped->id . '</h3>';
                echo '<h4>Product ID: ' . $shipped->stock_reference_no . '</h4>';

                $this->db->select('*');
                $this->db->from('stock_transactions st');
                $this->db->where('st.stock_master_id', $shipped->id);
                $this->db->where('st.is_delete', 0); // not deleted
                $this->db->where('st.location_id IS NOT NULL'); // not null
                // $this->db->where('st.status_id', 7);
                $transactions = $this->db->get();
                foreach ($transactions->result() as $transaction) {
                    // echo "<pre>" . print_r($transaction, true) . "</pre>";

                    // echo "Update locations set is_occupied = 0, updated_by = " . $transaction->created_by . ", updated = '" . date('Y-m-d H:i:s') . "' where id = " . $transaction->location_id . ";<br>";

                    $this->db->trans_start();

                    $data = array(
                        'is_occupied' => 0,
                        'updated_by' => $transaction->created_by,
                        'updated' => date('Y-m-d H:i:s')
                    );

                    $this->db->where('id', $transaction->location_id);
                    $this->db->update('locations', $data);

                    $this->db->trans_complete();

                    if ($this->db->trans_status() === FALSE) {
                        // echo "Transaction failed<br>";
                    } else {
                        // echo "Location updated successfully<br>";
                    }
                }

            }

            exit;
        }*/

        $this->layouts
            //                ->add_include_css("css/datatable/jquery.dataTables.css")
            ->add_include_css("css/custom_datatable.css")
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
        $data['locations'] = $this->ProductStock_model->get_all_locations();
        $data['clients'] = $this->Clients_model->get_all_clients();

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



        $this->layouts
            //                ->add_include_css("css/datatable/jquery.dataTables.css")
            ->add_include_css("css/datepicker/bootstrap-datepicker3.css")
            ->add_include_css("css/datatable/dataTables.bootstrap.min.css")
            ->add_include_css("css/datatable/buttons.bootstrap.min.css");

        $this->layouts
            //                ->add_include_js("js/datatable/jquery-1.12.4.js")
            ->add_include_js("js/datepicker/bootstrap-datepicker.js");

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

            $stockData = $this->input->post();
            // echo "<pre>" . print_r($stockData, true) . "</pre>";
            // exit;

            $year = date("Y");
            $ref_no = $this->Document_records_model->get_ref_num(STOCK_SERIES, $is_year = 1);
            $ref_no = $ref_no[0]->total_record + 1;
            // $ref_no = sprintf('%07d', $ref_no);
            $data['ref_no'] = STOCK_SERIES . "/" . $year . "/" . $ref_no;

            $stock_reference_no = $this->input->post('stock_reference_no');
            $stock_reference_no = STOCK_SERIES . "/" . $year . "/" . $ref_no;

            $created_by = $this->session->userdata('id');
            $updated_by = $this->session->userdata('id');
            $created_at = date('Y-m-d H:i:s');
            $updated_at = date('Y-m-d H:i:s');

            if ($this->session->userdata('id') == 1) {
                $created_at = date("Y-m-d", strtotime($this->input->post('transaction_date'))) . " " . date("H:i:s");
                $updated_at = date("Y-m-d", strtotime($this->input->post('transaction_date'))) . " " . date("H:i:s");;
            }
            $stock = [
                'stock_reference_no' => $stock_reference_no,
                'transaction_date' => date("Y-m-d", strtotime($this->input->post('transaction_date'))),
                'status_id' => $this->input->post('status_id'),
                'product_id' => $this->input->post('product_id'),
                'batch_no' => trim($this->input->post('batch_no')),
                'pack_size' => trim($this->input->post('pack_size')),
                'add_note' => trim($this->input->post('add_note')),
                'actual_expiry' => trim($this->input->post('actual_expiry')),
                'expiry_date' => date("Y-m-d", strtotime($this->input->post('expiry_date'))),
                'no_of_boxes' => $this->input->post('no_of_boxes'),
                'no_unit_per_box' => $this->input->post('no_unit_per_box'),
                'boxes_per_pallet' => $this->input->post('boxes_per_pallet'),
                'total_units' => $this->input->post('total_units'),
                'available_quantity' => $this->input->post('total_units'),
                'total_pallets' => $this->input->post('total_pallets'),
                'created_by' => $created_by,
                'created_at' => $created_at,
                'updated_by' => $updated_by,
                'updated_at' => $updated_at,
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


        $this->layouts
            //                ->add_include_css("css/datatable/jquery.dataTables.css")
            ->add_include_css("css/custom_datatable.css")
            ->add_include_css("css/datepicker/bootstrap-datepicker3.css")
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
            ->add_include_js("js/datatable/buttons.print.js")
            ->add_include_js("js/datepicker/bootstrap-datepicker.js");




        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);
        // echo "..." . $stock_id;

        $data['permissions'] = $this->ProductStock_model->get_permissions($this->session->userdata('id'));
        $data['client_products'] = $this->ProductStock_model->get_client_products();
        $data['status'] = $this->ProductStock_model->get_stock_status();
        $data['stockInfo'] = $this->ProductStock_model->get_view_edit_stock($stock_id);

        $data['stockMovementInfo'] = $this->ProductStock_model->get_stock_history($stock_id);
        // echo "<pre>" . print_r($data['stockMovementInfo'], true) . "</pre>";

        // $data['locations'] = $this->ProductStock_model->get_all_locations();
        $data['locations'] = $this->ProductStock_model->get_specific_locations($data['stockInfo'][0]->selected_locations);


        $this->layouts->view('Stock/view_stock', array(), $data, true);
    }
    // edit stock
    public function edit_stock($stock_id = NULL)
    {

        $this->layouts
            //                ->add_include_css("css/datatable/jquery.dataTables.css")
            ->add_include_css("css/datepicker/bootstrap-datepicker3.css")
            ->add_include_css("css/datatable/dataTables.bootstrap.min.css")
            ->add_include_css("css/datatable/buttons.bootstrap.min.css");

        $this->layouts
            //                ->add_include_js("js/datatable/jquery-1.12.4.js")
            ->add_include_js("js/datepicker/bootstrap-datepicker.js");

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

        $this->layouts->view('Stock/edit_stock', array(), $data, true);
    }

    public function update_in_stock()
    {
        if ($this->input->is_ajax_request()) {


            // $year = date("Y");
            // $ref_no = $this->Document_records_model->get_ref_num(STOCK_SERIES, $is_year = 1);
            // $ref_no = $ref_no[0]->total_record + 1;
            // // $ref_no = sprintf('%07d', $ref_no);
            // $data['ref_no'] = STOCK_SERIES . "/" . $year . "/" . $ref_no;

            // $stock_reference_no = $this->input->post('stock_reference_no');
            // $stock_reference_no = STOCK_SERIES . "/" . $year . "/" . $ref_no;

            // echo "<pre>" . print_r($this->input->post(), true) . "</pre>";
            // exit;
            $stock_id = trim($this->input->post('stock_master_id'));
            $edit_reason = trim($this->input->post('edit_reason'));


            $updated_by = $this->session->userdata('id');

            $updated_at = date('Y-m-d H:i:s');


            $stock = [
                'stock_reference_no' => trim($this->input->post('stock_reference_no')),
                'transaction_date' => date("Y-m-d", strtotime($this->input->post('transaction_date'))),
                'status_id' => $this->input->post('status_id'),
                'product_id' => $this->input->post('product_id'),

                'batch_no' => trim($this->input->post('batch_no')),
                'pack_size' => trim($this->input->post('pack_size')),
                'add_note' => trim($this->input->post('add_note')),
                'actual_expiry' => trim($this->input->post('actual_expiry')),
                'expiry_date' => date("Y-m-d", strtotime($this->input->post('expiry_date'))),
                'no_of_boxes' => $this->input->post('no_of_boxes'),
                'no_unit_per_box' => $this->input->post('no_unit_per_box'),
                'boxes_per_pallet' => $this->input->post('boxes_per_pallet'),
                'total_units' => $this->input->post('total_units'),
                'available_quantity' => $this->input->post('total_units'),
                'total_pallets' => $this->input->post('total_pallets'),

                'updated_by' => $updated_by,
                'updated_at' => $updated_at,
            ];

            $locations = $this->input->post('locations');
            $old_locations = $this->input->post('old_locations');

            if ($this->ProductStock_model->update_in_stock($stock, $stock_id, $edit_reason, $locations, $old_locations)) {
                echo json_encode(['success' => 'Stock updated successfully.']);
            } else {
                echo json_encode(['error' => 'Failed to add stock.']);
            }
        }
    }







    // Quarantine stock
    public function quarantine_stock()
    {
        $stock_id = $this->input->post('id');
        $commentInput = trim($this->input->post('commentInput'));

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Quarantine"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status = $this->db->get()->row();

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
            'comment' => $commentInput,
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
    public function hold_stock()
    {
        $stock_id = $this->input->post('id');
        $commentInput = trim($this->input->post('commentInput'));

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Hold"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status = $this->db->get()->row();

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
            'comment' => $commentInput,
            'activity' => $stockInfo->stock_reference_no . ' status changed to ' . $status->name . '.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->ProductStock_model->enter_comment($comment);
        $return = array(
            'success' => 'Stock Hold successfully.',
            'id' => $stock_id,
        );
        echo json_encode($return);
    }

    // Approve stock
    public function approve_stock()
    {
        $stock_id = $this->input->post('id');
        $commentInput = trim($this->input->post('commentInput'));

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Approved"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status = $this->db->get()->row();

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
            'comment' => $commentInput,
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
        $commentInput = trim($this->input->post('commentInput'));

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Released"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status = $this->db->get()->row();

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
            'comment' => $commentInput,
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
        $commentInput = trim($this->input->post('commentInput'));

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Recall"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status = $this->db->get()->row();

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
            'comment' => $commentInput,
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
        $commentInput = trim($this->input->post('commentInput'));

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);


        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Rejected"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status = $this->db->get()->row();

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
            'comment' => $commentInput,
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
    // Discard stock
    public function discard_stock()
    {
        $stock_id = $this->input->post('id');
        $commentInput = trim($this->input->post('commentInput'));

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);


        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Discarded"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status = $this->db->get()->row();

        $updateInfo = array(
            'status_id' => $status->id,
            'discarded_stock' => $stockInfo->available_quantity,
            'available_quantity' => 0,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );

        $this->ProductStock_model->update_stock_status($stock_id, $updateInfo);

        $updateTransactionInfo = array(
            'status_id' => $status->id,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->ProductStock_model->update_stock_transaction_status($stock_id, $updateTransactionInfo);
        $this->ProductStock_model->release_location_from_transaction($stock_id);



        $stockTransaction = [
            'vendor_id' => NULL,
            'transaction_date' => date("Y-m-d"),
            'status_id' => $status->id,
            'stock_master_id' => $stock_id,
            'location_id' => NULL,
            'pack_size' => trim($this->input->post('pack_size')),
            'transaction_type' => 'discarded',
            'no_of_boxes' => 1,
            'no_unit_per_box' => 1,
            'boxes_per_pallet' => 1,
            'total_units' => $stockInfo->available_quantity,
            'total_pallets' => 1,
            'out_note' => "",
            'transport_name' => "",
            'transport_contact_info' => "",
            'created_by' => $this->session->userdata('id'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $this->db->insert('stock_transactions', $stockTransaction);

        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'comment' => $commentInput,
            'activity' => $stockInfo->stock_reference_no . ' status changed to ' . $status->name . '.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->ProductStock_model->enter_comment($comment);
        $return = array(
            'success' => 'Stock Discarded successfully.',
            'id' => $stock_id,
        );
        echo json_encode($return);
    }

    // Ship stock
    public function ship_stock($stock_id = NULL)
    {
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
        $data['client_vendors'] = $this->ProductStock_model->get_client_vendors();
        $data['status'] = $this->ProductStock_model->get_stock_status();

        $this->layouts->view('Stock/ship_stock', array(), $data, true);
    }
    public function print_pick_sheet($stock_transaction_id = NULL)
    {
        $stock_transaction_id = strtr($stock_transaction_id, '-_,', '+/=');
        $stock_transaction_id = $this->encryption->decrypt($stock_transaction_id);

        // echo "... stock transaction id..." . $stock_transaction_id;

        $stockTransaction = $this->ProductStock_model->get_stock_transaction_by_id($stock_transaction_id);

        // echo "<pre>" . print_r($stockTransaction, true) . "</pre>";

        $stock_id = $stockTransaction->stock_master_id;
        $stockInfoMain = $this->ProductStock_model->get_view_edit_stock($stock_id);
        $stockInfoMain = $stockInfoMain[0];
        // echo "<pre>" . print_r($stockInfoMain, true) . "</pre>";
        // exit;

        $data['stockInfoMain'] = $stockInfoMain;
        $data['permissions'] = $this->ProductStock_model->get_permissions($this->session->userdata('id'));
        $data['locations'] = $this->ProductStock_model->get_free_locations();
        $data['print_locations'] = [];
        $current_locations = $this->ProductStock_model->get_specific_locations($data['stockInfoMain']->selected_locations);

        usort($current_locations, function ($a, $b) {
            return $this->compare_location_codes($a->name, $b->name);
        });
        foreach ($current_locations as $locationData) {
            $data['locations'][] = $locationData;
            $data['print_locations'][] = $locationData;
        }

        $ip = $this->input->ip_address();
        if ($ip == "122.173.87.25") {
            // echo "<pre>" . print_r($data['locations'], true) . "</pre>";
            // exit;
        }

        $data['stockTransaction'] = $stockTransaction;

        $data['client_products'] = $this->ProductStock_model->get_client_products();
        $data['client_vendors'] = $this->ProductStock_model->get_client_vendors();
        $data['status'] = $this->ProductStock_model->get_stock_status();

        // return $this->load->view('Stock/print_pick_sheet', $data, true);
        $html = $this->load->view('Stock/print_pick_sheet', $data, true);
        if ($ip == "122.173.87.25") {
            // echo $html;
            // exit;
        }

        $target_dir = WEBSITE_DIRECTORY . "/uploads/StockOut/" . $stockInfoMain->stock_master_id;
        if (!is_dir($target_dir)):
            mkdir($target_dir, 0777, true);
        endif;


        $file_name = $stockInfoMain->stock_reference_no . $stock_transaction_id . ".pdf";
        $file_name = str_replace(array(" ", "\n", "\t", "\r"), array("_", "_", "_", "_"), $file_name);

        $file_name = str_replace("_.", ".", $file_name);
        $file_name = str_replace("-", "_", $file_name);
        $file_name = str_replace("/", "_", $file_name);


        $target_dir = WEBSITE_DIRECTORY . "/uploads/StockOut/" . $stockInfoMain->stock_master_id . "/" . $file_name;

        //        if (exec("rm -rf '" . $target_dir . "'")) {
        if (file_exists($target_dir)) {
            if (unlink($target_dir)) {
                //                echo "deleted";
            } else {
                //                echo "not deleted";
            }
        }


        $options = new Options();
        $options->setIsRemoteEnabled(true);

        $dompdf = new DOMPDF($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->set_option('isHtml5ParserEnabled', true);
        $dompdf->set_option('defaultFont', 'Arial');
        $dompdf->render();
        $canvas = $dompdf->get_canvas();
        //        $font = Font_Metrics::get_font("Arial", "normal");


        $dompdf->get_canvas()->page_text(80, 775, "Performed By:_________________________.", '', 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(300, 775, "Verified By:_________________________.", '', 10, array(0, 0, 0));

        $company_name = $this->session->userdata('company_name');
        $dompdf->get_canvas()->page_text(20, 805, " This document is confidential to " . $company_name . ". User is responsible for confirming the current version prior to use.", '', 10, array(0, 0, 0));

        file_put_contents($target_dir, $dompdf->output());

        $file = $target_dir;


        header('Content-type: application/pdf');
        header('Content-Disposition: inline; filename="' . $file_name . '"');
        header('Content-Transfer-Encoding: binary');
        header('Accept-Ranges: bytes');
        @readfile($file);
    }


    private function compare_location_codes($loc1, $loc2)
    {
        // Handle null/empty values
        if (empty($loc1) || empty($loc2)) {
            return strcmp($loc1, $loc2);
        }

        // Parse location codes: A-UK-A-1G1
        $parts1 = explode('-', $loc1);
        $parts2 = explode('-', $loc2);

        // Ensure we have at least the minimum expected parts
        if (count($parts1) < 4 || count($parts2) < 4) {
            // Fall back to simple string comparison for malformed location codes
            return strcmp($loc1, $loc2);
        }

        // Compare country/region (A)
        if ($parts1[0] !== $parts2[0]) {
            return strcmp($parts1[0], $parts2[0]);
        }

        // Compare location (UK/EU)
        if ($parts1[1] !== $parts2[1]) {
            return strcmp($parts1[1], $parts2[1]);
        }

        // Compare section (A/B)
        if ($parts1[2] !== $parts2[2]) {
            return strcmp($parts1[2], $parts2[2]);
        }

        // Parse floor and position from last part (1G1, 10G1, etc.)
        if (
            !preg_match('/(\d+)([GLH])(\d+)/', $parts1[3], $matches1) ||
            !preg_match('/(\d+)([GLH])(\d+)/', $parts2[3], $matches2)
        ) {
            // Fall back to string comparison if regex doesn't match
            return strcmp($parts1[3], $parts2[3]);
        }

        // Compare floor number
        $floor1 = (int)$matches1[1];
        $floor2 = (int)$matches2[1];
        if ($floor1 !== $floor2) {
            return $floor1 - $floor2;
        }

        // Compare position type (G, L, H)
        if ($matches1[2] !== $matches2[2]) {
            $order = ['G' => 1, 'L' => 2, 'H' => 3];
            $pos1 = isset($order[$matches1[2]]) ? $order[$matches1[2]] : 0;
            $pos2 = isset($order[$matches2[2]]) ? $order[$matches2[2]] : 0;
            return $pos1 - $pos2;
        }

        // Compare position number
        return (int)$matches1[3] - (int)$matches2[3];
    }
    // Save remove stock
    public function add_ship_stock()
    {
        if ($this->input->is_ajax_request()) {


            $stock_id = $this->input->post('stock_id');
            $quantity = $this->input->post('total_out_units');
            $available_quantity = $this->input->post('available_units');
            $out_note = trim($this->input->post('out_note'));
            $client_name = trim($this->input->post('client_name'));
            $stock_reference_no = trim($this->input->post('stock_reference_no'));

            $this->db->select('*');
            $this->db->from('status_masters');
            $this->db->where('name', "Shipped"); // used by client
            $this->db->where('is_delete', 0); // not deleted
            $status = $this->db->get()->row();


            $created_by = $this->session->userdata('id');
            $updated_by = $this->session->userdata('id');
            $created_at = date('Y-m-d H:i:s');
            $updated_at = date('Y-m-d H:i:s');

            if ($this->session->userdata('id') == 1) {
                $created_at = date("Y-m-d", strtotime($this->input->post('stock_out_date'))) . " " . date("H:i:s");
                $updated_at = date("Y-m-d", strtotime($this->input->post('stock_out_date'))) . " " . date("H:i:s");;
            }

            $stockTransaction = [
                'vendor_id' => trim($this->input->post('vendor_id')),
                'transaction_date' => date("Y-m-d", strtotime($this->input->post('stock_out_date'))),
                'status_id' => $status->id,
                'stock_master_id' => $stock_id,
                'location_id' => NULL,
                'pack_size' => trim($this->input->post('pack_size')),
                'transaction_type' => 'out',
                'no_of_boxes' => 1,
                'no_unit_per_box' => 1,
                'boxes_per_pallet' => 1,
                'total_units' => $quantity,
                'total_pallets' => 1,
                'out_note' => $out_note,
                'transport_name' => trim($this->input->post('transport_name')),
                'transport_contact_info' => trim($this->input->post('transport_contact_info')),
                'created_by' => $created_by,
                'created_at' => $created_at,
                'updated_by' => $updated_by,
                'updated_at' => $updated_at,
            ];

            if ($this->ProductStock_model->out_stock($stock_id, $stock_reference_no, $out_note, $quantity, $stockTransaction, $client_name, $available_quantity)) {
                echo json_encode(['success' => 'Stock shipped successfully.']);
            } else {
                echo json_encode(['error' => 'Failed to ship stock.']);
            }
        }
    }

    // Enable Print Unit Label
    public function enable_unit_print()
    {
        $stock_id = $this->input->post('id');
        $commentInput = trim($this->input->post('commentInput'));

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);


        $updateInfo = array(
            'print_unit_label' => 0,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->ProductStock_model->update_stock_status($stock_id, $updateInfo);

        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'comment' => $commentInput,
            'activity' => $stockInfo->stock_reference_no . ' unit label printing enabled.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->ProductStock_model->enter_comment($comment);
        $return = array(
            'success' => 'Unit label printing enabled successfully.',
            'id' => $stock_id,
        );
        echo json_encode($return);
    }
    // Print Unit Label
    public function print_unit_label()
    {
        $stock_id = $this->input->post('id');
        $commentInput = trim($this->input->post('commentInput'));

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Shipped"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status = $this->db->get()->row();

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
            'comment' => $commentInput,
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



    // Enable Print Pallet Label
    public function enable_pallet_print()
    {
        $stock_id = $this->input->post('id');
        $commentInput = trim($this->input->post('commentInput'));

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);


        $updateInfo = array(
            'print_pallet_label' => 0,
            'updated_by' => $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->ProductStock_model->update_stock_status($stock_id, $updateInfo);

        $comment = array(
            'table_name' => 'stock_master',
            'record_id' => $stock_id,
            'user_id' => $this->session->userdata('id'),
            'comment' => $commentInput,
            'activity' => $stockInfo->stock_reference_no . ' pallet label printing enabled.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->ProductStock_model->enter_comment($comment);
        $return = array(
            'success' => 'Pallet label printing enabled successfully.',
            'id' => $stock_id,
        );
        echo json_encode($return);
    }

    // Print Pallet Label
    public function print_pallet_label()
    {
        $stock_id = $this->input->post('id');
        $commentInput = trim($this->input->post('commentInput'));

        $stock_id = strtr($stock_id, '-_,', '+/=');
        $stock_id = $this->encryption->decrypt($stock_id);

        $stockInfo = $this->ProductStock_model->get_stock_by_id($stock_id);

        $this->db->select('*');
        $this->db->from('status_masters');
        $this->db->where('name', "Shipped"); // used by client
        $this->db->where('is_delete', 0); // not deleted
        $status = $this->db->get()->row();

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
            'comment' => $commentInput,
            'activity' => $stockInfo->stock_reference_no . ' pallet label printed.',
            'created' => date('Y-m-d H:i:s', time())
        );
        $this->ProductStock_model->enter_comment($comment);
        $return = array(
            'success' => 'Pallet label printed successfully.',
            'id' => $stock_id,
        );
        echo json_encode($return);
    }
    // Print Pallet Label Admin
    public function print_pallet_label_admin($stock_reference_no = NULL)
    {

        $text = $stock_reference_no;
        $stock_reference_no = str_replace('-', '/', $stock_reference_no);
        // echo $text . "..." . $stock_reference_no;
        // exit;

        $stock_raw = $this->ProductStock_model->get_stock_by_reference_no($stock_reference_no);
        $stock_id = $stock_raw->id;
        $data = array();

        $stock_info = $this->ProductStock_model->get_complete_stock_info_by_id_with_transactions($stock_id);
        $barCode = $stock_id;
        $data['qty'] = $stock_raw->available_quantity;
        if (empty($stock_info)) {
            return $this->load->view('404', array());
        } else {
            // echo "<pre>" . print_r($stock_info, true) . "</pre>";
            // exit;

            $barCode = $stock_id . "<br />" . $stock_info[0]->stock_reference_no . "<br />" . $stock_info[0]->client_name . "<br />" . $stock_info[0]->product_name;
            $data['qty'] = (float) $stock_info[0]->total_pallets;
        }

        // $data['barcode'] = $this->set_qrcode(barcode: $barCode);
        $data['stock_info_data'] = $stock_info;
        $data["tablename"] = "stock_pallets";


        $this->load->view("print_product_sticker_label", $data);
    }

    // Print Unit Label Admin
    public function print_unit_label_admin($stock_reference_no = NULL)
    {

        $text = $stock_reference_no;
        $stock_reference_no = str_replace('-', '/', $stock_reference_no);
        // echo $text . "..." . $stock_reference_no;
        // exit;
        $data = array();
        $stock_raw = $this->ProductStock_model->get_stock_by_reference_no($stock_reference_no);
        $stock_id = $stock_raw->id;
        $stock_info = $this->ProductStock_model->get_complete_stock_info_by_id($stock_id);
        $data['qty'] = $stock_raw->available_quantity;
        if (!$stock_info) {
            return $this->load->view('404', array());
        } else {

            // echo "<pre>" . print_r($stock_info, true) . "</pre>";

            $barCode = $stock_id . "<br />" . $stock_info->stock_reference_no . "<br />" . $stock_info->client_name . "<br />" . $stock_info->product_name;
            $data['qty'] = (float) $stock_info->total_no_of_boxes;
            // $data['qty'] = 10;
        }

        $data['barcode'] = $this->set_qrcode($barCode);
        $data['stock_info'] = $stock_info;
        $data["tablename"] = "stock_unit";


        $this->load->view("print_product_sticker_label", $data);
    }

    public function set_qrcode($barcode)
    {
        //        echo $barcode;
        // $this->barcode->barcode_print("location-img/" . $barcode . ".png", $barcode, 30, "Horizontal", "Code39", "false");
        // return "barcode-img/" . $barcode . ".png";

        $barcodeFile = $this->cleanString($barcode);

        $params['data'] = $barcode;
        $params['level'] = 'H';
        $params['size'] = 8;
        $params['savename'] = "location-img/" . $barcodeFile . ".png";
        $this->ciqrcode->generate($params);
        return "location-img/" . $barcodeFile . ".png";
    }

    function cleanString($string)
    {
        $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.

        return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
    }

    // Fetch group stock
    // public function fetch_grouped_stock()
    // {
    //     $this->load->model('ProductStock_model');

    //     $product_id = $this->input->post('product_id');
    //     $status_id = $this->input->post('status_id');
    //     $$locations = $this->input->post('locations');

    //     $columns = [
    //         'stock_reference_no',
    //         'stock_master_id',
    //         'client_name',
    //         'product_name',
    //         'batch_no',
    //         'pack_size',
    //         'add_note',
    //         'actual_expiry',
    //         'expiry_date',
    //         'total_no_of_boxes',
    //         'no_unit_per_box',
    //         'boxes_per_pallet',
    //         'total_units',
    //         'total_available_units',
    //         'total_pallets',
    //         'status_name',
    //         'created_by'
    //     ];

    //     // $limit = $this->input->post('length');
    //     // $offset = $this->input->post('start');
    //     // $search = $this->input->post('search')['value'];
    //     $limit = $this->input->post('iDisplayLength');
    //     $offset = $this->input->post('iDisplayStart');
    //     $search = $this->input->get_post('sSearch', true);


    //     $data = $this->ProductStock_model->get_grouped_stock_data($product_id, $status_id, $limit, $offset, $search, $columns);
    //     $total_records = $this->ProductStock_model->get_grouped_stock_count($product_id, $status_id,$locations, $search);

    //     echo json_encode([
    //         'draw' => intval($this->input->post('draw')),
    //         'recordsTotal' => $total_records,
    //         'recordsFiltered' => $total_records,
    //         'data' => $data
    //     ]);
    // }
}
