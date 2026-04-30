<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_location')) {
        $msg = $this->session->flashdata('add_location');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    if ($this->session->flashdata('update_location')) {
        $msg = $this->session->flashdata('update_location');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    ?>
    <div id="location_delete" onclick="this.classList.add('hidden')">
    </div>
    <section class="content-header">
        <h1>
            OOS
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <?php /*if ( $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {*/ ?>
                    <a href="<?php echo site_url(); ?>oos_master/add" class="btn btn-primary">Add OOS</a>
                    <?php
//                print_r($permissions);
                }
                ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>Action</th>
                            <!--<th>Id</th>-->
                            <th>Reference No.</th>
                            <th>Status</th>
                            <th>Test Reference No</th>
                            <th>Client</th>
                            <th>Created By</th>
                        </tr>
                        </thead>
                        <tbody>

                        <?php /*
                        foreach ($all_oos as $oos) {
                            $title = "Edit";
                            $class = "btn-primary";
                            $display = "display:none;";
                            if ($oos->is_level_1_approved == 1 && $oos->level_2_required == 0 && $oos->level_3_required == 0) {
                                $display = "";
                            }
                            if ($oos->is_level_1_approved == 1 && $oos->is_level_2_approved == 1 && $oos->is_level_3_approved == 0) {
                                $display = "";
                            }
                            if ($oos->is_level_1_approved == 1 && $oos->is_level_2_approved == 1 && $oos->is_level_3_approved == 1) {
                                $display = "";
                            }
                            if ($oos->status == 1) {
                                $display = "display:none;";
                            }

                            if ($oos->level_1_reviewed_by == 0 && $oos->is_in_review == 1) {
                                $title = "Review";
                                $class = "btn-success";
                            } else if ($oos->level_1_approved_by == 0 && $oos->is_in_for_approvel == 1) {
                                $title = "Approve";
                                $class = "btn-success";
                            } else {
                                $title = "Edit";
                                $class = "btn-primary";
                            }


                            if ($oos->level_2_required == 1) {


                                if ($oos->level_2_reviewed_by == 0 && $oos->is_in_review == 1) {
                                    $title = "Review";
                                    $class = "btn-success";
                                } else if ($oos->level_2_approved_by == 0 && $oos->is_in_for_approvel == 1) {
                                    $title = "Approve";
                                    $class = "btn-success";
                                } else {
                                    $title = "Edit";
                                    $class = "btn-primary";
                                }
                            }
                            if ($oos->level_3_required == 1) {


                                if ($oos->level_3_reviewed_by == 0 && $oos->is_in_review == 1) {
                                    $title = "Review";
                                    $class = "btn-success";
                                } else if ($oos->level_3_approved_by == 0 && $oos->is_in_for_approvel == 1) {
                                    $title = "Approve";
                                    $class = "btn-success";
                                } else {
                                    $title = "Edit";
                                    $class = "btn-primary";
                                }
                            }
                            ?>
                            <tr>
                                <td>
                                    <?php if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                        <a href="<?php echo site_url(); ?>oos_master/view_oos/<?php echo $oos->id; ?>"
                                           class="btn btn-primary">View</a>
                                        <?php
                                    }
                                    if ($oos->is_final_set == 0) {
                                        if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                                            ?>
                                            <?php
                                            if ($title == "Review" && $permissions->review_doc == 1) {
                                                echo '<a href="' . site_url() . 'oos_master/edit_oos/' . $oos->id . '" class="btn ' . $class . '">' . $title . '</a>';
                                            } else if ($title == "Approve" && $permissions->approve_doc == 1) {
                                                echo '<a href="' . site_url() . 'oos_master/edit_oos/' . $oos->id . '" class="btn ' . $class . '">' . $title . '</a>';
                                            } else if ($title == "Edit") {
                                                echo '<a href="' . site_url() . 'oos_master/edit_oos/' . $oos->id . '" class="btn ' . $class . '">' . $title . '</a>';
                                            }
                                        }
                                    }
                                    if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                                        ?>
                                        <button type="button" id="delete" class="btn btn-danger delete"
                                                value="<?php echo $oos->id; ?>">Delete
                                        </button>
                                    <?php }
                                    if ($permissions->print_doc === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                        <a style="<?php echo $display; ?>" target="_blank"
                                           href="<?php echo site_url(); ?>oos_master/print_oos/<?php echo $oos->id; ?>"
                                           class="btn btn-Info">Print</a>
                                    <?php } ?>
                                </td>
                                <td id="id"><?php echo $oos->reference_no; ?></td>
                                <td id="id"><?php
                                    if ($oos->status == 1) {
                                        echo "Open";
                                    } else {
                                        echo "Closed";
                                    }
                                    ?></td>

                                <td><?php echo $oos->testing_ref_no; ?></td>
                                <td><?php echo $oos->client_code; ?></td>
                                <td><?php echo $oos->username . ' ' . date('d-M-Y H:i:s', strtotime($oos->created_at)); ?></td>
                            </tr>
                            <?php
                        } */
                        ?>
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
        </div><!-- /.groups -->
    </section><!-- /.content -->
</div><!-- /.box -->
<div id="fade-wrapper"></div>
<style>
    #fade-wrapper {
        display: none;
        position: fixed;
        height: 100vh;
        width: 100vw;
        background: rgba(0, 0, 0, 0.5);
    }
</style>
<script>

    $(function () {
        $('#datatable').dataTable().fnDestroy();
        /*  $("#datatable").dataTable({
              dom: 'lBfrtip',
              "bPaginate": true,
              "bLengthChange": true,
              "bFilter": true,
              "bSort": true,
              "bInfo": true,
              "bAutoWidth": false,
              "scrollX": 1100,
              "pageLength": 100,
              "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
              buttons: [
                  {
                      extend: 'copy',
                      exportOptions: {
                          columns: [1, 2, 3, 4, 5]
                      }
                  },
                  {
                      extend: 'csv',
                      exportOptions: {
                          columns: [1, 2, 3, 4, 5]
                      }
                  },
                  {
                      extend: 'excel',
                      exportOptions: {
                          columns: [1, 2, 3, 4, 5]
                      }
                  }
              ]
          });*/


        $('#datatable').DataTable({
//            "sScrollY": "1400px",
            "bProcessing": true,
            "processing": true,
            "bServerSide": true,
            "deferRender": true,
            'bDestroy': true,
            "bInfo": true,
            "bJQueryUI": true,
            "sServerMethod": "GET",
            "sAjaxSource": site_url + "oos_master/get_data",
            "fnServerData": function (sSource, aoData, fnCallback, oSettings) {
                oSettings.jqXHR = $.ajax({
                    "dataType": 'json',
                    "type": "POST",
                    "url": sSource,
                    "data": aoData,
                    "success": fnCallback
                });
            },
            "fnPreDrawCallback": function () {
                $('#fade-wrapper').fadeIn();
            },
            "fnDrawCallback": function (oSettings) {
                total_rows = (oSettings._iRecordsTotal);
                $('#fade-wrapper').fadeOut();
            },
            "iDisplayLength": 50,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            "aoColumns": [
                {"bVisible": true, "bSearchable": false, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": false},
            ],
            "language": [{
                "processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"
            }],
            "scrollX": 2100,
            dom: 'lBfrtip',
            buttons: [
                {
                    extend: 'copy',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5]
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5]
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5]
                    }
                }
            ]
        });

    });

    $(document).on('click', '#delete', function () {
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
                        url: site_url + "/oos/delete",
                        data: {
                            'id': id,
                            'name': name
                        },
                        success: function (data) {
                            obj.closest('tr').remove();
                        }
                    });
                swal("Deleted", "Record  has been deleted.", "success");
            });

    });

</script>