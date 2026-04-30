<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Calibration
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="add_calibration" method="post" class="add_calibration" accept-charset="utf-8" enctype="multipart/form-data">
                    <div style="display:none;"></div>
                    <div class="form-group">
                        <legend>Add Calibration</legend>
                        <div class="input text required">
                            <label for="Calibration Date">Calibration Date</label>
                            <input type="text" name="calibration_date" class="form-control" required="required" id="calibration_date" readonly="" />
                        </div><br>
                        <div class="input text required">
                            <label for="Calibration Due Date">Calibration Due Date</label>
                            <input type="text" name="calibration_due_date" class="form-control" id="calibration_due_date" readonly="" />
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
                            <label for="Calibration File">Calibration File</label>
                            <input type="file" name="calibration_file" class="form-control" id="calibration_file" />
                        </div><br>
                        <div class="input text required">
                            <label for="Calibration Performed By">Calibration Performed By</label>
                            <input type="text" name="calibration_performed_by" class="form-control" required="required" maxlength="200" id="calibration_performed_by" />
                        </div><br>
                        <input type="hidden" name="arc_maintenance_id" id="arc_maintenance_id" value="<?php echo $calibration_frequency->id; ?>">
                        <input type="hidden" name="arc_ref" id="arc_ref" value="<?php echo $calibration_frequency->arc_ref; ?>">
                        <input type="hidden" name="calibration_frequency" id="calibration_frequency" value="<?php echo $calibration_frequency->calibration_frequency; ?>">
                    </div>
                    <div class="box-footer">
                        <a href="<?php echo site_url(); ?>/maintenance" class="btn btn-primary">Back</a>
                        <button class="btn btn-success" type="button" class="add" id="add">Submit</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="box">
            <div class="box-body">
                <table id="datatable" class="table table-bordered table-striped nowrap">
                    <thead>
                        <tr>
                            <!--<th>ID</th>-->
                            <th>Last Calibration date</th>
                            <th>Calibration Due Date</th>
                            <th>Calibration Frequency</th>
                            <th>Calibration Type</th>
                            <th>Calibration Performed By</th>
                            <th>Document</th>
                            <th>Created By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($calibration as $m) {
                        ?>
                            <input type="hidden" name="old_calibration_due_date" id="old_calibration_due_date" value="<?php echo date('d-M-Y', strtotime($m->calibration_due_date)); ?>">
                            <tr>
                                <!--<td><?php // echo $m->id;                 
                                        ?></td>-->
                                <td><?php echo date('d-M-Y', strtotime($m->calibration_date)); ?></td>
                                <td><?php echo date('d-M-Y', strtotime($m->calibration_due_date)); ?></td>
                                <td><?php
                                    $earlier = new DateTime($m->calibration_date);
                                    $later = new DateTime($m->calibration_due_date);
                                    echo $diff = $later->diff($earlier)->format("%a");
                                    //                                echo $m->calibration_frequency;
                                    ?></td>
                                <td><?php echo $m->calibration_type; ?></td>
                                <td><?php echo $m->calibration_performed_by; ?></td>
                                <td>
                                    <input type="file" name="calibration_trans_file<?php echo $m->id; ?>" class="form-control uploaded_files" id="calibration_trans_file<?php echo $m->id; ?>" />
                                    <input type="button" class="btn btn-sm btn-primary upload_files" value="upload" data-main-id="<?php echo $calibration_frequency->id; ?>" data-trans-id="<?php echo $m->id; ?>" />
                                    <br />
                                    <?php
                                    $documents = $this->Maintenance_model->get_calibration_docs($m->id);
                                    if (!empty($documents)) {
                                        $file_path = "uploads/maintenance/" . $calibration_frequency->id . "/c/";

                                        foreach ($documents as $doc) {
                                            echo '<br /> <a href="' . base_url($file_path . "/" . $doc->name . '" download="' . $doc->name) . '">' . $doc->name . '<br/> Download</a>';
                                        }
                                    }
                                    ?>

                                </td>
                                <td><?php echo $m->username . ' ' . date('d-M-Y H:i:s', strtotime($m->created)); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div><!-- /.box-body -->
        </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->

<script type="text/javascript">
    $(document).ready(function() {
        //        var old_calibration_due_date = $('#old_calibration_due_date').val();
        //        var aa = d.setDate(a.getDate() - 15);

        //        var d = new Date(old_calibration_due_date);
        //        var aa = d.toLocaleString();
        //        var aaa = d.setDate(d.getDate() - 30);
        //        var new_calibration_due_date = d.toLocaleString();

        //      
        //        $("#datatable").dataTable({
        //            "bPaginate": true,
        //            "bLengthChange": true,
        //            "bFilter": true,
        //            "bSort": true,
        //            "bInfo": true,
        //            "bAutoWidth": false,
        //            "scrollX": 1800
        //        });


        $(document).on('click', '.upload_files', function(e) {
            var formData = new FormData();

            var id = $(this).attr('data-trans-id')

            formData.append('trans_id', $(this).attr('data-trans-id'));
            formData.append('maintenance_id', $(this).attr('data-main-id'));

            var filesLength = document.getElementById('calibration_trans_file' + id).files.length;
            for (var i = 0; i < filesLength; i++) {
                formData.append("all_calibration_files[]", document.getElementById('calibration_trans_file' + id).files[i]);
            }

            $.ajax({
                type: 'POST',
                url: site_url + "/maintenance/add_calibration_files",
                //                    data: $('#add_maintenance').serialize(),
                data: formData,
                contentType: false,
                processData: false,
                success: function(data) {

                    if (data == "Error") {
                        swal("Error", "Error while uploading file.", "error");
                    } else {
                        swal("Added", "File added successfully.", "success");
                        location.reload();
                    }

                    //                    location.reload();
                }
            });
        })


        var add_form = document.forms["add_calibration"];

        $('#calibration_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
        }).on("changeDate", function(selected) {
            var calibration_due_date = $("#calibration_date").datepicker("getDate");
            var calibration_frequency = parseInt($("#calibration_frequency").val());
            calibration_due_date.setDate(calibration_due_date.getDate() + calibration_frequency);
            if (!isNaN(calibration_frequency)) {
                calibration_due_date = calibration_due_date.getDate() + '-' + (calibration_due_date.toString().split(" ")[1]) + '-' + calibration_due_date.getFullYear();
                $('#calibration_due_date').val(calibration_due_date);
            }
        });

        /* JQUERY VALIDATIONS */
        $('#add_calibration').validate({
            rules: {
                calibration_date: {
                    required: true
                },
                calibration_type: {
                    required: true
                },
                calibration_performed_by: {
                    required: true
                }
            },
            messages: {
                calibration_date: {
                    required: "Calibration date is required"
                },
                calibration_type: {
                    required: "Calibration type is required"
                },
                calibration_performed_by: {
                    required: "Calibration performed by is required"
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
            if ($("#add_calibration").valid()) {


                var form = $('#add_calibration')[0];
                var formData = new FormData(form);


                $('#add').attr('disabled', 'disabled');

                var filesLength = document.getElementById('calibration_file').files.length;
                for (var i = 0; i < filesLength; i++) {
                    formData.append("all_calibration_files[]", document.getElementById('calibration_file').files[i]);
                }

                $.ajax({
                    type: 'POST',
                    url: site_url + "/maintenance/add_calibration",
                    //                    data: $('#add_calibration').serialize(),

                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        swal("Added", "Record successfully added.", "success");
                        location.reload();
                    }
                });
            } else
                return false;
        });
    });
</script>