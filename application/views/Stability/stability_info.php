<!-- Content Wrapper. Contains page content -->
<style>
    .btn-lg, .btn-group-lg>.btn {
        padding: 10px 16px;
        font-size: 18px;
        line-height: 1.33;
        border-radius: 6px;
    }
    .confirm{
        color: #fff !important;
        background-color: #3071a9 !important;
        border-color: #285e8e !important;
    }
    .cancel {
        color: #fff !important;
        background-color: #d9534f !important;
        border-color: #d43f3a !important;
    }


    @media print {
        input[type=button],button, input[type=submit], a, inputp[type=file] {
            display: none;
        }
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
                            <legend>Edit Stability</legend>
                            <div class="input text required">
                                <label for="Date">Date</label>
                                <input type="text" name="stability_date" class="form-control datepicker" id="stability_date" value="<?php echo date("d-M-Y", strtotime($edit_stability->stability_date)); ?>" readonly=""/>
                            </div><br>
                            <div class="input text required">
                                <label for="initial_start_date">Initital Start Date</label>
                                <input type="text" name="initial_start_date"   class="form-control" id="initial_start_date" value="<?php echo date("d-M-Y", strtotime($edit_stability->initial_start_date)); ?>" readonly=""/>
                            </div><br>
                            <div class="input select required">
                                <label for="stability_length">Stability Length(Months)</label>
                                <select name="stability_length" id="stability_length" required="" class="form-control">
                                    <option  value="">Select stability length</option>
                                    <?php
                                    for ($smonth = 1; $smonth <= 120; $smonth++) {
                                        if ($edit_stability->stability_length == $smonth) {

                                            echo "<option selected value='" . $smonth . "'>" . $smonth . "</option>";
                                        } else {
                                            echo "<option value='" . $smonth . "'>" . $smonth . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="Material-Type">Material Type</label>
                                <select name="material_type_id" class="form-control" id="material_type_id">
                                    <option value=""> - - - - - Select Type - - - - - </option>
                                    <?php
                                    foreach ($materials as $m) {
                                        if ($edit_stability->material_type_id == $m->m_id) {
                                            echo '<option selected year = ' . $m->year . ' prefix = ' . $m->prefix . ' records = ' . $m->total_record . ' value = ' . $m->m_id . ' > ' . $m->name . ' </option>';
                                        } else {

                                            echo '<option year = ' . $m->year . ' prefix = ' . $m->prefix . ' records = ' . $m->total_record . ' value = ' . $m->m_id . ' > ' . $m->name . ' </option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div><br>
                            <div class="input select required">
                                <label for="Client">Client</label>
                                <select name="client_id" class="form-control" id="client_id">
                                    <option value=""> - - - - - Select Client - - - - - </option>
                                    <?php
                                    foreach ($clients as $c) {
                                        if ($c->id == $edit_stability->client_id) {
                                            echo '<option selected value = ' . $c->id . ' > ' . $c->client_code . ' </option>';
                                        } else {
                                            echo '<option value = ' . $c->id . ' > ' . $c->client_code . ' </option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="Client-Product">Client Product</label>
                                <select name="client_product_id" class="form-control" id="client_product_id">
                                    <option value=""> - - - - - Select Product - - - - - </option>
                                    <?php
                                    foreach ($client_products as $cp) {
                                        if ($cp->id == $edit_stability->client_product_id) {
                                            $selected = ' selected';
                                        } else {
                                            $selected = '';
                                        }
                                        echo '<option value=' . $cp->id . $selected . '>' . $cp->name . ' ' . $cp->strength . $cp->short_name . '</option>';
                                    }
                                    ?>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="specification-Version">Specification Version</label>
                                <select name="specification_version" class="form-control" id="specification_version">
                                    <option value=""> - - - - - Select Specification Version - - - - - </option>
                                    <?php
                                    foreach ($specification_versions as $version) {
                                        if ($version->id == $edit_stability->version) {
                                            $selected = ' selected';
                                        } else {
                                            $selected = '';
                                        }
                                        echo '<option value = ' . $version->id . $selected . ' > ' . $version->version . ' </option>';
                                    }
                                    ?>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="Ref">Ref No.<span style="color:red;">(Tentative, May change upon save.)</span></label>
                                <input type="text" name="arc_ref" class="form-control" required="required" readonly="" maxlength="200"  id="arc_ref" value="<?php echo $edit_stability->arc_ref; ?>" />
                            </div><br>
                            <div class="input textarea required">
                                <label for="Material-Desc">Material Desc</label>

                                <textarea name="description" placeholder="Material Description" class="form-control" required="required" id="description" rows="5"><?php echo $edit_stability->material_desc; ?></textarea>
                            </div><br>
                            <div class="input textarea required">
                                <label for="Addition-Notes">Stability Protocol Reference</label>
                                <textarea name="stability_reference" placeholder="Stability Protocol Reference" class="form-control"  id="stability_reference" rows="5"><?php echo $edit_stability->stability_reference; ?></textarea>
                                <input type="file" name ="stability_reference_file" id ="stability_reference_file" class="form-control" multiple="" />

                            </div><br>
                            <div class="input text required">
                                <label for="Batch-No">Batch No</label>
                                <input type="text" name="batch_no" class="form-control" required="required" maxlength="200" id="batch_no" value="<?php echo $edit_stability->batch_no; ?>"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Expiry-Date">Expiry Date</label>
                                <input type="" name="expiry_date" class="form-control datepicker expiry_date" id="expiry_date" value="<?php echo $edit_stability->expiry_date; ?>" />
                            </div><br>

                            <div class="input text required">
                                <label for="Qty">Qty</label>
                                <input type="number" name="qty" class="form-control" required="required" maxlength="200" id="qty" min="1" value="<?php echo $edit_stability->qty; ?>" />
                            </div><br>
                            <div class="input text required">
                                <label for="menu_date">Manufacturing Date</label>
                                <input type="text" name="menu_date" class="form-control" required="required" maxlength="200" id="menu_date" value="<?php echo $edit_stability->menu_date; ?>" />
                            </div><br>
                            <div class="input text required">
                                <label for="Packsize">Packsize</label>
                                <input type="text" name="packsize" class="form-control" required="required" maxlength="200" id="packsize" value="<?php echo $edit_stability->packsize; ?>" />
                            </div><br>
                            <div class="input text required">
                                <label for="Unit-Master">Unit Master</label>
                                <select name="unit_master_id" class="form-control" id="unit_master_id">
                                    <option value=""> - - - - - Select Unit - - - - - </option>
                                    <?php
                                    foreach ($units as $u) {
                                        if ($edit_stability->unit_master_id == $u->id) {

                                            echo '<option selected value=' . $u->id . '>' . $u->short_name . '</option>';
                                        } else {
                                            echo '<option value=' . $u->id . '>' . $u->short_name . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="Packsize">Pack Type</label>
                                <input type="text" name="packtype" class="form-control" required="required" id="packtype" value="<?php echo $edit_stability->packtype; ?>" />
                            </div><br>


                            <?php
                            $balance_qty = $edit_stability->qty;
                            foreach ($stability_transaction as $trans) {
                                
                            }
                            $balance_qty = $trans->balance_qty;
                            ?>
                            <div class="row" >
                                <input type="hidden" value="<?php echo $balance_qty; ?> " id="storage_balance_tmp" name="storage_balance_tmp" class="form-control" />
                                <div class="col-md-2" >
                                    <div class="input select required">

                                        <label for="storage_condition_temp">Storage Condition</label>
                                        <select name="storage_condition_temp" id="storage_condition_temp"  class="form-control">
                                            <option  value="">Select storage condition</option>
                                            <option value="1">25 &plusmn; 2 &deg;C  60 &plusmn; 5% RH</option>
                                            <option value="2">30 &plusmn; 2 &deg;C  65 &plusmn; 5% RH</option>
                                            <option value="3">40 &plusmn; 2 &deg;C  75 &plusmn; 5% RH</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2" >
                                    <div class="input text required">
                                        <label for="storage_qty_temp">No of Sample</label>
                                        <input type="text" name="storage_qty_temp" id="storage_qty_temp"  class="form-control">                                      
                                    </div>
                                </div>


                                <div class="col-md-2" >
                                    <div class="input select required">
                                        <label for="stability_length_temp">Stability Pull Frequency(Months)</label>
                                        <select name="stability_length_temp" id="stability_length_temp" class="form-control">
                                            <option  value="">Pull Frequency</option>
                                            <?php
                                            for ($smonth = 1; $smonth <= 120; $smonth++) {
                                                echo "<option value='" . $smonth . "'>" . $smonth . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2" >
                                    <div class="input select required">
                                        <label for="location_id_temp">Location</label>
                                        <select name="location_id_temp" class="form-control" id="location_id_temp">
                                            <option value=""> - - - - - Select Location - - - - - </option>
                                            <?php
                                            foreach ($locations as $loc) {
                                                echo '<option value = ' . $loc->id . ' > ' . $loc->name . ' </option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2" >
                                    <div class="input text required">
                                        <label for="pull_days_temp">&plusmn; Pull Days</label>
                                        <input type="text" name="pull_days_temp" id="pull_days_temp"  class="form-control">                                      
                                    </div>
                                </div>
                                <div class="col-md-2" >
                                    <div class="input text required">
                                        <label for="tested_days_temp">Test Within Days</label>
                                        <input type="text" name="tested_days_temp" id="tested_days_temp"  class="form-control">                                      
                                    </div>
                                </div>
                                <div class="col-md-2" >
                                    <div class="input select required">
                                        <label for="analysis_type_temp">Analysis Type</label>
                                        <select name="analysis_type_temp" id="analysis_type_temp"  class="form-control">                                      
                                            <option value="">Please select analysis type</option>
                                            <option value="1">Internal</option>
                                            <option value="2">External</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2" >
                                    <div class="input button">
                                        <label for="">&nbsp;</label><br />
                                        <input type="button" value="Add" class="btn btn-small btn-primary add_stability_transaction">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12" >
                                <br />
                                <label>Stability Inventory</label>
                                <br />
                                <table border="1" style="width: 100%;" class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th style="width: 15%;">Storage Condition</th>
                                            <th style="width: 5%;">No of Samples to Pull</th>
                                            <th style="width: 5%;">Scheduled Pull Frequency</th>
                                            <th style="width: 10%;">Scheduled Pull Date</th>
                                            <th style="width: 5%;">Storage Location</th>
                                            <th style="width: 20%;">Pull sample between</th>
                                            <th style="width: 20%;">Test Before</th>
                                            <th style="width: 20%;">Analysis Type</th>
                                            <th style="width: 10%;">Balance</th>
                                            <th style="width: 10%;">Action</th>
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
                                            $markup .= "<td><input type='hidden' style='width: 25%;' readonly name='storage_condition[]' class='storage_condition' value='" . $trans->storage_condition . "'>" . $storage_codition . "</td>";
                                            $markup .= "<td><input type='text' style='width: 25%;' readonly name='no_of_sample[]'  class='no_of_sample' value='" . $trans->no_of_sample . "' ></td>";
                                            $markup .= "<td><input type='text' style='width: 25%;' readonly name='schedule_pull_frequency[]' class='schedule_pull_frequency' value='" . $trans->schedule_pull_frequency . "' ></td>";
                                            $markup .= "<td><input type='text' style='width: 80%;' readonly name='next_pull_date[]' class='next_pull_date' value='" . date('d-M-Y', strtotime($trans->next_pull_date)) . "' ></td>";
                                            $markup .= "<td><input type='hidden' style='width: 25%;' readonly name='location_id[]' class='location_id'  value='" . $trans->location_id . "' >" . $storage_location . "</td>";
                                            $markup .= "<td>";
                                            $markup .= "<input type='hidden' style='width: 25%;' readonly name='pull_days[]' class='pull_days' value='" . $trans->pull_days . "'>";
                                            $markup .= "<input type='text' style='width: 80%;' readonly name='pull_start_date[]' class='pull_start_date' value='" . date('d-M-Y', strtotime($trans->pull_start_date)) . "'>";
                                            $markup .= "<input type='text' style='width: 80%;' readonly name='pull_end_date[]' class='pull_end_date' value='" . date('d-M-Y', strtotime($trans->pull_end_date)) . "'>";
                                            $markup .= "</td>";
                                            $markup .= "<td>";
                                            $markup .= "<input type='hidden' style='width: 25%;' readonly name='test_before_days[]' class='test_before_days' value='" . $trans->test_before_days . "'>";
                                            $markup .= "<input type='text' style='width: 80%;' readonly name='test_end_date[]' class='test_end_date' value='" . date('d-M-Y', strtotime($trans->test_end_date)) . "'>";
                                            $markup .= "</td>";
                                            $markup .= "<td><input type='hidden' style='width: 25%;' readonly name='analysis_type[]' class='analysis_type' value='" . $trans->analysis_type . "'>" . $analysis_type . "</td>";

                                            $markup .= "<td>";
                                            $markup .= "<input type='text' style='width: 40%;' readonly name='balance_qty[]' class='balance_qty' value='" . $trans->balance_qty . "' />";
                                            $markup .= "</td>";
                                            if ($trans->analysis_type == 1) {
                                                $markup .= "<td><input type='button' " . $but_disabled . " value='Move to Testing' data-transaction_id='" . $trans->id . "' class='move_to_testing btn btn-sm btn-primary' />" . $trans->moved_location . "</td>";
                                            } else if ($trans->analysis_type == 2) {
                                                $markup .= "<td><input type='button' " . $but_disabled . " value='Pull for testing' class='pull_testing btn btn-sm btn-success' />" . $trans->moved_location . "</td>";
                                            }
                                            $markup .= "</tr>";

                                            echo $markup;
                                        }
                                        ?>
                                    </tbody>
                                </table>


                            </div>


                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/Stability_product" class="btn btn-primary">Back</a> 
                            <?php if ($permissions->edit_rec == 1) { ?>
                                <button class="btn btn-success" type="button" class="add" id="add">Submit</button>                           
                            <?php } ?>

                        </div>
                    </form>
                    <?php if ($this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'QA') { ?>
                        <button data-toggle = "collapse" data-target = "#label_print" style="margin-left: 10px;" class = "btn btn-success pull-right print_label">Enable Print Label</button>
                        <br /><br />
                        <?php
                    }
                    ?>

                    <form method="post" id="comment_label" accept-charset="utf-8">
                        <div id="label_print" hidden="">
                            <label>Enter reason to enable</label>
                            <textarea rows ="7" style="width:100%" required="required" id="reason_label" name="reason_label"></textarea><br>
                            <span id="label_error" class="has-error" style="display:none"><b><big>Reason is required</big></b><br></span>
                            <input type="button" id="enable_label" class = "btn btn-success" style="margin-top: 10px;" value = "Enable Print Label">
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
                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . $file_url . "'>" . $document_files->name . "</a>  "
                            . " <a  href='" . $file_url . "' class='btn btn-success' download='" . $document_files->name . "'>Download</a>";
                        } else {
                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $document_files->name . "' href='" . $file_url . "'>" . $document_files->name . "  </a> "
                            . " <a  href='" . $file_url . "' class='btn btn-success' download='" . $document_files->name . "'>Download</a>";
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
    $(document).ready(function (e) {
        $("#edit_stability input").attr("disabled", "disabled");
        $("#edit_stability textarea").attr("disabled", "disabled");
        $("#edit_stability select").attr("disabled", "disabled");
        $("#edit_stability a").attr("disabled", "disabled");
        var is_stabilit_disable = "<?php echo $edit_stability->is_completed; ?>";
        // alert(is_stabilit_disable);
        if(is_stabilit_disable == 1){
            $('#add').attr("disabled", "disabled");
            $('.print_label').attr("disabled", "disabled");
        }


        $(document).on("click", "#enable_label", function () {
//            alert();

            var id = "<?php echo $edit_stability->qty; ?>";
            var arc_ref = $('#arc_ref').val().trim();
            var comment = $('#reason_label').val().trim();
            if (comment !== '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "/Stability_product/enable_buttons",
                    data: {
                        'id': id,
                        'arc_ref': arc_ref,
                        'comment': comment,
                        'signal': 'enable_label'
                    },
                    success: function (data)
                    {
                        swal({
                            title: "Success",
                            text: 'Print label button enabled successfully...',
                            type: "success"
                        },
                                function () {
                                    window.location = site_url + '/Stability_product';
                                });
                    }
                });
            } else {
//                alert('1');
                $('#reason_label').parent('div').addClass('has-error');
                $('#label_error').show();
            }
        });
    });
</script>
