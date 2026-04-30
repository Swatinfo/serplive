<style type="text/css">
    table { page-break-inside:auto;page-break-before: always; }
    tr    { page-break-inside:avoid; page-break-after:auto }
    thead { display:table-header-group }
    tfoot { display:table-footer-group }
</style>
</style>
<div class="content-wrapper">

    <?php
    if ($type == "maintenance" || $type == "both") {

        $cnc = "";
        if ($product_info->e_type == 1) {
            $cnc = " ( Non Critical ) ";
        } else {
            $cnc = " ( Critical ) ";
        }

        for ($i = 1; $i <= $qty; $i++) {
            ?>
            <table style="text-align: center;margin-left:0px;margin-top: 20px;font-size: 13px;font-weight: bold;width: 400px;overflow: hidden;margin-bottom: 10px;font-family: verdana;">
                <tbody>
                    <tr style="margin-left: -30px;margin-top:40px;">
                        <td colspan="4">
                <u>M</u>aintenence / Calibration
                <br />
                <br />
                </td>
                </tr>
                <tr style="text-align: left;">
                    <td colspan="4">
                        Reference No: <?php echo $product_info->arc_ref . $cnc; ?> 
                    </td>
                </tr>
                <tr style="text-align: left;">                    
                    <td colspan="4">
                        Performed By: <?php echo $maintenance_trans->maintenance_performed_by; ?>( <?php echo $maintenance_trans->maintenance_type; ?> )
                    </td>
                </tr>
                <tr style="text-align: left;">

                    <td colspan="4">
                        Performed On: <?php echo date("d-M-Y", strtotime($maintenance_trans->maintenance_date)); ?>
                    </td>
                </tr>
                <tr style="text-align: left;">
                    <td colspan="4">
                        Next Due Date: <?php echo date("d-M-Y", strtotime($maintenance_trans->maintenance_due_date)); ?>
                    </td>
                </tr>
                <tr style="text-align: left;">
                    <td colspan="4">
                        <br />
                        <br />
                        Released By: Sign _____________
                    </td>
                </tr>
                </tbody>
            </table>
            <?php if ($i < $qty) { ?>
                <p><!-- pagebreak --></p> 
                <?php
            }
        }
    }
    if ($type == "calibration" || $type == "both") {
        $cnc = "";
        if ($product_info->e_type == 1) {
            $cnc = " ( Non Critical ) ";
        } else {
            $cnc = " ( Critical ) ";
        }
        for ($i = 1; $i <= $qty; $i++) {
            ?>
            <table style="text-align: center;margin-left:0px;margin-top: 20px;font-size: 13px;font-weight: bold;width: 400px;overflow: hidden;margin-bottom: 10px;font-family: verdana;">
                <tbody>
                    <tr style="margin-left: -30px;margin-top:40px;">
                        <td colspan="4">
                            Maintenence / <u>C</u>alibration
                <br />
                <br />
                </td>
                </tr>
                <tr style="text-align: left;">
                    <td colspan="4">
                        Reference No: <?php echo $product_info->arc_ref . $cnc; ?> 
                    </td>
                </tr>
                <tr style="text-align: left;">                    
                    <td colspan="4">
                        Performed By: <?php echo $calibration_trans->calibration_performed_by; ?>( <?php echo $calibration_trans->calibration_type; ?> )
                    </td>
                </tr>
                <tr style="text-align: left;">

                    <td colspan="4">
                        Performed On: <?php echo date("d-M-Y", strtotime($calibration_trans->calibration_date)); ?>
                    </td>
                </tr>
                <tr style="text-align: left;">
                    <td colspan="4">
                        Next Due Date: <?php echo date("d-M-Y", strtotime($calibration_trans->calibration_due_date)); ?>
                    </td>
                </tr>
                <tr style="text-align: left;">
                    <td colspan="4">
                        <br />
                        <br />
                        Released By: Sign _____________
                    </td>
                </tr>
                </tbody>
            </table>
            <?php if ($i < $qty) { ?>
                <p><!-- pagebreak --></p> 
                <?php
            }
        }
    }
    ?>

</div>