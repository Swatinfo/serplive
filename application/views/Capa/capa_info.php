<!-- Content Wrapper. Contains page content -->
<style>
    .btn-lg,
    .btn-group-lg>.btn {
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

    .datetimepicker td.day,
    .datetimepicker th.switch,
    .datetimepicker th.prev,
    .datetimepicker th.next {
        width: 40px !important;
    }

    .datetimepicker table {
        width: 100% !important;
    }

    @media print {

        input[type=button],
        button,
        input[type=submit],
        a,
        inputp[type=file] {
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
                <?php
                if (!empty($view_capa_master)) {
                    //                                        echo "<pre>" . print_r($view_capa_master, true) . "</pre>";
                    $capa_master = $view_capa_master[0];
                ?>
                    <form id="capa_edit" name="capa_edit" method="post" accept-charset="utf-8"
                        enctype="multipart/form-data">
                        <div class="form-group">
                            <legend>CAPA</legend>
                            <div class="col-md-6">
                                <div class="input text">
                                    <input type="hidden" name="capa_id" class="form-control"

                                        readonly="" maxlength="200" id="capa_id"
                                        value="<?php echo $capa_master->id; ?>" />
                                    <label for="Date">Date</label>
                                    <input type="text" name="capa_date" class="form-control datepicker" id="capa_date"
                                        value="<?php echo date("d-M-Y", strtotime($capa_master->master_created_date)); ?>"
                                        readonly="" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input text">
                                    <label for="">Ref No</label>
                                    <input type="text" name="capa_reference_no" class="form-control"
                                        readonly="" maxlength="200" id="capa_reference_no"
                                        value="<?php echo $capa_master->capa_reference_no; ?>" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input text">
                                    <label for="">Status</label>
                                    <input type="text" name="capa_status" class="form-control"
                                        readonly=""
                                        maxlength="200" id="capa_status"
                                        value="<?php
                                                if ($capa_master->status == 1) {
                                                    echo "Open";
                                                } else {
                                                    echo "closed";
                                                }
                                                ?>" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input text ">
                                    <label for="">Related Ref. No</label>
                                    <input type="text" name="capa_ref_record" class="form-control"
                                        readonly="" maxlength="200" id="capa_ref_record"
                                        value="<?php echo $capa_ref_record; ?>" />

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input text">
                                    <label for="">Created By</label>
                                    <input type="text" name="capa_created_by" class="form-control"
                                        readonly="" maxlength="200" id="capa_created_by"
                                        value="<?php echo $capa_master->capa_creator; ?>" />

                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="input text ">
                                    <div class="form-group">
                                        <label for="main_description">CAPA Description</label>
                                        <textarea class="form-control" id="main_description" name="main_description"
                                            readonly disabled><?php echo $capa_master->capa_description; ?></textarea>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" style="min-height: 100px;">
                                &nbsp;
                                <input type="hidden" name="capa_upload_dir" class="form-control capa_upload_dir"
                                    readonly="" maxlength="200" id="capa_upload_dir"
                                    value="<?php echo $capa_upload_dir; ?>" />

                                <input type="hidden" name="capa_upload_dir_has_transaction_dir"
                                    class="form-control capa_upload_dir_has_transaction_dir"
                                    readonly="" maxlength="200" id="capa_upload_dir_has_transaction_dir"
                                    value="<?php echo $capa_upload_dir_has_transaction_dir; ?>" />

                                <input type="hidden" name="capa_upload_dir_transaction_id"
                                    class="form-control capa_upload_dir_transaction_id"
                                    readonly="" maxlength="200" id="capa_upload_dir_transaction_id"
                                    value="<?php echo $capa_upload_dir_transaction_id; ?>" />
                            </div>


                            <div class="col-md-12">
                                <legend>Immediate Action Plan Details</legend>
                            </div>

                            <div class="main_change_plan">
                                <?php

                                $actionTransactions = $this->Capa_model->get_capa_action_transactions($capa_master->main_capa_id);
                                //                                echo "<pre>" . print_r($actionTransactions, true) . "</pre>";
                                if ($actionTransactions) {
                                    foreach (
                                        $actionTransactions

                                        as $actionKey => $actionRecord
                                    ) {

                                        $c_user = $this->session->userdata('id');
                                        $created_by = $actionRecord->action_owner;
                                        $show_submit = false;
                                        $allow_edit = false;
                                        $allowExtension = 0;
                                        $approveExtension = 0;
                                        $isExtended = 0;
                                        $ExtendedDate = "0000-00-00";

                                        if ($actionRecord->verification_date == "0000-00-00 00:00:00") {
                                            if ($c_user === $created_by || $c_user == 1) {
                                                $allow_edit = true;
                                                $show_submit = true;
                                            }
                                        }
                                        if ($actionRecord->due_date < date("Y-m-d") && $actionRecord->verification_date == "0000-00-00 00:00:00") {
                                            $allow_edit = false;
                                            $show_submit = false;
                                            if ($c_user === $created_by || $c_user == 1) {
                                                $allowExtension = 1;
                                            }
                                        }
                                        if ($actionRecord->is_in_extention == 1) {
                                            if ($permissions->close_doc == 1) {
                                                $approveExtension = 1;
                                            }
                                            $allowExtension = 0;
                                        }
                                        if ($actionRecord->is_extended == 1) {
                                            $isExtended = 1;
                                            $ExtendedDate = date('d-M-Y', strtotime($actionRecord->extended_date));
                                            if ($actionRecord->extended_date > date("Y-m-d") && $actionRecord->verification_date == "0000-00-00 00:00:00") {
                                                $approveExtension = 0;
                                                $allowExtension = 0;
                                                if ($c_user === $created_by || $c_user == 1) {
                                                    $allow_edit = true;
                                                    $show_submit = true;
                                                }
                                            } else {
                                                $allow_edit = false;
                                                $show_submit = false;
                                                $approveExtension = 0;
                                                if ($c_user === $created_by || $c_user == 1) {
                                                    $allowExtension = 1;
                                                }
                                            }
                                        }

                                        if ($actionRecord->is_verified == 1) {
                                            $allow_edit = false;
                                            $show_submit = false;
                                            $approveExtension = 0;
                                            $allowExtension = 0;
                                        }
                                        //                            echo "edit..." . $allow_edit . "...submit..." . $show_submit . "...approve extension..." . $approveExtension . "...allow extension..." . $allowExtension;
                                ?>
                                        <div class="change_plan_block">
                                            <div class="col-md-12" style="margin-left: 0px;padding-left: 0px;">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="action_plan" class="control-label">Action
                                                            Plan</label>
                                                        <input type="hidden" id="action_ids"
                                                            name="action_ids[]" class="action_ids"
                                                            value="<?php echo $actionRecord->id; ?>" />
                                                        <input name="action_plan[]" placeholder="Action Plan"
                                                            type="text"
                                                            class="form-control action_plan required" <?php if (!$allow_edit) echo 'disabled="disabled"'; ?>
                                                            value="<?php echo $actionRecord->action_plan; ?>">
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
                                                            <?php if (!$allow_edit) echo 'disabled="disabled"'; ?>
                                                            aria-describedby="action_verification_commentHelpBlock"><?php echo $actionRecord->action_verification_comment; ?></textarea>

                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="action_owner" class="control-label">Action
                                                            Assigned
                                                            to</label>

                                                        <input type="text" style="display: none" name="action_owner[]"
                                                            id="action_owner"
                                                            value="<?php echo $actionRecord->action_owner; ?>">
                                                        <input type="text" class="form-control"
                                                            name="action_owner_name[]" id="action_owner_name"
                                                            disabled
                                                            value="<?php echo $actionRecord->action_owner_name; ?>">


                                                    </div>
                                                </div>
                                                <?php if ($isExtended == 1) { ?>
                                                    <div class="col-md-6">
                                                        <div class="col-md-6" style="margin-top: 0px;padding-left: 0px;">
                                                            <div class="form-group">
                                                                <label for="due_date" class="control-label">Action Due
                                                                    Date</label>
                                                                <input name="due_date[]" placeholder="Action Due Date"
                                                                    type="text"
                                                                    class="form-control datepick due_date required"
                                                                    readonly disabled="disabled"
                                                                    value="<?php echo date("d-M-Y", strtotime($actionRecord->due_date)); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6" style="margin-top: 0px;padding-left: 0px;">
                                                            <div class="form-group">
                                                                <label for="extended_due_date" class="control-label">Extended
                                                                    Date</label>
                                                                <input name="extended_due_date[]" placeholder="Action Due Date"
                                                                    type="text"
                                                                    class="form-control datepick extended_due_date required"
                                                                    readonly disabled="disabled"
                                                                    value="<?php echo date("d-M-Y", strtotime($actionRecord->extended_date)); ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } else { ?>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="due_date" class="control-label">Action Due
                                                                Date</label>
                                                            <input name="due_date[]" placeholder="Action Due Date"
                                                                type="text"
                                                                class="form-control datepick due_date required"
                                                                readonly disabled="disabled"
                                                                value="<?php echo date("d-M-Y", strtotime($actionRecord->due_date)); ?>">

                                                        </div>
                                                    </div>
                                                <?php } ?>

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
                                                            type="file" <?php if (!$allow_edit) echo 'disabled="disabled"'; ?>
                                                            class="form-control change_attachment" multiple>
                                                    </div>
                                                </div>
                                                <?php if ($allowExtension == 1) { ?>
                                                    <div class="col-md-12 extend_action_div"
                                                        style="margin-left: 0px;padding-left: 0px;">
                                                        <div class="form-group col-md-6">
                                                            <label for="change_attachment"
                                                                class="control-label">Comment</label>

                                                            <textarea name="extentions_comment[]"
                                                                class="form-control extension_comment"
                                                                id="extension_comment"></textarea>
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label for="change_attachment" class="control-label">Extend
                                                                Action Date Document</label>
                                                            <input type="file" name="extend_file[]" id="extend_file"
                                                                class="form-control extend_file">

                                                        </div>
                                                        <div class="col-md-2" style="text-align: left;margin-top: 20px;">
                                                            <input type="button" id="extend_action"
                                                                class="btn btn-danger btn-md extend_action"
                                                                style="float :left;" value="Extend Action">
                                                        </div>
                                                    </div>
                                            </div>
                                        <?php } else if ($approveExtension == 1) { ?>
                                            <div class="col-md-6 allow_extend_action_div"
                                                style="margin-left: 0px;padding-left: 0px;">
                                                <div class="form-group col-md-10">
                                                    <label for="change_attachment" class="control-label">Extended
                                                        Date</label>
                                                    <input type="text" name="extend_date[]" id="extend_date"
                                                        class="form-control datepick extend_date" readonly
                                                        value="<?php echo date("d-M-Y", strtotime("+7 days")); ?>">
                                                    <br />
                                                    <textarea class="form-control"
                                                        disabled><?php echo $actionRecord->extension_comment; ?></textarea>
                                                </div>
                                                <div class="col-md-2" style="text-align: left;margin-top: 20px;">
                                                    <input type="button" id="extend_action"
                                                        class="btn btn-danger btn-md extend_action_date"
                                                        style="float :left;" value="Approve Extension">
                                                </div>
                                            </div>
                                            <?php } elseif ($isExtended == 1 && $show_submit == 0) {

                                                    if ($actionRecord->is_verified == 1) {
                                            ?>
                                                <div class="col-md-6">
                                                    <div class="form-group col-md-12"
                                                        style="margin-left: 0px;padding-left: 0px;">
                                                        <label for="verification_date" class="control-label">Completed
                                                            Date</label>
                                                        <input name="verification_date[]" placeholder="Action Due Date"
                                                            type="text"
                                                            class="form-control datepick verification_date"
                                                            readonly disabled
                                                            value="<?php echo date("d-M-Y", strtotime($actionRecord->verification_date)); ?>">

                                                    </div>
                                                </div>

                                            <?php } else { ?>
                                                <div class="col-md-6">
                                                    <div class="form-group col-md-12"
                                                        style="margin-left: 0px;padding-left: 0px;">
                                                        <label for="change_attachment" class="control-label">Extended
                                                            Date</label>
                                                        <input type="text" name="extend_date[]" id="extend_date"
                                                            class="form-control datepick extend_date" readonly
                                                            disabled
                                                            value="<?php echo date("d-M-Y", strtotime($actionRecord->extended_date)); ?>">

                                                    </div>
                                                </div>
                                            <?php } ?>
                                        <?php } elseif ($isExtended == 1 && $show_submit == 1) { ?>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="verification_date" class="control-label">Completed
                                                        Date</label>
                                                    <input name="verification_date[]" placeholder="Action Due Date"
                                                        type="text"
                                                        class="form-control datepick verification_date"
                                                        readonly <?php if (!$allow_edit) echo 'disabled="disabled"'; ?>
                                                        value="<?php echo date("d-M-Y"); ?>">

                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group" style="text-align: left;margin-top: 25px;">
                                                    <input type="button" name="close_action" id="close_action"
                                                        class="close_action btn btn-sm btn-success"
                                                        value="Close Action">

                                                </div>
                                            </div>


                                        <?php } elseif ($allow_edit == 1 && $show_submit == 1) { ?>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="verification_date" class="control-label">Completed
                                                        Date</label>
                                                    <input name="verification_date[]" placeholder="Action Due Date"
                                                        type="text"
                                                        class="form-control datepick verification_date"
                                                        readonly <?php if (!$allow_edit) echo 'disabled="disabled"'; ?>
                                                        value="<?php echo date("d-M-Y"); ?>">

                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group" style="text-align: left;margin-top: 25px;">
                                                    <input type="button" name="close_action" id="close_action"
                                                        class="close_action btn btn-sm btn-success"
                                                        value="Close Action">

                                                </div>
                                            </div>
                                        <?php } else { ?>
                                            <div class="col-md-6" style="height: 75px;">
                                                <?php if ($actionRecord->is_verified == 1) {
                                                ?>

                                                    <div class="form-group col-md-12"
                                                        style="margin-left: 0px;padding-left: 0px;">
                                                        <label for="verification_date" class="control-label">Completed
                                                            Date</label>
                                                        <input name="verification_date[]" placeholder="Action Due Date"
                                                            type="text"
                                                            class="form-control datepick verification_date"
                                                            readonly disabled
                                                            value="<?php echo date("d-M-Y", strtotime($actionRecord->verification_date)); ?>">

                                                    </div>


                                                <?php } ?>
                                            </div>
                                        <?php } ?>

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
                                                        //                                                echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_capa' data-master-id='" . $capa_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   />";
                                                        echo "</div> <br />";
                                                    } else {
                                                        echo "<div><a style='width:50%;  margin-right: 2%;'  download='" . $stFile->name . "' href='" . $file_url . "'>" . $stFile->name . "  </a> "
                                                            . " <input type='button' value='Download' class='btn btn-success download_file'  />  ";
                                                        //                                                echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_capa' data-master-id='" . $capa_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   />";
                                                        echo "</div> <br />";
                                                    }
                                                    ?>
                                                </div>
                                        <?php }
                                        }
                                        ?>

                                        </div>
                            </div>
                            <hr style="width: 100%;border-top: 1px solid #7fc02c;" />
                    <?php }
                                } ?>
                        </div>

                        <div class="col-md-12">
                            <legend>Corrective and Preventative Action Plan details</legend>
                        </div>
                        <?php foreach ($view_capa_master as $capaTrans) {
                            $c_user = $this->session->userdata('id');
                            $created_by = $capaTrans->capa_owner;
                            $closeDate = "";
                            $targetDate = "";
                            if ($capaTrans->target_date != "0000-00-00") {
                                $targetDate = date("d-M-Y", strtotime(($capaTrans->target_date)));
                            }
                            if ($capaTrans->competion_date != "0000-00-00 00:00:00") {
                                $closeDate = date("d-M-Y", strtotime(($capaTrans->competion_date)));
                            }
                        ?>
                            <div class="capa_transaction_record" style="width: 100%;">
                                <div class="col-md-6" style="">
                                    <div class="input text">
                                        <label for="">CAPA Details</label>
                                        <input type="hidden" name="capa_transaction_id[]"
                                            class="form-control capa_transaction_id"
                                            readonly="" maxlength="200" id="capa_transaction_id"
                                            value="<?php echo $capaTrans->id; ?>" />

                                        <input type="hidden" name="capa_master_id[]"
                                            class="form-control capa_master_id"
                                            readonly="" maxlength="200" id="capa_master_id"
                                            value="<?php echo $capa_master->main_capa_id; ?>" />

                                        <!--                                            <input type="text" name="capa_text[]" class="form-control capa_text"-->
                                        <!--                                                   readonly="" maxlength="200" id="capa_text"-->
                                        <!--                                                   value="-->
                                        <?php //echo $capaTrans->capa_text; 
                                        ?><!--"/>-->
                                        <textarea name="capa_text[]" class="form-control capa_text"
                                            readonly=""
                                            id="capa_text"><?php echo $capaTrans->capa_text; ?></textarea>


                                    </div>
                                </div>
                                <div class="col-md-6" style="display: none;">
                                    <div class="form-group">
                                        <label for="capa_description"
                                            class="control-label">Description</label>
                                        <textarea name="capa_description[]" cols="40"
                                            rows="5" disabled readonly
                                            class="form-control capa_description"
                                            aria-describedby="capa_descriptionHelpBlock"><?php echo $capaTrans->capa_description; ?></textarea>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input text ">
                                        <label for="">Action Assigned To</label>

                                        <input type="hidden" name="capa_owner[]" class="form-control capa_owner"
                                            readonly="" maxlength="200" id="capa_owner"
                                            value="<?php echo $capaTrans->capa_owner; ?>" />

                                        <input type="text" name="capa_owner_name[]"
                                            class="form-control capa_owner_name"
                                            readonly="" maxlength="200" id="capa_owner_name"
                                            value="<?php echo $capaTrans->capa_owner_name; ?>" />

                                    </div>
                                </div>
                                <!--                            <div class="col-md-12"></div>-->
                                <div class="col-md-6">
                                    <div class="input text ">
                                        <label for="">CAPA Target Date</label>
                                        <input type="text" name="capa_traget_date[]"
                                            class="form-control capa_traget_date"
                                            readonly="" maxlength="200" id="capa_traget_date"
                                            value="<?php echo $targetDate; ?>" />

                                    </div>
                                </div>


                                <?php
                                $show_submit = false;
                                $allow_edit = false;
                                $allowExtension = 0;
                                $approveExtension = 0;
                                $isExtended = 0;
                                $ExtendedDate = "0000-00-00";

                                if (($c_user === $created_by || ($permissions->edit_rec == 1 || $permissions->close_doc == 1)) || $c_user == 1) {


                                    if ($capaTrans->competion_date == "0000-00-00 00:00:00") {
                                        if ($c_user === $created_by || $c_user == 1) {
                                            $allow_edit = true;
                                            $show_submit = true;
                                        }
                                    }
                                    if ($capaTrans->target_date < date("Y-m-d") && $capaTrans->competion_date == "0000-00-00 00:00:00") {
                                        $allow_edit = false;
                                        $show_submit = false;
                                        if ($c_user === $created_by || $c_user == 1) {
                                            $allowExtension = 1;
                                        }
                                    }
                                    if ($capaTrans->is_in_extend == 1) {
                                        if ($permissions->close_doc == 1) {
                                            $approveExtension = 1;
                                        }
                                        $allowExtension = 0;
                                    }
                                    if ($capaTrans->is_extended == 1) {
                                        $isExtended = 1;
                                        $ExtendedDate = date('d-M-Y', strtotime($capaTrans->extended_date));
                                        if ($capaTrans->extended_date > date("Y-m-d") && $capaTrans->competion_date == "0000-00-00 00:00:00") {
                                            $approveExtension = 0;
                                            $allowExtension = 0;
                                            if ($c_user === $created_by || $c_user == 1) {
                                                $allow_edit = true;
                                                $show_submit = true;
                                            }
                                        } else {
                                            $allow_edit = false;
                                            $show_submit = false;
                                            $approveExtension = 0;
                                            if ($c_user === $created_by || $c_user == 1) {
                                                $allowExtension = 1;
                                            }
                                        }
                                    }
                                    if ($capaTrans->is_in_close == 1) {
                                        $allow_edit = false;
                                        $show_submit = false;
                                        $approveExtension = 0;
                                        $allowExtension = 0;
                                    }
                                    if ($capa_master->status == 2) {
                                        $allow_edit = false;
                                        $show_submit = false;
                                        $approveExtension = 0;
                                        $allowExtension = 0;
                                    }

                                ?>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <?php if ($isExtended == 1) { ?>
                                                <br />
                                                <label for="">Extended Date </label>
                                                <input type="text" name="extended_date"
                                                    class="form-control extended_date datepick required"
                                                    readonly="" maxlength="200" id="extended_date"
                                                    value="<?php echo $ExtendedDate; ?>" <?php if ($allow_edit == 0) echo "disabled"; ?> />
                                            <?php } ?>
                                            <label for="">CAPA Close Date</label>
                                            <input type="text" name="competion_date[]"
                                                class="form-control competion_date datepick required"
                                                readonly="" maxlength="200" id="competion_date"
                                                value="<?php echo $closeDate; ?>" <?php if ($allow_edit == 0) echo "disabled"; ?> />

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">CAPA Close Comment</label>
                                            <textarea class="form-control close_comment required"
                                                id="close_comment"
                                                name="close_comment[]" <?php if ($allow_edit == 0) echo "disabled"; ?>><?php echo $capaTrans->close_comment; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">CAPA Document</label>
                                            <input type="hidden" name="capa_files_count" value="0"
                                                class="capa_files_count" />
                                            <input type="file" class="form-control capa_files"
                                                id="capa_files"
                                                name="capa_files[]" <?php if ($allow_edit == 0) echo "disabled"; ?>>


                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <?php
                                        $capaFiles = $this->Capa_model->get_capa_files($capaTrans->id);
                                        ?>
                                    </div>
                                    <div class="col-md-12">

                                        <input type="button" id="close_capa"
                                            class="btn btn-success btn-md close_capa"
                                            style="float :right; margin-top: 15px;"
                                            value="Close" <?php if ($allow_edit == 0) echo "disabled"; ?>>
                                    </div>
                                    <?php if ($allowExtension == 1) {
                                    ?>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Comment</label>
                                                <textarea class="form-control extend_comment required"
                                                    id="extend_comment"
                                                    name="extend_comment"><?php echo $capaTrans->extend_comment; ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">Extend Document</label>
                                                <input type="hidden" name="capa_extend_count" value="0"
                                                    class="capa_extend_count" />
                                                <input type="file" class="form-control capa_extend_files"
                                                    id="capa_extend_files" name="capa_extend_files[]">
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="text-align: left;margin-top: 20px;">
                                            <input type="button" id="extend_capa"
                                                class="btn btn-danger btn-md extend_capa"
                                                style="float :left;" value="Extend CAPA">
                                        </div>
                                    <?php }
                                    if ($approveExtension == 1) { ?>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Extended Date</label>
                                                <input type="text" name="extended_date[]"
                                                    class="form-control extended_date datepick"
                                                    readonly="" maxlength="200" id="extended_date"
                                                    value="<?php echo date("d-M-Y", strtotime("+7 days")); ?>" />
                                            </div>
                                        </div>

                                        <div class=" col-md-6" style="text-align: right;margin-top: 20px;">
                                            <input type="button" id="approve_extend_capa"
                                                class="btn btn-danger btn-md approve_extend_capa"
                                                style="float :left;" value="Approve Extension">
                                        </div>
                                    <?php }

                                    if ($capaTrans->is_in_close == 1 || $capaTrans->is_closed == 1) {

                                        $not_disabled_class_close = "";
                                        if ($capaTrans->is_closed == 0) {

                                            if (
                                                $permissions->close_doc === '1' || $this->session->userdata('is_sys_admin') === '1'
                                                || $this->session->userdata('group_name') === 'Administration'
                                            ) {
                                            } else {
                                                $not_disabled_class_close = " disabled='disabled' ";
                                            }
                                        } else {
                                            $not_disabled_class_close = " disabled='disabled' ";
                                        }
                                        //                                            echo "..." . $capaTrans->is_closed . "..." . $capaTrans->capa_text . "..." . $not_disabled_class_close;
                                    ?>
                                        <div class="save_close_decision_inputs">

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="close_action_complete" class="control-label">All
                                                        actions
                                                        completed and satisfactory, and supporting evidence
                                                        included?</label>
                                                    <div>
                                                        <label class="checkbox-inline">
                                                            <input type="radio"
                                                                name="close_action_complete_<?php echo $capaTrans->id; ?>"
                                                                class="close_action_complete"
                                                                value="1" <?php echo $not_disabled_class_close; ?>
                                                                <?php if ($capaTrans->close_action_complete == 1) echo "checked"; ?>>
                                                            Yes
                                                        </label>
                                                        <label class="checkbox-inline">
                                                            <input type="radio"
                                                                name="close_action_complete_<?php echo $capaTrans->id; ?>"
                                                                class="close_action_complete"
                                                                value="0" <?php echo $not_disabled_class_close; ?>
                                                                <?php if ($capaTrans->close_action_complete == 0) echo "checked"; ?>>
                                                            No
                                                        </label>


                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="close_additional_action" class="control-label">Additional
                                                        impact/further actions completed and follow-up satisfactory
                                                        (if
                                                        applicable)?</label>
                                                    <div>
                                                        <label class="checkbox-inline">
                                                            <input type="radio"
                                                                name="close_additional_action_<?php echo $capaTrans->id; ?>"
                                                                class="close_additional_action"
                                                                value="1" <?php echo $not_disabled_class_close; ?>
                                                                <?php if ($capaTrans->close_additional_action == 1) echo "checked"; ?>>
                                                            Yes
                                                        </label>
                                                        <label class="checkbox-inline">
                                                            <input type="radio"
                                                                name="close_additional_action_<?php echo $capaTrans->id; ?>"
                                                                class="close_additional_action"
                                                                value="0" <?php echo $not_disabled_class_close; ?>
                                                                <?php if ($capaTrans->close_additional_action == 0) echo "checked"; ?>>
                                                            No / N/A
                                                        </label>


                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="close_extension" class="control-label">Extension
                                                        Request
                                                        Attached / Approved?</label>
                                                    <div>
                                                        <?php
                                                        $checkedyes = "";
                                                        $checkedno = "";
                                                        if ($capaTrans->is_extended == 1) {
                                                            $checkedyes = "checked";
                                                            $checkedno = "";
                                                        } else {
                                                            $checkedyes = "";
                                                            $checkedno = "checked";
                                                        }
                                                        ?>

                                                        <label class="checkbox-inline">
                                                            <input type="radio"
                                                                name="close_extension_<?php echo $capaTrans->id; ?>"
                                                                class="close_extension" <?php echo $not_disabled_class_close; ?>
                                                                value="1" <?php echo $checkedyes;; ?>>
                                                            Yes
                                                        </label>
                                                        <label class="checkbox-inline">
                                                            <input type="radio"
                                                                name="close_extension_<?php echo $capaTrans->id; ?>"
                                                                class="close_extension" <?php echo $not_disabled_class_close; ?>
                                                                value="0" <?php echo $checkedno;; ?>>
                                                            No / N/A
                                                        </label>


                                                    </div>
                                                </div>
                                            </div>

                                            <div class="">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="close_effective_review_required">
                                                            Effectiveness Review required? (If Yes, add review date)
                                                        </label>
                                                        <div>
                                                            <label class="checkbox-inline">
                                                                <input type="radio"
                                                                    name="close_effective_review_required_<?php echo $capaTrans->id; ?>"
                                                                    class="close_effective_review_required"
                                                                    value="1"
                                                                    <?php echo $not_disabled_class_close; ?>
                                                                    <?php if ($capaTrans->close_effective_review_required == 1) echo "checked"; ?>>
                                                                Yes
                                                            </label>
                                                            <label class="checkbox-inline">
                                                                <input type="radio"
                                                                    name="close_effective_review_required_<?php echo $capaTrans->id; ?>"
                                                                    class=" close_effective_review_required"
                                                                    value="0"
                                                                    <?php echo $not_disabled_class_close; ?>
                                                                    <?php if ($capaTrans->close_effective_review_required == 0) echo "checked"; ?>>
                                                                No / N/A
                                                            </label>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 close_effective_review_date_show <?php if ($capaTrans->close_effective_review_required == 0) echo "hidden"; ?>">
                                                    <div class="form-group">
                                                        <?php
                                                        $close_effective_review_date = date("d-M-Y");
                                                        if ($capaTrans->close_effective_review_date != "0000-00-00 00:00:00") {
                                                            $close_effective_review_date = date("d-M-Y", strtotime($capaTrans->close_effective_review_date));
                                                        }
                                                        ?>
                                                        <label for="close_effective_review_date"
                                                            class="control-label">Effectiveness
                                                            Review Date</label>
                                                        <input id="close_effective_review_date"
                                                            name="close_effective_review_date"
                                                            placeholder="Initial Date" type="text"
                                                            <?php echo $not_disabled_class_close; ?>
                                                            class="form-control datepick close_effective_review_date  "
                                                            readonly
                                                            value="<?php echo $close_effective_review_date; ?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="close_effective_review_comment"
                                                        class="control-label">Comments (N/A if not
                                                        applicable):</label>
                                                    <textarea id="close_effective_review_comment"
                                                        name="close_effective_review_comment" <?php echo $not_disabled_class_close; ?>
                                                        class="form-control  close_effective_review_comment"><?php echo $capaTrans->close_effective_review_comment; ?></textarea>
                                                </div>
                                            </div>
                                            <?php
                                            if (
                                                $permissions->close_doc === '1' || $this->session->userdata('is_sys_admin') === '1'
                                                || $this->session->userdata('group_name') === 'Administration'
                                            ) {

                                            ?>
                                                <div class="col-md-12" style="text-align: right;float:right;">
                                                    <div class="form-group">
                                                        <button type="button" <?php echo $not_disabled_class_close; ?>
                                                            class="btn btn-success btn-lg close_capa_entry" <?php if ($capaTrans->is_closed == 1) echo "disabled"; ?>
                                                            id="close_capa_entry_1">
                                                            Close Entry
                                                        </button>

                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?php
                                            if (
                                                $permissions->close_doc === '1' || $this->session->userdata('is_sys_admin') === '1'
                                                || $this->session->userdata('group_name') === 'Administration'
                                            ) {
                                                //                                                    echo "...".$capaTrans->close_effective_review_required."....".$capaTrans->effective_reviewed_by;
                                                if ($capaTrans->close_effective_review_required == 1 && $capaTrans->effective_reviewed_by == 0) {
                                                    $effective_disabled = " ";
                                                } else {
                                                    $effective_disabled = " effective_disabled ";
                                                }
                                                //                                                    echo ".... dis..".$effective_disabled;
                                            ?>

                                                <div class="col-md-12 <?php if ($capaTrans->is_closed == 0) echo 'hidden'; ?>">
                                                    <legend>Effectiveness Check</legend>
                                                </div>
                                                <div class="close_effective_review <?php if ($capaTrans->is_closed == 0) echo 'hidden'; ?>">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="close_comment" class="control-label">Comments
                                                                (N/A if not
                                                                applicable):</label>
                                                            <textarea id="effective_reviewed_comment"
                                                                name="effective_reviewed_comment"
                                                                class="form-control effective_reviewed_comment <?php echo $effective_disabled; ?>"><?php echo $capaTrans->effective_reviewed_comment; ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6" style="float: left;">
                                                        <div class="form-group">
                                                            <label for="close_effective_review_docs"
                                                                class="control-label">Attachment or
                                                                Reference</label>
                                                            <input type="text" style="display: none;"
                                                                name="close_effective_review_docs_count[]"
                                                                value="0"
                                                                class="close_effective_review_docs_count">
                                                            <input name="close_effective_review_docs[]"
                                                                placeholder="Attachment or Reference"
                                                                type="file"
                                                                class="form-control close_effective_review_docs  <?php echo $effective_disabled; ?>"
                                                                multiple="">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6" style="float: left;">
                                                        <div class="form-group">
                                                            <button type="button"
                                                                class="btn btn-success btn-lg save_close_effective_review <?php echo $effective_disabled; ?>"
                                                                id="save_close_effective_review"
                                                                style="margin-top: 15px;">
                                                                Save Effectiveness Review
                                                            </button>

                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <?php
                                                        $target_dir = $capa_upload_dir;
                                                        if ($capa_upload_dir_has_transaction_dir == 1) {
                                                            $target_dir .= "/" . $capa_upload_dir_transaction_id;
                                                        }
                                                        $target_dir .= "/effectiveness_files";
                                                        if (is_dir($target_dir)) {
                                                            $files = array_diff(scandir($target_dir), array('.', '..'));
                                                            //                                    echo "<pre>" . print_r($files, true) . "</pre>";
                                                            if (count($files) > 0) {
                                                                foreach ($files as $downloadFile) {
                                                                    $file_url = site_url() . "/" . $target_dir . "/" . $downloadFile;
                                                                    echo "<br /><br /><div><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . $file_url . "'>" . $downloadFile . "</a>  "
                                                                        . " <input type='button'  data-url='" . $file_url . "' value='Download' class='btn btn-success download_file' />";
                                                                }
                                                            }
                                                        }
                                                        ?>
                                                        <input type="hidden" id="target_id" name="target_id"
                                                            class="target_dir"
                                                            value="<?php echo $target_dir; ?>">
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>

                                    <?php } ?>

                                <?php
                                } else { ?>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">CAPA Close Date</label>
                                            <input type="text" name="capa_close_date[]"
                                                class="form-control capa_close_date datepick"

                                                readonly="" maxlength="200" id="capa_close_date"
                                                value="<?php echo $closeDate; ?>" disabled />

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">CAPA Close Comment</label>
                                            <textarea disabled class="form-control capa_close_comment"
                                                id="capa_close_comment"
                                                name="capa_close_comment"><?php echo $capaTrans->close_comment; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">CAPA Document</label>
                                            <input type="hidden" name="capa_files_count" value="0"
                                                class="capa_files_count" />
                                            <input type="file" class="form-control capa_files"
                                                id="capa_files" name="capa_files[]" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-12" style="text-align: right;margin-top: 20px;">
                                        <input type="button" id="close_capa"
                                            class="btn btn-success btn-md close_capa"
                                            style="float :right;" value="Close" disabled>
                                    </div>


                                <?php } ?>
                                <br />
                            </div>
                            <div class="col-md-12">
                                <?php
                                $capaFiles = $this->Capa_model->get_capa_files_from_parent_record($capaTrans->id);
                                if (count($capaFiles) > 0) {

                                    $details_files_dir = $capa_upload_dir;


                                    // echo "<pre>" . print_r($capa_master, true) . "</pre>";
                                    // echo "<pre>" . print_r($capaTrans, true) . "</pre>";
                                    // echo "<pre>" . print_r($capa_parent_table_rec, true) . "</pre>";
                                    // echo "<pre>" . print_r($capaFiles, true) . "</pre>";
                                    // echo "..." . $details_files_dir;


                                    foreach ($capaFiles as $stFile) {
                                ?>
                                        <div class="col-md-12 capa_file_list"
                                            style="float: left;text-align: left;">
                                            <?php
                                            if ($capa_upload_dir_has_transaction_dir == 1) {
                                                $file_url = base_url($details_files_dir . '/' . $stFile->ref_id . "/" . $stFile->name);
                                            } else {
                                                $file_url = base_url($details_files_dir . "/" . $stFile->name);
                                            }
                                            if (getMimeType(base_url($file_url))) {
                                                echo "<div><a  style='width:50%;  margin-right: 2%;' onclick='return false;' href='" . $file_url . "'>" . $stFile->name . "</a>  "
                                                    . " <input type='button'  data-url='" . $file_url . "' value='Download' class='btn btn-success download_file' />";
                                                //                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_capa' data-master-id='" . $capa_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   />";
                                                echo "</div> <br />";
                                            } else {
                                                echo "<div><a style='width:50%;  margin-right: 2%;'  download='" . $stFile->name . "' href='" . $file_url . "'>" . $stFile->name . "  </a> "
                                                    . " <input type='button' value='Download' class='btn btn-success download_file'  />  ";
                                                //                                            echo "<input style='margin-left:1%;' type='button' value='Delete' class='btn btn-danger delete_doc_capa' data-master-id='" . $capa_master->id . "' data-file='" . $stFile->name . "' data-id='" . $stFile->id . "'   />";
                                                echo "</div> <br />";
                                            }
                                            ?>
                                        </div>
                                <?php }
                                }
                                ?>
                            </div>

                            <hr style="width: 100%;border-top: 1px solid #7fc02c;" />
                        <?php } ?>
            </div>


            <div class="input textarea">
                <label for="review">Review</label>
                <input type="button" id="history_btn" data-toggle="collapse"
                    data-target="#review_history"
                    class="btn btn-primary history_btn"
                    style="margin-left: 50px;margin-bottom: 10px;"
                    value="History">
                <textarea id="review" name="review" class="form-control"></textarea>
                <span class="help-block err_msg"
                    style="display: none; color: #a94442;">Review Required</span>
            </div>
            <br />
            <br />
            <div class="box-footer">
                <a href="<?php echo site_url(); ?>/capa" class="btn btn-primary">Back</a>
            </div>
            </form>
        <?php }
        ?>
        <br clear="all">
        <br clear="all">
        <div class="col-md-12">

            <textarea hidden="" rows="7" readonly="" style="width:100%" id="review_history"
                name="review_history"></textarea>

            <input type="hidden" id='created_by' value="<?php echo $capa_master->created_by; ?>">
            <input type="hidden" id='user_id' value="<?php echo $this->session->userdata('id'); ?>">
            <input type="hidden" id='username' value="<?php echo $this->session->userdata('username'); ?>">
            <input type="hidden" id='edit_permission' value="<?php echo $permissions->edit_rec; ?>">
            <input type="hidden" id='user_role' value="<?php echo $this->session->userdata('group_name'); ?>">
        </div>

        <br clear="all" />

        </div>
</div>
</section><!-- /.content -->
</div><!-- /.box -->

<script type="text/javascript">
    $(document).ready(function() {

        var created_by = $('#created_by').val();
        var user_id = $('#user_id').val();
        var username = $('#username').val();
        var user_role = $('#user_role').val();
        var edit_permission = $('#edit_permission').val();


        var count = 1;
        // $('input[name="subTotal"]').each(function (key, value) {
        $.ajax({
            type: 'POST',
            url: site_url + "/capa/get_review",
            data: {
                user_id: user_id,
                id: "<?php echo $capa_master->main_capa_id; ?>"
            },
            success: function(data) {
                var data_res = $.parseJSON(data);
                console.log(data_res);

                if (data_res.length > 0) {
                    for (var i = 0; i <= data_res.length - 1; i++) {
                        $('#review_history').append('(' + count + ') ' + data_res[i].comment + ' at ' + data_res[i].created + ', \n');
                        count++;
                    }
                    var data_rev = data_res.reverse();
                    if (created_by === user_id) {
                        //                        $('#review').text(data_rev[0].comment);
                    }
                }
            }
        });

        CKEDITOR.on('instanceReady', function() {
            $.each(CKEDITOR.instances, function(instance) {
                CKEDITOR.instances[instance].setReadOnly(true);
            });
        });


        $('input').attr('readonly');
        $('input').attr('disabled', 'disabled');

        $('button').attr('readonly');
        $('button').attr('disabled', 'disabled');


        $('select').attr('readonly');
        $('select').attr('disabled', 'disabled');

        $('textarea').attr('disabled', 'disabled');
        $('textarea').attr('disabled', 'disabled');

        $('#history_btn').removeAttr('disabled');
        $('#history_btn').removeAttr('readonly');

        $('.download_file').removeAttr('disabled');
        $('.download_file').removeAttr('readonly');


        $('.close_capa').remove();
        $('button').each(function() {
            if ($(this).prop("disabled")) {
                $(this).remove();
            }
        });


    });
</script>