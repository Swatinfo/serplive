<!-- Content Wrapper. Contains page content -->
<style>
    .checkbox label span {
        margin-right: 10px;
    }

    .checkbox label {
        font-weight: 400 !important;

    }

    .checkbox input[type=checkbox],
    .checkbox-inline input[type=checkbox],
    .radio input[type=radio],
    .radio-inline input[type=radio] {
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
            Users
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="user_add" method="post" accept-charset="utf-8" autocomplete="off">
                    <div style="display:none;"><input type="hidden" name="_method" value="POST" /></div>
                    <?php
                    if (!empty($edit_user)) {
                    ?>
                        <div class="form-group">
                            <legend>Edit User</legend>
                            <div class="input text required">
                                <label for="username">Username</label>
                                <input type="text" name="username" value="<?php echo $edit_user->username; ?>" class="form-control" required="required" maxlength="200" id="username" />
                            </div>
                            <br>
                            <div class="input text required">
                                <label for="first_name">First Name</label>
                                <input type="text" name="first_name" value="<?php echo $edit_user->first_name; ?>" class="form-control" required="required" maxlength="200" id="first_name" />
                            </div>
                            <br>
                            <div class="input text required">
                                <label for="last_name">Last Name</label>
                                <input type="text" name="last_name" value="<?php echo $edit_user->last_name; ?>" class="form-control" required="required" maxlength="200" id="last_name" />
                            </div>
                            <br>
                            <div class="input password required">
                                <label for="password">Password(Enter password only if you want to change it)</label>
                                <input type="text" name="password" value="" class="form-control" required="required" id="password" />
                            </div>
                            <br clear="all">

                            <div class="input allow_out_of_office_access select">

                                <label for="allow_out_of_office_access">Allow user to access <?php echo PRODUCT_NAME; ?> out side
                                    Office</label>
                                <?php
                                $checked0 = "";
                                $checked1 = "";
                                if ($edit_user->allow_out_of_office_access == 1) {
                                    $checked0 = "";
                                    $checked1 = "selected=''";
                                } else {
                                    $checked0 = "selected=''";
                                    $checked1 = "";
                                }
                                ?>

                                <select id="allow_out_of_office_access" class="allow_out_of_office_access form-control" name="allow_out_of_office_access">
                                    <option value="">Allow access outside office?</option>
                                    <option value="1" <?php echo $checked1; ?>>Yes</option>
                                    <option value="0" <?php echo $checked0; ?>>No</option>
                                </select>
                            </div>
                            <br>
                            <?php
                            $class = "hidden";
                            if ($edit_user->allow_out_of_office_access == 1) {
                                $class = '';
                            }
                            ?>
                            <br clear="all">
                            <div class="input select">
                                <label for="department">Group</label>
                                <select name="group_id" class="form-control" id="group_id">
                                    <?php
                                    foreach ($groups as $grp) {
                                        if ($grp->name == $edit_user->name) {
                                            $checked = "selected";
                                        } else {
                                            $checked = "";
                                        }
                                    ?>
                                        <option name="group_id" value="<?php echo $grp->id; ?>" <?php echo $checked; ?>><?php echo $grp->name; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <br>
                            <br>
                            <div class="input text required">
                                <label for="job-title">Job Title</label>
                                <input type="text" value="<?php echo $edit_user->job_title; ?>" name="job_title" class="form-control" required="required" maxlength="200" id="job_title" />
                            </div>

                            <div class="input master_password required <?php echo $class; ?>">
                                <label for="master_password">Master password(Enter master password only if you want to
                                    change it)</label>
                                <input type="password" name="master_password" value="" class="form-control" id="master_password" />
                            </div>
                            <br clear="all">
                            <div class="input select">
                                <label for="departments_id">Department</label>
                                <select name="departments_id" class="form-control" id="departments_id">
                                    <option value=""> - - - - - SELECT - - - - -</option>
                                    <?php
                                    foreach ($departments as $grp) {
                                        if ($grp->id == $edit_user->departments_id) {
                                            $checked = "selected";
                                        } else {
                                            $checked = "";
                                        }
                                    ?>
                                        <option name="departments_id" value="<?php echo $grp->id; ?>" <?php echo $checked; ?>><?php echo $grp->name; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>

                            <br clear="all">
                            <!--                            <div class="input text required">
                                                            <label for="department">Department</label>
                                                            <input type="text" name="department" value="<?php echo $edit_user->department; ?>" class="form-control" required="required" maxlength="200" id="department"/>
                                                        </div>-->


                            <div class="input text required">
                                <label for="email">Email</label>
                                <input type="text" name="email" value="<?php echo $edit_user->email; ?>" class="form-control email" required="required" maxlength="200" id="email" />
                            </div>
                            <br>
                            <div class="input checkbox">
                                <input type="hidden" id="id" value="<?php echo $edit_user->id; ?>">
                                <label for="status">
                                    <input type="radio" name="status" id="status" value="1" <?php
                                                                                            if (($edit_user->status) == '1') {
                                                                                                echo "checked=checked";
                                                                                            }
                                                                                            ?>> <b> Active </b>&nbsp;&nbsp;
                                    <input type="radio" name="status" id="status" value="2" <?php
                                                                                            if (($edit_user->status) == '2') {
                                                                                                echo "checked=checked";
                                                                                            }
                                                                                            ?>> <b> OnHold </b>&nbsp;&nbsp;
                                    <input type="radio" name="status" id="status" value="0" <?php
                                                                                            if (($edit_user->status) == '0') {
                                                                                                echo "checked=checked";
                                                                                            }
                                                                                            ?>> <b> Deactive </b>&nbsp;&nbsp;
                                </label>
                            </div>
                        </div>
                        <div class="input checkbox">

                            <?php
                            if ($this->session->userdata('edit_permission') === '1' || $this->session->userdata('is_sys_admin') === '1') {
                                //                            if ($edit_user->edit_permission === '1' || $edit_user->is_sys_admin === '1') {
                            ?>
                                <hr style="height:1px;border:none;color:#333;background-color:#333;">
                                <div style="font-weight: 700">Set User Permissions</div>
                                <?php if ($this->session->userdata('is_sys_admin') === '1') { ?>
                                    <label>
                                        <input type="checkbox" name="select_all" id="select_all" />
                                        <span>Give All Permissions &nbsp; &nbsp; </span>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="deselect_all" id="deselect_all" />
                                        <span>Remove Permissions &nbsp; &nbsp; </span>
                                    </label>
                                <?php } ?>
                                <br clear="all">
                                <?php
                                // echo "User Info...<pre>" . print_r($edit_user) . "</pre><br clear='all'>";

                                foreach ($permission as $module) {
                                    // echo "<pre>" . print_r($module, true) . "</pre>";
                                    $hidden = "";
                                    if ($module->show_menu == 0) {
                                        $hidden = "display: none !important; height:0px !important;";
                                    }
                                ?>

                                    <div style="<?php echo $hidden; ?>">
                                        <br>
                                        <input type="hidden" name="modules[]" value="<?php echo $module->module_id; ?>">
                                        <label style='font-size: 14px;font-weight: 700 !important'><?php echo $module->module_alias; ?></label>
                                        <div style='margin-left:25px;margin-right: 20px;display: flex;'>
                                            <lable style="margin-right: 15px;display: flex;">
                                                Allowed to
                                            </lable>
                                            <label for="<?php echo $module->module_name; ?>">
                                                <?php
                                                $checked = "checked=''";
                                                if ($module->show_module == 0) {
                                                    $checked = "";
                                                }
                                                ?>
                                                <input type="checkbox" name="show_module_<?php echo $module->module_id; ?>" id="show_module<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                <span>Show on Menu &nbsp; &nbsp;</span>
                                                <br clear="all" />
                                                <?php
                                                $checked = "checked=''";
                                                if ($module->add_rec == 0) {
                                                    $checked = "";
                                                }
                                                ?>
                                                <input type="checkbox" name="add_<?php echo $module->module_id; ?>" id="add_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                <span>Add Record &nbsp; &nbsp; </span>
                                                <?php
                                                $checked = "checked=''";
                                                if ($module->view_rec == 0) {
                                                    $checked = "";
                                                }
                                                ?>
                                                <input type="checkbox" name="view_<?php echo $module->module_id; ?>" id="view_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                <span>View Record &nbsp; &nbsp; </span>
                                                <?php
                                                $checked = "checked=''";
                                                if ($module->edit_rec == 0) {
                                                    $checked = "";
                                                }
                                                ?>
                                                <input type="checkbox" name="edit_<?php echo $module->module_id; ?>" id="edit_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                <span>Edit Record &nbsp; &nbsp; </span>
                                                <?php
                                                $checked = "checked=''";
                                                if ($module->delete_rec == 0) {
                                                    $checked = "";
                                                }
                                                ?>
                                                <?php
                                                $disabled = "";
                                                if ($this->session->userdata('is_sys_admin') !== '1') {
                                                    $disabled = "disabled";
                                                }
                                                ?>
                                                <input <?php echo $disabled; ?> type="checkbox" name="delete_<?php echo $module->module_id; ?>" id="delete_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                <span <?php echo $disabled; ?>>Delete Record &nbsp; &nbsp; </span>

                                                <?php
                                                if ($module->module_name === "maintenance") {
                                                    $checked = "checked=''";
                                                    if ($module->add_calibration == 0) {
                                                        $checked = "";
                                                    }
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="add_calibration_<?php echo $module->module_id; ?>" id="add_calibration_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?>>
                                                    <span>Add/View Calibration &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->add_maintenance == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="add_maintenance_<?php echo $module->module_id; ?>" id="add_maintenance_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?>>
                                                    <span>Add/View Maintenance &nbsp; &nbsp; </span>

                                                <?php
                                                }

                                                if ($module->module_name === "change_control") {
                                                    $checked = "checked=''";
                                                    if ($module->review_doc == 0) {
                                                        $checked = "";
                                                    }
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Review Change Control &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->approve_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Approve Change Control &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->close_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="close_doc_<?php echo $module->module_id; ?>" id="close_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Close Change Control &nbsp; &nbsp; </span>

                                                <?php
                                                }
                                                if ($module->module_name === "deviation") {
                                                    $checked = "checked=''";
                                                    if ($module->review_doc == 0) {
                                                        $checked = "";
                                                    }
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Review Deviation &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->approve_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Approve Deviation &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->close_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="close_doc_<?php echo $module->module_id; ?>" id="close_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Close Deviation &nbsp; &nbsp; </span>
                                                <?php
                                                }
                                                if ($module->module_name === "capa") {
                                                    $checked = "checked=''";
                                                    if ($module->review_doc == 0) {
                                                        $checked = "";
                                                    }
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Review CAPA &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->approve_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Approve CAPA &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->close_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="close_doc_<?php echo $module->module_id; ?>" id="close_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Close CAPA &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->close_all_capa == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="close_all_capa_<?php echo $module->module_id; ?>" id="close_all_capa_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Close Change Control Exclusive Right&nbsp; &nbsp; </span>
                                                <?php
                                                }

                                                if ($module->module_name === "users") {
                                                    $checked = "";
                                                    if ($edit_user->edit_permission === "1") {
                                                        $checked = "checked=''";
                                                    }
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="edit_permission" id="edit_permission" value="1" <?php echo $checked; ?> />
                                                    <span>Edit User Permissions &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "";
                                                    if ($edit_user->remove_user_lock === "1") {
                                                        $checked = "checked=''";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="remove_user_lock" id="remove_user_lock" value="1" <?php echo $checked; ?> />
                                                    <span>Remove User Lock &nbsp; &nbsp; </span>
                                                    <?php

                                                    $checked = "''";
                                                    if ($module->review_doc === "1") {
                                                        $checked = "checked=''";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="review_doc" id="review_doc" value="1" <?php echo $checked; ?> />
                                                    <span>Allow Add/Update Documents &nbsp; &nbsp; </span>
                                                <?php
                                                }

                                                if ($module->module_name === "sop") {
                                                    $checked = "checked=''";
                                                    if ($module->review_doc == 0) {
                                                        $checked = "";
                                                    }
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Review SOP &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->approve_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Approve SOP &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->print_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="print_doc_<?php echo $module->module_id; ?>" id="print_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Print SOP &nbsp; &nbsp; </span>

                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->make_sop_effective == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="make_sop_effective_<?php echo $module->module_id; ?>" id="make_sop_effective_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Make SOP Effective &nbsp; &nbsp; </span>
                                                <?php
                                                }
                                                if ($module->module_name === "oos") {
                                                    $checked = "checked=''";
                                                    if ($module->review_doc == 0) {
                                                        $checked = "";
                                                    }
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Review OOS &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->approve_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Approve OOS &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->print_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="print_doc_<?php echo $module->module_id; ?>" id="print_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Print OOS &nbsp; &nbsp; </span>
                                                   
                                                <?php
                                                }
                                                if ($module->module_name === "incident") {
                                                    $checked = "checked=''";
                                                    if ($module->review_doc == 0) {
                                                        $checked = "";
                                                    }
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Review Incident &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->approve_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Approve Incident &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->print_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="print_doc_<?php echo $module->module_id; ?>" id="print_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Print Incident &nbsp; &nbsp; </span>
                                                <?php
                                                }
                                                if ($module->module_name === "audit") {
                                                    $checked = "checked=''";
                                                    if ($module->review_doc == 0) {
                                                        $checked = "";
                                                    }
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Review Audit &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->approve_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Approve Audit &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->print_doc == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="print_doc_<?php echo $module->module_id; ?>" id="print_doc_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Print Audit &nbsp; &nbsp; </span>
                                                <?php
                                                }
                                                if ($module->module_name === "client_specification") {
                                                    $checked = "checked=''";
                                                    if ($module->review_cs == 0) {
                                                        $checked = "";
                                                    }
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_cs_<?php echo $module->module_id; ?>" id="review_cs_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Review Specification &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->approve_cs == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="approve_cs_<?php echo $module->module_id; ?>" id="approve_cs_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Approve Specification &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->print_master_worksheet == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="print_master_worksheet_<?php echo $module->module_id; ?>" id="print_master_worksheet_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Print Master Spec. &nbsp; &nbsp; </span>
                                                <?php
                                                }
                                                if ($module->module_name === "training") {
                                                    $checked = "checked=''";
                                                    if ($module->view_answer == 0) {
                                                        $checked = "";
                                                    }
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="view_answer_<?php echo $module->module_id; ?>" id="view_answer_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>View Answer &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->unlock_training_user == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>

                                                    <input type="checkbox" name="unlock_training_user_<?php echo $module->module_id; ?>" id="unlock_training_user_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Unblock User &nbsp; &nbsp; </span>


                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->download_training_status == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="download_training_status_<?php echo $module->module_id; ?>" id="download_training_status_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Download Training Status&nbsp; &nbsp; </span>
                                                    <br clear="all" />
                                                <?php
                                                }
                                                if ($module->module_name === "ProductStock") {
                                                    $checked = "checked=''";
                                                    if ($module->quarantine_stock == 0) {
                                                        $checked = "";
                                                    }
                                                    echo '<br clear="all" />';

                                                    echo '<input type="checkbox" name="quarantine_stock_' . $module->module_id . '" 
                                                    id="quarantine_stock_' . $module->module_id . '" value="1" ' . $checked . ' />';
                                                    echo '<span>Quarantine Stock&nbsp; &nbsp; </span>';

                                                    $checked = "checked=''";
                                                    if ($module->approve_stock == 0) {
                                                        $checked = "";
                                                    }

                                                    echo '<input type="checkbox" name="approve_stock_' . $module->module_id . '" 
                                                    id="approve_stock_' . $module->module_id . '" value="1" ' . $checked . ' />';
                                                    echo '<span>Approve Stock&nbsp; &nbsp; </span>';


                                                    $checked = "checked=''";
                                                    if ($module->reject_stock == 0) {
                                                        $checked = "";
                                                    }

                                                    echo '<input type="checkbox" name="reject_stock_' . $module->module_id . '" 
                                                    id="reject_stock_' . $module->module_id . '" value="1" ' . $checked . ' />';
                                                    echo '<span>Reject Stock&nbsp; &nbsp; </span>';

                                                    $checked = "checked=''";
                                                    if ($module->release_stock == 0) {
                                                        $checked = "";
                                                    }

                                                    echo '<input type="checkbox" name="release_stock_' . $module->module_id . '" 
                                                    id="release_stock_' . $module->module_id . '" value="1" ' . $checked . ' />';
                                                    echo '<span>Release Stock&nbsp; &nbsp; </span>';


                                                    $checked = "checked=''";
                                                    if ($module->recall_stock == 0) {
                                                        $checked = "";
                                                    }

                                                    echo '<input type="checkbox" name="recall_stock_' . $module->module_id . '" 
                                                    id="recall_stock_' . $module->module_id . '" value="1" ' . $checked . ' />';
                                                    echo '<span>Recall Stock&nbsp; &nbsp; </span>';


                                                    $checked = "checked=''";
                                                    if ($module->ship_stock == 0) {
                                                        $checked = "";
                                                    }
                                                    echo '<input type="checkbox" name="return_stock_' . $module->module_id . '" 
                                                    id="return_stock_' . $module->module_id . '" value="1" ' . $checked . ' />';
                                                    echo '<span>Return Stock&nbsp; &nbsp; </span>';


                                                    $checked = "checked=''";
                                                    if ($module->ship_stock == 0) {
                                                        $checked = "";
                                                    }

                                                    echo '<input type="checkbox" name="ship_stock_' . $module->module_id . '" 
                                                    id="ship_stock_' . $module->module_id . '" value="1" ' . $checked . ' />';
                                                    echo '<span>Ship Stock&nbsp; &nbsp; </span>';


                                                    $checked = "checked=''";
                                                    if ($module->discard_stock == 0) {
                                                        $checked = "";
                                                    }

                                                    echo '<input type="checkbox" name="discard_stock_' . $module->module_id . '" 
                                                    id="discard_stock_' . $module->module_id . '" value="1" ' . $checked . ' />';
                                                    echo '<span>Discard Stock&nbsp; &nbsp; </span>';

                                                    $checked = "checked=''";
                                                    if ($module->print_unit_label == 0) {
                                                        $checked = "";
                                                    }

                                                    echo '<br clear="all" />';
                                                    echo '<input type="checkbox" name="print_unit_label_' . $module->module_id . '" 
                                                    id="print_unit_label_' . $module->module_id . '" value="1" ' . $checked . ' />';
                                                    echo '<span>Print Unit Label&nbsp; &nbsp; </span>';

                                                    $checked = "checked=''";
                                                    if ($module->print_pallet_label == 0) {
                                                        $checked = "";
                                                    }

                                                    echo '<input type="checkbox" name="print_pallet_label_' . $module->module_id . '" 
                                                    id="print_pallet_label_' . $module->module_id . '" value="1" ' . $checked . ' />';
                                                    echo '<span>Print Unit Label&nbsp; &nbsp; </span>';
                                                }
                                                if ($module->module_name === "testing_tracker") {

                                                    $checked = "checked=''";
                                                    if ($module->print_worksheet == 0) {
                                                        $checked = "";
                                                    }
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="print_ws_<?php echo $module->module_id; ?>" id="print_ws_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Print Worksheet &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->enter_result == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="enter_result_<?php echo $module->module_id; ?>" id="enter_result_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Enter Result &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->review_coa == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="review_coa_<?php echo $module->module_id; ?>" id="review_coa_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Review COA &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->approve_coa == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="approve_coa_<?php echo $module->module_id; ?>" id="approve_coa_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Approve COA &nbsp; &nbsp; </span>
                                                    <?php
                                                    $checked = "checked=''";
                                                    if ($module->print_coa == 0) {
                                                        $checked = "";
                                                    }
                                                    ?>
                                                    <input type="checkbox" name="print_coa_<?php echo $module->module_id; ?>" id="print_coa_<?php echo $module->module_id; ?>" value="1" <?php echo $checked; ?> />
                                                    <span>Print COA &nbsp; &nbsp; </span>
                                                <?php }


                                                ?>
                                            </label>
                                        </div>
                                    </div>
                            <?php
                                }
                            }
                            ?>
                        </div>
                        <br clear="all" />
                        <div class="input textarea required">
                            <label for="Comment">Enter Reason to Edit this record</label>
                            <textarea name="comment" class="form-control" required="required" id="comment"></textarea>
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/users" class="btn btn-primary">Back</a>
                            <button class="btn btn-success" type="button" class="update" id="update">Update</button>
                        </div>
                        <!--<input type="hidden" id="id" value="<?php echo $edit_user->id; ?>">-->
                        <input type="hidden" id="unm" value="<?php echo $edit_user->username; ?>">
                        <input type="hidden" id="pass" value="<?php echo $edit_user->password; ?>">
                        <input type="hidden" id="title" value="<?php echo $edit_user->job_title; ?>">
                        <input type="hidden" name="old_job_title" id="old_job_title" value="<?php echo $edit_user->job_title; ?>">
                        <input type="hidden" id="desg" value="<?php echo $edit_user->department; ?>">
                    <?php
                    } else {
                    ?>
                        <input autocomplete="false" name="hidden" type="text" class="hidden">
                        <div class="form-group">
                            <legend>Add User</legend>
                            <div class="input text required">
                                <label for="username">Username</label>
                                <input type="text" name="username" class="form-control" required="required" maxlength="200" id="username" autocomplete="off" autofill="off" role="presentation" />
                            </div>
                            <br>
                            <div class="input text required">
                                <label for="first_name">First Name</label>
                                <input type="text" name="first_name" value="" class="form-control" required="required" maxlength="200" id="first_name" autocomplete="off" autofill="off" role="presentation" />
                            </div>
                            <br>
                            <div class="input text required">
                                <label for="last_name">Last Name</label>
                                <input type="text" name="last_name" value="" class="form-control" required="required" maxlength="200" id="last_name" autocomplete="off" autofill="off" role="presentation" />
                            </div>
                            <br>
                            <div class="input password required">
                                <label for="password">Password</label>
                                <input type="password" name="password" class="form-control" required="required" id="password" role="presentation" autofill="off" autocomplete="new-password" />
                            </div>
                            <br clear="all">
                            <div class="input allow_out_of_office required">

                                <label for="allow_out_of_office_access">Allow user to access <?php echo PRODUCT_NAME; ?> out side
                                    Office</label>
                                <select id="allow_out_of_office_access" class="allow_out_of_office_access form-control" name="allow_out_of_office_access">
                                    <option value="">Allow access outside office?</option>
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>

                            <br>
                            <div class="input master_password required hidden">
                                <label for="master_password">Master password</label>
                                <input type="password" name="master_password" value="" class="form-control" required="required" id="master_password" role="presentation" autocomplete="new-password" />
                            </div>
                            <br clear="all">
                            <div class="input select form-group">
                                <label for="group-id">Group</label>
                                <select name="group_id" class="form-control" id="group_id">
                                    <option value=""> - - - - - SELECT - - - - -</option>
                                    <?php
                                    foreach ($groups as $grp) {
                                    ?>
                                        <option value="<?php echo $grp->id; ?>"><?php echo $grp->name; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <br>
                            <div class="input text required">
                                <label for="job-title">Job Title</label>
                                <input type="text" name="job_title" class="form-control" required="required" maxlength="200" id="job_title" />
                            </div>
                            <br>
                            <!--                            <div class="input text required">
                                                            <label for="department">Department</label>
                                                            <input type="text" name="department" class="form-control" required="required" maxlength="200" id="department"/>
                                                        </div>-->

                            <div class="input select">
                                <label for="departments_id">Department</label>
                                <select name="departments_id" class="form-control" id="departments_id">
                                    <option value=""> - - - - - SELECT - - - - -</option>
                                    <?php
                                    foreach ($departments as $grp) {
                                    ?>
                                        <option name="departments_id" value="<?php echo $grp->id; ?>"><?php echo $grp->name; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <br>
                            <div class="input text required">
                                <label for="email">Email</label>
                                <input type="text" name="email" class="form-control email" required="required" maxlength="200" id="email" autocomplete="off" autofill="off" role="presentation" />
                            </div>
                            <br>
                            <input type="radio" name="status" id="status" value="1" checked=""> <b> Active </b>&nbsp;&nbsp;
                            <input type="radio" name="status" id="status" value="2"> <b> OnHold </b>&nbsp;&nbsp;
                            <input type="radio" name="status" id="status" value="0"> <b> Deactive </b>&nbsp;&nbsp;
                            <hr style="height:1px;border:none;color:#333;background-color:#333;">
                            <div class="input checkbox">
                                <div style="font-weight: 700">Set User Permissions</div>
                                <?php if ($this->session->userdata('is_sys_admin') === '1') { ?>
                                    <label>
                                        <input type="checkbox" name="select_all" id="select_all" />
                                        <span>Give All Permissions &nbsp; &nbsp; </span>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="deselect_all" id="deselect_all" />
                                        <span>Remove Permissions &nbsp; &nbsp; </span>
                                    </label>
                                <?php } ?>
                                <br clear="all">
                                <?php foreach ($modules as $module) {
                                    $hidden = "";
                                    if ($module->show_menu == 0) {
                                        $hidden = "display: none !important; height:0px !important;";
                                    }
                                ?>

                                    <div style="<?php echo $hidden; ?>">
                                        <br>
                                        <input type="hidden" name="modules[]" value="<?php echo $module->module_id; ?>">
                                        <label style='font-size: 14px;font-weight: 700 !important;'><?php echo $module->module_alias; ?></label>
                                        <div style='margin-left:25px;margin-right: 20px;display: flex;'>
                                            <lable style="margin-right: 15px;display: flex;">
                                                Allowed to
                                            </lable>
                                            <label for="<?php echo $module->module_name; ?>">
                                                <input type="checkbox" name="show_module_<?php echo $module->module_id; ?>" id="show_module_<?php echo $module->module_id; ?>" value="1" checked>
                                                <span>Show on Menu &nbsp; &nbsp; </span>
                                                <br clear="all" />

                                                <input type="checkbox" name="add_<?php echo $module->module_id; ?>" id="add_<?php echo $module->module_id; ?>" value="1">
                                                <span>Add Record &nbsp; &nbsp; </span>
                                                <input type="checkbox" name="view_<?php echo $module->module_id; ?>" id="view_<?php echo $module->module_id; ?>" value="1">
                                                <span>View Record &nbsp; &nbsp; </span>
                                                <input type="checkbox" name="edit_<?php echo $module->module_id; ?>" id="edit_<?php echo $module->module_id; ?>" value="1">
                                                <span>Edit Record &nbsp; &nbsp; </span>
                                                <?php
                                                $disabled = "";
                                                if ($this->session->userdata('is_sys_admin') !== '1') {
                                                    $disabled = "disabled";
                                                }
                                                ?>
                                                <input <?php echo $disabled; ?> type="checkbox" name="delete_<?php echo $module->module_id; ?>" id="delete_<?php echo $module->module_id; ?>" value="1">
                                                <span <?php echo $disabled; ?>>Delete Record &nbsp; &nbsp; </span>

                                                <?php if ($module->module_name === "maintenance") { ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="add_calibration_<?php echo $module->module_id; ?>" id="add_calibration_<?php echo $module->module_id; ?>" value="1">
                                                    <span>Add/View Calibration &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="add_maintenance_<?php echo $module->module_id; ?>" id="add_maintenance_<?php echo $module->module_id; ?>" value="1">
                                                    <span>Add/View Maintenance &nbsp; &nbsp; </span>
                                                <?php
                                                }
                                                if ($module->module_name === "training") {
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="view_answer_<?php echo $module->module_id; ?>" id="view_answer_<?php echo $module->module_id; ?>" value="0">
                                                    <span>View Answer &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="unlock_training_user_<?php echo $module->module_id; ?>" id="unlock_training_user_<?php echo $module->module_id; ?>" value="0" />
                                                    <span>Unblock User &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="download_training_status_<?php echo $module->module_id; ?>" id="download_training_status_<?php echo $module->module_id; ?>" value="0" />
                                                    <span>Download Training Status&nbsp; &nbsp; </span>
                                                    <br clear="all" />
                                                <?php
                                                }
                                                if ($module->module_name === "ProductStock") {
                                                    echo '<br clear="all" />';
                                                    echo '<input type="checkbox" name="quarantine_stock_' . $module->module_id . '" 
                                                    id="quarantine_stock_' . $module->module_id . '" value="1"  />';
                                                    echo '<span>Quarantine Stock&nbsp; &nbsp; </span>';


                                                    echo '<input type="checkbox" name="approve_stock_' . $module->module_id . '" 
                                                    id="approve_stock_' . $module->module_id . '" value="1"  />';
                                                    echo '<span>Approve Stock&nbsp; &nbsp; </span>';


                                                    echo '<input type="checkbox" name="reject_stock_' . $module->module_id . '" 
                                                    id="reject_stock_' . $module->module_id . '" value="1"  />';
                                                    echo '<span>Reject Stock&nbsp; &nbsp; </span>';


                                                    echo '<input type="checkbox" name="release_stock_' . $module->module_id . '" 
                                                    id="release_stock_' . $module->module_id . '" value="1"  />';
                                                    echo '<span>Release Stock&nbsp; &nbsp; </span>';




                                                    echo '<input type="checkbox" name="recall_stock_' . $module->module_id . '" 
                                                    id="recall_stock_' . $module->module_id . '" value="1"  />';
                                                    echo '<span>Recall Stock&nbsp; &nbsp; </span>';


                                                    echo '<input type="checkbox" name="return_stock_' . $module->module_id . '" 
                                                    id="return_stock_' . $module->module_id . '" value="1"  />';
                                                    echo '<span>Recall Stock&nbsp; &nbsp; </span>';



                                                    echo '<input type="checkbox" name="ship_stock_' . $module->module_id . '" 
                                                    id="ship_stock_' . $module->module_id . '" value="1"  />';
                                                    echo '<span>Ship Stock&nbsp; &nbsp; </span>';




                                                    echo '<input type="checkbox" name="discard_stock_' . $module->module_id . '" 
                                                    id="discard_stock_' . $module->module_id . '" value="1"  />';
                                                    echo '<span>Discard Stock&nbsp; &nbsp; </span>';

                                                    echo '<br clear="all" />';
                                                    echo '<input type="checkbox" name="print_unit_label_' . $module->module_id . '" 
                                                    id="print_unit_label_' . $module->module_id . '" value="1"  />';
                                                    echo '<span>Print Unit Label&nbsp; &nbsp; </span>';


                                                    echo '<input type="checkbox" name="print_pallet_label_' . $module->module_id . '" 
                                                    id="print_pallet_label_' . $module->module_id . '" value="1"  />';
                                                    echo '<span>Print Unit Label&nbsp; &nbsp; </span>';
                                                }
                                                if ($module->module_name === "users") {
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="edit_permission" id="edit_permission" value="1">
                                                    <span>Edit User Permissions &nbsp; &nbsp; </span>


                                                    <input type="checkbox" name="remove_user_lock" id="remove_user_lock" value="0" />
                                                    <span>Remove User Lock &nbsp; &nbsp; </span>

                                                <?php
                                                }

                                                if ($module->module_name === "sop") {
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Review SOP &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Approve SOP &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="print_doc_<?php echo $module->module_id; ?>" id="print_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Print SOP &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="make_sop_effective_<?php echo $module->module_id; ?>" id="make_sop_effective_<?php echo $module->module_id; ?>" value="1"  />
                                                    <span>Make SOP Effective &nbsp; &nbsp; </span>
                                                <?php
                                                }
                                                if ($module->module_name === "deviation") {
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Review Deviation &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Approve Deviation &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="close_doc_<?php echo $module->module_id; ?>" id="close_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Close Deviation &nbsp; &nbsp; </span>
                                                <?php
                                                }
                                                if ($module->module_name === "capa") {
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Review CAPA &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Approve CAPA &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="close_doc_<?php echo $module->module_id; ?>" id="close_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Close CAPA &nbsp; &nbsp; </span>
                                                    <input type="checkbox" name="close_all_capa_<?php echo $module->module_id; ?>" id="close_all_capa_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Close CAPA Exclusive Right &nbsp; &nbsp; </span>
                                                <?php
                                                }
                                                if ($module->module_name === "change_control") {
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Review Change Control &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Approve Change Control &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="close_doc_<?php echo $module->module_id; ?>" id="close_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Close Change Control &nbsp; &nbsp; </span>

                                                    <!--                                                    <input type="checkbox"-->
                                                    <!--                                                           name="close_doc_--><?php //echo $module->module_id; 
                                                                                                                                        ?><!--"-->
                                                    <!--                                                           id="close_doc_--><?php //echo $module->module_id; 
                                                                                                                                    ?><!--" value="1"/>-->
                                                    <!--                                                    <span>Print Change Control &nbsp; &nbsp; </span>-->
                                                <?php
                                                }
                                                if ($module->module_name === "oos") {
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Review OOS &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Approve OOS &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="print_doc_<?php echo $module->module_id; ?>" id="print_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Print OOS &nbsp; &nbsp; </span>
                                                <?php
                                                }
                                                if ($module->module_name === "incident") {
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Review Incident &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Approve Incident &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="print_doc_<?php echo $module->module_id; ?>" id="print_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Print Incident &nbsp; &nbsp; </span>
                                                <?php
                                                }
                                                if ($module->module_name === "audit") {

                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_doc_<?php echo $module->module_id; ?>" id="review_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Review Audit &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="approve_doc_<?php echo $module->module_id; ?>" id="approve_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Approve Audit &nbsp; &nbsp; </span>

                                                    <input type="checkbox" name="print_doc_<?php echo $module->module_id; ?>" id="print_doc_<?php echo $module->module_id; ?>" value="1" />
                                                    <span>Print Audit &nbsp; &nbsp; </span>
                                                <?php
                                                }
                                                if ($module->module_name === "client_specification") {
                                                ?>
                                                    <br clear="all" />
                                                    <input type="checkbox" name="review_cs_<?php echo $module->module_id; ?>" id="review_cs_<?php echo $module->module_id; ?>" value="1">
                                                    <span>Review Specification &nbsp; &nbsp; </span>
                                                    <input type="checkbox" name="approve_cs_<?php echo $module->module_id; ?>" id="approve_cs_<?php echo $module->module_id; ?>" value="1">
                                                    <span>Approve Specification &nbsp; &nbsp; </span>
                                                    <input type="checkbox" name="print_master_worksheet_<?php echo $module->module_id; ?>" id="print_master_worksheet_<?php echo $module->module_id; ?>" value="1">
                                                    <span>Print Master Spec. &nbsp; &nbsp; </span>
                                                <?php
                                                }
                                                if ($module->module_name === "testing_tracker") {
                                                ?>
                                                    <br clear="all" />
                                                    <br clear="all" />
                                                    <input type="checkbox" name="print_ws_<?php echo $module->module_id; ?>" id="print_ws_<?php echo $module->module_id; ?>" value="1">
                                                    <span>Print Worksheet &nbsp; &nbsp; </span>
                                                    <input type="checkbox" name="enter_result_<?php echo $module->module_id; ?>" id="enter_result_<?php echo $module->module_id; ?>" value="1">
                                                    <span>Enter Result &nbsp; &nbsp; </span>
                                                    <input type="checkbox" name="review_coa_<?php echo $module->module_id; ?>" id="review_coa_<?php echo $module->module_id; ?>" value="1">
                                                    <span>Review COA &nbsp; &nbsp; </span>
                                                    <input type="checkbox" name="approve_coa_<?php echo $module->module_id; ?>" id="approve_coa_<?php echo $module->module_id; ?>" value="1">
                                                    <span>Approve COA &nbsp; &nbsp; </span>
                                                    <input type="checkbox" name="print_coa_<?php echo $module->module_id; ?>" id="print_coa_<?php echo $module->module_id; ?>" value="1">
                                                    <span>Print COA &nbsp; &nbsp; </span>
                                                <?php } ?>
                                            </label>
                                        </div>
                                    </div>
                                <?php }
                                ?>
                            </div>
                        </div>
                        <div class="box-footer">
                            <a href="<?php echo site_url(); ?>/users" class="btn btn-primary">Back</a>
                            <button class="btn btn-success" type="button" class="add" id="add">Submit</button>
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
<!-- /.box -->
<script type="text/javascript">
    $(document).ready(function() {

        $('#allow_out_of_office_access').change(function() {
            if ($(this).val() == "1") {
                $('.master_password').removeClass('hidden');
            } else {
                $('.master_password').addClass('hidden');
                $('#master_password').val('');
            }
        });

        $('#username').bind('keypress', function(event) {
            var regex = new RegExp("^[a-z0-9_]+$");
            var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
            if (!regex.test(key)) {
                event.preventDefault();
                return false;
            }
        });

        $("input:checked").next('span').css({
            'font-weight': '700'
        });

        $('input[name=select_all]').click(function() {
            $('input[type="checkbox"]').prop("checked", true);
            $('input[name=deselect_all]').prop("checked", false);

            $('input[type="checkbox"]').next('span').css({
                'font-weight': '700'
            });
            $('input[type="deselect_all"]').next('span').css({
                'font-weight': '400'
            });
        });

        $('input[name=deselect_all]').click(function() {
            $('input[type="checkbox"]').prop("checked", false);
            $('input[name=deselect_all]').prop("checked", true);

            $('input[type="checkbox"]').next('span').css({
                'font-weight': '400'
            });
            $('input[type="deselect_all"]').next('span').css({
                'font-weight': '700'
            });
        });

        $('input[type="checkbox"]').click(function() {
            if ($(this).prop("checked") == true) {
                $(this).next('span').css({
                    'font-weight': '700'
                });
            } else if ($(this).prop("checked") == false) {
                $(this).next('span').css({
                    'font-weight': '400'
                });
            }
        });
        /* JQUERY VALIDATIONS */
        $('#user_add').validate({
            rules: {
                username: {
                    required: true
                },
                group_id: {
                    required: true
                },
                job_title: {
                    required: true
                },
                departments_id: {
                    required: true
                },
                email: {
                    required: true
                },
                comment: {
                    required: true
                },
                allow_out_of_office_access: {
                    required: true
                }
            },
            messages: {
                username: {
                    required: "Username is required"
                },
                password: {
                    required: "Password is required"
                },
                group_id: {
                    required: "Please select group"
                },
                job_title: {
                    required: "Job Title  is required"
                },
                departments_id: {
                    required: "Department is required"
                },
                email: {
                    required: "Email is required",
                    email: "Enter proper email address"
                },
                comment: {
                    required: "Reason is required"
                },
                allow_out_of_office_access: {
                    required: 'Please select access level'
                },
                master_password: {
                    required: 'Please enter master password'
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
            },
            invalidHandler: function(form, validator) {

                if (!validator.numberOfInvalids()) {
                    return;
                }
                var top_val = parseFloat(($(validator.errorList[0].element).offset().top) - 25)
                $('html, body').animate({
                    scrollTop: top_val
                }, 2000);

            }

        });
        $("#add").on("click", function() {
            $('#password').rules('add', {
                required: true
            });
            if ($('#allow_out_of_office_access').val() == "1") {
                $('#master_password').rules('add', {
                    required: true
                });
            }
            if ($("#user_add").valid()) {
                /* var username = $('#username').val().trim();
                 var password = $('#password').val().trim();
                 var group_id = $('#group_id').val().trim();
                 var job_title = $('#job_title').val().trim();
                 var department = $('#department').val().trim();*/
                var form_data = $('#user_add').serialize();
                $.ajax({
                    type: 'POST',
                    url: site_url + "/users/insert",
                    data: form_data,
                    success: function(data) {
                        //                                alert(data);
                        if (data == 'TRUE') {
                            window.location = site_url + '/users';
                        } else {
                            if (data == 'Username')
                                $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The username is already exists...</h4></div>");
                            else
                                $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The email is already exists...</h4></div>");
                        }
                    }
                });
            } else
                return false;
        });
        $("#update").click(function() {
            $('#password').rules('add', {
                required: false
            });
            if ($("#user_add").valid()) {
                var id = $('#id').val();
                var h_unm = $('#unm').val();
                var h_pass = $('#pass').val();
                var password = $('#password').val().trim();
                var master_password = $('#master_password').val().trim();
                var allow_out_of_office_access = $('#allow_out_of_office_access').val().trim();
                var h_title = $('#title').val();
                var desg = $('#desg').val();
                var username = $('#username').val().trim();
                var group_id = $('#group_id').val().trim();
                var job_title = $('#job_title').val().trim();
                var department = $('#departments_id').val().trim();
                var comment = $('#comment').val().trim();
                var form_data = $('#user_add').serialize();
                $.ajax({
                    type: 'POST',
                    url: site_url + "/users/update",
                    data: form_data + "&id=" + id,
                    /*{
                     'id': id,
                     'username': username,
                     'password': password,
                     'group_id': group_id,
                     'job_title': job_title,
                     'department': department,
                     'comment': comment
                     } */
                    success: function(data) {
                        //                                alert(data);
                        if (data == 'TRUE') {
                            window.location = site_url + '/users';
                        } else {
                            if (data == 'Username')
                                $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The username is already exists...</h4></div>");
                            else
                                $('#error_msg').html("<div class='alert alert-error alert-dismissible'><h4>The email is already exists...</h4></div>");
                        }
                    }
                });
            } else
                return false;
        });
    });
</script>