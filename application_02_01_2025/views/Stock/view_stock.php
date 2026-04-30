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
                // echo "<pre>" . print_r($locations, true) . "</pre>";
                $stockInfoMain = $stockInfo[0];
                $selected_locations = explode(',', $stockInfoMain->selected_locations);

                ?>
                <form id="add_stock_form" class="card p-3">
                    <div class="form-group">
                        <label for="transaction_date">Stock In Date</label>
                        <input type="" name="transaction_date" id="transaction_date" class="form-control" value="<?php echo date('d-M-Y', strtotime($stockInfoMain->transaction_date)); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="stock_reference_no">Ref No.<span style="color:#bd2121;">(Tentative, May change upon save.)</span></label>
                        <input type="" name="stock_reference_no" id="stock_reference_no" class="form-control" value="<?php echo $stockInfoMain->stock_reference_no; ?>" readonly>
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

                    <div class="form-group">
                        <label for="batch_no">Batch No</label>
                        <input type="text" name="batch_no" id="batch_no" class="form-control" value="<?php echo $stockInfoMain->batch_no; ?>" readonly="readonly">
                    </div>


                    <div class="form-group">
                        <label for="actual_expiry">Expiry Date On Label</label>
                        <input type="text" name="actual_expiry" id="actual_expiry" class="form-control " placeholder="07/2024 Jul-2024" value="<?php echo $stockInfoMain->actual_expiry; ?>" readonly="readonly">
                    </div>
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date</label>
                        <input type="" name="expiry_date" id="expiry_date" class="form-control datepicker" value="<?php echo date('d-M-Y', strtotime($stockInfoMain->expiry_date)); ?>" readonly="readonly">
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

                    <!-- <button type="submit" class="btn btn-primary">Add Stock</button> -->
                    <a href="<?php echo site_url(); ?>/ProductStock" class="btn btn-primary">Back</a>

                    <!-- <button class="btn btn-success" type="button" class="add_stock" id="add_stock">Submit</button> -->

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

        // Initialize Select2
        $('.select2').select2();


    });
</script>
</body>

</html>