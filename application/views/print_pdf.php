<div class="wrapper">
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                Log Report
            </h1>
        </section>
        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-md-12">
                    <!-- general form elements disabled -->
                    <div class="box box-primary">
                        <div class="box-body">
                            <table id="example1" class="table table-striped table-bordered" cellspacing="0"
                                   width="100%">
                                <thead>

                                <tr>
                                    <th colspan="5"><?php echo $module_name; ?> Details</th>
                                    <!--                                        <th style="display:none"></th>
                                                                            <th style="display:none"></th>
                                                                            <th style="display:none"></th>
                                                                            <th style="display:none"></th>-->
                                </tr>
                                <tr>
                                    <th colspan="2">Report Name :</th>
                                    <th colspan="3"><?php echo $module_name; ?></th>
                                    <!--                                        <th style="display:none"></th>
                                                                            <th style="display:none"></th>
                                                                            <th style="display:none"></th>-->
                                </tr>
                                <tr>
                                    <th colspan="2">From Date :</th>
                                    <th colspan="3"><?php echo date('d-M-Y', strtotime($start_date)); ?></th>
                                    <!--                                        <th style="display:none"></th>
                                                                            <th style="display:none"></th>
                                                                            <th style="display:none"></th>-->
                                </tr>
                                <tr>
                                    <th colspan="2">To Date :</th>
                                    <th colspan="3"><?php echo date('d-M-Y', strtotime($end_date)); ?></th>
                                    <!--                                        <th style="display:none"></th>
                                                                            <th style="display:none"></th>
                                                                            <th style="display:none"></th>-->
                                </tr>
                                <tr style="display: none;">
                                    <th>User</th>
                                    <th>Logged On</th>
                                    <th>Source</th>
                                    <th>Activity</th>
                                    <th>Reason</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td colspan="5" style="display: none;"></td>
                                    <td style="display:none"></td>
                                    <td style="display:none"></td>
                                    <td style="display:none"></td>
                                    <td style="display:none"></td>
                                </tr>
                                </tbody>
                            </table>
                            <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>

                                <tr>
                                    <th colspan="5"><?php echo $module_name; ?> Details</th>
                                    <!--                                        <th style="display:none"></th>
                                                                            <th style="display:none"></th>
                                                                            <th style="display:none"></th>
                                                                            <th style="display:none"></th>-->
                                </tr>
                                <tr>
                                    <th colspan="2">Report Name :</th>
                                    <th colspan="3"><?php echo $module_name; ?></th>
                                    <!--                                        <th style="display:none"></th>
                                                                            <th style="display:none"></th>
                                                                            <th style="display:none"></th>-->
                                </tr>
                                <tr>
                                    <th colspan="2">From Date :</th>
                                    <th colspan="3"><?php echo date('d-M-Y', strtotime($start_date)); ?></th>
                                    <!--                                        <th style="display:none"></th>
                                                                            <th style="display:none"></th>
                                                                            <th style="display:none"></th>-->
                                </tr>
                                <tr>
                                    <th colspan="2">To Date :</th>
                                    <th colspan="3"><?php echo date('d-M-Y', strtotime($end_date)); ?></th>
                                    <!--                                        <th style="display:none"></th>
                                                                            <th style="display:none"></th>
                                                                            <th style="display:none"></th>-->
                                </tr>
                                <tr>
                                    <th>User</th>
                                    <th>Logged On</th>
                                    <th>Source</th>
                                    <th>Activity</th>
                                    <th>Reason</th>
                                </tr>
                                </thead>
                                <tbody>


                                <?php
                                //                                echo "<pre>" . print_r($data_pdf, true) . "</pre>";
                                if (!empty($data_pdf)) {
                                    $date = date('d-M-Y', strtotime($data_pdf[0]->changes_created));
                                    ?>
                                    <tr>
                                        <td colspan="5">
                                            <b><?php echo date('d-M-Y', strtotime($date)); ?></b>
                                        </td>
                                        <td style="display:none"></td>
                                        <td style="display:none"></td>
                                        <td style="display:none"></td>
                                        <td style="display:none"></td>
                                    </tr>

                                    <?php
                                    foreach ($data_pdf as $print_data) {
                                        if ($date === date('d-M-Y', strtotime($print_data->changes_created))) {
                                            ?>
                                            <tr>
                                                <td>
                                                    <?php
                                                    echo ucfirst($print_data->username);
                                                    ?>
                                                </td>

                                                <td><?php
                                                    if ($module_name_ori == "stability_inventories") {
                                                        if (isset($print_data->moved_date)) {////
                                                            echo date('d-M-Y', strtotime($print_data->created));
                                                        } else {
                                                            echo date('d-M-Y', strtotime($print_data->created));
                                                        }
                                                    } else {
                                                        echo date('d-M-Y H:i:s', strtotime($print_data->created));
                                                    }
                                                    ?> </td>
                                                <td><?php echo $module_alias; ?> </td>
                                                <td><?php
                                                    if ($module_name_ori == "stability_inventories") {
                                                        if (isset($print_data->moved_date)) {
                                                            if ($print_data->stability_type == 2) {
                                                                echo  $print_data->arc_ref. " ".$print_data->moved_location;
                                                            } else {
                                                                echo $print_data->arc_ref . " moved to testing tracker " . $print_data->moved_location;
                                                            }
                                                        } else {
                                                            echo $print_data->activity;
                                                        }
                                                    } else {
                                                        echo $print_data->activity;
                                                    } ?> </td>

                                                <td><?php
                                                    if ($module_name_ori == "stability_inventories") {
                                                        if (isset($print_data->moved_date)) {
                                                            if ($print_data->stability_type == 2) {
                                                                echo "Pulled";
                                                            } else {
                                                                echo "Pulled";
                                                            }
                                                        } else {
                                                            echo $print_data->comment;
                                                        }
                                                    } else {
                                                        echo $print_data->comment;
                                                    } ?> </td>
                                            </tr>
                                            <?php
                                        } else {
                                            $date = date('d-M-Y', strtotime($print_data->changes_created))
                                            ?>
                                            <tr>
                                                <td colspan="5">
                                                    <b><?php echo date('d-M-Y', strtotime($date)); ?></b>
                                                </td>
                                                <td style="display:none"></td>
                                                <td style="display:none"></td>
                                                <td style="display:none"></td>
                                                <td style="display:none"></td>
                                            </tr>


                                            <tr>
                                                <!--                                                <td>-->
                                                <?php //echo ucfirst($print_data->username); ?><!--</td>-->
                                                <!--                                                <td>-->
                                                <?php //echo date('d-M-Y H:i:s', strtotime($print_data->created)); ?><!--</td>-->
                                                <!--                                                <td>-->
                                                <?php //echo $module_alias; ?><!--</td>-->
                                                <!--                                                <td>-->
                                                <?php //echo $print_data->activity; ?><!--</td>-->
                                                <!--                                                <td>-->
                                                <?php //echo $print_data->comment; ?><!--</td>-->

                                                <td>
                                                    <?php
                                                    echo ucfirst($print_data->username);
                                                    ?>
                                                </td>

                                                <td><?php
                                                    //                                                    if ($module_name_ori == "stability_inventories") {
                                                    //                                                        if (isset($print_data->moved_date)) {
                                                    ////                                                            $start = strtotime($print_data->moved_date . " 08:00:00");
                                                    ////                                                            $end = strtotime($print_data->moved_date . " 16:59:59");
                                                    ////
                                                    ////                                                            echo $randomDate = date("d-M-Y H:i:s", rand($start, $end));
                                                    //                                                            echo date('d-M-Y', strtotime($print_data->created));
                                                    //                                                        } else {
                                                    //                                                            echo date('d-M-Y H:i:s', strtotime($print_data->created));
                                                    //                                                        }
                                                    //                                                    } else {
                                                    echo date('d-M-Y H:i:s', strtotime($print_data->created));
                                                    //                                                    }
                                                    ?> </td>
                                                <td><?php echo $module_alias; ?> </td>
                                                <td><?php
                                                    if ($module_name_ori == "stability_inventories") {
                                                        if (isset($print_data->moved_date)) {
                                                            if ($print_data->stability_type == 2) {
                                                                echo $print_data->arc_ref. " ".$print_data->moved_location;
                                                            } else {
                                                                echo $print_data->arc_ref . " moved to testing tracker " . $print_data->moved_location;
                                                            }
                                                        } else {
                                                            echo $print_data->activity;
                                                        }
                                                    } else {
                                                        echo $print_data->activity;
                                                    } ?> </td>

                                                <td><?php
                                                    if ($module_name_ori == "stability_inventories") {
                                                        if (isset($print_data->moved_date)) {
                                                            if ($print_data->stability_type == 2) {
                                                                echo "Pulled";
                                                            } else {
                                                                echo "Pulled";
                                                            }
                                                        } else {
                                                            echo $print_data->comment;
                                                        }
                                                    } else {
                                                        echo $print_data->comment;
                                                    } ?> </td>

                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>

                                <?php } else {
                                    ?>
                                    <tr>
                                        <td colspan="5"><b>No Record Found...</b></td>
                                        <td style="display:none"></td>
                                        <td style="display:none"></td>
                                        <td style="display:none"></td>
                                        <td style="display:none"></td>
                                    </tr>
                                <?php }
                                ?>
                                </tbody>
                            </table>
                        </div><!-- /.box-body -->
                    </div><!-- /.box -->
                </div><!--/.col (right) -->
            </div>   <!-- /.row -->
        </section>
    </div><!-- /.content-wrapper -->
</div>
<style>
    /*body {margin:2em;}*/
</style>
<script>
    $(document).ready(function () {
        var file_name = '<?php echo $module_name; ?>'; // Function to convert an img URL to data URL
        function getBase64FromImageUrl(url) {
            var img = new Image();
            img.crossOrigin = "anonymous";
            img.onload = function () {
                var canvas = document.createElement("canvas");
                canvas.width = this.width;
                canvas.height = this.height;
                var ctx = canvas.getContext("2d");
                ctx.drawImage(this, 0, 0);
                var dataURL = canvas.toDataURL("image/png");
                return dataURL.replace(/^data:image\/(png|jpg);base64,/, "");
            };
            img.src = url;
        }

        // DataTable initialisation
        $('#example').DataTable({
            "dom": 'Bflirtp',
            "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
            "pageLength": -1,
            "paging": true,
            "AutoWidth": false,
            "aoColumns": [{"sWidth": "10%"}, {"sWidth": "20%"}, {"sWidth": "20%"}, {"sWidth": "30%"}, {"sWidth": "30%"}],
            "sorting": false,
            exportOptions: {
                columns: ':visible'
            },
            "buttons": [{
                header: true,
                text: 'Custom PDF',
                extend: 'pdfHtml5',
                filename: file_name,
                orientation: 'portrait', //landscape
                pageSize: 'A4', //A3 , A5 , A6 , legal , letter
                exportOptions: {
                    //                                columns: ':visible',
                    //                                search: 'applied',
                    //                                order: 'applied'
                },
                customize: function (doc) {
                    //Remove the title created by datatTables
                    doc.content.splice(0, 1);
//                        doc.content[1].table.widths = ['10%', '20%', '20%', '30%', '20%'];
//                        doc.content.tableHeader.rows = 5;
                    //Create a date string that we use in the footer. Format is dd-mm-yyyy
                    var formatter = new Intl.DateTimeFormat("en", {month: "short"});
                    var d = new Date();
                    jsDate = ('0' + d.getDate()).slice(-2) + "-" + (formatter.format(new Date())) + "-" + d.getFullYear() + " " + ('0' + d.getHours()).slice(-2) + ":" + ('0' + d.getMinutes()).slice(-2) + ":" + ('0' + d.getSeconds()).slice(-2);
                    var now = new Date();
                    //                                var jsDate = now.getDate() + '-' + (now.getMonth() + 1) + '-' + now.getFullYear();
                    // Logo converted to base64
                    // var logo = getBase64FromImageUrl('https://datatables.net/media/images/logo.png');
                    // The above call should work, but not when called from codepen.io
                    // So we use a online converter and paste the string in.
                    // Done on http://codebeautify.org/image-to-base64-converter
                    // It's a LONG string scroll down to see the rest of the code !!!
                    var logo = 'data:image/jpeg;base64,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ICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICA=';
                    // A documentation reference can be found at
                    // https://github.com/bpampuch/pdfmake#getting-started
                    // Set page margins [left,top,right,bottom] or [horizontal,vertical]
                    // or one number for equal spread
                    // It's important to create enough space at the top for a header !!!
                    doc.pageMargins = [20, 100, 20, 120];
                    // Set the font size fot the entire document
                    doc.defaultStyle.fontSize = 10;
                    // Set the fontsize for the table header
                    doc.styles.tableHeader.fontSize = 12;
                    // Create a header object with 3 columns
                    // Left side: Logo
                    // Middle: brandname
                    // Right side: A document title

                    // Create a footer object with 3 columns
                    // Left side: report creation date
                    // Right side: current page and total pages
                    doc['footer'] = (function (page, pages) {
                        return {
                            columns: [
                                {
                                    alignment: 'center',
                                    text: ['Created on: ', {text: jsDate.toString()}],
                                    width: 180,
                                },
                                {
                                    alignment: 'center',
                                    text: ['page ', {text: page.toString()}, ' of ', {text: pages.toString()}],
                                    width: 235
                                },
                                {
                                    alignment: 'right',
                                    text: ['Approved By ____________________'],
                                    width: 150
                                }
                            ],
                            margin: [8, 20, 0, 10]

                        }
                    });
                    var objLayout = {};
                    objLayout['hLineWidth'] = function (i) {
                        return .5;
                    };
                    objLayout['vLineWidth'] = function (i) {
                        return .5;
                    };
                    objLayout['hLineColor'] = function (i) {
                        return '#aaa';
                    };
                    objLayout['vLineColor'] = function (i) {
                        return '#aaa';
                    };
                    objLayout['paddingLeft'] = function (i) {
                        return 4;
                    };
                    objLayout['width'] = function (i) {
                        return 25;
                    };
                    objLayout['paddingRight'] = function (i) {
                        return 4;
                    };
                    objLayout['defaultBorder'] = function (i) {
                        return 'false';
                    }
                    doc.content[0].layout = objLayout;
                }
            }
            ]
        });
    });
</script>