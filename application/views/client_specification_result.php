<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Enter Result
            <?php
            foreach ($return_data['tests'] as $t) {
                
            }
            $user_id = $this->session->userdata('id');
            ?>

        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <?php
        foreach ($return_data as $data) {
            
        }
        ?>
        <!-- Info boxes -->
        <div class="form-horizontal">
            <form id="add_specification" method="post" accept-charset="utf-8">
                <fieldset>
                    <div style="display:none;"></div>
                    <!--                    <legend>Edit Specification</legend>-->
                    <div class="col-md-7">
                        <!-- Select Basic -->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="product">Select Product</label>
                            <div class="col-md-8">
                                <select id="product" name="product" class="form-control" readonly="readonly">
                                    <?php
                                    foreach ($client_product as $cp) {
                                        if ($cp->id == $return_data['product_id']) {
                                            $selected = " selected";
                                        } else {
                                            $selected = "";
                                        }
                                        echo '<option value=' . $cp->id . $selected . '>' . $cp->product_code . ' - ' . $cp->name . '</option>';
                                    }
                                    ?>
                                </select>
                                <span class="help-block err_msg" style="display: none; color: #a94442;">Product Already Available With this Client</span>
                            </div>
                        </div>
                        <input type="hidden" id="arc_inv_id" value="<?php echo $arc_inv_id; ?>">
                        <input type="hidden" id="specification_id" value="<?php echo $specification_id; ?>">
                        <input type="hidden" id="arc_inv_status" value="<?php echo $arc_inv_data->status_level; ?>">
                        <input type="hidden" id='is_review' value="<?php echo $return_data['is_review']; ?>">
                        <input type="hidden" id='created_by' value="<?php echo $return_data['created_by']; ?>">
                        <input type="hidden" id='user_id' value="<?php echo $this->session->userdata('id'); ?>">
                        <input type="hidden" id='is_confirm' value="<?php echo $return_data['is_confirm']; ?>">
                        <input type="hidden" id='is_edit' value="<?php echo $return_data['is_edit']; ?>">
                        <input type="hidden" id='is_result' value="<?php echo $return_data['is_result']; ?>">
                        <input type="hidden" id='send_for_review' value="<?php echo $return_data['sent_for_review']; ?>">
                        <input type="hidden" id='result_confirmed' value="<?php echo $return_data['result_confirmed']; ?>">
                        <input type="hidden" id='applied_for_result_approval' value="<?php echo $return_data['applied_for_result_approval']; ?>">
                        <input type="hidden" id='analysis_end_date' value="<?php echo $arc_inv_data->analysis_end_date; ?>">
                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="Reference No.">Ref. No</label>
                            <div class="col-md-8">
                                <input readonly="readonly" id="arc_reference_no" name="arc_reference_no" type="text" placeholder="Ref. No" class="form-control input-md" value="<?php echo $arc_inv_data->arc_ref; ?>">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="batch">Batch</label>  
                            <div class="col-md-8">
                                <input readonly="readonly" id="batch" name="batch" type="text" placeholder="Batch No" class="form-control input-md" value="<?php echo $arc_inv_data->batch_no; ?>">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="expiry_date">Expiry Date on pack</label>  
                            <div class="col-md-8">
                                <input readonly="readonly" id="expiry_date" name="expiry_date" type="text" placeholder="Expiry Date" class="form-control input-md" value="<?php echo $arc_inv_data->expiry_date; ?>">

                            </div>
                        </div>


                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="sample_receipt">Sample Receipt</label>  
                            <div class="col-md-8">
                                <input readonly="readonly" id="sample_receipt" name="sample_receipt" type="text" placeholder="Sample Receipt No." class="form-control input-md" value="<?php echo date('d-M-Y', strtotime($arc_inv_data->date)); ?>">

                            </div>
                        </div>
                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="client_specific_reference_no">Client Specific Reference No</label>  
                            <div class="col-md-8">
                                <input id="client_specific_reference_no" value="<?php echo $return_data['client_specific_reference_no']; ?>" name="client_specific_reference_no" type="text" readonly="" placeholder="Client Specific Reference No." class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="client_method_reference_no">Client Method Reference No</label>  
                            <div class="col-md-8">
                                <input id="client_method_reference_no" value="<?php echo $return_data['client_method_reference_no']; ?>" name="client_method_reference_no" type="text" placeholder="Client Method Reference No." class="form-control input-md" readonly="">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="arc_specific_reference_no">Specific Reference No.</label>  
                            <div class="col-md-8">
                                <input id="arc_specific_reference_no" value="<?php echo $return_data['arc_specific_reference_no']; ?>" name="arc_specific_reference_no" type="text" placeholder="Specific Reference No." class="form-control input-md" readonly="">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="arc_method_reference_no">Method Reference No.</label>  
                            <div class="col-md-8">
                                <input id="arc_method_reference_no" value="<?php echo $return_data['arc_method_reference_no']; ?>" name="arc_method_reference_no" type="text" placeholder="Method Reference No." class="form-control input-md" readonly="">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="barcode">
                            <label>Barcode Comes Here</label>
                        </div>
                        <br>
                        <div class="form-group">
                            <label>Client</label>

                            <select id="client" name="client" class="form-control" readonly="readonly">
                                <?php
                                foreach ($clients as $c) {
                                    if ($c->id == $return_data['c_id']) {
                                        $selected = ' selected';
                                    } else {
                                        $selected = '';
                                    }
                                    echo '<option value=' . $c->id . $selected . '>' . $c->client_code . ' - ' . $c->name . '</option>';
                                }
                                ?>
                            </select>
                            <span class="help-block err_msg" style="display: none; color: #a94442;">Client Already Available With this Product</span>
                        </div><br>

                        <div style="background-color: white; font-size: 11px;">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td colspan="2">1.Press the Alt key, and hold it down.</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">2.While the Alt key is pressed, type the sequence of numbers (on the numeric keypad) from the Alt code in the below table.</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">3.Release the Alt key, and the character will appear.</td>
                                    </tr>
                                    <tr>
                                        <td>"Alt + 241" =>&nbsp; &plusmn; Plus-Minus</td>
                                        <td>"Alt + 248" =>&nbsp; &deg; Degree  </td>
                                    </tr>
                                    <tr>
                                        <!--                                        <td colspan="2">"Alt + 175" => &#175; spacing macron - overline</td>-->
                                        <td >"Alt + 175" => &#175; spacing macron - overline</td>
                                        <td >"Alt + 0185" => &sup1;</td>
                                    </tr>
                                    <tr>
                                        <td>"Alt + 253" =>&nbsp; &#178;</td>
                                        <td>"Alt + 179" =>&nbsp; &#179; (windows 10 and above "Alt + 0179" =>&nbsp; &#179;)</td>

                                    </tr>
                                    <tr>
                                        <td>"Alt + 225" =>&nbsp; &#223; Beta </td>
                                        <td>"Alt + 181" => &#181; micro sign</td>
                                    </tr>
                                    <tr>
                                        <td>"&amp;#60;" =>&nbsp; &lt; Less Than </td>
                                        <td>"&amp;#62;" =>&nbsp; &gt; Greater Than </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </fieldset>
            </form>
        </div>
        <?php
        /* foreach ($return_data['tests'] as $t) {

          } */
        ?>

        <br clear = "all" />
        <div class = "col-md-12">
            <!--<button type="button" style="float:right;" id="complete_result" class = "complete_result btn btn-danger" style="margin-left:10px; ">Complete Result</button>-->
            <button type="button" style="float:right;" id="save_result" class = "save_result btn btn-success" style="float:right; margin-right: 10px;">Save Result</button>
            <a href="<?php echo site_url('/testing_tracker'); ?>"><button type="button" style="float:right;margin-right: 10px;" class = "btn btn-info" >Back</button></a>
        </div>
        <br clear="all">
        <div style = "background-color: white; font-size: 11px;" class = "final_method">

            <table class = "table table-bordered">
                <tbody class = "methods_data">
                    <tr>
                        <th style = "width:5%">Order</th>
                        <th style = "width: 20%">Test</th>
                        <th style = "width: 55%">Specification</th>
                        <th style = "width: 20%">Result</th>
                    </tr>
                    <?php
                    $test_cnt = 1;
                    $order_id = 1;
//                    echo "<pre>" . print_r($return_data['tests'], true) . "</pre>";
                    foreach ($return_data['tests'] as $test) {
                        if ($test['specification_master_id'] !== '') {
//                        echo "<pre>".print_r($test,true)."</pre>";
                            ?>
                            <tr class="element_<?php echo $test_cnt; ?>" rowspan='1'>
                                <td>
                                    <?php echo $test['order']; ?>
                                </td>
                                <td>
                                    <?php echo $test['specification_name']; ?>

                                </td>
                                <td>
                                    <table id="<?php echo $test['specification_name']; ?>_desc">
                                        <tbody >
                                            <tr order-id='<?php echo $order_id; ?>'>

                                                <td size="35" style="line-height: 35px;">
                                                    <?php
                                                    echo $test['specification_description'];
                                                    if ($test['specification_input_type'] != "text") {
                                                        echo " (Min. " . $test['minimum_val'] . " - Max. " . $test['maximum_val'] . ")";
                                                    }
                                                    ?>                                                    
                                                </td>

                                            </tr>
                                            <?php
                                            $sub_test_cnt = 1;
                                            foreach ($test['sub_tests'] as $sub_test) {
                                                if ($sub_test['child_specification_master_id'] !== '') {
                                                    ?>
                                                    <tr order-id='<?php echo $sub_test_cnt; ?>'>

                                                        <td size="35" style="line-height: 35px;">

                                                            <?php
                                                            echo $sub_test['specification_description'];
                                                            if ($sub_test['specification_input_type'] != "text") {
                                                                echo " (Min. " . $sub_test['minimum_val'] . " - Max. " . $sub_test['maximum_val'] . ")";
                                                            }
                                                            ?>

                                                            <input type="hidden" id="last_sub_order_id" value="<?php echo $sub_test_cnt; ?>">
                                                        </td>


                                                    </tr>
                                                    <?php
                                                    $sub_test_cnt++;
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </td>
                                <td>
                                    <table id="<?php echo $test['specification_name']; ?>_res" class="">
                                        <tbody>
                                            <tr order-id='<?php echo $test_cnt; ?>'>
                                                <td>
                                                    <input type="hidden" name="specification_master_id" id="specification_master_id" value="<?php echo $test['specification_master_id']; ?>">                                                    
                                                </td>
                                                <td>
                                                    <input type="text" size="20" class="master_result inputtext" name="<?php echo $test['specification_name']; ?>-res" id="master_result_<?php echo $test['specification_master_id']; ?>" placeholder="Enter Result Here..." value="<?php echo $test['result']; ?>">
                                                    <input readonly="" type="hidden" size="10" class="master_min_value" name="<?php echo $test['specification_name']; ?>-min" id="<?php echo $test['specification_name']; ?>-min" value="<?php echo $test['minimum_val'] ?>">
                                                    <input readonly="" type="hidden" size="10" class="master_max_value" name="<?php echo $test['specification_name']; ?>-max" id="<?php echo $test['specification_name']; ?>-max" value="<?php echo $test['maximum_val'] ?>">
                                                    <input type="hidden" size="10" class="master_status" id="master_status_<?php echo $test['specification_master_id']; ?>" name="<?php echo $test['specification_name']; ?>-status" placeholder="Pass OR Fail" value="<?php echo $test['status']; ?>">    
                                                    <input type="hidden" size="10" class="master_input_type" id="master_input_type<?php echo $test['specification_master_id']; ?>" name="<?php echo $test['specification_name']; ?>-master_input_type" placeholder="Pass OR Fail" value="<?php echo $test['specification_input_type']; ?>">    

                                                </td>
                                                <td><label style="width:110px;margin-left: 10px;margin-top: 10px;font-weight: 400;" name="<?php echo $test['specification_name']; ?>-unit" id="<?php echo $test['specification_name']; ?>-unit"><?php echo $test['specification_unit'] ?></label></td>
                                                <td class="result_colors">
                                                    <?php
                                                    if ($test['status'] == "pass") {
                                                        echo '<i class="fa fa-square text-success"></i>';
                                                    } else {
                                                        echo '<i class="fa fa-square text-danger"></i>';
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php
                                            $sub_test_res_cnt = 1;
                                            foreach ($test['sub_tests'] as $sub_test) {
//                                                print_r($sub_test);
                                                if ($sub_test['child_specification_master_id'] !== '') {
                                                    ?>
                                                    <tr sub-order-id='<?php echo $sub_test_res_cnt; ?>' class="sub_order sub_order-<?php echo $sub_test_res_cnt; ?>" id="sub_order">
                                                        <td><input type="hidden" name="specification_child_id" id="specification_child_id" value="<?php echo $sub_test['child_specification_master_id']; ?>"></td>
                                                        <td>
                                                            <input type="text" size="20" class="child_result inputtext" id="child_result_<?php echo $sub_test['child_specification_master_id']; ?>" name="<?php echo $sub_test['specification_name']; ?>-res" placeholder="Enter Result Here..." value="<?php echo $sub_test['result']; ?>">
                                                            <input readonly="readonly" type="hidden" size="10" class="child_min_value" name="<?php echo $sub_test['specification_name']; ?>-min" id="<?php echo $sub_test['specification_name']; ?>-min" value="<?php echo $sub_test['minimum_val'] ?>">
                                                            <input readonly="readonly" type="hidden" size="10" class="child_max_value" name="<?php echo $sub_test['specification_name']; ?>-max" id="<?php echo $sub_test['specification_name']; ?>-max" value="<?php echo $sub_test['maximum_val'] ?>">
                                                            <input type="hidden" size="10" class="child_status" id="child_status_<?php echo $sub_test['child_specification_master_id']; ?>" name="<?php echo $sub_test['specification_name']; ?>-status" placeholder="Pass OR Fail" value="<?php echo $sub_test['status']; ?>">
                                                            <input type="hidden" size="10" class="child_input_type" id="child_input_type<?php echo $sub_test['child_specification_master_id']; ?>" name="<?php echo $sub_test['specification_name']; ?>-child_input_type" placeholder="Pass OR Fail" value="<?php echo $sub_test['specification_input_type']; ?>">    

                                                        </td>
                                                        <td><label style="width:110px;margin-left: 10px;margin-top: 10px;font-weight: 400;" name="<?php echo $sub_test['specification_name']; ?>-unit" id="<?php echo $sub_test['specification_name']; ?>-unit"><?php echo $sub_test['specification_unit'] ?></label></td>
                                                        <td class="result_colors">
                                                            <?php
                                                            if ($sub_test['status'] == "pass") {
                                                                echo '<i class="fa fa-square text-success"></i>';
                                                            } else {
                                                                echo '<i class="fa fa-square text-danger"></i>';
                                                            }
                                                            ?>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                    $sub_test_res_cnt++;
                                                }
                                            }
                                            ?>
                                            </tr>
                                        <input type="hidden" name="element_sub_order" id="element_sub_order" value="<?php echo $sub_test_cnt; ?>" />
                        </tbody>
                    </table>
                    </td>
                    <?php
                    $test_cnt++;
                }
            }
            ?>
            </tbody>
            </table>
        </div>
        <div class="input textarea required col-md-12">
            <label for="Comment">Comment</label>
            <textarea name="comment" class="form-control" rows="7" style="width: 100%" id="comment"><?php echo $t['comment']; ?></textarea><br>
        </div>
        <div class="review col-md-12"></div>
        <?php
        /* foreach ($return_data['tests'] as $t) {

          }
          $user_id = $this->session->userdata('id'); */
        ?>
        <br clear="all"><br clear="all">
        <input type="button" id="history" data-toggle="collapse" data-target="#review_history" class="btn btn-primary btn-lg history" style="float:right;margin-right:10px;" value="History">
        <?php if ($t['sent_for_review'] === '0' && $t['applied_for_result_approval'] === '0') { ?>

            <?php //if ($arc_inv_data->status_level == "Completed") { ?>
            <?php if ($arc_inv_data->status_level == "Ongoing" && ($arc_inv_data->analysis_end_date != "0000-00-00" && $arc_inv_data->analysis_end_date != "")) { ?>
                <input type="button" id="send_review" class="btn btn-success btn-lg send_review" style="float:right;margin-right:10px;" value="Send For Review">
            <?php } ?>
            <?php
        }
        if ($t['sent_for_review'] === '1' && $t['created_by'] !== $user_id && $this->session->userdata('group_name') !== 'QA') {
            ?>

            <input type="button" id="confirm_review" class="btn btn-success btn-lg confirm_review" style="float:right;margin-right:10px;" value="Send For Approval">
        <?php } ?>
        <br clear="all">
        <br clear="all">
        <div class="col-md-12">

            <textarea hidden="" rows ="7" readonly=""  style="width:100%" id="review_history" name="review_history"></textarea>
        </div>
        <br clear="all" />
    </section><!-- /.content -->
</div>
<style>
    #codeigniter_profiler{
        z-index: 111111111111111;
        position: absolute;
        bottom: 0;
    }
</style>
<script type="text/javascript">
    function between(x, min, max) {
        x = parseFloat(x);
        min = parseFloat(min);
        max = parseFloat(max);
//        alert(min);
//        alert(max);
        if (x >= min && x <= max) {
            return true;
        } else {
            return false;
        }
    }
    var countDecimals = function (value) {
        if (Math.floor(value) === value) {

            return 0;
        }
        if (value.indexOf('.') > -1) {

            return value.toString().split(".")[1].length || 0;
        } else {

            return 0;
        }
    }
    $(document).ready(function ()
    {
//        $(document).on('keydown', '.master_result', function (txt, e) {
//            e = e || window.event;
//            if (e.keyCode == '38') {
//                $(this).closest('.inputtext').next('.inputtext').focus();
//            } else if (e.keyCode == '40') {
//                $(this).closest('.inputtext').next('.inputtext').focus();
//            }
//
//        });
//        $(document).on('keydown', '.child_result', function (txt, e) {
//            e = e || window.event;
//
//            if (e.keyCode == '38') {
//                $(this).closest('.inputtext').next('.inputtext').focus();
//            } else if (e.keyCode == '40') {
//                $(this).closest('.inputtext').next('.inputtext').focus();
//                ]8
//
//            }
//        });

        $(document).on('keydown', '.inputtext', function (txt, e) {
            e = e || window.event;
            if (e.keyCode == '38') {
                $(this).next('.inputtext').trigger('click');

                return false;
            } else if (e.keyCode == '40') {

//                $(this).nextAll('.inputtext').first().focus();
//                $(this).parent('tr').next().find('.inputtext').focus();
                return false;
            }


        });
//        $('.inputtext').keydown(function (ev) {
//            ev || (ev = window.event);
//            var code = (ev.keyCode ? ev.keyCode : (ev.charCode ? ev.charCode : ev.which));
//
//            if (code == 40) {
//                return 9;
//            }
//        });

        $(document).on('keyup', '.master_result', function (txt, event) {
            master_result = $(this).val();
            /*if (master_result.match(/^[0-9].+$/)) {
             master_result = "+" + master_result;
             } */


            master_input_type = $(this).closest('tr').find('.master_input_type').val();  //can be text,range,both,rangenm
            max_value = $(this).closest('tr').find('.master_max_value').val();
            min_value = $(this).closest('tr').find('.master_min_value').val();

            if (master_input_type == "range") {

//                var res_val = parseFloat(($(this).val().replace(/[^\d.]/g, ''));

                $(this).val($(this).val().replace(/[^\d.]/g, ''));


                max_decimal_ponts = countDecimals(max_value);
                current_decimals = countDecimals($(this).val());
                if (max_decimal_ponts == 0) {
                    max_decimal_ponts = 2;
                }
                if (current_decimals > max_decimal_ponts) {
                    swal({
                        title: "Warning",
                        text: 'Something worng with the result please check once.',
                        type: "warning"
                    });

                }


                if (master_result.match(/^[-+]?[0-9]*\.?[0-9]+$/)) {

                    if (between(master_result, min_value, max_value)) {
                        $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-success"></i>');
                        $(this).closest('tr').find('.master_status').val("pass");
                    } else {
                        $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-danger"></i>');
                        $(this).closest('tr').find('.master_status').val("fail");
                    }

                } else {
                    $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-danger"></i>');
                    $(this).closest('tr').find('.master_status').val("fail");
                }
            } else if (master_input_type == "rangenm") {



                if (master_result.match(/^[-+]?[0-9]*\.?[0-9]+$/)) {
                    $(this).val($(this).val().replace(/[^\d.]/g, ''));


                    max_decimal_ponts = countDecimals(max_value);
                    if (max_decimal_ponts == 0) {
                        max_decimal_ponts = 2;
                    }
                    current_decimals = countDecimals($(this).val());
                    if (current_decimals > max_decimal_ponts) {
                        swal({
                            title: "Warning",
                            text: 'Something worng with the result please check once.',
                            type: "warning"
                        });

                    }
                    if (res = between(master_result, min_value, max_value)) {

                        $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-success"></i>');
                        $(this).closest('tr').find('.master_status').val("pass");
                    } else {

                        $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-danger"></i>');
                        $(this).closest('tr').find('.master_status').val("fail");
                    }

                } else {

                    $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-success"></i>');
                    $(this).closest('tr').find('.master_status').val("pass");
                }
            } else if (master_input_type == "text") {
                $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-success"></i>');
                $(this).closest('tr').find('.master_status').val("pass");
            } else if (master_input_type == "both") {
                if (master_result.match(/^[-+]?[0-9]*\.?[0-9]+$/)) {

                    if (between(master_result, min_value, max_value)) {
                        $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-success"></i>');
                        $(this).closest('tr').find('.master_status').val("pass");
                    } else {
                        $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-danger"></i>');
                        $(this).closest('tr').find('.master_status').val("fail");
                    }

                } else {
                    $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-success"></i>');
                    $(this).closest('tr').find('.master_status').val("pass");
                }
            }
        });
        $(document).on('keyup', '.child_result', function () {
            child_result = $(this).val();
            /*if (child_result.match(/^[0-9].+$/)) {
             child_result = "+" + child_result;
             }*/

            child_input_type = $(this).closest('tr').find('.child_input_type').val();  //can be text,range,both,rangenm
            max_value = $(this).closest('tr').find('.child_max_value').val();
            min_value = $(this).closest('tr').find('.child_min_value').val();

            console.log(child_result + ".." + min_value + ".." + max_value);
            if (child_input_type == "range") {
                $(this).val($(this).val().replace(/[^\d.]/g, ''));


                max_decimal_ponts = countDecimals(max_value);
                current_decimals = countDecimals($(this).val());
                if (max_decimal_ponts == 0) {
                    max_decimal_ponts = 2;
                }
                if (current_decimals > max_decimal_ponts) {
                    swal({
                        title: "Warning",
                        text: 'Something worng with the result please check once.',
                        type: "warning"
                    });

                }
                if (child_result.match(/^[-+]?[0-9]*\.?[0-9]+$/)) {

                    if (between(child_result, min_value, max_value)) {
                        $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-success"></i>');
                        $(this).closest('tr').find('.child_status').val("pass");
                    } else {
                        $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-danger"></i>');
                        $(this).closest('tr').find('.child_status').val("fail");
                    }

                } else {
                    $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-danger"></i>');
                    $(this).closest('tr').find('.child_status').val("fail");
                }
            } else if (child_input_type == "rangenm") {
//                $(this).val($(this).val().replace(/[^\d.]/g, ''));

                if (child_result.match(/^[-+]?[0-9]*\.?[0-9]+$/)) {
                    max_decimal_ponts = countDecimals(max_value);
                    current_decimals = countDecimals($(this).val());

                    max_decimal_ponts = countDecimals(max_value);
                    current_decimals = countDecimals($(this).val());
                    if (max_decimal_ponts == 0) {
                        max_decimal_ponts = 2;
                    }
                    if (current_decimals > max_decimal_ponts) {
                        swal({
                            title: "Warning",
                            text: 'Something worng with the result please check once.',
                            type: "warning"
                        });

                    }
                    if (between(child_result, min_value, max_value)) {
                        $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-success"></i>');
                        $(this).closest('tr').find('.child_status').val("pass");
                    } else {
                        $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-danger"></i>');
                        $(this).closest('tr').find('.child_status').val("fail");
                    }

                } else {
                    $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-success"></i>');
                    $(this).closest('tr').find('.child_status').val("pass");
                }
            } else if (child_input_type == "text") {
                $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-success"></i>');
                $(this).closest('tr').find('.child_status').val("pass");
            } else if (child_input_type == "both") {
                if (child_result.match(/^[-+]?[0-9]*\.?[0-9]+$/)) {

                    if (between(child_result, min_value, max_value)) {
                        $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-success"></i>');
                        $(this).closest('tr').find('.child_status').val("pass");
                    } else {
                        $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-danger"></i>');
                        $(this).closest('tr').find('.child_status').val("fail");
                    }

                } else {
                    $(this).closest('tr').find('.result_colors').html('<i class="fa fa-square text-success"></i>');
                    $(this).closest('tr').find('.child_status').val("pass");
                }
            }
        });

        $('.form-horizontal').children().attr('disabled', 'disabled');
        $('.test_delete').addClass('disabled');
        $('.sub_test_delete').addClass('disabled');
//        $('#input_type').attr('readonly','readonly');

        var arc_inv_id = $('#arc_inv_id').val();
        var specification_id = $('#specification_id').val();
        var send_for_review = $('#send_for_review').val();
        var created_by = $('#created_by').val();
        var user_id = $('#user_id').val();
        var is_result = $('#is_result').val();
        var applied_for_result_approval = $('#applied_for_result_approval').val();
        var analysis_end_date = $('#analysis_end_date').val();

        if (is_result === '0')
        {
            $('.save_result').addClass('disabled');
        }

        if (is_result === '0' && send_for_review === '1')
        {
            $('.send_review').addClass('disabled');
        }

//        if (created_by === user_id && is_result === '1')
//        {
//
//        }
//        if (created_by === user_id send_for_review === '1' && is_result === '0')
//        {
//            $('.review').html('<label>Result Review </label><br><textarea rows ="7" readonly="" cols="175" id="review" name="review" readonly="readonly"></textarea>');
//            $('.send_review').addClass('disabled');
//        }


        $(document).on('click', '.confirm_review', function ()
        {    /// Send for Approval
            var arc_ref = $('#arc_reference_no').val();
            $.ajax(
                    {
                        type: 'POST',
                        url: site_url + "/testing_tracker/send_result_for_approval",
                        data: {
                            'arc_inv_id': arc_inv_id,
                            'arc_ref': arc_ref
                        },
                        success: function (data)
                        {
                            swal({
                                title: "Success",
                                text: 'Result Review Confirmed....',
                                type: "success"
                            });
                            $('.confirm_review').addClass('disabled');
                            $('.complete_review').addClass('disabled');
                            setTimeout(function () {
                                window.location.href = "<?php echo base_url('testing_tracker'); ?>";
                            }, 2000);
                        }
                    });
        });
        $.ajax(
                {
                    type: 'POST',
                    url: site_url + "/testing_tracker/get_result_review",
                    data: {
                        'arc_inv_id': arc_inv_id,
                    },
                    success: function (data)
                    {
                        var data_res = $.parseJSON(data);
                        if (data_res.length > 0) {
                            var count = 1;
                            for (var i = 0; i < data_res.length - 1; i++)
                            {
                                $('#review_history').append('(' + count + ') ' + data_res[i].comment + ',\n');
                                count++;
                            }
                            $('.review').html('<label>Result Review </label><br><textarea rows="7" readonly="" style="width:100%" id="review_last" name="review" readonly="readonly"></textarea>');
                            var data_rev = data_res.reverse();
//                        if (created_by === user_id)
//                        {
                            $('#review_last').text(data_rev[0].comment);
//                        }
                        }
                    }
                });

        var disable = "false";
        $('.master_result').each(function () {
            if ($(this).val() == "") {
                disable = "true";
            }
        });
        $('.child_result').each(function () {
            if ($(this).val() == "") {
                disable = "true";
            }
        });
        if (disable == "true") {
            $('#send_review').attr('disable', 'disable').addClass('disabled');
        } else {
            if (analysis_end_date != "" || analysis_end_date != "0000-00-00") {
                $('#send_review').removeAttr('disable').removeClass('disabled');
            }
        }

        $(document).on('blur', '.master_result', function () {

        });

        $(document).on('click', '.save_result', function ()
        {
            var master_id = [];
            var master_result = [];
            var master_status = [];
            var child_id = [];
            var child_result = [];
            var child_status = [];
            var arc_inv_status = $('#arc_inv_status').val();
            var comment = $('#comment').val();
            $.each($('.master_result'), function ()
            {
                var id = $(this).attr('id').split('_');
                var result = $(this).val();
                master_id.push(id[2]);
                master_result.push(result);
            });
            var show_soo = "false";
            $.each($('.master_status'), function ()
            {
                master_status.push($(this).val());
                if ($(this).val() == "fail") {
                    show_soo = "true"
                }
            });

            $.each($('.child_result'), function ()
            {
                var id = $(this).attr('id').split('_');
                var result = $(this).val();
                child_id.push(id[2]);
                child_result.push(result);
            });

            $.each($('.child_status'), function ()
            {
                child_status.push($(this).val());
                if ($(this).val() == "fail") {
                    show_soo = "true"
                }
            });

            if (show_soo == "true") {
                swal({
                    title: "Are you sure?",
                    text: "OOS found do you still want to save?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes",
                    closeOnConfirm: false,
                    cancelButtonText: "No Don't save"
                },
                        function (is_confirm) {
                            if (is_confirm)
                            {
                                $.ajax(
                                        {
                                            type: 'POST',
                                            url: site_url + "/client_specification/enter_all_result",
                                            data: {
                                                arc_inv_id: arc_inv_id,
                                                master_id: master_id,
                                                master_result: master_result,
                                                master_status: master_status,
                                                child_id: child_id,
                                                child_result: child_result,
                                                child_status: child_status,
                                                comment: comment
                                            },
                                            success: function (data)
                                            {
                                                swal({
                                                    title: "Success",
                                                    text: 'Result Added Successfully',
                                                    type: "success"
                                                });

                                                var disable = "false";
                                                $('.master_result').each(function () {
                                                    if ($(this).val() == "") {
                                                        disable = "true";
                                                    }
                                                });
                                                $('.child_result').each(function () {
                                                    if ($(this).val() == "") {
                                                        disable = "true";
                                                    }
                                                });
                                                if (disable == "true") {

                                                    $('#send_review').attr('disable', 'disable').addClass('disabled');

                                                } else {
                                                    /*if (arc_inv_status == "Completed") {*/
                                                    if (arc_inv_status == "Ongoing") {
                                                        if (analysis_end_date != "" || analysis_end_date != "0000-00-00") {
                                                            $('#send_review').removeAttr('disable').removeClass('disabled');
                                                        }
                                                    }
                                                }
                                            }
                                        });
                            }
                        });
            } else {
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/client_specification/enter_all_result",
                            data: {
                                arc_inv_id: arc_inv_id,
                                master_id: master_id,
                                master_result: master_result,
                                master_status: master_status,
                                child_id: child_id,
                                child_result: child_result,
                                child_status: child_status,
                                comment: comment
                            },
                            success: function (data)
                            {
                                swal({
                                    title: "Success",
                                    text: 'Result Added Successfully',
                                    type: "success"
                                });

                                var disable = "false";
                                $('.master_result').each(function () {
                                    if ($(this).val() == "") {
                                        disable = "true";
                                    }
                                });
                                $('.child_result').each(function () {
                                    if ($(this).val() == "") {
                                        disable = "true";
                                    }
                                });
                                if (disable == "true") {

                                    $('#send_review').attr('disable', 'disable').addClass('disabled');

                                } else {
                                    /*if (arc_inv_status == "Completed") {*/
                                    if (arc_inv_status == "Ongoing") {
                                        if (analysis_end_date != "" || analysis_end_date != "0000-00-00") {
                                            $('#send_review').removeAttr('disable').removeClass('disabled');
                                        }
                                    }
                                }
                            }
                        });
            }
        });

        var arc_inv_id = $('#arc_inv_id').val();
        $(document).on('click', '.send_review', function ()
        {
            // Send result for the review
            var arc_ref = $('#arc_reference_no').val();
            var specification_id = $('#specification_id').val();
            $.ajax(
                    {
                        type: 'POST',
                        url: site_url + "/testing_tracker/send_testing_for_result_review",
                        data: {
                            'arc_inv_id': arc_inv_id,
                            'arc_ref': arc_ref,
                            'specification_id': specification_id
                        },
                        success: function (data)
                        {
                            swal({
                                title: "Success",
                                text: 'Result Sent for Review...',
                                type: "success"
                            });
                            $('.send_review').addClass('disabled');
                            $('#save_result').addClass('disabled');
                            setTimeout(function () {
                                window.location.href = "<?php echo base_url('testing_tracker'); ?>";
                            }, 2000);
                        }
                    });
        });

        //Red color scheme for iCheck
        $('input[type="radio"].minimal-red').iCheck({
            radioClass: 'iradio_minimal-red',
            check: function () {
                alert('Well done, Sir');
            }
        });
    });
</script>