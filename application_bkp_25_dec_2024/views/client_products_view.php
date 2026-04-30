<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_client_product')) {
        $msg = $this->session->flashdata('add_client_product');
    ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
    <?php
    }
    if ($this->session->flashdata('update_client_product')) {
        $msg = $this->session->flashdata('update_client_product');
    ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
    <?php
    }
    ?>
    <div id="delete_client_product" onclick="this.classList.add('hidden')">
    </div>
    <section class="content-header">
        <h1>
            Client Products
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo base_url(); ?>index.php/client_products/add" class="btn btn-primary">Add Client Product</a>
                <?php } ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Status</th>
                                <th>Product Code</th>
                                <th>Product Type</th>
                                <th>Product Name</th>
                                <th>Strength</th>
                                <th>Unit</th>
                                <th>Suffix</th>
                                <th>Client</th>
                                <th>Created By</th>
                                <th style="display: none;">Created on</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($client_products as $cp) { ?>
                                <tr>
                                    <td>
                                        <?php if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/client_products/view/<?php echo $cp->id; ?>" class="btn btn-primary">View</a>
                                        <?php }
                                        if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/client_products/edit/<?php echo $cp->id; ?>" class="btn btn-primary">Edit</a>
                                        <?php }
                                        if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <button type="button" id="delete" class="btn btn-danger delete" value="<?php echo $cp->id; ?>">Delete</button>
                                        <?php } ?>
                                        <input type="hidden" id="product_code" value="<?php echo $cp->product_code; ?>">
                                    </td>

                                    <td>
                                        <?php
                                        if (($cp->status_master_id) == '1')
                                            echo 'Active';
                                        if (($cp->status_master_id) == '2')
                                            echo 'OnHold';
                                        if (($cp->status_master_id) == '0')
                                            echo 'Deactive';
                                        ?>
                                    </td>
                                    <td><?php echo $cp->product_code; ?></td>
                                    <td><?php echo $cp->m_type; ?></td>
                                    <td><?php echo $cp->name; ?></td>
                                    <td><?php echo $cp->strength; ?></td>
                                    <td><?php echo $cp->short_name; ?></td>
                                    <td><?php echo $cp->suffix; ?></td>
                                    <td>
                                        <a href="<?php echo site_url() . '/clients/view/' . $cp->client_id; ?>">
                                            <?php echo $cp->client_code; ?>
                                        </a>
                                    </td>
                                    <td><?php echo $cp->username . ' ' . date('d-M-Y H:i:s', strtotime($cp->created)); ?></td>
                                    <td style="display: none;"><?php echo date('d-M-Y', strtotime($cp->created)); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->

<script>
    $(function() {
        $("#datatable").dataTable({
            "bPaginate": true,
            "bLengthChange": true,
            "bFilter": true,
            "bSort": true,
            "bInfo": true,
            "bAutoWidth": false,
            "scrollX": 750,
            "iDisplayLength": 50,
            "aLengthMenu": [
                [10, 25, 50, 100, 200, -1],
                [10, 25, 50, 100, 200, "All"]
            ],
            //            "aaSorting": [[0, 'asc']],
            "aoColumns": [

                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": false,
                    "bSearchable": false,
                    "bSortable": true
                },
            ],
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'copy',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
                    }
                }
            ]
        });
    });
    $(document).on('click', '#delete', function() {
        var obj = $(this);
        var id = $(this).val();
        var product_code = $(this).closest('tr').find('#product_code').val();
        swal({
                title: "Are you sure?",
                text: "You will not be able recover this record",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes delete it!",
                closeOnConfirm: false
            },
            function() {

                $.ajax({
                    type: "POST",
                    url: site_url + "/client_products/delete",
                    data: {
                        'id': id,
                        'product_code': product_code,
                    },
                    success: function(data) {
                        obj.closest('tr').remove();
                    }
                });
                swal("Deleted", "Record  has been deleted.", "success");
            });

    });
</script>