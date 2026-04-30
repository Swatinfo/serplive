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
            Training's
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="sop_add" method="post" accept-charset="utf-8" enctype="multipart/form-data">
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
                        <div class="input text required">
                            <label for="users">Training Users</label>
                            <div class="row">
                                <?php
                                $effective_check = 0;
                                $attempt_count = 0;
                                $all_users = array();
                                $accepted = array();
                                $participent_id = array();
                                $attempt_count = array();
                                $training_users = $this->Training_model->get_all_training_users_status($training->id);
                                foreach ($training_users as $key => $t_user) {
                                    $all_users[] = $t_user->user_ids;
                                    $accepted[] = $t_user->is_accepted;
                                    $participent_id[] = $t_user->participent_id;
                                    $attempt_count[] = $t_user->attempt_count;
                                }


                                foreach ($users as $key => $user) {
                                    $found_key = array_search($user->id, $all_users);
                                    if (in_array($user->id, $all_users)) {
                                        $show_button = "";
                                        if ($permissions->unlock_training_user == 1 || $this->session->userdata('is_sys_admin') === '1') {
                                            if ($attempt_count[$found_key] >= 3) {
                                                $show_button = "<input type='button' class='btn btn-success unblock_user' data-training-name='" . $training->name . "' data-user='" . $user->username . "' data-id='" . $participent_id[$found_key] . "' value='Unblock user'>";
                                            }
                                        }
                                        echo '<div class="col-md-3">' . $user->username . ' - ' . $user->department_name . " " . $show_button . '</div>';
                                    }
                                }
                                ?>
                            </div>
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
                </div>
                <?php
            }
            ?>
            </form>
        </div>

        <div class="box">
            <div class="box-body">
                <div id="add_question">

                </div>

                <table id="datatable" class="table table-bordered table-striped nowrap">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <!--<th>Department</th>-->
                            <th>Question</th>
                            <th>A</th>
                            <th>B</th>
                            <th>C</th>
                            <th>D</th>
                            <?php if ($permissions->view_answer === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                <th>Correct Answer</th>
                            <?php } ?>
                            <th>Created By</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php foreach ($training_questions as $training) { ?>
                            <tr>
                                <td>
                                    <?php if ($this->session->userdata('id') != $training->id && $permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                        <button type="button" id="delete" class="btn btn-danger delete" value="<?php echo $training->id; ?>">Delete</button>
                                    <?php } ?>
                                </td>
                                <td id="question"><?php echo $training->question; ?></td>                                    
                                <td id="answer_a"><?php echo $training->option1; ?></td>
                                <td id="answer_b"><?php echo $training->option2; ?></td>
                                <td id="answer_c"><?php echo $training->option3; ?></td>
                                <td id="answer_d"><?php echo $training->option4 ?></td>                                    
                                <?php
                                $answer = "";
                                if ($training->answer == 1) {
                                    $answer = "A";
                                } else if ($training->answer == 2) {
                                    $answer = "B";
                                } else if ($training->answer == 3) {
                                    $answer = "C";
                                } else {
                                    $answer = "D";
                                }
                                ?>
                                <?php if ($permissions->view_answer === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                                    <td id="correct_answer"><?php echo $answer; ?></td>                                    
                                <?php } ?>
                                <td id="created">
                                    <?php echo $training->username . ' ' . date('d-M-Y H:i:s', strtotime($training->created_date)); ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div><!-- /.box-body -->
        </div><!-- /.box -->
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
<script type="text/javascript">
    $(document).ready(function ()
    {

        $('.unblock_user').click(function (e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            var user_name = $(this).attr('data-user');
            var training_name = $(this).attr('data-training-name');
            swal({
                title: "Are you sure?",
                text: "You want to unblock this user",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes unblock it!",
                closeOnConfirm: false
            },
            function () {
                $.ajax({
                    type: "POST",
                    url: site_url + "/Training/unblock_user",
                    data: {
                        'id': id,
                        'user_name': user_name,
                        'training_name': training_name
                    },
                    success: function (data)
                    {
                        swal("Updated", "User unblocked successfully.", "success");
                        window.location.href = window.location.href;
                    }
                });
            });
        });

        $('.download_file').click(function (e) {
            var url = $(this).attr('data-url')
            $.fileDownload(url)
                    .done(function () {
                        alert('File download a success!');
                    })
                    .fail(function () {
                        alert('File download failed!');
                    });
        });

        $(document).on('click', '#delete', function ()
        {
            var obj = $(this);
            var id = $(this).val();
            swal({
                title: "Are you sure?",
                text: "You will not be able recover this record",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes delete it!",
                closeOnConfirm: false
            },
            function () {

                $.ajax({
                    type: "POST",
                    url: site_url + "/training_questions/delete_question",
                    data: {
                        'id': id,
                    },
                    success: function (data)
                    {
                        obj.closest('tr').remove();
                    }
                });
                swal("Deleted", "Record  has been deleted.", "success");
            });

        });
    });
</script>