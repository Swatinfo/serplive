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
    // echo "<pre>" . print_r($permissions, true) . "</pre>";
    ?>
    <div id="user_delete" onclick="this.classList.add('hidden')">
    </div>
    <section class="content-header">
        <h1>
            SOP's
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo base_url(); ?>index.php/sop/add_sop" class="btn btn-primary">Add SOP</a>
                <?php } ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <!--<th>Department</th>-->
                                <th>Ref. No.</th>
                                <th>Sop Version</th>
                                <th>Sop Title</th>
                                <th>Effective Date</th>
                                <th>Next Review Date</th>
                                <th>Prepared By</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            foreach ($sops as $sop) {

                                $title = "Edit";
                                if ($sop->is_in_review == 1) {
                                    $title = "Review";
                                } else if ($sop->is_in_for_approvel == 1) {
                                    $title = "Approve";
                                }
                            ?>
                                <tr>
                                    <td>
                                        <?php if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>sop/view_sop/<?php echo $sop->id; ?>" class="btn btn-primary">View</a>
                                        <?php }
                                        if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>sop/edit_sop/<?php echo $sop->id; ?>" class="btn btn-primary"><?php echo $title; ?></a>
                                        <?php }
                                        if ($this->session->userdata('id') != $sop->id && $permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <button type="button" id="delete" class="btn btn-danger delete" value="<?php echo $sop->id; ?>">Delete</button>
                                        <?php }
                                        if ($sop->is_approved == "1" && $sop->effective_date == "0000-00-00" && $permissions->make_sop_effective == 1) { ?>
                                            <button type="button" data-toggle="modal" data-target="#myModal1" id="effective_sop" class="btn btn-danger effective_sop" value="<?php echo $sop->id; ?>">Make it Effective</button>
                                            <?php
                                        }
                                        if ($permissions->print_doc === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                                            $target_dir = "uploads/SOP/" . $sop->id;
                                            $file_name = $sop->ref_no . "-" . $sop->version . "-" . $sop->sop_title . ".pdf";
                                            $file_name = str_replace(array(" ", "\n", "\t", "\r"), '_', $file_name);

                                            $file_name = str_replace("_.", ".", $file_name);
                                            $file_name = str_replace("-", "_", $file_name);

                                            $target_dir = "uploads/SOP/" . $sop->id . "/" . $file_name;
                                            if ($sop->is_approved == "1") {
                                                $sop_date = '';
                                                if ($sop->effective_date != "0000-00-00") {
                                                    $sop_date = $sop->effective_date;
                                                }

                                                //                                                if (file_exists($target_dir)) {
                                            ?>

                                                <!--<a target="_blank" href="<?php echo site_url() . $target_dir; ?>" class="btn btn-Info">Print</a>-->
                                                <!--<a target="_blank" href="<?php echo base_url() . "/sop/generate_pdf/" . $sop->id . "/sop_master/" . $sop_date; ?>" class="btn btn-Info">Print</a>-->
                                                <?php // } else {
                                                ?>
                                                <a target="_blank" href="<?php echo base_url() . "/sop/generate_pdf/" . $sop->id . "/sop_master/" . $sop_date; ?>" class="btn btn-Info print_sop_pdf">Print</a>
                                        <?php
                                                //                                                }
                                            }
                                        }
                                        ?>

                                    </td>

                                    <td id="ref_no"><?php echo $sop->ref_no; ?></td>
                                    <td id="version"><?php
                                                        if ($sop->version == -1) {
                                                            echo "N/A";
                                                        } else {
                                                            $num_padded = sprintf("%02d", $sop->version);
                                                            echo $num_padded;
                                                        }
                                                        ?>
                                    </td>
                                    <td id="version"><?php echo $sop->sop_title; ?></td>
                                    <td id="effective_date"><?php if ($sop->effective_date !== "0000-00-00") echo date('d-M-Y', strtotime($sop->effective_date)); ?></td>
                                    <td id="next_review_date"><?php if ($sop->next_review_date !== "0000-00-00") echo date('d-M-Y', strtotime($sop->next_review_date)); ?></td>

                                    <td id="created"><?php echo $sop->username . ' ' . date('d-M-Y H:i:s', strtotime($sop->created_date)); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->
<!-- Modal -->
<script>
    $(document).on("click", ".modal-body", function() {
        $("#effective_date").datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
        });
    });
</script>
<div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Make SOP effective</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-3">
                        <lable>Effective Date</lable>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="effective_date" id="effective_date" class="effective_date" />
                    </div>
                    <br /><br />
                    <div class="col-md-3">
                        <lable>Next Review Date</lable>
                    </div>
                    <div class="col-md-9">
                        <input type="text" readonly="" name="next_review_date" id="next_review_date" class="next_review_date" />
                        <input type="text" id="effective_sop_id" name="effective_sop_id" class="hidden effective_sop_id" value="" />
                        <input type="text" id="ref_no" name="ref_no" class="hidden ref_no" value="<?php echo $sop->ref_no . "/" . $sop->version; ?>" />
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default closebtn" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary make_sop_effective">Save changes</button>
            </div>
        </div>
    </div>
</div>
<style>
    .datepicker {
        z-index: 1151 !important;
    }
</style>
<script>
    $(function() {
        //        $('#effective_date').foucs();
        //        $('#effective_date').foucsout();

        // $('.print_sop_pdf').each(function(index, obj) {
        //     //you can use this to access the current item
        //     setTimeout(function() {
        //         console.log($(obj).attr('href'));
        //         var url = $(obj).attr('href');
        //         window.open(url, "_blank");

        //     }, 2000);
        // });

        function formatDate(date) {
            var monthNames = [
                "Jan", "Feb", "Mar",
                "Apr", "May", "Jun", "Jul",
                "Aug", "Sep", "Oct",
                "Nov", "Dec"
            ];

            var day = date.getDate();
            var monthIndex = date.getMonth();
            var year = date.getFullYear();
            if (day < 10) {
                day = "0" + day;
            }
            return day + '-' + monthNames[monthIndex] + '-' + year;
        }

        $('body').on('focus', "#effective_date", function() {

            if ($(this).hasClass('hasDatepicker') === false) {

                var date = new Date();
                date.setDate(date.getDate());



                $(this).datepicker({
                    autoclose: true,
                    format: "dd-M-yyyy",
                    todayHighlight: true,
                    //                    startDate: date
                }).on('changeDate', function(e) {
                    e.preventDefault();
                    var aYearFromNow = new Date($(this).val());
                    var prev_year = aYearFromNow.getFullYear();
                    prev_year = prev_year.toString()
                    //                    alert(prev_year);
                    prev_year = prev_year.replace("-", "");

                    aYearFromNow.setFullYear(parseInt(prev_year) + 3);
                    aYearFromNow = formatDate(aYearFromNow);
                    console.log(aYearFromNow);
                    $('.next_review_date').val(aYearFromNow);
                });
            }

        });


        $('.effective_sop').click(function(e) {
            var id = $(this).val();
            $('.effective_sop_id').val(id);

        });
        $('.make_sop_effective').click(function(e) {
            var id = $('.effective_sop_id').val();
            var effective_date = $('.effective_date').val();
            var next_review_date = $('.next_review_date').val();
            var ref_no = $('.ref_no').val();

            $.ajax({
                type: "POST",
                url: site_url + "/sop/set_effective_date",
                data: {
                    'id': id,
                    'effective_date': effective_date,
                    'next_review_date': next_review_date,
                    'ref_no': ref_no
                },
                success: function(data) {
                    window.location.href = window.location.href;
                }
            });

        });
        $("#datatable").dataTable({
            // "bPaginate": true,
            // "bLengthChange": true,
            // "bFilter": true,
            // "bSort": true,
            // "bInfo": true,
            // "bAutoWidth": false,
            // "scrollX": 1500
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
                        columns: [1, 2, 3, 4, 5, 6]
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6]
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6]
                    }
                }
            ]
        });
    });
    $(document).on('click', '#delete', function() {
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
            function() {

                $.ajax({
                    type: "POST",
                    url: site_url + "/sop/delete_sop",
                    data: {
                        'id': id,
                    },
                    success: function(data) {
                        obj.closest('tr').remove();
                    }
                });
                swal("Deleted", "Record  has been deleted.", "success");
            });
    });
</script>