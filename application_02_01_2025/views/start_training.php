<!-- Content Wrapper. Contains page content -->
<style>
    .checkbox label span{
        margin-right: 10px;
    }
    .checkbox label {
        font-weight: 400 !important;

    }
    .checkbox input[type=checkbox], .checkbox-inline input[type=checkbox], .radio input[type=radio], .radio-inline input[type=radio] {
        position: absolute;
        margin-top: 4px \9;
        margin-left: -15px !important;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Start Training
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="start_exam" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <!--<div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>-->
                    <?php
                    if (!empty($trainings)) {
                        $training = $trainings;
                        ?>

                        <div class="input password required">
                            <label for="type">Type</label>
                            <?php
                            $type = "";
                            if ($training->type == 1) {
                                $type = "SOP";
                            } else if ($training->type == 2) {
                                $type = "Deviation";
                            } else if ($training->type == 3) {
                                $type = "CAPA";
                            } else if ($training->type == 4) {
                                $type = "Change Control";
                            } else if ($training->type == 5) {
                                $type = "OOS";
                            }
                            ?>
                            <input type="text" name="refrence_no" class="form-control" required="required" id="refrence_no" disabled="" value="<?php echo $type; ?>"/>
                        </div>
                        <br />
                        <div class="input password required">
                            <label for="refrence_no">Ref</label>
                            <?php
                            $ref_number = $training->ref_no;
                            ?>
                            <input type="text" name="refrence_no" class="form-control" required="required" id="refrence_no" disabled="" value="<?php echo $ref_number; ?>"/>
                        </div>
                        <br />
                        <div class="input allow_out_of_office required">

                            <label for="sop_version">Version</label>
                            <input type="text" name="sop_version" class="form-control" required="required" id="sop_version" readonly="1" value="<?php echo $training->version; ?>"  disabled/>

                        </div>
                        <br>
                        <div class="input allow_out_of_office required">

                            <label for="sop_version">Name</label>
                            <input type="text" name="sop_version" class="form-control" required="required" id="sop_version" readonly="1" value="<?php echo $training->name; ?>"  disabled/>

                        </div>
                        <br>



                        <div class="input allow_out_of_office required">

                            <label for="sop_version">Target Date</label>
                            <input type="text" name="sop_version" class="form-control" required="required" id="sop_version" readonly="1" value="<?php echo date('d-M-Y', strtotime($training->target_date)); ?>"  disabled/>

                        </div>
                        <br>
                        <div class="input textarea">
                            <label for="stationary">Training Document</label>
                            <div class="row">
                                <?php
                                $version = $training->version;
                                if (!empty($main_documents)) {
                                    foreach ($main_documents as $key => $sop_document) {
                                        $name = $sop_document->name;
                                        $name_parts = explode("_", $name);

                                        if ((count($name_parts) > 1) && $name_parts[1] == $version) {

                                            if (getMimeType(base_url('uploads/SOP' . $sop_document->ref_id . '/' . $sop_document->name))) {
                                                echo "<div class='col-md-4'><a  onclick='return false;' href='" . base_url('uploads/SOP/' . $sop_document->ref_id . '/' . $sop_document->name) . "'>" . $sop_document->name . "</a>  <input type='button'  data-url='" . base_url('uploads/SOP/' . $sop_document->ref_id . '/' . $sop_document->name) . "' value='Download' class='btn btn-success download_file' /> </div>";
                                            } else {
                                                echo "<div class='col-md-4'><a  download='" . $sop_document->name . "' href='" . base_url('uploads/SOP/' . $sop_document->ref_id . '/' . $sop_document->name) . "'>" . $sop_document->name . "  <input type='button' value='Download' class='btn btn-success'  /></a> </div>";
                                            }
                                        }
                                    }
                                }
                                echo "<br /><br />";

                                if (!empty($training_documents)) {
                                    foreach ($training_documents as $key => $sop_document) {
                                        if (getMimeType(base_url('uploads/Training' . $training->id . '/' . $sop_document->name))) {
                                            echo "<div class='col-md-4'><a  onclick='return false;' href='" . base_url('uploads/Training/' . $sop->id . '/' . $sop_document->name) . "'>" . $sop_document->name . "</a>  <input type='button'  data-url='" . base_url('uploads/Training/' . $training->id . '/' . $sop_document->name) . "' value='Download' class='btn btn-success download_file' /> </div>";
                                        } else {
                                            echo "<div class='col-md-4'><a  download='" . $sop_document->name . "' href='" . base_url('uploads/Training/' . $training->id . '/' . $sop_document->name) . "'>" . $sop_document->name . "  <input type='button' value='Download' class='btn btn-success'  /></a>  </div>";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <br />
                        <br />
                        <div style="float:right;">
                            <?php
                            $participent_id = 0;
                            $effective_check = 0;
                            $attempt_count = 0;
                            $training_users = $this->Training_model->get_all_training_users_status($training->id);
                            foreach ($training_users as $key => $t_user) {
                                $all_users[] = $t_user->user_ids;
                                $accepted[] = $t_user->is_accepted;
                                if ($t_user->user_ids == $this->session->userdata('id')) {
                                    $participent_id = $t_user->participent_id;
                                    $effective_check = $t_user->effectivness_check;
                                    $attempt_count = $t_user->attempt_count;
                                }
                            }
                            $all_users = array();
                            $accepted = array();
                            foreach ($training_users as $key => $t_user) {
                                $all_users[] = $t_user->user_ids;
                                $accepted[] = $t_user->is_accepted;
                            }
//                        echo print_r($all_users, true);
//                        echo print_r($accepted, true);
//                        in_array($this->session->userdata('id'), $all_users)
                            $found_key = array_search($this->session->userdata('id'), $all_users);
                            if ($found_key !== false || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                                echo "<input type='hidden' id='participent_id' name='participent_id' value='" . $participent_id . "' />";
                                if ($accepted[$found_key] == 1) {
                                    if ($effective_check == 0 && $attempt_count < 3) {
                                        echo "<a data-href='" . base_url() . "Training/start_exam/" . $training->id . "' class='btn btn-info start_quiz'>Start Questionnaire</a>";
                                    } else if ($attempt_count >= 3 && $effective_check == 0) {
                                        
                                        echo "<div style='color: #6c1e69;font-size: 18px;font-weight: bold;'>You have already attampted for 3 times please contact QA team.</div>";
                                    } else if ($effective_check == 1) {
                                        echo "<div style='color: #00a65a;font-size: 18px;font-weight: bold;'>You have already completed the training</div>";
                                    }
                                } else {
                                    echo "<a href='#'  class='btn btn-info read_accept'>Read and Accept</a>";
                                }
                            }
                            ?>
                        </div>
                        <br />
                        <br />
                </div>
                <?php
            }
            ?>
            </form>
        </div>


</div>
</section>
<!-- /.content -->
</div>
<div class="loading">Loading&#8230;</div>
<!-- /.box -->
<?php

function getMimeType($filename) {
    $mimetype = false;
    if (function_exists('finfo_fopen')) {
        // open with FileInfo
    } elseif (function_exists('getimagesize')) {
        // open with GD
    } elseif (function_exists('exif_imagetype')) {
        // open with EXIF
    } elseif (function_exists('mime_content_type')) {
        $mimetype = mime_content_type($filename);
    }
    return $mimetype;
}
?>
<script>
    $(document).ready(function () {
        $('.start_quiz').click(function (e) {
            e.preventDefault();
            var url = $(this).attr('data-href');
//            alert($('#participent_id').val());
            var formData = new FormData();
            formData.append('postdata', $("#start_exam").serialize());
            $.ajax({
                url: site_url + "/training/update_attempt_count",
                type: 'POST',
                data: formData,
                cache: false,
                processData: false,
                contentType: false,
                success: function (data)
                {
                    $('#loading').hide();
//                                alert(data);
                    data = $.parseJSON(data);
                    if (data.status == 'TRUE')
                    {
                        window.location.href = url;

                    }
                }
            });
        });
        $('.read_accept').click(function (e) {
            e.preventDefault();
            var url = $(this).attr('data-href');
//            alert($('#participent_id').val());
            var formData = new FormData();
            formData.append('postdata', $("#start_exam").serialize());
            $.ajax({
                url: site_url + "/training/update_read_accept",
                type: 'POST',
                data: formData,
                cache: false,
                processData: false,
                contentType: false,
                success: function (data)
                {
                    $('#loading').hide();
//                                alert(data);
                    data = $.parseJSON(data);
                    if (data.status == 'TRUE')
                    {
                        window.location.href = window.location.href;

                    }
                }
            });
        });
    });
</script>
