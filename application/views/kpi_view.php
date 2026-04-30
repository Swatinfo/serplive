<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1> KPI on - <?php echo date('d-m-Y', strtotime($view_kpi[0]->kpi_created_at)); ?>  </h1>
    </section>        
    <!-- Main content -->
    <section class="content">
        <!-- Small boxes (Stat box) -->
        <?php
        foreach ($view_kpi as $a) {
           
            ?>
            <div class="box box-info">
                <div class="users view large-9 medium-8 columns content">

                    <table class="table vertical-table">
                        <tr>
                            <th>Created By</th>
                            <td><?php echo $a->username; ?></td>
                        </tr>
                        <tr>
                            <th>Date</th>
                            <td><?php echo date('d-M-Y H:i:s', strtotime($a->kpi_created_at)); ?></td>
                        </tr>
                        <tr>
                            <th>Work Done</th>
                            <td><?php echo $a->kpi_text; ?></td>
                        </tr>

                        <tr>
                            <th>Is KPI Approved?</th>
                            <td><?php
                                if ($a->is_kpi_approved === "1") {
                                    echo "Approved";
                                } else {
                                    echo "Waiting for approval";
                                }
                                ?></td>
                        </tr>
                        <?php if ($permissions->edit_rec === '1') { ?>
                            <tr>
                                <th>Manager Comment</th>
                                <td>
                                    <?php echo $a->kpi_comment; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Approver Name</th>
                                <td>
                                    <?php echo $a->approver_name; ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                    <div class="box-footer">
                        <a href="<?php echo site_url(); ?>/kpi" class="btn btn-primary">Back</a> 
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php
}
?>