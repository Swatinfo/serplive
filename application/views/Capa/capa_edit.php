<!-- Content Wrapper. Contains page content -->
<style>
    .btn-lg, .btn-group-lg > .btn {
        padding: 10px 16px;
        font-size: 18px;
        line-height: 1.33;
        border-radius: 6px;
    }

    .is_error_label {
        color: darkred;
    }

    .confirm {
        color: #fff !important;
        background-color: #3071a9 !important;
        border-color: #285e8e !important;
    }

    .cancel {
        color: #fff !important;
        background-color: #d9534f !important;
        border-color: #d43f3a !important;
    }

    .datetimepicker td.day, .datetimepicker th.switch, .datetimepicker th.prev, .datetimepicker th.next {
        width: 40px !important;
    }

    .datetimepicker table {
        width: 100% !important;
    }

    @media print {
        input[type=button], button, input[type=submit], a, inputp[type=file] {
            display: none;
        }
    }

    .col-md-6 {
        margin-bottom: 10px;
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
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            CAPA Master
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="update_create" name="update_create" method="post" accept-charset="utf-8"
                      enctype="multipart/form-data">
                    <legend>EDIT CAPA</legend>
                    <?php
                    //                    echo "<pre>".print_r($capa_master,true)."</pre";
                    ?>
                    <div class="col-md-6">
                        <div class="input text">
                            <div class="form-group">
                                <input type="hidden" name="capa_id" class="form-control"
                                       readonly="" maxlength="200" id="capa_id"
                                       value="<?php echo $capa_master->id; ?>"/>
                                <label for="Date">Date</label>
                                <input type="text" name="capa_date" class="form-control required datepicker"
                                       id="capa_date"
                                       value="<?php echo date("d-M-Y", strtotime($capa_master->created_date)); ?>"
                                       readonly="" disabled/>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input text">
                            <div class="form-group">
                                <label for="Arc-Ref"><?php echo REFERENCE_PREFIX; ?> Ref.</label>
                                <input type="text" name="capa_reference_no" class="form-control required"
                                       readonly="" maxlength="200" id="capa_reference_no"
                                       value="<?php echo $capa_master->capa_reference_no; ?>"/>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input text">
                            <div class="form-group">
                                <label for="Arc-Ref">Status</label>
                                <input type="text" name="capa_status" class="form-control"
                                       readonly=""
                                       maxlength="200" id="capa_status"
                                       value="Open"
                                />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input text ">
                            <div class="form-group">
                                <label for="Arc-Ref">Related Ref. No</label>
                                <input type="text" name="capa_ref_record" class="form-control"
                                       readonly="" maxlength="200" id="capa_ref_record"
                                       value="N/A"/>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="input text ">
                            <div class="form-group">
                                <label for="main_description">CAPA Description</label>
                                <textarea class="form-control required" id="main_description"
                                          name="main_description"><?php echo $capa_master->capa_description; ?></textarea>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <legend>Immediate Action Plan Details</legend>
                        </div>
                        <div class="show_change_plan">
                            <div class="change_plan_block_dup hidden" style="min-height: 200px;">
                                <div class="change_plan_block">
                                    <div class="col-md-12">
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
                                <?php
                                $actionTransactions = $this->Capa_model->get_capa_action_transactions($capa_master->id);
                                //                                echo "<pre>" . print_r($capaTransactions, true) . "</pre>";
                                if ($actionTransactions) {
                                    foreach ($actionTransactions as $actionKey => $actionRecord) { ?>
                                        <div class="change_plan_block">
                                            <div class="col-md-12">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="action_plan" class="control-label">Action
                                                            Plan</label>
                                                        <input type="hidden" id="action_ids"
                                                               name="action_ids[]" class="action_ids"
                                                               value="<?php echo $actionRecord->id; ?>"/>
                                                        <input name="action_plan[]" placeholder="Action Plan"
                                                               type="text"
                                                               class="form-control action_plan required"
                                                               value="<?php echo $actionRecord->action_plan; ?>"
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
                                                                  class="form-control action_verification_comment"
                                                                  readonly
                                                                  aria-describedby="action_verification_commentHelpBlock"><?php echo $actionRecord->action_verification_comment; ?></textarea>

                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="action_owner" class="control-label">Action
                                                            Assigned
                                                            to</label>
                                                        <select name="action_owner[]"
                                                                class="select form-control action_owner required"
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
                                                                $selected = "";
                                                                if ($actionRecord->action_owner == $u->id) $selected = " selected ";
                                                                echo "<option " . $selected . " value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                                                $prev = $u->department_name;
                                                            }
                                                            ?>
                                                        </select>

                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="due_date" class="control-label">Action Due
                                                            Date</label>
                                                        <input name="due_date[]" placeholder="Action Due Date"
                                                               type="text"
                                                               class="form-control datepicker due_date required"
                                                               readonly
                                                               value="<?php echo date("d-M-Y", strtotime($actionRecord->due_date)); ?>"
                                                        >

                                                    </div>
                                                </div>
                                                <div class="col-md-6" style="float: left;">
                                                    <div class="form-group">
                                                        <label for="change_attachment" class="control-label">Attachment
                                                            or
                                                            Reference</label>
                                                        <input type="text" style="display: none;"
                                                               name="change_attachment_count[]" value="0"
                                                               class="change_attachment_count ">
                                                        <input name="change_attachment[]"
                                                               placeholder="Attachment or Reference"
                                                               type="file"
                                                               class="form-control change_attachment" multiple>
                                                    </div>
                                                </div>
                                                <div class="col-md-6" style="height: 75px;"><br/></div>

                                                <div class="col-md-6 hidden has_hidden">
                                                    <div class="form-group">
                                                        <label for="verified_by" class="control-label">Verified
                                                            by</label>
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
                                                <?php
                                                $actionFiles = $this->Capa_model->get_capa_action_files($actionRecord->id);
                                                if (count($actionFiles) > 0) {
                                                    $details_files_dir = "uploads/CAPA/" . $capa_master->id . "/action_files";
                                                    foreach ($actionFiles as $stFile) {
                                                        ?>
                                                        <div class="col-md-12 action_file_list"
                                                             style="float: left;text-align: left;">
                                                            <?php
                                                            $file_url = base_url($details_files_dir . '/' . $actionRecord->id . "/" . $stFile->name);
                                                            if (getMimeType(base_url($file_url))) {
                                                                echo "<div><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . $file_url . "'>" . $stFile->name . "</a>  "
                                                                    . " <input type='button'  data-url='" . $file_url . "' value='Download' class='btn btn-success download_file' />";
                                                                echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_capa' data-master-id='" . $capa_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   /></div> <br />";
                                                            } else {
                                                                echo "<div><a style='width:50%;  margin-right: 2%;'  download='" . $stFile->name . "' href='" . $file_url . "'>" . $stFile->name . "  </a> "
                                                                    . " <input type='button' value='Download' class='btn btn-success download_file'  />  ";
                                                                echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_capa' data-master-id='" . $capa_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   /></div> <br />";
                                                            }
                                                            ?>
                                                        </div>
                                                    <?php }
                                                }
                                                ?>
                                                <div class="col-md-12" style="float: right;text-align: right;">
                                                    <input type="button" id="remove_change_plan"
                                                           value="Remove Action Plan"
                                                           class="btn btn-danger remove_change_plan has_change_plan">
                                                    <hr style="width: 100%;border-top: 1px solid #b1b0b0;"/>
                                                </div>
                                            </div>
                                        </div>

                                    <?php }
                                } ?>
                            </div>

                            <div class="col-md-12" style="float: right;text-align: right;">
                                <input type="button" id="add_change_action" value="Add Action"
                                       class="btn btn-success add_change_action">
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <legend>Corrective and Preventative Action Plan details</legend>
                        </div>
                        <div class="show_capa_block">
                            <div class="capa_block_dup hidden" style="min-height: 200px;">
                                <div class="capa_block" style="min-height: 200px;">
                                    <div class="col-md-12">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="capa_action" class="control-label">Action</label>
                                                <input type="hidden" id="transactions_ids"
                                                       name="transactions_ids[]" class="transactions_ids"
                                                       value="0"/>
                                                <input type="text" class="form-control  capa_action"
                                                       name="capa_action[]"
                                                       value=""/>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="capa_owner" class="control-label">Action Assigned To</label>
                                                <select class="form-control capa_owner " name="capa_owner[]"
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
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="capa_files" class="control-label">CAPA Document</label>
                                                <input type="hidden" name="capa_files_count[]" value="0"
                                                       class="capa_files_count"/>
                                                <input type="file" name="capa_files[]" class="form-control capa_files"
                                                >
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="closure_date" class="control-label">Target Closure
                                                    Date.</label>
                                                <input type="text" class="form-control  datepicker closure_date"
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
                                $capaTransactions = $this->Capa_model->get_capa_transactions($capa_master->id);
                                //                                echo "<pre>" . print_r($capaTransactions, true) . "</pre>";
                                if ($capaTransactions) {
                                    foreach ($capaTransactions as $transKey => $transRecord) {
                                        ?>

                                        <div class="capa_block" style="min-height: 200px;">
                                            <div class="col-md-12">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="capa_action" class="control-label">CAPA
                                                            Details</label>
                                                        <input type="hidden" id="transactions_ids"
                                                               name="transactions_ids[]" class="transactions_ids"
                                                               value="<?php echo $transRecord->id; ?>"/>
                                                        <input type="text" class="form-control required capa_action"
                                                               name="capa_action[]"
                                                               value="<?php echo $transRecord->capa_text; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="col-md-6" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="capa_description"
                                                               class="control-label">Description</label>
                                                        <textarea name="capa_description[]" cols="40"
                                                                  rows="5"
                                                                  class="form-control capa_description"
                                                                  aria-describedby="capa_descriptionHelpBlock"><?php echo $transRecord->capa_description; ?></textarea>

                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="capa_owner" class="control-label">Action Assigned
                                                            To</label>
                                                        <select class="form-control capa_owner required"
                                                                name="capa_owner[]"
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
                                                                $selected = "";
                                                                if ($u->id == $transRecord->capa_owner) {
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
                                                        <label for="capa_files" class="control-label">CAPA
                                                            Document</label>
                                                        <input type="hidden" name="capa_files_count[]" value="0"
                                                               class="capa_files_count"/>
                                                        <input type="file" name="capa_files[]"
                                                               class="form-control capa_files"
                                                        >
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="closure_date" class="control-label">Target Closure
                                                            Date.</label>
                                                        <input type="text"
                                                               class="form-control required datepicker closure_date"
                                                               readonly=""
                                                               name="closure_date[]"
                                                               value="<?php echo date("d-M-Y", strtotime($transRecord->target_date)); ?>"/>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--                                            <div class="col-md-12">-->
                                            <?php
                                            $capaFiles = $this->Capa_model->get_capa_files($transRecord->id);
                                            if (count($capaFiles) > 0) {
                                                $details_files_dir = "uploads/CAPA/" . $capa_master->id . "/capa_files";
                                                foreach ($capaFiles as $stFile) {
                                                    ?>
                                                    <div class="col-md-12 capa_file_list"
                                                         style="float: left;text-align: left;">
                                                        <?php
                                                        $file_url = base_url($details_files_dir . '/' . $transRecord->id . "/" . $stFile->name);
                                                        if (getMimeType(base_url($file_url))) {
                                                            echo "<div><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . $file_url . "'>" . $stFile->name . "</a>  "
                                                                . " <input type='button'  data-url='" . $file_url . "' value='Download' class='btn btn-success download_file' />";
                                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_capa' data-master-id='" . $capa_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   /></div> <br />";
                                                        } else {
                                                            echo "<div><a style='width:50%;  margin-right: 2%;'  download='" . $stFile->name . "' href='" . $file_url . "'>" . $stFile->name . "  </a> "
                                                                . " <input type='button' value='Download' class='btn btn-success download_file'  />  ";
                                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_capa' data-master-id='" . $capa_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   /></div> <br />";
                                                        }
                                                        ?>
                                                    </div>
                                                <?php }
                                            }
                                            ?>

                                            <div class="col-md-12" style="text-align: right">
                                                <div class="form-group">
                                                    <input type="button" value="Remove CAPA" id="remove_capa"
                                                           class="btn btn-danger remove_capa has_capa_id"/>
                                                </div>
                                            </div>

                                            <hr style=" width: 100%;border-top: 1px solid #b1b0b0;">
                                        </div>
                                        <?php
                                    }
                                }
                                ?>
                            </div>

                            <div class="col-md-12" style="text-align: right">
                                <input type="text" style="display: none" value="0" id="has_capa"
                                       name="has_capa">
                                <input type="button" value="ADD CAPA" id="add_capa"
                                       class="btn btn-success add_capa"/>
                            </div>
                        </div>
                        <hr style="width: 100%;border-top: 1px solid #b1b0b0;">
                        <div class="col-md-12">
                            <div class="col-md-6">
                                <input type="submit" class="btn btn-sm btn-success update_capa_record"
                                       value="Update"
                                       name="update_capa_record" id="update_capa_record">

                            </div>
                        </div>
                        <div class="col-md-12" style="text-align: right;">
                            <?php
                            $disabled_all = false;
                            if ($capa_master->is_approved == 1) {
                                $disabled_all = true;
                            }
                            if ($capa_master->is_in_review == 1) {
                                $disabled_all = true;
                            }

                            if (($permissions->edit_rec === '1' ||
                                    $this->session->userdata('is_sys_admin') === '1'
                                    || $this->session->userdata('group_name') === 'Administration') && ($currentUserId == $capa_master->created_by)
                                && $capa_master->is_in_review == 0 && $capa_master->is_in_approve == 0 && $capa_master->is_approved == 0) {
                                $disabled_all = false;
                                ?>
                                <div class="form-group">
                                    <textarea class="form-control comment" name="comment" id="comment"></textarea>
                                </div>
                                <input type="button" class="btn btn-md btn-success send_for_review allow_update"
                                       value="Send for Review"
                                       name="send_for_review" id="send_for_review">
                            <?php } ?>

                            <?php if (($permissions->review_doc === '1' || $this->session->userdata('is_sys_admin') === '1'
                                    || $this->session->userdata('group_name') === 'Administration') && ($currentUserId != $capa_master->created_by)
                                && $capa_master->is_in_review == 1) {
                                $disabled_all = true;
                                ?>

                                <div class="form-group">
                                    <textarea class="form-control comment" name="comment" id="comment"></textarea>
                                </div>
                                <input type="button" class="btn btn-md btn-success send_for_approval allow_update"
                                       value="Send for Approval"
                                       name="send_for_approval" id="send_for_approval">

                                <input type="button" class="btn btn-md btn-danger send_it_back allow_update_back"
                                       value="Send it back"
                                       name="allow_update_back" id="allow_update_back">
                            <?php } ?>


                            <?php if (($permissions->approve_doc === '1' || $this->session->userdata('is_sys_admin') === '1'
                                    || $this->session->userdata('group_name') === 'Administration') && ($currentUserId != $capa_master->created_by)
                                && $capa_master->is_reviewed == 1 && $capa_master->is_in_approve == 1) {
                                $disabled_all = true;
                                ?>

                                <div class="form-group">
                                    <textarea class="form-control comment" name="comment" id="comment"></textarea>
                                </div>
                                <input type="button" class="btn btn-md btn-success approve_capa allow_update"
                                       value="Approve"
                                       name="approve_capa" id="approve_capa">

                                <input type="button" class="btn btn-md btn-danger send_it_back allow_update_back"
                                       value="Send it back"
                                       name="allow_update_back" id="allow_update_back">
                            <?php } ?>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<input type="hidden" id='user_id' value="<?php echo $this->session->userdata('id'); ?>">
<script type="text/javascript">
    $(document).ready(function () {
        var user_id = $('#user_id').val();
        <?php if($disabled_all == true){ ?>
        $('textarea').attr('disabled', 'disabled');
        $('input').attr('disabled', 'disabled');
        $('select').attr('disabled', 'disabled');
        $('.comment').removeAttr('disabled');
        $('.allow_update').removeAttr('disabled');
        $('.allow_update_back').removeAttr('disabled');
        $('.download_file').removeAttr('disabled');
        <?php } ?>

        $('body').on('focus', ".datepicker", function () {
            $(this).datetimepicker({
                format: "dd-M-yyyy",
                autoclose: true,
                todayHighlight: true,
                minView: 2,
                startDate: new Date()
            });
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
        $(document).on('click', ".remove_change_plan", function () {
            // $(this).closest('div.change_plan_block').remove();

            alert();
            var obj = $(this).closest('.change_plan_block');
            if ($(this).hasClass('has_change_plan')) {
                $(obj).find('.action_ids').attr('name', 'remove_action_ids[]')
                $(obj).find('.action_plan').attr('name', 'remove_action_plan[]')
                $(obj).find('.action_verification_comment').attr('name', 'remove_action_verification_comment[]')
                $(obj).find('.action_owner').attr('name', 'remove_action_owner[]')
                $(obj).find('.due_date').attr('name', 'remove_due_date[]')
                $(obj).find('.change_attachment').attr('name', 'remove_change_attachment[]')

                $(this).closest('div.change_plan_block').find('select').removeClass('required');
                $(this).closest('div.change_plan_block').find('input').removeClass('required');
                $(this).closest('div.change_plan_block').find('textarea').removeClass('required');
                $(this).closest('div.action_file_list').addClass('displaynone');

                $(this).closest('div.change_plan_block').addClass('displaynone');
            } else {
                $(this).closest('div.change_plan_block').remove();
            }

            if ($("div.main_capa_plan .capa_block").length == 0) {
                $('#has_capa').val(0);

            }


        });
        $(document).on('click', "#add_change_action", function () {


            $('div.main_change_plan').append($("div.change_plan_block:first").clone());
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

            $('.has_actions').val(1);

        });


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
            $(this).closest('.form-group').find('.capa_files_count').val(file_count);
        });
        $(document).on('click', "#add_capa", function () {

            $('div.main_capa_plan').append($("div.capa_block:first").clone());
            var obj = $("div.capa_block:last");

            obj.find('textarea').val('');
            obj.find('input:text').val('');
            obj.find('input:file').val('');
            obj.find('select').val('');
            obj.find('.capa_file_list').remove();

            obj.find('input:text').addClass('required');
            obj.find('textarea').addClass('required');
            obj.find('select').addClass('required');
            obj.find('.capa_files_count').removeClass('required');

            $('#has_capa').val(1);
        });
        $(document).on('click', ".remove_capa", function () {

            var obj = $(this).closest('.capa_block');
            if ($(this).hasClass('has_capa_id')) {
                $(obj).find('.transactions_ids').attr('name', 'remove_transactions_ids[]')
                $(obj).find('.capa_action').attr('name', 'remove_capa_action[]')
                $(obj).find('.capa_owner').attr('name', 'remove_capa_owner[]')
                $(obj).find('.capa_files_count').attr('name', 'remove_capa_files_count[]')
                $(obj).find('.closure_date').attr('name', 'remove_closure_date[]')
                $(this).closest('div.capa_block').find('select').removeClass('required');
                $(this).closest('div.capa_block').find('input').removeClass('required');
                $(this).closest('div.capa_block').find('textarea').removeClass('required');
                $(this).closest('div.capa_block').addClass('displaynone');
            } else {
                $(this).closest('div.capa_block').remove();
            }

            if ($("div.main_capa_plan .capa_block").length == 0) {
                $('#has_capa').val(0);

            }

        });


        $(document).on('click', ".allow_update_back", function (e) {
            e.preventDefault();

            e.preventDefault();
            var has_error = false;
            var obj = $(this).closest('div');
            var comment = obj.find('.comment');
            if ($.trim($(comment).val()) == "") {
                $(obj).find('.is_error_label').remove();
                $(obj).find('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                has_error = true;
            } else {
                $(obj).find('.is_error_label').remove();
            }
            console.log(has_error);
            if (has_error) {
                return false;
            } else {
                var formData = new FormData();
                formData.append('capa_id', "<?php echo $capa_master->id; ?>");
                formData.append('capa_reference_no', "<?php echo $capa_master->capa_reference_no; ?>");
                formData.append('comment', comment);

                $.ajax({
                    url: site_url + "/Capa/send_main_capa_back",
                    type: 'POST',
                    data: formData,
                    cache: false,
                    processData: false,
                    contentType: false,
                    success: function (data) {
                        $('.has_hidden').each(function (i, obj) {
                            $(obj).addClass('hidden');
                        });
                        $('.loading').hide();
                        data = $.parseJSON(data);
                        if (data.status == 'TRUE') {
                            $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                            $("html, body").animate({scrollTop: 0}, "slow");
                            setTimeout(function () {
                                window.location = data.redirect;
                            }, 1500);
                        } else {
                            $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving CAPA Please try again later.</h4></div>");
                        }
                    }
                });
            }
        });
        $(document).on('click', ".allow_update", function (e) {
            // alert();
            e.preventDefault();
            var has_error = false;
            var obj = $(this).closest('div');
            var comment = obj.find('.comment');
            var comment_text = obj.find('.comment').val();
            if ($.trim($(comment).val()) == "") {
                $(obj).find('.is_error_label').remove();
                $(obj).find('.form-group').append("<div class='is_error_label'>Please provide input</div>");
                has_error = true;
            } else {
                $(obj).find('.is_error_label').remove();
            }
            console.log(has_error);
            if (has_error) {
                return false;
            } else {
                var formData = new FormData();
                formData.append('capa_id', "<?php echo $capa_master->id; ?>");
                formData.append('capa_reference_no', "<?php echo $capa_master->capa_reference_no; ?>");
                formData.append('comment', comment_text);
                if ($(this).hasClass('send_for_review')) {
                    $.ajax({
                        url: site_url + "/Capa/send_main_capa_for_review",
                        type: 'POST',
                        data: formData,
                        cache: false,
                        processData: false,
                        contentType: false,
                        success: function (data) {
                            $('.has_hidden').each(function (i, obj) {
                                $(obj).addClass('hidden');
                            });
                            $('.loading').hide();
                            data = $.parseJSON(data);
                            if (data.status == 'TRUE') {
                                $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                                $("html, body").animate({scrollTop: 0}, "slow");
                                setTimeout(function () {
                                    window.location = data.redirect;
                                }, 1500);
                            } else {
                                $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving CAPA Please try again later.</h4></div>");
                            }
                        }
                    });
                } else if ($(this).hasClass('send_for_approval')) {

                    $.ajax({
                        url: site_url + "/Capa/send_main_capa_for_approval",
                        type: 'POST',
                        data: formData,
                        cache: false,
                        processData: false,
                        contentType: false,
                        success: function (data) {
                            $('.has_hidden').each(function (i, obj) {
                                $(obj).addClass('hidden');
                            });
                            $('.loading').hide();
                            data = $.parseJSON(data);
                            if (data.status == 'TRUE') {
                                $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                                $("html, body").animate({scrollTop: 0}, "slow");
                                setTimeout(function () {
                                    window.location = data.redirect;
                                }, 1500);
                            } else {
                                $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving CAPA Please try again later.</h4></div>");
                            }
                        }
                    });
                } else if ($(this).hasClass('approve_capa')) {
                    $.ajax({
                        url: site_url + "/Capa/approve_main_capa",
                        type: 'POST',
                        data: formData,
                        cache: false,
                        processData: false,
                        contentType: false,
                        success: function (data) {
                            $('.has_hidden').each(function (i, obj) {
                                $(obj).addClass('hidden');
                            });
                            $('.loading').hide();
                            data = $.parseJSON(data);
                            if (data.status == 'TRUE') {
                                $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                                $("html, body").animate({scrollTop: 0}, "slow");
                                setTimeout(function () {
                                    window.location = data.redirect;
                                }, 1500);
                            } else {
                                $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving CAPA Please try again later.</h4></div>");
                            }
                        }
                    });
                }
            }
        });
        $(document).on('click', "#update_capa_record", function (e) {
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
            if (has_error) {
                $('html, body').animate({
                    scrollTop: ($("div.is_error_label:first").offset().top - 200)
                }, 2000);
                // $("div.is_error_label").eq(0).focus();
                return false;
            } else {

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
                $('.loading').show();
                e.preventDefault();
                var form = $('#update_create')[0];
                var formData = new FormData(form);
                $.ajax({
                    url: site_url + "/Capa/update_capa",
                    type: 'POST',
                    data: formData,
                    cache: false,
                    processData: false,
                    contentType: false,
                    success: function (data) {
                        $('.has_hidden').each(function (i, obj) {
                            $(obj).addClass('hidden');
                        });
                        $('.loading').hide();
                        data = $.parseJSON(data);
                        if (data.status == 'TRUE') {

                            $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                            $("html, body").animate({scrollTop: 0}, "slow");
                            setTimeout(function () {
                                window.location = data.redirect;
                            }, 1500);
                        } else {
                            $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving CAPA Please try again later.</h4></div>");
                        }
                    }
                });
            }
        });

        $(document).on('click', ".delete_doc_capa", function () {
            var obj = $(this).closest('div');
            var id = $(this).attr('data-id');
            var name = $(this).attr('data-file');
            var master_id = "<?php echo $capa_master->id; ?>";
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
                    url: site_url + "/capa/remove_single_capa_file",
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

        $.ajax({
            type: 'POST',
            url: site_url + "/capa/get_review",
            data: {
                user_id: user_id,
                id: "<?php echo $capa_master->id; ?>"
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
    });
</script>