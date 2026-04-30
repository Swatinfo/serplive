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
    .datepicker td, .datepicker th {
        width: 38px !important;
    }
    .multiselect-container>li {
        padding: 1px !important;
    }
    .multiselect-container {
        width: 760px;
    }
    .multiselect-container>li {
        padding: 1px !important;
        float: left;
        width: 250px;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Training's
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="training_add" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <!--<div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>-->

                    <div class="form-group">
                        <legend>Add Training</legend>
                        <div class="input text required">
                            <label for="training_type">Type</label>
                            <select name="training_type" class="form-control" id="training_type">
                                <option value=""> - - - - - SELECT - - - - - </option>
                                <option value="1" data-type="sop_master" data-field="ref_no">SOP</option>
                                <option value="2" data-type="other" data-field="other">Refresher</option>
                            </select>
                        </div>
                    </div>
                    <br>

                    <div class="input text refrence_no">
                        <label for="refrence_no">Reference No.</label>
                        <select name="refrence_no" class="form-control" id="refrence_no">
                            <option value=""> - - - - - SELECT - - - - - </option>
                        </select>
                    </div>
                    <br>
                    <div class="input text version">
                        <label for="version">Reference Version.</label>
                        <select name="version" class="form-control" id="version">
                            <option value=""> - - - - - SELECT - - - - - </option>
                        </select>
                    </div>
                    <br>


                    <div class="input text refrence_no_other" style="display:none;">
                        <label for="refrence_no_other">Reference No.</label>
                        <input class="form-control" type="text" id="refrence_no_other" name="refrence_no_other" value="" />
                    </div>
                    <br>
                    <div class="input text version_other" style="display: none;">
                        <label for="version_other">Reference Version.</label>
                        <input class="form-control" type="text" id="version_other" name="version_other" value="" />

                    </div>
                    <br>
                    <div class="input text training_name">
                        <label for="training_name">Training Name</label>
                        <input type="text" name="training_name" class="form-control" required="required" id="training_name" />
                    </div>
                    <br>
                    <div class="input text required">
                        <label for="users">Training Users</label>
                        <select name="users[]" class="form-control multiselect-ui" id="users"  multiple="multiple" required="">
                            <!--<option value=""> - - - - - SELECT - - - - - </option>-->
                            <?php
                            foreach ($users as $user) {
                                ?>
                                <option  value="<?php echo $user->id; ?>"><?php echo $user->username . " - " . $user->department_name; ?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    <br>
                    <div class="input text required">
                        <label for="target_date">Target Date</label>
                        <input type="text" name="target_date" class="form-control" required="required" id="target_date" />
                    </div>
                    <br />
                    <div class="input text required">
                        <label for="training_files">Training Files</label>
                        <input type="file" id="training_files" name="training_files" class="form-control" multiple>
                    </div>
            </div>
            <div class="box-footer">
                <input type="text" class="hidden" id="training_id" name="training_id" />
                <a href="<?php echo site_url(); ?>/training" class="btn btn-primary">Back</a> 
                <button class="btn btn-success" type="button" class="add" id="add">Submit</button>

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
    $(document).ready(function ()
    {

        $('.multiselect-ui').multiselect({
            includeSelectAllOption: true
        });

        $('#target_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
        });


        /* JQUERY VALIDATIONS */
        $('#training_add').validate({
//            ignore: [],
            rules:
                    {
                        training_type: {
                            required: true
                        },
                        refrence_no: {
                            required: true
                        },
                        version: {
                            required: true
                        },
                        refrence_no_other: {
                            required: true
                        },
                        version_other: {
                            required: true
                        },
                        training_name: {
                            required: true
                        },
                        target_date: {
                            required: true
                        }
                    },
            messages: {
                training_type: {
                    required: "Please select training type"
                },
                refrence_no: {
                    required: "Reference number can not be blank"
                },
                version: {
                    required: "Version can not be blank"
                },
                refrence_no_other: {
                    required: "Reference number can not be blank"
                },
                version_other: {
                    required: "Version can not be blank"
                },
                training_name: {
                    required: "Training name can not be blank"
                },
                target_date: {
                    required: "Training date can not be blank"
                }
            },
            highlight: function (element)
            {
                $(element).closest('div').addClass('has-error');
            },
            unhighlight: function (element)
            {
                $(element).closest('div').removeClass('has-error');
            },
            errorElement: 'span',
            errorClass: 'has-error',
            errorPlacement: function (error, element)
            {
                if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else {
                    error.insertAfter(element);
                }
            }
        });
        $('#training_type').change(function () {
            var type = $('option:selected', this).attr('data-type');
            var field = $('option:selected', this).attr('data-field');
            if ($('option:selected', this).val() !== "1") {
                $('.refrence_no').hide();
                $('.version').hide();
                $('.refrence_no_other').show();
                $('.version_other').show();
            } else {
                $('.version').show();
                $('.refrence_no').show();
                $('.refrence_no_other').hide();
                $('.version_other').hide();

            }
            $.ajax({
                type: 'POST',
                url: site_url + "/training/get_ref_no",
                data: {
                    'type': type,
                    'field': field
                },
                success: function (data)
                {
                    $('#refrence_no').html(data);
                }
            });
        });
        $('#refrence_no').change(function () {
            $.ajax({
                type: 'POST',
                url: site_url + "/training/get_ref_no_version",
                data: {
                    'type': $('#training_type').val(),
                    'ref_no': $('#refrence_no').val()
                },
                success: function (data)
                {
                    $('#version').html(data);
                }
            });
        });

        $('#version').change(function () {
            var version = $(this).val();
            $.ajax({
                type: 'POST',
                url: site_url + "/training/get_training_name",
                data: {
                    'ref_no': $('#refrence_no').val(),
                    'version': version,
                },
                success: function (data)
                {
                    $('#training_name').val(data);
                }
            });
        });

        $("#add").on("click", function (e)
        {

            if ($("#training_add").valid())
            {



                e.preventDefault();
                var formData = new FormData();
                jQuery.each(jQuery('#training_files')[0].files, function (i, file) {
                    formData.append('files[' + i + ']', file);
                });
                formData.append('postdata', $("#training_add").serialize());

                $.ajax(
                        {
                            url: site_url + "/training/save_training",
                            type: 'POST',
                            data: formData,
                            cache: false,
                            processData: false,
                            contentType: false,
                            success: function (data)
                            {
                                $('#loading').hide();
//                                alert(data);
                                data = $.parseJSON(data);
                                if (data.status == 'TRUE')
                                {

                                    $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                                    $("html, body").animate({scrollTop: 0}, "slow");
                                    setTimeout(function () {
                                        window.location = site_url + '/training/edit_training/' + data.training_id;
//                                        $('#training_id').val(data.training_id);
                                    }, 3000);

                                } else
                                {
                                    $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving training Please try again later.</h4></div>");
                                }
                            }
                        });
            } else
                return false;
        });
    });
</script>