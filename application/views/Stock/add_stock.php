<div class="content-wrapper">
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Add In Stock Management
        </h1>
    </section>
    <section class="content">
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="add_stock_form" class="card p-3">
                    <div class="form-group">
                        <label for="transaction_date">Stock In Date</label>
                        <input type="text" name="transaction_date" id="transaction_date" class="form-control" value="<?php echo date('d-M-Y'); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="stock_reference_no">Ref No.<span style="color:#bd2121;">(Tentative, May change upon save.)</span></label>
                        <input type="text" name="stock_reference_no" id="stock_reference_no" class="form-control" value="<?php echo $ref_no; ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="status_id">Status</label>
                        <select name="status_id" id="status_id" class="form-control status_id readonly" readonly="readonly">
                            <option value="">Select Status</option>
                            <?php foreach ($status as $status_record) {
                                if ($status_record->name == "Hold") {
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
                                // if ($cp->id == $t->client_product_id) {
                                //     $selected = ' selected';
                                // } else {
                                //     $selected = '';
                                // }
                                echo '<option value=' . $cp->id . '>' . $cp->client_code . "-" . $cp->product_code . "-" . $cp->name . ' ' . $cp->strength . $cp->short_name . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="batch_no">Batch No</label>
                        <input type="text" name="batch_no" id="batch_no" class="form-control">
                    </div>



                    <div class="form-group">
                        <label for="actual_expiry">Expiry Date On Pack</label>
                        <input type="text" name="actual_expiry" id="actual_expiry" class="form-control " placeholder="07/2024 Jul-2024">
                    </div>


                    <div class="form-group">
                        <label for="expiry_date">Expiry Date</label>
                        <input type="text" name="expiry_date" id="expiry_date" class="form-control datepicker" value="">
                    </div>

                    <div class="form-group">
                        <label for="pack_size">Pack Size</label>
                        <input type="number" name="pack_size" id="pack_size" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="no_of_boxes">Number of Boxes</label>
                        <input type="number" id="no_of_boxes" name="no_of_boxes" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="no_unit_per_box">No of Unit/Box</label>
                        <input type="number" id="no_unit_per_box" name="no_unit_per_box" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="boxes_per_pallet">Boxes per Pallet</label>
                        <input type="number" id="boxes_per_pallet" name="boxes_per_pallet" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="total_units">Total Units:</label>
                        <input type="number" id="total_units" name="total_units" class="form-control" readonly>
                        <!-- <span id="total_units" class="form-control bg-light">0</span> -->
                    </div>

                    <div class="form-group">
                        <label>Total Pallets:</label>
                        <!-- <span id="total_pallets" class="form-control bg-light">0</span> -->
                        <input type="number" id="total_pallets" name="total_pallets" class="form-control" readonly>
                    </div>

                    <!-- Checkbox group -->

                    <div class="form-group">

                        <div class="panel panel-default">
                            <div class="panel-heading" id="locations-toggle" style="cursor: pointer;">
                                <h4 class="panel-title">
                                    <span class="glyphicon glyphicon-plus"></span> Select Locations
                                    <span class="pull-right">
                                        <span class="badge location-count"><?php echo  " 0 / " . count($locations); ?></span> selected
                                    </span>
                                </h4>
                            </div>
                            <div class="panel-body" id="locations-container" style="display: none;">


                                <button type="button" class="btn btn-default btn-sm btn-toggle-all" id="toggleAllBtn">
                                    <span class="glyphicon glyphicon-check"></span> Select All
                                </button>

                                <div class="checkbox-list">
                                    <div class="row">
                                        <?php foreach ($locations as $locationKey => $location): ?>
                                            <div class="col-sm-12 col-xs-12 col-md-3 col-lg-3 col-xl-3">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" class="location-checkbox" name="locations[]" value="<?= $location->id ?>"> <?= ($locationKey + 1) . " - " . $location->name ?>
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
                    </div>
                    <div id="validation-message" class="alert alert-danger" style="display: none;"></div>


                    <!-- <div class="form-group">
                        <label for="locations">Locations</label>
                        <select name="locations[]" id="locations" class="form-control select2 locations" multiple minimum="0" maximum="0">
                            <?php foreach ($locations as $location): ?>
                                <option value="<?= $location->id ?>"><?= $location->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div> -->

                    <div class="form-group">
                        <label>Additional Note:</label>
                        <textarea name="add_note" id="add_note" class="add_note form-control"></textarea>
                    </div>

                    <!-- <button type="submit" class="btn btn-primary">Add Stock</button> -->
                    <a href="<?php echo site_url(); ?>/ProductStock" class="btn btn-primary">Back</a>

                    <button class="btn btn-success" type="button" class="add_stock" id="add_stock">Submit</button>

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
            console.log("is valid.." + isValid);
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

        <?php if ($this->session->userdata('id') == 1) { ?>
            $('#transaction_date').datepicker({
                autoclose: true,
                format: "d-M-yyyy",
                // startDate: start,
                todayHighlight: true
            });
        <?php } ?>

        $('#expiry_date').datepicker({
            autoclose: true,
            format: "d-M-yyyy",
            // startDate: start,
            todayHighlight: true
        })


        // Initialize Select2
        $('.select2').select2();

        $("select").on("select2:close", function(e) {
            $(this).valid();
        });


        /*$('#transaction_date').val("<?php echo date('d-M-Y'); ?>");
        $('#product_id').val(1).trigger('change');
        $('#expiry_date').val("<?php echo date('d-M-Y', strtotime('2025-12-31')); ?>");
        $('#batch_no').val("abcd");
        $('#pack_size').val("12");
        $('#no_of_boxes').val("5000");
        $('#no_unit_per_box').val("500");
        $('#boxes_per_pallet').val("1000");*/

        calculateTotals();

        // $("#locations").val(["1", "2", "3"]).trigger("change");


        // Calculate total quantity and pallets dynamically
        function calculateTotals() {
            const boxCount = parseInt($('#no_of_boxes').val()) || 0;
            const qtyPerBox = parseInt($('#no_unit_per_box').val()) || 0;
            const boxesPerPallet = parseInt($('#boxes_per_pallet').val()) || 1;

            const totalQuantity = boxCount * qtyPerBox;
            const totalPallets = Math.ceil(boxCount / boxesPerPallet);

            $('#total_units').val(totalQuantity);
            $('#total_pallets').val(totalPallets);

            $('#locations').attr("minimum", $('#total_pallets').val());
            $('#locations').attr("maximum", $('#total_pallets').val());


            $('#boxes_per_pallet').attr({
                "max": $('#no_of_boxes').val()
            });

            let $selLocations = $("#locations");
            let count = $('#totalPallets').val();
            $selLocations.on("select2:selecting", function(e) {
                if ($(this).val() && $(this).val().length >= parseInt(count)) {
                    e.preventDefault();
                }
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
        }, "Please select {0} locations");


        $('#add_stock_form').validate({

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
                    required: "Please Select Location",
                    locationCount: "Please selected proper locations."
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
        /*$('#boxes_per_pallet').rules("add", {
            max: $('#no_of_boxes').val()
        });*/
        $("#add_stock").click(function() {
            if ($("#add_stock_form").valid()) {
                if (!validateCheckboxCount()) {
                    e.preventDefault();
                    return false;
                }
                $("#add_stock").attr('disabled', 'disabled');
                var formData;
                formData = $('#add_stock_form').serialize();
                $.ajax({
                    type: 'POST',
                    data: formData,
                    dataType: 'JSON',
                    url: site_url + "/ProductStock/add_in_stock",


                    success: function(response) {
                        // alert(response.success || response.error);
                        $("#add_stock").removeAttr('disabled');
                        if (response.success) {

                            Swal.fire({
                                title: "Stock Added",
                                text: "Stock inward saved successfully",
                                icon: "success",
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
                        $("#add_stock").removeAttr('disabled');
                        alert('An error occurred while adding the stock.');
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