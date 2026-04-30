<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_stability')) {
        $msg = $this->session->flashdata('add_stability');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    if ($this->session->flashdata('update_stability')) {
        $msg = $this->session->flashdata('update_stability');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    ?>
    <div id="delete_stability" onclick="this.classList.add('hidden')">  
    </div>
    <section class="content-header">
        <h1>
            Stability Tracker
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4 style="margin-bottom: 25px;">
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo site_url(); ?>/Stability_product/add" class="btn btn-primary">Add Stability Testing</a>
                <?php } ?>
                <div class="col-md-6" style="float: right;">

                    <div class="col-md-3 form-group" id="from_div">
                        <b>From Date</b>
                        <input type="text"  class="form-control" placeholder="From Date" id="from_date" name="from_date">
                    </div>
                    <div class="col-md-3 form-group" id="to_div">
                        <b>To Date</b>
                        <input type="text"  class="form-control" placeholder="To Date" id="to_date" name="to_date">
                    </div>
                </div>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" style="margin-top:0px" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Status</th>
                                <th>Reference No</th>
                                <th>Product Name</th>
                                <th>Batch/Lot Number</th>
                                <th>Expiry/Re-Test Date</th>
                                <th>Quantity</th>
                                <th>Packsize</th>
                                <th>Unit</th>
                                <th>Client</th>
                                <!--<th>Product Description</th>-->
                                <th>Created By</th>
<!--                                <th style="display:none">Receipt Date</th>
                                <th style="display:none">Client</th>
                                <th style="display:none">Analysis End Date</th>
                                <th style="display:none">COA Sent Date</th>-->
                                <th >Receipt Date</th>
                                <th >Client</th>
                                <th> Is invoice sent?</th>
                                <th >Analysis End Date</th>
                                <th >COA Sent Date</th>
                                <th >Material Description</th>
                                <th >Addition Notes.</th>
                            </tr>
                        </thead>
                        <tbody>
                           
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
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
<script type="text/javascript">
    $(document).ready(function () {
        $(document).on('click', '.print_barcode', function () {
            $(this).attr('disabled', 'disabled');
        });
        $(document).on('click', '.print_coa', function () {
            $(this).attr('disabled', 'disabled');
        });
        $(document).on('click', '.worksheet', function () {
            $(this).attr('disabled', 'disabled');
        });
        $(document).on('click', '.send_invoice', function (e) {
            e.preventDefault();
            var id = $(this).attr('data-tid');
            swal({
                title: "Are you sure?",
                text: "You want to send invoice?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes send it!",
                closeOnConfirm: false
            }, function () {
                $.ajax(
                        {
                            type: "POST",
                            url: site_url + "/Stability_product/send_invoice",
                            data: {
                                'id': id,
                            },
                            success: function (data)
                            {
                            }
                        });
                swal("Sent", "Invoice sent successfullt.", "success");
            });
        });

    });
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
            "sAjaxSource": site_url + "Stability_product/get_data",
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
            "aLengthMenu": [[10, 25, 50, 100, 200, -1], [10, 25, 50, 100, 200, "All"]],
//            "aaSorting": [[0, 'asc']],
            "aoColumns": [
                {"bVisible": true, "bSearchable": false, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false}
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
                        columns: [11, 2, 3, 4, 16, 17, 12, 13, 14, 15]
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: [11, 2, 3, 4, 16, 17, 12, 13, 14, 15]
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: [11, 2, 3, 4, 16, 17, 12, 13, 14, 15]
                    }
                }
            ]

        });
        /* var allow_ws_print = $('#allow_ws_print').val();
         var sent_for_review = $('#sent_for_review').val();
         var is_result = $('#is_result').val();
         var created_by = $('#created_by').val();
         var user_id = $('#user_id').val();
         var user_group = $('#user_group').val();
         var applied_for_result_approval = $('#applied_for_result_approval').val();
         var result_confirmed = $('#result_confirmed').val();
         
         if (created_by !== user_id && sent_for_review === '1' && user_group !== 'QA')
         {
         $('.review_and_generate_coa').removeClass('disabled');
         }
         if (created_by !== user_id && applied_for_result_approval === '1' && user_group === 'QA')
         {
         $('.review_and_generate_coa').removeClass('disabled');
         }*/




        /* if (result_confirmed === '1')
         {
         $('.enter_result').addClass('disabled', true);
         $('.review_and_generate_coa').addClass('disabled', true);
         }*/


        /*  $(function ()
         {
         var table = $("#datatable").DataTable({
         "bPaginate": true,
         "bLengthChange": true,
         "bFilter": true,
         "bSort": true,
         "bInfo": true,
         "bAutoWidth": false,
         "scrollX": 2100,
         dom: 'lBfrtip',
         buttons: [
         {
         extend: 'copy',
         exportOptions: {
         columns: [11, 2, 3, 4, 12, 13, 14]
         }
         },
         {
         extend: 'csv',
         exportOptions: {
         columns: [11, 2, 3, 4, 12, 13, 14]
         }
         },
         {
         extend: 'excel',
         exportOptions: {
         columns: [11, 2, 3, 4, 12, 13, 14]
         }
         }
         ]
         });
         //            table.buttons().container()
         //                    .appendTo($('.col-sm-6:eq(0)', table.table().container()));
         });*/
        $(document).on('click', '.worksheet', function ()
        {
//            var client_product_id = $(this).closest('td').find('#client_product_id').val();
//            var client_id = $(this).closest('td').find('#client_id').val();
            var stability_tracker_id = $(this).closest('td').find('#stability_tracker_id').val();
            var specification_id = $(this).closest('td').find('#specification_id').val();
//            $.ajax(
//                    {
//                        type: "POST",
//                        url: site_url + "/Stability_product/print_worksheet_allow",
//                        data: {
//                            'stability_tracker_id': stability_tracker_id
//                        },
//                        success: function (data)
//                        {
            $('#worksheet_' + specification_id).addClass("disabled", true);
//                        }
//                    });
        });
        $(document).on('click', '#delete', function ()
        {
            var obj = $(this);
            var id = $(this).val();
            var location_id = $(this).closest('td').find('#location_id').val();
            var arc_ref = $(this).closest('tr').find('#sname').val();
            swal({
                title: "Are you sure?",
                text: "You will not be able recover this record",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes delete it!",
                closeOnConfirm: false
            }, function () {
                $.ajax(
                        {
                            type: "POST",
                            url: site_url + "/Stability_product/delete",
                            data: {
                                'id': id,
                                'location_id': location_id,
                                'arc_ref': arc_ref
                            },
                            success: function (data)
                            {
                                obj.closest('tr').remove();
                            }
                        });
                swal("Deleted", "Record  has been deleted.", "success");
            });
        });
    });
</script>