 <!-- Content Wrapper. Contains page content -->
                <div class="content-wrapper">
                    <!-- Content Header (Page header) -->
                <section class="content-header">
                        <h1> Plan Masters </h1>
                </section>        
                <!-- Main content -->
                <section class="content">
                    <!-- Small boxes (Stat box) -->
                    <?php
                        foreach ($view_plan as $plan)
                        {
                    ?>
<div class="box box-info">
    <div class="users view large-9 medium-8 columns content">
        <h3><?php echo $plan->name; ?></h3>
        <table class="table vertical-table">
            <tr>
                <th>Name</th>
                <td><?php echo $plan->name; ?></td>
            </tr>
            <tr>
                <th>Days</th>
                <td><?php echo $plan->days; ?></td>
            </tr>
            <tr>
                <th>Created By`</th>
                <td><?php echo $plan->username.' '.date('d-M-Y H:i:s',  strtotime($plan->created)); ?></td>
            </tr>
        </table>
        <div class="box-footer">
            <a href="<?php echo site_url(); ?>/plan_masters" class="btn btn-primary">Back</a> 
        </div>
    </div>
</div>
                </section>
</div>
<?php
    }
?>