<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Review & Generate COA
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <?php
        foreach ($return_data as $data) {
            
        }

        $user_id = $this->session->userdata('id');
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
                                <select id="product" name="product" class="form-control" readonly="">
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
                        <input type="hidden" id='is_review' value="<?php echo $return_data['is_review']; ?>">
                        <input type="hidden" id='created_by' value="<?php echo $return_data['created_by']; ?>">
                        <input type="hidden" id='user_id' value="<?php echo $this->session->userdata('id'); ?>">
                        <input type="hidden" id='user_group' value="<?php echo $this->session->userdata('group_name'); ?>">
                        <input type="hidden" id='is_confirm' value="<?php echo $return_data['is_confirm']; ?>">
                        <input type="hidden" id='is_edit' value="<?php echo $return_data['is_edit']; ?>">
                        <input type="hidden" id='is_result' value="<?php echo $return_data['is_result']; ?>">
                        <input type="hidden" id='send_for_review' value="<?php echo $return_data['sent_for_review']; ?>">
                        <input type="hidden" id='applied_for_result_approval' value="<?php echo $return_data['applied_for_result_approval']; ?>">
                        <input type="hidden" id='result_confirmed' value="<?php echo $return_data['result_confirmed']; ?>">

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
                                <input id="client_specific_reference_no" value="<?php echo $return_data['client_specific_reference_no']; ?>" name="client_specific_reference_no" type="text" placeholder="Client Specific Reference No." class="form-control input-md" readonly="">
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

                            <select id="client" name="client" class="form-control" readonly="">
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
                                        <td colspan="2">"Alt + 175" => &#175; spacing macron - overline</td>
                                    </tr>
                                    <tr>
                                        <td>"Alt + 253" =>&nbsp; &#178;</td>
                                        <td>"Alt + 179" =>&nbsp; &#179;</td>
                                    </tr>
                                    <tr>
                                        <td>"Alt + 225" =>&nbsp; &#223; Beta </td>
                                        <td>"Alt + 181" => &#181; micro sign</td>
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

                    foreach ($return_data['tests'] as $test) {
                        if ($test['specification_master_id'] !== '') {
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
                                        <tbody>
                                            <tr order-id='<?php echo $order_id; ?>'>

                                                <td size="35">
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

                                                        <td size="35">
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
                                                <td><input readonly="" type="text" size="20" class="master_result" name="<?php echo $test['specification_name']; ?>-res" id="master_result_<?php echo $test['specification_master_id']; ?>" placeholder="Enter Result Here..." value="<?php echo $test['result']; ?>"></td>
                                                <td>
                                                    <label style="width:110px;margin-left: 10px;margin-top: 10px;font-weight: 400;" name="<?php echo $sub_test['specification_name']; ?>-unit" id="<?php echo $sub_test['specification_name']; ?>-unit"><?php echo $test['specification_unit'] ?></label>
                                                    <input readonly="readonly" type="hidden" size="10" name="<?php echo $test['specification_name']; ?>-min" id="<?php echo $test['specification_name']; ?>-min" value="<?php echo $test['minimum_val'] ?>">
                                                    <input readonly="readonly" type="hidden" size="10" name="<?php echo $test['specification_name']; ?>-max" id="<?php echo $test['specification_name']; ?>-max" value="<?php echo $test['maximum_val'] ?>">
                                                </td>
                                                <td>
                                                    <input readonly="" type="hidden" size="10" class="master_status" id="master_status_<?php echo $test['specification_master_id']; ?>" name="<?php echo $test['specification_name']; ?>-status" placeholder="Pass OR Fail" value="<?php echo $test['status']; ?>">
                                                <td class="result_colors">
                                                    <?php
                                                    if ($test['status'] == "pass") {
                                                        echo '<i class="fa fa-square text-success"></i>';
                                                    } else {
                                                        echo '<i class="fa fa-square text-danger"></i>';
                                                    }
                                                    ?>
                                                </td>
                                                </td>
                                            </tr>
                                            <?php
                                            $sub_test_res_cnt = 1;
                                            foreach ($test['sub_tests'] as $sub_test) {
//                                                print_r($sub_test);
                                                if ($sub_test['child_specification_master_id'] !== '') {
                                                    ?>
                                                    <tr sub-order-id='<?php echo $sub_test_res_cnt; ?>' class="sub_order sub_order-<?php echo $sub_test_res_cnt; ?>" id="sub_order">
                                                        <td><input type="text" readonly="" size="20" class="child_result" id="child_result_<?php echo $sub_test['child_specification_master_id']; ?>" name="<?php echo $sub_test['specification_name']; ?>-res" placeholder="Enter Result Here..." value="<?php echo $sub_test['result']; ?>"></td>
                                                        <td>
                                                            <label style="width:110px;margin-left: 10px;margin-top: 10px;font-weight: 400;" name="<?php echo $sub_test['specification_name']; ?>-unit" id="<?php echo $sub_test['specification_name']; ?>-unit"><?php echo $sub_test['specification_unit'] ?></label>
                                                            <input readonly="readonly" type="hidden" size="10" name="<?php echo $sub_test['specification_name']; ?>-min" id="<?php echo $sub_test['specification_name']; ?>-min" value="<?php echo $sub_test['minimum_val'] ?>">
                                                            <input readonly="readonly" type="hidden" size="10" name="<?php echo $sub_test['specification_name']; ?>-max" id="<?php echo $sub_test['specification_name']; ?>-max" value="<?php echo $sub_test['maximum_val'] ?>">
                                                        </td>
                                                        <td>
                                                            <input type="hidden" readonly="" size="10" class="child_status" id="child_status_<?php echo $sub_test['child_specification_master_id']; ?>" name="<?php echo $sub_test['specification_name']; ?>-status" placeholder="Pass OR Fail" value="<?php echo $sub_test['status']; ?>">
                                                        <td class="result_colors">
                                                            <?php
                                                            if ($sub_test['status'] == "pass") {
                                                                echo '<i class="fa fa-square text-success"></i>';
                                                            } else {
                                                                echo '<i class="fa fa-square text-danger"></i>';
                                                            }
                                                            ?>
                                                        </td>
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
        <?php
        foreach ($return_data['tests'] as $t) {
            
        }
        $user_id = $this->session->userdata('id');
        ?>
        <br clear="all">
        <div class="input textarea required col-md-12">
            <label for="Comment">Comment</label>
            <textarea name="comment" readonly="" class="form-control" rows="7" style="width: 100%" id="comment"><?php echo $t['comment']; ?></textarea><br>
        </div>
        <br clear="all">
        <div class="review col-md-12"></div>
        <div class="approval_data">
            <div>
                <label>Write Review </label>
                <br>

                <textarea rows ="7"  style="width:100%" id="write_review" name="write_review"></textarea>
                <br clear="all">
                <br clear="all">
                <?php if ($t['applied_for_result_approval'] === '1' && ($this->session->userdata('group_name') == "QA" || $this->session->userdata('is_sys_admin') === '1')) { ?>



                    <input style=" float :right;margin-right: 10px;" type="button" id="complete_review" class="btn btn-danger btn-lg complete_review" value="Send It Back">
                    <input type="button" id="approve" class="btn btn-success btn-lg approve" style="float :right;margin-right: 10px" value="Approve">
                    <input type = "button" id = "history" data-toggle = "collapse" data-target = "#review_history" class = "btn btn-primary btn-lg history" style = "float :right;margin-right: 10px" value = "History">

                <?php } ?>
                <?php if ($t['sent_for_review'] === '1' && $this->session->userdata('group_name') == "QA") { ?>


                    <input style=" float :right;margin-right: 10px;" type="button" id="complete_review" class="btn btn-danger btn-lg complete_review" value="Send It Back">
                    <input type="button" id="confirm_review" class="btn btn-success btn-lg confirm_review" style="float :right;margin-right: 10px" value="Send For Approval">
                    <input type = "button" id = "history" data-toggle = "collapse" data-target = "#review_history" class = "btn btn-primary btn-lg history" style = "float :right;margin-right: 10px" value = "History">


                    <?php
                }
                if ($t['sent_for_review'] === '1' && $this->session->userdata('group_name') != "QA") {
                    ?>


                    <input style=" float :right;margin-right: 10px;" type="button" id="complete_review" class="btn btn-danger btn-lg complete_review" value="Send It Back">
                    <input type="button" id="confirm_review" class="btn btn-success btn-lg confirm_review" style="float :right;margin-right: 10px;" value="Send For Approval">                
                    <input type = "button" id = "history" data-toggle = "collapse" data-target = "#review_history" class = "btn btn-primary btn-lg history" style = "float :right;margin-right: 10px" value = "History">

                    <?php
                }


                /* if ($t['created_by'] === $user_id) {
                  ?>
                  <input type="button" id="history" data-toggle="collapse" data-target="#review_history" class="btn btn-primary btn-lg history" style="margin-left: 750px; margin-top:60px;" value="History">
                  <input type="button" id="send_review" class="btn btn-success btn-lg send_review" style="margin-left: 850px; margin-top: -68px" value="Send For Review">
                  <?php
                  }
                  if ($t['sent_for_review'] === '1' && $t['created_by'] !== $user_id) {
                  ?>
                  <input type="button" id="confirm_review" class="btn btn-danger btn-lg confirm_review" style="margin-left: 850px; margin-top: -90px" value="Send For Approval">
                  <?php
                  }
                  if ($t['sent_for_review'] === '0' && $t['created_by'] !== $user_id && $this->session->userdata('group_name') === "QA") {
                  ?>
                  <input type="button" id="approve" class="btn btn-danger btn-lg approve" style="margin-left: 770px; margin-top: -90px" value="Confirm">
                  <?php } */
                ?>
                <br clear="all">
            </div>
        </div>
        <br clear="all">


        <textarea hidden="" rows ="7" readonly=""  style="width:100%" id="review_history" name="review_history"></textarea>


        <br clear="all" />
    </section><!-- /.content -->
</div>

<script type="text/javascript">

    $(document).ready(function ()
    {
        $('.form-horizontal').children().attr('disabled', 'disabled');
        $('.test_delete').addClass('disabled');
        $('.sub_test_delete').addClass('disabled');
        $('.enter_result').addClass('disabled');
        var arc_inv_id = $('#arc_inv_id').val();
        var send_for_review = $('#send_for_review').val();
        var created_by = $('#created_by').val();
        var user_id = $('#user_id').val();
        var user_group = $('#user_group').val();
        var applied_for_result_approval = $('#applied_for_result_approval').val();
        var result_confirmed = $('#result_confirmed').val();
        var is_result = $('#is_result').val();
        var specification_id = $("#specification_id").val();

        /*if (send_for_review === '1' && created_by !== user_id && user_group !== 'QA')
         {
         $('.form-horizontal').prop("disabled", true);
         $('.test_delete').addClass('disabled');
         $('.enter_result').addClass('disabled');
         $('.sub_test_delete').addClass('disabled');
         $('.review').html('<label>Write Review </label><br><textarea rows ="7"  cols="100" id="write_review" name="write_review"></textarea><input style=" float :right;margin-right: 100px;" type="button" id="complete_review" class="btn btn-success btn-lg complete_review" value="Send It Back">');
         }
         if (send_for_review === '0' && created_by !== user_id && user_group === 'QA')
         {
         $('.form-horizontal').prop("disabled", true);
         $('.test_delete').addClass('disabled');
         $('.enter_result').addClass('disabled');
         $('.sub_test_delete').addClass('disabled');
         $('.review').html('<label>Write Review </label><br><textarea rows ="7"  cols="100" id="write_review" name="write_review"></textarea><input style=" float :right;margin-right: 100px;" type="button" id="complete_review" class="btn btn-success btn-lg complete_review" value="Send It Back">');
         }
         
         if (result_confirmed === '1')
         {
         $('.confirm_review').addClass('disabled');
         $('.approve').addClass('disabled');
         $('.complete_review').addClass('disabled');
         $('#write_review').addClass('disabled');
         }*/


        $.ajax(
                {
                    type: 'POST',
                    url: site_url + "/testing_tracker/get_result_review",
                    data: {
                        arc_inv_id: arc_inv_id
                    },
                    success: function (data)
                    {
                        var data_res = $.parseJSON(data);
                        var count = 1;
                        for (var i = 0; i < data_res.length; i++)
                        {
                            $('#review_history').append('(' + count + ') ' + data_res[i].comment + ',\n');
                            count++;
                        }
                        var data_rev = data_res.reverse();
                        if (created_by === user_id)
                        {
                            $('#review').text(data_rev[0].comment);
                        }
                    }
                });

        if (created_by === user_id && send_for_review === '0' && is_result === '0')
        {
            $('.review').html('<label>Result Review </label><br><textarea rows ="7" readonly="" cols="152" id="review" name="review" readonly="readonly"></textarea>');
            $('.send_review').addClass('disabled');
            $('.enter_result').addClass('disabled');
            $('#history').removeClass('disabled');
        }

        //Red color scheme for iCheck
        $('input[type="radio"].minimal-red').iCheck({
            radioClass: 'iradio_minimal-red',
            check: function () {
                alert('Well done, Sir');
            }
        });
        var arc_inv_id = $('#arc_inv_id').val();
        $(document).on('click', '.complete_review', function ()
        {
            /// Send Review Back for Changes
            var review = $('#write_review').val();
            var arc_ref = $('#arc_reference_no').val();
            var review = $.trim(review);
            var specification_id = $('#specification_id').val();
            if (review !== "")
            {
                $('.complete_review').attr('disabled','disabled');
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/testing_tracker/send_result_review_back",
                            data: {
                                'arc_inv_id': arc_inv_id,
                                'review': review,
                                'arc_ref': arc_ref,
                                'specification_id': specification_id
                            },
                            success: function (data)
                            {
                                swal({
                                    title: "Success",
                                    text: 'Result Review Sent Successfully....',
                                    type: "success"
                                });
                                $('#approve').addClass('disabled');
                                $('#confirm_review').addClass('disabled');
                                $('#complete_review').addClass('disabled');
                            }
                        });
            } else {
                $('#write_review').focus();
//                $('#confirm_review').addClass('disabled');
                swal({
                    title: "Warning",
                    text: 'Please Enter Review to send it back',
                    type: "warning"
                });
            }
        });

        $(document).on('click', '.confirm_review', function ()
        {    /// Send for Approval
            var review = $('#write_review').val();
            var arc_ref = $('#arc_reference_no').val();
            review = $.trim(review);
            var specification_id = $('#specification_id').val();
            if (review !== "")
            {
                $('.confirm_review').attr('disabled','disabled');
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/testing_tracker/send_result_for_approval",
                            data: {
                                'arc_inv_id': arc_inv_id,
                                'review': review,
                                'arc_ref': arc_ref,
                                'specification_id': specification_id
                            },
                            success: function (data)
                            {
                                swal({
                                    title: "Success",
                                    text: 'Result review sent for approval....',
                                    type: "success"
                                });
                                $('.confirm_review').addClass('disabled');
                                $('.complete_review').addClass('disabled');
                                setTimeout(function () {
                                    window.location.href = "<?php echo base_url('testing_tracker'); ?>";
                                }, 2000);
                            }
                        });
            } else {
                $('#write_review').focus();
                swal({
                    title: "Warning",
                    text: 'Please write review to send for approval',
                    type: "warning"
                });
            }
        });

        $(document).on('click', '.approve', function ()
        {
            /// Approve Result
            var review = $('#write_review').val();
            var arc_ref = $('#arc_reference_no').val();
            review = $.trim(review);
            var specification_id = $('#specification_id').val();
            if (review !== "")
            {
                $('.approve').attr('disabled','disabled');
                var review = $('#write_review').val();
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/testing_tracker/approve_result_review",
                            data: {
                                'arc_inv_id': arc_inv_id,
                                'review': review,
                                'arc_ref': arc_ref,
                                'specification_id': specification_id
                            },
                            success: function (data)
                            {
                                swal({
                                    title: "Success",
                                    text: 'Result Confirmed....',
                                    type: "success"
                                });
                                $('.approve').addClass('disabled');
                                $('.complete_review').addClass('disabled');
                                setTimeout(function () {
                                    window.location.href = "<?php echo base_url('testing_tracker'); ?>";
                                }, 2000);
                            }
                        });
            } else {
                $('#write_review').focus();
                swal({
                    title: "Warning",
                    text: 'Please write review to approve the result',
                    type: "warning"
                });
            }
        });
    });
</script>