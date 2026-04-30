<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
require_once dirname(__FILE__) . '/tcpdf/tcpdf.php';
require_once dirname(__FILE__) . '/simplehtmldom_1_5/simple_html_dom.php';

class pdf_arclog extends TCPDF {

    public function __construct($orientation = 'P', $unit = 'cm', $format = 'A4', $unicode = true, $encoding = 'UTF-8', $diskcache = false, $pdfa = false, $client_data = array(), $client_test = array(), $client_reference = array()) {
        parent::__construct();
    }

    public function Footer() {
// Position at 15 mm from bottom
        $this->SetY(272);
//        $this->Cell(130, 1, 'ARC Pharma (UK) Limited, 3 Admiral House, Cardinal Way, Harrow Wealdstone, Middlesex, HA3 5TE', 0, 0, 'L', 0, '', 0, false, 'T', 'M');
//        $this->Ln();
//        $this->Cell(50, 1, 'Certificate No. UK GMP 43637', 0, 0, 'L', 0, '', 0, false, 'T', 'M');
//        $this->Ln();
        $this->SetFont('Times', 'B', 10);
        $this->Cell(20, 1, date('d-M-Y') . '    ' . date('H:i:s'), 0, false, 'L', 0, '', 0, false, 'T', 'M');
        $this->SetFont('helvetica', 'B', 10);
        $this->Cell(155, 1, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        $this->Cell(15, 1, 'Approved By:__________________', 0, false, 'R', 0, '', 0, false, 'T', 'M');
        $this->SetFont('helvetica', 'C', 10);
        $this->Ln();
//        $this->Cell(190, 1, 'www.arcpharma.co.uk', 0, 0, 'C', 0, '', 0, false, 'T', 'M');
    }

}

?>