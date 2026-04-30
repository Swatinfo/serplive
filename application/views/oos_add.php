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
    .multiselect-container>li {
        padding: 1px !important;
    }
    .multiselect-container {
        width: 800px;
    }
    .multiselect-container>li {
        padding: 1px !important;
        float: left;
        width: 266px;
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

</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Add OOS
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="oos_add" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <!--<div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>-->

                    <div class="form-group">
                        <legend>Add OOS</legend>
                        <div class="input text required">
                            <label for="reference_no">Ref No.<span style="color:#bd2121;">(Tentative, May change upon save.)</span></label>
                            <input type="text" name="reference_no" class="form-control reference_no"   id="reference_no" readonly="" value="<?php echo $ref_no; ?>"/>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input text required">
                            <label for="discoverd_on">OOS Investigation Inititation Date</label>
                            <input type="text" name="discoverd_on" class="form-control discoverd_on datepick"   id="discoverd_on" readonly="" value=""/>
                        </div>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="occured_on">Incident Date and Time</label>
                            <input type="text" name="occured_on" class="form-control occured_on datetimepick" size="16"   id="occured_on" readonly="" value=""/>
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
                        <div class="input text required">
                            <label for="impact">System/Process Affected</label>
                            <!--<textarea id="impact" name="impact" class="form-control impact"></textarea>-->
                            <?php echo $this->ckeditor->editor("impact", ""); ?>

                        </div>
                    </div>
                    <br />
                    <div class="input textarea">
                        <label for="details">Details of OOS<span style="color:#7fc02c;">(Give detailed description of the OOS.)</span></label>
                        <!--<textarea id="details" name="details" class="form-control details"></textarea>-->

                        <?php echo $this->ckeditor->editor("details", ""); ?>
                        <input type="file" id="details_files" name="details_files" class="form-control" multiple>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input textarea">
                            <label for="details">Client Notified?<span style="color:#7fc02c;">(Select by which medium client was notified?)</span></label>
                            <br />
                            <input type="checkbox" value="1" id="client_notify_by_email" name="client_notify_by_email"> : By Email
                            <label>
                                Date and Time: 
                            </label>
                            <input type="text" readonly="" size="16" class="form-control datetimepick" name="client_notify_email_date" id="client_notify_email_date" value="">
                        </div>

                        <br />
                        <div class="input textarea">
                            <input type="checkbox" value="1" id="client_notify_phone" name="client_notify_phone"> : By Phone
                            <label>
                                Date and Time: 
                            </label>
                            <input type="text" readonly=""  size="16"class="form-control datetimepick" name="client_notify_phone_date" id="client_notify_phone_date" value="">
                        </div>
                        <br />
                        <!--                        <div class="input textarea">
                        
                                                    <input type="checkbox" value="1" id="client_notify_written" name="client_notify_written"> : In Writing
                        
                                                    <label>
                                                        Date and Time: 
                                                    </label>
                                                    <input type="text" readonly="" size="16" class="form-control datetimepick" name="client_notify_written_date" id="client_notify_written_date" value="">
                                                </div>-->
                    </div>
                    <br />
                    <br />
                    <div class="input textarea" style="display: none;">
                        <label for="details">is client approval required?</label>

                        <div class="col-md-12" >
                            <input type="radio" name="client_approval_required" id="client_approval_required" value="0"  /> No
                            <input type="radio" name="client_approval_required" id="client_approval_required" value="1"  checked="checked"/> Yes
                        </div>
                    </div>
                    <br />
                    <br />
                    <div class="input textarea show_client_approval" style="display:none;">

                        <label>
                            Client Comment
                        </label>
                        <!--<textarea id="approval_description" name="approval_description" class="form-control"></textarea>-->
                        <?php echo $this->ckeditor->editor("approval_description", ""); ?>

                        <input type="file" id="client_files" name="client_files" class="form-control" multiple>

                    </div>
                    <br />
                    <hr size="2"/>
                    <div>
                        <legend style="color: #33338c;font-weight: bold;"> Phase Ia Investigation</legend>
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l1_calculation">Calculation Error</label>
                                <!--<textarea name="l1_calculation" class="form-control l1_calculation" id="l1_calculation"></textarea>-->
                                <?php echo $this->ckeditor->editor("l1_calculation", ""); ?>

                                <input type="file" id="l1_calculation_files" name="l1_calculation_files" class="form-control" multiple>
                            </div>
                        </div>
                        <br />
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l1_power_fail">Power Failure</label>
                                <!--<textarea name="l1_power_fail" class="form-control l1_power_fail" id="l1_power_fail"></textarea>-->
                                <?php echo $this->ckeditor->editor("l1_power_fail", ""); ?>
                                <input type="file" id="l1_power_fail_files" name="l1_power_fail_files" class="form-control" multiple>

                            </div>
                        </div>
                        <br />
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l1_instrument_fail">Instrument Failure</label>
                                <!--<textarea name="l1_instrument_fail" class="form-control l1_instrument_fail" id="l1_instrument_fail"></textarea>-->
                                <?php echo $this->ckeditor->editor("l1_instrument_fail", ""); ?>

                                <input type="file" id="l1_instrument_fail_files" name="l1_instrument_fail_files" class="form-control" multiple>
                            </div>
                        </div>
                        <br />
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l1_incorrect_instrument">Incorrect Instrument Parameters</label>
                                <!--<textarea name="l1_incorrect_instrument" class="form-control l1_incorrect_instrument" id="l1_incorrect_instrument"></textarea>-->
                                <?php echo $this->ckeditor->editor("l1_incorrect_instrument", ""); ?>

                                <input type="file" id="l1_incorrect_instrument_files" name="l1_incorrect_instrument_files" class="form-control" multiple>
                            </div>
                        </div>
                        <br />
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l1_testing_error">Testing Errors</label>
                                <!--<textarea name="l1_testing_error" class="form-control l1_testing_error" id="l1_testing_error"></textarea>-->
                                <?php echo $this->ckeditor->editor("l1_testing_error", ""); ?>

                                <input type="file" id="l1_testing_error_files" name="l1_testing_error_files" class="form-control" multiple>
                            </div>
                        </div>
                        <br />
                        <div class="form-group">
                            <div class="input text required">
                                <label for="l1_otehr">Other</label>
                                <!--<textarea name="l1_other" class="form-control l1_other" id="l1_other"></textarea>-->
                                <?php echo $this->ckeditor->editor("l1_other", ""); ?>

                                <input type="file" id="l1_other_files" name="l1_other_files" class="form-control" multiple>
                            </div>
                        </div>
                        <br />
                        <div class="form-group">
                            <div class="input text required">
                                <label for="level_1_analyst">Analyst</label>
                                <select class="form-control level_1_analyst multiselect-ui" name="level_1_analyst[]" required="true"  id="level_1_analyst" multiple="multiple">

                                    <?php
                                    $prev = "";
                                    foreach ($users as $u) {

//                                        if ($oos_data->level_1_analyst == $u->id) {
//
//                                            echo "<option selected='' value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
//                                        } else {
                                        echo "<option value='" . $u->id . "'>" . $u->username . " - " . $u->department_name . "</option>";
//                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <br />
                        <div class="form-group">
                            <div class="input text required">
                                <label for="level_1_description">Summery of the investigation</label>
                                <!--<textarea name="level_1_description" class="form-control level_1_description" id="level_1_description"></textarea>-->
                                <?php echo $this->ckeditor->editor("level_1_description", ""); ?>

                                <input type="file" id="level_1_description_files" name="level_1_description_files" class="form-control" multiple>
                            </div>
                        </div>
                        <br />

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
                    <br />
                    <div class="box-footer">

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


//deal with copying the ckeditor text into the actual textarea
        CKEDITOR.on('instanceReady', function () {
            $.each(CKEDITOR.instances, function (instance) {
                CKEDITOR.instances[instance].document.on("keyup", CK_jQ);
                CKEDITOR.instances[instance].document.on("paste", CK_jQ);
                CKEDITOR.instances[instance].document.on("keypress", CK_jQ);
                CKEDITOR.instances[instance].document.on("blur", CK_jQ);
                CKEDITOR.instances[instance].document.on("change", CK_jQ);
            });
        });

        function CK_jQ() {
            for (instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }
        }


        $('.multiselect-ui').multiselect({
            includeSelectAllOption: true
        });
        $('.datetimepick').datetimepicker({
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


        $("input[name='is_capa_required']").on('change', function () {
            var selectedValue = $("input[name='is_capa_required']:checked").val();
            if (selectedValue === "1") {
                $.ajax({
                    url: site_url + "/oos_master/get_capa_ref_no",
                    type: 'POST',
                    success: function (data)
                    {
                        $('#capa_ref_no').val(data);
                        $('.show_capa').show();
                    }
                });

            } else {
                $('.show_capa').hide();
            }
        });
        $("input[name='client_approval_required']").on('change', function () {
            var selectedValue = $("input[name='client_approval_required']:checked").val();
            if (selectedValue === "1") {
                $('.show_client_approval').show();
            } else {

                $('#approval_description').val('');
                $('.show_client_approval').hide();
            }
        });
        $("input[name='level_2_required']").on('change', function () {
            var selectedValue = $("input[name='level_2_required']:checked").val();
            if (selectedValue === "1") {
                $('.secondary_investigation').show();
            } else {
                $('.secondary_investigation').hide();
            }
        });
        $("input[name='level_3_required']").on('change', function () {
            var selectedValue = $("input[name='level_3_required']:checked").val();
            if (selectedValue === "1") {
                $('.tertiary_investigation').show();
            } else {
                $('.tertiary_investigation').hide();
            }
        });

        var index = 1;
        $("#incident_add label").each(function (i) {


            if (i !== 9) {
                var val = $(this).text();
                val = index + ". " + val;
                index = index + 1;
                $(this).text(val);
            }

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
        $('#oos_add').validate({
            rules: {
                reference_no: {
                    required: true
                },
                department: {
                    required: true
                },
                status: {
                    required: true
                },
                discoverd_on: {
                    required: true
                },
                occured_on: {
                    required: true
                },
                testing_ref_no: {
                    required: true
                },
                maintainence_ref_no: {
                    required: true
                },
                impact: {
                    required: true
                },
                details: {
                    required: true
                },
//                approval_description: {
//                    required: true
//                },
                'capa_action[]': {
                    required: true
                },
                'capa_owner[]': {
                    required: true
                },
                'closure_date[]': {
                    required: true
                },
                l1_calculation: {
                    required: true
                },
                l1_power_fail: {
                    required: true
                },
                l1_instrument_fail: {
                    required: true
                },
                l1_incorrect_instrument: {
                    required: true
                },
                l1_testing_error: {
                    required: true
                },
                l1_otehr: {
                    required: true

                },
                l1_otehr1: {
                    required: true
                },
                level_1_description: {
                    required: true
                },
                level_1_analyst: {
                    required: true
                }
            },
            messages: {
                reference_no: {
                    required: "This field is required."
                },
                department: {
                    required: "This field is required."
                },
                status: {
                    required: "This field is required."
                },
                discoverd_on: {
                    required: "This field is required."
                },
                occured_on: {
                    required: "This field is required."
                },
                testing_ref_no: {
                    required: "This field is required."
                },
                product_name: {
                    required: "This field is required."
                },
                batch_no: {
                    required: "This field is required."
                },
                expiry_date: {
                    required: "This field is required."
                },
                maintainence_ref_no: {
                    required: "This field is required."
                },
                equipment_details: {
                    required: "This field is required."
                },
                impact: {
                    required: "This field is required."
                },
                details: {
                    required: "This field is required."
                },
//                approval_description: {
//                    required: "This field is required."
//                },
                level_1_analyst: {
                    required: "This field is required."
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
                if (element.parent('.form-group').length) {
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

//                        $(this).closest('div').addClass('has-error');


                    $(this).closest('td').addClass('error');
                    $(this).closest('td').append('<span for="' + name + '" class="has-error" style="display: inline;">This field is required.</span>');
                    $('.has-error').show();
                    break_submit = false;
                    return break_submit;

                } else {

                }
            });

            $('.capa_owner').each(function () {
                var val = $.trim($(this).val());
                var name = $(this).attr('name');
                if (val == "") {

//                        $(this).closest('div').addClass('has-error');


                    $(this).closest('td').addClass('error');
                    $(this).closest('td').append('<span for="' + name + '" class="has-error" style="display: inline;">This field is required.</span>');
                    $('.has-error').show();
                    break_submit = false;
                    return break_submit;

                } else {

                }
            });
            $('.closure_date').each(function () {
                var val = $.trim($(this).val());
                var name = $(this).attr('name');
                if (val == "") {

//                        $(this).closest('div').addClass('has-error');


                    $(this).closest('td').addClass('error');
                    $(this).closest('td').append('<span for="' + name + '" class="has-error" style="display: inline;">This field is required.</span>');
                    $('.has-error').show();
                    break_submit = false;
                    return break_submit;

                } else {

                }
            });
            $('.has-error').show();

            return break_submit;

        }

        $("textarea").each(function () {
            var text_value = $(this).closest('div').find('label').text();

//            $(this).val(text_value);
        });

        $("#add").on("click", function (e) {


            if ($("#oos_add").valid()) {

                if (check_validations() == true) {


                    e.preventDefault();

                    var form = $('#oos_add')[0];

                    // Create an FormData object
                    var formData = new FormData(form);
                    if (jQuery('#impact_files').val()) {
                        jQuery.each(jQuery('#impact_files')[0].files, function (i, file) {
                            formData.append('all_impact_files[' + i + ']', file);
                        });
                    }
                    jQuery.each(jQuery('#details_files')[0].files, function (i, file) {
                        formData.append('all_details_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#client_files')[0].files, function (i, file) {
                        formData.append('all_client_files[' + i + ']', file);
                    });

                    jQuery.each(jQuery('#l1_calculation_files')[0].files, function (i, file) {
                        formData.append('all_l1_calculation_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l1_power_fail_files')[0].files, function (i, file) {
                        formData.append('all_l1_power_fail_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l1_instrument_fail_files')[0].files, function (i, file) {
                        formData.append('all_l1_instrument_fail_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l1_incorrect_instrument_files')[0].files, function (i, file) {
                        formData.append('all_l1_incorrect_instrument_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l1_testing_error_files')[0].files, function (i, file) {
                        formData.append('all_l1_testing_error_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#l1_other_files')[0].files, function (i, file) {
                        formData.append('all_l1_other_files[' + i + ']', file);
                    });
                    jQuery.each(jQuery('#level_1_description_files')[0].files, function (i, file) {
                        formData.append('all_level_1_description_files[' + i + ']', file);
                    });
//                var formData = new FormData($("#oos_add")[0]);

                    $.ajax({
                        url: site_url + "/oos_master/save_oos",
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
                                    window.location = site_url + '/oos_master/edit_oos/' + data.oos_id;
                                }, 3000);

                            } else
                            {
                                $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving OOS Please try again later.</h4></div>");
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
            var $clone = $tr.clone();
            $clone.find(':text').val('').attr('required', 'required');
            $clone.find('select').val('').attr('required', 'required');
            $clone.find(':file').val('');
            $clone.find(':button').removeClass('hidden');
            $tr.after($clone);

        });
        $(document).on('click', '.remove_capa', function () {
            $(this).closest('tr').remove();
        });
    });
</script>