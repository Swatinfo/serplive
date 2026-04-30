<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_material')) {
        $msg = $this->session->flashdata('add_material');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    if ($this->session->flashdata('update_material')) {
        $msg = $this->session->flashdata('update_material');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
    <?php
}
?>
    <div id="material_delete" onclick="this.classList.add('hidden')">  
    </div>
    <section class="content-header">
        <h1>
            Material Types
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo site_url(); ?>/material_types/add" class="btn btn-primary">Add Material Type</a> 
                <?php } ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <!--<th>Id</th>-->
                                <th>Name</th>
                                <th>Prefix</th>
                                <th>Product Used For</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody>
<?php foreach ($materials as $m) { ?>
                                <tr>
                                    <td>
                                        <?php if($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration'){ ?>
                                            <a href="<?php echo site_url(); ?>/material_types/view/<?php echo $m->id; ?>" class="btn btn-primary">View</a>
                                        <?php } if($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration'){ ?>
                                            <a href="<?php echo site_url(); ?>/material_types/edit/<?php echo $m->id; ?>" class="btn btn-primary">Edit</a>
                                        <?php } if($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration'){ ?>
                                            <button type="button" id="delete" class="btn btn-danger delete" value="<?php echo $m->id; ?>">Delete</button>
                                        <?php } ?>
                                    </td>
                                    <!--<td id="id"><?php echo $m->id; ?></td>-->
                                    <td id="name"><?php echo $m->name; ?></td>
                                    <td id="prefix"><?php echo $m->prefix; ?></td>
                                    <td><?php echo $m->product_used_for; ?></td>
                                    <td><?php echo $m->username.' '.date('d-M-Y H:i:s',  strtotime($m->created)); ?></td>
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
            "scrollX": 1200
        });
    });
    $(document).on('click', '#delete', function ()
    {
        var obj = $(this);
        var id = $(this).val();
        var prefix = obj.closest('tr').find('#prefix').text();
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
                        url: site_url + "/material_types/delete",
                        data: {
                            'id': id,
                            'prefix':prefix,
                            'name':name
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