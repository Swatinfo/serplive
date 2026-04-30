<?php
$minutes = 20; // enter minutes 
$seconds = -6; // enter seconds
$time_limit = ($minutes * 60) + $seconds + 1; // converts total time into seconds
session_start();
if (!isset($_SESSION["start_time"])) {
    $_SESSION["start_time"] = mktime(date('G'), date('i'), date('s'), date('m'), date('d'), date('Y')) + $time_limit;
}
// Add $time_limit (total time) to start time. And store into session variable.
?>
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
    .question li{
        display:none;
        list-style:none;
    }
    .selected{
        display: block;
    }
    #txt {
        border:2px solid red;
        font-family:verdana;
        font-size:16pt;
        font-weight:bold;
        background: #FECFC7;
        width:80px;
        text-align:center;
        color:#000000;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->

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

                <div id="txtMin" align="right" style="top: 0;" value="1">
                    <b>Time:&nbsp;</b>

                    <input id="txt" readonly>

                </div>

                <form id="complete_exam" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <?php
                    if (!empty($trainings)) {
                        $training = $trainings;
                    }
                    $all_users = array();
                    $accepted = array();
                    $participent_id = 0;
                    $training_users = $this->Training_model->get_all_training_users_status($training->id);
                    foreach ($training_users as $key => $t_user) {
                        $all_users[] = $t_user->user_ids;
                        $accepted[] = $t_user->is_accepted;
                        if ($t_user->user_ids == $this->session->userdata('id')) {
                            $participent_id = $t_user->participent_id;
                        }
                    }
                    $correct_answer = array();
                    ?>

                    <ul class="question">
                        <?php
//                        echo print_r($training_questions, true);
                        if (!isset($_SESSION['key'])) {
                            $_SESSION['key'] = 0;
                        } else {
                            unset($_SESSION['key']);
                            $_SESSION['key'] = 0;
                        }
                        foreach ($training_questions as $key => $question) {
                            $selected = "";
                            if ($key == $_SESSION['key']) {
                                $selected = "selected";
                            }
                            ?>

                            <li class="<?php echo $selected; ?>">
                                <label>
                                    Question:<?php echo $question->question; ?>
                                </label>
                                <br />
                                <div class="radio">
                                    <label>
                                        <input type="radio" checked="checked" name="radiobutton[<?php echo $question->id; ?>]" value="1"> 
                                        <?php echo $question->option1; ?>
                                    </label>
                                </div>
                                <div class="radio">
                                    <label>
                                        <input type="radio" name="radiobutton[<?php echo $question->id; ?>]" value="2"> 
                                        <?php echo $question->option2; ?>
                                    </label>
                                </div>
                                <div class="radio">
                                    <label>
                                        <input type="radio" name="radiobutton[<?php echo $question->id; ?>]" value="3"> 
                                        <?php echo $question->option3; ?>
                                    </label>
                                </div>
                                <div class="radio">
                                    <label>
                                        <input type="radio" name="radiobutton[<?php echo $question->id; ?>]" value="4">
                                        <?php echo $question->option4; ?>
                                    </label>
                                </div>
                            </li>
                            <?php
                            $correct_answer[] = $question->answer;
                        }
                        $answers = implode(",", $correct_answer);
                        ?>
                    </ul>
                    <input type="hidden" name="exam_id" id="exam_id" value="<?php echo $training->id; ?>" />
                    <input type="hidden" name="participent_id" id="participent_id" value="<?php echo $participent_id; ?>" />
                    <input name="correct_answers" id="correct_answers" type="text" class="hidden" value="<?php echo $answers; ?>" />
                    <button id="prev" class="btn">Prev</button>   
                    <button id="next" class="btn">Next</button>  
                    <button id="submit_exam" class="btn btn-success hide">Submit Answers</button>  
                </form>

                <br />
                <br />

                <div id="error_msg" style="text-align: center;"></div>
            </div>


        </div>
    </section>
    <!-- /.content -->
</div>
<div class="loading">Loading&#8230;</div>
<!-- /.box -->
<script>
    var ct = setInterval("calculate_time()", 100);
    function calculate_time() {
        var end_time = "<?php echo $_SESSION["start_time"]; ?>";
        var dt = new Date();
        var time_stamp = dt.getTime() / 1000;
        var total_time = end_time - Math.round(time_stamp);
        var mins = Math.floor(total_time / 60);
        var secs = total_time - (mins * 60);
        if (secs < 10) {
            secs = "0" + secs;
        }
        document.getElementById("txt").value = mins + ":" + secs;
        if (mins <= 0) {
            if (secs <= 0 || mins < 0) {
                clearInterval(ct);
                document.getElementById("txt").value = "0:00";
                alert("The time is up.");
                $('#submit_exam').removeClass('hide');
                $('#submit_exam').trigger('click');
            }
        }
    }
</script>
<script type="text/javascript">
    $(document).ready(function () {
        $(".question > li:first").show();
        $("#next").click(function () {
            if ($(".question > li:visible").next().length != 0) {
                $(".question > li:visible").next().show().prev().hide();
            } else {
                $('#submit_exam').removeClass('hide');
//                $(".question > li:visible").hide();
//                $(".question > li:first").show();
            }
            return false;
        });

        $("#prev").click(function () {
            if ($(".question > li:visible").prev().length != 0) {
                $('#submit_exam').addClass('hide');
                $(".question > li:visible").prev().show().next().hide();
            } else {
//                $(".question > li:visible").hide();
//                $(".question > li:last").show();
            }
            return false;
        });
    });

    $('#submit_exam').click(function (e) {
        e.preventDefault();
        var formData = new FormData();
        formData.append('postdata', $("#complete_exam").serialize());
        $.ajax({
            url: site_url + "/training/complete_training",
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
                        window.location.href = base_url + "/training";
                    }, 3000);

                } else
                {
                    $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>" + data.message + "</h4></div>");
                    setTimeout(function () {
                        window.location.href = base_url + "/training";
                    }, 3000);
                }
            }
        });
    });
</script>