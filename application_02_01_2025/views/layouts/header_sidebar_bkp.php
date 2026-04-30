<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $layout_title; ?></title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta http-equiv="cache-control" content="max-age=0" />
    <meta http-equiv="cache-control" content="no-cache" />
    <meta http-equiv="expires" content="0" />
    <meta http-equiv="expires" content="Tue, 01 Jan 1980 1:00:00 GMT" />
    <meta http-equiv="pragma" content="no-cache" />
    <?php
    date_default_timezone_set('Europe/London');
    header('Pragma: public');
    header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");                  // Date in the past
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
    header('Cache-Control: no-store, no-cache, must-revalidate');     // HTTP/1.1
    header('Cache-Control: pre-check=0, post-check=0, max-age=0', false);    // HTTP/1.1
    header("Pragma: no-cache");
    header("Expires: 0", false);

    print_r($header_css);


    $user = $this->Users_model->get_specific_user_by_id($this->session->userdata('id'));
    $userModules = $this->Users_model->get_all_modules($show_menu = 1, $sort = "module_name", $sortOrder = "ASC");
    ?>

    <script type="text/javascript">

    </script>
    <script>
        var base_url = '<?php echo base_url(); ?>';
        var site_url = '<?php echo site_url(); ?>';
    </script>

    <script>
        //            function getServerTime() {
        //  return $.ajax({async: false}).getResponseHeader( 'Date' );
        //}
        //console.log('Server Time: ', getServerTime());
        //console.log('Locale Time: ', new Date(getServerTime()));
        var months = new Array('January', 'February', 'March', 'April', 'May', 'June', 'Jully', 'August', 'September', 'October', 'November', 'December');
        var days = new Array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');


        //            setInterval(function ()
        //            {
        //                $.ajax({
        //                    type: "post",
        //                    url: site_url + "/Dashboard/get_date_time",
        //                    datatype: "html",
        //                    success: function (data)
        //                    {
        //                        document.getElementById('date_time').innerHTML = data;
        //                    }
        //                });
        //            }, 60000);//time in milliseconds
        //


        // Add the following into your HEAD section
        var timer = 0;

        function set_interval() {
            // the interval 'timer' is set as soon as the page loads
            <?php if ($this->session->userdata('id') != 1 && $this->session->userdata('origianl_user_id') != 1) { ?>
                timer = setInterval("auto_logout()", 600000);
            <?php } ?>
            // the figure '10000' above indicates how many milliseconds the timer be set to.
            // Eg: to set it to 5 mins, calculate 5min = 5x60 = 300 sec = 300,000 millisec.
            // So set it to 300000
        }

        function reset_interval() {
            //resets the timer. The timer is reset on each of the below events:
            // 1. mousemove   2. mouseclick   3. key press 4. scroliing
            //first step: clear the existing timer

            if (timer != 0) {
                clearInterval(timer);
                timer = 0;
                // second step: implement the timer again

                <?php if ($this->session->userdata('id') != 1 && $this->session->userdata('origianl_user_id') != 1) { ?>
                    timer = setInterval("auto_logout()", 600000);
                <?php } ?>
                // completed the reset of the timer
            }
        }
    </script>
    <script type="text/javascript" src="<?php echo base_url(); ?>js/datepicker/date_time_automatic.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>js/jquery.js"></script>
    <script>
        function get_date_time() {
            <?php $timestamp = time(); ?>
            var date_time = "<?php echo date("l d F Y H:i:s", $timestamp); ?>";
            return date_time;
        }


        function calcTime(offset) {
            var options = {
                timeZone: 'Europe/London',
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: 'numeric',
                minute: 'numeric',
                second: 'numeric',
                hour12: false,
            };
            formatter = new Intl.DateTimeFormat('en-GB', options)
            return formatter.format(new Date());
        }

        setInterval(function() {
            if ($('#date_time').length) {
                document.getElementById('date_time').innerHTML = calcTime(0);
            }
        }, 1000);

        <?php if ($this->session->userdata('id') != 1 && $this->session->userdata('origianl_user_id') != 1) { ?>

            function auto_logout() {
                //                alert('bye');
                //
                // this function will redirect the user to the logout script
                window.location = "<?php echo base_url('welcome/logout'); ?>";
            }

            /*
             * For a list of events that triggers onbeforeunload on IE
             * check http://msdn.microsoft.com/en-us/library/ms536907(VS.85).aspx
             */
            window.onbeforeunload = function(e) {
                auto_logout();
            }

            jQuery(document).on("contextmenu", function(e) {
                e.preventDefault();
            });
            document.onkeypress = function(event) {
                event = (event || window.event);
                if (event.keyCode == 123) {
                    return false;
                }
                if (event.ctrlKey && event.shiftKey && event.keyCode == 73) {
                    return false; //Prevent from ctrl+shift+i
                }
                if (event.ctrlKey && event.shiftKey && event.keyCode == 74) {
                    return false; //Prevent from ctrl+shift+j
                }
            }
            document.onmousedown = function(event) {
                event = (event || window.event);
                if (event.keyCode == 123) {
                    return false;
                }
            }
            document.onkeydown = function(event) {
                event = (event || window.event);
                if (event.keyCode == 123) {
                    return false;
                }
                if (event.ctrlKey && event.shiftKey && event.keyCode == 73) {
                    return false; //Prevent from ctrl+shift+i
                }
                if (event.ctrlKey && event.shiftKey && event.keyCode == 74) {
                    return false; //Prevent from ctrl+shift+j
                }
            }
        <?php } else { ?>


        <?php } ?>
    </script>
    <style>
        .form-control[readonly],
        fieldset[disabled] .form-control {
            background-color: #e3e0e029 !important;
            opacity: 1;
        }

        .form-control[disabled],
        fieldset[disabled] .form-control {
            background-color: #eee !important;
            opacity: 1;
        }

        /* Absolute Center Spinner */
        .loading {
            position: fixed;
            z-index: 999;
            height: 2em;
            width: 2em;
            overflow: show;
            margin: auto;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            display: none;
        }

        /* Transparent Overlay */
        .loading:before {
            content: '';
            display: block;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.3);
        }

        /* :not(:required) hides these rules from IE9 and below */
        .loading:not(:required) {
            /* hide "loading..." text */
            font: 0/0 a;
            color: transparent;
            text-shadow: none;
            background-color: transparent;
            border: 0;
        }

        .loading:not(:required):after {
            content: '';
            display: block;
            font-size: 10px;
            width: 1em;
            height: 1em;
            margin-top: -0.5em;
            -webkit-animation: spinner 1500ms infinite linear;
            -moz-animation: spinner 1500ms infinite linear;
            -ms-animation: spinner 1500ms infinite linear;
            -o-animation: spinner 1500ms infinite linear;
            animation: spinner 1500ms infinite linear;
            border-radius: 0.5em;
            -webkit-box-shadow: rgba(0, 0, 0, 0.75) 1.5em 0 0 0, rgba(0, 0, 0, 0.75) 1.1em 1.1em 0 0, rgba(0, 0, 0, 0.75) 0 1.5em 0 0, rgba(0, 0, 0, 0.75) -1.1em 1.1em 0 0, rgba(0, 0, 0, 0.5) -1.5em 0 0 0, rgba(0, 0, 0, 0.5) -1.1em -1.1em 0 0, rgba(0, 0, 0, 0.75) 0 -1.5em 0 0, rgba(0, 0, 0, 0.75) 1.1em -1.1em 0 0;
            box-shadow: rgba(0, 0, 0, 0.75) 1.5em 0 0 0, rgba(0, 0, 0, 0.75) 1.1em 1.1em 0 0, rgba(0, 0, 0, 0.75) 0 1.5em 0 0, rgba(0, 0, 0, 0.75) -1.1em 1.1em 0 0, rgba(0, 0, 0, 0.75) -1.5em 0 0 0, rgba(0, 0, 0, 0.75) -1.1em -1.1em 0 0, rgba(0, 0, 0, 0.75) 0 -1.5em 0 0, rgba(0, 0, 0, 0.75) 1.1em -1.1em 0 0;
        }

        /* Animation */

        @-webkit-keyframes spinner {
            0% {
                -webkit-transform: rotate(0deg);
                -moz-transform: rotate(0deg);
                -ms-transform: rotate(0deg);
                -o-transform: rotate(0deg);
                transform: rotate(0deg);
            }

            100% {
                -webkit-transform: rotate(360deg);
                -moz-transform: rotate(360deg);
                -ms-transform: rotate(360deg);
                -o-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        @-moz-keyframes spinner {
            0% {
                -webkit-transform: rotate(0deg);
                -moz-transform: rotate(0deg);
                -ms-transform: rotate(0deg);
                -o-transform: rotate(0deg);
                transform: rotate(0deg);
            }

            100% {
                -webkit-transform: rotate(360deg);
                -moz-transform: rotate(360deg);
                -ms-transform: rotate(360deg);
                -o-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        @-o-keyframes spinner {
            0% {
                -webkit-transform: rotate(0deg);
                -moz-transform: rotate(0deg);
                -ms-transform: rotate(0deg);
                -o-transform: rotate(0deg);
                transform: rotate(0deg);
            }

            100% {
                -webkit-transform: rotate(360deg);
                -moz-transform: rotate(360deg);
                -ms-transform: rotate(360deg);
                -o-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        @keyframes spinner {
            0% {
                -webkit-transform: rotate(0deg);
                -moz-transform: rotate(0deg);
                -ms-transform: rotate(0deg);
                -o-transform: rotate(0deg);
                transform: rotate(0deg);
            }

            100% {
                -webkit-transform: rotate(360deg);
                -moz-transform: rotate(360deg);
                -ms-transform: rotate(360deg);
                -o-transform: rotate(360deg);
                transform: rotate(360deg);
            }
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
            width: 60px;
            background-color: #e4e4e4;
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
            -moz-transition: all 0.1s ease-in-out;
            -ms-transition: all 0.1s ease-in-out;
            -o-transition: all 0.1s ease-in-out;
            transition: all 0.1s ease-in-out;
        }

        .switch-field label:hover {
            cursor: pointer;
        }

        .switch-field input:checked+label {
            background-color: #7fc02c;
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

        .is_error_label {
            color: darkred;
        }

        .displaynone {
            display: none !important;
        }
    </style>
    <script type="text/javascript">

    </script>
</head>

<?php if ($include_topmenu) { ?>


    <body class="hold-transition skin-blue sidebar-mini" onload="set_interval();"
        onmousemove="reset_interval()"
        onclick="reset_interval()"
        onkeypress="reset_interval()"
        onscroll="reset_interval()">
        <div class="wrapper">

            <header class="main-header">
                <!-- Logo -->

                <a href="<?php echo site_url() ?>dashboard" class="logo">
                    <!-- logo for regular state and mobile devices -->
                    <span class="logo-lg">e<b>QMS</b></span>
                </a>
                <!-- Header Navbar: style can be found in header.less -->
                <nav class="navbar navbar-static-top" role="navigation">
                    <!-- Sidebar toggle button-->
                    <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                        <span class="sr-only">Toggle navigation</span>
                    </a>
                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">
                            <li>
                                <?php if ($this->session->userdata('origianl_user_id') != $this->session->userdata('id')) { ?>
                                    <a href="#" class="switch_back" onclick="return false;">Switch Back</a>
                                <?php } else if ($this->session->userdata('id') == 1) { ?>
                                    <a href="#" class="switch_user" data-toggle="modal" data-target="#switch_user_modal"
                                        onclick="return false;">Switch Account</a>
                                <?php } ?>
                            </li>
                            <!--date and time header-->
                            <li>
                                <a>
                                    <span id="date_time"></span>
                                    <script type="text/javascript">
                                        /*  var d = new Date(<?php echo time() * 1000 ?>);
                                             var date = new Date;
                                             var year = date.getFullYear();
                                             var month = date.getMonth();
                                             var date_num = date.getDate();
                                             var months = new Array('January', 'February', 'March', 'April', 'May', 'June', 'Jully', 'August', 'September', 'October', 'November', 'December');
                                             var day = date.getDay();
                                             var days = new Array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');
                                             setInterval(function () {
                                             d.setSeconds(d.getSeconds() + 1);
                                             var minutes = d.getMinutes();
                                             if (minutes <= 9) {
                                             minutes = '0' + minutes;
                                             }
                                             var hours = d.getHours();
                                             if (hours <= 9) {
                                             hours = '0' + hours;
                                             }
                                             var seconds = d.getSeconds();
                                             if (seconds <= 9) {
                                             seconds = '0' + seconds;
                                             }
                                             var time_data = (hours + ':' + minutes + ':' + seconds);
                                             var date_data = ' ' + days[day] + ' ' + date_num + ' ' + months[month] + ' ' + year + ' ';
                                             //jQuery('#date_time').text(date_data + ' ' + time_data);
                                             document.getElementById("date_time").textContent = (date_data + ' ' + time_data);
                                             }, 1000); */
                                    </script>
                                    <!--  <script type="text/javascript">window.onload = date_time('date_time');</script> -->
                                </a>
                            </li>
                            <!--end date and time header-->
                            <?php
                            $unm = $this->session->userdata('username');
                            $first_char = substr($unm, 0, 1);
                            $other_char = substr($unm, 1);
                            $upper_first_char = strtoupper($first_char);
                            $username = $upper_first_char . $other_char;
                            ?>
                            <!-- User Account: style can be found in dropdown.less -->
                            <li class="dropdown user user-menu">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <i class="fa fa-circle text-success"></i>Welcome
                                    <span><?php echo $username; ?></span>
                                </a>
                                <ul class="dropdown-menu" style="width: 325px;">


                                    <!-- User image -->
                                    <li class="user-header">
                                        <?php
                                        $image = "";

                                        if (file_exists($user_info->image)) {
                                            $image = $user_info->image;
                                        } else {
                                            $image = "uploads/dp/default.jpg";
                                        }
                                        /* if ($user_info->image == "") {
                                     $image = "/images/user2-160x160.jpg";
                                 } else {
                                     $image = $user_info->image;
                                 }*/
                                        ?>
                                        <!--<img src = "<?php echo base_url() . $image; ?>" data-toggle = "modal" data-target = "#myModal" id = "profile_pic" class = "img-circle profile_pic" alt = "User Image">-->
                                        <img src="<?php echo base_url() . $image; ?>" id="profile_pic"
                                            class="img-circle profile_pic" alt="User Image">
                                        <p>
                                            <big><?php echo $username; ?></big><br>
                                            <?php echo $this->session->userdata('job_title'); ?><br>
                                            <?php echo $this->session->userdata('department'); ?>
                                            <?php
                                            $date = $this->session->userdata('created');
                                            ?>
                                            <small>Member Since : <?php echo date('d-M-Y', strtotime($date)); ?></small>
                                        </p>
                                    </li>

                                    <!-- Menu Footer-->
                                    <li class="user-footer">
                                        <div class="">
                                            <div class="col-md-3">
                                                <a href="<?php echo site_url() ?>users/view/<?php echo $this->session->userdata('id') ?>"
                                                    class="btn btn-default btn-flat">Profile</a>
                                            </div>
                                            <div class="col-md-3">
                                                <a href="<?php echo site_url() ?>users/change_password/<?php echo $this->session->userdata('id') ?>"
                                                    class="btn btn-default btn-flat">Change Password</a>
                                            </div>
                                            <div class="col-md-3" style="margin-left:22%;">
                                                <a href="<?php echo site_url('welcome/logout'); ?>"
                                                    class="btn btn-default btn-flat">Sign out</a>
                                            </div>
                                        </div>
                                    </li>
                                </ul>

                                <!-- Control Sidebar Toggle Button -->
                        </ul>
                    </div>
                </nav>
            </header>

            <!-- Left side column. contains the logo and sidebar -->
            <aside class="main-sidebar">
                <!-- sidebar: style can be found in sidebar.less -->
                <section class="sidebar">
                    <!-- Sidebar user panel -->
                    <div class="user-panel">
                        <div class="pull-left image">
                            <?php
                            //                    if ($user_info->image == "") {
                            //                        $image = "/images/user2-160x160.jpg";
                            //                    } else {
                            //                        $image = $user_info->image;
                            //                    }

                            $image = "";

                            if (file_exists($user_info->image)) {
                                $image = $user_info->image;
                            } else {
                                $image = "uploads/dp/default.jpg";
                            }
                            ?>
                            <img src="<?php echo base_url() . $image; ?>" data-toggle="modal" data-target="#preview_modal"
                                class="img-circle" style="height: 45px!important;" alt="User Image">
                        </div>
                        <div class="pull-left info">
                            <p><?php
                                echo $username;
                                ?></p>
                            <a><i class="fa fa-circle text-success"></i>
                                <?php // echo $this->session->userdata('department'); 
                                ?>
                                <!--<br>-->
                                <!--<i class="fa fa-circle text-black"></i>-->

                                <?php echo $this->session->userdata('job_title'); ?></a>
                        </div>
                    </div>
                    <!-- sidebar menu: : style can be found in sidebar.less -->
                    <ul class="sidebar-menu">
                        <li class="dashboard_menu treeview dashboard sidebar_menu">
                            <a href="<?php echo site_url() ?>dashboard">
                                <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                            </a>
                        </li>
                        <?php
                        foreach ($userModules as $moduleIndex => $moduleInfo) {
                            // echo "<pre>" . print_r($moduleInfo) . "</pre>";
                            // echo $moduleInfo->module_name;
                        ?>
                            <li class="<?php echo $moduleInfo->module_name; ?>_menu sidebar_menu hidden">
                                <a href="<?php echo site_url($moduleInfo->module_name); ?>">
                                    <i class="fa fa-shopping-cart"></i> <span>
                                        1. <?php echo $moduleInfo->module_alias; ?>
                                    </span>
                                </a>
                            </li>
                        <?php } ?>
                        <?php if ($this->session->userdata['module_permission']['product'] == "1") { ?>
                            <li class="product_menu sidebar_menu hidden">
                                <a href="<?php echo site_url('product'); ?>">
                                    <i class="fa fa-shopping-cart"></i> <span>Product Inventory</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['client_products'] == "1") { ?>
                            <li class="client_products_menu sidebar_menu">
                                <a href="<?php echo site_url('client_products'); ?>">
                                    <i class="fa fa-medkit"></i> <span>Client Products</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['client_specification'] == "1") { ?>
                            <li class="client_specification_menu sidebar_menu hidden">
                                <a href="<?php echo site_url('client_specification'); ?>">
                                    <i class="fa fa-gears"></i> <span>Client Specification</span>
                                </a>
                            </li>
                        <?php } ?>

                        <?php if ($this->session->userdata['module_permission']['testing_tracker'] == "1") { ?>
                            <li class="testing_tracker_menu sidebar_menu hidden">
                                <a href="<?php echo site_url('testing_tracker'); ?>">
                                    <i class="fa fa-tachometer"></i> <span>Testing Tracker</span>
                                </a>
                            </li>
                        <?php } ?>
                        <?php
                        //                            if ($user->is_sys_admin === "1") {
                        if ($this->session->userdata['module_permission']['sop'] == "1") {
                        ?>
                            <li class="sop_menu sidebar_menu">
                                <a href="<?php echo site_url('sop'); ?>">
                                    <i class="fa fa-certificate"></i> <span>SOP Masters</span>
                                </a>
                            </li>
                        <?php
                        }
                        if ($this->session->userdata['module_permission']['oos'] == "1") {
                        ?>
                            <li class="oos_master_menu sidebar_menu">
                                <a href="<?php echo site_url('oos_master'); ?>">
                                    <i class="fa fa-chain-broken"></i> <span>OOS Masters</span>
                                </a>
                            </li>
                        <?php
                        }
                        //if ($user->is_sys_admin === "1") {
                        if ($this->session->userdata['module_permission']['training'] == "1") {
                        ?>
                            <li class="training_menu sidebar_menu">
                                <a href="<?php echo site_url('training'); ?>">
                                    <i class="fa fa-check"></i> <span>Training Masters</span>
                                </a>
                            </li>
                        <?php
                        }
                        //if ($user->is_sys_admin === "1") {
                        if ($this->session->userdata['module_permission']['incident'] == "1") {
                        ?>
                            <li class="incident_menu sidebar_menu">
                                <a href="<?php echo site_url('incident'); ?>">
                                    <i class="fa fa-bug"></i> <span>Incident Masters</span>
                                </a>
                            </li>
                        <?php
                        }
                        if ($this->session->userdata['module_permission']['audit'] == "1") {
                        ?>
                            <li class="audit_menu sidebar_menu">
                                <a href="<?php echo site_url('audit'); ?>">
                                    <i class="fa fa-bug"></i> <span>Audit Masters</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['stability'] == "1") {
                        ?>
                            <li class="stability_product_menu sidebar_menu">
                                <a href="<?php echo site_url('stability_product'); ?>">
                                    <i class="fa fa-bug"></i> <span>Stability Masters</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['deviation'] == "1") {
                        ?>
                            <li class="deviation_menu sidebar_menu">
                                <a href="<?php echo site_url('Deviation'); ?>">
                                    <i class="fa fa-bug"></i> <span>Deviation Masters</span>
                                </a>
                            </li>
                        <?php }

                        if ($this->session->userdata['module_permission']['capa'] == "1") {
                        ?>
                            <li class="capa_menu sidebar_menu">
                                <a href="<?php echo site_url('Capa'); ?>">
                                    <i class="fa fa-bug"></i> <span>CAPA Masters</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['change_control'] == "1") {
                        ?>
                            <li class="change_control_menu sidebar_menu">
                                <a href="<?php echo site_url('Change_control'); ?>">
                                    <i class="fa fa-bug"></i> <span>Change Control Masters</span>
                                </a>
                            </li>
                        <?php } ?>
                        <?php // if ($user->is_sys_admin === "1") {   
                        ?>
                        <li class="report_menu sidebar_menu">
                            <a href="<?php echo site_url('report'); ?>">
                                <i class="fa fa-bug"></i> <span>History Report</span>
                            </a>
                        </li>
                        <?php // }   
                        ?>
                        <?php if ($this->session->userdata['module_permission']['unit_masters'] == "1") { ?>
                            <li class="unit_masters_menu sidebar_menu">
                                <a href="<?php echo site_url() ?>unit_masters">
                                    <i class="fa fa-bitbucket"></i> <span>Unit Master</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['material_types'] == "1") { ?>
                            <li class="material_types_menu sidebar_menu">
                                <a href="<?php echo site_url('material_types'); ?>">
                                    <i class="fa fa-flask"></i> <span>Material Types</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['locations'] == "1") { ?>
                            <li class="locations_menu sidebar_menu">
                                <a href="<?php echo site_url('locations'); ?>">
                                    <i class="fa fa-location-arrow"></i> <span>Location</span>
                                </a>
                            </li>
                        <?php } ?>
                        <?php if ($this->session->userdata['module_permission']['clients'] == "1") { ?>
                            <li class="clients_menu sidebar_menu">
                                <a href="<?php echo site_url('clients') ?>">
                                    <i class="fa fa-male"></i> <span>Clients</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['partners'] == "1") { ?>
                            <li class="partners_menu sidebar_menu">
                                <a href="<?php echo site_url('partners'); ?>">
                                    <i class="fa fa-users"></i> <span>Partner</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['plan_masters'] == "1") { ?>
                            <li class="plan_masters_menu sidebar_menu">
                                <a href="<?php echo site_url('plan_masters'); ?>">
                                    <i class="fa fa-calendar"></i> <span>Plan Masters</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['status_masters'] == "1") { ?>
                            <li class="status_masters_menu sidebar_menu">
                                <a href="<?php echo site_url('status_masters'); ?>">
                                    <i class="fa fa-flag-checkered"></i> <span>Status Masters</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['suppliers'] == "1") { ?>
                            <li class="suppliers_menu sidebar_menu">
                                <a href="<?php echo site_url("/suppliers"); ?>">
                                    <i class="fa fa-truck"></i> <span>Supplier Masters</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['users'] == "1") { ?>
                            <li class="users_menu sidebar_menu">
                                <a href="<?php echo site_url("users"); ?>">
                                    <i class="fa fa-user"></i> <span>Users</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['groups_lims'] == "1") { ?>
                            <li class="groups_menu sidebar_menu">
                                <a href="<?php echo site_url('groups'); ?>">
                                    <i class="fa fa-users"></i> <span>Groups</span>
                                </a>
                            </li>
                        <?php }
                        if ($this->session->userdata['module_permission']['departments'] == "1") { ?>
                            <li class="departments_menu sidebar_menu">
                                <a href="<?php echo site_url('departments'); ?>">
                                    <i class="fa fa-users"></i> <span>Departments</span>
                                </a>
                            </li>
                        <?php
                        }
                        if ($this->session->userdata['module_permission']['maintenance'] == "1") {
                        ?>
                            <li class="maintenance_menu sidebar_menu">
                                <a href="<?php echo site_url('maintenance'); ?>">
                                    <i class="fa fa-wrench"></i> <span>Instrument</span>
                                </a>
                            </li>
                        <?php
                        }
                        if ($this->session->userdata['module_permission']['kpi'] == "1") {
                        ?>
                            <li class="kpi_menu sidebar_menu">
                                <a href="<?php echo site_url('kpi'); ?>">
                                    <i class="fa fa-tasks"></i> <span>KPI</span>
                                </a>
                            </li>
                        <?php }
                        ?>
                        <li class="log_report_menu sidebar_menu">
                            <a href="<?php echo site_url('log_report'); ?>">
                                <i class="fa fa-book"></i> <span>Log Report</span>
                            </a>
                        </li>
                        <?php if ($user->is_sys_admin === "1") { ?>
                            <li class="company_masters_menu sidebar_menu">
                                <a href="<?php echo site_url('company_masters'); ?>">
                                    <i class="fa fa-home"></i> <span>Company Masters</span>
                                </a>
                            </li>
                        <?php } ?>


                    </ul>
                </section>
                <!-- /.sidebar -->
            </aside>

            <!-- Upload Modal -->
            <div class="modal fade" id="myModal" role="dialog">
                <div class="modal-dialog">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <form id="upload_form" accept-charset="utf-8" enctype="multipart/form-data" role="form" method="post">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Upload Profile Picture</h4>
                            </div>
                            <div class="modal-body">
                                <h4>Select Image</h4>
                                <input type="file" class="files" id="files" />
                                <span id="file_error"></span>
                                <br>
                                <div id="loading" style="display: none;">
                                    <p><img src="<?php echo site_url() . "/images/loader.gif"; ?>" /> Please Wait...</p>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger close-modal" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-success upload" id="upload">Upload</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Upload Modal Over -->


            <!-- Preview Modal -->
            <div class="modal model-photo fade" id="preview_modal" role="dialog">
                <div class="modal-dialog">
                    <!-- Modal content-->
                    <div class="modal-content">

                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">Image Preview</h4>
                        </div>
                        <div class="modal-body" id="preview">
                            <?php
                            if ($user_info->image == "") {
                                $image = "/images/user2-160x160.jpg";
                            } else {
                                $image = $user_info->image;
                            }
                            ?>
                            <img width="160px" height="160px" src="<?php echo site_url() . $image; ?>" id="thumb" />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger close-modal" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" data-toggle="modal" id="preview_upload_btn">Upload
                            </button>
                        </div>

                    </div>
                </div>
            </div>
            <!-- Preview Modal -->
            <div class="modal model-change-user fade" id="switch_user_modal" role="dialog">
                <div class="modal-dialog">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <form id="change_account" accept-charset="utf-8" enctype="multipart/form-data" role="form"
                            method="post">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Switch User</h4>
                            </div>
                            <div class="modal-body" id="preview">
                                <div class="form-group">

                                    <select class="form-control" id="switch_user_data" name="switch_user_data" style="width: 100%;">
                                        <option value="">Select User</option>
                                        <?php
                                        if (!empty($all_users)) {
                                            foreach ($all_users as $user_data) {
                                                echo "<option value='" . $user_data->id . "'>" . $user_data->username . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>

                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger close-modal" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-success" data-toggle="modal" id="switch_account">Switch
                                    Account
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Preview Modal Over -->
            <div class="loading">Loading&#8230;</div>

        <?php
        echo $footer_js;
    }
        ?>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#switch_user_data').select2();;
            })
            $('.switch_back').click(function(e) {
                e.preventDefault();
                var formData = new FormData();
                $.ajax({
                    type: "POST",
                    url: site_url + "Dashboard/switch_back",
                    //                                dataType: "json",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        //                                    alert(data);
                        if (data === 'error') {
                            $('#loading').hide();
                            swal({
                                title: "Warning",
                                text: 'Sorry, there is an error in while switching user. Please try again later.',
                                type: "warning"
                            });
                        } else {

                            $('#loading').hide();
                            swal({
                                    title: "Success",
                                    text: 'User switched successfully.',
                                    type: "success"
                                },
                                function() {
                                    location.reload();
                                });
                        }
                    }
                });
            });
            $(".model-change-user").on("show.bs.modal", function(e) {
                $('#switch_user_data').removeAttr('disabled');
                $('#switch_user_data').removeAttr('readonnly');
                $('#change_account').validate({
                    rules: {
                        switch_user_data: {
                            required: true,
                        }
                    },
                    messages: {
                        switch_user_data: {
                            required: "Please select user",
                        }
                    },
                    highlight: function(element) {
                        $(element).closest('div').addClass('has-error');
                    },
                    unhighlight: function(element) {
                        $(element).closest('div').removeClass('has-error');
                    },
                    errorElement: 'span',
                    errorClass: 'has-error',
                    errorPlacement: function(error, element) {
                        if (element.parent('.input-group').length) {
                            error.insertAfter(element.parent());
                        } else {
                            error.insertAfter(element);
                        }
                    }
                });
                $(document).on('click', '#switch_account', function(e) {
                    e.preventDefault();
                    if ($("#change_account").valid()) {
                        var user_id = $('#switch_user_data').val();
                        var formData = new FormData();
                        formData.append('user_id', user_id);
                        $.ajax({
                            type: "POST",
                            url: site_url + "Dashboard/switch_user",
                            //                                dataType: "json",
                            data: formData,
                            contentType: false,
                            processData: false,
                            success: function(data) {
                                //                                    alert(data);
                                if (data === 'error') {
                                    $('#loading').hide();
                                    swal({
                                        title: "Warning",
                                        text: 'Sorry, there is an error in while switching user. Please try again later.',
                                        type: "warning"
                                    });
                                } else {

                                    $('#loading').hide();
                                    swal({
                                            title: "Success",
                                            text: 'User switched successfully.',
                                            type: "success"
                                        },
                                        function() {
                                            location.reload();
                                        });
                                }
                            }
                        });
                    }
                });
            });
            $(".model-photo").on("show.bs.modal", function(e) {
                // your validation code
                $.validator.addMethod("files", function(val, element) {
                    var ext = $(element).val().split('.').pop().toLowerCase();
                    var allow = new Array('jpg', 'jpeg', 'png');
                    if (jQuery.inArray(ext, allow) == -1 && ext != "") {
                        $('#files').val('');
                        return false;
                    } else {
                        return true;
                    }
                }, "Accepts Only JPG, PNG, JPEG");
                $.validator.addMethod('filesize', function(value, element, param) {
                    // param = size (en bytes)
                    // element = element to validate (<input>)
                    // value = value of the element (file name)
                    console.log(element.files[0].size + "...." + param);
                    return this.optional(element) || (element.files[0].size <= param)
                });
                $('#upload_form').validate({
                    rules: {
                        files: {
                            required: true,
                            filesize: 5242880,
                            uploadFile: true
                        }
                    },
                    messages: {
                        files: {
                            required: "Please Select File",
                            uploadFile: "Accepts Only JPG, PNG, JPEG",
                            filesize: "File must be less than 5 MB."
                        }
                    },
                    highlight: function(element) {
                        $(element).closest('div').addClass('has-error');
                    },
                    unhighlight: function(element) {
                        $(element).closest('div').removeClass('has-error');
                    },
                    errorElement: 'span',
                    errorClass: 'has-error',
                    errorPlacement: function(error, element) {
                        if (element.parent('.input-group').length) {
                            error.insertAfter(element.parent());
                        } else {
                            error.insertAfter(element);
                        }
                    }
                });
                $("#preview_upload_btn").on("click", function() {
                    //                        $('#preview_modal').modal('toggle');
                    /*$('#preview_modal').modal('hide');*/
                    $('.close-modal').trigger('click');
                    //                        $('#myModal').modal('show');
                    $('#myModal').modal();
                });
                $('.close-modal').on('click', function() {
                    $('body').css({
                        'padding-right': '0'
                    });
                    /*console.log('this is executed');*/
                });
                $("#upload").on("click", function() {
                    if ($("#upload_form").valid()) {
                        var file = $('#files')[0].files[0];
                        var filesize = "";
                        var filename = $("#files").val();
                        if (filename) {
                            file = $('#files')[0].files[0];
                            filesize = $('#files')[0].files[0].size;
                        }
                        var extension = filename.replace(/^.*\./, '');
                        if (extension == filename) {
                            extension = '';
                        } else {
                            // if there is an extension, we convert to lower case
                            // (N.B. this conversion will not effect the value of the extension
                            // on the file upload.)
                            extension = extension.toLowerCase();
                        }
                        var fileExtension = ['jpeg', 'jpg', 'png', 'gif', 'bmp'];
                        if ($.inArray(extension.split('.').pop().toLowerCase(), fileExtension) == -1) {
                            $('#file_error').html('<big><b style="color:red;">The File Size should be Less than 5-MB...</b></big>');
                            return false;
                        }
                        if (filesize < 5242880 && filename !== '') {
                            $('#loading').show();
                            var formData = new FormData();
                            formData.append('files', file);
                            $.ajax({
                                type: "POST",
                                url: site_url + "/file_upload",
                                data: formData,
                                contentType: false,
                                processData: false,
                                success: function(data) {
                                    //                                        alert(data);
                                    //                                        exit;
                                    if (data === 'error') {
                                        $('#loading').hide();
                                        swal({
                                            title: "Warning",
                                            text: 'Sorry, there is an error in uploading the image',
                                            type: "warning"
                                        });
                                    } else {
                                        $('#loading').hide();
                                        swal({
                                                title: "Success",
                                                text: 'Image uploaded successfully',
                                                type: "success"
                                            },
                                            function() {
                                                location.reload();
                                            });
                                    }
                                }
                            });
                        } else {
                            $('#loading').hide();
                            $('#file_error').html('<big><b style="color:red;">The File Size should be Less than 5-MB...</b></big>');
                            return false;
                        }
                    } else
                        return false;
                });
            });
        </script>