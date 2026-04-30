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
                <form id="capa_create" name="capa_create" method="post" accept-charset="utf-8"
                      enctype="multipart/form-data">
                    <legend>Add CAPA</legend>
                    <div class="col-md-6">
                        <div class="input text">
                            <div class="form-group">
                                <input type="hidden" name="capa_id" class="form-control"
                                       readonly="" maxlength="200" id="capa_id"
                                       value="0"/>
                                <label for="Date">Date</label>
                                <input type="text" name="capa_date" class="form-control required datepicker"
                                       id="capa_date"
                                       value="<?php echo date("d-M-Y"); ?>"
                                       readonly="" disabled/>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input text">
                            <div class="form-group">
                                <label for="">Ref No</label>
                                <input type="text" name="capa_reference_no" class="form-control required"
                                       readonly="" maxlength="200" id="capa_reference_no"
                                       value="<?php echo $capa_reference_no; ?>"/>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input text">
                            <div class="form-group">
                                <label for="">Status</label>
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
                                <label for="">Related Ref. No</label>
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
                                <textarea class="form-control required" id="main_description" name="main_description"></textarea>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <legend>Immediate Action Plan Details</legend>
                        </div>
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
                        </div>
                        <div class="main_change_plan">
                            <div class="change_plan_block">

                                <div class="col-md-12">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="action_plan" class="control-label">Action Plan</label>
                                            <input name="action_plan[]" placeholder="Action Plan" type="text"
                                                   class="form-control action_plan required"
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
                                                      class="form-control action_verification_comment" readonly

                                                      aria-describedby="action_verification_commentHelpBlock"></textarea>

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
                                                   class="form-control datepicker due_date required" readonly
                                            >

                                        </div>
                                    </div>
                                    <div class="col-md-6" style="float: left;">
                                        <div class="form-group">
                                            <label for="change_attachment" class="control-label">Attachment or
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

                                        <hr style="width: 100%;border-top: 1px solid #b1b0b0;"/>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12" style="float: right;text-align: right;">
                            <input type="button" id="add_change_action" value="Add Action"
                                   class="btn btn-success add_change_action">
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
                                                <input type="text" class="form-control  capa_action"
                                                       name="capa_action[]"
                                                       value=""/>
                                            </div>
                                        </div>
                                        <div class="col-md-6" style="display: none;">
                                            <div class="form-group">
                                                <label for="capa_description" class="control-label">Description</label>
                                                <textarea name="capa_description[]" cols="40"
                                                          rows="5"
                                                          class="form-control capa_description"

                                                          aria-describedby="capa_descriptionHelpBlock"></textarea>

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
                                <div class="capa_block" style="min-height: 200px;">
                                    <div class="col-md-12">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="capa_action" class="control-label">CAPA Details</label>
                                                <input type="text" class="form-control required capa_action"
                                                       name="capa_action[]"
                                                       value=""/>
                                            </div>
                                        </div>
                                        <div class="col-md-6 hidden">
                                            <div class="form-group">
                                                <label for="capa_description" class="control-label">Description</label>
                                                <textarea name="capa_description[]" cols="40"
                                                          rows="5"
                                                          class="form-control capa_description" required

                                                          aria-describedby="capa_descriptionHelpBlock"></textarea>

                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="capa_owner" class="control-label">Action Assigned To</label>
                                                <select class="form-control capa_owner required" name="capa_owner[]"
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
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="closure_date" class="control-label">Target Closure
                                                    Date.</label>
                                                <input type="text" class="form-control required datepicker closure_date"
                                                       readonly=""
                                                       name="closure_date[]" value=""/>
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

                                    </div>

                                    <hr style="width: 100%;border-top: 1px solid #b1b0b0;">
                                </div>
                            </div>

                            <div class="col-md-12" style="text-align: right">
                                <input type="text" style="display: none" value="0" id="has_capa" name="has_capa">
                                <input type="button" value="ADD CAPA" id="add_capa"
                                       class="btn btn-success add_capa"/>
                            </div>
                        </div>
                        <hr style="width: 100%;border-top: 1px solid #b1b0b0;">
                        <div class="col-md-12">
                            <input type="submit" class="btn btn-sm btn-success create_capa_record" value="Create"
                                   name="create_capa_record" id="create_capa_record">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>


<script type="text/javascript">
    $(document).ready(function () {

        $('body').on('focus', ".datepicker", function () {
            $(this).datetimepicker({
                format: "dd-M-yyyy",
                autoclose: true,
                todayHighlight: true,
                minView: 2,
                startDate: new Date()
            });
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


        $(document).on('click', "#remove_change_plan", function () {
            $(this).closest('div.change_plan_block').remove();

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

            $('#has_capa').val(1);
        });
        $(document).on('click', ".remove_capa", function () {
            $(this).closest('div.capa_block').remove();
            if ($("div.main_capa_plan .capa_block").length == 0) {
                $('#has_capa').val(0);

            }

        });
        $(document).on('click', "#create_capa_record", function (e) {
            e.preventDefault();
            var has_error = false;
            $('.required').each(function (i, obj) {
                console.log($.trim($(obj).val()));
                console.log($.trim($(obj).attr('name')));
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
                var show_change_plan = $('.show_change_plan').html();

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
                var form = $('#capa_create')[0];
                var formData = new FormData(form);
                $.ajax({
                    url: site_url + "/Capa/save_capa",
                    type: 'POST',
                    data: formData,
                    cache: false,
                    processData: false,
                    contentType: false,
                    success: function (data) {
                        $('.show_change_plan').html(show_change_plan);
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
                                window.location = data.redirect;
                            }, 1500);
                        } else {
                            $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving CAPA Please try again later.</h4></div>");
                        }
                    }
                });
            }
        });
    });
</script>