<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->

    <?php
    if ($this->session->flashdata('add_arc_product')) {
        $msg = $this->session->flashdata('add_arc_product');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    if ($this->session->flashdata('update_arc_product')) {
        $msg = $this->session->flashdata('update_arc_product');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
//        foreach ($permissions as $permission){}
    }
    ?>
    <div id="delete_arc_product" onclick="this.classList.add('hidden')">  
    </div>
    <section class="content-header">
        <h1>
            Incidents
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo site_url(); ?>/incident/add" class="btn btn-primary">Add Incident</a>
                <?php } ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Ref. No</th>
                                <th>Status</th>
                                <th>Category</th>
                                <!--<th>Type</th>-->
                                <th>Test Ref. No.</th>
                                <th>Client Code</th>
                                <!--<th>Product Name</th>-->
                                <!--<th>Batch No.</th>-->
                                <!--<th>Expiry Date</th>-->
                                <!--<th>Equipment</th>-->
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->

<script>
    $(function () {
        var columns = [1, 2, 3, 4, 5, 6];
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
            "sAjaxSource": site_url + "incident/get_data",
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
                {"bVisible": true, "bSearchable": false, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": false, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
//                {"bVisible": true, "bSearchable": false, "bSortable": true},
//                {"bVisible": true, "bSearchable": false, "bSortable": true},
//                {"bVisible": true, "bSearchable": false, "bSortable": true}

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


</script>