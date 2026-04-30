<?php 
class test_pdf1 extends CI_Controller
{
    function __construct()
    { 
        parent::__construct();
    }
    function page_header($c_id,$product_nm,$batch,$expiry_date,$arc_ref,$cp_id)
    {
        $client = $this->pdf_model->get_clients($c_id);
        $reference = $this->pdf_model->get_ref($cp_id,$c_id);
        foreach ($reference as $ref){}
        
//        echo '<pre>';
//        print_r($reference);
//        echo '</pre>';
        
        foreach ($client as $c){
        $address = $c->address.''.$c->address_2.'<br>'.$c->address_3;

        return $html = '
            <table border="1" cellpadding="1">
                    <tr>
                        <th align="center" colspan="3" bgcolor="#f5f5f5"><font size="12"><b>Certificate Of Analysis</b></font></th>
                    </tr>
                    <tr>
                        <td width="125">Product :</td>
                        <td width="348"><b>'.$product_nm.'</b></td>
                        <td width="200" rowspan="3"></td>
                    </tr>
                    <tr>
                        <td>Batch :</td>
                        <td><b>'.$batch.'</b></td>
                    </tr>
                    <tr>
                        <td>Expiry Date On Pack :</td>
                        <td><div  style="margin-top : 10;"><b>'.date('d-m-Y',strtotime($expiry_date)).'</b></div></td>
                    </tr>
                    <tr>
                        <td>Ref No. :</td>
                        <td><b>'.$arc_ref.'</b></td>
                        <td align="center">Client:</td>
                    </tr>
                    <tr>
                        <td>Sample Receipt :</td>
                        <td><b>10/Dec/2015 --------- required.</b></td>
                        <td align="center"><b>'.$c->name.'</b></td>
                    </tr>
                    <tr>
                        <td>Specification Reference (Client) :</td>
                        <td><b>'.$ref->client_specific_reference_no.'</b></td>
                        <td align="center" rowspan="3">'.$address.'</td>
                    </tr>
                    <tr>
                        <td>Specification Reference :</td>
                        <td><b>'.$ref->arc_specific_reference_no.'</b></td>
                    </tr>
                    <tr>
                        <td>Method Reference :</td>
                        <td><b>'.$ref->arc_method_reference_no.'</b></td>
                    </tr>
        </table>';}
//        Aarthik Bhavan <br> Beside Bombay Petrol Pump,<br> Gondal Road, Rajkot-360001
    }
    function index()
    {
    }

    public function print_pdf($id)
    {
        $test = $this->Testing_tracker_model->view_testing($id);
//        echo '<pre>';
//        print_r($test);
//        echo '</pre>';
//        exit();
//        $client_speci = $this->pdf_model->view_client_speci($id);
        
        foreach ($test as $t)
        {}
        // create new PDF document
        $pdf = new PDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        // set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetTitle('CPL001');
        $pdf->SetKeywords('TCPDF, PDF, example, test, guide');

        // set header and footer fonts
        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

        // set default monospaced font
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        $pdf->SetMargins(10, 40, 10);
        $pdf->SetHeaderMargin(5);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

        // set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        // set some language-dependent strings (optional)
        if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
                require_once(dirname(__FILE__).'/lang/eng.php');
                $pdf->setLanguageArray($l);
        }

        $pdf->SetFont('dejavusans', '', 10);

        // add a page
        $pdf->AddPage();

        $html = $this->page_header($t->c_id,$t->cp_name,$t->batch_no,$t->expiry_date,$t->arc_ref,$t->client_product_id);

        // output the HTML content
        $pdf->writeHTML($html, true, false, true, false, '');

        $html = '
        <table border="1" cellpadding="1">
                <tr>
                    <th align="center" width="125"><font size="10"><b>Test</b></font></th>
                    <th align="center" width="348"><font size="10"><b>Specification</b></font></th>
                    <th align="center" width="200"><font size="10"><b>Results</b></font></th>
                </tr>
                <tr>
                    <td width="125">Description</td>
                    <td width="348">White, Tablets, Plain</td>
                    <td width="200" align="center">Pass</td>
                </tr>
                <tr>
                    <td rowspan="3">Length</td>
                    <td>16.5 mm + 0.2 mm (16.3 - 16.7 mm)</td>
                    <td align="center">16.5 mm</td>
                </tr>
                <tr>
                    <td>Minimum</td>
                    <td align="center">16.5 mm</td>
                </tr>
                <tr>
                    <td>Maximum</td>
                    <td align="center">16.6 mm</td>
                </tr>
                <tr>
                    <td rowspan="3">Width</td>
                    <td>8.2 mm + 0.2 mm (8.0 - 8.4 mm)</td>
                    <td align="center">8.2 mm</td>
                </tr>
                <tr>
                    <td>Minimum</td>
                    <td align="center">8.2 mm</td>
                </tr>
                <tr>
                    <td>Maximum</td>
                    <td align="center">8.3 mm</td>
                </tr>
                <tr>
                    <td rowspan="3">Thickness</td>
                    <td>4.8 mm + 0.3 mm (4.5 - 5.1 mm)</td>
                    <td align="center">4.8 mm</td>
                </tr>
                <tr>
                    <td>Minimum</td>
                    <td align="center">4.8 mm</td>
                </tr>
                <tr>
                    <td>Maximum</td>
                    <td align="center">4.9 mm</td>
                </tr>
                <tr>
                    <td>Average Tablet Weight</td>
                    <td>580.0 mg + 3 % (562.6 - 597.4 mg)</td>
                    <td align="center">577.0 mg</td>
                </tr>
                <tr>
                    <td>Weight Uniformity</td>
                    <td>Not more than 2 tablets in 20 deviate from the average by more than + 5%.</td>
                    <td align="center">Pass</td>
                </tr>
                <tr>
                    <td>Friability</td>
                    <td>maximum 1.0%</td>
                    <td align="center">0.22 %</td>
                </tr>
                <tr>
                    <td rowspan="2">Disintegration</td>
                    <td>Not More Than 10 Minutes</td>
                    <td align="center">1Minutes</td>
                </tr>
                <tr>
                    <td>(With Disc)</td>
                    <td align="center">40 Seconds</td>
                </tr>
                <tr>
                    <td rowspan="3">Hardness</td>
                    <td>Minimum 5kg (49 N)</td>
                    <td align="center">138.7 N</td>
                </tr>
                <tr>
                    <td>Minimum</td>
                    <td align="center">123.8 N</td>
                </tr>
                <tr>
                    <td>Maximum</td>
                    <td align="center">147.3 N</td>
                </tr>
                <tr>
                    <td rowspan="3">Identification</td>
                    <td>By IR : Confirmed with the BP</td>
                    <td align="center">Pass</td>
                </tr>
                <tr>
                    <td>By Color Test : Confirmed with the BP</td>
                    <td align="center">Pass</td>
                </tr>
                <tr>
                    <td>By Melting Point : about 169 C</td>
                    <td align="center">170.7 C</td>
                </tr>
                <tr>
                    <td rowspan="3">Related Substances</td>
                    <td>4-animophenol</td>
                    <td align="center">Not Detected</td>
                </tr>
                <tr>
                    <td>4-chloroacetanilide</td>
                    <td align="center">Not Detected</td>
                </tr>
                <tr>
                    <td>Any other impurity</td>
                    <td align="center">0.009 %</td>
                </tr>
                <tr>
                    <td rowspan="2">Content of Paracetamol by UV</td>
                    <td>475.0 - 525.0 mg/tablet</td>
                    <td align="center">491.1 mg</td>
                </tr>
                <tr>
                    <td>95.0 - 105.0 % - Compiles with the BP</td>
                    <td align="center">98.2 %</td>
                </tr>
        </table>';

        // output the HTML content
        $pdf->writeHTML($html, true, false, true, false, '');

        // add a page
        $pdf->AddPage();

        // create some HTML content
        $html = $this->page_header($t->c_id,$t->cp_name,$t->batch_no,$t->expiry_date,$t->arc_ref,$t->client_product_id);

        // output the HTML content
        $pdf->writeHTML($html, true, false, true, false, '');

        $subtable = '&nbsp;<td width="650">
<table border="1" height="140" style="padding:30px">
    <tr style="margin-left:10px;">
        <td height="60" width="250"></td>
        <td rowspan="2" height="120" width="399">
            <input type="checkbox" value="b" name="a">&nbsp;Ketan Pipaliya - Head of Quality and Compliance<br><br><br>&nbsp;&nbsp;<input type="checkbox" value="a" name="a">&nbsp;Dr. Vimal Bhatt - Head of Analytical
        </td>
    </tr>
    <tr style="margin-left:10px;">
        <td align="center" width="250">Approved By/Date</td>
    </tr>
</table><br></td>';

        $html = '
        <table border="1" cellpadding="1">
                <tr>
                    <th align="center" width="125"><font size="10"><b>Test</b></font></th>
                    <th align="center" width="348"><font size="10"><b>Specification</b></font></th>
                    <th align="center" width="200"><font size="10"><b>Results</b></font></th>
                </tr>
                <tr>
                    <td rowspan="7">Dissolution(Dissolution tests are to be done only if the disintegration time exceeds 5 minutes)</td>
                    <td>Not less than 70% in 45 minutes</td>
                    <td align="center">Not Required</td>
                </tr>
                <tr>
                    <td>Vessel 1</td>
                    <td align="center">Not Required</td>
                </tr>
                <tr>
                    <td>Vessel 2</td>
                    <td align="center">Not Required</td>
                </tr>
                <tr>
                    <td>Vessel 3</td>
                    <td align="center">Not Required</td>
                </tr>
                <tr>
                    <td>Vessel 4</td>
                    <td align="center">Not Required</td>
                </tr>
                <tr>
                    <td>Vessel 5</td>
                    <td align="center">Not Required</td>
                </tr>
                <tr>
                    <td>Vessel 6</td>
                    <td align="center">Not Required</td>
                </tr>
                <tr>
                    <td rowspan="3">Microbial Quality (According to the Ph. Eur)</td>
                    <td>Total Aerobic Count:
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        &lt;1000 cfu/g
                    </td>
                    <td align="center">Not Performed</td>
                </tr>
                <tr>
                    <td>Total Combined yeast & mould Count:
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        &lt;100 cfu/g
                    </td>
                    <td align="center">Not Performed</td>
                </tr>
                <tr>
                    <td>E-coll:
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        Absent
                    </td>
                    <td align="center">Not Performed</td>
                </tr>
                <tr>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td colspan="3">The values given on the certificate of analysis are the result determined at the time of analysis.<br>The test results relate only to the samlle supplied.
                    </td>
                </tr>
                <tr><br>
                    '.$subtable.'
                </tr>
                <tr>
                    <td colspan="3" height="100" width="650">Comments:<br>N/A</td>
                </tr>
        </table>';

        // output the HTML content
        $pdf->writeHTML($html, true, false, true, false, '');


        // reset pointer to the last page
        $pdf->lastPage();

        //Close and output PDF document
        $pdf->Output('CPL001.pdf', 'I');
    }
}
?>