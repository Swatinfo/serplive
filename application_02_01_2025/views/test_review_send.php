<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Send Test Review
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <?php
        foreach ($return_data as $data) {
            
        }
        ?>
        <!-- Info boxes -->
    <form id="test_review" method="post" accept-charset="utf-8">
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
                                            <td></td>
                                            <td><?php echo $test['specification_description']; ?></td>
                                            <td><input readonly="readonly" type="text" name="<?php echo $test['specification_name']; ?>-min" id="<?php echo $test['specification_name']; ?>-min" value="<?php echo $test['minimum_val'] ?>"></td>
                                            <td><input readonly="readonly" type="text" name="<?php echo $test['specification_name']; ?>-max" id="<?php echo $test['specification_name']; ?>-max" value="<?php echo $test['maximum_val'] ?>"></td>
                                        </tr>
                                        <?php
                                        $sub_test_cnt = 1;
                                        foreach ($test['sub_tests'] as $sub_test) {
                                            ?>
                                            <tr order-id='<?php echo $sub_test_cnt; ?>'>
                                                <td data-index-id="spec_<?php echo $sub_test_cnt; ?>"></td>
                                                <td><?php echo $sub_test['specification_description']; ?></td>
                                                <td><input readonly="readonly" type="text" name="<?php echo $sub_test['specification_name']; ?>-min" id="<?php echo $sub_test['specification_name']; ?>-min" value="<?php echo $sub_test['minimum_val'] ?>"></td>
                                                <td><input readonly="readonly" type="text" name="<?php echo $sub_test['specification_name']; ?>-max" id="<?php echo $sub_test['specification_name']; ?>-max" value="<?php echo $sub_test['maximum_val'] ?>"></td>
                                        <input type="hidden" id="last_sub_order_id" value="<?php echo $sub_test_cnt; ?>">
                                        </tr>
                                        <?php
                                        $sub_test_cnt++;
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </td>
                            <td>
                                <table id="<?php echo $test['specification_name']; ?>_res" class="">
                                    <tbody>
                                        <tr order-id='<?php echo $test_cnt; ?>'>
                                            <td><input readonly="readonly" type="text" name="<?php echo $test['specification_name']; ?>-res" id="<?php echo $test['specification_name']; ?>-res" value="result will come here"></td>
                                            <td><input readonly="readonly" type="text" name="<?php echo $test['specification_name']; ?>-unit" id="<?php echo $test['specification_name']; ?>-unit" value="<?php echo $test['specification_unit'] ?>"></td>
                                        </tr>
                                        <?php
                                        $sub_test_res_cnt = 1;
                                        foreach ($test['sub_tests'] as $sub_test) {
                                            ?>
                                            <tr sub-order-id='<?php echo $sub_test_res_cnt; ?>' class="sub_order sub_order-<?php echo $sub_test_res_cnt; ?>" id="sub_order">
                                                <td><input readonly="readonly" type="text" name="<?php echo $sub_test['specification_name']; ?>-res" id="<?php echo $sub_test['specification_name']; ?>-res" value="result will come here"></td>
                                                <td><input readonly="readonly" type="text" name="<?php echo $sub_test['specification_name']; ?>-unit" id="<?php echo $sub_test['specification_name']; ?>-unit" value="<?php echo $sub_test['specification_unit'] ?>"></td>
                                            </tr>
                                            <?php
                                            $sub_test_res_cnt++;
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
            ?>
            </tbody>
            </table>
        </div>
        <br>
        <div class="input textarea required">
            <label for="Review" style="margin-left: 5px;">Review</label>
            <textarea name="review" placeholder="Review" class="form-control" required="required" id="review" rows="5"></textarea>
        </div>
        <br>
        <div class = "col-md-12">
            <input type="button" id="send_review" class="btn btn-success btn-lg send_review" style="float: right;" value="Send Review">
        </div>
        <br clear="all" />
                    </form>
    </section><!-- /.content -->
</div>

<script type="text/javascript">

    $(document).ready(function ()
    {
        var is_review = $('#is_review').val();
        var is_confirm = $('#is_confirm').val();
//        alert(is_review);
//        alert(is_confirm);
        if (is_review === '1')
        {
            $('.send_review').addClass('disabled');
            $('.add_test').addClass('disabled');
            $('.test_delete').addClass('disabled');
            $('.sub_test_delete').addClass('disabled');
        }
        if (is_confirm === '1')
        {
            $('.send_review').addClass('disabled');
            $('.send_review').val('Test Confirmed');
            $('.add_test').addClass('disabled');
            $('.test_delete').addClass('disabled');
            $('.sub_test_delete').addClass('disabled');
        }
        
        /* JQUERY VALIDATIONS */
        $('#test_review').validate(
                {
                    rules:
                            {
                                review: {
                                    required: true
                                }
                            },
                    messages:
                            {
                                review: {
                                    required: "Review is required"
                                },
                            },
                    highlight: function (element)
                    {
                        $(element).closest('.form-group').addClass('has-error');
                    },
                    unhighlight: function (element)
                    {
                        $(element).closest('.form-group').removeClass('has-error');
                    },
                    errorElement: 'span',
                    errorClass: 'help-block',
                    errorPlacement: function (error, element)
                    {
                        if (element.parent('.input-group').length) {
                            error.insertAfter(element.parent());
                        } else {
                            error.insertAfter(element);
                        }
                    }
                });

        $(document).on('click', '.send_review', function ()
        {
            if ($('#test_review').valid())
            {
                var specification_id = $('#specification_id').val();
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/client_specification/send_review",
                            data: {'specification_id': specification_id},
                            success: function (data)
                            {
                                swal({
                                    title: "Success",
                                    text: 'Request Sent for Review...',
                                    type: "success"
                                });
                                $('.send_review').addClass('disabled');
                                $('.add_test').addClass('disabled');
                                $('.test_delete').addClass('disabled');
                                $('.sub_test_delete').addClass('disabled');
                            }
                        });
            }
            else
                return false;

        });
    });
</script>