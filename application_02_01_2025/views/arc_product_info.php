<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1> Product Inventory </h1>
    </section>        
    <!-- Main content -->
    <section class="content">
        <!-- Small boxes (Stat box) -->
        <?php
        foreach ($view_arc_product as $ap) {
            
        }
        ?>
        <div class="users view large-9 medium-8 columns content">
            <h3><?php echo $ap->name; ?></h3>
            <div class="box box-info">
                <table class="table vertical-table">
                    <tr>
                        <th>Name</th>
                        <td><?php echo $ap->name; ?></td>
                    </tr>
                    <tr>
                        <th>Material Type</th>
                        <td><a href="<?php echo site_url(); ?>/material_types/view/<?php echo $ap->material_type_id; ?>"><?php echo $ap->m_name; ?></a></td>
                    </tr>
                    <tr>
                        <th>Material Description</th>
                        <td><?php echo $ap->material_desc; ?></a></td>
                    </tr>
                    <tr>
                        <th>Unit</th>
                        <td><?php echo $ap->short_name; ?></td>
                    </tr>
                    <tr>
                        <th>Batch No</th>
                        <td><?php echo $ap->batch_no; ?></td>
                    </tr>
                    <tr>
                        <th>Expiry Date</th>
                        <!-- <td><?php echo date('d-M-Y', strtotime($ap->expiry_date)); ?></td> -->
                        <td><?php echo $ap->expiry_date; ?></td>
                    </tr>
                    <tr>
                        <th>Supplier Name</th>
                        <td><a href="<?php echo site_url(); ?>/suppliers/view/<?php echo $ap->supplier_id; ?>"><?php echo $ap->s_name; ?></a></td>
                    </tr>
                    <tr>
                        <th>Quantity</th>
                        <td><?php echo $ap->qty; ?></td>
                    </tr>
                    <tr>
                        <th>Reference No.</th>
                        <td><?php echo $ap->arc_ref; ?></td>
                    </tr>
                    <tr>
                        <th>Created By</th>
                        <td><?php echo $ap->username . ' ' . date('d-M-Y', strtotime($ap->created)); ?></td>
                    </tr>
                </table>

                <input type="hidden" name="arc_ref" id="arc_ref" value="<?php echo $ap->arc_ref; ?>">
                <input type="hidden" name="id" id="id" value="<?php echo $ap->id; ?>">

                <div class="box-footer">
                    <a href="<?php echo site_url(); ?>/product" class="btn btn-primary">Back</a>
                    <?php if ($this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'QA') { ?>
                        <input type="button" id="" data-toggle = "collapse" data-target = "#comments" class = "btn btn-success" value = "Enable Print Label">
                    <?php } ?>
                </div>
            </div>

            <div id="comments" hidden="">
                <form method="post" id="product" accept-charset="utf-8">
                    <label>Enter reason to enable</label>
                    <textarea rows ="7" style="width:100%" id="comment" name="comment"></textarea><br>
                    <?php if ($this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'QA') { ?>
                        <input type="button" id="enable_label" class = "btn btn-success" style="margin-top: 10px;" value = "Enable Print Label">
                    <?php } ?>
                </form>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">

    $(document).ready(function ()
    {
        $('#arc_product').validate(
                {
                    rules:
                            {
                                comment:
                                        {
                                            required: true
                                        }
                            },
                    messages:
                            {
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
        $("#enable_label").on("click", function ()
        {
            if ($("#arc_product").valid())
            {
                var id = $('#id').val();
                var comment = $('#comment').val().trim();
                var arc_ref = $('#arc_ref').val().trim();
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/product/enable_print_label",
                            data: {
                                'id': id,
                                'arc_ref': arc_ref,
                                'comment': comment
                            },
                            success: function (data)
                            {
                                swal({
                                    title: "Success",
                                    text: 'Print label button enabled successfully...',
                                    type: "success"
                                },
                                function () {
                                    window.location = site_url + '/product';
                                });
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