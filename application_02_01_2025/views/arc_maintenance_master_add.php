<style>
    .hidden {
        display: none;
    }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Equipment
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <?php
                if (!empty($edit_arc_maintenance)) {
                    //                    foreach ($edit_arc_maintenance as $am) {
                    //                        
                    //                    }
                ?>
                    <form id="edit_maintenance" method="post" class="edit_maintenance" accept-charset="utf-8" enctype="multipart/form-data">
                        <div style="display:none;"></div>
                        <div class="form-group">
                            <legend>Edit Equipment</legend>

                            <div class="input text required">
                                <label for="name">Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo $edit_arc_maintenance->name; ?>" required="required" maxlength="200" id="name" />
                            </div><br>
                            <div class="input text required">
                                <label for="Model">Make/Model</label>
                                <input type="text" name="model" class="form-control" value="<?php echo $edit_arc_maintenance->model; ?>" required="required" maxlength="200" id="model" />
                            </div><br>
                            <div class="input text required">
                                <label for="Serial No.">Serial No.</label>
                                <input type="text" name="serial_no" class="form-control" value="<?php echo $edit_arc_maintenance->serial_no; ?>" required="required" maxlength="200" id="serial_no" />
                            </div><br>
                            <div class="input text required">
                                <label for="Ref No">Ref No.</label>
                                <input type="text" name="arc_ref" class="form-control" value="<?php echo $edit_arc_maintenance->arc_ref; ?>" required="required" readonly="" maxlength="200" id="arc_ref" />
                            </div><br>
                            <div class="input select required">
                                <label for="Ref No">Equipment Type</label>
                                <select type="text" name="e_type" class="form-control" required="required" id="e_type">
                                    <option value="">Please select maintenance type</option>
                                    <option value="1" <?php
                                                        if ($edit_arc_maintenance->e_type == 1) {
                                                            echo "selected";
                                                        }
                                                        ?>>Non Critical</option>
                                    <option value="2" <?php
                                                        if ($edit_arc_maintenance->e_type == 2) {
                                                            echo "selected";
                                                        }
                                                        ?>>Critical</option>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="Manufacturer">Manufacturer</label>
                                <input type="text" name="manufacturer" class="form-control" value="<?php echo $edit_arc_maintenance->manufacturer; ?>" required="required" maxlength="200" id="manufacturer" />
                            </div><br>
                            <div class="input text required">
                                <label for="Initial Installation Date">Initial Installation Date</label>
                                <input type="text" name="initial_installation_date" value="<?php echo date('d-M-Y', strtotime($edit_arc_maintenance->initial_installation_date)); ?>" class="form-control" id="initial_installation_date" readonly="" />
                            </div><br>

                            <div class="input text required hidden">
                                <label for="Initial Maintenance">Initial Maintenance</label>
                                <input type="text" name="initial_maintenance" value="<?php echo $edit_arc_maintenance->initial_maintenance; ?>" class="form-control" maxlength="200" id="initial_maintenance" min="0" />
                            </div>
                            <div class="input text required">
                                <?php
                                $initial_performed_by = "";
                                $selected1 = "";
                                $selected2 = "";
                                if (!empty($initial_maintenance_data)) {
                                    $initial_performed_by = $initial_maintenance_data->maintenance_performed_by;
                                    if ($initial_maintenance_data->maintenance_type == "Internal")
                                        $selected1 = "selected";
                                    if ($initial_maintenance_data->maintenance_type == "External")
                                        $selected2 = "selected";
                                }
                                ?>
                                <label for="maintenance_performed_by">Initial Maintenance Performed By</label>
                                <input type="text" name="maintenance_performed_by" class="form-control" value="<?php echo $initial_performed_by; ?>" required="" id="maintenance_performed_by" />
                            </div>
                            <div class="input option required hidden">
                                <label for="Maintenance Type">Maintenance Type</label>
                                <select name="maintenance_type" class="form-control" id="maintenance_type">
                                    <option value=""> - - - - - SELECT - - - - - </option>
                                    <option value='Internal' <?php echo $selected1; ?>> Internal </option>
                                    <option value='External' <?php echo $selected2; ?>> External </option>
                                </select>
                            </div>
                            <div class="input text required">
                                <label for="Initial Maintenance Date">Initial Maintenance Date</label>
                                <input type="text" name="initial_maintenance_date" value="<?php echo date('d-M-Y', strtotime($edit_arc_maintenance->initial_maintenance_date)); ?>" class="form-control" required="required" id="initial_maintenance_date" readonly="" />
                            </div><br>
                            <div class="input text required">
                                <label for="Maintenance Frequency">Maintenance Frequency</label>
                                <input type="number" name="maintenance_frequency" value="<?php echo $edit_arc_maintenance->maintenance_frequency; ?>" class="form-control" required="required" maxlength="200" id="maintenance_frequency" min="0" />
                            </div><br>
                            <div class="input text required hidden">
                                <label for="Maintenance File">Maintenance File</label>
                                <input type="file" name="maintenance_file" class="form-control" id="maintenance_file" />
                            </div><br>
                            <?php
                            $class = " hidden ";
                            if ($edit_arc_maintenance->e_type == 2) {
                                $class = "";
                            }
                            ?>
                            <div class="show_calibration  <?php echo $class; ?>">
                                <div class="input text required">
                                    <?php
                                    $initial_performed_by = "";
                                    $selected1 = "";
                                    $selected2 = "";
                                    if (!empty($initial_calibration_data)) {
                                        $initial_performed_by = $initial_calibration_data->calibration_performed_by;
                                        if ($initial_calibration_data->calibration_type == "Internal")
                                            $selected1 = "selected";
                                        if ($initial_calibration_data->calibration_type == "External")
                                            $selected2 = "selected";
                                    }
                                    ?>
                                    <label for="calibration_performed_by">Initial Calibration Performed By</label>
                                    <input type="text" name="calibration_performed_by" class="form-control " value="<?php echo $initial_performed_by; ?>" required="" id="calibration_performed_by" />
                                </div>
                                <div class="input option required hidden">
                                    <label for="Calibration Type">Calibration Type</label>
                                    <select name="calibration_type" class="form-control" id="calibration_type">
                                        <option value=""> - - - - - SELECT - - - - - </option>
                                        <option value='Internal' <?php echo $selected1; ?>> Internal </option>
                                        <option value='External' <?php echo $selected2; ?>> External </option>
                                    </select>
                                </div>
                                <div class="input text required">
                                    <label for="Initial Calibration Date">Initial Calibration Date</label>
                                    <input type="text" name="initial_calibration_date" value="<?php echo date('d-M-Y', strtotime($edit_arc_maintenance->initial_calibration_date)); ?>" class="form-control" id="initial_calibration_date" readonly="" />
                                </div><br>
                                <div class="input text required">
                                    <label for="Calibration Frequency">Calibration Frequency</label>
                                    <input type="number" name="calibration_frequency" value="<?php echo $edit_arc_maintenance->calibration_frequency; ?>" class="form-control" required="required" maxlength="200" id="calibration_frequency" min="0" />
                                </div><br>
                                <div class="input text required hidden">
                                    <label for="Calibration File">Calibration File</label>
                                    <input type="file" name="calibration_file" class="form-control" id="calibration_file" />
                                </div><br>
                            </div>

                            <div class="input textarea required">
                                <label for="Comment">Enter Reason to Edit this record</label>
                                <textarea name="comment" class="form-control" required="required" id="comment"></textarea>
                            </div>
                            <div class="input checkbox">

                                <label for="status">
                                    <input type="radio" name="status" id="status" value="1" <?php
                                                                                            if (($edit_arc_maintenance->status) == '1') {
                                                                                                echo "checked=checked";
                                                                                            }
                                                                                            ?>> <b> Active </b>&nbsp;&nbsp;
                                    <input type="radio" name="status" id="status" value="2" <?php
                                                                                            if (($edit_arc_maintenance->status) == '2') {
                                                                                                echo "checked=checked";
                                                                                            }
                                                                                            ?>> <b> OnHold </b>&nbsp;&nbsp;
                                    <input type="radio" name="status" id="status" value="0" <?php
                                                                                            if (($edit_arc_maintenance->status) == '0') {
                                                                                                echo "checked=checked";
                                                                                            }
                                                                                            ?>> <b> Deactive </b>&nbsp;&nbsp;
                                </label>
                            </div>

                            <input type="hidden" name="id" id="id" value="<?php echo $edit_arc_maintenance->id; ?>">
                            <input type="hidden" name="calibration_due_date" id="calibration_due_date" value="">
                            <input type="hidden" name="old_calibration_frequency" id="old_calibration_frequency" value="<?php echo $edit_arc_maintenance->calibration_frequency; ?>">
                            <input type="hidden" name="new_calibration_frequency" id="new_calibration_frequency" value="">
                            <input type="hidden" name="maintenance_due_date" id="maintenance_due_date" value="">
                            <input type="hidden" name="old_maintenance_frequency" id="old_maintenance_frequency" value="<?php echo $edit_arc_maintenance->maintenance_frequency; ?>">
                            <input type="hidden" name="new_maintenance_frequency" id="new_maintenance_frequency" value="">
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/maintenance" class="btn btn-primary">Back</a>
                            <button class="btn btn-success" type="button" class="update" id="update">Update</button>
                        </div>
            </div>
            </form>
        <?php
                } else {
        ?>
            <form id="add_maintenance" method="post" class="add_maintenance" accept-charset="utf-8" enctype="multipart/form-data">
                <div style="display:none;"></div>
                <div class="form-group">
                    <legend>Add Equipment</legend>
                    <div class="input text required">
                        <label for="name">Name</label>
                        <input type="text" name="name" class="form-control" required="required" maxlength="200" id="name" />
                    </div><br>
                    <div class="input text required">
                        <label for="Model">Make/Model</label>
                        <input type="text" name="model" class="form-control" required="required" maxlength="200" id="model" />
                    </div><br>
                    <div class="input text required">
                        <label for="Serial No.">Serial No.</label>
                        <input type="text" name="serial_no" class="form-control" required="required" maxlength="200" id="serial_no" />
                    </div><br>
                    <div class="input text required">
                        <label for="Ref No">Ref No</label>
                        <input type="text" name="arc_ref" class="form-control" required="required" readonly="" maxlength="200" id="arc_ref" />
                    </div><br>
                    <div class="input select required">
                        <label for="Ref No">Equipment Type</label>
                        <select type="text" name="e_type" class="form-control" required="required" id="e_type">
                            <option value="">Please select equipment type</option>
                            <option value="1">Non Critical</option>
                            <option value="2">Critical</option>
                        </select>
                    </div><br>
                    <div class="input text required">
                        <label for="Manufacturer">Manufacturer</label>
                        <input type="text" name="manufacturer" class="form-control" required="required" maxlength="200" id="manufacturer" />
                    </div><br>
                    <div class="input text required">
                        <label for="Initial Installation Date">Initial Installation Date</label>
                        <input type="text" name="initial_installation_date" class="form-control" id="initial_installation_date" readonly="" />
                    </div><br>

                    <div class="input text required" style="display:none;">
                        <label for="Initial Maintenance">Initial Maintenance</label>
                        <input type="number" name="initial_maintenance" class="form-control" maxlength="200" id="initial_maintenance" min="0" />
                    </div><br>
                    <div class="input text required">
                        <label for="maintenance_performed_by">Initial Maintenance Performed By</label>
                        <input type="text" name="maintenance_performed_by" class="form-control" required="" id="maintenance_performed_by" />
                    </div><br>
                    <div class="input option required">
                        <label for="Maintenance Type">Maintenance Type</label>
                        <select name="maintenance_type" class="form-control" id="maintenance_type">
                            <option value=""> - - - - - SELECT - - - - - </option>
                            <option value='Internal'> Internal </option>
                            <option value='External'> External </option>
                        </select>
                    </div><br>
                    <div class="input text required">
                        <label for="Initial Maintenance Date">Initial Maintenance Date</label>
                        <input type="text" name="initial_maintenance_date" class="form-control" required="required" id="initial_maintenance_date" readonly="" />
                    </div><br>
                    <div class="input text required">
                        <label for="Maintenance Frequency">Maintenance Frequency</label>
                        <input type="number" name="maintenance_frequency" class="form-control" required="required" maxlength="200" id="maintenance_frequency" min="0" />
                    </div><br>

                    <div class="input text required">
                        <label for="Maintenance File">Maintenance File</label>
                        <input type="file" name="maintenance_file" class="form-control" id="maintenance_file" />
                    </div><br>


                    <div class="show_calibration">
                        <div class="input text required">
                            <label for="calibration_performed_by">Initial Calibration Performed By</label>
                            <input type="text" name="calibration_performed_by" class="form-control" value="" required="" id="calibration_performed_by" />
                        </div><br>
                        <div class="input option required">
                            <label for="Calibration Type">Calibration Type</label>
                            <select name="calibration_type" class="form-control" id="calibration_type">
                                <option value=""> - - - - - SELECT - - - - - </option>
                                <option value='Internal'> Internal </option>
                                <option value='External'> External </option>
                            </select>
                        </div><br>
                        <div class="input text required">
                            <label for="Initial Calibration Date">Initial Calibration Date</label>
                            <input type="text" name="initial_calibration_date" class="form-control" id="initial_calibration_date" readonly="" />
                        </div><br>
                        <div class="input text required">
                            <label for="Calibration Frequency">Calibration Frequency</label>
                            <input type="number" name="calibration_frequency" class="form-control" required="required" maxlength="200" id="calibration_frequency" min="0" />
                        </div><br>
                        <div class="input text required">
                            <label for="Calibration File">Calibration File</label>
                            <input type="file" name="calibration_file" class="form-control" id="calibration_file" />
                        </div><br>
                    </div>
                    <input type="radio" name="status" id="status" value="1" checked=""> <b> Active </b>&nbsp;&nbsp;
                    <input type="radio" name="status" id="status" value="2"> <b> OnHold </b>&nbsp;&nbsp;
                    <input type="radio" name="status" id="status" value="0"> <b> Deactive </b>&nbsp;&nbsp;
                    <input type="hidden" name="last_arc_ref" id="last_arc_ref" value="<?php echo $num_of_records[0]->last_arc_ref; ?>">
                    <input type="hidden" name="calibration_due_date" id="calibration_due_date" value="">
                    <input type="hidden" name="maintenance_due_date" id="maintenance_due_date" value="">
                </div>
                <div class="box-footer">
                    <a href="<?php echo site_url(); ?>/maintenance" class="btn btn-primary">Back</a>
                    <button class="btn btn-success" type="button" class="add" id="add">Submit</button>
                </div>
            </form>
        <?php
                }
        ?>
        </div>
</div>
</section><!-- /.content -->
</div><!-- /.box -->

<script type="text/javascript">
    $(document).ready(function() {
        var add_form = document.forms["add_maintenance"];
        var edit_form = document.forms["edit_maintenance"];
        $('#initial_installation_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true
        });
        $('#initial_calibration_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
        }).on("changeDate", function(selected) {
            var calibration_due_date = $("#initial_calibration_date").datepicker("getDate");
            var calibration_frequency = parseInt($("#calibration_frequency").val());
            calibration_due_date.setDate(calibration_due_date.getDate() + calibration_frequency);
            if (!isNaN(calibration_frequency)) {
                calibration_due_date = calibration_due_date.getDate() + '-' + (calibration_due_date.toString().split(" ")[1]) + '-' + calibration_due_date.getFullYear();
                $('#calibration_due_date').val(calibration_due_date);
            }
        });
        $('#calibration_frequency').change(function() {
            var calibration_due_date = $("#initial_calibration_date").datepicker("getDate");
            var calibration_frequency = parseInt($("#calibration_frequency").val());
            calibration_due_date.setDate(calibration_due_date.getDate() + calibration_frequency);
            if (!isNaN(calibration_frequency)) {
                calibration_due_date = calibration_due_date.getDate() + '-' + (calibration_due_date.toString().split(" ")[1]) + '-' + calibration_due_date.getFullYear();
                $('#calibration_due_date').val(calibration_due_date);
            }
        });
        $('#e_type').change(function(e) {
            if ($(this).val() == "2") {
                $('.show_calibration').removeClass('hidden');
            } else {
                $('.show_calibration').addClass('hidden');
            }
        });
        $('#initial_maintenance_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
        }).on("changeDate", function(selected) {
            var maintenance_due_date = $("#initial_maintenance_date").datepicker("getDate");
            var maintenance_frequency = parseInt($("#maintenance_frequency").val());
            maintenance_due_date.setDate(maintenance_due_date.getDate() + maintenance_frequency);
            if (!isNaN(maintenance_frequency)) {
                maintenance_due_date = maintenance_due_date.getDate() + '-' + (maintenance_due_date.toString().split(" ")[1]) + '-' + maintenance_due_date.getFullYear();
                $('#maintenance_due_date').val(maintenance_due_date);
            }
        });
        $('#maintenance_frequency').change(function() {
            var maintenance_due_date = $("#initial_maintenance_date").datepicker("getDate");
            var maintenance_frequency = parseInt($("#maintenance_frequency").val());
            maintenance_due_date.setDate(maintenance_due_date.getDate() + maintenance_frequency);
            if (!isNaN(maintenance_frequency)) {
                maintenance_due_date = maintenance_due_date.getDate() + '-' + (maintenance_due_date.toString().split(" ")[1]) + '-' + maintenance_due_date.getFullYear();
                $('#maintenance_due_date').val(maintenance_due_date);
            }
        });
        if (add_form) {
            function pad(val, digits) {
                var a = val.toString().length;
                var zero = "<?php echo INSTRUMENT_SERIES; ?>"
                for (i = digits; i >= a; i--) {
                    zero += '0';
                }
                return zero + val;
            }
            var last_arc_ref = parseInt($('#last_arc_ref').val()) + 1;
            var new_arc_ref = pad(last_arc_ref, 2);
            $('#arc_ref').val(new_arc_ref);
        }

        /* JQUERY VALIDATIONS */
        $('#add_maintenance, #edit_maintenance').validate({
            rules: {
                name: {
                    required: true
                },
                model: {
                    required: true
                },
                serial_no: {
                    required: true
                },
                manufacturer: {
                    required: true
                },
                maintenance_type: {
                    required: true,
                },
                calibration_type: {
                    required: true,
                },
                e_type: {
                    required: true,
                },
                calibration_performed_by: {
                    required: true
                },
                maintenance_performed_by: {
                    required: true
                },
                initial_installation_date: {
                    required: true
                },
                initial_calibration_date: {
                    required: true
                },
                calibration_frequency: {
                    required: true
                },
                initial_maintenance: {
                    //required: true
                },
                initial_maintenance_date: {
                    required: true
                },
                maintenance_frequency: {
                    required: true
                },
                comment: {
                    required: true
                }
            },
            messages: {
                name: {
                    required: "Name is required"
                },
                model: {
                    required: "Model is required"
                },
                serial_no: {
                    required: "Serial No. is required"
                },
                manufacturer: {
                    required: "Manufacturer is required"
                },
                maintenance_type: {
                    required: "Maintenance type is required",
                },
                calibration_type: {
                    required: "Calibration type is required",
                },
                e_type: {
                    required: "Equipment type is required"
                },
                calibration_performed_by: {
                    required: "Calibration performed by is required"
                },
                maintenance_performed_by: {
                    required: "Maintenance performed by is required"
                },
                initial_installation_date: {
                    required: "Initial installation date is required"
                },
                initial_calibration_date: {
                    required: "Initial calibration date is required"
                },
                calibration_frequency: {
                    required: "Calibration frequency is required"
                },
                initial_maintenance: {
                    required: "Initial maintenance is required"
                },
                initial_maintenance_date: {
                    required: "Initial maintenance date is required"
                },
                maintenance_frequency: {
                    required: "Maintenance frequency is required"
                },
                comment: {
                    required: "Reason is required"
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
        $("#add").click(function() {
            if ($("#add_maintenance").valid()) {
                var form = $('#add_maintenance')[0];
                var formData = new FormData(form);


                var filesLength = document.getElementById('maintenance_file').files.length;
                for (var i = 0; i < filesLength; i++) {
                    formData.append("all_maintenance_files[]", document.getElementById('maintenance_file').files[i]);
                }

                var filesLength = document.getElementById('calibration_file').files.length;
                for (var i = 0; i < filesLength; i++) {
                    formData.append("all_calibration_files[]", document.getElementById('calibration_file').files[i]);
                }


                $.ajax({
                    type: 'POST',
                    url: site_url + "/maintenance/insert",
                    //                    data: $('#add_maintenance').serialize(),
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        if (data === 'TRUE') {
                            window.location = site_url + '/maintenance';
                        } else {
                            $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The name is already exists...</h4></div>");
                        }
                    }
                });
            } else
                return false;
        });
        $("#update").click(function() {
            if ($("#edit_maintenance").valid()) {

                var form = $('#edit_maintenance')[0];
                var formData = new FormData(form);


                var filesLength = document.getElementById('maintenance_file').files.length;
                for (var i = 0; i < filesLength; i++) {
                    formData.append("all_maintenance_files[]", document.getElementById('maintenance_file').files[i]);
                }

                var filesLength = document.getElementById('calibration_file').files.length;
                for (var i = 0; i < filesLength; i++) {
                    formData.append("all_calibration_files[]", document.getElementById('calibration_file').files[i]);
                }


                var new_calibration_frequency = $('#calibration_frequency').val() - $('#old_calibration_frequency').val();
                $('#new_calibration_frequency').val(new_calibration_frequency);
                var new_maintenance_frequency = $('#maintenance_frequency').val() - $('#old_maintenance_frequency').val();
                $('#new_maintenance_frequency').val(new_maintenance_frequency);
                $.ajax({
                    type: 'POST',
                    url: site_url + "/maintenance/update",
                    data: formData,
                    contentType: false,
                    processData: false,
                    //                    data: $('#edit_maintenance').serialize(),
                    success: function(data) {
                        if (data === 'TRUE') {
                            window.location = site_url + '/maintenance';
                        } else {
                            $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The name is already exists...</h4></div>");
                        }
                    }
                });
            } else
                return false;
        });
    });
</script>