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

        <div class="box">
            <div class="box-body">
                <h4>
                    <a href="<?php echo base_url('kpi'); ?>" class="btn btn-info kpi_report">KPI</a>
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

    $(document).ready(function ()
    {

        $('#from_date').datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            todayHighlight: true,
            orientation: 'auto bottom'
        });
        $('#to_date').datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            todayHighlight: true,
            orientation: 'auto bottom'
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
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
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

        $('#get_data').click(function () {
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
                    {"bVisible": true, "bSearchable": true, "bSortable": true},
                    {"bVisible": true, "bSearchable": true, "bSortable": false},
                    {"bVisible": true, "bSearchable": true, "bSortable": true},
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
    });
</script>