<style>
    .datepicker td, .datepicker th {
        width: 40px;
        height: 40px;
    }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Product Inventory
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <?php
                if (!empty($edit_arc_product)) {
                foreach ($edit_arc_product as $p) {

                }
                ?>
                <form id="edit_product" method="post" class="edit_product" accept-charset="utf-8"
                      enctype="multipart/form-data">
                    <div style="display:none;"></div>
                    <div class="form-group">
                        <legend>Edit Product</legend>

                        <div class="input text required">
                            <label for="name">Name</label>
                            <input type="text" name="name" value="<?php echo $p->name; ?>" class="form-control"
                                   required="required" maxlength="200" id="name"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Material-Type">Material Type</label>
                            <select name="material_type_id" class="form-control" id="material_type_id">
                                <?php
                                foreach ($materials as $m) {
                                    if ($m->m_id == $p->m_id) {
                                        $selected = ' selected';
                                    } else {
                                        $selected = '';
                                    }
                                    echo '<option year=' . $m->year . ' prefix=' . $m->prefix . ' records=' . $m->total_record . ' value=' . $m->m_id . $selected . '>' . $m->name . '</option>';
                                }
                                ?>
                            </select>
                            <input type="hidden" id="p_id" value="<?php echo $p->id; ?>">
                            <input type="hidden" id="m_id" value="<?php echo $p->m_id; ?>">
                            <input type="hidden" id="h_arc_ref" value="<?php echo $p->arc_ref; ?>">
                        </div>
                        <div class="input textarea required">
                            <textarea name="description" placeholder="Material Description" class="form-control"
                                      required="required" id="description"
                                      rows="8"><?php echo $p->material_desc; ?></textarea>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Batch-No">Batch No</label>
                            <input type="text" name="batch_no" value="<?php echo $p->batch_no; ?>" class="form-control"
                                   required="required" maxlength="200" id="batch_no"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Qty">Qty</label>
                            <input type="number" name="qty" value="<?php echo $p->qty; ?>" class="form-control"
                                   required="required" maxlength="200" id="qty" min="1"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Packsize">Packsize</label>
                            <input type="text" name="packsize" value="<?php echo $p->packsize; ?>" class="form-control"
                                   required="required" maxlength="200" id="packsize"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Unit-Master">Unit Master</label>
                            <select name="unit_master_id" class="form-control" id="unit_master_id">
                                <?php
                                foreach ($units as $u) {
                                    if ($u->id == $p->u_id) {
                                        $selected = ' selected';
                                    } else {
                                        $selected = ' ';
                                    }
                                    echo '<option value=' . $u->id . $selected . '>' . $u->short_name . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Expiry-Date">Expiry Date</label>
                            <?php
                            //$date = $p->expiry_date;
                            $expiry_date = $p->expiry_date;
                            //$expiry_date = date('d-m-Y', strtotime($date));
                            ?>
                            <input type="" name="expiry_date" value="<?php echo $expiry_date; ?>"
                                   class="form-control datepicker expiry_date" id="expiry_date" maxlength="10"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="calculated_date">Expiry Date (Readable format)</label>
                            <?php
                            //$date = $p->expiry_date;
                            $calculated_date = $p->calculated_date;
                            if ($calculated_date != "NA") {
                                $calculated_date = date("d-m-Y", strtotime($p->calculated_date));
                            }
                            //$expiry_date = date('d-m-Y', strtotime($date));
                            ?>
                            <input type="text" name="calculated_date" class="form-control calculated_date"
                                   id="calculated_date" readonly value="<?php echo $calculated_date ?>"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Ref">Ref No.<span
                                        style="color:red;">(Tentative, May change upon save.)</span></label>
                            <input type="text" name="arc_ref" value="<?php echo $p->arc_ref; ?>" class="form-control"
                                   required="required" maxlength="200" id="arc_ref" readonly=""/>
                        </div>
                        <br>
                        <div class="input select form-group">
                            <label for="Supplier">Supplier</label>
                            <select name="supplier_id" class="form-control" id="supplier_id">
                                <?php
                                foreach ($suppliers as $s) {
                                    if ($s->id == $p->s_id) {
                                        $selected = ' selected';
                                    } else {
                                        $selected = '';
                                    }
                                    echo '<option value=' . $s->id . $selected . '>' . $s->supplier_code . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="input filename required">
                            <label for="Attachment">Attachment</label>
                            <input type="file" name="update_files" class="form-control" id="update_files"/>
                            <div id="file_error_data" class="has-error"></div>
                        </div>
                        <br>
                        <div class="input textarea required">
                            <label for="Comment">Enter Reason to Edit this record</label>
                            <textarea name="comment" class="form-control" required="required" id="comment"></textarea>
                        </div>


                    </div>
                    <div class="box-footer">
                        <a href="<?php echo site_url(); ?>/product" class="btn btn-primary back">Back</a>
                        <button class="btn btn-success update" type="button" id="update">Update</button>
                        <div id="status_update" style="display: none;">
                            <p><img src="<?php echo base_url('images/loader.gif'); ?>"> Please Wait...</p>
                        </div>
                    </div>
            </div>
            </form>
            <?php
            } else {
                ?>
                <form id="add_product" method="post" class="add_product" accept-charset="utf-8"
                      enctype="multipart/form-data">
                    <div style="display:none;"></div>
                    <div class="form-group">
                        <legend>Add Product</legend>
                        <div class="input text required">
                            <label for="name">Name</label>
                            <input type="text" name="name" class="form-control" required="required" maxlength="200"
                                   id="name"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Material-Type">Material Type</label>
                            <select name="material_type_id" class="form-control" id="material_type_id">
                                <option value=""> - - - - - Select Type - - - - -</option>
                                <?php
                                foreach ($materials as $m) {
                                    echo '<option year=' . $m->year . ' prefix=' . $m->prefix . ' records=' . $m->total_record . ' value=' . $m->m_id . '>' . $m->name . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="input textarea required">
                            <textarea name="description" placeholder="Material Description" class="form-control"
                                      required="required" id="description" rows="8"></textarea>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Batch-No">Batch No</label>
                            <input type="text" name="batch_no" class="form-control" required="required" maxlength="200"
                                   id="batch_no"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Qty">Qty</label>
                            <input type="number" name="qty" class="form-control" required="required" maxlength="200"
                                   id="qty" min="1"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Packsize">Packsize</label>
                            <input type="text" name="packsize" class="form-control" required="required" maxlength="200"
                                   id="packsize"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Unit-Master">Unit Master</label>
                            <select name="unit_master_id" class="form-control" id="unit_master_id">
                                <option value=""> - - - - - Select Unit - - - - -</option>
                                <?php
                                foreach ($units as $u) {
                                    echo '<option value=' . $u->id . '>' . $u->short_name . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Expiry-Date">Expiry Date</label>
                            <input type="" name="expiry_date" class="form-control datepicker expiry_date"
                                   id="expiry_date" maxlength="10"/>
                        </div>
                        <br>
                        <?php //if ($this->session->userdata('is_sys_admin') === '1') { ?>
                            <div class="input text required">
                                <label for="calculated_date">Expiry Date (Readable format)</label>
                                <input type="" name="calculated_date" class="form-control calculated_date"
                                id="calculated_date" readonly />
                            </div><br>
                        <?php //} ?>
                        <div class="input text required">
                            <label for="Ref">Ref No.<span
                                        style="color:red;">(Tentative, May change upon save.)</span></label>
                            <input type="text" name="arc_ref" class="form-control" required="required" maxlength="200"
                                   id="arc_ref" readonly=""/>
                        </div>
                        <br>
                        <div class="input select form-group">
                            <label for="Supplier">Supplier</label>
                            <select name="supplier_id" class="form-control" id="supplier_id">
                                <option value=""> - - - - - Select Supplier - - - - -</option>
                                <?php
                                foreach ($suppliers as $s) {
                                    echo '<option value=' . $s->id . '>' . $s->supplier_code . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="input filename required">
                            <label for="Attachment">Attachment</label>
                            <input type="file" name="insert_files" class="form-control" required="required"
                                   id="insert_files"/>
                            <div id="file_error_data" class="has-error"></div>
                        </div>
                    </div>


                    <div class="box-footer">
                        <a href="<?php echo site_url(); ?>/product" class="btn btn-primary back">Back</a>
                        <button class="btn btn-success" type="button" class="add" id="add">Submit</button>
                        <div id="status_update" style="display: none;">
                            <p><img src="<?php echo base_url('images/loader.gif'); ?>"> Please Wait...</p>
                        </div>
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

    $(document).ready(function () {


        $('#created_at').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true
        });


        var file_max_size = 10;  // please privde numbers of mb.
        var year = '';
        var prefix = '';
        var count = '';
        var add_form = document.forms["add_product"];
        var edit_form = document.forms["edit_product"];

        function pad(val, digits) {
            var a = val.toString().length;
            var zero = '';
            for (i = digits; i >= a; i--) {
                zero += '0';
            }
            return zero + val;
        }

        if (add_form) {
            $('#calculated_date').datepicker({
                autoclose: true,
                format: "dd-mm-yyyy",
                todayHighlight: true
            });
            $('#material_type_id').change(function () {
                if (!($('#material_type_id').val() == '')) {
                    year = $('option:selected', this).attr('year');
                    prefix = $('option:selected', this).attr('prefix');
                    count = parseInt($('option:selected', this).attr('records')) + 1;
                    var finalyear = year.substring(2);
                    var counter = pad(count, 4);
                    var arc_ref = finalyear + prefix + counter;
                    $('#arc_ref').val(arc_ref);
                } else {
                    $('#arc_ref').val('');
                }
            });
        } else {
            $('#calculated_date').datepicker({
                autoclose: true,
                format: "dd-mm-yyyy",
                todayHighlight: true
            });

            $('#material_type_id').change(function () {
                var m_id = parseInt($('#m_id').val());
                var new_id = parseInt($('option:selected', this).attr('value'));
                if (!(m_id == new_id)) {
                    year = $('option:selected', this).attr('year');
                    prefix = $('option:selected', this).attr('prefix');
                    count = parseInt($('option:selected', this).attr('records')) + 1;
                    var finalyear = year.substring(2);
                    var counter = pad(count, 4);
                    var arc_ref = finalyear + prefix + counter;
                    $('#arc_ref').val(arc_ref);
                } else {
                    var h_arc_ref = $('#h_arc_ref').val();
                    $('#arc_ref').val(h_arc_ref);
                }
            });
        }

        /*$('#expiry_date').datepicker({
         startDate: "+0d",
         orientation: "auto bottom",
         autoclose: true,
         format: "dd-mm-yyyy"
         });*/

        /* JQUERY VALIDATIONS */

        $.validator.addMethod('filesize', function (value, element, param) {
            // param = size (en bytes) 
            // element = element to validate (<input>)
            // value = value of the element (file name)
            var max_filesize = param * 1024 * 1024;
            console.log(element.files[0].size + "...." + max_filesize);
            return this.optional(element) || (element.files[0].size <= max_filesize)
        }, "File must be less than 10 MB.");

        $.validator.addMethod("uploadFile", function (val, element) {
            var ext = $(element).val().split('.').pop().toLowerCase();
            var allow = new Array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xml', 'excel');
            if (jQuery.inArray(ext, allow) == -1 && ext != "") {
                $(element).val('');
                return false;
            } else {
                return true;
            }
        }, "Accepts Only JPG, GIF, PNG, JPEG, PDF, DOC, XML, EXCEL");


        $("#upload_files").change(function () {
            if ($(this).val() !== "") {
                $(this).rules('add', {
                    required: true,
                    filesize: file_max_size,
                    uploadFile: true
                });
            } else {

            }
        });


        $('#add_product').validate({
            rules: {
                name:
                    {
                        required: true
                    },
                material_type_id:
                    {
                        required: true
                    },
                description:
                    {
                        required: true
                    },
                batch_no: {
                    required: true
                },
                qty: {
                    required: true
                },
                packsize: {
                    required: true
                },
                unit_master_id: {
                    required: true
                },
                expiry_date: {
                    required: true
                },
                calculated_date: {
                    required: true
                },
                supplier_id: {
                    required: true
                },
                insert_files: {
                    required: true,
                    filesize: file_max_size,
                    uploadFile: true
                },
                comment: {
                    required: true
                }
            },
            messages: {
                name: {
                    required: "Name is required"
                },
                material_type_id: {
                    required: "Please Select Material Type"
                },
                description: {
                    required: "Material Description is required"
                },
                batch_no: {
                    required: "Batch No is required"
                },
                qty: {
                    required: "Qty is required"
                },
                packsize: {
                    required: "Packsize is required"
                },
                unit_master_id: {
                    required: "Please Select Unit Master"
                },
                expiry_date: {
                    required: "Expiry Date is required"
                },
                calculated_date: {
                    required: "Expiry Date is required in human redable format"
                },
                supplier_id: {
                    required: "Please Select Supplier"
                },
                insert_files: {
                    required: "Please select file",
                    uploadFile: "Accepts Only JPG, GIF, PNG, JPEG, PDF, DOC, XML, EXCEL",
                    filesize: "File must be less than " + file_max_size + " MB."
                },
                comment: {
                    required: "Reason is required"
                }
            },
            highlight: function (element) {
                $(element).closest('div').addClass('has-error');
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
            }
        });
        $('#edit_product').validate({
            rules: {
                name:
                    {
                        required: true
                    },
                material_type_id:
                    {
                        required: true
                    },
                description:
                    {
                        required: true
                    },
                batch_no: {
                    required: true
                },
                qty: {
                    required: true
                },
                packsize: {
                    required: true
                },
                unit_master_id: {
                    required: true
                },
                expiry_date: {
                    required: true
                },
                supplier_id: {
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
                material_type_id: {
                    required: "Please Select Material Type"
                },
                description: {
                    required: "Material Description is required"
                },
                batch_no: {
                    required: "Batch No is required"
                },
                qty: {
                    required: "Qty is required"
                },
                packsize: {
                    required: "Packsize is required"
                },
                unit_master_id: {
                    required: "Please Select Unit Master"
                },
                expiry_date: {
                    required: "Expiry Date is required"
                },
                supplier_id: {
                    required: "Please Select Supplier"
                },
                comment: {
                    required: "Reason is required"
                }
            },
            highlight: function (element) {
                $(element).closest('div').addClass('has-error');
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
            }
        });
        $("#add").on("click", function () {

            file_size = 1024 * 1024 * file_max_size;
            var valid_file_size = true;
            var fileName = $("#insert_files").val();
            if (fileName) {
                var file = $('#insert_files')[0].files[0];

//                alert(file.size + "..." + file_size)
                if (file.size > file_size) {
                    valid_file_size = false;
                }
            } else {
                $('#file_error_data').html('<big><b>Please select file</b></big>');
                return false;
            }
            if (!valid_file_size) {
                $('#file_error_data').html('<big><b>The File Size should be Less than ' + file_max_size + '-MB...</b></big>');
                return false;
            }

            if ($("#add_product").valid()) {
                var valid_file_size = true;
//                console.log("came to add product");
                var formData = new FormData();

                var file = $('#insert_files')[0].files[0];
                if (file.size > file_size) {
                    valid_file_size = false;
                }


                if (valid_file_size) {
                    $('#status_update').show();
                    $('.back').hide();
                    $('.add').hide();
                    var form = $('#add_product').serialize();
                    formData.append('insert_files', $('input[name=insert_files]')[0].files[0]);
//                    formData.append('files', file);
                    formData.append('postdata', form);
                    formData.append('year', year);
                    formData.append('prefix', prefix);
                    formData.append('count', count);
                    $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/product/insert",
                            data: formData,
                            cache: false,
                            contentType: false,
                            processData: false,
                            success: function (data) {
                                $('#status_update').hide();
                                window.location = site_url + '/product';
                            }
                        });
                } else {
                    $('#file_error_data').html('<big><b>The File Size should be Less than ' + file_max_size + '-MB...</b></big>');
                }
            } else
                return false;
        });
        $("#update").click(function () {
            if ($("#edit_product").valid()) {
                file_size = 1024 * 1024 * file_max_size;
                var valid_file_size = true;
                console.log("came to update product");
                var formData = new FormData();


                var fileName = $("#update_files").val();
                if (fileName) {
                    var file = $('#update_files')[0].files[0];
//                alert(file.size + "..." + file_size)
                    if (file.size > file_size) {
                        valid_file_size = false;
                    }
                }

                if (valid_file_size) {
                    $('#status_update').show();
                    $('.back').hide();
                    $('.update').hide();
                    var form = $('#edit_product').serialize();
                    formData.append('update_files', $('input[name=update_files]')[0].files[0]);
                    formData.append('postdata', form);
                    formData.append('year', year);
                    formData.append('prefix', prefix);
                    formData.append('count', count);
                    formData.append('p_id', $('#p_id').val());
                    $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/product/update",
                            data: formData,
                            contentType: false,
                            processData: false,
                            success: function (data) {
                                $('#status_update').hide();
                                window.location = site_url + '/product';
                            }
                        });
                } else {
                    $('#file_error_data').html('<big><b>The File Size should be Less than ' + file_max_size + '-MB...</b></big>');
                }
            } else
                return false;
        });
    });
</script>