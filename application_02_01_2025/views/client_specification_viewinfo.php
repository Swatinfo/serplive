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
                        <input type="hidden" id='applied_for_confirm' value="<?php echo $return_data['applied_for_confirm']; ?>">
                        <input type="hidden" id='is_previous_confirm' value="<?php echo $return_data['is_previous_confirm']; ?>">
                        <input type="hidden" id='edit_permission' value="<?php echo $permissions->edit_rec; ?>">
                        <input type="hidden" id='user_role' value="<?php echo $this->session->userdata('group_name'); ?>">
                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="Reference No.">Ref. No</label>
                            <div class="col-md-8">
                                <input readonly="readonly" id="arc_reference_no" name="arc_reference_no" type="text" placeholder="Ref. No" class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="batch">Batch</label>  
                            <div class="col-md-8">
                                <input readonly="readonly" id="batch" name="batch" type="text" placeholder="Batch No" class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="expiry_date">Expiry Date on pack</label>  
                            <div class="col-md-8">
                                <input readonly="readonly" id="expiry_date" name="expiry_date" type="text" placeholder="Expiry Date" class="form-control input-md">

                            </div>
                        </div>


                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="sample_receipt">Sample Receipt</label>  
                            <div class="col-md-8">
                                <input readonly="readonly" id="sample_receipt" name="sample_receipt" type="text" placeholder="Sample Receipt No." class="form-control input-md">

                            </div>
                        </div>
                        <!-- Text input-->
                        <div class="form-group">

                            <label class="col-md-4 control-label" for="client_specific_reference_no">Client Specific Reference No</label>  
                            <div class="col-md-8">
                                <input id="client_specific_reference_no" value="<?php echo $return_data['client_specific_reference_no']; ?>" name="client_specific_reference_no" type="text" placeholder="Client Specific Reference No." class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="client_method_reference_no">Client Method Reference No</label>  
                            <div class="col-md-8">
                                <input id="client_method_reference_no" value="<?php echo $return_data['client_method_reference_no']; ?>" name="client_method_reference_no" type="text" placeholder="Client Method Reference No." class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="arc_specific_reference_no">Specific Reference No.</label>  
                            <div class="col-md-8">
                                <input id="arc_specific_reference_no" value="<?php echo $return_data['arc_specific_reference_no']; ?>" name="arc_specific_reference_no" type="text" placeholder="Specific Reference No." class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="arc_method_reference_no">Method Reference No.</label>  
                            <div class="col-md-8">
                                <input id="arc_method_reference_no" value="<?php echo $return_data['arc_method_reference_no']; ?>" name="arc_method_reference_no" type="text" placeholder="Method Reference No." class="form-control input-md">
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
                            <br />
                            <button type="button" style="float: left;margin-top: 10px;padding: 10px;" id="edit_specification_master" class="edit_specification_master btn btn-success">Edit Specification</button>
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
                    <input type="text" id="method_name_all" class="form-control allow_alphanumericspace" value="<?php echo $t['specification_name']; ?>" data-id="<?php echo str_replace(' ', '-', $t['specification_name']); ?>" >
                    <div id="suggestions">
                        <!-- <img src="<?= config_item('dir_img') ?>upArrow.png"> -->
                        <div class="autoSuggestionsList" id="autoSuggestionsList">    
                        </div>
                    </div>
                    <input type="hidden" id="specification_master_id" class="form-control" value="<?php echo $t['specification_master_id']; ?>">
                </div>
                <div class="form-group" id="test_specification">
                    <label>Test Specification</label>
                    <input type="text" name="input_description" id="input_description" class="form-control" value="<?php echo $t['specification_description']; ?>">
                </div>
                <div class="form-group" id="unit">

                    <label>Unit</label>
                    <select name="unit_type" id="unit_type" class="form-control">

                        <option value=""> - - - - - - Select Unit - - - - - - </option>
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
                        <input type="radio" name="is_child"  id="is_child_1" value="yes" class="minimal-red is_child"> Yes
                    </label>
                    <label>
                        <input type="radio" name="is_child" id="is_child_2" value="no" class="minimal-red is_child" checked> No
                    </label>
                    <select readonly="readonly" name="parent_name" id="parent_name" class="form-control" style="display: inline-block;width: 50%;margin-left: 10px;">
                        <option value=""> - - - - - - Select Parent - - - - - - </option>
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
                <input type="hidden" name="specification_id" id="specification_id" value="<?php echo $return_data['specification_id']; ?>" />
                <input type="hidden" name="element_order" id="element_order" value="<?php echo sizeof($return_data['tests']); ?>" />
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

                <div class="form-group show_text" style="display: none;" >
                    <label>Text Description</label>
                    <?php
                    if ($t['input_text'] == '') {
                        $input_text = '';
                    } else {
                        $input_text = $t['input_text'];
                    }
                    ?>
                    <input type="text" id="show_text" name="show_text" value="<?php echo $input_text; ?>" class="form-control">
                </div>
                <div class = "form-group minimum" style = "display: none;" >
                    <label>Minimum Value</label>
                    <?php
                    if ($t['minimum_val'] == '0') {
                        $min_val = '0';
                    } else {
                        $min_val = $t['minimum_val'];
                    }
                    ?>
                    <input type = "number" id = "minimum" name = "minimum" value="<?php echo $min_val; ?>" class = "form-control number" min="1">
                </div>
                <div class = "form-group maximum" style = "display: none;" >
                    <label>Maximum Value</label>
                    <?php
                    if ($t['maximum_val'] == '0') {
                        $max_val = '0';
                    } else {
                        $max_val = $t['maximum_val'];
                    }
                    ?>
                    <input type = "number" id = "maximum" name = "maximum" value="<?php echo $max_val; ?>" class = "form-control number" min="1">
                </div>
                <div class="form-group order" >
                    <label>Order</label>
                    <input type="text" id="order" name="order" value="<?php echo $t['order']; ?>" class="form-control number" value="1">
                </div>

            </div>
            <div class = "col-md-12">
                <button type="button" style="float:right;" id="add_test" class = "add_test btn btn-success" >Add Test</button>
                <div class = "col-md-11">
                    <a href="<?php echo site_url('/client_specification'); ?>"><button type="button" style="float:right;" class = "btn btn-info" >Back</button></a>
                </div>
            </div>
        </div>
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
                                    <button type="button" id="test_delete" class="btn btn-danger btn-sm test_delete" value="<?php echo $test['specification_master_id']; ?>" title="Delete Test">Delete</button>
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
                                                    <input type="hidden" type="text" name="<?php echo $test['specification_name']; ?>-min" id="<?php echo $test['specification_name']; ?>-min" value="<?php echo $test['minimum_val'] ?>">
                                                    <input type="hidden" type="text" name="<?php echo $test['specification_name']; ?>-max" id="<?php echo $test['specification_name']; ?>-max" value="<?php echo $test['maximum_val'] ?>">
                                                </td>
                                            </tr>
                                            <?php
                                            $sub_test_cnt = 1;
                                            foreach ($test['sub_tests'] as $sub_test) {
                                                if ($sub_test['child_specification_master_id'] !== '') {
                                                    ?>
                                                    <tr order-id='<?php echo $sub_test_cnt; ?>'>
                                                        <td data-index-id="spec_<?php echo $sub_test_cnt; ?>"><button type="button" id="sub_test_delete" class="btn btn-primary btn-xs sub_test_delete" value="<?php echo $sub_test['child_specification_master_id']; ?>" title="Delete Sub Test"><span class="glyphicon glyphicon-trash"></span></button></td>
                                                        <td><?php echo $sub_test['specification_description']; ?></td>
                                                        <td>
                                                            <?php if ($sub_test['specification_input_type'] != "text") { ?>
                                                                &nbsp; (Min. <?php echo $sub_test['minimum_val'] ?> - Max. <?php echo $sub_test['maximum_val'] ?>)
                                                            <?php } ?>
                                                            <input type="hidden" type="text" name="<?php echo $sub_test['specification_name']; ?>-min" id="<?php echo $sub_test['specification_name']; ?>-min" value="<?php echo $sub_test['minimum_val'] ?>">
                                                            <input type="hidden" type="text" name="<?php echo $sub_test['specification_name']; ?>-max" id="<?php echo $sub_test['specification_name']; ?>-max" value="<?php echo $sub_test['maximum_val'] ?>">
                                                        </td>
                                                <input type="hidden" id="last_sub_order_id" value="<?php echo $sub_test_cnt; ?>">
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
                                                    <input type="hidden" type="text" name="<?php echo $test['specification_name']; ?>-res" id="<?php echo $test['specification_name']; ?>-res" value="result will come here">
                                                    <input type="hidden" type="text" name="<?php echo $test['specification_name']; ?>-unit" id="<?php echo $test['specification_name']; ?>-unit" value="<?php echo $test['specification_unit'] ?>">
                                                </td>
                                            </tr>
                                            <?php
                                            $sub_test_res_cnt = 1;
                                            foreach ($test['sub_tests'] as $sub_test) {
//                                                print_r($sub_test);
                                                if ($sub_test['child_specification_master_id'] !== '') {
                                                    ?>
                                                    <tr sub-order-id='<?php echo $sub_test_res_cnt; ?>' class="sub_order sub_order-<?php echo $sub_test_res_cnt; ?>" id="sub_order">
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
                                                            <input type="hidden" type="text" name="<?php echo $sub_test['specification_name']; ?>-res" id="<?php echo $sub_test['specification_name']; ?>-res" value="result will come here">
                                                            <input type="hidden" type="text" name="<?php echo $sub_test['specification_name']; ?>-unit" id="<?php echo $sub_test['specification_name']; ?>-unit" value="<?php echo $sub_test['specification_unit'] ?>">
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
        /* echo "<pre>" . print_r($this->session->all_userdata(), true) . "<pre>";
          echo "<pre>" . print_r($t, true) . "<pre>"; */
        ?>
        <?php
        if ($t['is_review'] === '0' && $t['created_by'] === $user_id) {
            if ($t['is_review'] === '0' && $t['applied_for_confirm'] == "0" && $t['created_by'] === $user_id && $t['is_previous_confirm'] == "0" && $permissions->edit_rec == "1") {
                ?>
                <div class="col-md-10">
                    <div class="review" style="display:block !important;">
                        <label>Review</label><br><textarea  rows ="7" required="" readonly="" cols="100" id="review" name="review"></textarea>
                    </div>
                </div><br>
                <div class="col-md-2">
                    <input type="button" id="send_review" class="btn btn-success btn-lg send_review" style="float :right;margin-right: 100px" value="Send For Review">
                    <input type="button" id="history" data-toggle="collapse" data-target="#review_history" class="btn btn-primary btn-lg history" style="float :right;margin-right: 100px" value="History">
                </div>
                <?php
            } else {
                ?>
                <div class="col-md-10">
                    <div class="review">
                        <label>Review</label><br><textarea rows ="7" required="" readonly="" cols="100" id="review" name="review"></textarea>
                    </div>
                </div><br>
                <div class="col-md-2">
                    <input type="button" id="send_review" class="btn btn-success btn-lg send_review" style="float :right;margin-right: 100px" value="Send For Review">
                    <input type="button" id="history" data-toggle="collapse" data-target="#review_history" class="btn btn-primary btn-lg history" style="float :right;margin-right: 100px" value="History">
                </div>
                <?php
            }
        }

        if ($t['is_review'] === '0' && $t['applied_for_confirm'] == "0" && $t['created_by'] !== $user_id && $t['is_previous_confirm'] == "1" && $permissions->edit_rec == "1" && $this->session->userdata('group_name') == "QA") {
            ?>
            <div class="col-md-10">
                <div class="review" style="display:block !important;">
                    <label>Review </label><br><textarea  rows ="7" required="" readonly="" cols="100" id="review" name="review"></textarea>
                </div>
            </div><br>
            <div class="col-md-2">
                <input type="button" id="send_review" class="btn btn-success btn-lg send_review" style="float :right;margin-right: 100px" value="Send For Review">
                <input type="button" id="history" data-toggle="collapse" data-target="#review_history" class="btn btn-primary btn-lg history" style="float :right;margin-right: 100px" value="History">
            </div>
            <?php
        }

        if ($t['is_review'] === '1' && $t['created_by'] !== $user_id) {
            ?>
            <div class="col-md-10">
                <div class="review">
                    <label>Write Review </label><br><textarea rows ="7" required="" cols="100" id="write_review" class="write_review" name="review"></textarea><br>
                    <span class="help-block err_msg" style="display: none; color: #a94442;">Review Required</span>
                </div>
            </div><br>
            <div class="col-md-2">
                <input style=" float :right;margin-right: 100px;" type="button" id="complete_review" class="btn btn-danger btn-lg complete_review" value="Send It Back">
                <input type="button" id="send_for_approve" class="btn btn-success btn-lg send_for_approve" style="float :right;margin-right: 100px" value="Send For Approval">
                <input type="button" id="history" data-toggle="collapse" data-target="#review_history" class="btn btn-primary btn-lg history" style="float :right;margin-right: 100px " value="History">
            </div>
            <?php
        }
        if ($t['applied_for_confirm'] === '1' && $this->session->userdata('group_name') == "QA" && $t['created_by'] !== $user_id) {
            ?>
            <div class="col-md-10">
                <div class="review">
                    <label>Write Review </label><br><textarea rows ="7" required="" cols="100" id="write_review" class="write_review" name="review"></textarea>
                    <span class="help-block err_msg" style="display: none; color: #a94442;">Review Required</span>
                </div>
            </div><br>
            <div class="col-md-2">
                <input style=" float :right;margin-right: 100px;" type="button" id="complete_review" class="btn btn-danger btn-lg complete_review" value="Send It Back">
                <input type="button" id="confirm_review" class="btn btn-success btn-lg confirm_review" style="float :right;margin-right: 100px" value="Approve">
                <input type="button" id="history" data-toggle="collapse" data-target="#review_history" class="btn btn-primary btn-lg history" style="float :right;margin-right: 100px " value="History">
            </div>
            <?php
        }
        ?>

        <div class="col-md-12">
            <br clear="all">
            <textarea hidden="" rows ="7" readonly="" style="" cols="100" id="review_history" name="review_history"></textarea>
        </div>
        <br clear="all" />
    </section><!-- /.content -->
</div>
<style>
    .autoSuggestionsList, .result_list {
        margin:0;
        padding:0;
        border:0;
        width:100%;
    }

    .result_list {
        width:100%;
        list-style:none;
    }

    .result_list li {
        padding:5px;
        border:1px solid #6c1e69;
        border-top:0;
        cursor: pointer;

    }

    .result_list li:hover {
        background:#7fc02c;
        color:#6c1e69;
    }
</style>
<script type="text/javascript">

    $(document).ready(function () {

        $('.add_test').addClass('disabled');
        $('.test_delete').addClass('disabled');
        $('.edit_specification_master').addClass('disabled');
        $('.sub_test_delete').addClass('disabled');
        $('.send_review').addClass('disabled');

    });
</script>