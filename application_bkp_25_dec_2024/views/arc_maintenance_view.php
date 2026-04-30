<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->

    <?php
    if ($this->session->flashdata('add_arc_maintenance')) {
        $msg = $this->session->flashdata('add_arc_maintenance');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    if ($this->session->flashdata('update_arc_maintenance')) {
        $msg = $this->session->flashdata('update_arc_maintenance');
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
            Instrument
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo site_url(); ?>/maintenance/add" class="btn btn-primary">Add Instrument</a>
                <?php } ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <!--<th>Id</th>-->
                                <th>Reference No</th>
                                <th>Status</th>
                                <th>Instrument Type</th>
                                <th>Equipment Name</th>
								<th>Last Calibration</th>
								<th>Calibration Due Date</th>
								<th>Last Maintenance</th>
								<th>Maintenance Due Date</th>
                                <th>Model</th>
                                <th>Serial Number</th>
                                <th>Manufacturer</th>
								
								
								
								
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($maintenance as $m) { ?>
                                <tr>
                                    <td>
                                        <?php if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/maintenance/view/<?php echo $m->id; ?>" class="btn btn-primary">View</a>
                                        <?php } if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/maintenance/edit/<?php echo $m->id; ?>" class="btn btn-primary">Edit</a>
                                        <?php } if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <button type="button" id="delete" class="btn btn-danger delete" value="<?php echo $m->id; ?>">Delete</button>
                                        <?php } if ($permissions->add_calibration === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <?php if ($m->e_type == 2 || $m->e_type == 0) { 
											if ($m->status == '1') { ?>
                                                <a href="<?php echo site_url(); ?>/maintenance/calibration/<?php echo $m->id; ?>" class="btn btn-primary">Calibration</a>
                                            <?php } } ?>
                                        <?php } if ($permissions->add_maintenance === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { 
										if ($m->status == '1') { ?>
                                            <a href="<?php echo site_url(); ?>/maintenance/maintenance/<?php echo $m->id; ?>" class="btn btn-primary">Maintenance</a>
                                        <?php } } if ($m->status == '1') { ?>
                                            <a data-type="<?php echo $m->e_type; ?>" data-ref="<?php echo $m->arc_ref; ?>" data-href="<?php echo site_url(); ?>/generate_barcode/generate_barcode_print/<?php echo $m->arc_ref; ?>/maintenance/1/maintenance" data-toggle="modal" data-target="#myModalPrint" class="btn btn-success print_lable">Print Label</a>
                                        <?php } ?>
                                    </td>
                                    <!--<td id="id"><?php // echo $m->id;                    ?></td>-->
                                    <td id="arc_ref"><?php echo $m->arc_ref; ?></td>
                                    <td>
                                        <?php
                                        if (($m->status) == '1') {
                                            echo "Active";
                                        }

                                        if (($m->status) == '2') {
                                            echo "OnHold";
                                        }

                                        if (($m->status) == '0') {
                                            echo "Deactive";
                                        }
                                        ?>  

                                    </td>
                                    <td>
                                        <?php
                                        $cnc = "";
                                        if ($m->e_type == 1) {
                                            $cnc = "Non Critical";
                                        } else if ($m->e_type == 2) {
                                            $cnc = "Critical";
                                        } else {
                                            $cnc = " - ";
                                        }
                                        echo $cnc;
                                        ?>
                                    </td>
                                    <td><?php echo $m->name; ?></td>
									
									<?php
									if (($m->status) == '1') {
										$this->db->select('*');
										$this->db->from('maintenance_transaction');
										$this->db->where('arc_maintenance_id',$m->id);
										$this->db->order_by('maintenance_date','DESC');
										$last_main = $this->db->get()->row();
										
										if ($m->e_type == 2) {
										
											$this->db->select('*');
											$this->db->from('calibration_transaction');
											$this->db->where('arc_maintenance_id',$m->id);
											$this->db->order_by('calibration_date','DESC');
											$last_calib = $this->db->get()->row();
											if(!empty($last_calib)){
												echo "<td>".date("d-M-Y",strtotime($last_calib->calibration_date))."</td>";
												echo "<td>".date("d-M-Y",strtotime($last_calib->calibration_due_date))."</td>";
											}else{
												echo "<td>--</td>";
												echo "<td></td>";
											}
										}else{
											echo "<td>N/A</td>";
											echo "<td>N/A</td>";
										}
										
										if(!empty($last_main)){
											echo "<td>".date("d-M-Y",strtotime($last_main->maintenance_date))."</td>";
											echo "<td>".date("d-M-Y",strtotime($last_main->maintenance_due_date))."</td>";
											
										}else{
											echo "<td></td>";
											echo "<td></td>";
										}
										
									}else{
										echo "<td>N/A</td>";
											echo "<td>N/A</td>";
											echo "<td>N/A</td>";
											echo "<td>N/A</td>";
									}
									?>
									
                                    <td><?php echo $m->model; ?></td>
                                    <td><?php echo $m->serial_no; ?></td>
                                    <td><?php echo $m->manufacturer; ?></td>
									
									
									
                                    <td><?php echo $m->username . ' ' . date('d-M-Y H:i:s', strtotime($m->created)); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->
<div id="myModalPrint" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Print Label</h4>
            </div>
            <div class="modal-body">
                <label class="label-control">Print Qty.</label>
                <input type="number" class="form-control" id="print_qty" name="print_qty" value="1" min="1">
                <label class="label-control">Ref No.</label>
                <input type="text" readonly="" class="form-control" id="arc_ref_number" name="arc_ref_number" value="">
                <br />
                <br />
                <input type="button" id="print_maintenance" name="print_maintenance" class="btn btn-sm btn-info show_maintenance" value="Print Label" />

                <!--<input type="button" id="print_calibration" name="print_calibration" class="btn btn-sm btn-warning show_btn" value="Print Label" />-->
                <input type="button" id="print_both" name="print_both" class="btn btn-sm btn-info show_btn" value="Print Label" />

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>
<script>
    $(function () {

        $(document).on('click', '#print_maintenance', function (e) {
            e.preventDefault();
            var location = "<?php echo site_url(); ?>/generate_barcode/generate_barcode_print/";
            var location = location + $('#arc_ref_number').val() + "/" + $('#print_qty').val() + "/maintenance/maintenance";
            window.open(location, "_blank");
        });

        $(document).on('click', '#print_calibration', function (e) {
            e.preventDefault();
            var location = "<?php echo site_url(); ?>/generate_barcode/generate_barcode_print/";
            var location = location + $('#arc_ref_number').val() + "/" + $('#print_qty').val() + "/maintenance/calibration";
            window.open(location, "_blank");
        });

        $(document).on('click', '#print_both', function (e) {
            e.preventDefault();
            var location = "<?php echo site_url(); ?>/generate_barcode/generate_barcode_print/";
            var location = location + $('#arc_ref_number').val() + "/" + $('#print_qty').val() + "/maintenance/both";
            window.open(location, "_blank");
        });

        $(document).on('click', '.print_lable', function (e) {
            e.preventDefault();
            var data_type = $(this).attr('data-type');
            if (data_type == 1) {
                $('.show_btn').hide();
                $('.show_maintenance').show();
            } else {
                $('.show_btn').show();
                $('.show_maintenance').hide();
            }
            $('#arc_ref_number').val($(this).attr('data-ref'));



        });


        $("#datatable").dataTable({
            dom: 'lBfrtip',
            "bPaginate": true,
            "bLengthChange": true,
            "bFilter": true,
            "bSort": true,
            "bInfo": true,
            "bAutoWidth": false,
            "scrollX": 1500,
            "aLengthMenu": [[10, 25, 50, 100, 200, -1], [10, 25, 50, 100, 200, "All"]],
            "order": [],
            buttons: [
                {
                    extend: 'copy',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7,8,9,10,11]
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7,8,9,10,11]
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7,8,9,10,11]
                    }
                }
            ]
        });
    });
    $(document).on('click', '#delete', function ()
    {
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
        function () {

            $.ajax(
                    {
                        type: "POST",
                        url: site_url + "/maintenance/delete",
                        data: {
                            'id': id,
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

</script>