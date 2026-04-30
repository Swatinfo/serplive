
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
                <?php   if($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {  ?>
                <?php /*if ( $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { */ ?>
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
                                <th>Created By</th>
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
      

    });
    $(document).ready(function ()
    {
        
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
                        columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]
                    }
                }
            ]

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