<style>
    @page {
        size: 25cm 35.7cm;
        margin: 5mm 5mm 5mm 5mm; /* change the margins as you want them to be. */
    }
</style>
<?php

function getMimeType($filename) {
    $mimetype = false;
    if (function_exists('finfo_fopen')) {
        // open with FileInfo
    } elseif (function_exists('getimagesize')) {
        // open with GD
    } elseif (function_exists('exif_imagetype')) {
        // open with EXIF
    } elseif (function_exists('mime_content_type')) {
        $mimetype = mime_content_type($filename);
    }
    return $mimetype;
}
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Stability Tracker
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <?php
                if (!empty($edit_stability)) {
                    $edit_stability = $edit_stability[0];
//                    echo "<pre>";
//                    echo print_r($edit_stability, true);
//                    echo print_r($stability_transaction, true);
//                    echo print_r($stability_documents, true);
//                    echo "</pre>";
                    ?>
                    <form id="edit_stability" method="post" class="edit_stability" enctype="multipart/form-data" accept-charset="utf-8">                       
                        <div style="display:none;"></div>
                        <div class="form-group">
                            <legend>
                                <?php
                                foreach ($client_products as $cp) {
                                    if ($cp->id == $edit_stability->client_product_id) {
                                        echo $edit_stability->arc_ref . " " . $cp->name . ' ' . $cp->strength . $cp->short_name;
                                    }
                                }
                                ?> 
                            </legend>
                            <div class="input text required">
                                <label for="Date">Date: </label>
                                <?php echo date("d-M-Y", strtotime($edit_stability->stability_date)); ?>
                            </div><br />
                            <div class="input text required">
                                <label for="initial_start_date">Initital Start Date: </label>
                                <?php echo date("d-M-Y", strtotime($edit_stability->initial_start_date)); ?>
                            </div><br>
                            <div class="input select required">
                                <label for="stability_length">Stability Length(Months): </label>                                
                                <?php
                                for ($smonth = 1; $smonth <= 120; $smonth++) {
                                    if ($edit_stability->stability_length == $smonth) {
                                        echo $smonth;
                                    }
                                }
                                ?>                                
                            </div><br>
                            <div class="input text required">
                                <label for="Material-Type">Material Type: </label>

                                <?php
                                foreach ($materials as $m) {
                                    if ($edit_stability->material_type_id == $m->m_id) {
                                        echo $m->name;
                                    }
                                }
                                ?>                                
                            </div><br>
                            <div class="input select required">
                                <label for="Client">Client: </label>

                                <?php
                                foreach ($clients as $c) {
                                    if ($c->id == $edit_stability->client_id) {
                                        echo $c->client_code;
                                    }
                                }
                                ?>

                            </div><br>
                            <div class="input text required">
                                <label for="Client-Product">Client Product: </label>

                                <?php
                                foreach ($client_products as $cp) {
                                    if ($cp->id == $edit_stability->client_product_id) {
                                        echo $cp->name . ' ' . $cp->strength . $cp->short_name;
                                    }
                                }
                                ?>

                            </div><br>
                            <div class="input text required">
                                <label for="specification-Version">Specification Version: </label>

                                <?php
                                foreach ($specification_versions as $version) {
                                    if ($version->id == $edit_stability->version) {
                                        echo $version->version;
                                    }
                                }
                                ?>

                            </div><br>
                            <div class="input text required">
                                <label for="Ref">Ref No: </label>
                                <?php echo $edit_stability->arc_ref; ?>
                            </div><br>
                            <div class="input textarea required">
                                <label for="Material-Desc">Material Desc: </label>
                                <textarea name="description" placeholder="Material Description" class="form-control" required="required" id="description" rows="5" style="border: 0px;"><?php echo $edit_stability->material_desc; ?></textarea>
                            </div><br>

                            <div class="input textarea required">
                                <label for="Addition-Notes">Stability Protocol Reference: </label>
                                <textarea name="stability_reference" placeholder="Stability Protocol Reference" class="form-control"  id="stability_reference" rows="5" style="border: 0px;"><?php echo $edit_stability->stability_reference; ?></textarea>
                            </div><br>
                            <div class="input text required">
                                <label for="Batch-No">Batch No: </label>
                                <?php echo $edit_stability->batch_no; ?>
                            </div><br>
                            <div class="input text required">
                                <label for="Expiry-Date">Expiry Date: </label>
                                <?php echo $edit_stability->expiry_date; ?>
                            </div><br>

                            <div class="input text required">
                                <label for="Qty">Qty: </label>
                                <?php echo $edit_stability->qty; ?>
                            </div><br>
                            <div class="input text required">
                                <label for="menu_date">Manufacturing Date: </label>
                                <?php echo $edit_stability->menu_date; ?>
                            </div><br>
                            <div class="input text required">
                                <label for="Packsize">Packsize: </label>
                                <?php echo $edit_stability->packsize; ?>
                            </div><br>
                            <div class="input text required">
                                <label for="Unit-Master">Unit Master: </label>

                                <?php
                                foreach ($units as $u) {
                                    if ($edit_stability->unit_master_id == $u->id) {

                                        echo $u->id . '>' . $u->short_name;
                                    }
                                }
                                ?>

                            </div><br>
                            <div class="input text required">
                                <label for="Packsize">Pack Type: </label>
                                <?php echo $edit_stability->packtype; ?>
                            </div><br>


                            <?php
                            $balance_qty = $edit_stability->qty;
                            foreach ($stability_transaction as $trans) {
                                
                            }
                            $balance_qty = $trans->balance_qty;
                            ?>
                            <p style="page-break-after: always;">&nbsp;</p>
                            <div class="col-md-12" >
                                <br />
                                <label>Stability Inventory</label>
                                <br />
                                <table border="1" style="width: 100%;" class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th style="">Storage <br />Condition</th>
                                            <th style="">No of <br/>Samples to<br />Pull</th>
                                            <th style="">Scheduled<br />Pull<br />Frequency</th>
                                            <th style="">Scheduled<br />Pull<br />Date</th>
                                            <th style="">Storage<br />Location</th>
                                            <th style="">Pull sample<br />between</th>
                                            <th style="">Test Before</th>
                                            <th style="">Analysis<br />Type</th>
                                            <th style="">Balance</th>

                                        </tr>
                                    </thead>
                                    <tbody class="stability_childs">
                                        <?php
                                        foreach ($stability_transaction as $trans) {

                                            $storage_codition = "";
                                            if ($trans->storage_condition == 1) {
                                                $storage_codition = "25 &plusmn; 2 &deg;C  60 &plusmn; 5% RH";
                                            } else if ($trans->storage_condition == 2) {
                                                $storage_codition = "30 &plusmn; 2 &deg;C  65 &plusmn; 5% RH";
                                            } else if ($trans->storage_condition == 3) {
                                                $storage_codition = "40 &plusmn; 2 &deg;C  75 &plusmn; 5% RH";
                                            }

                                            $analysis_type = "";
                                            if ($trans->analysis_type == 1) {
                                                $analysis_type = "Internal";
                                            } else if ($trans->analysis_type == 2) {
                                                $analysis_type = "External";
                                            }
                                            $storage_location = "";
                                            foreach ($locations as $loc) {
                                                if ($loc->id == $trans->location_id) {
                                                    $storage_location = $loc->name;
                                                }
//                                                echo '<option value = ' . $loc->id . ' > ' . $loc->name . ' </option>';
                                            }

                                            $but_disabled = " disabled ";
                                            $today = date('Y-m-d');
                                            $pull_start_date = date('Y-m-d', strtotime($trans->pull_start_date));
                                            $pull_end_date = date('Y-m-d', strtotime($trans->pull_end_date));
                                            $test_end_date = date('Y-m-d', strtotime($trans->test_end_date));

                                            if (($today >= $pull_start_date && $today <= $pull_end_date) || ($today >= $pull_end_date && $today <= $test_end_date)) {
                                                $but_disabled = "";
                                            }
                                            if ($trans->is_moved == 1) {
                                                $but_disabled = " disabled ";
                                            }

                                            $markup = "<tr>";
                                            $markup .= "<td>" . $storage_codition . "</td>";
                                            $markup .= "<td>" . $trans->no_of_sample . "</td>";
                                            $markup .= "<td>" . $trans->schedule_pull_frequency . "</td>";
                                            $markup .= "<td>" . date('d-M-Y', strtotime($trans->next_pull_date)) . "</td>";
                                            $markup .= "<td>" . $storage_location . "</td>";
                                            $markup .= "<td>";

                                            $markup .= date('d-M-Y', strtotime($trans->pull_start_date));
                                            $markup .= "<br />" . date('d-M-Y', strtotime($trans->pull_end_date));
                                            $markup .= "</td>";
                                            $markup .= "<td>";
                                            $markup .= date('d-M-Y', strtotime($trans->test_end_date));
                                            $markup .= "</td>";
                                            $markup .= "<td>" . $analysis_type . "</td>";

                                            $markup .= "<td>";
                                            $markup .= $trans->balance_qty;
                                            $markup .= "</td>";

                                            $markup .= "</tr>";

                                            echo $markup;
                                        }
                                        ?>
                                    </tbody>
                                </table>


                            </div>


                        </div>

                    </form>

                    <?php
                }
                ?>
                <br clear="all" />

                <?php
                if (count($stability_documents) > 0) {
                    foreach ($stability_documents as $document_files) {
//                                                                        echo $capa_dir . '/' . $capa_data->id;
                        $file_url = base_url("uploads/Stability/" . $edit_stability->id . "/stability_protocol_file/" . $edit_stability->id . "/" . $document_files->name);
                        if (getMimeType(base_url($file_url))) {
                            echo "<br />" . $document_files->name;
                        } else {
                            echo "<br />" . $document_files->name;
                        }
                    }
                }
                ?>

                <br clear="all" />

            </div>
        </div>   
    </section><!-- /.content -->
</div><!-- /.box -->



<script type="text/javascript">

    function openWin() {
        var myWindow = window.open('', '', '');
        myWindow.document.write($("body").html());

        myWindow.document.close();
        myWindow.focus();
        myWindow.print();
        myWindow.close();

    }
    $(document).ready(function (e) {
//        alert('');
        window.print();

//        openWin();

    });
</script>
