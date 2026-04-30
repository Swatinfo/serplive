<div class="wrapper">
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                Generate Log Report
            </h1>
        </section>
        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-md-12">
                    <!-- general form elements disabled -->
                    <div class="box box-primary">
                        <div class="box-body">
                            <form class="arclog" id="arclog" role="form" onsubmit="return false;">
                                <!-- text input -->
                                <div class="form-group">
                                    <label>Module Name</label>
                                    <select class="form-control module_name" name="module_name" id="module_name"
                                        onfocus='this.size = 25;' onblur='this.size = 1;' onchange='this.size = 1;
                                            this.blur();'>
                                        <option value=""> - - - - - - Select Module - - - - - -</option>
                                        <option value="all" module_alias="All Changes">ALL</option>
                                        <?php
                                        foreach ($modules as $module) {
                                        ?>
                                            <option value="<?php echo $module->module_name; ?>"
                                                module_alias="<?php echo $module->module_alias; ?>"><?php echo $module->module_alias; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Start Date</label>
                                    <input type="text" class="form-control start_date" id="start_date" name="start_date"
                                        value="" readonly="" />
                                </div>
                                <div class="form-group">
                                    <label>End Date</label>
                                    <input type="text" class="form-control end_date" id="end_date" name="end_date"
                                        value="" readonly="" />
                                </div>
                                <div class="form-group">
                                    <button type="submit" id="print" class="btn  btn-success">Print</button>
                                    <button type="reset" id="btn" class="btn btn-danger"
                                        onclick="window.location.href = window.location.href">Cancel
                                    </button>
                                </div>
                            </form>
                        </div><!-- /.box-body -->
                    </div><!-- /.box -->
                </div><!--/.col (right) -->
            </div> <!-- /.row -->
        </section>
    </div><!-- /.content-wrapper -->
</div>
<script type="text/javascript">
    $(document).ready(function() {
        /* JQUERY VALIDATIONS */
        $('#arclog').validate({
            rules: {
                module_name: {
                    required: true
                },
                start_date: {
                    required: true
                },
                end_date: {
                    required: true
                }
            },
            messages: {
                module_name: {
                    required: "Please select module name"
                },
                start_date: {
                    required: "Please select start date"
                },
                end_date: {
                    required: "Please select end date"
                }
            },
            highlight: function(element) {
                $(element).closest('div').addClass('has-error');
            },
            unhighlight: function(element) {
                $(element).closest('div').removeClass('has-error');
            },
            errorElement: 'span',
            errorClass: 'has-error',
            errorPlacement: function(error, element) {
                if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else {
                    error.insertAfter(element);
                }
            }
        });

        $(".start_date").datepicker({
            format: "dd-M-yyyy",
            autoclose: true,
            todayHighlight: true,
        }).on("changeDate", function(selected) {
            endDate = new Date(selected.date.valueOf());
            endDate.setDate(endDate.getDate(new Date(selected.date.valueOf())));
            $('.end_date').datepicker('setStartDate', endDate);
        });
        $(".end_date").datepicker({
            format: "dd-M-yyyy",
            autoclose: true,
            todayHighlight: true,
        }).on("changeDate", function(selected) {
            startDate = new Date(selected.date.valueOf());
            startDate.setDate(startDate.getDate(new Date(selected.date.valueOf())));
            $('.start_date').datepicker('setEndDate', startDate);
        });

        $('#print').on('click', function() {
            if ($('#arclog').valid()) {
                var module_name = $('#module_name').val();
                var module_alias = $('#module_name').find(':selected').attr('module_alias');
                var start_date = $('#start_date').val();
                var end_date = $('#end_date').val();
                module_alias = module_alias.replace(/ /g, "|");


                window.open(base_url + 'Print_arclog/log_report_on_date/' + module_name + '/' + module_alias + '/' + start_date + '/' + end_date, '_blank');

                //                $.post(site_url + "/print_arclog/log_report_on_date", {module_name: module_name, module_alias : module_alias, start_date: start_date, end_date: end_date},
                //                function (data)
                //                {
                //                    var win = window.open(site_url + "/print_arclog/log_report_on_date");
                //                    with (win.document)
                //                    {
                //                        open();
                //                        write(data);
                //                        close();
                //                    }
                //                });
            }
        });
    });
</script>