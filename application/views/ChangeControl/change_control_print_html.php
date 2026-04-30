<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

if (!function_exists('objectToArray')) {

    function objectToArray($d)
    {
        if (is_object($d)) {
            // Gets the properties of the given object
            // with get_object_vars function
            $d = get_object_vars($d);
        }

        if (is_array($d)) {
            /*
             * Return array converted to object
             * Using __FUNCTION__ (Magic constant)
             * for recursive call
             */
            return array_map(__FUNCTION__, $d);
        } else {
            // Return array
            return $d;
        }
    }
}
if (!function_exists('multiSearch')) {

    function multiSearch(array $array, array $pairs)
    {
        $found = array();
        foreach ($array as $aKey => $aVal) {
            $coincidences = 0;
            foreach ($pairs as $pKey => $pVal) {
                if (array_key_exists($pKey, $aVal) && $aVal[$pKey] == $pVal) {
                    $coincidences++;
                }
            }
            if ($coincidences == count($pairs)) {
                $found[$aKey] = $aVal;
            }
        }

        return $found;
    }
}


$created_at = date('d-M-Y H:i:s', strtotime($change_control_master->created_at));
$created_at_ori = $change_control_master->created_at;


if ($change_control_master->created_at != '0000-00-00 00:00:00') {
    $change_control_master->created_at = date('d-M-Y H:i:s', strtotime($change_control_master->created_at));
}
$createorUser = array();
foreach ($users as $u) {
    if ($u->id == $change_control_master->created_by) {
        $this->db->select('old_user_job_title.*,users.username as username1,users.job_title');
        $this->db->from('old_user_job_title');
        $this->db->where('user_id', $u->id);
        $this->db->join('users', 'users.id = old_user_job_title.user_id', 'left');
        $this->db->where('change_date <=', $created_at_ori);
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $createorUser = $u;
            //            $created_by = $userData->username . " - " . $userData->designation;
            if ($created_at_ori > $userData->change_date) {
                $created_by = $userData->username1 . " - " . $userData->job_title;
            } else {
                $created_by = $userData->username . " - " . $userData->designation;
            }
        } else {
            $created_by = $u->username . " - " . $u->job_title;
        }
    }
}
$u = $createorUser;


?>
<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8">

    <title>Report Table</title>
    <style>
        @page {
            margin-top: 125px;
            margin-bottom: 60px;
            margin-right: 14px;
            margin-left: 20px;
            counter-reset: page;
        }

        .header {
            position: fixed;
            top: -111px;
            left: 0px;
            right: 3px;
            height: 150px;
        }

        table {
            border-collapse: collapse;
            vertical-align: top;
            page-break-inside: auto;
            min-width: 100%;
        }

        td,
        th {
            border: 2px solid black;
            vertical-align: top;
            margin-top: -4px;
            word-break: break-all;
            width: auto !important;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: always;
        }


        body {
            margin-top: 5px;
            margin-left: -1px;
            margin-right: 0px;
            padding: 5px;
            padding-bottom: 40px;
            border: 2px solid black;
        }

        .text-div {
            min-height: 150px;
            /*height: 150px;*/
            text-align: left;
            padding-left: 5px;
            vertical-align: top;
            width: 100%;
            /*overflow: hidden;*/
        }

        b {
            padding-top: 5px;
            padding-bottom: 5px;
        }

        .data_tables {
            page-break-inside: auto !important;
            page-break-before: auto;
            page-break-after: always;

        }

        .checkbox-inline {
            margin-left: 15px;
        }

        .data_tables>table>tbody>tr,
        .data_tables>table {
            page-break-inside: auto !important;
            page-break-before: auto;
            page-break-after: always;
        }

        div {
            font-size: 16px !important;
        }
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script>
        $(function() {
            $('.data_tables > table').addClass("mainTable")
            var $main = $('.mainTable'),
                $head = $main.find('tr:first'),
                $extraRows = $main.find('tr:gt(12)');

            for (var i = 0; i < $extraRows.length; i = i + 12) {
                $('<table>').append($head.clone(), $extraRows.slice(i, i + 12)).appendTo($main.parent());
            }
        });
    </script>
</head>

<body>
    <div class="header">
        <?php $company_name = $this->session->userdata('company_name'); ?>
        <table style="width:99%;">

            <tr>
                <td colspan="2" style="width:80%;vertical-align: middle;">
                    <div style="font-size:18px;font-weight:bold;text-align: center;"><?php echo $company_name; ?>.</div>
                </td>
                <td style="width:20%;">
                    <div style="font-size:18px;font-weight:bold;margin-left:15px;margin-top:5px;margin-bottom:5px;text-align: center;">
                        <img width="140px" src="<?php echo base_url('/images/pdf_logo.png'); ?>" />
                    </div>
                </td>

            </tr>
            <tr>
                <td colspan="3" style="text-align: center;">
                    Change Control ID #: <?php echo trim($change_control_master->cc_ref_no); ?></td>
            </tr>
        </table>
    </div>
    <table style="width:100%; font-size: 16px !important;">

        <tr>
            <td style="text-align: left; padding-left: 5px; width: 20%;font-weight: bold;">
                Title of Change:
            </td>
            <td style="text-align: left; padding-left: 5px;  width: 50%;">
                <?php echo trim($change_control_master->cc_title); ?>
            </td>
            <td style="text-align: center; padding-left: 5px;width: 30%;">
                <span style="font-weight: bold;">Change Initiation Date:</span> <br />
                <?php echo date('d-M-Y', strtotime($change_control_master->initial_date)); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 5px; width: 20%;font-weight: bold;">
                Initial determination of Change classification:
            </td>
            <td style="text-align: left; padding-left: 5px;  width: 50%;">
                <label class="checkbox-inline">
                    <input type="checkbox" name="final_classification_type"
                        class=""
                        value="1" <?php if ($change_control_master->classification_type == 1) echo "checked"; ?>>
                    Minor Permanent
                </label>
                <label class="checkbox-inline">
                    <input type="checkbox" name="final_classification_type"
                        class=""
                        value="3" <?php if ($change_control_master->classification_type == 3) echo "checked"; ?>>
                    Minor Temporary
                </label>
                <br />
                <label class="checkbox-inline">
                    <input type="checkbox" name="final_classification_type"
                        class=""
                        value="2" <?php if ($change_control_master->classification_type == 2) echo "checked"; ?>>
                    Major Permanent
                </label>

                <label class="checkbox-inline">
                    <input type="checkbox" name="final_classification_type"
                        class=""
                        value="4" <?php if ($change_control_master->classification_type == 4) echo "checked"; ?>>
                    Major Temporary
                </label>
            </td>
            <td style="text-align: center; padding-left: 5px;width: 30%;">
                <span style="font-weight: bold;">Target Completion Date: </span><br />
                <?php echo date('d-M-Y', strtotime($change_control_master->implementation_target_date)); ?>
            </td>
        </tr>

        <tr>
            <td style="text-align: left; padding-left: 5px; width: 20%;font-weight: bold;">
                Reason For Change:
            </td>
            <td style="text-align: left; padding-left: 5px;  width: 50%;">
                <label class="checkbox-inline">
                    <input type="checkbox" name="final_classification_type"
                        class=""
                        value="1" <?php if ($change_control_master->reason_for_change == 1) echo "checked"; ?>>
                    Client Request
                </label>
                <label class="checkbox-inline">
                    <input type="checkbox" name="final_classification_type"
                        class=""
                        value="3" <?php if ($change_control_master->reason_for_change == 3) echo "checked"; ?>>
                    Performance Improvement
                </label>
                <br />
                <label class="checkbox-inline">
                    <input type="checkbox" name="final_classification_type"
                        class=""
                        value="2" <?php if ($change_control_master->reason_for_change == 2) echo "checked"; ?>>
                    Other
                    <br />
                    <?php echo $change_control_master->other_change_reason; ?>
                </label>


            </td>
            <td style="text-align: center; padding-left: 5px;width: 30%;">
                <span style="font-weight: bold;">Initiator Department:</span> <br />
                <?php
                foreach ($all_departments as $department) {
                    $selected = "";
                    if ($department->id == $change_control_master->department) {
                        echo $department->name;
                    }
                }
                ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 5px;font-weight: bold;">
                Client:
            </td>
            <td colspan="2" style="text-align: left; padding-left: 5px;">
                <?php
                $client_code = "N/A";
                foreach ($all_clients as $c) {
                    if ($c->id == $change_control_master->client_id) {
                        $client_code = $c->client_code;
                    }
                }
                echo $client_code;
                ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 5px;font-weight: bold;">
                Test Reference No:
            </td>
            <td colspan="2" style="text-align: left; padding-left: 5px;">
                <?php
                $stockReferences = $this->Change_control_model->get_edit_change_control_test_ref_no($change_control_master->id);
                if (isset($stockReferences->stock_reference_no)) {
                    echo $stockReferences->stock_reference_no;
                } else {
                    echo "N/A";
                }
                ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 5px;font-weight: bold;">
                Product Name:
            </td>
            <td colspan="2" style="text-align: left; padding-left: 5px;">
                <?php
                if (isset($stockReferences->product)) {
                    echo $stockReferences->product;
                } else {
                    echo "N/A";
                }
                ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 5px;font-weight: bold;">
                Batch No:
            </td>
            <td colspan="2" style="text-align: left; padding-left: 5px;">
                <?php
                if (isset($stockReferences->batch_no)) {
                    echo $stockReferences->batch_no;
                } else {
                    echo "N/A";
                }
                ?>
            </td>
        </tr>
    </table>
    <table style="width:100%; font-size: 15px;">
        <tr class="">
            <td colspan="3" style="">
                <label style="text-align: left; padding-left: 5px;">
                    <b> Systems/Processes/Activities Affected: </b>
                </label>
                <?php
                $sys_po_act_details = $change_control_master->sys_po_act;
                ?>
                <div class="text-div" style="word-break: break-all;"> <?php echo $sys_po_act_details; ?> <br clear="all" />
                </div>
            </td>
        </tr>
        <tr class="">
            <td colspan="3" style="">
                <label style="text-align: left; padding-left: 5px;">
                    <b> Detailed Description of Change: </b>
                </label>

                <div class="text-div" style="word-break: break-all;"> <?php echo $change_control_master->change_details; ?>
                    <br clear="all" />
                </div>
            </td>
        </tr>
        <tr class="">
            <td colspan="3" style="">
                <label style="text-align: left; padding-left: 5px;">
                    <b> Reason and Justification for Change: </b>
                </label>
                <?php
                $sys_po_act_details = $change_control_master->sys_po_act;
                ?>
                <div class="text-div"
                    style="word-break: break-all;"> <?php echo $change_control_master->reason_for_change_details; ?> <br
                        clear="all" /></div>
            </td>
        </tr>

        <tr>
            <td colspan="3" style="text-align: center;">
                <b> Impact of Changes </b>
            </td>
        </tr>
        <?php
        $main_id = 0;
        foreach ($all_impact_changes_master as $change) {
            $last_column = "";

            $firstChild = 0;
            $childtext = "";
            $firstTd = "";
            $secondTd = "";
            $thirdTd = "";
            $childs = $this->Change_control_model->get_edit_impact_of_changes_child($change->id, $change_control_master->id);
            foreach ($childs as $child_index => $child) {
                if ($firstChild == 0) {
                    $firstChild = $change->id;
                    $childtext = $child->text;
                }
                $has_child = "";
                if ($child->has_date == 1) {
                    $has_child = "has-date";
                }
                if ($child->is_checked == 1) {

                    $firstTd .= '<input style="margin-top:5px;" type="checkbox" name="level_2_required" id="level_2_required"
                   value="0"  checked="checked" /><label style="margin-left: 5px; margin-top: -20px;"> ' . $child->child_change_type . ' </label><br />';

                    //                $firstTd .= '<input type="checkbox" name="" class="" checked="checked" style="margin-top:5px;">' . $child->child_change_type . "<br />";
                } else {
                    //                $firstTd .= '<input type="checkbox" name="" class="" style="margin-top:5px;">' . $child->child_change_type . "<br />";
                    $firstTd .= '<input style="margin-top:5px;" type="checkbox" name="level_2_required" id="level_2_required"
                   value="0"  /><label style="margin-left: 5px; margin-top: -20px;"> ' . $child->child_change_type . ' </label><br />';
                }
                if ($child->has_date == 1) {
                    $childDate = "N/A";
                    if ($child->implementation_date != "0000-00-00 00:00:00") {
                        $childDate = date('d-M-Y', strtotime($child->implementation_date));
                    }
                    $last_column .= '<label for="cc_date">' . $child->child_change_type . ' Implementation Date: </label>';
                    $last_column .= "<br />" . $childDate . "<br />";
                }
                if ($secondTd == "") {
                    $secondTd .= $childtext;
                } else {
                    $secondTd .= '<br clear="all"/>' . $last_column;
                }
            }
        ?>
            <tr>
                <td style="text-align: left; padding-left: 5px;">
                    <br />
                    <label style="text-align: left; padding-left: 5px;">
                        <b> <?php echo $change->change_type; ?> </b>
                    </label>
                    <br />
                    <div style="padding-left: 10px;">
                        <?php echo $firstTd; ?>
                    </div>
                </td>
                <td colspan="2" style="text-align: left; padding-left: 10px;">
                    <br />
                    <div class="text-div"
                        style="word-break: break-all;">
                        <?php echo $secondTd; ?>
                    </div>
                </td>
            </tr>
        <?php }
        $stationeryFilesAll = array();
        $actionFilesAll = array();
        $stationery = $this->Change_control_model->get_edit_change_control_stationery($change_control_master->id);
        if (count($stationery) > 0) {
        ?>
            <tr>
                <td colspan="3" style="text-align: center;">
                    <b> Stationery </b>
                </td>
            </tr>
            <?php foreach ($stationery as $stKey => $st) {
                $stationeryFiles = $this->Change_control_model->get_edit_change_control_files($st->id, 1, $change_control_master->id);
                $stationeryFilesAll = array_merge($stationeryFilesAll, $stationeryFiles);
            ?>
                <tr>
                    <td style="text-align: left; padding-left: 5px;">
                        <label style="text-align: left; padding-left: 5px;">
                            <b> Stationery Title: </b>
                        </label><br />
                        <div style="padding-left: 10px;">
                            <?php echo $st->title; ?>
                        </div>
                    </td>
                    <td colspan="2" style="text-align: left; padding-left: 5px;">
                        <label style="text-align: left; padding-left: 5px;">
                            <b> Stationery Description: </b>
                        </label><br />

                        <div class="text-div"
                            style="word-break: break-all;padding-left: 10px;">
                            <?php echo $st->comment; ?>
                        </div>
                    </td>
                </tr>
            <?php }
        }
        $mainExteded = 0;
        $actions = $this->Change_control_model->get_edit_change_control_actions($change_control_master->id);
        if (count($actions) > 0) {
            ?>
            <tr>
                <td colspan="3" style="text-align: center;">
                    <b> Change Action Plan Details </b>
                </td>
            </tr>
            <?php foreach ($actions as $stKey => $act) {
                $actionFiles = $this->Change_control_model->get_edit_change_control_files($act->id, 2, $change_control_master->id);
                $actionFilesAll = array_merge($actionFilesAll, $actionFiles);
            ?>
                <tr>
                    <td style="text-align: left; padding-left: 5px;">
                        <label style="text-align: left; padding-left: 5px;">
                            <b> Change Action: </b>
                        </label> <br />
                        <div style="padding-left: 10px;">
                            <?php echo $act->action_plan; ?>
                        </div>
                    </td>
                    <td colspan="2" style="text-align: left; padding-left: 5px;">
                        <label style="text-align: left; padding-left: 5px;">
                            <b> Action Completion / Comments: </b>
                        </label><br />
                        <div class="text-div"
                            style="word-break: break-all;padding-left: 10px;">
                            <?php echo $act->action_verification_comment; ?>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 5px;">
                        <label style="text-align: left; padding-left: 5px;">
                            <b> Change Action Assigned to: </b>
                        </label><br />
                        <div style="padding-left: 10px;">
                            <?php

                            $act_owner = "";
                            //                        $this->db->select('*');
                            //                        $this->db->from('old_user_job_title');

                            $this->db->select('old_user_job_title.*,users.username as username1,users.job_title');
                            $this->db->from('old_user_job_title');
                            $this->db->join('users', 'users.id = old_user_job_title.user_id', 'left');
                            $this->db->where('user_id', $act->action_owner);
                            $this->db->where('change_date <=', $act->created_at);
                            $this->db->order_by('change_date', 'DESC');
                            $userData = $this->db->get()->row();
                            if ($userData) {
                                if ($act->created_at > $userData->change_date) {
                                    $act_owner .= $userData->username . " - " . $userData->job_title . ", ";
                                } else {
                                    $act_owner .= $userData->username . " - " . $userData->designation . ", ";
                                }
                            } else {
                                $act_owner .= $u->username . " - " . $u->job_title . ", ";
                            }
                            echo $act_owner;
                            ?>
                        </div>
                    </td>
                    <td colspan="2" style="text-align: left; padding-left: 5px;">
                        <br />
                        <div class="text-div"
                            style="word-break: break-all;padding-left: 0px;">
                            <div style="width:48%;display: inline-block;">
                                <label style="text-align: left; padding-left: 5px;">
                                    <b> Action Due Date: </b>
                                </label><br />
                                <label style="text-align: left; padding-left: 10px;">
                                    <?php
                                    $duedate = date("d-M-Y", strtotime($act->due_date));
                                    $extendedDate = "";
                                    if ($act->is_extended == 1 && $act->is_verified == 1) {
                                        $mainExteded = 1;
                                        $extendedDate = date("d-M-Y", strtotime($act->exntended_date));
                                    }
                                    echo $duedate = date("d-M-Y", strtotime($act->due_date));
                                    ?>
                                </label>
                            </div>
                            <div style="width:48%;;display: inline-block;">

                                <?php if ($mainExteded == 1) { ?>
                                    <label style="text-align: left; padding-left: 5px;">
                                        <b> Extended Date: </b>
                                    </label><br />
                                    <label style="text-align: left; padding-left: 10px;">
                                        <?php echo $extendedDate; ?>
                                    </label>
                                <?php } ?>
                            </div>
                        </div>
                        <br />
                        <div class="text-div"
                            style="word-break: break-all;padding-left: 0px;">
                            <div style="width:48%;display: inline-block;">
                                <label style="text-align: left; padding-left: 5px;">
                                    <b> Action Completed Date: </b>
                                </label><br />
                                <label style="text-align: left; padding-left: 10px;">
                                    <?php if ($act->is_verified == 1) {
                                        echo date("d-M-Y", strtotime($act->verification_date));
                                    } else {
                                        echo "N/A";
                                    } ?>
                                </label>
                            </div>
                            <div style="width:48%;display: inline-block;">
                                <label style="text-align: left; padding-left: 5px;">
                                    <b> Action Completed By: </b>
                                </label><br />
                                <label style="text-align: left; padding-left: 10px;">
                                    <?php if ($act->is_verified == 1) {
                                        $act_owner = "";
                                        //                                    $this->db->select('*');
                                        //                                    $this->db->from('old_user_job_title');
                                        $this->db->select('old_user_job_title.*,users.username as username1,users.job_title');
                                        $this->db->from('old_user_job_title');
                                        $this->db->join('users', 'users.id = old_user_job_title.user_id', 'left');
                                        $this->db->where('user_id', $act->verified_by);
                                        $this->db->where('change_date <=', $act->verification_date);
                                        $this->db->order_by('change_date', 'DESC');
                                        $userData = $this->db->get()->row();
                                        if ($userData) {
                                            if ($act->verification_date > $userData->change_date) {
                                                $act_owner .= $userData->username1 . " - " . $userData->job_title . ", ";
                                            } else {
                                                $act_owner .= $userData->username . " - " . $userData->designation . ", ";
                                            }
                                        } else {
                                            $act_owner .= $u->username . " - " . $u->job_title . ", ";
                                        }
                                        echo $act_owner;
                                    } else {
                                        echo "N/A";
                                    } ?>
                                </label>
                            </div>
                        </div>

                    </td>
                </tr>
            <?php }
        }
        if ($change_control_master->is_approved == 1) { ?>
            <tr>
                <td colspan="3" style="text-align: center;">
                    <b> Change Decision </b>
                </td>
            </tr>
            <tr>
                <td colspan="3">
                    <div>
                        <br />
                        <label style="text-align: left; padding-left: 5px;">
                            <b> Change Decision </b>
                        </label><br />
                        <label class="checkbox-inline">
                            <input type="checkbox" name="change_decision"
                                class="change_decision"
                                value="1" <?php if ($change_control_master->change_decision == 1) echo "checked"; ?>>
                            Approved
                            <label class="checkbox-inline">
                                <input type="checkbox" name="change_decision"
                                    class="change_decision"
                                    value="0" <?php if ($change_control_master->change_decision == 0) echo "checked"; ?>>
                                Rejected
                            </label>
                        </label>
                        <br />
                        <br />
                        <br />

                        <label style="text-align: left; padding-left: 5px;">
                            <b> Final determination of Change classification </b>
                        </label><br />
                        <label class="checkbox-inline">
                            <input type="checkbox" name="final_classification_type"
                                class=""
                                value="1" <?php if ($change_control_master->final_classification_type == 1) echo "checked"; ?>>
                            Minor Permanent
                        </label>
                        <label class="checkbox-inline">
                            <input type="checkbox" name="final_classification_type"
                                class=""
                                value="3" <?php if ($change_control_master->final_classification_type == 3) echo "checked"; ?>>
                            Minor Temporary
                        </label>

                        <label class="checkbox-inline">
                            <input type="checkbox" name="final_classification_type"
                                class=""
                                value="2" <?php if ($change_control_master->final_classification_type == 2) echo "checked"; ?>>
                            Major Permanent
                        </label>

                        <label class="checkbox-inline">
                            <input type="checkbox" name="final_classification_type"
                                class=""
                                value="4" <?php if ($change_control_master->final_classification_type == 4) echo "checked"; ?>>
                            Major Temporary
                        </label>
                        <br />
                        <br />
                        <br />

                        <label style="text-align: left; padding-left: 5px;">
                            <b> Customer Notification required? (Refer to Quality/Technical Agreement)?</b>
                        </label><br />
                        <label class="checkbox-inline">
                            <input type="checkbox" name="cust_notification_req"
                                class=" cust_notification_req"
                                value="1" <?php if ($change_control_master->cust_notification_req == 1) echo "checked"; ?>>
                            Yes
                        </label>
                        <label class="checkbox-inline">
                            <input type="checkbox" name="cust_notification_req"
                                class=" cust_notification_req"
                                value="0" <?php if ($change_control_master->cust_notification_req == 0) echo "checked"; ?>>
                            No
                        </label>

                        <label style="text-align: left; padding-left: 50px;">
                            <b> Customer Notification Date: </b>
                        </label>

                        <label class="checkbox-inline" style="padding-left: 10px;">
                            <?php if ($change_control_master->cust_notification_req == 1) {
                                echo date("d-M-Y", strtotime($change_control_master->cust_notification_date));
                            } else {
                                echo "N/A";
                            } ?>
                        </label>
                        <br />
                        <br />
                        <br />

                        <label style="text-align: left; padding-left: 5px;">
                            <b> Customer Approval required? (Refer to Quality/Technical Agreement)</b>
                        </label><br />
                        <label class="checkbox-inline">
                            <input type="checkbox" name="cust_approval_req"
                                class=" cust_approval_req"
                                value="1" <?php if ($change_control_master->cust_approval_req == 1) echo "checked"; ?>>
                            Yes
                        </label>
                        <label class="checkbox-inline">
                            <input type="checkbox" name="cust_approval_req"
                                class=" cust_approval_req"
                                value="0" <?php if ($change_control_master->cust_approval_req == 0) echo "checked"; ?>>
                            No
                        </label>

                        <label style="text-align: left; padding-left: 50px;">
                            <b> Customer Approval Sent Date: </b>
                        </label>

                        <label class="checkbox-inline" style="padding-left: 10px;">
                            <?php if ($change_control_master->cust_approval_req == 1) {
                                echo date("d-M-Y", strtotime($change_control_master->cust_approval_date));
                            } else {
                                echo "N/A";
                            } ?>
                        </label>
                        <br />
                        <br />
                        <br />

                        <div class="">
                            <label style="text-align: left; padding-left: 5px;">
                                <b> Comments/Further Actions/Additional Impact (N/A if not applicable): </b>
                            </label>
                            <br />
                            <br />
                            <div style="margin-left: 15px;width: 100%;margin-right: 15px; min-height: 50px;">
                                <?php echo $change_control_master->approval_comment; ?>
                            </div>
                        </div>
                    </div>
                    <br />
                </td>
            </tr>

        <?php }
        if ($change_control_master->is_decision_taken == 1 && $change_control_master->change_decision == 1) { ?>
            <tr>
                <td colspan="3" style="text-align: center;">
                    <b> Closer Decision </b>
                </td>
            </tr>
            <tr>
                <td colspan="3">
                    <div>
                        <br />
                        <label style="text-align: left; padding-left: 5px;margin-left: 5px;">
                            <b> All actions completed and satisfactory, and supporting evidence included?</b>
                        </label><br />
                        <label class="checkbox-inline">
                            <input type="checkbox" name="close_action_complete"
                                class="close_action_complete "
                                value="1" <?php
                                            if ($change_control_master->close_action_complete == 1) echo "checked"; ?>>
                            Yes
                        </label>
                        <label class="checkbox-inline">
                            <input type="checkbox" name="close_action_complete"
                                class="close_action_complete "
                                value="0" <?php
                                            if ($change_control_master->close_action_complete == 0) echo "checked"; ?>>
                            No
                        </label>
                        <br />
                        <br />
                        <br />

                        <label style="text-align: left; padding-left: 5px;">
                            <b> Additional impact/further actions completed and follow-up satisfactory (if applicable)?</b>
                        </label><br />
                        <label class="checkbox-inline">
                            <input type="checkbox" name="close_additional_action"
                                class="close_additional_action "
                                value="1" <?php
                                            if ($change_control_master->close_additional_action == 1) echo "checked"; ?>>
                            Yes
                        </label>
                        <label class="checkbox-inline">
                            <input type="checkbox" name="close_additional_action"
                                class="close_additional_action "
                                value="0" <?php
                                            if ($change_control_master->close_additional_action == 0) echo "checked"; ?>>
                            No / N/A
                        </label>
                        <br />
                        <br />
                        <br />

                        <?php
                        $checkedyes = "";
                        $checkedno = "";
                        if ($change_control_master->close_extension == 1 || $mainExteded == 1) {
                            $checkedyes = "checked";
                            $checkedno = "";
                        } else if ($change_control_master->close_extension == 0 && $mainExteded == 0) {
                            $checkedyes = "";
                            $checkedno = "checked";
                        }
                        ?>
                        <label style="text-align: left; padding-left: 5px;">
                            <b> Extension Request attached / Approved? </b>
                        </label><br />
                        <label class="checkbox-inline">
                            <input type="checkbox" name="close_extension"
                                class="close_extension "
                                value="1" <?php echo $checkedyes;; ?>>
                            Yes
                        </label>
                        <label class="checkbox-inline">
                            <input type="checkbox" name="close_extension"
                                class="close_extension "
                                value="0" <?php echo $checkedno;; ?>>
                            No / N/A
                        </label>
                        <br />
                        <br />
                        <br />

                        <label style="text-align: left; padding-left: 5px;">
                            <b> Effectiveness Review required? (If Yes, add review due date)</b>
                        </label><br />
                        <label class="checkbox-inline">
                            <input type="checkbox" name="cust_approval_req"
                                class=" cust_approval_req"
                                value="1" <?php if ($change_control_master->cust_approval_req == 1) echo "checked"; ?>>
                            Yes
                        </label>
                        <label class="checkbox-inline">
                            <input type="checkbox" name="cust_approval_req"
                                class=" cust_approval_req"
                                value="0" <?php if ($change_control_master->cust_approval_req == 0) echo "checked"; ?>>
                            No / N/A
                        </label>
                        <label style="text-align: left; padding-left: 50px;">
                            <b> Effectiveness Review Due Date </b>
                        </label>
                        <label class="checkbox-inline" style="padding-left: 10px">
                            <?php
                            $close_effective_review_date = "N/A";
                            if ($change_control_master->close_effective_review_date != "0000-00-00 00:00:00") {
                                $close_effective_review_date = date("d-M-Y", strtotime($change_control_master->close_effective_review_date));
                            }
                            echo $close_effective_review_date;
                            ?>
                        </label>
                        <br />
                        <br />
                        <br />

                        <div class="">
                            <label style="text-align: left; padding-left: 5px;">
                                <b> Comments (N/A if not applicable): </b>
                            </label>
                            <br />
                            <br />
                            <div style="margin-left: 15px;width: 100%;margin-right: 15px; min-height: 50px;">
                                <?php echo $change_control_master->close_comment; ?>
                            </div>
                        </div>
                    </div>
                    <br />
                </td>
            </tr>
        <?php }
        if ($change_control_master->close_effective_review_required == 1) { ?>
            <tr>
                <td colspan="3" style="text-align: center;">
                    <b> Effectiveness Check </b>
                </td>
            </tr>
            <tr>
                <td colspan="3">
                    <div>
                        <br />
                        <label style="text-align: left; padding-left: 5px;">
                            <b> Comments (N/A if not applicable): </b>
                        </label>
                        <br />
                        <br />
                        <div style="margin-left: 15px;width: 100%;margin-right: 15px; min-height: 50px;">
                            <?php echo $change_control_master->close_effective_review_comment; ?>
                        </div>
                        <br />
                    </div>
                </td>
            </tr>
        <?php }
        ?>

        <tr>
            <td colspan="3" style="text-align: center;">
                <b> Attachments </b>
            </td>
        </tr>


        <?php
        if (!empty($stationeryFilesAll)) {
            foreach ($stationeryFilesAll as $file) {
                echo "<tr><td colspan='3'>" . $file->name . "</td></tr>";
            }
        }
        if (!empty($actionFilesAll)) {
            foreach ($actionFilesAll as $file) {
                echo "<tr><td colspan='3'>" . $file->name . "</td></tr>";
            }
        }

        $changeDecisionFiles = $this->Change_control_model->get_edit_change_control_files(0, 4, $change_control_master->id);
        $totalchangeDecisionFiles = count($changeDecisionFiles);
        if ($totalchangeDecisionFiles > 0) {
            foreach ($changeDecisionFiles as $stFile) {
                echo "<tr><td colspan='3'>" . $stFile->name . "</td></tr>";
            }
        }

        $target_dir = "uploads/ChangeControl/" . $change_control_master->id . "/effectiveness_files";
        if (is_dir($target_dir)) {
            $files = array_diff(scandir($target_dir), array('.', '..'));
            //                                    echo "<pre>" . print_r($files, true) . "</pre>";
            if (count($files) > 0) {
                foreach ($files as $downloadFile) {
                    echo "<tr><td colspan='3'>" . $downloadFile . "</td></tr>";
                }
            }
        }
        ?>

        <?php

        /* created_by */
        $created_by = "";
        $created_date = "";
        if ($change_control_master->created_by > 0) {
            //        $this->db->select('*');
            //        $this->db->from('old_user_job_title');
            $this->db->select('old_user_job_title.*,users.username as username1,users.job_title');
            $this->db->from('old_user_job_title');
            $this->db->join('users', 'users.id = old_user_job_title.user_id', 'left');
            $this->db->where('user_id', $change_control_master->created_by);
            $this->db->where('change_date <=', $created_at_ori);
            $this->db->order_by('change_date', 'DESC');
            $userData = $this->db->get()->row();
            if ($userData) {
                //            $created_by .= $userData->username . " - " . $userData->designation . ", ";
                if ($created_at_ori > $userData->change_date) {
                    $created_by .= $userData->username1 . " - " . $userData->job_title . ", ";
                } else {
                    $created_by = $userData->username . " - " . $userData->designation . ", ";
                }
            } else {
                $created_by .= $u->username . " - " . $u->job_title . ", ";
            }
            $created_date = date("d-M-Y H:i:s", strtotime($change_control_master->created_at));
        }
        /* reviewd_by */
        $reviewd_by = "";
        $reviewd_date = "";
        if ($change_control_master->reviewd_by > 0) {
            //        $this->db->select('*');
            //        $this->db->from('old_user_job_title');
            $this->db->select('old_user_job_title.*,users.username as username1,users.job_title');
            $this->db->from('old_user_job_title');
            $this->db->join('users', 'users.id = old_user_job_title.user_id', 'left');
            $this->db->where('user_id', $change_control_master->reviewd_by);
            $this->db->where('change_date <=', $change_control_master->reviewd_date);
            $this->db->order_by('change_date', 'DESC');
            $userData = $this->db->get()->row();
            if ($userData) {
                if ($change_control_master->reviewd_date > $userData->change_date) {
                    $reviewd_by .= $userData->username1 . " - " . $userData->job_title . ", ";
                } else {
                    $reviewd_by .= $userData->username . " - " . $userData->designation . ", ";
                }
            } else {
                $reviewd_by .= $u->username . " - " . $u->job_title . ", ";
            }
            $reviewd_date = date("d-M-Y H:i:s", strtotime($change_control_master->reviewd_date));
        }

        /* approved_by */
        $approved_by = "";
        $approval_date = "";
        if ($change_control_master->approved_by > 0) {
            //        $this->db->select('*');
            //        $this->db->from('old_user_job_title');
            $this->db->select('old_user_job_title.*,users.username as username1,users.job_title');
            $this->db->from('old_user_job_title');
            $this->db->join('users', 'users.id = old_user_job_title.user_id', 'left');
            $this->db->where('user_id', $change_control_master->approved_by);
            $this->db->where('change_date <=', $change_control_master->approval_date);
            $this->db->order_by('change_date', 'DESC');
            $userData = $this->db->get()->row();
            if ($userData) {
                if ($change_control_master->approval_date > $userData->change_date) {
                    $approved_by .= $userData->username1 . " - " . $userData->job_title . ", ";
                } else {
                    $approved_by .= $userData->username . " - " . $userData->designation . ", ";
                }
                //            $approved_by .= $userData->username . " - " . $userData->designation . ", ";
            } else {
                $approved_by .= $u->username . " - " . $u->job_title . ", ";
            }
            $approval_date = date("d-M-Y H:i:s", strtotime($change_control_master->approval_date));
        }

        /* change_decision_taken_by */

        $change_decision_taken_by = "";
        $change_decision_taken_date = "";
        if ($change_control_master->change_decision_taken_by > 0) {
            //        $this->db->select('*');
            //        $this->db->from('old_user_job_title');

            $this->db->select('old_user_job_title.*,users.username as username1,users.job_title');
            $this->db->from('old_user_job_title');
            $this->db->join('users', 'users.id = old_user_job_title.user_id', 'left');
            $this->db->where('user_id', $change_control_master->change_decision_taken_by);
            $this->db->where('change_date <=', $change_control_master->change_decision_taken_date);
            $this->db->order_by('change_date', 'DESC');
            $userData = $this->db->get()->row();
            if ($userData) {
                if ($change_control_master->change_decision_taken_date > $userData->change_date) {
                    $change_decision_taken_by .= $userData->username1 . " - " . $userData->job_title . ", ";
                } else {
                    $change_decision_taken_by .= $userData->username . " - " . $userData->designation . ", ";
                }
            } else {
                $change_decision_taken_by .= $u->username . " - " . $u->job_title . ", ";
            }
            $change_decision_taken_date = date("d-M-Y H:i:s", strtotime($change_control_master->change_decision_taken_date));
        }

        /* closed_by */
        $closed_by = "";
        $closed_date = "";
        if ($change_control_master->closed_by > 0) {
            //        $this->db->select('*');
            //        $this->db->from('old_user_job_title');
            $this->db->select('old_user_job_title.*,users.username as username1,users.job_title');
            $this->db->from('old_user_job_title');
            $this->db->join('users', 'users.id = old_user_job_title.user_id', 'left');
            $this->db->where('user_id', $change_control_master->closed_by);
            $this->db->where('change_date <=', $change_control_master->closed_date);
            $this->db->order_by('change_date', 'DESC');
            $userData = $this->db->get()->row();
            if ($userData) {
                if ($change_control_master->closed_date > $userData->change_date) {
                    $closed_by .= $userData->username1 . " - " . $userData->job_title . ", ";
                } else {
                    $closed_by .= $userData->username . " - " . $userData->designation . ", ";
                }
            } else {
                $closed_by .= $u->username . " - " . $u->job_title . ", ";
            }
            $closed_date = date("d-M-Y H:i:s", strtotime($change_control_master->closed_date));
        }

        /* close_effective_reviewed_by */
        $close_effective_reviewed_by = "";
        $close_effective_reviewed_date = "";
        if ($change_control_master->close_effective_reviewed_by > 0) {
            //        $this->db->select('*');
            //        $this->db->from('old_user_job_title');
            $this->db->select('old_user_job_title.*,users.username as username1,users.job_title');
            $this->db->from('old_user_job_title');
            $this->db->join('users', 'users.id = old_user_job_title.user_id', 'left');
            $this->db->where('user_id', $change_control_master->close_effective_reviewed_by);
            $this->db->where('change_date <=', $change_control_master->close_effective_reviewed_date);
            $this->db->order_by('change_date', 'DESC');
            $userData = $this->db->get()->row();
            if ($userData) {
                //            $close_effective_reviewed_by .= $userData->username . " - " . $userData->designation . ", ";
                if ($change_control_master->close_effective_reviewed_date > $userData->change_date) {
                    $close_effective_reviewed_by .= $userData->username1 . " - " . $userData->job_title . ", ";
                } else {
                    $close_effective_reviewed_by .= $userData->username . " - " . $userData->designation . ", ";
                }
            } else {
                $close_effective_reviewed_by .= $u->username . " - " . $u->job_title . ", ";
            }
            $close_effective_reviewed_date = date("d-M-Y H:i:s", strtotime($change_control_master->close_effective_reviewed_date));
        }
        ?>


        <tr>
            <td colspan="3" style="text-align: left;padding-left: 10px;">
                <div style="width: 25%;display: inline-block">
                    <b> Created By </b>
                </div>
                <div style="width: 75%;display: inline-block">
                    <?php echo $created_by; ?>
                </div>
                <br />
                <div style="width: 25%;display: inline-block">
                    <b> Date </b>
                </div>
                <div style="width: 75%;display: inline-block">
                    <?php echo $created_date; ?>
                </div>
            </td>
        </tr>
        <?php if ($reviewd_by != "") { ?>
            <tr>
                <td colspan="3" style="text-align: left;padding-left: 10px;">
                    <div style="width: 25%;display: inline-block">
                        <b> Reviewed By </b>
                    </div>
                    <div style="width: 75%;display: inline-block">
                        <?php echo $reviewd_by; ?>
                    </div>
                    <br />
                    <div style="width: 25%;display: inline-block">
                        <b> Date </b>
                    </div>
                    <div style="width: 75%;display: inline-block">
                        <?php echo $reviewd_date; ?>
                    </div>
                </td>
            </tr>
        <?php } ?>
        <?php if ($approved_by != "") { ?>
            <tr>
                <td colspan="3" style="text-align: left;padding-left: 10px;">
                    <div style="width: 25%;display: inline-block">
                        <b> Approved By </b>
                    </div>
                    <div style="width: 75%;display: inline-block">
                        <?php echo $approved_by; ?>
                    </div>
                    <br />
                    <div style="width: 25%;display: inline-block">
                        <b> Date </b>
                    </div>
                    <div style="width: 75%;display: inline-block">
                        <?php echo $approval_date; ?>
                    </div>
                </td>
            </tr>
        <?php } ?>
        <?php if ($change_decision_taken_by != "") { ?>
            <tr>
                <td colspan="3" style="text-align: left;padding-left: 10px;">
                    <div style="width: 25%;display: inline-block">
                        <b> Change Decision Taken By </b>
                    </div>
                    <div style="width: 75%;display: inline-block">
                        <?php echo $change_decision_taken_by; ?>
                    </div>
                    <br />
                    <div style="width: 25%;display: inline-block">
                        <b> Date </b>
                    </div>
                    <div style="width: 75%;display: inline-block">
                        <?php echo $change_decision_taken_date; ?>
                    </div>
                </td>

            </tr>
        <?php } ?>

        <?php if ($closed_by != "") { ?>
            <tr>
                <td colspan="3" style="text-align: left;padding-left: 10px;">
                    <div style="width: 25%;display: inline-block">
                        <b> Change Closed By </b>
                    </div>
                    <div style="width: 75%;display: inline-block">
                        <?php echo $closed_by; ?>
                    </div>
                    <br />
                    <div style="width: 25%;display: inline-block">
                        <b> Date </b>
                    </div>
                    <div style="width: 75%;display: inline-block">
                        <?php echo $closed_date; ?>
                    </div>
                </td>
            </tr>
        <?php } ?>


        <?php if ($close_effective_reviewed_by != "") { ?>
            <tr>
                <td colspan="3" style="text-align: left;padding-left: 10px;">
                    <div style="width: 25%;display: inline-block">
                        <b> Effectiveness Reviewed By </b>
                    </div>
                    <div style="width: 75%;display: inline-block">
                        <?php echo $close_effective_reviewed_by; ?>
                    </div>
                    <br />
                    <div style="width: 25%;display: inline-block">
                        <b> Date </b>
                    </div>
                    <div style="width: 75%;display: inline-block">
                        <?php echo $close_effective_reviewed_date; ?>
                    </div>
                </td>

            </tr>
        <?php } ?>
    </table>
    <div class="footer"></div>

</body>

</html>