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

                    <div class="form-group">
                        <label for="locations">Locations</label>
                        <?php foreach ($locations as $location):
                            $selected = "";
                            if (in_array($location->id, $selected_locations)) { ?>
                                <input type="text" class="form-control hidden" id="old_locations_1" name="old_locations[]" value="<?php echo $location->id; ?>" />
                            <?php } ?>

                        <?php endforeach; ?>
                        <select name="locations[]" id="locations" class="form-control select2 locations" multiple minimum="0" maximum="0">
                            <?php foreach ($locations as $location):
                                $selected = "";
                                if (in_array($location->id, $selected_locations)) {
                                    $selected = " selected ";
                                }

                            ?>
                                <option value="<?= $location->id ?>" <?= $selected ?>><?= $location->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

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
</style>

<script>
    $(document).ready(function() {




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
            var totalPalletSelected = $(element).val();
            console.log(totalPalletSelected)
            // var resultPallets = totalPalletSelected.split(',');
            console.log(totalPalletSelected.length)
            console.log($('#total_pallets').val())
            return (totalPalletSelected.length == $('#total_pallets').val())

        }, "You must select locations which are equals to total pallets");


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
                    required: "Please Select Location",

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
        $("#update_stock").click(function() {
            if ($("#edit_stock_form").valid()) {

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