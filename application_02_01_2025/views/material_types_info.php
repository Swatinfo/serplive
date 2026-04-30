 <!-- Content Wrapper. Contains page content -->
                <div class="content-wrapper">
                    <!-- Content Header (Page header) -->
                <section class="content-header">
                        <h1> Material Types </h1>
                </section>        
                <!-- Main content -->
                <section class="content">
                    <!-- Small boxes (Stat box) -->
                    <?php
                        foreach ($view_material as $m)
                        {
                    ?>
<div class="box box-info">
    <div class="users view large-9 medium-8 columns content">
        <h3><?php echo $m->name; ?></h3>
        <table class="table vertical-table">
            <tr>
                <th>Id</th>
                <td><?php echo $m->id; ?></td>
            </tr>
            <tr>
                <th>Name</th>
                <td><?php echo $m->name; ?></td>
            </tr>
            <tr>
                <th>Prefix</th>
                <td><?php echo $m->prefix; ?></td>
            </tr>
            <tr>
                <th>Created By</th>
                <td><?php echo $m->username.' '.date('d-M-Y H:i:s',  strtotime($m->created)); ?></td>
            </tr>
        </table>
        <div>
            <h4>Description</h4>
            <p><?php echo $m->description; ?></p>
        </div>
        <div class="box-footer">
            <a href="<?php echo site_url(); ?>/material_types" class="btn btn-primary">Back</a> 
        </div>
    </div>
</div>
                </section>
</div>
<?php
    }
?>