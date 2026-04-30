<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1> Testing Tracker </h1>
    </section>        
    <!-- Main content -->
    <section class="content">
        <!-- Small boxes (Stat box) -->
        <?php
        foreach ($view_testing as $t) {
            
        }
        ?>
        <div class="users view large-9 medium-8 columns content">
            <h3><?php echo $t->id; ?></h3>
            <div class="box box-info">
                <table class="table vertical-table">
                    <tr>
                        <th>Id</th>
                        <td><?php echo $t->id; ?></td>
                    </tr>
                    <tr>
                        <th>Material Type</th>
                        <td><a href="<?php echo site_url(); ?>/material_types/view/<?php echo $t->m_id; ?>"><?php echo $t->m_name; ?></a></td>
                    </tr>
                    <tr>
                        <th>Additional Notes</th>
                        <td><?php echo $t->add_note; ?></td>
                    </tr>
                    <tr>
                        <th>Reference No</th>
                        <td><?php echo $t->arc_ref; ?></td>
                    </tr>
                    <tr>
                        <th>Batch No</th>
                        <td><?php echo $t->batch_no; ?></td>
                    </tr>
                    <tr>
                        <th>Expiry Date</th>
                        <td><?php echo $t->expiry_date; ?></td>
                    </tr>
                    <tr>
                        <th>Client</th>
                        <td><a href="<?php echo site_url(); ?>/clients/view/<?php echo $t->c_id; ?>"><?php echo $t->c_name; ?></a></td>
                    </tr>
                    <tr>
                        <th>Location</th>
                        <td><a href="<?php echo site_url(); ?>/locations/view/<?php echo $t->loc_id; ?>"><?php echo $t->loc_name; ?></a></td>
                    </tr>
                    <tr>
                        <th>Client Product</th>
                        <td><a href="<?php echo site_url(); ?>/client_products/view/<?php echo $t->cp_id; ?>"><?php echo $t->cp_name . ' ' . $t->strength . $t->short_name; ?></a></td>
                    </tr>
                    <tr>
                        <th>Status Master</th>
                        <td><a href="<?php echo site_url(); ?>/status_masters/view/<?php echo $t->s_id; ?>"><?php echo $t->s_name; ?></a></td>
                    </tr>
                    <tr>
                        <th>Plan Master</th>
                        <td><a href="<?php echo site_url(); ?>/plan_masters/view/<?php echo $t->p_id; ?>"><?php echo $t->p_name; ?></a></td>
                    </tr>
                    <tr>
                        <th>Is Microtest</th>
                        <td><?php echo $t->is_microtest; ?></td>
                    </tr>

                    <tr>
                        <th>Qty</th>
                        <td><?php echo $t->qty; ?></td>
                    </tr>
                    <tr>
                        <th>Taken Analysis Days</th>
                        <td><?php echo $t->taken_analysis_days; ?></td>
                    </tr>
                    <tr>
                        <th>Close Out Days</th>
                        <td><?php echo $t->close_out_days; ?></td>
                    </tr>
<!--                    <tr>
                        <th>Crated Date</th>
                        <td><?php echo $t->username . ' ' . date('d-M-Y', strtotime($t->created)); ?></td>
                    </tr>-->
                    
                    <tr>
                        <th>Target Date</th>
                        <td><?php echo date('d-M-Y', strtotime($t->target_date)); ?></td>
                    </tr>
                    <tr>
                        <th>Analysis Start Date</th>
                        <td><?php echo date('d-M-Y', strtotime($t->analysis_start_date)); ?></td>
                    </tr>
                    <tr>
                        <th>Analysis End Date</th>
                        <td><?php echo date('d-M-Y', strtotime($t->analysis_end_date)); ?></td>
                    </tr>
                    <tr>
                        <th>Coa Sent Date</th>
                        <td><?php echo date('d-M-Y', strtotime($t->coa_sent_date)); ?></td>
                    </tr>
                    <tr>
                        <th>Created By</th>
                        <td><?php echo $t->username . ' ' . date('d-M-Y H:i:s', strtotime($t->created)); ?></td>
                    </tr>
                    <tr>
                        <th>Material Description</th>
                        <td><?php echo $t->material_desc; ?></td>
                    </tr>
                    <tr>
                        <th>Comment</th>
                        <td><?php echo $t->comment; ?></td>
                    </tr>
                </table>

                <input type="hidden" name="arc_ref" id="arc_ref" value="<?php echo $t->arc_ref; ?>">
                <input type="hidden" name="id" id="id" value="<?php echo $t->id; ?>">

                <div class="box-footer">
                    <a href="<?php echo site_url(); ?>/testing_tracker" class="btn btn-primary">Back</a> 
                    <?php if ($this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'QA') { ?>

                        <?php if ($t->coa_sent_date === '0000-00-00' || $t->coa_sent_date === '') { ?>
                            <input type="button" data-toggle = "collapse" data-target = "#label_print" style="margin-left: 10px;" class = "btn btn-success pull-right" value = "Enable Print Label">
                            <input type="button" data-toggle = "collapse" data-target = "#coa_print" style="margin-left: 10px;" class = "btn btn-success pull-right" value = "Enable COA Print">
                            <input type="button" data-toggle = "collapse" data-target = "#ws_print" class = "btn btn-success pull-right" value = "Enable Worksheet Print">
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
            <form method="post" id="comment_worksheet" accept-charset="utf-8">
                <div id="ws_print" hidden="" class="">
                    <label>Enter reason to enable</label>
                    <textarea rows ="7" style="width:100%" class="" required="required" id="reason_worksheet" name="reason_worksheet"></textarea><br>
                    <span id="worksheet_error" class="has-error" style="display:none"><b><big>Reason is required</big></b><br></span>
                    <input type="button" id="enable_worksheet" class = "btn btn-success" style="margin-top: 10px;" value = "Enable Worksheet Print">
                </div>
            </form>
            <form method="post" id="comment_coa" accept-charset="utf-8">
                <div id="coa_print" hidden="">
                    <label>Enter reason to enable</label>
                    <textarea rows ="7" style="width:100%" required="required" id="reason_coa" name="reason_coa"></textarea><br>
                    <span id="coa_error" class="has-error" style="display:none;"><b><big>Reason is required</big></b><br></span>
                    <input type="button" id="enable_coa" class = "btn btn-success" style="margin-top: 10px;" value = "Enable COA Print">
                </div>
            </form>
            <form method="post" id="comment_label" accept-charset="utf-8">
                <div id="label_print" hidden="">
                    <label>Enter reason to enable</label>
                    <textarea rows ="7" style="width:100%" required="required" id="reason_label" name="reason_label"></textarea><br>
                    <span id="label_error" class="has-error" style="display:none"><b><big>Reason is required</big></b><br></span>
                    <input type="button" id="enable_label" class = "btn btn-success" style="margin-top: 10px;" value = "Enable Print Label">
                </div>
            </form>
        </div>
    </section>
</div>

<script type="text/javascript">

    $(document).ready(function ()
    {
        var id = $('#id').val();
        var arc_ref = $('#arc_ref').val().trim();

        $("#enable_worksheet").on("click", function ()
        {
            var comment = $('#reason_worksheet').val().trim();
            if (comment !== '')
            {
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/testing_tracker/enable_buttons",
                            data: {
                                'id': id,
                                'arc_ref': arc_ref,
                                'comment': comment,
                                'signal': 'enable_worksheet'
                            },
                            success: function (data)
                            {
                                swal({
                                    title: "Success",
                                    text: 'Worksheet button enabled successfully...',
                                    type: "success"
                                },
                                function () {
                                    window.location = site_url + '/testing_tracker';
                                });
                            }
                        });
            } else
            {
                $('#reason_worksheet').parent('div').addClass('has-error');
                $('#worksheet_error').show();
            }

        });

        $("#enable_coa").on("click", function ()
        {
            var comment = $('#reason_coa').val().trim();
            if (comment !== '')
            {
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/testing_tracker/enable_buttons",
                            data: {
                                'id': id,
                                'arc_ref': arc_ref,
                                'comment': comment,
                                'signal': 'enable_coa'
                            },
                            success: function (data)
                            {
                                swal({
                                    title: "Success",
                                    text: 'COA button enabled successfully...',
                                    type: "success"
                                },
                                function () {
                                    window.location = site_url + '/testing_tracker';
                                });
                            }
                        });
            } else
            {
                $('#reason_coa').parent('div').addClass('has-error');
                $('#coa_error').show();
            }
        });

        $("#enable_label").on("click", function ()
        {
            var comment = $('#reason_label').val().trim();
            if (comment !== '')
            {
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/testing_tracker/enable_buttons",
                            data: {
                                'id': id,
                                'arc_ref': arc_ref,
                                'comment': comment,
                                'signal': 'enable_label'
                            },
                            success: function (data)
                            {
                                swal({
                                    title: "Success",
                                    text: 'Print label button enabled successfully...',
                                    type: "success"
                                },
                                function () {
                                    window.location = site_url + '/testing_tracker';
                                });
                            }
                        });
            } else
            {
                $('#reason_label').parent('div').addClass('has-error');
                $('#label_error').show();
            }
        });
    });
</script>