 <!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1> Locations </h1>
    </section>        
        <!-- Main content -->
    <section class="content">
        <!-- Small boxes (Stat box) -->
        <?php
            foreach ($view_location as $location)
            {
        ?>
        <div class="box box-info">
            <div class="users view large-9 medium-8 columns content">
                <h3><?php echo $location->name; ?></h3>
                <table class="table vertical-table">
                    <tr>
                        <th>Name</th>
                        <td><?php echo $location->name; ?></td>
                    </tr>
                     <tr>
                        <th>Created By</th>
                        <td><?php echo $location->username.' '.date('d-M-Y H:i:s',  strtotime($location->created));?></td>
                    </tr>
                    <tr>
                        <th>Is Occupied</th>
                        <td>
                            <?php 
                                if($location->is_occupied == '0')
                                    echo $location = 'No';
                                else
                                    echo $location = 'Yes';
                            ?>
                        </td>
                    </tr>
                </table>
                <div class="box-footer">
                    <a href="<?php echo site_url(); ?>/locations" class="btn btn-primary">Back</a> 
                </div>
            </div>
        </div>
</section>
</div>
<?php
    }
?>