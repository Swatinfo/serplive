<?php

class print_worksheet extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }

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

    function char_replace($text)
    {
        $rep_symbol = "_";
        $char = array('!', '&', '?', '/', '/\/', ':', ';', '#', '<', '>', '=', '^', '@', '~', '`', '[', ']', '{', '}');
        return $name = str_replace($char, $rep_symbol, $text);
    }

    function page_header($client_name, $client_address, $product_nm, $batch, $expiry_date, $arc_ref, $sample_receipt, $client_specific_reference_no, $arc_specific_reference_no, $arc_method_reference_no, $client_method_reference_no, $pdf)
    {
        //$barcodeobj = $pdf->write1DBarcode('111', 'CODE11');
        $filename = "barcode-img/" . $arc_ref . "-1.png";

        if (!file_exists($filename)) {
            $this->barcode->barcode_print("barcode-img/" . $arc_ref . "-1.png", $arc_ref, 40, "Horizontal", "Code39", false);
        }

        return '<table border="1" cellpadding="2" margin-top:-30px;>
                    <tr>
                        <th align="center" colspan="3" bgcolor="#f5f5f5"><font size="12"><b>Test Worksheet</b></font></th>
                    </tr>
                    <tr>
                        <td width="130">Product :</td>
                        <td width="348"><b>' . $product_nm . '</b></td>                        
                        <td width="195" style="padding-top:20px;text-align:center;" rowspan="3" cellpadding="5"><div style="line-height:7px;">&nbsp;</div><img style="padding-top:10px; width:200px;height:35px;" alt="testing" src="' . site_url() . 'barcode-img/' . $arc_ref . '-1.png"></td>
                    </tr>
                    <tr>
                        <td>Batch :</td>
                        <td><b>' . $batch . '</b></td>
                    </tr>
                    <tr>
                        <td>Expiry Date On Pack :</td>
                        <td><div  style="margin-top : 10;"><b>' . $expiry_date . '</b></div></td>
                    </tr>
                    <tr>
                        <td>Ref No. :</td>
                        <td><b>' . $arc_ref . '</b></td>
                        <td align="center">Client:</td>
                    </tr>
                    <tr>
                        <td>Sample Login :</td>
                        <td><b>' . date('d-M-Y', strtotime($sample_receipt)) . '</b></td>
                        <td align="center" rowspan="2"><b>' . $client_name . '</b></td>
                    </tr>
                    <tr>
                        <td>Specification Reference (Client) :</td>
                        <td colspan="1"><b>' . $client_specific_reference_no . '</b></td>
                    </tr>
                    <tr>
                        <td>Method Reference (Client) :</td>
                        <td colspan="2"><b>' . $client_method_reference_no . '</b></td>
                    </tr>
                    <tr>
                        <td>Specification Reference :</td>
                        <td colspan="2"><b>' . $arc_specific_reference_no . '</b></td>
                    </tr>
                    <tr>
                        <td>Method Reference :</td>
                        <td colspan="2"><b>' . $arc_method_reference_no . '</b></td>
                    </tr>
                    
        </table>';
    }

    function index()
    {

    }

    public function print_pdf($id)
    {

        /*   Checks User Permissions   */
        $data['permissions'] = $this->Testing_tracker_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->print_worksheet === '1') {
            $client_data = array();
            $client_test = array();
            $client_reference = array();
            $address = "";
            $CName = "";
            $test = $this->Testing_tracker_model->view_testing($id);


            foreach ($test as $t) {
                $client_test['batch_no'] = $t->batch_no;
                $client_test['expiry_date'] = $t->expiry_date;
                $client_test['cp_name'] = $t->cp_name;
                $client_test['arc_ref'] = $t->arc_ref;
                $client_test['sample_receipt'] = $t->created;

                $activity = $t->arc_ref . " Worksheet printed.  ";
                if ($this->session->userdata('id') != 1) {
                    $comment = array(
                        'table_name' => 'testing_tracker',
                        'record_id' => $t->id,
                        'comment' => "Worksheet printed",
                        'user_id' => $this->session->userdata('id'),
                        'activity' => $activity,
                        'created' => date('Y-m-d H:i:s')
                    );
                    $this->Product_model->enter_comment($comment);
                }
            }
            $client = $this->pdf_model->get_clients($t->c_id);
            $arc_inv_id = $t->id;

//            $data['arc_inv_data'] = $this->Client_specification_model_new->get_arc_inv_data($arc_inv_id);
            $data['arc_inv_data'] = $this->Client_specification_model->get_arc_inv_data($arc_inv_id);
            if ($this->session->userdata('id') != 1) {
                if ($data['arc_inv_data']->allow_ws_print == 1) {
                    $data_update = array('allow_ws_print' => '0', 'is_result' => '0', 'sent_for_review' => '0', 'applied_for_result_approval' => '0', 'result_confirmed' => '0');
                    $this->Testing_tracker_model->print_worksheet_allow($t->id, $data_update);
                } else {
                    redirect('dashboard');
                }
            }
//            echo '<pre>';
//            print_r($data['arc_inv_data']);    
//            echo '</pre>';
            $version = $data['arc_inv_data']->specification_version;

            $reference = $this->pdf_model->get_ref($t->client_product_id, $t->client_id);

            foreach ($reference as $ref) {
                $client_reference['client_specific_reference_no'] = $ref->client_specific_reference_no;
                $client_reference['arc_specific_reference_no'] = $ref->arc_specific_reference_no;
                $client_reference['arc_method_reference_no'] = $ref->arc_method_reference_no;
                $client_reference['client_method_reference_no'] = $ref->client_method_reference_no;
                $client_reference['is_confirm'] = $ref->is_confirm;
            }
            /* added by vipul on 01-01-2023*/
            if (date("Y-m-d") >= "2023-01-01" && $t->created >= date("2023-01-01 00:00:00")) {


                $this->db->select('*');
                $this->db->from('coa_ref_no');
                $this->db->where('record_type', 1);
                $this->db->where('arc_ref_no', "$t->arc_ref");
                $this->db->where('ref_no', $id);
                $reference1 = $this->db->get()->result();
                if (!empty($reference1)) {
                    foreach ($reference1 as $ref1) {
                        $client_reference['client_specific_reference_no'] = $ref1->client_specific_reference_no;
                        $client_reference['arc_specific_reference_no'] = $ref1->arc_specific_reference_no;
                        $client_reference['arc_method_reference_no'] = $ref1->arc_method_reference_no;
                        $client_reference['client_method_reference_no'] = $ref1->client_method_reference_no;
                        $client_data['name'] = $ref1->client_name;
                        $client_data['client_address'] = $ref1->client_address;
                        $address = $ref1->client_address;
                        $CName = $ref1->client_name;

                        $ref->client_specific_reference_no = $ref1->client_specific_reference_no;
                        $ref->arc_specific_reference_no = $ref1->arc_specific_reference_no;
                        $ref->arc_method_reference_no = $ref1->arc_method_reference_no;
                        $ref->client_method_reference_no = $ref1->client_method_reference_no;
                    }
                } else {
                    $c = $client[0];
                    $coa_ref_no = array(
                        'ref_no' => $id,
                        'arc_ref_no' => "$t->arc_ref",
                        'record_type' => 1,
                        'client_specific_reference_no' => $ref->client_specific_reference_no,
                        'arc_specific_reference_no' => $ref->arc_specific_reference_no,
                        'arc_method_reference_no' => $ref->arc_method_reference_no,
                        'client_method_reference_no' => $ref->client_method_reference_no,
                        'client_name' => $c->name,
                        'client_address' => $c->address . '' . $c->address_2 . '<br>' . $c->address_3,
                    );
                    $this->db->insert('coa_ref_no', $coa_ref_no);
                }
            }
            //$method_speci = $this->pdf_model->get_method_specification_master($ref->specification_id);
            //echo "specification..." . $ref->specification_id . " version..." . $version . " arc invetory...." . $arc_inv_id;
//            $method_speci = $this->Client_specification_model_new->get_client_specification($ref->specification_id, $version, $arc_inv_id);
            $method_speci = $this->Client_specification_model->get_client_specification($ref->specification_id, $version, $arc_inv_id);
//            $client = $this->pdf_model->get_clients($t->c_id);

            /* added by vipul on 01-01-2023*/
            if (date("Y-m-d") >= "2023-01-01" && $t->created >= date("2023-01-01 00:00:00")) {
                $c = new  stdClass();
                $c->name = $CName;
                $c->address = $address;
                $c->address_2 = "";
                $c->address_3 = "";
                $client_data['name'] = $CName;
            } else {
                foreach ($client as $c) {
                    $client_data['name'] = $c->name;
                    $client_data['client_address'] = $c->address . '' . $c->address_2 . '<br>' . $c->address_3;
                }
                $address = $c->address . '' . $c->address_2 . '<br>' . $c->address_3;
            }
            // create new PDF document
            $pdf = new pdf_worksheet('P', 'px', 'A4', 'true', 'UTF-8', 'false', 'false', $client_data, $client_test, $client_reference);

            // set document information
            $pdf->SetCreator(PDF_CREATOR);
            $file_name = $this->char_replace($ref->arc_specific_reference_no . '.pdf');
            $pdf->SetTitle($file_name);
            $pdf->SetKeywords('TCPDF, PDF, example, test, guide');

            $pdf->setPrintHeader(true);


            $image_file = 'logo_arc.png';
//            $html = $this->page_header($c->name, $address, $t->cp_name . ' ' . $t->strength . $t->short_name, $t->batch_no, $t->expiry_date, $t->arc_ref, $t->created, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);
            $html = $this->page_header($c->name, $address, $t->cp_name . ' ' . $t->strength . $t->short_name, $t->batch_no, $t->expiry_date, $t->arc_ref, $t->created, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);

            $pdf->SetY(10);

            //$pdf->setHeaderData('', 0, '', $html);
            // set header and footer fonts
            $pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
            $pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

            // set default monospaced font
            $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            $pdf->SetMargins(10, 10, 10);

            $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

            // set auto page breaks
//        $pdf->SetAutoPageBreak(TRUE, 35);
            // set image scale factor
            $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            // set some language-dependent strings (optional)
            if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
                require_once(dirname(__FILE__) . '/lang/eng.php');
                $pdf->setLanguageArray($l);
            }

            $pdf->SetFont('helvetica', '', 10);
            $pdf->setAutoPageBreak(false);
            // add a page
            $pdf->AddPage();

            $html .= '<br><br><table border="1" cellpadding="1">
                <tr nobr="true">
                    <td align="center" width="130"><font size="10"><b>Test</b></font></td>
                    <td align="center" width="221"><font size="10"><b>Specification</b></font></td>
                    <td align="center" width="113"><font size="10"><b>Results</b></font></td>
                    <td align="center" width="113"><font size="10"><b>Equipment</b></font></td>
                    <td align="center" width="101"><font size="10"><b>Analyst Sign/Date</b></font></td>
                </tr></table>';
            $pdf->writeHTML($html, false, false, true, false, '');
            $total_rows = 1;
            foreach ($method_speci as $method) {


                //$method_speci_child = $this->pdf_model->get_method_specification_child_master($ref->specification_id, $method->specification_master_id);
                //echo "<br>" . $ref->specification_id . "...Version..." . $version . "...Tracker Id..." . $arc_inv_id;
//                $method_speci_child = $this->Client_specification_model_new->get_method_speci($method->specification_master_id, $version, $arc_inv_id);
                $method_speci_child = $this->Client_specification_model->get_method_speci($method->specification_master_id, $version, $arc_inv_id);
                $count_child = count($method_speci_child);
                $count_child++;

                $is_new_page = false;
                $html_table = '<table  border="1" cellpadding="2" style="margin:0;padding:0;"><tr nobr="true">';
                if ($count_child >= 1) {
                    $html_table .= '<td width="130" rowspan="' . $count_child . '">' . $method->specification_name . '</td>';
                } else {
                    $html_table .= '<td width="130">' . $method->specification_name . '</td>';
                }


                $html_table .= '<td width="221">' . $method->specification_description . '</td>
                                    <td width="113" align="center"></td>
                                    <td width="113" rowspan="' . $count_child . '" align="center"></td>
                                    <td width="101" rowspan="' . $count_child . '" align="center"></td>
                        </tr>';

                $total_rows++;

                //$pdf->startTransaction();
                //echo "..".$pdf->getPage();
                /* if ($total_rows > 27) {
                  $total_rows = 1;

                  $html .= "</table>";
                  $pdf->writeHTML($html, true, false, true, false, '');

                  $pdf->AddPage();

                  $is_new_page = true;
                  $html = '<table border="1" cellpadding="1">
                  <tr nobr="true">
                  <td align="center" width="113"><font size="10"><b>Test</b></font></td>
                  <td align="center" width="221"><font size="10"><b>Specification</b></font></td>
                  <td align="center" width="113"><font size="10"><b>Results</b></font></td>
                  <td align="center" width="113"><font size="10"><b>Equipment</b></font></td>
                  <td align="center" width="113"><font size="10"><b>Analyst Sign/Date</b></font></td>
                  </tr>';
                  }

                  }

                  if ($total_rows < 20) {

                  }
                  if ($total_rows > 27) {
                  $total_rows = 1;
                  $html .= "</table>";
                  $pdf->writeHTML($html, true, false, true, false, '');
                  $pdf->AddPage();
                  $is_new_page = true;
                  $html = '<table border="1" cellpadding="1">';
                  }
                  $html .= '</table>'; */
                if ($count_child >= 1) {
                    foreach ($method_speci_child as $child) {
                        $html_table .= '<tr>';

                        $html_table .= '<td width="221">' . $child->specification_description . '</td>
                                <td width="113" align="center"></td>
                            </tr>';
                        $total_rows++;
                    }
                }

                $html_table .= "</table>";
                // output the HTML content
                if ($html_table != "") {
                    $pdf->startTransaction();
                    $pdf->writeHTML($html_table, false, false, true, false, '');
                    if ($pdf->getY() >= 283) {
                        $pdf->rollbackTransaction(true);
                        $pdf->AddPage();
                        $pdf->setPage($pdf->getPage());

                        //$html_table_header = $this->page_header($c->name, $address, $t->cp_name . ' ' . $t->strength . $t->short_name, $t->batch_no, $t->expiry_date, $t->arc_ref, $t->created, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);
                        $html_table_header = $this->page_header($c->name, $address, $t->cp_name . ' ' . $t->strength . $t->short_name, $t->batch_no, $t->expiry_date, $t->arc_ref, $t->created, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);

                        $html_table_header .= '<br><br><table border="1" cellpadding="1">
                <tr nobr="true">
                    <td align="center" width="130"><font size="10"><b>Test</b></font></td>
                    <td align="center" width="221"><font size="10"><b>Specification</b></font></td>
                    <td align="center" width="113"><font size="10"><b>Results</b></font></td>
                    <td align="center" width="113"><font size="10"><b>Equipment</b></font></td>
                    <td align="center" width="101"><font size="10"><b>Analyst Sign/Date</b></font></td>
                </tr></table>';
                        $html_table = $html_table_header . $html_table;
                        $pdf->writeHTML($html_table, false, false, true, false, '');
                        $pdf->commitTransaction();
                        $pdf->startTransaction();
                    } else {
                        $pdf->commitTransaction();
                        $pdf->startTransaction();
                    }
                }
            }
            $new_html = '<br /><br /><table border="1" cellpadding="1">';
            $new_html .= '<tr nobr="true">';
            $new_html .= '<td width="130">Additional Notes</td>';
            $new_html .= '<td width="548">' . $t->add_note . ' </td>';
            $new_html .= '</tr>';
            $new_html .= '</table>';
            $pdf->startTransaction();
            $pdf->writeHTML($new_html, false, false, true, false, '');
            $pdf->commitTransaction();

            // reset pointer to the last page
            $pdf->lastPage();
            //Close and output PDF document
            $pdf->Output($file_name, 'I');
        } else {
            $data['arc_product'] = $this->Dashbord->count_arc_product();
            $data['client_product'] = $this->Dashbord->count_client_product();
            $data['testing_tracker'] = $this->Dashbord->count_testing_tracker();
            $data['arc_partners'] = $this->Dashbord->count_arc_partners();
            $data['message'] = array('msg' => 'Sorry, You have no permission to print the worksheet of ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

    public function get_id_from_ref()
    {
        $return = array();
        $arc_ref_no = $this->input->post('arc_ref_no');

//        echo "select * from  arc_inventories where LOWER(arc_ref) = '" . strtolower($arc_ref_no) . "'";
        $query = $this->db->query("select * from  arc_inventories where LOWER(arc_ref) = '" . strtolower($arc_ref_no) . "'");
        if ($query->num_rows() > 0) {
            $row = $query->row();

            $query1 = $this->db->query("select * from  arc_logs where record_id = '" . $row->id . "' and comment = 'Worksheet printed' ");

            if ($query1->num_rows() > 0) {
//                echo "<pre>" . print_r($query1->row()) . "</pre>";
                $row2 = $query1->row();
                $new_date = date("Y-m-d H:i:s", strtotime($row2->created . "+1 sec"));
                $return['status'] = "success";
                $return['id'] = $row->id;
                $return['date'] = date('d-M-Y H:i:s', strtotime($new_date));
            } else {
                $return['status'] = "success";
                $return['id'] = $row->id;
                $return['date'] = "";
            }
        } else {
            $return['status'] = "error";
        }
        echo json_encode($return);
    }

    public function print_pdf_admin($id, $time)
    {

        $time = str_replace("%20", " ", $time);
        $time = date('d-M-Y H:i:s', strtotime($time));

        /*   Checks User Permissions   */
        $data['permissions'] = $this->Testing_tracker_model->get_permissions($this->session->userdata('id'));

        $module_alias = $data['permissions']->module_alias;
        if ($this->session->userdata('id') == 1) {
            $client_data = array();
            $client_test = array();
            $client_reference = array();
            $address = "";
            $CName = "";
            $test = $this->Testing_tracker_model->view_testing($id);


            foreach ($test as $t) {
                $client_test['batch_no'] = $t->batch_no;
                $client_test['expiry_date'] = $t->expiry_date;
                $client_test['cp_name'] = $t->cp_name;
                $client_test['arc_ref'] = $t->arc_ref;
                $client_test['sample_receipt'] = $t->created;

                $activity = $t->arc_ref . " Worksheet printed.  ";
                if ($this->session->userdata('id') != 1) {
                    $comment = array(
                        'table_name' => 'testing_tracker',
                        'record_id' => $t->id,
                        'comment' => "Worksheet printed",
                        'user_id' => $this->session->userdata('id'),
                        'activity' => $activity,
                        'created' => date('Y-m-d H:i:s')
                    );
//                    $this->Product_model->enter_comment($comment);
                }
            }
            $client = $this->pdf_model->get_clients($t->c_id);
            $arc_inv_id = $t->id;

//            $data['arc_inv_data'] = $this->Client_specification_model_new_pdf->get_arc_inv_data($arc_inv_id);
            $data['arc_inv_data'] = $this->Client_specification_model->get_arc_inv_data($arc_inv_id);
            if ($this->session->userdata('id') != 1) {
                if ($data['arc_inv_data']->allow_ws_print == 1) {
                    $data_update = array('allow_ws_print' => '0', 'is_result' => '0', 'sent_for_review' => '0', 'applied_for_result_approval' => '0', 'result_confirmed' => '0');
                    $this->Testing_tracker_model->print_worksheet_allow($t->id, $data_update);
                } else {
                    redirect('dashboard');
                }
            }
//            echo '<pre>';
//            print_r($data['arc_inv_data']);    
//            echo '</pre>';
            $version = $data['arc_inv_data']->specification_version;


            $this->db->select('csv.*');
            $this->db->from('client_specification_versions csv');
            $this->db->join('client_specification_master csm', 'csm.specification_id = csv.client_specification_id');
            $this->db->join('client_products cp', 'cp.id   = csm.product_id');
            $this->db->where('cp.id', $t->client_product_id);
            $this->db->where('csv.id', $t->version);
            $this->db->limit(1);
            $old_reference = $this->db->get()->row();
            $reference = $this->pdf_model->get_ref($t->client_product_id, $t->client_id);
            $ref = $reference[0];
            
            
            if (empty($old_reference)) {
                $client_reference['client_specific_reference_no'] = $ref->client_specific_reference_no;
                $client_reference['arc_specific_reference_no'] = $ref->arc_specific_reference_no;
                $client_reference['arc_method_reference_no'] = $ref->arc_method_reference_no;
                $client_reference['client_method_reference_no'] = $ref->client_method_reference_no;
                $client_reference['is_confirm'] = $ref->is_confirm;

                /* added by vipul on 01-01-2023*/
                if (date("Y-m-d") >= "2023-01-01" && $t->created >= date("2023-01-01 00:00:00")) {


                    
                    $this->db->select('*');
                    $this->db->from('coa_ref_no');
                    $this->db->where('record_type', 1);
                    $this->db->where('arc_ref_no', "$t->arc_ref");
                    $this->db->where('ref_no', $id);
                    $reference1 = $this->db->get()->result();

                    if ($reference1) {

                        foreach ($reference1 as $ref1) {
                            $client_reference['client_specific_reference_no'] = $ref1->client_specific_reference_no;
                            $client_reference['arc_specific_reference_no'] = $ref1->arc_specific_reference_no;
                            $client_reference['arc_method_reference_no'] = $ref1->arc_method_reference_no;
                            $client_reference['client_method_reference_no'] = $ref1->client_method_reference_no;
                            $client_data['name'] = $ref1->client_name;
                            $client_data['client_address'] = $ref1->client_address;
                            $address = $ref1->client_address;
                            $CName = $ref1->client_name;

                            $ref->client_specific_reference_no = $ref1->client_specific_reference_no;
                            $ref->arc_specific_reference_no = $ref1->arc_specific_reference_no;
                            $ref->arc_method_reference_no = $ref1->arc_method_reference_no;
                            $ref->client_method_reference_no = $ref1->client_method_reference_no;
                        }
                    } else {
                        $c = $client[0];
                        $coa_ref_no = array(
                            'ref_no' => $id,
                            'arc_ref_no' => "$t->arc_ref",
                            'record_type' => 1,
                            'client_specific_reference_no' => $ref->client_specific_reference_no,
                            'arc_specific_reference_no' => $ref->arc_specific_reference_no,
                            'arc_method_reference_no' => $ref->arc_method_reference_no,
                            'client_method_reference_no' => $ref->client_method_reference_no,
                            'client_name' => $c->name,
                            'client_address' => $c->address . '' . $c->address_2 . '<br>' . $c->address_3,
                        );
                        $this->db->insert('coa_ref_no', $coa_ref_no);
                    }
                }
            } else {
                if ($old_reference->old_client_specific_reference_no == "") {
                    $client_reference['client_specific_reference_no'] = $ref->client_specific_reference_no;
                    $client_reference['arc_specific_reference_no'] = $ref->arc_specific_reference_no;
                    $client_reference['arc_method_reference_no'] = $ref->arc_method_reference_no;
                    $client_reference['client_method_reference_no'] = $ref->client_method_reference_no;
                    $client_reference['is_confirm'] = $ref->is_confirm;
                } else {
                    $client_reference['client_specific_reference_no'] = $old_reference->old_client_specific_reference_no;
                    $client_reference['arc_specific_reference_no'] = $old_reference->old_arc_specific_reference_no;
                    $client_reference['arc_method_reference_no'] = $old_reference->old_arc_method_reference_no;
                    $client_reference['client_method_reference_no'] = $old_reference->old_client_method_reference_no;

                    $ref->client_specific_reference_no = $old_reference->old_client_specific_reference_no;
                    $ref->arc_specific_reference_no = $old_reference->old_arc_specific_reference_no;
                    $ref->arc_method_reference_no = $old_reference->old_arc_method_reference_no;
                    $ref->client_method_reference_no = $old_reference->old_client_method_reference_no;

                    $client_reference['is_confirm'] = $ref->is_confirm;
                }
            }

/* added by vipul on 01-01-2023*/
                if (date("Y-m-d") >= "2023-01-01" && $t->created >= date("2023-01-01 00:00:00")) {


                    
                    $this->db->select('*');
                    $this->db->from('coa_ref_no');
                    $this->db->where('record_type', 1);
                    $this->db->where('arc_ref_no', "$t->arc_ref");
                    $this->db->where('ref_no', $id);
                    $reference1 = $this->db->get()->result();

                    if ($reference1) {

                        foreach ($reference1 as $ref1) {
                            $client_reference['client_specific_reference_no'] = $ref1->client_specific_reference_no;
                            $client_reference['arc_specific_reference_no'] = $ref1->arc_specific_reference_no;
                            $client_reference['arc_method_reference_no'] = $ref1->arc_method_reference_no;
                            $client_reference['client_method_reference_no'] = $ref1->client_method_reference_no;
                            $client_data['name'] = $ref1->client_name;
                            $client_data['client_address'] = $ref1->client_address;
                            $address = $ref1->client_address;
                            $CName = $ref1->client_name;

                            $ref->client_specific_reference_no = $ref1->client_specific_reference_no;
                            $ref->arc_specific_reference_no = $ref1->arc_specific_reference_no;
                            $ref->arc_method_reference_no = $ref1->arc_method_reference_no;
                            $ref->client_method_reference_no = $ref1->client_method_reference_no;
                        }
                    } else {
                        $c = $client[0];
                        $coa_ref_no = array(
                            'ref_no' => $id,
                            'arc_ref_no' => "$t->arc_ref",
                            'record_type' => 1,
                            'client_specific_reference_no' => $ref->client_specific_reference_no,
                            'arc_specific_reference_no' => $ref->arc_specific_reference_no,
                            'arc_method_reference_no' => $ref->arc_method_reference_no,
                            'client_method_reference_no' => $ref->client_method_reference_no,
                            'client_name' => $c->name,
                            'client_address' => $c->address . '' . $c->address_2 . '<br>' . $c->address_3,
                        );
                        $this->db->insert('coa_ref_no', $coa_ref_no);
                    }
                }
            /* foreach ($reference as $ref) {
              $client_reference['client_specific_reference_no'] = $ref->client_specific_reference_no;
              $client_reference['arc_specific_reference_no'] = $ref->arc_specific_reference_no;
              $client_reference['arc_method_reference_no'] = $ref->arc_method_reference_no;
              $client_reference['client_method_reference_no'] = $ref->client_method_reference_no;
              $client_reference['is_confirm'] = $ref->is_confirm;
              } */
            //$method_speci = $this->pdf_model->get_method_specification_master($ref->specification_id);
            //echo "specification..." . $ref->specification_id . " version..." . $version . " arc invetory...." . $arc_inv_id;
//            echo "<br>" . $ref->specification_id . "...Version..." . $version . "...Tracker Id..." . $arc_inv_id;
//            $method_speci = $this->Client_specification_model_new_pdf->get_client_specification_new($ref->specification_id, $version, $arc_inv_id);
            $method_speci = $this->Client_specification_model->get_client_specification($ref->specification_id, $version, $arc_inv_id);

            /* added by vipul on 01-01-2023*/
            if (date("Y-m-d") >= "2023-01-01" && $t->created >= date("2023-01-01 00:00:00")) {
                $c = new  stdClass();
                $c->name = $CName;
                $c->address = $address;
                $c->address_2 = "";
                $c->address_3 = "";
                $client_data['name'] = $CName;
                $client_data['client_address'] = $address;
            } else {
                foreach ($client as $c) {

                    $client_data['name'] = $c->name;
                    $client_data['client_address'] = $c->address . '' . $c->address_2 . '<br>' . $c->address_3;
                }
                $address = $c->address . '' . $c->address_2 . '<br>' . $c->address_3;
            }
            if($CName == ""){
                foreach ($client as $c) {

                    $client_data['name'] = $c->name;
                    $client_data['client_address'] = $c->address . '' . $c->address_2 . '<br>' . $c->address_3;
                }
                $address = $c->address . '' . $c->address_2 . '<br>' . $c->address_3;
            }
            // create new PDF document
            $time = str_replace('%', ' ', $time);
            $pdf = new pdf_worksheet('P', 'px', 'A4', 'true', 'UTF-8', 'false', 'false', $client_data, $client_test, $client_reference, 1, $time);

            // set document information
            $pdf->SetCreator(PDF_CREATOR);
            $file_name = $this->char_replace($t->arc_ref . '.pdf');
            $pdf->SetTitle($file_name);
            $pdf->SetKeywords('TCPDF, PDF, example, test, guide');

            $pdf->setPrintHeader(true);

            $image_file = 'logo_arc.png';
//            $html = $this->page_header($c->name, $address, $t->cp_name . ' ' . $t->strength . $t->short_name, $t->batch_no, $t->expiry_date, $t->arc_ref, $t->created, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);
            $html = $this->page_header($c->name, $address, $t->cp_name . ' ' . $t->strength . $t->short_name, $t->batch_no, $t->expiry_date, $t->arc_ref, $t->created, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);

            $pdf->SetY(10);

            //$pdf->setHeaderData('', 0, '', $html);
            // set header and footer fonts
            $pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
            $pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

            // set default monospaced font
            $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            $pdf->SetMargins(10, 10, 10);

            $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

            // set auto page breaks
//        $pdf->SetAutoPageBreak(TRUE, 35);
            // set image scale factor
            $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            // set some language-dependent strings (optional)
            if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
                require_once(dirname(__FILE__) . '/lang/eng.php');
                $pdf->setLanguageArray($l);
            }

            $pdf->SetFont('helvetica', '', 10);
            $pdf->setAutoPageBreak(false);
            // add a page
            $pdf->AddPage();

            $html .= '<br><br><table border="1" cellpadding="1">
                <tr nobr="true">
                    <td align="center" width="130"><font size="10"><b>Test</b></font></td>
                    <td align="center" width="221"><font size="10"><b>Specification</b></font></td>
                    <td align="center" width="113"><font size="10"><b>Results</b></font></td>
                    <td align="center" width="113"><font size="10"><b>Equipment</b></font></td>
                    <td align="center" width="101"><font size="10"><b>Analyst Sign/Date</b></font></td>
                </tr></table>';
            $pdf->writeHTML($html, false, false, true, false, '');
            $total_rows = 1;
            foreach ($method_speci as $method) {


                //$method_speci_child = $this->pdf_model->get_method_specification_child_master($ref->specification_id, $method->specification_master_id);
//                echo "<br>" . $ref->specification_id . "...Version..." . $version . "...Tracker Id..." . $arc_inv_id;
//                $method_speci_child = $this->Client_specification_model_new_pdf->get_method_speci_new($method->specification_master_id, $version, $arc_inv_id);
                $method_speci_child = $this->Client_specification_model->get_method_speci($method->specification_master_id, $version, $arc_inv_id);
                $count_child = count($method_speci_child);
                $count_child++;

                $is_new_page = false;
                $html_table = '<table  border="1" cellpadding="2" style="margin:0;padding:0;"><tr nobr="true">';
                if ($count_child >= 1) {
                    $html_table .= '<td width="130" rowspan="' . $count_child . '">' . $method->specification_name . '</td>';
                } else {
                    $html_table .= '<td width="130">' . $method->specification_name . '</td>';
                }


                $html_table .= '<td width="221">' . $method->specification_description . '</td>
                                    <td width="113" align="center"></td>
                                    <td width="113" rowspan="' . $count_child . '" align="center"></td>
                                    <td width="101" rowspan="' . $count_child . '" align="center"></td>
                        </tr>';

                $total_rows++;

                //$pdf->startTransaction();
                //echo "..".$pdf->getPage();
                /* if ($total_rows > 27) {
                  $total_rows = 1;

                  $html .= "</table>";
                  $pdf->writeHTML($html, true, false, true, false, '');

                  $pdf->AddPage();

                  $is_new_page = true;
                  $html = '<table border="1" cellpadding="1">
                  <tr nobr="true">
                  <td align="center" width="113"><font size="10"><b>Test</b></font></td>
                  <td align="center" width="221"><font size="10"><b>Specification</b></font></td>
                  <td align="center" width="113"><font size="10"><b>Results</b></font></td>
                  <td align="center" width="113"><font size="10"><b>Equipment</b></font></td>
                  <td align="center" width="113"><font size="10"><b>Analyst Sign/Date</b></font></td>
                  </tr>';
                  }

                  }

                  if ($total_rows < 20) {

                  }
                  if ($total_rows > 27) {
                  $total_rows = 1;
                  $html .= "</table>";
                  $pdf->writeHTML($html, true, false, true, false, '');
                  $pdf->AddPage();
                  $is_new_page = true;
                  $html = '<table border="1" cellpadding="1">';
                  }
                  $html .= '</table>'; */
                if ($count_child >= 1) {
                    foreach ($method_speci_child as $child) {
                        $html_table .= '<tr>';

                        $html_table .= '<td width="221">' . $child->specification_description . '</td>
                                <td width="113" align="center"></td>
                            </tr>';
                        $total_rows++;
                    }
                }

                $html_table .= "</table>";
                // output the HTML content
                if ($html_table != "") {
                    $pdf->startTransaction();
                    $pdf->writeHTML($html_table, false, false, true, false, '');
                    if ($pdf->getY() >= 283) {
                        $pdf->rollbackTransaction(true);
                        $pdf->AddPage();
                        $pdf->setPage($pdf->getPage());

                        //$html_table_header = $this->page_header($c->name, $address, $t->cp_name . ' ' . $t->strength . $t->short_name, $t->batch_no, $t->expiry_date, $t->arc_ref, $t->created, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);
                        $html_table_header = $this->page_header($c->name, $address, $t->cp_name . ' ' . $t->strength . $t->short_name, $t->batch_no, $t->expiry_date, $t->arc_ref, $t->created, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);

                        $html_table_header .= '<br><br><table border="1" cellpadding="1">
                <tr nobr="true">
                    <td align="center" width="130"><font size="10"><b>Test</b></font></td>
                    <td align="center" width="221"><font size="10"><b>Specification</b></font></td>
                    <td align="center" width="113"><font size="10"><b>Results</b></font></td>
                    <td align="center" width="113"><font size="10"><b>Equipment</b></font></td>
                    <td align="center" width="101"><font size="10"><b>Analyst Sign/Date</b></font></td>
                </tr></table>';
                        $html_table = $html_table_header . $html_table;
                        $pdf->writeHTML($html_table, false, false, true, false, '');
                        $pdf->commitTransaction();
                        $pdf->startTransaction();
                    } else {
                        $pdf->commitTransaction();
                        $pdf->startTransaction();
                    }
                }
            }
            $new_html = '<br /><br /><table border="1" cellpadding="1">';
            $new_html .= '<tr nobr="true">';
            $new_html .= '<td width="130">Additional Notes</td>';
            $new_html .= '<td width="548">' . $t->add_note . ' </td>';
            $new_html .= '</tr>';
            $new_html .= '</table>';
            $pdf->startTransaction();
            $pdf->writeHTML($new_html, false, false, true, false, '');
            $pdf->commitTransaction();

            // reset pointer to the last page
            $pdf->lastPage();
            //Close and output PDF document
            $pdf->Output($file_name, 'D');

        } else {
            $data['arc_product'] = $this->Dashbord->count_arc_product();
            $data['client_product'] = $this->Dashbord->count_client_product();
            $data['testing_tracker'] = $this->Dashbord->count_testing_tracker();
            $data['arc_partners'] = $this->Dashbord->count_arc_partners();
            $data['message'] = array('msg' => 'Sorry, You have no permission to print the worksheet of ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

}

?>