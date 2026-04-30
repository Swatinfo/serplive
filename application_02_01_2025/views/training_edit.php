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
                        <legend>Edit Training</legend>
                        <?php
                        $all_users = explode(",", $training_users->user_ids);
                        ?>
                        <div class="input text required">
                            <label for="training_type">Type</label>
                            <select name="training_type" class="form-control" id="training_type">
                                <option value=""> - - - - - SELECT - - - - - </option>
                                <?php
                                $t_type1 = "";
                                $t_type2 = "";
                                $process = false;
                                $display1 = "display:none;";
                                $display2 = "display:none";

                                switch ($training->type) {
                                    case "1":
                                        $t_type1 = "selected";
                                        $display1 = "";
                                        $process = true;
                                        break;
                                    case "2":
                                        $t_type2 = "selected";
                                        $display2 = "";
                                        break;
                                }
                                ?>
                                <option value="1" <?php echo $t_type1; ?>>SOP</option>
                                <option value="2" <?php echo $t_type2; ?>>Refresher</option>

                            </select>
                        </div>
                    </div>
                    <br>
                    <?php
                    ?>

                    <div class="input text refrence_no" style="<?php echo $display1; ?>">
                        <label for="refrence_no">Reference No.</label>
                        <select name="refrence_no" class="form-control" id="refrence_no">
                            <option value=""> - - - - - SELECT - - - - - </option>
                            <?php
                            foreach ($ref_nos as $ref) {
                                if ($ref->$field == $training->ref_no) {
                                    echo '<option selected value="' . $ref->$field . '">' . $ref->$field . '</option>';
                                } else {
                                    echo '<option value="' . $ref->$field . '">' . $ref->$field . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <br>

                    <div class="input text version" style="<?php echo $display1; ?>">
                        <label for="version">Reference Version.</label>
                        <select name="version" class="form-control" id="version">
                            <option value=""> - - - - - SELECT - - - - - </option>
                            <?php
                            $version = "";
                            if ($versions[0] == 0) {
                                for ($i = 0; $i <= $versions; $i++) {
                                    if ($i == $training->version) {
                                        $version = $training->version;
                                        echo '<option selected value="' . $i . '">' . $i . '</option>';
                                    } else {
                                        echo '<option value="' . $i . '">' . $i . '</option>';
                                    }
                                }
                            } else {
                                for ($i = 1; $i <= $versions; $i++) {
                                    if ($i == $training->version) {
                                        $version = $training->version;
                                        echo '<option selected value="' . $i . '">' . $i . '</option>';
                                    } else {
                                        echo '<option value="' . $i . '">' . $i . '</option>';
                                    }
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <br>
                    <div class="input text refrence_no_other" style="<?php echo $display2; ?>">
                        <label for="refrence_no_other">Reference No.</label>
                        <input class="form-control" type="text" id="refrence_no_other" name="refrence_no_other" value="<?php echo $training->ref_no; ?>" />
                    </div>
                    <br>
                    <div class="input text version_other" style="<?php echo $display2; ?>">
                        <label for="version_other">Reference Version.</label>
                        <input class="form-control" type="text" id="version_other" name="version_other" value="<?php echo $training->version; ?>" />

                    </div>
                    <br>

                    <div class="input text training_name">
                        <label for="training_name">Training Name</label>
                        <input type="text" name="training_name" class="form-control" required="required" id="training_name" value="<?php echo $training->name; ?>"/>
                    </div>
                    <br>
                    <div class="input text required">
                        <label for="users">Training Users</label>
                        <select name="users[]" class="form-control multiselect-ui" id="users"  multiple="multiple">
                            <!--<option value=""> - - - - - SELECT - - - - - </option>-->
                            <?php
                            foreach ($users as $user) {
                                if (in_array($user->id, $all_users)) {
                                    echo '<option selected  value="' . $user->id . '">' . $user->username . ' - ' . $user->department_name . '</option>';
                                } else {
                                    echo '<option  value="' . $user->id . '">' . $user->username . ' - ' . $user->department_name . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <br>
                    <div class="input text required">
                        <label for="target_date">Target Date</label>
                        <input type="text" name="target_date" class="form-control" required="required" id="target_date" value="<?php if ($training->target_date !== "0000-00-00") echo date('d-M-Y', strtotime($training->target_date)); ?>" />
                    </div>
                    <br />
                    <div class="input text required">
                        <label for="training_files">Training Files</label>
                        <input type="file" id="training_files" name="training_files" class="form-control" multiple>

                        <?php
                        //                                print_r($main_documents);
                        if (!empty($main_documents)) {
                            foreach ($main_documents as $key => $sop_document) {
                                $name = $sop_document->name;
                                $name_parts = explode("_", $name);

                                if ((count($name_parts) > 1) && $name_parts[1] == $version) {

                                    if (getMimeType(base_url('uploads/SOP' . $sop_document->ref_id . '/' . $sop_document->name))) {
                                        echo "<div class='col-md-4'><a  onclick='return false;' href='" . base_url('uploads/SOP/' . $sop_document->ref_id . '/' . $sop_document->name) . "'>" . $sop_document->name . "</a>  <input type='button'  data-url='" . base_url('uploads/SOP/' . $sop_document->ref_id . '/' . $sop_document->name) . "' value='Download' class='btn btn-success download_file' /> </div>";
                                    } else {
                                        echo "<div class='col-md-4'><a  download='" . $sop_document->name . "' href='" . base_url('uploads/SOP/' . $sop_document->ref_id . '/' . $sop_document->name) . "'>" . $sop_document->name . "  <input type='button' value='Download' class='btn btn-success'  /></a> </div>";
                                    }
                                }
                            }
                        }
                        echo "<br /><br />";
                        if (!empty($training_docs)) {
                            foreach ($training_docs as $key => $training_doc) {
                                if (getMimeType(base_url('uploads/SOP' . $training_doc->id . '/' . $training_doc->name))) {
                                    echo "<br /><a  onclick='return false;' href='" . base_url('uploads/Training/' . $training->id . '/' . $training_doc->name) . "'>" . $training_doc->name . "</a>  <input type='button'  data-url='" . base_url('uploads/SOP' . $training->id . '/' . $training_doc->name) . "' value='Download' class='btn btn-success download_file' /> <br />";
                                } else {
                                    echo "<br /><a  download='" . $training_doc->name . "' href='" . base_url('uploads/Training/' . $training->id . '/' . $training_doc->name) . "'>" . $training_doc->name . "  <input type='button' value='Download' class='btn btn-success'  /></a>  <br />";
                                }
                            }
                        }
                        ?>
                    </div>
            </div>
            <div class="box-footer">
                <input type="text" class="hidden" id="training_id" name="training_id" value="<?php echo $training->id; ?>"/>
                <input type="text" class="hidden" id="old_users" name="old_users" value="<?php echo $training_users->user_ids; ?>"/>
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
<?php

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

            }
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


//                alert();
                e.preventDefault();
                var formData = new FormData();
                jQuery.each(jQuery('#training_files')[0].files, function (i, file) {
                    formData.append('files[' + i + ']', file);
                });
                formData.append('postdata', $("#training_add").serialize());

                $.ajax(
                        {
                            url: site_url + "/training/update_training",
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