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
    .datepicker td, .datepicker th {
        width: 38px !important;
    }
    .switch-field {
        font-family: "Lucida Grande", Tahoma, Verdana, sans-serif;
        padding-bottom: 20px;
        overflow: hidden;
    }

    .switch-title {
        margin-bottom: 6px;
    }

    .switch-field input {
        position: absolute !important;
        clip: rect(0, 0, 0, 0);
        height: 1px;
        width: 1px;
        border: 0;
        overflow: hidden;
    }

    .switch-field label {
        float: left;
    }

    .switch-field label {
        display: inline-block;
        width: 100px;
        background-color: #e4e4e4 !important;
        color: rgba(0, 0, 0, 0.6);
        font-size: 14px;
        font-weight: normal;
        text-align: center;
        text-shadow: none;
        padding: 6px 14px;
        border: 1px solid rgba(0, 0, 0, 0.2);
        -webkit-box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.3), 0 1px rgba(255, 255, 255, 0.1);
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.3), 0 1px rgba(255, 255, 255, 0.1);
        -webkit-transition: all 0.1s ease-in-out;
        -moz-transition:    all 0.1s ease-in-out;
        -ms-transition:     all 0.1s ease-in-out;
        -o-transition:      all 0.1s ease-in-out;
        transition:         all 0.1s ease-in-out;
    }

    .switch-field label:hover {
        cursor: pointer;
    }

    .switch-field input:checked + label {
        background-color: #7fc02c !important;
        -webkit-box-shadow: none;
        box-shadow: none;
        color: white;
        font-weight: bold;
    }

    .switch-field label:first-of-type {
        border-radius: 4px 0 0 4px;
    }

    .switch-field label:last-of-type {
        border-radius: 0 4px 4px 0;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_user')) {
        $msg = $this->session->flashdata('add_user');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    if ($this->session->flashdata('update_user')) {
        $msg = $this->session->flashdata('update_user');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">  
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    ?>
    <div id="user_delete" onclick="this.classList.add('hidden')">  
    </div>
    <section class="content-header">
        <h1>
            Training's
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <h4>
                Add Training Question

            </h4>
            <div class="box" id="add_question">
                <div class="box-body">
                    <form id="question_add" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                        <div class="input textarea required">
                            <label for="question">Question</label>
                            <?php echo $this->ckeditor->editor("question", ""); ?>
                        </div>
                        <br />
                        <div class="input textarea required">
                            <label for="option1">Option 1</label>
                            <?php echo $this->ckeditor->editor("option1", ""); ?>
                        </div>
                        <br />
                        <div class="input textarea required">
                            <label for="option2">Option 2</label>
                            <?php echo $this->ckeditor->editor("option2", ""); ?>
                        </div>
                        <br />
                        <div class="input textarea required">
                            <label for="option3">Option 3</label>
                            <?php echo $this->ckeditor->editor("option3", ""); ?>
                        </div>
                        <br />
                        <div class="input textarea required">
                            <label for="option4">Option 4</label>
                            <?php echo $this->ckeditor->editor("option4", ""); ?>
                        </div>
                        <br />
                        <br />
                        <div class="input textarea required">
                            <label for="correct_answer">Correct Answer</label>
                            <br />
                        </div>
                        <div class="input checkbox required">
                            <div class="btn-group switch-field" data-toggle="buttons">
                                <input type="radio" name="answer"   value="option1" autocomplete="off" checked>
                                <label class="switch"> Option 1 </label>
                                <input type="radio" name="answer"  value="option2" autocomplete="off">
                                <label class="switch"> Option 2 </label>
                                <input type="radio" name="answer"  value="option3" autocomplete="off">
                                <label class="switch"> Option 3 </label>
                                <input type="radio" name="answer" value="option4"  autocomplete="off">
                                <label class="switch"> Option 4 </label>

                                <input type="text" class="hidden" id="training_id" name="training_id" value="<?php echo $training_id; ?>" />
                            </div>
                        </div>
                    </form>
                </div>
                <div class="box-footer">
                    <a href="<?php echo site_url(); ?>/sop" class="btn btn-primary">Back</a> 
                    <button class="btn btn-success" type="button" class="add" id="add">Submit</button>

                </div>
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
                                <th>Correct Answer</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php foreach ($trainings as $training) { ?>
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
                                    <td id="correct_answer"><?php echo $answer; ?></td>                                    
                                    <td id="created">
                                        <?php echo $training->username . ' ' . date('d-M-Y H:i:s', strtotime($training->created_date)); ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->

<script>

    var t = "";
    $(function () {
        t = $("#datatable").DataTable({
            "bPaginate": true,
            "bLengthChange": true,
            "bFilter": true,
            "bSort": true,
            "bInfo": true,
            "bAutoWidth": false,
            "scrollX": 1500
        });




        $('.switch').click(function () {
            var selected_val = $(this).prev().val();
//            alert('clicked' + selected_val);
//            $('input[type=radio]').prop('checked', false);
            $('input[type=radio]').each(function (key, value) {
                value = $(this).val();
                if (selected_val === value) {
                    $(this).prop('checked', true);
                    return;
                }
            });
        });


//deal with copying the ckeditor text into the actual textarea
        CKEDITOR.on('instanceReady', function () {
            $.each(CKEDITOR.instances, function (instance) {
                CKEDITOR.instances[instance].document.on("keyup", CK_jQ);
                CKEDITOR.instances[instance].document.on("paste", CK_jQ);
                CKEDITOR.instances[instance].document.on("keypress", CK_jQ);
                CKEDITOR.instances[instance].document.on("blur", CK_jQ);
                CKEDITOR.instances[instance].document.on("change", CK_jQ);
            });
        });

        function CK_jQ() {
            for (instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }
        }




        $('#question_add').validate({
            ignore: [],
            rules:
                    {
                        question: {
                            required: true
                        },
                        option1: {
                            required: true
                        },
                        option2: {
                            required: true
                        },
                        option3: {
                            required: true
                        },
                        option4: {
                            required: true
                        }
                    },
            messages: {
                question: {
                    required: "Question can not be blank"
                },
                option1: {
                    required: "Option1 can not be blank"
                },
                option2: {
                    required: "Option2 can not be blank"
                },
                option3: {
                    required: "Option3 can not be blank"
                },
                option4: {
                    required: "Option4 can not be blank"
                }
            },
            highlight: function (element)
            {
                $(element).closest('div').addClass('has-error');
            },
            unhighlight: function (element)
            {
                $(element).closest('div').removeClass('has-error');
            },
            errorElement: 'span',
            errorClass: 'has-error',
            errorPlacement: function (error, element)
            {
                if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else {
                    error.insertAfter(element);
                }
            }
        });
        $("#add").on("click", function (e)
        {

            if ($("#question_add").valid())
            {
                e.preventDefault();
                var formData = new FormData();
                formData.append('postdata', $("#question_add").serialize());

                $.ajax(
                        {
                            url: site_url + "/training_questions/save_question",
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

                                    $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>" + data.message + "</h4></div>");
                                    $("html, body").animate({scrollTop: 0}, "slow");
                                    setTimeout(function () {
                                        t.row.add([
                                            '<button type="button" id="delete" class="btn btn-danger delete" value="' + data.id + '">Delete</button>',
                                            data.question,
                                            data.option1,
                                            data.option2,
                                            data.option3,
                                            data.option4,
                                            data.answer,
                                            data.created_by + " " + data.created_date,
                                        ]).draw(false);
                                    }, 2000);
                                    setTimeout(function () {
                                        window.location.href = window.location.href;
                                    }, 2000);
                                } else
                                {
                                    $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>Error while saving SOP Please try again later.</h4></div>");
                                }
                            }
                        });
            } else {
                return false;
            }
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

            $.ajax(
                    {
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


</script>