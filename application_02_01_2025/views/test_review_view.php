<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_client_specification')) {
        $msg = $this->session->flashdata('add_client_specification');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    if ($this->session->flashdata('update_client_specification')) {
        $msg = $this->session->flashdata('update_client_specification');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    ?>
    <section class="content-header">
        <h1>
            Test Reviews
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <div class="box">
                <div class="box-body">
                    <table id="datatable" class="table table-bordered table-striped nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Client Specific Id</th>
                                <th>Product Name</th>
                                <th>Client Name</th>
                                <th>Client Specific Reference No</th>
                                <th>Client Method Reference No</th>
                                <th>Specific Reference No</th>
                                <th>Method Reference No</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($client_specification as $cs) { ?>
                                <tr>
                                    <td>
                                        <a href="<?php echo site_url(); ?>/test_review/view/<?php echo $cs->specification_id; ?>" class="btn btn-primary">View</a>
                                    </td>
                                    <td id="id"><?php echo $cs->specification_id; ?></td>
                                    <td><?php echo $cs->p_name; ?></td>
                                    <td><?php echo $cs->client_name; ?></td>
                                    <td><?php echo $cs->client_specific_reference_no; ?></td>
                                    <td><?php echo $cs->client_method_reference_no; ?></td>
                                    <td><?php echo $cs->arc_specific_reference_no; ?></td>
                                    <td><?php echo $cs->arc_method_reference_no; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->

<script>
    $(function ()
    {
        $("#datatable").dataTable({
            "bPaginate": true,
            "bLengthChange": true,
            "bFilter": true,
            "bSort": true,
            "bInfo": true,
            "bAutoWidth": false,
            "scrollX": 1400
        });
    });
</script>