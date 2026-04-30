<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */


?>
<!DOCTYPE html>
<html>

<head>
    <title>Report Table</title>
    <style>
        @page {
            margin-top: 210px;
            margin-bottom: 50px;
            margin-right: 14px;
            margin-left: 20px;
            counter-reset: page;
        }

        .center {
            text-align: center !important;
        }

        .bold {
            font-weight: bold;
        }

        .header {
            position: fixed;
            top: -200px;
            left: 0px;
            right: 8px;
            height: 200px;
        }

        table {
            border-collapse: collapse;
            padding-bottom: 2px;
        }

        table tr {
            page-break-before: avoid;
            page-break-after: avoid;
        }

        table,
        td,
        th {
            border: 2px solid black;
        }

        .table_no_border,
        .table_no_border td,
        .table_no_border th {
            border: 0px solid black;
        }

        body {
            margin-top: 5px;
            margin-left: 1px;
            margin-right: 0px;
            padding: 5px;
            padding-bottom: 20px;
            border: 2px solid black;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
        }

        .html_table table {
            width: 100%;
        }

        .html_table td {
            padding-left: 5px;
        }

        .html_table table tr td:last-child {
            max-width: 80%px;
            width: 80%;
        }

        a::after {
            content: " (" attr(href) ")";
        }

        .center {
            text-align: center;
        }

        .header_tr td {
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .html_table td {
            padding-top: 8px;
            padding-bottom: 8px;
        }

        /* UPDATED LOCATION BADGE STYLES FOR DOMPDF */
        .location_badge {
            /* background-color: #ffffff; */
            /* border: 1px solid #000; */
            padding: 3px;
            margin: 1px;
            color: black;
            text-align: left;
            font-size: 14px;
            /* font-weight: bold; */
            width: 65px;
            height: 14px;
            line-height: 14px;
            display: inline-block;
            vertical-align: top;
            width: 100%;
        }

        /* Locations table styles */
        .locations_nested_table {
            width: 100%;
            border-collapse: collapse;
        }

        .locations_nested_table td {
            border: none !important;
            padding: 2px;
            text-align: center;
            vertical-align: top;
            width: 20%;
        }
    </style>
</head>

<body>
    <?php

    $selected_locations = explode(',', $stockInfoMain->selected_locations);
    $printed_locations = array();
    $company_name = $this->session->userdata('company_name');
    // echo "<pre>" . print_r($stockInfoMain, true) . "</pre>";
    ?>
    <div class="header">

        <table style="width:100%;">
            <tr>
                <td colspan="2" style="width:80%;">
                    <div style="font-size:18px;font-weight:bold;text-align: center;"><?php echo $company_name; ?></div>
                </td>
                <td style="width:20%;">
                    <div style="font-size:18px;font-weight:bold;margin-left:15px;margin-top:5px;margin-bottom:5px;"><img
                            width="140px" src="<?php echo base_url('/images/pdf_logo.png'); ?>" /></div>
                </td>

            </tr>
            <tr class="header_tr">
                <td colspan="3" style="text-align: center;">
                    Quality Record
                </td>
            </tr>
            <tr class="header_tr">
                <td colspan="3" style="text-align: center;">
                    Title: Goods Pick Sheet
                </td>
            </tr>
        </table>
    </div>
    <div class="center">
        <br />
        Completed by the person(s) picking the goods/material and after completion handover to QA with all Paperwork
        <br />
        <br />
    </div>

    <div class='html_table'>
        <table>
            <tr>
                <td>
                    Stock In Date
                </td>
                <td>
                    <?php echo date('d-M-Y', strtotime($stockInfoMain->transaction_date)); ?>
                </td>
            </tr>
            <tr>
                <td>
                    Ref No
                </td>
                <td>
                    <?php echo $stockInfoMain->stock_reference_no; ?>
                </td>
            </tr>
            <tr>
                <td>
                    Status
                </td>
                <td>
                    Released
                </td>
            </tr>
            <tr>
                <td>
                    Product
                </td>
                <td>
                    <?php
                    foreach ($client_products as $cp) {
                        if ($cp->id == $stockInfoMain->product_id) {
                            echo $cp->client_code . "-" . $cp->product_code . "-" . $cp->name . ' ' . $cp->strength . $cp->short_name;
                        }
                    } ?>
                </td>
            </tr>
            <tr>
                <td>
                    Batch No
                </td>
                <td>
                    <?php
                    echo $stockInfoMain->batch_no;
                    ?>
                </td>
            </tr>
            <tr>
                <td>
                    Pack Size
                </td>
                <td>
                    <?php
                    echo $stockInfoMain->pack_size;
                    ?>
                </td>
            </tr>
            <tr>
                <td>
                    Expiry Date On Pack
                </td>
                <td>
                    <?php
                    echo $stockInfoMain->actual_expiry;
                    ?>
                </td>
            </tr>
            <tr>
                <td class="location_td">Locations</td>
                <td class="location_td">
                    <?php if (!empty($print_locations)): ?>
                        <table style="width: 100%; border-collapse: collapse; border: none;">
                            <?php
                            // Chunk locations into groups of 5
                            $location_chunks = array_chunk($print_locations, 5);
                            foreach ($location_chunks as $chunk):
                            ?>
                                <tr>
                                    <?php foreach ($chunk as $location): ?>
                                        <td style="border: none; padding: 2px; text-align: center; width: 20%;">
                                            <div class='location_badge'><?php echo htmlspecialchars($location->name); ?></div>
                                        </td>
                                    <?php endforeach; ?>

                                    <?php
                                    // Fill empty cells if the last row has less than 5 items
                                    $remaining = 5 - count($chunk);
                                    for ($i = 0; $i < $remaining; $i++):
                                    ?>
                                        <td style="border: none; padding: 2px; text-align: center; width: 20%;">
                                            <div class='location_badge' style="visibility: hidden;">&nbsp;</div>
                                        </td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    <?php else: ?>
                        <div>No locations found</div>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td class="location_td">
                    Additional Note:
                </td>
                <td class="location_td">
                    <?php echo $stockInfoMain->add_note; ?>
                </td>
            </tr>
        </table>
    </div>
    <div class='html_table'>
        <table>
            <tr>
                <td colspan="2" class="center bold" style="text-align: center !important;">
                    Outward Details
                </td>
            </tr>
            <tr>
                <td>
                    Stock Out Date
                </td>
                <td>
                    <?php echo date('d-M-Y', strtotime($stockTransaction->transaction_date)); ?>
                </td>
            </tr>
            <tr>
                <td>
                    Client Vendor
                </td>
                <td>
                    <?php echo $stockTransaction->client_name; ?>
                </td>
            </tr>
            <tr>
                <td>
                    Total Out Units
                </td>
                <td>
                    <?php echo $stockTransaction->total_units; ?>
                </td>
            </tr>
            <tr>
                <td>
                    Out Note:
                </td>
                <td>
                    <?php echo $stockTransaction->out_note; ?>
                </td>
            </tr>
            <tr>
                <td>
                    Logistics/Transport Company
                </td>
                <td>
                    <?php
                    echo $stockTransaction->transport_name;
                    ?>
                </td>
            </tr>
            <tr>
                <td>
                    Logistics/Transport Contact Info
                </td>
                <td>
                    <?php
                    echo $stockTransaction->transport_contact_info;
                    ?>
                </td>
            </tr>
        </table>

        <table>
            <tr style="border-top:0px;">
                <td style="width:20%;vertical-align:top;">
                    Comment
                </td>
                <td>
                    <br />
                    <br />
                    <br />
                    <br />
                    <br />
                </td>
            </tr>
        </table>

    </div>
</body>


</body>

</html>