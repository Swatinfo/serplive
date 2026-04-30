<!--$user = $this->Users_model->get_specific_user_by_id($this->session->userdata('id'));
        print_r($user);-->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_company')) {
        $msg = $this->session->flashdata('add_company');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    if ($this->session->flashdata('update_company')) {
        $msg = $this->session->flashdata('update_company');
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
            Company Masters
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($this->session->userdata('id') === '1') { ?>
                    <a href="<?php echo base_url(); ?>index.php/company_masters/company_add" class="btn btn-primary">Add Company</a>
                <?php } ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <!--<th>Id</th>-->
                                <th>Company Name</th>
                                <th>email</th>
                                <th>Contact Person</th>
                                <th>Phone Number</th>
                                <th>Allowed IPs</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
//                            echo '<pre>';
//                            print_r($companies);
//                            echo '</pre>';
                            ?>
                            <?php foreach ($companies as $company) { ?>
                                <tr>
                                    <td>
                                        <?php // if($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration'){ ?>
                                            <a href="<?php echo site_url(); ?>/company_masters/view/<?php echo $company->id; ?>" class="btn btn-primary">View</a>
                                        <?php // } if($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration'){ ?>
                                            <a href="<?php echo site_url(); ?>/company_masters/edit/<?php echo $company->id; ?>" class="btn btn-primary">Edit</a>
                                        <?php // } if($this->session->userdata('id') != $company->id && $permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <button type="button" id="delete" class="btn btn-danger delete" value="<?php echo $company->id; ?>">Delete</button>
                                        <?php // } ?>
                                    </td>
                                    <!--<td id="id"><?php // echo $company->id; ?></td>-->
                                    <td id="name"><?php echo $company->name; ?></td>
                                    <td id="email"><?php echo $company->email; ?></td>
                                    <td id="contact_person"><?php echo $company->contact_person; ?></td>
                                    <td id=""><?php echo $company->phone_number; ?></td>
                                    <td id=""><?php echo $company->allowed_ips; ?></td>
                                    <td id=""><?php echo $company->username.' '.date('d-M-Y H:i:s',  strtotime($company->created)); ?></td>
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
            "scrollX": 1500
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
                        url: site_url + "/company_masters/delete",
                        data: {
                            'id': id,
                            'name': name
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