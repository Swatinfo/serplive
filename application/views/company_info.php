<!-- Content Wrapper. Contains page content -->
                <div class="content-wrapper">
                    <!-- Content Header (Page header) -->
                <section class="content-header">
                        <h1> Company Masters </h1>
                </section>        
                <!-- Main content -->
                <section class="content">
                    <!-- Small boxes (Stat box) -->
                    <?php
                        foreach ($view_companies as $company)
                        {
                    ?>
<div class="box box-info">
    <div class="users view large-9 medium-8 columns content">
        <h3><?php echo $company->name; ?></h3>
        <table class="table vertical-table">
            <tr>
                <th>Company Name</th>
                <td><?php echo $company->name; ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo $company->email; ?></td>
            </tr>
            <tr>
                <th>Contact Person</th>
                <td><?php echo $company->contact_person; ?></td>
            </tr>
            <tr>
                <th>Phone Number</th>
                <td><?php echo $company->phone_number; ?></td>
            </tr>
            <tr>
                <th>Fax</th>
                <td><?php echo $company->fax; ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?php echo $company->address; ?></td>
            </tr>
            <tr>
                <th>Allowed IP Addresses for outside access</th>
                <td><?php echo $company->allowed_ips; ?></td>
            </tr>
            <tr>
                <th>Created By</th>
                <td><?php echo $company->username.' '.date('d-M-Y H:i:s',  strtotime($company->created)); ?></td>
            </tr>
        </table>
        <div class="box-footer">
            <a href="<?php echo site_url(); ?>/company_masters" class="btn btn-primary">Back</a> 
        </div>
    </div>
</div>
                </section>
</div>
<?php
    }
?>