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

    /*
        input[type="password"], input[type="text"]{
            background:transparent;
            border: 2px solid #46AC84;
            color: #777;
            font-family: "Lato", sans-serif;
            font-size: 14px;
            padding: 9px 5px;
            height: 21px;
            text-indent: 6px;
            -webkit-appearance: none;
            -webkit-border-radius: 6px;
            -moz-border-radius: 6px;
            border-radius: 6px;
            -webkit-box-shadow: none;
            -moz-box-shadow: none;
            box-shadow: none;
            -webkit-transition: border .25s linear, color .25s linear;
            -moz-transition: border .25s linear, color .25s linear;
            -o-transition: border .25s linear, color .25s linear;
            transition: border .25s linear, color .25s linear;
            -webkit-backface-visibility: hidden;
            width:100%;
        }
        input[type="password"]:focus, input[type="text"]:focus{
            outline:0;
        }*/

    .strength_meter{
        position: relative;

        width: 100%;
        height: 43px;
        /*z-index:-1;*/
        border-radius:5px;
        padding-right:13px;
    }
    .button_strength {
        text-decoration: none;
        /*color: #FFF;*/
        font-size: 13px;
    }
    .strength_meter div{
        width: 8%;
        /*background: #e6e6e6;*/
        height: 43px;
        text-align: right;
        color: #000;
        line-height: 43px;
        -webkit-transition: all .3s ease-in-out;
        -moz-transition: all .3s ease-in-out;
        -o-transition: all .3s ease-in-out;
        -ms-transition: all .3s ease-in-out;
        transition: all .3s ease-in-out;
        padding-right: 12px;
        border-radius:5px;
    }
    .strength_meter div p{
        position: absolute;
        top: 22px;
        right: 0px;
        color: #FFF;
        font-size:13px;
    }

    .veryweak{
        background-color: #FFA0A0;
        border-color: #F04040!important;
        width:25%!important;
    }
    .weak{
        background-color: #FFB78C;
        border-color: #FF853C!important;
        width:50%!important;
    }
    .medium{
        background-color: #FFEC8B;
        border-color: #FC0!important;
        width:75%!important;
    }
    .strong{
        background-color: #C3FF88;
        border-color: #8DFF1C!important;
        width:100%!important;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <!--<div id="error_msg" onclick="this.classList.add('hidden')"></div>-->
    <section class="content-header">
        <h1>
            Change Password
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="change_pass" method="post" accept-charset="utf-8">
                    <div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>
                    <div class="form-group">
                        <legend>Change Password</legend>
                        <div class="input text required">
                            <label for="old_password">Old Password</label>
                            <input type="password" name="old_password" class="form-control old_password" required="required" maxlength="200" id="old_password"/>
                        </div>
                        <span id="error_msg" class="has-error" style="display:none">Old password is wrong<br></span>
                        <br>

                        <div class="input password required">
                            <label for="new_password">New Password</label>
                            <input type="password" name="new_password" class="form-control new_password" required="required" id="new_password"/>
                        </div><br>
                        <div class="input text required">
                            <label for="re-enter password">Re-enter New Password</label>
                            <input type="password" name="re_enter_password" class="form-control re_enter_password" required="required" maxlength="200" id="re_enter_password"/>
                        </div>
                        <span id="length_error" class="has-error" style="display:none">Password length not matched<br></span>
                        <span id="no_match_error" class="has-error" style="display:none">Both password not matched<br></span>

                        <input type="hidden" name="user_id" id="user_id" value="<?php echo $this->session->userdata('id'); ?>">
                    </div>
                    <div class="box-footer">
                        <!--<a href="<?php // echo site_url();      ?>/users" class="btn btn-primary">Back</a>-->
                        <button class="btn btn-success change_password disabled" type="button" id="change_password">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
<?php
// echo print_r($_SESSION);
?>
<!-- /.box -->
<!--<link rel="stylesheet" type="text/css" href="<?php echo base_url('/assets/password/strength.css'); ?>" />-->
<script type="text/javascript" src="<?php echo base_url('/assets/password/strength.js'); ?>"></script>
<script type="text/javascript">
    $(document).ready(function ()
    {
        var user_id = $('#user_id').val();
        $("#old_password").blur(function ()
        {
            var old_password = $('#old_password').val();
            if (old_password !== '')
            {
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/users/get_old_password",
                            data: {
                                'user_id': user_id,
                                'old_password': old_password
                            },
                            success: function (data)
                            {
                                if (data === '0')
                                {
                                    $('#old_password').parent('div').addClass('has-error');
                                    $('#error_msg').show();
                                    $('#change_password').addClass('disabled');
                                } else
                                {
                                    $('#old_password').parent('div').removeClass('has-error');
                                    $('#error_msg').hide();
                                    $('#change_password').removeClass('disabled');
                                }
                            }
                        });
            }

        });

        $("#new_password").keypress(function ()
        {
            $('#re_enter_password').val('');
            $('#new_password').parent('div').removeClass('has-error');
            $('#re_enter_password').parent('div').removeClass('has-error');
            $('#no_match_error').hide();
            $('#length_error').hide();
        });
        $('#new_password').strength({
            strengthClass: 'strength',
            strengthMeterClass: 'strength_meter',
            strengthButtonClass: 'button_strength',
            strengthButtonText: 'Show Password',
            strengthButtonTextToggle: 'Hide Password'
        });
        $("#re_enter_password").blur(function ()
        {
            var new_password = $('#new_password').val();
            var re_enter_password = $('#re_enter_password').val();
            if (new_password.length !== re_enter_password.length)
            {
                $('#new_password').parent('div').addClass('has-error');
                $('#re_enter_password').parent('div').addClass('has-error');
                $('#length_error').show();
                $('#change_password').addClass('disabled');
            } else
            {
                if (new_password !== re_enter_password)
                {
                    $('#new_password').parent('div').addClass('has-error');
                    $('#re_enter_password').parent('div').addClass('has-error');
                    $('#no_match_error').show();
                    $('#length_error').hide();
                    $('#change_password').addClass('disabled');
                } else
                {
                    $('#new_password').parent('div').removeClass('has-error');
                    $('#re_enter_password').parent('div').removeClass('has-error');
                    $('#no_match_error').hide();
                    $('#length_error').hide();
                    $('#change_password').removeClass('disabled');
                }
            }
        });

        /* JQUERY VALIDATIONS */
        $('#change_pass').validate(
                {
                    rules:
                            {
                                old_password: {
                                    required: true
                                },
                                new_password: {
                                    required: true,
                                    minlength: 8,
                                },
                                re_enter_password: {
                                    required: true
                                }
                            },
                    messages: {
                        old_password: {
                            required: "Old Password is required"
                        },
                        new_password: {
                            required: "New Password is required",
                            minlength: "Minimum 8 character password is required  "
                        },
                        re_enter_password: {
                            required: "Please re-enter new password"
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
        $("#change_password").on("click", function ()
        {
            if ($("#change_pass").valid())
            {
                var form_data = $('#change_pass').serialize();
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/users/set_new_password",
                            data: form_data,
                            success: function (data)
                            {
                                swal({
                                    title: "Success",
                                    text: 'Password successfully changed',
                                    type: "success"
                                }, function () {
                                    window.location = site_url + '/dashboard';
                                });
                            }
                        });
            } else
                return false;
        });
    });
</script>