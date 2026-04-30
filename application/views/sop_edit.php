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

    .datepicker td, .datepicker th {
        width: 38px !important;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            SOP's
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="sop_edit" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <!--<div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>-->
                    <?php
                    if (!empty($sops)) {
                    $sop = $sops[0];
                    $sop_transaction = array();
                    if (!empty($sop_transactions)) {
                        $sop_transaction = $sop_transactions[0];
                    }
                    ?>
                    <div class="form-group">
                        <legend>Edit SOP</legend>
                        <div class="input text required">
                            <label for="department">Department</label>

                            <label for="department">Department</label>

                            <select name="department" class="form-control multiselect-ui" id="department" readonly="">
                                <option value=""> - - - - - SELECT - - - - -</option>


                                <?php
                                foreach ($departments as $grp) {
                                    if ($grp->name == "System Administrator") {
                                        continue;
                                    }
                                    $selected = "";
                                    if ($grp->id == $sop->department) {
                                        $selected = "selected=''";
                                    }
                                    $data_val = explode(" ", $grp->name);
                                    if (count($data_val) > 2) {
                                        $data_val = strtoupper(substr($data_val[0], 0, 1) . substr($data_val[2], 0, 1));
                                    } else {
                                        $data_val = strtoupper(substr($data_val[0], 0, 1) . substr($data_val[1], 0, 1));
                                    }
                                    ?>
                                    <option <?php echo $selected; ?> data-val="<?php echo $data_val; ?>"
                                                                     value="<?php echo $grp->id; ?>"><?php echo $grp->name; ?></option>
                                    <?php
                                }
                                ?>


                            </select>

                        </div>
                    </div>
                    <br>
                    <div class="input password required">
                        <label for="reference_no">Ref No.</label>
                        <?php
                        $ref_number = $sop->ref_no;
                        ?>
                        <input type="text" name="reference_no" class="form-control" required="required"
                               id="reference_no" value="<?php echo $ref_number; ?>" readonly=""/>
                    </div>
                    <br/>
                    <div class="input allow_out_of_office required">

                        <label for="sop_version">Version</label>
                        <input type="text" name="sop_version" class="form-control" required="required" id="sop_version"
                               readonly="1" value="<?php echo $sop->version; ?>" readonly/>

                    </div>
                    <br>
                    <div class="input allow_out_of_office required">

                        <label for="sop_title">Title</label>
                        <input type="text" name="sop_title" class="form-control" value="<?php echo $sop->sop_title; ?>"
                               required="required" id="sop_title"/>

                    </div>
                    <br>
                    <div class="input textarea required">
                        <label for="purpose">Purpose / Objective</label>
                        <?php echo $this->ckeditor->editor("purpose", $sop_transaction->purpose); ?>
                    </div>
                    <br/>
                    <div class="input textarea required">
                        <label for="scope">Scope</label>
                        <?php echo $this->ckeditor->editor("scope", $sop_transaction->scope); ?>
                    </div>
                    <br/>
                    <div class="input textarea required">
                        <label for="responsibility">Responsibility</label>
                        <?php echo $this->ckeditor->editor("responsibility", $sop_transaction->responsibility); ?>
                    </div>
                    <br/>
                    <div class="input textarea required">
                        <label for="procedure">Procedure</label>
                        <?php echo $this->ckeditor->editor("procedure", $sop_transaction->procedure); ?>
                    </div>
                    <br/>
                    <div class="input textarea required">
                        <label for="definitions">Definitions</label>
                        <?php echo $this->ckeditor->editor("definitions", $sop_transaction->definition); ?>
                    </div>
                    <br/>


                    <div class="input textarea required">
                        <label for="references">References</label>
                        <?php echo $this->ckeditor->editor("references", $sop_transaction->references); ?>
                    </div>
                    <br/>
                    <div class="input textarea">
                        <label for="stationary">Stationary</label>
                        <textarea id="stationary" name="stationary"
                                  class="form-control"><?php echo $sop->stationary; ?></textarea>
                        <input type="file" id="stationary_files" name="stationary_files" class="form-control" multiple>
                        <?php
                        //                            print_r($sop_documents);
                        if (!empty($sop_documents)) {
                            foreach ($sop_documents as $key => $sop_document) {
                                if (getMimeType(base_url('uploads/SOP' . $sop->id . '/' . $sop_document->name))) {
                                    echo "<div class='row col-md-12 download_date'> <a  onclick='return false;' href='" . base_url('uploads/SOP/' . $sop->id . '/' . $sop_document->name) . "'>" . $sop_document->name . "</a>  <input type='button'  data-url='" . base_url('uploads/SOP' . $sop->id . '/' . $sop_document->name) . "' value='Download' class='btn btn-success download_file' />  ";
                                    if ($sop->is_approved == 1 || $sop->is_edit == 1) {
                                        echo "<a href='#' class='delete_sop_doc btn btn-danger' data-id='" . $sop_document->id . "'>Delete </a> ";
                                    }
                                    echo "</div>";
                                } else {
                                    echo "<div class='row col-md-12 download_date'> <a  download='" . $sop_document->name . "' href='" . base_url('uploads/SOP/' . $sop->id . '/' . $sop_document->name) . "'>" . $sop_document->name . "  <input type='button' value='Download' class='btn btn-success'  /></a>";
                                    if ($sop->is_approved == 1 || $sop->is_edit == 1) {
                                        echo "<a href='#' class='delete_sop_doc btn btn-danger' data-id='" . $sop_document->id . "'>Delete </a>";
                                    }
                                    echo "</div>";
                                }
                            }
                        }
                        ?>
                    </div>
                    <br/>

                    <div class="input textarea">
                        <table class="table table-bordered" id="revision_history">
                            <caption>Revision History</caption>
                            <tr>
                                <th>Revision No</th>
                                <th>Effective Date</th>
                                <th>Revision Summary</th>
                                <th>Action</th>
                            </tr>
                            <?php if (($sop->is_in_review === '0' && $sop->is_in_review === '0' && $sop->is_in_for_approvel == "0")) { ?>
                                <tr>
                                    <td>
                                        <input type="text" onkeyup="if (/\D/g.test(this.value))
                                                        this.value = this.value.replace(/\D/g, '')" id="revision_no"/>
                                        <label class="hidden" style="color:red;font-size: 12px;">Revision no is
                                            required.</label>
                                    </td>
                                    <td>
                                        <?php
                                        $disabled = "";
                                        if (!empty($sop_revisions)) {
                                            $disabled = "disabled";
                                        }
                                        if ($sop->is_in_review == 0 && $sop->is_in_for_approvel == 0) {
                                            $disabled = "";
                                        }
                                        ?>
                                        <input type="text" id="effect_date" <?php echo $disabled; ?>/>

                                    </td>
                                    <td>
                                        <textarea id="revision_text" cols="25"></textarea>
                                        <label class="hidden" style="color:red;font-size: 12px;">Revision text is
                                            required.</label>
                                        <input type='text' id='revision_prepared_by' class="hidden"
                                               value='<?php echo $this->session->userdata('id'); ?>'/>
                                        <input type='text' id='revision_prepared_on' class="hidden"
                                               value='<?php echo date('Y-m-d H:i:s'); ?>'/>
                                    </td>
                                    <td>
                                        <input type="button" id="add_revision" value="Add Revision"
                                               class="btn btn-success"/>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php
                            foreach ($sop_revisions as $revision) {
                                $revision_date = "";
                                if ($revision->effective_date != "0000-00-00") {
                                    $revision_date = date('d-M-Y', strtotime($revision->effective_date));
                                }
                                $num_padded = sprintf("%02d", $revision->revision_no);
//                                    echo $num_padded;
                                ?>
                                <tr>
                                    <td><input type='text' name='revision_nos[]' readonly='readonly'
                                               value='<?php echo $num_padded; ?>'/></td>
                                    <td><input type='text' name='revision_dates[]' readonly='readonly'
                                               value='<?php echo $revision_date; ?>'/></td>
                                    <td><input type='text' name='revision_texts[]' readonly='readonly'
                                               value='<?php echo $revision->summary; ?>'/>
                                        <input type='text' name='revision_prepared_by[]' class="hidden"
                                               value='<?php echo $revision->prepared_by; ?>'/>
                                        <input type='text' name='revision_prepared_on[]' class="hidden"
                                               value='<?php echo $revision->prepared_on; ?>'/>
                                    </td>

                                    <?php if (($sop->is_in_review === '0' && $sop->is_in_review === '0' && $sop->is_in_for_approvel == "0")) { ?>
                                        <td><input type="button" class="delete_revision" value="Delete Revision"
                                                   data-record="<?php echo $revision->id; ?>"/></td>
                                    <?php } ?>
                                </tr>
                            <?php } ?>
                        </table>
                    </div>
                    <br/>


                    <div class="box-footer">

                        <input type="text" class="hidden" id="sop_id" name="sop_id" value="<?php echo $sop->id; ?>"/>
                        <input type="text" class="hidden" id="sop_transction_id" name="sop_transction_id"
                               value="<?php echo $sop_transaction->id; ?>"/>


                        <?php
                        $user_id = $this->session->userdata('id');
                        if ($sop->is_in_review == 0 && $sop->is_in_for_approvel == 0) {
                            ?>
                            <br/><br/>
                            <div class="input textarea">
                                <label for="review">Review</label>
                                <input type="button" id="history_btn" data-toggle="collapse"
                                       data-target="#review_history" class="btn btn-primary  history_btn"
                                       style="margin-left: 50px;margin-bottom: 10px;" value="History">
                                <textarea id="review" name="review" class="form-control"></textarea>
                                <span class="help-block err_msg"
                                      style="display: none; color: #a94442;">Review Required</span>
                            </div>
                            <br/>
                            <?php
//                                print_r($permissions);
                            if ($sop->is_in_review == 0 && $sop->is_in_for_approvel == 0 && $permissions->edit_rec == 1) {
                                ?>
                                <a href="<?php echo site_url(); ?>/sop" class="btn btn-primary">Back</a>
                                <button class="btn btn-success" type="button" class="add" id="add">Submit</button>
                                <?php if (($sop->is_edit == 0 && $sop->is_approved == 1) || ($sop->is_edit == 1 && $sop->is_approved == 0)) { ?>
                                    <div style="float:right;">
                                        <input type="button" class="btn btn-success btn-lg" id="send_for_review"
                                               value="Send for Review"/>
                                    </div>
                                <?php } ?>
                            <?php } else { ?>
                                <a href="<?php echo site_url(); ?>/sop" class="btn btn-primary">Back</a>
                                <div style="float:right;">
                                    <?php if (($sop->is_edit == 0 && $sop->is_approved == 1) || ($sop->is_edit == 1 && $sop->is_approved == 0)) { ?>
                                        <input type="button" class="btn btn-success btn-lg" id="send_for_review"
                                               value="Send for Review"/>
                                    <?php } ?>
                                </div>
                                <?php
                            }
                        }
                        //                            print_r($permissions);
                        if ($sop->is_in_review == 1 && ($sop->created_by != $user_id || $user_id == 1) && $permissions->review_doc == 1) {
                            ?>
                            <br/><br/>
                            <div class="input textarea">
                                <label for="review">Review</label>
                                <input type="button" id="history_btn" data-toggle="collapse"
                                       data-target="#review_history" class="btn btn-primary history_btn"
                                       style="margin-left: 50px;margin-bottom: 10px;" value="History">
                                <textarea id="review" name="review" class="form-control"></textarea>
                                <span class="help-block err_msg"
                                      style="display: none; color: #a94442;">Review Required</span>
                            </div>
                            <br/>
                            <a href="<?php echo site_url(); ?>/sop" class="btn btn-primary">Back</a>
                            <div style="float:right;">
                                <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                       class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                <input type="button" id="send_for_approve"
                                       class="btn btn-success btn-lg send_for_approve"
                                       style="float :right;margin-right: 100px" value="Send For Approval">
                            </div>
                            <?php
                        }

                        if ($sop->is_in_for_approvel == 1 && $permissions->approve_doc == 1 && ($this->session->userdata('group_name') == "QA" || $this->session->userdata('group_name') == "Administration" || $user_id == 1) && ($sop->created_by != $user_id || $user_id == 1)) {
                            ?>
                            <br/><br/>
                            <div class="input textarea">
                                <label for="review">Review</label>
                                <input type="button" id="history_btn" data-toggle="collapse"
                                       data-target="#review_history" class="btn btn-primary  history_btn"
                                       style="margin-left: 50px;margin-bottom: 10px; " value="History">
                                <textarea id="review" name="review" class="form-control"></textarea>
                                <span class="help-block err_msg"
                                      style="display: none; color: #a94442;">Review Required</span>
                            </div>
                            <br/>
                            <a href="<?php echo site_url(); ?>/sop" class="btn btn-primary">Back</a>
                            <div style="float:right;">
                                <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                                       class="btn btn-danger btn-lg complete_review" value="Send It Back">
                                <input type="button" id="confirm_review" class="btn btn-success btn-lg confirm_review"
                                       style="float :right;margin-right: 100px" value="Approve">
                            </div>
                        <?php } ?>
                        <div class="col-md-12">
                            <br clear="all">
                            <textarea hidden="" rows="7" readonly="" style="" cols="100" id="review_history"
                                      name="review_history"></textarea>
                        </div>
                        <br clear="all"/>


                        <input type="hidden" id='is_in_review' value="<?php echo $sop->is_in_review; ?>">
                        <input type="hidden" id='created_by' value="<?php echo $sop->created_by; ?>">
                        <input type="hidden" id='user_id' value="<?php echo $this->session->userdata('id'); ?>">
                        <input type="hidden" id='username' value="<?php echo $this->session->userdata('username'); ?>">
                        <input type="hidden" id='is_in_for_approvel' value="<?php echo $sop->is_in_for_approvel; ?>">
                        <input type="hidden" id='is_approved' value="<?php echo $sop->is_approved; ?>">
                        <input type="hidden" id='is_previous_approved'
                               value="<?php echo $sop->is_previous_approved; ?>">
                        <input type="hidden" id='edit_permission' value="<?php echo $permissions->edit_rec; ?>">
                        <input type="hidden" id='user_role'
                               value="<?php echo $this->session->userdata('group_name'); ?>">
                    </div>
            </div>
            <?php
            }
            ?>
            </form>
        </div>
</div>
</section>
<!-- /.content -->
</div>
<div class="loading">Loading&#8230;</div>
<!-- /.box -->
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
<script type="text/javascript">
    $(document).ready(function () {

        var is_in_review = $('#is_in_review').val();
        var is_approved = $('#is_approved').val();
        var created_by = $('#created_by').val();
        var user_id = $('#user_id').val();
        var username = $('#username').val();
        var is_in_for_approvel = $('#is_in_for_approvel').val();
        var is_previous_approved = $('#is_previous_approved').val();
        var user_role = $('#user_role').val();
        var edit_permission = $('#edit_permission').val();


        $('#effect_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
        });
        $('.delete_revision').click(function (e) {
            var id = $(this).attr('data-record');
            var obj = $(this);
            swal({
                title: "Are you sure?",
                text: "You will not be able recover this record",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes delete it!",
                closeOnConfirm: false
            }, function () {

                $.ajax(
                    {
                        type: "POST",
                        url: site_url + "/sop/delete_sop_revision",
                        data: {
                            'id': id,
                        },
                        success: function (data) {
                            obj.closest('tr').remove();
                        }
                    });
                swal("Deleted", "Record  has been deleted.", "success");
            });
        });
        $(document).on('click', '.remove_revision', function (e) {
            $(this).closest('tr').remove();
        });
        $('#add_revision').click(function (e) {
//            $('#revision_history');
            if ($('#revision_no').val() == "") {
                $('#revision_no').closest('td').find('label').removeClass('hidden');
                return false;
            } else {
                $('#revision_no').closest('td').find('label').addClass('hidden');
            }
            if ($('#revision_text').val() == "") {
                $('#revision_text').closest('td').find('label').removeClass('hidden');
                return false;
            } else {
                $('#revision_text').closest('td').find('label').addClass('hidden');
            }
            $('#effect_date').removeAttr('disabled');
            var revision_no = $('#revision_no').val();
            var revision_date = $('#effect_date').val();
            var revision_text = $('#revision_text').val();
            var revision_prepared_by = $('#revision_prepared_by').val();
            var revision_prepared_on = $('#revision_prepared_on').val();
            var markup = "<tr><td><input type='text' name='revision_nos[]' readonly='readonly' value='" + revision_no + "'></td>";
            markup += "<td><input type='text' name='revision_dates[]' readonly='readonly' value='" + revision_date + "'></td>";
            markup += "<td><input type='text' name='revision_texts[]' readonly='readonly' value='" + revision_text + "'></td>";
            markup += "<td><input type='text' name='revision_prepared_by[]' class='hidden' readonly='readonly' value='" + revision_prepared_by + "'></td>";
            markup += "<td><input type='text' name='revision_prepared_on[]' class='hidden' readonly='readonly' value='" + revision_prepared_on + "'></td>";
            markup += "<td><input type='button' class='remove_revision' value='Remove Revision' ></td></tr>";
            $('#revision_history').append(markup);
            e.preventDefault();
            $('#revision_no').val('');
            $('#effect_date').val('');
            $('#revision_text').val('');

            if (is_in_review == 1 || is_in_for_approvel == 1) {
                $('#effect_date').attr("disabled", true);
            }
            return false;
        });
//        $('.multiselect-ui').multiselect({
//            includeSelectAllOption: true
//        });

        /* ckeditor needs to be at first place */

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

        /* ckeditor needs to be at first place */


        $('#send_for_review').click(function () {
            var id = $('#sop_id').val();
//            var arc_specific_reference_no = $('#arc_specific_reference_no').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'sop_master';
            var review = $('#review').val();
//            if (review != '') {
            $.ajax({
                type: 'POST',
                url: site_url + "/sop/send_for_review",
                data: {
                    'id': id,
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
                        window.location = site_url + '/sop';
                    });
                }
            });
//            } else {
//                $('.err_msg').show();
//            }
        });
        $('#complete_review').click(function () {
            var id = $('#sop_id').val();
            var review = $('#review').val();
//            var arc_specific_reference_no = $('#arc_specific_reference_no').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'sop_master';
            if (review != '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "/sop/send_it_back",
                    data: {
                        'id': id,
                        'is_previous_confirm': is_previous_confirm,
                        'type': type,
                        'ref_no': $('#reference_no').val(),
                        'review': review
                    },
                    success: function (data) {
                        swal({
                            title: "Success",
                            text: 'Review sent successfully.',
                            type: "success"
                        }, function () {

                            window.location = site_url + '/sop';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });
        $('#send_for_approve').click(function () {
            var id = $('#sop_id').val();
            var review = $('#review').val();
//            var arc_specific_reference_no = $('#arc_specific_reference_no').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'sop_master';
            if (review != '') {

                $.ajax({
                    type: 'POST',
                    url: site_url + "/sop/send_for_approval",
                    data: {
                        'id': id,
                        'is_previous_confirm': is_previous_confirm,
                        'type': type,
                        'ref_no': $('#reference_no').val(),
                        'review': review
                    },
                    success: function (data) {
                        swal({
                            title: "Success",
                            text: 'Sent for approval successfully.',
                            type: "success"
                        }, function () {

                            window.location = site_url + '/sop';
                        });
                    }
                });
            } else {
                $('.err_msg').show();
            }
        });
        $('#confirm_review').click(function () {
            var id = $('#sop_id').val();
            var review = $('#review').val();
//            var arc_specific_reference_no = $('#arc_specific_reference_no').val();
            var is_previous_confirm = $('#is_previous_approved').val();
            var type = 'sop_master';
            if (review != '') {


                if (is_previous_approved == 1) {
                    swal({
                        title: "Update Version?",
                        text: "Do you want to update the SOP version?",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes",
                        cancelButtonText: "No just save this version",
                        closeOnConfirm: true,
                        closeOnCancel: true
                    }, function (isConfirm) {
                        if (isConfirm) {

                            $.ajax({
                                type: 'POST',
                                url: site_url + "/sop/approve_sop",
                                data: {
                                    'id': id,
                                    'is_previous_confirm': is_previous_confirm,
                                    'type': type,
                                    'ref_no': $('#reference_no').val(),
                                    'review': review,
                                    'sop_version': $('#sop_version').val(),
                                    'update_version': 1,
                                },
                                success: function (data) {
                                    swal({
                                        title: "Success",
                                        text: 'SOP approved successfully.',
                                        type: "success"
                                    }, function () {

                                        window.location = site_url + '/sop';
                                    });
                                }
                            });
                        } else {
                            $.ajax({
                                type: 'POST',
                                url: site_url + "/sop/approve_sop",
                                data: {
                                    'id': id,
                                    'is_previous_confirm': is_previous_confirm,
                                    'type': type,
                                    'ref_no': $('#reference_no').val(),
                                    'review': review,
                                    'sop_version': $('#sop_version').val(),
                                    'update_version': 0,
                                },
                                success: function (data) {
                                    swal({
                                        title: "Success",
                                        text: 'SOP approved successfully.',
                                        type: "success"
                                    }, function () {

                                        window.location = site_url + '/sop';
                                    });
                                }
                            });
                        }
                    });
                } else {

                    $.ajax({
                        type: 'POST',
                        url: site_url + "/sop/approve_sop",
                        data: {
                            'id': id,
                            'is_previous_confirm': is_previous_confirm,
                            'type': type,
                            'ref_no': $('#reference_no').val(),
                            'review': review,
                            'sop_version': $('#sop_version').val(),
                            'update_version': 0,
                        },
                        success: function (data) {
                            swal({
                                title: "Success",
                                text: 'SOP approved successfully.',
                                type: "success"
                            }, function () {

                                window.location = site_url + '/sop';
                            });
                        }
                    });
                }
            } else {
                $('.err_msg').show();
            }
        });
        if (is_in_review == 1) {
            CKEDITOR.on('instanceReady', function () {
                $.each(CKEDITOR.instances, function (instance) {
                    CKEDITOR.instances[instance].setReadOnly(true);
                });
            });
        }
        if (is_in_for_approvel == 1) {
            CKEDITOR.on('instanceReady', function () {
                $.each(CKEDITOR.instances, function (instance) {
                    CKEDITOR.instances[instance].setReadOnly(true);
                });
            });
        }


        $.ajax({
            type: 'POST',
            url: site_url + "/sop/get_review",
            data: {
                user_id: user_id,
                id: $('#sop_id').val()
            },
            success: function (data) {
                var data_res = $.parseJSON(data);
                console.log(data_res);
                var count = 1;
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
        <?php if ($sop->training_required == 1) { ?>
        $('#left_label').css({'background-color': '#7fc02c '});
        $('#right_label').css({'background-color': '#e4e4e4'});
        <?php } else { ?>
        $('#right_label').css({'background-color': '#6c1e69'});
        $('#left_label').css({'background-color': '#e4e4e4'});
        <?php } ?>

        $('#switch_right').click(function () {
            $('#right_label').css({'background-color': '#6c1e69'});
            $('#left_label').css({'background-color': '#e4e4e4'});
        });
        $('#switch_left').click(function () {
            $('#left_label').css({'background-color': '#7fc02c '});
            $('#right_label').css({'background-color': '#e4e4e4'});
        });
        $('#effective_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
        });
        $('#next_review_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
        });
        if (is_in_review === '1' && created_by === user_id) {
            $('.doc_delete').addClass('disabled');
            $('.send_review').addClass('disabled');
        }

        /* JQUERY VALIDATIONS */
        $('#sop_edit').validate({
            ignore: [],
            rules:
                {
                    department: {
                        required: true
                    },
                    reference_no: {
                        required: true
                    },
                    sop_version: {
                        required: true
                    },
                    sop_title: {
                        required: true
                    },
                    purpose: {
                        required: true
                    },
                    scope: {
                        required: true
                    },
                    definitions: {
                        required: true
                    },
                    responsibility: {
                        required: true
                    },
                    procedure: {
                        required: true
                    },
                    references: {
                        required: true
                    },
                    revision_history: {
                        required: true
                    }
                },
            messages: {
                department: {
                    required: "Please select department"
                },
                reference_no: {
                    required: "Reference number can not be blank"
                },
                sop_version: {
                    required: "Version can not be blank"
                },
                sop_title: {
                    required: "Sop title can not be blank"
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
                revision_history: {
                    required: "Revision history can not be blank"
                }
            },
            highlight: function (element) {
                $(element).closest('div').addClass('has-error');
//                var top_val = parseFloat(($(validator.errorList[0].element).offset().top) - 25)
//                $('html, body').animate({
//                    scrollTop: top_val
//                }, 1000);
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
        $("#add").on("click", function (e) {

            if ($("#sop_edit").valid()) {


                $('#effective_date')
                e.preventDefault();
                var formData = new FormData();
                jQuery.each(jQuery('#stationary_files')[0].files, function (i, file) {
                    formData.append('files[' + i + ']', file);
                });
                formData.append('postdata', $("#sop_edit").serialize());
//                formData.append('history_text', $("#revision_history").val());

                $.ajax({
                    url: site_url + "/sop/update_sop",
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
                                window.location = site_url + '/sop';
                            }, 3000);
                        } else {
                            $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving SOP Please try again later." + data.message + "</h4></div>");
                        }
                    }
                });
            } else
                return false;
        });
        $('.download_file').click(function (e) {
            var url = $(this).attr('data-url')
            $.fileDownload(url)
                .done(function () {
                    alert('File download a success!');
                })
                .fail(function () {
                    alert('File download failed!');
                });
        });
        $('.delete_sop_doc').click(function (e) {
            e.preventDefault();
            var obj = $(this);
//            alert($(this).attr('data-id'));
            var id = $(this).attr('data-id');
            $.ajax({
                type: "POST",
                url: site_url + "/sop/delete_sop_document",
                data: {
                    'id': id,
                },
                success: function (data) {
                    obj.closest('.download_date').remove();
//                    window.location.href = window.location.href;
                }
            });
        });
    });
</script>