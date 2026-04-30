<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_client')) {
        $msg = $this->session->flashdata('add_client');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    if ($this->session->flashdata('update_client')) {
        $msg = $this->session->flashdata('update_client');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    ?>
    <div id="client_delete" onclick="this.classList.add('hidden')">  
    </div>
    <section class="content-header">
        <h1>
            Clients
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo base_url(); ?>index.php/clients/add" class="btn btn-primary">Add Clients</a>
                <?php } ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Status</th>
                                <th>Client ID</th>
                                <th>Client Name</th>
                                <th>QA Personal</th>
                                <th>QA Contact</th>
                                <th>Commercial Personal</th>
                                <th>Commercial Contact</th>
                                <th>Approved On</th>
                                <th>Created By</th>
                                <th style="display: none;">Created On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clients as $c) { ?>
                                <tr>
                                    <td>
                                        <?php if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/clients/view/<?php echo $c->id; ?>" class="btn btn-primary">View</a>
                                        <?php } if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/clients/edit/<?php echo $c->id; ?>" class="btn btn-primary">Edit</a>
                                        <?php } if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <button type="button" id="delete" class="btn btn-danger delete" value="<?php echo $c->id; ?>">Delete</button>
                                        <?php } ?>
                                    </td>                                    
                                    <td>
                                        <?php
                                        if (($c->status) == '1')
                                            echo 'Active';
                                        if (($c->status) == '2')
                                            echo 'OnHold';
                                        if (($c->status) == '0')
                                            echo 'Deactive';
                                        ?>
                                    </td>
                                    <td id="client_code"><?php echo $c->client_code; ?></td>
                                    <td><?php echo $c->name; ?></td>
                                    <td><?php echo $c->qa_contact_person; ?></td>
                                    <td><?php echo $c->qa_phone_number; ?></td>
                                    <td><?php echo $c->commercial_contact_person; ?></td>
                                    <td><?php echo $c->commercial_phone_number; ?></td>
                                    <td><?php echo ($c->approval_date != null) ? date('d-M-Y', strtotime($c->approval_date)) : "-" ?></td>
                                    <td><?php echo $c->username . ' ' . date('d-M-Y H:i:s', strtotime($c->created)); ?></td>
                                    <td style="display: none;"><?php echo   date('d-M-Y', strtotime($c->created)); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->

<script>
    $(function ()
    {
        $("#datatable").dataTable({
            "bPaginate": true,
            "bLengthChange": true,
            "bFilter": true,
            "bSort": true,
            "bInfo": true,
            "bAutoWidth": false,
            "scrollX": 1500,
            dom: 'lBfrtip',
            buttons: [
                {
                    extend: 'copy',
                    exportOptions: {
                        columns: [2,3,4,5,6,7,9]
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: [2,3,4,5,6,7,9]
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: [2,3,4,5,6,7,9]
                    }
                }
            ]
        });
    });
    $(document).on('click', '#delete', function ()
    {
        var obj = $(this);
        var id = $(this).val();
        var client_code = obj.closest('tr').find('#client_code').text();
        swal({
            title: "Are you sure?",
            text: "You will not be able recover this record",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes delete it!",
            closeOnConfirm: false
        },
        function () {

            $.ajax(
                    {
                        type: "POST",
                        url: site_url + "/clients/delete",
                        data: {
                            'id': id,
                            'client_code': client_code
                        },
                        success: function (data)
                        {
                            obj.closest('tr').remove();
                        }
                    });
            swal("Deleted", "Record  has been deleted.", "success");
        });

    });
</script>