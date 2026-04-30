 <!-- Content Wrapper. Contains page content -->
                <div class="content-wrapper">
                    <!-- Content Header (Page header) -->
                <section class="content-header">
                        <h1> Status Masters </h1>
                </section>        
                <!-- Main content -->
                <section class="content">
                    <!-- Small boxes (Stat box) -->
                    <?php
                        foreach ($view_status as $status)
                        {
                    ?>
<div class="box box-info">
    <div class="users view large-9 medium-8 columns content">
        <h3><?php echo $status->name; ?></h3>
        <table class="table vertical-table">
            <tr>
                <th>Name</th>
                <td><?php echo $status->name; ?></td>
            </tr>
            <tr>
                <th>Color</th>
                <td>
                    <span class="col-md-1" style="width:15px; height: 30px; border-radius: 50px; background-color: <?php echo $status->color; ?>" />
                </td>
            </tr>
            <tr>
                <th>Created By</th>
                <td><?php echo $status->username.' '.date('d-M-Y H:i:s',  strtotime($status->created_by)); ?></td>
            </tr>
        </table>
        <div class="box-footer">
            <a href="<?php echo site_url(); ?>/status_masters" class="btn btn-primary">Back</a> 
        </div>
    </div>
</div>
                </section>
</div>
<?php
    }
?>