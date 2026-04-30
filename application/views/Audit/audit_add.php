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
    .main_details{
        border: 2px solid #00c0ef;
        padding: 10px;
    }
    .details_block{
        border: 1px solid #7fc02c;
        padding: 10px;
    }
    .error-span{
        text-transform: capitalize;
        color:#dd4b39 !important;
    }

</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Add Audit
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="audit_add" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <!--<div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>-->
                    <div class="form-group">
                        <div class="input text required">
                            <label for="audit_date">Audit Date</label>
                            <input type="text" name="audit_date" class="form-control audit_date"   id="audit_date"  readonly="" value=""/>
                        </div>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="reference_no">Ref No.</label>
                            <input type="text" name="reference_no" class="form-control reference_no"   id="reference_no" r value=""/>
                        </div>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="input text required">
                            <label for="audit_type">Audit Type</label>
                            <select name="audit_type" id="audit_type" class="form-control audit_type"  >
                                <option value="">----Select Type----</option>

                                <option value="1">Internal</option>
                                <option value="2">External</option>
                                <option value="3">Partner</option>


                            </select>
                        </div>
                    </div>


                    <br />

                    <div class="main_details">
                        <div class="details_block">
                            <div class="form-group">
                                <div class="input text required">
                                    <div class="col-md-6">
                                        <label for="">Observation Type</label>
                                    </div>
                                    <div class="col-md-6 right" style="text-align: right;">
                                        <a href="#" class="add_main_details btn btn_small btn-primary">Add</a>
                                        <a href="#" class="remove_main_details btn btn_small btn-danger">Remove</a>
                                    </div>
                                    <select name="observation_type[]" class="form-control observation_type"  >
                                        <option value="">----Select Observation Type----</option>
                                        <option value="1">Critical</option>
                                        <option value="2">Major</option>
                                        <option value="3">Minor</option>
                                        <option value="4">Other</option>
                                        <option value="5">Recommandation</option>
                                    </select>
                                </div>
                            </div>
                            <br />
                            <div class="form-group">
                                <div class="input text textarea">
                                    <label for="details">Details of Observation<span style="color:#7fc02c;">(Give detailed description of the Deviation.)</span></label>
                                    <input type="hidden" name="details_files_count[]" class="details_files_count" value="0" />
                                    <textarea  name="details[]" class="form-control details" ></textarea>
                                    <input type="file" name="details_files[]" class="form-control details_files" id="details_files" multiple>
                                </div>
                            </div>
                            <br />

                            <div class="form-group">
                                <div class="input text textarea">
                                    <label for="details">Observation Response<span style="color:#7fc02c;">(Give detailed of observation.)</span></label>
                                    <input type="hidden" name="response_detail_files_count[]" value="0" class="response_detail_files_count" />
                                    <textarea  name="response_details[]" class="form-control response_details" ></textarea>
                                    <input type="file" name="response_detail_files[]" class="form-control response_detail_files" id="response_detail_files" multiple>
                                </div>

                            </div>
                            <br />
                            <div class="form-group hidden">
                                <div class="input text required">
                                    <label for="target_date">Target Date</label>
                                    <input type="text" name="target_date[]" class="form-control target_date datepick"  readonly=""  value=""/>
                                </div>
                            </div>

                            <br />
                            <div class="form-group">
                                <div class="input text required">
                                    <label for="is_capa_required">Is proposed preventive action required? </label>
                                    <select name="is_capa_required[]" class="is_capa_required">
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>

                                </div>
                            </div>
                            <br />


                            <div class="show_capa" style="display: none;">
                                <input type="hidden" name="capa_rec_count[]" value="0" class="capa_rec_count" />

                                <table class="table table-bordered capa_table">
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
                                        <tr class="capa_table_tr">
                                            <td>
                                                <div>
                                                    <input type="text" class="form-control capa_action" name="capa_action[]"   value=""  />
                                                </div>
                                            </td>
                                            <td>
                                                <div>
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
                                                <div>
                                                    <input type="hidden" name="capa_files_count[]" value="0" class="capa_files_count" />
                                                    <input type="file"  name="capa_files[]" class="form-control capa_files" multiple >
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" class="form-control datepick closure_date" readonly="" name="closure_date[]"  value=""   />
                                                </div>
                                            </td>

                                            <td>
                                                <input type="button" value="Add CAPA" class="btn btn-success add_capa"/>
                                                <input type="button" value="Remove CAPA" class="btn btn-danger remove_capa hidden"/>
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <input type="text" class="hidden" id="audit_id" name="audit_id" />
                        <a href="<?php echo site_url(); ?>/audit" class="btn btn-primary">Back</a> 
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


    (function ($)
    {
        /**
         * Auto-growing textareas; technique ripped from Facebook
         * 
         * 
         * http://github.com/jaz303/jquery-grab-bag/tree/master/javascripts/jquery.autogrow-textarea.js
         */
        $.fn.autogrow = function (options)
        {
            return this.filter('textarea').each(function ()
            {
                var self = this;
                var $self = $(self);
                var minHeight = $self.height();
                var noFlickerPad = $self.hasClass('autogrow-short') ? 0 : parseInt($self.css('lineHeight')) || 0;
                var settings = $.extend({
                    preGrowCallback: null,
                    postGrowCallback: null
                }, options);

                var shadow = $('<div></div>').css({
                    position: 'absolute',
                    top: -10000,
                    left: -10000,
                    width: $self.width(),
                    fontSize: $self.css('fontSize'),
                    fontFamily: $self.css('fontFamily'),
                    fontWeight: $self.css('fontWeight'),
                    lineHeight: $self.css('lineHeight'),
                    resize: 'none',
                    'word-wrap': 'break-word'
                }).appendTo(document.body);

                var update = function (event)
                {
                    var times = function (string, number)
                    {
                        for (var i = 0, r = ''; i < number; i++)
                            r += string;
                        return r;
                    };

                    var val = self.value.replace(/&/g, '&amp;')
                            .replace(/</g, '&lt;')
                            .replace(/>/g, '&gt;')
                            .replace(/\n$/, '<br/>&#xa0;')
                            .replace(/\n/g, '<br/>')
                            .replace(/ {2,}/g, function (space) {
                                return times('&#xa0;', space.length - 1) + ' '
                            });

                    // Did enter get pressed?  Resize in this keydown event so that the flicker doesn't occur.
                    if (event && event.data && event.data.event === 'keydown' && event.keyCode === 13) {
                        val += '<br />';
                    }

                    shadow.css('width', $self.width());
                    shadow.html(val + (noFlickerPad === 0 ? '...' : '')); // Append '...' to resize pre-emptively.

                    var newHeight = Math.max(shadow.height() + noFlickerPad, minHeight);
                    if (settings.preGrowCallback != null) {
                        newHeight = settings.preGrowCallback($self, shadow, newHeight, minHeight);
                    }

                    $self.height(newHeight);

                    if (settings.postGrowCallback != null) {
                        settings.postGrowCallback($self);
                    }
                }

                $self.change(update).keyup(update).keydown({event: 'keydown'}, update);
                $(window).resize(update);

                update();
            });
        };
    })(jQuery);

    $(document).ready(function () {

        $('#audit_add').find("textarea").each(function () {
            $(this).autogrow();
        });

        var details_files_collection = [];
        var response_detail_files_collection = [];
//        var capa_files_collection = Array.from(Array(10), () => new Array(10)); 
        var capa_files_collection = [];
        for (var i = 0; i < 10; i++) {
            capa_files_collection[i] = [];
        }
        $(document).on('click', '.remove_main_details', function (e) {
            e.preventDefault();
            matched = $("a.remove_main_details");
            if (matched.size() == 1) {

            } else {
                $(this).closest('div.details_block').remove();
            }

        });

        $(document).on('change', '.details_files', function (e) {
            var file_count = 0;
            var file_collection = [];
            var files = e.target.files;
            $.each(files, function (i, file) {
                file_count++;
                file_collection.push(file);
            });
            $(this).closest('div').find('.details_files_count').val(file_count);
//            alert($(this).closest('div').find('.details_files_count').val());            
            details_files_collection[$('.details_files').index(this)] = file_collection;
//            console.log(details_files_collection);
        });
        $(document).on('change', '.response_detail_files', function (e) {
            var file_count = 0;
            var file_collection = [];
            var files = e.target.files;
            $.each(files, function (i, file) {
                file_count++;
                file_collection.push(file);
            });
            $(this).closest('div').find('.response_detail_files_count').val(file_count);
            response_detail_files_collection[$('.response_detail_files').index(this)] = file_collection;
//            console.log(response_detail_files_collection);
        });
        $(document).on('change', '.capa_files', function (e) {
            var file_count = 0;
            var file_collection = [];
            var files = e.target.files;
            $.each(files, function (i, file) {
                file_count++;
                file_collection.push(file);
            });
            $(this).closest('td').find('.capa_files_count').val(file_count);
            var insert_index = $(this).closest('.details_block').prevAll().length;
            var file_insert_index = parseInt($(this).closest('.capa_table').prev('.capa_table_tr').length) + 1;
//            alert(insert_index);
//            alert(file_insert_index);
            capa_files_collection[insert_index][file_insert_index] = file_collection;


//            console.info(capa_files_collection);
        });


        $(document).on("change", ".is_capa_required", function () {
//            alert();
//            var selectedValue = $(this).prop("checked");
            var checkRadio = $(this).val();
            if (checkRadio === "1") {
                $(this).closest('.details_block').find('.show_capa').show();
                var total_rows = $(this).closest('.details_block').find('.capa_table_tr').length;
                $(this).closest('.details_block').find('.capa_rec_count').val(total_rows);

            } else {
                $(this).closest('.details_block').find('.show_capa').hide();
                $(this).closest('.details_block').find('.capa_rec_count').val(0);
            }
        });

        $(document).on('click', '.add_main_details', function (e) {

            e.preventDefault();

//            var input_index = parseInt($('.o_type').length) + 1;


            $("div.details_block:last").clone().insertAfter("div.details_block:last");
            var obj = $(this).closest('.details_block').next('div');
            obj.find('textarea').val('');
            obj.find('input:text').val('');
            obj.find('select').val('');
            obj.find('.is_capa_required').val('0');
            obj.find('.show_capa').css('display', 'none');
            obj.find('input:file').val('');
            obj.find('.capa_files_count').val('0');
            obj.find('.response_detail_files_count').val('0');
            obj.find('.details_files_count').val('0');

            obj.find('input:text').attr('required', true);
            obj.find('select').attr('required', true);
            obj.find('textarea').attr('required', true);
            if (obj.find('.capa_table_tr').length > 1) {
                obj.find('.capa_table_tr').each(function (index) {
                    if (index > 0) {
                        $(this).remove();
                    }
                })
            }



        });


        $('.multiselect-ui').multiselect({
            "includeSelectAllOption": true
        });
        $('.target_date').datetimepicker({
            format: "dd-M-yyyy",
            autoclose: true,
            todayHighlight: true,
            minView: 2,
            startDate: new Date()
        });
        $('.audit_date').datetimepicker({
            format: "dd-M-yyyy",
            autoclose: true,
            todayHighlight: true,
            minView: 2,
            endDate: '+0d',
//            startDate: new Date()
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

        $('#audit_add').find("input:text").keyup(function (e) {

            if ($(this).val().trim() == "") {
                $(this).closest('div').removeClass('has-error');
                $(this).closest('div').find('span').remove()
            }
        });
        $('#audit_add').find("textarea").keyup(function (e) {
            if ($(this).val().trim().length > 0) {
                $(this).closest('div').removeClass('has-error');
                $(this).closest('div').find('span').remove()
            }
        });
        $('#audit_add').find("select").change(function (e) {
            if ($(this).val().trim() == "") {
                $(this).closest('div').removeClass('has-error');
                $(this).closest('div').find('span').remove()
            }
        });
        $("#add").on("click", function (e) {
            var is_valid = true;
            $('#audit_add').find("input:text:visible").each(function () {
                if ($(this).hasClass("hidden")) {
                    return true;
                }
                if ($(this).attr("type") == "hidden") {
                    return true;
                }
                if ($(this).val().trim() == "") {

                    $(this).closest('div').removeClass('has-error');
                    $(this).closest('div').find('span').remove();

                    $(this).closest('div').addClass('has-error');
                    var name = $(this).attr('name');
                    name = name.replace(/[^a-zA-Z ]/g, " ");
                    is_valid = false;
                    var span = $('<span />').text(name + " is required").attr({'class': 'error-span'});

                    span.insertAfter($(this));
                } else {
                    $(this).closest('div').removeClass('has-error');
                    $(this).closest('div').find('span').remove();
                }

            });

            $('#audit_add').find("textarea:visible").each(function () {

                if ($(this).val().trim().length <= 0) {

                    $(this).closest('div').removeClass('has-error');
                    $(this).closest('div').find('span').remove();

                    $(this).closest('div').addClass('has-error');

                    var name = $(this).attr('name');
                    name = name.replace(/[^a-zA-Z ]/g, " ");
                    is_valid = false;
                    var span = $('<span />').text(name + " is required").attr({'class': 'error-span'});

                    span.insertAfter($(this));
                } else {
                    $(this).closest('div').removeClass('has-error');
                    $(this).closest('div').find('span').remove();
                }
            });
            $('#audit_add').find("select:visible").each(function () {


                if ($(this).val().trim() == "") {

                    $(this).closest('div').removeClass('has-error');
                    $(this).closest('div').find('span').remove();

                    $(this).closest('div').addClass('has-error');

                    var name = $(this).attr('name');
                    name = name.replace(/[^a-zA-Z ]/g, " ");
                    is_valid = false;
                    var span = $('<span />').text(name + " is required").attr({'class': 'error-span'});

                    span.insertAfter($(this));
                } else {
                    $(this).closest('div').removeClass('has-error');
                    $(this).closest('div').find('span').remove();
                }
            });
//            alert(is_valid);
            if (is_valid) {

                e.preventDefault();
                var form = $('#audit_add')[0];
                // Create an FormData object
                var formData = new FormData(form);
//                formData.append('details_files', details_files_collection[0]);
//                formData.append('response_detail_files', response_detail_files_collection[0]);
//                formData.append('capa_files', capa_files_collection[0]);
//                alert("came hre");
                $.ajax({
                    url: site_url + "/audit/save_audit",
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
                                // window.location = site_url + '/audit/edit_audit/' + data.audit_id;
                                window.location = site_url + '/audit';
                                //                                        $('#sop_id').val(data.sop_id);
                            }, 3000);
                        } else
                        {
                            $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving SOP Please try again later.</h4></div>");
                        }
                    }
                });
            }
        });
        $(document).on('click', '.add_capa', function () {


            var $tr = $(this).closest('tr');
            var $tbody = $(this).closest('tbody');
            var $clone = $tr.clone();
            $clone.find(':text').val('');
            $clone.find('select').val('');
            $clone.find(':file').val('');
            $clone.find(':button').removeClass('hidden');
            $tbody.append($clone);
            var total_rows = $(this).closest('.show_capa').find('.capa_table_tr').length;
            $(this).closest('.show_capa').find('.capa_rec_count').val(total_rows);
//            alert($(this).closest('.show_capa').find('.capa_rec_count').val());
        });
        $(document).on('click', '.remove_capa', function () {
//            alert($(this).closest('.show_capa').find('.capa_rec_count').val());
            var total_rows = $(this).closest('.show_capa').find('.capa_table_tr').size();
            total_rows = parseInt(total_rows) - 1;
            $(this).closest('.show_capa').find('.capa_rec_count').val(total_rows);
//            alert($(this).closest('.show_capa').find('.capa_rec_count').val());
            $(this).closest('tr').remove();
        });
    });
</script>