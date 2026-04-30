<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper"  style="min-height: 611px;">
    <!-- Content Header (Page header) -->
    <div id="error_msg">
    </div>
    <section class="content-header">
        <h1>
            Departments
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form method="post" id="departments_add" accept-charset="utf-8">
                    <div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>
                    <?php
                    if (!empty($departments)) {
                        foreach ($departments as $grp) {
                            
                        }
                        ?>
                        <div class="form-departments">
                            <legend>Edit departments</legend>
                            <div class="input text required">
                                <label for="name">Name</label>
                                <input type="hidden" id="g_id" value="<?php echo $grp->id; ?>">
                                <input type="hidden" id="g_name" value="<?php echo $grp->name; ?>">
                                <input type="text" name="name" id="name" value="<?php echo $grp->name; ?>" class="form-control" required="required" maxlength="200"/>
                            </div><br>
                            <div class="input textarea required">
                                <label for="Comment">Enter Reason to Edit this record</label>
                                <textarea name="comment" class="form-control" required="required" id="comment"></textarea>
                            </div>
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/departments" class="btn btn-primary">Back</a> 
                            <button class="btn btn-success" type="button" class="update" id="update">Update</button>
                        </div>
                        <?php
                    } else {
                        ?>
                        <div class="form-departments">
                            <legend>Add Department</legend>
                            <div class="input text required">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" required="required" maxlength="200"/>
                            </div>
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/departments" class="btn btn-primary">Back</a> 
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
        $('#departments_add').validate(
                {
                    rules:
                            {
                                name:
                                        {
                                            required: true
                                        },
                                comment:
                                        {
                                            required: true
                                        }
                            },
                    messages:
                            {
                                name:
                                        {
                                            required: "Department Name is required"
                                        },
                                comment:
                                        {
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
            if ($("#departments_add").valid())
            {
                var grp_name = $('#name').val().trim();

                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/departments/insert",
                            data: {'grp_name': grp_name},
                            success: function (data)
                            {
                                if (data == 'TRUE')
                                {
                                    window.location = site_url + '/departments';
                                }
                                else
                                {
                                    $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The department Name already Exists...</h4></div>");
                                }
                            }
                        });
            }
            else
                return false;
        });
        $("#update").click(function ()
        {
            if ($("#departments_add").valid())
            {
                var id = $('#g_id').val();
                var grp_name = $('#name').val().trim();
                var comment = $('#comment').val().trim();

                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/departments/update",
                            data: {
                                'id': id,
                                'grp_name': grp_name,
                                'comment': comment
                            },
                            success: function (data)
                            {
                                if (data == 'TRUE')
                                {
                                    window.location = site_url + '/departments';
                                }
                                else
                                {
                                    $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The department Name already Exists...</h4></div>");
                                }
                            }
                        });
            }
            else {
                return false;
            }
        });
    });
</script>