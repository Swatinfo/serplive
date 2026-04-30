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
            Product Inventory
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4 style="margin-bottom: 25px;">
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo site_url(); ?>/product/add" class="btn btn-primary">Add Product
                        Inventory</a>
                <?php
                }
                $display = "display:none;";
                //if ($this->session->userdata('is_sys_admin') === '1') { 
                ?>
                <div class="col-md-10" style="float: right;margin-top: -15px;">

                    <div class="col-md-2 form-group" id="from_div">
                        <div class="input select">
                            <label for="Client" style="font-size: 15px;">Material Type</label>
                            <select name="material_type_id" class="form-control" id="material_type_id">
                                <option value=""> - - - - - Select Type - - - - -</option>
                                <option value="0"> All Material </option>
                                <?php
                                foreach ($materials as $m) {
                                    echo '<option year=' . $m->year . ' prefix=' . $m->prefix . ' records=' . $m->total_record . ' value=' . $m->m_id . '>' . $m->name . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 form-group" id="status_div">
                        <label for="status" style="font-size: 15px;">Status</label>
                        <select class="form-control" name="status" id="status">
                            <option value="">Please select status</option>
                            <option value="1">Expiring in current month</option>
                            <option value="2">Expiring in next two month</option>
                            <option value="3">Expiring in next four month</option>
                            <option value="4">Expiring after four month in future</option>
                            <option value="5">Expired</option>
                            <option value="6">N/A</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <br />
                        <input type="button" class="btn btn-primary" id="search_btn" name="search_btn" value="Search" />
                        <input type="button" class="btn btn-danger" id="reset" name="reset" value="Reset" onClick="window.location.reload();" style="display: inline-block;margin-left: 10px;" />
                    </div>
                </div>
                <?php //} 
                ?>
            </h4>
            <div class="box" style="overflow-x: scroll;">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Status</th>
                                <th>Ref No.</th>
                                <th>Material Type</th>
                                <th style="width:120px !important;">Material Name</th>
                                <th>Batch/Lot Number</th>
                                <th>Expiry Date</th>
                                <th>Attachment (COA/COC)</th>
                                <th>Expiry/Re-Test Date</th>
                                <th>Quantity</th>
                                <th>Packsize</th>
                                <th>Unit</th>
                                <th>Supplier</th>
                                <th>Material Description</th>

                                <th>Created By</th>
                                <th>Receipt Date</th>
                                <th>Material Name</th>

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
    $(function() {

        $('#datatable').DataTable({
            "bProcessing": true,
            "processing": true,
            "bServerSide": true,
            "deferRender": true,
            'bDestroy': true,
            "bInfo": true,
            "bJQueryUI": true,
            "sServerMethod": "GET",
            "sAjaxSource": site_url + "Product/get_data",
            "fnServerData": function(sSource, aoData, fnCallback, oSettings) {
                oSettings.jqXHR = $.ajax({
                    "dataType": 'json',
                    "type": "POST",
                    "url": sSource,
                    "data": aoData,
                    "success": fnCallback
                });
            },
            "fnPreDrawCallback": function() {
                $('#fade-wrapper').fadeIn();
            },
            "fnDrawCallback": function(oSettings) {
                total_rows = (oSettings._iRecordsTotal);
                $('#fade-wrapper').fadeOut();
            },
            "fnServerParams": function(aoData) {
                aoData.push({
                    "name": "material_type_id",
                    "value": $('#material_type_id').val()
                });
                aoData.push({
                    "name": "status",
                    "value": $('#status').val()
                });

            },
            "iDisplayLength": 100,
            "aLengthMenu": [
                [10, 25, 50, 100, 200, -1],
                [10, 25, 50, 100, 200, "All"]
            ],
            "aoColumns": [{
                    "bVisible": true,
                    "bSearchable": false,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": false
                },
                {
                    "bVisible": false,
                    "bSearchable": true,
                    "bSortable": true
                },

                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": false,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": false,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": false,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": false,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": false,
                    "bSortable": true
                },
                {
                    "bVisible": false,
                    "bSearchable": false,
                    "bSortable": false
                },
                {
                    "bVisible": false,
                    "bSearchable": false,
                    "bSortable": false
                }
            ],
            "language": [{
                "processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"
            }],
            "scrollX": 2100,
            dom: 'lBfrtip',
            buttons: [{                
                    extend: 'copy',
                    exportOptions: {
                        <?php if ($this->session->userdata('id') == 1) { ?>
                            columns: [15, 1, 2, 3, 16, 9, 5, 6, 12, 13]
                        <?php } else {  ?>
                            columns: [15, 2, 3, 16, 9, 5, 6, 12, 13]
                        <?php  } ?>
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        <?php if ($this->session->userdata('id') == 1) { ?>
                            columns: [15, 1, 2, 3, 16, 9, 5, 6, 12, 13]
                        <?php } else {  ?>
                            columns: [15, 2, 3, 16, 9, 5, 6, 12, 13]
                        <?php  } ?>
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        <?php if ($this->session->userdata('id') == 1) { ?>
                            columns: [15, 1, 2, 3, 16, 9, 5, 6, 12, 13]
                        <?php } else {  ?>
                            columns: [15, 2, 3, 16, 9, 5, 6, 12, 13]
                        <?php  } ?>
                    }
                }
            ]
        });
        /* $("#datatable").dataTable({
         "bPaginate": true,
         "bLengthChange": true,
         "bFilter": true,
         "bSort": true,
         "bInfo": true,
         "bAutoWidth": false,
         "scrollX": 2100,
         dom: 'lBfrtip',
         "iDisplayLength": -1,
         "aLengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
         buttons: [
         {
         extend: 'copy',
         exportOptions: {
         columns: [15, 2, 3, 16, 8, 5, 6, 7, 12]
         }
         },
         {
         extend: 'csv',
         exportOptions: {
         //                        columns: [14, 1, 2, 15, 7, 4, 5, 6, 11]
         columns: [15, 2, 3, 16, 8, 5, 6, 7, 12]
         }
         },
         {
         extend: 'excel',
         exportOptions: {
         //                        columns: [14, 1, 2, 15, 7, 4, 5, 6, 11]
         columns: [15, 2, 3, 16, 8, 5, 6, 7, 12]
         }
         }
         ]
         });*/
    });
    $(document).on('click', '#search_btn', function() {
        $('#datatable').dataTable().fnDestroy();


        if ($('#material_type_id').val() == "") {

            swal({
                title: "Error",
                text: "Please select material type",
                type: "warning",
                showCancelButton: false,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Ok",
                closeOnConfirm: true
            });
            return false;
        }


        if ($('#status').val() == "") {
            swal({
                title: "Error",
                text: "Please select status",
                type: "warning",
                showCancelButton: false,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Ok",
                closeOnConfirm: true
            });
            return false;
        }


        $('#datatable').DataTable({
            "bProcessing": true,
            "processing": true,
            "bServerSide": true,
            "deferRender": true,
            'bDestroy': true,
            "bInfo": true,
            "bJQueryUI": true,
            "sServerMethod": "GET",
            "sAjaxSource": site_url + "Product/get_data",
            "fnServerData": function(sSource, aoData, fnCallback, oSettings) {
                oSettings.jqXHR = $.ajax({
                    "dataType": 'json',
                    "type": "POST",
                    "url": sSource,
                    "data": aoData,
                    "success": fnCallback
                });
            },
            "fnPreDrawCallback": function() {
                $('#fade-wrapper').fadeIn();
            },
            "fnDrawCallback": function(oSettings) {
                total_rows = (oSettings._iRecordsTotal);
                $('#fade-wrapper').fadeOut();
            },
            "fnServerParams": function(aoData) {
                aoData.push({
                    "name": "material_type_id",
                    "value": $('#material_type_id').val()
                });
                aoData.push({
                    "name": "status",
                    "value": $('#status').val()
                });

            },
            "iDisplayLength": 100,
            "aLengthMenu": [
                [10, 25, 50, 100, 200, -1],
                [10, 25, 50, 100, 200, "All"]
            ],
            "aoColumns": [{
                    "bVisible": true,
                    "bSearchable": false,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": true
                },
                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": false
                },
                {
                    "bVisible": false,
                    "bSearchable": true,
                    "bSortable": true
                },

                {
                    "bVisible": true,
                    "bSearchable": true,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": false,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": false,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": false,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": false,
                    "bSortable": false
                },
                {
                    "bVisible": true,
                    "bSearchable": false,
                    "bSortable": true
                },
                {
                    "bVisible": false,
                    "bSearchable": false,
                    "bSortable": false
                },
                {
                    "bVisible": false,
                    "bSearchable": false,
                    "bSortable": false
                }
            ],
            "language": [{
                "processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"
            }],
            "scrollX": 2100,
            dom: 'lBfrtip',
            buttons: [{                
                    extend: 'copy',
                    exportOptions: {
                        <?php if ($this->session->userdata('id') == 1) { ?>
                            columns: [15, 1, 2, 3, 16, 9, 5, 6, 12, 13]
                        <?php } else {  ?>
                            columns: [15, 2, 3, 16, 9, 5, 6, 12, 13]
                        <?php  } ?>
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        <?php if ($this->session->userdata('id') == 1) { ?>
                            columns: [15, 1, 2, 3, 16, 9, 5, 6, 12, 13]
                        <?php } else {  ?>
                            columns: [15, 2, 3, 16, 9, 5, 6, 12, 13]
                        <?php  } ?>
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        <?php if ($this->session->userdata('id') == 1) { ?>
                            columns: [15, 1, 2, 3, 16, 9, 5, 6, 12, 13]
                        <?php } else {  ?>
                            columns: [15, 2, 3, 16, 9, 5, 6, 12, 13]
                        <?php  } ?>
                    }
                }
            ]

        });
    })
    $(document).ready(function() {
        $(document).on('click', '.print_barcode', function() {
            $(this).attr('disabled', 'disabled');
        })
    });
    $(document).on('click', '#delete', function() {
        var obj = $(this);
        var id = $(this).val();
        var arc_ref = obj.closest('tr').find('#arc_ref').text();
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
                    url: site_url + "/product/delete",
                    data: {
                        'id': id,
                        'arc_ref': arc_ref
                    },
                    success: function(data) {
                        obj.closest('tr').remove();
                    }
                });
                swal("Deleted", "Record  has been deleted.", "success");
            });
    });
</script>