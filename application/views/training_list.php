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
            Training's
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo base_url(); ?>index.php/training/add_training" class="btn btn-primary">Add
                        Training</a>
                <?php } ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                        <tr>
                            <th style="width: 34%;">Action</th>
                            <!--<th>Department</th>-->
                            <th style="width: 3%;">User Training Status</th>
                            <?php if ($permissions->download_training_status == 1 || $this->session->userdata('is_sys_admin') === '1') { ?>
                                <th style="width: 3%;">Training Status</th>
                            <?php } ?>
                            <th style="width: 10%;">Training Type</th>
                            <th style="width: 10%;">Ref. No.</th>
                            <th style="width: 10%;">Version</th>
                            <th style="width: 10%;">Target Date</th>
                            <th style="width: 20%;">Created By</th>
                        </tr>
                        </thead>
                        <tbody>

                        <?php
                        //                            print_r($status);
                        $all_status = array();
                        foreach ($status as $stat) {
                            $all_status[] = array(
                                'id' => $stat->id,
                                'color' => $stat->color,
                                'name' => $stat->name,
                            );
                        }
                        foreach ($trainings as $training) {
                            $training_users = $this->Training_model->get_all_training_users($training->id);
                            $creator_name = $this->Training_model->get_training_creator($training->id);
                            ?>
                            <tr>
                                <td style="width: 34%;">

                                    <?php
                                    //                                      $participent_id = 0;
                                    $effective_check = 0;
                                    $attempt_count = 0;
                                    $completed = array();
                                    $all_users = array();
                                    $accepted = array();
                                    $training_users = $this->Training_model->get_all_training_users_status($training->id);
                                    $total_users = count($training_users);
                                    $total_complete = 0;
                                    $i_have_completed = 0;
                                    foreach ($training_users as $key => $t_user) {
                                        $all_users[] = $t_user->user_ids;
                                        $completed = $t_user->user_ids;
                                        $accepted[] = $t_user->is_accepted;
                                        if ($t_user->user_ids == $this->session->userdata('id')) {
                                            $participent_id = $t_user->participent_id;
                                            $effective_check = $t_user->effectivness_check;
                                            $attempt_count = $t_user->attempt_count;
                                            if ($t_user->completed_date <= date("Y-m-d")) {
                                                $i_have_completed = 1;
                                            }
                                        }
                                        if ($t_user->effectivness_check == 1) {
                                            $total_complete++;
                                        }
                                    }


                                    $oldStatus = "0";
                                    $status = "0";
                                    $class = "success";
                                    $msg = "Enable";
                                    if ($training->start_training == 1) {
                                        $status = 1;
                                        $oldStatus = 1;
                                        $class = "danger";
                                        $msg = "Disable";
                                    }


                                    if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                                        ?>
                                        <a href="<?php echo site_url(); ?>/training/view_training/<?php echo $training->id; ?>"
                                           class="btn btn-primary">View</a>
                                        <?php
                                    }
                                    if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                                        ?>
                                        <a href="<?php echo site_url(); ?>/training/edit_training/<?php echo $training->id; ?>"
                                           class="btn btn-primary">Edit</a>
                                        <a href="<?php echo site_url(); ?>/training_questions/add_questions/<?php echo $training->id; ?>"
                                           class="btn btn-primary">Add Questions</a>

                                        <button type="button" id="start_training"
                                                class="btn btn-<?php echo $class; ?> enable_training"
                                                data-status="<?php echo $status; ?>"
                                                value="<?php echo $training->id; ?>"><?php echo $msg; ?> Training
                                        </button>
                                        <?php
                                    }
                                    if ($i_have_completed == 1) {

                                        $status = 1;
                                    }
                                    if (in_array($this->session->userdata('id'), $all_users) && $status == 1) {
                                        if ($effective_check == 1) {
                                            ?>
                                            <a href="<?php echo base_url(); ?>/training/download_certificate/<?php echo $training->id; ?>"
                                               class="btn btn-success">Download Certificate</a>
                                        <?php } else {
                                            if ($training->start_training == 1) {
                                                ?>
                                                <a href="<?php echo site_url(); ?>/training/start_training/<?php echo $training->id; ?>"
                                                   class="btn btn-info start_training">Start Training</a>
                                                <?php
                                            }
                                        }
                                    }
                                    if ($i_have_completed == 1) {
                                        $status = $oldStatus;
                                    }
                                    if ($this->session->userdata('id') != $training->id && $permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                                        ?>
                                        <button type="button" id="delete" class="btn btn-danger delete"
                                                value="<?php echo $training->id; ?>">Delete
                                        </button>
                                        <?php
                                    }

                                    if (($permissions->download_training_status == 1 || $this->session->userdata('is_sys_admin') == 1) && $training->status == "Completed") {
                                        ?>
                                        <a href="<?php echo base_url('Training/download_results/' . $training->id); ?>"
                                           id="download_result" class="btn btn-info download_result"
                                           name="download_result" value="<?php echo $training->id; ?>">Download Training
                                            Results</a>
                                    <?php } ?>

                                    <?php if ($this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'QA') { ?>
                                        <a href="<?php echo site_url(); ?>/training/view_training_status/<?php echo $training->id; ?>"
                                           class="btn btn-primary">View Training Status</a>
                                    <?php } ?>
                                </td>


                                <td id="target_date" style="width: 3%;color:white;">
                                    <?php
                                    echo $training->status;
                                    if ($effective_check == 1) {
                                        $key = array_search("Completed", array_column($all_status, 'name'));
                                        $training_color = $all_status[$key]['color'];
                                        echo "<span class='col-sm-3 col-sm-push-4' style='width: 15px;height: 30px;border-radius: 50px;background-color:" . $training_color . "'></span>";
                                    } else {
                                        echo "<span class='col-sm-3 col-sm-push-4' style='width: 15px;height: 30px;border-radius: 50px;background-color:" . $training->color . "'></span>";
                                    }
                                    ?>
                                </td>
                                <?php
                                if ($permissions->download_training_status == 1 || $this->session->userdata('is_sys_admin') === '1') {
                                    echo "<td style='width:3%;'><span class='col-sm-3 col-sm-push-4' style='width: 15px;height: 30px;border-radius: 50px;background-color:" . $training->color . "'></span></td>";
                                }
                                ?>
                                <td id="ref_no" style='width:10%;'>
                                    <?php
                                    echo $training->training_type;
                                    ?>
                                </td>
                                <td id="ref_no" style='width:10%;'><?php echo $training->ref_no; ?></td>
                                <td id="version" style='width:10%;'><?php echo $training->version; ?></td>
                                <td id="target_date"
                                    style='width:10%;'><?php if ($training->target_date !== "0000-00-00") echo date('d-M-Y', strtotime($training->target_date)); ?></td>
                                <td id="created" style='width:20%;'>
                                    <?php echo $creator_name . ' ' . date('d-M-Y H:i:s', strtotime($training->created)); ?>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->

<script>
    $(function () {
        $("#datatable").dataTable({
            "bPaginate": true,
            "bLengthChange": true,
            "bFilter": true,
            "bSort": true,
            "bInfo": true,
            "bAutoWidth": false,
            "scrollX": 1500,
            "autoWidth": false,
            "order": [[5, "ASC"]]
        });
    });
    $(document).on('click', '.enable_training', function () {
        var id = $(this).val();
        var status = $(this).attr('data-status');
        var msg = "";
        var update_status = "";
        var msg1 = "";
        if (status == "0") {
            msg = "enable";
            msg1 = "enabled";
            update_status = 1;
        } else {
            msg = "disable";
            msg1 = "disabled";
            update_status = 0;
        }
        swal({
                title: "Are you sure?",
                text: "Do you want to " + msg + " training?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes " + msg + " it!",
                closeOnConfirm: false
            },
            function () {

                $.ajax(
                    {
                        type: "POST",
                        url: site_url + "/training/start_stop_training",
                        data: {
                            'id': id,
                            'start_training': update_status
                        },
                        success: function (data) {
                            swal({
                                title: "Success",
                                type: "success",
                                text: "Training " + msg1 + " successfully!",
                                icon: "success",
                                button: "Ok",
                            });
                            setTimeout(function () {
                                window.location.reload();
                            }, 2000);
                        }
                    });
            });
    });
    $(document).on('click', '.delete', function () {
        var obj = $(this);
        var id = $(this).val();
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
                        url: site_url + "/training/delete_training",
                        data: {
                            'id': id,
                        },
                        success: function (data) {
                            obj.closest('tr').remove();
                        }
                    });
                swal("Deleted", "Record  has been deleted.", "success");
            });
    });


</script>