<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1> Instrument </h1>
    </section>        
    <!-- Main content -->
    <section class="content">
        <!-- Small boxes (Stat box) -->
        <div class="users view large-9 medium-8 columns content">
            <h3><?php echo $view_arc_maintenance->name; ?></h3>
            <div class="box box-info">
                <table class="table vertical-table">
                    <tr>
                        <th>Name</th>
                        <td><?php echo $view_arc_maintenance->name; ?></td>
                    </tr>
                    <tr>
                        <th>Make/Model</th>
                        <td><?php echo $view_arc_maintenance->model; ?></td>
                    </tr>
                    <tr>
                        <th>Model</th>
                        <td><?php echo $view_arc_maintenance->model; ?></td>
                    </tr>
                    <tr>
                        <th>Serial No</th>
                        <td><?php echo $view_arc_maintenance->serial_no; ?></td>
                    </tr>
                    <tr>
                        <th>Ref No.</th>
                        <td><?php echo $view_arc_maintenance->arc_ref; ?></td>
                    </tr>
                    <tr>
                        <th>Manufacturer</th>
                        <td><?php echo $view_arc_maintenance->manufacturer; ?></td>
                    </tr>
                    <tr>
                        <th>Initial Installation Date</th>
                        <td><?php echo date('d-M-Y', strtotime($view_arc_maintenance->initial_installation_date)); ?></td>
                    </tr>

                    <?php if ($view_arc_maintenance->e_type == 2 || $view_arc_maintenance->e_type == 0) { ?>
                        <tr>
                            <th>Initial Calibration Date</th>
                            <td><?php echo date('d-M-Y', strtotime($view_arc_maintenance->initial_calibration_date)); ?></td>
                        </tr>
                        <tr>
                            <th>Calibration Frequency</th>
                            <td><?php echo $view_arc_maintenance->calibration_frequency; ?></td>
                        </tr>
                    <?php } ?>
                    <tr>
                        <th>Initial Maintenance</th>
                        <td><?php echo $view_arc_maintenance->initial_maintenance; ?></td>
                    </tr>
                    <tr>
                        <th>Initial Maintenance Date</th>
                        <td><?php echo date('d-M-Y', strtotime($view_arc_maintenance->initial_maintenance_date)); ?></td>
                    </tr>
                    <tr>
                        <th>Maintenance Frequency</th>
                        <td><?php echo $view_arc_maintenance->maintenance_frequency; ?></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <?php
                            if (($view_arc_maintenance->status) == '1') {
                                echo "Active";
                            }

                            if (($view_arc_maintenance->status) == '2') {
                                echo "OnHold";
                            }

                            if (($view_arc_maintenance->status) == '0') {
                                echo "Deactive";
                            }
                            ?>  

                        </td>
                    </tr>
                    <tr>
                        <th>Created By</th>
                        <td><?php echo $view_arc_maintenance->username . ' ' . date('d-M-Y', strtotime($view_arc_maintenance->created)); ?></td>
                    </tr>
                </table>
                <div class="box-footer">
                    <a href="<?php echo site_url(); ?>/maintenance" class="btn btn-primary">Back</a> 
                </div>
            </div>
        </div>
    </section>
</div>
