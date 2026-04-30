<!-- Content Wrapper. Contains page content -->
<style>
    .checkbox label span{
        margin-right: 10px;
    }
    .checkbox label {
        font-weight: 400 !important;

    }

    .checkbox input[type=checkbox], .checkbox-inline input[type=checkbox], .radio input[type=radio], .radio-inline input[type=radio] {
        position: absolute;
        margin-top: 4px \9;
        margin-left: -15px !important;
    }

    .datetimepicker td.day, .datetimepicker th.switch,.datetimepicker th.prev,.datetimepicker th.next {
        width: 40px !important;
    }
    .datetimepicker table {
        width: 100% !important;
    }
    .dropdown-menu {
        min-width: 25%;
    }
    #testList ul{  
        background-color:#eee;  
        cursor:pointer;  
        z-index: 111111111;
    }  
    #testList ul li{  
        padding:12px;  
    }  
    #maintainenceList ul{  
        background-color:#eee;  
        cursor:pointer;  
    }  
    #maintainenceList ul li{  
        padding:12px;  
    }  
.selectwrapper{
padding:20px;
height: 150px;
}
.selectwrapper .open>.dropdown-menu {
	overflow: scroll;
    height: 400px;
	width: auto;
	min-width: 800px;
}
.selectwrapper .multiselect-container>li {
    padding: 0;
    height: 25px;
	width: 50%;
    display: inline-block;
}
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Add Incident
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="incident_add" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <!--<div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>-->

                    <div class="form-group">
                        <legend>Add Incident</legend>
                        <div class="input text required">
                            <label for="reference_no">Ref No.<span style="color:#bd2121;">(Tentative, May change upon save.)</span></label>
                            <input type="text" name="reference_no" class="form-control reference_no"   id="reference_no" readonly="" value="<?php echo $ref_no; ?>"/>
                        </div>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="i_type">Incident Type</label>
                            <select name="i_type" id="i_type" class="form-control i_type"  >
                                <option value="">----Select Type----</option>
                                <option value="5">Measurement</option>
                                <option value="2">Materials</option>
                                <option value="3">Method</option>
                                <option value="1">Manpower</option>
                                <option value="4">Machines</option>
                                <option value="6">Environment</option>
                            </select>
                        </div>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="incident_date">Incident Investigation Initiation Date</label>
                            <input type="text" name="incident_init_date" class="form-control incident_init_date"   id="incident_init_date" readonly="" value=""/>
                        </div>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="incident_date">Incident Date</label>
                            <input type="text" name="incident_date" class="form-control incident_date"   id="incident_date" readonly="" value=""/>
                        </div>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="testing_ref_no">Test Reference No.</label>
                            <input type="text" name="testing_ref_no" class="form-control testing_ref_no autocompletetext"   id="testing_ref_no"  value=""/>
                            <div id="testList"></div> 
                        </div>
                    </div>
                    <br />

                    <div class="form-group">
                        <div class="input text required">
                            <label for="product_name">Product Name</label>
                            <input type="text" name="product_name" class="form-control product_name"   id="product_name" readonly="" value=""/>
                        </div>
                    </div>
                    <br />

                    <div class="form-group">
                        <div class="input text required">
                            <label for="batch_no">Batch No.</label>
                            <input type="text" name="batch_no" class="form-control batch_no"   id="batch_no" readonly="" value=""/>
                        </div>
                    </div>
                    <br />


                    <div class="form-group">
                        <div class="input text required">
                            <label for="expiry_date">Expiry Date</label>
                            <input type="text" name="expiry_date" class="form-control expiry_date"   id="expiry_date" readonly="" value=""/>
                        </div>
                    </div>


                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="maintainence_ref_no">Equipment Affected</label>
                            <input type="text" name="maintainence_ref_no" class="form-control maintainence_ref_no autocompletetext"   id="maintainence_ref_no"  value=""/>
                            <div id="maintainenceList"></div> 
                        </div>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="equipment_details">Equipment Details</label>
                            <input type="text" name="equipment_details" class="form-control equipment_details"   id="equipment_details" readonly="" value=""/>
                        </div>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text textarea">
                            <label for="details">Details of Incidence<span style="color:#7fc02c;">(Give detailed description of the incidence/Discrepancy.)</span></label>
                            <textarea id="details" name="details" class="form-control details"></textarea>
                            <input type="file" id="details_files" name="details_files" class="form-control" multiple>
                        </div>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="impact">System/Process Affected</label>
                            <textarea id="impact" name="impact" class="form-control impact"></textarea>
                            <input type="file" id="impact_files" name="impact_files" class="form-control" multiple>
                        </div>
                    </div>
                    <br />

                    <div class="input textarea">
                        <label for="has_history">Has historiological check performed?</label>
                        <textarea id="has_history" name="has_history" class="form-control has_history"></textarea>
                    </div>
                    <br />
                    <div class="input textarea">
                        <label for="investigation">Details of Investigation
                            <!--<span style="color:#7fc02c;">(Give detailed description of the primary investigation.)</span>-->
                        </label>
                        <textarea id="investigation" name="investigation" class="form-control investigation"></textarea>
                        <input type="file" id="investigation_files" name="investigation_files" class="form-control" multiple>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="category">Incident Category</label>
                            <select name="category" id="category" class="form-control"  >
                                <option value="">----Select Category----</option>
                                <option value="2">Minor</option>
                                <option value="1">Major</option>
                                <option value="3">Critical</option>

                            </select>
                        </div>
                    </div>
                    <br />
                    <div class="input textarea">
                        <label for="corrective_action">Corrective Actions<span style="color:#7fc02c;">(List what will be done to rectify the incidence - if applicable.)</span></label>
                        <textarea id="corrective_action" name="corrective_action" class="form-control corrective_action"></textarea>
                        <input type="file" id="corrective_action_files" name="corrective_action_files" class="form-control" multiple>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="level_1_analyst">Analyst</label>
							<div class="selectwrapper">
                            <select class="form-control level_1_analyst multiselect-ui" name="level_1_analyst[]" required="true"  id="level_1_analyst" multiple="multiple">
                                <?php
                                foreach ($users as $u) {
                                    echo "<option value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                }
                                ?>
                            </select>
							</div>
                        </div>
                    </div>
                    <br />
                    <div class="input textarea" style="display:none;">
                        <label for="details">Is Secondary Investigation required?</label>
                        <?php
                        $checked1 = "checked='checked'";
                        $checked2 = "";
                        ?>
                        <div class="col-md-12">
                            <input type="radio" name="si_action" id="si_action" value="0" <?php echo $checked1; ?> /> No
                            <input type="radio" name="si_action" id="si_action" value="1" <?php echo $checked2; ?> /> Yes
                        </div>
                    </div>
                    <br />
                    <br />
                    <div class="input textarea show_secondary" style="display:none;">
                        <label for="secondary_investigation">Secondary Investigation<span style="color:#7fc02c;">(Give detailed description of the secondary investigation.)</span></label>
                        <textarea id="secondary_investigation" name="secondary_investigation" class="form-control secondary_investigation"></textarea>
                        <input type="file" id="secondary_investigation_files" name="secondary_investigation_files" class="form-control" multiple>
                    </div>
                    <br />



                    <div class="form-group" style="display: none;">
                        <div class="input text required">
                            <label for="is_capa_required">Is proposed preventive action required? </label>

                            <input type="radio" name="is_capa_required" id="is_capa_required" value="0" checked="" /> No
                            <input type="radio" name="is_capa_required" id="is_capa_required" value="1" /> Yes
                        </div>
                    </div>
                    <br />
                    <div class="show_capa" style="display: none;">
                        <div class="form-group">
                            <div class="input text required">

                                <label for="capa_ref_no">CAPA Ref No.<span style="color:#bd2121;">(Tentative, May change upon save.)</span></label>
                                <input type="text" name="capa_ref_no" class="form-control capa_ref_no"   id="capa_ref_no" readonly="" value=""/>
                            </div>
                        </div>
                        <br />
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Action Owner</th>
                                    <th>CAPA Document</th>
                                    <th>Target Closure Date.</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><input type="text" class="form-control capa_action" name="capa_action[]"  value="" /></td>
                                    <td>
										<div class="selectwrapper">
                                        <select class="form-control capa_owner" name="capa_owner[]"  value="">
                                            <option value=""> ---- Select User ---- </option>
                                            <option style='text-align:center;' value='' disabled> ---------------------------------- </option>
                                            <?php
                                            $prev = "";
                                            foreach ($users as $u) {
                                                if ($prev == "") {
                                                    $prev = $u->department_name;
                                                }
                                                if ($prev != $u->department_name) {
                                                    echo "<option style='text-align:center;' value='' disabled> ---------------------------------- </option>";
                                                }
                                                echo "<option value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
                                                $prev = $u->department_name;
                                            }
                                            ?>
                                        </select>
										</div>
                                    </td>
                                    <td>
                                        <input type="file"  name="capa_document[]" class="form-control capa_document">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control datepick closure_date" name="closure_date[]" value="" readonly="" />
                                    </td>

                                    <td>
                                        <input type="button" value="Add CAPA" class="btn btn-success add_capa"/>
                                        <input type="button" value="Remove CAPA" class="btn btn-danger remove_capa hidden"/>
                                    </td>
                                </tr>
                            </tbody>
                            </thead>
                        </table>
                    </div>




                    <div class="box-footer">
                        <input type="text" class="hidden" id="incident_id" name="incident_id" />
                        <a href="<?php echo site_url(); ?>/incident" class="btn btn-primary">Back</a> 
                        <button class="btn btn-success" type="button" class="add" id="add">Submit</button>

                    </div>

                </form>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
<div class="loading">Loading&#8230;</div>
<!-- /.box -->
<script type="text/javascript">
    $(document).ready(function () {


        $('.multiselect-ui').multiselect({
            includeSelectAllOption: true
        });

        $("input[name='si_action']").on('change', function () {
            var selectedValue = $("input[name='si_action']:checked").val();
            if (selectedValue === "1") {
                $('.show_secondary').show();
            } else {

                $('#secondary_investigation').val('');
                $('.show_secondary').hide();
            }
        });
        $("input[name='is_capa_required']").on('change', function () {
            var selectedValue = $("input[name='is_capa_required']:checked").val();

            if (selectedValue === "1") {
                if ($('#capa_ref_no').val() == "") {
                    $.ajax({
                        url: site_url + "incident/get_capa_ref_no",
                        type: 'POST',
                        success: function (data)
                        {
                            $('#capa_ref_no').val(data);
                            $('.show_capa').show();
                        }
                    });
                } else {
                    $('.show_capa').show();
                }
            } else {
                $('.show_capa').hide();
            }
        });
        var index = 1;
        $("#incident_add label").each(function (i) {


//            if (i !== 9) {
            var val = $(this).text();
            val = index + ". " + val;
            index = index + 1;
//            $(this).text(val);
//            }

        });



        $('.incident_init_date').datetimepicker({
            format: "dd-M-yyyy",
            autoclose: true,
            todayHighlight: true,
            minView: 2,
            startDate: new Date()
        });
        $('.incident_date').datetimepicker({
            format: "dd-M-yyyy - hh:ii",
            autoclose: true,
            minuteStep: 1,
            todayHighlight: true,
        });


        $('.datepick').datetimepicker({
            format: "dd-M-yyyy",
            autoclose: true,
            todayHighlight: true,
            minView: 2,
            startDate: new Date()
        });
        $('body').on('focus', ".datepick", function () {
            $(this).datetimepicker({
                format: "dd-M-yyyy",
                autoclose: true,
                todayHighlight: true,
                minView: 2,
                startDate: new Date()
            });
        });


        var search_test_url = site_url + "/oos_master/get_test_search";
        var search_maintainence_list = site_url + "/oos_master/get_maintainence_search";
        $('#testing_ref_no').keyup(function () {
            var query = $(this).val();
            if (query != '')
            {
                $.ajax({
                    url: search_test_url,
                    method: "POST",
                    data: {query: query},
                    success: function (data)
                    {
                        $('#testList').fadeIn();
                        $('#testList').html(data);
                    }
                });
            }
        });

        var previous = "";
        $.fn.getCursorPosition = function () {
            var el = $(this).get(0);
            var pos = 0;
            var posEnd = 0;
            if ('selectionStart' in el) {
                pos = el.selectionStart;
                posEnd = el.selectionEnd;
            } else if ('selection' in document) {
                el.focus();
                var Sel = document.selection.createRange();
                var SelLength = document.selection.createRange().text.length;
                Sel.moveStart('character', -el.value.length);
                pos = Sel.text.length - SelLength;
                posEnd = Sel.text.length;
            }
            return [pos, posEnd];
        };
        $(document).on('keydown', '#testing_ref_no', function (event) {
            var key = event.keyCode || event.charCode || event.which;
            if (key == 46) {
                return false;
            } else if (key == 8) {

                var position = $(this).getCursorPosition();
                var deleted = '';
                var val = $(this).val();

                if (position[0] == position[1]) {
                    if (position[0] == 0)
                        deleted = '';
                    else
                        deleted = val.substr(position[0] - 1, 1);
                } else {
                    deleted = val.substring(position[0], position[1]);
                }

                if (deleted === ",") {
                    previous = deleted;
                    return;
                }
                if (previous === ",") {
                    previous = "";
                    addy = $('#product_name').val();
                    addy = addy.split(',');
                    addy.splice(-1, 1);
                    var product_name = addy.join(',');

                    $('#product_name').val(product_name);

                    addy = $('#expiry_date').val();
                    addy = addy.split(',');
                    addy.splice(-1, 1);
                    var expiry_date = addy.join(',');

                    $('#expiry_date').val(expiry_date);


                    addy = $('#batch_no').val();
                    addy = addy.split(',');
                    addy.splice(-1, 1);
                    var batch_no = addy.join(',')
                    $('#batch_no').val(batch_no);
                }
            }
        });

        $(document).on('click', '.testli', function () {

            var addy = $('#testing_ref_no').val();
            var addy1 = addy.split(',');
            var streetaddress = addy.substr(0, addy.lastIndexOf(','));
            streetaddress = streetaddress + "," + $(this).text() + ",";

            streetaddress = streetaddress.replace(/^,/, '');

            $('#testing_ref_no').val(streetaddress);
//            $('#testing_ref_no').val($(this).text());
            var product_name = $('#product_name').val();
            if (product_name !== "") {
                product_name = product_name + "," + $(this).attr('data-product');
                product_name1 = product_name.split(',');
                var product_name2 = product_name1.slice(0, addy1.length);
                $('#product_name').val(product_name2);
            } else {
                $('#product_name').val($(this).attr('data-product'));
            }
            var expiry_date = $('#expiry_date').val();
            if (expiry_date !== "") {
                expiry_date = expiry_date + "," + $(this).attr('data-expiry');
                expiry_date1 = expiry_date.split(',');
                var expiry_date2 = expiry_date1.slice(0, addy1.length);
                $('#expiry_date').val(expiry_date2);
            } else {
                $('#expiry_date').val($(this).attr('data-expiry'));
            }
            var batch_no = $('#batch_no').val();
            if (batch_no !== "") {
                batch_no = batch_no + "," + $(this).attr('data-batch');
                batch_no1 = batch_no.split(',');
                var batch_no2 = batch_no1.slice(0, addy1.length);
                $('#batch_no').val(batch_no2);
            } else {
                $('#batch_no').val($(this).attr('data-batch'));
            }
//            $('#expiry_date').val($(this).attr('data-expiry'));
//            $('#batch_no').val($(this).attr('data-batch'));

            $(this).closest('ul').fadeOut();
        });
        var previous1 = "";
        $(document).on('keydown', '#maintainence_ref_no', function (event) {
            var key = event.keyCode || event.charCode || event.which;
            if (key == 46) {
                return false;
            } else if (key == 8) {

                var position = $(this).getCursorPosition();
                var deleted = '';
                var val = $(this).val();

                if (position[0] == position[1]) {
                    if (position[0] == 0)
                        deleted = '';
                    else
                        deleted = val.substr(position[0] - 1, 1);
                } else {
                    deleted = val.substring(position[0], position[1]);
                }

                if (deleted === ",") {
                    previous1 = deleted;
                    return;
                }
                if (previous1 === ",") {
                    previous1 = "";
                    addy = $('#equipment_details').val();
                    addy = addy.split(',');
                    addy.splice(-1, 1);
                    var equipment_details = addy.join(',')
                    $('#equipment_details').val(equipment_details);


                }
            }
        });
        $('#maintainence_ref_no').keyup(function () {
            var query = $(this).val();
            if (query != '')
            {
                $.ajax({
                    url: search_maintainence_list,
                    method: "POST",
                    data: {query: query},
                    success: function (data)
                    {
                        $('#maintainenceList').fadeIn();
                        $('#maintainenceList').html(data);
                    }
                });
            }
        });
        $(document).on('click', '.maintainli', function () {


            var addy = $('#maintainence_ref_no').val();
            var addy1 = addy.split(',');
            var streetaddress = addy.substr(0, addy.lastIndexOf(','));
//            console.log(streetaddress);
            streetaddress = streetaddress + "," + $(this).text() + ",";
//            console.log(streetaddress);

            streetaddress = streetaddress.replace(/^,/, '');

            $('#maintainence_ref_no').val(streetaddress);


            var equipment_details = $('#equipment_details').val();
            if (equipment_details !== "") {
                equipment_details = equipment_details + "," + $(this).attr('data-details');
                equipment_details1 = equipment_details.split(',');
                var equipment_details2 = equipment_details1.slice(0, addy1.length);

                $('#equipment_details').val(equipment_details2);
            } else {
                $('#equipment_details').val($(this).attr('data-details'));
            }

            $(this).closest('ul').fadeOut();
        });


        /* JQUERY VALIDATIONS */
        $('#incident_add').validate({
            rules:
                    {
                        reference_no: {
                            required: true
                        },
                        i_type: {
                            required: true
                        },
                        incident_date: {
                            required: true
                        },
                        incident_init_date: {
                            required: true
                        },
                        testing_ref_no: {
                            required: true
                        },
                        details: {
                            required: true
                        },
                        maintainence_ref_no: {
                            required: true
                        },
                        impact: {
                            required: true
                        },
                        investigation: {
                            required: true
                        },
                        references: {
                            required: true
                        },
                        has_history: {
                            required: true
                        },
                        secondary_investigation: {
                            required: true
                        },
                        category: {
                            required: true
                        },
                    },
            messages: {
                department: {
                    required: "Please select department"
                },
                refrence_no: {
                    required: "Reference number can not be blank"
                },
                sop_version: {
                    required: "Version can not be blank"
                },
                purpose: {
                    required: "Purpose can not be blank"
                },
                scope: {
                    required: "Scope can not be blank"
                },
                definitions: {
                    required: "Definitions can not be blank"
                },
                responsibility: {
                    required: "Responsibility can not be blank"
                },
                procedure: {
                    required: "Procedure can not be blank"
                },
                references: {
                    required: "References can not be blank"
                },
                has_history: {
                    required: "History can not be blank"
                },
                secondary_investigation: {
                    required: "Secondary investigation can not be blank"
                },
                category: {
                    required: "Please select category"
                },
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
            },
            focusInvalid: false,
            invalidHandler: function (form, validator) {

                if (!validator.numberOfInvalids()) {
                    return;
                }
                var top_val = parseFloat(($(validator.errorList[0].element).offset().top) - 25)
                $('html, body').animate({
                    scrollTop: top_val
                }, 2000);

            }
        });

        function check_validations() {
            var break_submit = true;
            if ($("input[name='is_capa_required']:checked").val() == 0) {
                return true;
            }
            $('.has-error').each(function () {
                $(this).remove();
            });

            $('.capa_action').each(function () {
                var val = $.trim($(this).val());
                var name = $(this).attr('name');
                if (val == "") {
                    //                    console.log('error');
                    //                        $(this).closest('div').addClass('has-error');


                    $(this).closest('td').addClass('error');
                    $(this).closest('td').append('<span for="' + name + '" class="has-error" style="display: inline;">This field is required.</span>');
                    $('.has-error').show();
                    break_submit = false;
                    return break_submit;

                } else {
                    //                    console.log('no errors');
                }
            });

            $('.capa_owner').each(function () {
                var val = $.trim($(this).val());
                var name = $(this).attr('name');
                if (val == "") {
                    //                    console.log('error');
                    //                        $(this).closest('div').addClass('has-error');


                    $(this).closest('td').addClass('error');
                    $(this).closest('td').append('<span for="' + name + '" class="has-error" style="display: inline;">This field is required.</span>');
                    $('.has-error').show();
                    break_submit = false;
                    return break_submit;

                } else {
                    //                    console.log('no errors');
                }
            });
            $('.closure_date').each(function () {
                var val = $.trim($(this).val());
                var name = $(this).attr('name');
                if (val == "") {
                    //                    console.log('error');
                    //                        $(this).closest('div').addClass('has-error');


                    $(this).closest('td').addClass('error');
                    $(this).closest('td').append('<span for="' + name + '" class="has-error" style="display: inline;">This field is required.</span>');
                    $('.has-error').show();
                    break_submit = false;
                    return break_submit;

                } else {
                    //                    console.log('no errors');
                }
            });
            $('.has-error').show();
//            console.log(break_submit);
            return break_submit;

        }

        $("#add").on("click", function (e) {
            if (check_validations() == true) {
                if ($("#incident_add").valid()) {

                    e.preventDefault();
                    var form = $('#incident_add')[0];

                    // Create an FormData object
                    var formData = new FormData(form);
                    jQuery.each(jQuery('#impact_files')[0].files, function (i, file) {
                        formData.append('all_impact_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#details_files')[0].files, function (i, file) {
                        formData.append('all_details_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#investigation_files')[0].files, function (i, file) {
                        formData.append('all_investigation_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#corrective_action_files')[0].files, function (i, file) {
                        formData.append('all_corrective_action_files[' + i + ']', file);
                    });

//                    formData.append('postdata', $("#incident_add").serialize());

                    $.ajax({
                        url: site_url + "/incident/save_incident",
                        type: 'POST',
                        data: formData,
                        cache: false,
                        processData: false,
                        contentType: false,
                        success: function (data)
                        {
                            $('#loading').hide();
                            //                                alert(data);
                            data = $.parseJSON(data);
                            if (data.status == 'TRUE')
                            {

                                $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                                $("html, body").animate({scrollTop: 0}, "slow");
                                setTimeout(function () {
                                    window.location = site_url + '/incident/edit_incident/' + data.incident_id;
                                    //                                        $('#sop_id').val(data.sop_id);
                                }, 3000);

                            } else
                            {
                                $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving SOP Please try again later.</h4></div>");
                            }
                        }
                    });
                }
            } else {
                return false;
            }
        });

        $(document).on('click', '.add_capa', function () {
            var $tr = $(this).closest('tr');
            var $tbody = $(this).closest('tbody');
            var $clone = $tr.clone();
            $clone.find(':text').val('').attr('required', 'required');
            $clone.find('select').val('').attr('required', 'required');
            $clone.find(':file').val('');
            $clone.find(':button').removeClass('hidden');
            $tbody.append($clone);

        });
        $(document).on('click', '.remove_capa', function () {
            $(this).closest('tr').remove();
        });
    });
</script>