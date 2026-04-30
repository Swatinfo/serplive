<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Create Specification and Worksheet
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="form-horizontal">
            <form id="add_specification" method="post" accept-charset="utf-8">
                <fieldset>
                    <div style="display:none;"></div>
                    <legend>Add Specification</legend>
                    <div class="col-md-7">
                        <!-- Select Basic -->

                        <div class="form-group">
                            <label class="col-md-4 control-label" for="client">Client</label>
                            <div class="col-md-8">
                                <select id="client" name="client" class="form-control">
                                    <option value=" "> - - - - - - Select Client - - - - - - - </option>
                                    <?php
                                    foreach ($clients as $c) {
                                        echo '<option value=' . $c->id . '>' . $c->client_code . ' - ' . $c->name . '</option>';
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
                                    <option value=""> - - - - - - Select Product - - - - - - </option>
                                    <?php
//                                    foreach ($client_product as $cp) {
//                                        echo '<option value=' . $cp->id . '>' . $cp->product_code . ' - ' . $cp->name . '</option>';
//                                    }
                                    ?>
                                </select>
                                <span class="help-block err_msg" style="display: none; color: #a94442;">Product Already Available With this Client</span>
                            </div>
                        </div>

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
                                <input id="client_specific_reference_no" name="client_specific_reference_no" type="text" placeholder="Client Specific Reference No." class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="client_method_reference_no">Client Method Reference No</label>  
                            <div class="col-md-8">
                                <input id="client_method_reference_no" name="client_method_reference_no" type="text" placeholder="Client Method Reference No." class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="arc_specific_reference_no">Specific Reference No.</label>  
                            <div class="col-md-8">
                                <input id="arc_specific_reference_no" name="arc_specific_reference_no" type="text" placeholder="Specific Reference No." class="form-control input-md">
                            </div>
                        </div>

                        <!-- Text input-->
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="arc_method_reference_no">Method Reference No.</label>  
                            <div class="col-md-8">
                                <input id="arc_method_reference_no" name="arc_method_reference_no" type="text" placeholder="Method Reference No." class="form-control input-md">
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
                        </div>
                    </div>
                </fieldset>
            </form>
        </div>
        <div class="skeleton_content">
            <div class="col-md-6">
                <div class="form-group" id="test_name">
                    <label>Test Name</label>
                    <input type="text" id="method_name_all" class="form-control allow_alphanumericspace" value="<?php // echo $record['specification_name'];                                              ?>">
                    <div id="suggestions">
                       <!-- <img src="<?= config_item('dir_img') ?>upArrow.png"> -->
                        <div class="autoSuggestionsList" id="autoSuggestionsList">    
                        </div>
                    </div>
                    <input type="hidden" id="specification_master_id" class="form-control allow_alphanumericspace" value="<?php // echo $record['specification_master_id'];                                              ?>">
                </div>
                <div class="form-group" id="test_specification">
                    <label>Test Specification</label>
                    <input type="text" name="input_description" id="input_description" class="form-control" value="<?php // echo $record['specification_description'];                                              ?>">
                </div>
                <div class="form-group" id="unit">
                    <label>Unit</label>
                    <select name="unit_type" id="unit_type" class="form-control">
                        <option value=""> - - - - - - Select Unit - - - - - - </option>
                        <!--<option value="no_unit">Not Applicable</option>-->
                        <?php
                        foreach ($units as $u) {
                            echo '<option value=' . $u->id . ' short_name=' . $u->short_name . '>' . $u->short_name . ' - ' . $u->full_name . '</option>';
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
                        <input type="radio" name="is_child" id="is_child_2" value="no" class="minimal-red is_child"> No
                    </label>
                    <select readonly="readonly" name="parent_name" id="parent_name" class="form-control" style="display: inline-block;width: 50%;margin-left: 10px;">
                        <option value=""> - - - - - - Select Parent - - - - - - </option>
                    </select>
                </div>
                <input type="hidden" name="specification_id" id="specification_id" value="" />
                <input type="hidden" name="specification_master_id" id="specification_master_id" value="" />
                <div class="form-group">
                    <label>Input type</label>
                    <select name="input_type" id="input_type" class="form-control">
                        <option value="">Select Input type</option>
                        <option value="text">Text</option>
                        <option value="range">Range</option>
                        <option value='rangenm'>Range + Not More Than</option>
                        <option value="both">Both</option>
                    </select>
                </div>

                <div class="form-group show_text" style="display: none;" >
                    <label>Text Description</label>
                    <input type="text" id="show_text" name="show_text" class="form-control">
                </div>
                <div class = "form-group minimum" style = "display: none;" >
                    <label>Minimum Value</label>
                    <input type = "number" id = "minimum" name = "minimum" class = "form-control number" min="1">
                </div>
                <div class = "form-group maximum" style = "display: none;" >
                    <label>Maximum Value</label>
                    <input type = "number" id = "maximum" name = "maximum" class = "form-control number" min="1">
                </div>
                <div class="form-group order" >
                    <label>Order</label>
                    <input type="text" id="order" name="order" class="form-control number" value="1">
                </div>
            </div>
            <div class = "col-md-12">
                <input type="hidden" name="created_by" id="created_by" value="<?php echo $this->session->userdata('id'); ?>"/>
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
                </tbody>
            </table>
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

    $(document).ready(function ()
    {
        var error = false;
        $('#is_child_2').attr('checked', true);
        $('#is_child_1').removeAttr('checked');
        $('#method_name_all').removeAttr('readonly', 'readonly');
        var element_order = 1;
        var element_sub_order = 1;
        var msg = '1';
        var parent_msg = 1;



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



        $('#method_name_all').keyup(function () {
            var element_val = $.trim($(this).val());
            $(this).attr('data-id', element_val.replace(/[^a-z0-9\s]/gi, '').replace(/[_\s]/g, '-'));
        });

        $('#client').change(function ()
        {
            var client_id = $.trim($('#client').val());
            if (client_id !== '')
            {
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/client_specification/add_time_clients_product",
                            data: {client_id: client_id},
                            success: function (data)
                            {
//                                alert(data);
                                $('#product').html('<option value=""> - - - - - - Select Product - - - - - - </option>');
                                $('#product').append(data);
                            }
                        })
            }
            else
            {
                $('#product').html('<option value=""> - - - - - - Select Product - - - - - - </option>')
            }
        });

        $('#product,#client').change(function ()
        {
            var product_id = $.trim($('#product').val());
            var client_id = $.trim($('#client').val());
            if (product_id !== '' && client_id !== '')
            {
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/client_specification/check_client_product",
                            data: {
                                product_id: product_id,
                                client_id: client_id,
                            },
                            success: function (data)
                            {
                                if (data >= 1)
                                {
                                    $('.err_msg').show();
                                    error = true;
                                }
                                else
                                {
                                    $('.err_msg').hide();
                                    error = false;
                                }
                            }
                        })
            }
        });
        $('#is_child_1').on('ifChecked', function (event)
        {
            $('#parent_name').removeAttr('readonly');
            $('#parent_name').val('');
            $('#method_name_all').attr('readonly', 'readonly');
        });
        $('#is_child_2').on('ifChecked', function (event)
        {
            $('#method_name_all').removeAttr('readonly');
            $('#parent_name').val('');
            $('#parent_name').attr('readonly', 'readonly');
        });

        $('#input_type').change(function ()
        {
            var input_type = $(this).val();
            if (input_type === 'range' || input_type === 'rangenm')
            {
                $('.maximum').show();
                $('.minimum').show();
                $('.show_text').hide();
            }
            else if (input_type === 'text')
            {
                $('.maximum').hide();
                $('.minimum').hide();
                $('.show_text').show();
            }
            else if (input_type === 'both')
            {
                $('.maximum').show();
                $('.minimum').show();
                $('.show_text').show();
            }
            else
            {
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

        $('.allow_alphanumericspace').keypress(function (e)
        {
            var reg_ex = new RegExp("^[a-zA-Z0-9 ]+$");
            var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
            if (reg_ex.test(str))
            {
                return true;
            }
            else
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
                    highlight: function (element)
                    {
                        $(element).closest('div').addClass('has-error');
                    },
                    unhighlight: function (element)
                    {
                        $(element).closest('div').removeClass('has-error');
                    },
                    errorElement: 'span',
                    errorClass: 'has-error',
                    errorPlacement: function (error, element)
                    {
                        if (element.parent('.input-group').length) {
                            error.insertAfter(element.parent());
                        } else {
                            error.insertAfter(element);
                        }
                    }
                });
        $("#add_test").on("click", function ()
        {
            var is_child = $('.is_child:checked').val();
            if (is_child === 'no')
            {
                if ($('#method_name_all').val() === "")
                {
                    $('#method_name_all').parent('div').addClass('has-error');
                    if (msg === '1')
                    {
                        $('#test_name').append("<span class='help-block'>Test Name is required</span>");
                    }
                    error = true;
                }
                else
                {
                    $('#method_name_all').parent('div').removeClass('has-error');
                    $('#test_name').children('span').remove('span');
                }
            }
            else
            {
                if ($('#parent_name').val() === '')
                {
                    $('#parent_name').parent('div').addClass('has-error');
                    error = true;
                }
                else
                {
                    $('#parent_name').parent('div').removeClass('has-error');
                }
            }
            if ($('#input_description').val() === "")
            {
                $('#input_description').parent('div').addClass('has-error');
                if (msg === '1')
                {
                    $('#test_specification').append("<span class='help-block'>Test Specification is required</span>");
                }
                error = true;
            }
            else
            {
                $('#input_description').parent('div').removeClass('has-error');
                $('#test_specification').children('span').remove('span');
            }
            if ($('#unit_type').val() === "")
            {
                $('#unit_type').parent('div').addClass('has-error');
                if (msg === '1')
                {
                    $('#unit').append("<span class='help-block'>Please Select Unit</span>");
                }
                error = true;
            }
            else
            {
                $('#unit_type').parent('div').removeClass('has-error');
                $('#unit').children('span').remove('span');
            }
            if ($('#input_type').val() === "range" || $('#input_type').val() === 'rangenm')
            {
                if ($('#minimum').val() === '')
                {
                    $('#minimum').parent('div').addClass('has-error');
                    if (msg === '1')
                    {
                        $('.minimum').append("<span class='help-block'>Minimum Value is required</span>");
                    }
                    error = true;
                }
                else
                {
                    $('#minimum').parent('div').removeClass('has-error');
                    $('.minimum').children('span').remove('span');
                }
                if ($('#maximum').val() === '')
                {
                    $('#maximum').parent('div').addClass('has-error');
                    if (msg === '1')
                    {
                        $('.maximum').append("<span class='help-block'>Maximum Value is required</span>");
                    }
                    error = true;
                }
                else
                {
                    $('#maximum').parent('div').removeClass('has-error');
                    $('.maximum').children('span').remove('span');
                }
            }
//            if ($('#input_type').val() === "text")
//            {
//                if ($('#show_text').val() === '')
//                {
//                    $('#show_text').parent('div').addClass('has-error');
//                    if (msg === '1')
//                    {
//                        $('.show_text').append("<span class='help-block'>Text is required</span>");
//                    }
//                    error = true;
//                }
//                else
//                {
//                    $('#show_text').parent('div').removeClass('has-error');
//                    $('.show_text').children('span').remove('span');
//                }
//            }
            if ($('#order').val() === '')
            {
                $('#order').parent('div').addClass('has-error');
                if (msg === '1')
                {
                    $('.order').append("<span class='help-block'>Order is required</span>");
                }
                error = true;
            }
            else
            {
                $('#order').parent('div').removeClass('has-error');
                $('.order').children('span').remove('span');
            }
            msg++;

            if ($('#add_specification').valid() && error === false)
            {
                var product_id = $('#product').val();
                var user_id = $('#created_by').val();
                var client_specific_reference_no = $('#client_specific_reference_no').val();
                var client_method_reference_no = $('#client_method_reference_no').val();
                var arc_specific_reference_no = $('#arc_specific_reference_no').val();
                var arc_method_reference_no = $('#arc_method_reference_no').val();
                var client_id = $('#client').val();

                /* method specification master data */
                var method_name_all = $("#method_name_all").val();
                var input_description = $("#input_description").val();
                var unit_type = $("#unit_type").val();
                var is_child = $('.is_child:checked').val();
                var input_type = $("#input_type").val();
                var order = $("#order").val();
                var input_text = '';
                var minimum = '';
                var maximum = '';
                var order = $("#order").val();
                if (input_type === 'range' || input_type === 'rangenm')
                {
                    minimum = $('#minimum').val();
                    maximum = $("#maximum").val();
                }
                else if (input_type === 'text')
                {
                    input_text = $('#show_text').val();
                }
                else if (input_type === 'both')
                {
                    minimum = $('#minimum').val();
                    maximum = $("#maximum").val();
                    input_text = $('#show_text').val();
                }
//                var input_text = $("#show_text").val();
//                var minimum = $("#minimum").val();
//                var maximum = $("#maximum").val();
                var specification_id = $("#specification_id").val();
                var data_res = '';
                var method_name = '';
                if (is_child === 'no')
                {
                    $.ajax(
                            {
                                type: 'POST',
                                url: site_url + "/client_specification/add_client_specification_master",
                                data: {
                                    specification_id: specification_id,
                                    product_id: product_id,
                                    user_id: user_id,
                                    client_specific_reference_no: client_specific_reference_no,
                                    client_method_reference_no: client_method_reference_no,
                                    arc_specific_reference_no: arc_specific_reference_no,
                                    arc_method_reference_no: arc_method_reference_no,
                                    client_id: client_id
                                },
                                success: function (data)
                                {
//                            alert(data);
                                    $('#specification_id').val(data);

                                    if ($("#specification_id").val() !== '')
                                    {
                                        var specification_id = $('#specification_id').val();
                                        $.ajax(
                                                {
                                                    type: 'POST',
                                                    url: site_url + "/client_specification/add_method_specification_master",
                                                    data: {
                                                        product_id: product_id,
                                                        client_specific_reference_no: client_specific_reference_no,
                                                        client_method_reference_no: client_method_reference_no,
                                                        arc_specific_reference_no: arc_specific_reference_no,
                                                        arc_method_reference_no: arc_method_reference_no,
                                                        client_id: client_id,
                                                        user_id: user_id,
                                                        specification_id: specification_id,
                                                        specification_name: method_name_all,
                                                        specification_description: input_description,
                                                        specification_unit: unit_type,
                                                        specification_input_type: input_type,
                                                        input_text: input_text,
                                                        maximum_val: maximum,
                                                        minimum_val: minimum,
                                                        order: order
                                                    },
                                                    success: function (data)
                                                    {
//                                        alert(data);
                                                        data_res = $.parseJSON(data);
                                                        var specification_master_id = data_res.specification_id;
                                                        var specification_name = data_res.specification_name;
                                                        var div_element = '';
//                                        $('#is_child_2').attr('checked',true);
//                                        $($('#is_child_2').attr('checked',true);'#method_name_all').removeAttr('readonly','readonly');
                                                        if (data_res.test_status === 'TRUE')
                                                        {
                                                            method_name = $('#method_name_all').attr('data-id');
                                                            var parent_name_value = specification_name.replace(/ /g, "-");
                                                            parent_name_value = parent_name_value + '--' + specification_master_id;
                                                            $('#specification_master_id').val(specification_master_id);
                                                            $("#parent_name").append('<option value=' + parent_name_value + '>' + method_name_all + '</option>');

                                                            div_element = "<tr class='element_" + element_order + "' rowspan='1'>";
                                                            div_element += "<td>" + order + "</td>";
                                                            div_element += "<td>" + $('#method_name_all').val() + "</td>";
                                                            div_element += "<td>";
                                                            div_element += "<table id='" + method_name + "_desc'>";
                                                            div_element += "<tbody><tr order-id='" + element_sub_order + "'>";
                                                            div_element += "<td>" + input_description + "</td>";

                                                            if (input_type !== '')
                                                            {
                                                                div_element += "<td>";
                                                                if (input_type != "text") {
                                                                    div_element += "(Min. " + minimum + "- Max. " + maximum + ")";
                                                                }
                                                                div_element += "<input type='hidden' readonly='readonly' name='" + method_name + "-min' id='" + method_name + "-min' value='" + minimum + "'>";
                                                                div_element += "<input type='hidden' readonly='readonly' name='" + method_name + "-max' id='" + method_name + "-max' value='" + maximum + "'>";
                                                                div_element += "</td>"
                                                            }
                                                            else
                                                            {
                                                                div_element += "<td> (Min. " + minimum + "- Max. " + maximum + ")";
                                                                div_element += "<input type='hidden' readonly='readonly' name='" + method_name + "-min' id='" + method_name + "-min' >";
                                                                div_element += "<input type='hidden' readonly='readonly' name='" + method_name + "-max' id='" + method_name + "-max' >";
                                                                div_element += "</td>"

                                                            }

                                                            /*if (input_type !== '')
                                                             {
                                                             div_element += "<td><input type='text' readonly='readonly' name='" + method_name + "-min' id='" + method_name + "-min' value='" + minimum + "'></td>";
                                                             div_element += "<td><input type='text' readonly='readonly' name='" + method_name + "-max' id='" + method_name + "-max' value='" + maximum + "'></td>";
                                                             }
                                                             else
                                                             {
                                                             div_element += "<td><input type='text' readonly='readonly' name='" + method_name + "-min' id='" + method_name + "-min'></td>";
                                                             div_element += "<td><input type='text' readonly='readonly' name='" + method_name + "-max' id='" + method_name + "-max'></td>";
                                                             }*/
                                                            div_element += "</tr></tbody></table>";
                                                            div_element += "</td>";
                                                            div_element += "<td>";
                                                            div_element += "<table id='" + method_name + "_res'>";
                                                            div_element += "<tbody><tr order-id='" + element_sub_order + "'>";
                                                            div_element += "<td> result will come here in " + $('#unit_type').find('option:selected').attr('short_name');
                                                            div_element += "<input type='hidden' readonly='readonly' name='" + method_name + "-res' id='" + method_name + "-res' value='result will come here'>";
                                                            div_element += "<td><input type='hidden' readonly='readonly' name='" + method_name + "-unit' id='" + method_name + "-unit' value='" + $('#unit_type').find('option:selected').attr('short_name') + "'>"
                                                            div_element += "</td>";
                                                            /*div_element += "<td><input type='text' readonly='readonly' name='" + method_name + "-res' id='" + method_name + "-res' value='result will come here'></td>";
                                                             div_element += "<td><input type='text' readonly='readonly' name='" + method_name + "-unit' id='" + method_name + "-unit' value='" + $('#unit_type').find('option:selected').attr('short_name') + "'></td>";*/
                                                            div_element += "</tr></tbody></table>";
                                                            div_element += "</td>";

                                                            div_element += "</tr>";
                                                            $('.methods_data').append(div_element);
                                                            element_order++;
                                                            swal({
                                                                title: "Success",
                                                                text: 'Specification Master Saved...',
                                                                type: "success"
                                                            }, function () {

                                                                //window.location.href = window.location.href;
                                                            });
                                                        }
                                                        else
                                                        {
                                                            swal({
                                                                title: "Error",
                                                                text: 'The test name already exists...',
                                                                type: "error"
                                                            }, function () {

                                                                // window.location.href = window.location.href;
                                                            });
                                                        }
                                                    }
                                                });
                                    }
                                }
                            });
                    $('#is_child_2').attr('checked', true);
                    $('#is_child_1').removeAttr('checked');
                    $('#method_name_all').removeAttr('readonly', 'readonly');
                }
                else if (is_child === 'yes')
                {
                    method_name = $('#parent_name').val();
                    method_name = method_name.slice(0, method_name.indexOf("--"));
                    var new_speci_master = $('#parent_name').val().split('--');
                    var new_speci = new_speci_master[1];
                    var div_sub_element = '';
                    var div_element = '';
                    if ($("#specification_id").val() !== '')
                    {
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
                                        input_text: input_text,
                                        maximum_val: maximum,
                                        minimum_val: minimum
                                    },
                                    success: function (data)
                                    {
//                                alert(data);
                                        div_element += "<tr order-id='" + element_sub_order + "'><td>" + $("#input_description").val() + "</td>";
                                        if ($('#input_type').val() !== "")
                                        {
                                            div_element += "<td>";
                                            if (input_type != "text") {
                                                div_element += " (Min. " + $("#minimum").val() + "- Max. " + $("#maximum").val() + ")";
                                            }
                                            div_element += "<input readonly='readonly' type='hidden' name='" + method_name + "_min' id='" + method_name + "_min' value='" + $("#minimum").val() + "'>";
                                            div_element += "<input readonly='readonly' type='hidden' name='" + method_name + "_max' id='" + method_name + "_max' value='" + $("#maximum").val() + "'>"
                                            div_element += "</td>";
                                            /*div_element += "<td><input readonly='readonly' type='text' name='" + method_name + "_min' id='" + method_name + "_min' value='" + $("#minimum").val() + "'></td>";
                                             div_element += "<td><input readonly='readonly' type='text' name='" + method_name + "_max' id='" + method_name + "_max' value='" + $("#maximum").val() + "'></td>";*/
                                            div_element += "</tr>";
                                            div_sub_element = "<tr order-id='" + element_sub_order + "'>";

                                            div_sub_element += "<td> result will come here in " + $("#unit_type").find('option:selected').attr('short_name');

                                            div_sub_element += "<input readonly='readonly' type='hidden' name='" + method_name + "_res' id='" + method_name + "_res' value='result will come here'>";
                                            div_sub_element += "<input readonly='readonly' type='hidden' name='" + $("#unit_type").val() + "_unit' id='" + $("#unit_type").val() + "_unit' value='" + $("#unit_type").find('option:selected').attr('short_name') + "'>";
                                            div_sub_element += "</td>";
                                            /*div_sub_element += "<td><input readonly='readonly' type='text' name='" + method_name + "_res' id='" + method_name + "_res' value='result will come here'></td>";
                                             div_sub_element += "<td><input readonly='readonly' type='text' name='" + $("#unit_type").val() + "_unit' id='" + $("#unit_type").val() + "_unit' value='" + $("#unit_type").val() + "'></td>";*/
                                            div_sub_element += "</tr>";
                                        }
                                        else
                                        {
                                            div_sub_element = "<tr order-id='" + element_sub_order + "'>";
                                            div_sub_element += "<td> result will come here in " + $("#unit_type").find('option:selected').attr('short_name');

                                            div_sub_element += "<input readonly='readonly' type='hidden' name='" + method_name + "_res' id='" + method_name + "_res' value='result will come here'>";
                                            div_sub_element += "<input readonly='readonly' type='hidden' name='" + $("#unit_type").val() + "_unit' id='" + $("#unit_type").val() + "_unit' value='" + $("#unit_type").find('option:selected').attr('short_name') + "'>";
                                            div_sub_element += "</td>";
                                            /*div_sub_element += "<td><input readonly='readonly' type='text' name='" + method_name + "_res' id='" + method_name + "_res' value='result will come here'></td>";
                                             div_sub_element += "<td><input readonly='readonly' type='text' name='" + $("#unit_type").val() + "_unit' id='" + $("#unit_type").val() + "_unit' value='" + $("#unit_type").find('option:selected').attr('short_name') + "'></td>";*/
                                            div_sub_element += "</tr>";
                                        }
                                        element_sub_order++;
                                        console.log(method_name);
                                        $('#' + method_name + '_desc').append(div_element);
                                        $('#' + method_name + '_res').append(div_sub_element);
                                        swal({
                                            title: "Success",
                                            text: 'Specification Master Saved...',
                                            type: "success"
                                        }, function () {

                                            
                                        });
                                    }
                                });
                    }
                    else
                    {
                        swal({
                            title: "Error",
                            text: 'The test name already exists...',
                            type: "error"
                        }, function () {

                            //window.location.href = window.location.href;
                        });
                    }
                }
            }
            else
                return false;
        });
        $("#update").click(function ()
        {
            if ($("#update_client_products").valid())
            {
                var id = $('#cp_id').val();
                var update_form = $('#update_client_products').serialize() + "&id=" + id;

                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/client_products/update",
                            data: update_form,
                            success: function (data)
                            {
                                window.location = site_url + '/client_products';
                            }
                        });
            }
            else
                return false;
        });
    });
</script>
