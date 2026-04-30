<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Client Products
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                
                    <?php
                    if (!empty($edit_products)) {
                        foreach ($edit_products as $p) {
                            
                        }
                        ?>
                <form id="update_client_products" method="post" accept-charset="utf-8">
                    <div style="display:none;"></div>
                        <div class="form-group">
                            <legend>Edit Client Products</legend>
                <input type="hidden" id="cp_id" value="<?php echo $p->id; ?>">
                            <div class="input password required">
                                <label for="name">Name</label>
                                <input type="text" name="name" value="<?php echo $p->name; ?>" class="form-control" required="required" id="name"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Strength">Strength</label>
                                <input type="text" name="strength" value="<?php echo $p->strength; ?>" class="form-control" required="required" maxlength="200" id="strength"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Unit">Unit</label>
                                <select name="unit" class="form-control" id="unit">
                                    <?php
                                    foreach ($units as $u) {
                                        if ($p->unit == $u->id) {
                                            $selected = ' selected';
                                        } else {
                                            $selected = '';
                                        }
                                        echo '<option value=' . $u->id . $selected . '>' . $u->short_name . '</option>';
                                    }
                                    ?>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="Suffix">Suffix</label>
                                <input type="text" name="suffix" value="<?php echo $p->suffix; ?>" class="form-control" required="required" maxlength="200" id="suffix"/>
                            </div><br>
                            <div class="input select">
                                <label for="Client">Client</label>
                                <select name="client_id" class="form-control" id="client_id">
                                    <?php
                                    foreach ($clients as $c) {
                                        if ($c->id == $p->client_id) {
                                            $selected = ' selected';
                                        } else {
                                            $selected = '';
                                        }
                                        echo '<option value=' . $c->id . $selected . '>' . $c->client_code . '</option>';
                                    }
                                    ?>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="Product-Code">Product Code</label>
                                <input type="text" name="product_code" value="<?php echo $p->product_code; ?>" class="form-control" readonly="" required="required" maxlength="200" id="product_code"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Material-Type">Material Type</label>
                                <select name="material_type_id" class="form-control" id="material_type_id">
                                    <?php
                                    foreach ($materials as $m) {
                                        if ($m->id == $p->material_type_id) {
                                            $selected = ' selected';
                                        } else {
                                            $selected = '';
                                        }
                                        echo '<option prefix=' . $m->prefix . ' value=' . $m->id . $selected . '>' . $m->name . '</option>';
                                    }
                                    ?>
                                </select>
                            </div><br>
                            <div class="input textarea required">
                                <label for="Comment">Enter Reason to Edit this record</label>
                                <textarea name="comment" class="form-control" required="required" id="comment"></textarea>
                            </div><br>
                            <div class="input checkbox">
                                <input type="hidden" id="id" value="<?php echo $p->id; ?>" >
                                <label for="status">
                                    <input type="radio" name="status" id="status" value="Active" <?php if(($p->status_master_id) == '1'){ echo "checked=checked";}  ?>>   Active &nbsp;&nbsp;
                                    <input type="radio" name="status" id="status" value="OnHold" <?php if(($p->status_master_id) == '2'){ echo "checked=checked";}  ?>>   OnHold &nbsp;&nbsp;
                                    <input type="radio" name="status" id="status" value="Deactive" <?php if(($p->status_master_id) == '0'){ echo "checked=checked";}  ?>>   Deactive &nbsp;&nbsp;
                                </label>
                            </div>
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/client_products" class="btn btn-primary">Back</a> 
                            <button class="btn btn-success" type="button" class="update" id="update">Update</button>
                        </div>
                    </form>
                        <?php
        } else {
                        ?>
                <form id="add_client_products" method="post" accept-charset="utf-8">
                    <div style="display:none;"></div>
                        <div class="form-group">
                            <legend>Add Client Products</legend>
                            <div class="input password required">
                                <label for="name">Name</label>
                                <input type="text" name="name" class="form-control" required="required" id="name"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Strength">Strength</label>
                                <input type="text" name="strength" class="form-control" required="required" maxlength="200" id="strength"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Unit">Unit</label>
                                <select name="unit" class="form-control" id="unit">
                                    <option value=""> - - - - - SELECT - - - - - </option>
                                        <?php
                                        foreach ($units as $u) {
                                            echo '<option value=' . $u->id . '>' . $u->short_name . '</option>';
                                        }
                                        ?>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="Suffix">Suffix</label>
                                <input type="text" name="suffix" class="form-control" required="required" maxlength="200" id="suffix"/>
                            </div><br>
                            <div class="input select">
                                <label for="Client">Client</label>
                                <select name="client_id" class="form-control" id="client_id">
                                    <option value=""> - - - - - SELECT - - - - - </option>
                                        <?php
                                        foreach ($clients as $c) {
                                            echo '<option value=' . $c->id . '>' . $c->client_code . '</option>';
                                        }
                                        ?>
                                </select>
                            </div><br>
                            <div class="input text required">
                                <label for="Product-Code">Product Code</label>
                                <input type="text" name="product_code" class="form-control" readonly="" required="required" maxlength="200" id="product_code"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Material-Type">Material Type</label>
                                <select name="material_type_id" class="form-control" id="material_type_id">
                                    <option prefix='' value=""> - - - - - SELECT - - - - - </option>
                                    <?php
                                    foreach ($materials as $m) {
                                        echo '<option prefix=' . $m->prefix . ' value=' . $m->id . '>' . $m->name . '</option>';
                                    }
                                    ?>
                                </select>
                            </div><br>
                            <input type="radio" name="status" id="status" value="Active" checked="">   Active &nbsp;&nbsp;
                            <input type="radio" name="status" id="status" value="OnHold">   OnHold &nbsp;&nbsp;
                            <input type="radio" name="status" id="status" value="Deactive">   Deactive &nbsp;&nbsp;
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/client_products" class="btn btn-primary">Back</a> 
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

    $(document).ready(function ()
    {
        $('#strength , #suffix ').keyup(function ()
        {
//            $('#material_type_id').change(function ()
//            {
//                var suffix = $('#suffix').val().trim();
//                var strength = $('#strength').val().trim();
//                var m_type_code = $('option:selected', this).attr('prefix');
//                var product_code = m_type_code + suffix + strength;
//                $('#product_code').val(product_code);
//            });
            var suffix = $('#suffix').val().trim();
            var strength = $('#strength').val().trim();
//            var m_type_code = $('#material_type_id').find(':selected').attr('prefix');
            var product_code = suffix + strength;
            $('#product_code').val(product_code);
        });

        /* JQUERY VALIDATIONS */
        $('#add_client_products , #update_client_products').validate(
                {
                    rules:
                            {
                                name: {
                                    required: true
                                },
                                strength: {
                                    required: true
                                },
                                unit: {
                                    required: true
                                },
                                suffix: {
                                    required: true
                                },
                                client_id: {
                                    required: true
                                },
                                product_code: {
                                    required: true
                                },
                                material_type_id: {
                                    required: true
                                },
                                status_master_id: {
                                    required: true
                                },
                                comment: {
                                    required: true
                                }
                            },
                    messages:
                            {
                                name: {
                                    required: "Name is required"
                                },
                                strength: {
                                    required: "Strength is required"
                                },
                                unit: {
                                    required: "Please Select Unit"
                                },
                                suffix: {
                                    required: "Suffix is required"
                                },
                                client_id: {
                                    required: "Please Select Client"
                                },
                                product_code: {
                                    required: "Product Code is required"
                                },
                                material_type_id: {
                                    required: "Please Select Material Type"
                                },
                                status_master_id: {
                                    required: "Please Select Status Type"
                                },
                                comment: {
                                    required: "Reason is required"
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
        $("#add").on("click", function ()
        {
            if ($("#add_client_products").valid())
            {
                var form = $("#add_client_products");
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/client_products/insert",
                            data: form.serialize(),
                            success: function (data)
                            {
                                window.location = site_url + '/client_products';
                            }
                        });
            }
            else
                return false;
        });
        $("#update").click(function ()
        {
            if ($("#update_client_products").valid())
            {
                var id = $('#cp_id').val();
                var update_form = $('#update_client_products').serialize() + "&id=" + id;                

                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/client_products/update",
                            data: update_form,
                            success: function (data)
                            {
                                window.location = site_url + '/client_products';
                            }
                        });
            }
            else
                return false;
        });
    });
</script>