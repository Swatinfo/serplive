<!-- Content Wrapper. Contains page content -->
<style>
    .small-box h3 {
        font-size: 15px !important;
        font-weight: bold;
        margin: 0 0 10px 0;
        white-space: nowrap;
        padding: 0;
    }

    p {
        margin: 0 0 0px;
    }

    .small-box-footer {
        font-size: 12px !important;
    }
</style>
<div class="content-wrapper">
    <?php
    $CI = &get_instance();


    $client_product_obj = $CI->layouts->count_client_product();
    $oos_obj = $CI->layouts->count_oos();
    $incident_obj = $CI->layouts->count_incident();

    $deviation_obj = $CI->layouts->count_deviation();
    $change_control_obj = $CI->layouts->count_change_control();
    $sop_obj = $CI->layouts->count_sops();
    $capa_obj = $CI->layouts->count_capa();
    $audit_obj = $CI->layouts->count_audit();
    $stability_obj = $CI->layouts->count_stability();
    $traning_obj = $CI->layouts->count_training();

    $testing_tracker_obj = $CI->layouts->count_testing_tracker();
    $arc_partners_obj = $CI->layouts->count_arc_partners();
    $client_specification_obj = $CI->layouts->count_client_specification();
    $suppliers_obj = $CI->layouts->count_suppliers();
    $clients_obj = $CI->layouts->count_clients();
    $arc_product = $CI->layouts->count_arc_product();
    $count_stock_master = $CI->layouts->count_stock_master();
    $arc_maintenance = $CI->layouts->count_arc_maintenance();
    //    $notification_obj = $CI->layouts->get_notification();

    $client_product = (array)$client_product_obj;
    $testing_tracker = (array)$testing_tracker_obj;
    $arc_partners = (array)$arc_partners_obj;
    $client_specification = (array)$client_specification_obj;
    $suppliers = (array)$suppliers_obj;
    $clients = (array)$clients_obj;
    //    $notification = (array) $notification_obj;
    //echo "<pre>" . print_r($notification, true) . "</pre>";

    if (!empty($message)) {
    ?>
        <div class="alert alert-danger alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $message['msg']; ?></h4>
        </div>
    <?php
    }
    ?>
    <?php
    $unm = $this->session->userdata('username');
    $first_char = substr($unm, 0, 1);
    $other_char = substr($unm, 1);
    $upper_first_char = strtoupper($first_char);
    $username = $upper_first_char . strtolower($other_char);

    ?>
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1 style="font-size: 18px;">
            Dashboard Welcome <?php echo $username; ?>

        </h1>
    </section>
    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="row">
            <div class="col-lg-2 col-md-2 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-green-arc">
                    <div class="inner">
                        <h3><?php echo $count_stock_master; ?></h3>
                        <p>Stock Management</p>
                    </div>
                    <a class="small-box-footer" href="<?php echo site_url(); ?>/ProductStock" style="">
                        <i class="small-box-footer" style="padding: 3px;"></i> More Records <i
                            class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <!-- ./col -->
            <!-- ./col -->
            <div class="col-lg-2 col-md-2 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-purple-arc">
                    <div class="inner">
                        <h3><?php echo $arc_maintenance; ?></h3>
                        <p>Equipment</p>
                    </div>

                    <a class="small-box-footer" href="<?php echo site_url(); ?>/maintenance" style="">
                        <i class="small-box-footer" style="padding: 3px;"></i> More Records <i
                            class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-2 col-md-2 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-green-arc">
                    <div class="inner">
                        <h3><?php echo $client_product['total_rows']; ?></h3>
                        <p>Client Products</p>
                    </div>

                    <a class="small-box-footer" href="<?php echo site_url(); ?>/client_products">
                        <i class="small-box-footer"></i> Active = <?php echo $client_product['active']; ?> &nbsp; Onhold
                        = <?php echo $client_product['onhold']; ?>
                        <!--                        <br>More Records <i class="fa fa-arrow-circle-right"></i>-->
                    </a>
                </div>
            </div>

            <div class="col-lg-2 col-md-2 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-purple-arc">
                    <div class="inner">
                        <h3><?php echo $arc_partners['total_rows']; ?></h3>
                        <p>Client Vendors</p>
                    </div>

                    <a class="small-box-footer" href="<?php echo site_url(); ?>/partners">
                        <i class="small-box-footer"></i> Active = <?php echo $arc_partners['active']; ?> &nbsp; Onhold
                        = <?php echo $arc_partners['onhold']; ?>
                        <!--                        <br>More Records <i class="fa fa-arrow-circle-right"></i>-->
                    </a>
                </div>
            </div>
            <!-- ./col -->

            <div class="col-lg-2 col-md-2 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-green-arc">
                    <div class="inner">
                        <h3><?php echo $suppliers['total_rows']; ?></h3>
                        <p>Suppliers</p>
                    </div>

                    <a class="small-box-footer" href="<?php echo site_url(); ?>/suppliers">
                        <i class="small-box-footer"></i> Active = <?php echo $suppliers['active']; ?> &nbsp; Onhold
                        = <?php echo $suppliers['onhold']; ?>
                        <!--                        <br>More Records <i class="fa fa-arrow-circle-right"></i>-->
                    </a>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-2 col-md-2 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-purple-arc">
                    <div class="inner">
                        <h3><?php echo $clients['total_rows']; ?></h3>
                        <p>Clients</p>
                    </div>

                    <a class="small-box-footer" href="<?php echo site_url(); ?>/clients">
                        <i class="small-box-footer"></i> Active = <?php echo $clients['active']; ?> &nbsp; Onhold
                        = <?php echo $clients['onhold']; ?>
                        <!--                        <br>More Records <i class="fa fa-arrow-circle-right"></i>-->
                    </a>
                </div>
            </div>

            <div class="col-lg-2 col-md-2 col-xs-6">
                <!-- small box -->
                <div class="small-box small-box bg-purple-arc">
                    <div class="inner">
                        <h3><?php echo $deviation_obj['total_rows']; ?></h3>
                        <p>Deviations</p>
                    </div>

                    <a class="small-box-footer" href="<?php echo site_url(); ?>/deviation">
                        <i class="small-box-footer"></i> Pending=<?php echo $deviation_obj['in_process']; ?>
                        Approved=<?php echo $deviation_obj['is_closed']; ?>
                        <!--                        <br>More Records <i class="fa fa-arrow-circle-right"></i>-->
                    </a>
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-xs-6">
                <!-- small box -->
                <div class="small-box small-box bg-green-arc">
                    <div class="inner">
                        <h3><?php echo $change_control_obj['total_rows']; ?></h3>
                        <p>Change Controls</p>
                    </div>

                    <a class="small-box-footer" href="<?php echo site_url(); ?>/change_control">
                        <i class="small-box-footer"></i> Pending=<?php echo $change_control_obj['in_process']; ?>
                        Approved=<?php echo $change_control_obj['is_closed']; ?>
                        <!-- <br>More Records <i class="fa fa-arrow-circle-right"></i> -->
                    </a>
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-xs-6">
                <!-- small box -->
                <div class="small-box small-box bg-purple-arc">
                    <div class="inner">
                        <h3><?php echo $sop_obj['total_rows']; ?></h3>
                        <p>SOP</p>
                    </div>

                    <a class="small-box-footer" href="<?php echo site_url(); ?>/sop">
                        <i class="small-box-footer"></i> Pending=<?php echo $sop_obj['in_process']; ?>
                        Approved=<?php echo $sop_obj['is_closed']; ?>
                        <!-- <br>More Records <i class="fa fa-arrow-circle-right"></i> -->
                    </a>
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-green-arc">
                    <div class="inner">
                        <h3><?php echo $capa_obj['total_rows']; ?></h3>
                        <p>CAPA Master</p>
                    </div>

                    <a class="small-box-footer" href="<?php echo site_url(); ?>/capa">
                        <i class="small-box-footer"></i> Pending=<?php echo $capa_obj['in_process']; ?>
                        Approved=<?php echo $capa_obj['is_closed']; ?>
                        <!--                        <br>More Records <i class="fa fa-arrow-circle-right"></i>-->
                    </a>
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-xs-6">
                <!-- small box -->
                <div class="small-box small-box bg-purple-arc">
                    <div class="inner">
                        <h3><?php echo $audit_obj['total_rows']; ?></h3>
                        <p>Audit Master</p>
                    </div>

                    <a class="small-box-footer" href="<?php echo site_url(); ?>/audit">
                        <i class="small-box-footer"></i> Pending=<?php echo $audit_obj['in_process']; ?>
                        Approved=<?php echo $audit_obj['is_closed']; ?>
                        <!--                        <br>More Records <i class="fa fa-arrow-circle-right"></i>-->
                    </a>
                </div>
            </div>

            <div class="col-lg-2 col-md-2 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-green-arc">
                    <div class="inner">
                        <h3><?php echo $traning_obj['total_rows']; ?></h3>
                        <p>Traning Master</p>
                    </div>

                    <a class="small-box-footer" href="<?php echo site_url(); ?>/training">
                        <i class="small-box-footer"></i> In-Progress=<?php echo $traning_obj['in_process']; ?>
                        Completed=<?php echo $traning_obj['is_closed']; ?>
                        <!--                        <br>More Records <i class="fa fa-arrow-circle-right"></i>-->
                    </a>
                </div>
            </div>
            <!-- ./col -->
        </div>

        <?php
        $stability_records = array();
        $CI->load->model('Stability_model');
        $start_date = date('Y-m-01', strtotime('last month'));
        $end_date = date("Y-m-t");
        $stability_records = $CI->Stability_model->get_stability_date_data_period($start_date, $end_date);

        if (!empty($stability_records)) {
        ?>
            <div class="row">
                <div class="col-12" style="margin: 0 15px 0 15px;">
                    <h2>
                        Stability pull required in current month
                    </h2>
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th style="width:25% !important;">Ref No.</th>
                                <th style="width:25% !important;">Client</th>
                                <th style="width:25% !important;">Product</th>
                                <th style="width:15% !important;">Pull Date</th>
                                <th style="width:15% !important;">Pull Start Date</th>
                                <th style="width:15% !important;">Pull End Date</th>
                                <th style="width:15% !important;">Storage Condition</th>
                                <th style="width:15% !important;">No of Sample</th>
                                <th style="width:15% !important;">Location</th>
                                <th style="width:15% !important;">Analysis Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($stability_records as $stability_data) {
                                $color = "";

                                $storage_codition = "";
                                if ($stability_data->storage_condition == 1) {
                                    $storage_codition = "25 &plusmn; 2 &deg;C  60 &plusmn; 5% RH";
                                } else if ($stability_data->storage_condition == 2) {
                                    $storage_codition = "30 &plusmn; 2 &deg;C  65 &plusmn; 5% RH";
                                } else if ($stability_data->storage_condition == 3) {
                                    $storage_codition = "40 &plusmn; 2 &deg;C  75 &plusmn; 5% RH";
                                }
                                $analysis_type = "Internal";
                                if ($stability_data->analysis_type == 2) {
                                    $analysis_type = "External";
                                }
                                if ($stability_data->pull_start_date <= date('Y-m-d')) {
                                    $color = "#dd4b39";
                                } else {
                                    $color = "#7fc02c";
                                }


                                echo "<tr style='background-color:" . $color . "; color:white;font-weight: bold; '>";
                                echo "<td>" . $stability_data->arc_ref . "</td>";
                                echo "<td>" . $stability_data->client_name . "</td>";
                                echo "<td>" . $stability_data->product_name . "</td>";
                                echo "<td>" . date("d-M-Y", strtotime($stability_data->next_pull_date)) . "</td>";
                                echo "<td>" . date("d-M-Y", strtotime($stability_data->pull_start_date)) . "</td>";
                                echo "<td>" . date("d-M-Y", strtotime($stability_data->pull_end_date)) . "</td>";
                                echo "<td>" . $storage_codition . "</td>";
                                echo "<td>" . $stability_data->no_of_sample . "</td>";
                                echo "<td>" . $stability_data->location_name . "</td>";
                                echo "<td>" . $analysis_type . "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php
        }
        if ($this->session->userdata('id') == 1) {
            //                    include_once('zzz.php');
            //                    $array = $products_array;
            ////                    echo "<pre>".print_r($array,true)."</pre>";
            //                    foreach($arcProducts as $infoKey => $info){
            //                        if(fmod($infoKey,100) == 0){
            //                            echo "<br />";
            //                        }
            //                        echo "...".$info->id."...";
            //                    }

        ?>
            <!-- <div class="row">

                <div class="col-12" style="margin: 0 15px 0 15px;">
                    <div class="input text required col-md-3">
                        <label for="arc_ref_no">Ref No.</label>
                        <input type="text" name="arc_ref_no" value="" class="form-control" required="required"
                               maxlength="200" id="arc_ref_no">
                    </div>
                    <div class="input text required col-md-3">
                        <label for="print_date">Print date</label>
                        <input type="text" name="print_date" value="" class="form-control" required="required"
                               maxlength="200" id="print_date">
                    </div>
                    <div class="input text required col-md-3">
                        <label for="print_date">Print</label>
                        <input type="button" class="btn btn-primary" id="print_worksheet" name="print_worksheet"
                               value="Print Worksheet">
                    </div>
                </div>
            </div> -->
        <?php
        } ?>

        <?php
        //        echo "<pre>" . print_r($all_users, true) . "</pre>";
        if (($this->session->userdata("remove_user_lock") == 1 && $this->session->userdata('id') == 1)) {
        ?>
            <div class="row">
                <div class="col-12" style="margin: 0 15px 0 15px;    padding: 15px;">
                    <select class="form-control" id="remove_lock_user_data" name="remove_lock_user_data">
                        <option value="">Select User</option>
                        <?php
                        if (!empty($all_users)) {
                            foreach ($all_users as $user_data) {
                                echo "<option value='" . $user_data->id . "'>" . $user_data->username . "</option>";
                            }
                        }
                        ?>
                    </select>
                    <br /> <br />

                    <button type="button" id="remove_user_lock"
                        class="btn btn-danger remove_user_lock"
                        value="">Remove User Lock
                    </button>
                </div>
            </div>
        <?php }
        if ($this->session->userdata('id') == 1) { ?>
            <div class="row">
                <div class=" col-sm-12 col-md-5 col-xl-5" style="">
                    <input type="text" name="arc_ref_no" value="" class="form-control" required="required"
                        maxlength="200" id="arc_ref_no" placeholder="Enter Ref No.">
                </div>
                <div class=" col-sm-12 col-md-5 col-xl-5" style="">
                    <select class="form-control" id="label_type" name="label_type">
                        <option value="">Select Label Type</option>
                        <option value="print_pallet_label">Print Pallet Label</option>
                        <option value="print_unit_label">Print Unit Label</option>
                    </select>
                </div>
                <div class=" col-sm-12 col-md-2 col-xl-2" style="">
                    <button type="button" id="print_label"
                        class="btn btn-success print_label"
                        value="">Print Label
                    </button>
                </div>

            </div>
        <?php }

        //        echo "<pre>" . print_r($this->session->userdata, true) . "</pre>";
        ?>
    </section><!--/.content -->
</div><!--/.box -->


<style>

</style>
<script type="text/javascript">
    $(document).ready(function() {
        $('#remove_lock_user_data').select2();
        $(document).on('change', '#remove_lock_user_data', function() {
            var data = $(this).val();
            $('#remove_user_lock').val(data);
            // alert(data);
        });
        $(document).on('click', '#print_label', function(e) {
            e.preventDefault();
            var ref_number = $('#arc_ref_no').val();
            var label_type = $('#label_type').val();

            ref_number = ref_number.trim();
            ref_number = ref_number.replace(/\//g, '-');


            if (ref_number === "") {
                swal({
                    title: "Error",
                    text: 'Please enter reference no.',
                    type: "warning"
                });
                return false;
            }
            if (label_type === "") {
                swal({
                    title: "Error",
                    text: 'Please select label type.',
                    type: "warning"
                });
                return false;
            }

            if (label_type == "print_unit_label") {
                window.open("<?php echo WEBSITE_URL; ?>/productStock/print_unit_label_admin/" + ref_number, '_blank').focus();
            } else if (label_type == "print_pallet_label") {
                window.open("<?php echo WEBSITE_URL; ?>/productStock/print_pallet_label_admin/" + ref_number, '_blank').focus();
            }
            return false;

        });
        $(document).on('click', '#remove_user_lock', function() {
            var obj = $(this);
            var id = $(this).val();
            var username = obj.closest('tr').find('#username').text();
            swal({
                    title: "Are you sure?",
                    text: "You want to remove user lock?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes remove it!",
                    closeOnConfirm: false
                },
                function() {

                    $.ajax({
                        type: "POST",
                        url: site_url + "/users/remove_user_lock",
                        data: {
                            'id': id,
                            'username': username
                        },
                        success: function(data) {
                            //                                    obj.closest('tr').remove();
                            window.location.href = window.location.href;
                        }
                    });
                    swal("User Unlocked", "Record  has been Unlocked.", "success");
                });

        });

        function dateRegEx(date) {

            var pattern = new RegExp("^(3[01]|[12][0-9]|0[1-9])-(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)-[0-9]{4} (2[0-3]|[01]?[0-9]):([0-5]?[0-9]):([0-5]?[0-9])$");
            if (date.search(pattern) === 0)
                return true;
            else
                return false;
        }

        $(document).on('click', '#print_worksheet', function(e) {
            e.preventDefault();
            //            alert();
            var date_value = $('#print_date').val();
            var ref_number = $('#arc_ref_no').val();
            if (ref_number === "") {
                swal({
                    title: "Error",
                    text: 'Please enter reference no.',
                    type: "warning"
                });
                return false;
            }

            $.ajax({

                type: 'POST',
                url: site_url + "print_worksheet/get_id_from_ref",
                data: {
                    'arc_ref_no': $('#arc_ref_no').val()
                },
                success: function(data) {
                    data = $.parseJSON(data);
                    if (data.status == "error") {
                        swal({
                            title: "Error",
                            text: 'Problem with getting record. Please try again',
                            type: "warning"
                        });
                    } else {
                        if (data.date != "") {
                            $('#print_date').val(data.date);
                            // window.open("http://arclims.co.uk/print_worksheet/print_pdf_admin/" + data.id + "/" + data.date, '_blank').focus();
                            window.open("<?php echo WEBSITE_URL; ?>/print_worksheet/print_pdf_admin/" + data.id + "/" + data.date, '_blank').focus();
                            return false;
                        }
                        if (date_value === "") {
                            swal({
                                title: "Error",
                                text: 'Please enter date.',
                                type: "warning"
                            });
                            return false;
                        } else {
                            if (dateRegEx(date_value) === false) {
                                swal({
                                    title: "Error",
                                    text: 'Please enter date in dd-mm-yyyy hh:mm:ss format',
                                    type: "warning"
                                });
                                return false;
                            }
                        }

                    }
                }
            });

        });

        $("#datatable").dataTable({
            "bPaginate": true,
            "bLengthChange": true,
            "bFilter": true,
            "bSort": true,
            "bInfo": true,
            "autoWidth": false,
            "scrollX": 1000,
            "iDisplayLength": -1,
            "aLengthMenu": [
                [10, 25, 50, 100, 200, -1],
                [10, 25, 50, 100, 200, "All"]
            ],
            //            "aaSorting": [[0, 'asc']],            
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'copy',

                },
                {
                    extend: 'csv',

                },
                {
                    extend: 'excel',

                }
            ]
        });
    })
    $(document).on('click', '.read_notification', function(e) { /// Send for Approval
        e.preventDefault();
        var notification_id = $(this).attr('data-id');
        var href_data = $(this).attr('href');
        var current_object = $(this);
        $.ajax({
            type: 'POST',
            url: site_url + "/dashboard/read_notification",
            data: {
                'notification_id': notification_id
            },
            success: function(data) {
                if (data == "Error") {
                    swal({
                        title: "Error",
                        text: 'Problem with notification. Please try again',
                        type: "warning"
                    });
                } else {
                    current_object.remove();
                    window.location.href = href_data;
                }
            }
        });
    });
</script>