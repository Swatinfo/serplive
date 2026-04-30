<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_client_specification')) {
        $msg = $this->session->flashdata('add_client_specification');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    if ($this->session->flashdata('update_client_specification')) {
        $msg = $this->session->flashdata('update_client_specification');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    ?>
    <section class="content-header">
        <h1>
            Client Specification
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo base_url(); ?>index.php/client_specification/add" class="btn btn-primary">Add
                        Client Specification</a>
                <?php } ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                        <tr>
                            <th style="width:10% !important;">Action</th>
                            <!-- <th>Client Specific Id</th> -->
                            <!--<th>Status</th>-->
                            <th style="width:25% !important;">Product Name</th>
                            <th style="width:15% !important;">Client Name</th>
                            <th style="width:10% !important;">Client Specific References</th>
                            <th style="width:10% !important;">Client Method References</th>
                            <th style="width:10% !important;">Specific References</th>
                            <th style="width:10% !important;">Method References</th>
                            <!--<th>Current Version</th>-->
                            <th style="width:10% !important;">Created By</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        if ($this->session->userdata('id') != 1) {
                            foreach ($client_specification as $cs) {
                                ?>
                                <tr>
                                    <td>
                                        <?php
                                        /* echo print_r($this->session->all_userdata(), true);
                                          echo print_r($cs, true);
                                          echo print_r($permissions, true);
                                          echo "<br>came here 1<br>"; */
                                        $disabled = "";
                                        if ($cs->status_master_id != 1) {
                                            $disabled = "disabled";
                                        }
                                        if ($this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration' || $this->session->userdata('group_name') === 'QA' || $cs->is_confirm == "1") {

                                            if ($cs->user_id !== $this->session->userdata('id') && ($cs->is_edit == "1" || $cs->is_confirm == "1")) {

                                                if ($cs->is_previous_confirm == "1" && $permissions->edit_rec === '1') {
                                                    ?>
                                                    <!--<a href="<?php echo site_url(); ?>/client_specification/edit/<?php echo $cs->specification_id; ?>" <?php echo $disabled; ?> class="btn btn-success">Edit</a>-->
                                                    <?php
                                                }
                                            }
                                        }
                                        if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                                            if (($cs->is_review === '0' && $cs->applied_for_confirm == '0') && ($cs->is_edit === '1' || $cs->is_confirm === '1' || $cs->is_previous_confirm == "1")) {
                                                $spec_disabled = "";
                                                if ($cs->allow_edit_sepc == 0) {
                                                    $spec_disabled = " disabled ";
                                                }
                                                ?>

                                                <a <?php echo $spec_disabled; ?>
                                                        href="<?php echo site_url(); ?>/client_specification/edit/<?php echo $cs->specification_id; ?>" <?php echo $disabled; ?>
                                                        class="btn btn-success">Edit</a>
                                                <?php
                                            }
                                        }
                                        if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                                            if ($cs->user_id === $this->session->userdata('id') && $cs->is_review === '1') {
                                                ?>
                                                <a href="<?php echo site_url(); ?>/client_specification/view/<?php echo $cs->specification_id; ?>" <?php echo $disabled; ?>
                                                   class="btn btn-success">View</a>
                                                <?php
                                            }
//                                            echo $cs->user_id;
                                            if ($cs->user_id === $this->session->userdata('id') && $cs->is_review === '0') {
                                                ?>
                                                <a href="<?php echo site_url(); ?>/client_specification/view/<?php echo $cs->specification_id; ?>" <?php echo $disabled; ?>
                                                   class="btn btn-success">View</a>
                                                <?php
                                            }
                                            if ($cs->user_id !== $this->session->userdata('id') && ($cs->is_edit === '1' || $cs->is_confirm === '1')) {
                                                ?>
                                                <a href="<?php echo site_url(); ?>/client_specification/view/<?php echo $cs->specification_id; ?>" <?php echo $disabled; ?>
                                                   class="btn btn-success">View</a>
                                                <?php
                                            }
                                        }


                                        if ($permissions->review_cs === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                                            if ($cs->user_id !== $this->session->userdata('id') && $cs->is_review === '1') {
                                                ?>
                                                <a href="<?php echo site_url(); ?>/client_specification/edit/<?php echo $cs->specification_id; ?>" <?php echo $disabled; ?>
                                                   class="btn btn-success">Review</a>
                                                <?php
                                            }
                                        }
                                        if ($permissions->approve_cs === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {

                                            if ($cs->user_id !== $this->session->userdata('id') && $this->session->userdata('group_name') === 'QA' && $cs->applied_for_confirm === '1') {
                                                ?>
                                                <a href="<?php echo site_url(); ?>/client_specification/edit/<?php echo $cs->specification_id; ?>" <?php echo $disabled; ?>
                                                   class="btn btn-success">Approve</a>
                                                <?php
                                            }
                                        }
                                        if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                                            ?>
                                            <button type="button" id="delete" class="btn btn-danger delete"
                                                    value="<?php echo $cs->specification_id; ?>" <?php echo $disabled; ?> >
                                                Delete
                                            </button>
                                            <?php
                                        }

                                        if ($cs->is_confirm === '1' || $this->session->userdata('is_sys_admin') === '1') {
                                            //$coa_disabled = ' ';
//                                            if ($t->allow_coa_print == "1") {
//                                                $coa_disabled = '';
//                                            } else {
//                                                $coa_disabled = 'disabled';
//                                            }
//                                        } else {
//                                            if ($t->allow_coa_print == "1") {
//                                                $coa_disabled = '';
//                                            } else {
//                                                $coa_disabled = 'disabled';
//                                            }
                                        }
                                        if ($permissions->print_master_worksheet === '1' && $cs->is_confirm === '1') {
                                            ?>
                                            <br>
                                            <a href="<?php echo site_url(); ?>/print_master_specification/print_pdf/<?php echo $cs->specification_id; ?>"
                                               target="_blank" <?php echo $disabled; ?>
                                               class="btn btn-success print_coa <?php // echo $coa_disabled;                                                             ?>"
                                               style="margin-top:3px;margin-bottom: 3px;">Print Master Specs.</a>
                                        <?php } ?>

                                    </td>
                                    <!--<td id="id"><?php echo $cs->specification_id; ?></td>-->
                                    <td><?php echo $cs->p_name . ' ' . $cs->strength . $cs->short_name; ?></td>
                                    <td><?php echo $cs->c_code . ' - ' . $cs->client_name; ?></td>
                                    <td><?php echo $cs->client_specific_reference_no; ?></td>
                                    <td><?php echo $cs->client_method_reference_no; ?></td>
                                    <td id="arc_specific_reference_no"><?php echo $cs->arc_specific_reference_no; ?></td>
                                    <td><?php echo $cs->arc_method_reference_no; ?></td>
                                    <!--<td><?php echo print_r($cs) . $cs->current_version; ?></td>-->
                                    <td><?php echo $cs->created_by . ' ' . date('d-M-Y H:i:s', strtotime($cs->created_time)); ?></td>
                                </tr>
                            <?php }
                        } else {

                        } ?>
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->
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
//        $("#datatable").dataTable({
//            "bPaginate": true,
//            "bLengthChange": true,
//            "bFilter": true,
//            "bSort": true,
//            "bInfo": true,
//            "bAutoWidth": false,
//            "scrollX": 2100
//        });

        <?php
        if ($this->session->userdata('id') != 1) { ?>
        $("#datatable").dataTable({
            "bPaginate": true,
            "bLengthChange": true,
            "bFilter": true,
            "bSort": true,
            "bInfo": true,
            "autoWidth": false,
            "scrollX": 1000,
            "iDisplayLength": 50,
            "aLengthMenu": [[10, 25, 50, 100, 200, -1], [10, 25, 50, 100, 200, "All"]],
            // "aaSorting": [[7, 'DESC']],
            "aoColumns": [
                {"bVisible": true, "bSearchable": false, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
            ],
            dom: 'lBfrtip',
            buttons: [
                {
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
        <?php } else{ ?>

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
            "sAjaxSource": site_url + "Client_specification/get_data",
            "fnServerData": function (sSource, aoData, fnCallback, oSettings) {
                oSettings.jqXHR = $.ajax({
                    "dataType": 'json',
                    "type": "POST",
                    "url": sSource,
                    "data": aoData,
                    "success": fnCallback
                });
//                    alert(aoData);
//                    alert(table.data().count());
//                    "deferLoading": true,
            },
            "fnPreDrawCallback": function () {
                $('#fade-wrapper').fadeIn();
            },
            "fnDrawCallback": function (oSettings) {
                total_rows = (oSettings._iRecordsTotal);
                $('#fade-wrapper').fadeOut();
//                    alert(total_rows);
            },
//                "deferLoading": total_rows,
            "fnServerParams": function (aoData) {
//                alert('')

            },
            "iDisplayLength": 50,
            "aLengthMenu": [[10, 25, 50, 100, 200, -1], [10, 25, 50, 100, 200, "All"]],
            "aaSorting": [[7, 'DESC']],
            "aoColumns": [
                {"bVisible": true, "bSearchable": false, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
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
        <?php } ?>
    });
    $(document).on('click', '#delete', function () {
        var obj = $(this);
        var specification_id = $(this).val();
        var arc_specific_reference_no = $(this).closest('tr').find('#arc_specific_reference_no').val();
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
                        url: site_url + "/client_specification/delete_client_specification",
                        data: {
                            'specification_id': specification_id,
                            'arc_specific_reference_no': arc_specific_reference_no
                        },
                        success: function (data) {
                            obj.closest('tr').remove();
                        }
                    });
                swal("Deleted", "Record  has been deleted.", "success");
            });

    });
</script>