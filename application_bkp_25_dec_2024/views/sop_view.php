<!-- Content Wrapper. Contains page content -->
<style>
    .checkbox label span {
        margin-right: 10px;
    }

    .checkbox label {
        font-weight: 400 !important;

    }

    .checkbox input[type=checkbox],
    .checkbox-inline input[type=checkbox],
    .radio input[type=radio],
    .radio-inline input[type=radio] {
        position: absolute;
        margin-top: 4px \9;
        margin-left: -15px !important;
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
                <form id="sop_add" method="post" accept-charset="utf-8" enctype="multipart/form-data">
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
                            <legend>Add SOP</legend>
                            <div class="input text required">
                                <label for="department">Department</label>

                                <?php
                                $dept_value = "";
                                $sop_departments = $sop->department;
                                foreach ($departments as $grp) {
                                    if ($grp->id == $sop->department) {
                                        //                                        if ($grp->id == $sop->department) {
                                        $dept_value = $grp->name . ",";
                                    }
                                }
                                ?>

                                <input type="text" name="department" class="form-control" required="required" id="department" disabled="" value="<?php echo $dept_value; ?>" />

                            </div>
                        </div>
                        <br>
                        <div class="input password required">
                            <label for="reference_no">Ref No.</label>
                            <?php
                            $ref_number = $sop->ref_no;
                            ?>
                            <input type="text" name="reference_no" class="form-control" required="required" id="reference_no" value="<?php echo $ref_number; ?>" readonly="" />
                        </div>
                        <br />
                        <div class="input allow_out_of_office required">

                            <label for="sop_version">Version</label>
                            <input type="text" name="sop_version" class="form-control" required="required" id="sop_version" readonly="1" value="<?php echo $sop->version; ?>" readonly />

                        </div>
                        <br>
                        <div class="input textarea required">
                            <label for="purpose">Purpose / Objective</label>
                            <?php echo $this->ckeditor->editor("purpose", $sop_transaction->purpose); ?>
                        </div>
                        <br />
                        <div class="input textarea required">
                            <label for="scope">Scope</label>
                            <?php echo $this->ckeditor->editor("scope", $sop_transaction->scope); ?>
                        </div>
                        <br />
                        <div class="input textarea required">
                            <label for="responsibility">Responsibility</label>
                            <?php echo $this->ckeditor->editor("responsibility", $sop_transaction->responsibility); ?>
                        </div>
                        <br />
                        <div class="input textarea required">
                            <label for="procedure">Procedure</label>
                            <?php echo $this->ckeditor->editor("procedure", $sop_transaction->procedure); ?>
                        </div>
                        <br />
                        <div class="input textarea required">
                            <label for="definitions">Definitions</label>
                            <?php echo $this->ckeditor->editor("definitions", $sop_transaction->definition); ?>
                        </div>
                        <br />


                        <div class="input textarea required">
                            <label for="references">References</label>
                            <?php echo $this->ckeditor->editor("references", $sop_transaction->references); ?>
                        </div>
                        <br />
                        <div class="input textarea">
                            <label for="stationary">Stationary</label>
                            <textarea id="stationary" name="stationary" class="form-control"><?php echo $sop->stationary; ?></textarea>
                            <input type="file" id="stationary_files" name="stationary_files" class="form-control" multiple>
                            <?php
                            if (!empty($sop_documents)) {
                                foreach ($sop_documents as $key => $sop_document) {
                                    if (getMimeType(base_url('uploads/SOP' . $sop->id . '/' . $sop_document->name))) {
                                        echo "<br /><a  onclick='return false;' href='" . base_url('uploads/SOP/' . $sop->id . '/' . $sop_document->name) . "'>" . $sop_document->name . "</a>  <input type='button'  data-url='" . base_url('uploads/SOP' . $sop->id . '/' . $sop_document->name) . "' value='Download' class='btn btn-success download_file' /> <br />";
                                    } else {
                                        echo "<br /><a  download='" . $sop_document->name . "' href='" . base_url('uploads/SOP/' . $sop->id . '/' . $sop_document->name) . "'>" . $sop_document->name . "  <input type='button' value='Download' class='btn btn-success'  /></a>  <br />";
                                    }
                                }
                            }
                            ?>
                        </div>
                        <br />
                        <!--                        <div class="input textarea">
                            <label for="revision_history">Revision History</label>
                            <?php echo $this->ckeditor->editor("revision_history", $sop->revision_history); ?>
                        </div>-->
                        <br />
                        <div class="input text required">
                            <label for="effective_date">Effective Date</label>
                            <input type="text" name="effective_date" value="<?php if ($sop->effective_date !== "0000-00-00") echo date('d-M-Y', strtotime($sop->effective_date)); ?>" class="form-control" id="effective_date" readonly="" />
                        </div><br>
                        <div class="input text">
                            <label for="next_review_date">Next Review Date</label>
                            <input type="text" name="next_review_date" value="<?php if ($sop->next_review_date !== "0000-00-00") echo date('d-M-Y', strtotime($sop->next_review_date)); ?>" class="form-control" id="next_review_date" readonly="" />
                        </div><br>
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
    $(document).ready(function() {

        <?php if ($sop->training_required == 1) { ?>
            $('#left_label').css({
                'background-color': '#7fc02c '
            });
            $('#right_label').css({
                'background-color': '#e4e4e4'
            });
        <?php } else { ?>
            $('#right_label').css({
                'background-color': '#6c1e69'
            });
            $('#left_label').css({
                'background-color': '#e4e4e4'
            });
        <?php } ?>

        $('#switch_right').click(function() {
            $('#right_label').css({
                'background-color': '#6c1e69'
            });
            $('#left_label').css({
                'background-color': '#e4e4e4'
            });
        });
        $('#switch_left').click(function() {
            $('#left_label').css({
                'background-color': '#7fc02c '
            });
            $('#right_label').css({
                'background-color': '#e4e4e4'
            });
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

        //deal with copying the ckeditor text into the actual textarea
        CKEDITOR.on('instanceReady', function() {
            $.each(CKEDITOR.instances, function(instance) {
                CKEDITOR.instances[instance].setReadOnly(true);
            });
        });

        function CK_jQ() {
            for (instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }
        }
        /* JQUERY VALIDATIONS */
        $('#sop_add').validate({
            ignore: [],
            rules: {
                department: {
                    required: true
                },
                reference_no: {
                    required: true
                },
                sop_version: {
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
                }
            },
            highlight: function(element) {
                $(element).closest('div').addClass('has-error');
            },
            unhighlight: function(element) {
                $(element).closest('div').removeClass('has-error');
            },
            errorElement: 'span',
            errorClass: 'has-error',
            errorPlacement: function(error, element) {
                if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else {
                    error.insertAfter(element);
                }
            }
        });
        $("#add").on("click", function(e) {

            if ($("#sop_add").valid()) {



                e.preventDefault();
                var formData = new FormData();
                jQuery.each(jQuery('#stationary_files')[0].files, function(i, file) {
                    formData.append('files[' + i + ']', file);
                });
                formData.append('postdata', $("#sop_add").serialize());

                $.ajax({
                    url: site_url + "/sop/save_sop",
                    type: 'POST',
                    data: formData,
                    cache: false,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        $('#loading').hide();
                        //                                alert(data);
                        data = $.parseJSON(data);
                        if (data.status == 'TRUE') {

                            $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                            setTimeout(function() {
                                window.location = site_url + '/sop';
                                $("html, body").animate({
                                    scrollTop: 0
                                }, "slow");
                            }, 3000);

                        } else {
                            $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving SOP Please try again later.</h4></div>");
                        }
                    }
                });

            } else
                return false;
        });

        $('.download_file').click(function(e) {
            var url = $(this).attr('data-url')
            $.fileDownload(url)
                .done(function() {
                    alert('File download a success!');
                })
                .fail(function() {
                    alert('File download failed!');
                });
        });
    });
</script>