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
?>
?>
<div class="loading">Loading&#8230;</div>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Add Deviation
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form name="add_deviation" id="add_deviation" method="post">
                    <div class="row">
                        <div class="col-md-12">
                            <legend>1. Title & Description of Deviation</legend>
                            <div class="form-group">
                                <label for="deviation_title" class="control-label">Title of Deviation</label>
                                <input id="deviation_title" name="deviation_title"
                                       placeholder="Title for the deviation (1 sentence high level description of what the deviation request is for)"
                                       type="text" class="form-control required" value="">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="deviation_ref_no">Ref No.<span style="color:#bd2121;">(Tentative, May change upon save.)</span></label>
                                <input id="deviation_ref_no" name="deviation_ref_no"
                                       placeholder="Ref. No:"
                                       type="text" class="form-control required" value="<?php echo $ref_no; ?>"
                                       readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="classification_type" class="control-label">Initial determination of Deviation classification</label>
                                <div>
                                    <label class="checkbox-inline">
                                        <input type="radio" name="classification_type" value="1">
                                        Critical
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="radio" name="classification_type" value="2" >
                                        Major
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="radio" name="classification_type" value="3" checked>
                                        Minor
                                    </label>



                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">

                                <label for="deviation_init_date">Deviation Date</label>
                                <input type="text" name="deviation_init_date" class="form-control deviation_init_date required"   id="deviation_init_date" readonly="" value=""/>

                            </div>

                        </div>
                        <div class="col-md-6 hidden">
                            <div class="form-group">
                                <label for="reason_for_change" class="control-label">Reason for Change</label>
                                <div>
                                    <label class="checkbox-inline">
                                        <input type="radio" name="reason_for_change" class="reason_for_change"
                                               value="1">
                                        Client Request
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="radio" name="reason_for_change" class="reason_for_change"
                                               value="2" checked>
                                        Performance Improvement
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="radio" name="reason_for_change" class="reason_for_change"
                                               value="3">
                                        Other
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group hidden other_change_reason has_hidden">
                                <label for="other_change_reason" class="control-label">Other Deviation Reason</label>
                                <input id="other_change_reason" name="other_change_reason"
                                       placeholder="Reason for Other Change"
                                       type="text"
                                       class="form-control" value="">
                            </div>
                        </div>
                        <div class="col-md-6 hidden">
                            <div class="form-group">
                                <label for="initial_date" class="control-label">Deviation Initiation Date</label>
                                <input id="initial_date" name="initial_date" placeholder="Initial Date" type="text"

                                       class="form-control datepicker required" readonly
                                       value="<?php echo date("d-M-Y"); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="department" class="control-label">Initiator Department</label>


                                <select id="department" name="department" aria-describedby="departmentHelpBlock"

                                        class="select form-control required">
                                    <option value="">Select Department</option>
                                    <?php
                                    foreach ($departments as $department) {
                                        echo "<option value='" . $department->id . "'>" . $department->name . "</option>";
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
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="implementation_target_date" class="control-label">Target Completion Date</label>
                                <input id="implementation_target_date" name="implementation_target_date"
                                       placeholder="Target Completion Date" type="text"
                                       class="form-control datepicker required"
                                       readonly
                                >
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="has_stock_reference_no" class="control-label">Client Existing Products Affected?</label>
                                <select id="has_stock_reference_no" name="has_stock_reference_no"
                                        class="select form-control has_stock_reference_no required"
                                >
                                    <option value="0">No</option>
                                    <option value="1" selected>Yes</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12 client_select has_hidden">
                            <div class="form-group">
                                <label for="Client">Client</label>
                                <select name="client_id" class="form-control required client_id" id="client_id">
                                    <option value="">Select Client</option>
                                    <?php
                                    foreach ($clients as $c) {

                                        $selected = '';

                                        echo '<option value = ' . $c->id . $selected . ' > ' . $c->client_code . ' </option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <br>
                        </div>
                        <div class="col-md-12  show_test has_hidden">
                            <div class="form-group">
                                <div class="input text">
                                    <label for="testing_ref_no">SLL Reference No.</label>
                                    <input type="text" name="testing_ref_no"
                                           class="form-control testing_ref_no required autocompletetext"
                                           id="testing_ref_no"
                                           value=""/>
                                    <div id="testList"></div>
                                </div>
                            </div>


                        </div>
                        <div class="col-md-12  show_test has_hidden">
                            <div class="form-group">
                                <div class="input text">
                                    <label for="product_name">Product Name</label>
                                    <input type="text" name="product_name" class="form-control product_name required"
                                           id="product_name" readonly="" value=""/>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12  show_test has_hidden">
                            <div class="form-group">
                                <div class="input text">
                                    <label for="batch_no">Batch No.</label>
                                    <input type="text" name="batch_no" class="form-control batch_no required"
                                           id="batch_no"
                                           readonly="" value=""/>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12  has_hidden">
                            <div class="form-group">
                                <div class="input text">
                                    <label for="maintainence_ref_no">Equipment Affected</label>
                                    <input type="text" name="maintainence_ref_no" class="form-control maintainence_ref_no autocompletetext"   id="maintainence_ref_no"  value=""/>
                                    <div id="maintainenceList"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12  has_hidden">
                            <div class="form-group">
                                <div class="input text">
                                    <label for="equipment_details">Equipment Details</label>
                                    <input type="text" name="equipment_details" class="form-control equipment_details"   id="equipment_details" readonly="" value=""/>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="sys_po_act" class="control-label">Systems/Processes/Activities</label>
                                <?php echo $this->ckeditor->editor("sys_po_act", ""); ?>

                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="change_details" class="control-label">
                                    Detailed Description of Deviation
                                </label>
                                <?php echo $this->ckeditor->editor("change_details", ""); ?>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="has_history" class="control-label">
                                    Has Historical check performed?</label>
                                <?php echo $this->ckeditor->editor("has_history", ""); ?>

                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="reason_for_change_details" class="control-label">
                                    Details of Investigation</label>
                                <?php echo $this->ckeditor->editor("reason_for_change_details", ""); ?>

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
                                foreach ($impact_changes_master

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
                                        $childs = $this->Deviation_model->get_add_impact_of_changes_child($change->id);
                                        foreach ($childs as $child_index => $child) {
                                            if ($firstChild == 0) {
                                                $firstChild = $change->id;
                                            }
                                            $has_child = "";
                                            if ($child->has_date == 1) {
                                                $has_child = "has-date";
                                            }
                                            ?>

                                            <input type="checkbox" name="cc_changes_<?php echo $child->id; ?>"
                                                   class="cc_changes_rec"
                                                   value="<?php echo $child->id; ?>"/>
                                            <?php echo $child->child_change_type;
                                            if ($child->has_date == 1) {
                                                $last_column .= '<label for="cc_date">' . $child->child_change_type . ' Implementation Date: </label>';
                                                $last_column .= "<input name='cc_date_" . $child->id . "' class='form-control datepicker' /> <br />";
                                            }
                                            ?>
                                            <input type="text" style="display: none"
                                                   name="cc_changes[<?php echo $child->id; ?>]"
                                                   value="0"/>
                                            <input type="text" style="display: none"
                                                   name="cc_changes_master[<?php echo $child->id; ?>]"
                                                   value="<?php echo $change->id; ?>"/>
                                            <br/>
                                        <?php } ?>
                                    </div>
                                    <?php if ($child->has_date == 0) { ?>
                                    <div class="col-md-8">
                                        <?php } else { ?>
                                        <div class="col-md-4">
                                            <?php } ?>
                                            <div class="form-group">
                                             <textarea name="other[<?php echo $firstChild; ?>-other]" cols="40" rows="5"
                                                       style="width: 100%;"
                                                       class="form-control comment required"
                                                       aria-describedby="otherHelpBlock"></textarea>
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
                            <div class="col-md-12">
                                <div class="form-group hidden has_hidden">
                                    <label for="has_stationary" class="control-label">Has Stationary?</label>
                                    <select id="has_stationary" name="has_stationary"
                                            class="select form-control has_stationary required"
                                    >
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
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
                                            <input type="text" style="display: none" name="document_count[]" value="0"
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
                                <div class="form-group hidden has_hidden">
                                    <label for="has_actions" class="control-label">Has Immediate Action Plan?</label>
                                    <select id="has_actions" name="has_actions"
                                            class="select form-control has_actions required"
                                    >
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                            </div>
                            <div class="show_change_plan">
                                <div class="change_plan_block_dup hidden" style="min-height: 200px;">
                                    <div class="change_plan_block">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="action_plan" class="control-label">Action Plan</label>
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
                                                          class="form-control action_verification_comment " readonly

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
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="due_date" class="control-label">Action Due Date</label>
                                                <input name="due_date[]" placeholder="Action Due Date" type="text"
                                                       class="form-control datepicker due_date " readonly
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
                                                    foreach ($users as $u) {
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

                            </div>

                            <div class="col-md-12" style="float: right;text-align: right;">
                                <input type="button" id="add_change_action" value="Add Action"
                                       class="btn btn-success add_change_action">
                            </div>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <legend>5. Proposed Preventative Action Plan details</legend>
                        </div>
                        <div class="show_capa_block">
                            <div class="capa_block_dup hidden" style="min-height: 200px;">
                                <div class="capa_block" style="min-height: 200px;">
                                    <div class="col-md-12">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="capa_action" class="control-label">Action</label>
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
                                                <input type="text" class="form-control datepicker closure_date"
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

                            </div>

                            <div class="col-md-12" style="text-align: right">
                                <input type="text" style="display: none" value="0" id="has_capa" name="has_capa">
                                <input type="button" value="ADD CAPA" id="add_capa"
                                       class="btn btn-success add_capa"/>
                            </div>
                        </div>


                    </div>


                    <div class="row" style="display: none;">
                        <div class="col-md-12">
                            <legend>5. Approval Signatures</legend>
                        </div>
                        <div class="col-md-12">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="change_initiator" class="control-label">Deviation initiator</label>
                                    <select id="change_initiator" name="change_initiator"
                                            class="select form-control"
                                            readonly>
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
                                    <label for="initial_date" class="control-label">Deviation Initiation Date</label>
                                    <input id="initial_date_on" name="initial_date_on" placeholder="Initial Date"
                                           type="text"
                                           class="form-control datepicker required" readonly
                                           value="<?php echo date("d-M-Y"); ?>">
                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="left show_submit" style="display: inline;">
                        <a href="<?php echo site_url(); ?>/deviation" class="btn btn-primary">Back</a>
                        <button class="btn btn-success" type="button" id="validate_deviation">Submit</button>
                    </div>

                </form>
            </div>
        </div>
    </section><!-- /.content -->
</div><!-- /.box -->


<script type="text/javascript">
    $(document).ready(function () {

        CKEDITOR.on('instanceReady', function () {
            $.each(CKEDITOR.instances, function (instance) {
                CKEDITOR.instances[instance].document.on("keyup", CK_jQ);
                CKEDITOR.instances[instance].document.on("paste", CK_jQ);
                CKEDITOR.instances[instance].document.on("keypress", CK_jQ);
                CKEDITOR.instances[instance].document.on("blur", CK_jQ);
                CKEDITOR.instances[instance].document.on("change", CK_jQ);
            });
        });


        $('.deviation_init_date').datetimepicker({
            format: "dd-M-yyyy - hh:ii",
            autoclose: true,
            minuteStep: 1,
            todayHighlight: true,
        });
        function CK_jQ() {
            for (instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }
        }

        $(document).on('click', "#remove_stationary", function () {
            $(this).closest('div.stationary_block').remove();
        });
        $(document).on('click', "#add_stationary", function () {


            $('div.stationary_main').append($("div.stationary_block:last").clone());
            var obj = $("div.stationary_block:last");

            obj.find('textarea').val('');
            obj.find('input:text').val('');
            obj.find('input:file').val('');
            obj.find('select').val('');

            obj.find('input:text').addClass('required');
            obj.find('textarea').addClass('required');
            obj.find('select').addClass('required');
            obj.find('.document_count').removeClass('required');
            obj.find('.remove_stationary').removeClass('hidden');
            $('.has_stationary').val(1);

        })


        $(document).on('click', "#remove_change_plan", function () {
            $(this).closest('div.change_plan_block').remove();

        });


        $(document).on('click', "#add_change_action", function () {


            $('div.main_change_plan').append($("div.change_plan_block:last").clone());
            var obj = $("div.change_plan_block:last");

            obj.find('textarea').val('');
            obj.find('input:text').val('');
            obj.find('input:file').val('');
            obj.find('select').val('');

            obj.find('input:text').addClass('required');
            obj.find('textarea').addClass('required');
            obj.find('select').addClass('required');
            obj.find('.verified_by').removeClass('required');
            obj.find('.change_attachment_count').removeClass('required');
            obj.find('.verification_date').removeClass('required');
            obj.find('.action_verification_comment').removeClass('required');
            obj.find('.remove_stationary').removeClass('hidden');
            $('.has_actions').val(1);

        })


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
            $(this).closest('div.capa_block').remove();
            if ($("div.main_capa_plan .capa_block").length == 0) {
                $('#has_capa').val(0);

            }

        });
        $(document).on('click', "#add_capa", function () {


            $('div.main_capa_plan').append($("div.capa_block:last").clone());
            var obj = $("div.capa_block:last");

            obj.find('textarea').val('');
            obj.find('input:text').val('');
            obj.find('input:file').val('');
            obj.find('select').val('');

            obj.find('input:text').addClass('required');
            obj.find('textarea').addClass('required');
            obj.find('select').addClass('required');
            obj.find('.capa_files_count').removeClass('required');

            $('#has_capa').val(1);
        })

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
                startDate: new Date(),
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


        var search_test_url = site_url + "/Deviation/get_test_search";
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
            if (query != '')
            {
                $.ajax({
                    url: search_maintainence_list,
                    method: "POST",
                    data: {query: query},
                    success: function (data)
                    {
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
            $('.required').each(function (i, obj) {
                if ($.trim($(obj).val()) == "") {
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                    $(obj).closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                    has_error = true;
                } else {
                    $(obj).closest('.form-group').find('.is_error_label').remove();
                }
            });

            var textbox_data = CKEDITOR.instances.sys_po_act.getData();
            var textbox_data = textbox_data.replace(/&nbsp;/g, '');

            if ($.trim(textbox_data) === '') {
                $('#sys_po_act').closest('.form-group').find('.is_error_label').remove();
                $('#sys_po_act').closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                has_error = true;
            } else {
                $('#sys_po_act').closest('.form-group').find('.is_error_label').remove();
            }

            var textbox_data = CKEDITOR.instances.change_details.getData();
            var textbox_data = textbox_data.replace(/&nbsp;/g, '');
            if ($.trim(textbox_data) === '') {
                $('#change_details').closest('.form-group').find('.is_error_label').remove();
                $('#change_details').closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                has_error = true;
            } else {
                $('#change_details').closest('.form-group').find('.is_error_label').remove();
            }

            var textbox_data = CKEDITOR.instances.reason_for_change_details.getData();
            var textbox_data = textbox_data.replace(/&nbsp;/g, '');
            if ($.trim(textbox_data) === '') {
                $('#reason_for_change_details').closest('.form-group').find('.is_error_label').remove();
                $('#reason_for_change_details').closest('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                has_error = true;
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
                // alert('submit form');
                $('.loading').show();
                e.preventDefault();
                var form = $('#add_deviation')[0];
                var formData = new FormData(form);
                $.ajax({
                    url: site_url + "/Deviation/save_deviation",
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
                                window.location = site_url + '/Deviation/edit_deviation/' + data.change_master_id;
                            }, 1500);
                        } else {
                            $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving Deviation Please try again later.</h4></div>");
                        }
                    }
                });
            }

        })

    });
</script>