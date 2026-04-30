<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_partner')) {
        $msg = $this->session->flashdata('add_partner');
    ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
    <?php
    }
    if ($this->session->flashdata('update_partner')) {
        $msg = $this->session->flashdata('update_partner');
    ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
    <?php
    }
    ?>
    <div id="partner_delete" onclick="this.classList.add('hidden')">
    </div>
    <section class="content-header">
        <h1>
        Client Vendors
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo base_url(); ?>index.php/partners/add" class="btn btn-primary">Add Client Vendor</a>
                <?php } ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <!--<th>Id</th>-->
                                <th>Status</th>
                                <th>Client Vendor ID</th>
                                <th>Client Vendor Name</th>
                                <th>QA Personal</th>
                                <th>QA Contact</th>
                                <th>Commercial Personal</th>
                                <th>Commercial Contact</th>
                                <th>Approved On</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($partners as $p) { ?>
                                <tr>
                                    <td>
                                        <?php if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/partners/view/<?php echo $p->id; ?>" class="btn btn-primary">View</a>
                                        <?php }
                                        if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/partners/edit/<?php echo $p->id; ?>" class="btn btn-primary">Edit</a>
                                        <?php }
                                        if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <button type="button" id="delete" class="btn btn-danger delete" value="<?php echo $p->id; ?>">Delete</button>
                                        <?php } ?>
                                    </td>
                                    <!--<td id="id"><?php echo $p->id; ?></td>-->
                                    <td>
                                        <?php
                                        if (($p->status) == '1')
                                            echo 'Active';
                                        if (($p->status) == '2')
                                            echo 'OnHold';
                                        if (($p->status) == '0')
                                            echo 'Deactive';
                                        ?>
                                    </td>
                                    <td id="partner_code"><?php echo $p->partner_code; ?></td>
                                    <td><?php echo $p->name; ?></td>
                                    <td><?php echo $p->qa_contact_person; ?></td>
                                    <td><?php echo $p->qa_phone_number; ?></td>
                                    <td><?php echo $p->commercial_contact_person; ?></td>
                                    <td><?php echo $p->commercial_phone_number; ?></td>
                                    <td><?php echo ($p->approval_date != null) ? date('d-M-Y', strtotime($p->approval_date)) : "-" ?></td>
                                    <td><?php echo $p->username . ' ' . date('d-M-Y H:i:s', strtotime($p->created)); ?></td>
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
            "scrollX": 1700,
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'copy',
                    exportOptions: {
                        columns: [2, 3, 4, 5, 6, 7]
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: [2, 3, 4, 5, 6, 7]
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: [2, 3, 4, 5, 6, 7]
                    }
                }
            ]
        });
    });


    $(document).on('click', '#delete', function() {
        var obj = $(this);
        var id = $(this).val();
        var partner_code = obj.closest('tr').find('#partner_code').text();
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
                    url: site_url + "/partners/delete",
                    data: {
                        'id': id,
                        'partner_code': partner_code
                    },
                    success: function(data) {
                        obj.closest('tr').remove();
                    }
                });
                swal("Deleted", "Record  has been deleted.", "success");
            });

    });
</script>