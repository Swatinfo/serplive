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

    .main_details {
        border: 2px solid #00c0ef;
        padding: 10px;
    }

    .details_block {
        border: 1px solid #7fc02c;
        padding: 10px;
    }

    .error-span {
        text-transform: capitalize;
        color: #dd4b39 !important;
    }

    textarea {
        min-height: 5em;
        /*max-height: 50vh;*/
        width: 100%;
    }
</style>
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
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Edit Audit
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <?php
                //                echo "<pre>" . print_r($audit_data, true);
                //                echo print_r($audit_transactions, true);
                //                echo "</pre>";
                $audit_data = $audit_data[0];
                $details_files_dir = "uploads/Audit/" . $audit_data->id . "/details_files/";
                $response_detail_files_dir = "uploads/Audit/" . $audit_data->id . "/response_detail_files/";
                $capa_dir = "uploads/Audit/" . $audit_data->id . "/capa_document/";
                //                echo "<pre>".print_r($capa_details,true);
                ?>
                <form id="audit_add" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <div class="main_data">
                        <!--<div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>-->
                        <div class="form-group">
                            <div class="input text required">
                                <label for="audit_date">Audit Date</label>
                                <input type="text" name="audit_date" class="form-control audit_date" id="audit_date"
                                       readonly=""
                                       value="<?php echo date("d-M-Y", strtotime($audit_data->audit_date)); ?>"/>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="reference_no">Ref No.</label>
                                <input type="text" name="reference_no" class="form-control reference_no"
                                       id="reference_no" value="<?php echo $audit_data->arc_ref_no; ?>"/>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="audit_type">Audit Type</label>
                                <select name="audit_type" id="audit_type" class="form-control audit_type">
                                    <option value="">----Select Type----</option>

                                    <option <?php
                                    if ($audit_data->audit_type == 1) {
                                        echo "selected";
                                    };
                                    ?> value="1">Internal
                                    </option>
                                    <option <?php
                                    if ($audit_data->audit_type == 2) {
                                        echo "selected";
                                    };
                                    ?> value="2">External
                                    </option>
                                    <option <?php
                                    if ($audit_data->audit_type == 3) {
                                        echo "selected";
                                    };
                                    ?> value="3">Partner
                                    </option>


                                </select>
                            </div>
                        </div>


                        <br/>

                        <div class="main_details">

                            <?php
                            if (!empty($audit_transactions)) {
                                foreach ($audit_transactions as $audit_transaction) {
                                    ?>
                                    <div class="details_block">
                                        <div class="form-group">
                                            <div class="input text required">
                                                <div class="col-md-6">
                                                    <label for="">Observation Type</label>
                                                </div>
                                                <div class="col-md-6 right" style="text-align: right;">
                                                    <a href="#"
                                                       class="add_main_details btn btn_small btn-primary">Add</a>
                                                    <a href="#" class="remove_main_details btn btn_small btn-danger">Remove</a>
                                                </div>
                                                <input type="hidden" name="audit_transaction_id[]"
                                                       class="audit_transaction_id"
                                                       value="<?php echo $audit_transaction->id; ?>"/>
                                                <select name="observation_type[]" class="form-control observation_type">
                                                    <option <?php
                                                    if ($audit_transaction->observation_type == "") {
                                                        echo "selected";
                                                    };
                                                    ?> value="">----Select Observation Type----
                                                    </option>
                                                    <option <?php
                                                    if ($audit_transaction->observation_type == 1) {
                                                        echo "selected";
                                                    };
                                                    ?> value="1">Critical
                                                    </option>
                                                    <option <?php
                                                    if ($audit_transaction->observation_type == 2) {
                                                        echo "selected";
                                                    };
                                                    ?> value="2">Major
                                                    </option>
                                                    <option <?php
                                                    if ($audit_transaction->observation_type == 3) {
                                                        echo "selected";
                                                    };
                                                    ?> value="3">Minor
                                                    </option>
                                                    <option <?php
                                                    if ($audit_transaction->observation_type == 4) {
                                                        echo "selected";
                                                    };
                                                    ?> value="4">Other
                                                    </option>
                                                    <option <?php
                                                    if ($audit_transaction->observation_type == 5) {
                                                        echo "selected";
                                                    };
                                                    ?> value="5">Recommandation
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <br/>
                                        <div class="form-group">
                                            <div class="input text textarea">
                                                <label for="details">Details of Observation<span style="color:#7fc02c;">(Give detailed description of the Deviation.)</span></label>
                                                <input type="hidden" name="details_files_count[]"
                                                       class="details_files_count" value="0"/>
                                                <textarea name="details[]"
                                                          class="form-control details"><?php echo $audit_transaction->details; ?></textarea>
                                                <input type="file" name="details_files[]"
                                                       class="form-control details_files" multiple>
                                                <div class="documents_audit_files">
                                                    <?php
                                                    if (count($audit_transaction->documents_audit_files) > 0) {
                                                        foreach ($audit_transaction->documents_audit_files as $document_files) {

                                                            $file_url = base_url($details_files_dir . '/' . $audit_transaction->id . "/" . $document_files->name);
                                                            if (getMimeType(base_url($file_url))) {
                                                                echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . $file_url . "'>" . $document_files->name . "</a>  "
                                                                    . " <input type='button'  data-url='" . $file_url . "' value='Download' class='btn btn-success download_file' />";
                                                                echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $document_files->name . "'   /> <br />";
                                                            } else {
                                                                echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $document_files->name . "' href='" . $file_url . "'>" . $document_files->name . "  </a> <input type='button' value='Download' class='btn btn-success'  />  ";
                                                                echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $document_files->id . "'   /> <br />";
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                        <br/>

                                        <div class="form-group">
                                            <div class="input text textarea">
                                                <label for="details">Observation Response<span style="color:#7fc02c;">(Give detailed of observation.)</span></label>
                                                <input type="hidden" name="response_detail_files_count[]" value="0"
                                                       class="response_detail_files_count"/>
                                                <textarea name="response_details[]"
                                                          class="form-control response_details"><?php echo $audit_transaction->response_details; ?></textarea>
                                                <input type="file" name="response_detail_files[]"
                                                       class="form-control response_detail_files" multiple>
                                                <div class="documents_response_files">
                                                    <?php
                                                    if (count($audit_transaction->documents_response_files) > 0) {
                                                        foreach ($audit_transaction->documents_response_files as $document_files) {

                                                            $file_url = base_url($response_detail_files_dir . '/' . $audit_transaction->id . "/" . $document_files->name);
                                                            if (getMimeType(base_url($file_url))) {
                                                                echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . $file_url . "'>" . $document_files->name . "</a>  "
                                                                    . " <input type='button'  data-url='" . $file_url . "' value='Download' class='btn btn-success download_file' />";
                                                                echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $document_files->name . "'   /> <br />";
                                                            } else {
                                                                echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $document_files->name . "' href='" . $file_url . "'>" . $document_files->name . "  </a> <input type='button' value='Download' class='btn btn-success'  />  ";
                                                                echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $document_files->id . "'   /> <br />";
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </div>
                                            </div>

                                        </div>
                                        <br/>
                                        <div class="form-group hidden">
                                            <div class="input text required">
                                                <label for="target_date">Target Date</label>
                                                <input type="text" name="target_date[]"
                                                       class="form-control target_date datepick" readonly=""
                                                       value="<?php echo date("d-M-Y", strtotime($audit_transaction->target_date)); ?>"/>
                                            </div>
                                        </div>
                                        <br/>
                                        <?php
                                        $style = "display:none";

                                        $selected1 = "selected";
                                        $selected2 = "selected";
                                        if ($audit_transaction->is_capa_required == 1) {
                                            $selected1 = "value='0'";
                                            $selected2 = "value='1' selected";
                                            $style = "";
                                        } else {
                                            $selected1 = "value='0' selected";
                                            $selected2 = "value='1' ";
                                        }
                                        ?>
                                        <div class="form-group">
                                            <div class="input text required">
                                                <label for="is_capa_required">Is proposed preventive action
                                                    required? </label>
                                                <select name="is_capa_required[]" class="is_capa_required">
                                                    <option <?php echo $selected1; ?> >No</option>
                                                    <option <?php echo $selected2; ?>>Yes</option>
                                                </select>

                                            </div>
                                        </div>
                                        <br/>


                                        <div class="show_capa" style="<?php echo $style; ?>">


                                            <input type="hidden" name="capa_rec_count[]" value="0"
                                                   class="capa_rec_count"/>
                                            <table class="table table-bordered capa_table">
                                                <thead>
                                                <tr>
                                                    <th>Action</th>
                                                    <th>Action Owner</th>
                                                    <th>CAPA Document</th>
                                                    <th>Target Closure Date.</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                //                                                echo "<pre>".print_r($audit_transaction,true)."</pre>";
                                                foreach ($audit_transaction->capa as $capa_data) { ?>

                                                    <tr class="capa_table_tr">

                                                        <td>
                                                            <div>
                                                                <input type="hidden" name="capa_id[]" class="capa_id"
                                                                       value="<?php echo $capa_data->id; ?>"/>
                                                                <input type="text" class="form-control capa_ref_no"
                                                                       readonly=""
                                                                       value="<?php echo $capa_data->capa_reference_no; ?>"/>
                                                            </div>
                                                            <div>
                                                                <input type="text" class="form-control capa_action"
                                                                       name="capa_action[]"
                                                                       value="<?php echo $capa_data->capa_text; ?>"/>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div>
                                                                <select class="form-control capa_owner"
                                                                        name="capa_owner[]" value="">
                                                                    <option value=""> ---- Select User ----</option>
                                                                    <option style='text-align:center;' value=''
                                                                            disabled> ----------------------------------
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
                                                                        $owner_selected = "";
                                                                        if ($capa_data->capa_owner == $u->id) {
                                                                            $owner_selected = "selected";
                                                                        }
                                                                        echo "<option " . $owner_selected . " value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                                                        $prev = $u->department_name;
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div>
                                                                <input type="hidden" name="capa_files_count[]" value="0"
                                                                       class="capa_files_count"/>
                                                                <input type="file" name="capa_files[]"
                                                                       class="form-control capa_files" multiple>
                                                                <div class="documents_capa_files">
                                                                    <?php
                                                                    if (count($capa_data->documents) > 0) {
                                                                        foreach ($capa_data->documents as $document_files) {
//                                                                        echo $capa_dir . '/' . $capa_data->id;

                                                                            $file_url = base_url($capa_dir . '/' . $capa_data->id . "/" . $document_files->name);
                                                                            if (getMimeType(base_url($file_url))) {
                                                                                echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . $file_url . "'>" . $document_files->name . "</a>  "
                                                                                    . " <input type='button'  data-url='" . $file_url . "' value='Download' class='btn btn-success download_file' />";
                                                                                echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $document_files->name . "'   /> <br />";
                                                                            } else {
                                                                                echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $document_files->name . "' href='" . $file_url . "'>" . $document_files->name . "  </a> <input type='button' value='Download' class='btn btn-success'  />  ";
                                                                                echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $document_files->id . "'   /> <br />";
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div>
                                                                <input type="text"
                                                                       class="form-control datepick closure_date"
                                                                       readonly="" name="closure_date[]"
                                                                       value="<?php echo date('d-M-Y', strtotime($capa_data->target_date)); ?>"/>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <input type="button" value="Add CAPA"
                                                                   class="btn btn-success add_capa"/>
                                                            <input type="button" value="Remove CAPA"
                                                                   class="btn btn-danger remove_capa"
                                                                   data-capa-id="<?php echo $capa_data->id; ?>"/>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                                </tbody>

                                            </table>
                                        </div>

                                    </div>
                                    <?php
                                }
                            } else {
                                ?>

                                <div class="details_block">
                                    <div class="form-group">
                                        <div class="input text required">
                                            <div class="col-md-6">
                                                <label for="">Observation Type</label>
                                            </div>
                                            <div class="col-md-6 right" style="text-align: right;">
                                                <a href="#" class="add_main_details btn btn_small btn-primary">Add</a>
                                                <a href="#"
                                                   class="remove_main_details btn btn_small btn-danger">Remove</a>
                                            </div>
                                            <input type="hidden" name="audit_transaction_id[]"
                                                   class="audit_transaction_id" value="0">
                                            <select name="observation_type[]" class="form-control observation_type">
                                                <option value="">----Select Observation Type----</option>
                                                <option value="1">Critical</option>
                                                <option value="2">Major</option>
                                                <option value="3">Minor</option>
                                                <option value="4">Other</option>
                                                <option value="5">Recommandation</option>
                                            </select>
                                        </div>
                                    </div>
                                    <br/>
                                    <div class="form-group">
                                        <div class="input text textarea">
                                            <label for="details">Details of Observation<span style="color:#7fc02c;">(Give detailed description of the Deviation.)</span></label>
                                            <input type="hidden" name="details_files_count[]"
                                                   class="details_files_count" value="0"/>
                                            <textarea name="details[]" class="form-control details"></textarea>
                                            <input type="file" name="details_files[]" class="form-control details_files"
                                                   id="details_files" multiple>
                                        </div>
                                    </div>
                                    <br/>

                                    <div class="form-group">
                                        <div class="input text textarea">
                                            <label for="details">Observation Response<span style="color:#7fc02c;">(Give detailed of observation.)</span></label>
                                            <input type="hidden" name="response_detail_files_count[]" value="0"
                                                   class="response_detail_files_count"/>
                                            <textarea name="response_details[]"
                                                      class="form-control response_details"></textarea>
                                            <input type="file" name="response_detail_files[]"
                                                   class="form-control response_detail_files" id="response_detail_files"
                                                   multiple>
                                        </div>

                                    </div>
                                    <br/>
                                    <div class="form-group">
                                        <div class="input text required">
                                            <label for="target_date">Target Date</label>
                                            <input type="text" name="target_date[]"
                                                   class="form-control target_date datepick" readonly="" value=""/>
                                        </div>
                                    </div>
                                    <br/>
                                    <div class="form-group">
                                        <div class="input text required">

                                            <label for="is_capa_required">Is proposed preventive action
                                                required? </label>
                                            <select name="is_capa_required[]" class="is_capa_required">
                                                <option value="0">No</option>
                                                <option value="1">Yes</option>
                                            </select>
                                            <!--                                    <input type="radio" name="is_capa_required[]"  class="is_capa_required" value="0" checked="" /> No
                                                                                <input type="radio" name="is_capa_required[]"  class="is_capa_required" value="1" /> Yes-->
                                        </div>
                                    </div>
                                    <br/>


                                    <div class="show_capa" style="display: none;">
                                        <input type="hidden" name="capa_rec_count[]" value="0" class="capa_rec_count"/>

                                        <table class="table table-bordered capa_table">
                                            <thead>
                                            <tr>
                                                <th>Action</th>
                                                <th>Action Owner</th>
                                                <th>CAPA Document</th>
                                                <th>Target Closure Date.</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr class="capa_table_tr">
                                                <td>
                                                    <div>
                                                        <input type="hidden" name="capa_id[]" class="capa_id"
                                                               value="0"/>
                                                        <input type="text" class="form-control capa_action"
                                                               name="capa_action[]" value=""/>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div>
                                                        <select class="form-control capa_owner" name="capa_owner[]"
                                                                value="">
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
                                                    </div>
                                                </td>
                                                <td>
                                                    <div>
                                                        <input type="hidden" name="capa_files_count[]" value="0"
                                                               class="capa_files_count"/>
                                                        <input type="file" name="capa_files[]"
                                                               class="form-control capa_files" multiple>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div>
                                                        <input type="text" class="form-control datepick closure_date"
                                                               readonly="" name="closure_date[]" value=""/>
                                                    </div>
                                                </td>

                                                <td>
                                                    <input type="button" value="Add CAPA"
                                                           class="btn btn-success add_capa"/>
                                                    <input type="button" value="Remove CAPA"
                                                           class="btn btn-danger remove_capa hidden"/>
                                                </td>
                                            </tr>
                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <?php
                        $level = "1";
                        $show_submit = true;
                        $allow_edit = true;
                        $is_previous_approved = 0;
                        if ($audit_data->is_level_1_approved == "1") {

                            $is_previous_approved = 1;
                            $allow_edit = false;
                        }
                        ?>
                    </div>
                    <div class="box-footer">
                        <input type="text" class="hidden" id="audit_id" name="audit_id"
                               value="<?php echo $audit_data->id; ?>"/>

                        <div class="left show_submit" style="display: inline;">
                            <a href="<?php echo site_url(); ?>/audit" class="btn btn-primary">Back</a>
                            <button class="btn btn-success" type="button" class="add" id="add">Submit</button>
                        </div>
                        <input type="text" class="form-control level hidden" id="level" name="level"
                               value="<?php echo $level; ?>"/>
                        <input type="text" class="form-control is_previous_approved hidden" id="is_previous_approved"
                               name="is_previous_approved" value="<?php echo $is_previous_approved; ?>"/>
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
                        <?php
                        $c_user = $this->session->userdata('id');
                        $created_by = $audit_data->created_by;
                        if ($audit_data->is_level_1_approved == "0") {
//                                echo "came here at level 1";
                            if ($audit_data->is_in_review == 0 && $audit_data->is_in_for_approvel == 0 && $audit_data->is_approved == 0) {
                                ?>
                                <input type="button" id="send_for_review" class="btn btn-success btn-lg send_for_review"
                                       style="float :right;margin-right: 100px" value="Send For Review">
                                <?php
                            } else if (($c_user !== $created_by || $c_user == 1) && $permissions->review_doc == 1 && $audit_data->is_in_review == 1 && $audit_data->is_in_for_approvel == 0 && $audit_data->is_approved == 0) {
                                $show_submit = false;
                                $allow_edit = false;
                                ?>
                                <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                       class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                <input type="button" id="send_for_approve"
                                       class="btn btn-success btn-lg send_for_approve"
                                       style="float :right;margin-right: 100px" value="Send For Approval">

                                <?php
                            } else if (($c_user !== $created_by || $c_user == 1) && $permissions->approve_doc == 1 && $audit_data->is_in_review == 0 && $audit_data->is_in_for_approvel == 1 && $audit_data->is_approved == "0") {
                                $show_submit = false;
                                $allow_edit = false;
                                ?>
                                <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                       class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                <input type="button" id="confirm_review" class="btn btn-success btn-lg confirm_review"
                                       style="float :right;margin-right: 100px" value="Approve">
                                <?php
                            }
                        }
                        if ($audit_data->is_approved == "1") {
                            $allow_edit = true;
                        }
                        ?>
                    </div>

                </form>

                <br clear="all">
                <br clear="all">
                <div class="col-md-12">

                    <textarea hidden="" rows="7" readonly="" style="width:100%" id="review_history"
                              name="review_history"></textarea>
                </div>
                <br clear="all"/>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>

<div class="loading">Loading&#8230;</div>
<!-- /.box -->


<script type="text/javascript">
    (function ($) {
        /**
         * Auto-growing textareas; technique ripped from Facebook
         *
         *
         * http://github.com/jaz303/jquery-grab-bag/tree/master/javascripts/jquery.autogrow-textarea.js
         */
        $.fn.autogrow = function (options) {
            return this.filter('textarea').each(function () {
                var self = this;
                var $self = $(self);
                var minHeight = $self.height();
                var noFlickerPad = $self.hasClass('autogrow-short') ? 0 : parseInt($self.css('lineHeight')) || 0;
                var settings = $.extend({
                    preGrowCallback: null,
                    postGrowCallback: null
                }, options);

                var shadow = $('<div></div>').css({
                    position: 'absolute',
                    top: -10000,
                    left: -10000,
                    width: $self.width(),
                    fontSize: $self.css('fontSize'),
                    fontFamily: $self.css('fontFamily'),
                    fontWeight: $self.css('fontWeight'),
                    lineHeight: $self.css('lineHeight'),
                    resize: 'none',
                    'word-wrap': 'break-word'
                }).appendTo(document.body);

                var update = function (event) {
                    var times = function (string, number) {
                        for (var i = 0, r = ''; i < number; i++)
                            r += string;
                        return r;
                    };

                    var val = self.value.replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/\n$/, '<br/>&#xa0;')
                        .replace(/\n/g, '<br/>')
                        .replace(/ {2,}/g, function (space) {
                            return times('&#xa0;', space.length - 1) + ' '
                        });

                    // Did enter get pressed?  Resize in this keydown event so that the flicker doesn't occur.
                    if (event && event.data && event.data.event === 'keydown' && event.keyCode === 13) {
                        val += '<br />';
                    }

                    shadow.css('width', $self.width());
                    shadow.html(val + (noFlickerPad === 0 ? '...' : '')); // Append '...' to resize pre-emptively.

                    var newHeight = Math.max(shadow.height() + noFlickerPad, minHeight);
                    if (settings.preGrowCallback != null) {
                        newHeight = settings.preGrowCallback($self, shadow, newHeight, minHeight);
                    }

                    $self.height(newHeight);

                    if (settings.postGrowCallback != null) {
                        settings.postGrowCallback($self);
                    }
                }

                $self.change(update).keyup(update).keydown({event: 'keydown'}, update);
                $(window).resize(update);

                update();
            });
        };
    })(jQuery);

    $(document).ready(function () {


        $('input').attr('disabled', 'disabled');
        $('textarea').attr('disabled', 'disabled');
        $('.add_main_details').attr('disabled', 'disabled');
        $('.remove_main_details').attr('disabled', 'disabled');
        $('#review').removeAttr('disabled');
        $('#send_for_review').removeAttr('disabled');
        $('#complete_review').removeAttr('disabled');
        $('#send_for_approve').removeAttr('disabled');
        $('#confirm_review').removeAttr('disabled');

        $('#audit_add').find("textarea").each(function () {
            $(this).autogrow();
        });

        <?php if ($show_submit == false) {
        ?>
        $('.show_submit').hide();
        <?php } else { ?>
        $('.show_submit').show();
        <?php } ?>

        <?php if ($allow_edit == false) { ?>
        $('.main_data').find('input, textarea, button, select').attr('disabled', 'disabled');
        $('.main_data').find('.add_main_details').attr('disabled', 'disabled');
        $('.main_data').find('.remove_main_details').attr('disabled', 'disabled');
        <?php }else{ ?>
        $('.main_data').find('input, textarea, button, select').removeAttr('disabled');
        $('.main_data').find('.add_main_details').removeAttr('disabled');
        $('.main_data').find('.remove_main_details').removeAttr('disabled');
        <?php } ?>


        var user_id = $('#user_id').val();
        $.ajax({
            type: 'POST',
            url: site_url + "/audit/get_review", data: {
                user_id: user_id,
                id: $('#audit_id').val()
            },
            success: function (data) {
                var data_res = $.parseJSON(data);
                console.log(data_res);
                var count = 1;
                data_res = data_res.reverse();
                if (data_res.length > 0) {
                    for (var i = 0; i <= data_res.length - 1; i++) {
                        $('#review_history').append('(' + (data_res.length - i) + ') ' + data_res[i].comment + ' at ' + data_res[i].created + ', \n');
                        count++;
                    }
                    var data_rev = data_res.reverse();

                }
            }
        });


        var details_files_collection = [];
        var response_detail_files_collection = [];
//        var capa_files_collection = Array.from(Array(10), () => new Array(10)); 
        var capa_files_collection = [];
        for (var i = 0; i < 10; i++) {
            capa_files_collection[i] = [];
        }

        $(document).on('change', '.details_files', function (e) {
            var file_count = 0;
            var file_collection = [];
            var files = e.target.files;
            $.each(files, function (i, file) {
                file_count++;
                file_collection.push(file);
            });
            $(this).closest('div').find('.details_files_count').val(file_count);
//            alert($(this).closest('div').find('.details_files_count').val());            
            details_files_collection[$('.details_files').index(this)] = file_collection;
//            console.log(details_files_collection);
        });
        $(document).on('change', '.response_detail_files', function (e) {
            var file_count = 0;
            var file_collection = [];
            var files = e.target.files;
            $.each(files, function (i, file) {
                file_count++;
                file_collection.push(file);
            });
            $(this).closest('div').find('.response_detail_files_count').val(file_count);
            response_detail_files_collection[$('.response_detail_files').index(this)] = file_collection;
//            console.log(response_detail_files_collection);
        });
        $(document).on('change', '.capa_files', function (e) {
            var file_count = 0;
            var file_collection = [];
            var files = e.target.files;
            $.each(files, function (i, file) {
                file_count++;
                file_collection.push(file);
            });
            $(this).closest('td').find('.capa_files_count').val(file_count);
            var insert_index = $(this).closest('.details_block').prevAll().length;
            var file_insert_index = parseInt($(this).closest('.capa_table').prev('.capa_table_tr').length) + 1;
//            alert(insert_index);
//            alert(file_insert_index);
            capa_files_collection[insert_index][file_insert_index] = file_collection;


//            console.info(capa_files_collection);
        });


        $(document).on("change", ".is_capa_required", function () {
//            alert();
//            var selectedValue = $(this).prop("checked");
            var checkRadio = $(this).val();
            if (checkRadio === "1") {
                $(this).closest('.details_block').find('.show_capa').show();
            } else {
                $(this).closest('.details_block').find('.show_capa').hide();
            }
        });

        function add_main_details() {
//            $("div.details_block:last").clone().appendTo("div.main_details");
            var obj = $('div.details_block:last');
            obj.find('textarea').val('');
            obj.find('input:text').val('');
            obj.find('select').val('');
            obj.find('.is_capa_required').val('0');
            obj.find('.show_capa').css('display', 'none');
            obj.find('input:file').val('');
            obj.find('.capa_files_count').val('0');
            obj.find('.response_detail_files_count').val('0');
            obj.find('.details_files_count').val('0');
            obj.find('.documents_audit_files').remove();
            obj.find('.documents_response_files').remove();
            obj.find('.documents_capa_files').remove();
            obj.find('.audit_transaction_id').val('0');
            obj.find('.capa_id').val('0');
            obj.find('.remove_capa').attr('data-capa-id', '');

            obj.find('input:text').attr('required', true);
            obj.find('select').attr('required', true);
            obj.find('textarea').attr('required', true);
            if (obj.find('.capa_table_tr').length > 1) {
                obj.find('.capa_table_tr').each(function (index) {
                    if (index > 0) {
                        $(this).remove();
                    }
                })
            }
        }

        $(document).on('click', '.remove_main_details', function (e) {
            e.preventDefault();
            var transaction_id = $(this).closest('div.details_block').find('.audit_transaction_id').val();

            if (transaction_id == 0) {

                matched = $("a.remove_main_details");
                if (matched.size() == 1) {
                    add_main_details();
                } else {
                    $(this).closest('div.details_block').remove();
                }
            } else {
                matched = $("a.remove_main_details");
                if (matched.size() == 1) {
                    // alert('delete from database ' + transaction_id);

                    swal({
                        title: "Are you sure?",
                        text: "You will not be able recover this record",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes delete it!",
                        closeOnConfirm: false
                    }, function () {
                        $.ajax({
                            url: site_url + "Audit/delete_transaction",
                            type: 'POST',
                            data: {
                                id: transaction_id

                            },
                            success: function (data) {
                                add_main_details();
                            }
                        });
                        swal("Deleted", "Record  has been deleted.", "success");
                    });

                    // alert("clear all fields");
                } else {
                    // alert('delete from database ' + transaction_id);
                    swal({
                        title: "Are you sure?",
                        text: "You will not be able recover this record",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes delete it!",
                        closeOnConfirm: false
                    }, function () {
                        $.ajax({
                            url: site_url + "Audit/delete_transaction",
                            type: 'POST',
                            data: {
                                id: transaction_id

                            },
                            success: function (data) {
                                $(this).closest('div.details_block').remove();
                            }
                        });
                        swal("Deleted", "Record  has been deleted.", "success");
                    });

                }

            }
        });
        $(document).on('click', '.add_main_details', function (e) {

            e.preventDefault();

//            var input_index = parseInt($('.o_type').length) + 1;


            $("div.details_block:last").clone().appendTo("div.main_details");
            var obj = $('div.details_block:last');
            obj.find('textarea').val('');
            obj.find('input:text').val('');
            obj.find('select').val('');
            obj.find('.is_capa_required').val('0');
            obj.find('.show_capa').css('display', 'none');
            obj.find('input:file').val('');
            obj.find('.capa_files_count').val('0');
            obj.find('.response_detail_files_count').val('0');
            obj.find('.details_files_count').val('0');
            obj.find('.documents_audit_files').remove();
            obj.find('.documents_response_files').remove();
            obj.find('.documents_capa_files').remove();
            obj.find('.audit_transaction_id').val('0');
            obj.find('.capa_id').val('0');
            obj.find('.remove_capa').attr('data-capa-id', '');

            obj.find('input:text').attr('required', true);
            obj.find('select').attr('required', true);
            obj.find('textarea').attr('required', true);
            if (obj.find('.capa_table_tr').length > 1) {
                obj.find('.capa_table_tr').each(function (index) {
                    if (index > 0) {
                        $(this).remove();
                    }
                })
            }


        });


        $('.multiselect-ui').multiselect({
            "includeSelectAllOption": true
        });
        $('.target_date').datetimepicker({
            format: "dd-M-yyyy",
            autoclose: true,
            todayHighlight: true,
            minView: 2,
            startDate: new Date()
        });
//        $('.audit_date').datetimepicker({
//            format: "dd-M-yyyy",
//            autoclose: true,
//            todayHighlight: true,
//            minView: 2,
//            startDate: new Date()
//        });
        $('body').on('focus', ".datepick", function () {
            $(this).datetimepicker({
                format: "dd-M-yyyy",
                autoclose: true,
                todayHighlight: true,
                minView: 2,
                startDate: new Date()
            });
        });

        $('#audit_add').find("input:text").keyup(function (e) {

            if ($(this).val().trim() == "") {
                $(this).closest('div').removeClass('has-error');
                $(this).closest('div').find('span').remove()
            }
        });
        $('#audit_add').find("textarea").keyup(function (e) {
            if ($(this).val().trim().length > 0) {
                $(this).closest('div').removeClass('has-error');
                $(this).closest('div').find('span').remove()
            }
        });
        $('#audit_add').find("select").change(function (e) {
            if ($(this).val().trim() == "") {
                $(this).closest('div').removeClass('has-error');
                $(this).closest('div').find('span').remove()
            }
        });
        $("#add").on("click", function (e) {
            var is_valid = true;
            $('#audit_add').find("input:text").each(function () {
                if ($(this).hasClass("hidden")) {
                    return true;
                }
                if ($(this).attr("type") == "hidden") {
                    return true;
                }
                if ($(this).val().trim() == "") {

                    $(this).closest('div').removeClass('has-error');
                    $(this).closest('div').find('span').remove();

                    $(this).closest('div').addClass('has-error');
                    var name = $(this).attr('name');
                    name = name.replace(/[^a-zA-Z ]/g, " ");
                    is_valid = false;
                    var span = $('<span />').text(name + " is required").attr({'class': 'error-span'});

                    span.insertAfter($(this));
                } else {
                    $(this).closest('div').removeClass('has-error');
                    $(this).closest('div').find('span').remove();
                }

            });

            $('#audit_add').find("textarea").each(function () {

                if ($(this).val().trim().length <= 0) {

                    $(this).closest('div').removeClass('has-error');
                    $(this).closest('div').find('span').remove();

                    $(this).closest('div').addClass('has-error');

                    var name = $(this).attr('name');
                    name = name.replace(/[^a-zA-Z ]/g, " ");
                    is_valid = false;
                    var span = $('<span />').text(name + " is required").attr({'class': 'error-span'});

                    span.insertAfter($(this));
                } else {
                    $(this).closest('div').removeClass('has-error');
                    $(this).closest('div').find('span').remove();
                }
            });
            $('#audit_add').find("select").each(function () {


                if ($(this).val().trim() == "") {

                    $(this).closest('div').removeClass('has-error');
                    $(this).closest('div').find('span').remove();

                    $(this).closest('div').addClass('has-error');

                    var name = $(this).attr('name');
                    name = name.replace(/[^a-zA-Z ]/g, " ");
                    is_valid = false;
                    var span = $('<span />').text(name + " is required").attr({'class': 'error-span'});

                    span.insertAfter($(this));
                } else {
                    $(this).closest('div').removeClass('has-error');
                    $(this).closest('div').find('span').remove();
                }
            });
//            alert(is_valid);
            if (is_valid) {

                e.preventDefault();
                var form = $('#audit_add')[0];
                // Create an FormData object
                var formData = new FormData(form);
                formData.append('details_files', details_files_collection[0]);
                formData.append('response_detail_files', response_detail_files_collection[0]);
                formData.append('capa_files', capa_files_collection[0]);

                $.ajax({
                    url: site_url + "/audit/update_audit",
                    type: 'POST',
                    data: formData,
                    cache: false,
                    processData: false,
                    contentType: false,
                    success: function (data) {
                        $('#loading').hide();
                        // alert(data);
                        data = $.parseJSON(data);
                        if (data.status == 'TRUE') {

                            $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                            $("html, body").animate({scrollTop: 0}, "slow");
                            setTimeout(function () {
//                                window.location = site_url + '/audit/edit_audit/' + data.audit_id;
                                //                                        $('#sop_id').val(data.sop_id);
                            }, 3000);
                        } else {
                            $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving SOP Please try again later.</h4></div>");
                        }
                    }
                });
            }
        });
        $(document).on('click', '.add_capa', function () {


            var $tr = $(this).closest('tr');
            var $tbody = $(this).closest('tbody');
            var $clone = $tr.clone();
            $clone.find(':text').val('');
            $clone.find('select').val('');
            $clone.find(':file').val('');
            $clone.find(':button').removeClass('hidden');
            $clone.find('.documents_capa_files').remove();
            $clone.find('.capa_id').val('0');
            $clone.find('.remove_capa').attr('data-capa-id', '');
            $tbody.append($clone);
            var total_rows = $(this).closest('.show_capa').find('.capa_table_tr').length;
            $(this).closest('.show_capa').find('.capa_rec_count').val(total_rows);
//            alert($(this).closest('.show_capa').find('.capa_rec_count').val());
        });
        $(document).on('click', '.remove_capa', function () {
            $(this).closest('tr').remove();
        });


        $('#send_for_review').click(function () {
            var id = $('#audit_id').val();
            var level = $('#level').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'audit_master';
            var review = $('#review').val();


//            if (review != '') {
            $.ajax({
                type: 'POST',
                url: site_url + "Audit/send_for_review",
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
                        window.location = site_url + 'audit';
                    });
                }
            });
//            } else {
//                $('.err_msg').show();
//            }
        });
        $('#complete_review').click(function () {

            var id = $('#audit_id').val();
            var level = $('#level').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'audit_master';
            var review = $('#review').val();

            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "audit/send_it_back",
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

                            window.location = site_url + 'audit';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });
        $('#send_for_approve').click(function () {

            var id = $('#audit_id').val();
            var level = $('#level').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'audit_master';
            var review = $('#review').val();
            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "audit/send_for_approval",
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

                            window.location = site_url + 'audit';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });

        $('#confirm_review').click(function () {

            var id = $('#audit_id').val();
            var level = $('#level').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'audit_master';
            var review = $('#review').val();

            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "audit/approve_audit",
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
                            title: "Success", text: 'Incident approved successfully.',
                            type: "success"
                        }, function () {

                            window.location = site_url + 'audit';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });


    });
</script>