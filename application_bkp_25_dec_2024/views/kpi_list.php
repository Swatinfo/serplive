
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
            KPI's
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo base_url(); ?>index.php/kpi/add_kpi" class="btn btn-primary">Add KPI</a>
                <?php } ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <!--<th>Department</th>-->
                                <th>Work Done</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php foreach ($kpis as $kpi) { ?>
                                <tr>
                                    <td>
                                        <?php if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/kpi/view_kpi/<?php echo $kpi->id; ?>" class="btn btn-primary">View</a>
                                        <?php } if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/kpi/edit_kpi/<?php echo $kpi->id; ?>" class="btn btn-primary">Edit</a>
                                        <?php }
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo $kpi->kpi_text; ?>
                                    </td>
                                    <td id="ref_no">
                                        <?php
                                        if ($kpi->is_kpi_approved == 1) {
                                            echo "Awaiting approval";
                                        } else {
                                            echo "Approved";
                                        }
                                        ?>
                                    </td>
                                    <td id="version"><?php echo $kpi->username; ?></td>
                                    <td id="version"><?php echo date('d-M-Y', strtotime($kpi->kpi_created_at)); ?></td>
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
    $(document).on("click", ".modal-body", function () {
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
                        <input type="text" name="effective_date" id="effective_date" class="effective_date"/>
                    </div>
                    <br /><br />
                    <div class="col-md-3">
                        <lable>Next Review Date</lable>
                    </div>
                    <div class="col-md-9">
                        <input type="text" readonly="" name="next_review_date" id="next_review_date" class="next_review_date"/>
                        <input type="text" id="effective_sop_id" name="effective_sop_id" class="hidden" value="" />
                        <input type="text" id="ref_no" name="ref_no" class="hidden ref_no" value="<?php
                        echo $sop->ref_no . "/" . $sop->version;
                        ;
                        ?>" />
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
    .datepicker{z-index:1151 !important;}
</style>
<script>
    $(function () {
//        $('#effective_date').foucs();
//        $('#effective_date').foucsout();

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

        $('body').on('focus', "#effective_date", function () {

            if ($(this).hasClass('hasDatepicker') === false) {

                var date = new Date();
                date.setDate(date.getDate());



                $(this).datepicker({
                    autoclose: true,
                    format: "dd-M-yyyy",
                    todayHighlight: true,
                    startDate: date
                }).on('changeDate', function (e) {
                    e.preventDefault();
                    var aYearFromNow = new Date($(this).val());
                    aYearFromNow.setFullYear(aYearFromNow.getFullYear() + 3);
                    aYearFromNow = formatDate(aYearFromNow);
                    console.log(aYearFromNow);
                    $('.next_review_date').val(aYearFromNow);
                });
            }

        });


        $('#effective_sop').click(function (e) {
            var id = $(this).val();
            $('#effective_sop_id').val(id);

        });
        $('.make_sop_effective').click(function (e) {
            var id = $('#effective_sop_id').val();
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
                success: function (data)
                {
                    window.location.href = window.location.href;
                }
            });

        });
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

                    $.ajax({
                        type: "POST",
                        url: site_url + "/sop/delete_sop",
                        data: {
                            'id': id,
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