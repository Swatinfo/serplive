<style type="text/css">
    table {
        page-break-inside: auto;
        page-break-before: always;
    }

    tr {
        page-break-inside: avoid;
        page-break-after: auto
    }

    thead {
        display: table-header-group
    }

    tfoot {
        display: table-footer-group
    }
</style>

<div class="content-wrapper">
    <?php
    if ($tablename == "stock_pallets") {
        foreach ($stock_info_data as $stock_key => $stock_info) {
            $stock_key = $stock_key + 1;
    ?>
            <!-- <style>
                #rotate {
                    /* -moz-transform: rotate(-00.0deg); */
                    /* FF3.5+ */
                    /* -o-transform: rotate(-00.0deg); */
                    /* Opera 10.5 */
                    /* -webkit-transform: rotate(-00.0deg); */
                    /* Saf3.1+, Chrome */
                    /* filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083); */
                    /* IE6,IE7 */
                    /* -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083)"; */
                    /* IE8 */
                }

                @page rotated {
                    /* page-orientation: rotate-left; */

                }

                .page {
                    padding-left: 20% !important;
                    padding-top: 5% !important;
                    text-align: center !important;
                    font-weight: bold !important;
                    font-size: 18px !important;
                    width: 120mm !important;
                    height: 90mm !important;

                }

                @media print {
                    @page rotated {
                        /* page-orientation: rotate-left; */

                    }

                    .page {
                        padding-left: 10%;
                        padding-top: 5%;
                        text-align: center;
                        font-weight: bold;
                        font-size: 18px;
                        width: 120mm;
                        height: 90mm;

                    }

                }
            </style> -->
            <style>
                #rotate {
                    width: 100%;
                    text-align: center;
                    /* -moz-transform: rotate(-90.0deg); */
                    /* FF3.5+ */
                    /* -o-transform: rotate(-90.0deg); */
                    /* Opera 10.5 */
                    /* -webkit-transform: rotate(-90.0deg); */
                    /* Saf3.1+, Chrome */
                    /* filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083); */
                    /* IE6,IE7 */
                    /* -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083)"; */
                    /* IE8 */
                }

                .text {
                    text-align: center;
                    width: 100mm;
                    font-weight: bold;
                    font-size: 25px;
                    padding: 1mm;
                    overflow: hidden;
                    word-wrap: break-word;
                    white-space: pre-wrap;
                }

                @media print {
                    @page rotated {
                        page-orientation: rotate-left;
                    }

                    .page {
                        text-align: center;
                        width: 100mm;
                        font-weight: bold;
                        font-size: 25px;
                        padding: 5mm;

                        /* -webkit-transform: rotate(-90deg);
                        -moz-transform: rotate(-90deg);
                        filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);
                        width: 6cm;
                        height: 15cm;

                        text-align: center;
                        font-size: 13px;
                        margin-left: 0%;
                        font-weight: bold;
                        font-family: verdana;
                        width: 10cm;
                        height: 6;
                        margin: 0px;
                        padding: 0px;
                        margin-left: -70%; */
                        /* page: rotated; */
                        /* transform-origin: top left; */
                        /* transform: translateX(100vw) rotate(90deg); */
                        /* width: 100vh; */
                        /* height: 100vw; */
                    }
                }
            </style>
            <!-- <table style="" class="page">
                <tbody>
                    <tr style="">
                        <td id="rotate" style="">
                            <?php
                            // $CI = &get_instance();
                            // $barCodeText = $stock_info->product_stock_id . "<br />" . $stock_info->stock_reference_no . "<br />" . $stock_info->client_name . "<br />" . $stock_info->product_name . "<br />" . $stock_info->batch_no . "<br />" . $stock_info->actual_expiry . "<br />" . $stock_key . "/" . $qty;

                            // //  $barcode = $CI->Generate_barcode->set_qrcode($barCodeText);


                            // $barcodeFile = str_replace(' ', '-', $barCodeText); // Replaces all spaces with hyphens.
                            // $barcodeFile = preg_replace('/[^A-Za-z0-9\-]/', '', $barcodeFile); // Removes special chars.



                            // $params['data'] = $barCodeText;
                            // $params['level'] = 'H';
                            // $params['size'] = 8;
                            // $params['savename'] = "location-img/" . $barcodeFile . ".png";
                            // $CI->ciqrcode->generate($params);
                            // $barcode =  "location-img/" . $barcodeFile . ".png";

                            // echo '<img style="height:150px;" alt="testing" src="' . site_url() . $barcode . '">';
                            // echo "<br />" . $stock_info->stock_reference_no . "<br />" . $stock_info->client_name . "<br />" . $stock_info->product_name;

                            // echo "<br />B: " . $stock_info->batch_no;
                            // echo "<br />E: " . $stock_info->actual_expiry;
                            // echo "<br />L: " . $stock_info->location_name;

                            // echo "<br />Store below 25 &#8451";
                            // echo "<br />" . $stock_key . "/" . $qty;
                            ?>
                        </td>

                    </tr>
                </tbody>
            </table> -->
            <table style="" class="page">
                <tbody>
                    <tr style="">
                        <td id="rotate" style="text-align:center;">
                            <?php

                            $CI = &get_instance();
                            $barCodeText = $stock_info->product_stock_id . "<br />" . $stock_info->stock_reference_no . "<br />" . $stock_info->client_name . "<br />" . $stock_info->product_name . "<br />" . $stock_info->batch_no . "<br />" . $stock_info->actual_expiry . "<br />" . $stock_key . "/" . $qty;

                            //  $barcode = $CI->Generate_barcode->set_qrcode($barCodeText);


                            $barcodeFile = str_replace(' ', '-', $barCodeText); // Replaces all spaces with hyphens.
                            $barcodeFile = preg_replace('/[^A-Za-z0-9\-]/', '', $barcodeFile); // Removes special chars.



                            $params['data'] = $barCodeText;
                            $params['level'] = 'H';
                            $params['size'] = 8;
                            $params['savename'] = "location-img/" . $barcodeFile . ".png";
                            $CI->ciqrcode->generate($params);
                            $barcode =  "location-img/" . $barcodeFile . ".png";

                            echo '<img style="height:200px;" alt="testing" src="' . site_url() . $barcode . '">';

                            echo "<div class='text'>";
                            echo "<div style='display:flex;'>";
                            echo "<div style='width:100%;text-align:center;'>" . $stock_info->stock_reference_no . "000000</div>";
                            echo "</div>";
                            echo "<div style='display:flex;'>";
                            echo "<div style='width:100%;text-align:center;'>" . $stock_info->client_name . "</div>";
                            echo "</div>";

                            echo  "<div style='width:100%;text-align:center;'>" . $stock_info->product_name . "</div>";

                            echo "<div style='display:flex;'>";
                            echo "<div style='width:50%;text-align:left;'>B: " . $stock_info->batch_no . "</div>";
                            echo "<div style='width:50%;text-align:left;'>E: " . $stock_info->actual_expiry . "</div>";
                            echo "</div>";

                            echo "<div style='display:flex;'>";
                            echo "<div style='width:50%;text-align:left;'>L: " . $stock_info->location_name . "</div>";
                            echo "<div style='width:50%;text-align:left;'>Q: " . $stock_key . "/" . $qty . "</div>";
                            echo "</div>";

                            echo "<div style='font-size:15px;text-align:left;width:100%;'>Store below 25 &#8451</div>";
                            echo "</div>";

                            ?>
                        </td>
                    </tr>

                </tbody>
            </table>
            <?php if ($stock_key < $qty) { ?>
                <p><!-- pagebreak --></p>
            <?php
            }
        }
    } else if ($tablename == "stock_unit") {
        for ($i = 1; $i <= $qty; $i++) {
            ?>
            <!-- <style>
                #rotate {
                    width: 100%;
                    text-align: center;
                    /* -moz-transform: rotate(-90.0deg); */
                    /* FF3.5+ */
                    /* -o-transform: rotate(-90.0deg); */
                    /* Opera 10.5 */
                    /* -webkit-transform: rotate(-90.0deg); */
                    /* Saf3.1+, Chrome */
                    /* filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083); */
                    /* IE6,IE7 */
                    /* -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083)"; */
                    /* IE8 */
                }

                @media print {
                    @page rotated {
                        page-orientation: rotate-left;
                    }

                    .page {
                        text-align: center;
                        width: 100mm;
                        font-weight: bold;
                        font-size: 25px;
                        /* -webkit-transform: rotate(-90deg);
                        -moz-transform: rotate(-90deg);
                        filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);
                        width: 6cm;
                        height: 15cm;

                        text-align: center;
                        font-size: 13px;
                        margin-left: 0%;
                        font-weight: bold;
                        font-family: verdana;
                        width: 10cm;
                        height: 6;
                        margin: 0px;
                        padding: 0px;
                        margin-left: -70%; */
                        /* page: rotated; */
                        /* transform-origin: top left; */
                        /* transform: translateX(100vw) rotate(90deg); */
                        /* width: 100vh; */
                        /* height: 100vw; */
                    }
                }
            </style> -->
            <style>
                #rotate {
                    width: 100%;
                    text-align: center;
                    /* -moz-transform: rotate(-90.0deg); */
                    /* FF3.5+ */
                    /* -o-transform: rotate(-90.0deg); */
                    /* Opera 10.5 */
                    /* -webkit-transform: rotate(-90.0deg); */
                    /* Saf3.1+, Chrome */
                    /* filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083); */
                    /* IE6,IE7 */
                    /* -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083)"; */
                    /* IE8 */
                }

                .text {
                    text-align: center;
                    width: 100mm;
                    font-weight: bold;
                    font-size: 25px;
                    padding: 1mm;
                    overflow: hidden;
                    word-wrap: break-word;
                    white-space: pre-wrap;
                }

                @media print {
                    @page rotated {
                        page-orientation: rotate-left;
                    }

                    .page {
                        text-align: center;
                        width: 100mm;
                        font-weight: bold;
                        font-size: 25px;
                        padding: 5mm;

                        /* -webkit-transform: rotate(-90deg);
                        -moz-transform: rotate(-90deg);
                        filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);
                        width: 6cm;
                        height: 15cm;

                        text-align: center;
                        font-size: 13px;
                        margin-left: 0%;
                        font-weight: bold;
                        font-family: verdana;
                        width: 10cm;
                        height: 6;
                        margin: 0px;
                        padding: 0px;
                        margin-left: -70%; */
                        /* page: rotated; */
                        /* transform-origin: top left; */
                        /* transform: translateX(100vw) rotate(90deg); */
                        /* width: 100vh; */
                        /* height: 100vw; */
                    }
                }
            </style>
            <table style="" class="page">
                <tbody>
                    <tr style="">
                        <td id="rotate" style="text-align:center;">
                            <?php
                            echo '<img style="height:200px;" alt="testing" src="' . site_url() . $barcode . '">';


                            echo "<div class='text'>";
                            echo "<div style='display:flex;'>";
                            echo "<div style='width:100%;text-align:center;'>" . $stock_info->stock_reference_no . "000000</div>";
                            // echo "<div style='width:30%;text-align:left;'>C:" . $stock_info->client_name . "dsfdfs</div>";
                            echo "</div>";

                            echo  "<div style='width:100%;text-align:center;'>" . $stock_info->product_name . "</div>";

                            echo "<div style='display:flex;'>";
                            echo "<div style='width:50%;text-align:left;'>B: " . $stock_info->batch_no . "</div>";
                            echo "<div style='width:50%;text-align:left;'>E: " . $stock_info->actual_expiry . "</div>";
                            echo "</div>";

                            echo "<div style='display:flex;'>";
                            echo "<div style='width:50%;text-align:left;'>C: " . $stock_info->client_name . "</div>";
                            echo "<div style='width:50%;text-align:left;'>Q: " . $i . "/" . $qty . "</div>";
                            echo "</div>";

                            echo "<div style='font-size:15px;text-align:left;width:100%;'>Store below 25 &#8451</div>";
                            echo "</div>";


                            // echo  "<br />" . $stock_info->stock_reference_no . "000000 - " . $stock_info->client_name;
                            // echo  "<br />" . $stock_info->product_name . $stock_info->product_name;
                            // echo "<br />B: " . $stock_info->batch_no;
                            // echo "<br />E: " . $stock_info->actual_expiry;
                            // echo "<br /><span style='font-size:15px;'>Store below 25 &#8451</span>";
                            // echo "<br />" . $i . "/" . $qty;
                            ?>
                        </td>
                    </tr>

                </tbody>
            </table>
        <?php }
        if ($i < $qty) { ?>
            <p><!-- pagebreak --></p>
    <?php }
    }      ?>
</div>
<script>
    window.print();
</script>