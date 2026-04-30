<!-- Content Wrapper. Contains page content -->
<style>
    /* Absolute Center Spinner */
    .loading {
        position: fixed;
        z-index: 999;
        height: 2em;
        width: 2em;
        overflow: show;
        margin: auto;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
    }

    /* Transparent Overlay */
    .loading:before {
        content: '';
        display: block;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(rgba(20, 20, 20, .8), rgba(0, 0, 0, .8));

        background: -webkit-radial-gradient(rgba(20, 20, 20, .8), rgba(0, 0, 0, .8));
    }

    /* :not(:required) hides these rules from IE9 and below */
    .loading:not(:required) {
        /* hide "loading..." text */
        font: 0/0 a;
        color: transparent;
        text-shadow: none;
        background-color: transparent;
        border: 0;
    }

    .loading:not(:required):after {
        content: '';
        display: block;
        font-size: 10px;
        width: 1em;
        height: 1em;
        margin-top: -0.5em;
        -webkit-animation: spinner 150ms infinite linear;
        -moz-animation: spinner 150ms infinite linear;
        -ms-animation: spinner 150ms infinite linear;
        -o-animation: spinner 150ms infinite linear;
        animation: spinner 150ms infinite linear;
        border-radius: 0.5em;
        -webkit-box-shadow: rgba(255, 255, 255, 0.75) 1.5em 0 0 0, rgba(255, 255, 255, 0.75) 1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) 0 1.5em 0 0, rgba(255, 255, 255, 0.75) -1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) -1.5em 0 0 0, rgba(255, 255, 255, 0.75) -1.1em -1.1em 0 0, rgba(255, 255, 255, 0.75) 0 -1.5em 0 0, rgba(255, 255, 255, 0.75) 1.1em -1.1em 0 0;
        box-shadow: rgba(255, 255, 255, 0.75) 1.5em 0 0 0, rgba(255, 255, 255, 0.75) 1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) 0 1.5em 0 0, rgba(255, 255, 255, 0.75) -1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) -1.5em 0 0 0, rgba(255, 255, 255, 0.75) -1.1em -1.1em 0 0, rgba(255, 255, 255, 0.75) 0 -1.5em 0 0, rgba(255, 255, 255, 0.75) 1.1em -1.1em 0 0;
    }

    /* Animation */

    @-webkit-keyframes spinner {
        0% {
            -webkit-transform: rotate(0deg);
            -moz-transform: rotate(0deg);
            -ms-transform: rotate(0deg);
            -o-transform: rotate(0deg);
            transform: rotate(0deg);
        }
        100% {
            -webkit-transform: rotate(360deg);
            -moz-transform: rotate(360deg);
            -ms-transform: rotate(360deg);
            -o-transform: rotate(360deg);
            transform: rotate(360deg);
        }
    }

    @-moz-keyframes spinner {
        0% {
            -webkit-transform: rotate(0deg);
            -moz-transform: rotate(0deg);
            -ms-transform: rotate(0deg);
            -o-transform: rotate(0deg);
            transform: rotate(0deg);
        }
        100% {
            -webkit-transform: rotate(360deg);
            -moz-transform: rotate(360deg);
            -ms-transform: rotate(360deg);
            -o-transform: rotate(360deg);
            transform: rotate(360deg);
        }
    }

    @-o-keyframes spinner {
        0% {
            -webkit-transform: rotate(0deg);
            -moz-transform: rotate(0deg);
            -ms-transform: rotate(0deg);
            -o-transform: rotate(0deg);
            transform: rotate(0deg);
        }
        100% {
            -webkit-transform: rotate(360deg);
            -moz-transform: rotate(360deg);
            -ms-transform: rotate(360deg);
            -o-transform: rotate(360deg);
            transform: rotate(360deg);
        }
    }

    @keyframes spinner {
        0% {
            -webkit-transform: rotate(0deg);
            -moz-transform: rotate(0deg);
            -ms-transform: rotate(0deg);
            -o-transform: rotate(0deg);
            transform: rotate(0deg);
        }
        100% {
            -webkit-transform: rotate(360deg);
            -moz-transform: rotate(360deg);
            -ms-transform: rotate(360deg);
            -o-transform: rotate(360deg);
            transform: rotate(360deg);
        }
    }

    .checkbox label span {
        margin-right: 10px;
    }

    .checkbox label {
        font-weight: 400 !important;

    }

    .is_error_label {
        color: darkred;
    }

    .headtd {
        display: block;
        font-weight: bold;
    }

    .childtd {
        display: inline-block;
        padding-left: 25px !important;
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
<?php
$currentUserId = $this->session->userdata('id');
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
?>
<div class="loading">Loading&#8230;</div>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Edit Deviation
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form name="update_deviation" id="update_deviation" method="post">
                    <div class="row">
                        <div class="col-md-12">
                            <legend>1. Title & Description of Deviation</legend>
                            <div class="form-group">
                                <label for="deviation" class="control-label">Title of Deviation</label>
                                <input type="text" style="display: none;" id="deviation_master_id"
                                       name="deviation_master_id"
                                       value="<?php echo $deviation_master->id; ?>">
                                <input id="deviation_title" name="deviation_title"
                                       placeholder="Title for the deviation (1 sentence high level description of what the deviation request is for)"
                                       type="text" class="form-control required"
                                       value="<?php echo $deviation_master->deviation_title; ?>"
                                >
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="deviation_ref_no">Ref No.<span style="color:#bd2121;">(Tentative, May change upon save.)</span></label>
                                <input id="deviation_ref_no" name="deviation_ref_no"
                                       placeholder="Ref. No:"
                                       type="text" class="form-control required"
                                       value="<?php echo $deviation_master->deviation_ref_no; ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="classification_type" class="control-label">Classification</label>
                                <div>
                                    <label class="checkbox-inline">
                                        <input type="radio" name="classification_type"
                                               value="1" <?php if ($deviation_master->classification_type == 1) echo "checked"; ?>>
                                        Critical
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="radio" name="classification_type"
                                               value="2" <?php if ($deviation_master->classification_type == 2) echo "checked"; ?>>
                                        Major
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="radio" name="classification_type"
                                               value="3" <?php if ($deviation_master->classification_type == 3) echo "checked"; ?>>
                                        Minor
                                    </label>


                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">

                                <label for="deviation_init_date">Deviation Date</label>
                                <input type="text" name="deviation_init_date"
                                       class="form-control deviation_init_date required" id="deviation_init_date"
                                       readonly=""
                                       value="<?php echo date("d-M-Y H:i", strtotime($deviation_master->deviation_init_date)); ?>"/>

                            </div>

                        </div>
                        <div class=" col-md-6 hidden">
                            <div class="form-group">
                                <label for="reason_for_change" class="control-label">Reason for Change</label>
                                <div>
                                    <label class="checkbox-inline">
                                        <input type="radio" name="reason_for_change" class="reason_for_change"
                                               value="1" <?php if ($deviation_master->reason_for_change == 1) echo "checked"; ?>>
                                        Client Request
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="radio" name="reason_for_change" class="reason_for_change"
                                               value="2" <?php if ($deviation_master->reason_for_change == 2) echo "checked"; ?>>
                                        Performance Improvement
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="radio" name="reason_for_change" class="reason_for_change"
                                               value="3" <?php if ($deviation_master->reason_for_change == 3) echo "checked"; ?>>
                                        Other
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group <?php if ($deviation_master->reason_for_change != 3) echo "hidden"; ?> other_change_reason has_hidden">
                                <label for="other_change_reason" class="control-label">Other Deviation
                                    Reason</label>
                                <input id="other_change_reason" name="other_change_reason"
                                       placeholder="Reason for Other Change"
                                       type="text"
                                       class="form-control"
                                       value="<?php echo $deviation_master->other_change_reason; ?>">
                            </div>
                        </div>
                        <div class="col-md-6 hidden">
                            <div class="form-group">
                                <label for="initial_date" class="control-label">Deviation Initiation Date</label>
                                <input id="initial_date" name="initial_date" placeholder="Initial Date" type="text"

                                       class="form-control datepicker required" readonly
                                       value="<?php echo date("d-M-Y", strtotime($deviation_master->initial_date)); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="department" class="control-label">Initiator Department</label>


                                <select id="department" name="department" aria-describedby="departmentHelpBlock"

                                        class="select form-control required">
                                    <option value="">Select Department</option>
                                    <?php
                                    foreach ($all_departments as $department) {
                                        $selected = "";
                                        if ($department->id == $deviation_master->department) {
                                            $selected = " selected ";
                                        }
                                        echo "<option " . $selected . " value='" . $department->id . "'>" . $department->name . "</option>";
                                    }
                                    ?>
                                </select>

                            </div>
                        </div>
                        <div class="col-md-6 hidden">
                            <div class="form-group">
                                <label for="change_owner" class="control-label">Deviation Owner</label>
                                <select id="change_owner" name="change_owner" class="select form-control"
                                        aria-describedby="change_ownerHelpBlock">
                                    <option value=""> ---- Select User ----</option>
                                    <option style='text-align:center;' value='' disabled>
                                        ----------------------------------
                                    </option>
                                    <?php
                                    $prev = "";
                                    foreach ($all_users as $u) {
                                        if ($prev == "") {
                                            $prev = $u->department_name;
                                        }
                                        if ($prev != $u->department_name) {
                                            echo "<option style='text-align:center;' value='' disabled> ---------------------------------- </option>";
                                        }
                                        $selected = "";
                                        if ($u->id == $deviation_master->change_owner) {
                                            $selected = " selected ";
                                        }

                                        echo "<option " . $selected . " value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                        $prev = $u->department_name;
                                    }
                                    ?>
                                </select>

                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="implementation_target_date" class="control-label">Target Completion
                                    Date</label>
                                <input id="implementation_target_date" name="implementation_target_date"
                                       placeholder="Target Completion Date" type="text"
                                       class="form-control datepicker required"
                                       readonly
                                       value="<?php echo date("d-M-Y", strtotime($deviation_master->implementation_target_date)); ?>"/>
                            </div>
                        </div>
                         <?php 
                            $showClient = "";
                            if ($deviation_master->has_stock_reference_no == 0){
                                $showClient = " hidden ";
                            }
                         ?>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="has_stock_reference_no" class="control-label">Client Existing Products
                                    Affected?</label>
                                <select id="has_stock_reference_no" name="has_stock_reference_no"
                                        class="select form-control has_stock_reference_no required"
                                >
                                    <option value="0" <?php if ($deviation_master->has_stock_reference_no == 0) echo "selected"; ?>>
                                        No
                                    </option>
                                    <option value="1" <?php if ($deviation_master->has_stock_reference_no == 1) echo "selected"; ?>>
                                        Yes
                                    </option>

                                </select>
                            </div>
                        </div>
                        <div class="col-md-12 client_select has_hidden <?php echo $showClient; ?>">
                            <div class="form-group">
                                <label for="Client">Client</label>
                                <select name="client_id"
                                        class="form-control  client_id"
                                        id="client_id">
                                    <option value="">Select Client</option>
                                    <?php
                                    foreach ($all_clients as $c) {

                                        if ($c->id == $deviation_master->client_id) {
                                            $selected = ' selected';
                                        } else {
                                            $selected = '';
                                        }
                                        echo '<option value = ' . $c->id . $selected . ' > ' . $c->client_code . ' </option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <br>
                        </div>
                        <div class="col-md-12 <?php if ($deviation_master->has_stock_reference_no == 0) echo "hidden has_hidden"; ?> show_test">
                            <?php
                            $stockReferences = $this->Deviation_model->get_edit_deviation_test_ref_no($deviation_master->id);
                            $stockReferencesAll = $this->Deviation_model->get_edit_deviation_test_ref_no_all($deviation_master->id);
                            $arcReferenceIds = array();
                            if (count($stockReferencesAll) > 0) {
                                foreach ($stockReferencesAll as $stock_reference) {
                                    $arcReferenceIds[] = $stock_reference->id; ?>
                                    <input type="text" style="display: none;" name="old_testing_ref_id[]"
                                           class="form-control old_testing_ref_id" id="old_testing_ref_id"
                                           value="<?php echo $stock_reference->id; ?>"/>
                                    <input type="text" style="display: none;" name="old_testing_ref_no[]"
                                           class="form-control old_testing_ref_no" id="old_testing_ref_no"
                                           value="<?php echo $stock_reference->stock_reference_no; ?>"/>
                                    <input type="text" style="display: none;" name="old_test_product[]"
                                           class="form-control old_test_product" id="old_test_product"
                                           value="<?php echo $stock_reference->product; ?>"/>
                                    <input type="text" style="display: none;" name="old_testing_batch_no[]"
                                           class="form-control old_testing_batch_no" id="old_testing_batch_no"
                                           value="<?php echo $stock_reference->batch_no; ?>"/>
                                <?php }
                            } else {
                                ?>
                                <input type="text" style="display: none;" name="old_testing_ref_id[]"
                                       class="form-control old_testing_ref_id" id="old_testing_ref_id"
                                       value=""/>
                                <input type="text" style="display: none;" name="old_testing_ref_no[]"
                                       class="form-control old_testing_ref_no" id="old_testing_ref_no"
                                       value=""/>
                                <input type="text" style="display: none;" name="old_test_product[]"
                                       class="form-control old_test_product" id="old_test_product"
                                       value=""/>
                                <input type="text" style="display: none;" name="old_testing_batch_no[]"
                                       class="form-control old_testing_batch_no" id="old_testing_batch_no"
                                       value=""/>
                            <?php }
                            $refRequired = "";
                            if ($deviation_master->has_stock_reference_no == 1) {
                                $refRequired = "required";
                            }
                            ?>

                            <div class="form-group">
                                <div class="input text">
                                    <label for="testing_ref_no">SLL Reference No.</label>

                                    <input type="text" name="testing_ref_no"
                                           class="form-control testing_ref_no autocompletetext <?php echo $refRequired; ?>"
                                           id="testing_ref_no"

                                           value="<?php if (isset($stockReferences->stock_reference_no)) echo $stockReferences->stock_reference_no . ","; ?>"/>
                                    <div id="testList"></div>
                                </div>
                            </div>


                        </div>
                        <div class="col-md-12 <?php if ($deviation_master->has_stock_reference_no == 0) echo "hidden has_hidden"; ?> show_test">
                            <div class="form-group">
                                <div class="input text">
                                    <label for="product_name">Product Name</label>
                                    <input type="text" name="product_name" class="form-control product_name"
                                           id="product_name"
                                           readonly=""
                                           value="<?php if (isset($stockReferences->product)) echo $stockReferences->product; ?>"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 <?php if ($deviation_master->has_stock_reference_no == 0) echo "hidden has_hidden"; ?> show_test">
                            <div class="form-group">
                                <div class="input text">
                                    <label for="batch_no">Batch No.</label>
                                    <input type="text" name="batch_no" class="form-control batch_no" id="batch_no"

                                           readonly=""
                                           value="<?php if (isset($stockReferences->batch_no)) echo $stockReferences->batch_no; ?>"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <?php
                            $maintainanceReferences = $this->Deviation_model->get_edit_deviation_equipment_ref_no($deviation_master->id);
                            $maintainanceReferencesAll = $this->Deviation_model->get_edit_deviation_equipment_ref_no_all($deviation_master->id);
                            $maintainanceReferenceIds = array();
                            if (count($maintainanceReferencesAll) > 0) {
                                foreach ($maintainanceReferencesAll as $stock_reference) {
                                    $maintainanceReferenceIds[] = $stock_reference->id; ?>
                                    <input type="text" style="display: none;" name="old_maintaince_ref_id[]"
                                           class="form-control old_maintaince_ref_id" id="old_maintaince_ref_id"
                                           value="<?php echo $stock_reference->id; ?>"/>
                                    <input type="text" style="display: none;" name="old_maintainence_ref_no[]"
                                           class="form-control old_maintainence_ref_no" id="old_maintainence_ref_no"
                                           value="<?php echo $stock_reference->maintainence_ref_no; ?>"/>
                                    <input type="text" style="display: none;" name="old_equipment_details[]"
                                           class="form-control old_equipment_details" id="old_equipment_details"
                                           value="<?php echo $stock_reference->equipment_details; ?>"/>

                                <?php }
                            } else {
                                ?>
                                <input type="text" style="display: none;" name="old_maintaince_ref_id[]"
                                       class="form-control old_maintaince_ref_id" id="old_maintaince_ref_id"
                                       value=""/>
                                <input type="text" style="display: none;" name="old_maintainence_ref_no[]"
                                       class="form-control old_maintainence_ref_no" id="old_maintainence_ref_no"
                                       value=""/>
                                <input type="text" style="display: none;" name="old_equipment_details[]"
                                       class="form-control old_equipment_details" id="old_equipment_details"
                                       value=""/>
                            <?php }
                            ?>

                            <div class="form-group">
                                <div class="input text">
                                    <label for="maintainence_ref_no">Equipment Affected</label>
                                    <input type="text" name="maintainence_ref_no"
                                           class="form-control maintainence_ref_no autocompletetext"
                                           id="maintainence_ref_no"
                                           value="<?php if (isset($maintainanceReferences->maintainence_ref_no)) echo $maintainanceReferences->maintainence_ref_no . ","; ?>"/>

                                    <div id="maintainenceList"></div>
                                </div>
                            </div>


                        </div>
                        <div class="col-md-12 ">
                            <div class="form-group">
                                <div class="input text">
                                    <label for="equipment_details">Equipment Details</label>
                                    <input type="text" name="equipment_details" class="form-control equipment_details"
                                           id="equipment_details" readonly=""
                                           value="<?php if (isset($maintainanceReferences->equipment_details)) echo $maintainanceReferences->equipment_details . ","; ?>"/>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="sys_po_act" class="control-label">Systems/Processes/Activities</label>
                                <?php echo $this->ckeditor->editor("sys_po_act", $deviation_master->sys_po_act); ?>

                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="change_details" class="control-label">Detailed Description of
                                    Deviation</label>
                                <?php echo $this->ckeditor->editor("change_details", $deviation_master->change_details); ?>

                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="has_history" class="control-label">
                                    Has Historical check performed?</label>
                                <?php echo $this->ckeditor->editor("has_history", $deviation_master->has_history); ?>

                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="reason_for_change_details" class="control-label">Details of Investigation
                                </label>

                                <?php echo $this->ckeditor->editor("reason_for_change_details", $deviation_master->reason_for_change_details); ?>


                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <legend>
                                2. Impact of Deviation
                                <span style="font-size: 14px;">Check the box for potential or actual impact. Provide specific
                                details and risk mitigation in 'Comments'
                                    <br/>
                                    Enter details for the area POTENTIALLY impacted. Provide detail on how unchecked areas have been considered. (How? Why? How can risk be mitigated?)
                                </span>
                            </legend>
                            <table class="table bordered">
                                <?php
                                $main_id = 0;
                                foreach ($all_impact_changes_master

                                as $change) {
                                $last_column = "";
                                ?>
                                <div class="row">
                                    <div class="col-md-12 headtd">
                                        <?php echo $change->change_type; ?>
                                    </div>
                                    <div class="col-md-4 childtd">
                                        <?php
                                        $firstChild = 0;
                                        $childtext = "";
                                        $childs = $this->Deviation_model->get_edit_impact_of_changes_child($change->id, $deviation_master->id);
                                        foreach ($childs as $child_index => $child) {
                                            if ($firstChild == 0) {
                                                $firstChild = $change->id;
                                                $childtext = $child->text;
                                            }
                                            $has_child = "";
                                            if ($child->has_date == 1) {
                                                $has_child = "has-date";
                                            }
                                            ?>
                                            <input type="checkbox" name="cc_changes_<?php echo $child->id; ?>"
                                                   class="cc_changes_rec" <?php if ($child->is_checked == 1) echo "checked"; ?>
                                                   value="<?php echo $child->id; ?>"/>
                                            <?php echo $child->child_change_type;
                                            if ($child->has_date == 1) {
                                                $childDate = "";
                                                if ($child->implementation_date != "0000-00-00 00:00:00") {
                                                    $childDate = date('d-M-Y', strtotime($child->implementation_date));
                                                }
                                                $last_column .= '<label for="cc_date">' . $child->child_change_type . ' Implementation Date: </label>';
                                                $last_column .= "<input name='cc_date_" . $child->id . "' class='form-control update_date_picker datepicker' value='" . $childDate . "'/> <br />";
                                            }
                                            ?>
                                            <input type="text" style="display: none"
                                                   name="cc_changes[<?php echo $child->id; ?>]"
                                                   value="<?php if ($child->is_checked == 1) echo "1"; else echo "0"; ?>"/>
                                            <input type="text" style="display: none"
                                                   name="cc_changes_master[<?php echo $child->id; ?>]"
                                                   value="<?php echo $change->id; ?>"/>
                                            <input type="text" style="display: none"
                                                   name="cc_record_id[<?php echo $child->id; ?>]"
                                                   value="<?php echo $child->record_id; ?>"/>
                                            <br/>
                                        <?php } ?>
                                    </div>
                                    <?php if ($child->has_date == 0) { ?>
                                    <div class="col-md-8">
                                        <?php } else { ?>
                                        <div class="col-md-4">
                                            <?php } ?>
                                            <div class="form-group">
                                                    <textarea name="other[<?php echo $firstChild; ?>-other]" cols="40"
                                                              rows="5"
                                                              style="width: 100%;"
                                                              class="form-control comment required"
                                                              aria-describedby="otherHelpBlock"><?php echo $childtext; ?></textarea>
                                                <span id="otherHelpBlock"
                                                      class="help-block">Enter description.</span>
                                            </div>

                                        </div>
                                        <div class="col-md-4">
                                            <?php echo $last_column; ?>
                                        </div>
                                        <hr style="width: 100%;border-top: 1px solid #b1b0b0;">
                                    </div>

                                    <?php }
                                    ?>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <legend>3. Stationary</legend>
                            <?php
                            $stationery = $this->Deviation_model->get_edit_deviation_stationery($deviation_master->id);
                            $actions = $this->Deviation_model->get_edit_deviation_actions($deviation_master->id);
                            ?>

                            <div class="col-md-12">
                                <div class="form-group hidden has_hidden">
                                    <label for="has_stationary" class="control-label">Has Stationary?</label>
                                    <select id="has_stationary" name="has_stationary"
                                            class="select form-control has_stationary required"
                                    >
                                        <option value="0" <?php if (count($stationery) == 0) echo "selected"; ?>>No
                                        </option>
                                        <option value="1" <?php if (count($stationery) > 0) echo "selected"; ?>>Yes
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="show_stationary_block">
                                <div class="stationary_block_dup hidden" style="min-height: 200px;">
                                    <div class="stationary_block" style="min-height: 200px;">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="document_type" class="control-label">Stationary
                                                    Title</label>
                                                <input type="text" class="form-control document_id"
                                                       style="display: none;" id="document_id[]"
                                                       name="document_id[]"
                                                       value="0">
                                                <input name="document_type[]" type="text"
                                                       class="form-control document_type ">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="comment" class="control-label">Stationay Document
                                                    Description</label>
                                                <textarea name="document_comment[]" cols="40" rows="5"
                                                          class="form-control document_comment "
                                                          aria-describedby="document_commentHelpBlock"></textarea>
                                                <span id="document_commentHelpBlock"
                                                      class="help-block">Enter description or 'NA'.</span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="comment" class="control-label">Stationay Document</label>
                                            <input type="text" style="display: none" name="document_count[]"
                                                   value="0"
                                                   class="document_count"/>
                                            <input type="file" name="document_files[]"
                                                   class="form-control document_files"
                                                   multiple>
                                        </div>

                                        <div class="col-md-12" style="float: right;text-align: right;">
                                            <input type="button" id="remove_stationary" value="Remove Stationery"
                                                   class="btn btn-danger remove_stationary">

                                            <hr style="width: 100%;border-top: 1px solid #b1b0b0;"/>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="stationary_main">
                                <?php
                                foreach ($stationery as $stKey => $st) {
                                    $stationeryFiles = $this->Deviation_model->get_edit_deviation_files($st->id, 1, $deviation_master->id);
                                    $totalStationary = count($stationeryFiles);
                                    ?>
                                    <div class="stationary_block" style="min-height: 200px;">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="document_type" class="control-label">Stationary
                                                    Title</label>
                                                <input type="text" class="form-control has_document_id"
                                                       style="display: none;" id="document_id[]"
                                                       name="document_id[]"
                                                       value="<?php echo $st->id; ?>">

                                                <input name="document_type[]" type="text"
                                                       class="form-control document_type "
                                                       value="<?php echo $st->title; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="comment" class="control-label">Stationay Document
                                                    Description</label>
                                                <textarea name="document_comment[]" cols="40" rows="5"
                                                          class="form-control document_comment "
                                                          aria-describedby="document_commentHelpBlock"><?php echo $st->comment; ?></textarea>
                                                <span id="document_commentHelpBlock"
                                                      class="help-block">Enter description or 'NA'.</span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="comment" class="control-label">Stationay Document</label>
                                            <input type="text" style="display: none" name="document_count[]"
                                                   value="0"
                                                   class="document_count"/>
                                            <input type="file" name="document_files[]"
                                                   class="form-control document_files"
                                                   multiple>
                                        </div>
                                        <?php if ($totalStationary > 0) {
                                            $details_files_dir = "uploads/Deviation/" . $deviation_master->id . "/stationery_files";
                                            foreach ($stationeryFiles as $stFile) {
                                                ?>
                                                <div class="col-md-12" style="float: left;text-align: left;">
                                                    <?php
                                                    $file_url = base_url($details_files_dir . '/' . $stFile->stationery_id . "/" . $stFile->name);
                                                    if (getMimeType(base_url($file_url))) {
                                                        echo "<div><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . $file_url . "'>" . $stFile->name . "</a>  "
                                                            . " <input type='button'  data-url='" . $file_url . "' value='Download' class='btn btn-success download_file' />";
                                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_stationery' data-master-id='" . $deviation_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   /></div> <br />";
                                                    } else {
                                                        echo "<div><a style='width:50%;  margin-right: 2%;'  download='" . $stFile->name . "' href='" . $file_url . "'>" . $stFile->name . "  </a> "
                                                            . " <input type='button' value='Download' class='btn btn-success download_file'  />  ";
                                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_stationery' data-master-id='" . $deviation_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   /></div> <br />";
                                                    }
                                                    ?>
                                                </div>
                                            <?php }
                                        }
                                        ?>
                                        <div class="col-md-12" style="float: right;text-align: right;">
                                            <input type="button" id="remove_stationary" value="Remove Stationery"
                                                   class="btn btn-danger remove_stationary">

                                            <hr style="width: 100%;border-top: 1px solid #b1b0b0;"/>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                            <div class="col-md-12" style="float: right;text-align: right;">
                                <input type="button" id="add_stationary" value="Add Stationery"
                                       class="btn btn-success add_stationary">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <legend>4. Immediate Action Plan Details</legend>
                            <div class="col-md-12">
                                <div class="form-group hidden has_hidden"
                                ">
                                <label for="has_actions" class="control-label">Has Immediate Action Plan?</label>
                                <select id="has_actions" name="has_actions"
                                        class="select form-control has_actions required"
                                >
                                    <option value="0" <?php if (count($actions) == 0) echo "selected"; ?>>No
                                    </option>
                                    <option value="1" <?php if (count($actions) > 0) echo "selected"; ?>>Yes
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="show_change_plan">
                            <div class="change_plan_block_dup hidden" style="min-height: 200px;">
                                <div class="change_plan_block">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="action_plan" class="control-label">Action Plan</label>
                                            <input type="text" class="form-control action_id"
                                                   style="display: none" id="action_id[]" name="action_id[]"
                                                   value="0">
                                            <input name="action_plan[]" placeholder="Action Plan" type="text"
                                                   class="form-control action_plan "
                                            >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="action_verification_comment" class="control-label">Action
                                                Completion /
                                                Comments</label>
                                            <textarea name="action_verification_comment[]" cols="40"
                                                      rows="5"
                                                      class="form-control action_verification_comment "

                                                      aria-describedby="action_verification_commentHelpBlock"></textarea>

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="action_owner" class="control-label">Action
                                                Assigned
                                                to</label>
                                            <select name="action_owner[]"
                                                    class="select form-control action_owner "
                                                    aria-describedby="action_ownerHelpBlock "
                                            >
                                                <option value=""> ---- Select User ----</option>
                                                <option style='text-align:center;' value='' disabled>
                                                    ----------------------------------
                                                </option>
                                                <?php
                                                $prev = "";
                                                foreach ($all_users as $u) {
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
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="due_date" class="control-label">Action Due Date</label>
                                            <input name="due_date[]" placeholder="Action Due Date" type="text"
                                                   class="form-control datepicker update_date_picker due_date "
                                                   readonly
                                            >

                                        </div>
                                    </div>
                                    <div class="col-md-6" style="float: left;">
                                        <div class="form-group">
                                            <label for="change_attachment" class="control-label">Attachment or
                                                Reference</label>
                                            <input type="text" style="display: none;"
                                                   name="change_attachment_count[]" value="0"
                                                   class="change_attachment_count">
                                            <input name="change_attachment[]"
                                                   placeholder="Attachment or Reference"
                                                   type="file"
                                                   class="form-control change_attachment" multiple>
                                        </div>
                                    </div>
                                    <div class="col-md-6" style="height: 75px;"><br/></div>

                                    <div class="col-md-6 hidden ">
                                        <div class="form-group">
                                            <label for="verified_by" class="control-label">Verified by</label>
                                            <select name="verified_by[]"
                                                    class="select form-control verified_by">
                                                <option value=""> ---- Select User ----</option>
                                                <option style='text-align:center;' value='' disabled>
                                                    ----------------------------------
                                                </option>
                                                <?php
                                                $prev = "";
                                                foreach ($all_users as $u) {
                                                    if ($prev == "") {
                                                        $prev = $u->department_name;
                                                    }
                                                    if ($prev != $u->department_name) {
                                                        echo "<option style='text-align:center;' value='' disabled> ---------------------------------- </option>";
                                                    }
                                                    $disabled = "disabled";
                                                    echo "<option " . $disabled . " value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                                    $prev = $u->department_name;
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 hidden">
                                        <div class="form-group">
                                            <label for="verification_date" class="control-label">Verified
                                                On</label>
                                            <input name="verification_date[]" placeholder="Verified date"
                                                   type="text"
                                                   class="form-control verification_date" readonly
                                                   onclick="return false;">
                                        </div>
                                    </div>
                                    <div class="col-md-12" style="float: right;text-align: right;">
                                        <input type="button" id="remove_change_plan" value="Remove Action Plan"
                                               class="btn btn-danger remove_change_plan">

                                        <hr style="width: 100%;border-top: 1px solid #b1b0b0;"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="main_change_plan">
                            <?php
                            $mainExteded = 0;
                            $allowClose = 1;
                            foreach ($actions as $stKey => $act) {
                                $actionFiles = $this->Deviation_model->get_edit_deviation_files($act->id, 2, $deviation_master->id);
                                $totalActions = count($actionFiles);
                                $not_disabled_class = "";
                                $allowExtension = 0;
                                $approveExtension = 0;
                                $not_disabled_approve_class = "";
                                $not_disabled_verification_class = "";
                                $is_extended = 0;
                                $showExtendedDate = 0;
                                if ($act->is_verified == 0) {
                                    $allowClose = 0;
                                }
                                if ($deviation_master->is_decision_taken == 1 && $deviation_master->change_decision == 1 && $deviation_master->is_closed == 0) {
                                    if ($this->session->userdata('id') == $act->action_owner || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                                        if (($deviation_master->implementation_target_date >= date("Y-m-d")) && ($act->due_date >= date("Y-m-d"))) {
                                            $not_disabled_class = "not_disabled_close";
                                        } elseif ($act->due_date < date("Y-m-d") && $act->is_verified == 0) {

                                            $not_disabled_verification_class = "not_disabled_verification";
                                            $allowExtension = 1;
                                            if ($act->is_in_extention == 1) {
                                                $not_disabled_verification_class = "";
                                                $not_disabled_approve_class = "not_disable_approve";
                                                $allowExtension = 0;
                                                $approveExtension = 1;
                                            }
                                            if ($act->is_extended == 1) {
                                                if ($act->exntended_date > date("Y-m-d")) {

                                                    $not_disabled_verification_class = "";
                                                    $not_disabled_approve_class = "";
                                                    $allowExtension = 0;
                                                    $approveExtension = 0;
                                                    $is_extended = 1;
                                                    $mainExteded = 1;
                                                    $not_disabled_class = "not_disabled_close";
                                                } else {
                                                    $showExtendedDate = 1;
                                                    $is_extended = 1;
                                                }
                                            }
                                        }
                                    }
                                }

                                ?>
                                <div class="change_plan_block">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="action_plan" class="control-label">Action Plan</label>
                                            <input type="text" class="form-control has_action_id"
                                                   style="display: none" id="action_id[]" name="action_id[]"
                                                   value="<?php echo $act->id; ?>">
                                            <input name="action_plan[]" placeholder="Action Plan" type="text"
                                                   class="form-control action_plan "
                                                   value="<?php echo $act->action_plan; ?>"
                                            >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="action_verification_comment" class="control-label">Action
                                                Completion /
                                                Comments</label>
                                            <textarea name="action_verification_comment[]" cols="40"
                                                      rows="5"
                                                      class="form-control action_verification_comment <?php echo $not_disabled_class . " " . $not_disabled_verification_class; ?>"
                                                      readonly

                                                      aria-describedby="action_verification_commentHelpBlock"><?php echo $act->action_verification_comment; ?></textarea>

                                        </div>
                                    </div>
                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <label for="action_owner" class="control-label">Action
                                                Assigned
                                                to</label>
                                            <select name="action_owner[]"
                                                    class="select form-control action_owner "
                                                    aria-describedby="action_ownerHelpBlock "
                                            >
                                                <option value=""> ---- Select User ----</option>
                                                <option style='text-align:center;' value='' disabled>
                                                    ----------------------------------
                                                </option>
                                                <?php
                                                $prev = "";
                                                foreach ($all_users as $u) {
                                                    if ($prev == "") {
                                                        $prev = $u->department_name;
                                                    }
                                                    if ($prev != $u->department_name) {
                                                        echo "<option style='text-align:center;' value='' disabled> ---------------------------------- </option>";
                                                    }
                                                    $actSelected = "";
                                                    if ($act->action_owner == $u->id) {
                                                        $actSelected = " selected ";
                                                    }
                                                    echo "<option " . $actSelected . " value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                                    $prev = $u->department_name;
                                                }
                                                ?>
                                            </select>

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="due_date" class="control-label">
                                                Action Due Date
                                                <?php if ($is_extended == 1) {
                                                    echo " (Extended Date: " . date("d-M-Y", strtotime($act->exntended_date)) . ")";
                                                }
                                                ?>
                                            </label>
                                            <input name="due_date[]" placeholder="Action Due Date" type="text"
                                                   class="form-control datepicker update_date_picker due_date "
                                                   readonly
                                                   value="<?php echo date("d-M-Y", strtotime($act->due_date)); ?>"
                                            >

                                        </div>
                                    </div>
                                    <div class="col-md-6" style="float: left;">
                                        <div class="form-group">
                                            <label for="change_attachment" class="control-label">Attachment or
                                                Reference</label>
                                            <input type="text" style="display: none;"
                                                   name="change_attachment_count[]" value="0"
                                                   class="change_attachment_count">
                                            <input name="change_attachment[]"
                                                   placeholder="Attachment or Reference"
                                                   type="file"
                                                   class="form-control change_attachment <?php echo $not_disabled_class . " " . $not_disabled_verification_class; ?>"
                                                   multiple>
                                        </div>
                                    </div>
                                    <?php
                                    if ($act->is_extended == 1 && $act->is_verified == 1) { ?>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="extended_date" class="control-label">Extended Due
                                                    Date</label>
                                                <input name="extended_date[]" placeholder="Extended Due Date"
                                                       type="text"
                                                       class="form-control datepicker extended_date disabled "
                                                       readonly
                                                       value="<?php echo date("d-M-Y", strtotime($act->exntended_date)); ?>"
                                                >

                                            </div>
                                        </div>
                                    <?php }
                                    ?>
                                    <?php if ($not_disabled_class != "") { ?>
                                        <?php if ($act->is_verified == 0) { ?>
                                            <div class="col-md-6" style="float: right;text-align: right;">
                                                <input type="button" id="close_change_action"
                                                       value="Close Action"
                                                       class="btn btn-danger close_change_action <?php echo $not_disabled_class; ?>">
                                            </div>
                                        <?php } else { ?>
                                            <div class="col-md-6" style="">
                                                <div class="form-group">
                                                    <label for="verified_date" class="control-label">Completion
                                                        Date</label>
                                                    <input name="verified_date[]" placeholder="Extended Due Date"
                                                           type="text"
                                                           class="form-control datepicker verified_date disabled "
                                                           readonly
                                                           value="<?php echo date("d-M-Y", strtotime($act->verification_date)); ?>"
                                                    >

                                                </div>
                                            </div>
                                        <?php }
                                        if ($is_extended == 1) { ?>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="extended_date" class="control-label">Extended Due
                                                        Date</label>
                                                    <input name="extended_date" placeholder="Extended Due Date"
                                                           type="text"
                                                           class="form-control datepicker update_date_picker extended_date"
                                                           readonly
                                                           disabled
                                                           value="<?php echo date("d-M-Y", strtotime($act->exntended_date)); ?>"
                                                    >

                                                </div>
                                            </div>
                                        <?php } ?>
                                    <?php }
                                    if ($act->is_verified == 1) { ?>
                                        <div class="col-md-6" style="">
                                            <div class="form-group">
                                                <label for="verified_date" class="control-label">Completion
                                                    Date</label>
                                                <input name="verified_date[]" placeholder="Extended Due Date"
                                                       type="text"
                                                       class="form-control datepicker verified_date disabled "
                                                       readonly
                                                       value="<?php echo date("d-M-Y", strtotime($act->verification_date)); ?>"
                                                >

                                            </div>
                                        </div>
                                    <?php } elseif ($allowExtension == 1) { ?>

                                        <div class="col-md-6" style="height: 75px;">
                                            <div class="col-md-6" style="float: right;text-align: right;">
                                                <input type="button" id="close_change_action"
                                                       value="Extend Due Date"
                                                       class="btn btn-danger extend_action_date <?php echo $not_disabled_verification_class; ?>">
                                            </div>
                                        </div>
                                    <?php } elseif ($approveExtension == 1) { ?>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="extended_date" class="control-label">Extended Due
                                                    Date</label>
                                                <input name="extended_date[]" placeholder="Extended Due Date"
                                                       type="text"
                                                       class="form-control datepicker  extended_date not_disabled_date"
                                                       readonly
                                                       value="<?php echo date("d-M-Y", strtotime($act->due_date)); ?>"
                                                >

                                            </div>
                                        </div>

                                        <div class="col-md-6" style="float: right;text-align: right;">
                                            <input type="button" id="close_change_action" value="Approve Extension"
                                                   class="btn btn-success approve_extension <?php echo $not_disabled_approve_class; ?>">
                                        </div>

                                    <?php } else { ?>
                                        <div class="col-md-6" style="height: 75px;"><br/></div>
                                    <?php } ?>


                                    <div class="col-md-6 hidden has_hidden">
                                        <div class="form-group">
                                            <label for="verified_by" class="control-label">Verified by</label>
                                            <select name="verified_by[]"
                                                    class="select form-control verified_by">
                                                <option value=""> ---- Select User ----</option>
                                                <option style='text-align:center;' value='' disabled>
                                                    ----------------------------------
                                                </option>
                                                <?php
                                                $prev = "";
                                                foreach ($all_users as $u) {
                                                    if ($prev == "") {
                                                        $prev = $u->department_name;
                                                    }
                                                    if ($prev != $u->department_name) {
                                                        echo "<option style='text-align:center;' value='' disabled> ---------------------------------- </option>";
                                                    }
                                                    $disabled = "disabled";
                                                    echo "<option " . $disabled . " value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                                    $prev = $u->department_name;
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 hidden has_hidden">
                                        <div class="form-group">
                                            <label for="verification_date" class="control-label">Completion
                                                On</label>
                                            <input name="verification_date[]" placeholder="Verified date"
                                                   type="text"
                                                   class="form-control verification_date" readonly
                                                   onclick="return false;">
                                        </div>
                                    </div>
                                    <?php if ($totalActions > 0) {
                                        $details_files_dir = "uploads/Deviation/" . $deviation_master->id . "/action_files";
                                        foreach ($actionFiles as $stFile) {
                                            ?>
                                            <div class="col-md-12" style="float: left;text-align: left;">
                                                <?php
                                                $file_url = base_url($details_files_dir . '/' . $stFile->action_id . "/" . $stFile->name);
                                                if (getMimeType(base_url($file_url))) {
                                                    echo "<div><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . $file_url . "'>" . $stFile->name . "</a>  "
                                                        . " <input type='button'  data-url='" . $file_url . "' value='Download' class='btn btn-success download_file' />";
                                                    echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_action' data-master-id='" . $deviation_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   /></div> <br />";
                                                } else {
                                                    echo "<div><a style='width:50%;  margin-right: 2%;'  download='" . $stFile->name . "' href='" . $file_url . "'>" . $stFile->name . "  </a> "
                                                        . " <input type='button' value='Download' class='btn btn-success download_file'  />  ";
                                                    echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_action' data-master-id='" . $deviation_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   /></div> <br />";
                                                }
                                                ?>
                                            </div>
                                        <?php }
                                    }
                                    ?>
                                    <div class="col-md-12" style="float: right;text-align: right;">
                                        <input type="button" id="remove_change_plan" value="Remove Plan"
                                               class="btn btn-danger remove_change_plan">

                                        <hr style="width: 100%;border-top: 1px solid #b1b0b0;"/>
                                    </div>
                                </div>
                            <?php }
                            ?>
                        </div>

                        <div class="col-md-12" style="float: right;text-align: right;">
                            <input type="button" id="add_change_action" value="Add Action"
                                   class="btn btn-success add_change_action">
                        </div>

                    </div>

                    <div class="col-md-12">
                        <legend>5. Corrective and Preventative Action Plan details</legend>
                    </div>
                    <div class="show_capa_block">
                        <div class="capa_block_dup hidden" style="min-height: 200px;">
                            <div class="capa_block" style="min-height: 200px;">
                                <div class="col-md-12">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="capa_action" class="control-label">Action</label>
                                            <input type="text" style="display: none" id="capa_transaction_id"
                                                   name="capa_transaction_id[]" class="capa_transaction_id"
                                                   value="0">
                                            <input type="text" class="form-control capa_action" name="capa_action[]"
                                                   value=""/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="capa_owner" class="control-label">Action Assigned To</label>
                                            <select class="form-control capa_owner" name="capa_owner[]" value="">
                                                <option value=""> ---- Select User ----</option>
                                                <option style='text-align:center;' value='' disabled>
                                                    ----------------------------------
                                                </option>
                                                <?php
                                                $prev = "";
                                                foreach ($all_users as $u) {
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
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="capa_files" class="control-label">CAPA Document</label>
                                            <input type="hidden" name="capa_files_count[]" value="0"
                                                   class="capa_files_count"/>
                                            <input type="file" name="capa_files[]" class="form-control capa_files"
                                                   multiple>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="closure_date" class="control-label">Target Closure
                                                Date.</label>
                                            <input type="text"
                                                   class="form-control datepicker update_date_picker closure_date"
                                                   readonly=""
                                                   name="closure_date[]" value=""/>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12" style="text-align: right">
                                    <div class="form-group">
                                        <input type="button" value="Remove CAPA" id="remove_capa"
                                               class="btn btn-danger remove_capa"/>
                                    </div>
                                </div>
                                <hr style="width: 100%;border-top: 1px solid #b1b0b0;">
                            </div>
                        </div>
                        <div class="main_capa_plan">

                            <?php
                            if (count($all_capa) > 0) { ?>
                                <input type="text" style="display: none;" id="main_capa_id" name="main_capa_id"
                                       value="<?php echo $all_capa[0]->main_capa_id; ?>">
                            <?php } else { ?>
                                <input type="text" style="display: none;" id="main_capa_id" name="main_capa_id"
                                       value="0">
                            <?php }
                            foreach ($all_capa as $capaIndex => $capaInfo) {
                                ?>
                                <div class="capa_block" style="min-height: 200px;">
                                    <div class="col-md-12">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <?php if($capaIndex == 0){ ?>
                                                    <label for="capa_action" class="control-label">Action : Reference No: <?php echo $capaInfo->capa_reference_no; ?></label>
                                                <?php } else { ?>
                                                    <label for="capa_action" class="control-label">Action</label>
                                                <?php } ?>
                                                <input type="text" style="display: none" id="capa_transaction_id"
                                                       name="capa_transaction_id[]" class="has_capa_id"
                                                       value="<?php echo $capaInfo->id; ?>">
                                                <input type="text" class="form-control capa_action required"
                                                       name="capa_action[]"
                                                       value="<?php echo $capaInfo->capa_text; ?>"/>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="capa_owner" class="control-label">Action Assigned To</label>
                                                <select class="form-control required capa_owner" name="capa_owner[]"
                                                        value="">
                                                    <option value=""> ---- Select User ----</option>
                                                    <option style='text-align:center;' value='' disabled>
                                                        ----------------------------------
                                                    </option>
                                                    <?php
                                                    $prev = "";
                                                    foreach ($all_users as $u) {
                                                        if ($prev == "") {
                                                            $prev = $u->department_name;
                                                        }
                                                        if ($prev != $u->department_name) {
                                                            echo "<option style='text-align:center;' value='' disabled> ---------------------------------- </option>";
                                                        }
                                                        $selected = "";
                                                        if ($u->id == $capaInfo->capa_owner) {
                                                            $selected = " selected ";
                                                        }
                                                        echo "<option " . $selected . " value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                                        $prev = $u->department_name;
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="capa_files" class="control-label">CAPA Document</label>
                                                <input type="hidden" name="capa_files_count[]" value="0"
                                                       class="capa_files_count"/>
                                                <input type="file" name="capa_files[]"
                                                       class="form-control capa_files"
                                                       multiple>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="closure_date" class="control-label">Target Closure
                                                    Date.</label>
                                                <input type="text"
                                                       class="form-control datepicker update_date_picker closure_date required"
                                                       readonly=""
                                                       name="closure_date[]"
                                                       value="<?php echo date("d-M-Y", strtotime($capaInfo->target_date)); ?>"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <?php
                                        $capaFiles = $this->Deviation_model->get_deviation_capa_document($capaInfo->id);
                                        if (count($capaFiles) > 0) {
                                            $details_files_dir = "uploads/Deviation/" . $deviation_master->id . "/capa_files";
                                            foreach ($capaFiles as $stFile) {
                                                ?>
                                                <div class="col-md-12" style="float: left;text-align: left;">
                                                    <?php
                                                    $file_url = base_url($details_files_dir . '/' . $capaInfo->id . "/" . $stFile->name);
                                                    if (getMimeType(base_url($file_url))) {
                                                        echo "<div><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . $file_url . "'>" . $stFile->name . "</a>  "
                                                            . " <input type='button'  data-url='" . $file_url . "' value='Download' class='btn btn-success download_file' />";
                                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_capa' data-master-id='" . $deviation_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   /></div> <br />";
                                                    } else {
                                                        echo "<div><a style='width:50%;  margin-right: 2%;'  download='" . $stFile->name . "' href='" . $file_url . "'>" . $stFile->name . "  </a> "
                                                            . " <input type='button' value='Download' class='btn btn-success download_file'  />  ";
                                                        echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_capa' data-master-id='" . $deviation_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   /></div> <br />";
                                                    }
                                                    ?>
                                                </div>
                                            <?php }
                                        }
                                        ?>
                                    </div>
                                    <div class="col-md-6" style="text-align: right">
                                        <div class="form-group">
                                            <input type="button" value="Remove CAPA" id="remove_capa"
                                                   class="btn btn-danger remove_capa"/>
                                        </div>
                                    </div>
                                    <hr style="width: 100%;border-top: 1px solid #b1b0b0;">
                                </div>
                            <?php } ?>
                        </div>

                        <div class="col-md-12" style="text-align: right">
                            <input type="text" style="display: none" value="0" id="has_capa" name="has_capa">
                            <input type="button" value="ADD CAPA" id="add_capa"
                                   class="btn btn-success add_capa"/>
                        </div>
                    </div>


                    <div class="col-md-12 hidden">
                        <legend>5. Approval Signatures</legend>
                    </div>

                    <div class="row">
                        <div class="col-md-12 hidden">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="change_initiator" class="control-label">Deviation initiator</label>
                                    <select id="change_initiator" name="change_initiator"
                                            class="select form-control required"
                                            readonly>
                                        <option value=""> ---- Select User ----</option>
                                        <option style='text-align:center;' value='' disabled>
                                            ----------------------------------
                                        </option>
                                        <?php
                                        $prev = "";
                                        foreach ($all_users as $u) {
                                            if ($prev == "") {
                                                $prev = $u->department_name;
                                            }
                                            if ($prev != $u->department_name) {
                                                echo "<option style='text-align:center;' value='' disabled> ---------------------------------- </option>";
                                            }
                                            $selected = "";
                                            $disabled = "disabled";
                                            if ($currentUserId == $u->id) {
                                                $selected = "selected";
                                                $disabled = "";
                                            }
                                            echo "<option " . $selected . " " . $disabled . " value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                            $prev = $u->department_name;
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">

                                <div class="form-group">
                                    <label for="initial_date" class="control-label">Deviation Initiation
                                        Date</label>
                                    <input id="initial_date_on" name="initial_date_on" placeholder="Initial Date"
                                           type="text"
                                           class="form-control datepicker required" readonly
                                           value="<?php echo date("d-M-Y"); ?>">
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 hidden  has_hidden">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="line_manager" class="control-label">Line Manager</label>
                                    <select id="line_manager" name="line_manager"
                                            class="select form-control"
                                            readonly>
                                        <option value=""> ---- Select User ----</option>
                                        <option style='text-align:center;' value='' disabled>
                                            ----------------------------------
                                        </option>
                                        <?php
                                        $prev = "";
                                        $review_date = "";
                                        foreach ($all_users as $u) {
                                            if ($prev == "") {
                                                $prev = $u->department_name;
                                            }
                                            if ($prev != $u->department_name) {
                                                echo "<option style='text-align:center;' value='' disabled> ---------------------------------- </option>";
                                            }
                                            $selected = "";
                                            $disabled = "disabled";
                                            if ($currentUserId == $u->id) {
                                                $selected = "";
//                                        $selected = "selected";
                                                $disabled = "";
                                            }
                                            if ($deviation_master->is_old_reviewed == 1) {
                                                $review_date = date("d-M-Y", strtotime($deviation_master->reviewd_date));
                                                if ($deviation_master->reviewd_by == $u->id) {
                                                    $selected = "selected";
                                                    $disabled = "";
                                                }
                                            }
                                            echo "<option " . $selected . " " . $disabled . " value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                            $prev = $u->department_name;
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">

                                <div class="form-group">
                                    <label for="review_date" class="control-label">Reviewed On:</label>
                                    <input id="review_date" name="review_date" placeholder="Review Date"
                                           type="text"
                                           class="form-control datepicker" readonly
                                           value="<?php echo $review_date; ?>">
                                </div>

                            </div>
                        </div>
                    </div>


                    <br/>
                    <?php if ($deviation_master->is_in_review == 0 && $deviation_master->is_in_approval == 0 && $deviation_master->is_approved == 0) { ?>
                        <div class="col-md-6">
                            <div class="left show_submit" style="display: inline;">
                                <a href="<?php echo site_url(); ?>/deviation" class="btn btn-primary">Back</a>
                                <button class="btn btn-success" type="button" id="validate_deviation">Update
                                </button>
                            </div>
                        </div>

                        <div class="col-md-6" style="float: right;text-align: right;">
                            <input type="button" class="btn btn-success btn-lg" id="send_for_review"
                                   value="Send for Review"/>
                        </div>
                    <?php } ?>
                    <?php if ($deviation_master->is_in_review == 1) {
                        if ($this->session->userdata('id') != $deviation_master->created_by || $this->session->userdata('is_sys_admin') == 1) {
                            ?>
                            <div class="col-md-6" style="float: right;text-align: right;">
                                <button style=" float :right;" type="button" id="send_it_back"
                                        class="btn btn-danger btn-lg send_it_back">Send It Back
                                </button>
                                <br clear="all"/>
                                <br clear="all"/>
                                <button type="button" class="btn btn-success btn-lg" id="send_for_approval">Send for
                                    Approval
                                </button>
                            </div>
                        <?php }
                    } ?>

                    <?php if ($deviation_master->is_in_approval == 1) {
                        if ($this->session->userdata('id') != $deviation_master->created_by || $this->session->userdata('is_sys_admin') == 1) {
                            ?>
                            <div class="col-md-6" style="float: right;text-align: right;">
                                <button style=" float :right;" type="button" id="send_it_back"
                                        class="btn btn-danger btn-lg send_it_back">Send It Back
                                </button>
                                <br clear="all"/>
                                <br clear="all"/>
                                <button type="button" class="btn btn-success btn-lg" id="approve_record">Approve
                                </button>
                            </div>
                        <?php }
                    } ?>
                    <?php if ($deviation_master->is_approved == 1) {

                        $changeCheckedType = "";
                        if ($deviation_master->final_classification_type == 0) {
                            $changeCheckedType = "checked";

                        }
                        $not_disabled_class = "";
                        if ($deviation_master->is_decision_taken == 0) {
                            $not_disabled_class = "not_disabled";

                        }
                        ?>
                        <div class="save_change_decision_inputs">
                            <div class="col-md-12">
                                <legend>6. Deviation Decision</legend>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="change_decision" class="control-label">Deviation Decision</label>
                                    <div>
                                        <label class="checkbox-inline">
                                            <input type="radio" name="change_decision"
                                                   class="change_decision <?php echo $not_disabled_class; ?>"
                                                   value="1" <?php if ($deviation_master->change_decision == 1) echo "checked"; ?> >
                                            Approved
                                        </label>
                                        <label class="checkbox-inline">
                                            <input type="radio" name="change_decision"
                                                   class="change_decision <?php echo $not_disabled_class; ?>"
                                                   value="0" <?php if ($deviation_master->change_decision == 0) echo "checked"; ?>>
                                            Rejected
                                        </label>


                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 show_final_decision" <?php if ($deviation_master->change_decision == 0) echo "hidden"; ?>>

                                <div class="form-group">
                                    <label for="final_classification_type" class="control-label">Final determination of Deviation classification</label>
                                    <div>
                                        <label class="checkbox-inline">
                                            <input type="radio" name="final_classification_type"
                                                   class="<?php echo $not_disabled_class; ?>"
                                                   value="1" <?php if ($deviation_master->final_classification_type == 1) echo "checked"; ?>>
                                            Critical
                                        </label>

                                        <label class="checkbox-inline">
                                            <input type="radio" name="final_classification_type"
                                                   class="<?php echo $not_disabled_class; ?>"
                                                   value="2" <?php if ($deviation_master->final_classification_type == 2) echo "checked"; ?> <?php echo $changeCheckedType; ?>>
                                            Major
                                        </label>
                                        <label class="checkbox-inline">
                                            <input type="radio" name="final_classification_type"
                                                   class="<?php echo $not_disabled_class; ?>"
                                                   value="3" <?php if ($deviation_master->final_classification_type == 3) echo "checked"; ?>>
                                            Minor
                                        </label>


                                    </div>
                                </div>

                            </div>
                            <div class="show_cust_notification col-md-12" <?php if ($deviation_master->change_decision == 0) echo "hidden"; ?>>
                                <div class="col-md-6" style="padding-left: 0px;">
                                    <div class="form-group">
                                        <label for="cust_notification_req">
                                            Customer Notification required? (Refer to Quality/Technical Agreement)?
                                        </label>
                                        <div>
                                            <label class="checkbox-inline">
                                                <input type="radio" name="cust_notification_req"
                                                       class="<?php echo $not_disabled_class; ?> cust_notification_req"
                                                       value="1" <?php if ($deviation_master->cust_notification_req == 1) echo "checked"; ?>>
                                                Yes
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="radio" name="cust_notification_req"
                                                       class="<?php echo $not_disabled_class; ?> cust_notification_req"
                                                       value="0" <?php if ($deviation_master->cust_notification_req == 0) echo "checked"; ?>>
                                                No
                                            </label>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 cust_notification_date_show <?php if ($deviation_master->cust_notification_req == 0) echo "hidden"; ?>">
                                    <div class="form-group col-md-6" style="padding-left: 0px;">
                                        <?php
                                        $cust_notification_date = date("d-M-Y");
                                        if ($deviation_master->cust_notification_date != "0000-00-00 00:00:00") {
                                            $cust_notification_date = date("d-M-Y", strtotime($deviation_master->cust_notification_date));
                                        }
                                        ?>
                                        <label for="cust_notification_date" class="control-label">Customer
                                            Notification Date</label>
                                        <input id="cust_notification_date" name="cust_notification_date"
                                               placeholder="Initial Date" type="text"

                                               class="form-control datepicker cust_notification_date  <?php echo $not_disabled_class; ?>"
                                               readonly
                                               value="<?php echo $cust_notification_date; ?>">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="cust_notofication_files" class="control-label">Customer
                                            Notification Files</label>
                                        <input type="file" name="cust_notofication_files"
                                               id="cust_notofication_files"
                                               class="form-control cust_notofication_files <?php echo $not_disabled_class; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="show_cust_approval col-md-12" <?php if ($deviation_master->change_decision == 0) echo "hidden"; ?>>
                                <div class="col-md-6" style="padding-left: 0px;">
                                    <div class="form-group">
                                        <label for="cust_approval_req">
                                            Customer Approval required? (Refer to Quality/Technical Agreement)
                                        </label>
                                        <div>
                                            <label class="checkbox-inline">
                                                <input type="radio" name="cust_approval_req"
                                                       class="<?php echo $not_disabled_class; ?> cust_approval_req"
                                                       value="1" <?php if ($deviation_master->cust_approval_req == 1) echo "checked"; ?>>
                                                Yes
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="radio" name="cust_approval_req"
                                                       class="<?php echo $not_disabled_class; ?> cust_approval_req"
                                                       value="0" <?php if ($deviation_master->cust_approval_req == 0) echo "checked"; ?>>
                                                No
                                            </label>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 cust_approval_date_show <?php if ($deviation_master->cust_approval_req == 0) echo "hidden"; ?>">
                                    <div class="form-group col-md-6" style="padding-left: 0px;">
                                        <?php
                                        $cust_approval_date = date("d-M-Y");
                                        if ($deviation_master->cust_approval_date != "0000-00-00 00:00:00") {
                                            $cust_approval_date = date("d-M-Y", strtotime($deviation_master->cust_approval_date));
                                        }
                                        ?>
                                        <label for="cust_approval_date" class="control-label">Customer Approval
                                            Date</label>
                                        <input id="cust_approval_date" name="cust_approval_date"
                                               placeholder="Initial Date" type="text"

                                               class="form-control datepicker cust_approval_date <?php echo $not_disabled_class; ?>"
                                               readonly
                                               value="<?php echo $cust_approval_date; ?>">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="cust_approval_files" class="control-label">Customer Approval
                                            Files</label>
                                        <input type="file" name="cust_approval_files" id="cust_approval_files"
                                               class="form-control cust_approval_files <?php echo $not_disabled_class; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="approval_comment" class="control-label">Comments/Further
                                        Actions/Additional Impact (N/A if not applicable):</label>
                                    <textarea id="approval_comment" name="approval_comment"
                                              class="form-control <?php echo $not_disabled_class; ?> approval_comment"><?php echo $deviation_master->approval_comment; ?></textarea>
                                </div>
                            </div>
                            <?php if ($deviation_master->is_decision_taken == 0) { ?>
                                <div class="col-md-12" style="text-align: right;float:right;">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-success btn-lg"
                                                id="save_change_decision">
                                            Save Deviation Decision
                                        </button>

                                    </div>
                                </div>
                            <?php } ?>
                        </div>


                        <?php
                        if ($deviation_master->is_decision_taken == 1 && $deviation_master->change_decision == 1 && $deviation_master->is_closed == 0 && $deviation_master->is_in_close == 0) {
                            if ($allowClose == 1) {
                                ?>
                                <div class="col-md-12" style="text-align: right;float:right;">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-success btn-lg"
                                                id="send_for_closing">
                                            Send for closer
                                        </button>

                                    </div>
                                </div>
                            <?php }
                        }
                        if ($deviation_master->is_in_close == 1 || $deviation_master->is_closed == 1) {
                            $not_disabled_class_close = "";
                            if ($deviation_master->is_decision_taken == 0) {
                                $not_disabled_class_close = "not_disabled_class_close";

                            }
                            ?>
                            <div class="save_close_decision_inputs">
                                <div class="col-md-12">
                                    <legend>7. Closer Decision</legend>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="close_action_complete" class="control-label">All actions
                                            completed and satisfactory, and supporting evidence included?</label>
                                        <div>
                                            <label class="checkbox-inline">
                                                <input type="radio" name="close_action_complete"
                                                       class="close_action_complete <?php echo $not_disabled_class_close; ?>"
                                                       value="1" <?php if ($deviation_master->close_action_complete == 1) echo "checked"; ?> >
                                                Yes
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="radio" name="close_action_complete"
                                                       class="close_action_complete <?php echo $not_disabled_class_close; ?>"
                                                       value="0" <?php if ($deviation_master->close_action_complete == 0) echo "checked"; ?>>
                                                No
                                            </label>


                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="close_additional_action" class="control-label">Additional
                                            impact/further actions completed and follow-up satisfactory (if
                                            applicable)?</label>
                                        <div>
                                            <label class="checkbox-inline">
                                                <input type="radio" name="close_additional_action"
                                                       class="close_additional_action <?php echo $not_disabled_class_close; ?>"
                                                       value="1" <?php if ($deviation_master->close_additional_action == 1) echo "checked"; ?> >
                                                Yes
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="radio" name="close_additional_action"
                                                       class="close_additional_action <?php echo $not_disabled_class_close; ?>"
                                                       value="0" <?php if ($deviation_master->close_additional_action == 0) echo "checked"; ?>>
                                                No / N/A
                                            </label>


                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="close_extension" class="control-label">Extension Request
                                            attached/ Approved?</label>
                                        <div>
                                            <?php
                                            $checkedyes = "";
                                            $checkedno = "";
                                            if ($deviation_master->close_extension == 1 || $mainExteded == 1) {
                                                $checkedyes = "checked";
                                                $checkedno = "";
                                            } else if ($deviation_master->close_extension == 0 && $mainExteded == 0) {
                                                $checkedyes = "";
                                                $checkedno = "checked";
                                            }
                                            ?>

                                            <label class="checkbox-inline">
                                                <input type="radio" name="close_extension"
                                                       class="close_extension <?php echo $not_disabled_class_close; ?>"
                                                       value="1" <?php echo $checkedyes; ?> >
                                                Yes
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="radio" name="close_extension"
                                                       class="close_extension <?php echo $not_disabled_class_close; ?>"
                                                       value="0" <?php echo $checkedno; ?>>
                                                No / N/A
                                            </label>


                                        </div>
                                    </div>
                                </div>

                                <div class="hidden">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="close_effective_review_required">
                                                Effectiveness Review required? (If Yes, add review date)
                                            </label>
                                            <div>
                                                <label class="checkbox-inline">
                                                    <input type="radio" name="close_effective_review_required"
                                                           class="<?php echo $not_disabled_class_close; ?> close_effective_review_required"
                                                           value="1" <?php if ($deviation_master->close_effective_review_required == 1) echo "checked"; ?>>
                                                    Yes
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="radio" name="close_effective_review_required"
                                                           class="<?php echo $not_disabled_class_close; ?> close_effective_review_required"
                                                           value="0" <?php if ($deviation_master->close_effective_review_required == 0) echo "checked"; ?>>
                                                    No / N/A
                                                </label>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 close_effective_review_date_show <?php if ($deviation_master->close_effective_review_required == 0) echo "hidden"; ?>">
                                        <div class="form-group">
                                            <?php
                                            $close_effective_review_date = date("d-M-Y");
                                            if ($deviation_master->close_effective_review_date != "0000-00-00 00:00:00") {
                                                $close_effective_review_date = date("d-M-Y", strtotime($deviation_master->close_effective_review_date));
                                            }
                                            ?>
                                            <label for="close_effective_review_date" class="control-label">Effectiveness
                                                Review Date</label>
                                            <input id="close_effective_review_date"
                                                   name="close_effective_review_date"
                                                   placeholder="Initial Date" type="text"

                                                   class="form-control datepicker close_effective_review_date  <?php echo $not_disabled_class_close; ?>"
                                                   readonly
                                                   value="<?php echo $close_effective_review_date; ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="close_comment" class="control-label">Comments (N/A if not
                                            applicable):</label>
                                        <textarea id="close_comment" name="close_comment"
                                                  class="form-control <?php echo $not_disabled_class_close; ?> close_comment"><?php echo $deviation_master->close_comment; ?></textarea>
                                    </div>
                                </div>
                                <?php
                                if ($permissions->close_doc === '1' || $this->session->userdata('is_sys_admin') === '1'
                                    || $this->session->userdata('group_name') === 'Administration') {
                                    if($deviation_master->is_closed == 0){
                                    ?>
                                    <div class="col-md-12" style="text-align: right;float:right;">
                                        <div class="form-group">
                                            <button type="button" class="btn btn-success btn-lg"
                                                    id="close_deviation">
                                                Close
                                            </button>

                                        </div>
                                    </div>
                                <?php }
                                }?>
                            </div>
                        <?php } ?>

                    <?php } ?>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="review">Review</label>
                            <button type="button" id="history_btn" data-toggle="collapse"
                                    data-target="#review_history"
                                    class="btn btn-primary  history_btn"
                                    style="margin-left: 50px;margin-bottom: 10px; "
                            >History
                            </button>
                            <textarea id="reviewcomment" name="reviewcomment"
                                      class="form-control required reviewcomment" <?php if ($deviation_master->is_decision_taken == 1) echo "readonly"; ?>></textarea>
                            <span class="help-block err_msg"
                                  style="display: none; color: #a94442;">Review Required</span>
                        </div>
                        <br/>

                    </div>
                </form>

                <div class="col-md-12">
                    <br clear="all">
                    <textarea hidden="" rows="7" readonly="" style="" cols="100" id="review_history"
                              name="review_history"></textarea>
                </div>

                <br clear="all"/>
            </div>

        </div>
    </section><!-- /.content -->
</div><!-- /.box -->

<input type="hidden" id='user_id' value="<?php echo $this->session->userdata('id'); ?>">
<input type="hidden" id='is_old_reviewed' value="<?php echo $deviation_master->is_old_reviewed; ?>">
<input type="hidden" id='is_in_review' value="<?php echo $deviation_master->is_in_review; ?>">
<input type="hidden" id='is_in_approval' value="<?php echo $deviation_master->is_in_approval; ?>">
<input type="hidden" id='is_approved' value="<?php echo $deviation_master->is_approved; ?>">

<input type="hidden" id='change_decision' value="<?php echo $deviation_master->change_decision; ?>">
<input type="hidden" id='is_decision_taken' value="<?php echo $deviation_master->is_decision_taken; ?>">
<input type="hidden" id='is_closed' value="<?php echo $deviation_master->is_closed; ?>">
<input type="hidden" id='is_in_close' value="<?php echo $deviation_master->is_in_close; ?>">


<script type="text/javascript">
    $(document).ready(function () {
        var user_id = $('#user_id').val();
        var is_in_review = $('#is_in_review').val();
        var is_old_reviewed = $('#is_old_reviewed').val();
        var is_in_review = $('#is_in_review').val();
        var is_in_approval = $('#is_in_approval').val();
        var is_approved = $('#is_approved').val();
        var change_decision = $('#change_decision').val();
        var is_decision_taken = $('#is_decision_taken').val();
        var is_closed = $('#is_closed').val();
        var is_in_close = $('#is_in_close').val();


        $('.deviation_init_date').datetimepicker({
            format: "dd-M-yyyy - hh:ii",
            autoclose: true,
            minuteStep: 1,
            todayHighlight: true,
        });

        $.ajax({
            type: 'POST',
            url: site_url + "/deviation/get_review",
            data: {
                user_id: user_id,
                id: $('#deviation_master_id').val()
            },
            success: function (data) {
                var data_res = $.parseJSON(data);
                // console.log(data_res);
                var count = 1;
                if (data_res.length > 0) {
                    data_res = data_res.reverse();
                    for (var i = 0; i <= data_res.length - 1; i++) {
                        $('#review_history').append('(' + count + ') ' + data_res[i].comment + ' at ' + data_res[i].created + ', \n');
                        count++;
                    }
//                     var data_rev = data_res.reverse();
//                     if (created_by === user_id) {
// //                        $('#review').text(data_rev[0].comment);
//                     }
                }
            }
        });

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

        var capa_files_collection = [];
        for (var i = 0; i < 100; i++) {
            capa_files_collection[i] = [];
        }
        $(document).on('change', '.capa_files', function (e) {
            var file_count = 0;
            var file_collection = [];
            var files = e.target.files;
            $.each(files, function (i, file) {
                file_count++;
                file_collection.push(file);
            });
            $(this).closest('.capa_block').find('.capa_files_count').val(file_count);

        });
        $(document).on('click', "#remove_capa", function () {

            if ($(this).closest('.capa_block').find('.has_capa_id').length) {
                var obj = $(this).closest('.capa_block');
                var id = $(this).closest('.capa_block').find('.has_capa_id').val();
                var name = $(this).closest('.capa_block').find('.capa_action').val();
                var master_id = $('#deviation_master_id').val();

                swal({
                    title: "Delete CAPA Record",
                    text: "You want to able to revert this! do you want to continue?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes",
                    closeOnConfirm: true
                }, function () {
                    $.ajax({
                        url: site_url + "/deviation/remove_capa",
                        method: "POST",
                        data: {
                            id: id,
                            name: name,
                            master_id: master_id,
                        },
                        success: function (data) {
                            if (data == "true") {
                                swal({
                                    title: "Success",
                                    text: 'Deleted Successfully.',
                                    type: "success"
                                }, function () {
                                    $(obj).remove();
                                });
                            } else {
                                swal({
                                    title: "Error",
                                    text: 'An Error while deleting record! Please try again later.',
                                    type: "success"
                                });
                            }
                        }
                    });
                });
            } else {
                $(this).closest('div.capa_block').remove();
            }


        });
        $(document).on('click', "#add_capa", function () {


            $('div.main_capa_plan').append($("div.capa_block:first").clone());
            var obj = $("div.capa_block:last");

            obj.find('textarea').val('');
            obj.find('input:text').val('');
            obj.find('input:file').val('');
            obj.find('select').val('');

            obj.find('input:text').addClass('required');
            obj.find('textarea').addClass('required');
            obj.find('select').addClass('required');
            obj.find('.capa_files_count').removeClass('required');
            obj.find('.capa_transaction_id').removeClass('required');

            $('#has_capa').val(1);
        })


        $(document).on('click', ".download_file", function (e) {
            e.preventDefault();
            window.open($(this).closest('div').find('a').attr('href'), '_blank');
        });
        $(document).on('click', ".delete_doc_stationery", function () {

            var obj = $(this).closest('div');
            var id = $(this).attr('data-id');
            var name = $(this).attr('data-file');
            var master_id = $('#deviation_master_id').val();
            swal({
                title: "Delete Stationery File",
                text: "You want to able to revert this! do you want to continue?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                closeOnConfirm: true
            }, function () {
                $.ajax({
                    url: site_url + "/deviation/remove_single_stationery",
                    method: "POST",
                    data: {
                        id: id,
                        name: name,
                        master_id: master_id,
                    },
                    success: function (data) {
                        if (data == "true") {
                            swal({
                                title: "Success",
                                text: 'Deleted Successfully.',
                                type: "success"
                            }, function () {
                                $(obj).remove();
                            });
                        } else {
                            swal({
                                title: "Error",
                                text: 'An Error while deleting record! Please try again later.',
                                type: "success"
                            });
                        }
                    }
                });
            });
        });
        $(document).on('click', ".delete_doc_action", function () {
            var obj = $(this).closest('div');
            var id = $(this).attr('data-id');
            var name = $(this).attr('data-file');
            var master_id = $('#deviation_master_id').val();
            swal({
                title: "Delete Action File",
                text: "You want to able to revert this! do you want to continue?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                closeOnConfirm: true
            }, function () {
                $.ajax({
                    url: site_url + "/deviation/remove_single_action",
                    method: "POST",
                    data: {
                        id: id,
                        name: name,
                        master_id: master_id,
                    },
                    success: function (data) {
                        if (data == "true") {
                            swal({
                                title: "Success",
                                text: 'Deleted Successfully.',
                                type: "success"
                            }, function () {
                                $(obj).remove();
                            });
                        } else {
                            swal({
                                title: "Error",
                                text: 'An Error while deleting record! Please try again later.',
                                type: "success"
                            });
                        }
                    }
                });
            });
        });

        $(document).on('click', ".delete_doc_capa", function () {
            var obj = $(this).closest('div');
            var id = $(this).attr('data-id');
            var name = $(this).attr('data-file');
            var master_id = $('#deviation_master_id').val();
            swal({
                title: "Delete CAPA File",
                text: "You want to able to revert this! do you want to continue?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                closeOnConfirm: true
            }, function () {
                $.ajax({
                    url: site_url + "/deviation/remove_single_capa_file",
                    method: "POST",
                    data: {
                        id: id,
                        name: name,
                        master_id: master_id,
                    },
                    success: function (data) {
                        if (data == "true") {
                            swal({
                                title: "Success",
                                text: 'Deleted Successfully.',
                                type: "success"
                            }, function () {
                                $(obj).remove();
                            });
                        } else {
                            swal({
                                title: "Error",
                                text: 'An Error while deleting record! Please try again later.',
                                type: "success"
                            });
                        }
                    }
                });
            });
        });
        $(document).on('click', ".remove_stationary", function () {
            if ($(this).closest('.stationary_block').find('.has_document_id').length) {
                var obj = $(this).closest('.stationary_block');
                var id = $(this).closest('.stationary_block').find('.has_document_id').val();
                var name = $(this).closest('.stationary_block').find('.document_type').val();
                var master_id = $('#deviation_master_id').val();
                swal({
                    title: "Delete Stationery Record",
                    text: "You want to able to revert this! do you want to continue?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes",
                    closeOnConfirm: true
                }, function () {
                    $.ajax({
                        url: site_url + "/deviation/remove_main_stationery",
                        method: "POST",
                        data: {
                            id: id,
                            name: name,
                            master_id: master_id,
                        },
                        success: function (data) {
                            if (data == "true") {
                                swal({
                                    title: "Success",
                                    text: 'Deleted Successfully.',
                                    type: "success"
                                }, function () {
                                    $(obj).remove();
                                });
                            } else {
                                swal({
                                    title: "Error",
                                    text: 'An Error while deleting record! Please try again later.',
                                    type: "success"
                                });
                            }
                        }
                    });
                });
            } else {
                $(this).closest('div.stationary_block').remove();
            }

        });
        $(document).on('click', ".remove_change_plan", function () {
            if ($(this).closest('.change_plan_block').find('.has_action_id').length) {
                var obj = $(this).closest('.change_plan_block');
                var id = $(this).closest('.change_plan_block').find('.has_action_id').val();
                var name = $(this).closest('.change_plan_block').find('.action_plan').val();
                var master_id = $('#deviation_master_id').val();
                swal({
                    title: "Delete Action Record",
                    text: "You want to able to revert this! do you want to continue?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes",
                    closeOnConfirm: true
                }, function () {
                    $.ajax({
                        url: site_url + "/deviation/remove_main_action",
                        method: "POST",
                        data: {
                            id: id,
                            name: name,
                            master_id: master_id,
                        },
                        success: function (data) {
                            if (data == "true") {
                                swal({
                                    title: "Success",
                                    text: 'Deleted Successfully.',
                                    type: "success"
                                }, function () {
                                    $(obj).remove();
                                });
                            } else {
                                swal({
                                    title: "Error",
                                    text: 'An Error while deleting record! Please try again later.',
                                    type: "success"
                                });
                            }
                        }
                    });
                });
            } else {
                $(this).closest('div.change_plan_block').remove();
            }

        });

        $(document).on('click', "#add_stationary", function () {


            $('div.stationary_main').append($("div.stationary_block:first").clone());
            var obj = $("div.stationary_block:last");

            obj.find('textarea').val('');
            obj.find('input:text').val('');
            obj.find('input:file').val('');
            obj.find('select').val('');
            obj.find('.document_id').val('0');

            obj.find('input:text').addClass('required');
            obj.find('textarea').addClass('required');
            obj.find('select').addClass('required');
            obj.find('.document_count').removeClass('required');
            obj.find('.document_id').removeClass('required');
            obj.find('.remove_stationary').removeClass('hidden');
            $('.has_stationary').val(1);

        });

        $(document).on('click', "#add_change_action", function () {


            $('div.main_change_plan').append($("div.change_plan_block:first").clone());
            var obj = $("div.change_plan_block:last");
            obj.find('textarea').val('');
            obj.find('input:text').val('');
            obj.find('input:file').val('');
            obj.find('select').val('');
            obj.find('.action_id').val('0');

            obj.find('input:text').addClass('required');
            obj.find('textarea').addClass('required');
            obj.find('select').addClass('required');
            obj.find('.verified_by').removeClass('required');
            obj.find('.action_id').removeClass('required');
            obj.find('.change_attachment_count').removeClass('required');
            obj.find('.verification_date').removeClass('required');
            obj.find('.action_verification_comment').removeClass('required');
            obj.find('.action_verification_comment').attr('readonly', 'readonly');
            obj.find('.remove_change_plan').removeClass('hidden');
            $('.has_actions').val(1);


        });

        $(document).on('click', ".cc_changes_rec", function () {
            var value = $(this).val();
            if ($(this).is(':checked')) {
                $("input[name='cc_changes[" + value + "]']").val(value);
            } else {
                $("input[name='cc_changes[" + value + "]']").val(0);
            }
        });

        $(document).on('click', ".reason_for_change", function () {
            if ($(this).val() == 3) {
                $('.other_change_reason').show();
                $('.other_change_reason').removeClass('hidden');

                $('.client_select').removeClass('hidden');
                $('.client_id').val('');
                $('.client_id').removeClass('required');
                $('.client_id').closest('.form-group').find('.is_error_label').remove()

                $('.has_stock_reference_no').val(0);
                $('.testing_ref_no').val('').removeClass('required');
                $('.product_name').val('').removeClass('required');
                $('.batch_no').val('').removeClass('required');
                $('.show_test').addClass('hidden');

            } else {
                if ($(this).val() == 1) {
                    $('.client_select').removeClass('hidden');
                    $('.client_id').addClass('required');

                    $('.has_stock_reference_no').val(1);
                    $('.testing_ref_no').val('').addClass('required');
                    $('.product_name').val('').addClass('required');
                    $('.batch_no').val('').addClass('required');
                    $('.show_test').removeClass('hidden');
                    $('.show_test').show();
                } else {
                    $('.client_select').removeClass('hidden');
                    $('.client_id').removeClass('required');
                    $('.client_id').closest('.form-group').find('.is_error_label').remove()
                    $('.client_id').val('');
                    $('.has_stock_reference_no').val(0);
                    $('.testing_ref_no').val('').removeClass('required');
                    $('.product_name').val('').removeClass('required');
                    $('.batch_no').val('').removeClass('required');
                    $('.show_test').addClass('hidden');
                }
                $('#other_change_reason').val('');
                $('.other_change_reason').hide();
                $('.other_change_reason').addClass('hidden');
            }
        });

        $(document).on('change', ".client_id", function () {
            $('#testing_ref_no').val('');
            $('#product_name').val('');
            $('#batch_no').val('');
            // $('#has_stock_reference_no').val(1);
            if ($('#has_stock_reference_no').val() == 1) {

                $('.client_id').addClass('required');
                $('#testing_ref_no').addClass('required');
                $('#product_name').addClass('required');
                $('#batch_no').addClass('required');
            }

        });
        $(document).on('change', ".has_stock_reference_no", function () {

            if ($(this).val() == 1) {
                $('.show_test').show();
                $('.show_test').removeClass('hidden');
                $('.client_select').removeClass('hidden');
                $('.client_id').addClass('required');
                $('#testing_ref_no').addClass('required');
                $('#product_name').addClass('required');
                $('#batch_no').addClass('required');
            } else {
                // $('.client_select').addClass('hidden');
                // $('.client_id').removeClass('required');

                $('.client_select').addClass('hidden');
                $('.client_id').addClass('hidden');
                $('.client_id').removeClass('required');
                $('.client_id').closest('.form-group').find('.is_error_label').remove();
                if ($('input[name="reason_for_change"]:checked').val() == 1) {

                    $('.client_id').addClass('required');
                } else {
                    $('.client_id').removeClass('required');
                }

                $('.show_test').hide();
                $('.show_test').addClass('hidden');
                $('#testing_ref_no').val('');
                $('#product_name').val('');
                $('#batch_no').val('');
                $('#testing_ref_no').removeClass('required');
                $('#product_name').removeClass('required');
                $('#batch_no').removeClass('required');
            }
        });
        var dateNow = new Date();
        $('.datepicker').each(function (i, obj) {

            $(obj).datetimepicker({
                format: "dd-M-yyyy",
                autoclose: true,
                todayHighlight: true,
                minView: 2,
                // startDate: new Date(),
                useCurrent: true,
            });

        });

        $('body').on('focus', ".datepicker", function () {

            $(this).datetimepicker({
                format: "dd-M-yyyy",
                autoclose: true,
                todayHighlight: true,
                minView: 2,
                startDate: new Date(),
                defaultDate: dateNow
            });
        });


        var search_test_url = site_url + "/deviation/get_test_search";
        var search_maintainence_list = site_url + "/oos_master/get_maintainence_search";
        $('#testing_ref_no').keyup(function () {
            var query = $(this).val();
            if (query != '') {
                $.ajax({
                    url: search_test_url,
                    method: "POST",
                    data: {
                        query: query,
                        client_id: $('#client_id').val(),
                    },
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
            var product_name = $('#product_name').val();
            if (product_name !== "") {
                product_name = product_name + "," + $(this).attr('data-product');
                product_name1 = product_name.split(',');
                var product_name2 = product_name1.slice(0, addy1.length);
                $('#product_name').val(product_name2);
            } else {
                $('#product_name').val($(this).attr('data-product'));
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

        var document_files_collection = [];
        for (var i = 0; i < 100; i++) {
            document_files_collection[i] = [];
        }
        $(document).on('change', '.document_files', function (e) {
            var file_count = 0;
            var file_collection = [];
            var files = e.target.files;
            $.each(files, function (i, file) {
                file_count++;
                file_collection.push(file);
            });
            $(this).closest('.stationary_block').find('.document_count').val(file_count);

        });

        var attachement_files_collection = [];
        for (var i = 0; i < 100; i++) {
            attachement_files_collection[i] = [];
        }
        $(document).on('change', '.change_attachment', function (e) {
            var file_count = 0;
            var file_collection = [];
            var files = e.target.files;
            $.each(files, function (i, file) {
                file_count++;
                file_collection.push(file);
            });
            $(this).closest('.change_plan_block').find('.change_attachment_count').val(file_count);

        });


        $(document).on('click', '#validate_deviation', function (e) {
            e.preventDefault();
            var has_error = false;

            if (is_in_review == 0 && is_old_reviewed == 0) {
                $('.reviewcomment').removeClass('required');
            }

            // console.log("Level 0..." + has_error)
            $('.required').each(function (i, obj) {
                if ($.trim($(obj).val()) == "") {
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                    $(obj).closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                    has_error = true;
                    // console.log("Level 1..." + has_error)
                    // console.log($(obj).attr('name'))
                } else {
                    // console.log($(obj).attr('name') + "--- value='" + $.trim($(obj).val()) + "'")
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                }
            });

            var textbox_data = CKEDITOR.instances.sys_po_act.getData();
            var textbox_data = textbox_data.replace(/&nbsp;/g, '');

            if ($.trim(textbox_data) === '') {
                $('#sys_po_act').closest('.form-group').find('.is_error_label').remove();
                $('#sys_po_act').closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                has_error = true;
                // console.log("Level 2..." + has_error)
            } else {
                $('#sys_po_act').closest('.form-group').find('.is_error_label').remove();
            }

            var textbox_data = CKEDITOR.instances.change_details.getData();
            var textbox_data = textbox_data.replace(/&nbsp;/g, '');
            if ($.trim(textbox_data) === '') {
                $('#change_details').closest('.form-group').find('.is_error_label').remove();
                $('#change_details').closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                has_error = true;
                // console.log("Level 3..." + has_error)
            } else {
                $('#change_details').closest('.form-group').find('.is_error_label').remove();
            }

            var textbox_data = CKEDITOR.instances.reason_for_change_details.getData();
            var textbox_data = textbox_data.replace(/&nbsp;/g, '');
            if ($.trim(textbox_data) === '') {
                $('#reason_for_change_details').closest('.form-group').find('.is_error_label').remove();
                $('#reason_for_change_details').closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                has_error = true;
                // console.log("Level 4..." + has_error)
            } else {
                $('#reason_for_change_details').closest('.form-group').find('.is_error_label').remove();
            }

            var check_reason_other = false;
            $('.reason_for_change').each(function (i, obj) {
                if ($(obj).is(':checked') && $(obj).val() == 3) {
                    check_reason_other = true;
                }
            });
            if (check_reason_other) {
                if ($.trim($('#other_change_reason').val()) == "") {
                    $('#other_change_reason').closest('.form-group').find('.is_error_label').remove();
                    $('#other_change_reason').closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                    has_error = true;
                    // console.log("Level 5..." + has_error)
                } else {
                    $('#other_change_reason').closest('.form-group').find('.is_error_label').remove();
                }
            }


            if (has_error) {

                $('html, body').animate({
                    scrollTop: ($("div.is_error_label:first").offset().top - 150)
                }, 2000);
                // $("div.is_error_label").eq(0).focus();
                return false;
            } else {

                var change_plan_block_dup = $('.show_change_plan').html();
                var stationary_block_dup = $('.show_stationary_block').html();
                var capa_block_dup = $('.show_capa_block').html();

                $('.hidden').each(function (i, obj) {
                    if ($(obj).hasClass('has_hidden')) {
                        // console.log("came here");
                        // console.log($(obj).attr('class'));
                        $(obj).removeClass('hidden');
                    } else {
                        $(obj).remove();
                    }
                });
                for (instance in CKEDITOR.instances) {
                    CKEDITOR.instances[instance].updateElement();
                }


                $('.loading').show();
                e.preventDefault();
                // $(':hidden').prop('disabled', true);
                var form = $('#update_deviation')[0];
                var formData = new FormData(form);

                $.ajax({
                    url: site_url + "/deviation/update_deviation",
                    type: 'POST',
                    data: formData,
                    cache: false,
                    processData: false,
                    contentType: false,
                    success: function (data) {
                        $('.show_change_plan').html(change_plan_block_dup);
                        $('.show_stationary_block').html(stationary_block_dup);
                        $('.show_capa_block').html(capa_block_dup);
                        $('.has_hidden').each(function (i, obj) {
                            $(obj).addClass('hidden');
                        });
                        $('.loading').hide();
                        data = $.parseJSON(data);
                        if (data.status == 'TRUE') {

                            $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                            $("html, body").animate({scrollTop: 0}, "slow");
                            setTimeout(function () {
                                window.location = site_url + '/deviation/edit_deviation/' + data.change_master_id;
                            }, 1500);
                        } else {
                            $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving Deviation Please try again later.</h4></div>");
                        }
                    }
                });
            }

        });


        $('#send_for_review').click(function (e) {
            e.preventDefault();
            var has_error = false;

            $('.reviewcomment').addClass('required');
            if (is_in_review == 0 && is_old_reviewed == 0) {
                $('.reviewcomment').removeClass('required');
            }
            $('.required').each(function (i, obj) {
                if ($.trim($(obj).val()) == "") {
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                    $(obj).closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                    has_error = true;
                    // console.log("Level 1..." + has_error)
                    // console.log($(obj).attr('name'))
                } else {
                    // console.log($(obj).attr('name') + "--- value='" + $.trim($(obj).val()) + "'")
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                }
            });

            if (has_error) {
                $('html, body').animate({
                    scrollTop: ($("div.is_error_label:first").offset().top - 150)
                }, 2000);
                // $("div.is_error_label").eq(0).focus();
                return false;
            }

            var id = $('#deviation_master_id').val();
            var review = $.trim($('#reviewcomment').val());
            // if (review != '') {
            $.ajax({
                type: 'POST',
                url: site_url + "/deviation/send_for_review",
                data: {
                    'id': id,
                    'deviation_ref_no': $('#deviation_ref_no').val(),
                    'review': review
                },
                success: function (data) {
                    swal({
                        title: "Success",
                        text: 'Request sent for review successfully.',
                        type: "success"
                    }, function () {
                        window.location = site_url + '/deviation';
                    });
                }
            });
            // } else {
            //     $('.err_msg').show();
            // }
        });

        if (is_in_review == 1) {
            CKEDITOR.on('instanceReady', function () {
                $.each(CKEDITOR.instances, function (instance) {
                    CKEDITOR.instances[instance].setReadOnly(true);
                });
            });

            $('.datepicker').attr('disabled', 'disabled')
            $('select').attr('disabled', 'disabled')
            $('input').attr('disabled', 'disabled')
            $('textarea').attr('disabled', 'disabled')
            $('#validate_deviation').remove()
            $('#send_for_review').remove();
            $('.reviewcomment').removeAttr('disabled');
        }

        if (is_in_approval == 1) {
            CKEDITOR.on('instanceReady', function () {
                $.each(CKEDITOR.instances, function (instance) {
                    CKEDITOR.instances[instance].setReadOnly(true);
                });
            });

            $('.datepicker').attr('disabled', 'disabled')
            $('select').attr('disabled', 'disabled')
            $('input').attr('disabled', 'disabled')
            $('textarea').attr('disabled', 'disabled')
            $('#validate_deviation').remove()
            $('#send_for_review').remove();
            $('.reviewcomment').removeAttr('disabled');
        }
        if (is_approved == 1) {
            CKEDITOR.on('instanceReady', function () {
                $.each(CKEDITOR.instances, function (instance) {
                    CKEDITOR.instances[instance].setReadOnly(true);
                });
            });

            $('.datepicker').attr('disabled', 'disabled')
            $('select').attr('disabled', 'disabled')
            $('input').attr('disabled', 'disabled')
            $('textarea').attr('disabled', 'disabled')
            $('#validate_deviation').remove()
            $('#send_for_review').remove();
            $('.reviewcomment').removeAttr('disabled');

            $('.not_disabled').removeAttr('disabled');
        }

        if (change_decision == 1 && is_decision_taken == 1 && is_closed == 0) {
            $('.not_disabled_close').removeAttr('disabled');
            $('.not_disabled_close').removeAttr('readonly');
            $('.not_disabled_verification').removeAttr('disabled');
            $('.not_disabled_verification').removeAttr('readonly');

            $('.not_disable_approve').removeAttr('disabled');
            $('.not_disable_approve').removeAttr('readonly');
            $('.not_disabled_date').removeAttr('disabled');
        }

        if (is_in_close == 1) {

            <?php  if ($permissions->close_doc === '1' || $this->session->userdata('is_sys_admin') === '1'
        || $this->session->userdata('group_name') === 'Administration') {
            ?>
            $('.save_close_decision_inputs input').removeAttr('disabled');
            $('.save_close_decision_inputs textarea').removeAttr('disabled');

            $('.not_disabled_close').attr('disabled', 'disabled');
            $('.not_disabled_close').attr('readonly');
            $('.not_disabled_verification').attr('disabled', 'disabled');
            $('.not_disabled_verification').attr('readonly');
            <?php } ?>

        }


        $('#send_it_back').click(function (e) {
            e.preventDefault();
            var has_error = false;

            // if(is_in_review == 0 && is_old_reviewed == 0){

            $('.reviewcomment').addClass('required');
            // }
            $('.required').each(function (i, obj) {
                if ($.trim($(obj).val()) == "") {
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                    $(obj).closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                    has_error = true;
                    // console.log("Level 1..." + has_error)
                    // console.log($(obj).attr('name'))
                } else {
                    // console.log($(obj).attr('name') + "--- value='" + $.trim($(obj).val()) + "'")
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                }
            });

            if (has_error) {
                $('html, body').animate({
                    scrollTop: ($("div.is_error_label:first").offset().top - 150)
                }, 2000);
                // $("div.is_error_label").eq(0).focus();
                return false;
            }

            var id = $('#deviation_master_id').val();
            var review = $.trim($('#reviewcomment').val());
            // if (review != '') {
            $.ajax({
                type: 'POST',
                url: site_url + "/Deviation/send_it_back",
                data: {
                    'id': id,
                    'deviation_ref_no': $('#deviation_ref_no').val(),
                    'review': review
                },
                success: function (data) {

                    swal({
                        title: "Success",
                        text: 'Request sent for review successfully.',
                        type: "success"
                    }, function () {
                        window.location = site_url + '/deviation';
                    });
                }
            });
            // } else {
            //     $('.err_msg').show();
            // }
        });
        $('#send_for_approval').click(function (e) {
            e.preventDefault();
            var has_error = false;

            if (is_in_review == 0 && is_old_reviewed == 1) {
                $('.reviewcomment').addClass('required');
            }
            $('.required').each(function (i, obj) {
                if ($.trim($(obj).val()) == "") {
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                    $(obj).closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                    has_error = true;
                    // console.log("Level 1..." + has_error)
                    // console.log($(obj).attr('name'))
                } else {
                    // console.log($(obj).attr('name') + "--- value='" + $.trim($(obj).val()) + "'")
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                }
            });

            if (has_error) {
                $('html, body').animate({
                    scrollTop: ($("div.is_error_label:first").offset().top - 150)
                }, 2000);
                // $("div.is_error_label").eq(0).focus();
                return false;
            }

            var id = $('#deviation_master_id').val();
            var review = $.trim($('#reviewcomment').val());
            // if (review != '') {
            $.ajax({
                type: 'POST',
                url: site_url + "/deviation/send_for_approval",
                data: {
                    'id': id,
                    'deviation_ref_no': $('#deviation_ref_no').val(),
                    'review': review
                },
                success: function (data) {

                    swal({
                        title: "Success",
                        text: 'Request sent for review successfully.',
                        type: "success"
                    }, function () {
                        window.location = site_url + '/deviation';
                    });
                }
            });
            // } else {
            //     $('.err_msg').show();
            // }
        });
        $('#approve_record').click(function (e) {
            e.preventDefault();
            var has_error = false;

            if (is_in_review == 0 && is_old_reviewed == 1) {
                $('.reviewcomment').addClass('required');
            }
            $('.required').each(function (i, obj) {
                if ($.trim($(obj).val()) == "") {
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                    $(obj).closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                    has_error = true;
                    // console.log("Level 1..." + has_error)
                    // console.log($(obj).attr('name'))
                } else {
                    // console.log($(obj).attr('name') + "--- value='" + $.trim($(obj).val()) + "'")
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                }
            });

            if (has_error) {
                $('html, body').animate({
                    scrollTop: ($("div.is_error_label:first").offset().top - 150)
                }, 2000);
                // $("div.is_error_label").eq(0).focus();
                return false;
            }

            var id = $('#deviation_master_id').val();
            var review = $.trim($('#reviewcomment').val());
            // if (review != '') {
            $.ajax({
                type: 'POST',
                url: site_url + "/deviation/approve_deviation",
                data: {
                    'id': id,
                    'deviation_ref_no': $('#deviation_ref_no').val(),
                    'review': review
                },
                success: function (data) {

                    swal({
                        title: "Success",
                        text: 'Request sent for review successfully.',
                        type: "success"
                    }, function () {
                        window.location = site_url + '/deviation';
                    });
                }
            });
            // } else {
            //     $('.err_msg').show();
            // }
        });


        $(document).on('click', ".cust_notification_req", function () {
            if ($(this).val() == 1) {
                $('.cust_notification_date_show').show();
                $('.cust_notification_date_show').removeClass('hidden');
            } else {
                $('.cust_notification_date_show').hide();
                $('.cust_notification_date_show').addClass('hidden');
            }
        });
        $(document).on('click', ".cust_approval_req", function () {
            if ($(this).val() == 1) {
                $('.cust_approval_date_show').show();
                $('.cust_approval_date_show').removeClass('hidden');
            } else {
                $('.cust_approval_date_show').hide();
                $('.cust_approval_date_show').addClass('hidden');
            }
        });
        $(document).on('click', ".change_decision", function () {
            if ($(this).val() == 1) {
                $('.show_final_decision').show();
                $('.show_final_decision').removeClass('hidden');

                $('.show_cust_notification').show();
                $('.show_cust_notification').removeClass('hidden');

                $('.show_cust_approval').show();
                $('.show_cust_approval').removeClass('hidden');

            } else {

                $('.show_final_decision').hide();
                $('.show_final_decision').addClass('hidden');

                $('.show_cust_notification').hide();
                $('.show_cust_notification').addClass('hidden');

                $('.show_cust_approval').hide();
                $('.show_cust_approval').addClass('hidden');
            }
        });
        $('#save_change_decision').click(function (e) {
            e.preventDefault();
            var has_error = false;

            if (is_in_review == 0 && is_old_reviewed == 1) {
                $('.reviewcomment').addClass('required');
            }
            $('.save_change_decision_inputs input').each(function (i, obj) {
                if ($(this).attr('type') != "file") {
                    if ($.trim($(obj).val()) == "") {
                        $(obj).closest('.form-group').find('.is_error_label').remove();
                        $(obj).closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                        has_error = true;
                        // console.log("Level 1..." + has_error)
                        // console.log($(obj).attr('name'))
                    } else {
                        // console.log($(obj).attr('name') + "--- value='" + $.trim($(obj).val()) + "'")
                        $(obj).closest('.form-group').find('.is_error_label').remove();
                    }
                }
            });
            $('.save_change_decision_inputs textarea').each(function (i, obj) {
                if ($.trim($(obj).val()) == "") {
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                    $(obj).closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                    has_error = true;
                    // console.log("Level 1..." + has_error)
                    // console.log($(obj).attr('name'))
                } else {
                    // console.log($(obj).attr('name') + "--- value='" + $.trim($(obj).val()) + "'")
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                }
            });

            if (has_error) {
                $('html, body').animate({
                    scrollTop: ($("div.is_error_label:first").offset().top - 150)
                }, 2000);
                // $("div.is_error_label").eq(0).focus();
                return false;
            }

            var id = $('#deviation_master_id').val();
            var approval_comment = $.trim($('#approval_comment').val());
            var change_decision = $('input[name="change_decision"]:checked').val();
            var final_classification_type = 0;
            if (change_decision == 1) {
                final_classification_type = $('input[name="final_classification_type"]:checked').val();
            }
            var cust_notification_req = 0;
            var cust_notification_date = "0000-00-00";
            if (change_decision == 1) {
                cust_notification_req = $('input[name="cust_notification_req"]:checked').val();
            }
            if (cust_notification_req == 1) {
                cust_notification_date = $('#cust_notification_date').val();
            }

            var cust_approval_req = 0;
            var cust_approval_date = "0000-00-00";
            if (change_decision == 1) {
                cust_approval_req = $('input[name="cust_approval_req"]:checked').val();
            }
            if (cust_approval_req == 1) {
                cust_approval_date = $('#cust_approval_date').val();
            }

            // console.log("decision.." + change_decision);
            // console.log("reveiw.." + approval_comment);
            // console.log("clasificaion.." + final_classification_type);
            // console.log("cust noti.." + cust_notification_req);
            // console.log("cust noti date.." + cust_notification_date);
            // console.log("cust approval .." + cust_approval_req);
            // console.log("cust approval date.." + cust_approval_date);
            // // return;


            var data = new FormData();
            var cust_notofication_files_count = 0;
            var cust_approval_files_count = 0;
            jQuery.each($(this).closest('.save_change_decision_inputs').find('.cust_notofication_files')[0].files, function (i, file) {
                data.append('cust_notofication_files[' + i + ']', file);
                cust_notofication_files_count++;
            });
            jQuery.each($(this).closest('.save_change_decision_inputs').find('.cust_approval_files')[0].files, function (i, file) {
                data.append('cust_approval_files[' + i + ']', file);
                cust_approval_files_count++;
            });

            data.append('id', id);
            data.append('deviation_ref_no', $('#deviation_ref_no').val());
            data.append('change_decision', change_decision);
            data.append('approval_comment', approval_comment);
            data.append('final_classification_type', final_classification_type);
            data.append('cust_notification_req', cust_notification_req);
            data.append('cust_notification_date', cust_notification_date);
            data.append('cust_notofication_files_count', cust_notofication_files_count);
            data.append('cust_approval_req', cust_approval_req);
            data.append('cust_approval_date', cust_approval_date);
            data.append('cust_approval_files_count', cust_approval_files_count);
            data.append('review', approval_comment);

            // if (review != '') {
            $.ajax({
                type: 'POST',
                url: site_url + "/deviation/save_approval_status",
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                /*data: {
                    'id': id,
                    'deviation_ref_no': $('#deviation_ref_no').val(),
                    'change_decision': change_decision,
                    'approval_comment': approval_comment,
                    'final_classification_type': final_classification_type,
                    'cust_notification_req': cust_notification_req,
                    'cust_notification_date': cust_notification_date,
                    'cust_approval_req': cust_approval_req,
                    'cust_approval_date': cust_approval_date,
                },*/
                success: function (data) {

                    swal({
                        title: "Success",
                        text: 'Approval saved successfully.',
                        type: "success"
                    }, function () {
                        window.location = site_url + '/deviation';
                    });
                }
            });
            // } else {
            //     $('.err_msg').show();
            // }
        });

        $(document).on('click', ".extend_action_date", function (e) {
            e.preventDefault();
            var obj = $(this).closest('.change_plan_block');
            var plan = $(obj).closest('.action_plan').val();
            var textObj = $(obj).find('.action_verification_comment');
            var text = $(obj).find('.action_verification_comment').val();

            var action_id = $(obj).find('.has_action_id').val();
            var files = $(obj).find('.change_attachment');

            if ($.trim(text) == "") {

                $(textObj).closest('.form-group').find('.is_error_label').remove();
                $(textObj).closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                return false;
            } else {
                // console.log($(obj).attr('name') + "--- value='" + $.trim($(obj).val()) + "'")
                $(textObj).closest('.form-group').find('.is_error_label').remove();
            }

            var data = new FormData();
            jQuery.each(jQuery(files)[0].files, function (i, file) {
                data.append('change_attachment[' + i + ']', file);
            });
            data.append('action_id', action_id);
            data.append('text', text);
            data.append('plan', plan);
            data.append('deviation_ref_no', $('#deviation_ref_no').val());
            data.append('change_master_id', $('#deviation_master_id').val());
            jQuery.ajax({
                url: site_url + "/deviation/extend_action_date",
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST', // For jQuery < 1.9
                success: function (data) {
                    data = $.parseJSON(data);
                    console.log(data);
                    if (data.status == 'TRUE') {

                        $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                        $("html, body").animate({scrollTop: 0}, "slow");
                        setTimeout(function () {
                            window.location = site_url + '/deviation/edit_deviation/' + data.change_master_id;
                        }, 1500);
                    } else {
                        $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving Deviation Control Please try again later.</h4></div>");
                    }
                }
            });

        });
        $(document).on('click', ".approve_extension", function (e) {
            e.preventDefault();
            e.preventDefault();
            var obj = $(this).closest('.change_plan_block');
            var textObj = $(obj).find('.action_verification_comment');
            var text = $(obj).find('.action_verification_comment').val();
            var plan = $(this).closest('.action_plan').val();

            var action_id = $(obj).find('.has_action_id').val();
            var approve_date = $(obj).find('.extended_date').val();

            var data = new FormData();
            data.append('action_id', action_id);
            data.append('change_master_id', $('#deviation_master_id').val());
            data.append('approve_date', approve_date);
            data.append('text', text);
            data.append('plan', plan);
            data.append('deviation_ref_no', $('#deviation_ref_no').val());

            jQuery.ajax({
                url: site_url + "/deviation/approve_extension",
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST', // For jQuery < 1.9
                success: function (data) {
                    data = $.parseJSON(data);
                    console.log(data);
                    if (data.status == 'TRUE') {

                        $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                        $("html, body").animate({scrollTop: 0}, "slow");
                        setTimeout(function () {
                            window.location = site_url + '/deviation/edit_deviation/' + data.change_master_id;
                        }, 1500);
                    } else {
                        $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving Deviation Please try again later.</h4></div>");
                    }
                }
            });
        })

        $(document).on('click', ".close_change_action", function (e) {
            e.preventDefault();
            var obj = $(this).closest('.change_plan_block');
            var textObj = $(obj).find('.action_verification_comment');
            var plan = $(obj).closest('.action_plan').val();
            var text = $(obj).find('.action_verification_comment').val();
            var action_id = $(obj).find('.has_action_id').val();
            var files = $(obj).find('.change_attachment');
            if ($.trim(text) == "") {

                $(textObj).closest('.form-group').find('.is_error_label').remove();
                $(textObj).closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                return false;
            } else {
                // console.log($(obj).attr('name') + "--- value='" + $.trim($(obj).val()) + "'")
                $(textObj).closest('.form-group').find('.is_error_label').remove();
            }

            var data = new FormData();
            jQuery.each(jQuery(files)[0].files, function (i, file) {
                data.append('change_attachment[' + i + ']', file);
            });
            data.append('action_id', action_id);
            data.append('text', text);
            data.append('plan', plan);
            data.append('deviation_ref_no', $('#deviation_ref_no').val());
            data.append('change_master_id', $('#deviation_master_id').val());
            jQuery.ajax({
                url: site_url + "/deviation/close_change_action",
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST', // For jQuery < 1.9
                success: function (data) {
                    data = $.parseJSON(data);
                    console.log(data);
                    if (data.status == 'TRUE') {

                        $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                        $("html, body").animate({scrollTop: 0}, "slow");
                        setTimeout(function () {
                            window.location = site_url + '/deviation/edit_deviation/' + data.change_master_id;
                        }, 1500);
                    } else {
                        $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving Deviation Control Please try again later.</h4></div>");
                    }
                }
            });
        });


        $(document).on('click', ".close_effective_review_required", function () {
            if ($(this).val() == 1) {
                $('.close_effective_review_date_show').show();
                $('.close_effective_review_date_show').removeClass('hidden');
            } else {
                $('.close_effective_review_date_show').hide();
                $('.close_effective_review_date_show').addClass('hidden');
            }
        });
        $(document).on('click', "#send_for_closing", function () {
            var id = $('#deviation_master_id').val();

            $.ajax({
                type: 'POST',
                url: site_url + "/deviation/send_for_closing",
                data: {
                    'id': id,
                    'deviation_ref_no': $('#deviation_ref_no').val(),
                },
                success: function (data) {
                    swal({
                        title: "Success",
                        text: 'Sent for closing successfully.',
                        type: "success"
                    }, function () {
                        window.location = site_url + '/deviation';
                    });
                }
            });
        });
        $(document).on('click', "#close_deviation", function () {
            var close_comment = $('#close_comment').val();
            var textObj = $('#close_comment');
            if ($.trim(close_comment) == "") {

                $(textObj).closest('.form-group').find('.is_error_label').remove();
                $(textObj).closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                return false;
            } else {
                // console.log($(obj).attr('name') + "--- value='" + $.trim($(obj).val()) + "'")
                $(textObj).closest('.form-group').find('.is_error_label').remove();
            }


            var id = $('#deviation_master_id').val();
            var deviation_ref_no = $('#deviation_ref_no').val();
            var close_action_complete = $('input[name="close_action_complete"]:checked').val();
            var close_additional_action = $('input[name="close_additional_action"]:checked').val();
            var close_extension = $('input[name="close_extension"]:checked').val();
            var close_effective_review_required = $('input[name="close_effective_review_required"]:checked').val();
            var close_effective_review_date = $('.close_effective_review_date').val();

            $.ajax({
                type: 'POST',
                url: site_url + "/deviation/close_deviation",
                data: {
                    'id': id,
                    'deviation_ref_no': $('#deviation_ref_no').val(),
                    'close_comment': close_comment,
                    'close_action_complete': close_action_complete,
                    'close_additional_action': close_additional_action,
                    'close_extension': close_extension,
                    'close_effective_review_required': close_effective_review_required,
                    'close_effective_review_date': close_effective_review_date,
                },
                success: function (data) {
                    swal({
                        title: "Success",
                        text: 'Closed successfully.',
                        type: "success"
                    }, function () {
                        window.location = site_url + '/deviation';
                    });
                }
            });
        });


    })
    ;
</script>