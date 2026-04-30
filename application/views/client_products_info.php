<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1> Client Products </h1>
    </section>        
    <!-- Main content -->
    <section class="content">
        <!-- Small boxes (Stat box) -->
        <?php
        foreach ($c_products as $cp) {
            ?>
            <div class="users view large-9 medium-8 columns content">
                <h3><?php echo $cp->name; ?></h3>
                <div class="box box-info">
                    <table class="table vertical-table">
                        <tr>
                            <th>Name</th>
                            <td><?php echo $cp->name; ?></td>
                        </tr>
                        <tr>
                            <th>Strength</th>
                            <td><?php echo $cp->strength; ?></td>
                        </tr>
                        <tr>
                            <th>Unit</th>
                            <td><?php echo $cp->short_name; ?></td>
                        </tr>
                        <tr>
                            <th>Suffix</th>
                            <td><?php echo $cp->suffix; ?></td>
                        </tr>
                        <tr>
                            <th>Client</th>
                            <td><a href="<?php echo site_url(); ?>/clients/view/<?php echo $cp->c_id; ?>"><?php echo $cp->client_code; ?></a></td>
                        </tr>
                        <tr>
                            <th>Product Code</th>
                            <td><?php echo $cp->product_code; ?></td>
                        </tr>
                        <tr>
                            <th>Material Type</th>
                            <td><a href="<?php echo site_url(); ?>/material_types/view/<?php echo $cp->m_id; ?>"><?php echo $cp->material_name; ?></a></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <?php
                                if (($cp->status_master_id) == '1')
                                    echo 'Active';
                                if (($cp->status_master_id) == '2')
                                    echo 'OnHold';
                                if (($cp->status_master_id) == '0')
                                    echo 'Deactive';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Created By</th>
                            <td><?php echo $cp->username . ' ' . date('d-M-Y H:i:s', strtotime($cp->created)); ?></td>
                        </tr>
                    </table>
                    <div class="box-footer">
                        <a href="<?php echo site_url(); ?>/client_products" class="btn btn-primary">Back</a> 
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php
}
?>