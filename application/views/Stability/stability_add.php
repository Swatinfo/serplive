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
    th {
        word-wrap: break-word;
        white-space: normal !important;
    }
    .datepicker {
        z-index: 1600 !important; /* has to be larger than 1050 */
    }
    .error{
        color: #dd4b39 !important;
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

                    <form id="edit_stability" method="post" enctype="multipart/form-data" class="edit_stability" accept-charset="utf-8">
                        <div style="display:none;"></div>
                        <div class="form-group">
                            <legend>Edit Stability</legend>
                            <div class="input text required">
                                <label for="Date">Date</label>
                                <input type="hidden" id="stability_master_id" name="stability_master_id" value="<?php echo $edit_stability->id; ?>" />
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
                                <label for="Ref">Ref No<span style="color:red;">(Tentative, May change upon save.)</span></label>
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
                                            <th style="">Storage Condition</th>
                                            <th style="">No of Samples to Pull</th>
                                            <th style="">Scheduled Pull Frequency</th>
                                            <th style="">Scheduled Pull Date</th>
                                            <th style="">Storage Location</th>
                                            <th style="">Pull sample between</th>
                                            <th style="">Test Before</th>
                                            <th style="">Analysis Type</th>
                                            <th style="">Balance</th>
                                            <th style="">Action</th>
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
                                            /* added by vipul on 22-09-2023 as need to allow after date as per ghansyam comment for client TLM00 due to late approval from client */
                                            if($pull_start_date <= $today && $trans->id == 348){
                                                $but_disabled = "";
                                            }
                                            if ($trans->is_moved == 1) {
                                                $but_disabled = " disabled ";
                                            }

                                            $markup = "<tr>";

                                            $markup .= "<td><input type='hidden' style='width: 25%;' readonly name='storage_condition[]' class='storage_condition' value='" . $trans->storage_condition . "'>" . $storage_codition;
                                            $markup .= "<input type='hidden'  name='stability_transaction_id[]' class='stability_transaction_id' value='" . $trans->id . "' />";
                                            $markup .= "</td>";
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
                                                $markup .= "<td><input type='button' " . $but_disabled . " value='Pull for testing' data-transaction_id='" . $trans->id . "' class='pull_testing btn btn-sm btn-success' />" . $trans->moved_location . "</td>";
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
                            <button class="btn btn-success" type="button" class="update" id="update">Submit</button>
                            <input type="hidden" id='user_id' value="<?php echo $this->session->userdata('id'); ?>">


                            <br clear="all">
                            <br clear="all">
                            <div class="input textarea">
                                <label for="review">Review</label>
                                <input type="button" id="history_btn" data-toggle="collapse" data-target="#review_history" class="btn btn-primary history_btn" style="margin-left: 50px;margin-bottom: 10px;" value="History">
                                <textarea id="review" name="review" class="form-control" ></textarea>
                                <span class="help-block err_msg" style="display: none; color: #a94442;">Review Required</span>
                            </div>


                        </div>

                        <div class="col-md-12">
                            <br clear="all">
                            <textarea hidden="" rows ="7" readonly="" style="width: 100%" cols="100" id="review_history" name="review_history"></textarea>
                            <input type="hidden" id='user_id' value="<?php echo $this->session->userdata('id'); ?>">
                        </div>
                        <br clear="all" />

                        <?php
                        if (count($stability_documents) > 0) {
                            foreach ($stability_documents as $document_files) {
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

                    </form>

                    <?php
                } else {
                    ?>
                    <form id="add_stability" method="post" enctype="multipart/form-data" class="add_stability" accept-charset="utf-8">
                        <div style="display:none;"></div>
                        <div class="form-group">
                            <legend>Add Stability</legend>
                            <div class="input text required">
                                <label for="Date">Date</label>
                                <input type="text" name="stability_date" class="form-control datepicker" id="stability_date" readonly=""/>
                            </div><br>
                            <div class="input text required">
                                <label for="initial_start_date">Initital Start Date</label>
                                <input type="text" name="initial_start_date"  value="" class="form-control" id="initial_start_date" readonly=""/>
                            </div><br>
                            <div class="input select required">
                                <label for="stability_length">Stability Length(Months)</label>
                                <select name="stability_length" id="stability_length" required="" class="form-control">
                                    <option  value="">Select stability length</option>
                                    <?php
                                    for ($smonth = 1; $smonth <= 120; $smonth++) {
                                        echo "<option value='" . $smonth . "'>" . $smonth . "</option>";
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
                                        echo '<option year = ' . $m->year . ' prefix = ' . $m->prefix . ' records = ' . $m->total_record . ' value = ' . $m->m_id . ' > ' . $m->name . ' </option>';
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
                                        echo '<option value = ' . $c->id . ' > ' . $c->client_code . ' </option>';
                                    }
                                    ?>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="Client-Product">Client Product</label>
                                <select name="client_product_id" class="form-control" id="client_product_id">
                                    <option value=""> - - - - - Select Product - - - - - </option>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="specification-Version">Specification Version</label>
                                <select name="specification_version" class="form-control" id="specification_version">
                                    <option value=""> - - - - - Select Specification Version - - - - - </option>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="Ref">Ref No<span style="color:red;">(Tentative, May change upon save.)</span></label>


                                <input type="hidden" name="arc_ref_count" class="form-control"  id="arc_ref_count" value="<?php echo $arc_ref_count; ?>" />
                                <input type="text" name="arc_ref" class="form-control" required="required" maxlength="200" id="arc_ref" readonly="" value="" />
                            </div><br>
                            <div class="input textarea required">
                                <label for="Material-Desc">Material Desc</label>

                                <textarea name="description" placeholder="Material Description" class="form-control" required="required" id="description" rows="5"></textarea>
                            </div><br>
                            <div class="input textarea required">
                                <label for="Addition-Notes">Stability Protocol Reference</label>
                                <textarea name="stability_reference" placeholder="Stability Protocol Reference" class="form-control"  id="stability_reference" rows="5"></textarea>
                                <input type="file" name ="stability_reference_file" id ="stability_reference_file" class="form-control" multiple="" />

                            </div><br>
                            <div class="input text required">
                                <label for="Batch-No">Batch No</label>
                                <input type="text" name="batch_no" class="form-control" required="required" maxlength="200" id="batch_no"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Expiry-Date">Expiry Date</label>
                                <input type="" name="expiry_date" class="form-control datepicker expiry_date" id="expiry_date" />
                            </div><br>

                            <div class="input text required">
                                <label for="Qty">Qty</label>
                                <input type="number" name="qty" class="form-control" required="required" maxlength="200" id="qty" min="1"/>
                            </div><br>
                            <div class="input text required">
                                <label for="menu_date">Manufacturing Date</label>
                                <input type="text" name="menu_date" class="form-control" required="required" maxlength="200" id="menu_date"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Packsize">Packsize</label>
                                <input type="text" name="packsize" class="form-control" required="required" maxlength="200" id="packsize"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Unit-Master">Unit Master</label>
                                <select name="unit_master_id" class="form-control" id="unit_master_id">
                                    <option value=""> - - - - - Select Unit - - - - - </option>
                                    <?php
                                    foreach ($units as $u) {
                                        echo '<option value=' . $u->id . '>' . $u->short_name . '</option>';
                                    }
                                    ?>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="Packsize">Pack Type</label>
                                <input type="text" name="packtype" class="form-control" required="required" id="packtype"/>
                            </div><br>



                            <div class="row" >
                                <input type="hidden" value="0" id="storage_balance_tmp" name="storage_balance_tmp" class="form-control" />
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
                                            <th style="">Storage Condition</th>
                                            <th style="">No of Samples to Pull</th>
                                            <th style="">Scheduled Pull Frequency</th>
                                            <th style="">Scheduled Pull Date</th>
                                            <th style="">Storage Location</th>
                                            <th style="">Pull sample between</th>
                                            <th style="">Test Before</th>
                                            <th style="">Analysis Type</th>
                                            <th style="">Balance</th>
                                            <th style="">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="stability_childs">



                                    </tbody>
                                </table>


                            </div>


                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/Stability_product" class="btn btn-primary">Back</a>
                            <button class="btn btn-success" type="button" class="add" id="add">Submit</button>
                        </div>
                    </form>
                    <?php
                }
                ?>
            </div>
        </div>
    </section><!-- /.content -->
</div><!-- /.box -->

<div class="modal fade" id="addMyModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Pull Stability</h4>
            </div>
            <div class="modal-body">
                <form role="form" id="newModalForm">
                    <div class="input text required">
                        <label class=" col-md-3" for="moved_location">Destination</label>
                        <div class="col-md-9">
                            <input type="hidden" class="form-control" id="moved_transaction_id" name="moved_transaction_id" placeholder="Enter moving destination"/>
                            <input type="text" class="form-control" id="moved_location" name="moved_location" placeholder="Enter moving destination" require/>
                        </div>
                    </div>
                    <br /><br />
                    <div class="input text required">
                        <label class=" col-md-3" for="moved_date">Action:</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="moved_date" name="moved_date" placeholder="" readonly="" require>
                        </div>
                    </div>
                    <br /><br />
                    <div class="modal-footer">
                        <button type="button"  class="btn btn-success" id="btnSaveIt">Save</button>
                        <button type="button" class="btn btn-default" id="btnCloseIt" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function (e) {




        $("#newModalForm").validate({
            rules: {
                moved_location: {
                    required: true,
                },
                moved_date: "required"
            },
            messages: {
                moved_location: {
                    required: "Please enter moved location",
                },
                moved_date: "Please provide moving date"
            },
            highlight: function (element) {
                $(element).closest('div').addClass('has-error');
            },
            unhighlight: function (element) {
                $(element).closest('div').removeClass('has-error');
            },
            errorElement: 'span',
            errorClass: 'has-error',
            errorPlacement: function (error, element)
            {
                if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else {
                    error.insertAfter(element);
                }
            }
        });


        $('#addMyModal').on('shown.bs.modal', function () {


            $('#moved_location').val('');
            var currentDate = new Date();
            $('#moved_date').datepicker({
                autoclose: true,
                format: "dd-M-yyyy",
                startDate: "0",
                todayHighlight: true,
            });
            $("#moved_date").datepicker("setDate", currentDate);
        });
        $(document).on('click', '.pull_testing', function (e) {
            $('#moved_transaction_id').val($(this).attr('data-transaction_id'));
            $('#addMyModal').modal('show');

        });



        $("#btnSaveIt").click(function (e) {
            e.preventDefault();
            if ($("#newModalForm").valid()) {
//                var form = $('#newModalForm')[0];
//                var formData = new FormData(form);

                $.ajax({
                    type: 'POST',
                    url: site_url + "/stability_product/pull_stability",
                    data: $('#newModalForm').serialize(),
                    success: function (data) {
                        data = $.parseJSON(data);
                        if (data.status == "success") {
                            swal({
                                title: "Success",
                                text: "Item has been moved to testing tracker",
                                type: "success"
                            }, function () {
                                window.location.href = window.location.href;
                            });
                        } else {
                            swal({
                                title: "Error",
                                text: "Can not move to testing tracker. Please try again later!",
                                type: "error"
                            }, function () {

                            });
                        }
                    }
                });
            }
        });

        var is_edit = 0;
<?php if (empty($edit_stability)) { ?>
            var old_qty = 0;
            var currentDate = new Date();
            $('#stability_date').datepicker({
                autoclose: true,
                format: "dd-M-yyyy",
                startDate: "0",
                todayHighlight: true,
            });
            $("#stability_date").datepicker("setDate", currentDate);
            $("#stability_date").datepicker("remove");
            $('#initial_start_date').datepicker({
                autoclose: true,
                format: "dd-M-yyyy",
                startDate: "0",
                todayHighlight: true,
            })
            $("#initial_start_date").datepicker("setDate", currentDate);

            var final_year = new Date().getFullYear().toString().substr(-2);
            var count = $('#arc_ref_count').val();
            var counter = pad(count, 4);
            var arc_ref = final_year + "STB" + counter;

            $('#arc_ref').val(arc_ref);


<?php } else { ?>

            is_edit = 1;


            var user_id = $('#user_id').val();
            $.ajax({
                type: 'POST',
                url: site_url + "/stability_product/get_review", data: {
                    user_id: user_id,
                    id: $('#stability_master_id').val()
                },
                success: function (data)
                {
                    var data_res = $.parseJSON(data);
                    console.log(data_res);
                    var count = 1;
                    data_res = data_res.reverse();
                    if (data_res.length > 0) {
                        for (var i = 0; i <= data_res.length - 1; i++)
                        {
                            $('#review_history').append('(' + count + ') ' + data_res[i].comment + ' at ' + data_res[i].created + ', \n');
                            count++;
                        }
                        var data_rev = data_res.reverse();

                    }
                }
            });

            $("#stability_date").datepicker("remove");
            $("#initial_start_date").datepicker("remove");
<?php } ?>



        function isLeapYear(year) {
            return (((year % 4 === 0) && (year % 100 !== 0)) || (year % 400 === 0));
        }

        function getDaysInMonth(year, month) {
            return [31, (isLeapYear(year) ? 29 : 28), 31, 30, 31, 30, 31, 31, 30, 31, 30, 31][month];
        }

        function addMonths(date, value) {
            var d = new Date(date),
                    n = date.getDate();
            d.setDate(1);
            d.setMonth(d.getMonth() + value);
            d.setDate(Math.min(n, getDaysInMonth(d.getFullYear(), d.getMonth())));
            return d;
        }



        $('#qty').on('input', function () {
            this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
        });
        $('#storage_qty_temp').on('input', function () {
            this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
        });
        $('#pull_days_temp').on('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        $(document).on('click', '.move_to_testing', function () {
            var id = $(this).attr('data-transaction_id');
//            alert(id);

            swal({
                title: "Are you sure?",
                text: "You want to move this to testing tracker!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn btn-danger",
                confirmButtonText: "Yes, move it!",
                cancelButtonText: "No, cancel it!",
                closeOnConfirm: false,
                closeOnCancel: true
            },
            function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        type: 'POST',
                        url: site_url + "/stability_product/move_to_testing_tracker",
                        data: {
                            id: id
                        },
                        success: function (data) {
                            data = $.parseJSON(data);
                            if (data.status == "success") {
                                swal({
                                    title: "Success",
                                    text: "Item has been moved to testing tracker",
                                    type: "success"
                                }, function () {
                                    window.location.href = window.location.href;
                                });
                            } else {
                                swal({
                                    title: "Error",
                                    text: "Can not move to testing tracker. Please try again later!",
                                    type: "error"
                                }, function () {

                                });
                            }
                        }
                    });
                }
            });

        });
        $(document).on('change', '#stability_length_temp', function () {

            var max_length = parseFloat($('#stability_length').val());
            var total_length = parseFloat($(this).val());
            var main_obj = $(this);
//            var total_length = 0;
//            var current_length = parseFloat($(this).val());
//            $('.stability_childs tr').each(function () {
//                var obj = $(this);
//                total_length = parseFloat(total_length) + parseFloat($(this).find('.schedule_pull_frequency').val());
//            });
//            total_length = total_length + current_length;
            if (total_length > max_length) {
                swal({
                    title: "Error",
                    text: 'Total stability transactions should be less than ' + max_length + " months",
                    type: "error"
                }, function () {
                    main_obj.val('');
                    $('.add_stability_transaction').attr('disabled', 'disabled');
                });
                return false;
            } else {
                $('.add_stability_transaction').removeAttr('disabled');
            }


        });
        $(document).on('change', '#qty', function () {


            var qty = $(this).val();
            var min_qty = 0;
            $('.no_of_sample').each(function () {
                min_qty = parseFloat(min_qty) + parseFloat($(this).val());
            });

//            alert(qty + min_qty)
            if (parseFloat(qty) < parseFloat(min_qty)) {
                swal({
                    title: "Error",
                    text: 'Total Quanitty must be altest ' + min_qty,
                    type: "error"
                }, function () {

                });
                $('#qty').val(old_qty);
                return false;
            }
            $('#storage_balance_tmp').val($(this).val());
            old_qty = $(this).val();
//            $('#storage_balance_tmp').val($('#qty').val());
            var storage_balance_tmp = $('#storage_balance_tmp').val();
            $('.stability_childs tr').each(function () {
                var obj = $(this);
                var storage_codition = $(this).find('.storage_condition').val();
                var storage_codition_val = $(this).find('.storage_condition').val();
                var location_id = $(this).find('.location_id').val();
                var location_id_val = $(this).find('.location_id').val();
                var storage_qty = $(this).find('.no_of_sample').val();
                var stability_length = $(this).find('.schedule_pull_frequency').val();
                var pull_days = $(this).find('.pull_days').val();
                var tested_days = $(this).find('.test_before_days').val();
                var stability_transaction_id = $(this).find('.stability_transaction_id').val();

                var start_date = $('#initial_start_date').val();

                var analysis_type_val = $(this).find('.analysis_type').val();


                storage_balance_tmp = storage_balance_tmp - parseFloat(storage_qty);
                $("#storage_condition_temp > option").each(function () {
                    if (this.value == storage_codition_val) {
                        storage_codition = this.text;
                    }
                });
                $("#location_id_temp > option").each(function () {
                    if (this.value == location_id_val) {
                        location_id = this.text;
                    }
                });
                $("#analysis_type_temp > option").each(function () {
                    if (this.value == analysis_type_val) {
                        analysis_type = this.text;
                    }
                });
                $.ajax({
                    type: 'POST',
                    url: site_url + "/stability_product/add_stabilit_transaction_html_after_delete",
                    data: {
                        is_edit: is_edit,
                        start_date: start_date,
                        storage_codition: storage_codition,
                        storage_codition_val: storage_codition_val,
                        no_of_sample: storage_qty,
                        schedule_pull_frequency: stability_length,
                        storage_location: location_id,
                        storage_location_val: location_id_val,
                        pull_days: pull_days,
                        tested_days: tested_days,
                        balance_qty: storage_balance_tmp,
                        stroage_total_quantity: $('#qty').val(),
                        analysis_type: analysis_type,
                        analysis_type_val: analysis_type_val,
                        stability_transaction_id: stability_transaction_id
                    },
                    success: function (data)
                    {
//                        console.log(data);
                        $('#storage_balance_tmp').val(storage_balance_tmp);
                        obj.replaceWith(data);
                    }
                });
            });
        });
        $(document).on('click', '.add_stability_transaction', function () {
//            alert(parseFloat($('#qty').val()));
            if (parseFloat($('#qty').val()) <= 0 || isNaN(parseFloat($('#qty').val()))) {
                swal({
                    title: "Error",
                    text: 'Please enter quantity first',
                    type: "error"
                }, function () {

                });
                return false;
            }


//            var total_balance = $('#qty').val();

            var storage_codition = $('#storage_condition_temp option:selected').text();
            var storage_codition_val = $('#storage_condition_temp').val();
            var storage_qty = $('#storage_qty_temp').val();
            var location_id = $('#location_id_temp option:selected').text();
            var location_id_val = $('#location_id_temp').val();
            var stability_length = $('#stability_length_temp').val();
            var pull_days = $('#pull_days_temp').val();
            var tested_days = $('#tested_days_temp').val();
            var analysis_type = $('#analysis_type_temp option:selected').text();
            var analysis_type_val = $('#analysis_type_temp').val();
            var storage_balance_tmp = $('#storage_balance_tmp').val();
            var start_date = $('#initial_start_date').val();
            if (storage_codition_val == "" || storage_qty == "" || stability_length == "" || location_id_val == "" || pull_days == "" || tested_days == "" || analysis_type == "") {
                swal({
                    title: "Error",
                    text: 'Please enter all values first',
                    type: "error"
                }, function () {

                });
                return false;
            }

            storage_balance_tmp = storage_balance_tmp - parseFloat(storage_qty);
            if (parseFloat(storage_balance_tmp) < 0 || isNaN(parseFloat(storage_balance_tmp))) {
                swal({
                    title: "Error",
                    text: 'Total Quanitty in sample inventory can not be greate that ' + $('#qty').val(),
                    type: "error"
                }, function () {

                });
                return false;
            }
            $('#storage_balance_tmp').val(storage_balance_tmp);
            $.ajax({
                type: 'POST',
                url: site_url + "/stability_product/add_stabilit_transaction_html",
                data: {
                    is_edit: is_edit,
                    start_date: start_date,
                    storage_codition: storage_codition,
                    storage_codition_val: storage_codition_val,
                    no_of_sample: storage_qty,
                    schedule_pull_frequency: stability_length,
                    storage_location: location_id,
                    storage_location_val: location_id_val,
                    pull_days: pull_days,
                    tested_days: tested_days,
                    balance_qty: storage_balance_tmp,
                    stroage_total_quantity: $('#qty').val(),
                    analysis_type: analysis_type,
                    analysis_type_val: analysis_type_val,
                    stability_transaction_id: 0

                },
                success: function (data)
                {

                    $('.stability_childs').append(data);
                }
            });
        });
        $(document).on('click', '.remove_stability_rec', function (e) {
            $('#storage_balance_tmp').val($('#qty').val());
            var storage_balance_tmp = $('#storage_balance_tmp').val();
            $(this).closest('tr').remove();
            $('.stability_childs tr').each(function () {
                var obj = $(this);
                var storage_codition = $(this).find('.storage_condition').val();
                var storage_codition_val = $(this).find('.storage_condition').val();
                var location_id = $(this).find('.location_id').val();
                var location_id_val = $(this).find('.location_id').val();
                var storage_qty = $(this).find('.no_of_sample').val();
                var stability_length = $(this).find('.schedule_pull_frequency').val();
                var pull_days = $(this).find('.pull_days').val();
                var stability_transaction_id = $(this).find('.stability_transaction_id').val();
                var tested_days = $(this).find('.test_before_days').val();



                var start_date = $('#initial_start_date').val();
                storage_balance_tmp = storage_balance_tmp - parseFloat(storage_qty);

                var analysis_type_val = $(this).find('.analysis_type').val();

                $("#storage_condition_temp > option").each(function () {
                    if (this.value == storage_codition_val) {
                        storage_codition = this.text;
                    }
                });
                $("#location_id_temp > option").each(function () {
                    if (this.value == location_id_val) {
                        location_id = this.text;
                    }
                });
                $("#analysis_type_temp > option").each(function () {
                    if (this.value == analysis_type_val) {
                        analysis_type = this.text;
                    }
                });
                $.ajax({
                    type: 'POST',
                    url: site_url + "/stability_product/add_stabilit_transaction_html_after_delete",
                    data: {
                        is_edit: is_edit,
                        start_date: start_date,
                        storage_codition: storage_codition,
                        storage_codition_val: storage_codition_val,
                        no_of_sample: storage_qty,
                        schedule_pull_frequency: stability_length,
                        storage_location: location_id,
                        storage_location_val: location_id_val,
                        pull_days: pull_days,
                        tested_days: tested_days,
                        balance_qty: storage_balance_tmp,
                        stroage_total_quantity: $('#qty').val(),
                        analysis_type: analysis_type,
                        analysis_type_val: analysis_type_val,
                        stability_transaction_id: stability_transaction_id
                    },
                    success: function (data)
                    {
//                        console.log(data);
                        $('#storage_balance_tmp').val(storage_balance_tmp);
                        obj.replaceWith(data);
                    }
                });
            });
        });

        function pad(val, digits)
        {
            var a = val.toString().length;
            var zero = '';
            for (i = digits; i >= a; i--)
            {
                zero += '0';
            }
            return zero + val;
        }

        $('#status_master_id1').change(function () {
            $('#status_master_id').val($(this).val());
        });
        $('#client_id').change(function () {
            var material_type_id = $('#material_type_id').val();
            var client_id = $('#client_id').val();
            if (material_type_id !== '' && client_id !== '')
            {
                $.ajax({
                    type: 'POST',
                    url: site_url + "/Stability_product/get_client_product",
                    data: {
                        'material_type_id': material_type_id,
                        'client_id': client_id
                    },
                    success: function (data)
                    {
                        $('#client_product_id').html(data);
                    }
                });
            }
            if (client_id === '')
            {
                $('#client_product_id').html('<option value=""> - - - - - Select Product - - - - - </option>');
            }
        });
        $('#client_product_id').change(function ()  /// For selection of speficiation version when adding test
        {
            var client_product_id = $('#client_product_id').val();
            if (client_product_id !== '')
            {
                $.ajax({
                    type: 'POST',
                    url: site_url + "/Stability_product/get_specification_version",
                    data: {'client_product_id': client_product_id},
                    success: function (data)
                    {
                        $('#specification_version').html(data);
                    }
                });
            } else
            {
                $('#specification_version').html('<option value=""> - - - - - Select Specification Version - - - - - </option>');
            }

        });
        var date = new Date();
        var curr_date = date.getDate();
        var month = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        var curr_month = date.getMonth() + 1;
        var month_name = month[curr_month - 1];
        var curr_year = date.getFullYear();
        if (curr_date < 10)
            curr_date = "0" + curr_date;
        date = curr_date + "-" + month_name + "-" + curr_year;
        /* JQUERY VALIDATIONS */
        //$.noConflict();  
        $('#add_stability, #edit_stability').validate({
            rules: {
                stability_date: {
                    required: true
                },
                initial_start_date: {
                    required: true
                },
                stability_length: {
                    required: true
                },
                material_type_id: {
                    required: true
                },
                client_id: {
                    required: true,
                },
                client_product_id: {
                    required: true
                },
                arc_ref: {
                    required: true,
                },
                description: {
                    required: true
                },
                stability_reference: {
                    required: true,
                },
                batch_no: {
                    required: true
                },
                expiry_date: {
                    required: true
                },
                qty: {
                    required: true
                },
                menu_date: {
                    required: true
                },
                packsize: {
                    required: true
                },
                packtype: {
                    required: true
                },
                unit_master_id: {
                    required: true,
                },
                review: {
                    required: true
                }
            },
            messages: {
                stability_date: {
                    required: "Please select stability date"
                },
                initial_start_date: {
                    required: "Please select start date"
                },
                stability_length: {
                    required: "Please select stability length"
                },
                material_type_id: {
                    required: "Please select material type"
                },
                client_id: {
                    required: "Please select client",
                },
                client_product_id: {
                    required: "Please select client product"
                },
                arc_ref: {
                    required: "Please enter referenec no",
                },
                description: {
                    required: "Please enter description"
                },
                stability_reference: {
                    required: "Please enter stability reference",
                },
                batch_no: {
                    required: "Please enter batch no"
                },
                expiry_date: {
                    required: "Please enter expiry date"
                },
                qty: {
                    required: "Please enter quantity"
                },
                menu_date: {
                    required: "Please enter manufacturing date"
                },
                packsize: {
                    required: "Please enter packsize"
                },
                packtype: {
                    required: "Plaase enter pack type"
                },
                unit_master_id: {
                    required: "Unit is required",
                },
                review: {
                    required: "Please enter reason"
                }
            },
            highlight: function (element)
            {
                $(element).closest('div').addClass('has-error');
            },
            unhighlight: function (element)
            {
                $(element).closest('div').removeClass('has-error');
            },
            errorElement: 'span',
            errorClass: 'has-error',
            errorPlacement: function (error, element)
            {
                if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else {
                    error.insertAfter(element);
                }
            }
        });
        $("#add").click(function ()
        {

            if ($("#add_stability").valid()) {

                if ($('.stability_childs tr').length <= 0) {
                    swal({
                        title: "Error",
                        text: "Please enter atleast one stability record",
                        type: "error"
                    }, function () {

                    });
                    $('.stability_table').addClass('has-error');
                    return false;
                }

//                $("#add").attr('disabled', 'disabled');
                var form = $('#add_stability')[0];
                var formData = new FormData(form);




                var filesLength = document.getElementById('stability_reference_file').files.length;
                for (var i = 0; i < filesLength; i++) {
                    formData.append("stability_protocol_file[]", document.getElementById('stability_reference_file').files[i]);
                }

                $.ajax({
                    type: 'POST',
                    url: site_url + "/Stability_product/insert",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (data)
                    {
                        data = $.parseJSON(data);
                        if (data.status == 'TRUE')
                        {

                            $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                            $("html, body").animate({scrollTop: 0}, "slow");
                            setTimeout(function () {
//                                window.location = site_url + '/Stability_product/edit/' + data.stability_master_id;
                                window.location = site_url + '/Stability_product';
                                //                                        $('#sop_id').val(data.sop_id);
                            }, 3000);

                        } else {
                            $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving SOP Please try again later.</h4></div>");
                        }
////                        console.log(data);
//                        window.location = site_url + '/Stability_product/edit/' + data.stability_master_id;
                    }
                });
            } else {
                return false;
            }
        });
        $("#update").click(function ()
        {

            if ($("#edit_stability").valid())
            {

                if ($('.stability_childs tr').length <= 0) {
                    swal({
                        title: "Error",
                        text: "Please enter atleast one stability record",
                        type: "error"
                    }, function () {

                    });
                    $('.stability_table').addClass('has-error');
                    return false;
                }

//                $("#add").attr('disabled', 'disabled');
                var form = $('#edit_stability')[0];
                var formData = new FormData(form);




                var filesLength = document.getElementById('stability_reference_file').files.length;
                for (var i = 0; i < filesLength; i++) {
                    formData.append("stability_protocol_file[]", document.getElementById('stability_reference_file').files[i]);
                }

                $.ajax({
                    type: 'POST',
                    url: site_url + "/Stability_product/update",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (data)
                    {
                        data = $.parseJSON(data);
                        if (data.status == 'TRUE')
                        {

                            $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                            $("html, body").animate({scrollTop: 0}, "slow");
                            setTimeout(function () {
//                                window.location = site_url + '/Stability_product/edit/' + data.stability_master_id;
                                window.location = site_url + '/Stability_product';
//                                        $('#sop_id').val(data.sop_id);
                            }, 3000);

                        } else {
                            $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving SOP Please try again later.</h4></div>");
                        }
                    }
                });
            } else
                return false;
        });
    });
</script>