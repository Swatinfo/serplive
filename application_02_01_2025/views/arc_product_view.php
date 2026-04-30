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
            <h4>
                <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                    <a href="<?php echo site_url(); ?>/product/add" class="btn btn-primary">Add Product Inventory</a>
                    <?php
                }
                $display = "display:none;";
                if ($this->session->userdata('is_sys_admin') === '1') {
//                    $display = "";
                }
                ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Status</th>
                                <th>Ref No.</th>
                                <th>Material Type</th>
                                <th style="width:150px !important;">Material Name</th>
                                <th>Batch/Lot Number</th>
                                <th style="<?php echo $display; ?>">Expiry Date - New</th>
                                <th>Expiry/Re-Test Date</th>
                                <th>Quantity</th>
                                <th>Packsize</th>
                                <th>Unit</th>
                                <th>Supplier</th>
                                <th>Material Description</th>
                                <th>Attachment (COA/COC)</th>
                                <th>Created By</th>
                                <th style="display:none">Receipt Date</th>
                                <th style="display:none">Material Name</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($product as $p) {

                                $edate = "";
                                if ($p->expiry_date !== "N.A" && $p->expiry_date !== "N A" && $p->expiry_date !== "N/A" && $p->expiry_date !== "N / A" && $p->expiry_date !== "n/a") {
                                    $ori = $p->expiry_date;
                                    $sdate = explode(".", $p->expiry_date);
                                    if (count($sdate) == 2) {
                                        if (strlen($sdate[1]) == 2) {
                                            $sdate[1] = "20" . $sdate[1];
                                        }
                                        $p->expiry_date = "01-" . $sdate[0] . "-" . $sdate[1];
                                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                                    } else if (count($sdate) == 3) {
//                                            print_r($sdate);
                                        if (strlen($sdate[2]) == 2) {
                                            $sdate[2] = "20" . $sdate[2];
                                        }
                                        $p->expiry_date = "01-" . $sdate[1] . "-" . $sdate[2];
                                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                                    }

                                    $new_sdate = str_replace(" ", "-", $p->expiry_date);
                                    $new_sdate = explode("-", $new_sdate);
                                    if (count($new_sdate) == 2) {
                                        if (strlen($new_sdate[1]) == 2) {
                                            $new_sdate[1] = "20" . $new_sdate[1];
                                        }
                                        $p->expiry_date = "01" . "-" . $new_sdate[0] . "-" . $new_sdate[1];
                                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                                    } else if (count($new_sdate) == 3) {
                                        if (strlen($new_sdate[2]) == 2) {
                                            $new_sdate[2] = "20" . $new_sdate[2];
                                        }
                                        $p->expiry_date = "01" . "-" . $new_sdate[1] . "-" . $new_sdate[2];
                                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                                    }


                                    $sdate = explode("-", $p->expiry_date);
                                    if (count($sdate) == 2) {
                                        if (strlen($sdate[1]) == 2) {
                                            $sdate[1] = "20" . $sdate[1];
                                        }
                                        $p->expiry_date = "01-" . $sdate[0] . "-" . $sdate[1];
                                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                                    } elseif (count($sdate) == 3) {
                                        if (strlen($sdate[2]) == 2) {
                                            $sdate[2] = "20" . $sdate[2];
                                        }
                                        $p->expiry_date = "01-" . $sdate[1] . "-" . $sdate[2];
                                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                                    }

                                    $sdate = explode("/", $p->expiry_date);
                                    if (count($sdate) == 2) {
                                        if (strlen($sdate[1]) == 2) {
                                            $sdate[1] = "20" . $sdate[1];
                                        }
                                        $p->expiry_date = "01-" . $sdate[0] . "-" . $sdate[1];
                                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                                    } elseif (count($sdate) == 3) {
                                        if (strlen($sdate[2]) == 2) {
                                            $sdate[2] = "20" . $sdate[2];
                                        }
                                        $p->expiry_date = "01-" . $sdate[1] . "-" . $sdate[2];
                                        $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                                    }
                                    $edate = str_replace(" ", '-', $p->expiry_date);
                                    $edate = str_replace("/", "-", $edate);
                                    $edate = date("t-m-Y", strtotime($edate));
                                } else {
                                    $ori = "N/A";
                                    $edate = "N/A";
                                }
                                $color = "color:#34a853;";
                                $background_color = "#34a853";
                                $status = 4;
                                if ($edate !== "N/A") {
                                    $current_month = strtotime(date('t-m-Y'));
                                    $next_month = date("t-m-Y", strtotime("+1 month"));
                                    $today_time = strtotime(date('d-m-Y'));
                                    $ori_time = strtotime(date("d-m-Y", strtotime($edate)));
                                    $next_month = strtotime(date("t-m-Y", strtotime("+1 month")));

                                    if ($ori_time > $today_time) {
                                        if ($current_month == $ori_time) {
                                            $color = "color:#fbbc05;font-weight:bold;";
                                            $background_color = "#fbbc05";
                                            $status = 1;
                                        } else if ($next_month == $ori_time) {
                                            $color = "color:#4285f4;font-weight:bold;";
                                            $background_color = "#4285f4";
                                            $status = 2;
                                        }
                                    } else {
                                        $color = "color:#ea4335;font-weight:bold;";
                                        $background_color = "#ea4335";
                                        $status = 3;
                                    }
                                } else {
                                    $color = "color:#757575;";
                                    $background_color = "#757575";
                                    $status = 5;
                                }
                                ?>
                                <tr>
                                    <td>
                                        <?php if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/product/view/<?php echo $p->id; ?>" class="btn btn-primary">View</a>
                                        <?php } if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <a href="<?php echo site_url(); ?>/product/edit/<?php echo $p->id; ?>" class="btn btn-primary">Edit</a>
                                        <?php } if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                            <button type="button" id="delete" class="btn btn-danger delete" value="<?php echo $p->id; ?>">Delete</button>
                                            <?php
                                        }
                                        $allow_print = "disabled=''";
                                        if ($p->allow_print == "1") {
                                            $allow_print = "";
                                        }
                                        ?>
                                        <a <?php echo $allow_print; ?> target="_blank" href="<?php echo site_url(); ?>/generate_barcode/generate_barcode_print/<?php echo $p->arc_ref; ?>/<?php echo $p->qty; ?>" class="btn btn-success print_barcode">Print</a>
                                    </td>
                                    <td>
                                        <font style="display:none;"><?php echo $status; ?></font>
                                        <span class="col-sm-3 col-sm-push-4" style="width:15px; height: 30px; border-radius: 50px; background-color:<?php echo $background_color; ?>"></span>
                                    </td>
                                    <!--<td id="id"><?php echo $p->id; ?></td>-->
                                    <td id="arc_ref"><?php echo $p->arc_ref; ?></td>
                                    <td><a href="<?php echo site_url(); ?>/material_types/view/<?php echo $p->m_id; ?>"><?php echo $p->m_name; ?></a></td>
                                    <td style="width:150px;"><?php echo $p->name; ?></td>
                                    <td><?php echo $p->batch_no; ?></td>


                                    <td style="<?php echo $color; ?>" ><?php echo $ori; ?></td>
                                    <td style="<?php echo $display; ?>"><?php echo date('d-m-Y', strtotime($edate)); ?></td>
                                    <td><?php echo $p->qty; ?></td>
                                    <td><?php echo $p->packsize; ?></td>
                                    <td><a href="<?php echo site_url(); ?>/unit_masters/view/<?php echo $p->u_id; ?>"><?php echo $p->short_name; ?></a></td>
                                    <td><a href="<?php echo site_url(); ?>/suppliers/view/<?php echo $p->s_id; ?>"><?php echo $p->supplier_code; ?></a></td>
                                    <td><?php echo $p->material_desc; ?></td>
                                    <td><a href="<?php echo base_url() . $p->attachment; ?>" >Download</a></td>
                                    <td><?php echo $p->username . ' ' . date('d-M-Y H:i:s', strtotime($p->created)); ?></td>
                                    <td style="display:none"><?php echo date('d-M-Y', strtotime($p->created)); ?></td>
                                    <td style="display:none"><?php echo $p->name . " " . $p->packsize . " " . $p->short_name; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->

<script>
    $(function ()
    {
        $("#datatable").dataTable({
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
        });
    });
    $(document).ready(function () {
        $('.print_barcode').click(function () {
            $(this).attr('disabled', 'disabled');
        })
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
                        url: site_url + "/product/delete",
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