<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
require_once dirname(__FILE__) . '/tcpdf/tcpdf.php';
require_once dirname(__FILE__) . '/simplehtmldom_1_5/simple_html_dom.php';

class pdf_coa extends TCPDF
{

    protected $CI;
    protected $client_name = "";
    protected $client_address = "";
    protected $product_nm = "";
    protected $batch = "";
    protected $expiry_date = "";
    protected $arc_ref = "";
    protected $sample_receipt = "";
    protected $client_specific_reference_no = "";
    protected $arc_specific_reference_no = "";
    protected $arc_method_reference_no = "";
    protected $client_method_reference_no = "";

    public function __construct($orientation = 'P', $unit = 'cm', $format = 'A4', $unicode = true, $encoding = 'UTF-8', $diskcache = false, $pdfa = false, $client_data = array(), $client_test = array(), $client_reference = array())
    {
        if (!empty($client_data)) {
            $this->client_name = $client_data['name'];
            $this->client_address = $client_data['client_address'];
            $this->product_nm = $client_test['cp_name'];
            $this->batch = $client_test['batch_no'];
            $this->expiry_date = $client_test['expiry_date'];
            $this->arc_ref = $client_test['arc_ref'];
            $this->sample_reciept = $client_test['sample_reciept'];
            $this->client_specific_reference_no = $client_reference['client_specific_reference_no'];
            $this->arc_specific_reference_no = $client_reference['arc_specific_reference_no'];
            $this->arc_method_reference_no = $client_reference['arc_method_reference_no'];
            $this->client_method_reference_no = $client_reference['client_method_reference_no'];
        }
        parent::__construct();
    }

    //    public function Header() {
    //        $headerData = $this->getHeaderData();
    //        $image_file = K_PATH_IMAGES.'logo_arc.png';
    //        $this->Image($image_file, 160, 10, 15, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);
    //        
    //        $this->SetFont('helvetica', 'B', 9);
    //        $this->writeHTML($headerData['string']);
    //    }

    public function Footer()
    {
        $this->CI = &get_instance();
        $this->CI->load->library('session');
        // Position at 15 mm from bottom


        $image_file = 'images/ketan.png';
        if ($this->CI->session->userdata('id') == 3) {
            $image_file = 'images/vimal.png';
        }
        if ($this->CI->session->userdata('id') == 2) {
            $image_file = 'images/ketan.png';
        }
        if ($this->CI->session->userdata('id') == 25) {
            $image_file = 'images/bipin.png';
        }

        $this->SetY(272);
        $this->SetFont('Times', 'B', 10);
        $this->SetX(70);

        if ($this->CI->session->userdata('id') != 1) {
            $this->Cell(250, 1, date('d-M-Y') . '    ' . date('H:i:s'), 0, false, 'L', 0, '', 0, false, 'T', 'M');
        } else {
            $this->Cell(250, 1, '04-Sep-2023' . '    ' . '12:14:29', 0, false, 'L', 0, '', 0, false, 'T', 'M');
            //2023-09-04 12:14:29
        }


        $this->Image($image_file, 35, 265, 25, '', 'PNG', '', 'T', false, 100, '', false, false, 0, false, false, false);
        $this->SetY(272);
        $this->Cell(10, 1, 'Approved By:__________________', 0, false, 'L', 0, '', 0, false, 'T', 'M');
        $this->SetFont('helvetica', 'B', 10);
        $this->Cell(0, 1, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false, 'T', 'M');
        $this->SetY(278);
        $this->SetFont('helvetica', 'C', 8);

        $company_name = $this->CI->session->userdata('company_name');
        $company_address = $this->CI->session->userdata('company_address');

        //        $this->Cell(200, 1, $company_name . ' ' . $company_address, 0, 0, 'C', 0, '', 0, false, 'T', 'M');
        $this->Cell(200, 1, $company_name . ' ' . $company_address, 0, 0, 'C', 0, '', 0, false, 'T', 'M');
        $this->Ln();
        // $this->Cell(200, 1, 'Certificate No. UK GMP 43637', 0, 0, 'C', 0, '', 0, false, 'T', 'M');
        $this->Cell(200, 1, GMP_CERTIFICATE, 0, 0, 'C', 0, '', 0, false, 'T', 'M');
        $this->Ln();

        $this->SetFont('helvetica', 'C', 8);
        $this->Ln();
        $this->Cell(190, 1, FULL_SERVER_NAME_INFO, 0, 0, 'C', 0, '', 0, false, 'T', 'M');
    }

    //Page header
}
