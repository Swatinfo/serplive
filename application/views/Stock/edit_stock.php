<div class="content-wrapper">
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Edit In Stock Management
        </h1>
    </section>
    <section class="content">
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <?php
                // echo "<pre>" . print_r($stockInfo, true) . "</pre>";
                $stockInfoMain = $stockInfo[0];
                $selected_locations = explode(',', $stockInfoMain->selected_locations);

                ?>
                <form id="edit_stock_form" class="card p-3">
                    <div class="form-group">
                        <input type="text" name="stock_master_id" id="stock_master_id" class="form-control hidden" value="<?php echo $stockInfoMain->id; ?>" readonly>

                        <label for="transaction_date">Stock In Date</label>
                        <input type="text" name="transaction_date" id="transaction_date" class="form-control" value="<?php echo date('d-M-Y', strtotime($stockInfoMain->transaction_date)); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="stock_reference_no">Ref No.<span style="color:#bd2121;">(Tentative, May change upon save.)</span></label>
                        <input type="text" name="stock_reference_no" id="stock_reference_no" class="form-control" value="<?php echo $stockInfoMain->stock_reference_no; ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="status_id">Status</label>
                        <select name="status_id" id="status_id" class="form-control status_id " readonly disabled>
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
                        <select name="product_id" id="product_id" class="form-control select2">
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
                        <input type="text" name="batch_no" id="batch_no" class="form-control" value="<?php echo $stockInfoMain->batch_no; ?>">
                    </div>





                    <div class="form-group">
                        <label for="actual_expiry">Expiry Date On Pack</label>
                        <input type="text" name="actual_expiry" id="actual_expiry" class="form-control " placeholder="07/2024 Jul-2024" value="<?php echo $stockInfoMain->actual_expiry; ?>">
                    </div>
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date</label>
                        <input type="text" name="expiry_date" id="expiry_date" class="form-control datepicker" value="<?php echo date('d-M-Y', strtotime($stockInfoMain->expiry_date)); ?>">
                    </div>

                    <div class="form-group">
                        <label for="pack_size">Pack Size</label>
                        <input type="number" name="pack_size" id="pack_size" class="form-control" value="<?php echo $stockInfoMain->pack_size; ?>">
                    </div>

                    <div class="form-group">
                        <label for="no_of_boxes">Number of Boxes</label>
                        <input type="number" id="no_of_boxes" name="no_of_boxes" class="form-control" value="<?php echo $stockInfoMain->no_of_boxes; ?>">
                    </div>

                    <div class="form-group">
                        <label for="no_unit_per_box">No of Unit/Box</label>
                        <input type="number" id="no_unit_per_box" name="no_unit_per_box" class="form-control" value="<?php echo $stockInfoMain->no_unit_per_box; ?>">
                    </div>

                    <div class="form-group">
                        <label for="boxes_per_pallet">Boxes per Pallet</label>
                        <input type="number" id="boxes_per_pallet" name="boxes_per_pallet" class="form-control" value="<?php echo $stockInfoMain->boxes_per_pallet; ?>">
                    </div>

                    <div class="form-group">
                        <label for="total_units">Total Units:</label>
                        <input type="number" id="total_units" name="total_units" class="form-control" readonly value="<?php echo $stockInfoMain->total_units; ?>">
                        <!-- <span id="total_units" class="form-control bg-light">0</span> -->
                    </div>

                    <div class="form-group">
                        <label>Total Pallets:</label>
                        <!-- <span id="total_pallets" class="form-control bg-light">0</span> -->
                        <input type="number" id="total_pallets" name="total_pallets" class="form-control" readonly value="<?php echo $stockInfoMain->total_pallets; ?>">
                    </div>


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


                            <button type="button" class="btn btn-default btn-sm btn-toggle-all" id="toggleAllBtn">
                                <span class="glyphicon glyphicon-check"></span> Select All
                            </button>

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
                                                    <input type="checkbox" class="location-checkbox" name="locations[]" value="<?= $location->id ?>" <?= $checked ?>> <?= ($locationKey + 1) . " - " . $location->name ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <button type="button" class="btn btn-default btn-sm btn-toggle-all" id="toggleAllBtn1">
                                <span class="glyphicon glyphicon-check"></span> Select All
                            </button>
                            <!-- <p class="help-block">You can select maximum <span class="max-locations-display">3</span> locations.</p> -->
                        </div>
                    </div>
                    <div id="validation-message" class="alert alert-danger" style="display: none;"></div>



                    <div class="form-group">
                        <label>Additional Note:</label>
                        <textarea name="add_note" id="add_note" class="add_note form-control"><?php echo $stockInfoMain->add_note; ?></textarea>
                    </div>


                    <div class="form-group">
                        <label>Reason:</label>
                        <textarea name="edit_reason" id="edit_reason" class="edit_reason form-control"></textarea>
                    </div>


                    <!-- <button type="submit" class="btn btn-primary">Add Stock</button> -->
                    <a href="<?php echo site_url(); ?>/ProductStock" class="btn btn-primary">Back</a>

                    <button class="btn btn-success" type="button" class="update_stock" id="update_stock">Submit</button>

                </form>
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

        let allSelected = false;
        $(document).on('click', '#toggleAllBtn, #toggleAllBtn1', function(event) {
            // $('#toggleAllBtn').click(function() {
            allSelected = !allSelected;
            $('.location-checkbox').prop('checked', allSelected);

            $('#toggleAllBtn').html(allSelected ?
                '<span class="glyphicon glyphicon-unchecked"></span> Deselect All' :
                '<span class="glyphicon glyphicon-check"></span> Select All');

            $('#toggleAllBtn1').html(allSelected ?
                '<span class="glyphicon glyphicon-unchecked"></span> Deselect All' :
                '<span class="glyphicon glyphicon-check"></span> Select All');

            // reset old locations
            $('input[name="old_locations[]"]').each(function() {

                console.log("value..." + $(this).val());
                $('input[name="locations[]"][value="' + $(this).val() + '"]').prop('checked', true);
                $('input[name="locations[]"][value="' + $(this).val() + '"]:first').prop('checked', true);
            });

            // After toggling, validate the checkboxes
            validateCheckboxCount();
            updateSelectedCount();
        });
        $('.location-checkbox').on('change', function() {
            // validateCheckboxCount();
            updateSelectedCount();
        });

        // Add event listener to total_pallets field
        $('#total_pallets').on('change', function() {
            // validateCheckboxCount();
            updateMaxLocationsDisplay();
        });

        // Function to update the selected count badge
        function updateSelectedCount() {
            const count = $('.location-checkbox:checked').length;
            const totalLocations = $('.location-checkbox').length;
            $('.location-count').text(count + "/" + totalLocations);
        }

        // Function to update max locations display
        function updateMaxLocationsDisplay() {
            const maxAllowed = parseInt($('#total_pallets').val()) || 1;
            $('.max-locations-display').text(maxAllowed);
        }

        // Function to validate the number of checked checkboxes
        function validateCheckboxCount() {
            const maxAllowed = parseInt($('#total_pallets').val()) || 1; // Default to 3 if not set
            const checkedCount = $('.location-checkbox:checked').length;
            const isValid = checkedCount == maxAllowed;
            console.log("is valid..." + isValid);
            // Update validation message
            if (!isValid) {
                showValidationMessage('You can select maximum ' + maxAllowed + ' locations. You have selected ' + checkedCount + '.', 'danger');
            } else {
                hideValidationMessage();
            }

            return isValid;
        }
        // Function to show validation message
        function showValidationMessage(message, type) {
            $('#validation-message')
                .removeClass('alert-danger alert-warning alert-success')
                .addClass('alert-' + (type || 'danger'))
                .html(message)
                .show();
        }

        // Function to hide validation message
        function hideValidationMessage() {
            $('#validation-message').hide();
        }

        $('#expiry_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            // startDate: start,
            todayHighlight: true
        })


        // Initialize Select2
        $('.select2').select2();

        $("select").on("select2:close", function(e) {
            $(this).valid();
        });


        /* $('#transaction_date').val("<?php echo date('d-M-Y'); ?>");
         $('#product_id').val(1).trigger('change');
         $('#expiry_date').val("<?php echo date('d-M-Y', strtotime('2025-12-31')); ?>");
         $('#batch_no').val("abcd");
         $('#pack_size').val("15");
         $('#no_of_boxes').val("5000");
         $('#no_unit_per_box').val("500");
         $('#boxes_per_pallet').val("1000");
         calculateTotals();

         $("#locations").val(["1", "2", "3"]).trigger("change");*/


        // Calculate total quantity and pallets dynamically
        function calculateTotals() {
            const boxCount = parseInt($('#no_of_boxes').val()) || 0;
            const qtyPerBox = parseInt($('#no_unit_per_box').val()) || 0;
            const boxesPerPallet = parseInt($('#boxes_per_pallet').val()) || 1;

            const totalQuantity = boxCount * qtyPerBox;
            const totalPallets = Math.ceil(boxCount / boxesPerPallet);

            $('#total_units').val(totalQuantity);
            $('#total_pallets').val(totalPallets);


            $('#boxes_per_pallet').attr({
                "max": $('#no_of_boxes').val()
            });


        }

        $('#no_of_boxes, #no_unit_per_box, #boxes_per_pallet').on('input', calculateTotals);
        jQuery.validator.addMethod("locationCount", function(value, element) {


            const maxAllowed = parseInt($('#total_pallets').val()) || 1; // Default to 3 if not set
            const checkedCount = $('.location-checkbox:checked').length;
            const isValid = checkedCount == maxAllowed;
            console.log("is valid..." + isValid);
            // Update validation message
            if (!isValid) {
                showValidationMessage('You can select maximum ' + maxAllowed + ' locations. You have selected ' + checkedCount + '.', 'danger');
            } else {
                hideValidationMessage();
            }

            return (checkedCount == $('#total_pallets').val())
            //            return (totalPalletSelected.length == $('#total_pallets').val())

        }, "");


        $('#edit_stock_form').validate({

            rules: {
                transaction_date: {
                    required: true
                },
                status_id: {
                    required: true
                },
                product_id: {
                    required: true
                },
                batch_no: {
                    required: true
                },
                pack_size: {
                    required: true
                },

                actual_expiry: {
                    required: true
                },

                expiry_date: {
                    required: true
                },
                no_of_boxes: {
                    required: true
                },
                no_unit_per_box: {
                    required: true
                },
                boxes_per_pallet: {
                    required: true,

                    // max: $('#no_of_boxes').val()
                },
                total_units: {
                    required: true
                },
                total_pallets: {
                    required: true
                },
                'locations[]': {
                    required: true,
                    locationCount: true,
                },
                edit_reason: {
                    required: true
                },
            },
            messages: {
                transaction_date: {
                    required: "Transaction date is required"
                },
                status_id: {
                    required: "Please select status"
                },
                product_id: {
                    required: "Please select client product"
                },
                batch_no: {
                    required: "Batch no is required"
                },
                pack_size: {
                    required: "Pack size is required"
                },
                actual_expiry: {
                    required: "Expiry nate is required"
                },
                expiry_date: {
                    required: "Expiry nate is required"
                },
                no_of_boxes: {
                    required: "Box count is required"
                },
                no_unit_per_box: {
                    required: "Qty per box is required"
                },
                boxes_per_pallet: {
                    required: "Boxes per pallet is required"
                },
                total_units: {
                    required: "Total qty is required"
                },
                total_pallets: {
                    required: "Total pallet is required"
                },
                'locations[]': {
                    required: "Please select Location",
                    locationCount: "Please selected proper locations."
                },
                edit_reason: {
                    required: "Please provide reason"
                },

            },
            highlight: function(element) {
                /*var elem = $(element);
                if (elem.hasClass("select2-hidden-accessible")) {
                    $("#select2-" + elem.attr("id") + "-container").parent().addClass('has-error');
                } else {*/

                $(element).closest('div').addClass('has-error');
                /*}*/
            },
            unhighlight: function(element) {
                var elem = $(element);
                /*if (elem.hasClass("select2-hidden-accessible")) {
                    $("#select2-" + elem.attr("id") + "-container").parent().removeClass('has-error');
                } else {*/
                $(element).closest('div').removeClass('has-error');
                /*}*/

            },
            errorElement: 'span',
            errorClass: 'has-error',
            errorPlacement: function(error, element) {
                if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else {
                    /* var elem = $(element);
                     if (elem.hasClass("select2-hidden-accessible")) {
                         element = $("#select2-" + elem.attr("id") + "-container").parent();
                         error.insertAfter(element);
                     } else {*/
                    error.insertAfter(element);
                    /*}*/
                }
            }
        });
        // $('#boxes_per_pallet').rules("add", {
        //     max: $('#no_of_boxes').val()
        // });
        $("#update_stock").click(function(e) {
            e.preventDefault();
            if ($("#edit_stock_form").valid()) {
                if(!validateCheckboxCount()){
                    e.preventDefault();
                    return false;
                }
                
                $('input, select').prop('disabled', false);
                $('input, select').removeAttr('readonly');
                // return false;

                $("#update_stock").attr('disabled', 'disabled');
                var formData;
                formData = $('#edit_stock_form').serialize();
                $.ajax({
                    type: 'POST',
                    data: formData,
                    dataType: 'JSON',
                    url: site_url + "/ProductStock/update_in_stock",


                    success: function(response) {
                        // alert(response.success || response.error);
                        $("#update_stock").removeAttr('disabled');
                        if (response.success) {

                            Swal.fire({
                                title: "Stock Updated",
                                text: "Stock inward updated successfully",
                                type: "success",
                                showCancelButton: false,
                                confirmButtonColor: "#DD6B55",
                                confirmButtonText: "Ok!",
                                closeOnConfirm: false
                            }).then((result) => {
                                window.location = site_url + '/ProductStock';
                            });



                        }
                    },
                    error: function() {
                        $("#update_stock").removeAttr('disabled');
                        alert('An error occurred while updating the stock.');
                    }
                });
            } else {
                return false;
            }
        });

    });
</script>
</body>

</html>