<div class="content-wrapper">
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            View Stock Management
        </h1>
    </section>
    <section class="content">
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <?php
                // echo "<pre>" . print_r($stockMovementInfo, true) . "</pre>";
                $stockInfoMain = $stockInfo[0];
                $selected_locations = explode(',', $stockInfoMain->selected_locations);

                ?>
                <form id="add_stock_form" class="card p-3">
                    <div class="form-group">
                        <label for="transaction_date">Stock In Date</label>
                        <input type="text" name="transaction_date" id="transaction_date" class="form-control" value="<?php echo date('d-M-Y', strtotime($stockInfoMain->transaction_date)); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="stock_reference_no">Ref No.<span style="color:#bd2121;">(Tentative, May change upon save.)</span></label>
                        <input type="text" name="stock_reference_no" id="stock_reference_no" class="form-control" value="<?php echo $stockInfoMain->stock_reference_no; ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="status_id">Status</label>
                        <select name="status_id" id="status_id" class="form-control status_id readonly" readonly="readonly" disabled>
                            <option value="">Select Status</option>
                            <?php foreach ($status as $status_record) {
                                if ($status_record->id == $stockInfoMain->status_id) {
                                    $selected = ' selected';
                                } else {
                                    $selected = '';
                                } ?>
                                <option value="<?= $status_record->id ?>" <?= $selected; ?>><?= $status_record->name ?></option>
                            <?php } ?>
                        </select>

                    </div>
                    <div class="form-group">
                        <label for="product_id">Product</label>
                        <select name="product_id" id="product_id" class="form-control" readonly="readonly" disabled>
                            <option value="">Select Product</option>
                            <?php
                            foreach ($client_products as $cp) {
                                if ($cp->id == $stockInfoMain->product_id) {
                                    $selected = ' selected';
                                } else {
                                    $selected = '';
                                }

                                echo '<option value=' . $cp->id . ' ' . $selected . '>' . $cp->client_code . "-" . $cp->product_code . "-" . $cp->name . ' ' . $cp->strength . $cp->short_name . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="batch_no">Batch No</label>
                        <input type="text" name="batch_no" id="batch_no" class="form-control" value="<?php echo $stockInfoMain->batch_no; ?>" readonly="readonly">
                    </div>


                    <div class="form-group">
                        <label for="actual_expiry">Expiry Date On Pack</label>
                        <input type="text" name="actual_expiry" id="actual_expiry" class="form-control " placeholder="07/2024 Jul-2024" value="<?php echo $stockInfoMain->actual_expiry; ?>" readonly="readonly">
                    </div>
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date</label>
                        <input type="text" name="expiry_date" id="expiry_date" class="form-control datepicker" value="<?php echo date('d-M-Y', strtotime($stockInfoMain->expiry_date)); ?>" readonly="readonly">
                    </div>


                    <div class="form-group">
                        <label for="pack_size">Pack Size</label>
                        <input type="number" name="pack_size" id="pack_size" class="form-control" value="<?php echo $stockInfoMain->pack_size; ?>" readonly="readonly">
                    </div>


                    <div class="form-group">
                        <label for="no_of_boxes">Number of Boxes</label>
                        <input type="number" id="no_of_boxes" name="no_of_boxes" class="form-control" value="<?php echo $stockInfoMain->no_of_boxes; ?>" readonly="readonly">
                    </div>

                    <div class="form-group">
                        <label for="no_unit_per_box">No of Unit/Box</label>
                        <input type="number" id="no_unit_per_box" name="no_unit_per_box" class="form-control" value="<?php echo $stockInfoMain->no_unit_per_box; ?>" readonly="readonly">
                    </div>

                    <div class="form-group">
                        <label for="boxes_per_pallet">Boxes per Pallet</label>
                        <input type="number" id="boxes_per_pallet" name="boxes_per_pallet" class="form-control" value="<?php echo $stockInfoMain->boxes_per_pallet; ?>" readonly="readonly">
                    </div>

                    <div class="form-group">
                        <label for="total_units">Total Units:</label>
                        <input type="number" id="total_units" name="total_units" class="form-control" readonly value="<?php echo $stockInfoMain->total_units; ?>" readonly="readonly">
                        <!-- <span id="total_units" class="form-control bg-light">0</span> -->
                    </div>

                    <div class="form-group">
                        <label>Total Pallets:</label>
                        <!-- <span id="total_pallets" class="form-control bg-light">0</span> -->
                        <input type="number" id="total_pallets" name="total_pallets" class="form-control" readonly value="<?php echo $stockInfoMain->total_pallets; ?>" readonly="readonly">
                    </div>

                    <!-- <div class="form-group">
                        <label for="locations">Locations</label>
                        <select name="locations[]" id="locations" class="form-control select2 locations" multiple minimum="0" maximum="0" readonly="readonly" disabled>
                            <?php foreach ($locations as $location):
                                $selected = "";
                                if (in_array($location->id, $selected_locations)) {
                                    $selected = " selected ";
                                }

                            ?>
                                <option value="<?= $location->id ?>" <?= $selected ?>><?= $location->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div> -->

                    <!-- Checkbox group -->
                    <div class="panel panel-default">
                        <div class="panel-heading" id="locations-toggle" style="cursor: pointer;">
                            <h4 class="panel-title">
                                <span class="glyphicon glyphicon-plus"></span> Select Locations
                                <span class="pull-right">
                                    <span class="badge location-count"><?php echo count($selected_locations) . " / " . count($locations); ?></span> selected
                                </span>
                            </h4>
                        </div>
                        <div class="panel-body" id="locations-container" style="display: none;">




                            <div class="checkbox-list">
                                <div class="row">
                                    <?php
                                    foreach ($locations as $locationKey => $location): ?>
                                        <div class="col-sm-12 col-xs-12 col-md-3 col-lg-3 col-xl-3">
                                            <div class="checkbox">
                                                <label>
                                                    <?php
                                                    $checked = "";
                                                    if (in_array($location->id, $selected_locations)) {
                                                        $checked = " checked ";
                                                    ?>
                                                        <input type="text" class="form-control hidden" id="old_locations_1" name="old_locations[]" value="<?php echo $location->id; ?>" />
                                                    <?php } ?>
                                                    <input type="checkbox" class="location-checkbox" disabled name="locations[]" value="<?= $location->id ?>" <?= $checked ?>> <?= ($locationKey + 1) . " - " . $location->name ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- <p class="help-block">You can select maximum <span class="max-locations-display">3</span> locations.</p> -->
                        </div>
                    </div>
                    <div id="validation-message" class="alert alert-danger" style="display: none;"></div>


                    <div class="form-group">
                        <label>Additional Note:</label>
                        <textarea name="add_note" id="add_note" class="add_note form-control" readonly="readonly"><?php echo $stockInfoMain->add_note; ?></textarea>
                    </div>

                    <!-- <button type="submit" class="btn btn-primary">Add Stock</button> -->
                    <a href="<?php echo site_url(); ?>/ProductStock" class="btn btn-primary">Back</a>

                    <?php
                    if ($this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'QA') {
                        // echo "<pre>" . print_r($stockInfoMain, true) . "</pre>";
                        // echo "came here";

                        $encoded = strtr($this->encryption->encrypt($stockInfoMain->id), '+/=', '-_,');
                        if ($stockInfoMain->print_unit_label == 1) {
                            // echo "<br /> came here 1";
                            echo "<a href='#' data-id='" . $encoded . "' class='btn btn-print-unit enable_unit_print'>Print Unit Label</a>";
                        }
                        if ($stockInfoMain->print_pallet_label == 1) {
                            // echo "<br /> came here 2";
                            echo "<a  href='#' data-id='" . $encoded . "' class='btn btn-print-pallet enable_pallet_print'>Print Pallet Label</a>";
                        }
                    } ?>
                </form>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <h3>
                    Stock History
                </h3>

                <div class="box">
                    <div class="box-body">
                        <table id="grouped_stock_table" class="table table-bordered table-striped" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Transaction Date</th>
                                    <th>Total Units</th>
                                    <th>In/Out</th>
                                    <th>Location</th>
                                    <th>Vendor Name</th>
                                    <th>Transport/Logistics Name</th>
                                    <th>Transport/Logistics Contact</th>
                                    <th>Note</th>
                                    <th>Created By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stockMovementInfo as $stockKey => $stockMovement) {
                                    echo "<tr>";
                                    if ($stockMovement->transaction_type == "out") {
                                        $encodedTransactionId = strtr($this->encryption->encrypt($stockMovement->stock_transaction_id), '+/=', '-_,');

                                        $print_pick_sheet = base_url('ProductStock/print_pick_sheet/' . $encodedTransactionId);

                                        echo "<td><a target='_blank' class='btn btn-print-unit ' data-id='" . $encodedTransactionId . "' 
                                        href='" . $print_pick_sheet . "' id='print_pick_sheet' name='print_pick_sheet'>Print Pick Sheet</a></td>";
                                    } else {
                                        if (trim($stockMovement->status_name) == "Discarded" && $stockMovement->transaction_type == "") {
                                            echo "<td style='color:red;text-align:center;font-weight:bold;'>Discarded</td>";
                                        } else {
                                            echo "<td></td>";
                                        }
                                    }

                                    echo "<td>" . $stockMovement->transaction_date . "</td>";
                                    echo "<td>" . $stockMovement->total_units . "</td>";
                                    echo "<td>" . $stockMovement->transaction_type . "</td>";
                                    echo "<td>" . $stockMovement->location_name . "</td>";
                                    echo "<td>" . $stockMovement->vendor_name . "</td>";
                                    echo "<td>" . $stockMovement->transport_name . "</td>";
                                    echo "<td>" . $stockMovement->transport_contact_info . "</td>";
                                    echo "<td>" . $stockMovement->out_note . "</td>";
                                    echo "<td>" . $stockMovement->created_at_print . "</td>";
                                    echo "</tr>";
                                } ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Action</th>
                                    <th>Transaction Date</th>
                                    <th>Total Units</th>
                                    <th>In/Out</th>
                                    <th>Location</th>
                                    <th>Vendor Name</th>
                                    <th>Transport/Logistics Name</th>
                                    <th>Transport/Logistics Contact</th>
                                    <th>Note</th>
                                    <th>Created By</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<style>
    .readonly {
        cursor: none;
        pointer-events: none;
    }

    .panel {
        margin-top: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .checkbox-list {
        margin-top: 15px;
    }

    .action-buttons {
        margin-top: 20px;
    }

    .btn-toggle-all {
        margin-bottom: 10px;
    }

    .checkbox {
        margin-top: 5px;
        margin-bottom: 5px;
    }
</style>

<script>
    $(document).ready(function() {

        $('#locations-toggle').click(function() {
            const isVisible = $('#locations-container').is(':visible');
            $('#locations-container').slideToggle(300);

            // Change the icon based on visibility
            if (isVisible) {
                $('#locations-toggle .glyphicon').removeClass('glyphicon-minus').addClass('glyphicon-plus');
            } else {
                $('#locations-toggle .glyphicon').removeClass('glyphicon-plus').addClass('glyphicon-minus');
            }
        });

        // Initialize Select2       
        $('.select2').select2();



        $('#grouped_stock_table').DataTable({
            "iDisplayLength": 50,
            "aLengthMenu": [
                [10, 25, 50, 100, 200, -1],
                [10, 25, 50, 100, 200, "All"]
            ],
            ordering: false,
            "language": [{
                "processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"
            }],
            "scrollX": 2100,
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'copy',
                    title: "<?php echo ''; ?>",
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7]
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7]
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7]

                    }
                }
            ]
        });


        $(document).on('click', '.print_pick_sheet', function(e) {
            /* e.preventDefault();
             $(this).attr({
                 'disabled': 'disabled'
             });
             var id = $(this).attr('data-id');
             $.ajax({
                 type: "POST",
                 dataType: 'JSON',
                 url: site_url + "/ProductStock/enable_unit_print",
                 data: {
                     'id': id,
                 },
                 success: function(response) {
                     if (response.success) {
                         Swal.fire({
                             title: "Label Printing Enabled",
                             text: "Unit Label Printing Enabled",
                             type: "success",
                             showConfirmButton: true
                         }).then((result) => {
                             window.open(locationRedirect, '_blank');
                             location.reload();
                         });
                     } else {
                         Swal.fire({
                             title: "Label Printing Not Enabled",
                             text: "An error occurred while enabling the unit printing label.",
                             type: "warning",
                             showConfirmButton: true
                         }).then((result) => {
                             location.reload();
                         });
                     }

                 }
             });*/
        });
        $(document).on('click', '.enable_unit_print', function(e) {
            e.preventDefault();
            $(this).attr({
                'disabled': 'disabled'
            });
            var id = $(this).attr('data-id');
            var locationRedirect = "<?php echo  site_url('ProductStock'); ?>";
            $.ajax({
                type: "POST",
                dataType: 'JSON',
                url: site_url + "/ProductStock/enable_unit_print",
                data: {
                    'id': id,
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: "Label Printing Enabled",
                            text: "Unit Label Printing Enabled",
                            type: "success",
                            showConfirmButton: true
                        }).then((result) => {
                            window.open(locationRedirect, '_blank');
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: "Label Printing Not Enabled",
                            text: "An error occurred while enabling the unit printing label.",
                            type: "warning",
                            showConfirmButton: true
                        }).then((result) => {
                            location.reload();
                        });
                    }

                }
            });
        });


        $(document).on('click', '.enable_pallet_print', function(e) {
            e.preventDefault();
            $(this).attr({
                'disabled': 'disabled'
            });
            var id = $(this).attr('data-id');
            var locationRedirect = "<?php echo  site_url('ProductStock'); ?>";
            $.ajax({
                type: "POST",
                dataType: 'JSON',
                url: site_url + "/ProductStock/enable_pallet_print",
                data: {
                    'id': id,
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: "Label Printing Enabled",
                            text: "Pallet Label Printing Enabled",
                            type: "success",
                            showConfirmButton: true
                        }).then((result) => {
                            window.open(locationRedirect, '_blank');
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: "Label Printing Not Enabled",
                            text: "An error occurred while enabling the pallet printing label.",
                            type: "warning",
                            showConfirmButton: true
                        }).then((result) => {
                            location.reload();
                        });
                    }

                }
            });
        });
    });
</script>
</body>

</html>