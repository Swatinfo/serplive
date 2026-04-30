<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class Generate_barcode extends secure_area
{

    function __construct()
    {
        parent::__construct();
    }

    public function generate_barcode_print($code = "archpharma", $qty = "1", $table = "products", $type = "")
    {
        if ($table == "products") {
            $data = array();
            $data['qty'] = $qty;
            $data['barcode'] = $this->set_barcode($code);
            $data['product_info'] = $this->Product_model->get_product_from_reference($code);
            $data["tablename"] = "products";

            if ($this->session->userdata('id') != 1) {
                $product = array(
                    'allow_print' => '0',
                );
                $this->Product_model->update_print_label("products", $code, $product);
            }
            $this->load->view("print_product_inv_code", $data);
        } else if ($table == "testingtracker") {
            $data = array();
            $data['qty'] = $qty;
            $data['barcode'] = $this->set_barcode($code);
            $data["tablename"] = "testingtracker";
            $data['client_product_info'] = $this->Testing_tracker_model->get_product_from_reference($code);


            $product = array(
                'allow_print_label' => '0',
            );
            $this->Product_model->update_print_label("arc_inventories", $code, $product);


            $activity = $data['client_product_info']->arc_ref . " Label printed.  ";

            $comment = array(
                'table_name' => 'testing_tracker',
                'record_id' => $data['client_product_info']->id,
                'comment' => " Label printed",
                'user_id' => $this->session->userdata('id'),
                'activity' => $activity,
                'created' => date('Y-m-d H:i:s')
            );
            $this->Product_model->enter_comment($comment);

            $this->load->view("print_product_inv_code", $data);
        } else if ($table == "stability") {
            $this->load->model('Stability_model');
            $data = array();
            $data['qty'] = $qty;
            $data['barcode'] = $this->set_barcode($code);
            $data["tablename"] = "stability";
            $data['client_product_info'] = $this->Stability_model->get_product_from_reference($code);


            $product = array(
                'allow_print_label' => '0',
            );
            $this->Stability_model->update_print_label("stability_master", $code, $product);


            $activity = $data['client_product_info']->arc_ref . " Label printed.  ";

            $comment = array(
                'table_name' => 'stability_inventories',
                'record_id' => $data['client_product_info']->id,
                'comment' => " Label printed",
                'user_id' => $this->session->userdata('id'),
                'activity' => $activity,
                'created' => date('Y-m-d H:i:s')
            );
            $this->Stability_model->enter_comment($comment);

            $this->load->view("print_product_inv_code", $data);
        } else if ($table == "maintenance") {
            $data = array();
            $data['qty'] = $qty;
            $data['type'] = $type;

            $this->db->select('*');
            $this->db->from('arc_maintenance');
            $this->db->where('arc_ref', $code);
            $this->db->where('is_delete', '0');
            $maintenance = $this->db->get()->row();

            $maintenance_trans = array();
            $calibration_trans = array();

            if (!empty($maintenance)) {


                $this->db->select('*');
                $this->db->from('maintenance_transaction');
                $this->db->where('arc_maintenance_id', $maintenance->id);
                $this->db->order_by('id', 'DESC');
                $maintenance_trans = $this->db->get()->row();

                $this->db->select('*');
                $this->db->from('calibration_transaction');
                $this->db->where('arc_maintenance_id', $maintenance->id);
                $this->db->order_by('id', 'DESC');
                $calibration_trans = $this->db->get()->row();
            }

            $data['product_info'] = $maintenance;
            $data['maintenance_trans'] = $maintenance_trans;
            $data['calibration_trans'] = $calibration_trans;

            $data['barcode'] = $this->set_barcode($code);
            $data["tablename"] = "maintenance";


            $product = array(
                'allow_print' => '0',
            );
            //            $this->Product_model->update_print_label("products", $code, $product);
            $this->load->view("print_maintenance_label", $data);
        } else if ($table == "locations") {

            $data = array();
            $data['qty'] = $qty;
            $data['barcode'] = $this->set_qrcode($code);
            $data['location_info'] = $this->Locations_model->get_product_from_reference($code);
            $data["tablename"] = "locations";

            // if ($this->session->userdata('id') != 1) {
            //     $product = array(
            //         'allow_print' => '0',
            //     );
            //     $this->Product_model->update_print_label("products", $code, $product);
            // }
            $this->load->view("print_product_inv_code", $data);
        }
    }

    public function set_barcode($barcode)
    {
        //        echo $barcode;
        $this->barcode->barcode_print("barcode-img/" . $barcode . ".png", $barcode, 30, "Horizontal", "Code39", "false");
        return "barcode-img/" . $barcode . ".png";
    }

    public function set_qrcode($barcode)
    {
        //        echo $barcode;
        // $this->barcode->barcode_print("location-img/" . $barcode . ".png", $barcode, 30, "Horizontal", "Code39", "false");
        // return "barcode-img/" . $barcode . ".png";


        $params['data'] = $barcode;
        $params['level'] = 'H';
        $params['size'] = 8;
        $params['savename'] = "location-img/" . $barcode . ".png";
        $this->ciqrcode->generate($params);
        return "location-img/" . $barcode . ".png";
    }
}
