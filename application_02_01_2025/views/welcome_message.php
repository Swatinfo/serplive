<body class="login-page">
    <div class="login-box">
        <div class="login-logo">
            <a href="#"><?php echo PRODUCT_NAME; ?> <br /> <?php echo PRODUCT_DISPLAY_NAME; ?></a>
        </div><!-- /.login-logo -->
        <div class="login-box-body">
            <p class="login-box-msg">Sign in to start your session</p>
            <div id="msg"></div>
            <div>
                <?php
                $attribute = array('autocomplete' => 'off');
                echo form_open('welcome', $attribute);
                ?>

                <div class="form-group has-feedback">
                    <input type="text" placeholder="Username" id="username" name="username" class="form-control" autocomplete="off">
                    <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                </div>
                <div class="form-group has-feedback">
                    <input type="password" class="hidden form-control" value="test123" />
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" autocomplete="off" readonly onfocus="jQuery(this).removeAttr('readonly');" />

                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                </div>
                <?php

                //                if ($ip !== '81.133.168.101') {
                //                echo print_r($found_ips);
                if (!in_array($ip, $found_ips)) {
                ?>
                    <div class="form-group has-feedback">
                        <input type="password" id="master_password" name="master_password" class="form-control" placeholder="Enter Master Password" autocomplete="off" readonly onfocus="jQuery(this).removeAttr('readonly');" />
                        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                    </div>
                <?php } ?>
                <?php echo validation_errors(); ?>
                <div class="row">
                    <div class="col-xs-8">
                        <div class="checkbox icheck">
                            <label style="padding-left:20px">
                                <!--<input type="checkbox"> Remember Me-->
                            </label>
                        </div>
                    </div><!-- /.col -->
                    <div class="col-xs-12">
                        <input type="submit" id="btn" class="btn btn-primary btn-block btn-flat" value="Sign In">
                    </div><!-- /.col -->
                </div>
                <?php echo form_close(); ?>
            </div>
        </div><!-- /.login-box-body -->
    </div><!-- /.login-box -->