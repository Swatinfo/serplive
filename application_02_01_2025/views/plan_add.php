
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper"  style="min-height: 611px;">
    <!-- Content Header (Page header) -->
    <div id="error_msg">
    </div>
    <section class="content-header">
        <h1>
            Plan Masters
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form method="post" id="plan_add" accept-charset="utf-8">
                    <div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>
                    <?php
                    if (!empty($edit_plan)) {
                        foreach ($edit_plan as $plan) {
                            
                        }
                        ?>
                        <div class="form-group">
                            <legend>Edit Plan Master</legend>
                            <div class="input text required">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" value="<?php echo $plan->name; ?>" class="form-control" required="required" maxlength="200"/>
                            </div>
                            <br>
                            <div class="input text required">
                                <label for="name">Days</label>
                                <input type="number" name="days" id="days" value="<?php echo $plan->days; ?>" class="form-control" required="required" min="1" maxlength="200"/>

                                <input type="hidden" id="id" value="<?php echo $plan->id; ?>">
                                <input type="hidden" id="h_name" value="<?php echo $plan->name; ?>">
                                <input type="hidden" id="h_days" value="<?php echo $plan->days; ?>">
                            </div><br>
                            <div class="input textarea required">
                                <label for="Comment">Enter Reason to Edit this record</label>
                                <textarea name="comment" class="form-control" required="required" id="comment"></textarea>
                            </div>
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/plan_masters" class="btn btn-primary">Back</a> 
                            <button class="btn btn-success" type="button" class="update" id="update">Update</button>
                        </div>
                        <?php
                    } else {
                        ?>
                        <div class="form-group">
                            <legend>Add Plan Master</legend>
                            <div class="input text required">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" required="required" maxlength="200"/>
                            </div>
                            <br>
                            <div class="input text required">
                                <label for="name">Days</label>
                                <input type="number" name="days" id="days" class="form-control" required="required" min="1" maxlength="200"/>
                            </div>
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/plan_masters" class="btn btn-primary">Back</a> 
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
        $('#plan_add').validate(
                {
                    rules:
                            {
                                name:
                                        {
                                            required: true
                                        },
                                days:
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
                                            required: "Plan Name is required"
                                        },
                                days:
                                        {
                                            required: "Days is required"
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
            if ($("#plan_add").valid())
            {
                var plan_name = $('#name').val().trim();
                var days = $('#days').val().trim();
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/plan_masters/insert",
                            data: {
                                'name': plan_name,
                                'days': days
                            },
                            success: function (data)
                            {
                                if (data == 'TRUE')
                                {
                                    window.location = site_url + '/plan_masters';
                                }
                                else
                                {
                                    $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Plan Name already Exists...</h4></div>");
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
            if ($("#plan_add").valid())
            {
                var id = $('#id').val();
                var p_name = $('#name').val().trim();
                var days = $('#days').val().trim();
                var comment = $('#comment').val().trim();

                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/plan_masters/update",
                            data: {
                                'id': id,
                                'plan_name': p_name,
                                'days': days,
                                'comment': comment
                            },
                            success: function (data)
                            {
                                if (data === 'TRUE')
                                {
                                    window.location = site_url + '/plan_masters';
                                }
                                else
                                {
                                    $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Plan Name already Exists...</h4></div>");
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