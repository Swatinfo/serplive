<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Maintenance
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="add_maintenance" method="post" class="add_maintenance" accept-charset="utf-8" enctype="multipart/form-data">
                    <div style="display:none;"></div>
                    <div class="form-group">
                        <legend>Add Maintenance</legend>
                        <div class="input text required">
                            <label for="Maintenance Date">Maintenance Date</label>
                            <input type="text" name="maintenance_date" class="form-control" required="required" id="maintenance_date" readonly=""/>
                        </div><br>
                        <div class="input text required">
                            <label for="Maintenance Due Date">Maintenance Due Date</label>
                            <input type="text" name="maintenance_due_date" class="form-control" id="maintenance_due_date" readonly=""/>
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
                            <label for="Maintenance Performed By">Maintenance Performed By</label>
                            <input type="text" name="maintenance_performed_by" class="form-control" required="required" maxlength="200" id="maintenance_performed_by"/>
                        </div><br>
                        <div class="input text required">
                            <label for="Maintenance File">Maintenance File</label>
                            <input type="file" name="maintenance_file" class="form-control"   id="maintenance_file"/>
                        </div><br>
                        <input type="hidden" name="arc_maintenance_id" id="arc_maintenance_id" value="<?php echo $maintenance_frequency->id; ?>">
                        <input type="hidden" name="arc_ref" id="arc_ref" value="<?php echo $maintenance_frequency->arc_ref; ?>">
                        <input type="hidden" name="maintenance_frequency" id="maintenance_frequency" value="<?php echo $maintenance_frequency->maintenance_frequency; ?>">
                        <!--<input type="hidden" name="maintenance_due_date" id="maintenance_due_date" value="">-->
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
                            <th>Last Maintenance Date</th>
                            <th>Maintenance Due Date</th>
                            <th>Maintenance Frequency</th>
                            <th>Maintenance Type</th>
                            <th>Maintenance Performed By</th>
                            <th>Document</th>
                            <th>Created By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($maintenance as $m) { ?>
                            <tr>
                            <!--<td><?php // echo $m->id;               ?></td>-->
                                <td><?php echo date('d-M-Y', strtotime($m->maintenance_date)); ?></td>
                                <td><?php echo date('d-M-Y', strtotime($m->maintenance_due_date)); ?></td>
                                <td><?php
                                    $earlier = new DateTime($m->maintenance_date);
                                    $later = new DateTime($m->maintenance_due_date);
                                    echo $diff = $later->diff($earlier)->format("%a");
//                                echo $m->maintenance_frequency; 
                                    ?></td>
                                <td><?php echo $m->maintenance_type; ?></td>
                                <td><?php echo $m->maintenance_performed_by; ?></td>
                                <td>
                                    <input type="file" name="maintenance_trans_file<?php echo $m->id; ?>" class="form-control uploaded_files"    id="maintenance_trans_file<?php echo $m->id; ?>"/>
                                    <input type="button" class="btn btn-sm btn-primary upload_files" value="upload" data-main-id="<?php echo $maintenance_frequency->id; ?>" data-trans-id="<?php echo $m->id; ?>" />
                                    <br />
                                    <?php
                                    $documents = $this->Maintenance_model->get_maintenance_docs($m->id);
                                    if (!empty($documents)) {
                                        $file_path = "uploads/maintenance/" . $maintenance_frequency->id . "/m/";

                                        foreach ($documents as $doc) {
                                            echo '<br /> <a href="' . base_url($file_path . "/" . $doc->name . '" download="' . $doc->name) . '">' . $doc->name . '<br/> Download</a>';
                                        }
                                    }
                                    ?>
                                </td>
                                <td><?php echo $m->username . ' ' . date('d-M-Y H:i:s', strtotime($m->created)); ?></td>
                            </tr>
                            <?php
                        }
//                            print_r($maintenance); 
                        ?>
                    </tbody>
                </table>
            </div><!-- /.box-body -->
        </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->

<script type="text/javascript">

    $(document).ready(function ()
    {
//        $("#datatable").dataTable({
//            "bPaginate": true,
//            "bLengthChange": true,
//            "bFilter": true,
//            "bSort": true,
//            "bInfo": true,
//            "bAutoWidth": false,
//            "scrollX": 1800
//        });

        var add_form = document.forms["add_maintenance"];

        $('#maintenance_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
        }).on("changeDate", function (selected) {
            var maintenance_due_date = $("#maintenance_date").datepicker("getDate");
            var maintenance_frequency = parseInt($("#maintenance_frequency").val());
            maintenance_due_date.setDate(maintenance_due_date.getDate() + maintenance_frequency);
            if (!isNaN(maintenance_frequency))
            {
                maintenance_due_date = maintenance_due_date.getDate() + '-' + (maintenance_due_date.toString().split(" ")[1]) + '-' + maintenance_due_date.getFullYear();
                $('#maintenance_due_date').val(maintenance_due_date);
            }
        });

        /* JQUERY VALIDATIONS */

        $(document).on('click', '.upload_files', function (e) {
            var formData = new FormData();

            var id = $(this).attr('data-trans-id')

            formData.append('trans_id', $(this).attr('data-trans-id'));
            formData.append('maintenance_id', $(this).attr('data-main-id'));

            var filesLength = document.getElementById('maintenance_trans_file' + id).files.length;
            for (var i = 0; i < filesLength; i++) {
                formData.append("all_maintenance_files[]", document.getElementById('maintenance_trans_file' + id).files[i]);
            }

            $.ajax({
                type: 'POST',
                url: site_url + "/maintenance/add_maintenance_files",
//                    data: $('#add_maintenance').serialize(),
                data: formData,
                contentType: false,
                processData: false,
                success: function (data)
                {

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

        $('#add_maintenance').validate(
                {
                    rules:
                            {
                                maintenance_date:
                                        {
                                            required: true
                                        },
                                maintenance_type:
                                        {
                                            required: true
                                        },
                                maintenance_performed_by:
                                        {
                                            required: true
                                        }
                            },
                    messages: {
                        maintenance_date: {
                            required: "Maintenance date is required"
                        },
                        maintenance_type: {
                            required: "Maintenance type is required"
                        },
                        maintenance_performed_by: {
                            required: "Maintenance performed by is required"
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

        $("#add").click(function ()
        {


            if ($("#add_maintenance").valid())
            {


                $('#add').attr('disabled', 'disabled');
                var form = $('#add_maintenance')[0];
                var formData = new FormData(form);


                var filesLength = document.getElementById('maintenance_file').files.length;
                for (var i = 0; i < filesLength; i++) {
                    formData.append("all_maintenance_files[]", document.getElementById('maintenance_file').files[i]);
                }




                $.ajax({
                    type: 'POST',
                    url: site_url + "/maintenance/add_maintenance",
//                    data: $('#add_maintenance').serialize(),
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (data)
                    {
                        swal("Added", "Record successfully added.", "success");
                        location.reload();
                    }
                });
            } else
                return false;
        });
    });
</script>