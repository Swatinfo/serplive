<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
require_once dirname(__FILE__) . '/tcpdf/tcpdf.php';

class pdf_worksheet extends TCPDF {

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
    protected $is_admin = "";
    protected $date_time = "";
    private $CI;

    public function __construct($orientation = 'P', $unit = 'cm', $format = 'A4', $unicode = true, $encoding = 'UTF-8', $diskcache = false, $pdfa = false, $client_data = array(), $client_test = array(), $client_reference = array(), $is_admin = 0, $date_time = "") {
        if (!empty($client_data)) {
            $this->client_name = $client_data['name'];
            $this->client_address = $client_data['client_address'];
            $this->product_nm = $client_test['cp_name'];
            $this->batch = $client_test['batch_no'];
            $this->expiry_date = $client_test['expiry_date'];
            $this->arc_ref = $client_test['arc_ref'];
            $this->sample_receipt = $client_test['sample_receipt'];
            $this->client_specific_reference_no = $client_reference['client_specific_reference_no'];
            $this->arc_specific_reference_no = $client_reference['arc_specific_reference_no'];
            $this->arc_method_reference_no = $client_reference['arc_method_reference_no'];
            $this->client_method_reference_no = $client_reference['client_method_reference_no'];
            $this->date_time = $date_time;
            $this->is_admin = $is_admin;
        }
        parent::__construct();
    }

    public function Footer() {
        $this->CI = & get_instance();

        if ($this->CI->session->userdata('id') == 1) {
            $this->SetY(287);
            $this->SetFont('helvetica', 'B', 10);
            $this->Cell(20, 1, 'Reviewed By:__________________', 0, false, 'L', 0, '', 0, false, 'T', 'M');

            $this->Cell(170, 1, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages() . ' ' . $this->date_time, 0, false, 'C', 0, '', 0, false, 'T', 'M');

            $this->Cell(0, 1, 'Approved By:__________________', 0, false, 'R', 0, '', 0, false, 'T', 'M');
            $this->SetFont('helvetica', 'C', 10);
            //$this->Ln();
//        $this->Cell(190, 1, 'www.arcpharma.co.uk', 0, 0, 'C', 0, '', 0, false, 'T', 'M');
        } else {


            // Position at 15 mm from bottom
            $this->SetY(287);
            $this->SetFont('helvetica', 'B', 10);
            $this->Cell(20, 1, 'Reviewed By:__________________', 0, false, 'L', 0, '', 0, false, 'T', 'M');
            if ($this->CI->session->userdata('id') != 1) {
                $this->Cell(170, 1, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages() . ' ' . date('d-M-Y') . '  ' . date('H:i:s'), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            } else {

                $this->Cell(170, 1, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages() . ' ' . '20-Feb-2020' . '  ' . "12:24:43", 0, false, 'C', 0, '', 0, false, 'T', 'M');
            }

//        $this->Cell(170, 1, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages() . ' 02-OCT-2018 15:02:40  ', 0, false, 'C', 0, '', 0, false, 'T', 'M');


            $this->Cell(0, 1, 'Approved By:__________________', 0, false, 'R', 0, '', 0, false, 'T', 'M');
            $this->SetFont('helvetica', 'C', 10);
            //$this->Ln();
//        $this->Cell(190, 1, 'www.arcpharma.co.uk', 0, 0, 'C', 0, '', 0, false, 'T', 'M');
        }
    }

}

?>