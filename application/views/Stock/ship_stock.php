<div class="content-wrapper">
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Ship Stock
        </h1>
    </section>
    <section class="content">
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <?php
                // echo "<pre>" . print_r($locations, true) . "</pre>";
                $stockInfoMain = $stockInfo[0];
                $selected_locations = explode(',', $stockInfoMain->selected_locations);

                ?>
                <form id="ship_stock_form" class="card p-3">
                    <div class="col-12">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="transaction_date">Stock In Date</label>

                                <input type="text" name="transaction_date" id="transaction_date" class="form-control" value="<?php echo date('d-M-Y', strtotime($stockInfoMain->transaction_date)); ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="stock_reference_no">Ref No.<span style="color:#bd2121;">(Tentative, May change upon save.)</span></label>
                                <input type="text" name="stock_reference_no" id="stock_reference_no" class="form-control" value="<?php echo $stockInfoMain->stock_reference_no; ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="col-md-6 col-sm-6">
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
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="product_id">Product</label>
                                <select name="product_id" id="product_id" class="form-control select2" readonly="readonly" disabled>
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
                        </div>
                    </div>
                    <br clear="all" />

                    <div class="col-12">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="batch_no">Batch No</label>
                                <input type="text" name="batch_no" id="batch_no" class="form-control" value="<?php echo $stockInfoMain->batch_no; ?>" readonly="readonly">
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="pack_size">Pack Size</label>
                                <input type="number" name="pack_size" id="pack_size" class="form-control" value="<?php echo $stockInfoMain->pack_size; ?>" readonly="readonly">
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="actual_expiry">Expiry Date On Pack</label>
                                <input type="text" name="actual_expiry" id="actual_expiry" class="form-control " placeholder="07/2024 Jul-2024" value="<?php echo $stockInfoMain->actual_expiry; ?>" readonly="readonly">
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="expiry_date">Expiry Date</label>
                                <input type="text" name="expiry_date" id="expiry_date" class="form-control datepicker" value="<?php echo date('d-M-Y', strtotime($stockInfoMain->expiry_date)); ?>" readonly="readonly">
                            </div>
                        </div>
                    </div>





                    <div class="col-12">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="no_of_boxes">Number of Boxes</label>
                                <input type="number" id="no_of_boxes" name="no_of_boxes" class="form-control" value="<?php echo $stockInfoMain->no_of_boxes; ?>" readonly="readonly">
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="no_unit_per_box">No of Unit/Box</label>
                                <input type="number" id="no_unit_per_box" name="no_unit_per_box" class="form-control" value="<?php echo $stockInfoMain->no_unit_per_box; ?>" readonly="readonly">
                            </div>
                        </div>
                    </div>


                    <div class="col-12">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="boxes_per_pallet">Boxes per Pallet</label>
                                <input type="number" id="boxes_per_pallet" name="boxes_per_pallet" class="form-control" value="<?php echo $stockInfoMain->boxes_per_pallet; ?>" readonly="readonly">
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="total_units">Total Units:</label>
                                <input type="number" id="total_units" name="total_units" class="form-control" readonly value="<?php echo $stockInfoMain->total_units; ?>" max="<?php echo $stockInfoMain->total_units; ?>" readonly="readonly">
                            </div>
                        </div>
                    </div>


                    <div class="col-12">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>Total Pallets:</label>
                                <!-- <span id="total_pallets" class="form-control bg-light">0</span> -->
                                <input type="number" id="total_pallets" name="total_pallets" class="form-control" readonly value="<?php echo $stockInfoMain->total_pallets; ?>" readonly="readonly">
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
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
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="col-md-12 col-sm-12">
                            <div class="form-group">
                                <label>Additional Note:</label>
                                <textarea name="add_note" readonly="readonly" id="add_note" class="add_note form-control" readonly="readonly"><?php echo $stockInfoMain->add_note; ?></textarea>
                            </div>
                        </div>
                    </div>

                    <hr style="width: 100%;border-top:2px solid gray;" />

                    <div class="col-12">
                        <div class="col-md-12 col-sm-12">
                            <div class="form-group">
                                <input type="hidden" id="stock_id" name="stock_id" value="<?php echo $stockInfoMain->id; ?>" />
                                <label for="stock_out_date">Stock Out Date</label>
                                <input type="text" name="stock_out_date" id="stock_out_date" class="form-control" value="<?php echo date('d-M-Y'); ?>" readonly>
                            </div>
                        </div>

                    </div>


                    <div class="col-12">
                        <div class="col-md-12 col-sm-12">
                            <div class="form-group">
                                <label for="client_vendors">Client Vendor</label>
                                <input type="hidden" id="client_name" name="client_name" value="" />
                                <select id="vendor_id" name="vendor_id" class="form-control vendor_id">
                                    <option value="">Please select client vendor</option>
                                    <?php foreach ($client_vendors as $client_vendor):

                                    ?>
                                        <option value="<?= $client_vendor->id ?>"><?= $client_vendor->name ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">

                                <input type="hidden" id="available_units" name="available_units" class="form-control" value="<?php echo $stockInfoMain->available_quantity; ?>" readonly="readonly">
                                <label for="total_out_units">Total Out Units: Max Avilable(<?php echo $stockInfoMain->available_quantity; ?>))</label>
                                <input type="number" id="total_out_units" name="total_out_units" class="form-control total_out_units" min="<?php echo $stockInfoMain->available_quantity; ?>" max="<?php echo $stockInfoMain->available_quantity; ?>" />
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>Out Note:</label>
                                <textarea name="out_note" id="out_note" class="out_note form-control"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="transport_name">Logistic/Transport Company Name:</label>
                                <input type="text" id="transport_name" name="transport_name" class="form-control transport_name" />
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="transport_contact_info">Logistic/Transport Company Contact:</label>
                                <input type="text" id="transport_contact_info" name="transport_contact_info" class="form-control transport_contact_info" />
                            </div>
                        </div>
                    </div>




                    <br clear="all" />

                    <a href="<?php echo site_url(); ?>/ProductStock" class="btn btn-primary">Back</a>

                    <button class="btn btn-success" type="button" class="ship_stock" id="ship_stock">Submit</button>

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


        <?php if ($this->session->userdata('id') == 1) { ?>
            $('#stock_out_date').datepicker({
                autoclose: true,
                format: "d-M-yyyy",
                // startDate: start,
                todayHighlight: true
            });
        <?php } ?>



        // Initialize Select2
        $('.select2').select2();

        $(document).on("change", "#vendor_id", function() {
            var client_name = $(this).find("option:selected").text();
            $('#client_name').val(client_name);
        });
        $('#ship_stock_form').validate({

            rules: {
                vendor_id: {
                    required: true
                },
                total_out_units: {
                    required: true
                },
                out_note: {
                    required: true
                },
                transport_name: {
                    required: true
                },
                transport_contact_info: {
                    required: true
                },

            },
            messages: {
                vendor_id: {
                    required: "Please select vendor"
                },
                total_out_units: {
                    required: "Please enter no of units"
                },
                out_note: {
                    required: "Please enter ship out note"
                },
                transport_name: {
                    required: "Please enter transport/logistic company name"
                },
                transport_contact_info: {
                    required: "Please enter transport/logistics contact info"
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

        $("#ship_stock").click(function() {
            if ($("#ship_stock_form").valid()) {

                $("#ship_stock").attr('disabled', 'disabled');
                var formData;
                formData = $('#ship_stock_form').serialize();
                $.ajax({
                    type: 'POST',
                    data: formData,
                    dataType: 'JSON',
                    url: site_url + "/ProductStock/add_ship_stock",
                    success: function(response) {
                        // alert(response.success || response.error);
                        $("#ship_stock").removeAttr('disabled');
                        if (response.success) {

                            Swal.fire({
                                title: "Stock Added",
                                text: "Stock shipped successfully",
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
                        $("#ship_stock").removeAttr('disabled');
                        alert('An error occurred while shipping the stock.');
                    }
                });

            } else {
                return false;
            }
        })
    });
</script>
</body>

</html>