<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
require_once dirname(__FILE__) . '/tcpdf/tcpdf.php';

class pdf_master_specification extends TCPDF {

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
    protected $updated = "";

    public function __construct($orientation = 'P', $unit = 'cm', $format = 'A4', $unicode = true, $encoding = 'UTF-8', $diskcache = false, $pdfa = false, $client_data = array(), $client_test = array(), $client_reference = array()) {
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
            $this->updated = $client_reference['updated'];
        }
        parent::__construct();
    }

    public function Footer() {
        // Position at 15 mm from bottom
        $date = date('d-M-Y H:i:s', strtotime($this->updated));
        $this->SetY(287);
        $this->SetFont('helvetica', 'B', 10);
        $this->Cell(20, 1, 'Reviewed By:__________________', 0, false, 'L', 0, '', 0, false, 'T', 'M');

        $this->Cell(170, 1, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages().' '. $date, 0, false, 'C', 0, '', 0, false, 'T', 'M');
        $this->Cell(0, 1, 'Approved By:__________________', 0, false, 'R', 0, '', 0, false, 'T', 'M');
        $this->SetFont('helvetica', 'C', 10);
        //$this->Ln();
//        $this->Cell(190, 1, 'www.arcpharma.co.uk', 0, 0, 'C', 0, '', 0, false, 'T', 'M');
    }

}

?>