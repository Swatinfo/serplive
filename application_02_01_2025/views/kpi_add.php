<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            KPI
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info hidden show_add_kpi">
            <div class="groups form large-9 medium-8 columns content">
                <form id="add_kpi" method="post" class="add_kpi" accept-charset="utf-8" enctype="multipart/form-data">
                    <div style="display:none;"></div>
                    <div class="form-group">
                        <legend>Add KPI</legend>
                        <div class="input text required">
                            <label for="Calibration Date">Work Done</label>
                            <textarea name="work_done" class="form-control" required="required" id="work_done"></textarea>
                        </div><br>
                        <div class="input text required">
                            <label for="Calibration Due Date">Date</label>
                            <input type="text" name="work_date" class="form-control" id="work_date" readonly=""/>
                        </div>
                        <br />
                    </div>
                    <div class="box-footer">
                        <a href="<?php echo site_url(); ?>/maintenance" class="btn btn-primary">Back</a> 
                        <button class="btn btn-success" type="button" class="add" id="add">Submit</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="box">
            <div class="box-body">
                <h4>
                    <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                        <a href="#" class="btn btn-primary add_kpi">Add KPI</a>
                    <?php } if (($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration')) {
                        ?>
                        <!--<a href="<?php echo base_url('kpi/kpi_report'); ?>" class="btn btn-info kpi_report">KPI Report</a>-->
                    <?php } ?>
                </h4>
                <div class="col-md-5" style="float: right;">

                    <div class="col-md-4 form-group" id="from_div">
                        <b>From Date</b>
                        <input type="text"  class="form-control" placeholder="From Date" id="from_date" name="from_date">
                    </div>
                    <div class="col-md-4 form-group" id="to_div">
                        <b>To Date</b>
                        <input type="text"  class="form-control" placeholder="To Date" id="to_date" name="to_date">
                    </div>
                    <div class="col-md-4 form-group">
                        <br />
                        <button id="get_data" name="get_data" />Search</button> 
                    </div>
                </div>
                <table id="datatable" class="table table-bordered table-striped nowrap">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>Created By</th>
                            <th>Date</th>
                            <th>Work Done</th>
                            <th>Manager Comment</th>
                            <th>Status</th>
                            <th>Approved By</th>
                        </tr>
                    </thead>
                    <tbody class="kpi_data">
                    </tbody>
                </table>

            </div><!-- /.box-body -->
        </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->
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
                        <lable>KPI Comment</lable>
                    </div>
                    <div class="col-md-9">
                        <textarea id="kpi_comment" id="kpi_comment" class="kpi_comment form-contril" cols="50"></textarea>
                        <input type="text" id="kpi_id" name="kpi_id" class="hidden kpi_id" value="" />
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default closebtn" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary approve_kpi_manager">Save changes</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    var show_column = false;
    var columns = [1, 3, 5, 6];
<?php if ($permissions->edit_rec === '1') { ?>
        show_column = true;
        columns = [1, 2, 3, 4, 5, 6];
<?php } ?>

    console.log(show_column);
    $(document).ready(function () {
        $('.show_add_kpi').removeClass('hidden');
        $('.show_add_kpi').hide();

        $('.add_kpi').click(function (e) {
            e.preventDefault();
            $('.show_add_kpi').show();
            return false;
        });

        var add_form = document.forms["add_kpi"];
        var date = new Date();
        var today = new Date();
        date.setDate(date.getDate() - 2);
        today.setDate(today.getDate());
        $('#work_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true,
            startDate: date,
            endDate: today
        });
        $(document).on('click', '.approve_kpi', function (e) {
            var id = $(this).attr('data-id');
            $('#kpi_id').val(id);
        });

        $('.approve_kpi_manager').click(function (e) {
            var id = $('#kpi_id').val();
            var kpi_comment = $('.kpi_comment').val();
            if (kpi_comment == "") {
                alert('comment can not be blank');
                return false;
            }
            $.ajax({
                type: "POST",
                url: site_url + "/kpi/approve_kpi",
                data: {
                    'id': id,
                    'kpi_comment': kpi_comment
                },
                success: function (data)
                {
                    window.location.href = window.location.href;
                }
            });

        });
        /* JQUERY VALIDATIONS */
        $('#add_kpi').validate({
            rules:
                    {
                        work_date:
                                {
                                    required: true
                                },
                        work_done:
                                {
                                    required: true
                                }
                    },
            messages: {
                work_date: {
                    required: "Work date is required"
                },
                work_done: {
                    required: "Work done can not be empty."
                },
            },
            highlight: function (element)
            {
                $(element).closest('div').addClass('has-error');
            },
            unhighlight: function (element)
            {
                $(element).closest('div').removeClass('has-error');
            },
            errorElement: 'span',
            errorClass: 'has-error',
            errorPlacement: function (error, element)
            {
                if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else {
                    error.insertAfter(element);
                }
            }
        });

        $("#add").click(function ()
        {
            if ($("#add_kpi").valid())
            {
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/kpi/add_kpi",
                            data: $('#add_kpi').serialize(),
                            success: function (data)
                            {
                                swal("Added", "Record successfully added.", "success");
                                setTimeout(function () {
                                    location.reload();
                                }, 2000);

                            }
                        });
            } else
                return false;
        });


        $('#datatable').DataTable({
//            "sScrollY": "1400px",
            "bAutoWidth": false,
            "bProcessing": true,
            "processing": true,
            "bServerSide": true,
            "deferRender": true,
            'bDestroy': true,
            "bInfo": true,
            "bJQueryUI": true,
            "sServerMethod": "GET",
            "sAjaxSource": site_url + "kpi/get_data",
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

                aoData.push({
                    "name": "from_date",
                    "value": $('#from_date').val()
                });
                aoData.push({
                    "name": "to_date",
                    "value": $('#to_date').val()
                });
            },
            "iDisplayLength": 50,
            "aLengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
//            "aaSorting": [[0, 'asc']],
            "aoColumns": [
                {"bVisible": true, "bSearchable": false, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": show_column, "bSearchable": show_column, "bSortable": show_column},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": show_column, "bSearchable": show_column, "bSortable": show_column},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true}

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
                        columns: columns
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: columns
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: columns
                    }
                }
            ]
        });

        $('#get_data').click(function () {
            $('#datatable').DataTable({
//            "sScrollY": "1400px",
                "bAutoWidth": false,
                "bProcessing": true,
                "processing": true,
                "bServerSide": true,
                "deferRender": true,
                'bDestroy': true,
                "bInfo": true,
                "bJQueryUI": true,
                "sServerMethod": "GET",
                "sAjaxSource": site_url + "kpi/get_data",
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

                    aoData.push({
                        "name": "from_date",
                        "value": $('#from_date').val()
                    });
                    aoData.push({
                        "name": "to_date",
                        "value": $('#to_date').val()
                    });
                },
                "iDisplayLength": 50,
                "aLengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
//            "aaSorting": [[0, 'asc']],
                "aoColumns": [
                    {"bVisible": true, "bSearchable": false, "bSortable": false},
                    {"bVisible": true, "bSearchable": true, "bSortable": true},
                    {"bVisible": show_column, "bSearchable": show_column, "bSortable": show_column},
                    {"bVisible": true, "bSearchable": true, "bSortable": false},
                    {"bVisible": show_column, "bSearchable": show_column, "bSortable": show_column},
                    {"bVisible": true, "bSearchable": true, "bSortable": true},
                    {"bVisible": true, "bSearchable": true, "bSortable": true}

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
                            columns: columns
                        }
                    },
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: columns
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: columns
                        }
                    }
                ]

            });
        });

    });


</script>