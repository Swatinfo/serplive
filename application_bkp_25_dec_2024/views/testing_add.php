<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Testing Tracker
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <?php
                if (!empty($edit_testing)) {
                foreach ($edit_testing as $t) {
                    //print_r($t);
                }
                ?>
                <form id="edit_testing" method="post" class="edit_testing" accept-charset="utf-8">
                    <div style="display:none;"></div>
                    <div class="form-group">
                        <legend>Edit Testing</legend>
                        <div class="input text required">
                            <label for="Date">Date</label>
                            <input type="text" name="date" value="<?php echo date('d-M-Y', strtotime($t->date)); ?>"
                                   class="form-control" id="date" readonly=""/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Material-Type">Material Type</label>
                            <select name="material_type_id" class="form-control" id="material_type_id">
                                <?php
                                foreach ($materials as $m) {
                                    if ($m->m_id == $t->material_type_id) {
                                        $selected = ' selected';
                                    } else {
                                        $selected = '';
                                    }
                                    echo '<option year=' . date("Y") . ' prefix=' . $m->prefix . ' records=' . $m->total_record . ' value=' . $m->m_id . $selected . '>' . $m->name . '</option>';
                                }
                                ?>
                            </select>
                            <input type="hidden" id="specification_id" value="<?php echo $specification_id; ?>">
                            <input type="hidden" id="t_id" value="<?php echo $t->id; ?>">
                            <input type="hidden" id="old_m_id" value="<?php echo $t->material_type_id; ?>">
                            <input type="hidden" id="old_arc_ref" value="<?php echo $t->arc_ref; ?>">
                        </div>
                        <br>
                        <div class="input select required">
                            <label for="Client">Client</label>
                            <select name="client_id" class="form-control" id="client_id">
                                <?php
                                foreach ($clients as $c) {
                                    if ($c->id == $t->client_id) {
                                        $selected = ' selected';
                                    } else {
                                        $selected = '';
                                    }
                                    echo '<option value = ' . $c->id . $selected . ' > ' . $c->client_code . ' </option>';
                                }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Client-Product">Client Product</label>
                            <select name="client_product_id" class="form-control" id="client_product_id">
                                <?php
                                foreach ($client_products as $cp) {
                                    if ($cp->id == $t->client_product_id) {
                                        $selected = ' selected';
                                    } else {
                                        $selected = '';
                                    }
                                    echo '<option value=' . $cp->id . $selected . '>' . $cp->name . ' ' . $cp->strength . $cp->short_name . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="input text required">

                            <label for="specification-Version">Specification Version</label>
                            <select name="specification_version" class="form-control" id="specification_version">
                                <?php
                                foreach ($specification_versions as $version) {
                                    if ($version->id == $t->version) {
                                        $selected = ' selected';
                                    } else {
                                        $selected = '';
                                    }
                                    echo '<option value = ' . $version->id . $selected . ' > ' . $version->version . ' </option>';
                                }
                                ?>
                            </select>
                        </div>
                        <br>

                        <div class="input text required">
                            <label for="Ref">Ref no<span
                                        style="color:red;">(Tentative, May change upon save.)</span></label>
                            <input type="text" name="arc_ref" value="<?php echo $t->arc_ref; ?>" class="form-control"
                                   required="required" maxlength="200" id="arc_ref" readonly=""/>
                        </div>
                        <br>
                        <div class="input textarea required">
                            <label for="Material-Desc">Material Desc</label>
                            <textarea name="description" placeholder="Material Description" class="form-control"
                                      required="required" id="description"
                                      rows="5"><?php echo $t->material_desc; ?></textarea>
                        </div>
                        <br>
                        <div class="input textarea required">
                            <label for="Addition-Notes">Additional Notes</label>
                            <textarea name="add_note" placeholder="Additional Notes" class="form-control" id="add_note"
                                      rows="5"><?php echo $t->add_note; ?></textarea>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Batch-No">Batch No</label>
                            <input type="text" name="batch_no" value="<?php echo $t->batch_no; ?>" class="form-control"
                                   required="required" maxlength="200" id="batch_no"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Expiry-Date">Expiry Date</label>
                            <input type="" name="expiry_date" value="<?php echo $t->expiry_date; ?>"
                                   class="form-control datepicker" id="expiry_date"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Qty">Qty</label>
                            <input type="number" name="qty" value="<?php echo $t->qty; ?>" class="form-control"
                                   required="required" maxlength="200" id="qty" min="1"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Packsize">Packsize</label>
                            <input type="text" name="packsize" value="<?php echo $t->packsize; ?>" class="form-control"
                                   required="required" maxlength="200" id="packsize"/>
                        </div>
                        <br>
                        <!--                            <div class="input select required">
                                                            <label for="Unit-Master">Unit Master</label>
                                                            <select name="unit_master_id" class="form-control" id="unit_master_id">
                            <?php
                        //                                    foreach ($units as $u) {
                        //                                        if ($u->id == $t->unit_master_id) {
                        //                                            $selected = ' selected';
                        //                                        } else {
                        //                                            $selected = '';
                        //                                        }
                        //                                        echo '<option value = ' . $u->id . $selected . '>' . $u->short_name . '</option>';
                        //                                    }
                        ?>
                                                            </select>
                                                        </div><br>-->
                        <div class="input select required">
                            <label for="Location">Location</label>
                            <select name="location_id" class="form-control" id="location_id">
                                <?php
                                foreach ($edit_locations as $loc) {
                                    if ($loc->id == $t->location_id) {
                                        $selected = ' selected';
                                    } else {
                                        $selected = '';
                                    }
                                    echo '<option value = ' . $loc->id . $selected . ' > ' . $loc->name . ' </option>';
                                }
                                ?>
                            </select>
                            <input type="hidden" id="old_location_id" value="<?php echo $t->location_id ?>"
                        </div>
                        <br>
                        <div class="input select required">
                            <label for="Status-Master">Status Master</label>
                            <select name="status_master_id" class="form-control" id="status_master_id">
                                <?php
                                foreach ($status as $s) {
                                    if ($s->id == $t->status_master_id) {
                                        $selected = ' selected';
                                    } else {
                                        $selected = '';
                                    }
                                    echo '<option value = ' . $s->id . ' s_name = ' . $s->name . $selected . ' > ' . $s->name . ' </option>';
                                }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="input select required">
                            <label for="Plan-Master">Plan Master</label>
                            <select name="plan_master_id" class="form-control" id="plan_master_id">
                                <?php
                                foreach ($plan as $p) {
                                    if ($p->id == $t->plan_master_id) {
                                        $selected = ' selected';
                                    } else {
                                        $selected = '';
                                    }
                                    echo '<option value = ' . $p->id . ' days = ' . $p->days . $selected . ' > ' . $p->name . ' </option>';
                                }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="input select required">
                            <label for="Is-Microtest">Is Microtest</label>
                            <select name="microtest" class="form-control" id="microtest">
                                <option value='Yes' <?php
                                if ($t->is_microtest == 'Yes')
                                    echo ' selected';
                                ?>>Yes
                                </option>
                                <option value='No' <?php
                                if ($t->is_microtest == 'No')
                                    echo ' selected';
                                ?>>No
                                </option>
                            </select>
                        </div>
                        <br>
                        <div class="input select arc_partner_id required" style="display: none">
                            <label for="Partners">Partners</label>
                            <select name="arc_partner_id" class="form-control" id="microtest">
                                <?php
                                foreach ($arc_partners as $partners) {
                                    if ($partners->id == $t->partner_id) {
                                        $selected = ' selected';
                                    } else {
                                        $selected = '';
                                    }
                                    echo '<option value = ' . $partners->id . $selected . ' > ' . $partners->partner_code . ' </option>';
                                }
                                ?>
                            </select><br>
                        </div>
                        <div class="input text required">
                            <label for="Target-Date">Target Date</label>
                            <input type="" name="target_date"
                                   value="<?php echo date('d-M-Y ', strtotime($t->target_date)); ?>"
                                   class="form-control " id="target_date" readonly=""/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Analysis-Start-Date">Analysis Start Date</label>
                            <?php
                            if ($t->analysis_start_date === '0000-00-00')
                                $analysis_start_date = '';
                            else
                                $analysis_start_date = date('d-M-Y ', strtotime($t->analysis_start_date));
                            ?>
                            <input type="" name="analysis_start_date" value="" class="form-control datepicker"
                                   id="analysis_start_date" readonly=""/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Analysis-End-Date">Analysis End Date</label>
                            <?php
                            if ($t->analysis_end_date === '0000-00-00')
                                $analysis_end_date = '';
                            else
                                $analysis_end_date = date('d-M-Y ', strtotime($t->analysis_end_date));
                            ?>
                            <input type="" name="analysis_end_date" value="" class="form-control datepicker"
                                   id="analysis_end_date" readonly=""/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Taken-Analysis-Days">Taken Analysis Days</label>
                            <input type="number" name="taken_analysis_days"
                                   value="<?php echo $t->taken_analysis_days; ?>" id="taken_analysis_days" readonly=""
                                   class="form-control" required="required" min="0"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Coa-Sent-Date">Coa Sent Date</label>
                            <?php
                            if ($t->coa_sent_date === '0000-00-00')
                                $coa_sent_date = '';
                            else
                                $coa_sent_date = date('d-M-Y ', strtotime($t->coa_sent_date));
                            ?>
                            <input type="" name="coa_sent_date" value="" class="form-control datepicker"
                                   id="coa_sent_date" readonly=""/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Close-Out-Days">Close Out Days</label>
                            <input type="number" name="close_out_days" value="<?php echo $t->close_out_days; ?>"
                                   id="close_out_days" readonly="" class="form-control" min="0"/>
                        </div>
                        <br>
                        <div class="input textarea required">
                            <label for="Comment">Comment</label>
                            <textarea name="comment" class="form-control" id="comment" readonly=""
                                      rows="5"><?php echo $t->comment; ?></textarea>
                        </div>
                        <br>
                        <div class="input textarea required">
                            <label for="Comment">Enter Reason to Edit this record</label>
                            <textarea name="reason" class="form-control" required="required" id="reason"></textarea>
                        </div>
                    </div>
                    <input type="hidden" name="analysis_start_date" value="<?php echo $t->analysis_start_date; ?>"
                           class="form-control datepicker" id="hidden_analysis_start_date"/>
                    <input type="hidden" name="analysis_end_date" value="<?php echo $t->analysis_end_date; ?>"
                           class="form-control datepicker" id="hidden_analysis_end_date"/>
                    <input type="hidden" name="coa_sent_date" value="<?php echo $t->coa_sent_date; ?>"
                           class="form-control datepicker" id="hidden_coa_sent_date"/>
                    <div class="box-footer">
                        <a href="<?php echo site_url(); ?>/testing_tracker" class="btn btn-primary">Back</a>
                        <button class="btn btn-success" type="button" class="update" id="update">Update</button>
                    </div>
            </div>
            </form>
            <?php
            } else {
                ?>
                <form id="add_testing" method="post" class="add_testing" accept-charset="utf-8">
                    <div style="display:none;"></div>
                    <div class="form-group">
                        <legend>Add Testing</legend>
                        <div class="input text required">
                            <label for="Date">Date</label>
                            <input type="text" name="date" class="form-control datepicker" id="date" readonly=""/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Material-Type">Material Type</label>
                            <select name="material_type_id" class="form-control" id="material_type_id">
                                <option value=""> - - - - - Select Type - - - - -</option>
                                <?php
                                foreach ($materials as $m) {
                                    echo '<option year = ' . $m->year . ' prefix = ' . $m->prefix . ' records = ' . $m->total_record . ' value = ' . $m->m_id . ' > ' . $m->name . ' </option>';
                                }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="input select required">
                            <label for="Client">Client</label>
                            <select name="client_id" class="form-control" id="client_id">
                                <option value=""> - - - - - Select Client - - - - -</option>
                                <?php
                                foreach ($clients as $c) {
                                    echo '<option value = ' . $c->id . ' > ' . $c->client_code . ' </option>';
                                }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Client-Product">Client Product</label>
                            <select name="client_product_id" class="form-control" id="client_product_id">
                                <option value=""> - - - - - Select Product - - - - -</option>
                            </select>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="specification-Version">Specification Version</label>
                            <select name="specification_version" class="form-control" id="specification_version">
                                <option value=""> - - - - - Select Specification Version - - - - -</option>
                            </select>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Ref">Ref No<span
                                        style="color:red;">(Tentative, May change upon save.)</span></label>
                            <input type="text" name="arc_ref" class="form-control" required="required" maxlength="200"
                                   id="arc_ref" readonly=""/>
                        </div>
                        <br>
                        <div class="input textarea required">
                            <label for="Material-Desc">Material Desc</label>
                            <textarea name="description" placeholder="Material Description" class="form-control"
                                      required="required" id="description" rows="5"></textarea>
                        </div>
                        <br>
                        <div class="input textarea required">
                            <label for="Addition-Notes">Additional Notes</label>
                            <textarea name="add_note" placeholder="Additional Notes" class="form-control" id="add_note"
                                      rows="5"></textarea>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Batch-No">Batch No</label>
                            <input type="text" name="batch_no" class="form-control" required="required" maxlength="200"
                                   id="batch_no"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Expiry-Date">Expiry Date</label>
                            <input type="" name="expiry_date" class="form-control datepicker expiry_date"
                                   id="expiry_date"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Qty">Qty</label>
                            <input type="number" name="qty" class="form-control" required="required" maxlength="200"
                                   id="qty" min="1"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Packsize">Packsize</label>
                            <input type="text" name="packsize" class="form-control" required="required" maxlength="200"
                                   id="packsize"/>
                        </div>
                        <br>
                        <!--                        <div class="input select required">
                                                        <label for="Unit-Master">Unit Master</label>
                                                        <select name="unit_master_id" class="form-control" id="unit_master_id">
                                                            <option value=""> - - - - - Select Unit - - - - - </option>
                            <?php
                        //                                foreach ($units as $u) {
                        //                                    echo '<option value = ' . $u->id . '>' . $u->short_name . '</option>';
                        //                                }
                        ?>
                                                        </select>
                                                    </div><br>-->
                        <div class="input select required">
                            <label for="Location">Location</label>
                            <select name="location_id" class="form-control" id="location_id">
                                <option value=""> - - - - - Select Location - - - - -</option>
                                <?php
                                foreach ($locations as $loc) {
                                    echo '<option value = ' . $loc->id . ' > ' . $loc->name . $occupied . ' </option>';
                                    /* foreach ($client_product_id as $cp_code) {
                                      if ($loc->is_occupied === '1') {
                                      $occupied = '(' . $cp_code->product_code . ')';
                                      } else {
                                      $occupied = '';
                                      }

                                      } */
                                }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="input select required">
                            <label for="Status-Master">Status Master</label>

                            <select name="status_master_id1" class="form-control" id="status_master_id1" disabled="">
                                <?php
                                $selected_status_id = "";
                                foreach ($status as $s) {
                                    if ($s->name == 'Pending') {
                                        $selected = ' selected';
                                        $selected_status_id = $s->id;
                                    } else {
                                        $selected = '';
                                    }
                                    echo '<option value = ' . $s->id . $selected . ' >' . $s->name . ' </option>';
                                }
                                ?>
                            </select>
                            <input type="hidden" name="status_master_id" class="form-control" id="status_master_id"
                                   value="<?php echo $selected_status_id; ?>">
                        </div>
                        <br>
                        <div class="input select required">
                            <label for="Plan-Master">Plan Master</label>
                            <select name="plan_master_id" class="form-control" id="plan_master_id">
                                <option value="" days="0"> - - - - - Select Plan - - - - -</option>
                                <?php
                                foreach ($plan as $p) {
                                    echo '<option value = ' . $p->id . ' days = ' . $p->days . ' > ' . $p->name . ' </option>';
                                }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="input select required">
                            <label for="Is-Microtest">Is Microtest</label>
                            <select name="microtest" class="form-control" id="microtest">
                                <option value=""> - - - - - Select Test - - - - -</option>
                                <option value='Yes'>Yes</option>
                                <option value='No'>No</option>
                            </select>
                        </div>
                        <br>
                        <div class="input select arc_partner_id required" style="display: none">
                            <label for="Partners">Partners</label>
                            <select name="arc_partner_id" class="form-control" id="microtest">
                                <option value=""> - - - - - Select Partner - - - - -</option>
                                <?php
                                foreach ($arc_partners as $partners) {
                                    echo '<option value = ' . $partners->id . ' > ' . $partners->partner_code . ' </option>';
                                }
                                ?>
                            </select><br>
                        </div>
                        <div class="input text required">
                            <label for="Target-Date">Target Date</label>
                            <input type="" name="target_date" class="form-control datepicker" id="target_date"
                                   readonly=""/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Analysis-Start-Date">Analysis Start Date</label>
                            <input type="" name="analysis_start_date" class="form-control datepicker"
                                   id="analysis_start_date" readonly=""/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Analysis-End-Date">Analysis End Date</label>
                            <input type="" name="analysis_end_date" class="form-control datepicker"
                                   id="analysis_end_date" readonly=""/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Taken-Analysis-Days">Taken Analysis Days</label>
                            <input type="number" name="taken_analysis_days" id="taken_analysis_days" readonly=""
                                   class="form-control" min="1"/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Coa-Sent-Date">Coa Sent Date</label>
                            <input type="" name="coa_sent_date" class="form-control datepicker" id="coa_sent_date"
                                   readonly=""/>
                        </div>
                        <br>
                        <div class="input text required">
                            <label for="Close-Out-Days">Close Out Days</label>
                            <input type="number" name="close_out_days" id="close_out_days" readonly=""
                                   class="form-control" min="1"/>
                        </div>
                        <br>
                        <div class="input textarea required">
                            <label for="Comment">Comment</label>
                            <textarea name="comment" class="form-control" readonly="" id="comment" rows="5"></textarea>
                        </div>
                        <br>
                    </div>
                    <div class="box-footer">
                        <a href="<?php echo site_url(); ?>/testing_tracker" class="btn btn-primary">Back</a>
                        <button class="btn btn-success" type="button" class="add" id="add">Submit</button>
                    </div>
                </form>
                <?php
            }
            ?>
        </div>
</div>
</section><!-- /.content -->
</div><!-- /.box -->

<?php if (empty($edit_testing)) { ?>
    <script type="text/javascript">

        $(document).ready(function () {
            var currentDate = new Date();
            $('#date').datepicker({
                autoclose: true,
                format: "dd-M-yyyy",
                startDate: "0",
                todayHighlight: true,
            }).on("changeDate", function (selected) {
                var start = $("#date").datepicker("getDate");
                var end = $("#coa_sent_date").datepicker("getDate");
                var days = (end - start) / (1000 * 60 * 60 * 24);
                if (end !== null)
                    $('#close_out_days').val(days);
            });

            $("#date").datepicker("setDate", currentDate);
        });
    </script>
<?php } ?>

<script type="text/javascript">
    $(document).ready(function () {
        var year = '';
        var prefix = '';
        var count = '';
        var add_form = document.forms["add_testing"];
        var edit_form = document.forms["edit_testing"];

        var main_date = $("#date").val();

        var analysis_start_date = $("#analysis_start_date").val();
        var analysis_end_date = $("#analysis_end_date").val();
        var coa_sent_date = $("#coa_sent_date").val();
        var hidden_analysis_start_date = $('#hidden_analysis_start_date').val();
        var hidden_analysis_end_date = $('#hidden_analysis_end_date').val();
        var hidden_coa_sent_date = $('#hidden_coa_sent_date').val();
//alert(hidden_analysis_start_date);
//alert(hidden_analysis_end_date);
//alert(hidden_coa_sent_date);
//return;
//        alert($("#analysis_end_date").val());
//        {
//            var analysis_end_date = $("#date").val();
//        }
//        else
//        {

//        }
        if (add_form) {
            $('#batch_no').blur(function () {
                var batch_no = $(this).val();
                var material_type_id = $('#material_type_id').val();
                var client_product_id = $('#client_product_id').val();
                $.ajax({
                    type: 'POST',
                    url: site_url + "/testing_tracker/check_batch_no",
                    data: {
                        'material_type_id': material_type_id,
                        'client_product_id': client_product_id,
                        'batch_no': batch_no,
                    },
                    success: function (data) {
                        if (data == "duplicate") {

                            swal({
                                title: "Test Exists",
                                text: "Test with same client product,batch number and material type alread exist. do you want to continue?",
                                type: "warning",
                                showCancelButton: true,
                                confirmButtonColor: "#DD6B55",
                                confirmButtonText: "Yes",
                                closeOnConfirm: true
                            }, function () {

                            });
                        }
                    }
                });
            });

        }

        if (edit_form) {
            var microtest = $('#microtest').val();
            if (microtest === 'Yes') {
                $('.arc_partner_id').removeAttr('style');
            }
        }

        function pad(val, digits) {
            var a = val.toString().length;
            var zero = '';
            for (i = digits; i >= a; i--) {
                zero += '0';
            }
            return zero + val;
        }

        $('#microtest').change(function () {
            var microtest = $('#microtest').val();
            if (microtest === 'Yes') {
                $('.arc_partner_id').removeAttr('style');
            } else {
                $('.arc_partner_id').attr("style", "display:none");
            }
        });

        if (add_form) {
            var material_type_id = $('#material_type_id').val();
            var client_id = $('#client_id').val();
            $('#material_type_id').change(function () {
                var material_type_id = $('#material_type_id').val();
                var client_id = $('#client_id').val();
                if (material_type_id !== '') {
                    if (client_id !== '') {
                        $.ajax({
                            type: 'POST',
                            url: site_url + "/testing_tracker/get_client_product",
                            data: {
                                'material_type_id': material_type_id,
                                'client_id': client_id
                            },
                            success: function (data) {
                                $('#client_product_id').html(data);
                            }
                        });
                    }
                    year = $('option:selected', this).attr('year');
                    prefix = $('option:selected', this).attr('prefix');
                    count = parseInt($('option:selected', this).attr('records')) + 1;
                    var finalyear = year.substring(2);
                    var counter = pad(count, 4);
                    var arc_ref = finalyear + prefix + counter;
                    $('#arc_ref').val(arc_ref);
                } else {
                    $('#arc_ref').val('');
                }
            });
        } else {
            var year = $('option:selected', this).attr('year');
            var prefix = $('option:selected', this).attr('prefix');
            $('#material_type_id').change(function () {
                var material_type_id = $('#material_type_id').val();
                var client_id = $('#client_id').val();
                if (client_id !== '') {
                    $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/testing_tracker/get_client_product",
                            data: {
                                'material_type_id': material_type_id,
                                'client_id': client_id
                            },
                            success: function (data) {
                                $('#client_product_id').html(data);
                                $('#specification_version').html('<option value=""> - - - - - Select Specification Version - - - - - </option>');
                            }
                        });
                }
                var old_m_id = parseInt($('#old_m_id').val());
                var new_id = parseInt($('option:selected', this).attr('value'));
                if (old_m_id !== new_id) {
                    year = $('option:selected', this).attr('year');
                    prefix = $('option:selected', this).attr('prefix');
                    count = parseInt($('option:selected', this).attr('records')) + 1;
                    var finalyear = year.substring(2);
                    var counter = pad(count, 4);
                    var arc_ref = finalyear + prefix + counter;
//                    alert(prefix);
                    $('#arc_ref').val(arc_ref);
                } else {
                    var old_arc_ref = $('#old_arc_ref').val();
                    year = $('option:selected', this).attr('year');
                    prefix = $('option:selected', this).attr('prefix');
//                    alert(prefix);
                    $('#arc_ref').val(old_arc_ref);
                }
            });
//            alert(hidden_analysis_start_date);
//hidden_analysis_start_date = $('#analysis_start_date').val();
            if (hidden_analysis_start_date !== '0000-00-00' && hidden_analysis_start_date !== "") {
//                hidden_analysis_start_date = new Date(hidden_analysis_start_date);
//                $("#analysis_start_date").datepicker("setDate", new Date(hidden_analysis_start_date));
//                hidden_analysis_start_date = $('#analysis_start_date').val();
            } else {
                hidden_analysis_start_date = main_date;
            }
            $('#analysis_start_date').datepicker({
                autoclose: true,
                format: "dd-M-yyyy",
                startDate: new Date(main_date),
                todayHighlight: true
            }).datepicker("setDate", new Date(hidden_analysis_start_date))
                .on("changeDate", function (selected) {
                    $("#analysis_end_date").val('');
                    $('#coa_sent_date').val('');
                    $('#taken_analysis_days').val('0');
                    $('#close_out_days').val('0');
                    $("#analysis_end_date").datepicker("remove");
                    $('#analysis_end_date').datepicker({
                        autoclose: true,
                        format: "dd-M-yyyy",
                        startDate: $("#analysis_start_date").datepicker("getDate"),
                        todayHighlight: true
                    });
//                        $("#analysis_end_date").datepicker("option", "startDate", new Date($('#analysis_start_date').val()));
//                $('#analysis_end_date').datepicker('update', new Date());
                });

//            alert(main_date);


//            alert(hidden_coa_sent_date);
//            alert($("#analysis_start_date").val());
//            hidden_analysis_start_date = getFormattedDate1(hidden_analysis_start_date);
//            hidden_analysis_start_date.format("dd-M-yyyy");
//            $.datepicker.format('dd-M-yyyy', hidden_analysis_start_date);
//            hidden_analysis_end_date = "";
            if (hidden_analysis_end_date !== '0000-00-00' && hidden_analysis_end_date !== "") {
                hidden_analysis_end_date = new Date(hidden_analysis_end_date);
//                $("#analysis_end_date").datepicker("startDate", new Date(hidden_analysis_start_date));
            } else {
//                alert(hidden_analysis_start_date);
//                $("#analysis_end_date").datepicker("option", "startDate", new Date(hidden_analysis_start_date));

//                $("#analysis_end_date").datepicker("startDate", new Date(hidden_analysis_start_date));
//                hidden_analysis_end_date = new Date(hidden_analysis_start_date);
            }
            var start = $("#analysis_start_date").datepicker("getDate");


            $('#analysis_end_date').datepicker({
                autoclose: true,
                format: "dd-M-yyyy",
                startDate: start,
                todayHighlight: true
            }).on("changeDate", function (selected) {
                $("#coa_sent_date").val('');
                $('#close_out_days').val('0');
                $("#coa_sent_date").datepicker("option", "startDate", selected);
                var start = $("#analysis_start_date").datepicker("getDate");
                var end = $("#analysis_end_date").datepicker("getDate");
                start = getFormattedDate(start);
                end = getFormattedDate(end);

                console.log('start date :- ' + start + "....end date :- " + end);
                var days = daydiff(parseDate(start), parseDate(end));
                if (start !== null) {
                    $('#taken_analysis_days').val(days);
                }
            });
//            alert(hidden_analysis_end_date);
            if (hidden_analysis_end_date !== '0000-00-00' && hidden_analysis_end_date !== "") {
                $('#analysis_end_date').datepicker("setDate", new Date(hidden_analysis_end_date));
            }


            function getFormattedDate(date) {
                var year = date.getFullYear();
                var month = (1 + date.getMonth()).toString();
                month = month.length > 1 ? month : '0' + month;
                var day = date.getDate().toString();
                day = day.length > 1 ? day : '0' + day;
                return month + '/' + day + '/' + year;
            }

            function parseDate(str) {
                var mdy = str.split('/');
                return new Date(mdy[2], mdy[0] - 1, mdy[1]);
            }

            function daydiff(first, second) {
                return Math.round((second - first) / (1000 * 60 * 60 * 24) + 1);
            }

            var coa_end_date = new Date($("#analysis_end_date").val());
//            coa_end_date = getFormattedDate(coa_end_date);
            console.log('coa_end_date :- ' + coa_end_date);


            $('#coa_sent_date').datepicker({
                autoclose: true,
                format: "dd-M-yyyy",
                startDate: new Date(hidden_analysis_end_date),
                todayHighlight: true,
                startDate: coa_end_date
            }).on("changeDate", function (selected) {
                var start = new Date($("#date").val());
                var end = $('#coa_sent_date').datepicker("getDate");
                console.log('start date :- ' + start + "....end date :- " + end);
                start = getFormattedDate(start);
                end = getFormattedDate(end);

                console.log('start date :- ' + start + "....end date :- " + end);
                var days = daydiff(parseDate(start), parseDate(end));
                if (start !== null) {
                    $('#close_out_days').val(days);
                }
            });
            if (hidden_coa_sent_date !== '0000-00-00' && hidden_coa_sent_date !== "") {
                $('#coa_sent_date').datepicker("setDate", new Date(hidden_coa_sent_date))
                $("#coa_sent_date").datepicker("startDate", new Date(hidden_coa_sent_date));
            }
//alert(hidden_coa_sent_date);

            /* $('#analysis_end_date').datepicker({
             autoclose: true,
             format: "dd-M-yyyy",
             startDate: hidden_analysis_start_date,
             onSelect: function (selected)
             {
             //$("#analysis_start_date").datepicker("option", "maxDate", selected);
             var start = $("#analysis_start_date").datepicker("getDate");
             var end = $("#analysis_end_date").datepicker("getDate");
             var days = (end - start) / (1000 * 60 * 60 * 24);
             if (start !== null)
             $('#taken_analysis_days').val(days);
             }
             });
             if (hidden_analysis_end_date === '')
             {
             $("#analysis_end_date").datepicker("setDate", hidden_analysis_end_date);
             } else {
             $('#analysis_end_date').datepicker({
             autoclose: true,
             format: "dd-M-yyyy",
             startDate: hidden_analysis_start_date,
             onSelect: function (selected)
             {
             $("#analysis_start_date").datepicker("option", "maxDate", selected);
             var start = $("#analysis_start_date").datepicker("getDate");
             var end = $("#analysis_end_date").datepicker("getDate");
             var days = (end - start) / (1000 * 60 * 60 * 24);
             if (start !== null)
             $('#taken_analysis_days').val(days);
             }
             });
             }*/

            /* $('#coa_sent_date').datepicker({
             autoclose: true,
             format: "dd-M-yyyy",
             startDate: $("#analysis_end_date").datepicker("getDate"),
             onSelect: function (selected)
             {
             $("#date").datepicker("option", "maxDate", selected);
             var start = $("#date").datepicker("getDate");
             var end = $("#coa_sent_date").datepicker("getDate");
             var days = (end - start) / (1000 * 60 * 60 * 24);
             if (start !== null) {
             $('#close_out_days').val(days);
             }
             alert(start);
             alert(days);
             }
             });
             $("#coa_sent_date").datepicker("setDate", hidden_coa_sent_date);*/
        }
        $("#date").datepicker("remove");
        $('#client_id').change(function () {
            var material_type_id = $('#material_type_id').val();
            var client_id = $('#client_id').val();
            if (material_type_id !== '' && client_id !== '') {
                $.ajax(
                    {
                        type: 'POST',
                        url: site_url + "/testing_tracker/get_client_product",
                        data: {
                            'material_type_id': material_type_id,
                            'client_id': client_id
                        },
                        success: function (data) {
                            $('#client_product_id').html(data);
                        }
                    });
            }
            if (client_id === '') {
                $('#client_product_id').html('<option value=""> - - - - - Select Product - - - - - </option>');
                //$('#specification_version').html('<option value=""> - - - - - Select Specification Version - - - - - </option>');
            }
        });

        $('#client_product_id').change(function ()  /// For selection of speficiation version when adding test
        {
            var client_product_id = $('#client_product_id').val();
            if (client_product_id !== '') {
                $.ajax(
                    {
                        type: 'POST',
                        url: site_url + "/testing_tracker/get_specification_version",
                        data: {'client_product_id': client_product_id},
                        success: function (data) {
                            $('#specification_version').html(data);
                        }
                    });
            } else {
                $('#specification_version').html('<option value=""> - - - - - Select Specification Version - - - - - </option>');
            }

        });

        var date = new Date();
        var curr_date = date.getDate();
        var month = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        var curr_month = date.getMonth() + 1;
        var month_name = month[curr_month - 1];
        var curr_year = date.getFullYear();
        if (curr_date < 10)
            curr_date = "0" + curr_date;
        //        if (curr_month < 10)
        //            curr_month = "0" + curr_month;
        date = curr_date + "-" + month_name + "-" + curr_year;
        //$('#date').val(date);

        //        $('#expiry_date').datepicker({
        //            autoclose: true,
        //            dateFormat: "dd-mm-yy",
        //            startDate: main_date
        //        });

        var newDate = "";
        $('#plan_master_id').change(function () {
            var plan_days = parseInt($('option:selected', this).attr('days'));
            if ($('#plan_master_id').val() !== '') {
                var today = new Date();
                var addDays = new Date();
                addDays.setDate(today.getDate() + plan_days);

                $('#target_date').datepicker({
                    autoclose: true,
                    format: "dd-M-yyyy",
                    startDate: "0",
                    todayHighlight: true
                });

                $("#target_date").datepicker("update", addDays);
                $("#target_date").datepicker("remove");
            } else {
                $("#target_date").val("");
            }
        });

        /* JQUERY VALIDATIONS */
        //$.noConflict();  
        $('#add_testing, #edit_testing').validate(
            {
                rules:
                    {
                        material_type_id:
                            {
                                required: true
                            },
                        client_product_id:
                            {
                                required: true
                            },
                        description:
                            {
                                required: true
                            },
                        batch_no: {
                            required: true
                        },
                        //                                expiry_date: {
                        //                                    required: true
                        //                                },
                        client_id: {
                            required: true
                        },
                        qty: {
                            required: true
                        },
                        packsize: {
                            required: true
                        },
                        //                                unit_master_id: {
                        //                                    required: true
                        //                                },
                        location_id: {
                            required: true
                        },
                        status_master_id: {
                            required: true
                        },
                        plan_master_id: {
                            required: true
                        },
                        microtest: {
                            required: true
                        },
                        //                                target_date: {
                        //                                    required: true
                        //                                },
                        //                                taken_analysis_days: {
                        //                                    required: true
                        //                                },
                        //                                close_out_days: {
                        //                                    required: true
                        //                                },
                        reason: {
                            required: true
                        }
                    },
                messages: {
                    material_type_id: {
                        required: "Please Select Material Type"
                    },
                    client_product_id: {
                        required: "Please Select Client Product"
                    },
                    description: {
                        required: "Material Description is required"
                    },
                    batch_no: {
                        required: "Batch No is required"
                    },
                    //                        expiry_date: {
                    //                            required: "Expiry Date is required"
                    //                        },
                    client_id: {
                        required: "Please Select Client"
                    },
                    qty: {
                        required: "Qty is required"
                    },
                    packsize: {
                        required: "Packsize is required"
                    },
                    location_id: {
                        required: "Please Select Location"
                    },
                    status_master_id: {
                        required: "Please Select Status Master"
                    },
                    plan_master_id: {
                        required: "Please Select Plan Master"
                    },
                    microtest: {
                        required: "Please Select Microtest"
                    },
                    //                        target_date: {
                    //                            required: "Target Date is required"
                    //                        },
                    //                        taken_analysis_days: {
                    //                            required: "Taken Analysis Days is required"
                    //                        },
                    //                        close_out_days: {
                    //                            required: "Close Out Days is required"
                    //                        },
                    reason: {
                        required: "Reason is required"
                    }
                },
                highlight: function (element) {
                    $(element).closest('div').addClass('has-error');
                },
                unhighlight: function (element) {
                    $(element).closest('div').removeClass('has-error');
                },
                errorElement: 'span',
                errorClass: 'has-error',
                errorPlacement: function (error, element) {
                    if (element.parent('.input-group').length) {
                        error.insertAfter(element.parent());
                    } else {
                        error.insertAfter(element);
                    }
                }
            });
        $("#add").click(function () {
            if ($("#add_testing").valid()) {
                $("#add").attr('disabled', 'disabled');
                var form = $('#add_testing').serialize();
                var formData = new FormData();
                formData.append('postdata', form);
                formData.append('year', year);
                formData.append('specification_version', $('#specification_version').val());
                formData.append('prefix', prefix);
                formData.append('count', count);

                $.ajax(
                    {
                        type: 'POST',
                        url: site_url + "/testing_tracker/insert",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function (data) {
                            window.location = site_url + '/testing_tracker';
                        }
                    });
            } else
                return false;
        });
        $("#update").click(function () {
            if ($('#status_master_id').val() === 'Completed') {
                $('#analysis_end_date').attr('required', true);
                $('#coa_sent_date').attr('required', true);
            }
            /*if (hidden_analysis_end_date !== '')
             {
             
             }*/
            if ($("#edit_testing").valid()) {
                var form = $('#edit_testing').serialize();
                var formData = new FormData();
                formData.append('postdata', form);
                formData.append('year', year);
                formData.append('specification_version', $('#specification_version').val());
                formData.append('prefix', prefix);
                formData.append('count', count);
                formData.append('old_arc', $('#old_arc_ref').val());
                formData.append('t_id', $('#t_id').val());
                formData.append('old_location_id', $('#old_location_id').val());
                formData.append('analysis_start_date', $('#analysis_start_date').val());
                formData.append('analysis_end_date', $('#analysis_end_date').val());
                formData.append('coa_sent_date', $('#coa_sent_date').val());
                formData.append('specification_id', $('#specification_id').val());
                formData.append('status_name', $('#status_master_id option:selected').attr('s_name'));
                $.ajax({
                    type: 'POST',
                    url: site_url + "/testing_tracker/update",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (data) {
//                                alert(data); exit;
                        window.location = site_url + '/testing_tracker';
                    }
                });
            } else
                return false;
        });
    });
</script>