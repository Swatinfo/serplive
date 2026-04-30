<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="user_delete" onclick="this.classList.add('hidden')">  
        </div>
    <section class="content-header">
        <h1>
            departments
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h3><?php echo $return_data['name'];?></h3>
            <div class="box">
                <div class="box-body">
                    <table class="table vertical-table">
                        <tr>
                            <th>Name</th>
                            <td><?php echo $return_data['name'];?></td>
                        </tr>
                        <tr>
                            <th>Created By</th>
                            <td><?php echo $return_data['created_by'].' '.date('d-M-Y H:i:s',  strtotime($return_data['created'])); ?></td>
                        </tr>
                    </table>
                    <br>
                    <div class="related">
                        <h4>Related Users</h4>
                        <table cellpadding="0" cellspacing="0" class="table table-hover">
                            <tr>
                                <th>Id</th>
                                <th>Username</th>
                                <th>Created By</th>
                                <th class="actions">Actions</th>
                            </tr>
                            <?php
                            if(count($return_data['child']) >= 1)
                            {
                                foreach ($return_data['child'] as $res)
                                {
                            ?>
                            <tr>
                                <td><?php echo $res['user_id']; ?></td>
                                <td><?php echo $res['unm'];?></td>
                                <td><?php echo $res['u_created_by'].' '.date('d-M-Y H:i:s',  strtotime($res['created']));?></td>
                                <td class="actions">
                                    <a href="<?php echo site_url(); ?>/users/view/<?php echo $res['user_id']; ?>" class="btn btn-primary">View</a>
                                    <a href="<?php echo site_url(); ?>/users/edit/<?php echo $res['user_id']; ?>" class="btn btn-primary">Edit</a>
                                    <button type="button" id="delete" class="btn btn-danger delete" value="<?php echo $res['user_id']; ?>">Delete</button>
                                    <!--<a href="<?php echo site_url(); ?>/users/delete/<?php echo $res['user_id']; ?>" class="btn btn-danger">Delete</a>-->
                                </td>
                            </tr>
                            <?php
                                    }
                            }
                            else
                            {
                                ?>
                                <tr>
                                    <td  colspan="4" class="label label-default">
                                        <h4> No Users Available In This Department... </h4>
                                    </td>
                                <tr>
                                <?php
                            }
                            ?>
                        </table>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/departments" class="btn btn-primary">Back</a> 
                        </div>
                    </div><!-- /.box-body -->
                </div><!-- /.box -->
            </div><!-- /.box -->
        </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->

<script>

    $(function ()
    {
        $(document).on('click', '#delete', function ()
        {
            var obj = $(this);
            var id = $(this).val();
            var job = confirm("Are You Sure to Delete This User Permanently?");
            if(job === true)
            {
                $.ajax(
                        {
                            type: "POST",
                            url: site_url + "/users/delete",
                            data: { 'id' : id },
                            success: function (data)
                            {
                                obj.closest('tr').remove();
                                $('#user_delete').html("<div class='alert alert-success alert-dismissible'><h4>The User has been Deleted...</h4></div>");
                            }
                        });
            }
        });
    });

</script>