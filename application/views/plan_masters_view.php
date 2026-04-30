<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_plan')) {
        $msg = $this->session->flashdata('add_plan');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    if ($this->session->flashdata('update_plan')) {
        $msg = $this->session->flashdata('update_plan');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
    <?php
}
?>
    <div id="plan_delete" onclick="this.classList.add('hidden')">  
    </div>
    <section class="content-header">
        <h1>
            Plan Masters
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo site_url(); ?>/plan_masters/add" class="btn btn-primary">Add Plan Master</a>
                <?php } ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <!--<th>Id</th>-->
                                <th>Name</th>
                                <th>Days</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody>
<?php foreach ($plan as $plan) { ?>
                                <tr>
                                    <td>
                                        <?php if($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration'){ ?>
                                            <a href="<?php echo site_url(); ?>/plan_masters/view/<?php echo $plan->id; ?>" class="btn btn-primary">View</a>
                                        <?php } if($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration'){ ?>
                                            <a href="<?php echo site_url(); ?>/plan_masters/edit/<?php echo $plan->id; ?>" class="btn btn-primary">Edit</a>
                                        <?php } if($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration'){ ?>
                                            <button type="button" id="delete" class="btn btn-danger delete" value="<?php echo $plan->id; ?>">Delete</button>
                                        <?php } ?>
                                    </td>
                                    <!--<td id="id"><?php echo $plan->id; ?></td>-->
                                    <td id="name"><?php echo $plan->name; ?></td>
                                    <td id=""><?php echo $plan->days; ?></td>
                                    <td id="created"><?php echo $plan->username.' '.date('d-M-Y H:i:s',  strtotime($plan->created)); ?></td>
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
            "scrollX": 1100
        });
    });

    $(document).on('click', '#delete', function ()
    {
        var obj = $(this);
        var id = $(this).val();
        var name = obj.closest('tr').find('#name').text();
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
                        url: site_url + "/plan_masters/delete",
                        data: {
                            'id': id,
                            'name' : name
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