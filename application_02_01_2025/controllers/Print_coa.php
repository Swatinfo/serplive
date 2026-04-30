<?php

class print_coa extends CI_Controller
{

    function __construct()
    {
        parent::__construct();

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

    function page_header($client_name, $client_address, $product_nm, $batch, $expiry_date, $arc_ref, $sample_reciept, $client_specific_reference_no, $arc_specific_reference_no, $arc_method_reference_no, $client_method_reference_no, $pdf)
    {
        $barcodeobj = $pdf->write1DBarcode('111', 'CODE11');
        $filename = "barcode-img/" . $arc_ref . "-1.png";

        if (!file_exists($filename)) {
            $this->barcode->barcode_print("barcode-img/" . $arc_ref . "-1.png", $arc_ref, 40, "Horizontal", "Code39", false);
        }
        return '<table border="1" cellpadding="2">
                    <tr>
                        <th align="center" colspan="3" bgcolor="#f5f5f5"><font size="12"><b>Certificate Of Analysis</b></font></th>
                    </tr>
                    <tr>
                        <td width="130">Product :</td>
                        <td width="348"><b>' . $product_nm . '</b></td>
                        <td width="195" style="padding-top:20px;text-align:center;" rowspan="3" cellpadding="5"><div style="line-height:7px;">&nbsp;</div><img style="padding-top:10px; width:200px;height:35px;" alt="testing" src="' . site_url() . 'barcode-img/' . $arc_ref . '-1.png"></td>
                    </tr>
                    <tr>
                        <td>Batch :</td>
                        <td><b><font size="9.5">' . $batch . '</font></b></td>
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
                        <td><b>' . date('d-M-Y', strtotime($sample_reciept)) . '</b></td>
                        <td align="center" rowspan="2"><b>' . $client_name . '</b></td>
                    </tr>
                    <tr>
                        <td>Specification Reference (Client) :</td>
                        <td><b>' . $client_specific_reference_no . '</b></td>
                        
                    </tr>
                     <tr>
                        <td>Method Reference (Client) :</td>
                        <td><b>' . $client_method_reference_no . '</b></td>
                            <td align="center" rowspan="3">' . $client_address . '</td>
                    </tr>
                    <tr>
                        <td>Specification Reference :</td>
                        <td><b>' . $arc_specific_reference_no . '</b></td>
                    </tr>
                    <tr>
                        <td>Method Reference :</td>
                        <td><b>' . $arc_method_reference_no . '</b></td>
                    </tr>
                   
        </table>';
    }

    function index()
    {

    }


    public function print_pdf($id)
    {
        //error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT);
        /*   Checks User Permissions   */
        $data['permissions'] = $this->Testing_tracker_model->get_permissions($this->session->userdata('id'));
        $module_alias = $data['permissions']->module_alias;
        if ($data['permissions']->print_coa === '1') {
            $client_data = array();
            $client_test = array();
            $client_reference = array();
            $address = "";
            $CName = "";
            $test = $this->Testing_tracker_model->view_testing($id);
//            echo "came here";
            foreach ($test as $t) {
                $client_test['batch_no'] = $t->batch_no;
                $client_test['expiry_date'] = $t->expiry_date;
                $client_test['cp_name'] = $t->cp_name;
                $client_test['arc_ref'] = $t->arc_ref;
                $client_test['sample_reciept'] = $t->date;


                $activity = $t->arc_ref . " COA printed.  ";

                $comment = array(
                    'table_name' => 'testing_tracker',
                    'record_id' => $t->id,
                    'comment' => " COA printed",
                    'user_id' => $this->session->userdata('id'),
                    'activity' => $activity,
                    'created' => date('Y-m-d H:i:s')
                );
//                echo $this->session->userdata('id');
                if ($this->session->userdata('id') != 1) {

                    $this->Product_model->enter_comment($comment);
                }
            }
            $coa_comments = $t->comment;
            $arc_inv_id = $t->id;
            $data['arc_inv_data'] = $this->Client_specification_model->get_arc_inv_data($arc_inv_id);

            $version = $data['arc_inv_data']->specification_version;

            $reference = $this->pdf_model->get_ref($t->client_product_id, $t->client_id);


            foreach ($reference as $ref) {
                $client_reference['client_specific_reference_no'] = $ref->client_specific_reference_no;
                $client_reference['arc_specific_reference_no'] = $ref->arc_specific_reference_no;
                $client_reference['arc_method_reference_no'] = $ref->arc_method_reference_no;
                $client_reference['client_method_reference_no'] = $ref->client_method_reference_no;
                $client_reference['is_confirm'] = $ref->is_confirm;
            }

            $isOldVersion = 0;
//        if ($this->session->userdata('is_sys_admin') == 1) {
            $latestVersions = $this->Client_specification_model->max_version($ref->specification_id);
            if (!empty($latestVersions)) {
                $latestVersions = $latestVersions[0];
//                echo "<pre>" . print_r($latestVersions,true) . "</pre>";
//                echo "....".$version."...".$latestVersions->version."...";
                if ($version < $latestVersions->version) {
                    $isOldVersion = 1;
                }
            }
            if ($this->session->userdata('id') == 1) {
                if ($isOldVersion == 1) {
                    $latestVersionsData = $this->Client_specification_model->get_old_version($ref->specification_id, $version);
//                    echo "<pre>" . print_r($latestVersionsData, true) . "</pre>";
                    if (!empty($latestVersionsData)) {
//                        echo "...<pre>" . print_r($latestVersionsData, true) . "</pre>";
                        $client_reference['client_specific_reference_no'] = $latestVersionsData->old_client_specific_reference_no;
                        $client_reference['arc_specific_reference_no'] = $latestVersionsData->old_arc_specific_reference_no;
                        $client_reference['arc_method_reference_no'] = $latestVersionsData->old_arc_method_reference_no;
                        $client_reference['client_method_reference_no'] = $latestVersionsData->old_client_method_reference_no;

                        $ref->client_specific_reference_no = $latestVersionsData->old_client_specific_reference_no;
                        $ref->arc_specific_reference_no = $latestVersionsData->old_arc_specific_reference_no;
                        $ref->arc_method_reference_no = $latestVersionsData->old_arc_method_reference_no;
                        $ref->client_method_reference_no = $latestVersionsData->old_client_method_reference_no;

                    }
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
            }
//            echo "came here";
//            echo "<br />" . $t->client_product_id . "....Version..." . $version;
            if ($t->client_product_id == 55 || $t->client_product_id == 56) {

//                echo "<br />came here 2....";
                if ($version == 5) {
//                    echo "<br />came here 3....";
//                if ($this->session->userdata('is_sys_admin') == 1) {
                    $latestVersionsData = $this->Client_specification_model->get_old_version($ref->specification_id, 5);
//                    echo "<pre>" . print_r($latestVersionsData, true) . "</pre>";
                    if (!empty($latestVersionsData)) {
//                        echo "...<pre>" . print_r($latestVersionsData, true) . "</pre>";
                        $client_reference['client_specific_reference_no'] = $latestVersionsData->old_client_specific_reference_no;
                        $client_reference['arc_specific_reference_no'] = $latestVersionsData->old_arc_specific_reference_no;
                        $client_reference['arc_method_reference_no'] = $latestVersionsData->old_arc_method_reference_no;
                        $client_reference['client_method_reference_no'] = $latestVersionsData->old_client_method_reference_no;

                        $ref->client_specific_reference_no = $latestVersionsData->old_client_specific_reference_no;
                        $ref->arc_specific_reference_no = $latestVersionsData->old_arc_specific_reference_no;
                        $ref->arc_method_reference_no = $latestVersionsData->old_arc_method_reference_no;
                        $ref->client_method_reference_no = $latestVersionsData->old_client_method_reference_no;

                    }
                }
            }
//                    echo "<pre>" . print_r($client_reference, true) . "</pre>";
//                    echo "<pre>" . print_r($ref, true) . "</pre>";


//            print_r($reference);
            //$method_speci = $this->pdf_model->get_method_specification_master($ref->specification_id);
//            echo "specification..." . $ref->specification_id . " version..." . $version . " arc invetory...." . $arc_inv_id;

            $method_speci = array();
            if ($this->session->userdata('is_sys_admin') == 1) {
//            echo "came here <br />";
                $method_speci = $this->Client_specification_model->get_client_specification($ref->specification_id, $version, $arc_inv_id, $isOldVersion, 0);
            } else {
                $method_speci = $this->Client_specification_model->get_client_specification($ref->specification_id, $version, $arc_inv_id, $isOldVersion, 0);
            }
//            $method_speci = $this->Client_specification_model->get_client_specification($ref->specification_id, $version, $arc_inv_id);

            $client = $this->pdf_model->get_clients($t->c_id);
            $client_prod = $this->Client_products_model->view_client_products($data['arc_inv_data']->client_product_id);
            /* added by vipul on 01-01-2023*/
            if (date("Y-m-d") >= "2023-01-01" && $t->created >= date("2023-01-01 00:00:00")) {
                $c = new  stdClass();
                $c->name = $CName;
                $c->address = $address;
                $c->address_2 = "";
                $c->address_3 = "";
                $client_data['name'] = $CName;
                foreach ($client as $cl) {
                    $c->client_code = $cl->client_code;
                }
            } else {
                foreach ($client as $c) {
                    $client_data['name'] = $c->name;
                    $client_data['client_address'] = $c->address . '' . $c->address_2 . '<br>' . $c->address_3;
                }
                $address = $c->address . '' . $c->address_2 . '<br>' . $c->address_3;
            }

            // create new PDF document
            $pdf = new pdf_coa('P', 'cm', 'A4', 'true', 'UTF-8', 'false', 'false', $client_data, $client_test, $client_reference);

//            print_r($data['arc_inv_data']->arc_ref);
            // set document information
            $pdf->SetCreator(PDF_CREATOR);

            $file_name = $this->char_replace($data['arc_inv_data']->arc_ref . "_" . $c->client_code . "_" . $client_prod[0]->product_code . "_" . $data['arc_inv_data']->batch_no . ".pdf");
            $pdf->SetTitle($file_name);
            $pdf->SetKeywords('TCPDF, PDF, example, test, guide');


            // set default monospaced font
            $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
            $pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
            $pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
            // set margins
            $pdf->SetMargins(10, 115, 10);
            $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);

            $pdf->SetFooterMargin(100);
            $pdf->setPrintHeader(true);
            //$html = $pdf->Header();
            $image_file = 'logo_arc.png';
            $code = $t->arc_ref;
            //$html = $this->page_header($c->name, $address, $t->cp_name . ' ' . $t->strength . $t->short_name, $t->batch_no, $t->expiry_date, $t->arc_ref, $t->created, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);
            $html = $this->page_header($c->name, $address, $t->cp_name . ' ' . $t->strength . $t->short_name, $t->batch_no, $t->expiry_date, $t->arc_ref, $t->date, $ref->client_specific_reference_no, $ref->arc_specific_reference_no, $ref->arc_method_reference_no, $ref->client_method_reference_no, $pdf);

            $pdf->setHeaderData($image_file, 40, '', $html);
            $pdf->setHeaderTemplateAutoreset(true);
            // set header and footer fonts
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
//            $pdf->SetY(110);
            $pdf->SetY(115);
            $html = '<table border="1" cellpadding="1" ><tr nobr="true"><td align="center" width="130"><font size="10"><b>Test</b></font></td><td align="center" width="348"><font size="10"><b>Specification</b></font></td><td align="center" width="200"><font size="10"><b>Results</b></font></td></tr></table>';
            $pdf->writeHTML($html, false, false, true, false, '');
            /* $yy = $pdf->GetY();
              $pdf->writeHTML($yy, true, false, true, false, ''); */

            $total_rows = 1;

            foreach ($method_speci as $method) { /// master level data
                //$html_table = '';
                //$method_speci_child = $this->pdf_model->get_method_specification_child_master($ref->specification_id, $method->specification_master_id);
                //echo "<br>" . $ref->specification_id . "...Version..." . $version . "...Tracker Id..." . $arc_inv_id;


                $method_speci_child = array();
                if ($this->session->userdata('is_sys_admin') == 1) {
                    $method_speci_child = $this->Client_specification_model->get_method_speci($method->specification_master_id, $version, $arc_inv_id, $isOldVersion, 0);
                } else {
                    /* commented by vipul on 24-02-2020 */
                    $method_speci_child = $this->Client_specification_model->get_method_speci($method->specification_master_id, $version, $arc_inv_id, $isOldVersion, 0);
                }
//                $method_speci_child = $this->Client_specification_model->get_method_speci($method->specification_master_id, $version, $arc_inv_id);

                $count_child = count($method_speci_child);
                $count_child++;

                $is_new_page = false;
                $html_table = '<table  border="1" cellpadding="2" style="margin:0;padding:0;"><tr nobr="true">';
                if ($count_child >= 1) {
                    $html_table .= '<td width="130" rowspan="' . $count_child . '">' . $method->specification_name . '</td>';
                } else {
                    $html_table .= '<td width="130">' . $method->specification_name . '</td>';
                }


                $html_table .= '<td width="348">' . $method->specification_description . '</td>';
                if ($method->specification_input_type == "range" || $method->specification_input_type == "rangenm") {

                    $value = ltrim($method->method_result, '+');
                    $value = ltrim($value, '-');
                    if (is_numeric($value)) {
                        if ($method->short_name != "Not Applicable") {
                            $html_table .= '<td width="200" align="center">' . $method->method_result . ' ' . $method->short_name . '</td>';
                        } else {
                            $html_table .= '<td width="200" align="center">' . $method->method_result . '</td>';
                        }
                    } else {
                        $html_table .= '<td width="200" align="center">' . $method->method_result . '</td>';
                    }
                } else {
                    $html_table .= '<td width="200" align="center">' . $method->method_result . '</td>';
                }
                $html_table .= '</tr>';

                $total_rows++;

                /* $pdf->startTransaction();
                  //echo "..".$pdf->getPage();
                  /* if ($total_rows > 27) {
                  $total_rows = 1;

                  $html_table .= "</table>";
                  $pdf->writeHTML($html_table, true, false, true, false, '');

                  $pdf->AddPage();

                  $is_new_page = true;
                  $html_table = '
                  <table border="1" cellpadding="1" nobr="true">
                  <tr nobr="true">
                  <td align="center" width="125"><font size="10"><b>Test</b></font></td>
                  <td align="center" width="348"><font size="10"><b>Specification</b></font></td>
                  <td align="center" width="200"><font size="10"><b>Results</b></font></td>
                  </tr>';
                  $pdf->writeHTML($html_table, true, false, true, false, '');
                  $yy = $pdf->GetY();
                  $pdf->writeHTML($yy, true, false, true, false, '');
                  $html_table = '';
                  } */
                /* echo htmlspecialchars($master_html);
                  echo "<br>";
                  //$html_table = ''; */

                if ($count_child >= 1) {
                    foreach ($method_speci_child as $child) {
                        //echo "<br><br>" . print_r($child, true) . "<br><br>";
                        $html_table .= '<tr>';
                        /* if ($is_new_page) {
                          $html_table .= '<td style="border-bottom: 1px solid white;"></td>';
                          } */
                        $html_table .= '<td width="348">' . $child->specification_description . '</td>';
                        if ($child->specification_input_type == "range" || $child->specification_input_type == "rangenm") {
                            $value = ltrim($child->method_result, '+');
                            $value = ltrim($value, '-');
                            if (is_numeric($value)) {
                                if ($child->short_name != "Not Applicable") {
                                    $html_table .= '<td width="200" align="center">' . $child->method_result . ' ' . $child->short_name . '</td>';
                                } else {
                                    $html_table .= '<td width="200" align="center">' . $child->method_result . '</td>';
                                }
                            } else {
                                $html_table .= '<td width="200" align="center">' . $child->method_result . '</td>';
                            }
                        } else {
                            $html_table .= '<td width="200" align="center">' . $child->method_result . '</td>';
                        }
                        $html_table .= '</tr>';

                        /* $html_table .= '<td width="348">' . $child->specification_description . '</td>
                          <td width="200" align="center">' . $child->method_result . ' ' . $child->short_name . '</td>
                          </tr>'; */
                        $total_rows++;
                    }
                }
                $html_table .= "</table>";
                /* echo htmlspecialchars($html_table); */
                if ($html_table != "") {
                    $pdf->startTransaction();
                    $pdf->writeHTML($html_table, false, false, true, false, '');
                    if ($pdf->getY() >= 265) {
                        $pdf->rollbackTransaction(true);
                        $pdf->AddPage();
                        $pdf->setPage($pdf->getPage());

                        $html_table_header = '
                  <table border="1" cellpadding="1" nobr="true">
                  <tr nobr="true">
                  <td align="center" width="130"><font size="10"><b>Test</b></font></td>
                  <td align="center" width="348"><font size="10"><b>Specification</b></font></td>
                  <td align="center" width="200"><font size="10"><b>Results</b></font></td>
                  </tr></table>';
                        $pdf->SetY(110);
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

            $subtable = '';
            if ($coa_comments == "") {
                $subtable .= '<table border="1" cellpadding="2" width="678">
                            <tr>
                                <td colspan="5" cellpadding="1">The values given on the certificate of analysis are the result determined at the time of analysis.<br>The test results relate only to the sample supplied.</td>
                            </tr>
                    </table>
                    <table border="1" cellpadding="1" width="678">
                        <tr>
                            <td colspan="3" height="60">Comments: N/A</td>
                        </tr>
                    </table>';
            } else {
                $subtable .= '<table border="1" cellpadding="2" width="678">
                            <tr>
                                <td colspan="5" cellpadding="1">The values given on the certificate of analysis are the result determined at the time of analysis.<br>The test results relate only to the sample supplied.</td>
                            </tr>
                    </table>
                    <table border="1" cellpadding="2">
                        <tr>
                            <td colspan="3" height="60">Comments: ' . $coa_comments . '</td>
                        </tr>
                    </table>';
            }
            $user_name = "Ketan Pipaliya - Head of Quality and Compliance";
            if ($this->session->userdata('id') == 3) {
                if (date('Y-m-d') < "2022-07-11") {
                    $user_name = "Dr. Vimal Bhatt - Head of Analytical";
                } else {
                    $user_name = "Dr. Vimal Bhatt - Technical Director";
                }
            }
            if ($this->session->userdata('id') == 2) {
                $user_name = "Ketan Pipaliya - Head of Quality and Compliance";
            }
            if ($this->session->userdata('id') == 25) {
                $user_name = "Bipin Dholariya - Head of Analytical";
            }

            if ($this->session->userdata('id') == 1) {
//                $user_name = "Bipin Dholariya - Head of Analytical";
                $user_name = "kpipaliya - Head of Quality and Compliance";
            }else {
                $this->db->select('*');
                $this->db->from('old_user_job_title');
                $this->db->where('user_id', $this->session->userdata('id'));
                $this->db->where('change_date <=', date("Y-m-d H:i:s"));
                $this->db->order_by('change_date', 'DESC');
                $userData = $this->db->get()->row();
                if ($userData) {
                    // $user_name = $userData->username . " - " . $userData->designation;
                    if(date("Y-m-d") <= "2023-12-31"){
                        $user_name = $userData->username . " - " . $userData->designation;
                    }else{
                        $user_name = $userData->full_name . " - " . $userData->designation;
                    }
                }
            }

           


            $subtable .= '
                    <table cellpadding="10" border="1" width="678">
                        <tr>
                                        <td>
                                        Digitally signed and approved By
                                        </td>
                                        <td >
                                            &nbsp; ' . $user_name . '
                                        </td>
                        </tr>
                    </table>';
            /* if ($total_rows < 20) {
              $html_table .= '
              <tr nobr="true">
              <td colspan="3"></td>
              </tr>';
              }
              if ($total_rows > 20) {
              $total_rows = 1;
              $html_table .= "</table>";
              $pdf->writeHTML($html_table, true, false, true, false, '');
              $yy = $pdf->GetY();
              $pdf->writeHTML($yy, true, false, true, false, '');
              $html_table = '';
              $pdf->AddPage();
              $is_new_page = true;
              $html_table = '<table border="1" cellpadding="1" nobr="true">';
              } */

            $pdf->startTransaction();
            $pdf->writeHTML($subtable, false, false, true, false, '');
            if ($pdf->getY() >= 268) {
                $pdf->rollbackTransaction(true);
                $pdf->AddPage();
                $pdf->setPage($pdf->getPage());
                $pdf->writeHTML($subtable, false, false, true, false, '');
                $pdf->commitTransaction();
            } else {
                $pdf->commitTransaction();
            }

            // output the HTML content
            /* $pdf->writeHTML($html_table, true, false, true, false, '');
              $yy = $pdf->GetY();
              $pdf->writeHTML($yy, true, false, true, false, ''); */


            $product = array(
                'allow_coa_print' => '0',
            );
            $this->Product_model->update_print_label("arc_inventories", $code, $product);

            // reset pointer to the last page
            $pdf->lastPage();
            //Close and output PDF document
            $pdf->Output($file_name, 'I');
        } else {
            $data['arc_product'] = $this->Dashbord->count_arc_product();
            $data['client_product'] = $this->Dashbord->count_client_product();
            $data['testing_tracker'] = $this->Dashbord->count_testing_tracker();
            $data['arc_partners'] = $this->Dashbord->count_arc_partners();
            $data['message'] = array('msg' => 'Sorry, You have no permission to print the coa of ' . $module_alias);
            $this->layouts->view("dashboard", array(), $data, true);
        }
    }

}

?>