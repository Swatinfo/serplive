<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper"  style="min-height: 611px;">
    <!-- Content Header (Page header) -->
    <div id="error_msg">
    </div>
    <section class="content-header">
        <h1>
            Status Masters
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form method="post" id="status_add" accept-charset="utf-8">
                    <div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>
                    <?php
                    if (!empty($edit_status)) {
                        foreach ($edit_status as $status) {
                            
                        }
                        ?>
                        <div class="form-group">
                            <legend>Edit Status Master</legend>
                            <?php
                            $readonly = "";
                            if ($status->allow_delete == 0) {
                                $readonly = "readonly=''";
                            }
                            ?>
                            <div class="input text required">
                                <label for="name">Name</label>
                                <input type="text" <?php echo $readonly; ?> name="name" id="name" value="<?php echo $status->name; ?>" class="form-control" required="required" maxlength="200"/>
                            </div>
                            <br>
                            <div class="input text required">
                                <label for="name">Color</label><br>
                                <input type="text" id="color" value="<?php echo $status->color; ?>" class="form-control spectrum">
                            </div><br>
                            <div class="input textarea required">
                                <label for="Comment">Enter Reason to Edit this record</label>
                                <textarea name="comment" class="form-control" required="required" id="comment"></textarea>
                            </div>
                        </div>
                        <input type="hidden" id="h_id" value="<?php echo $status->id; ?>">
                        <input type="hidden" id="h_name" value="<?php echo $status->name; ?>">
                        <input type="hidden" id="h_color" value="<?php echo $status->color; ?>">
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/status_masters" class="btn btn-primary">Back</a> 
                            <button class="btn btn-success" type="button" class="update" id="update">Update</button>
                        </div>
                        <?php
                    } else {
                        ?>
                        <div class="form-group">
                            <legend>Add Status Master</legend>
                            <div class="input text required">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" required="required" maxlength="200"/>
                            </div>
                            <br>
                            <div class="input text required">
                                <label for="name">Color</label><br>
                                <input type="text" id="color" class="form-control spectrum" width="100" height="50" value="#ff99ee">
                            </div>
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/status_masters" class="btn btn-primary">Back</a> 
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
        $("#color").spectrum({
            showInput: true,
            width: 100,
            className: "full-spectrum",
            showInitial: true,
            showPalette: true,
            showSelectionPalette: true,
            maxSelectionSize: 10,
            preferredFormat: "hex",
            localStorageKey: "spectrum.demo",
            move: function (color) {

            },
            show: function () {

            },
            beforeShow: function () {

            },
            hide: function () {

            },
            change: function () {

            },
            palette: [
                ["rgb(0, 0, 0)", "rgb(67, 67, 67)", "rgb(102, 102, 102)",
                    "rgb(204, 204, 204)", "rgb(217, 217, 217)", "rgb(255, 255, 255)"],
                ["rgb(152, 0, 0)", "rgb(255, 0, 0)", "rgb(255, 153, 0)", "rgb(255, 255, 0)", "rgb(0, 255, 0)",
                    "rgb(0, 255, 255)", "rgb(74, 134, 232)", "rgb(0, 0, 255)", "rgb(153, 0, 255)", "rgb(255, 0, 255)"],
                ["rgb(230, 184, 175)", "rgb(244, 204, 204)", "rgb(252, 229, 205)", "rgb(255, 242, 204)", "rgb(217, 234, 211)",
                    "rgb(208, 224, 227)", "rgb(201, 218, 248)", "rgb(207, 226, 243)", "rgb(217, 210, 233)", "rgb(234, 209, 220)",
                    "rgb(221, 126, 107)", "rgb(234, 153, 153)", "rgb(249, 203, 156)", "rgb(255, 229, 153)", "rgb(182, 215, 168)",
                    "rgb(162, 196, 201)", "rgb(164, 194, 244)", "rgb(159, 197, 232)", "rgb(180, 167, 214)", "rgb(213, 166, 189)",
                    "rgb(204, 65, 37)", "rgb(224, 102, 102)", "rgb(246, 178, 107)", "rgb(255, 217, 102)", "rgb(147, 196, 125)",
                    "rgb(118, 165, 175)", "rgb(109, 158, 235)", "rgb(111, 168, 220)", "rgb(142, 124, 195)", "rgb(194, 123, 160)",
                    "rgb(166, 28, 0)", "rgb(204, 0, 0)", "rgb(230, 145, 56)", "rgb(241, 194, 50)", "rgb(106, 168, 79)",
                    "rgb(69, 129, 142)", "rgb(60, 120, 216)", "rgb(61, 133, 198)", "rgb(103, 78, 167)", "rgb(166, 77, 121)",
                    "rgb(91, 15, 0)", "rgb(102, 0, 0)", "rgb(120, 63, 4)", "rgb(127, 96, 0)", "rgb(39, 78, 19)",
                    "rgb(12, 52, 61)", "rgb(28, 69, 135)", "rgb(7, 55, 99)", "rgb(32, 18, 77)", "rgb(76, 17, 48)"]
            ]
        });

        $('#status_add').validate(
                {
                    rules:
                            {
                                name:
                                        {
                                            required: true
                                        },
                                color:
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
                                            required: "Status Name is required"
                                        },
                                color:
                                        {
                                            required: "Please select Color"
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
            if ($("#status_add").valid())
            {
                var status_name = $('#name').val().trim();
                var color = $('#color').val();
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/status_masters/insert",
                            data: {
                                'name': status_name,
                                'color': color
                            },
                            success: function (data)
                            {
                                if (data == 'TRUE')
                                {
                                    window.location = site_url + '/status_masters';
                                }
                                else
                                {
                                    $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Status Name already Exists...</h4></div>");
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
            if ($("#status_add").valid())
            {
                var id = $('#h_id').val();
                var s_name = $('#name').val().trim();
                var color = $('#color').val().trim();
                var comment = $('#comment').val().trim();

                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/status_masters/update",
                            data: {
                                'id': id,
                                'status_name': s_name,
                                'color': color,
                                'comment': comment
                            },
                            success: function (data)
                            {
                                if (data === 'TRUE')
                                {
                                    window.location = site_url + '/status_masters';
                                }
                                else
                                {
                                    $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Status Name already Exists...</h4></div>");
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