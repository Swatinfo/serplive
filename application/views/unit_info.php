 <!-- Content Wrapper. Contains page content -->
                <div class="content-wrapper">
                    <!-- Content Header (Page header) -->
                <section class="content-header">
                        <h1> Unit Masters </h1>
                </section>        
                <!-- Main content -->
                <section class="content">
                    <!-- Small boxes (Stat box) -->
                    <?php
                        foreach ($view_unit as $unit)
                        {
                    ?>
<div class="box box-info">
    <div class="users view large-9 medium-8 columns content">
        <h3><?php echo $unit->id; ?></h3>
        <table class="table vertical-table">
            <tr>
                <th>Short Name</th>
                <td><?php echo $unit->short_name; ?></td>
            </tr>
            <tr>
                <th>Full Name</th>
                <td><?php echo $unit->full_name; ?></td>
            </tr>
            <tr>
                <th>Created By</th>
                <td><?php echo $unit->username.' '.date('d-M-Y H:i:s',  strtotime($unit->created)); ?></td>
            </tr>
        </table>
        <div class="box-footer">
            <a href="<?php echo site_url(); ?>/unit_masters" class="btn btn-primary">Back</a> 
        </div>
    </div>
</div>
                </section>
</div>
<?php
    }
?>