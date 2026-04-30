<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Clients
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="clients" method="post" accept-charset="utf-8">
                    <div style="display:none;"><input type="hidden" name="_method" value="POST" /></div>
                    <?php
                    if (!empty($clients)) {
                        // foreach ($clients as $c) {
                        // }
                    ?>
                        <div class="form-group">
                            <legend>Edit Clients</legend>
                            <div class="input text required">
                                <label for="Client-Code">Client Code</label>
                                <input type="text" name="client_code" value="<?php echo $clients->client_code; ?>" class="form-control" required="required" maxlength="200" id="client_code" />
                            </div><br>
                            <div class="input password required">
                                <label for="name">Name</label>
                                <input type="text" name="name" value="<?php echo $clients->name; ?>" class="form-control" required="required" id="name" />
                            </div><br>
                            <div class="input text required">
                                <label for="Email">Email</label>
                                <input type="email" name="email" value="<?php echo $clients->email; ?>" class="form-control" required="required" maxlength="200" id="email" />
                            </div><br>
                            <div class="input text required">
                                <label for="Commercial-Contact-Person">Commercial Personal</label>
                                <input type="text" name="commercial_contact_person" value="<?php echo $clients->commercial_contact_person; ?>" class="form-control" required="required" maxlength="200" id="commercial_contact_person" />
                            </div><br>
                            <div class="input text required">
                                <label for="Commercial-Phone-Number">Commercial Contact</label>
                                <input type="text" name="commercial_phone_number" value="<?php echo $clients->commercial_phone_number; ?>" class="form-control" required="required" maxlength="200" id="commercial_phone_number" />
                            </div><br>
                            <div class="input text required">
                                <label for="Qa-Contact-Person">QA Personal</label>
                                <input type="text" name="qa_contact_person" value="<?php echo $clients->qa_contact_person; ?>" class="form-control" required="required" maxlength="200" id="qa_contact_person" />
                            </div><br>
                            <div class="input text required">
                                <label for="QA-Phone-Number">QA Contact</label>
                                <input type="text" name="qa_phone_number" value="<?php echo $clients->qa_phone_number; ?>" class="form-control" required="required" maxlength="200" id="qa_phone_number" />
                            </div><br>
                            <div class="input text required">
                                <label for="Address">Address</label>
                                <input type="text" name="address" value="<?php echo $clients->address; ?>" class="form-control" required="required" maxlength="200" id="address" />
                            </div><br>
                            <div class="input text required">
                                <label for="Address2">Address 2</label>
                                <input type="text" name="address2" value="<?php echo $clients->address_2; ?>" class="form-control" required="required" maxlength="200" id="address2" />
                            </div><br>
                            <div class="input text required">
                                <label for="Address3">Address 3</label>
                                <input type="text" name="address3" value="<?php echo $clients->address_3; ?>" class="form-control" required="required" maxlength="200" id="address3" />
                            </div><br>

                            <div class="input text required">
                                <label for="Client Approved Date">Client Approved Date</label>
                                <input type="text" name="approval_date" class="form-control" id="approval_date" readonly="" value="<?php
                                                                                                                                    if ($clients->approval_date != null) {
                                                                                                                                        echo date("d-M-Y", strtotime($clients->approval_date));
                                                                                                                                    } else {
                                                                                                                                        echo "";
                                                                                                                                    }
                                                                                                                                    ?>" />
                            </div><br>
                            <div class="input textarea required">
                                <label for="Comment">Enter Reason to Edit this record</label>
                                <textarea name="comment" class="form-control" required="required" id="comment"></textarea>
                            </div>
                            <div class="input checkbox">
                                <input type="hidden" id="id" value="<?php echo $clients->id; ?>">
                                <label for="status">
                                    <input type="radio" name="status" id="status" value="Active" <?php
                                                                                                    if (($clients->status) == '1') {
                                                                                                        echo "checked=checked";
                                                                                                    }
                                                                                                    ?>> Active &nbsp;&nbsp;
                                    <input type="radio" name="status" id="status" value="OnHold" <?php
                                                                                                    if (($clients->status) == '2') {
                                                                                                        echo "checked=checked";
                                                                                                    }
                                                                                                    ?>> OnHold &nbsp;&nbsp;
                                    <input type="radio" name="status" id="status" value="Deactive" <?php
                                                                                                    if (($clients->status) == '0') {
                                                                                                        echo "checked=checked";
                                                                                                    }
                                                                                                    ?>> Deactive &nbsp;&nbsp;
                                </label>
                            </div>
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/clients" class="btn btn-primary">Back</a>
                            <button class="btn btn-success" type="button" class="update" id="update">Update</button>
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="form-group">
                            <legend>Add Clients</legend>
                            <div class="input text required">
                                <label for="Client-Code">Client Code</label>
                                <input type="text" name="client_code" class="form-control" required="required" maxlength="200" id="client_code" />
                            </div><br>
                            <div class="input password required">
                                <label for="name">Name</label>
                                <input type="text" name="name" class="form-control" required="required" id="name" />
                            </div><br>
                            <div class="input text required">
                                <label for="Email">Email</label>
                                <input type="email" name="email" class="form-control" required="required" maxlength="200" id="email" />
                            </div><br>
                            <div class="input text required">
                                <label for="Commercial-Contact-Person">Commercial Personal</label>
                                <input type="text" name="commercial_contact_person" class="form-control" required="required" maxlength="200" id="commercial_contact_person" />
                            </div><br>
                            <div class="input text required">
                                <label for="Commercial-Phone-Number">Commercial Contact</label>
                                <input type="text" name="commercial_phone_number" class="form-control" required="required" maxlength="200" id="commercial_phone_number" />
                            </div><br>
                            <div class="input text required">
                                <label for="Qa-Contact-Person">QA Personal</label>
                                <input type="text" name="qa_contact_person" class="form-control" required="required" maxlength="200" id="qa_contact_person" />
                            </div><br>
                            <div class="input text required">
                                <label for="QA-Phone-Number">QA Contact</label>
                                <input type="text" name="qa_phone_number" class="form-control" required="required" maxlength="200" id="qa_phone_number" />
                            </div><br>
                            <div class="input text required">
                                <label for="Address">Address</label>
                                <input type="text" name="address" class="form-control" required="required" maxlength="200" id="address" />
                            </div><br>
                            <div class="input text required">
                                <label for="Address2">Address 2</label>
                                <input type="text" name="address2" class="form-control" required="required" maxlength="200" id="address2" />
                            </div><br>
                            <div class="input text required">
                                <label for="Address3">Address 3</label>
                                <input type="text" name="address3" class="form-control" required="required" maxlength="200" id="address3" />
                            </div><br>
                            <div class="input text required">
                                <label for="Client Approved Date">Client Approved Date</label>
                                <input type="text" name="approval_date" class="form-control" id="approval_date" readonly="" />
                            </div><br>
                            <div class="input text required">
                                <label for="Last QTA Date">Last QTA Date</label>
                                <input type="text" name="last_audit_date" class="form-control" required="required" id="last_audit_date" readonly="" />
                            </div><br>
                            <div class="input text required">
                                <label for="Next QTA Date">Next QTA Revision Date</label>
                                <input type="text" name="next_audit_date" class="form-control" required="required" id="next_audit_date" readonly="" />
                            </div><br>
                            <div class="input text hidden">
                                <label for="Next Revision Date">Next Revision Date</label>
                                <input type="text" name="next_revision_date" class="form-control" required="required" id="next_revision_date" readonly="" />
                            </div><br>
                            <div class="input text required">
                                <label for="Supporting File">Supporting File</label>
                                <input type="file" name="client_files[]" class="form-control" id="client_files[]" />
                            </div><br>
                            <input type="radio" name="status" id="status" value="Active" checked=""> Active &nbsp;&nbsp;
                            <input type="radio" name="status" id="status" value="OnHold"> OnHold &nbsp;&nbsp;
                            <input type="radio" name="status" id="status" value="Deactive"> Deactive &nbsp;&nbsp;
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/clients" class="btn btn-primary">Back</a>
                            <button class="btn btn-success" type="button" class="add" id="add">Submit</button>
                        </div>
                    <?php
                    }
                    ?>
                </form>
            </div>
        </div>
        <?php if (!empty($clients)) { ?>
            <div class="box">
                <div class="box-body">
                    <form id="add_client_audit" method="post" class="add_client_audit" accept-charset="utf-8" enctype="multipart/form-data">
                        <div style="display:none;"></div>
                        <div class="form-group">
                            <legend>Add Client QTA</legend>
                            <div class="input text required">
                                <label for="Last QTA Date">Last QTA Date</label>
                                <input type="text" name="new_last_audit_date" class="form-control" required="required" id="new_last_audit_date" readonly="" />
                            </div><br>
                            <div class="input text required">
                                <label for="Next QTA Date">Next QTA Revision Date</label>
                                <input type="text" name="new_next_audit_date" class="form-control" id="new_next_audit_date" readonly="" />
                            </div><br>

                            <div class="input text hidden">
                                <label for="Next Revision Date">Next Revision Date</label>
                                <input type="text" name="new_next_revision_date" class="form-control" id="new_next_revision_date" readonly="" />
                            </div><br>

                            <div class="input text required">
                                <label for="Supporting File">Supporting File</label>
                                <input type="file" name="audit_add_file" class="form-control" id="audit_add_file" />
                            </div>
                            <input type="hidden" name="arc_client_id" id="arc_client_id" value="<?php echo $clients->id; ?>">
                        </div>

                    </form>
                </div>
                <div class="box-footer">
                    <a href="<?php echo site_url(); ?>/clients" class="btn btn-primary add_client_audit">Back</a>
                    <button class="btn btn-success" type="button" class="add_audit" id="add_audit">Submit</button>
                </div>
                <br />
                <table id="datatable" class="table table-bordered table-striped nowrap">
                    <thead>
                        <tr>
                            <th>Last QTA date</th>
                            <th>Next QTA Revision Date</th>
                            <!-- <th>Next Revision Date</th> -->
                            <th>Supporting Document</th>
                            <th>Created By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($audit_records)) {
                            foreach ($audit_records as $audit) {
                        ?>
                                <tr>
                                    <!--<td><?php // echo $audit->id;                 
                                            ?></td>-->
                                    <td><?php echo date('d-M-Y', strtotime($audit->last_audit_date)); ?></td>
                                    <td><?php echo date('d-M-Y', strtotime($audit->next_audit_date)); ?></td>
                                    <!-- <td><?php //echo date('d-M-Y', strtotime($audit->next_revision_date)); ?></td> -->
                                    <td>
                                        <input type="file" name="audit_trans_file<?php echo $audit->id; ?>" class="form-control uploaded_files" id="audit_trans_file<?php echo $audit->id; ?>" />
                                        <input type="button" class="btn btn-sm btn-primary upload_files" value="upload" data-main-id="<?php echo $clients->id; ?>" data-trans-id="<?php echo $audit->id; ?>" />
                                        <br />
                                        <?php
                                        $documents = $this->Clients_model->get_audit_docs($audit->id);
                                        // echo "<pre>".print_r($documents,true)."</pre>";
                                        if (!empty($documents)) {
                                            $file_path = "uploads/clients/" . $clients->id;

                                            foreach ($documents as $doc) {
                                                echo '<br /> <a href="' . base_url($file_path . "/" . $doc->name . '" download="' . $doc->name) . '">' . $doc->name . '<br/> Download</a>';
                                            }
                                        }
                                        ?>

                                    </td>
                                    <td><?php echo $audit->username . ' ' . date('d-M-Y H:i:s', strtotime($audit->created)); ?></td>
                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
                <br />
            </div><!-- /.box-body -->
        <?php } ?>
    </section><!-- /.content -->
</div><!-- /.box -->

<script type="text/javascript">
    function getFormattedDate(date) {
        var year = date.getFullYear();
        var month = (1 + date.getMonth()).toString();
        month = month.length > 1 ? month : '0' + month;
        var day = date.getDate().toString();
        day = day.length > 1 ? day : '0' + day;
        return month + '/' + day + '/' + year;
    }
    $(document).ready(function() {

        $('#approval_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
            endDate: new Date()
        });
        $('#last_audit_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
            endDate: new Date()
        });
        $('#next_audit_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
            startDate: "0"
        });

        // $('#next_revision_date').datepicker({
        //     autoclose: true,
        //     format: "dd-M-yyyy",
        //     todayHighlight: true,
        //     startDate: "0"
        // });


        $('#new_last_audit_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
            endDate: new Date()
        });
        $('#new_next_audit_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
            startDate: "0"
        });

        // $('#new_next_revision_date').datepicker({
        //     autoclose: true,
        //     format: "dd-M-yyyy",
        //     todayHighlight: true,
        //     startDate: "0"
        // });

        /* JQUERY VALIDATIONS */
        $('#clients').validate({
            rules: {
                client_code: {
                    required: true
                },
                name: {
                    required: true
                },
                email: {
                    required: true
                },
                commercial_contact_person: {
                    required: true
                },
                commercial_phone_number: {
                    required: true
                },
                qa_contact_person: {
                    required: true
                },
                qa_phone_number: {
                    required: true
                },
                address: {
                    required: true
                },
                address2: {
                    required: true
                },
                address3: {
                    required: true
                },
                comment: {
                    required: true
                },
                approval_date: {
                    required: true
                },
                last_audit_date: {
                    required: true
                },
                next_audit_date: {
                    required: true
                },
                // next_revision_date: {
                //     required: true
                // },
            },
            messages: {
                client_code: {
                    required: "Client Code is required"
                },
                name: {
                    required: "Name is required"
                },
                email: {
                    required: "Email is required"
                },
                commercial_contact_person: {
                    required: "Commercial Contact Person is required"
                },
                commercial_phone_number: {
                    required: "Commercial Contact Person Number is required"
                },
                qa_contact_person: {
                    required: "QA Contact Person is required"
                },
                qa_phone_number: {
                    required: "QA Contact Number is required"
                },
                address: {
                    required: "Address is required"
                },
                address2: {
                    required: "Address2 is required"
                },
                address3: {
                    required: "Address3 is required"
                },
                comment: {
                    required: "Reason is required"
                },
                approval_date: {
                    required: "Approval date is required"
                },
                last_audit_date: {
                    required: "Last QTA date is required"
                },
                next_audit_date: {
                    required: "Next QTA Approval date is required"
                },
                // next_revision_date: {
                //     required: "Next Revision date is required"
                // },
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

        $('#add_client_audit').validate({
            rules: {

                new_last_audit_date: {
                    required: true
                },
                new_next_audit_date: {
                    required: true
                },
                // new_next_revision_date: {
                //     required: true
                // },

            },
            messages: {

                new_last_audit_date: {
                    required: "Last QTA date is required"
                },
                new_next_audit_date: {
                    required: "Next QTA Revision date is required"
                },
                // new_next_revision_date: {
                //     required: "Next Revision date is required"
                // },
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

        $("#add").on("click", function() {
            if ($("#clients").valid()) {
                var form = $("#clients");
                var form = $('#clients')[0];
                var formData = new FormData(form);
                $.ajax({
                    type: 'POST',
                    url: site_url + "/clients/insert",
                    // data: form.serialize(),
                    processData: false,
                    contentType: false,
                    data: formData,
                    success: function(data) {
                        //                                alert(data); 
                        if (data === 'TRUE') {
                            window.location = site_url + '/clients';
                        } else {
                            if (data == 'Code')
                                $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Clients Code already Exists...</h4></div>");
                            else
                                $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Clients Name already Exists...</h4></div>");
                        }
                    }
                });
            } else
                return false;
        });
        $("#add_audit").click(function() {
            if ($("#add_client_audit").valid()) {
                var formData = new FormData();

                var arc_client_id = $('#arc_client_id').val();
                var last_audit_date = $('#new_last_audit_date').val();
                var next_audit_date = $('#new_next_audit_date').val();
                // var next_revision_date = $('#new_next_revision_date').val();
                var client_code = $('#client_code').val();

                formData.append('client_id', arc_client_id);
                formData.append('client_code', client_code);
                formData.append('last_audit_date', last_audit_date);
                formData.append('next_audit_date', next_audit_date);
                // formData.append('next_revision_date', next_revision_date);


                var filesLength = document.getElementById('audit_add_file').files.length;
                for (var i = 0; i < filesLength; i++) {

                    formData.append("audit_add_file[]", document.getElementById('audit_add_file').files[i]);
                }

                $.ajax({
                    type: 'POST',
                    url: site_url + "/clients/add_client_audit_record",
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
            }
        });
        $("#update").click(function() {
            if ($("#clients").valid()) {
                var id = $("#id").val();
                var client_code = $('#client_code').val().trim();
                var name = $('#name').val().trim();
                var email = $('#email').val().trim();
                var commercial_contact_person = $('#commercial_contact_person').val().trim();
                var commercial_phone_number = $('#commercial_phone_number').val().trim();
                var qa_contact_person = $('#qa_contact_person').val().trim();
                var qa_phone_number = $('#qa_phone_number').val().trim();
                var address = $('#address').val().trim();
                var address2 = $('#address2').val().trim();
                var address3 = $('#address3').val().trim();
                var comment = $('#comment').val().trim();
                var status = $('#status:checked').val();
                var approval_date = $('#approval_date').val();

                $.ajax({
                    type: 'POST',
                    url: site_url + "/clients/update",
                    data: {
                        'id': id,
                        'client_code': client_code,
                        'name': name,
                        'email': email,
                        'commercial_contact_person': commercial_contact_person,
                        'commercial_phone_number': commercial_phone_number,
                        'qa_contact_person': qa_contact_person,
                        'qa_phone_number': qa_phone_number,
                        'address': address,
                        'address2': address2,
                        'address3': address3,
                        'status': status,
                        'comment': comment,
                        'approval_date': approval_date,
                    },
                    success: function(data) {
                        if (data == 'TRUE') {
                            window.location = site_url + '/clients';
                        } else {
                            if (data == 'Code')
                                $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Clients Code already Exists...</h4></div>");
                            else
                                $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Clients Name already Exists...</h4></div>");
                        }
                    }
                });
            } else
                return false;
        });
        $(document).on('click', '.upload_files', function(e) {
            var formData = new FormData();

            var id = $(this).attr('data-trans-id')

            formData.append('trans_id', $(this).attr('data-trans-id'));
            formData.append('client_id', $(this).attr('data-main-id'));

            var filesLength = document.getElementById('audit_trans_file' + id).files.length;
            for (var i = 0; i < filesLength; i++) {
                formData.append("all_client_files[]", document.getElementById('audit_trans_file' + id).files[i]);
            }

            $.ajax({
                type: 'POST',
                url: site_url + "/arc_clients/add_audit_files",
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
    });
</script>