<!-- Content Wrapper. Contains page content -->
<style>
    .checkbox label span {
        margin-right: 10px;
    }

    .checkbox label {
        font-weight: 400 !important;

    }

    .checkbox input[type=checkbox], .checkbox-inline input[type=checkbox], .radio input[type=radio], .radio-inline input[type=radio] {
        position: absolute;
        margin-top: 4px \9;
        margin-left: -15px !important;
    }

    .multiselect-container > li {
        padding: 1px !important;
    }

    .multiselect-container {
        width: 800px;
    }

    .multiselect-container > li {
        padding: 1px !important;
        float: left;
        width: 266px;
    }

    .datetimepicker td.day, .datetimepicker th.switch, .datetimepicker th.prev, .datetimepicker th.next {
        width: 40px !important;
    }

    .datetimepicker table {
        width: 100% !important;
    }

    .dropdown-menu {
        min-width: 25%;
    }

    #testList ul {
        background-color: #eee;
        cursor: pointer;
        z-index: 111111111;
    }

    #testList ul li {
        padding: 12px;
    }

    #maintainenceList ul {
        background-color: #eee;
        cursor: pointer;
    }

    #maintainenceList ul li {
        padding: 12px;
    }

</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Edit OOS
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="oos_add" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <!--<div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>-->
                    <?php

                    function objectToArray($d)
                    {
                        if (is_object($d)) {
                            // Gets the properties of the given object
                            // with get_object_vars function
                            $d = get_object_vars($d);
                        }

                        if (is_array($d)) {
                            /*
                             * Return array converted to object
                             * Using __FUNCTION__ (Magic constant)
                             * for recursive call
                             */
                            return array_map(__FUNCTION__, $d);
                        } else {
                            // Return array
                            return $d;
                        }
                    }

                    function multiSearch(array $array, array $pairs)
                    {
                        $found = array();
                        foreach ($array as $aKey => $aVal) {
                            $coincidences = 0;
                            foreach ($pairs as $pKey => $pVal) {
                                if (array_key_exists($pKey, $aVal) && $aVal[$pKey] == $pVal) {
                                    $coincidences++;
                                }
                            }
                            if ($coincidences == count($pairs)) {
                                $found[$aKey] = $aVal;
                            }
                        }

                        return $found;
                    }

                    //                    $capa_documents_array = objectToArray($capa_documents);
                    //                    $capa_document = $capa_documents_array;

                    $documents_array = objectToArray($documents);


                    $details_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'details_files'));
                    $impact_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'impact_files'));
                    $client_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'client_files'));

                    $client_files_2 = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'client_files_2'));
                    $client_files_3 = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'client_files_3'));
                    $l1_calculation_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l1_calculation_files'));
                    $l1_power_fail_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l1_power_fail_files'));
                    $l1_instrument_fail_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l1_instrument_fail_files'));
                    $l1_incorrect_instrument_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l1_incorrect_instrument_files'));
                    $l1_testing_error_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l1_testing_error_files'));
                    $l1_other_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l1_other_files'));
                    $level_1_description_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'level_1_description_files'));


                    $l2_condition_sample_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_condition_sample_files'));
                    $l2_instrument_calibration_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_instrument_calibration_files'));
                    $l2_reagent_used_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_reagent_used_files'));
                    $l2_volume_solution_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_volume_solution_files'));
                    $l2_check_dilution_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_check_dilution_files'));
                    $l2_working_standard_check_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_working_standard_check_files'));
                    $l2_cst_plate_checked_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_cst_plate_checked_files'));
                    $l2_glassware_checked_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_glassware_checked_files'));
                    $l2_hplc_check_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_hplc_check_files'));
                    $l2_mothod_of_analysis_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_mothod_of_analysis_files'));
                    $l2_assay_failure_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_assay_failure_files'));
                    $l2_dissilution_failure_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_dissilution_failure_files'));
                    $l2_rs_impurity_failure_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_rs_impurity_failure_files'));
                    $l2_analyst_trained_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_analyst_trained_files'));
                    $l2_concern_conduct_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_concern_conduct_files'));
                    $l2_previous_issue_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_previous_issue_files'));
                    $l2_other_1_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_other_1_files'));
                    $level_2_description_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'level_2_description_files'));

                    $level_3_description_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'level_3_description_files'));


                    $oos_data = $oos_data[0];
                    ?>
                    <div class="all_main_data">
                        <div class="form-group">
                            <legend>Edit OOS - <?php echo $oos_data->reference_no; ?></legend>
                            <div class="input text required">
                                <label for="reference_no">Ref No.</label>
                                <input type="text" name="oos_id" id="oos_id" class="form-control hidden"
                                       value="<?php echo $oos_data->oos_master_id; ?>"/>
                                <input type="text" name="transaction_id" id="transaction_id" class="form-control hidden"
                                       value="<?php echo $oos_data->oos_transaction_id; ?>"/>
                                <input type="text" name="reference_no" class="form-control reference_no"
                                       id="reference_no" readonly="" value="<?php echo $oos_data->reference_no; ?>"/>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input text required">
                                <label for="discoverd_on">OOS Investigation Inititation Date</label>
                                <input type="text" name="discoverd_on" class="form-control discoverd_on datepick"
                                       id="discoverd_on" readonly=""
                                       value="<?php echo date('d-M-Y', strtotime($oos_data->discoverd_on)); ?>"/>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="occured_on">Incident Date and Time</label>
                                <?php
                                $occured_on = $oos_data->occured_on;
                                $occured_on = date('d-M-Y - H:i', strtotime($occured_on));
                                ?>
                                <input type="text" name="occured_on" class="form-control occured_on datetimepick"
                                       size="16" id="occured_on" readonly="" value="<?php echo $occured_on; ?>"/>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="testing_ref_no">Test Reference No.</label>
                                <input type="text" name="testing_ref_no"
                                       class="form-control testing_ref_no autocompletetext" id="testing_ref_no"
                                       value="<?php echo $oos_data->testing_ref_no; ?>"/>
                                <div id="testList"></div>
                            </div>
                        </div>
                        <br/>

                        <div class="form-group">
                            <div class="input text required">
                                <label for="product_name">Product Name</label>
                                <input type="text" name="product_name" class="form-control product_name"
                                       id="product_name" readonly="" value="<?php echo $product_name; ?>"/>
                            </div>
                        </div>
                        <br/>

                        <div class="form-group">
                            <div class="input text required">
                                <label for="batch_no">Batch No.</label>
                                <input type="text" name="batch_no" class="form-control batch_no" id="batch_no"
                                       readonly="" value="<?php echo $batch_no; ?>"/>
                            </div>
                        </div>
                        <br/>


                        <div class="form-group">
                            <div class="input text required">
                                <label for="expiry_date">Expiry Date</label>
                                <input type="text" name="expiry_date" class="form-control expiry_date" id="expiry_date"
                                       readonly="" value="<?php echo $expiry_date; ?>"/>
                            </div>
                        </div>

                        <br/>

                        <div class="form-group">
                            <div class="input text required">
                                <label for="maintainence_ref_no">Equipment Affected</label>
                                <input type="text" name="maintainence_ref_no"
                                       class="form-control maintainence_ref_no autocompletetext"
                                       id="maintainence_ref_no" value="<?php echo $oos_data->maintainence_ref_no; ?>"/>
                                <div id="maintainenceList"></div>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="equipment_details">Equipment Details</label>
                                <input type="text" name="equipment_details" class="form-control equipment_details"
                                       id="equipment_details" readonly="" value="<?php echo $equipment_details; ?>"/>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="impact">System/Process Affected</label>
                                <!--<textarea id="impact" name="impact" class="form-control impact"><?php echo $oos_data->impact; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("impact", $oos_data->impact); ?>
                                <input type="file" id="impact_files" name="impact_files" class="form-control" multiple>
                                <?php
                                if (!empty($impact_files)) {
                                    foreach ($impact_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/impact_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/impact_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  "
                                                . " <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/impact_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' />";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/impact_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  />  ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="input textarea">
                            <label for="details">Details of OOS<span style="color:#7fc02c;">(Give detailed description of the OOS.)</span></label>
                            <!--<textarea id="details" name="details" class="form-control details"><?php echo $oos_data->details; ?></textarea>-->
                            <?php echo $this->ckeditor->editor("details", $oos_data->details); ?>
                            <input type="file" id="details_files" name="details_files" class="form-control" multiple>
                            <?php
                            if (!empty($details_files)) {
                                foreach ($details_files as $key => $doc) {
                                    if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/details_files/' . $doc['name']))) {
                                        echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/details_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/details_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' />";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    } else {
                                        echo "<br /><a  style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/details_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  />";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    }
                                }
                            }
                            ?>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input textarea">
                                <label for="details">Client Notified?<span style="color:#7fc02c;">(Select by which medium client was notified?)</span></label>
                                <br/>
                                <?php
                                $checked = '';
                                if ($oos_data->client_notify_by_email == 1) {
                                    $checked = "checked=''";
                                }
                                if ($oos_data->client_notify_email_date != '0000-00-00 00:00:00') {
                                    $oos_data->client_notify_email_date = date('d-M-Y - H:i', strtotime($oos_data->client_notify_email_date));
                                } else {
                                    $oos_data->client_notify_email_date = "";
                                }
                                ?>
                                <input <?php echo $checked; ?> type="checkbox" value="1" id="client_notify_by_email"
                                                               name="client_notify_by_email"> : By Email
                                <label>
                                    Date and Time:
                                </label>
                                <input type="text" readonly="" size="16" class="form-control datetimepick"
                                       name="client_notify_email_date" id="client_notify_email_date"
                                       value="<?php echo $oos_data->client_notify_email_date; ?>">
                            </div>

                            <br/>
                            <div class="input textarea">
                                <?php
                                $checked = '';
                                if ($oos_data->client_notify_phone == 1) {
                                    $checked = "checked=''";
                                }
                                if ($oos_data->client_notify_phone_date != '0000-00-00 00:00:00') {
                                    $oos_data->client_notify_phone_date = date('d-M-Y - H:i', strtotime($oos_data->client_notify_phone_date));
                                } else {
                                    $oos_data->client_notify_phone_date = "";
                                }
                                ?>
                                <input <?php echo $checked; ?> type="checkbox" value="1" id="client_notify_phone"
                                                               name="client_notify_phone"> : By Phone
                                <label>
                                    Date and Time:
                                </label>
                                <input type="text" readonly="" size="16" class="form-control datetimepick"
                                       name="client_notify_phone_date" id="client_notify_phone_date"
                                       value="<?php echo $oos_data->client_notify_phone_date; ?>">
                            </div>
                            <br/>

                        </div>
                        <br/>
                        <br/>
                        <div class="input textarea" style="display: none;">
                            <label for="details">is client approval required?</label>
                            <?php
                            $checked1 = "checked='checked'";
                            $checked2 = "";
                            $style = "display:none;";
                            if ($oos_data->client_approval_required == 1) {
                                $checked2 = "checked='checked'";
                                $checked1 = "";
                                $style = "";
                            }
                            ?>
                            <div class="col-md-12">
                                <input type="radio" name="client_approval_required" id="client_approval_required"
                                       value="0" <?php echo $checked1; ?> /> No
                                <input type="radio" name="client_approval_required" id="client_approval_required"
                                       value="1" <?php echo $checked2; ?> /> Yes
                            </div>
                        </div>
                        <br/>

                        <div class="input textarea show_client_approval" style="<?php echo $style; ?>">

                            <label>
                                Client Comment
                            </label>
                            <!--<textarea id="approval_description" name="approval_description" class="form-control"><?php echo $oos_data->approval_description; ?></textarea>-->
                            <?php echo $this->ckeditor->editor("approval_description", $oos_data->approval_description); ?>
                            <input type="file" id="client_files" name="client_files" class="form-control" multiple>
                            <?php
                            if (!empty($client_files)) {
                                foreach ($client_files as $key => $doc) {
                                    if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/client_files/' . $doc['name']))) {
                                        echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/client_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/client_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    } else {
                                        echo "<br /><a style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/client_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    }
                                }
                            }
                            ?>
                        </div>
                    </div>
                    <br/>
                    <hr size="2"/>
                    <div class="primary_investigation">
                        <legend style="color: #33338c;font-weight: bold;"> Phase Ia Investigation</legend>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l1_calculation">Calculation Error</label>
                                <!--<textarea name="l1_calculation" class="form-control l1_calculation" id="l1_calculation"><?php echo $oos_data->l1_calculation; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l1_calculation", $oos_data->l1_calculation); ?>
                                <input type="file" id="l1_calculation_files" name="l1_calculation_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l1_calculation_files)) {
                                    foreach ($l1_calculation_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l1_calculation_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l1_calculation_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l1_calculation_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l1_calculation_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  />";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l1_power_fail">Power Failure</label>
                                <!--<textarea name="l1_power_fail" class="form-control l1_power_fail" id="l1_power_fail"><?php echo $oos_data->l1_power_fail; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l1_power_fail", $oos_data->l1_power_fail); ?>
                                <input type="file" id="l1_power_fail_files" name="l1_power_fail_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l1_power_fail_files)) {
                                    foreach ($l1_power_fail_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l1_power_fail_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l1_power_fail_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l1_power_fail_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l1_power_fail_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l1_instrument_fail">Instrument Failure</label>
                                <!--<textarea name="l1_instrument_fail" class="form-control l1_instrument_fail" id="l1_instrument_fail"><?php echo $oos_data->l1_instrument_fail; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l1_instrument_fail", $oos_data->l1_instrument_fail); ?>
                                <input type="file" id="l1_instrument_fail_files" name="l1_instrument_fail_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l1_instrument_fail_files)) {
                                    foreach ($l1_instrument_fail_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l1_instrument_fail_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l1_instrument_fail_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l1_instrument_fail_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l1_instrument_fail_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l1_incorrect_instrument">Incorrect Instrument Parameters</label>
                                <!--<textarea name="l1_incorrect_instrument" class="form-control l1_incorrect_instrument" id="l1_incorrect_instrument"><?php echo $oos_data->l1_incorrect_instrument; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l1_incorrect_instrument", $oos_data->l1_incorrect_instrument); ?>
                                <input type="file" id="l1_incorrect_instrument_files"
                                       name="l1_incorrect_instrument_files" class="form-control" multiple>
                                <?php
                                if (!empty($l1_incorrect_instrument_files)) {
                                    foreach ($l1_incorrect_instrument_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l1_incorrect_instrument_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l1_incorrect_instrument_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l1_incorrect_instrument_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l1_incorrect_instrument_files/' . $doc['name']) . "'>" . $doc['name'] . " </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l1_testing_error">Testing Errors</label>
                                <!--<textarea name="l1_testing_error" class="form-control l1_testing_error" id="l1_testing_error"><?php echo $oos_data->l1_testing_error; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l1_testing_error", $oos_data->l1_testing_error); ?>
                                <input type="file" id="l1_testing_error_files" name="l1_testing_error_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l1_testing_error_files)) {
                                    foreach ($l1_testing_error_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l1_testing_error_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l1_testing_error_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l1_testing_error_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l1_testing_error_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l1_otehr">Other</label>
                                <!--<textarea name="l1_other" class="form-control l1_other" id="l1_other"><?php echo $oos_data->l1_other; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l1_other", $oos_data->l1_other); ?>
                                <input type="file" id="l1_other_files" name="l1_other_files" class="form-control"
                                       multiple>
                                <?php
                                if (!empty($l1_other_files)) {
                                    foreach ($l1_other_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l1_other_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l1_other_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l1_other_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l1_other_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="level_1_analyst">Analyzed By</label>
                                <select class="form-control level_1_analyst multiselect-ui" name="level_1_analyst[]"
                                        required="true" id="level_1_analyst" multiple="multiple">

                                    <?php
                                    $level_1_analysts = explode(",", $oos_data->level_1_analyst);
                                    foreach ($users as $u) {
                                        if (in_array($u->id, $level_1_analysts)) {
                                            echo "<option selected='' value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                        } else {
                                            echo "<option value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="level_1_description">Summery of the investigation</label>
                                <!--<textarea name="level_1_description" class="form-control level_1_description" id="level_1_description"><?php echo $oos_data->level_1_description; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("level_1_description", $oos_data->level_1_description); ?>
                                <input type="file" id="level_1_description_files" name="level_1_description_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($level_1_description_files)) {
                                    foreach ($level_1_description_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/level_1_description_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/level_1_description_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/level_1_description_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/level_1_description_files/' . $doc['name']) . "'>" . $doc['name'] . " </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>

                    </div>

                    <?php if ($oos_data->is_level_1_approved == 1) { ?>
                        <hr size="2"/>
                        <div class="form-group level_2_required">
                            <div class="input text required">

                                <?php
                                $checked1 = "checked='checked'";
                                $checked2 = "";
                                $style = "display:none;";
                                if ($oos_data->level_2_required == 1) {
                                    $checked2 = "checked='checked'";
                                    $checked1 = "";
                                    $style = "";
                                }
                                ?>
                                <label for="level_2_required">Is Further Investigation required? </label>
                                <input type="radio" name="level_2_required" id="level_2_required"
                                       value="0" <?php echo $checked1; ?>/> No
                                <input type="radio" name="level_2_required" id="level_2_required"
                                       value="1" <?php echo $checked2; ?> /> Yes
                            </div>
                        </div>
                        <br/>
                        <?php
                    } else {
                        $style = "display:none;";
                    }
                    ?>
                    <div class="secondary_investigation" style="<?php echo $style; ?>">
                        <legend style="color: #33338c;font-weight: bold;"> Phase Ib Investigation</legend>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_condition_sample">Checked Condition of Solutions</label>
                                <!--<textarea name="l2_condition_sample" class="form-control l2_condition_sample" id="l2_condition_sample"><?php echo $oos_data->l2_condition_sample; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_condition_sample", $oos_data->l2_condition_sample); ?>
                                <input type="file" id="l2_condition_sample_files" name="l2_condition_sample_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_condition_sample_files)) {
                                    foreach ($l2_condition_sample_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_condition_sample_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_condition_sample_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_condition_sample_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_condition_sample_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>

                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_instrument_calibration">Check instrument calibration,operation and
                                    malfunction.</label>
                                <!--<textarea name="l2_instrument_calibration" class="form-control l2_instrument_calibration" id="l2_instrument_calibration"><?php echo $oos_data->l2_instrument_calibration; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_instrument_calibration", $oos_data->l2_instrument_calibration); ?>
                                <input type="file" id="l2_instrument_calibration_files"
                                       name="l2_instrument_calibration_files" class="form-control" multiple>
                                <?php
                                if (!empty($l2_instrument_calibration_files)) {
                                    foreach ($l2_instrument_calibration_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_instrument_calibration/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_instrument_calibration/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_instrument_calibration.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_instrument_calibration/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_reagent_used">Reagent used for analysis</label>
                                <!--<textarea name="l2_reagent_used" class="form-control l2_reagent_used" id="l2_reagent_used"><?php echo $oos_data->l2_reagent_used; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_reagent_used", $oos_data->l2_reagent_used); ?>
                                <input type="file" id="l2_reagent_used_files" name="l2_reagent_used_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_reagent_used_files)) {
                                    foreach ($l2_reagent_used_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_reagent_used_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_reagent_used_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_reagent_used_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_reagent_used_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_volume_solution">Volumetric standard solution</label>
                                <!--<textarea name="l2_volume_solution" class="form-control l2_volume_solution" id="l2_volume_solution"><?php echo $oos_data->l2_volume_solution; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_volume_solution", $oos_data->l2_volume_solution); ?>
                                <input type="file" id="l2_volume_solution_files" name="l2_volume_solution_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_volume_solution_files)) {
                                    foreach ($l2_volume_solution_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_volume_solution_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_volume_solution_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_volume_solution_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_volume_solution_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_check_dilution">Check for dilution and dilution techniques, calculation,
                                    weighting tier values and readings</label>
                                <!--<textarea name="l2_check_dilution" class="form-control l2_check_dilution" id="l2_check_dilution"><?php echo $oos_data->l2_check_dilution; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_check_dilution", $oos_data->l2_check_dilution); ?>
                                <input type="file" id="l2_check_dilution_files" name="l2_check_dilution_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_check_dilution_files)) {
                                    foreach ($l2_check_dilution_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_check_dilution_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_check_dilution_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_check_dilution_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_check_dilution_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_working_standard_check">Working standard check</label>
                                <!--<textarea name="l2_working_standard_check" class="form-control l2_working_standard_check" id="l2_working_standard_check"><?php echo $oos_data->l2_working_standard_check; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_working_standard_check", $oos_data->l2_working_standard_check); ?>
                                <input type="file" id="l2_working_standard_check_files"
                                       name="l2_working_standard_check_files" class="form-control" multiple>
                                <?php
                                if (!empty($l2_working_standard_check_files)) {
                                    foreach ($l2_working_standard_check_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_working_standard_check_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_working_standard_check_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_working_standard_check_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_working_standard_check_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_cst_plate_checked">Chromatograms/spectrums/TLC plates checked</label>
                                <!--<textarea name="l2_cst_plate_checked" class="form-control l2_cst_plate_checked" id="l2_cst_plate_checked"><?php echo $oos_data->l2_cst_plate_checked; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_cst_plate_checked", $oos_data->l2_cst_plate_checked); ?>
                                <input type="file" id="l2_cst_plate_checked_files" name="l2_cst_plate_checked_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_cst_plate_checked_files)) {
                                    foreach ($l2_cst_plate_checked_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_cst_plate_checked_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_cst_plate_checked_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_cst_plate_checked_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_cst_plate_checked_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_glassware_checked">Glassware checked for its accuracy and
                                    calibration</label>
                                <!--<textarea name="l2_glassware_checked" class="form-control l2_glassware_checked" id="l2_glassware_checked"><?php echo $oos_data->l2_glassware_checked; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_glassware_checked", $oos_data->l2_glassware_checked); ?>
                                <input type="file" id="l2_glassware_checked_files" name="l2_glassware_checked_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_glassware_checked_files)) {
                                    foreach ($l2_glassware_checked_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_glassware_checked_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_glassware_checked_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_glassware_checked_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_glassware_checked_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_hplc_check">System stability checks(HPLC/GC)</label>
                                <!--<textarea name="l2_hplc_check" class="form-control l2_hplc_check" id="l2_hplc_check"><?php echo $oos_data->l2_hplc_check; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_hplc_check", $oos_data->l2_hplc_check); ?>
                                <input type="file" id="l2_hplc_check_files" name="l2_hplc_check_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_hplc_check_files)) {
                                    foreach ($l2_hplc_check_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_hplc_check_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_hplc_check_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_hplc_check_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_hplc_check_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_mothod_of_analysis">Checked for method of analysis followed</label>
                                <!--<textarea name="l2_mothod_of_analysis" class="form-control l2_mothod_of_analysis" id="l2_mothod_of_analysis"><?php echo $oos_data->l2_mothod_of_analysis; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_mothod_of_analysis", $oos_data->l2_mothod_of_analysis); ?>
                                <input type="file" id="l2_mothod_of_analysis_files" name="l2_mothod_of_analysis_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_mothod_of_analysis_files)) {
                                    foreach ($l2_mothod_of_analysis_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_mothod_of_analysis_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_mothod_of_analysis_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_mothod_of_analysis_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_mothod_of_analysis_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_assay_failure">For Assay Failure</label>
                                <!--<textarea name="l2_assay_failure" class="form-control l2_assay_failure" id="l2_assay_failure"><?php echo $oos_data->l2_assay_failure; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_assay_failure", $oos_data->l2_assay_failure); ?>
                                <input type="file" id="l2_assay_failure_files" name="l2_assay_failure_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_assay_failure_files)) {
                                    foreach ($l2_assay_failure_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_assay_failure_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_assay_failure_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_assay_failure_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_assay_failure_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_dissilution_failure">For dissolution Failure</label>
                                <!--<textarea name="l2_dissilution_failure" class="form-control l2_dissilution_failure" id="l2_dissilution_failure"><?php echo $oos_data->l2_dissilution_failure; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_dissilution_failure", $oos_data->l2_dissilution_failure); ?>
                                <input type="file" id="l2_dissilution_failure_files" name="l2_dissilution_failure_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_dissilution_failure_files)) {
                                    foreach ($l2_dissilution_failure_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_dissilution_failure_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_dissilution_failure_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_dissilution_failure_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_dissilution_failure_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_rs_impurity_failure">For RS/Impurity Failure</label>
                                <!--<textarea name="l2_rs_impurity_failure" class="form-control l2_rs_impurity_failure" id="l2_rs_impurity_failure"><?php echo $oos_data->l2_rs_impurity_failure; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_rs_impurity_failure", $oos_data->l2_rs_impurity_failure); ?>
                                <input type="file" id="l2_rs_impurity_failure_files" name="l2_rs_impurity_failure_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_rs_impurity_failure_files)) {
                                    foreach ($l2_rs_impurity_failure_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_rs_impurity_failure_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_rs_impurity_failure_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_rs_impurity_failure_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_rs_impurity_failure_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>

                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_analyst_trained">The analyst is trained on the method</label>
                                <!--<textarea name="l2_analyst_trained" class="form-control l2_analyst_trained" id="l2_analyst_trained"><?php echo $oos_data->l2_analyst_trained; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_analyst_trained", $oos_data->l2_analyst_trained); ?>
                                <input type="file" id="l2_analyst_trained_files" name="l2_analyst_trained_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_analyst_trained_files)) {
                                    foreach ($l2_analyst_trained_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_analyst_trained_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_analyst_trained_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_analyst_trained_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_analyst_trained_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_concern_conduct">Any concern with environmental temperature/humidity
                                    within the area whilst the test was conducted.</label>
                                <!--<textarea name="l2_concern_conduct" class="form-control l2_concern_conduct" id="l2_concern_conduct"><?php echo $oos_data->l2_concern_conduct; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_concern_conduct", $oos_data->l2_concern_conduct); ?>
                                <input type="file" id="l2_concern_conduct_files" name="l2_concern_conduct_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_concern_conduct_files)) {
                                    foreach ($l2_concern_conduct_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_concern_conduct_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_concern_conduct_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_concern_conduct_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_concern_conduct_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_previous_issue">Any Previous Issues?</label>
                                <!--<textarea name="l2_previous_issue" class="form-control l2_previous_issue" id="l2_previous_issue"><?php echo $oos_data->l2_previous_issue; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_previous_issue", $oos_data->l2_previous_issue); ?>
                                <input type="file" id="l2_previous_issue_files" name="l2_previous_issue_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($l2_previous_issue_files)) {
                                    foreach ($l2_previous_issue_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_previous_issue_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_previous_issue_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_previous_issue_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_previous_issue_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l2_other_1">Other</label>
                                <!--<textarea name="l2_other_1" class="form-control l2_other_1" id="l2_other_1"><?php echo $oos_data->l2_other_1; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("l2_other_1", $oos_data->l2_other_1); ?>
                                <input type="file" id="l2_other_1_files" name="l2_other_1_files" class="form-control"
                                       multiple>
                                <?php
                                if (!empty($l2_other_1_files)) {
                                    foreach ($l2_other_1_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/l2_other_1_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_other_1_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/l2_other_1_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/l2_other_1_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="input textarea show_client_approval">

                            <label>
                                Client Comment
                            </label>
                            <!--<textarea id="approval_description_2" name="approval_description_2" class="form-control"><?php echo $oos_data->approval_description_2; ?></textarea>-->
                            <?php echo $this->ckeditor->editor("approval_description_2", $oos_data->approval_description_2); ?>
                            <input type="file" id="client_files_2" name="client_files_2" class="form-control" multiple>
                            <?php
                            if (!empty($client_files_2)) {
                                foreach ($client_files_2 as $key => $doc) {
                                    if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/client_files_2/' . $doc['name']))) {
                                        echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/client_files_2/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/client_files_2.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    } else {
                                        echo "<br /><a style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/client_files_2/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    }
                                }
                            }
                            ?>
                        </div>

                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="level_2_analyst">Analyzed By</label>
                                <select class="form-control level_2_analyst multiselect-ui" name="level_2_analyst[]"
                                        required="true" id="level_2_analyst" multiple="multiple">

                                    <?php
                                    $level_2_analysts = explode(",", $oos_data->level_2_analyst);
                                    foreach ($users as $u) {
                                        if (in_array($u->id, $level_2_analysts)) {
                                            echo "<option selected='' value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                        } else {
                                            echo "<option value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="level_2_description">Summery of the investigation</label>
                                <!--<textarea name="level_2_description" class="form-control level_2_description" id="level_2_description"><?php echo $oos_data->level_2_description; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("level_2_description", $oos_data->level_2_description); ?>
                                <input type="file" id="level_2_description_files" name="level_2_description_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($level_2_description_files)) {
                                    foreach ($level_2_description_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/level_2_description_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/level_2_description_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/level_2_description_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/level_2_description_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>


                    </div>

                    <?php if ($oos_data->is_level_2_approved == 1) { ?>
                        <hr size="2"/>
                        <div class="form-group level_3_required">
                            <div class="input text required">
                                <?php
                                $checked1 = "checked='checked'";
                                $checked2 = "";
                                $style = "display:none;";
                                if ($oos_data->level_3_required == 1) {
                                    $checked2 = "checked='checked'";
                                    $checked1 = "";
                                    $style = "";
                                }
                                ?>
                                <label for="level_3_required">Is Further Investigation required? </label>
                                <input type="radio" name="level_3_required" id="level_3_required"
                                       value="0" <?php echo $checked1; ?> /> No
                                <input type="radio" name="level_3_required" id="level_3_required"
                                       value="1" <?php echo $checked2; ?> /> Yes
                            </div>
                        </div>
                        <?php
                    } else {
                        $style = "display:none;";
                    }
                    ?>
                    <br/>
                    <div class="tertiary_investigation" style="<?php echo $style; ?>">
                        <legend style="color: #33338c;font-weight: bold;"> Phase II Investigation</legend>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="level_3_description">Investigation Description ( Hypothesis Analysis
                                    )</label>
                                <!--<textarea name="level_3_description" class="form-control level_3_description" id="level_3_description"><?php echo $oos_data->level_3_description; ?></textarea>-->
                                <?php echo $this->ckeditor->editor("level_3_description", $oos_data->level_3_description); ?>
                                <input type="file" id="level_3_description_files" name="level_3_description_files"
                                       class="form-control" multiple>
                                <?php
                                if (!empty($level_3_description_files)) {
                                    foreach ($level_3_description_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/level_3_description_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/level_3_description_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/level_3_description_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/level_3_description_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>
                        <div class="input textarea show_client_approval">

                            <label>
                                Client Comment
                            </label>
                            <!--<textarea id="approval_description_3" name="approval_description_3" class="form-control"><?php echo $oos_data->approval_description_3; ?></textarea>-->
                            <?php echo $this->ckeditor->editor("approval_description_3", $oos_data->approval_description_3); ?>
                            <input type="file" id="client_files_3" name="client_files_3" class="form-control" multiple>
                            <?php
                            if (!empty($client_files_3)) {
                                foreach ($client_files_3 as $key => $doc) {
                                    if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/client_files_3/' . $doc['name']))) {
                                        echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/client_files_3/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/client_files_3.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' /> ";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    } else {
                                        echo "<br /><a style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/client_files_3/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  /> ";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    }
                                }
                            }
                            ?>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="level_3_analyst">Analyzed By</label>
                                <select class="form-control level_3_analyst multiselect-ui" name="level_3_analyst[]"
                                        required="true" id="level_3_analyst" multiple="multiple">

                                    <?php
                                    $level_3_analysts = explode(",", $oos_data->level_3_analyst);
                                    foreach ($users as $u) {
                                        if (in_array($u->id, $level_3_analysts)) {
                                            echo "<option selected='' value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                        } else {
                                            echo "<option value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <br/>

                    </div>

                    <br/>

                    <?php
                    $style = "display:none;";
                    if ($oos_data->is_level_1_approved == 1 && $oos_data->level_2_required == 0 && $oos_data->level_3_required == 0) {
                        $style = "";
                    }
                    if ($oos_data->is_level_1_approved == 1 && $oos_data->is_level_2_approved == 1 && $oos_data->level_3_required == 0) {
                        $style = "";
                    }
                    if ($oos_data->is_level_1_approved == 1 && $oos_data->is_level_2_approved == 1 && $oos_data->is_level_3_approved == 1) {
                        $style = "";
                    }
                    ?>
                    <div class="capa_section" style="<?php echo $style; ?>">
                        <div class="form-group">
                            <div class="input text required">
                                <label for="capa_action">Is proposed preventive action required? </label>
                                <?php
                                $checked1 = "checked='checked'";
                                $checked2 = "";
                                $style = "display:none;";
                                $old_checked = 0;
                                $capa_id = 0;
                                $is_capa_changed = 0;
                                if ($oos_data->is_capa_required == 1) {
                                    $old_checked = 1;
                                    $checked2 = "checked='checked'";
                                    $checked1 = "";
                                    $style = "";
                                    if (!empty($capa_details)) {
                                        $capa_id = $capa_details[0]->capa_master_id;
                                    } else {
                                        $capa_id = 0;
                                        $old_checked = 0;
                                    }
                                }
                                ?>
                                <input name="old_capa_ref_no" id="old_capa_ref_no" class="form-control hidden"
                                       value="<?php echo $old_checked; ?>"/>
                                <input type="radio" name="is_capa_required" id="is_capa_required"
                                       value="0" <?php echo $checked1; ?>/> No
                                <input type="radio" name="is_capa_required" id="is_capa_required"
                                       value="1" <?php echo $checked2; ?> /> Yes
                            </div>
                        </div>
                        <br/>
                        <div class="show_capa" style="<?php echo $style; ?>">
                            <div class="form-group">
                                <div class="input text required">
                                    <label for="capa_ref_no">CAPA Ref No.<span style="color:#bd2121;">(Tentative, May change upon save.)</span></label>
                                    <input type="text" name="capa_ref_no" class="form-control capa_ref_no"
                                           id="capa_ref_no" readonly="" value="<?php echo $capa_ref_no; ?>"/>
                                    <input name="capa_id" id="capa_id" class="form-control hidden"
                                           value="<?php echo $capa_id; ?>"/>
                                    <input name="is_capa_changed" id="is_capa_changed" class="form-control hidden"
                                           value="0"/>
                                </div>
                            </div>
                            <br/>

                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Action Owner</th>
                                    <th>CAPA Document</th>
                                    <th>Target Closure Date.</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody class="capa_rows">

                                <?php
                                $saved = "false";
                                if (!empty($capa_details)) {
                                    $saved = "true";
                                    foreach ($capa_details as $capa) {
                                        ?>
                                        <tr>
                                            <td>
                                                <input type="text" class="form-control hidden capa_trans_id"
                                                       name="capa_trans_id[]" value="<?php echo $capa->id; ?>"/>
                                                <input type="text" class="form-control capa_action" name="capa_action[]"
                                                       value="<?php echo $capa->capa_text; ?>"/>
                                            </td>
                                            <td>
                                                <select class="form-control capa_owner" name="capa_owner[]" value=""
                                                        id="capa_owner">
                                                    <option value=""> ---- Select User ----</option>
                                                    <option style='text-align:center;' value='' disabled>
                                                        ----------------------------------
                                                    </option>
                                                    <?php
                                                    $prev = "";
                                                    foreach ($users as $u) {
                                                        if ($prev == "") {
                                                            $prev = $u->department_name;
                                                        }
                                                        if ($prev != $u->department_name) {
                                                            echo "<option style='text-align:center;' value='' disabled> ---------------------------------- </option>";
                                                        }
                                                        if ($capa->capa_owner == $u->id) {

                                                            echo "<option selected='' value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                                        } else {
                                                            echo "<option value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                                        }
                                                        $prev = $u->department_name;
                                                    }
                                                    ?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="file" name="capa_document[]"
                                                       class="form-control capa_document">
                                                <br/>

                                                <?php

                                                $capa_documents = $this->Oos_model->get_oos_capa_documents_transaction($capa->id);
                                                $capa_documents_array = objectToArray($capa_documents);
                                                $capa_document = $capa_documents_array;

                                                if (!empty($capa_document)) {
                                                    foreach ($capa_document as $key => $doc) {
                                                        if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/capa_document/' . $doc['name']))) {
                                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/capa_document/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/Incident' . $incidents_data->id . '/capa_document.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' />";
                                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                                        } else {
                                                            echo "<br /><a style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('OOS/Incident/' . $oos_data->id . '/capa_document/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  />";
                                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                                        }
                                                    }
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control datepick closure_date"
                                                       name="closure_date[]"
                                                       value="<?php echo date('d-M-Y', strtotime($capa->target_date)); ?>"
                                                       readonly=""/>
                                            </td>

                                            <td>
                                                <input type="button" value="Add CAPA" class="btn btn-success add_capa"/>
                                                <input type="button" value="Remove CAPA"
                                                       class="btn btn-danger remove_capa_data"
                                                       data-id="<?php echo $capa->id; ?>"/>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td>
                                            <input type="text" class="form-control hidden capa_trans_id"
                                                   name="capa_trans_id[]" value=""/>
                                            <input type="text" class="form-control capa_action" name="capa_action[]"
                                                   value=""/>
                                        </td>
                                        <td>
                                            <select class="form-control capa_owner" name="capa_owner[]" value=""
                                                    id="capa_owner">
                                                <option value=""> ---- Select User ----</option>
                                                <option style='text-align:center;' value='' disabled>
                                                    ----------------------------------
                                                </option>
                                                <?php
                                                $prev = "";
                                                foreach ($users as $u) {
                                                    if ($prev == "") {
                                                        $prev = $u->department_name;
                                                    }
                                                    if ($prev != $u->department_name) {
                                                        echo "<option style='text-align:center;' value='' disabled> ---------------------------------- </option>";
                                                    }

                                                    echo "<option value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";

                                                    $prev = $u->department_name;
                                                }
                                                ?>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="file" name="capa_document[]"
                                                   class="form-control capa_document">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control datepick closure_date"
                                                   name="closure_date[]" value="" readonly=""/>
                                        </td>

                                        <td>
                                            <input type="button" value="Add CAPA" class="btn btn-success add_capa"/>
                                            <input type="button" value="Remove CAPA"
                                                   class="btn btn-danger remove_capa hidden"/>
                                        </td>
                                    </tr>
                                <?php } ?>
                                </tbody>

                            </table>
                            <?php
                           /* if (!empty($capa_document)) {
                                foreach ($capa_document as $key => $doc) {
                                    if (getMimeType(base_url('uploads/OOS/' . $oos_data->id . '/capa_document/' . $doc['name']))) {
                                        echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/OOS/' . $oos_data->id . '/capa_document/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/OOS' . $oos_data->id . '/capa_document.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' />";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    } else {
                                        echo "<br /><a style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/OOS/' . $oos_data->id . '/capa_document/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  />";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    }
                                }
                            }*/
                            ?>
                        </div>
                    </div>
                    <br/>
                    <div class="box-footer">

                        <div class="left show_submit" style="display: inline;">

                            <a href="<?php echo site_url(); ?>oos_master" class="btn btn-primary">Back</a>
                            <button class="btn btn-success" type="button" class="add" id="add">Submit</button>
                        </div>
                        <br/><br/>
                        <div class="input textarea">
                            <label for="review">Review</label>
                            <input type="button" id="history_btn" data-toggle="collapse" data-target="#review_history"
                                   class="btn btn-primary history_btn" style="margin-left: 50px;margin-bottom: 10px;"
                                   value="History">
                            <textarea id="review" name="review" class="form-control"></textarea>

                            <span class="help-block err_msg"
                                  style="display: none; color: #a94442;">Review Required</span>
                        </div>
                        <br/>
                        <div class="right" style="display: inline;">
                            <?php
                            $show_submit = true;
                            $level = "1";
                            $is_previous_approved = 0;
                            if ($oos_data->is_level_1_approved == "1") {
                                $level = "2";
                                $is_previous_approved = 1;
                            }
                            if ($oos_data->is_level_2_approved == "1") {
                                $level = "3";
                                $is_previous_approved = 1;
                            }
                            if ($oos_data->is_level_3_approved == "1") {
                                $level = "3";
                                $is_previous_approved = 1;
                            }
                            ?>
                            <input type="text" class="form-control level hidden" id="level" name="level"
                                   value="<?php echo $level; ?>"/>
                            <input type="text" class="form-control is_previous_approved hidden"
                                   id="is_previous_approved" name="is_previous_approved"
                                   value="<?php echo $is_previous_approved; ?>"/>
                            <?php
                            //                            print_r($permissions);
                            $c_user = $this->session->userdata('id');
                            $created_by = $oos_data->created_by;
                            if ($oos_data->is_level_1_approved == "0") {
//                                echo "came here at level 1";
                                if ($oos_data->is_in_review == 0 && $oos_data->is_in_for_approvel == 0 && $oos_data->is_approved == 0) {
                                    ?>
                                    <input type="button" id="send_for_review"
                                           class="btn btn-success btn-lg send_for_review"
                                           style="float :right;margin-right: 100px" value="Send For Review">
                                    <?php
                                } else if (($c_user !== $created_by || $c_user == 1) && $permissions->review_doc == 1 && $oos_data->is_in_review == 1 && $oos_data->is_in_for_approvel == 0 && $oos_data->is_approved == 0) {
                                    $show_submit = false;
                                    ?>
                                    <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                           class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                    <input type="button" id="send_for_approve"
                                           class="btn btn-success btn-lg send_for_approve"
                                           style="float :right;margin-right: 100px" value="Send For Approval">

                                    <?php
                                } else if (($c_user !== $created_by || $c_user == 1) && $permissions->approve_doc == 1 && $oos_data->is_in_review == 0 && $oos_data->is_in_for_approvel == 1 && $oos_data->is_approved == "0") {
                                    $show_submit = false;
                                    ?>
                                    <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                           class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                    <input type="button" id="confirm_review"
                                           class="btn btn-success btn-lg confirm_review"
                                           style="float :right;margin-right: 100px" value="Approve">
                                    <?php
                                }
                            } else if ($oos_data->is_level_2_approved == 0 && $oos_data->level_2_required == 1) {
//                                echo "came here at level 2";
                                if ($oos_data->level_2_analyst != 0 && $oos_data->is_in_review == 0 && $oos_data->is_in_for_approvel == 0) {
                                    ?>
                                    <input type="button" id="send_for_review"
                                           class="btn btn-success btn-lg send_for_review"
                                           style="float :right;margin-right: 100px" value="Send For Review">
                                    <?php
                                } else if (($c_user !== $created_by || $c_user == 1) && $oos_data->is_in_review == 1 && $permissions->review_doc == 1) {
                                    $show_submit = false;
                                    ?>
                                    <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                           class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                    <input type="button" id="send_for_approve"
                                           class="btn btn-success btn-lg send_for_approve"
                                           style="float :right;margin-right: 100px" value="Send For Approval">

                                    <?php
                                } else if (($c_user !== $created_by || $c_user == 1) && $oos_data->level_2_reviewed_by != 0 && $oos_data->level_2_approved_by == 0 && $oos_data->is_level_2_approved == "0" && $permissions->approve_doc == 1) {
                                    $show_submit = false;
                                    ?>
                                    <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                           class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                    <input type="button" id="confirm_review"
                                           class="btn btn-success btn-lg confirm_review"
                                           style="float :right;margin-right: 100px" value="Approve">
                                    <?php
                                }
                            } else if ($oos_data->is_level_3_approved == 0 && $oos_data->level_3_required == 1) {
//                                echo "came here at level 3";
                                if ($oos_data->level_3_analyst != 0 && $oos_data->is_in_review == 0 && $oos_data->is_in_for_approvel == 0) {
                                    ?>
                                    <input type="button" id="send_for_review"
                                           class="btn btn-success btn-lg send_for_review"
                                           style="float :right;margin-right: 100px" value="Send For Review">
                                    <?php
                                } else if (($c_user !== $created_by || $c_user == 1) && $permissions->review_doc == 1 && $oos_data->is_in_review == 1) {
                                    $show_submit = false;
                                    ?>
                                    <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                           class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                    <input type="button" id="send_for_approve"
                                           class="btn btn-success btn-lg send_for_approve"
                                           style="float :right;margin-right: 100px" value="Send For Approval">

                                    <?php
                                } else if (($c_user !== $created_by || $c_user == 1) && $permissions->approve_doc == 1 && $oos_data->is_in_review == 0 && $oos_data->is_in_for_approvel == 1 && $oos_data->is_approved == "0") {
                                    $show_submit = false;
                                    ?>
                                    <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                           class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                    <input type="button" id="confirm_review"
                                           class="btn btn-success btn-lg confirm_review"
                                           style="float :right;margin-right: 100px" value="Approve">
                                    <?php
                                }
                            }
                            ?>
                            <div class="capa_buttons">
                                <?php
                                if ($oos_data->is_capa_required == 1 && $is_capa_changed == 0) {
                                    if ($oos_data->is_in_review == 0 && $oos_data->is_in_for_approvel == 0) {
                                        ?>
                                        <input type="button" id="send_for_review_capa"
                                               class="btn btn-success btn-lg send_for_review_capa"
                                               style="float :right;margin-right: 100px" value="Send For Review">
                                    <?php } else if ($oos_data->is_in_review == 1 && $oos_data->is_in_for_approvel == 0 && $oos_data->is_approved == 0) {
                                        ?>
                                        <input style=" float :right;margin-right: 100px;" type="button"
                                               id="complete_review_capa"
                                               class="btn btn-danger btn-lg complete_review_capa" value="Send It Back">
                                        <input type="button" id="send_for_approve_capa"
                                               class="btn btn-success btn-lg send_for_approve_capa"
                                               style="float :right;margin-right: 100px" value="Send For Approval">
                                    <?php } else if ($oos_data->is_in_review == 0 && $oos_data->is_in_for_approvel == 1 && $oos_data->is_approved == "0") {
                                        ?>
                                        <input style=" float :right;margin-right: 100px;" type="button"
                                               id="complete_review_capa"
                                               class="btn btn-danger btn-lg complete_review_capa" value="Send It Back">
                                        <input type="button" id="confirm_review_capa"
                                               class="btn btn-success btn-lg confirm_review_capa"
                                               style="float :right;margin-right: 100px" value="Approve">
                                        <?php
                                    }
                                }
                                ?>
                            </div>
                            <?php
                            if ($oos_data->is_in_review == 1) {
                                $show_submit = false;
                            }
                            if ($oos_data->is_in_for_approvel == 1) {
                                $show_submit = false;
                            }
                            ?>

                        </div>
                    </div>

                </form>
                <div class="col-md-12">
                    <br clear="all">
                    <textarea hidden="" rows="7" readonly="" style="width: 100%" cols="100" id="review_history"
                              name="review_history"></textarea>

                    <input type="hidden" id='user_id' value="<?php echo $this->session->userdata('id'); ?>">
                </div>
                <br clear="all"/>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
<div class="loading">Loading&#8230;</div>
<?php

function getMimeType($filename)
{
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

<!-- /.box -->
<script type="text/javascript">
    $(document).ready(function () {

//deal with copying the ckeditor text into the actual textarea
        CKEDITOR.on('instanceReady', function () {
            $.each(CKEDITOR.instances, function (instance) {

                CKEDITOR.instances[instance].document.on("keyup", CK_jQ);
                CKEDITOR.instances[instance].document.on("paste", CK_jQ);
                CKEDITOR.instances[instance].document.on("keypress", CK_jQ);
                CKEDITOR.instances[instance].document.on("blur", CK_jQ);
                CKEDITOR.instances[instance].document.on("change", CK_jQ);
            });
        });

        function CK_jQ() {
            for (instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }
        }


        var is_saved = <?php echo $saved; ?>;
        <?php if ($show_submit == false) { ?>
        $('.show_submit').hide();
        <?php } else { ?>
        $('.show_submit').show();
        <?php } ?>


        <?php if ($oos_data->is_level_1_approved == 1) { ?>
        $('.all_main_data').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.primary_investigation').find('input, textarea, button, select').attr('disabled', 'disabled');
        //            $('.all_main_data').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });

        <?php } ?>
        <?php if ($oos_data->is_level_2_approved == 1) { ?>

        $('.all_main_data').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.primary_investigation').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.secondary_investigation').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.level_2_required').find('input, textarea, button, select').attr('disabled', 'disabled');

        //            $('.all_main_data').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //
        //            $('.primary_investigation').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //
        //            $('.secondary_investigation').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //            $('.level_2_required').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });


        <?php } ?>
        <?php if ($oos_data->is_level_3_approved == 1) { ?>
        $('.all_main_data').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.primary_investigation').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.secondary_investigation').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.tertiary_investigation').find('input, textarea, button, select').attr('disabled', 'disabled');
        //            $('.capa_section').find('input, textarea, button, select').attr('disabled', 'disabled');
        //            $('.box-footer').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.level_3_required').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.history_btn').removeAttr('disabled');

        //            $('.all_main_data').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //
        //            $('.primary_investigation').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //
        //            $('.secondary_investigation').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //            $('.tertiary_investigation').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //            $('.level_3_required').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });

        <?php } ?>
        <?php if ($oos_data->is_in_review == 1) { ?>
        $('.all_main_data').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.primary_investigation').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.secondary_investigation').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.tertiary_investigation').find('input, textarea, button, select').attr('disabled', 'disabled');
        //            $('.capa_section').find('input, textarea, button, select').attr('disabled', 'disabled');
        //            $('.box-footer').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.level_3_required').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.capa_rows').find('input, textarea, button, select').attr('disabled', 'disabled');

        //            $('.all_main_data').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //
        //            $('.primary_investigation').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //
        //            $('.secondary_investigation').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //            $('.tertiary_investigation').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //            $('.level_3_required').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        $('.history_btn').removeAttr('disabled');
        <?php } ?>
        <?php if ($oos_data->is_in_for_approvel == 1) { ?>
        $('.all_main_data').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.primary_investigation').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.secondary_investigation').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.tertiary_investigation').find('input, textarea, button, select').attr('disabled', 'disabled');
        //            $('.capa_section').find('input, textarea, button, select').attr('disabled', 'disabled');
        //            $('.box-footer').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.level_3_required').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.capa_rows').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.history_btn').removeAttr('disabled');

        //            $('.all_main_data').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //
        //            $('.primary_investigation').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //
        //            $('.secondary_investigation').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //            $('.tertiary_investigation').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        //            $('.level_3_required').find('textarea').each(function (instance) {
        //                CKEDITOR.instances.instance.readOnly(true);
        //            });
        <?php } ?>


        $('.multiselect-ui').multiselect({
            includeSelectAllOption: true
        });
        $('.delete_doc').hide();
        $('.delete_doc').click(function (e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
//            alert(id);
        });


        $('.remove_capa_data').click(function (e) {
            e.preventDefault();

            var obj = $(this).closest('tr');
            var id = $(this).attr('data-id');
            var rec_id = $(this).closest('tr').find('.capa_trans_id').val();
            var capa_id = $('#capa_id').val();
            var oos_id = $('#oos_id').val();
//            alert(rec_id);
            swal({
                    title: "Are you sure?",
                    text: "You will not be able recover this record",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes delete it!",
                    closeOnConfirm: false
                },
                function () {

                    $.ajax({
                        url: site_url + "oos_master/update_capa",
                        type: 'POST',
                        data: {
                            rec_id: rec_id,
                            capa_id: capa_id,
                            oos_id: oos_id
                        },
                        success: function (data) {
                            var total_rows = $('.capa_rows').children('tr').length;

                            if (total_rows == 1) {
                                obj.find(':text').val('').attr('required', 'required');
                                obj.find('select').val('').attr('required', 'required');
                                obj.find(':file').val('');
                                obj.find('.btn-danger').addClass('hidden');
                                $('.capa_buttons').hide();
                            } else {
                                obj.closest('tr').remove();
                                $('.capa_buttons').hide();
                            }

                            $('#is_capa_changed').val('1');
                        }
                    });
                    swal("Deleted", "Record  has been deleted.", "success");
                });
        });
        $(document).on('click', '.remove_capa_data_new', function (e) {
            e.preventDefault();

            $(this).closest('tr').remove();

            if ($('.remove_capa_data_new').length > 0) {
                $('.capa_buttons').hide();
            } else {
                $('.capa_buttons').show();
            }
        });

        $('.datetimepick').datetimepicker({
            format: "dd-M-yyyy - hh:ii",
            autoclose: true,
            minuteStep: 1,
            todayHighlight: true,
        });
        $('.datepick').datetimepicker({
            format: "dd-M-yyyy",
            autoclose: true,
            todayHighlight: true,
            minView: 2,
            startDate: new Date()
        });
        $('body').on('focus', ".datepick", function () {
            $(this).datetimepicker({
                format: "dd-M-yyyy",
                autoclose: true,
                todayHighlight: true,
                minView: 2,
                startDate: new Date()
            });
        });


        $("input[name='is_capa_required']").on('change', function () {
            var selectedValue = $("input[name='is_capa_required']:checked").val();

            if (selectedValue === "1") {
                if ($('#capa_ref_no').val() == "") {
                    $.ajax({
                        url: site_url + "oos_master/get_capa_ref_no",
                        type: 'POST',
                        success: function (data) {
                            $('#capa_ref_no').val(data);
                            $('.show_capa').show();
                            $('.capa_buttons').show();
                            if ($('.remove_capa').length == 1) {
                                $('.capa_buttons').hide();
                            } else {
                                $('.capa_buttons').show();
                            }

                        }
                    });
                } else {
                    $('.show_capa').show();
                    $('.capa_buttons').hide();
                }
            } else {
                $('.show_capa').hide();
                $('.capa_buttons').hide();
            }
        });
        $("input[name='client_approval_required']").on('change', function () {
            var selectedValue = $("input[name='client_approval_required']:checked").val();
            if (selectedValue === "1") {
                $('.show_client_approval').show();
            } else {

                $('#approval_description').val('');
                $('.show_client_approval').hide();
            }
        });
        $("input[name='level_2_required']").on('change', function () {
            var selectedValue = $("input[name='level_2_required']:checked").val();
            if (selectedValue === "1") {
                $('.secondary_investigation').show();
                $('.capa_section').hide();
            } else {
                $('.secondary_investigation').hide();
                $('.capa_section').show();
            }
        });
        $("input[name='level_3_required']").on('change', function () {
            var selectedValue = $("input[name='level_3_required']:checked").val();
            if (selectedValue === "1") {
                $('.tertiary_investigation').show();
                $('.capa_section').hide();
            } else {
                $('.tertiary_investigation').hide();
                $('.capa_section').show();
            }
        });

        var index = 1;
        $("#incident_add label").each(function (i) {


            if (i !== 9) {
                var val = $(this).text();
                val = index + ". " + val;
                index = index + 1;
                $(this).text(val);
            }

        });


        var search_test_url = site_url + "oos_master/get_test_search";
        var search_maintainence_list = site_url + "oos_master/get_maintainence_search";
        $('#testing_ref_no').keyup(function () {
            var query = $(this).val();
            if (query != '') {
                $.ajax({
                    url: search_test_url,
                    method: "POST",
                    data: {query: query},
                    success: function (data) {
                        $('#testList').fadeIn();
                        $('#testList').html(data);
                    }
                });
            }
        });
        var previous = "";
        $.fn.getCursorPosition = function () {
            var el = $(this).get(0);
            var pos = 0;
            var posEnd = 0;
            if ('selectionStart' in el) {
                pos = el.selectionStart;
                posEnd = el.selectionEnd;
            } else if ('selection' in document) {
                el.focus();
                var Sel = document.selection.createRange();
                var SelLength = document.selection.createRange().text.length;
                Sel.moveStart('character', -el.value.length);
                pos = Sel.text.length - SelLength;
                posEnd = Sel.text.length;
            }
            return [pos, posEnd];
        };
        $(document).on('keydown', '#testing_ref_no', function (event) {
            var key = event.keyCode || event.charCode || event.which;
            if (key == 46) {
                return false;
            } else if (key == 8) {

                var position = $(this).getCursorPosition();
                var deleted = '';
                var val = $(this).val();

                if (position[0] == position[1]) {
                    if (position[0] == 0)
                        deleted = '';
                    else
                        deleted = val.substr(position[0] - 1, 1);
                } else {
                    deleted = val.substring(position[0], position[1]);
                }

                if (deleted === ",") {
                    previous = deleted;
                    return;
                }
                if (previous === ",") {
                    previous = "";
                    addy = $('#product_name').val();
                    addy = addy.split(',');
                    addy.splice(-1, 1);
                    var product_name = addy.join(',');

                    $('#product_name').val(product_name);

                    addy = $('#expiry_date').val();
                    addy = addy.split(',');
                    addy.splice(-1, 1);
                    var expiry_date = addy.join(',');

                    $('#expiry_date').val(expiry_date);
                    addy = $('#batch_no').val();
                    addy = addy.split(',');
                    addy.splice(-1, 1);
                    var batch_no = addy.join(',')
                    $('#batch_no').val(batch_no);
                }
            }
        });

        $(document).on('click', '.testli', function () {

            var addy = $('#testing_ref_no').val();
            var addy1 = addy.split(',');
            var streetaddress = addy.substr(0, addy.lastIndexOf(','));
            streetaddress = streetaddress + "," + $(this).text() + ",";

            streetaddress = streetaddress.replace(/^,/, '');

            $('#testing_ref_no').val(streetaddress);
            //            $('#testing_ref_no').val($(this).text());
            var product_name = $('#product_name').val();
            if (product_name !== "") {
                product_name = product_name + "," + $(this).attr('data-product');
                product_name1 = product_name.split(',');
                var product_name2 = product_name1.slice(0, addy1.length);
                $('#product_name').val(product_name2);
            } else {
                $('#product_name').val($(this).attr('data-product'));
            }
            var expiry_date = $('#expiry_date').val();
            if (expiry_date !== "") {
                expiry_date = expiry_date + "," + $(this).attr('data-expiry');
                expiry_date1 = expiry_date.split(',');
                var expiry_date2 = expiry_date1.slice(0, addy1.length);
                $('#expiry_date').val(expiry_date2);
            } else {
                $('#expiry_date').val($(this).attr('data-expiry'));
            }
            var batch_no = $('#batch_no').val();
            if (batch_no !== "") {
                batch_no = batch_no + "," + $(this).attr('data-batch');
                batch_no1 = batch_no.split(',');
                var batch_no2 = batch_no1.slice(0, addy1.length);
                $('#batch_no').val(batch_no2);
            } else {
                $('#batch_no').val($(this).attr('data-batch'));
            }
            //            $('#expiry_date').val($(this).attr('data-expiry'));
            //            $('#batch_no').val($(this).attr('data-batch'));

            $(this).closest('ul').fadeOut();
        });
        var previous1 = "";
        $(document).on('keydown', '#maintainence_ref_no', function (event) {
            var key = event.keyCode || event.charCode || event.which;
            if (key == 46) {
                return false;
            } else if (key == 8) {

                var position = $(this).getCursorPosition();
                var deleted = '';
                var val = $(this).val();

                if (position[0] == position[1]) {
                    if (position[0] == 0)
                        deleted = '';
                    else
                        deleted = val.substr(position[0] - 1, 1);
                } else {
                    deleted = val.substring(position[0], position[1]);
                }

                if (deleted === ",") {
                    previous1 = deleted;
                    return;
                }
                if (previous1 === ",") {
                    previous1 = "";
                    addy = $('#equipment_details').val();
                    addy = addy.split(',');
                    addy.splice(-1, 1);
                    var equipment_details = addy.join(',')
                    $('#equipment_details').val(equipment_details);


                }
            }
        });
        $('#maintainence_ref_no').keyup(function () {
            var query = $(this).val();
            if (query != '') {
                $.ajax({
                    url: search_maintainence_list,
                    method: "POST",
                    data: {query: query},
                    success: function (data) {
                        $('#maintainenceList').fadeIn();
                        $('#maintainenceList').html(data);
                    }
                });
            }
        });
        $(document).on('click', '.maintainli', function () {


            var addy = $('#maintainence_ref_no').val();
            var addy1 = addy.split(',');
            var streetaddress = addy.substr(0, addy.lastIndexOf(','));
            //            console.log(streetaddress);
            streetaddress = streetaddress + "," + $(this).text() + ",";
            //            console.log(streetaddress);

            streetaddress = streetaddress.replace(/^,/, '');

            $('#maintainence_ref_no').val(streetaddress);


            var equipment_details = $('#equipment_details').val();
            if (equipment_details !== "") {
                equipment_details = equipment_details + "," + $(this).attr('data-details');
                equipment_details1 = equipment_details.split(',');
                var equipment_details2 = equipment_details1.slice(0, addy1.length);

                $('#equipment_details').val(equipment_details2);
            } else {
                $('#equipment_details').val($(this).attr('data-details'));
            }

            $(this).closest('ul').fadeOut();
        });


        /* JQUERY VALIDATIONS */
        $('#oos_add').validate({
            rules: {
                reference_no: {
                    required: true
                },
                department: {
                    required: true
                },
                status: {
                    required: true
                },
                discoverd_on: {
                    required: true
                },
                occured_on: {
                    required: true
                },
                testing_ref_no: {
                    required: true
                },
                maintainence_ref_no: {
                    required: true
                },
                impact: {
                    required: true
                },
                details: {
                    required: true
                },
//                approval_description: {
//                    required: true
//                },
                'capa_action[]': {
                    required: true
                },
                'capa_owner[]': {
                    required: true
                },
                'closure_date[]': {
                    required: true
                },
                l1_calculation: {
                    required: true
                },
                l1_power_fail: {
                    required: true
                },
                l1_instrument_fail: {
                    required: true
                },
                l1_incorrect_instrument: {
                    required: true
                },
                l1_testing_error: {
                    required: true
                },
                l1_otehr: {
                    required: true
                },
                level_1_analyst: {
                    required: true
                },
                level_1_description: {
                    required: true
                },
                l2_condition_sample: {
                    required: true
                },
                l2_instrument_calibration: {
                    required: true
                },
                l2_reagent_used: {
                    required: true
                },
                l2_volume_solution: {
                    required: true
                },
                l2_check_dilution: {
                    required: true
                },
                l2_working_standard_check: {
                    required: true
                },
                l2_cst_plate_checked: {
                    required: true
                },
                l2_glassware_checked: {
                    required: true
                },
                l2_hplc_check: {
                    required: true
                },
                l2_mothod_of_analysis: {
                    required: true
                },
                l2_assay_failure: {
                    required: true
                },
                l2_dissilution_failure: {
                    required: true
                },
                l2_rs_impurity_failure: {
                    required: true
                },
                l2_analyst_trained: {
                    required: true
                },
                l2_concern_conduct: {
                    required: true
                },
                l2_previous_issue: {
                    required: true
                },
                l2_other_1: {
                    required: true
                },
                level_2_analyst: {
                    required: true
                },
                level_2_description: {
                    required: true
                },
                level_3_analyst: {
                    required: true
                },
                level_3_description: {
                    required: true
                }
            },
            messages: {
                reference_no: {
                    required: "This field is required."
                },
                department: {
                    required: "This field is required."
                },
                status: {
                    required: "This field is required."
                },
                discoverd_on: {
                    required: "This field is required."
                },
                occured_on: {
                    required: "This field is required."
                },
                testing_ref_no: {
                    required: "This field is required."
                },
                product_name: {
                    required: "This field is required."
                },
                batch_no: {
                    required: "This field is required."
                },
                expiry_date: {
                    required: "This field is required."
                },
                maintainence_ref_no: {
                    required: "This field is required."
                },
                equipment_details: {
                    required: "This field is required."
                },
                impact: {
                    required: "This field is required."
                },
                details: {
                    required: "This field is required."
                },
//                approval_description: {
//                    required: "This field is required."
//                },
            },
            highlight: function (element) {
                $(element).closest('div').addClass('has-error');
            },
            unhighlight: function (element) {
                $(element).closest('div').removeClass('has-error');
            },
            errorElement: 'span',
            errorClass: 'has-error',
            errorPlacement: function (error, element) {
                if (element.parent('.form-group').length) {
                    error.insertAfter(element.parent());
                } else {
                    error.insertAfter(element);
                }
            },
            focusInvalid: false,
            invalidHandler: function (form, validator) {

                if (!validator.numberOfInvalids()) {
                    return;
                }
                var top_val = parseFloat(($(validator.errorList[0].element).offset().top) - 25)
                $('html, body').animate({
                    scrollTop: top_val
                }, 2000);

            }
        });

        function check_validations() {
            var break_submit = true;
            if ($("input[name='is_capa_required']:checked").val() == 0) {
                return true;
            }
            $('.has-error').each(function () {
                $(this).remove();
            });

            $('.capa_action').each(function () {
                var val = $.trim($(this).val());
                var name = $(this).attr('name');
                if (val == "") {
                    //                    console.log('error');
                    //                        $(this).closest('div').addClass('has-error');


                    $(this).closest('td').addClass('error');
                    $(this).closest('td').append('<span for="' + name + '" class="has-error" style="display: inline;">This field is required.</span>');
                    $('.has-error').show();
                    break_submit = false;
                    return break_submit;

                } else {
                    //                    console.log('no errors');
                }
            });

            $('.capa_owner').each(function () {
                var val = $.trim($(this).val());
                var name = $(this).attr('name');
                if (val == "") {
                    //                    console.log('error');
                    //                        $(this).closest('div').addClass('has-error');


                    $(this).closest('td').addClass('error');
                    $(this).closest('td').append('<span for="' + name + '" class="has-error" style="display: inline;">This field is required.</span>');
                    $('.has-error').show();
                    break_submit = false;
                    return break_submit;

                } else {
                    //                    console.log('no errors');
                }
            });
            $('.closure_date').each(function () {
                var val = $.trim($(this).val());
                var name = $(this).attr('name');
                if (val == "") {
                    //                    console.log('error');
                    //                        $(this).closest('div').addClass('has-error');


                    $(this).closest('td').addClass('error');
                    $(this).closest('td').append('<span for="' + name + '" class="has-error" style="display: inline;">This field is required.</span>');
                    $('.has-error').show();
                    break_submit = false;
                    return break_submit;

                } else {
                    //                    console.log('no errors');
                }
            });
            $('.has-error').show();
//            console.log(break_submit);
            return break_submit;

        }

        $("textarea").each(function () {
            var text_value = $(this).closest('div').find('label').text();
            //            console.log(text_value);
            if (($(this).attr('name') !== "review" && $(this).attr('name') !== "review_history") && $(this).val == "") {
//                $(this).val(text_value);
            }
        });

        $("#add").on("click", function (e) {


            if ($("#oos_add").valid()) {

                if (check_validations() == true) {

                    for (instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance].updateElement();
                    }
                    e.preventDefault();

                    $('.all_main_data').find('input, textarea, button, select').removeAttr("disabled");
                    $('.primary_investigation').find('input, textarea, button, select').removeAttr("disabled");
                    $('.level_2_required').find('input, textarea, button, select').removeAttr("disabled");
                    $('.secondary_investigation').find('input, textarea, button, select').removeAttr("disabled");
                    $('.tertiary_investigation').find('input, textarea, button, select').removeAttr("disabled");
                    $('.capa_section').find('input, textarea, button, select').removeAttr('disabled', 'disabled');
                    $('.box-footer').find('input, textarea, button, select').removeAttr('disabled', 'disabled');
                    $('.level_3_required').find('input, textarea, button, select').removeAttr('disabled', 'disabled');

                    var form = $('#oos_add')[0];

                    // Create an FormData object
                    var formData = new FormData(form);
                    jQuery.each(jQuery('#impact_files')[0].files, function (i, file) {
                        formData.append('all_impact_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#details_files')[0].files, function (i, file) {
                        formData.append('all_details_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#client_files')[0].files, function (i, file) {
                        formData.append('all_client_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#client_files_2')[0].files, function (i, file) {
                        formData.append('all_client_files_2[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#client_files_3')[0].files, function (i, file) {
                        formData.append('all_client_files_3[' + i + ']', file);
                    });

                    jQuery.each(jQuery('#l1_calculation_files')[0].files, function (i, file) {
                        formData.append('all_l1_calculation_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l1_power_fail_files')[0].files, function (i, file) {
                        formData.append('all_l1_power_fail_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l1_instrument_fail_files')[0].files, function (i, file) {
                        formData.append('all_l1_instrument_fail_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l1_incorrect_instrument_files')[0].files, function (i, file) {
                        formData.append('all_l1_incorrect_instrument_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l1_testing_error_files')[0].files, function (i, file) {
                        formData.append('all_l1_testing_error_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l1_other_files')[0].files, function (i, file) {
                        formData.append('all_l1_other_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#level_1_description_files')[0].files, function (i, file) {
                        formData.append('all_level_1_description_files[' + i + ']', file);
                    });


                    jQuery.each(jQuery('#l2_condition_sample_files')[0].files, function (i, file) {
                        formData.append('all_l2_condition_sample_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_instrument_calibration_files')[0].files, function (i, file) {
                        formData.append('all_l2_instrument_calibration_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_reagent_used_files')[0].files, function (i, file) {
                        formData.append('all_l2_reagent_used_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_volume_solution_files')[0].files, function (i, file) {
                        formData.append('all_l2_volume_solution_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_check_dilution_files')[0].files, function (i, file) {
                        formData.append('all_l2_check_dilution_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_working_standard_check_files')[0].files, function (i, file) {
                        formData.append('all_l2_working_standard_check_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_cst_plate_checked_files')[0].files, function (i, file) {
                        formData.append('all_l2_cst_plate_checked_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_glassware_checked_files')[0].files, function (i, file) {
                        formData.append('all_l2_glassware_checked_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_hplc_check_files')[0].files, function (i, file) {
                        formData.append('all_l2_hplc_check_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_mothod_of_analysis_files')[0].files, function (i, file) {
                        formData.append('all_l2_mothod_of_analysis_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_assay_failure_files')[0].files, function (i, file) {
                        formData.append('all_l2_assay_failure_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_dissilution_failure_files')[0].files, function (i, file) {
                        formData.append('all_l2_dissilution_failure_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_rs_impurity_failure_files')[0].files, function (i, file) {
                        formData.append('all_l2_rs_impurity_failure_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_analyst_trained_files')[0].files, function (i, file) {
                        formData.append('all_l2_analyst_trained_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_concern_conduct_files')[0].files, function (i, file) {
                        formData.append('all_l2_concern_conduct_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_previous_issue_files')[0].files, function (i, file) {
                        formData.append('all_l2_previous_issue_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l2_other_1_files')[0].files, function (i, file) {
                        formData.append('all_l2_other_1_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#level_2_description_files')[0].files, function (i, file) {
                        formData.append('all_level_2_description_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#level_3_description_files')[0].files, function (i, file) {
                        formData.append('all_level_3_description_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('.capa_document')[0].files, function (i, file) {
                        formData.append('capa_document[' + i + ']', file);
                    });
                    //                var formData = new FormData($("#oos_add")[0]);
//                    console.log(formData);
//                    return;
                    $.ajax({
                        url: site_url + "oos_master/update_oos",
                        type: 'POST',
                        data: formData,
                        cache: false,
                        processData: false,
                        contentType: false,
                        success: function (data) {
                            $('#loading').hide();
                            //                                alert(data);
                            data = $.parseJSON(data);
                            if (data.status == 'TRUE') {

                                $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                                $("html, body").animate({scrollTop: 0}, "slow");
                                setTimeout(function () {
                                    window.location.href = site_url + '/oos_master/edit_oos/' + data.oos_id;
//                                    window.location.href = site_url + 'oos_master/';
                                }, 3000);

                            } else {
                                $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving OOS Please try again later.</h4></div>");
                            }
                        }
                    });
                }
            } else {
                return false;
            }
        });


        $('#send_for_review').click(function () {
            var id = $('#oos_id').val();
            var level = $('#level').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'oos_master';
            var review = $('#review').val();

            if (level == 1) {
                if ($('#level_1_analyst').val() == "") {
                    $('#level_1_analyst').closest('.form-group').addClass('has-error');
                    $('#level_1_analyst').closest('.form-group').append('<span for="' + name + '" class="has-error" style="display: inline;">This field is required.</span>');
                    $('.has-error').show();
                    var top_val = parseFloat(($('#level_1_analyst').closest('.form-group').offset().top) - 25)
                    $('html, body').animate({
                        scrollTop: top_val
                    }, 2000);
                    return false;
                }
            }
            if (level == 2) {
                if ($('#level_2_analyst').val() == "") {
                    $('#level_2_analyst').closest('.form-group').addClass('has-error');
                    $('#level_2_analyst').closest('.form-group').append('<span for="' + name + '" class="has-error" style="display: inline;">This field is required.</span>');
                    $('.has-error').show();
                    var top_val = parseFloat(($('#level_2_analyst').closest('.form-group').offset().top) - 25)
                    $('html, body').animate({
                        scrollTop: top_val
                    }, 2000);
                    return false;
                }
            }
            if (level == 3) {
                if ($('#level_3_analyst').val() == "") {
                    $('#level_3_analyst').closest('.form-group').addClass('has-error');
                    $('#level_3_analyst').closest('.form-group').append('<span for="' + name + '" class="has-error" style="display: inline;">This field is required.</span>');
                    $('.has-error').show();
                    var top_val = parseFloat(($('#level_3_analyst').closest('.form-group').offset().top) - 25)
                    $('html, body').animate({
                        scrollTop: top_val
                    }, 2000);
                    return false;
                }
            }

//            if (review != '') {
            $.ajax({
                type: 'POST',
                url: site_url + "oos_master/send_for_review",
                data: {
                    'id': id,
                    'level': level,
                    'is_previous_confirm': is_previous_confirm,
                    'ref_no': $('#reference_no').val(),
                    'type': type,
                    'review': review
                },
                success: function (data) {
                    swal({
                        title: "Success",
                        text: 'Request sent for review successfully.',
                        type: "success"
                    }, function () {
                        window.location = site_url + 'oos_master';
                    });
                }
            });
//            } else {
//                $('.err_msg').show();
//            }
        });
        $('#complete_review').click(function () {

            var id = $('#oos_id').val();
            var level = $('#level').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'oos_master';
            var review = $('#review').val();

            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "oos_master/send_it_back",
                    data: {
                        'id': id,
                        'level': level,
                        'is_previous_confirm': is_previous_confirm,
                        'ref_no': $('#reference_no').val(),
                        'type': type,
                        'review': review
                    },
                    success: function (data) {
                        swal({
                            title: "Success", text: 'Review sent successfully.',
                            type: "success"
                        }, function () {

                            window.location = site_url + 'oos_master';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });
        $('#send_for_approve').click(function () {

            var id = $('#oos_id').val();
            var level = $('#level').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'oos_master';
            var review = $('#review').val();
            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "oos_master/send_for_approval",
                    data: {
                        'id': id,
                        'level': level,
                        'is_previous_confirm': is_previous_confirm,
                        'ref_no': $('#reference_no').val(), 'type': type,
                        'review': review
                    },
                    success: function (data) {
                        swal({
                            title: "Success",
                            text: 'Sent for approval successfully.',
                            type: "success"
                        }, function () {

                            window.location = site_url + 'oos_master';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });

        $('#confirm_review').click(function () {

            var id = $('#oos_id').val();
            var level = $('#level').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'oos_master';
            var review = $('#review').val();

            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "/oos_master/approve_oos",
                    data: {
                        'id': id,
                        'level': level,
                        'is_previous_confirm': is_previous_confirm,
                        'ref_no': $('#reference_no').val(),
                        'type': type,
                        'review': review
                    },
                    success: function (data) {
                        swal({
                            title: "Success", text: 'OOS approved successfully.',
                            type: "success"
                        }, function () {

                            window.location = site_url + 'oos_master';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });
        var user_id = $('#user_id').val();
        $.ajax({
            type: 'POST',
            url: site_url + "/oos_master/get_review", data: {
                user_id: user_id,
                id: $('#oos_id').val()
            },
            success: function (data) {
                var data_res = $.parseJSON(data);
//                console.log(data_res);

                var count = 1;
                data_res = data_res.reverse();
                if (data_res.length > 0) {
                    for (var i = 0; i <= data_res.length - 1; i++) {
                        $('#review_history').append('(' + count + ') ' + data_res[i].comment + ' at ' + data_res[i].created + ', \n');
                        count++;
                    }
                    var data_rev = data_res.reverse();

                }
            }
        });

        $(document).on('click', '.add_capa', function () {
            var $tr = $(this).closest('tr');
            var $tbody = $(this).closest('tbody');
            var $clone = $tr.clone();
            $clone.find(':text').val('').attr('required', 'required');
            $clone.find('select').val('').attr('required', 'required');
            $clone.find(':file').val('');
            $clone.find(':button').removeClass('hidden');
            $clone.find('.btn-danger').removeClass('remove_capa_data');
            $clone.find('.btn-danger').addClass('remove_capa_data_new');
            $tbody.append($clone);
            is_saved = false;
            $('#is_capa_changed').val('1');
            $('.capa_buttons').hide();
        });


        $('#send_for_review_capa').click(function () {

            var id = $('#oos_id').val();

            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'oos_master';
//            if (review != '') {
            $.ajax({
                type: 'POST',
                url: site_url + "oos_master/send_for_review_capa",
                data: {
                    'id': id,
                    'is_previous_confirm': is_previous_confirm,
                    'ref_no': $('#reference_no').val(),
                    'type': type,
                    'review': ''
                },
                success: function (data) {
                    swal({
                        title: "Success",
                        text: 'Request sent for review successfully.',
                        type: "success"
                    }, function () {
                        window.location = site_url + 'oos_master';
                    });
                }
            });
//            } else {
//                $('.err_msg').show();
//            }
        });
        $('#complete_review_capa').click(function () {

            var id = $('#oos_id').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'oos_master';
            var review = $('#review').val();

            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "oos_master/send_it_back_capa",
                    data: {
                        'id': id,
                        'is_previous_confirm': is_previous_confirm,
                        'ref_no': $('#reference_no').val(),
                        'type': type,
                        'review': review
                    },
                    success: function (data) {
                        swal({
                            title: "Success", text: 'Review sent successfully.',
                            type: "success"
                        }, function () {

                            window.location = site_url + 'oos_master';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });
        $('#send_for_approve_capa').click(function () {

            var id = $('#oos_id').val();

            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'oos_master';
            var review = $('#review').val();
            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "oos_master/send_for_approval_capa",
                    data: {
                        'id': id,
                        'is_previous_confirm': is_previous_confirm,
                        'ref_no': $('#reference_no').val(), 'type': type,
                        'review': review
                    },
                    success: function (data) {
                        swal({
                            title: "Success",
                            text: 'Sent for approval successfully.',
                            type: "success"
                        }, function () {

                            window.location = site_url + 'oos_master';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });

        $('#confirm_review_capa').click(function () {

            var id = $('#oos_id').val();

            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'oos_master';
            var review = $('#review').val();

            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "/oos_master/approve_oos_capa",
                    data: {
                        'id': id,
                        'is_previous_confirm': is_previous_confirm,
                        'ref_no': $('#reference_no').val(),
                        'type': type,
                        'review': review
                    },
                    success: function (data) {
                        swal({
                            title: "Success", text: 'OOS approved successfully.',
                            type: "success"
                        }, function () {

                            window.location = site_url + 'oos_master';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });


    });
</script>

