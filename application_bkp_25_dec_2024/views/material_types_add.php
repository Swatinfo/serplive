<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Material Types
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="material_types" method="post" accept-charset="utf-8">
                    <div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>

                    <?php
                    if (!empty($edit_material))
                    {
                        foreach ($edit_material as $material) {
                            
                        }
                        ?>
                            <div class="form-group">
                                <legend>Edit Material Type</legend>

                                <div class="input text required">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" value="<?php echo $material->name; ?>" class="form-control" required="required" maxlength="200" id="name"/>
                                </div>
                                <div class="input textarea required">
                                    <textarea name="description" placeholder="Material Description" class="form-control" required="required" id="description" rows="5"><?php echo $material->description; ?></textarea>
                                </div><br>
                                <div class="input text required">
                                    <label for="prefix">Prefix</label>
                                    <input type="text" name="prefix" value="<?php echo $material->prefix; ?>" class="form-control" required="required" maxlength="200" id="prefix"/>
                                </div><br>
                                <div class="input select form-group">
                                    <label for="product">Product Used For</label>
        <select name="product_used_for" class="form-control" id="product_used_for">
                <option value="Internal Product" <?php if($material->product_used_for == 'Internal Product') echo 'selected'; ?>>Internal Product</option>
                <option value="Client Product" <?php if($material->product_used_for == 'Client Product') echo 'selected'; ?>>Client Product</option>
                <option value="Both" <?php if($material->product_used_for == 'Both') echo 'selected'; ?>>Both</option>
        </select>
                                </div>
                                <div class="input textarea required">
                                    <label for="Comment">Enter Reason to Edit this record</label>
                                    <textarea name="comment" class="form-control" required="required" id="comment"></textarea>
                                </div>
                            </div>
                            <div class="box-footer">
                                <a href="<?php echo site_url(); ?>/material_types" class="btn btn-primary">Back</a> 
                                <button class="btn btn-success" type="button" class="update" id="update">Update</button>
                            </div>
                        </div>
                        <input type="hidden" id="id" value="<?php echo $material->id; ?>">
                        <input type="hidden" id="h_name" value="<?php echo $material->name; ?>">
                        <input type="hidden" id="h_desc" value="<?php echo $material->description; ?>">
                        <input type="hidden" id="h_prefix" value="<?php echo $material->prefix; ?>">
                        <input type="hidden" id="h_prod_used" value="<?php echo $material->product_used_for; ?>">
                        <?php
                    }
                    else
                    {
                        ?>
                        <div class="form-group">
                            <legend>Add Material Type</legend>
                            <div class="input text required">
                                <label for="name">Name</label>
                                <input type="text" name="name" class="form-control" required="required" maxlength="200" id="name"/>
                            </div>
                            <div class="input textarea required">
                                <textarea name="description" placeholder="Material Description" class="form-control" required="required" id="description" rows="5"></textarea>
                            </div><br>
                            <div class="input text required">
                                <label for="prefix">Prefix</label>
                                <input type="text" name="prefix" class="form-control" required="required" maxlength="200" id="prefix"/>
                            </div><br>
                            <div class="input select form-group">
                                <label for="product">Product Used For</label>
                                <select name="product_used_for" class="form-control" id="product_used_for">
                                    <option value=""> - - - - - SELECT - - - - - </option>
                                    <option value="Internal Product">Internal Product</option>
                                    <option value="Client Product">Client Product</option>
                                    <option value="Both">Both</option>
                                </select>
                            </div><br>
                        </div>
                        <div class="box-footer">
                                <a href="<?php echo site_url(); ?>/material_types" class="btn btn-primary">Back</a> 
                                <button class="btn btn-success" type="button" class="add" id="add">Submit</button>
                        </div>
                        <?php
                    }
                    ?>
                </form>
            </div>
        </div>   
    </section><!-- /.content -->
</div><!-- /.box -->

<script type="text/javascript">

    $(document).ready(function ()
    {
        /* JQUERY VALIDATIONS */
        $('#material_types').validate(
                {
                    rules:
                            {
                                name:
                                        {
                                            required: true
                                        },
                                description:
                                        {
                                            required: true
                                        },
                                prefix: {
                                    required: true
                                },
                                product_used_for: {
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
                        description: {
                            required: "Description is required"
                        },
                        prefix: {
                            required: "Prefix is required"
                        },
                        product_used_for: {
                            required: "Please Select Product"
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
            if ($("#material_types").valid())
            {
                var form = $('#material_types');
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/material_types/insert",
                            data: form.serialize(),
                            success: function (data)
                            {
                                if (data == 'TRUE')
                                {
                                    window.location = site_url + '/material_types';
                                }
                                else
                                {
                                    if(data == 'Name')
                                        $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Material Name already Exists...</h4></div>");
                                    else
                                        $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Prefix already Exists...</h4></div>");
                                }
                            }
                        });
            }
            else
                return false;
        });
        $("#update").click(function ()
        {
            if ($("#material_types").valid())
            {
                var id = $('#id').val();
                var h_name = $('#h_name').val();
                var h_desc = $('#h_desc').val();
                var h_prefix = $('#h_prefix').val();
                var h_prod_used = $('#h_prod_used').val();

                var name = $('#name').val().trim();
                var description = $('#description').val().trim();
                var prefix = $('#prefix').val().trim();
                var product_used_for = $('#product_used_for').val().trim();
                var comment = $('#comment').val().trim();
                
                if (h_name !== name || h_desc !== description || h_prefix !== prefix || h_prod_used !== product_used_for || comment !== '')
                {
                    $.ajax(
                            {
                                type: 'POST',
                                url: site_url + "/material_types/update",
                                data: {
                                    'id': id,
                                    'name': name,
                                    'description': description,
                                    'prefix': prefix,
                                    'product_used_for': product_used_for,
                                    'h_prefix' : h_prefix,
                                    'comment' : comment
                                },
                                success: function (data)
                                {
                                    if (data == 'TRUE')
                                    {
                                        window.location = site_url + '/material_types';
                                    }
                                    else
                                    {
                                        if(data == 'Name')
                                            $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Material Name already Exists...</h4></div>");
                                        else
                                            $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Prefix already Exists...</h4></div>");
                                    }
                                }
                            });
                }
                else
                {
                    window.location = site_url + '/material_types';
                }
            }
            else
                return false;
        });
    });
</script>