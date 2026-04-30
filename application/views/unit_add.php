<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper"  style="min-height: 611px;">
    <!-- Content Header (Page header) -->
    <div id="error_msg">
    </div>
    <section class="content-header">
        <h1>
            Unit Masters
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form method="post" id="unit_add" accept-charset="utf-8">
                    <div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>
                    <?php
                    if (!empty($edit_unit)) {
                        foreach ($edit_unit as $u) {
                            
                        }
                        ?>
                        <div class="form-group">
                            <legend>Edit Unit Master</legend>
                            <div class="input text required">
                                <label for="short-name">Short Name</label>
                                <input type="text" name="sname" id="sname" value="<?php echo $u->short_name; ?>" class="form-control" required="required" maxlength="200"/>
                            </div>
                            <br>
                            <div class="input text required">
                                <label for="full-name">Full Name</label>
                                <input type="text" name="fname" id="fname" value="<?php echo $u->full_name; ?>" class="form-control" required="required" maxlength="200"/>

                                <input type="hidden" id="id" value="<?php echo $u->id; ?>">
                                <input type="hidden" id="h_sname" value="<?php echo $u->short_name; ?>">
                                <input type="hidden" id="h_fname" value="<?php echo $u->full_name; ?>">
                            </div><br>
                            <div class="input textarea required">
                                <label for="Comment">Enter Reason to Edit this record</label>
                                <textarea name="comment" class="form-control" required="required" id="comment"></textarea>
                            </div>
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/unit_masters" class="btn btn-primary">Back</a> 
                            <button class="btn btn-success" type="button" class="update" id="update">Update</button>
                        </div>
                        <?php
                    } else {
                        ?>
                        <div class="form-group">
                            <legend>Add Unit Master</legend>
                            <div class="input text required">
                                <label for="short-name">Short Name</label>
                                <input type="text" name="sname" id="sname" class="form-control" required="required" maxlength="200"/>
                            </div>
                            <br>
                            <div class="input text required">
                                <label for="full-name">Full Name</label>
                                <input type="text" name="fname" id="fname" class="form-control" required="required" maxlength="200"/>
                            </div>
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/unit_masters" class="btn btn-primary">Back</a> 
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
        $('#unit_add').validate(
                {
                    rules:
                            {
                                sname:
                                        {
                                            required: true
                                        },
                                fname:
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
                                sname:
                                        {
                                            required: "Short Name is required"
                                        },
                                fname:
                                        {
                                            required: "Full Name is required"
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
            if ($("#unit_add").valid())
            {
                var sname = $('#sname').val().trim();
                var fname = $('#fname').val().trim();
                
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/unit_masters/insert",
                            data: {
                                'short_name' : sname,
                                'full_name' : fname
                            },
                            success: function (data)
                            {
                                if (data == 'TRUE')
                                {
                                    window.location = site_url + '/unit_masters';
                                }
                                else
                                {
                                    $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Short Name is already Exists...</h4></div>");
                                }
                            }
                        });
            }
            else
            {
                return false;
            }
        });
        $("#update").click(function ()
        {
            if ($("#unit_add").valid())
            {
                var id = $('#id').val();
                var sname = $('#sname').val().trim();
                var fname = $('#fname').val().trim();
                var comment = $('#comment').val().trim();
                
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/unit_masters/update",
                            data: {
                                'id': id,
                                'sname': sname,
                                'fname': fname,
                                'comment': comment
                            },
                            success: function (data)
                            {
                                if (data === 'TRUE')
                                {
                                    window.location = site_url + '/unit_masters';
                                }
                                else
                                {
                                    $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Short Name is already Exists...</h4></div>");
                                }
                            }
                        });
            }
            else
            {
                return false;
            }
        });
    });
</script>