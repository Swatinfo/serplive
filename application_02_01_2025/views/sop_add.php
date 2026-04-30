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

    .datepicker td,
    .datepicker th {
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
                <form id="sop_add" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <!--<div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>-->
                    <?php if (!empty($departments)) { ?>
                        <div class="form-group">
                            <legend>Add SOP</legend>
                            <div class="input text required">
                                <label for="department">Department</label>
                                <input type="text" class="hidden" id="type_val" name="type_val" value="" />
                                <select name="department" class="form-control multiselect-ui" id="department">
                                    <option value=""> - - - - - SELECT - - - - - </option>
                                    <?php
                                    foreach ($departments as $grp) {
                                        if ($grp->name == "System Administrator") {
                                            continue;
                                        }
                                        /*$data_val = explode(" ", $grp->name);
                                        if (count($data_val) > 2) {
                                            $data_val = strtoupper(substr($data_val[0], 0, 1) . substr($data_val[2], 0, 1));
                                        } else {
                                            $data_val = strtoupper(substr($data_val[0], 0, 1) . substr($data_val[1], 0, 1));
                                        }*/



                                        $data_val = preg_replace('~[^A-Z]~', '', $grp->name)
                                        // echo $result;
                                    ?>
                                        <option data-val="<?php echo $data_val; ?>" value="<?php echo $grp->id; ?>"><?php echo $grp->name; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <br>
                        <div class="input reference_no required">
                            <label for="reference_no">Ref No.<span style="color:#bd2121;">(Tentative, May change upon save.)</span></label>

                            <input type="text" name="reference_no" class="form-control" required="required" id="reference_no" readonly="" value="" />
                        </div>
                        <br />
                        <div class="input allow_out_of_office required">

                            <label for="sop_version">Version</label>
                            <input type="text" name="sop_version" class="form-control" required="required" id="sop_version" />

                        </div>
                        <br>
                        <div class="input allow_out_of_office required">

                            <label for="sop_title">Title</label>
                            <input type="text" name="sop_title" class="form-control" required="required" id="sop_title" />

                        </div>
                        <br>
                        <div class="input textarea required">
                            <label for="purpose">Purpose / Objective</label>
                            <?php echo $this->ckeditor->editor("purpose", ""); ?>
                        </div>
                        <br />
                        <div class="input textarea required">
                            <label for="scope">Scope</label>
                            <?php echo $this->ckeditor->editor("scope", ""); ?>
                        </div>
                        <br />
                        <div class="input textarea required">
                            <label for="responsibility">Responsibility</label>
                            <?php echo $this->ckeditor->editor("responsibility", ""); ?>
                        </div>
                        <br />
                        <div class="input textarea required">
                            <label for="procedure">Procedure</label>
                            <?php echo $this->ckeditor->editor("procedure", ""); ?>
                        </div>
                        <br />
                        <div class="input textarea required">
                            <label for="definitions">Definitions</label>
                            <?php echo $this->ckeditor->editor("definitions", ""); ?>
                        </div>
                        <br />


                        <div class="input textarea required">
                            <label for="references">References</label>
                            <?php echo $this->ckeditor->editor("references", ""); ?>
                        </div>
                        <br />
                        <div class="input textarea">
                            <label for="stationary">Stationary</label>
                            <textarea id="stationary" name="stationary" class="form-control"></textarea>
                            <input type="file" id="stationary_files" name="stationary_files" class="form-control" multiple>
                        </div>
                        <br />
                        <div class="input textarea">
                            <table class="table table-bordered" id="revision_history">
                                <caption>Revision History</caption>
                                <tr>
                                    <th>Revision No</th>
                                    <th>Effective Date</th>
                                    <th>Revision Summary</th>
                                    <th>Action</th>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="text" onkeyup="if (/\D/g.test(this.value))
                                                    this.value = this.value.replace(/\D/g, '')" id="revision_no" />
                                        <label class="hidden" style="color:red;font-size: 12px;">Revision no is required.</label>
                                    </td>
                                    <td>
                                        <input type="text" id="effect_date" />

                                    </td>
                                    <td>
                                        <textarea id="revision_text" cols="25"></textarea>
                                        <label class="hidden" style="color:red;font-size: 12px;">Revision text is required.</label>
                                    </td>
                                    <td>
                                        <input type="button" id="add_revision" value="Add Revision" class="btn btn-success" />
                                    </td>
                                </tr>
                            </table>
                        </div> <br />
                        <!--                        <div class="input textarea">
                                                    <label for="history">Revision History</label>
                        <?php echo $this->ckeditor->editor("revision_history", ""); ?>
                        
                                                </div>
                                                <br />-->
                        <!--                        <div class="input text required">
                                                    <label for="effective_date">Effective Date</label>
                                                    <input type="text" name="effective_date" value="" class="form-control"  id="effective_date" readonly=""/>
                                                </div><br>
                                                <div class="input text">
                                                    <label for="next_review_date">Next Review Date</label>
                                                    <input type="text" name="next_review_date" value="" class="form-control" id="next_review_date" readonly=""/>
                                                </div><br>-->




            </div>
            <div class="box-footer">
                <input type="text" class="hidden" id="sop_id" name="sop_id" />
                <a href="<?php echo site_url(); ?>/sop" class="btn btn-primary">Back</a>
                <button class="btn btn-success" type="button" class="add" id="add">Submit</button>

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
<script type="text/javascript">
    $(document).ready(function() {


        //        $('.multiselect-ui').multiselect({
        //            includeSelectAllOption: true
        //        });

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
        $('#effect_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
        });
        $(document).on('click', '.remove_revision', function(e) {
            $(this).closest('tr').remove();
        });
        $('#add_revision').click(function(e) {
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
            var revision_no = $('#revision_no').val();
            var revision_date = $('#effect_date').val();
            var revision_text = $('#revision_text').val();

            var markup = "<tr><td><input type='text' name='revision_nos[]' readonly='readonly' value='" + revision_no + "'></td>";
            markup += "<td><input type='text' name='revision_dates[]' readonly='readonly' value='" + revision_date + "'></td>";
            markup += "<td><input type='text' name='revision_texts[]' readonly='readonly' value='" + revision_text + "'></td>";
            markup += "<td><input type='button' class='remove_revision' value='Remove Revision' ></td></tr>";
            $('#revision_history').append(markup);
            e.preventDefault();
            $('#revision_no').val('');
            $('#effect_date').val('');
            $('#revision_text').val('');
            return false;
        });


        //deal with copying the ckeditor text into the actual textarea
        CKEDITOR.on('instanceReady', function() {
            $.each(CKEDITOR.instances, function(instance) {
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
            },
            focusInvalid: false,
            invalidHandler: function(form, validator) {

                if (!validator.numberOfInvalids()) {
                    return;
                }
                var top_val = parseFloat(($(validator.errorList[0].element).offset().top) - 25)
                $('html, body').animate({
                    scrollTop: top_val
                }, 2000);

            }
        });

        $('#department').change(function() {
            var type_val = $("#department").find(':selected').attr('data-val');
            $('#type_val').val(type_val);
            console.log(type_val);
            $.ajax({
                url: site_url + "/sop/get_sop_reference",
                type: 'POST',
                data: {
                    type_val: type_val,
                    print_val: true,
                },

                success: function(data) {
                    $('#reference_no').val(data);
                }
            });
        });

        $("#add").on("click", function(e) {


            if ($("#sop_add").valid()) {

                $("#add").attr('disabled', 'disabled');
                //            return false;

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
                            $("html, body").animate({
                                scrollTop: 0
                            }, "slow");
                            setTimeout(function() {
                                window.location = site_url + '/sop/edit_sop/' + data.sop_id;
                                //                                        $('#sop_id').val(data.sop_id);
                            }, 3000);

                        } else {
                            $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving SOP Please try again later.</h4></div>");
                        }
                    }
                });
            } else
                return false;
        });
    });
</script>