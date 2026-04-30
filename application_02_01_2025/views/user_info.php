<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1> Users </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Small boxes (Stat box) -->
        <?php
        foreach ($view_user as $a) {
        ?>
            <div class="box box-info">
                <div class="users view large-9 medium-8 columns content">
                    <h3><?php echo $a->id; ?> : <?php echo $a->username; ?></h3>
                    <table class="table vertical-table">

                        <tr>
                            <th>Username</th>
                            <td><?php echo $a->username; ?></td>
                        </tr>
                        <tr>
                            <th>Group</th>
                            <td><a href="<?php echo site_url(); ?>/groups/view/<?php echo $a->g_id; ?>"><?php echo $a->name; ?></a></td>
                        </tr>
                        <tr>
                            <th>Job Title</th>
                            <td><?php echo $a->job_title; ?></td>
                        </tr>
                        <tr>
                            <th>Department</th>
                            <td><?php echo $a->department_name; ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?php echo $a->email; ?></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <?php
                                if (($a->status) == '1')
                                    echo 'Active';
                                if (($a->status) == '2')
                                    echo 'OnHold';
                                if (($a->status) == '0')
                                    echo 'Deactive';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Created By</th>
                            <td><?php echo $a->u_username . ' ' . date('d-M-Y H:i:s', strtotime($a->created)); ?></td>
                        </tr>
                    </table>
                    <div class="box-footer">
                        <a href="<?php echo site_url(); ?>/users" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
    </section>
</div>
<?php
        }
?>