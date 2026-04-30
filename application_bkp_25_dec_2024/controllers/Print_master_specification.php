<?php

class print_master_specification extends CI_Controller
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

    function page_header($client_name, $client_address, $product_nm, $client_specific_reference_no, $arc_specific_reference_no, $arc_method_reference_no, $client_method_reference_no, $pdf)
    {
        //$barcodeobj = $pdf->write1DBarcode('111', 'CODE11');
        $filename = ""; //"barcode-img/" . $arc_ref . "-1.png";

        if (!file_exists($filename)) {
            //$this->barcode->barcode_print("barcode-img/" . $arc_ref . "-1.png", $arc_ref, 40, "Horizontal", "Code39", false);
        }

        return '<table border="1" cellpadding="2" margin-top:-30px;>
                    <tr>
                        <th align="center" colspan="3" bgcolor="#f5f5f5"><font size="12"><b>Master Spec.</b></font></th>
                    </tr>
                    <tr>
                        <td width="130">Product :</td>
                        <td width="348"><b>' . $product_nm . '</b></td>                        
                        <td width="195" style="padding-top:20px;text-align:center;" rowspan="3" cellpadding="5"><div style="line-height:7px;">&nbsp;</div></td>
                    </tr>
                    <tr>
                        <td>Batch :</td>
                        <td><b></b></td>
                    </tr>
                    <tr>
                        <td>Expiry Date On Pack :</td>
                        <td><div  style="margin-top : 10;"><b></b></div></td>
                    </tr>
                    <tr>
                        <td>Ref No. :</td>
                        <td><b></b></td>
                        <td align="center">Client:</td>
                    </tr>
                    <tr>
                        <td>Sample Receipt :</td>
                        <td><b></b></td>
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
        $data['permissions'] = $this->Client_specification_model->get_permissions($this->session->userdata('id'));

        $client_specification_master = $this->db->query("SELECT * FROM client_specification_master where specification_id = $id");
        foreach ($client_specification_master->result() as $index => $speci) {
            $last_updated = $this->db->query("SELECT * FROM arc_logs WHERE table_name LIKE 'client_specification' AND record_id IN($id) AND COMMENT LIKE '%Approved%' AND activity LIKE '%approved%' AND id IN( SELECT MAX(id) FROM arc_logs GROUP BY record_id )");
            foreach ($last_updated->result() as $index1 => $updated) {
//                echo "<br />" . $updated->record_id . "...." . $updated->created;

                $update_speci = array(
                    'updated' => $updated->created
                );
//                    echo ($index + 1) . "...$speci->specification_id....<pre>" . print_r($update_speci, true) . "</pre>";
                $this->db->where('specification_id', $speci->specification_id);
                $this->db->update('client_specification_master', $update_speci);
            }
        }



        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->print_master_worksheet === '1') {
            $client_data = array();
            $client_test = array();
            $client_reference = array();

            $client_test['batch_no'] = '';
            $client_test['expiry_date'] = '';
            $client_test['cp_name'] = '';
            $client_test['arc_ref'] = '';
            $client_test['sample_receipt'] = '';

            $reference = $this->pdf_model->get_all_data($id);
            foreach ($reference as $ref) {
                //print_r($ref);
                $client_reference['client_specific_reference_no'] = $ref->client_specific_reference_no;
                $client_reference['arc_specific_reference_no'] = $ref->arc_specific_reference_no;
                $client_reference['arc_method_reference_no'] = $ref->arc_method_reference_no;
                $client_reference['client_method_reference_no'] = $ref->client_method_reference_no;
                $client_reference['is_confirm'] = $ref->is_confirm;
                $client_reference['updated'] = $ref->updated;
            }

            //$method_speci = $this->pdf_model->get_method_specification_master($ref->specification_id);
            //echo "specification..." . $ref->specification_id . " version..." . $version . " arc invetory...." . $arc_inv_id;
            $method_speci = $this->Client_specification_model->edit_get_client_specification($ref->specification_id);
            $client = $this->pdf_model->get_clients($ref->client_id);

            foreach ($client as $c) {

                $client_data['name'] = $c->name;
                $client_data['client_address'] = $c->address . '' . $c->address_2 . '<br>' . $c->address_3;
            }
            $address = $c->address . '' . $c->address_2 . '<br>' . $c->address_3;

            // create new PDF document
            //$pdf = new pdf_coa('P', 'cm', 'A4', 'true', 'UTF-8', 'false', 'false', $client_data, $client_test, $client_reference);
            $pdf = new pdf_master_specification('P', 'px', 'A4', 'true', 'UTF-8', 'false', 'false', $client_data, $client_test, $client_reference);
            // set document information
            $pdf->SetCreator(PDF_CREATOR);
            $file_name = $this->char_replace($ref->arc_specific_reference_no . '.pdf');
            $pdf->SetTitle($file_name);
            $pdf->SetKeywords('TCPDF, PDF, example, test, guide');

            $pdf->setPrintHeader(true);

            $p_name = $ref->cp_name . ' ' . $ref->strength . $ref->short_name;
            $image_file = 'logo_arc.png';
            //$html = $this->page_header($c->name, $address, $t->cp_name . ' ' . $t->strength . $t->short_name, $t->batch_no, $t->expiry_date, $t->arc_ref, $t->created, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);
            //$html = $this->page_header($c->name, $address, $t->cp_name, $t->batch_no, $t->expiry_date, $t->arc_ref, $t->created, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);
            $html = $this->page_header($c->name, $address, $p_name, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);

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
                $method_speci_child = $this->Client_specification_model->edit_get_method_speci($method->specification_master_id, $method->specification_id);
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
                        $p_name = $ref->cp_name . ' ' . $ref->strength . $ref->short_name;
                        //$html_table_header = $this->page_header($c->name, $address, $t->cp_name . ' ' . $t->strength . $t->short_name, $t->batch_no, $t->expiry_date, $t->arc_ref, $t->created, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);
                        $html_table_header = $this->page_header($c->name, $address, $p_name, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);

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


            // reset pointer to the last page
            $pdf->lastPage();
            //Close and output PDF document
            $pdf->IncludeJS("print();");
            $pdf->Output($file_name, 'I');
        } else {
            $data['arc_product'] = $this->Dashbord->count_arc_product();
            $data['client_product'] = $this->Dashbord->count_client_product();
            $data['testing_tracker'] = $this->Dashbord->count_testing_tracker();
            $data['arc_partners'] = $this->Dashbord->count_arc_partners();
            $data['message'] = array('msg' => 'Sorry, You have no permission to print the master specification of ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

}

?>