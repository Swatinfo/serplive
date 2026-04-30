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
    <?php for ($i = 1; $i <= $qty; $i++) { ?>

        <?php if ($tablename == "products") { ?>
            <table style="text-align: center;margin-left:0px;margin-top: 20px;font-size: 13px;font-weight: bold;width: 400px;overflow: hidden;margin-bottom: 10px;font-family: verdana;">
                <tbody>
                    <tr style="margin-left: -30px;margin-top:40px;">
                        <td colspan="4">
                            <?php echo '<img style="width:200px;" alt="testing" src="' . site_url() . $barcode . '">'; ?>
                        </td>
                    </tr>
                    <tr style="text-align: left;">
                        <td colspan="4">
                            <?php echo $product_info->name; ?>
                        </td>
                    </tr>
                    <tr style="text-align: left;">
                        <td colspan="2">
                            Batch: <?php echo $product_info->batch_no; ?>
                        <td colspan="2">

                            <?php echo $product_info->supplier_code; ?>
                        </td>
                    </tr>
                    <tr style="text-align: left;">
                        <td colspan="2">
                            Expiry Date: <?php echo $product_info->expiry_date; ?>
                        </td>
                        <td colspan="2">
                            Sign _____________
                        </td>
                    </tr>
                    <tr style="text-align: left;">
                        <td colspan="4">
                            Open Date _____________
                        </td>
                    </tr>
                    <tr style="text-align: left;">
                        <td>
                            <?php echo PRODUCT_NAME; ?>/LT/01/01
                        </td>
                        <td>
                            <?php echo $i . " of " . $qty; ?>
                        </td>
                        <td colspan="2">
                            <?php
                            echo $date = date('d-M-Y H:i', time());
                            ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        <?php
        } else if ($tablename == "testingtracker") {  ?>
            <table style="text-align: center;margin-left:0px;margin-top: 30px;font-size: 13px;font-weight: bold;width: 400px;overflow: hidden;margin-bottom: 10px;font-family: verdana;">
                <tbody>
                    <tr style="margin-left: -30px;margin-top:40px;">
                        <td colspan="4">
                            <?php echo '<img style="width:200px;" alt="testing" src="' . site_url() . $barcode . '">'; ?>
                        </td>
                    </tr>
                    <tr style="text-align: left;">
                        <td colspan="4">
                            <?php
                            echo $client_product_info->name . " " . $client_product_info->strength . " " . $client_product_info->short_name;;
                            ?>
                        </td>
                    </tr>
                    <tr style="text-align: left;">
                        <td colspan="2">
                            Batch: <?php echo $client_product_info->batch_no; ?>
                        <td colspan="2">

                            <?php echo $client_product_info->client_code; ?>
                        </td>
                    </tr>
                    <tr style="text-align: left;">
                        <td colspan="2">
                            Expiry Date: <?php echo $client_product_info->expiry_date; ?>
                        </td>
                        <td colspan="2">
                            Sign _____________
                        </td>
                    </tr>
                    <!--                    <tr style="text-align: left;">
                        <td colspan="3">&nbsp;</td>
                    </tr>-->
                    <tr style="text-align: left; margin-top:20px;">
                        <td>
                            <?php echo PRODUCT_NAME; ?>/LT/01/01
                        </td>
                        <td>
                            <?php echo $i . " of " . $qty; ?>
                        </td>
                        <td colspan="2">
                            <?php
                            echo $date = date('d-M-Y H:i', time());
                            ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        <?php } else if ($tablename == "stability") { ?>
            <table style="text-align: center;margin-left:0px;margin-top: 30px;font-size: 13px;font-weight: bold;width: 400px;overflow: hidden;margin-bottom: 10px;font-family: verdana;">
                <tbody>
                    <tr style="margin-left: -30px;margin-top:40px;">
                        <td colspan="4">
                            <?php echo '<img style="width:200px;" alt="testing" src="' . site_url() . $barcode . '">'; ?>
                        </td>
                    </tr>
                    <tr style="text-align: left;">
                        <td colspan="4">
                            <?php
                            echo $client_product_info->name . " " . $client_product_info->strength . " " . $client_product_info->short_name;;
                            ?>
                        </td>
                    </tr>
                    <tr style="text-align: left;">
                        <td colspan="2">
                            Batch: <?php echo $client_product_info->batch_no; ?>
                        <td colspan="2">

                            <?php echo $client_product_info->client_code; ?>
                        </td>
                    </tr>
                    <tr style="text-align: left;">
                        <td colspan="2">
                            Expiry Date: <?php echo $client_product_info->expiry_date; ?>
                        </td>
                        <td colspan="2">
                            Sign _____________
                        </td>
                    </tr>
                    <!--                    <tr style="text-align: left;">
                        <td colspan="3">&nbsp;</td>
                    </tr>-->
                    <tr style="text-align: left; margin-top:20px;">
                        <td>
                            <?php echo PRODUCT_NAME; ?>/LT/01/01
                        </td>
                        <td>
                            <?php echo $i . " of " . $qty; ?>
                        </td>
                        <td colspan="2">
                            <?php
                            echo $date = date('d-M-Y H:i', time());
                            ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        <?php } else if ($tablename == "locations") { ?>
            <style>
                #rotate {
                    -moz-transform: rotate(-90.0deg);
                    /* FF3.5+ */
                    -o-transform: rotate(-90.0deg);
                    /* Opera 10.5 */
                    -webkit-transform: rotate(-90.0deg);
                    /* Saf3.1+, Chrome */
                    filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083);
                    /* IE6,IE7 */
                    -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083)";
                    /* IE8 */
                }

                @media print {
                    @page rotated {
                        page-orientation: rotate-left;
                    }

                    .page {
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
                        <td id="rotate" style="padding-top:-25%;">
                            <?php echo '<img style="height:150px;" alt="testing" src="' . site_url() . $barcode . '">'; ?>
                        </td>

                    </tr>
                    <tr>
                        <td style="font-size:35px;padding-top:10%;">
                            <?php
                            echo $location_info->name;
                            ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        <?php } else if ($tablename == "stock_pallets") { ?>
            <style>
                #rotate {
                    -moz-transform: rotate(-0.0deg);
                    /* FF3.5+ */
                    -o-transform: rotate(-0.0deg);
                    /* Opera 10.5 */
                    -webkit-transform: rotate(-0.0deg);
                    /* Saf3.1+, Chrome */
                    filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083);
                    /* IE6,IE7 */
                    -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083)";
                    /* IE8 */
                }

                @media print {
                    @page rotated {
                        page-orientation: rotate-left;
                        /* padding-top:-10%; */
                    }

                    .page {
                        text-align: center;
                        width: 100mm;
                        height: 90mm;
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

                    /* .product_name{
                        padding-top: -25%;
                    }
                    .product_count{
                        padding-top: -25%;
                    } */
                }
            </style>
            <table style="" class="page">
                <tbody>
                    <tr style="">
                        <td id="rotate" style="">
                            <?php
                            echo '<img style="height:150px;" alt="testing" src="' . site_url() . $barcode . '">';
                            echo "<br />" . $stock_info->stock_reference_no . "<br />" . $stock_info->client_name . "<br />" . $stock_info->product_name;

                            echo "<br />B: " . $stock_info->batch_no;
                            echo "<br />E: " . $stock_info->actual_expiry;

                            echo "<br />Store below 25 &#8451";
                            echo "<br />" . $i . "/" . $qty;
                            ?>
                        </td>

                    </tr>
                    <!-- <tr>
                        <td class="product_name" style="font-size:25px;">
                          
                        </td>
                    </tr>
                    <tr>
                        <td class="product_count" style="font-size:25px;font-weight:bold;">
                            
                        </td>
                    </tr> -->
                </tbody>
            </table>
        <?php } else if ($tablename == "stock_unit") {
        ?>
            <style>
                #rotate {
                    -moz-transform: rotate(-90.0deg);
                    /* FF3.5+ */
                    -o-transform: rotate(-90.0deg);
                    /* Opera 10.5 */
                    -webkit-transform: rotate(-90.0deg);
                    /* Saf3.1+, Chrome */
                    filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083);
                    /* IE6,IE7 */
                    -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083)";
                    /* IE8 */
                }

                @media print {
                    @page rotated {
                        page-orientation: rotate-left;
                    }

                    .page {
                        text-align: center;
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
                        <td id="rotate" style="/*padding-top:-25%;*/ ">
                            <?php echo '<img style="height:150px;" alt="testing" src="' . site_url() . $barcode . '">'; ?>
                        </td>

                    </tr>
                    <tr>
                        <td class="" style="font-size:25px;padding-top:5%;text-align:center;">
                            <?php
                            echo $stock_info->stock_reference_no . "<br />" . $stock_info->client_name . "<br />" . $stock_info->product_name;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="" style="font-size:25px;padding-top:2%;font-weight:bold;text-align:center;">
                            <?php echo $i . "/" . $qty; ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        <?php }
        if ($i < $qty) { ?>
            <p><!-- pagebreak --></p>
        <?php } ?>
    <?php }   ?>

</div>
<script>
    window.print();
</script>