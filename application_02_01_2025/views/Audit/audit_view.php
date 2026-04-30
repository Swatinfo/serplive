<!-- Content Wrapper. Contains page content -->
<style>
    .checkbox label span{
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

    .datetimepicker td.day, .datetimepicker th.switch,.datetimepicker th.prev,.datetimepicker th.next {
        width: 40px !important;
    }
    .datetimepicker table {
        width: 100% !important;
    }
    .dropdown-menu {
        min-width: 25%;
    }
    #testList ul{  
        background-color:#eee;  
        cursor:pointer;  
        z-index: 111111111;
    }  
    #testList ul li{  
        padding:12px;  
    }  
    #maintainenceList ul{  
        background-color:#eee;  
        cursor:pointer;  
    }  
    #maintainenceList ul li{  
        padding:12px;  
    }  
    .main_details{
        border: 2px solid #00c0ef;
        padding: 10px;
    }
    .details_block{
        border: 1px solid #7fc02c;
        padding: 10px;
    }
    .error-span{
        text-transform: capitalize;
        color:#dd4b39 !important;
    }
</style>
<?php

function objectToArray($d) {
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

function multiSearch(array $array, array $pairs) {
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
                    <!--<div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>-->
                    <div class="form-group">
                        <div class="input text required">
                            <label for="audit_date">Audit Date</label>
                            <input type="text" name="audit_date" class="form-control audit_date"   id="audit_date"  readonly="" value="<?php echo date("d-M-Y", strtotime($audit_data->audit_date)); ?>"/>
                        </div>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="reference_no">Ref No.</label>
                            <input type="text" name="reference_no" class="form-control reference_no"   id="reference_no"  value="<?php echo $audit_data->arc_ref_no; ?>"/>
                        </div>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="audit_type">Audit Type</label>
                            <select name="audit_type" id="audit_type" class="form-control audit_type"  >
                                <option value="">----Select Type----</option>

                                <option <?php
                                if ($audit_data->audit_type == 1) {
                                    echo "selected";
                                };
                                ?> value="1">Internal</option>
                                <option <?php
                                if ($audit_data->audit_type == 2) {
                                    echo "selected";
                                };
                                ?> value="2">External</option>
                                <option  <?php
                                if ($audit_data->audit_type == 3) {
                                    echo "selected";
                                };
                                ?> value="3">Partner</option>


                            </select>
                        </div>
                    </div>


                    <br />

                    <div class="main_details">
                        <?php foreach ($audit_transactions as $audit_transaction) { ?>
                            <div class="details_block">
                                <div class="form-group">
                                    <div class="input text required">
                                        <div class="col-md-6">
                                            <label for="">Observation Type</label>
                                        </div>
                                        <div class="col-md-6 right" style="text-align: right;">
<!--                                            <a href="#" class="add_main_details btn btn_small btn-primary">Add</a>
                                            <a href="#" class="remove_main_details btn btn_small btn-danger">Remove</a>-->
                                        </div>
                                        <input type="hidden" name="audit_transaction_id[]" class="audit_transaction_id" value="<?php echo $audit_transaction->id; ?>" />
                                        <select name="observation_type[]" class="form-control observation_type"  >
                                            <option <?php
                                            if ($audit_transaction->observation_type == "") {
                                                echo "selected";
                                            };
                                            ?>  value="">----Select Observation Type----</option>
                                            <option <?php
                                            if ($audit_transaction->observation_type == 1) {
                                                echo "selected";
                                            };
                                            ?>  value="1">Critical</option>
                                            <option <?php
                                            if ($audit_transaction->observation_type == 2) {
                                                echo "selected";
                                            };
                                            ?>  value="2">Major</option>
                                            <option <?php
                                            if ($audit_transaction->observation_type == 3) {
                                                echo "selected";
                                            };
                                            ?>  value="3">Minor</option>
                                            <option <?php
                                            if ($audit_transaction->observation_type == 4) {
                                                echo "selected";
                                            };
                                            ?>  value="4">Other</option>
                                            <option <?php
                                            if ($audit_transaction->observation_type == 5) {
                                                echo "selected";
                                            };
                                            ?>  value="5">Recommandation</option>
                                        </select>
                                    </div>
                                </div>
                                <br />
                                <div class="form-group">
                                    <div class="input text textarea">
                                        <label for="details">Details of Observation<span style="color:#7fc02c;">(Give detailed description of the Deviation.)</span></label>
                                        <input type="hidden" name="details_files_count[]" class="details_files_count" value="0" />
                                        <textarea  name="details[]" class="form-control details" ><?php echo $audit_transaction->details; ?></textarea>
                                        <input type="file" name="details_files[]" class="form-control details_files"  multiple>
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
                                <br />

                                <div class="form-group">
                                    <div class="input text textarea">
                                        <label for="details">Observation Response<span style="color:#7fc02c;">(Give detailed of observation.)</span></label>
                                        <input type="hidden" name="response_detail_files_count[]" value="0" class="response_detail_files_count" />
                                        <textarea  name="response_details[]" class="form-control response_details" ><?php echo $audit_transaction->response_details; ?></textarea>
                                        <input type="file" name="response_detail_files[]" class="form-control response_detail_files"  multiple>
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
                                <br />
                                <div class="form-group">
                                    <div class="input text required">
                                        <label for="target_date">Target Date</label>
                                        <input type="text" name="target_date[]" class="form-control target_date datepick"  readonly=""  value="<?php echo date("d-M-Y", strtotime($audit_transaction->target_date)); ?>"/>
                                    </div>
                                </div>
                                <br />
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
                                        <label for="is_capa_required">Is proposed preventive action required? </label>
                                        <select name="is_capa_required[]" class="is_capa_required">
                                            <option <?php echo $selected1; ?>>No</option>
                                            <option <?php echo $selected2; ?>>Yes</option>
                                        </select>

                                    </div>
                                </div>
                                <br />


                                <div class="show_capa" style="<?php echo $style; ?>">



                                    <input type="hidden" name="capa_rec_count[]" value="0" class="capa_rec_count" />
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
                                            <?php foreach ($audit_transaction->capa as $capa_data) { ?>
                                                <tr class="capa_table_tr">
                                                    <td>
                                                        <div>
                                                            <input type="hidden" name="capa_id[]" class="capa_id" value="<?php echo $capa_data->id; ?> " />
                                                            <input type="text" class="form-control capa_action" name="capa_action[]"   value="<?php echo $capa_data->capa_text; ?>"  />
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <select class="form-control capa_owner" name="capa_owner[]"  value="">
                                                                <option value=""> ---- Select User ---- </option>
                                                                <option style='text-align:center;' value='' disabled> ---------------------------------- </option>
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
                                                            <input type="hidden" name="capa_files_count[]" value="0" class="capa_files_count" />
                                                            <input type="file"  name="capa_files[]" class="form-control capa_files" multiple >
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
                                                            <input type="text" class="form-control datepick closure_date" readonly="" name="closure_date[]"  value="<?php echo date('d-M-Y', strtotime($capa_data->target_date)); ?>"   />
                                                        </div>
                                                    </td>

                                                    <td>
                                                        <input type="button" value="Add CAPA" class="btn btn-success add_capa"/>
                                                        <input type="button" value="Remove CAPA" class="btn btn-danger remove_capa" data-capa-id="<?php echo $capa_data->id; ?>"/>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>

                                    </table>
                                </div>

                            </div>
                        <?php } ?>
                    </div>
                    <div class="box-footer">
                        <input type="text" class="hidden" id="audit_id" name="audit_id" value="<?php echo $audit_data->id; ?>" />
                        <a href="<?php echo site_url(); ?>/audit" class="btn btn-primary">Back</a> 
                    </div>

                </form>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
<div class="loading">Loading&#8230;</div>
<!-- /.box -->

<script type="text/javascript">

    $(document).ready(function () {

       $("form :input").attr("disabled","disabled");
       $("textarea").attr("disabled","disabled");
       $("form :select").attr("disabled","disabled");       
       $("form :a").attr("disabled","disabled");       

    });
</script>