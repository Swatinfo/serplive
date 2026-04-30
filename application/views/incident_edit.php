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
        min-width: 250px;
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

    .selectwrapper {
        padding: 20px;
        height: 150px;
    }

    .selectwrapper .open > .dropdown-menu {
        overflow: scroll;
        height: 400px;
        width: auto;
        min-width: 800px;
    }

    .selectwrapper .multiselect-container > li {
        padding: 0;
        height: 25px;
        width: 50%;
        display: inline-block;
    }
</style>
<?php
$incidents_data = $incidents_data[0];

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

/*$capa_documents_array = objectToArray($capa_documents);
$capa_document = $capa_documents_array;*/

$documents_array = objectToArray($documents);


$details_files = multiSearch($documents_array, array('type' => '6', 'sub_type' => 'incident_details_files'));
$impact_files = multiSearch($documents_array, array('type' => '6', 'sub_type' => 'incident_impact_files'));
$corrective_files = multiSearch($documents_array, array('type' => '6', 'sub_type' => 'incident_corrective_action_files'));
$investingation_files = multiSearch($documents_array, array('type' => '6', 'sub_type' => 'incident_investigation_files'));
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Edit Incident
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="incident_add" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <!--<div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>-->
                    <div class="main_data">
                        <div class="form-group">
                            <legend>Edit Incident - <?php echo $incidents_data->reference_no; ?> </legend>
                            <div class="input text required">
                                <label for="reference_no">Ref No.<span style="color:#bd2121;"></span></label>
                                <input type="text" name="reference_no" class="form-control reference_no"
                                       id="reference_no" readonly=""
                                       value="<?php echo $incidents_data->reference_no; ?>"/>
                                <input type="text" name="incident_id" class="form-control incident_id hidden"
                                       id="incident_id" readonly="" value="<?php echo $incidents_data->id; ?>"/>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="i_type">Incident Type</label>
                                <select name="i_type" id="i_type" class="form-control i_type">
                                    <option value="">----Select Type----</option>
                                    <?php
                                    $i_types = array(
                                        "5" => "Measurement",
                                        "2" => "Material",
                                        "3" => "Method",
                                        "1" => "Manpower",
                                        "4" => "Machines",
                                        "6" => "Environment",
                                    );
                                    foreach ($i_types as $key => $i_type) {
                                        if ($key == $incidents_data->i_type) {

                                            echo "<option selected='' value='" . $key . "'>" . $i_type . "</option>";
                                        } else {
                                            echo "<option value='" . $key . "'>" . $i_type . "</option>";
                                        }
                                    }
                                    $incident_date = "";
                                    if ($incidents_data->incident_date !== "0000-00-00") {
                                        $incident_date = date('d-M-Y H:i', strtotime($incidents_data->incident_date));
                                    }

                                    $incident_init_date = "";
                                    if ($incidents_data->incident_init_date !== "0000-00-00") {
                                        $incident_init_date = date('d-M-Y', strtotime($incidents_data->incident_init_date));
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="incident_date">Incident Investigation Initiation Date</label>
                                <input type="text" name="incident_init_date" class="form-control incident_init_date"
                                       id="incident_init_date" readonly="" value="<?php echo $incident_init_date; ?>"/>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="incident_date">Incident Date</label>
                                <input type="text" name="incident_date" class="form-control incident_date"
                                       id="incident_date" readonly="" value="<?php echo $incident_date; ?>"/>
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="testing_ref_no">Test Reference No.</label>
                                <input type="text" name="testing_ref_no"
                                       class="form-control testing_ref_no autocompletetext" id="testing_ref_no"
                                       value="<?php echo $incidents_data->testing_ref_no; ?>"/>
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
                                       id="maintainence_ref_no"
                                       value="<?php echo $incidents_data->maintainence_ref_no; ?>"/>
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
                            <div class="input text textarea">
                                <label for="details">Details of Incidence<span style="color:#7fc02c;">(Give detailed description of the incidence/Discrepancy.)</span></label>
                                <textarea id="details" name="details"
                                          class="form-control details"><?php echo $incidents_data->details; ?></textarea>
                                <input type="file" id="details_files" name="details_files" class="form-control"
                                       multiple>
                                <?php
                                if (!empty($details_files)) {
                                    foreach ($details_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/Incident/' . $incidents_data->id . '/details_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/Incident/' . $incidents_data->id . '/details_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/Incident' . $incidents_data->id . '/details_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' />";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/Incident/' . $incidents_data->id . '/details_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  />";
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
                                <label for="impact">System/Process Affected</label>
                                <textarea id="impact" name="impact"
                                          class="form-control impact"><?php echo $incidents_data->impact; ?></textarea>
                                <input type="file" id="impact_files" name="impact_files" class="form-control" multiple>
                                <?php
                                if (!empty($impact_files)) {
                                    foreach ($impact_files as $key => $doc) {
                                        if (getMimeType(base_url('uploads/Incident/' . $incidents_data->id . '/impact_files/' . $doc['name']))) {
                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/Incident/' . $incidents_data->id . '/impact_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  "
                                                . " <input type='button'  data-url='" . base_url('uploads/Incident' . $incidents_data->id . '/impact_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' />";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        } else {
                                            echo "<br /><a style='width:50%;  margin-right: 2%;'  download='" . $doc['name'] . "' href='" . base_url('uploads/Incident/' . $incidents_data->id . '/impact_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  />  ";
                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br/>

                        <div class="input textarea">
                            <label for="has_history">Has historiological check performed?</label>
                            <textarea id="has_history" name="has_history"
                                      class="form-control has_history"><?php echo $incidents_data->has_history; ?></textarea>
                        </div>
                        <br/>
                        <div class="input textarea">

                            <label for="investigation">Details of Investigation
                                <!--<span style="color:#7fc02c;">(Give detailed description of the primary investigation.)</span>-->
                            </label>
                            <textarea id="investigation" name="investigation"
                                      class="form-control investigation"><?php echo $incidents_data->investigation; ?></textarea>
                            <input type="file" id="investigation_files" name="investigation_files" class="form-control"
                                   multiple>
                            <?php
                            if (!empty($investingation_files)) {
                                foreach ($investingation_files as $key => $doc) {
                                    if (getMimeType(base_url('uploads/Incident/' . $incidents_data->id . '/investigation_files/' . $doc['name']))) {
                                        echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/Incident/' . $incidents_data->id . '/investigation_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/Incident' . $incidents_data->id . '/investigation_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' />";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    } else {
                                        echo "<br /><a  style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/Incident/' . $incidents_data->id . '/investigation_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  />";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    }
                                }
                            }
                            ?>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="category">Incident Category</label>
                                <select name="category" id="category" class="form-control">
                                    <option value="">----Select Category----</option>
                                    <option <?php
                                    if ($incidents_data->category == 2):echo "selected";
                                    endif;
                                    ?> value="2">Minor
                                    </option>
                                    <option <?php
                                    if ($incidents_data->category == 1):echo "selected";
                                    endif;
                                    ?> value="1">Major
                                    </option>
                                    <option <?php
                                    if ($incidents_data->category == 3):echo "selected";
                                    endif;
                                    ?> value="3">Critical
                                    </option>

                                </select>
                            </div>
                        </div>
                        <br/>
                        <div class="input textarea">
                            <label for="corrective_action">Corrective Actions<span style="color:#7fc02c;">(List what will be done to rectify the incidence - if applicable.)</span></label>
                            <textarea id="corrective_action" name="corrective_action"
                                      class="form-control corrective_action"><?php echo $incidents_data->corrective_action; ?></textarea>
                            <input type="file" id="corrective_action_files" name="corrective_action_files"
                                   class="form-control" multiple>
                            <?php
                            if (!empty($corrective_files)) {
                                foreach ($corrective_files as $key => $doc) {
                                    if (getMimeType(base_url('uploads/Incident/' . $incidents_data->id . '/corrective_action_files/' . $doc['name']))) {
                                        echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/Incident/' . $incidents_data->id . '/corrective_action_files/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/Incident' . $incidents_data->id . '/corrective_action_files.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' />";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    } else {
                                        echo "<br /><a  style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/Incident/' . $incidents_data->id . '/corrective_action_files/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  />";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    }
                                }
                            }
                            ?>
                        </div>
                        <br/>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="level_1_analyst">Analyzed By</label>
                                <div class="selectwrapper">
                                    <select class="form-control level_1_analyst multiselect-ui" name="level_1_analyst[]"
                                            required="true" id="level_1_analyst" multiple="multiple">

                                        <?php
                                        $level_1_analysts = explode(",", $incidents_data->level_1_analyst);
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
                        </div>


                        <br/>
                        <?php if ($incidents_data->is_level_1_approved == 1) { ?>
                            <hr size="2"/>
                            <div class="form-group level_2_required" style="display:none;">
                                <div class="input text required">
                                    <?php
                                    $checked1 = "checked='checked'";
                                    $checked2 = "";
                                    $style = "display:none;";
                                    if ($incidents_data->level_2_required == 1) {
                                        $checked2 = "checked='checked'";
                                        $checked1 = "";
                                        $style = "";
                                    }
                                    ?>
                                    <label for="level_2_required">Is Secondary Investigation required?</label>
                                    <input type="radio" name="level_2_required" id="level_2_required"
                                           value="0" <?php echo $checked1; ?> /> No
                                    <input type="radio" name="level_2_required" id="level_2_required"
                                           value="1" <?php echo $checked2; ?> /> Yes
                                </div>
                            </div>
                            <?php
                        } else {
                            echo '<input type="hidden" name="level_2_required" value="0" />';
                            $style = "display:none;";
                        }
                        ?>
                        <br/>
                        <br/>
                        <div class="input textarea show_secondary" style="display:none;">
                            <label for="secondary_investigation">Secondary Investigation<span style="color:#7fc02c;">(Give detailed description of the secondary investigation.)</span></label>
                            <textarea id="secondary_investigation" name="secondary_investigation"
                                      class="form-control secondary_investigation"><?php echo $incidents_data->secondary_investigation; ?></textarea>
                            <input type="file" id="secondary_investigation_files" name="secondary_investigation_files"
                                   class="form-control" multiple>
                        </div>
                        <br/>
                        <br/>
                    </div>
                    <?php
                    $style = "display:none;";
                    if ($incidents_data->is_level_1_approved == 1 && $incidents_data->level_2_required == 0) {
                        $style = "";
                    }

                    if ($incidents_data->is_level_1_approved == 1 && $incidents_data->is_level_2_approved == 1) {
                        $style = "";
                    }
                    ?>
                    <div class="capa_section" style="<?php echo $style; ?>">
                        <div class="form-group">
                            <div class="input text required"><?php
                                $checked1 = "checked='checked'";
                                $checked2 = "";
                                $style = "display:none;";
                                $old_checked = 0;
                                $capa_id = 0;
                                $is_capa_changed = 0;
                                if ($incidents_data->is_capa_required == 1) {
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
                                } else {

                                }
                                ?>
                                <label for="capa_action">Is proposed preventive action required? </label>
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
                                                <div class="selectwrapper">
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
                                                </div>
                                            </td>
                                            <td>
                                                <input type="file" name="capa_document[]"
                                                       class="form-control capa_document">
                                                <br/>

                                                <?php

                                                $capa_documents = $this->Incident_model->get_incident_capa_documents_transaction($capa->id);
                                                $capa_documents_array = objectToArray($capa_documents);
                                                $capa_document = $capa_documents_array;

                                                if (!empty($capa_document)) {
                                                    foreach ($capa_document as $key => $doc) {
                                                        if (getMimeType(base_url('uploads/Incident/' . $incidents_data->id . '/capa_document/' . $doc['name']))) {
                                                            echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/Incident/' . $incidents_data->id . '/capa_document/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/Incident' . $incidents_data->id . '/capa_document.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' />";
                                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                                        } else {
                                                            echo "<br /><a style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/Incident/' . $incidents_data->id . '/capa_document/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  />";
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
                                            <div class="selectwrapper">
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
                                            </div>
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
                            /*if (!empty($capa_document)) {
                                foreach ($capa_document as $key => $doc) {
                                    if (getMimeType(base_url('uploads/Incident/' . $incidents_data->id . '/capa_document/' . $doc['name']))) {
                                        echo "<br /><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . base_url('uploads/Incident/' . $incidents_data->id . '/capa_document/' . $doc['name']) . "'>" . $doc['name'] . "</a>  <input type='button'  data-url='" . base_url('uploads/Incident' . $incidents_data->id . '/capa_document.' . $doc['name']) . "' value='Download' class='btn btn-success download_file' />";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    } else {
                                        echo "<br /><a style='width:50%;  margin-right: 2%;' download='" . $doc['name'] . "' href='" . base_url('uploads/Incident/' . $incidents_data->id . '/capa_document/' . $doc['name']) . "'>" . $doc['name'] . "  </a> <input type='button' value='Download' class='btn btn-success'  />";
                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc' data-id='" . $doc['id'] . "'   /> <br />";
                                    }
                                }
                            }*/
                            ?>
                        </div>
                    </div>
                    <?php
                    $level = "1";
                    $show_submit = true;
                    $allow_edit = true;
                    $is_previous_approved = 0;
                    if ($incidents_data->is_level_1_approved == "1") {
                        $level = "2";
                        $is_previous_approved = 1;
                        $allow_edit = false;
                    }
                    if ($incidents_data->is_level_2_approved == "1") {
                        $level = "2";
                        $is_previous_approved = 1;
                    }
                    ?>

                    <div class="box-footer">
                        <div class="left show_submit" style="display: inline;">
                            <a href="<?php echo site_url(); ?>/incident" class="btn btn-primary">Back</a>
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
                        $created_by = $incidents_data->created_by;
                        if ($incidents_data->is_level_1_approved == "0") {
//                                echo "came here at level 1";
                            if ($incidents_data->is_in_review == 0 && $incidents_data->is_in_for_approvel == 0 && $incidents_data->is_approved == 0) {
                                ?>
                                <input type="button" id="send_for_review" class="btn btn-success btn-lg send_for_review"
                                       style="float :right;margin-right: 100px" value="Send For Review">
                                <?php
                            } else if (($c_user !== $created_by || $c_user == 1) && $permissions->review_doc == 1 && $incidents_data->is_in_review == 1 && $incidents_data->is_in_for_approvel == 0 && $incidents_data->is_approved == 0) {
                                $show_submit = false;
                                ?>
                                <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                       class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                <input type="button" id="send_for_approve"
                                       class="btn btn-success btn-lg send_for_approve"
                                       style="float :right;margin-right: 100px" value="Send For Approval">

                                <?php
                            } else if (($c_user !== $created_by || $c_user == 1) && $permissions->approve_doc == 1 && $incidents_data->is_in_review == 0 && $incidents_data->is_in_for_approvel == 1 && $incidents_data->is_approved == "0") {
                                $show_submit = false;
                                ?>
                                <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                       class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                <input type="button" id="confirm_review" class="btn btn-success btn-lg confirm_review"
                                       style="float :right;margin-right: 100px" value="Approve">
                                <?php
                            }
                        } else if ($incidents_data->is_level_2_approved == 0 && $incidents_data->level_2_required == 1) {
//                                echo "came here at level 2";
                            if ($incidents_data->is_in_review == 0 && $incidents_data->is_in_for_approvel == 0) {
                                ?>
                                <input type="button" id="send_for_review" class="btn btn-success btn-lg send_for_review"
                                       style="float :right;margin-right: 100px" value="Send For Review">
                                <?php
                            } else if (($c_user !== $created_by || $c_user == 1) && $incidents_data->is_in_review == 1 && $permissions->review_doc == 1) {
                                $show_submit = false;
                                ?>
                                <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                       class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                <input type="button" id="send_for_approve"
                                       class="btn btn-success btn-lg send_for_approve"
                                       style="float :right;margin-right: 100px" value="Send For Approval">

                                <?php
                            } else if (($c_user !== $created_by || $c_user == 1) && $permissions->approve_doc == 1 && $incidents_data->level_2_reviewed_by != 0 && $incidents_data->level_2_approved_by == 0 && $incidents_data->is_level_2_approved == "0") {
                                $show_submit = false;
                                ?>
                                <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                       class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                <input type="button" id="confirm_review" class="btn btn-success btn-lg confirm_review"
                                       style="float :right;margin-right: 100px" value="Approve">
                                <?php
                            }
                        }
                        ?>
                        <div class="capa_buttons">
                            <?php
                            if ($incidents_data->is_capa_required == 1 && $is_capa_changed == 0) {
                                if ($incidents_data->is_in_review == 0 && $incidents_data->is_in_for_approvel == 0) {
                                    ?>
                                    <input type="button" id="send_for_review_capa"
                                           class="btn btn-success btn-lg send_for_review_capa"
                                           style="float :right;margin-right: 100px" value="Send For Review">
                                <?php } else if ($incidents_data->is_in_review == 1 && $incidents_data->is_in_for_approvel == 0 && $incidents_data->is_approved == 0) {
                                    ?>
                                    <input style=" float :right;margin-right: 100px;" type="button"
                                           id="complete_review_capa" class="btn btn-danger btn-lg complete_review_capa"
                                           value="Send It Back">
                                    <input type="button" id="send_for_approve_capa"
                                           class="btn btn-success btn-lg send_for_approve_capa"
                                           style="float :right;margin-right: 100px" value="Send For Approval">
                                <?php } else if ($incidents_data->is_in_review == 0 && $incidents_data->is_in_for_approvel == 1 && $incidents_data->is_approved == "0") {
                                    ?>
                                    <input style=" float :right;margin-right: 100px;" type="button"
                                           id="complete_review_capa" class="btn btn-danger btn-lg complete_review_capa"
                                           value="Send It Back">
                                    <input type="button" id="confirm_review_capa"
                                           class="btn btn-success btn-lg confirm_review_capa"
                                           style="float :right;margin-right: 100px" value="Approve">
                                    <?php
                                }
                            }
                            ?>
                        </div>
                        <?php
                        if ($incidents_data->is_in_review == 1) {
                            $show_submit = false;
                        }
                        if ($incidents_data->is_in_for_approvel == 1) {
                            $show_submit = false;
                        }
                        ?>

                    </div>
                    <?php // echo "...Show submit" . $show_submit;  ?>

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
    <!--/.content -->
</div>

<div class="loading">Loading&#8230;</div>
<!--/.box -->
<script type="text/javascript">
    $(document).ready(function () {

        var is_saved = <?php echo $saved; ?>;

        <?php if ($show_submit == false) {
        ?>
        $('.show_submit').hide();
        <?php } else { ?>
        $('.show_submit').show();
        <?php } ?>

        <?php if ($allow_edit == false) { ?>
        $('.main_data').find('input, textarea, button, select').attr('disabled', 'disabled');
        <?php } ?>
        <?php if ($incidents_data->is_in_review == 1) { ?>
        $('.capa_rows').find('input, textarea, button, select').attr('disabled', 'disabled');

        <?php } ?>
        <?php if ($incidents_data->is_in_for_approvel == 1) { ?>
        $('.capa_rows').find('input, textarea, button, select').attr('disabled', 'disabled');

        <?php } ?>

        $('.multiselect-ui').multiselect({
            includeSelectAllOption: true
        });
        $("input[name='level_2_required']").on('change', function () {
            var selectedValue = $("input[name='level_2_required']:checked").val();
            if (selectedValue === "1") {
                $('.show_secondary').show();
                $('.capa_section').hide();
            } else {

                $('#secondary_investigation').val('');
                $('.show_secondary').hide();
                $('.capa_section').show();
            }
        });
        $("input[name='is_capa_required']").on('change', function () {
            var selectedValue = $("input[name='is_capa_required']:checked").val();

            if (selectedValue === "1") {
                if ($('#capa_ref_no').val() == "") {
                    $.ajax({
                        url: site_url + "incident/get_capa_ref_no",
                        type: 'POST',
                        success: function (data) {
                            $('#capa_ref_no').val(data);
                            $('.show_capa').show();
                            $('.capa_buttons').show();
                            if ($('.remove_capa_data_new').length > 0) {
                                $('.capa_buttons').hide();
                            } else {
                                $('.capa_buttons').show();
                            }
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
        var index = 1;
        $("#incident_add label").each(function (i) {


//            if (i !== 9) {
            var val = $(this).text();
            val = index + ". " + val;
            index = index + 1;
//            $(this).text(val);
//            }

        });

        $('.incident_init_date').datetimepicker({
            format: "dd-M-yyyy",
            autoclose: true,
            todayHighlight: true,
            minView: 2,
            startDate: new Date()
        });
        $('.incident_date').datetimepicker({
            format: "dd-M-yyyy - hh:ii",
            autoclose: true,
            minuteStep: 1,
            todayHighlight: true,
        });

//        $('#incident_date').datepicker({
//            autoclose: true,
//            format: "dd-M-yyyy",
//            todayHighlight: true,
//        });
//        $('#incident_init_date').datepicker({
//            autoclose: true,
//            format: "dd-M-yyyy",
//            todayHighlight: true,
//        });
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


        var search_test_url = site_url + "/incident_master/get_test_search";
        var search_maintainence_list = site_url + "/incident_master/get_maintainence_search";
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
        $('#incident_add').validate({
            rules:
                {
                    reference_no: {
                        required: true
                    },
                    i_type: {
                        required: true
                    },
                    incident_date: {
                        required: true
                    },
                    incident_init_date: {
                        required: true
                    },
                    testing_ref_no: {
                        required: true
                    },
                    details: {
                        required: true
                    },
                    maintainence_ref_no: {
                        required: true
                    },
                    impact: {
                        required: true
                    },
                    investigation: {
                        required: true
                    },
                    references: {
                        required: true
                    },
                    has_history: {
                        required: true
                    },
                    secondary_investigation: {
                        required: true
                    },
                    category: {
                        required: true
                    },
                },
            messages: {
                department: {
                    required: "Please select department"
                },
                refrence_no: {
                    required: "Reference number can not be blank"
                },
                sop_version: {
                    required: "Version can not be blank"
                },
                purpose: {
                    required: "Purpose can not be blank"
                },
                scope: {
                    required: "Scope can not be blank"
                },
                definitions: {
                    required: "Definitions can not be blank"
                },
                responsibility: {
                    required: "Responsibility can not be blank"
                },
                procedure: {
                    required: "Procedure can not be blank"
                },
                references: {
                    required: "References can not be blank"
                },
                has_history: {
                    required: "History can not be blank"
                },
                secondary_investigation: {
                    required: "Secondary investigation can not be blank"
                },
                category: {
                    required: "Please select category"
                },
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
                if (element.parent('.input-group').length) {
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

        $("#add").on("click", function (e) {

            if (check_validations() == true) {
                if ($("#incident_add").valid()) {
                    $('.main_data').find('input, textarea, button, select').removeAttr('disabled');
                    e.preventDefault();
                    var form = $('#incident_add')[0];

// Create an FormData object
                    var formData = new FormData(form);
                    jQuery.each(jQuery('#impact_files')[0].files, function (i, file) {
                        formData.append('all_impact_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#details_files')[0].files, function (i, file) {
                        formData.append('all_details_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#investigation_files')[0].files, function (i, file) {
                        formData.append('all_investigation_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#corrective_action_files')[0].files, function (i, file) {
                        formData.append('all_corrective_action_files[' + i + ']', file);
                    });

//                    formData.append('postdata', $("#incident_add").serialize());

                    $.ajax({
                        url: site_url + "/incident/update_incident",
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
                                    window.location = site_url + '/incident/edit_incident/' + data.incident_id;
//                                        $('#sop_id').val(data.sop_id);
                                }, 3000);

                            } else {
                                $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving SOP Please try again later.</h4></div>");
                            }
                        }
                    });
                }
            } else {
                return false;
            }
        });


        var user_id = $('#user_id').val();
        $.ajax({
            type: 'POST',
            url: site_url + "/Incident/get_review", data: {
                user_id: user_id,
                id: $('#incident_id').val()
            },
            success: function (data) {
                var data_res = $.parseJSON(data);
                console.log(data_res);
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


        $('#send_for_review').click(function () {
            var id = $('#incident_id').val();
            var level = $('#level').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'incident_master';
            var review = $('#review').val();


//            if (review != '') {
            $.ajax({
                type: 'POST',
                url: site_url + "Incident/send_for_review",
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
                        window.location = site_url + 'incident';
                    });
                }
            });
//            } else {
//                $('.err_msg').show();
//            }
        });
        $('#complete_review').click(function () {

            var id = $('#incident_id').val();
            var level = $('#level').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'incident_master';
            var review = $('#review').val();

            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "Incident/send_it_back",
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

                            window.location = site_url + 'incident';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });
        $('#send_for_approve').click(function () {

            var id = $('#incident_id').val();
            var level = $('#level').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'incident_master';
            var review = $('#review').val();
            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "Incident/send_for_approval",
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

                            window.location = site_url + 'incident';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });

        $('#confirm_review').click(function () {

            var id = $('#incident_id').val();
            var level = $('#level').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'incident_master';
            var review = $('#review').val();

            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "Incident/approve_incident",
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

                            window.location = site_url + 'incident';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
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
        $(document).on('click', '.remove_capa', function () {
            $(this).closest('tr').remove();
        });

        $('.remove_capa_data').click(function (e) {
            e.preventDefault();

            var obj = $(this).closest('tr');
            var id = $(this).attr('data-id');
            var rec_id = $(this).closest('tr').find('.capa_trans_id').val();
            var capa_id = $('#capa_id').val();
            var incident_id = $('#incident_id').val();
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

                    $.ajax(
                        {
                            url: site_url + "Incident/update_capa",
                            type: 'POST',
                            data: {
                                rec_id: rec_id,
                                capa_id: capa_id,
                                incident_id: incident_id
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


        $('#send_for_review_capa').click(function () {

            var id = $('#incident_id').val();

            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'incident_master';
//            if (review != '') {
            $.ajax({
                type: 'POST',
                url: site_url + "Incident/send_for_review_capa",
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
                        window.location = site_url + 'Incident';
                    });
                }
            });
//            } else {
//                $('.err_msg').show();
//            }
        });
        $('#complete_review_capa').click(function () {

            var id = $('#incident_id').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'incident_master';
            var review = $('#review').val();

            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "Incident/send_it_back_capa",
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

                            window.location = site_url + 'Incident';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });
        $('#send_for_approve_capa').click(function () {

            var id = $('#incident_id').val();

            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'incident_master';
            var review = $('#review').val();
            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "Incident/send_for_approval_capa",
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

                            window.location = site_url + 'Incident';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });

        $('#confirm_review_capa').click(function () {

            var id = $('#incident_id').val();

            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'incident_master';
            var review = $('#review').val();

            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "/Incident/approve_incident_capa",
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

                            window.location = site_url + 'Incident';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });
    });
</script>