<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_user')) {
        $msg = $this->session->flashdata('add_user');
    ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
    <?php
    }
    if ($this->session->flashdata('update_user')) {
        $msg = $this->session->flashdata('update_user');
    ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
    <?php
    }
    ?>
    <div id="user_delete" onclick="this.classList.add('hidden')">
    </div>
    <section class="content-header">
        <h1>
            Users
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo base_url(); ?>index.php/users/users_add" class="btn btn-primary">Add User</a>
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
                                <td>Name</td>
                                <th>Username</th>
                                <th>Group</th>
                                <th>Job Title</th>
                                <th>Department</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            //                            echo '<pre>';
                            //                            print_r($users);
                            //                            echo '</pre>';
                            //                            echo $this->session->userdata('group_name');
                            ?>
                            <?php foreach ($users as $user) { ?>
                                <tr>
                                    <td>

                                        <?php if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/users/view/<?php echo $user->id; ?>" class="btn btn-primary">View</a>
                                        <?php }
                                        if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/users/edit/<?php echo $user->id; ?>" class="btn btn-primary">Edit</a>
                                        <?php }
                                        if ($this->session->userdata('id') != $user->id && $permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <button type="button" id="delete" class="btn btn-danger delete" value="<?php echo $user->id; ?>">Delete
                                            </button>
                                        <?php } ?>
                                        <?php if (($this->session->userdata("remove_user_lock") == 1 || $this->session->userdata('id') == 1) && ($user->attampt >= 3 || $user->is_logged_in == 1)) { ?>
                                            <br />
                                            <button type="button" id="remove_user_lock" class="btn btn-danger remove_user_lock" value="<?php echo $user->id; ?>">Remove User Lock
                                            </button>
                                        <?php } ?>
                                    </td>
                                    <!--<td id="id"><?php echo $user->id; ?></td>-->
                                    <td>
                                        <?php
                                        if (($user->status) == '1')
                                            echo 'Active';
                                        if (($user->status) == '2')
                                            echo 'OnHold';
                                        if (($user->status) == '0')
                                            echo 'Deactive';
                                        ?>
                                    </td>
                                    <td id="fullname">
                                        <?php
                                        $imageUrl = "";
                                        if (file_exists($user->image)) {
                                            $imageUrl = base_url($user->image);
                                        } else {
                                            $imageUrl = base_url("uploads/dp/default.jpg");
                                        }
                                        ?>

                                        <!--                                    <img src="-->
                                        <?php //echo base_url($user->image); 
                                        ?><!--" height="50"/>-->
                                        <img src="<?php echo $imageUrl; ?>" height="50" />
                                        <?php echo $user->first_name . " " . $user->last_name; ?>
                                    </td>
                                    <td id="username">
                                        <?php echo $user->username; ?>
                                    </td>
                                    <td id="name"><?php echo $user->name; ?></td>
                                    <td id="job_title"><?php echo $user->job_title; ?></td>
                                    <td id="desg"><?php echo $user->department_name; ?></td>
                                    <td id="created"><?php echo $user->u_username . ' ' . date('d-M-Y H:i:s', strtotime($user->created)); ?></td>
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
            "pageLength": 50,
            "bFilter": true,
            "bSort": true,
            "bInfo": true,
            "bAutoWidth": false,
            "scrollX": 1500,
            "lengthMenu": [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'copy',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7]
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7]
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7]
                    }
                }
            ]
        });
    });
    $(document).on('click', '#delete', function() {
        var obj = $(this);
        var id = $(this).val();
        var username = obj.closest('tr').find('#username').text();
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
                    url: site_url + "/users/delete",
                    data: {
                        'id': id,
                        'username': username
                    },
                    success: function(data) {
                        obj.closest('tr').remove();
                    }
                });
                swal("Deleted", "Record  has been deleted.", "success");
            });

    });
    $(document).on('click', '#remove_user_lock', function() {
        var obj = $(this);
        var id = $(this).val();
        var username = obj.closest('tr').find('#username').text();
        swal({
                title: "Are you sure?",
                text: "You want to remove userlock?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes remove it!",
                closeOnConfirm: false
            },
            function() {

                $.ajax({
                    type: "POST",
                    url: site_url + "/users/remove_user_lock",
                    data: {
                        'id': id,
                        'username': username
                    },
                    success: function(data) {
                        //                                    obj.closest('tr').remove();
                        window.location.href = window.location.href;
                    }
                });
                swal("User Unlocked", "Record  has been Unlocked.", "success");
            });

    });
</script>