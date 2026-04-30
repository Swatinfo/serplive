<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Edit Specification and Worksheet
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <?php
        /* print_r($permissions); */
        foreach ($return_data as $data) {

        }
        ?>
        <!-- Info boxes -->
        <div class="form-horizontal">
            <form id="add_specification" method="post" accept-charset="utf-8">
                <fieldset>
                    <div style="display:none;"></div>
                    <legend>Edit Specification</legend>
                    <div class="col-md-7">
                        <!-- Select Basic -->

                        <div class="form-group">
                            <label class="col-md-4 control-label" for="client">Client</label>
                            <div class="col-md-8">
                                <select id="client" name="client" class="form-control">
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
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-4 control-label" for="product">Select Product</label>
                            <div class="col-md-8">
                                <select id="product" name="product" class="form-control">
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
                        <input type="hidden" id='is_review' value="<?php echo $return_data['is_review']; ?>">
                        <input type="hidden" id='created_by' value="<?php echo $return_data['created_by']; ?>">
                        <input type="hidden" id='user_id' value="<?php echo $this->session->userdata('id'); ?>">
                        <input type="hidden" id='username' value="<?php echo $this->session->userdata('username'); ?>">
                        <input type="hidden" id='is_confirm' value="<?php echo $return_data['is_confirm']; ?>">
                        <input type="hidden" id='is_edit' value="<?php echo $return_data['is_edit']; ?>">
                        <input type="hidden" id='applied_for_confirm'
                               value="<?php echo $return_data['applied_for_confirm']; ?>">
                        <input type="hidden" id='is_previous_confirm'
                               value="<?php echo $return_data['is_previous_confirm']; ?>">
                        <input type="hidden" id='edit_permission' value="<?php echo $permissions->edit_rec; ?>">
                        <input type="hidden" id='user_role'
                               value="<?php echo $this->session->userdata('group_name'); ?>">
                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="Reference No.">Ref. No</label>
                            <div class="col-md-8">
                                <input readonly="readonly" id="arc_reference_no" name="arc_reference_no" type="text"
                                       placeholder="Ref. No" class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="batch">Batch</label>
                            <div class="col-md-8">
                                <input readonly="readonly" id="batch" name="batch" type="text" placeholder="Batch No"
                                       class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="expiry_date">Expiry Date on pack</label>
                            <div class="col-md-8">
                                <input readonly="readonly" id="expiry_date" name="expiry_date" type="text"
                                       placeholder="Expiry Date" class="form-control input-md">

                            </div>
                        </div>


                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="sample_receipt">Sample Receipt</label>
                            <div class="col-md-8">
                                <input readonly="readonly" id="sample_receipt" name="sample_receipt" type="text"
                                       placeholder="Sample Receipt No." class="form-control input-md">

                            </div>
                        </div>
                        <!-- Text input-->
                        <div class="form-group">

                            <label class="col-md-4 control-label" for="client_specific_reference_no">Client Specific
                                Reference No</label>
                            <div class="col-md-8">
                                <input id="client_specific_reference_no"
                                       value="<?php echo $return_data['client_specific_reference_no']; ?>"
                                       name="client_specific_reference_no" type="text"
                                       placeholder="Client Specific Reference No." class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="client_method_reference_no">Client Method
                                Reference No</label>
                            <div class="col-md-8">
                                <input id="client_method_reference_no"
                                       value="<?php echo $return_data['client_method_reference_no']; ?>"
                                       name="client_method_reference_no" type="text"
                                       placeholder="Client Method Reference No." class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="arc_specific_reference_no">Specific Reference
                                No.</label>
                            <div class="col-md-8">
                                <input id="arc_specific_reference_no"
                                       value="<?php echo $return_data['arc_specific_reference_no']; ?>"
                                       name="arc_specific_reference_no" type="text"
                                       placeholder="Specific Reference No." class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="arc_method_reference_no">Method Reference
                                No.</label>
                            <div class="col-md-8">
                                <input id="arc_method_reference_no"
                                       value="<?php echo $return_data['arc_method_reference_no']; ?>"
                                       name="arc_method_reference_no" type="text" placeholder="Method Reference No."
                                       class="form-control input-md">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="barcode">
                            <label>Barcode Comes Here</label>
                        </div>
                        <br>

                        <div style="background-color: white; font-size: 11px;">
                            <table class="table table-bordered">
                                <tbody>
                                <tr>
                                    <td colspan="2">1.Press the Alt key, and hold it down.</td>
                                </tr>
                                <tr>
                                    <td colspan="2">2.While the Alt key is pressed, type the sequence of numbers (on the
                                        numeric keypad) from the Alt code in the below table.
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">3.Release the Alt key, and the character will appear.</td>
                                </tr>
                                <tr>
                                    <td>"Alt + 241" =>&nbsp; &plusmn; Plus-Minus</td>
                                    <td>"Alt + 248" =>&nbsp; &deg; Degree</td>
                                </tr>
                                <tr>
                                    <!--                                        <td colspan="2">"Alt + 175" => &#175; spacing macron - overline</td>-->
                                    <td>"Alt + 175" => &#175; spacing macron - overline</td>
                                    <td>"Alt + 0185" => &sup1;</td>
                                </tr>
                                <tr>
                                    <td>"Alt + 253" =>&nbsp; &#178;</td>
                                    <td>"Alt + 179" =>&nbsp; &#179; (windows 10 and above "Alt + 0179" =>&nbsp;
                                        &#179;)
                                    </td>

                                </tr>
                                <tr>
                                    <td>"Alt + 225" =>&nbsp; &#223; Beta</td>
                                    <td>"Alt + 181" => &#181; micro sign</td>
                                </tr>

                                <tr>
                                    <td>"&amp;#60;" =>&nbsp; &lt; Less Than</td>
                                    <td>"&amp;#62;" =>&nbsp; &gt; Greater Than</td>
                                </tr>
                                </tbody>
                            </table>
                            <br/>
                            <button type="button" style="float: left;margin-top: 10px;padding: 10px;"
                                    id="edit_specification_master" class="edit_specification_master btn btn-success">
                                Edit Specification
                            </button>
                        </div>
                    </div>
                </fieldset>
            </form>
        </div>
        <?php
        foreach ($return_data['tests'] as $t) {

        }
        ?>
        <div class="skeleton_content">
            <div class="col-md-6">
                <div class="form-group" id="test_name">
                    <label>Test Name</label>
                    <input type="text" id="method_name_all" class="form-control allow_alphanumericspace"
                           value="<?php echo $t['specification_name']; ?>"
                           data-id="<?php echo str_replace(' ', '-', $t['specification_name']); ?>">
                    <div id="suggestions">
                        <!-- <img src="<?= config_item('dir_img') ?>upArrow.png"> -->
                        <div class="autoSuggestionsList" id="autoSuggestionsList">
                        </div>
                    </div>
                    <input type="hidden" id="specification_master_id" class="form-control"
                           value="<?php echo $t['specification_master_id']; ?>">
                </div>
                <div class="form-group" id="test_specification">
                    <label>Test Specification</label>
                    <input type="text" name="input_description" id="input_description" class="form-control"
                           value="<?php echo $t['specification_description']; ?>">
                </div>
                <div class="form-group" id="unit">

                    <label>Unit</label>
                    <select name="unit_type" id="unit_type" class="form-control">

                        <option value=""> - - - - - - Select Unit - - - - - -</option>
                        <!--<option value="no_unit">Not Applicable</option>-->

                        <?php
                        foreach ($units as $u) {
                            if ($u->id == $t['specification_unit']) {
                                $selected = ' selected';
                            } else {
                                $selected = '';
                            }
                            echo '<option value=' . $u->id . $selected . ' short_name=' . $u->short_name . '>' . $u->short_name . ' - ' . $u->full_name . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group" id="parent_nm">
                    <label>Is Child? </label><br>
                    <label>
                        <input type="radio" name="is_child" id="is_child_1" value="yes" class="minimal-red is_child">
                        Yes
                    </label>
                    <label>
                        <input type="radio" name="is_child" id="is_child_2" value="no" class="minimal-red is_child"
                               checked> No
                    </label>
                    <select readonly="readonly" name="parent_name" id="parent_name" class="form-control"
                            style="display: inline-block;width: 50%;margin-left: 10px;">
                        <option value=""> - - - - - - Select Parent - - - - - -</option>
                        <?php
                        foreach ($return_data['tests'] as $tst_nm) {
                            $speci_name = str_replace(' ', '-', $tst_nm['specification_name']);

                            $speci_name = str_replace(" ", "-", $speci_name);
                            $speci_name = preg_replace('/[^A-Za-z0-9\-]/', '', $speci_name);
                            $parent_val = $speci_name . '--=' . $tst_nm['specification_master_id'];
                            echo '<option value=' . $parent_val . '>' . $tst_nm['specification_name'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <input type="hidden" name="specification_id" id="specification_id"
                       value="<?php echo $return_data['specification_id']; ?>"/>
                <input type="hidden" name="element_order" id="element_order"
                       value="<?php echo sizeof($return_data['tests']); ?>"/>
                <div class="form-group">
                    <label>Input type</label>
                    <select name="input_type" id="input_type" class="form-control">
                        <?php
                        if ($t['specification_input_type'] == '') {
                            echo "<option value='' selected>Select Input type</option>";
                            echo "<option value='text'>Text</option>";
                            echo "<option value='range'>Range</option>";
                            echo "<option value='rangenm'>Range + Not More Than</option>";
                            echo "<option value='both'>Both Text and Range</option>";
                        } else if ($t['specification_input_type'] == 'text') {
                            echo "<option value=''>Select Input type</option>";
                            echo "<option value='text' selected>Text</option>";
                            echo "<option value='range'>Range</option>";
                            echo "<option value='rangenm'>Range + Not More Than</option>";
                            echo "<option value='both'>Both</option>";
                        } else if ($t['specification_input_type'] == 'range') {
                            echo "<option value=''>Select Input type</option>";
                            echo "<option value='text'>Text</option>";
                            echo "<option value='range' selected>Range</option>";
                            echo "<option value='rangenm'>Range + Not More Than</option>";
                            echo "<option value='both'>Both</option>";
                        } else if ($t['specification_input_type'] == 'rangenm') {
                            echo "<option value=''>Select Input type</option>";
                            echo "<option value='text'>Text</option>";
                            echo "<option value='range'>Range</option>";
                            echo "<option value='rangenm' selected>Range + Not More Than</option>";
                            echo "<option value='both'>Both</option>";
                        } else {
                            echo "<option value=''>Select Input type</option>";
                            echo "<option value='text'>Text</option>";
                            echo "<option value='range'>Range</option>";
                            echo "<option value='rangenm'>Range + Not More Than</option>";
                            echo "<option value='both' selected>Both</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group show_text" style="display: none;">
                    <label>Text Description</label>
                    <?php
                    if ($t['input_text'] == '') {
                        $input_text = '';
                    } else {
                        $input_text = $t['input_text'];
                    }
                    ?>
                    <input type="text" id="show_text" name="show_text" value="<?php echo $input_text; ?>"
                           class="form-control">
                </div>
                <div class="form-group minimum" style="display: none;">
                    <label>Minimum Value</label>
                    <?php
                    if ($t['minimum_val'] == '0') {
                        $min_val = '0';
                    } else {
                        $min_val = $t['minimum_val'];
                    }
                    ?>
                    <input type="number" id="minimum" name="minimum" value="<?php echo $min_val; ?>"
                           class="form-control number" min="1">
                </div>
                <div class="form-group maximum" style="display: none;">
                    <label>Maximum Value</label>
                    <?php
                    if ($t['maximum_val'] == '0') {
                        $max_val = '0';
                    } else {
                        $max_val = $t['maximum_val'];
                    }
                    ?>
                    <input type="number" id="maximum" name="maximum" value="<?php echo $max_val; ?>"
                           class="form-control number" min="1">
                </div>
                <div class="form-group order">
                    <label>Order</label>
                    <input type="text" id="order" name="order" value="<?php echo $t['order']; ?>"
                           class="form-control number" value="1">
                </div>

            </div>
            <div class="col-md-12">
                <button type="button" style="float:right;" id="add_test" class="add_test btn btn-success">Add Test
                </button>
                <div class="col-md-11">
                    <a href="<?php echo site_url('/client_specification'); ?>">
                        <button type="button" style="float:right;" class="btn btn-info">Back</button>
                    </a>
                </div>
            </div>
        </div>
        <br clear="all"/>

        <div style="background-color: white; font-size: 11px;" class="final_method">

            <table class="table table-bordered">
                <tbody class="methods_data">
                <tr>
                    <th style="width:5%">Order</th>
                    <th style="width: 20%">Test</th>
                    <th style="width: 55%">Specification</th>
                    <th style="width: 20%">Result</th>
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
                        <button type="button" id="test_delete" class="btn btn-danger btn-sm test_delete"
                                value="<?php echo $test['specification_master_id']; ?>" title="Delete Test">Delete
                        </button>
                    </td>
                    <td>
                        <?php
                        $specification_id = $test['specification_name'];
                        $specification_id = str_replace(" ", "-", $specification_id);
                        $specification_id = preg_replace('/[^A-Za-z0-9\-]/', '', $specification_id);
                        ?>
                        <table id="<?php echo $specification_id; ?>_desc">
                            <tbody>
                            <tr order-id='<?php echo $order_id; ?>'>
                                <td></td>
                                <td><?php echo $test['specification_description']; ?></td>
                                <td>
                                    <?php if ($test['specification_input_type'] != "text") { ?>
                                        &nbsp; (Min. <?php echo $test['minimum_val'] ?> - Max. <?php echo $test['maximum_val'] ?>)
                                    <?php } ?>
                                    <input type="hidden" type="text"
                                           name="<?php echo $test['specification_name']; ?>-min"
                                           id="<?php echo $test['specification_name']; ?>-min"
                                           value="<?php echo $test['minimum_val'] ?>">
                                    <input type="hidden" type="text"
                                           name="<?php echo $test['specification_name']; ?>-max"
                                           id="<?php echo $test['specification_name']; ?>-max"
                                           value="<?php echo $test['maximum_val'] ?>">
                                </td>
                            </tr>
                            <?php
                            $sub_test_cnt = 1;
                            foreach ($test['sub_tests'] as $sub_test) {
                                if ($sub_test['child_specification_master_id'] !== '') {
                                    ?>
                                    <tr order-id='<?php echo $sub_test_cnt; ?>'>
                                        <td data-index-id="spec_<?php echo $sub_test_cnt; ?>">
                                            <button type="button" id="sub_test_delete"
                                                    class="btn btn-primary btn-xs sub_test_delete"
                                                    value="<?php echo $sub_test['child_specification_master_id']; ?>"
                                                    title="Delete Sub Test"><span
                                                        class="glyphicon glyphicon-trash"></span></button>
                                        </td>
                                        <td><?php echo $sub_test['specification_description']; ?></td>
                                        <td>
                                            <?php if ($sub_test['specification_input_type'] != "text") { ?>
                                                &nbsp; (Min. <?php echo $sub_test['minimum_val'] ?> - Max. <?php echo $sub_test['maximum_val'] ?>)
                                            <?php } ?>
                                            <input type="hidden" type="text"
                                                   name="<?php echo $sub_test['specification_name']; ?>-min"
                                                   id="<?php echo $sub_test['specification_name']; ?>-min"
                                                   value="<?php echo $sub_test['minimum_val'] ?>">
                                            <input type="hidden" type="text"
                                                   name="<?php echo $sub_test['specification_name']; ?>-max"
                                                   id="<?php echo $sub_test['specification_name']; ?>-max"
                                                   value="<?php echo $sub_test['maximum_val'] ?>">
                                        </td>
                                        <input type="hidden" id="last_sub_order_id"
                                               value="<?php echo $sub_test_cnt; ?>">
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
                                <?php
                                $color = "";
                                if ($test['specification_input_type'] == "range") {
                                    $color = "#77da77";
                                } else if ($test['specification_input_type'] == "rangenm") {
                                    $color = "#0b81ff";
                                }
                                ?>
                                <td style="color:<?php echo $color; ?>">

                                    Results will come here in <?php echo $test['specification_unit'] ?>
                                    <input type="hidden" type="text"
                                           name="<?php echo $test['specification_name']; ?>-res"
                                           id="<?php echo $test['specification_name']; ?>-res"
                                           value="result will come here">
                                    <input type="hidden" type="text"
                                           name="<?php echo $test['specification_name']; ?>-unit"
                                           id="<?php echo $test['specification_name']; ?>-unit"
                                           value="<?php echo $test['specification_unit'] ?>">
                                </td>
                            </tr>
                            <?php
                            $sub_test_res_cnt = 1;
                            foreach ($test['sub_tests'] as $sub_test) {
//                                                print_r($sub_test);
                                if ($sub_test['child_specification_master_id'] !== '') {
                                    ?>
                                    <tr sub-order-id='<?php echo $sub_test_res_cnt; ?>'
                                        class="sub_order sub_order-<?php echo $sub_test_res_cnt; ?>" id="sub_order">
                                        <?php
                                        $color = "";
                                        if ($sub_test['specification_input_type'] == "range") {
                                            $color = "#77da77";
                                        } else if ($sub_test['specification_input_type'] == "rangenm") {
                                            $color = "#0b81ff";
                                        }
                                        ?>
                                        <td style="color:<?php echo $color; ?>">
                                            Results will come here in <?php echo $sub_test['specification_unit'] ?>
                                            <input type="hidden" type="text"
                                                   name="<?php echo $sub_test['specification_name']; ?>-res"
                                                   id="<?php echo $sub_test['specification_name']; ?>-res"
                                                   value="result will come here">
                                            <input type="hidden" type="text"
                                                   name="<?php echo $sub_test['specification_name']; ?>-unit"
                                                   id="<?php echo $sub_test['specification_name']; ?>-unit"
                                                   value="<?php echo $sub_test['specification_unit'] ?>">
                                        </td>
                                    </tr>
                                    <?php
                                    $sub_test_res_cnt++;
                                }
                            }
                            ?>
                            </tr>
                            <input type="hidden" name="element_sub_order" id="element_sub_order"
                                   value="<?php echo $sub_test_cnt; ?>"/>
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
        /* echo "<pre>" . print_r($this->session->all_userdata(), true) . "<pre>";
          echo "<pre>" . print_r($t, true) . "<pre>"; */
        ?>
        <?php
        if ($t['is_review'] === '0' && $t['created_by'] === $user_id) {
            if ($t['is_review'] === '0' && $t['applied_for_confirm'] == "0" && $t['created_by'] === $user_id && $t['is_previous_confirm'] == "0" && $permissions->edit_rec == "1") {
                ?>
                <div class="col-md-10">
                    <div class="review" style="display:block !important;">
                        <label>Review</label><br><textarea rows="7" required="" readonly="" cols="100" id="review"
                                                           name="review"></textarea>
                    </div>
                </div><br>
                <div class="col-md-2">
                    <input type="button" id="send_review" class="btn btn-success btn-lg send_review"
                           style="float :right;margin-right: 100px" value="Send For Review">
                    <input type="button" id="history" data-toggle="collapse" data-target="#review_history"
                           class="btn btn-primary btn-lg history" style="float :right;margin-right: 100px"
                           value="History">
                </div>
                <?php
            } else {
                ?>
                <div class="col-md-10">
                    <div class="review">
                        <label>Review</label><br><textarea rows="7" required="" readonly="" cols="100" id="review"
                                                           name="review"></textarea>
                    </div>
                </div><br>
                <div class="col-md-2">
                    <input type="button" id="send_review" class="btn btn-success btn-lg send_review"
                           style="float :right;margin-right: 100px" value="Send For Review">
                    <input type="button" id="history" data-toggle="collapse" data-target="#review_history"
                           class="btn btn-primary btn-lg history" style="float :right;margin-right: 100px"
                           value="History">
                </div>
                <?php
            }
        }

        if ($t['is_review'] === '0' && $t['applied_for_confirm'] == "0" && $t['created_by'] !== $user_id && $t['is_previous_confirm'] == "1" && $permissions->edit_rec == "1" && $this->session->userdata('group_name') == "QA") {
            ?>
            <div class="col-md-10">
                <div class="review" style="display:block !important;">
                    <label>Review </label><br><textarea rows="7" required="" readonly="" cols="100" id="review"
                                                        name="review"></textarea>
                </div>
            </div><br>
            <div class="col-md-2">
                <input type="button" id="send_review" class="btn btn-success btn-lg send_review"
                       style="float :right;margin-right: 100px" value="Send For Review">
                <input type="button" id="history" data-toggle="collapse" data-target="#review_history"
                       class="btn btn-primary btn-lg history" style="float :right;margin-right: 100px" value="History">
            </div>
            <?php
        }

        if ($t['is_review'] === '1' && $t['created_by'] !== $user_id) {
            ?>
            <div class="col-md-10">
                <div class="review">
                    <label>Write Review </label><br><textarea rows="7" required="" cols="100" id="write_review"
                                                              class="write_review" name="review"></textarea><br>
                    <span class="help-block err_msg" style="display: none; color: #a94442;">Review Required</span>
                </div>
            </div><br>
            <div class="col-md-2">
                <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                       class="btn btn-danger btn-lg complete_review" value="Send It Back">
                <input type="button" id="send_for_approve" class="btn btn-success btn-lg send_for_approve"
                       style="float :right;margin-right: 100px" value="Send For Approval">
                <input type="button" id="history" data-toggle="collapse" data-target="#review_history"
                       class="btn btn-primary btn-lg history" style="float :right;margin-right: 100px " value="History">
            </div>
            <?php
        }
        if ($t['applied_for_confirm'] === '1' && $this->session->userdata('group_name') == "QA" && $t['created_by'] !== $user_id) {
            ?>
            <div class="col-md-10">
                <div class="review">
                    <label>Write Review </label><br><textarea rows="7" required="" cols="100" id="write_review"
                                                              class="write_review" name="review"></textarea>
                    <span class="help-block err_msg" style="display: none; color: #a94442;">Review Required</span>
                </div>
            </div><br>
            <div class="col-md-2">
                <input style=" float :right;margin-right: 100px;" type="button" id="complete_review"
                       class="btn btn-danger btn-lg complete_review" value="Send It Back">
                <input type="button" id="confirm_review" class="btn btn-success btn-lg confirm_review"
                       style="float :right;margin-right: 100px" value="Approve">
                <input type="button" id="history" data-toggle="collapse" data-target="#review_history"
                       class="btn btn-primary btn-lg history" style="float :right;margin-right: 100px " value="History">
            </div>
            <?php
        }
        ?>

        <div class="col-md-12">
            <br clear="all">
            <textarea hidden="" rows="7" readonly="" style="" cols="100" id="review_history"
                      name="review_history"></textarea>
        </div>
        <br clear="all"/>
    </section><!-- /.content -->
</div>
<style>
    .autoSuggestionsList, .result_list {
        margin: 0;
        padding: 0;
        border: 0;
        width: 100%;
    }

    .result_list {
        width: 100%;
        list-style: none;
    }

    .result_list li {
        padding: 5px;
        border: 1px solid #6c1e69;
        border-top: 0;
        cursor: pointer;

    }

    .result_list li:hover {
        background: #7fc02c;
        color: #6c1e69;
    }
</style>
<script type="text/javascript">

    $(document).ready(function () {
        var error = false;
        var element_order = parseInt($('#element_order').val()) + 1;
        var element_sub_order = parseInt($('#element_sub_order').val()) + 1;
        var msg = '1';
        var parent_msg = 1;
        var specification_id = $("#specification_id").val();

        var is_review = $('#is_review').val();
        var is_confirm = $('#is_confirm').val();
        var created_by = $('#created_by').val();
        var user_id = $('#user_id').val();
        var username = $('#username').val();
        var is_edit = $('#is_edit').val();
        var applied_for_confirm = $('#applied_for_confirm').val();
        var is_previous_confirm = $('#is_previous_confirm').val();
        var user_role = $('#user_role').val();
        var edit_permission = $('#edit_permission').val();


        function lookup(inputString) {
            if (inputString.length == 0) {
                $('#suggestions').hide();
            } else {
                $.post(site_url + "/client_specification/autocomplete/", {queryString: "" + inputString + ""}, function (data) {
                    if (data.length > 0) {
                        $('#suggestions').show();
                        $('#autoSuggestionsList').html(data);
                    }
                });
            }
        }

        function fill(thisValue) {
            $('#method_name_all').val(thisValue);
            setTimeout("$('#suggestions').hide();", 200);
        }

        $(document).ready(function () {
            $(document).on("click", ".autosuggest_value", function () {
                fill($(this).html());
            });

            $("#method_name_all").keyup(function () {
                lookup($(this).val());
            })
        })

        if (is_review === '1' && created_by === user_id) {
            $('.add_test').addClass('disabled');
            $('.test_delete').addClass('disabled');
            $('.edit_specification_master').addClass('disabled');
            $('.sub_test_delete').addClass('disabled');
            $('.send_review').addClass('disabled');
        }

        if (applied_for_confirm === '1' && created_by === user_id) {
            $('.add_test').addClass('disabled');
            $('.test_delete').addClass('disabled');
            $('.edit_specification_master').addClass('disabled');
            $('.sub_test_delete').addClass('disabled');
            $('.send_review').addClass('disabled');
        }

        if (is_confirm === '1' && created_by !== user_id) {
            $('.confirm_review').addClass('disabled');
            $('.add_test').addClass('disabled');
            $('.edit_specification_master').addClass('disabled');
            $('.test_delete').addClass('disabled');
            $('.sub_test_delete').addClass('disabled');
            $('.complete_review').addClass('disabled');
            //$('.send_review').addClass('disabled');
            $('.review').hide();
        }

        if (is_edit === '1' && edit_permission === "0" && is_previous_confirm == "1") {
            $('.edit_specification_master').addClass('disabled');
            $('.add_test').addClass('disabled');
            $('.send_review').addClass('disabled');
            $('.test_delete').addClass('disabled');
            $('.sub_test_delete').addClass('disabled');
        }


        if (is_edit === '1' && created_by !== user_id) {
            $('#confirm_review').addClass('disabled');
            $('.test_delete').addClass('disabled');
            $('.add_test').addClass('disabled');
            $('.edit_specification_master').addClass('disabled');
            $('.sub_test_delete').addClass('disabled');
        }
        if (is_confirm === '1' && user_role === "QA") {
            $('.edit_specification_master').removeClass('disabled');
            $('.add_test').removeClass('disabled');
            $('.sub_test_delete').removeClass('disabled');
            $('.test_delete').removeClass('disabled');
            $('.review').show();
        }
        if (is_edit === '1' && user_role === "QA" && created_by !== user_id) {
            $('.edit_specification_master').removeClass('disabled');
            $('.add_test').removeClass('disabled');
            $('.sub_test_delete').removeClass('disabled');
            $('.test_delete').removeClass('disabled');
            $('.review').show();
        }

        //$('.review').html('<label>Review </label><br><textarea rows ="7" readonly="" cols="152" id="review" name="review"></textarea>');
        $.ajax({
            type: 'POST',
            url: site_url + "/client_specification/get_specification_review",
            data: {
                user_id: user_id,
                specification_id: specification_id
            },
            success: function (data) {
                var data_res = $.parseJSON(data);
                var count = 1;
                if (data_res.length > 0) {
                    for (var i = 0; i < data_res.length - 1; i++) {
                        $('#review_history').append('(' + count + ') ' + data_res[i].comment + ',\n');
                        count++;
                    }
                    var data_rev = data_res.reverse();
                    if (created_by === user_id) {
                        $('#review').text(data_rev[0].comment);
                    }
                }
            }
        });


        if (created_by !== user_id && applied_for_confirm === '1') {
            $('.form-horizontal').prop("disabled", true);
            $('.test_delete').addClass('disabled');
            $('.add_test').addClass('disabled');
            $('.edit_specification_master').addClass('disabled');
            $('.sub_test_delete').addClass('disabled');
            //$('.review').html('<label>Write Review </label><br><textarea rows ="7"  cols="100" id="write_review" name="write_review"></textarea><input style=" float :right;margin-right: 100px;" type="button" id="complete_review" class="btn btn-danger btn-lg complete_review" value="Send It Back">');
        }

//        if(applied_for_confirm === '1' && created_by === user_id)
//        {
//            $('.add_test').addClass('disabled');
//            $('.test_delete').addClass('disabled');
//            $('.sub_test_delete').addClass('disabled');
//            $('.send_review').addClass('disabled');
//        }

        if (is_review === '1' && created_by !== user_id) {
            // $('#confirm_review').addClass('disabled');
            $('.form-horizontal').prop("disabled", true);
            $('.test_delete').addClass('disabled');
            $('.add_test').addClass('disabled');
            $('.edit_specification_master').addClass('disabled');
            $('.sub_test_delete').addClass('disabled');
            //$('.review').html('<label>Write Review </label><br><textarea rows ="7"  cols="100" id="write_review" name="write_review"></textarea>');
        }

        if (is_edit === '1') {
            $('#write_review').addClass('disabled');
            $('#complete_review').addClass('disabled');
        }

        $('#method_name_all').keyup(function () {
            var element_val = $.trim($(this).val());
            $(this).attr('data-id', element_val.replace(/[^a-z0-9\s]/gi, '').replace(/[_\s]/g, '-'));
        });

        $('#client').change(function () {
            var client_id = $.trim($('#client').val());
            if (client_id !== '') {
                $.ajax(
                    {
                        type: 'POST',
                        url: site_url + "/client_specification/add_time_clients_product",
                        data: {client_id: client_id},
                        success: function (data) {
//                                alert(data);
                            $('#product').html(data);
                        }
                    })
            } else {
                $('#product').html('<option value=""> - - - - - - Select Product - - - - - - </option>')
            }
        });

        $('#product,#client').change(function () {
            var product_id = $.trim($('#product').val());
            var client_id = $.trim($('#client').val());
            var specification_id = $.trim($('#specification_id').val());
            if (product_id !== '' && client_id !== '') {
                $.ajax(
                    {
                        type: 'POST',
                        url: site_url + "/client_specification/check_client_product",
                        data: {
                            product_id: product_id,
                            client_id: client_id,
                            specification_id: specification_id
                        },
                        success: function (data) {
                            if (data >= 1) {
                                $('.err_msg').show();
                                error = true;
                            } else {
                                $('.err_msg').hide();
                                error = false;
                            }
                        }
                    });
            }
        });
        $('#is_child_1').on('ifChecked', function (event) {
            $('#parent_name').removeAttr('readonly');
            $('#parent_name').val('');
            $('#method_name_all').attr('readonly', 'readonly');
        });
        $('#is_child_2').on('ifChecked', function (event) {
            $('#method_name_all').removeAttr('readonly');
            $('#parent_name').val('');
            $('#parent_name').attr('readonly', 'readonly');
        });
        if ($('#input_type').val() === 'range' || $('#input_type').val() === 'rangenm') {
            $('.maximum').show();
            $('.minimum').show();
            $('.show_text').hide();
        } else if ($('#input_type').val() === 'text') {
            $('.maximum').hide();
            $('.minimum').hide();
            $('.show_text').show();
        } else if ($('#input_type').val() === 'both') {
            $('.maximum').show();
            $('.minimum').show();
            $('.show_text').show();
        } else {
            $('.maximum').hide();
            $('.minimum').hide();
            $('.show_text').hide();
        }
        $('#input_type').change(function () {
            var input_type = $(this).val();
            if (input_type === 'range' || $('#input_type').val() === 'rangenm') {
                $('.maximum').show();
                $('.minimum').show();
                $('.show_text').hide();
            } else if (input_type === 'text') {
                $('.maximum').hide();
                $('.minimum').hide();
                $('.show_text').show();
            } else if (input_type === 'both') {
                $('.maximum').show();
                $('.minimum').show();
                $('.show_text').show();
            } else {
                $('.maximum').hide();
                $('.minimum').hide();
                $('.show_text').hide();
            }
        });
        //Red color scheme for iCheck
        $('input[type="radio"].minimal-red').iCheck({
            radioClass: 'iradio_minimal-red',
            check: function () {
                alert('Well done, Sir');
            }
        });

        $('.allow_alphanumericspace').keypress(function (e) {
            var reg_ex = new RegExp("^[a-zA-Z0-9 ]+$");
            var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
            if (reg_ex.test(str)) {
                return true;
            } else
                return false;
        });

        /* JQUERY VALIDATIONS */
        $('#add_specification').validate(
            {
                rules:
                    {
                        product: {
                            required: true
                        },
                        client_specific_reference_no: {
                            required: true
                        },
                        client_method_reference_no: {
                            required: true
                        },
                        arc_specific_reference_no: {
                            required: true
                        },
                        arc_method_reference_no: {
                            required: true
                        },
                        client: {
                            required: true
                        }
                    },
                messages:
                    {
                        product: {
                            required: "Please Select Product"
                        },
                        client_specific_reference_no: {
                            required: "Client Specific Reference No is required"
                        },
                        client_method_reference_no: {
                            required: "Client Method Reference No is required"
                        },
                        arc_specific_reference_no: {
                            required: "Specific Reference No is required"
                        },
                        arc_method_reference_no: {
                            required: "Specific Reference No is required"
                        },
                        client: {
                            required: "Please Select Client"
                        }
                    },
                highlight: function (element) {
                    $(element).closest('div').addClass('has-error');
                },
                unhighlight: function (element) {
                    $(element).closest('div').removeClass('has-error');
                },
                errorElement: 'span',
                errorClass: 'has-error',
                errorPlacement: function (error, element) {
                    if (element.parent('.input-group').length) {
                        error.insertAfter(element.parent());
                    } else {
                        error.insertAfter(element);
                    }
                }
            });

        $('#edit_specification_master').click(function () {
            if ($('#add_specification').valid() && error === false) {
                var product_id = $('#product').val();
                var client_specific_reference_no = $('#client_specific_reference_no').val();
                var client_method_reference_no = $('#client_method_reference_no').val();
                var arc_specific_reference_no = $('#arc_specific_reference_no').val();
                var arc_method_reference_no = $('#arc_method_reference_no').val();
                var client_id = $('#client').val();
                var specification_id = $('#specification_id').val();
                $.ajax(
                    {
                        type: 'POST',
                        url: site_url + "/client_specification/update_client_specification_master",
                        data: {
                            product_id: product_id,
                            client_specific_reference_no: client_specific_reference_no,
                            client_method_reference_no: client_method_reference_no,
                            arc_specific_reference_no: arc_specific_reference_no,
                            arc_method_reference_no: arc_method_reference_no,
                            client_id: client_id,
                            is_previous_confirm: is_previous_confirm,
                            specification_id: specification_id
                        },
                        success: function (data) {
                            swal({
                                title: "Success",
                                text: 'Specification saved.',
                                type: "success"
                            });
                            swal({
                                title: "Success",
                                text: "Specification saved. Do you want to submit for review?",
                                type: "warning",
                                showCancelButton: true,
                                confirmButtonColor: "#DD6B55",
                                confirmButtonText: "Yes submit for review",
                                cancelButtonText: "No, continue editing",
                                closeOnConfirm: false,
                                closeOnCancel: false
                            }, function (isConfirm) {
                                if (isConfirm) {
                                    $(".send_review").trigger("click");
                                } else {
                                    swal("Successs!", "You can continue editing", "success");
                                }
                            });


                            //$(".send_review").trigger("click");
                        }
                    });
            } else {
                return false;
            }
        });
        var arc_specific_reference_no = $.trim($('#arc_specific_reference_no').val());
        $("#add_test").on("click", function () {
            error = false;
            var is_child = $('.is_child:checked').val();

            if (is_child === 'no') {
                if ($('#method_name_all').val() === "") {
                    $('#method_name_all').parent('div').addClass('has-error');
                    if (msg === '1') {
                        $('#test_name').children('span').remove('span');
                        $('#test_name').append("<span class='help-block'>Test Name is required</span>");
                    }
                    error = true;
                } else {
                    $('#method_name_all').parent('div').removeClass('has-error');
                    $('#test_name').children('span').remove('span');
                }
            } else {
                if ($('#parent_name').val() === '') {
                    $('#parent_name').parent('div').removeClass('has-error');
                    $('#parent_name').parent('div').addClass('has-error');
                    error = true;
                } else {
                    $('#parent_name').parent('div').removeClass('has-error');
                }
            }
            if ($('#input_description').val() === "") {
                $('#test_specification').children('span').remove('span');
                $('#input_description').parent('div').addClass('has-error');
                if (msg === '1') {
                    $('#test_specification').append("<span class='help-block'>Test Specification is required</span>");
                }
                error = true;
            } else {
                $('#input_description').parent('div').removeClass('has-error');
                $('#test_specification').children('span').remove('span');
            }
            if ($('#unit_type').val() === "") {
                $('#unit').children('span').remove('span');
                $('#unit_type').parent('div').addClass('has-error');
                if (msg === '1') {
                    $('#unit').append("<span class='help-block'>Please Select Unit</span>");
                }
                error = true;
            } else {
                $('#unit_type').parent('div').removeClass('has-error');
                $('#unit').children('span').remove('span');
            }
            if ($('#input_type').val() === "range" || $('#input_type').val() === 'rangenm') {
                if ($('#minimum').val() === '') {
                    $('.minimum').children('span').remove('span');
                    $('#minimum').parent('div').addClass('has-error');
                    if (msg === '1') {
                        $('.minimum').append("<span class='help-block'>Minimum Value is required</span>");
                    }
                    error = true;
                } else {
                    $('#minimum').parent('div').removeClass('has-error');
                    $('.minimum').children('span').remove('span');
                }
                if ($('#maximum').val() === '') {
                    $('.maximum').children('span').remove('span');
                    $('#maximum').parent('div').addClass('has-error');
                    if (msg === '1') {
                        $('.maximum').append("<span class='help-block'>Maximum Value is required</span>");
                    }
                    error = true;
                } else {
                    $('#maximum').parent('div').removeClass('has-error');
                    $('.maximum').children('span').remove('span');
                }
            }
            if ($('#order').val() === '') {
                $('.order').children('span').remove('span');
                $('#order').parent('div').addClass('has-error');
                if (msg === '1') {
                    $('.order').append("<span class='help-block'>Order is required</span>");
                }
                error = true;
            } else {
                $('#order').parent('div').removeClass('has-error');
                $('.order').children('span').remove('span');
            }
            console.log(error);
            if ($('#add_specification').valid() && error === false) {
                var product_id = $('#product').val();
                var client_specific_reference_no = $('#client_specific_reference_no').val();
                var client_method_reference_no = $('#client_method_reference_no').val();
//                var arc_specific_reference_no = $('#arc_specific_reference_no').val();
                var arc_method_reference_no = $('#arc_method_reference_no').val();
                var client_id = $('#client').val();

                /* method specification master data */
                var method_name_all = $("#method_name_all").val();
                var input_description = $("#input_description").val();
                var unit_type = $("#unit_type").val();
                var is_child = $('.is_child:checked').val();
                var input_type = $("#input_type").val();
                var input_text = '';
                var minimum = '';
                var maximum = '';
                var order = $("#order").val();
                if (input_type === 'range' || $('#input_type').val() === 'rangenm') {
                    minimum = $('#minimum').val();
                    maximum = $("#maximum").val();
                } else if (input_type === 'text') {
                    input_text = $('#show_text').val();
                } else if (input_type === 'both') {
                    minimum = $('#minimum').val();
                    maximum = $("#maximum").val();
                    input_text = $('#show_text').val();
                }
                var specification_master_id = $("#specification_master_id").val();
                var data_res = '';
                var method_name = '';
                var result = $('#parent_name').val().split('--=');
                var main_parent_id = result[0];
//                alert(main_parent_id);
                var main_parent_child_count = $('#' + main_parent_id + "_desc tr").length;
                if (main_parent_child_count == 0) {
                    main_parent_child_count = 1;
                }
                element_sub_order = main_parent_child_count;

                if (is_child === 'no') {
                    $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/client_specification/update_method_specification_master",
                            data: {
                                product_id: product_id,
                                client_specific_reference_no: client_specific_reference_no,
                                client_method_reference_no: client_method_reference_no,
                                arc_specific_reference_no: arc_specific_reference_no,
                                arc_method_reference_no: arc_method_reference_no,
                                client_id: client_id,
                                is_previous_confirm: is_previous_confirm,
                                specification_id: specification_id,
                                specification_master_id: specification_master_id,
                                specification_name: method_name_all,
                                specification_description: input_description,
                                specification_unit: unit_type,
                                specification_input_type: input_type,
                                input_text: input_text,
                                maximum_val: maximum,
                                minimum_val: minimum,
                                order: order
                            },
                            success: function (data) {
//                                    alert(data);
                                data_res = $.parseJSON(data);
                                var specification_master_id = data_res.specification_id;
                                var specification_name = data_res.specification_name;
                                var div_element = '';
//                            var element_order_id = 1;
                                if (data_res.test_status === 'TRUE') {
                                    method_name = $('#method_name_all').attr('data-id');
//                                        var parent_name_value = specification_name.replace(/ /g, "-");
                                    var parent_name_value = specification_name.replace(/[^a-z0-9\s]/gi, '').replace(/[_\s]/g, '-');

                                    parent_name_value = parent_name_value + '--=' + specification_master_id;
                                    $('#specification_master_id').val(specification_master_id);
                                    $("#parent_name").append('<option value=' + parent_name_value + '>' + method_name_all + '</option>');

                                    div_element = "<tr class='element_" + element_order + "' rowspan='1'>";
                                    div_element += "<td>" + order + "</td>";
                                    div_element += "<td>" + $('#method_name_all').val() + "<button type='button' id='test_delete' class='btn btn-danger btn-sm test_delete' value='" + specification_master_id + "' title='Delete Test'>Delete</button></td>";
                                    div_element += "<td>";
                                    div_element += "<table id='" + method_name + "_desc'>";
                                    div_element += "<tbody><tr order-id='" + element_sub_order + "'><td></td>";
                                    div_element += "<td>" + input_description + "</td>";
                                    if (input_type !== '') {
                                        div_element += "<td>";
                                        if (input_type != "text") {
                                            div_element += " (Min. " + minimum + "- Max. " + maximum + ")";
                                        }
                                        div_element += "<input type='hidden' readonly='readonly' name='" + method_name + "-min' id='" + method_name + "-min' value='" + minimum + "'>";
                                        div_element += "<input type='hidden' readonly='readonly' name='" + method_name + "-max' id='" + method_name + "-max' value='" + maximum + "'>";
                                        div_element += "</td>"
                                    } else {
                                        div_element += "<td>";
                                        if (input_type != "text") {
                                            div_element += " (Min. " + minimum + "- Max. " + maximum + ")";
                                        }
                                        div_element += "<input type='hidden' readonly='readonly' name='" + method_name + "-min' id='" + method_name + "-min' >";
                                        div_element += "<input type='hidden' readonly='readonly' name='" + method_name + "-max' id='" + method_name + "-max' >";
                                        div_element += "</td>"

                                    }
                                    div_element += "</tr></tbody></table>";
                                    div_element += "</td>";
                                    div_element += "<td>";
                                    div_element += "<table id='" + method_name + "_res'>";
                                    div_element += "<tbody><tr order-id='" + element_sub_order + "'>";
                                    div_element += "<td> result will come here in " + $('#unit_type').find('option:selected').attr('short_name');
                                    div_element += "<input type='hidden' readonly='readonly' name='" + method_name + "-res' id='" + method_name + "-res' value='result will come here'>";
                                    div_element += "<td><input type='hidden' readonly='readonly' name='" + method_name + "-unit' id='" + method_name + "-unit' value='" + $('#unit_type').find('option:selected').attr('short_name') + "'>"
                                    div_element += "</td>";
                                    div_element += "</tr></tbody></table>";
                                    div_element += "</td>";

                                    div_element += "</tr>";
                                    $('.methods_data').append(div_element);
                                    element_order++;
                                    swal({
                                        title: "Success",
                                        text: 'Specification master saved.',
                                        type: "success"
                                    });
                                } else {
                                    swal({
                                        title: "Error",
                                        text: 'The test name already exists.',
                                        type: "error"
                                    }, function () {

//                                            window.location.href = window.location.href;
                                    });
                                }
                            }
                        });
                } else if (is_child === 'yes') {
                    method_name = $('#parent_name').val();

                    method_name = method_name.slice(0, method_name.indexOf("--="));
                    var new_speci_master = $('#parent_name').val().split('--=');
                    var new_speci = new_speci_master[1];
                    var div_sub_element = '';
                    var div_element = '';
                    $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/client_specification/add_method_specification_child_master",
                            data: {
                                specification_master_id: new_speci,
                                specification_id: $('#specification_id').val(),
                                specification_name: method_name_all,
                                specification_description: input_description,
                                specification_unit: unit_type,
                                specification_input_type: input_type,
                                is_previous_confirm: is_previous_confirm,
                                arc_specific_reference_no: arc_specific_reference_no,
                                input_text: input_text,
                                maximum_val: maximum,
                                minimum_val: minimum
                            },
                            success: function (data) {
                                //alert(data);
//                                    location.reload();
                                div_element = "<tr order-id='" + element_sub_order + "'>";
                                div_element += "<td><button type='button' id='sub_test_delete' class='btn btn-primary btn-xs sub_test_delete' value='" + data + "' title='Delete Sub Test'><span class='glyphicon glyphicon-trash'></span></button></td>";
                                div_element += "<td>" + $("#input_description").val() + "</td>";
                                div_element += "<td>";
                                if (input_type != "text") {
                                    div_element += " (Min. " + $("#minimum").val() + "- Max. " + $("#maximum").val() + ")";
                                } else
                                    div_element += "<input readonly='readonly' type='hidden' name='" + method_name + "_min' id='" + method_name + "_min' value='" + $("#minimum").val() + "'>";
                                div_element += "<td><input readonly='readonly' type='hidden' name='" + method_name + "_max' id='" + method_name + "_max' value='" + $("#maximum").val() + "'>"
                                div_element += "</td>";
                                div_element += "</tr>";
                                div_sub_element = "<tr sub-order-id='" + element_sub_order + "' class='sub_order sub_order-" + element_sub_order + "'>";

                                div_sub_element += "<td> result will come here in " + $("#unit_type").find('option:selected').attr('short_name');

                                div_sub_element += "<input readonly='readonly' type='hidden' name='" + method_name + "_res' id='" + method_name + "_res' value='result will come here'>";
                                div_sub_element += "<td><input readonly='readonly' type='hidden' name='" + $("#unit_type").val() + "_unit' id='" + $("#unit_type").val() + "_unit' value='" + $("#unit_type").find('option:selected').attr('short_name') + "'>";
                                div_sub_element += "</td>";
                                div_sub_element += "</tr>";
                                element_sub_order++;
                                console.log(method_name);
                                $('#' + method_name + '_desc').append(div_element);
                                $('#' + method_name + '_res').append(div_sub_element);
                                swal({
                                    title: "Success",
                                    text: 'Specification master saved.',
                                    type: "success"

                                }, function () {

//                                        window.location.href = window.location.href;
                                });
                            }
                        });
                }
            } else
                return false;
        });

        $(document).on('click', '.test_delete', function () {
            var obj = $(this);
            var specification_master_id = $(this).val();
            var specification_id = $('#specification_id').val();
//            var arc_specific_reference_no = $('#arc_specific_reference_no').val();
            var is_previous_confirm = $('#is_previous_confirm').val();
            $.ajax(
                {
                    type: 'POST',
                    url: site_url + "/client_specification/delete_method_specification_master",
                    data: {
                        'specification_id': specification_id,
                        'specification_master_id': specification_master_id,
                        'arc_specific_reference_no': arc_specific_reference_no,
                        'is_previous_confirm': is_previous_confirm
                    },
                    success: function (data) {
//                            alert(data);
                        var data_res = $.parseJSON(data);
                        for (var i = 0; i < data_res.length; i++)    //for (var i in data_res)
                        {
                            var specification_master_id = data_res[i].specification_master_id;
                            var specification_name = data_res[i].specification_name;
                        }
                        var parent_name_value = specification_name.replace(/ /g, "-");
                        parent_name_value = parent_name_value + '--=' + specification_master_id;

                        $("#parent_name option").each(function () {
                            var parent_val = $(this).val();
                            if (parent_val === parent_name_value) {
                                $(this).remove();
                            }
                        });
                        obj.closest('tr').remove();
                        swal({
                            title: "Success",
                            text: 'Test deleted successfully.',
                            type: "success"
                        });
                    }
                });
        });

        $(document).on('click', '.sub_test_delete', function () {
            var obj = $(this);
            var specification_child_master_id = $(this).val();
            var specification_id = $('#specification_id').val();
//            var arc_specific_reference_no = $('#arc_specific_reference_no').val();
            var is_previous_confirm = $('#is_previous_confirm').val();
            $.ajax(
                {
                    type: 'POST',
                    url: site_url + "/client_specification/delete_method_specification_child_master",
                    data: {
                        'specification_id': specification_id,
                        'specification_child_master_id': specification_child_master_id,
                        'arc_specific_reference_no': arc_specific_reference_no,
                        'is_previous_confirm': is_previous_confirm
                    },
                    success: function (data) {
                        var delete_order_id = obj.closest('tr').attr('order-id');
                        var a = obj.closest('table').parent('td').next('td').find('.sub_order-' + delete_order_id).remove();
                        obj.closest('tr').remove();
                        swal({
                            title: "Success",
                            text: 'Sub test deleted successfully.',
                            type: "success"
                        });
                    }
                });
        });

        $(document).on('click', '.send_review', function () {
            var specification_id = $('#specification_id').val();
//            var arc_specific_reference_no = $('#arc_specific_reference_no').val();
            var is_previous_confirm = $('#is_previous_confirm').val();
            $.ajax(
                {
                    type: 'POST',
                    url: site_url + "/client_specification/send_specification_review",
                    data: {
                        'specification_id': specification_id,
                        'arc_specific_reference_no': arc_specific_reference_no,
                        'is_previous_confirm': is_previous_confirm
                    },
                    success: function (data) {
                        swal({
                            title: "Success",
                            text: 'Request sent for review successfully.',
                            type: "success"
                        }, function () {

                            setTimeout(function () {
                                window.location.href = "<?php echo base_url('client_specification'); ?>";
                            }, 2000);
                        });
                        $('.form-horizontal').children().attr('disabled', 'disabled');
                        $('.send_review').addClass('disabled');
                        $('.add_test').addClass('disabled');
                        $('.test_delete').addClass('disabled');
                        $('.sub_test_delete').addClass('disabled');


                    }
                });


        });
        $(document).on('click', '.complete_review', function () {
            var review = $('#write_review').val();
//            var arc_specific_reference_no = $('#arc_specific_reference_no').val();
            var is_previous_confirm = $('#is_previous_confirm').val();
            if (review !== '') {
                $.ajax(
                    {
                        type: 'POST',
                        url: site_url + "/client_specification/send_it_back_specification",
                        data: {
                            'specification_id': specification_id,
                            'review': review,
                            'arc_specific_reference_no': arc_specific_reference_no,
                            'is_previous_confirm': is_previous_confirm
                        },
                        success: function (data) {
                            swal({
                                title: "Success",
                                text: 'Review sent successfully.',
                                type: "success"
                            }, function () {

                                setTimeout(function () {
                                    window.location.href = "<?php echo base_url('client_specification'); ?>";
                                }, 2000);
                            });
                            $('.confirm_review').addClass('disabled');
                            $('.add_test').addClass('disabled');
                            $('.test_delete').addClass('disabled');
                            $('.sub_test_delete').addClass('disabled');
                            $('.complete_review').addClass('disabled');
                            $('.send_for_approve').addClass('disabled');
                        }
                    });
            } else {
                $('.err_msg').show();
            }
        });

        $(document).on('click', '.confirm_review', function () {
            var review = $('#write_review').val();
            if (review !== '') {
                if (is_previous_confirm === '1') {
                    swal({
                            title: "Are you sure?",
                            text: "You want to create new version?",
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#DD6B55",
                            confirmButtonText: "Yes create new version",
                            closeOnConfirm: false,
                            cancelButtonText: "Don't create"
                        },
                        function (is_confirm) {
                            if (is_confirm) {
                                $.ajax(
                                    {
                                        type: 'POST',
                                        url: site_url + "/client_specification/confirm_specification_review",
                                        data: {
                                            'specification_id': specification_id,
                                            'approved_by': username,
                                            'review': review,
                                            'arc_specific_reference_no': arc_specific_reference_no
                                        },
                                        success: function (data) {
                                            swal({
                                                title: "Success",
                                                text: 'Review confirmed successfully.',
                                                type: "success"
                                            }, function () {

                                                setTimeout(function () {
                                                    window.location.href = "<?php echo base_url('client_specification'); ?>";
                                                }, 2000);
                                            });
                                            $('.confirm_review').addClass('disabled');
                                            $('.add_test').addClass('disabled');
                                            $('.test_delete').addClass('disabled');
                                            $('.sub_test_delete').addClass('disabled');
                                            $('.complete_review').addClass('disabled');
                                            $('.send_for_approve').addClass('disabled');

                                        }
                                    });
                            } else {
                                $.ajax(
                                    {
                                        type: 'POST',
                                        url: site_url + "/client_specification/no_new_version",
                                        data: {
                                            'specification_id': specification_id,
                                            'approved_by': username,
                                            'review': review,
                                            'arc_specific_reference_no': arc_specific_reference_no
                                        },
                                        success: function (data) {
                                            swal({
                                                title: "Success",
                                                text: 'Data saved in old version.',
                                                type: "success"
                                            }, function () {

                                                setTimeout(function () {
                                                    window.location.href = "<?php echo base_url('client_specification'); ?>";
                                                }, 2000);
                                            });
                                            $('.confirm_review').addClass('disabled');
                                            $('.add_test').addClass('disabled');
                                            $('.test_delete').addClass('disabled');
                                            $('.sub_test_delete').addClass('disabled');
                                            $('.complete_review').addClass('disabled');
                                            $('.send_for_approve').addClass('disabled');

                                        }
                                    });
                            }
                        });
                } else {
                    $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/client_specification/no_new_version",
                            data: {
                                'specification_id': specification_id,
                                'approved_by': username,
                                'review': review,
                                'arc_specific_reference_no': arc_specific_reference_no
                            },
                            success: function (data) {
                                swal({
                                    title: "Success",
                                    text: 'Review confirmed successfully.',
                                    type: "success"
                                }, function () {

                                    setTimeout(function () {
                                        window.location.href = "<?php echo base_url('client_specification'); ?>";
                                    }, 2000);
                                });
                                $('.confirm_review').addClass('disabled');
                                $('.add_test').addClass('disabled');
                                $('.test_delete').addClass('disabled');
                                $('.sub_test_delete').addClass('disabled');
                                $('.complete_review').addClass('disabled');
                                $('.send_for_approve').addClass('disabled');

                            }
                        });
                }
            } else {
                $('.err_msg').show();
            }
        });
        $(document).on('click', '.send_for_approve', function () {
            var review = $('#write_review').val();
//            var arc_specific_reference_no = $('#arc_specific_reference_no').val();
            if (review !== '') {
                $.ajax(
                    {
                        type: 'POST',
                        url: site_url + "/client_specification/send_specification_for_approve",
                        data: {
                            'specification_id': specification_id,
                            'review': review,
                            'arc_specific_reference_no': arc_specific_reference_no
                        },
                        success: function (data) {
                            swal({
                                title: "Success",
                                text: 'Specification sent for approval successfully.',
                                type: "success"
                            }, function () {

                                setTimeout(function () {
                                    window.location.href = "<?php echo base_url('client_specification'); ?>";
                                }, 2000);
                            });
                            $('.confirm_review').addClass('disabled');
                            $('.add_test').addClass('disabled');
                            $('.test_delete').addClass('disabled');
                            $('.sub_test_delete').addClass('disabled');
                            $('.complete_review').addClass('disabled');
                            $('.send_for_approve').addClass('disabled');
                        }
                    });
            } else {
                $('.err_msg').parent('div').find('write_review').addClass('error');
                $('.err_msg').show();
            }
        });
    });
</script>