<style>
    /* Absolute Center Spinner */
    .loading {
        display: none;
        position: fixed;
        z-index: 999;
        height: 2em;
        width: 2em;
        overflow: show;
        margin: auto;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
    }

    /* Transparent Overlay */
    .loading:before {
        content: '';
        display: block;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(rgba(20, 20, 20, .8), rgba(0, 0, 0, .8));

        background: -webkit-radial-gradient(rgba(20, 20, 20, .8), rgba(0, 0, 0, .8));
    }

    /* :not(:required) hides these rules from IE9 and below */
    .loading:not(:required) {
        /* hide "loading..." text */
        font: 0/0 a;
        color: transparent;
        text-shadow: none;
        background-color: transparent;
        border: 0;
    }

    .loading:not(:required):after {
        content: '';
        display: block;
        font-size: 10px;
        width: 1em;
        height: 1em;
        margin-top: -0.5em;
        -webkit-animation: spinner 150ms infinite linear;
        -moz-animation: spinner 150ms infinite linear;
        -ms-animation: spinner 150ms infinite linear;
        -o-animation: spinner 150ms infinite linear;
        animation: spinner 150ms infinite linear;
        border-radius: 0.5em;
        -webkit-box-shadow: rgba(255, 255, 255, 0.75) 1.5em 0 0 0, rgba(255, 255, 255, 0.75) 1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) 0 1.5em 0 0, rgba(255, 255, 255, 0.75) -1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) -1.5em 0 0 0, rgba(255, 255, 255, 0.75) -1.1em -1.1em 0 0, rgba(255, 255, 255, 0.75) 0 -1.5em 0 0, rgba(255, 255, 255, 0.75) 1.1em -1.1em 0 0;
        box-shadow: rgba(255, 255, 255, 0.75) 1.5em 0 0 0, rgba(255, 255, 255, 0.75) 1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) 0 1.5em 0 0, rgba(255, 255, 255, 0.75) -1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) -1.5em 0 0 0, rgba(255, 255, 255, 0.75) -1.1em -1.1em 0 0, rgba(255, 255, 255, 0.75) 0 -1.5em 0 0, rgba(255, 255, 255, 0.75) 1.1em -1.1em 0 0;
    }

    /* Animation */

    @-webkit-keyframes spinner {
        0% {
            -webkit-transform: rotate(0deg);
            -moz-transform: rotate(0deg);
            -ms-transform: rotate(0deg);
            -o-transform: rotate(0deg);
            transform: rotate(0deg);
        }
        100% {
            -webkit-transform: rotate(360deg);
            -moz-transform: rotate(360deg);
            -ms-transform: rotate(360deg);
            -o-transform: rotate(360deg);
            transform: rotate(360deg);
        }
    }

    @-moz-keyframes spinner {
        0% {
            -webkit-transform: rotate(0deg);
            -moz-transform: rotate(0deg);
            -ms-transform: rotate(0deg);
            -o-transform: rotate(0deg);
            transform: rotate(0deg);
        }
        100% {
            -webkit-transform: rotate(360deg);
            -moz-transform: rotate(360deg);
            -ms-transform: rotate(360deg);
            -o-transform: rotate(360deg);
            transform: rotate(360deg);
        }
    }

    @-o-keyframes spinner {
        0% {
            -webkit-transform: rotate(0deg);
            -moz-transform: rotate(0deg);
            -ms-transform: rotate(0deg);
            -o-transform: rotate(0deg);
            transform: rotate(0deg);
        }
        100% {
            -webkit-transform: rotate(360deg);
            -moz-transform: rotate(360deg);
            -ms-transform: rotate(360deg);
            -o-transform: rotate(360deg);
            transform: rotate(360deg);
        }
    }

    @keyframes spinner {
        0% {
            -webkit-transform: rotate(0deg);
            -moz-transform: rotate(0deg);
            -ms-transform: rotate(0deg);
            -o-transform: rotate(0deg);
            transform: rotate(0deg);
        }
        100% {
            -webkit-transform: rotate(360deg);
            -moz-transform: rotate(360deg);
            -ms-transform: rotate(360deg);
            -o-transform: rotate(360deg);
            transform: rotate(360deg);
        }
    }

</style>
<div class="loading">Loading&#8230;</div>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->

    <?php
    if ($this->session->flashdata('add_arc_maintenance')) {
        $msg = $this->session->flashdata('add_arc_maintenance');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    if ($this->session->flashdata('update_arc_maintenance')) {
        $msg = $this->session->flashdata('update_arc_maintenance');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
//        foreach ($permissions as $permission){}
    }
    ?>
    <div id="delete_arc_product" onclick="this.classList.add('hidden')">
    </div>
    <section class="content-header">
        <h1>
            Report
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="box box-info">
            <div class="form-horizontal columns content">
                <form id="generate_report" method="post" class="generate_report" accept-charset="utf-8"
                      enctype="multipart/form-data">
                    <fieldset>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label" for="client">Client</label>
                                    <div class="col-md-8">

                                        <select id="client" name="client" class="form-control">
                                            <option value=""> - - - - - - Select Client - - - - - - -</option>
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
                                            <option value=""> - - - - - - Select Product - - - - - -</option>
                                        </select>
                                        <span class="help-block err_msg" style="display: none; color: #a94442;">Product Already Available With this Client</span>
                                    </div>
                                </div>

                                <div class="form-group">

                                    <label class="col-md-4 control-label" for="start_date">Analysis Start Date</label>
                                    <div class="col-md-8">
                                        <input type="" name="start_date" value="01-Jan-<?php echo date('Y') - 1; ?>"
                                               class="form-control datepicker" id="start_date" readonly=""/>
                                    </div>
                                </div>
                                <br>
                                <div class="form-group">

                                    <label class="col-md-4 control-label" for="end_date">Analysis End Date</label>
                                    <div class="col-md-8">
                                        <input type="" name="end_date" value="31-Dec-<?php echo date('Y') - 1; ?>"
                                               class="form-control datepicker" id="end_date" readonly=""/>
                                    </div>
                                </div>
                                <br>

                                <?php
                                $show_page_number = " hidden ";
                                if ($this->session->userdata('is_sys_admin') === '1') {
                                    $show_page_number = " test ";
                                }
                                ?>
                                <div class="form-group <?php echo $show_page_number; ?>">

                                    <label class="col-md-4 control-label" for="end_date">Page Number</label>
                                    <div class="col-md-8">
                                        <select id="page_number" name="page_number" class="form-control">
                                            <option value=""> - - - - - - Select Page - - - - - -</option>
                                            <?php
                                            for ($i = 1; $i <= 50; $i++) {
                                                echo '<option value="' . $i . '"> Page ' . $i . ' </option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <br>

                            </div>
                        </div>
                        <br/><br/>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>" class="btn btn-primary back">Back</a>
                            <button class="btn btn-success get_report" type="button" id="get_report">Generate Report
                            </button>
                            <div id="status_update" style="display: none;">
                                <p><img src="<?php echo base_url('images/loader.gif'); ?>"> Please Wait...</p>
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
        <div class="box box-info" style="    overflow: auto;">
            <div id="result" class="result">

            </div>
            <table id="datatable" class="table table-bordered table-striped nowrap">
                <!--                <thead class="table_head">
                                    <tr>
                                        <td>ID</td>
                                        <td>Specification ID</td>
                                    </tr>

                                </thead>
                                <tbody class="table_body"></tbody>-->
            </table>
        </div>
    </section><!-- /.content -->
</div><!-- /.box -->
<?php
set_time_limit(0);
?>
<script>
    $(document).ready(function () {

        var page_url = site_url + "/Report/generate_report";
        <?php if ($this->session->userdata('is_sys_admin') === '1') { ?>
        page_url = site_url + "/Report/generate_report_new";
        <?php } ?>

        $.ajaxSetup({async: false});
        $('#start_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true
        }).on("changeDate", function (selected) {
            var minDate = new Date(selected.date.valueOf());
            $('#end_date').datepicker('setStartDate', minDate);
        });
        $('#end_date').datepicker({
            autoclose: true,
            format: "dd-M-yyyy",
            todayHighlight: true
        });

        /* $('#datatable').DataTable({
             "scrollX": 2100,
             dom: 'lBfrtip',
             "pageLength": -1,
             "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
             'bDestroy': true,
             buttons: [
                 {
                     extend: 'copy',
                     filename: "TestResults",

                 },
                 {
                     extend: 'csv',
                     filename: "TestResults",

                 },
                 {
                     extend: 'excel',
                     filename: "TestResults",

                 }
             ]

         });*/
        <?php if ($this->session->userdata('is_sys_admin') === '1') { ?>

        var all_client_products = [];
        var all_client_products_name = [];
       /*$('#client > option').each(function () {
            var client = this.value;
            var client_text = this.text;
            if (client != "") {
                $('#client').val(client);
                $.ajax({
                    type: 'POST',
                    url: site_url + "/Report/add_time_clients_product",
                    data: {client_id: client},
                    success: function (data) {
                        $('#product').html('<option value=""> - - - - - - Select Product - - - - - - </option>');
                        $('#product').append(data);

                        $('#product > option').each(function () {
                            var product = $(this).val();
                            var product_text = $(this).text();
                            if (product != "") {
                                all_client_products.push([client, product]);
                                all_client_products_name.push([client_text, product_text]);
                            }
                        });
                    }
                });
            }
        });*/


        var busy;
        var lines;
        var currentIndex = 0;
        var is_table = 0;

        function checkNext() {


//            console.log("-----" + currentIndex);
            var product_index = currentIndex;

            var value = all_client_products[product_index];
            var prod_index = product_index;
            var array = all_client_products[product_index];
//            if (product_index != 990) {
//                console.log("----- came here");
//                currentIndex++;
//                checkNext();
//                return false;
//            }else{
//                console.log("....."+value[0]);
//                console.log("....."+value[1]);
//                checkNext();
//                return false;
//            }

            $('.loading').show();
            console.log(product_index + "---" + all_client_products_name[product_index][0] + "====" + all_client_products_name[product_index][1]);

            $('.result').html('');

            if (product_index > 0) {
                $('#datatable').DataTable().clear().destroy();
            }
            var log_text = product_index + "---" + all_client_products_name[product_index][0] + "====" + all_client_products_name[product_index][1];
            $.ajax({
                type: "GET",

//                url: site_url + "/Report/generate_report",
                url: page_url,
                data: {
                    'client': value[0],
                    'product': value[1],
                    'log_text': log_text,
                    'start_date': $('#start_date').val(),
                    'end_date': $('#end_date').val()
                },
                success: function (data) {
                    data = JSON.parse(data);
                    console.log(data);

                    var data_failed = " _ ";
                    if (data.status == "failed") {
                        data_failed = " _ No records _ ";
                    }
                    $('.result').html(data.array_data);
                    $('#datatable').html(data.table_data);
                    is_table = 1;
                    $('#datatable').DataTable({
                        "scrollX": 2100,
                        dom: 'lBfrtip',
                        "Sort": false,
                        'bDestroy': true,
                        "pageLength": -1,
                        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
                        buttons: [
                            {
                                extend: 'copy',
                                filename: product_index + data_failed + all_client_products_name[product_index][0] + " - " + all_client_products_name[product_index][1] + " From " + $('#start_date').val() + " To " + $('#end_date').val(),

                            },
                            {
                                extend: 'csv',
                                filename: product_index + data_failed + all_client_products_name[product_index][0] + " - " + all_client_products_name[product_index][1] + " From " + $('#start_date').val() + " To " + $('#end_date').val(),

                            },
                            {
                                extend: 'excel',
                                filename: product_index + data_failed + all_client_products_name[product_index][0] + " - " + all_client_products_name[product_index][1] + " From " + $('#start_date').val() + " To " + $('#end_date').val(),

                            }
                        ]

                    });
                    $('.buttons-csv').click();
                    $('.loading').hide();
                    setTimeout(function () {
                        currentIndex++; //Increase the counter   
                        checkNext();
                    }, 2000);

                }
            });
            return false;
        }

        var is_called = 0;
        setTimeout(function () {

            <?php if ($this->session->userdata('is_sys_admin') === '1') { ?>
            if (is_called == 0) {
                console.log('called');
                // checkNext();
                is_called = 1;
            }
            <?php } ?>
        }, 5000);
        <?php } ?>


        function downloaddata(value, product_index, array) {

        }


        $('#generate_report').validate({
            rules: {
                client: {
                    required: true
                },
                product: {
                    required: true
                },
                start_date: {
                    required: true
                },
                end_date: {
                    required: true
                },
            },
            messages: {
                client: {
                    required: "Please select client"
                },
                product: {
                    required: "Please select product"
                },
                start_date: {
                    required: "Please select start date"
                },
                end_date: {
                    required: "Please select end date"
                },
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

        $('#client').change(function () {
            var client_id = $.trim($('#client').val());
            if (client_id !== '') {
                $.ajax({
                    type: 'POST',
                    url: site_url + "/Report/add_time_clients_product",
                    data: {client_id: client_id},
                    success: function (data) {
//                                alert(data);
                        $('#product').html('<option value=""> - - - - - - Select Product - - - - - - </option>');
                        $('#product').append(data);
                    }
                })
            } else {
                $('#product').html('<option value=""> - - - - - - Select Product - - - - - - </option>')
            }
        });
        var clicked = false;

        $(document).on('click', '#get_report', function () {
            if ($("#generate_report").valid()) {

                $('.result').html('');
                $('.loading').show();
                $('#datatable').html('');
                var log_text = "";
                $.ajax({
                    type: "GET",
//                    processData: false,
                    async: true,
                    //                url: site_url + "/Report/generate_report",
                    url: page_url,
                    data: {
                        'client': $('#client').val(),
                        'product': $('#product').val(),
                        'start_date': $('#start_date').val(),
                        'end_date': $('#end_date').val(),
                        'page': $('#page_number').val(),
                        "log_text": log_text,

                    },
                    success: function (data) {
                        $('.loading').hide();
                        data = JSON.parse(data);
                        if (data.status == "failed") {
                            $('.result').html(data.message);
                        } else {
//                            $('.result').html(data.array_data);

                            if (clicked == true) {
                                $('#datatable').DataTable().clear().destroy();
                            }
                            clicked = true;

                            $('#datatable').html(data.table_data);

                            $('#datatable').DataTable({
                                "scrollX": 2100,
                                dom: 'lBfrtip',
                                "pageLength": -1,
                                "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
                                'bDestroy': true,
                                buttons: [
                                    {
                                        extend: 'copy',
                                        filename: $("#client option:selected").text() + " - " + $("#product option:selected").text() + " From " + $('#start_date').val() + " To " + $('#end_date').val(),

                                    },
                                    {
                                        extend: 'csv',
                                        filename: $("#client option:selected").text() + " - " + $("#product option:selected").text() + " From " + $('#start_date').val() + " To " + $('#end_date').val(),

                                    },
                                    {
                                        extend: 'excel',
                                        filename: $("#client option:selected").text() + " - " + $("#product option:selected").text() + " From " + $('#start_date').val() + " To " + $('#end_date').val(),

                                    }
                                ]

                            });
                        }
                    }
                });
            }
        });
    });

</script>