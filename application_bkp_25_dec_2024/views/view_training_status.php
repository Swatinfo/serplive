<style>
    .red {
        color: red !important;
        font-weight: bold;
    }
</style>
<?php

function date_compare($element1, $element2)
{
    $datetime1 = strtotime($element1['Completed_date']);
    $datetime2 = strtotime($element2['Completed_date']);
    return $datetime1 - $datetime2;
}

usort($all_status, 'date_compare');

?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_user')) {
        $msg = $this->session->flashdata('add_user');
    ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
    <?php
    }
    if ($this->session->flashdata('update_user')) {
        $msg = $this->session->flashdata('update_user');
    ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
    <?php
    }
    ?>
    <div id="user_delete" onclick="this.classList.add('hidden')">
    </div>
    <section class="content-header">
        <h1>
            Training's Status
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                Training Status for <?php echo $trainings->name; ?>
            </h4>
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>


                                <th style="width: 3%;">Trainee Username</th>
                                <th style="width: 3%;">Trainee Name</th>
                                <th style="width: 10%;">Targe Date</th>
                                <th style="width: 10%;">Completed Date</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            //                            echo print_r($trainings,true);
                            $index = 1;
                            foreach ($all_status as $row) {
                                //                            if ($row['userStatus'] == 1 && $row['is_delete'] == 1) {
                                //                                continue;
                                //                            }
                                //                                echo "<pre>".print_r($row,true)."</pre>";
                                $row_color = "";
                                if ($row['Completed_date'] == "00-00-0000") {
                                    $row_color = "red";
                                }
                                echo "<tr class='" . $row_color . "'>";
                                echo "<td>" . $index . " " . $row['username'] . "</td>";
                                echo "<td>" . $row['Trainee_name'] . "</td>";
                                echo "<td>" . $row['Targe_date'] . "</td>";
                                if ($row['userStatus'] != 1 && $row['Completed_date'] == "00-00-0000") {
                                    echo "<td>No longer with " . PRODUCT_NAME . "</td>";
                                } else {
                                    echo "<td>" . $row['Completed_date'] . "</td>";
                                }
                                echo "</tr>";
                                $index++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->

<script>
    $(function() {
        $("#datatable").dataTable({
            "bPaginate": true,
            "bLengthChange": true,
            "bFilter": true,
            "bSort": true,
            "bInfo": true,
            "bAutoWidth": false,
            "scrollX": 1500,
            "autoWidth": false,
            "order": [
                [5, "ASC"]
            ]
        });
    });
</script>